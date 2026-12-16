@extends('backEnd.master')

@section('mainContent')
@php
    $qtRecordsJson = $quotations->mapWithKeys(function ($qt) {
        $meta = is_array($qt->meta ?? null) ? $qt->meta : [];
        return [$qt->id => [
            'id' => $qt->id,
            'invoice_no' => $qt->invoice_no,
            'customer_id' => $qt->customer_id,
            'display_customer' => $qt->display_customer,
            'date' => $qt->date ? \Carbon\Carbon::parse($qt->date)->format('Y-m-d') : date('Y-m-d'),
            'valid_till' => $qt->valid_till ? \Carbon\Carbon::parse($qt->valid_till)->format('Y-m-d') : date('Y-m-d', strtotime('+30 days')),
            'sales_person_id' => $qt->user_id ?? '',
            'sales_person_name' => $qt->sales_person_name ?: 'Admin',
            'payment_terms' => $qt->payment_terms ?? 'Net 30 Days',
            'shipping_method' => $meta['shipping_method'] ?? 'Courier',
            'quotation_type' => $meta['quotation_type'] ?? 'Standard',
            'terms_html' => $meta['terms_html'] ?? '',
            'extra_notes' => $meta['extra_notes'] ?? '',
            'remarks' => $qt->notes ?? '',
            'is_draft' => (int) $qt->is_draft,
            'status' => (int) $qt->status,
            'status_label' => $qt->status_label,
            'status_class' => $qt->status_class,
            'payable_amount' => (float) $qt->payable_amount,
            'items' => $qt->items ?? [],
        ]];
    });
@endphp
<style>
.kan-qt-page { padding: 10px 18px 14px 18px; }
.kan-qt-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; flex-wrap: wrap; }
.kan-qt-header-left { display: flex; align-items: center; gap: 10px; }
.kan-qt-back-btn { width: 32px; height: 32px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #334155 !important; display: inline-flex; align-items: center; justify-content: center; text-decoration: none !important; font-size: 14px; cursor: pointer; }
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
.kan-qt-items-table .qt-hsn-input { border-color: transparent !important; background: transparent !important; padding: 0 2px !important; transition: border-color 0.15s ease, background 0.15s ease; }
.kan-qt-items-table .qt-desc-input:hover,
.kan-qt-items-table .qt-hsn-input:hover { border-color: #CBD5E1 !important; background: #FFFFFF !important; }
.kan-qt-items-table .qt-desc-input:focus,
.kan-qt-items-table .qt-hsn-input:focus { border-color: #2563EB !important; background: #FFFFFF !important; }
.kan-qt-items-table .kan-select-btn { height: 26px !important; min-height: 26px !important; max-height: 26px !important; border-radius: 5px !important; border: 1px solid #CBD5E1 !important; font-size: 10.5px !important; padding: 0 6px !important; }
.qt-num-input { text-align: right; }
.kan-qt-qty-wrap { display: flex; align-items: center; border: 1px solid #CBD5E1; border-radius: 5px; overflow: visible !important; height: 26px; background: #FFFFFF; position: relative; }
.kan-qt-qty-num { width: 34px; border: none !important; border-radius: 5px 0 0 5px !important; outline: none; padding: 0 2px !important; font-size: 10.5px !important; text-align: center; height: 24px !important; color: #0F172A; }
.kan-qt-qty-unit-wrap { flex: 1; min-width: 44px; position: relative; }
.kan-qt-qty-unit-wrap .kan-select-btn { height: 24px !important; min-height: 24px !important; max-height: 24px !important; border: none !important; border-left: 1px solid #E2E8F0 !important; border-radius: 0 5px 5px 0 !important; background: #F8FAFC !important; font-size: 10px !important; padding: 0 4px !important; }
.qt-amt-cell { text-align: right; font-weight: 700 !important; color: #0F172A !important; white-space: nowrap; }
.kan-qt-del-btn { width: 26px; height: 26px; border-radius: 6px; border: none; background: transparent; color: #EF4444; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
.kan-qt-notes-toggle-wrap { margin-top: 8px; }
.kan-qt-notes-toggle { border: none; background: transparent; padding: 0; font-size: 12px; font-weight: 600; color: #2563EB; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; }
.kan-qt-bottom-grid { display: grid; grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.2fr); gap: 10px; align-items: stretch; }
.kan-qt-bottom-grid > .kan-qt-card { display: flex; flex-direction: column; height: 100%; }
.kan-qt-editor-wrap { border: 1px solid #CBD5E1; border-radius: 8px; overflow: hidden; flex: 1; display: flex; flex-direction: column; }
.kan-qt-editor-toolbar { display: flex; align-items: center; gap: 4px; padding: 4px 8px; background: #F8FAFC; border-bottom: 1px solid #E2E8F0; }
.kan-qt-editor-toolbar button { width: 22px; height: 22px; border: none; background: transparent; border-radius: 4px; color: #334155; font-size: 11.5px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
.kan-qt-editor-toolbar .sep { width: 1px; height: 13px; background: #CBD5E1; margin: 0 3px; }
.kan-qt-editor-body { padding: 7px 10px; min-height: 68px; flex: 1; font-size: 11.5px; line-height: 1.45; color: #1E293B; outline: none; }
.kan-qt-add-top { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) auto; gap: 10px; margin-bottom: 8px; align-items: start; }
.kan-qt-radio-group { display: flex; flex-direction: column; gap: 4px; padding-top: 2px; }
.kan-qt-radio { display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; color: #1E293B; cursor: pointer; margin: 0; }
.kan-qt-textarea { width: 100%; height: 50px; min-height: 50px; border: 1px solid #CBD5E1; border-radius: 7px; padding: 6px 9px; font-size: 11.5px; color: #0F172A; resize: none; outline: none; box-sizing: border-box; font-family: inherit; }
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
<div class="kan-customer-container" id="quotationsListView">
    <style>
        #quotationsTable {
            width: 100% !important;
            min-width: 0 !important;
            table-layout: fixed !important;
        }
        #quotationsTable th, #quotationsTable td {
            padding: 8px 8px !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        #quotationsTable th:nth-child(1), #quotationsTable td:nth-child(1) { width: 38px !important; }
        #quotationsTable th:nth-child(2), #quotationsTable td:nth-child(2) { width: 14% !important; }
        #quotationsTable th:nth-child(3), #quotationsTable td:nth-child(3) { width: 19% !important; }
        #quotationsTable th:nth-child(4), #quotationsTable td:nth-child(4) { width: 11% !important; }
        #quotationsTable th:nth-child(5), #quotationsTable td:nth-child(5) { width: 11% !important; }
        #quotationsTable th:nth-child(6), #quotationsTable td:nth-child(6) { width: 13% !important; }
        #quotationsTable th:nth-child(7), #quotationsTable td:nth-child(7) { width: 12% !important; }
        #quotationsTable th:nth-child(8), #quotationsTable td:nth-child(8) { width: 10% !important; }
        #quotationsTable th:nth-child(9), #quotationsTable td:nth-child(9) { width: 52px !important; min-width: 52px !important; max-width: 52px !important; overflow: visible !important; }

        .kan-qt-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.3;
        }
        .kan-qt-badge.st-sent     { background: #EFF6FF; color: #2563EB; }
        .kan-qt-badge.st-accepted { background: #ECFDF5; color: #059669; }
        .kan-qt-badge.st-draft    { background: #F1F5F9; color: #475569; }
        .kan-qt-badge.st-expired  { background: #FEF2F2; color: #DC2626; }

        #quotationsListView .kan-cust-filter-bar {
            position: relative !important;
            z-index: 120 !important;
        }
        #quotationsListView .kan-filter-dropdown-wrap.open {
            z-index: 9999 !important;
        }
        #quotationsListView .kan-filter-dropdown-menu {
            background: #FFFFFF !important;
            z-index: 99999 !important;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12) !important;
        }
    </style>

    <!-- 1. PAGE HEADER -->
    <div class="kan-cust-header">
        <div class="kan-cust-header-left">
            <a href="{{ route('sale.dashboard') }}" class="kan-cust-back-btn" title="Back to Sales Dashboard">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-cust-title">Quotations</h1>
                <p class="kan-cust-subtitle">Prepare, send and manage customer quotations and convert to sales orders</p>
            </div>
        </div>
        <div class="kan-cust-header-actions">
            <a href="{{ url('sale/quotations-export') }}" class="kan-btn-outline-action" title="Export Quotations to CSV" target="_self" download>
                <i class="bi bi-download"></i> Export
            </a>
            <a href="javascript:void(0)" onclick="openQtForm('create')" class="kan-btn-primary-action">
                <i class="bi bi-plus-lg"></i> Create Quotation <i class="bi bi-chevron-right" style="font-size: 10px; margin-left: 2px;"></i>
            </a>
        </div>
    </div>

    <!-- 2. 4 TOP METRIC SUMMARY CARDS -->
    <div class="kan-cust-metrics-grid">
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-blue">
                    <i class="bi bi-file-earmark-text" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Quotations</span>
                    <span class="kan-cust-metric-value">{{ $kpis['total_quotations'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 11.4%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="qtBlueSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#qtBlueSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-green">
                    <span style="font-size: 20px; font-weight: 700; color: #FFFFFF; line-height: 1;">₹</span>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Quoted Value</span>
                    <span class="kan-cust-metric-value">{{ $kpis['total_value'] ?? '₹ 0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 15.8%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="qtGreenSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#qtGreenSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-purple">
                    <i class="bi bi-send-check" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Sent / Accepted</span>
                    <span class="kan-cust-metric-value">{{ $kpis['sent_accepted'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 9.6%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="qtPurpleSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#qtPurpleSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-orange">
                    <i class="bi bi-pencil-square" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Draft Quotations</span>
                    <span class="kan-cust-metric-value">{{ $kpis['drafts_count'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend" style="color: #F97316; font-size: 11px; font-weight: 600;"><i class="bi bi-arrow-up-short"></i> 3.2%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="qtOrangeSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#F97316" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#F97316" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#qtOrangeSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <!-- 3. SEARCH & FILTER BAR -->
    <div class="kan-cust-filter-bar">
        <div class="kan-cust-filter-left">
            <div class="kan-cust-search-box" style="position: relative;">
                <i class="bi bi-search kan-cust-search-icon"></i>
                <input type="text" id="qtSearchInput" class="kan-cust-search-input" placeholder="Search by quotation no, customer, sales person..." autocomplete="off">
                <button type="button" id="qtSearchClearBtn" class="kan-search-clear-btn" onclick="clearQtSearch()" title="Clear search" style="display: none;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Status Dropdown -->
            <div class="kan-filter-dropdown-wrap" id="qtDdWrapStatus">
                <input type="hidden" id="filterQtStatus" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleQtDropdown('qtDdWrapStatus', event)">
                    <span id="qtDdLabelStatus">All Status</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectQtOption('Status', '', 'All Status', this)">
                        <span>All Status</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectQtOption('Status', 'Sent', 'Sent', this)">
                        <span>Sent</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectQtOption('Status', 'Accepted', 'Accepted', this)">
                        <span>Accepted</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectQtOption('Status', 'Draft', 'Draft', this)">
                        <span>Draft</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectQtOption('Status', 'Expired', 'Expired', this)">
                        <span>Expired</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                </div>
            </div>

            <!-- Customer Dropdown -->
            <div class="kan-filter-dropdown-wrap" id="qtDdWrapCustomer">
                <input type="hidden" id="filterQtCustomer" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleQtDropdown('qtDdWrapCustomer', event)">
                    <span id="qtDdLabelCustomer">All Customers</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectQtOption('Customer', '', 'All Customers', this)">
                        <span>All Customers</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @foreach($customers as $cust)
                    <div class="kan-filter-dropdown-item" data-val="{{ $cust->name }}" onclick="selectQtOption('Customer', this.dataset.val, this.dataset.val, this)">
                        <span>{{ $cust->name }}</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Dynamic Date Picker Field (Exact match to Invoices & Sales Orders) -->
            <div class="kan-date-filter-box" id="qtDateFilterBox" style="display: inline-flex; align-items: center; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 8px; height: 32px; gap: 6px; box-sizing: border-box;">
                <i class="bi bi-calendar3" style="font-size: 11px; color: #64748B;"></i>
                <input type="date" id="filterQtDateInput" class="kan-filter-date-input" style="border: none; outline: none; background: transparent; font-size: 11px; font-weight: 500; color: #334155; cursor: pointer; padding: 0; font-family: inherit; width: 110px;" onchange="applyQtFilters(true)" title="Filter by quotation date">
                <button type="button" id="clearQtDateBtn" onclick="clearQtDateInput()" style="display: none; border: none; background: transparent; color: #94A3B8; cursor: pointer; padding: 0; font-size: 13px; line-height: 1;" title="Clear date">&times;</button>
            </div>
        </div>

        <div class="kan-cust-filter-right">
            <button type="button" class="kan-cust-clear-btn" onclick="clearQtFilters()">
                <i class="bi bi-arrow-counterclockwise"></i> Clear Filters
            </button>
        </div>
    </div>

    <!-- 4. QUOTATIONS DATA TABLE -->
    <div class="kan-cust-table-card">
        <div class="kan-cust-table-wrap">
            <table class="kan-cust-table" id="quotationsTable">
                <thead>
                    <tr>
                        <th style="width: 36px; min-width: 36px; max-width: 36px; text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox" id="selectAllQtCheckbox">
                        </th>
                        <th class="sortable" onclick="sortQuotationsTable(1, 'text')" style="cursor: pointer;">Quotation No. <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th class="sortable" onclick="sortQuotationsTable(2, 'text')" style="cursor: pointer;">Customer <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th class="sortable" onclick="sortQuotationsTable(3, 'date')" style="cursor: pointer;">Quotation Date <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th class="sortable" onclick="sortQuotationsTable(4, 'date')" style="cursor: pointer;">Valid Till <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th>Sales Person</th>
                        <th class="sortable" onclick="sortQuotationsTable(6, 'num')" style="text-align: right; cursor: pointer;">Amount <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th>Status</th>
                        <th class="col-actions" style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="qtTableBody">
                    @foreach($quotations as $qt)
                    <tr class="qt-data-row"
                        data-id="{{ $qt->id }}"
                        data-search="{{ strtolower(($qt->invoice_no ?? '') . ' ' . $qt->display_customer . ' ' . ($qt->sales_person_name ?? '')) }}"
                        data-status="{{ $qt->status_label }}"
                        data-customer="{{ $qt->display_customer }}"
                        data-date="{{ $qt->date }}">
                        <td style="text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox qt-row-checkbox" value="{{ $qt->id }}">
                        </td>
                        <td>
                            <a href="javascript:void(0)" onclick="openQtForm('edit', {{ $qt->id }})" style="font-weight: 600; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="bi bi-file-earmark-text" style="font-size: 13px;"></i>
                                {{ $qt->invoice_no }}
                            </a>
                        </td>
                        <td style="font-weight: 500; color: #0F172A;">{{ $qt->display_customer }}</td>
                        <td style="color: #475569;">{{ \Carbon\Carbon::parse($qt->date)->format('M d, Y') }}</td>
                        <td style="color: #475569;">{{ \Carbon\Carbon::parse($qt->valid_till)->format('M d, Y') }}</td>
                        <td style="color: #334155;">{{ $qt->sales_person_name ?: 'Admin' }}</td>
                        <td style="text-align: right; font-weight: 600; color: #0F172A;">₹ {{ number_format((float)$qt->payable_amount, 2) }}</td>
                        <td>
                            <span class="kan-qt-badge st-{{ $qt->status_class }}">{{ $qt->status_label }}</span>
                        </td>
                        <td class="col-actions" style="text-align: center;">
                            <div class="kan-dropdown-wrap">
                                <button type="button" class="kan-action-btn" onclick="toggleQtActionMenu(this, event)" title="Actions">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <div class="kan-dropdown-menu">
                                    <a href="javascript:void(0)" class="kan-dropdown-item" onclick="closeAllQtActionMenus(); openQtForm('edit', {{ $qt->id }})">
                                        <i class="bi bi-eye"></i> View Quotation
                                    </a>
                                    <a href="javascript:void(0)" class="kan-dropdown-item" onclick="closeAllQtActionMenus(); openQtForm('edit', {{ $qt->id }})">
                                        <i class="bi bi-pencil-square"></i> Edit Quotation
                                    </a>
                                    <a href="javascript:void(0)" class="kan-dropdown-item" data-id="{{ $qt->id }}" data-qt-no="{{ $qt->invoice_no }}" onclick="convertQuotationToOrder(this)">
                                        <i class="bi bi-arrow-right-circle"></i> Convert to Order
                                    </a>
                                    <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                                    <a href="javascript:void(0)" class="kan-dropdown-item danger" data-id="{{ $qt->id }}" data-qt-no="{{ $qt->invoice_no }}" onclick="deleteQuotation(this)">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="kan-cust-table-footer" id="qtTableFooter">
            <div class="kan-cust-footer-info" id="qtPaginationInfo">
                Showing {{ $quotations->count() }} of {{ $quotations->count() }} quotations
            </div>
            <div class="kan-cust-pagination" id="qtPaginationControls"></div>
        </div>
    </div>
</div>

<!-- INLINE 0ms SPA QUOTATION CREATE / EDIT FORM -->
<div class="kan-qt-page" id="quotationFormView" style="display: none;">
    <div class="kan-qt-header">
        <div class="kan-qt-header-left">
            <button type="button" class="kan-qt-back-btn" onclick="closeQtForm()" title="Back to Quotations">
                <i class="bi bi-arrow-left"></i>
            </button>
            <div>
                <h1 class="kan-qt-title" id="qtFormHeading">Create Quotation</h1>
                <p class="kan-qt-subtitle">Prepare a professional quotation for your customer</p>
            </div>
        </div>
        <div class="kan-qt-header-actions">
            <button type="button" class="kan-qt-btn-outline" id="qtSaveDraftBtn" onclick="submitQuotation(1, 0)">
                <i class="bi bi-file-earmark-check"></i> Save Draft
            </button>
            <button type="button" class="kan-qt-btn-outline" onclick="openQtPreviewModal()">
                <i class="bi bi-eye"></i> Preview
            </button>
            <div class="kan-qt-split-btn">
                <button type="button" class="kan-qt-btn-primary" id="qtSubmitBtn" onclick="submitQuotation(0, 1)">
                    <i class="bi bi-send"></i> Send Quotation
                </button>
                <button type="button" class="kan-qt-btn-primary-caret" onclick="toggleQtSendMenu(event)" title="More save options">
                    <i class="bi bi-chevron-down"></i>
                </button>
                <div class="kan-qt-send-menu" id="qtSendMenu" style="display: none;">
                    <button type="button" onclick="submitQuotation(0, 1)"><i class="bi bi-send"></i> Save &amp; Mark Sent</button>
                    <button type="button" onclick="submitQuotation(0, 2)"><i class="bi bi-check2-circle"></i> Save &amp; Mark Accepted</button>
                </div>
            </div>
        </div>
    </div>

    <div class="kan-qt-workspace">
        <div class="kan-qt-left-col">
            <div class="kan-qt-top-grid">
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
                                        data-gstin="{{ $c->tax_number ?: '27ABCDE1234F1Z5' }}">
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
                                <div class="kan-qt-static-text" id="qtCustomerAddress">-</div>
                            </div>
                            <div class="kan-qt-field">
                                <label class="kan-qt-label">GSTIN</label>
                                <div class="kan-qt-static-text kan-qt-gstin-text" id="qtCustomerGstin">-</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="kan-qt-card">
                    <h2 class="kan-qt-card-title">Quotation Details</h2>
                    <div class="kan-qt-details-2x2">
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Quotation No. <span class="req">*</span></label>
                            <input type="text" id="qtNumberInput" class="kan-qt-control kan-qt-readonly" value="{{ $nextQuotationNo }}" readonly>
                        </div>
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Quotation Date <span class="req">*</span></label>
                            <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openQtDatePicker('qtDateInput')">
                                <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 9px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 6px; box-sizing: border-box;">
                                    <i class="bi bi-calendar3" style="font-size: 12px; color: #475569; flex-shrink: 0;"></i>
                                    <span id="qtDateDisplay" style="font-size: 11.5px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ \Carbon\Carbon::now()->format('M d, Y') }}</span>
                                </div>
                                <input type="date" id="qtDateInput" value="{{ date('Y-m-d') }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncQtDateDisplay(this, 'qtDateDisplay'); updateQtLivePreview();" onclick="openQtDatePicker('qtDateInput')">
                            </div>
                        </div>
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Valid Till <span class="req">*</span></label>
                            <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openQtDatePicker('qtValidTillInput')">
                                <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 9px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 6px; box-sizing: border-box;">
                                    <i class="bi bi-calendar3" style="font-size: 12px; color: #475569; flex-shrink: 0;"></i>
                                    <span id="qtValidTillDisplay" style="font-size: 11.5px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ \Carbon\Carbon::now()->addDays(30)->format('M d, Y') }}</span>
                                </div>
                                <input type="date" id="qtValidTillInput" value="{{ date('Y-m-d', strtotime('+30 days')) }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncQtDateDisplay(this, 'qtValidTillDisplay'); updateQtLivePreview();" onclick="openQtDatePicker('qtValidTillInput')">
                            </div>
                        </div>
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Sales Person</label>
                            <div class="kan-qt-select-wrap has-left-icon">
                                <i class="bi bi-person kan-qt-field-icon"></i>
                                <select id="qtSalesPersonId" class="kan-qt-control has-icon kan-custom-select-source">
                                    @foreach($salesPersons as $sp)
                                    <option value="{{ $sp->id }}">{{ $sp->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kan-qt-card">
                <div class="kan-qt-items-head">
                    <h2 class="kan-qt-card-title" style="margin-bottom: 0 !important;">Quotation Items</h2>
                    <div class="kan-qt-items-actions">
                        <button type="button" class="kan-qt-btn-primary-sm" onclick="addQtItemRow(null, true)">
                            <i class="bi bi-plus-lg"></i> Add Product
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
                    <div id="qtExtraNotesBox" style="display: none; margin-top: 8px;">
                        <textarea id="qtExtraNotesInput" class="kan-qt-textarea" rows="2" placeholder="Optional internal or customer notes..."></textarea>
                    </div>
                </div>
            </div>

            <div class="kan-qt-bottom-grid">
                <div class="kan-qt-card">
                    <h2 class="kan-qt-card-title">Terms &amp; Conditions</h2>
                    <div class="kan-qt-editor-wrap">
                        <div class="kan-qt-editor-toolbar">
                            <button type="button" onmousedown="event.preventDefault(); document.execCommand('bold')" title="Bold"><b>B</b></button>
                            <button type="button" onmousedown="event.preventDefault(); document.execCommand('italic')" title="Italic"><i>I</i></button>
                            <button type="button" onmousedown="event.preventDefault(); document.execCommand('underline')" title="Underline"><u>U</u></button>
                            <span class="sep"></span>
                            <button type="button" onmousedown="event.preventDefault(); document.execCommand('insertUnorderedList')" title="Bullet List"><i class="bi bi-list-ul"></i></button>
                            <button type="button" onmousedown="event.preventDefault(); document.execCommand('insertOrderedList')" title="Numbered List"><i class="bi bi-list-ol"></i></button>
                        </div>
                        <div id="qtTermsEditor" class="kan-qt-editor-body" contenteditable="true">1. Payment Terms: 50% Advance, 50% against delivery.<br>2. Delivery: Within 7-10 working days.<br>3. This quotation is valid for 30 days from the date of issue.</div>
                    </div>
                </div>

                <div class="kan-qt-card">
                    <h2 class="kan-qt-card-title">Additional Information</h2>
                    <div class="kan-qt-add-top">
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Payment Terms</label>
                            <select id="qtPaymentTerms" class="kan-qt-control kan-custom-select-source">
                                @foreach(['Net 30 Days', 'Net 15 Days', 'Due on Receipt', '50% Advance', 'Net 45 Days'] as $pt)
                                <option value="{{ $pt }}">{{ $pt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Shipping Method</label>
                            <select id="qtShippingMethod" class="kan-qt-control kan-custom-select-source">
                                @foreach(['Courier', 'Standard Freight', 'Express Air', 'Self Pickup'] as $sm)
                                <option value="{{ $sm }}">{{ $sm }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="kan-qt-field">
                            <label class="kan-qt-label">Quotation Type</label>
                            <div class="kan-qt-radio-group">
                                <label class="kan-qt-radio"><input type="radio" name="qt_type_radio" value="Standard" checked><span>Standard</span></label>
                                <label class="kan-qt-radio"><input type="radio" name="qt_type_radio" value="Customized"><span>Customized</span></label>
                            </div>
                        </div>
                    </div>
                    <div class="kan-qt-field">
                        <label class="kan-qt-label">Remarks</label>
                        <textarea id="qtRemarks" class="kan-qt-textarea" oninput="updateQtLivePreview()" placeholder="Thank you for your business!">Thank you for your business!</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="kan-qt-preview-col">
            <div class="kan-qt-card kan-qt-preview-card">
                <div class="kan-qt-preview-tabs">
                    <button type="button" class="kan-qt-tab active" id="qtTabPreview"><i class="bi bi-eye"></i> Preview</button>
                    <button type="button" class="kan-qt-tab" id="qtTabPdf" onclick="printQuotationPdf()"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
                </div>
                <div class="kan-qt-doc-sheet" id="qtDocSheet">
                    <div class="kan-qt-doc-top">
                        <div class="kan-qt-doc-brand">
                            <img src="{{ asset('public/images/kan-logo-normal.png') }}" onerror="this.onerror=null; this.src='https://crm.kaninfos.com/images/kan_global_corporate_logo_normal_transparent.png';" alt="KAN Logo" style="height: 28px; width: auto; max-width: 120px; object-fit: contain; display: block;">
                        </div>
                        <div class="kan-qt-doc-title-box">
                            <div class="kan-qt-doc-heading">QUOTATION</div>
                            <div class="kan-qt-doc-no" id="pvDocNo">{{ $nextQuotationNo }}</div>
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
                            <div class="kan-qt-doc-strong" id="pvCustName">-</div>
                            <div class="kan-qt-doc-muted" id="pvCustAddr">-</div>
                        </div>
                    </div>
                    <div class="kan-qt-doc-dates">
                        <div>Quotation Date : <strong id="pvQuoteDate">-</strong></div>
                        <div>Valid Till : <strong id="pvValidTill">-</strong></div>
                    </div>
                    <table class="kan-qt-doc-table">
                        <thead><tr><th>#</th><th>Product</th><th>Qty</th><th style="text-align:right;">Rate (₹)</th><th style="text-align:right;">Amount (₹)</th></tr></thead>
                        <tbody id="pvItemsBody"></tbody>
                    </table>
                    <div class="kan-qt-doc-totals">
                        <div class="kan-qt-doc-tot-row"><span>Sub Total</span><strong id="pvSubTotal">₹ 0.00</strong></div>
                        <div class="kan-qt-doc-tot-row"><span>Discount</span><strong id="pvDiscount">-₹ 0.00</strong></div>
                        <div class="kan-qt-doc-tot-row"><span id="pvTaxLbl">Tax (5%)</span><strong id="pvTax">₹ 0.00</strong></div>
                        <div class="kan-qt-doc-tot-final"><span>Total Amount</span><span id="pvGrandTotal">₹ 0.00</span></div>
                    </div>
                    <div class="kan-qt-doc-footer">
                        <div class="kan-qt-doc-thanks" id="pvRemarks">Thank you for your business!</div>
                        <div class="kan-qt-doc-for">For KAN Industries Pvt. Ltd.</div>
                        <div class="kan-qt-doc-sign">Authorized Signatory</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="kan-qt-modal-backdrop" id="qtPreviewModal" style="display: none;" onclick="if(event.target === this) document.getElementById('qtPreviewModal').style.display='none'">
    <div class="kan-qt-modal">
        <div class="kan-qt-modal-head">
            <h3>Quotation Preview</h3>
            <button type="button" class="kan-qt-modal-close" onclick="document.getElementById('qtPreviewModal').style.display='none'">&times;</button>
        </div>
        <div class="kan-qt-modal-body" id="qtPreviewModalBody"></div>
        <div class="kan-qt-modal-foot">
            <button type="button" class="kan-qt-btn-outline" onclick="printQuotationPdf()"><i class="bi bi-printer"></i> Print / Save PDF</button>
            <button type="button" class="kan-qt-btn-primary" style="border-radius:8px;" onclick="document.getElementById('qtPreviewModal').style.display='none'">Close</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    var currentPage = 1;
    var pageSize = 10;
    var activeQtWrap = null;
    var activeQtMenu = null;

    var qtSortDir = {};
    window.sortQuotationsTable = function(colIdx, type) {
        var tbody = document.getElementById('qtTableBody');
        if (!tbody) return;
        var rows = Array.from(tbody.querySelectorAll('tr.qt-data-row'));
        qtSortDir[colIdx] = qtSortDir[colIdx] === 'asc' ? 'desc' : 'asc';
        var dir = qtSortDir[colIdx] === 'asc' ? 1 : -1;
        rows.sort(function(a, b) {
            var va = (a.children[colIdx] ? a.children[colIdx].innerText : '').trim();
            var vb = (b.children[colIdx] ? b.children[colIdx].innerText : '').trim();
            if (type === 'num') {
                var na = parseFloat(va.replace(/[^0-9.-]/g, '')) || 0;
                var nb = parseFloat(vb.replace(/[^0-9.-]/g, '')) || 0;
                return (na - nb) * dir;
            }
            if (type === 'date') {
                var da = Date.parse(va) || 0;
                var db = Date.parse(vb) || 0;
                return (da - db) * dir;
            }
            return va.localeCompare(vb, undefined, { numeric: true, sensitivity: 'base' }) * dir;
        });
        rows.forEach(function(r) { tbody.appendChild(r); });
        applyQtFilters(false);
    };

    function getRows() {
        return Array.from(document.querySelectorAll('#qtTableBody tr.qt-data-row'));
    }

    window.closeAllQtActionMenus = function() {
        if (activeQtMenu && activeQtWrap) {
            activeQtWrap.appendChild(activeQtMenu);
            activeQtMenu.style.removeProperty('display');
            activeQtMenu.style.removeProperty('position');
            activeQtMenu.style.removeProperty('top');
            activeQtMenu.style.removeProperty('bottom');
            activeQtMenu.style.removeProperty('left');
            activeQtMenu.style.removeProperty('right');
            activeQtMenu.style.removeProperty('z-index');
            activeQtMenu.style.removeProperty('flex-direction');
            activeQtWrap.classList.remove('open');
            activeQtWrap.classList.remove('dropup');
        }
        document.querySelectorAll('body > .kan-dropdown-menu').forEach(function(m) { m.remove(); });
        activeQtWrap = null;
        activeQtMenu = null;
    };

    window.toggleQtActionMenu = function(btn, e) {
        if (e) { e.stopPropagation(); e.preventDefault(); }
        var wrap = btn.closest('.kan-dropdown-wrap');
        if (!wrap) return;
        var menu = wrap.querySelector('.kan-dropdown-menu') || activeQtMenu;
        if (!menu) return;
        var wasOpen = wrap.classList.contains('open');
        closeAllQtActionMenus();
        if (!wasOpen) {
            activeQtWrap = wrap;
            activeQtMenu = menu;
            wrap.classList.add('open');
            document.body.appendChild(menu);
            menu.style.setProperty('display', 'flex', 'important');
            menu.style.setProperty('position', 'fixed', 'important');
            menu.style.setProperty('z-index', '99999999', 'important');
            menu.style.setProperty('flex-direction', 'column', 'important');
            var rect = btn.getBoundingClientRect();
            var menuHeight = menu.offsetHeight || 150;
            if ((window.innerHeight - rect.bottom) < (menuHeight + 16) && rect.top > menuHeight) {
                menu.style.setProperty('bottom', (window.innerHeight - rect.top + 6) + 'px', 'important');
                menu.style.setProperty('top', 'auto', 'important');
                wrap.classList.add('dropup');
            } else {
                menu.style.setProperty('top', (rect.bottom + 6) + 'px', 'important');
                menu.style.setProperty('bottom', 'auto', 'important');
                wrap.classList.remove('dropup');
            }
            menu.style.setProperty('right', Math.max(10, window.innerWidth - rect.right) + 'px', 'important');
            menu.style.setProperty('left', 'auto', 'important');
        }
    };

    window.toggleQtDropdown = function(wrapId, e) {
        if (e) e.stopPropagation();
        closeAllQtActionMenus();
        var wrap = document.getElementById(wrapId);
        if (!wrap) return;
        var wasOpen = wrap.classList.contains('open');
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) { w.classList.remove('open'); });
        if (!wasOpen) wrap.classList.add('open');
    };

    window.selectQtOption = function(field, val, label, itemEl) {
        var input = document.getElementById('filterQt' + field);
        var lbl = document.getElementById('qtDdLabel' + field);
        if (input) input.value = val;
        if (lbl) lbl.textContent = label;
        var wrap = itemEl ? itemEl.closest('.kan-filter-dropdown-wrap') : null;
        if (wrap) {
            wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(function(i) { i.classList.remove('selected'); });
            if (itemEl) itemEl.classList.add('selected');
            wrap.classList.remove('open');
        }
        applyQtFilters(true);
    };

    window.clearQtSearch = function() {
        var inp = document.getElementById('qtSearchInput');
        if (inp) inp.value = '';
        var clr = document.getElementById('qtSearchClearBtn');
        if (clr) clr.style.display = 'none';
        applyQtFilters(true);
    };

    window.clearQtDateInput = function() {
        var inp = document.getElementById('filterQtDateInput');
        if (inp) inp.value = '';
        var btn = document.getElementById('clearQtDateBtn');
        if (btn) btn.style.display = 'none';
        applyQtFilters(true);
    };

    window.clearQtFilters = function() {
        var s = document.getElementById('qtSearchInput');
        if (s) s.value = '';
        var sc = document.getElementById('qtSearchClearBtn');
        if (sc) sc.style.display = 'none';
        var d = document.getElementById('filterQtDateInput');
        if (d) d.value = '';
        var dc = document.getElementById('clearQtDateBtn');
        if (dc) dc.style.display = 'none';
        var st = document.getElementById('filterQtStatus');
        if (st) st.value = '';
        var stl = document.getElementById('qtDdLabelStatus');
        if (stl) stl.textContent = 'All Status';
        var cu = document.getElementById('filterQtCustomer');
        if (cu) cu.value = '';
        var cul = document.getElementById('qtDdLabelCustomer');
        if (cul) cul.textContent = 'All Customers';
        document.querySelectorAll('#quotationsListView .kan-filter-dropdown-menu').forEach(function(menu) {
            menu.querySelectorAll('.kan-filter-dropdown-item').forEach(function(it, i) { it.classList.toggle('selected', i === 0); });
        });
        applyQtFilters(true);
    };

    window.applyQtFilters = function(resetPage) {
        if (resetPage) currentPage = 1;
        var q = (document.getElementById('qtSearchInput')?.value || '').trim().toLowerCase();
        var st = document.getElementById('filterQtStatus')?.value || '';
        var cu = document.getElementById('filterQtCustomer')?.value || '';
        var dt = document.getElementById('filterQtDateInput')?.value || '';

        var clrSearch = document.getElementById('qtSearchClearBtn');
        if (clrSearch) clrSearch.style.display = q ? 'inline-flex' : 'none';
        var clrDate = document.getElementById('clearQtDateBtn');
        if (clrDate) clrDate.style.display = dt ? 'inline-block' : 'none';

        var matched = [];
        getRows().forEach(function(row) {
            var ok = (!q || (row.getAttribute('data-search') || '').includes(q)) &&
                     (!st || (row.getAttribute('data-status') || '') === st) &&
                     (!cu || (row.getAttribute('data-customer') || '') === cu) &&
                     (!dt || (row.getAttribute('data-date') || '') === dt);
            if (ok) matched.push(row);
            else row.style.display = 'none';
        });

        var totalMatched = matched.length;
        var totalPages = Math.max(1, Math.ceil(totalMatched / pageSize));
        if (currentPage > totalPages) currentPage = totalPages;
        var startIdx = (currentPage - 1) * pageSize;
        var endIdx = startIdx + pageSize;
        matched.forEach(function(row, idx) {
            row.style.display = (idx >= startIdx && idx < endIdx) ? '' : 'none';
        });

        if (typeof window.kanToggleEmptyTableRow === 'function') {
            window.kanToggleEmptyTableRow('qtTableBody', totalMatched, 'No quotations match your current search or filters.', 'clearQtFilters');
        }
        var info = document.getElementById('qtPaginationInfo');
        if (info) {
            info.textContent = totalMatched === 0
                ? 'Showing 0 quotations'
                : ('Showing ' + (startIdx + 1) + ' to ' + Math.min(endIdx, totalMatched) + ' of ' + totalMatched + ' quotations');
        }
    };

    window.convertQuotationToOrder = function(btn) {
        var id = btn && btn.dataset ? btn.dataset.id : null;
        var qtNo = btn && btn.dataset ? btn.dataset.qtNo : '';
        closeAllQtActionMenus();
        if (!id) return;
        fetch('{{ url("sale/quotations") }}/' + id + '/convert', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success) {
                try { sessionStorage.setItem('kan_so_pending_toast', JSON.stringify({ title: 'Converted to Sales Order', message: res.message, type: 'success' })); } catch(e) {}
                if (window.KanInstantRouter) {
                    window.KanInstantRouter.clearCache();
                    window.KanInstantRouter.navigate(res.redirect || '{{ url("sale/orders") }}');
                } else {
                    window.location.href = res.redirect || '{{ url("sale/orders") }}';
                }
            } else if (typeof window.showCompactToast === 'function') {
                window.showCompactToast('Convert Failed', res.message || 'Could not convert quotation.', 'error');
            }
        })
        .catch(function() {
            if (typeof window.showCompactToast === 'function') window.showCompactToast('Error', 'Could not convert quotation.', 'error');
        });
    };

    window.deleteQuotation = function(btn) {
        var id = btn && btn.dataset ? btn.dataset.id : null;
        var qtNo = btn && btn.dataset ? btn.dataset.qtNo : '';
        closeAllQtActionMenus();
        if (!id) return;
        if (!confirm('Delete quotation ' + qtNo + '?')) return;
        fetch('{{ url("sale/quotations") }}/' + id, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success) {
                var row = document.querySelector('#qtTableBody tr[data-id="' + id + '"]');
                if (row) row.remove();
                applyQtFilters(false);
                if (window.KanInstantRouter) window.KanInstantRouter.clearCache();
                if (typeof window.showCompactToast === 'function') {
                    window.showCompactToast('Quotation Deleted', 'Quotation ' + qtNo + ' deleted successfully.', 'success');
                }
            } else if (typeof window.showCompactToast === 'function') {
                window.showCompactToast('Delete Failed', res.message || 'Could not delete quotation.', 'error');
            }
        })
        .catch(function() {
            if (typeof window.showCompactToast === 'function') window.showCompactToast('Error', 'Error deleting quotation.', 'error');
        });
    };

    function initQuotationsIndex() {
        try {
            var pending = sessionStorage.getItem('kan_qt_pending_toast');
            if (pending) {
                sessionStorage.removeItem('kan_qt_pending_toast');
                var t = JSON.parse(pending);
                if (t && typeof window.showCompactToast === 'function') {
                    window.showCompactToast(t.title || 'Success', t.message || '', t.type || 'success');
                }
            }
        } catch (e) {}
        var searchInp = document.getElementById('qtSearchInput');
        if (searchInp) searchInp.addEventListener('input', function() { applyQtFilters(true); });
        var selAll = document.getElementById('selectAllQtCheckbox');
        if (selAll) {
            selAll.addEventListener('change', function() {
                document.querySelectorAll('.qt-row-checkbox').forEach(function(cb) {
                    if (cb.closest('tr').style.display !== 'none') cb.checked = selAll.checked;
                });
            });
        }
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.kan-dropdown-wrap') && !e.target.closest('.kan-dropdown-menu')) closeAllQtActionMenus();
            if (!e.target.closest('.kan-filter-dropdown-wrap')) {
                document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) { w.classList.remove('open'); });
            }
        });
        window.addEventListener('scroll', closeAllQtActionMenus, true);
        applyQtFilters(true);
    }

    // =========================================================================
    // 0ms INLINE SPA QUOTATION FORM CONTROLLER
    // =========================================================================
    var qtProductsCatalog = @json($products ?? []);
    var qtRecordsMap = @json($qtRecordsJson ?? (object)[]);
    var nextQuotationNoDefault = @json($nextQuotationNo ?? 'QT-2026-12-0001');
    var qtEditingId = null;
    var qtUnits = ['Pcs', 'Set', 'Box', 'Kg', 'Meter', 'Hrs'];
    var qtTaxes = [0, 5, 12, 18, 28];
    var qtSwatches = ['#7C2D12', '#1E3A8A', '#065F46', '#6B21A8', '#9A3412'];
    var qtDefaultTerms = "1. Payment Terms: 50% Advance, 50% against delivery.<br>2. Delivery: Within 7-10 working days.<br>3. This quotation is valid for 30 days from the date of issue.";

    function escQt(str) {
        return String(str == null ? '' : str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }
    function fmtQtNum(n) { return Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
    function fmtQtDate(val) {
        if (!val) return '-';
        var d = new Date(val + 'T00:00:00');
        if (isNaN(d.getTime())) return val;
        return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }
    function setQtSelectValue(selId, val) {
        var sel = document.getElementById(selId);
        if (!sel) return;
        sel.value = val;
        var wrap = sel.closest('.kan-select-wrap') || sel.parentElement;
        if (wrap && wrap.querySelector('.kan-select-btn-text')) {
            var opt = sel.options[sel.selectedIndex];
            if (opt) wrap.querySelector('.kan-select-btn-text').textContent = opt.text;
        }
    }
    window.openQtDatePicker = function(id) {
        var el = document.getElementById(id);
        if (!el) return;
        try { if (typeof el.showPicker === 'function') el.showPicker(); else el.focus(); } catch (e) { el.focus(); }
    };
    window.syncQtDateDisplay = function(inputEl, displayId) {
        var sp = document.getElementById(displayId);
        if (sp && inputEl) sp.textContent = fmtQtDate(inputEl.value);
    };
    window.toggleQtSendMenu = function(e) {
        if (e) e.stopPropagation();
        var m = document.getElementById('qtSendMenu');
        if (m) m.style.display = (m.style.display === 'flex') ? 'none' : 'flex';
    };
    window.toggleQtNotesBox = function() {
        var b = document.getElementById('qtExtraNotesBox');
        if (b) b.style.display = (b.style.display === 'none' || !b.style.display) ? 'block' : 'none';
    };

    window.openQtForm = function(mode, id) {
        var listView = document.getElementById('quotationsListView');
        var formView = document.getElementById('quotationFormView');
        if (!listView || !formView) return;
        listView.style.setProperty('display', 'none', 'important');
        formView.style.setProperty('display', 'block', 'important');
        window.scrollTo({ top: 0, left: 0, behavior: 'instant' });

        var tbody = document.getElementById('qtItemsBody');
        if (tbody) tbody.innerHTML = '';

        if (mode === 'edit' && id && qtRecordsMap[id]) {
            var rec = qtRecordsMap[id];
            qtEditingId = rec.id;
            document.getElementById('qtFormHeading').textContent = 'Edit Quotation';
            document.getElementById('qtSubmitBtn').innerHTML = '<i class="bi bi-send"></i> Update Quotation';
            document.getElementById('qtNumberInput').value = rec.invoice_no || nextQuotationNoDefault;
            document.getElementById('qtDateInput').value = rec.date || '{{ date("Y-m-d") }}';
            document.getElementById('qtDateDisplay').textContent = fmtQtDate(document.getElementById('qtDateInput').value);
            document.getElementById('qtValidTillInput').value = rec.valid_till || '{{ date("Y-m-d", strtotime("+30 days")) }}';
            document.getElementById('qtValidTillDisplay').textContent = fmtQtDate(document.getElementById('qtValidTillInput').value);
            setQtSelectValue('qtCustomerId', rec.customer_id);
            if (rec.sales_person_id) setQtSelectValue('qtSalesPersonId', rec.sales_person_id);
            setQtSelectValue('qtPaymentTerms', rec.payment_terms || 'Net 30 Days');
            setQtSelectValue('qtShippingMethod', rec.shipping_method || 'Courier');
            document.getElementById('qtTermsEditor').innerHTML = rec.terms_html || qtDefaultTerms;
            document.getElementById('qtRemarks').value = rec.remarks || 'Thank you for your business!';
            document.getElementById('qtExtraNotesInput').value = rec.extra_notes || '';
            document.getElementById('qtExtraNotesBox').style.display = rec.extra_notes ? 'block' : 'none';
            document.querySelectorAll('input[name="qt_type_radio"]').forEach(function(r) { r.checked = (r.value === (rec.quotation_type || 'Standard')); });
            if (rec.items && rec.items.length > 0) rec.items.forEach(function(it) { addQtItemRow(it, false); });
            else addQtItemRow(null, false);
        } else {
            qtEditingId = null;
            document.getElementById('qtFormHeading').textContent = 'Create Quotation';
            document.getElementById('qtSubmitBtn').innerHTML = '<i class="bi bi-send"></i> Send Quotation';
            document.getElementById('qtNumberInput').value = nextQuotationNoDefault;
            document.getElementById('qtDateInput').value = '{{ date("Y-m-d") }}';
            document.getElementById('qtDateDisplay').textContent = fmtQtDate('{{ date("Y-m-d") }}');
            document.getElementById('qtValidTillInput').value = '{{ date("Y-m-d", strtotime("+30 days")) }}';
            document.getElementById('qtValidTillDisplay').textContent = fmtQtDate('{{ date("Y-m-d", strtotime("+30 days")) }}');
            var firstC = document.getElementById('qtCustomerId').options[0];
            if (firstC) setQtSelectValue('qtCustomerId', firstC.value);
            setQtSelectValue('qtPaymentTerms', 'Net 30 Days');
            setQtSelectValue('qtShippingMethod', 'Courier');
            document.getElementById('qtTermsEditor').innerHTML = qtDefaultTerms;
            document.getElementById('qtRemarks').value = 'Thank you for your business!';
            document.getElementById('qtExtraNotesInput').value = '';
            document.getElementById('qtExtraNotesBox').style.display = 'none';
            addQtItemRow(null, false);
        }

        if (typeof window.initKanCustomSelects === 'function') window.initKanCustomSelects(formView);
        syncQtCustomerMeta();
        updateQtLivePreview();
    };

    window.closeQtForm = function() {
        document.getElementById('quotationFormView').style.setProperty('display', 'none', 'important');
        document.getElementById('quotationsListView').style.setProperty('display', 'block', 'important');
        window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
    };

    function syncQtCustomerMeta() {
        var sel = document.getElementById('qtCustomerId');
        var opt = sel && sel.selectedIndex >= 0 ? sel.options[sel.selectedIndex] : null;
        if (!opt) return;
        document.getElementById('qtCustomerAddress').textContent = opt.dataset.address || '-';
        document.getElementById('qtCustomerGstin').textContent = opt.dataset.gstin || '-';
        document.getElementById('pvCustName').textContent = opt.text.trim();
        document.getElementById('pvCustAddr').textContent = opt.dataset.address || '-';
    }

    window.addQtItemRow = function(itemData, showToast) {
        var tbody = document.getElementById('qtItemsBody');
        if (!tbody) return;
        var rowIndex = tbody.querySelectorAll('tr.qt-item-row').length;
        var defProd = qtProductsCatalog[0] || { id: 1, product_name: '', description: '', product_sku: '', price: 0, unit_name: 'Pcs' };
        var pid = itemData ? itemData.product_id : defProd.id;
        var prodName = itemData ? itemData.product_name : (rowIndex === 0 ? '' : (defProd.product_name || ''));
        var desc = itemData ? itemData.description : '';
        var hsn = itemData ? itemData.hsn_sac : '';
        var qty = itemData ? itemData.quantity : 1;
        var unit = itemData ? itemData.unit : 'Pcs';
        var price = itemData ? itemData.price : 0;
        var disc = itemData ? itemData.discount : 0;
        var tax = itemData ? itemData.tax : 5;
        var swatch = qtSwatches[rowIndex % qtSwatches.length];
        var initials = (prodName && prodName.trim() ? prodName.trim().substring(0, 2).toUpperCase() : 'PR');

        var uOpts = qtUnits.map(function(u) { return '<option value="' + u + '"' + (String(u).toLowerCase() === String(unit).toLowerCase() ? ' selected' : '') + '>' + u + '</option>'; }).join('');
        var tOpts = qtTaxes.map(function(t) { return '<option value="' + t + '"' + (Number(t) === Number(tax) ? ' selected' : '') + '>' + Number(t).toFixed(2) + '</option>'; }).join('');

        var tr = document.createElement('tr');
        tr.className = 'qt-item-row';
        tr.innerHTML =
            '<td class="qt-col-idx">' + (rowIndex + 1) + '</td>' +
            '<td><div class="kan-qt-prod-cell"><input type="hidden" class="qt-prod-id-input" value="' + pid + '"><span class="kan-qt-prod-thumb" style="background:' + swatch + ';">' + escQt(initials) + '</span><input type="text" class="kan-qt-cell-input qt-prod-name-input" value="' + escQt(prodName) + '" placeholder="Product name"></div></td>' +
            '<td><input type="text" class="kan-qt-cell-input qt-desc-input" value="' + escQt(desc) + '" placeholder="Description"></td>' +
            '<td><input type="text" class="kan-qt-cell-input qt-hsn-input" value="' + escQt(hsn) + '" placeholder="HSN"></td>' +
            '<td><div class="kan-qt-qty-wrap"><input type="number" step="1" min="1" class="kan-qt-qty-num qt-qty-input" value="' + qty + '"><div class="kan-qt-qty-unit-wrap"><select class="kan-qt-qty-unit qt-unit-select kan-custom-select-source">' + uOpts + '</select></div></div></td>' +
            '<td><input type="number" step="0.01" min="0" class="kan-qt-cell-input qt-num-input qt-price-input" value="' + Number(price).toFixed(2) + '"></td>' +
            '<td><input type="number" step="0.01" min="0" max="100" class="kan-qt-cell-input qt-num-input qt-disc-input" value="' + Number(disc).toFixed(2) + '"></td>' +
            '<td><select class="kan-qt-cell-select qt-tax-select kan-custom-select-source">' + tOpts + '</select></td>' +
            '<td class="qt-amt-cell">0.00</td>' +
            '<td style="text-align:center;"><button type="button" class="kan-qt-del-btn" onclick="removeQtItemRow(this)" title="Remove item"><i class="bi bi-trash3"></i></button></td>';
        tbody.appendChild(tr);
        if (typeof window.initKanCustomSelects === 'function') window.initKanCustomSelects(tr);
        tr.querySelectorAll('input, select').forEach(function(el) {
            el.addEventListener('input', function() {
                if (el.classList.contains('qt-prod-name-input')) {
                    var v = el.value.trim();
                    tr.querySelector('.kan-qt-prod-thumb').textContent = (v || 'PR').substring(0, 2).toUpperCase();
                }
                updateQtLivePreview();
            });
            el.addEventListener('change', updateQtLivePreview);
        });
        updateQtLivePreview();
        if (showToast && typeof window.showCompactToast === 'function') {
            window.showCompactToast('Product Added', 'New product row added to quotation.', 'success');
        }
    };

    window.removeQtItemRow = function(btn) {
        if (document.querySelectorAll('#qtItemsBody tr.qt-item-row').length <= 1) {
            if (typeof window.showCompactToast === 'function') window.showCompactToast('Minimum Item', 'Quotation requires at least one product item.', 'warning');
            return;
        }
        btn.closest('tr').remove();
        updateQtLivePreview();
        if (typeof window.showCompactToast === 'function') {
            window.showCompactToast('Item Removed', 'Product item removed from quotation.', 'info');
        }
    };

    window.updateQtLivePreview = function() {
        var rows = document.querySelectorAll('#qtItemsBody tr.qt-item-row');
        var subTotal = 0, totalDisc = 0, totalTax = 0, pvHtml = '';
        rows.forEach(function(tr, idx) {
            tr.querySelector('.qt-col-idx').textContent = (idx + 1);
            var name = tr.querySelector('.qt-prod-name-input').value.trim() || 'Product';
            var qty = Math.max(0, parseFloat(tr.querySelector('.qt-qty-input').value) || 0);
            var unit = tr.querySelector('.qt-unit-select').value || 'Pcs';
            var price = Math.max(0, parseFloat(tr.querySelector('.qt-price-input').value) || 0);
            var discPct = Math.max(0, Math.min(100, parseFloat(tr.querySelector('.qt-disc-input').value) || 0));
            var taxPct = Math.max(0, Math.min(100, parseFloat(tr.querySelector('.qt-tax-select').value) || 0));
            var base = qty * price, discAmt = base * (discPct / 100), taxable = base - discAmt, taxAmt = taxable * (taxPct / 100);
            subTotal += base; totalDisc += discAmt; totalTax += taxAmt;
            tr.querySelector('.qt-amt-cell').textContent = fmtQtNum(taxable);
            pvHtml += '<tr><td>' + (idx + 1) + '</td><td>' + escQt(name) + '</td><td>' + qty + ' ' + escQt(unit) + '</td><td style="text-align:right;">' + fmtQtNum(price) + '</td><td style="text-align:right;font-weight:600;">' + fmtQtNum(taxable) + '</td></tr>';
        });
        var grandTotal = (subTotal - totalDisc) + totalTax;
        document.getElementById('pvDocNo').textContent = document.getElementById('qtNumberInput').value;
        document.getElementById('pvQuoteDate').textContent = fmtQtDate(document.getElementById('qtDateInput').value);
        document.getElementById('pvValidTill').textContent = fmtQtDate(document.getElementById('qtValidTillInput').value);
        document.getElementById('pvItemsBody').innerHTML = pvHtml;
        document.getElementById('pvSubTotal').textContent = '₹ ' + fmtQtNum(subTotal);
        document.getElementById('pvDiscount').textContent = '-₹ ' + fmtQtNum(totalDisc);
        document.getElementById('pvTax').textContent = '₹ ' + fmtQtNum(totalTax);
        document.getElementById('pvGrandTotal').textContent = '₹ ' + fmtQtNum(grandTotal);
        document.getElementById('pvRemarks').textContent = document.getElementById('qtRemarks').value || 'Thank you for your business!';
        return grandTotal;
    };

    window.openQtPreviewModal = function() {
        document.getElementById('qtPreviewModalBody').innerHTML = document.getElementById('qtDocSheet').outerHTML;
        document.getElementById('qtPreviewModal').style.display = 'flex';
    };
    window.printQuotationPdf = function() {
        var w = window.open('', '_blank', 'width=820,height=900');
        w.document.write('<html><head><title>Quotation ' + escQt(document.getElementById('qtNumberInput').value) + '</title><style>body{font-family:Inter,Arial,sans-serif;padding:24px;color:#0F172A;}table{width:100%;border-collapse:collapse;margin:12px 0;}th,td{border-bottom:1px solid #E2E8F0;padding:7px 4px;font-size:11.5px;}th{background:#F8FAFC;text-align:left;}.kan-qt-doc-top{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px;}.kan-qt-doc-parties{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:12px;}.kan-qt-doc-dates{display:flex;justify-content:space-between;margin-bottom:12px;font-size:11px;}.kan-qt-doc-tot-row{display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px;}.kan-qt-doc-tot-final{display:flex;justify-content:space-between;font-size:14px;font-weight:700;color:#2563EB;background:#EFF6FF;padding:8px 10px;border-radius:6px;margin-top:6px;}.kan-qt-doc-footer{margin-top:24px;border-top:1px solid #E2E8F0;padding-top:10px;}</style></head><body>' + document.getElementById('qtDocSheet').innerHTML + '</body></html>');
        w.document.close(); setTimeout(function() { w.print(); }, 250);
    };

    window.submitQuotation = function(isDraft, statusVal) {
        var sendMenu = document.getElementById('qtSendMenu');
        if (sendMenu) sendMenu.style.display = 'none';
        var items = [];
        document.querySelectorAll('#qtItemsBody tr.qt-item-row').forEach(function(tr) {
            items.push({
                product_id: parseInt(tr.querySelector('.qt-prod-id-input').value, 10) || 1,
                product_name: tr.querySelector('.qt-prod-name-input').value.trim(),
                description: tr.querySelector('.qt-desc-input').value.trim(),
                hsn_sac: tr.querySelector('.qt-hsn-input').value.trim(),
                quantity: parseFloat(tr.querySelector('.qt-qty-input').value) || 1,
                unit: tr.querySelector('.qt-unit-select').value || 'Pcs',
                price: parseFloat(tr.querySelector('.qt-price-input').value) || 0,
                discount: parseFloat(tr.querySelector('.qt-disc-input').value) || 0,
                tax: parseFloat(tr.querySelector('.qt-tax-select').value) || 0
            });
        });

        var isEdit = Boolean(qtEditingId);
        var qtNo = document.getElementById('qtNumberInput').value;
        var custSel = document.getElementById('qtCustomerId');
        var custName = custSel && custSel.selectedIndex >= 0 ? custSel.options[custSel.selectedIndex].text.trim() : 'Customer';
        var spSel = document.getElementById('qtSalesPersonId');
        var spName = spSel && spSel.selectedIndex >= 0 ? spSel.options[spSel.selectedIndex].text.trim() : 'Admin';
        var qtDate = document.getElementById('qtDateInput').value;
        var validTill = document.getElementById('qtValidTillInput').value;
        var grandTotal = updateQtLivePreview();
        var stLabel = isDraft ? 'Draft' : ((statusVal === 2) ? 'Accepted' : 'Sent');
        var stClass = isDraft ? 'draft' : ((statusVal === 2) ? 'accepted' : 'sent');

        var toastTitle = isDraft ? 'Draft Saved' : (isEdit ? 'Quotation Updated' : 'Quotation Sent');
        var toastMsg = 'Quotation ' + qtNo + (isDraft ? ' saved as draft.' : (isEdit ? ' updated successfully.' : ' created successfully.'));
        if (typeof window.showCompactToast === 'function') window.showCompactToast(toastTitle, toastMsg, 'success');

        var qTypeEl = document.querySelector('input[name="qt_type_radio"]:checked');
        var tempId = qtEditingId || ('temp_' + Date.now());
        var recObj = {
            id: tempId, invoice_no: qtNo, customer_id: custSel.value, display_customer: custName,
            date: qtDate, valid_till: validTill, sales_person_id: spSel ? spSel.value : 1, sales_person_name: spName,
            payment_terms: document.getElementById('qtPaymentTerms').value,
            shipping_method: document.getElementById('qtShippingMethod').value,
            quotation_type: qTypeEl ? qTypeEl.value : 'Standard',
            terms_html: document.getElementById('qtTermsEditor').innerHTML,
            extra_notes: document.getElementById('qtExtraNotesInput').value,
            remarks: document.getElementById('qtRemarks').value,
            is_draft: isDraft ? 1 : 0, status: isDraft ? 0 : (statusVal || 1),
            status_label: stLabel, status_class: stClass, payable_amount: grandTotal, items: items
        };
        qtRecordsMap[tempId] = recObj;

        var tbody = document.getElementById('qtTableBody');
        var existingRow = isEdit ? tbody.querySelector('tr[data-id="' + qtEditingId + '"]') : null;
        var rowInner =
            '<td style="text-align:center;"><input type="checkbox" class="kan-cust-checkbox qt-row-checkbox" value="' + escQt(tempId) + '"></td>' +
            '<td><a href="javascript:void(0)" onclick="openQtForm(\'edit\', \'' + escQt(tempId) + '\')" style="font-weight:600;color:#2563EB;text-decoration:none;display:inline-flex;align-items:center;gap:6px;"><i class="bi bi-file-earmark-text" style="font-size:13px;"></i> ' + escQt(qtNo) + '</a></td>' +
            '<td style="font-weight:500;color:#0F172A;">' + escQt(custName) + '</td>' +
            '<td style="color:#475569;">' + escQt(fmtQtDate(qtDate)) + '</td>' +
            '<td style="color:#475569;">' + escQt(fmtQtDate(validTill)) + '</td>' +
            '<td style="color:#334155;">' + escQt(spName) + '</td>' +
            '<td style="text-align:right;font-weight:600;color:#0F172A;">₹ ' + fmtQtNum(grandTotal) + '</td>' +
            '<td><span class="kan-qt-badge st-' + stClass + '">' + stLabel + '</span></td>' +
            '<td class="col-actions" style="text-align:center;"><div class="kan-dropdown-wrap">' +
                '<button type="button" class="kan-action-btn" onclick="toggleQtActionMenu(this, event)" title="Actions"><i class="bi bi-three-dots-vertical"></i></button>' +
                '<div class="kan-dropdown-menu">' +
                    '<a href="javascript:void(0)" class="kan-dropdown-item" onclick="closeAllQtActionMenus(); openQtForm(\'edit\', \'' + escQt(tempId) + '\')"><i class="bi bi-eye"></i> View Quotation</a>' +
                    '<a href="javascript:void(0)" class="kan-dropdown-item" onclick="closeAllQtActionMenus(); openQtForm(\'edit\', \'' + escQt(tempId) + '\')"><i class="bi bi-pencil-square"></i> Edit Quotation</a>' +
                    '<a href="javascript:void(0)" class="kan-dropdown-item" data-id="' + escQt(tempId) + '" data-qt-no="' + escQt(qtNo) + '" onclick="convertQuotationToOrder(this)"><i class="bi bi-arrow-right-circle"></i> Convert to Order</a>' +
                    '<div style="height:1px;background:#F1F5F9;margin:3px 0;"></div>' +
                    '<a href="javascript:void(0)" class="kan-dropdown-item danger" data-id="' + escQt(tempId) + '" data-qt-no="' + escQt(qtNo) + '" onclick="deleteQuotation(this)"><i class="bi bi-trash"></i> Delete</a>' +
                '</div></div></td>';

        if (existingRow) {
            existingRow.dataset.search = (qtNo + ' ' + custName + ' ' + spName).toLowerCase();
            existingRow.dataset.status = stLabel;
            existingRow.dataset.customer = custName;
            existingRow.dataset.date = qtDate;
            existingRow.innerHTML = rowInner;
        } else if (tbody) {
            var newTr = document.createElement('tr');
            newTr.className = 'qt-data-row';
            newTr.dataset.id = tempId;
            newTr.dataset.search = (qtNo + ' ' + custName + ' ' + spName).toLowerCase();
            newTr.dataset.status = stLabel;
            newTr.dataset.customer = custName;
            newTr.dataset.date = qtDate;
            newTr.innerHTML = rowInner;
            tbody.insertBefore(newTr, tbody.firstChild);
        }
        applyQtFilters(false);
        closeQtForm();

        var url = isEdit ? ('{{ url("sale/quotations") }}/' + qtEditingId + '/update') : '{{ url("sale/quotations/store") }}';
        fetch(url, {
            method: 'POST', keepalive: true,
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            body: JSON.stringify({
                quotation_no: qtNo, customer_id: custSel.value, date: qtDate, valid_till: validTill,
                sales_person_id: spSel ? spSel.value : 1, payment_terms: recObj.payment_terms,
                shipping_method: recObj.shipping_method, quotation_type: recObj.quotation_type,
                remarks: recObj.remarks, terms_html: recObj.terms_html, extra_notes: recObj.extra_notes,
                is_draft: recObj.is_draft, status: recObj.status, items: items
            })
        }).then(function(r) { return r.json(); }).then(function(res) {
            if (res && res.success && res.id) {
                var realId = res.id;
                recObj.id = realId;
                qtRecordsMap[realId] = recObj;
                var tr = tbody ? tbody.querySelector('tr[data-id="' + tempId + '"]') : null;
                if (tr) {
                    tr.dataset.id = realId;
                    tr.querySelectorAll('[onclick*="' + tempId + '"]').forEach(function(el) {
                        el.setAttribute('onclick', el.getAttribute('onclick').split(String(tempId)).join(String(realId)));
                    });
                    tr.querySelectorAll('[data-id="' + tempId + '"]').forEach(function(el) { el.dataset.id = realId; });
                }
                if (window.KanInstantRouter) window.KanInstantRouter.clearCache();
            }
        }).catch(function() {});
    };

    var qtCustEl = document.getElementById('qtCustomerId');
    if (qtCustEl) qtCustEl.addEventListener('change', syncQtCustomerMeta);

    if (document.readyState !== 'loading') initQuotationsIndex();
    else document.addEventListener('DOMContentLoaded', initQuotationsIndex);
})();
</script>
@endpush
