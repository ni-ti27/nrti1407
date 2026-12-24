<?php

namespace App\Http\Controllers;

use App\Models\online_payment_details;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use DataTables;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    /*public function index(Request $request)
    {
        //dd($request->all());
        $start_date = isset($request->start_date) ? \Carbon\Carbon::parse($request->start_date) : "";
        $end_date = isset($request->end_date) ? \Carbon\Carbon::parse($request->end_date) : "";

        if ($request->ajax()) {
            // $result = DB::table('payment__details as opd')
            //                     ->leftjoin('submit_requests as sr', 'sr.id', '=', 'opd.applicant_id')
            //                     ->leftjoin('rti_applicant_regdata as ard', 'sr.reg_no', '=', 'ard.reg_no')
            //                     ->select('sr.id as id','sr.phone_no as phone','sr.payment_details as payment_details',
            //                         'sr.name as name','sr.email_id as email','sr.reg_no as reg_no','sr.pincode as pincode',
            //                         'opd.applicant_id as applicant_id','opd.trans_dt','opd.echallan_no as echallan_no','opd.total_amt','opd.status as status')
            //                     ->where('ard.regmobile_no',session('mobile_no'));
         $result = DB::table('payment__details as opd')
            ->leftJoin('submit_requests as sr', 'sr.reg_no', '=', 'opd.reg_no')
            ->leftJoin('rti_applicant_regdata as ard', 'ard.reg_no', '=', 'opd.reg_no')
            ->select(
                'opd.id as id', 'sr.id as srId', 'sr.phone_no as phone', 'sr.payment_details as payment_details',
                'sr.name as name', 'sr.email_id as email', 'sr.reg_no as reg_no', 'sr.pincode as pincode',
                'opd.applicant_id as applicant_id', 'opd.trans_dt', 'opd.echallan_no as echallan_no',
                'opd.total_amt', 'opd.status as status', 'opd.created_at'
            )
            ->where(function ($query) {
                $query->where('sr.mobile_no', session('mobile_no'))
                    ->orWhere('ard.regmobile_no', session('mobile_no'));
            });

          // dd($query->toSql());
            if($request->paymentMode == 'Failed'){
                $result = $result->where('opd.status','Failed');
            }
            if($request->paymentMode == 'Success'){
                $result = $result->where('opd.status','Success');
            }
            if($request->paymentMode == 'verfication_pending'){
                $result = $result->whereNull('opd.status');
            }

            if($start_date && $end_date){
                $result->whereBetween('opd.trans_dt',[$start_date->startOfDay()->format('Y-m-d H:i:s'),$end_date->endOfDay()->format('Y-m-d H:i:s')]);
            }elseif($start_date) {
                $result->whereBetween('opd.trans_dt', [$start_date->startOfDay()->format('Y-m-d H:i:s'),$start_date->endOfDay()->format('Y-m-d H:i:s')]);
            }elseif($end_date){
                $result->whereBetween('opd.trans_dt', [$end_date->startOfDay()->format('Y-m-d H:i:s'),$end_date->endOfDay()->format('Y-m-d H:i:s')]);
            }

            $result = $result->orderBy('opd.created_at', 'desc')->get();

            return Datatables::of($result)
            ->addIndexColumn()
            ->addColumn('status', function($row){
                if(!isset($row->status)){
                    $status = '<span class="text-danger">Verify</span>';;//'Payment has not been made for the given Echallan number';
                }
                elseif ($row->status == 'Failed') {
                    $status = $row->status;
                }
                else{
                    $status = $row->status;
                }
                return $status;
            })
            ->editColumn('trans_dt', function ($row)
            {
                return date('d-m-Y ', strtotime($row->trans_dt) );
            })
            ->addColumn('action', function($row){
                $actionBtn = '';
                $paymentDetails = online_payment_details::where('echallan_no',$row->echallan_no)
                                                    // ->where('status','Success')
                                                    ->latest('created_at')
                                                    ->first();

                // if(empty($paymentDetails)){
                //     $actionBtn .= '<a class=" action_btn btn btn-sm bg-indigo rounded-circle p-2 yround_btn" target="_self" id="edit_client_btn" href="'.route("payment-verify",$row->id).'">Payment Verify</a>';

                // }else{
                //     $actionBtn .= '<a class=" action_btn btn btn-sm bg-indigo rounded-circle p-2 round_btn" target="_self" id="edit_client_btn" href="#">Payment Verifed </a>';
                // }

                if(!empty($paymentDetails) && $paymentDetails->status == 'Success'){
                    $actionBtn .= '<a class="btn btn-outline-success btn-sm" tyle="font-weight-bold border" target="_self" id="edit_client_btn" href="'.route("payment-verify",$row->id).'">Payment Success</a>';
                }
                elseif (!empty($paymentDetails) && $paymentDetails->status == 'Failed') {
                    $actionBtn .= '<a class="btn btn-outline-danger btn-sm" tyle="font-weight-bold border" target="_self" id="edit_client_btn" href="'.route("payment-verify",$row->id).'">Payment Failed</a>';
                }
                else{
                    $actionBtn .= '<a class="btn btn-outline-info btn-sm " style="font-weight-bold border" target="_self" id="edit_client_btn" href="'.route("payment-verify",$row->id).'">Payment Verify</a>';
                }
                return $actionBtn;
            })
            ->rawColumns(['action','status'])
            ->make(true);
        }

        return view('payment.dashboard');
    }*/
    public function index(Request $request)
    {
        $start_date = isset($request->start_date) ? \Carbon\Carbon::parse($request->start_date) : "";
        $end_date   = isset($request->end_date) ? \Carbon\Carbon::parse($request->end_date) : "";

        if ($request->ajax()) {

            /* ------------------------- ONLINE (gateway) rows: unchanged ------------------------- */
            $result = DB::table('payment__details as opd')
                ->leftJoin('submit_requests as sr', 'sr.reg_no', '=', 'opd.reg_no')
                ->leftJoin('rti_applicant_regdata as ard', 'ard.reg_no', '=', 'opd.reg_no')
                ->select(
                    'opd.id as id', 'sr.id as srId', 'sr.phone_no as phone', 'sr.payment_details as payment_details',
                    'sr.name as name', 'sr.email_id as email', 'sr.reg_no as reg_no', 'sr.pincode as pincode',
                    'opd.applicant_id as applicant_id', 'opd.trans_dt', 'opd.echallan_no as echallan_no',
                    'opd.total_amt', 'opd.status as status', 'opd.created_at'
                )
                ->where(function ($query) {
                    $query->where('sr.mobile_no', session('mobile_no'))
                        ->orWhere('ard.regmobile_no', session('mobile_no'));
                });

            if ($request->paymentMode == 'Failed') {
                $result = $result->where('opd.status', 'Failed');
            }
            if ($request->paymentMode == 'Success') {
                $result = $result->where('opd.status', 'Success');
            }
            if ($request->paymentMode == 'verfication_pending') {
                $result = $result->whereNull('opd.status');
            }

            if ($start_date && $end_date) {
                $result->whereBetween('opd.trans_dt', [$start_date->copy()->startOfDay()->format('Y-m-d H:i:s'), $end_date->copy()->endOfDay()->format('Y-m-d H:i:s')]);
            } elseif ($start_date) {
                $result->whereBetween('opd.trans_dt', [$start_date->copy()->startOfDay()->format('Y-m-d H:i:s'), $start_date->copy()->endOfDay()->format('Y-m-d H:i:s')]);
            } elseif ($end_date) {
                $result->whereBetween('opd.trans_dt', [$end_date->copy()->startOfDay()->format('Y-m-d H:i:s'), $end_date->copy()->endOfDay()->format('Y-m-d H:i:s')]);
            }

            $online = $result->get()->map(function ($r) {
                $r->source = 'online';
                $r->mode   = 'Online (Gateway)';
                return $r;
            });

            /* ------------------- OFFLINE rows (payment_mode = 2, non-BPL only) ------------------- */
            $mobile = session('mobile_no');

            $offlineQ = DB::table('submit_requests as sr')
                ->leftJoin('offline_payment_details as opd', 'opd.reg_no', '=', 'sr.reg_no')   // no row yet = fee still to be paid
                ->where('sr.payment_mode', 2)
                ->where('sr.is_bpl', 0)
                ->where(function ($q) use ($mobile) {
                    $q->where('sr.mobile_no', $mobile)
                    ->orWhereIn('sr.reg_no', function ($s) use ($mobile) {
                        $s->select('reg_no')->from('rti_applicant_regdata')->where('regmobile_no', $mobile);
                    });
                })
                ->select(
                    'sr.id as srId', 'sr.name', 'sr.reg_no', 'sr.created_at as sr_created_at',
                    'opd.id as opdId', 'opd.payment_type', 'opd.payment_method', 'opd.cash_receipt_no',
                    'opd.cash_receipt_date', 'opd.amount', 'opd.receipt_path', 'opd.verified_at',
                    'opd.created_at as opd_created_at'
                );

            // same date logic as above, applied to receipt date (falls back to filing date)
            $from = $start_date ? $start_date->copy()->startOfDay() : ($end_date ? $end_date->copy()->startOfDay() : null);
            $to   = $end_date ? $end_date->copy()->endOfDay() : ($start_date ? $start_date->copy()->endOfDay() : null);
            if ($from && $to) {
                $offlineQ->whereRaw('COALESCE(opd.cash_receipt_date::timestamp, opd.created_at) BETWEEN ? AND ?',
                [$from->format('Y-m-d H:i:s'), $to->format('Y-m-d H:i:s')]);
            }

            $methodNames = [1 => 'Cash', 2 => 'Demand Draft', 3 => 'Bankers Cheque', 4 => 'e-Challan'];

            $offline = $offlineQ->get()->map(function ($r) use ($methodNames) {
                $isAddl = (int) $r->payment_type === 2;
                $method = $r->payment_method ? (int) $r->payment_method : null;

                if (!$r->opdId) {
                    $status = 'Payment Pending';                                   // nothing recorded yet
                } elseif ($method === 4 && !$r->verified_at) {
                    $status = 'Verification Pending';                              // applicant's e-Challan, office yet to verify
                } else {
                    $status = 'Success';
                }

                $o = new \stdClass();
                $o->id           = null;
                $o->srId         = $r->srId;
                $o->source       = 'offline';
                $o->name         = $r->name;
                $o->reg_no       = $r->reg_no;
                $o->mode         = ($isAddl ? 'Additional - ' : '') . ($method ? $methodNames[$method] : 'Offline');
                $o->echallan_no  = $r->cash_receipt_no ?: '-';
                $o->total_amt    = $r->opdId ? $r->amount :  '-';
                $o->trans_dt     = $r->opdId ? ($r->cash_receipt_date ?: $r->opd_created_at) : null;
                $o->created_at   = $r->opd_created_at ?: $r->sr_created_at;
                $o->status       = $status;
                $o->receipt_path = $r->receipt_path;
                // receipt can be added by the applicant only for the application fee, only when nothing is recorded yet
                $o->can_add      = !$isAddl && !$r->receipt_path && ($method === null || $method === 4);
                return $o;
            });

            // status filter for offline rows (offline has no "Failed")
            if ($request->paymentMode == 'Failed') {
                $offline = collect();
            } elseif ($request->paymentMode == 'Success') {
                $offline = $offline->where('status', 'Success');
            } elseif ($request->paymentMode == 'verfication_pending') {
                $offline = $offline->whereIn('status', ['Verification Pending', 'Payment Pending']);
            }

            $result = $online->concat($offline)->sortByDesc('created_at')->values();

            return Datatables::of($result)
                ->addIndexColumn()
                ->addColumn('status', function ($row) {
                    if (($row->source ?? 'online') === 'offline') {
                        $cls = $row->status === 'Success' ? '' : 'text-danger';
                        return '<span class="' . $cls . '">' . e($row->status) . '</span>';
                    }
                    if (!isset($row->status)) {
                        return '<span class="text-danger">Verify</span>';
                    }
                    return $row->status;
                })
                ->editColumn('trans_dt', function ($row) {
                    return empty($row->trans_dt) ? '-' : date('d-m-Y ', strtotime($row->trans_dt));
                })
                ->addColumn('action', function ($row) {

                    // ---- offline rows ----
                    if (($row->source ?? 'online') === 'offline') {
                      if ($row->can_add) {
                            return '<a class="btn btn-outline-success btn-sm" href="' . route('rti.fee', ['id' => $row->srId, 'from' => 'dashboard']) . '">Add Payment Receipt</a>';
                        }
                        if ($row->receipt_path) {
                            return '<a class="btn btn-outline-warning btn-sm" target="_blank" rel="noopener noreferrer" href="/storage/'
                                . e(str_replace('public/', '', $row->receipt_path)) . '">View Receipt</a>';
                        }
                        return '-';
                    }

                    // ---- online rows: unchanged ----
                    $actionBtn = '';
                    $paymentDetails = online_payment_details::where('echallan_no', $row->echallan_no)
                        ->latest('created_at')
                        ->first();

                    if (!empty($paymentDetails) && $paymentDetails->status == 'Success') {
                        $actionBtn .= '<a class="btn btn-outline-success btn-sm" target="_self" id="edit_client_btn" href="' . route("payment-verify", $row->id) . '">Payment Success</a>';
                    } elseif (!empty($paymentDetails) && $paymentDetails->status == 'Failed') {
                        $actionBtn .= '<a class="btn btn-outline-danger btn-sm" target="_self" id="edit_client_btn" href="' . route("payment-verify", $row->id) . '">Payment Failed</a>';
                    } else {
                        $actionBtn .= '<a class="btn btn-outline-info btn-sm" target="_self" id="edit_client_btn" href="' . route("payment-verify", $row->id) . '">Payment Verify</a>';
                    }
                    return $actionBtn;
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        return view('payment.dashboard');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
