{{-- KAN Invoice Studio: Sales Invoice, each available route checked independently --}}
@php
    $kanInvoiceBranchTemplate = \Illuminate\Support\Facades\Route::has('kan.invoice.settings.templates');
    $kanInvoiceBranchIntegration = \Illuminate\Support\Facades\Route::has('kan.invoice.settings.integration');
    $kanInvoiceBranchAllowed = ($kanInvoiceBranchTemplate || $kanInvoiceBranchIntegration)
        && class_exists(\App\Http\Controllers\KanInvoiceStudioController::class)
        && \App\Http\Controllers\KanInvoiceStudioController::canReview();
@endphp
@if($kanInvoiceBranchAllowed)
    @php
        $kanInvoiceBranchOpen = request()->routeIs('kan.invoice.settings.*');
        $kanInvoiceBranchHref = route($kanInvoiceBranchTemplate ? 'kan.invoice.settings.templates' : 'kan.invoice.settings.integration');
    @endphp
    <li class="kan-subnav-item kan-subnav-nested-item {{ $kanInvoiceBranchOpen ? 'open' : '' }}">
        <a href="{{ $kanInvoiceBranchHref }}" class="kan-subnav-link kan-subnav-nested-toggle {{ $kanInvoiceBranchOpen ? 'active' : '' }}" data-kan-full-page="true" aria-expanded="{{ $kanInvoiceBranchOpen ? 'true' : 'false' }}"
           onclick="event.stopPropagation(); var item=this.closest('.kan-subnav-nested-item'); if(item){event.preventDefault(); var open=item.classList.toggle('open'); this.setAttribute('aria-expanded',open?'true':'false');}">
            <span style="display:flex;align-items:center;">
                <span class="kan-subnav-bullet {{ $kanInvoiceBranchOpen ? 'active-dot' : '' }}"></span>Sales Invoice
            </span>
            <i class="bi bi-chevron-right kan-subnav-nested-arrow"></i>
        </a>
        <ul class="kan-subnav-nested-list">
            @if($kanInvoiceBranchTemplate)
                <li>
                    <a href="{{ route('kan.invoice.settings.templates') }}" data-kan-full-page="true" onclick="event.stopPropagation();" class="kan-subnav-link {{ request()->routeIs('kan.invoice.settings.templates') ? 'active' : '' }}" @if(request()->routeIs('kan.invoice.settings.templates')) aria-current="page" @endif>
                        <span class="kan-subnav-bullet {{ request()->routeIs('kan.invoice.settings.templates') ? 'active-dot' : '' }}"></span>Template Settings
                    </a>
                </li>
            @endif
            @if($kanInvoiceBranchIntegration)
                <li>
                    <a href="{{ route('kan.invoice.settings.integration') }}" data-kan-full-page="true" onclick="event.stopPropagation();" class="kan-subnav-link {{ request()->routeIs('kan.invoice.settings.integration') ? 'active' : '' }}" @if(request()->routeIs('kan.invoice.settings.integration')) aria-current="page" @endif>
                        <span class="kan-subnav-bullet {{ request()->routeIs('kan.invoice.settings.integration') ? 'active-dot' : '' }}"></span>Integration Preview
                    </a>
                </li>
            @endif
        </ul>
    </li>
@endif
