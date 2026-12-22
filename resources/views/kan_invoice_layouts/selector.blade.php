{{-- KAN selectable invoice-entry layouts v1. No accounting fields or routes are changed. --}}
<div class="kan-invoice-layout-selector" hidden data-user-key="{{ auth()->id() ?? 'guest' }}" data-company-name="{{ $setting->company_name ?? '' }}" data-company-logo="{{ !empty($setting->invoice_logo) ? asset($setting->invoice_logo) : '' }}">
    <div class="kan-layout-choice">
        <span class="kan-layout-caption">Invoice layout</span>
        <div class="kan-layout-options" role="group" aria-label="Invoice layout">
            <button type="button" data-kan-layout="classic" aria-pressed="true">Classic</button>
            <button type="button" data-kan-layout="modern" aria-pressed="false">Modern GST</button>
        </div>
    </div>
    <span class="kan-template-status" role="status"></span>
    <button type="button" class="kan-layout-preview-toggle" aria-pressed="false" hidden>Show live preview</button>
</div>
<style>
#kanSaleInvoiceForm .kan-invoice-layout-selector {
    display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;
    padding:10px 14px; margin:0 0 14px; border:1px solid #dbe3ef; border-radius:9px; background:#fff;
}
#kanSaleInvoiceForm .kan-invoice-layout-selector[hidden] { display:none !important; }
#kanSaleInvoiceForm .kan-layout-choice { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
#kanSaleInvoiceForm .kan-layout-caption { color:#334155; font-weight:600; font-size:12px; }
#kanSaleInvoiceForm .kan-layout-options { display:flex; gap:2px; padding:3px; background:#eef2f8; border-radius:7px; }
#kanSaleInvoiceForm .kan-layout-options button, #kanSaleInvoiceForm .kan-layout-preview-toggle {
    font-family:inherit; font-size:12px; font-weight:600; line-height:1.2; min-height:32px;
    padding:7px 13px; border:1px solid transparent; border-radius:5px; color:#334155; background:transparent; cursor:pointer;
}
#kanSaleInvoiceForm .kan-layout-options button[aria-pressed="true"] { background:#fff; color:#1d4ed8; border-color:#d1dbea; box-shadow:0 1px 3px #dce3f1; }
#kanSaleInvoiceForm .kan-layout-preview-toggle { border-color:#d1dbea; background:#fff; color:#1d4ed8; }
#kanSaleInvoiceForm .kan-layout-preview-toggle[hidden] { display:none !important; }
#kanSaleInvoiceForm .kan-layout-options button:focus-visible, #kanSaleInvoiceForm .kan-layout-preview-toggle:focus-visible { outline:2px solid #2563eb; outline-offset:2px; }
#kanSaleInvoiceForm.kan-layout-modern { padding:16px; border-radius:12px; background:#f0f4fb; }
#kanSaleInvoiceForm.kan-layout-modern .kan-page-header-bar { flex-wrap:wrap !important; margin-bottom:16px !important; }
#kanSaleInvoiceForm.kan-layout-modern .kan-page-title { font-size:26px !important; line-height:1.2 !important; }
#kanSaleInvoiceForm.kan-layout-modern .kan-page-subtitle { font-size:13px !important; color:#475569 !important; }
#kanSaleInvoiceForm.kan-layout-modern .kan-page-header-actions { flex-wrap:wrap !important; }
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-main { display:grid !important; grid-template-columns:minmax(0,1fr) !important; gap:16px !important; align-items:start !important; }
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-editor { min-width:0 !important; gap:16px !important; }
#kanSaleInvoiceForm.kan-layout-modern .kan-invoice-top-cards {
    display:grid !important; grid-template-columns:minmax(0,1.4fr) minmax(0,1fr) !important;
    grid-template-areas:"invoice customer" "reference customer" !important;
    gap:12px !important; margin:0 !important; align-items:stretch !important;
}
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-customer { grid-area:customer; }
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-invoice { grid-area:invoice; }
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-reference { grid-area:reference; }
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-bottom {
    display:grid !important; grid-template-columns:minmax(0,1.35fr) minmax(0,1fr) !important;
    grid-template-areas:"payment totals" "shipping totals" !important;
    gap:12px !important; margin:0 !important; align-items:stretch !important;
}
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-payment { grid-area:payment; }
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-shipping { grid-area:shipping; }
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-totals { grid-area:totals; }
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-editor .kan-card {
    min-width:0 !important; border:1px solid #d6e0ed !important; border-radius:11px !important;
    background:#fff !important; padding:16px 18px !important; margin:0 !important;
    box-shadow:0 2px 7px rgba(27,45,78,.045) !important; box-sizing:border-box !important;
}
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-editor .kan-card-header { margin-bottom:12px !important; flex-wrap:wrap !important; gap:8px !important; }
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-editor .kan-card-title { color:#0f172a !important; font-size:17px !important; font-weight:750 !important; line-height:1.35; }
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-editor .kan-label { font-size:12px !important; margin-bottom:6px !important; color:#334155 !important; }
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-editor .kan-form-group { min-width:0 !important; }
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-editor input.kan-input,
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-editor .kan-filter-dropdown-btn,
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-editor .kan-date-picker-wrap,
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-editor .kan-clean-select-wrap,
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-editor .kan-clean-select {
    min-height:36px !important; height:36px !important; font-size:12px !important; box-sizing:border-box !important;
}
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-editor .kan-filter-dropdown-btn span,
#kanSaleInvoiceForm.kan-layout-modern #invDateDisplay,
#kanSaleInvoiceForm.kan-layout-modern #invDueDateDisplay { font-size:12px !important; }
#kanSaleInvoiceForm.kan-layout-modern #invBillingAddress { font-size:12px !important; line-height:1.6 !important; padding:9px 10px; background:#f8fafc; border-radius:6px; }
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-editor .kan-textarea { font-size:12px !important; min-height:70px !important; padding:9px !important; }
#kanSaleInvoiceForm.kan-layout-modern #invItemsTable { min-width:870px !important; }
#kanSaleInvoiceForm.kan-layout-modern #invItemsTable thead tr { background:#e9eff9 !important; }
#kanSaleInvoiceForm.kan-layout-modern #invItemsTable th { color:#334155 !important; padding:10px 6px !important; font-size:12px !important; }
#kanSaleInvoiceForm.kan-layout-modern #invItemsTable td { padding:6px 4px !important; font-size:12px !important; }
#kanSaleInvoiceForm.kan-layout-modern #invItemsTable input { min-height:32px !important; height:32px !important; font-size:12px !important; }
#kanSaleInvoiceForm.kan-layout-modern #invItemsTable select { min-height:30px !important; font-size:12px !important; }
#kanSaleInvoiceForm.kan-layout-modern .kan-totals-table { font-size:13px !important; }
#kanSaleInvoiceForm.kan-layout-modern .kan-totals-row { padding:7px 0 !important; border-bottom:1px solid #eef2f7; gap:10px; }
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-totals .kan-invoice-doc-total-box {
    background:#dbe7ff !important; color:#102347 !important; font-size:17px !important;
    padding:12px !important; white-space:normal !important; gap:8px; flex-wrap:wrap;
}
#kanSaleInvoiceForm.kan-layout-modern .kan-layout-live { display:none !important; }
#kanSaleInvoiceForm.kan-layout-modern.kan-layout-show-live .kan-layout-live {
    display:flex !important; width:min(100%,760px) !important; min-width:0 !important; max-width:760px !important; justify-self:center;
}
@media(max-width:900px) {
    #kanSaleInvoiceForm.kan-layout-modern { padding:10px; }
    #kanSaleInvoiceForm.kan-layout-modern .kan-invoice-top-cards {
        grid-template-columns:minmax(0,1fr) !important; grid-template-areas:"invoice" "reference" "customer" !important;
    }
    #kanSaleInvoiceForm.kan-layout-modern .kan-layout-bottom {
        grid-template-columns:minmax(0,1fr) !important; grid-template-areas:"payment" "shipping" "totals" !important;
    }
}
@media(max-width:560px) {
    #kanSaleInvoiceForm.kan-layout-modern .kan-layout-invoice > div:nth-child(2),
    #kanSaleInvoiceForm.kan-layout-modern .kan-layout-payment > div:first-child > div:nth-child(2) { grid-template-columns:minmax(0,1fr) !important; }
}
</style>
@include('kan_invoice_layouts.template_bridge')
<script>
(function(){
    'use strict';
    var script = document.currentScript;
    var form = script && script.closest('form');
    if (!form) return;
    function init(){
        var control = form.querySelector('.kan-invoice-layout-selector');
        var top = form.querySelector('.kan-invoice-top-cards');
        var total = form.querySelector('#summaryTotal');
        var totalsCard = total && total.closest('.kan-card');
        var bottom = totalsCard && totalsCard.parentElement;
        if (!control || !top || !bottom || top.children.length !== 3 || bottom.children.length !== 3) return;
        var editor = top.parentElement;
        var grid = editor.parentElement;
        if (grid.children.length !== 2) return;
        var live = grid.children[1];
        if (!live.querySelector('#invoiceDocSheet')) return;
        bottom.classList.add('kan-layout-bottom');
        grid.classList.add('kan-layout-main'); editor.classList.add('kan-layout-editor'); live.classList.add('kan-layout-live');
        ['customer','invoice','reference'].forEach(function(k,i){ top.children[i].classList.add('kan-layout-'+k); });
        ['payment','shipping','totals'].forEach(function(k,i){ bottom.children[i].classList.add('kan-layout-'+k); });
        var key = 'kan.erp.invoice-entry-layout.v1.' + control.dataset.userKey;
        var choices = control.querySelectorAll('[data-kan-layout]');
        var preview = control.querySelector('.kan-layout-preview-toggle');
        function apply(value, remember){
            var modern = value === 'modern';
            form.classList.toggle('kan-layout-modern', modern);
            form.classList.remove('kan-layout-show-live');
            choices.forEach(function(btn){ btn.setAttribute('aria-pressed', String(btn.dataset.kanLayout === (modern?'modern':'classic'))); });
            preview.hidden = !modern; preview.setAttribute('aria-pressed','false'); preview.textContent = 'Show live preview';
            if (remember) { try { localStorage.setItem(key, modern?'modern':'classic'); } catch(e){} }
            if(window.KanSalesTemplate) window.KanSalesTemplate.refresh();
        }
        choices.forEach(function(btn){ btn.addEventListener('click',function(){ apply(btn.dataset.kanLayout,true); }); });
        preview.addEventListener('click',function(){
            var shown = form.classList.toggle('kan-layout-show-live');
            preview.setAttribute('aria-pressed',String(shown)); preview.textContent = shown?'Hide live preview':'Show live preview';
        });
        var applied=window.KanSalesTemplate && window.KanSalesTemplate.getApplied(form);
        var saved=applied && applied.country==='IN'?'modern':'classic'; try { saved=localStorage.getItem(key)||saved; } catch(e){}
        apply(saved,false);
        control.hidden = false;
        function refreshTemplate(){ if(window.KanSalesTemplate) window.KanSalesTemplate.refresh(); }
        form.addEventListener('input',refreshTemplate);
        form.addEventListener('change',refreshTemplate);
        window.addEventListener('focus',refreshTemplate);
        window.addEventListener('storage',refreshTemplate);
    }
    if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',init,{once:true}); else init();
})();
</script>
