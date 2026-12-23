@extends('backEnd.master')

@section('mainContent')
@php
    $isEdit = isset($po) && $po;
    $poNumber = $isEdit ? $po->invoice_no : $nextPoNo;
    $poDate = $isEdit ? \Carbon\Carbon::parse($po->date)->format('Y-m-d') : date('Y-m-d');
    $deliveryDate = $isEdit ? ($poMeta['delivery_date'] ?? date('Y-m-d', strtotime('+7 days'))) : date('Y-m-d', strtotime('+7 days'));
    $selectedSupplierId = $isEdit ? (int) $po->supplier_id : (int) ($suppliers->first()->id ?? 0);
    $selectedTerms = $isEdit ? ($poMeta['payment_terms'] ?? 'Net 30 Days') : 'Net 30 Days';
    $selectedCurrency = $isEdit ? ($poMeta['currency'] ?? 'INR (₹)') : 'INR (₹)';
    $contactPerson = $isEdit ? ($poMeta['contact_person'] ?? '') : '';
    $vendorGstin = $isEdit ? ($poMeta['vendor_gstin'] ?? '') : '';
    $shippingAddress = $isEdit ? ($po->shipping_address ?? '') : '';
    $deliveryInstructions = $isEdit ? ($poMeta['delivery_instructions'] ?? '') : '';
    $remarks = $isEdit ? ($po->notes ?? '') : '';
    $termsConditions = $isEdit ? ($poMeta['terms_conditions'] ?? '') : '';

    $suppliersJson = $suppliers->mapWithKeys(function ($s) {
        return [$s->id => [
            'id' => $s->id,
            'name' => $s->name,
            'contact' => $s->business_name ?: $s->name,
            'gstin' => $s->tax_number ?: '-',
            'address' => trim(($s->address ?: '') . ($s->city ? ', ' . $s->city : '')),
        ]];
    });

    $productsJson = $products->mapWithKeys(function ($p) {
        return [$p->id => [
            'id' => $p->id,
            'name' => $p->product_name,
            'sku' => $p->sku ?: '',
            'price' => (float) ($p->purchase_price ?: $p->selling_price ?: 0),
            'tax' => (float) ($p->tax ?: 5),
            'unit' => $p->unit_name ?: 'Pcs',
        ]];
    });
@endphp

<style>
.kan-po-page { padding: 10px 18px 14px 18px; }
.kan-po-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; flex-wrap: wrap; }
.kan-po-header-left { display: flex; align-items: center; gap: 10px; }
.kan-po-back-btn { width: 32px; height: 32px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #334155 !important; display: inline-flex; align-items: center; justify-content: center; text-decoration: none !important; font-size: 14px; }
.kan-po-back-btn:hover { background: #F8FAFC; border-color: #CBD5E1; }
.kan-po-title { font-size: 18px !important; font-weight: 700 !important; color: #0F172A !important; margin: 0 !important; line-height: 1.2 !important; }
.kan-po-subtitle { font-size: 11.5px; color: #64748B; margin: 2px 0 0 0; }
.kan-po-header-actions { display: flex; align-items: center; gap: 8px; }
.kan-po-btn-outline { height: 34px; padding: 0 13px; border-radius: 8px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #1E293B; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; }
.kan-po-btn-outline:hover { background: #F8FAFC; }
.kan-po-btn-primary { height: 34px; padding: 0 15px; border-radius: 8px; border: none; background: #2563EB; color: #FFFFFF; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; box-shadow: 0 1px 3px rgba(37, 99, 235, 0.25); }
.kan-po-btn-primary:hover { background: #1D4ED8; }

/* 2-Column Workspace: Preview/PDF ALWAYS side-by-side on desktop */
.kan-po-workspace { display: grid; grid-template-columns: minmax(0, 1fr) 325px; gap: 10px; align-items: start; }
@media (max-width: 960px) { .kan-po-workspace { grid-template-columns: 1fr; } }
.kan-po-left-col { display: flex; flex-direction: column; gap: 10px; min-width: 0; }
.kan-po-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 11px 13px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03); box-sizing: border-box; }
.kan-po-card-title { font-size: 13.5px !important; font-weight: 700 !important; color: #0F172A !important; margin: 0 0 8px 0 !important; line-height: 1.25 !important; display: flex; align-items: center; gap: 6px; }

.kan-po-top-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr); gap: 10px; align-items: stretch; }
@media (max-width: 760px) { .kan-po-top-grid { grid-template-columns: 1fr; } }
.kan-po-stack { display: flex; flex-direction: column; gap: 8px; }
.kan-po-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px 10px; }
.kan-po-grid-3 { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr) minmax(0, 1fr); gap: 8px 10px; }
.kan-po-field { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.kan-po-label { font-size: 11px; font-weight: 600; color: #475569; margin: 0; }
.kan-po-label .req { color: #EF4444; }
.kan-po-select-wrap { position: relative; flex: 1; min-width: 0; }
.kan-po-field-icon { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 13px; color: #475569; pointer-events: none; z-index: 3; }
.kan-po-control { width: 100%; height: 34px !important; border: 1px solid #CBD5E1 !important; border-radius: 7px !important; background: #FFFFFF !important; padding: 0 10px !important; font-size: 11.5px !important; font-weight: 500; color: #0F172A !important; outline: none; box-sizing: border-box; }
.kan-po-static-text { font-size: 11px; color: #475569; line-height: 1.4; padding-top: 2px; }

.kan-po-page .kan-date-picker-wrap,
.kan-po-page .kan-date-picker-wrap > div,
.kan-po-page .kan-date-picker-wrap input[type="date"] { height: 34px !important; min-height: 34px !important; max-height: 34px !important; line-height: 32px !important; box-sizing: border-box !important; }
.kan-po-page .kan-date-picker-wrap > div { border-radius: 7px !important; padding: 0 9px !important; gap: 6px !important; }
.kan-po-page .kan-select-wrap { width: 100%; }
.kan-po-page .kan-select-btn { height: 34px !important; min-height: 34px !important; max-height: 34px !important; box-sizing: border-box !important; display: flex !important; align-items: center !important; border-radius: 7px !important; border: 1px solid #CBD5E1 !important; background: #FFFFFF !important; font-size: 11.5px !important; font-weight: 500 !important; color: #0F172A !important; padding: 0 10px !important; }
.kan-po-page .has-left-icon .kan-select-btn { padding-left: 30px !important; }
.kan-po-page .has-right-link .kan-select-btn-text { padding-right: 24px !important; }
.kan-po-ext-btn-inside { position: absolute; right: 24px; top: 50%; transform: translateY(-50%); z-index: 4; width: 20px; height: 22px; display: inline-flex; align-items: center; justify-content: center; color: #2563EB !important; font-size: 11px; text-decoration: none !important; border-radius: 4px; }
.kan-po-ext-btn-inside:hover { background: #EFF6FF; }

/* Purchase Items Table */
.kan-po-items-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; gap: 10px; }
.kan-po-btn-primary-sm { height: 30px; padding: 0 11px; border-radius: 7px; border: none; background: #2563EB; color: #FFFFFF; font-size: 11.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; }
.kan-po-table-wrap { width: 100%; overflow-x: auto !important; overflow-y: visible; }
.kan-po-items-table { width: 100%; border-collapse: collapse; table-layout: auto; }
.kan-po-items-table th { font-size: 10px !important; font-weight: 700 !important; color: #475569 !important; background: #F8FAFC !important; padding: 7px 4px !important; height: 28px !important; border-top: 1px solid #E2E8F0 !important; border-bottom: 1.5px solid #E2E8F0 !important; white-space: nowrap; }
.kan-po-items-table td { padding: 6px 4px !important; height: 36px !important; border-bottom: 1px solid #F1F5F9 !important; vertical-align: middle !important; font-size: 10.5px !important; white-space: nowrap; }
.kan-po-prod-cell { display: flex; align-items: center; gap: 5px; min-width: 0; }
.kan-po-prod-thumb { width: 20px; height: 20px; border-radius: 5px; color: #FFFFFF; font-size: 8.5px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
.kan-po-cell-input { width: 100%; height: 26px !important; border: 1px solid #CBD5E1 !important; border-radius: 5px !important; background: #FFFFFF !important; padding: 0 5px !important; font-size: 10.5px !important; color: #0F172A !important; box-sizing: border-box; outline: none; }
.kan-po-items-table .kan-select-btn { height: 26px !important; min-height: 26px !important; max-height: 26px !important; border-radius: 5px !important; border: 1px solid #CBD5E1 !important; font-size: 10.5px !important; padding: 0 6px !important; }
.kan-po-qty-wrap { display: flex; align-items: center; border: 1px solid #CBD5E1; border-radius: 5px; overflow: visible !important; height: 26px; background: #FFFFFF; position: relative; box-sizing: border-box; }
.kan-po-qty-num { width: 36px; border: none !important; border-radius: 5px 0 0 5px !important; outline: none; padding: 0 2px !important; font-size: 10.5px !important; text-align: center; height: 24px !important; color: #0F172A; background: transparent !important; }
.kan-po-qty-unit-wrap { flex: 1; min-width: 48px; position: relative; }
.kan-po-qty-unit-wrap .kan-select-btn { height: 24px !important; min-height: 24px !important; max-height: 24px !important; border: none !important; border-left: 1px solid #E2E8F0 !important; border-radius: 0 4px 4px 0 !important; background: #F8FAFC !important; font-size: 10px !important; padding: 0 4px !important; }
.kan-po-qty-wrap .kan-select-menu { min-width: 78px !important; right: 0 !important; }
.kan-po-del-btn { width: 26px; height: 26px; border-radius: 6px; border: none; background: transparent; color: #EF4444; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
.kan-po-del-btn:hover { background: #FEF2F2; }

/* Bottom Grid */
.kan-po-bottom-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.9fr); gap: 10px; align-items: stretch; }
@media (max-width: 760px) { .kan-po-bottom-grid { grid-template-columns: 1fr; } }
.kan-po-textarea { width: 100%; min-height: 52px; border: 1px solid #CBD5E1; border-radius: 7px; padding: 6px 9px; font-size: 11.5px; color: #0F172A; resize: vertical; outline: none; box-sizing: border-box; font-family: inherit; }
.kan-po-sum-rows { display: flex; flex-direction: column; gap: 6px; margin-bottom: 10px; }
.kan-po-sum-row { display: flex; align-items: center; justify-content: space-between; font-size: 12px; color: #475569; }
.kan-po-sum-row strong { color: #0F172A; }
.kan-po-sum-total { display: flex; align-items: center; justify-content: space-between; background: #EFF6FF; border-radius: 8px; padding: 10px 12px; color: #1D4ED8; font-size: 14px; font-weight: 700; }

/* Right Preview / PDF Card */
.kan-po-preview-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 10px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03); position: sticky; top: 12px; }
.kan-po-preview-tabs { display: flex; border-bottom: 1px solid #E2E8F0; margin-bottom: 8px; }
.kan-po-preview-tabs button { flex: 1; border: none; border-bottom: 2px solid transparent; background: transparent; padding: 8px 4px; font-size: 12px; font-weight: 600; color: #64748B; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 5px; }
.kan-po-preview-tabs button.active { color: #2563EB; border-bottom-color: #2563EB; }
.kan-po-paper { border: 1px solid #E2E8F0; border-radius: 6px; padding: 14px 12px; background: #FFFFFF; font-size: 9.5px; color: #1E293B; line-height: 1.4; }
.kan-po-doc-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; border-bottom: 2px solid #2563EB; padding-bottom: 10px; margin-bottom: 10px; }
.kan-po-doc-brand { display: flex; align-items: center; gap: 6px; }
.kan-po-doc-logo { width: 24px; height: 24px; border-radius: 5px; background: linear-gradient(135deg, #2563EB, #1D4ED8); color: #FFFFFF; font-weight: 800; font-size: 10px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
.kan-po-doc-company { text-align: right; font-size: 8.5px; color: #475569; line-height: 1.35; }
.kan-po-doc-company strong { display: block; font-size: 10px; color: #0F172A; }
.kan-po-doc-title { text-align: center; font-size: 11px; font-weight: 800; letter-spacing: 0.08em; color: #1D4ED8; margin: 0 0 10px 0; text-transform: uppercase; }
.kan-po-doc-parties { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr); gap: 8px; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 1px solid #F1F5F9; }
.kan-po-doc-meta { display: grid; grid-template-columns: auto auto; column-gap: 6px; row-gap: 2px; font-size: 8.5px; justify-content: end; text-align: right; }
.kan-po-doc-meta span { color: #64748B; }
.kan-po-doc-meta strong { color: #0F172A; font-weight: 600; }
.kan-po-doc-table { width: 100%; border-collapse: collapse; margin: 0 0 10px 0; font-size: 8.8px; font-variant-numeric: tabular-nums; }
.kan-po-doc-table th { background: #EFF6FF; color: #1E3A8A; font-weight: 700; padding: 5px 4px; border: 1px solid #DBEAFE; text-align: left; }
.kan-po-doc-table td { padding: 5px 4px; border: 1px solid #E2E8F0; vertical-align: top; color: #1E293B; }
.kan-po-doc-totals { margin-left: auto; width: 100%; display: flex; flex-direction: column; gap: 3px; font-size: 9.2px; font-variant-numeric: tabular-nums; }
.kan-po-doc-totals > div { display: flex; justify-content: space-between; align-items: center; padding: 2px 2px; }
.kan-po-doc-totals .doc-grand { background: #EFF6FF; border: 1px solid #DBEAFE; border-radius: 5px; padding: 6px 8px; color: #1D4ED8; font-weight: 800; font-size: 10.5px; margin-top: 3px; }
.kan-po-doc-footer { margin-top: 14px; padding-top: 8px; border-top: 1px dashed #CBD5E1; display: flex; justify-content: space-between; align-items: flex-end; gap: 8px; font-size: 8.5px; color: #475569; }
.kan-po-doc-sign { border-top: 1px solid #94A3B8; padding-top: 4px; min-width: 92px; text-align: center; font-weight: 600; color: #334155; }
.kan-po-doc-stamp { width: 54px; height: 54px; border: 1.5px double #93C5FD; border-radius: 50%; color: #3B82F6; display: flex; align-items: center; justify-content: center; text-align: center; font-size: 7.5px; font-weight: 800; line-height: 1.15; transform: rotate(-12deg); flex-shrink: 0; }
@media print {
    @page { size: A4; margin: 12mm; }
    * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    body * { visibility: hidden !important; }
    #kanPoPaper, #kanPoPaper * { visibility: visible !important; }
    #kanPoPaper { position: fixed; left: 0; top: 0; width: 100%; border: none; border-radius: 0; padding: 0; font-size: 11px; }
    #kanPoPaper .kan-po-doc-logo { width: 34px; height: 34px; font-size: 13px; }
    #kanPoPaper .kan-po-doc-company { font-size: 10px; }
    #kanPoPaper .kan-po-doc-company strong { font-size: 12.5px; }
    #kanPoPaper .kan-po-doc-title { font-size: 15px; margin: 12px 0; }
    #kanPoPaper .kan-po-doc-meta { font-size: 10.5px; }
    #kanPoPaper .kan-po-doc-table { font-size: 10.5px; }
    #kanPoPaper .kan-po-doc-table th, #kanPoPaper .kan-po-doc-table td { padding: 7px 6px; }
    #kanPoPaper .kan-po-doc-totals { font-size: 11px; max-width: 280px; }
    #kanPoPaper .kan-po-doc-totals .doc-grand { font-size: 13px; padding: 8px 10px; }
    #kanPoPaper .kan-po-doc-footer { font-size: 10px; margin-top: 28px; }
    #kanPoPaper .kan-po-doc-stamp { width: 72px; height: 72px; font-size: 9px; }
}
</style>

<div class="kan-po-page">
    <!-- Header -->
    <div class="kan-po-header">
        <div class="kan-po-header-left">
            <a href="{{ route('purchase_order.index') }}" class="kan-po-back-btn" title="Back to Purchase Orders">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-po-title">{{ $isEdit ? 'Edit Purchase Order' : 'Create Purchase Order' }}</h1>
                <p class="kan-po-subtitle">Place and manage a purchase order for your vendor</p>
            </div>
        </div>
        <div class="kan-po-header-actions">
            <button type="button" class="kan-po-btn-outline" onclick="submitPurchaseOrder(true)">
                <i class="bi bi-calendar3"></i> Save Draft
            </button>
            <button type="button" class="kan-po-btn-outline" onclick="window.print()">
                <i class="bi bi-printer"></i> Print / PDF
            </button>
            <button type="button" class="kan-po-btn-primary" onclick="submitPurchaseOrder(false)">
                <i class="bi bi-send"></i> {{ $isEdit ? 'Update PO' : 'Send PO' }}
            </button>
        </div>
    </div>

    <div class="kan-po-workspace">
        <!-- Left Column: Form -->
        <div class="kan-po-left-col">
            <!-- Top Row: Vendor Details + PO Details -->
            <div class="kan-po-top-grid">
                <div class="kan-po-card">
                    <h2 class="kan-po-card-title">Vendor Details</h2>
                    <div class="kan-po-stack">
                        <div class="kan-po-field">
                            <label class="kan-po-label">Vendor <span class="req">*</span></label>
                            <div class="kan-po-select-wrap has-left-icon has-right-link">
                                <i class="bi bi-building kan-po-field-icon"></i>
                                <select id="poSupplierSelect" class="kan-custom-select-source" onchange="onPoVendorChange()">
                                    <option value="">Select Vendor</option>
                                    @foreach($suppliers as $s)
                                        <option value="{{ $s->id }}" {{ $selectedSupplierId === (int) $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                    @endforeach
                                </select>
                                <a href="{{ url('contact/supplier') }}" class="kan-po-ext-btn-inside" title="Open Vendors">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="kan-po-grid-2">
                            <div class="kan-po-field">
                                <label class="kan-po-label">Contact Person</label>
                                <input type="text" id="poContactPerson" class="kan-po-control" value="{{ $contactPerson }}" placeholder="Contact name" oninput="renderPoPreview()">
                            </div>
                            <div class="kan-po-field">
                                <label class="kan-po-label">Vendor GSTIN</label>
                                <input type="text" id="poVendorGstin" class="kan-po-control" value="{{ $vendorGstin }}" placeholder="GSTIN" oninput="renderPoPreview()">
                            </div>
                        </div>
                        <div class="kan-po-static-text" id="poVendorAddressText">—</div>
                    </div>
                </div>

                <div class="kan-po-card">
                    <h2 class="kan-po-card-title">PO Details</h2>
                    <div class="kan-po-stack">
                        <div class="kan-po-grid-3">
                            <div class="kan-po-field">
                                <label class="kan-po-label">PO Number <span class="req">*</span></label>
                                <input type="text" id="poNumberInput" class="kan-po-control" style="font-size: 11px !important; padding: 0 8px !important; background: #F8FAFC !important; color: #334155 !important; font-weight: 600 !important; cursor: not-allowed;" value="{{ $poNumber }}" readonly>
                            </div>
                            <div class="kan-po-field">
                                <label class="kan-po-label">PO Date <span class="req">*</span></label>
                                <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openPoDatePicker('poDateInput')">
                                    <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 9px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 6px; box-sizing: border-box;">
                                        <i class="bi bi-calendar3" style="font-size: 12px; color: #475569; flex-shrink: 0;"></i>
                                        <span id="poDateDisplay" style="font-size: 11.5px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ \Carbon\Carbon::parse($poDate)->format('M d, Y') }}</span>
                                    </div>
                                    <input type="date" id="poDateInput" value="{{ $poDate }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncPoDateDisplay(this, 'poDateDisplay'); renderPoPreview();" onclick="openPoDatePicker('poDateInput')">
                                </div>
                            </div>
                            <div class="kan-po-field">
                                <label class="kan-po-label">Expected Delivery <span class="req">*</span></label>
                                <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openPoDatePicker('poDeliveryDateInput')">
                                    <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 9px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 6px; box-sizing: border-box;">
                                        <i class="bi bi-calendar3" style="font-size: 12px; color: #475569; flex-shrink: 0;"></i>
                                        <span id="poDeliveryDisplay" style="font-size: 11.5px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ \Carbon\Carbon::parse($deliveryDate)->format('M d, Y') }}</span>
                                    </div>
                                    <input type="date" id="poDeliveryDateInput" value="{{ $deliveryDate }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncPoDateDisplay(this, 'poDeliveryDisplay'); renderPoPreview();" onclick="openPoDatePicker('poDeliveryDateInput')">
                                </div>
                            </div>
                        </div>
                        <div class="kan-po-grid-2">
                            <div class="kan-po-field">
                                <label class="kan-po-label">Payment Terms</label>
                                <select id="poPaymentTerms" class="kan-custom-select-source" onchange="renderPoPreview()">
                                    @foreach(['Net 30 Days', 'Net 15 Days', 'Net 60 Days', 'Due on Receipt'] as $pt)
                                        <option value="{{ $pt }}" {{ $selectedTerms === $pt ? 'selected' : '' }}>{{ $pt }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="kan-po-field">
                                <label class="kan-po-label">Currency</label>
                                <select id="poCurrency" class="kan-custom-select-source" onchange="renderPoPreview()">
                                    <option value="INR (₹)" {{ $selectedCurrency === 'INR (₹)' ? 'selected' : '' }}>INR (₹)</option>
                                    <option value="USD ($)" {{ $selectedCurrency === 'USD ($)' ? 'selected' : '' }}>USD ($)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Purchase Items Table -->
            <div class="kan-po-card">
                <div class="kan-po-items-head">
                    <h2 class="kan-po-card-title" style="margin: 0 !important;">Purchase Items</h2>
                    <button type="button" class="kan-po-btn-primary-sm" onclick="addPoItemRow()">
                        <i class="bi bi-plus-lg"></i> Add Product
                    </button>
                </div>
                <div class="kan-po-table-wrap">
                    <table class="kan-po-items-table">
                        <thead>
                            <tr>
                                <th style="width: 22px; text-align: center;">#</th>
                                <th style="min-width: 135px;">Product / Service</th>
                                <th style="min-width: 95px;">Description</th>
                                <th style="width: 58px;">HSN/SAC</th>
                                <th style="min-width: 90px;">Qty</th>
                                <th style="width: 68px;">Unit Price (₹)</th>
                                <th style="width: 52px;">Disc (%)</th>
                                <th style="width: 52px;">Tax (%)</th>
                                <th style="width: 72px; text-align: right;">Amount (₹)</th>
                                <th style="width: 28px; text-align: center;"></th>
                            </tr>
                        </thead>
                        <tbody id="poItemsBody"></tbody>
                    </table>
                </div>
                <div style="margin-top: 8px;">
                    <button type="button" style="border: none; background: transparent; padding: 0; font-size: 11.5px; font-weight: 600; color: #2563EB; cursor: pointer;" onclick="togglePoTerms()">
                        <i class="bi bi-file-text"></i> Add Notes / Terms &amp; Conditions
                    </button>
                    <textarea id="poTermsConditions" class="kan-po-textarea" style="margin-top: 6px; {{ $termsConditions ? '' : 'display: none;' }}" placeholder="Enter terms & conditions..." oninput="renderPoPreview()">{{ $termsConditions }}</textarea>
                </div>
            </div>

            <!-- Bottom Row: Delivery + Summary -->
            <div class="kan-po-bottom-grid">
                <div class="kan-po-card">
                    <h2 class="kan-po-card-title"><i class="bi bi-truck" style="color: #2563EB;"></i> Delivery &amp; Additional Info</h2>
                    <div class="kan-po-grid-2">
                        <div class="kan-po-field">
                            <label class="kan-po-label">Delivery Address</label>
                            <textarea id="poShippingAddress" class="kan-po-textarea" placeholder="Enter delivery address...">{{ $shippingAddress }}</textarea>
                        </div>
                        <div class="kan-po-field">
                            <label class="kan-po-label">Remarks / Instructions</label>
                            <textarea id="poRemarks" class="kan-po-textarea" placeholder="Delivery instructions or remarks...">{{ $remarks ?: $deliveryInstructions }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="kan-po-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h2 class="kan-po-card-title"><i class="bi bi-receipt" style="color: #2563EB;"></i> Order Summary</h2>
                        <div class="kan-po-sum-rows">
                            <div class="kan-po-sum-row"><span>Subtotal</span><strong id="poSumSub">₹ 0.00</strong></div>
                            <div class="kan-po-sum-row"><span>Discount</span><strong id="poSumDisc">₹ 0.00</strong></div>
                            <div class="kan-po-sum-row"><span>Tax</span><strong id="poSumTax">₹ 0.00</strong></div>
                        </div>
                    </div>
                    <div class="kan-po-sum-total">
                        <span>Total Amount</span>
                        <strong id="poSumTotal">₹ 0.00</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Live Preview & PDF -->
        <aside class="kan-po-preview-card">
            <div class="kan-po-preview-tabs">
                <button type="button" class="active"><i class="bi bi-eye"></i> PO Preview</button>
                <button type="button" onclick="window.print()"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
            </div>
            <div class="kan-po-paper" id="kanPoPaper">
                <div class="kan-po-doc-head">
                    <div class="kan-po-doc-brand">
                        <span class="kan-po-doc-logo">K</span>
                        <div>
                            <div style="font-size: 12.5px; font-weight: 800; color: #0F172A; line-height: 1.15;">KAN ERP</div>
                            <div style="font-size: 8px; color: #64748B;">Procurement</div>
                        </div>
                    </div>
                    <div class="kan-po-doc-company">
                        <strong>KAN Industries Pvt. Ltd.</strong>
                        123 Business Park, Mumbai<br>
                        GSTIN: 27ABCDE1234F1Z5
                    </div>
                </div>
                <div class="kan-po-doc-title">Purchase Order</div>
                <div class="kan-po-doc-parties">
                    <div>
                        <div style="font-size: 8px; font-weight: 700; color: #64748B; text-transform: uppercase;">To Vendor</div>
                        <div style="font-weight: 700; color: #0F172A; font-size: 9.5px;" id="pvVendorName">—</div>
                        <div style="font-size: 8.5px; color: #475569;" id="pvVendorAddr">—</div>
                    </div>
                    <div class="kan-po-doc-meta">
                        <span>PO No.</span><strong id="pvPoNo" style="color: #2563EB;">{{ $poNumber }}</strong>
                        <span>PO Date</span><strong id="pvPoDate">{{ $poDate }}</strong>
                        <span>Delivery</span><strong id="pvDeliveryDate">{{ $deliveryDate }}</strong>
                        <span>Terms</span><strong id="pvPaymentTerms">{{ $selectedTerms }}</strong>
                    </div>
                </div>
                <table class="kan-po-doc-table">
                    <thead>
                        <tr><th style="width: 18px; text-align:center;">#</th><th>Item</th><th style="text-align:right; width: 34px;">Qty</th><th style="text-align:right; width: 52px;">Rate</th><th style="text-align:right; width: 56px;">Amount</th></tr>
                    </thead>
                    <tbody id="pvItemsBody">
                        <tr><td colspan="5" style="text-align: center; color: #94A3B8; padding: 10px;">No items added</td></tr>
                    </tbody>
                </table>
                <div class="kan-po-doc-totals">
                    <div><span style="color: #64748B;">Subtotal</span><strong id="pvSub">₹ 0.00</strong></div>
                    <div><span style="color: #64748B;">Discount</span><strong id="pvDisc">₹ 0.00</strong></div>
                    <div><span style="color: #64748B;">Tax</span><strong id="pvTax">₹ 0.00</strong></div>
                    <div class="doc-grand"><span>Total Amount</span><span id="pvTotal">₹ 0.00</span></div>
                </div>
                <div class="kan-po-doc-footer">
                    <div>
                        <div style="margin-bottom: 2px;">Thank you for your business!</div>
                        <strong style="color: #0F172A;">For KAN Industries Pvt. Ltd.</strong>
                        <div class="kan-po-doc-sign" style="margin-top: 22px;">Authorised Signatory</div>
                    </div>
                    <div class="kan-po-doc-stamp">PREVIEW<br>PO</div>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
(function() {
    var suppliersMap = @json($suppliersJson);
    var productsMap = @json($productsJson);
    var initialItems = @json($poItems);
    var isEdit = @json($isEdit);
    var editId = @json($isEdit ? $po->id : null);

    window.openPoDatePicker = function(id) {
        var el = document.getElementById(id);
        if (!el) return;
        if (typeof el.showPicker === 'function') {
            try { el.showPicker(); } catch (e) { el.focus(); }
        } else {
            el.focus();
        }
    };

    window.syncPoDateDisplay = function(input, displayId) {
        var span = document.getElementById(displayId);
        if (!span || !input || !input.value) return;
        var parts = input.value.split('-');
        if (parts.length === 3) {
            var d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
            span.textContent = d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
        }
    };

    window.onPoVendorChange = function() {
        var sid = document.getElementById('poSupplierSelect').value;
        var v = suppliersMap[sid];
        if (v) {
            var cp = document.getElementById('poContactPerson');
            var gst = document.getElementById('poVendorGstin');
            if (cp && !cp.value) cp.value = v.contact || '';
            if (gst && (!gst.value || gst.value === '-')) gst.value = v.gstin || '';
            document.getElementById('poVendorAddressText').textContent = v.address || 'No address on file';
        } else {
            document.getElementById('poVendorAddressText').textContent = '—';
        }
        renderPoPreview();
    };

    window.togglePoTerms = function() {
        var el = document.getElementById('poTermsConditions');
        if (el) el.style.display = (el.style.display === 'none' || !el.style.display) ? 'block' : 'none';
    };

    var swatchColors = ['#7C2D12', '#BE185D', '#1E293B', '#2563EB', '#059669', '#7C3AED'];

    function buildUnitOptionsHtml(selectedUnit) {
        return ['Pcs', 'Meter', 'Kg', 'Box', 'Set'].map(function(u) {
            return '<option value="' + u + '"' + (String(u) === String(selectedUnit) ? ' selected' : '') + '>' + u + '</option>';
        }).join('');
    }

    function buildTaxOptionsHtml(selectedTax) {
        var val = parseFloat(selectedTax);
        return [0, 5, 12, 18, 28].map(function(t) {
            return '<option value="' + t + '"' + (val === t ? ' selected' : '') + '>' + t.toFixed(2) + '%</option>';
        }).join('');
    }

    window.addPoItemRow = function(item) {
        item = item || {};
        var tbody = document.getElementById('poItemsBody');
        var rowIndex = tbody.querySelectorAll('tr').length;
        var tr = document.createElement('tr');
        tr.className = 'po-item-row';
        var pid = item.product_sku_id || '';
        var pname = item.product_name || '';
        var qty = item.quantity != null ? item.quantity : 1;
        var price = item.price != null ? item.price : 0;
        var disc = item.discount != null ? item.discount : 0;
        var tax = item.tax != null ? item.tax : 5;
        var unit = item.unit || 'Pcs';
        var swatch = swatchColors[rowIndex % swatchColors.length];
        var initials = (pname && pname.trim()) ? pname.trim().substring(0, 2).toUpperCase() : 'PR';

        tr.innerHTML =
            '<td class="po-idx" style="text-align:center;color:#64748B;font-weight:600;"></td>' +
            '<td><div class="kan-po-prod-cell">' +
                '<input type="hidden" class="po-prod-id-input" value="' + pid + '">' +
                '<span class="kan-po-prod-thumb" style="background:' + swatch + ';">' + initials + '</span>' +
                '<input type="text" class="kan-po-cell-input po-prod-name-input" value="' + String(pname).replace(/"/g, '&quot;') + '" placeholder="Product name" oninput="onPoProductInput(this)">' +
            '</div></td>' +
            '<td><input type="text" class="kan-po-cell-input po-desc" value="' + String(item.description || '').replace(/"/g, '&quot;') + '" placeholder="Description"></td>' +
            '<td><input type="text" class="kan-po-cell-input po-hsn" value="' + String(item.hsn_sac || '').replace(/"/g, '&quot;') + '" placeholder="HSN"></td>' +
            '<td><div class="kan-po-qty-wrap">' +
                '<input type="number" class="kan-po-qty-num po-qty" value="' + qty + '" min="0.01" step="0.01" oninput="recalcPoTotals()">' +
                '<div class="kan-po-qty-unit-wrap"><select class="po-unit kan-custom-select-source" onchange="recalcPoTotals()">' + buildUnitOptionsHtml(unit) + '</select></div>' +
            '</div></td>' +
            '<td><input type="number" class="kan-po-cell-input po-price" style="text-align:right;" value="' + Number(price).toFixed(2) + '" min="0" step="0.01" oninput="recalcPoTotals()"></td>' +
            '<td><input type="number" class="kan-po-cell-input po-disc" style="text-align:right;" value="' + Number(disc).toFixed(2) + '" min="0" max="100" step="0.01" oninput="recalcPoTotals()"></td>' +
            '<td><select class="kan-po-cell-input po-tax kan-custom-select-source" onchange="recalcPoTotals()">' + buildTaxOptionsHtml(tax) + '</select></td>' +
            '<td class="po-line-amt" style="text-align:right;font-weight:700;color:#0F172A;">0.00</td>' +
            '<td style="text-align:center;"><button type="button" class="kan-po-del-btn" onclick="removePoItemRow(this)"><i class="bi bi-trash"></i></button></td>';
        tbody.appendChild(tr);
        if (typeof window.initKanCustomSelects === 'function') window.initKanCustomSelects(tr);
        recalcPoTotals();
    };

    window.onPoProductInput = function(inp) {
        var tr = inp.closest('tr');
        var val = (inp.value || '').trim();
        var thumb = tr.querySelector('.kan-po-prod-thumb');
        if (thumb) thumb.textContent = (val || 'PR').substring(0, 2).toUpperCase();
        var matched = null;
        Object.keys(productsMap).forEach(function(k) {
            if (productsMap[k].name && productsMap[k].name.toLowerCase() === val.toLowerCase()) {
                matched = productsMap[k];
            }
        });
        if (matched && tr) {
            tr.querySelector('.po-prod-id-input').value = matched.id;
            tr.querySelector('.po-hsn').value = matched.sku || '';
            tr.querySelector('.po-price').value = Number(matched.price || 0).toFixed(2);
            var taxSel = tr.querySelector('.po-tax');
            if (taxSel) {
                taxSel.value = String(parseFloat(matched.tax || 5));
                if (typeof window.initKanCustomSelects === 'function') window.initKanCustomSelects(tr);
            }
        }
        recalcPoTotals();
    };

    window.removePoItemRow = function(btn) {
        var rows = document.querySelectorAll('#poItemsBody .po-item-row');
        if (rows.length <= 1) {
            if (typeof window.showCompactToast === 'function') {
                window.showCompactToast('Cannot Remove', 'At least one purchase item is required.', 'warning');
            } else if (typeof toastr !== 'undefined') {
                toastr.warning('At least one purchase item is required.');
            }
            return;
        }
        var tr = btn.closest('tr');
        if (tr) tr.remove();
        recalcPoTotals();
    };

    window.recalcPoTotals = function() {
        var rows = document.querySelectorAll('#poItemsBody .po-item-row');
        var sub = 0, discTotal = 0, taxTotal = 0;
        rows.forEach(function(tr, idx) {
            tr.querySelector('.po-idx').textContent = idx + 1;
            var q = parseFloat(tr.querySelector('.po-qty').value) || 0;
            var p = parseFloat(tr.querySelector('.po-price').value) || 0;
            var d = parseFloat(tr.querySelector('.po-disc').value) || 0;
            var t = parseFloat(tr.querySelector('.po-tax').value) || 0;
            var base = q * p;
            var dAmt = base * (d / 100);
            var taxable = base - dAmt;
            var tAmt = taxable * (t / 100);
            sub += base;
            discTotal += dAmt;
            taxTotal += tAmt;
            tr.querySelector('.po-line-amt').textContent = taxable.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        });
        var grand = (sub - discTotal) + taxTotal;
        var fmt = function(n) { return '₹ ' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };
        document.getElementById('poSumSub').textContent = fmt(sub);
        document.getElementById('poSumDisc').textContent = fmt(discTotal);
        document.getElementById('poSumTax').textContent = fmt(taxTotal);
        document.getElementById('poSumTotal').textContent = fmt(grand);
        document.getElementById('pvSub').textContent = fmt(sub);
        document.getElementById('pvDisc').textContent = fmt(discTotal);
        document.getElementById('pvTax').textContent = fmt(taxTotal);
        document.getElementById('pvTotal').textContent = fmt(grand);
        renderPoPreview();
    };

    window.renderPoPreview = function() {
        document.getElementById('pvPoNo').textContent = document.getElementById('poNumberInput').value || '—';
        document.getElementById('pvPoDate').textContent = document.getElementById('poDateInput').value || '—';
        document.getElementById('pvDeliveryDate').textContent = document.getElementById('poDeliveryDateInput').value || '—';
        document.getElementById('pvPaymentTerms').textContent = document.getElementById('poPaymentTerms').value || 'Net 30 Days';
        var sid = document.getElementById('poSupplierSelect').value;
        var v = suppliersMap[sid];
        document.getElementById('pvVendorName').textContent = v ? v.name : '—';
        document.getElementById('pvVendorAddr').textContent = v ? (v.address || '—') : '—';

        var pvBody = document.getElementById('pvItemsBody');
        var rows = document.querySelectorAll('#poItemsBody .po-item-row');
        if (!rows.length) {
            pvBody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:#94A3B8;padding:10px;">No items added</td></tr>';
            return;
        }
        var html = '';
        rows.forEach(function(tr, idx) {
            var nameInput = tr.querySelector('.po-prod-name-input');
            var pname = (nameInput && nameInput.value.trim()) ? nameInput.value.trim() : 'Item';
            var q = tr.querySelector('.po-qty').value || '0';
            var r = (parseFloat(tr.querySelector('.po-price').value) || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            var amt = tr.querySelector('.po-line-amt').textContent || '0.00';
            html += '<tr><td style="text-align:center;">' + (idx + 1) + '</td><td>' + pname.replace(/</g, '&lt;') + '</td><td style="text-align:right;">' + q + '</td><td style="text-align:right;">' + r + '</td><td style="text-align:right;font-weight:600;">' + amt + '</td></tr>';
        });
        pvBody.innerHTML = html;
    };

    window.submitPurchaseOrder = function(isDraft) {
        var supplierId = document.getElementById('poSupplierSelect').value;
        if (!supplierId) {
            if (typeof toastr !== 'undefined') toastr.error('Please select a Vendor.');
            return;
        }
        var items = [];
        document.querySelectorAll('#poItemsBody .po-item-row').forEach(function(tr) {
            var prodName = (tr.querySelector('.po-prod-name-input').value || '').trim();
            if (!prodName) return;
            var prodId = parseInt(tr.querySelector('.po-prod-id-input').value || '0', 10) || 0;
            items.push({
                product_sku_id: prodId,
                product_name: prodName,
                description: tr.querySelector('.po-desc').value,
                hsn_sac: tr.querySelector('.po-hsn').value,
                quantity: parseFloat(tr.querySelector('.po-qty').value) || 1,
                unit: tr.querySelector('.po-unit').value || 'Pcs',
                price: parseFloat(tr.querySelector('.po-price').value) || 0,
                discount: parseFloat(tr.querySelector('.po-disc').value) || 0,
                tax: parseFloat(tr.querySelector('.po-tax').value) || 0
            });
        });
        if (!items.length) {
            if (typeof toastr !== 'undefined') toastr.error('Please add at least one product.');
            return;
        }

        var url = isEdit ? ('{{ url("purchase/purchase_order") }}/' + editId) : '{{ route("purchase_order.store") }}';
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
                invoice_no: document.getElementById('poNumberInput').value,
                date: document.getElementById('poDateInput').value,
                delivery_date: document.getElementById('poDeliveryDateInput').value,
                payment_terms: document.getElementById('poPaymentTerms').value,
                currency: document.getElementById('poCurrency').value,
                contact_person: document.getElementById('poContactPerson').value,
                vendor_gstin: document.getElementById('poVendorGstin').value,
                shipping_address: document.getElementById('poShippingAddress').value,
                notes: document.getElementById('poRemarks').value,
                terms_conditions: document.getElementById('poTermsConditions').value,
                is_draft: isDraft,
                items: items
            })
        }).then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.success) {
                if (typeof toastr !== 'undefined') toastr.success(data.message);
                window.location.href = data.redirect || '{{ route("purchase_order.index") }}';
            } else {
                if (typeof toastr !== 'undefined') toastr.error((data && data.message) || 'Failed to save Purchase Order.');
            }
        });
    };

    if (initialItems && initialItems.length) {
        initialItems.forEach(function(it) { addPoItemRow(it); });
    } else {
        addPoItemRow();
    }
    onPoVendorChange();
})();
</script>
@endsection
