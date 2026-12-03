<!-- ============================================================
     KAN ERP — HEADER (Exact Reference Alignment & Top-Notch UX)
     Left: Breadcrumb (Home > Workspace > Dashboard)
     Center: Company Dropdown, Location Dropdown, Search Bar
     Right: Notification Center (Bell with Badge 3), Help, Profile Avatar
     Zero Overflow in both Full & Collapsed Sidebar views
     ============================================================ -->
@php
    $isDashboard = request()->routeIs('home') || request()->is('home') || request()->is('/');
@endphp
<header class="kan-header {{ $isDashboard ? '' : 'kan-header--inner' }}">
    @if($isDashboard)
    <!-- LEFT: Breadcrumb (Dashboard Only) -->
    <div class="kan-header-left">
        <a href="{{ route('home') }}" class="kan-breadcrumb-home" title="Home">
            <i class="bi bi-house-door"></i>
        </a>
        <i class="bi bi-chevron-right kan-breadcrumb-sep"></i>
        <span class="kan-breadcrumb-item">Workspace</span>
        <i class="bi bi-chevron-right kan-breadcrumb-sep"></i>
        <span class="kan-breadcrumb-item active">Dashboard</span>
    </div>
    @endif

    <!-- CENTER: Company, Location & Search (Matching Reference Image) -->
    <div class="kan-header-center">
        <!-- Company Selector Dropdown -->
        <div class="kan-dropdown-wrap" id="kanCompanyWrap">
            <button type="button" class="kan-pill-dropdown kan-company-pill" id="companyDropdownBtn" title="Select Organization">
                <i class="bi bi-building kan-pill-icon"></i>
                <span class="kan-pill-text">KAN Industries Pvt. Ltd.</span>
                <i class="bi bi-chevron-down kan-pill-arrow"></i>
            </button>
            <div class="kan-popover-menu kan-org-menu" id="companyDropdownMenu">
                <div class="kan-popover-header">
                    <span class="kan-popover-title">Select Organization</span>
                    <span class="kan-popover-sub">3 entities available</span>
                </div>
                <div class="kan-popover-divider"></div>
                <div class="kan-org-item active">
                    <div class="kan-org-avatar">KI</div>
                    <div class="kan-org-details">
                        <span class="kan-org-name">KAN Industries Pvt. Ltd.</span>
                        <span class="kan-org-role">Manufacturing &bull; Mumbai</span>
                    </div>
                    <i class="bi bi-check2 kan-org-check"></i>
                </div>
                <div class="kan-org-item">
                    <div class="kan-org-avatar bg-indigo">KL</div>
                    <div class="kan-org-details">
                        <span class="kan-org-name">KAN Logistics Pvt. Ltd.</span>
                        <span class="kan-org-role">Supply Chain &bull; Delhi</span>
                    </div>
                </div>
                <div class="kan-org-item">
                    <div class="kan-org-avatar bg-teal">KT</div>
                    <div class="kan-org-details">
                        <span class="kan-org-name">KAN Tech Solutions</span>
                        <span class="kan-org-role">Services &bull; Bengaluru</span>
                    </div>
                </div>
                <div class="kan-popover-divider"></div>
                <a href="javascript:void(0)" class="kan-popover-footer-link">
                    <i class="bi bi-gear-wide"></i> Manage Organizations &rarr;
                </a>
            </div>
        </div>

        <!-- Location Selector Dropdown -->
        <div class="kan-dropdown-wrap" id="kanLocationWrap">
            <button type="button" class="kan-pill-dropdown kan-location-pill" id="locationDropdownBtn" title="Select Location">
                <i class="bi bi-geo-alt kan-pill-icon"></i>
                <span class="kan-pill-text">Mumbai</span>
                <i class="bi bi-chevron-down kan-pill-arrow"></i>
            </button>
            <div class="kan-popover-menu kan-loc-menu" id="locationDropdownMenu">
                <div class="kan-popover-header">
                    <span class="kan-popover-title">Operating Location</span>
                </div>
                <div class="kan-popover-divider"></div>
                <div class="kan-loc-item active">
                    <i class="bi bi-geo-alt-fill text-blue"></i>
                    <span>Mumbai (Headquarters)</span>
                    <i class="bi bi-check2 kan-org-check"></i>
                </div>
                <div class="kan-loc-item">
                    <i class="bi bi-geo-alt"></i>
                    <span>Delhi Central Hub</span>
                </div>
                <div class="kan-loc-item">
                    <i class="bi bi-geo-alt"></i>
                    <span>Bengaluru Branch</span>
                </div>
                <div class="kan-loc-item">
                    <i class="bi bi-geo-alt"></i>
                    <span>Dubai Global Depot</span>
                </div>
            </div>
        </div>

        <!-- Search Bar with Live Clear Cross Button -->
        <div class="kan-header-search" id="serching">
            <i class="bi bi-search kan-search-icon"></i>
            <input type="text" 
                   class="kan-search-input search_menu" 
                   id="kanSearchInput" 
                   placeholder="Search anything..." 
                   autocomplete="off">
            <button type="button" id="kanHeaderSearchClearBtn" class="kan-header-search-clear-btn" onclick="clearHeaderSearchInput()" title="Clear search" style="display: none;">
                <i class="bi bi-x-circle-fill"></i>
            </button>
            <div id="livesearch" class="kan-livesearch-box"></div>
        </div>
    </div>

    <!-- RIGHT: Notification, Help & User Avatar (Matching Reference Image) -->
    <div class="kan-header-right">
        <!-- Notification Bell with Red Badge 3 & Interactive Popover -->
        <div class="kan-dropdown-wrap" id="kanNotifWrap">
            <button type="button" class="kan-icon-btn kan-notif-btn" id="notifBellBtn" title="Notifications">
                <i class="bi bi-bell"></i>
                <span class="kan-notif-badge">
                    <span class="kan-notif-ping"></span>
                    3
                </span>
            </button>
            <div class="kan-popover-menu kan-notif-menu" id="notifMenu">
                <div class="kan-notif-header">
                    <div>
                        <span class="kan-notif-title">Notifications</span>
                        <span class="kan-notif-count-badge">3 unread</span>
                    </div>
                    <a href="javascript:void(0)" class="kan-notif-mark-read">Mark all read</a>
                </div>
                <div class="kan-popover-divider"></div>
                <div class="kan-notif-list">
                    <div class="kan-notif-item unread">
                        <div class="kan-notif-icon-box bg-red"><i class="bi bi-exclamation-octagon-fill"></i></div>
                        <div class="kan-notif-content">
                            <p class="kan-notif-msg"><strong>12 Invoices Overdue</strong> totalling ₹2.1L require follow-up.</p>
                            <span class="kan-notif-time"><i class="bi bi-clock"></i> 12m ago</span>
                        </div>
                    </div>
                    <div class="kan-notif-item unread">
                        <div class="kan-notif-icon-box bg-blue"><i class="bi bi-cart-check-fill"></i></div>
                        <div class="kan-notif-content">
                            <p class="kan-notif-msg"><strong>8 Purchase Orders</strong> are awaiting approval.</p>
                            <span class="kan-notif-time"><i class="bi bi-clock"></i> 45m ago</span>
                        </div>
                    </div>
                    <div class="kan-notif-item unread">
                        <div class="kan-notif-icon-box bg-amber"><i class="bi bi-box-seam-fill"></i></div>
                        <div class="kan-notif-content">
                            <p class="kan-notif-msg"><strong>24 SKUs</strong> have fallen below safety level.</p>
                            <span class="kan-notif-time"><i class="bi bi-clock"></i> 2h ago</span>
                        </div>
                    </div>
                </div>
                <div class="kan-popover-divider"></div>
                <a href="javascript:void(0)" class="kan-notif-footer-link">View all alerts in Action Center &rarr;</a>
            </div>
        </div>

        <!-- Help Icon Button -->
        <button type="button" class="kan-icon-btn" id="kanHelpBtn" title="Help &amp; Support">
            <i class="bi bi-question-circle"></i>
        </button>

        <!-- User Profile Avatar with Top-Notch Dropdown Menu -->
        <div class="kan-dropdown-wrap" id="kanUserWrap">
            @php
                $rawAvatar = Auth::user()->avatar ?? Auth::user()->photo ?? '';
                $avatarUrl = '';
                if (!empty($rawAvatar)) {
                    $cleanRel = ltrim(preg_replace('#^public/#', '', $rawAvatar), '/');
                    if (file_exists(base_path($rawAvatar)) || file_exists(public_path($cleanRel)) || file_exists(public_path($rawAvatar))) {
                        $avatarUrl = asset($rawAvatar);
                    }
                }
                if (empty($avatarUrl)) {
                    $avatarUrl = file_exists(public_path('images/default-avatar.jpg'))
                        ? asset('public/images/default-avatar.jpg')
                        : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name ?? 'User') . '&background=2563EB&color=fff&bold=true&size=128';
                }
            @endphp
            <div class="kan-user-trigger {{ $isDashboard ? '' : 'kan-user-trigger--with-meta' }}" id="profileDropdownBtn" title="Account Menu">
                <div class="kan-user-avatar-wrap">
                    <img src="{{ $avatarUrl }}" 
                         alt="{{ Auth::user()->name ?? 'User Avatar' }}" 
                         class="kan-user-avatar" 
                         width="32" height="32" loading="lazy"
                         onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=2563EB&color=fff&size=64';">
                    <span class="kan-user-online-dot"></span>
                </div>
                @if(!$isDashboard)
                <div class="kan-user-trigger-meta">
                    <span class="kan-user-trigger-name">{{ Auth::user()->name ?? 'User' }} <i class="bi bi-chevron-down"></i></span>
                    <span class="kan-user-trigger-role">{{ optional(Auth::user()->role)->name ?? 'User' }} <i class="bi bi-chevron-down"></i></span>
                </div>
                @endif
            </div>

            <!-- User Account Popover Card -->
            <div class="kan-popover-menu kan-user-menu" id="profileMenu">
                <div class="kan-user-banner">
                    <span class="kan-user-session-pill">
                        <span class="kan-session-dot"></span> Active Session
                    </span>
                </div>

                <div class="kan-user-card-header">
                    <div class="kan-user-menu-avatar-wrap">
                        <img src="{{ $avatarUrl }}" 
                             alt="{{ Auth::user()->name ?? 'User Profile' }}" 
                             class="kan-user-menu-avatar" 
                             width="48" height="48" loading="lazy"
                             onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=2563EB&color=fff&size=96';">
                        <span class="kan-user-menu-online"></span>
                    </div>
                    <div class="kan-user-card-details">
                        <span class="kan-user-card-name">{{ Auth::user()->name ?? 'User' }}</span>
                        <span class="kan-user-card-email">{{ Auth::user()->email ?? '' }}</span>
                        <span class="kan-user-card-badge">
                            <i class="bi bi-shield-check"></i> {{ optional(Auth::user()->role)->name ?? 'User' }}
                        </span>
                    </div>
                </div>

                <div class="kan-user-meta-strip">
                    <div class="kan-user-meta-cell">
                        <span class="kan-meta-lbl">Workspace</span>
                        <span class="kan-meta-val">KAN Industries</span>
                    </div>
                    <div class="kan-user-meta-divider"></div>
                    <div class="kan-user-meta-cell">
                        <span class="kan-meta-lbl">Department</span>
                        <span class="kan-meta-val">{{ !empty(Auth::user()->department) ? Auth::user()->department : 'Management' }}</span>
                    </div>
                </div>

                <div class="kan-menu-list">
                    <a href="{{ route('admin.branding.index') }}" class="kan-menu-link" onclick="document.getElementById('profileMenu')?.classList.remove('show')">
                        <span class="kan-menu-icon-tile tile-blue"><i class="bi bi-building"></i></span>
                        <span class="kan-menu-text-wrap">
                            <span class="kan-menu-title">Company Settings</span>
                            <span class="kan-menu-sub">Logos, GSTIN &amp; signatures</span>
                        </span>
                        <i class="bi bi-chevron-right kan-menu-chevron"></i>
                    </a>

                    <a href="{{ route('admin.users.index', ['edit_user' => Auth::id()]) }}" class="kan-menu-link" onclick="document.getElementById('profileMenu')?.classList.remove('show')">
                        <span class="kan-menu-icon-tile tile-indigo"><i class="bi bi-person-circle"></i></span>
                        <span class="kan-menu-text-wrap">
                            <span class="kan-menu-title">My Profile</span>
                            <span class="kan-menu-sub">Avatar, contact &amp; details</span>
                        </span>
                        <i class="bi bi-chevron-right kan-menu-chevron"></i>
                    </a>

                    <a href="{{ route('admin.users.index', ['reset_password' => Auth::id()]) }}" class="kan-menu-link" onclick="document.getElementById('profileMenu')?.classList.remove('show')">
                        <span class="kan-menu-icon-tile tile-amber"><i class="bi bi-shield-lock"></i></span>
                        <span class="kan-menu-text-wrap">
                            <span class="kan-menu-title">Security &amp; Password</span>
                            <span class="kan-menu-sub">Update login credentials</span>
                        </span>
                        <i class="bi bi-chevron-right kan-menu-chevron"></i>
                    </a>

                    <a href="{{ route('admin.roles.index') }}" class="kan-menu-link" onclick="document.getElementById('profileMenu')?.classList.remove('show')">
                        <span class="kan-menu-icon-tile tile-emerald"><i class="bi bi-diagram-3"></i></span>
                        <span class="kan-menu-text-wrap">
                            <span class="kan-menu-title">Roles &amp; Permissions</span>
                            <span class="kan-menu-sub">Access matrix &amp; policies</span>
                        </span>
                        <i class="bi bi-chevron-right kan-menu-chevron"></i>
                    </a>
                </div>

                <div class="kan-user-footer">
                    <a href="{{ route('logout') }}" 
                       class="kan-menu-link kan-logout-link"
                       onclick="kanInstantLogout(event, this);">
                        <span class="kan-menu-icon-tile tile-red"><i class="bi bi-box-arrow-right"></i></span>
                        <span class="kan-menu-text-wrap">
                            <span class="kan-menu-title">Log Out</span>
                            <span class="kan-menu-sub">End current ERP session</span>
                        </span>
                    </a>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
                <script>
                function kanInstantLogout(e, btn) {
                    if (e) e.preventDefault();
                    if (btn) {
                        var titleEl = btn.querySelector('.kan-menu-title');
                        if (titleEl) titleEl.innerText = 'Signing out...';
                        var subEl = btn.querySelector('.kan-menu-sub');
                        if (subEl) subEl.innerText = 'Redirecting to login...';
                        btn.style.opacity = '0.7';
                        btn.style.pointerEvents = 'none';
                    }
                    document.getElementById('profileMenu')?.classList.remove('show');
                    if (typeof window.showModernToast === 'function') {
                        window.showModernToast('Signing Out', 'Logging out of enterprise session...', 'info');
                    }
                    fetch("{{ route('logout') }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    }).then(function(r) {
                        return r.json().catch(function(){ return {}; });
                    }).then(function(data) {
                        var target = (data && data.redirect) ? data.redirect : "{{ route('login') }}";
                        window.location.replace(target);
                    }).catch(function() {
                        window.location.replace("{{ route('login') }}");
                    });
                }
                </script>
            </div>
        </div>
    </div>
</header>

<!-- INTERACTIVE HEADER CONTROLLER -->
<script>
(function() {
    // 1. Spotlight Search Shortcut (Ctrl+K or Cmd+K)
    window.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && (e.key === 'k' || e.key === 'K')) {
            e.preventDefault();
            var searchInput = document.getElementById('kanSearchInput');
            if (searchInput) {
                searchInput.focus();
                searchInput.select();
            }
        }
        if (e.key === 'Escape') {
            closeAllHeaderPopovers();
            var searchInput = document.getElementById('kanSearchInput');
            if (searchInput) searchInput.blur();
        }
    });

    // 2. Popover Click Handlers
    function setupPopover(btnId, menuId) {
        var btn = document.getElementById(btnId);
        var menu = document.getElementById(menuId);
        if (!btn || !menu) return;

        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            var isOpen = menu.classList.contains('show');
            closeAllHeaderPopovers();
            if (!isOpen) {
                menu.classList.add('show');
            }
        });
    }

    setupPopover('companyDropdownBtn', 'companyDropdownMenu');
    setupPopover('locationDropdownBtn', 'locationDropdownMenu');
    setupPopover('notifBellBtn', 'notifMenu');
    setupPopover('profileDropdownBtn', 'profileMenu');

    function closeAllHeaderPopovers() {
        document.querySelectorAll('.kan-popover-menu.show').forEach(function(el) {
            el.classList.remove('show');
        });
    }

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.kan-popover-menu') && !e.target.closest('.kan-dropdown-wrap')) {
            closeAllHeaderPopovers();
        }
    });

    // 3. Organization Switcher
    document.querySelectorAll('.kan-org-item').forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.stopPropagation();
            document.querySelectorAll('.kan-org-item').forEach(function(i) { i.classList.remove('active'); });
            item.classList.add('active');
            var name = item.querySelector('.kan-org-name').textContent;
            var textElem = document.querySelector('#companyDropdownBtn .kan-pill-text');
            if (textElem) textElem.textContent = name;
            closeAllHeaderPopovers();
        });
    });

    // 4. Location Switcher
    document.querySelectorAll('.kan-loc-item').forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.stopPropagation();
            document.querySelectorAll('.kan-loc-item').forEach(function(i) { i.classList.remove('active'); });
            item.classList.add('active');
            var name = item.querySelector('span').textContent.replace(' (Headquarters)', '');
            var textElem = document.querySelector('#locationDropdownBtn .kan-pill-text');
            if (textElem) textElem.textContent = name;
            closeAllHeaderPopovers();
        });
    });

    // 5. Header Search Clear Button Handler
    var headerSearchInput = document.getElementById('kanSearchInput');
    var headerClearBtn = document.getElementById('kanHeaderSearchClearBtn');
    if (headerSearchInput && headerClearBtn) {
        headerSearchInput.addEventListener('input', function() {
            headerClearBtn.style.display = this.value.trim().length > 0 ? 'inline-flex' : 'none';
        });
    }

    window.clearHeaderSearchInput = function() {
        if (headerSearchInput) {
            headerSearchInput.value = '';
            headerSearchInput.focus();
        }
        if (headerClearBtn) headerClearBtn.style.display = 'none';
        var ls = document.getElementById('livesearch');
        if (ls) { ls.innerHTML = ''; ls.style.display = 'none'; }
    };
})();
</script>
