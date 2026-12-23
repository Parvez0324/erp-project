{{-- KAN Invoice Studio: Settings menu, independent of global sidebar toggle scripts --}}
@php
    $kanInvoiceHasTemplate = \Illuminate\Support\Facades\Route::has('kan.invoice.settings.templates');
    $kanInvoiceHasIntegration = \Illuminate\Support\Facades\Route::has('kan.invoice.settings.integration');
    $kanInvoiceCanReview = ($kanInvoiceHasTemplate || $kanInvoiceHasIntegration)
        && class_exists(\App\Http\Controllers\KanInvoiceStudioController::class)
        && \App\Http\Controllers\KanInvoiceStudioController::canReview();
@endphp
@if($kanInvoiceCanReview)
    @php
        $kanInvoiceSettingsOpen = request()->routeIs('kan.invoice.settings.*','kan.workflow.settings');
        $kanInvoiceSettingsHref = route($kanInvoiceHasTemplate ? 'kan.invoice.settings.templates' : 'kan.invoice.settings.integration');
    @endphp
    <li class="kan-nav-item has-submenu {{ $kanInvoiceSettingsOpen ? 'active open' : '' }}">
        <a href="{{ $kanInvoiceSettingsHref }}" class="kan-nav-link kan-submenu-toggle" title="Settings" data-kan-full-page="true" aria-expanded="{{ $kanInvoiceSettingsOpen ? 'true' : 'false' }}"
           onclick="event.stopPropagation(); var item=this.closest('.kan-nav-item'); if(item){event.preventDefault(); var collapsed=document.body.classList.contains('sidebar-collapsed'); var open=collapsed || !item.classList.contains('open'); document.body.classList.remove('sidebar-collapsed'); try{localStorage.setItem('kan_sidebar_collapsed','0');}catch(e){} document.querySelectorAll('#sidebar .kan-nav-item.has-submenu.open').forEach(function(other){if(other!==item){other.classList.remove('open'); var toggle=other.querySelector('.kan-submenu-toggle'); if(toggle)toggle.setAttribute('aria-expanded','false');}}); item.classList.toggle('open',open); this.setAttribute('aria-expanded',open?'true':'false');}">
            <span class="kan-nav-icon-wrap"><i class="bi bi-sliders2"></i></span>
            <span class="kan-nav-text">Settings</span>
            <i class="bi bi-chevron-right kan-nav-arrow"></i>
        </a>
        <ul class="kan-nav-submenu">
            @include('kan-invoice-studio.settings-branch')
            @include('kan_workflow.settings_link')
        </ul>
    </li>
@else
    <li class="kan-nav-item">
        <a href="javascript:void(0)" class="kan-nav-link" title="Settings">
            <span class="kan-nav-icon-wrap"><i class="bi bi-sliders2"></i></span>
            <span class="kan-nav-text">Settings</span>
        </a>
    </li>
@endif

@include('kan_workflow.queue_link')
