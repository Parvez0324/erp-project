@extends('backEnd.master')

@section('mainContent')
<style>
.kan-pr-index-page { padding: 14px 20px 20px 20px; }
.kan-pr-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; }
.kan-pr-badge.st-confirmed { background: #ECFDF5; color: #059669; }
.kan-pr-badge.st-draft { background: #FFF7ED; color: #EA580C; }
.kan-pr-date-filter { position: relative; display: inline-flex; align-items: center; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 8px; height: 32px; gap: 4px; box-sizing: border-box; }
.kan-pr-date-filter input[type="date"] { border: none; outline: none; background: transparent; font-size: 11px; font-weight: 500; color: #334155; cursor: pointer; padding: 0; font-family: inherit; width: 112px; }
</style>

<div class="kan-pr-index-page">
    <!-- 1. HEADER -->
    <div class="kan-cust-header">
        <div class="kan-cust-header-left">
            <a href="{{ url('/home') }}" class="kan-cust-back-btn" title="Back to Dashboard">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-cust-title">Purchase Receipts</h1>
                <p class="kan-cust-subtitle">Record and track received goods from vendors</p>
            </div>
        </div>
        <div class="kan-cust-header-actions">
            <a href="{{ route('purchase_receipt.export') }}" class="kan-btn-outline-action" style="text-decoration: none;">
                <i class="bi bi-download"></i> Export
            </a>
            <a href="{{ route('purchase_receipt.create') }}" class="kan-btn-primary-action" style="text-decoration: none;">
                <i class="bi bi-plus-lg"></i> Create Purchase Receipt
            </a>
        </div>
    </div>

    <!-- 2. 4 TOP METRIC SUMMARY CARDS -->
    <div class="kan-cust-metrics-grid">
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-blue">
                    <i class="bi bi-box-seam" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Receipts</span>
                    <span class="kan-cust-metric-value">{{ $kpis['total_receipts'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="prBlueSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#prBlueSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-green">
                    <span style="font-size: 20px; font-weight: 700; color: #FFFFFF; line-height: 1;">₹</span>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Received Value</span>
                    <span class="kan-cust-metric-value">{{ $kpis['total_value'] ?? '₹ 0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="prGreenSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#prGreenSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-purple">
                    <i class="bi bi-check2-circle" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Confirmed Receipts</span>
                    <span class="kan-cust-metric-value">{{ $kpis['confirmed_receipts'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="prPurpleSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#prPurpleSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-orange">
                    <i class="bi bi-pencil-square" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Draft Receipts</span>
                    <span class="kan-cust-metric-value">{{ $kpis['draft_receipts'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend" style="color: #F97316; font-size: 11px; font-weight: 600;"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="prOrangeSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#F97316" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#F97316" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#prOrangeSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <!-- 3. FILTER & SEARCH BAR -->
    <div class="kan-cust-filter-bar">
        <div class="kan-cust-filter-left">
            <div class="kan-cust-search-box" style="position: relative;">
                <i class="bi bi-search kan-cust-search-icon"></i>
                <input type="text" id="prSearchInput" class="kan-cust-search-input" placeholder="Search by receipt no., PO no., or vendor..." autocomplete="off" oninput="applyPrFilters(true)">
            </div>

            <!-- Vendor Filter Dropdown with Tick -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapPrVendor">
                <input type="hidden" id="filterPrVendor" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="togglePrFilterDropdown('ddWrapPrVendor', event)">
                    <span id="ddLabelPrVendor">All Vendors</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectPrFilterOption('Vendor', '', 'All Vendors', this)">
                        <span>All Vendors</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @foreach($suppliers as $sup)
                        <div class="kan-filter-dropdown-item" onclick="selectPrFilterOption('Vendor', '{{ addslashes($sup->name) }}', '{{ addslashes($sup->name) }}', this)">
                            <span>{{ $sup->name }}</span>
                            <i class="bi bi-check2 kan-check-tick"></i>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Status Filter Dropdown with Tick -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapPrStatus">
                <input type="hidden" id="filterPrStatus" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="togglePrFilterDropdown('ddWrapPrStatus', event)">
                    <span id="ddLabelPrStatus">All Status</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectPrFilterOption('Status', '', 'All Status', this)">
                        <span>All Status</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @foreach(['Confirmed', 'Draft'] as $st)
                        <div class="kan-filter-dropdown-item" onclick="selectPrFilterOption('Status', '{{ $st }}', '{{ $st }}', this)">
                            <span>{{ $st }}</span>
                            <i class="bi bi-check2 kan-check-tick"></i>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Dynamic Date Picker Field (Single Calendar Icon) -->
            <div class="kan-pr-date-filter">
                <input type="date" id="filterPrDateInput" onchange="applyPrFilters(true)" title="Filter by receipt date">
                <button type="button" id="clearPrDateBtn" onclick="clearPrDateInput()" style="display: none; border: none; background: transparent; color: #94A3B8; cursor: pointer; padding: 0 0 0 2px; font-size: 13px; line-height: 1;" title="Clear date">&times;</button>
            </div>
        </div>

        <div class="kan-cust-filter-right">
            <button type="button" class="kan-cust-clear-btn" onclick="clearPrFilters()">
                <i class="bi bi-arrow-counterclockwise"></i> Clear Filters
            </button>
        </div>
    </div>

    <!-- 4. PURCHASE RECEIPTS TABLE -->
    <div class="kan-cust-table-card">
        <div class="kan-cust-table-wrap">
            <table class="kan-cust-table" id="purchaseReceiptsTable">
                <thead>
                    <tr>
                        <th style="width: 36px; min-width: 36px; max-width: 36px; text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox" id="selectAllPrCheckbox">
                        </th>
                        <th>Receipt No.</th>
                        <th>PO No.</th>
                        <th>Vendor</th>
                        <th>Receipt Date</th>
                        <th>Warehouse</th>
                        <th>Received By</th>
                        <th style="text-align: right;">Amount (₹)</th>
                        <th>Status</th>
                        <th class="col-actions" style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="prTableBody">
                    @foreach($receipts as $pr)
                    <tr class="pr-data-row"
                        data-id="{{ $pr->id }}"
                        data-search="{{ strtolower(($pr->invoice_no ?? '') . ' ' . ($pr->ref_no ?? '') . ' ' . $pr->display_vendor) }}"
                        data-vendor="{{ $pr->display_vendor }}"
                        data-status="{{ $pr->status_label }}"
                        data-date="{{ $pr->date }}">
                        <td style="text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox pr-row-checkbox" value="{{ $pr->id }}">
                        </td>
                        <td>
                            <a href="{{ route('purchase_receipt.edit', $pr->id) }}" style="font-weight: 600; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="bi bi-box-seam" style="font-size: 13px;"></i>
                                {{ $pr->invoice_no }}
                            </a>
                        </td>
                        <td style="color: #475569;">{{ $pr->ref_no ?: '—' }}</td>
                        <td style="font-weight: 500; color: #0F172A;">{{ $pr->display_vendor }}</td>
                        <td style="color: #475569;">{{ \Carbon\Carbon::parse($pr->date)->format('M d, Y') }}</td>
                        <td style="color: #334155;">{{ $pr->warehouse_name }}</td>
                        <td style="color: #334155;">{{ $pr->received_by }}</td>
                        <td style="text-align: right; font-weight: 600; color: #0F172A;">₹ {{ number_format((float) $pr->payable_amount, 2) }}</td>
                        <td>
                            <span class="kan-pr-badge st-{{ $pr->status_class }}">{{ $pr->status_label }}</span>
                        </td>
                        <td class="col-actions" style="text-align: center;">
                            <div class="kan-dropdown-wrap">
                                <button type="button" class="kan-action-btn" onclick="togglePrActionMenu(this, event)" title="Actions">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <div class="kan-dropdown-menu">
                                    <a href="{{ route('purchase_receipt.edit', $pr->id) }}" class="kan-dropdown-item">
                                        <i class="bi bi-eye"></i> View / Edit Receipt
                                    </a>
                                    <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                                    <a href="javascript:void(0)" class="kan-dropdown-item danger" data-id="{{ $pr->id }}" data-pr-no="{{ $pr->invoice_no }}" onclick="deletePurchaseReceipt(this)">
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
            <div id="prPaginationInfo">
                Showing {{ count($receipts) > 0 ? '1 to ' . min(10, count($receipts)) : '0' }} of <strong>{{ count($receipts) }} purchase receipts</strong>
            </div>
            <div class="kan-pagination" id="prPaginationControls">
                <button type="button" class="kan-page-btn" id="prPrevBtn" onclick="changePrPage(-1)"><i class="bi bi-chevron-left"></i></button>
                @php $totalPrPages = max(1, (int) ceil(count($receipts) / 10)); @endphp
                @for($p = 1; $p <= $totalPrPages; $p++)
                    <button type="button" class="kan-page-btn pr-pg-num {{ $p === 1 ? 'active' : '' }}" data-page="{{ $p }}" onclick="goToPrPage({{ $p }})">{{ $p }}</button>
                @endfor
                <button type="button" class="kan-page-btn" id="prNextBtn" onclick="changePrPage(1)"><i class="bi bi-chevron-right"></i></button>
                <select class="kan-custom-select-source kan-pagination-select-source" id="prPageSizeSelect" onchange="applyPrFilters(true)">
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
    var currentPrPage = 1;
    var activePrMenu = null;

    window.togglePrFilterDropdown = function(wrapId, e) {
        if (e) e.stopPropagation();
        var target = document.getElementById(wrapId);
        var wasOpen = target && target.classList.contains('open');
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) { w.classList.remove('open'); });
        if (target && !wasOpen) target.classList.add('open');
    };

    window.selectPrFilterOption = function(kind, val, label, itemEl) {
        var wrap = itemEl.closest('.kan-filter-dropdown-wrap');
        var input = document.getElementById('filterPr' + kind);
        var labelEl = document.getElementById('ddLabelPr' + kind);
        if (input) input.value = val;
        if (labelEl) labelEl.textContent = label;
        if (wrap) {
            wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(function(it) { it.classList.remove('selected'); });
            itemEl.classList.add('selected');
            wrap.classList.remove('open');
        }
        applyPrFilters(true);
    };

    window.clearPrDateInput = function() {
        var el = document.getElementById('filterPrDateInput');
        if (el) el.value = '';
        var btn = document.getElementById('clearPrDateBtn');
        if (btn) btn.style.display = 'none';
        applyPrFilters(true);
    };

    window.clearPrFilters = function() {
        var s = document.getElementById('prSearchInput');
        if (s) s.value = '';
        ['Vendor', 'Status'].forEach(function(kind) {
            var inp = document.getElementById('filterPr' + kind);
            var lbl = document.getElementById('ddLabelPr' + kind);
            var wrap = document.getElementById('ddWrapPr' + kind);
            if (inp) inp.value = '';
            if (lbl) lbl.textContent = 'All ' + (kind === 'Vendor' ? 'Vendors' : 'Status');
            if (wrap) {
                wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(function(it, idx) {
                    it.classList.toggle('selected', idx === 0);
                });
            }
        });
        var dt = document.getElementById('filterPrDateInput');
        if (dt) dt.value = '';
        var cBtn = document.getElementById('clearPrDateBtn');
        if (cBtn) cBtn.style.display = 'none';
        applyPrFilters(true);
    };

    window.applyPrFilters = function(resetPage) {
        if (resetPage) currentPrPage = 1;
        var q = (document.getElementById('prSearchInput')?.value || '').toLowerCase().trim();
        var vendor = document.getElementById('filterPrVendor')?.value || '';
        var status = document.getElementById('filterPrStatus')?.value || '';
        var dateVal = document.getElementById('filterPrDateInput')?.value || '';
        var cBtn = document.getElementById('clearPrDateBtn');
        if (cBtn) cBtn.style.display = dateVal ? 'inline-block' : 'none';

        var pageSize = parseInt(document.getElementById('prPageSizeSelect')?.value || '10', 10);
        var rows = Array.from(document.querySelectorAll('#prTableBody .pr-data-row'));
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
        if (currentPrPage > totalPages) currentPrPage = totalPages;
        var start = (currentPrPage - 1) * pageSize;
        var end = start + pageSize;

        matched.forEach(function(r, idx) {
            r.style.display = (idx >= start && idx < end) ? '' : 'none';
        });

        var info = document.getElementById('prPaginationInfo');
        if (info) {
            info.innerHTML = matched.length === 0
                ? 'Showing 0 of <strong>0 purchase receipts</strong>'
                : ('Showing ' + (start + 1) + ' to ' + Math.min(end, matched.length) + ' of <strong>' + matched.length + ' purchase receipts</strong>');
        }

        document.querySelectorAll('.pr-pg-num').forEach(function(btn) {
            var p = parseInt(btn.dataset.page, 10);
            btn.style.display = p <= totalPages ? '' : 'none';
            btn.classList.toggle('active', p === currentPrPage);
        });

        if (typeof window.kanToggleEmptyTableRow === 'function') {
            window.kanToggleEmptyTableRow('prTableBody', matched.length, 'No purchase receipts match your current search or filters.', 'clearPrFilters');
        }
    };

    window.goToPrPage = function(p) { currentPrPage = p; applyPrFilters(false); };
    window.changePrPage = function(delta) {
        var pageSize = parseInt(document.getElementById('prPageSizeSelect')?.value || '10', 10);
        var visibleTotal = document.querySelectorAll('#prTableBody .pr-data-row').length;
        var maxP = Math.max(1, Math.ceil(visibleTotal / pageSize));
        currentPrPage = Math.max(1, Math.min(maxP, currentPrPage + delta));
        applyPrFilters(false);
    };

    window.closeAllPrActionMenus = function() {
        if (activePrMenu) {
            activePrMenu.classList.remove('open');
            activePrMenu.style.removeProperty('display');
            if (activePrMenu._origParent && activePrMenu.parentNode === document.body) {
                activePrMenu._origParent.appendChild(activePrMenu);
            }
            activePrMenu = null;
        }
        document.querySelectorAll('#purchaseReceiptsTable .kan-dropdown-menu.open, body > .kan-dropdown-menu.open').forEach(function(m) {
            m.classList.remove('open');
            m.style.removeProperty('display');
            if (m._origParent && m.parentNode === document.body) m._origParent.appendChild(m);
        });
    };

    window.togglePrActionMenu = function(btn, e) {
        if (e) e.stopPropagation();
        var wrap = btn.closest('.kan-dropdown-wrap');
        var menu = btn._portalMenu || btn.nextElementSibling;
        if (menu) btn._portalMenu = menu;
        var wasOpen = menu && menu.classList.contains('open');
        closeAllPrActionMenus();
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
            activePrMenu = menu;
        }
    };

    window.deletePurchaseReceipt = function(el) {
        closeAllPrActionMenus();
        var id = el.dataset.id;
        var prNo = el.dataset.prNo || '';
        if (!id) return;
        fetch('{{ url("purchase/receipts") }}/' + id, {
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
                var row = document.querySelector('#prTableBody tr[data-id="' + id + '"]');
                if (row) row.remove();
                applyPrFilters(false);
                if (typeof toastr !== 'undefined') toastr.success(data.message || ('Deleted ' + prNo));
            }
        });
    };

    document.addEventListener('click', function() {
        closeAllPrActionMenus();
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) { w.classList.remove('open'); });
    });
    window.addEventListener('scroll', closeAllPrActionMenus, true);

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() { applyPrFilters(true); });
    } else {
        applyPrFilters(true);
        setTimeout(function() { applyPrFilters(false); }, 0);
    }
})();
</script>
@endsection
