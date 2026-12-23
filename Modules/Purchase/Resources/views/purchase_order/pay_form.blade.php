@extends('backEnd.master')

@section('mainContent')
@php
    $isEdit = isset($payment) && $payment;
    $payNumber = $isEdit ? $payment->invoice_no : $nextPayNo;
    $payDate = $isEdit ? \Carbon\Carbon::parse($payment->date)->format('Y-m-d') : date('Y-m-d');
    $refNo = $isEdit ? ($payment->ref_no ?? '') : '';
    $selectedSupplierId = $isEdit ? (int) $payment->supplier_id : (int) ($suppliers->first()->id ?? 0);
    $selectedMethod = $isEdit ? ($payment->payment_method ?: 'Bank Transfer') : 'Bank Transfer';
    $selectedBank = $isEdit ? ($payMeta['bank_account'] ?? 'HDFC Bank') : 'HDFC Bank';
    $selectedStatus = $isEdit ? ($payMeta['status_label'] ?? 'Paid') : 'Paid';
    $utrNo = $isEdit ? ($payMeta['utr_no'] ?? '') : '';
    $amountVal = $isEdit ? number_format((float) $payment->payable_amount, 2, '.', '') : '0.00';
    $contactPerson = $isEdit ? ($payMeta['contact_person'] ?? '') : '';
    $vendorGstin = $isEdit ? ($payMeta['vendor_gstin'] ?? '') : '';
    $notes = $isEdit ? ($payment->notes ?? '') : '';

    $suppliersJson = $suppliers->mapWithKeys(function ($s) {
        return [$s->id => [
            'id' => $s->id,
            'name' => $s->name,
            'contact' => $s->business_name ?: $s->name,
            'gstin' => $s->tax_number ?: '-',
            'address' => trim(($s->address ?: '') . ($s->city ? ', ' . $s->city : '')),
        ]];
    });
@endphp

<style>
.kan-pay-page { padding: 10px 18px 14px 18px; }
.kan-pay-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; flex-wrap: wrap; }
.kan-pay-header-left { display: flex; align-items: center; gap: 10px; }
.kan-pay-back-btn { width: 32px; height: 32px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #334155 !important; display: inline-flex; align-items: center; justify-content: center; text-decoration: none !important; font-size: 14px; }
.kan-pay-back-btn:hover { background: #F8FAFC; border-color: #CBD5E1; }
.kan-pay-title { font-size: 18px !important; font-weight: 700 !important; color: #0F172A !important; margin: 0 !important; line-height: 1.2 !important; }
.kan-pay-subtitle { font-size: 11.5px; color: #64748B; margin: 2px 0 0 0; }
.kan-pay-header-actions { display: flex; align-items: center; gap: 8px; }
.kan-pay-btn-outline { height: 34px; padding: 0 13px; border-radius: 8px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #1E293B; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; }
.kan-pay-btn-outline:hover { background: #F8FAFC; }
.kan-pay-btn-primary { height: 34px; padding: 0 15px; border-radius: 8px; border: none; background: #2563EB; color: #FFFFFF; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; box-shadow: 0 1px 3px rgba(37, 99, 235, 0.25); }
.kan-pay-btn-primary:hover { background: #1D4ED8; }

.kan-pay-workspace { display: grid; grid-template-columns: minmax(0, 1fr) 300px; gap: 10px; align-items: start; }
@media (max-width: 960px) { .kan-pay-workspace { grid-template-columns: 1fr; } }
.kan-pay-left-col { display: flex; flex-direction: column; gap: 10px; min-width: 0; }
.kan-pay-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 11px 13px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03); box-sizing: border-box; }
.kan-pay-card-title { font-size: 13.5px !important; font-weight: 700 !important; color: #0F172A !important; margin: 0 0 8px 0 !important; line-height: 1.25 !important; display: flex; align-items: center; gap: 6px; }

.kan-pay-top-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr); gap: 10px; align-items: stretch; }
@media (max-width: 760px) { .kan-pay-top-grid { grid-template-columns: 1fr; } }
.kan-pay-stack { display: flex; flex-direction: column; gap: 8px; }
.kan-pay-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px 10px; }
.kan-pay-grid-3 { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr) minmax(0, 1fr); gap: 8px 10px; }
.kan-pay-field { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.kan-pay-label { font-size: 11px; font-weight: 600; color: #475569; margin: 0; }
.kan-pay-label .req { color: #EF4444; }
.kan-pay-select-wrap { position: relative; flex: 1; min-width: 0; }
.kan-pay-field-icon { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 13px; color: #475569; pointer-events: none; z-index: 3; }
.kan-pay-control { width: 100%; height: 34px !important; border: 1px solid #CBD5E1 !important; border-radius: 7px !important; background: #FFFFFF !important; padding: 0 10px !important; font-size: 11.5px !important; font-weight: 500; color: #0F172A !important; outline: none; box-sizing: border-box; }
.kan-pay-static-text { font-size: 11px; color: #475569; line-height: 1.4; padding-top: 2px; }

.kan-pay-page .kan-date-picker-wrap,
.kan-pay-page .kan-date-picker-wrap > div,
.kan-pay-page .kan-date-picker-wrap input[type="date"] { height: 34px !important; min-height: 34px !important; max-height: 34px !important; line-height: 32px !important; box-sizing: border-box !important; }
.kan-pay-page .kan-date-picker-wrap > div { border-radius: 7px !important; padding: 0 9px !important; gap: 6px !important; }
.kan-pay-page .kan-select-wrap { width: 100%; }
.kan-pay-page .kan-select-btn { height: 34px !important; min-height: 34px !important; max-height: 34px !important; box-sizing: border-box !important; display: flex !important; align-items: center !important; border-radius: 7px !important; border: 1px solid #CBD5E1 !important; background: #FFFFFF !important; font-size: 11.5px !important; font-weight: 500 !important; color: #0F172A !important; padding: 0 10px !important; }
.kan-pay-page .has-left-icon .kan-select-btn { padding-left: 30px !important; }
.kan-pay-page .has-right-link .kan-select-btn-text { padding-right: 24px !important; }
.kan-pay-ext-btn-inside { position: absolute; right: 24px; top: 50%; transform: translateY(-50%); z-index: 4; width: 20px; height: 22px; display: inline-flex; align-items: center; justify-content: center; color: #2563EB !important; font-size: 11px; text-decoration: none !important; border-radius: 4px; }
.kan-pay-ext-btn-inside:hover { background: #EFF6FF; }

.kan-pay-bottom-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.9fr); gap: 10px; align-items: stretch; }
@media (max-width: 760px) { .kan-pay-bottom-grid { grid-template-columns: 1fr; } }
.kan-pay-textarea { width: 100%; min-height: 58px; border: 1px solid #CBD5E1; border-radius: 7px; padding: 6px 9px; font-size: 11.5px; color: #0F172A; resize: vertical; outline: none; box-sizing: border-box; font-family: inherit; }
.kan-pay-sum-rows { display: flex; flex-direction: column; gap: 7px; margin-bottom: 10px; }
.kan-pay-sum-row { display: flex; align-items: center; justify-content: space-between; font-size: 12px; color: #475569; }
.kan-pay-sum-row strong { color: #0F172A; }
.kan-pay-sum-total { display: flex; align-items: center; justify-content: space-between; background: #EFF6FF; border-radius: 8px; padding: 10px 12px; color: #1D4ED8; font-size: 14px; font-weight: 700; }

.kan-pay-preview-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 10px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03); position: sticky; top: 12px; }
.kan-pay-preview-tabs { display: flex; border-bottom: 1px solid #E2E8F0; margin-bottom: 8px; }
.kan-pay-preview-tabs button { flex: 1; border: none; border-bottom: 2px solid transparent; background: transparent; padding: 8px 4px; font-size: 12px; font-weight: 600; color: #64748B; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 5px; }
.kan-pay-preview-tabs button.active { color: #2563EB; border-bottom-color: #2563EB; }
.kan-pay-paper { border: 1px solid #E2E8F0; border-radius: 6px; padding: 12px 10px; background: #FFFFFF; font-size: 10px; color: #1E293B; }
.kan-pay-doc-head { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #2563EB; padding-bottom: 8px; margin-bottom: 10px; }
.kan-pay-doc-kv { display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px solid #F1F5F9; font-size: 10px; }
@media print {
    body * { visibility: hidden !important; }
    #kanPayPaper, #kanPayPaper * { visibility: visible !important; }
    #kanPayPaper { position: fixed; left: 0; top: 0; width: 100%; border: none; padding: 15mm; font-size: 11px; }
}
</style>

<div class="kan-pay-page">
    <!-- Header -->
    <div class="kan-pay-header">
        <div class="kan-pay-header-left">
            <a href="{{ route('purchase_payment.index') }}" class="kan-pay-back-btn" title="Back to Payments">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-pay-title">{{ $isEdit ? 'Edit Payment' : 'Make Payment' }}</h1>
                <p class="kan-pay-subtitle">Record a payment to vendor and reconcile transactions</p>
            </div>
        </div>
        <div class="kan-pay-header-actions">
            <button type="button" class="kan-pay-btn-outline" onclick="submitPurchasePayment(true)">
                <i class="bi bi-calendar3"></i> Save Draft
            </button>
            <button type="button" class="kan-pay-btn-outline" onclick="window.print()">
                <i class="bi bi-printer"></i> Print / PDF
            </button>
            <button type="button" class="kan-pay-btn-primary" onclick="submitPurchasePayment(false)">
                <i class="bi bi-check2-circle"></i> {{ $isEdit ? 'Update Payment' : 'Record Payment' }}
            </button>
        </div>
    </div>

    <div class="kan-pay-workspace">
        <!-- Left Column: Form -->
        <div class="kan-pay-left-col">
            <!-- Top Row: Vendor Details + Payment Details -->
            <div class="kan-pay-top-grid">
                <div class="kan-pay-card">
                    <h2 class="kan-pay-card-title">Vendor Details</h2>
                    <div class="kan-pay-stack">
                        <div class="kan-pay-field">
                            <label class="kan-pay-label">Vendor <span class="req">*</span></label>
                            <div class="kan-pay-select-wrap has-left-icon has-right-link">
                                <i class="bi bi-building kan-pay-field-icon"></i>
                                <select id="paySupplierSelect" class="kan-custom-select-source" onchange="onPayVendorChange()">
                                    <option value="">Select Vendor</option>
                                    @foreach($suppliers as $s)
                                        <option value="{{ $s->id }}" {{ $selectedSupplierId === (int) $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                    @endforeach
                                </select>
                                <a href="{{ url('contact/supplier') }}" class="kan-pay-ext-btn-inside" title="Open Vendors">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="kan-pay-grid-2">
                            <div class="kan-pay-field">
                                <label class="kan-pay-label">Contact Person</label>
                                <input type="text" id="payContactPerson" class="kan-pay-control" value="{{ $contactPerson }}" placeholder="Contact name" oninput="renderPayPreview()">
                            </div>
                            <div class="kan-pay-field">
                                <label class="kan-pay-label">Vendor GSTIN</label>
                                <input type="text" id="payVendorGstin" class="kan-pay-control" value="{{ $vendorGstin }}" placeholder="GSTIN" oninput="renderPayPreview()">
                            </div>
                        </div>
                        <div class="kan-pay-static-text" id="payVendorAddressText">—</div>
                    </div>
                </div>

                <div class="kan-pay-card">
                    <h2 class="kan-pay-card-title">Payment Details</h2>
                    <div class="kan-pay-stack">
                        <div class="kan-pay-grid-3">
                            <div class="kan-pay-field">
                                <label class="kan-pay-label">Payment No. <span class="req">*</span></label>
                                <input type="text" id="payNumberInput" class="kan-pay-control" style="font-size: 11px !important; padding: 0 8px !important; background: #F8FAFC !important; color: #334155 !important; font-weight: 600 !important; cursor: not-allowed;" value="{{ $payNumber }}" readonly>
                            </div>
                            <div class="kan-pay-field">
                                <label class="kan-pay-label">Payment Date <span class="req">*</span></label>
                                <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openPayDatePicker('payDateInput')">
                                    <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 9px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 6px; box-sizing: border-box;">
                                        <i class="bi bi-calendar3" style="font-size: 12px; color: #475569; flex-shrink: 0;"></i>
                                        <span id="payDateDisplay" style="font-size: 11.5px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ \Carbon\Carbon::parse($payDate)->format('M d, Y') }}</span>
                                    </div>
                                    <input type="date" id="payDateInput" value="{{ $payDate }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncPayDateDisplay(this, 'payDateDisplay'); renderPayPreview();" onclick="openPayDatePicker('payDateInput')">
                                </div>
                            </div>
                            <div class="kan-pay-field">
                                <label class="kan-pay-label">Bill / PO No.</label>
                                <input type="text" id="payRefInput" class="kan-pay-control" value="{{ $refNo }}" placeholder="BILL / PO No." oninput="renderPayPreview()">
                            </div>
                        </div>
                        <div class="kan-pay-grid-3">
                            <div class="kan-pay-field">
                                <label class="kan-pay-label">Payment Method</label>
                                <select id="payMethodSelect" class="kan-custom-select-source" onchange="renderPayPreview()">
                                    @foreach(['Bank Transfer', 'NEFT', 'RTGS', 'UPI', 'Cheque', 'Cash'] as $m)
                                        <option value="{{ $m }}" {{ $selectedMethod === $m ? 'selected' : '' }}>{{ $m }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="kan-pay-field">
                                <label class="kan-pay-label">Account / Bank</label>
                                <select id="payBankSelect" class="kan-custom-select-source" onchange="renderPayPreview()">
                                    @foreach(['HDFC Bank', 'ICICI Bank', 'Axis Bank', 'SBI', 'Cash Account'] as $bk)
                                        <option value="{{ $bk }}" {{ $selectedBank === $bk ? 'selected' : '' }}>{{ $bk }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="kan-pay-field">
                                <label class="kan-pay-label">Status</label>
                                <select id="payStatusSelect" class="kan-custom-select-source" onchange="renderPayPreview()">
                                    @foreach(['Paid', 'Pending', 'Clearing'] as $st)
                                        <option value="{{ $st }}" {{ $selectedStatus === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Row: Transaction Details + Payment Summary -->
            <div class="kan-pay-bottom-grid">
                <div class="kan-pay-card">
                    <h2 class="kan-pay-card-title"><i class="bi bi-credit-card" style="color: #2563EB;"></i> Transaction Details</h2>
                    <div class="kan-pay-stack">
                        <div class="kan-pay-grid-2">
                            <div class="kan-pay-field">
                                <label class="kan-pay-label">Amount (₹) <span class="req">*</span></label>
                                <input type="number" id="payAmountInput" class="kan-pay-control" style="text-align: right; font-weight: 700;" value="{{ $amountVal }}" min="0" step="0.01" oninput="renderPayPreview()">
                            </div>
                            <div class="kan-pay-field">
                                <label class="kan-pay-label">UTR / Reference No.</label>
                                <input type="text" id="payUtrInput" class="kan-pay-control" value="{{ $utrNo }}" placeholder="e.g. HDFCN263452178" oninput="renderPayPreview()">
                            </div>
                        </div>
                        <div class="kan-pay-field">
                            <label class="kan-pay-label">Remarks / Notes</label>
                            <textarea id="payNotesInput" class="kan-pay-textarea" placeholder="Payment notes or reconciliation remarks...">{{ $notes }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="kan-pay-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h2 class="kan-pay-card-title"><i class="bi bi-receipt" style="color: #2563EB;"></i> Payment Summary</h2>
                        <div class="kan-pay-sum-rows">
                            <div class="kan-pay-sum-row"><span>Method</span><strong id="paySumMethod">{{ $selectedMethod }}</strong></div>
                            <div class="kan-pay-sum-row"><span>Account</span><strong id="paySumBank">{{ $selectedBank }}</strong></div>
                            <div class="kan-pay-sum-row"><span>Status</span><strong id="paySumStatus">{{ $selectedStatus }}</strong></div>
                        </div>
                    </div>
                    <div class="kan-pay-sum-total">
                        <span>Total Payment</span>
                        <strong id="paySumTotal">₹ {{ number_format((float) $amountVal, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Live Preview & PDF -->
        <aside class="kan-pay-preview-card">
            <div class="kan-pay-preview-tabs">
                <button type="button" class="active"><i class="bi bi-eye"></i> Voucher Preview</button>
                <button type="button" onclick="window.print()"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
            </div>
            <div class="kan-pay-paper" id="kanPayPaper">
                <div class="kan-pay-doc-head">
                    <div>
                        <div style="font-size: 14px; font-weight: 800; color: #0F172A;">KAN ERP</div>
                        <div style="font-size: 9px; color: #64748B;">Payment Voucher</div>
                    </div>
                    <div style="text-align: right;">
                        <strong style="font-size: 11px; color: #2563EB;" id="pvPayNo">{{ $payNumber }}</strong>
                        <div style="font-size: 9px; color: #475569;">Date: <span id="pvPayDate">{{ $payDate }}</span></div>
                    </div>
                </div>
                <div style="margin-bottom: 10px;">
                    <div style="font-weight: 700; color: #475569;">Paid To:</div>
                    <div style="font-weight: 700; color: #0F172A;" id="pvVendorName">—</div>
                    <div style="color: #64748B;" id="pvVendorAddr">—</div>
                </div>
                <div>
                    <div class="kan-pay-doc-kv"><span>Bill / PO Ref</span><strong id="pvRef">{{ $refNo ?: '—' }}</strong></div>
                    <div class="kan-pay-doc-kv"><span>Method</span><strong id="pvMethod">{{ $selectedMethod }}</strong></div>
                    <div class="kan-pay-doc-kv"><span>Account</span><strong id="pvBank">{{ $selectedBank }}</strong></div>
                    <div class="kan-pay-doc-kv"><span>UTR / Ref No.</span><strong id="pvUtr">{{ $utrNo ?: '—' }}</strong></div>
                    <div class="kan-pay-doc-kv"><span>Status</span><strong id="pvStatus">{{ $selectedStatus }}</strong></div>
                </div>
                <div style="display: flex; justify-content: space-between; background: #EFF6FF; padding: 7px 8px; border-radius: 5px; color: #1D4ED8; font-weight: 700; margin-top: 10px; font-size: 11px;">
                    <span>Amount Paid</span><span id="pvTotal">₹ {{ number_format((float) $amountVal, 2) }}</span>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
(function() {
    var suppliersMap = @json($suppliersJson);
    var isEdit = @json($isEdit);
    var editId = @json($isEdit ? $payment->id : null);

    window.openPayDatePicker = function(id) {
        var el = document.getElementById(id);
        if (!el) return;
        if (typeof el.showPicker === 'function') {
            try { el.showPicker(); } catch (e) { el.focus(); }
        } else {
            el.focus();
        }
    };

    window.syncPayDateDisplay = function(input, displayId) {
        var span = document.getElementById(displayId);
        if (!span || !input || !input.value) return;
        var parts = input.value.split('-');
        if (parts.length === 3) {
            var d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
            span.textContent = d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
        }
    };

    window.onPayVendorChange = function() {
        var sid = document.getElementById('paySupplierSelect').value;
        var v = suppliersMap[sid];
        if (v) {
            var cp = document.getElementById('payContactPerson');
            var gst = document.getElementById('payVendorGstin');
            if (cp && !cp.value) cp.value = v.contact || '';
            if (gst && (!gst.value || gst.value === '-')) gst.value = v.gstin || '';
            document.getElementById('payVendorAddressText').textContent = v.address || 'No address on file';
        } else {
            document.getElementById('payVendorAddressText').textContent = '—';
        }
        renderPayPreview();
    };

    window.renderPayPreview = function() {
        var amt = parseFloat(document.getElementById('payAmountInput').value) || 0;
        var amtStr = '₹ ' + amt.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        var method = document.getElementById('payMethodSelect').value || 'Bank Transfer';
        var bank = document.getElementById('payBankSelect').value || 'HDFC Bank';
        var status = document.getElementById('payStatusSelect').value || 'Paid';
        var ref = document.getElementById('payRefInput').value || '—';
        var utr = document.getElementById('payUtrInput').value || '—';

        document.getElementById('paySumMethod').textContent = method;
        document.getElementById('paySumBank').textContent = bank;
        document.getElementById('paySumStatus').textContent = status;
        document.getElementById('paySumTotal').textContent = amtStr;

        document.getElementById('pvPayNo').textContent = document.getElementById('payNumberInput').value || '—';
        document.getElementById('pvPayDate').textContent = document.getElementById('payDateInput').value || '—';
        document.getElementById('pvRef').textContent = ref;
        document.getElementById('pvMethod').textContent = method;
        document.getElementById('pvBank').textContent = bank;
        document.getElementById('pvUtr').textContent = utr;
        document.getElementById('pvStatus').textContent = status;
        document.getElementById('pvTotal').textContent = amtStr;

        var sid = document.getElementById('paySupplierSelect').value;
        var v = suppliersMap[sid];
        document.getElementById('pvVendorName').textContent = v ? v.name : '—';
        document.getElementById('pvVendorAddr').textContent = v ? (v.address || '—') : '—';
    };

    window.submitPurchasePayment = function(isDraft) {
        var supplierId = document.getElementById('paySupplierSelect').value;
        var amount = parseFloat(document.getElementById('payAmountInput').value) || 0;
        if (!supplierId) {
            if (typeof toastr !== 'undefined') toastr.error('Please select a Vendor.');
            return;
        }
        if (amount <= 0) {
            if (typeof toastr !== 'undefined') toastr.error('Please enter a valid payment amount.');
            return;
        }

        var url = isEdit ? ('{{ url("purchase/payments") }}/' + editId) : '{{ route("purchase_payment.store") }}';
        fetch(url, {
            method: isEdit ? 'PUT' : 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                supplier_id: parseInt(supplierId, 10),
                invoice_no: document.getElementById('payNumberInput').value,
                ref_no: document.getElementById('payRefInput').value,
                date: document.getElementById('payDateInput').value,
                payment_method: document.getElementById('payMethodSelect').value,
                bank_account: document.getElementById('payBankSelect').value,
                status_label: document.getElementById('payStatusSelect').value,
                utr_no: document.getElementById('payUtrInput').value,
                amount: amount,
                contact_person: document.getElementById('payContactPerson').value,
                vendor_gstin: document.getElementById('payVendorGstin').value,
                notes: document.getElementById('payNotesInput').value,
                is_draft: isDraft
            })
        }).then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.success) {
                if (typeof toastr !== 'undefined') toastr.success(data.message);
                window.location.href = data.redirect || '{{ route("purchase_payment.index") }}';
            } else {
                if (typeof toastr !== 'undefined') toastr.error((data && data.message) || 'Failed to save payment.');
            }
        });
    };

    onPayVendorChange();
})();
</script>
@endsection
