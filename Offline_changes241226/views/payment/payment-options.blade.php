<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pay RTI Application Fee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/css/bootstrap-datepicker.min.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js"></script>
</head>
<body>
@include('UsersView.header')

@php
    $hasEchallan = $payment && $payment->payment_method == 4;
    $echallanDate = old('echallan_date',
        $hasEchallan && $payment->cash_receipt_date
            ? \Carbon\Carbon::parse($payment->cash_receipt_date)->format('d-m-Y')
            : '');
@endphp

<div class="container" style="margin-top: 0 !important">
  <div class="row justify-content-center">
    <div class="col-md-10" style="margin: 20px 20px">

      <h4>Pay RTI Application Fee (Rs. 10)</h4>
      <p>Registration No.: <strong>{{ $regNo }}</strong></p>

      @if(Session::has('success'))
        <div class="alert alert-success text-center">{{ Session::get('success') }}</div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
          </ul>
        </div>
      @endif

      @if($hasEchallan)
        <div class="alert alert-info">
          e-Challan <strong>{{ $payment->echallan_no }}</strong> submitted on
          {{ $payment->updated_at ? $payment->updated_at->format('d-m-Y H:i') : '' }}.
          {{ $payment->verified_at ? 'Verified by the office.' : 'Awaiting verification by the office.' }}
        </div>
      @endif

      {{-- Shown only after the applicant picks an option --}}
      <div id="msgOnline" class="alert alert-info" style="display:none">
        Pay Rs. 10 online at the GAD e-Challan site, which has opened in a new tab.
        After paying, add your e-Challan number, date and receipt below.
      </div>
      <div id="msgOffice" class="alert alert-warning" style="display:none">
        You chose to pay at the office. Pay Rs. 10 in cash (against a receipt), demand draft or banker's cheque.
      </div>

      <div class="row g-3">
        {{-- Option 1: online (first) --}}
        <div class="col-md-6">
          <div class="card h-100">
            <h5 class="card-header">Option 1: Pay online at GAD (e-Challan)</h5>
            <div class="card-body">
              <p>The e-Challan site opens in a new tab. Read the guide first.</p>
              <a class="btn btn-outline-secondary btn-sm mb-2" target="_blank"
                 href="{{ asset('docs/How_to_pay_RTI_fee_online.pdf') }}">How to pay (PDF)</a>
              <a id="echallanLink" class="btn btn-success w-100" target="_blank" rel="noopener noreferrer"
                 href="https://echallanpg.goa.gov.in/QuickPayOnlinePayment">Pay online at GAD</a>
            </div>
          </div>
        </div>

        {{-- Option 2: office --}}
        <div class="col-md-6">
          <div class="card h-100">
            <h5 class="card-header">Option 2: Pay at office</h5>
            <div class="card-body">
              <p>Cash against a proper receipt, demand draft or banker's cheque. The office records the payment details.</p>
              <button type="button" id="btnOffice" class="btn btn-dark w-100">Pay at office</button>
            </div>
          </div>
        </div>
      </div>

      <br>
      <div class="card">
        <h5 class="card-header">Add e-Challan receipt
          <span class="small text-muted">(enabled after you open the payment site)</span>
        </h5>
        <div class="card-body">
          <form id="echallanForm" method="POST" action="{{ route('payment.echallan') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="reg_no" value="{{ $regNo }}">
            <fieldset id="echallanFields" {{ $hasEchallan ? '' : 'disabled' }}>
              <div class="row g-2">
                <div class="col-md-4">
                  <label for="echallan_no">e-Challan No.<span class="text-danger">*</span></label>
                  <input class="form-control" name="echallan_no" id="echallan_no" maxlength="50"
                         value="{{ old('echallan_no', $payment->echallan_no ?? '') }}">
                </div>
                <div class="col-md-4">
                  <label for="echallan_date">Payment Date<span class="text-danger">*</span></label>
                  <input class="form-control" name="echallan_date" id="echallan_date"
                         placeholder="DD-MM-YYYY" autocomplete="off" value="{{ $echallanDate }}">
                </div>
                <div class="col-md-4">
                  <label for="receipt_file">Receipt (PDF, max 1MB)<span class="text-danger">*</span></label>
                  <input type="file" class="form-control" name="receipt_file" id="receipt_file" accept="application/pdf">
                </div>
              </div>
              <button class="btn btn-dark mt-3">Submit e-Challan details</button>
            </fieldset>
          </form>
        </div>
      </div>

      <div class="text-center mt-3">
        <a href="{{ url('/') }}">Skip for now</a>
      </div>

    </div>
  </div>
</div>

@include('UsersView.footer')

<script>
$(function () {
    var hasEchallan = {{ $hasEchallan ? 'true' : 'false' }};

    $('#echallan_date').datepicker({ format: 'dd-mm-yyyy', autoclose: true, endDate: new Date() });

    // Save the choice without reloading the page
    function savePaymentMode(mode) {
        return fetch("{{ route('payment.choose') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ reg_no: @json($regNo), mode: mode })
        });
    }

    // Online selected: show the online message, open the site (link default), enable receipt fields
    $('#echallanLink').on('click', function () {
        $('#msgOffice').hide();
        $('#msgOnline').show();
        $('#echallanFields').prop('disabled', false);
        savePaymentMode(1);
    });

    // Office selected: show the office message, switch the receipt fields off again
    $('#btnOffice').on('click', function () {
        savePaymentMode(2).then(function (res) {
            if (!res.ok) {
                res.json().then(function (j) { alert(j.message || 'Could not save your choice.'); });
                return;
            }
            $('#msgOnline').hide();
            $('#msgOffice').show();
            if (!hasEchallan) { $('#echallanFields').prop('disabled', true); }
        }).catch(function () {
            alert('Could not save your choice. Please try again.');
        });
    });

    $('#echallanForm').on('submit', function (e) {
        var f = this.receipt_file.files[0];
        if (!this.echallan_no.value.trim() || !this.echallan_date.value.trim() || !f) {
            alert('Please enter e-Challan number, date and upload the receipt.');
            e.preventDefault();
            return;
        }
        if (f.type !== 'application/pdf' || f.size > 1024 * 1024) {
            alert('Upload a PDF of at most 1MB.');
            e.preventDefault();
        }
    });
});
</script>
</body>
</html>