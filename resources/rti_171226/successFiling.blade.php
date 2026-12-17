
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

    <div>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-8 col-12">

                    <div class="card" style="margin: 20px">

                        <div class="container-sm bg-green" style="margin: 1%">
                            <h2><span>Success</span></h2>
                            <span style="color: green">
                                RTI Request Filed Successfully
                            </span>
                        </div>

                        {{-- Offline Payment Notice for Non-BPL Applicants --}}
                        @if($submissionId->is_bpl == 0 && $submissionId->payment_mode == 2)

                            <div class="offline-payment-notice">

                                <h5>Important Notice – Offline Application Payment</h5>
                                <p>
                                    For Enabling Online eChallan Payments, the RTI Online Server technical upgradation
                                    is underway to process the required Vulnerability Assessment (VA) Clearance.
                                </p>
                                <p>
                                    Therefore, in accordance with instruction from the General Administration Department (GAD),
                                    the RTI application fee of Rs 10/- will be collected by the concerned Department in offline mode
                                    <strong>(via cash against proper receipt or by demand draft or by bankers cheque) payable to
                                    concerned department as per Rules 3 of the Goa Right to Information (Regulation of Fee
                                    and Cost) Rules, 2006)</strong> during acceptance of the RTI application until further notice.

                                </p>
                                <p>
                                    Hence, the application will be processed only upon receipt of application fees by the concerned
                                    Department.
                                </p>
                            </div>

                        @endif

                        <span style="margin-left: 2%">
                            Please note down the details of Registration
                        </span>

                        <div class="card-body">

                            <table class="table table-bordered">

                                <tr>
                                    <th style="color: rgb(63, 138, 209)">
                                        Registration Number
                                    </th>
                                    <td>
                                        <b>{{ $submissionId->reg_no }}</b>
                                    </td>
                                </tr>

                                <tr>
                                    <th style="color: rgb(63, 138, 209)">
                                        Name
                                    </th>
                                    <td>
                                        <b>{{ $submissionId->name }}</b>
                                    </td>
                                </tr>

                                <tr>
                                    <th style="color: rgb(63, 138, 209)">
                                        Request Filed with
                                    </th>
                                    <td>
                                        <b>{{ $departmentInfo->department }}</b>
                                    </td>
                                </tr>

                                <tr class="justify-content-center">
                                    <th colspan="2" style="text-align: center">
                                        <span>Contact Details</span>
                                    </th>
                                </tr>

                                <tr>
                                    <th style="color: rgb(63, 138, 209)">
                                        Mobile Number
                                    </th>
                                    <td>
                                        <b>{{ $submissionId->mobile_no }}</b>
                                    </td>
                                </tr>

                                <tr>
                                    <th style="color: rgb(63, 138, 209)">
                                        Email Id
                                    </th>
                                    <td>
                                        <b>{{ $submissionId->email_id }}</b>
                                    </td>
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

</body>
</html>
