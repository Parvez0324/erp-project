@extends('backEnd.master')

@section('mainContent')
@php
    $soRecordsJson = $orders->mapWithKeys(function ($o) {
        $meta = is_array($o->meta ?? null) ? $o->meta : [];
        return [$o->id => [
            'id' => $o->id,
            'invoice_no' => $o->invoice_no,
            'customer_id' => $o->customer_id,
            'display_customer' => $o->display_customer,
            'ref_no' => $o->ref_no ?? '',
            'date' => $o->date ? \Carbon\Carbon::parse($o->date)->format('Y-m-d') : date('Y-m-d'),
            'delivery_date' => $o->delivery_date ? \Carbon\Carbon::parse($o->delivery_date)->format('Y-m-d') : date('Y-m-d', strtotime('+7 days')),
            'sales_person_id' => $o->user_id ?? '',
            'sales_person_name' => $o->sales_person_name ?: 'Admin',
            'payment_terms' => $o->payment_terms ?? 'Net 30 Days',
            'shipping_method' => $meta['shipping_method'] ?? 'Courier',
            'shipping_address' => $meta['shipping_address'] ?? 'Same as billing address',
            'terms_conditions' => $meta['terms_conditions'] ?? '',
            'remarks' => $o->notes ?? '',
            'is_draft' => (int) $o->is_draft,
            'status' => (int) $o->status,
            'status_label' => $o->status_label,
            'status_class' => $o->status_class,
            'payable_amount' => (float) $o->payable_amount,
            'items' => $o->items ?? [],
        ]];
    });
@endphp
<style>
.kan-so-page { padding: 10px 20px 14px 20px; }
.kan-so-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; flex-wrap: wrap; }
.kan-so-header-left { display: flex; align-items: center; gap: 10px; }
.kan-so-back-btn { width: 32px; height: 32px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #334155 !important; display: inline-flex; align-items: center; justify-content: center; text-decoration: none !important; font-size: 14px; cursor: pointer; }
.kan-so-back-btn:hover { background: #F8FAFC; border-color: #CBD5E1; }
.kan-so-title { font-size: 18px !important; font-weight: 700 !important; color: #0F172A !important; margin: 0 !important; line-height: 1.2 !important; }
.kan-so-subtitle { font-size: 11.5px; color: #64748B; margin: 2px 0 0 0; }
.kan-so-header-actions { display: flex; align-items: center; gap: 8px; }
.kan-so-btn-outline { height: 34px; padding: 0 13px; border-radius: 8px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #1E293B; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; }
.kan-so-btn-primary { height: 34px; padding: 0 15px; border-radius: 8px; border: none; background: #2563EB; color: #FFFFFF; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; box-shadow: 0 1px 3px rgba(37, 99, 235, 0.25); }
.kan-so-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 12px 14px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03); }
.kan-so-card-title { font-size: 13.5px !important; font-weight: 700 !important; color: #0F172A !important; margin: 0 0 9px 0 !important; line-height: 1.25 !important; }
.kan-so-top-grid { display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr); gap: 12px; margin-bottom: 12px; }
.kan-so-cust-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 1.15fr) minmax(0, 0.9fr); gap: 12px; align-items: start; }
.kan-so-ord-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(0, 1.15fr); gap: 10px; }
.kan-so-field { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.kan-so-label { font-size: 11px; font-weight: 600; color: #475569; margin: 0; }
.kan-so-label .req { color: #EF4444; }
.kan-so-input-row { display: flex; align-items: center; gap: 6px; }
.kan-so-select-wrap, .kan-so-icon-box { position: relative; flex: 1; min-width: 0; }
.kan-so-field-icon { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 13px; color: #475569; pointer-events: none; z-index: 3; }
.kan-so-control { width: 100%; height: 34px !important; border: 1px solid #CBD5E1 !important; border-radius: 7px !important; background: #FFFFFF !important; padding: 0 10px !important; font-size: 12px !important; font-weight: 500; color: #0F172A !important; outline: none; box-sizing: border-box; }
.kan-so-page .kan-date-picker-wrap,
.kan-so-page .kan-date-picker-wrap > div,
.kan-so-page .kan-date-picker-wrap input[type="date"] { height: 34px !important; min-height: 34px !important; max-height: 34px !important; line-height: 32px !important; box-sizing: border-box !important; }
.kan-so-page .kan-date-picker-wrap > div { border-radius: 7px !important; padding: 0 10px !important; gap: 7px !important; }
.kan-so-page .kan-select-wrap { width: 100%; }
.kan-so-page .kan-select-btn { height: 34px !important; min-height: 34px !important; max-height: 34px !important; box-sizing: border-box !important; display: flex !important; align-items: center !important; border-radius: 7px !important; border: 1px solid #CBD5E1 !important; background: #FFFFFF !important; font-size: 12px !important; font-weight: 500 !important; color: #0F172A !important; padding: 0 10px !important; }
.kan-so-page .has-left-icon .kan-select-btn { padding-left: 30px !important; }
.kan-so-page .has-right-link .kan-select-btn { padding-right: 10px !important; }
.kan-so-page .has-right-link .kan-select-btn-text { padding-right: 26px !important; }
.kan-so-ext-btn-inside { position: absolute; right: 24px; top: 50%; transform: translateY(-50%); z-index: 4; width: 20px; height: 22px; display: inline-flex; align-items: center; justify-content: center; color: #2563EB !important; font-size: 11.5px; text-decoration: none !important; border-radius: 4px; }
.kan-so-static-text { font-size: 11.5px; color: #1E293B; line-height: 1.4; padding-top: 2px; }
.kan-so-items-card { margin-bottom: 12px; }
.kan-so-items-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px; gap: 10px; }
.kan-so-items-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.kan-so-btn-primary-sm { height: 30px; padding: 0 12px; border-radius: 7px; border: none; background: #2563EB; color: #FFFFFF; font-size: 11.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; }
.kan-so-table-wrap { width: 100%; overflow-x: auto; }
@media (min-width: 1100px) { .kan-so-table-wrap { overflow: visible !important; } }
.kan-so-items-table { width: 100%; border-collapse: collapse; table-layout: auto; }
.kan-so-items-table th { font-size: 10.5px !important; font-weight: 700 !important; color: #475569 !important; background: #F8FAFC !important; padding: 7px 5px !important; height: 30px !important; border-top: 1px solid #E2E8F0 !important; border-bottom: 1.5px solid #E2E8F0 !important; white-space: nowrap; }
.kan-so-items-table td { padding: 6px 5px !important; height: 38px !important; border-bottom: 1px solid #F1F5F9 !important; vertical-align: middle !important; font-size: 11.5px !important; }
.so-col-idx { text-align: center; font-weight: 600; color: #64748B; }
.kan-so-prod-cell { display: flex; align-items: center; gap: 6px; min-width: 0; }
.kan-so-prod-thumb { width: 22px; height: 22px; border-radius: 5px; color: #FFFFFF; font-size: 9px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }
.kan-so-cell-input { width: 100%; height: 28px !important; border: 1px solid #CBD5E1 !important; border-radius: 6px !important; background: #FFFFFF !important; padding: 0 7px !important; font-size: 11.5px !important; color: #0F172A !important; box-sizing: border-box; outline: none; }
.kan-so-items-table .so-desc-input,
.kan-so-items-table .so-hsn-input { border-color: transparent !important; background: transparent !important; padding: 0 2px !important; transition: border-color 0.15s ease, background 0.15s ease; }
.kan-so-items-table .so-desc-input:hover,
.kan-so-items-table .so-hsn-input:hover { border-color: #CBD5E1 !important; background: #FFFFFF !important; }
.kan-so-items-table .so-desc-input:focus,
.kan-so-items-table .so-hsn-input:focus { border-color: #2563EB !important; background: #FFFFFF !important; }
.kan-so-items-table .kan-select-btn { height: 28px !important; min-height: 28px !important; max-height: 28px !important; border-radius: 6px !important; font-size: 11.5px !important; padding: 0 7px !important; }
.so-num-input { text-align: right; }
.kan-so-qty-wrap { display: flex; align-items: center; border: 1px solid #CBD5E1; border-radius: 6px; overflow: visible !important; height: 28px; background: #FFFFFF; position: relative; }
.kan-so-qty-num { width: 42px; border: none !important; border-radius: 6px 0 0 6px !important; outline: none; padding: 0 3px !important; font-size: 11.5px !important; text-align: center; height: 26px !important; color: #0F172A; }
.kan-so-qty-unit-wrap { flex: 1; min-width: 52px; position: relative; }
.kan-so-qty-unit-wrap .kan-select-btn { height: 26px !important; min-height: 26px !important; max-height: 26px !important; border: none !important; border-left: 1px solid #E2E8F0 !important; border-radius: 0 6px 6px 0 !important; background: #F8FAFC !important; font-size: 11px !important; padding: 0 5px !important; }
.so-amt-cell { text-align: right; font-weight: 700 !important; color: #0F172A !important; }
.kan-so-del-btn { width: 28px; height: 28px; border-radius: 6px; border: none; background: transparent; color: #EF4444; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
.kan-so-notes-toggle-wrap { margin-top: 8px; }
.kan-so-notes-toggle { border: none; background: transparent; padding: 0; font-size: 12px; font-weight: 600; color: #2563EB; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; }
.kan-so-bottom-grid { display: grid; grid-template-columns: minmax(0, 1.55fr) minmax(0, 1fr); gap: 12px; align-items: stretch; }
.kan-so-add-top { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; margin-bottom: 10px; }
.kan-so-add-bottom { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.kan-so-textarea { width: 100%; height: 54px; min-height: 54px; border: 1px solid #CBD5E1; border-radius: 7px; padding: 7px 10px; font-size: 12px; color: #0F172A; resize: none; outline: none; box-sizing: border-box; font-family: inherit; }
.kan-so-summary-card { display: flex; flex-direction: column; justify-content: space-between; }
.kan-so-sum-rows { display: flex; flex-direction: column; gap: 7px; margin-bottom: 12px; }
.kan-so-sum-row { display: flex; align-items: center; justify-content: space-between; font-size: 12px; }
.kan-so-sum-lbl { color: #64748B; }
.kan-so-sum-val { font-weight: 600; color: #0F172A; }
.kan-so-total-bar { background: #2563EB; color: #FFFFFF; border-radius: 8px; padding: 9px 14px; display: flex; align-items: center; justify-content: space-between; font-size: 13px; font-weight: 700; margin-top: auto; }
.kan-so-modal-backdrop { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.45); z-index: 9999999 !important; display: flex; align-items: center; justify-content: center; padding: 16px; }
.kan-so-modal { background: #FFFFFF; border-radius: 12px; width: 100%; max-width: 680px; max-height: calc(100vh - 32px); display: flex; flex-direction: column; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2); overflow: hidden; }
.kan-so-modal-head { display: flex; align-items: center; justify-content: space-between; padding: 11px 16px; border-bottom: 1px solid #E2E8F0; }
.kan-so-modal-head h3 { margin: 0 !important; font-size: 14px !important; font-weight: 700 !important; color: #0F172A !important; }
.kan-so-modal-close { border: none; background: transparent; font-size: 20px; color: #64748B; cursor: pointer; }
.kan-so-modal-body { padding: 14px 16px; overflow-y: auto; flex: 1; min-height: 0; }
.kan-so-modal-foot { display: flex; justify-content: flex-end; gap: 8px; padding: 10px 16px; border-top: 1px solid #F1F5F9; background: #FFFFFF; }
@media (max-width: 1100px) { .kan-so-top-grid, .kan-so-bottom-grid { grid-template-columns: 1fr; } }
@media (max-width: 768px) { .kan-so-cust-grid, .kan-so-ord-grid, .kan-so-add-top, .kan-so-add-bottom { grid-template-columns: 1fr; } }
</style>
<div class="kan-customer-container" id="salesOrdersListView">
    <style>
        #salesOrdersTable {
            width: 100% !important;
            min-width: 0 !important;
            table-layout: fixed !important;
        }
        #salesOrdersTable th, #salesOrdersTable td {
            padding: 8px 8px !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        #salesOrdersTable th:nth-child(1), #salesOrdersTable td:nth-child(1) { width: 38px !important; }
        #salesOrdersTable th:nth-child(2), #salesOrdersTable td:nth-child(2) { width: 11% !important; }
        #salesOrdersTable th:nth-child(3), #salesOrdersTable td:nth-child(3) { width: 19% !important; }
        #salesOrdersTable th:nth-child(4), #salesOrdersTable td:nth-child(4) { width: 12% !important; }
        #salesOrdersTable th:nth-child(5), #salesOrdersTable td:nth-child(5) { width: 11% !important; }
        #salesOrdersTable th:nth-child(6), #salesOrdersTable td:nth-child(6) { width: 11% !important; }
        #salesOrdersTable th:nth-child(7), #salesOrdersTable td:nth-child(7) { width: 12% !important; }
        #salesOrdersTable th:nth-child(8), #salesOrdersTable td:nth-child(8) { width: 11% !important; }
        #salesOrdersTable th:nth-child(9), #salesOrdersTable td:nth-child(9) { width: 10% !important; }
        #salesOrdersTable th:nth-child(10), #salesOrdersTable td:nth-child(10) { width: 52px !important; min-width: 52px !important; max-width: 52px !important; overflow: visible !important; }
        .kan-cust-table-wrap::-webkit-scrollbar { height: 5px !important; }
        .kan-cust-table-wrap::-webkit-scrollbar-track { background: #F8FAFC !important; }
        .kan-cust-table-wrap::-webkit-scrollbar-thumb { background: #CBD5E1 !important; border-radius: 4px !important; }
        .kan-so-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.3;
        }
        .kan-so-badge.st-confirmed { background: #ECFDF5; color: #059669; }
        .kan-so-badge.st-pending   { background: #FEF3C7; color: #D97706; }
        .kan-so-badge.st-delivered { background: #EDE9FE; color: #7C3AED; }
        .kan-so-badge.st-draft     { background: #F1F5F9; color: #475569; }
        #salesOrdersListView .kan-cust-filter-bar {
            position: relative !important;
            z-index: 120 !important;
        }
        #salesOrdersListView .kan-filter-dropdown-wrap.open {
            z-index: 9999 !important;
        }
        #salesOrdersListView .kan-filter-dropdown-menu {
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
                <h1 class="kan-cust-title">Sales Orders</h1>
                <p class="kan-cust-subtitle">Manage customer sales orders, track fulfillment and create new orders</p>
            </div>
        </div>
        <div class="kan-cust-header-actions">
            <a href="{{ url('sale/orders-export') }}" class="kan-btn-outline-action" title="Export Sales Orders to CSV" target="_self" download>
                <i class="bi bi-download"></i> Export
            </a>
            <a href="javascript:void(0)" onclick="openSoForm('create')" class="kan-btn-primary-action">
                <i class="bi bi-plus-lg"></i> Create Sales Order <i class="bi bi-chevron-right" style="font-size: 10px; margin-left: 2px;"></i>
            </a>
        </div>
    </div>

    <!-- 2. 4 TOP METRIC SUMMARY CARDS -->
    <div class="kan-cust-metrics-grid">
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-blue">
                    <i class="bi bi-cart-check" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Orders</span>
                    <span class="kan-cust-metric-value" id="soKpiTotal">{{ $kpis['total_orders'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 12.5%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="soBlueSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#soBlueSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-green">
                    <span style="font-size: 20px; font-weight: 700; color: #FFFFFF; line-height: 1;">₹</span>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Order Value</span>
                    <span class="kan-cust-metric-value" id="soKpiValue">{{ $kpis['total_value'] ?? '₹ 0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 14.2%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="soGreenSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#soGreenSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-purple">
                    <i class="bi bi-check2-circle" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Confirmed Orders</span>
                    <span class="kan-cust-metric-value" id="soKpiConfirmed">{{ $kpis['confirmed_orders'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 10.1%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="soPurpleSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#soPurpleSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-orange">
                    <i class="bi bi-clock-history" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Pending / Drafts</span>
                    <span class="kan-cust-metric-value" id="soKpiPending">{{ $kpis['pending_orders'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend" style="color: #F97316; font-size: 11px; font-weight: 600;"><i class="bi bi-arrow-up-short"></i> 4.3%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="soOrangeSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#F97316" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#F97316" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#soOrangeSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <!-- 3. SEARCH & FILTER BAR -->
    <div class="kan-cust-filter-bar">
        <div class="kan-cust-filter-left">
            <div class="kan-cust-search-box" style="position: relative;">
                <i class="bi bi-search kan-cust-search-icon"></i>
                <input type="text" id="soSearchInput" class="kan-cust-search-input" placeholder="Search by order no, customer, ref no..." autocomplete="off">
                <button type="button" id="soSearchClearBtn" class="kan-search-clear-btn" onclick="clearSoSearch()" title="Clear search" style="display: none;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Status Dropdown -->
            <div class="kan-filter-dropdown-wrap" id="soDdWrapStatus">
                <input type="hidden" id="filterSoStatus" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleSoDropdown('soDdWrapStatus', event)">
                    <span id="soDdLabelStatus">All Status</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectSoOption('Status', '', 'All Status', this)">
                        <span>All Status</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectSoOption('Status', 'Confirmed', 'Confirmed', this)">
                        <span>Confirmed</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectSoOption('Status', 'Pending', 'Pending', this)">
                        <span>Pending</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectSoOption('Status', 'Delivered', 'Delivered', this)">
                        <span>Delivered</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectSoOption('Status', 'Draft', 'Draft', this)">
                        <span>Draft</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                </div>
            </div>

            <!-- Customer Dropdown -->
            <div class="kan-filter-dropdown-wrap" id="soDdWrapCustomer">
                <input type="hidden" id="filterSoCustomer" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleSoDropdown('soDdWrapCustomer', event)">
                    <span id="soDdLabelCustomer">All Customers</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectSoOption('Customer', '', 'All Customers', this)">
                        <span>All Customers</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @foreach($customers as $cust)
                    <div class="kan-filter-dropdown-item" data-val="{{ $cust->name }}" onclick="selectSoOption('Customer', this.dataset.val, this.dataset.val, this)">
                        <span>{{ $cust->name }}</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Dynamic Date Picker Field (Exact match to Invoices Index) -->
            <div class="kan-date-filter-box" id="soDateFilterBox" style="display: inline-flex; align-items: center; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 8px; height: 32px; gap: 6px; box-sizing: border-box;">
                <i class="bi bi-calendar3" style="font-size: 11px; color: #64748B;"></i>
                <input type="date" id="filterSoDateInput" class="kan-filter-date-input" style="border: none; outline: none; background: transparent; font-size: 11px; font-weight: 500; color: #334155; cursor: pointer; padding: 0; font-family: inherit; width: 110px;" onchange="applySoFilters(true)" title="Filter by order date">
                <button type="button" id="clearSoDateBtn" onclick="clearSoDateInput()" style="display: none; border: none; background: transparent; color: #94A3B8; cursor: pointer; padding: 0; font-size: 13px; line-height: 1;" title="Clear date">&times;</button>
            </div>
        </div>

        <div class="kan-cust-filter-right">
            <button type="button" class="kan-cust-clear-btn" onclick="clearSoFilters()">
                <i class="bi bi-arrow-counterclockwise"></i> Clear Filters
            </button>
        </div>
    </div>

    <!-- 4. SALES ORDERS DATA TABLE -->
    <div class="kan-cust-table-card">
        <div class="kan-cust-table-wrap">
            <table class="kan-cust-table" id="salesOrdersTable">
                <thead>
                    <tr>
                        <th style="width: 36px; min-width: 36px; max-width: 36px; text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox" id="selectAllSoCheckbox">
                        </th>
                        <th class="sortable" onclick="sortOrdersTable(1, 'text')" style="cursor: pointer;">Order No. <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th class="sortable" onclick="sortOrdersTable(2, 'text')" style="cursor: pointer;">Customer <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th>Reference No.</th>
                        <th class="sortable" onclick="sortOrdersTable(4, 'date')" style="cursor: pointer;">Order Date <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th class="sortable" onclick="sortOrdersTable(5, 'date')" style="cursor: pointer;">Delivery Date <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th>Sales Person</th>
                        <th class="sortable" onclick="sortOrdersTable(7, 'num')" style="text-align: right; cursor: pointer;">Amount <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th>Status</th>
                        <th class="col-actions" style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="soTableBody">
                    @foreach($orders as $order)
                    <tr class="so-data-row"
                        data-id="{{ $order->id }}"
                        data-search="{{ strtolower(($order->invoice_no ?? '') . ' ' . $order->display_customer . ' ' . ($order->ref_no ?? '') . ' ' . ($order->sales_person_name ?? '')) }}"
                        data-status="{{ $order->status_label }}"
                        data-customer="{{ $order->display_customer }}"
                        data-date="{{ $order->date }}">
                        <td style="text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox so-row-checkbox" value="{{ $order->id }}">
                        </td>
                        <td>
                            <a href="javascript:void(0)" onclick="openSoForm('edit', {{ $order->id }})" style="font-weight: 600; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="bi bi-file-earmark-text" style="font-size: 13px;"></i>
                                {{ $order->invoice_no }}
                            </a>
                        </td>
                        <td style="font-weight: 500; color: #0F172A;">{{ $order->display_customer }}</td>
                        <td style="color: #64748B;">{{ $order->ref_no ?: '—' }}</td>
                        <td style="color: #475569;">{{ \Carbon\Carbon::parse($order->date)->format('M d, Y') }}</td>
                        <td style="color: #475569;">{{ \Carbon\Carbon::parse($order->delivery_date)->format('M d, Y') }}</td>
                        <td style="color: #334155;">{{ $order->sales_person_name ?: 'Admin' }}</td>
                        <td style="text-align: right; font-weight: 600; color: #0F172A;">₹ {{ number_format((float)$order->payable_amount, 2) }}</td>
                        <td>
                            <span class="kan-so-badge st-{{ $order->status_class }}">{{ $order->status_label }}</span>
                        </td>
                        <td class="col-actions" style="text-align: center;">
                            <div class="kan-dropdown-wrap">
                                <button type="button" class="kan-action-btn" onclick="toggleSoActionMenu(this, event)" title="Actions">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <div class="kan-dropdown-menu">
                                    <a href="javascript:void(0)" class="kan-dropdown-item" onclick="closeAllSoActionMenus(); openSoForm('edit', {{ $order->id }})">
                                        <i class="bi bi-eye"></i> View Order
                                    </a>
                                    <a href="javascript:void(0)" class="kan-dropdown-item" onclick="closeAllSoActionMenus(); openSoForm('edit', {{ $order->id }})">
                                        <i class="bi bi-pencil-square"></i> Edit Order
                                    </a>
                                    <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                                    <a href="javascript:void(0)" class="kan-dropdown-item danger" data-id="{{ $order->id }}" data-order-no="{{ $order->invoice_no }}" onclick="deleteSalesOrder(this)">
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

        <div class="kan-cust-table-footer" id="soTableFooter">
            <div class="kan-cust-footer-info" id="soPaginationInfo">
                Showing {{ $orders->count() }} of {{ $orders->count() }} sales orders
            </div>
            <div class="kan-cust-pagination" id="soPaginationControls"></div>
        </div>
    </div>
</div>

<!-- INLINE 0ms SPA SALES ORDER CREATE / EDIT FORM -->
<div class="kan-so-page" id="salesOrderFormView" style="display: none;">
    <div class="kan-so-header">
        <div class="kan-so-header-left">
            <button type="button" class="kan-so-back-btn" onclick="closeSoForm()" title="Back to Sales Orders">
                <i class="bi bi-arrow-left"></i>
            </button>
            <div>
                <h1 class="kan-so-title" id="soFormHeading">Create Sales Order</h1>
                <p class="kan-so-subtitle">Convert your quotation or create a new sales order</p>
            </div>
        </div>
        <div class="kan-so-header-actions">
            <button type="button" class="kan-so-btn-outline" id="soSaveDraftBtn" onclick="submitSalesOrder(1)"><i class="bi bi-floppy"></i> Save Draft</button>
            <button type="button" class="kan-so-btn-outline" onclick="openSoPreviewModal()"><i class="bi bi-eye"></i> Preview</button>
            <button type="button" class="kan-so-btn-primary" id="soSubmitBtn" onclick="submitSalesOrder(0)">Create Sales Order <i class="bi bi-arrow-right"></i></button>
        </div>
    </div>

    <input type="hidden" id="soOrderNo" value="{{ $nextOrderNo }}">
    <div class="kan-so-top-grid">
        <div class="kan-so-card">
            <h2 class="kan-so-card-title">Customer Details</h2>
            <div class="kan-so-cust-grid">
                <div class="kan-so-field">
                    <label class="kan-so-label">Customer <span class="req">*</span></label>
                    <div class="kan-so-input-row">
                        <div class="kan-so-select-wrap has-left-icon has-right-link">
                            <i class="bi bi-person-circle kan-so-field-icon"></i>
                            <select id="soCustomerId" class="kan-so-control has-icon kan-custom-select-source" required>
                                @foreach($customers as $c)
                                <option value="{{ $c->id }}" data-address="{{ $c->address ?: '123 Business Park, Mumbai - 400001, India' }}" data-gstin="{{ $c->tax_number ?: '27ABCDE1234F1Z5' }}">{{ $c->name ?: $c->business_name }}</option>
                                @endforeach
                            </select>
                            <a href="{{ url('sale/customers') }}" class="kan-so-ext-btn-inside" title="View Customers" onclick="event.stopPropagation();"><i class="bi bi-box-arrow-up-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="kan-so-field">
                    <label class="kan-so-label">Customer Address</label>
                    <div class="kan-so-static-text" id="soCustomerAddress">-</div>
                </div>
                <div class="kan-so-field">
                    <label class="kan-so-label">GSTIN</label>
                    <div class="kan-so-static-text" id="soCustomerGstin">-</div>
                </div>
            </div>
        </div>

        <div class="kan-so-card">
            <h2 class="kan-so-card-title">Order Details</h2>
            <div class="kan-so-ord-grid">
                <div class="kan-so-field">
                    <label class="kan-so-label">Order Date <span class="req">*</span></label>
                    <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openSoDatePicker('soOrderDate')">
                        <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 10px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 7px; box-sizing: border-box;">
                            <i class="bi bi-calendar3" style="font-size: 13px; color: #475569; flex-shrink: 0;"></i>
                            <span id="soOrderDateDisplay" style="font-size: 12px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ \Carbon\Carbon::now()->format('M d, Y') }}</span>
                        </div>
                        <input type="date" id="soOrderDate" value="{{ date('Y-m-d') }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncSoDateDisplay(this, 'soOrderDateDisplay')" onclick="openSoDatePicker('soOrderDate')">
                    </div>
                </div>
                <div class="kan-so-field">
                    <label class="kan-so-label">Delivery Date <span class="req">*</span></label>
                    <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openSoDatePicker('soDeliveryDate')">
                        <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 10px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 7px; box-sizing: border-box;">
                            <i class="bi bi-calendar3" style="font-size: 13px; color: #475569; flex-shrink: 0;"></i>
                            <span id="soDeliveryDateDisplay" style="font-size: 12px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ \Carbon\Carbon::now()->addDays(7)->format('M d, Y') }}</span>
                        </div>
                        <input type="date" id="soDeliveryDate" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncSoDateDisplay(this, 'soDeliveryDateDisplay')" onclick="openSoDatePicker('soDeliveryDate')">
                    </div>
                </div>
                <div class="kan-so-field">
                    <label class="kan-so-label">Sales Person</label>
                    <div class="kan-so-icon-box has-left-icon">
                        <i class="bi bi-person kan-so-field-icon"></i>
                        <select id="soSalesPersonId" class="kan-so-control has-icon kan-custom-select-source">
                            @foreach($salesPersons as $sp)
                            <option value="{{ $sp->id }}">{{ $sp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="kan-so-card kan-so-items-card">
        <div class="kan-so-items-head">
            <h2 class="kan-so-card-title" style="margin-bottom: 0 !important;">Order Items</h2>
            <div class="kan-so-items-actions">
                <button type="button" class="kan-so-btn-primary-sm" onclick="addSoItemRow(null, true)"><i class="bi bi-plus-lg"></i> Add Product</button>
            </div>
        </div>
        <div class="kan-so-table-wrap">
            <table class="kan-so-items-table" id="soItemsTable">
                <thead>
                    <tr>
                        <th style="width: 24px; text-align: center;">#</th>
                        <th style="min-width: 160px;">Product</th>
                        <th style="min-width: 130px;">Description</th>
                        <th style="width: 66px;">HSN/SAC</th>
                        <th style="width: 104px;">Qty</th>
                        <th style="width: 82px; text-align: right;">Unit Price (₹)</th>
                        <th style="width: 72px; text-align: right;">Discount (%)</th>
                        <th style="width: 68px;">Tax (%)</th>
                        <th style="width: 84px; text-align: right;">Amount (₹)</th>
                        <th style="width: 42px; text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody id="soItemsBody"></tbody>
            </table>
        </div>
        <div class="kan-so-notes-toggle-wrap">
            <button type="button" class="kan-so-notes-toggle" onclick="toggleSoTermsBox()"><i class="bi bi-file-text"></i> Add Notes / Terms &amp; Conditions</button>
            <div id="soTermsBox" style="display: none; margin-top: 8px;">
                <textarea id="soTermsInput" class="kan-so-textarea" rows="2" placeholder="Enter standard terms, warranty, or delivery conditions..."></textarea>
            </div>
        </div>
    </div>

    <div class="kan-so-bottom-grid">
        <div class="kan-so-card">
            <h2 class="kan-so-card-title">Additional Details</h2>
            <div class="kan-so-add-top">
                <div class="kan-so-field">
                    <label class="kan-so-label">Payment Terms <span class="req">*</span></label>
                    <select id="soPaymentTerms" class="kan-so-control kan-custom-select-source">
                        @foreach(['Net 30 Days', 'Net 15 Days', 'Due on Receipt', '50% Advance', 'Net 45 Days'] as $pt)
                        <option value="{{ $pt }}">{{ $pt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="kan-so-field">
                    <label class="kan-so-label">Reference No.</label>
                    <input type="text" id="soRefNo" class="kan-so-control" value="REF-{{ date('Y') }}-1120" placeholder="e.g. REF-2026-1120">
                </div>
                <div class="kan-so-field">
                    <label class="kan-so-label">Shipping Method</label>
                    <div class="kan-so-icon-box has-left-icon">
                        <i class="bi bi-truck kan-so-field-icon"></i>
                        <select id="soShippingMethod" class="kan-so-control has-icon kan-custom-select-source">
                            @foreach(['Courier', 'Standard Freight', 'Express Air', 'Self Pickup'] as $sm)
                            <option value="{{ $sm }}">{{ $sm }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="kan-so-add-bottom">
                <div class="kan-so-field"><label class="kan-so-label">Remarks</label><textarea id="soRemarks" class="kan-so-textarea" placeholder="Thank you for your business!">Thank you for your business!</textarea></div>
                <div class="kan-so-field"><label class="kan-so-label">Shipping Address</label><textarea id="soShippingAddress" class="kan-so-textarea" placeholder="Same as billing address">Same as billing address</textarea></div>
            </div>
        </div>

        <div class="kan-so-card kan-so-summary-card">
            <div>
                <h2 class="kan-so-card-title">Summary</h2>
                <div class="kan-so-sum-rows">
                    <div class="kan-so-sum-row"><span class="kan-so-sum-lbl">Sub Total</span><span class="kan-so-sum-val" id="soSumSubtotal">₹ 0.00</span></div>
                    <div class="kan-so-sum-row"><span class="kan-so-sum-lbl">Discount</span><span class="kan-so-sum-val" id="soSumDiscount">₹ 0.00</span></div>
                    <div class="kan-so-sum-row"><span class="kan-so-sum-lbl" id="soSumTaxLabel">Tax (5%)</span><span class="kan-so-sum-val" id="soSumTax">₹ 0.00</span></div>
                </div>
            </div>
            <div class="kan-so-total-bar"><span class="kan-so-total-lbl">Total Amount</span><span class="kan-so-total-val" id="soSumTotal">₹ 0.00</span></div>
        </div>
    </div>
</div>

<div class="kan-so-modal-backdrop" id="soPreviewModal" style="display: none;" onclick="if(event.target === this) document.getElementById('soPreviewModal').style.display='none'">
    <div class="kan-so-modal">
        <div class="kan-so-modal-head"><h3>Sales Order Preview</h3><button type="button" class="kan-so-modal-close" onclick="document.getElementById('soPreviewModal').style.display='none'">&times;</button></div>
        <div class="kan-so-modal-body" id="soPreviewModalBody"></div>
        <div class="kan-so-modal-foot"><button type="button" class="kan-so-btn-primary" onclick="document.getElementById('soPreviewModal').style.display='none'">Close</button></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    var currentPage = 1;
    var pageSize = 10;

    var soSortDir = {};
    window.sortOrdersTable = function(colIdx, type) {
        var tbody = document.getElementById('soTableBody');
        if (!tbody) return;
        var rows = Array.from(tbody.querySelectorAll('tr.so-data-row'));
        soSortDir[colIdx] = soSortDir[colIdx] === 'asc' ? 'desc' : 'asc';
        var dir = soSortDir[colIdx] === 'asc' ? 1 : -1;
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
        applySoFilters(false);
    };

    function getRows() {
        return Array.from(document.querySelectorAll('#soTableBody tr.so-data-row'));
    }

    window.toggleSoDropdown = function(wrapId, e) {
        if (e) e.stopPropagation();
        if (typeof window.closeAllSoActionMenus === 'function') window.closeAllSoActionMenus();
        var wrap = document.getElementById(wrapId);
        if (!wrap) return;
        var wasOpen = wrap.classList.contains('open');
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) { w.classList.remove('open'); });
        if (!wasOpen) wrap.classList.add('open');
    };

    window.selectSoOption = function(field, val, label, itemEl) {
        var input = document.getElementById('filterSo' + field);
        var lbl = document.getElementById('soDdLabel' + field);
        if (input) input.value = val;
        if (lbl) lbl.textContent = label;
        var wrap = itemEl ? itemEl.closest('.kan-filter-dropdown-wrap') : null;
        if (wrap) {
            wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(function(i) { i.classList.remove('selected'); });
            if (itemEl) itemEl.classList.add('selected');
            wrap.classList.remove('open');
        }
        applySoFilters(true);
    };

    window.clearSoSearch = function() {
        var inp = document.getElementById('soSearchInput');
        if (inp) inp.value = '';
        var clr = document.getElementById('soSearchClearBtn');
        if (clr) clr.style.display = 'none';
        applySoFilters(true);
    };

    window.clearSoDateInput = function() {
        var inp = document.getElementById('filterSoDateInput');
        if (inp) inp.value = '';
        var btn = document.getElementById('clearSoDateBtn');
        if (btn) btn.style.display = 'none';
        applySoFilters(true);
    };

    window.clearSoFilters = function() {
        var s = document.getElementById('soSearchInput');
        if (s) s.value = '';
        var sc = document.getElementById('soSearchClearBtn');
        if (sc) sc.style.display = 'none';
        var d = document.getElementById('filterSoDateInput');
        if (d) d.value = '';
        var dc = document.getElementById('clearSoDateBtn');
        if (dc) dc.style.display = 'none';

        var st = document.getElementById('filterSoStatus');
        if (st) st.value = '';
        var stl = document.getElementById('soDdLabelStatus');
        if (stl) stl.textContent = 'All Status';

        var cu = document.getElementById('filterSoCustomer');
        if (cu) cu.value = '';
        var cul = document.getElementById('soDdLabelCustomer');
        if (cul) cul.textContent = 'All Customers';

        document.querySelectorAll('#salesOrdersListView .kan-filter-dropdown-menu').forEach(function(menu) {
            var items = menu.querySelectorAll('.kan-filter-dropdown-item');
            items.forEach(function(it, i) { it.classList.toggle('selected', i === 0); });
        });

        applySoFilters(true);
    };

    window.applySoFilters = function(resetPage) {
        if (resetPage) currentPage = 1;
        var q = (document.getElementById('soSearchInput')?.value || '').trim().toLowerCase();
        var st = document.getElementById('filterSoStatus')?.value || '';
        var cu = document.getElementById('filterSoCustomer')?.value || '';
        var dt = document.getElementById('filterSoDateInput')?.value || '';

        var clrSearch = document.getElementById('soSearchClearBtn');
        if (clrSearch) clrSearch.style.display = q ? 'inline-flex' : 'none';
        var clrDate = document.getElementById('clearSoDateBtn');
        if (clrDate) clrDate.style.display = dt ? 'inline-block' : 'none';

        var rows = getRows();
        var matched = [];
        rows.forEach(function(row) {
            var rSearch = row.getAttribute('data-search') || '';
            var rStatus = row.getAttribute('data-status') || '';
            var rCust = row.getAttribute('data-customer') || '';
            var rDate = row.getAttribute('data-date') || '';

            var ok = (!q || rSearch.includes(q)) &&
                     (!st || rStatus === st) &&
                     (!cu || rCust === cu) &&
                     (!dt || rDate === dt);
            if (ok) {
                matched.push(row);
            } else {
                row.style.display = 'none';
            }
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
            window.kanToggleEmptyTableRow('soTableBody', totalMatched, 'No sales orders match your current search or filters.', 'clearSoFilters');
        }

        var info = document.getElementById('soPaginationInfo');
        if (info) {
            if (totalMatched === 0) {
                info.textContent = 'Showing 0 sales orders';
            } else {
                info.textContent = 'Showing ' + (startIdx + 1) + ' to ' + Math.min(endIdx, totalMatched) + ' of ' + totalMatched + ' sales orders';
            }
        }
    };

    var activeSoWrap = null;
    var activeSoMenu = null;

    window.closeAllSoActionMenus = function() {
        if (activeSoMenu && activeSoWrap) {
            activeSoWrap.appendChild(activeSoMenu);
            activeSoMenu.style.removeProperty('display');
            activeSoMenu.style.removeProperty('position');
            activeSoMenu.style.removeProperty('top');
            activeSoMenu.style.removeProperty('bottom');
            activeSoMenu.style.removeProperty('left');
            activeSoMenu.style.removeProperty('right');
            activeSoMenu.style.removeProperty('z-index');
            activeSoMenu.style.removeProperty('flex-direction');
            activeSoWrap.classList.remove('open');
            activeSoWrap.classList.remove('dropup');
        }
        document.querySelectorAll('body > .kan-dropdown-menu').forEach(function(m) {
            m.remove();
        });
        activeSoWrap = null;
        activeSoMenu = null;
    };

    window.toggleSoActionMenu = function(btn, e) {
        if (e) {
            e.stopPropagation();
            e.preventDefault();
        }
        var wrap = btn.closest('.kan-dropdown-wrap');
        if (!wrap) return;
        var menu = wrap.querySelector('.kan-dropdown-menu') || activeSoMenu;
        if (!menu) return;

        var wasOpen = wrap.classList.contains('open');
        closeAllSoActionMenus();

        if (!wasOpen) {
            activeSoWrap = wrap;
            activeSoMenu = menu;
            wrap.classList.add('open');

            document.body.appendChild(menu);
            menu.style.setProperty('display', 'flex', 'important');
            menu.style.setProperty('position', 'fixed', 'important');
            menu.style.setProperty('z-index', '99999999', 'important');
            menu.style.setProperty('flex-direction', 'column', 'important');

            var rect = btn.getBoundingClientRect();
            var menuHeight = menu.offsetHeight || 130;
            var spaceBelow = window.innerHeight - rect.bottom;
            if (spaceBelow < (menuHeight + 16) && rect.top > menuHeight) {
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

    window.deleteSalesOrder = function(btn) {
        var id = btn && btn.dataset ? btn.dataset.id : null;
        var orderNo = btn && btn.dataset ? btn.dataset.orderNo : '';
        closeAllSoActionMenus();
        if (!id) return;
        if (!confirm('Delete sales order ' + orderNo + '?')) return;
        fetch('{{ url("sale/orders") }}/' + id, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function(r) { return r.json(); })
        .then(function(res) {
            if (res.success) {
                var row = document.querySelector('#soTableBody tr[data-id="' + id + '"]');
                if (row) row.remove();
                applySoFilters(false);
                if (window.KanInstantRouter) window.KanInstantRouter.clearCache();
                if (typeof window.showCompactToast === 'function') {
                    window.showCompactToast('Order Deleted', 'Sales order ' + orderNo + ' deleted successfully.', 'success');
                }
            } else {
                if (typeof window.showCompactToast === 'function') {
                    window.showCompactToast('Delete Failed', res.message || 'Could not delete sales order.', 'error');
                }
            }
        })
        .catch(function() {
            if (typeof window.showCompactToast === 'function') {
                window.showCompactToast('Error', 'Error deleting sales order.', 'error');
            }
        });
    };

    function initSalesOrdersIndex() {
        try {
            var pending = sessionStorage.getItem('kan_so_pending_toast');
            if (pending) {
                sessionStorage.removeItem('kan_so_pending_toast');
                var t = JSON.parse(pending);
                if (t && typeof window.showCompactToast === 'function') {
                    window.showCompactToast(t.title || 'Success', t.message || '', t.type || 'success');
                }
            }
        } catch (e) {}
        var searchInp = document.getElementById('soSearchInput');
        if (searchInp) {
            searchInp.addEventListener('input', function() { applySoFilters(true); });
        }
        var selAll = document.getElementById('selectAllSoCheckbox');
        if (selAll) {
            selAll.addEventListener('change', function() {
                document.querySelectorAll('.so-row-checkbox').forEach(function(cb) {
                    if (cb.closest('tr').style.display !== 'none') cb.checked = selAll.checked;
                });
            });
        }
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.kan-dropdown-wrap') && !e.target.closest('.kan-dropdown-menu')) {
                closeAllSoActionMenus();
            }
            if (!e.target.closest('.kan-filter-dropdown-wrap')) {
                document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) { w.classList.remove('open'); });
            }
        });
        window.addEventListener('scroll', function() {
            closeAllSoActionMenus();
        }, true);
        applySoFilters(true);
    }

    // =========================================================================
    // 0ms INLINE SPA SALES ORDER FORM CONTROLLER
    // =========================================================================
    var soProductsCatalog = @json($products ?? []);
    var soRecordsMap = @json($soRecordsJson ?? (object)[]);
    var nextOrderNoDefault = @json($nextOrderNo ?? 'SO-2026-12-0001');
    var soEditingId = null;
    var soUnits = ['Pcs', 'Set', 'Box', 'Kg', 'Meter', 'Hrs'];
    var soTaxes = [0, 5, 12, 18, 28];
    var soSwatches = ['#7C2D12', '#1E3A8A', '#065F46', '#6B21A8', '#9A3412'];

    function escSo(str) { return String(str == null ? '' : str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
    function fmtSoNum(n) { return Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); }
    function fmtSoDate(val) {
        if (!val) return '-';
        var d = new Date(val + 'T00:00:00');
        return isNaN(d.getTime()) ? val : d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
    }
    function setSoSelectValue(selId, val) {
        var sel = document.getElementById(selId);
        if (!sel) return;
        sel.value = val;
        var wrap = sel.closest('.kan-select-wrap') || sel.parentElement;
        if (wrap && wrap.querySelector('.kan-select-btn-text')) {
            var opt = sel.options[sel.selectedIndex];
            if (opt) wrap.querySelector('.kan-select-btn-text').textContent = opt.text;
        }
    }
    window.openSoDatePicker = function(id) {
        var el = document.getElementById(id);
        if (!el) return;
        try { if (typeof el.showPicker === 'function') el.showPicker(); else el.focus(); } catch (e) { el.focus(); }
    };
    window.syncSoDateDisplay = function(inputEl, displayId) {
        var sp = document.getElementById(displayId);
        if (sp && inputEl) sp.textContent = fmtSoDate(inputEl.value);
    };
    window.toggleSoTermsBox = function() {
        var b = document.getElementById('soTermsBox');
        if (b) b.style.display = (b.style.display === 'none' || !b.style.display) ? 'block' : 'none';
    };

    function syncSoCustomerMeta() {
        var sel = document.getElementById('soCustomerId');
        var opt = sel && sel.selectedIndex >= 0 ? sel.options[sel.selectedIndex] : null;
        if (!opt) return;
        document.getElementById('soCustomerAddress').textContent = opt.dataset.address || '-';
        document.getElementById('soCustomerGstin').textContent = opt.dataset.gstin || '-';
    }

    window.openSoForm = function(mode, id) {
        var listView = document.getElementById('salesOrdersListView');
        var formView = document.getElementById('salesOrderFormView');
        if (!listView || !formView) return;
        listView.style.setProperty('display', 'none', 'important');
        formView.style.setProperty('display', 'block', 'important');
        window.scrollTo({ top: 0, left: 0, behavior: 'instant' });

        var tbody = document.getElementById('soItemsBody');
        if (tbody) tbody.innerHTML = '';

        if (mode === 'edit' && id && soRecordsMap[id]) {
            var rec = soRecordsMap[id];
            soEditingId = rec.id;
            document.getElementById('soFormHeading').textContent = 'Edit Sales Order';
            document.getElementById('soSubmitBtn').innerHTML = 'Update Sales Order <i class="bi bi-arrow-right"></i>';
            document.getElementById('soOrderNo').value = rec.invoice_no || nextOrderNoDefault;
            document.getElementById('soOrderDate').value = rec.date || '{{ date("Y-m-d") }}';
            document.getElementById('soOrderDateDisplay').textContent = fmtSoDate(document.getElementById('soOrderDate').value);
            document.getElementById('soDeliveryDate').value = rec.delivery_date || '{{ date("Y-m-d", strtotime("+7 days")) }}';
            document.getElementById('soDeliveryDateDisplay').textContent = fmtSoDate(document.getElementById('soDeliveryDate').value);
            setSoSelectValue('soCustomerId', rec.customer_id);
            if (rec.sales_person_id) setSoSelectValue('soSalesPersonId', rec.sales_person_id);
            setSoSelectValue('soPaymentTerms', rec.payment_terms || 'Net 30 Days');
            setSoSelectValue('soShippingMethod', rec.shipping_method || 'Courier');
            document.getElementById('soRefNo').value = rec.ref_no || '';
            document.getElementById('soRemarks').value = rec.remarks || 'Thank you for your business!';
            document.getElementById('soShippingAddress').value = rec.shipping_address || 'Same as billing address';
            document.getElementById('soTermsInput').value = rec.terms_conditions || '';
            document.getElementById('soTermsBox').style.display = rec.terms_conditions ? 'block' : 'none';
            if (rec.items && rec.items.length > 0) rec.items.forEach(function(it) { addSoItemRow(it, false); });
            else addSoItemRow(null, false);
        } else {
            soEditingId = null;
            document.getElementById('soFormHeading').textContent = 'Create Sales Order';
            document.getElementById('soSubmitBtn').innerHTML = 'Create Sales Order <i class="bi bi-arrow-right"></i>';
            document.getElementById('soOrderNo').value = nextOrderNoDefault;
            document.getElementById('soOrderDate').value = '{{ date("Y-m-d") }}';
            document.getElementById('soOrderDateDisplay').textContent = fmtSoDate('{{ date("Y-m-d") }}');
            document.getElementById('soDeliveryDate').value = '{{ date("Y-m-d", strtotime("+7 days")) }}';
            document.getElementById('soDeliveryDateDisplay').textContent = fmtSoDate('{{ date("Y-m-d", strtotime("+7 days")) }}');
            var firstC = document.getElementById('soCustomerId').options[0];
            if (firstC) setSoSelectValue('soCustomerId', firstC.value);
            setSoSelectValue('soPaymentTerms', 'Net 30 Days');
            setSoSelectValue('soShippingMethod', 'Courier');
            document.getElementById('soRefNo').value = 'REF-{{ date("Y") }}-1120';
            document.getElementById('soRemarks').value = 'Thank you for your business!';
            document.getElementById('soShippingAddress').value = 'Same as billing address';
            document.getElementById('soTermsInput').value = '';
            document.getElementById('soTermsBox').style.display = 'none';
            addSoItemRow(null, false);
        }

        if (typeof window.initKanCustomSelects === 'function') window.initKanCustomSelects(formView);
        syncSoCustomerMeta();
        recalcSoTotals();
    };

    window.closeSoForm = function() {
        document.getElementById('salesOrderFormView').style.setProperty('display', 'none', 'important');
        document.getElementById('salesOrdersListView').style.setProperty('display', 'block', 'important');
        window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
    };

    window.addSoItemRow = function(itemData, showToast) {
        var tbody = document.getElementById('soItemsBody');
        if (!tbody) return;
        var rowIndex = tbody.querySelectorAll('tr.so-item-row').length;
        var defProd = soProductsCatalog[0] || { id: 1, product_name: '', description: '', product_sku: '', price: 0, unit_name: 'Pcs' };
        var pid = itemData ? itemData.product_id : defProd.id;
        var prodName = itemData ? itemData.product_name : (rowIndex === 0 ? '' : (defProd.product_name || ''));
        var desc = itemData ? itemData.description : '';
        var hsn = itemData ? itemData.hsn_sac : '';
        var qty = itemData ? itemData.quantity : 1;
        var unit = itemData ? itemData.unit : 'Pcs';
        var price = itemData ? itemData.price : 0;
        var disc = itemData ? itemData.discount : 0;
        var tax = itemData ? itemData.tax : 5;
        var swatch = soSwatches[rowIndex % soSwatches.length];
        var initials = (prodName && prodName.trim() ? prodName.trim().substring(0, 2).toUpperCase() : 'PR');

        var uOpts = soUnits.map(function(u) { return '<option value="' + u + '"' + (String(u).toLowerCase() === String(unit).toLowerCase() ? ' selected' : '') + '>' + u + '</option>'; }).join('');
        var tOpts = soTaxes.map(function(t) { return '<option value="' + t + '"' + (Number(t) === Number(tax) ? ' selected' : '') + '>' + Number(t).toFixed(2) + '</option>'; }).join('');

        var tr = document.createElement('tr');
        tr.className = 'so-item-row';
        tr.innerHTML =
            '<td class="so-col-idx">' + (rowIndex + 1) + '</td>' +
            '<td><div class="kan-so-prod-cell"><input type="hidden" class="so-prod-id-input" value="' + pid + '"><span class="kan-so-prod-thumb" style="background:' + swatch + ';">' + escSo(initials) + '</span><input type="text" class="kan-so-cell-input so-prod-name-input" value="' + escSo(prodName) + '" placeholder="Product name"></div></td>' +
            '<td><input type="text" class="kan-so-cell-input so-desc-input" value="' + escSo(desc) + '" placeholder="Description"></td>' +
            '<td><input type="text" class="kan-so-cell-input so-hsn-input" value="' + escSo(hsn) + '" placeholder="HSN"></td>' +
            '<td><div class="kan-so-qty-wrap"><input type="number" step="1" min="1" class="kan-so-qty-num so-qty-input" value="' + qty + '"><div class="kan-so-qty-unit-wrap"><select class="kan-so-qty-unit so-unit-select kan-custom-select-source">' + uOpts + '</select></div></div></td>' +
            '<td><input type="number" step="0.01" min="0" class="kan-so-cell-input so-num-input so-price-input" value="' + Number(price).toFixed(2) + '"></td>' +
            '<td><input type="number" step="0.01" min="0" max="100" class="kan-so-cell-input so-num-input so-disc-input" value="' + Number(disc).toFixed(2) + '"></td>' +
            '<td><select class="kan-so-cell-select so-tax-select kan-custom-select-source">' + tOpts + '</select></td>' +
            '<td class="so-amt-cell">0.00</td>' +
            '<td style="text-align:center;"><button type="button" class="kan-so-del-btn" onclick="removeSoItemRow(this)" title="Remove item"><i class="bi bi-trash3"></i></button></td>';
        tbody.appendChild(tr);
        if (typeof window.initKanCustomSelects === 'function') window.initKanCustomSelects(tr);
        tr.querySelectorAll('input, select').forEach(function(el) {
            el.addEventListener('input', function() {
                if (el.classList.contains('so-prod-name-input')) {
                    var v = el.value.trim();
                    tr.querySelector('.kan-so-prod-thumb').textContent = (v || 'PR').substring(0, 2).toUpperCase();
                }
                recalcSoTotals();
            });
            el.addEventListener('change', recalcSoTotals);
        });
        recalcSoTotals();
        if (showToast && typeof window.showCompactToast === 'function') {
            window.showCompactToast('Product Added', 'New product row added to sales order.', 'success');
        }
    };

    window.removeSoItemRow = function(btn) {
        if (document.querySelectorAll('#soItemsBody tr.so-item-row').length <= 1) {
            if (typeof window.showCompactToast === 'function') window.showCompactToast('Minimum Item', 'Sales Order requires at least one product item.', 'warning');
            return;
        }
        btn.closest('tr').remove();
        recalcSoTotals();
        if (typeof window.showCompactToast === 'function') {
            window.showCompactToast('Item Removed', 'Product item removed from sales order.', 'info');
        }
    };

    window.recalcSoTotals = function() {
        var rows = document.querySelectorAll('#soItemsBody tr.so-item-row');
        var subTotal = 0, totalDisc = 0, totalTax = 0;
        rows.forEach(function(tr, idx) {
            tr.querySelector('.so-col-idx').textContent = (idx + 1);
            var qty = Math.max(0, parseFloat(tr.querySelector('.so-qty-input').value) || 0);
            var price = Math.max(0, parseFloat(tr.querySelector('.so-price-input').value) || 0);
            var discPct = Math.max(0, Math.min(100, parseFloat(tr.querySelector('.so-disc-input').value) || 0));
            var taxPct = Math.max(0, Math.min(100, parseFloat(tr.querySelector('.so-tax-select').value) || 0));
            var base = qty * price, discAmt = base * (discPct / 100), taxable = base - discAmt, taxAmt = taxable * (taxPct / 100);
            subTotal += base; totalDisc += discAmt; totalTax += taxAmt;
            tr.querySelector('.so-amt-cell').textContent = fmtSoNum(taxable);
        });
        var grandTotal = (subTotal - totalDisc) + totalTax;
        document.getElementById('soSumSubtotal').textContent = '₹ ' + fmtSoNum(subTotal);
        document.getElementById('soSumDiscount').textContent = '₹ ' + fmtSoNum(totalDisc);
        document.getElementById('soSumTax').textContent = '₹ ' + fmtSoNum(totalTax);
        document.getElementById('soSumTotal').textContent = '₹ ' + fmtSoNum(grandTotal);
        return grandTotal;
    };

    window.openSoPreviewModal = function() {
        var custSel = document.getElementById('soCustomerId');
        var custName = custSel && custSel.selectedIndex >= 0 ? custSel.options[custSel.selectedIndex].text.trim() : 'Customer';
        var html = '<div style="font-size:12px;"><div style="display:flex;justify-content:space-between;margin-bottom:12px;border-bottom:1px solid #E2E8F0;padding-bottom:8px;"><div><strong>' + escSo(custName) + '</strong><div style="color:#64748B;font-size:11px;">' + escSo(document.getElementById('soCustomerAddress').textContent) + '</div></div><div style="text-align:right;"><strong>' + escSo(document.getElementById('soOrderNo').value) + '</strong><div style="color:#64748B;font-size:11px;">Order: ' + escSo(fmtSoDate(document.getElementById('soOrderDate').value)) + '</div></div></div>';
        html += '<table style="width:100%;border-collapse:collapse;margin-bottom:12px;"><thead><tr style="background:#F8FAFC;"><th style="padding:6px;text-align:left;">#</th><th style="padding:6px;text-align:left;">Product</th><th style="padding:6px;text-align:center;">Qty</th><th style="padding:6px;text-align:right;">Amount</th></tr></thead><tbody>';
        document.querySelectorAll('#soItemsBody tr.so-item-row').forEach(function(tr, i) {
            html += '<tr><td style="padding:6px;border-bottom:1px solid #F1F5F9;">' + (i + 1) + '</td><td style="padding:6px;border-bottom:1px solid #F1F5F9;">' + escSo(tr.querySelector('.so-prod-name-input').value || 'Product') + '</td><td style="padding:6px;text-align:center;border-bottom:1px solid #F1F5F9;">' + escSo(tr.querySelector('.so-qty-input').value) + '</td><td style="padding:6px;text-align:right;border-bottom:1px solid #F1F5F9;font-weight:600;">₹ ' + escSo(tr.querySelector('.so-amt-cell').textContent) + '</td></tr>';
        });
        html += '</tbody></table><div style="text-align:right;font-size:14px;font-weight:700;color:#2563EB;">Total: ' + escSo(document.getElementById('soSumTotal').textContent) + '</div></div>';
        document.getElementById('soPreviewModalBody').innerHTML = html;
        document.getElementById('soPreviewModal').style.display = 'flex';
    };

    window.submitSalesOrder = function(isDraft) {
        var items = [];
        document.querySelectorAll('#soItemsBody tr.so-item-row').forEach(function(tr) {
            items.push({
                product_id: parseInt(tr.querySelector('.so-prod-id-input').value, 10) || 1,
                product_name: tr.querySelector('.so-prod-name-input').value.trim(),
                description: tr.querySelector('.so-desc-input').value.trim(),
                hsn_sac: tr.querySelector('.so-hsn-input').value.trim(),
                quantity: parseFloat(tr.querySelector('.so-qty-input').value) || 1,
                unit: tr.querySelector('.so-unit-select').value || 'Pcs',
                price: parseFloat(tr.querySelector('.so-price-input').value) || 0,
                discount: parseFloat(tr.querySelector('.so-disc-input').value) || 0,
                tax: parseFloat(tr.querySelector('.so-tax-select').value) || 0
            });
        });

        var isEdit = Boolean(soEditingId);
        var orderNo = document.getElementById('soOrderNo').value;
        var custSel = document.getElementById('soCustomerId');
        var custName = custSel && custSel.selectedIndex >= 0 ? custSel.options[custSel.selectedIndex].text.trim() : 'Customer';
        var spSel = document.getElementById('soSalesPersonId');
        var spName = spSel && spSel.selectedIndex >= 0 ? spSel.options[spSel.selectedIndex].text.trim() : 'Admin';
        var refNo = document.getElementById('soRefNo').value || '';
        var ordDate = document.getElementById('soOrderDate').value;
        var delDate = document.getElementById('soDeliveryDate').value;
        var grandTotal = recalcSoTotals();
        var stLabel = isDraft ? 'Draft' : 'Confirmed';
        var stClass = isDraft ? 'draft' : 'confirmed';

        var toastTitle = isDraft ? 'Draft Saved' : (isEdit ? 'Sales Order Updated' : 'Sales Order Created');
        var toastMsg = 'Sales Order ' + orderNo + (isDraft ? ' saved as draft.' : (isEdit ? ' updated successfully.' : ' created successfully.'));
        if (typeof window.showCompactToast === 'function') window.showCompactToast(toastTitle, toastMsg, 'success');

        var tempId = soEditingId || ('temp_' + Date.now());
        var recObj = {
            id: tempId, invoice_no: orderNo, customer_id: custSel.value, display_customer: custName,
            ref_no: refNo, date: ordDate, delivery_date: delDate,
            sales_person_id: spSel ? spSel.value : 1, sales_person_name: spName,
            payment_terms: document.getElementById('soPaymentTerms').value,
            shipping_method: document.getElementById('soShippingMethod').value,
            shipping_address: document.getElementById('soShippingAddress').value,
            terms_conditions: document.getElementById('soTermsInput').value,
            remarks: document.getElementById('soRemarks').value,
            is_draft: isDraft ? 1 : 0, status: isDraft ? 0 : 1,
            status_label: stLabel, status_class: stClass, payable_amount: grandTotal, items: items
        };
        soRecordsMap[tempId] = recObj;

        var tbody = document.getElementById('soTableBody');
        var existingRow = isEdit ? tbody.querySelector('tr[data-id="' + soEditingId + '"]') : null;
        var rowInner =
            '<td style="text-align:center;"><input type="checkbox" class="kan-cust-checkbox so-row-checkbox" value="' + escSo(tempId) + '"></td>' +
            '<td><a href="javascript:void(0)" onclick="openSoForm(\'edit\', \'' + escSo(tempId) + '\')" style="font-weight:600;color:#2563EB;text-decoration:none;display:inline-flex;align-items:center;gap:6px;"><i class="bi bi-file-earmark-text" style="font-size:13px;"></i> ' + escSo(orderNo) + '</a></td>' +
            '<td style="font-weight:500;color:#0F172A;">' + escSo(custName) + '</td>' +
            '<td style="color:#64748B;">' + escSo(refNo || '—') + '</td>' +
            '<td style="color:#475569;">' + escSo(fmtSoDate(ordDate)) + '</td>' +
            '<td style="color:#475569;">' + escSo(fmtSoDate(delDate)) + '</td>' +
            '<td style="color:#334155;">' + escSo(spName) + '</td>' +
            '<td style="text-align:right;font-weight:600;color:#0F172A;">₹ ' + fmtSoNum(grandTotal) + '</td>' +
            '<td><span class="kan-so-badge st-' + stClass + '">' + stLabel + '</span></td>' +
            '<td class="col-actions" style="text-align:center;"><div class="kan-dropdown-wrap">' +
                '<button type="button" class="kan-action-btn" onclick="toggleSoActionMenu(this, event)" title="Actions"><i class="bi bi-three-dots-vertical"></i></button>' +
                '<div class="kan-dropdown-menu">' +
                    '<a href="javascript:void(0)" class="kan-dropdown-item" onclick="closeAllSoActionMenus(); openSoForm(\'edit\', \'' + escSo(tempId) + '\')"><i class="bi bi-eye"></i> View Order</a>' +
                    '<a href="javascript:void(0)" class="kan-dropdown-item" onclick="closeAllSoActionMenus(); openSoForm(\'edit\', \'' + escSo(tempId) + '\')"><i class="bi bi-pencil-square"></i> Edit Order</a>' +
                    '<div style="height:1px;background:#F1F5F9;margin:3px 0;"></div>' +
                    '<a href="javascript:void(0)" class="kan-dropdown-item danger" data-id="' + escSo(tempId) + '" data-order-no="' + escSo(orderNo) + '" onclick="deleteSalesOrder(this)"><i class="bi bi-trash"></i> Delete</a>' +
                '</div></div></td>';

        if (existingRow) {
            existingRow.dataset.search = (orderNo + ' ' + custName + ' ' + refNo + ' ' + spName).toLowerCase();
            existingRow.dataset.status = stLabel;
            existingRow.dataset.customer = custName;
            existingRow.dataset.date = ordDate;
            existingRow.innerHTML = rowInner;
        } else if (tbody) {
            var newTr = document.createElement('tr');
            newTr.className = 'so-data-row';
            newTr.dataset.id = tempId;
            newTr.dataset.search = (orderNo + ' ' + custName + ' ' + refNo + ' ' + spName).toLowerCase();
            newTr.dataset.status = stLabel;
            newTr.dataset.customer = custName;
            newTr.dataset.date = ordDate;
            newTr.innerHTML = rowInner;
            tbody.insertBefore(newTr, tbody.firstChild);
        }
        applySoFilters(false);
        closeSoForm();

        var url = isEdit ? ('{{ url("sale/orders") }}/' + soEditingId + '/update') : '{{ url("sale/orders/store") }}';
        fetch(url, {
            method: 'POST', keepalive: true,
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            body: JSON.stringify({
                order_no: orderNo, customer_id: custSel.value, date: ordDate, delivery_date: delDate,
                sales_person_id: spSel ? spSel.value : 1, payment_terms: recObj.payment_terms,
                ref_no: refNo, shipping_method: recObj.shipping_method, remarks: recObj.remarks,
                shipping_address: recObj.shipping_address, terms_conditions: recObj.terms_conditions,
                is_draft: recObj.is_draft, items: items
            })
        }).then(function(r) { return r.json(); }).then(function(res) {
            if (res && res.success && res.id) {
                var realId = res.id;
                recObj.id = realId;
                soRecordsMap[realId] = recObj;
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

    var soCustEl = document.getElementById('soCustomerId');
    if (soCustEl) soCustEl.addEventListener('change', syncSoCustomerMeta);

    if (document.readyState !== 'loading') initSalesOrdersIndex();
    else document.addEventListener('DOMContentLoaded', initSalesOrdersIndex);
})();
</script>
@endpush
