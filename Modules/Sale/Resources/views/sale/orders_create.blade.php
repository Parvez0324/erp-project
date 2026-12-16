@extends('backEnd.master')

@section('mainContent')
<style>
.kan-so-page {
    padding: 10px 20px 14px 20px;
}
.kan-so-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 10px;
    flex-wrap: wrap;
}
.kan-so-header-left {
    display: flex;
    align-items: center;
    gap: 10px;
}
.kan-so-back-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    color: #334155 !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none !important;
    font-size: 14px;
    transition: all 0.15s ease;
}
.kan-so-back-btn:hover {
    background: #F8FAFC;
    border-color: #CBD5E1;
}
.kan-so-title {
    font-size: 18px !important;
    font-weight: 700 !important;
    color: #0F172A !important;
    margin: 0 !important;
    line-height: 1.2 !important;
}
.kan-so-subtitle {
    font-size: 11.5px;
    color: #64748B;
    margin: 2px 0 0 0;
}
.kan-so-header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}
.kan-so-btn-outline {
    height: 34px;
    padding: 0 13px;
    border-radius: 8px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #1E293B;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
}
.kan-so-btn-outline:hover { background: #F8FAFC; }
.kan-so-btn-primary {
    height: 34px;
    padding: 0 15px;
    border-radius: 8px;
    border: none;
    background: #2563EB;
    color: #FFFFFF;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    box-shadow: 0 1px 3px rgba(37, 99, 235, 0.25);
}
.kan-so-btn-primary:hover { background: #1D4ED8; }

.kan-so-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 12px 14px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
}
.kan-so-card-title {
    font-size: 13.5px !important;
    font-weight: 700 !important;
    color: #0F172A !important;
    margin: 0 0 9px 0 !important;
    line-height: 1.25 !important;
}

.kan-so-top-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr);
    gap: 12px;
    margin-bottom: 12px;
}
.kan-so-cust-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.35fr) minmax(0, 1.15fr) minmax(0, 0.9fr);
    gap: 12px;
    align-items: start;
}
.kan-so-ord-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(0, 1.15fr);
    gap: 10px;
}
.kan-so-field {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
}
.kan-so-label {
    font-size: 11px;
    font-weight: 600;
    color: #475569;
    margin: 0;
}
.kan-so-label .req { color: #EF4444; }
.kan-so-input-row {
    display: flex;
    align-items: center;
    gap: 6px;
}
.kan-so-select-wrap, .kan-so-icon-box {
    position: relative;
    flex: 1;
    min-width: 0;
}
.kan-so-field-icon {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 13px;
    color: #475569;
    pointer-events: none;
    z-index: 3;
}
.kan-so-date-input {
    position: relative;
    padding-right: 8px !important;
}
.kan-so-date-input::-webkit-calendar-picker-indicator {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}
/* Custom Select Integration */
.kan-so-page .kan-date-picker-wrap,
.kan-so-page .kan-date-picker-wrap > div,
.kan-so-page .kan-date-picker-wrap input[type="date"] {
    height: 34px !important;
    min-height: 34px !important;
    max-height: 34px !important;
    line-height: 32px !important;
    box-sizing: border-box !important;
}
.kan-so-page .kan-date-picker-wrap > div {
    border-radius: 7px !important;
    padding: 0 10px !important;
    gap: 7px !important;
}
.kan-so-page .kan-select-wrap {
    width: 100%;
}
.kan-so-page .kan-select-btn {
    height: 34px !important;
    min-height: 34px !important;
    max-height: 34px !important;
    box-sizing: border-box !important;
    display: flex !important;
    align-items: center !important;
    border-radius: 7px !important;
    border: 1px solid #CBD5E1 !important;
    background: #FFFFFF !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    color: #0F172A !important;
    padding: 0 10px !important;
    line-height: 1.2 !important;
}
.kan-so-page .has-left-icon .kan-select-btn {
    padding-left: 30px !important;
}
.kan-so-page .has-right-link .kan-select-btn {
    padding-right: 10px !important;
}
.kan-so-page .has-right-link .kan-select-btn-text {
    padding-right: 26px !important;
}
.kan-so-ext-btn-inside {
    position: absolute;
    right: 24px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 4;
    width: 20px;
    height: 22px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #2563EB !important;
    font-size: 11px;
    text-decoration: none !important;
    border-radius: 4px;
}
.kan-so-ext-btn-inside:hover {
    background: #EFF6FF;
}
.so-prod-name-input {
    flex: 1;
    min-width: 0;
    font-weight: 600 !important;
}
.kan-so-items-table .kan-select-btn {
    height: 30px !important;
    min-height: 30px !important;
    max-height: 30px !important;
    border-radius: 6px !important;
    border: 1px solid #E2E8F0 !important;
    font-size: 11.5px !important;
    padding: 0 8px !important;
}
.kan-so-qty-unit-wrap {
    flex: 1;
    min-width: 58px;
    position: relative;
}
.kan-so-qty-unit-wrap .kan-select-btn {
    height: 28px !important;
    min-height: 28px !important;
    max-height: 28px !important;
    border: none !important;
    border-left: 1px solid #E2E8F0 !important;
    border-radius: 0 6px 6px 0 !important;
    background: #F8FAFC !important;
    font-size: 11px !important;
    padding: 0 6px !important;
}
.kan-so-qty-wrap .kan-select-menu {
    min-width: 82px !important;
    right: 0 !important;
}
@media (min-width: 1100px) {
    .kan-so-table-wrap { overflow: visible !important; }
}
.kan-so-control {
    width: 100%;
    height: 34px !important;
    border: 1px solid #CBD5E1 !important;
    border-radius: 7px !important;
    background: #FFFFFF !important;
    padding: 0 10px !important;
    font-size: 12px !important;
    font-weight: 500;
    color: #0F172A !important;
    outline: none;
    box-sizing: border-box;
}
.kan-so-control.has-icon {
    padding-left: 30px !important;
}
.kan-so-control:focus {
    border-color: #2563EB !important;
    box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.12);
}
.kan-so-ext-btn {
    width: 28px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #475569 !important;
    font-size: 12px;
    text-decoration: none !important;
}
.kan-so-static-text {
    font-size: 11.5px;
    color: #1E293B;
    line-height: 1.4;
    padding-top: 2px;
    word-break: break-word;
}

/* Order Items */
.kan-so-items-card {
    margin-bottom: 12px;
}
.kan-so-items-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
    gap: 10px;
}
.kan-so-items-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}
.kan-so-btn-primary-sm {
    height: 30px;
    padding: 0 11px;
    border-radius: 7px;
    border: none;
    background: #2563EB;
    color: #FFFFFF;
    font-size: 11.5px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    cursor: pointer;
}
.kan-so-btn-outline-sm {
    height: 30px;
    padding: 0 11px;
    border-radius: 7px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #1E293B;
    font-size: 11.5px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    cursor: pointer;
}
.kan-so-table-wrap {
    overflow-x: auto;
}
.kan-so-items-table {
    width: 100%;
    border-collapse: collapse;
}
.kan-so-items-table th {
    font-size: 11px !important;
    font-weight: 600 !important;
    color: #475569 !important;
    background: #F8FAFC !important;
    padding: 7px 6px !important;
    height: 30px !important;
    border-bottom: 1px solid #E2E8F0 !important;
    white-space: nowrap;
}
.kan-so-items-table td {
    padding: 6px 5px !important;
    height: 42px !important;
    border-bottom: 1px solid #F1F5F9 !important;
    vertical-align: middle !important;
    font-size: 11.5px !important;
}
.so-col-idx {
    text-align: center;
    font-weight: 600;
    color: #64748B;
}
.kan-so-prod-cell {
    display: flex;
    align-items: center;
    gap: 7px;
}
.kan-so-prod-thumb {
    width: 24px;
    height: 24px;
    border-radius: 5px;
    color: #FFFFFF;
    font-size: 9.5px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.kan-so-cell-input, .kan-so-cell-select {
    width: 100%;
    height: 30px !important;
    border: 1px solid #E2E8F0 !important;
    border-radius: 6px !important;
    background: #FFFFFF !important;
    padding: 0 7px !important;
    font-size: 11.5px !important;
    color: #0F172A !important;
    box-sizing: border-box;
    outline: none;
}
.kan-so-cell-input:focus, .kan-so-cell-select:focus {
    border-color: #2563EB !important;
}
.so-num-input {
    text-align: right;
}
.kan-so-qty-wrap {
    display: flex;
    align-items: center;
    border: 1px solid #E2E8F0;
    border-radius: 6px;
    overflow: visible !important;
    height: 30px;
    background: #FFFFFF;
    position: relative;
}
.kan-so-qty-num {
    width: 52px;
    border: none !important;
    border-radius: 6px 0 0 6px !important;
    outline: none;
    padding: 0 6px !important;
    font-size: 11.5px !important;
    text-align: center;
    height: 28px !important;
    color: #0F172A;
}
.kan-so-qty-unit {
    flex: 1;
    border: none !important;
    border-left: 1px solid #E2E8F0 !important;
    outline: none;
    background: #F8FAFC !important;
    font-size: 11px !important;
    padding: 0 4px !important;
    height: 28px !important;
    color: #334155;
}
.so-amt-cell {
    text-align: right;
    font-weight: 700 !important;
    color: #0F172A !important;
    white-space: nowrap;
}
.kan-so-del-btn {
    width: 26px;
    height: 26px;
    border-radius: 6px;
    border: none;
    background: transparent;
    color: #EF4444;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.kan-so-del-btn:hover { background: #FEF2F2; }
.kan-so-notes-toggle-wrap {
    margin-top: 8px;
}
.kan-so-notes-toggle {
    border: none;
    background: transparent;
    padding: 0;
    font-size: 12px;
    font-weight: 600;
    color: #2563EB;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    cursor: pointer;
}

/* Row 3: Additional Details + Summary */
.kan-so-bottom-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.85fr) minmax(0, 1fr);
    gap: 12px;
    align-items: stretch;
}
.kan-so-add-top {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 10px;
}
.kan-so-add-bottom {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}
.kan-so-textarea {
    width: 100%;
    height: 54px;
    border: 1px solid #CBD5E1;
    border-radius: 7px;
    padding: 7px 10px;
    font-size: 12px;
    color: #0F172A;
    resize: none;
    outline: none;
    box-sizing: border-box;
    font-family: inherit;
}
.kan-so-textarea:focus { border-color: #2563EB; }

.kan-so-summary-card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.kan-so-sum-rows {
    display: flex;
    flex-direction: column;
    gap: 9px;
}
.kan-so-sum-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12px;
}
.kan-so-sum-lbl { color: #64748B; font-weight: 500; }
.kan-so-sum-val { color: #0F172A; font-weight: 600; }
.kan-so-total-bar {
    background: #EFF6FF;
    border-radius: 8px;
    padding: 9px 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 10px;
}
.kan-so-total-lbl { font-size: 13px; font-weight: 700; color: #2563EB; }
.kan-so-total-val { font-size: 15px; font-weight: 700; color: #2563EB; }

/* Modals */
.kan-so-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    z-index: 9999999 !important;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
}
.kan-so-modal {
    background: #FFFFFF;
    border-radius: 12px;
    width: 100%;
    max-width: 560px;
    max-height: calc(100vh - 32px);
    display: flex;
    flex-direction: column;
    box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2);
    overflow: hidden;
}
.kan-so-modal-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    border-bottom: 1px solid #E2E8F0;
    flex-shrink: 0;
}
.kan-so-modal-head h3 {
    margin: 0 !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    color: #0F172A !important;
}
.kan-so-modal-close {
    border: none;
    background: transparent;
    font-size: 20px;
    line-height: 1;
    color: #64748B;
    cursor: pointer;
}
.kan-so-modal-body { padding: 14px 16px; overflow-y: auto; flex: 1; min-height: 0; }
.kan-so-modal-foot {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 10px 16px;
    border-top: 1px solid #F1F5F9;
    flex-shrink: 0;
    background: #FFFFFF;
}
.kan-so-tpl-item {
    text-align: left;
    padding: 10px 12px;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    background: #F8FAFC;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.kan-so-tpl-item:hover { border-color: #2563EB; background: #EFF6FF; }
.kan-so-tpl-item strong { font-size: 12.5px; color: #0F172A; }
.kan-so-tpl-item span { font-size: 11px; color: #64748B; }

@media (max-width: 1100px) {
    .kan-so-top-grid, .kan-so-bottom-grid { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
    .kan-so-cust-grid, .kan-so-ord-grid, .kan-so-add-top, .kan-so-add-bottom { grid-template-columns: 1fr; }
}
</style>
@php
    $isEdit = isset($order) && $order;
    $pageTitle = $isEdit ? 'Edit Sales Order' : 'Create Sales Order';
    $defaultCustomer = $customers->first(function($c) {
        return stripos($c->name ?? '', 'ABC Enterprises') !== false;
    }) ?? $customers->first();
    $selectedCustomerId = $isEdit ? $order->customer_id : ($defaultCustomer->id ?? null);
    $selectedCustomer = $customers->firstWhere('id', $selectedCustomerId) ?? $defaultCustomer;
    $orderDateVal = $isEdit ? $order->date : date('Y-m-d');
    $deliveryDateVal = $isEdit ? ($orderMeta['delivery_date'] ?? date('Y-m-d', strtotime('+7 days'))) : date('Y-m-d', strtotime('+7 days'));
    $selectedSalesPersonId = $isEdit ? $order->user_id : ($salesPersons->skip(1)->first()->id ?? ($salesPersons->first()->id ?? 1));
    $paymentTermsVal = $isEdit ? ($orderMeta['payment_terms'] ?? 'Net 30 Days') : 'Net 30 Days';
    $refNoVal = $isEdit ? ($order->ref_no ?? '') : ('REF-' . date('Y') . '-1120');
    $shippingMethodVal = $isEdit ? ($orderMeta['shipping_method'] ?? 'Courier') : 'Courier';
    $remarksVal = $isEdit ? ($order->notes ?? '') : 'Thank you for your business!';
    $shippingAddressVal = $isEdit ? ($orderMeta['shipping_address'] ?? 'Same as billing address') : 'Same as billing address';
    $termsConditionsVal = $isEdit ? ($orderMeta['terms_conditions'] ?? '') : '';

    $starterItems = [];
    if ($isEdit && $orderItems->count() > 0) {
        foreach ($orderItems as $it) {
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

<div class="kan-so-page" id="createSalesOrderPage">
    <!-- 1. PAGE HEADER -->
    <div class="kan-so-header">
        <div class="kan-so-header-left">
            <a href="{{ url('sale/orders') }}" class="kan-so-back-btn" title="Back to Sales Orders">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-so-title">{{ $pageTitle }}</h1>
                <p class="kan-so-subtitle">Convert your quotation or create a new sales order</p>
            </div>
        </div>
        <div class="kan-so-header-actions">
            <button type="button" class="kan-so-btn-outline" id="soSaveDraftBtn" onclick="submitSalesOrder(1)">
                <i class="bi bi-floppy"></i> Save Draft
            </button>
            <button type="button" class="kan-so-btn-outline" onclick="openOrderPreviewModal()">
                <i class="bi bi-eye"></i> Preview
            </button>
            <button type="button" class="kan-so-btn-primary" id="soSubmitBtn" onclick="submitSalesOrder(0)">
                {{ $isEdit ? 'Update Sales Order' : 'Create Sales Order' }} <i class="bi bi-arrow-right"></i>
            </button>
        </div>
    </div>

    <form id="salesOrderForm" onsubmit="return false;">
        <input type="hidden" id="soOrderNo" value="{{ $isEdit ? $order->invoice_no : $nextOrderNo }}">

        <!-- 2. ROW 1: CUSTOMER DETAILS + ORDER DETAILS -->
        <div class="kan-so-top-grid">
            <!-- Customer Details Card -->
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
                                    <option value="{{ $c->id }}"
                                        data-address="{{ $c->address ?: '123 Business Park, Mumbai - 400001, India' }}"
                                        data-gstin="{{ $c->tax_number ?: '27ABCDE1234F1Z5' }}"
                                        data-payterm="{{ $c->pay_term ?: 'Net 30 Days' }}"
                                        {{ (int)$selectedCustomerId === (int)$c->id ? 'selected' : '' }}>
                                        {{ $c->name ?: $c->business_name }}
                                    </option>
                                    @endforeach
                                </select>
                                <a href="{{ url('sale/customers') }}" class="kan-so-ext-btn-inside" title="View Customers" onclick="event.stopPropagation();">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="kan-so-field">
                        <label class="kan-so-label">Customer Address</label>
                        <div class="kan-so-static-text" id="soCustomerAddress">
                            {{ $selectedCustomer->address ?: '123 Business Park, Mumbai - 400001, India' }}
                        </div>
                    </div>
                    <div class="kan-so-field">
                        <label class="kan-so-label">GSTIN</label>
                        <div class="kan-so-static-text" id="soCustomerGstin">
                            {{ $selectedCustomer->tax_number ?: '27ABCDE1234F1Z5' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Details Card -->
            <div class="kan-so-card">
                <h2 class="kan-so-card-title">Order Details</h2>
                <div class="kan-so-ord-grid">
                    <div class="kan-so-field">
                        <label class="kan-so-label">Order Date <span class="req">*</span></label>
                        <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openSoDatePicker('soOrderDate')">
                            <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 10px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 7px; box-sizing: border-box;">
                                <i class="bi bi-calendar3" style="font-size: 13px; color: #475569; flex-shrink: 0;"></i>
                                <span id="soOrderDateDisplay" style="font-size: 12px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ \Carbon\Carbon::parse($orderDateVal)->format('M d, Y') }}</span>
                            </div>
                            <input type="date" id="soOrderDate" value="{{ $orderDateVal }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncSoDateDisplay(this, 'soOrderDateDisplay')" onclick="openSoDatePicker('soOrderDate')">
                        </div>
                    </div>
                    <div class="kan-so-field">
                        <label class="kan-so-label">Delivery Date <span class="req">*</span></label>
                        <div class="kan-date-picker-wrap" style="position: relative; height: 34px !important; min-height: 34px !important; max-height: 34px !important; width: 100%; cursor: pointer;" onclick="openSoDatePicker('soDeliveryDate')">
                            <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 10px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 7px; box-sizing: border-box;">
                                <i class="bi bi-calendar3" style="font-size: 13px; color: #475569; flex-shrink: 0;"></i>
                                <span id="soDeliveryDateDisplay" style="font-size: 12px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ \Carbon\Carbon::parse($deliveryDateVal)->format('M d, Y') }}</span>
                            </div>
                            <input type="date" id="soDeliveryDate" value="{{ $deliveryDateVal }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncSoDateDisplay(this, 'soDeliveryDateDisplay')" onclick="openSoDatePicker('soDeliveryDate')">
                        </div>
                    </div>
                    <div class="kan-so-field">
                        <label class="kan-so-label">Sales Person</label>
                        <div class="kan-so-icon-box has-left-icon">
                            <i class="bi bi-person kan-so-field-icon"></i>
                            <select id="soSalesPersonId" class="kan-so-control has-icon kan-custom-select-source">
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

        <!-- 3. ROW 2: ORDER ITEMS -->
        <div class="kan-so-card kan-so-items-card">
            <div class="kan-so-items-head">
                <h2 class="kan-so-card-title" style="margin-bottom: 0 !important;">Order Items</h2>
                <div class="kan-so-items-actions">
                    <button type="button" class="kan-so-btn-primary-sm" onclick="addOrderItemRow(null, true)">
                        <i class="bi bi-plus-lg"></i> Add Product
                    </button>
                    <button type="button" class="kan-so-btn-outline-sm" onclick="openTemplateModal()">
                        <i class="bi bi-file-earmark-plus"></i> Add from Template
                    </button>
                    <button type="button" class="kan-so-btn-outline-sm" onclick="openBulkUploadModal()">
                        <i class="bi bi-upload"></i> Bulk Upload
                    </button>
                </div>
            </div>

            <div class="kan-so-table-wrap">
                <table class="kan-so-items-table" id="soItemsTable">
                    <thead>
                        <tr>
                            <th style="width: 28px; text-align: center;">#</th>
                            <th style="width: 210px;">Product</th>
                            <th style="width: 220px;">Description</th>
                            <th style="width: 82px;">HSN/SAC</th>
                            <th style="width: 126px;">Qty</th>
                            <th style="width: 96px; text-align: right;">Unit Price (₹)</th>
                            <th style="width: 84px; text-align: right;">Discount (%)</th>
                            <th style="width: 82px;">Tax (%)</th>
                            <th style="width: 108px; text-align: right;">Amount (₹)</th>
                            <th style="width: 46px; text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="soItemsBody"></tbody>
                </table>
            </div>

            <div class="kan-so-notes-toggle-wrap">
                <button type="button" class="kan-so-notes-toggle" onclick="toggleTermsBox()">
                    <i class="bi bi-file-text"></i> Add Notes / Terms &amp; Conditions
                </button>
                <div id="soTermsBox" style="display: {{ !empty($termsConditionsVal) ? 'block' : 'none' }}; margin-top: 8px;">
                    <textarea id="soTermsInput" class="kan-so-textarea" rows="2" placeholder="Enter standard terms, warranty, or delivery conditions...">{{ $termsConditionsVal }}</textarea>
                </div>
            </div>
        </div>

        <!-- 4. ROW 3: ADDITIONAL DETAILS + SUMMARY -->
        <div class="kan-so-bottom-grid">
            <!-- Additional Details Card -->
            <div class="kan-so-card">
                <h2 class="kan-so-card-title">Additional Details</h2>
                <div class="kan-so-add-top">
                    <div class="kan-so-field">
                        <label class="kan-so-label">Payment Terms <span class="req">*</span></label>
                        <select id="soPaymentTerms" class="kan-so-control kan-custom-select-source">
                            @foreach(['Net 30 Days', 'Net 15 Days', 'Due on Receipt', '50% Advance', 'Net 45 Days'] as $pt)
                            <option value="{{ $pt }}" {{ $paymentTermsVal === $pt ? 'selected' : '' }}>{{ $pt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="kan-so-field">
                        <label class="kan-so-label">Reference No.</label>
                        <input type="text" id="soRefNo" class="kan-so-control" value="{{ $refNoVal }}" placeholder="e.g. REF-2026-1120">
                    </div>
                    <div class="kan-so-field">
                        <label class="kan-so-label">Shipping Method</label>
                        <div class="kan-so-icon-box has-left-icon">
                            <i class="bi bi-truck kan-so-field-icon"></i>
                            <select id="soShippingMethod" class="kan-so-control has-icon kan-custom-select-source">
                                @foreach(['Courier', 'Standard Freight', 'Express Air', 'Self Pickup'] as $sm)
                                <option value="{{ $sm }}" {{ $shippingMethodVal === $sm ? 'selected' : '' }}>{{ $sm }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="kan-so-add-bottom">
                    <div class="kan-so-field">
                        <label class="kan-so-label">Remarks</label>
                        <textarea id="soRemarks" class="kan-so-textarea" placeholder="Thank you for your business!">{{ $remarksVal }}</textarea>
                    </div>
                    <div class="kan-so-field">
                        <label class="kan-so-label">Shipping Address</label>
                        <textarea id="soShippingAddress" class="kan-so-textarea" placeholder="Same as billing address">{{ $shippingAddressVal }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="kan-so-card kan-so-summary-card">
                <div>
                    <h2 class="kan-so-card-title">Summary</h2>
                    <div class="kan-so-sum-rows">
                        <div class="kan-so-sum-row">
                            <span class="kan-so-sum-lbl">Sub Total</span>
                            <span class="kan-so-sum-val" id="soSumSubtotal">₹ 0.00</span>
                        </div>
                        <div class="kan-so-sum-row">
                            <span class="kan-so-sum-lbl">Discount</span>
                            <span class="kan-so-sum-val" id="soSumDiscount">₹ 0.00</span>
                        </div>
                        <div class="kan-so-sum-row">
                            <span class="kan-so-sum-lbl" id="soSumTaxLabel">Tax (5%)</span>
                            <span class="kan-so-sum-val" id="soSumTax">₹ 0.00</span>
                        </div>
                    </div>
                </div>
                <div class="kan-so-total-bar">
                    <span class="kan-so-total-lbl">Total Amount</span>
                    <span class="kan-so-total-val" id="soSumTotal">₹ 0.00</span>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Preview Modal -->
<div class="kan-so-modal-backdrop" id="soPreviewModal" style="display: none;">
    <div class="kan-so-modal">
        <div class="kan-so-modal-head">
            <h3>Sales Order Preview</h3>
            <button type="button" class="kan-so-modal-close" onclick="closeSoModal('soPreviewModal')">&times;</button>
        </div>
        <div class="kan-so-modal-body" id="soPreviewBody"></div>
        <div class="kan-so-modal-foot">
            <button type="button" class="kan-so-btn-outline-sm" onclick="closeSoModal('soPreviewModal')">Close</button>
            <button type="button" class="kan-so-btn-primary-sm" onclick="closeSoModal('soPreviewModal'); submitSalesOrder(0);">Confirm &amp; Save</button>
        </div>
    </div>
</div>

<!-- Template Modal -->
<div class="kan-so-modal-backdrop" id="soTemplateModal" style="display: none;">
    <div class="kan-so-modal" style="max-width: 460px;">
        <div class="kan-so-modal-head">
            <h3>Add from Order Template</h3>
            <button type="button" class="kan-so-modal-close" onclick="closeSoModal('soTemplateModal')">&times;</button>
        </div>
        <div class="kan-so-modal-body">
            <p style="font-size: 12px; color: #64748B; margin: 0 0 10px;">Select a preset bundle to populate order items quickly:</p>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <button type="button" class="kan-so-tpl-item" onclick="applyOrderTemplate('standard')">
                    <strong>Standard Wholesale Textile Pack</strong>
                    <span>Premium Cotton Fabric (100m), Designer Saree (50 pcs), Ethnic Wear (30 pcs)</span>
                </button>
                <button type="button" class="kan-so-tpl-item" onclick="applyOrderTemplate('festive')">
                    <strong>Festive Apparel Bundle</strong>
                    <span>Designer Saree (25 pcs), Men's Ethnic Wear (20 pcs)</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Upload Modal -->
<div class="kan-so-modal-backdrop" id="soBulkModal" style="display: none;">
    <div class="kan-so-modal" style="max-width: 480px;">
        <div class="kan-so-modal-head">
            <h3>Bulk Upload Order Items</h3>
            <button type="button" class="kan-so-modal-close" onclick="closeSoModal('soBulkModal')">&times;</button>
        </div>
        <div class="kan-so-modal-body">
            <p style="font-size: 12px; color: #64748B; margin: 0 0 8px;">Paste lines as <code>Product Name or SKU, Qty, Discount %, Tax %</code> (one per line):</p>
            <textarea id="soBulkInput" class="kan-so-textarea" rows="4" placeholder="FAB-001, 50, 5, 5&#10;SAR-002, 20, 10, 5"></textarea>
        </div>
        <div class="kan-so-modal-foot">
            <button type="button" class="kan-so-btn-outline-sm" onclick="closeSoModal('soBulkModal')">Cancel</button>
            <button type="button" class="kan-so-btn-primary-sm" onclick="processBulkItems()">Add Items</button>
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
    var editOrderId = @json($isEdit ? $order->id : null);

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

    window.addOrderItemRow = function(itemData, showToast) {
        var tbody = document.getElementById('soItemsBody');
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
        tr.className = 'so-item-row';
        tr.innerHTML =
            '<td class="so-col-idx">' + (rowIndex + 1) + '</td>' +
            '<td>' +
                '<div class="kan-so-prod-cell">' +
                    '<input type="hidden" class="so-prod-id-input" value="' + pid + '">' +
                    '<span class="kan-so-prod-thumb" style="background:' + swatch + ';">' + initials + '</span>' +
                    '<input type="text" class="kan-so-cell-input so-prod-name-input" value="' + String(prodName || '').replace(/"/g, '&quot;') + '" placeholder="Product name">' +
                '</div>' +
            '</td>' +
            '<td><input type="text" class="kan-so-cell-input so-desc-input" value="' + String(desc || '').replace(/"/g, '&quot;') + '" placeholder="Description"></td>' +
            '<td><input type="text" class="kan-so-cell-input so-hsn-input" value="' + String(hsn || '').replace(/"/g, '&quot;') + '" placeholder="HSN"></td>' +
            '<td>' +
                '<div class="kan-so-qty-wrap">' +
                    '<input type="number" step="1" min="1" class="kan-so-qty-num so-qty-input" value="' + qty + '">' +
                    '<div class="kan-so-qty-unit-wrap">' +
                        '<select class="kan-so-qty-unit so-unit-select kan-custom-select-source">' + buildUnitOptionsHtml(unit) + '</select>' +
                    '</div>' +
                '</div>' +
            '</td>' +
            '<td><input type="number" step="0.01" min="0" class="kan-so-cell-input so-num-input so-price-input" value="' + Number(price).toFixed(2) + '"></td>' +
            '<td><input type="number" step="0.01" min="0" max="100" class="kan-so-cell-input so-num-input so-disc-input" value="' + Number(disc).toFixed(2) + '"></td>' +
            '<td><select class="kan-so-cell-select so-tax-select kan-custom-select-source">' + buildTaxOptionsHtml(tax) + '</select></td>' +
            '<td class="so-amt-cell">0.00</td>' +
            '<td style="text-align: center;"><button type="button" class="kan-so-del-btn" onclick="removeOrderItemRow(this)" title="Remove item"><i class="bi bi-trash3"></i></button></td>';

        tbody.appendChild(tr);
        if (typeof window.initKanCustomSelects === 'function') {
            window.initKanCustomSelects(tr);
        }
        bindRowEvents(tr);
        recalculateOrderTotals();
        if (showToast && typeof window.showCompactToast === 'function') {
            window.showCompactToast('Product Added', 'New product row added to order items.', 'success');
        }
    };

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

    function bindRowEvents(tr) {
        var prodNameInput = tr.querySelector('.so-prod-name-input');
        if (prodNameInput) {
            prodNameInput.addEventListener('input', function() {
                var val = prodNameInput.value.trim();
                var thumb = tr.querySelector('.kan-so-prod-thumb');
                if (thumb) {
                    thumb.textContent = (val || 'PR').substring(0, 2).toUpperCase();
                }
                var match = productsCatalog.find(function(p) {
                    return p.product_name && p.product_name.toLowerCase() === val.toLowerCase();
                });
                var pidInput = tr.querySelector('.so-prod-id-input');
                if (match && pidInput) {
                    pidInput.value = match.id;
                }
            });
        }
        tr.querySelectorAll('input, select').forEach(function(el) {
            el.addEventListener('input', recalculateOrderTotals);
            el.addEventListener('change', recalculateOrderTotals);
        });
    }

    window.removeOrderItemRow = function(btn) {
        var tbody = document.getElementById('soItemsBody');
        var rows = tbody ? tbody.querySelectorAll('tr') : [];
        if (rows.length <= 1) {
            if (typeof window.showCompactToast === 'function') {
                window.showCompactToast('Cannot Remove', 'At least one order item is required.', 'warning');
            }
            return;
        }
        btn.closest('tr').remove();
        renumberOrderRows();
        recalculateOrderTotals();
        if (typeof window.showCompactToast === 'function') {
            window.showCompactToast('Item Removed', 'Product row removed from order items.', 'info');
        }
    };

    function renumberOrderRows() {
        document.querySelectorAll('#soItemsBody tr').forEach(function(tr, idx) {
            var c = tr.querySelector('.so-col-idx');
            if (c) c.textContent = idx + 1;
        });
    }

    window.recalculateOrderTotals = function() {
        var subTotal = 0;
        var totalDiscount = 0;
        var totalTax = 0;
        var taxRates = new Set();

        document.querySelectorAll('#soItemsBody tr').forEach(function(tr) {
            var qty = Math.max(0, parseFloat(tr.querySelector('.so-qty-input')?.value || 0));
            var price = Math.max(0, parseFloat(tr.querySelector('.so-price-input')?.value || 0));
            var discPct = Math.max(0, Math.min(100, parseFloat(tr.querySelector('.so-disc-input')?.value || 0)));
            var taxPct = Math.max(0, Math.min(100, parseFloat(tr.querySelector('.so-tax-select')?.value || 0)));

            var lineBase = qty * price;
            var lineDisc = lineBase * (discPct / 100);
            var taxable = lineBase - lineDisc;
            var lineTax = taxable * (taxPct / 100);
            var lineNet = lineBase - lineDisc;

            subTotal += lineBase;
            totalDiscount += lineDisc;
            totalTax += lineTax;
            if (taxPct > 0) taxRates.add(taxPct);

            var amtCell = tr.querySelector('.so-amt-cell');
            if (amtCell) amtCell.textContent = formatInrDecimal(lineNet);
        });

        var grandTotal = (subTotal - totalDiscount) + totalTax;
        document.getElementById('soSumSubtotal').textContent = '₹ ' + formatInrDecimal(subTotal);
        document.getElementById('soSumDiscount').textContent = '₹ ' + formatInrDecimal(totalDiscount);
        var taxLbl = 'Tax';
        if (taxRates.size === 1) {
            taxLbl = 'Tax (' + Array.from(taxRates)[0] + '%)';
        }
        document.getElementById('soSumTaxLabel').textContent = taxLbl;
        document.getElementById('soSumTax').textContent = '₹ ' + formatInrDecimal(totalTax);
        document.getElementById('soSumTotal').textContent = '₹ ' + formatInrDecimal(grandTotal);
    };

    window.openSoDatePicker = function(id) {
        var inp = document.getElementById(id);
        if (inp && typeof inp.showPicker === 'function') {
            try { inp.showPicker(); } catch (e) {}
        }
    };

    window.syncSoDateDisplay = function(inp, displayId) {
        var span = document.getElementById(displayId);
        if (!span || !inp || !inp.value) return;
        var parts = inp.value.split('-');
        if (parts.length === 3) {
            var dt = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
            var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            span.textContent = months[dt.getMonth()] + ' ' + String(dt.getDate()).padStart(2, '0') + ', ' + dt.getFullYear();
        }
    };

    window.toggleTermsBox = function() {
        var box = document.getElementById('soTermsBox');
        if (box) box.style.display = box.style.display === 'none' ? 'block' : 'none';
    };

    function closeAllCustomSelectMenus() {
        document.querySelectorAll('.kan-select-menu.open').forEach(function(m) {
            if (typeof m._kanClose === 'function') m._kanClose();
            else m.classList.remove('open', 'dropup', 'kan-select-menu-portal');
        });
        document.querySelectorAll('#createSalesOrderPage .kan-select-btn.is-open').forEach(function(b) {
            b.classList.remove('is-open');
        });
        document.querySelectorAll('#createSalesOrderPage .kan-select-wrap.is-elevated').forEach(function(w) {
            w.classList.remove('is-elevated');
            w.style.removeProperty('z-index');
        });
    }

    window.closeSoModal = function(id) {
        var m = document.getElementById(id);
        if (m) m.style.display = 'none';
    };

    window.openOrderPreviewModal = function() {
        closeAllCustomSelectMenus();
        var custSel = document.getElementById('soCustomerId');
        var custName = custSel ? custSel.options[custSel.selectedIndex]?.text : '';
        var orderDate = document.getElementById('soOrderDate')?.value || '';
        var delivDate = document.getElementById('soDeliveryDate')?.value || '';
        var total = document.getElementById('soSumTotal')?.textContent || '₹ 0.00';

        var rowsHtml = '';
        document.querySelectorAll('#soItemsBody tr').forEach(function(tr, i) {
            var pName = tr.querySelector('.so-prod-name-input')?.value || '';
            var qty = tr.querySelector('.so-qty-input')?.value || 1;
            var unit = tr.querySelector('.so-unit-select')?.value || '';
            var amt = tr.querySelector('.so-amt-cell')?.textContent || '0.00';
            rowsHtml += '<tr><td>' + (i + 1) + '</td><td>' + pName + '</td><td>' + qty + ' ' + unit + '</td><td style="text-align:right;">₹ ' + amt + '</td></tr>';
        });

        document.getElementById('soPreviewBody').innerHTML =
            '<div style="display:flex;justify-content:space-between;margin-bottom:10px;font-size:12px;">' +
                '<div><strong>Customer:</strong> ' + custName + '<br><span style="color:#64748B;">' + (document.getElementById('soCustomerAddress')?.textContent || '') + '</span></div>' +
                '<div style="text-align:right;"><strong>Order Date:</strong> ' + orderDate + '<br><strong>Delivery:</strong> ' + delivDate + '</div>' +
            '</div>' +
            '<table style="width:100%;border-collapse:collapse;font-size:12px;margin-bottom:10px;">' +
                '<thead><tr style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;"><th style="padding:6px;text-align:left;">#</th><th style="padding:6px;text-align:left;">Product</th><th style="padding:6px;text-align:left;">Qty</th><th style="padding:6px;text-align:right;">Amount</th></tr></thead>' +
                '<tbody>' + rowsHtml + '</tbody>' +
            '</table>' +
            '<div style="text-align:right;font-size:14px;font-weight:700;color:#2563EB;">Total Amount: ' + total + '</div>';
        document.getElementById('soPreviewModal').style.display = 'flex';
    };

    window.openTemplateModal = function() {
        closeAllCustomSelectMenus();
        document.getElementById('soTemplateModal').style.display = 'flex';
    };

    window.applyOrderTemplate = function(type) {
        var tbody = document.getElementById('soItemsBody');
        if (!tbody) return;
        tbody.innerHTML = '';
        if (type === 'standard') {
            starterItems.forEach(function(it) { addOrderItemRow(it); });
        } else {
            var p2 = productsCatalog[1] || productsCatalog[0];
            var p3 = productsCatalog[2] || productsCatalog[0];
            if (p2) addOrderItemRow({ product_id: p2.id, description: p2.description || p2.product_name, hsn_sac: '540752', quantity: 25, unit: p2.unit_name || 'Pcs', price: Number(p2.price || 1500), discount: 5, tax: 5 });
            if (p3) addOrderItemRow({ product_id: p3.id, description: p3.description || p3.product_name, hsn_sac: '620322', quantity: 20, unit: p3.unit_name || 'Pcs', price: Number(p3.price || 2000), discount: 5, tax: 5 });
        }
        closeSoModal('soTemplateModal');
        if (typeof window.showCompactToast === 'function') {
            window.showCompactToast('Template Applied', 'Order items populated from template.', 'success');
        }
    };

    window.openBulkUploadModal = function() {
        closeAllCustomSelectMenus();
        document.getElementById('soBulkModal').style.display = 'flex';
    };

    window.processBulkItems = function() {
        var raw = (document.getElementById('soBulkInput')?.value || '').trim();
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
                addOrderItemRow({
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
        closeSoModal('soBulkModal');
        if (added > 0 && typeof window.showCompactToast === 'function') {
            window.showCompactToast('Bulk Items Added', added + ' item(s) added to order.', 'success');
        }
    };

    window.submitSalesOrder = function(isDraft) {
        var items = [];
        document.querySelectorAll('#soItemsBody tr').forEach(function(tr) {
            items.push({
                product_id: tr.querySelector('.so-prod-id-input')?.value || 1,
                product_name: tr.querySelector('.so-prod-name-input')?.value || '',
                description: tr.querySelector('.so-desc-input')?.value || '',
                hsn_sac: tr.querySelector('.so-hsn-input')?.value || '',
                quantity: tr.querySelector('.so-qty-input')?.value || 1,
                unit: tr.querySelector('.so-unit-select')?.value || 'Pcs',
                price: tr.querySelector('.so-price-input')?.value || 0,
                discount: tr.querySelector('.so-disc-input')?.value || 0,
                tax: tr.querySelector('.so-tax-select')?.value || 0
            });
        });

        var payload = {
            order_no: document.getElementById('soOrderNo')?.value || '',
            customer_id: document.getElementById('soCustomerId')?.value,
            date: document.getElementById('soOrderDate')?.value,
            delivery_date: document.getElementById('soDeliveryDate')?.value,
            sales_person_id: document.getElementById('soSalesPersonId')?.value,
            payment_terms: document.getElementById('soPaymentTerms')?.value,
            ref_no: document.getElementById('soRefNo')?.value || '',
            shipping_method: document.getElementById('soShippingMethod')?.value || 'Courier',
            remarks: document.getElementById('soRemarks')?.value || '',
            shipping_address: document.getElementById('soShippingAddress')?.value || '',
            terms_conditions: document.getElementById('soTermsInput')?.value || '',
            is_draft: isDraft ? 1 : 0,
            items: items
        };

        var btn = isDraft ? document.getElementById('soSaveDraftBtn') : document.getElementById('soSubmitBtn');
        if (btn) btn.disabled = true;

        var url = isEditMode ? ('{{ url("sale/orders") }}/' + editOrderId + '/update') : '{{ url("sale/orders/store") }}';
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
                var toastTitle = isDraft ? 'Draft Saved' : (isEditMode ? 'Sales Order Updated' : 'Sales Order Created');
                var toastMsg = res.message || (isEditMode ? 'Sales Order updated successfully.' : 'Sales Order created successfully.');
                try {
                    sessionStorage.setItem('kan_so_pending_toast', JSON.stringify({ title: toastTitle, message: toastMsg, type: 'success' }));
                } catch (e) {}
                if (window.KanInstantRouter) {
                    window.KanInstantRouter.clearCache();
                    window.KanInstantRouter.navigate(res.redirect || '{{ url("sale/orders") }}');
                } else {
                    window.location.href = res.redirect || '{{ url("sale/orders") }}';
                }
            } else {
                if (typeof window.showCompactToast === 'function') {
                    window.showCompactToast('Save Failed', res.message || 'Could not save sales order.', 'error');
                }
            }
        })
        .catch(function() {
            if (btn) btn.disabled = false;
            if (typeof window.showCompactToast === 'function') {
                window.showCompactToast('Error', 'Failed to save sales order.', 'error');
            }
        });
    };

    function initCreateSalesOrder() {
        var pageEl = document.getElementById('createSalesOrderPage');
        if (pageEl && typeof window.initKanCustomSelects === 'function') {
            window.initKanCustomSelects(pageEl);
        }

        var tbody = document.getElementById('soItemsBody');
        if (tbody) {
            tbody.innerHTML = '';
            if (starterItems.length > 0) {
                starterItems.forEach(function(it) { addOrderItemRow(it); });
            } else {
                addOrderItemRow();
            }
        }

        var custSel = document.getElementById('soCustomerId');
        if (custSel) {
            custSel.addEventListener('change', function() {
                var opt = custSel.options[custSel.selectedIndex];
                if (opt) {
                    document.getElementById('soCustomerAddress').textContent = opt.getAttribute('data-address') || '';
                    document.getElementById('soCustomerGstin').textContent = opt.getAttribute('data-gstin') || '';
                }
            });
        }
    }

    if (document.readyState !== 'loading') initCreateSalesOrder();
    else document.addEventListener('DOMContentLoaded', initCreateSalesOrder);
})();
</script>

@endpush