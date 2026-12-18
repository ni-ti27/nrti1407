{{-- OPTION B, PAGE 1: request filed + details + button to the fee page --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <base href="{{ url('/') }}/">
    <title>Filed-Success</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        .container.mt-5 { border-bottom: none; margin-top: 0 !important; }
        .btn-rti { color: #fff; background-color: #125892; }
        .rti-wrap { font-size: 16px; line-height: 1.5; }
        .rti-wrap h2 { font-size: 30px; }
        .rti-wrap .btn { font-size: 16px; padding: .55rem 1.1rem; }
    </style>
</head>
<body>
    @include('UsersView.header')

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-12">
                <div class="card" style="margin: 20px">
                    <div class="card-body rti-wrap">

                        <h2 class="mb-0">Success</h2>
                        <p class="text-success mb-3">RTI Request Filed Successfully</p>

                        <p class="mb-2">Please note down the details of Registration</p>
                        <table class="table table-bordered">
                            <tr><th style="color: rgb(63, 138, 209)">Registration Number</th><td><b>{{ $submissionId->reg_no }}</b></td></tr>
                            <tr><th style="color: rgb(63, 138, 209)">Name</th><td><b>{{ $submissionId->name }}</b></td></tr>
                            <tr><th style="color: rgb(63, 138, 209)">Request Filed with</th><td><b>{{ $departmentInfo->department ?? '' }}</b></td></tr>
                            <tr><th colspan="2" class="text-center">Contact Details</th></tr>
                            <tr><th style="color: rgb(63, 138, 209)">Mobile Number</th><td><b>{{ $submissionId->mobile_no }}</b></td></tr>
                            <tr><th style="color: rgb(63, 138, 209)">Email Id</th><td><b>{{ $submissionId->email_id }}</b></td></tr>
                        </table>

                        @if($submissionId->is_bpl == 0)
                            <div class="alert alert-warning">
                                Next step: pay the RTI application fee of Rs. 10. The application will be
                                processed only after the Department receives the fee.
                            </div>
                            <a class="btn btn-success w-100 mb-3"
                               href="{{ route('rti.fee', $submissionId->id) }}">
                                Proceed to Pay Application Fee
                            </a>
                        @endif
                        <a class="btn btn-rti" href="/">Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('UsersView.footer')
</body>
</html>