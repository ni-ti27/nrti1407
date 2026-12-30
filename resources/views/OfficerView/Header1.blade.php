{{-- ============================================================
     RTI Online - Officer header (DBIM / GIGW 3.0)
     Order: header (brand, logo, manual, tools, menu)
            -> Reg No. search + name + Logout -> Important line
     Styles : public/css/dbim.css
     ============================================================ --}}
@php
    $role = session('role');
    $cur  = '/' . ltrim(rawurldecode(request()->path()), '/');

    $on    = fn (string $href) => $cur === $href;
    $anyOn = fn (array $hrefs) => in_array($cur, $hrefs, true);

    $manual = null;
    if ($role == 1)                   { $manual = [asset('RTIMIS/Nodal_Module_User_Manual.pdf'), 'Nodal User Manual']; }
    elseif ($role == 2 || $role == 3) { $manual = [asset('RTIMIS/PIO_Module_User_Manual.pdf'),   'PIO/APIO User Manual']; }
    elseif ($role == 4)               { $manual = [asset('RTIMIS/FA_Dept_User_Manual.pdf'),      'FA User Manual']; }
    elseif ($role == 5)               { $manual = [asset('RTIMIS/FA_Dept_User_Manual.pdf'),      'Clerk User Manual']; }
    elseif ($role == 6)               { $manual = [asset('RTIMIS/FA_Dept_User_Manual.pdf'),      'State Information Commissioner Manual']; }

    $navCompact = $role == 1 ? 'dbim-nav--compact' : '';
@endphp

@unless($dbimAssetsLoaded ?? false)
    <link rel="stylesheet" href="{{ asset('Compiled/css/compiled.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dbim.css') }}">
    <script src="{{ asset('Compiled/js/compiled.bundle.min.js') }}"></script>
@endunless

<a class="dbim-skip-link" href="#main-content">Skip to main content</a>
<a class="dbim-skip-link" href="#navbarNav" id="skipToNav">Skip to navigation</a>
<div id="dbimStatus" class="visually-hidden" role="status" aria-live="polite" aria-atomic="true"></div>

<header class="dbim-header dbim-header--officer" role="banner">

    {{-- ===== Row 1 ===== --}}
    <div class="dbim-header__top">
        <div class="container-fluid px-3 px-lg-5">
            <div class="dbim-oh-row">

                <div class="dbim-header__brand dbim-oh-brand d-flex align-items-center gap-4">
                    <img class="dbim-header__emblem" src="{{ asset('images/Emblem_of_Goa.png') }}"
                         alt="Emblem of Goa" width="57" height="100">
                    <span>
                        <span class="gov">Government of Goa</span>
                        <span class="name">RTI Online</span>
                        <span class="tag d-none d-md-block">
                            An Initiative of Department of Information &amp; Publicity, Govt. of Goa
                        </span>
                    </span>
                </div>

                <div class="dbim-header__logo dbim-oh-logo">
                    <a href="https://www.digitalindia.gov.in/" target="_blank" rel="noopener noreferrer"
                       aria-label="Digital India, opens in a new tab">
                        {{-- PASTE 1: your existing Digital India <svg> ... </svg> --}}
                    </a>
                </div>

                @if($manual)
                    <a class="dbim-oh-manual" href="{{ $manual[0] }}" target="_blank" rel="noopener noreferrer">
                        {{ $manual[1] }}
                        <span class="visually-hidden">(PDF, opens in a new tab)</span>
                    </a>
                @endif

                <div class="dbim-header__tools dbim-oh-tools" role="group" aria-label="Utility links">
                    <div class="tool">
                        <a id="skipFromMenu" href="#main-content" title="Skip to main Content" aria-label="Skip to main Content">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 64 64" fill="none" aria-hidden="true" focusable="false">
                                <path d="M57 10H14.5C13.1739 10 11.9021 10.5268 10.9645 11.4645C10.0268 12.4021 9.5 13.6739 9.5 15V25H14.5V15H57V50H14.5V40H9.5V50C9.5 51.3261 10.0268 52.5979 10.9645 53.5355C11.9021 54.4732 13.1739 55 14.5 55H57C58.3261 55 59.5979 54.4732 60.5355 53.5355C61.4732 52.5979 62 51.3261 62 50V15C62 13.6739 61.4732 12.4021 60.5355 11.4645C59.5979 10.5268 58.3261 10 57 10ZM19.5 40V35H2V30H19.5V25L29.5 32.5L19.5 40ZM52 35H34.5V30H52V35ZM52 25H34.5V20H52V25ZM44.5 45H34.5V40H44.5V45Z" fill="#162F6A"/>
                            </svg>
                        </a>
                    </div>

                    <div class="tool dropdown">
                        <button type="button" id="langMenuButton" data-bs-toggle="dropdown"
                                aria-expanded="false" aria-haspopup="true"
                                aria-label="Translate this page!" title="Translate this page!">
                            {{-- PASTE 2: your existing language <svg> ... </svg> --}}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end notranslate" aria-labelledby="langMenuButton">
                            @foreach(config('languages.supported') as $code => $name)
                                <li><a class="dropdown-item" href="#" data-lang="{{ $code }}" lang="{{ $code }}" hreflang="{{ $code }}">{{ $name }}</a></li>
                            @endforeach
                        </ul>
                    </div>

                    @include('partials.accessibility')
                </div>

            </div>
        </div>
    </div>

    {{-- ===== Row 2 : menu ===== --}}
    <div class="dbim-header__nav dbim-nav--plain">
        <div class="container-fluid px-3 px-lg-5">
            <nav class="navbar navbar-expand-lg" aria-label="Main navigation">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarNav" aria-controls="navbarNav"
                        aria-expanded="false" aria-label="Toggle navigation menu">
                    <span class="navbar-toggler-icon" aria-hidden="true"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav flex-lg-wrap {{ $navCompact }}">

                        @if($role < 4)
                            <li class="nav-item">
                                <a class="nav-link {{ $on('/RTIMIS/dashboard/{new_req}') ? 'active' : '' }}" href="/RTIMIS/dashboard/{new_req}"
                                   @if($on('/RTIMIS/dashboard/{new_req}')) aria-current="page" @endif>New Requests</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $on('/RTIMIS/dashboard/{in_process}') ? 'active' : '' }}" href="/RTIMIS/dashboard/{in_process}"
                                   @if($on('/RTIMIS/dashboard/{in_process}')) aria-current="page" @endif>In Process Requests</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ $anyOn(['/RTIMIS/dashboard/{closed}', '/RTIMIS/dashboard/{transForward}']) ? 'active' : '' }}"
                                   href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Closed &amp; Other Requests</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/RTIMIS/dashboard/{closed}"
                                           @if($on('/RTIMIS/dashboard/{closed}')) aria-current="page" @endif>Closed &amp; Other Requests</a></li>
                                    <li><a class="dropdown-item" href="/RTIMIS/dashboard/{transForward}"
                                           @if($on('/RTIMIS/dashboard/{transForward}')) aria-current="page" @endif>Transfered and Forwarded Requests</a></li>
                                </ul>
                            </li>
                        @endif

                        @if($role == 5 || $role == 6)
                            <li class="nav-item">
                                <a class="nav-link {{ $on('/RTIMIS/dashboard/{new_SA}') ? 'active' : '' }}" href="/RTIMIS/dashboard/{new_SA}"
                                   @if($on('/RTIMIS/dashboard/{new_SA}')) aria-current="page" @endif>New Requests SA</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $on('/RTIMIS/dashboard/{in_process_SA}') ? 'active' : '' }}" href="/RTIMIS/dashboard/{in_process_SA}"
                                   @if($on('/RTIMIS/dashboard/{in_process_SA}')) aria-current="page" @endif>In Process Requests SA</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ $on('/RTIMIS/dashboard/{closed_SA}') ? 'active' : '' }}"
                                   href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Closed &amp; Other Requests SA</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/RTIMIS/dashboard/{closed_SA}"
                                           @if($on('/RTIMIS/dashboard/{closed_SA}')) aria-current="page" @endif>Closed &amp; Other Requests SA</a></li>
                                </ul>
                            </li>
                        @endif

                        @if($role < 4)
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ $anyOn(['/RTIMIS/departmentStatusNR', '/RTIMIS/appStatusNR', '/RTIMIS/statusNR']) ? 'active' : '' }}"
                                   href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Application Status</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/RTIMIS/departmentStatusNR"
                                           @if($on('/RTIMIS/departmentStatusNR')) aria-current="page" @endif>Department wise actions completed</a></li>
                                    <li><a class="dropdown-item" href="/RTIMIS/appStatusNR"
                                           @if($on('/RTIMIS/appStatusNR')) aria-current="page" @endif>Application wise actions completed</a></li>
                                    <li><a class="dropdown-item" href="/RTIMIS/statusNR"
                                           @if($on('/RTIMIS/statusNR')) aria-current="page" @endif>Received Applications Status</a></li>
                                </ul>
                            </li>
                        @endif

                        @if($role == 4 || $role == 1)
                            <li class="nav-item">
                                <a class="nav-link {{ $on('/RTIMIS/dashboard/{new_FA}') ? 'active' : '' }}" href="/RTIMIS/dashboard/{new_FA}"
                                   @if($on('/RTIMIS/dashboard/{new_FA}')) aria-current="page" @endif>New First Appeal</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $on('/RTIMIS/dashboard/{in_process_FA}') ? 'active' : '' }}" href="/RTIMIS/dashboard/{in_process_FA}"
                                   @if($on('/RTIMIS/dashboard/{in_process_FA}')) aria-current="page" @endif>In Process First Appeal</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $on('/RTIMIS/dashboard/{closed_FA}') ? 'active' : '' }}" href="/RTIMIS/dashboard/{closed_FA}"
                                   @if($on('/RTIMIS/dashboard/{closed_FA}')) aria-current="page" @endif>Closed &amp; Other First Appeal</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ $anyOn(['/RTIMIS/departmentStatusFA', '/RTIMIS/appStatusFA', '/RTIMIS/statusFA']) ? 'active' : '' }}"
                                   href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">FA Application Status</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/RTIMIS/departmentStatusFA"
                                           @if($on('/RTIMIS/departmentStatusFA')) aria-current="page" @endif>Department wise FA actions completed</a></li>
                                    <li><a class="dropdown-item" href="/RTIMIS/appStatusFA"
                                           @if($on('/RTIMIS/appStatusFA')) aria-current="page" @endif>Application wise FA actions completed</a></li>
                                    <li><a class="dropdown-item" href="/RTIMIS/statusFA"
                                           @if($on('/RTIMIS/statusFA')) aria-current="page" @endif>Received FA Applications Status</a></li>
                                </ul>
                            </li>
                        @endif

                        @if($role == 2 || $role == 3)
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ $anyOn(['/getCommentLists', '/getNotices']) ? 'active' : '' }}"
                                   href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">View Query</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/getCommentLists"
                                           @if($on('/getCommentLists')) aria-current="page" @endif>View / Enter PIO Comment</a></li>
                                    <li><a class="dropdown-item" href="/getNotices"
                                           @if($on('/getNotices')) aria-current="page" @endif>View Notices</a></li>
                                </ul>
                            </li>
                        @elseif($role == 4)
                            <li class="nav-item">
                                <a class="nav-link {{ $on('/getCommentLists') ? 'active' : '' }}" href="/getCommentLists"
                                   @if($on('/getCommentLists')) aria-current="page" @endif>View PIO Comments</a>
                            </li>
                        @endif

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ $on('/reports') ? 'active' : '' }}"
                               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Master &amp; Reports</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/reports"
                                       @if($on('/reports')) aria-current="page" @endif>Application Stats</a></li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ $anyOn(['/officerDetail', '/RTIMIS/updatePass']) ? 'active' : '' }}"
                               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Profile Update</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/officerDetail"
                                       @if($on('/officerDetail')) aria-current="page" @endif>Update Officer Data</a></li>
                                <li><a class="dropdown-item" href="/RTIMIS/updatePass"
                                       @if($on('/RTIMIS/updatePass')) aria-current="page" @endif>Change Login Password</a></li>
                            </ul>
                        </li>

                    </ul>
                </div>
            </nav>
        </div>
    </div>
</header>

{{-- ===== Reg No. search + name + Logout ===== --}}
<div class="dbim-oh-bar">
    <form class="dbim-oh-find" role="search" aria-label="Search by registration number"
          method="POST" action="{{ route('getRegNo') }}" id="fetch_reg_no" name="fetch_reg_no"
          enctype="multipart/form-data">
        @csrf
        <label for="r_no">Search Reg No.</label>
        <div class="dbim-oh-find__group">
            <input type="text" id="r_no" name="r_no" autocomplete="off"
                   placeholder="e.g. RSDMBI/NR/0424/00113" aria-describedby="regNoHelp">
            <button type="submit">Search</button>
        </div>
        <span id="regNoHelp" class="visually-hidden">
            Enter the full New Registration Number or First Appeal Registration Number,
            for example RSDMBI/NR/0424/00113 or PWDEPT/FA/0424/00004
        </span>
    </form>

    <nav class="dbim-header__user dbim-oh-user" aria-label="User account">
        <span><span class="visually-hidden">Logged in as: </span>{{ Auth::user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-link p-0">Logout</button>
        </form>
    </nav>
</div>

{{-- ===== Important notice ===== --}}
<div class="dbim-nt" role="note" aria-label="Important notice">
    <div class="dbim-nt__inner">
        <span class="dbim-nt__label">
            <svg class="dbim-nt__icon" width="16" height="16" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true" focusable="false">
                <path d="M11 5 6 9H2v6h4l5 4V5z"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/><path d="M18.5 5.5a9 9 0 0 1 0 13"/>
            </svg>
            Important
        </span>
        <p class="dbim-nt__text">
            Nodal / PIO / APIO / First Appellate / Clerk / State Information Commissioner is required to update their
            Mobile Number and Email Id in "Profile Update" to receive SMS Messages and Notifications.
        </p>
    </div>
</div>

<script>
    (function () {
        var root = document.documentElement;

        document.addEventListener('keydown', function (e) { if (e.key === 'Tab') { root.classList.add('dbim-kbd'); } });
        document.addEventListener('mousedown', function () { root.classList.remove('dbim-kbd'); });
        document.addEventListener('touchstart', function () { root.classList.remove('dbim-kbd'); }, { passive: true });

        var header = document.querySelector('.dbim-header');
        function setHeaderHeight() { root.style.setProperty('--dbim-header-h', header.offsetHeight + 'px'); }
        setHeaderHeight();
        window.addEventListener('load', setHeaderHeight);
        window.addEventListener('resize', setHeaderHeight);
        if ('ResizeObserver' in window) { new ResizeObserver(setHeaderHeight).observe(header); }

        document.getElementById('skipToNav').addEventListener('click', function (e) {
            e.preventDefault();
            var first = document.querySelector('#navbarNav .navbar-nav > .nav-item > .nav-link');
            if (first && first.offsetParent !== null) { first.focus(); }
            else { document.querySelector('.dbim-header__nav .navbar-toggler').focus(); }
        });

        var navLinks = Array.prototype.slice.call(
            document.querySelectorAll('#navbarNav .navbar-nav > .nav-item > .nav-link'));
        navLinks.forEach(function (link, i) {
            link.addEventListener('keydown', function (e) {
                var target = null;
                if (e.key === 'ArrowRight') { target = navLinks[(i + 1) % navLinks.length]; }
                else if (e.key === 'ArrowLeft') { target = navLinks[(i - 1 + navLinks.length) % navLinks.length]; }
                else if (e.key === 'Home') { target = navLinks[0]; }
                else if (e.key === 'End')  { target = navLinks[navLinks.length - 1]; }
                if (target) { e.preventDefault(); target.focus(); }
            });
        });

        var navToggler = document.querySelector('.dbim-header__nav .navbar-toggler');
        var navPanel   = document.getElementById('navbarNav');
        navPanel.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && navPanel.classList.contains('show') && navToggler.offsetParent !== null
                && !navPanel.querySelector('.dropdown-menu.show')) {
                navToggler.click();
                navToggler.focus();
            }
        });
    })();
</script>