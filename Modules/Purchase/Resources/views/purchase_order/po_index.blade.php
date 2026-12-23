@extends('backEnd.master')

@section('mainContent')
<style>
.kan-po-index-page { padding: 14px 20px 20px 20px; }
.kan-po-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; }
.kan-po-badge.st-approved { background: #ECFDF5; color: #059669; }
.kan-po-badge.st-sent { background: #EFF6FF; color: #2563EB; }
.kan-po-badge.st-received { background: #F5F3FF; color: #7C3AED; }
.kan-po-badge.st-draft { background: #FFF7ED; color: #EA580C; }
.kan-po-date-filter { position: relative; display: inline-flex; align-items: center; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 9px; height: 32px; gap: 6px; box-sizing: border-box; cursor: pointer; min-width: 118px; }
.kan-po-date-filter input[type="date"] { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; z-index: 2; border: none; background: transparent; padding: 0; }
.kan-po-date-filter input[type="date"]::-webkit-calendar-picker-indicator { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
</style>

<div class="kan-po-index-page">
    <!-- 1. HEADER -->
    <div class="kan-cust-header">
        <div class="kan-cust-header-left">
            <a href="{{ url('/home') }}" class="kan-cust-back-btn" title="Back to Dashboard">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-cust-title">Purchase Orders</h1>
                <p class="kan-cust-subtitle">Manage and track vendor purchase orders</p>
            </div>
        </div>
        <div class="kan-cust-header-actions">
            <a href="{{ route('purchase_order.export') }}" class="kan-btn-outline-action" style="text-decoration: none;">
                <i class="bi bi-download"></i> Export
            </a>
            <a href="{{ route('purchase_order.create') }}" class="kan-btn-primary-action" style="text-decoration: none;">
                <i class="bi bi-plus-lg"></i> Create Purchase Order
            </a>
        </div>
    </div>

    <!-- 2. 4 TOP METRIC SUMMARY CARDS -->
    <div class="kan-cust-metrics-grid">
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-blue">
                    <i class="bi bi-clipboard-check" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Purchase Orders</span>
                    <span class="kan-cust-metric-value">{{ $kpis['total_orders'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="poBlueSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#poBlueSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-green">
                    <span style="font-size: 20px; font-weight: 700; color: #FFFFFF; line-height: 1;">₹</span>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total PO Value</span>
                    <span class="kan-cust-metric-value">{{ $kpis['total_value'] ?? '₹ 0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="poGreenSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#poGreenSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-purple">
                    <i class="bi bi-check2-circle" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Approved / Sent POs</span>
                    <span class="kan-cust-metric-value">{{ $kpis['approved_orders'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="poPurpleSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#poPurpleSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-orange">
                    <i class="bi bi-pencil-square" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Draft POs</span>
                    <span class="kan-cust-metric-value">{{ $kpis['pending_orders'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend" style="color: #F97316; font-size: 11px; font-weight: 600;"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="poOrangeSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#F97316" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#F97316" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#poOrangeSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <!-- 3. FILTER & SEARCH BAR -->
    <div class="kan-cust-filter-bar">
        <div class="kan-cust-filter-left">
            <div class="kan-cust-search-box" style="position: relative;">
                <i class="bi bi-search kan-cust-search-icon"></i>
                <input type="text" id="poSearchInput" class="kan-cust-search-input" placeholder="Search by PO no., vendor, or ref..." autocomplete="off" oninput="applyPoFilters(true)">
            </div>

            <!-- Vendor Filter Dropdown with Tick -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapPoVendor">
                <input type="hidden" id="filterPoVendor" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="togglePoFilterDropdown('ddWrapPoVendor', event)">
                    <span id="ddLabelPoVendor">All Vendors</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectPoFilterOption('Vendor', '', 'All Vendors', this)">
                        <span>All Vendors</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @foreach($suppliers as $sup)
                        <div class="kan-filter-dropdown-item" onclick="selectPoFilterOption('Vendor', '{{ addslashes($sup->name) }}', '{{ addslashes($sup->name) }}', this)">
                            <span>{{ $sup->name }}</span>
                            <i class="bi bi-check2 kan-check-tick"></i>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Status Filter Dropdown with Tick -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapPoStatus">
                <input type="hidden" id="filterPoStatus" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="togglePoFilterDropdown('ddWrapPoStatus', event)">
                    <span id="ddLabelPoStatus">All Status</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectPoFilterOption('Status', '', 'All Status', this)">
                        <span>All Status</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @foreach(['Approved', 'Sent', 'Received', 'Draft'] as $st)
                        <div class="kan-filter-dropdown-item" onclick="selectPoFilterOption('Status', '{{ $st }}', '{{ $st }}', this)">
                            <span>{{ $st }}</span>
                            <i class="bi bi-check2 kan-check-tick"></i>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Dynamic Date Picker Field -->
            <div class="kan-po-date-filter" onclick="openPoFilterDatePicker()">
                <i class="bi bi-calendar3" style="font-size: 11.5px; color: #64748B; flex-shrink: 0;"></i>
                <span id="poFilterDateDisplay" style="font-size: 11.5px; font-weight: 500; color: #334155; white-space: nowrap;">Filter Date</span>
                <input type="date" id="filterPoDateInput" onchange="onPoFilterDateChange()" title="Filter by PO date">
                <button type="button" id="clearPoDateBtn" onclick="event.stopPropagation(); clearPoDateInput()" style="display: none; position: relative; z-index: 4; border: none; background: transparent; color: #94A3B8; cursor: pointer; padding: 0 0 0 2px; font-size: 13px; line-height: 1;" title="Clear date">&times;</button>
            </div>
        </div>

        <div class="kan-cust-filter-right">
            <button type="button" class="kan-cust-clear-btn" onclick="clearPoFilters()">
                <i class="bi bi-arrow-counterclockwise"></i> Clear Filters
            </button>
        </div>
    </div>

    <!-- 4. PURCHASE ORDERS TABLE -->
    <div class="kan-cust-table-card">
        <div class="kan-cust-table-wrap">
            <table class="kan-cust-table" id="purchaseOrdersTable">
                <thead>
                    <tr>
                        <th style="width: 36px; min-width: 36px; max-width: 36px; text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox" id="selectAllPoCheckbox">
                        </th>
                        <th>PO No.</th>
                        <th>Vendor</th>
                        <th>PO Date</th>
                        <th>Expected Delivery</th>
                        <th>Payment Terms</th>
                        <th style="text-align: right;">Amount (₹)</th>
                        <th>Status</th>
                        <th class="col-actions" style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="poTableBody">
                    @foreach($orders as $po)
                    <tr class="po-data-row"
                        data-id="{{ $po->id }}"
                        data-search="{{ strtolower(($po->invoice_no ?? '') . ' ' . $po->display_vendor . ' ' . ($po->ref_no ?? '')) }}"
                        data-vendor="{{ $po->display_vendor }}"
                        data-status="{{ $po->status_label }}"
                        data-date="{{ $po->date }}">
                        <td style="text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox po-row-checkbox" value="{{ $po->id }}">
                        </td>
                        <td>
                            <a href="{{ route('purchase_order.edit', $po->id) }}" style="font-weight: 600; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="bi bi-file-earmark-text" style="font-size: 13px;"></i>
                                {{ $po->invoice_no }}
                            </a>
                        </td>
                        <td style="font-weight: 500; color: #0F172A;">{{ $po->display_vendor }}</td>
                        <td style="color: #475569;">{{ \Carbon\Carbon::parse($po->date)->format('M d, Y') }}</td>
                        <td style="color: #475569;">{{ \Carbon\Carbon::parse($po->delivery_date)->format('M d, Y') }}</td>
                        <td style="color: #334155;">{{ $po->payment_terms }}</td>
                        <td style="text-align: right; font-weight: 600; color: #0F172A;">₹ {{ number_format((float) $po->payable_amount, 2) }}</td>
                        <td>
                            <span class="kan-po-badge st-{{ $po->status_class }}">{{ $po->status_label }}</span>
                        </td>
                        <td class="col-actions" style="text-align: center;">
                            <div class="kan-dropdown-wrap">
                                <button type="button" class="kan-action-btn" onclick="togglePoActionMenu(this, event)" title="Actions">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <div class="kan-dropdown-menu">
                                    <a href="{{ route('purchase_order.edit', $po->id) }}" class="kan-dropdown-item">
                                        <i class="bi bi-eye"></i> View / Edit PO
                                    </a>
                                    <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                                    <a href="javascript:void(0)" class="kan-dropdown-item danger" data-id="{{ $po->id }}" data-po-no="{{ $po->invoice_no }}" onclick="deletePurchaseOrder(this)">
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
            <div id="poPaginationInfo">
                Showing {{ count($orders) > 0 ? '1 to ' . min(10, count($orders)) : '0' }} of <strong>{{ count($orders) }} purchase orders</strong>
            </div>
            <div class="kan-pagination" id="poPaginationControls">
                <button type="button" class="kan-page-btn" id="poPrevBtn" onclick="changePoPage(-1)"><i class="bi bi-chevron-left"></i></button>
                @php $totalPoPages = max(1, (int) ceil(count($orders) / 10)); @endphp
                @for($p = 1; $p <= $totalPoPages; $p++)
                    <button type="button" class="kan-page-btn po-pg-num {{ $p === 1 ? 'active' : '' }}" data-page="{{ $p }}" onclick="goToPoPage({{ $p }})">{{ $p }}</button>
                @endfor
                <button type="button" class="kan-page-btn" id="poNextBtn" onclick="changePoPage(1)"><i class="bi bi-chevron-right"></i></button>
                <select class="kan-custom-select-source kan-pagination-select-source" id="poPageSizeSelect" onchange="applyPoFilters(true)">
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
    var currentPoPage = 1;
    var activePoMenu = null;

    window.togglePoFilterDropdown = function(wrapId, e) {
        if (e) e.stopPropagation();
        var target = document.getElementById(wrapId);
        var wasOpen = target && target.classList.contains('open');
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) { w.classList.remove('open'); });
        if (target && !wasOpen) target.classList.add('open');
    };

    window.selectPoFilterOption = function(kind, val, label, itemEl) {
        var wrap = itemEl.closest('.kan-filter-dropdown-wrap');
        var input = document.getElementById('filterPo' + kind);
        var labelEl = document.getElementById('ddLabelPo' + kind);
        if (input) input.value = val;
        if (labelEl) labelEl.textContent = label;
        if (wrap) {
            wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(function(it) { it.classList.remove('selected'); });
            itemEl.classList.add('selected');
            wrap.classList.remove('open');
        }
        applyPoFilters(true);
    };

    window.openPoFilterDatePicker = function() {
        var el = document.getElementById('filterPoDateInput');
        if (!el) return;
        if (typeof el.showPicker === 'function') {
            try { el.showPicker(); } catch (e) { el.focus(); }
        } else {
            el.focus();
        }
    };

    window.onPoFilterDateChange = function() {
        var el = document.getElementById('filterPoDateInput');
        var span = document.getElementById('poFilterDateDisplay');
        if (el && span) {
            if (el.value) {
                var parts = el.value.split('-');
                if (parts.length === 3) {
                    var d = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
                    span.textContent = d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
                } else {
                    span.textContent = el.value;
                }
            } else {
                span.textContent = 'Filter Date';
            }
        }
        applyPoFilters(true);
    };

    window.clearPoDateInput = function() {
        var el = document.getElementById('filterPoDateInput');
        if (el) el.value = '';
        var span = document.getElementById('poFilterDateDisplay');
        if (span) span.textContent = 'Filter Date';
        var btn = document.getElementById('clearPoDateBtn');
        if (btn) btn.style.display = 'none';
        applyPoFilters(true);
    };

    window.clearPoFilters = function() {
        var s = document.getElementById('poSearchInput');
        if (s) s.value = '';
        ['Vendor', 'Status'].forEach(function(kind) {
            var inp = document.getElementById('filterPo' + kind);
            var lbl = document.getElementById('ddLabelPo' + kind);
            var wrap = document.getElementById('ddWrapPo' + kind);
            if (inp) inp.value = '';
            if (lbl) lbl.textContent = 'All ' + (kind === 'Vendor' ? 'Vendors' : 'Status');
            if (wrap) {
                wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(function(it, idx) {
                    it.classList.toggle('selected', idx === 0);
                });
            }
        });
        var dt = document.getElementById('filterPoDateInput');
        if (dt) dt.value = '';
        var dtSpan = document.getElementById('poFilterDateDisplay');
        if (dtSpan) dtSpan.textContent = 'Filter Date';
        var cBtn = document.getElementById('clearPoDateBtn');
        if (cBtn) cBtn.style.display = 'none';
        applyPoFilters(true);
    };

    window.applyPoFilters = function(resetPage) {
        if (resetPage) currentPoPage = 1;
        var q = (document.getElementById('poSearchInput')?.value || '').toLowerCase().trim();
        var vendor = document.getElementById('filterPoVendor')?.value || '';
        var status = document.getElementById('filterPoStatus')?.value || '';
        var dateVal = document.getElementById('filterPoDateInput')?.value || '';
        var cBtn = document.getElementById('clearPoDateBtn');
        if (cBtn) cBtn.style.display = dateVal ? 'inline-block' : 'none';

        var pageSize = parseInt(document.getElementById('poPageSizeSelect')?.value || '10', 10);
        var rows = Array.from(document.querySelectorAll('#poTableBody .po-data-row'));
        var matched = [];

        rows.forEach(function(r) {
            var ok = true;
            if (q && (r.dataset.search || '').indexOf(q) === -1) ok = false;
            if (vendor && r.dataset.vendor !== vendor) ok = false;
            if (status && r.dataset.status !== status) ok = false;
            if (dateVal && r.dataset.date !== dateVal) ok = false;
            if (ok) matched.push(r);
            else r.style.display = 'none';
        });

        var totalPages = Math.max(1, Math.ceil(matched.length / pageSize));
        if (currentPoPage > totalPages) currentPoPage = totalPages;
        var start = (currentPoPage - 1) * pageSize;
        var end = start + pageSize;

        matched.forEach(function(r, idx) {
            r.style.display = (idx >= start && idx < end) ? '' : 'none';
        });

        var info = document.getElementById('poPaginationInfo');
        if (info) {
            info.innerHTML = matched.length === 0
                ? 'Showing 0 of <strong>0 purchase orders</strong>'
                : ('Showing ' + (start + 1) + ' to ' + Math.min(end, matched.length) + ' of <strong>' + matched.length + ' purchase orders</strong>');
        }

        document.querySelectorAll('.po-pg-num').forEach(function(btn) {
            var p = parseInt(btn.dataset.page, 10);
            btn.style.display = p <= totalPages ? '' : 'none';
            btn.classList.toggle('active', p === currentPoPage);
        });

        if (typeof window.kanToggleEmptyTableRow === 'function') {
            window.kanToggleEmptyTableRow('poTableBody', matched.length, 'No purchase orders match your current search or filters.', 'clearPoFilters');
        }
    };

    window.goToPoPage = function(p) { currentPoPage = p; applyPoFilters(false); };
    window.changePoPage = function(delta) {
        var pageSize = parseInt(document.getElementById('poPageSizeSelect')?.value || '10', 10);
        var visibleTotal = document.querySelectorAll('#poTableBody .po-data-row').length;
        var maxP = Math.max(1, Math.ceil(visibleTotal / pageSize));
        currentPoPage = Math.max(1, Math.min(maxP, currentPoPage + delta));
        applyPoFilters(false);
    };

    window.closeAllPoActionMenus = function() {
        if (activePoMenu) {
            activePoMenu.classList.remove('open');
            activePoMenu = null;
        }
        document.querySelectorAll('#purchaseOrdersTable .kan-dropdown-menu.open').forEach(function(m) {
            m.classList.remove('open');
        });
    };

    window.togglePoActionMenu = function(btn, e) {
        if (e) e.stopPropagation();
        var menu = btn.nextElementSibling;
        var wasOpen = menu && menu.classList.contains('open');
        closeAllPoActionMenus();
        if (menu && !wasOpen) {
            var rect = btn.getBoundingClientRect();
            menu.style.position = 'fixed';
            menu.style.top = (rect.bottom + 4) + 'px';
            menu.style.left = Math.max(12, rect.right - 170) + 'px';
            menu.style.zIndex = '99999';
            menu.classList.add('open');
            activePoMenu = menu;
        }
    };

    window.deletePurchaseOrder = function(el) {
        closeAllPoActionMenus();
        var id = el.dataset.id;
        var poNo = el.dataset.poNo || '';
        if (!id) return;
        fetch('{{ url("purchase/purchase_order") }}/' + id, {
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
                var row = document.querySelector('#poTableBody tr[data-id="' + id + '"]');
                if (row) row.remove();
                applyPoFilters(false);
                if (typeof toastr !== 'undefined') toastr.success(data.message || ('Deleted ' + poNo));
            }
        });
    };

    document.addEventListener('click', function() {
        closeAllPoActionMenus();
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) { w.classList.remove('open'); });
    });
    window.addEventListener('scroll', closeAllPoActionMenus, true);

    applyPoFilters(true);
})();
</script>
@endsection
