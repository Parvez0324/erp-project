@extends('backEnd.master')

@section('mainContent')
@php
    $hasSource = isset($expense) && $expense;
    $isCloneMode = isset($isClone) && $isClone && $hasSource;
    $isEdit = $hasSource && !$isCloneMode;

    $modeVal = $hasSource ? ($expMeta['mode'] ?? 'expense') : 'expense';
    $dateVal = $hasSource
        ? ($isCloneMode
            ? date('Y-m-d')
            : \Carbon\Carbon::parse($expense->date)->format('Y-m-d'))
        : date('Y-m-d');
    $accountVal = $hasSource ? ($expMeta['expense_account'] ?? '') : '';
    $isItemizedVal = $hasSource ? !empty($expMeta['is_itemized']) : false;
    $itemsVal = ($hasSource && is_array($expMeta['items'] ?? null)) ? $expMeta['items'] : [];
    $currencyVal = $hasSource ? ($expMeta['currency'] ?? 'INR') : 'INR';
    $amountRaw = $hasSource ? (($expMeta['amount_is'] ?? 'Tax Exclusive') === 'Tax Inclusive' ? $expense->payable_amount : $expense->amount) : '';
    $amountVal = $hasSource ? number_format((float) $amountRaw, 2, '.', '') : '';
    $paidThroughVal = $hasSource ? ($expMeta['paid_through'] ?? 'Kan Infocom') : 'Kan Infocom';
    $expenseTypeVal = $hasSource ? ($expMeta['expense_type'] ?? 'Services') : 'Services';
    $hsnSacVal = $hasSource ? ($expMeta['hsn_sac'] ?? '') : '';
    $supplierIdVal = $hasSource ? (int) $expense->supplier_id : 0;
    $gstTreatmentVal = $hasSource ? ($expMeta['gst_treatment'] ?? 'Registered Business - Regular') : 'Registered Business - Regular';
    $vendorGstinVal = $hasSource ? ($expMeta['vendor_gstin'] ?? '') : '';
    $sourceStateVal = $hasSource ? ($expMeta['source_of_supply'] ?? '') : '';
    $destStateVal = $hasSource ? ($expMeta['destination_of_supply'] ?? '[MH] - Maharashtra') : '[MH] - Maharashtra';
    $reverseChargeVal = $hasSource ? !empty($expMeta['reverse_charge']) : false;
    $taxLabelVal = $hasSource ? ($expMeta['tax_label'] ?? '') : '';
    $amountIsVal = $hasSource ? ($expMeta['amount_is'] ?? 'Tax Exclusive') : 'Tax Exclusive';
    $invoiceNoVal = $hasSource ? ($isCloneMode ? '' : ($expense->invoice_no ?? '')) : '';
    $notesVal = $hasSource ? ($expense->notes ?? '') : '';
    $customerIdVal = $hasSource ? (int) ($expMeta['customer_id'] ?? 0) : 0;
    $tagsVal = ($hasSource && is_array($expMeta['reporting_tags'] ?? null)) ? $expMeta['reporting_tags'] : [];
    $attachmentsVal = ($isEdit && is_array($expMeta['attachments'] ?? null)) ? $expMeta['attachments'] : [];
    $mileageDistVal = $hasSource ? ($expMeta['mileage_distance'] ?? '') : '';
    $mileageRateVal = $hasSource ? ($expMeta['mileage_rate'] ?? '10') : '10';
    $mileageVehicleVal = $hasSource ? ($expMeta['mileage_vehicle'] ?? 'Car') : 'Car';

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
    $selectedSupplierName = $supplierIdVal && isset($suppliersMap[$supplierIdVal]) ? $suppliersMap[$supplierIdVal]['name'] : '';
@endphp

<style>
.kan-exp-page { padding: 10px 18px 18px 18px; }
.kan-exp-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; flex-wrap: wrap; }
.kan-exp-header-left { display: flex; align-items: center; gap: 10px; }
.kan-exp-back-btn { width: 32px; height: 32px; border-radius: 8px; border: 1px solid #E2E8F0; background: #FFFFFF; color: #334155 !important; display: inline-flex; align-items: center; justify-content: center; text-decoration: none !important; font-size: 14px; }
.kan-exp-title { font-size: 18px !important; font-weight: 700 !important; color: #0F172A !important; margin: 0 !important; line-height: 1.2 !important; }
.kan-exp-subtitle { font-size: 11.5px; color: #64748B; margin: 2px 0 0 0; }
.kan-exp-header-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.kan-exp-btn-outline { height: 34px; padding: 0 13px; border-radius: 8px; border: 1px solid #CBD5E1; background: #FFFFFF; color: #1E293B; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; text-decoration: none !important; }
.kan-exp-btn-outline:hover { background: #F8FAFC; }
.kan-exp-btn-primary { height: 34px; padding: 0 15px; border-radius: 8px; border: none; background: #2563EB; color: #FFFFFF; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; box-shadow: 0 1px 3px rgba(37, 99, 235, 0.25); }
.kan-exp-btn-primary:hover { background: #1D4ED8; }

.kan-exp-clone-banner { display: flex; align-items: center; gap: 8px; background: #EFF6FF; border: 1px solid #BFDBFE; color: #1E40AF; border-radius: 9px; padding: 8px 12px; font-size: 12px; margin-bottom: 10px; }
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

/* Mandatory (*) indicator positioned consistently right next to label text */
.kan-exp-label { font-size: 11px; font-weight: 600; color: #475569; margin: 0; display: flex; align-items: center; justify-content: space-between; gap: 6px; }
.kan-exp-label-main { display: inline-flex; align-items: center; gap: 2px; }
.kan-exp-label .req { color: #EF4444; font-weight: 700; margin-left: 1px; }

.kan-exp-control { width: 100%; height: 34px !important; border: 1px solid #CBD5E1 !important; border-radius: 7px !important; background: #FFFFFF !important; padding: 0 10px !important; font-size: 11.5px !important; font-weight: 500; color: #0F172A !important; outline: none; box-sizing: border-box; }
.kan-exp-textarea { width: 100%; min-height: 62px; border: 1px solid #CBD5E1; border-radius: 7px; padding: 7px 10px; font-size: 11.5px; color: #0F172A; resize: vertical; outline: none; box-sizing: border-box; font-family: inherit; }
.kan-exp-radios { display: flex; align-items: center; gap: 16px; height: 34px; }
.kan-exp-radios label { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 500; color: #1E293B; cursor: pointer; margin: 0; }
.kan-exp-amount-wrap { display: flex; border: 1px solid #CBD5E1; border-radius: 7px; height: 34px; background: #FFFFFF; overflow: visible; position: relative; }
.kan-exp-curr-wrap { width: 78px; flex-shrink: 0; position: relative; }
.kan-exp-page .kan-exp-curr-wrap .kan-select-btn { height: 32px !important; min-height: 32px !important; max-height: 32px !important; border: none !important; border-right: 1px solid #E2E8F0 !important; border-radius: 6px 0 0 6px !important; background: #F8FAFC !important; font-size: 11.5px !important; padding: 0 7px !important; box-shadow: none !important; }
.kan-exp-page .kan-date-picker-wrap,
.kan-exp-page .kan-date-picker-wrap > div,
.kan-exp-page .kan-date-picker-wrap input[type="date"] { height: 34px !important; min-height: 34px !important; max-height: 34px !important; box-sizing: border-box !important; }
.kan-exp-page .kan-date-picker-wrap > div { border: 1px solid #CBD5E1 !important; border-radius: 7px !important; padding: 0 10px !important; }
.kan-exp-amount-input { flex: 1; border: none !important; outline: none !important; padding: 0 10px !important; font-size: 12px !important; font-weight: 600; color: #0F172A; background: transparent !important; text-align: right; min-width: 0; }

.kan-exp-page .kan-select-wrap { width: 100%; }
.kan-exp-page .kan-select-btn { height: 34px !important; min-height: 34px !important; max-height: 34px !important; display: flex !important; align-items: center !important; border-radius: 7px !important; border: 1px solid #CBD5E1 !important; background: #FFFFFF !important; font-size: 11.5px !important; font-weight: 500 !important; color: #0F172A !important; padding: 0 10px !important; box-sizing: border-box !important; }
.kan-exp-page .has-right-link { position: relative; }
.kan-exp-page .has-right-link .kan-select-btn-text { padding-right: 24px !important; }
.kan-exp-ext-link { position: absolute; right: 24px; top: 50%; transform: translateY(-50%); z-index: 4; color: #2563EB !important; font-size: 11px; }

/* Custom Searchable Dropdown with Tick & Sticky "+ Add New" */
.kan-sdd { position: relative; width: 100%; }
.kan-sdd-btn { width: 100%; height: 34px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; padding: 0 10px; font-size: 11.5px; font-weight: 500; color: #0F172A; display: flex; align-items: center; justify-content: space-between; gap: 6px; cursor: pointer; text-align: left; }
.kan-sdd-btn .kan-sdd-label { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; flex: 1; }
.kan-sdd-btn .kan-sdd-placeholder { color: #94A3B8; }
.kan-sdd-menu { display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 9px; box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14); z-index: 9999; overflow: hidden; }
.kan-sdd.open .kan-sdd-menu { display: block; }
.kan-sdd-search-wrap { padding: 5px 6px; border-bottom: 1px solid #F1F5F9; position: relative; background: #FFFFFF; }
.kan-sdd-search-wrap i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 11.5px; pointer-events: none; }
.kan-sdd-search { width: 100%; height: 28px !important; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 8px 0 26px; font-size: 11.5px; outline: none; background: #F8FAFC; box-sizing: border-box; }
.kan-sdd-search:focus { border-color: #2563EB; background: #FFFFFF; }
.kan-sdd-list { max-height: 210px; overflow-y: auto; padding: 3px; }
.kan-sdd-item { display: flex; align-items: center; justify-content: space-between; gap: 6px; padding: 4px 9px !important; min-height: 26px !important; line-height: 1.25 !important; border-radius: 5px; font-size: 11.5px; color: #1E293B; cursor: pointer; margin: 0 !important; }
.kan-sdd-item:hover { background: #F1F5F9; }
.kan-sdd-item.selected { background: #EFF6FF; color: #1D4ED8; font-weight: 600; }
.kan-sdd-item .kan-sdd-tick { display: none; color: #2563EB; font-size: 12px; }
.kan-sdd-item.selected .kan-sdd-tick { display: inline-block; }
.kan-sdd-empty { padding: 8px 10px; text-align: center; font-size: 11px; color: #94A3B8; }
.kan-sdd-footer { border-top: 1px solid #E2E8F0; padding: 4px 6px; background: #F8FAFC; }
.kan-sdd-add-btn { width: 100%; height: 26px; border: none; background: transparent; color: #2563EB; font-size: 11px; font-weight: 600; display: inline-flex; align-items: center; justify-content: flex-start; gap: 5px; cursor: pointer; border-radius: 5px; padding: 0 6px; }
.kan-sdd-add-btn:hover { background: #EFF6FF; }

.kan-exp-gstin-row { display: flex; align-items: center; gap: 8px; }
.kan-exp-gstin-btn { height: 34px; padding: 0 11px; border-radius: 7px; border: 1px solid #BFDBFE; background: #EFF6FF; color: #1D4ED8; font-size: 11px; font-weight: 600; white-space: nowrap; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; }
.kan-exp-gstin-btn:hover { background: #DBEAFE; }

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

/* Modals */
.kan-exp-modal-bg { display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); z-index: 999999; align-items: center; justify-content: center; padding: 18px; }
.kan-exp-modal-box { background: #FFFFFF; border-radius: 12px; width: min(520px, 95vw); max-height: 90vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25); }
.kan-exp-modal-head { display: flex; justify-content: space-between; align-items: center; padding: 13px 18px; border-bottom: 1px solid #E2E8F0; }
.kan-exp-modal-head h3 { margin: 0; font-size: 15px; font-weight: 700; color: #0F172A; }
.kan-exp-modal-body { padding: 16px 18px; overflow-y: auto; }
.kan-exp-modal-foot { padding: 12px 18px; border-top: 1px solid #E2E8F0; display: flex; justify-content: flex-end; gap: 8px; background: #F8FAFC; }

/* Taxpayer Details Modal — Ultra-clean, Compact, Zero-Clip Design */
.kan-tp-box { width: min(580px, 94vw); max-height: 86vh; background: #FFFFFF; border-radius: 14px; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 25px 60px -12px rgba(15, 23, 42, 0.32); border: 1px solid #E2E8F0; }
.kan-tp-head { display: flex; justify-content: space-between; align-items: center; padding: 13px 18px; background: #FFFFFF; border-bottom: 1px solid #E2E8F0; flex-shrink: 0; }
.kan-tp-head-left { display: flex; align-items: center; gap: 9px; }
.kan-tp-head-ico { width: 30px; height: 30px; border-radius: 8px; background: #EFF6FF; color: #2563EB; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; }
.kan-tp-head h3 { margin: 0; font-size: 14.5px; font-weight: 700; color: #0F172A; line-height: 1.2; }
.kan-tp-head small { display: block; font-size: 10.5px; color: #64748B; margin-top: 1px; }
.kan-tp-close-x { width: 28px; height: 28px; border-radius: 7px; border: none; background: transparent; color: #64748B; font-size: 18px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; }
.kan-tp-close-x:hover { background: #F1F5F9; color: #0F172A; }
.kan-tp-body { padding: 14px 18px; overflow-y: auto; flex: 1 1 auto; min-height: 0; }
.kan-tp-hero { display: flex; align-items: center; justify-content: space-between; gap: 10px; background: linear-gradient(135deg, #F8FAFC, #EFF6FF); border: 1px solid #DBEAFE; border-radius: 10px; padding: 10px 13px; margin-bottom: 12px; flex-wrap: wrap; }
.kan-tp-gstin { font-family: monospace; font-size: 13.5px; font-weight: 800; color: #0F172A; letter-spacing: 0.04em; }
.kan-tp-badge { display: inline-flex; align-items: center; gap: 4px; font-size: 10.5px; font-weight: 700; padding: 3px 9px; border-radius: 999px; }
.kan-tp-badge.active { background: #DCFCE7; color: #166534; }
.kan-tp-badge.valid { background: #DBEAFE; color: #1E40AF; }
.kan-tp-badge.inactive { background: #FEE2E2; color: #991B1B; }
.kan-tp-top-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.85fr) minmax(0, 0.8fr); gap: 8px; margin-bottom: 12px; }
.kan-tp-tile { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 9px; padding: 9px 11px; min-width: 0; }
.kan-tp-tile-lbl { font-size: 10px; font-weight: 600; color: #64748B; text-transform: uppercase; letter-spacing: 0.03em; margin-bottom: 3px; display: flex; align-items: center; gap: 4px; }
.kan-tp-tile-val { font-size: 11.5px; font-weight: 700; color: #0F172A; line-height: 1.3; word-break: break-word; }
.kan-tp-table { border: 1px solid #E2E8F0; border-radius: 9px; overflow: hidden; }
.kan-tp-kv { display: grid; grid-template-columns: 150px minmax(0, 1fr); gap: 10px; padding: 8px 12px; border-bottom: 1px solid #F1F5F9; font-size: 11.3px; align-items: start; background: #FFFFFF; }
.kan-tp-kv:last-child { border-bottom: none; }
.kan-tp-kv:nth-child(even) { background: #FAFCFF; }
.kan-tp-kv span { color: #64748B; font-weight: 500; line-height: 1.4; }
.kan-tp-kv strong { color: #0F172A; font-weight: 600; line-height: 1.45; word-break: break-word; }
.kan-tp-foot { padding: 10px 18px; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; background: #F8FAFC; flex-shrink: 0; gap: 10px; }
@media (max-width: 600px) { .kan-tp-top-grid { grid-template-columns: 1fr; } .kan-tp-kv { grid-template-columns: 1fr; gap: 2px; } }
</style>

<div class="kan-exp-page">
    <!-- Header -->
    <div class="kan-exp-header">
        <div class="kan-exp-header-left">
            <a href="{{ route('purchase_expense.index') }}" class="kan-exp-back-btn" title="Back to Expenses">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-exp-title">{{ $isCloneMode ? 'Clone Expense' : ($isEdit ? 'Edit Expense' : 'Record Expense') }}</h1>
                <p class="kan-exp-subtitle">Capture expense details, GST treatment, taxes, and supporting receipts</p>
            </div>
        </div>
        <div class="kan-exp-header-actions">
            <a href="{{ route('purchase_expense.index') }}" class="kan-exp-btn-outline">Cancel</a>
            @if($isEdit)
                <a href="{{ route('purchase_expense.clone', $expense->id) }}" class="kan-exp-btn-outline" title="Clone this expense to next month">
                    <i class="bi bi-copy"></i> Clone
                </a>
            @endif
            <button type="button" class="kan-exp-btn-outline" onclick="submitExpense(true)">
                <i class="bi bi-plus-circle"></i> Save &amp; New
            </button>
            <button type="button" class="kan-exp-btn-primary" onclick="submitExpense(false)">
                <i class="bi bi-check2-circle"></i> {{ $isEdit ? 'Update Expense' : 'Save Expense' }}
            </button>
        </div>
    </div>

    @if($isCloneMode)
        <div class="kan-exp-clone-banner" id="kanCloneBanner" style="justify-content: space-between; transition: opacity 0.35s ease, transform 0.35s ease;">
            <span style="display: inline-flex; align-items: center; gap: 8px;">
                <i class="bi bi-info-circle-fill"></i>
                <span>Cloned from <strong>{{ $clonedFromInvoice }}</strong> — Date has been set to today (<strong>{{ \Carbon\Carbon::parse($dateVal)->format('M d, Y') }}</strong>). Review details, enter a new Invoice#, and click <strong>Save Expense</strong>.</span>
            </span>
            <button type="button" onclick="var b=document.getElementById('kanCloneBanner');if(b){b.style.opacity='0';setTimeout(function(){b.remove();},300);}" style="border:none;background:transparent;color:#1E40AF;font-size:18px;line-height:1;cursor:pointer;padding:0 2px;" title="Dismiss">&times;</button>
        </div>
        <script>
        setTimeout(function() {
            var b = document.getElementById('kanCloneBanner');
            if (b) { b.style.opacity = '0'; b.style.transform = 'translateY(-4px)'; setTimeout(function() { b.remove(); }, 350); }
        }, 5000);
        </script>
    @endif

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
        <!-- Left Column -->
        <div class="kan-exp-col">
            <!-- Expense Details Card -->
            <div class="kan-exp-card">
                <h2 class="kan-exp-card-title"><i class="bi bi-card-text" style="color: #2563EB;"></i> Expense Details</h2>
                <div class="kan-exp-row-3" style="margin-bottom: 10px;">
                    <div class="kan-exp-field">
                        <label class="kan-exp-label"><span class="kan-exp-label-main">Date <span class="req">*</span></span></label>
                        <div class="kan-date-picker-wrap" style="position: relative; height: 34px; width: 100%; cursor: pointer;" onclick="openExpDatePicker('expDateInput')">
                            <div style="position: absolute; inset: 0; display: flex; align-items: center; padding: 0 9px; border: 1px solid #CBD5E1; border-radius: 7px; background: #FFFFFF; pointer-events: none; gap: 6px; box-sizing: border-box;">
                                <i class="bi bi-calendar3" style="font-size: 12px; color: #475569;"></i>
                                <span id="expDateDisplay" style="font-size: 11.5px; font-weight: 500; color: #0F172A;">{{ \Carbon\Carbon::parse($dateVal)->format('M d, Y') }}</span>
                            </div>
                            <input type="date" id="expDateInput" value="{{ $dateVal }}" required style="position: absolute; inset: 0; opacity: 0; width: 100%; height: 100%; cursor: pointer; z-index: 5;" onchange="syncExpDateDisplay(this, 'expDateDisplay')">
                        </div>
                    </div>

                    <!-- Searchable Expense Account Dropdown with "+ Add New" -->
                    <div class="kan-exp-field">
                        <label class="kan-exp-label">
                            <span class="kan-exp-label-main">Expense Account <span class="req">*</span></span>
                            <a href="javascript:void(0)" onclick="toggleItemizeMode()" id="itemizeToggleLink" style="font-size: 10.5px; color: #2563EB; text-decoration: none; font-weight: 600;">
                                <i class="bi bi-list-ul"></i> {{ $isItemizedVal ? 'Single Line' : 'Itemize' }}
                            </a>
                        </label>
                        <input type="hidden" id="expAccountValue" value="{{ $accountVal }}">
                        <div class="kan-sdd" id="sddExpenseAccount">
                            <button type="button" class="kan-sdd-btn" onclick="toggleSdd('sddExpenseAccount', event)">
                                <span class="kan-sdd-label {{ $accountVal ? '' : 'kan-sdd-placeholder' }}" id="sddAccountLabel">{{ $accountVal ?: 'Select an account' }}</span>
                                <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                            </button>
                            <div class="kan-sdd-menu" onclick="event.stopPropagation()">
                                <div class="kan-sdd-search-wrap">
                                    <i class="bi bi-search"></i>
                                    <input type="text" class="kan-sdd-search" id="sddAccountSearch" placeholder="Search expense account..." oninput="filterSdd('sddExpenseAccount', this.value)">
                                </div>
                                <div class="kan-sdd-list" id="sddAccountList"></div>
                                <div class="kan-sdd-footer">
                                    <button type="button" class="kan-sdd-add-btn" onclick="openAddAccountModal()">
                                        <i class="bi bi-plus-circle"></i> Add New Expense Account
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label"><span class="kan-exp-label-main">Invoice# <span class="req">*</span></span></label>
                        <input type="text" id="expInvoiceNo" class="kan-exp-control" value="{{ $invoiceNoVal }}" placeholder="Enter invoice number">
                    </div>
                </div>

                <!-- Mileage Section -->
                <div id="expMileageSection" style="display: {{ $modeVal === 'mileage' ? 'block' : 'none' }}; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px; margin-bottom: 10px;">
                    <div class="kan-exp-row-3">
                        <div class="kan-exp-field">
                            <label class="kan-exp-label"><span class="kan-exp-label-main">Vehicle</span></label>
                            <select id="expMileageVehicle" class="kan-custom-select-source">
                                @foreach(['Car', 'Bike', 'Van', 'Truck'] as $veh)
                                    <option value="{{ $veh }}" {{ $mileageVehicleVal === $veh ? 'selected' : '' }}>{{ $veh }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="kan-exp-field">
                            <label class="kan-exp-label"><span class="kan-exp-label-main">Distance (km)</span></label>
                            <input type="number" id="expMileageDist" class="kan-exp-control" value="{{ $mileageDistVal }}" min="0" step="0.1" placeholder="0.0" oninput="calcMileageAmount()">
                        </div>
                        <div class="kan-exp-field">
                            <label class="kan-exp-label"><span class="kan-exp-label-main">Rate per km (₹)</span></label>
                            <input type="number" id="expMileageRate" class="kan-exp-control" value="{{ $mileageRateVal }}" min="0" step="0.01" oninput="calcMileageAmount()">
                        </div>
                    </div>
                </div>

                <!-- Single Amount Row -->
                <div id="expSingleAmountRow" class="kan-exp-row-3" style="margin-bottom: 10px; {{ $isItemizedVal ? 'display:none;' : '' }}">
                    <div class="kan-exp-field">
                        <label class="kan-exp-label"><span class="kan-exp-label-main">Amount <span class="req">*</span></span></label>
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
                        <label class="kan-exp-label"><span class="kan-exp-label-main">Paid Through <span class="req">*</span></span></label>
                        <select id="expPaidThroughSelect" class="kan-custom-select-source">
                            @foreach($paidThroughOptions as $pt)
                                <option value="{{ $pt }}" {{ $paidThroughVal === $pt ? 'selected' : '' }}>{{ $pt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label"><span class="kan-exp-label-main">Expense Type <span class="req">*</span></span></label>
                        <div class="kan-exp-radios">
                            <label><input type="radio" name="expType" value="Goods" {{ $expenseTypeVal === 'Goods' ? 'checked' : '' }} onchange="onExpenseTypeChange()"> Goods</label>
                            <label><input type="radio" name="expType" value="Services" {{ $expenseTypeVal === 'Services' ? 'checked' : '' }} onchange="onExpenseTypeChange()"> Services</label>
                        </div>
                    </div>
                </div>

                <!-- Itemized Table -->
                <div id="expItemizedWrap" style="display: {{ $isItemizedVal ? 'block' : 'none' }}; margin-bottom: 10px; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px; background: #F8FAFC;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 11px;">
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
                        <i class="bi bi-plus-lg"></i> Add Row
                    </button>
                </div>

                <div class="kan-exp-row-3">
                    <div class="kan-exp-field">
                        <label class="kan-exp-label"><span class="kan-exp-label-main" id="expHsnSacLabel">{{ $expenseTypeVal === 'Goods' ? 'HSN' : 'SAC' }}</span></label>
                        <input type="text" id="expHsnSacInput" class="kan-exp-control" value="{{ $hsnSacVal }}" placeholder="{{ $expenseTypeVal === 'Goods' ? 'Enter HSN code' : 'Enter SAC code' }}">
                    </div>

                    <!-- Searchable Vendor Dropdown with "+ Add New" -->
                    <div class="kan-exp-field">
                        <label class="kan-exp-label">
                            <span class="kan-exp-label-main">Vendor</span>
                            <a href="{{ url('contact/supplier') }}" style="font-size: 10.5px; color: #2563EB; text-decoration: none;" title="Open Vendors"><i class="bi bi-box-arrow-up-right"></i></a>
                        </label>
                        <input type="hidden" id="expSupplierValue" value="{{ $supplierIdVal ?: '' }}">
                        <div class="kan-sdd" id="sddVendor">
                            <button type="button" class="kan-sdd-btn" onclick="toggleSdd('sddVendor', event)">
                                <span class="kan-sdd-label {{ $selectedSupplierName ? '' : 'kan-sdd-placeholder' }}" id="sddVendorLabel">{{ $selectedSupplierName ?: 'Select vendor' }}</span>
                                <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                            </button>
                            <div class="kan-sdd-menu" onclick="event.stopPropagation()">
                                <div class="kan-sdd-search-wrap">
                                    <i class="bi bi-search"></i>
                                    <input type="text" class="kan-sdd-search" id="sddVendorSearch" placeholder="Search vendor..." oninput="filterSdd('sddVendor', this.value)">
                                </div>
                                <div class="kan-sdd-list" id="sddVendorList"></div>
                                <div class="kan-sdd-footer">
                                    <button type="button" class="kan-sdd-add-btn" onclick="openAddVendorModal()">
                                        <i class="bi bi-plus-circle"></i> Add New Vendor
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label"><span class="kan-exp-label-main">Customer Name</span></label>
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

            <!-- GST & Tax Details Card -->
            <div class="kan-exp-card">
                <h2 class="kan-exp-card-title"><i class="bi bi-percent" style="color: #2563EB;"></i> GST &amp; Tax Details</h2>
                <div class="kan-exp-row-2" style="margin-bottom: 10px;">
                    <div class="kan-exp-field">
                        <label class="kan-exp-label"><span class="kan-exp-label-main">GST Treatment <span class="req">*</span></span></label>
                        <select id="expGstTreatment" class="kan-custom-select-source" onchange="onGstTreatmentChange()">
                            @foreach($gstTreatments as $gt)
                                <option value="{{ $gt }}" {{ $gstTreatmentVal === $gt ? 'selected' : '' }}>{{ $gt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Vendor GSTIN + Get Taxpayer details (Right after GST Treatment) -->
                    <div class="kan-exp-field" id="expVendorGstinWrap">
                        <label class="kan-exp-label"><span class="kan-exp-label-main">Vendor GSTIN <span class="req">*</span></span></label>
                        <div class="kan-exp-gstin-row">
                            <input type="text" id="expVendorGstinInput" class="kan-exp-control" style="text-transform: uppercase; font-family: monospace;" value="{{ $vendorGstinVal }}" maxlength="15" placeholder="e.g. 27AAHCK3213D1ZY">
                            <button type="button" class="kan-exp-gstin-btn" id="getTaxpayerBtn" onclick="lookupGstinTaxpayer()">
                                <i class="bi bi-building-check"></i> Get Taxpayer details
                            </button>
                        </div>
                        <small id="expGstinError" style="display: none; color: #DC2626; font-size: 11px; margin-top: 2px;"></small>
                    </div>
                </div>

                <div class="kan-exp-row-2" style="margin-bottom: 10px;">
                    <div class="kan-exp-field" id="expSourceSupplyWrap">
                        <label class="kan-exp-label"><span class="kan-exp-label-main">Source of Supply <span class="req">*</span></span></label>
                        <select id="expSourceSupply" style="display:none;" onchange="updateDependentTaxOptions()">
                            <option value="">State/Province</option>
                            @foreach($indianStates as $st)
                                <option value="{{ $st }}" {{ $sourceStateVal === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                        <div class="kan-sdd" id="sddSourceSupply">
                            <button type="button" class="kan-sdd-btn" onclick="toggleSdd('sddSourceSupply', event)">
                                <span class="kan-sdd-label {{ $sourceStateVal ? '' : 'kan-sdd-placeholder' }}" id="sddSourceSupplyLabel">{{ $sourceStateVal ?: 'State/Province' }}</span>
                                <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                            </button>
                            <div class="kan-sdd-menu" onclick="event.stopPropagation()">
                                <div class="kan-sdd-search-wrap">
                                    <i class="bi bi-search"></i>
                                    <input type="text" class="kan-sdd-search" placeholder="Search state..." oninput="filterSdd('sddSourceSupply', this.value)">
                                </div>
                                <div class="kan-sdd-list" id="sddSourceSupplyList"></div>
                            </div>
                        </div>
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label"><span class="kan-exp-label-main">Destination of Supply <span class="req">*</span></span></label>
                        <select id="expDestSupply" style="display:none;" onchange="updateDependentTaxOptions()">
                            @foreach($indianStates as $st)
                                <option value="{{ $st }}" {{ $destStateVal === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                        <div class="kan-sdd" id="sddDestSupply">
                            <button type="button" class="kan-sdd-btn" onclick="toggleSdd('sddDestSupply', event)">
                                <span class="kan-sdd-label {{ $destStateVal ? '' : 'kan-sdd-placeholder' }}" id="sddDestSupplyLabel">{{ $destStateVal ?: 'State/Province' }}</span>
                                <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                            </button>
                            <div class="kan-sdd-menu" onclick="event.stopPropagation()">
                                <div class="kan-sdd-search-wrap">
                                    <i class="bi bi-search"></i>
                                    <input type="text" class="kan-sdd-search" placeholder="Search state..." oninput="filterSdd('sddDestSupply', this.value)">
                                </div>
                                <div class="kan-sdd-list" id="sddDestSupplyList"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="kan-exp-row-3" style="align-items: end;">
                    <div class="kan-exp-field">
                        <label class="kan-exp-label"><span class="kan-exp-label-main">Tax <span class="req">*</span></span></label>
                        <select id="expTaxSelect" style="display:none;" onchange="recalcExpSummary()"></select>
                        <div class="kan-sdd" id="sddTax">
                            <button type="button" class="kan-sdd-btn" onclick="toggleSdd('sddTax', event)">
                                <span class="kan-sdd-label" id="sddTaxLabel">Non-Taxable</span>
                                <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                            </button>
                            <div class="kan-sdd-menu" onclick="event.stopPropagation()">
                                <div class="kan-sdd-search-wrap">
                                    <i class="bi bi-search"></i>
                                    <input type="text" class="kan-sdd-search" id="sddTaxSearch" placeholder="Search tax (GST / IGST)..." oninput="filterSdd('sddTax', this.value)">
                                </div>
                                <div class="kan-sdd-list" id="sddTaxList"></div>
                            </div>
                        </div>
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label"><span class="kan-exp-label-main">Amount Is</span></label>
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

            <!-- Notes & Reporting Tags -->
            <div class="kan-exp-card">
                <div class="kan-exp-row-2">
                    <div class="kan-exp-field">
                        <label class="kan-exp-label">
                            <span class="kan-exp-label-main">Notes</span>
                            <span id="expNotesCount" style="font-size: 10px; color: #94A3B8;">{{ strlen($notesVal) }} / 500</span>
                        </label>
                        <textarea id="expNotesInput" class="kan-exp-textarea" maxlength="500" placeholder="Max. 500 characters" oninput="document.getElementById('expNotesCount').textContent = this.value.length + ' / 500'">{{ $notesVal }}</textarea>
                    </div>

                    <div class="kan-exp-field">
                        <label class="kan-exp-label"><span class="kan-exp-label-main">Reporting Tags (Associate Tags)</span></label>
                        <div class="kan-exp-tags-box" id="expTagsBox">
                            <input type="text" id="expTagInput" class="kan-exp-tag-input" placeholder="Type tag & press Enter..." onkeydown="handleExpTagKey(event)">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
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
                <div class="kan-exp-sum-row"><span id="expSumTaxLabel">Tax (0%)</span><strong id="expSumTax">INR 0.00</strong></div>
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

<!-- Modal 1: Add New Expense Account -->
<div class="kan-exp-modal-bg" id="addAccountModal" onclick="if(event.target===this)this.style.display='none'">
    <div class="kan-exp-modal-box" style="width: min(420px, 95vw);">
        <div class="kan-exp-modal-head">
            <h3>Add New Expense Account</h3>
            <button type="button" onclick="document.getElementById('addAccountModal').style.display='none'" style="border:none;background:transparent;font-size:20px;cursor:pointer;color:#64748B;">&times;</button>
        </div>
        <div class="kan-exp-modal-body">
            <div class="kan-exp-field">
                <label class="kan-exp-label"><span class="kan-exp-label-main">Account Name <span class="req">*</span></span></label>
                <input type="text" id="newAccountName" class="kan-exp-control" placeholder="e.g. Cloud Hosting Expense" onkeydown="if(event.key==='Enter')saveNewAccount()">
                <small id="newAccountErr" style="display:none;color:#DC2626;font-size:11px;margin-top:2px;"></small>
            </div>
        </div>
        <div class="kan-exp-modal-foot">
            <button type="button" class="kan-exp-btn-outline" onclick="document.getElementById('addAccountModal').style.display='none'">Cancel</button>
            <button type="button" class="kan-exp-btn-primary" onclick="saveNewAccount()">Save Account</button>
        </div>
    </div>
</div>

<!-- Modal 2: Add New Vendor -->
<div class="kan-exp-modal-bg" id="addVendorModal" onclick="if(event.target===this)this.style.display='none'">
    <div class="kan-exp-modal-box">
        <div class="kan-exp-modal-head">
            <h3>Add New Vendor</h3>
            <button type="button" onclick="document.getElementById('addVendorModal').style.display='none'" style="border:none;background:transparent;font-size:20px;cursor:pointer;color:#64748B;">&times;</button>
        </div>
        <div class="kan-exp-modal-body">
            <div class="kan-exp-row-2" style="margin-bottom: 10px;">
                <div class="kan-exp-field">
                    <label class="kan-exp-label"><span class="kan-exp-label-main">Vendor Name <span class="req">*</span></span></label>
                    <input type="text" id="newVendorName" class="kan-exp-control" placeholder="Company or person name">
                </div>
                <div class="kan-exp-field">
                    <label class="kan-exp-label"><span class="kan-exp-label-main">Contact Person</span></label>
                    <input type="text" id="newVendorContact" class="kan-exp-control" placeholder="Contact person">
                </div>
            </div>
            <div class="kan-exp-row-2" style="margin-bottom: 10px;">
                <div class="kan-exp-field">
                    <label class="kan-exp-label"><span class="kan-exp-label-main">Phone</span></label>
                    <input type="text" id="newVendorPhone" class="kan-exp-control" placeholder="+91 ...">
                </div>
                <div class="kan-exp-field">
                    <label class="kan-exp-label"><span class="kan-exp-label-main">Email</span></label>
                    <input type="email" id="newVendorEmail" class="kan-exp-control" placeholder="vendor@example.com">
                </div>
            </div>
            <div class="kan-exp-field" style="margin-bottom: 10px;">
                <label class="kan-exp-label"><span class="kan-exp-label-main">GSTIN</span></label>
                <input type="text" id="newVendorGstin" class="kan-exp-control" style="text-transform: uppercase; font-family: monospace;" maxlength="15" placeholder="e.g. 27AABCH7559R1ZP">
            </div>
            <div class="kan-exp-field">
                <label class="kan-exp-label"><span class="kan-exp-label-main">Address</span></label>
                <textarea id="newVendorAddress" class="kan-exp-textarea" placeholder="Vendor address"></textarea>
            </div>
            <small id="newVendorErr" style="display:none;color:#DC2626;font-size:11px;margin-top:6px;"></small>
        </div>
        <div class="kan-exp-modal-foot">
            <button type="button" class="kan-exp-btn-outline" onclick="document.getElementById('addVendorModal').style.display='none'">Cancel</button>
            <button type="button" class="kan-exp-btn-primary" onclick="saveNewVendor()">Save Vendor</button>
        </div>
    </div>
</div>

<!-- Modal 3: Taxpayer Details Popup -->
<div class="kan-exp-modal-bg" id="taxpayerModal" onclick="if(event.target===this)this.style.display='none'">
    <div class="kan-tp-box">
        <div class="kan-tp-head">
            <div class="kan-tp-head-left">
                <span class="kan-tp-head-ico"><i class="bi bi-shield-check"></i></span>
                <div>
                    <h3>Taxpayer Details</h3>
                    <small id="taxpayerModalSub">Verified GST registration summary</small>
                </div>
            </div>
            <button type="button" class="kan-tp-close-x" onclick="document.getElementById('taxpayerModal').style.display='none'" title="Close">&times;</button>
        </div>
        <div class="kan-tp-body" id="taxpayerModalBody"></div>
        <div class="kan-tp-foot">
            <span style="font-size: 10.5px; color: #64748B;" id="taxpayerAutoNote">
                <i class="bi bi-check-circle-fill" style="color: #10B981;"></i> Source of Supply synced automatically
            </span>
            <button type="button" class="kan-exp-btn-primary" style="height: 31px; padding: 0 16px; font-size: 11.5px;" onclick="document.getElementById('taxpayerModal').style.display='none'">Done</button>
        </div>
    </div>
</div>

<!-- Modal 4: Attachment Eye Preview -->
<div class="kan-exp-modal-bg" id="expPreviewModal" onclick="if(event.target===this)this.style.display='none'">
    <div class="kan-exp-modal-box" style="width: min(780px, 95vw);">
        <div class="kan-exp-modal-head">
            <h3 id="expPreviewTitle">Receipt Preview</h3>
            <div style="display:flex;gap:8px;align-items:center;">
                <a id="expPreviewOpen" href="#" target="_blank" class="kan-exp-btn-outline" style="height:28px;font-size:11px;"><i class="bi bi-box-arrow-up-right"></i> Open</a>
                <button type="button" onclick="document.getElementById('expPreviewModal').style.display='none'" style="border:none;background:transparent;font-size:20px;cursor:pointer;color:#64748B;">&times;</button>
            </div>
        </div>
        <div id="expPreviewBody" style="padding:16px;overflow:auto;text-align:center;background:#F8FAFC;min-height:260px;"></div>
    </div>
</div>

<script>
(function() {
    var isEdit = @json($isEdit);
    var editId = @json($isEdit ? $expense->id : null);
    var expenseAccounts = @json(array_values($expenseAccounts));
    var suppliersList = @json(array_values($suppliersMap->toArray()));
    var suppliersMap = @json($suppliersMap);
    var existingAttachments = @json($attachmentsVal);
    var initialTaxLabel = @json($taxLabelVal);
    var initialItems = @json($itemsVal);
    var isItemized = @json($isItemizedVal);
    var currentMode = @json($modeVal);
    var tags = @json($tagsVal);
    var newFiles = [];
    var removedPaths = [];
    var lastTaxpayerData = null;

    // --- Searchable Dropdown Engine (Expense Account & Vendor) ---
    function renderSddAccount(filter) {
        filter = (filter || '').toLowerCase().trim();
        var current = document.getElementById('expAccountValue').value;
        var list = document.getElementById('sddAccountList');
        var matches = expenseAccounts.filter(function(a) { return !filter || a.toLowerCase().indexOf(filter) !== -1; });
        if (!matches.length) {
            list.innerHTML = '<div class="kan-sdd-empty">No matching accounts found</div>';
            return;
        }
        list.innerHTML = matches.map(function(a) {
            var sel = (a === current) ? ' selected' : '';
            var safe = a.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');
            var jsSafe = a.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
            return '<div class="kan-sdd-item' + sel + '" onclick="selectSddAccount(\'' + jsSafe + '\')"><span>' + safe + '</span><i class="bi bi-check2 kan-sdd-tick"></i></div>';
        }).join('');
    }

    function renderSddVendor(filter) {
        filter = (filter || '').toLowerCase().trim();
        var current = String(document.getElementById('expSupplierValue').value || '');
        var list = document.getElementById('sddVendorList');
        var matches = suppliersList.filter(function(v) {
            return !filter || (v.name || '').toLowerCase().indexOf(filter) !== -1 || (v.gstin || '').toLowerCase().indexOf(filter) !== -1;
        });
        if (!matches.length) {
            list.innerHTML = '<div class="kan-sdd-empty">No matching vendors found</div>';
            return;
        }
        list.innerHTML = matches.map(function(v) {
            var sel = (String(v.id) === current) ? ' selected' : '';
            var safe = (v.name || '').replace(/&/g, '&amp;').replace(/</g, '&lt;');
            var sub = v.gstin ? ' <small style="color:#64748B;">(' + v.gstin + ')</small>' : '';
            return '<div class="kan-sdd-item' + sel + '" onclick="selectSddVendor(' + v.id + ')"><span>' + safe + sub + '</span><i class="bi bi-check2 kan-sdd-tick"></i></div>';
        }).join('');
    }

    var supplyStatesList = @json(array_values($indianStates));

    function renderSddSupply(kind, filter) {
        filter = (filter || '').toLowerCase().trim();
        var isSource = (kind === 'source');
        var selEl = document.getElementById(isSource ? 'expSourceSupply' : 'expDestSupply');
        var list = document.getElementById(isSource ? 'sddSourceSupplyList' : 'sddDestSupplyList');
        if (!selEl || !list) return;
        var current = String(selEl.value || '');
        var opts = isSource ? [''].concat(supplyStatesList) : supplyStatesList.slice();
        var matches = opts.filter(function(st) {
            var label = st || 'State/Province';
            return !filter || label.toLowerCase().indexOf(filter) !== -1;
        });
        if (!matches.length) {
            list.innerHTML = '<div class="kan-sdd-empty">No matching states found</div>';
            return;
        }
        list.innerHTML = matches.map(function(st) {
            var label = st || 'State/Province';
            var sel = (st === current) ? ' selected' : '';
            var safe = label.replace(/&/g, '&amp;').replace(/</g, '&lt;');
            var jsVal = st.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
            return '<div class="kan-sdd-item' + sel + '" onclick="selectSddSupply(\'' + kind + '\',\'' + jsVal + '\')"><span>' + safe + '</span><i class="bi bi-check2 kan-sdd-tick"></i></div>';
        }).join('');
    }

    window.selectSddSupply = function(kind, val) {
        var isSource = (kind === 'source');
        var selEl = document.getElementById(isSource ? 'expSourceSupply' : 'expDestSupply');
        var lblEl = document.getElementById(isSource ? 'sddSourceSupplyLabel' : 'sddDestSupplyLabel');
        var wrapEl = document.getElementById(isSource ? 'sddSourceSupply' : 'sddDestSupply');
        if (selEl) selEl.value = val || '';
        if (lblEl) {
            lblEl.textContent = val || 'State/Province';
            lblEl.classList.toggle('kan-sdd-placeholder', !val);
        }
        if (wrapEl) wrapEl.classList.remove('open');
        updateDependentTaxOptions();
    };

    window.syncSupplyDropdownLabel = function(kind) {
        var isSource = (kind === 'source');
        var selEl = document.getElementById(isSource ? 'expSourceSupply' : 'expDestSupply');
        var lblEl = document.getElementById(isSource ? 'sddSourceSupplyLabel' : 'sddDestSupplyLabel');
        if (!selEl || !lblEl) return;
        var val = selEl.value || '';
        lblEl.textContent = val || 'State/Province';
        lblEl.classList.toggle('kan-sdd-placeholder', !val);
    };

    window.toggleSdd = function(id, e) {
        if (e) e.stopPropagation();
        var el = document.getElementById(id);
        var wasOpen = el.classList.contains('open');
        document.querySelectorAll('.kan-sdd.open').forEach(function(x) { x.classList.remove('open'); });
        if (!wasOpen) {
            el.classList.add('open');
            var inp = el.querySelector('.kan-sdd-search');
            if (inp) { inp.value = ''; setTimeout(function() { inp.focus(); }, 30); }
            if (id === 'sddExpenseAccount') renderSddAccount('');
            if (id === 'sddVendor') renderSddVendor('');
            if (id === 'sddTax') renderSddTax('');
            if (id === 'sddSourceSupply') renderSddSupply('source', '');
            if (id === 'sddDestSupply') renderSddSupply('dest', '');
        }
    };

    window.filterSdd = function(id, val) {
        if (id === 'sddExpenseAccount') renderSddAccount(val);
        if (id === 'sddVendor') renderSddVendor(val);
        if (id === 'sddTax') renderSddTax(val);
        if (id === 'sddSourceSupply') renderSddSupply('source', val);
        if (id === 'sddDestSupply') renderSddSupply('dest', val);
    };

    var currentTaxOptions = [];
    function renderSddTax(filter) {
        filter = (filter || '').toLowerCase().trim();
        var taxSel = document.getElementById('expTaxSelect');
        var current = taxSel ? taxSel.value : '';
        var list = document.getElementById('sddTaxList');
        if (!list) return;
        var matches = currentTaxOptions.filter(function(o) { return !filter || o.label.toLowerCase().indexOf(filter) !== -1; });
        if (!matches.length) {
            list.innerHTML = '<div class="kan-sdd-empty">No matching tax options</div>';
            return;
        }
        list.innerHTML = matches.map(function(o) {
            var sel = (o.label === current) ? ' selected' : '';
            var safe = o.label.replace(/&/g, '&amp;').replace(/</g, '&lt;');
            var jsSafe = o.label.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
            return '<div class="kan-sdd-item' + sel + '" onclick="selectSddTax(\'' + jsSafe + '\')"><span>' + safe + '</span><i class="bi bi-check2 kan-sdd-tick"></i></div>';
        }).join('');
    }

    window.selectSddTax = function(label) {
        var taxSel = document.getElementById('expTaxSelect');
        if (taxSel) taxSel.value = label;
        var lbl = document.getElementById('sddTaxLabel');
        if (lbl) lbl.textContent = label;
        document.getElementById('sddTax').classList.remove('open');
        recalcExpSummary();
    };

    window.selectSddAccount = function(name) {
        document.getElementById('expAccountValue').value = name;
        var lbl = document.getElementById('sddAccountLabel');
        lbl.textContent = name;
        lbl.classList.remove('kan-sdd-placeholder');
        document.getElementById('sddExpenseAccount').classList.remove('open');
    };

    window.selectSddVendor = function(id) {
        var v = suppliersMap[id];
        document.getElementById('expSupplierValue').value = id;
        var lbl = document.getElementById('sddVendorLabel');
        lbl.textContent = v ? v.name : 'Select vendor';
        lbl.classList.toggle('kan-sdd-placeholder', !v);
        document.getElementById('sddVendor').classList.remove('open');
        if (v && v.gstin) {
            document.getElementById('expVendorGstinInput').value = v.gstin;
            document.getElementById('expGstTreatment').value = 'Registered Business - Regular';
            onGstTreatmentChange();
        }
    };

    document.addEventListener('click', function() {
        document.querySelectorAll('.kan-sdd.open').forEach(function(x) { x.classList.remove('open'); });
    });

    // --- Add New Expense Account Modal ---
    window.openAddAccountModal = function() {
        document.getElementById('sddExpenseAccount').classList.remove('open');
        document.getElementById('newAccountName').value = '';
        document.getElementById('newAccountErr').style.display = 'none';
        document.getElementById('addAccountModal').style.display = 'flex';
        setTimeout(function() { document.getElementById('newAccountName').focus(); }, 50);
    };

    window.saveNewAccount = function() {
        var name = (document.getElementById('newAccountName').value || '').trim();
        var err = document.getElementById('newAccountErr');
        if (!name) { err.textContent = 'Account name is required.'; err.style.display = 'block'; return; }
        fetch('{{ route("purchase_expense.accounts.store") }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({ name: name })
        }).then(function(r) { return r.json().then(function(d) { return { ok: r.ok, data: d }; }); })
        .then(function(res) {
            if (!res.ok || !res.data.success) {
                err.textContent = (res.data && res.data.errors && res.data.errors.name ? res.data.errors.name[0] : (res.data.message || 'Could not add account.'));
                err.style.display = 'block';
                return;
            }
            expenseAccounts.push(res.data.name);
            expenseAccounts.sort();
            selectSddAccount(res.data.name);
            document.getElementById('addAccountModal').style.display = 'none';
            if (typeof toastr !== 'undefined') toastr.success(res.data.message);
        });
    };

    // --- Add New Vendor Modal ---
    window.openAddVendorModal = function() {
        document.getElementById('sddVendor').classList.remove('open');
        ['newVendorName', 'newVendorContact', 'newVendorPhone', 'newVendorEmail', 'newVendorGstin', 'newVendorAddress'].forEach(function(id) {
            document.getElementById(id).value = '';
        });
        document.getElementById('newVendorErr').style.display = 'none';
        document.getElementById('addVendorModal').style.display = 'flex';
        setTimeout(function() { document.getElementById('newVendorName').focus(); }, 50);
    };

    window.saveNewVendor = function() {
        var name = (document.getElementById('newVendorName').value || '').trim();
        var err = document.getElementById('newVendorErr');
        if (!name) { err.textContent = 'Vendor Name is required.'; err.style.display = 'block'; return; }
        fetch('{{ route("purchase_expense.vendors.store") }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({
                name: name,
                business_name: document.getElementById('newVendorContact').value,
                mobile: document.getElementById('newVendorPhone').value,
                email: document.getElementById('newVendorEmail').value,
                tax_number: document.getElementById('newVendorGstin').value,
                address: document.getElementById('newVendorAddress').value
            })
        }).then(function(r) { return r.json().then(function(d) { return { ok: r.ok, data: d }; }); })
        .then(function(res) {
            if (!res.ok || !res.data.success) {
                err.textContent = (res.data && res.data.message) || 'Could not create vendor.';
                err.style.display = 'block';
                return;
            }
            var v = res.data.vendor;
            suppliersMap[v.id] = v;
            suppliersList.push(v);
            suppliersList.sort(function(a, b) { return a.name.localeCompare(b.name); });
            selectSddVendor(v.id);
            document.getElementById('addVendorModal').style.display = 'none';
            if (typeof toastr !== 'undefined') toastr.success(res.data.message);
        });
    };

    // --- GST Treatment & Get Taxpayer Details ---
    window.onGstTreatmentChange = function() {
        var gst = document.getElementById('expGstTreatment').value;
        var showGstin = ['Registered Business - Regular', 'Registered Business - Composition', 'Special Economic Zone', 'Deemed Export'].indexOf(gst) !== -1;
        document.getElementById('expVendorGstinWrap').style.display = showGstin ? 'block' : 'none';
        updateDependentTaxOptions();
    };

    window.lookupGstinTaxpayer = function() {
        var gstin = (document.getElementById('expVendorGstinInput').value || '').trim().toUpperCase();
        var err = document.getElementById('expGstinError');
        err.style.display = 'none';
        if (!gstin) {
            err.textContent = 'Please enter a GSTIN before fetching taxpayer details.';
            err.style.display = 'block';
            return;
        }
        var btn = document.getElementById('getTaxpayerBtn');
        var oldHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = 'Checking...';

        fetch('{{ route("purchase_expense.gstin_lookup") }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
            body: JSON.stringify({ gstin: gstin })
        }).then(function(r) { return r.json().then(function(d) { return { ok: r.ok, data: d }; }); })
        .then(function(res) {
            btn.disabled = false;
            btn.innerHTML = oldHtml;
            if (!res.ok || !res.data.success) {
                err.textContent = (res.data && res.data.message) || 'Invalid GSTIN or lookup unsuccessful.';
                err.style.display = 'block';
                return;
            }
            var d = res.data.data;
            lastTaxpayerData = d;

            // Auto-apply GSTIN & Source of Supply immediately
            if (d.state_option) {
                var srcSel = document.getElementById('expSourceSupply');
                srcSel.value = d.state_option;
                if (typeof window.syncSupplyDropdownLabel === 'function') window.syncSupplyDropdownLabel('source');
                updateDependentTaxOptions();
            }

            var cleanCsv = function(s) {
                return String(s || '—').replace(/,(\S)/g, ', $1').replace(/\s+/g, ' ').trim();
            };
            var badgeCls = d.status === 'Active' ? 'active' : (d.status === 'Format Valid' ? 'valid' : 'inactive');
            var badgeIcon = d.status === 'Active' ? 'bi-check-circle-fill' : 'bi-info-circle-fill';
            var apiNotice = res.data.needs_api_key
                ? '<div style="margin-top:10px;padding:8px 11px;background:#FFF7ED;border:1px solid #FED7AA;border-radius:8px;font-size:10.8px;color:#9A3412;display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">' +
                    '<span>Add <code>GSTIN_API_KEY</code> in <code>.env</code> for live lookup.</span>' +
                    '<a href="' + (res.data.portal_url || 'https://services.gst.gov.in/services/searchtp') + '" target="_blank" rel="noopener" style="color:#1D4ED8;font-weight:600;text-decoration:none;"><i class="bi bi-box-arrow-up-right"></i> Verify on GST Portal</a>' +
                  '</div>'
                : '';

            document.getElementById('taxpayerModalSub').textContent = 'Source: ' + res.data.source;
            document.getElementById('taxpayerModalBody').innerHTML =
                '<div class="kan-tp-hero">' +
                    '<div>' +
                        '<div style="font-size:9.5px;font-weight:600;color:#64748B;text-transform:uppercase;letter-spacing:0.04em;">GSTIN / UIN</div>' +
                        '<div class="kan-tp-gstin">' + d.gstin + '</div>' +
                    '</div>' +
                    '<span class="kan-tp-badge ' + badgeCls + '"><i class="bi ' + badgeIcon + '"></i> ' + d.status + '</span>' +
                '</div>' +
                '<div class="kan-tp-top-grid">' +
                    '<div class="kan-tp-tile">' +
                        '<div class="kan-tp-tile-lbl"><i class="bi bi-building" style="color:#2563EB;"></i> Legal Name</div>' +
                        '<div class="kan-tp-tile-val">' + cleanCsv(d.company_name) + '</div>' +
                    '</div>' +
                    '<div class="kan-tp-tile">' +
                        '<div class="kan-tp-tile-lbl"><i class="bi bi-calendar3" style="color:#7C3AED;"></i> Registered On</div>' +
                        '<div class="kan-tp-tile-val">' + (d.registration_date || '—') + '</div>' +
                    '</div>' +
                    '<div class="kan-tp-tile">' +
                        '<div class="kan-tp-tile-lbl"><i class="bi bi-patch-check" style="color:#059669;"></i> Taxpayer Type</div>' +
                        '<div class="kan-tp-tile-val">' + (d.taxpayer_type || 'Regular') + '</div>' +
                    '</div>' +
                '</div>' +
                '<div class="kan-tp-table">' +
                    '<div class="kan-tp-kv"><span>Business Trade Name</span><strong>' + cleanCsv(d.trade_name) + '</strong></div>' +
                    '<div class="kan-tp-kv"><span>Constitution</span><strong>' + cleanCsv(d.constitution) + '</strong></div>' +
                    '<div class="kan-tp-kv"><span>e-Invoicing</span><strong>' + (d.einvoicing || '—') + '</strong></div>' +
                    '<div class="kan-tp-kv"><span>Centre Jurisdiction</span><strong>' + cleanCsv(d.centre_jurisdiction) + '</strong></div>' +
                    '<div class="kan-tp-kv"><span>State Jurisdiction</span><strong>' + cleanCsv(d.state_jurisdiction) + '</strong></div>' +
                    (d.address ? '<div class="kan-tp-kv"><span>Principal Address</span><strong>' + cleanCsv(d.address) + '</strong></div>' : '') +
                '</div>' +
                apiNotice;
            var modal = document.getElementById('taxpayerModal');
            modal.style.display = 'flex';
            document.getElementById('taxpayerModalBody').scrollTop = 0;
        })
        .catch(function() {
            btn.disabled = false;
            btn.innerHTML = oldHtml;
            err.textContent = 'Unable to verify GSTIN right now. Please try again.';
            err.style.display = 'block';
        });
    };

    window.applyTaxpayerDetails = function() {
        if (lastTaxpayerData) {
            document.getElementById('expVendorGstinInput').value = lastTaxpayerData.gstin;
            if (lastTaxpayerData.state_option) {
                var srcSel = document.getElementById('expSourceSupply');
                srcSel.value = lastTaxpayerData.state_option;
                if (typeof window.syncSupplyDropdownLabel === 'function') window.syncSupplyDropdownLabel('source');
                updateDependentTaxOptions();
            }
            if (lastTaxpayerData.vendor_id && suppliersMap[lastTaxpayerData.vendor_id]) {
                selectSddVendor(lastTaxpayerData.vendor_id);
            }
        }
        document.getElementById('taxpayerModal').style.display = 'none';
        if (typeof toastr !== 'undefined') toastr.success('Taxpayer details & Source of Supply applied to form.');
    };

    // --- Date, Mode, Type, Tax, Itemize, Tags, Files ---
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
        if (d > 0 || r > 0) document.getElementById('expAmountInput').value = (d * r).toFixed(2);
        recalcExpSummary();
    };
    window.onExpenseTypeChange = function() {
        var sel = document.querySelector('input[name="expType"]:checked')?.value || 'Services';
        document.getElementById('expHsnSacLabel').textContent = (sel === 'Goods') ? 'HSN' : 'SAC';
        document.getElementById('expHsnSacInput').placeholder = (sel === 'Goods') ? 'Enter HSN code' : 'Enter SAC code';
    };

    window.updateDependentTaxOptions = function(preferredLabel) {
        var gst = document.getElementById('expGstTreatment').value;
        var src = document.getElementById('expSourceSupply').value;
        var dst = document.getElementById('expDestSupply').value;
        var noGst = (gst === 'Unregistered Business' || gst === 'Overseas');
        document.getElementById('expSourceSupplyWrap').style.opacity = noGst ? '0.55' : '1';
        var opts = noGst
            ? [{ label: 'Non-Taxable (0%)', rate: 0 }, { label: 'Out of Scope (0%)', rate: 0 }]
            : [
                { label: 'Non-Taxable', rate: 0 },
                { label: 'GST 0%', rate: 0 },
                { label: 'GST 5%', rate: 5 },
                { label: 'GST 12%', rate: 12 },
                { label: 'GST 18%', rate: 18 },
                { label: 'GST 28%', rate: 28 },
                { label: 'IGST 0%', rate: 0 },
                { label: 'IGST 5%', rate: 5 },
                { label: 'IGST 12%', rate: 12 },
                { label: 'IGST 18%', rate: 18 },
                { label: 'IGST 28%', rate: 28 },
            ];
        currentTaxOptions = opts;
        var taxSel = document.getElementById('expTaxSelect');
        var prev = preferredLabel || taxSel.value || opts[0].label;
        var exists = opts.some(function(o) { return o.label === prev; });
        var chosen = exists ? prev : opts[0].label;
        taxSel.innerHTML = opts.map(function(o) {
            return '<option value="' + o.label + '" data-rate="' + o.rate + '"' + (o.label === chosen ? ' selected' : '') + '>' + o.label + '</option>';
        }).join('');
        taxSel.value = chosen;
        var lbl = document.getElementById('sddTaxLabel');
        if (lbl) lbl.textContent = chosen;
        renderSddTax('');
        recalcExpSummary();
    };

    window.toggleItemizeMode = function() {
        isItemized = !isItemized;
        document.getElementById('expSingleAmountRow').style.display = isItemized ? 'none' : '';
        document.getElementById('expItemizedWrap').style.display = isItemized ? 'block' : 'none';
        document.getElementById('itemizeToggleLink').innerHTML = isItemized ? '<i class="bi bi-arrow-left"></i> Single Line' : '<i class="bi bi-list-ul"></i> Itemize';
        if (isItemized && document.querySelectorAll('#expItemizedBody tr').length === 0) addExpItemRow();
        recalcExpSummary();
    };
    var itemRowSeq = 0;
    window.renderRowAccountList = function(rowId, filter) {
        filter = (filter || '').toLowerCase().trim();
        var sdd = document.getElementById(rowId);
        if (!sdd) return;
        var current = sdd.parentElement.querySelector('.exp-it-acc').value || '';
        var list = sdd.querySelector('.kan-sdd-list');
        var matches = expenseAccounts.filter(function(a) { return !filter || a.toLowerCase().indexOf(filter) !== -1; });
        if (!matches.length) {
            list.innerHTML = '<div class="kan-sdd-empty">No matching accounts</div>';
            return;
        }
        list.innerHTML = matches.map(function(a) {
            var sel = (a === current) ? ' selected' : '';
            var safe = a.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;');
            var jsSafe = a.replace(/\\/g, '\\\\').replace(/'/g, "\\'");
            return '<div class="kan-sdd-item' + sel + '" onclick="selectRowAccount(\'' + rowId + '\', \'' + jsSafe + '\')"><span>' + safe + '</span><i class="bi bi-check2 kan-sdd-tick"></i></div>';
        }).join('');
    };
    window.toggleRowAccountSdd = function(rowId, e) {
        if (e) e.stopPropagation();
        var el = document.getElementById(rowId);
        var wasOpen = el.classList.contains('open');
        document.querySelectorAll('.kan-sdd.open').forEach(function(x) { x.classList.remove('open'); });
        if (!wasOpen) {
            el.classList.add('open');
            var inp = el.querySelector('.kan-sdd-search');
            if (inp) { inp.value = ''; setTimeout(function() { inp.focus(); }, 30); }
            renderRowAccountList(rowId, '');
        }
    };
    window.selectRowAccount = function(rowId, name) {
        var sdd = document.getElementById(rowId);
        if (!sdd) return;
        var hidden = sdd.parentElement.querySelector('.exp-it-acc');
        if (hidden) hidden.value = name;
        var lbl = sdd.querySelector('.kan-sdd-label');
        if (lbl) { lbl.textContent = name; lbl.classList.remove('kan-sdd-placeholder'); }
        sdd.classList.remove('open');
    };
    window.addExpItemRow = function(item) {
        item = item || {};
        itemRowSeq++;
        var rowId = 'expRowAcc_' + itemRowSeq;
        var accVal = item.account || '';
        var safeLabel = accVal ? accVal.replace(/&/g, '&amp;').replace(/</g, '&lt;') : 'Select account';
        var tbody = document.getElementById('expItemizedBody');
        var tr = document.createElement('tr');
        tr.innerHTML =
            '<td style="padding:4px;min-width:190px;">' +
                '<input type="hidden" class="exp-it-acc" value="' + String(accVal).replace(/"/g, '&quot;') + '">' +
                '<div class="kan-sdd" id="' + rowId + '">' +
                    '<button type="button" class="kan-sdd-btn" style="height:30px;" onclick="toggleRowAccountSdd(\'' + rowId + '\', event)">' +
                        '<span class="kan-sdd-label' + (accVal ? '' : ' kan-sdd-placeholder') + '">' + safeLabel + '</span>' +
                        '<i class="bi bi-chevron-down" style="font-size:10px;color:#64748B;"></i>' +
                    '</button>' +
                    '<div class="kan-sdd-menu" onclick="event.stopPropagation()">' +
                        '<div class="kan-sdd-search-wrap"><i class="bi bi-search"></i><input type="text" class="kan-sdd-search" placeholder="Search account..." oninput="renderRowAccountList(\'' + rowId + '\', this.value)"></div>' +
                        '<div class="kan-sdd-list"></div>' +
                    '</div>' +
                '</div>' +
            '</td>' +
            '<td style="padding:4px;"><input type="text" class="kan-exp-control exp-it-note" style="height:30px!important;" value="' + String(item.notes || '').replace(/"/g, '&quot;') + '" placeholder="Description"></td>' +
            '<td style="padding:4px;"><input type="number" class="kan-exp-control exp-it-amt" style="height:30px!important;text-align:right;" value="' + (item.amount != null ? item.amount : '') + '" min="0" step="0.01" placeholder="0.00" oninput="recalcExpSummary()"></td>' +
            '<td style="padding:4px;text-align:center;"><button type="button" onclick="this.closest(\'tr\').remove();recalcExpSummary();" class="kan-exp-icon-btn del"><i class="bi bi-trash"></i></button></td>';
        tbody.appendChild(tr);
        recalcExpSummary();
    };
    window.recalcExpSummary = function() {
        var cur = document.getElementById('expCurrencySelect').value || 'INR';
        var base = 0;
        if (isItemized) document.querySelectorAll('#expItemizedBody .exp-it-amt').forEach(function(i) { base += parseFloat(i.value) || 0; });
        else base = parseFloat(document.getElementById('expAmountInput').value) || 0;
        var taxSel = document.getElementById('expTaxSelect');
        var opt = taxSel.options[taxSel.selectedIndex];
        var taxRate = opt ? (parseFloat(opt.dataset.rate) || 0) : 0;
        var taxLabel = opt ? opt.value : 'Non-Taxable';
        var amountIs = document.querySelector('input[name="expAmountIs"]:checked')?.value || 'Tax Exclusive';
        var rc = document.getElementById('expReverseCharge').checked;
        var taxable = base, taxAmt = 0, total = base;
        if (taxRate > 0) {
            if (amountIs === 'Tax Inclusive') { taxable = base / (1 + taxRate / 100); taxAmt = base - taxable; total = base; }
            else { taxable = base; taxAmt = base * (taxRate / 100); total = base + taxAmt; }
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
        } else splitRow.style.display = 'none';
        document.getElementById('expSumRcRow').style.display = rc ? 'flex' : 'none';
    };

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

    var dz = document.getElementById('expDropzone');
    dz.addEventListener('dragover', function(e) { e.preventDefault(); dz.classList.add('dragover'); });
    dz.addEventListener('dragleave', function() { dz.classList.remove('dragover'); });
    dz.addEventListener('drop', function(e) { e.preventDefault(); dz.classList.remove('dragover'); handleExpFilesSelected(e.dataTransfer.files); });
    window.handleExpFilesSelected = function(fileList) {
        Array.from(fileList || []).forEach(function(f) {
            if (f.size > 10 * 1024 * 1024) { if (typeof toastr !== 'undefined') toastr.error(f.name + ' exceeds 10MB limit.'); return; }
            newFiles.push(f);
        });
        renderFileList();
    };
    window.previewExpenseFile = function(url, name, mime) {
        var safeName = name || 'Receipt Preview';
        document.getElementById('expPreviewTitle').textContent = safeName;
        document.getElementById('expPreviewOpen').href = url;
        var body = document.getElementById('expPreviewBody');
        var ext = (mime || (safeName.indexOf('.') !== -1 ? safeName.split('.').pop() : '') || (url.indexOf('.') !== -1 ? url.split('?')[0].split('.').pop() : '')).toLowerCase();
        if (ext.indexOf('image/') === 0 || ['png', 'jpg', 'jpeg', 'webp', 'gif'].indexOf(ext) !== -1) body.innerHTML = '<img src="' + url + '" style="max-width:100%;max-height:70vh;border-radius:6px;">';
        else if (ext === 'application/pdf' || ext === 'pdf') body.innerHTML = '<iframe src="' + url + '" style="width:100%;height:70vh;border:none;"></iframe>';
        else body.innerHTML = '<p style="color:#475569;margin:40px 0;">Preview not available.</p><a href="' + url + '" target="_blank" class="kan-exp-btn-primary">Download File</a>';
        document.getElementById('expPreviewModal').style.display = 'flex';
    };
    window.previewExistingAtt = function(idx) {
        var att = existingAttachments[idx];
        if (!att) return;
        var url = att.url || ('/' + (att.path || '').replace(/^\/+/, ''));
        window.previewExpenseFile(url, att.name || 'Receipt', att.mime || '');
    };
    window.previewNewFile = function(idx) {
        var f = newFiles[idx];
        if (!f) return;
        var blobUrl = URL.createObjectURL(f);
        window.previewExpenseFile(blobUrl, f.name || 'Receipt', f.type || '');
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
            var row = document.createElement('div');
            row.className = 'kan-exp-file-item';
            var label = document.createElement('span');
            label.className = 'kan-exp-file-name';
            label.innerHTML = '<i class="bi bi-file-earmark-check" style="color:#059669;margin-right:4px;"></i>';
            label.appendChild(document.createTextNode(att.name || 'Receipt'));
            var actions = document.createElement('div');
            actions.style.cssText = 'display:flex;gap:4px;';
            actions.innerHTML = '<button type="button" class="kan-exp-icon-btn" title="View" onclick="previewExistingAtt(' + idx + ')"><i class="bi bi-eye"></i></button><button type="button" class="kan-exp-icon-btn del" title="Remove" onclick="removeExistingAtt(' + idx + ')"><i class="bi bi-trash"></i></button>';
            row.appendChild(label);
            row.appendChild(actions);
            list.appendChild(row);
        });
        newFiles.forEach(function(f, idx) {
            var row = document.createElement('div');
            row.className = 'kan-exp-file-item';
            var label = document.createElement('span');
            label.className = 'kan-exp-file-name';
            label.innerHTML = '<i class="bi bi-file-earmark-arrow-up" style="color:#2563EB;margin-right:4px;"></i>';
            label.appendChild(document.createTextNode(f.name || 'Receipt'));
            var actions = document.createElement('div');
            actions.style.cssText = 'display:flex;gap:4px;';
            actions.innerHTML = '<button type="button" class="kan-exp-icon-btn" title="View" onclick="previewNewFile(' + idx + ')"><i class="bi bi-eye"></i></button><button type="button" class="kan-exp-icon-btn del" title="Remove" onclick="removeNewFile(' + idx + ')"><i class="bi bi-trash"></i></button>';
            row.appendChild(label);
            row.appendChild(actions);
            list.appendChild(row);
        });
    }

    window.submitExpense = function(saveAndNew) {
        var acc = document.getElementById('expAccountValue').value;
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
        fd.append('supplier_id', document.getElementById('expSupplierValue').value || '');
        fd.append('customer_id', document.getElementById('expCustomerSelect').value || '');
        fd.append('gst_treatment', document.getElementById('expGstTreatment').value);
        fd.append('vendor_gstin', document.getElementById('expVendorGstinInput').value || '');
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
                items.push({ account: tr.querySelector('.exp-it-acc').value, notes: tr.querySelector('.exp-it-note').value, amount: parseFloat(tr.querySelector('.exp-it-amt').value) || 0 });
            });
        }
        fd.append('itemized_json', JSON.stringify(items));
        newFiles.forEach(function(f) { fd.append('attachments[]', f); });

        var url = isEdit ? ('{{ url("purchase/expenses") }}/' + editId) : '{{ route("purchase_expense.store") }}';
        fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }, body: fd })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.success) {
                if (typeof toastr !== 'undefined') toastr.success(data.message);
                window.location.href = data.redirect || '{{ route("purchase_expense.index") }}';
            } else {
                var msg = (data && data.message) || 'Failed to save expense.';
                if (data && data.errors) { var fk = Object.keys(data.errors)[0]; if (fk) msg = data.errors[fk][0]; }
                if (typeof toastr !== 'undefined') toastr.error(msg);
            }
        });
    };

    // Init
    if (isItemized && initialItems.length) initialItems.forEach(function(it) { addExpItemRow(it); });
    renderTags();
    renderFileList();
    onGstTreatmentChange();
    if (initialTaxLabel) updateDependentTaxOptions(initialTaxLabel);
})();
</script>
@endsection
