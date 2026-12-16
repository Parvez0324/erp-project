@extends('backEnd.master')

@section('mainContent')
<style>
.kan-cn-page { padding: 10px 18px 14px 18px; width: 100%; box-sizing: border-box; font-family: inherit; }
.kan-cn-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; flex-wrap: wrap; }
.kan-cn-header-left { display: flex; align-items: center; gap: 10px; }
.kan-cn-back-btn { width: 32px; height: 32px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #334155 !important; display: inline-flex; align-items: center; justify-content: center; text-decoration: none !important; font-size: 14px; }
.kan-cn-back-btn:hover { background: #F8FAFC; color: #2563EB; }
.kan-cn-title { margin: 0 !important; font-size: 18px !important; font-weight: 700 !important; color: #0F172A !important; line-height: 1.2 !important; }
.kan-cn-subtitle { margin: 2px 0 0 0 !important; font-size: 11.5px !important; color: #64748B !important; }
.kan-cn-header-actions { display: flex; align-items: center; gap: 8px; }
.kan-cn-btn-outline { height: 34px; padding: 0 13px; border-radius: 8px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #1E293B; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; }
.kan-cn-btn-outline:hover { background: #F8FAFC; border-color: #94A3B8; }
.kan-cn-btn-primary { height: 34px; padding: 0 14px; border-radius: 8px; border: none; background: #2563EB; color: #FFFFFF; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; box-shadow: 0 1px 3px rgba(37,99,235,0.25); }
.kan-cn-btn-primary:hover { background: #1D4ED8; }

.kan-cn-workspace { display: grid; grid-template-columns: minmax(0, 1fr) 310px; gap: 10px; align-items: stretch; }
.kan-cn-left-col { display: flex; flex-direction: column; gap: 10px; min-width: 0; }
.kan-cn-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 10px; padding: 11px 13px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03); box-sizing: border-box; }
.kan-cn-card-title { font-size: 13.5px !important; font-weight: 700 !important; color: #0F172A !important; margin: 0 0 8px 0 !important; line-height: 1.25 !important; }

.kan-cn-top-grid { display: grid; grid-template-columns: minmax(0, 0.85fr) minmax(0, 1.45fr); gap: 10px; align-items: stretch; }
.kan-cn-cust-stack { display: flex; flex-direction: column; gap: 8px; }
.kan-cn-details-top { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; margin-bottom: 8px; }
.kan-cn-details-sub { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }

.kan-cn-field { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.kan-cn-label { font-size: 11px; font-weight: 600; color: #475569; margin: 0; }
.kan-cn-label .req { color: #EF4444; }
.kan-cn-select-wrap { position: relative; flex: 1; min-width: 0; }
.kan-cn-field-icon { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 13px; color: #475569; pointer-events: none; z-index: 3; }
.kan-cn-control { width: 100%; height: 34px !important; min-height: 34px !important; max-height: 34px !important; border: 1px solid #CBD5E1 !important; border-radius: 7px !important; background: #FFFFFF !important; padding: 0 10px !important; font-size: 11.5px !important; font-weight: 500; color: #0F172A !important; outline: none; box-sizing: border-box; }
.kan-cn-readonly { background: #F8FAFC !important; color: #334155 !important; font-weight: 600 !important; }
.kan-cn-static-text { font-size: 11px; color: #1E293B; line-height: 1.35; word-break: break-word; }

.kan-cn-page .kan-date-picker-wrap,
.kan-cn-page .kan-date-picker-wrap > div,
.kan-cn-page .kan-date-picker-wrap input[type="date"] { height: 34px !important; min-height: 34px !important; max-height: 34px !important; line-height: 32px !important; box-sizing: border-box !important; }
.kan-cn-page .kan-date-picker-wrap > div { border-radius: 7px !important; padding: 0 9px !important; gap: 6px !important; }
.kan-cn-page .kan-select-wrap { width: 100%; }
.kan-cn-page .kan-select-btn { height: 34px !important; min-height: 34px !important; max-height: 34px !important; box-sizing: border-box !important; display: flex !important; align-items: center !important; border-radius: 7px !important; border: 1px solid #CBD5E1 !important; background: #FFFFFF !important; font-size: 11.5px !important; font-weight: 500 !important; color: #0F172A !important; padding: 0 10px !important; }
.kan-cn-page .has-left-icon .kan-select-btn { padding-left: 30px !important; }
.kan-cn-page .has-right-link .kan-select-btn-text { padding-right: 26px !important; }
.kan-cn-ext-btn-inside { position: absolute; right: 24px; top: 50%; transform: translateY(-50%); z-index: 4; width: 20px; height: 22px; display: inline-flex; align-items: center; justify-content: center; color: #2563EB !important; font-size: 11px; text-decoration: none !important; border-radius: 4px; }

/* Items Table */
.kan-cn-items-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; gap: 10px; }
.kan-cn-items-actions { display: flex; align-items: center; gap: 8px; }
.kan-cn-btn-primary-sm { height: 30px; padding: 0 11px; border-radius: 7px; border: none; background: #2563EB; color: #FFFFFF; font-size: 11.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; }
.kan-cn-btn-primary-sm:hover { background: #1D4ED8; }
.kan-cn-table-wrap { width: 100%; overflow-x: auto !important; overflow-y: visible; }
.kan-cn-items-table { width: 100%; border-collapse: collapse; table-layout: auto; }
.kan-cn-items-table th { font-size: 10px !important; font-weight: 700 !important; color: #475569 !important; background: #F8FAFC !important; padding: 7px 5px !important; height: 28px !important; border-top: 1px solid #E2E8F0 !important; border-bottom: 1.5px solid #E2E8F0 !important; white-space: nowrap; }
.kan-cn-items-table td { padding: 6px 5px !important; height: 36px !important; border-bottom: 1px solid #F1F5F9 !important; vertical-align: middle !important; font-size: 11px !important; white-space: nowrap; }
.cn-col-hash { width: 22px; text-align: center; color: #64748B; font-weight: 600; }
.cn-col-prod { min-width: 170px; }
.cn-col-hsn { width: 72px; }
.cn-col-qty { min-width: 96px; }
.cn-col-price { width: 82px; }
.cn-col-disc { width: 68px; }
.cn-col-tax { width: 62px; }
.cn-col-amt { width: 80px; text-align: right; font-weight: 700; color: #0F172A; }
.cn-col-act { width: 42px; text-align: center; }

.kan-cn-prod-cell { display: flex; align-items: center; gap: 6px; min-width: 0; }
.kan-cn-prod-thumb { width: 22px; height: 22px; border-radius: 5px; background: #EFF6FF; color: #2563EB; font-size: 11px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
.kan-cn-cell-input { width: 100%; height: 27px !important; border: 1px solid #CBD5E1 !important; border-radius: 5px !important; background: #FFFFFF !important; padding: 0 6px !important; font-size: 11px !important; color: #0F172A !important; box-sizing: border-box; outline: none; }
.kan-cn-items-table .kan-select-btn { height: 27px !important; min-height: 27px !important; max-height: 27px !important; border-radius: 5px !important; font-size: 11px !important; padding: 0 6px !important; }
.cn-num-input { text-align: right; }
.kan-cn-qty-wrap { display: flex; align-items: center; border: 1px solid #CBD5E1; border-radius: 5px; height: 27px; background: #FFFFFF; box-sizing: border-box; position: relative; overflow: visible; }
.kan-cn-qty-num { width: 38px; border: none !important; border-radius: 4px 0 0 4px !important; background: transparent !important; outline: none; padding: 0 3px !important; font-size: 11px !important; text-align: center; height: 25px !important; color: #0F172A; box-sizing: border-box; }
.kan-cn-qty-unit-wrap { flex: 1; min-width: 44px; position: relative; }
.kan-cn-qty-unit-wrap .kan-select-btn { height: 25px !important; min-height: 25px !important; max-height: 25px !important; border: none !important; border-left: 1px solid #E2E8F0 !important; border-radius: 0 4px 4px 0 !important; background: #F8FAFC !important; font-size: 10px !important; padding: 0 4px !important; box-sizing: border-box !important; }
.kan-cn-del-btn { width: 26px; height: 26px; border-radius: 6px; border: none; background: transparent; color: #EF4444; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
.kan-cn-del-btn:hover { background: #FEF2F2; }

/* Bottom Grid: Additional Details & Summary */
.kan-cn-bottom-grid { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.95fr); gap: 10px; align-items: stretch; flex: 1; }
.kan-cn-bottom-grid > .kan-cn-card { display: flex; flex-direction: column; height: 100%; }
.kan-cn-textarea { width: 100%; flex: 1; min-height: 68px; border: 1px solid #CBD5E1; border-radius: 7px; padding: 7px 9px; font-size: 11.5px; color: #0F172A; resize: none; outline: none; box-sizing: border-box; font-family: inherit; }
.kan-cn-summary-rows { display: flex; flex-direction: column; gap: 8px; margin-bottom: 10px; }
.kan-cn-summary-row { display: flex; justify-content: space-between; font-size: 11.5px; color: #475569; }
.kan-cn-summary-row .val { font-weight: 600; color: #0F172A; }
.kan-cn-summary-total { margin-top: auto; display: flex; justify-content: space-between; align-items: center; background: #EFF6FF; color: #2563EB; padding: 9px 12px; border-radius: 7px; font-size: 13px; font-weight: 700; }

/* Right Live Preview */
.kan-cn-preview-col { display: flex; flex-direction: column; }
.kan-cn-preview-card { flex: 1; padding: 9px 11px; display: flex; flex-direction: column; }
.kan-cn-preview-tabs { display: grid; grid-template-columns: 1fr 1fr; border-bottom: 1px solid #E2E8F0; margin-bottom: 8px; }
.kan-cn-tab { border: none; background: transparent; padding: 6px 0; font-size: 11.5px; font-weight: 600; color: #64748B; border-bottom: 2px solid transparent; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 5px; }
.kan-cn-tab.active { color: #2563EB; border-bottom-color: #2563EB; }
.kan-cn-doc-sheet { flex: 1; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px 11px; background: #FFFFFF; font-size: 9.5px; color: #1E293B; display: flex; flex-direction: column; }
.kan-cn-doc-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 6px; padding-bottom: 6px; border-bottom: 1px solid #E2E8F0; }
.kan-cn-doc-org { text-align: right; }
.kan-cn-doc-heading-bar { text-align: center; font-weight: 800; font-size: 13px; letter-spacing: 0.4px; color: #0F172A; padding: 5px 0; border-bottom: 1px solid #E2E8F0; margin-bottom: 7px; }
.kan-cn-doc-meta-grid { display: grid; grid-template-columns: 1fr 1.15fr; gap: 6px; margin-bottom: 7px; }
.kan-cn-doc-lbl { font-size: 8.5px; color: #64748B; }
.kan-cn-doc-strong { font-weight: 700; font-size: 9.5px; color: #0F172A; }
.kan-cn-doc-muted { font-size: 8.5px; color: #64748B; line-height: 1.3; }
.kan-cn-doc-kv { display: flex; flex-direction: column; gap: 2px; font-size: 8.5px; }
.kan-cn-doc-kv > div { display: flex; justify-content: space-between; gap: 4px; }
.kan-cn-doc-kv span { color: #64748B; }
.kan-cn-doc-kv strong { color: #0F172A; font-weight: 600; text-align: right; }

.kan-cn-doc-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
.kan-cn-doc-table th { font-size: 8px !important; font-weight: 700 !important; color: #475569 !important; background: #F8FAFC !important; padding: 4px 3px !important; border-top: 1px solid #E2E8F0 !important; border-bottom: 1px solid #E2E8F0 !important; white-space: nowrap; }
.kan-cn-doc-table td { font-size: 8.5px !important; padding: 4px 3px !important; border-bottom: 1px solid #F1F5F9 !important; }
.kan-cn-doc-totals { display: flex; flex-direction: column; gap: 3px; margin-bottom: 8px; }
.kan-cn-doc-tot-row { display: flex; justify-content: flex-end; gap: 10px; font-size: 9px; color: #475569; }
.kan-cn-doc-tot-final { display: flex; justify-content: space-between; font-size: 10px; font-weight: 700; color: #2563EB; background: #EFF6FF; padding: 5px 8px; border-radius: 5px; margin-top: 2px; }
.kan-cn-doc-reason-box { font-size: 8.5px; color: #334155; padding-top: 6px; border-top: 1px solid #F1F5F9; margin-bottom: 8px; }
.kan-cn-doc-sysnote { color: #64748B; margin-top: 4px; font-size: 8px; }
.kan-cn-doc-footer { margin-top: auto; display: flex; justify-content: space-between; align-items: flex-end; padding-top: 6px; }
.kan-cn-doc-sign-wrap { display: flex; align-items: center; gap: 8px; }
.kan-cn-doc-stamp { width: 44px; height: 44px; border: 1.5px dashed #2563EB; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; font-size: 5px; color: #2563EB; font-weight: 700; text-align: center; transform: rotate(-8deg); }
.kan-cn-doc-sign-box { text-align: center; }
.kan-cn-doc-sign-lbl { font-size: 8px; color: #475569; border-top: 1px solid #CBD5E1; padding-top: 2px; }

/* Modal */
.kan-cn-modal-backdrop { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); z-index: 9999999 !important; display: flex; align-items: center; justify-content: center; padding: 16px; }
.kan-cn-modal { background: #FFFFFF; border-radius: 12px; width: 100%; max-width: 680px; max-height: calc(100vh - 32px); display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2); }
.kan-cn-modal-head { display: flex; align-items: center; justify-content: space-between; padding: 11px 16px; border-bottom: 1px solid #E2E8F0; }
.kan-cn-modal-head h3 { margin: 0 !important; font-size: 14px !important; font-weight: 700 !important; color: #0F172A !important; }
.kan-cn-modal-close { border: none; background: transparent; font-size: 20px; color: #64748B; cursor: pointer; }
.kan-cn-modal-body { padding: 14px; overflow-y: auto; flex: 1; }

@media (max-width: 1220px) { .kan-cn-workspace { grid-template-columns: 1fr; } }
@media (max-width: 900px) { .kan-cn-top-grid, .kan-cn-bottom-grid, .kan-cn-details-top, .kan-cn-details-sub { grid-template-columns: 1fr; } }
</style>
@php
    $isEdit = isset($creditNote) && $creditNote;
    $pageTitle = $isEdit ? 'Edit Credit Note' : 'Create Credit Note';
    $cnNoVal = $isEdit ? $creditNote->invoice_no : $nextCreditNoteNo;
    $cnDateVal = $isEdit && $creditNote->date ? \Carbon\Carbon::parse($creditNote->date)->format('Y-m-d') : date('Y-m-d');
    $selectedCustomerId = $isEdit ? $creditNote->customer_id : ($customers->first()->id ?? '');
    $reasonVal = $cnMeta['reason'] ?? 'Product Return';
    $paymentTermsVal = $cnMeta['payment_terms'] ?? 'Net 30 Days';
    $customerInvoices = $invoices->where('customer_id', (int)$selectedCustomerId)->values();
    $firstCustInv = $customerInvoices->first();
    $origInvNoVal = $cnMeta['original_invoice_no'] ?? ($firstCustInv->invoice_no ?? '');
    $origInvDateVal = $cnMeta['original_invoice_date'] ?? ($firstCustInv && !empty($firstCustInv->date) ? \Carbon\Carbon::parse($firstCustInv->date)->format('Y-m-d') : '');
    $remarksVal = $isEdit ? ($creditNote->notes ?? '') : '';

    $docLogoBase64 = '';
    if (file_exists(public_path('images/kan-logo-normal.png'))) {
        $docLogoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('images/kan-logo-normal.png')));
    }
@endphp

<div class="kan-cn-page" id="createCreditNotePage">
    <input type="hidden" id="cnDocLogoBase64" value="{{ $docLogoBase64 }}">

    <!-- 1. TOP HEADER BAR -->
    <div class="kan-cn-header">
        <div class="kan-cn-header-left">
            <a href="{{ url('sale/credit-notes') }}" class="kan-cn-back-btn" title="Back to Credit Notes">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-cn-title">{{ $pageTitle }}</h1>
                <p class="kan-cn-subtitle">Issue a credit note for an invoice</p>
            </div>
        </div>
        <div class="kan-cn-header-actions">
            <button type="button" class="kan-cn-btn-outline" id="cnSaveDraftBtn" onclick="submitCreditNote(1)">
                <i class="bi bi-file-earmark-check"></i> Save Draft
            </button>
            <button type="button" class="kan-cn-btn-outline" onclick="openCnPreviewModal()">
                <i class="bi bi-eye"></i> Preview
            </button>
            <button type="button" class="kan-cn-btn-primary" id="cnSubmitBtn" onclick="submitCreditNote(0)">
                {{ $isEdit ? 'Update Credit Note' : 'Create Credit Note' }} &rarr;
            </button>
        </div>
    </div>

    <!-- 2. MAIN WORKSPACE: LEFT FORM + RIGHT LIVE PREVIEW -->
    <div class="kan-cn-workspace">
        <!-- LEFT FORM COLUMN -->
        <div class="kan-cn-left-col">
            <!-- Row 1: Customer Details + Credit Note Details -->
            <div class="kan-cn-top-grid">
                <!-- Customer Details Card -->
                <div class="kan-cn-card">
                    <h2 class="kan-cn-card-title">Customer Details</h2>
                    <div class="kan-cn-cust-stack">
                        <div class="kan-cn-field">
                            <label class="kan-cn-label">Customer <span class="req">*</span></label>
                            <div class="kan-cn-select-wrap has-left-icon has-right-link">
                                <i class="bi bi-person-circle kan-cn-field-icon"></i>
                                <select id="cnCustomerId" class="kan-cn-control has-icon kan-custom-select-source" required>
                                    @foreach($customers as $c)
                                    <option value="{{ $c->id }}"
                                        data-address="{{ $c->address ?: '123 Business Park, Mumbai - 400001, India' }}"
                                        data-gstin="{{ $c->tax_number ?: '27ABCDE1234F1Z5' }}"
                                        {{ (int)$selectedCustomerId === (int)$c->id ? 'selected' : '' }}>
                                        {{ $c->name ?: $c->business_name }}
                                    </option>
                                    @endforeach
                                </select>
                                <a href="{{ url('sale/customers') }}" class="kan-cn-ext-btn-inside" title="View Customers" onclick="event.stopPropagation();">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="kan-cn-field">
                            <label class="kan-cn-label">Billing Address</label>
                            <div class="kan-cn-static-text" id="cnCustomerAddress">
                                123 Business Park, Mumbai - 400001, India
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Credit Note Details Card -->
                <div class="kan-cn-card">
                    <h2 class="kan-cn-card-title">Credit Note Details</h2>
                    <div class="kan-cn-details-top">
                        <div class="kan-cn-field">
                            <label class="kan-cn-label">Credit Note No. <span class="req">*</span></label>
                            <input type="text" id="cnNumber" class="kan-cn-control kan-cn-readonly" value="{{ $cnNoVal }}" readonly>
                        </div>
                        <div class="kan-cn-field">
                            <label class="kan-cn-label">Credit Note Date <span class="req">*</span></label>
                            <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openCnDatePicker('cnDate')">
                                <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 9px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 6px; box-sizing: border-box;">
                                    <i class="bi bi-calendar3" style="font-size: 12px; color: #475569; flex-shrink: 0;"></i>
                                    <span id="cnDateDisplay" style="font-size: 11.5px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ \Carbon\Carbon::parse($cnDateVal)->format('M d, Y') }}</span>
                                </div>
                                <input type="date" id="cnDate" value="{{ $cnDateVal }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncCnDateDisplay(this, 'cnDateDisplay'); syncCnPreview();" onclick="openCnDatePicker('cnDate')">
                            </div>
                        </div>
                        <div class="kan-cn-field">
                            <label class="kan-cn-label">Reason <span class="req">*</span></label>
                            <select id="cnReason" class="kan-cn-control kan-custom-select-source">
                                @foreach(['Product Return', 'Damaged Goods', 'Price Adjustment', 'Order Cancelled', 'Billing Error', 'Other'] as $r)
                                <option value="{{ $r }}" {{ $reasonVal === $r ? 'selected' : '' }}>{{ $r }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="kan-cn-details-sub">
                        <div class="kan-cn-field">
                            <label class="kan-cn-label">Original Invoice No.</label>
                            <div class="kan-cn-select-wrap" id="cnOrigInvWrap">
                                <select id="cnOrigInvNo" class="kan-cn-control kan-custom-select-source" onchange="onCnInvoiceChange()">
                                    @forelse($customerInvoices as $inv)
                                    <option value="{{ $inv->invoice_no }}" data-date="{{ $inv->date ? \Carbon\Carbon::parse($inv->date)->format('Y-m-d') : '' }}" {{ $origInvNoVal === $inv->invoice_no ? 'selected' : '' }}>
                                        {{ $inv->invoice_no }}
                                    </option>
                                    @empty
                                    <option value="" data-date="">No invoices found</option>
                                    @endforelse
                                </select>
                            </div>
                        </div>
                        <div class="kan-cn-field">
                            <label class="kan-cn-label">Invoice Date</label>
                            <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openCnDatePicker('cnOrigInvDate')">
                                <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 9px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 6px; box-sizing: border-box;">
                                    <i class="bi bi-calendar3" style="font-size: 12px; color: #475569; flex-shrink: 0;"></i>
                                    <span id="cnOrigInvDateDisplay" style="font-size: 11.5px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ $origInvDateVal ? \Carbon\Carbon::parse($origInvDateVal)->format('M d, Y') : '-' }}</span>
                                </div>
                                <input type="date" id="cnOrigInvDate" value="{{ $origInvDateVal }}" style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncCnDateDisplay(this, 'cnOrigInvDateDisplay'); syncCnPreview();" onclick="openCnDatePicker('cnOrigInvDate')">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 2: Items Card -->
            <div class="kan-cn-card">
                <div class="kan-cn-items-head">
                    <h2 class="kan-cn-card-title" style="margin-bottom: 0 !important;">Items</h2>
                    <div class="kan-cn-items-actions">
                        <button type="button" class="kan-cn-btn-primary-sm" onclick="addCnItemRow(null)">
                            <i class="bi bi-plus-lg"></i> Add Item
                        </button>
                    </div>
                </div>

                <div class="kan-cn-table-wrap">
                    <table class="kan-cn-items-table" id="cnItemsTable">
                        <thead>
                            <tr>
                                <th class="cn-col-hash">#</th>
                                <th class="cn-col-prod">Product / Service</th>
                                <th class="cn-col-hsn">HSN/SAC</th>
                                <th class="cn-col-qty">Qty</th>
                                <th class="cn-col-price">Unit Price (₹)</th>
                                <th class="cn-col-disc">Discount (%)</th>
                                <th class="cn-col-tax">Tax (%)</th>
                                <th class="cn-col-amt">Amount (₹)</th>
                                <th class="cn-col-act">Action</th>
                            </tr>
                        </thead>
                        <tbody id="cnItemsBody"></tbody>
                    </table>
                </div>
            </div>

            <!-- Row 3: Additional Details + Summary (Equalized & Aligned at Bottom) -->
            <div class="kan-cn-bottom-grid">
                <!-- Additional Details -->
                <div class="kan-cn-card">
                    <h2 class="kan-cn-card-title">Additional Details</h2>
                    <div class="kan-cn-field" style="margin-bottom: 8px;">
                        <label class="kan-cn-label">Payment Terms <span class="req">*</span></label>
                        <select id="cnPaymentTerms" class="kan-cn-control kan-custom-select-source">
                            @foreach(['Net 30 Days', 'Net 15 Days', 'Due on Receipt', 'Immediate', 'Adjust in Next Invoice'] as $pt)
                            <option value="{{ $pt }}" {{ $paymentTermsVal === $pt ? 'selected' : '' }}>{{ $pt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="kan-cn-field" style="flex: 1; display: flex; flex-direction: column;">
                        <label class="kan-cn-label">Remarks</label>
                        <textarea id="cnRemarks" class="kan-cn-textarea" placeholder="Reason or additional remarks..." oninput="syncCnPreview()">{{ $remarksVal }}</textarea>
                    </div>
                </div>

                <!-- Summary -->
                <div class="kan-cn-card">
                    <h2 class="kan-cn-card-title">Summary</h2>
                    <div class="kan-cn-summary-rows">
                        <div class="kan-cn-summary-row">
                            <span class="lbl">Sub Total</span>
                            <span class="val" id="cnSummarySubTotal">₹ 0.00</span>
                        </div>
                        <div class="kan-cn-summary-row">
                            <span class="lbl">Discount</span>
                            <span class="val" id="cnSummaryDiscount">₹ 0.00</span>
                        </div>
                        <div class="kan-cn-summary-row">
                            <span class="lbl">Tax (5%)</span>
                            <span class="val" id="cnSummaryTax">₹ 0.00</span>
                        </div>
                    </div>
                    <div class="kan-cn-summary-total">
                        <span>Total Credit Amount</span>
                        <span id="cnSummaryGrandTotal">₹ 0.00</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT LIVE PREVIEW COLUMN -->
        <div class="kan-cn-preview-col">
            <div class="kan-cn-card kan-cn-preview-card">
                <div class="kan-cn-preview-tabs">
                    <button type="button" class="kan-cn-tab active" id="cnTabPreviewBtn" onclick="switchCnRightTab('preview')">
                        <i class="bi bi-eye"></i> Preview
                    </button>
                    <button type="button" class="kan-cn-tab" id="cnTabPdfBtn" onclick="switchCnRightTab('pdf')">
                        <i class="bi bi-file-earmark-pdf"></i> PDF
                    </button>
                </div>

                <!-- PREVIEW SHEET -->
                <div id="cnDocSheet" class="kan-cn-doc-sheet">
                    <div class="kan-cn-doc-top">
                        <div class="kan-cn-doc-brand">
                            @if($docLogoBase64)
                                <img src="{{ $docLogoBase64 }}" alt="KAN ERP" style="height: 22px; width: auto;">
                            @else
                                <span style="font-weight: 800; font-size: 13px; color: #2563EB;">KAN ERP</span>
                            @endif
                        </div>
                        <div class="kan-cn-doc-org">
                            <div class="kan-cn-doc-strong">KAN Industries Pvt. Ltd.</div>
                            <div class="kan-cn-doc-muted">123 Business Park, Mumbai - 400001, India</div>
                            <div class="kan-cn-doc-muted">GSTIN: 27ABCDE1234F1Z5</div>
                        </div>
                    </div>

                    <div class="kan-cn-doc-heading-bar">CREDIT NOTE</div>

                    <div class="kan-cn-doc-meta-grid">
                        <div>
                            <div class="kan-cn-doc-lbl">To,</div>
                            <div class="kan-cn-doc-strong" id="docCnCustomerName">ABC Enterprises</div>
                            <div class="kan-cn-doc-muted" id="docCnCustomerAddress">123 Business Park, Mumbai - 400001, India</div>
                            <div class="kan-cn-doc-muted" id="docCnCustomerGstin">GSTIN: 27ABCDE1234F1Z5</div>
                        </div>
                        <div class="kan-cn-doc-kv">
                            <div><span>Credit Note No.</span><strong id="docCnNo">{{ $cnNoVal }}</strong></div>
                            <div><span>Credit Note Date</span><strong id="docCnDate">-</strong></div>
                            <div><span>Original Invoice No.</span><strong id="docCnOrigInvNo">{{ $origInvNoVal }}</strong></div>
                            <div><span>Invoice Date</span><strong id="docCnOrigInvDate">-</strong></div>
                        </div>
                    </div>

                    <table class="kan-cn-doc-table" id="docCnItemsTable">
                        <thead>
                            <tr>
                                <th style="width: 16px; text-align: center;">#</th>
                                <th style="text-align: left;">Description</th>
                                <th style="width: 44px; text-align: center;">HSN/SAC</th>
                                <th style="width: 24px; text-align: center;">Qty</th>
                                <th style="width: 52px; text-align: right;">Unit Price (₹)</th>
                                <th style="width: 52px; text-align: right;">Amount (₹)</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>

                    <div class="kan-cn-doc-totals">
                        <div class="kan-cn-doc-tot-row">
                            <span>Total Amount (₹) :</span>
                            <strong id="docCnSubTotal">0.00</strong>
                        </div>
                        <div class="kan-cn-doc-tot-row">
                            <span>Tax (5%) :</span>
                            <strong id="docCnTax">0.00</strong>
                        </div>
                        <div class="kan-cn-doc-tot-final">
                            <span>Total Credit Amount :</span>
                            <span id="docCnGrandTotal">₹ 0.00</span>
                        </div>
                    </div>

                    <div class="kan-cn-doc-reason-box">
                        <div><strong>Reason :</strong> <span id="docCnReason">{{ $reasonVal }}</span></div>
                        <div class="kan-cn-doc-sysnote">This is a system generated credit note and does not require a signature.</div>
                    </div>

                    <div class="kan-cn-doc-footer">
                        <div class="kan-cn-doc-qr" title="Verification QR">
                            <svg width="46" height="46" viewBox="0 0 36 36" fill="none">
                                <rect width="36" height="36" rx="2" fill="#FFFFFF"/>
                                <path d="M3 3h10v10H3V3zm2 2v6h6V5H5zm2 2h2v2H7V7zm16-4h10v10H23V3zm2 2v6h6V5h-6zm2 2h2v2h-2V7zM3 23h10v10H3V23zm2 2v6h6v-6H5zm2 2h2v2H7v-2zm9-22h2v4h-2V5zm2 4h2v2h-2V9zm-2 4h4v2h-4v-2zm2 4h2v2h-2v-2zm-4-2h2v4h-2v-4zm-8 4h2v2H5v-2zm4 0h4v2H9v-2zm8 0h2v2h-2v-2zm4 0h4v2h-4v-2zm6 0h4v2h-4v-2zm-14 4h2v4h-2v-4zm4 2h2v2h-2v-2zm4-2h2v4h-2v-4zm4 2h2v2h-2v-2zm4-2h2v2h-2v-2zm-8 6h4v2h-4v-2zm6 0h2v4h-2v-4zm4 2h2v2h-2v-2zm-14 2h2v2h-2v-2zm4 0h2v2h-2v-2z" fill="#0F172A"/>
                            </svg>
                        </div>
                        <div class="kan-cn-doc-sign-wrap">
                            <div class="kan-cn-doc-stamp">
                                <span>KAN INDUSTRIES</span>
                                <span style="font-size: 6px; font-weight: 800;">MUMBAI</span>
                                <span>★</span>
                            </div>
                            <div class="kan-cn-doc-sign-box">
                                <svg width="62" height="20" viewBox="0 0 100 36">
                                    <path d="M 10 25 Q 25 5 40 20 T 60 15 T 85 22" fill="none" stroke="#1E3A8A" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                                <div class="kan-cn-doc-sign-lbl">Authorised Signatory</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PDF SHEET -->
                <div id="cnPdfSheet" class="kan-cn-doc-sheet" style="display: none;">
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 9px 10px; margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 30px; height: 30px; background: #FEE2E2; border: 1px solid #FECACA; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #DC2626;">
                                <i class="bi bi-file-earmark-pdf-fill" style="font-size: 15px;"></i>
                            </div>
                            <div>
                                <div style="font-size: 11px; font-weight: 700; color: #0F172A;" id="cnPdfFileName">{{ $cnNoVal }}.pdf</div>
                                <div style="font-size: 9px; color: #64748B;">A4 Credit Note · Ready for Export</div>
                            </div>
                        </div>
                        <span style="font-size: 8.5px; font-weight: 700; background: #DCFCE7; color: #15803D; padding: 2px 6px; border-radius: 4px;">PDF READY</span>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 6px; margin-bottom: 12px;">
                        <button type="button" class="kan-cn-btn-primary" style="width: 100%; justify-content: center;" onclick="printCnDocument()">
                            <i class="bi bi-printer"></i> Print / Save as PDF
                        </button>
                        <button type="button" class="kan-cn-btn-outline" style="width: 100%; justify-content: center;" onclick="openCnPreviewModal()">
                            <i class="bi bi-arrows-fullscreen"></i> Fullscreen Preview
                        </button>
                    </div>
                    <div style="border-top: 1px solid #E2E8F0; padding-top: 8px; font-size: 9.5px; color: #475569; line-height: 1.5;" id="cnPdfSummaryInfo"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FULLSCREEN PREVIEW MODAL -->
<div class="kan-cn-modal-backdrop" id="cnPreviewModal" style="display: none;" onclick="if(event.target === this) closeCnPreviewModal()">
    <div class="kan-cn-modal">
        <div class="kan-cn-modal-head">
            <h3>Credit Note Preview &mdash; <span id="cnModalNo" style="color: #2563EB;">{{ $cnNoVal }}</span></h3>
            <div style="display: flex; align-items: center; gap: 8px;">
                <button type="button" class="kan-cn-btn-outline" style="height: 28px; font-size: 11px;" onclick="printCnDocument()">
                    <i class="bi bi-printer"></i> Print / PDF
                </button>
                <button type="button" class="kan-cn-modal-close" onclick="closeCnPreviewModal()">&times;</button>
            </div>
        </div>
        <div class="kan-cn-modal-body" style="background: #F1F5F9;">
            <div id="cnModalContent" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; padding: 20px;"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    var cnProducts = @json($products ?? []);
    var cnInvoices = @json($invoices ?? []);
    var cnEditItems = @json($cnItems ?? []);
    var isEditMode = {{ $isEdit ? 'true' : 'false' }};
    var saveUrl = "{{ $isEdit ? url('sale/credit-notes/' . $creditNote->id . '/update') : url('sale/credit-notes/store') }}";
    var listUrl = "{{ url('sale/credit-notes') }}";
    var csrfToken = "{{ csrf_token() }}";
    var cnUnits = ['Pcs', 'Set', 'Box', 'Kg', 'Meter', 'Hrs'];

    function esc(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }

    function fmtNum(n) {
        return (parseFloat(n) || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function fmtDate(val) {
        if (!val) return '-';
        var d = new Date(val + 'T00:00:00');
        if (isNaN(d.getTime())) return val;
        return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }

    window.openCnDatePicker = function(id) {
        var el = document.getElementById(id);
        if (!el) return;
        try {
            if (typeof el.showPicker === 'function') el.showPicker();
            else el.focus();
        } catch (e) { el.focus(); }
    };

    window.syncCnDateDisplay = function(inputEl, displayId) {
        var sp = document.getElementById(displayId);
        if (sp && inputEl) sp.textContent = fmtDate(inputEl.value);
    };

    function refreshKanSelects(scope) {
        if (typeof window.initKanCustomSelects === 'function') {
            window.initKanCustomSelects(scope || document);
        }
    }

    // Close all dropdowns whenever clicking anywhere outside them on the page
    function closeAllPageDropdowns(target) {
        if (!target || !target.closest || (!target.closest('.kan-select-wrap') && !target.closest('.kan-select-menu'))) {
            document.querySelectorAll('.kan-select-menu.open').forEach(function(m) {
                if (typeof m._kanClose === 'function') m._kanClose();
                else m.classList.remove('open', 'dropup', 'kan-select-menu-portal');
            });
            document.querySelectorAll('.kan-select-btn.is-open').forEach(function(b) {
                b.classList.remove('is-open');
            });
        }
        if (!target || !target.closest || !target.closest('.kan-filter-dropdown-wrap')) {
            document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) {
                w.classList.remove('open');
            });
        }
        if (!target || !target.closest || (!target.closest('.kan-dropdown-wrap') && !target.closest('.kan-dropdown-menu'))) {
            document.querySelectorAll('.kan-dropdown-menu.open').forEach(function(m) {
                m.classList.remove('open');
            });
        }
    }

    function buildUnitOptions(selectedUnit) {
        var html = '';
        var found = false;
        cnUnits.forEach(function(u) {
            var sel = (u.toLowerCase() === String(selectedUnit || 'Pcs').toLowerCase()) ? ' selected' : '';
            if (sel) found = true;
            html += '<option value="' + esc(u) + '"' + sel + '>' + esc(u) + '</option>';
        });
        if (!found && selectedUnit) {
            html += '<option value="' + esc(selectedUnit) + '" selected>' + esc(selectedUnit) + '</option>';
        }
        return html;
    }

    var cnSwatches = ['#7C2D12', '#1E3A8A', '#065F46', '#6B21A8', '#9A3412'];

    window.addCnItemRow = function(prefill) {
        var tbody = document.getElementById('cnItemsBody');
        if (!tbody) return;
        var rowIndex = tbody.querySelectorAll('tr.cn-item-row').length;
        var defProd = cnProducts[0] || { id: 1, product_name: "Men's Ethnic Wear", product_sku: '620322', price: 2000, unit_name: 'Pcs' };
        var prodId = prefill ? (prefill.product_id || defProd.id) : defProd.id;
        var prodName = prefill ? (prefill.product_name || '') : (defProd.product_name || '');
        var hsn = prefill ? (prefill.hsn_sac || '620322') : (defProd.product_sku || '620322');
        var qty = prefill ? (parseFloat(prefill.quantity) || 1) : 2;
        var unit = prefill ? (prefill.unit || 'Pcs') : (defProd.unit_name || 'Pcs');
        var price = prefill ? (parseFloat(prefill.price) || 0) : (parseFloat(defProd.price) || 2000);
        var disc = prefill ? (parseFloat(prefill.discount) || 0) : 0;
        var tax = prefill ? (parseFloat(prefill.tax) || 5) : 5;
        var swatch = cnSwatches[rowIndex % cnSwatches.length];
        var initials = (prodName && prodName.trim() ? prodName.trim().substring(0, 2).toUpperCase() : 'PR');

        var tr = document.createElement('tr');
        tr.className = 'cn-item-row';
        tr.innerHTML =
            '<td class="cn-col-hash cn-row-idx">' + (rowIndex + 1) + '</td>' +
            '<td class="cn-col-prod">' +
                '<div class="kan-cn-prod-cell">' +
                    '<input type="hidden" class="cn-prod-id-input" value="' + esc(prodId) + '">' +
                    '<span class="kan-cn-prod-thumb" style="background:' + swatch + '; color:#FFFFFF; font-size:8.5px; font-weight:700;">' + esc(initials) + '</span>' +
                    '<input type="text" class="kan-cn-cell-input cn-prod-name-input" value="' + esc(prodName) + '" placeholder="Product name" oninput="onCnProdNameInput(this)">' +
                '</div>' +
            '</td>' +
            '<td class="cn-col-hsn"><input type="text" class="kan-cn-cell-input cn-hsn-input" value="' + esc(hsn) + '" oninput="recalcCnTotals()"></td>' +
            '<td class="cn-col-qty">' +
                '<div class="kan-cn-qty-wrap">' +
                    '<input type="number" step="1" min="0.01" class="kan-cn-qty-num cn-qty-input" value="' + qty + '" oninput="recalcCnTotals()">' +
                    '<div class="kan-cn-qty-unit-wrap">' +
                        '<select class="cn-unit-select kan-custom-select-source" onchange="recalcCnTotals()">' + buildUnitOptions(unit) + '</select>' +
                    '</div>' +
                '</div>' +
            '</td>' +
            '<td class="cn-col-price"><input type="number" step="0.01" min="0" class="kan-cn-cell-input cn-num-input cn-price-input" value="' + price.toFixed(2) + '" oninput="recalcCnTotals()"></td>' +
            '<td class="cn-col-disc"><input type="number" step="0.01" min="0" max="100" class="kan-cn-cell-input cn-num-input cn-disc-input" value="' + disc.toFixed(2) + '" oninput="recalcCnTotals()"></td>' +
            '<td class="cn-col-tax"><input type="number" step="0.01" min="0" max="100" class="kan-cn-cell-input cn-num-input cn-tax-input" value="' + tax.toFixed(2) + '" oninput="recalcCnTotals()"></td>' +
            '<td class="cn-col-amt cn-amt-cell">0.00</td>' +
            '<td class="cn-col-act"><button type="button" class="kan-cn-del-btn" onclick="removeCnItemRow(this)" title="Remove"><i class="bi bi-trash3"></i></button></td>';
        tbody.appendChild(tr);
        refreshKanSelects(tr);
        recalcCnTotals();
    };

    window.onCnProdNameInput = function(inp) {
        var tr = inp.closest('tr');
        if (!tr) return;
        var val = inp.value.trim();
        var thumb = tr.querySelector('.kan-cn-prod-thumb');
        if (thumb) {
            thumb.textContent = (val || 'PR').substring(0, 2).toUpperCase();
        }
        var match = cnProducts.find(function(p) {
            return p.product_name && p.product_name.toLowerCase() === val.toLowerCase();
        });
        if (match) {
            var pidEl = tr.querySelector('.cn-prod-id-input');
            if (pidEl) pidEl.value = match.id;
            var priceEl = tr.querySelector('.cn-price-input');
            if (priceEl) priceEl.value = (parseFloat(match.price) || 0).toFixed(2);
            var hsnEl = tr.querySelector('.cn-hsn-input');
            if (hsnEl) hsnEl.value = match.product_sku || '620322';
        }
        recalcCnTotals();
    };

    window.removeCnItemRow = function(btn) {
        var rows = document.querySelectorAll('#cnItemsBody tr.cn-item-row');
        if (rows.length <= 1) {
            if (typeof window.showCompactToast === 'function') {
                window.showCompactToast('Required', 'At least one item is required.', 'warning');
            }
            return;
        }
        btn.closest('tr').remove();
        recalcCnTotals();
    };

    window.recalcCnTotals = function() {
        var rows = document.querySelectorAll('#cnItemsBody tr.cn-item-row');
        var subTotal = 0, totalDisc = 0, totalTax = 0;
        var docTbody = document.querySelector('#docCnItemsTable tbody');
        var docHtml = '';

        rows.forEach(function(tr, idx) {
            tr.querySelector('.cn-row-idx').textContent = (idx + 1);
            var prodInp = tr.querySelector('.cn-prod-name-input');
            var prodName = prodInp ? (prodInp.value.trim() || 'Item') : 'Item';
            var hsn = (tr.querySelector('.cn-hsn-input') || {}).value || '';
            var qty = Math.max(0, parseFloat((tr.querySelector('.cn-qty-input') || {}).value) || 0);
            var price = Math.max(0, parseFloat((tr.querySelector('.cn-price-input') || {}).value) || 0);
            var discPct = Math.max(0, Math.min(100, parseFloat((tr.querySelector('.cn-disc-input') || {}).value) || 0));
            var taxPct = Math.max(0, Math.min(100, parseFloat((tr.querySelector('.cn-tax-input') || {}).value) || 0));

            var lineBase = qty * price;
            var lineDisc = lineBase * (discPct / 100);
            var taxable = lineBase - lineDisc;
            var lineTax = taxable * (taxPct / 100);

            subTotal += lineBase;
            totalDisc += lineDisc;
            totalTax += lineTax;

            tr.querySelector('.cn-amt-cell').textContent = fmtNum(taxable);

            docHtml += '<tr>' +
                '<td style="text-align: center;">' + (idx + 1) + '</td>' +
                '<td>' + esc(prodName) + '</td>' +
                '<td style="text-align: center;">' + esc(hsn) + '</td>' +
                '<td style="text-align: center;">' + qty + '</td>' +
                '<td style="text-align: right;">' + fmtNum(price) + '</td>' +
                '<td style="text-align: right; font-weight: 600;">' + fmtNum(taxable) + '</td>' +
            '</tr>';
        });

        if (docTbody) docTbody.innerHTML = docHtml;

        var grandTotal = (subTotal - totalDisc) + totalTax;
        document.getElementById('cnSummarySubTotal').textContent = '₹ ' + fmtNum(subTotal);
        document.getElementById('cnSummaryDiscount').textContent = '₹ ' + fmtNum(totalDisc);
        document.getElementById('cnSummaryTax').textContent = '₹ ' + fmtNum(totalTax);
        document.getElementById('cnSummaryGrandTotal').textContent = '₹ ' + fmtNum(grandTotal);

        document.getElementById('docCnSubTotal').textContent = fmtNum(subTotal - totalDisc);
        document.getElementById('docCnTax').textContent = fmtNum(totalTax);
        document.getElementById('docCnGrandTotal').textContent = '₹ ' + fmtNum(grandTotal);

        syncCnPreview();
    };

    window.syncCnPreview = function() {
        var custSel = document.getElementById('cnCustomerId');
        var custOpt = custSel && custSel.selectedIndex >= 0 ? custSel.options[custSel.selectedIndex] : null;
        var custName = custOpt ? custOpt.text : 'ABC Enterprises';
        var custAddr = custOpt ? (custOpt.dataset.address || '123 Business Park, Mumbai - 400001, India') : '';
        var custGstin = custOpt ? (custOpt.dataset.gstin || '27ABCDE1234F1Z5') : '';

        document.getElementById('cnCustomerAddress').textContent = custAddr;
        document.getElementById('docCnCustomerName').textContent = custName;
        document.getElementById('docCnCustomerAddress').textContent = custAddr;
        document.getElementById('docCnCustomerGstin').textContent = 'GSTIN: ' + custGstin;

        var cnNo = document.getElementById('cnNumber').value;
        var cnDate = fmtDate(document.getElementById('cnDate').value);
        var origNo = document.getElementById('cnOrigInvNo').value || '-';
        var origDate = fmtDate(document.getElementById('cnOrigInvDate').value);
        var reasonSel = document.getElementById('cnReason');
        var reason = reasonSel ? reasonSel.value : 'Product Return';

        document.getElementById('docCnNo').textContent = cnNo;
        document.getElementById('docCnDate').textContent = cnDate;
        document.getElementById('docCnOrigInvNo').textContent = origNo;
        document.getElementById('docCnOrigInvDate').textContent = origDate;
        document.getElementById('docCnReason').textContent = reason;
        document.getElementById('cnPdfFileName').textContent = cnNo + '.pdf';
        document.getElementById('cnModalNo').textContent = cnNo;

        var pdfInfo = document.getElementById('cnPdfSummaryInfo');
        if (pdfInfo) {
            pdfInfo.innerHTML =
                '<div><strong>Customer:</strong> ' + esc(custName) + '</div>' +
                '<div><strong>Credit Note Date:</strong> ' + esc(cnDate) + '</div>' +
                '<div><strong>Reason:</strong> ' + esc(reason) + '</div>' +
                '<div><strong>Total Credit:</strong> ' + esc(document.getElementById('cnSummaryGrandTotal').textContent) + '</div>';
        }
    };

    window.switchCnRightTab = function(tab) {
        var pBtn = document.getElementById('cnTabPreviewBtn');
        var dBtn = document.getElementById('cnTabPdfBtn');
        var docSheet = document.getElementById('cnDocSheet');
        var pdfSheet = document.getElementById('cnPdfSheet');
        if (tab === 'pdf') {
            pBtn.classList.remove('active');
            dBtn.classList.add('active');
            docSheet.style.display = 'none';
            pdfSheet.style.display = 'flex';
        } else {
            dBtn.classList.remove('active');
            pBtn.classList.add('active');
            pdfSheet.style.display = 'none';
            docSheet.style.display = 'flex';
        }
    };

    window.openCnPreviewModal = function() {
        var modal = document.getElementById('cnPreviewModal');
        var content = document.getElementById('cnModalContent');
        var sheet = document.getElementById('cnDocSheet');
        if (content && sheet) {
            content.innerHTML = sheet.innerHTML;
        }
        if (modal) modal.style.display = 'flex';
    };

    window.closeCnPreviewModal = function() {
        var modal = document.getElementById('cnPreviewModal');
        if (modal) modal.style.display = 'none';
    };

    window.printCnDocument = function() {
        var sheet = document.getElementById('cnDocSheet');
        if (!sheet) return;
        var win = window.open('', '_blank', 'width=850,height=700');
        var printCss =
            '@page { size: A4 portrait; margin: 14mm; }' +
            '* { box-sizing: border-box; -webkit-print-color-adjust: exact; print-color-adjust: exact; }' +
            'body { font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; margin: 0; padding: 24px; color: #0F172A; background: #FFFFFF; }' +
            '.cn-print-wrap { max-width: 740px; margin: 0 auto; }' +
            '.kan-cn-doc-top { display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 12px; border-bottom: 1px solid #E2E8F0; }' +
            '.kan-cn-doc-brand img { height: 28px !important; width: auto; display: block; }' +
            '.kan-cn-doc-org { text-align: right; line-height: 1.45; }' +
            '.kan-cn-doc-strong { font-weight: 700; font-size: 13px; color: #0F172A; }' +
            '.kan-cn-doc-muted { font-size: 11px; color: #64748B; line-height: 1.45; }' +
            '.kan-cn-doc-lbl { font-size: 11px; color: #64748B; margin-bottom: 2px; }' +
            '.kan-cn-doc-heading-bar { text-align: center; font-weight: 800; font-size: 16px; letter-spacing: 0.6px; color: #0F172A; padding: 9px 0; border-bottom: 1px solid #E2E8F0; margin-bottom: 14px; }' +
            '.kan-cn-doc-meta-grid { display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; margin-bottom: 16px; }' +
            '.kan-cn-doc-kv { min-width: 250px; display: flex; flex-direction: column; gap: 4px; font-size: 11.5px; }' +
            '.kan-cn-doc-kv > div { display: flex; justify-content: space-between; gap: 16px; }' +
            '.kan-cn-doc-kv span { color: #64748B; }' +
            '.kan-cn-doc-kv strong { color: #0F172A; font-weight: 600; text-align: right; }' +
            '.kan-cn-doc-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }' +
            '.kan-cn-doc-table th { background: #F8FAFC; color: #475569; font-size: 11px; font-weight: 700; padding: 8px 8px; border-top: 1px solid #E2E8F0; border-bottom: 1px solid #E2E8F0; white-space: nowrap; }' +
            '.kan-cn-doc-table td { font-size: 11.5px; padding: 8px 8px; border-bottom: 1px solid #F1F5F9; color: #0F172A; }' +
            '.kan-cn-doc-totals { width: 280px; margin-left: auto; display: flex; flex-direction: column; gap: 6px; margin-bottom: 14px; }' +
            '.kan-cn-doc-tot-row { display: flex; justify-content: space-between; align-items: center; font-size: 11.5px; color: #475569; padding: 0 8px; }' +
            '.kan-cn-doc-tot-row strong { color: #0F172A; font-weight: 600; }' +
            '.kan-cn-doc-tot-final { display: flex; justify-content: space-between; align-items: center; font-size: 12.5px; font-weight: 700; color: #2563EB; background: #EFF6FF; padding: 8px 10px; border-radius: 6px; margin-top: 2px; }' +
            '.kan-cn-doc-reason-box { font-size: 11.5px; color: #334155; padding-top: 10px; border-top: 1px solid #E2E8F0; margin-bottom: 24px; }' +
            '.kan-cn-doc-sysnote { color: #64748B; margin-top: 4px; font-size: 10.5px; }' +
            '.kan-cn-doc-footer { display: flex; justify-content: space-between; align-items: flex-end; padding-top: 10px; }' +
            '.kan-cn-doc-qr svg { width: 64px; height: 64px; display: block; }' +
            '.kan-cn-doc-sign-wrap { display: flex; align-items: center; gap: 16px; }' +
            '.kan-cn-doc-stamp { width: 58px; height: 58px; border: 2px dashed #2563EB; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; line-height: 1.2; font-size: 6.5px; color: #2563EB; font-weight: 700; transform: rotate(-8deg); padding: 4px; }' +
            '.kan-cn-doc-sign-box { text-align: center; }' +
            '.kan-cn-doc-sign-lbl { font-size: 10.5px; color: #475569; border-top: 1px solid #CBD5E1; padding-top: 4px; margin-top: 2px; }' +
            '@media print { body { padding: 0; } }';
        win.document.write('<!DOCTYPE html><html><head><title>' + esc(document.getElementById('cnNumber').value) + '</title><style>' + printCss + '</style></head><body><div class="cn-print-wrap">' + sheet.innerHTML + '</div></body></html>');
        win.document.close();
        win.focus();
        setTimeout(function() { win.print(); }, 250);
    };

    window.submitCreditNote = function(isDraft) {
        var customerId = document.getElementById('cnCustomerId').value;
        var cnDate = document.getElementById('cnDate').value;
        var reason = document.getElementById('cnReason').value;
        if (!customerId || !cnDate) {
            if (typeof window.showCompactToast === 'function') {
                window.showCompactToast('Validation Error', 'Please select Customer and Credit Note Date.', 'error');
            }
            return;
        }

        var items = [];
        document.querySelectorAll('#cnItemsBody tr.cn-item-row').forEach(function(tr) {
            var prodIdEl = tr.querySelector('.cn-prod-id-input');
            var prodNameEl = tr.querySelector('.cn-prod-name-input');
            var unitSel = tr.querySelector('.cn-unit-select');
            items.push({
                product_id: prodIdEl ? prodIdEl.value : 1,
                product_name: prodNameEl ? prodNameEl.value.trim() : '',
                hsn_sac: (tr.querySelector('.cn-hsn-input') || {}).value || '',
                quantity: parseFloat((tr.querySelector('.cn-qty-input') || {}).value) || 1,
                unit: unitSel ? unitSel.value : 'Pcs',
                price: parseFloat((tr.querySelector('.cn-price-input') || {}).value) || 0,
                discount: parseFloat((tr.querySelector('.cn-disc-input') || {}).value) || 0,
                tax: parseFloat((tr.querySelector('.cn-tax-input') || {}).value) || 0
            });
        });

        var btn = isDraft ? document.getElementById('cnSaveDraftBtn') : document.getElementById('cnSubmitBtn');
        if (btn) btn.disabled = true;

        fetch(saveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                credit_note_no: document.getElementById('cnNumber').value,
                customer_id: customerId,
                date: cnDate,
                reason: reason,
                original_invoice_no: document.getElementById('cnOrigInvNo').value,
                original_invoice_date: document.getElementById('cnOrigInvDate').value,
                payment_terms: document.getElementById('cnPaymentTerms').value,
                remarks: document.getElementById('cnRemarks').value,
                is_draft: isDraft ? 1 : 0,
                status: isDraft ? 0 : 1,
                items: items
            })
        }).then(function(r) { return r.json(); }).then(function(data) {
            if (btn) btn.disabled = false;
            if (data.success) {
                var toastTitle = isDraft ? 'Draft Saved' : (isEditMode ? 'Credit Note Updated' : 'Credit Note Created');
                var toastMsg = data.message || (isEditMode ? 'Credit Note updated successfully.' : 'Credit Note created successfully.');
                try {
                    sessionStorage.setItem('kan_cn_pending_toast', JSON.stringify({
                        title: toastTitle,
                        message: toastMsg,
                        type: 'success'
                    }));
                } catch (e) {}
                if (window.KanInstantRouter) {
                    window.KanInstantRouter.clearCache();
                    window.KanInstantRouter.navigate(data.redirect || listUrl);
                } else {
                    window.location.href = data.redirect || listUrl;
                }
            } else {
                if (typeof window.showCompactToast === 'function') {
                    window.showCompactToast('Save Failed', data.message || 'Failed to save credit note.', 'error');
                }
            }
        }).catch(function() {
            if (btn) btn.disabled = false;
            if (typeof window.showCompactToast === 'function') {
                window.showCompactToast('Error', 'Network error while saving credit note.', 'error');
            }
        });
    };

    window.onCnCustomerChange = function() {
        var custSel = document.getElementById('cnCustomerId');
        var invSel = document.getElementById('cnOrigInvNo');
        var wrap = document.getElementById('cnOrigInvWrap');
        if (!custSel || !invSel) {
            syncCnPreview();
            return;
        }
        var custId = custSel.value;
        var matched = cnInvoices.filter(function(inv) {
            return String(inv.customer_id) === String(custId);
        });

        // Remove any previously generated custom select wrapper so it re-renders cleanly
        if (wrap) {
            var oldCustom = wrap.querySelector('.kan-select-wrap');
            if (oldCustom) {
                invSel.classList.remove('kan-select-hidden');
                wrap.insertBefore(invSel, oldCustom);
                oldCustom.remove();
            }
        }

        var html = '';
        if (matched.length > 0) {
            matched.forEach(function(inv, i) {
                var d = inv.date ? String(inv.date).substring(0, 10) : '';
                html += '<option value="' + esc(inv.invoice_no) + '" data-date="' + esc(d) + '"' + (i === 0 ? ' selected' : '') + '>' + esc(inv.invoice_no) + '</option>';
            });
        } else {
            html = '<option value="" data-date="">No invoices found</option>';
        }
        invSel.innerHTML = html;
        refreshKanSelects(wrap || document);
        onCnInvoiceChange();
    };

    window.onCnInvoiceChange = function() {
        var invSel = document.getElementById('cnOrigInvNo');
        var dateInp = document.getElementById('cnOrigInvDate');
        var dateDisp = document.getElementById('cnOrigInvDateDisplay');
        if (invSel && invSel.selectedIndex >= 0) {
            var opt = invSel.options[invSel.selectedIndex];
            var invDate = opt ? (opt.dataset.date || '') : '';
            if (dateInp) dateInp.value = invDate;
            if (dateDisp) dateDisp.textContent = fmtDate(invDate);
        }
        syncCnPreview();
    };

    function initCreditNoteForm() {
        if (cnEditItems && cnEditItems.length > 0) {
            cnEditItems.forEach(function(it) { addCnItemRow(it); });
        } else {
            addCnItemRow(null);
        }

        var custSel = document.getElementById('cnCustomerId');
        if (custSel) custSel.addEventListener('change', onCnCustomerChange);
        var reasonSel = document.getElementById('cnReason');
        if (reasonSel) reasonSel.addEventListener('change', syncCnPreview);

        refreshKanSelects(document.getElementById('createCreditNotePage'));
        syncCnPreview();

        // Capture-phase outside click listener to guarantee all dropdowns close on any page click
        document.addEventListener('click', function(e) { closeAllPageDropdowns(e.target); }, true);
        document.addEventListener('pointerdown', function(e) { closeAllPageDropdowns(e.target); }, true);
    }

    if (document.readyState !== 'loading') initCreditNoteForm();
    else document.addEventListener('DOMContentLoaded', initCreditNoteForm);
})();
</script>

@endpush