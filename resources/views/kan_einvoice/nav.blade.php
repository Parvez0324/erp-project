{{-- KAN_EINVOICE_NAV_V4 --}}
<link rel="stylesheet" href="{{ asset('kan-einvoice/kan-einvoice-navigation-v4.css') }}?v=5">
<style>
/* KAN ERP - e-Invoicing tab navigation V5. Isolated to this partial. */
div[data-kan-einvoice-nav="v4"] {
    display:flex !important;
    align-items:stretch !important;
    flex-wrap:nowrap !important;
    justify-content:flex-start !important;
    gap:4px !important;
    width:100% !important;
    max-width:100% !important;
    min-width:0 !important;
    padding:0 10px !important;
    margin:0 0 10px !important;
    box-sizing:border-box !important;
    border:1px solid #e2e8f0 !important;
    border-radius:10px !important;
    background:#ffffff !important;
    box-shadow:0 1px 2px rgba(15,23,42,.03) !important;
    overflow-x:auto !important;
    scrollbar-width:thin;
}
div[data-kan-einvoice-nav="v4"] .tabs,
div[data-kan-einvoice-nav="v4"] nav {
    display:flex !important;
    align-items:stretch !important;
    justify-content:flex-start !important;
    flex-wrap:nowrap !important;
    gap:4px !important;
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
    gap:7px !important;
    min-height:42px !important;
    min-width:0 !important;
    padding:0 13px !important;
    margin:0 !important;
    box-sizing:border-box !important;
    font-family:"Inter","Segoe UI",system-ui,Arial,sans-serif !important;
    font-size:13px !important;
    font-weight:500 !important;
    line-height:1.3 !important;
    color:#475569 !important;
    text-decoration:none !important;
    white-space:nowrap !important;
    border:0 !important;
    border-bottom:2.5px solid transparent !important;
    border-radius:0 !important;
    background:transparent !important;
    box-shadow:none !important;
    cursor:pointer;
    transition:color .15s,background-color .15s,border-color .15s;
}
div[data-kan-einvoice-nav="v4"] a i {
    font-size:14.5px !important;
    line-height:1 !important;
    flex-shrink:0;
    color:inherit !important;
}
div[data-kan-einvoice-nav="v4"] a:hover {
    color:#2053a4 !important;
    background:#f8fafc !important;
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
    font-weight:650 !important;
    border-bottom:2.5px solid #2053a4 !important;
    background:transparent !important;
}
div[data-kan-einvoice-nav="v4"] a:focus-visible {
    outline:2px solid #2053a4 !important;
    outline-offset:-4px !important;
}
@media(max-width:760px){
    div[data-kan-einvoice-nav="v4"] {padding:0 6px !important;}
    div[data-kan-einvoice-nav="v4"] .tabs,
    div[data-kan-einvoice-nav="v4"] nav {gap:2px !important;}
    div[data-kan-einvoice-nav="v4"] a,
    div[data-kan-einvoice-nav="v4"] a.bt {min-height:40px !important;padding:0 11px !important;font-size:12.5px !important;}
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
