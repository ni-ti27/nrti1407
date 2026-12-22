{{--
    Offline fee fields.
    Params: prefix ('' | 'app_' | 'addl_'), pay (existing OfflinePaymentDetails row or null),
            fieldClass, required (bool), amountText, allowEchallan (bool, default true)
--}}
@php
    $p          = $prefix ?? '';
    $pay        = $pay ?? null;
    $isEch      = $pay && (int) $pay->payment_method === 4;   // applicant-reported e-Challan
    $locked     = $isEch && $pay->verified_at;                // already verified: read-only
    $hasReceipt = $pay && $pay->receipt_path;
    $star       = !empty($required) ? '<span class="text-danger">*</span>' : '';
    $fileStar   = (!empty($required) && !$hasReceipt) ? '<span class="text-danger">*</span>' : '';
    $cls        = $fieldClass ?? '';
    $amountTx   = $amountText ?? '₹10.00';
    $allowEch   = $allowEchallan ?? true;
    $methods    = [1 => 'Cash', 2 => 'Demand Draft', 3 => 'Bankers Cheque'] + ($allowEch ? [4 => 'e-Challan'] : []);
    $curMethod  = (int) old($p . 'payment_method', $pay->payment_method ?? 1);
    $dateVal    = old($p . 'cash_receipt_date', isset($pay->cash_receipt_date)
                    ? \Carbon\Carbon::parse($pay->cash_receipt_date)->format('d-m-Y') : '');
    $receiptUrl = $hasReceipt ? '/storage/' . str_replace('public/', '', $pay->receipt_path) : null;
@endphp

<div class="col-12 text-start">
    @if($locked)
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label mb-1">Mode of Payment</label>
                <input type="text" class="form-control" value="e-Challan" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1">e-Challan Number</label>
                <input type="text" class="form-control" value="{{ $pay->cash_receipt_no }}" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1">e-Challan Date</label>
                <input type="text" class="form-control" readonly
                       value="{{ $pay->cash_receipt_date ? \Carbon\Carbon::parse($pay->cash_receipt_date)->format('d-m-Y') : '' }}">
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1">Collected By</label>
                <input type="text" class="form-control" value="{{ $pay->collected_by ?? 'GAD' }}" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1">Amount</label>
                <input type="text" class="form-control" value="{{ $amountTx }}" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1">Status</label>
                <input type="text" class="form-control" readonly
                       value="Verified {{ \Carbon\Carbon::parse($pay->verified_at)->format('d-m-Y H:i') }}">
            </div>
            @if($receiptUrl)
                <div class="col-12">
                    <a href="{{ $receiptUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">View e-Challan receipt</a>
                </div>
            @endif
        </div>
    @else
        @if($isEch)
            <p class="text-center text-muted mb-3">
                Reported by the applicant. Correct any wrong details. The e-Challan is marked verified when you submit.
            </p>
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label mb-1" for="{{ $p }}payment_method">Mode of Payment {!! $star !!}</label>
                <select class="form-select {{ $cls }}" name="{{ $p }}payment_method" id="{{ $p }}payment_method"
                        onchange="feeMode('{{ $p }}')">
                    @foreach($methods as $val => $name)
                        <option value="{{ $val }}" {{ $curMethod === $val ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1" for="{{ $p }}cash_receipt_no"><span id="{{ $p }}lbl_no">Cash Receipt Number</span> {!! $star !!}</label>
                <input type="text" class="form-control {{ $cls }}" name="{{ $p }}cash_receipt_no" id="{{ $p }}cash_receipt_no"
                       maxlength="100" autocomplete="off"
                       value="{{ old($p . 'cash_receipt_no', $pay->cash_receipt_no ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1" for="{{ $p }}cash_receipt_date"><span id="{{ $p }}lbl_date">Cash Receipt Date</span> {!! $star !!}</label>
                <input type="text" class="form-control {{ $cls }}" name="{{ $p }}cash_receipt_date" id="{{ $p }}cash_receipt_date"
                       placeholder="DD-MM-YYYY" autocomplete="off" value="{{ $dateVal }}">
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1" for="{{ $p }}collected_by">Collected By {!! $star !!}</label>
                <input type="text" class="form-control {{ $cls }}" name="{{ $p }}collected_by" id="{{ $p }}collected_by"
                       value="{{ old($p . 'collected_by', $pay->collected_by ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1">Amount</label>
                <input type="text" class="form-control" value="{{ $amountTx }}" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1" for="{{ $p }}receipt_file">
                    <span id="{{ $p }}lbl_file">{{ $hasReceipt ? 'Replace Receipt (PDF, optional)' : 'Upload Cash Receipt (PDF)' }}</span> {!! $fileStar !!}
                </label>
                <div class="input-group">
                    <input type="file" class="form-control {{ $cls }}" name="{{ $p }}receipt_file" id="{{ $p }}receipt_file"
                           accept="application/pdf" data-has-receipt="{{ $hasReceipt ? 1 : 0 }}">
                    @if($receiptUrl)
                        <a href="{{ $receiptUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary">View current receipt</a>
                    @endif
                </div>
                <div class="form-text">PDF only, up to 1 MB.</div>
            </div>
        </div>
    @endif
</div>

@once
<script>
    // plain JS on purpose: jQuery is loaded at the bottom of the page
    function feeMode(p) {
        var sel = document.getElementById(p + 'payment_method');
        if (!sel) { return; }
        var e = sel.value === '4';
        var no = document.getElementById(p + 'cash_receipt_no');
        var file = document.getElementById(p + 'receipt_file');
        var hasReceipt = file && file.getAttribute('data-has-receipt') === '1';
        document.getElementById(p + 'lbl_no').textContent   = e ? 'e-Challan Number' : 'Cash Receipt Number';
        document.getElementById(p + 'lbl_date').textContent = e ? 'e-Challan Date'   : 'Cash Receipt Date';
        document.getElementById(p + 'lbl_file').textContent = hasReceipt
            ? 'Replace Receipt (PDF, optional)'
            : (e ? 'Upload e-Challan Receipt (PDF)' : 'Upload Cash Receipt (PDF)');
        if (e) {
            no.maxLength = 12;
            no.setAttribute('inputmode', 'numeric');
            no.value = no.value.replace(/\D/g, '').slice(0, 12);
            var cb = document.getElementById(p + 'collected_by');
            if (cb && !cb.value.trim()) { cb.value = 'GAD'; }
        } else {
            no.maxLength = 100;
            no.removeAttribute('inputmode');
        }
    }
    document.addEventListener('DOMContentLoaded', function () {
        ['', 'app_', 'addl_'].forEach(feeMode);
    });
    // e-Challan: digits only while typing
    document.addEventListener('input', function (ev) {
        var id = ev.target.id || '';
        if (/cash_receipt_no$/.test(id)) {
            var s = document.getElementById(id.replace('cash_receipt_no', '') + 'payment_method');
            if (s && s.value === '4') { ev.target.value = ev.target.value.replace(/\D/g, '').slice(0, 12); }
        }
    });
</script>
@endonce