<!-- KAN ERP REDESIGNED SIDEBAR (World-Class Catchy Enterprise Design, Zero Scroll, Bottom Collapse) -->
<nav id="sidebar" class="kan-sidebar">
    <!-- Brand / Official KAN Logo from ats.kaninfos.com -->
    <div class="kan-sidebar-header">
        @php
            $sbSetting = app('general_setting');
            $sbLogo = (!empty($sbSetting->logo) && strpos($sbSetting->logo, 'branding/') !== false && file_exists(base_path($sbSetting->logo)))
                ? asset($sbSetting->logo)
                : asset('public/images/kan-logo-white.png');
        @endphp
        <a href="{{ route('home') }}" class="kan-sidebar-brand" title="KAN ERP">
            <img src="{{ $sbLogo }}" onerror="this.onerror=null; this.src='{{ asset('public/images/kan-logo-white.png') }}';" alt="KAN ERP" style="height: 24px; width: auto; max-width: 120px; object-fit: contain;" class="kan-brand-logo-img">
            <span class="kan-brand-tag">ERP</span>
        </a>
    </div>

    <!-- Quick Workspace / Company Status Card -->
    <div class="kan-sidebar-ws-card" title="Active Organization">
        <div class="kan-ws-indicator">
            <span class="kan-ws-pulse"></span>
        </div>
        <div class="kan-ws-info">
            <span class="kan-ws-name">KAN Industries</span>
            <span class="kan-ws-role">HQ &bull; Mumbai</span>
        </div>
        <i class="bi bi-chevron-expand kan-ws-chevron"></i>
    </div>

    <!-- Navigation List (Grouped by Suites, Useful Badges, Zero Scroll) -->
    <div class="kan-sidebar-menu">
        <ul class="kan-nav">
            <!-- SECTION 1: CORE -->
            <li class="kan-nav-group-label">Core</li>

            @php
                $isCustomer = request()->routeIs('customer*') || request()->is('contact/customer*') || request()->is('sale/customers*');
<<<<<<< HEAD
                $isSale = (request()->is('kan/sales-invoice-studio*') || request()->is('sale*') || request()->is('quotation*') || $isCustomer) && !request()->is('purchase*') && !request()->is('contact/supplier*') && !request()->is('purchase/vendors*');
=======
                $isSale = (request()->is('sale*') || request()->is('quotation*') || $isCustomer) && !request()->is('purchase*') && !request()->is('contact/supplier*') && !request()->is('purchase/vendors*');
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                $isMasterData = request()->is('master-data*');
                $isPurchase = (request()->is('purchase*') || request()->is('bill*') || request()->is('contact/supplier*') || request()->is('inventory/purchase-order-recieve*')) && !$isMasterData;
                $isHome = (request()->routeIs('home') || request()->is('home') || request()->is('/')) && !$isSale && !$isPurchase && !$isMasterData;
            @endphp

            <!-- 1. Dashboard -->
            <li class="kan-nav-item {{ $isHome ? 'active' : '' }}">
                <a href="{{ route('home') }}" class="kan-nav-link" title="Dashboard">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-grid-1x2-fill"></i></span>
                    <span class="kan-nav-text">Dashboard</span>
                    <span class="kan-active-indicator"></span>
                </a>
            </li>

            <!-- 2. CRM -->
            <li class="kan-nav-item">
                <a href="https://crm.kaninfos.com/login" target="_blank" rel="noopener noreferrer" class="kan-nav-link" title="Open CRM">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-person-circle"></i></span>
                    <span class="kan-nav-text">CRM</span>
                    <i class="bi bi-box-arrow-up-right kan-nav-arrow" style="font-size: 9.5px !important;"></i>
                </a>
            </li>

            <!-- 3. Sales (World-Class Expandable Submenu matching Reference Image) -->
            <li class="kan-nav-item has-submenu {{ $isSale ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="kan-nav-link kan-submenu-toggle" onclick="toggleKanSubmenu(this, event)" title="Sales">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-cart3"></i></span>
                    <span class="kan-nav-text">Sales</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
                <ul class="kan-nav-submenu">
                    <li class="kan-subnav-item">
                        <a href="{{ url('sale/dashboard') }}" class="kan-subnav-link {{ request()->is('sale/dashboard*') ? 'active' : '' }}" title="Sales Dashboard">
                            <span class="kan-subnav-bullet {{ request()->is('sale/dashboard*') ? 'active-dot' : '' }}"></span>
                            Sales Dashboard
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="{{ url('sale/orders') }}" class="kan-subnav-link {{ request()->is('sale/orders*') ? 'active' : '' }}" title="Sales Orders">
                            <span class="kan-subnav-bullet {{ request()->is('sale/orders*') ? 'active-dot' : '' }}"></span>
                            Sales Orders
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="{{ url('sale/quotations') }}" class="kan-subnav-link {{ request()->is('sale/quotations*') ? 'active' : '' }}" title="Quotations">
                            <span class="kan-subnav-bullet {{ request()->is('sale/quotations*') ? 'active-dot' : '' }}"></span>
                            Quotations
                        </a>
                    </li>
                    <li class="kan-subnav-item">
<<<<<<< HEAD
                        <a href="{{ url('sale/invoices') }}" class="kan-subnav-link {{ (request()->is('kan/sales-invoice-studio*') || request()->is('sale/invoices*') || request()->is('sale/invoice*') || request()->is('sale')) && !request()->is('sale/sale*') && !$isCustomer ? 'active' : '' }}">
                            <span class="kan-subnav-bullet {{ (request()->is('kan/sales-invoice-studio*') || request()->is('sale/invoices*') || request()->is('sale/invoice*') || request()->is('sale')) && !request()->is('sale/sale*') && !$isCustomer ? 'active-dot' : '' }}"></span>
=======
                        <a href="{{ url('sale/invoices') }}" class="kan-subnav-link {{ (request()->is('sale/invoices*') || request()->is('sale/invoice*') || request()->is('sale')) && !request()->is('sale/sale*') && !$isCustomer ? 'active' : '' }}">
                            <span class="kan-subnav-bullet {{ (request()->is('sale/invoices*') || request()->is('sale/invoice*') || request()->is('sale')) && !request()->is('sale/sale*') && !$isCustomer ? 'active-dot' : '' }}"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                            Invoices
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="{{ url('sale/credit-notes') }}" class="kan-subnav-link {{ request()->is('sale/credit-notes*') ? 'active' : '' }}" title="Credit Notes">
                            <span class="kan-subnav-bullet {{ request()->is('sale/credit-notes*') ? 'active-dot' : '' }}"></span>
                            Credit Notes
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="{{ url('sale/customers') }}" class="kan-subnav-link {{ $isCustomer ? 'active' : '' }}">
                            <span class="kan-subnav-bullet {{ $isCustomer ? 'active-dot' : '' }}"></span>
                            Customers
                        </a>
                    </li>
                </ul>
            </li>

            <!-- 4. Purchase (Expandable Submenu matching Reference Image) -->
            <li class="kan-nav-item has-submenu {{ $isPurchase ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="kan-nav-link kan-submenu-toggle" onclick="toggleKanSubmenu(this, event)" title="Purchase">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-bag-check"></i></span>
                    <span class="kan-nav-text">Purchase</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
                <ul class="kan-nav-submenu">
                    <li class="kan-subnav-item">
                        <a href="{{ url('purchase/dashboard') }}" class="kan-subnav-link {{ request()->is('purchase/dashboard*') ? 'active' : '' }}" title="Purchase Dashboard">
                            <span class="kan-subnav-bullet {{ request()->is('purchase/dashboard*') ? 'active-dot' : '' }}"></span>
                            Purchase Dashboard
                        </a>
                    </li>
                    <li class="kan-subnav-item">
<<<<<<< HEAD
                        {{-- KAN-PURCHASE-V2: purchase-orders --}}
                        @php
                            $kanPurSlug = 'purchase-orders';
                            $kanPurNativePath = 'purchase/purchase_order';
                            $kanPurActive = request()->is('purchase/workspace/' . $kanPurSlug)
                                || ($kanPurSlug === 'purchase-orders' && request()->is('purchase/workspace'))
                                || ($kanPurNativePath !== '' && request()->is($kanPurNativePath . '*'));
                            $kanPurHref = \Illuminate\Support\Facades\Route::has('kan.purchase.show')
                                ? route('kan.purchase.show', ['page' => $kanPurSlug])
                                : url($kanPurNativePath !== '' ? $kanPurNativePath : 'purchase/workspace/' . $kanPurSlug);
                        @endphp
                        <a href="{{ $kanPurHref }}" data-kan-full-page="true" onclick="event.stopPropagation()"
                           class="kan-subnav-link {{ $kanPurActive ? 'active' : '' }}" @if($kanPurActive) aria-current="page" @endif title="Purchase Orders">
                            <span class="kan-subnav-bullet {{ $kanPurActive ? 'active-dot' : '' }}"></span>
=======
                        <a href="{{ url('purchase/purchase_order') }}" class="kan-subnav-link {{ request()->is('purchase/purchase_order*') ? 'active' : '' }}" title="Purchase Orders">
                            <span class="kan-subnav-bullet {{ request()->is('purchase/purchase_order*') ? 'active-dot' : '' }}"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                            Purchase Orders
                        </a>
                    </li>
                    <li class="kan-subnav-item">
<<<<<<< HEAD
                        {{-- KAN-PURCHASE-V2: purchase-receipts --}}
                        @php
                            $kanPurSlug = 'purchase-receipts';
                            $kanPurNativePath = 'inventory/purchase-order-recieve';
                            $kanPurActive = request()->is('purchase/workspace/' . $kanPurSlug)
                                || ($kanPurSlug === 'purchase-orders' && request()->is('purchase/workspace'))
                                || ($kanPurNativePath !== '' && request()->is($kanPurNativePath . '*'));
                            $kanPurHref = \Illuminate\Support\Facades\Route::has('kan.purchase.show')
                                ? route('kan.purchase.show', ['page' => $kanPurSlug])
                                : url($kanPurNativePath !== '' ? $kanPurNativePath : 'purchase/workspace/' . $kanPurSlug);
                        @endphp
                        <a href="{{ $kanPurHref }}" data-kan-full-page="true" onclick="event.stopPropagation()"
                           class="kan-subnav-link {{ $kanPurActive ? 'active' : '' }}" @if($kanPurActive) aria-current="page" @endif title="Purchase Receipts">
                            <span class="kan-subnav-bullet {{ $kanPurActive ? 'active-dot' : '' }}"></span>
=======
                        <a href="{{ url('inventory/purchase-order-recieve') }}" class="kan-subnav-link {{ request()->is('inventory/purchase-order-recieve*') ? 'active' : '' }}" title="Purchase Receipts">
                            <span class="kan-subnav-bullet {{ request()->is('inventory/purchase-order-recieve*') ? 'active-dot' : '' }}"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                            Purchase Receipts
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="{{ url('purchase/vendors') }}" class="kan-subnav-link {{ (request()->is('purchase/vendors*') || request()->is('contact/supplier*')) && !$isMasterData ? 'active' : '' }}">
                            <span class="kan-subnav-bullet {{ (request()->is('purchase/vendors*') || request()->is('contact/supplier*')) && !$isMasterData ? 'active-dot' : '' }}"></span>
                            Vendors
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="{{ url('purchase/bills') }}" class="kan-subnav-link {{ (request()->is('purchase/bills*') || request()->is('bill*')) && !$isMasterData ? 'active' : '' }}">
                            <span class="kan-subnav-bullet {{ (request()->is('purchase/bills*') || request()->is('bill*')) && !$isMasterData ? 'active-dot' : '' }}"></span>
                            Bills
                        </a>
                    </li>
                    <li class="kan-subnav-item">
<<<<<<< HEAD
                        {{-- KAN-PURCHASE-V2: payments --}}
                        @php
                            $kanPurSlug = 'payments';
                            $kanPurNativePath = '';
                            $kanPurActive = request()->is('purchase/workspace/' . $kanPurSlug)
                                || ($kanPurSlug === 'purchase-orders' && request()->is('purchase/workspace'))
                                || ($kanPurNativePath !== '' && request()->is($kanPurNativePath . '*'));
                            $kanPurHref = \Illuminate\Support\Facades\Route::has('kan.purchase.show')
                                ? route('kan.purchase.show', ['page' => $kanPurSlug])
                                : url($kanPurNativePath !== '' ? $kanPurNativePath : 'purchase/workspace/' . $kanPurSlug);
                        @endphp
                        <a href="{{ $kanPurHref }}" data-kan-full-page="true" onclick="event.stopPropagation()"
                           class="kan-subnav-link {{ $kanPurActive ? 'active' : '' }}" @if($kanPurActive) aria-current="page" @endif title="Payments">
                            <span class="kan-subnav-bullet {{ $kanPurActive ? 'active-dot' : '' }}"></span>
=======
                        <a href="javascript:void(0)" class="kan-subnav-link" title="Coming Soon">
                            <span class="kan-subnav-bullet"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                            Payments
                        </a>
                    </li>
                </ul>
            </li>

            <!-- SECTION 2: OPERATIONS -->
            <li class="kan-nav-group-label">Operations</li>

            @php
                $isInventory = request()->is('inventory*') && !request()->is('inventory/purchase-order-recieve*');
<<<<<<< HEAD
                // KAN_FINANCE_MENU_V1 — resolve only an authorized company.
                // No URL parameter or unverified workspace label grants membership.
                $kanFinanceCompany = null;
                $kanFinancePage = request()->routeIs('kan.finance.screen') ? request()->route('page') : null;
                $kanFinanceCompanies = (array) config('kan_finance.companies', []);
                $kanFinanceAllowed = [];
                if (config('kan_finance.enabled', false) && auth()->check() && Route::has('kan.finance.screen')) {
                    foreach ((array) config('kan_finance.memberships.'.auth()->id(), []) as $kanCompanyKey => $kanCompanyRole) {
                        if (isset($kanFinanceCompanies[$kanCompanyKey])
                            && is_array($kanFinanceCompanies[$kanCompanyKey])
                            && preg_match('/^[a-zA-Z0-9_-]{1,64}$/D', (string) $kanCompanyKey)
                            && in_array($kanCompanyRole, ['viewer', 'maker', 'approver', 'admin'], true)
                            && in_array($kanFinanceCompanies[$kanCompanyKey]['currency'] ?? '', ['INR', 'AED', 'USD', 'EUR', 'GBP'], true)) {
                            $kanFinanceAllowed[] = (string) $kanCompanyKey;
                        }
                    }
                    $kanRequestedCompany = (request()->routeIs('kan.finance.screen') || request()->routeIs('kan.finance.bank.screen')) ? (string) request()->route('company') : '';
                    $kanFinanceCompany = in_array($kanRequestedCompany, $kanFinanceAllowed, true)
                        ? $kanRequestedCompany : ($kanFinanceAllowed[0] ?? null);
                }
                $kanFinanceUrl = function ($page) use ($kanFinanceCompany) {
                    return $kanFinanceCompany !== null
                        ? route('kan.finance.screen', [$kanFinanceCompany, $page])
                        : 'javascript:void(0)';
                };
                $kanFinanceTopPages = [
                    'dashboard' => 'Finance Dashboard',
                    'payables' => 'Accounts Payable',
                    'receivables' => 'Accounts Receivable',
                ];
                $kanFinanceLedgerPages = [
                    'ledger' => 'Ledger View',
                    'accounts' => 'Chart of Accounts',
                    'journals' => 'Journal Entries',
                    'trial' => 'Trial Balance',
                    'opening' => 'Opening Balances',
                    'reports' => 'Reports',
                ];
                $kanFinanceLedgerActive = $kanFinanceCompany !== null && isset($kanFinanceLedgerPages[$kanFinancePage]);
                $isFinance = request()->is('finance*') || request()->is('account*') || request()->is('kan/finance*') || request()->routeIs('kan.finance.*');
=======
                $isFinance = request()->is('finance*') || request()->is('account*');
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
            @endphp

            <!-- 5. Inventory (Expandable Submenu matching Reference Image) -->
            <li class="kan-nav-item has-submenu {{ $isInventory ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="kan-nav-link kan-submenu-toggle" onclick="toggleKanSubmenu(this, event)" title="Inventory">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-box-seam"></i></span>
                    <span class="kan-nav-text">Inventory</span>
                    <span class="kan-nav-badge badge-amber">6</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
                <ul class="kan-nav-submenu">
                    <li class="kan-subnav-item">
<<<<<<< HEAD
                        {{-- KAN-INVENTORY-V1: dashboard --}}
                        @php
                            $kanInvSlug = 'dashboard';
                            $kanInvActive = request()->is('inventory/workspace/' . $kanInvSlug)
                                || ($kanInvSlug === 'dashboard' && request()->is('inventory/workspace'))
                                || ($kanInvSlug === 'reports' && request()->is('inventory/workspace/reports/*'));
                            $kanInvHref = \Illuminate\Support\Facades\Route::has('kan.inventory.show')
                                ? route('kan.inventory.show', ['page' => $kanInvSlug])
                                : url('inventory/workspace/' . $kanInvSlug);
                        @endphp
                        <a href="{{ $kanInvHref }}" data-kan-full-page="true" onclick="event.stopPropagation()"
                           class="kan-subnav-link {{ $kanInvActive ? 'active' : '' }}" @if($kanInvActive) aria-current="page" @endif>
                            <span class="kan-subnav-bullet {{ $kanInvActive ? 'active-dot' : '' }}"></span>
=======
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                            Inventory Dashboard
                        </a>
                    </li>
                    <li class="kan-subnav-item">
<<<<<<< HEAD
                        {{-- KAN-INVENTORY-V1: items --}}
                        @php
                            $kanInvSlug = 'items';
                            $kanInvActive = request()->is('inventory/workspace/' . $kanInvSlug)
                                || ($kanInvSlug === 'dashboard' && request()->is('inventory/workspace'))
                                || ($kanInvSlug === 'reports' && request()->is('inventory/workspace/reports/*'));
                            $kanInvHref = \Illuminate\Support\Facades\Route::has('kan.inventory.show')
                                ? route('kan.inventory.show', ['page' => $kanInvSlug])
                                : url('inventory/workspace/' . $kanInvSlug);
                        @endphp
                        <a href="{{ $kanInvHref }}" data-kan-full-page="true" onclick="event.stopPropagation()"
                           class="kan-subnav-link {{ $kanInvActive ? 'active' : '' }}" @if($kanInvActive) aria-current="page" @endif>
                            <span class="kan-subnav-bullet {{ $kanInvActive ? 'active-dot' : '' }}"></span>
=======
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                            Items / SKUs
                        </a>
                    </li>
                    <li class="kan-subnav-item">
<<<<<<< HEAD
                        {{-- KAN-INVENTORY-V1: stock-management --}}
                        @php
                            $kanInvSlug = 'stock-management';
                            $kanInvActive = request()->is('inventory/workspace/' . $kanInvSlug)
                                || ($kanInvSlug === 'dashboard' && request()->is('inventory/workspace'))
                                || ($kanInvSlug === 'reports' && request()->is('inventory/workspace/reports/*'));
                            $kanInvHref = \Illuminate\Support\Facades\Route::has('kan.inventory.show')
                                ? route('kan.inventory.show', ['page' => $kanInvSlug])
                                : url('inventory/workspace/' . $kanInvSlug);
                        @endphp
                        <a href="{{ $kanInvHref }}" data-kan-full-page="true" onclick="event.stopPropagation()"
                           class="kan-subnav-link {{ $kanInvActive ? 'active' : '' }}" @if($kanInvActive) aria-current="page" @endif>
                            <span class="kan-subnav-bullet {{ $kanInvActive ? 'active-dot' : '' }}"></span>
=======
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                            Stock Management
                        </a>
                    </li>
                    <li class="kan-subnav-item">
<<<<<<< HEAD
                        {{-- KAN-INVENTORY-V1: stock-movements --}}
                        @php
                            $kanInvSlug = 'stock-movements';
                            $kanInvActive = request()->is('inventory/workspace/' . $kanInvSlug)
                                || ($kanInvSlug === 'dashboard' && request()->is('inventory/workspace'))
                                || ($kanInvSlug === 'reports' && request()->is('inventory/workspace/reports/*'));
                            $kanInvHref = \Illuminate\Support\Facades\Route::has('kan.inventory.show')
                                ? route('kan.inventory.show', ['page' => $kanInvSlug])
                                : url('inventory/workspace/' . $kanInvSlug);
                        @endphp
                        <a href="{{ $kanInvHref }}" data-kan-full-page="true" onclick="event.stopPropagation()"
                           class="kan-subnav-link {{ $kanInvActive ? 'active' : '' }}" @if($kanInvActive) aria-current="page" @endif>
                            <span class="kan-subnav-bullet {{ $kanInvActive ? 'active-dot' : '' }}"></span>
=======
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                            Stock Movements
                        </a>
                    </li>
                    <li class="kan-subnav-item">
<<<<<<< HEAD
                        {{-- KAN-INVENTORY-V1: stock-adjustments --}}
                        @php
                            $kanInvSlug = 'stock-adjustments';
                            $kanInvActive = request()->is('inventory/workspace/' . $kanInvSlug)
                                || ($kanInvSlug === 'dashboard' && request()->is('inventory/workspace'))
                                || ($kanInvSlug === 'reports' && request()->is('inventory/workspace/reports/*'));
                            $kanInvHref = \Illuminate\Support\Facades\Route::has('kan.inventory.show')
                                ? route('kan.inventory.show', ['page' => $kanInvSlug])
                                : url('inventory/workspace/' . $kanInvSlug);
                        @endphp
                        <a href="{{ $kanInvHref }}" data-kan-full-page="true" onclick="event.stopPropagation()"
                           class="kan-subnav-link {{ $kanInvActive ? 'active' : '' }}" @if($kanInvActive) aria-current="page" @endif>
                            <span class="kan-subnav-bullet {{ $kanInvActive ? 'active-dot' : '' }}"></span>
=======
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                            Stock Adjustments
                        </a>
                    </li>
                    <li class="kan-subnav-item">
<<<<<<< HEAD
                        {{-- KAN-INVENTORY-V1: warehouses --}}
                        @php
                            $kanInvSlug = 'warehouses';
                            $kanInvActive = request()->is('inventory/workspace/' . $kanInvSlug)
                                || ($kanInvSlug === 'dashboard' && request()->is('inventory/workspace'))
                                || ($kanInvSlug === 'reports' && request()->is('inventory/workspace/reports/*'));
                            $kanInvHref = \Illuminate\Support\Facades\Route::has('kan.inventory.show')
                                ? route('kan.inventory.show', ['page' => $kanInvSlug])
                                : url('inventory/workspace/' . $kanInvSlug);
                        @endphp
                        <a href="{{ $kanInvHref }}" data-kan-full-page="true" onclick="event.stopPropagation()"
                           class="kan-subnav-link {{ $kanInvActive ? 'active' : '' }}" @if($kanInvActive) aria-current="page" @endif>
                            <span class="kan-subnav-bullet {{ $kanInvActive ? 'active-dot' : '' }}"></span>
=======
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                            Warehouses
                        </a>
                    </li>
                    <li class="kan-subnav-item">
<<<<<<< HEAD
                        {{-- KAN-INVENTORY-V1: reports --}}
                        @php
                            $kanInvSlug = 'reports';
                            $kanInvActive = request()->is('inventory/workspace/' . $kanInvSlug)
                                || ($kanInvSlug === 'dashboard' && request()->is('inventory/workspace'))
                                || ($kanInvSlug === 'reports' && request()->is('inventory/workspace/reports/*'));
                            $kanInvHref = \Illuminate\Support\Facades\Route::has('kan.inventory.show')
                                ? route('kan.inventory.show', ['page' => $kanInvSlug])
                                : url('inventory/workspace/' . $kanInvSlug);
                        @endphp
                        <a href="{{ $kanInvHref }}" data-kan-full-page="true" onclick="event.stopPropagation()"
                           class="kan-subnav-link {{ $kanInvActive ? 'active' : '' }}" @if($kanInvActive) aria-current="page" @endif>
                            <span class="kan-subnav-bullet {{ $kanInvActive ? 'active-dot' : '' }}"></span>
=======
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                            Reports
                        </a>
                    </li>
                </ul>
            </li>

            <!-- 6. Finance (Expandable Submenu matching Reference Image) -->
            <li class="kan-nav-item has-submenu {{ $isFinance ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="kan-nav-link kan-submenu-toggle" onclick="toggleKanSubmenu(this, event)" title="Finance">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-cash-stack"></i></span>
                    <span class="kan-nav-text">Finance</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
                <ul class="kan-nav-submenu">
<<<<<<< HEAD
                    {{-- KAN_FINANCE_TOP_LINKS_V1 --}}
                    @foreach($kanFinanceTopPages as $kanPageKey => $kanPageLabel)
                    <li class="kan-subnav-item">
                        <a href="{{ $kanFinanceUrl($kanPageKey) }}" class="kan-subnav-link {{ $kanFinanceCompany !== null && $kanFinancePage === $kanPageKey ? 'active' : '' }}"
                           @if($kanFinanceCompany !== null && $kanFinancePage === $kanPageKey) aria-current="page"
                           @elseif($kanFinanceCompany === null) aria-disabled="true" title="Finance access is not configured for this user" @endif>
                            <span class="kan-subnav-bullet {{ $kanFinanceCompany !== null && $kanFinancePage === $kanPageKey ? 'active-dot' : '' }}"></span>
                            {{ $kanPageLabel }}
                        </a>
                    </li>
                    @endforeach
                    <!-- General Ledger Nested Submenu -->
                    <li class="kan-subnav-item kan-subnav-nested-item {{ $kanFinanceLedgerActive ? 'open' : '' }}">
                        <a href="javascript:void(0)" class="kan-subnav-link kan-subnav-nested-toggle {{ $kanFinanceLedgerActive ? 'active' : '' }}" onclick="toggleKanNestedSubmenu(this, event)">
                            <span style="display:flex; align-items:center;">
                                <span class="kan-subnav-bullet {{ $kanFinanceLedgerActive ? 'active-dot' : '' }}"></span>
=======
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Finance Dashboard
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Accounts Payable
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Accounts Receivable
                        </a>
                    </li>
                    <!-- General Ledger Nested Submenu -->
                    <li class="kan-subnav-item kan-subnav-nested-item">
                        <a href="javascript:void(0)" class="kan-subnav-link kan-subnav-nested-toggle" onclick="toggleKanNestedSubmenu(this, event)">
                            <span style="display:flex; align-items:center;">
                                <span class="kan-subnav-bullet"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                                General Ledger
                            </span>
                            <i class="bi bi-chevron-right kan-subnav-nested-arrow"></i>
                        </a>
                        <ul class="kan-subnav-nested-list">
<<<<<<< HEAD
                            @foreach($kanFinanceLedgerPages as $kanPageKey => $kanPageLabel)
                            <li>
                                <a href="{{ $kanFinanceUrl($kanPageKey) }}" class="kan-subnav-link {{ $kanFinanceCompany !== null && $kanFinancePage === $kanPageKey ? 'active' : '' }}"
                                   @if($kanFinanceCompany !== null && $kanFinancePage === $kanPageKey) aria-current="page"
                                   @elseif($kanFinanceCompany === null) aria-disabled="true" title="Finance access is not configured for this user" @endif>
                                    <span class="kan-subnav-bullet {{ $kanFinanceCompany !== null && $kanFinancePage === $kanPageKey ? 'active-dot' : '' }}"></span>{{ $kanPageLabel }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="kan-subnav-item">
                        {{-- KAN_BANK_CASH_MENU_V1 --}}
                        <a href="{{ route('kan.finance.bank.open', request()->routeIs('kan.finance.screen') || request()->routeIs('kan.finance.bank.screen') ? ['company'=>request()->route('company')] : []) }}" class="kan-subnav-link {{ request()->routeIs('kan.finance.bank.*') ? 'active' : '' }}" @if(request()->routeIs('kan.finance.bank.*')) aria-current="page" @endif>
                            <span class="kan-subnav-bullet {{ request()->routeIs('kan.finance.bank.*') ? 'active-dot' : '' }}"></span>
=======
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Chart of Accounts</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Journal Entries</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Trial Balance</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Opening Balances</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Reports</a></li>
                        </ul>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                            Bank &amp; Cash
                        </a>
                    </li>
                    <!-- Budget & Forecast Nested Submenu -->
<<<<<<< HEAD
                    {{-- KAN-BF-INTEGRATION-V2: update only this nested Finance submenu --}}
                    @php
                        $kanBfOpen = request()->is('finance/budget-forecast') || request()->is('finance/budget-forecast/*');
                        $kanBfPages = [
                            'overview' => 'Overview',
                            'budgets' => 'Budgets',
                            'forecasts' => 'Forecasts',
                            'comparisons' => 'Comparisons',
                            'scenario-planning' => 'Scenario Planning',
                            'reports' => 'Reports',
                        ];
                    @endphp
                    <li class="kan-subnav-item kan-subnav-nested-item {{ $kanBfOpen ? 'open' : '' }}">
                        <a href="javascript:void(0)" class="kan-subnav-link kan-subnav-nested-toggle {{ $kanBfOpen ? 'active' : '' }}"
                           aria-expanded="{{ $kanBfOpen ? 'true' : 'false' }}"
                           onclick="toggleKanNestedSubmenu(this, event); this.setAttribute('aria-expanded', this.closest('.kan-subnav-nested-item').classList.contains('open') ? 'true' : 'false');">
                            <span style="display:flex; align-items:center;">
                                <span class="kan-subnav-bullet {{ $kanBfOpen ? 'active-dot' : '' }}"></span>
=======
                    <li class="kan-subnav-item kan-subnav-nested-item">
                        <a href="javascript:void(0)" class="kan-subnav-link kan-subnav-nested-toggle" onclick="toggleKanNestedSubmenu(this, event)">
                            <span style="display:flex; align-items:center;">
                                <span class="kan-subnav-bullet"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                                Budget &amp; Forecast
                            </span>
                            <i class="bi bi-chevron-right kan-subnav-nested-arrow"></i>
                        </a>
                        <ul class="kan-subnav-nested-list">
<<<<<<< HEAD
                            @foreach($kanBfPages as $kanBfSlug => $kanBfLabel)
                                @php
                                    $kanBfActive = request()->is('finance/budget-forecast/' . $kanBfSlug)
                                        || ($kanBfSlug === 'overview' && request()->is('finance/budget-forecast'));
                                    $kanBfHref = \Illuminate\Support\Facades\Route::has('kan.budget-forecast.show')
                                        ? route('kan.budget-forecast.show', ['page' => $kanBfSlug])
                                        : url('finance/budget-forecast/' . $kanBfSlug);
                                @endphp
                                <li><a href="{{ $kanBfHref }}"
                                       data-kan-full-page="true" onclick="event.stopPropagation()"
                                       class="kan-subnav-link {{ $kanBfActive ? 'active' : '' }}"
                                       @if($kanBfActive) aria-current="page" @endif>
                                    <span class="kan-subnav-bullet {{ $kanBfActive ? 'active-dot' : '' }}"></span>{{ $kanBfLabel }}
                                </a></li>
                            @endforeach
=======
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Overview</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Budgets</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Forecasts</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Comparisons</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Scenario Planning</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Reports</a></li>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                        </ul>
                    </li>
                </ul>
            </li>

            <!-- 7. Manufacturing -->
            <li class="kan-nav-item">
                <a href="javascript:void(0)" class="kan-nav-link" title="Manufacturing">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-gear-wide-connected"></i></span>
                    <span class="kan-nav-text">Manufacturing</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
            </li>

            <!-- 8. Projects -->
            <li class="kan-nav-item">
                <a href="javascript:void(0)" class="kan-nav-link" title="Projects">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-kanban"></i></span>
                    <span class="kan-nav-text">Projects</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
            </li>

            <!-- SECTION 3: MANAGEMENT -->
            <li class="kan-nav-group-label">Management</li>

            <!-- 9. HR & Payroll -->
            <li class="kan-nav-item">
<<<<<<< HEAD
                <a href="https://hrms1.kaninfos.com/dashboard/#" target="_blank" rel="noopener noreferrer" data-kan-full-page="true" class="kan-nav-link" title="HR &amp; Payroll">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-people-fill"></i></span>
                    <span class="kan-nav-text">HR &amp; Payroll</span>
                    <i class="bi bi-box-arrow-up-right kan-nav-arrow" style="font-size: 9.5px !important;"></i>
=======
                <a href="javascript:void(0)" class="kan-nav-link" title="HR & Payroll">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-people-fill"></i></span>
                    <span class="kan-nav-text">HR &amp; Payroll</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                </a>
            </li>

            @php
<<<<<<< HEAD
                $isReports = request()->is('reports*') || request()->is('report*') || request()->routeIs('kan.reports.finance.*');
                $kanReportsCompany = (request()->routeIs('kan.finance.screen') || request()->routeIs('kan.finance.bank.screen') || request()->routeIs('kan.reports.finance.screen') || request()->routeIs('kan.reports.finance.advanced.screen')) ? request()->route('company') : null;
                $kanReportPage = request()->routeIs('kan.reports.finance.screen') ? request()->route('page') : null;
                $kanAdvancedReport = request()->routeIs('kan.reports.finance.advanced.screen') ? request()->route('module') : null;
=======
                $isReports = request()->is('reports*') || request()->is('report*');
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
            @endphp
            <!-- 10. Reports (Expandable Submenu matching Reference Image) -->
            <li class="kan-nav-item has-submenu {{ $isReports ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="kan-nav-link kan-submenu-toggle" onclick="toggleKanSubmenu(this, event)" title="Reports">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-bar-chart-line-fill"></i></span>
                    <span class="kan-nav-text">Reports</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
                <ul class="kan-nav-submenu">
                    <li class="kan-subnav-item">
<<<<<<< HEAD
                        <a href="{{ route('kan.reports.finance.open', array_filter(['page'=>'landing','company'=>$kanReportsCompany])) }}" class="kan-subnav-link {{ $kanReportPage === 'landing' ? 'active' : '' }}">
                            <span class="kan-subnav-bullet {{ $kanReportPage === 'landing' ? 'active-dot' : '' }}"></span>
=======
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                            All Reports
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            My Reports
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Scheduled Reports
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Report Builder
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Favorites
                        </a>
                    </li>
                    <!-- Financial Reports Nested Submenu -->
<<<<<<< HEAD
                    <li class="kan-subnav-item kan-subnav-nested-item {{ ($kanReportPage || $kanAdvancedReport) ? 'open' : '' }}">
=======
                    <li class="kan-subnav-item kan-subnav-nested-item">
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                        <a href="javascript:void(0)" class="kan-subnav-link kan-subnav-nested-toggle" onclick="toggleKanNestedSubmenu(this, event)">
                            <span style="display:flex; align-items:center;">
                                <span class="kan-subnav-bullet"></span>
                                Financial Reports
                            </span>
                            <i class="bi bi-chevron-right kan-subnav-nested-arrow"></i>
                        </a>
                        <ul class="kan-subnav-nested-list">
<<<<<<< HEAD
                            <li><a href="{{ route('kan.reports.finance.open', array_filter(['page'=>'landing','company'=>$kanReportsCompany])) }}" class="kan-subnav-link {{ $kanReportPage === 'landing' ? 'active' : '' }}"><span class="kan-subnav-bullet"></span>Financial Performance</a></li>
                            <li><a href="{{ route('kan.reports.finance.open', array_filter(['page'=>'summary','company'=>$kanReportsCompany])) }}" class="kan-subnav-link {{ $kanReportPage && $kanReportPage !== 'landing' ? 'active' : '' }}"><span class="kan-subnav-bullet {{ $kanReportPage && $kanReportPage !== 'landing' ? 'active-dot' : '' }}"></span>Budget vs Actual</a></li>
                            <li><a href="{{ route('kan.reports.finance.advanced.open', array_filter(['module'=>'pnl','company'=>$kanReportsCompany])) }}" class="kan-subnav-link {{ $kanAdvancedReport === 'pnl' ? 'active' : '' }}"><span class="kan-subnav-bullet {{ $kanAdvancedReport === 'pnl' ? 'active-dot' : '' }}"></span>P&amp;L Statement</a></li>
                            <li>{{-- KAN-REPORTS-WORKSPACE-V1: balance-sheet --}}
<a href="{{ url('reports/workspace/balance-sheet/overview') }}" data-kan-full-page="true" onclick="event.stopPropagation()"
   class="kan-subnav-link {{ request()->is('reports/workspace/balance-sheet*') ? 'active' : '' }}"
   @if(request()->is('reports/workspace/balance-sheet*')) aria-current="page" @endif>
    <span class="kan-subnav-bullet {{ request()->is('reports/workspace/balance-sheet*') ? 'active-dot' : '' }}"></span>
    Balance Sheet
</a></li>
                            <li>{{-- KAN-REPORTS-WORKSPACE-V1: cash-flow --}}
<a href="{{ url('reports/workspace/cash-flow/overview') }}" data-kan-full-page="true" onclick="event.stopPropagation()"
   class="kan-subnav-link {{ request()->is('reports/workspace/cash-flow*') ? 'active' : '' }}"
   @if(request()->is('reports/workspace/cash-flow*')) aria-current="page" @endif>
    <span class="kan-subnav-bullet {{ request()->is('reports/workspace/cash-flow*') ? 'active-dot' : '' }}"></span>
    Cash Flow Statement
</a></li>
                            <li><a href="{{ route('kan.reports.finance.advanced.open', array_filter(['module'=>'forecast','company'=>$kanReportsCompany])) }}" class="kan-subnav-link {{ $kanAdvancedReport === 'forecast' ? 'active' : '' }}"><span class="kan-subnav-bullet {{ $kanAdvancedReport === 'forecast' ? 'active-dot' : '' }}"></span>Forecast vs Actual</a></li>
                        </ul>
                    </li>
                    <li class="kan-subnav-item">
                        {{-- KAN-REPORTS-WORKSPACE-V1: operational --}}
<a href="{{ url('reports/workspace/operational/overview') }}" data-kan-full-page="true" onclick="event.stopPropagation()"
   class="kan-subnav-link {{ request()->is('reports/workspace/operational*') ? 'active' : '' }}"
   @if(request()->is('reports/workspace/operational*')) aria-current="page" @endif>
    <span class="kan-subnav-bullet {{ request()->is('reports/workspace/operational*') ? 'active-dot' : '' }}"></span>
    Operational Reports
</a>
=======
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>P&amp;L Statement</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Balance Sheet</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Cash Flow Statement</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Budget vs Actual</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Forecast vs Actual</a></li>
                        </ul>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Operational Reports
                        </a>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Management Reports
                        </a>
                    </li>
                </ul>
            </li>

            <!-- 11. Master Data (Vendor & Customer Registration - Matches Reference Mockup) -->
            @php
                $isVendorCustomer = request()->is('master-data/vendor-customer*');
            @endphp
            <li class="kan-nav-item has-submenu {{ $isMasterData ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="kan-nav-link kan-submenu-toggle" onclick="toggleKanSubmenu(this, event)" title="Master Data">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-stack"></i></span>
                    <span class="kan-nav-text">Master Data</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
                <ul class="kan-nav-submenu">
                    <li class="kan-subnav-item">
                        <a href="{{ url('master-data/vendor-customer') }}" class="kan-subnav-link {{ $isVendorCustomer ? 'active' : '' }}" title="Vendor & Customer Registration">
                            <span class="kan-subnav-bullet {{ $isVendorCustomer ? 'active-dot' : '' }}"></span>
                            Vendor &amp; Customer
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link" title="Item Master">
                            <span class="kan-subnav-bullet"></span>
                            Item Master
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link" title="Price List / Rate Type">
                            <span class="kan-subnav-bullet"></span>
                            Price List / Rate Type
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link" title="Tax & Charges">
                            <span class="kan-subnav-bullet"></span>
                            Tax &amp; Charges
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link" title="UOM / Categories">
                            <span class="kan-subnav-bullet"></span>
                            UOM / Categories
                        </a>
                    </li>
                </ul>
            </li>

<<<<<<< HEAD
            <!-- 11. Integrations — KAN_V2_INTEGRATIONS_MENU -->
            {{-- KAN_DATA_RESIDENCY_INTEGRATION_V2 --}}
            @php
                $kanResidencyVisible = Route::has('kan.residency.open')
                    && class_exists(\App\Http\Controllers\KanResidencyController::class)
                    && \App\Http\Controllers\KanResidencyController::menuAllowed();
            @endphp
            @if(Route::has('kan.einvoice.settings') || $kanResidencyVisible)
            <li class="kan-nav-item has-submenu {{ request()->is('kan/integrations/einvoice*') || request()->is('kan/approvals*') || request()->is('kan/einvoice*') || request()->is('kan/integrations/eway*') || request()->routeIs('kan.residency.*') ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="kan-nav-link kan-submenu-toggle" onclick="toggleKanSubmenu(this, event)" title="Integrations">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-plugin"></i></span>
                    <span class="kan-nav-text">Integrations</span><i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
                <ul class="kan-nav-submenu">
                    @if(Route::has('kan.einvoice.settings'))
                    @if(\App\Kan\EInvoice\Access::admin())
                    <li class="kan-subnav-item"><a href="{{ route('kan.einvoice.settings') }}" class="kan-subnav-link {{ request()->is('kan/integrations/einvoice*') || request()->is('kan/approvals*') || request()->is('kan/einvoice*') ? 'active' : '' }}"><span class="kan-subnav-bullet"></span>e-Invoicing</a></li>
                    {{-- KAN_EWAY_MENU_V1 --}}
                    @if(Route::has('kan.eway.settings'))
                    <li class="kan-subnav-item"><a href="{{ route('kan.eway.settings') }}" class="kan-subnav-link {{ request()->is('kan/integrations/eway*') ? 'active' : '' }}"><span class="kan-subnav-bullet"></span>e-Way Bills</a></li>
                    @endif
                    @else
                    <li class="kan-subnav-item"><a href="{{ route('kan.approvals.queue') }}" class="kan-subnav-link {{ request()->is('kan/approvals*') ? 'active' : '' }}"><span class="kan-subnav-bullet"></span>e-Invoicing</a></li>
                    @endif
                    @endif
                    @if($kanResidencyVisible)
                    <li class="kan-subnav-item">
                        <a href="{{ route('kan.residency.open') }}" class="kan-subnav-link {{ request()->routeIs('kan.residency.*') ? 'active' : '' }}" title="Data Residency &amp; Sovereignty">
                            <span class="kan-subnav-bullet {{ request()->routeIs('kan.residency.*') ? 'active-dot' : '' }}"></span>
                            Data Residency
                        </a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif


            <!-- 12. Settings -->
            {{-- KAN-INVOICE-STUDIO-V2: SETTINGS --}}
            @include('kan-invoice-studio.settings-menu')
=======
            <!-- 11. Integrations -->
            <li class="kan-nav-item">
                <a href="javascript:void(0)" class="kan-nav-link" title="Integrations">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-plugin"></i></span>
                    <span class="kan-nav-text">Integrations</span>
                </a>
            </li>

            <!-- 12. Settings -->
            <li class="kan-nav-item">
                <a href="javascript:void(0)" class="kan-nav-link" title="Settings">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-sliders2"></i></span>
                    <span class="kan-nav-text">Settings</span>
                </a>
            </li>
>>>>>>> b590fa8c99438368966b676adb76b2792be69130

            <!-- SECTION 4: ADMINISTRATION -->
            <li class="kan-nav-group-label">Administration</li>

            @php
                $isAdmin = request()->is('admin*');
            @endphp
            <li class="kan-nav-item has-submenu {{ $isAdmin ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="kan-nav-link kan-submenu-toggle" onclick="toggleKanSubmenu(this, event)" title="Administration">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-shield-lock-fill"></i></span>
                    <span class="kan-nav-text">Administration</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
                <ul class="kan-nav-submenu">
                    <li class="kan-subnav-item">
                        <a href="{{ url('admin/users') }}" class="kan-subnav-link {{ request()->is('admin/users*') ? 'active' : '' }}" title="User & Roles Management">
                            <span class="kan-subnav-bullet {{ request()->is('admin/users*') ? 'active-dot' : '' }}"></span>
                            Users &amp; Roles
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="{{ url('admin/roles') }}" class="kan-subnav-link {{ request()->is('admin/roles*') ? 'active' : '' }}" title="Roles & Permissions Matrix">
                            <span class="kan-subnav-bullet {{ request()->is('admin/roles*') ? 'active-dot' : '' }}"></span>
                            Roles &amp; Permissions
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="{{ url('admin/branding') }}" class="kan-subnav-link {{ request()->is('admin/branding*') ? 'active' : '' }}" title="Company Logos & Signatures">
                            <span class="kan-subnav-bullet {{ request()->is('admin/branding*') ? 'active-dot' : '' }}"></span>
                            Company &amp; Branding
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>

    <!-- Sidebar Bottom Area: Upgrade Card + Collapse Toggle -->
    <div class="kan-sidebar-bottom">
        <div class="kan-upgrade-card">
            <div class="kan-upgrade-crown">👑</div>
            <div class="kan-upgrade-title">Upgrade to<br>Premium Plan</div>
            <div class="kan-upgrade-desc">Unlock advanced features &amp; higher limits.</div>
            <a href="javascript:void(0)" class="kan-upgrade-btn">Upgrade Now &rarr;</a>
        </div>

        <div class="kan-collapse-trigger" id="sidebarCollapseTrigger" title="Collapse Sidebar">
            <i class="bi bi-chevron-bar-left kan-collapse-icon" id="collapseIcon"></i>
            <span class="kan-collapse-label">Collapse</span>
        </div>
    </div>
</nav>

<script>
(function() {
    // Restore sidebar collapsed state
    if (localStorage.getItem('kan_sidebar_collapsed') === '1') {
        document.body.classList.add('sidebar-collapsed');
    }

    // Global delegated collapse click
    document.addEventListener('click', function(e) {
        var trigger = e.target.closest('#sidebarCollapseTrigger');
        if (trigger) {
            document.body.classList.toggle('sidebar-collapsed');
            if (document.body.classList.contains('sidebar-collapsed')) {
                localStorage.setItem('kan_sidebar_collapsed', '1');
            } else {
                localStorage.setItem('kan_sidebar_collapsed', '0');
            }
        }
    });

    // Global Submenu click toggle (Only fires once per click, Accordion: closes other menus)
    window.toggleKanSubmenu = function(el, e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        var parent = el.closest('.kan-nav-item');
        if (!parent) return;

        // If sidebar is collapsed, clicking an item expands the sidebar and opens the menu
        if (document.body.classList.contains('sidebar-collapsed')) {
            document.body.classList.remove('sidebar-collapsed');
            localStorage.setItem('kan_sidebar_collapsed', '0');
            document.querySelectorAll('.kan-sidebar .kan-nav-item.has-submenu.open').forEach(function(item) {
                if (item !== parent) item.classList.remove('open');
            });
            parent.classList.add('open');
            return;
        }

        var wasOpen = parent.classList.contains('open');

        // Close all other open submenus across sidebar
        document.querySelectorAll('.kan-sidebar .kan-nav-item.has-submenu.open').forEach(function(item) {
            if (item !== parent) {
                item.classList.remove('open');
            }
        });

        if (wasOpen) {
            parent.classList.remove('open');
        } else {
            parent.classList.add('open');
        }
    };

    // Global Nested Submenu click toggle (Accordion for 2nd-level submenus)
    window.toggleKanNestedSubmenu = function(el, e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        var item = el.closest('.kan-subnav-nested-item');
        if (!item) return;
        item.classList.toggle('open');
    };
})();
</script>
<<<<<<< HEAD

<!-- KAN-SIDEBAR-ACCORDION-V1: BEGIN -->
<style>
/* Expanded sidebar only: visibility is controlled by .open, never .active.
   Keep the existing hover flyouts and mini-sidebar styles when collapsed. */
body:not(.sidebar-collapsed) #sidebar.kan-sidebar .kan-sidebar-menu > ul.kan-nav > li.kan-nav-item.has-submenu:not(.open) > ul.kan-nav-submenu {
    display: none !important;
}
body:not(.sidebar-collapsed) #sidebar.kan-sidebar .kan-sidebar-menu > ul.kan-nav > li.kan-nav-item.has-submenu.open > ul.kan-nav-submenu {
    display: flex !important;
}
</style>
<script>
(function () {
    'use strict';
    var sidebar = document.getElementById('sidebar');
    if (!sidebar || !sidebar.classList.contains('kan-sidebar')) return;

    // On any re-initialization, clean up this patch's prior observers/listeners.
    if (window.kanSidebarAccordion && typeof window.kanSidebarAccordion.destroy === 'function') {
        window.kanSidebarAccordion.destroy();
    }

    var nav = sidebar.querySelector('.kan-sidebar-menu > .kan-nav');
    if (!nav) return;
    var observer = null;

    function allTop() {
        return Array.prototype.filter.call(nav.children, function (item) {
            return item.classList.contains('kan-nav-item');
        });
    }
    function modules() {
        return allTop().filter(function (item) {
            return item.classList.contains('has-submenu');
        });
    }
    function directToggle(item) {
        return Array.prototype.find.call(item.children, function (child) {
            return child.classList.contains('kan-submenu-toggle') ||
                child.classList.contains('kan-subnav-nested-toggle');
        });
    }
    function syncAria(item) {
        var toggle = directToggle(item);
        if (toggle) toggle.setAttribute('aria-expanded', item.classList.contains('open') ? 'true' : 'false');
    }
    function setOpen(item, open) {
        if (item.classList.contains('open') !== open) item.classList.toggle('open', open);
        syncAria(item);
    }
    function closeExcept(keep) {
        modules().forEach(function (item) {
            setOpen(item, item === keep);
        });
    }
    function nestedSiblings(item) {
        return Array.prototype.filter.call(item.parentElement.children, function (sibling) {
            return sibling.classList.contains('kan-subnav-nested-item');
        });
    }
    function openNested(item) {
        nestedSiblings(item).forEach(function (sibling) {
            setOpen(sibling, sibling === item);
        });
    }
    function topOf(el) {
        var item = el.closest('.kan-nav-item');
        return item && item.parentElement === nav ? item : null;
    }
    function normalizePath(value) {
        try {
            var url = new URL(value, window.location.href);
            if (url.origin !== window.location.origin) return null;
            return url.pathname.replace(/\/+$/, '') || '/';
        } catch (err) { return null; }
    }
    function linkForRoute(value, allowed) {
        var path = normalizePath(value);
        if (!path) return null;
        var links = Array.prototype.filter.call(sidebar.querySelectorAll('a.kan-nav-link, a.kan-subnav-link'), function (link) {
            var href = link.getAttribute('href');
            var top = topOf(link);
            return top && (!allowed || allowed.indexOf(top) !== -1) &&
                href && !/^(#|javascript:|mailto:|tel:)/i.test(href) && normalizePath(link.href) === path;
        });
        // A route may be linked more than once (e.g. All Reports / Financial Performance).
        // Prefer an active link and then whichever module is already open.
        return links.find(function (link) {
            return link.classList.contains('active') && topOf(link).classList.contains('open');
        }) || links.find(function (link) {
            return link.classList.contains('active');
        }) || links.find(function (link) {
            return topOf(link).classList.contains('open');
        }) || links[0] || null;
    }
    function expandRoute(link) {
        var top = topOf(link);
        if (!top) return;
        closeExcept(top.classList.contains('has-submenu') ? top : null);
        // Open any enclosing nested branch; sibling branches at that level close.
        var branch = link.closest('.kan-subnav-nested-item');
        while (branch && top.contains(branch)) {
            openNested(branch);
            branch = branch.parentElement.closest('.kan-subnav-nested-item');
        }
    }
    function normalizeOpen(preferred) {
        var open = modules().filter(function (item) { return item.classList.contains('open'); });
        if (open.length > 1) {
            var keep = preferred && open.indexOf(preferred) !== -1 ? preferred : null;
            var routeLink = linkForRoute(window.location.href, open);
            keep = keep || (routeLink && topOf(routeLink)) ||
                open.find(function (item) { return item.classList.contains('active'); }) || open[open.length - 1];
            closeExcept(keep);
        }
        modules().forEach(syncAria);
        sidebar.querySelectorAll('.kan-subnav-nested-item').forEach(syncAria);
    }
    function syncRoute(url) {
        var link = linkForRoute(url);
        if (link) expandRoute(link);
        else {
            // Custom detail pages may have no exact sidebar URL. Retain the server's
            // active module, where present, without disturbing its active highlight.
            var active = modules().filter(function (item) { return item.classList.contains('active'); });
            if (active.length === 1) closeExcept(active[0]);
            else normalizeOpen();
        }
    }

    // Replace the two existing global inline handlers; no extra click handler is added.
    window.toggleKanSubmenu = function (el, event) {
        if (event) { event.preventDefault(); event.stopPropagation(); }
        var parent = topOf(el);
        if (!parent || !parent.classList.contains('has-submenu')) return;
        var collapsed = document.body.classList.contains('sidebar-collapsed');
        var shouldOpen = collapsed || !parent.classList.contains('open');
        if (collapsed) {
            document.body.classList.remove('sidebar-collapsed');
            try { localStorage.setItem('kan_sidebar_collapsed', '0'); } catch (err) {}
        }
        closeExcept(shouldOpen ? parent : null);
    };
    window.toggleKanNestedSubmenu = function (el, event) {
        if (event) { event.preventDefault(); event.stopPropagation(); }
        var item = el.closest('.kan-subnav-nested-item');
        if (!item || !sidebar.contains(item)) return;
        if (item.classList.contains('open')) setOpen(item, false);
        else openNested(item);
    };

    // The ERP's AJAX updater can add .open without clearing existing branches.
    // Detect external class updates as well as regular inline toggle clicks.
    if (typeof MutationObserver !== 'undefined') {
        observer = new MutationObserver(function (records) {
            var topItems = allTop();
            var lastOpened = null;
            var lastActivated = null;
            records.forEach(function (record) {
                var item = record.target;
                if (topItems.indexOf(item) === -1) return;
                var old = (record.oldValue || '').split(/\s+/);
                if (old.indexOf('open') === -1 && item.classList.contains('open')) lastOpened = item;
                if (old.indexOf('active') === -1 && item.classList.contains('active')) lastActivated = item;
            });
            // Direct page links such as Dashboard have no accordion branch.
            if (lastActivated && !lastActivated.classList.contains('has-submenu')) closeExcept(null);
            else normalizeOpen(lastOpened || lastActivated);
        });
        observer.observe(nav, { attributes: true, attributeFilter: ['class'], attributeOldValue: true, subtree: true });
    }
    function onNavigated(event) {
        syncRoute(event.detail && event.detail.url ? event.detail.url : window.location.href);
    }
    function onPopState() {
        syncRoute(window.location.href);
    }
    document.addEventListener('kan:navigated', onNavigated);
    window.addEventListener('popstate', onPopState);

    // Initial page render may contain more than one server-rendered .open state.
    var initialLink = linkForRoute(window.location.href);
    if (initialLink) expandRoute(initialLink);
    else normalizeOpen();

    window.kanSidebarAccordion = {
        syncActive: syncRoute,
        destroy: function () {
            if (observer) observer.disconnect();
            document.removeEventListener('kan:navigated', onNavigated);
            window.removeEventListener('popstate', onPopState);
        }
    };
})();
</script>
<!-- KAN-SIDEBAR-ACCORDION-V1: END -->
=======
>>>>>>> b590fa8c99438368966b676adb76b2792be69130
