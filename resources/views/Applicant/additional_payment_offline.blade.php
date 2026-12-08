
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>Filed-Success</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>

<style>
    .img-fluid {
        max-width: 100%;
        height: auto;
    }

    .container.mt-5 {
        border-bottom: none;
        margin-top: 0 !important;
    }

    .offline-payment-notice {
        margin: 15px 2%;
        padding: 15px;
        border: 1px solid #e0a800;
        border-left: 5px solid #e0a800;
        background-color: #fff8e1;
        border-radius: 4px;
        color: #333;
    }

    .offline-payment-notice h5 {
        color: #856404;
        font-weight: bold;
        margin-bottom: 10px;
    }
</style>

<body>

    @include('UsersView.header')

   <div class="container mt-4 mb-4">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card">
                <div class="card-body p-3">

                    <div class="alert alert-warning mt-3"
                         style="border-left: 4px solid #d9b313;
                                background-color: #fff9e6;
                                border-color: #d9b313;
                                padding: 15px;">

                        <h5 style="color: #806719; font-weight: bold;">
                            Important Notice – Offline Payment
                        </h5>

                        <p class="mb-0">
                            As the Server Vulnerability Assessment (VA) is currently underway,
                            the RTI additional information will be collected by concerned Dept.
                            in offline mode (via cash receipt) during disposal of RTI application
                            until further notice, in accordance with instructions from the
                            General Administration Department (GAD).
                        </p>

                    </div>

                    <p>
                        Registration Number:
                        <strong>{{ $regNo }}</strong>
                    </p>

                    <a href="javascript:history.back()" class="btn btn-primary">
                        Back
                    </a>

                </div>
            </div>

        </div>
    </div>
</div>

    @include('UsersView.footer')

</body>
</html>

