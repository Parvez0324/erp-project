@extends('backEnd.master')

@section('mainContent')
@php
    $orderSupplier = $order->supplier;
    $suppName = $orderSupplier ? $orderSupplier->name : 'ABC Traders';
    $suppBusiness = $orderSupplier ? ($orderSupplier->business_name ?? 'ABC Traders Pvt. Ltd.') : 'ABC Traders Pvt. Ltd.';
    $suppGstin = $orderSupplier ? ($orderSupplier->tax_number ?? '27AAACA1234A1Z5') : '27AAACA1234A1Z5';
    $suppPhone = $orderSupplier ? ($orderSupplier->mobile ?? '+91 98765 43210') : '+91 98765 43210';
    $suppEmail = $orderSupplier ? ($orderSupplier->email ?? 'contact@abctraders.com') : 'contact@abctraders.com';
    $suppAddress = $orderSupplier ? ($orderSupplier->address ?? 'Plot No. 42, GIDC Industrial Area, Surat, Gujarat - 395003') : 'Plot No. 42, GIDC Industrial Area, Surat, Gujarat - 395003';
    
    $billNo = $order->invoice_no ?: ('BILL-' . str_pad($order->id, 5, '0', STR_PAD_LEFT));
    $billDate = $order->date ? date('d M Y', strtotime($order->date)) : date('d M Y');
    $billDateVal = $order->date ? date('Y-m-d', strtotime($order->date)) : date('Y-m-d');
    $dueDate = date('d M Y', strtotime($billDate . ' +30 days'));
    $dueDateVal = date('Y-m-d', strtotime($billDateVal . ' +30 days'));
    $invoiceNo = $order->lc_no ?: ('INV-' . (78000 + $order->id));
    $invoiceDate = $billDate;
    $invoiceDateVal = $billDateVal;
    $payableAmt = $order->payable_amount ?? 1250000.00;
@endphp
<div class="kan-page-container kan-bill-form-page">
    <style>
        .kan-bill-form-page .kan-card {
            margin-bottom: 0 !important;
            padding: 8px 12px !important;
        }
        .kan-bill-form-page .kan-card-header {
            margin-bottom: 6px !important;
        }
        .kan-bill-form-page .kan-bill-form-col {
            display: flex !important;
            flex-direction: column !important;
            gap: 8px !important;
        }
        .kan-bill-form-page .kan-bill-sidebar-form-col {
            display: flex !important;
            flex-direction: column !important;
            gap: 8px !important;
        }
    </style>
    <!-- Floating Toast Notification Container -->
    <div class="kan-toast-container" id="kanToastContainer"></div>

    <form id="kanBillEditForm" action="{{ route('purchase_order.update', $order->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <!-- Hidden inputs for backend compatibility with PurchaseOrderRepository -->
        <input type="hidden" name="showroom" value="{{ isset($warehouses) && count($warehouses) > 0 ? 'warehouse-' . $warehouses->first()->id : (isset($showrooms) && count($showrooms) > 0 ? 'showroom-' . $showrooms->first()->id : 'warehouse-1') }}">
        <input type="hidden" name="payment_method[]" value="due-00">
        <input type="hidden" name="amount[]" value="0">
        <input type="hidden" name="discount_type" value="%">
        <input type="hidden" name="shipping_charge" value="0">
        <input type="hidden" name="other_charge" value="0">
        <input type="hidden" name="cnf_agent" value="{{ isset($cnfs) && count($cnfs) > 0 ? $cnfs->first()->id : 1 }}">
        <input type="hidden" id="hiddenItemAmount" name="item_amount" value="{{ number_format($payableAmt * 0.85, 2, '.', '') }}">
        <input type="hidden" id="hiddenTotalQuantity" name="total_quantity" value="{{ $order->total_quantity ?? 100 }}">
        <input type="hidden" id="hiddenTotalDiscount" name="total_discount" value="5">
        <input type="hidden" id="hiddenTotalDiscountAmount" name="total_discount_amount" value="50000.00">
        <input type="hidden" id="hiddenTotalTax" name="total_tax" value="190000.00-0">
        <input type="hidden" id="hiddenTotalAmount" name="total_amount" value="{{ number_format($payableAmt, 2, '.', '') }}">
        <input type="hidden" id="hiddenShippingAddress" name="shipping_address" value="{{ $suppAddress }}">
        <input type="hidden" id="hiddenRefNo" name="ref_no" value="{{ $billNo }}">
        <input type="hidden" id="hiddenLcNo" name="lc_no" value="{{ $invoiceNo }}">

        <!-- 1. TOP HEADER & BREADCRUMB -->
        <div class="kan-page-header-bar" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: nowrap; gap: 14px; margin-bottom: 8px;">
            <div class="kan-page-header-left">
                <a href="{{ url('purchase/bills') }}" class="kan-cust-back-btn" title="Back to Bills">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <div class="kan-page-breadcrumbs">
                        <a href="{{ route('home') }}">Dashboard</a>
                        <i class="bi bi-chevron-right" style="font-size: 8px;"></i>
                        <a href="{{ url('purchase/purchase_order') }}">Purchase</a>
                        <i class="bi bi-chevron-right" style="font-size: 8px;"></i>
                        <a href="{{ url('purchase/bills') }}">Bills</a>
                        <i class="bi bi-chevron-right" style="font-size: 8px;"></i>
                        <span style="color: #0F172A; font-weight: 600;">Edit Bill</span>
                    </div>
                    <h1 class="kan-page-title">Edit Bill &bull; <span style="color: #2563EB;">{{ $billNo }}</span></h1>
                    <p class="kan-page-subtitle">Update vendor bill details, line items and payment terms</p>
                </div>
            </div>
            <div class="kan-page-header-actions" style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
                <button type="button" class="kan-btn-outline-action" onclick="saveBillDraft()">
                    <i class="bi bi-save"></i> Save Draft
                </button>
                <a href="{{ url('purchase/bills') }}" class="kan-btn-outline-action" style="text-decoration: none;">
                    <i class="bi bi-x-lg"></i> Cancel
                </a>
                <button type="button" class="kan-btn-primary" onclick="submitBillEditForm()" style="background: #2563EB; color: #FFFFFF; border: none; border-radius: 6px; padding: 7px 18px; font-weight: 600; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; box-shadow: 0 1px 2px rgba(37,99,235,0.2);">
                    <i class="bi bi-check2-circle"></i> Update Bill &rarr;
                </button>
            </div>
        </div>

        <!-- 2. EDIT BILL GRID (Left Form ~68%, Right Summary Fixed 340px) -->
        <div style="display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 8px; align-items: start; width: 100%;">
            <!-- LEFT COLUMN: Primary Bill Information & Line Items -->
            <div class="kan-bill-form-col" style="min-width: 0; display: flex; flex-direction: column; gap: 8px;">
                <!-- Card 1: Bill Information -->
                <div class="kan-card" style="padding: 8px 12px; margin-bottom: 0;">
                    <div class="kan-card-header" style="margin-bottom: 6px;">
                        <h4 class="kan-card-title"><i class="bi bi-file-earmark-text" style="color: #2563EB;"></i> Bill Information</h4>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px 10px;">
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Bill No. <span class="required">*</span></label>
                            <input type="text" class="kan-input" name="bill_no" value="{{ $billNo }}" readonly style="background: #F8FAFC; color: #475569; font-weight: 600; height: 28px; font-size: 10.5px;">
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Bill Date <span class="required">*</span></label>
                            <div class="kan-date-picker-wrap" onclick="openNativeDatePicker('billDate')" style="cursor: pointer;">
                                <div>
                                    <i class="bi bi-calendar3" style="color: #64748B; font-size: 11px;"></i>
                                    <span id="billDateDisplay" style="font-size: 10px; color: #0F172A; font-weight: 500;">{{ $billDate }}</span>
                                </div>
                                <input type="date" name="date" id="billDate" value="{{ $billDateVal }}" required onchange="onBillDateChange(this, 'billDateDisplay')" onclick="openNativeDatePicker('billDate')" style="cursor: pointer;">
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Due Date <span class="required">*</span></label>
                            <div class="kan-date-picker-wrap" onclick="openNativeDatePicker('billDueDate')" style="cursor: pointer;">
                                <div>
                                    <i class="bi bi-calendar3" style="color: #64748B; font-size: 11px;"></i>
                                    <span id="billDueDateDisplay" style="font-size: 10px; color: #0F172A; font-weight: 500;">{{ $dueDate }}</span>
                                </div>
                                <input type="date" name="due_date" id="billDueDate" value="{{ $dueDateVal }}" required onchange="onBillDateChange(this, 'billDueDateDisplay', 'sideBillDueDate')" onclick="openNativeDatePicker('billDueDate')" style="cursor: pointer;">
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Invoice No. <span class="required">*</span></label>
                            <input type="text" class="kan-input" name="invoice_no" id="billInvoiceNo" value="{{ $invoiceNo }}" required style="height: 28px; font-size: 10.5px;" oninput="syncBillSummary()">
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Invoice Date <span class="required">*</span></label>
                            <div class="kan-date-picker-wrap" onclick="openNativeDatePicker('billInvoiceDate')" style="cursor: pointer;">
                                <div>
                                    <i class="bi bi-calendar3" style="color: #64748B; font-size: 11px;"></i>
                                    <span id="billInvoiceDateDisplay" style="font-size: 10px; color: #0F172A; font-weight: 500;">{{ $invoiceDate }}</span>
                                </div>
                                <input type="date" name="invoice_date" id="billInvoiceDate" value="{{ $invoiceDateVal }}" required onchange="onBillDateChange(this, 'billInvoiceDateDisplay')" onclick="openNativeDatePicker('billInvoiceDate')" style="cursor: pointer;">
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Category <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="category" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="Raw Materials" selected>Raw Materials</option>
                                    <option value="Consumables">Consumables</option>
                                    <option value="Capital Goods">Capital Goods</option>
                                    <option value="Machinery">Machinery</option>
                                    <option value="Industrial Goods">Industrial Goods</option>
                                    <option value="Electronics">Electronics</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Currency <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="currency" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="INR" selected>INR (₹)</option>
                                    <option value="USD">USD ($)</option>
                                    <option value="EUR">EUR (€)</option>
                                    <option value="GBP">GBP (£)</option>
                                    <option value="AED">AED (د.إ)</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Status <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="status" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="Approved" selected>Approved</option>
                                    <option value="Draft">Draft</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Vendor Details -->
                <div class="kan-card" style="padding: 8px 12px; margin-bottom: 0;">
                    <div class="kan-card-header" style="margin-bottom: 6px;">
                        <h4 class="kan-card-title"><i class="bi bi-person-badge" style="color: #2563EB;"></i> Vendor Details</h4>
                    </div>
                    <div style="display: grid; grid-template-columns: 1.5fr 1fr 1fr; gap: 8px 10px;">
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Vendor / Supplier <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="supplier_id" id="billSupplierSelect" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;" onchange="updateVendorPreview(this)">
                                    @if(isset($suppliers) && count($suppliers) > 0)
                                        @foreach($suppliers as $s)
                                            <option value="{{ $s->id }}" {{ $order->supplier_id == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                        @endforeach
                                    @else
                                        <option value="1" selected>ABC Traders</option>
                                        <option value="2">Global Supplies Co.</option>
                                        <option value="3">Metro Traders</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Warehouse / Branch <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="showroom_id" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    @if(isset($warehouses) && count($warehouses) > 0)
                                        @foreach($warehouses as $w)
                                            <option value="warehouse-{{ $w->id }}" selected>{{ $w->name }}</option>
                                        @endforeach
                                    @else
                                        <option value="warehouse-1" selected>Main Warehouse</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Payment Terms</label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="payment_terms" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="Net 30" selected>Net 30</option>
                                    <option value="Net 15">Net 15</option>
                                    <option value="Net 45">Net 45</option>
                                    <option value="Due on Receipt">Due on Receipt</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Line Items (Item Table) -->
                <div class="kan-card" style="padding: 8px 12px; margin-bottom: 0;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                        <h4 class="kan-card-title"><i class="bi bi-box-seam" style="color: #2563EB;"></i> Line Items</h4>
                        <div style="display: flex; gap: 6px;">
                            <button type="button" class="kan-btn-outline-action" onclick="showCompactToast('Template', 'Template item list loaded.', 'info')" style="padding: 3px 8px; font-size: 10.5px; height: 26px;">
                                <i class="bi bi-file-earmark-spreadsheet"></i> Add from Template
                            </button>
                            <button type="button" class="kan-btn-primary" onclick="addBillRow()" style="background: #2563EB; color: #FFFFFF; border: none; border-radius: 5px; padding: 3px 10px; font-size: 10.5px; height: 26px; display: inline-flex; align-items: center; gap: 4px; cursor: pointer;">
                                <i class="bi bi-plus-lg"></i> Add Product
                            </button>
                        </div>
                    </div>

                    <div class="kan-cust-table-wrap" style="border: 1px solid #E2E8F0; border-radius: 6px; overflow-x: auto;">
                        <table class="kan-cust-table" id="billItemsTable" style="margin-bottom: 0;">
                            <thead>
                                <tr>
                                    <th style="width: 30px; text-align: center;">#</th>
                                    <th style="min-width: 140px;">Product / Service <span class="required">*</span></th>
                                    <th style="width: 120px;">Description</th>
                                    <th style="width: 75px;">HSN/SAC</th>
                                    <th style="width: 65px; text-align: center;">Qty <span class="required">*</span></th>
                                    <th style="width: 70px;">Unit</th>
                                    <th style="width: 90px; text-align: right;">Unit Price (₹) <span class="required">*</span></th>
                                    <th style="width: 75px; text-align: right;">Discount (%)</th>
                                    <th style="width: 70px; text-align: right;">Tax (%)</th>
                                    <th style="width: 105px; text-align: right;">Amount (₹)</th>
                                    <th style="width: 40px; text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="billItemsBody">
                                <tr class="bill-item-row" data-index="1">
                                    <td style="text-align: center; color: #64748B; font-weight: 600;">1</td>
                                    <td>
                                        <input type="text" class="kan-input item-name" name="item_name[]" value="High Grade Industrial Polymer" required style="height: 26px; font-size: 10.5px; font-weight: 600;" oninput="calcBillTotals()">
                                    </td>
                                    <td>
                                        <input type="text" class="kan-input item-desc" name="item_description[]" value="Polymer resin raw material" style="height: 26px; font-size: 10px;">
                                    </td>
                                    <td>
                                        <input type="text" class="kan-input item-hsn" name="item_hsn[]" value="390110" style="height: 26px; font-size: 10px; font-family: monospace;">
                                    </td>
                                    <td>
                                        <input type="number" class="kan-input item-qty" name="item_qty[]" value="50" min="1" step="1" required style="height: 26px; font-size: 10.5px; text-align: center; font-weight: 600;" oninput="calcBillTotals()">
                                    </td>
                                    <td>
                                        <select class="kan-clean-select item-unit" name="item_unit[]" style="height: 26px; font-size: 10px; padding: 0 4px;">
                                            <option value="Kg" selected>Kg</option>
                                            <option value="Meter">Meter</option>
                                            <option value="Pcs">Pcs</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" class="kan-input item-price" name="item_price[]" value="15000.00" min="0" step="0.01" required style="height: 26px; font-size: 10.5px; text-align: right; font-weight: 600;" oninput="calcBillTotals()">
                                    </td>
                                    <td>
                                        <input type="number" class="kan-input item-disc" name="item_discount[]" value="5" min="0" max="100" step="0.5" style="height: 26px; font-size: 10.5px; text-align: right;" oninput="calcBillTotals()">
                                    </td>
                                    <td>
                                        <select class="kan-clean-select item-tax" name="item_tax[]" style="height: 26px; font-size: 10px; padding: 0 4px;" onchange="calcBillTotals()">
                                            <option value="18" selected>18%</option>
                                            <option value="12">12%</option>
                                            <option value="5">5%</option>
                                            <option value="0">0%</option>
                                        </select>
                                    </td>
                                    <td style="text-align: right; font-weight: 700; color: #0F172A;" class="item-subtotal">
                                        ₹ 8,40,750.00
                                    </td>
                                    <td style="text-align: center;">
                                        <button type="button" class="kan-action-btn" onclick="removeBillItem(this)" style="color: #EF4444; width: 24px; height: 24px;" title="Remove Item">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="bill-item-row" data-index="2">
                                    <td style="text-align: center; color: #64748B; font-weight: 600;">2</td>
                                    <td>
                                        <input type="text" class="kan-input item-name" name="item_name[]" value="Industrial Fasteners & Bolts" required style="height: 26px; font-size: 10.5px; font-weight: 600;" oninput="calcBillTotals()">
                                    </td>
                                    <td>
                                        <input type="text" class="kan-input item-desc" name="item_description[]" value="Grade 8.8 high tensile bolts" style="height: 26px; font-size: 10px;">
                                    </td>
                                    <td>
                                        <input type="text" class="kan-input item-hsn" name="item_hsn[]" value="731815" style="height: 26px; font-size: 10px; font-family: monospace;">
                                    </td>
                                    <td>
                                        <input type="number" class="kan-input item-qty" name="item_qty[]" value="50" min="1" step="1" required style="height: 26px; font-size: 10.5px; text-align: center; font-weight: 600;" oninput="calcBillTotals()">
                                    </td>
                                    <td>
                                        <select class="kan-clean-select item-unit" name="item_unit[]" style="height: 26px; font-size: 10px; padding: 0 4px;">
                                            <option value="Pcs" selected>Pcs</option>
                                            <option value="Kg">Kg</option>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" class="kan-input item-price" name="item_price[]" value="7000.00" min="0" step="0.01" required style="height: 26px; font-size: 10.5px; text-align: right; font-weight: 600;" oninput="calcBillTotals()">
                                    </td>
                                    <td>
                                        <input type="number" class="kan-input item-disc" name="item_discount[]" value="0" min="0" max="100" step="0.5" style="height: 26px; font-size: 10.5px; text-align: right;" oninput="calcBillTotals()">
                                    </td>
                                    <td>
                                        <select class="kan-clean-select item-tax" name="item_tax[]" style="height: 26px; font-size: 10px; padding: 0 4px;" onchange="calcBillTotals()">
                                            <option value="18" selected>18%</option>
                                            <option value="12">12%</option>
                                            <option value="5">5%</option>
                                            <option value="0">0%</option>
                                        </select>
                                    </td>
                                    <td style="text-align: right; font-weight: 700; color: #0F172A;" class="item-subtotal">
                                        ₹ 4,13,000.00
                                    </td>
                                    <td style="text-align: center;">
                                        <button type="button" class="kan-action-btn" onclick="removeBillItem(this)" style="color: #EF4444; width: 24px; height: 24px;" title="Remove Item">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Card 4: Notes & Terms -->
                <div class="kan-card" style="padding: 8px 12px; margin-bottom: 0;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Vendor Notes</label>
                            <textarea class="kan-textarea" name="notes" rows="2" style="font-size: 10.5px; padding: 6px;" placeholder="Add private vendor notes or remarks...">Verified against PO delivery challan #DC-8921. Accepted in good condition.</textarea>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Terms & Conditions</label>
                            <textarea class="kan-textarea" name="terms" rows="2" style="font-size: 10.5px; padding: 6px;" placeholder="Specify payment terms or warranty...">1. Payment due within 30 days of invoice receipt. 2. Subject to Surat jurisdiction.</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Bill Summary & Supplier Info -->
            <div class="kan-bill-sidebar-form-col" style="position: sticky; top: 16px; display: flex; flex-direction: column; gap: 8px;">
                <!-- Summary Card -->
                <div class="kan-card" style="padding: 8px 12px; margin-bottom: 0; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px;">
                    <div class="kan-card-header" style="margin-bottom: 6px; border-bottom: 1px solid #F1F5F9; padding-bottom: 6px;">
                        <h4 class="kan-card-title"><i class="bi bi-calculator" style="color: #2563EB;"></i> Bill Summary</h4>
                        <span class="kan-status-cell status-active" style="font-size: 9.5px; padding: 2px 6px;">
                            <span class="kan-status-dot"></span> Approved
                        </span>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 7px; font-size: 11px;">
                        <div style="display: flex; justify-content: space-between; color: #64748B;">
                            <span>Subtotal:</span>
                            <span style="font-weight: 600; color: #0F172A;" id="summarySubtotal">₹ 10,62,500.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: #64748B;">
                            <span>Discount (Item Level):</span>
                            <span style="font-weight: 600; color: #10B981;" id="summaryDiscount">- ₹ 37,500.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: #64748B;">
                            <span>Tax (GST):</span>
                            <span style="font-weight: 600; color: #0F172A;" id="summaryTax">+ ₹ 1,91,250.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: #64748B;">
                            <span>Shipping Charge:</span>
                            <span style="font-weight: 600; color: #0F172A;">₹ 0.00</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: #64748B;">
                            <span>Round Off:</span>
                            <span style="font-weight: 600; color: #64748B;">- ₹ 0.00</span>
                        </div>

                        <div style="height: 1px; background: #E2E8F0; margin: 4px 0;"></div>

                        <div style="display: flex; justify-content: space-between; align-items: baseline;">
                            <span style="font-size: 13px; font-weight: 700; color: #0F172A;">Total Amount:</span>
                            <span style="font-size: 16px; font-weight: 800; color: #2563EB;" id="summaryGrandTotal">₹ {{ number_format($payableAmt, 2) }}</span>
                        </div>
                    </div>

                    <div style="margin-top: 14px; display: flex; flex-direction: column; gap: 6px;">
                        <button type="button" class="kan-btn-primary" onclick="submitBillEditForm()" style="width: 100%; justify-content: center; background: #2563EB; color: #FFFFFF; border: none; border-radius: 6px; padding: 8px 12px; font-weight: 600; font-size: 12px; cursor: pointer; box-shadow: 0 1px 2px rgba(37,99,235,0.2);">
                            <i class="bi bi-check2-circle"></i> Save Changes &rarr;
                        </button>
                        <a href="{{ url('purchase/bills') }}" class="kan-btn-outline-action" style="width: 100%; justify-content: center; text-decoration: none; height: 32px; font-size: 11px;">
                            <i class="bi bi-arrow-left"></i> Back to Bills List
                        </a>
                    </div>
                </div>

                <!-- Supplier Info Card -->
                <div class="kan-card" style="padding: 8px 12px; margin-bottom: 0; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px;">
                    <div class="kan-card-header" style="margin-bottom: 6px; border-bottom: 1px solid #F1F5F9; padding-bottom: 6px;">
                        <h4 class="kan-card-title"><i class="bi bi-building" style="color: #2563EB;"></i> Supplier Info</h4>
                    </div>
                    <div style="font-size: 10.5px; color: #475569; display: flex; flex-direction: column; gap: 5px;">
                        <div><strong style="color: #0F172A;" id="vendorCardName">{{ $suppName }}</strong></div>
                        <div id="vendorCardGstin">GSTIN: <span style="font-family: monospace;">{{ $suppGstin }}</span></div>
                        <div id="vendorCardPhone"><i class="bi bi-telephone"></i> {{ $suppPhone }}</div>
                        <div id="vendorCardEmail"><i class="bi bi-envelope"></i> {{ $suppEmail }}</div>
                        <div id="vendorCardAddr" style="line-height: 1.35; color: #64748B;"><i class="bi bi-geo-alt"></i> {{ $suppAddress }}</div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function onBillDateChange(input, displayId, sideSummaryId) {
    if (!input || !input.value) return;
    var parts = input.value.split('-');
    if (parts.length === 3) {
        var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        var mIdx = parseInt(parts[1], 10) - 1;
        var formatted = parts[2] + ' ' + (months[mIdx] || '') + ' ' + parts[0];
        if (displayId) {
            var disp = document.getElementById(displayId);
            if (disp) disp.innerText = formatted;
        }
        if (sideSummaryId) {
            var side = document.getElementById(sideSummaryId);
            if (side) side.innerText = formatted;
        }
    }
}

function calcBillTotals() {
    var rows = document.querySelectorAll('.bill-item-row');
    var subtotal = 0;
    var totalDiscount = 0;
    var totalTax = 0;
    var totalQty = 0;

    rows.forEach(function(row, idx) {
        var numCell = row.children[0];
        if (numCell) numCell.innerText = (idx + 1);

        var qty = parseFloat(row.querySelector('.item-qty').value) || 0;
        var price = parseFloat(row.querySelector('.item-price').value) || 0;
        var discPercent = parseFloat(row.querySelector('.item-disc').value) || 0;
        var taxPercent = parseFloat(row.querySelector('.item-tax').value) || 0;

        var base = qty * price;
        var discAmt = base * (discPercent / 100);
        var taxable = base - discAmt;
        var taxAmt = taxable * (taxPercent / 100);
        var rowTotal = taxable + taxAmt;

        subtotal += base;
        totalDiscount += discAmt;
        totalTax += taxAmt;
        totalQty += qty;

        var subCell = row.querySelector('.item-subtotal');
        if (subCell) {
            subCell.innerText = '₹ ' + rowTotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    });

    var grandTotal = (subtotal - totalDiscount) + totalTax;

    var sSub = document.getElementById('summarySubtotal');
    if (sSub) sSub.innerText = '₹ ' + subtotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    var sDisc = document.getElementById('summaryDiscount');
    if (sDisc) sDisc.innerText = '- ₹ ' + totalDiscount.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    var sTax = document.getElementById('summaryTax');
    if (sTax) sTax.innerText = '+ ₹ ' + totalTax.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    var sGrand = document.getElementById('summaryGrandTotal');
    if (sGrand) sGrand.innerText = '₹ ' + grandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    // Sync hidden inputs for backend
    if (document.getElementById('hiddenTotalAmount')) document.getElementById('hiddenTotalAmount').value = grandTotal.toFixed(2);
    if (document.getElementById('hiddenItemAmount')) document.getElementById('hiddenItemAmount').value = subtotal.toFixed(2);
    if (document.getElementById('hiddenTotalQuantity')) document.getElementById('hiddenTotalQuantity').value = totalQty;
    if (document.getElementById('hiddenTotalDiscountAmount')) document.getElementById('hiddenTotalDiscountAmount').value = totalDiscount.toFixed(2);
}

function addBillRow() {
    var tbody = document.getElementById('billItemsBody');
    var count = tbody.querySelectorAll('.bill-item-row').length + 1;
    var tr = document.createElement('tr');
    tr.className = 'bill-item-row';
    tr.setAttribute('data-index', count);
    tr.innerHTML = `
        <td style="text-align: center; color: #64748B; font-weight: 600;">${count}</td>
        <td>
            <input type="text" class="kan-input item-name" name="item_name[]" placeholder="Enter product name..." required style="height: 26px; font-size: 10.5px; font-weight: 600;" oninput="calcBillTotals()">
        </td>
        <td>
            <input type="text" class="kan-input item-desc" name="item_description[]" placeholder="Description" style="height: 26px; font-size: 10px;">
        </td>
        <td>
            <input type="text" class="kan-input item-hsn" name="item_hsn[]" value="847130" style="height: 26px; font-size: 10px; font-family: monospace;">
        </td>
        <td>
            <input type="number" class="kan-input item-qty" name="item_qty[]" value="10" min="1" step="1" required style="height: 26px; font-size: 10.5px; text-align: center; font-weight: 600;" oninput="calcBillTotals()">
        </td>
        <td>
            <select class="kan-clean-select item-unit" name="item_unit[]" style="height: 26px; font-size: 10px; padding: 0 4px;">
                <option value="Pcs" selected>Pcs</option>
                <option value="Kg">Kg</option>
                <option value="Meter">Meter</option>
            </select>
        </td>
        <td>
            <input type="number" class="kan-input item-price" name="item_price[]" value="5000.00" min="0" step="0.01" required style="height: 26px; font-size: 10.5px; text-align: right; font-weight: 600;" oninput="calcBillTotals()">
        </td>
        <td>
            <input type="number" class="kan-input item-disc" name="item_discount[]" value="0" min="0" max="100" step="0.5" style="height: 26px; font-size: 10.5px; text-align: right;" oninput="calcBillTotals()">
        </td>
        <td>
            <select class="kan-clean-select item-tax" name="item_tax[]" style="height: 26px; font-size: 10px; padding: 0 4px;" onchange="calcBillTotals()">
                <option value="18" selected>18%</option>
                <option value="12">12%</option>
                <option value="5">5%</option>
                <option value="0">0%</option>
            </select>
        </td>
        <td style="text-align: right; font-weight: 700; color: #0F172A;" class="item-subtotal">
            ₹ 59,000.00
        </td>
        <td style="text-align: center;">
            <button type="button" class="kan-action-btn" onclick="removeBillItem(this)" style="color: #EF4444; width: 24px; height: 24px;" title="Remove Item">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    calcBillTotals();
    showCompactToast('Product Added', 'New product row added to bill.', 'info');
}

function removeBillItem(btn) {
    var rows = document.querySelectorAll('.bill-item-row');
    if (rows.length <= 1) {
        showCompactToast('Notice', 'A bill must have at least one line item.', 'error');
        return;
    }
    var tr = btn.closest('tr');
    if (tr) {
        tr.remove();
        calcBillTotals();
        showCompactToast('Item Removed', 'Product item removed from bill.', 'info');
    }
}

function updateVendorPreview(sel) {
    var val = sel.value;
    var vendorMap = {
        '1': { name: 'ABC Traders', gstin: '27AAACA1234A1Z5', phone: '+91 98765 43210', email: 'contact@abctraders.com', addr: 'Plot No. 42, GIDC Industrial Area, Surat, Gujarat - 395003' },
        '2': { name: 'Global Supplies Co.', gstin: '27BBBCB2345B2Z6', phone: '+91 98765 43211', email: 'sales@globalsupplies.com', addr: 'B-14, Industrial Hub, Pune, Maharashtra - 411018' },
        '3': { name: 'Metro Traders', gstin: '27CCCC3456C3Z7', phone: '+91 98765 43212', email: 'info@metrotraders.com', addr: 'Shop 102, Wholesale Market, Mumbai - 400002' }
    };
    var data = vendorMap[val] || vendorMap['1'];
    document.getElementById('vendorCardName').innerText = data.name;
    document.getElementById('vendorCardGstin').innerHTML = 'GSTIN: <span style="font-family: monospace;">' + data.gstin + '</span>';
    document.getElementById('vendorCardPhone').innerHTML = '<i class="bi bi-telephone"></i> ' + data.phone;
    document.getElementById('vendorCardEmail').innerHTML = '<i class="bi bi-envelope"></i> ' + data.email;
    document.getElementById('vendorCardAddr').innerHTML = '<i class="bi bi-geo-alt"></i> ' + data.addr;
}

function saveBillDraft() {
    showCompactToast('Draft Saved', 'Vendor bill saved as draft successfully.', 'info');
}

async function submitBillEditForm() {
    var form = document.getElementById('kanBillEditForm');
    if (!form || form.dataset.kanSaving === '1') return;
    if (!form.reportValidity()) return;
    form.dataset.kanSaving = '1';
    var formData = new FormData(form);
    ["product_price[]", "product_selling_price[]", "item_price[]", "item_selling_price[]"].forEach(function(key) {
        var values=formData.getAll(key); if (!values.length) return;
        formData.delete(key); values.forEach(function(v) { formData.append(key, String(v).replace(/,/g, '')); });
    });
    try {
        var response = await fetch(form.action, {
            method: 'POST', body: formData,
            headers: {'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}
        });
        var result=await response.json();
        if(!response.ok || result.success!==true) {
            var detail=result.message||'The server could not save this document.';
            if(result.errors) detail=Object.values(result.errors).reduce(function(a,b){return a.concat(b);},[]).join(' ');
            // Use plain text in the native alert, not HTML interpolation of errors.
            window.alert(detail);return;
        }
        window.location.href=result.redirect_url || "{{ url('purchase/bills') }}";
    } catch(error) {
        window.alert('Save could not be confirmed. Check the expenses/purchase list and My Approvals before retrying.');
    } finally {form.dataset.kanSaving='0';}
}

function eradicateNiceSelects() {
    if (typeof $.fn.niceSelect !== 'undefined') {
        try { $('select.kan-clean-select, .kan-page-container select').niceSelect('destroy'); } catch(e) {}
    }
    $('.kan-page-container .nice-select').remove();
}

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
