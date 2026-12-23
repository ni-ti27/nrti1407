<?php

namespace App\Http\Controllers;

use App\Models\DepartmentNew;
use App\Models\OfflinePaymentDetails;
use App\Models\online_payment_details;
use App\Models\Payment_Details;
use App\Models\RtiApplicantRegdata;
use App\Models\Rti_Dept_Id;
use App\Models\SubmitRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PaymentOptionController extends Controller
{
    /** Only the applicant who filed the request may see or change its payment. */
    private function ownedRequest(string $regNo): SubmitRequest
    {
        $owns = RtiApplicantRegdata::where('reg_no', $regNo)
            ->where('regmobile_no', session('mobile_no'))
            ->exists();

        abort_unless($owns, 403);

        return SubmitRequest::where('reg_no', $regNo)->firstOrFail();
    }

    /** Only the literal value 'dashboard' is honoured (no open redirects). */
    private function fromParam(Request $request): array
    {
        return $request->input('from') === 'dashboard' ? ['from' => 'dashboard'] : [];
    }

    public function success($id)
    {
        $submissionId   = $this->ownedRequest(SubmitRequest::findOrFail($id)->reg_no);
        $departmentInfo = Rti_Dept_Id::where('dept_id', $submissionId->dept_id)->first();

        return view('rti.success_step1', compact('submissionId', 'departmentInfo'));
    }

    public function fee(Request $request, $id)
    {
        $submissionId = $this->ownedRequest(SubmitRequest::findOrFail($id)->reg_no);

        if ((int) $submissionId->payment_mode !== 2) {
            return redirect('/')->with('success', 'Fee for this application is paid through the online payment gateway.');
        }
        if ($submissionId->is_bpl == 1) {
            return redirect('/')->with('success', 'No fee is payable for BPL applicants.');
        }

        $departmentInfo = Rti_Dept_Id::where('dept_id', $submissionId->dept_id)->first();

        $payment = OfflinePaymentDetails::where('reg_no', $submissionId->reg_no)
            ->where('payment_type', 1)
            ->first();

        // Back goes to the dashboard when the page was opened from there, otherwise to the filing success page
        $backUrl = $request->query('from') === 'dashboard'
            ? route('dashboard')
            : route('rti.success', $submissionId->id);

        return view('rti.success_step2', compact('submissionId', 'departmentInfo', 'payment', 'backUrl'));
    }

    /** Applicant reports an e-Challan payment made on the Goa e-Challan site */
    public function saveEchallan(Request $request)
    {
        abort_unless(config('rti.offline_enabled'), 404);

        $regNo = (string) $request->input('reg_no');
        $from  = $this->fromParam($request);

        $data = $request->validate([
            'reg_no'        => 'required|string|exists:submit_requests,reg_no',
            // e-Challan number is stored in cash_receipt_no
            'echallan_no'   => [
                'required', 'digits:12',
                // not used by another application's offline e-Challan
                Rule::unique('offline_payment_details', 'cash_receipt_no')
                    ->where(fn ($q) => $q->where('payment_method', 4)->where('reg_no', '!=', $regNo)),
                // not used by an online gateway payment either
                function ($attribute, $value, $fail) {
                    if (Payment_Details::where('echallan_no', $value)->exists()
                        || online_payment_details::where('echallan_no', $value)->exists()) {
                        $fail('This e-Challan number is already used for another application.');
                    }
                },
            ],
            'echallan_date' => 'required|date_format:d-m-Y|before_or_equal:today',
            'receipt_file'  => 'required|file|mimes:pdf|mimetypes:application/pdf|max:1024',
        ], [
            'echallan_no.required'   => 'Please enter the e-Challan number.',
            'echallan_no.digits'     => 'The e-Challan number must be exactly 12 digits.',
            'echallan_no.unique'     => 'This e-Challan number is already used for another application.',
            'echallan_date.required' => 'Please select the receipt date.',
            'receipt_file.required'  => 'Please upload the e-Challan receipt (PDF).',
            'receipt_file.mimes'     => 'Please upload a PDF file only.',
            'receipt_file.max'       => 'The receipt must not be larger than 1MB.',
        ]);

        $sr = $this->ownedRequest($data['reg_no']);

        if ($sr->is_bpl == 1) {
            return redirect('/')->with('success', 'No fee is payable for BPL applicants.');
        }

        $existing = OfflinePaymentDetails::where('reg_no', $sr->reg_no)
            ->where('payment_type', 1)
            ->first();

        // Office already recorded cash/DD/cheque, or verified the e-Challan: applicant cannot overwrite
        if ($existing && ((int) $existing->payment_method !== 4 || $existing->verified_at)) {
            return redirect()->route('rti.fee', ['id' => $sr->id] + $from)
                ->withErrors(['payment' => 'Your payment has already been recorded by the office.']);
        }

        $deptDetails = DepartmentNew::where('dept_code', $sr->applied_dept)
            ->where('office_code', $sr->applied_subdept)
            ->where('suboffice_code', $sr->applied_office)
            ->first()
            ?? DepartmentNew::where('dept_code', $sr->applied_dept)->first();

        // ---- same file saving as storeOfflinePaymentDetails (officer side) ----
        $folderPath = 'public/Document_Receipt/' . $deptDetails->dept_code;

        if (!Storage::exists($folderPath)) {
            Storage::makeDirectory($folderPath);
        }

        $file = $request->file('receipt_file');

        if (!$file->isValid()) {
            return back()->withErrors(['receipt_file' => 'Invalid e-Challan receipt uploaded.'])->withInput();
        }

        $fileNameSplit = explode('/', $sr->reg_no);
        $regPart  = $fileNameSplit[3] ?? preg_replace('/\W+/', '_', $sr->reg_no);   // same [3] as officer code
        $fileName = $regPart . '_' . date('dmyHi') . '_ECHALLAN_RECEIPT.pdf';

        $path = Storage::putFileAs($folderPath, $file, $fileName);

        if (!$path) {
            return back()->withErrors(['receipt_file' => 'Receipt upload failed. Please try again.'])->withInput();
        }

        // replacing an earlier (unverified) e-Challan receipt: remove the old file
        if ($existing && $existing->receipt_path && $existing->receipt_path !== $path) {
            Storage::delete($existing->receipt_path);
        }

        OfflinePaymentDetails::updateOrCreate(
            ['reg_no' => $sr->reg_no, 'payment_type' => 1],
            [
                'payment_method'        => 4,
                'cash_receipt_no'       => $data['echallan_no'],
                'cash_receipt_date'     => Carbon::createFromFormat('d-m-Y', $data['echallan_date'])->format('Y-m-d'),
                'amount'                => 10,
                'collected_by'          => 'GAD',
                'receipt_path'          => $path,
                'receipt_name'          => $fileName,
                'original_receipt_name' => $file->getClientOriginalName(),
                'verified_at'           => null,
                'verified_by'           => null,
            ]
        );

        $sr->payment_mode = 2;   // offline family; becomes 1 only after a successful gateway payment
        $sr->save();

        return redirect()->route('rti.fee', ['id' => $sr->id] + $from)
            ->with('success', 'e-Challan details submitted. The office will verify them.');
    }
}