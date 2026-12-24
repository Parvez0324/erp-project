@extends('backEnd.master')

@section('mainContent')
<style>
.kan-pay-index-page { padding: 14px 20px 20px 20px; }
.kan-pay-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; }
.kan-pay-badge.st-paid { background: #ECFDF5; color: #059669; }
.kan-pay-badge.st-pending { background: #FFF7ED; color: #EA580C; }
.kan-pay-badge.st-clearing { background: #EFF6FF; color: #2563EB; }
.kan-pay-badge.st-draft { background: #F1F5F9; color: #475569; }
.kan-pay-date-filter { position: relative; display: inline-flex; align-items: center; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 8px; height: 32px; gap: 4px; box-sizing: border-box; }
.kan-pay-date-filter input[type="date"] { border: none; outline: none; background: transparent; font-size: 11px; font-weight: 500; color: #334155; cursor: pointer; padding: 0; font-family: inherit; width: 112px; }
</style>

<div class="kan-pay-index-page">
    <!-- 1. HEADER -->
    <div class="kan-cust-header">
        <div class="kan-cust-header-left">
            <a href="{{ url('/home') }}" class="kan-cust-back-btn" title="Back to Dashboard">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-cust-title">Payments</h1>
                <p class="kan-cust-subtitle">Manage vendor payments, track status and reconcile transactions</p>
            </div>
        </div>
        <div class="kan-cust-header-actions">
            <a href="{{ route('purchase_payment.export') }}" class="kan-btn-outline-action" style="text-decoration: none;">
                <i class="bi bi-download"></i> Export
            </a>
            <a href="{{ route('purchase_payment.create') }}" class="kan-btn-primary-action" style="text-decoration: none;">
                <i class="bi bi-plus-lg"></i> Make Payment
            </a>
        </div>
    </div>

    <!-- 2. 4 TOP METRIC SUMMARY CARDS -->
    <div class="kan-cust-metrics-grid">
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-blue">
                    <i class="bi bi-wallet2" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Payments</span>
                    <span class="kan-cust-metric-value">{{ $kpis['total_payments'] ?? '₹ 0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="payBlueSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#payBlueSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-green">
                    <span style="font-size: 20px; font-weight: 700; color: #FFFFFF; line-height: 1;">₹</span>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Paid Amount</span>
                    <span class="kan-cust-metric-value">{{ $kpis['paid_amount'] ?? '₹ 0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="payGreenSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#payGreenSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-purple">
                    <i class="bi bi-clock-history" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Pending Payments</span>
                    <span class="kan-cust-metric-value">{{ $kpis['pending_amount'] ?? '₹ 0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="payPurpleSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#payPurpleSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-orange">
                    <i class="bi bi-pencil-square" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Draft Payments</span>
                    <span class="kan-cust-metric-value">{{ $kpis['draft_count'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend" style="color: #F97316; font-size: 11px; font-weight: 600;"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="payOrangeSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#F97316" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#F97316" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#payOrangeSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <!-- 3. FILTER & SEARCH BAR -->
    <div class="kan-cust-filter-bar">
        <div class="kan-cust-filter-left">
            <div class="kan-cust-search-box" style="position: relative;">
                <i class="bi bi-search kan-cust-search-icon"></i>
                <input type="text" id="paySearchInput" class="kan-cust-search-input" placeholder="Search by payment no., bill no., vendor, or UTR..." autocomplete="off" oninput="applyPayFilters(true)">
            </div>

            <!-- Vendor Filter Dropdown with Tick -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapPayVendor">
                <input type="hidden" id="filterPayVendor" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="togglePayFilterDropdown('ddWrapPayVendor', event)">
                    <span id="ddLabelPayVendor">All Vendors</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectPayFilterOption('Vendor', '', 'All Vendors', this)">
                        <span>All Vendors</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @foreach($suppliers as $sup)
                        <div class="kan-filter-dropdown-item" onclick="selectPayFilterOption('Vendor', '{{ addslashes($sup->name) }}', '{{ addslashes($sup->name) }}', this)">
                            <span>{{ $sup->name }}</span>
                            <i class="bi bi-check2 kan-check-tick"></i>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Method Filter Dropdown with Tick -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapPayMethod">
                <input type="hidden" id="filterPayMethod" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="togglePayFilterDropdown('ddWrapPayMethod', event)">
                    <span id="ddLabelPayMethod">All Methods</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectPayFilterOption('Method', '', 'All Methods', this)">
                        <span>All Methods</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @foreach(['Bank Transfer', 'NEFT', 'RTGS', 'UPI', 'Cheque', 'Cash'] as $m)
                        <div class="kan-filter-dropdown-item" onclick="selectPayFilterOption('Method', '{{ $m }}', '{{ $m }}', this)">
                            <span>{{ $m }}</span>
                            <i class="bi bi-check2 kan-check-tick"></i>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Status Filter Dropdown with Tick -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapPayStatus">
                <input type="hidden" id="filterPayStatus" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="togglePayFilterDropdown('ddWrapPayStatus', event)">
                    <span id="ddLabelPayStatus">All Status</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectPayFilterOption('Status', '', 'All Status', this)">
                        <span>All Status</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @foreach(['Paid', 'Pending', 'Clearing', 'Draft'] as $st)
                        <div class="kan-filter-dropdown-item" onclick="selectPayFilterOption('Status', '{{ $st }}', '{{ $st }}', this)">
                            <span>{{ $st }}</span>
                            <i class="bi bi-check2 kan-check-tick"></i>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Dynamic Date Picker Field (Single Calendar Icon) -->
            <div class="kan-pay-date-filter">
                <input type="date" id="filterPayDateInput" onchange="applyPayFilters(true)" title="Filter by payment date">
                <button type="button" id="clearPayDateBtn" onclick="clearPayDateInput()" style="display: none; border: none; background: transparent; color: #94A3B8; cursor: pointer; padding: 0 0 0 2px; font-size: 13px; line-height: 1;" title="Clear date">&times;</button>
            </div>
        </div>

        <div class="kan-cust-filter-right">
            <button type="button" class="kan-cust-clear-btn" onclick="clearPayFilters()">
                <i class="bi bi-arrow-counterclockwise"></i> Clear Filters
            </button>
        </div>
    </div>

    <!-- 4. PAYMENTS TABLE -->
    <div class="kan-cust-table-card">
        <div class="kan-cust-table-wrap">
            <table class="kan-cust-table" id="paymentsTable">
                <thead>
                    <tr>
                        <th style="width: 36px; min-width: 36px; max-width: 36px; text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox" id="selectAllPayCheckbox">
                        </th>
                        <th>Payment No.</th>
                        <th>Payment Date</th>
                        <th>Bill / PO No.</th>
                        <th>Vendor</th>
                        <th>Payment Method</th>
                        <th>UTR / Ref. No.</th>
                        <th style="text-align: right;">Amount (₹)</th>
                        <th>Status</th>
                        <th class="col-actions" style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="payTableBody">
                    @foreach($payments as $pay)
                    <tr class="pay-data-row"
                        data-id="{{ $pay->id }}"
                        data-search="{{ strtolower(($pay->invoice_no ?? '') . ' ' . ($pay->ref_no ?? '') . ' ' . $pay->display_vendor . ' ' . ($pay->utr_no ?? '')) }}"
                        data-vendor="{{ $pay->display_vendor }}"
                        data-method="{{ $pay->display_method }}"
                        data-status="{{ $pay->status_label }}"
                        data-date="{{ $pay->date }}">
                        <td style="text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox pay-row-checkbox" value="{{ $pay->id }}">
                        </td>
                        <td>
                            <a href="{{ route('purchase_payment.edit', $pay->id) }}" style="font-weight: 600; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="bi bi-wallet2" style="font-size: 13px;"></i>
                                {{ $pay->invoice_no }}
                            </a>
                        </td>
                        <td style="color: #475569;">{{ \Carbon\Carbon::parse($pay->date)->format('M d, Y') }}</td>
                        <td style="color: #475569;">{{ $pay->ref_no ?: '—' }}</td>
                        <td style="font-weight: 500; color: #0F172A;">{{ $pay->display_vendor }}</td>
                        <td style="color: #334155;">{{ $pay->display_method }}</td>
                        <td style="color: #475569; font-family: monospace;">{{ $pay->utr_no ?: '—' }}</td>
                        <td style="text-align: right; font-weight: 600; color: #0F172A;">₹ {{ number_format((float) $pay->payable_amount, 2) }}</td>
                        <td>
                            <span class="kan-pay-badge st-{{ $pay->status_class }}">{{ $pay->status_label }}</span>
                        </td>
                        <td class="col-actions" style="text-align: center;">
                            <div class="kan-dropdown-wrap">
                                <button type="button" class="kan-action-btn" onclick="togglePayActionMenu(this, event)" title="Actions">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <div class="kan-dropdown-menu">
                                    <a href="{{ route('purchase_payment.edit', $pay->id) }}" class="kan-dropdown-item">
                                        <i class="bi bi-eye"></i> View / Edit Payment
                                    </a>
                                    <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                                    <a href="javascript:void(0)" class="kan-dropdown-item danger" data-id="{{ $pay->id }}" data-pay-no="{{ $pay->invoice_no }}" onclick="deletePurchasePayment(this)">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination Footer -->
        <div class="kan-cust-table-footer">
            <div id="payPaginationInfo">
                Showing {{ count($payments) > 0 ? '1 to ' . min(10, count($payments)) : '0' }} of <strong>{{ count($payments) }} payments</strong>
            </div>
            <div class="kan-pagination" id="payPaginationControls">
                <button type="button" class="kan-page-btn" id="payPrevBtn" onclick="changePayPage(-1)"><i class="bi bi-chevron-left"></i></button>
                @php $totalPayPages = max(1, (int) ceil(count($payments) / 10)); @endphp
                @for($p = 1; $p <= $totalPayPages; $p++)
                    <button type="button" class="kan-page-btn pay-pg-num {{ $p === 1 ? 'active' : '' }}" data-page="{{ $p }}" onclick="goToPayPage({{ $p }})">{{ $p }}</button>
                @endfor
                <button type="button" class="kan-page-btn" id="payNextBtn" onclick="changePayPage(1)"><i class="bi bi-chevron-right"></i></button>
                <select class="kan-custom-select-source kan-pagination-select-source" id="payPageSizeSelect" onchange="applyPayFilters(true)">
                    <option value="10" selected>10 / page</option>
                    <option value="25">25 / page</option>
                    <option value="50">50 / page</option>
                </select>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var currentPayPage = 1;
    var activePayMenu = null;

    window.togglePayFilterDropdown = function(wrapId, e) {
        if (e) e.stopPropagation();
        var target = document.getElementById(wrapId);
        var wasOpen = target && target.classList.contains('open');
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) { w.classList.remove('open'); });
        if (target && !wasOpen) target.classList.add('open');
    };

    window.selectPayFilterOption = function(kind, val, label, itemEl) {
        var wrap = itemEl.closest('.kan-filter-dropdown-wrap');
        var input = document.getElementById('filterPay' + kind);
        var labelEl = document.getElementById('ddLabelPay' + kind);
        if (input) input.value = val;
        if (labelEl) labelEl.textContent = label;
        if (wrap) {
            wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(function(it) { it.classList.remove('selected'); });
            itemEl.classList.add('selected');
            wrap.classList.remove('open');
        }
        applyPayFilters(true);
    };

    window.clearPayDateInput = function() {
        var el = document.getElementById('filterPayDateInput');
        if (el) el.value = '';
        var btn = document.getElementById('clearPayDateBtn');
        if (btn) btn.style.display = 'none';
        applyPayFilters(true);
    };

    window.clearPayFilters = function() {
        var s = document.getElementById('paySearchInput');
        if (s) s.value = '';
        var labels = { Vendor: 'All Vendors', Method: 'All Methods', Status: 'All Status' };
        ['Vendor', 'Method', 'Status'].forEach(function(kind) {
            var inp = document.getElementById('filterPay' + kind);
            var lbl = document.getElementById('ddLabelPay' + kind);
            var wrap = document.getElementById('ddWrapPay' + kind);
            if (inp) inp.value = '';
            if (lbl) lbl.textContent = labels[kind];
            if (wrap) {
                wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(function(it, idx) {
                    it.classList.toggle('selected', idx === 0);
                });
            }
        });
        var dt = document.getElementById('filterPayDateInput');
        if (dt) dt.value = '';
        var cBtn = document.getElementById('clearPayDateBtn');
        if (cBtn) cBtn.style.display = 'none';
        applyPayFilters(true);
    };

    window.applyPayFilters = function(resetPage) {
        if (resetPage) currentPayPage = 1;
        var q = (document.getElementById('paySearchInput')?.value || '').toLowerCase().trim();
        var vendor = document.getElementById('filterPayVendor')?.value || '';
        var method = document.getElementById('filterPayMethod')?.value || '';
        var status = document.getElementById('filterPayStatus')?.value || '';
        var dateVal = document.getElementById('filterPayDateInput')?.value || '';
        var cBtn = document.getElementById('clearPayDateBtn');
        if (cBtn) cBtn.style.display = dateVal ? 'inline-block' : 'none';

        var pageSize = parseInt(document.getElementById('payPageSizeSelect')?.value || '10', 10);
        var rows = Array.from(document.querySelectorAll('#payTableBody .pay-data-row'));
        var matched = [];

        rows.forEach(function(r) {
            var ok = true;
            if (q && (r.dataset.search || '').indexOf(q) === -1) ok = false;
            if (vendor && r.dataset.vendor !== vendor) ok = false;
            if (method && r.dataset.method !== method) ok = false;
            if (status && r.dataset.status !== status) ok = false;
            if (dateVal && r.dataset.date !== dateVal) ok = false;
            if (ok) matched.push(r);
            else r.style.display = 'none';
        });

        var totalPages = Math.max(1, Math.ceil(matched.length / pageSize));
        if (currentPayPage > totalPages) currentPayPage = totalPages;
        var start = (currentPayPage - 1) * pageSize;
        var end = start + pageSize;

        matched.forEach(function(r, idx) {
            r.style.display = (idx >= start && idx < end) ? '' : 'none';
        });

        var info = document.getElementById('payPaginationInfo');
        if (info) {
            info.innerHTML = matched.length === 0
                ? 'Showing 0 of <strong>0 payments</strong>'
                : ('Showing ' + (start + 1) + ' to ' + Math.min(end, matched.length) + ' of <strong>' + matched.length + ' payments</strong>');
        }

        document.querySelectorAll('.pay-pg-num').forEach(function(btn) {
            var p = parseInt(btn.dataset.page, 10);
            btn.style.display = p <= totalPages ? '' : 'none';
            btn.classList.toggle('active', p === currentPayPage);
        });

        if (typeof window.kanToggleEmptyTableRow === 'function') {
            window.kanToggleEmptyTableRow('payTableBody', matched.length, 'No payments match your current search or filters.', 'clearPayFilters');
        }
    };

    window.goToPayPage = function(p) { currentPayPage = p; applyPayFilters(false); };
    window.changePayPage = function(delta) {
        var pageSize = parseInt(document.getElementById('payPageSizeSelect')?.value || '10', 10);
        var visibleTotal = document.querySelectorAll('#payTableBody .pay-data-row').length;
        var maxP = Math.max(1, Math.ceil(visibleTotal / pageSize));
        currentPayPage = Math.max(1, Math.min(maxP, currentPayPage + delta));
        applyPayFilters(false);
    };

    window.closeAllPayActionMenus = function() {
        if (activePayMenu) {
            activePayMenu.classList.remove('open');
            activePayMenu.style.removeProperty('display');
            if (activePayMenu._origParent && activePayMenu.parentNode === document.body) {
                activePayMenu._origParent.appendChild(activePayMenu);
            }
            activePayMenu = null;
        }
        document.querySelectorAll('#paymentsTable .kan-dropdown-menu.open, body > .kan-dropdown-menu.open').forEach(function(m) {
            m.classList.remove('open');
            m.style.removeProperty('display');
            if (m._origParent && m.parentNode === document.body) m._origParent.appendChild(m);
        });
    };

    window.togglePayActionMenu = function(btn, e) {
        if (e) e.stopPropagation();
        var wrap = btn.closest('.kan-dropdown-wrap');
        var menu = btn._portalMenu || btn.nextElementSibling;
        if (menu) btn._portalMenu = menu;
        var wasOpen = menu && menu.classList.contains('open');
        closeAllPayActionMenus();
        if (menu && !wasOpen) {
            if (!menu._origParent) menu._origParent = wrap || menu.parentNode;
            document.body.appendChild(menu);
            menu.classList.add('open');
            menu.style.setProperty('display', 'flex', 'important');
            menu.style.setProperty('flex-direction', 'column', 'important');
            menu.style.setProperty('position', 'fixed', 'important');
            menu.style.setProperty('z-index', '9999999', 'important');
            var rect = btn.getBoundingClientRect();
            var mh = menu.offsetHeight || 110;
            if ((window.innerHeight - rect.bottom) < (mh + 12) && rect.top > mh) {
                menu.style.setProperty('bottom', (window.innerHeight - rect.top + 6) + 'px', 'important');
                menu.style.setProperty('top', 'auto', 'important');
            } else {
                menu.style.setProperty('top', (rect.bottom + 6) + 'px', 'important');
                menu.style.setProperty('bottom', 'auto', 'important');
            }
            menu.style.setProperty('right', Math.max(10, window.innerWidth - rect.right) + 'px', 'important');
            menu.style.setProperty('left', 'auto', 'important');
            activePayMenu = menu;
        }
    };

    window.deletePurchasePayment = function(el) {
        closeAllPayActionMenus();
        var id = el.dataset.id;
        var payNo = el.dataset.payNo || '';
        if (!id) return;
        fetch('{{ url("purchase/payments") }}/' + id, {
            method: 'DELETE',
            credentials: 'same-origin',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        }).then(function(r) { return r.json(); })
        .then(function(data) {
            if (data && data.success) {
                var row = document.querySelector('#payTableBody tr[data-id="' + id + '"]');
                if (row) row.remove();
                applyPayFilters(false);
                if (typeof toastr !== 'undefined') toastr.success(data.message || ('Deleted ' + payNo));
            }
        });
    };

    document.addEventListener('click', function() {
        closeAllPayActionMenus();
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) { w.classList.remove('open'); });
    });
    window.addEventListener('scroll', closeAllPayActionMenus, true);

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() { applyPayFilters(true); });
    } else {
        applyPayFilters(true);
        setTimeout(function() { applyPayFilters(false); }, 0);
    }
})();
</script>
@endsection
