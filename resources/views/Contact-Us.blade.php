{{-- ============================================================
     Contact Us  (DBIM / GIGW 3.0, same look as the Search for Department page)
     Styles: section 50 (page frame, grey band, white card, heading)
             + section 51 (contact details, map) in public/css/dbim.css
     Layout: grey (Linen) band outside, ONE white card inside.
     ============================================================ --}}
@extends('layouts.app')

@section('title', 'Contact Us | RTI Online, Government of Goa')

@section('content')
<div class="dbim-sd">
    <section class="dbim-sd-section" aria-labelledby="contactHeading">
        <div class="dbim-sd-wrap">
            <div class="dbim-sd-card">

                {{-- Main heading of the page: the only one with the blue bar --}}
                <h1 id="contactHeading" class="dbim-sd-heading">Contact Us</h1>

                {{-- Note --}}
                <div class="dbim-ct-note" role="note">
                    <strong>Note:</strong>
                    If the applicant's query doesn't get resolved through
                    <strong>@obfuscateEmail('support.rtionline@goa.gov.in')</strong>
                    then they may contact below mentioned officials.
                </div>

                <hr class="dbim-sd-divider">

                <div class="dbim-ct-grid">

                    {{-- Contact details --}}
                    <section aria-labelledby="detailsHeading">
                        <h2 id="detailsHeading" class="dbim-ct-heading">Contact Details</h2>

                        <dl class="dbim-ct-dl">
                            <div class="dbim-ct-row">
                                <dt>Address</dt>
                                <dd>
                                    <address class="dbim-ct-address">
                                        General Administration Department (GAD),<br>
                                        Government of Goa,<br>
                                        Secretariat, Alto Porvorim,<br>
                                        Porvorim, Penha de Franc,<br>
                                        Goa – 403521, India.
                                    </address>
                                </dd>
                            </div>
                            <!--<div class="dbim-ct-row">
                                <dt>Email</dt>
                                <dd>
                                    <a href="mailto:dir-dip.goa@gov.in">@obfuscateEmail('dir-dip.goa@gov.in')</a>
                                </dd>
                            </div>
                            <div class="dbim-ct-row">
                                <dt>Telephone</dt>
                                <dd>2223157 / 2422675 / 2226047</dd>
                            </div> -->
                        </dl>
                    </section>

                    {{-- Map --}}
                    <section aria-labelledby="mapHeading">
                        <h2 id="mapHeading" class="dbim-ct-heading">Location</h2>

                        <p class="dbim-ct-maplink">
                            <a href="https://www.google.com/maps/search/?api=1&amp;query=General+Administration+Department,+Secretariat,+Alto+Porvorim,+Goa+403521"
                               target="_blank" rel="noopener noreferrer">
                                View larger map<span class="visually-hidden"> (opens in a new tab)</span>
                            </a>
                        </p>
                        <div class="ratio ratio-4x3 dbim-ct-map">
                        <iframe
                            src="https://www.google.com/maps?q=General+Administration+Department,+Secretariat,+Alto+Porvorim,+Goa+403521&output=embed"
                            title="Map showing the location of the General Administration Department (GAD), Secretariat, Porvorim, Goa"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen
                            loading="lazy">
                        </iframe>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </section>
</div>
@endsection