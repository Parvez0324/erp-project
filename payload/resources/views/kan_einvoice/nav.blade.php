<nav class="tabs" aria-label="e-Invoicing navigation">
 @if(\App\Kan\EInvoice\Access::admin())
 <a class="bt {{ request()->routeIs('kan.einvoice.settings*')?'primary':'' }}" @if(request()->routeIs('kan.einvoice.settings*')) aria-current="page" @endif href="{{ route('kan.einvoice.settings') }}"><i class="bi bi-sliders" aria-hidden="true"></i> Regional configuration</a>
 <a class="bt {{ request()->routeIs('kan.approvals.settings*')?'primary':'' }}" @if(request()->routeIs('kan.approvals.settings*')) aria-current="page" @endif href="{{ route('kan.approvals.settings') }}"><i class="bi bi-diagram-3" aria-hidden="true"></i> Approval policy</a>
 <a class="bt {{ request()->routeIs('kan.einvoice.index','kan.einvoice.review')?'primary':'' }}" @if(request()->routeIs('kan.einvoice.index','kan.einvoice.review')) aria-current="page" @endif href="{{ route('kan.einvoice.index') }}"><i class="bi bi-receipt" aria-hidden="true"></i> E-invoice register</a>
 @endif
 <a class="bt {{ request()->routeIs('kan.approvals.queue','kan.approvals.show','kan.approvals.invoice')?'primary':'' }}" @if(request()->routeIs('kan.approvals.queue','kan.approvals.show','kan.approvals.invoice')) aria-current="page" @endif href="{{ route('kan.approvals.queue') }}"><i class="bi bi-check2-square" aria-hidden="true"></i> Approval queue</a>
</nav>
