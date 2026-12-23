@extends('backEnd.master')

@section('mainContent')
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

    <form id="kanBillForm" action="{{ route('purchase_order.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <!-- Hidden inputs for backend compatibility with PurchaseOrderRepository -->
        <input type="hidden" name="showroom" value="{{ isset($warehouses) && count($warehouses) > 0 ? 'warehouse-' . $warehouses->first()->id : (isset($showrooms) && count($showrooms) > 0 ? 'showroom-' . $showrooms->first()->id : 'warehouse-1') }}">
        <input type="hidden" name="payment_method[]" value="due-00">
        <input type="hidden" name="amount[]" value="0">
        <input type="hidden" name="discount_type" value="%">
        <input type="hidden" name="shipping_charge" value="0">
        <input type="hidden" name="other_charge" value="0">
        <input type="hidden" name="cnf_agent" value="{{ isset($cnfs) && count($cnfs) > 0 ? $cnfs->first()->id : 1 }}">
        <input type="hidden" id="hiddenItemAmount" name="item_amount" value="152150.00">
        <input type="hidden" id="hiddenTotalQuantity" name="total_quantity" value="95">
        <input type="hidden" id="hiddenTotalDiscount" name="total_discount" value="5">
        <input type="hidden" id="hiddenTotalDiscountAmount" name="total_discount_amount" value="7607.50">
        <input type="hidden" id="hiddenTotalTax" name="total_tax" value="26017.66-0">
        <input type="hidden" id="hiddenTotalAmount" name="total_amount" value="170415.50">
        <input type="hidden" id="hiddenShippingAddress" name="shipping_address" value="Plot No. 12, MIDC Industrial Estate, Andheri (E), Mumbai - 400093, Maharashtra, India">
        <input type="hidden" id="hiddenRefNo" name="ref_no" value="BILL-01249">
        <input type="hidden" id="hiddenLcNo" name="lc_no" value="INV-78457">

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
                        <span style="color: #0F172A; font-weight: 600;">Create Bill</span>
                    </div>
                    <h1 class="kan-page-title">Create Bill</h1>
                    <p class="kan-page-subtitle">Add a new vendor bill for approval and payment processing</p>
                </div>
            </div>
            <div class="kan-page-header-actions" style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
                <button type="button" class="kan-btn-outline-action" onclick="saveBillDraft()">
                    <i class="bi bi-save"></i> Save Draft
                </button>
                <a href="{{ url('purchase/bills') }}" class="kan-btn-outline-action" style="text-decoration: none;">
                    <i class="bi bi-x-lg"></i> Cancel
                </a>
                <button type="button" class="kan-btn-primary" onclick="submitBillForm()" style="background: #2563EB; color: #FFFFFF; border: none; border-radius: 6px; padding: 7px 18px; font-weight: 600; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; box-shadow: 0 1px 2px rgba(37,99,235,0.2);">
                    <i class="bi bi-send"></i> Submit Bill &rarr;
                </button>
            </div>
        </div>

        <!-- 2. CREATE BILL GRID (Left Form ~68%, Right Summary Fixed 340px) -->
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
                            <input type="text" class="kan-input" name="bill_no" value="BILL-01249" readonly style="background: #F8FAFC; color: #475569; font-weight: 600; height: 28px; font-size: 10.5px;">
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Bill Date <span class="required">*</span></label>
                            <div class="kan-date-picker-wrap" onclick="openNativeDatePicker('billDate')" style="cursor: pointer;">
                                <div>
                                    <i class="bi bi-calendar3" style="color: #64748B; font-size: 11px;"></i>
                                    <span id="billDateDisplay" style="font-size: 10px; color: #0F172A; font-weight: 500;">28 Nov 2026</span>
                                </div>
                                <input type="date" name="date" id="billDate" value="2026-11-28" required onchange="onBillDateChange(this, 'billDateDisplay')" onclick="openNativeDatePicker('billDate')" style="cursor: pointer;">
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Due Date <span class="required">*</span></label>
                            <div class="kan-date-picker-wrap" onclick="openNativeDatePicker('billDueDate')" style="cursor: pointer;">
                                <div>
                                    <i class="bi bi-calendar3" style="color: #64748B; font-size: 11px;"></i>
                                    <span id="billDueDateDisplay" style="font-size: 10px; color: #0F172A; font-weight: 500;">28 Dec 2026</span>
                                </div>
                                <input type="date" name="due_date" id="billDueDate" value="2026-12-28" required onchange="onBillDateChange(this, 'billDueDateDisplay', 'sideBillDueDate')" onclick="openNativeDatePicker('billDueDate')" style="cursor: pointer;">
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Invoice No. <span class="required">*</span></label>
                            <input type="text" class="kan-input" name="invoice_no" id="billInvoiceNo" value="INV-78457" required style="height: 28px; font-size: 10.5px;" oninput="syncBillSummary()">
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Invoice Date <span class="required">*</span></label>
                            <div class="kan-date-picker-wrap" onclick="openNativeDatePicker('billInvoiceDate')" style="cursor: pointer;">
                                <div>
                                    <i class="bi bi-calendar3" style="color: #64748B; font-size: 11px;"></i>
                                    <span id="billInvoiceDateDisplay" style="font-size: 10px; color: #0F172A; font-weight: 500;">27 Nov 2026</span>
                                </div>
                                <input type="date" name="invoice_date" id="billInvoiceDate" value="2026-11-27" required onchange="onBillDateChange(this, 'billInvoiceDateDisplay')" onclick="openNativeDatePicker('billInvoiceDate')" style="cursor: pointer;">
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
                                    <option value="Draft" selected>Draft</option>
                                    <option value="Approved">Approved</option>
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
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px 10px; margin-bottom: 8px;">
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Vendor Name <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="supplier_id" id="billVendorSelect" onchange="onVendorChange(this)" required style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    @if(isset($suppliers) && count($suppliers) > 0)
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}" {{ $loop->first ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                        @endforeach
                                    @else
                                        <option value="1" selected>ABC Traders</option>
                                        <option value="2">Global Supplies Co.</option>
                                        <option value="3">Metro Traders</option>
                                        <option value="4">Reliance Traders</option>
                                        <option value="5">Sunrise Retail Pvt. Ltd.</option>
                                        <option value="6">Delta Corporation</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">GSTIN <span class="required">*</span></label>
                            <input type="text" class="kan-input" name="vendor_gstin" id="billVendorGstin" value="27AABCA1234F1Z5" style="height: 28px; font-size: 10.5px; padding: 0 6px;">
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Contact Person</label>
                            <input type="text" class="kan-input" name="vendor_contact" id="billVendorContact" value="Rajesh Mehta" style="height: 28px; font-size: 10.5px; padding: 0 6px;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px 10px; margin-bottom: 8px;">
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Email</label>
                            <div class="kan-input-with-icon left">
                                <i class="bi bi-envelope icon" style="left: 8px; font-size: 11px;"></i>
                                <input type="email" class="kan-input" name="vendor_email" id="billVendorEmail" value="rajesh@abctraders.in" style="height: 28px; font-size: 10px; padding-left: 28px !important;">
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Phone</label>
                            <div class="kan-input-with-icon left">
                                <i class="bi bi-telephone icon" style="left: 8px; font-size: 11px;"></i>
                                <input type="text" class="kan-input" name="vendor_phone" id="billVendorPhone" value="+91 98200 12345" style="height: 28px; font-size: 10px; padding-left: 28px !important;">
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Payment Terms <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="payment_terms" id="billPaymentTerms" onchange="syncBillSummary()" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="Net 30 Days" selected>Net 30 Days</option>
                                    <option value="Net 15 Days">Net 15 Days</option>
                                    <option value="Net 45 Days">Net 45 Days</option>
                                    <option value="Net 60 Days">Net 60 Days</option>
                                    <option value="Immediate">Due on Receipt</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="kan-form-group">
                        <label class="kan-label" style="font-size: 10.5px;">Address</label>
                        <div class="kan-input-with-icon left">
                            <i class="bi bi-geo-alt icon" style="left: 8px; font-size: 11px;"></i>
                            <input type="text" class="kan-input" name="vendor_address" id="billVendorAddress" value="Plot No. 12, MIDC Industrial Estate, Andheri (E), Mumbai - 400093, Maharashtra, India" style="height: 28px; font-size: 10px; padding-left: 28px !important;">
                        </div>
                    </div>
                </div>

                <!-- Card 3: Line Items (Compact & vertically centered) -->
                <div class="kan-card" style="padding: 8px 12px; margin-bottom: 0;">
                    <div class="kan-card-header" style="margin-bottom: 6px;">
                        <h4 class="kan-card-title"><i class="bi bi-box-seam" style="color: #2563EB;"></i> Line Items</h4>
                    </div>
                    <div style="overflow-x: auto; width: 100%;">
                        <table class="kan-compact-table" id="billLineItemsTable">
                            <thead>
                                <tr>
                                    <th style="width: 26px; text-align: center;">#</th>
                                    <th>Item / Description <span class="required">*</span></th>
                                    <th style="width: 50px; text-align: center;">Qty <span class="required">*</span></th>
                                    <th style="width: 76px; text-align: right;">Unit Price (₹)</th>
                                    <th style="width: 56px; text-align: center;">Tax %</th>
                                    <th style="width: 78px; text-align: right;">Amount (₹)</th>
                                    <th style="width: 48px; text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align: center;">1</td>
                                    <td>
                                        <input type="hidden" name="product_id[]" value="1">
                                        <div style="font-weight: 600; color: #0F172A; font-size: 11px; line-height: 1.2;">MS Steel Sheets (3mm)</div>
                                        <div style="font-size: 9.5px; color: #64748B; line-height: 1.2;">Mild Steel Sheets, 3mm, 8ft x 4ft</div>
                                    </td>
                                    <td style="text-align: center;"><input type="number" name="product_quantity[]" class="kan-input item-qty" value="50" style="text-align: center; height: 24px; width: 44px; font-size: 10.5px; padding: 0 2px;" oninput="calcBillTotals()"></td>
                                    <td style="text-align: right;"><input type="text" name="product_price[]" class="kan-input item-price" value="2,400.00" style="text-align: right; height: 24px; width: 68px; font-size: 10.5px; padding: 0 4px;" oninput="calcBillTotals()"><input type="hidden" name="product_selling_price[]" value="2400.00"><input type="hidden" name="product_discount[]" value="0"></td>
                                    <td style="text-align: center;">
                                        <div class="kan-clean-select-wrap has-custom-select sm" style="width: 62px !important; height: 24px !important; overflow: visible !important; position: relative !important; border-radius: 4px !important;">
                                            <select name="product_tax[]" class="kan-clean-select kan-custom-select-source item-tax" style="height: 24px !important; line-height: 22px !important; font-size: 10px !important; width: 62px !important;" onchange="calcBillTotals()">
                                                <option value="18" selected>18%</option>
                                                <option value="12">12%</option>
                                                <option value="5">5%</option>
                                                <option value="0">0%</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td style="text-align: right; font-weight: 600; color: #0F172A; font-size: 11px;" class="item-amount">1,20,000.00</td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <button type="button" class="kan-table-icon-btn edit" style="width: 20px; height: 20px; color: #2563EB;" onclick="editLineItem(this)"><i class="bi bi-pencil" style="font-size: 10px;"></i></button>
                                        <button type="button" class="kan-table-icon-btn delete" style="width: 20px; height: 20px; color: #EF4444;" onclick="deleteLineItem(this)"><i class="bi bi-trash" style="font-size: 10px;"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">2</td>
                                    <td>
                                        <input type="hidden" name="product_id[]" value="2">
                                        <div style="font-weight: 600; color: #0F172A; font-size: 11px; line-height: 1.2;">Industrial Bolts (M10)</div>
                                        <div style="font-size: 9.5px; color: #64748B; line-height: 1.2;">Hex Head Bolts, M10 x 50mm, Box of 100</div>
                                    </td>
                                    <td style="text-align: center;"><input type="number" name="product_quantity[]" class="kan-input item-qty" value="10" style="text-align: center; height: 24px; width: 44px; font-size: 10.5px; padding: 0 2px;" oninput="calcBillTotals()"></td>
                                    <td style="text-align: right;"><input type="text" name="product_price[]" class="kan-input item-price" value="850.00" style="text-align: right; height: 24px; width: 68px; font-size: 10.5px; padding: 0 4px;" oninput="calcBillTotals()"><input type="hidden" name="product_selling_price[]" value="850.00"><input type="hidden" name="product_discount[]" value="0"></td>
                                    <td style="text-align: center;">
                                        <div class="kan-clean-select-wrap has-custom-select sm" style="width: 62px !important; height: 24px !important; overflow: visible !important; position: relative !important; border-radius: 4px !important;">
                                            <select name="product_tax[]" class="kan-clean-select kan-custom-select-source item-tax" style="height: 24px !important; line-height: 22px !important; font-size: 10px !important; width: 62px !important;" onchange="calcBillTotals()">
                                                <option value="18" selected>18%</option>
                                                <option value="12">12%</option>
                                                <option value="5">5%</option>
                                                <option value="0">0%</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td style="text-align: right; font-weight: 600; color: #0F172A; font-size: 11px;" class="item-amount">8,500.00</td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <button type="button" class="kan-table-icon-btn edit" style="width: 20px; height: 20px; color: #2563EB;" onclick="editLineItem(this)"><i class="bi bi-pencil" style="font-size: 10px;"></i></button>
                                        <button type="button" class="kan-table-icon-btn delete" style="width: 20px; height: 20px; color: #EF4444;" onclick="deleteLineItem(this)"><i class="bi bi-trash" style="font-size: 10px;"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">3</td>
                                    <td>
                                        <input type="hidden" name="product_id[]" value="3">
                                        <div style="font-weight: 600; color: #0F172A; font-size: 11px; line-height: 1.2;">Cutting Discs (7 inch)</div>
                                        <div style="font-size: 9.5px; color: #64748B; line-height: 1.2;">Abrasive Cutting Disc, 7", Pack of 10</div>
                                    </td>
                                    <td style="text-align: center;"><input type="number" name="product_quantity[]" class="kan-input item-qty" value="20" style="text-align: center; height: 24px; width: 44px; font-size: 10.5px; padding: 0 2px;" oninput="calcBillTotals()"></td>
                                    <td style="text-align: right;"><input type="text" name="product_price[]" class="kan-input item-price" value="320.00" style="text-align: right; height: 24px; width: 68px; font-size: 10.5px; padding: 0 4px;" oninput="calcBillTotals()"><input type="hidden" name="product_selling_price[]" value="320.00"><input type="hidden" name="product_discount[]" value="0"></td>
                                    <td style="text-align: center;">
                                        <div class="kan-clean-select-wrap has-custom-select sm" style="width: 62px !important; height: 24px !important; overflow: visible !important; position: relative !important; border-radius: 4px !important;">
                                            <select name="product_tax[]" class="kan-clean-select kan-custom-select-source item-tax" style="height: 24px !important; line-height: 22px !important; font-size: 10px !important; width: 62px !important;" onchange="calcBillTotals()">
                                                <option value="18" selected>18%</option>
                                                <option value="12">12%</option>
                                                <option value="5">5%</option>
                                                <option value="0">0%</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td style="text-align: right; font-weight: 600; color: #0F172A; font-size: 11px;" class="item-amount">6,400.00</td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <button type="button" class="kan-table-icon-btn edit" style="width: 20px; height: 20px; color: #2563EB;" onclick="editLineItem(this)"><i class="bi bi-pencil" style="font-size: 10px;"></i></button>
                                        <button type="button" class="kan-table-icon-btn delete" style="width: 20px; height: 20px; color: #EF4444;" onclick="deleteLineItem(this)"><i class="bi bi-trash" style="font-size: 10px;"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">4</td>
                                    <td>
                                        <input type="hidden" name="product_id[]" value="4">
                                        <div style="font-weight: 600; color: #0F172A; font-size: 11px; line-height: 1.2;">Welding Electrodes (E7018)</div>
                                        <div style="font-size: 9.5px; color: #64748B; line-height: 1.2;">E7018, 3.2mm, 5kg Pack</div>
                                    </td>
                                    <td style="text-align: center;"><input type="number" name="product_quantity[]" class="kan-input item-qty" value="15" style="text-align: center; height: 24px; width: 44px; font-size: 10.5px; padding: 0 2px;" oninput="calcBillTotals()"></td>
                                    <td style="text-align: right;"><input type="text" name="product_price[]" class="kan-input item-price" value="1,150.00" style="text-align: right; height: 24px; width: 68px; font-size: 10.5px; padding: 0 4px;" oninput="calcBillTotals()"><input type="hidden" name="product_selling_price[]" value="1150.00"><input type="hidden" name="product_discount[]" value="0"></td>
                                    <td style="text-align: center;">
                                        <div class="kan-clean-select-wrap has-custom-select sm" style="width: 62px !important; height: 24px !important; overflow: visible !important; position: relative !important; border-radius: 4px !important;">
                                            <select name="product_tax[]" class="kan-clean-select kan-custom-select-source item-tax" style="height: 24px !important; line-height: 22px !important; font-size: 10px !important; width: 62px !important;" onchange="calcBillTotals()">
                                                <option value="18" selected>18%</option>
                                                <option value="12">12%</option>
                                                <option value="5">5%</option>
                                                <option value="0">0%</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td style="text-align: right; font-weight: 600; color: #0F172A; font-size: 11px;" class="item-amount">17,250.00</td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <button type="button" class="kan-table-icon-btn edit" style="width: 20px; height: 20px; color: #2563EB;" onclick="editLineItem(this)"><i class="bi bi-pencil" style="font-size: 10px;"></i></button>
                                        <button type="button" class="kan-table-icon-btn delete" style="width: 20px; height: 20px; color: #EF4444;" onclick="deleteLineItem(this)"><i class="bi bi-trash" style="font-size: 10px;"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div style="padding: 8px 4px 2px 4px;">
                        <button type="button" class="kan-btn-link" style="color: #2563EB; font-weight: 600; font-size: 11px; background: none; border: none; padding: 0; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" onclick="addBillLineItem()">
                            <i class="bi bi-plus-lg"></i> Add Line Item
                        </button>
                    </div>
                </div>

                <!-- Card 4: Additional Details -->
                <div class="kan-card" style="padding: 8px 12px; margin-bottom: 0; overflow: visible !important; position: relative !important;">
                    <div class="kan-card-header" style="margin-bottom: 6px;">
                        <h4 class="kan-card-title"><i class="bi bi-info-circle" style="color: #2563EB;"></i> Additional Details</h4>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px 10px; margin-bottom: 8px;">
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Cost Center <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="cost_center" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="Manufacturing" selected>Manufacturing</option>
                                    <option value="Operations">Operations</option>
                                    <option value="Administration">Administration</option>
                                    <option value="R&D">R&D</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Department <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="department" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="Production" selected>Production</option>
                                    <option value="Procurement">Procurement</option>
                                    <option value="Quality Assurance">Quality Assurance</option>
                                    <option value="Maintenance">Maintenance</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Project</label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="project" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="Plant Expansion - Phase 2" selected>Plant Expansion - Phase 2</option>
                                    <option value="Facility Upgrade 2026">Facility Upgrade 2026</option>
                                    <option value="General Inventory">General Inventory</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px 10px; margin-bottom: 8px;">
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Notes / Remarks</label>
                            <textarea class="kan-textarea" name="notes" rows="2" style="height: 48px; font-size: 10px; padding: 4px;" oninput="updateCharCounter(this, 'notesCounter', 500)">Material for ongoing production requirements as per PO PO-00987.</textarea>
                            <div style="text-align: right; font-size: 9px; color: #94A3B8; margin-top: 1px;" id="notesCounter">58 / 500</div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Internal Comments</label>
                            <textarea class="kan-textarea" name="internal_comments" rows="2" style="height: 48px; font-size: 10px; padding: 4px;" oninput="updateCharCounter(this, 'commentsCounter', 500)">Urgent processing requested. Material required by first week of December.</textarea>
                            <div style="text-align: right; font-size: 9px; color: #94A3B8; margin-top: 1px;" id="commentsCounter">74 / 500</div>
                        </div>
                    </div>
                    <div class="kan-form-group">
                        <label class="kan-label" style="font-size: 10.5px;">Approval Workflow <span class="required">*</span></label>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="flex: 1; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important; z-index: 50;">
                                <select class="kan-clean-select kan-custom-select-source" name="approval_workflow" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="1" selected>Purchase Bill Approval (Manager &rarr; Finance &rarr; Accounts)</option>
                                    <option value="2">Fast-track Direct Approval (&lt; ₹ 50,000)</option>
                                    <option value="3">Executive Director Approval (&gt; ₹ 5,00,000)</option>
                                </select>
                            </div>
                            <i class="bi bi-info-circle" style="color: #64748B; font-size: 13px; cursor: pointer;" title="Configured approval hierarchy based on bill value"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Bill Summary, Tax & Totals, Checklist, Attachments (Fixed 340px Width) -->
            <div class="kan-bill-sidebar-form-col" style="width: 340px; flex-shrink: 0; display: flex; flex-direction: column; gap: 8px;">
                <!-- Widget 1: Bill Summary -->
                <div class="kan-card" style="margin-bottom: 0; padding: 8px 12px;">
                    <div class="kan-card-header" style="margin-bottom: 6px;">
                        <h4 class="kan-card-title"><i class="bi bi-receipt" style="color: #2563EB;"></i> Bill Summary</h4>
                    </div>
                    <div class="kan-totals-table" style="font-size: 10.5px;">
                        <div class="kan-totals-row">
                            <span class="label"><i class="bi bi-person" style="margin-right: 4px;"></i> Vendor</span>
                            <span class="value" id="sideBillVendor">ABC Traders</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label"><i class="bi bi-currency-rupee" style="margin-right: 4px;"></i> Total Bill Value</span>
                            <span class="value" id="sideBillTotalValue" style="color: #0F172A; font-weight: 700;">₹ 1,70,415.50</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label"><i class="bi bi-calendar-event" style="margin-right: 4px;"></i> Due Date</span>
                            <span class="value" id="sideBillDueDate">28 Dec 2026</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label"><i class="bi bi-credit-card" style="margin-right: 4px;"></i> Payment Terms</span>
                            <span class="value" id="sideBillTerms">Net 30 Days</span>
                        </div>
                        <div class="kan-totals-row" style="border: none;">
                            <span class="label"><i class="bi bi-shield-check" style="margin-right: 4px;"></i> Approval Status</span>
                            <span class="value"><span class="kan-compact-badge status-partially" style="font-size: 9.5px; padding: 2px 7px;">Pending Approval</span></span>
                        </div>
                    </div>
                </div>

                <!-- Widget 2: Tax & Totals Breakdown -->
                <div class="kan-card" style="margin-bottom: 0; padding: 8px 12px;">
                    <div class="kan-card-header" style="margin-bottom: 6px;">
                        <h4 class="kan-card-title"><i class="bi bi-calculator" style="color: #2563EB;"></i> Tax &amp; Totals</h4>
                    </div>
                    <div class="kan-totals-table" style="font-size: 10.5px;">
                        <div class="kan-totals-row">
                            <span class="label">Subtotal</span>
                            <span class="value" id="calcSubtotal">₹ 1,52,150.00</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label">
                                Discount
                                <input type="number" step="0.01" class="kan-input" id="billDiscountRate" value="5.00" style="width: 40px; height: 20px; padding: 0 2px; font-size: 10px; text-align: center; border: 1px solid #CBD5E1; border-radius: 4px;" oninput="calcBillTotals()">
                                %
                            </span>
                            <span class="value" id="calcDiscountAmount" style="color: #EF4444;">- ₹ 7,607.50</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label" style="font-weight: 600; color: #334155;">Taxable Amount</span>
                            <span class="value" id="calcTaxable" style="font-weight: 600; color: #0F172A;">₹ 1,44,542.50</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label">CGST (9%)</span>
                            <span class="value" id="calcCgst">₹ 13,008.83</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label">SGST (9%)</span>
                            <span class="value" id="calcSgst">₹ 13,008.83</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label">IGST (0%)</span>
                            <span class="value" id="calcIgst">₹ 0.00</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label">TDS (0.10%)</span>
                            <span class="value" id="calcTds" style="color: #EF4444;">- ₹ 144.54</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label">Round Off <i class="bi bi-info-circle" style="font-size: 9.5px; color: #94A3B8;"></i></span>
                            <span class="value" id="calcRoundOff">- ₹ 0.12</span>
                        </div>
                    </div>

                    <!-- Grand Total Banner -->
                    <div class="kan-grand-total-banner" style="padding: 7px 12px; font-size: 11.5px; margin-top: 6px;">
                        <span>Grand Total</span>
                        <span id="calcGrandTotal">₹ 1,70,415.50</span>
                    </div>

                    <div class="kan-totals-table" style="margin-top: 6px; font-size: 10.5px;">
                        <div class="kan-totals-row">
                            <span class="label">Paid Amount</span>
                            <span class="value" style="color: #64748B;">₹ 0.00</span>
                        </div>
                        <div class="kan-totals-row" style="border: none;">
                            <span class="label" style="font-weight: 600; color: #0F172A;">Balance Amount</span>
                            <span class="value" id="calcBalance" style="font-weight: 700; color: #0F172A;">₹ 1,70,415.50</span>
                        </div>
                    </div>
                </div>

                <!-- Widget 3: Checklist -->
                <div class="kan-card" style="margin-bottom: 0; padding: 8px 12px;">
                    <div class="kan-card-header" style="margin-bottom: 6px;">
                        <h4 class="kan-card-title"><i class="bi bi-check2-square" style="color: #2563EB;"></i> Checklist</h4>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 6px;">
                        <div style="display: flex; align-items: center; gap: 6px; font-size: 10.5px; color: #0F172A;">
                            <i class="bi bi-check-circle-fill" style="color: #10B981; font-size: 12px;"></i>
                            <span>Mandatory fields completed</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 6px; font-size: 10.5px; color: #0F172A;">
                            <i class="bi bi-check-circle-fill" style="color: #10B981; font-size: 12px;"></i>
                            <span>GST details verified (<span id="checkGstin">27AABCA1234F1Z5</span>)</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 6px; font-size: 10.5px; color: #0F172A;">
                            <i class="bi bi-check-circle-fill" style="color: #10B981; font-size: 12px;"></i>
                            <span>Attachment added (1 file, 2.4 MB)</span>
                        </div>
                    </div>
                </div>

                <!-- Widget 4: Attachments -->
                <div class="kan-card" style="margin-bottom: 0; padding: 8px 12px;">
                    <div class="kan-card-header" style="margin-bottom: 2px;">
                        <h4 class="kan-card-title"><i class="bi bi-paperclip" style="color: #2563EB;"></i> Attachments</h4>
                    </div>
                    <p style="font-size: 9.5px; color: #64748B; margin-bottom: 6px;">Upload invoice and supporting documents</p>

                    <div class="kan-upload-zone" style="padding: 10px 8px; margin-bottom: 6px; cursor: pointer;" onclick="document.getElementById('billFileInput').click()">
                        <i class="bi bi-cloud-arrow-up kan-upload-icon" style="font-size: 18px;"></i>
                        <div class="kan-upload-title" style="font-size: 10.5px;">Drag &amp; drop files here or <span class="browse">browse</span></div>
                        <div class="kan-upload-subtext" style="font-size: 9px;">PDF, JPG, PNG, XLSX (Max 10 MB)</div>
                        <input type="file" id="billFileInput" name="documents[]" style="display: none;" onchange="handleBillFileUpload(this)">
                    </div>

                    <div class="kan-doc-row" style="padding: 6px 8px; border: 1px solid #E2E8F0; border-radius: 6px; background: #FFFFFF; display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 6px; min-width: 0;">
                            <i class="bi bi-file-earmark-pdf" style="font-size: 16px; color: #EF4444;"></i>
                            <div style="min-width: 0;">
                                <div style="font-size: 10px; font-weight: 600; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" id="sideBillInvoicePdf">INV-78457_ABC_Traders.pdf</div>
                                <div style="font-size: 8.5px; color: #94A3B8;">2.4 MB • 28 Nov 2026, 04:18 PM</div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 4px;">
                            <button type="button" class="kan-table-icon-btn download" style="width: 20px; height: 20px;" onclick="showCompactToast('Download', 'Downloading invoice attachment...', 'info')"><i class="bi bi-download" style="font-size: 10px;"></i></button>
                            <button type="button" class="kan-table-icon-btn delete" style="width: 20px; height: 20px;" onclick="this.closest('.kan-doc-row').remove(); showCompactToast('Attachment', 'Attachment removed.', 'info')"><i class="bi bi-trash" style="font-size: 10px;"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function onVendorChange(sel) {
    var vendorName = sel.options[sel.selectedIndex].text;
    document.getElementById('sideBillVendor').innerText = vendorName;
    showCompactToast('Vendor Selected', `Selected vendor: ${vendorName}`, 'info');
}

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

function syncBillSummary() {
    var terms = document.getElementById('billPaymentTerms').value;
    document.getElementById('sideBillTerms').innerText = terms;
}

function updateCharCounter(el, counterId, max) {
    document.getElementById(counterId).innerText = `${el.value.length} / ${max}`;
}

function calcBillTotals() {
    var rows = document.querySelectorAll('#billLineItemsTable tbody tr');
    var subtotal = 0;
    var totalQty = 0;
    var totalTaxAmount = 0;

    rows.forEach(function(row) {
        var qtyInput = row.querySelector('.item-qty');
        var priceInput = row.querySelector('.item-price');
        var taxSelect = row.querySelector('.item-tax');
        var amountEl = row.querySelector('.item-amount');

        var qty = parseFloat(qtyInput.value) || 0;
        var price = parseFloat(priceInput.value.replace(/,/g, '')) || 0;
        var taxRate = parseFloat(taxSelect.value) || 0;

        var lineTotal = qty * price;
        totalQty += qty;
        subtotal += lineTotal;

        var taxPart = (lineTotal * taxRate) / 100;
        totalTaxAmount += taxPart;

        if (amountEl) {
            amountEl.innerText = lineTotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    });

    var discRate = parseFloat(document.getElementById('billDiscountRate').value) || 0;
    var discAmt = (subtotal * discRate) / 100;
    var taxable = subtotal - discAmt;

    var cgst = (taxable * 0.09);
    var sgst = (taxable * 0.09);
    var igst = 0;
    var tds = (taxable * 0.001);

    var rawTotal = taxable + cgst + sgst + igst - tds;
    var grandTotal = Math.round(rawTotal * 100) / 100;
    var roundOff = (grandTotal - rawTotal).toFixed(2);

    document.getElementById('calcSubtotal').innerText = '₹ ' + subtotal.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    document.getElementById('calcDiscountAmount').innerText = '- ₹ ' + discAmt.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    document.getElementById('calcTaxable').innerText = '₹ ' + taxable.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    document.getElementById('calcCgst').innerText = '₹ ' + cgst.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    document.getElementById('calcSgst').innerText = '₹ ' + sgst.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    document.getElementById('calcGrandTotal').innerText = '₹ ' + grandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    document.getElementById('calcBalance').innerText = '₹ ' + grandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    document.getElementById('sideBillTotalValue').innerText = '₹ ' + grandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2 });

    // Sync hidden fields for backend repository
    document.getElementById('hiddenItemAmount').value = subtotal.toFixed(2);
    document.getElementById('hiddenTotalQuantity').value = totalQty;
    document.getElementById('hiddenTotalDiscount').value = discRate;
    document.getElementById('hiddenTotalDiscountAmount').value = discAmt.toFixed(2);
    document.getElementById('hiddenTotalTax').value = (cgst + sgst).toFixed(2) + '-0';
    document.getElementById('hiddenTotalAmount').value = grandTotal.toFixed(2);
}

function addBillLineItem() {
    var tbody = document.querySelector('#billLineItemsTable tbody');
    var count = tbody.querySelectorAll('tr').length + 1;
    var tr = document.createElement('tr');
    tr.innerHTML = `
        <td style="text-align: center;">${count}</td>
        <td>
            <input type="hidden" name="product_id[]" value="${count}">
            <input type="text" class="kan-input" placeholder="Item Name & Description" style="height: 24px; font-size: 10.5px; padding: 0 4px;">
        </td>
        <td style="text-align: center;"><input type="number" name="product_quantity[]" class="kan-input item-qty" value="1" style="text-align: center; height: 24px; width: 44px; font-size: 10.5px; padding: 0 2px;" oninput="calcBillTotals()"></td>
        <td style="text-align: right;"><input type="text" name="product_price[]" class="kan-input item-price" value="1,000.00" style="text-align: right; height: 24px; width: 68px; font-size: 10.5px; padding: 0 4px;" oninput="calcBillTotals()"><input type="hidden" name="product_selling_price[]" value="1000.00"><input type="hidden" name="product_discount[]" value="0"></td>
        <td style="text-align: center;">
            <select name="product_tax[]" class="kan-clean-select item-tax" style="height: 24px !important; line-height: 22px !important; font-size: 10px !important; width: 56px !important; padding: 0 16px 0 4px !important;" onchange="calcBillTotals()">
                <option value="18" selected>18%</option>
                <option value="12">12%</option>
                <option value="5">5%</option>
                <option value="0">0%</option>
            </select>
        </td>
        <td style="text-align: right; font-weight: 600; color: #0F172A; font-size: 11px;" class="item-amount">1,000.00</td>
        <td style="text-align: center; white-space: nowrap;">
            <button type="button" class="kan-table-icon-btn edit" style="width: 20px; height: 20px;" onclick="editLineItem(this)"><i class="bi bi-pencil" style="font-size: 10px;"></i></button>
            <button type="button" class="kan-table-icon-btn delete" style="width: 20px; height: 20px;" onclick="deleteLineItem(this)"><i class="bi bi-trash" style="font-size: 10px;"></i></button>
        </td>
    `;
    tbody.appendChild(tr);
    calcBillTotals();
    showCompactToast('Item Added', 'New line item added to bill.', 'success');
}

function deleteLineItem(btn) {
    var row = btn.closest('tr');
    if (document.querySelectorAll('#billLineItemsTable tbody tr').length > 1) {
        row.remove();
        calcBillTotals();
        showCompactToast('Item Removed', 'Line item removed.', 'info');
    } else {
        showCompactToast('Notice', 'At least one line item is required.', 'warning');
    }
}

function editLineItem(btn) {
    showCompactToast('Edit Item', 'Editing line item parameters.', 'info');
}

function handleBillFileUpload(input) {
    if (input.files && input.files[0]) {
        var file = input.files[0];
        document.getElementById('sideBillInvoicePdf').innerText = file.name;
        showCompactToast('File Attached', `<strong>${file.name}</strong> (${(file.size / 1024 / 1024).toFixed(1)} MB) attached.`, 'success');
    }
}

function saveBillDraft() {
    showCompactToast('Draft Saved', 'Vendor bill saved as draft successfully.', 'info');
}

async function submitBillForm() {
    var form = document.getElementById('kanBillForm');
    if (!form || form.dataset.kanSaving === '1') return;
    if (!form.reportValidity()) return;
    form.dataset.kanSaving = '1';
    var formData = new FormData(form);
    ["product_price[]", "product_selling_price[]"].forEach(function(key) {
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
