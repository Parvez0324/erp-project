<!-- KAN ERP REDESIGNED SIDEBAR (Exact Match to Reference Mockup Image) -->
<nav id="sidebar" class="kan-sidebar">
    <!-- Brand / Official KAN ERP Logo (Matching Image 1) -->
    <div class="kan-sidebar-header">
        <a href="{{ route('home') }}" class="kan-sidebar-brand" title="KAN ERP">
            <div class="kan-brand-logo-icon" style="display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 7px; background: #2563EB; flex-shrink: 0;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M6 5V19M6 12L15 5M9.5 12L16.5 19" stroke="white" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <span class="kan-brand-title" style="font-size: 17px; font-weight: 800; color: #FFFFFF; letter-spacing: 0.5px;">KAN ERP</span>
        </a>
    </div>

    <!-- Navigation List (Exact Match to Image 1: Zero Section Labels, Zero Badges) -->
    <div class="kan-sidebar-menu">
        <ul class="kan-nav">
            @php
                $isCustomer = request()->routeIs('customer*') || request()->is('contact/customer*');
                $isSale = request()->is('sale*') || request()->is('quotation*') || $isCustomer;
                $isHome = (request()->routeIs('home') || request()->is('home') || request()->is('/')) && !$isSale;
            @endphp

            <!-- 1. Dashboard -->
            <li class="kan-nav-item {{ $isHome ? 'active' : '' }}">
                <a href="{{ route('home') }}" class="kan-nav-link" title="Dashboard">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-speedometer2"></i></span>
                    <span class="kan-nav-text">Dashboard</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
            </li>

            <!-- 2. CRM -->
            <li class="kan-nav-item">
                <a href="javascript:void(0)" class="kan-nav-link" title="CRM">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-person-circle"></i></span>
                    <span class="kan-nav-text">CRM</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
            </li>

            <!-- 3. Sales (Active & Expanded matching Image 1) -->
            <li class="kan-nav-item has-submenu {{ $isSale ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="kan-nav-link kan-submenu-toggle" onclick="toggleKanSubmenu(this, event)" title="Sales">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-cart3"></i></span>
                    <span class="kan-nav-text">Sales</span>
                    <i class="bi bi-chevron-down kan-nav-arrow" style="color: #FFFFFF;"></i>
                </a>
                <ul class="kan-nav-submenu" style="{{ $isSale ? 'display: block;' : '' }}">
                    <li class="kan-subnav-item">
                        <a href="{{ url('sale/sale') }}" class="kan-subnav-link {{ request()->is('sale/sale') && !$isCustomer ? 'active' : '' }}">
                            <span class="kan-subnav-bullet"></span>
                            Sales Dashboard
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="{{ url('sale/sale') }}" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Sales Orders
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="{{ url('quotation/quotation') }}" class="kan-subnav-link {{ request()->is('quotation*') ? 'active' : '' }}">
                            <span class="kan-subnav-bullet"></span>
                            Quotations
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="{{ url('sale/sale') }}" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Invoices
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="{{ url('sale/sale-return-create') }}" class="kan-subnav-link">
                            <span class="kan-subnav-bullet"></span>
                            Credit Notes
                        </a>
                    </li>
                    <li class="kan-subnav-item">
                        <a href="{{ route('customer') }}" class="kan-subnav-link {{ $isCustomer ? 'active' : '' }}">
                            <span class="kan-subnav-bullet {{ $isCustomer ? 'active-dot' : '' }}"></span>
                            Customers
                        </a>
                    </li>
                </ul>
            </li>

            <!-- 4. Purchase -->
            <li class="kan-nav-item">
                <a href="javascript:void(0)" class="kan-nav-link" title="Purchase">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-bag-check"></i></span>
                    <span class="kan-nav-text">Purchase</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
            </li>

            <!-- 5. Inventory -->
            <li class="kan-nav-item">
                <a href="javascript:void(0)" class="kan-nav-link" title="Inventory">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-box-seam"></i></span>
                    <span class="kan-nav-text">Inventory</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
            </li>

            <!-- 6. Finance -->
            <li class="kan-nav-item">
                <a href="javascript:void(0)" class="kan-nav-link" title="Finance">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-cash-stack"></i></span>
                    <span class="kan-nav-text">Finance</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
            </li>

            <!-- 7. HR & Payroll -->
            <li class="kan-nav-item">
                <a href="javascript:void(0)" class="kan-nav-link" title="HR & Payroll">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-people-fill"></i></span>
                    <span class="kan-nav-text">HR &amp; Payroll</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
            </li>

            <!-- 8. Projects -->
            <li class="kan-nav-item">
                <a href="javascript:void(0)" class="kan-nav-link" title="Projects">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-briefcase-fill"></i></span>
                    <span class="kan-nav-text">Projects</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
            </li>

            <!-- 9. Reports -->
            <li class="kan-nav-item">
                <a href="javascript:void(0)" class="kan-nav-link" title="Reports">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-bar-chart-line-fill"></i></span>
                    <span class="kan-nav-text">Reports</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
            </li>

            <!-- 10. Settings -->
            <li class="kan-nav-item">
                <a href="javascript:void(0)" class="kan-nav-link" title="Settings">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-gear-fill"></i></span>
                    <span class="kan-nav-text">Settings</span>
                    <i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
            </li>
        </ul>
    </div>

    <!-- Sidebar Bottom: Upgrade Card (Matching Image 1) -->
    <div class="kan-sidebar-bottom">
        <div class="kan-upgrade-card">
            <div class="kan-upgrade-crown" style="font-size: 20px; color: #F59E0B; margin-bottom: 4px;">👑</div>
            <div class="kan-upgrade-title" style="font-size: 12px; font-weight: 700; color: #FFFFFF; line-height: 1.3;">Upgrade to<br>Premium Plan</div>
            <a href="javascript:void(0)" class="kan-upgrade-btn" style="display: inline-block; margin-top: 8px; background: #2563EB; color: #FFFFFF; font-size: 11px; font-weight: 600; padding: 6px 14px; border-radius: 6px; text-decoration: none; text-align: center;">Upgrade Now &rarr;</a>
        </div>
    </div>
</nav>

<script>
(function() {
    // Global Submenu click toggle
    window.toggleKanSubmenu = function(el, e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        var parent = el.closest('.kan-nav-item');
        if (parent) {
            parent.classList.toggle('open');
            var submenu = parent.querySelector('.kan-nav-submenu');
            var arrow = parent.querySelector('.kan-nav-arrow');
            if (submenu) {
                if (parent.classList.contains('open')) {
                    submenu.style.display = 'block';
                    if (arrow) arrow.className = 'bi bi-chevron-down kan-nav-arrow';
                } else {
                    submenu.style.display = 'none';
                    if (arrow) arrow.className = 'bi bi-chevron-right kan-nav-arrow';
                }
            }
        }
    };
})();
</script>
