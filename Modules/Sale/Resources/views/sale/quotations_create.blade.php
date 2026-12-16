@extends('backEnd.master')

@section('mainContent')
<style>
.kan-qt-page { padding: 10px 18px 14px 18px; }
.kan-qt-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; flex-wrap: wrap; }
.kan-qt-header-left { display: flex; align-items: center; gap: 10px; }
.kan-qt-back-btn { width: 32px; height: 32px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #334155 !important; display: inline-flex; align-items: center; justify-content: center; text-decoration: none !important; font-size: 14px; }
.kan-qt-title { font-size: 18px !important; font-weight: 700 !important; color: #0F172A !important; margin: 0 !important; line-height: 1.2 !important; }
.kan-qt-subtitle { font-size: 11.5px; color: #64748B; margin: 2px 0 0 0; }
.kan-qt-header-actions { display: flex; align-items: center; gap: 8px; }
.kan-qt-btn-outline { height: 34px; padding: 0 13px; border-radius: 8px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #1E293B; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; }
.kan-qt-split-btn { position: relative; display: inline-flex; align-items: center; }
.kan-qt-btn-primary { height: 34px; padding: 0 13px; border-radius: 8px 0 0 8px; border: none; background: #2563EB; color: #FFFFFF; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; }
.kan-qt-btn-primary-caret { height: 34px; width: 28px; border-radius: 0 8px 8px 0; border: none; border-left: 1px solid rgba(255,255,255,0.22); background: #2563EB; color: #FFFFFF; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; font-size: 10px; }
.kan-qt-send-menu { position: absolute; right: 0; top: calc(100% + 4px); background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; box-shadow: 0 10px 24px rgba(15,23,42,0.12); padding: 4px; z-index: 9999; flex-direction: column; min-width: 175px; }
.kan-qt-send-menu button { border: none; background: transparent; text-align: left; padding: 7px 10px; border-radius: 6px; font-size: 12px; color: #1E293B; display: flex; align-items: center; gap: 7px; cursor: pointer; }
.kan-qt-send-menu button:hover { background: #EFF6FF; color: #2563EB; }

.kan-qt-workspace { display: grid; grid-template-columns: minmax(0, 1fr) 285px; gap: 10px; align-items: start; }
.kan-qt-left-col { display: flex; flex-direction: column; gap: 10px; min-width: 0; }
.kan-qt-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 11px 13px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03); box-sizing: border-box; }
.kan-qt-card-title { font-size: 13.5px !important; font-weight: 700 !important; color: #0F172A !important; margin: 0 0 8px 0 !important; line-height: 1.25 !important; }

.kan-qt-top-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.12fr); gap: 10px; align-items: stretch; }
.kan-qt-cust-stack { display: flex; flex-direction: column; gap: 8px; }
.kan-qt-cust-meta { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.9fr); gap: 10px; align-items: start; }
.kan-qt-details-2x2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px 10px; }
.kan-qt-gstin-text { white-space: nowrap; font-weight: 500; }

.kan-qt-field { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.kan-qt-label { font-size: 11px; font-weight: 600; color: #475569; margin: 0; }
.kan-qt-label .req { color: #EF4444; }
.kan-qt-select-wrap { position: relative; flex: 1; min-width: 0; }
.kan-qt-field-icon { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 13px; color: #475569; pointer-events: none; z-index: 3; }
.kan-qt-control { width: 100%; height: 34px !important; border: 1px solid #CBD5E1 !important; border-radius: 7px !important; background: #FFFFFF !important; padding: 0 10px !important; font-size: 11.5px !important; font-weight: 500; color: #0F172A !important; outline: none; box-sizing: border-box; }
.kan-qt-readonly { background: #F8FAFC !important; color: #334155 !important; font-weight: 600 !important; }
.kan-qt-static-text { font-size: 11px; color: #1E293B; line-height: 1.35; padding-top: 2px; word-break: break-word; }

.kan-qt-page .kan-date-picker-wrap,
.kan-qt-page .kan-date-picker-wrap > div,
.kan-qt-page .kan-date-picker-wrap input[type="date"] { height: 34px !important; min-height: 34px !important; max-height: 34px !important; line-height: 32px !important; box-sizing: border-box !important; }
.kan-qt-page .kan-date-picker-wrap > div { border-radius: 7px !important; padding: 0 9px !important; gap: 6px !important; }
.kan-qt-page .kan-select-wrap { width: 100%; }
.kan-qt-page .kan-select-btn { height: 34px !important; min-height: 34px !important; max-height: 34px !important; box-sizing: border-box !important; display: flex !important; align-items: center !important; border-radius: 7px !important; border: 1px solid #CBD5E1 !important; background: #FFFFFF !important; font-size: 11.5px !important; font-weight: 500 !important; color: #0F172A !important; padding: 0 10px !important; }
.kan-qt-page .has-left-icon .kan-select-btn { padding-left: 30px !important; }
.kan-qt-page .has-right-link .kan-select-btn { padding-right: 10px !important; }
.kan-qt-page .has-right-link .kan-select-btn-text { padding-right: 26px !important; }
.kan-qt-ext-btn-inside { position: absolute; right: 24px; top: 50%; transform: translateY(-50%); z-index: 4; width: 20px; height: 22px; display: inline-flex; align-items: center; justify-content: center; color: #2563EB !important; font-size: 11px; text-decoration: none !important; border-radius: 4px; }
.kan-qt-ext-btn-inside:hover { background: #EFF6FF; }

/* Items Table */
.kan-qt-items-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; gap: 10px; }
.kan-qt-items-actions { display: flex; align-items: center; gap: 8px; }
.kan-qt-btn-primary-sm { height: 30px; padding: 0 11px; border-radius: 7px; border: none; background: #2563EB; color: #FFFFFF; font-size: 11.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; }
.kan-qt-btn-outline-sm { height: 30px; padding: 0 11px; border-radius: 7px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #1E293B; font-size: 11.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; }
.kan-qt-table-wrap { width: 100%; overflow-x: auto !important; overflow-y: visible; }
.kan-qt-items-table { width: 100%; border-collapse: collapse; table-layout: auto; }
.kan-qt-items-table th { font-size: 10px !important; font-weight: 700 !important; color: #475569 !important; background: #F8FAFC !important; padding: 7px 4px !important; height: 28px !important; border-top: 1px solid #E2E8F0 !important; border-bottom: 1.5px solid #E2E8F0 !important; white-space: nowrap; }
.kan-qt-items-table td { padding: 6px 4px !important; height: 36px !important; border-bottom: 1px solid #F1F5F9 !important; vertical-align: middle !important; font-size: 10.5px !important; white-space: nowrap; }
.kan-qt-items-table .qt-col-hash { width: 20px; text-align: center; }
.kan-qt-items-table .qt-col-prod { min-width: 155px; }
.kan-qt-items-table .qt-col-desc { min-width: 140px; }
.kan-qt-items-table .qt-col-hsn  { width: 56px; text-align: center; }
.kan-qt-items-table .qt-col-qty  { min-width: 96px; }
.kan-qt-items-table .qt-col-price{ width: 68px; }
.kan-qt-items-table .qt-col-disc { width: 54px; }
.kan-qt-items-table .qt-col-tax  { width: 58px; }
.kan-qt-items-table .qt-col-amt  { width: 76px; }
.kan-qt-items-table .qt-col-act  { width: 44px; text-align: center; }
.qt-col-idx { text-align: center; font-weight: 600; color: #64748B; }
.kan-qt-prod-cell { display: flex; align-items: center; gap: 5px; min-width: 0; }
.kan-qt-prod-thumb { width: 20px; height: 20px; border-radius: 5px; color: #FFFFFF; font-size: 8.5px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
.qt-prod-name-input { flex: 1; min-width: 0; font-weight: 600 !important; }
.kan-qt-cell-input { width: 100%; height: 26px !important; border: 1px solid #CBD5E1 !important; border-radius: 5px !important; background: #FFFFFF !important; padding: 0 5px !important; font-size: 10.5px !important; color: #0F172A !important; box-sizing: border-box; outline: none; }
.kan-qt-items-table .qt-desc-input,
.kan-qt-items-table .qt-hsn-input { border-color: transparent !important; background: transparent !important; padding: 0 2px !important; }
.kan-qt-items-table .qt-desc-input:focus,
.kan-qt-items-table .qt-hsn-input:focus { border-color: #2563EB !important; background: #FFFFFF !important; }
.kan-qt-items-table .kan-select-btn { height: 26px !important; min-height: 26px !important; max-height: 26px !important; border-radius: 5px !important; border: 1px solid #CBD5E1 !important; font-size: 10.5px !important; padding: 0 6px !important; }
.qt-num-input { text-align: right; }
.kan-qt-qty-wrap { display: flex; align-items: center; border: 1px solid #CBD5E1; border-radius: 5px; overflow: visible !important; height: 26px; background: #FFFFFF; position: relative; }
.kan-qt-qty-num { width: 34px; border: none !important; border-radius: 5px 0 0 5px !important; outline: none; padding: 0 2px !important; font-size: 10.5px !important; text-align: center; height: 24px !important; color: #0F172A; }
.kan-qt-qty-unit-wrap { flex: 1; min-width: 44px; position: relative; }
.kan-qt-qty-unit-wrap .kan-select-btn { height: 24px !important; min-height: 24px !important; max-height: 24px !important; border: none !important; border-left: 1px solid #E2E8F0 !important; border-radius: 0 5px 5px 0 !important; background: #F8FAFC !important; font-size: 10px !important; padding: 0 4px !important; }
.kan-qt-qty-wrap .kan-select-menu { min-width: 78px !important; right: 0 !important; }
.qt-amt-cell { text-align: right; font-weight: 700 !important; color: #0F172A !important; white-space: nowrap; }
.kan-qt-del-btn { width: 26px; height: 26px; border-radius: 6px; border: none; background: transparent; color: #EF4444; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
.kan-qt-del-btn:hover { background: #FEF2F2; }
.kan-qt-notes-toggle-wrap { margin-top: 8px; }
.kan-qt-notes-toggle { border: none; background: transparent; padding: 0; font-size: 12px; font-weight: 600; color: #2563EB; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; }

/* Bottom Grid: Terms & Additional Info */
.kan-qt-bottom-grid { display: grid; grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.2fr); gap: 10px; align-items: stretch; }
.kan-qt-bottom-grid > .kan-qt-card { display: flex; flex-direction: column; height: 100%; }
.kan-qt-editor-wrap { border: 1px solid #CBD5E1; border-radius: 8px; overflow: hidden; flex: 1; display: flex; flex-direction: column; }
.kan-qt-editor-toolbar { display: flex; align-items: center; gap: 4px; padding: 4px 8px; background: #F8FAFC; border-bottom: 1px solid #E2E8F0; }
.kan-qt-editor-toolbar button { width: 22px; height: 22px; border: none; background: transparent; border-radius: 4px; color: #334155; font-size: 11.5px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
.kan-qt-editor-toolbar button:hover { background: #E2E8F0; }
.kan-qt-editor-toolbar .sep { width: 1px; height: 13px; background: #CBD5E1; margin: 0 3px; }
.kan-qt-editor-body { padding: 7px 10px; min-height: 68px; flex: 1; font-size: 11.5px; line-height: 1.45; color: #1E293B; outline: none; }
.kan-qt-add-top { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto; gap: 10px; margin-bottom: 8px; align-items: start; }
.kan-qt-radio-group { display: flex; flex-direction: column; gap: 4px; padding-top: 2px; }
.kan-qt-radio { display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; color: #1E293B; cursor: pointer; margin: 0; }
.kan-qt-textarea { width: 100%; height: 50px; min-height: 50px; border: 1px solid #CBD5E1; border-radius: 7px; padding: 6px 9px; font-size: 11.5px; color: #0F172A; resize: none; outline: none; box-sizing: border-box; font-family: inherit; }

/* Right Live Document Preview */
.kan-qt-preview-col { position: sticky; top: 12px; display: flex; flex-direction: column; }
.kan-qt-preview-card { padding: 9px 11px; display: flex; flex-direction: column; }
.kan-qt-preview-tabs { display: grid; grid-template-columns: 1fr 1fr; border-bottom: 1px solid #E2E8F0; margin-bottom: 8px; }
.kan-qt-tab { border: none; background: transparent; padding: 6px 0; font-size: 11.5px; font-weight: 600; color: #64748B; border-bottom: 2px solid transparent; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 5px; }
.kan-qt-tab.active { color: #2563EB; border-bottom-color: #2563EB; }
.kan-qt-doc-sheet { border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px 11px; background: #FFFFFF; font-size: 10px; color: #1E293B; display: flex; flex-direction: column; }
.kan-qt-doc-top { display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 6px; margin-bottom: 6px; }
.kan-qt-doc-brand { display: flex; align-items: center; gap: 5px; }
.kan-qt-doc-title-box { text-align: right; }
.kan-qt-doc-heading { font-weight: 800; font-size: 11.5px; color: #0F172A; }
.kan-qt-doc-no { font-size: 9.5px; color: #64748B; }
.kan-qt-doc-parties { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-bottom: 6px; }
.kan-qt-doc-lbl { font-size: 9px; color: #64748B; }
.kan-qt-doc-strong { font-weight: 700; font-size: 10px; color: #0F172A; }
.kan-qt-doc-muted { font-size: 9px; color: #64748B; line-height: 1.25; }
.kan-qt-doc-dates { display: flex; justify-content: space-between; font-size: 9px; color: #475569; margin-bottom: 6px; padding-bottom: 5px; border-bottom: 1px solid #F1F5F9; }
.kan-qt-doc-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
.kan-qt-doc-table th { font-size: 8.5px !important; font-weight: 600 !important; color: #64748B !important; background: #F8FAFC !important; padding: 4px 2px !important; height: auto !important; border-bottom: 1px solid #E2E8F0 !important; white-space: nowrap; }
.kan-qt-doc-table td { font-size: 9px !important; padding: 4px 2px !important; height: auto !important; line-height: 1.25 !important; border-bottom: 1px solid #F1F5F9 !important; }
.kan-qt-doc-totals { display: flex; flex-direction: column; gap: 3px; margin-bottom: 8px; }
.kan-qt-doc-tot-row { display: flex; justify-content: space-between; font-size: 9.5px; color: #475569; }
.kan-qt-doc-tot-final { display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; color: #2563EB; background: #EFF6FF; padding: 5px 8px; border-radius: 6px; margin-top: 2px; }
.kan-qt-doc-footer { border-top: 1px solid #F1F5F9; padding-top: 6px; margin-top: 2px; }
.kan-qt-doc-thanks { font-weight: 700; font-size: 9.5px; color: #0F172A; }
.kan-qt-doc-for { font-size: 9px; color: #64748B; margin-bottom: 10px; }
.kan-qt-doc-sign { font-size: 9.5px; color: #475569; font-style: italic; border-top: 1px dashed #CBD5E1; display: inline-block; padding-top: 3px; }

/* Modals */
.kan-qt-modal-backdrop { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); z-index: 9999999 !important; display: flex; align-items: center; justify-content: center; padding: 16px; }
.kan-qt-modal { background: #FFFFFF; border-radius: 12px; width: 100%; max-width: 560px; max-height: calc(100vh - 32px); display: flex; flex-direction: column; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2); overflow: hidden; }
.kan-qt-modal-head { display: flex; align-items: center; justify-content: space-between; padding: 11px 16px; border-bottom: 1px solid #E2E8F0; flex-shrink: 0; }
.kan-qt-modal-head h3 { margin: 0 !important; font-size: 14px !important; font-weight: 700 !important; color: #0F172A !important; }
.kan-qt-modal-close { border: none; background: transparent; font-size: 20px; line-height: 1; color: #64748B; cursor: pointer; }
.kan-qt-modal-body { padding: 12px 16px; overflow-y: auto; flex: 1; min-height: 0; }
.kan-qt-modal-foot { display: flex; justify-content: flex-end; gap: 8px; padding: 10px 16px; border-top: 1px solid #F1F5F9; flex-shrink: 0; background: #FFFFFF; }

@media (max-width: 1220px) { .kan-qt-workspace { grid-template-columns: 1fr; } .kan-qt-preview-col { position: static; } }
@media (max-width: 900px) { .kan-qt-top-grid, .kan-qt-bottom-grid, .kan-qt-cust-meta, .kan-qt-details-2x2, .kan-qt-add-top { grid-template-columns: 1fr; } }
</style>
@php
    $isEdit = isset($quotation) && $quotation;
    $pageTitle = $isEdit ? 'Edit Quotation' : 'Create Quotation';
    $quoteNoVal = $isEdit ? $quotation->invoice_no : $nextQuotationNo;
    $defaultCustomer = $customers->first(function($c) {
        return stripos($c->name ?? '', 'ABC Enterprises') !== false;
    }) ?? $customers->first();
    $selectedCustomerId = $isEdit ? $quotation->customer_id : ($defaultCustomer->id ?? null);
    $selectedCustomer = $customers->firstWhere('id', $selectedCustomerId) ?? $defaultCustomer;
    $quoteDateVal = $isEdit ? $quotation->date : date('Y-m-d');
    $validTillVal = $isEdit ? ($quoteMeta['valid_till'] ?? date('Y-m-d', strtotime('+30 days'))) : date('Y-m-d', strtotime('+30 days'));
    $selectedSalesPersonId = $isEdit ? $quotation->user_id : ($salesPersons->skip(1)->first()->id ?? ($salesPersons->first()->id ?? 1));
    $paymentTermsVal = $isEdit ? ($quoteMeta['payment_terms'] ?? 'Net 30 Days') : 'Net 30 Days';
    $shippingMethodVal = $isEdit ? ($quoteMeta['shipping_method'] ?? 'Courier') : 'Courier';
    $quotationTypeVal = $isEdit ? ($quoteMeta['quotation_type'] ?? 'Standard') : 'Standard';
    $remarksVal = $isEdit ? ($quotation->notes ?? '') : 'Thank you for your business!';
    $extraNotesVal = $isEdit ? ($quoteMeta['extra_notes'] ?? '') : '';
    $defaultTermsHtml = "1. Payment Terms: 50% Advance, 50% against delivery.<br>2. Delivery: Within 7-10 working days.<br>3. This quotation is valid for 30 days from the date of issue.";
    $termsHtmlVal = $isEdit && !empty($quoteMeta['terms_html']) ? $quoteMeta['terms_html'] : $defaultTermsHtml;

    $starterItems = [];
    if ($isEdit && $quoteItems->count() > 0) {
        foreach ($quoteItems as $it) {
            $starterItems[] = [
                'product_id' => $it->product_id,
                'product_name' => $it->product_name ?? '',
                'description' => $it->description,
                'hsn_sac' => $it->hsn_sac,
                'quantity' => (float) $it->quantity,
                'unit' => $it->unit,
                'price' => (float) $it->price,
                'discount' => (float) $it->discount,
                'tax' => (float) $it->tax,
            ];
        }
    }
@endphp

<div class="kan-qt-page" id="createQuotationPage">
    <!-- 1. PAGE HEADER -->
    <div class="kan-qt-header">
        <div class="kan-qt-header-left">
            <a href="{{ url('sale/quotations') }}" class="kan-qt-back-btn" title="Back to Quotations">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-qt-title">{{ $pageTitle }}</h1>
                <p class="kan-qt-subtitle">Prepare a professional quotation for your customer</p>
            </div>
        </div>
        <div class="kan-qt-header-actions">
            <button type="button" class="kan-qt-btn-outline" id="qtSaveDraftBtn" onclick="submitQuotation(1, 0)">
                <i class="bi bi-calendar2-check"></i> Save Draft
            </button>
            <button type="button" class="kan-qt-btn-outline" onclick="openQtPreviewModal()">
                <i class="bi bi-eye"></i> Preview
            </button>
            <div class="kan-qt-split-btn">
                <button type="button" class="kan-qt-btn-primary" id="qtSubmitBtn" onclick="submitQuotation(0, 1)">
                    <i class="bi bi-send"></i> {{ $isEdit ? 'Update Quotation' : 'Send Quotation' }}
                </button>
                <button type="button" class="kan-qt-btn-primary-caret" onclick="toggleQtSendMenu(event)" title="More options">
                    <i class="bi bi-chevron-down"></i>
                </button>
                <div class="kan-qt-send-menu" id="qtSendMenu" style="display: none;">
                    <button type="button" onclick="submitQuotation(0, 1)"><i class="bi bi-send"></i> Save &amp; Send</button>
                    <button type="button" onclick="submitQuotation(0, 2)"><i class="bi bi-check2-circle"></i> Save &amp; Mark Accepted</button>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. MAIN WORKSPACE: LEFT FORM + RIGHT LIVE PREVIEW -->
    <div class="kan-qt-workspace">
        <!-- LEFT FORM COLUMN -->
        <div class="kan-qt-left-col">
            <!-- Row 1: Customer Details + Quotation Details -->
            <div class="kan-qt-top-grid">
                <!-- Customer Details Card -->
                <div class="kan-qt-card">
                    <h2 class="kan-qt-card-title">Customer Details</h2>
                    <div class="kan-qt-cust-stack">
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Customer <span class="req">*</span></label>
                            <div class="kan-qt-select-wrap has-left-icon has-right-link">
                                <i class="bi bi-person-circle kan-qt-field-icon"></i>
                                <select id="qtCustomerId" class="kan-qt-control has-icon kan-custom-select-source" required>
                                    @foreach($customers as $c)
                                    <option value="{{ $c->id }}"
                                        data-address="{{ $c->address ?: '123 Business Park, Mumbai - 400001, India' }}"
                                        data-gstin="{{ $c->tax_number ?: '27ABCDE1234F1Z5' }}"
                                        {{ (int)$selectedCustomerId === (int)$c->id ? 'selected' : '' }}>
                                        {{ $c->name ?: $c->business_name }}
                                    </option>
                                    @endforeach
                                </select>
                                <a href="{{ url('sale/customers') }}" class="kan-qt-ext-btn-inside" title="View Customers" onclick="event.stopPropagation();">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="kan-qt-cust-meta">
                            <div class="kan-qt-field">
                                <label class="kan-qt-label">Customer Address</label>
                                <div class="kan-qt-static-text" id="qtCustomerAddress">
                                    {{ $selectedCustomer->address ?: '123 Business Park, Mumbai - 400001, India' }}
                                </div>
                            </div>
                            <div class="kan-qt-field">
                                <label class="kan-qt-label">GSTIN</label>
                                <div class="kan-qt-static-text kan-qt-gstin-text" id="qtCustomerGstin">
                                    {{ $selectedCustomer->tax_number ?: '27ABCDE1234F1Z5' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quotation Details Card -->
                <div class="kan-qt-card">
                    <h2 class="kan-qt-card-title">Quotation Details</h2>
                    <div class="kan-qt-details-2x2">
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Quotation No. <span class="req">*</span></label>
                            <input type="text" id="qtNumberInput" class="kan-qt-control kan-qt-readonly" value="{{ $quoteNoVal }}" readonly>
                        </div>
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Quotation Date <span class="req">*</span></label>
                            <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openQtDatePicker('qtDateInput')">
                                <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 9px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 6px; box-sizing: border-box;">
                                    <i class="bi bi-calendar3" style="font-size: 12px; color: #475569; flex-shrink: 0;"></i>
                                    <span id="qtDateDisplay" style="font-size: 11.5px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ \Carbon\Carbon::parse($quoteDateVal)->format('M d, Y') }}</span>
                                </div>
                                <input type="date" id="qtDateInput" value="{{ $quoteDateVal }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncQtDateDisplay(this, 'qtDateDisplay'); updateLivePreview();" onclick="openQtDatePicker('qtDateInput')">
                            </div>
                        </div>
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Valid Till <span class="req">*</span></label>
                            <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openQtDatePicker('qtValidTillInput')">
                                <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 9px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 6px; box-sizing: border-box;">
                                    <i class="bi bi-calendar3" style="font-size: 12px; color: #475569; flex-shrink: 0;"></i>
                                    <span id="qtValidTillDisplay" style="font-size: 11.5px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ \Carbon\Carbon::parse($validTillVal)->format('M d, Y') }}</span>
                                </div>
                                <input type="date" id="qtValidTillInput" value="{{ $validTillVal }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncQtDateDisplay(this, 'qtValidTillDisplay'); updateLivePreview();" onclick="openQtDatePicker('qtValidTillInput')">
                            </div>
                        </div>
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Sales Person</label>
                            <div class="kan-qt-select-wrap has-left-icon">
                                <i class="bi bi-person kan-qt-field-icon"></i>
                                <select id="qtSalesPersonId" class="kan-qt-control has-icon kan-custom-select-source">
                                    @foreach($salesPersons as $sp)
                                    <option value="{{ $sp->id }}" {{ (int)$selectedSalesPersonId === (int)$sp->id ? 'selected' : '' }}>
                                        {{ $sp->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 2: Quotation Items -->
            <div class="kan-qt-card">
                <div class="kan-qt-items-head">
                    <h2 class="kan-qt-card-title" style="margin-bottom: 0 !important;">Quotation Items</h2>
                    <div class="kan-qt-items-actions">
                        <button type="button" class="kan-qt-btn-primary-sm" onclick="addQtItemRow(null, true)">
                            <i class="bi bi-plus-lg"></i> Add Product
                        </button>
                        <button type="button" class="kan-qt-btn-outline-sm" onclick="openQtBulkModal()">
                            <i class="bi bi-file-earmark-plus"></i> Bulk Add <i class="bi bi-chevron-down" style="font-size: 9px;"></i>
                        </button>
                    </div>
                </div>

                <div class="kan-qt-table-wrap">
                    <table class="kan-qt-items-table" id="qtItemsTable">
                        <thead>
                            <tr>
                                <th class="qt-col-hash">#</th>
                                <th class="qt-col-prod">Product / Service</th>
                                <th class="qt-col-desc">Description</th>
                                <th class="qt-col-hsn">HSN/SAC</th>
                                <th class="qt-col-qty">Qty</th>
                                <th class="qt-col-price" style="text-align: right;">Unit Price (₹)</th>
                                <th class="qt-col-disc" style="text-align: right;">Disc (%)</th>
                                <th class="qt-col-tax">Tax (%)</th>
                                <th class="qt-col-amt" style="text-align: right;">Amount (₹)</th>
                                <th class="qt-col-act" style="text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="qtItemsBody"></tbody>
                    </table>
                </div>

                <div class="kan-qt-notes-toggle-wrap">
                    <button type="button" class="kan-qt-notes-toggle" onclick="toggleQtNotesBox()">
                        <i class="bi bi-file-text"></i> Add Notes / Terms &amp; Conditions
                    </button>
                    <div id="qtExtraNotesBox" style="display: {{ !empty($extraNotesVal) ? 'block' : 'none' }}; margin-top: 8px;">
                        <textarea id="qtExtraNotesInput" class="kan-qt-textarea" rows="2" placeholder="Optional internal or customer notes...">{{ $extraNotesVal }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Row 3: Terms & Conditions + Additional Information -->
            <div class="kan-qt-bottom-grid">
                <!-- Terms & Conditions -->
                <div class="kan-qt-card">
                    <h2 class="kan-qt-card-title">Terms &amp; Conditions</h2>
                    <div class="kan-qt-editor-wrap">
                        <div class="kan-qt-editor-toolbar">
                            <button type="button" onmousedown="event.preventDefault(); execQtFmt('bold')" title="Bold"><b>B</b></button>
                            <button type="button" onmousedown="event.preventDefault(); execQtFmt('italic')" title="Italic"><i>I</i></button>
                            <button type="button" onmousedown="event.preventDefault(); execQtFmt('underline')" title="Underline"><u>U</u></button>
                            <span class="sep"></span>
                            <button type="button" onmousedown="event.preventDefault(); execQtFmt('insertUnorderedList')" title="Bullet List"><i class="bi bi-list-ul"></i></button>
                            <button type="button" onmousedown="event.preventDefault(); execQtFmt('insertOrderedList')" title="Numbered List"><i class="bi bi-list-ol"></i></button>
                        </div>
                        <div id="qtTermsEditor" class="kan-qt-editor-body" contenteditable="true">{!! $termsHtmlVal !!}</div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="kan-qt-card">
                    <h2 class="kan-qt-card-title">Additional Information</h2>
                    <div class="kan-qt-add-top">
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Payment Terms</label>
                            <select id="qtPaymentTerms" class="kan-qt-control kan-custom-select-source">
                                @foreach(['Net 30 Days', 'Net 15 Days', 'Due on Receipt', '50% Advance', 'Net 45 Days'] as $pt)
                                <option value="{{ $pt }}" {{ $paymentTermsVal === $pt ? 'selected' : '' }}>{{ $pt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Shipping Method</label>
                            <select id="qtShippingMethod" class="kan-qt-control kan-custom-select-source">
                                @foreach(['Courier', 'Standard Freight', 'Express Air', 'Self Pickup'] as $sm)
                                <option value="{{ $sm }}" {{ $shippingMethodVal === $sm ? 'selected' : '' }}>{{ $sm }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Quotation Type</label>
                            <div class="kan-qt-radio-group">
                                <label class="kan-qt-radio">
                                    <input type="radio" name="qt_type_radio" value="Standard" {{ $quotationTypeVal === 'Standard' ? 'checked' : '' }}>
                                    <span>Standard</span>
                                </label>
                                <label class="kan-qt-radio">
                                    <input type="radio" name="qt_type_radio" value="Customized" {{ $quotationTypeVal === 'Customized' ? 'checked' : '' }}>
                                    <span>Customized</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="kan-qt-field">
                        <label class="kan-qt-label">Remarks</label>
                        <textarea id="qtRemarks" class="kan-qt-textarea" oninput="updateLivePreview()" placeholder="Thank you for your business!">{{ $remarksVal }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT LIVE PREVIEW & PDF COLUMN -->
        <div class="kan-qt-preview-col">
            <div class="kan-qt-card kan-qt-preview-card">
                <div class="kan-qt-preview-tabs">
                    <button type="button" class="kan-qt-tab active" id="qtTabPreview" onclick="switchQtRightTab('preview')">
                        <i class="bi bi-eye"></i> Preview
                    </button>
                    <button type="button" class="kan-qt-tab" id="qtTabPdf" onclick="printQuotationPdf()">
                        <i class="bi bi-file-earmark-pdf"></i> PDF
                    </button>
                </div>

                <div class="kan-qt-doc-sheet" id="qtDocSheet">
                    <div class="kan-qt-doc-top">
                        <div class="kan-qt-doc-brand">
                            @if(!empty($setting->invoice_logo) && file_exists(base_path($setting->invoice_logo)))
                                <img src="{{ asset($setting->invoice_logo) }}" alt="Company Logo" style="height: 28px; width: auto; max-width: 130px; object-fit: contain; display: block;">
                            @else
                                <img src="{{ asset('public/images/kan-logo-normal.png') }}" onerror="this.onerror=null; this.src='https://crm.kaninfos.com/images/kan_global_corporate_logo_normal_transparent.png';" alt="KAN Logo" style="height: 28px; width: auto; max-width: 120px; object-fit: contain; display: block;">
                            @endif
                        </div>
                        <div class="kan-qt-doc-title-box">
                            <div class="kan-qt-doc-heading">QUOTATION</div>
                            <div class="kan-qt-doc-no" id="pvDocNo">{{ $quoteNoVal }}</div>
                        </div>
                    </div>
                    <div style="border-bottom: 1.5px solid #2563EB; margin-bottom: 8px;"></div>

                    <div class="kan-qt-doc-parties">
                        <div>
                            <div class="kan-qt-doc-lbl">From:</div>
                            <div class="kan-qt-doc-strong">KAN Industries Pvt. Ltd.</div>
                            <div class="kan-qt-doc-muted">123 Business Park, Mumbai - 400001, India</div>
                            <div class="kan-qt-doc-muted">GSTIN: 27ABCDE1234F1Z5</div>
                        </div>
                        <div>
                            <div class="kan-qt-doc-lbl">To:</div>
                            <div class="kan-qt-doc-strong" id="pvCustName">{{ $selectedCustomer->name ?: 'ABC Enterprises' }}</div>
                            <div class="kan-qt-doc-muted" id="pvCustAddr">{{ $selectedCustomer->address ?: '123 Business Park, Mumbai - 400001, India' }}</div>
                        </div>
                    </div>

                    <div class="kan-qt-doc-dates">
                        <div>Quotation Date : <strong id="pvQuoteDate">{{ \Carbon\Carbon::parse($quoteDateVal)->format('M d, Y') }}</strong></div>
                        <div>Valid Till : <strong id="pvValidTill">{{ \Carbon\Carbon::parse($validTillVal)->format('M d, Y') }}</strong></div>
                    </div>

                    <table class="kan-qt-doc-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Qty</th>
                                <th style="text-align:right;">Rate (₹)</th>
                                <th style="text-align:right;">Amount (₹)</th>
                            </tr>
                        </thead>
                        <tbody id="pvItemsBody"></tbody>
                    </table>

                    <div class="kan-qt-doc-totals">
                        <div class="kan-qt-doc-tot-row">
                            <span>Sub Total</span>
                            <strong id="pvSubTotal">₹ 0.00</strong>
                        </div>
                        <div class="kan-qt-doc-tot-row">
                            <span>Discount</span>
                            <strong id="pvDiscount">-₹ 0.00</strong>
                        </div>
                        <div class="kan-qt-doc-tot-row">
                            <span id="pvTaxLbl">Tax (5%)</span>
                            <strong id="pvTax">₹ 0.00</strong>
                        </div>
                        <div class="kan-qt-doc-tot-final">
                            <span>Total Amount</span>
                            <span id="pvGrandTotal">₹ 0.00</span>
                        </div>
                    </div>

                    <div class="kan-qt-doc-footer">
                        <div class="kan-qt-doc-thanks" id="pvRemarks">{{ $remarksVal ?: 'Thank you for your business!' }}</div>
                        <div class="kan-qt-doc-for">For KAN Industries Pvt. Ltd.</div>
                        <div class="kan-qt-doc-sign">Authorized Signatory</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="kan-qt-modal-backdrop" id="qtPreviewModal" style="display: none;">
    <div class="kan-qt-modal">
        <div class="kan-qt-modal-head">
            <h3>Quotation Preview</h3>
            <button type="button" class="kan-qt-modal-close" onclick="closeQtModal('qtPreviewModal')">&times;</button>
        </div>
        <div class="kan-qt-modal-body" id="qtModalPreviewBody"></div>
        <div class="kan-qt-modal-foot">
            <button type="button" class="kan-qt-btn-outline-sm" onclick="closeQtModal('qtPreviewModal')">Close</button>
            <button type="button" class="kan-qt-btn-primary-sm" onclick="closeQtModal('qtPreviewModal'); submitQuotation(0, 1);">Confirm &amp; Send</button>
        </div>
    </div>
</div>

<!-- Bulk Add Modal -->
<div class="kan-qt-modal-backdrop" id="qtBulkModal" style="display: none;">
    <div class="kan-qt-modal" style="max-width: 480px;">
        <div class="kan-qt-modal-head">
            <h3>Bulk Add Quotation Items</h3>
            <button type="button" class="kan-qt-modal-close" onclick="closeQtModal('qtBulkModal')">&times;</button>
        </div>
        <div class="kan-qt-modal-body">
            <p style="font-size: 12px; color: #64748B; margin: 0 0 8px;">Paste lines as <code>SKU or Product Name, Qty, Discount %, Tax %</code>:</p>
            <textarea id="qtBulkInput" class="kan-qt-textarea" rows="4" placeholder="FAB-001, 50, 5, 5&#10;SAR-002, 20, 10, 5"></textarea>
        </div>
        <div class="kan-qt-modal-foot">
            <button type="button" class="kan-qt-btn-outline-sm" onclick="closeQtModal('qtBulkModal')">Cancel</button>
            <button type="button" class="kan-qt-btn-primary-sm" onclick="processQtBulkItems()">Add Items</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    var productsCatalog = @json($products->values());
    var starterItems = @json($starterItems);
    var isEditMode = @json($isEdit);
    var editQuoteId = @json($isEdit ? $quotation->id : null);
    var swatchColors = ['#7C2D12', '#BE185D', '#1E293B', '#1D4ED8', '#047857'];

    function formatInrDecimal(num) {
        var val = Number(num || 0);
        var neg = val < 0;
        val = Math.abs(val);
        var parts = val.toFixed(2).split('.');
        var intStr = parts[0];
        var decStr = parts[1];
        if (intStr.length > 3) {
            var last3 = intStr.slice(-3);
            var rest = intStr.slice(0, -3).replace(/\B(?=(\d{2})+(?!\d))/g, ',');
            intStr = rest + ',' + last3;
        }
        return (neg ? '-' : '') + intStr + '.' + decStr;
    }

    function getProductById(pid) {
        return productsCatalog.find(function(p) { return Number(p.id) === Number(pid); }) || productsCatalog[0] || null;
    }

    function buildUnitOptionsHtml(selectedUnit) {
        var units = ['Meter', 'Pcs', 'Box', 'Kg', 'Set'];
        if (selectedUnit && units.indexOf(selectedUnit) === -1) units.unshift(selectedUnit);
        return units.map(function(u) {
            return '<option value="' + u + '"' + (u === selectedUnit ? ' selected' : '') + '>' + u + '</option>';
        }).join('');
    }

    function buildTaxOptionsHtml(selectedTax) {
        var taxes = [0, 5, 12, 18, 28];
        var tNum = Number(selectedTax || 0);
        return taxes.map(function(t) {
            return '<option value="' + t + '"' + (Math.abs(t - tNum) < 0.01 ? ' selected' : '') + '>' + t.toFixed(2) + '</option>';
        }).join('');
    }

    function syncCustomSelectUI(sel) {
        if (!sel || !sel.parentNode) return;
        var wrap = sel.parentNode.querySelector('.kan-select-wrap');
        if (!wrap) return;
        var opt = sel.options[sel.selectedIndex];
        var txt = wrap.querySelector('.kan-select-btn-text');
        if (txt && opt) txt.textContent = opt.text;
        wrap.querySelectorAll('.kan-select-option').forEach(function(o) {
            o.classList.toggle('selected', o.getAttribute('data-val') == sel.value);
        });
    }

    function closeAllCustomSelectMenus() {
        document.querySelectorAll('.kan-select-menu.open').forEach(function(m) {
            if (typeof m._kanClose === 'function') m._kanClose();
            else m.classList.remove('open', 'dropup', 'kan-select-menu-portal');
        });
        document.querySelectorAll('#createQuotationPage .kan-select-btn.is-open').forEach(function(b) {
            b.classList.remove('is-open');
        });
        document.querySelectorAll('#createQuotationPage .kan-select-wrap.is-elevated').forEach(function(w) {
            w.classList.remove('is-elevated');
            w.style.removeProperty('z-index');
        });
    }

    window.addQtItemRow = function(itemData, showToast) {
        var tbody = document.getElementById('qtItemsBody');
        if (!tbody) return;
        var rowIndex = tbody.querySelectorAll('tr').length;
        var prod = itemData ? getProductById(itemData.product_id) : null;
        var pid = itemData ? itemData.product_id : (productsCatalog[0] ? productsCatalog[0].id : 1);
        var prodName = (itemData && itemData.product_name) ? itemData.product_name : (prod ? (prod.product_name || '') : '');
        var desc = itemData ? (itemData.description || '') : '';
        var hsn = itemData ? (itemData.hsn_sac || '') : '';
        var qty = itemData ? itemData.quantity : 1;
        var unit = itemData ? itemData.unit : 'Pcs';
        var price = itemData ? itemData.price : 0;
        var disc = itemData ? itemData.discount : 0;
        var tax = itemData ? itemData.tax : 5;
        var swatch = swatchColors[rowIndex % swatchColors.length];
        var initials = (prodName && prodName.trim() ? prodName.trim().substring(0, 2).toUpperCase() : 'PR');

        var tr = document.createElement('tr');
        tr.className = 'qt-item-row';
        tr.innerHTML =
            '<td class="qt-col-idx">' + (rowIndex + 1) + '</td>' +
            '<td>' +
                '<div class="kan-qt-prod-cell">' +
                    '<input type="hidden" class="qt-prod-id-input" value="' + pid + '">' +
                    '<span class="kan-qt-prod-thumb" style="background:' + swatch + ';">' + initials + '</span>' +
                    '<input type="text" class="kan-qt-cell-input qt-prod-name-input" value="' + String(prodName || '').replace(/"/g, '&quot;') + '" placeholder="Product name">' +
                '</div>' +
            '</td>' +
            '<td><input type="text" class="kan-qt-cell-input qt-desc-input" value="' + String(desc || '').replace(/"/g, '&quot;') + '" placeholder="Description"></td>' +
            '<td><input type="text" class="kan-qt-cell-input qt-hsn-input" value="' + String(hsn || '').replace(/"/g, '&quot;') + '" placeholder="HSN"></td>' +
            '<td>' +
                '<div class="kan-qt-qty-wrap">' +
                    '<input type="number" step="1" min="1" class="kan-qt-qty-num qt-qty-input" value="' + qty + '">' +
                    '<div class="kan-qt-qty-unit-wrap">' +
                        '<select class="kan-qt-qty-unit qt-unit-select kan-custom-select-source">' + buildUnitOptionsHtml(unit) + '</select>' +
                    '</div>' +
                '</div>' +
            '</td>' +
            '<td><input type="number" step="0.01" min="0" class="kan-qt-cell-input qt-num-input qt-price-input" value="' + Number(price).toFixed(2) + '"></td>' +
            '<td><input type="number" step="0.01" min="0" max="100" class="kan-qt-cell-input qt-num-input qt-disc-input" value="' + Number(disc).toFixed(2) + '"></td>' +
            '<td><select class="kan-qt-cell-select qt-tax-select kan-custom-select-source">' + buildTaxOptionsHtml(tax) + '</select></td>' +
            '<td class="qt-amt-cell">0.00</td>' +
            '<td style="text-align: center;"><button type="button" class="kan-qt-del-btn" onclick="removeQtItemRow(this)" title="Remove item"><i class="bi bi-trash3"></i></button></td>';

        tbody.appendChild(tr);
        if (typeof window.initKanCustomSelects === 'function') window.initKanCustomSelects(tr);
        bindQtRowEvents(tr);
        updateLivePreview();
        if (showToast && typeof window.showCompactToast === 'function') {
            window.showCompactToast('Product Added', 'New product row added to quotation.', 'success');
        }
    };

    function bindQtRowEvents(tr) {
        var prodNameInput = tr.querySelector('.qt-prod-name-input');
        if (prodNameInput) {
            prodNameInput.addEventListener('input', function() {
                var val = prodNameInput.value.trim();
                var thumb = tr.querySelector('.kan-qt-prod-thumb');
                if (thumb) {
                    thumb.textContent = (val || 'PR').substring(0, 2).toUpperCase();
                }
                var match = productsCatalog.find(function(p) {
                    return p.product_name && p.product_name.toLowerCase() === val.toLowerCase();
                });
                var pidInput = tr.querySelector('.qt-prod-id-input');
                if (match && pidInput) {
                    pidInput.value = match.id;
                }
            });
        }
        tr.querySelectorAll('input, select').forEach(function(el) {
            el.addEventListener('input', updateLivePreview);
            el.addEventListener('change', updateLivePreview);
        });
    }

    window.removeQtItemRow = function(btn) {
        var tbody = document.getElementById('qtItemsBody');
        var rows = tbody ? tbody.querySelectorAll('tr') : [];
        if (rows.length <= 1) {
            if (typeof window.showCompactToast === 'function') {
                window.showCompactToast('Cannot Remove', 'At least one quotation item is required.', 'warning');
            }
            return;
        }
        btn.closest('tr').remove();
        document.querySelectorAll('#qtItemsBody tr').forEach(function(tr, idx) {
            var c = tr.querySelector('.qt-col-idx');
            if (c) c.textContent = idx + 1;
        });
        updateLivePreview();
        if (typeof window.showCompactToast === 'function') {
            window.showCompactToast('Item Removed', 'Product row removed from quotation.', 'info');
        }
    };

    window.updateLivePreview = function() {
        var subTotal = 0;
        var totalDiscount = 0;
        var totalTax = 0;
        var taxRates = new Set();
        var pvRowsHtml = '';

        document.querySelectorAll('#qtItemsBody tr').forEach(function(tr, idx) {
            var pName = tr.querySelector('.qt-prod-name-input')?.value || 'Product';
            var qty = Math.max(0, parseFloat(tr.querySelector('.qt-qty-input')?.value || 0));
            var unit = tr.querySelector('.qt-unit-select')?.value || 'Pcs';
            var price = Math.max(0, parseFloat(tr.querySelector('.qt-price-input')?.value || 0));
            var discPct = Math.max(0, Math.min(100, parseFloat(tr.querySelector('.qt-disc-input')?.value || 0)));
            var taxPct = Math.max(0, Math.min(100, parseFloat(tr.querySelector('.qt-tax-select')?.value || 0)));

            var lineBase = qty * price;
            var lineDisc = lineBase * (discPct / 100);
            var taxable = lineBase - lineDisc;
            var lineTax = taxable * (taxPct / 100);
            var lineNet = lineBase - lineDisc;

            subTotal += lineBase;
            totalDiscount += lineDisc;
            totalTax += lineTax;
            if (taxPct > 0) taxRates.add(taxPct);

            var amtCell = tr.querySelector('.qt-amt-cell');
            if (amtCell) amtCell.textContent = formatInrDecimal(lineNet);

            var shortUnit = unit === 'Meter' ? 'Mtr' : unit;
            pvRowsHtml += '<tr><td>' + (idx + 1) + '</td><td>' + pName + '</td><td>' + qty + ' ' + shortUnit + '</td><td style="text-align:right;">' + formatInrDecimal(price) + '</td><td style="text-align:right;font-weight:600;">' + formatInrDecimal(lineNet) + '</td></tr>';
        });

        var grandTotal = (subTotal - totalDiscount) + totalTax;
        var pvBody = document.getElementById('pvItemsBody');
        if (pvBody) pvBody.innerHTML = pvRowsHtml;

        document.getElementById('pvSubTotal').textContent = '₹ ' + formatInrDecimal(subTotal);
        document.getElementById('pvDiscount').textContent = '-₹ ' + formatInrDecimal(totalDiscount);
        var taxLbl = taxRates.size === 1 ? ('Tax (' + Array.from(taxRates)[0] + '%)') : 'Tax';
        document.getElementById('pvTaxLbl').textContent = taxLbl;
        document.getElementById('pvTax').textContent = '₹ ' + formatInrDecimal(totalTax);
        document.getElementById('pvGrandTotal').textContent = '₹ ' + formatInrDecimal(grandTotal);

        var custSel = document.getElementById('qtCustomerId');
        if (custSel && custSel.options[custSel.selectedIndex]) {
            var opt = custSel.options[custSel.selectedIndex];
            document.getElementById('pvCustName').textContent = opt.text;
            document.getElementById('pvCustAddr').textContent = opt.getAttribute('data-address') || '';
        }
        document.getElementById('pvQuoteDate').textContent = document.getElementById('qtDateDisplay')?.textContent || '';
        document.getElementById('pvValidTill').textContent = document.getElementById('qtValidTillDisplay')?.textContent || '';
        document.getElementById('pvRemarks').textContent = document.getElementById('qtRemarks')?.value || 'Thank you for your business!';
    };

    window.openQtDatePicker = function(id) {
        var inp = document.getElementById(id);
        if (inp && typeof inp.showPicker === 'function') {
            try { inp.showPicker(); } catch (e) {}
        }
    };

    window.syncQtDateDisplay = function(inp, displayId) {
        var span = document.getElementById(displayId);
        if (!span || !inp || !inp.value) return;
        var parts = inp.value.split('-');
        if (parts.length === 3) {
            var dt = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
            var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            span.textContent = months[dt.getMonth()] + ' ' + String(dt.getDate()).padStart(2, '0') + ', ' + dt.getFullYear();
        }
    };

    window.toggleQtNotesBox = function() {
        var b = document.getElementById('qtExtraNotesBox');
        if (b) b.style.display = b.style.display === 'none' ? 'block' : 'none';
    };

    window.execQtFmt = function(cmd) {
        document.getElementById('qtTermsEditor')?.focus();
        document.execCommand(cmd, false, null);
    };

    window.toggleQtSendMenu = function(e) {
        if (e) e.stopPropagation();
        var m = document.getElementById('qtSendMenu');
        if (m) m.style.display = m.style.display === 'none' ? 'flex' : 'none';
    };

    window.closeQtModal = function(id) {
        var m = document.getElementById(id);
        if (m) m.style.display = 'none';
    };

    window.openQtPreviewModal = function() {
        closeAllCustomSelectMenus();
        updateLivePreview();
        var sheet = document.getElementById('qtDocSheet');
        var body = document.getElementById('qtModalPreviewBody');
        if (sheet && body) body.innerHTML = sheet.outerHTML;
        document.getElementById('qtPreviewModal').style.display = 'flex';
    };

    window.switchQtRightTab = function(tab) {
        document.getElementById('qtTabPreview')?.classList.toggle('active', tab === 'preview');
        document.getElementById('qtTabPdf')?.classList.toggle('active', tab === 'pdf');
    };

    window.printQuotationPdf = function() {
        updateLivePreview();
        var sheet = document.getElementById('qtDocSheet');
        if (!sheet) return;
        var w = window.open('', '_blank', 'width=820,height=900');
        if (!w) {
            if (typeof window.showCompactToast === 'function') window.showCompactToast('Popup Blocked', 'Please allow popups to print PDF.', 'warning');
            return;
        }
        var pdfCss = '@page{margin:16mm;}body{font-family:Inter,Arial,sans-serif;padding:24px;color:#0F172A;font-size:12px;}' +
            '.kan-qt-doc-top{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px;}' +
            '.kan-qt-doc-title-box{text-align:right;}.kan-qt-doc-heading{font-weight:800;font-size:16px;color:#0F172A;}.kan-qt-doc-no{font-size:11px;color:#64748B;}' +
            '.kan-qt-doc-parties{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:12px;}' +
            '.kan-qt-doc-lbl{font-size:10px;color:#64748B;}.kan-qt-doc-strong{font-weight:700;font-size:12px;color:#0F172A;}.kan-qt-doc-muted{font-size:11px;color:#475569;line-height:1.4;}' +
            '.kan-qt-doc-dates{display:flex;justify-content:space-between;font-size:11px;color:#475569;margin-bottom:12px;padding-bottom:8px;border-bottom:1px solid #E2E8F0;}' +
            '.kan-qt-doc-table{width:100%;border-collapse:collapse;margin-bottom:14px;}' +
            '.kan-qt-doc-table th{font-size:11px;font-weight:600;color:#475569;background:#F8FAFC;padding:7px 6px;border-bottom:1px solid #E2E8F0;text-align:left;white-space:nowrap;}' +
            '.kan-qt-doc-table td{font-size:11px;padding:7px 6px;border-bottom:1px solid #F1F5F9;}' +
            '.kan-qt-doc-totals{width:260px;margin-left:auto;display:flex;flex-direction:column;gap:5px;margin-bottom:16px;}' +
            '.kan-qt-doc-tot-row{display:flex;justify-content:space-between;font-size:11.5px;color:#475569;}' +
            '.kan-qt-doc-tot-final{display:flex;justify-content:space-between;font-size:13px;font-weight:700;color:#2563EB;background:#EFF6FF;padding:8px 10px;border-radius:6px;margin-top:4px;}' +
            '.kan-qt-doc-footer{border-top:1px solid #E2E8F0;padding-top:12px;margin-top:16px;}' +
            '.kan-qt-doc-thanks{font-weight:700;font-size:11.5px;color:#0F172A;}.kan-qt-doc-for{font-size:11px;color:#64748B;margin-bottom:24px;}' +
            '.kan-qt-doc-sign{font-size:11px;color:#475569;font-style:italic;border-top:1px dashed #CBD5E1;display:inline-block;padding-top:4px;}';
        w.document.write('<html><head><title>Quotation ' + (document.getElementById('qtNumberInput')?.value || '') + '</title><style>' + pdfCss + '</style></head><body>' + sheet.innerHTML + '</body></html>');
        w.document.close();
        setTimeout(function() { w.print(); }, 250);
    };

    window.openQtBulkModal = function() {
        closeAllCustomSelectMenus();
        document.getElementById('qtBulkModal').style.display = 'flex';
    };

    window.processQtBulkItems = function() {
        var raw = (document.getElementById('qtBulkInput')?.value || '').trim();
        if (!raw) return;
        var added = 0;
        raw.split(/\r?\n/).forEach(function(line) {
            var parts = line.split(',').map(function(s) { return s.trim(); });
            if (!parts[0]) return;
            var match = productsCatalog.find(function(p) {
                return (p.product_sku && p.product_sku.toLowerCase() === parts[0].toLowerCase()) ||
                       (p.product_name && p.product_name.toLowerCase().includes(parts[0].toLowerCase()));
            }) || productsCatalog[0];
            if (match) {
                addQtItemRow({
                    product_id: match.id,
                    description: match.description || match.product_name,
                    hsn_sac: match.product_sku || '520812',
                    quantity: parseFloat(parts[1] || 1) || 1,
                    unit: match.unit_name || 'Pcs',
                    price: Number(match.price || 0),
                    discount: parseFloat(parts[2] || 0) || 0,
                    tax: parseFloat(parts[3] || 5) || 5
                });
                added++;
            }
        });
        closeQtModal('qtBulkModal');
        if (added > 0 && typeof window.showCompactToast === 'function') {
            window.showCompactToast('Bulk Items Added', added + ' item(s) added to quotation.', 'success');
        }
    };

    window.submitQuotation = function(isDraft, statusVal) {
        var sendMenu = document.getElementById('qtSendMenu');
        if (sendMenu) sendMenu.style.display = 'none';

        var items = [];
        document.querySelectorAll('#qtItemsBody tr').forEach(function(tr) {
            items.push({
                product_id: tr.querySelector('.qt-prod-id-input')?.value || 1,
                product_name: tr.querySelector('.qt-prod-name-input')?.value || '',
                description: tr.querySelector('.qt-desc-input')?.value || '',
                hsn_sac: tr.querySelector('.qt-hsn-input')?.value || '',
                quantity: tr.querySelector('.qt-qty-input')?.value || 1,
                unit: tr.querySelector('.qt-unit-select')?.value || 'Pcs',
                price: tr.querySelector('.qt-price-input')?.value || 0,
                discount: tr.querySelector('.qt-disc-input')?.value || 0,
                tax: tr.querySelector('.qt-tax-select')?.value || 0
            });
        });

        var qTypeEl = document.querySelector('input[name="qt_type_radio"]:checked');
        var payload = {
            quotation_no: document.getElementById('qtNumberInput')?.value || '',
            customer_id: document.getElementById('qtCustomerId')?.value,
            date: document.getElementById('qtDateInput')?.value,
            valid_till: document.getElementById('qtValidTillInput')?.value,
            sales_person_id: document.getElementById('qtSalesPersonId')?.value,
            payment_terms: document.getElementById('qtPaymentTerms')?.value,
            shipping_method: document.getElementById('qtShippingMethod')?.value,
            quotation_type: qTypeEl ? qTypeEl.value : 'Standard',
            remarks: document.getElementById('qtRemarks')?.value || '',
            terms_html: document.getElementById('qtTermsEditor')?.innerHTML || '',
            extra_notes: document.getElementById('qtExtraNotesInput')?.value || '',
            is_draft: isDraft ? 1 : 0,
            status: statusVal || 1,
            items: items
        };

        var btn = isDraft ? document.getElementById('qtSaveDraftBtn') : document.getElementById('qtSubmitBtn');
        if (btn) btn.disabled = true;

        var url = isEditMode ? ('{{ url("sale/quotations") }}/' + editQuoteId + '/update') : '{{ url("sale/quotations/store") }}';
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (btn) btn.disabled = false;
            if (res.success) {
                var toastTitle = isDraft ? 'Draft Saved' : (isEditMode ? 'Quotation Updated' : 'Quotation Sent');
                var toastMsg = res.message || 'Quotation saved successfully.';
                try { sessionStorage.setItem('kan_qt_pending_toast', JSON.stringify({ title: toastTitle, message: toastMsg, type: 'success' })); } catch(e) {}
                if (window.KanInstantRouter) {
                    window.KanInstantRouter.clearCache();
                    window.KanInstantRouter.navigate(res.redirect || '{{ url("sale/quotations") }}');
                } else {
                    window.location.href = res.redirect || '{{ url("sale/quotations") }}';
                }
            } else {
                if (typeof window.showCompactToast === 'function') {
                    window.showCompactToast('Save Failed', res.message || 'Could not save quotation.', 'error');
                }
            }
        })
        .catch(function() {
            if (btn) btn.disabled = false;
            if (typeof window.showCompactToast === 'function') window.showCompactToast('Error', 'Failed to save quotation.', 'error');
        });
    };

    function initCreateQuotation() {
        var pageEl = document.getElementById('createQuotationPage');
        if (pageEl && typeof window.initKanCustomSelects === 'function') window.initKanCustomSelects(pageEl);

        var tbody = document.getElementById('qtItemsBody');
        if (tbody) {
            tbody.innerHTML = '';
            if (starterItems.length > 0) starterItems.forEach(function(it) { addQtItemRow(it, false); });
            else addQtItemRow(null, false);
        }

        var custSel = document.getElementById('qtCustomerId');
        if (custSel) {
            custSel.addEventListener('change', function() {
                var opt = custSel.options[custSel.selectedIndex];
                if (opt) {
                    document.getElementById('qtCustomerAddress').textContent = opt.getAttribute('data-address') || '';
                    document.getElementById('qtCustomerGstin').textContent = opt.getAttribute('data-gstin') || '';
                }
                updateLivePreview();
            });
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.kan-qt-split-btn')) {
                var m = document.getElementById('qtSendMenu');
                if (m) m.style.display = 'none';
            }
        });
    }

    if (document.readyState !== 'loading') initCreateQuotation();
    else document.addEventListener('DOMContentLoaded', initCreateQuotation);
})();
</script>

@endpush