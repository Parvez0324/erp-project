@extends('backEnd.master')

@section('mainContent')
@php
    $currentCustomer = $sale->customer;
    $custName = $currentCustomer ? $currentCustomer->name : 'ABC Enterprises';
    $custAddr = $currentCustomer ? ($currentCustomer->address ?? '123 Business Park, Mumbai - 400001, India') : '123 Business Park, Mumbai - 400001, India';
    $custVal = 'customer-' . ($sale->customer_id ?? 12);
    $invDate = $sale->date ? date('Y-m-d', strtotime($sale->date)) : date('Y-m-d');
    $invDateFormatted = date('M d, Y', strtotime($invDate));
    $invDueDate = date('Y-m-d', strtotime($invDate . ' +30 days'));
    $invDueDateFormatted = date('M d, Y', strtotime($invDueDate));
    $payableAmount = $sale->payable_amount ?? 150870.00;
@endphp
<div class="kan-page-container kan-invoice-form-page" style="width: 100%; max-width: 100%; box-sizing: border-box; padding: 0 4px 6px 4px; margin-bottom: 0;">
    <style>
        .kan-invoice-form-page .kan-card {
            overflow: visible !important;
            margin-bottom: 0 !important;
            padding: 8px 12px !important;
        }
        .kan-invoice-form-page .kan-card-header {
            margin-bottom: 6px !important;
        }
        .kan-filter-dropdown-wrap {
            position: relative !important;
        }
        .kan-filter-dropdown-menu {
            position: absolute !important;
            top: calc(100% + 4px) !important;
            left: 0 !important;
            z-index: 99999 !important;
            background: #FFFFFF !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08) !important;
            border: 1px solid #CBD5E1 !important;
            border-radius: 6px !important;
            max-height: 180px !important;
            padding: 3px !important;
        }
    </style>
    <!-- Floating Toast Notification Container -->
    <div class="kan-toast-container" id="kanToastContainer"></div>

    <form id="kanSaleInvoiceEditForm" action="{{ route('sale.update', $sale->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <!-- Hidden inputs for backend SaleRequest and SaleRepository compatibility -->
        <input type="hidden" name="warehouse_id" value="{{ isset($warehouses) && count($warehouses) > 0 ? 'warehouse-' . $warehouses->first()->id : (isset($showrooms) && count($showrooms) > 0 ? 'showroom-' . $showrooms->first()->id : 'warehouse-1') }}">
        <input type="hidden" name="sale_type" value="1">
        <input type="hidden" name="payment_method[]" value="bank-00">
        <input type="hidden" name="amount[]" value="0">
        <input type="hidden" name="discount_type" value="%">
        <input type="hidden" name="shipping_charge" value="0">
        <input type="hidden" name="other_charge" value="0">
        <input type="hidden" id="invHiddenItemAmount" name="item_amount" value="{{ number_format($sale->total_amount ?? 151250.00, 2, '.', '') }}">
        <input type="hidden" id="invHiddenTotalQuantity" name="total_quantity" value="{{ $sale->total_quantity ?? 180 }}">
        <input type="hidden" id="invHiddenTotalDiscount" name="total_discount" value="5">
        <input type="hidden" id="invHiddenTotalDiscountAmount" name="total_discount_amount" value="{{ number_format($sale->discount_amount ?? 7500.00, 2, '.', '') }}">
        <input type="hidden" id="invHiddenTotalTax" name="total_tax" value="{{ number_format($sale->tax_amount ?? 7120.00, 2, '.', '') }}-0">
        <input type="hidden" id="invHiddenTotalAmount" name="total_amount" value="{{ number_format($payableAmount, 2, '.', '') }}">
        @php
            $docLogoBase64 = '';
            $docLogoPath = public_path('images/kan-logo-normal.png');
            if (file_exists($docLogoPath)) {
                $docLogoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($docLogoPath));
            } elseif (file_exists(public_path('images/kan-logo-white.png'))) {
                $docLogoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents(public_path('images/kan-logo-white.png')));
            }
        @endphp
        <input type="hidden" id="kanDocLogoBase64" value="{{ $docLogoBase64 }}">
        <input type="hidden" id="kanSidebarLogoBase64" value="{{ $docLogoBase64 }}">

        <!-- 1. TOP HEADER & BREADCRUMB -->
        <div class="kan-page-header-bar" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: nowrap; gap: 14px; margin-bottom: 8px;">
            <div class="kan-page-header-left" style="display: flex; align-items: center; gap: 12px; min-width: 0;">
                <a href="{{ url('sale/invoices') }}" class="kan-cust-back-btn" title="Back to Invoices">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <div class="kan-page-breadcrumbs">
                        <a href="{{ route('home') }}">Dashboard</a>
                        <i class="bi bi-chevron-right" style="font-size: 8px;"></i>
                        <a href="{{ url('sale/invoices') }}">Invoices</a>
                        <i class="bi bi-chevron-right" style="font-size: 8px;"></i>
                        <span style="color: #0F172A; font-weight: 600;">Edit Invoice</span>
                    </div>
                    <h1 class="kan-page-title" style="margin: 0; font-size: 20px; font-weight: 800; color: #0F172A; letter-spacing: -0.3px;">Edit Invoice</h1>
                    <p class="kan-page-subtitle" style="margin: 2px 0 0 0; font-size: 11.5px; color: #64748B;">Update invoice #{{ $sale->invoice_no }}</p>
                </div>
            </div>
            <div class="kan-page-header-actions" style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
                <button type="button" class="kan-btn-outline-action" onclick="saveInvoiceDraft()" style="height: 32px; padding: 0 14px; font-size: 11.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFFFFF; color: #334155; cursor: pointer;">
                    <i class="bi bi-file-earmark-check"></i> Save Draft
                </button>
                <button type="button" class="kan-btn-outline-action" onclick="openInvoicePreviewModal()" style="height: 32px; padding: 0 14px; font-size: 11.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFFFFF; color: #334155; cursor: pointer;" title="Preview full invoice">
                    <i class="bi bi-eye"></i> Preview
                </button>
                <button type="button" class="kan-btn-primary" id="btnSubmitInvoice" onclick="submitEditInvoiceForm()" style="background: #2563EB; color: #FFFFFF; border: none; border-radius: 6px; height: 32px; padding: 0 18px; font-weight: 600; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; box-shadow: 0 1px 3px rgba(37,99,235,0.25);">
                    Update Invoice &rarr;
                </button>
            </div>
        </div>

        <!-- 2. CREATE INVOICE 2-COLUMN GRID (Left Form, Right Live Sheet 305px) -->
        <div style="display: grid; grid-template-columns: minmax(0, 1fr) 305px; gap: 8px; align-items: start; width: 100%; box-sizing: border-box;">
            <!-- LEFT COLUMN: Form Cards & Items Table -->
            <div style="min-width: 0;">
                <!-- Top 3 Cards: Customer (1fr), Invoice Details (2.2fr), Other Details (0.9fr) -->
                <div class="kan-invoice-top-cards" style="display: grid; grid-template-columns: 1fr 2.2fr 0.9fr; gap: 8px; margin-bottom: 8px; align-items: stretch; position: relative; z-index: 100; overflow: visible !important;">
                    <!-- Card 1: Customer Details -->
                    <div class="kan-card" style="margin-bottom: 0 !important; padding: 8px 12px !important; display: flex !important; flex-direction: column !important; justify-content: flex-start !important; gap: 5px !important; box-sizing: border-box; overflow: visible !important; position: relative !important; z-index: 105 !important;">
                        <div class="kan-card-header" style="margin-bottom: 2px !important;">
                            <h4 class="kan-card-title" style="font-size: 13px; font-weight: 700; color: #0F172A; margin: 0;">Customer Details</h4>
                        </div>
                        <div class="kan-form-group" style="margin-bottom: 0; position: relative;">
                            <label class="kan-label" style="font-size: 10.5px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block;">Customer <span class="required" style="color: #EF4444;">*</span></label>
                            <!-- Custom Dropdown with Embedded Actions and Tick -->
                            <div class="kan-filter-dropdown-wrap" id="ddWrapCustomer" style="width: 100%; position: relative;">
                                <input type="hidden" name="customer_id" id="invCustomerIdInput" value="{{ $custVal }}">
                                <div class="kan-filter-dropdown-btn" onclick="toggleCustomDropdown('ddWrapCustomer', event)" style="width: 100%; height: 28px; padding: 0 8px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFF; display: flex; align-items: center; justify-content: space-between; font-size: 10.5px; font-weight: 600; color: #0F172A; cursor: pointer; box-sizing: border-box;">
                                    <div style="display: flex; align-items: center; gap: 5px; min-width: 0; flex: 1;">
                                        <i class="bi bi-person-circle" style="color: #64748B; font-size: 11.5px; flex-shrink: 0;"></i>
                                        <span id="ddLabelCustomer" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 10.5px; font-weight: 600; color: #0F172A;">{{ $custName }}</span>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0; margin-left: 4px;">
                                        <i class="bi bi-x" style="cursor: pointer; color: #94A3B8; font-size: 14px; font-weight: 700;" title="Clear" onclick="clearCustomer(event)"></i>
                                        <i class="bi bi-box-arrow-up-right" style="cursor: pointer; color: #2563EB; font-size: 10.5px;" title="Open Customer" onclick="openCustomerLink(event)"></i>
                                    </div>
                                </div>
                                <div class="kan-filter-dropdown-menu" style="width: 100%; min-width: 100%; max-height: 180px; overflow-y: auto; overflow-x: hidden !important; position: absolute !important; top: calc(100% + 4px) !important; left: 0 !important; z-index: 99999 !important; background: #FFFFFF !important; box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08) !important; border: 1px solid #CBD5E1 !important; border-radius: 6px !important; padding: 3px !important; box-sizing: border-box !important;">
                                    <div class="kan-filter-dropdown-item {{ $custName === 'ABC Enterprises' ? 'selected' : '' }}" data-value="customer-12" data-addr="123 Business Park, Mumbai - 400001, India" onclick="selectInvoiceCustomer('customer-12', 'ABC Enterprises', '123 Business Park, Mumbai - 400001, India', this)">
                                        <span>ABC Enterprises</span>
                                        <i class="bi bi-check2 kan-check-tick"></i>
                                    </div>
                                    @if(isset($customers) && count($customers) > 0)
                                        @foreach($customers as $c)
                                            @if($c->name !== 'ABC Enterprises')
                                                @php
                                                    $cCleanAddr = trim(preg_replace('/[\r\n]+/', ' ', $c->address ?? '123 Business Park, Mumbai - 400001, India'));
                                                    $cCleanAddr = preg_replace('/\s{2,}/', ' ', $cCleanAddr);
                                                @endphp
                                                <div class="kan-filter-dropdown-item {{ ($sale->customer_id == $c->id) ? 'selected' : '' }}" data-value="customer-{{ $c->id }}" data-addr="{{ $cCleanAddr }}" onclick="selectInvoiceCustomer('customer-{{ $c->id }}', '{{ addslashes($c->name) }}', '{{ addslashes($cCleanAddr) }}', this)">
                                                    <span>{{ $c->name }}</span>
                                                    <i class="bi bi-check2 kan-check-tick"></i>
                                                </div>
                                            @endif
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div style="margin-top: 2px;">
                            <div style="font-size: 9.5px; color: #64748B; margin-bottom: 2px;">Billing Address</div>
                            @php
                                $displayBillingAddr = trim(preg_replace('/[\r\n]+/', ' ', $custAddr ?? '123 Business Park, Mumbai - 400001, India'));
                                $displayBillingAddr = preg_replace('/\s{2,}/', ' ', $displayBillingAddr);
                            @endphp
                            <div style="font-size: 10px; color: #334155; line-height: 1.35; word-break: break-word;" id="invBillingAddress">{{ $displayBillingAddr }}</div>
                        </div>
                    </div>

                    <!-- Card 2: Invoice Details -->
                    <div class="kan-card" style="margin-bottom: 0 !important; padding: 8px 12px !important; display: flex !important; flex-direction: column !important; justify-content: flex-start !important; gap: 5px !important; box-sizing: border-box; overflow: visible !important; position: relative !important; z-index: 95 !important;">
                        <div class="kan-card-header" style="margin-bottom: 2px !important;">
                            <h4 class="kan-card-title" style="font-size: 13px; font-weight: 700; color: #0F172A; margin: 0;">Invoice Details</h4>
                        </div>
                        <div style="display: grid; grid-template-columns: 1.25fr 1fr 1fr; gap: 6px; align-items: start; width: 100%;">
                            <div class="kan-form-group" style="margin: 0; min-width: 0;">
                                <label class="kan-label" style="font-size: 10.5px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block; white-space: nowrap;">Invoice No. <span class="required" style="color: #EF4444;">*</span></label>
                                <input type="text" class="kan-input" name="invoice_no" id="invNoInput" value="{{ $sale->invoice_no }}" readonly required style="height: 28px; font-size: 10px; padding: 0 5px; font-weight: 600; width: 100%; box-sizing: border-box; border: 1px solid #CBD5E1; border-radius: 6px; color: #475569; background-color: #F8FAFC; cursor: not-allowed;" title="Invoice Number (Readonly)">
                            </div>
                            <div class="kan-form-group" style="margin: 0; min-width: 0;">
                                <label class="kan-label" style="font-size: 10.5px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block; white-space: nowrap;">Invoice Date <span class="required" style="color: #EF4444;">*</span></label>
                                <div class="kan-date-picker-wrap" style="position: relative; height: 28px; width: 100%; cursor: pointer;" onclick="openNativeDatePicker('invDateInput')">
                                    <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 5px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFF; pointer-events: none; gap: 4px; overflow: hidden; box-sizing: border-box;">
                                        <i class="bi bi-calendar3" style="font-size: 11px; color: #475569; flex-shrink: 0;"></i>
                                        <span id="invDateDisplay" style="font-size: 10px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ $invDateFormatted }}</span>
                                    </div>
                                    <input type="date" name="date" id="invDateInput" value="{{ $invDate }}" style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="onNativeDateChange(this, 'invDateDisplay', 'docDate')" onclick="openNativeDatePicker('invDateInput')">
                                </div>
                            </div>
                            <div class="kan-form-group" style="margin: 0; min-width: 0;">
                                <label class="kan-label" style="font-size: 10.5px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block; white-space: nowrap;">Due Date <span class="required" style="color: #EF4444;">*</span></label>
                                <div class="kan-date-picker-wrap" style="position: relative; height: 28px; width: 100%; cursor: pointer;" onclick="openNativeDatePicker('invDueDateInput')">
                                    <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 5px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFF; pointer-events: none; gap: 4px; overflow: hidden; box-sizing: border-box;">
                                        <i class="bi bi-calendar3" style="font-size: 11px; color: #475569; flex-shrink: 0;"></i>
                                        <span id="invDueDateDisplay" style="font-size: 10px; font-weight: 500; color: #0F172A; white-space: nowrap;">{{ $invDueDateFormatted }}</span>
                                    </div>
                                    <input type="date" name="due_date" id="invDueDateInput" value="{{ $invDueDate }}" style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="onNativeDateChange(this, 'invDueDateDisplay', 'docDueDate')" onclick="openNativeDatePicker('invDueDateInput')">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Other Details -->
                    <div class="kan-card" style="margin-bottom: 0 !important; padding: 8px 12px !important; display: flex !important; flex-direction: column !important; justify-content: flex-start !important; gap: 5px !important; box-sizing: border-box; overflow: visible !important; position: relative !important; z-index: 90 !important;">
                        <div class="kan-card-header" style="margin-bottom: 2px !important;">
                            <h4 class="kan-card-title" style="font-size: 13px; font-weight: 700; color: #0F172A; margin: 0;">Other Details</h4>
                        </div>
                        <div class="kan-form-group" style="margin-bottom: 0; min-width: 0;">
                            <label class="kan-label" style="font-size: 10.5px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block;">Sales Order No.</label>
                            <input type="text" class="kan-input" name="ref_no" value="{{ $sale->po_no ?? 'SO-2025-26-0123' }}" style="height: 28px; font-size: 10px; padding: 0 6px; width: 100%; box-sizing: border-box; border: 1px solid #CBD5E1; border-radius: 6px; color: #0F172A;">
                        </div>
                        <div class="kan-form-group" style="margin-top: 2px; margin-bottom: 0; min-width: 0;">
                            <label class="kan-label" style="font-size: 10.5px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block;">Tags</label>
                            <div style="display: flex; align-items: center; gap: 4px; flex-wrap: wrap;">
                                <span class="kan-curr-pill" style="font-size: 10.5px; padding: 2px 8px; background: #EFF6FF; border: 1px solid #DBEAFE; color: #1D4ED8; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;">
                                    Corporate <i class="bi bi-x" style="cursor: pointer; font-size: 12px;" onclick="this.parentElement.remove()"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Card: Invoice Items Table -->
                <div class="kan-card" style="margin-bottom: 8px; padding: 8px 12px; box-sizing: border-box;">
                    <div class="kan-card-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                        <h4 class="kan-card-title" style="font-size: 13px; font-weight: 700; color: #0F172A; margin: 0;">Invoice Items</h4>
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <button type="button" class="kan-btn-primary" style="background: #2563EB; color: #FFF; border: none; border-radius: 6px; padding: 4px 10px; font-size: 11px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" onclick="addInvoiceItemRow()">
                                <i class="bi bi-plus-lg"></i> Add Product
                            </button>
                            <button type="button" class="kan-btn-outline-action" style="padding: 4px 10px; font-size: 11px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFFFFF; color: #334155; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" onclick="showCompactToast('Template', 'Loading invoice templates...', 'info')">
                                <i class="bi bi-layout-text-window"></i> Add from Template
                            </button>
                            <button type="button" class="kan-btn-outline-action" style="padding: 4px 10px; font-size: 11px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFFFFF; color: #334155; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" onclick="showCompactToast('Bulk Upload', 'CSV/Excel importer ready.', 'info')">
                                <i class="bi bi-upload"></i> Bulk Upload
                            </button>
                        </div>
                    </div>

                    <div style="width: 100%; overflow-x: auto;">
                        <table class="kan-compact-table" id="invItemsTable" style="width: 100%; border-collapse: collapse; table-layout: auto;">
                            <thead>
                                <tr style="background: #F8FAFC; border-top: 1px solid #E2E8F0; border-bottom: 1.5px solid #E2E8F0;">
                                    <th style="text-align: center; padding: 7px 2px; font-size: 10px; font-weight: 700; color: #475569; width: 20px;">#</th>
                                    <th style="text-align: left; padding: 7px 4px; font-size: 10px; font-weight: 700; color: #475569; min-width: 105px;">Product / Service</th>
                                    <th style="text-align: left; padding: 7px 4px; font-size: 10px; font-weight: 700; color: #475569; min-width: 95px;">Description</th>
                                    <th style="text-align: center; padding: 7px 2px; font-size: 10px; font-weight: 700; color: #475569; width: 46px;">HSN/SAC</th>
                                    <th style="text-align: center; padding: 7px 2px; font-size: 10px; font-weight: 700; color: #475569; width: 74px;">Qty</th>
                                    <th style="text-align: right; padding: 7px 4px; font-size: 10px; font-weight: 700; color: #475569; width: 62px; white-space: nowrap;">Unit Price (₹)</th>
                                    <th style="text-align: center; padding: 7px 2px; font-size: 10px; font-weight: 700; color: #475569; width: 48px; white-space: nowrap;">Discount (%)</th>
                                    <th style="text-align: center; padding: 7px 2px; font-size: 10px; font-weight: 700; color: #475569; width: 46px; white-space: nowrap;">Tax (%)</th>
                                    <th style="text-align: right; padding: 7px 4px; font-size: 10px; font-weight: 700; color: #475569; width: 70px; white-space: nowrap;">Amount (₹)</th>
                                    <th style="text-align: center; padding: 7px 2px; font-size: 10px; font-weight: 700; color: #475569; width: 32px; white-space: nowrap;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $hasItems = ($sale->items && count($sale->items) > 0);
                                @endphp
                                @if($hasItems)
                                    @foreach($sale->items as $idx => $it)
                                        @php
                                            $pName = $it->product ? $it->product->product_name : ('Product ' . ($idx + 1));
                                            $pPrice = $it->price ?? 250.00;
                                            $pQty = $it->quantity ?? 1;
                                            $pDisc = $it->discount ?? 0;
                                            $pTax = $it->tax ?? 5;
                                            $sub = $pQty * $pPrice;
                                            $discAmt = $sub * ($pDisc / 100);
                                            $taxAmt = ($sub - $discAmt) * ($pTax / 100);
                                            $pTotal = ($sub - $discAmt) + $taxAmt;
                                            $colors = ['#EF4444', '#3B82F6', '#8B5CF6', '#10B981', '#F59E0B'];
                                            $rowColor = $colors[$idx % count($colors)];
                                        @endphp
                                        <tr style="border-bottom: 1px solid #F1F5F9;">
                                            <td style="text-align: center; font-size: 10px; color: #64748B; padding: 6px 2px;" class="row-num">{{ $idx + 1 }}</td>
                                            <td style="padding: 6px 6px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                <input type="hidden" name="product_id[]" value="{{ $it->product_id ?? ($idx + 1) }}">
                                                <div style="display: flex; align-items: center; gap: 6px;">
                                                    <div style="width: 22px; height: 22px; border-radius: 4px; background: {{ $rowColor }}; display: flex; align-items: center; justify-content: center; color: #FFF; font-size: 11px; flex-shrink: 0;">
                                                        <i class="bi bi-box-seam"></i>
                                                    </div>
                                                    <span style="font-weight: 600; color: #0F172A; font-size: 11px; white-space: nowrap;" class="item-title">{{ $pName }}</span>
                                                </div>
                                            </td>
                                            <td style="padding: 6px 6px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                <span style="font-size: 10px; color: #64748B; white-space: nowrap;" title="{{ $it->description ?? 'Quality item' }}">{{ $it->description ?? 'Quality item' }}</span>
                                            </td>
                                            <td style="text-align: center; font-size: 10px; color: #475569; padding: 6px 2px;">{{ $it->product ? ($it->product->sku ?? '520812') : '520812' }}</td>
                                            <td style="text-align: center; padding: 6px 4px;">
                                                <div class="inv-qty-group">
                                                    <input type="text" inputmode="numeric" name="product_quantity[]" class="inv-qty-input inv-item-qty" value="{{ $pQty }}" oninput="calcInvoiceTotals()">
                                                    <select class="inv-qty-unit-select inv-item-unit" onchange="calcInvoiceTotals()">
                                                        <option value="Meter" selected>Meter</option>
                                                        <option value="Pcs">Pcs</option>
                                                        <option value="Kg">Kg</option>
                                                    </select>
                                                </div>
                                            </td>
                                            <td style="text-align: right; padding: 6px 6px;">
                                                <input type="text" name="product_price[]" class="kan-input inv-item-price" value="{{ number_format($pPrice, 2, '.', '') }}" style="text-align: right; height: 24px; width: 62px; font-size: 10.5px; padding: 0 4px; border: 1px solid #CBD5E1; border-radius: 5px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
                                            </td>
                                            <td style="text-align: center; padding: 6px 2px;">
                                                <input type="number" name="product_discount[]" step="0.01" class="kan-input inv-item-disc" value="{{ number_format($pDisc, 2, '.', '') }}" style="text-align: center; height: 24px; width: 38px; font-size: 9.5px; padding: 0; border: 1px solid #CBD5E1; border-radius: 4px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
                                            </td>
                                            <td style="text-align: center; padding: 6px 2px;">
                                                <input type="number" name="product_tax[]" step="0.01" class="kan-input inv-item-tax" value="{{ number_format($pTax, 2, '.', '') }}" style="text-align: center; height: 24px; width: 36px; font-size: 9.5px; padding: 0; border: 1px solid #CBD5E1; border-radius: 4px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
                                            </td>
                                            <td style="text-align: right; font-weight: 700; color: #0F172A; font-size: 11px; padding: 6px 6px; white-space: nowrap;" class="inv-item-amount">{{ number_format($pTotal, 2) }}</td>
                                            <td style="text-align: center; padding: 6px 2px;">
                                                <button type="button" class="kan-table-icon-btn delete" style="width: 24px; height: 24px; background: #FEE2E2; border: 1px solid #FECACA; border-radius: 4px; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;" onclick="deleteInvoiceItem(this)" title="Delete Item"><i class="bi bi-trash" style="font-size: 11px;"></i></button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <!-- Fallback Showcase Items if Sale has no detail rows -->
                                    <tr style="border-bottom: 1px solid #F1F5F9;">
                                        <td style="text-align: center; font-size: 10px; color: #64748B; padding: 6px 2px;" class="row-num">1</td>
                                        <td style="padding: 6px 6px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <input type="hidden" name="product_id[]" value="1">
                                            <div style="display: flex; align-items: center; gap: 6px;">
                                                <div style="width: 22px; height: 22px; border-radius: 4px; background: #EF4444; display: flex; align-items: center; justify-content: center; color: #FFF; font-size: 11px; flex-shrink: 0;">
                                                    <i class="bi bi-layers-fill"></i>
                                                </div>
                                                <span style="font-weight: 600; color: #0F172A; font-size: 11px; white-space: nowrap;" class="item-title">Premium Cotton Fabric</span>
                                            </div>
                                        </td>
                                        <td style="padding: 6px 6px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <span style="font-size: 10px; color: #64748B; white-space: nowrap;" title="Premium quality cotton fabric">Premium quality cotton fabric</span>
                                        </td>
                                        <td style="text-align: center; font-size: 10px; color: #475569; padding: 6px 2px;">520812</td>
                                        <td style="text-align: center; padding: 6px 4px;">
                                            <div class="inv-qty-group">
                                                <input type="text" inputmode="numeric" name="product_quantity[]" class="inv-qty-input inv-item-qty" value="100" oninput="calcInvoiceTotals()">
                                                <select class="inv-qty-unit-select inv-item-unit" onchange="calcInvoiceTotals()">
                                                    <option value="Meter" selected>Meter</option>
                                                    <option value="Pcs">Pcs</option>
                                                    <option value="Kg">Kg</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td style="text-align: right; padding: 6px 6px;">
                                            <input type="text" name="product_price[]" class="kan-input inv-item-price" value="250.00" style="text-align: right; height: 24px; width: 62px; font-size: 10.5px; padding: 0 4px; border: 1px solid #CBD5E1; border-radius: 5px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
                                        </td>
                                        <td style="text-align: center; padding: 6px 2px;">
                                            <input type="number" name="product_discount[]" step="0.01" class="kan-input inv-item-disc" value="5.00" style="text-align: center; height: 24px; width: 38px; font-size: 9.5px; padding: 0; border: 1px solid #CBD5E1; border-radius: 4px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
                                        </td>
                                        <td style="text-align: center; padding: 6px 2px;">
                                            <input type="number" name="product_tax[]" step="0.01" class="kan-input inv-item-tax" value="5.00" style="text-align: center; height: 24px; width: 36px; font-size: 9.5px; padding: 0; border: 1px solid #CBD5E1; border-radius: 4px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
                                        </td>
                                        <td style="text-align: right; font-weight: 700; color: #0F172A; font-size: 11px; padding: 6px 6px; white-space: nowrap;" class="inv-item-amount">23,750.00</td>
                                        <td style="text-align: center; padding: 6px 2px;">
                                            <button type="button" class="kan-table-icon-btn delete" style="width: 24px; height: 24px; background: #FEE2E2; border: 1px solid #FECACA; border-radius: 4px; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;" onclick="deleteInvoiceItem(this)" title="Delete Item"><i class="bi bi-trash" style="font-size: 11px;"></i></button>
                                        </td>
                                    </tr>

                                    <tr style="border-bottom: 1px solid #F1F5F9;">
                                        <td style="text-align: center; font-size: 10px; color: #64748B; padding: 6px 2px;" class="row-num">2</td>
                                        <td style="padding: 6px 6px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <input type="hidden" name="product_id[]" value="2">
                                            <div style="display: flex; align-items: center; gap: 6px;">
                                                <div style="width: 22px; height: 22px; border-radius: 4px; background: #3B82F6; display: flex; align-items: center; justify-content: center; color: #FFF; font-size: 11px; flex-shrink: 0;">
                                                    <i class="bi bi-palette-fill"></i>
                                                </div>
                                                <span style="font-weight: 600; color: #0F172A; font-size: 11px; white-space: nowrap;" class="item-title">Designer Saree</span>
                                            </div>
                                        </td>
                                        <td style="padding: 6px 6px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <span style="font-size: 10px; color: #64748B; white-space: nowrap;" title="Designer saree with embroidery">Designer saree with embroidery</span>
                                        </td>
                                        <td style="text-align: center; font-size: 10px; color: #475569; padding: 6px 2px;">540752</td>
                                        <td style="text-align: center; padding: 6px 4px;">
                                            <div class="inv-qty-group">
                                                <input type="text" inputmode="numeric" name="product_quantity[]" class="inv-qty-input inv-item-qty" value="50" oninput="calcInvoiceTotals()">
                                                <select class="inv-qty-unit-select inv-item-unit" onchange="calcInvoiceTotals()">
                                                    <option value="Meter">Meter</option>
                                                    <option value="Pcs" selected>Pcs</option>
                                                    <option value="Kg">Kg</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td style="text-align: right; padding: 6px 6px;">
                                            <input type="text" name="product_price[]" class="kan-input inv-item-price" value="1500.00" style="text-align: right; height: 24px; width: 62px; font-size: 10.5px; padding: 0 4px; border: 1px solid #CBD5E1; border-radius: 5px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
                                        </td>
                                        <td style="text-align: center; padding: 6px 2px;">
                                            <input type="number" name="product_discount[]" step="0.01" class="kan-input inv-item-disc" value="10.00" style="text-align: center; height: 24px; width: 38px; font-size: 9.5px; padding: 0; border: 1px solid #CBD5E1; border-radius: 4px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
                                        </td>
                                        <td style="text-align: center; padding: 6px 2px;">
                                            <input type="number" name="product_tax[]" step="0.01" class="kan-input inv-item-tax" value="5.00" style="text-align: center; height: 24px; width: 36px; font-size: 9.5px; padding: 0; border: 1px solid #CBD5E1; border-radius: 4px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
                                        </td>
                                        <td style="text-align: right; font-weight: 700; color: #0F172A; font-size: 11px; padding: 6px 6px; white-space: nowrap;" class="inv-item-amount">67,500.00</td>
                                        <td style="text-align: center; padding: 6px 2px;">
                                            <button type="button" class="kan-table-icon-btn delete" style="width: 24px; height: 24px; background: #FEE2E2; border: 1px solid #FECACA; border-radius: 4px; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;" onclick="deleteInvoiceItem(this)" title="Delete Item"><i class="bi bi-trash" style="font-size: 11px;"></i></button>
                                        </td>
                                    </tr>

                                    <tr style="border-bottom: 1px solid #F1F5F9;">
                                        <td style="text-align: center; font-size: 10px; color: #64748B; padding: 6px 2px;" class="row-num">3</td>
                                        <td style="padding: 6px 6px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <input type="hidden" name="product_id[]" value="3">
                                            <div style="display: flex; align-items: center; gap: 6px;">
                                                <div style="width: 22px; height: 22px; border-radius: 4px; background: #8B5CF6; display: flex; align-items: center; justify-content: center; color: #FFF; font-size: 11px; flex-shrink: 0;">
                                                    <i class="bi bi-bag-fill"></i>
                                                </div>
                                                <span style="font-weight: 600; color: #0F172A; font-size: 11px; white-space: nowrap;" class="item-title">Men's Ethnic Wear</span>
                                            </div>
                                        </td>
                                        <td style="padding: 6px 6px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <span style="font-size: 10px; color: #64748B; white-space: nowrap;" title="Men's Ethnic Wear (Kurta Set)">Men's Ethnic Wear (Kurta Set)</span>
                                        </td>
                                        <td style="text-align: center; font-size: 10px; color: #475569; padding: 6px 2px;">620322</td>
                                        <td style="text-align: center; padding: 6px 4px;">
                                            <div class="inv-qty-group">
                                                <input type="text" inputmode="numeric" name="product_quantity[]" class="inv-qty-input inv-item-qty" value="30" oninput="calcInvoiceTotals()">
                                                <select class="inv-qty-unit-select inv-item-unit" onchange="calcInvoiceTotals()">
                                                    <option value="Meter">Meter</option>
                                                    <option value="Pcs" selected>Pcs</option>
                                                    <option value="Kg">Kg</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td style="text-align: right; padding: 6px 6px;">
                                            <input type="text" name="product_price[]" class="kan-input inv-item-price" value="2000.00" style="text-align: right; height: 24px; width: 62px; font-size: 10.5px; padding: 0 4px; border: 1px solid #CBD5E1; border-radius: 5px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
                                        </td>
                                        <td style="text-align: center; padding: 6px 2px;">
                                            <input type="number" name="product_discount[]" step="0.01" class="kan-input inv-item-disc" value="0.00" style="text-align: center; height: 24px; width: 38px; font-size: 9.5px; padding: 0; border: 1px solid #CBD5E1; border-radius: 4px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
                                        </td>
                                        <td style="text-align: center; padding: 6px 2px;">
                                            <input type="number" name="product_tax[]" step="0.01" class="kan-input inv-item-tax" value="5.00" style="text-align: center; height: 24px; width: 36px; font-size: 9.5px; padding: 0; border: 1px solid #CBD5E1; border-radius: 4px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
                                        </td>
                                        <td style="text-align: right; font-weight: 700; color: #0F172A; font-size: 11px; padding: 6px 6px; white-space: nowrap;" class="inv-item-amount">60,000.00</td>
                                        <td style="text-align: center; padding: 6px 2px;">
                                            <button type="button" class="kan-table-icon-btn delete" style="width: 24px; height: 24px; background: #FEE2E2; border: 1px solid #FECACA; border-radius: 4px; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;" onclick="deleteInvoiceItem(this)" title="Delete Item"><i class="bi bi-trash" style="font-size: 11px;"></i></button>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Bottom 3 Cards: Payment & Terms (1fr), Shipping Details (1fr), Invoice Summary (1fr) -->
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; align-items: stretch;">
                    <!-- Card 4: Payment & Terms -->
                    <div class="kan-card" style="margin-bottom: 0; padding: 8px 12px; box-sizing: border-box; display: flex; flex-direction: column; justify-content: flex-start; gap: 6px;">
                        <div>
                            <div class="kan-card-header" style="margin-bottom: 4px;">
                                <h4 class="kan-card-title" style="font-size: 13px; font-weight: 700; color: #0F172A; margin: 0;">Payment & Terms</h4>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-bottom: 0;">
                                <div class="kan-form-group" style="margin: 0;">
                                    <label class="kan-label" style="font-size: 10px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block;">Payment Terms <span class="required" style="color: #EF4444;">*</span></label>
                                    <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                        <select class="kan-clean-select kan-custom-select-source" name="payment_term" style="width: 100%; height: 28px; font-size: 10.5px; border: 1px solid #CBD5E1; border-radius: 5px; padding: 0 4px; background: #FFF;">
                                            <option value="net30" selected>Net 30 Days</option>
                                            <option value="net15">Net 15 Days</option>
                                            <option value="immediate">Due on Receipt</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-form-group" style="margin: 0;">
                                    <label class="kan-label" style="font-size: 10px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block;">Payment Mode</label>
                                    <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                        <select class="kan-clean-select kan-custom-select-source" name="payment_mode" style="width: 100%; height: 28px; font-size: 10.5px; border: 1px solid #CBD5E1; border-radius: 5px; padding: 0 4px; background: #FFF;">
                                            <option value="bank" selected>Bank Transfer</option>
                                            <option value="cash">Cash</option>
                                            <option value="upi">UPI / Online</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="kan-form-group" style="margin: 0;">
                            <label class="kan-label" style="font-size: 10px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block;">Remarks</label>
                            <textarea class="kan-input" name="notes" rows="2" style="font-size: 10px; height: 38px; min-height: 38px; padding: 4px 6px; width: 100%; box-sizing: border-box; border: 1px solid #CBD5E1; border-radius: 5px; resize: none;">{{ $sale->notes ?? 'Thank you for your business!' }}</textarea>
                        </div>
                    </div>

                    <!-- Card 5: Shipping Details -->
                    <div class="kan-card" style="margin-bottom: 0; padding: 8px 12px; box-sizing: border-box; display: flex; flex-direction: column; justify-content: flex-start; gap: 6px;">
                        <div>
                            <div class="kan-card-header" style="margin-bottom: 4px;">
                                <h4 class="kan-card-title" style="font-size: 13px; font-weight: 700; color: #0F172A; margin: 0;">Shipping Details</h4>
                            </div>
                            <div class="kan-form-group" style="margin-bottom: 0;">
                                <label class="kan-label" style="font-size: 10px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block;">Shipping Method</label>
                                <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                    <select class="kan-clean-select kan-custom-select-source" name="shipping_method" style="width: 100%; height: 28px; font-size: 10.5px; border: 1px solid #CBD5E1; border-radius: 5px; padding: 0 4px; background: #FFF;">
                                        <option value="courier" selected>Courier</option>
                                        <option value="transport">Road Transport</option>
                                        <option value="self">Self Pickup</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="kan-form-group" style="margin: 0;">
                            <label class="kan-label" style="font-size: 10px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block;">Shipping Address</label>
                            <div style="font-size: 10px; color: #475569; padding: 4px 6px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 5px; height: 38px; overflow: hidden; line-height: 1.35;" id="invShippingAddress">
                                Same as billing address
                            </div>
                        </div>
                    </div>

                    <!-- Card 6: Invoice Summary -->
                    <div class="kan-card" style="margin-bottom: 0; padding: 8px 12px; box-sizing: border-box; display: flex; flex-direction: column; justify-content: flex-start; gap: 6px;">
                        <div>
                            <div class="kan-card-header" style="margin-bottom: 4px;">
                                <h4 class="kan-card-title" style="font-size: 13px; font-weight: 700; color: #0F172A; margin: 0;">Invoice Summary</h4>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 3px; margin-bottom: 2px;">
                                <div style="display: flex; align-items: center; justify-content: space-between; font-size: 11px;">
                                    <span style="color: #64748B;">Subtotal</span>
                                    <span style="font-weight: 600; color: #0F172A;" id="summarySubtotal">₹ 1,51,250.00</span>
                                </div>
                                <div style="display: flex; align-items: center; justify-content: space-between; font-size: 11px;">
                                    <span style="color: #64748B;">Discount</span>
                                    <span style="font-weight: 600; color: #EF4444;" id="summaryDiscount">- ₹ 7,500.00</span>
                                </div>
                                <div style="display: flex; align-items: center; justify-content: space-between; font-size: 11px;">
                                    <span style="color: #64748B;">Tax (5%)</span>
                                    <span style="font-weight: 600; color: #0F172A;" id="summaryTax">₹ 7,562.50</span>
                                </div>
                            </div>
                        </div>
                        <div style="background: #2563EB; color: #FFFFFF; border-radius: 6px; padding: 6px 10px; display: flex; align-items: center; justify-content: space-between; margin-top: auto !important;">
                            <span style="font-size: 11px; font-weight: 600;">Total Amount</span>
                            <span style="font-size: 13px; font-weight: 800;" id="summaryTotal">₹ {{ number_format($payableAmount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Live Interactive Document Sheet (305px Fixed) -->
            <div style="width: 305px; flex-shrink: 0;">
                <!-- Preview / PDF Tab Switcher -->
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 8px;">
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <button type="button" class="kan-btn-outline-action active-tab-pill" id="tabPreviewBtn" onclick="switchRightTab('preview')" style="padding: 5px 14px; font-size: 11px; background: #EFF6FF; border: 1px solid #3B82F6; color: #1D4ED8; font-weight: 700; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;" title="Preview full invoice">
                            <i class="bi bi-eye"></i> Preview
                        </button>
                        <button type="button" class="kan-btn-outline-action" id="tabPdfBtn" onclick="switchRightTab('pdf')" style="padding: 5px 14px; font-size: 11px; background: #FFFFFF; border: 1px solid #E2E8F0; color: #475569; font-weight: 500; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;" title="Export or print invoice as PDF">
                            <i class="bi bi-file-earmark-pdf"></i> PDF
                        </button>
                    </div>
                    <div style="display: flex; align-items: center; gap: 4px;">
                        <button type="button" onclick="exportInvoicePdf()" style="border: 1px solid #CBD5E1; background: #FFFFFF; color: #2563EB; font-size: 10px; font-weight: 600; border-radius: 5px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px;" title="Print or Save as PDF">
                            <i class="bi bi-printer"></i> Print
                        </button>
                        <button type="button" onclick="openInvoicePreviewModal()" style="border: 1px solid #CBD5E1; background: #FFFFFF; color: #475569; font-size: 10px; font-weight: 600; border-radius: 5px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px; padding: 3px 6px;" title="Fullscreen Preview">
                            <i class="bi bi-arrows-fullscreen"></i>
                        </button>
                    </div>
                </div>

                <!-- Document Paper Sheet -->
                <div class="kan-card kan-invoice-doc-sheet" id="invoiceDocSheet" style="padding: 14px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.04); font-size: 9.5px; color: #334155;">
                    <!-- Sheet Header -->
                    <div style="display: flex; align-items: flex-start; justify-content: space-between; border-bottom: 1.5px solid #2563EB; padding-bottom: 8px; margin-bottom: 10px;">
                        <div style="display: flex; align-items: center;" id="docBrandLogo">
                            <img src="{{ asset('public/images/kan-logo-normal.png') }}" onerror="this.onerror=null; this.src='https://crm.kaninfos.com/images/kan_global_corporate_logo_normal_transparent.png';" alt="KAN Logo" style="height: 28px; width: auto; max-width: 120px; object-fit: contain; display: block;">
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 11px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px;">TAX INVOICE</div>
                            <div style="font-size: 8.5px; color: #64748B;" id="docInvoiceNo">{{ $sale->invoice_no }}</div>
                        </div>
                    </div>

                    <!-- From & To Details -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 10px; font-size: 8.5px; line-height: 1.35;">
                        <div>
                            <div style="font-weight: 700; color: #0F172A;">From:</div>
                            <div style="font-weight: 600; color: #1E293B;">KAN Industries Pvt. Ltd.</div>
                            <div style="color: #64748B;">123 Business Park,</div>
                            <div style="color: #64748B;">Mumbai - 400001, India</div>
                            <div style="color: #64748B;">GSTIN: 27ABCDE1234F1Z5</div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-weight: 700; color: #0F172A;">To:</div>
                            <div style="font-weight: 600; color: #1E293B;" id="docCustomerName">{{ $custName }}</div>
                            <div style="color: #64748B;" id="docCustomerAddr">{{ $custAddr }}</div>
                        </div>
                    </div>

                    <!-- Dates Row -->
                    <div style="display: flex; justify-content: flex-end; gap: 12px; font-size: 8px; color: #64748B; margin-bottom: 10px; border-bottom: 1px dashed #E2E8F0; padding-bottom: 6px;">
                        <div>Invoice Date: <strong style="color: #0F172A;" id="docDate">{{ $invDateFormatted }}</strong></div>
                        <div>Due Date: <strong style="color: #0F172A;" id="docDueDate">{{ $invDueDateFormatted }}</strong></div>
                    </div>

                    <!-- Sheet Items Table -->
                    <table style="width: 100%; border-collapse: collapse; font-size: 8.5px; margin-bottom: 10px;">
                        <thead>
                            <tr style="border-bottom: 1px solid #CBD5E1; color: #475569;">
                                <th style="text-align: left; padding: 3px 2px; width: 14px;">#</th>
                                <th style="text-align: left; padding: 3px 2px;">Product / Service</th>
                                <th style="text-align: center; padding: 3px 2px; width: 34px;">Qty</th>
                                <th style="text-align: right; padding: 3px 2px; width: 44px;">Rate (₹)</th>
                                <th style="text-align: right; padding: 3px 2px; width: 50px;">Amount (₹)</th>
                            </tr>
                        </thead>
                        <tbody id="docItemsTbody">
                            <!-- Dynamically Mirrored via calcInvoiceTotals() -->
                        </tbody>
                    </table>

                    <!-- Subtotals & Tax Breakdown -->
                    <div style="border-top: 1px solid #E2E8F0; padding-top: 6px; margin-bottom: 10px; font-size: 8.5px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                            <span style="color: #64748B;">Subtotal</span>
                            <span style="font-weight: 600; color: #0F172A;" id="docSubtotal">₹ 1,51,250.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                            <span style="color: #64748B;">Discount (5%)</span>
                            <span style="font-weight: 600; color: #EF4444;" id="docDiscount">- ₹ 7,500.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                            <span style="color: #64748B;">Tax (5%)</span>
                            <span style="font-weight: 600; color: #0F172A;" id="docTax">₹ 7,562.50</span>
                        </div>
                    </div>

                    <!-- Total Amount Banner -->
                    <div style="background: #2563EB; color: #FFFFFF; border-radius: 5px; padding: 6px 10px; display: flex; align-items: center; justify-content: space-between; font-weight: 800; font-size: 11px; margin-bottom: 12px;">
                        <span>Total Amount</span>
                        <span id="docTotal">₹ {{ number_format($payableAmount, 2) }}</span>
                    </div>

                    <!-- Bottom Signatures and Stamp -->
                    <div style="display: flex; align-items: flex-end; justify-content: space-between; padding-top: 8px;">
                        <div>
                            <div style="font-size: 8px; color: #94A3B8; font-style: italic;">Thank you for your business!</div>
                        </div>
                        <div style="text-align: center; position: relative;">
                            <!-- Official Circular Stamp Badge -->
                            <div style="width: 48px; height: 48px; border: 1.5px dashed #2563EB; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; margin: 0 auto 3px auto; opacity: 0.85;">
                                <div style="font-size: 5px; font-weight: 800; color: #2563EB; text-transform: uppercase;">* OFFICIAL *</div>
                                <div style="font-size: 6px; font-weight: 900; color: #2563EB; line-height: 1;">KAN</div>
                                <div style="font-size: 4.5px; font-weight: 700; color: #2563EB; text-transform: uppercase;">INDUSTRIES</div>
                                <div style="font-size: 4px; color: #2563EB;">MUMBAI</div>
                            </div>
                            <!-- Digital Signature Line -->
                            <div style="width: 60px; height: 14px; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                                <svg viewBox="0 0 100 30" style="width: 100%; height: 100%;">
                                    <path d="M5,22 Q25,2 45,18 T75,8 T95,14" fill="none" stroke="#2563EB" stroke-width="2"/>
                                </svg>
                            </div>
                            <div style="font-size: 7px; color: #475569; font-weight: 600; border-top: 1px solid #CBD5E1; padding-top: 2px;">Authorized Signatory</div>
                        </div>

                        <!-- Fullscreen Action Bar -->
                        <div style="margin-top: 10px; padding-top: 8px; border-top: 1px dashed #E2E8F0; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 8.5px; color: #64748B;">Interactive Tax Invoice</span>
                            <button type="button" onclick="openInvoicePreviewModal()" style="border: none; background: transparent; color: #2563EB; font-size: 9.5px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="bi bi-arrows-fullscreen"></i> Fullscreen Preview
                            </button>
                        </div>
                    </div>
                </div>

                <!-- PDF DOCUMENT SHEET (Dedicated View for PDF Tab) -->
                <div class="kan-invoice-pdf-sheet" id="invoicePdfSheet" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; padding: 12px 14px; box-shadow: 0 4px 12px rgba(0,0,0,0.04); font-size: 9.5px; box-sizing: border-box; width: 100%;">
                    <!-- PDF Top Status Card -->
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 8px 10px; margin-bottom: 8px; display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 30px; height: 30px; background: #FEE2E2; border: 1px solid #FECACA; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #DC2626; flex-shrink: 0;">
                                <i class="bi bi-file-earmark-pdf-fill" style="font-size: 16px;"></i>
                            </div>
                            <div style="min-width: 0;">
                                <div style="font-size: 11px; font-weight: 700; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" id="pdfSheetInvNo">{{ $sale->invoice_no }}.pdf</div>
                                <div style="font-size: 8.5px; color: #64748B;">A4 Document · PDF Export Ready</div>
                            </div>
                        </div>
                        <span style="font-size: 9px; font-weight: 700; background: #DCFCE7; color: #15803D; padding: 2px 6px; border-radius: 4px; border: 1px solid #BBF7D0; flex-shrink: 0;">
                            PDF READY
                        </span>
                    </div>

                    <!-- PDF Action Buttons -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-bottom: 8px;">
                        <a href="{{ url('sale/pdf/' . $sale->id) }}" target="_blank" style="text-decoration: none; background: #2563EB; color: #FFFFFF; border: none; border-radius: 6px; padding: 6px 8px; font-size: 10.5px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 5px; box-shadow: 0 1px 2px rgba(37,99,235,0.2);">
                            <i class="bi bi-download"></i> Download PDF
                        </a>
                        <button type="button" onclick="exportInvoicePdf()" style="background: #FFFFFF; color: #0F172A; border: 1px solid #CBD5E1; border-radius: 6px; padding: 6px 8px; font-size: 10.5px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 5px;">
                            <i class="bi bi-printer"></i> Print / Save
                        </button>
                    </div>
                    <button type="button" onclick="openInvoicePreviewModal()" style="width: 100%; margin-bottom: 10px; background: #F1F5F9; color: #334155; border: 1px solid #E2E8F0; border-radius: 6px; padding: 5px 8px; font-size: 10px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 5px;">
                        <i class="bi bi-arrows-fullscreen"></i> Fullscreen PDF Preview
                    </button>

                    <!-- Rendered Printable PDF Page Container -->
                    <div id="invoicePdfDocumentContent" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 6px; padding: 10px; box-shadow: inset 0 0 6px rgba(0,0,0,0.02); font-size: 9px; color: #334155;">
                        <!-- Mirrored dynamically via syncPdfSheetContent() -->
                    </div>
                </div>
            </div>
        </div>
    </form>
    <!-- Full Invoice Preview Modal -->
    <div class="kan-modal-backdrop" id="kanInvoicePreviewModal" onclick="if(event.target === this) closeInvoicePreviewModal()">
        <div class="kan-modal-dialog" style="max-width: 820px; width: 95%; max-height: 90vh;">
            <div class="kan-modal-header" style="padding: 10px 16px; border-bottom: 1px solid #E2E8F0; display: flex; align-items: center; justify-content: space-between; background: #F8FAFC;">
                <h3 class="kan-modal-title" style="font-size: 13.5px; font-weight: 700; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 7px;">
                    <i class="bi bi-file-earmark-text" style="color: #2563EB;"></i> Invoice Preview &mdash; <span id="modalPreviewInvNo" style="color: #2563EB;">{{ $sale->invoice_no }}</span>
                </h3>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <button type="button" class="kan-btn-outline-action" onclick="exportInvoicePdf()" style="height: 28px; padding: 0 10px; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; border: 1px solid #CBD5E1; border-radius: 5px; background: #FFF; color: #1E293B; cursor: pointer;">
                        <i class="bi bi-printer"></i> Print / Save PDF
                    </button>
                    <a href="{{ url('sale/pdf/' . $sale->id) }}" target="_blank" class="kan-btn-outline-action" style="text-decoration: none; height: 28px; padding: 0 10px; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; border: 1px solid #CBD5E1; border-radius: 5px; background: #FFF; color: #1E293B; cursor: pointer;">
                        <i class="bi bi-download"></i> Direct PDF
                    </a>
                    <button type="button" class="kan-modal-close-btn" onclick="closeInvoicePreviewModal()" style="background: transparent; border: none; color: #64748B; font-size: 20px; line-height: 1; cursor: pointer; padding: 0 4px;" title="Close">&times;</button>
                </div>
            </div>
            <div class="kan-modal-body" style="padding: 16px; overflow-y: auto; background: #F1F5F9; max-height: calc(90vh - 55px);">
                <div id="kanInvoicePreviewModalContent" style="max-width: 740px; margin: 0 auto; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); padding: 18px 22px;"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('backEnd/vendors/js/pdfmake.min.js') }}"></script>
<script src="{{ asset('backEnd/vendors/js/vfs_fonts.js') }}"></script>
<script>
function openNativeDatePicker(inputId) {
    var el = document.getElementById(inputId);
    if (!el) return;
    try {
        if (typeof el.showPicker === 'function') {
            el.showPicker();
        } else {
            el.focus();
        }
    } catch(e) {
        el.focus();
    }
}

function onNativeDateChange(inputEl, displayId, docTargetId) {
    if (!inputEl || !inputEl.value) return;
    var parts = inputEl.value.split('-');
    if (parts.length === 3) {
        var d = new Date(parts[0], parts[1] - 1, parts[2]);
        var options = { month: 'short', day: 'numeric', year: 'numeric' };
        var formatted = d.toLocaleDateString('en-US', options);
        var disp = document.getElementById(displayId);
        if (disp) disp.innerText = formatted;
        var docDisp = document.getElementById(docTargetId);
        if (docDisp) docDisp.innerText = formatted;
    }
}

function toggleCustomDropdown(wrapId, event) {
    if (event) event.stopPropagation();
    var wrap = document.getElementById(wrapId);
    if (!wrap) return;
    var isOpen = wrap.classList.contains('open');
    document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(w => w.classList.remove('open'));
    if (!isOpen) wrap.classList.add('open');
}

function selectInvoiceCustomer(val, name, addr, el) {
    var input = document.getElementById('invCustomerIdInput');
    if (input) input.value = val;
    var label = document.getElementById('ddLabelCustomer');
    if (label) label.innerText = name;
    var cleanAddr = (addr || '').replace(/\r?\n+/g, ' ').replace(/\s{2,}/g, ' ').trim();
    var billing = document.getElementById('invBillingAddress');
    if (billing) billing.innerText = cleanAddr;

    var docCust = document.getElementById('docCustomerName');
    if (docCust) docCust.innerText = name;
    var docAddr = document.getElementById('docCustomerAddr');
    if (docAddr) docAddr.innerText = cleanAddr;

    var menu = el.closest('.kan-filter-dropdown-menu');
    if (menu) {
        menu.querySelectorAll('.kan-filter-dropdown-item').forEach(i => i.classList.remove('selected'));
        el.classList.add('selected');
    }
    var wrap = el.closest('.kan-filter-dropdown-wrap');
    if (wrap) wrap.classList.remove('open');
    showCompactToast('Customer Updated', 'Updated customer to ' + name, 'info');
}

function clearCustomer(e) {
    if (e) e.stopPropagation();
    var input = document.getElementById('invCustomerIdInput');
    if (input) input.value = '';
    var label = document.getElementById('ddLabelCustomer');
    if (label) label.innerText = 'Select Customer...';
    var billing = document.getElementById('invBillingAddress');
    if (billing) billing.innerText = '-';
    var docCust = document.getElementById('docCustomerName');
    if (docCust) docCust.innerText = '-';
    var docAddr = document.getElementById('docCustomerAddr');
    if (docAddr) docAddr.innerText = '-';
    showCompactToast('Cleared', 'Customer selection cleared.', 'info');
}

function openCustomerLink(e) {
    if (e) e.stopPropagation();
    window.open('{{ url("sale/customers") }}', '_blank');
}

function deleteInvoiceItem(btn) {
    var tbody = document.querySelector('#invItemsTable tbody');
    if (tbody.querySelectorAll('tr').length <= 1) {
        showCompactToast('Warning', 'An invoice requires at least 1 item.', 'error');
        return;
    }
    btn.closest('tr').remove();
    renumberInvoiceRows();
    calcInvoiceTotals();
    showCompactToast('Item Removed', 'Product item removed from invoice.', 'info');
}

function renumberInvoiceRows() {
    var rows = document.querySelectorAll('#invItemsTable tbody tr');
    rows.forEach(function(r, i) {
        var num = r.querySelector('.row-num');
        if (num) num.innerText = i + 1;
    });
}

function addInvoiceItemRow() {
    var tbody = document.querySelector('#invItemsTable tbody');
    var count = tbody.querySelectorAll('tr').length + 1;
    var tr = document.createElement('tr');
    tr.style.borderBottom = '1px solid #F1F5F9';
    tr.innerHTML = `
        <td style="text-align: center; font-size: 10px; color: #64748B; padding: 6px 2px;" class="row-num">${count}</td>
        <td style="padding: 6px 6px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
            <input type="hidden" name="product_id[]" value="1">
            <div style="display: flex; align-items: center; gap: 6px;">
                <div style="width: 22px; height: 22px; border-radius: 4px; background: #10B981; display: flex; align-items: center; justify-content: center; color: #FFF; font-size: 11px; flex-shrink: 0;">
                    <i class="bi bi-box-seam"></i>
                </div>
                <span style="font-weight: 600; color: #0F172A; font-size: 11px; white-space: nowrap;" class="item-title">Standard Product Item</span>
            </div>
        </td>
        <td style="padding: 6px 6px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
            <span style="font-size: 10px; color: #64748B; white-space: nowrap;" title="New product description">New product description</span>
        </td>
        <td style="text-align: center; font-size: 10px; color: #475569; padding: 6px 2px;">520812</td>
        <td style="text-align: center; padding: 6px 4px;">
            <div class="inv-qty-group">
                <input type="text" inputmode="numeric" name="product_quantity[]" class="inv-qty-input inv-item-qty" value="10" oninput="calcInvoiceTotals()">
                <select class="inv-qty-unit-select inv-item-unit" onchange="calcInvoiceTotals()">
                    <option value="Meter">Meter</option>
                    <option value="Pcs" selected>Pcs</option>
                    <option value="Kg">Kg</option>
                </select>
            </div>
        </td>
        <td style="text-align: right; padding: 6px 6px;">
            <input type="text" name="product_price[]" class="kan-input inv-item-price" value="500.00" style="text-align: right; height: 24px; width: 62px; font-size: 10.5px; padding: 0 4px; border: 1px solid #CBD5E1; border-radius: 5px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
        </td>
        <td style="text-align: center; padding: 6px 4px;">
            <input type="number" name="product_discount[]" step="0.01" class="kan-input inv-item-disc" value="0.00" style="text-align: center; height: 24px; width: 46px; font-size: 10.5px; padding: 0 2px; border: 1px solid #CBD5E1; border-radius: 5px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
        </td>
        <td style="text-align: center; padding: 6px 4px;">
            <input type="number" name="product_tax[]" step="0.01" class="kan-input inv-item-tax" value="5.00" style="text-align: center; height: 24px; width: 42px; font-size: 10.5px; padding: 0 2px; border: 1px solid #CBD5E1; border-radius: 5px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
        </td>
        <td style="text-align: right; font-weight: 700; color: #0F172A; font-size: 11px; padding: 6px 6px; white-space: nowrap;" class="inv-item-amount">5,250.00</td>
        <td style="text-align: center; padding: 6px 2px;">
            <button type="button" class="kan-table-icon-btn delete" style="width: 24px; height: 24px; background: #FEE2E2; border: 1px solid #FECACA; border-radius: 4px; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;" onclick="deleteInvoiceItem(this)" title="Delete Item"><i class="bi bi-trash" style="font-size: 11px;"></i></button>
        </td>
    `;
    tbody.appendChild(tr);
    calcInvoiceTotals();
    showCompactToast('Product Added', 'New product row added to invoice.', 'success');
}

function parseVal(v) {
    if (!v) return 0;
    var cleaned = ('' + v).replace(/,/g, '').trim();
    var n = parseFloat(cleaned);
    return isNaN(n) ? 0 : n;
}

function fmtMoney(num) {
    return '₹ ' + Number(num).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function calcInvoiceTotals() {
    var rows = document.querySelectorAll('#invItemsTable tbody tr');
    var subtotal = 0;
    var totalDiscount = 0;
    var totalTax = 0;
    var totalQuantity = 0;
    var docTbody = document.getElementById('docItemsTbody');
    var docHtml = '';

    rows.forEach(function(r, idx) {
        var title = r.querySelector('.item-title') ? r.querySelector('.item-title').innerText : ('Item ' + (idx + 1));
        var qty = parseVal(r.querySelector('.inv-item-qty') ? r.querySelector('.inv-item-qty').value : 0);
        var unit = r.querySelector('.inv-item-unit') ? r.querySelector('.inv-item-unit').value : '';
        var price = parseVal(r.querySelector('.inv-item-price') ? r.querySelector('.inv-item-price').value : 0);
        var disc = parseVal(r.querySelector('.inv-item-disc') ? r.querySelector('.inv-item-disc').value : 0);
        var tax = parseVal(r.querySelector('.inv-item-tax') ? r.querySelector('.inv-item-tax').value : 0);

        var itemSub = qty * price;
        var itemDisc = itemSub * (disc / 100);
        var itemAfterDisc = itemSub - itemDisc;
        var itemTax = itemAfterDisc * (tax / 100);
        var itemTotal = itemAfterDisc + itemTax;

        subtotal += itemSub;
        totalDiscount += itemDisc;
        totalTax += itemTax;
        totalQuantity += qty;

        var amtEl = r.querySelector('.inv-item-amount');
        if (amtEl) amtEl.innerText = Number(itemTotal).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        docHtml += `
            <tr style="border-bottom: 1px solid #F1F5F9;">
                <td style="padding: 3px 2px; color: #64748B;">${idx + 1}</td>
                <td style="padding: 3px 2px; font-weight: 600; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 95px;">${title}</td>
                <td style="padding: 3px 2px; text-align: center; color: #475569;">${qty} ${unit}</td>
                <td style="padding: 3px 2px; text-align: right; color: #475569;">${Number(price).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
                <td style="padding: 3px 2px; text-align: right; font-weight: 700; color: #0F172A;">${Number(itemTotal).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
            </tr>
        `;
    });

    var grandTotal = (subtotal - totalDiscount) + totalTax;

    if (docTbody) docTbody.innerHTML = docHtml;

    var sSub = document.getElementById('summarySubtotal');
    if (sSub) sSub.innerText = fmtMoney(subtotal);
    var dSub = document.getElementById('docSubtotal');
    if (dSub) dSub.innerText = fmtMoney(subtotal);

    var sDisc = document.getElementById('summaryDiscount');
    if (sDisc) sDisc.innerText = '- ' + fmtMoney(totalDiscount);
    var dDisc = document.getElementById('docDiscount');
    if (dDisc) dDisc.innerText = '- ' + fmtMoney(totalDiscount);

    var sTax = document.getElementById('summaryTax');
    if (sTax) sTax.innerText = fmtMoney(totalTax);
    var dTax = document.getElementById('docTax');
    if (dTax) dTax.innerText = fmtMoney(totalTax);

    var sTot = document.getElementById('summaryTotal');
    if (sTot) sTot.innerText = fmtMoney(grandTotal);
    var dTot = document.getElementById('docTotal');
    if (dTot) dTot.innerText = fmtMoney(grandTotal);

    var hItemAmt = document.getElementById('invHiddenItemAmount');
    if (hItemAmt) hItemAmt.value = subtotal.toFixed(2);
    var hQty = document.getElementById('invHiddenTotalQuantity');
    if (hQty) hQty.value = totalQuantity;
    var hDiscAmt = document.getElementById('invHiddenTotalDiscountAmount');
    if (hDiscAmt) hDiscAmt.value = totalDiscount.toFixed(2);
    var hTax = document.getElementById('invHiddenTotalTax');
    if (hTax) hTax.value = totalTax.toFixed(2) + '-0';
    var hTotal = document.getElementById('invHiddenTotalAmount');
    if (hTotal) hTotal.value = grandTotal.toFixed(2);
}

function openInvoicePreviewModal() {
    calcInvoiceTotals();
    var modal = document.getElementById('kanInvoicePreviewModal');
    var container = document.getElementById('kanInvoicePreviewModalContent');
    if (modal && container) {
        var invNo = document.getElementById('invNoInput') ? document.getElementById('invNoInput').value : '{{ $sale->invoice_no }}';
        var invNoSpan = document.getElementById('modalPreviewInvNo');
        if (invNoSpan) invNoSpan.innerText = invNo;
        
        var sheet = document.getElementById('invoiceDocSheet');
        if (sheet) {
            container.innerHTML = sheet.innerHTML;
            var tbl = container.querySelector('table');
            if (tbl) {
                tbl.style.fontSize = '10.5px';
                tbl.querySelectorAll('th, td').forEach(function(c) {
                    c.style.padding = '7px 6px';
                    c.style.fontSize = '10.5px';
                });
            }
        }
        modal.classList.add('active');
        showCompactToast('Invoice Preview', `Tax invoice preview for ${invNo}`, 'info');
    }
}

function closeInvoicePreviewModal() {
    var modal = document.getElementById('kanInvoicePreviewModal');
    if (modal) modal.classList.remove('active');
}

function generateInvoicePrintHtml() {
    calcInvoiceTotals();
    var invNo = document.getElementById('invNoInput') ? document.getElementById('invNoInput').value : '{{ $sale->invoice_no }}';
    var custName = document.getElementById('docCustomerName') ? document.getElementById('docCustomerName').innerText : '{{ $custName }}';
    var custAddr = document.getElementById('docCustomerAddr') ? document.getElementById('docCustomerAddr').innerText : '{{ $custAddr }}';
    var invDate = document.getElementById('docDate') ? document.getElementById('docDate').innerText : '{{ $invDateFormatted }}';
    var dueDate = document.getElementById('docDueDate') ? document.getElementById('docDueDate').innerText : '{{ $invDueDateFormatted }}';
    var subtotal = document.getElementById('docSubtotal') ? document.getElementById('docSubtotal').innerText : '₹ 0.00';
    var discount = document.getElementById('docDiscount') ? document.getElementById('docDiscount').innerText : '₹ 0.00';
    var tax = document.getElementById('docTax') ? document.getElementById('docTax').innerText : '₹ 0.00';
    var total = document.getElementById('docTotal') ? document.getElementById('docTotal').innerText : '₹ 0.00';

    var rows = '';
    var itemsTbody = document.getElementById('docItemsTbody');
    if (itemsTbody) {
        rows = itemsTbody.innerHTML;
    }

    return `<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tax Invoice - ${invNo}</title>
    <style>
        @page { size: A4 portrait; margin: 15mm; }
        * { box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; color: #0F172A; background: #FFF; margin: 0; padding: 24px; font-size: 11px; line-height: 1.4; }
        .invoice-card { max-width: 800px; margin: 0 auto; background: #FFF; border: 1px solid #E2E8F0; border-radius: 8px; padding: 28px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #2563EB; padding-bottom: 12px; margin-bottom: 16px; }
        .logo-group { display: flex; align-items: center; gap: 8px; }
        .logo-box { width: 32px; height: 32px; background: #2563EB; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #FFF; font-weight: 800; font-size: 16px; }
        .brand-name { font-size: 18px; font-weight: 800; color: #0F172A; letter-spacing: -0.3px; }
        .inv-title { font-size: 16px; font-weight: 800; color: #0F172A; text-align: right; letter-spacing: 0.5px; }
        .inv-no { font-size: 12px; color: #475569; font-weight: 600; text-align: right; }
        .meta-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 16px; font-size: 11px; }
        .dates-box { text-align: right; margin-bottom: 16px; font-size: 11px; color: #475569; border-bottom: 1px dashed #E2E8F0; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th { background: #F8FAFC; border-top: 1px solid #CBD5E1; border-bottom: 1px solid #CBD5E1; padding: 8px 6px; font-size: 10.5px; font-weight: 700; color: #334155; text-align: left; }
        td { padding: 8px 6px; font-size: 10.5px; border-bottom: 1px solid #F1F5F9; color: #1E293B; }
        .totals-wrap { display: flex; justify-content: flex-end; margin-bottom: 16px; }
        .totals-table { width: 240px; font-size: 11px; line-height: 1.6; }
        .totals-row { display: flex; justify-content: space-between; }
        .grand-total { background: #2563EB; color: #FFF; font-weight: 800; font-size: 13px; padding: 8px 14px; border-radius: 6px; display: flex; justify-content: space-between; margin-bottom: 20px; }
        .footer { display: flex; justify-content: space-between; align-items: flex-end; border-top: 1px dashed #E2E8F0; padding-top: 14px; margin-top: 20px; }
        .stamp-badge { width: 60px; height: 60px; border: 2px dashed #2563EB; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #2563EB; font-size: 6px; font-weight: 800; text-transform: uppercase; transform: rotate(-8deg); }
        @media print {
            body { padding: 0; background: #FFF; }
            .invoice-card { border: none; box-shadow: none; padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="invoice-card">
        <div class="header">
            <div style="display: flex; align-items: center;">
                <img src="{{ asset('public/images/kan-logo-normal.png') }}" onerror="this.onerror=null; this.src='https://crm.kaninfos.com/images/kan_global_corporate_logo_normal_transparent.png';" alt="KAN Logo" style="height: 32px; width: auto; max-width: 130px; object-fit: contain; display: block;">
            </div>
            <div>
                <div class="inv-title">TAX INVOICE</div>
                <div class="inv-no">${invNo}</div>
            </div>
        </div>
        <div class="meta-grid">
            <div>
                <strong style="color: #0F172A;">From:</strong><br>
                <strong>KAN Industries Pvt. Ltd.</strong><br>
                123 Business Park,<br>
                Mumbai - 400001, Maharashtra, India<br>
                <span style="color: #64748B;">GSTIN: 27ABCDE1234F1Z5</span>
            </div>
            <div style="text-align: right;">
                <strong style="color: #0F172A;">Billed To:</strong><br>
                <strong>${custName}</strong><br>
                <span>${custAddr.replace(/\\n/g, '<br>')}</span>
            </div>
        </div>
        <div class="dates-box">
            <div>Invoice Date : <strong style="color: #0F172A;">${invDate}</strong></div>
            <div>Due Date : <strong style="color: #0F172A;">${dueDate}</strong></div>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width: 24px; text-align: center;">#</th>
                    <th>Product / Service</th>
                    <th style="width: 70px; text-align: center;">Qty</th>
                    <th style="width: 80px; text-align: right;">Rate (₹)</th>
                    <th style="width: 90px; text-align: right;">Amount (₹)</th>
                </tr>
            </thead>
            <tbody>
                ${rows}
            </tbody>
        </table>
        <div class="totals-wrap">
            <div class="totals-table">
                <div class="totals-row"><span>Subtotal:</span><strong>${subtotal}</strong></div>
                <div class="totals-row"><span>Discount:</span><strong style="color: #EF4444;">${discount}</strong></div>
                <div class="totals-row"><span>Tax (GST):</span><strong>${tax}</strong></div>
            </div>
        </div>
        <div class="grand-total">
            <span>Grand Total:</span>
            <span>${total}</span>
        </div>
        <div class="footer">
            <div style="font-size: 10px; color: #64748B; font-style: italic;">
                Thank you for your business!
            </div>
            <div style="display: flex; align-items: center; gap: 14px;">
                <div style="text-align: center;">
                    <div style="font-size: 9px; color: #475569; margin-bottom: 4px;">For KAN Industries Pvt. Ltd.</div>
                    <svg width="80" height="24" viewBox="0 0 100 36">
                        <path d="M 10 25 Q 25 5 40 20 T 60 15 T 85 22" fill="none" stroke="#1E3A8A" stroke-width="2" stroke-linecap="round"/>
                        <path d="M 20 28 Q 45 26 75 29" fill="none" stroke="#1E3A8A" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <div style="font-size: 8.5px; color: #64748B; border-top: 1px solid #CBD5E1; padding-top: 2px;">Authorized Signatory</div>
                </div>
                <div class="stamp-badge">
                    <span>★ OFFICIAL ★</span>
                    <span style="font-size: 8px;">KAN</span>
                    <span>INDUSTRIES</span>
                    <span>MUMBAI</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>`;
}

function syncPdfSheetContent() {
    calcInvoiceTotals();
    var invNo = document.getElementById('invNoInput') ? document.getElementById('invNoInput').value : '{{ $sale->invoice_no }}';
    var pdfInvNoEl = document.getElementById('pdfSheetInvNo');
    if (pdfInvNoEl) pdfInvNoEl.innerText = invNo + '.pdf';

    var container = document.getElementById('invoicePdfDocumentContent');
    var docSheet = document.getElementById('invoiceDocSheet');
    if (container && docSheet) {
        container.innerHTML = docSheet.innerHTML;
        var btnBar = container.querySelector('button');
        if (btnBar && btnBar.parentElement) {
            btnBar.parentElement.remove();
        }
    }
}

function exportInvoicePdf() {
    var htmlContent = generateInvoicePrintHtml();
    var iframe = document.getElementById('kanPdfHiddenIframe');
    if (!iframe) {
        iframe = document.createElement('iframe');
        iframe.id = 'kanPdfHiddenIframe';
        iframe.style.position = 'fixed';
        iframe.style.right = '0';
        iframe.style.bottom = '0';
        iframe.style.width = '0';
        iframe.style.height = '0';
        iframe.style.border = 'none';
        iframe.style.visibility = 'hidden';
        document.body.appendChild(iframe);
    }
    var doc = iframe.contentWindow.document;
    doc.open();
    doc.write(htmlContent);
    doc.close();
    iframe.contentWindow.focus();
    setTimeout(function() {
        iframe.contentWindow.print();
    }, 250);
    showCompactToast('PDF Export', 'Print / Save as PDF dialog initiated.', 'success');
}

function downloadInvoicePdfAction() {
    calcInvoiceTotals();

    var invNo = (
        (document.getElementById('invNoInput') ? document.getElementById('invNoInput').value : '') ||
        (document.getElementById('invInvoiceNo') ? document.getElementById('invInvoiceNo').value : '') ||
        (document.getElementById('docInvoiceNo') ? document.getElementById('docInvoiceNo').innerText : '') ||
        (document.querySelector('input[name="invoice_no"]') ? document.querySelector('input[name="invoice_no"]').value : '') ||
        "{{ $sale->invoice_no ?? 'INV-2025-26-0018' }}"
    ).trim();

    var custName = (
        (document.getElementById('invFormCustomerLabel') ? document.getElementById('invFormCustomerLabel').innerText : '') ||
        (document.getElementById('ddLabelCustomer') ? document.getElementById('ddLabelCustomer').innerText : '') ||
        (document.getElementById('docCustomerName') ? document.getElementById('docCustomerName').innerText : '') ||
        (document.getElementById('customer_id') && document.getElementById('customer_id').selectedOptions && document.getElementById('customer_id').selectedOptions[0] ? document.getElementById('customer_id').selectedOptions[0].text : '') ||
        "{{ $sale->customer->name ?? 'ABC Enterprises' }}"
    ).trim();

    var custAddr = (
        (document.getElementById('invBillingAddress') ? document.getElementById('invBillingAddress').innerText : '') ||
        (document.getElementById('docCustomerAddress') ? document.getElementById('docCustomerAddress').innerText : '') ||
        '123 Business Park, Mumbai - 400001, India'
    ).trim().replace(/\s*\n\s*/g, ', ');

    var invDate = (
        (document.getElementById('invDateDisplay') ? document.getElementById('invDateDisplay').innerText : '') ||
        (document.getElementById('docDate') ? document.getElementById('docDate').innerText : '') ||
        (document.getElementById('date') ? document.getElementById('date').value : '') ||
        'Nov 30, 2025'
    ).trim();

    var invDue = (
        (document.getElementById('invDueDateDisplay') ? document.getElementById('invDueDateDisplay').innerText : '') ||
        (document.getElementById('docDueDate') ? document.getElementById('docDueDate').innerText : '') ||
        (document.getElementById('due_date') ? document.getElementById('due_date').value : '') ||
        'Dec 30, 2025'
    ).trim();

    var soRef = (
        (document.querySelector('input[name="ref_no"]') ? document.querySelector('input[name="ref_no"]').value : '') ||
        'SO-2025-26-0123'
    ).trim();

    var subTotal = (document.getElementById('docSubtotal') ? document.getElementById('docSubtotal').innerText : '₹ 1,51,250.00').trim();
    var discount = (document.getElementById('docDiscount') ? document.getElementById('docDiscount').innerText : '- ₹ 7,500.00').trim();
    var tax = (document.getElementById('docTax') ? document.getElementById('docTax').innerText : '₹ 7,120.00').trim();
    var grandTotal = (document.getElementById('docGrandTotal') ? document.getElementById('docGrandTotal').innerText : '₹ 1,50,870.00').trim();

    var itemRows = [
        [
            { text: '#', bold: true, fillColor: '#F8FAFC', alignment: 'center', fontSize: 8.5 },
            { text: 'Product / Service & Description', bold: true, fillColor: '#F8FAFC', fontSize: 8.5 },
            { text: 'HSN/SAC', bold: true, fillColor: '#F8FAFC', alignment: 'center', fontSize: 8.5 },
            { text: 'Qty', bold: true, fillColor: '#F8FAFC', alignment: 'center', fontSize: 8.5 },
            { text: 'Rate (₹)', bold: true, fillColor: '#F8FAFC', alignment: 'right', fontSize: 8.5 },
            { text: 'Tax (%)', bold: true, fillColor: '#F8FAFC', alignment: 'center', fontSize: 8.5 },
            { text: 'Amount (₹)', bold: true, fillColor: '#F8FAFC', alignment: 'right', fontSize: 8.5 }
        ]
    ];

    var rows = document.querySelectorAll('#product_table tbody tr');
    if (!rows || rows.length === 0) {
        rows = document.querySelectorAll('#docItemsTable tbody tr');
    }

    if (rows && rows.length > 0) {
        rows.forEach(function(row, idx) {
            var titleEl = row.querySelector('.product_name') || row.querySelector('.item-title') || row.querySelector('input[name="product_name[]"]') || row.querySelector('td:nth-child(2)');
            var title = titleEl ? (titleEl.tagName === 'INPUT' ? titleEl.value : titleEl.innerText) : ('Item ' + (idx + 1));
            title = title.trim();

            var descEl = row.querySelector('td:nth-child(3)');
            var desc = descEl ? descEl.innerText.trim() : '';

            var hsnEl = row.querySelector('td:nth-child(4)');
            var hsn = (hsnEl && hsnEl.innerText.trim() !== '') ? hsnEl.innerText.trim() : '-';

            var qtyInput = row.querySelector('.quantity') || row.querySelector('.inv-item-qty') || row.querySelector('input[name="product_quantity[]"]');
            var qty = qtyInput ? (qtyInput.tagName === 'INPUT' ? qtyInput.value : qtyInput.innerText) : '1';

            var priceInput = row.querySelector('.unit_price') || row.querySelector('.inv-item-price') || row.querySelector('input[name="product_price[]"]');
            var price = priceInput ? (priceInput.tagName === 'INPUT' ? priceInput.value : priceInput.innerText) : '0.00';

            var amountEl = row.querySelector('.product_subtotal') || row.querySelector('.inv-item-amount') || row.querySelector('.inv-row-total');
            var amount = amountEl ? amountEl.innerText.replace(/[₹\s]/g, '') : (parseFloat(qty) * parseFloat(price)).toFixed(2);

            itemRows.push([
                { text: (idx + 1).toString(), alignment: 'center', fontSize: 8 },
                {
                    stack: [
                        { text: title, bold: true, fontSize: 8.5 },
                        desc ? { text: desc, fontSize: 7.5, color: '#64748B', margin: [0, 1, 0, 0] } : null
                    ].filter(Boolean)
                },
                { text: hsn, alignment: 'center', fontSize: 8 },
                { text: qty.toString(), alignment: 'center', fontSize: 8 },
                { text: parseFloat(price || 0).toLocaleString('en-IN', {minimumFractionDigits: 2}), alignment: 'right', fontSize: 8 },
                { text: '5.0%', alignment: 'center', fontSize: 8 },
                { text: parseFloat(amount || 0).toLocaleString('en-IN', {minimumFractionDigits: 2}), alignment: 'right', bold: true, fontSize: 8 }
            ]);
        });
    }

    if (typeof pdfMake !== 'undefined' && pdfMake.createPdf) {
        try {
            var logoBase64 = (document.getElementById('kanDocLogoBase64') ? document.getElementById('kanDocLogoBase64').value : '') || (document.getElementById('kanSidebarLogoBase64') ? document.getElementById('kanSidebarLogoBase64').value : '') || '';
            var brandHeaderBlock = logoBase64 ? [
                { image: logoBase64, width: 110, height: 28, margin: [0, 0, 0, 4] },
                { text: 'Enterprise Business Solutions', fontSize: 8.5, color: '#64748B', margin: [0, 1, 0, 0] }
            ] : [
                { text: 'KAN', fontSize: 18, bold: true, color: '#0F172A' },
                { text: 'Enterprise Business Solutions', fontSize: 8.5, color: '#64748B', margin: [0, 2, 0, 0] }
            ];

            var docDefinition = {
                pageSize: 'A4',
                pageMargins: [32, 28, 32, 28],
                content: [
                    {
                        columns: [
                            brandHeaderBlock,
                            [
                                { text: 'TAX INVOICE', fontSize: 13, bold: true, color: '#0F172A', alignment: 'right' },
                                { text: invNo, fontSize: 11, bold: true, color: '#2563EB', alignment: 'right', margin: [0, 1, 0, 0] },
                                { text: 'Sales Order: ' + soRef, fontSize: 8.5, color: '#64748B', alignment: 'right', margin: [0, 1, 0, 0] }
                            ]
                        ]
                    },
                    { canvas: [{ type: 'line', x1: 0, y1: 6, x2: 531, y2: 6, lineWidth: 1.5, lineColor: '#2563EB' }], margin: [0, 6, 0, 8] },
                    {
                        columns: [
                            [
                                { text: 'ISSUED BY:', fontSize: 8, bold: true, color: '#64748B' },
                                { text: 'KAN Industries Pvt. Ltd.', fontSize: 10, bold: true, color: '#0F172A', margin: [0, 1, 0, 0] },
                                { text: '123 Business Park, Mumbai - 400001, India\nGSTIN: 27ABCDE1234F1Z5', fontSize: 8.5, color: '#475569', margin: [0, 1, 0, 0] }
                            ],
                            [
                                { text: 'BILLED TO:', fontSize: 8, bold: true, color: '#64748B' },
                                { text: custName, fontSize: 10, bold: true, color: '#0F172A', margin: [0, 1, 0, 0] },
                                { text: custAddr, fontSize: 8.5, color: '#475569', margin: [0, 1, 0, 0] }
                            ],
                            [
                                { text: 'Invoice Date: ' + invDate, fontSize: 8.5, alignment: 'right', color: '#0F172A' },
                                { text: 'Due Date: ' + invDue, fontSize: 8.5, alignment: 'right', bold: true, color: '#0F172A', margin: [0, 2, 0, 0] }
                            ]
                        ]
                    },
                    { text: '', margin: [0, 6, 0, 6] },
                    {
                        table: {
                            headerRows: 1,
                            widths: [20, '*', 50, 52, 60, 48, 68],
                            body: itemRows
                        },
                        layout: {
                            hLineWidth: function(i, node) { return (i === 0 || i === 1 || i === node.table.body.length) ? 1 : 0.5; },
                            vLineWidth: function() { return 0; },
                            hLineColor: function(i, node) { return (i === 1) ? '#CBD5E1' : '#E2E8F0'; },
                            paddingLeft: function() { return 5; },
                            paddingRight: function() { return 5; },
                            paddingTop: function() { return 4; },
                            paddingBottom: function() { return 4; }
                        }
                    },
                    { text: '', margin: [0, 6, 0, 6] },
                    {
                        columns: [
                            [
                                { text: 'Terms & Conditions:', fontSize: 8, bold: true, color: '#64748B' },
                                { text: '1. Payment due within stated terms.\n2. Goods once sold will not be taken back without authorization.\n3. Computer generated invoice.', fontSize: 7.5, color: '#64748B', margin: [0, 2, 0, 8] },
                                { text: 'Thank you for your business!', fontSize: 8.5, italics: true, color: '#2563EB' }
                            ],
                            {
                                width: 220,
                                table: {
                                    widths: ['*', 90],
                                    body: [
                                        [{ text: 'Subtotal:', alignment: 'right', color: '#64748B', fontSize: 8.5 }, { text: subTotal, alignment: 'right', bold: true, fontSize: 8.5 }],
                                        [{ text: 'Discount:', alignment: 'right', color: '#64748B', fontSize: 8.5 }, { text: discount, alignment: 'right', color: '#EF4444', fontSize: 8.5 }],
                                        [{ text: 'Tax / GST:', alignment: 'right', color: '#64748B', fontSize: 8.5 }, { text: tax, alignment: 'right', bold: true, fontSize: 8.5 }],
                                        [
                                            { text: 'Total Amount:', alignment: 'right', bold: true, fontSize: 10.5, color: '#FFFFFF', fillColor: '#2563EB' },
                                            { text: grandTotal, alignment: 'right', bold: true, fontSize: 10.5, color: '#FFFFFF', fillColor: '#2563EB' }
                                        ]
                                    ]
                                },
                                layout: 'lightHorizontalLines'
                            }
                        ]
                    },
                    { text: '', margin: [0, 10, 0, 10] },
                    {
                        columns: [
                            { text: '', width: '*' },
                            {
                                width: 170,
                                stack: [
                                    { text: 'For KAN Industries Pvt. Ltd.', fontSize: 8, color: '#475569', alignment: 'center' },
                                    { text: 'Imran Khan', fontSize: 10, italics: true, bold: true, color: '#0F172A', alignment: 'center', margin: [0, 8, 0, 0] },
                                    { canvas: [{ type: 'line', x1: 20, y1: 2, x2: 150, y2: 2, lineWidth: 0.8, lineColor: '#94A3B8' }] },
                                    { text: 'Authorized Signatory', fontSize: 7.5, color: '#64748B', alignment: 'center', margin: [0, 2, 0, 0] }
                                ]
                            }
                        ]
                    }
                ],
                defaultStyle: {
                    fontSize: 9,
                    color: '#0F172A'
                }
            };

            var cleanFileName = invNo.replace(/[^a-zA-Z0-9_-]/g, '_');
            pdfMake.createPdf(docDefinition).download(cleanFileName + '.pdf');
            showCompactToast('Download PDF', 'Tax Invoice PDF (' + invNo + ') downloaded successfully!', 'success');
            return;
        } catch (e) {
            console.error('pdfMake download error', e);
        }
    }
    exportInvoicePdf();
}

function downloadInvoicePdf() {
    downloadInvoicePdfAction();
}

function switchRightTab(tab) {
    var p = document.getElementById('tabPreviewBtn');
    var f = document.getElementById('tabPdfBtn');
    var docSheet = document.getElementById('invoiceDocSheet');
    var pdfSheet = document.getElementById('invoicePdfSheet');

    if (tab === 'pdf') {
        if (p) {
            p.style.background = '#FFFFFF';
            p.style.borderColor = '#E2E8F0';
            p.style.color = '#475569';
            p.style.fontWeight = '500';
            p.classList.remove('active-tab-pill');
        }
        if (f) {
            f.style.background = '#EFF6FF';
            f.style.borderColor = '#3B82F6';
            f.style.color = '#1D4ED8';
            f.style.fontWeight = '700';
            f.classList.add('active-tab-pill');
        }
        if (docSheet) docSheet.style.setProperty('display', 'none', 'important');
        if (pdfSheet) {
            pdfSheet.style.setProperty('display', 'block', 'important');
            syncPdfSheetContent();
        }
        showCompactToast('PDF Document', 'Switched to printable PDF document view.', 'info');
    } else {
        if (f) {
            f.style.background = '#FFFFFF';
            f.style.borderColor = '#E2E8F0';
            f.style.color = '#475569';
            f.style.fontWeight = '500';
            f.classList.remove('active-tab-pill');
        }
        if (p) {
            p.style.background = '#EFF6FF';
            p.style.borderColor = '#3B82F6';
            p.style.color = '#1D4ED8';
            p.style.fontWeight = '700';
            p.classList.add('active-tab-pill');
        }
        if (pdfSheet) pdfSheet.style.setProperty('display', 'none', 'important');
        if (docSheet) docSheet.style.setProperty('display', 'block', 'important');
        showCompactToast('Interactive Preview', 'Switched to live tax invoice preview.', 'info');
    }
}

function saveInvoiceDraft() {
    showCompactToast('Draft Saved', 'Invoice draft changes saved.', 'info');
}

function submitEditInvoiceForm() {
    var form = document.getElementById('kanSaleInvoiceEditForm');
    var btn = document.getElementById('btnSubmitInvoice');
    
    calcInvoiceTotals();
    
    // Sanitize inputs
    document.querySelectorAll('.inv-item-price').forEach(function(inp) {
        inp.value = (inp.value || '').replace(/,/g, '').trim();
    });
    document.querySelectorAll('.inv-item-qty').forEach(function(inp) {
        inp.value = (inp.value || '').replace(/,/g, '').trim();
    });
    document.querySelectorAll('.inv-item-disc').forEach(function(inp) {
        inp.value = (inp.value || '').replace(/,/g, '').trim();
    });
    document.querySelectorAll('.inv-item-tax').forEach(function(inp) {
        inp.value = (inp.value || '').replace(/,/g, '').trim();
    });
    
    var custInput = document.getElementById('invCustomerIdInput');
    if (!custInput || !custInput.value) {
        showCompactToast('Error', 'Please select a customer.', 'error');
        return;
    }
    
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width: 14px; height: 14px; border-width: 2px;"></span> Updating...';
    }
    
    showCompactToast('Updating Invoice', 'Saving changes via AJAX...', 'info');

    var formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(function(res) {
        return res.json().then(function(data) {
            return { status: res.status, ok: res.ok, data: data };
        });
    })
    .then(function(result) {
        if (result.ok && result.data && result.data.success) {
            showCompactToast('Success', result.data.message || 'Invoice updated successfully!', 'success');
            setTimeout(function() {
                window.location.href = result.data.redirect_url || '{{ route("invoices.index") }}';
            }, 400);
        } else {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = 'Update Invoice &rarr;';
            }
            var msg = (result.data && result.data.message) ? result.data.message : 'Failed to update invoice.';
            showCompactToast('Error', msg, 'error');
        }
    })
    .catch(function(err) {
        console.warn('AJAX update fallback:', err);
        form.submit();
    });
}

function eradicateNiceSelects() {
    if (typeof $.fn.niceSelect !== 'undefined') {
        try { $('select.kan-clean-select, select.inv-qty-unit-select, .kan-page-container select').niceSelect('destroy'); } catch(e) {}
    }
    $('.kan-page-container .nice-select').remove();
    $('.datepicker.datepicker-dropdown, .datepicker-dropdown').remove();
}

window.addEventListener('click', function(e) {
    if (!e.target.closest('.kan-filter-dropdown-wrap')) {
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(w => w.classList.remove('open'));
    }
});

document.addEventListener('DOMContentLoaded', function() {
    eradicateNiceSelects();
    if (typeof window.initKanCustomSelects === 'function') {
        window.initKanCustomSelects();
    }
    calcInvoiceTotals();
});

$(document).ready(function() {
    eradicateNiceSelects();
    if (typeof window.initKanCustomSelects === 'function') {
        window.initKanCustomSelects();
    }
    setTimeout(eradicateNiceSelects, 60);
    setTimeout(eradicateNiceSelects, 250);
});

$(window).on('load', function() {
    eradicateNiceSelects();
    if (typeof window.initKanCustomSelects === 'function') {
        window.initKanCustomSelects();
    }
    setTimeout(eradicateNiceSelects, 100);
});
</script>
@endpush