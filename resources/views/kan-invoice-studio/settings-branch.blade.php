{{-- Admin-only Sales Invoice submenu --}}
@if(\Illuminate\Support\Facades\Route::has('kan.invoice.settings.templates') && \Illuminate\Support\Facades\Route::has('kan.invoice.settings.integration') && class_exists(\App\Http\Controllers\KanInvoiceStudioController::class) && \App\Http\Controllers\KanInvoiceStudioController::canReview())
    @php
        $kanInvoiceSettingsOpen = request()->routeIs('kan.invoice.settings.*');
    @endphp
            <li class="kan-subnav-item kan-subnav-nested-item {{ $kanInvoiceSettingsOpen ? 'open' : '' }}">
                <a href="javascript:void(0)" class="kan-subnav-link kan-subnav-nested-toggle {{ $kanInvoiceSettingsOpen ? 'active' : '' }}" onclick="toggleKanNestedSubmenu(this, event)" aria-expanded="{{ $kanInvoiceSettingsOpen ? 'true' : 'false' }}">
                    <span style="display:flex;align-items:center;"><span class="kan-subnav-bullet {{ $kanInvoiceSettingsOpen ? 'active-dot' : '' }}"></span>Sales Invoice</span>
                    <i class="bi bi-chevron-right kan-subnav-nested-arrow"></i>
                </a>
                <ul class="kan-subnav-nested-list">
                    <li><a href="{{ route('kan.invoice.settings.templates') }}" data-kan-full-page="true" onclick="event.stopPropagation();" class="kan-subnav-link {{ request()->routeIs('kan.invoice.settings.templates') ? 'active' : '' }}" @if(request()->routeIs('kan.invoice.settings.templates')) aria-current="page" @endif>
                        <span class="kan-subnav-bullet {{ request()->routeIs('kan.invoice.settings.templates') ? 'active-dot' : '' }}"></span>Template Settings
                    </a></li>
                    <li><a href="{{ route('kan.invoice.settings.integration') }}" data-kan-full-page="true" onclick="event.stopPropagation();" class="kan-subnav-link {{ request()->routeIs('kan.invoice.settings.integration') ? 'active' : '' }}" @if(request()->routeIs('kan.invoice.settings.integration')) aria-current="page" @endif>
                        <span class="kan-subnav-bullet {{ request()->routeIs('kan.invoice.settings.integration') ? 'active-dot' : '' }}"></span>Integration Preview
                    </a></li>
                </ul>
            </li>
@endif
