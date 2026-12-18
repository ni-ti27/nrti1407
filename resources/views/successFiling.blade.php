<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>Filed-Success</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>

<style>
    .img-fluid { max-width: 100%; height: auto; }
    .container.mt-5 { border-bottom: none; margin-top: 0 !important; }
    .payment-box { margin: 15px 2%; }

    .pay-msg {
        display: none;
        margin: 0 0 15px 0;
        padding: 15px;
        border-radius: 4px;
        color: #333;
    }
    .pay-msg.office { border: 1px solid #e0a800; border-left: 5px solid #e0a800; background-color: #fff8e1; }
    .pay-msg.online { border: 1px solid #0b7285; border-left: 5px solid #0b7285; background-color: #e3fafc; }
    .pay-msg h5 { font-weight: bold; margin-bottom: 10px; }
    .pay-option.selected { border: 2px solid #125892; }

    #receiptBox { margin: 0 0 15px 0; }
    #receiptFields:disabled { opacity: 0.55; }
    #lockNote { padding: 10px 15px; border-radius: 4px; margin-bottom: 15px; }
    #lockNote.locked   { background: #f1f3f5; border: 1px solid #ced4da; color: #495057; }
    #lockNote.unlocked { background: #ebfbee; border: 1px solid #8ce99a; color: #2b8a3e; }
    #receiptDone { display: none; }
</style>

<body>

    @include('UsersView.header')

    <div>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8 col-12">

                    <div class="card" style="margin: 20px">

                        <div class="container-sm bg-green" style="margin: 1%">
                            <h2><span>Success</span></h2>
                            <span style="color: green">RTI Request Filed Successfully</span>
                        </div>

                        {{-- Application fee payment options: non-BPL applicants only --}}
                        @if($submissionId->is_bpl == 0)

                            <div class="payment-box">
                                <h5>Pay RTI Application Fee (Rs. 10)</h5>
                                <p>
                                    Please choose how you will pay. The application will be processed only
                                    upon receipt of the application fee by the concerned Department.
                                </p>

                                {{-- Option cards --}}
                                <div class="row">
                                    <div class="col-md-6" style="margin-bottom: 15px">
                                        <div class="card pay-option" id="cardOffice">
                                            <h5 class="card-header">Option 1: Pay at Office</h5>
                                            <div class="card-body">
                                                <p>
                                                    Cash against a proper receipt, demand draft or bankers cheque,
                                                    paid to the concerned Department.
                                                </p>
                                                <button type="button" id="btnOffice" class="btn btn-dark w-100">
                                                    Pay at Office
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6" style="margin-bottom: 15px">
                                        <div class="card pay-option" id="cardOnline">
                                            <h5 class="card-header">Option 2: Create Echallan (GAD)</h5>
                                            <div class="card-body">
                                                <p>
                                                    Opens the Goa e-Challan site in a new window, where you can
                                                    create the e-Challan and pay online. Then enter the e-Challan
                                                    details below.
                                                </p>
                                                <a id="btnEchallan"
                                                   class="btn btn-success w-100"
                                                   href="https://echallanpg.goa.gov.in/QuickPayOnlinePayment"
                                                   target="_blank"
                                                   rel="noopener noreferrer">
                                                    Create Echallan (GAD)
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Message: Pay at office --}}
                                <div id="msgOffice" class="pay-msg office">
                                    <h5>You chose to make payment at office</h5>
                                    <p>
                                        The RTI application fee of Rs 10/- will be collected by the concerned
                                        Department in offline mode
                                        <strong>(via cash against proper receipt or by demand draft or by bankers
                                        cheque) payable to concerned department as per Rule 3 of the Goa Right to
                                        Information (Regulation of Fee and Cost) Rules, 2006</strong> </strong>
                                        during acceptance of the RTI application until further notice.
                                    </p>
                                    <p class="mb-0">
                                        Please quote Registration Number <b>{{ $submissionId->reg_no }}</b> when you pay.
                                    </p>
                                </div>

                                {{-- Message: e-Challan --}}
                                <div id="msgOnline" class="pay-msg online">
                                    <h5>e-Challan (GAD) site opened in a new window</h5>
                                    <p>
                                        Create the e-Challan for Rs 10/- and pay it in the new window. After payment,
                                        come back to this window and enter the e-Challan details below.
                                    </p>
                                    <p class="mb-0">
                                        Not sure how? See the
                                        <a href="{{ asset('docs/How_to_pay_RTI_fee_online.pdf') }}" target="_blank">
                                            How to pay (PDF)
                                        </a> guide.
                                    </p>
                                </div>

                                {{-- Receipt details form: disabled until e-Challan is opened --}}
                                <div id="receiptBox" class="card">
                                    <div class="card-body">
                                        <h5 class="text-center">Online Application Fee Details</h5>
                                        <p class="text-center text-muted">
                                            Enter the details from your e-Challan receipt after payment
                                        </p>

                                        <div id="lockNote" class="locked text-center">
                                            This form will be enabled after you open the e-Challan site
                                            (Option 2: Create Echallan).
                                        </div>

                                        <form id="receiptForm" enctype="multipart/form-data">
                                            <fieldset id="receiptFields" disabled>
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label">e-Challan Number</label>
                                                        <input type="text" name="echallan_no" class="form-control">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Receipt Date</label>
                                                        <input type="text" name="receipt_date" class="form-control" placeholder="DD-MM-YYYY">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Amount</label>
                                                        <input type="text" name="amount" class="form-control" value="₹10.00">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Paid Through</label>
                                                        <input type="text" class="form-control" value="e-Challan (GAD)" readonly>
                                                    </div>
                                                    <div class="col-12 text-center">
                                                        <label class="form-label">
                                                            Upload e-Challan Receipt (PDF)
                                                            <small style="color: blue">(File Type .pdf, Max Size: 1MB)</small>
                                                        </label>
                                                        <input type="file" name="receipt_pdf" class="form-control" accept="application/pdf">
                                                    </div>
                                                    <div class="col-12">
                                                        <button type="submit" class="btn btn-dark w-100">Submit</button>
                                                    </div>
                                                </div>
                                            </fieldset>
                                        </form>

                                        <div id="receiptDone" class="text-center">
                                            <h5 style="color: green">e-Challan Details Submitted</h5>
                                            <p class="mb-0">
                                                Your e-Challan details for Registration Number
                                                <b>{{ $submissionId->reg_no }}</b> have been submitted to the
                                                concerned Department.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        @endif

                        <span style="margin-left: 2%">
                            Please note down the details of Registration
                        </span>

                        <div class="card-body">

                            <table class="table table-bordered">
                                <tr>
                                    <th style="color: rgb(63, 138, 209)">Registration Number</th>
                                    <td><b>{{ $submissionId->reg_no }}</b></td>
                                </tr>
                                <tr>
                                    <th style="color: rgb(63, 138, 209)">Name</th>
                                    <td><b>{{ $submissionId->name }}</b></td>
                                </tr>
                                <tr>
                                    <th style="color: rgb(63, 138, 209)">Request Filed with</th>
                                    <td><b>{{ $departmentInfo->department ?? '' }}</b></td>
                                </tr>
                                <tr class="justify-content-center">
                                    <th colspan="2" style="text-align: center"><span>Contact Details</span></th>
                                </tr>
                                <tr>
                                    <th style="color: rgb(63, 138, 209)">Mobile Number</th>
                                    <td><b>{{ $submissionId->mobile_no }}</b></td>
                                </tr>
                                <tr>
                                    <th style="color: rgb(63, 138, 209)">Email Id</th>
                                    <td><b>{{ $submissionId->email_id }}</b></td>
                                </tr>
                            </table>

                            <div class="col-md-9" style="padding-bottom: 2%">
                                <a class="btn btn-primary"
                                   id="treeviewtitle"
                                   href="{{ url()->previous() }}"
                                   style="margin: auto; color: white; background-color: #125892; border: 16%;">
                                    File New Request
                                </a>
                                &nbsp;&nbsp;
                                <a class="btn btn-primary"
                                   style="margin: auto; color: white; background-color: #125892; border: 16%;"
                                   href="/">
                                    Home
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @include('UsersView.footer')

    <script>
        (function () {
            var btnOffice   = document.getElementById('btnOffice');
            var btnEchallan = document.getElementById('btnEchallan');
            if (!btnOffice || !btnEchallan) { return; }   // BPL: no payment section

            var msgOffice     = document.getElementById('msgOffice');
            var msgOnline     = document.getElementById('msgOnline');
            var cardOffice    = document.getElementById('cardOffice');
            var cardOnline    = document.getElementById('cardOnline');
            var receiptForm   = document.getElementById('receiptForm');
            var receiptFields = document.getElementById('receiptFields');
            var receiptDone   = document.getElementById('receiptDone');
            var lockNote      = document.getElementById('lockNote');

            function setFormEnabled(enabled) {
                receiptFields.disabled = !enabled;
                lockNote.className = (enabled ? 'unlocked' : 'locked') + ' text-center';
                lockNote.textContent = enabled
                    ? 'Form enabled. After paying on the e-Challan site, enter your e-Challan details below.'
                    : 'This form will be enabled after you open the e-Challan site (Option 2: Create Echallan).';
            }

            function choose(which) {
                var office = (which === 'office');
                msgOffice.style.display = office ? 'block' : 'none';
                msgOnline.style.display = office ? 'none'  : 'block';
                cardOffice.classList.toggle('selected', office);
                cardOnline.classList.toggle('selected', !office);
                setFormEnabled(!office);
            }

            btnOffice.addEventListener('click', function () {
                choose('office');
            });

            // Open echallanpg in a separate WINDOW (not a tab).
            // If the browser blocks the popup, the link's normal target="_blank"
            // opens it in a new tab instead.
            btnEchallan.addEventListener('click', function (e) {
                var w = window.open(this.href, 'echallanWindow',
                                    'width=1100,height=800,left=100,top=60,scrollbars=yes,resizable=yes');
                if (w) {
                    w.opener = null;
                    w.focus();
                    e.preventDefault();
                }
                choose('online');
            });

            // UI only: no saving, just show the confirmation
            receiptForm.addEventListener('submit', function (e) {
                e.preventDefault();
                receiptForm.style.display = 'none';
                lockNote.style.display = 'none';
                receiptDone.style.display = 'block';
            });
        })();
    </script>

</body>
</html>