{{--
    Offline fee fields.
    Params: prefix ('' | 'app_' | 'addl_'), pay (existing OfflinePaymentDetails row or null),
            fieldClass, required (bool), amountText, allowEchallan (bool, default true)
--}}
@php
    $p         = $prefix ?? '';
    $pay       = $pay ?? null;
    $isEch     = $pay && (int) $pay->payment_method === 4;              // applicant-reported e-Challan
    $locked    = $isEch && $pay->verified_at;                           // already verified: read-only
    $hasReceipt = $pay && $pay->receipt_path;
    $star      = !empty($required) ? '<span class="text-danger">*</span>' : '';
    $fileStar  = (!empty($required) && !$hasReceipt) ? '<span class="text-danger">*</span>' : '';
    $cls       = $fieldClass ?? '';
    $amountTx  = $amountText ?? '₹10.00';
    $allowEch  = $allowEchallan ?? true;
    $methods   = [1 => 'Cash', 2 => 'Demand Draft', 3 => 'Bankers Cheque'] + ($allowEch ? [4 => 'e-Challan'] : []);
    $curMethod = (int) old($p . 'payment_method', $pay->payment_method ?? 1);
    $dateVal   = old($p . 'cash_receipt_date', isset($pay->cash_receipt_date)
                    ? \Carbon\Carbon::parse($pay->cash_receipt_date)->format('d-m-Y') : '');
    $receiptUrl = $hasReceipt ? '/storage/' . str_replace('public/', '', $pay->receipt_path) : null;
@endphp

@if($locked)
    {{-- e-Challan already verified: read-only --}}
    <div class="row justify-content-center">
        <div class="col-md-6 mb-3">
            <label>Mode of Payment</label>
            <select class="form-select" disabled><option>e-Challan</option></select>
        </div>
        <div class="col-md-6 mb-3">
            <label>e-Challan Number</label>
            <input type="text" class="form-control" value="{{ $pay->cash_receipt_no }}" readonly>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-6 mb-3">
            <label>e-Challan Date</label>
            <input type="text" class="form-control" readonly
                   value="{{ $pay->cash_receipt_date ? \Carbon\Carbon::parse($pay->cash_receipt_date)->format('d-m-Y') : '' }}">
        </div>
        <div class="col-md-6 mb-3">
            <label>Collected By</label>
            <input type="text" class="form-control" value="{{ $pay->collected_by ?? 'GAD' }}" readonly>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-6 mb-3">
            <label>e-Challan Receipt</label><br>
            @if($receiptUrl)
                <a href="{{ $receiptUrl }}" target="_blank" rel="noopener noreferrer">View attached receipt</a>
            @endif
        </div>
        <div class="col-md-6 mb-3">
            <label>Status</label>
            <input type="text" class="form-control" readonly
                   value="Verified {{ \Carbon\Carbon::parse($pay->verified_at)->format('d-m-Y H:i') }}">
        </div>
    </div>
@else
    @if($isEch)
        <p class="text-center text-info mb-3">
            Reported by the applicant. Correct the details if needed; the e-Challan is marked verified when you submit.
        </p>
    @endif
    <div class="row justify-content-center">
        <div class="col-md-6 mb-3">
            <label for="{{ $p }}payment_method">Mode of Payment{!! $star !!}</label>
            <select class="form-select {{ $cls }}" name="{{ $p }}payment_method" id="{{ $p }}payment_method"
                    onchange="feeMode('{{ $p }}')">
                @foreach($methods as $val => $name)
                    <option value="{{ $val }}" {{ $curMethod === $val ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label for="{{ $p }}cash_receipt_no"><span id="{{ $p }}lbl_no">Cash Receipt Number</span>{!! $star !!}</label>
            <input type="text" class="form-control {{ $cls }}" name="{{ $p }}cash_receipt_no" id="{{ $p }}cash_receipt_no"
                   maxlength="100" autocomplete="off"
                   value="{{ old($p . 'cash_receipt_no', $pay->cash_receipt_no ?? '') }}">
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-6 mb-3">
            <label for="{{ $p }}cash_receipt_date"><span id="{{ $p }}lbl_date">Cash Receipt Date</span>{!! $star !!}</label>
            <input type="text" class="form-control {{ $cls }}" name="{{ $p }}cash_receipt_date" id="{{ $p }}cash_receipt_date"
                   placeholder="DD-MM-YYYY" autocomplete="off" value="{{ $dateVal }}">
        </div>
        <div class="col-md-6 mb-3">
            <label for="{{ $p }}collected_by">Collected By{!! $star !!}</label>
            <input type="text" class="form-control {{ $cls }}" name="{{ $p }}collected_by" id="{{ $p }}collected_by"
                   value="{{ old($p . 'collected_by', $pay->collected_by ?? '') }}">
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-6 mb-3">
            <label for="{{ $p }}amount">Amount</label>
            <input type="text" class="form-control" id="{{ $p }}amount" value="{{ $amountTx }}" disabled>
        </div>
        <div class="col-md-6 mb-3">
            <label for="{{ $p }}receipt_file">
                <span id="{{ $p }}lbl_file">{{ $hasReceipt ? 'Replace Receipt (PDF, optional)' : 'Upload Cash Receipt (PDF)' }}</span>{!! $fileStar !!}
                <span style="color: blue; font-size: 12px">(File Type .pdf, Max Size: 1MB)</span>
            </label>
            @if($receiptUrl)
                <div class="mb-1"><a href="{{ $receiptUrl }}" target="_blank" rel="noopener noreferrer">View attached receipt</a></div>
            @endif
            <input type="file" class="form-control {{ $cls }}" name="{{ $p }}receipt_file" id="{{ $p }}receipt_file"
                   accept="application/pdf" data-has-receipt="{{ $hasReceipt ? 1 : 0 }}">
        </div>
    </div>
@endif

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