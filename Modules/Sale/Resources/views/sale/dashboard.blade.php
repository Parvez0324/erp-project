@extends('backEnd.master')

@section('mainContent')
<div class="kan-sd-page">
    <!-- Top Header Row -->
    <div class="kan-sd-header">
        <div class="kan-sd-title-wrap">
            <h1 class="kan-sd-title">Sales Dashboard</h1>
            <p class="kan-sd-subtitle">Track your sales performance and grow your business</p>
        </div>

        <div class="kan-sd-actions">
            <!-- Date Range Filter Dropdown -->
            <div class="kan-sd-dd-wrap" id="sdPeriodWrap">
                <button type="button" class="kan-sd-date-btn" id="sdPeriodBtn" onclick="toggleSdPeriodMenu(event)">
                    <i class="bi bi-calendar3" style="color: #475569; font-size: 13px;"></i>
                    <span id="sdPeriodLabel">{{ $dashboardData['period_label'] }} ({{ $dashboardData['range_text'] }})</span>
                    <i class="bi bi-chevron-down" style="color: #64748B; font-size: 11px; margin-left: 2px;"></i>
                </button>
                <div class="kan-sd-dd-menu" id="sdPeriodMenu">
                    <div class="kan-sd-dd-item {{ $period === 'this_month' ? 'active' : '' }}" data-period="this_month" onclick="selectSdPeriod('this_month', this)">
                        <span>This Month</span>
                        <i class="bi bi-check2"></i>
                    </div>
                    <div class="kan-sd-dd-item {{ $period === 'last_month' ? 'active' : '' }}" data-period="last_month" onclick="selectSdPeriod('last_month', this)">
                        <span>Last Month</span>
                        <i class="bi bi-check2"></i>
                    </div>
                    <div class="kan-sd-dd-item {{ $period === 'last_90' ? 'active' : '' }}" data-period="last_90" onclick="selectSdPeriod('last_90', this)">
                        <span>Last 90 Days</span>
                        <i class="bi bi-check2"></i>
                    </div>
                    <div class="kan-sd-dd-item {{ $period === 'this_year' ? 'active' : '' }}" data-period="this_year" onclick="selectSdPeriod('this_year', this)">
                        <span>This Year</span>
                        <i class="bi bi-check2"></i>
                    </div>
                    <div class="kan-sd-dd-item {{ $period === 'all_time' ? 'active' : '' }}" data-period="all_time" onclick="selectSdPeriod('all_time', this)">
                        <span>All Time</span>
                        <i class="bi bi-check2"></i>
                    </div>
                </div>
            </div>

            <!-- Export Report CTA -->
            <a href="{{ route('sale.dashboard.export', ['period' => $period]) }}" id="sdExportBtn" class="kan-sd-export-btn">
                <i class="bi bi-download"></i>
                <span>Export Report</span>
            </a>
        </div>
    </div>

    <!-- Row 1: 4 Equal KPI Metric Cards -->
    <div class="kan-sd-kpi-grid">
        <!-- KPI 1: Total Sales -->
        <div class="kan-sd-kpi-card">
            <div class="kan-sd-kpi-icon bg-blue">
                <i class="bi bi-graph-up-arrow"></i>
            </div>
            <div class="kan-sd-kpi-body">
                <div class="kan-sd-kpi-label">Total Sales</div>
                <div class="kan-sd-kpi-value" id="kpiTotalSales">{{ $dashboardData['kpis']['total_sales_formatted'] }}</div>
                <div class="kan-sd-kpi-trend up" id="kpiSalesGrowth">
                    <i class="bi bi-arrow-up"></i> <span>{{ $dashboardData['kpis']['sales_growth'] }}%</span>
                </div>
            </div>
            <svg class="kan-sd-sparkline" viewBox="0 0 110 38" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="sdSparkBlue" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#2563EB" stop-opacity="0.22"/>
                        <stop offset="100%" stop-color="#2563EB" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <path d="M0,34 L16,31 L30,33 L46,24 L62,27 L78,18 L94,20 L110,8 L110,38 L0,38 Z" fill="url(#sdSparkBlue)"/>
                <path d="M0,34 L16,31 L30,33 L46,24 L62,27 L78,18 L94,20 L110,8" fill="none" stroke="#2563EB" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- KPI 2: Total Invoices -->
        <div class="kan-sd-kpi-card">
            <div class="kan-sd-kpi-icon bg-emerald">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div class="kan-sd-kpi-body">
                <div class="kan-sd-kpi-label">Total Invoices</div>
                <div class="kan-sd-kpi-value" id="kpiTotalInvoices">{{ $dashboardData['kpis']['total_invoices_formatted'] }}</div>
                <div class="kan-sd-kpi-trend up" id="kpiInvoicesGrowth">
                    <i class="bi bi-arrow-up"></i> <span>{{ $dashboardData['kpis']['invoices_growth'] }}%</span>
                </div>
            </div>
            <svg class="kan-sd-sparkline" viewBox="0 0 110 38" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="sdSparkGreen" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.22"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <path d="M0,35 L18,32 L34,27 L50,30 L68,21 L84,23 L98,12 L110,14 L110,38 L0,38 Z" fill="url(#sdSparkGreen)"/>
                <path d="M0,35 L18,32 L34,27 L50,30 L68,21 L84,23 L98,12 L110,14" fill="none" stroke="#10B981" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- KPI 3: Total Orders -->
        <div class="kan-sd-kpi-card">
            <div class="kan-sd-kpi-icon bg-purple">
                <i class="bi bi-bag-check-fill"></i>
            </div>
            <div class="kan-sd-kpi-body">
                <div class="kan-sd-kpi-label">Total Orders</div>
                <div class="kan-sd-kpi-value" id="kpiTotalOrders">{{ $dashboardData['kpis']['total_orders_formatted'] }}</div>
                <div class="kan-sd-kpi-trend up" id="kpiOrdersGrowth">
                    <i class="bi bi-arrow-up"></i> <span>{{ $dashboardData['kpis']['orders_growth'] }}%</span>
                </div>
            </div>
            <svg class="kan-sd-sparkline" viewBox="0 0 110 38" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="sdSparkPurple" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#7C3AED" stop-opacity="0.22"/>
                        <stop offset="100%" stop-color="#7C3AED" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <path d="M0,36 L20,33 L36,34 L52,25 L68,28 L84,18 L98,11 L110,13 L110,38 L0,38 Z" fill="url(#sdSparkPurple)"/>
                <path d="M0,36 L20,33 L36,34 L52,25 L68,28 L84,18 L98,11 L110,13" fill="none" stroke="#7C3AED" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- KPI 4: Average Order Value -->
        <div class="kan-sd-kpi-card">
            <div class="kan-sd-kpi-icon bg-amber">
                <span style="font-size: 18px; font-weight: 700; color: #FFFFFF; line-height: 1;">₹</span>
            </div>
            <div class="kan-sd-kpi-body">
                <div class="kan-sd-kpi-label">Average Order Value</div>
                <div class="kan-sd-kpi-value" id="kpiAov">{{ $dashboardData['kpis']['aov_formatted'] }}</div>
                <div class="kan-sd-kpi-trend amber" id="kpiAovGrowth">
                    <i class="bi bi-arrow-up"></i> <span>{{ $dashboardData['kpis']['aov_growth'] }}%</span>
                </div>
            </div>
            <svg class="kan-sd-sparkline" viewBox="0 0 110 38" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="sdSparkAmber" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#F59E0B" stop-opacity="0.22"/>
                        <stop offset="100%" stop-color="#F59E0B" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <path d="M0,35 L18,32 L34,34 L52,26 L68,29 L86,15 L98,19 L110,11 L110,38 L0,38 Z" fill="url(#sdSparkAmber)"/>
                <path d="M0,35 L18,32 L34,34 L52,26 L68,29 L86,15 L98,19 L110,11" fill="none" stroke="#F59E0B" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <!-- Row 2: Sales Trend Chart + Top Customers -->
    <div class="kan-sd-mid-grid">
        <!-- Left: Sales Trend Interactive Chart -->
        <div class="kan-sd-card kan-sd-trend-card">
            <div class="kan-sd-card-head">
                <h2 class="kan-sd-card-title">Sales Trend</h2>
                <div class="kan-sd-legend-inline">
                    <span class="kan-sd-leg-item"><i class="dot-blue"></i> This Month</span>
                    <span class="kan-sd-leg-item"><i class="dot-light"></i> Last Month</span>
                </div>
            </div>
            <div class="kan-sd-trend-wrap" id="sdTrendWrap">
                <svg id="sdTrendSvg" class="kan-sd-trend-svg" viewBox="0 0 760 175"></svg>
                <div id="sdTrendTooltip" class="kan-sd-trend-tooltip">
                    <div class="tt-val" id="sdTtVal">₹0</div>
                    <div class="tt-date" id="sdTtDate">-</div>
                </div>
            </div>
        </div>

        <!-- Right: Top Customers -->
        <div class="kan-sd-card">
            <div class="kan-sd-card-head">
                <h2 class="kan-sd-card-title">Top Customers</h2>
                <a href="{{ url('sale/customers') }}" class="kan-sd-view-all">View All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="kan-sd-top-cust-list" id="sdTopCustomersList">
                @forelse($dashboardData['top_customers'] as $tc)
                    <div class="kan-sd-cust-row">
                        <div class="kan-sd-cust-left">
                            @if($tc['is_others'])
                                <span class="kan-sd-cust-avatar others"><i class="bi bi-people-fill"></i></span>
                            @else
                                <span class="kan-sd-cust-avatar" style="background: {{ $tc['color'] }};">{{ $tc['initial'] }}</span>
                            @endif
                            <span class="kan-sd-cust-name" title="{{ $tc['name'] }}">{{ $tc['name'] }}</span>
                        </div>
                        <div class="kan-sd-cust-right">
                            <span class="kan-sd-cust-amt">{{ $tc['amount_formatted'] }}</span>
                            <span class="kan-sd-cust-pct">{{ number_format($tc['pct'], 1) }}%</span>
                        </div>
                    </div>
                @empty
                    <div class="kan-sd-empty-mini">No customer sales recorded for this period.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Row 3: Recent Sales Orders + Sales by Product Category + Recent Activities -->
    <div class="kan-sd-bottom-grid">
        <!-- Left: Recent Sales Orders -->
        <div class="kan-sd-card">
            <div class="kan-sd-card-head">
                <h2 class="kan-sd-card-title">Recent Sales Orders</h2>
                <a href="{{ url('sale/invoices') }}" class="kan-sd-view-all">View All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="kan-sd-orders-wrap">
                <table class="kan-sd-orders-table">
                    <thead>
                        <tr>
                            <th>Order No.</th>
                            <th>Customer</th>
                            <th>Order Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="sdRecentOrdersBody">
                        @forelse($dashboardData['recent_orders'] as $ord)
                            <tr>
                                <td>
                                    <a href="{{ url('sale/invoices') }}" class="kan-sd-order-no">
                                        <i class="bi bi-file-earmark-text"></i>
                                        <span>{{ $ord['order_no'] }}</span>
                                    </a>
                                </td>
                                <td class="kan-sd-order-cust">{{ $ord['customer'] }}</td>
                                <td class="kan-sd-order-date">{{ $ord['order_date'] }}</td>
                                <td class="kan-sd-order-amt">{{ $ord['amount_formatted'] }}</td>
                                <td>
                                    <span class="kan-sd-status-pill st-{{ $ord['status_class'] }}">{{ $ord['status'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="kan-sd-empty-mini">No recent orders in this period.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Middle: Sales by Product Category Donut -->
        <div class="kan-sd-card" style="overflow: visible;">
            <div class="kan-sd-card-head">
                <h2 class="kan-sd-card-title">Sales by Product Category</h2>
            </div>
            <div class="kan-sd-cat-body" id="sdCatBody" style="position: relative;">
                <div id="sdCatTooltip" class="kan-sd-cat-tooltip" role="tooltip">
                    <span class="ct-dot" id="sdCtDot"></span>
                    <span class="ct-name" id="sdCtName"></span>
                    <span class="ct-pct" id="sdCtPct"></span>
                    <span class="ct-amt" id="sdCtAmt"></span>
                </div>
                <div class="kan-sd-donut-box">
                    <svg class="kan-sd-donut-svg" viewBox="0 0 120 120" id="sdCategoryDonut">
                        <!-- Rendered dynamically -->
                    </svg>
                    <div class="kan-sd-donut-center">
                        <div class="dc-val" id="sdDonutCenterVal">{{ $dashboardData['kpis']['total_sales_compact'] }}</div>
                        <div class="dc-lbl">Total Sales</div>
                    </div>
                </div>
                <div class="kan-sd-cat-legend" id="sdCategoryLegend">
                    @foreach($dashboardData['categories'] as $cat)
                        <div class="kan-sd-cat-row" data-cat="{{ $cat['name'] }}" data-pct="{{ $cat['pct'] }}%" data-amt="{{ $cat['amount_formatted'] }}" data-color="{{ $cat['color'] }}">
                            <span class="kan-sd-cat-dot" style="background: {{ $cat['color'] }};"></span>
                            <span class="kan-sd-cat-name">{{ $cat['name'] }}</span>
                            <span class="kan-sd-cat-pct">{{ $cat['pct'] }}%</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right: Recent Activities -->
        <div class="kan-sd-card">
            <div class="kan-sd-card-head">
                <h2 class="kan-sd-card-title">Recent Activities</h2>
                <a href="{{ url('sale/invoices') }}" class="kan-sd-view-all">View All <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="kan-sd-activity-list" id="sdActivitiesList">
                @forelse($dashboardData['activities'] as $act)
                    <div class="kan-sd-act-row">
                        <span class="kan-sd-act-icon" style="background: {{ $act['bg'] }}; color: {{ $act['color'] }};">
                            <i class="bi {{ $act['icon'] }}"></i>
                        </span>
                        <div class="kan-sd-act-content">
                            <div class="kan-sd-act-title">{{ $act['title'] }}</div>
                            <div class="kan-sd-act-sub">{{ $act['subtitle'] }}</div>
                        </div>
                    </div>
                @empty
                    <div class="kan-sd-empty-mini">No recent sales activity.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var sdData = @json($dashboardData);

    function escHtml(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function formatCompactVal(val) {
        val = Number(val) || 0;
        if (val >= 10000000) return '₹' + (val / 10000000).toFixed(2) + 'Cr';
        if (val >= 100000) return '₹' + (val / 100000).toFixed(1) + 'L';
        if (val >= 1000) return '₹' + (val / 1000).toFixed(1) + 'K';
        return '₹' + Math.round(val);
    }

    function renderTrendChart(trend) {
        var svg = document.getElementById('sdTrendSvg');
        var wrap = document.getElementById('sdTrendWrap');
        var tt = document.getElementById('sdTrendTooltip');
        var ttVal = document.getElementById('sdTtVal');
        var ttDate = document.getElementById('sdTtDate');
        if (!svg || !trend) return;

        var curr = trend.current || [];
        var prev = trend.previous || [];
        var labels = trend.labels || [];
        var fullDates = trend.dates_full || labels;
        var n = Math.max(curr.length, 2);

        var maxRaw = Math.max.apply(null, curr.concat(prev, [100000]));
        var yMax = Math.ceil(maxRaw / 50000) * 50000;
        if (yMax <= 0) yMax = 1500000;

        var W = (wrap && wrap.clientWidth > 200) ? wrap.clientWidth : 760;
        var H = (wrap && wrap.clientHeight > 100) ? wrap.clientHeight : 175;
        svg.setAttribute('viewBox', '0 0 ' + W + ' ' + H);
        var padL = 42, padR = 14, padT = 16, padB = 26;
        var plotW = W - padL - padR;
        var plotH = H - padT - padB;

        var html = '';
        html += '<defs><linearGradient id="sdTrendAreaFill" x1="0" y1="0" x2="0" y2="1">' +
                '<stop offset="0%" stop-color="#2563EB" stop-opacity="0.18"/>' +
                '<stop offset="100%" stop-color="#2563EB" stop-opacity="0.01"/>' +
                '</linearGradient></defs>';

        // Horizontal gridlines & Y-axis labels (4 ticks: 0, 1/3, 2/3, max)
        for (var g = 0; g <= 3; g++) {
            var frac = g / 3;
            var y = padT + plotH - (frac * plotH);
            var valTick = yMax * frac;
            var lbl = g === 0 ? '₹0' : formatCompactVal(valTick).replace('.0', '');
            html += '<line x1="' + padL + '" y1="' + y.toFixed(1) + '" x2="' + (W - padR) + '" y2="' + y.toFixed(1) + '" stroke="#E2E8F0" stroke-width="1"/>';
            html += '<text x="' + (padL - 8) + '" y="' + (y + 3.5).toFixed(1) + '" text-anchor="end" font-size="10.5" fill="#64748B">' + lbl + '</text>';
        }

        // Left Y-axis vertical spine
        html += '<line x1="' + padL + '" y1="' + padT + '" x2="' + padL + '" y2="' + (padT + plotH) + '" stroke="#CBD5E1" stroke-width="1"/>';

        var ptsCurr = [];
        var ptsPrev = [];
        var peakIdx = 0;
        var peakVal = -1;

        for (var i = 0; i < n; i++) {
            var x = padL + (i / Math.max(1, n - 1)) * plotW;
            var cVal = Number(curr[i] || 0);
            var pVal = Number(prev[i] || 0);
            var yc = padT + plotH - ((cVal / yMax) * plotH);
            var yp = padT + plotH - ((pVal / yMax) * plotH);
            ptsCurr.push({ x: x, y: yc, val: cVal, label: labels[i] || '', fullDate: fullDates[i] || '' });
            ptsPrev.push({ x: x, y: yp });
            if (cVal >= peakVal) {
                peakVal = cVal;
                peakIdx = i;
            }
        }

        // Previous month line + dots
        var prevPath = ptsPrev.map(function(p, idx) { return (idx === 0 ? 'M' : 'L') + p.x.toFixed(1) + ',' + p.y.toFixed(1); }).join(' ');
        html += '<path d="' + prevPath + '" fill="none" stroke="#CBD5E1" stroke-width="1.6"/>';
        ptsPrev.forEach(function(p) {
            html += '<circle cx="' + p.x.toFixed(1) + '" cy="' + p.y.toFixed(1) + '" r="2.6" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="1.5"/>';
        });

        // Current month area + line
        var currLine = ptsCurr.map(function(p, idx) { return (idx === 0 ? 'M' : 'L') + p.x.toFixed(1) + ',' + p.y.toFixed(1); }).join(' ');
        var currArea = currLine + ' L' + ptsCurr[ptsCurr.length - 1].x.toFixed(1) + ',' + (padT + plotH) + ' L' + ptsCurr[0].x.toFixed(1) + ',' + (padT + plotH) + ' Z';
        html += '<path d="' + currArea + '" fill="url(#sdTrendAreaFill)"/>';
        html += '<path d="' + currLine + '" fill="none" stroke="#2563EB" stroke-width="2.2" stroke-linejoin="round"/>';

        // Vertical dashed crosshair (hidden until hover)
        html += '<line id="sdCrosshair" x1="0" y1="0" x2="0" y2="' + (padT + plotH) + '" stroke="#CBD5E1" stroke-width="1.2" stroke-dasharray="3,3" style="opacity:0;transition:opacity 0.12s ease;"/>';

        // X-axis tick labels (5 evenly spaced)
        var labelIndices = [0, Math.floor(n * 0.25), Math.floor(n * 0.5), Math.floor(n * 0.75), n - 1];
        labelIndices.forEach(function(li) {
            if (ptsCurr[li] && labels[li]) {
                html += '<text x="' + ptsCurr[li].x.toFixed(1) + '" y="' + (H - 8) + '" text-anchor="middle" font-size="10.5" fill="#64748B">' + escHtml(labels[li]) + '</text>';
            }
        });

        // Current month interactive nodes + invisible larger hover targets
        ptsCurr.forEach(function(p, idx) {
            html += '<circle class="sd-node-dot" data-idx="' + idx + '" cx="' + p.x.toFixed(1) + '" cy="' + p.y.toFixed(1) + '" r="3.4" fill="#FFFFFF" stroke="#2563EB" stroke-width="2" style="pointer-events:none;"/>';
            html += '<circle class="sd-node-hit" data-idx="' + idx + '" cx="' + p.x.toFixed(1) + '" cy="' + p.y.toFixed(1) + '" r="12" fill="transparent" style="cursor:pointer;"/>';
        });

        svg.innerHTML = html;

        function hideTrendTooltip() {
            if (tt) tt.style.opacity = '0';
            var ch = document.getElementById('sdCrosshair');
            if (ch) ch.style.opacity = '0';
            svg.querySelectorAll('.sd-node-dot').forEach(function(d) {
                d.setAttribute('r', '3.4');
                d.setAttribute('fill', '#FFFFFF');
            });
        }

        function showTrendTooltip(idx) {
            var p = ptsCurr[idx];
            if (!p || !tt || !ttVal || !ttDate) return;
            ttVal.innerText = formatCompactVal(p.val);
            ttDate.innerText = p.fullDate || p.label;
            var ch = document.getElementById('sdCrosshair');
            if (ch) {
                ch.setAttribute('x1', p.x.toFixed(1));
                ch.setAttribute('x2', p.x.toFixed(1));
                ch.setAttribute('y1', p.y.toFixed(1));
                ch.style.opacity = '1';
            }
            svg.querySelectorAll('.sd-node-dot').forEach(function(d) {
                var isAct = parseInt(d.getAttribute('data-idx'), 10) === idx;
                d.setAttribute('r', isAct ? '4.8' : '3.4');
                d.setAttribute('fill', isAct ? '#2563EB' : '#FFFFFF');
            });
            var leftPct = (p.x / W) * 100;
            var topPct = (p.y / H) * 100;
            tt.style.left = Math.min(86, Math.max(12, leftPct)) + '%';
            tt.style.top = Math.max(26, topPct - 8) + '%';
            tt.style.opacity = '1';
        }

        hideTrendTooltip();

        svg.querySelectorAll('.sd-node-hit').forEach(function(hit) {
            hit.addEventListener('mouseenter', function() {
                showTrendTooltip(parseInt(this.getAttribute('data-idx'), 10));
            });
        });
        svg.addEventListener('mouseleave', hideTrendTooltip);
        window.addEventListener('scroll', hideTrendTooltip, { passive: true });
    }

    function hideCatTooltip() {
        var ctt = document.getElementById('sdCatTooltip');
        if (ctt) ctt.classList.remove('show');
        document.querySelectorAll('.sd-cat-seg').forEach(function(s) {
            s.classList.remove('dimmed', 'active');
        });
        document.querySelectorAll('#sdCategoryLegend .kan-sd-cat-row').forEach(function(r) {
            r.classList.remove('active');
        });
    }

    function showCatTooltip(catName, pctText, amtText, color) {
        var ctt = document.getElementById('sdCatTooltip');
        if (!ctt) return;
        document.getElementById('sdCtDot').style.background = color;
        document.getElementById('sdCtName').innerText = catName;
        document.getElementById('sdCtPct').innerText = pctText;
        document.getElementById('sdCtAmt').innerText = amtText ? ('• ' + amtText) : '';
        ctt.classList.add('show');

        document.querySelectorAll('.sd-cat-seg').forEach(function(s) {
            var match = s.getAttribute('data-cat') === catName;
            s.classList.toggle('active', match);
            s.classList.toggle('dimmed', !match);
        });
        document.querySelectorAll('#sdCategoryLegend .kan-sd-cat-row').forEach(function(r) {
            r.classList.toggle('active', r.getAttribute('data-cat') === catName);
        });
    }

    function bindCategoryInteractions() {
        var body = document.getElementById('sdCatBody');
        document.querySelectorAll('.sd-cat-seg, #sdCategoryLegend .kan-sd-cat-row').forEach(function(el) {
            el.addEventListener('mouseenter', function() {
                showCatTooltip(
                    this.getAttribute('data-cat') || '',
                    this.getAttribute('data-pct') || '',
                    this.getAttribute('data-amt') || '',
                    this.getAttribute('data-color') || '#2563EB'
                );
            });
            el.addEventListener('mouseleave', hideCatTooltip);
        });
        if (body) body.addEventListener('mouseleave', hideCatTooltip);
        window.addEventListener('scroll', hideCatTooltip, { passive: true });
    }

    function renderCategoryDonut(categories, compactTotal) {
        var svg = document.getElementById('sdCategoryDonut');
        var centerVal = document.getElementById('sdDonutCenterVal');
        if (centerVal && compactTotal) centerVal.innerText = compactTotal;
        if (!svg || !categories || !categories.length) return;

        var r = 44;
        var C = 2 * Math.PI * r; // ~276.46
        var gap = categories.length > 1 ? 2.5 : 0;
        var offset = 0;
        var html = '<circle cx="60" cy="60" r="' + r + '" fill="none" stroke="#F1F5F9" stroke-width="19"/>';

        categories.forEach(function(cat) {
            var pct = Math.max(0, Number(cat.pct) || 0);
            var segLen = Math.max(0, (pct / 100) * C - gap);
            html += '<circle class="sd-cat-seg" data-cat="' + escHtml(cat.name) + '" data-pct="' + pct + '%" data-amt="' + escHtml(cat.amount_formatted || '') + '" data-color="' + escHtml(cat.color) + '" ' +
                    'cx="60" cy="60" r="' + r + '" fill="none" stroke="' + escHtml(cat.color) + '" stroke-width="19" ' +
                    'stroke-dasharray="' + segLen.toFixed(2) + ' ' + C.toFixed(2) + '" stroke-dashoffset="-' + offset.toFixed(2) + '" stroke-linecap="butt"/>';
            offset += (pct / 100) * C;
        });

        svg.innerHTML = html;
        bindCategoryInteractions();
    }

    window.toggleSdPeriodMenu = function(e) {
        if (e) e.stopPropagation();
        var menu = document.getElementById('sdPeriodMenu');
        if (menu) menu.classList.toggle('show');
    };

    document.addEventListener('click', function(e) {
        if (!e.target.closest('#sdPeriodWrap')) {
            var menu = document.getElementById('sdPeriodMenu');
            if (menu) menu.classList.remove('show');
        }
    });

    window.selectSdPeriod = function(period, itemEl) {
        var menu = document.getElementById('sdPeriodMenu');
        if (menu) {
            menu.querySelectorAll('.kan-sd-dd-item').forEach(function(el) { el.classList.remove('active'); });
            if (itemEl) itemEl.classList.add('active');
            menu.classList.remove('show');
        }

        var expBtn = document.getElementById('sdExportBtn');
        if (expBtn) expBtn.href = "{{ route('sale.dashboard.export') }}?period=" + encodeURIComponent(period);

        fetch("{{ route('sale.dashboard.data') }}?period=" + encodeURIComponent(period), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            if (!data || !data.kpis) return;
            sdData = data;
            var lbl = document.getElementById('sdPeriodLabel');
            if (lbl) lbl.innerText = data.period_label + ' (' + data.range_text + ')';

            document.getElementById('kpiTotalSales').innerText = data.kpis.total_sales_formatted;
            document.querySelector('#kpiSalesGrowth span').innerText = data.kpis.sales_growth + '%';
            document.getElementById('kpiTotalInvoices').innerText = data.kpis.total_invoices_formatted;
            document.querySelector('#kpiInvoicesGrowth span').innerText = data.kpis.invoices_growth + '%';
            document.getElementById('kpiTotalOrders').innerText = data.kpis.total_orders_formatted;
            document.querySelector('#kpiOrdersGrowth span').innerText = data.kpis.orders_growth + '%';
            document.getElementById('kpiAov').innerText = data.kpis.aov_formatted;
            document.querySelector('#kpiAovGrowth span').innerText = data.kpis.aov_growth + '%';

            renderTrendChart(data.trend);
            renderCategoryDonut(data.categories, data.kpis.total_sales_compact);

            // Top Customers
            var tcList = document.getElementById('sdTopCustomersList');
            if (tcList) {
                if (!data.top_customers.length) {
                    tcList.innerHTML = '<div class="kan-sd-empty-mini">No customer sales recorded for this period.</div>';
                } else {
                    tcList.innerHTML = data.top_customers.map(function(tc) {
                        var av = tc.is_others
                            ? '<span class="kan-sd-cust-avatar others"><i class="bi bi-people-fill"></i></span>'
                            : '<span class="kan-sd-cust-avatar" style="background:' + escHtml(tc.color) + ';">' + escHtml(tc.initial) + '</span>';
                        return '<div class="kan-sd-cust-row"><div class="kan-sd-cust-left">' + av +
                               '<span class="kan-sd-cust-name">' + escHtml(tc.name) + '</span></div>' +
                               '<div class="kan-sd-cust-right"><span class="kan-sd-cust-amt">' + escHtml(tc.amount_formatted) + '</span>' +
                               '<span class="kan-sd-cust-pct">' + Number(tc.pct).toFixed(1) + '%</span></div></div>';
                    }).join('');
                }
            }

            // Recent Orders
            var ordBody = document.getElementById('sdRecentOrdersBody');
            if (ordBody) {
                if (!data.recent_orders.length) {
                    ordBody.innerHTML = '<tr><td colspan="5" class="kan-sd-empty-mini">No recent orders in this period.</td></tr>';
                } else {
                    ordBody.innerHTML = data.recent_orders.map(function(o) {
                        return '<tr><td><a href="{{ url("sale/invoices") }}" class="kan-sd-order-no"><i class="bi bi-file-earmark-text"></i><span>' + escHtml(o.order_no) + '</span></a></td>' +
                               '<td class="kan-sd-order-cust">' + escHtml(o.customer) + '</td>' +
                               '<td class="kan-sd-order-date">' + escHtml(o.order_date) + '</td>' +
                               '<td class="kan-sd-order-amt">' + escHtml(o.amount_formatted) + '</td>' +
                               '<td><span class="kan-sd-status-pill st-' + escHtml(o.status_class) + '">' + escHtml(o.status) + '</span></td></tr>';
                    }).join('');
                }
            }

            // Category Legend
            var catLeg = document.getElementById('sdCategoryLegend');
            if (catLeg) {
                catLeg.innerHTML = data.categories.map(function(c) {
                    return '<div class="kan-sd-cat-row" data-cat="' + escHtml(c.name) + '" data-pct="' + c.pct + '%" data-amt="' + escHtml(c.amount_formatted || '') + '" data-color="' + escHtml(c.color) + '">' +
                           '<span class="kan-sd-cat-dot" style="background:' + escHtml(c.color) + ';"></span>' +
                           '<span class="kan-sd-cat-name">' + escHtml(c.name) + '</span>' +
                           '<span class="kan-sd-cat-pct">' + escHtml(c.pct) + '%</span></div>';
                }).join('');
                bindCategoryInteractions();
            }

            // Recent Activities
            var actList = document.getElementById('sdActivitiesList');
            if (actList) {
                if (!data.activities.length) {
                    actList.innerHTML = '<div class="kan-sd-empty-mini">No recent sales activity.</div>';
                } else {
                    actList.innerHTML = data.activities.map(function(a) {
                        return '<div class="kan-sd-act-row"><span class="kan-sd-act-icon" style="background:' + escHtml(a.bg) + ';color:' + escHtml(a.color) + ';"><i class="bi ' + escHtml(a.icon) + '"></i></span>' +
                               '<div class="kan-sd-act-content"><div class="kan-sd-act-title">' + escHtml(a.title) + '</div><div class="kan-sd-act-sub">' + escHtml(a.subtitle) + '</div></div></div>';
                    }).join('');
                }
            }
        });
    };

    function initSalesDashboard() {
        renderTrendChart(sdData.trend);
        renderCategoryDonut(sdData.categories, sdData.kpis.total_sales_compact);
    }

    if (document.readyState !== 'loading') {
        initSalesDashboard();
    } else {
        document.addEventListener('DOMContentLoaded', initSalesDashboard);
    }
})();
</script>

<style>
.kan-sd-page {
    padding: 10px 20px 12px 20px;
}
.kan-sd-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 10px;
    flex-wrap: wrap;
}
.kan-sd-title {
    font-size: 21px !important;
    font-weight: 700 !important;
    color: #0F172A !important;
    margin: 0 !important;
    line-height: 1.2 !important;
}
.kan-sd-subtitle {
    font-size: 12px !important;
    color: #64748B !important;
    margin: 2px 0 0 0 !important;
}
.kan-sd-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}
.kan-sd-dd-wrap {
    position: relative;
}
.kan-sd-date-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    height: 36px;
    padding: 0 13px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 500;
    color: #0F172A;
    cursor: pointer;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}
.kan-sd-date-btn:hover {
    border-color: #CBD5E1;
}
.kan-sd-dd-menu {
    display: none;
    position: absolute;
    top: calc(100% + 6px);
    right: 0;
    min-width: 185px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
    padding: 5px;
    z-index: 60;
}
.kan-sd-dd-menu.show {
    display: block;
}
.kan-sd-dd-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 7px 10px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 500;
    color: #334155;
    cursor: pointer;
}
.kan-sd-dd-item i {
    opacity: 0;
    color: #2563EB;
}
.kan-sd-dd-item:hover {
    background: #F8FAFC;
}
.kan-sd-dd-item.active {
    background: #EFF6FF;
    color: #1D4ED8;
    font-weight: 600;
}
.kan-sd-dd-item.active i {
    opacity: 1;
}
.kan-sd-export-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 36px;
    padding: 0 15px;
    background: #2563EB;
    color: #FFFFFF !important;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none !important;
    box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
    transition: background 0.15s ease;
}
.kan-sd-export-btn:hover {
    background: #1D4ED8;
}

/* Row 1: 4 KPI Cards */
.kan-sd-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 12px;
}
.kan-sd-kpi-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 11px 14px;
    display: flex;
    align-items: center;
    gap: 12px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    min-height: 78px;
}
.kan-sd-kpi-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #FFFFFF;
    font-size: 18px;
    flex-shrink: 0;
}
.kan-sd-kpi-icon.bg-blue { background: linear-gradient(135deg, #2563EB, #1D4ED8); }
.kan-sd-kpi-icon.bg-emerald { background: linear-gradient(135deg, #10B981, #059669); }
.kan-sd-kpi-icon.bg-purple { background: linear-gradient(135deg, #8B5CF6, #6D28D9); }
.kan-sd-kpi-icon.bg-amber { background: linear-gradient(135deg, #F59E0B, #D97706); }
.kan-sd-kpi-body {
    position: relative;
    z-index: 2;
    min-width: 0;
}
.kan-sd-kpi-label {
    font-size: 11.5px;
    font-weight: 500;
    color: #64748B;
    line-height: 1.2;
}
.kan-sd-kpi-value {
    font-size: 21px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.25;
    margin: 2px 0;
}
.kan-sd-kpi-trend {
    font-size: 11.5px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 2px;
}
.kan-sd-kpi-trend.up { color: #10B981; }
.kan-sd-kpi-trend.amber { color: #D97706; }
.kan-sd-sparkline {
    position: absolute;
    right: 0;
    bottom: 0;
    width: 115px;
    height: 40px;
    pointer-events: none;
    opacity: 0.9;
}

/* Shared Card Chrome */
.kan-sd-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 11px 14px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    display: flex;
    flex-direction: column;
}
.kan-sd-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 6px;
}
.kan-sd-card-title {
    font-size: 14px !important;
    font-weight: 700 !important;
    color: #0F172A !important;
    margin: 0 !important;
}
.kan-sd-view-all {
    font-size: 11.5px;
    font-weight: 600;
    color: #2563EB !important;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.kan-sd-view-all:hover {
    text-decoration: underline !important;
}

/* Row 2: Mid Grid */
.kan-sd-mid-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.85fr) minmax(300px, 1fr);
    gap: 12px;
    margin-bottom: 12px;
}
.kan-sd-legend-inline {
    display: flex;
    align-items: center;
    gap: 14px;
    font-size: 11.5px;
    color: #475569;
    font-weight: 500;
}
.kan-sd-leg-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.kan-sd-leg-item i {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}
.kan-sd-leg-item i.dot-blue { background: #2563EB; }
.kan-sd-leg-item i.dot-light { background: #CBD5E1; }
.kan-sd-trend-wrap {
    position: relative;
    width: 100%;
    height: 175px;
}
.kan-sd-trend-svg {
    width: 100%;
    height: 100%;
    display: block;
}
.kan-sd-trend-tooltip {
    position: absolute;
    transform: translate(-50%, -100%);
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    padding: 6px 10px;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.15s ease, left 0.12s ease, top 0.12s ease;
    white-space: nowrap;
}
.kan-sd-trend-tooltip .tt-val {
    font-size: 12.5px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.2;
}
.kan-sd-trend-tooltip .tt-date {
    font-size: 10.5px;
    color: #64748B;
}

/* Top Customers */
.kan-sd-top-cust-list {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex: 1;
}
.kan-sd-cust-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px solid #F1F5F9;
    gap: 10px;
}
.kan-sd-cust-row:last-child {
    border-bottom: none;
    padding-bottom: 2px;
}
.kan-sd-cust-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}
.kan-sd-cust-avatar {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    color: #FFFFFF;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.kan-sd-cust-avatar.others {
    background: #F1F5F9;
    color: #64748B;
}
.kan-sd-cust-name {
    font-size: 12.5px;
    font-weight: 500;
    color: #1E293B;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.kan-sd-cust-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}
.kan-sd-cust-amt {
    font-size: 12.5px;
    font-weight: 700;
    color: #0F172A;
}
.kan-sd-cust-pct {
    background: #EFF6FF;
    color: #2563EB;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 6px;
    min-width: 46px;
    text-align: center;
}

/* Row 3: Bottom 3-Column Grid */
.kan-sd-bottom-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.65fr) minmax(0, 1.25fr) minmax(0, 0.95fr);
    gap: 12px;
}
.kan-sd-orders-wrap {
    overflow-x: hidden;
}
.kan-sd-orders-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}
.kan-sd-orders-table th {
    font-size: 10.5px !important;
    font-weight: 600 !important;
    color: #64748B !important;
    background: #F8FAFC !important;
    text-align: left !important;
    padding: 4px 5px !important;
    height: 24px !important;
    line-height: 1.2 !important;
    border-bottom: 1px solid #E2E8F0 !important;
    white-space: nowrap !important;
}
.kan-sd-orders-table td {
    font-size: 11px !important;
    color: #334155 !important;
    padding: 3px 5px !important;
    height: 26px !important;
    line-height: 1.2 !important;
    border-bottom: 1px solid #F1F5F9 !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    vertical-align: middle !important;
}
.kan-sd-orders-table th:nth-child(1), .kan-sd-orders-table td:nth-child(1) { width: 21%; }
.kan-sd-orders-table th:nth-child(2), .kan-sd-orders-table td:nth-child(2) { width: 25%; }
.kan-sd-orders-table th:nth-child(3), .kan-sd-orders-table td:nth-child(3) { width: 22%; }
.kan-sd-orders-table th:nth-child(4), .kan-sd-orders-table td:nth-child(4) { width: 17%; }
.kan-sd-orders-table th:nth-child(5), .kan-sd-orders-table td:nth-child(5) { width: 15%; text-align: right !important; }
.kan-sd-orders-table tr:last-child td {
    border-bottom: none;
}
.kan-sd-order-no {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #0F172A !important;
    font-weight: 600;
    text-decoration: none !important;
}
.kan-sd-order-no i {
    color: #2563EB;
}
.kan-sd-order-amt {
    font-weight: 600;
    color: #0F172A;
}
.kan-sd-status-pill {
    display: inline-block !important;
    padding: 2px 8px !important;
    border-radius: 999px !important;
    font-size: 10.5px !important;
    font-weight: 600 !important;
    line-height: 1.25 !important;
}
.kan-sd-status-pill.st-confirmed { background: #ECFDF5; color: #059669; }
.kan-sd-status-pill.st-pending { background: #FEF3C7; color: #D97706; }
.kan-sd-status-pill.st-delivered { background: #EDE9FE; color: #7C3AED; }

/* Donut Category Card */
.kan-sd-cat-body {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex: 1;
    padding: 0;
}
.kan-sd-donut-box {
    position: relative;
    width: 146px;
    height: 146px;
    flex-shrink: 0;
}
.kan-sd-donut-svg {
    width: 100%;
    height: 100%;
    transform: rotate(-90deg);
    overflow: visible;
}
.sd-cat-seg {
    cursor: pointer;
    transition: stroke-width 0.16s ease, opacity 0.16s ease;
}
.sd-cat-seg.dimmed {
    opacity: 0.32;
}
.sd-cat-seg.active {
    stroke-width: 22;
}
.kan-sd-cat-tooltip {
    position: absolute;
    top: -38px;
    left: 50%;
    transform: translateX(-50%) translateY(4px);
    background: #0F172A;
    color: #FFFFFF;
    padding: 5px 10px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    box-shadow: 0 8px 18px rgba(15, 23, 42, 0.22);
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.14s ease, transform 0.14s ease;
    z-index: 30;
}
.kan-sd-cat-tooltip.show {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
}
.kan-sd-cat-tooltip .ct-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}
.kan-sd-cat-tooltip .ct-pct {
    color: #60A5FA;
}
.kan-sd-cat-tooltip .ct-amt {
    color: #CBD5E1;
    font-weight: 500;
}
.kan-sd-cat-row {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 12px;
    padding: 3px 6px;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.14s ease;
}
.kan-sd-cat-row:hover,
.kan-sd-cat-row.active {
    background: #F1F5F9;
}
.kan-sd-donut-center {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    pointer-events: none;
}
.kan-sd-donut-center .dc-val {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.15;
}
.kan-sd-donut-center .dc-lbl {
    font-size: 10px;
    color: #64748B;
}
.kan-sd-cat-legend {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 10px;
    min-width: 0;
}
.kan-sd-cat-row {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
}
.kan-sd-cat-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}
.kan-sd-cat-name {
    flex: 1;
    color: #334155;
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.kan-sd-cat-pct {
    font-weight: 700;
    color: #0F172A;
}

/* Recent Activities */
.kan-sd-activity-list {
    display: flex;
    flex-direction: column;
    gap: 11px;
    justify-content: flex-start;
    padding: 2px 0 0 0;
    position: relative;
}
.kan-sd-activity-list::before {
    content: '';
    position: absolute;
    left: 14.5px;
    top: 16px;
    height: 92px;
    width: 1.5px;
    background: #E2E8F0;
    z-index: 0;
}
.kan-sd-act-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    position: relative;
    z-index: 1;
}
.kan-sd-act-icon {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    flex-shrink: 0;
    margin-top: 1px;
    border: 2px solid #FFFFFF;
}
.kan-sd-act-content {
    min-width: 0;
    flex: 1;
}
.kan-sd-act-title {
    font-size: 12px;
    font-weight: 600;
    color: #0F172A;
    line-height: 1.3;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.kan-sd-act-sub {
    font-size: 11px;
    color: #64748B;
    margin-top: 2px;
}
.kan-sd-empty-mini {
    text-align: center;
    padding: 24px 12px;
    color: #94A3B8;
    font-size: 12px;
}

@media (max-width: 1199px) {
    .kan-sd-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .kan-sd-mid-grid { grid-template-columns: 1fr; }
    .kan-sd-bottom-grid { grid-template-columns: 1fr; }
}
</style>
@endsection
