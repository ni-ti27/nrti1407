{{-- Officer name + Logout row.
     1. DELETE the old block "Row 3 : logged-in officer" (the whole <nav class="dbim-header__user">).
     2. PASTE this after the closing </div> of the Important notice (.dbim-nt), before <script>. --}}
<nav class="dbim-header__user dbim-oh-user" aria-label="User account">
    <div class="dbim-oh-user__inner">
        <span>
            <span class="visually-hidden">Logged in as: </span>{{ Auth::user()->name }}
        </span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-link p-0">Logout</button>
        </form>
    </div>
</nav>