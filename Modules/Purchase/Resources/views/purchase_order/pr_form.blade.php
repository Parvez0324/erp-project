@extends('backEnd.master')

@section('mainContent')
@php
    $isEdit = isset($pr) && $pr;
    $prNumber = $isEdit ? $pr->invoice_no : $nextPrNo;
    $prDate = $isEdit ? \Carbon\Carbon::parse($pr->date)->format('Y-m-d') : date('Y-m-d');
    $poRefNo = $isEdit ? ($pr->ref_no ?? '') : '';
    $selectedSupplierId = $isEdit ? (int) $pr->supplier_id : (int) ($suppliers->first()->id ?? 0);
    $selectedWarehouse = $isEdit ? ($prMeta['warehouse_name'] ?? 'Main Warehouse') : ($warehouses->first()->name ?? 'Main Warehouse');
    $selectedReceiver = $isEdit ? ($prMeta['received_by'] ?? 'Admin') : ($users->first()->name ?? 'Admin');
    $contactPerson = $isEdit ? ($prMeta['contact_person'] ?? '') : '';
    $vendorGstin = $isEdit ? ($prMeta['vendor_gstin'] ?? '') : '';
    $shippingAddress = $isEdit ? ($pr->shipping_address ?? '') : '';
    $remarks = $isEdit ? ($pr->notes ?? '') : '';
    $termsConditions = $isEdit ? ($prMeta['terms_conditions'] ?? '') : '';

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
.kan-pr-page { padding: 10px 18px 14px 18px; }
.kan-pr-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; flex-wrap: wrap; }
.kan-pr-header-left { display: flex; align-items: center; gap: 10px; }
.kan-pr-back-btn { width: 32px; height: 32px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #334155 !important; display: inline-flex; align-items: center; justify-content: center; text-decoration: none !important; font-size: 14px; }
.kan-pr-back-btn:hover { background: #F8FAFC; border-color: #CBD5E1; }
.kan-pr-title { font-size: 18px !important; font-weight: 700 !important; color: #0F172A !important; margin: 0 !important; line-height: 1.2 !important; }
.kan-pr-subtitle { font-size: 11.5px; color: #64748B; margin: 2px 0 0 0; }
.kan-pr-header-actions { display: flex; align-items: center; gap: 8px; }
.kan-pr-btn-outline { height: 34px; padding: 0 13px; border-radius: 8px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #1E293B; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; }
.kan-pr-btn-outline:hover { background: #F8FAFC; }
.kan-pr-btn-primary { height: 34px; padding: 0 15px; border-radius: 8px; border: none; background: #2563EB; color: #FFFFFF; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; box-shadow: 0 1px 3px rgba(37, 99, 235, 0.25); }
.kan-pr-btn-primary:hover { background: #1D4ED8; }

.kan-pr-workspace { display: grid; grid-template-columns: minmax(0, 1fr) 325px; gap: 10px; align-items: start; }
@media (max-width: 960px) { .kan-pr-workspace { grid-template-columns: 1fr; } }
.kan-pr-left-col { display: flex; flex-direction: column; gap: 10px; min-width: 0; }
.kan-pr-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 11px 13px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03); box-sizing: border-box; }
.kan-pr-card-title { font-size: 13.5px !important; font-weight: 700 !important; color: #0F172A !important; margin: 0 0 8px 0 !important; line-height: 1.25 !important; display: flex; align-items: center; gap: 6px; }

.kan-pr-top-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr); gap: 10px; align-items: stretch; }
@media (max-width: 760px) { .kan-pr-top-grid { grid-template-columns: 1fr; } }
.kan-pr-stack { display: flex; flex-direction: column; gap: 8px; }
.kan-pr-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px 10px; }
.kan-pr-grid-3 { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr) minmax(0, 1fr); gap: 8px 10px; }
.kan-pr-field { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.kan-pr-label { font-size: 11px; font-weight: 600; color: #475569; margin: 0; }
.kan-pr-label .req { color: #EF4444; }
.kan-pr-select-wrap { position: relative; flex: 1; min-width: 0; }
.kan-pr-field-icon { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 13px; color: #475569; pointer-events: none; z-index: 3; }
.kan-pr-control { width: 100%; height: 34px !important; border: 1px solid #CBD5E1 !important; border-radius: 7px !important; background: #FFFFFF !important; padding: 0 10px !important; font-size: 11.5px !important; font-weight: 500; color: #0F172A !important; outline: none; box-sizing: border-box; }
.kan-pr-static-text { font-size: 11px; color: #475569; line-height: 1.4; padding-top: 2px; }

.kan-pr-page .kan-date-picker-wrap,
.kan-pr-page .kan-date-picker-wrap > div,
.kan-pr-page .kan-date-picker-wrap input[type="date"] { height: 34px !important; min-height: 34px !important; max-height: 34px !important; line-height: 32px !important; box-sizing: border-box !important; }
.kan-pr-page .kan-date-picker-wrap > div { border-radius: 7px !important; padding: 0 9px !important; gap: 6px !important; }
.kan-pr-page .kan-select-wrap { width: 100%; }
.kan-pr-page .kan-select-btn { height: 34px !important; min-height: 34px !important; max-height: 34px !important; box-sizing: border-box !important; display: flex !important; align-items: center !important; border-radius: 7px !important; border: 1px solid #CBD5E1 !important; background: #FFFFFF !important; font-size: 11.5px !important; font-weight: 500 !important; color: #0F172A !important; padding: 0 10px !important; }
.kan-pr-page .has-left-icon .kan-select-btn { padding-left: 30px !important; }
.kan-pr-page .has-right-link .kan-select-btn-text { padding-right: 24px !important; }
.kan-pr-ext-btn-inside { position: absolute; right: 24px; top: 50%; transform: translateY(-50%); z-index: 4; width: 20px; height: 22px; display: inline-flex; align-items: center; justify-content: center; color: #2563EB !important; font-size: 11px; text-decoration: none !important; border-radius: 4px; }
.kan-pr-ext-btn-inside:hover { background: #EFF6FF; }

.kan-pr-items-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; gap: 10px; }
.kan-pr-btn-primary-sm { height: 30px; padding: 0 11px; border-radius: 7px; border: none; background: #2563EB; color: #FFFFFF; font-size: 11.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; }
.kan-pr-table-wrap { width: 100%; overflow-x: auto !important; overflow-y: visible; }
.kan-pr-items-table { width: 100%; border-collapse: collapse; table-layout: auto; }
.kan-pr-items-table th { font-size: 10px !important; font-weight: 700 !important; color: #475569 !important; background: #F8FAFC !important; padding: 7px 4px !important; height: 28px !important; border-top: 1px solid #E2E8F0 !important; border-bottom: 1.5px solid #E2E8F0 !important; white-space: nowrap; }
.kan-pr-items-table td { padding: 6px 4px !important; height: 36px !important; border-bottom: 1px solid #F1F5F9 !important; vertical-align: middle !important; font-size: 10.5px !important; white-space: nowrap; }
.kan-pr-prod-cell { display: flex; align-items: center; gap: 5px; min-width: 0; }
.kan-pr-prod-thumb { width: 20px; height: 20px; border-radius: 5px; color: #FFFFFF; font-size: 8.5px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
.kan-pr-cell-input { width: 100%; height: 26px !important; border: 1px solid #CBD5E1 !important; border-radius: 5px !important; background: #FFFFFF !important; padding: 0 5px !important; font-size: 10.5px !important; color: #0F172A !important; box-sizing: border-box; outline: none; }
.kan-pr-items-table .kan-select-btn { height: 26px !important; min-height: 26px !important; max-height: 26px !important; border-radius: 5px !important; border: 1px solid #CBD5E1 !important; font-size: 10.5px !important; padding: 0 6px !important; }
.kan-pr-qty-wrap { display: flex; align-items: center; border: 1px solid #CBD5E1; border-radius: 5px; overflow: visible !important; height: 26px; background: #FFFFFF; position: relative; box-sizing: border-box; }
.kan-pr-qty-num { width: 36px; border: none !important; border-radius: 5px 0 0 5px !important; outline: none; padding: 0 2px !important; font-size: 10.5px !important; text-align: center; height: 24px !important; color: #0F172A; background: transparent !important; }
.kan-pr-qty-unit-wrap { flex: 1; min-width: 48px; position: relative; }
.kan-pr-qty-unit-wrap .kan-select-btn { height: 24px !important; min-height: 24px !important; max-height: 24px !important; border: none !important; border-left: 1px solid #E2E8F0 !important; border-radius: 0 4px 4px 0 !important; background: #F8FAFC !important; font-size: 10px !important; padding: 0 4px !important; }
.kan-pr-qty-wrap .kan-select-menu { min-width: 78px !important; right: 0 !important; }
.kan-pr-del-btn { width: 26px; height: 26px; border-radius: 6px; border: none; background: transparent; color: #EF4444; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
.kan-pr-del-btn:hover { background: #FEF2F2; }

.kan-pr-bottom-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.9fr); gap: 10px; align-items: stretch; }
@media (max-width: 760px) { .kan-pr-bottom-grid { grid-template-columns: 1fr; } }
.kan-pr-textarea { width: 100%; min-height: 52px; border: 1px solid #CBD5E1; border-radius: 7px; padding: 6px 9px; font-size: 11.5px; color: #0F172A; resize: vertical; outline: none; box-sizing: border-box; font-family: inherit; }
.kan-pr-sum-rows { display: flex; flex-direction: column; gap: 6px; margin-bottom: 10px; }
.kan-pr-sum-row { display: flex; align-items: center; justify-content: space-between; font-size: 12px; color: #475569; }
.kan-pr-sum-row strong { color: #0F172A; }
.kan-pr-sum-total { display: flex; align-items: center; justify-content: space-between; background: #EFF6FF; border-radius: 8px; padding: 10px 12px; color: #1D4ED8; font-size: 14px; font-weight: 700; }

.kan-pr-preview-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 10px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03); position: sticky; top: 12px; }
.kan-pr-preview-tabs { display: flex; border-bottom: 1px solid #E2E8F0; margin-bottom: 8px; }
.kan-pr-preview-tabs button { flex: 1; border: none; border-bottom: 2px solid transparent; background: transparent; padding: 8px 4px; font-size: 12px; font-weight: 600; color: #64748B; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 5px; }
.kan-pr-preview-tabs button.active { color: #2563EB; border-bottom-color: #2563EB; }
.kan-pr-paper { border: 1px solid #E2E8F0; border-radius: 6px; padding: 14px 12px; background: #FFFFFF; font-size: 9.5px; color: #1E293B; line-height: 1.4; }
.kan-pr-doc-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; border-bottom: 2px solid #2563EB; padding-bottom: 10px; margin-bottom: 10px; }
.kan-pr-doc-brand { display: flex; align-items: center; gap: 6px; }
.kan-pr-doc-logo { width: 24px; height: 24px; border-radius: 5px; background: linear-gradient(135deg, #2563EB, #1D4ED8); color: #FFFFFF; font-weight: 800; font-size: 10px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
.kan-pr-doc-company { text-align: right; font-size: 8.5px; color: #475569; line-height: 1.35; }
.kan-pr-doc-company strong { display: block; font-size: 10px; color: #0F172A; }
.kan-pr-doc-title { text-align: center; font-size: 11px; font-weight: 800; letter-spacing: 0.08em; color: #1D4ED8; margin: 0 0 10px 0; text-transform: uppercase; }
.kan-pr-doc-parties { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr); gap: 8px; margin-bottom: 10px; padding-bottom: 8px; border-bottom: 1px solid #F1F5F9; }
.kan-pr-doc-meta { display: grid; grid-template-columns: auto auto; column-gap: 6px; row-gap: 2px; font-size: 8.5px; justify-content: end; text-align: right; }
.kan-pr-doc-meta span { color: #64748B; }
.kan-pr-doc-meta strong { color: #0F172A; font-weight: 600; }
.kan-pr-doc-table { width: 100%; border-collapse: collapse; margin: 0 0 10px 0; font-size: 8.8px; font-variant-numeric: tabular-nums; }
.kan-pr-doc-table th { background: #EFF6FF; color: #1E3A8A; font-weight: 700; padding: 5px 4px; border: 1px solid #DBEAFE; text-align: left; }
.kan-pr-doc-table td { padding: 5px 4px; border: 1px solid #E2E8F0; vertical-align: top; color: #1E293B; }
.kan-pr-doc-totals { margin-left: auto; width: 100%; display: flex; flex-direction: column; gap: 3px; font-size: 9.2px; font-variant-numeric: tabular-nums; }
.kan-pr-doc-totals > div { display: flex; justify-content: space-between; align-items: center; padding: 2px 2px; }
.kan-pr-doc-totals .doc-grand { background: #EFF6FF; border: 1px solid #DBEAFE; border-radius: 5px; padding: 6px 8px; color: #1D4ED8; font-weight: 800; font-size: 10.5px; margin-top: 3px; }
.kan-pr-doc-footer { margin-top: 14px; padding-top: 8px; border-top: 1px dashed #CBD5E1; display: flex; justify-content: space-between; align-items: flex-end; gap: 8px; font-size: 8.5px; color: #475569; }
.kan-pr-doc-sign { border-top: 1px solid #94A3B8; padding-top: 4px; min-width: 92px; text-align: center; font-weight: 600; color: #334155; }
.kan-pr-doc-stamp { width: 54px; height: 54px; border: 1.5px double #93C5FD; border-radius: 50%; color: #3B82F6; display: flex; align-items: center; justify-content: center; text-align: center; font-size: 7.5px; font-weight: 800; line-height: 1.15; transform: rotate(-12deg); flex-shrink: 0; }
@media print {
    @page { size: A4; margin: 12mm; }
    * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    body * { visibility: hidden !important; }
    #kanPrPaper, #kanPrPaper * { visibility: visible !important; }
    #kanPrPaper { position: fixed; left: 0; top: 0; width: 100%; border: none; border-radius: 0; padding: 0; font-size: 11px; }
    #kanPrPaper .kan-pr-doc-logo { width: 34px; height: 34px; font-size: 13px; }
    #kanPrPaper .kan-pr-doc-company { font-size: 10px; }
    #kanPrPaper .kan-pr-doc-company strong { font-size: 12.5px; }
    #kanPrPaper .kan-pr-doc-title { font-size: 15px; margin: 12px 0; }
    #kanPrPaper .kan-pr-doc-meta { font-size: 10.5px; }
    #kanPrPaper .kan-pr-doc-table { font-size: 10.5px; }
    #kanPrPaper .kan-pr-doc-table th, #kanPrPaper .kan-pr-doc-table td { padding: 7px 6px; }
    #kanPrPaper .kan-pr-doc-totals { font-size: 11px; max-width: 280px; }
    #kanPrPaper .kan-pr-doc-totals .doc-grand { font-size: 13px; padding: 8px 10px; }
    #kanPrPaper .kan-pr-doc-footer { font-size: 10px; margin-top: 28px; }
    #kanPrPaper .kan-pr-doc-stamp { width: 72px; height: 72px; font-size: 9px; }
}
</style>

<div class="kan-pr-page">
    <!-- Header -->
    <div class="kan-pr-header">
        <div class="kan-pr-header-left">
            <a href="{{ route('purchase_receipt.index') }}" class="kan-pr-back-btn" title="Back to Purchase Receipts">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-pr-title">{{ $isEdit ? 'Edit Purchase Receipt' : 'Create Purchase Receipt' }}</h1>
                <p class="kan-pr-subtitle">Record received goods from vendor</p>
            </div>
        </div>
        <div class="kan-pr-header-actions">
            <button type="button" class="kan-pr-btn-outline" onclick="submitPurchaseReceipt(true)">
                <i class="bi bi-calendar3"></i> Save Draft
            </button>
            <button type="button" class="kan-pr-btn-outline" onclick="window.print()">
                <i class="bi bi-printer"></i> Print / PDF
            </button>
            <button type="button" class="kan-pr-btn-primary" onclick="submitPurchaseReceipt(false)">
                <i class="bi bi-check2-circle"></i> {{ $isEdit ? 'Update Receipt' : 'Confirm Receipt' }}
            </button>
        </div>
    </div>

    <div class="kan-pr-workspace">
        <!-- Left Column: Form -->
        <div class="kan-pr-left-col">
            <!-- Top Row: Vendor Details + Receipt Details -->
            <div class="kan-pr-top-grid">
                <div class="kan-pr-card">
                    <h2 class="kan-pr-card-title">Vendor Details</h2>
                    <div class="kan-pr-stack">
                        <div class="kan-pr-field">
                            <label class="kan-pr-label">Vendor <span class="req">*</span></label>
                            <div class="kan-pr-select-wrap has-left-icon has-right-link">
                                <i class="bi bi-building kan-pr-field-icon"></i>
                                <select id="prSupplierSelect" class="kan-custom-select-source" onchange="onPrVendorChange()">
                                    <option value="">Select Vendor</option>
                                    @foreach($suppliers as $s)
                                        <option value="{{ $s->id }}" {{ $selectedSupplierId === (int) $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                    @endforeach
                                </select>
                                <a href="{{ url('contact/supplier') }}" class="kan-pr-ext-btn-inside" title="Open Vendors">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="kan-pr-grid-2">
                            <div class="kan-pr-field">
                                <label class="kan-pr-label">Contact Person</label>
                                <input type="text" id="prContactPerson" class="kan-pr-control" value="{{ $contactPerson }}" placeholder="Contact name" oninput="renderPrPreview()">
                            </div>
                            <div class="kan-pr-field">
                                <label class="kan-pr-label">Vendor GSTIN</label>
                                <input type="text" id="prVendorGstin" class="kan-pr-control" value="{{ $vendorGstin }}" placeholder="GSTIN" oninput="renderPrPreview()">
                            </div>
                        </div>
                        <div class="kan-pr-static-text" id="prVendorAddressText">—</div>
                    </div>
                </div>

                <div class="kan-pr-card">
                    <h2 class="kan-pr-card-title">Receipt Details</h2>
                    <div class="kan-pr-stack">
                        <div class="kan-pr-grid-3">
                            <div class="kan-pr-field">
                                <label class="kan-pr-label">Receipt No. <span class="req">*</span></label>
                                <input type="text" id="prNumberInput" class="kan-pr-control" style="font-size: 11px !important; padding: 0 8px !important; background: #F8FAFC !important; color: #334155 !important; font-weight: 600 !important; cursor: not-allowed;" value="{{ $prNumber }}" readonly>
                            </div>
                            <div class="kan-pr-field">
                                <label class="kan-pr-label">Receipt Date <span class="req">*</span></label>
                                <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openPrDatePicker('prDateInput')">
                                    <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 9px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 6px; box-sizing: border-box;">
                                        <i class="bi bi-calendar3" style="font-size: 12px; color: #475569; flex-shrink: 0;"></i>
                                        <span id="prDateDisplay" style="font-size: 11.5px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ \Carbon\Carbon::parse($prDate)->format('M d, Y') }}</span>
                                    </div>
                                    <input type="date" id="prDateInput" value="{{ $prDate }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncPrDateDisplay(this, 'prDateDisplay'); renderPrPreview();" onclick="openPrDatePicker('prDateInput')">
                                </div>
                            </div>
                            <div class="kan-pr-field">
                                <label class="kan-pr-label">PO Number</label>
                                <input type="text" id="prPoRefInput" class="kan-pr-control" value="{{ $poRefNo }}" placeholder="PO-2026-..." oninput="renderPrPreview()">
                            </div>
                        </div>
                        <div class="kan-pr-grid-2">
                            <div class="kan-pr-field">
                                <label class="kan-pr-label">Warehouse</label>
                                <select id="prWarehouseSelect" class="kan-custom-select-source" onchange="renderPrPreview()">
                                    @if(count($warehouses) > 0)
                                        @foreach($warehouses as $w)
                                            <option value="{{ $w->name }}" {{ $selectedWarehouse === $w->name ? 'selected' : '' }}>{{ $w->name }}</option>
                                        @endforeach
                                    @else
                                        <option value="Main Warehouse" selected>Main Warehouse</option>
                                    @endif
                                </select>
                            </div>
                            <div class="kan-pr-field">
                                <label class="kan-pr-label">Received By</label>
                                <select id="prReceiverSelect" class="kan-custom-select-source" onchange="renderPrPreview()">
                                    @if(count($users) > 0)
                                        @foreach($users as $u)
                                            <option value="{{ $u->name }}" {{ $selectedReceiver === $u->name ? 'selected' : '' }}>{{ $u->name }}</option>
                                        @endforeach
                                    @else
                                        <option value="Admin" selected>Admin</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Received Items Table -->
            <div class="kan-pr-card">
                <div class="kan-pr-items-head">
                    <h2 class="kan-pr-card-title" style="margin: 0 !important;">Received Items</h2>
                    <button type="button" class="kan-pr-btn-primary-sm" onclick="addPrItemRow()">
                        <i class="bi bi-plus-lg"></i> Add Product
                    </button>
                </div>
                <div class="kan-pr-table-wrap">
                    <table class="kan-pr-items-table">
                        <thead>
                            <tr>
                                <th style="width: 22px; text-align: center;">#</th>
                                <th style="min-width: 135px;">Product / Service</th>
                                <th style="min-width: 95px;">Description</th>
                                <th style="width: 58px;">HSN/SAC</th>
                                <th style="min-width: 90px;">Qty</th>
                                <th style="width: 68px;">Rate (₹)</th>
                                <th style="width: 52px;">Disc (%)</th>
                                <th style="width: 52px;">Tax (%)</th>
                                <th style="width: 72px; text-align: right;">Amount (₹)</th>
                                <th style="width: 28px; text-align: center;"></th>
                            </tr>
                        </thead>
                        <tbody id="prItemsBody"></tbody>
                    </table>
                </div>
                <div style="margin-top: 8px;">
                    <button type="button" style="border: none; background: transparent; padding: 0; font-size: 11.5px; font-weight: 600; color: #2563EB; cursor: pointer;" onclick="togglePrTerms()">
                        <i class="bi bi-file-text"></i> Add Notes / Remarks
                    </button>
                    <textarea id="prTermsConditions" class="kan-pr-textarea" style="margin-top: 6px; {{ $termsConditions ? '' : 'display: none;' }}" placeholder="Enter notes or terms..." oninput="renderPrPreview()">{{ $termsConditions }}</textarea>
                </div>
            </div>

            <!-- Bottom Row: Additional Details + Summary -->
            <div class="kan-pr-bottom-grid">
                <div class="kan-pr-card">
                    <h2 class="kan-pr-card-title"><i class="bi bi-truck" style="color: #2563EB;"></i> Delivery &amp; Condition</h2>
                    <div class="kan-pr-grid-2">
                        <div class="kan-pr-field">
                            <label class="kan-pr-label">Delivery Address</label>
                            <textarea id="prShippingAddress" class="kan-pr-textarea" placeholder="Enter delivery address...">{{ $shippingAddress }}</textarea>
                        </div>
                        <div class="kan-pr-field">
                            <label class="kan-pr-label">Remarks</label>
                            <textarea id="prRemarks" class="kan-pr-textarea" placeholder="Goods condition or remarks...">{{ $remarks }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="kan-pr-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <h2 class="kan-pr-card-title"><i class="bi bi-receipt" style="color: #2563EB;"></i> Receipt Summary</h2>
                        <div class="kan-pr-sum-rows">
                            <div class="kan-pr-sum-row"><span>Subtotal</span><strong id="prSumSub">₹ 0.00</strong></div>
                            <div class="kan-pr-sum-row"><span>Discount</span><strong id="prSumDisc">₹ 0.00</strong></div>
                            <div class="kan-pr-sum-row"><span>Tax</span><strong id="prSumTax">₹ 0.00</strong></div>
                        </div>
                    </div>
                    <div class="kan-pr-sum-total">
                        <span>Total Amount</span>
                        <strong id="prSumTotal">₹ 0.00</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Live Preview & PDF -->
        <aside class="kan-pr-preview-card">
            <div class="kan-pr-preview-tabs">
                <button type="button" class="active"><i class="bi bi-eye"></i> Preview</button>
                <button type="button" onclick="window.print()"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
            </div>
            <div class="kan-pr-paper" id="kanPrPaper">
                <div class="kan-pr-doc-head">
                    <div class="kan-pr-doc-brand">
                        <span class="kan-pr-doc-logo">K</span>
                        <div>
                            <div style="font-size: 12.5px; font-weight: 800; color: #0F172A; line-height: 1.15;">KAN ERP</div>
                            <div style="font-size: 8px; color: #64748B;">Receiving</div>
                        </div>
                    </div>
                    <div class="kan-pr-doc-company">
                        <strong>KAN Industries Pvt. Ltd.</strong>
                        123 Business Park, Mumbai<br>
                        GSTIN: 27ABCDE1234F1Z5
                    </div>
                </div>
                <div class="kan-pr-doc-title">Purchase Receipt</div>
                <div class="kan-pr-doc-parties">
                    <div>
                        <div style="font-size: 8px; font-weight: 700; color: #64748B; text-transform: uppercase;">From Vendor</div>
                        <div style="font-weight: 700; color: #0F172A; font-size: 9.5px;" id="pvVendorName">—</div>
                        <div style="font-size: 8.5px; color: #475569;" id="pvVendorAddr">—</div>
                    </div>
                    <div class="kan-pr-doc-meta">
                        <span>Receipt No.</span><strong id="pvPrNo" style="color: #2563EB;">{{ $prNumber }}</strong>
                        <span>Date</span><strong id="pvPrDate">{{ $prDate }}</strong>
                        <span>PO No.</span><strong id="pvPoRef">{{ $poRefNo ?: '—' }}</strong>
                        <span>Warehouse</span><strong id="pvWarehouse">{{ $selectedWarehouse }}</strong>
                    </div>
                </div>
                <table class="kan-pr-doc-table">
                    <thead>
                        <tr><th style="width: 18px; text-align:center;">#</th><th>Item</th><th style="text-align:right; width: 34px;">Qty</th><th style="text-align:right; width: 52px;">Rate</th><th style="text-align:right; width: 56px;">Amount</th></tr>
                    </thead>
                    <tbody id="pvPrItemsBody">
                        <tr><td colspan="5" style="text-align: center; color: #94A3B8; padding: 10px;">No items added</td></tr>
                    </tbody>
                </table>
                <div class="kan-pr-doc-totals">
                    <div><span style="color: #64748B;">Subtotal</span><strong id="pvPrSub">₹ 0.00</strong></div>
                    <div><span style="color: #64748B;">Discount</span><strong id="pvPrDisc">₹ 0.00</strong></div>
                    <div><span style="color: #64748B;">Tax</span><strong id="pvPrTax">₹ 0.00</strong></div>
                    <div class="doc-grand"><span>Total Amount</span><span id="pvPrTotal">₹ 0.00</span></div>
                </div>
                <div class="kan-pr-doc-footer">
                    <div>
                        <div style="margin-bottom: 2px;">Goods received in good condition.</div>
                        <strong style="color: #0F172A;">For KAN Industries Pvt. Ltd.</strong>
                        <div class="kan-pr-doc-sign" style="margin-top: 22px;">Authorised Signatory</div>
                    </div>
                    <div class="kan-pr-doc-stamp">PREVIEW<br>GRN</div>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
(function() {
    var suppliersMap = @json($suppliersJson);
    var productsMap = @json($productsJson);
    var initialItems = @json($prItems);
    var isEdit = @json($isEdit);
    var editId = @json($isEdit ? $pr->id : null);
    var swatchColors = ['#7C2D12', '#BE185D', '#1E293B', '#2563EB', '#059669', '#7C3AED'];

    window.openPrDatePicker = function(id) {
        var el = document.getElementById(id);
        if (!el) return;
        if (typeof el.showPicker === 'function') {
            try { el.showPicker(); } catch (e) { el.focus(); }
        } else {
            el.focus();
        }
    };

    window.syncPrDateDisplay = function(input, displayId) {
        var span = document.getElementById(displayId);
        if (!span || !input || !input.value) return;
        var parts = input.value.split('-');
        if (parts.length === 3) {
            var d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
            span.textContent = d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
        }
    };

    window.onPrVendorChange = function() {
        var sid = document.getElementById('prSupplierSelect').value;
        var v = suppliersMap[sid];
        if (v) {
            var cp = document.getElementById('prContactPerson');
            var gst = document.getElementById('prVendorGstin');
            if (cp && !cp.value) cp.value = v.contact || '';
            if (gst && (!gst.value || gst.value === '-')) gst.value = v.gstin || '';
            document.getElementById('prVendorAddressText').textContent = v.address || 'No address on file';
        } else {
            document.getElementById('prVendorAddressText').textContent = '—';
        }
        renderPrPreview();
    };

    window.togglePrTerms = function() {
        var el = document.getElementById('prTermsConditions');
        if (el) el.style.display = (el.style.display === 'none' || !el.style.display) ? 'block' : 'none';
    };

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

    window.addPrItemRow = function(item) {
        item = item || {};
        var tbody = document.getElementById('prItemsBody');
        var rowIndex = tbody.querySelectorAll('tr').length;
        var tr = document.createElement('tr');
        tr.className = 'pr-item-row';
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
            '<td class="pr-idx" style="text-align:center;color:#64748B;font-weight:600;"></td>' +
            '<td><div class="kan-pr-prod-cell">' +
                '<input type="hidden" class="pr-prod-id-input" value="' + pid + '">' +
                '<span class="kan-pr-prod-thumb" style="background:' + swatch + ';">' + initials + '</span>' +
                '<input type="text" class="kan-pr-cell-input pr-prod-name-input" value="' + String(pname).replace(/"/g, '&quot;') + '" placeholder="Product name" oninput="onPrProductInput(this)">' +
            '</div></td>' +
            '<td><input type="text" class="kan-pr-cell-input pr-desc" value="' + String(item.description || '').replace(/"/g, '&quot;') + '" placeholder="Description"></td>' +
            '<td><input type="text" class="kan-pr-cell-input pr-hsn" value="' + String(item.hsn_sac || '').replace(/"/g, '&quot;') + '" placeholder="HSN"></td>' +
            '<td><div class="kan-pr-qty-wrap">' +
                '<input type="number" class="kan-pr-qty-num pr-qty" value="' + qty + '" min="0.01" step="0.01" oninput="recalcPrTotals()">' +
                '<div class="kan-pr-qty-unit-wrap"><select class="pr-unit kan-custom-select-source" onchange="recalcPrTotals()">' + buildUnitOptionsHtml(unit) + '</select></div>' +
            '</div></td>' +
            '<td><input type="number" class="kan-pr-cell-input pr-price" style="text-align:right;" value="' + Number(price).toFixed(2) + '" min="0" step="0.01" oninput="recalcPrTotals()"></td>' +
            '<td><input type="number" class="kan-pr-cell-input pr-disc" style="text-align:right;" value="' + Number(disc).toFixed(2) + '" min="0" max="100" step="0.01" oninput="recalcPrTotals()"></td>' +
            '<td><select class="kan-pr-cell-input pr-tax kan-custom-select-source" onchange="recalcPrTotals()">' + buildTaxOptionsHtml(tax) + '</select></td>' +
            '<td class="pr-line-amt" style="text-align:right;font-weight:700;color:#0F172A;">0.00</td>' +
            '<td style="text-align:center;"><button type="button" class="kan-pr-del-btn" onclick="removePrItemRow(this)"><i class="bi bi-trash"></i></button></td>';
        tbody.appendChild(tr);
        if (typeof window.initKanCustomSelects === 'function') window.initKanCustomSelects(tr);
        recalcPrTotals();
    };

    window.onPrProductInput = function(inp) {
        var tr = inp.closest('tr');
        var val = (inp.value || '').trim();
        var thumb = tr.querySelector('.kan-pr-prod-thumb');
        if (thumb) thumb.textContent = (val || 'PR').substring(0, 2).toUpperCase();
        var matched = null;
        Object.keys(productsMap).forEach(function(k) {
            if (productsMap[k].name && productsMap[k].name.toLowerCase() === val.toLowerCase()) {
                matched = productsMap[k];
            }
        });
        if (matched && tr) {
            tr.querySelector('.pr-prod-id-input').value = matched.id;
            tr.querySelector('.pr-hsn').value = matched.sku || '';
            tr.querySelector('.pr-price').value = Number(matched.price || 0).toFixed(2);
            var taxSel = tr.querySelector('.pr-tax');
            if (taxSel) {
                taxSel.value = String(parseFloat(matched.tax || 5));
                if (typeof window.initKanCustomSelects === 'function') window.initKanCustomSelects(tr);
            }
        }
        recalcPrTotals();
    };

    window.removePrItemRow = function(btn) {
        var rows = document.querySelectorAll('#prItemsBody .pr-item-row');
        if (rows.length <= 1) {
            if (typeof window.showCompactToast === 'function') {
                window.showCompactToast('Cannot Remove', 'At least one received item is required.', 'warning');
            } else if (typeof toastr !== 'undefined') {
                toastr.warning('At least one received item is required.');
            }
            return;
        }
        var tr = btn.closest('tr');
        if (tr) tr.remove();
        recalcPrTotals();
    };

    window.recalcPrTotals = function() {
        var rows = document.querySelectorAll('#prItemsBody .pr-item-row');
        var sub = 0, discTotal = 0, taxTotal = 0;
        rows.forEach(function(tr, idx) {
            tr.querySelector('.pr-idx').textContent = idx + 1;
            var q = parseFloat(tr.querySelector('.pr-qty').value) || 0;
            var p = parseFloat(tr.querySelector('.pr-price').value) || 0;
            var d = parseFloat(tr.querySelector('.pr-disc').value) || 0;
            var t = parseFloat(tr.querySelector('.pr-tax').value) || 0;
            var base = q * p;
            var dAmt = base * (d / 100);
            var taxable = base - dAmt;
            var tAmt = taxable * (t / 100);
            sub += base;
            discTotal += dAmt;
            taxTotal += tAmt;
            tr.querySelector('.pr-line-amt').textContent = taxable.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        });
        var grand = (sub - discTotal) + taxTotal;
        var fmt = function(n) { return '₹ ' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };
        document.getElementById('prSumSub').textContent = fmt(sub);
        document.getElementById('prSumDisc').textContent = fmt(discTotal);
        document.getElementById('prSumTax').textContent = fmt(taxTotal);
        document.getElementById('prSumTotal').textContent = fmt(grand);
        document.getElementById('pvPrSub').textContent = fmt(sub);
        document.getElementById('pvPrDisc').textContent = fmt(discTotal);
        document.getElementById('pvPrTax').textContent = fmt(taxTotal);
        document.getElementById('pvPrTotal').textContent = fmt(grand);
        renderPrPreview();
    };

    window.renderPrPreview = function() {
        document.getElementById('pvPrNo').textContent = document.getElementById('prNumberInput').value || '—';
        document.getElementById('pvPrDate').textContent = document.getElementById('prDateInput').value || '—';
        document.getElementById('pvPoRef').textContent = document.getElementById('prPoRefInput').value || '—';
        document.getElementById('pvWarehouse').textContent = document.getElementById('prWarehouseSelect').value || 'Main Warehouse';
        var sid = document.getElementById('prSupplierSelect').value;
        var v = suppliersMap[sid];
        document.getElementById('pvVendorName').textContent = v ? v.name : '—';
        document.getElementById('pvVendorAddr').textContent = v ? (v.address || '—') : '—';

        var pvBody = document.getElementById('pvPrItemsBody');
        var rows = document.querySelectorAll('#prItemsBody .pr-item-row');
        if (!rows.length) {
            pvBody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:#94A3B8;padding:10px;">No items added</td></tr>';
            return;
        }
        var html = '';
        rows.forEach(function(tr, idx) {
            var nameInput = tr.querySelector('.pr-prod-name-input');
            var pname = (nameInput && nameInput.value.trim()) ? nameInput.value.trim() : 'Item';
            var q = tr.querySelector('.pr-qty').value || '0';
            var r = (parseFloat(tr.querySelector('.pr-price').value) || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            var amt = tr.querySelector('.pr-line-amt').textContent || '0.00';
            html += '<tr><td style="text-align:center;">' + (idx + 1) + '</td><td>' + pname.replace(/</g, '&lt;') + '</td><td style="text-align:right;">' + q + '</td><td style="text-align:right;">' + r + '</td><td style="text-align:right;font-weight:600;">' + amt + '</td></tr>';
        });
        pvBody.innerHTML = html;
    };

    window.submitPurchaseReceipt = function(isDraft) {
        var supplierId = document.getElementById('prSupplierSelect').value;
        if (!supplierId) {
            if (typeof toastr !== 'undefined') toastr.error('Please select a Vendor.');
            return;
        }
        var items = [];
        document.querySelectorAll('#prItemsBody .pr-item-row').forEach(function(tr) {
            var prodName = (tr.querySelector('.pr-prod-name-input').value || '').trim();
            if (!prodName) return;
            var prodId = parseInt(tr.querySelector('.pr-prod-id-input').value || '0', 10) || 0;
            items.push({
                product_sku_id: prodId,
                product_name: prodName,
                description: tr.querySelector('.pr-desc').value,
                hsn_sac: tr.querySelector('.pr-hsn').value,
                quantity: parseFloat(tr.querySelector('.pr-qty').value) || 1,
                unit: tr.querySelector('.pr-unit').value || 'Pcs',
                price: parseFloat(tr.querySelector('.pr-price').value) || 0,
                discount: parseFloat(tr.querySelector('.pr-disc').value) || 0,
                tax: parseFloat(tr.querySelector('.pr-tax').value) || 0
            });
        });
        if (!items.length) {
            if (typeof toastr !== 'undefined') toastr.error('Please add at least one product.');
            return;
        }

        var url = isEdit ? ('{{ url("purchase/receipts") }}/' + editId) : '{{ route("purchase_receipt.store") }}';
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
                invoice_no: document.getElementById('prNumberInput').value,
                ref_no: document.getElementById('prPoRefInput').value,
                date: document.getElementById('prDateInput').value,
                warehouse_name: document.getElementById('prWarehouseSelect').value,
                received_by: document.getElementById('prReceiverSelect').value,
                contact_person: document.getElementById('prContactPerson').value,
                vendor_gstin: document.getElementById('prVendorGstin').value,
                shipping_address: document.getElementById('prShippingAddress').value,
                notes: document.getElementById('prRemarks').value,
                terms_conditions: document.getElementById('prTermsConditions').value,
                is_draft: isDraft,
                items: items
            })
        }).then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.success) {
                if (typeof toastr !== 'undefined') toastr.success(data.message);
                window.location.href = data.redirect || '{{ route("purchase_receipt.index") }}';
            } else {
                if (typeof toastr !== 'undefined') toastr.error((data && data.message) || 'Failed to save Purchase Receipt.');
            }
        });
    };

    if (initialItems && initialItems.length) {
        initialItems.forEach(function(it) { addPrItemRow(it); });
    } else {
        addPrItemRow();
    }
    onPrVendorChange();
})();
</script>
@endsection
