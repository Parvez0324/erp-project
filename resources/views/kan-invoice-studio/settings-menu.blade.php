{{-- KAN Invoice Studio V2: independent, admin-only Settings branch --}}
@if(\Illuminate\Support\Facades\Route::has('kan.invoice.settings.templates') && \Illuminate\Support\Facades\Route::has('kan.invoice.settings.integration') && class_exists(\App\Http\Controllers\KanInvoiceStudioController::class) && \App\Http\Controllers\KanInvoiceStudioController::canReview())
    @php
        $kanInvoiceSettingsOpen = request()->routeIs('kan.invoice.settings.*');
    @endphp
    <li class="kan-nav-item has-submenu {{ $kanInvoiceSettingsOpen ? 'active open' : '' }}">
        <a href="javascript:void(0)" class="kan-nav-link kan-submenu-toggle" onclick="toggleKanSubmenu(this, event)" title="Settings" aria-expanded="{{ $kanInvoiceSettingsOpen ? 'true' : 'false' }}">
            <span class="kan-nav-icon-wrap"><i class="bi bi-sliders2"></i></span>
            <span class="kan-nav-text">Settings</span>
            <i class="bi bi-chevron-right kan-nav-arrow"></i>
        </a>
        <ul class="kan-nav-submenu">
            @include('kan-invoice-studio.settings-branch')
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
