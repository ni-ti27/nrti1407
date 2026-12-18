<?php

namespace App\Http\Controllers;

use App\Models\OfflinePaymentDetails;
use App\Models\RtiApplicantRegdata;
use App\Models\SubmitRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\Rti_Dept_Id;

class PaymentOptionController extends Controller
{
    /**
     * Only the applicant who filed the request may see or change its payment.
     * Ownership = the logged-in mobile registered against this reg_no.
     */
    private function ownedRequest(string $regNo): SubmitRequest
    {
        $owns = RtiApplicantRegdata::where('reg_no', $regNo)
            ->where('regmobile_no', session('mobile_no'))
            ->exists();

        abort_unless($owns, 403);

        return SubmitRequest::where('reg_no', $regNo)->firstOrFail();
    }

    /** Payment options page (reached by redirect after the application is filed) */
    public function show($id)
    {
        $sr = $this->ownedRequest(SubmitRequest::findOrFail($id)->reg_no);

        // BPL applicants pay no fee
        if ($sr->is_bpl == 1) {
            return redirect('/')->with('success', 'No fee is payable for BPL applicants.');
        }

        $payment = OfflinePaymentDetails::where('reg_no', $sr->reg_no)
            ->where('payment_type', 1)
            ->first();

        return view('payment.payment-options', [
            'regNo'   => $sr->reg_no,
            'sr'      => $sr,
            'payment' => $payment,
        ]);
    }

    /** Applicant picks: 1 = online e-Challan, 2 = pay at office (cash / DD / cheque) */
    public function choose(Request $request)
    {
        $data = $request->validate([
            'reg_no' => 'required|string|exists:submit_requests,reg_no',
            'mode'   => 'required|in:1,2',
        ]);

        $sr = $this->ownedRequest($data['reg_no']);

        if ($sr->is_bpl == 1) {
            return redirect('/')->with('success', 'No fee is payable for BPL applicants.');
        }

        // Once an e-Challan has been submitted, the choice can no longer be switched
        $echallan = OfflinePaymentDetails::where('reg_no', $sr->reg_no)
            ->where('payment_type', 1)
            ->where('payment_method', 4)
            ->exists();

        if ($echallan) {
            return redirect()->route('payment.options', $sr->id)
                ->withErrors(['payment' => 'An e-Challan has already been submitted for this application.']);
        }

        $sr->payment_mode = (int) $data['mode'];
        $sr->save();

        $msg = $data['mode'] == 2
            ? "Please pay Rs. 10 at the office (cash against a receipt, demand draft or banker's cheque) and collect a receipt."
            : 'After paying on the e-Challan site, add your e-Challan details below.';

        return redirect()->route('payment.options', $sr->id)->with('success', $msg);
    }

    /** Applicant reports an e-Challan payment made on the Goa e-Challan site */
    public function saveEchallan(Request $request)
    {
        $regNo = (string) $request->input('reg_no');

        $data = $request->validate([
            'reg_no'        => 'required|string|exists:submit_requests,reg_no',
            // the same e-Challan number cannot be reused on another application
            'echallan_no'   => [
                'required', 'string', 'max:50',
                Rule::unique('offline_payment_details', 'echallan_no')
                    ->where(fn ($q) => $q->where('reg_no', '!=', $regNo)),
            ],
            'echallan_date' => 'required|date_format:d-m-Y|before_or_equal:today',
            'receipt_file'  => 'required|file|mimes:pdf|mimetypes:application/pdf|max:1024',
        ], [
            'echallan_no.unique' => 'This e-Challan number is already used for another application.',
        ]);

        $sr = $this->ownedRequest($data['reg_no']);

        if ($sr->is_bpl == 1) {
            return redirect('/')->with('success', 'No fee is payable for BPL applicants.');
        }

        $existing = OfflinePaymentDetails::where('reg_no', $sr->reg_no)
            ->where('payment_type', 1)
            ->first();

        // Do not let the applicant overwrite a payment the office has already verified
        if ($existing && $existing->verified_at) {
            return redirect()->route('payment.options', $sr->id)
                ->withErrors(['payment' => 'Your payment has already been verified by the office.']);
        }

        $file = $request->file('receipt_file');
        if (!$file->isValid()) {
            return back()->withErrors(['receipt_file' => 'Invalid receipt upload.'])->withInput();
        }

        $folder = 'public/Document_Receipt/echallan';
        if (!Storage::exists($folder)) {
            Storage::makeDirectory($folder);
        }

        $name = 'ECHALLAN_' . preg_replace('/\W+/', '_', $sr->reg_no) . '_' . date('dmyHi') . '.pdf';
        $path = Storage::putFileAs($folder, $file, $name);

        if (!$path) {
            return back()->withErrors(['receipt_file' => 'Receipt upload failed. Please try again.'])->withInput();
        }

        // Remove the earlier receipt file when it is being replaced
        if ($existing && $existing->receipt_path && $existing->receipt_path !== $path) {
            Storage::delete($existing->receipt_path);
        }

        OfflinePaymentDetails::updateOrCreate(
            ['reg_no' => $sr->reg_no, 'payment_type' => 1],
            [
                'payment_method'        => 4,
                'echallan_no'           => $data['echallan_no'],
                'cash_receipt_date'     => Carbon::createFromFormat('d-m-Y', $data['echallan_date'])->format('Y-m-d'),
                'amount'                => 10,
                'receipt_path'          => $path,
                'receipt_name'          => $name,
                'original_receipt_name' => $file->getClientOriginalName(),
                'verified_at'           => null,
            ]
        );

        $sr->payment_mode = 1;
        $sr->save();

        return redirect()->route('payment.options', $sr->id)
            ->with('success', 'e-Challan details submitted. The office will verify them.');
    }

        // UI only: shows the receipt details form (opens in popup window)
    public function receiptForm(Request $request)
    {
        return view('receiptForm', ['regNo' => $request->query('reg_no')]);
    }

    // UI only: nothing is saved, just shows the confirmation screen
    public function receiptSubmit(Request $request)
    {
        return view('receiptDone', ['regNo' => $request->input('reg_no')]);
    }

    public function success($id)
{
    $submissionId   = $this->ownedRequest(SubmitRequest::findOrFail($id)->reg_no);
    $departmentInfo = Rti_Dept_Id::where('dept_id', $submissionId->dept_id)->first();

    return view('rti.success_step1', compact('submissionId', 'departmentInfo'));
}

public function fee($id)
{
    $submissionId = $this->ownedRequest(SubmitRequest::findOrFail($id)->reg_no);

    if ($submissionId->is_bpl == 1) {
        return redirect('/')->with('success', 'No fee is payable for BPL applicants.');
    }

    $departmentInfo = Rti_Dept_Id::where('dept_id', $submissionId->dept_id)->first();

    return view('rti.success_step2', compact('submissionId', 'departmentInfo'));
}
}