{{-- KAN_EINVOICE_NAV_V4 --}}
<link rel="stylesheet" href="{{ asset('kan-einvoice/kan-einvoice-navigation-v4.css') }}?v=4">
<style>
/* KAN ERP - e-Invoicing tab navigation V4. Isolated to this partial. */
div[data-kan-einvoice-nav="v4"] {
    display:flex !important;
    align-items:stretch !important;
    flex-wrap:nowrap !important;
    justify-content:flex-start !important;
    gap:8px !important;
    width:100% !important;
    max-width:100% !important;
    min-width:0 !important;
    padding:0 12px !important;
    margin:0 0 16px !important;
    box-sizing:border-box !important;
    border:1px solid #dce3eb !important;
    border-radius:9px !important;
    background:#ffffff !important;
    overflow-x:auto !important;
    scrollbar-width:thin;
}
div[data-kan-einvoice-nav="v4"] .tabs,
div[data-kan-einvoice-nav="v4"] nav {
    display:flex !important;
    align-items:stretch !important;
    justify-content:flex-start !important;
    flex-wrap:nowrap !important;
    gap:8px !important;
    flex:1 0 auto !important;
    width:auto !important;
    min-width:max-content !important;
    max-width:none !important;
    padding:0 !important;
    margin:0 !important;
    border:0 !important;
    background:transparent !important;
    border-radius:0 !important;
    box-shadow:none !important;
    overflow:visible !important;
}
div[data-kan-einvoice-nav="v4"] a,
div[data-kan-einvoice-nav="v4"] a.bt {
    display:inline-flex !important;
    align-items:center !important;
    justify-content:center !important;
    flex:0 0 auto !important;
    gap:8px !important;
    min-height:54px !important;
    min-width:0 !important;
    padding:0 14px !important;
    margin:0 !important;
    box-sizing:border-box !important;
    font-family:"Segoe UI",Arial,sans-serif !important;
    font-size:14px !important;
    font-weight:500 !important;
    line-height:1.4 !important;
    color:#526378 !important;
    text-decoration:none !important;
    white-space:nowrap !important;
    border:0 !important;
    border-bottom:3px solid transparent !important;
    border-radius:0 !important;
    background:#fff !important;
    box-shadow:none !important;
    cursor:pointer;
}
div[data-kan-einvoice-nav="v4"] a i {
    font-size:16px !important;
    line-height:1 !important;
    flex-shrink:0;
    color:inherit !important;
}
div[data-kan-einvoice-nav="v4"] a:hover {
    color:#2053a4 !important;
    background:#f5f8fc !important;
}
div[data-kan-einvoice-nav="v4"] a[data-kan-current="true"],
div[data-kan-einvoice-nav="v4"] a[aria-current="page"],
div[data-kan-einvoice-nav="v4"] a[aria-current="true"],
div[data-kan-einvoice-nav="v4"] a[aria-selected="true"],
div[data-kan-einvoice-nav="v4"] a.active,
div[data-kan-einvoice-nav="v4"] a.primary,
div[data-kan-einvoice-nav="v4"] a.selected,
div[data-kan-einvoice-nav="v4"] a.current,
div[data-kan-einvoice-nav="v4"] a.on,
div[data-kan-einvoice-nav="v4"] a.is-active,
div[data-kan-einvoice-nav="v4"] a.tab-active,
div[data-kan-einvoice-nav="v4"] .active > a {
    color:#2053a4 !important;
    font-weight:700 !important;
    border-bottom:3px solid #2053a4 !important;
    background:#fff !important;
}
div[data-kan-einvoice-nav="v4"] a:focus-visible {
    outline:2px solid #2053a4 !important;
    outline-offset:-5px !important;
}
@media(max-width:760px){
    div[data-kan-einvoice-nav="v4"] {padding:0 6px !important;}
    div[data-kan-einvoice-nav="v4"] .tabs,
    div[data-kan-einvoice-nav="v4"] nav {gap:3px !important;}
    div[data-kan-einvoice-nav="v4"] a,
    div[data-kan-einvoice-nav="v4"] a.bt {min-height:49px !important;padding:0 12px !important;font-size:13px !important;}
}
</style>
<div data-kan-einvoice-nav="v4">
<nav class="tabs" aria-label="Electronic invoicing navigation">
 @if(\App\Kan\EInvoice\Access::admin())
 <a class="{{ request()->routeIs('kan.einvoice.settings*')?'active':'' }}" href="{{ route('kan.einvoice.settings') }}" @if(request()->routeIs('kan.einvoice.settings*')) aria-current="page" @endif><i class="bi bi-sliders"></i> Regional configuration</a>
 <a class="{{ request()->routeIs('kan.approvals.settings*')?'active':'' }}" href="{{ route('kan.approvals.settings') }}" @if(request()->routeIs('kan.approvals.settings*')) aria-current="page" @endif><i class="bi bi-diagram-3"></i> Approval policy</a>
 <a class="{{ request()->routeIs('kan.einvoice.index') || request()->routeIs('kan.einvoice.review')?'active':'' }}" href="{{ route('kan.einvoice.index') }}"><i class="bi bi-receipt"></i> e-Invoice register</a>
 @endif
 <a class="{{ request()->routeIs('kan.approvals.queue') || request()->routeIs('kan.approvals.show')?'active':'' }}" href="{{ route('kan.approvals.queue') }}"><i class="bi bi-check2-square"></i> Approval queue</a>
</nav>

</div>
<script>
(function () {
    var boxes = document.querySelectorAll('[data-kan-einvoice-nav="v4"]');
    var normalize = function (p) { return p.replace(/\/+$/, '') || '/'; };
    for (var i = 0; i < boxes.length; i++) {
        var links = boxes[i].querySelectorAll('a[href]');
        var marked = boxes[i].querySelector('a[data-kan-current="true"], a[aria-current="page"], a[aria-current="true"]');
        if (marked) continue;
        for (var j = 0; j < links.length; j++) {
            if (links[j].origin === window.location.origin &&
                normalize(links[j].pathname) === normalize(window.location.pathname)) {
                links[j].setAttribute('data-kan-current', 'true');
                break;
            }
        }
    }
}());
</script>
{{-- END KAN_EINVOICE_NAV_V4 --}}
