@extends('backEnd.master')

@section('mainContent')
@php
    $autoInvoiceNo = $nextInvoiceNo ?? ((isset($invoice) ? $invoice->prefix : 'INV') . '-' . date('y') . date('m') . (Auth::id() ?? 1) . ((\Modules\Sale\Entities\Sale::max('id') ?? 0) + 1));
@endphp
<div class="kan-page-container kan-invoice-form-page" style="width: 100%; max-width: 100%; box-sizing: border-box; padding: 0 4px 6px 4px; margin-bottom: 0;">
    <style>
        /* Card overflow & compact spacing overrides for Create Invoice */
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

    <form id="kanSaleInvoiceForm" action="{{ route('sale.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <!-- Hidden inputs for backend SaleRequest and SaleRepository compatibility -->
        <input type="hidden" name="warehouse_id" value="{{ isset($warehouses) && count($warehouses) > 0 ? 'warehouse-' . $warehouses->first()->id : (isset($showrooms) && count($showrooms) > 0 ? 'showroom-' . $showrooms->first()->id : 'warehouse-1') }}">
        <input type="hidden" name="sale_type" value="1">
        <input type="hidden" name="payment_method[]" value="bank-00">
        <input type="hidden" name="amount[]" value="0">
        <input type="hidden" name="discount_type" value="%">
        <input type="hidden" name="shipping_charge" value="0">
        <input type="hidden" name="other_charge" value="0">
        <input type="hidden" id="invHiddenItemAmount" name="item_amount" value="151250.00">
        <input type="hidden" id="invHiddenTotalQuantity" name="total_quantity" value="180">
        <input type="hidden" id="invHiddenTotalDiscount" name="total_discount" value="5">
        <input type="hidden" id="invHiddenTotalDiscountAmount" name="total_discount_amount" value="7500.00">
        <input type="hidden" id="invHiddenTotalTax" name="total_tax" value="7120.00-0">
        <input type="hidden" id="invHiddenTotalAmount" name="total_amount" value="150870.00">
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
                        <span style="color: #0F172A; font-weight: 600;">Create Invoice</span>
                    </div>
                    <h1 class="kan-page-title" style="margin: 0; font-size: 20px; font-weight: 800; color: #0F172A; letter-spacing: -0.3px;">Create Invoice</h1>
                    <p class="kan-page-subtitle" style="margin: 2px 0 0 0; font-size: 11.5px; color: #64748B;">Generate invoice for your sales order</p>
                </div>
            </div>
            <div class="kan-page-header-actions" style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
                <button type="button" class="kan-btn-outline-action" onclick="saveInvoiceDraft()" style="height: 32px; padding: 0 14px; font-size: 11.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFFFFF; color: #334155; cursor: pointer;">
                    <i class="bi bi-file-earmark-check"></i> Save Draft
                </button>
                <button type="button" class="kan-btn-outline-action" onclick="openInvoicePreviewModal()" style="height: 32px; padding: 0 14px; font-size: 11.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFFFFF; color: #334155; cursor: pointer;" title="Preview full invoice">
                    <i class="bi bi-eye"></i> Preview
                </button>
                <button type="button" class="kan-btn-primary" id="btnSubmitInvoice" onclick="submitInvoiceForm()" style="background: #2563EB; color: #FFFFFF; border: none; border-radius: 6px; height: 32px; padding: 0 18px; font-weight: 600; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; box-shadow: 0 1px 3px rgba(37,99,235,0.25);">
                    Create Invoice &rarr;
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
                                <input type="hidden" name="customer_id" id="invCustomerIdInput" value="customer-12">
                                <div class="kan-filter-dropdown-btn" onclick="toggleCustomDropdown('ddWrapCustomer', event)" style="width: 100%; height: 28px; padding: 0 8px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFF; display: flex; align-items: center; justify-content: space-between; font-size: 10.5px; font-weight: 600; color: #0F172A; cursor: pointer; box-sizing: border-box;">
                                    <div style="display: flex; align-items: center; gap: 5px; min-width: 0; flex: 1;">
                                        <i class="bi bi-person-circle" style="color: #64748B; font-size: 11.5px; flex-shrink: 0;"></i>
                                        <span id="ddLabelCustomer" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 10.5px; font-weight: 600; color: #0F172A;">ABC Enterprises</span>
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0; margin-left: 4px;">
                                        <i class="bi bi-x" style="cursor: pointer; color: #94A3B8; font-size: 14px; font-weight: 700;" title="Clear" onclick="clearCustomer(event)"></i>
                                        <i class="bi bi-box-arrow-up-right" style="cursor: pointer; color: #2563EB; font-size: 10.5px;" title="Open Customer" onclick="openCustomerLink(event)"></i>
                                    </div>
                                </div>
                                <div class="kan-filter-dropdown-menu" style="width: 100%; min-width: 100%; max-height: 180px; overflow-y: auto; overflow-x: hidden !important; position: absolute !important; top: calc(100% + 4px) !important; left: 0 !important; z-index: 99999 !important; background: #FFFFFF !important; box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08) !important; border: 1px solid #CBD5E1 !important; border-radius: 6px !important; padding: 3px !important; box-sizing: border-box !important;">
                                    <div class="kan-filter-dropdown-item selected" data-value="customer-12" data-addr="123 Business Park, Mumbai - 400001, India" onclick="selectInvoiceCustomer('customer-12', 'ABC Enterprises', '123 Business Park, Mumbai - 400001, India', this)">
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
                                                <div class="kan-filter-dropdown-item" data-value="customer-{{ $c->id }}" data-addr="{{ $cCleanAddr }}" onclick="selectInvoiceCustomer('customer-{{ $c->id }}', '{{ addslashes($c->name) }}', '{{ addslashes($cCleanAddr) }}', this)">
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
                            <div style="font-size: 10px; color: #334155; line-height: 1.35; word-break: break-word;" id="invBillingAddress">
                                123 Business Park, Mumbai - 400001, India
                            </div>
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
                                <input type="text" class="kan-input" name="invoice_no" id="invNoInput" value="{{ $autoInvoiceNo }}" readonly required style="height: 28px; font-size: 10px; padding: 0 5px; font-weight: 600; width: 100%; box-sizing: border-box; border: 1px solid #CBD5E1; border-radius: 6px; color: #475569; background-color: #F8FAFC; cursor: not-allowed;" title="Auto-generated Invoice Number">
                            </div>
                            <div class="kan-form-group" style="margin: 0; min-width: 0;">
                                <label class="kan-label" style="font-size: 10.5px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block; white-space: nowrap;">Invoice Date <span class="required" style="color: #EF4444;">*</span></label>
                                <div class="kan-date-picker-wrap" style="position: relative; height: 28px; width: 100%; cursor: pointer;" onclick="openNativeDatePicker('invDateInput')">
                                    <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 5px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFF; pointer-events: none; gap: 4px; overflow: hidden; box-sizing: border-box;">
                                        <i class="bi bi-calendar3" style="font-size: 11px; color: #475569; flex-shrink: 0;"></i>
                                        <span id="invDateDisplay" style="font-size: 10px; font-weight: 500; color: #0F172A; white-space: nowrap;">Nov 30, 2025</span>
                                    </div>
                                    <input type="date" name="date" id="invDateInput" value="2025-11-30" style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="onNativeDateChange(this, 'invDateDisplay', 'docDate')" onclick="openNativeDatePicker('invDateInput')">
                                </div>
                            </div>
                            <div class="kan-form-group" style="margin: 0; min-width: 0;">
                                <label class="kan-label" style="font-size: 10.5px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block; white-space: nowrap;">Due Date <span class="required" style="color: #EF4444;">*</span></label>
                                <div class="kan-date-picker-wrap" style="position: relative; height: 28px; width: 100%; cursor: pointer;" onclick="openNativeDatePicker('invDueDateInput')">
                                    <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 5px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFF; pointer-events: none; gap: 4px; overflow: hidden; box-sizing: border-box;">
                                        <i class="bi bi-calendar3" style="font-size: 11px; color: #475569; flex-shrink: 0;"></i>
                                        <span id="invDueDateDisplay" style="font-size: 10px; font-weight: 500; color: #0F172A; white-space: nowrap;">Dec 30, 2025</span>
                                    </div>
                                    <input type="date" name="due_date" id="invDueDateInput" value="2025-12-30" style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="onNativeDateChange(this, 'invDueDateDisplay', 'docDueDate')" onclick="openNativeDatePicker('invDueDateInput')">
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
                            <input type="text" class="kan-input" name="ref_no" value="SO-2025-26-0123" style="height: 28px; font-size: 10px; padding: 0 6px; width: 100%; box-sizing: border-box; border: 1px solid #CBD5E1; border-radius: 6px; color: #0F172A;">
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

                <!-- Main Card: Invoice Items Table (Auto Layout, No Header Overlaps) -->
                <div class="kan-card kan-invoice-items-card" style="margin-bottom: 8px !important; padding: 8px 12px !important; box-sizing: border-box;">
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
                                <!-- Item 1 -->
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

                                <!-- Item 2 -->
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

                                <!-- Item 3 -->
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
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Bottom 3 Cards (Payment & Terms, Shipping, Invoice Summary) - Equal Heights & Clean Spacing -->
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; align-items: stretch; margin-bottom: 8px; position: relative; z-index: 50; overflow: visible !important;">
                    <!-- Card 1: Payment & Terms -->
                    <div class="kan-card" style="margin-bottom: 0; padding: 8px 12px; box-sizing: border-box; display: flex !important; flex-direction: column !important; justify-content: flex-start !important; gap: 6px; overflow: visible !important; position: relative !important; z-index: 55 !important;">
                        <div>
                            <div class="kan-card-header" style="margin-bottom: 4px;">
                                <h4 class="kan-card-title" style="font-size: 13px; font-weight: 700; color: #0F172A; margin: 0;">Payment &amp; Terms</h4>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 0;">
                                <div class="kan-form-group" style="margin: 0;">
                                    <label class="kan-label" style="font-size: 10.5px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block;">Payment Terms <span class="required" style="color: #EF4444;">*</span></label>
                                    <!-- Custom Dropdown with Tick -->
                                    <div class="kan-filter-dropdown-wrap" id="ddWrapPaymentTerms" style="width: 100%; position: relative;">
                                        <input type="hidden" name="payment_terms" id="invPaymentTermsInput" value="Net 30 Days">
                                        <button type="button" class="kan-filter-dropdown-btn" onclick="toggleCustomDropdown('ddWrapPaymentTerms', event)" style="width: 100%; height: 28px; padding: 0 8px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFF; display: flex; align-items: center; justify-content: space-between; font-size: 10.5px; font-weight: 500; color: #0F172A; cursor: pointer; box-sizing: border-box;">
                                            <span id="ddLabelPaymentTerms" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Net 30 Days</span>
                                            <i class="bi bi-chevron-down" style="font-size: 9px; color: #64748B; flex-shrink: 0;"></i>
                                        </button>
                                        <div class="kan-filter-dropdown-menu" style="width: 100%; min-width: 130px;">
                                            <div class="kan-filter-dropdown-item selected" onclick="selectCustomDropdown('PaymentTerms', 'Net 30 Days', 'Net 30 Days', this)">
                                                <span>Net 30 Days</span>
                                                <i class="bi bi-check2 kan-check-tick"></i>
                                            </div>
                                            <div class="kan-filter-dropdown-item" onclick="selectCustomDropdown('PaymentTerms', 'Net 15 Days', 'Net 15 Days', this)">
                                                <span>Net 15 Days</span>
                                                <i class="bi bi-check2 kan-check-tick"></i>
                                            </div>
                                            <div class="kan-filter-dropdown-item" onclick="selectCustomDropdown('PaymentTerms', 'Immediate', 'Due on Receipt', this)">
                                                <span>Due on Receipt</span>
                                                <i class="bi bi-check2 kan-check-tick"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="kan-form-group" style="margin: 0;">
                                    <label class="kan-label" style="font-size: 10.5px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block;">Payment Mode</label>
                                    <!-- Custom Dropdown with Tick -->
                                    <div class="kan-filter-dropdown-wrap" id="ddWrapPaymentMode" style="width: 100%; position: relative;">
                                        <input type="hidden" name="payment_mode" id="invPaymentModeInput" value="Bank Transfer">
                                        <button type="button" class="kan-filter-dropdown-btn" onclick="toggleCustomDropdown('ddWrapPaymentMode', event)" style="width: 100%; height: 28px; padding: 0 8px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFF; display: flex; align-items: center; justify-content: space-between; font-size: 10.5px; font-weight: 500; color: #0F172A; cursor: pointer; box-sizing: border-box;">
                                            <span id="ddLabelPaymentMode" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Bank Transfer</span>
                                            <i class="bi bi-chevron-down" style="font-size: 9px; color: #64748B; flex-shrink: 0;"></i>
                                        </button>
                                        <div class="kan-filter-dropdown-menu" style="width: 100%; min-width: 130px;">
                                            <div class="kan-filter-dropdown-item selected" onclick="selectCustomDropdown('PaymentMode', 'Bank Transfer', 'Bank Transfer', this)">
                                                <span>Bank Transfer</span>
                                                <i class="bi bi-check2 kan-check-tick"></i>
                                            </div>
                                            <div class="kan-filter-dropdown-item" onclick="selectCustomDropdown('PaymentMode', 'UPI', 'UPI', this)">
                                                <span>UPI</span>
                                                <i class="bi bi-check2 kan-check-tick"></i>
                                            </div>
                                            <div class="kan-filter-dropdown-item" onclick="selectCustomDropdown('PaymentMode', 'Cheque', 'Cheque', this)">
                                                <span>Cheque</span>
                                                <i class="bi bi-check2 kan-check-tick"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="kan-form-group" style="margin: 0;">
                            <label class="kan-label" style="font-size: 10.5px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block;">Remarks</label>
                            <textarea class="kan-textarea" name="notes" rows="2" style="height: 38px; min-height: 38px; font-size: 10px; padding: 4px 8px; width: 100%; box-sizing: border-box; border: 1px solid #CBD5E1; border-radius: 6px; resize: none;" id="invRemarksInput" oninput="syncDocRemarks(this.value)">Thank you for your business!</textarea>
                        </div>
                    </div>

                    <!-- Card 2: Shipping Details -->
                    <div class="kan-card" style="margin-bottom: 0; padding: 8px 12px; box-sizing: border-box; display: flex !important; flex-direction: column !important; justify-content: flex-start !important; gap: 6px; overflow: visible !important; position: relative !important; z-index: 54 !important;">
                        <div>
                            <div class="kan-card-header" style="margin-bottom: 4px;">
                                <h4 class="kan-card-title" style="font-size: 13px; font-weight: 700; color: #0F172A; margin: 0;">Shipping Details</h4>
                            </div>
                            <div class="kan-form-group" style="margin-bottom: 0;">
                                <label class="kan-label" style="font-size: 10.5px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block;">Shipping Method</label>
                                <!-- Custom Dropdown with Tick -->
                                <div class="kan-filter-dropdown-wrap" id="ddWrapShippingMethod" style="width: 100%; position: relative;">
                                    <input type="hidden" name="shipping_name" id="invShippingMethodInput" value="Courier">
                                    <button type="button" class="kan-filter-dropdown-btn" onclick="toggleCustomDropdown('ddWrapShippingMethod', event)" style="width: 100%; height: 28px; padding: 0 8px; border: 1px solid #CBD5E1; border-radius: 6px; background: #FFF; display: flex; align-items: center; justify-content: space-between; font-size: 10.5px; font-weight: 500; color: #0F172A; cursor: pointer; box-sizing: border-box;">
                                        <span id="ddLabelShippingMethod" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Courier</span>
                                        <i class="bi bi-chevron-down" style="font-size: 9px; color: #64748B; flex-shrink: 0;"></i>
                                    </button>
                                    <div class="kan-filter-dropdown-menu" style="width: 100%; min-width: 130px;">
                                        <div class="kan-filter-dropdown-item selected" onclick="selectCustomDropdown('ShippingMethod', 'Courier', 'Courier', this)">
                                            <span>Courier</span>
                                            <i class="bi bi-check2 kan-check-tick"></i>
                                        </div>
                                        <div class="kan-filter-dropdown-item" onclick="selectCustomDropdown('ShippingMethod', 'Self Pickup', 'Self Pickup', this)">
                                            <span>Self Pickup</span>
                                            <i class="bi bi-check2 kan-check-tick"></i>
                                        </div>
                                        <div class="kan-filter-dropdown-item" onclick="selectCustomDropdown('ShippingMethod', 'Express', 'Express', this)">
                                            <span>Express</span>
                                            <i class="bi bi-check2 kan-check-tick"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="kan-form-group" style="margin: 0;">
                            <label class="kan-label" style="font-size: 10.5px; font-weight: 600; color: #334155; margin-bottom: 3px; display: block;">Shipping Address</label>
                            <textarea class="kan-textarea" name="shipping_address" rows="2" style="height: 38px; min-height: 38px; font-size: 10px; padding: 4px 8px; width: 100%; box-sizing: border-box; border: 1px solid #CBD5E1; border-radius: 6px; resize: none;">Same as billing address</textarea>
                        </div>
                    </div>

                    <!-- Card 3: Invoice Summary -->
                    <div class="kan-card" style="margin-bottom: 0; padding: 8px 12px; box-sizing: border-box; display: flex !important; flex-direction: column !important; justify-content: flex-start !important; gap: 6px;">
                        <div>
                            <div class="kan-card-header" style="margin-bottom: 4px;">
                                <h4 class="kan-card-title" style="font-size: 13px; font-weight: 700; color: #0F172A; margin: 0;">Invoice Summary</h4>
                            </div>
                            <div class="kan-totals-table" style="font-size: 11px; margin-bottom: 4px;">
                                <div class="kan-totals-row" style="display: flex; justify-content: space-between; margin-bottom: 3px;">
                                    <span class="label" style="color: #64748B;">Subtotal</span>
                                    <span class="value" id="summarySubtotal" style="font-weight: 600; color: #0F172A;">₹ 1,51,250.00</span>
                                </div>
                                <div class="kan-totals-row" style="display: flex; justify-content: space-between; margin-bottom: 3px;">
                                    <span class="label" style="color: #64748B;">Discount</span>
                                    <span class="value" id="summaryDiscount" style="color: #0F172A; font-weight: 600;">₹ 7,500.00</span>
                                </div>
                                <div class="kan-totals-row" style="display: flex; justify-content: space-between; margin-bottom: 3px;">
                                    <span class="label" style="color: #64748B;">Tax (5%)</span>
                                    <span class="value" id="summaryTax" style="font-weight: 600; color: #0F172A;">₹ 7,120.00</span>
                                </div>
                            </div>
                        </div>
                        <div class="kan-invoice-doc-total-box" style="margin-top: auto; padding: 6px 10px; font-size: 11.5px; font-weight: 700; background: #2563EB; color: #FFFFFF; border-radius: 6px; display: flex !important; justify-content: space-between !important; align-items: center !important; white-space: nowrap !important; box-sizing: border-box !important;">
                            <span style="white-space: nowrap;">Total Amount</span>
                            <span id="summaryTotal" style="white-space: nowrap;">₹ 1,50,870.00</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Interactive Live Tax Invoice Document Sheet (305px) -->
            <div style="width: 305px; min-width: 305px; max-width: 305px; flex-shrink: 0; box-sizing: border-box;">
                <!-- Top Tabs (Preview / PDF) -->
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 8px;">
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <button type="button" class="kan-btn-outline-action active-tab-pill" id="tabPreviewBtn" style="padding: 5px 14px; font-size: 11px; background: #EFF6FF; border: 1px solid #3B82F6; color: #1D4ED8; font-weight: 700; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;" onclick="switchRightTab('preview')" title="Preview full invoice">
                            <i class="bi bi-eye"></i> Preview
                        </button>
                        <button type="button" class="kan-btn-outline-action" id="tabPdfBtn" style="padding: 5px 14px; font-size: 11px; background: #FFFFFF; border: 1px solid #E2E8F0; color: #475569; font-weight: 500; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;" onclick="switchRightTab('pdf')" title="Export or print invoice as PDF">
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

                <!-- TAX INVOICE DOCUMENT SHEET -->
                <div class="kan-invoice-doc-sheet" id="invoiceDocSheet" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); font-size: 10px; box-sizing: border-box; width: 100%;">
                    <!-- Sheet Header -->
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                        <div style="display: flex; align-items: center;" id="docBrandLogo">
                            <img src="{{ asset('public/images/kan-logo-normal.png') }}" onerror="this.onerror=null; this.src='https://crm.kaninfos.com/images/kan_global_corporate_logo_normal_transparent.png';" alt="KAN Logo" style="height: 28px; width: auto; max-width: 120px; object-fit: contain; display: block;">
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 13px; font-weight: 800; color: #0F172A; letter-spacing: 0.5px;">TAX INVOICE</div>
                            <div style="font-size: 9.5px; color: #475569; font-weight: 600;" id="docInvoiceNo">{{ $autoInvoiceNo }}</div>
                        </div>
                    </div>

                    <div style="border-bottom: 1.5px solid #2563EB; margin-bottom: 8px;"></div>

                    <!-- From & To details -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 8px; font-size: 9px; color: #334155; line-height: 1.35;">
                        <div>
                            <div style="font-weight: 700; color: #0F172A; margin-bottom: 1px;">From:</div>
                            <div style="font-weight: 600; color: #0F172A;">KAN Industries Pvt. Ltd.</div>
                            <div>123 Business Park,</div>
                            <div>Mumbai - 400001, India</div>
                            <div style="color: #64748B; font-size: 8.5px;">GSTIN: 27ABCDE1234F1Z5</div>
                        </div>
                        <div>
                            <div style="font-weight: 700; color: #0F172A; margin-bottom: 1px;">To:</div>
                            <div style="font-weight: 600; color: #0F172A;" id="docCustomerName">ABC Enterprises</div>
                            <div id="docCustomerAddress">123 Business Park,<br>Mumbai - 400001, India</div>
                        </div>
                    </div>

                    <!-- Dates row (right-aligned in mockup) -->
                    <div style="text-align: right; margin-bottom: 8px; font-size: 8.5px; color: #475569; line-height: 1.4;">
                        <div>Invoice Date : <strong style="color: #0F172A;" id="docDate">Nov 30, 2025</strong></div>
                        <div>Due Date : <strong style="color: #0F172A;" id="docDueDate">Dec 30, 2025</strong></div>
                    </div>

                    <!-- Document Table -->
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 8px;" id="docItemsTable">
                        <thead>
                            <tr style="background: #F8FAFC; border-top: 1px solid #E2E8F0; border-bottom: 1px solid #E2E8F0;">
                                <th style="text-align: center; padding: 5px 2px; font-size: 8.5px; font-weight: 700; color: #475569; width: 16px;">#</th>
                                <th style="text-align: left; padding: 5px 4px; font-size: 8.5px; font-weight: 700; color: #475569;">Product / Service</th>
                                <th style="text-align: center; padding: 5px 2px; font-size: 8.5px; font-weight: 700; color: #475569; width: 44px;">Qty</th>
                                <th style="text-align: right; padding: 5px 2px; font-size: 8.5px; font-weight: 700; color: #475569; width: 48px; white-space: nowrap;">Rate (₹)</th>
                                <th style="text-align: right; padding: 5px 2px; font-size: 8.5px; font-weight: 700; color: #475569; width: 54px; white-space: nowrap;">Amount (₹)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom: 1px solid #F1F5F9;">
                                <td style="text-align: center; padding: 5px 2px; font-size: 9px;">1</td>
                                <td style="padding: 5px 4px; font-size: 9px; font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Premium Cotton Fabric</td>
                                <td style="text-align: center; white-space: nowrap; padding: 5px 2px; font-size: 9px;">100 Meter</td>
                                <td style="text-align: right; padding: 5px 2px; font-size: 9px;">250.00</td>
                                <td style="text-align: right; font-weight: 600; padding: 5px 2px; font-size: 9px;">23,750.00</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #F1F5F9;">
                                <td style="text-align: center; padding: 5px 2px; font-size: 9px;">2</td>
                                <td style="padding: 5px 4px; font-size: 9px; font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Designer Saree</td>
                                <td style="text-align: center; white-space: nowrap; padding: 5px 2px; font-size: 9px;">50 Pcs</td>
                                <td style="text-align: right; padding: 5px 2px; font-size: 9px;">1,500.00</td>
                                <td style="text-align: right; font-weight: 600; padding: 5px 2px; font-size: 9px;">67,500.00</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #F1F5F9;">
                                <td style="text-align: center; padding: 5px 2px; font-size: 9px;">3</td>
                                <td style="padding: 5px 4px; font-size: 9px; font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Men's Ethnic Wear</td>
                                <td style="text-align: center; white-space: nowrap; padding: 5px 2px; font-size: 9px;">30 Pcs</td>
                                <td style="text-align: right; padding: 5px 2px; font-size: 9px;">2,000.00</td>
                                <td style="text-align: right; font-weight: 600; padding: 5px 2px; font-size: 9px;">60,000.00</td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Totals breakdown -->
                    <div style="display: flex; justify-content: flex-end; margin-bottom: 6px;">
                        <div style="width: 155px; font-size: 9.5px; color: #334155; line-height: 1.5;">
                            <div style="display: flex; justify-content: space-between;">
                                <span>Subtotal</span>
                                <span style="font-weight: 600; color: #0F172A;" id="docSubtotal">₹ 1,51,250.00</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span>Discount (5%)</span>
                                <span style="color: #EF4444; font-weight: 600;" id="docDiscount">- ₹ 7,500.00</span>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span>Tax (5%)</span>
                                <span style="font-weight: 600; color: #0F172A;" id="docTax">₹ 7,120.00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Highlight Grand Total Banner -->
                    <div class="kan-invoice-doc-total-box" style="margin-bottom: 10px; padding: 7px 12px; background: #2563EB; color: #FFFFFF; border-radius: 6px; display: flex; justify-content: space-between; align-items: center; font-weight: 700; font-size: 11px;">
                        <span>Total Amount</span>
                        <span id="docGrandTotal">₹ 1,50,870.00</span>
                    </div>

                    <!-- Document Footer & Seal -->
                    <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 10px; padding-top: 8px; border-top: 1px dashed #E2E8F0;">
                        <div>
                            <div style="font-size: 8.5px; font-style: italic; color: #64748B;" id="docRemarks">Thank you for your business!</div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="text-align: center;">
                                <div style="font-size: 8px; color: #475569; margin-bottom: 2px;">For KAN Industries Pvt. Ltd.</div>
                                <svg width="74" height="22" viewBox="0 0 100 36">
                                    <path d="M 10 25 Q 25 5 40 20 T 60 15 T 85 22" fill="none" stroke="#1E3A8A" stroke-width="2" stroke-linecap="round"/>
                                    <path d="M 20 28 Q 45 26 75 29" fill="none" stroke="#1E3A8A" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                                <div style="font-size: 7.5px; color: #64748B; border-top: 1px solid #CBD5E1; padding-top: 1px;">Authorized Signatory</div>
                            </div>

                            <!-- Official Stamp -->
                            <div class="kan-doc-stamp" style="width: 52px; height: 52px; border: 2px dashed #2563EB; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #2563EB; transform: rotate(-8deg); text-transform: uppercase;">
                                <span style="font-size: 5px;">★ OFFICIAL ★</span>
                                <span style="font-size: 6px; font-weight: 800;">KAN</span>
                                <span style="font-size: 5px;">INDUSTRIES</span>
                                <span style="font-size: 4px;">MUMBAI</span>
                            </div>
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
                <div class="kan-invoice-pdf-sheet" id="invoicePdfSheet" style="display: none; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); font-size: 10px; box-sizing: border-box; width: 100%;">
                    <!-- PDF Top Status Card -->
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 8px 10px; margin-bottom: 8px; display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 30px; height: 30px; background: #FEE2E2; border: 1px solid #FECACA; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #DC2626; flex-shrink: 0;">
                                <i class="bi bi-file-earmark-pdf-fill" style="font-size: 16px;"></i>
                            </div>
                            <div style="min-width: 0;">
                                <div style="font-size: 11px; font-weight: 700; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" id="pdfSheetInvNo">{{ $autoInvoiceNo }}.pdf</div>
                                <div style="font-size: 8.5px; color: #64748B;">A4 Document · Ready for PDF Export</div>
                            </div>
                        </div>
                        <span style="font-size: 9px; font-weight: 700; background: #DCFCE7; color: #15803D; padding: 2px 6px; border-radius: 4px; border: 1px solid #BBF7D0; flex-shrink: 0;">
                            PDF READY
                        </span>
                    </div>

                    <!-- PDF Action Buttons -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-bottom: 8px;">
                        <button type="button" onclick="downloadInvoicePdfAction()" style="background: #2563EB; color: #FFFFFF; border: none; border-radius: 6px; padding: 6px 8px; font-size: 10.5px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 5px; box-shadow: 0 1px 2px rgba(37,99,235,0.2);">
                            <i class="bi bi-download"></i> Download PDF
                        </button>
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
                    <i class="bi bi-file-earmark-text" style="color: #2563EB;"></i> Invoice Preview &mdash; <span id="modalPreviewInvNo" style="color: #2563EB;"></span>
                </h3>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <button type="button" class="kan-btn-outline-action" onclick="exportInvoicePdf()" style="height: 28px; padding: 0 10px; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; border: 1px solid #CBD5E1; border-radius: 5px; background: #FFF; color: #1E293B; cursor: pointer;">
                        <i class="bi bi-printer"></i> Print / Save PDF
                    </button>
                    <button type="button" class="kan-btn-outline-action" onclick="downloadInvoicePdfAction()" style="height: 28px; padding: 0 10px; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; border: 1px solid #CBD5E1; border-radius: 5px; background: #FFF; color: #1E293B; cursor: pointer;">
                        <i class="bi bi-download"></i> Download PDF
                    </button>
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
<style>
/* Suppress rogue bootstrap-datepicker dropdowns that attach to body */
.datepicker.dropdown-menu,
.datepicker-dropdown {
    display: none !important;
    visibility: hidden !important;
}

/* Ensure Table Headers & Cells never overlap */
#invItemsTable th {
    white-space: nowrap !important;
    font-size: 10px !important;
    padding: 7px 6px !important;
}
#invItemsTable td {
    padding: 6px 6px !important;
    vertical-align: middle !important;
}

.kan-date-picker-wrap:hover > div {
    border-color: #2563EB !important;
}

/* Custom Dropdown Overrides for Create Invoice */
.kan-filter-dropdown-menu {
    border: 1px solid #CBD5E1 !important;
    border-radius: 6px !important;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08) !important;
    padding: 3px !important;
    background: #FFFFFF !important;
    max-height: 180px !important;
    overflow-y: auto !important;
    z-index: 9999 !important;
}
.kan-filter-dropdown-item {
    padding: 4px 8px !important;
    font-size: 11px !important;
    color: #334155 !important;
    border-radius: 4px !important;
    min-height: 25px !important;
    cursor: pointer !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    transition: all 0.12s ease !important;
}
.kan-filter-dropdown-item:hover {
    background: #F1F5F9 !important;
    color: #0F172A !important;
}
.kan-filter-dropdown-item.selected {
    background: #EFF6FF !important;
    color: #2563EB !important;
    font-weight: 600 !important;
}
.kan-filter-dropdown-item .kan-check-tick {
    color: #2563EB !important;
    font-size: 12px !important;
    display: none;
}
.kan-filter-dropdown-item.selected .kan-check-tick {
    display: inline-block !important;
}
</style>

<script>
function toggleCustomDropdown(wrapId, e) {
    if (e) e.stopPropagation();
    var wrap = document.getElementById(wrapId);
    if (!wrap) return;
    var wasOpen = wrap.classList.contains('open');

    // Close all other dropdowns
    document.querySelectorAll('.kan-filter-dropdown-wrap').forEach(w => w.classList.remove('open'));

    if (!wasOpen) {
        wrap.classList.add('open');
    }
}

function selectInvoiceCustomer(val, name, addr, el) {
    var wrap = el.closest('.kan-filter-dropdown-wrap');
    if (wrap) {
        wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(i => i.classList.remove('selected'));
        el.classList.add('selected');
        wrap.classList.remove('open');
    }
    
    var cleanAddr = (addr || '').replace(/\r?\n+/g, ' ').replace(/\s{2,}/g, ' ').trim();
    document.getElementById('invCustomerIdInput').value = val;
    document.getElementById('ddLabelCustomer').innerText = name;
    document.getElementById('invBillingAddress').innerText = cleanAddr;
    document.getElementById('docCustomerName').innerText = name;
    document.getElementById('docCustomerAddress').innerText = cleanAddr;
    showCompactToast('Customer Selected', `Invoice customer set to ${name}`, 'info');
}

function selectCustomDropdown(type, val, label, el) {
    var wrap = el.closest('.kan-filter-dropdown-wrap');
    if (wrap) {
        wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(i => i.classList.remove('selected'));
        el.classList.add('selected');
        wrap.classList.remove('open');
    }

    var hiddenInput = document.getElementById('inv' + type + 'Input');
    if (hiddenInput) hiddenInput.value = val;

    var labelEl = document.getElementById('ddLabel' + type);
    if (labelEl) labelEl.innerText = label;
}

function clearCustomer(e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    document.getElementById('invCustomerIdInput').value = '';
    document.getElementById('ddLabelCustomer').innerText = 'Select Customer';
    document.getElementById('invBillingAddress').innerHTML = 'No customer selected';
    document.getElementById('docCustomerName').innerText = '-';
    document.getElementById('docCustomerAddress').innerHTML = '-';
    var wrap = document.getElementById('ddWrapCustomer');
    if (wrap) {
        wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(i => i.classList.remove('selected'));
        wrap.classList.remove('open');
    }
}

function openCustomerLink(e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    window.open('{{ url("customer") }}', '_blank');
}

function syncDocInvoiceNo(val) {
    document.getElementById('docInvoiceNo').innerText = val;
}

function formatDisplayDate(dateStr) {
    if (!dateStr) return '';
    try {
        var parts = dateStr.split('-');
        if (parts.length === 3) {
            var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            var mIdx = parseInt(parts[1], 10) - 1;
            var day = parseInt(parts[2], 10);
            var yr = parts[0];
            if (months[mIdx]) {
                return months[mIdx] + ' ' + (day < 10 ? '0' + day : day) + ', ' + yr;
            }
        }
    } catch(e) {}
    return dateStr;
}

function openNativeDatePicker(id) {
    var input = document.getElementById(id);
    if (input) {
        if (typeof input.showPicker === 'function') {
            try { input.showPicker(); } catch(e){}
        } else {
            input.focus();
        }
    }
}

function onNativeDateChange(input, displayId, docId) {
    var formatted = formatDisplayDate(input.value);
    if (document.getElementById(displayId)) {
        document.getElementById(displayId).innerText = formatted;
    }
    if (document.getElementById(docId)) {
        document.getElementById(docId).innerText = formatted;
    }
}

function syncDocRemarks(val) {
    document.getElementById('docRemarks').innerText = val;
}

function openInvoicePreviewModal() {
    calcInvoiceTotals();
    var modal = document.getElementById('kanInvoicePreviewModal');
    var container = document.getElementById('kanInvoicePreviewModalContent');
    if (modal && container) {
        var invNo = document.getElementById('invNoInput') ? document.getElementById('invNoInput').value : (document.getElementById('docInvoiceNo') ? document.getElementById('docInvoiceNo').innerText : 'INV-2611161');
        var invNoSpan = document.getElementById('modalPreviewInvNo');
        if (invNoSpan) invNoSpan.innerText = invNo;
        
        var sheet = document.getElementById('invoiceDocSheet');
        if (sheet) {
            container.innerHTML = sheet.innerHTML;
            // Clean up sizing inside modal
            var tbl = container.querySelector('#docItemsTable');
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
    var invNo = document.getElementById('invNoInput') ? document.getElementById('invNoInput').value : (document.getElementById('docInvoiceNo') ? document.getElementById('docInvoiceNo').innerText : 'INV-2611161');
    var custName = document.getElementById('docCustomerName') ? document.getElementById('docCustomerName').innerText : 'ABC Enterprises';
    var custAddr = document.getElementById('docCustomerAddress') ? document.getElementById('docCustomerAddress').innerText : '123 Business Park, Mumbai - 400001, India';
    var invDate = document.getElementById('docDate') ? document.getElementById('docDate').innerText : 'Nov 30, 2025';
    var dueDate = document.getElementById('docDueDate') ? document.getElementById('docDueDate').innerText : 'Dec 30, 2025';
    var subtotal = document.getElementById('docSubtotal') ? document.getElementById('docSubtotal').innerText : '₹ 1,51,250.00';
    var discount = document.getElementById('docDiscount') ? document.getElementById('docDiscount').innerText : '- ₹ 7,500.00';
    var tax = document.getElementById('docTax') ? document.getElementById('docTax').innerText : '₹ 7,120.00';
    var total = document.getElementById('docGrandTotal') ? document.getElementById('docGrandTotal').innerText : '₹ 1,50,870.00';
    var remarks = document.getElementById('docRemarks') ? document.getElementById('docRemarks').innerText : 'Thank you for your business!';

    var rows = '';
    var itemsTbody = document.querySelector('#docItemsTable tbody');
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
                ${remarks}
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
    var invNo = document.getElementById('invNoInput') ? document.getElementById('invNoInput').value : (document.getElementById('docInvoiceNo') ? document.getElementById('docInvoiceNo').innerText : 'INV-2611161');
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

    // 1. Extract accurate Invoice Number from active form or preview sheet
    var invNo = (
        (document.getElementById('invNoInput') ? document.getElementById('invNoInput').value : '') ||
        (document.getElementById('invInvoiceNo') ? document.getElementById('invInvoiceNo').value : '') ||
        (document.getElementById('docInvoiceNo') ? document.getElementById('docInvoiceNo').innerText : '') ||
        (document.querySelector('input[name="invoice_no"]') ? document.querySelector('input[name="invoice_no"]').value : '') ||
        'INV-2025-26-0018'
    ).trim();

    // 2. Extract Customer details accurately
    var custName = (
        (document.getElementById('invFormCustomerLabel') ? document.getElementById('invFormCustomerLabel').innerText : '') ||
        (document.getElementById('ddLabelCustomer') ? document.getElementById('ddLabelCustomer').innerText : '') ||
        (document.getElementById('docCustomerName') ? document.getElementById('docCustomerName').innerText : '') ||
        (document.getElementById('customer_id') && document.getElementById('customer_id').selectedOptions && document.getElementById('customer_id').selectedOptions[0] ? document.getElementById('customer_id').selectedOptions[0].text : '') ||
        'ABC Enterprises'
    ).trim();

    var custAddr = (
        (document.getElementById('invBillingAddress') ? document.getElementById('invBillingAddress').innerText : '') ||
        (document.getElementById('docCustomerAddress') ? document.getElementById('docCustomerAddress').innerText : '') ||
        '123 Business Park, Mumbai - 400001, India'
    ).trim().replace(/\s*\n\s*/g, ', ');

    // 3. Extract Dates accurately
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

    // 4. Extract Financial summary amounts
    var subTotal = (document.getElementById('docSubtotal') ? document.getElementById('docSubtotal').innerText : '₹ 1,51,250.00').trim();
    var discount = (document.getElementById('docDiscount') ? document.getElementById('docDiscount').innerText : '- ₹ 7,500.00').trim();
    var tax = (document.getElementById('docTax') ? document.getElementById('docTax').innerText : '₹ 7,120.00').trim();
    var grandTotal = (document.getElementById('docGrandTotal') ? document.getElementById('docGrandTotal').innerText : '₹ 1,50,870.00').trim();

    // 5. Build dynamic item rows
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
                    // Dynamic Header with Sidebar Brand Logo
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
                    // From & To details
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
                    // Items Table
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
                    // Totals and Terms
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
                    // Signatory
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
    exportInvoicePdf();
}

function switchRightTab(tab) {
    var pBtn = document.getElementById('tabPreviewBtn');
    var dBtn = document.getElementById('tabPdfBtn');
    var docSheet = document.getElementById('invoiceDocSheet');
    var pdfSheet = document.getElementById('invoicePdfSheet');

    if (tab === 'pdf') {
        if (pBtn) {
            pBtn.style.background = '#FFFFFF';
            pBtn.style.borderColor = '#E2E8F0';
            pBtn.style.color = '#475569';
            pBtn.style.fontWeight = '500';
            pBtn.classList.remove('active-tab-pill');
        }
        if (dBtn) {
            dBtn.style.background = '#EFF6FF';
            dBtn.style.borderColor = '#3B82F6';
            dBtn.style.color = '#1D4ED8';
            dBtn.style.fontWeight = '700';
            dBtn.classList.add('active-tab-pill');
        }
        if (docSheet) docSheet.style.setProperty('display', 'none', 'important');
        if (pdfSheet) {
            pdfSheet.style.setProperty('display', 'block', 'important');
            syncPdfSheetContent();
        }
        showCompactToast('PDF Document', 'Switched to printable PDF document view.', 'info');
    } else {
        if (dBtn) {
            dBtn.style.background = '#FFFFFF';
            dBtn.style.borderColor = '#E2E8F0';
            dBtn.style.color = '#475569';
            dBtn.style.fontWeight = '500';
            dBtn.classList.remove('active-tab-pill');
        }
        if (pBtn) {
            pBtn.style.background = '#EFF6FF';
            pBtn.style.borderColor = '#3B82F6';
            pBtn.style.color = '#1D4ED8';
            pBtn.style.fontWeight = '700';
            pBtn.classList.add('active-tab-pill');
        }
        if (pdfSheet) pdfSheet.style.setProperty('display', 'none', 'important');
        if (docSheet) docSheet.style.setProperty('display', 'block', 'important');
        showCompactToast('Interactive Preview', 'Switched to live tax invoice preview.', 'info');
    }
}

function calcInvoiceTotals() {
    var rows = document.querySelectorAll('#invItemsTable tbody tr');
    var subtotal = 0;
    var totalQty = 0;
    var totalTax = 0;

    var docRowsHtml = '';

    rows.forEach(function(row, idx) {
        var titleEl = row.querySelector('.item-title');
        var title = titleEl ? (titleEl.tagName === 'INPUT' ? titleEl.value : titleEl.innerText) : 'Product ' + (idx + 1);
        var qtyInput = row.querySelector('.inv-item-qty');
        var unitSelect = row.querySelector('.inv-item-unit');
        var priceInput = row.querySelector('.inv-item-price');
        var discInput = row.querySelector('.inv-item-disc');
        var taxInput = row.querySelector('.inv-item-tax');
        var amountEl = row.querySelector('.inv-item-amount');

        var qty = parseFloat(qtyInput ? qtyInput.value : 1) || 0;
        var unit = unitSelect ? unitSelect.value : 'Pcs';
        var price = parseFloat(priceInput ? priceInput.value.replace(/,/g, '') : 0) || 0;
        var discRate = parseFloat(discInput ? discInput.value : 0) || 0;
        var taxRate = parseFloat(taxInput ? taxInput.value : 0) || 0;

        var lineGross = qty * price;
        var lineDisc = (lineGross * discRate) / 100;
        var lineNet = lineGross - lineDisc;

        totalQty += qty;
        subtotal += lineNet;

        var lineTax = (lineNet * taxRate) / 100;
        totalTax += lineTax;

        if (amountEl) {
            amountEl.innerText = lineNet.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        // Mirror row to Right Document Sheet
        docRowsHtml += `
            <tr style="border-bottom: 1px solid #F1F5F9;">
                <td style="text-align: center; padding: 5px 2px; font-size: 9px;">${idx + 1}</td>
                <td style="padding: 5px 4px; font-size: 9px; font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${title}</td>
                <td style="text-align: center; white-space: nowrap; padding: 5px 2px; font-size: 9px;">${qty} ${unit}</td>
                <td style="text-align: right; padding: 5px 2px; font-size: 9px;">${price.toLocaleString('en-IN', { minimumFractionDigits: 2 })}</td>
                <td style="text-align: right; font-weight: 600; padding: 5px 2px; font-size: 9px;">${lineNet.toLocaleString('en-IN', { minimumFractionDigits: 2 })}</td>
            </tr>
        `;
    });

    var discountAmount = 7500.00;
    var grandTotal = subtotal - discountAmount + totalTax;
    if (grandTotal < 0) grandTotal = subtotal;

    // Update left summary
    document.getElementById('summarySubtotal').innerText = '₹ ' + subtotal.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    document.getElementById('summaryDiscount').innerText = '₹ ' + discountAmount.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    document.getElementById('summaryTax').innerText = '₹ ' + totalTax.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    document.getElementById('summaryTotal').innerText = '₹ ' + grandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2 });

    // Update right document sheet
    var docTbody = document.querySelector('#docItemsTable tbody');
    if (docTbody) {
        docTbody.innerHTML = docRowsHtml;
    }
    document.getElementById('docSubtotal').innerText = '₹ ' + subtotal.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    document.getElementById('docDiscount').innerText = '- ₹ ' + discountAmount.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    document.getElementById('docTax').innerText = '₹ ' + totalTax.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    document.getElementById('docGrandTotal').innerText = '₹ ' + grandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2 });

    // Sync hidden fields for backend repository
    document.getElementById('invHiddenItemAmount').value = subtotal.toFixed(2);
    document.getElementById('invHiddenTotalQuantity').value = totalQty;
    document.getElementById('invHiddenTotalDiscount').value = '5';
    document.getElementById('invHiddenTotalDiscountAmount').value = discountAmount.toFixed(2);
    document.getElementById('invHiddenTotalTax').value = totalTax.toFixed(2) + '-0';
    document.getElementById('invHiddenTotalAmount').value = grandTotal.toFixed(2);
}

function addInvoiceItemRow() {
    var tbody = document.querySelector('#invItemsTable tbody');
    var count = tbody.querySelectorAll('tr').length + 1;
    var tr = document.createElement('tr');
    tr.style.borderBottom = '1px solid #F1F5F9';
    tr.innerHTML = `
        <td style="text-align: center; font-size: 10px; color: #64748B; padding: 6px 2px;" class="row-num">${count}</td>
        <td style="padding: 6px 6px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
            <input type="hidden" name="product_id[]" value="${((count - 1) % 3) + 1}">
            <div style="display: flex; align-items: center; gap: 6px;">
                <div style="width: 22px; height: 22px; border-radius: 4px; background: #10B981; display: flex; align-items: center; justify-content: center; color: #FFF; font-size: 11px; flex-shrink: 0;">
                    <i class="bi bi-box"></i>
                </div>
                <input type="text" class="kan-input item-title" value="New Product Item" style="height: 24px; font-weight: 600; font-size: 10.5px; width: 115px; border: 1px solid #CBD5E1; border-radius: 5px; padding: 0 4px; box-sizing: border-box;" oninput="calcInvoiceTotals()">
            </div>
        </td>
        <td style="padding: 6px 6px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
            <input type="text" class="kan-input" placeholder="Description" style="height: 24px; font-size: 10px; border: 1px solid #CBD5E1; border-radius: 5px; padding: 0 4px; width: 100%; box-sizing: border-box;">
        </td>
        <td style="text-align: center; font-size: 10px; color: #475569; padding: 6px 2px;">540700</td>
        <td style="text-align: center; padding: 6px 4px;">
            <div class="inv-qty-group">
                <input type="text" inputmode="numeric" name="product_quantity[]" class="inv-qty-input inv-item-qty" value="10" oninput="calcInvoiceTotals()">
                <select class="inv-qty-unit-select inv-item-unit" onchange="calcInvoiceTotals()">
                    <option value="Meter" selected>Meter</option>
                    <option value="Pcs">Pcs</option>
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
        <td style="text-align: right; font-weight: 700; color: #0F172A; font-size: 11px; padding: 6px 6px; white-space: nowrap;" class="inv-item-amount">5,000.00</td>
        <td style="text-align: center; padding: 6px 2px;">
            <button type="button" class="kan-table-icon-btn delete" style="width: 24px; height: 24px; background: #FEE2E2; border: 1px solid #FECACA; border-radius: 4px; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;" onclick="deleteInvoiceItem(this)" title="Delete Item"><i class="bi bi-trash" style="font-size: 11px;"></i></button>
        </td>
    `;
    tbody.appendChild(tr);
    calcInvoiceTotals();
    showCompactToast('Product Added', 'New product row added to invoice.', 'success');
}

function deleteInvoiceItem(btn) {
    var row = btn.closest('tr');
    if (document.querySelectorAll('#invItemsTable tbody tr').length > 1) {
        row.remove();
        calcInvoiceTotals();
        showCompactToast('Item Removed', 'Product removed from invoice.', 'info');
    } else {
        showCompactToast('Notice', 'At least one product is required on the invoice.', 'warning');
    }
}

function saveInvoiceDraft() {
    showCompactToast('Draft Saved', 'Sales invoice draft saved successfully.', 'info');
}

function submitInvoiceForm() {
    var form = document.getElementById('kanSaleInvoiceForm');
    var btn = document.getElementById('btnSubmitInvoice');
    
    // Ensure all calculations and mirror sheet values are calculated
    calcInvoiceTotals();
    
    // Sanitize all price, qty, discount and tax inputs to strip commas and spaces before form post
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
    
    // Validate customer selection
    var custInput = document.getElementById('invCustomerIdInput');
    if (!custInput || !custInput.value) {
        showCompactToast('Error', 'Please select a customer.', 'error');
        return;
    }
    
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width: 14px; height: 14px; border-width: 2px;"></span> Saving...';
    }
    
    showCompactToast('Creating Invoice', 'Saving tax invoice via AJAX...', 'info');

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
            showCompactToast('Success', result.data.message || 'Invoice created successfully!', 'success');
            setTimeout(function() {
                window.location.href = result.data.redirect_url || '{{ route("invoices.index") }}';
            }, 400);
        } else {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = 'Create Invoice &rarr;';
            }
            var msg = (result.data && result.data.message) ? result.data.message : 'Failed to save invoice.';
            showCompactToast('Error', msg, 'error');
        }
    })
    .catch(function(err) {
        console.warn('AJAX error, falling back:', err);
        // Fallback: If network or JSON parse issue, fall back to native submit so data is preserved
        form.submit();
    });
}

function eradicateNiceSelects() {
    if (typeof $.fn.niceSelect !== 'undefined') {
        try { $('select.kan-clean-select, select.inv-qty-unit-select, .kan-page-container select').niceSelect('destroy'); } catch(e) {}
    }
    $('.kan-page-container .nice-select').remove();
    // Destroy and remove any bootstrap-datepicker dropdowns that attach to body
    $('.datepicker.datepicker-dropdown, .datepicker-dropdown').remove();
}

// Auto-close filter dropdowns when page is scrolled
window.addEventListener('scroll', function() {
    // Close any open custom dropdown
    document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(w => w.classList.remove('open'));
}, true);

// Close on clicking outside dropdowns
document.addEventListener('click', function(e) {
    if (!e.target.closest('.kan-filter-dropdown-wrap')) {
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(w => w.classList.remove('open'));
    }
});

$(document).ready(function() {
    var tbl = document.getElementById('invItemsTable');
    if (tbl && tbl.parentElement) {
        tbl.parentElement.scrollLeft = 0;
    }
    eradicateNiceSelects();
    setTimeout(eradicateNiceSelects, 100);
    setTimeout(eradicateNiceSelects, 300);
});

$(window).on('load', function() {
    eradicateNiceSelects();
});
</script>
@endpush
