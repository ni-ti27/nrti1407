{{-- Shared fee section. Needs $submissionId. Optional $payment (OfflinePaymentDetails, payment_type 1). --}}
@php
    $payment        = $payment ?? null;
    $isEchallan     = $payment && (int) $payment->payment_method === 4;
    $officeRecorded = $payment && (int) $payment->payment_method !== 4;
    $verified       = $payment && $payment->verified_at;
    $showOptions    = !$officeRecorded && !$verified;
    $startOnline    = $isEchallan || $errors->any() || old('echallan_no');
    $methodNames    = [1 => 'Cash', 2 => 'Demand Draft', 3 => 'Bankers Cheque', 4 => 'e-Challan'];
    $prefDate       = old('echallan_date', ($payment && $payment->cash_receipt_date)
                        ? \Carbon\Carbon::parse($payment->cash_receipt_date)->format('d-m-Y') : '');
@endphp

@once
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/css/bootstrap-datepicker.min.css" rel="stylesheet">
    <style>
        .fee-choice .choice { display:block; height:100%; cursor:pointer; padding:12px 14px; border:1px solid #dee2e6; border-radius:6px; background:#fff; }
        .fee-choice input:checked + .choice { border-color:#125892; background:#f0f6fc; box-shadow:0 0 0 1px #125892; }
        .fee-panel { margin-top:15px; padding:15px; border-radius:6px; }
        .fee-panel.office { background:#fff8e1; border:1px solid #e0a800; }
        .fee-panel.online { background:#f8f9fa; border:1px solid #dee2e6; }
        .fee-step { font-weight:bold; color:#125892; margin-bottom:6px; font-size:19px; }
        #feeBox { font-size:17px; line-height:1.55; }
        #feeBox h5 { font-size:21px; }
        #feeBox .fee-choice .choice { font-size:17px; padding:16px 18px; }
        #feeBox .fee-choice .choice small { font-size:16px; color:#444; }
        #feeBox .fee-panel { font-size:17px; }
        #feeBox .form-label { font-size:17px; font-weight:600; }
        #feeBox .form-control { font-size:16px; padding:.55rem .75rem; }
        #feeBox .btn { font-size:16px; padding:.55rem 1.1rem; }
        #feeBox .note-sm { font-size:17px; color:#333; }
        #feeBox .text-muted { color:#333 !important; }
        #feeBox .invalid-msg { color:#b02a37; font-size:15px; margin-top:4px; }
        .datepicker { font-size:15px; z-index:2000 !important; }
/* both boxes: same 2px border */
#feeBox .fee-choice .choice {
    border: 2px solid #dee2e6;
    box-shadow: none;
}

/* Pay at Office looks like a button at first */
#feeBox #modeOffice + .choice { border-color: #125892; }

/* selected box */
#feeBox .fee-choice input:checked + .choice {
    border-color: #125892;
    background: #f0f6fc;
    box-shadow: none;
}

/* e-Challan selected: remove the blue border from Pay at Office */
#feeBox .fee-choice:has(#modeOnline:checked) #modeOffice + .choice {
    border-color: #dee2e6;
}

#feeBox .fee-choice input:focus-visible + .choice { outline: 2px solid #e0a800; }
    </style>
@endonce

<div id="feeBox">

    {{-- flash + validation messages --}}
    @if(session('success'))
        <div class="alert alert-success" style="font-size:17px">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger" style="font-size:17px">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    <h5 class="mb-1">Pay RTI Application Fee (Rs. 10)</h5>

    {{-- office already recorded the payment --}}
    @if($officeRecorded)
        <div class="alert alert-success" style="font-size:17px">
            <b>Payment recorded by the office.</b><br>
            Mode: <b>{{ $methodNames[(int) $payment->payment_method] ?? 'Offline' }}</b>
            @if($payment->cash_receipt_no) &middot; Echallan No: <b>{{ $payment->cash_receipt_no }}</b>@endif
        </div>
    @endif

    {{-- applicant already reported an e-Challan --}}
    @if($isEchallan)
        <div class="alert {{ $verified ? 'alert-success' : 'alert-info' }}" style="font-size:17px">
            <b>e-Challan details submitted.</b><br>
           e-Challan No: <b>{{ $payment->cash_receipt_no }}</b>
            &middot; Date: <b>{{ \Carbon\Carbon::parse($payment->cash_receipt_date)->format('d-m-Y') }}</b><br>
            Status: <b>{{ $verified ? 'Verified by the office' : 'Pending verification by the office' }}</b>
            @if($payment->receipt_path)
                &middot; <a href="{{ '/storage/' . str_replace('public/', '', $payment->receipt_path) }}" target="_blank">View receipt</a>
            @endif
        </div>
    @endif

    @if($showOptions)
    <p class="text-muted note-sm mb-3">
        The application will be processed only upon receipt of the fee by the concerned Department.
    </p>

    {{-- Choice --}}
    <div class="row g-2 fee-choice">
        <div class="col-md-5">
            <input type="radio" class="btn-check" name="payMode" id="modeOffice" value="office" autocomplete="off">
            <label class="choice" for="modeOffice">
                <strong>Click - Pay at Office</strong><br>
                <small>Cash, demand draft or bankers cheque</small>
            </label>
        </div>
        <div class="col-md-1 d-flex align-items-center justify-content-center">
            <strong>OR</strong>
        </div>
        <div class="col-md-6">
            <input type="radio" class="btn-check" name="payMode" id="modeOnline" value="online" autocomplete="off" {{ $startOnline ? 'checked' : '' }}>
            <label class="choice" for="modeOnline">
                <strong>Click - Create and Link eChallan Online</strong><br>
                <small>Create the e-Challan on the Goa site and pay online</small>
            </label>
        </div>
    </div>

    {{-- Panel: office --}}
    <div id="panelOffice" class="fee-panel office d-none">
        <p class="mb-2">
            Please pay <b>Rs 10/-</b> at the concerned Department with reference to the Registration Number
            <b>{{ $submissionId->reg_no }}</b> .
        </p>
        <p class="mb-2 text-muted note-sm">
            In accordance with instruction from the General Administration Department (GAD), the fee is collected in offline mode <strong>(via cash against proper receipt or by demand draft or by bankers cheque) payable to
            concerned department as per Rules 3 of the Goa Right to Information (Regulation of Fee
            and Cost) Rules, 2006)</strong> during acceptance of the RTI application until further notice.
        </p>
        <p class="text-muted note-sm">Hence, the application will be processed only upon receipt of application fees by the concerned
        Department.</p>
    </div>

    {{-- Panel: online --}}
    <div id="panelOnline" class="fee-panel online {{ $startOnline ? '' : 'd-none' }}">
        <div class="fee-step">Step 1: Create the e-Challan and pay Rs 10/-</div>
        <p class="text-muted note-sm mb-2">
            The Goa e-Challan site opens in a new window.
            Not sure how? See the
             <a href="../How_to_pay_online_RTI_fees.pdf" target="_blank" download>How to pay online</a> guide.
        </p>
        <a id="btnEchallan" class="btn btn-success"
           href="https://echallanpg.goa.gov.in/QuickPayOnlinePayment"
           target="_blank" rel="noopener noreferrer">
            Create e-Challan Online
        </a>

        <div id="step2" class="mt-4">
            <hr>
            <div class="fee-step">Step 2: {{ $isEchallan ? 'Correct your e-Challan details' : 'Enter your e-Challan details' }}</div>

            <form id="receiptForm" method="POST" action="{{ route('rti.fee.echallan') }}" enctype="multipart/form-data" novalidate>
                @csrf
                <input type="hidden" name="reg_no" value="{{ $submissionId->reg_no }}">
                <input type="hidden" name="from" value="{{ request('from') }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="echallan_no">e-Challan Number <span class="text-danger">*</span>
                            <small class="text-primary" style="font-size:15px">(12 digits)</small>
                        </label>
                        <input type="text" id="echallan_no" name="echallan_no" maxlength="12" minlength="12"
                            inputmode="numeric" pattern="[0-9]{12}" autocomplete="off"
                            oninput="this.value=this.value.replace(/\D/g,'').slice(0,12)"
                            class="form-control @error('echallan_no') is-invalid @enderror"
                            value="{{ old('echallan_no', $isEchallan ? ($payment->cash_receipt_no ?? '') : '') }}" required>
                        @error('echallan_no')<div class="invalid-msg">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="echallan_date">Receipt Date</label>
                        <input type="text" id="echallan_date" name="echallan_date" maxlength="10" autocomplete="off"
                               placeholder="DD-MM-YYYY"
                               class="form-control @error('echallan_date') is-invalid @enderror"
                               value="{{ $prefDate }}" required>
                        @error('echallan_date')<div class="invalid-msg">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Amount</label>
                        <input type="text" class="form-control" value="₹10.00" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Paid Through</label>
                        <input type="text" class="form-control" value="e-Challan (GAD)" readonly>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="receipt_file">
                            Upload e-Challan Receipt (PDF)
                            <span class="text-danger">*</span>
                            <small class="text-primary" style="font-size:15px">(File Type .pdf, Max Size: 1MB)</small>
                        </label>
                        <input type="file" id="receipt_file" name="receipt_file" accept="application/pdf"
                               class="form-control @error('receipt_file') is-invalid @enderror" required>
                        @error('receipt_file')<div class="invalid-msg">{{ $message }}</div>@enderror
                        <div id="fileErr" class="invalid-msg d-none"></div>
                    </div>
                    <div class="col-12">
                        <button type="submit" id="btnSubmitEchallan" class="btn btn-dark w-100">
                            {{ $isEchallan ? 'Update Details' : 'Submit' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>

@if($showOptions)
<script>
    if (!window.jQuery) { document.write('<script src="https://code.jquery.com/jquery-3.6.4.min.js"><\/script>'); }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js"></script>
<script>
(function () {
    var office = document.getElementById('modeOffice');
    var online = document.getElementById('modeOnline');
    if (!office || !online) { return; }

    var panelOffice = document.getElementById('panelOffice');
    var panelOnline = document.getElementById('panelOnline');

    function show() {
        panelOffice.classList.toggle('d-none', !office.checked);
        panelOnline.classList.toggle('d-none', !online.checked);
    }
    office.addEventListener('change', show);
    online.addEventListener('change', show);
    show();

    // e-Challan site in a separate window; popup blocked -> normal new tab
    document.getElementById('btnEchallan').addEventListener('click', function (e) {
        var w = window.open(this.href, 'echallanWindow',
            'width=1100,height=800,left=100,top=60,scrollbars=yes,resizable=yes');
        if (w) { w.opener = null; w.focus(); e.preventDefault(); }
    });

    // Date picker (same plugin and format as the department screens)
    if (window.jQuery && jQuery.fn.datepicker) {
        jQuery('#echallan_date').datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            todayHighlight: true,
            endDate: new Date(),
            container: '#feeBox',
            orientation: 'bottom auto'
        });
    }

    // client-side checks (server validates again)
    var form = document.getElementById('receiptForm');
    form.addEventListener('submit', function (e) {
        var f   = document.getElementById('receipt_file').files[0];
        var err = document.getElementById('fileErr');
        var msg = '';
        var no = document.getElementById('echallan_no').value.trim();
        if (!no) { msg = 'Please enter the e-Challan number.'; }
        else if (!/^\d{12}$/.test(no)) { msg = 'The e-Challan number must be 12 digits only. Ex. 202600709317'; }
        else if (!/^\d{2}-\d{2}-\d{4}$/.test(document.getElementById('echallan_date').value.trim())) { msg = 'Please select the receipt date (DD-MM-YYYY).'; }
        else if (!f) { msg = 'Please upload the e-Challan receipt (PDF).'; }
        else if (f.type !== 'application/pdf') { msg = 'Please upload a PDF file only.'; }
        else if (f.size > 1024 * 1024) { msg = 'The receipt must not be larger than 1MB.'; }

        if (msg) {
            e.preventDefault();
            err.textContent = msg;
            err.classList.remove('d-none');
            return;
        }
        document.getElementById('btnSubmitEchallan').disabled = true;   // no double submit
    });
})();
</script>
@endif