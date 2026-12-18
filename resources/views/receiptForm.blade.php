<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Submit e-Challan Receipt</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="p-4">
<div class="container" style="max-width: 760px">
    <div class="card">
        <div class="card-body">

            <h4 class="text-center">Online Application Fee Details</h4>
            <p class="text-center text-muted">
                Enter the details from your e-Challan receipt after payment
            </p>
            <p class="text-center">Registration Number: <b>{{ $regNo }}</b></p>

            <form method="POST" action="{{ route('rti.payment.receipt.submit') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="reg_no" value="{{ $regNo }}">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">e-Challan Receipt / GRN Number</label>
                        <input type="text" name="receipt_no" class="form-control">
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
                        <input type="text" name="collected_by" class="form-control" value="e-Challan (GAD)" readonly>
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
            </form>

        </div>
    </div>
</div>
</body>
</html>