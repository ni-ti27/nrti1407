{{-- OPTION B, PAGE 2: pay application fee --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <base href="{{ url('/') }}/">
    <title>Pay Application Fee</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        .container.mt-5 { border-bottom: none; margin-top: 0 !important; }
        .btn-rti { color: #fff; background-color: #125892; }
        .rti-wrap { font-size: 16px; line-height: 1.5; }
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

                        {{-- Small reminder of what is being paid for --}}
                        <div class="p-3 mb-4 rounded" style="background:#f6f9fc; border:1px solid #dbe7f3">
                            Registration Number: <b>{{ $submissionId->reg_no }}</b><br>
                            Request Filed with: <b>{{ $departmentInfo->department ?? '' }}</b>
                        </div>

                        @include('rti._fee_options', ['submissionId' => $submissionId, 'payment' => $payment ?? null])

                        <hr class="my-4">
                        <a class="btn btn-outline-secondary" href="{{ $backUrl ?? route('rti.success', $submissionId->id) }}">Back</a>
                        <a class="btn btn-rti" href="{{ session('new_request_url', url('/')) }}">File New Request</a>
                        <a class="btn btn-rti" href="/">Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('UsersView.footer')
</body>
</html>