{{-- Shared fee section. Needs $submissionId. Used by single-page (A) and step-2 page (B). --}}
<style>
    .fee-choice .choice { display:block; height:100%; cursor:pointer; padding:12px 14px; border:1px solid #dee2e6; border-radius:6px; background:#fff; }
    .fee-choice .choice small { color:#6c757d; }
    .fee-choice input:checked + .choice { border-color:#125892; background:#f0f6fc; box-shadow:0 0 0 1px #125892; }
    .fee-panel { margin-top:15px; padding:15px; border-radius:6px; font-size:.95rem; }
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
</style>

<div id="feeBox">
    <h5 class="mb-1">Pay RTI Application Fee (Rs. 10)</h5>
    <p class="text-muted note-sm mb-3">
        The application will be processed only upon receipt of the fee by the concerned Department.
    </p>

    {{-- Choice --}}
    <div class="row g-2 fee-choice">
        <div class="col-md-6">
            <input type="radio" class="btn-check" name="payMode" id="modeOffice" value="office" autocomplete="off">
            <label class="choice" for="modeOffice">
                <strong>Pay at Office</strong><br>
                <small>Cash, demand draft or bankers cheque</small>
            </label>
        </div>
        <div class="col-md-6">
            <input type="radio" class="btn-check" name="payMode" id="modeOnline" value="online" autocomplete="off">
            <label class="choice" for="modeOnline">
                <strong>Create eChallan Online (GAD)</strong><br>
                <small>Create the e-Challan on the Goa site and pay online</small>
            </label>
        </div>
    </div>

    {{-- Panel: office --}}
    <div id="panelOffice" class="fee-panel office d-none">
        <p class="mb-2">
            Pay <b>Rs 10/-</b> at the concerned Department. Please quote Registration Number
            <b>{{ $submissionId->reg_no }}</b> when you pay.
        </p>
        <p class="mb-0 text-muted note-sm">
            The fee is collected in offline mode (cash against proper receipt, demand draft or bankers cheque)
            payable to the concerned department as per Rule 3 of the Goa Right to Information
            (Regulation of Fee and Cost) Rules, 2006, during acceptance of the RTI application until further notice.
        </p>
    </div>

    {{-- Panel: online --}}
    <div id="panelOnline" class="fee-panel online d-none">
        <div class="fee-step">Step 1: Create the e-Challan and pay Rs 10/-</div>
        <p class="text-muted note-sm mb-2">
            The Goa e-Challan site opens in a new window.
            Not sure how? See the
            <a href="{{ asset('docs/How_to_pay_RTI_fee_online.pdf') }}" target="_blank">How to pay (PDF)</a> guide.
        </p>
        <a id="btnEchallan" class="btn btn-success"
           href="https://echallanpg.goa.gov.in/QuickPayOnlinePayment"
           target="_blank" rel="noopener noreferrer">
            Create e-Challan Online
        </a>

        {{-- Step 2: visible as soon as Pay Online is selected --}}
        <div id="step2" class="mt-4">
            <hr>
            <div class="fee-step">Step 2: Enter your e-Challan details</div>

            <form id="receiptForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="reg_no" value="{{ $submissionId->reg_no }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">e-Challan Number</label>
                        <input type="text" name="echallan_no" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Receipt Date</label>
                        <input type="text" name="echallan_date" class="form-control" placeholder="DD-MM-YYYY" required>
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
                        <label class="form-label">
                            Upload e-Challan Receipt (PDF)
                            <small class="text-primary" style="font-size:15px">(File Type .pdf, Max Size: 1MB)</small>
                        </label>
                        <input type="file" name="receipt_file" class="form-control" accept="application/pdf" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-dark w-100">Submit</button>
                    </div>
                </div>
            </form>

            <div id="receiptDone" class="d-none text-center">
                <h5 class="text-success">e-Challan Details Submitted</h5>
                <p class="mb-0">
                    Your details for Registration Number <b>{{ $submissionId->reg_no }}</b>
                    have been submitted to the concerned Department.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var office = document.getElementById('modeOffice');
    var online = document.getElementById('modeOnline');
    if (!office || !online) { return; }

    var panelOffice = document.getElementById('panelOffice');
    var panelOnline = document.getElementById('panelOnline');
    var step2       = document.getElementById('step2');
    var form        = document.getElementById('receiptForm');
    var done        = document.getElementById('receiptDone');

    function show() {
        panelOffice.classList.toggle('d-none', !office.checked);
        panelOnline.classList.toggle('d-none', !online.checked);
    }
    office.addEventListener('change', show);
    online.addEventListener('change', show);

    // Open e-Challan in a separate window; popup blocked -> normal new tab
    document.getElementById('btnEchallan').addEventListener('click', function (e) {
        var w = window.open(this.href, 'echallanWindow',
            'width=1100,height=800,left=100,top=60,scrollbars=yes,resizable=yes');
        if (w) { w.opener = null; w.focus(); e.preventDefault(); }
    });

    // UI only: nothing is saved. To go live, remove this handler and set
    // the form's method="POST" action="{{ url('/payment/echallan') }}" (your saveEchallan route).
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        form.classList.add('d-none');
        done.classList.remove('d-none');
    });
})();
</script>