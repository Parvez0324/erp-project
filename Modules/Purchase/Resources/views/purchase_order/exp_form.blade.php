@extends('backEnd.master')

@section('mainContent')
@php
    $isEdit = isset($expense) && $expense;
    $modeVal = $isEdit ? ($expMeta['mode'] ?? 'expense') : 'expense';
    $dateVal = $isEdit ? \Carbon\Carbon::parse($expense->date)->format('Y-m-d') : date('Y-m-d');
    $accountVal = $isEdit ? ($expMeta['expense_account'] ?? '') : '';
    $isItemizedVal = $isEdit ? !empty($expMeta['is_itemized']) : false;
    $itemsVal = ($isEdit && is_array($expMeta['items'] ?? null)) ? $expMeta['items'] : [];
    $currencyVal = $isEdit ? ($expMeta['currency'] ?? 'INR') : 'INR';
    $amountRaw = $isEdit ? (($expMeta['amount_is'] ?? 'Tax Exclusive') === 'Tax Inclusive' ? $expense->payable_amount : $expense->amount) : '';
    $amountVal = $isEdit ? number_format((float) $amountRaw, 2, '.', '') : '';
    $paidThroughVal = $isEdit ? ($expMeta['paid_through'] ?? 'Kan Infocom') : 'Kan Infocom';
    $expenseTypeVal = $isEdit ? ($expMeta['expense_type'] ?? 'Services') : 'Services';
    $hsnSacVal = $isEdit ? ($expMeta['hsn_sac'] ?? '') : '';
    $supplierIdVal = $isEdit ? (int) $expense->supplier_id : 0;
    $gstTreatmentVal = $isEdit ? ($expMeta['gst_treatment'] ?? 'Registered Business - Regular') : 'Registered Business - Regular';
    $sourceStateVal = $isEdit ? ($expMeta['source_of_supply'] ?? '') : '';
    $destStateVal = $isEdit ? ($expMeta['destination_of_supply'] ?? '[MH] - Maharashtra') : '[MH] - Maharashtra';
    $reverseChargeVal = $isEdit ? !empty($expMeta['reverse_charge']) : false;
    $taxLabelVal = $isEdit ? ($expMeta['tax_label'] ?? '') : '';
    $taxRateVal = $isEdit ? (float) ($expMeta['tax_rate'] ?? 0) : 0;
    $amountIsVal = $isEdit ? ($expMeta['amount_is'] ?? 'Tax Exclusive') : 'Tax Exclusive';
    $invoiceNoVal = $isEdit ? ($expense->invoice_no ?? '') : '';
    $notesVal = $isEdit ? ($expense->notes ?? '') : '';
    $customerIdVal = $isEdit ? (int) ($expMeta['customer_id'] ?? 0) : 0;
    $tagsVal = ($isEdit && is_array($expMeta['reporting_tags'] ?? null)) ? $expMeta['reporting_tags'] : [];
    $attachmentsVal = ($isEdit && is_array($expMeta['attachments'] ?? null)) ? $expMeta['attachments'] : [];
    $mileageDistVal = $isEdit ? ($expMeta['mileage_distance'] ?? '') : '';
    $mileageRateVal = $isEdit ? ($expMeta['mileage_rate'] ?? '10') : '10';
    $mileageVehicleVal = $isEdit ? ($expMeta['mileage_vehicle'] ?? 'Car') : 'Car';

    $indianStates = [
        '[AN] - Andaman and Nicobar Islands', '[AP] - Andhra Pradesh', '[AR] - Arunachal Pradesh',
        '[AS] - Assam', '[BR] - Bihar', '[CH] - Chandigarh', '[CG] - Chhattisgarh',
        '[DD] - Dadra and Nagar Haveli and Daman and Diu', '[DL] - Delhi', '[GA] - Goa',
        '[GJ] - Gujarat', '[HR] - Haryana', '[HP] - Himachal Pradesh', '[JK] - Jammu and Kashmir',
        '[JH] - Jharkhand', '[KA] - Karnataka', '[KL] - Kerala', '[LA] - Ladakh',
        '[LD] - Lakshadweep', '[MP] - Madhya Pradesh', '[MH] - Maharashtra', '[MN] - Manipur',
        '[ML] - Meghalaya', '[MZ] - Mizoram', '[NL] - Nagaland', '[OD] - Odisha',
        '[PY] - Puducherry', '[PB] - Punjab', '[RJ] - Rajasthan', '[SK] - Sikkim',
        '[TN] - Tamil Nadu', '[TS] - Telangana', '[TR] - Tripura', '[UP] - Uttar Pradesh',
        '[UK] - Uttarakhand', '[WB] - West Bengal',
    ];

    $paidThroughOptions = [
        'Kan Infocom', 'Petty Cash', 'Undeposited Funds', 'HDFC Bank',
        'ICICI Bank', 'Axis Bank', 'SBI', 'Credit Card',
    ];

    $gstTreatments = [
        'Registered Business - Regular',
        'Registered Business - Composition',
        'Unregistered Business',
        'Overseas',
        'Special Economic Zone',
        'Deemed Export',
    ];

    $suppliersMap = $suppliers->mapWithKeys(function ($s) {
        return [$s->id => ['id' => $s->id, 'name' => $s->name, 'gstin' => $s->tax_number ?: '']];
    });
@endphp

<style>
.kan-exp-page { padding: 10px 18px 18px 18px; }
.kan-exp-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; flex-wrap: wrap; }
.kan-exp-header-left { display: flex; align-items: center; gap: 10px; }
.kan-exp-back-btn { width: 32px; height: 32px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #334155 !important; display: inline-flex; align-items: center; justify-content: center; text-decoration: none !important; font-size: 14px; }
.kan-exp-title { font-size: 18px !important; font-weight: 700 !important; color: #0F172A !important; margin: 0 !important; line-height: 1.2 !important; }
.kan-exp-subtitle { font-size: 11.5px; color: #64748B; margin: 2px 0 0 0; }
.kan-exp-header-actions { display: flex; align-items: center; gap: 8px; }
.kan-exp-btn-outline { height: 34px; padding: 0 13px; border-radius: 8px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #1E293B; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; text-decoration: none !important; }
.kan-exp-btn-primary { height: 34px; padding: 0 15px; border-radius: 8px; border: none; background: #2563EB; color: #FFFFFF; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; box-shadow: 0 1px 3px rgba(37, 99, 235, 0.25); }
.kan-exp-btn-primary:hover { background: #1D4ED8; }

.kan-exp-tabs { display: inline-flex; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 9px; padding: 3px; gap: 4px; margin-bottom: 10px; }
.kan-exp-tab { border: none; background: transparent; padding: 6px 14px; border-radius: 6px; font-size: 12px; font-weight: 600; color: #475569; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; }
.kan-exp-tab.active { background: #2563EB; color: #FFFFFF; }

.kan-exp-grid-main { display: grid; grid-template-columns: minmax(0, 1.85fr) minmax(260px, 0.9fr); gap: 10px; align-items: start; }
@media (max-width: 920px) { .kan-exp-grid-main { grid-template-columns: 1fr; } }
.kan-exp-col { display: flex; flex-direction: column; gap: 10px; min-width: 0; }
.kan-exp-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 12px 14px; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03); }
.kan-exp-card-title { font-size: 13.5px !important; font-weight: 700 !important; color: #0F172A !important; margin: 0 0 10px 0 !important; display: flex; align-items: center; gap: 6px; }
.kan-exp-row-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 12px; }
.kan-exp-row-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px 12px; }
@media (max-width: 680px) { .kan-exp-row-2, .kan-exp-row-3 { grid-template-columns: 1fr; } }
.kan-exp-field { display: flex; flex-direction: column; gap: 4px; min-width: 0; }
.kan-exp-label { font-size: 11px; font-weight: 600; color: #475569; margin: 0; display: flex; align-items: center; justify-content: space-between; }
.kan-exp-label .req { color: #EF4444; }
.kan-exp-control { width: 100%; height: 34px !important; border: 1px solid #CBD5E1 !important; border-radius: 7px !important; background: #FFFFFF !important; padding: 0 10px !important; font-size: 11.5px !important; font-weight: 500; color: #0F172A !important; outline: none; box-sizing: border-box; }
.kan-exp-textarea { width: 100%; min-height: 62px; border: 1px solid #CBD5E1; border-radius: 7px; padding: 7px 10px; font-size: 11.5px; color: #0F172A; resize: vertical; outline: none; box-sizing: border-box; font-family: inherit; }
.kan-exp-radios { display: flex; align-items: center; gap: 16px; height: 34px; }
.kan-exp-radios label { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 500; color: #1E293B; cursor: pointer; margin: 0; }
.kan-exp-amount-wrap { display: flex; border: 1px solid #CBD5E1; border-radius: 7px; height: 34px; background: #FFFFFF; overflow: visible; position: relative; }
.kan-exp-curr-wrap { width: 78px; flex-shrink: 0; position: relative; }
.kan-exp-curr-wrap .kan-select-btn { height: 32px !important; min-height: 32px !important; border: none !important; border-right: 1px solid #E2E8F0 !important; border-radius: 6px 0 0 6px !important; background: #F8FAFC !important; font-size: 11.5px !important; padding: 0 7px !important; }
.kan-exp-amount-input { flex: 1; border: none !important; outline: none !important; padding: 0 10px !important; font-size: 12px !important; font-weight: 600; color: #0F172A; background: transparent !important; text-align: right; min-width: 0; }

.kan-exp-page .kan-select-wrap { width: 100%; }
.kan-exp-page .kan-select-btn { height: 34px !important; min-height: 34px !important; max-height: 34px !important; display: flex !important; align-items: center !important; border-radius: 7px !important; border: 1px solid #CBD5E1 !important; background: #FFFFFF !important; font-size: 11.5px !important; font-weight: 500 !important; color: #0F172A !important; padding: 0 10px !important; box-sizing: border-box !important; }
.kan-exp-page .has-right-link { position: relative; }
.kan-exp-page .has-right-link .kan-select-btn-text { padding-right: 24px !important; }
.kan-exp-ext-link { position: absolute; right: 24px; top: 50%; transform: translateY(-50%); z-index: 4; color: #2563EB !important; font-size: 11px; }

.kan-exp-dropzone { border: 1.5px dashed #CBD5E1; border-radius: 10px; padding: 18px 14px; text-align: center; background: #F8FAFC; cursor: pointer; transition: all 0.15s; }
.kan-exp-dropzone.dragover { border-color: #2563EB; background: #EFF6FF; }
.kan-exp-file-list { display: flex; flex-direction: column; gap: 6px; margin-top: 10px; }
.kan-exp-file-item { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 6px 9px; border: 1px solid #E2E8F0; border-radius: 7px; background: #FFFFFF; font-size: 11px; }
.kan-exp-file-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; flex: 1; color: #1E293B; font-weight: 500; }
.kan-exp-icon-btn { width: 26px; height: 26px; border: 1px solid #E2E8F0; border-radius: 6px; background: #FFFFFF; color: #2563EB; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; font-size: 12px; }
.kan-exp-icon-btn.del { color: #EF4444; }
.kan-exp-icon-btn:hover { background: #F1F5F9; }

.kan-exp-tags-box { display: flex; flex-wrap: wrap; align-items: center; gap: 5px; min-height: 34px; border: 1px solid #CBD5E1; border-radius: 7px; padding: 4px 8px; background: #FFFFFF; }
.kan-exp-tag-chip { display: inline-flex; align-items: center; gap: 4px; background: #EFF6FF; color: #1D4ED8; font-size: 11px; font-weight: 600; padding: 2px 7px; border-radius: 999px; }
.kan-exp-tag-chip button { border: none; background: transparent; color: #1D4ED8; cursor: pointer; padding: 0; font-size: 12px; line-height: 1; }
.kan-exp-tag-input { border: none !important; outline: none !important; font-size: 11.5px; flex: 1; min-width: 110px; background: transparent !important; padding: 2px 0; }

.kan-exp-sum-row { display: flex; justify-content: space-between; font-size: 12px; color: #475569; padding: 4px 0; }
.kan-exp-sum-row strong { color: #0F172A; }
.kan-exp-sum-total { display: flex; justify-content: space-between; background: #EFF6FF; border-radius: 8px; padding: 10px 12px; color: #1D4ED8; font-size: 14px; font-weight: 700; margin-top: 6px; }
</style>

<div class="kan-exp-page">
    <!-- Header -->
    <div class="kan-exp-header">
        <div class="kan-exp-header-left">
            <a href="{{ route('purchase_expense.index') }}" class="kan-exp-back-btn" title="Back to Expenses">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-exp-title">{{ $isEdit ? 'Edit Expense' : 'Record Expense' }}</h1>
                <p class="kan-exp-subtitle">Capture expense details, GST treatment, taxes, and supporting receipts</p>
            </div>
        </div>
        <div class="kan-exp-header-actions">
            <a href="{{ route('purchase_expense.index') }}" class="kan-exp-btn-outline">Cancel</a>
            <button type="button" class="kan-exp-btn-outline" onclick="submitExpense(true)">
                <i class="bi bi-plus-circle"></i> Save &amp; New
            </button>
            <button type="button" class="kan-exp-btn-primary" onclick="submitExpense(false)">
                <i class="bi bi-check2-circle"></i> {{ $isEdit ? 'Update Expense' : 'Save Expense' }}
            </button>
        </div>
    </div>

    <!-- Mode Tabs -->
    <div class="kan-exp-tabs">
        <button type="button" class="kan-exp-tab {{ $modeVal === 'expense' ? 'active' : '' }}" id="tabBtnExpense" onclick="switchExpenseMode('expense')">
            <i class="bi bi-receipt"></i> Record Expense
        </button>
        <button type="button" class="kan-exp-tab {{ $modeVal === 'mileage' ? 'active' : '' }}" id="tabBtnMileage" onclick="switchExpenseMode('mileage')">
            <i class="bi bi-speedometer2"></i> Record Mileage
        </button>
    </div>

    <div class="kan-exp-grid-main">
        <!-- Left Column: All Expense Fields -->
        <div class="kan-exp-col">
            <!-- Core Details Card -->
            <div class="kan-exp-card">
                <h2 class="kan-exp-card-title"><i class="bi bi-card-text" style="color: #2563EB;"></i> Expense Details</h2>
                <div class="kan-exp-row-3" style="margin-bottom: 10px;">
                    <div class="kan-exp-field">
                        <label class="kan-exp-label">Date <span class="req">*</span></label>
                        <div class="kan-date-picker-wrap" style="position: relative; height: 34px; width: 100%; cursor: pointer;" onclick="openExpDatePicker('expDateInput')">
                            <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 9px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 6px; box-sizing: border-box;">
                                <i class="bi bi-calendar3" style="font-size: 12px; color: #475569;"></i>
                                <span id="expDateDisplay" style="font-size: 11.5px; font-weight: 500; color: #0F172A;">{{ \Carbon\Carbon::parse($dateVal)->format('M d, Y') }}</span>
                            </div>
                            <input type="date" id="expDateInput" value="{{ $dateVal }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncExpDateDisplay(this, 'expDateDisplay')">
                        </div>
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label">
                            <span>Expense Account <span class="req">*</span></span>
                            <a href="javascript:void(0)" onclick="toggleItemizeMode()" id="itemizeToggleLink" style="font-size: 10.5px; color: #2563EB; text-decoration: none; font-weight: 600;">
                                <i class="bi bi-list-ul"></i> {{ $isItemizedVal ? 'Single Line' : 'Itemize' }}
                            </a>
                        </label>
                        <select id="expAccountSelect" class="kan-custom-select-source">
                            <option value="">Select an account</option>
                            @foreach($expenseAccounts as $acc)
                                <option value="{{ $acc }}" {{ $accountVal === $acc ? 'selected' : '' }}>{{ $acc }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label">Invoice# <span class="req">*</span></label>
                        <input type="text" id="expInvoiceNo" class="kan-exp-control" value="{{ $invoiceNoVal }}" placeholder="Enter invoice number">
                    </div>
                </div>

                <!-- Mileage Section (Shown in Record Mileage tab) -->
                <div id="expMileageSection" style="display: {{ $modeVal === 'mileage' ? 'block' : 'none' }}; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px; margin-bottom: 10px;">
                    <div class="kan-exp-row-3">
                        <div class="kan-exp-field">
                            <label class="kan-exp-label">Vehicle</label>
                            <select id="expMileageVehicle" class="kan-custom-select-source">
                                @foreach(['Car', 'Bike', 'Van', 'Truck'] as $veh)
                                    <option value="{{ $veh }}" {{ $mileageVehicleVal === $veh ? 'selected' : '' }}>{{ $veh }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="kan-exp-field">
                            <label class="kan-exp-label">Distance (km)</label>
                            <input type="number" id="expMileageDist" class="kan-exp-control" value="{{ $mileageDistVal }}" min="0" step="0.1" placeholder="0.0" oninput="calcMileageAmount()">
                        </div>
                        <div class="kan-exp-field">
                            <label class="kan-exp-label">Rate per km (₹)</label>
                            <input type="number" id="expMileageRate" class="kan-exp-control" value="{{ $mileageRateVal }}" min="0" step="0.01" oninput="calcMileageAmount()">
                        </div>
                    </div>
                </div>

                <!-- Single Amount vs Itemized Table -->
                <div id="expSingleAmountRow" class="kan-exp-row-3" style="margin-bottom: 10px; {{ $isItemizedVal ? 'display:none;' : '' }}">
                    <div class="kan-exp-field">
                        <label class="kan-exp-label">Amount <span class="req">*</span></label>
                        <div class="kan-exp-amount-wrap">
                            <div class="kan-exp-curr-wrap">
                                <select id="expCurrencySelect" class="kan-custom-select-source" onchange="recalcExpSummary()">
                                    @foreach(['INR', 'USD', 'AED', 'EUR', 'GBP'] as $cur)
                                        <option value="{{ $cur }}" {{ $currencyVal === $cur ? 'selected' : '' }}>{{ $cur }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <input type="number" id="expAmountInput" class="kan-exp-amount-input" value="{{ $amountVal }}" min="0" step="0.01" placeholder="0.00" oninput="recalcExpSummary()">
                        </div>
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label">Paid Through <span class="req">*</span></label>
                        <select id="expPaidThroughSelect" class="kan-custom-select-source">
                            @foreach($paidThroughOptions as $pt)
                                <option value="{{ $pt }}" {{ $paidThroughVal === $pt ? 'selected' : '' }}>{{ $pt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label">Expense Type <span class="req">*</span></label>
                        <div class="kan-exp-radios">
                            <label><input type="radio" name="expType" value="Goods" {{ $expenseTypeVal === 'Goods' ? 'checked' : '' }} onchange="onExpenseTypeChange()"> Goods</label>
                            <label><input type="radio" name="expType" value="Services" {{ $expenseTypeVal === 'Services' ? 'checked' : '' }} onchange="onExpenseTypeChange()"> Services</label>
                        </div>
                    </div>
                </div>

                <!-- Itemized Rows -->
                <div id="expItemizedWrap" style="display: {{ $isItemizedVal ? 'block' : 'none' }}; margin-bottom: 10px; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px; background: #F8FAFC;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 11px;" id="expItemizedTable">
                        <thead>
                            <tr style="text-align: left; color: #475569;">
                                <th style="padding: 4px;">Expense Account</th>
                                <th style="padding: 4px;">Notes</th>
                                <th style="padding: 4px; width: 110px; text-align: right;">Amount</th>
                                <th style="padding: 4px; width: 32px;"></th>
                            </tr>
                        </thead>
                        <tbody id="expItemizedBody"></tbody>
                    </table>
                    <button type="button" onclick="addExpItemRow()" style="margin-top: 6px; border: none; background: transparent; color: #2563EB; font-size: 11.5px; font-weight: 600; cursor: pointer;">
                        <i class="bi bi-plus-lg"></i> Add Line
                    </button>
                </div>

                <div class="kan-exp-row-3">
                    <div class="kan-exp-field">
                        <label class="kan-exp-label" id="expHsnSacLabel">{{ $expenseTypeVal === 'Goods' ? 'HSN' : 'SAC' }}</label>
                        <input type="text" id="expHsnSacInput" class="kan-exp-control" value="{{ $hsnSacVal }}" placeholder="{{ $expenseTypeVal === 'Goods' ? 'Enter HSN code' : 'Enter SAC code' }}">
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label">Vendor</label>
                        <div class="has-right-link">
                            <select id="expSupplierSelect" class="kan-custom-select-source" onchange="onExpVendorChange()">
                                <option value="">Select vendor</option>
                                @foreach($suppliers as $s)
                                    <option value="{{ $s->id }}" {{ $supplierIdVal === (int) $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                @endforeach
                            </select>
                            <a href="{{ url('contact/supplier') }}" class="kan-exp-ext-link" title="Open Vendors"><i class="bi bi-box-arrow-up-right"></i></a>
                        </div>
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label">Customer Name</label>
                        <div class="has-right-link">
                            <select id="expCustomerSelect" class="kan-custom-select-source">
                                <option value="">Select or add a customer</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}" {{ $customerIdVal === (int) $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                            <a href="{{ url('sale/customers') }}" class="kan-exp-ext-link" title="Open Customers"><i class="bi bi-box-arrow-up-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- GST & Tax Card -->
            <div class="kan-exp-card">
                <h2 class="kan-exp-card-title"><i class="bi bi-percent" style="color: #2563EB;"></i> GST &amp; Tax Details</h2>
                <div class="kan-exp-row-3" style="margin-bottom: 10px;">
                    <div class="kan-exp-field">
                        <label class="kan-exp-label">GST Treatment <span class="req">*</span></label>
                        <select id="expGstTreatment" class="kan-custom-select-source" onchange="updateDependentTaxOptions()">
                            @foreach($gstTreatments as $gt)
                                <option value="{{ $gt }}" {{ $gstTreatmentVal === $gt ? 'selected' : '' }}>{{ $gt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="kan-exp-field" id="expSourceSupplyWrap">
                        <label class="kan-exp-label">Source of Supply <span class="req">*</span></label>
                        <select id="expSourceSupply" class="kan-custom-select-source" onchange="updateDependentTaxOptions()">
                            <option value="">State/Province</option>
                            @foreach($indianStates as $st)
                                <option value="{{ $st }}" {{ $sourceStateVal === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label">Destination of Supply <span class="req">*</span></label>
                        <select id="expDestSupply" class="kan-custom-select-source" onchange="updateDependentTaxOptions()">
                            @foreach($indianStates as $st)
                                <option value="{{ $st }}" {{ $destStateVal === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="kan-exp-row-3" style="align-items: end;">
                    <div class="kan-exp-field">
                        <label class="kan-exp-label">Tax</label>
                        <select id="expTaxSelect" class="kan-custom-select-source" onchange="recalcExpSummary()"></select>
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label">Amount Is</label>
                        <div class="kan-exp-radios">
                            <label><input type="radio" name="expAmountIs" value="Tax Inclusive" {{ $amountIsVal === 'Tax Inclusive' ? 'checked' : '' }} onchange="recalcExpSummary()"> Tax Inclusive</label>
                            <label><input type="radio" name="expAmountIs" value="Tax Exclusive" {{ $amountIsVal === 'Tax Exclusive' ? 'checked' : '' }} onchange="recalcExpSummary()"> Tax Exclusive</label>
                        </div>
                    </div>

                    <div class="kan-exp-field">
                        <label style="display: inline-flex; align-items: center; gap: 7px; font-size: 11.5px; font-weight: 500; color: #1E293B; height: 34px; cursor: pointer; margin: 0;">
                            <input type="checkbox" id="expReverseCharge" {{ $reverseChargeVal ? 'checked' : '' }} onchange="recalcExpSummary()">
                            Applicable for reverse charge
                        </label>
                    </div>
                </div>
            </div>

            <!-- Notes & Reporting Tags Card -->
            <div class="kan-exp-card">
                <div class="kan-exp-row-2">
                    <div class="kan-exp-field">
                        <label class="kan-exp-label">
                            <span>Notes</span>
                            <span id="expNotesCount" style="font-size: 10px; color: #94A3B8;">{{ strlen($notesVal) }} / 500</span>
                        </label>
                        <textarea id="expNotesInput" class="kan-exp-textarea" maxlength="500" placeholder="Max. 500 characters" oninput="document.getElementById('expNotesCount').textContent = this.value.length + ' / 500'">{{ $notesVal }}</textarea>
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label">Reporting Tags (Associate Tags)</label>
                        <div class="kan-exp-tags-box" id="expTagsBox">
                            <input type="text" id="expTagInput" class="kan-exp-tag-input" placeholder="Type tag & press Enter..." onkeydown="handleExpTagKey(event)">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Receipt Upload + Summary -->
        <div class="kan-exp-col">
            <div class="kan-exp-card">
                <h2 class="kan-exp-card-title"><i class="bi bi-paperclip" style="color: #2563EB;"></i> Receipts &amp; Attachments</h2>
                <div class="kan-exp-dropzone" id="expDropzone" onclick="document.getElementById('expFileInput').click()">
                    <i class="bi bi-cloud-arrow-up" style="font-size: 28px; color: #2563EB;"></i>
                    <div style="font-size: 12px; font-weight: 600; color: #0F172A; margin-top: 4px;">Drag or Drop your Receipts</div>
                    <div style="font-size: 10.5px; color: #64748B; margin-top: 2px;">Maximum file allowed is 10MB</div>
                    <button type="button" class="kan-exp-btn-outline" style="height: 30px; font-size: 11px; margin-top: 8px; pointer-events: none;">
                        <i class="bi bi-upload"></i> Upload your Files
                    </button>
                    <input type="file" id="expFileInput" multiple accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.csv" style="display: none;" onchange="handleExpFilesSelected(this.files)">
                </div>

                <div class="kan-exp-file-list" id="expFileList"></div>
            </div>

            <div class="kan-exp-card">
                <h2 class="kan-exp-card-title"><i class="bi bi-calculator" style="color: #2563EB;"></i> Expense Summary</h2>
                <div class="kan-exp-sum-row"><span>Taxable Amount</span><strong id="expSumTaxable">INR 0.00</strong></div>
                <div class="kan-exp-sum-row" id="expSumTaxRow"><span id="expSumTaxLabel">Tax (0%)</span><strong id="expSumTax">INR 0.00</strong></div>
                <div class="kan-exp-sum-row" id="expSumSplitRow" style="display: none; font-size: 10.5px; color: #64748B;"><span id="expSumSplitText"></span></div>
                <div class="kan-exp-sum-row" id="expSumRcRow" style="display: none; font-size: 10.5px; color: #EA580C;"><span>Reverse Charge Applicable</span><strong>Yes</strong></div>
                <div class="kan-exp-sum-total">
                    <span>Total Amount</span>
                    <strong id="expSumTotal">INR 0.00</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Attachment Eye Preview Modal -->
<div id="expPreviewModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.55); z-index:999999; align-items:center; justify-content:center; padding:20px;" onclick="if(event.target===this)this.style.display='none'">
    <div style="background:#fff; border-radius:12px; width:min(780px,95vw); max-height:90vh; display:flex; flex-direction:column; overflow:hidden; box-shadow:0 20px 50px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 16px; border-bottom:1px solid #E2E8F0;">
            <strong id="expPreviewTitle" style="font-size:13px; color:#0F172A;">Receipt Preview</strong>
            <div style="display:flex; gap:8px; align-items:center;">
                <a id="expPreviewOpen" href="#" target="_blank" class="kan-exp-btn-outline" style="height:28px; font-size:11px;"><i class="bi bi-box-arrow-up-right"></i> Open</a>
                <button type="button" onclick="document.getElementById('expPreviewModal').style.display='none'" style="border:none; background:transparent; font-size:20px; cursor:pointer; color:#64748B;">&times;</button>
            </div>
        </div>
        <div id="expPreviewBody" style="padding:16px; overflow:auto; text-align:center; background:#F8FAFC; min-height:260px;"></div>
    </div>
</div>

<script>
(function() {
    var isEdit = @json($isEdit);
    var editId = @json($isEdit ? $expense->id : null);
    var expenseAccounts = @json($expenseAccounts);
    var suppliersMap = @json($suppliersMap);
    var existingAttachments = @json($attachmentsVal);
    var initialTaxLabel = @json($taxLabelVal);
    var initialItems = @json($itemsVal);
    var isItemized = @json($isItemizedVal);
    var currentMode = @json($modeVal);
    var tags = @json($tagsVal);
    var newFiles = [];
    var removedPaths = [];

    window.openExpDatePicker = function(id) {
        var el = document.getElementById(id);
        if (!el) return;
        if (typeof el.showPicker === 'function') { try { el.showPicker(); } catch (e) { el.focus(); } }
        else el.focus();
    };

    window.syncExpDateDisplay = function(input, displayId) {
        var span = document.getElementById(displayId);
        if (!span || !input || !input.value) return;
        var p = input.value.split('-');
        if (p.length === 3) {
            var d = new Date(parseInt(p[0], 10), parseInt(p[1], 10) - 1, parseInt(p[2], 10));
            span.textContent = d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
        }
    };

    window.switchExpenseMode = function(mode) {
        currentMode = mode;
        document.getElementById('tabBtnExpense').classList.toggle('active', mode === 'expense');
        document.getElementById('tabBtnMileage').classList.toggle('active', mode === 'mileage');
        document.getElementById('expMileageSection').style.display = (mode === 'mileage') ? 'block' : 'none';
        if (mode === 'mileage') calcMileageAmount();
    };

    window.calcMileageAmount = function() {
        var d = parseFloat(document.getElementById('expMileageDist').value) || 0;
        var r = parseFloat(document.getElementById('expMileageRate').value) || 0;
        if (d > 0 || r > 0) {
            document.getElementById('expAmountInput').value = (d * r).toFixed(2);
        }
        recalcExpSummary();
    };

    window.onExpenseTypeChange = function() {
        var sel = document.querySelector('input[name="expType"]:checked')?.value || 'Services';
        var lbl = document.getElementById('expHsnSacLabel');
        var inp = document.getElementById('expHsnSacInput');
        if (sel === 'Goods') {
            lbl.textContent = 'HSN';
            inp.placeholder = 'Enter HSN code';
        } else {
            lbl.textContent = 'SAC';
            inp.placeholder = 'Enter SAC code';
        }
    };

    window.onExpVendorChange = function() {
        var sid = document.getElementById('expSupplierSelect').value;
        var v = suppliersMap[sid];
        var gstSel = document.getElementById('expGstTreatment');
        if (v && v.gstin) {
            gstSel.value = 'Registered Business - Regular';
            if (typeof window.initKanCustomSelects === 'function') window.initKanCustomSelects(gstSel.parentElement);
            updateDependentTaxOptions();
        }
    };

    window.updateDependentTaxOptions = function(preferredLabel) {
        var gst = document.getElementById('expGstTreatment').value;
        var src = document.getElementById('expSourceSupply').value;
        var dst = document.getElementById('expDestSupply').value;
        var srcWrap = document.getElementById('expSourceSupplyWrap');
        var taxSel = document.getElementById('expTaxSelect');

        var noGst = (gst === 'Unregistered Business' || gst === 'Overseas');
        if (srcWrap) srcWrap.style.opacity = noGst ? '0.55' : '1';

        var opts = [];
        if (noGst) {
            opts = [{ label: 'Non-Taxable (0%)', rate: 0 }, { label: 'Out of Scope (0%)', rate: 0 }];
        } else if (src && dst && src === dst) {
            opts = [
                { label: 'Non-Taxable', rate: 0 },
                { label: 'GST0 [0%]', rate: 0 },
                { label: 'GST5 [5%]', rate: 5 },
                { label: 'GST12 [12%]', rate: 12 },
                { label: 'GST18 [18%]', rate: 18 },
                { label: 'GST28 [28%]', rate: 28 },
            ];
        } else {
            opts = [
                { label: 'Non-Taxable', rate: 0 },
                { label: 'IGST0 [0%]', rate: 0 },
                { label: 'IGST5 [5%]', rate: 5 },
                { label: 'IGST12 [12%]', rate: 12 },
                { label: 'IGST18 [18%]', rate: 18 },
                { label: 'IGST28 [28%]', rate: 28 },
            ];
        }

        var prev = preferredLabel || taxSel.value || '';
        taxSel.innerHTML = opts.map(function(o) {
            var sel = (o.label === prev) ? ' selected' : '';
            return '<option value="' + o.label + '" data-rate="' + o.rate + '"' + sel + '>' + o.label + '</option>';
        }).join('');

        // Re-wrap custom select cleanly
        var existingBtn = taxSel.parentElement.querySelector('.kan-select-wrap');
        if (existingBtn && taxSel.parentElement !== existingBtn) {
            existingBtn.replaceWith(taxSel);
        }
        if (typeof window.initKanCustomSelects === 'function') {
            window.initKanCustomSelects(taxSel.closest('.kan-exp-field'));
        }
        recalcExpSummary();
    };

    window.toggleItemizeMode = function() {
        isItemized = !isItemized;
        document.getElementById('expSingleAmountRow').style.display = isItemized ? 'none' : '';
        document.getElementById('expItemizedWrap').style.display = isItemized ? 'block' : 'none';
        document.getElementById('itemizeToggleLink').innerHTML = isItemized
            ? '<i class="bi bi-arrow-left"></i> Single Line'
            : '<i class="bi bi-list-ul"></i> Itemize';
        if (isItemized && document.querySelectorAll('#expItemizedBody tr').length === 0) {
            addExpItemRow();
        }
        recalcExpSummary();
    };

    window.addExpItemRow = function(item) {
        item = item || {};
        var tbody = document.getElementById('expItemizedBody');
        var tr = document.createElement('tr');
        var opts = '<option value="">Select account</option>' + expenseAccounts.map(function(a) {
            return '<option value="' + a.replace(/"/g, '&quot;') + '"' + (item.account === a ? ' selected' : '') + '>' + a + '</option>';
        }).join('');
        tr.innerHTML =
            '<td style="padding:4px;"><select class="kan-exp-control exp-it-acc" style="height:30px!important;">' + opts + '</select></td>' +
            '<td style="padding:4px;"><input type="text" class="kan-exp-control exp-it-note" style="height:30px!important;" value="' + String(item.notes || '').replace(/"/g, '&quot;') + '" placeholder="Description"></td>' +
            '<td style="padding:4px;"><input type="number" class="kan-exp-control exp-it-amt" style="height:30px!important;text-align:right;" value="' + (item.amount != null ? item.amount : '') + '" min="0" step="0.01" placeholder="0.00" oninput="recalcExpSummary()"></td>' +
            '<td style="padding:4px;text-align:center;"><button type="button" onclick="this.closest(\'tr\').remove();recalcExpSummary();" class="kan-exp-icon-btn del"><i class="bi bi-trash"></i></button></td>';
        tbody.appendChild(tr);
        recalcExpSummary();
    };

    window.recalcExpSummary = function() {
        var cur = document.getElementById('expCurrencySelect').value || 'INR';
        var base = 0;
        if (isItemized) {
            document.querySelectorAll('#expItemizedBody .exp-it-amt').forEach(function(i) { base += parseFloat(i.value) || 0; });
        } else {
            base = parseFloat(document.getElementById('expAmountInput').value) || 0;
        }
        var taxSel = document.getElementById('expTaxSelect');
        var opt = taxSel.options[taxSel.selectedIndex];
        var taxRate = opt ? (parseFloat(opt.dataset.rate) || 0) : 0;
        var taxLabel = opt ? opt.value : 'Non-Taxable';
        var amountIs = document.querySelector('input[name="expAmountIs"]:checked')?.value || 'Tax Exclusive';
        var rc = document.getElementById('expReverseCharge').checked;

        var taxable = base, taxAmt = 0, total = base;
        if (taxRate > 0) {
            if (amountIs === 'Tax Inclusive') {
                taxable = base / (1 + taxRate / 100);
                taxAmt = base - taxable;
                total = base;
            } else {
                taxable = base;
                taxAmt = base * (taxRate / 100);
                total = base + taxAmt;
            }
        }
        var fmt = function(n) { return cur + ' ' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };
        document.getElementById('expSumTaxable').textContent = fmt(taxable);
        document.getElementById('expSumTaxLabel').textContent = taxLabel;
        document.getElementById('expSumTax').textContent = fmt(taxAmt);
        document.getElementById('expSumTotal').textContent = fmt(total);

        var splitRow = document.getElementById('expSumSplitRow');
        if (taxRate > 0 && taxLabel.indexOf('GST') === 0 && taxLabel.indexOf('IGST') === -1) {
            splitRow.style.display = 'flex';
            document.getElementById('expSumSplitText').textContent = 'CGST (' + (taxRate/2) + '%): ' + fmt(taxAmt/2) + '  ·  SGST (' + (taxRate/2) + '%): ' + fmt(taxAmt/2);
        } else {
            splitRow.style.display = 'none';
        }
        document.getElementById('expSumRcRow').style.display = rc ? 'flex' : 'none';
    };

    // Reporting tags
    function renderTags() {
        var box = document.getElementById('expTagsBox');
        var inp = document.getElementById('expTagInput');
        box.querySelectorAll('.kan-exp-tag-chip').forEach(function(c) { c.remove(); });
        tags.forEach(function(t, idx) {
            var chip = document.createElement('span');
            chip.className = 'kan-exp-tag-chip';
            chip.innerHTML = t.replace(/</g, '&lt;') + ' <button type="button" onclick="removeExpTag(' + idx + ')">&times;</button>';
            box.insertBefore(chip, inp);
        });
    }
    window.removeExpTag = function(idx) { tags.splice(idx, 1); renderTags(); };
    window.handleExpTagKey = function(e) {
        if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            var v = e.target.value.replace(/,/g, '').trim();
            if (v && tags.indexOf(v) === -1) { tags.push(v); renderTags(); }
            e.target.value = '';
        }
    };

    // Drag & Drop File Upload with Eye Preview
    var dz = document.getElementById('expDropzone');
    dz.addEventListener('dragover', function(e) { e.preventDefault(); dz.classList.add('dragover'); });
    dz.addEventListener('dragleave', function() { dz.classList.remove('dragover'); });
    dz.addEventListener('drop', function(e) {
        e.preventDefault();
        dz.classList.remove('dragover');
        handleExpFilesSelected(e.dataTransfer.files);
    });

    window.handleExpFilesSelected = function(fileList) {
        Array.from(fileList || []).forEach(function(f) {
            if (f.size > 10 * 1024 * 1024) {
                if (typeof toastr !== 'undefined') toastr.error(f.name + ' exceeds 10MB limit.');
                return;
            }
            newFiles.push(f);
        });
        renderFileList();
    };

    window.previewExpenseFile = function(url, name, mime) {
        document.getElementById('expPreviewTitle').textContent = name || 'Receipt Preview';
        document.getElementById('expPreviewOpen').href = url;
        var body = document.getElementById('expPreviewBody');
        var ext = (mime || name.split('.').pop() || '').toLowerCase();
        if (ext.indexOf('image/') === 0 || ['png', 'jpg', 'jpeg', 'webp', 'gif'].indexOf(ext) !== -1) {
            body.innerHTML = '<img src="' + url + '" style="max-width:100%; max-height:70vh; border-radius:6px;">';
        } else if (ext === 'application/pdf' || ext === 'pdf') {
            body.innerHTML = '<iframe src="' + url + '" style="width:100%; height:70vh; border:none;"></iframe>';
        } else {
            body.innerHTML = '<p style="color:#475569; margin:40px 0;">Preview not available for this file type.</p><a href="' + url + '" target="_blank" class="kan-exp-btn-primary" style="text-decoration:none;">Download File</a>';
        }
        document.getElementById('expPreviewModal').style.display = 'flex';
    };

    window.removeExistingAtt = function(idx) {
        var att = existingAttachments[idx];
        if (att && att.path) removedPaths.push(att.path);
        existingAttachments.splice(idx, 1);
        renderFileList();
    };
    window.removeNewFile = function(idx) { newFiles.splice(idx, 1); renderFileList(); };

    function renderFileList() {
        var list = document.getElementById('expFileList');
        list.innerHTML = '';
        existingAttachments.forEach(function(att, idx) {
            var url = att.url || ('/' + att.path);
            var row = document.createElement('div');
            row.className = 'kan-exp-file-item';
            row.innerHTML =
                '<span class="kan-exp-file-name" title="' + (att.name || '').replace(/"/g, '&quot;') + '"><i class="bi bi-file-earmark-check" style="color:#059669;margin-right:4px;"></i>' + (att.name || 'Receipt') + '</span>' +
                '<div style="display:flex;gap:4px;">' +
                    '<button type="button" class="kan-exp-icon-btn" title="View attachment" onclick="previewExpenseFile(\'' + url + '\', \'' + (att.name || '').replace(/'/g, "\\'") + '\', \'' + (att.mime || '') + '\')"><i class="bi bi-eye"></i></button>' +
                    '<button type="button" class="kan-exp-icon-btn del" title="Remove" onclick="removeExistingAtt(' + idx + ')"><i class="bi bi-trash"></i></button>' +
                '</div>';
            list.appendChild(row);
        });
        newFiles.forEach(function(f, idx) {
            var blobUrl = URL.createObjectURL(f);
            var row = document.createElement('div');
            row.className = 'kan-exp-file-item';
            row.innerHTML =
                '<span class="kan-exp-file-name" title="' + f.name.replace(/"/g, '&quot;') + '"><i class="bi bi-file-earmark-arrow-up" style="color:#2563EB;margin-right:4px;"></i>' + f.name + '</span>' +
                '<div style="display:flex;gap:4px;">' +
                    '<button type="button" class="kan-exp-icon-btn" title="View attachment" onclick="previewExpenseFile(\'' + blobUrl + '\', \'' + f.name.replace(/'/g, "\\'") + '\', \'' + (f.type || '') + '\')"><i class="bi bi-eye"></i></button>' +
                    '<button type="button" class="kan-exp-icon-btn del" title="Remove" onclick="removeNewFile(' + idx + ')"><i class="bi bi-trash"></i></button>' +
                '</div>';
            list.appendChild(row);
        });
    }

    window.submitExpense = function(saveAndNew) {
        var acc = document.getElementById('expAccountSelect').value;
        var inv = (document.getElementById('expInvoiceNo').value || '').trim();
        var amt = parseFloat(document.getElementById('expAmountInput').value) || 0;
        if (!acc) { if (typeof toastr !== 'undefined') toastr.error('Please select an Expense Account.'); return; }
        if (!inv) { if (typeof toastr !== 'undefined') toastr.error('Please enter Invoice#.'); return; }
        if (!isItemized && amt <= 0) { if (typeof toastr !== 'undefined') toastr.error('Please enter a valid Amount.'); return; }

        var fd = new FormData();
        fd.append('_token', '{{ csrf_token() }}');
        fd.append('mode', currentMode);
        fd.append('date', document.getElementById('expDateInput').value);
        fd.append('expense_account', acc);
        fd.append('is_itemized', isItemized ? '1' : '0');
        fd.append('currency', document.getElementById('expCurrencySelect').value);
        fd.append('amount', amt);
        fd.append('paid_through', document.getElementById('expPaidThroughSelect').value);
        fd.append('expense_type', document.querySelector('input[name="expType"]:checked')?.value || 'Services');
        fd.append('hsn_sac', document.getElementById('expHsnSacInput').value);
        fd.append('supplier_id', document.getElementById('expSupplierSelect').value || '');
        fd.append('customer_id', document.getElementById('expCustomerSelect').value || '');
        fd.append('gst_treatment', document.getElementById('expGstTreatment').value);
        fd.append('source_of_supply', document.getElementById('expSourceSupply').value);
        fd.append('destination_of_supply', document.getElementById('expDestSupply').value);
        fd.append('reverse_charge', document.getElementById('expReverseCharge').checked ? '1' : '0');
        var taxSel = document.getElementById('expTaxSelect');
        var opt = taxSel.options[taxSel.selectedIndex];
        fd.append('tax_label', opt ? opt.value : 'Non-Taxable');
        fd.append('tax_rate', opt ? (opt.dataset.rate || 0) : 0);
        fd.append('amount_is', document.querySelector('input[name="expAmountIs"]:checked')?.value || 'Tax Exclusive');
        fd.append('invoice_no', inv);
        fd.append('notes', document.getElementById('expNotesInput').value);
        fd.append('reporting_tags', JSON.stringify(tags));
        fd.append('mileage_vehicle', document.getElementById('expMileageVehicle').value);
        fd.append('mileage_distance', document.getElementById('expMileageDist').value || 0);
        fd.append('mileage_rate', document.getElementById('expMileageRate').value || 0);
        fd.append('save_and_new', saveAndNew ? '1' : '0');
        fd.append('remove_attachments', JSON.stringify(removedPaths));

        var items = [];
        if (isItemized) {
            document.querySelectorAll('#expItemizedBody tr').forEach(function(tr) {
                items.push({
                    account: tr.querySelector('.exp-it-acc').value,
                    notes: tr.querySelector('.exp-it-note').value,
                    amount: parseFloat(tr.querySelector('.exp-it-amt').value) || 0,
                });
            });
        }
        fd.append('itemized_json', JSON.stringify(items));
        newFiles.forEach(function(f) { fd.append('attachments[]', f); });

        var url = isEdit ? ('{{ url("purchase/expenses") }}/' + editId) : '{{ route("purchase_expense.store") }}';
        fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            body: fd
        }).then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.success) {
                if (typeof toastr !== 'undefined') toastr.success(data.message);
                window.location.href = data.redirect || '{{ route("purchase_expense.index") }}';
            } else {
                var msg = (data && data.message) || 'Failed to save expense.';
                if (data && data.errors) {
                    var firstKey = Object.keys(data.errors)[0];
                    if (firstKey) msg = data.errors[firstKey][0];
                }
                if (typeof toastr !== 'undefined') toastr.error(msg);
            }
        });
    };

    // Init
    if (isItemized && initialItems.length) {
        initialItems.forEach(function(it) { addExpItemRow(it); });
    }
    renderTags();
    renderFileList();
    updateDependentTaxOptions(initialTaxLabel);
})();
</script>
@endsection
