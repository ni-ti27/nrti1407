{{-- ============================================================
     Treasury Payment result: Success / Failure / Pending
     (DBIM / GIGW 3.0, WCAG 2.1 AA)
     Same layout as Filed-Success: note box left, card right.
     Styles: section 50 (frame) + 60 (status badges) + 65 (note, card, buttons)
             + 90 (columns) + 106 (error box) + 108 (details list)
             + 109 (success box) + 110 (warning box)
             in public/css/dbim.css
     No inline styles, no jQuery. Works with JS off.
     ============================================================ --}}
@extends('layouts.app')

@section('title', 'Treasury Payment | RTI Online, General Administration Department (GAD)')

@section('content')
@php
    if ($status_code == 'F') {
        $st = 'Failure';
        $title = 'Payment Failure';
        $alertClass = 'alert-danger';
        $alertRole = 'alert';
        $badgeClass = 'dbim-pv-badge--error';
    } elseif ($status_code == 'S') {
        $st = 'Success';
        $title = 'Payment Success';
        $alertClass = 'alert-success';
        $alertRole = 'status';
        $badgeClass = 'dbim-pv-badge--success';
    } else {
        $st = 'Pending';
        $title = 'Payment Pending';
        $alertClass = 'alert-warning';
        $alertRole = 'status';
        $badgeClass = 'dbim-pv-badge--pending';
    }
@endphp

<div class="dbim-sd">
    <section class="dbim-sd-section" aria-labelledby="paymentHeading">
        <div class="dbim-sd-wrap">
            <div class="dbim-lp">

                {{-- Left: note --}}
                <aside class="dbim-lp-side" aria-label="Note">
                    <div class="dbim-fa-note">
                        <svg class="dbim-fa-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                        <div class="dbim-fa-note__body">
                            @if($additionalPaymentFlag == true)
                                <p>Please note down the details</p>
                            @else
                                <p>Please note down the details of Registration</p>
                            @endif
                        </div>
                    </div>
                </aside>

                {{-- Right: details card. The only <h1> of the page. --}}
                <div class="dbim-fa-card">
                    {{-- Status box (same look as the error / success summary). Holds the only <h1>. --}}
                    <div class="alert {{ $alertClass }}" role="{{ $alertRole }}">
                        <h1 id="paymentHeading" class="alert-heading">{{ $title }}</h1>
                        @if($status_code == 'S' && $additionalPaymentFlag == false)
                            <p class="mb-0">RTI Request Filed Successfully</p>
                        @endif
                    </div>

                    {{-- Registration details --}}
                    <h2 class="dbim-fa-card__title dbim-su-subtitle">Registration Details</h2>
                    <dl class="dbim-su-dl">
                        <div class="dbim-su-row">
                            <dt>Registration Number</dt>
                            <dd>{{ $newRegNumber }}</dd>
                        </div>
                        <div class="dbim-su-row">
                            <dt>Name</dt>
                            <dd>{{ $query->name }}</dd>
                        </div>
                        <div class="dbim-su-row">
                            <dt>Date &amp; Time of Transaction</dt>
                            <dd>{{ $payment_date ? $payment_date : '-' }}</dd>
                        </div>
                        <div class="dbim-su-row">
                            <dt>Request Filed with</dt>
                            <dd>{{ $departmentInfo->department }}</dd>
                        </div>
                    </dl>

                    {{-- Payment details --}}
                    @if($paidDetails != null)
                        <h2 class="dbim-fa-card__title dbim-su-subtitle">Payment Details</h2>
                        <dl class="dbim-su-dl">
                            <div class="dbim-su-row">
                                <dt>Echallan Number</dt>
                                <dd>{{ $cin ? $cin : '-' }}</dd>
                            </div>
                            <div class="dbim-su-row">
                                <dt>Amount</dt>
                                <dd>{{ $amount ? $amount : '0' }}</dd>
                            </div>
                            <div class="dbim-su-row">
                                <dt>Transaction Type</dt>
                                <dd>{{ $additionalPaymentFlag == true ? 'Additional Payment for Information' : 'New RTI Application Fee' }}</dd>
                            </div>
                            <div class="dbim-su-row">
                                <dt>Transaction Date</dt>
                                <dd>{{ $payment_date ? $payment_date : '-' }}</dd>
                            </div>
                            <div class="dbim-su-row">
                                <dt>Status</dt>
                                <dd><span class="dbim-pv-badge {{ $badgeClass }}">{{ $st }}</span></dd>
                            </div>
                        </dl>
                    @endif

                    {{-- Contact details --}}
                    <h2 class="dbim-fa-card__title dbim-su-subtitle">Contact Details</h2>
                    <dl class="dbim-su-dl">
                        <div class="dbim-su-row">
                            <dt>Mobile Number</dt>
                            <dd>{{ $query->phone }}</dd>
                        </div>
                        <div class="dbim-su-row">
                            <dt>Email Id</dt>
                            <dd>{{ $query->email }}</dd>
                        </div>
                    </dl>

                    {{-- Actions --}}
                    @if($status_code == 'F')
                        <form name="json_form" method="POST" action="{{ route('payment') }}">
                            @csrf
                            <input name="bsubmit" id="bsubmit" type="hidden" value="Pay Again">
                            <input name="reg_no_details" id="reg_no_details" type="hidden" value="{{ $query->reg_no }}">
                            <input name="addl_payment" id="addl_payment" type="hidden" value="{{ $query->total_amt }}">
                            <input name="pid" id="pid" type="hidden" value="{{ $query->transaction_id }}">
                            <input name="reg_no" id="reg_no" type="hidden" value="{{ $query->reg_no }}">
                            <input name="challan_no" id="challan_no" type="hidden" value="{{ $cin }}">

                            <div class="dbim-fa-actions">
                                <a class="dbim-fa-btn dbim-fa-btn--outline" href="{{ url()->previous() }}">Back to home</a>
                                <button type="submit" class="dbim-fa-btn pay-again">Pay Again</button>
                            </div>
                        </form>
                    @else
                        <div class="dbim-fa-actions">
                            <a class="dbim-fa-btn" href="{{ url()->previous() }}">Back to home</a>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </section>
</div>
@endsection

@if($status_code == 'F')
@push('scripts')
<script>
/* Pay Again: same request as the original page (POST reg_no to the payment route).
   Plain JavaScript, no jQuery. The form itself is still submitted normally. */
(function () {
    'use strict';
    var btn = document.querySelector('.pay-again');
    if (!btn) { return; }
    btn.addEventListener('click', function () {
        fetch('{{ route("payment") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: 'reg_no=' + encodeURIComponent('{{ $query->reg_no }}'),
            credentials: 'same-origin',
            keepalive: true
        }).catch(function () { /* ignored, as in the original */ });
    });
})();
</script>
@endpush
@endif