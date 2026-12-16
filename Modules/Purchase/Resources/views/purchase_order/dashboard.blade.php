@extends('backEnd.master')

@section('mainContent')
<style>
.kan-pd-page {
    padding: 10px 20px 14px 20px;
    width: 100%;
    box-sizing: border-box;
}
.kan-pd-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}
.kan-pd-title {
    font-size: 21px !important;
    font-weight: 700 !important;
    color: #0F172A !important;
    margin: 0 !important;
    line-height: 1.2 !important;
}
.kan-pd-subtitle {
    font-size: 11.5px;
    color: #64748B;
    margin: 2px 0 0 0;
}
.kan-pd-dd-wrap {
    position: relative;
}
.kan-pd-date-btn {
    height: 34px;
    padding: 0 12px;
    border-radius: 8px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #1E293B;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    cursor: pointer;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}
.kan-pd-date-btn:hover { border-color: #94A3B8; background: #F8FAFC; }
.kan-pd-dd-menu {
    position: absolute;
    right: 0;
    top: calc(100% + 4px);
    min-width: 100%;
    width: max-content;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
    padding: 3px;
    z-index: 9999;
    display: none;
    flex-direction: column;
    box-sizing: border-box;
}
.kan-pd-dd-menu.open { display: flex; }
.kan-pd-dd-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 5px 9px;
    font-size: 11.5px;
    font-weight: 500;
    color: #334155;
    border-radius: 5px;
    cursor: pointer;
    white-space: nowrap;
}
.kan-pd-dd-item:hover { background: #F1F5F9; color: #0F172A; }
.kan-pd-dd-item.active { background: #EFF6FF; color: #2563EB; font-weight: 600; }
.kan-pd-dd-item i { opacity: 0; font-size: 13px; }
.kan-pd-dd-item.active i { opacity: 1; }

/* Row 1: 4 Equal KPI Cards */
.kan-pd-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 12px;
}
.kan-pd-kpi-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 13px 14px;
    display: flex;
    align-items: center;
    gap: 11px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    min-height: 82px;
    box-sizing: border-box;
}
.kan-pd-kpi-icon {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #FFFFFF;
    font-size: 17px;
    flex-shrink: 0;
}
.kan-pd-kpi-icon.bg-blue { background: #2563EB; }
.kan-pd-kpi-icon.bg-emerald { background: #10B981; }
.kan-pd-kpi-icon.bg-purple { background: #7C3AED; }
.kan-pd-kpi-icon.bg-amber { background: #F59E0B; }
.kan-pd-kpi-body { position: relative; z-index: 2; min-width: 0; flex: 1; }
.kan-pd-kpi-label { font-size: 11.5px; font-weight: 500; color: #64748B; margin-bottom: 2px; }
.kan-pd-kpi-value { font-size: 19px; font-weight: 700; color: #0F172A; line-height: 1.15; white-space: nowrap; }
.kan-pd-kpi-trend { display: inline-flex; align-items: center; gap: 2px; font-size: 11px; font-weight: 600; margin-top: 3px; }
.kan-pd-kpi-trend.up { color: #10B981; }
.kan-pd-kpi-trend.down { color: #F97316; }
.kan-pd-sparkline {
    position: absolute;
    right: 0;
    bottom: 0;
    width: 115px;
    height: 42px;
    pointer-events: none;
}

/* Cards & Grids */
.kan-pd-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 14px 16px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
    min-width: 0;
}
.kan-pd-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 10px;
    flex-shrink: 0;
}
.kan-pd-card-title {
    font-size: 14px !important;
    font-weight: 700 !important;
    color: #0F172A !important;
    margin: 0 !important;
}
.kan-pd-view-link {
    font-size: 11.5px;
    font-weight: 600;
    color: #2563EB !important;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.kan-pd-view-link:hover { text-decoration: underline !important; }
.kan-pd-legend { display: flex; align-items: center; gap: 12px; font-size: 11px; color: #475569; font-weight: 500; }
.kan-pd-legend-item { display: inline-flex; align-items: center; gap: 5px; }
.kan-pd-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }

/* Row 2: 3 Columns (Trend, Category Donut, Top Vendors) */
.kan-pd-mid-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(0, 1.05fr) minmax(0, 0.95fr);
    gap: 12px;
    margin-bottom: 12px;
    align-items: stretch;
}
.kan-pd-chart-box {
    position: relative;
    flex: 1;
    min-height: 195px;
    width: 100%;
    display: flex;
    flex-direction: column;
}
.kan-pd-chart-svg {
    width: 100%;
    height: 100%;
    min-height: 195px;
    display: block;
    overflow: visible;
}
.kan-pd-tooltip {
    position: absolute;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    padding: 6px 10px;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
    pointer-events: none;
    z-index: 20;
    display: none;
    text-align: center;
    white-space: nowrap;
}
.kan-pd-tooltip-val { font-size: 12px; font-weight: 700; color: #0F172A; }
.kan-pd-tooltip-dt { font-size: 10px; color: #64748B; }

/* Donut Layout */
.kan-pd-donut-wrap {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.kan-pd-donut-svg-box {
    position: relative;
    width: 148px;
    height: 148px;
    flex-shrink: 0;
}
.kan-pd-donut-center {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
    pointer-events: none;
}
.kan-pd-cat-list {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 11px;
    min-width: 0;
}
.kan-pd-cat-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 11.5px;
}
.kan-pd-cat-left { display: flex; align-items: center; gap: 7px; color: #334155; font-weight: 500; min-width: 0; }
.kan-pd-cat-name { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.kan-pd-cat-pct { font-weight: 700; color: #0F172A; flex-shrink: 0; }

/* Top Vendors */
.kan-pd-vendors-list {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 12px;
}
.kan-pd-vendor-item { display: flex; flex-direction: column; gap: 6px; }
.kan-pd-vendor-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    font-size: 12px;
}
.kan-pd-vendor-name { display: flex; align-items: center; gap: 7px; color: #0F172A; font-weight: 600; min-width: 0; }
.kan-pd-vendor-rank { color: #64748B; font-weight: 600; width: 12px; flex-shrink: 0; }
.kan-pd-vendor-stats { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
.kan-pd-vendor-amt { font-weight: 700; color: #0F172A; }
.kan-pd-vendor-pct { color: #64748B; font-size: 11px; width: 38px; text-align: right; }
.kan-pd-bar-track {
    width: 100%;
    height: 5px;
    background: #F1F5F9;
    border-radius: 999px;
    overflow: hidden;
}
.kan-pd-bar-fill { height: 100%; border-radius: 999px; }

/* Row 3: 2 Columns (Recent POs, Purchase vs Expense) */
.kan-pd-bottom-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(0, 1fr);
    gap: 12px;
    align-items: stretch;
}
.kan-pd-table-wrap { flex: 1; width: 100%; overflow-x: auto; }
.kan-pd-table { width: 100%; border-collapse: collapse; }
.kan-pd-table th {
    font-size: 11px !important;
    font-weight: 600 !important;
    color: #64748B !important;
    background: #F8FAFC !important;
    padding: 8px 10px !important;
    border-top: 1px solid #E2E8F0 !important;
    border-bottom: 1px solid #E2E8F0 !important;
    text-align: left;
    white-space: nowrap;
}
.kan-pd-table td {
    font-size: 12px !important;
    padding: 9px 10px !important;
    border-bottom: 1px solid #F1F5F9 !important;
    color: #1E293B !important;
    white-space: nowrap;
}
.kan-pd-table tr:last-child td { border-bottom: none !important; }
.kan-pd-badge {
    display: inline-flex;
    align-items: center;
    padding: 2px 9px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 600;
}
.kan-pd-badge.pending { background: #FEF3C7; color: #D97706; }
.kan-pd-badge.received { background: #DCFCE7; color: #15803D; }

@media (max-width: 1220px) {
    .kan-pd-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .kan-pd-mid-grid, .kan-pd-bottom-grid { grid-template-columns: 1fr; }
}
@media (max-width: 640px) {
    .kan-pd-kpi-grid { grid-template-columns: 1fr; }
}
</style>

<div class="kan-pd-page" id="purchaseDashboardPage">
    <!-- Top Header -->
    <div class="kan-pd-header">
        <div>
            <h1 class="kan-pd-title">Purchase Dashboard</h1>
            <p class="kan-pd-subtitle">Track your purchases, manage vendors and monitor expenses</p>
        </div>

        <div class="kan-pd-dd-wrap" id="pdPeriodWrap">
            <button type="button" class="kan-pd-date-btn" id="pdPeriodBtn" onclick="togglePdPeriodMenu(event)">
                <i class="bi bi-calendar3" style="color: #475569; font-size: 13px;"></i>
                <span id="pdPeriodLabel">{{ $dashboardData['period_label'] }}</span>
                <i class="bi bi-chevron-down" style="color: #64748B; font-size: 11px;"></i>
            </button>
            <div class="kan-pd-dd-menu" id="pdPeriodMenu">
                @foreach(['last_30' => 'Last 30 Days', 'this_month' => 'This Month', 'last_month' => 'Last Month', 'last_90' => 'Last 90 Days', 'this_year' => 'This Year', 'all_time' => 'All Time'] as $pKey => $pLbl)
                <div class="kan-pd-dd-item {{ $period === $pKey ? 'active' : '' }}" data-period="{{ $pKey }}" onclick="selectPdPeriod('{{ $pKey }}', this)">
                    <span>{{ $pLbl }}</span>
                    <i class="bi bi-check2"></i>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Row 1: 4 Equal KPI Metric Cards -->
    <div class="kan-pd-kpi-grid">
        <!-- Total Purchases -->
        <div class="kan-pd-kpi-card">
            <div class="kan-pd-kpi-icon bg-blue"><i class="bi bi-cart-fill"></i></div>
            <div class="kan-pd-kpi-body">
                <div class="kan-pd-kpi-label">Total Purchases</div>
                <div class="kan-pd-kpi-value" id="pdKpiPurchases">{{ $dashboardData['kpis']['total_purchases_formatted'] }}</div>
                <div class="kan-pd-kpi-trend {{ $dashboardData['kpis']['purchases_growth'] >= 0 ? 'up' : 'down' }}" id="pdKpiPurchasesGrowth">
                    <i class="bi bi-arrow-{{ $dashboardData['kpis']['purchases_growth'] >= 0 ? 'up' : 'down' }}"></i>
                    <span>{{ abs($dashboardData['kpis']['purchases_growth']) }}%</span>
                </div>
            </div>
            <svg class="kan-pd-sparkline" viewBox="0 0 115 42" preserveAspectRatio="none">
                <defs><linearGradient id="pdSparkBlue" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#2563EB" stop-opacity="0.22"/><stop offset="100%" stop-color="#2563EB" stop-opacity="0"/></linearGradient></defs>
                <path d="M0,36 L18,32 L34,34 L52,24 L70,27 L86,16 L102,18 L115,7 L115,42 L0,42 Z" fill="url(#pdSparkBlue)"/>
                <path d="M0,36 L18,32 L34,34 L52,24 L70,27 L86,16 L102,18 L115,7" fill="none" stroke="#2563EB" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </div>

        <!-- Purchase Orders -->
        <div class="kan-pd-kpi-card">
            <div class="kan-pd-kpi-icon bg-emerald"><i class="bi bi-file-earmark-text-fill"></i></div>
            <div class="kan-pd-kpi-body">
                <div class="kan-pd-kpi-label">Purchase Orders</div>
                <div class="kan-pd-kpi-value" id="pdKpiOrders">{{ $dashboardData['kpis']['purchase_orders_formatted'] }}</div>
                <div class="kan-pd-kpi-trend {{ $dashboardData['kpis']['orders_growth'] >= 0 ? 'up' : 'down' }}" id="pdKpiOrdersGrowth">
                    <i class="bi bi-arrow-{{ $dashboardData['kpis']['orders_growth'] >= 0 ? 'up' : 'down' }}"></i>
                    <span>{{ abs($dashboardData['kpis']['orders_growth']) }}%</span>
                </div>
            </div>
            <svg class="kan-pd-sparkline" viewBox="0 0 115 42" preserveAspectRatio="none">
                <defs><linearGradient id="pdSparkGreen" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#10B981" stop-opacity="0.22"/><stop offset="100%" stop-color="#10B981" stop-opacity="0"/></linearGradient></defs>
                <path d="M0,35 L18,31 L36,27 L54,29 L72,19 L90,21 L104,11 L115,13 L115,42 L0,42 Z" fill="url(#pdSparkGreen)"/>
                <path d="M0,35 L18,31 L36,27 L54,29 L72,19 L90,21 L104,11 L115,13" fill="none" stroke="#10B981" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </div>

        <!-- Received Goods -->
        <div class="kan-pd-kpi-card">
            <div class="kan-pd-kpi-icon bg-purple"><i class="bi bi-truck"></i></div>
            <div class="kan-pd-kpi-body">
                <div class="kan-pd-kpi-label">Received Goods</div>
                <div class="kan-pd-kpi-value" id="pdKpiReceived">{{ $dashboardData['kpis']['received_goods_formatted'] }}</div>
                <div class="kan-pd-kpi-trend {{ $dashboardData['kpis']['received_growth'] >= 0 ? 'up' : 'down' }}" id="pdKpiReceivedGrowth">
                    <i class="bi bi-arrow-{{ $dashboardData['kpis']['received_growth'] >= 0 ? 'up' : 'down' }}"></i>
                    <span>{{ abs($dashboardData['kpis']['received_growth']) }}%</span>
                </div>
            </div>
            <svg class="kan-pd-sparkline" viewBox="0 0 115 42" preserveAspectRatio="none">
                <defs><linearGradient id="pdSparkPurple" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#7C3AED" stop-opacity="0.22"/><stop offset="100%" stop-color="#7C3AED" stop-opacity="0"/></linearGradient></defs>
                <path d="M0,36 L18,33 L36,26 L54,29 L72,17 L88,20 L102,10 L115,14 L115,42 L0,42 Z" fill="url(#pdSparkPurple)"/>
                <path d="M0,36 L18,33 L36,26 L54,29 L72,17 L88,20 L102,10 L115,14" fill="none" stroke="#7C3AED" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </div>

        <!-- Pending Bills -->
        <div class="kan-pd-kpi-card">
            <div class="kan-pd-kpi-icon bg-amber"><span style="font-weight: 700; font-size: 18px;">₹</span></div>
            <div class="kan-pd-kpi-body">
                <div class="kan-pd-kpi-label">Pending Bills</div>
                <div class="kan-pd-kpi-value" id="pdKpiPending">{{ $dashboardData['kpis']['pending_bills_formatted'] }}</div>
                <div class="kan-pd-kpi-trend {{ $dashboardData['kpis']['pending_growth'] >= 0 ? 'up' : 'down' }}" id="pdKpiPendingGrowth">
                    <i class="bi bi-arrow-{{ $dashboardData['kpis']['pending_growth'] >= 0 ? 'up' : 'down' }}"></i>
                    <span>{{ abs($dashboardData['kpis']['pending_growth']) }}%</span>
                </div>
            </div>
            <svg class="kan-pd-sparkline" viewBox="0 0 115 42" preserveAspectRatio="none">
                <defs><linearGradient id="pdSparkAmber" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#F59E0B" stop-opacity="0.24"/><stop offset="100%" stop-color="#F59E0B" stop-opacity="0"/></linearGradient></defs>
                <path d="M0,34 L20,31 L38,24 L56,28 L74,17 L92,22 L106,12 L115,15 L115,42 L0,42 Z" fill="url(#pdSparkAmber)"/>
                <path d="M0,34 L20,31 L38,24 L56,28 L74,17 L92,22 L106,12 L115,15" fill="none" stroke="#F59E0B" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </div>
    </div>

    <!-- Row 2: Purchase Trend + Purchase by Category + Top Vendors -->
    <div class="kan-pd-mid-grid">
        <!-- Card 1: Purchase Trend -->
        <div class="kan-pd-card">
            <div class="kan-pd-card-head">
                <h2 class="kan-pd-card-title">Purchase Trend</h2>
                <div class="kan-pd-legend">
                    <span class="kan-pd-legend-item"><span class="kan-pd-dot" style="background: #2563EB;"></span> This Period</span>
                    <span class="kan-pd-legend-item"><span class="kan-pd-dot" style="background: #93C5FD;"></span> Last Period</span>
                </div>
            </div>
            <div class="kan-pd-chart-box" id="pdTrendBox">
                <svg class="kan-pd-chart-svg" id="pdTrendSvg" viewBox="0 0 520 205" preserveAspectRatio="none"></svg>
                <div class="kan-pd-tooltip" id="pdTrendTooltip">
                    <div class="kan-pd-tooltip-val" id="pdTrendTipVal"></div>
                    <div class="kan-pd-tooltip-dt" id="pdTrendTipDt"></div>
                </div>
            </div>
        </div>

        <!-- Card 2: Purchase by Category -->
        <div class="kan-pd-card">
            <div class="kan-pd-card-head">
                <h2 class="kan-pd-card-title">Purchase by Category</h2>
            </div>
            <div class="kan-pd-donut-wrap">
                <div class="kan-pd-donut-svg-box">
                    <svg viewBox="0 0 150 150" width="148" height="148" id="pdDonutSvg"></svg>
                    <div class="kan-pd-donut-center" id="pdDonutCenter">{{ $dashboardData['kpis']['total_purchases_compact'] }}</div>
                </div>
                <div class="kan-pd-cat-list" id="pdCategoryList"></div>
            </div>
        </div>

        <!-- Card 3: Top Vendors -->
        <div class="kan-pd-card">
            <div class="kan-pd-card-head">
                <h2 class="kan-pd-card-title">Top Vendors</h2>
                <a href="{{ url('purchase/vendors') }}" class="kan-pd-view-link">View All &rarr;</a>
            </div>
            <div class="kan-pd-vendors-list" id="pdTopVendorsList"></div>
        </div>
    </div>

    <!-- Row 3: Recent Purchase Orders + Purchase vs Expense -->
    <div class="kan-pd-bottom-grid">
        <!-- Recent Purchase Orders -->
        <div class="kan-pd-card">
            <div class="kan-pd-card-head">
                <h2 class="kan-pd-card-title">Recent Purchase Orders</h2>
                <a href="{{ url('purchase/bills') }}" class="kan-pd-view-link">View All &rarr;</a>
            </div>
            <div class="kan-pd-table-wrap">
                <table class="kan-pd-table">
                    <thead>
                        <tr>
                            <th>PO No.</th>
                            <th>Vendor</th>
                            <th>Order Date</th>
                            <th>Status</th>
                            <th style="text-align: right;">Amount</th>
                        </tr>
                    </thead>
                    <tbody id="pdRecentOrdersBody">
                        @forelse($dashboardData['recent_orders'] as $po)
                        <tr>
                            <td style="font-weight: 600; color: #0F172A;">{{ $po['po_no'] }}</td>
                            <td>{{ $po['vendor'] }}</td>
                            <td style="color: #64748B;">{{ $po['date'] }}</td>
                            <td><span class="kan-pd-badge {{ $po['status_class'] }}">{{ $po['status'] }}</span></td>
                            <td style="text-align: right; font-weight: 600; color: #0F172A;">{{ $po['amount_formatted'] }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #64748B; padding: 24px !important;">No purchase orders found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Purchase vs Expense -->
        <div class="kan-pd-card">
            <div class="kan-pd-card-head">
                <h2 class="kan-pd-card-title">Purchase vs Expense</h2>
                <div class="kan-pd-legend">
                    <span class="kan-pd-legend-item"><span class="kan-pd-dot" style="background: #2563EB;"></span> Purchases</span>
                    <span class="kan-pd-legend-item"><span class="kan-pd-dot" style="background: #10B981;"></span> Expenses</span>
                </div>
            </div>
            <div class="kan-pd-chart-box" id="pdBarBox">
                <svg class="kan-pd-chart-svg" id="pdBarSvg" viewBox="0 0 380 205" preserveAspectRatio="none"></svg>
                <div class="kan-pd-tooltip" id="pdBarTooltip">
                    <div class="kan-pd-tooltip-val" id="pdBarTipVal"></div>
                    <div class="kan-pd-tooltip-dt" id="pdBarTipDt"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function() {
    var pdData = @json($dashboardData);
    var pdDataUrl = "{{ route('purchase.dashboard.data') }}";

    function esc(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function fmtInr(n) {
        var num = Math.round(parseFloat(n) || 0);
        return '₹ ' + num.toLocaleString('en-IN');
    }

    function fmtAxisL(v) {
        if (v >= 100000) return Math.round(v / 100000) + 'L';
        if (v >= 1000) return Math.round(v / 1000) + 'K';
        return String(Math.round(v));
    }

    window.togglePdPeriodMenu = function(e) {
        if (e) e.stopPropagation();
        var menu = document.getElementById('pdPeriodMenu');
        if (menu) menu.classList.toggle('open');
    };

    window.selectPdPeriod = function(period, itemEl) {
        var menu = document.getElementById('pdPeriodMenu');
        if (menu) {
            menu.querySelectorAll('.kan-pd-dd-item').forEach(function(it) {
                it.classList.toggle('active', it === itemEl);
            });
            menu.classList.remove('open');
        }
        var lbl = document.getElementById('pdPeriodLabel');
        if (lbl && itemEl) lbl.textContent = itemEl.querySelector('span').textContent;

        fetch(pdDataUrl + '?period=' + encodeURIComponent(period), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        }).then(function(r) { return r.json(); }).then(function(data) {
            pdData = data;
            updatePdView(data);
        }).catch(function() {});
    };

    function updatePdView(data) {
        var k = data.kpis || {};
        document.getElementById('pdKpiPurchases').textContent = k.total_purchases_formatted || '₹ 0';
        document.getElementById('pdKpiOrders').textContent = k.purchase_orders_formatted || '₹ 0';
        document.getElementById('pdKpiReceived').textContent = k.received_goods_formatted || '₹ 0';
        document.getElementById('pdKpiPending').textContent = k.pending_bills_formatted || '₹ 0';
        document.getElementById('pdDonutCenter').textContent = k.total_purchases_compact || '₹ 0';

        renderTrendChart(data.trend);
        renderCategoryDonut(data.categories);
        renderTopVendors(data.top_vendors);
        renderPurchaseVsExpense(data.purchase_vs_expense);
    }

    function renderTrendChart(trend) {
        var svg = document.getElementById('pdTrendSvg');
        var box = document.getElementById('pdTrendBox');
        var tip = document.getElementById('pdTrendTooltip');
        if (!svg || !trend || !trend.current || !trend.current.length) return;

        var W = 520, H = 205, padL = 34, padR = 14, padT = 14, padB = 26;
        var plotW = W - padL - padR, plotH = H - padT - padB;
        var curr = trend.current, prev = trend.previous || [];
        var maxVal = Math.max(100000, Math.max.apply(null, curr.concat(prev)) * 1.15);
        var step = Math.ceil(maxVal / 4 / 10000) * 10000;
        var yMax = Math.max(step * 4, 400000);

        var html = '<defs><linearGradient id="pdTrendGrad" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#2563EB" stop-opacity="0.20"/><stop offset="100%" stop-color="#2563EB" stop-opacity="0.01"/></linearGradient></defs>';

        for (var g = 0; g <= 4; g++) {
            var val = g * (yMax / 4);
            var y = padT + plotH - (g / 4) * plotH;
            html += '<line x1="' + padL + '" y1="' + y + '" x2="' + (W - padR) + '" y2="' + y + '" stroke="#F1F5F9" stroke-width="1"/>';
            html += '<text x="' + (padL - 7) + '" y="' + (y + 3) + '" text-anchor="end" font-size="10" fill="#64748B">' + fmtAxisL(val) + '</text>';
        }

        function pts(arr) {
            return arr.map(function(v, i) {
                var x = padL + (i / Math.max(1, arr.length - 1)) * plotW;
                var y = padT + plotH - (Math.max(0, v) / yMax) * plotH;
                return [x, y];
            });
        }

        var cPts = pts(curr);
        var pPts = pts(prev.length ? prev : curr);

        if (pPts.length) {
            var pD = pPts.map(function(p, i) { return (i === 0 ? 'M' : 'L') + p[0].toFixed(1) + ',' + p[1].toFixed(1); }).join(' ');
            html += '<path d="' + pD + '" fill="none" stroke="#93C5FD" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>';
            pPts.forEach(function(p) {
                html += '<circle cx="' + p[0].toFixed(1) + '" cy="' + p[1].toFixed(1) + '" r="2.2" fill="#93C5FD"/>';
            });
        }

        if (cPts.length) {
            var cD = cPts.map(function(p, i) { return (i === 0 ? 'M' : 'L') + p[0].toFixed(1) + ',' + p[1].toFixed(1); }).join(' ');
            var areaD = cD + ' L' + cPts[cPts.length - 1][0].toFixed(1) + ',' + (padT + plotH) + ' L' + cPts[0][0].toFixed(1) + ',' + (padT + plotH) + ' Z';
            html += '<path d="' + areaD + '" fill="url(#pdTrendGrad)"/>';
            html += '<path d="' + cD + '" fill="none" stroke="#2563EB" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>';
            cPts.forEach(function(p, i) {
                html += '<circle class="pd-pt" data-idx="' + i + '" cx="' + p[0].toFixed(1) + '" cy="' + p[1].toFixed(1) + '" r="3" fill="#2563EB" stroke="#FFFFFF" stroke-width="1.2" style="cursor:pointer;"/>';
            });
        }

        var labelIdxs = [0, 3, 6, 10, curr.length - 1];
        labelIdxs.forEach(function(idx) {
            if (trend.labels[idx] && cPts[idx]) {
                html += '<text x="' + cPts[idx][0].toFixed(1) + '" y="' + (H - 6) + '" text-anchor="middle" font-size="10" fill="#64748B">' + esc(trend.labels[idx]) + '</text>';
            }
        });

        svg.innerHTML = html;

        svg.querySelectorAll('.pd-pt').forEach(function(dot) {
            dot.addEventListener('mouseenter', function() {
                var i = parseInt(this.getAttribute('data-idx'), 10);
                document.getElementById('pdTrendTipVal').textContent = fmtInr(curr[i]);
                document.getElementById('pdTrendTipDt').textContent = (trend.dates_full && trend.dates_full[i]) ? trend.dates_full[i] : (trend.labels[i] || '');
                tip.style.display = 'block';
                var boxRect = box.getBoundingClientRect();
                var dotRect = this.getBoundingClientRect();
                tip.style.left = Math.max(8, Math.min(boxRect.width - 110, (dotRect.left - boxRect.left) - 45)) + 'px';
                tip.style.top = Math.max(0, (dotRect.top - boxRect.top) - 48) + 'px';
            });
            dot.addEventListener('mouseleave', function() { tip.style.display = 'none'; });
        });
    }

    function renderCategoryDonut(cats) {
        var svg = document.getElementById('pdDonutSvg');
        var list = document.getElementById('pdCategoryList');
        if (!svg || !list) return;
        if (!cats || !cats.length) {
            svg.innerHTML = '<circle cx="75" cy="75" r="54" fill="none" stroke="#E2E8F0" stroke-width="22"/>';
            list.innerHTML = '<div style="font-size:11.5px;color:#64748B;">No category data in this period.</div>';
            return;
        }
        var r = 54, cx = 75, cy = 75, circ = 2 * Math.PI * r, offset = 0;
        var svgHtml = '', listHtml = '';
        cats.forEach(function(c) {
            var seg = (c.pct / 100) * circ;
            svgHtml += '<circle cx="' + cx + '" cy="' + cy + '" r="' + r + '" fill="none" stroke="' + c.color + '" stroke-width="22" stroke-dasharray="' + seg.toFixed(2) + ' ' + circ.toFixed(2) + '" stroke-dashoffset="' + (-offset).toFixed(2) + '" transform="rotate(-90 ' + cx + ' ' + cy + ')"/>';
            offset += seg;
            listHtml += '<div class="kan-pd-cat-row">' +
                '<div class="kan-pd-cat-left"><span class="kan-pd-dot" style="background:' + c.color + ';"></span><span class="kan-pd-cat-name">' + esc(c.name) + '</span></div>' +
                '<span class="kan-pd-cat-pct">' + c.pct + '%</span>' +
            '</div>';
        });
        svg.innerHTML = svgHtml;
        list.innerHTML = listHtml;
    }

    function renderTopVendors(vendors) {
        var box = document.getElementById('pdTopVendorsList');
        if (!box) return;
        if (!vendors || !vendors.length) {
            box.innerHTML = '<div style="font-size:12px;color:#64748B;padding:24px 0;text-align:center;">No vendor purchases in this period.</div>';
            return;
        }
        var html = '';
        vendors.forEach(function(v) {
            html += '<div class="kan-pd-vendor-item">' +
                '<div class="kan-pd-vendor-top">' +
                    '<div class="kan-pd-vendor-name"><span class="kan-pd-vendor-rank">' + v.rank + '</span><span>' + esc(v.name) + '</span></div>' +
                    '<div class="kan-pd-vendor-stats"><span class="kan-pd-vendor-amt">' + esc(v.amount_formatted) + '</span><span class="kan-pd-vendor-pct">' + v.pct + '%</span></div>' +
                '</div>' +
                '<div class="kan-pd-bar-track"><div class="kan-pd-bar-fill" style="width:' + Math.min(100, Math.max(4, v.pct)) + '%; background:' + v.color + ';"></div></div>' +
            '</div>';
        });
        box.innerHTML = html;
    }

    function renderPurchaseVsExpense(pve) {
        var svg = document.getElementById('pdBarSvg');
        var box = document.getElementById('pdBarBox');
        var tip = document.getElementById('pdBarTooltip');
        if (!svg || !pve || !pve.labels || !pve.labels.length) return;

        var W = 380, H = 205, padL = 32, padR = 10, padT = 14, padB = 26;
        var plotW = W - padL - padR, plotH = H - padT - padB;
        var allVals = (pve.purchases || []).concat(pve.expenses || []);
        var maxVal = Math.max(100000, Math.max.apply(null, allVals) * 1.15);
        var step = Math.ceil(maxVal / 4 / 10000) * 10000;
        var yMax = Math.max(step * 4, 400000);

        var html = '';
        for (var g = 0; g <= 4; g++) {
            var val = g * (yMax / 4);
            var y = padT + plotH - (g / 4) * plotH;
            html += '<line x1="' + padL + '" y1="' + y + '" x2="' + (W - padR) + '" y2="' + y + '" stroke="#F1F5F9" stroke-width="1"/>';
            html += '<text x="' + (padL - 6) + '" y="' + (y + 3) + '" text-anchor="end" font-size="10" fill="#64748B">' + fmtAxisL(val) + '</text>';
        }

        var count = pve.labels.length;
        var groupW = plotW / count;
        var barW = Math.min(18, groupW * 0.28);
        var gap = 4;

        pve.labels.forEach(function(lbl, i) {
            var pVal = pve.purchases[i] || 0;
            var eVal = pve.expenses[i] || 0;
            var pH = (pVal / yMax) * plotH;
            var eH = (eVal / yMax) * plotH;
            var cx = padL + groupW * i + groupW / 2;

            html += '<rect class="pd-bar" data-lbl="' + esc(lbl) + ' Purchases" data-val="' + pVal + '" x="' + (cx - barW - gap / 2).toFixed(1) + '" y="' + (padT + plotH - pH).toFixed(1) + '" width="' + barW + '" height="' + Math.max(2, pH).toFixed(1) + '" rx="3" fill="#2563EB" style="cursor:pointer;"/>';
            html += '<rect class="pd-bar" data-lbl="' + esc(lbl) + ' Expenses" data-val="' + eVal + '" x="' + (cx + gap / 2).toFixed(1) + '" y="' + (padT + plotH - eH).toFixed(1) + '" width="' + barW + '" height="' + Math.max(2, eH).toFixed(1) + '" rx="3" fill="#10B981" style="cursor:pointer;"/>';
            html += '<text x="' + cx.toFixed(1) + '" y="' + (H - 6) + '" text-anchor="middle" font-size="10.5" fill="#64748B">' + esc(lbl) + '</text>';
        });

        svg.innerHTML = html;

        svg.querySelectorAll('.pd-bar').forEach(function(bar) {
            bar.addEventListener('mouseenter', function() {
                document.getElementById('pdBarTipVal').textContent = fmtInr(this.getAttribute('data-val'));
                document.getElementById('pdBarTipDt').textContent = this.getAttribute('data-lbl');
                tip.style.display = 'block';
                var boxRect = box.getBoundingClientRect();
                var bRect = this.getBoundingClientRect();
                tip.style.left = Math.max(6, Math.min(boxRect.width - 110, (bRect.left - boxRect.left) - 35)) + 'px';
                tip.style.top = Math.max(0, (bRect.top - boxRect.top) - 44) + 'px';
            });
            bar.addEventListener('mouseleave', function() { tip.style.display = 'none'; });
        });
    }

    function initPurchaseDashboard() {
        updatePdView(pdData);
        document.addEventListener('click', function(e) {
            if (!e.target.closest('#pdPeriodWrap')) {
                var m = document.getElementById('pdPeriodMenu');
                if (m) m.classList.remove('open');
            }
        }, true);
        document.addEventListener('pointerdown', function(e) {
            if (!e.target.closest('#pdPeriodWrap')) {
                var m = document.getElementById('pdPeriodMenu');
                if (m) m.classList.remove('open');
            }
        }, true);
    }

    if (document.readyState !== 'loading') initPurchaseDashboard();
    else document.addEventListener('DOMContentLoaded', initPurchaseDashboard);
})();
</script>
@endpush
