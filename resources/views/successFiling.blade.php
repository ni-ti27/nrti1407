{{-- ============================================================
     RTI Request Filed: Success  (DBIM / GIGW 3.0, WCAG 2.1 AA)
     Same layout as Applicant Login: note box on the left, card on the right.
     Styles: section 50 (frame) + 65 (note, help, card, buttons) + 90 (two columns)
             + 108 (details list, link-button fix) in public/css/dbim.css
     No inline styles, no scripts.
     ============================================================ --}}
@extends('layouts.app')

@section('title', 'RTI Request Filed Successfully | RTI Online, General Administration Department (GAD)')

@section('content')

<div class="dbim-sd">
    <section class="dbim-sd-section" aria-labelledby="successHeading">
        <div class="dbim-sd-wrap">
            <div class="dbim-lp">

                {{-- Left: note and help --}}
                <aside class="dbim-lp-side" aria-label="About your registration">
                    <div class="dbim-fa-note">
                        <svg class="dbim-fa-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                        <div class="dbim-fa-note__body">
                            <p><strong>Note:</strong></p>
                            <ul>
                                <li>Please note down the <strong>Registration Number</strong>.</li>
                                <li>You will need it to check <strong>Application Status</strong> or to submit a <strong>First Appeal</strong>.</li>
                            </ul>
                        </div>
                    </div>
                </aside>

                {{-- Right: details card. The only <h1> of the page. --}}
                <div class="dbim-fa-card">
                    <h1 id="successHeading" class="dbim-fa-title">Success</h1>

                    <div class="alert alert-success" role="status">
                        <p class="alert-heading">RTI Request Filed Successfully</p>
                        <p class="mb-0">Please note down the details of Registration.</p>
                    </div>

                    <dl class="dbim-su-dl">
                        <div class="dbim-su-row">
                            <dt>Registration Number</dt>
                            <dd>{{ $submissionId->reg_no }}</dd>
                        </div>
                        <div class="dbim-su-row">
                            <dt>Name</dt>
                            <dd>{{ $submissionId->name }}</dd>
                        </div>
                        <div class="dbim-su-row">
                            <dt>Request Filed with</dt>
                            <dd>{{ $departmentInfo->department }}</dd>
                        </div>
                    </dl>

                    <h2 class="dbim-fa-card__title dbim-su-subtitle">Contact Details</h2>
                    <dl class="dbim-su-dl">
                        <div class="dbim-su-row">
                            <dt>Mobile Number</dt>
                            <dd>{{ $submissionId->mobile_no }}</dd>
                        </div>
                        <div class="dbim-su-row">
                            <dt>Email Id</dt>
                            <dd>{{ $submissionId->email_id }}</dd>
                        </div>
                    </dl>

                    <div class="dbim-fa-actions">
                        <a class="dbim-fa-btn dbim-fa-btn--outline" href="/">Home</a>
                        <a class="dbim-fa-btn" href="{{ url()->previous() }}">File New Request</a>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>
@endsection