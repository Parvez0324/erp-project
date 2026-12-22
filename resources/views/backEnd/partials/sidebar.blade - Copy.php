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
                $isSale = (request()->is('sale*') || request()->is('quotation*') || $isCustomer) && !request()->is('purchase*') && !request()->is('contact/supplier*') && !request()->is('purchase/vendors*');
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
                        <a href="{{ url('sale/invoices') }}" class="kan-subnav-link {{ (request()->is('sale/invoices*') || request()->is('sale/invoice*') || request()->is('sale')) && !request()->is('sale/sale*') && !$isCustomer ? 'active' : '' }}">
                            <span class="kan-subnav-bullet {{ (request()->is('sale/invoices*') || request()->is('sale/invoice*') || request()->is('sale')) && !request()->is('sale/sale*') && !$isCustomer ? 'active-dot' : '' }}"></span>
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
                        <a href="{{ url('purchase/purchase_order') }}" class="kan-subnav-link {{ request()->is('purchase/purchase_order*') ? 'active' : '' }}" title="Purchase Orders">
                            <span class="kan-subnav-bullet {{ request()->is('purchase/purchase_order*') ? 'active-dot' : '' }}"></span>
                            Purchase Orders
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="{{ url('inventory/purchase-order-recieve') }}" class="kan-subnav-link {{ request()->is('inventory/purchase-order-recieve*') ? 'active' : '' }}" title="Purchase Receipts">
                            <span class="kan-subnav-bullet {{ request()->is('inventory/purchase-order-recieve*') ? 'active-dot' : '' }}"></span>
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
                        <a href="javascript:void(0)" class="kan-subnav-link" title="Coming Soon">
                            <span class="kan-subnav-bullet"></span>
                            Payments
                        </a>
                    </li>
                </ul>
            </li>

            <!-- SECTION 2: OPERATIONS -->
            <li class="kan-nav-group-label">Operations</li>

            @php
                $isInventory = request()->is('inventory*') && !request()->is('inventory/purchase-order-recieve*');
                $isFinance = request()->is('finance*') || request()->is('account*');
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
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Inventory Dashboard
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Items / SKUs
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Stock Management
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Stock Movements
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Stock Adjustments
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Warehouses
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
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
                                General Ledger
                            </span>
                            <i class="bi bi-chevron-right kan-subnav-nested-arrow"></i>
                        </a>
                        <ul class="kan-subnav-nested-list">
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
                            Bank &amp; Cash
                        </a>
                    </li>
                    <!-- Budget & Forecast Nested Submenu -->
                    <li class="kan-subnav-item kan-subnav-nested-item">
                        <a href="javascript:void(0)" class="kan-subnav-link kan-subnav-nested-toggle" onclick="toggleKanNestedSubmenu(this, event)">
                            <span style="display:flex; align-items:center;">
                                <span class="kan-subnav-bullet"></span>
                                Budget &amp; Forecast
                            </span>
                            <i class="bi bi-chevron-right kan-subnav-nested-arrow"></i>
                        </a>
                        <ul class="kan-subnav-nested-list">
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Overview</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Budgets</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Forecasts</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Comparisons</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Scenario Planning</a></li>
                            <li><a href="javascript:void(0)" class="kan-subnav-link"><span class="kan-subnav-bullet"></span>Reports</a></li>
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
                <a href="javascript:void(0)" class="kan-nav-link" title="HR & Payroll">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-people-fill"></i></span>
                    <span class="kan-nav-text">HR &amp; Payroll</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
            </li>

            @php
                $isReports = request()->is('reports*') || request()->is('report*');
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
                        <a href="javascript:void(0)" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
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
                    <li class="kan-subnav-item kan-subnav-nested-item">
                        <a href="javascript:void(0)" class="kan-subnav-link kan-subnav-nested-toggle" onclick="toggleKanNestedSubmenu(this, event)">
                            <span style="display:flex; align-items:center;">
                                <span class="kan-subnav-bullet"></span>
                                Financial Reports
                            </span>
                            <i class="bi bi-chevron-right kan-subnav-nested-arrow"></i>
                        </a>
                        <ul class="kan-subnav-nested-list">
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

            <!-- 11. Integrations — KAN_V2_INTEGRATIONS_MENU -->
            @if(Route::has('kan.einvoice.settings'))
            <li class="kan-nav-item has-submenu {{ request()->is('kan/integrations/einvoice*') || request()->is('kan/approvals*') || request()->is('kan/einvoice*') || request()->is('kan/integrations/eway*') ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="kan-nav-link kan-submenu-toggle" onclick="toggleKanSubmenu(this, event)" title="Integrations">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-plugin"></i></span>
                    <span class="kan-nav-text">Integrations</span><i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
                <ul class="kan-nav-submenu">
                    @if(\App\Kan\EInvoice\Access::admin())
                    <li class="kan-subnav-item"><a href="{{ route('kan.einvoice.settings') }}" class="kan-subnav-link {{ request()->is('kan/integrations/einvoice*') || request()->is('kan/approvals*') || request()->is('kan/einvoice*') ? 'active' : '' }}"><span class="kan-subnav-bullet"></span>e-Invoicing</a></li>
                    {{-- KAN_EWAY_MENU_V1 --}}
                    @if(Route::has('kan.eway.settings'))
                    <li class="kan-subnav-item"><a href="{{ route('kan.eway.settings') }}" class="kan-subnav-link {{ request()->is('kan/integrations/eway*') ? 'active' : '' }}"><span class="kan-subnav-bullet"></span>e-Way Bills</a></li>
                    @endif
                    @else
                    <li class="kan-subnav-item"><a href="{{ route('kan.approvals.queue') }}" class="kan-subnav-link {{ request()->is('kan/approvals*') ? 'active' : '' }}"><span class="kan-subnav-bullet"></span>e-Invoicing</a></li>
                    @endif
                </ul>
            </li>
            @endif

            <!-- 12. Settings -->
            <li class="kan-nav-item">
                <a href="javascript:void(0)" class="kan-nav-link" title="Settings">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-sliders2"></i></span>
                    <span class="kan-nav-text">Settings</span>
                </a>
            </li>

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
