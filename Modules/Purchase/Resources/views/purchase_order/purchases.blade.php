@extends('backEnd.master')

@section('mainContent')
<!-- Modern Floating Toast Notification Container -->
<div class="kan-toast-container" id="kanToastContainer"></div>

<div class="kan-page-container" id="billsListView">

    <!-- 1. TOP HEADER (Exact match to Customer Page) -->
    <div class="kan-cust-header">
        <div class="kan-cust-header-left">
            <a href="{{ route('home') }}" class="kan-cust-back-btn" title="Back to Dashboard">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-cust-title">Bills</h1>
                <p class="kan-cust-subtitle">Manage vendor bills, approvals and payments</p>
            </div>
        </div>
        <div class="kan-cust-header-actions">
            <button type="button" class="kan-btn-outline-action" onclick="showCompactToast('Import Bills', 'Vendor bills import template ready.', 'info')">
                <i class="bi bi-upload"></i> Import Bills
            </button>
            <button type="button" class="kan-btn-outline-action" onclick="exportBillCSV()" title="Export Bills to CSV">
                <i class="bi bi-download"></i> Export
            </button>
            <button type="button" class="kan-btn-primary-action" onclick="openBillForm('create')">
                <i class="bi bi-plus-lg"></i> Create Bill <i class="bi bi-chevron-right" style="font-size: 10px; margin-left: 2px;"></i>
            </button>
        </div>
    </div>

    <!-- 2. 4 TOP METRIC SUMMARY CARDS -->
    @php
        $billTotalCount = isset($orders) ? count($orders) : 0;
        $billTotalVal = isset($orders) ? $orders->sum('payable_amount') : 0;
        $billPaidVal = 0;
        if (isset($orders)) {
            foreach ($orders as $ord) {
                $billPaidVal += $ord->payments ? ($ord->payments->sum('amount') + $ord->payments->sum('advance_amount') - $ord->payments->sum('return_amount')) : 0;
            }
        }
        $billPendingVal = max(0, $billTotalVal - $billPaidVal);
    @endphp
    <div class="kan-cust-metrics-grid" style="margin-bottom: 12px;">
        <!-- Card 1: Total Bills -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-blue">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Bills</span>
                    <span class="kan-cust-metric-value">{{ number_format($billTotalCount) }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 9.8%</span>
                </div>
            </div>
            <!-- Sparkline Zigzag SVG (Exact match to Reference Image) -->
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="billBlueSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#billBlueSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 2: Total Bill Value -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-green">
                    <i class="bi bi-currency-rupee"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Bill Value</span>
                    <span class="kan-cust-metric-value">₹ {{ number_format($billTotalVal, 0) }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 12.6%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="billGreenSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#billGreenSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 3: Paid Amount -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-purple">
                    <i class="bi bi-credit-card-fill"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Paid Amount</span>
                    <span class="kan-cust-metric-value">₹ {{ number_format($billPaidVal, 0) }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 14.2%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="billPurpleSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#billPurpleSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 4: Pending Amount -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-orange">
                    <i class="bi bi-clock-history" style="color: #FFFFFF;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Pending Amount</span>
                    <span class="kan-cust-metric-value">₹ {{ number_format($billPendingVal, 0) }}</span>
                    <span class="kan-cust-metric-trend" style="color: #F97316; font-size: 11px; font-weight: 600;"><i class="bi bi-arrow-up-short"></i> 5.4%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="billAmberSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#F97316" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#F97316" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#billAmberSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    @php
        $showcaseBills = [
            ['id' => 1, 'bill_no' => 'BILL-01248', 'bill_date' => '28 Nov 2026', 'vendor' => 'ABC Traders', 'invoice_no' => 'INV-78456', 'category' => 'Raw Materials', 'amount' => '₹ 12,50,000.00', 'paid' => '₹ 12,50,000.00', 'balance' => '₹ 0.00', 'due_date' => '28 Nov 2026', 'status' => 'Paid', 'status_badge' => 'status-paid'],
            ['id' => 2, 'bill_no' => 'BILL-01247', 'bill_date' => '27 Nov 2026', 'vendor' => 'Global Supplies Co.', 'invoice_no' => 'INV-78432', 'category' => 'Consumables', 'amount' => '₹ 10,80,000.00', 'paid' => '₹ 5,00,000.00', 'balance' => '₹ 5,80,000.00', 'due_date' => '12 Dec 2026', 'status' => 'Partially Paid', 'status_badge' => 'status-partially'],
            ['id' => 3, 'bill_no' => 'BILL-01246', 'bill_date' => '26 Nov 2026', 'vendor' => 'Metro Traders', 'invoice_no' => 'INV-78390', 'category' => 'Capital Goods', 'amount' => '₹ 8,75,000.00', 'paid' => '₹ 0.00', 'balance' => '₹ 8,75,000.00', 'due_date' => '10 Dec 2026', 'status' => 'Pending', 'status_badge' => 'status-pending'],
            ['id' => 4, 'bill_no' => 'BILL-01245', 'bill_date' => '24 Nov 2026', 'vendor' => 'Reliance Traders', 'invoice_no' => 'INV-78321', 'category' => 'Raw Materials', 'amount' => '₹ 7,20,000.00', 'paid' => '₹ 7,20,000.00', 'balance' => '₹ 0.00', 'due_date' => '24 Nov 2026', 'status' => 'Paid', 'status_badge' => 'status-paid'],
            ['id' => 5, 'bill_no' => 'BILL-01244', 'bill_date' => '22 Nov 2026', 'vendor' => 'Sunrise Retail Pvt. Ltd.', 'invoice_no' => 'INV-78290', 'category' => 'Consumables', 'amount' => '₹ 6,40,000.00', 'paid' => '₹ 0.00', 'balance' => '₹ 6,40,000.00', 'due_date' => '06 Dec 2026', 'status' => 'Pending', 'status_badge' => 'status-pending'],
            ['id' => 6, 'bill_no' => 'BILL-01243', 'bill_date' => '20 Nov 2026', 'vendor' => 'Delta Corporation', 'invoice_no' => 'INV-78256', 'category' => 'Machinery', 'amount' => '₹ 14,20,000.00', 'paid' => '₹ 7,00,000.00', 'balance' => '₹ 7,20,000.00', 'due_date' => '05 Dec 2026', 'status' => 'Partially Paid', 'status_badge' => 'status-partially'],
            ['id' => 7, 'bill_no' => 'BILL-01242', 'bill_date' => '18 Nov 2026', 'vendor' => 'Dynamic Enterprises', 'invoice_no' => 'INV-78190', 'category' => 'Industrial Goods', 'amount' => '₹ 9,60,000.00', 'paid' => '₹ 9,60,000.00', 'balance' => '₹ 0.00', 'due_date' => '18 Nov 2026', 'status' => 'Paid', 'status_badge' => 'status-paid'],
            ['id' => 8, 'bill_no' => 'BILL-01241', 'bill_date' => '15 Nov 2026', 'vendor' => 'Future Tech Solutions', 'invoice_no' => 'INV-78132', 'category' => 'Electronics', 'amount' => '₹ 11,30,000.00', 'paid' => '₹ 0.00', 'balance' => '₹ 11,30,000.00', 'due_date' => '30 Nov 2026', 'status' => 'Pending', 'status_badge' => 'status-pending'],
            ['id' => 9, 'bill_no' => 'BILL-01240', 'bill_date' => '14 Nov 2026', 'vendor' => 'Apex Industrial Corp', 'invoice_no' => 'INV-78099', 'category' => 'Industrial Goods', 'amount' => '₹ 5,80,000.00', 'paid' => '₹ 5,80,000.00', 'balance' => '₹ 0.00', 'due_date' => '14 Nov 2026', 'status' => 'Paid', 'status_badge' => 'status-paid'],
            ['id' => 10, 'bill_no' => 'BILL-01239', 'bill_date' => '12 Nov 2026', 'vendor' => 'National Fabricators', 'invoice_no' => 'INV-78054', 'category' => 'Raw Materials', 'amount' => '₹ 16,40,000.00', 'paid' => '₹ 8,00,000.00', 'balance' => '₹ 8,40,000.00', 'due_date' => '28 Nov 2026', 'status' => 'Partially Paid', 'status_badge' => 'status-partially'],
            ['id' => 11, 'bill_no' => 'BILL-01238', 'bill_date' => '10 Nov 2026', 'vendor' => 'Skyline Logistics Ltd', 'invoice_no' => 'INV-78012', 'category' => 'Consumables', 'amount' => '₹ 3,90,000.00', 'paid' => '₹ 0.00', 'balance' => '₹ 3,90,000.00', 'due_date' => '25 Nov 2026', 'status' => 'Pending', 'status_badge' => 'status-pending'],
            ['id' => 12, 'bill_no' => 'BILL-01237', 'bill_date' => '08 Nov 2026', 'vendor' => 'Zenith Tech Works', 'invoice_no' => 'INV-77981', 'category' => 'Electronics', 'amount' => '₹ 13,50,000.00', 'paid' => '₹ 13,50,000.00', 'balance' => '₹ 0.00', 'due_date' => '08 Nov 2026', 'status' => 'Paid', 'status_badge' => 'status-paid'],
            ['id' => 13, 'bill_no' => 'BILL-01236', 'bill_date' => '06 Nov 2026', 'vendor' => 'Supreme Polymer Ltd', 'invoice_no' => 'INV-77940', 'category' => 'Raw Materials', 'amount' => '₹ 7,75,000.00', 'paid' => '₹ 3,50,000.00', 'balance' => '₹ 4,25,000.00', 'due_date' => '20 Nov 2026', 'status' => 'Partially Paid', 'status_badge' => 'status-partially'],
            ['id' => 14, 'bill_no' => 'BILL-01235', 'bill_date' => '04 Nov 2026', 'vendor' => 'United Packaging Co', 'invoice_no' => 'INV-77905', 'category' => 'Consumables', 'amount' => '₹ 4,20,000.00', 'paid' => '₹ 0.00', 'balance' => '₹ 4,20,000.00', 'due_date' => '18 Nov 2026', 'status' => 'Pending', 'status_badge' => 'status-pending'],
            ['id' => 15, 'bill_no' => 'BILL-01234', 'bill_date' => '02 Nov 2026', 'vendor' => 'Pioneer Electricals', 'invoice_no' => 'INV-77860', 'category' => 'Electronics', 'amount' => '₹ 8,90,000.00', 'paid' => '₹ 8,90,000.00', 'balance' => '₹ 0.00', 'due_date' => '02 Nov 2026', 'status' => 'Paid', 'status_badge' => 'status-paid'],
            ['id' => 16, 'bill_no' => 'BILL-01233', 'bill_date' => '31 Oct 2026', 'vendor' => 'Omkar Heavy Machineries', 'invoice_no' => 'INV-77810', 'category' => 'Machinery', 'amount' => '₹ 22,50,000.00', 'paid' => '₹ 10,00,000.00', 'balance' => '₹ 12,50,000.00', 'due_date' => '15 Nov 2026', 'status' => 'Partially Paid', 'status_badge' => 'status-partially'],
            ['id' => 17, 'bill_no' => 'BILL-01232', 'bill_date' => '29 Oct 2026', 'vendor' => 'Mahalaxmi Metals', 'invoice_no' => 'INV-77770', 'category' => 'Raw Materials', 'amount' => '₹ 6,10,000.00', 'paid' => '₹ 0.00', 'balance' => '₹ 6,10,000.00', 'due_date' => '12 Nov 2026', 'status' => 'Pending', 'status_badge' => 'status-pending'],
            ['id' => 18, 'bill_no' => 'BILL-01231', 'bill_date' => '27 Oct 2026', 'vendor' => 'Kaveri Chemical Works', 'invoice_no' => 'INV-77725', 'category' => 'Industrial Goods', 'amount' => '₹ 9,15,000.00', 'paid' => '₹ 9,15,000.00', 'balance' => '₹ 0.00', 'due_date' => '27 Oct 2026', 'status' => 'Paid', 'status_badge' => 'status-paid'],
            ['id' => 19, 'bill_no' => 'BILL-01230', 'bill_date' => '25 Oct 2026', 'vendor' => 'Orbit Technologies', 'invoice_no' => 'INV-77680', 'category' => 'Electronics', 'amount' => '₹ 15,20,000.00', 'paid' => '₹ 7,00,000.00', 'balance' => '₹ 8,20,000.00', 'due_date' => '10 Nov 2026', 'status' => 'Partially Paid', 'status_badge' => 'status-partially'],
            ['id' => 20, 'bill_no' => 'BILL-01229', 'bill_date' => '23 Oct 2026', 'vendor' => 'Bharati Engineering', 'invoice_no' => 'INV-77640', 'category' => 'Capital Goods', 'amount' => '₹ 11,80,000.00', 'paid' => '₹ 0.00', 'balance' => '₹ 11,80,000.00', 'due_date' => '07 Nov 2026', 'status' => 'Pending', 'status_badge' => 'status-pending'],
        ];

        $finalBills = [];
        if (isset($orders) && count($orders) > 0) {
            foreach($orders as $ord) {
                $paidAmt = $ord->payments ? $ord->payments->sum('amount') : ($ord->is_paid ? $ord->payable_amount : ($ord->status == 1 ? $ord->payable_amount * 0.5 : 0));
                $dueAmt = max(0, $ord->payable_amount - $paidAmt);
                $st = $dueAmt <= 0 ? 'Paid' : ($paidAmt > 0 ? 'Partially Paid' : 'Pending');
                $stBadge = $st === 'Paid' ? 'status-paid' : ($st === 'Partially Paid' ? 'status-partially' : 'status-pending');
                $categoryMap = [
                    1 => 'Raw Materials', 2 => 'Consumables', 3 => 'Capital Goods', 4 => 'Raw Materials',
                    5 => 'Consumables', 6 => 'Machinery', 7 => 'Industrial Goods', 8 => 'Electronics',
                    9 => 'Industrial Goods', 10 => 'Raw Materials', 11 => 'Consumables', 12 => 'Electronics',
                    13 => 'Raw Materials', 14 => 'Consumables', 15 => 'Electronics', 16 => 'Machinery',
                    17 => 'Raw Materials', 18 => 'Industrial Goods', 19 => 'Electronics', 20 => 'Capital Goods'
                ];
                $finalBills[] = [
                    'id' => $ord->id,
                    'bill_no' => $ord->ref_no ?: ($ord->invoice_no ?: ('BILL-' . str_pad($ord->id, 5, '0', STR_PAD_LEFT))),
                    'bill_date' => $ord->date ? date('d M Y', strtotime($ord->date)) : date('d M Y', strtotime($ord->created_at)),
                    'vendor' => $ord->supplier ? $ord->supplier->name : 'ABC Traders',
                    'invoice_no' => $ord->lc_no ?: ('INV-' . (78000 + $ord->id)),
                    'category' => $categoryMap[$ord->id] ?? 'Raw Materials',
                    'amount' => '₹ ' . number_format($ord->payable_amount, 2),
                    'paid' => '₹ ' . number_format($paidAmt, 2),
                    'balance' => '₹ ' . number_format($dueAmt, 2),
                    'due_date' => date('d M Y', strtotime(($ord->date ?: $ord->created_at) . ' +14 days')),
                    'status' => $st,
                    'status_badge' => $stBadge
                ];
            }
        }
        // Show only real database bills (no hardcoded showcase fallback)
        $uniqueVendors = collect($finalBills)->pluck('vendor')->unique()->filter()->values();
        $uniqueCategories = collect($finalBills)->pluck('category')->unique()->filter()->values();
    @endphp

    <!-- 3. SEARCH & FILTER BAR (Clean, Single Line, Dynamic Date Filtering) -->
    <div class="kan-cust-filter-bar">
        <div class="kan-cust-filter-left">
            <div class="kan-cust-search-box" style="position: relative;">
                <i class="bi bi-search kan-cust-search-icon"></i>
                <input type="text" id="billSearchInput" class="kan-cust-search-input" placeholder="Search by Bill No., Vendor, Invoice No..." autocomplete="off">
                <button type="button" id="billSearchClearBtn" class="kan-search-clear-btn" onclick="clearBillSearch()" title="Clear search" style="display: none;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Custom Dropdown: Status with Tick -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapBillStatus">
                <input type="hidden" id="filterBillStatus" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleBillFilterDropdown('ddWrapBillStatus', event)">
                    <span id="ddLabelBillStatus">All Status</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectBillFilterOption('Status', '', 'All Status', this, event)">
                        <span>All Status</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectBillFilterOption('Status', 'Paid', 'Paid', this, event)">
                        <span>Paid</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectBillFilterOption('Status', 'Partially Paid', 'Partially Paid', this, event)">
                        <span>Partially Paid</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectBillFilterOption('Status', 'Pending', 'Pending', this, event)">
                        <span>Pending</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                </div>
            </div>

            <!-- Custom Dropdown: Category with Tick -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapBillCategory">
                <input type="hidden" id="filterBillCategory" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleBillFilterDropdown('ddWrapBillCategory', event)">
                    <span id="ddLabelBillCategory">All Categories</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectBillFilterOption('Category', '', 'All Categories', this, event)">
                        <span>All Categories</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @foreach($uniqueCategories as $uc)
                        <div class="kan-filter-dropdown-item" onclick="selectBillFilterOption('Category', '{{ addslashes($uc) }}', '{{ addslashes($uc) }}', this, event)">
                            <span>{{ $uc }}</span>
                            <i class="bi bi-check2 kan-check-tick"></i>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Custom Dropdown: Vendor with Tick -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapBillVendor">
                <input type="hidden" id="filterBillVendor" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleBillFilterDropdown('ddWrapBillVendor', event)">
                    <span id="ddLabelBillVendor">All Vendors</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectBillFilterOption('Vendor', '', 'All Vendors', this, event)">
                        <span>All Vendors</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @foreach($uniqueVendors as $uv)
                        <div class="kan-filter-dropdown-item" onclick="selectBillFilterOption('Vendor', '{{ addslashes($uv) }}', '{{ addslashes($uv) }}', this, event)">
                            <span>{{ $uv }}</span>
                            <i class="bi bi-check2 kan-check-tick"></i>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Dynamic Date Picker Field -->
            <div class="kan-date-filter-box" id="billDateFilterBox" style="display: inline-flex; align-items: center; background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 8px; height: 32px; gap: 6px; box-sizing: border-box;">
                <i class="bi bi-calendar3" style="font-size: 11px; color: #64748B;"></i>
                <input type="date" id="filterBillDateInput" class="kan-filter-date-input" style="border: none; outline: none; background: transparent; font-size: 11px; font-weight: 500; color: #334155; cursor: pointer; padding: 0; font-family: inherit; width: 110px;" onchange="applyBillFilters(true)" title="Filter by date">
                <button type="button" id="clearBillDateBtn" onclick="clearBillDateInput()" style="display: none; border: none; background: transparent; color: #94A3B8; cursor: pointer; padding: 0; font-size: 13px; line-height: 1;" title="Clear date">&times;</button>
            </div>
        </div>

        <div class="kan-cust-filter-right">
            <button type="button" class="kan-cust-clear-btn" id="clearBillFiltersBtn" onclick="clearBillFilters()">
                <i class="bi bi-arrow-counterclockwise"></i> Clear Filters
            </button>
            <div class="kan-view-switcher">
                <button type="button" class="kan-view-toggle-btn active" title="Table View">
                    <i class="bi bi-list-ul"></i>
                </button>
                <button type="button" class="kan-view-toggle-btn" title="Grid View" onclick="showCompactToast('View Mode', 'Grid card view ready.', 'info')">
                    <i class="bi bi-grid"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- 4. BILL DATA TABLE CARD (Exact match to Customer Page structure) -->
    <div class="kan-cust-table-card">
        <div class="kan-cust-table-wrap">
            <table class="kan-cust-table" id="billsTable">
                <thead>
                    <tr>
                        <th style="width: 32px; min-width: 32px; max-width: 32px; text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox" id="selectAllBills" onchange="toggleAllBills(this)">
                        </th>
                        <th style="width: 105px; min-width: 100px;">Bill No.</th>
                        <th class="sortable" onclick="sortBillTable(2)" style="width: 95px; min-width: 90px;">Bill Date <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th class="sortable" onclick="sortBillTable(3)" style="min-width: 130px;">Vendor Name <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th style="width: 90px; min-width: 85px;">Invoice No.</th>
                        <th style="width: 105px; min-width: 100px;">Category</th>
                        <th class="sortable" onclick="sortBillTable(6)" style="width: 105px; min-width: 100px; text-align: left;">Bill Amount <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th style="width: 100px; min-width: 95px; text-align: left;">Paid Amount</th>
                        <th style="width: 95px; min-width: 90px; text-align: left;">Balance</th>
                        <th style="width: 95px; min-width: 90px;">Due Date</th>
                        <th style="width: 90px; min-width: 85px; text-align: center;">Status</th>
                        <th class="col-actions" style="width: 45px; min-width: 45px; max-width: 45px; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="billsTableBody">
                    @foreach($finalBills as $idx => $b)
                        @php
                            $pageNumber = intval(floor($idx / 8)) + 1;
                            $billDateFormatted = date('Y-m-d', strtotime($b['bill_date']));
                        @endphp
                        <tr class="bill-row"
                            data-page="{{ $pageNumber }}"
                            data-bill="{{ strtolower($b['bill_no']) }}"
                            data-vendor="{{ strtolower($b['vendor']) }}"
                            data-invoice="{{ strtolower($b['invoice_no']) }}"
                            data-category="{{ strtolower($b['category']) }}"
                            data-status="{{ strtolower($b['status']) }}"
                            data-date="{{ $billDateFormatted }}"
                            data-matched="1"
                            style="{{ $pageNumber == 1 ? '' : 'display: none;' }}">
                            <td style="text-align: center;">
                                <input type="checkbox" class="kan-cust-checkbox bill-row-chk">
                            </td>
                            <td>
                                <a href="javascript:void(0)" onclick="openBillForm('edit', {bill_no: '{{ $b['bill_no'] }}', vendor: '{{ addslashes($b['vendor']) }}', date: '{{ $b['bill_date'] }}', due_date: '{{ $b['due_date'] }}', invoice_no: '{{ $b['invoice_no'] }}', total: '{{ $b['amount'] }}'})" style="text-decoration: none;" title="Edit {{ $b['bill_no'] }}">
                                    <span class="kan-cust-code" style="color: #2563EB; font-weight: 700; cursor: pointer;">{{ $b['bill_no'] }}</span>
                                </a>
                            </td>
                            <td>
                                <span style="font-size: 11px; color: #475569; font-weight: 500;">{{ $b['bill_date'] }}</span>
                            </td>
                            <td>
                                <span class="kan-cust-name" style="font-weight: 600; color: #0F172A;">{{ $b['vendor'] }}</span>
                            </td>
                            <td>
                                <span style="font-family: monospace; color: #64748B;">{{ $b['invoice_no'] }}</span>
                            </td>
                            <td>
                                <span class="kan-group-badge group-corporate">{{ $b['category'] }}</span>
                            </td>
                            <td style="text-align: left;">
                                <span style="font-weight: 700; color: #0F172A;">{{ $b['amount'] }}</span>
                            </td>
                            <td style="text-align: left;">
                                <span style="font-weight: 600; color: #10B981;">{{ $b['paid'] }}</span>
                            </td>
                            <td style="text-align: left;">
                                <span style="font-weight: 600; color: {{ $b['balance'] === '₹ 0.00' ? '#64748B' : '#EF4444' }};">{{ $b['balance'] }}</span>
                            </td>
                            <td>
                                <span style="font-size: 11px; color: #64748B;">{{ $b['due_date'] }}</span>
                            </td>
                            <td style="text-align: center;">
                                <span class="kan-status-cell {{ $b['status'] === 'Paid' ? 'status-active' : ($b['status'] === 'Partially Paid' ? 'status-on-hold' : 'status-inactive') }}">
                                    <span class="kan-status-dot"></span> {{ $b['status'] }}
                                </span>
                            </td>
                            <td class="col-actions" style="text-align: center;">
                                <div class="kan-dropdown-wrap">
                                    <button type="button" class="kan-action-btn" onclick="toggleBillActionMenu(this, event)">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <div class="kan-dropdown-menu">
                                        <a href="javascript:void(0)" onclick="openBillForm('edit', {bill_no: '{{ $b['bill_no'] }}', vendor: '{{ addslashes($b['vendor']) }}', date: '{{ $b['bill_date'] }}', due_date: '{{ $b['due_date'] }}', invoice_no: '{{ $b['invoice_no'] }}', total: '{{ $b['amount'] }}'})" class="kan-dropdown-item">
                                            <i class="bi bi-eye"></i> View Bill
                                        </a>
                                        <a href="javascript:void(0)" onclick="openBillForm('edit', {bill_no: '{{ $b['bill_no'] }}', vendor: '{{ addslashes($b['vendor']) }}', date: '{{ $b['bill_date'] }}', due_date: '{{ $b['due_date'] }}', invoice_no: '{{ $b['invoice_no'] }}', total: '{{ $b['amount'] }}'})" class="kan-dropdown-item">
                                            <i class="bi bi-pencil-square"></i> Edit Bill
                                        </a>
                                        <a href="javascript:void(0)" class="kan-dropdown-item" onclick="showCompactToast('Download PDF', 'Generating PDF for {{ $b['bill_no'] }}...', 'info')">
                                            <i class="bi bi-file-earmark-pdf"></i> Download PDF
                                        </a>
                                        <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                                        <a href="javascript:void(0)" class="kan-dropdown-item danger" onclick="removeBillRow(this)">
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

        <!-- Table Footer / Dynamic Pagination -->
        <div class="kan-cust-table-footer">
            <div>
                Showing <span id="shownBillCount">1 to 8</span> of <strong>{{ count($finalBills) }} bills</strong>
            </div>
            <div class="kan-pagination">
                <button type="button" class="kan-page-btn" id="prevBillPageBtn" title="Previous"><i class="bi bi-chevron-left"></i></button>
                <div id="kanBillPageNumbers" style="display: inline-flex; align-items: center; gap: 4px;"></div>
                <button type="button" class="kan-page-btn" id="nextBillPageBtn" title="Next"><i class="bi bi-chevron-right"></i></button>

                <select class="kan-custom-select-source kan-pagination-select-source" id="billPageSizeSelect">
                    <option value="8" selected>8 / page</option>
                    <option value="15">15 / page</option>
                    <option value="25">25 / page</option>
                </select>
            </div>
        </div>
    </div>

    <!-- 5. 4 BOTTOM INSIGHT CARDS (Exact match to Customer Page) -->
    <div class="kan-cust-insights-grid" style="margin-bottom: 0 !important;">
        <!-- Bottom Card 1: Top Vendor -->
        <div class="kan-insight-card">
            <div class="kan-insight-header">
                <span style="color: #F59E0B; font-size: 13px;">★</span>
                <span>Top Vendor</span>
            </div>
            <div class="kan-insight-body">
                <div>
                    <div class="kan-insight-main-text">ABC Traders</div>
                    <div class="kan-insight-sub-text">₹ 42,50,000</div>
                </div>
                <div class="kan-insight-trophy" title="Top Vendor">🏆</div>
            </div>
        </div>

        <!-- Bottom Card 2: Average Bill Value -->
        <div class="kan-insight-card">
            <div class="kan-insight-header">
                <i class="bi bi-bar-chart-fill" style="color: #0284C7;"></i>
                <span>Average Bill Value</span>
            </div>
            <div class="kan-insight-body">
                <div class="kan-insight-main-text">
                    ₹ 28,400 <span class="trend-up" style="font-size: 11px; margin-left: 4px;"><i class="bi bi-arrow-up-short"></i> 5.2%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="billBtmSpark1" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#0EA5E9" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#0EA5E9" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#billBtmSpark1)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#0EA5E9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Bottom Card 3: On-Time Payment Rate -->
        <div class="kan-insight-card">
            <div class="kan-insight-header">
                <i class="bi bi-shield-check" style="color: #10B981;"></i>
                <span>On-Time Payment Rate</span>
            </div>
            <div class="kan-insight-body">
                <div class="kan-insight-main-text">
                    94.8% <span class="trend-up" style="font-size: 11px; margin-left: 4px;"><i class="bi bi-arrow-up-short"></i> 4.1%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="billBtmSpark2" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#22C55E" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#22C55E" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#billBtmSpark2)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#22C55E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Bottom Card 4: Procurement Upgrade Card -->
        <div class="kan-upgrade-insight-card">
            <div class="kan-upgrade-content">
                <div class="kan-upgrade-rocket">🚀</div>
                <div class="kan-upgrade-texts">
                    <h4>Streamline Procurement</h4>
                    <p>Upgrade to auto-reconcile purchase orders & 3-way vendor matching.</p>
                </div>
            </div>
            <a href="javascript:void(0)" class="kan-upgrade-action-btn">Upgrade Now &rarr;</a>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- BILL FORM VIEW (Instant 0ms Single-Page Transition) -->
<!-- ========================================================================= -->
<div class="kan-page-container kan-bill-form-page" id="billsFormView" style="display: none; width: 100%; max-width: 100%; box-sizing: border-box; padding: 0 4px 6px 4px; margin-bottom: 0;">
    <form id="kanBillForm" action="{{ route('purchase_order.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="showroom" value="{{ isset($warehouses) && count($warehouses) > 0 ? 'warehouse-' . $warehouses->first()->id : (isset($showrooms) && count($showrooms) > 0 ? 'showroom-' . $showrooms->first()->id : 'warehouse-1') }}">
        <input type="hidden" name="payment_method[]" value="due-00">
        <input type="hidden" name="amount[]" value="0">
        <input type="hidden" name="discount_type" value="%">
        <input type="hidden" name="shipping_charge" value="0">
        <input type="hidden" name="other_charge" value="0">
        <input type="hidden" name="cnf_agent" value="{{ isset($cnfs) && count($cnfs) > 0 ? $cnfs->first()->id : 1 }}">
        <input type="hidden" id="hiddenItemAmount" name="item_amount" value="152150.00">
        <input type="hidden" id="hiddenTotalQuantity" name="total_quantity" value="95">
        <input type="hidden" id="hiddenTotalDiscount" name="total_discount" value="5">
        <input type="hidden" id="hiddenTotalDiscountAmount" name="total_discount_amount" value="7607.50">
        <input type="hidden" id="hiddenTotalTax" name="total_tax" value="26017.66-0">
        <input type="hidden" id="hiddenTotalAmount" name="total_amount" value="170415.50">
        <input type="hidden" id="hiddenShippingAddress" name="shipping_address" value="Plot No. 12, MIDC Industrial Estate, Andheri (E), Mumbai - 400093, Maharashtra, India">
        <input type="hidden" id="hiddenRefNo" name="ref_no" value="BILL-01249">
        <input type="hidden" id="hiddenLcNo" name="lc_no" value="INV-78457">

        <!-- 1. TOP HEADER & BREADCRUMB -->
        <div class="kan-page-header-bar" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: nowrap; gap: 14px; margin-bottom: 14px;">
            <div class="kan-page-header-left" style="display: flex; align-items: center; gap: 10px;">
                <button type="button" class="kan-cust-back-btn" onclick="closeBillForm()" title="Back to Bills">
                    <i class="bi bi-arrow-left"></i>
                </button>
                <div>
                    <div class="kan-page-breadcrumbs">
                        <a href="{{ route('home') }}">Dashboard</a>
                        <i class="bi bi-chevron-right" style="font-size: 8px;"></i>
                        <a href="javascript:void(0)" onclick="closeBillForm()">Bills</a>
                        <i class="bi bi-chevron-right" style="font-size: 8px;"></i>
                        <span style="color: #0F172A; font-weight: 600;" id="billFormBreadcrumb">Create Bill</span>
                    </div>
                    <h1 class="kan-page-title" id="billFormTitle">Create Bill</h1>
                    <p class="kan-page-subtitle" id="billFormSubtitle">Add a new vendor bill for approval and payment processing</p>
                </div>
            </div>
            <div class="kan-page-header-actions" style="display: flex; align-items: center; gap: 8px; flex-shrink: 0;">
                <button type="button" class="kan-btn-outline-action" onclick="saveBillDraft()">
                    <i class="bi bi-save"></i> Save Draft
                </button>
                <button type="button" class="kan-btn-outline-action" onclick="closeBillForm()">
                    <i class="bi bi-x-lg"></i> Cancel
                </button>
                <button type="button" class="kan-btn-primary" id="billFormSubmitBtn" onclick="submitBillForm()" style="background: #2563EB; color: #FFFFFF; border: none; border-radius: 6px; padding: 7px 18px; font-weight: 600; font-size: 12px; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; box-shadow: 0 1px 2px rgba(37,99,235,0.2);">
                    <i class="bi bi-send"></i> Submit Bill &rarr;
                </button>
            </div>
        </div>

        <!-- 2. CREATE BILL GRID -->
        <div class="kan-bill-form-grid" style="display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 8px; align-items: stretch; width: 100%; box-sizing: border-box;">
            <!-- LEFT COLUMN: Primary Bill Information & Line Items -->
            <div class="kan-bill-form-col" style="min-width: 0; display: flex; flex-direction: column; gap: 8px;">
                <!-- Card 1: Bill Information -->
                <div class="kan-card" style="padding: 8px 12px !important; margin-bottom: 0 !important; overflow: visible !important; position: relative !important;">
                    <div class="kan-card-header" style="margin-bottom: 4px;">
                        <h4 class="kan-card-title"><i class="bi bi-file-earmark-text" style="color: #2563EB;"></i> Bill Information</h4>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px 10px;">
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Bill No. <span class="required">*</span></label>
                            <input type="text" class="kan-input" name="bill_no" id="billNoInput" value="BILL-01249" readonly style="background: #F8FAFC; color: #475569; font-weight: 600; height: 28px; font-size: 10.5px;">
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Bill Date <span class="required">*</span></label>
                            <div class="kan-date-picker-wrap" onclick="openNativeDatePicker('billDateInput')" style="cursor: pointer;">
                                <div>
                                    <i class="bi bi-calendar3" style="color: #64748B; font-size: 11px;"></i>
                                    <span id="billDateDisplay" style="font-size: 10px; color: #0F172A; font-weight: 500;">28 Nov 2026</span>
                                </div>
                                <input type="date" id="billDateInput" value="2026-11-28" onchange="onBillModalDateChange(this, 'billDateDisplay', 'billDate')" onclick="openNativeDatePicker('billDateInput')" style="cursor: pointer;">
                                <input type="hidden" name="date" id="billDate" value="28 Nov 2026">
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Due Date <span class="required">*</span></label>
                            <div class="kan-date-picker-wrap" onclick="openNativeDatePicker('billDueDateInput')" style="cursor: pointer;">
                                <div>
                                    <i class="bi bi-calendar3" style="color: #64748B; font-size: 11px;"></i>
                                    <span id="billDueDateDisplay" style="font-size: 10px; color: #0F172A; font-weight: 500;">28 Dec 2026</span>
                                </div>
                                <input type="date" id="billDueDateInput" value="2026-12-28" onchange="onBillModalDateChange(this, 'billDueDateDisplay', 'billDueDate')" onclick="openNativeDatePicker('billDueDateInput')" style="cursor: pointer;">
                                <input type="hidden" name="due_date" id="billDueDate" value="28 Dec 2026">
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Invoice No. <span class="required">*</span></label>
                            <input type="text" class="kan-input" name="invoice_no" id="billInvoiceNo" value="INV-78457" required style="height: 28px; font-size: 10.5px;" oninput="syncBillSummary()">
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Invoice Date <span class="required">*</span></label>
                            <div class="kan-date-picker-wrap" onclick="openNativeDatePicker('billInvoiceDateInput')" style="cursor: pointer;">
                                <div>
                                    <i class="bi bi-calendar3" style="color: #64748B; font-size: 11px;"></i>
                                    <span id="billInvoiceDateDisplay" style="font-size: 10px; color: #0F172A; font-weight: 500;">27 Nov 2026</span>
                                </div>
                                <input type="date" id="billInvoiceDateInput" value="2026-11-27" onchange="onBillModalDateChange(this, 'billInvoiceDateDisplay', 'billInvoiceDate')" onclick="openNativeDatePicker('billInvoiceDateInput')" style="cursor: pointer;">
                                <input type="hidden" name="invoice_date" id="billInvoiceDate" value="27 Nov 2026">
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Category <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="category" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="Raw Materials" selected>Raw Materials</option>
                                    <option value="Consumables">Consumables</option>
                                    <option value="Capital Goods">Capital Goods</option>
                                    <option value="Machinery">Machinery</option>
                                    <option value="Industrial Goods">Industrial Goods</option>
                                    <option value="Electronics">Electronics</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Currency <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="currency" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="INR" selected>INR (₹)</option>
                                    <option value="USD">USD ($)</option>
                                    <option value="EUR">EUR (€)</option>
                                    <option value="GBP">GBP (£)</option>
                                    <option value="AED">AED (د.إ)</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Status <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="status" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="Draft" selected>Draft</option>
                                    <option value="Approved">Approved</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Vendor Details -->
                <div class="kan-card" style="padding: 8px 12px !important; margin-bottom: 0 !important; overflow: visible !important; position: relative !important;">
                    <div class="kan-card-header" style="margin-bottom: 4px;">
                        <h4 class="kan-card-title"><i class="bi bi-person-badge" style="color: #2563EB;"></i> Vendor Details</h4>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px 10px; margin-bottom: 8px;">
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Vendor Name <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="supplier_id" id="billVendorSelect" onchange="onVendorChange(this)" required style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    @if(isset($suppliers) && count($suppliers) > 0)
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}" {{ $loop->first ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                        @endforeach
                                    @else
                                        <option value="1" selected>ABC Traders</option>
                                        <option value="2">Global Supplies Co.</option>
                                        <option value="3">Metro Traders</option>
                                        <option value="4">Reliance Traders</option>
                                        <option value="5">Sunrise Retail Pvt. Ltd.</option>
                                        <option value="6">Delta Corporation</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">GSTIN <span class="required">*</span></label>
                            <input type="text" class="kan-input" name="vendor_gstin" id="billVendorGstin" value="27AABCA1234F1Z5" style="height: 28px; font-size: 10.5px; padding: 0 6px;">
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Contact Person</label>
                            <input type="text" class="kan-input" name="vendor_contact" id="billVendorContact" value="Rajesh Mehta" style="height: 28px; font-size: 10.5px; padding: 0 6px;">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px 10px; margin-bottom: 8px;">
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Email</label>
                            <div class="kan-input-with-icon left">
                                <i class="bi bi-envelope icon" style="left: 8px; font-size: 11px;"></i>
                                <input type="email" class="kan-input" name="vendor_email" id="billVendorEmail" value="rajesh@abctraders.in" style="height: 28px; font-size: 10px; padding-left: 28px !important;">
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Phone</label>
                            <div class="kan-input-with-icon left">
                                <i class="bi bi-telephone icon" style="left: 8px; font-size: 11px;"></i>
                                <input type="text" class="kan-input" name="vendor_phone" id="billVendorPhone" value="+91 98200 12345" style="height: 28px; font-size: 10px; padding-left: 28px !important;">
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Payment Terms <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="payment_terms" id="billPaymentTerms" onchange="syncBillSummary()" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="Net 30 Days" selected>Net 30 Days</option>
                                    <option value="Net 15 Days">Net 15 Days</option>
                                    <option value="Net 45 Days">Net 45 Days</option>
                                    <option value="Net 60 Days">Net 60 Days</option>
                                    <option value="Immediate">Due on Receipt</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="kan-form-group">
                        <label class="kan-label" style="font-size: 10.5px;">Address</label>
                        <div class="kan-input-with-icon left">
                            <i class="bi bi-geo-alt icon" style="left: 8px; font-size: 11px;"></i>
                            <input type="text" class="kan-input" name="vendor_address" id="billVendorAddress" value="Plot No. 12, MIDC Industrial Estate, Andheri (E), Mumbai - 400093, Maharashtra, India" style="height: 28px; font-size: 10px; padding-left: 28px !important;">
                        </div>
                    </div>
                </div>

                <!-- Card 3: Line Items -->
                <div class="kan-card" style="padding: 8px 12px !important; margin-bottom: 0 !important; overflow: visible !important; position: relative !important;">
                    <div class="kan-card-header" style="margin-bottom: 4px;">
                        <h4 class="kan-card-title"><i class="bi bi-box-seam" style="color: #2563EB;"></i> Line Items</h4>
                    </div>
                    <div style="overflow-x: auto; width: 100%;">
                        <table class="kan-compact-table" id="billLineItemsTable">
                            <thead>
                                <tr>
                                    <th style="width: 26px; text-align: center;">#</th>
                                    <th>Item / Description <span class="required">*</span></th>
                                    <th style="width: 50px; text-align: center;">Qty <span class="required">*</span></th>
                                    <th style="width: 76px; text-align: right;">Unit Price (₹)</th>
                                    <th style="width: 56px; text-align: center;">Tax %</th>
                                    <th style="width: 78px; text-align: right;">Amount (₹)</th>
                                    <th style="width: 48px; text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="text-align: center;">1</td>
                                    <td>
                                        <input type="hidden" name="product_id[]" value="1">
                                        <div style="font-weight: 600; color: #0F172A; font-size: 11px; line-height: 1.2;">MS Steel Sheets (3mm)</div>
                                        <div style="font-size: 9.5px; color: #64748B; line-height: 1.2;">Mild Steel Sheets, 3mm, 8ft x 4ft</div>
                                    </td>
                                    <td style="text-align: center;"><input type="number" name="product_quantity[]" class="kan-input item-qty" value="50" style="text-align: center; height: 24px; width: 44px; font-size: 10.5px; padding: 0 2px;" oninput="calcBillTotals()"></td>
                                    <td style="text-align: right;"><input type="text" name="product_price[]" class="kan-input item-price" value="2,400.00" style="text-align: right; height: 24px; width: 68px; font-size: 10.5px; padding: 0 4px;" oninput="calcBillTotals()"><input type="hidden" name="product_selling_price[]" value="2400.00"><input type="hidden" name="product_discount[]" value="0"></td>
                                    <td style="text-align: center;">
                                        <div class="kan-clean-select-wrap has-custom-select sm" style="width: 62px !important; height: 24px !important; overflow: visible !important; position: relative !important; border-radius: 4px !important;">
                                            <select name="product_tax[]" class="kan-clean-select kan-custom-select-source item-tax" style="height: 24px !important; line-height: 22px !important; font-size: 10px !important; width: 62px !important;" onchange="calcBillTotals()">
                                                <option value="18" selected>18%</option>
                                                <option value="12">12%</option>
                                                <option value="5">5%</option>
                                                <option value="0">0%</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td style="text-align: right; font-weight: 600; color: #0F172A; font-size: 11px;" class="item-amount">1,20,000.00</td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <button type="button" class="kan-table-icon-btn edit" style="width: 20px; height: 20px; color: #2563EB;" onclick="editLineItem(this)"><i class="bi bi-pencil" style="font-size: 10px;"></i></button>
                                        <button type="button" class="kan-table-icon-btn delete" style="width: 20px; height: 20px; color: #EF4444;" onclick="deleteLineItem(this)"><i class="bi bi-trash" style="font-size: 10px;"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">2</td>
                                    <td>
                                        <input type="hidden" name="product_id[]" value="2">
                                        <div style="font-weight: 600; color: #0F172A; font-size: 11px; line-height: 1.2;">Industrial Bolts (M10)</div>
                                        <div style="font-size: 9.5px; color: #64748B; line-height: 1.2;">Hex Head Bolts, M10 x 50mm, Box of 100</div>
                                    </td>
                                    <td style="text-align: center;"><input type="number" name="product_quantity[]" class="kan-input item-qty" value="10" style="text-align: center; height: 24px; width: 44px; font-size: 10.5px; padding: 0 2px;" oninput="calcBillTotals()"></td>
                                    <td style="text-align: right;"><input type="text" name="product_price[]" class="kan-input item-price" value="850.00" style="text-align: right; height: 24px; width: 68px; font-size: 10.5px; padding: 0 4px;" oninput="calcBillTotals()"><input type="hidden" name="product_selling_price[]" value="850.00"><input type="hidden" name="product_discount[]" value="0"></td>
                                    <td style="text-align: center;">
                                        <div class="kan-clean-select-wrap has-custom-select sm" style="width: 62px !important; height: 24px !important; overflow: visible !important; position: relative !important; border-radius: 4px !important;">
                                            <select name="product_tax[]" class="kan-clean-select kan-custom-select-source item-tax" style="height: 24px !important; line-height: 22px !important; font-size: 10px !important; width: 62px !important;" onchange="calcBillTotals()">
                                                <option value="18" selected>18%</option>
                                                <option value="12">12%</option>
                                                <option value="5">5%</option>
                                                <option value="0">0%</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td style="text-align: right; font-weight: 600; color: #0F172A; font-size: 11px;" class="item-amount">8,500.00</td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <button type="button" class="kan-table-icon-btn edit" style="width: 20px; height: 20px; color: #2563EB;" onclick="editLineItem(this)"><i class="bi bi-pencil" style="font-size: 10px;"></i></button>
                                        <button type="button" class="kan-table-icon-btn delete" style="width: 20px; height: 20px; color: #EF4444;" onclick="deleteLineItem(this)"><i class="bi bi-trash" style="font-size: 10px;"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">3</td>
                                    <td>
                                        <input type="hidden" name="product_id[]" value="3">
                                        <div style="font-weight: 600; color: #0F172A; font-size: 11px; line-height: 1.2;">Cutting Discs (7 inch)</div>
                                        <div style="font-size: 9.5px; color: #64748B; line-height: 1.2;">Abrasive Cutting Disc, 7", Pack of 10</div>
                                    </td>
                                    <td style="text-align: center;"><input type="number" name="product_quantity[]" class="kan-input item-qty" value="20" style="text-align: center; height: 24px; width: 44px; font-size: 10.5px; padding: 0 2px;" oninput="calcBillTotals()"></td>
                                    <td style="text-align: right;"><input type="text" name="product_price[]" class="kan-input item-price" value="320.00" style="text-align: right; height: 24px; width: 68px; font-size: 10.5px; padding: 0 4px;" oninput="calcBillTotals()"><input type="hidden" name="product_selling_price[]" value="320.00"><input type="hidden" name="product_discount[]" value="0"></td>
                                    <td style="text-align: center;">
                                        <div class="kan-clean-select-wrap has-custom-select sm" style="width: 62px !important; height: 24px !important; overflow: visible !important; position: relative !important; border-radius: 4px !important;">
                                            <select name="product_tax[]" class="kan-clean-select kan-custom-select-source item-tax" style="height: 24px !important; line-height: 22px !important; font-size: 10px !important; width: 62px !important;" onchange="calcBillTotals()">
                                                <option value="18" selected>18%</option>
                                                <option value="12">12%</option>
                                                <option value="5">5%</option>
                                                <option value="0">0%</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td style="text-align: right; font-weight: 600; color: #0F172A; font-size: 11px;" class="item-amount">6,400.00</td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <button type="button" class="kan-table-icon-btn edit" style="width: 20px; height: 20px; color: #2563EB;" onclick="editLineItem(this)"><i class="bi bi-pencil" style="font-size: 10px;"></i></button>
                                        <button type="button" class="kan-table-icon-btn delete" style="width: 20px; height: 20px; color: #EF4444;" onclick="deleteLineItem(this)"><i class="bi bi-trash" style="font-size: 10px;"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="text-align: center;">4</td>
                                    <td>
                                        <input type="hidden" name="product_id[]" value="4">
                                        <div style="font-weight: 600; color: #0F172A; font-size: 11px; line-height: 1.2;">Welding Electrodes (E7018)</div>
                                        <div style="font-size: 9.5px; color: #64748B; line-height: 1.2;">E7018, 3.2mm, 5kg Pack</div>
                                    </td>
                                    <td style="text-align: center;"><input type="number" name="product_quantity[]" class="kan-input item-qty" value="15" style="text-align: center; height: 24px; width: 44px; font-size: 10.5px; padding: 0 2px;" oninput="calcBillTotals()"></td>
                                    <td style="text-align: right;"><input type="text" name="product_price[]" class="kan-input item-price" value="1,150.00" style="text-align: right; height: 24px; width: 68px; font-size: 10.5px; padding: 0 4px;" oninput="calcBillTotals()"><input type="hidden" name="product_selling_price[]" value="1150.00"><input type="hidden" name="product_discount[]" value="0"></td>
                                    <td style="text-align: center;">
                                        <div class="kan-clean-select-wrap has-custom-select sm" style="width: 62px !important; height: 24px !important; overflow: visible !important; position: relative !important; border-radius: 4px !important;">
                                            <select name="product_tax[]" class="kan-clean-select kan-custom-select-source item-tax" style="height: 24px !important; line-height: 22px !important; font-size: 10px !important; width: 62px !important;" onchange="calcBillTotals()">
                                                <option value="18" selected>18%</option>
                                                <option value="12">12%</option>
                                                <option value="5">5%</option>
                                                <option value="0">0%</option>
                                            </select>
                                        </div>
                                    </td>
                                    <td style="text-align: right; font-weight: 600; color: #0F172A; font-size: 11px;" class="item-amount">17,250.00</td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <button type="button" class="kan-table-icon-btn edit" style="width: 20px; height: 20px; color: #2563EB;" onclick="editLineItem(this)"><i class="bi bi-pencil" style="font-size: 10px;"></i></button>
                                        <button type="button" class="kan-table-icon-btn delete" style="width: 20px; height: 20px; color: #EF4444;" onclick="deleteLineItem(this)"><i class="bi bi-trash" style="font-size: 10px;"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div style="padding: 8px 4px 2px 4px;">
                        <button type="button" class="kan-btn-link" style="color: #2563EB; font-weight: 600; font-size: 11px; background: none; border: none; padding: 0; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" onclick="addBillLineItem()">
                            <i class="bi bi-plus-lg"></i> Add Line Item
                        </button>
                    </div>
                </div>

                <!-- Card 4: Additional Details -->
                <div class="kan-card" style="padding: 8px 12px !important; margin-bottom: 0 !important; overflow: visible !important; position: relative !important; flex: 1 1 auto; display: flex; flex-direction: column; justify-content: space-between;">
                    <div class="kan-card-header" style="margin-bottom: 4px;">
                        <h4 class="kan-card-title"><i class="bi bi-info-circle" style="color: #2563EB;"></i> Additional Details</h4>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px 10px; margin-bottom: 8px;">
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Cost Center <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="cost_center" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="Manufacturing" selected>Manufacturing</option>
                                    <option value="Operations">Operations</option>
                                    <option value="Administration">Administration</option>
                                    <option value="R&D">R&D</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Department <span class="required">*</span></label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="department" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="Production" selected>Production</option>
                                    <option value="Procurement">Procurement</option>
                                    <option value="Quality Assurance">Quality Assurance</option>
                                    <option value="Maintenance">Maintenance</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Project</label>
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="width: 100% !important; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important;">
                                <select class="kan-clean-select kan-custom-select-source" name="project" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="Plant Expansion - Phase 2" selected>Plant Expansion - Phase 2</option>
                                    <option value="Facility Upgrade 2026">Facility Upgrade 2026</option>
                                    <option value="General Inventory">General Inventory</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px 10px; margin-bottom: 8px;">
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Notes / Remarks</label>
                            <textarea class="kan-textarea" name="notes" rows="2" style="height: 48px; font-size: 10px; padding: 4px;" oninput="updateCharCounter(this, 'notesCounter', 500)">Material for ongoing production requirements as per PO PO-00987.</textarea>
                            <div style="text-align: right; font-size: 9px; color: #94A3B8; margin-top: 1px;" id="notesCounter">58 / 500</div>
                        </div>
                        <div class="kan-form-group">
                            <label class="kan-label" style="font-size: 10.5px;">Internal Comments</label>
                            <textarea class="kan-textarea" name="internal_comments" rows="2" style="height: 48px; font-size: 10px; padding: 4px;" oninput="updateCharCounter(this, 'commentsCounter', 500)">Urgent processing requested. Material required by first week of December.</textarea>
                            <div style="text-align: right; font-size: 9px; color: #94A3B8; margin-top: 1px;" id="commentsCounter">74 / 500</div>
                        </div>
                    </div>
                    <div class="kan-form-group">
                        <label class="kan-label" style="font-size: 10.5px;">Approval Workflow <span class="required">*</span></label>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div class="kan-clean-select-wrap has-custom-select h-28" style="flex: 1; height: 28px !important; overflow: visible !important; border-radius: 6px !important; position: relative !important; z-index: 50;">
                                <select class="kan-clean-select kan-custom-select-source" name="approval_workflow" style="height: 28px !important; line-height: 26px !important; font-size: 10.5px !important; width: 100% !important;">
                                    <option value="1" selected>Purchase Bill Approval (Manager &rarr; Finance &rarr; Accounts)</option>
                                    <option value="2">Fast-track Direct Approval (&lt; ₹ 50,000)</option>
                                    <option value="3">Executive Director Approval (&gt; ₹ 5,00,000)</option>
                                </select>
                            </div>
                            <i class="bi bi-info-circle" style="color: #64748B; font-size: 13px; cursor: pointer;" title="Configured approval hierarchy based on bill value"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Bill Summary, Tax & Totals, Checklist, Attachments (Fixed 340px Width) -->
            <div class="kan-bill-sidebar-form-col" style="width: 340px; flex-shrink: 0; display: flex; flex-direction: column; gap: 8px;">
                <!-- Widget 1: Bill Summary -->
                <div class="kan-card" style="margin-bottom: 0 !important; padding: 8px 12px !important; overflow: visible !important; position: relative !important;">
                    <div class="kan-card-header" style="margin-bottom: 4px;">
                        <h4 class="kan-card-title"><i class="bi bi-receipt" style="color: #2563EB;"></i> Bill Summary</h4>
                    </div>
                    <div class="kan-totals-table" style="font-size: 10.5px;">
                        <div class="kan-totals-row">
                            <span class="label"><i class="bi bi-person" style="margin-right: 4px;"></i> Vendor</span>
                            <span class="value" id="sideBillVendor">ABC Traders</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label"><i class="bi bi-currency-rupee" style="margin-right: 4px;"></i> Total Bill Value</span>
                            <span class="value" id="sideBillTotalValue" style="color: #0F172A; font-weight: 700;">₹ 1,70,415.50</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label"><i class="bi bi-calendar-event" style="margin-right: 4px;"></i> Due Date</span>
                            <span class="value" id="sideBillDueDate">28 Dec 2026</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label"><i class="bi bi-credit-card" style="margin-right: 4px;"></i> Payment Terms</span>
                            <span class="value" id="sideBillTerms">Net 30 Days</span>
                        </div>
                        <div class="kan-totals-row" style="border: none;">
                            <span class="label"><i class="bi bi-shield-check" style="margin-right: 4px;"></i> Approval Status</span>
                            <span class="value"><span class="kan-compact-badge status-partially" style="font-size: 9.5px; padding: 2px 7px;">Pending Approval</span></span>
                        </div>
                    </div>
                </div>

                <!-- Widget 2: Tax & Totals Breakdown -->
                <div class="kan-card" style="margin-bottom: 0 !important; padding: 8px 12px !important; overflow: visible !important; position: relative !important;">
                    <div class="kan-card-header" style="margin-bottom: 4px;">
                        <h4 class="kan-card-title"><i class="bi bi-calculator" style="color: #2563EB;"></i> Tax &amp; Totals</h4>
                    </div>
                    <div class="kan-totals-table" style="font-size: 10.5px;">
                        <div class="kan-totals-row">
                            <span class="label">Subtotal</span>
                            <span class="value" id="calcSubtotal">₹ 1,52,150.00</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label">
                                Discount
                                <input type="number" step="0.01" class="kan-input" id="billDiscountRate" value="5.00" style="width: 40px; height: 20px; padding: 0 2px; font-size: 10px; text-align: center; border: 1px solid #CBD5E1; border-radius: 4px;" oninput="calcBillTotals()">
                                %
                            </span>
                            <span class="value" id="calcDiscountAmount" style="color: #EF4444;">- ₹ 7,607.50</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label" style="font-weight: 600; color: #334155;">Taxable Amount</span>
                            <span class="value" id="calcTaxable" style="font-weight: 600; color: #0F172A;">₹ 1,44,542.50</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label">CGST (9%)</span>
                            <span class="value" id="calcCgst">₹ 13,008.83</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label">SGST (9%)</span>
                            <span class="value" id="calcSgst">₹ 13,008.83</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label">IGST (0%)</span>
                            <span class="value" id="calcIgst">₹ 0.00</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label">TDS (0.10%)</span>
                            <span class="value" id="calcTds" style="color: #EF4444;">- ₹ 144.54</span>
                        </div>
                        <div class="kan-totals-row">
                            <span class="label">Round Off <i class="bi bi-info-circle" style="font-size: 9.5px; color: #94A3B8;"></i></span>
                            <span class="value" id="calcRoundOff">- ₹ 0.12</span>
                        </div>
                    </div>

                    <!-- Grand Total Banner -->
                    <div class="kan-grand-total-banner" style="padding: 7px 12px; font-size: 11.5px; margin-top: 6px;">
                        <span>Grand Total</span>
                        <span id="calcGrandTotal">₹ 1,70,415.50</span>
                    </div>

                    <div class="kan-totals-table" style="margin-top: 6px; font-size: 10.5px;">
                        <div class="kan-totals-row">
                            <span class="label">Paid Amount</span>
                            <span class="value" style="color: #64748B;">₹ 0.00</span>
                        </div>
                        <div class="kan-totals-row" style="border: none;">
                            <span class="label" style="font-weight: 600; color: #0F172A;">Balance Amount</span>
                            <span class="value" id="calcBalance" style="font-weight: 700; color: #0F172A;">₹ 1,70,415.50</span>
                        </div>
                    </div>
                </div>

                <!-- Widget 3: Checklist -->
                <div class="kan-card" style="margin-bottom: 0 !important; padding: 7px 12px !important; overflow: visible !important; position: relative !important;">
                    <div class="kan-card-header" style="margin-bottom: 3px;">
                        <h4 class="kan-card-title"><i class="bi bi-check2-square" style="color: #2563EB;"></i> Checklist</h4>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <div style="display: flex; align-items: center; gap: 6px; font-size: 10.5px; color: #0F172A;">
                            <i class="bi bi-check-circle-fill" style="color: #10B981; font-size: 12px;"></i>
                            <span>Mandatory fields completed</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 6px; font-size: 10.5px; color: #0F172A;">
                            <i class="bi bi-check-circle-fill" style="color: #10B981; font-size: 12px;"></i>
                            <span>GST details verified (<span id="checkGstin">27AABCA1234F1Z5</span>)</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 6px; font-size: 10.5px; color: #0F172A;">
                            <i class="bi bi-check-circle-fill" style="color: #10B981; font-size: 12px;"></i>
                            <span>Attachment added (1 file, 2.4 MB)</span>
                        </div>
                    </div>
                </div>

                <!-- Widget 4: Attachments -->
                <div class="kan-card" style="margin-bottom: 0 !important; padding: 7px 12px !important; overflow: visible !important; position: relative !important; flex: 1 1 auto; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div class="kan-card-header" style="margin-bottom: 3px;">
                            <h4 class="kan-card-title"><i class="bi bi-paperclip" style="color: #2563EB;"></i> Attachments</h4>
                        </div>
                        <p style="font-size: 9.5px; color: #64748B; margin-bottom: 4px;">Upload invoice and supporting documents</p>

                        <div class="kan-upload-zone" style="padding: 6px 8px; margin-bottom: 5px; cursor: pointer;" onclick="document.getElementById('billFileInput').click()">
                            <i class="bi bi-cloud-arrow-up kan-upload-icon" style="font-size: 16px;"></i>
                            <div class="kan-upload-title" style="font-size: 10.5px;">Drag &amp; drop files here or <span class="browse">browse</span></div>
                            <div class="kan-upload-subtext" style="font-size: 9px;">PDF, JPG, PNG, XLSX (Max 10 MB)</div>
                            <input type="file" id="billFileInput" name="documents[]" style="display: none;" onchange="handleBillFileUpload(this)">
                        </div>
                    </div>

                    <div class="kan-doc-row" style="padding: 5px 8px; border: 1px solid #E2E8F0; border-radius: 6px; background: #FFFFFF; display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 6px; min-width: 0;">
                            <i class="bi bi-file-earmark-pdf" style="font-size: 16px; color: #EF4444;"></i>
                            <div style="min-width: 0;">
                                <div style="font-size: 10px; font-weight: 600; color: #0F172A; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" id="sideBillInvoicePdf">INV-78457_ABC_Traders.pdf</div>
                                <div style="font-size: 8.5px; color: #94A3B8;">2.4 MB • 28 Nov 2026, 04:18 PM</div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 4px;">
                            <button type="button" class="kan-table-icon-btn download" style="width: 20px; height: 20px;" onclick="showCompactToast('Download', 'Downloading invoice attachment...', 'info')"><i class="bi bi-download" style="font-size: 10px;"></i></button>
                            <button type="button" class="kan-table-icon-btn delete" style="width: 20px; height: 20px;" onclick="this.closest('.kan-doc-row').remove(); showCompactToast('Attachment', 'Attachment removed.', 'info')"><i class="bi bi-trash" style="font-size: 10px;"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
var currentBillPage = 1;
var billPageSize = 8;
var totalMatchedBills = 0;
var totalBillPages = 1;

function initBillCustomSelects() {
    document.querySelectorAll('.kan-custom-select-source').forEach(function(sel) {
        if (sel.nextElementSibling && sel.nextElementSibling.classList.contains('kan-select-wrap')) {
            return;
        }
        sel.style.setProperty('display', 'none', 'important');

        var isPagination = sel.classList.contains('kan-pagination-select-source');
        var wrap = document.createElement('div');
        wrap.className = 'kan-select-wrap' + (isPagination ? ' kan-pagination-select-wrap' : '');

        var selectedOpt = sel.options[sel.selectedIndex] || sel.options[0];
        var selectedText = selectedOpt ? selectedOpt.text : 'Select...';

        var btn = document.createElement('div');
        btn.className = 'kan-select-btn';
        btn.innerHTML = `<span class="kan-select-btn-text" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${selectedText}</span><i class="bi bi-chevron-down kan-select-arrow" style="font-size: 9px; color: #64748B; margin-left: 4px;"></i>`;

        var menu = document.createElement('div');
        menu.className = 'kan-select-menu';

        Array.from(sel.options).forEach(function(opt) {
            var isSelected = (opt.value == sel.value);
            var optDiv = document.createElement('div');
            optDiv.className = 'kan-select-option' + (isSelected ? ' selected' : '');
            optDiv.setAttribute('data-val', opt.value);
            optDiv.innerHTML = `<span>${opt.text}</span><i class="bi bi-check2 kan-opt-check"></i>`;

            optDiv.addEventListener('click', function(e) {
                e.stopPropagation();
                sel.value = opt.value;
                sel.dispatchEvent(new Event('change', { bubbles: true }));

                btn.querySelector('.kan-select-btn-text').innerText = opt.text;
                menu.querySelectorAll('.kan-select-option').forEach(o => o.classList.remove('selected'));
                optDiv.classList.add('selected');

                menu.classList.remove('open');
                menu.classList.remove('dropup');
                wrap.classList.remove('dropup');
                wrap.classList.remove('is-elevated');
                btn.classList.remove('is-open');
            });

            menu.appendChild(optDiv);
        });

        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            var wasOpen = menu.classList.contains('open');
            document.querySelectorAll('.kan-select-menu.open').forEach(m => {
                m.classList.remove('open');
                m.classList.remove('dropup');
            });
            document.querySelectorAll('.kan-select-btn.is-open').forEach(b => b.classList.remove('is-open'));
            document.querySelectorAll('.kan-select-wrap.is-elevated').forEach(w => {
                w.classList.remove('is-elevated');
                w.classList.remove('dropup');
            });

            if (!wasOpen) {
                var rect = btn.getBoundingClientRect();
                var spaceBelow = window.innerHeight - rect.bottom;
                var spaceAbove = rect.top;
                if (spaceBelow < 220 && spaceAbove > spaceBelow) {
                    menu.classList.add('dropup');
                    wrap.classList.add('dropup');
                } else {
                    menu.classList.remove('dropup');
                    wrap.classList.remove('dropup');
                }
                wrap.classList.add('is-elevated');
                menu.classList.add('open');
                btn.classList.add('is-open');
            }
        });

        wrap.appendChild(btn);
        wrap.appendChild(menu);
        sel.parentNode.insertBefore(wrap, sel.nextSibling);
    });
}

function toggleBillFilterDropdown(wrapId, event) {
    var wrap = document.getElementById(wrapId);
    if (!wrap) return;
    var isOpen = wrap.classList.contains('open');
    document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(w => {
        w.classList.remove('open');
        w.classList.remove('dropup');
    });
    if (!isOpen) {
        var rect = wrap.getBoundingClientRect();
        var spaceBelow = window.innerHeight - rect.bottom;
        var spaceAbove = rect.top;
        if (spaceBelow < 220 && spaceAbove > spaceBelow) {
            wrap.classList.add('dropup');
        } else {
            wrap.classList.remove('dropup');
        }
        wrap.classList.add('open');
    }
}

function selectBillFilterOption(type, value, label, element, event) {
    var ev = event || window.event;
    if (ev) {
        if (typeof ev.stopPropagation === 'function') ev.stopPropagation();
        if (typeof ev.preventDefault === 'function') ev.preventDefault();
    }
    var hidden = document.getElementById('filterBill' + type);
    if (hidden) hidden.value = value;
    var labelEl = document.getElementById('ddLabelBill' + type);
    if (labelEl) labelEl.innerText = label;

    var menu = element.closest('.kan-filter-dropdown-menu');
    if (menu) {
        menu.querySelectorAll('.kan-filter-dropdown-item').forEach(i => i.classList.remove('selected'));
        element.classList.add('selected');
    }
    var wrap = element.closest('.kan-filter-dropdown-wrap');
    if (wrap) wrap.classList.remove('open');

    applyBillFilters(true);
}

var activeBillWrap = null;
var activeBillMenu = null;

function onBillActionMenuScroll(e) {
    if (e.target && e.target.closest && e.target.closest('.kan-dropdown-menu')) return;
    closeAllBillActionMenus();
}

function closeAllBillActionMenus() {
    if (!activeBillWrap || !activeBillMenu) return;
    window.removeEventListener('scroll', onBillActionMenuScroll, true);
    activeBillWrap.classList.remove('open');
    activeBillWrap.classList.remove('dropup');
    
    // Put menu back inside wrap
    activeBillWrap.appendChild(activeBillMenu);
    activeBillMenu.style.display = 'none';
    activeBillMenu.style.removeProperty('position');
    activeBillMenu.style.removeProperty('top');
    activeBillMenu.style.removeProperty('left');
    activeBillMenu.style.removeProperty('right');
    activeBillMenu.style.removeProperty('bottom');
    activeBillMenu.style.removeProperty('z-index');

    activeBillWrap = null;
    activeBillMenu = null;
}

function toggleBillActionMenu(btn, e) {
    if (e) {
        e.stopPropagation();
        e.preventDefault();
    }
    var wrap = btn.closest('.kan-dropdown-wrap');
    if (!wrap) return;
    var menu = wrap.querySelector('.kan-dropdown-menu') || activeBillMenu;
    if (!menu) return;

    var wasOpen = wrap.classList.contains('open');
    closeAllBillActionMenus();

    if (!wasOpen) {
        activeBillWrap = wrap;
        activeBillMenu = menu;
        wrap.classList.add('open');

        // Move to document.body so NO table row, sticky column or container can clip it or paint over it
        document.body.appendChild(menu);
        menu.style.setProperty('display', 'flex', 'important');
        menu.style.setProperty('position', 'fixed', 'important');
        menu.style.setProperty('z-index', '99999999', 'important');
        menu.style.setProperty('flex-direction', 'column', 'important');

        var rect = btn.getBoundingClientRect();
        var menuHeight = menu.offsetHeight || 180;
        var spaceBelow = window.innerHeight - rect.bottom;
        var spaceAbove = rect.top;

        if (spaceBelow < (menuHeight + 20) && spaceAbove > menuHeight) {
            menu.style.setProperty('bottom', (window.innerHeight - rect.top + 6) + 'px', 'important');
            menu.style.setProperty('top', 'auto', 'important');
            wrap.classList.add('dropup');
        } else {
            menu.style.setProperty('top', (rect.bottom + 6) + 'px', 'important');
            menu.style.setProperty('bottom', 'auto', 'important');
            wrap.classList.remove('dropup');
        }

        var rightDist = Math.max(12, window.innerWidth - rect.right);
        menu.style.setProperty('right', rightDist + 'px', 'important');
        menu.style.setProperty('left', 'auto', 'important');

        setTimeout(function() {
            if (activeBillWrap) {
                window.addEventListener('scroll', onBillActionMenuScroll, true);
            }
        }, 50);
    }
}

function sortBillTable(colIndex) {
    var tbody = document.getElementById("billsTableBody");
    if (!tbody) return;
    var rows = Array.from(tbody.querySelectorAll("tr.bill-row"));
    var dir = (window.sortDirections && window.sortDirections[colIndex] === 'asc') ? 'desc' : 'asc';
    if (!window.sortDirections) window.sortDirections = {};
    window.sortDirections[colIndex] = dir;

    rows.sort(function(a, b) {
        var textA = a.children[colIndex] ? a.children[colIndex].innerText.trim() : '';
        var textB = b.children[colIndex] ? b.children[colIndex].innerText.trim() : '';
        return dir === 'asc' ? textA.localeCompare(textB, undefined, { numeric: true }) : textB.localeCompare(textA, undefined, { numeric: true });
    });

    rows.forEach(r => tbody.appendChild(r));
    goToBillPage(currentBillPage);
}

function exportBillCSV() {
    var rows = document.querySelectorAll('#billsTable tr');
    var csv = [];
    rows.forEach(function(row) {
        if (row.style.display !== 'none') {
            var cols = row.querySelectorAll('th, td');
            var rowData = [];
            cols.forEach(function(col, idx) {
                if (idx === 0 || idx === cols.length - 1) return;
                var text = col.innerText.replace(/"/g, '""').trim();
                rowData.push('"' + text + '"');
            });
            if (rowData.length > 0) csv.push(rowData.join(','));
        }
    });

    var blob = new Blob([csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
    var link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'Bills_Export_' + new Date().toISOString().slice(0, 10) + '.csv';
    link.click();
    showCompactToast('Export Successful', 'Bills exported to CSV file.', 'success');
}

function removeBillRow(btn) {
    var tr = btn.closest('tr');
    if (tr) {
        tr.remove();
        closeAllBillActionMenus();
        applyBillFilters(false);
        showCompactToast('Deleted', 'Bill removed from view.', 'success');
    }
}

function renderBillPaginationControls(total, activePage) {
    totalBillPages = Math.ceil(total / billPageSize) || 1;
    if (activePage > totalBillPages) activePage = totalBillPages;
    currentBillPage = activePage;

    var container = document.getElementById('kanBillPageNumbers');
    if (container) {
        var html = '';
        for (var p = 1; p <= totalBillPages; p++) {
            html += `<button type="button" class="kan-page-btn kan-pg-num ${p === currentBillPage ? 'active' : ''}" data-page="${p}">${p}</button>`;
        }
        container.innerHTML = html;

        container.querySelectorAll('.kan-pg-num').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var p = parseInt(this.getAttribute('data-page'), 10);
                if (p && p !== currentBillPage) {
                    goToBillPage(p);
                }
            });
        });
    }

    var prevBtn = document.getElementById('prevBillPageBtn');
    if (prevBtn) {
        prevBtn.disabled = (currentBillPage <= 1);
        prevBtn.style.opacity = (currentBillPage <= 1) ? '0.5' : '1';
        prevBtn.style.cursor = (currentBillPage <= 1) ? 'not-allowed' : 'pointer';
    }

    var nextBtn = document.getElementById('nextBillPageBtn');
    if (nextBtn) {
        nextBtn.disabled = (currentBillPage >= totalBillPages);
        nextBtn.style.opacity = (currentBillPage >= totalBillPages) ? '0.5' : '1';
        nextBtn.style.cursor = (currentBillPage >= totalBillPages) ? 'not-allowed' : 'pointer';
    }
}

function goToBillPage(page) {
    currentBillPage = page;
    var rows = document.querySelectorAll('.bill-row');
    var matchedRows = [];
    rows.forEach(function(row) {
        if (row.getAttribute('data-matched') === '1') {
            matchedRows.push(row);
        }
    });

    var startIndex = (currentBillPage - 1) * billPageSize;
    var endIndex = startIndex + billPageSize;

    matchedRows.forEach(function(row, idx) {
        if (idx >= startIndex && idx < endIndex) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });

    var shownLabel = document.getElementById('shownBillCount');
    if (shownLabel) {
        if (matchedRows.length === 0) {
            shownLabel.innerText = '0 to 0';
        } else {
            var displayStart = startIndex + 1;
            var displayEnd = Math.min(endIndex, matchedRows.length);
            shownLabel.innerText = displayStart + ' to ' + displayEnd;
        }
    }

    renderBillPaginationControls(matchedRows.length, currentBillPage);
    if (typeof window.kanToggleEmptyTableRow === 'function') {
        window.kanToggleEmptyTableRow('billsTableBody', matchedRows.length, 'No bills match your current search or filter criteria.', 'clearBillFilters');
    }
}

function clearBillDateInput() {
    var dateInput = document.getElementById('filterBillDateInput');
    if (dateInput) dateInput.value = '';
    var clearBtn = document.getElementById('clearBillDateBtn');
    if (clearBtn) clearBtn.style.display = 'none';
    applyBillFilters(true);
}

function onBillDateInputChange(input) {
    var clearBtn = document.getElementById('clearBillDateBtn');
    if (clearBtn) {
        clearBtn.style.display = input.value ? 'inline-flex' : 'none';
    }
    applyBillFilters(true);
}

function openNativeDatePicker(id) {
    var input = typeof id === 'string' ? document.getElementById(id) : id;
    if (input) {
        if (typeof input.showPicker === 'function') {
            try {
                input.showPicker();
            } catch(e) {
                input.focus();
            }
        } else {
            input.focus();
        }
    }
}

function onBillModalDateChange(input, displayId, hiddenId) {
    if (!input || !input.value) return;
    var parts = input.value.split('-');
    if (parts.length === 3) {
        var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        var mIdx = parseInt(parts[1], 10) - 1;
        var formatted = parts[2] + ' ' + (months[mIdx] || '') + ' ' + parts[0];
        if (document.getElementById(displayId)) document.getElementById(displayId).innerText = formatted;
        if (hiddenId && document.getElementById(hiddenId)) document.getElementById(hiddenId).value = formatted;
        if (hiddenId === 'billDueDate' && document.getElementById('sideBillDueDate')) {
            document.getElementById('sideBillDueDate').innerText = formatted;
        }
    }
}

function clearBillSearch() {
    var searchInput = document.getElementById('billSearchInput');
    if (searchInput) {
        searchInput.value = '';
        searchInput.focus();
    }
    var clearBtn = document.getElementById('billSearchClearBtn');
    if (clearBtn) clearBtn.style.setProperty('display', 'none', 'important');
    applyBillFilters(true);
}

function applyBillFilters(resetPage) {
    if (resetPage) currentBillPage = 1;

    var searchVal = (document.getElementById('billSearchInput') ? document.getElementById('billSearchInput').value : '').trim().toLowerCase();
    var clearSearchBtn = document.getElementById('billSearchClearBtn');
    if (clearSearchBtn) {
        if (searchVal && searchVal.length > 0) {
            clearSearchBtn.style.setProperty('display', 'inline-flex', 'important');
        } else {
            clearSearchBtn.style.setProperty('display', 'none', 'important');
        }
    }
    var statusVal = (document.getElementById('filterBillStatus') ? document.getElementById('filterBillStatus').value : '').trim().toLowerCase();
    var catVal = (document.getElementById('filterBillCategory') ? document.getElementById('filterBillCategory').value : '').trim().toLowerCase();
    var vendorVal = (document.getElementById('filterBillVendor') ? document.getElementById('filterBillVendor').value : '').trim().toLowerCase();
    var dateInput = document.getElementById('filterBillDateInput');
    var selectedDate = dateInput ? dateInput.value.trim() : '';
    var clearDateBtn = document.getElementById('clearBillDateBtn');
    if (clearDateBtn) {
        clearDateBtn.style.display = selectedDate ? 'inline-flex' : 'none';
    }

    var rows = document.querySelectorAll('.bill-row');
    var matched = [];

    rows.forEach(function(row) {
        var bill = (row.getAttribute('data-bill') || '').toLowerCase();
        var vendor = (row.getAttribute('data-vendor') || '').toLowerCase();
        var invoice = (row.getAttribute('data-invoice') || '').toLowerCase();
        var category = (row.getAttribute('data-category') || '').toLowerCase();
        var status = (row.getAttribute('data-status') || '').toLowerCase();
        var rowDateStr = (row.getAttribute('data-date') || '').trim();

        var matchesSearch = !searchVal || bill.includes(searchVal) || vendor.includes(searchVal) || invoice.includes(searchVal) || category.includes(searchVal);
        var matchesStatus = !statusVal || status === statusVal;
        var matchesCat = !catVal || category.includes(catVal);
        var matchesVendor = !vendorVal || vendor.includes(vendorVal);
        var matchesDate = !selectedDate || (rowDateStr === selectedDate);

        if (matchesSearch && matchesStatus && matchesCat && matchesVendor && matchesDate) {
            row.setAttribute('data-matched', '1');
            matched.push(row);
        } else {
            row.setAttribute('data-matched', '0');
            row.style.display = 'none';
        }
    });

    totalMatchedBills = matched.length;
    goToBillPage(currentBillPage);
}

function clearBillFilters() {
    var searchInput = document.getElementById('billSearchInput');
    if (searchInput) searchInput.value = '';
    var clearSearchBtn = document.getElementById('billSearchClearBtn');
    if (clearSearchBtn) clearSearchBtn.style.setProperty('display', 'none', 'important');

    var dateInput = document.getElementById('filterBillDateInput');
    if (dateInput) dateInput.value = '';
    var clearDateBtn = document.getElementById('clearBillDateBtn');
    if (clearDateBtn) clearDateBtn.style.display = 'none';

    ['Status', 'Category', 'Vendor'].forEach(function(type) {
        var hidden = document.getElementById('filterBill' + type);
        if (hidden) hidden.value = '';
        var label = document.getElementById('ddLabelBill' + type);
        if (label) label.innerText = type === 'Status' ? 'All Status' : (type === 'Category' ? 'All Categories' : 'All Vendors');
        var wrap = document.getElementById('ddWrapBill' + type);
        if (wrap) {
            wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(i => i.classList.remove('selected'));
            var first = wrap.querySelector('.kan-filter-dropdown-item');
            if (first) first.classList.add('selected');
        }
    });

    currentBillPage = 1;
    applyBillFilters(true);
    showModernToast('Filters Cleared', 'All table filters have been reset.', 'info');
}

function toggleAllBills(master) {
    document.querySelectorAll('.bill-row-chk').forEach(function(chk) {
        chk.checked = master.checked;
    });
}

function eradicateNiceSelects() {
    if (typeof $.fn.niceSelect !== 'undefined') {
        try { $('select.kan-clean-select, .kan-page-container select').niceSelect('destroy'); } catch(e) {}
    }
    $('.kan-page-container .nice-select').remove();
}

document.addEventListener('click', function(e) {
    if (e.target.closest('.kan-action-btn')) {
        return; // Handled by toggleBillActionMenu
    }
    if (e.target.closest('.kan-dropdown-item')) {
        closeAllBillActionMenus();
        return;
    }
    if (e.target.closest('.kan-dropdown-menu')) {
        return;
    }
    closeAllBillActionMenus();

    if (!e.target.closest('.kan-select-wrap')) {
        document.querySelectorAll('.kan-select-menu.open').forEach(m => {
            m.classList.remove('open');
            m.classList.remove('dropup');
        });
        document.querySelectorAll('.kan-select-btn.is-open').forEach(b => b.classList.remove('is-open'));
        document.querySelectorAll('.kan-select-wrap.is-elevated').forEach(w => {
            w.classList.remove('is-elevated');
            w.classList.remove('dropup');
        });
    }
    if (!e.target.closest('.kan-filter-dropdown-wrap')) {
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(w => {
            w.classList.remove('open');
            w.classList.remove('dropup');
        });
    }
}, true);

window.addEventListener('scroll', function(e) {
    if (e.target && e.target.closest && e.target.closest('.kan-filter-dropdown-menu')) return;
    document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(w => w.classList.remove('open'));
}, true);

document.addEventListener('touchstart', function(e) {
    if (e.target.closest('.kan-action-btn')) return;
    if (e.target.closest('.kan-dropdown-item')) {
        closeAllBillActionMenus();
        return;
    }
    if (e.target.closest('.kan-dropdown-menu')) return;
    closeAllBillActionMenus();

    if (!e.target.closest('.kan-filter-dropdown-wrap')) {
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(w => w.classList.remove('open'));
    }
}, { passive: true });

window.addEventListener('resize', closeAllBillActionMenus);

function initBillsPage() {
    eradicateNiceSelects();
    initBillCustomSelects();

    var psSelect = document.getElementById('billPageSizeSelect');
    if (psSelect && !psSelect._initialized) {
        psSelect._initialized = true;
        psSelect.addEventListener('change', function() {
            billPageSize = parseInt(this.value, 10) || 8;
            currentBillPage = 1;
            applyBillFilters(true);
        });
    }

    var searchInput = document.getElementById('billSearchInput');
    if (searchInput && !searchInput._initialized) {
        searchInput._initialized = true;
        searchInput.addEventListener('input', function() {
            applyBillFilters(true);
        });
    }

    var prevBtn = document.getElementById('prevBillPageBtn');
    if (prevBtn && !prevBtn._initialized) {
        prevBtn._initialized = true;
        prevBtn.addEventListener('click', function() {
            if (currentBillPage > 1) {
                goToBillPage(currentBillPage - 1);
            }
        });
    }

    var nextBtn = document.getElementById('nextBillPageBtn');
    if (nextBtn && !nextBtn._initialized) {
        nextBtn._initialized = true;
        nextBtn.addEventListener('click', function() {
            if (currentBillPage < totalBillPages) {
                goToBillPage(currentBillPage + 1);
            }
        });
    }

    // Initialize initial view
    applyBillFilters(true);
}

if (document.readyState === 'complete' || document.readyState === 'interactive') {
    initBillsPage();
} else {
    document.addEventListener('DOMContentLoaded', initBillsPage);
}

$(document).ready(function() {
    initBillsPage();
    eradicateNiceSelects();
    setTimeout(eradicateNiceSelects, 60);
    setTimeout(eradicateNiceSelects, 250);
});

// =========================================================================
// SPA BILL FORM CONTROLLER (Instant 0ms View Toggle)
// =========================================================================
function openBillForm(mode, data) {
    var listView = document.getElementById('billsListView');
    var formView = document.getElementById('billsFormView');
    if (!listView || !formView) return;

    listView.classList.add('kan-view-hidden');
    listView.style.setProperty('display', 'none', 'important');
    formView.classList.add('active');
    formView.style.setProperty('display', 'block', 'important');
    window.scrollTo({ top: 0, left: 0, behavior: 'instant' });

    if (mode === 'edit' && data) {
        if (data.bill_no) {
            var rowEl = document.querySelector(`tr[data-bill="${data.bill_no.toLowerCase()}"]`) || document.querySelector(`tr[data-bill-no="${data.bill_no}"]`);
            if (rowEl) {
                var liveVendorEl = rowEl.querySelector('.kan-cust-name');
                if (liveVendorEl && liveVendorEl.innerText.trim()) {
                    data.vendor = liveVendorEl.innerText.trim();
                }
            }
        }
        if (document.getElementById('billFormTitle')) document.getElementById('billFormTitle').innerText = 'Edit Bill';
        if (document.getElementById('billFormSubtitle')) document.getElementById('billFormSubtitle').innerText = 'Update vendor bill details, line items and approval workflow.';
        if (document.getElementById('billFormBreadcrumb')) document.getElementById('billFormBreadcrumb').innerText = 'Edit Bill';
        if (document.getElementById('billFormSubmitBtn')) document.getElementById('billFormSubmitBtn').innerHTML = '<i class="bi bi-check-lg"></i> Update Bill &rarr;';
        if (document.getElementById('billNoInput')) document.getElementById('billNoInput').value = data.bill_no || 'BILL-01249';
        var parseToYmd = function(str, fallback) {
            if (!str) return fallback;
            var d = new Date(str);
            if (!isNaN(d.getTime())) return d.toISOString().split('T')[0];
            return fallback;
        };
        var bDate = data.date || '28 Nov 2026';
        var bDueDate = data.due_date || '28 Dec 2026';
        if (document.getElementById('billDate')) document.getElementById('billDate').value = bDate;
        if (document.getElementById('billDueDate')) document.getElementById('billDueDate').value = bDueDate;
        if (document.getElementById('billDateDisplay')) document.getElementById('billDateDisplay').innerText = bDate;
        if (document.getElementById('billDueDateDisplay')) document.getElementById('billDueDateDisplay').innerText = bDueDate;
        if (document.getElementById('billDateInput')) document.getElementById('billDateInput').value = parseToYmd(bDate, '2026-11-28');
        if (document.getElementById('billDueDateInput')) document.getElementById('billDueDateInput').value = parseToYmd(bDueDate, '2026-12-28');
        if (document.getElementById('billInvoiceNo')) document.getElementById('billInvoiceNo').value = data.invoice_no || 'INV-78457';
        if (data.vendor) {
            if (document.getElementById('sideBillVendor')) document.getElementById('sideBillVendor').innerText = data.vendor;
            var vSel = document.getElementById('billVendorSelect');
            if (vSel) {
                for (var i = 0; i < vSel.options.length; i++) {
                    if (vSel.options[i].text.trim().toLowerCase() === data.vendor.trim().toLowerCase()) {
                        vSel.selectedIndex = i;
                        break;
                    }
                }
                var vWrap = vSel.nextElementSibling;
                if (vWrap && vWrap.classList.contains('kan-select-wrap')) {
                    var btnText = vWrap.querySelector('.kan-select-btn-text');
                    if (btnText) btnText.innerText = data.vendor;
                }
            }
        }
        if (data.total && document.getElementById('sideBillTotalValue')) document.getElementById('sideBillTotalValue').innerText = data.total;
    } else {
        if (document.getElementById('billFormTitle')) document.getElementById('billFormTitle').innerText = 'Create Bill';
        if (document.getElementById('billFormSubtitle')) document.getElementById('billFormSubtitle').innerText = 'Add a new vendor bill for approval and payment processing';
        if (document.getElementById('billFormBreadcrumb')) document.getElementById('billFormBreadcrumb').innerText = 'Create Bill';
        if (document.getElementById('billFormSubmitBtn')) document.getElementById('billFormSubmitBtn').innerHTML = '<i class="bi bi-send"></i> Submit Bill &rarr;';
        var autoBillNo = 'BILL-0' + Math.floor(1000 + Math.random() * 9000);
        if (document.getElementById('billNoInput')) document.getElementById('billNoInput').value = autoBillNo;
        if (document.getElementById('billInvoiceNo')) document.getElementById('billInvoiceNo').value = 'INV-' + Math.floor(10000 + Math.random() * 90000);

        var today = new Date();
        var todayVal = today.toISOString().split('T')[0];
        var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        var todayDisplay = ('0' + today.getDate()).slice(-2) + ' ' + months[today.getMonth()] + ' ' + today.getFullYear();
        var due = new Date();
        due.setDate(due.getDate() + 30);
        var dueVal = due.toISOString().split('T')[0];
        var dueDisplay = ('0' + due.getDate()).slice(-2) + ' ' + months[due.getMonth()] + ' ' + due.getFullYear();

        if (document.getElementById('billDate')) document.getElementById('billDate').value = todayDisplay;
        if (document.getElementById('billDueDate')) document.getElementById('billDueDate').value = dueDisplay;
        if (document.getElementById('billDateInput')) document.getElementById('billDateInput').value = todayVal;
        if (document.getElementById('billDueDateInput')) document.getElementById('billDueDateInput').value = dueVal;
        if (document.getElementById('billDateDisplay')) document.getElementById('billDateDisplay').innerText = todayDisplay;
        if (document.getElementById('billDueDateDisplay')) document.getElementById('billDueDateDisplay').innerText = dueDisplay;
    }

    if (typeof window.initKanCustomSelects === 'function') {
        setTimeout(function() { window.initKanCustomSelects(formView); }, 20);
    }
}

function closeBillForm() {
    var listView = document.getElementById('billsListView');
    var formView = document.getElementById('billsFormView');
    if (!listView || !formView) return;

    formView.classList.remove('active');
    formView.style.setProperty('display', 'none', 'important');
    listView.classList.remove('kan-view-hidden');
    listView.style.setProperty('display', 'block', 'important');
    window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
}

function onVendorChange(sel) {
    var vendorName = sel.options[sel.selectedIndex].text;
    if (document.getElementById('sideBillVendor')) document.getElementById('sideBillVendor').innerText = vendorName;
    showCompactToast('Vendor Selected', `Selected vendor: ${vendorName}`, 'info');
}

function syncBillSummary() {
    var termsEl = document.getElementById('billPaymentTerms');
    if (termsEl && document.getElementById('sideBillTerms')) {
        document.getElementById('sideBillTerms').innerText = termsEl.value;
    }
}

function updateCharCounter(el, counterId, max) {
    var cEl = document.getElementById(counterId);
    if (cEl) cEl.innerText = `${el.value.length} / ${max}`;
}

function calcBillTotals() {
    var rows = document.querySelectorAll('#billLineItemsTable tbody tr');
    var subtotal = 0;
    var totalQty = 0;
    var totalTaxAmount = 0;

    rows.forEach(function(row) {
        var qtyInput = row.querySelector('.item-qty');
        var priceInput = row.querySelector('.item-price');
        var taxSelect = row.querySelector('.item-tax');
        var amountEl = row.querySelector('.item-amount');

        if (!qtyInput || !priceInput) return;
        var qty = parseFloat(qtyInput.value) || 0;
        var price = parseFloat(priceInput.value.replace(/,/g, '')) || 0;
        var taxRate = taxSelect ? (parseFloat(taxSelect.value) || 0) : 18;

        var lineTotal = qty * price;
        totalQty += qty;
        subtotal += lineTotal;

        var taxPart = (lineTotal * taxRate) / 100;
        totalTaxAmount += taxPart;

        if (amountEl) {
            amountEl.innerText = lineTotal.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    });

    var discRateInput = document.getElementById('billDiscountRate');
    var discRate = discRateInput ? (parseFloat(discRateInput.value) || 0) : 0;
    var discAmt = (subtotal * discRate) / 100;
    var taxable = subtotal - discAmt;

    var cgst = (taxable * 0.09);
    var sgst = (taxable * 0.09);
    var tds = (taxable * 0.001);

    var rawTotal = taxable + cgst + sgst - tds;
    var grandTotal = Math.round(rawTotal * 100) / 100;

    if (document.getElementById('calcSubtotal')) document.getElementById('calcSubtotal').innerText = '₹ ' + subtotal.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    if (document.getElementById('calcDiscountAmount')) document.getElementById('calcDiscountAmount').innerText = '- ₹ ' + discAmt.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    if (document.getElementById('calcTaxable')) document.getElementById('calcTaxable').innerText = '₹ ' + taxable.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    if (document.getElementById('calcCgst')) document.getElementById('calcCgst').innerText = '₹ ' + cgst.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    if (document.getElementById('calcSgst')) document.getElementById('calcSgst').innerText = '₹ ' + sgst.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    if (document.getElementById('calcGrandTotal')) document.getElementById('calcGrandTotal').innerText = '₹ ' + grandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    if (document.getElementById('calcBalance')) document.getElementById('calcBalance').innerText = '₹ ' + grandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2 });
    if (document.getElementById('sideBillTotalValue')) document.getElementById('sideBillTotalValue').innerText = '₹ ' + grandTotal.toLocaleString('en-IN', { minimumFractionDigits: 2 });

    // Sync hidden fields for backend repository
    if (document.getElementById('hiddenItemAmount')) document.getElementById('hiddenItemAmount').value = subtotal.toFixed(2);
    if (document.getElementById('hiddenTotalQuantity')) document.getElementById('hiddenTotalQuantity').value = totalQty;
    if (document.getElementById('hiddenTotalDiscount')) document.getElementById('hiddenTotalDiscount').value = discRate;
    if (document.getElementById('hiddenTotalDiscountAmount')) document.getElementById('hiddenTotalDiscountAmount').value = discAmt.toFixed(2);
    if (document.getElementById('hiddenTotalTax')) document.getElementById('hiddenTotalTax').value = (cgst + sgst).toFixed(2) + '-0';
    if (document.getElementById('hiddenTotalAmount')) document.getElementById('hiddenTotalAmount').value = grandTotal.toFixed(2);
}

function addBillLineItem() {
    var tbody = document.querySelector('#billLineItemsTable tbody');
    if (!tbody) return;
    var count = tbody.querySelectorAll('tr').length + 1;
    var tr = document.createElement('tr');
    tr.innerHTML = `
        <td style="text-align: center;">${count}</td>
        <td>
            <input type="hidden" name="product_id[]" value="${count}">
            <input type="text" class="kan-input" placeholder="Item Name & Description" style="height: 24px; font-size: 10.5px; padding: 0 4px;">
        </td>
        <td style="text-align: center;"><input type="number" name="product_quantity[]" class="kan-input item-qty" value="1" style="text-align: center; height: 24px; width: 44px; font-size: 10.5px; padding: 0 2px;" oninput="calcBillTotals()"></td>
        <td style="text-align: right;"><input type="text" name="product_price[]" class="kan-input item-price" value="1,000.00" style="text-align: right; height: 24px; width: 68px; font-size: 10.5px; padding: 0 4px;" oninput="calcBillTotals()"><input type="hidden" name="product_selling_price[]" value="1000.00"><input type="hidden" name="product_discount[]" value="0"></td>
        <td style="text-align: center;">
            <select name="product_tax[]" class="kan-clean-select item-tax" style="height: 24px !important; line-height: 22px !important; font-size: 10px !important; width: 56px !important; padding: 0 16px 0 4px !important;" onchange="calcBillTotals()">
                <option value="18" selected>18%</option>
                <option value="12">12%</option>
                <option value="5">5%</option>
                <option value="0">0%</option>
            </select>
        </td>
        <td style="text-align: right; font-weight: 600; color: #0F172A; font-size: 11px;" class="item-amount">1,000.00</td>
        <td style="text-align: center; white-space: nowrap;">
            <button type="button" class="kan-table-icon-btn edit" style="width: 20px; height: 20px;" onclick="editLineItem(this)"><i class="bi bi-pencil" style="font-size: 10px;"></i></button>
            <button type="button" class="kan-table-icon-btn delete" style="width: 20px; height: 20px;" onclick="deleteLineItem(this)"><i class="bi bi-trash" style="font-size: 10px;"></i></button>
        </td>
    `;
    tbody.appendChild(tr);
    calcBillTotals();
    showCompactToast('Product Added', 'New product line item added to bill.', 'success');
}

function deleteLineItem(btn) {
    var row = btn.closest('tr');
    if (document.querySelectorAll('#billLineItemsTable tbody tr').length > 1) {
        row.remove();
        calcBillTotals();
        showCompactToast('Product Removed', 'Product line item removed.', 'info');
    } else {
        showCompactToast('Notice', 'At least one line item is required.', 'warning');
    }
}

function editLineItem(btn) {
    showCompactToast('Edit Item', 'Editing line item parameters.', 'info');
}

function handleBillFileUpload(input) {
    if (input.files && input.files[0]) {
        var file = input.files[0];
        var pdfEl = document.getElementById('sideBillInvoicePdf');
        if (pdfEl) pdfEl.innerText = file.name;
        showCompactToast('File Attached', `<strong>${file.name}</strong> (${(file.size / 1024 / 1024).toFixed(1)} MB) attached.`, 'success');
    }
}

function saveBillDraft() {
    showCompactToast('Draft Saved', 'Vendor bill saved as draft successfully.', 'info');
    closeBillForm();
}

function submitBillForm() {
    var billNo = document.getElementById('billNoInput') ? document.getElementById('billNoInput').value : 'BILL-01249';
    var vendorEl = document.getElementById('billVendorSelect');
    var vendorName = vendorEl && vendorEl.options[vendorEl.selectedIndex] ? vendorEl.options[vendorEl.selectedIndex].text : 'ABC Traders';
    var billDate = document.getElementById('billDate') ? document.getElementById('billDate').value : '28 Nov 2026';
    var dueDate = document.getElementById('billDueDate') ? document.getElementById('billDueDate').value : '28 Dec 2026';
    var invoiceNo = document.getElementById('billInvoiceNo') ? document.getElementById('billInvoiceNo').value : 'INV-78457';
    var grandTotal = document.getElementById('calcGrandTotal') ? document.getElementById('calcGrandTotal').innerText : '₹ 1,70,415.50';

    var isEdit = (typeof currentBillMode !== 'undefined' && currentBillMode === 'edit') || (document.getElementById('billFormTitle') && document.getElementById('billFormTitle').innerText.includes('Edit'));

    // Accurate contextual toast notification with record details
    if (isEdit) {
        showModernToast('Bill Updated', `<strong>${billNo}</strong> updated successfully for ${vendorName}!`, 'success');
    } else {
        showModernToast('Bill Created', `<strong>${billNo}</strong> created successfully for ${vendorName}!`, 'success');
    }

    // Optimistically update/prepend to table
    var tbody = document.getElementById('billsTableBody') || document.getElementById('billTableBody');
    if (tbody) {
        var existingRow = tbody.querySelector(`tr[data-bill="${billNo.toLowerCase()}"]`) || tbody.querySelector(`tr[data-bill-no="${billNo}"]`);
        if (existingRow) {
            existingRow.setAttribute('data-vendor', vendorName.toLowerCase());
            var safeVendor = vendorName.replace(/'/g, "\\'");
            var safeBillNo = billNo.replace(/'/g, "\\'");
            var editBillCall = `openBillForm('edit', {bill_no: '${safeBillNo}', vendor: '${safeVendor}', date: '${billDate}', due_date: '${dueDate}', invoice_no: '${invoiceNo}', total: '${grandTotal}'})`;
            var cells = existingRow.querySelectorAll('td');
            if (cells[1]) {
                var aLink = cells[1].querySelector('a');
                if (aLink) aLink.setAttribute('onclick', editBillCall);
            }
            if (cells[2]) cells[2].innerHTML = `<span style="font-size: 11px; color: #475569; font-weight: 500;">${billDate}</span>`;
            if (cells[3]) cells[3].innerHTML = `<span class="kan-cust-name" style="font-weight: 600; color: #0F172A;">${vendorName}</span>`;
            if (cells[4]) cells[4].innerHTML = `<span style="font-family: monospace; color: #64748B;">${invoiceNo}</span>`;
            if (cells[6]) cells[6].innerHTML = `<span style="font-weight: 700; color: #0F172A;">${grandTotal}</span>`;
            if (cells[8]) cells[8].innerHTML = `<span style="font-weight: 600; color: #EF4444;">${grandTotal}</span>`;
            if (cells[9]) cells[9].innerHTML = `<span style="font-size: 11px; color: #64748B;">${dueDate}</span>`;
            if (cells[11]) {
                cells[11].querySelectorAll('.kan-dropdown-item').forEach(item => {
                    if (item.innerText.includes('Edit')) {
                        item.setAttribute('onclick', editBillCall);
                    }
                });
            }
            existingRow.classList.add('kan-row-new');
            setTimeout(() => existingRow.classList.remove('kan-row-new'), 2500);
        } else {
            var newTr = document.createElement('tr');
            newTr.className = 'kan-bill-row kan-row-new';
            newTr.setAttribute('data-bill', billNo.toLowerCase());
            newTr.setAttribute('data-bill-no', billNo);
            newTr.setAttribute('data-vendor', vendorName.toLowerCase());
            newTr.setAttribute('data-matched', '1');
            newTr.innerHTML = `
                <td style="text-align: center;"><input type="checkbox" class="kan-cust-checkbox bill-row-chk"></td>
                <td>
                    <a href="javascript:void(0)" onclick="openBillForm('edit', {bill_no: '${billNo}', vendor: '${vendorName.replace(/'/g, "\\'")}', date: '${billDate}', due_date: '${dueDate}', invoice_no: '${invoiceNo}', total: '${grandTotal}'})" style="text-decoration: none;" title="Edit ${billNo}">
                        <span class="kan-cust-code" style="color: #2563EB; font-weight: 700; cursor: pointer;">${billNo}</span>
                    </a>
                </td>
                <td><span style="font-size: 11px; color: #475569; font-weight: 500;">${billDate}</span></td>
                <td><span class="kan-cust-name" style="font-weight: 600; color: #0F172A;">${vendorName}</span></td>
                <td><span style="font-family: monospace; color: #64748B;">${invoiceNo}</span></td>
                <td><span class="kan-group-badge group-corporate">Raw Materials</span></td>
                <td style="text-align: left;"><span style="font-weight: 700; color: #0F172A;">${grandTotal}</span></td>
                <td style="text-align: left;"><span style="font-weight: 600; color: #10B981;">₹ 0.00</span></td>
                <td style="text-align: left;"><span style="font-weight: 600; color: #EF4444;">${grandTotal}</span></td>
                <td><span style="font-size: 11px; color: #64748B;">${dueDate}</span></td>
                <td style="text-align: center;"><span class="kan-status-cell status-active"><span class="kan-status-dot"></span> Approved</span></td>
                <td class="col-actions" style="text-align: center;">
                    <div class="kan-dropdown-wrap">
                        <button type="button" class="kan-action-btn" onclick="toggleBillActionMenu(this, event)"><i class="bi bi-three-dots-vertical"></i></button>
                        <div class="kan-dropdown-menu">
                            <a href="javascript:void(0)" onclick="openBillForm('edit', {bill_no: '${billNo}', vendor: '${vendorName.replace(/'/g, "\\'")}', date: '${billDate}', due_date: '${dueDate}', invoice_no: '${invoiceNo}', total: '${grandTotal}'})" class="kan-dropdown-item"><i class="bi bi-pencil-square"></i> Edit Bill</a>
                        </div>
                    </div>
                </td>
            `;
            tbody.insertBefore(newTr, tbody.firstChild);
            setTimeout(() => newTr.classList.remove('kan-row-new'), 2500);
        }
    }

    // Switch view back to list in 0ms!
    closeBillForm();

    // Background asynchronous persistence
    var form = document.getElementById('kanBillForm');
    if (form) {
        var formData = new FormData(form);
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        }).catch(function(err) {
            console.warn('Background sync note:', err);
        });
    }
}
</script>
@endpush
