<style>
    /* PIO payment notice */
.pio-notice { width: min(92vw, 34rem); border-top: 4px solid #162F6A !important; }
.pio-notice::backdrop { background: rgba(0, 0, 0, .55); }
</style>

@php
    $showNotice = false;

    if (in_array((int) session('role'), [2, 3], true)) {
        $afterLogin = session()->pull('show_login_notice', false);

        // Your URL is /RTIMIS/dashboard/{new_req}, so strip the braces
        $reqType = trim((string) request()->route('req_type'), '{}');

        $showNotice = $afterLogin || ($reqType === 'new_req' && ! request()->has('page'));
    }
@endphp

@if ($showNotice)
    <dialog id="pioNotice" class="pio-notice p-0 border-0 rounded shadow"
            aria-labelledby="pioNoticeText">
        <div class="p-4">
            <p id="pioNoticeText">
                The Public Information Officer (PIO)/Assistant Public Information Officer
                (APIO) of the respective Department shall verify the payment made through
                cash, Demand Draft, Banker's Cheque or e-Challen PG gateway i.e.
                <a href="https://echallanpg.goa.gov.in/QuickPayOnlinePayment"
                   target="_blank" rel="noopener noreferrer"
                   class="text-break">https://echallanpg.goa.gov.in/QuickPayOnlinePayment</a>
                before accepting the RTI applications.
            </p>
            <form method="dialog" class="text-end">
                <button type="submit" class="download-btn text-uppercase w-ft" autofocus>OK</button>
            </form>
        </div>
    </dialog>

    <script>
        (function () {
            const openPioNotice = function () {
                const notice = document.getElementById('pioNotice');
                if (notice && !notice.open) {
                    notice.showModal();
                }
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', openPioNotice, { once: true });
            } else {
                openPioNotice();
            }
        })();
    </script>
@endif