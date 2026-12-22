<nav class="tabs" aria-label="e-Way Bills navigation">
 <a @if(request()->routeIs('kan.eway.settings')) aria-current="page" @endif class="bt {{ request()->routeIs('kan.eway.settings')?'primary':'' }}" href="{{ route('kan.eway.settings') }}"><i class="bi bi-sliders" aria-hidden="true"></i> Connection settings</a>
 <a @if(request()->routeIs('kan.eway.invoices','kan.eway.create')) aria-current="page" @endif class="bt {{ request()->routeIs('kan.eway.invoices','kan.eway.create')?'primary':'' }}" href="{{ route('kan.eway.invoices') }}"><i class="bi bi-truck" aria-hidden="true"></i> Generate / associate</a>
 <a @if(request()->routeIs('kan.eway.register','kan.eway.show')) aria-current="page" @endif class="bt {{ request()->routeIs('kan.eway.register','kan.eway.show')?'primary':'' }}" href="{{ route('kan.eway.register') }}"><i class="bi bi-receipt" aria-hidden="true"></i> e-Way Bill register</a>
</nav>
@if(session('notice'))<div role="status" class="bar">{{ session('notice') }}</div>@endif
@if($errors->any())<div role="alert" class="bar error"><ul class="compact">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@if($mode==='local')<div class="bar warn"><strong>Local mode</strong> — simulation and unverified references only. No government or provider contacted.</div>
@elseif($mode==='sandbox')<div class="bar warn"><strong>Sandbox mode</strong> — test environment; evidence is not valid for goods movement.</div>@endif
