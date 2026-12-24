<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $type === 'additional' ? 'Filed-Success' : 'Offline Payment Notice' }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>

<style>
  .container.notice-wrap {
    margin-top: 40px !important;     /* gap below the header */
    margin-bottom: 50px !important;  /* gap above the footer */
}

.notice-card {
    border: 1px solid #e6d28a;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;

}

    .notice-header {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px 28px;
        background: #fff3cd;
        border-bottom: 3px solid #d9b313;
    }

    .notice-header svg {
        flex: 0 0 auto;
        width: 44px;
        height: 44px;
    }

    .notice-header h3 {
        margin: 0;
        font-size: 1.6rem;
        font-weight: 700;
        color: #6b5200;
    }

    .notice-body {
        padding: 28px 32px 8px;
        font-size: 1.2rem;
        line-height: 1.75;
        color: #2b2b2b;
    }

    .notice-body p { margin-bottom: 16px; }

    .notice-highlight {
        background: #fff3cd;
        padding: 2px 8px;
        border-radius: 4px;
        font-weight: 700;
        color: #6b5200;
        white-space: nowrap;
    }

    .notice-reg {
        margin: 8px 32px 0;
        padding: 14px 18px;
        background: #f4f8fb;
        border-left: 4px solid #2f7fb5;
        border-radius: 4px;
        font-size: 1.2rem;
    }

    .notice-footer {
        display: flex;
        justify-content: flex-end;
        padding: 20px 32px 28px;
    }

    .notice-footer .btn {
        min-width: 160px;
        padding: 12px 32px;
        font-size: 1.15rem;
        font-weight: 600;
        border-radius: 6px;
    }

    @media (max-width: 576px) {
        .notice-header h3 { font-size: 1.3rem; }
        .notice-body { font-size: 1.05rem; padding: 20px; }
        .notice-reg { margin: 8px 20px 0; }
        .notice-footer { padding: 16px 20px 24px; }
        .notice-footer .btn { width: 100%; }
    }
</style>

<body>

    @include('UsersView.header')

    <div class="container notice-wrap">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-md-11">

                <div class="notice-card">

                    <div class="notice-header">
                        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 3L2 20h20L12 3z" fill="#f0b400" stroke="#6b5200" stroke-width="1.5" stroke-linejoin="round"/>
                            <rect x="11.1" y="9" width="1.8" height="6" rx="0.9" fill="#3b2f00"/>
                            <circle cx="12" cy="17.2" r="1.1" fill="#3b2f00"/>
                        </svg>
                        <h3>Important Notice – Offline {{ $type === 'additional' ? 'Additional ' : 'Application ' }}Payment</h3>
                    </div>

                    <div class="notice-body">
                        <p>
                            For Enabling Online eChallan Payments, the RTI Online Server technical upgradation
                            is underway to process the required Vulnerability Assessment (VA) Clearance.
                        </p>

                        @if ($type === 'additional')
                            <p>
                                  Therefore, in accordance with instruction from the General Administration Department (GAD),
                            the RTI additional fee will be collected by the concerned Department in offline mode <strong>
                            (via cash against proper receipt or by demand draft or by bankers cheque payable to
                            concerned department as per Rules 3 of the Goa Right to Information (Regulation of Fee
                            and Cost) Rules, 2006) or through e-Challen PG portal
                            (<a href="https://echallanpg.goa.gov.in/QuickPayOnlinePayment"
                   target="_blank" rel="noopener noreferrer"
                   class="text-break">https://echallanpg.goa.gov.in/QuickPayOnlinePayment</a>)</strong> during disposal of the RTI
                            application until further notice.
                            </p>
                        @else
                            <p>
                            Therefore, in accordance with instruction from the General Administration Department (GAD),
                            the RTI application fee of Rs 10/- will be collected by the concerned Department in offline mode <strong>
                            (via cash against proper receipt or by demand draft or by bankers cheque payable to
                            concerned department as per Rules 3 of the Goa Right to Information (Regulation of Fee
                            and Cost) Rules, 2006) or through e-Challen PG portal
                            (<a href="https://echallanpg.goa.gov.in/QuickPayOnlinePayment"
                   target="_blank" rel="noopener noreferrer"
                   class="text-break">https://echallanpg.goa.gov.in/QuickPayOnlinePayment</a>)</strong> during acceptance of the RTI
                            application until further notice.
                            </p>
                        @endif
                    </div>

                    @if ($type === 'additional')
                        <div class="notice-reg">
                            Registration Number: <strong>{{ $regNo }}</strong>
                        </div>

                        <div class="notice-footer">
                            <a href="javascript:history.back()" class="btn btn-primary">Back</a>
                        </div>
                    @else
                        <div class="notice-footer">
                            <a href="{{ $nextUrl }}" class="btn btn-success">Next </a>
                        </div>
                    @endif

                </div>

            </div>
        </div>
    </div>

    @include('UsersView.footer')

</body>
</html>