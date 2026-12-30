{{-- Officer bar: Reg No. search + name + Logout, on one line --}}
<div class="dbim-oh-bar">
    <form class="dbim-oh-find" role="search" aria-label="Search by registration number"
          method="POST" action="{{ route('getRegNo') }}" id="fetch_reg_no" name="fetch_reg_no"
          enctype="multipart/form-data">
        @csrf
        <label for="r_no">Search Reg No.</label>
        <div class="dbim-oh-find__group">
            <input type="text" id="r_no" name="r_no" autocomplete="off"
                   placeholder="e.g. RSDMBI/NR/0424/00113"
                   aria-describedby="regNoHelp">
            <button type="submit">Search</button>
        </div>
        <span id="regNoHelp" class="visually-hidden">
            Enter the full New Registration Number or First Appeal Registration Number,
            for example RSDMBI/NR/0424/00113 or PWDEPT/FA/0424/00004
        </span>
    </form>

    <nav class="dbim-header__user dbim-oh-user" aria-label="User account">
        <span>
            <span class="visually-hidden">Logged in as: </span>{{ Auth::user()->name }}
        </span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-link p-0">Logout</button>
        </form>
    </nav>
</div>