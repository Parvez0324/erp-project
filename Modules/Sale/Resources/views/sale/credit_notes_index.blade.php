@extends('backEnd.master')

@section('mainContent')
@php
    $docLogoBase64 = '';
    if (file_exists(public_path('images/kan-logo-normal.png'))) {
        $docLogoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('images/kan-logo-normal.png')));
    }
    $cnRecordsJson = $creditNotes->mapWithKeys(function ($cn) {
        return [$cn->id => [
            'id' => $cn->id,
            'invoice_no' => $cn->invoice_no,
            'customer_id' => $cn->customer_id,
            'display_customer' => $cn->display_customer,
            'date' => $cn->date ? \Carbon\Carbon::parse($cn->date)->format('Y-m-d') : date('Y-m-d'),
            'reason' => $cn->reason,
            'original_invoice_no' => $cn->original_invoice_no === '—' ? '' : ($cn->original_invoice_no ?? ''),
            'original_invoice_date' => $cn->original_invoice_date ?? '',
            'payment_terms' => $cn->payment_terms ?? 'Net 30 Days',
            'remarks' => $cn->notes ?? '',
            'is_draft' => (int) $cn->is_draft,
            'status' => (int) $cn->status,
            'status_label' => $cn->status_label,
            'status_class' => $cn->status_class,
            'payable_amount' => (float) $cn->payable_amount,
            'items' => $cn->items ?? [],
        ]];
    });
@endphp
<style>
.kan-cn-page { padding: 10px 18px 14px 18px; width: 100%; box-sizing: border-box; font-family: inherit; }
.kan-cn-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; flex-wrap: wrap; }
.kan-cn-header-left { display: flex; align-items: center; gap: 10px; }
.kan-cn-back-btn { width: 32px; height: 32px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #334155 !important; display: inline-flex; align-items: center; justify-content: center; text-decoration: none !important; font-size: 14px; cursor: pointer; }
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
.kan-cn-prod-thumb { width: 22px; height: 22px; border-radius: 5px; background: #EFF6FF; color: #2563EB; font-size: 8.5px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
.kan-cn-cell-input { width: 100%; height: 27px !important; border: 1px solid #CBD5E1 !important; border-radius: 5px !important; background: #FFFFFF !important; padding: 0 6px !important; font-size: 11px !important; color: #0F172A !important; box-sizing: border-box; outline: none; }
.kan-cn-items-table .kan-select-btn { height: 27px !important; min-height: 27px !important; max-height: 27px !important; border-radius: 5px !important; font-size: 11px !important; padding: 0 6px !important; }
.cn-num-input { text-align: right; }
.kan-cn-qty-wrap { display: flex; align-items: center; border: 1px solid #CBD5E1; border-radius: 5px; height: 27px; background: #FFFFFF; box-sizing: border-box; position: relative; overflow: visible; }
.kan-cn-qty-num { width: 38px; border: none !important; border-radius: 4px 0 0 4px !important; background: transparent !important; outline: none; padding: 0 3px !important; font-size: 11px !important; text-align: center; height: 25px !important; color: #0F172A; box-sizing: border-box; }
.kan-cn-qty-unit-wrap { flex: 1; min-width: 44px; position: relative; }
.kan-cn-qty-unit-wrap .kan-select-btn { height: 25px !important; min-height: 25px !important; max-height: 25px !important; border: none !important; border-left: 1px solid #E2E8F0 !important; border-radius: 0 4px 4px 0 !important; background: #F8FAFC !important; font-size: 10px !important; padding: 0 4px !important; box-sizing: border-box !important; }
.kan-cn-del-btn { width: 26px; height: 26px; border-radius: 6px; border: none; background: transparent; color: #EF4444; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
.kan-cn-del-btn:hover { background: #FEF2F2; }
.kan-cn-bottom-grid { display: grid; grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.95fr); gap: 10px; align-items: stretch; flex: 1; }
.kan-cn-bottom-grid > .kan-cn-card { display: flex; flex-direction: column; height: 100%; }
.kan-cn-textarea { width: 100%; flex: 1; min-height: 68px; border: 1px solid #CBD5E1; border-radius: 7px; padding: 7px 9px; font-size: 11.5px; color: #0F172A; resize: none; outline: none; box-sizing: border-box; font-family: inherit; }
.kan-cn-summary-rows { display: flex; flex-direction: column; gap: 8px; margin-bottom: 10px; }
.kan-cn-summary-row { display: flex; justify-content: space-between; font-size: 11.5px; color: #475569; }
.kan-cn-summary-row .val { font-weight: 600; color: #0F172A; }
.kan-cn-summary-total { margin-top: auto; display: flex; justify-content: space-between; align-items: center; background: #EFF6FF; color: #2563EB; padding: 9px 12px; border-radius: 7px; font-size: 13px; font-weight: 700; }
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
.kan-cn-modal-backdrop { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); z-index: 9999999 !important; display: flex; align-items: center; justify-content: center; padding: 16px; }
.kan-cn-modal { background: #FFFFFF; border-radius: 12px; width: 100%; max-width: 680px; max-height: calc(100vh - 32px); display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2); }
.kan-cn-modal-head { display: flex; align-items: center; justify-content: space-between; padding: 11px 16px; border-bottom: 1px solid #E2E8F0; }
.kan-cn-modal-head h3 { margin: 0 !important; font-size: 14px !important; font-weight: 700 !important; color: #0F172A !important; }
.kan-cn-modal-close { border: none; background: transparent; font-size: 20px; color: #64748B; cursor: pointer; }
.kan-cn-modal-body { padding: 14px; overflow-y: auto; flex: 1; }
@media (max-width: 1220px) { .kan-cn-workspace { grid-template-columns: 1fr; } }
@media (max-width: 900px) { .kan-cn-top-grid, .kan-cn-bottom-grid, .kan-cn-details-top, .kan-cn-details-sub { grid-template-columns: 1fr; } }
</style>
<div class="kan-customer-container" id="creditNotesListView">
    <style>
        #creditNotesTable {
            width: 100% !important;
            min-width: 0 !important;
            table-layout: fixed !important;
        }
        #creditNotesTable th, #creditNotesTable td {
            padding: 8px 8px !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        #creditNotesTable th:nth-child(1), #creditNotesTable td:nth-child(1) { width: 38px !important; }
        #creditNotesTable th:nth-child(2), #creditNotesTable td:nth-child(2) { width: 15% !important; }
        #creditNotesTable th:nth-child(3), #creditNotesTable td:nth-child(3) { width: 18% !important; }
        #creditNotesTable th:nth-child(4), #creditNotesTable td:nth-child(4) { width: 11% !important; }
        #creditNotesTable th:nth-child(5), #creditNotesTable td:nth-child(5) { width: 14% !important; }
        #creditNotesTable th:nth-child(6), #creditNotesTable td:nth-child(6) { width: 14% !important; }
        #creditNotesTable th:nth-child(7), #creditNotesTable td:nth-child(7) { width: 11% !important; }
        #creditNotesTable th:nth-child(8), #creditNotesTable td:nth-child(8) { width: 9% !important; }
        #creditNotesTable th:nth-child(9), #creditNotesTable td:nth-child(9) { width: 52px !important; min-width: 52px !important; max-width: 52px !important; overflow: visible !important; }

        .kan-cn-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.3;
        }
        .kan-cn-badge.st-issued  { background: #EFF6FF; color: #2563EB; }
        .kan-cn-badge.st-applied { background: #ECFDF5; color: #059669; }
        .kan-cn-badge.st-draft   { background: #F1F5F9; color: #475569; }
        .kan-cn-badge.st-void    { background: #FEF2F2; color: #DC2626; }

        #creditNotesListView .kan-cust-filter-bar {
            position: relative !important;
            z-index: 120 !important;
        }
        #creditNotesListView .kan-filter-dropdown-wrap.open {
            z-index: 9999 !important;
        }
        #creditNotesListView .kan-filter-dropdown-menu {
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
                <h1 class="kan-cust-title">Credit Notes</h1>
                <p class="kan-cust-subtitle">Issue, track and manage customer credit notes for returns and adjustments</p>
            </div>
        </div>
        <div class="kan-cust-header-actions">
            <a href="{{ url('sale/credit-notes-export') }}" class="kan-btn-outline-action" title="Export Credit Notes to CSV" target="_self" download>
                <i class="bi bi-download"></i> Export
            </a>
            <a href="javascript:void(0)" onclick="openCnForm('create')" class="kan-btn-primary-action">
                <i class="bi bi-plus-lg"></i> Create Credit Note <i class="bi bi-chevron-right" style="font-size: 10px; margin-left: 2px;"></i>
            </a>
        </div>
    </div>

    <!-- 2. 4 TOP METRIC SUMMARY CARDS -->
    <div class="kan-cust-metrics-grid">
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-blue">
                    <i class="bi bi-receipt-cutoff" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Credit Notes</span>
                    <span class="kan-cust-metric-value">{{ $kpis['total_credit_notes'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> Active</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="cnBlueSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#cnBlueSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-green">
                    <span style="font-size: 20px; font-weight: 700; color: #FFFFFF; line-height: 1;">₹</span>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Credit Value</span>
                    <span class="kan-cust-metric-value">{{ $kpis['total_value'] ?? '₹ 0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> Credited</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="cnGreenSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#cnGreenSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-amber">
                    <i class="bi bi-check2-circle" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Issued / Applied</span>
                    <span class="kan-cust-metric-value">{{ $kpis['issued_count'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-check2"></i> Approved</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="cnAmberSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#F59E0B" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#F59E0B" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,30 L 30,28 L 55,20 L 80,22 L 110,14 L 135,16 L 160,8 L 160,40 L 0,40 Z" fill="url(#cnAmberSpark)"/>
                <path d="M 0,30 L 30,28 L 55,20 L 80,22 L 110,14 L 135,16 L 160,8" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-purple">
                    <i class="bi bi-file-earmark" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Draft Credit Notes</span>
                    <span class="kan-cust-metric-value">{{ $kpis['drafts_count'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend"><i class="bi bi-clock"></i> Pending</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="cnPurpleSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,28 L 28,24 L 56,30 L 84,18 L 115,22 L 140,14 L 160,12 L 160,40 L 0,40 Z" fill="url(#cnPurpleSpark)"/>
                <path d="M 0,28 L 28,24 L 56,30 L 84,18 L 115,22 L 140,14 L 160,12" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <!-- 3. FILTER & SEARCH BAR -->
    <div class="kan-cust-filter-bar">
        <div class="kan-cust-filter-left">
            <div class="kan-cust-search-box" style="position: relative;">
                <i class="bi bi-search kan-cust-search-icon"></i>
                <input type="text" id="cnSearchInput" class="kan-cust-search-input" placeholder="Search by credit note no, customer, invoice, reason..." autocomplete="off">
                <button type="button" id="cnSearchClearBtn" class="kan-search-clear-btn" onclick="clearCnSearch()" title="Clear search" style="display: none;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Status Dropdown -->
            <div class="kan-filter-dropdown-wrap" id="cnDdWrapStatus">
                <input type="hidden" id="filterCnStatus" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleCnDropdown('cnDdWrapStatus', event)">
                    <span id="cnDdLabelStatus">All Status</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectCnOption('Status', '', 'All Status', this)">
                        <span>All Status</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectCnOption('Status', 'Issued', 'Issued', this)">
                        <span>Issued</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectCnOption('Status', 'Applied', 'Applied', this)">
                        <span>Applied</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectCnOption('Status', 'Draft', 'Draft', this)">
                        <span>Draft</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectCnOption('Status', 'Void', 'Void', this)">
                        <span>Void</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                </div>
            </div>

            <!-- Customer Dropdown -->
            <div class="kan-filter-dropdown-wrap" id="cnDdWrapCustomer">
                <input type="hidden" id="filterCnCustomer" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleCnDropdown('cnDdWrapCustomer', event)">
                    <span id="cnDdLabelCustomer">All Customers</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectCnOption('Customer', '', 'All Customers', this)">
                        <span>All Customers</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @foreach($customers as $cust)
                    @php $custDisp = $cust->name ?: $cust->business_name; @endphp
                    <div class="kan-filter-dropdown-item" data-val="{{ $custDisp }}" onclick="selectCnOption('Customer', this.dataset.val, this.dataset.val, this)">
                        <span>{{ $custDisp }}</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Date Picker Filter -->
            <div class="kan-date-filter-box" id="cnDateFilterBox" style="display: inline-flex; align-items: center; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 8px; height: 32px; gap: 6px; box-sizing: border-box;">
                <i class="bi bi-calendar3" style="font-size: 11px; color: #64748B;"></i>
                <input type="date" id="filterCnDateInput" class="kan-filter-date-input" style="border: none; outline: none; background: transparent; font-size: 11px; font-weight: 500; color: #334155; cursor: pointer; padding: 0; font-family: inherit; width: 110px;" onchange="applyCnFilters(true)" title="Filter by credit note date">
                <button type="button" id="clearCnDateBtn" onclick="clearCnDateInput()" style="display: none; border: none; background: transparent; color: #94A3B8; cursor: pointer; padding: 0; font-size: 13px; line-height: 1;" title="Clear date">&times;</button>
            </div>
        </div>

        <div class="kan-cust-filter-right">
            <button type="button" class="kan-cust-clear-btn" onclick="clearCnFilters()">
                <i class="bi bi-arrow-counterclockwise"></i> Clear Filters
            </button>
        </div>
    </div>

    <!-- 4. CREDIT NOTES DATA TABLE -->
    <div class="kan-cust-table-card">
        <div class="kan-cust-table-wrap">
            <table class="kan-cust-table" id="creditNotesTable">
                <thead>
                    <tr>
                        <th style="width: 36px; min-width: 36px; max-width: 36px; text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox" id="selectAllCnCheckbox">
                        </th>
                        <th class="sortable" onclick="sortCreditNotesTable(1, 'text')" style="cursor: pointer;">Credit Note No. <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th class="sortable" onclick="sortCreditNotesTable(2, 'text')" style="cursor: pointer;">Customer <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th class="sortable" onclick="sortCreditNotesTable(3, 'date')" style="cursor: pointer;">Date <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th>Original Invoice</th>
                        <th>Reason</th>
                        <th class="sortable" onclick="sortCreditNotesTable(6, 'num')" style="text-align: right; cursor: pointer;">Amount <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th>Status</th>
                        <th class="col-actions" style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="cnTableBody">
                    @forelse($creditNotes as $cn)
                    <tr class="cn-data-row"
                        data-id="{{ $cn->id }}"
                        data-search="{{ strtolower(($cn->invoice_no ?? '') . ' ' . $cn->display_customer . ' ' . ($cn->original_invoice_no ?? '') . ' ' . ($cn->reason ?? '')) }}"
                        data-status="{{ $cn->status_label }}"
                        data-customer="{{ $cn->display_customer }}"
                        data-date="{{ $cn->date }}">
                        <td style="text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox cn-row-checkbox" value="{{ $cn->id }}">
                        </td>
                        <td>
                            <a href="javascript:void(0)" onclick="openCnForm('edit', {{ $cn->id }})" style="font-weight: 600; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="bi bi-receipt-cutoff" style="font-size: 13px;"></i>
                                {{ $cn->invoice_no }}
                            </a>
                        </td>
                        <td style="font-weight: 500; color: #0F172A;">{{ $cn->display_customer }}</td>
                        <td style="color: #475569;">{{ \Carbon\Carbon::parse($cn->date)->format('M d, Y') }}</td>
                        <td style="color: #475569;">{{ $cn->original_invoice_no ?: '—' }}</td>
                        <td style="color: #334155;">{{ $cn->reason }}</td>
                        <td style="text-align: right; font-weight: 600; color: #0F172A;">₹ {{ number_format((float)$cn->payable_amount, 2) }}</td>
                        <td>
                            <span class="kan-cn-badge st-{{ $cn->status_class }}">{{ $cn->status_label }}</span>
                        </td>
                        <td class="col-actions" style="text-align: center;">
                            <div class="kan-dropdown-wrap">
                                <button type="button" class="kan-action-btn" onclick="toggleCnActionMenu(this, event)" title="Actions">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <div class="kan-dropdown-menu">
                                    <a href="javascript:void(0)" class="kan-dropdown-item" onclick="closeAllCnActionMenus(); openCnForm('edit', {{ $cn->id }})">
                                        <i class="bi bi-eye"></i> View Credit Note
                                    </a>
                                    <a href="javascript:void(0)" class="kan-dropdown-item" onclick="closeAllCnActionMenus(); openCnForm('edit', {{ $cn->id }})">
                                        <i class="bi bi-pencil-square"></i> Edit Credit Note
                                    </a>
                                    <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                                    <a href="javascript:void(0)" class="kan-dropdown-item danger" data-id="{{ $cn->id }}" data-cn-no="{{ $cn->invoice_no }}" onclick="deleteCreditNote(this)">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="kan-cust-table-footer" id="cnTableFooter">
            <div class="kan-cust-footer-info" id="cnPaginationInfo">
                Showing {{ $creditNotes->count() }} of {{ $creditNotes->count() }} credit notes
            </div>
            <div class="kan-cust-pagination" id="cnPaginationControls"></div>
        </div>
    </div>
</div>

<!-- INLINE 0ms SPA CREDIT NOTE CREATE / EDIT FORM -->
<div class="kan-cn-page" id="creditNoteFormView" style="display: none;">
    <div class="kan-cn-header">
        <div class="kan-cn-header-left">
            <button type="button" class="kan-cn-back-btn" onclick="closeCnForm()" title="Back to Credit Notes">
                <i class="bi bi-arrow-left"></i>
            </button>
            <div>
                <h1 class="kan-cn-title" id="cnFormHeading">Create Credit Note</h1>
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
                Create Credit Note &rarr;
            </button>
        </div>
    </div>

    <div class="kan-cn-workspace">
        <div class="kan-cn-left-col">
            <div class="kan-cn-top-grid">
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
                                        data-gstin="{{ $c->tax_number ?: '27ABCDE1234F1Z5' }}">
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
                            <div class="kan-cn-static-text" id="cnCustomerAddress">-</div>
                        </div>
                    </div>
                </div>

                <div class="kan-cn-card">
                    <h2 class="kan-cn-card-title">Credit Note Details</h2>
                    <div class="kan-cn-details-top">
                        <div class="kan-cn-field">
                            <label class="kan-cn-label">Credit Note No. <span class="req">*</span></label>
                            <input type="text" id="cnNumber" class="kan-cn-control kan-cn-readonly" value="{{ $nextCreditNoteNo }}" readonly>
                        </div>
                        <div class="kan-cn-field">
                            <label class="kan-cn-label">Credit Note Date <span class="req">*</span></label>
                            <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openCnDatePicker('cnDate')">
                                <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 9px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 6px; box-sizing: border-box;">
                                    <i class="bi bi-calendar3" style="font-size: 12px; color: #475569; flex-shrink: 0;"></i>
                                    <span id="cnDateDisplay" style="font-size: 11.5px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ \Carbon\Carbon::now()->format('M d, Y') }}</span>
                                </div>
                                <input type="date" id="cnDate" value="{{ date('Y-m-d') }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncCnDateDisplay(this, 'cnDateDisplay'); syncCnPreview();" onclick="openCnDatePicker('cnDate')">
                            </div>
                        </div>
                        <div class="kan-cn-field">
                            <label class="kan-cn-label">Reason <span class="req">*</span></label>
                            <select id="cnReason" class="kan-cn-control kan-custom-select-source">
                                @foreach(['Product Return', 'Damaged Goods', 'Price Adjustment', 'Order Cancelled', 'Billing Error', 'Other'] as $r)
                                <option value="{{ $r }}">{{ $r }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="kan-cn-details-sub">
                        <div class="kan-cn-field">
                            <label class="kan-cn-label">Original Invoice No.</label>
                            <div class="kan-cn-select-wrap" id="cnOrigInvWrap">
                                <select id="cnOrigInvNo" class="kan-cn-control kan-custom-select-source" onchange="onCnInvoiceChange()">
                                    <option value="" data-date="">No invoices found</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-cn-field">
                            <label class="kan-cn-label">Invoice Date</label>
                            <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openCnDatePicker('cnOrigInvDate')">
                                <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 9px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 6px; box-sizing: border-box;">
                                    <i class="bi bi-calendar3" style="font-size: 12px; color: #475569; flex-shrink: 0;"></i>
                                    <span id="cnOrigInvDateDisplay" style="font-size: 11.5px; font-weight: 500; color: #0F172A; white-space: nowrap;">-</span>
                                </div>
                                <input type="date" id="cnOrigInvDate" value="" style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncCnDateDisplay(this, 'cnOrigInvDateDisplay'); syncCnPreview();" onclick="openCnDatePicker('cnOrigInvDate')">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kan-cn-card">
                <div class="kan-cn-items-head">
                    <h2 class="kan-cn-card-title" style="margin-bottom: 0 !important;">Items</h2>
                    <div class="kan-cn-items-actions">
                        <button type="button" class="kan-cn-btn-primary-sm" onclick="addCnItemRow(null, true)">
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

            <div class="kan-cn-bottom-grid">
                <div class="kan-cn-card">
                    <h2 class="kan-cn-card-title">Additional Details</h2>
                    <div class="kan-cn-field" style="margin-bottom: 8px;">
                        <label class="kan-cn-label">Payment Terms <span class="req">*</span></label>
                        <select id="cnPaymentTerms" class="kan-cn-control kan-custom-select-source">
                            @foreach(['Net 30 Days', 'Net 15 Days', 'Due on Receipt', 'Immediate', 'Adjust in Next Invoice'] as $pt)
                            <option value="{{ $pt }}">{{ $pt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="kan-cn-field" style="flex: 1; display: flex; flex-direction: column;">
                        <label class="kan-cn-label">Remarks</label>
                        <textarea id="cnRemarks" class="kan-cn-textarea" placeholder="Reason or additional remarks..." oninput="syncCnPreview()"></textarea>
                    </div>
                </div>

                <div class="kan-cn-card">
                    <h2 class="kan-cn-card-title">Summary</h2>
                    <div class="kan-cn-summary-rows">
                        <div class="kan-cn-summary-row"><span class="lbl">Sub Total</span><span class="val" id="cnSummarySubTotal">₹ 0.00</span></div>
                        <div class="kan-cn-summary-row"><span class="lbl">Discount</span><span class="val" id="cnSummaryDiscount">₹ 0.00</span></div>
                        <div class="kan-cn-summary-row"><span class="lbl">Tax (5%)</span><span class="val" id="cnSummaryTax">₹ 0.00</span></div>
                    </div>
                    <div class="kan-cn-summary-total">
                        <span>Total Credit Amount</span>
                        <span id="cnSummaryGrandTotal">₹ 0.00</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="kan-cn-preview-col">
            <div class="kan-cn-card kan-cn-preview-card">
                <div class="kan-cn-preview-tabs">
                    <button type="button" class="kan-cn-tab active" id="cnTabPreviewBtn" onclick="switchCnRightTab('preview')"><i class="bi bi-eye"></i> Preview</button>
                    <button type="button" class="kan-cn-tab" id="cnTabPdfBtn" onclick="switchCnRightTab('pdf')"><i class="bi bi-file-earmark-pdf"></i> PDF</button>
                </div>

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
                            <div class="kan-cn-doc-strong" id="docCnCustomerName">-</div>
                            <div class="kan-cn-doc-muted" id="docCnCustomerAddress">-</div>
                            <div class="kan-cn-doc-muted" id="docCnCustomerGstin">-</div>
                        </div>
                        <div class="kan-cn-doc-kv">
                            <div><span>Credit Note No.</span><strong id="docCnNo">{{ $nextCreditNoteNo }}</strong></div>
                            <div><span>Credit Note Date</span><strong id="docCnDate">-</strong></div>
                            <div><span>Original Invoice No.</span><strong id="docCnOrigInvNo">-</strong></div>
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
                        <div class="kan-cn-doc-tot-row"><span>Total Amount (₹) :</span><strong id="docCnSubTotal">0.00</strong></div>
                        <div class="kan-cn-doc-tot-row"><span>Tax (5%) :</span><strong id="docCnTax">0.00</strong></div>
                        <div class="kan-cn-doc-tot-final"><span>Total Credit Amount :</span><span id="docCnGrandTotal">₹ 0.00</span></div>
                    </div>
                    <div class="kan-cn-doc-reason-box">
                        <div><strong>Reason :</strong> <span id="docCnReason">Product Return</span></div>
                        <div class="kan-cn-doc-sysnote">This is a system generated credit note and does not require a signature.</div>
                    </div>
                    <div class="kan-cn-doc-footer">
                        <div class="kan-cn-doc-qr" title="Verification QR">
                            <svg width="46" height="46" viewBox="0 0 36 36" fill="none"><rect width="36" height="36" rx="2" fill="#FFFFFF"/><path d="M3 3h10v10H3V3zm2 2v6h6V5H5zm2 2h2v2H7V7zm16-4h10v10H23V3zm2 2v6h6V5h-6zm2 2h2v2h-2V7zM3 23h10v10H3V23zm2 2v6h6v-6H5zm2 2h2v2H7v-2zm9-22h2v4h-2V5zm2 4h2v2h-2V9zm-2 4h4v2h-4v-2zm2 4h2v2h-2v-2zm-4-2h2v4h-2v-4zm-8 4h2v2H5v-2zm4 0h4v2H9v-2zm8 0h2v2h-2v-2zm4 0h4v2h-4v-2zm6 0h4v2h-4v-2zm-14 4h2v4h-2v-4zm4 2h2v2h-2v-2zm4-2h2v4h-2v-4zm4 2h2v2h-2v-2zm4-2h2v2h-2v-2zm-8 6h4v2h-4v-2zm6 0h2v4h-2v-4zm4 2h2v2h-2v-2zm-14 2h2v2h-2v-2zm4 0h2v2h-2v-2z" fill="#0F172A"/></svg>
                        </div>
                        <div class="kan-cn-doc-sign-wrap">
                            <div class="kan-cn-doc-stamp"><span>KAN INDUSTRIES</span><span style="font-size: 6px; font-weight: 800;">MUMBAI</span><span>★</span></div>
                            <div class="kan-cn-doc-sign-box">
                                <svg width="62" height="20" viewBox="0 0 100 36"><path d="M 10 25 Q 25 5 40 20 T 60 15 T 85 22" fill="none" stroke="#1E3A8A" stroke-width="2" stroke-linecap="round"/></svg>
                                <div class="kan-cn-doc-sign-lbl">Authorised Signatory</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="cnPdfSheet" class="kan-cn-doc-sheet" style="display: none;">
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 9px 10px; margin-bottom: 10px; display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 30px; height: 30px; background: #FEE2E2; border: 1px solid #FECACA; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #DC2626;"><i class="bi bi-file-earmark-pdf-fill" style="font-size: 15px;"></i></div>
                            <div>
                                <div style="font-size: 11px; font-weight: 700; color: #0F172A;" id="cnPdfFileName">{{ $nextCreditNoteNo }}.pdf</div>
                                <div style="font-size: 9px; color: #64748B;">A4 Credit Note · Ready for Export</div>
                            </div>
                        </div>
                        <span style="font-size: 8.5px; font-weight: 700; background: #DCFCE7; color: #15803D; padding: 2px 6px; border-radius: 4px;">PDF READY</span>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 6px; margin-bottom: 12px;">
                        <button type="button" class="kan-cn-btn-primary" style="width: 100%; justify-content: center;" onclick="printCnDocument()"><i class="bi bi-printer"></i> Print / Save as PDF</button>
                        <button type="button" class="kan-cn-btn-outline" style="width: 100%; justify-content: center;" onclick="openCnPreviewModal()"><i class="bi bi-arrows-fullscreen"></i> Fullscreen Preview</button>
                    </div>
                    <div style="border-top: 1px solid #E2E8F0; padding-top: 8px; font-size: 9.5px; color: #475569; line-height: 1.5;" id="cnPdfSummaryInfo"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="kan-cn-modal-backdrop" id="cnPreviewModal" style="display: none;" onclick="if(event.target === this) closeCnPreviewModal()">
    <div class="kan-cn-modal">
        <div class="kan-cn-modal-head">
            <h3>Credit Note Preview &mdash; <span id="cnModalNo" style="color: #2563EB;">{{ $nextCreditNoteNo }}</span></h3>
            <div style="display: flex; align-items: center; gap: 8px;">
                <button type="button" class="kan-cn-btn-outline" style="height: 28px; font-size: 11px;" onclick="printCnDocument()"><i class="bi bi-printer"></i> Print / PDF</button>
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
    var cnCurrentPage = 1;
    var cnPerPage = 10;

    var cnSortDir = {};
    window.sortCreditNotesTable = function(colIdx, type) {
        var tbody = document.getElementById('cnTableBody');
        if (!tbody) return;
        var rows = Array.from(tbody.querySelectorAll('tr.cn-data-row'));
        cnSortDir[colIdx] = cnSortDir[colIdx] === 'asc' ? 'desc' : 'asc';
        var dir = cnSortDir[colIdx] === 'asc' ? 1 : -1;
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
        applyCnFilters(false);
    };

    function getAllCnRows() {
        return Array.from(document.querySelectorAll('#cnTableBody tr.cn-data-row'));
    }

    var activeCnWrap = null;
    var activeCnMenu = null;

    window.closeAllCnActionMenus = function() {
        if (activeCnMenu && activeCnWrap) {
            activeCnWrap.appendChild(activeCnMenu);
            activeCnMenu.style.removeProperty('display');
            activeCnMenu.style.removeProperty('position');
            activeCnMenu.style.removeProperty('top');
            activeCnMenu.style.removeProperty('bottom');
            activeCnMenu.style.removeProperty('left');
            activeCnMenu.style.removeProperty('right');
            activeCnMenu.style.removeProperty('z-index');
            activeCnMenu.style.removeProperty('flex-direction');
            activeCnWrap.classList.remove('open');
            activeCnWrap.classList.remove('dropup');
        }
        document.querySelectorAll('body > .kan-dropdown-menu').forEach(function(m) { m.remove(); });
        activeCnWrap = null;
        activeCnMenu = null;
    };

    window.closeAllCnFilterDropdowns = function(exceptWrap) {
        document.querySelectorAll('#creditNotesListView .kan-filter-dropdown-wrap.open').forEach(function(w) {
            if (!exceptWrap || w !== exceptWrap) {
                w.classList.remove('open');
            }
        });
    };

    window.toggleCnActionMenu = function(btn, e) {
        if (e) { e.stopPropagation(); e.preventDefault(); }
        var wrap = btn.closest('.kan-dropdown-wrap');
        if (!wrap) return;
        var menu = wrap.querySelector('.kan-dropdown-menu') || activeCnMenu;
        if (!menu) return;
        var wasOpen = wrap.classList.contains('open');
        closeAllCnActionMenus();
        closeAllCnFilterDropdowns(null);
        if (!wasOpen) {
            activeCnWrap = wrap;
            activeCnMenu = menu;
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

    window.toggleCnDropdown = function(wrapId, e) {
        if (e) e.stopPropagation();
        closeAllCnActionMenus();
        var wrap = document.getElementById(wrapId);
        if (!wrap) return;
        var wasOpen = wrap.classList.contains('open');
        closeAllCnFilterDropdowns(wrap);
        wrap.classList.toggle('open', !wasOpen);
    };

    window.selectCnOption = function(key, val, label, itemEl) {
        var inputEl = document.getElementById('filterCn' + key);
        var labelEl = document.getElementById('cnDdLabel' + key);
        if (inputEl) inputEl.value = val;
        if (labelEl) labelEl.textContent = label;
        var wrap = itemEl ? itemEl.closest('.kan-filter-dropdown-wrap') : null;
        if (wrap) {
            wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(function(it) {
                it.classList.toggle('selected', it === itemEl);
            });
            wrap.classList.remove('open');
        }
        applyCnFilters(true);
    };

    window.clearCnSearch = function() {
        var inp = document.getElementById('cnSearchInput');
        if (inp) { inp.value = ''; inp.focus(); }
        applyCnFilters(true);
    };

    window.clearCnDateInput = function() {
        var inp = document.getElementById('filterCnDateInput');
        if (inp) inp.value = '';
        applyCnFilters(true);
    };

    window.clearCnFilters = function() {
        var searchInp = document.getElementById('cnSearchInput');
        if (searchInp) searchInp.value = '';
        var stInp = document.getElementById('filterCnStatus');
        if (stInp) stInp.value = '';
        var stLbl = document.getElementById('cnDdLabelStatus');
        if (stLbl) stLbl.textContent = 'All Status';
        var cuInp = document.getElementById('filterCnCustomer');
        if (cuInp) cuInp.value = '';
        var cuLbl = document.getElementById('cnDdLabelCustomer');
        if (cuLbl) cuLbl.textContent = 'All Customers';
        var dtInp = document.getElementById('filterCnDateInput');
        if (dtInp) dtInp.value = '';
        document.querySelectorAll('#creditNotesListView .kan-filter-dropdown-menu').forEach(function(menu) {
            menu.querySelectorAll('.kan-filter-dropdown-item').forEach(function(it, i) { it.classList.toggle('selected', i === 0); });
        });
        applyCnFilters(true);
    };

    window.applyCnFilters = function(resetPage) {
        if (resetPage) cnCurrentPage = 1;
        var searchEl = document.getElementById('cnSearchInput');
        var q = searchEl ? searchEl.value.trim().toLowerCase() : '';
        var clearBtn = document.getElementById('cnSearchClearBtn');
        if (clearBtn) clearBtn.style.display = q ? 'inline-flex' : 'none';

        var st = (document.getElementById('filterCnStatus') || {}).value || '';
        var cust = (document.getElementById('filterCnCustomer') || {}).value || '';
        var dt = (document.getElementById('filterCnDateInput') || {}).value || '';
        var clearDtBtn = document.getElementById('clearCnDateBtn');
        if (clearDtBtn) clearDtBtn.style.display = dt ? 'inline-block' : 'none';

        var rows = getAllCnRows();
        var matched = [];
        rows.forEach(function(r) {
            var ok = true;
            if (q && (r.dataset.search || '').indexOf(q) === -1) ok = false;
            if (ok && st && r.dataset.status !== st) ok = false;
            if (ok && cust && r.dataset.customer !== cust) ok = false;
            if (ok && dt && r.dataset.date !== dt) ok = false;
            if (ok) matched.push(r);
            else r.style.display = 'none';
        });

        var totalMatched = matched.length;
        var totalPages = Math.max(1, Math.ceil(totalMatched / cnPerPage));
        if (cnCurrentPage > totalPages) cnCurrentPage = totalPages;
        var startIdx = (cnCurrentPage - 1) * cnPerPage;
        var endIdx = startIdx + cnPerPage;

        matched.forEach(function(r, idx) {
            r.style.display = (idx >= startIdx && idx < endIdx) ? '' : 'none';
        });

        if (typeof window.kanToggleEmptyTableRow === 'function') {
            window.kanToggleEmptyTableRow('cnTableBody', totalMatched, 'No credit notes match your current search or filters.', 'clearCnFilters');
        }

        var infoEl = document.getElementById('cnPaginationInfo');
        if (infoEl) {
            var showStart = totalMatched === 0 ? 0 : startIdx + 1;
            var showEnd = Math.min(endIdx, totalMatched);
            infoEl.textContent = 'Showing ' + showStart + ' to ' + showEnd + ' of ' + totalMatched + ' credit notes';
        }

        var pagEl = document.getElementById('cnPaginationControls');
        if (pagEl) {
            var html = '';
            if (totalPages > 1) {
                html += '<button type="button" class="kan-page-btn" ' + (cnCurrentPage <= 1 ? 'disabled' : '') + ' onclick="goCnPage(' + (cnCurrentPage - 1) + ')"><i class="bi bi-chevron-left"></i></button>';
                for (var p = 1; p <= totalPages; p++) {
                    html += '<button type="button" class="kan-page-btn ' + (p === cnCurrentPage ? 'active' : '') + '" onclick="goCnPage(' + p + ')">' + p + '</button>';
                }
                html += '<button type="button" class="kan-page-btn" ' + (cnCurrentPage >= totalPages ? 'disabled' : '') + ' onclick="goCnPage(' + (cnCurrentPage + 1) + ')"><i class="bi bi-chevron-right"></i></button>';
            }
            pagEl.innerHTML = html;
        }
    };

    window.goCnPage = function(p) {
        cnCurrentPage = p;
        applyCnFilters(false);
    };

    window.deleteCreditNote = function(el) {
        closeAllCnActionMenus();
        var id = el.dataset.id;
        var cnNo = el.dataset.cnNo || 'this credit note';
        if (!confirm('Are you sure you want to delete ' + cnNo + '?')) return;

        fetch("{{ url('sale/credit-notes') }}/" + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        }).then(function(r) { return r.json(); }).then(function(data) {
            if (data.success) {
                var row = document.querySelector('#cnTableBody tr[data-id="' + id + '"]');
                if (row) row.remove();
                applyCnFilters(false);
                if (window.KanInstantRouter) window.KanInstantRouter.clearCache();
                if (typeof window.showCompactToast === 'function') {
                    window.showCompactToast('Credit Note Deleted', data.message || ('Credit Note ' + cnNo + ' deleted successfully.'), 'success');
                }
            } else if (typeof window.showCompactToast === 'function') {
                window.showCompactToast('Delete Failed', data.message || 'Failed to delete credit note.', 'error');
            }
        }).catch(function() {
            if (typeof window.showCompactToast === 'function') {
                window.showCompactToast('Error', 'Failed to delete credit note.', 'error');
            }
        });
    };

    function initCreditNotesIndex() {
        try {
            var pending = sessionStorage.getItem('kan_cn_pending_toast');
            if (pending) {
                sessionStorage.removeItem('kan_cn_pending_toast');
                var t = JSON.parse(pending);
                if (t && typeof window.showCompactToast === 'function') {
                    window.showCompactToast(t.title || 'Success', t.message || '', t.type || 'success');
                }
            }
        } catch (e) {}

        var searchInp = document.getElementById('cnSearchInput');
        if (searchInp) searchInp.addEventListener('input', function() { applyCnFilters(true); });

        var selAll = document.getElementById('selectAllCnCheckbox');
        if (selAll) {
            selAll.addEventListener('change', function() {
                document.querySelectorAll('.cn-row-checkbox').forEach(function(cb) {
                    if (cb.closest('tr').style.display !== 'none') cb.checked = selAll.checked;
                });
            });
        }

        // Capture-phase outside click listener so dropdowns ALWAYS close regardless of stopPropagation
        function handleOutsideClick(e) {
            if (!e.target.closest('.kan-dropdown-wrap') && !e.target.closest('.kan-dropdown-menu')) {
                closeAllCnActionMenus();
            }
            if (!e.target.closest('.kan-filter-dropdown-wrap')) {
                closeAllCnFilterDropdowns(null);
            }
        }
        document.addEventListener('click', handleOutsideClick, true);
        document.addEventListener('pointerdown', handleOutsideClick, true);
        window.addEventListener('scroll', function(e) {
            if (e.target && e.target.closest && (e.target.closest('.kan-dropdown-menu') || e.target.closest('.kan-filter-dropdown-menu'))) return;
            closeAllCnActionMenus();
            closeAllCnFilterDropdowns(null);
        }, true);

        applyCnFilters(true);
    }

    // =========================================================================
    // 0ms INLINE SPA CREDIT NOTE FORM CONTROLLER
    // =========================================================================
    var cnProducts = @json($products ?? []);
    var cnInvoices = @json($invoices ?? []);
    var cnRecordsMap = @json($cnRecordsJson ?? (object)[]);
    var nextCreditNoteNoDefault = @json($nextCreditNoteNo ?? 'CN-2026-12-0001');
    var cnEditingId = null;
    var cnUnits = ['Pcs', 'Set', 'Box', 'Kg', 'Meter', 'Hrs'];
    var cnSwatches = ['#7C2D12', '#1E3A8A', '#065F46', '#6B21A8', '#9A3412'];
    var csrfToken = "{{ csrf_token() }}";

    function escCn(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }
    function fmtCnNum(n) {
        return (parseFloat(n) || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    function fmtCnDate(val) {
        if (!val) return '-';
        var d = new Date(val + 'T00:00:00');
        if (isNaN(d.getTime())) return val;
        return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }
    function refreshCnSelects(scope) {
        if (typeof window.initKanCustomSelects === 'function') {
            window.initKanCustomSelects(scope || document);
        }
    }
    function setCustomSelectValue(selId, val) {
        var sel = document.getElementById(selId);
        if (!sel) return;
        sel.value = val;
        var wrap = sel.closest('.kan-select-wrap') || sel.parentElement;
        if (wrap && wrap.querySelector('.kan-select-btn-text')) {
            var opt = sel.options[sel.selectedIndex];
            if (opt) wrap.querySelector('.kan-select-btn-text').textContent = opt.text;
        }
    }
    function buildCnUnitOptions(selectedUnit) {
        var html = '', found = false;
        cnUnits.forEach(function(u) {
            var sel = (u.toLowerCase() === String(selectedUnit || 'Pcs').toLowerCase()) ? ' selected' : '';
            if (sel) found = true;
            html += '<option value="' + escCn(u) + '"' + sel + '>' + escCn(u) + '</option>';
        });
        if (!found && selectedUnit) html += '<option value="' + escCn(selectedUnit) + '" selected>' + escCn(selectedUnit) + '</option>';
        return html;
    }

    window.openCnDatePicker = function(id) {
        var el = document.getElementById(id);
        if (!el) return;
        try { if (typeof el.showPicker === 'function') el.showPicker(); else el.focus(); } catch (e) { el.focus(); }
    };
    window.syncCnDateDisplay = function(inputEl, displayId) {
        var sp = document.getElementById(displayId);
        if (sp && inputEl) sp.textContent = fmtCnDate(inputEl.value);
    };

    window.openCnForm = function(mode, id) {
        var listView = document.getElementById('creditNotesListView');
        var formView = document.getElementById('creditNoteFormView');
        if (!listView || !formView) return;

        listView.style.setProperty('display', 'none', 'important');
        formView.style.setProperty('display', 'block', 'important');
        window.scrollTo({ top: 0, left: 0, behavior: 'instant' });

        var tbody = document.getElementById('cnItemsBody');
        if (tbody) tbody.innerHTML = '';

        if (mode === 'edit' && id && cnRecordsMap[id]) {
            var rec = cnRecordsMap[id];
            cnEditingId = rec.id;
            document.getElementById('cnFormHeading').textContent = 'Edit Credit Note';
            document.getElementById('cnSubmitBtn').innerHTML = 'Update Credit Note &rarr;';
            document.getElementById('cnNumber').value = rec.invoice_no || nextCreditNoteNoDefault;
            document.getElementById('cnDate').value = rec.date || '{{ date("Y-m-d") }}';
            document.getElementById('cnDateDisplay').textContent = fmtCnDate(document.getElementById('cnDate').value);
            setCustomSelectValue('cnCustomerId', rec.customer_id);
            setCustomSelectValue('cnReason', rec.reason || 'Product Return');
            setCustomSelectValue('cnPaymentTerms', rec.payment_terms || 'Net 30 Days');
            document.getElementById('cnRemarks').value = rec.remarks || '';
            onCnCustomerChange(rec.original_invoice_no || '', rec.original_invoice_date || '');
            if (rec.items && rec.items.length > 0) {
                rec.items.forEach(function(it) { addCnItemRow(it); });
            } else {
                addCnItemRow(null);
            }
        } else {
            cnEditingId = null;
            document.getElementById('cnFormHeading').textContent = 'Create Credit Note';
            document.getElementById('cnSubmitBtn').innerHTML = 'Create Credit Note &rarr;';
            document.getElementById('cnNumber').value = nextCreditNoteNoDefault;
            document.getElementById('cnDate').value = '{{ date("Y-m-d") }}';
            document.getElementById('cnDateDisplay').textContent = fmtCnDate('{{ date("Y-m-d") }}');
            var firstCust = document.getElementById('cnCustomerId').options[0];
            if (firstCust) setCustomSelectValue('cnCustomerId', firstCust.value);
            setCustomSelectValue('cnReason', 'Product Return');
            setCustomSelectValue('cnPaymentTerms', 'Net 30 Days');
            document.getElementById('cnRemarks').value = '';
            onCnCustomerChange();
            addCnItemRow(null);
        }

        refreshCnSelects(formView);
        recalcCnTotals();
    };

    window.closeCnForm = function() {
        var listView = document.getElementById('creditNotesListView');
        var formView = document.getElementById('creditNoteFormView');
        if (!listView || !formView) return;
        formView.style.setProperty('display', 'none', 'important');
        listView.style.setProperty('display', 'block', 'important');
        window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
    };

    window.addCnItemRow = function(prefill, showToast) {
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
                    '<input type="hidden" class="cn-prod-id-input" value="' + escCn(prodId) + '">' +
                    '<span class="kan-cn-prod-thumb" style="background:' + swatch + '; color:#FFFFFF;">' + escCn(initials) + '</span>' +
                    '<input type="text" class="kan-cn-cell-input cn-prod-name-input" value="' + escCn(prodName) + '" placeholder="Product name" oninput="onCnProdNameInput(this)">' +
                '</div>' +
            '</td>' +
            '<td class="cn-col-hsn"><input type="text" class="kan-cn-cell-input cn-hsn-input" value="' + escCn(hsn) + '" oninput="recalcCnTotals()"></td>' +
            '<td class="cn-col-qty">' +
                '<div class="kan-cn-qty-wrap">' +
                    '<input type="number" step="1" min="0.01" class="kan-cn-qty-num cn-qty-input" value="' + qty + '" oninput="recalcCnTotals()">' +
                    '<div class="kan-cn-qty-unit-wrap">' +
                        '<select class="cn-unit-select kan-custom-select-source" onchange="recalcCnTotals()">' + buildCnUnitOptions(unit) + '</select>' +
                    '</div>' +
                '</div>' +
            '</td>' +
            '<td class="cn-col-price"><input type="number" step="0.01" min="0" class="kan-cn-cell-input cn-num-input cn-price-input" value="' + price.toFixed(2) + '" oninput="recalcCnTotals()"></td>' +
            '<td class="cn-col-disc"><input type="number" step="0.01" min="0" max="100" class="kan-cn-cell-input cn-num-input cn-disc-input" value="' + disc.toFixed(2) + '" oninput="recalcCnTotals()"></td>' +
            '<td class="cn-col-tax"><input type="number" step="0.01" min="0" max="100" class="kan-cn-cell-input cn-num-input cn-tax-input" value="' + tax.toFixed(2) + '" oninput="recalcCnTotals()"></td>' +
            '<td class="cn-col-amt cn-amt-cell">0.00</td>' +
            '<td class="cn-col-act"><button type="button" class="kan-cn-del-btn" onclick="removeCnItemRow(this)" title="Remove"><i class="bi bi-trash3"></i></button></td>';
        tbody.appendChild(tr);
        refreshCnSelects(tr);
        recalcCnTotals();
        if (showToast && typeof window.showCompactToast === 'function') {
            window.showCompactToast('Item Added', 'New item row added to credit note.', 'success');
        }
    };

    window.onCnProdNameInput = function(inp) {
        var tr = inp.closest('tr');
        if (!tr) return;
        var val = inp.value.trim();
        var thumb = tr.querySelector('.kan-cn-prod-thumb');
        if (thumb) thumb.textContent = (val || 'PR').substring(0, 2).toUpperCase();
        var match = cnProducts.find(function(p) { return p.product_name && p.product_name.toLowerCase() === val.toLowerCase(); });
        if (match) {
            var pidEl = tr.querySelector('.cn-prod-id-input');
            if (pidEl) pidEl.value = match.id;
            tr.querySelector('.cn-price-input').value = (parseFloat(match.price) || 0).toFixed(2);
            tr.querySelector('.cn-hsn-input').value = match.product_sku || '620322';
        }
        recalcCnTotals();
    };

    window.removeCnItemRow = function(btn) {
        if (document.querySelectorAll('#cnItemsBody tr.cn-item-row').length <= 1) {
            if (typeof window.showCompactToast === 'function') window.showCompactToast('Required', 'At least one item is required.', 'warning');
            return;
        }
        btn.closest('tr').remove();
        recalcCnTotals();
        if (typeof window.showCompactToast === 'function') {
            window.showCompactToast('Item Removed', 'Item removed from credit note.', 'info');
        }
    };

    window.recalcCnTotals = function() {
        var rows = document.querySelectorAll('#cnItemsBody tr.cn-item-row');
        var subTotal = 0, totalDisc = 0, totalTax = 0, docHtml = '';
        rows.forEach(function(tr, idx) {
            tr.querySelector('.cn-row-idx').textContent = (idx + 1);
            var prodInp = tr.querySelector('.cn-prod-name-input');
            var prodName = prodInp ? (prodInp.value.trim() || 'Item') : 'Item';
            var hsn = (tr.querySelector('.cn-hsn-input') || {}).value || '';
            var qty = Math.max(0, parseFloat((tr.querySelector('.cn-qty-input') || {}).value) || 0);
            var price = Math.max(0, parseFloat((tr.querySelector('.cn-price-input') || {}).value) || 0);
            var discPct = Math.max(0, Math.min(100, parseFloat((tr.querySelector('.cn-disc-input') || {}).value) || 0));
            var taxPct = Math.max(0, Math.min(100, parseFloat((tr.querySelector('.cn-tax-input') || {}).value) || 0));
            var lineBase = qty * price, lineDisc = lineBase * (discPct / 100), taxable = lineBase - lineDisc, lineTax = taxable * (taxPct / 100);
            subTotal += lineBase; totalDisc += lineDisc; totalTax += lineTax;
            tr.querySelector('.cn-amt-cell').textContent = fmtCnNum(taxable);
            docHtml += '<tr><td style="text-align:center;">' + (idx + 1) + '</td><td>' + escCn(prodName) + '</td><td style="text-align:center;">' + escCn(hsn) + '</td><td style="text-align:center;">' + qty + '</td><td style="text-align:right;">' + fmtCnNum(price) + '</td><td style="text-align:right;font-weight:600;">' + fmtCnNum(taxable) + '</td></tr>';
        });
        var docTbody = document.querySelector('#docCnItemsTable tbody');
        if (docTbody) docTbody.innerHTML = docHtml;
        var grandTotal = (subTotal - totalDisc) + totalTax;
        document.getElementById('cnSummarySubTotal').textContent = '₹ ' + fmtCnNum(subTotal);
        document.getElementById('cnSummaryDiscount').textContent = '₹ ' + fmtCnNum(totalDisc);
        document.getElementById('cnSummaryTax').textContent = '₹ ' + fmtCnNum(totalTax);
        document.getElementById('cnSummaryGrandTotal').textContent = '₹ ' + fmtCnNum(grandTotal);
        document.getElementById('docCnSubTotal').textContent = fmtCnNum(subTotal - totalDisc);
        document.getElementById('docCnTax').textContent = fmtCnNum(totalTax);
        document.getElementById('docCnGrandTotal').textContent = '₹ ' + fmtCnNum(grandTotal);
        syncCnPreview();
        return grandTotal;
    };

    window.syncCnPreview = function() {
        var custSel = document.getElementById('cnCustomerId');
        var custOpt = custSel && custSel.selectedIndex >= 0 ? custSel.options[custSel.selectedIndex] : null;
        var custName = custOpt ? custOpt.text : 'Customer';
        var custAddr = custOpt ? (custOpt.dataset.address || '123 Business Park, Mumbai - 400001, India') : '';
        var custGstin = custOpt ? (custOpt.dataset.gstin || '27ABCDE1234F1Z5') : '';
        document.getElementById('cnCustomerAddress').textContent = custAddr;
        document.getElementById('docCnCustomerName').textContent = custName;
        document.getElementById('docCnCustomerAddress').textContent = custAddr;
        document.getElementById('docCnCustomerGstin').textContent = 'GSTIN: ' + custGstin;
        var cnNo = document.getElementById('cnNumber').value;
        var cnDate = fmtCnDate(document.getElementById('cnDate').value);
        var origNo = document.getElementById('cnOrigInvNo').value || '-';
        var origDate = fmtCnDate(document.getElementById('cnOrigInvDate').value);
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
            pdfInfo.innerHTML = '<div><strong>Customer:</strong> ' + escCn(custName) + '</div><div><strong>Credit Note Date:</strong> ' + escCn(cnDate) + '</div><div><strong>Reason:</strong> ' + escCn(reason) + '</div><div><strong>Total Credit:</strong> ' + escCn(document.getElementById('cnSummaryGrandTotal').textContent) + '</div>';
        }
    };

    window.onCnCustomerChange = function(preselectInvNo, preselectInvDate) {
        var custSel = document.getElementById('cnCustomerId');
        var invSel = document.getElementById('cnOrigInvNo');
        var wrap = document.getElementById('cnOrigInvWrap');
        if (!custSel || !invSel) { syncCnPreview(); return; }
        var matched = cnInvoices.filter(function(inv) { return String(inv.customer_id) === String(custSel.value); });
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
                var sel = preselectInvNo ? (inv.invoice_no === preselectInvNo ? ' selected' : '') : (i === 0 ? ' selected' : '');
                html += '<option value="' + escCn(inv.invoice_no) + '" data-date="' + escCn(d) + '"' + sel + '>' + escCn(inv.invoice_no) + '</option>';
            });
        } else if (preselectInvNo) {
            html = '<option value="' + escCn(preselectInvNo) + '" data-date="' + escCn(preselectInvDate || '') + '" selected>' + escCn(preselectInvNo) + '</option>';
        } else {
            html = '<option value="" data-date="">No invoices found</option>';
        }
        invSel.innerHTML = html;
        refreshCnSelects(wrap || document);
        onCnInvoiceChange(preselectInvDate);
    };

    window.onCnInvoiceChange = function(overrideDate) {
        var invSel = document.getElementById('cnOrigInvNo');
        var dateInp = document.getElementById('cnOrigInvDate');
        var dateDisp = document.getElementById('cnOrigInvDateDisplay');
        if (invSel && invSel.selectedIndex >= 0) {
            var opt = invSel.options[invSel.selectedIndex];
            var invDate = overrideDate || (opt ? (opt.dataset.date || '') : '');
            if (dateInp) dateInp.value = invDate;
            if (dateDisp) dateDisp.textContent = fmtCnDate(invDate);
        }
        syncCnPreview();
    };

    window.switchCnRightTab = function(tab) {
        var pBtn = document.getElementById('cnTabPreviewBtn'), dBtn = document.getElementById('cnTabPdfBtn');
        var docSheet = document.getElementById('cnDocSheet'), pdfSheet = document.getElementById('cnPdfSheet');
        if (tab === 'pdf') { pBtn.classList.remove('active'); dBtn.classList.add('active'); docSheet.style.display = 'none'; pdfSheet.style.display = 'flex'; }
        else { dBtn.classList.remove('active'); pBtn.classList.add('active'); pdfSheet.style.display = 'none'; docSheet.style.display = 'flex'; }
    };
    window.openCnPreviewModal = function() {
        document.getElementById('cnModalContent').innerHTML = document.getElementById('cnDocSheet').innerHTML;
        document.getElementById('cnPreviewModal').style.display = 'flex';
    };
    window.closeCnPreviewModal = function() { document.getElementById('cnPreviewModal').style.display = 'none'; };
    window.printCnDocument = function() {
        var sheet = document.getElementById('cnDocSheet');
        if (!sheet) return;
        var win = window.open('', '_blank', 'width=850,height=700');
        var printCss = '@page{size:A4 portrait;margin:14mm;}*{box-sizing:border-box;-webkit-print-color-adjust:exact;print-color-adjust:exact;}body{font-family:Inter,Arial,sans-serif;margin:0;padding:24px;color:#0F172A;background:#FFF;}.cn-print-wrap{max-width:740px;margin:0 auto;}.kan-cn-doc-top{display:flex;justify-content:space-between;align-items:flex-start;padding-bottom:12px;border-bottom:1px solid #E2E8F0;}.kan-cn-doc-brand img{height:28px !important;width:auto;display:block;}.kan-cn-doc-org{text-align:right;line-height:1.45;}.kan-cn-doc-strong{font-weight:700;font-size:13px;}.kan-cn-doc-muted{font-size:11px;color:#64748B;line-height:1.45;}.kan-cn-doc-lbl{font-size:11px;color:#64748B;}.kan-cn-doc-heading-bar{text-align:center;font-weight:800;font-size:16px;padding:9px 0;border-bottom:1px solid #E2E8F0;margin-bottom:14px;}.kan-cn-doc-meta-grid{display:flex;justify-content:space-between;gap:24px;margin-bottom:16px;}.kan-cn-doc-kv{min-width:250px;display:flex;flex-direction:column;gap:4px;font-size:11.5px;}.kan-cn-doc-kv>div{display:flex;justify-content:space-between;gap:16px;}.kan-cn-doc-kv span{color:#64748B;}.kan-cn-doc-kv strong{font-weight:600;text-align:right;}.kan-cn-doc-table{width:100%;border-collapse:collapse;margin-bottom:14px;}.kan-cn-doc-table th{background:#F8FAFC;color:#475569;font-size:11px;font-weight:700;padding:8px;border-top:1px solid #E2E8F0;border-bottom:1px solid #E2E8F0;}.kan-cn-doc-table td{font-size:11.5px;padding:8px;border-bottom:1px solid #F1F5F9;}.kan-cn-doc-totals{width:280px;margin-left:auto;display:flex;flex-direction:column;gap:6px;margin-bottom:14px;}.kan-cn-doc-tot-row{display:flex;justify-content:space-between;font-size:11.5px;color:#475569;padding:0 8px;}.kan-cn-doc-tot-final{display:flex;justify-content:space-between;font-size:12.5px;font-weight:700;color:#2563EB;background:#EFF6FF;padding:8px 10px;border-radius:6px;}.kan-cn-doc-reason-box{font-size:11.5px;padding-top:10px;border-top:1px solid #E2E8F0;margin-bottom:24px;}.kan-cn-doc-sysnote{color:#64748B;margin-top:4px;font-size:10.5px;}.kan-cn-doc-footer{display:flex;justify-content:space-between;align-items:flex-end;}.kan-cn-doc-qr svg{width:64px;height:64px;}.kan-cn-doc-sign-wrap{display:flex;align-items:center;gap:16px;}.kan-cn-doc-stamp{width:58px;height:58px;border:2px dashed #2563EB;border-radius:50%;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;line-height:1.2;font-size:6.5px;color:#2563EB;font-weight:700;transform:rotate(-8deg);}.kan-cn-doc-sign-box{text-align:center;}.kan-cn-doc-sign-lbl{font-size:10.5px;color:#475569;border-top:1px solid #CBD5E1;padding-top:4px;}@media print{body{padding:0;}}';
        win.document.write('<!DOCTYPE html><html><head><title>' + escCn(document.getElementById('cnNumber').value) + '</title><style>' + printCss + '</style></head><body><div class="cn-print-wrap">' + sheet.innerHTML + '</div></body></html>');
        win.document.close(); win.focus(); setTimeout(function() { win.print(); }, 250);
    };

    window.submitCreditNote = function(isDraft) {
        var customerId = document.getElementById('cnCustomerId').value;
        var cnDate = document.getElementById('cnDate').value;
        var reason = document.getElementById('cnReason').value;
        if (!customerId || !cnDate) {
            if (typeof window.showCompactToast === 'function') window.showCompactToast('Validation Error', 'Please select Customer and Credit Note Date.', 'error');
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

        var isEdit = Boolean(cnEditingId);
        var cnNo = document.getElementById('cnNumber').value;
        var custSel = document.getElementById('cnCustomerId');
        var custName = custSel && custSel.selectedIndex >= 0 ? custSel.options[custSel.selectedIndex].text : 'Customer';
        var origInvNo = document.getElementById('cnOrigInvNo').value || '—';
        var grandTotal = recalcCnTotals();
        var stLabel = isDraft ? 'Draft' : 'Issued';
        var stClass = isDraft ? 'draft' : 'issued';

        // 0ms Instant Toast + Optimistic Row Update + 0ms View Toggle (matching Invoices)
        var toastTitle = isDraft ? 'Draft Saved' : (isEdit ? 'Credit Note Updated' : 'Credit Note Created');
        var toastMsg = 'Credit Note ' + cnNo + (isDraft ? ' saved as draft.' : (isEdit ? ' updated successfully.' : ' created successfully.'));
        if (typeof window.showCompactToast === 'function') window.showCompactToast(toastTitle, toastMsg, 'success');

        var tempId = cnEditingId || ('temp_' + Date.now());
        var recObj = {
            id: tempId, invoice_no: cnNo, customer_id: customerId, display_customer: custName,
            date: cnDate, reason: reason, original_invoice_no: origInvNo === '—' ? '' : origInvNo,
            original_invoice_date: document.getElementById('cnOrigInvDate').value,
            payment_terms: document.getElementById('cnPaymentTerms').value,
            remarks: document.getElementById('cnRemarks').value,
            is_draft: isDraft ? 1 : 0, status: isDraft ? 0 : 1,
            status_label: stLabel, status_class: stClass, payable_amount: grandTotal, items: items
        };
        cnRecordsMap[tempId] = recObj;

        var tbody = document.getElementById('cnTableBody');
        var existingRow = isEdit ? tbody.querySelector('tr[data-id="' + cnEditingId + '"]') : null;
        var rowInner =
            '<td style="text-align:center;"><input type="checkbox" class="kan-cust-checkbox cn-row-checkbox" value="' + escCn(tempId) + '"></td>' +
            '<td><a href="javascript:void(0)" onclick="openCnForm(\'edit\', \'' + escCn(tempId) + '\')" style="font-weight:600;color:#2563EB;text-decoration:none;display:inline-flex;align-items:center;gap:6px;"><i class="bi bi-receipt-cutoff" style="font-size:13px;"></i> ' + escCn(cnNo) + '</a></td>' +
            '<td style="font-weight:500;color:#0F172A;">' + escCn(custName) + '</td>' +
            '<td style="color:#475569;">' + escCn(fmtCnDate(cnDate)) + '</td>' +
            '<td style="color:#475569;">' + escCn(origInvNo || '—') + '</td>' +
            '<td style="color:#334155;">' + escCn(reason) + '</td>' +
            '<td style="text-align:right;font-weight:600;color:#0F172A;">₹ ' + fmtCnNum(grandTotal) + '</td>' +
            '<td><span class="kan-cn-badge st-' + stClass + '">' + stLabel + '</span></td>' +
            '<td class="col-actions" style="text-align:center;"><div class="kan-dropdown-wrap">' +
                '<button type="button" class="kan-action-btn" onclick="toggleCnActionMenu(this, event)" title="Actions"><i class="bi bi-three-dots-vertical"></i></button>' +
                '<div class="kan-dropdown-menu">' +
                    '<a href="javascript:void(0)" class="kan-dropdown-item" onclick="closeAllCnActionMenus(); openCnForm(\'edit\', \'' + escCn(tempId) + '\')"><i class="bi bi-eye"></i> View Credit Note</a>' +
                    '<a href="javascript:void(0)" class="kan-dropdown-item" onclick="closeAllCnActionMenus(); openCnForm(\'edit\', \'' + escCn(tempId) + '\')"><i class="bi bi-pencil-square"></i> Edit Credit Note</a>' +
                    '<div style="height:1px;background:#F1F5F9;margin:3px 0;"></div>' +
                    '<a href="javascript:void(0)" class="kan-dropdown-item danger" data-id="' + escCn(tempId) + '" data-cn-no="' + escCn(cnNo) + '" onclick="deleteCreditNote(this)"><i class="bi bi-trash"></i> Delete</a>' +
                '</div></div></td>';

        if (existingRow) {
            existingRow.dataset.search = (cnNo + ' ' + custName + ' ' + origInvNo + ' ' + reason).toLowerCase();
            existingRow.dataset.status = stLabel;
            existingRow.dataset.customer = custName;
            existingRow.dataset.date = cnDate;
            existingRow.innerHTML = rowInner;
        } else if (tbody) {
            var newTr = document.createElement('tr');
            newTr.className = 'cn-data-row';
            newTr.dataset.id = tempId;
            newTr.dataset.search = (cnNo + ' ' + custName + ' ' + origInvNo + ' ' + reason).toLowerCase();
            newTr.dataset.status = stLabel;
            newTr.dataset.customer = custName;
            newTr.dataset.date = cnDate;
            newTr.innerHTML = rowInner;
            tbody.insertBefore(newTr, tbody.firstChild);
        }
        applyCnFilters(false);
        closeCnForm();

        var saveUrl = isEdit ? ("{{ url('sale/credit-notes') }}/" + cnEditingId + "/update") : "{{ url('sale/credit-notes/store') }}";
        fetch(saveUrl, {
            method: 'POST',
            keepalive: true,
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            body: JSON.stringify({
                credit_note_no: cnNo, customer_id: customerId, date: cnDate, reason: reason,
                original_invoice_no: origInvNo === '—' ? '' : origInvNo,
                original_invoice_date: document.getElementById('cnOrigInvDate').value,
                payment_terms: document.getElementById('cnPaymentTerms').value,
                remarks: document.getElementById('cnRemarks').value,
                is_draft: isDraft ? 1 : 0, status: isDraft ? 0 : 1, items: items
            })
        }).then(function(r) { return r.json(); }).then(function(data) {
            if (data && data.success && data.id) {
                var realId = data.id;
                recObj.id = realId;
                cnRecordsMap[realId] = recObj;
                var tr = tbody ? tbody.querySelector('tr[data-id="' + tempId + '"]') : null;
                if (tr) {
                    tr.dataset.id = realId;
                    tr.querySelectorAll('[onclick*="' + tempId + '"]').forEach(function(el) {
                        el.setAttribute('onclick', el.getAttribute('onclick').split(String(tempId)).join(String(realId)));
                    });
                    var delEl = tr.querySelector('[data-id="' + tempId + '"]');
                    if (delEl) delEl.dataset.id = realId;
                }
                if (window.KanInstantRouter) window.KanInstantRouter.clearCache();
            }
        }).catch(function() {});
    };

    var cnCustSel = document.getElementById('cnCustomerId');
    if (cnCustSel) cnCustSel.addEventListener('change', function() { onCnCustomerChange(); });
    var cnReasonSel = document.getElementById('cnReason');
    if (cnReasonSel) cnReasonSel.addEventListener('change', syncCnPreview);

    if (document.readyState !== 'loading') initCreditNotesIndex();
    else document.addEventListener('DOMContentLoaded', initCreditNotesIndex);
})();
</script>
@endpush
