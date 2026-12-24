@extends('backEnd.master')

@section('mainContent')
<style>
.kan-exp-index-page { padding: 14px 20px 20px 20px; }
.kan-exp-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; background: #EFF6FF; color: #2563EB; }
.kan-exp-badge.goods { background: #F5F3FF; color: #7C3AED; }
.kan-exp-badge.services { background: #ECFDF5; color: #059669; }
.kan-exp-date-filter { position: relative; display: inline-flex; align-items: center; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 8px; height: 32px; gap: 4px; box-sizing: border-box; }
.kan-exp-date-filter input[type="date"] { border: none; outline: none; background: transparent; font-size: 11px; font-weight: 500; color: #334155; cursor: pointer; padding: 0; font-family: inherit; width: 112px; }
</style>

<div class="kan-exp-index-page">
    <!-- 1. HEADER -->
    <div class="kan-cust-header">
        <div class="kan-cust-header-left">
            <a href="{{ url('/home') }}" class="kan-cust-back-btn" title="Back to Dashboard">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-cust-title">Expenses</h1>
                <p class="kan-cust-subtitle">Record business expenses, receipts, GST details, and mileage</p>
            </div>
        </div>
        <div class="kan-cust-header-actions">
            <a href="{{ route('purchase_expense.export') }}" class="kan-btn-outline-action" style="text-decoration: none;">
                <i class="bi bi-download"></i> Export
            </a>
            <a href="{{ route('purchase_expense.create') }}" class="kan-btn-primary-action" style="text-decoration: none;">
                <i class="bi bi-plus-lg"></i> Record Expense
            </a>
        </div>
    </div>

    <!-- 2. 4 TOP METRIC SUMMARY CARDS -->
    <div class="kan-cust-metrics-grid">
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-blue">
                    <i class="bi bi-receipt" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Expenses</span>
                    <span class="kan-cust-metric-value">{{ $kpis['total_count'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="expBlueSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#expBlueSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-green">
                    <span style="font-size: 20px; font-weight: 700; color: #FFFFFF; line-height: 1;">₹</span>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Amount</span>
                    <span class="kan-cust-metric-value">{{ $kpis['total_amount'] ?? '₹ 0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="expGreenSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#expGreenSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-purple">
                    <i class="bi bi-percent" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total GST / Tax</span>
                    <span class="kan-cust-metric-value">{{ $kpis['total_tax'] ?? '₹ 0' }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="expPurpleSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#expPurpleSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-orange">
                    <i class="bi bi-paperclip" style="font-size: 20px; color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">With Receipts</span>
                    <span class="kan-cust-metric-value">{{ $kpis['receipts_count'] ?? '0' }}</span>
                    <span class="kan-cust-metric-trend" style="color: #F97316; font-size: 11px; font-weight: 600;"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="expOrangeSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#F97316" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#F97316" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#expOrangeSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <!-- 3. FILTER BAR -->
    <div class="kan-cust-filter-bar">
        <div class="kan-cust-filter-left">
            <div class="kan-cust-search-box" style="position: relative;">
                <i class="bi bi-search kan-cust-search-icon"></i>
                <input type="text" id="expSearchInput" class="kan-cust-search-input" placeholder="Search by invoice#, account, or vendor..." autocomplete="off" oninput="applyExpFilters(true)">
            </div>

            <div class="kan-filter-dropdown-wrap" id="ddWrapExpAccount">
                <input type="hidden" id="filterExpAccount" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleExpFilterDropdown('ddWrapExpAccount', event)">
                    <span id="ddLabelExpAccount">All Accounts</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu" style="max-height: 260px; overflow-y: auto;">
                    <div class="kan-filter-dropdown-item selected" onclick="selectExpFilterOption('Account', '', 'All Accounts', this)">
                        <span>All Accounts</span><i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @foreach($expenseAccounts as $acc)
                        <div class="kan-filter-dropdown-item" onclick="selectExpFilterOption('Account', '{{ addslashes($acc) }}', '{{ addslashes($acc) }}', this)">
                            <span>{{ $acc }}</span><i class="bi bi-check2 kan-check-tick"></i>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="kan-filter-dropdown-wrap" id="ddWrapExpType">
                <input type="hidden" id="filterExpType" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleExpFilterDropdown('ddWrapExpType', event)">
                    <span id="ddLabelExpType">All Types</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectExpFilterOption('Type', '', 'All Types', this)">
                        <span>All Types</span><i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectExpFilterOption('Type', 'Goods', 'Goods', this)">
                        <span>Goods</span><i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectExpFilterOption('Type', 'Services', 'Services', this)">
                        <span>Services</span><i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                </div>
            </div>

            <div class="kan-exp-date-filter">
                <input type="date" id="filterExpDateInput" onchange="applyExpFilters(true)" title="Filter by expense date">
                <button type="button" id="clearExpDateBtn" onclick="clearExpDateInput()" style="display: none; border: none; background: transparent; color: #94A3B8; cursor: pointer; padding: 0 0 0 2px; font-size: 13px; line-height: 1;" title="Clear date">&times;</button>
            </div>
        </div>

        <div class="kan-cust-filter-right">
            <button type="button" class="kan-cust-clear-btn" onclick="clearExpFilters()">
                <i class="bi bi-arrow-counterclockwise"></i> Clear Filters
            </button>
        </div>
    </div>

    <!-- 4. EXPENSES TABLE -->
    <div class="kan-cust-table-card">
        <div class="kan-cust-table-wrap">
            <table class="kan-cust-table" id="expensesTable">
                <thead>
                    <tr>
                        <th style="width: 36px; min-width: 36px; max-width: 36px; text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox" id="selectAllExpCheckbox">
                        </th>
                        <th>Invoice#</th>
                        <th>Date</th>
                        <th>Expense Account</th>
                        <th>Type</th>
                        <th>Vendor</th>
                        <th>Paid Through</th>
                        <th style="text-align: center;">Receipt</th>
                        <th style="text-align: right;">Amount (₹)</th>
                        <th class="col-actions" style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="expTableBody">
                    @foreach($expenses as $ex)
                    <tr class="exp-data-row"
                        data-id="{{ $ex->id }}"
                        data-search="{{ strtolower(($ex->invoice_no ?? '') . ' ' . $ex->expense_account . ' ' . $ex->display_vendor) }}"
                        data-account="{{ $ex->expense_account }}"
                        data-type="{{ $ex->expense_type }}"
                        data-date="{{ $ex->date }}">
                        <td style="text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox exp-row-checkbox" value="{{ $ex->id }}">
                        </td>
                        <td>
                            <a href="{{ route('purchase_expense.edit', $ex->id) }}" style="font-weight: 600; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="bi bi-receipt" style="font-size: 13px;"></i>
                                {{ $ex->invoice_no }}
                            </a>
                        </td>
                        <td style="color: #475569;">{{ \Carbon\Carbon::parse($ex->date)->format('M d, Y') }}</td>
                        <td style="font-weight: 500; color: #0F172A;">{{ $ex->expense_account }}</td>
                        <td><span class="kan-exp-badge {{ strtolower($ex->expense_type) }}">{{ $ex->expense_type }}</span></td>
                        <td style="color: #334155;">{{ $ex->display_vendor }}</td>
                        <td style="color: #475569;">{{ $ex->paid_through }}</td>
                        <td style="text-align: center;">
                            @if(count($ex->attachments) > 0)
                                @php
                                    $firstAtt = $ex->attachments[0];
                                    $firstAttUrl = $firstAtt['url'] ?? route('purchase_expense.attachment', basename((string) ($firstAtt['path'] ?? '')));
                                    $firstAttName = $firstAtt['name'] ?? 'Receipt';
                                    $firstAttMime = $firstAtt['mime'] ?? '';
                                @endphp
                                <a href="javascript:void(0)" data-url="{{ $firstAttUrl }}" data-name="{{ $firstAttName }}" data-mime="{{ $firstAttMime }}" onclick="previewExpAtt(this.getAttribute('data-url'), this.getAttribute('data-name'), this.getAttribute('data-mime'))" style="color: #2563EB; font-size: 14px;" title="View receipt ({{ count($ex->attachments) }})">
                                    <i class="bi bi-eye"></i>
                                </a>
                            @else
                                <span style="color: #CBD5E1;">—</span>
                            @endif
                        </td>
                        <td style="text-align: right; font-weight: 600; color: #0F172A;">{{ $ex->currency }} {{ number_format((float) $ex->payable_amount, 2) }}</td>
                        <td class="col-actions" style="text-align: center;">
                            <div class="kan-dropdown-wrap">
                                <button type="button" class="kan-action-btn" onclick="toggleExpActionMenu(this, event)" title="Actions">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <div class="kan-dropdown-menu">
                                    <a href="{{ route('purchase_expense.edit', $ex->id) }}" class="kan-dropdown-item">
                                        <i class="bi bi-eye"></i> View / Edit Expense
                                    </a>
                                    <a href="{{ route('purchase_expense.clone', $ex->id) }}" class="kan-dropdown-item">
                                        <i class="bi bi-copy"></i> Clone Expense
                                    </a>
                                    <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                                    <a href="javascript:void(0)" class="kan-dropdown-item danger" data-id="{{ $ex->id }}" data-inv-no="{{ $ex->invoice_no }}" onclick="deleteExpense(this)">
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

        <div class="kan-cust-table-footer">
            <div id="expPaginationInfo">
                Showing {{ count($expenses) > 0 ? '1 to ' . min(10, count($expenses)) : '0' }} of <strong>{{ count($expenses) }} expenses</strong>
            </div>
            <div class="kan-pagination">
                <button type="button" class="kan-page-btn" onclick="changeExpPage(-1)"><i class="bi bi-chevron-left"></i></button>
                @php $totalExpPages = max(1, (int) ceil(count($expenses) / 10)); @endphp
                @for($p = 1; $p <= $totalExpPages; $p++)
                    <button type="button" class="kan-page-btn exp-pg-num {{ $p === 1 ? 'active' : '' }}" data-page="{{ $p }}" onclick="goToExpPage({{ $p }})">{{ $p }}</button>
                @endfor
                <button type="button" class="kan-page-btn" onclick="changeExpPage(1)"><i class="bi bi-chevron-right"></i></button>
                <select class="kan-custom-select-source kan-pagination-select-source" id="expPageSizeSelect" onchange="applyExpFilters(true)">
                    <option value="10" selected>10 / page</option>
                    <option value="25">25 / page</option>
                    <option value="50">50 / page</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- Attachment Preview Modal -->
<div id="expIdxPreviewModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.55); z-index:999999; align-items:center; justify-content:center; padding:20px;" onclick="if(event.target===this)this.style.display='none'">
    <div style="background:#fff; border-radius:12px; width:min(780px,95vw); max-height:90vh; display:flex; flex-direction:column; overflow:hidden; box-shadow:0 20px 50px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 16px; border-bottom:1px solid #E2E8F0;">
            <strong id="expIdxPreviewTitle" style="font-size:13px; color:#0F172A;">Attachment Preview</strong>
            <div style="display:flex; gap:8px; align-items:center;">
                <a id="expIdxPreviewDownload" href="#" target="_blank" class="kan-btn-outline-action" style="height:28px; font-size:11px; text-decoration:none;"><i class="bi bi-box-arrow-up-right"></i> Open</a>
                <button type="button" onclick="document.getElementById('expIdxPreviewModal').style.display='none'" style="border:none; background:transparent; font-size:20px; cursor:pointer; color:#64748B;">&times;</button>
            </div>
        </div>
        <div id="expIdxPreviewBody" style="padding:16px; overflow:auto; text-align:center; background:#F8FAFC; min-height:260px;"></div>
    </div>
</div>

<script>
(function() {
    var currentExpPage = 1;
    var activeExpMenu = null;

    window.previewExpAtt = function(url, name, mime) {
        var modal = document.getElementById('expIdxPreviewModal');
        document.getElementById('expIdxPreviewTitle').textContent = name || 'Receipt Preview';
        document.getElementById('expIdxPreviewDownload').href = url;
        var body = document.getElementById('expIdxPreviewBody');
        var ext = (mime || (name && name.indexOf('.') !== -1 ? name.split('.').pop() : '') || (url.indexOf('.') !== -1 ? url.split('?')[0].split('.').pop() : '')).toLowerCase();
        if (ext.indexOf('image/') === 0 || ['png', 'jpg', 'jpeg', 'webp', 'gif'].indexOf(ext) !== -1) {
            body.innerHTML = '<img src="' + url + '" style="max-width:100%; max-height:70vh; border-radius:6px;">';
        } else if (ext === 'application/pdf' || ext === 'pdf') {
            body.innerHTML = '<iframe src="' + url + '" style="width:100%; height:70vh; border:none;"></iframe>';
        } else {
            body.innerHTML = '<p style="color:#475569; margin:40px 0;">Preview not available for this file type.</p><a href="' + url + '" target="_blank" class="kan-btn-primary-action" style="text-decoration:none;">Download File</a>';
        }
        modal.style.display = 'flex';
    };

    window.toggleExpFilterDropdown = function(wrapId, e) {
        if (e) e.stopPropagation();
        var target = document.getElementById(wrapId);
        var wasOpen = target && target.classList.contains('open');
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) { w.classList.remove('open'); });
        if (target && !wasOpen) target.classList.add('open');
    };

    window.selectExpFilterOption = function(kind, val, label, itemEl) {
        var wrap = itemEl.closest('.kan-filter-dropdown-wrap');
        document.getElementById('filterExp' + kind).value = val;
        document.getElementById('ddLabelExp' + kind).textContent = label;
        wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(function(it) { it.classList.remove('selected'); });
        itemEl.classList.add('selected');
        wrap.classList.remove('open');
        applyExpFilters(true);
    };

    window.clearExpDateInput = function() {
        document.getElementById('filterExpDateInput').value = '';
        document.getElementById('clearExpDateBtn').style.display = 'none';
        applyExpFilters(true);
    };

    window.clearExpFilters = function() {
        document.getElementById('expSearchInput').value = '';
        var labels = { Account: 'All Accounts', Type: 'All Types' };
        ['Account', 'Type'].forEach(function(k) {
            document.getElementById('filterExp' + k).value = '';
            document.getElementById('ddLabelExp' + k).textContent = labels[k];
            document.getElementById('ddWrapExp' + k).querySelectorAll('.kan-filter-dropdown-item').forEach(function(it, idx) {
                it.classList.toggle('selected', idx === 0);
            });
        });
        document.getElementById('filterExpDateInput').value = '';
        document.getElementById('clearExpDateBtn').style.display = 'none';
        applyExpFilters(true);
    };

    window.applyExpFilters = function(resetPage) {
        if (resetPage) currentExpPage = 1;
        var q = (document.getElementById('expSearchInput')?.value || '').toLowerCase().trim();
        var acc = document.getElementById('filterExpAccount')?.value || '';
        var type = document.getElementById('filterExpType')?.value || '';
        var dt = document.getElementById('filterExpDateInput')?.value || '';
        document.getElementById('clearExpDateBtn').style.display = dt ? 'inline-block' : 'none';

        var pageSize = parseInt(document.getElementById('expPageSizeSelect')?.value || '10', 10);
        var rows = Array.from(document.querySelectorAll('#expTableBody .exp-data-row'));
        var matched = [];
        rows.forEach(function(r) {
            var ok = true;
            if (q && (r.dataset.search || '').indexOf(q) === -1) ok = false;
            if (acc && r.dataset.account !== acc) ok = false;
            if (type && r.dataset.type !== type) ok = false;
            if (dt && r.dataset.date !== dt) ok = false;
            if (ok) matched.push(r);
            else r.style.display = 'none';
        });

        var totalPages = Math.max(1, Math.ceil(matched.length / pageSize));
        if (currentExpPage > totalPages) currentExpPage = totalPages;
        var start = (currentExpPage - 1) * pageSize;
        var end = start + pageSize;
        matched.forEach(function(r, idx) { r.style.display = (idx >= start && idx < end) ? '' : 'none'; });

        document.getElementById('expPaginationInfo').innerHTML = matched.length === 0
            ? 'Showing 0 of <strong>0 expenses</strong>'
            : ('Showing ' + (start + 1) + ' to ' + Math.min(end, matched.length) + ' of <strong>' + matched.length + ' expenses</strong>');

        document.querySelectorAll('.exp-pg-num').forEach(function(btn) {
            var p = parseInt(btn.dataset.page, 10);
            btn.style.display = p <= totalPages ? '' : 'none';
            btn.classList.toggle('active', p === currentExpPage);
        });

        if (typeof window.kanToggleEmptyTableRow === 'function') {
            window.kanToggleEmptyTableRow('expTableBody', matched.length, 'No expenses match your current search or filters.', 'clearExpFilters');
        }
    };

    window.goToExpPage = function(p) { currentExpPage = p; applyExpFilters(false); };
    window.changeExpPage = function(delta) {
        var pageSize = parseInt(document.getElementById('expPageSizeSelect')?.value || '10', 10);
        var maxP = Math.max(1, Math.ceil(document.querySelectorAll('#expTableBody .exp-data-row').length / pageSize));
        currentExpPage = Math.max(1, Math.min(maxP, currentExpPage + delta));
        applyExpFilters(false);
    };

    window.closeAllExpActionMenus = function() {
        if (activeExpMenu) {
            activeExpMenu.classList.remove('open');
            activeExpMenu.style.removeProperty('display');
            if (activeExpMenu._origParent && activeExpMenu.parentNode === document.body) {
                activeExpMenu._origParent.appendChild(activeExpMenu);
            }
            activeExpMenu = null;
        }
        document.querySelectorAll('#expensesTable .kan-dropdown-menu.open, body > .kan-dropdown-menu.open').forEach(function(m) {
            m.classList.remove('open');
            m.style.removeProperty('display');
            if (m._origParent && m.parentNode === document.body) m._origParent.appendChild(m);
        });
    };

    window.toggleExpActionMenu = function(btn, e) {
        if (e) e.stopPropagation();
        var wrap = btn.closest('.kan-dropdown-wrap');
        var menu = btn._portalMenu || btn.nextElementSibling;
        if (menu) btn._portalMenu = menu;
        var wasOpen = menu && menu.classList.contains('open');
        closeAllExpActionMenus();
        if (menu && !wasOpen) {
            if (!menu._origParent) menu._origParent = wrap || menu.parentNode;
            document.body.appendChild(menu);
            menu.classList.add('open');
            menu.style.setProperty('display', 'flex', 'important');
            menu.style.setProperty('flex-direction', 'column', 'important');
            menu.style.setProperty('position', 'fixed', 'important');
            menu.style.setProperty('z-index', '9999999', 'important');
            var rect = btn.getBoundingClientRect();
            var mh = menu.offsetHeight || 130;
            if ((window.innerHeight - rect.bottom) < (mh + 12) && rect.top > mh) {
                menu.style.setProperty('bottom', (window.innerHeight - rect.top + 6) + 'px', 'important');
                menu.style.setProperty('top', 'auto', 'important');
            } else {
                menu.style.setProperty('top', (rect.bottom + 6) + 'px', 'important');
                menu.style.setProperty('bottom', 'auto', 'important');
            }
            menu.style.setProperty('right', Math.max(10, window.innerWidth - rect.right) + 'px', 'important');
            menu.style.setProperty('left', 'auto', 'important');
            activeExpMenu = menu;
        }
    };

    window.deleteExpense = function(el) {
        closeAllExpActionMenus();
        var id = el.dataset.id;
        if (!id) return;
        fetch('{{ url("purchase/expenses") }}/' + id, {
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
                var row = document.querySelector('#expTableBody tr[data-id="' + id + '"]');
                if (row) row.remove();
                applyExpFilters(false);
                if (typeof toastr !== 'undefined') toastr.success(data.message);
            }
        });
    };

    document.addEventListener('click', function() {
        closeAllExpActionMenus();
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) { w.classList.remove('open'); });
    });
    window.addEventListener('scroll', closeAllExpActionMenus, true);

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() { applyExpFilters(true); });
    } else {
        applyExpFilters(true);
        setTimeout(function() { applyExpFilters(false); }, 0);
    }
})();
</script>
@endsection
