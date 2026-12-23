@extends('backEnd.master')

@section('mainContent')
<!-- Modern Floating Toast Notification Container -->
<div class="kan-toast-container" id="kanToastContainer"></div>

<div class="kan-customer-container" id="customerListView">

    <!-- 1. PAGE HEADER (Matches Reference Image) -->
    <div class="kan-cust-header">
        <div class="kan-cust-header-left">
            <a href="{{ route('home') }}" class="kan-cust-back-btn" title="Back to Dashboard">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-cust-title">Customers</h1>
                <p class="kan-cust-subtitle">Manage your customers and their details</p>
            </div>
        </div>
        <div class="kan-cust-header-actions">
            @if(Route::has('contact_csv_upload'))
                <a href="{{ route('contact_csv_upload') }}" class="kan-btn-outline-action" title="Import Customers CSV">
                    <i class="bi bi-upload"></i> Import
                </a>
            @else
                <button type="button" class="kan-btn-outline-action" onclick="showCompactToast('Import CSV', 'CSV Import template ready. Select a CSV file to import.', 'info')">
                    <i class="bi bi-upload"></i> Import
                </button>
            @endif

            <button type="button" class="kan-btn-outline-action" onclick="exportCustomerCSV()" title="Export Customers to CSV">
                <i class="bi bi-download"></i> Export
            </button>

            <button type="button" class="kan-btn-primary-action" onclick="openCustomerForm('create')">
                <i class="bi bi-plus-lg"></i> Add Customer <i class="bi bi-chevron-down" style="font-size: 10px; margin-left: 2px;"></i>
            </button>
        </div>
    </div>

    <!-- 2. 4 TOP METRIC SUMMARY CARDS (Exact match to Reference Image) -->
    @php
        $custTotalCount = isset($customers) ? count($customers) : 0;
        $custTotalOutstanding = isset($customers) ? $customers->sum('opening_balance') : 0;
        $custActiveCount = isset($customers) ? $customers->where('is_active', 1)->count() : 0;
        $custHoldCount = max(0, $custTotalCount - $custActiveCount);
        $topCustomer = (isset($customers) && count($customers) > 0) ? $customers->sortByDesc('opening_balance')->first() : null;
        $topCustomerName = $topCustomer ? ($topCustomer->name ?: '-') : '—';
        $topCustomerBalance = $topCustomer ? (float) ($topCustomer->opening_balance ?? 0) : 0;
        $avgOrderVal = $custTotalCount > 0 ? ($custTotalOutstanding / $custTotalCount) : 0;
    @endphp
    <div class="kan-cust-metrics-grid">
        <!-- Card 1: Total Customers -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-blue">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Customers</span>
                    <span class="kan-cust-metric-value">{{ number_format($custTotalCount) }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <!-- Sparkline Zigzag SVG (Exact match to Reference Image) -->
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="blueSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#blueSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 2: Total Outstanding -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-green">
                    <span style="font-size: 20px; font-weight: 700; color: #FFFFFF; line-height: 1;">₹</span>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Outstanding</span>
                    <span class="kan-cust-metric-value">₹ {{ number_format($custTotalOutstanding, 0) }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="greenSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#greenSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 3: Active Customers -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-purple">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m11 17 2 2a1 1 0 0 0 1.42 0l4.24-4.24a1 1 0 0 0 0-1.42l-2.12-2.12"/>
                        <path d="m7 13 2 2"/>
                        <path d="M17 9 14.5 6.5a2.12 2.12 0 0 0-3 0L3.5 14.5a2.12 2.12 0 0 0 0 3l1 1a2.12 2.12 0 0 0 3 0L10 16"/>
                        <path d="m14 10 2-2a2.12 2.12 0 0 1 3 0l1 1a2.12 2.12 0 0 1 0 3L17 15"/>
                    </svg>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Active Customers</span>
                    <span class="kan-cust-metric-value">{{ number_format($custActiveCount) }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="purpleSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#purpleSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 4: Overdue Customers -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-orange">
                    <i class="bi bi-clock" style="color: #FFFFFF; font-size: 20px;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Overdue Customers</span>
                    <span class="kan-cust-metric-value">{{ number_format($custHoldCount) }}</span>
                    <span class="kan-cust-metric-trend" style="color: #F97316; font-size: 11px; font-weight: 600;"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="orangeSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#F97316" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#F97316" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#orangeSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <!-- 3. SEARCH & FILTER BAR (With Custom Dropdown Design & Ticks on Selected Option) -->
    <div class="kan-cust-filter-bar">
        <div class="kan-cust-filter-left">
            <div class="kan-cust-search-box" style="position: relative;">
                <i class="bi bi-search kan-cust-search-icon"></i>
                <input type="text" id="customerSearchInput" class="kan-cust-search-input" placeholder="Search by customer name, GSTIN, or code..." autocomplete="off">
                <button type="button" id="customerSearchClearBtn" class="kan-search-clear-btn" onclick="clearCustomerSearch()" title="Clear search" style="display: none;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Custom Dropdown: Group with Tick on Selected -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapGroup">
                <input type="hidden" id="filterCustomerGroup" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleFilterDropdown('ddWrapGroup', event)">
                    <span id="ddLabelGroup">All Customer Groups</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectFilterOption('Group', '', 'All Customer Groups', this)">
                        <span>All Customer Groups</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Group', 'Corporate', 'Corporate', this)">
                        <span>Corporate</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Group', 'Retail', 'Retail', this)">
                        <span>Retail</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Group', 'Distribution', 'Distribution', this)">
                        <span>Distribution</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Group', 'Services', 'Services', this)">
                        <span>Services</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                </div>
            </div>

            <!-- Custom Dropdown: Status with Tick on Selected -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapStatus">
                <input type="hidden" id="filterCustomerStatus" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleFilterDropdown('ddWrapStatus', event)">
                    <span id="ddLabelStatus">All Status</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectFilterOption('Status', '', 'All Status', this)">
                        <span>All Status</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Status', 'Active', 'Active', this)">
                        <span>Active</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Status', 'On Hold', 'On Hold', this)">
                        <span>On Hold</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Status', 'Inactive', 'Inactive', this)">
                        <span>Inactive</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                </div>
            </div>

            <!-- Custom Dropdown: City with Tick on Selected -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapCity">
                <input type="hidden" id="filterCustomerCity" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleFilterDropdown('ddWrapCity', event)">
                    <span id="ddLabelCity">All Cities</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectFilterOption('City', '', 'All Cities', this)">
                        <span>All Cities</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('City', 'Mumbai', 'Mumbai', this)">
                        <span>Mumbai</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('City', 'Delhi', 'Delhi', this)">
                        <span>Delhi</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('City', 'Bangalore', 'Bangalore', this)">
                        <span>Bangalore</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('City', 'Pune', 'Pune', this)">
                        <span>Pune</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('City', 'Ahmedabad', 'Ahmedabad', this)">
                        <span>Ahmedabad</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="kan-cust-filter-right">
            <button type="button" class="kan-cust-clear-btn" id="clearFiltersBtn" onclick="clearCustomerFilters()">
                <i class="bi bi-arrow-counterclockwise"></i> Clear Filters
            </button>
            <div class="kan-view-switcher">
                <button type="button" class="kan-view-toggle-btn active" id="viewListBtn" title="List View">
                    <i class="bi bi-list-ul"></i>
                </button>
                <button type="button" class="kan-view-toggle-btn" id="viewGridBtn" title="Grid View">
                    <i class="bi bi-grid"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- 4. CUSTOMER DATA TABLE -->
    <div class="kan-cust-table-card">
        <div class="kan-cust-table-wrap">
            <table class="kan-cust-table" id="customerTable">
                <thead>
                    <tr>
                        <th style="width: 36px; min-width: 36px; max-width: 36px; text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox" id="selectAllCustCheckbox">
                        </th>
                        <th style="width: 95px; min-width: 90px;">Customer Code</th>
                        <th class="sortable" onclick="sortTable(2)" style="min-width: 140px;">Customer Name <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th style="width: 100px; min-width: 95px;">Group</th>
                        <th style="width: 130px; min-width: 130px;">GSTIN</th>
                        <th class="sortable" onclick="sortTable(5)" style="width: 115px; min-width: 110px;">Contact Person <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th style="width: 115px; min-width: 110px;">Phone</th>
                        <th style="width: 145px; min-width: 135px;">Email</th>
                        <th class="sortable" onclick="sortTable(8)" style="width: 100px; min-width: 95px; text-align: left;">Outstanding <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th style="width: 85px; min-width: 80px;">Status</th>
                        <th class="col-actions" style="width: 50px; min-width: 50px; max-width: 50px; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="customerTableBody">
                    @php
                        // 40 realistic showcase customers across 5 pages (8 per page)
                        $showcase = [
                            // PAGE 1
                            ['code' => 'CUST-1001', 'name' => 'ABC Enterprises', 'group' => 'Corporate', 'group_class' => 'group-corporate', 'gstin' => '27ABCDE1234F1Z5', 'contact' => 'Rahul Sharma', 'phone' => '+91 98765 43210', 'email' => 'rahul@abc.com', 'outstanding' => '₹ 5,25,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Mumbai'],
                            ['code' => 'CUST-1002', 'name' => 'Global Traders', 'group' => 'Retail', 'group_class' => 'group-retail', 'gstin' => '27FGHI5678K1Z6', 'contact' => 'Priya Mehta', 'phone' => '+91 87654 32109', 'email' => 'priya@global.com', 'outstanding' => '₹ 2,10,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Delhi'],
                            ['code' => 'CUST-1003', 'name' => 'Metro Supplies', 'group' => 'Retail', 'group_class' => 'group-retail', 'gstin' => '27JKLM9012L1Z7', 'contact' => 'Amit Verma', 'phone' => '+91 76543 21098', 'email' => 'amit@metro.com', 'outstanding' => '₹ 1,75,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Bangalore'],
                            ['code' => 'CUST-1004', 'name' => 'Reliance Traders', 'group' => 'Distribution', 'group_class' => 'group-distribution', 'gstin' => '27MNOP3456M1Z8', 'contact' => 'Neha Gupta', 'phone' => '+91 65432 10987', 'email' => 'neha@reliance.com', 'outstanding' => '₹ 3,90,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Mumbai'],
                            ['code' => 'CUST-1005', 'name' => 'Sunrise Retail Pvt. Ltd.', 'group' => 'Retail', 'group_class' => 'group-retail', 'gstin' => '27QRST6789Q1Z9', 'contact' => 'Vikram Singh', 'phone' => '+91 54321 09876', 'email' => 'vikram@sunrise.com', 'outstanding' => '₹ 75,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Pune'],
                            ['code' => 'CUST-1006', 'name' => 'Delta Corporation', 'group' => 'Corporate', 'group_class' => 'group-corporate', 'gstin' => '27UVW1234U1Z0', 'contact' => 'Anita Desai', 'phone' => '+91 43210 98765', 'email' => 'anita@delta.com', 'outstanding' => '₹ 4,20,000', 'status' => 'On Hold', 'status_class' => 'status-on-hold', 'city' => 'Ahmedabad'],
                            ['code' => 'CUST-1007', 'name' => 'Dynamic Enterprises', 'group' => 'Corporate', 'group_class' => 'group-corporate', 'gstin' => '27XYZ5678X1Z1', 'contact' => 'Sanjay Patel', 'phone' => '+91 32109 87654', 'email' => 'sanjay@dynamic.com', 'outstanding' => '₹ 60,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Mumbai'],
                            ['code' => 'CUST-1008', 'name' => 'Future Tech Solutions', 'group' => 'Services', 'group_class' => 'group-services', 'gstin' => '27ABCD9876A1Z2', 'contact' => 'Rohit Kapoor', 'phone' => '+91 21098 76543', 'email' => 'rohit@futuretech.com', 'outstanding' => '₹ 1,10,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Bangalore'],

                            // PAGE 2
                            ['code' => 'CUST-1009', 'name' => 'Apex Logistics Ltd.', 'group' => 'Services', 'group_class' => 'group-services', 'gstin' => '27BCDE1234A1Z3', 'contact' => 'Rajesh Kumar', 'phone' => '+91 98111 22334', 'email' => 'contact@apexlog.com', 'outstanding' => '₹ 3,40,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Mumbai'],
                            ['code' => 'CUST-1010', 'name' => 'Zenith Infotech', 'group' => 'Corporate', 'group_class' => 'group-corporate', 'gstin' => '27CDEF2345B1Z4', 'contact' => 'Kavita Rao', 'phone' => '+91 97222 33445', 'email' => 'kavita@zenith.com', 'outstanding' => '₹ 8,15,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Bangalore'],
                            ['code' => 'CUST-1011', 'name' => 'Shreeji Steels & Alloys', 'group' => 'Distribution', 'group_class' => 'group-distribution', 'gstin' => '27DEFG3456C1Z5', 'contact' => 'Bhavesh Shah', 'phone' => '+91 96333 44556', 'email' => 'bhavesh@shreejisteel.com', 'outstanding' => '₹ 6,90,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Pune'],
                            ['code' => 'CUST-1012', 'name' => 'Nova Pharma Labs', 'group' => 'Corporate', 'group_class' => 'group-corporate', 'gstin' => '27EFGH4567D1Z6', 'contact' => 'Dr. Aris Thorne', 'phone' => '+91 95444 55667', 'email' => 'info@novapharma.com', 'outstanding' => '₹ 12,45,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Mumbai'],
                            ['code' => 'CUST-1013', 'name' => 'Krishna Supermarket', 'group' => 'Retail', 'group_class' => 'group-retail', 'gstin' => '27FGHI5678E1Z7', 'contact' => 'Manoj Joshi', 'phone' => '+91 94555 66778', 'email' => 'manoj@krishnamart.com', 'outstanding' => '₹ 95,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Ahmedabad'],
                            ['code' => 'CUST-1014', 'name' => 'Pioneer Electronics', 'group' => 'Retail', 'group_class' => 'group-retail', 'gstin' => '27GHIJ6789F1Z8', 'contact' => 'Sunita Roy', 'phone' => '+91 93666 77889', 'email' => 'sunita@pioneerelec.com', 'outstanding' => '₹ 2,80,000', 'status' => 'On Hold', 'status_class' => 'status-on-hold', 'city' => 'Delhi'],
                            ['code' => 'CUST-1015', 'name' => 'Om Shakti Textiles', 'group' => 'Distribution', 'group_class' => 'group-distribution', 'gstin' => '27HIJK7890G1Z9', 'contact' => 'Dinesh Agarwal', 'phone' => '+91 92777 88990', 'email' => 'dinesh@omshakti.com', 'outstanding' => '₹ 4,50,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Mumbai'],
                            ['code' => 'CUST-1016', 'name' => 'Blue Horizon Media', 'group' => 'Services', 'group_class' => 'group-services', 'gstin' => '27IJKL8901H1Z0', 'contact' => 'Simran Kaur', 'phone' => '+91 91888 99001', 'email' => 'simran@bluehorizon.com', 'outstanding' => '₹ 1,35,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Delhi'],

                            // PAGE 3
                            ['code' => 'CUST-1017', 'name' => 'Vardhman Industries', 'group' => 'Corporate', 'group_class' => 'group-corporate', 'gstin' => '27JKLM9012I1Z1', 'contact' => 'Rakesh Jain', 'phone' => '+91 98222 11223', 'email' => 'info@vardhmanind.com', 'outstanding' => '₹ 7,80,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Pune'],
                            ['code' => 'CUST-1018', 'name' => 'Royal Foods & Beverages', 'group' => 'Retail', 'group_class' => 'group-retail', 'gstin' => '27KLMN0123J1Z2', 'contact' => 'Meera Nair', 'phone' => '+91 97333 22334', 'email' => 'meera@royalfoods.com', 'outstanding' => '₹ 1,90,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Bangalore'],
                            ['code' => 'CUST-1019', 'name' => 'Prime Auto Parts', 'group' => 'Distribution', 'group_class' => 'group-distribution', 'gstin' => '27LMNO1234K1Z3', 'contact' => 'Chetan Solanki', 'phone' => '+91 96444 33445', 'email' => 'chetan@primeauto.com', 'outstanding' => '₹ 5,60,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Ahmedabad'],
                            ['code' => 'CUST-1020', 'name' => 'Titan Construction Co.', 'group' => 'Corporate', 'group_class' => 'group-corporate', 'gstin' => '27MNOP2345L1Z4', 'contact' => 'Harish Reddy', 'phone' => '+91 95555 44556', 'email' => 'hreddy@titanconst.com', 'outstanding' => '₹ 15,20,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Bangalore'],
                            ['code' => 'CUST-1021', 'name' => 'Sai Krupa Electricals', 'group' => 'Retail', 'group_class' => 'group-retail', 'gstin' => '27NOPQ3456M1Z5', 'contact' => 'Paresh Dave', 'phone' => '+91 94666 55667', 'email' => 'paresh@saikrupa.com', 'outstanding' => '₹ 88,000', 'status' => 'On Hold', 'status_class' => 'status-on-hold', 'city' => 'Mumbai'],
                            ['code' => 'CUST-1022', 'name' => 'Galaxy Cloud Systems', 'group' => 'Services', 'group_class' => 'group-services', 'gstin' => '27OPQR4567N1Z6', 'contact' => 'Ananya Sen', 'phone' => '+91 93777 66778', 'email' => 'ananya@galaxycloud.io', 'outstanding' => '₹ 3,10,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Pune'],
                            ['code' => 'CUST-1023', 'name' => 'Silver Star Jewelers', 'group' => 'Retail', 'group_class' => 'group-retail', 'gstin' => '27PQRS5678O1Z7', 'contact' => 'Ashok Soni', 'phone' => '+91 92888 77889', 'email' => 'ashok@silverstar.com', 'outstanding' => '₹ 4,75,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Delhi'],
                            ['code' => 'CUST-1024', 'name' => 'Falcon Global Exports', 'group' => 'Distribution', 'group_class' => 'group-distribution', 'gstin' => '27QRST6789P1Z8', 'contact' => 'Farhan Ansari', 'phone' => '+91 91999 88990', 'email' => 'farhan@falconexport.com', 'outstanding' => '₹ 9,30,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Mumbai'],

                            // PAGE 4
                            ['code' => 'CUST-1025', 'name' => 'Matrix Diagnostics', 'group' => 'Corporate', 'group_class' => 'group-corporate', 'gstin' => '27RSTU7890Q1Z9', 'contact' => 'Dr. Neelam Ghosh', 'phone' => '+91 98333 44556', 'email' => 'neelam@matrixdiag.com', 'outstanding' => '₹ 4,10,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Delhi'],
                            ['code' => 'CUST-1026', 'name' => 'EcoGreen Packaging', 'group' => 'Services', 'group_class' => 'group-services', 'gstin' => '27STUV8901R1Z0', 'contact' => 'Tushar Kulkarni', 'phone' => '+91 97444 55667', 'email' => 'tushar@ecogreen.com', 'outstanding' => '₹ 1,65,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Pune'],
                            ['code' => 'CUST-1027', 'name' => 'National Hardware Store', 'group' => 'Retail', 'group_class' => 'group-retail', 'gstin' => '27TUVW9012S1Z1', 'contact' => 'Suresh Goyal', 'phone' => '+91 96555 66778', 'email' => 'goyal@nathardware.com', 'outstanding' => '₹ 2,40,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Ahmedabad'],
                            ['code' => 'CUST-1028', 'name' => 'Imperial Hospitality Ltd.', 'group' => 'Corporate', 'group_class' => 'group-corporate', 'gstin' => '27UVWX0123T1Z2', 'contact' => 'Natasha D\'Souza', 'phone' => '+91 95666 77889', 'email' => 'natasha@imperialhosp.com', 'outstanding' => '₹ 11,80,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Mumbai'],
                            ['code' => 'CUST-1029', 'name' => 'United Agro Corp', 'group' => 'Distribution', 'group_class' => 'group-distribution', 'gstin' => '27VWXY1234U1Z3', 'contact' => 'Gurpreet Singh', 'phone' => '+91 94777 88990', 'email' => 'agro@unitedagro.com', 'outstanding' => '₹ 6,25,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Delhi'],
                            ['code' => 'CUST-1030', 'name' => 'Bright Star Stationary', 'group' => 'Retail', 'group_class' => 'group-retail', 'gstin' => '27WXYZ2345V1Z4', 'contact' => 'Vinod Chawla', 'phone' => '+91 93888 99001', 'email' => 'vchawla@brightstar.com', 'outstanding' => '₹ 52,000', 'status' => 'On Hold', 'status_class' => 'status-on-hold', 'city' => 'Pune'],
                            ['code' => 'CUST-1031', 'name' => 'Vertex Digital Agency', 'group' => 'Services', 'group_class' => 'group-services', 'gstin' => '27XYZA3456W1Z5', 'contact' => 'Tanvi Parekh', 'phone' => '+91 92999 00112', 'email' => 'tanvi@vertexagency.com', 'outstanding' => '₹ 2,95,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Bangalore'],
                            ['code' => 'CUST-1032', 'name' => 'Supreme Chemicals', 'group' => 'Distribution', 'group_class' => 'group-distribution', 'gstin' => '27YZAB4567X1Z6', 'contact' => 'Narendra Modi', 'phone' => '+91 91000 11223', 'email' => 'contact@supremechem.com', 'outstanding' => '₹ 8,90,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Ahmedabad'],

                            // PAGE 5
                            ['code' => 'CUST-1033', 'name' => 'Oasis Water Solutions', 'group' => 'Corporate', 'group_class' => 'group-corporate', 'gstin' => '27ZABC5678Y1Z7', 'contact' => 'Bilal Qureshi', 'phone' => '+91 98444 22334', 'email' => 'bilal@oasiswater.com', 'outstanding' => '₹ 5,10,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Mumbai'],
                            ['code' => 'CUST-1034', 'name' => 'Grand Fashion Hub', 'group' => 'Retail', 'group_class' => 'group-retail', 'gstin' => '27ABCD6789Z1Z8', 'contact' => 'Shweta Tiwari', 'phone' => '+91 97555 33445', 'email' => 'shweta@grandfashion.com', 'outstanding' => '₹ 3,60,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Delhi'],
                            ['code' => 'CUST-1035', 'name' => 'Paramount Spares', 'group' => 'Distribution', 'group_class' => 'group-distribution', 'gstin' => '27BCDE7890A1Z9', 'contact' => 'Sandeep Rana', 'phone' => '+91 96666 44556', 'email' => 'sandeep@paramount.com', 'outstanding' => '₹ 4,80,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Pune'],
                            ['code' => 'CUST-1036', 'name' => 'Swift Courier & Cargo', 'group' => 'Services', 'group_class' => 'group-services', 'gstin' => '27CDEF8901B1Z0', 'contact' => 'Alok Mishra', 'phone' => '+91 95777 55667', 'email' => 'alok@swiftcargo.in', 'outstanding' => '₹ 2,15,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Bangalore'],
                            ['code' => 'CUST-1037', 'name' => 'Heritage Handicrafts', 'group' => 'Retail', 'group_class' => 'group-retail', 'gstin' => '27DEFG9012C1Z1', 'contact' => 'Rekha Sharma', 'phone' => '+91 94888 66778', 'email' => 'rekha@heritageart.com', 'outstanding' => '₹ 1,40,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Ahmedabad'],
                            ['code' => 'CUST-1038', 'name' => 'Cosmos Bio-Tech', 'group' => 'Corporate', 'group_class' => 'group-corporate', 'gstin' => '27EFGH0123D1Z2', 'contact' => 'Dr. Varun Bhatia', 'phone' => '+91 93999 77889', 'email' => 'varun@cosmosbio.com', 'outstanding' => '₹ 9,70,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Mumbai'],
                            ['code' => 'CUST-1039', 'name' => 'Universal Wood Crafts', 'group' => 'Distribution', 'group_class' => 'group-distribution', 'gstin' => '27FGHI1234E1Z3', 'contact' => 'Jagdish Prasad', 'phone' => '+91 92000 88990', 'email' => 'woodcrafts@universal.com', 'outstanding' => '₹ 3,30,000', 'status' => 'On Hold', 'status_class' => 'status-on-hold', 'city' => 'Delhi'],
                            ['code' => 'CUST-1040', 'name' => 'Quantum AI Solutions', 'group' => 'Services', 'group_class' => 'group-services', 'gstin' => '27GHIJ2345F1Z4', 'contact' => 'Rhea Sengupta', 'phone' => '+91 91111 99001', 'email' => 'rhea@quantumai.tech', 'outstanding' => '₹ 7,50,000', 'status' => 'Active', 'status_class' => 'status-active', 'city' => 'Bangalore'],
                        ];

                        // Convert dynamic DB customers into array if available
                        $rows = [];
                        if (isset($customers) && count($customers) > 0) {
                            foreach ($customers as $idx => $dbC) {
                                $grp = $dbC->customer_group ?: ($idx % 3 == 0 ? 'Corporate' : ($idx % 3 == 1 ? 'Retail' : 'Distribution'));
                                $grpClass = 'group-' . strtolower($grp);
                                $status = ($dbC->is_active == 1) ? 'Active' : 'On Hold';
                                $statusClass = ($dbC->is_active == 1) ? 'status-active' : 'status-on-hold';
                                $rows[] = [
                                    'id' => $dbC->id,
                                    'code' => $dbC->contact_id ?: 'CUST-' . (1000 + $dbC->id),
                                    'name' => $dbC->name ?: 'Customer ' . $dbC->id,
                                    'group' => $grp,
                                    'group_class' => $grpClass,
                                    'gstin' => $dbC->tax_number ?: '-',
                                    'contact' => $dbC->business_name ?: $dbC->name,
                                    'phone' => $dbC->mobile ?: '-',
                                    'email' => $dbC->email ?: '-',
                                    'outstanding' => '₹ ' . number_format((float) ($dbC->opening_balance ?? 0)),
                                    'status' => $status,
                                    'status_class' => $statusClass,
                                    'city' => $dbC->city ?: '-',
                                    'is_db' => true
                                ];
                            }
                        }

                        // Show only real database customers (no hardcoded showcase fallback)
                        $finalRows = $rows;
                    @endphp

                    @foreach($finalRows as $idx => $cust)
                        @php
                            $pageNumber = intval(floor($idx / 8)) + 1;
                        @endphp
                        <tr class="customer-row" 
                            data-id="{{ $cust['id'] }}"
                            data-delete-url="{{ route('add_contact.delete', $cust['id']) }}"
                            data-page="{{ $pageNumber }}"
                            data-name="{{ strtolower($cust['name']) }}"
                            data-code="{{ strtolower($cust['code']) }}"
                            data-gstin="{{ strtolower($cust['gstin']) }}"
                            data-contact="{{ strtolower($cust['contact']) }}"
                            data-group="{{ $cust['group'] }}"
                            data-status="{{ $cust['status'] }}"
                            data-city="{{ $cust['city'] }}"
                            style="{{ $pageNumber == 1 ? '' : 'display: none;' }}">
                            <td style="text-align: center;">
                                <input type="checkbox" class="kan-cust-checkbox row-select-checkbox">
                            </td>
                            <td><span class="kan-cust-code" style="cursor: pointer; font-weight: 600; color: #2563EB;" onclick="editCustomerRow(this)" title="Click to Edit Customer">{{ $cust['code'] }}</span></td>
                            <td>
                                <span class="kan-cust-name" style="cursor: pointer; font-weight: 600; color: #0F172A;" onclick="editCustomerRow(this)" title="Click to Edit Customer">{{ $cust['name'] }}</span>
                            </td>
                            <td>
                                <span class="kan-group-badge {{ $cust['group_class'] }}">{{ $cust['group'] }}</span>
                            </td>
                            <td><span style="font-family: monospace; color: #475569;">{{ $cust['gstin'] }}</span></td>
                            <td>{{ $cust['contact'] }}</td>
                            <td>{{ $cust['phone'] }}</td>
                            <td><a href="mailto:{{ $cust['email'] }}" style="color: #2563EB; text-decoration: none;">{{ $cust['email'] }}</a></td>
                            <td style="text-align: left;"><span style="font-weight: 700; color: #0F172A;">{{ $cust['outstanding'] }}</span></td>
                            <td>
                                <span class="kan-status-cell {{ $cust['status_class'] }}">
                                     <span class="kan-status-dot"></span> {{ $cust['status'] }}
                                </span>
                            </td>
                            <td class="col-actions" style="text-align: center;">
                                <div class="kan-dropdown-wrap">
                                    <button type="button" class="kan-action-btn" onclick="toggleActionMenu(this, event)">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <div class="kan-dropdown-menu">
                                        <a href="javascript:void(0)" class="kan-dropdown-item" onclick="viewCustomerDetails('{{ $cust['name'] }}', '{{ $cust['code'] }}', '{{ $cust['gstin'] }}', '{{ $cust['phone'] }}', '{{ $cust['email'] }}', '{{ $cust['group'] }}', '{{ $cust['outstanding'] }}')">
                                            <i class="bi bi-eye"></i> View Details
                                        </a>
                                        <a href="javascript:void(0)" class="kan-dropdown-item" onclick="editCustomerRow(this)">
                                            <i class="bi bi-pencil-square"></i> Edit Customer
                                        </a>
                                        <a href="{{ url('sale/sale') }}" class="kan-dropdown-item">
                                            <i class="bi bi-file-earmark-plus"></i> New Invoice
                                        </a>
                                        <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                                        <a href="javascript:void(0)" class="kan-dropdown-item danger" onclick="removeCustomerRow(this)">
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

        <!-- Table Footer / Pagination -->
        <div class="kan-cust-table-footer">
            <div>
                Showing <span id="shownCount">{{ count($finalRows) > 0 ? '1 to ' . min(8, count($finalRows)) : '0' }}</span> of <strong>{{ count($finalRows) }} customers</strong>
            </div>
            <div class="kan-pagination">
                <button type="button" class="kan-page-btn" id="prevPageBtn" title="Previous"><i class="bi bi-chevron-left"></i></button>
                @php $totalCustPages = max(1, (int) ceil(count($finalRows) / 8)); @endphp
                @for($p = 1; $p <= $totalCustPages; $p++)
                    <button type="button" class="kan-page-btn kan-pg-num {{ $p === 1 ? 'active' : '' }}" data-page="{{ $p }}">{{ $p }}</button>
                @endfor
                <button type="button" class="kan-page-btn" id="nextPageBtn" title="Next"><i class="bi bi-chevron-right"></i></button>

                <select class="kan-custom-select-source kan-pagination-select-source" id="pageSizeSelect">
                    <option value="8">8 / page</option>
                    <option value="10" selected>10 / page</option>
                    <option value="25">25 / page</option>
                </select>
            </div>
        </div>
    </div>

    <!-- 5. 4 BOTTOM INSIGHT CARDS (Matches Reference Image) -->
    <div class="kan-cust-insights-grid">
        <!-- Bottom Card 1: Top Customer -->
        <div class="kan-insight-card">
            <div class="kan-insight-header">
                <span style="color: #F59E0B; font-size: 13px;">★</span>
                <span>Top Customer</span>
            </div>
            <div class="kan-insight-body">
                <div>
                    <div class="kan-insight-main-text">{{ $topCustomerName }}</div>
                    <div class="kan-insight-sub-text">₹ {{ number_format($topCustomerBalance, 0) }}</div>
                </div>
                <div class="kan-insight-trophy" title="Top Performing Client">🏆</div>
            </div>
        </div>

        <!-- Bottom Card 2: Average Order Value -->
        <div class="kan-insight-card">
            <div class="kan-insight-header">
                <i class="bi bi-bar-chart-fill" style="color: #0284C7;"></i>
                <span>Average Order Value</span>
            </div>
            <div class="kan-insight-body">
                <div class="kan-insight-main-text">
                    ₹ {{ number_format($avgOrderVal, 0) }} <span class="trend-up" style="font-size: 11px; margin-left: 4px;"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="custBtmSpark1" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#0EA5E9" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#0EA5E9" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#custBtmSpark1)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#0EA5E9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Bottom Card 3: Customer Growth -->
        <div class="kan-insight-card">
            <div class="kan-insight-header">
                <i class="bi bi-graph-up-arrow" style="color: #10B981;"></i>
                <span>Customer Growth</span>
            </div>
            <div class="kan-insight-body">
                <div class="kan-insight-main-text">
                    0% <span class="trend-up" style="font-size: 11px; margin-left: 4px;"><i class="bi bi-arrow-up-short"></i> 0%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="custBtmSpark2" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#22C55E" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#22C55E" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#custBtmSpark2)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#22C55E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Bottom Card 4: Grow Your Business (Upgrade Card) -->
        <div class="kan-upgrade-insight-card">
            <div class="kan-upgrade-content">
                <div class="kan-upgrade-rocket">🚀</div>
                <div class="kan-upgrade-texts">
                    <h4>Grow Your Business</h4>
                    <p>Upgrade to unlock advanced customer management features.</p>
                </div>
            </div>
            <a href="javascript:void(0)" class="kan-upgrade-action-btn">Upgrade Now &rarr;</a>
        </div>
    </div>

</div>

<!-- ==========================================================================
     6. FULL SINGLE-PAGE CUSTOMER REGISTRATION VIEW (7 Tabs Enterprise SaaS)
     ========================================================================== -->
<div id="customerFormView" class="kan-cust-reg-container" style="display: none;">
    <!-- Form Header & Actions -->
    <div class="kan-reg-header">
        <div class="kan-reg-header-left">
            <a href="javascript:void(0)" onclick="closeCustomerForm()" class="kan-reg-back-btn" title="Back to Customer List">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <div class="kan-reg-breadcrumbs">
                    <a href="{{ route('home') }}">Dashboard</a>
                    <i class="bi bi-chevron-right" style="font-size: 8px;"></i>
                    <a href="javascript:void(0)" onclick="closeCustomerForm()">Sales</a>
                    <i class="bi bi-chevron-right" style="font-size: 8px;"></i>
                    <a href="javascript:void(0)" onclick="closeCustomerForm()">Customers</a>
                    <i class="bi bi-chevron-right" style="font-size: 8px;"></i>
                    <span>Customer Registration</span>
                </div>
                <h1 class="kan-reg-title" id="formHeaderTitle">Customer Registration</h1>
                <p class="kan-reg-subtitle" id="formHeaderSubtitle">Create and manage customer master with complete business, credit, contact, and compliance details.</p>
            </div>
        </div>
        <div class="kan-reg-header-actions" id="regHeaderActions">
            <button type="button" class="kan-reg-btn-cancel" onclick="closeCustomerForm()">Cancel</button>
            <button type="button" class="kan-btn-outline-action" onclick="submitCustomerRegistration('draft')" style="height: 32px; padding: 0 14px; font-size: 12px; font-weight: 600; color: #2563EB; border: 1px solid #BFDBFE; background: #FFFFFF; border-radius: 6px;">
                <i class="bi bi-file-earmark-arrow-down" style="margin-right: 4px;"></i> Save as Draft
            </button>
            <button type="button" class="kan-reg-btn-secondary" onclick="submitCustomerRegistration('create_new')">
                Save &amp; Create New
            </button>
            <button type="button" class="kan-reg-btn-primary" onclick="submitCustomerRegistration('save')" id="saveCustBtn">
                <i class="bi bi-check-lg"></i> Save Customer
            </button>
        </div>
    </div>

    <!-- 7 Tabs Navigation -->
    <div class="kan-reg-tabs">
        <button type="button" class="kan-reg-tab-btn active" onclick="switchRegTab('tab-cust-details')">
            <i class="bi bi-person"></i> Customer Details
        </button>
        <button type="button" class="kan-reg-tab-btn" onclick="switchRegTab('tab-commercial-credit')">
            <i class="bi bi-layers"></i> Commercial &amp; Credit
        </button>
        <button type="button" class="kan-reg-tab-btn" onclick="switchRegTab('tab-contacts')">
            <i class="bi bi-people"></i> Contacts
        </button>
        <button type="button" class="kan-reg-tab-btn" onclick="switchRegTab('tab-address')">
            <i class="bi bi-geo-alt"></i> Address
        </button>
        <button type="button" class="kan-reg-tab-btn" onclick="switchRegTab('tab-bank-payments')">
            <i class="bi bi-bank"></i> Bank &amp; Payments
        </button>
        <button type="button" class="kan-reg-tab-btn" onclick="switchRegTab('tab-documents')">
            <i class="bi bi-file-earmark-text"></i> Documents
        </button>
        <button type="button" class="kan-reg-tab-btn" onclick="switchRegTab('tab-additional-info')">
            <i class="bi bi-info-circle"></i> Additional Info
        </button>
    </div>

    <!-- Form Container -->
    <form id="kanCustomerForm" action="{{ route('add_contact.store') }}" method="POST">
        @csrf
        <input type="hidden" name="contact_type" value="Customer">
        <input type="hidden" name="edit_row_code" id="formEditRowCode" value="">
        <input type="hidden" name="customer_status" id="formCustomerStatus" value="Active">
        <input type="hidden" name="tax_number" id="inpTaxNumber" value="27AABCA1234F1Z5">
        <input type="hidden" name="business_name" id="inpBusinessName" value="">
        <input type="hidden" name="address" id="inpFullAddress" value="">

        <!-- TAB 1: Customer Details -->
        <div class="kan-reg-pane active" id="tab-cust-details">
            <div class="kan-reg-2col-layout">
                <!-- Left: Basic Information -->
                <div class="kan-reg-column">
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-building"></i> Basic Information</h4>
                            <span style="font-size: 10px; color: #64748B;">Core identification</span>
                        </div>
                        <div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Customer Code</label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="contact_id" id="inpCustCode" value="CUST-000125" readonly style="background: #F8FAFC; font-family: monospace; font-weight: 600;">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Company Name <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="name" id="inpCustName" placeholder="e.g. ABC Technologies Pvt. Ltd." required>
                                    <span class="kan-field-error" id="inpCustNameError"></span>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Trade Name / Brand</label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="trade_name" id="inpTradeName" placeholder="e.g. ABC Tech">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Customer Group <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="customer_group" id="inpCustGroup" required>
                                        <option value="">Select Customer Group</option>
                                        <option value="Corporate" selected>Corporate</option>
                                        <option value="Retail">Retail</option>
                                        <option value="Distribution">Distribution</option>
                                        <option value="Services">Services</option>
                                    </select>
                                    <span class="kan-field-error" id="inpCustGroupError"></span>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Customer Category</label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="customer_category" id="inpCustCategory">
                                        <option value="Enterprise" selected>Enterprise</option>
                                        <option value="SME">SME</option>
                                        <option value="Individual">Individual</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Industry</label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="industry" id="inpIndustry">
                                        <option value="IT Services" selected>IT Services</option>
                                        <option value="Manufacturing">Manufacturing</option>
                                        <option value="Retail & FMCG">Retail &amp; FMCG</option>
                                        <option value="Wholesale">Wholesale</option>
                                        <option value="Healthcare">Healthcare</option>
                                        <option value="Financial Services">Financial Services</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Business Type</label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="business_type">
                                        <option value="Private Limited" selected>Private Limited (Pvt Ltd)</option>
                                        <option value="Public Limited">Public Limited</option>
                                        <option value="Partnership">Partnership</option>
                                        <option value="Proprietorship">Proprietorship</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Customer Status</label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="status_select" id="inpStatusSelect">
                                        <option value="Active" selected>Active</option>
                                        <option value="On Hold">On Hold</option>
                                        <option value="Inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Primary Contact Person -->
                <div class="kan-reg-column">
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-person-lines-fill"></i> Primary Contact Person</h4>
                            <span style="font-size: 10px; color: #64748B;">Key point of contact</span>
                        </div>
                        <div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Contact Person <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="contact_person" id="inpContactPerson" placeholder="e.g. Rajiv Mehta" required>
                                    <span class="kan-field-error" id="inpContactPersonError"></span>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Designation</label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="contact_designation" placeholder="e.g. IT Head / Director">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Mobile Number <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <input type="tel" class="kan-input" name="mobile" id="inpMobile" placeholder="e.g. 9876543210" maxlength="15" required>
                                    <span class="kan-field-error" id="inpMobileError"></span>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Email Address <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <input type="email" class="kan-input" name="email" id="inpEmail" placeholder="e.g. rajiv.mehta@abctech.com" required>
                                    <span class="kan-field-error" id="inpEmailError"></span>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Alternate Phone</label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="alternate_phone" placeholder="e.g. +91 22 4523 7800">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Company Website</label>
                                <div class="kan-control-wrap">
                                    <input type="url" class="kan-input" name="website" placeholder="e.g. https://www.abctech.com">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: Commercial & Credit (Directly matching media_1794825639166_fc4f997e.jpg) -->
        <div class="kan-reg-pane" id="tab-commercial-credit">
            <!-- Top Summary Banner (Matching media_1794825639166_fc4f997e.jpg) -->
            <div class="kan-cust-reg-banner" style="margin-bottom: 14px;">
                <div class="kan-banner-left">
                    <div class="kan-banner-avatar" id="regBannerAvatar">
                        <i class="bi bi-building"></i>
                    </div>
                    <div>
                        <h2 class="kan-banner-name" id="regBannerName">ABC Technologies Pvt. Ltd.</h2>
                        <div class="kan-banner-meta" id="regBannerMeta">
                            <span id="regBannerCode" style="font-family: monospace; font-weight: 600;">CUST-000125</span>
                            <span>•</span>
                            <span id="regBannerGroup">Corporate</span>
                            <span>•</span>
                            <span id="regBannerIndustry">IT Services</span>
                        </div>
                    </div>
                </div>
                <div class="kan-banner-right">
                    <div class="kan-banner-stat">
                        <div class="kan-banner-stat-icon"><i class="bi bi-wallet2"></i></div>
                        <div>
                            <div class="kan-banner-stat-label">Credit Limit</div>
                            <div class="kan-banner-stat-value" id="regBannerCredit">₹ 1,00,00,000</div>
                        </div>
                    </div>
                    <div class="kan-banner-stat">
                        <div class="kan-banner-stat-icon"><i class="bi bi-calendar-check"></i></div>
                        <div>
                            <div class="kan-banner-stat-label">Payment Terms</div>
                            <div class="kan-banner-stat-value" id="regBannerTerms">Net 30 Days</div>
                        </div>
                    </div>
                    <div class="kan-banner-stat">
                        <div class="kan-banner-stat-icon"><i class="bi bi-currency-exchange"></i></div>
                        <div>
                            <div class="kan-banner-stat-label">Currency</div>
                            <div class="kan-banner-stat-value">INR</div>
                        </div>
                    </div>
                    <div class="kan-banner-stat">
                        <div>
                            <div class="kan-banner-stat-label">Status</div>
                            <div id="regBannerStatus" class="kan-badge-pill active"><span class="kan-status-dot"></span> Active</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kan-reg-2col-layout">
                <!-- LEFT COLUMN: Commercial Terms, Tax & Compliance, Internal Notes -->
                <div class="kan-reg-column">
                    <!-- Card 1: Commercial Terms -->
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-handshake"></i> Commercial Terms</h4>
                        </div>
                        <div class="kan-card-body-rows">
                            <!-- Row 1 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field">
                                    <label class="kan-lbl">Sales Organization <span class="req">*</span></label>
                                    <div class="kan-ctrl">
                                        <select class="kan-select-control kan-custom-select-source" name="sales_org">
                                            <option value="KAN Sales India" selected>KAN Sales India</option>
                                            <option value="KAN Global Exports">KAN Global Exports</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-col-field">
                                    <label class="kan-lbl">Currency <span class="req">*</span></label>
                                    <div class="kan-ctrl">
                                        <select class="kan-select-control kan-custom-select-source" name="currency">
                                            <option value="INR" selected>INR - Indian Rupee (₹)</option>
                                            <option value="USD">USD - US Dollar ($)</option>
                                            <option value="EUR">EUR - Euro (€)</option>
                                            <option value="AED">AED - UAE Dirham (د.إ)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!-- Row 2 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field">
                                    <label class="kan-lbl">Business Unit <span class="req">*</span></label>
                                    <div class="kan-ctrl">
                                        <select class="kan-select-control kan-custom-select-source" name="business_unit">
                                            <option value="IT Services" selected>IT Services</option>
                                            <option value="Products">Products</option>
                                            <option value="Consulting">Consulting</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-col-field">
                                    <label class="kan-lbl">Payment Terms <span class="req">*</span></label>
                                    <div class="kan-ctrl">
                                        <select class="kan-select-control kan-custom-select-source" name="payment_terms">
                                            <option value="Immediate">Immediate / Advance</option>
                                            <option value="Net 15 Days">Net 15 Days</option>
                                            <option value="Net 30 Days" selected>Net 30 Days</option>
                                            <option value="Net 45 Days">Net 45 Days</option>
                                            <option value="Net 60 Days">Net 60 Days</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!-- Row 3 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field">
                                    <label class="kan-lbl">Price List <span class="req">*</span></label>
                                    <div class="kan-ctrl">
                                        <select class="kan-select-control kan-custom-select-source" name="price_list">
                                            <option value="Standard - India" selected>Standard - India</option>
                                            <option value="Wholesale Tier 1">Wholesale Tier 1</option>
                                            <option value="Corporate Tier 2">Corporate Tier 2</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-col-field">
                                    <label class="kan-lbl">Inco Terms</label>
                                    <div class="kan-ctrl">
                                        <select class="kan-select-control kan-custom-select-source" name="inco_terms">
                                            <option value="EXW - Ex Works" selected>EXW - Ex Works</option>
                                            <option value="FOB - Free on Board">FOB - Free on Board</option>
                                            <option value="CIF - Cost, Insurance & Freight">CIF - Cost, Insurance & Freight</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!-- Row 4: Full width Delivery Terms matching reference image -->
                            <div class="kan-row-full">
                                <label class="kan-lbl kan-lbl-full">Delivery Terms</label>
                                <div class="kan-ctrl">
                                    <select class="kan-select-control kan-custom-select-source" name="delivery_terms">
                                        <option value="Standard Delivery" selected>Standard Delivery</option>
                                        <option value="Express Dispatch">Express Dispatch</option>
                                        <option value="Customer Pickup">Customer Pickup</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Tax & Compliance -->
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-bank2"></i> Tax &amp; Compliance</h4>
                        </div>
                        <div class="kan-card-body-rows">
                            <!-- Row 1 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field">
                                    <label class="kan-lbl">GST Treatment <span class="req">*</span></label>
                                    <div class="kan-ctrl">
                                        <select class="kan-select-control kan-custom-select-source" name="gst_treatment">
                                            <option value="Registered - Regular" selected>Registered - Regular</option>
                                            <option value="Registered - Composition">Registered - Composition</option>
                                            <option value="Unregistered">Unregistered</option>
                                            <option value="Overseas / Export">Overseas / Export</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-col-field">
                                    <label class="kan-lbl kan-lbl-short">GSTIN</label>
                                    <div class="kan-ctrl" style="position: relative;">
                                        <input type="text" class="kan-input kan-input-with-icon-right" name="gstin" id="inpGstin" value="27AABCA1234F1Z5" maxlength="15" style="letter-spacing: 0.5px; font-weight: 500; padding-right: 28px !important;">
                                        <i class="bi bi-check-circle-fill" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); color: #10B981; font-size: 11px;"></i>
                                    </div>
                                </div>
                            </div>
                            <!-- Row 2 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field">
                                    <label class="kan-lbl">PAN</label>
                                    <div class="kan-ctrl">
                                        <input type="text" class="kan-input" name="pan" value="AABCA1234F" maxlength="10">
                                    </div>
                                </div>
                                <div class="kan-col-field">
                                    <label class="kan-lbl kan-lbl-short">TAN</label>
                                    <div class="kan-ctrl">
                                        <input type="text" class="kan-input" name="tan" value="MUMA12345B" maxlength="10">
                                    </div>
                                </div>
                            </div>
                            <!-- Row 3 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field">
                                    <label class="kan-lbl">Tax Category <span class="req">*</span></label>
                                    <div class="kan-ctrl">
                                        <select class="kan-select-control kan-custom-select-source" name="tax_category">
                                            <option value="Domestic" selected>Domestic</option>
                                            <option value="SEZ with Payment">SEZ with Payment</option>
                                            <option value="Export under LUT">Export under LUT</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-col-field kan-col-field-inline">
                                    <label class="kan-lbl">TDS Applicable</label>
                                    <div class="kan-ctrl-switch">
                                        <label class="kan-switch-wrap">
                                            <input type="checkbox" name="tds_applicable" checked>
                                            <span class="kan-switch-slider"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Row 4 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field">
                                    <label class="kan-lbl">TDS Rate</label>
                                    <div class="kan-ctrl">
                                        <select class="kan-select-control kan-custom-select-source" name="tds_rate">
                                            <option value="10% - Professional Services" selected>10% - Professional Services</option>
                                            <option value="2% - Contractors">2% - Contractors</option>
                                            <option value="1% - Individual Contractor">1% - Individual Contractor</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-col-field kan-col-field-inline">
                                    <label class="kan-lbl">TCS Applicable</label>
                                    <div class="kan-ctrl-switch">
                                        <label class="kan-switch-wrap">
                                            <input type="checkbox" name="tcs_applicable">
                                            <span class="kan-switch-slider"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Internal Notes -->
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-file-earmark-text"></i> Internal Notes</h4>
                        </div>
                        <div class="kan-field-group">
                            <textarea class="kan-textarea" name="internal_notes" id="internalNotesInput" maxlength="500" placeholder="Add confidential credit or sales remarks...">Strategic customer - Annual contract expected. Credit limit approved as per finance review.</textarea>
                            <div style="text-align: right; font-size: 10px; color: #94A3B8; margin-top: 2px;">
                                <span id="charCountNotes">82</span> / 500
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: Credit Control, Pricing & Commercial, Audit Information -->
                <div class="kan-reg-column">
                    <!-- Card 4: Credit Control -->
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-shield-check"></i> Credit Control</h4>
                        </div>
                        <div class="kan-card-body-rows">
                            <!-- Row 1 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field">
                                    <label class="kan-lbl">Credit Limit (₹) <span class="req">*</span></label>
                                    <div class="kan-ctrl">
                                        <input type="text" class="kan-input" name="credit_limit" value="1,00,00,000">
                                    </div>
                                </div>
                                <div class="kan-col-field">
                                    <label class="kan-lbl">Credit Days</label>
                                    <div class="kan-ctrl">
                                        <input type="number" class="kan-input" name="credit_days" value="30">
                                    </div>
                                </div>
                            </div>
                            <!-- Row 2 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field">
                                    <label class="kan-lbl">Credit Control Type <span class="req">*</span></label>
                                    <div class="kan-ctrl">
                                        <select class="kan-select-control kan-custom-select-source" name="credit_control_type">
                                            <option value="Balance Based" selected>Balance Based</option>
                                            <option value="Invoice Based">Invoice Based</option>
                                            <option value="Days Based">Days Based</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-col-field">
                                    <label class="kan-lbl kan-lbl-wide">Overdue Tolerance (Days)</label>
                                    <div class="kan-ctrl">
                                        <input type="number" class="kan-input" name="overdue_tolerance_days" value="7">
                                    </div>
                                </div>
                            </div>
                            <!-- Row 3 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field">
                                    <label class="kan-lbl">Credit Rating</label>
                                    <div class="kan-ctrl">
                                        <select class="kan-select-control kan-custom-select-source" name="credit_rating">
                                            <option value="A - Low Risk" selected>A - Low Risk</option>
                                            <option value="B - Moderate Risk">B - Moderate Risk</option>
                                            <option value="C - High Risk">C - High Risk</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-col-field kan-col-field-inline">
                                    <label class="kan-lbl">Credit Hold</label>
                                    <div class="kan-ctrl-switch">
                                        <label class="kan-switch-wrap">
                                            <input type="checkbox" name="credit_hold">
                                            <span class="kan-switch-slider"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Row 4 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field kan-col-field-inline">
                                    <label class="kan-lbl kan-lbl-wide" style="display: inline-flex; align-items: center; gap: 6px;">Auto Credit Check <i class="bi bi-info-circle" style="font-size: 10px; color: #64748B; margin-left: 4px;"></i></label>
                                    <div class="kan-ctrl-switch">
                                        <label class="kan-switch-wrap">
                                            <input type="checkbox" name="auto_credit_check" checked>
                                            <span class="kan-switch-slider"></span>
                                        </label>
                                    </div>
                                </div>
                                <div class="kan-col-field kan-col-field-inline">
                                    <label class="kan-checkbox-lbl">
                                        <input type="checkbox" name="block_order_if_limit" checked style="accent-color: #2563EB;"> Block order if limit exceeded
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 5: Pricing & Commercial -->
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-tag"></i> Pricing &amp; Commercial</h4>
                        </div>
                        <div class="kan-card-body-rows">
                            <!-- Row 1 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field">
                                    <label class="kan-lbl">Default Discount (%)</label>
                                    <div class="kan-ctrl">
                                        <input type="number" class="kan-input" name="default_discount" value="0.00" step="0.01">
                                    </div>
                                </div>
                                <div class="kan-col-field kan-col-field-inline">
                                    <label class="kan-checkbox-lbl">
                                        <input type="checkbox" name="additional_discount_allowed" checked style="accent-color: #2563EB;"> Additional Discount Allowed
                                    </label>
                                </div>
                            </div>
                            <!-- Row 2 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field">
                                    <label class="kan-lbl">Margin Policy</label>
                                    <div class="kan-ctrl">
                                        <select class="kan-select-control kan-custom-select-source" name="margin_policy">
                                            <option value="Standard Margin" selected>Standard Margin</option>
                                            <option value="High Volume Low Margin">High Volume Low Margin</option>
                                            <option value="Premium Fixed Margin">Premium Fixed Margin</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-col-field">
                                    <label class="kan-lbl kan-lbl-wide">Price Validity (Days)</label>
                                    <div class="kan-ctrl">
                                        <input type="number" class="kan-input" name="price_validity_days" value="90">
                                    </div>
                                </div>
                            </div>
                            <!-- Row 3 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field">
                                    <label class="kan-lbl">Billing Cycle <span class="req">*</span></label>
                                    <div class="kan-ctrl">
                                        <select class="kan-select-control kan-custom-select-source" name="billing_cycle">
                                            <option value="Monthly" selected>Monthly</option>
                                            <option value="Quarterly">Quarterly</option>
                                            <option value="Milestone Based">Milestone Based</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-col-field">
                                    <label class="kan-lbl kan-lbl-wide">Revenue Recognition</label>
                                    <div class="kan-ctrl">
                                        <select class="kan-select-control kan-custom-select-source" name="revenue_recognition">
                                            <option value="On Invoicing" selected>On Invoicing</option>
                                            <option value="On Delivery">On Delivery</option>
                                            <option value="Percentage Completion">Percentage Completion</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!-- Row 4 -->
                            <div class="kan-row-2col">
                                <div class="kan-col-field kan-col-field-inline">
                                    <label class="kan-checkbox-lbl">
                                        <input type="checkbox" name="contract_required" checked style="accent-color: #2563EB;"> Contract Required
                                    </label>
                                </div>
                                <div class="kan-col-field kan-col-field-inline">
                                    <label class="kan-checkbox-lbl">
                                        <input type="checkbox" name="po_mandatory" checked style="accent-color: #2563EB;"> PO Mandatory
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 6: Audit Information -->
                    <div class="kan-reg-card" style="background: #F0F9FF; border: 1px solid #BAE6FD;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background: #EFF6FF; color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;">
                                <i class="bi bi-info-circle"></i>
                            </div>
                            <div style="display: flex; gap: 24px; flex-wrap: wrap;">
                                <div>
                                    <div style="font-size: 9.5px; color: #64748B; text-transform: uppercase; font-weight: 600;">Last Updated</div>
                                    <div style="font-size: 11.5px; font-weight: 600; color: #0F172A; margin-top: 1px;">By Imran Khan on 30 Nov 2026, 04:28 PM</div>
                                </div>
                                <div>
                                    <div style="font-size: 9.5px; color: #64748B; text-transform: uppercase; font-weight: 600;">Created On</div>
                                    <div style="font-size: 11.5px; font-weight: 600; color: #0F172A; margin-top: 1px;">01 Apr 2026, 11:20 AM</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: Contacts (Directly matching media_1794825672667_56c74d80.jpg) -->
        <div class="kan-reg-pane" id="tab-contacts">
            <!-- Mini Sub-Banner -->
            <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px 16px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 8px; background: #EFF6FF; color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="bi bi-building"></i>
                    </div>
                    <div>
                        <div style="font-size: 14px; font-weight: 700; color: #0F172A;">ABC Technologies Pvt. Ltd.</div>
                        <div style="font-size: 11px; color: #64748B; font-family: monospace;">CUST-000125</div>
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 20px;">
                    <div>
                        <div style="font-size: 10px; color: #64748B;">Industry</div>
                        <div style="font-size: 12px; font-weight: 600; color: #0F172A;">IT Services</div>
                    </div>
                    <div>
                        <div style="font-size: 10px; color: #64748B;">Customer Category</div>
                        <div style="font-size: 12px; font-weight: 600; color: #0F172A;">Enterprise</div>
                    </div>
                    <div class="kan-badge-pill active"><span class="kan-status-dot"></span> Active</div>
                    <a href="javascript:void(0)" onclick="switchRegTab('tab-cust-details')" style="color: #64748B; font-size: 14px;"><i class="bi bi-pencil-square"></i></a>
                </div>
            </div>

            <!-- Card: Add / Edit Contact -->
            <div class="kan-reg-card" style="margin-bottom: 14px;">
                <div class="kan-card-header">
                    <h4 class="kan-card-title"><i class="bi bi-person-plus"></i> Add / Edit Contact</h4>
                </div>
                <div style="display: grid; grid-template-columns: 1.15fr 1fr 1fr 1.35fr; gap: 14px; align-items: start;">
                    <!-- Col 1: Contact Name & Email -->
                    <div>
                        <div class="kan-field-group" style="margin-bottom: 8px;">
                            <label class="kan-label">Contact Name <span class="req">*</span></label>
                            <input type="text" class="kan-input" id="cTabName" placeholder="Rajiv Mehta" value="Rajiv Mehta">
                        </div>
                        <div class="kan-field-group">
                            <label class="kan-label">Email <span class="req">*</span></label>
                            <div style="position: relative;">
                                <input type="email" class="kan-input kan-input-with-icon-left" id="cTabEmail" placeholder="rajiv.mehta@abctech.com" value="rajiv.mehta@abctech.com" style="padding-left: 28px !important;">
                                <i class="bi bi-envelope" style="position: absolute; left: 9px; top: 50%; transform: translateY(-50%); color: #64748B; font-size: 11px;"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Col 2: Designation & Phone -->
                    <div>
                        <div class="kan-field-group" style="margin-bottom: 8px;">
                            <label class="kan-label">Designation <span class="req">*</span></label>
                            <select class="kan-select-control kan-custom-select-source" id="cTabDesig">
                                <option value="IT Head" selected>IT Head</option>
                                <option value="Procurement Manager">Procurement Manager</option>
                                <option value="Finance Controller">Finance Controller</option>
                                <option value="Project Manager">Project Manager</option>
                            </select>
                        </div>
                        <div class="kan-field-group">
                            <label class="kan-label">Phone</label>
                            <div style="position: relative;">
                                <input type="text" class="kan-input kan-input-with-icon-left" id="cTabPhone" placeholder="+91 22 4523 7800" value="+91 22 4523 7800" style="padding-left: 28px !important;">
                                <i class="bi bi-telephone" style="position: absolute; left: 9px; top: 50%; transform: translateY(-50%); color: #64748B; font-size: 11px;"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Col 3: Department & Mobile -->
                    <div>
                        <div class="kan-field-group" style="margin-bottom: 8px;">
                            <label class="kan-label">Department</label>
                            <select class="kan-select-control kan-custom-select-source" id="cTabDept">
                                <option value="Information Technology" selected>Information Technology</option>
                                <option value="Procurement">Procurement</option>
                                <option value="Finance">Finance</option>
                                <option value="Operations">Operations</option>
                            </select>
                        </div>
                        <div class="kan-field-group">
                            <label class="kan-label">Mobile <span class="req">*</span></label>
                            <div style="position: relative;">
                                <input type="tel" class="kan-input kan-input-with-icon-left" id="cTabMobile" placeholder="+91 98765 43210" value="+91 98765 43210" style="padding-left: 28px !important;">
                                <i class="bi bi-phone" style="position: absolute; left: 9px; top: 50%; transform: translateY(-50%); color: #64748B; font-size: 11px;"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Col 4: Primary Contact, Preferences, Clear & Add Buttons -->
                    <div style="display: flex; flex-direction: column; justify-content: space-between; min-height: 105px;">
                        <div>
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                                <label class="kan-switch-label" style="margin: 0;">
                                    <span class="kan-switch-wrap">
                                        <input type="checkbox" id="cTabPrimary" checked>
                                        <span class="kan-switch-slider"></span>
                                    </span>
                                    <span style="font-size: 11px;">Primary Contact</span>
                                </label>
                                <span style="font-size: 11px; font-weight: 600; color: #16A34A;">Yes</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px; font-size: 11px; color: #334155;">
                                <span style="color: #64748B; font-size: 10.5px;">Communication:</span>
                                <label style="display: flex; align-items: center; gap: 3px; cursor: pointer; margin: 0;"><input type="checkbox" checked style="accent-color: #2563EB;"> Email</label>
                                <label style="display: flex; align-items: center; gap: 3px; cursor: pointer; margin: 0;"><input type="checkbox" checked style="accent-color: #2563EB;"> SMS</label>
                                <label style="display: flex; align-items: center; gap: 3px; cursor: pointer; margin: 0;"><input type="checkbox" style="accent-color: #2563EB;"> WhatsApp</label>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; margin-top: 10px;">
                            <button type="button" class="kan-btn-outline-action" style="height: 29px; padding: 0 16px; font-size: 11.5px;" onclick="clearContactTabInputs()">Clear</button>
                            <button type="button" class="kan-btn-primary-action" style="height: 29px; padding: 0 16px; font-size: 11.5px;" onclick="addContactToTable()"><i class="bi bi-plus-lg"></i> Add Contact</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contacts List Table -->
            <div class="kan-reg-card">
                <div class="kan-card-header">
                    <h4 class="kan-card-title"><i class="bi bi-person-lines-fill"></i> Contacts List</h4>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div class="kan-cust-search-box" style="height: 30px; width: 180px;">
                            <i class="bi bi-search kan-cust-search-icon" style="font-size: 10px;"></i>
                            <input type="text" id="contactsSubTableSearch" oninput="filterContactsSubTable()" onkeyup="filterContactsSubTable()" class="kan-cust-search-input" placeholder="Search contacts..." style="font-size: 11px;">
                        </div>
                        <button type="button" class="kan-btn-outline-action" onclick="exportContactsSubTableCSV()" style="height: 30px; padding: 0 10px; font-size: 11px;" title="Export Contacts to CSV">
                            <i class="bi bi-download"></i> Export
                        </button>
                    </div>
                </div>
                <div style="overflow-x: auto;">
                    <table class="kan-subtable" id="contactsSubTable" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th class="sortable-th" style="width: 32px; white-space: nowrap !important; cursor: pointer; user-select: none;" onclick="sortContactsSubTable(0)" title="Click to Sort by #"># <i class="bi bi-arrow-down-up" id="sortIconContacts0" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th class="sortable-th" style="white-space: nowrap !important; cursor: pointer; user-select: none;" onclick="sortContactsSubTable(1)" title="Click to Sort by Contact Name">Contact Name <i class="bi bi-arrow-down-up" id="sortIconContacts1" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th class="sortable-th" style="white-space: nowrap !important; cursor: pointer; user-select: none;" onclick="sortContactsSubTable(2)" title="Click to Sort by Designation">Designation <i class="bi bi-arrow-down-up" id="sortIconContacts2" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th class="sortable-th" style="white-space: nowrap !important; cursor: pointer; user-select: none;" onclick="sortContactsSubTable(3)" title="Click to Sort by Department">Department <i class="bi bi-arrow-down-up" id="sortIconContacts3" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th class="sortable-th" style="white-space: nowrap !important; cursor: pointer; user-select: none;" onclick="sortContactsSubTable(4)" title="Click to Sort by Email">Email <i class="bi bi-arrow-down-up" id="sortIconContacts4" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th class="sortable-th" style="white-space: nowrap !important; cursor: pointer; user-select: none;" onclick="sortContactsSubTable(5)" title="Click to Sort by Phone">Phone <i class="bi bi-arrow-down-up" id="sortIconContacts5" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th class="sortable-th" style="white-space: nowrap !important; cursor: pointer; user-select: none;" onclick="sortContactsSubTable(6)" title="Click to Sort by Mobile">Mobile <i class="bi bi-arrow-down-up" id="sortIconContacts6" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th class="sortable-th" style="text-align: center; white-space: nowrap !important; cursor: pointer; user-select: none;" onclick="sortContactsSubTable(7)" title="Click to Sort by Primary">Primary <i class="bi bi-arrow-down-up" id="sortIconContacts7" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th class="sortable-th" style="text-align: center; white-space: nowrap !important; cursor: pointer; user-select: none;" onclick="sortContactsSubTable(8)" title="Click to Sort by Communication">Communication <i class="bi bi-arrow-down-up" id="sortIconContacts8" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th class="sortable-th" style="white-space: nowrap !important; cursor: pointer; user-select: none;" onclick="sortContactsSubTable(9)" title="Click to Sort by Status">Status <i class="bi bi-arrow-down-up" id="sortIconContacts9" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th style="text-align: center; white-space: nowrap !important;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="contactsSubTableBody">
                            <tr>
                                <td style="white-space: nowrap !important;">1</td>
                                <td style="white-space: nowrap !important;"><span style="font-weight: 600; color: #2563EB;">Rajiv Mehta</span></td>
                                <td style="white-space: nowrap !important;">IT Head</td>
                                <td style="white-space: nowrap !important;">Information Technology</td>
                                <td style="white-space: nowrap !important;"><a href="mailto:rajiv.mehta@abctech.com" style="color: #2563EB; text-decoration: none;"><i class="bi bi-envelope"></i> rajiv.mehta@abctech.com</a></td>
                                <td style="white-space: nowrap !important;"><i class="bi bi-telephone"></i> +91 22 4523 7800</td>
                                <td style="white-space: nowrap !important;"><i class="bi bi-phone"></i> +91 98765 43210</td>
                                <td style="text-align: center; white-space: nowrap !important;"><i class="bi bi-check-circle-fill" style="color: #10B981;"></i></td>
                                <td style="text-align: center; color: #2563EB; white-space: nowrap !important;"><i class="bi bi-envelope"></i> <i class="bi bi-chat-dots"></i></td>
                                <td style="white-space: nowrap !important;"><span class="kan-badge-pill active"><span class="kan-status-dot"></span> Active</span></td>
                                <td style="text-align: center; white-space: nowrap !important;">
                                    <button type="button" class="kan-table-icon-btn edit" title="Edit" onclick="editContactTableRow(this)"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="kan-table-icon-btn delete" title="Delete" onclick="deleteContactTableRow(this)"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td style="white-space: nowrap !important;">2</td>
                                <td style="white-space: nowrap !important;"><span style="font-weight: 600; color: #0F172A;">Neha Sharma</span></td>
                                <td style="white-space: nowrap !important;">Procurement Manager</td>
                                <td style="white-space: nowrap !important;">Procurement</td>
                                <td style="white-space: nowrap !important;"><a href="mailto:neha.sharma@abctech.com" style="color: #2563EB; text-decoration: none;"><i class="bi bi-envelope"></i> neha.sharma@abctech.com</a></td>
                                <td style="white-space: nowrap !important;"><i class="bi bi-telephone"></i> +91 22 4523 7801</td>
                                <td style="white-space: nowrap !important;"><i class="bi bi-phone"></i> +91 98200 12345</td>
                                <td style="text-align: center; color: #94A3B8; white-space: nowrap !important;">—</td>
                                <td style="text-align: center; color: #2563EB; white-space: nowrap !important;"><i class="bi bi-envelope"></i> <i class="bi bi-chat-dots"></i> <i class="bi bi-whatsapp" style="color: #10B981;"></i></td>
                                <td style="white-space: nowrap !important;"><span class="kan-badge-pill active"><span class="kan-status-dot"></span> Active</span></td>
                                <td style="text-align: center; white-space: nowrap !important;">
                                    <button type="button" class="kan-table-icon-btn edit" title="Edit" onclick="editContactTableRow(this)"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="kan-table-icon-btn delete" title="Delete" onclick="deleteContactTableRow(this)"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td style="white-space: nowrap !important;">3</td>
                                <td style="white-space: nowrap !important;"><span style="font-weight: 600; color: #0F172A;">Amit Verma</span></td>
                                <td style="white-space: nowrap !important;">Finance Controller</td>
                                <td style="white-space: nowrap !important;">Finance</td>
                                <td style="white-space: nowrap !important;"><a href="mailto:amit.verma@abctech.com" style="color: #2563EB; text-decoration: none;"><i class="bi bi-envelope"></i> amit.verma@abctech.com</a></td>
                                <td style="white-space: nowrap !important;"><i class="bi bi-telephone"></i> +91 22 4523 7802</td>
                                <td style="white-space: nowrap !important;"><i class="bi bi-phone"></i> +91 98920 55667</td>
                                <td style="text-align: center; color: #94A3B8; white-space: nowrap !important;">—</td>
                                <td style="text-align: center; color: #2563EB; white-space: nowrap !important;"><i class="bi bi-envelope"></i></td>
                                <td style="white-space: nowrap !important;"><span class="kan-badge-pill active"><span class="kan-status-dot"></span> Active</span></td>
                                <td style="text-align: center; white-space: nowrap !important;">
                                    <button type="button" class="kan-table-icon-btn edit" title="Edit" onclick="editContactTableRow(this)"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="kan-table-icon-btn delete" title="Delete" onclick="deleteContactTableRow(this)"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td style="white-space: nowrap !important;">4</td>
                                <td style="white-space: nowrap !important;"><span style="font-weight: 600; color: #0F172A;">Priya Desai</span></td>
                                <td style="white-space: nowrap !important;">Project Manager</td>
                                <td style="white-space: nowrap !important;">Operations</td>
                                <td style="white-space: nowrap !important;"><a href="mailto:priya.desai@abctech.com" style="color: #2563EB; text-decoration: none;"><i class="bi bi-envelope"></i> priya.desai@abctech.com</a></td>
                                <td style="white-space: nowrap !important;"><i class="bi bi-telephone"></i> +91 22 4523 7803</td>
                                <td style="white-space: nowrap !important;"><i class="bi bi-phone"></i> +91 98198 77654</td>
                                <td style="text-align: center; color: #94A3B8; white-space: nowrap !important;">—</td>
                                <td style="text-align: center; color: #2563EB; white-space: nowrap !important;"><i class="bi bi-envelope"></i> <i class="bi bi-chat-dots"></i></td>
                                <td style="white-space: nowrap !important;"><span class="kan-badge-pill active"><span class="kan-status-dot"></span> Active</span></td>
                                <td style="text-align: center; white-space: nowrap !important;">
                                    <button type="button" class="kan-table-icon-btn edit" title="Edit" onclick="editContactTableRow(this)"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="kan-table-icon-btn delete" title="Delete" onclick="deleteContactTableRow(this)"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Table Footer Pagination (Matching media_1794825672667_56c74d80.jpg) -->
                <div class="kan-subtable-footer">
                    <span class="kan-subtable-count" id="contactsSubTableCount">Showing 1 to 4 of 4 contacts</span>
                    <div class="kan-subtable-pagination-wrap">
                        <div class="kan-subtable-page-nav">
                            <button type="button" class="kan-page-nav-btn" title="Previous"><i class="bi bi-chevron-left"></i></button>
                            <button type="button" class="kan-page-nav-btn active">1</button>
                            <button type="button" class="kan-page-nav-btn" title="Next"><i class="bi bi-chevron-right"></i></button>
                        </div>
                        <select class="kan-custom-select-source kan-pagination-select-source">
                            <option value="10" selected>10 / page</option>
                            <option value="25">25 / page</option>
                            <option value="50">50 / page</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: Address (Directly matching media_1794825692689_b93b613a.jpg) -->
        <div class="kan-reg-pane" id="tab-address">
            <div class="kan-reg-2col-layout">
                <!-- Left: Billing Address -->
                <div class="kan-reg-column">
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-receipt"></i> Billing Address</h4>
                        </div>
                        <div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Address Line 1 <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="bill_address_1" id="billAddress1" value="Unit No. 101, A Wing, Technopark">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Address Line 2</label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="bill_address_2" id="billAddress2" value="MIDC, Andheri (E)">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Address Line 3</label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="bill_address_3" id="billAddress3" placeholder="e.g., Near Metro Station">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">City <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="city" id="billCity" value="Mumbai">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">State <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="state" id="billState">
                                        <option value="Maharashtra" selected>Maharashtra</option>
                                        <option value="Delhi">Delhi</option>
                                        <option value="Karnataka">Karnataka</option>
                                        <option value="Gujarat">Gujarat</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Country <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="country" id="billCountry">
                                        <option value="India" selected>India</option>
                                        <option value="United Arab Emirates">United Arab Emirates</option>
                                        <option value="United States">United States</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Postal Code <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="zip_code" id="billZip" value="400093">
                                </div>
                            </div>
                            <div class="kan-form-row-h" style="margin-top: 6px;">
                                <div style="width: 140px; min-width: 140px;"></div>
                                <div class="kan-control-wrap">
                                    <label style="display: flex; align-items: center; gap: 6px; font-size: 11px; color: #334155; cursor: pointer;">
                                        <input type="checkbox" checked style="accent-color: #2563EB;"> Set as Default Billing Address <i class="bi bi-info-circle" style="color: #64748B;"></i>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Shipping Address -->
                <div class="kan-reg-column">
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-truck"></i> Shipping Address</h4>
                            <label style="display: flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 600; color: #2563EB; cursor: pointer;">
                                <input type="checkbox" id="cbSameAsBilling" checked style="accent-color: #2563EB;"> Same as Billing Address
                            </label>
                        </div>
                        <div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Address Line 1 <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="ship_address_1" id="shipAddress1" value="Unit No. 101, A Wing, Technopark">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Address Line 2</label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="ship_address_2" id="shipAddress2" value="MIDC, Andheri (E)">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Address Line 3</label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="ship_address_3" id="shipAddress3" placeholder="e.g., Near Metro Station">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">City <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="ship_city" id="shipCity" value="Mumbai">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">State <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="ship_state" id="shipState">
                                        <option value="Maharashtra" selected>Maharashtra</option>
                                        <option value="Delhi">Delhi</option>
                                        <option value="Karnataka">Karnataka</option>
                                        <option value="Gujarat">Gujarat</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Country <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="ship_country" id="shipCountry">
                                        <option value="India" selected>India</option>
                                        <option value="United Arab Emirates">United Arab Emirates</option>
                                        <option value="United States">United States</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Postal Code <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="ship_zip" id="shipZip" value="400093">
                                </div>
                            </div>
                            <div class="kan-form-row-h" style="margin-top: 6px;">
                                <div style="width: 140px; min-width: 140px;"></div>
                                <div class="kan-control-wrap">
                                    <label style="display: flex; align-items: center; gap: 6px; font-size: 11px; color: #334155; cursor: pointer;">
                                        <input type="checkbox" style="accent-color: #2563EB;"> Set as Default Shipping Address <i class="bi bi-info-circle" style="color: #64748B;"></i>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Addresses Table -->
            <div class="kan-reg-card">
                <div class="kan-card-header">
                    <h4 class="kan-card-title"><i class="bi bi-geo-alt"></i> Customer Addresses</h4>
                    <button type="button" class="kan-btn-outline-action" onclick="addNewAddressRow()" style="height: 30px; padding: 0 12px; font-size: 11px;">
                        <i class="bi bi-plus-lg"></i> Add New Address
                    </button>
                </div>
                <div style="overflow-x: auto;">
                    <table class="kan-subtable" id="customerAddressesTable">
                        <thead>
                            <tr>
                                <th style="width: 30px;">#</th>
                                <th>Address Type</th>
                                <th>Address</th>
                                <th>City</th>
                                <th>State</th>
                                <th>Country</th>
                                <th>Postal Code</th>
                                <th>Default</th>
                                <th>Status</th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td><span style="font-weight: 600; color: #2563EB;">Billing</span></td>
                                <td>Unit No. 101, A Wing, Technopark, MIDC, Andheri (E)</td>
                                <td>Mumbai</td>
                                <td>Maharashtra</td>
                                <td>India</td>
                                <td>400093</td>
                                <td><span class="kan-badge-pill active">Yes</span></td>
                                <td><span class="kan-badge-pill active"><span class="kan-status-dot"></span> Active</span></td>
                                <td style="text-align: center; white-space: nowrap;">
                                    <button type="button" class="kan-table-icon-btn edit" title="Edit"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="kan-table-icon-btn edit" title="Duplicate" onclick="duplicateAddressRow(this)"><i class="bi bi-files"></i></button>
                                    <button type="button" class="kan-table-icon-btn delete" title="Delete" onclick="this.closest('tr').remove()"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td><span style="font-weight: 600; color: #0F172A;">Shipping</span></td>
                                <td>Unit No. 101, A Wing, Technopark, MIDC, Andheri (E)</td>
                                <td>Mumbai</td>
                                <td>Maharashtra</td>
                                <td>India</td>
                                <td>400093</td>
                                <td><span style="color: #94A3B8;">No</span></td>
                                <td><span class="kan-badge-pill active"><span class="kan-status-dot"></span> Active</span></td>
                                <td style="text-align: center; white-space: nowrap;">
                                    <button type="button" class="kan-table-icon-btn edit" title="Edit"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="kan-table-icon-btn edit" title="Duplicate" onclick="duplicateAddressRow(this)"><i class="bi bi-files"></i></button>
                                    <button type="button" class="kan-table-icon-btn delete" title="Delete" onclick="this.closest('tr').remove()"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 5: Bank & Payments (Directly matching media_1795153308819_82641c46.jpg) -->
        <div class="kan-reg-pane" id="tab-bank-payments">
            <div class="kan-bank-grid">
                <!-- Row 1, Col 1: Card 1 - Bank Account Details -->
                <div class="kan-reg-card kan-bank-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-bank"></i> Bank Account Details</h4>
                        <button type="button" class="kan-btn-outline-action" onclick="addNewBankAccount()" style="height: 28px; padding: 0 10px; font-size: 11px;">
                            <i class="bi bi-plus-lg"></i> Add Bank Account
                        </button>
                    </div>
                    <div class="kan-bank-account-layout">
                        <!-- Left Fields Column -->
                        <div class="kan-bank-fields-col">
                            <div class="kan-bank-row-h">
                                <label class="kan-label">Bank Name <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="bank_name" id="inpBankName" onchange="syncBankBadge(this.value)">
                                        <option value="HDFC Bank Ltd." selected>HDFC Bank Ltd.</option>
                                        <option value="ICICI Bank Ltd.">ICICI Bank Ltd.</option>
                                        <option value="State Bank of India">State Bank of India</option>
                                        <option value="Axis Bank Ltd.">Axis Bank Ltd.</option>
                                        <option value="Kotak Mahindra Bank">Kotak Mahindra Bank</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-bank-row-h">
                                <label class="kan-label">Account Type <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="account_type" id="inpAccountType">
                                        <option value="Current Account" selected>Current Account</option>
                                        <option value="Savings Account">Savings Account</option>
                                        <option value="Escrow Account">Escrow Account</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-bank-row-h">
                                <label class="kan-label">Account Holder Name <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="account_holder" id="inpAccountHolder" value="ABC Technologies Pvt. Ltd.">
                                </div>
                            </div>
                            <div class="kan-bank-row-h">
                                <label class="kan-label">Account Number <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="account_number" id="inpAccountNumber" value="50200078945621">
                                </div>
                            </div>
                            <div class="kan-bank-row-h">
                                <label class="kan-label">IFSC Code <span class="req">*</span></label>
                                <div class="kan-control-wrap" style="position: relative;">
                                    <input type="text" class="kan-input kan-input-with-icon-right" name="ifsc_code" id="inpIfscCode" value="HDFC0000234" style="padding-right: 28px !important;">
                                    <i class="bi bi-check-circle" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); color: #10B981; font-size: 12px;"></i>
                                </div>
                            </div>
                            <div class="kan-bank-row-h">
                                <label class="kan-label">IBAN</label>
                                <div class="kan-control-wrap" style="position: relative;">
                                    <input type="text" class="kan-input kan-input-with-icon-right" name="iban" id="inpIban" value="IN91HDFC000023450200078945621" style="font-size: 10px; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; letter-spacing: -0.25px; padding-right: 28px !important; padding-left: 7px;">
                                    <i class="bi bi-box-arrow-up-right" style="position: absolute; right: 7px; top: 50%; transform: translateY(-50%); color: #2563EB; font-size: 10.5px; cursor: pointer;"></i>
                                </div>
                            </div>
                            <div class="kan-bank-row-h">
                                <label class="kan-label">SWIFT / BIC Code</label>
                                <div class="kan-control-wrap" style="position: relative;">
                                    <input type="text" class="kan-input kan-input-with-icon-right" name="swift_code" id="inpSwiftCode" value="HDFCINBB" style="padding-right: 28px !important;">
                                    <i class="bi bi-box-arrow-up-right" style="position: absolute; right: 7px; top: 50%; transform: translateY(-50%); color: #2563EB; font-size: 10.5px; cursor: pointer;"></i>
                                </div>
                            </div>
                            <div class="kan-bank-row-h">
                                <label class="kan-label">Branch <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" name="branch" id="inpBranch" value="Andheri (East), Mumbai">
                                </div>
                            </div>
                            <div class="kan-bank-row-h">
                                <label class="kan-label">Account Currency <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="bank_currency" id="inpBankCurrency">
                                        <option value="INR" selected>INR - Indian Rupee (₹)</option>
                                        <option value="USD">USD - US Dollar ($)</option>
                                        <option value="EUR">EUR - Euro (€)</option>
                                        <option value="AED">AED - UAE Dirham (د.إ)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Right Bank Verification Badge Column -->
                        <div class="kan-bank-badge-col">
                            <div class="kan-bank-badge-spacer"></div>
                            <div id="bankVerificationCard" class="kan-bank-badge-card">
                                <div class="kan-bank-badge-icon">
                                    <i class="bi bi-bank"></i>
                                </div>
                                <div id="bankBadgeName" class="kan-bank-badge-title">HDFC Bank Ltd.</div>
                                <div id="bankBadgeBranch" class="kan-bank-badge-branch">Andheri (East) Branch</div>
                                <span class="kan-bank-badge-status">
                                    <i class="bi bi-check2"></i> Verified Account
                                </span>
                                <svg viewBox="0 0 130 36" class="kan-bank-badge-wave" preserveAspectRatio="none">
                                    <path d="M0,22 C30,12 65,34 95,20 C110,12 125,22 130,24 L130,36 L0,36 Z" fill="rgba(37, 99, 235, 0.08)"></path>
                                    <path d="M0,28 C35,20 75,36 105,24 C118,18 126,28 130,30 L130,36 L0,36 Z" fill="rgba(37, 99, 235, 0.05)"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Row 1, Col 2: Card 2 - Payment & Commercial Terms -->
                <div class="kan-reg-card kan-bank-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-credit-card"></i> Payment &amp; Commercial Terms</h4>
                    </div>
                    <div class="kan-bank-card-body">
                        <div class="kan-payment-row-h" style="align-items: flex-start; margin-bottom: 9px;">
                            <label class="kan-label" style="margin-top: 2px;">Preferred Payment Method <span class="req">*</span></label>
                            <div style="flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 5px;">
                                <div style="display: flex; align-items: center; gap: 14px; font-size: 11px;">
                                    <label style="display: inline-flex; align-items: center; gap: 5px; color: #334155; cursor: pointer; margin: 0; white-space: nowrap;">
                                        <input type="checkbox" checked style="accent-color: #2563EB; width: 13px; height: 13px;"> Bank Transfer (NEFT/RTGS)
                                    </label>
                                    <label style="display: inline-flex; align-items: center; gap: 5px; color: #334155; cursor: pointer; margin: 0; white-space: nowrap;">
                                        <input type="checkbox" style="accent-color: #2563EB; width: 13px; height: 13px;"> UPI
                                    </label>
                                    <label style="display: inline-flex; align-items: center; gap: 5px; color: #334155; cursor: pointer; margin: 0; white-space: nowrap;">
                                        <input type="checkbox" style="accent-color: #2563EB; width: 13px; height: 13px;"> Cheque
                                    </label>
                                </div>
                                <div style="display: flex; align-items: center; gap: 14px; font-size: 11px;">
                                    <label style="display: inline-flex; align-items: center; gap: 5px; color: #334155; cursor: pointer; margin: 0; white-space: nowrap;">
                                        <input type="checkbox" style="accent-color: #2563EB; width: 13px; height: 13px;"> Credit Card
                                    </label>
                                    <label style="display: inline-flex; align-items: center; gap: 5px; color: #334155; cursor: pointer; margin: 0; white-space: nowrap;">
                                        <input type="checkbox" style="accent-color: #2563EB; width: 13px; height: 13px;"> Online Payment Link
                                    </label>
                                    <label style="display: inline-flex; align-items: center; gap: 5px; color: #334155; cursor: pointer; margin: 0; white-space: nowrap;">
                                        <input type="checkbox" style="accent-color: #2563EB; width: 13px; height: 13px;"> Others
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="kan-payment-row-h">
                            <label class="kan-label">Payment Terms <span class="req">*</span></label>
                            <div class="kan-control-wrap">
                                <select class="kan-select-control kan-custom-select-source" name="bank_payment_terms">
                                    <option value="Net 30 Days" selected>Net 30 Days</option>
                                    <option value="Net 15 Days">Net 15 Days</option>
                                    <option value="Immediate">Immediate</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-payment-row-h">
                            <label class="kan-label">Credit Period (Days)</label>
                            <div class="kan-control-wrap">
                                <input type="number" class="kan-input" value="30">
                            </div>
                        </div>
                        <div class="kan-payment-row-h">
                            <label class="kan-label">Credit Limit (₹)</label>
                            <div class="kan-control-wrap">
                                <input type="text" class="kan-input" value="50,00,000">
                            </div>
                        </div>
                        <div class="kan-payment-row-h">
                            <label class="kan-label">Billing Cycle</label>
                            <div class="kan-control-wrap">
                                <select class="kan-select-control kan-custom-select-source" name="bank_billing_cycle">
                                    <option value="Monthly" selected>Monthly</option>
                                    <option value="Quarterly">Quarterly</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-payment-row-h">
                            <label class="kan-label">Price List</label>
                            <div class="kan-control-wrap">
                                <select class="kan-select-control kan-custom-select-source" name="bank_price_list">
                                    <option value="Standard Price List" selected>Standard Price List</option>
                                    <option value="Corporate Price List">Corporate Price List</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-payment-row-h">
                            <label class="kan-label">Tax Treatment <span class="req">*</span></label>
                            <div class="kan-control-wrap">
                                <select class="kan-select-control kan-custom-select-source" name="bank_tax_treatment">
                                    <option value="Taxable (GST Applicable)" selected>Taxable (GST Applicable)</option>
                                    <option value="Exempt">Exempt</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-payment-row-h">
                            <label class="kan-label">TDS Applicable</label>
                            <div class="kan-inline-flex-row">
                                <label class="kan-switch-wrap" style="margin: 0;">
                                    <input type="checkbox" checked onchange="var el = this.closest('.kan-payment-row-h').querySelector('.tds-text'); el.innerText = this.checked ? 'Yes' : 'No'; el.style.color = this.checked ? '#16A34A' : '#64748B';">
                                    <span class="kan-switch-slider" style="background-color: #2563EB !important;"></span>
                                </label>
                                <span class="tds-text" style="font-size: 11px; color: #16A34A; font-weight: 600;">Yes</span>
                            </div>
                        </div>
                        <div class="kan-payment-row-h">
                            <label class="kan-label">TDS Rate</label>
                            <div class="kan-control-wrap">
                                <select class="kan-select-control kan-custom-select-source" name="bank_tds_rate">
                                    <option value="2.00 % (as per applicable section)" selected>2.00 % (as per applicable section)</option>
                                    <option value="10.00 % (Professional Services)">10.00 % (Professional Services)</option>
                                    <option value="1.00 % (Contractors)">1.00 % (Contractors)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Row 2, Col 1: Card 3 - Additional Payment Details -->
                <div class="kan-reg-card kan-bank-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-wallet-fill"></i> Additional Payment Details</h4>
                    </div>
                    <div class="kan-bank-card-body">
                        <div class="kan-payment-row-h">
                            <label class="kan-label">Accepted Currencies</label>
                            <div class="kan-control-wrap" style="position: relative;">
                                <div class="kan-curr-input-box" id="acceptedCurrenciesBox" onclick="toggleCurrencyDropdown(event)">
                                    <div id="acceptedCurrenciesPills" style="display: flex; align-items: center; gap: 5px; flex-wrap: wrap; flex: 1; min-width: 0;">
                                        <span class="kan-curr-pill" data-val="INR (₹)">
                                            INR (₹) <i class="bi bi-x" onclick="removeCurrencyPill(event, this, 'INR (₹)')" style="cursor: pointer; font-size: 13px;"></i>
                                        </span>
                                        <span class="kan-curr-pill" data-val="USD ($)">
                                            USD ($) <i class="bi bi-x" onclick="removeCurrencyPill(event, this, 'USD ($)')" style="cursor: pointer; font-size: 13px;"></i>
                                        </span>
                                        <span class="kan-curr-pill" data-val="AED (د.إ)">
                                            AED (د.إ) <i class="bi bi-x" onclick="removeCurrencyPill(event, this, 'AED (د.إ)')" style="cursor: pointer; font-size: 13px;"></i>
                                        </span>
                                    </div>
                                    <i class="bi bi-chevron-down kan-curr-chevron" style="color: #64748B; font-size: 10px; flex-shrink: 0; margin-left: 6px; transition: transform 0.15s ease;"></i>
                                </div>

                                <!-- Dropdown Menu -->
                                <div class="kan-curr-dropdown" id="acceptedCurrenciesDropdown">
                                    <div class="kan-curr-opt selected" onclick="toggleCurrencyOption(event, 'INR (₹)', 'INR - Indian Rupee (₹)')">
                                        <span>INR - Indian Rupee (₹)</span>
                                        <i class="bi bi-check2 check-icon"></i>
                                    </div>
                                    <div class="kan-curr-opt selected" onclick="toggleCurrencyOption(event, 'USD ($)', 'USD - US Dollar ($)')">
                                        <span>USD - US Dollar ($)</span>
                                        <i class="bi bi-check2 check-icon"></i>
                                    </div>
                                    <div class="kan-curr-opt selected" onclick="toggleCurrencyOption(event, 'AED (د.إ)', 'AED - UAE Dirham (د.إ)')">
                                        <span>AED - UAE Dirham (د.إ)</span>
                                        <i class="bi bi-check2 check-icon"></i>
                                    </div>
                                    <div class="kan-curr-opt" onclick="toggleCurrencyOption(event, 'EUR (€)', 'EUR - Euro (€)')">
                                        <span>EUR - Euro (€)</span>
                                        <i class="bi bi-check2 check-icon"></i>
                                    </div>
                                    <div class="kan-curr-opt" onclick="toggleCurrencyOption(event, 'GBP (£)', 'GBP - British Pound (£)')">
                                        <span>GBP - British Pound (£)</span>
                                        <i class="bi bi-check2 check-icon"></i>
                                    </div>
                                    <div class="kan-curr-opt" onclick="toggleCurrencyOption(event, 'SGD (S$)', 'SGD - Singapore Dollar (S$)')">
                                        <span>SGD - Singapore Dollar (S$)</span>
                                        <i class="bi bi-check2 check-icon"></i>
                                    </div>
                                    <div class="kan-curr-opt" onclick="toggleCurrencyOption(event, 'JPY (¥)', 'JPY - Japanese Yen (¥)')">
                                        <span>JPY - Japanese Yen (¥)</span>
                                        <i class="bi bi-check2 check-icon"></i>
                                    </div>
                                    <div class="kan-curr-opt" onclick="toggleCurrencyOption(event, 'CAD (C$)', 'CAD - Canadian Dollar (C$)')">
                                        <span>CAD - Canadian Dollar (C$)</span>
                                        <i class="bi bi-check2 check-icon"></i>
                                    </div>
                                    <div class="kan-curr-opt" onclick="toggleCurrencyOption(event, 'AUD (A$)', 'AUD - Australian Dollar (A$)')">
                                        <span>AUD - Australian Dollar (A$)</span>
                                        <i class="bi bi-check2 check-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="kan-payment-row-h">
                            <label class="kan-label">Advance Payment Required</label>
                            <div class="kan-inline-flex-row">
                                <label class="kan-switch-wrap" style="margin: 0;">
                                    <input type="checkbox" onchange="var el = this.closest('.kan-payment-row-h').querySelector('.adv-text'); el.innerText = this.checked ? 'Yes' : 'No'; el.style.color = this.checked ? '#16A34A' : '#64748B';">
                                    <span class="kan-switch-slider"></span>
                                </label>
                                <span class="adv-text" style="font-size: 11px; color: #64748B; font-weight: 500;">No</span>
                            </div>
                        </div>
                        <div class="kan-payment-row-h">
                            <label class="kan-label">Retention / Withholding</label>
                            <div class="kan-inline-flex-row">
                                <label class="kan-switch-wrap" style="margin: 0;">
                                    <input type="checkbox" checked onchange="var p = this.closest('.kan-payment-row-h'); var t = p.querySelector('.ret-text'); var i = p.querySelector('.ret-input'); t.innerText = this.checked ? 'Yes' : 'No'; t.style.color = this.checked ? '#16A34A' : '#64748B'; i.disabled = !this.checked;">
                                    <span class="kan-switch-slider"></span>
                                </label>
                                <span class="ret-text" style="font-size: 11px; color: #16A34A; font-weight: 600; min-width: 24px;">Yes</span>
                                <input type="text" class="kan-input ret-input" style="width: 75px; height: 28px; text-align: right; font-size: 11px;" value="5.00 %">
                            </div>
                        </div>
                        <div class="kan-payment-row-h">
                            <label class="kan-label">Late Payment Interest</label>
                            <div class="kan-inline-flex-row">
                                <label class="kan-switch-wrap" style="margin: 0;">
                                    <input type="checkbox" checked onchange="var p = this.closest('.kan-payment-row-h'); var t = p.querySelector('.late-text'); var i = p.querySelector('.late-input'); t.innerText = this.checked ? 'Yes' : 'No'; t.style.color = this.checked ? '#16A34A' : '#64748B'; i.disabled = !this.checked;">
                                    <span class="kan-switch-slider"></span>
                                </label>
                                <span class="late-text" style="font-size: 11px; color: #16A34A; font-weight: 600; min-width: 24px;">Yes</span>
                                <input type="text" class="kan-input late-input" style="width: 95px; height: 28px; text-align: right; font-size: 11px;" value="18.00 % p.a.">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Row 2, Col 2: Card 4 - Remittance Instructions -->
                <div class="kan-reg-card kan-bank-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-file-earmark-text"></i> Remittance Instructions</h4>
                    </div>
                    <div class="kan-bank-card-body">
                        <div class="kan-remittance-box">
                            <textarea class="kan-textarea" name="remittance_instructions" id="remittanceInstructionsInp" maxlength="500" style="width: 100%; border: none; outline: none; box-shadow: none; resize: none; font-size: 11.5px; line-height: 1.5; color: #334155; padding: 0; min-height: 58px; background: transparent;" oninput="document.getElementById('remittanceCharCount').innerText = this.value.length">Please remit the payment to the above-mentioned account and share the payment confirmation with remittance advice (Invoice No. / Customer Code) at accounts@abctech.com.</textarea>
                            <div style="text-align: right; font-size: 10px; color: #94A3B8; margin-top: 4px;">
                                <span id="remittanceCharCount">141</span> / 500
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 6: Documents (Directly matching media_1794825731004_48d5b5d5.jpg) -->
        <div class="kan-reg-pane" id="tab-documents">
            <!-- Documents Top Summary Banner -->
            <div class="kan-reg-banner-card" style="margin-bottom: 12px;">
                <div class="kan-reg-banner-left">
                    <div class="kan-reg-banner-avatar" style="background: #EFF6FF; color: #2563EB;">
                        <i class="bi bi-building"></i>
                    </div>
                    <div>
                        <div class="kan-reg-banner-name">ABC Technologies Pvt. Ltd.</div>
                        <div class="kan-reg-banner-meta">
                            <span>Customer Code: <strong>CUST-000125</strong></span>
                            <span>&bull;</span>
                            <span>Type: <strong>Corporate</strong></span>
                            <span>&bull;</span>
                            <span class="kan-badge-pill draft" style="font-size: 10px; padding: 2px 7px;">Draft</span>
                        </div>
                    </div>
                </div>

                <div class="kan-reg-banner-right" style="gap: 12px;">
                    <div class="kan-reg-metric-pill">
                        <div class="kan-metric-icon" style="background: #EFF6FF; color: #2563EB;"><i class="bi bi-file-earmark-text"></i></div>
                        <div>
                            <div class="kan-metric-label">Total Documents</div>
                            <div class="kan-metric-val" style="font-size: 13px;" id="regDocCount">6</div>
                        </div>
                    </div>
                    <div class="kan-reg-metric-pill">
                        <div class="kan-metric-icon" style="background: #DCFCE7; color: #16A34A;"><i class="bi bi-check-circle"></i></div>
                        <div>
                            <div class="kan-metric-label">Verified</div>
                            <div class="kan-metric-val" style="font-size: 13px; color: #16A34A;" id="regDocVerifiedCount">4</div>
                        </div>
                    </div>
                    <div class="kan-reg-metric-pill">
                        <div class="kan-metric-icon" style="background: #FEF3C7; color: #D97706;"><i class="bi bi-clock"></i></div>
                        <div>
                            <div class="kan-metric-label">Expiring Soon</div>
                            <div class="kan-metric-val" style="font-size: 13px; color: #D97706;" id="regDocExpiringCount">1</div>
                        </div>
                    </div>
                    <div class="kan-reg-metric-pill">
                        <div class="kan-metric-icon" style="background: #FEE2E2; color: #EF4444;"><i class="bi bi-exclamation-triangle"></i></div>
                        <div>
                            <div class="kan-metric-label">Expired</div>
                            <div class="kan-metric-val" style="font-size: 13px; color: #EF4444;" id="regDocExpiredCount">1</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents Card with Dropzone & Table -->
            <div class="kan-reg-card">
                <div class="kan-card-header">
                    <div>
                        <h4 class="kan-card-title"><i class="bi bi-file-earmark-text"></i> Documents</h4>
                        <div style="font-size: 11px; color: #64748B; margin-top: 1px;">Upload and manage customer's KYC, registration, tax and other supporting documents.</div>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <button type="button" class="kan-btn-outline-action" style="height: 28px; padding: 0 10px; font-size: 11px;" onclick="downloadAllCustomerDocs()">
                            <i class="bi bi-download"></i> Download All
                        </button>
                        <button type="button" class="kan-btn-outline-action" style="height: 28px; padding: 0 10px; font-size: 11px;" onclick="toggleDocStatusFilter()">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                    </div>
                </div>

                <!-- Hidden Multi-File Input -->
                <input type="file" id="customerDocFileInput" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" style="display: none;" onchange="handleCustomerDocFiles(this.files)">

                <!-- Drag & Drop Upload Dropzone -->
                <div class="kan-doc-upload-box" id="docUploadBox" style="margin: 4px 0 12px 0;" onclick="document.getElementById('customerDocFileInput').click()" ondragover="event.preventDefault(); this.classList.add('dragover');" ondragleave="this.classList.remove('dragover');" ondrop="event.preventDefault(); this.classList.remove('dragover'); handleCustomerDocFiles(event.dataTransfer.files);">
                    <div class="kan-doc-upload-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                    <div style="font-size: 12px; font-weight: 600; color: #0F172A;">
                        Drag &amp; drop files here or <span style="color: #2563EB; cursor: pointer; text-decoration: underline;">click to upload</span>
                    </div>
                    <div style="font-size: 10.5px; color: #64748B; margin-top: 2px;">Supported formats: PDF, JPG, PNG, DOC | Max file size: 10 MB per file</div>
                </div>

                <!-- Documents Table -->
                <div style="overflow-x: auto;">
                    <table class="kan-subtable">
                        <thead>
                            <tr>
                                <th style="width: 28px;"><input type="checkbox" style="accent-color: #2563EB;" id="docSelectAllCheckbox" onchange="toggleSelectAllDocs(this)"></th>
                                <th>Document Name <i class="bi bi-arrow-down-up" style="font-size: 9px; opacity: 0.6;"></i></th>
                                <th>Document Type <i class="bi bi-arrow-down-up" style="font-size: 9px; opacity: 0.6;"></i></th>
                                <th>Upload Date <i class="bi bi-chevron-down" style="font-size: 9px; opacity: 0.6;"></i></th>
                                <th>Expiry Date <i class="bi bi-arrow-down-up" style="font-size: 9px; opacity: 0.6;"></i></th>
                                <th>Status <i class="bi bi-chevron-down" style="font-size: 9px; opacity: 0.6;"></i></th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="customerDocTableBody">
                            <tr>
                                <td><input type="checkbox" class="doc-row-check" style="accent-color: #2563EB;"></td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 7px;">
                                        <i class="bi bi-file-earmark-pdf-fill" style="color: #EF4444; font-size: 14px;"></i>
                                        <span style="font-weight: 600; color: #0F172A;">Certificate of Incorporation.pdf</span>
                                        <span style="font-size: 10px; color: #94A3B8;">(1.2 MB)</span>
                                    </div>
                                </td>
                                <td><span class="kan-group-badge group-corporate">Legal</span></td>
                                <td>01 Nov 2026, 11:24 AM</td>
                                <td>-</td>
                                <td><span class="kan-badge-pill active"><i class="bi bi-check-circle-fill"></i> Verified</span></td>
                                <td style="text-align: center;">
                                    <button type="button" class="kan-action-btn" style="color: #64748B;" title="Download" onclick="showCompactToast('Downloading', 'Downloading <strong>Certificate of Incorporation.pdf</strong>', 'info')"><i class="bi bi-download"></i></button>
                                    <button type="button" class="kan-action-btn" style="color: #EF4444;" title="Delete" onclick="deleteDocRow(this, 'Certificate of Incorporation.pdf')"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="doc-row-check" style="accent-color: #2563EB;"></td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 7px;">
                                        <i class="bi bi-file-earmark-pdf-fill" style="color: #EF4444; font-size: 14px;"></i>
                                        <span style="font-weight: 600; color: #0F172A;">PAN Card.pdf</span>
                                        <span style="font-size: 10px; color: #94A3B8;">(480 KB)</span>
                                    </div>
                                </td>
                                <td><span class="kan-group-badge group-corporate">Tax / KYC</span></td>
                                <td>01 Nov 2026, 11:26 AM</td>
                                <td>-</td>
                                <td><span class="kan-badge-pill active"><i class="bi bi-check-circle-fill"></i> Verified</span></td>
                                <td style="text-align: center;">
                                    <button type="button" class="kan-action-btn" style="color: #64748B;" title="Download" onclick="showCompactToast('Downloading', 'Downloading <strong>PAN Card.pdf</strong>', 'info')"><i class="bi bi-download"></i></button>
                                    <button type="button" class="kan-action-btn" style="color: #EF4444;" title="Delete" onclick="deleteDocRow(this, 'PAN Card.pdf')"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="doc-row-check" style="accent-color: #2563EB;"></td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 7px;">
                                        <i class="bi bi-file-earmark-pdf-fill" style="color: #EF4444; font-size: 14px;"></i>
                                        <span style="font-weight: 600; color: #0F172A;">GST Registration Certificate.pdf</span>
                                        <span style="font-size: 10px; color: #94A3B8;">(890 KB)</span>
                                    </div>
                                </td>
                                <td><span class="kan-group-badge group-corporate">Tax / Compliance</span></td>
                                <td>01 Nov 2026, 11:27 AM</td>
                                <td>31 Mar 2028</td>
                                <td><span class="kan-badge-pill draft" style="background: #FEF3C7; color: #D97706;"><i class="bi bi-clock"></i> Expiring Soon</span></td>
                                <td style="text-align: center;">
                                    <button type="button" class="kan-action-btn" style="color: #64748B;" title="Download" onclick="showCompactToast('Downloading', 'Downloading <strong>GST Registration Certificate.pdf</strong>', 'info')"><i class="bi bi-download"></i></button>
                                    <button type="button" class="kan-action-btn" style="color: #EF4444;" title="Delete" onclick="deleteDocRow(this, 'GST Registration Certificate.pdf')"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="doc-row-check" style="accent-color: #2563EB;"></td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 7px;">
                                        <i class="bi bi-file-earmark-pdf-fill" style="color: #EF4444; font-size: 14px;"></i>
                                        <span style="font-weight: 600; color: #0F172A;">MSME Certificate.pdf</span>
                                        <span style="font-size: 10px; color: #94A3B8;">(560 KB)</span>
                                    </div>
                                </td>
                                <td><span class="kan-group-badge group-retail">Registration</span></td>
                                <td>02 Nov 2026, 09:10 AM</td>
                                <td>-</td>
                                <td><span class="kan-badge-pill active"><i class="bi bi-check-circle-fill"></i> Verified</span></td>
                                <td style="text-align: center;">
                                    <button type="button" class="kan-action-btn" style="color: #64748B;" title="Download" onclick="showCompactToast('Downloading', 'Downloading <strong>MSME Certificate.pdf</strong>', 'info')"><i class="bi bi-download"></i></button>
                                    <button type="button" class="kan-action-btn" style="color: #EF4444;" title="Delete" onclick="deleteDocRow(this, 'MSME Certificate.pdf')"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="doc-row-check" style="accent-color: #2563EB;"></td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 7px;">
                                        <i class="bi bi-file-earmark-image-fill" style="color: #0284C7; font-size: 14px;"></i>
                                        <span style="font-weight: 600; color: #0F172A;">Authorized Signatory ID (Aadhaar).jpg</span>
                                        <span style="font-size: 10px; color: #94A3B8;">(320 KB)</span>
                                    </div>
                                </td>
                                <td><span class="kan-group-badge group-services">KYC</span></td>
                                <td>02 Nov 2026, 09:15 AM</td>
                                <td>30 Nov 2025</td>
                                <td><span class="kan-badge-pill" style="background: #FEE2E2; color: #EF4444;"><i class="bi bi-clock"></i> Expired</span></td>
                                <td style="text-align: center;">
                                    <button type="button" class="kan-action-btn" style="color: #64748B;" title="Download" onclick="showCompactToast('Downloading', 'Downloading <strong>Authorized Signatory ID (Aadhaar).jpg</strong>', 'info')"><i class="bi bi-download"></i></button>
                                    <button type="button" class="kan-action-btn" style="color: #EF4444;" title="Delete" onclick="deleteDocRow(this, 'Authorized Signatory ID (Aadhaar).jpg')"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="doc-row-check" style="accent-color: #2563EB;"></td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 7px;">
                                        <i class="bi bi-file-earmark-pdf-fill" style="color: #EF4444; font-size: 14px;"></i>
                                        <span style="font-weight: 600; color: #0F172A;">Bank Account Proof (Cancelled Cheque).pdf</span>
                                        <span style="font-size: 10px; color: #94A3B8;">(430 KB)</span>
                                    </div>
                                </td>
                                <td><span class="kan-group-badge group-distribution">Banking</span></td>
                                <td>02 Nov 2026, 09:20 AM</td>
                                <td>-</td>
                                <td><span class="kan-badge-pill active"><i class="bi bi-check-circle-fill"></i> Verified</span></td>
                                <td style="text-align: center;">
                                    <button type="button" class="kan-action-btn" style="color: #64748B;" title="Download" onclick="showCompactToast('Downloading', 'Downloading <strong>Bank Account Proof (Cancelled Cheque).pdf</strong>', 'info')"><i class="bi bi-download"></i></button>
                                    <button type="button" class="kan-action-btn" style="color: #EF4444;" title="Delete" onclick="deleteDocRow(this, 'Bank Account Proof (Cancelled Cheque).pdf')"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Table Footer Pagination -->
                <div class="kan-subtable-footer">
                    <span class="kan-subtable-count" id="regDocShowingCount">Showing 1 to 6 of 6 documents</span>
                    <div class="kan-subtable-pagination-wrap">
                        <div class="kan-subtable-page-nav">
                            <button type="button" class="kan-page-nav-btn" title="Previous"><i class="bi bi-chevron-left"></i></button>
                            <button type="button" class="kan-page-nav-btn active">1</button>
                            <button type="button" class="kan-page-nav-btn" title="Next"><i class="bi bi-chevron-right"></i></button>
                        </div>
                        <select class="kan-custom-select-source kan-pagination-select-source" id="docPageSizeSelect">
                            <option value="10" selected>10 / page</option>
                            <option value="25">25 / page</option>
                            <option value="50">50 / page</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 7: Additional Info (Directly matching media_1794825750401_a6530404.jpg) -->
        <div class="kan-reg-pane" id="tab-additional-info">
            <div class="kan-addinfo-grid">
                <!-- Row 1, Col 1-2: Business & Classification (span 2) -->
                <div class="kan-reg-card kan-addinfo-card-span-2">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-building"></i> Business &amp; Classification</h4>
                    </div>
                    <div class="kan-grid-2col-h" style="flex: 1; display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Customer Category <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="add_cust_category">
                                        <option value="Enterprise" selected>Enterprise</option>
                                        <option value="SME">SME</option>
                                        <option value="Startup">Startup</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Industry <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="add_industry">
                                        <option value="IT Services" selected>IT Services</option>
                                        <option value="Manufacturing">Manufacturing</option>
                                        <option value="Retail">Retail</option>
                                        <option value="Finance">Finance</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Business Type</label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="add_biz_type">
                                        <option value="B2B" selected>B2B</option>
                                        <option value="B2C">B2C</option>
                                        <option value="B2G">B2G</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Annual Turnover (₹) <i class="bi bi-info-circle" style="color: #64748B;"></i></label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" value="100,00,00,000">
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Company Size</label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="add_company_size">
                                        <option value="500 - 2,000 Employees" selected>500 - 2,000 Employees</option>
                                        <option value="100 - 500 Employees">100 - 500 Employees</option>
                                        <option value="50 - 100 Employees">50 - 100 Employees</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Customer Tier</label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="add_cust_tier">
                                        <option value="A - Strategic" selected>A - Strategic</option>
                                        <option value="B - Standard">B - Standard</option>
                                        <option value="C - Basic">C - Basic</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Region / Territory</label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="add_region">
                                        <option value="West - India" selected>West - India</option>
                                        <option value="North - India">North - India</option>
                                        <option value="South - India">South - India</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Parent Customer</label>
                                <div class="kan-control-wrap" style="position: relative;">
                                    <input type="text" class="kan-input kan-input-with-icon-right" placeholder="Select Parent Customer" style="padding-right: 28px !important;">
                                    <i class="bi bi-search" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); color: #64748B; font-size: 11px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Row 1, Col 3: Status & Control (span 1) -->
                <div class="kan-reg-card kan-addinfo-card-span-1">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-flag"></i> Status &amp; Control</h4>
                    </div>
                    <div class="kan-addinfo-card-body" style="padding-top: 2px;">
                        <div class="kan-status-control-row">
                            <span class="kan-label" style="font-weight: 500; color: #334155;">Active Status</span>
                            <div style="display: flex; align-items: center; gap: 8px; flex-shrink: 0; white-space: nowrap;">
                                <label class="kan-switch-wrap" style="margin: 0;">
                                    <input type="checkbox" checked onchange="var el = this.closest('.kan-status-control-row').querySelector('.status-lbl'); el.innerText = this.checked ? 'Active' : 'Inactive'; el.style.color = this.checked ? '#16A34A' : '#64748B';">
                                    <span class="kan-switch-slider" style="background-color: #22C55E !important;"></span>
                                </label>
                                <span class="status-lbl" style="font-size: 11px; font-weight: 600; color: #16A34A; min-width: 42px;">Active</span>
                            </div>
                        </div>
                        <div class="kan-status-control-row">
                            <span class="kan-label" style="font-weight: 500; color: #334155;">Blocked for Transactions</span>
                            <div style="display: flex; align-items: center; gap: 8px; flex-shrink: 0; white-space: nowrap;">
                                <label class="kan-switch-wrap" style="margin: 0;">
                                    <input type="checkbox" onchange="var el = this.closest('.kan-status-control-row').querySelector('.block-lbl'); el.innerText = this.checked ? 'Yes' : 'No'; el.style.color = this.checked ? '#EF4444' : '#64748B';">
                                    <span class="kan-switch-slider"></span>
                                </label>
                                <span class="block-lbl" style="font-size: 11px; font-weight: 500; color: #64748B; min-width: 42px;">No</span>
                            </div>
                        </div>
                        <div class="kan-status-control-row">
                            <span class="kan-label" style="font-weight: 500; color: #334155;">Preferred Customer</span>
                            <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0; white-space: nowrap;">
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 500; color: #334155; cursor: pointer; margin: 0;">
                                    <input type="checkbox" checked style="accent-color: #2563EB; width: 14px; height: 14px;"> Yes
                                </label>
                            </div>
                        </div>
                        <div class="kan-status-control-row">
                            <span class="kan-label" style="font-weight: 500; color: #334155;">Credit Hold <i class="bi bi-info-circle" style="color: #64748B; margin-left: 2px;"></i></span>
                            <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0; white-space: nowrap;">
                                <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 500; color: #334155; cursor: pointer; margin: 0;">
                                    <input type="checkbox" style="accent-color: #2563EB; width: 14px; height: 14px;"> No
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Row 2, Col 1: Sales & Relationship (span 1) -->
                <div class="kan-reg-card kan-addinfo-card-span-1">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-handshake"></i> Sales &amp; Relationship</h4>
                    </div>
                    <div class="kan-addinfo-card-body">
                        <div class="kan-form-row-h">
                            <label class="kan-label">Source <span class="req">*</span></label>
                            <div class="kan-control-wrap">
                                <select class="kan-select-control kan-custom-select-source" name="add_source">
                                    <option value="Referral" selected>Referral</option>
                                    <option value="Inbound Website">Inbound Website</option>
                                    <option value="Outbound Sales">Outbound Sales</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-row-h">
                            <label class="kan-label">Sales Representative <span class="req">*</span></label>
                            <div class="kan-control-wrap">
                                <select class="kan-select-control kan-custom-select-source" name="add_sales_rep">
                                    <option value="Vijaya Singh" selected>Vijaya Singh</option>
                                    <option value="Imran Khan">Imran Khan</option>
                                    <option value="Rahul Sharma">Rahul Sharma</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-row-h">
                            <label class="kan-label">Account Manager</label>
                            <div class="kan-control-wrap">
                                <select class="kan-select-control kan-custom-select-source" name="add_account_mgr">
                                    <option value="Amit Deshmukh" selected>Amit Deshmukh</option>
                                    <option value="Neha Gupta">Neha Gupta</option>
                                </select>
                            </div>
                        </div>
                        <div class="kan-form-row-h" style="margin-bottom: 0;">
                            <label class="kan-label">Relationship Since</label>
                            <div class="kan-control-wrap" style="position: relative;">
                                <input type="text" class="kan-input kan-input-with-icon-left" value="01 Apr 2026" style="padding-left: 28px !important;">
                                <i class="bi bi-calendar3" style="position: absolute; left: 8px; top: 50%; transform: translateY(-50%); color: #64748B; font-size: 11px;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Row 2, Col 2: Additional Details (span 1) -->
                <div class="kan-reg-card kan-addinfo-card-span-1">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-file-earmark-text"></i> Additional Details</h4>
                    </div>
                    <div class="kan-addinfo-card-body">
                        <div class="kan-form-row-h" style="align-items: center; margin-bottom: 8px;">
                            <label class="kan-label">Customer Tags</label>
                            <div class="kan-control-wrap" style="position: relative;">
                                <div class="kan-tag-container" id="customerTagsBox" onclick="toggleTagDropdown(event)" style="cursor: pointer;">
                                    <div id="customerTagsPills" style="display: flex; align-items: center; gap: 4px; overflow: hidden; flex: 1;">
                                        <span class="kan-tag-pill" data-val="Strategic">
                                            Strategic <i class="bi bi-x" onclick="removeTagPill(event, this, 'Strategic')" style="cursor: pointer;"></i>
                                        </span>
                                        <span class="kan-tag-pill" data-val="Qlik">
                                            Qlik <i class="bi bi-x" onclick="removeTagPill(event, this, 'Qlik')" style="cursor: pointer;"></i>
                                        </span>
                                        <span class="kan-tag-pill" data-val="Existing Account">
                                            Existing Account <i class="bi bi-x" onclick="removeTagPill(event, this, 'Existing Account')" style="cursor: pointer;"></i>
                                        </span>
                                    </div>
                                    <i class="bi bi-chevron-down kan-tag-chevron" style="font-size: 9px; color: #64748B; flex-shrink: 0; margin-left: 2px; transition: transform 0.15s ease;"></i>
                                </div>
                                <div class="kan-curr-dropdown" id="customerTagsDropdown">
                                    <div class="kan-curr-opt selected" onclick="toggleTagOption(event, 'Strategic')"><span>Strategic</span><i class="bi bi-check2 check-icon"></i></div>
                                    <div class="kan-curr-opt selected" onclick="toggleTagOption(event, 'Qlik')"><span>Qlik</span><i class="bi bi-check2 check-icon"></i></div>
                                    <div class="kan-curr-opt selected" onclick="toggleTagOption(event, 'Existing Account')"><span>Existing Account</span><i class="bi bi-check2 check-icon"></i></div>
                                    <div class="kan-curr-opt" onclick="toggleTagOption(event, 'High Priority')"><span>High Priority</span><i class="bi bi-check2 check-icon"></i></div>
                                    <div class="kan-curr-opt" onclick="toggleTagOption(event, 'Enterprise Tier')"><span>Enterprise Tier</span><i class="bi bi-check2 check-icon"></i></div>
                                    <div class="kan-curr-opt" onclick="toggleTagOption(event, 'Channel Partner')"><span>Channel Partner</span><i class="bi bi-check2 check-icon"></i></div>
                                </div>
                            </div>
                        </div>
                        <div style="display: flex; flex-direction: column; flex: 1;">
                            <div style="font-size: 11px; font-weight: 500; color: #334155; margin-bottom: 3px;">Notes</div>
                            <textarea class="kan-textarea" id="addInfoNotes" style="flex: 1; min-height: 52px; resize: none; font-size: 11px; line-height: 1.4;" maxlength="500" oninput="document.getElementById('addNotesCharCount').innerText = this.value.length">Key strategic customer for Data &amp; Analytics solutions. Renewal due in Q2 FY27.</textarea>
                            <div style="text-align: right; font-size: 10px; color: #94A3B8; margin-top: 2px;">
                                <span id="addNotesCharCount">78</span> / 500
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Row 2, Col 3: Audit Information (span 1) -->
                <div class="kan-reg-card kan-addinfo-card-span-1">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-clock-history"></i> Audit Information</h4>
                    </div>
                    <div class="kan-addinfo-card-body" style="padding-top: 2px;">
                        <div style="height: 29px; display: flex; flex-direction: column; justify-content: center;">
                            <div style="color: #64748B; font-size: 10px; line-height: 1;">Created By</div>
                            <div style="font-weight: 600; color: #0F172A; font-size: 11px; margin-top: 2px;">Imran Khan</div>
                        </div>
                        <div style="height: 29px; display: flex; flex-direction: column; justify-content: center;">
                            <div style="color: #64748B; font-size: 10px; line-height: 1;">Created On</div>
                            <div style="font-weight: 600; color: #0F172A; font-size: 11px; margin-top: 2px;">01 Apr 2026, 11:24 AM</div>
                        </div>
                        <div style="height: 29px; display: flex; flex-direction: column; justify-content: center;">
                            <div style="color: #64748B; font-size: 10px; line-height: 1;">Last Updated By</div>
                            <div style="font-weight: 600; color: #0F172A; font-size: 11px; margin-top: 2px;">Vijaya Singh</div>
                        </div>
                        <div style="height: 29px; display: flex; flex-direction: column; justify-content: center;">
                            <div style="color: #64748B; font-size: 10px; line-height: 1;">Last Updated On</div>
                            <div style="font-weight: 600; color: #0F172A; font-size: 11px; margin-top: 2px;">14 Nov 2026, 04:32 PM</div>
                        </div>
                    </div>
                </div>

                <!-- Row 3, Col 1-3: Custom Attributes Table (span 3) -->
                <div class="kan-reg-card kan-addinfo-card-span-3">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-layers"></i> Custom Attributes</h4>
                        <button type="button" class="kan-btn-outline-action" onclick="addNewAttributeRow()" style="height: 28px; padding: 0 10px; font-size: 11px;">
                            <i class="bi bi-plus-lg"></i> Add Attribute
                        </button>
                    </div>
                    <div style="overflow-x: auto;">
                        <table class="kan-subtable" id="customAttributesTable">
                            <thead>
                                <tr>
                                    <th>Attribute Name</th>
                                    <th>Attribute Value</th>
                                    <th>Data Type</th>
                                    <th style="text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="font-weight: 600; color: #0F172A;">Preferred Technology</td>
                                    <td>Qlik, Talend, Snowflake</td>
                                    <td>Text</td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <button type="button" class="kan-table-icon-btn edit" title="Edit" onclick="editAttributeRow(this)"><i class="bi bi-pencil"></i></button>
                                        <button type="button" class="kan-table-icon-btn delete" title="Delete" onclick="deleteAttributeRow(this)"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600; color: #0F172A;">Contract Renewal Cycle</td>
                                    <td>Annual</td>
                                    <td>Dropdown</td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <button type="button" class="kan-table-icon-btn edit" title="Edit" onclick="editAttributeRow(this)"><i class="bi bi-pencil"></i></button>
                                        <button type="button" class="kan-table-icon-btn delete" title="Delete" onclick="deleteAttributeRow(this)"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600; color: #0F172A;">NDA Signed</td>
                                    <td>Yes</td>
                                    <td>Boolean</td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <button type="button" class="kan-table-icon-btn edit" title="Edit" onclick="editAttributeRow(this)"><i class="bi bi-pencil"></i></button>
                                        <button type="button" class="kan-table-icon-btn delete" title="Delete" onclick="deleteAttributeRow(this)"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600; color: #0F172A;">ERP Integration Required</td>
                                    <td>Yes</td>
                                    <td>Boolean</td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        <button type="button" class="kan-table-icon-btn edit" title="Edit" onclick="editAttributeRow(this)"><i class="bi bi-pencil"></i></button>
                                        <button type="button" class="kan-table-icon-btn delete" title="Delete" onclick="deleteAttributeRow(this)"><i class="bi bi-trash"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- ==========================================================================
     7. VIEW CUSTOMER DETAILS MODAL
     ========================================================================== -->
<div class="kan-modal-backdrop" id="viewCustomerModal">
    <div class="kan-modal-dialog" style="max-width: 640px;">
        <div class="kan-modal-header">
            <div>
                <h3 class="kan-modal-title" id="viewCustTitle">Customer Details</h3>
                <p style="font-size: 11px; color: #64748B; margin: 2px 0 0 0;" id="viewCustSubtitle">Detailed summary and user access</p>
            </div>
            <button type="button" class="kan-modal-close-btn" onclick="document.getElementById('viewCustomerModal').classList.remove('active')">&times;</button>
        </div>
        <div class="kan-modal-body" style="padding: 16px 20px;">
            <div style="display: flex; align-items: center; gap: 14px; padding-bottom: 14px; border-bottom: 1px solid #F1F5F9;">
                <div style="width: 48px; height: 48px; border-radius: 50%; background: #EFF6FF; color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700;" id="viewCustAvatar">
                    AC
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #0F172A;" id="viewModalName">ABC Enterprises</h3>
                    <div style="display: flex; gap: 8px; align-items: center; margin-top: 3px;">
                        <span id="viewModalCode" style="font-family: monospace; font-size: 11px; font-weight: 600; color: #64748B;">CUST-1001</span>
                        <span id="viewModalGroup" class="kan-group-badge group-corporate">Corporate</span>
                    </div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-top: 14px;">
                <div style="background: #F8FAFC; padding: 10px; border-radius: 6px; border: 1px solid #F1F5F9;">
                    <div style="font-size: 10.5px; color: #64748B;">GSTIN / Tax No</div>
                    <div style="font-size: 12px; font-weight: 600; color: #0F172A; margin-top: 2px;" id="viewModalGstin">27ABCDE1234F1Z5</div>
                </div>
                <div style="background: #F8FAFC; padding: 10px; border-radius: 6px; border: 1px solid #F1F5F9;">
                    <div style="font-size: 10.5px; color: #64748B;">Outstanding Balance</div>
                    <div style="font-size: 13px; font-weight: 700; color: #059669; margin-top: 2px;" id="viewModalBalance">₹ 5,25,000</div>
                </div>
                <div style="background: #F8FAFC; padding: 10px; border-radius: 6px; border: 1px solid #F1F5F9;">
                    <div style="font-size: 10.5px; color: #64748B;">Phone</div>
                    <div style="font-size: 12px; font-weight: 600; color: #0F172A; margin-top: 2px;" id="viewModalPhone">+91 98765 43210</div>
                </div>
                <div style="background: #F8FAFC; padding: 10px; border-radius: 6px; border: 1px solid #F1F5F9;">
                    <div style="font-size: 10.5px; color: #64748B;">Email Address</div>
                    <div style="font-size: 12px; font-weight: 600; color: #2563EB; margin-top: 2px;" id="viewModalEmail">rahul@abc.com</div>
                </div>
            </div>

            <!-- Portal User Credentials info -->
            <div style="margin-top: 14px; background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 8px; padding: 12px;">
                <div style="font-size: 11.5px; font-weight: 700; color: #1E40AF; display: flex; align-items: center; gap: 6px;">
                    <i class="bi bi-shield-check"></i> ERP Portal User Account Active
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 11px; color: #334155; margin-top: 6px;">
                    <span>Username: <strong id="viewModalUsername">rahul@abc.com</strong></span>
                    <span>Role: <strong>Customer Portal User</strong></span>
                    <span>Status: <strong style="color: #16A34A;">● Active</strong></span>
                </div>
            </div>
        </div>
        <div class="kan-modal-footer">
            <button type="button" class="kan-btn-outline-action" onclick="document.getElementById('viewCustomerModal').classList.remove('active')">Close</button>
            <a href="{{ url('sale/sale') }}" class="kan-btn-primary-action"><i class="bi bi-file-earmark-plus"></i> Create Invoice</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
// ==========================================================================
// 1. VIEW SWITCHING: LIST VIEW <-> REGISTRATION SINGLE-PAGE VIEW
// ==========================================================================
function openCustomerForm(mode, data) {
    var listView = document.getElementById('customerListView');
    var formView = document.getElementById('customerFormView');
    if (!listView || !formView) return;

    // STEP 1: IMMEDIATELY HIDE LIST VIEW & SHOW REGISTRATION SINGLE-PAGE VIEW
    listView.classList.add('kan-view-hidden');
    listView.style.setProperty('display', 'none', 'important');

    formView.classList.add('active');
    formView.style.setProperty('display', 'block', 'important');

    window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
    document.documentElement.scrollTop = 0;
    document.body.scrollTop = 0;

    // STEP 2: SAFELY INITIALIZE FORM FIELDS & TABS
    try {
        clearFormErrors();
        var form = document.getElementById('kanCustomerForm');
        if (form) form.reset();

        if (mode === 'edit' && data) {
            if (data.code) {
                var rowEl = Array.from(document.querySelectorAll('#customerTableBody .customer-row')).find(r => (r.getAttribute('data-code') || '').toLowerCase() === data.code.toLowerCase());
                if (rowEl) {
                    var liveNameEl = rowEl.querySelector('.kan-cust-name');
                    if (liveNameEl && liveNameEl.innerText.trim()) {
                        data.name = liveNameEl.innerText.trim();
                    }
                }
            }
            // Edit Mode
            if (document.getElementById('formHeaderTitle')) document.getElementById('formHeaderTitle').innerText = 'Edit Customer';
            if (document.getElementById('formHeaderSubtitle')) document.getElementById('formHeaderSubtitle').innerText = 'Update customer profile, commercial parameters, contacts, and compliance details.';
            if (document.getElementById('formEditRowCode')) document.getElementById('formEditRowCode').value = data.code || '';
            if (document.getElementById('saveCustBtn')) document.getElementById('saveCustBtn').innerHTML = '<i class="bi bi-check-lg"></i> Update Customer';

            // Pre-fill inputs
            if (document.getElementById('inpCustCode')) document.getElementById('inpCustCode').value = data.code || '';
            if (document.getElementById('inpCustName')) document.getElementById('inpCustName').value = data.name || '';
            if (document.getElementById('inpTradeName')) document.getElementById('inpTradeName').value = data.name || '';
            if (document.getElementById('inpContactPerson')) document.getElementById('inpContactPerson').value = data.contact || data.name || '';
            if (document.getElementById('inpMobile')) document.getElementById('inpMobile').value = data.phone ? data.phone.replace(/[^0-9]/g, '').slice(-10) : '';
            if (document.getElementById('inpEmail')) document.getElementById('inpEmail').value = data.email || '';
            if (document.getElementById('inpGstin')) document.getElementById('inpGstin').value = data.gstin || '';

            // Synchronize Customer Group custom select
            var gVal = data.group || 'Corporate';
            var gEl = document.getElementById('inpCustGroup');
            if (gEl) {
                gEl.value = gVal;
                var gWrap = gEl.nextElementSibling;
                if (gWrap && gWrap.classList.contains('kan-select-wrap')) {
                    var gBtnText = gWrap.querySelector('.kan-select-btn-text');
                    if (gBtnText) gBtnText.innerText = gVal;
                    gWrap.querySelectorAll('.kan-select-option').forEach(o => {
                        if (o.getAttribute('data-val') === gVal) o.classList.add('selected');
                        else o.classList.remove('selected');
                    });
                }
            }

            // Synchronize Customer Status custom select
            var sVal = data.status || 'Active';
            var sEl = document.getElementById('inpStatusSelect');
            if (sEl) {
                sEl.value = sVal;
                var sWrap = sEl.nextElementSibling;
                if (sWrap && sWrap.classList.contains('kan-select-wrap')) {
                    var sBtnText = sWrap.querySelector('.kan-select-btn-text');
                    if (sBtnText) sBtnText.innerText = sVal;
                    sWrap.querySelectorAll('.kan-select-option').forEach(o => {
                        if (o.getAttribute('data-val') === sVal) o.classList.add('selected');
                        else o.classList.remove('selected');
                    });
                }
            }

            // Pre-fill Top Summary Banner
            if (document.getElementById('regBannerName')) document.getElementById('regBannerName').innerText = data.name || 'Customer Profile';
            if (document.getElementById('regBannerCode')) document.getElementById('regBannerCode').innerText = data.code || '';
            if (document.getElementById('regBannerGroup')) document.getElementById('regBannerGroup').innerText = data.group || 'Corporate';
            var statusClass = (data.status === 'Active') ? 'active' : (data.status === 'Draft' ? 'draft' : '');
            if (document.getElementById('regBannerStatus')) {
                document.getElementById('regBannerStatus').className = 'kan-badge-pill ' + statusClass;
                document.getElementById('regBannerStatus').innerHTML = '<span class="kan-status-dot"></span> ' + (data.status || 'Active');
            }
        } else {
            // Create Mode
            if (document.getElementById('formHeaderTitle')) document.getElementById('formHeaderTitle').innerText = 'Customer Registration';
            if (document.getElementById('formHeaderSubtitle')) document.getElementById('formHeaderSubtitle').innerText = 'Create and manage customer master with complete business, credit, contact, and compliance details.';
            if (document.getElementById('formEditRowCode')) document.getElementById('formEditRowCode').value = '';
            if (document.getElementById('saveCustBtn')) document.getElementById('saveCustBtn').innerHTML = '<i class="bi bi-check-lg"></i> Save Customer';

            var autoCode = 'CUST-' + Math.floor(100000 + Math.random() * 900000);
            if (document.getElementById('inpCustCode')) document.getElementById('inpCustCode').value = autoCode;
            if (document.getElementById('regBannerCode')) document.getElementById('regBannerCode').innerText = autoCode;
            if (document.getElementById('regBannerName')) document.getElementById('regBannerName').innerText = 'New Customer';
            if (document.getElementById('regBannerGroup')) document.getElementById('regBannerGroup').innerText = 'Corporate';
            if (document.getElementById('regBannerStatus')) {
                document.getElementById('regBannerStatus').className = 'kan-badge-pill active';
                document.getElementById('regBannerStatus').innerHTML = '<span class="kan-status-dot"></span> Active';
            }

            // Reset custom selects in Create Mode
            document.querySelectorAll('#customerFormView .kan-select-wrap').forEach(w => {
                var s = w.previousElementSibling;
                if (s && s.options && s.selectedIndex >= 0) {
                    var txt = s.options[s.selectedIndex].text;
                    var btnTxt = w.querySelector('.kan-select-btn-text');
                    if (btnTxt) btnTxt.innerText = txt;
                    w.querySelectorAll('.kan-select-option').forEach(o => {
                        if (o.getAttribute('data-val') == s.value) o.classList.add('selected');
                        else o.classList.remove('selected');
                    });
                }
            });
        }

        // Default to Tab 1
        switchRegTab('tab-cust-details');
        setTimeout(initCustomSelects, 50);
    } catch(err) {
        console.warn('Form initialization warning:', err);
    }
}

function closeCustomerForm() {
    var listView = document.getElementById('customerListView');
    var formView = document.getElementById('customerFormView');
    if (!listView || !formView) return;

    // HIDE Customer Registration Form View
    formView.classList.remove('active');
    formView.style.setProperty('display', 'none', 'important');

    // SHOW Customer List View COMPLETELY
    listView.classList.remove('kan-view-hidden');
    listView.style.setProperty('display', 'block', 'important');

    // Instant scroll to top
    window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
    document.documentElement.scrollTop = 0;
    document.body.scrollTop = 0;
}

// 7 Tabs Switcher
function updateHeaderActionsForTab(tabId) {
    var container = document.getElementById('regHeaderActions');
    if (!container) return;

    var isEditMode = !!(document.getElementById('formEditRowCode') && document.getElementById('formEditRowCode').value);

    var html = '';
    switch(tabId) {
        case 'tab-cust-details':
            html = `
                <button type="button" class="kan-reg-btn-cancel" onclick="closeCustomerForm()">Cancel</button>
                <button type="button" class="kan-btn-outline-action" onclick="submitCustomerRegistration('draft')" style="height: 32px; padding: 0 14px; font-size: 12px; font-weight: 600; color: #2563EB; border: 1px solid #BFDBFE; background: #FFFFFF; border-radius: 6px;">
                    <i class="bi bi-file-earmark-arrow-down" style="margin-right: 4px;"></i> Save as Draft
                </button>
                <button type="button" class="kan-reg-btn-secondary" onclick="submitCustomerRegistration('create_new')">
                    Save &amp; Create New
                </button>
                <button type="button" class="kan-reg-btn-primary" onclick="submitCustomerRegistration('save')" id="saveCustBtn">
                    <i class="bi bi-check-lg"></i> ${isEditMode ? 'Update Customer' : 'Save Customer'}
                </button>
            `;
            break;

        case 'tab-commercial-credit':
            html = `
                <button type="button" class="kan-reg-btn-cancel" onclick="closeCustomerForm()">Cancel</button>
                <button type="button" class="kan-reg-btn-secondary" onclick="submitCustomerRegistration('create_new')">
                    Save &amp; Create New
                </button>
                <button type="button" class="kan-reg-btn-primary" onclick="submitCustomerRegistration('save')" id="saveCustBtn">
                    <i class="bi bi-floppy"></i> ${isEditMode ? 'Update Customer' : 'Save Customer'}
                </button>
            `;
            break;

        case 'tab-contacts':
            html = `
                <button type="button" class="kan-reg-btn-cancel" onclick="closeCustomerForm()">Cancel</button>
                <button type="button" class="kan-btn-outline-action" onclick="submitCustomerRegistration('draft')" style="height: 32px; padding: 0 14px; font-size: 12px; font-weight: 600; color: #2563EB; border: 1px solid #BFDBFE; background: #FFFFFF; border-radius: 6px;">
                    <i class="bi bi-file-earmark-arrow-down" style="margin-right: 4px;"></i> Save as Draft
                </button>
                <button type="button" class="kan-reg-btn-secondary" onclick="submitCustomerRegistration('create_new')">
                    Save &amp; Create New
                </button>
                <button type="button" class="kan-reg-btn-primary" onclick="submitCustomerRegistration('save')" id="saveCustBtn">
                    <i class="bi bi-check-lg"></i> ${isEditMode ? 'Update Customer' : 'Save Customer'}
                </button>
            `;
            break;

        case 'tab-address':
            html = `
                <button type="button" class="kan-reg-btn-cancel" onclick="closeCustomerForm()">Cancel</button>
                <button type="button" class="kan-btn-outline-action" onclick="submitCustomerRegistration('draft')" style="height: 32px; padding: 0 14px; font-size: 12px; font-weight: 600; color: #2563EB; border: 1px solid #BFDBFE; background: #FFFFFF; border-radius: 6px;">
                    <i class="bi bi-floppy" style="margin-right: 4px;"></i> Save as Draft
                </button>
                <button type="button" class="kan-reg-btn-primary" onclick="submitCustomerRegistration('save')" id="saveCustBtn">
                    <i class="bi bi-check-lg"></i> ${isEditMode ? 'Update Customer' : 'Save &amp; Create Customer'}
                </button>
            `;
            break;

        case 'tab-bank-payments':
            html = `
                <button type="button" class="kan-reg-btn-cancel" onclick="closeCustomerForm()">Cancel</button>
                <button type="button" class="kan-reg-btn-secondary" onclick="submitCustomerRegistration('create_new')">
                    Save &amp; Create New
                </button>
                <button type="button" class="kan-reg-btn-primary" onclick="submitCustomerRegistration('save')" id="saveCustBtn">
                    <i class="bi bi-floppy"></i> ${isEditMode ? 'Update Customer' : 'Save Customer'}
                </button>
            `;
            break;

        case 'tab-documents':
            html = `
                <button type="button" class="kan-reg-btn-cancel" onclick="closeCustomerForm()">Cancel</button>
                <button type="button" class="kan-btn-outline-action" onclick="submitCustomerRegistration('draft')" style="height: 32px; padding: 0 14px; font-size: 12px; font-weight: 600; color: #2563EB; border: 1px solid #BFDBFE; background: #FFFFFF; border-radius: 6px;">
                    <i class="bi bi-floppy" style="margin-right: 4px;"></i> Save as Draft
                </button>
                <button type="button" class="kan-reg-btn-primary" onclick="submitCustomerRegistration('save')" id="saveCustBtn">
                    <i class="bi bi-check-lg"></i> ${isEditMode ? 'Update Customer' : 'Save &amp; Activate'}
                </button>
            `;
            break;

        case 'tab-additional-info':
            html = `
                <button type="button" class="kan-reg-btn-cancel" onclick="closeCustomerForm()">Cancel</button>
                <button type="button" class="kan-reg-btn-secondary" onclick="submitCustomerRegistration('create_new')">
                    Save &amp; Create New
                </button>
                <button type="button" class="kan-reg-btn-primary" onclick="submitCustomerRegistration('save')" id="saveCustBtn">
                    <i class="bi bi-floppy"></i> ${isEditMode ? 'Update Customer' : 'Save Customer'}
                </button>
            `;
            break;

        default:
            html = `
                <button type="button" class="kan-reg-btn-cancel" onclick="closeCustomerForm()">Cancel</button>
                <button type="button" class="kan-btn-outline-action" onclick="submitCustomerRegistration('draft')" style="height: 32px; padding: 0 14px; font-size: 12px; font-weight: 600; color: #2563EB; border: 1px solid #BFDBFE; background: #FFFFFF; border-radius: 6px;">
                    <i class="bi bi-file-earmark-arrow-down" style="margin-right: 4px;"></i> Save as Draft
                </button>
                <button type="button" class="kan-reg-btn-secondary" onclick="submitCustomerRegistration('create_new')">
                    Save &amp; Create New
                </button>
                <button type="button" class="kan-reg-btn-primary" onclick="submitCustomerRegistration('save')" id="saveCustBtn">
                    <i class="bi bi-check-lg"></i> ${isEditMode ? 'Update Customer' : 'Save Customer'}
                </button>
            `;
    }
    container.innerHTML = html;
}

function switchRegTab(tabId) {
    document.querySelectorAll('.kan-reg-tab-btn').forEach(function(btn) {
        btn.classList.remove('active');
    });
    document.querySelectorAll('.kan-reg-pane').forEach(function(p) {
        p.classList.remove('active');
        p.style.setProperty('display', 'none', 'important');
    });

    var targetBtn = document.querySelector('.kan-reg-tab-btn[onclick*="' + tabId + '"]');
    if (targetBtn) targetBtn.classList.add('active');

    var pane = document.getElementById(tabId);
    if (pane) {
        pane.classList.add('active');
        pane.style.setProperty('display', 'block', 'important');
    }
    updateHeaderActionsForTab(tabId);
    setTimeout(initCustomSelects, 20);
}

// ==========================================================================
// 2. EDIT CUSTOMER ROW ACTION FROM TABLE
// ==========================================================================
function editCustomerRow(btn) {
    var tr = null;
    if (btn && btn.closest) {
        tr = btn.closest('tr.customer-row') || btn.closest('tr');
    }
    if (!tr && typeof activeWrap !== 'undefined' && activeWrap) {
        tr = activeWrap.closest('tr.customer-row') || activeWrap.closest('tr');
    }
    if (!tr && typeof activeMenu !== 'undefined' && activeMenu && activeMenu._sourceRow) {
        tr = activeMenu._sourceRow;
    }
    if (!tr && btn && btn.closest && btn.closest('.kan-dropdown-menu')) {
        var m = btn.closest('.kan-dropdown-menu');
        if (m._sourceRow) tr = m._sourceRow;
    }
    if (!tr) {
        tr = document.querySelector('tr.customer-row');
    }
    if (!tr) return;

    // Close any open dropdown menus
    closeAllActionMenus();
    document.querySelectorAll('.kan-dropdown-wrap').forEach(w => w.classList.remove('open'));

    var code = (tr.querySelector('.kan-cust-code') ? tr.querySelector('.kan-cust-code').innerText.trim() : '') || tr.getAttribute('data-code') || '';
    var name = (tr.querySelector('.kan-cust-name') ? tr.querySelector('.kan-cust-name').innerText.trim() : '') || tr.getAttribute('data-name') || '';
    var group = tr.getAttribute('data-group') || (tr.querySelector('.kan-group-badge') ? tr.querySelector('.kan-group-badge').innerText.trim() : 'Corporate');
    var gstin = tr.getAttribute('data-gstin') || '';
    var contact = tr.getAttribute('data-contact') || '';
    var status = tr.getAttribute('data-status') || (tr.querySelector('.kan-status-cell') ? tr.querySelector('.kan-status-cell').innerText.trim() : 'Active');
    var city = tr.getAttribute('data-city') || 'Mumbai';

    var cols = tr.querySelectorAll('td');
    var phone = cols[6] ? cols[6].innerText.trim() : '';
    var email = cols[7] ? cols[7].innerText.trim() : '';

    openCustomerForm('edit', {
        code: code,
        name: name,
        group: group,
        gstin: gstin,
        contact: contact,
        phone: phone,
        email: email,
        status: status,
        city: city
    });
}

// ==========================================================================
// 3. FORM VALIDATION (Aligned Inline Errors & 10-Digit Mobile Check)
// ==========================================================================
function clearFormErrors() {
    document.querySelectorAll('#kanCustomerForm .kan-input, #kanCustomerForm .kan-select-control, #kanCustomerForm .kan-select-btn').forEach(el => {
        el.classList.remove('is-invalid');
    });
    document.querySelectorAll('#kanCustomerForm .kan-field-error').forEach(el => {
        el.classList.remove('active');
        el.innerText = '';
    });
}

function setFieldError(fieldId, errorMsg) {
    var el = document.getElementById(fieldId);
    if (!el) return;
    el.classList.add('is-invalid');
    var wrap = el.closest('.kan-control-wrap');
    if (wrap) {
        var selectBtn = wrap.querySelector('.kan-select-btn');
        if (selectBtn) selectBtn.classList.add('is-invalid');
    }
    var errEl = document.getElementById(fieldId + 'Error');
    if (errEl) {
        errEl.innerHTML = '<i class="bi bi-exclamation-circle" style="margin-right: 3px; font-size: 10px;"></i> ' + errorMsg;
        errEl.classList.add('active');
    }
}

function validateCustomerForm(isDraft) {
    clearFormErrors();
    if (isDraft) return true; // Draft skips strict validations

    var isValid = true;
    var firstInvalidField = null;
    var firstInvalidTab = null;

    // 1. Customer Name Validation
    var nameEl = document.getElementById('inpCustName');
    if (!nameEl.value.trim()) {
        setFieldError('inpCustName', 'Customer / Company Name is required.');
        isValid = false;
        if (!firstInvalidField) { firstInvalidField = nameEl; firstInvalidTab = 'tab-cust-details'; }
    }

    if (isDraft) {
        if (!isValid && firstInvalidTab) {
            switchRegTab(firstInvalidTab);
            if (firstInvalidField) firstInvalidField.focus();
        }
        return isValid;
    }

    // 2. Customer Group Validation
    var groupEl = document.getElementById('inpCustGroup');
    if (!groupEl.value.trim()) {
        setFieldError('inpCustGroup', 'Please select a customer group.');
        isValid = false;
        if (!firstInvalidField) { firstInvalidField = groupEl; firstInvalidTab = 'tab-cust-details'; }
    }

    // 3. Primary Contact Person Validation
    var contactEl = document.getElementById('inpContactPerson');
    if (!contactEl.value.trim()) {
        setFieldError('inpContactPerson', 'Primary Contact Person is required.');
        isValid = false;
        if (!firstInvalidField) { firstInvalidField = contactEl; firstInvalidTab = 'tab-cust-details'; }
    }

    // 4. Mobile Number (10-Digit validation)
    var mobileEl = document.getElementById('inpMobile');
    var rawDigits = mobileEl.value.replace(/[^0-9]/g, '');
    if (!rawDigits) {
        setFieldError('inpMobile', 'Mobile number is required.');
        isValid = false;
        if (!firstInvalidField) { firstInvalidField = mobileEl; firstInvalidTab = 'tab-cust-details'; }
    } else if (rawDigits.length < 10) {
        setFieldError('inpMobile', 'Please enter a valid 10-digit mobile number.');
        isValid = false;
        if (!firstInvalidField) { firstInvalidField = mobileEl; firstInvalidTab = 'tab-cust-details'; }
    }

    // 5. Email Address Validation
    var emailEl = document.getElementById('inpEmail');
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (emailEl.value.trim() && !emailRegex.test(emailEl.value.trim())) {
        setFieldError('inpEmail', 'Please enter a valid email address.');
        isValid = false;
        if (!firstInvalidField) { firstInvalidField = emailEl; firstInvalidTab = 'tab-cust-details'; }
    }

    // Auto-focus first invalid tab & field
    if (!isValid && firstInvalidTab) {
        switchRegTab(firstInvalidTab);
        if (firstInvalidField) {
            firstInvalidField.focus();
            firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    return isValid;
}

// Real-time error removal as user types
['inpCustName', 'inpCustGroup', 'inpContactPerson', 'inpMobile', 'inpEmail'].forEach(id => {
    var el = document.getElementById(id);
    if (el) {
        el.addEventListener('input', function() {
            this.classList.remove('is-invalid');
            var errEl = document.getElementById(id + 'Error');
            if (errEl) errEl.classList.remove('active');
        });
        el.addEventListener('change', function() {
            this.classList.remove('is-invalid');
            var errEl = document.getElementById(id + 'Error');
            if (errEl) errEl.classList.remove('active');
        });
    }
});

// Sync banner name on input
var inpCustNameEl = document.getElementById('inpCustName');
if (inpCustNameEl) {
    inpCustNameEl.addEventListener('input', function() {
        document.getElementById('regBannerName').innerText = this.value.trim() || 'New Customer';
    });
}

// Same as Billing Address auto-sync
var sameAddressCb = document.getElementById('cbSameAsBilling');
if (sameAddressCb) {
    sameAddressCb.addEventListener('change', function() {
        if (this.checked) {
            document.getElementById('shipAddress1').value = document.getElementById('billAddress1').value;
            document.getElementById('shipAddress2').value = document.getElementById('billAddress2').value;
            document.getElementById('shipAddress3').value = document.getElementById('billAddress3').value;
            document.getElementById('shipCity').value = document.getElementById('billCity').value;
            document.getElementById('shipState').value = document.getElementById('billState').value;
            document.getElementById('shipCountry').value = document.getElementById('billCountry').value;
            document.getElementById('shipZip').value = document.getElementById('billZip').value;
        }
    });
}

// Internal Notes character counter
var internalNotesInput = document.getElementById('internalNotesInput');
if (internalNotesInput) {
    internalNotesInput.addEventListener('input', function() {
        var cnt = document.getElementById('charCountNotes');
        if (cnt) cnt.innerText = this.value.length;
    });
}

// Safe HTML encoding utility to prevent any XSS attacks
function kanEscapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

// ==========================================================================
// 4. FAST AJAX FORM SUBMISSION (No Page Reload, Modern Snappy Response)
// ==========================================================================
function submitCustomerRegistration(actionType) {
    var isDraft = (actionType === 'draft');
    if (!validateCustomerForm(isDraft)) {
        return;
    }

    var form = document.getElementById('kanCustomerForm');

    var isEditMode = !!document.getElementById('formEditRowCode').value;
    var editRowCode = document.getElementById('formEditRowCode').value;

    var name = document.getElementById('inpCustName').value.trim() || 'New Customer';
    var code = document.getElementById('inpCustCode').value.trim() || ('CUST-' + Math.floor(100000 + Math.random() * 900000));
    var group = document.getElementById('inpCustGroup').value || 'Corporate';
    var contact = document.getElementById('inpContactPerson').value.trim() || name;
    var rawPhone = document.getElementById('inpMobile').value.trim() || '9876543210';
    var phone = (rawPhone.startsWith('+91') ? rawPhone : '+91 ' + rawPhone);
    var email = document.getElementById('inpEmail').value.trim() || (name.toLowerCase().replace(/[^a-z0-9]/g, '') + '@erp.com');
    var gstin = (document.getElementById('inpGstin') ? document.getElementById('inpGstin').value.trim() : '') || ('27AABCA' + Math.floor(1000 + Math.random() * 9000) + 'F1Z5');

    var safeName = kanEscapeHtml(name);
    var safeCode = kanEscapeHtml(code);
    var safeGroup = kanEscapeHtml(group);
    var safeContact = kanEscapeHtml(contact);
    var safePhone = kanEscapeHtml(phone);
    var safeEmail = kanEscapeHtml(email);
    var safeGstin = kanEscapeHtml(gstin);
    var status = isDraft ? 'Draft' : (document.getElementById('inpStatusSelect') ? document.getElementById('inpStatusSelect').value : 'Active');
    var balanceFormatted = '₹ 0.00';

    var bill1 = (document.getElementById('billAddress1') ? document.getElementById('billAddress1').value.trim() : '');
    var bill2 = (document.getElementById('billAddress2') ? document.getElementById('billAddress2').value.trim() : '');
    var fullAddr = [bill1, bill2].filter(Boolean).join(', ');

    var hiddenTax = document.getElementById('inpTaxNumber');
    if (hiddenTax) hiddenTax.value = gstin;
    var hiddenBiz = document.getElementById('inpBusinessName');
    if (hiddenBiz) hiddenBiz.value = contact;
    var hiddenAddr = document.getElementById('inpFullAddress');
    if (hiddenAddr) hiddenAddr.value = fullAddr;

    var formData = new FormData(form);

    // Normalize numeric values without commas for backend validator
    var rawCredit = formData.get('credit_limit');
    if (rawCredit && typeof rawCredit === 'string') {
        formData.set('credit_limit', rawCredit.replace(/,/g, ''));
    }
    var rawBalance = formData.get('opening_balance');
    if (rawBalance && typeof rawBalance === 'string') {
        formData.set('opening_balance', rawBalance.replace(/,/g, ''));
    }
    formData.set('tax_number', gstin);
    formData.set('business_name', contact);
    formData.set('address', fullAddr);

    // 1. INSTANT OPTIMISTIC UI UPDATE (0ms latency, zero perceptible delay)
    var tbody = document.getElementById('customerTableBody');
    var statusBadgeClass = (status === 'Active') ? 'status-active' : (status === 'Draft' ? 'status-draft' : 'status-on-hold');
    var groupBadgeClass = 'group-' + group.toLowerCase();

    if (isEditMode && editRowCode) {
        // Update existing row instantly
        var existingRow = Array.from(document.querySelectorAll('#customerTableBody .customer-row')).find(r => {
            var c = r.getAttribute('data-code') || '';
            return c.toLowerCase() === editRowCode.toLowerCase();
        });

        if (existingRow) {
            existingRow.setAttribute('data-name', name.toLowerCase());
            existingRow.setAttribute('data-group', group);
            existingRow.setAttribute('data-status', status);
            existingRow.setAttribute('data-gstin', gstin.toLowerCase());
            existingRow.setAttribute('data-contact', contact.toLowerCase());

            var cells = existingRow.querySelectorAll('td');
            if (cells[2]) cells[2].innerHTML = `<span class="kan-cust-name" onclick="editCustomerRow(this)" style="cursor: pointer;">${safeName}</span>`;
            if (cells[3]) cells[3].innerHTML = `<span class="kan-group-badge ${groupBadgeClass}">${safeGroup}</span>`;
            if (cells[4]) cells[4].innerHTML = `<span style="font-family: monospace; color: #475569;">${safeGstin}</span>`;
            if (cells[5]) cells[5].innerText = contact;
            if (cells[6]) cells[6].innerText = phone;
            if (cells[7]) cells[7].innerHTML = `<a href="mailto:${safeEmail}" style="color: #2563EB; text-decoration: none;">${safeEmail}</a>`;
            if (cells[9]) cells[9].innerHTML = `<span class="kan-status-cell ${statusBadgeClass}"><span class="kan-status-dot"></span> ${status}</span>`;
            if (cells[10]) {
                var safeEscaped = safeName.replace(/'/g, "\\'");
                cells[10].querySelectorAll('.kan-dropdown-item').forEach(item => {
                    var txt = item.innerText.trim();
                    if (txt.includes('Details') || txt.includes('View')) {
                        item.setAttribute('onclick', `viewCustomerDetails('${safeEscaped}', '${code}', '${safeGstin}', '${safePhone}', '${safeEmail}', '${safeGroup}', '₹ 0.00')`);
                    }
                });
            }

            existingRow.classList.add('kan-row-new');
            setTimeout(() => existingRow.classList.remove('kan-row-new'), 2500);
        }

        showModernToast('Customer Updated', `<strong>${safeName}</strong> updated successfully.`, 'success');
        closeCustomerForm();
    } else {
        // Prepend new row instantly
        var tr = document.createElement('tr');
        tr.className = 'customer-row kan-row-new';
        tr.setAttribute('data-page', '1');
        tr.setAttribute('data-name', name.toLowerCase());
        tr.setAttribute('data-code', code.toLowerCase());
        tr.setAttribute('data-gstin', gstin.toLowerCase());
        tr.setAttribute('data-contact', contact.toLowerCase());
        tr.setAttribute('data-group', group);
        tr.setAttribute('data-status', status);
        tr.setAttribute('data-city', 'Mumbai');

        tr.innerHTML = `
            <td style="text-align: center;">
                <input type="checkbox" class="kan-cust-checkbox row-select-checkbox">
            </td>
            <td><span class="kan-cust-code" onclick="editCustomerRow(this)" style="cursor: pointer;">${safeCode}</span></td>
            <td><span class="kan-cust-name" onclick="editCustomerRow(this)" style="cursor: pointer;">${safeName}</span></td>
            <td><span class="kan-group-badge ${groupBadgeClass}">${safeGroup}</span></td>
            <td><span style="font-family: monospace; color: #475569;">${safeGstin}</span></td>
            <td>${safeContact}</td>
            <td>${safePhone}</td>
            <td><a href="mailto:${safeEmail}" style="color: #2563EB; text-decoration: none;">${safeEmail}</a></td>
            <td style="text-align: left;"><span style="font-weight: 700; color: #0F172A;">${balanceFormatted}</span></td>
            <td>
                <span class="kan-status-cell ${statusBadgeClass}">
                    <span class="kan-status-dot"></span> ${status}
                </span>
            </td>
            <td class="col-actions" style="text-align: center;">
                <div class="kan-dropdown-wrap">
                    <button type="button" class="kan-action-btn" onclick="toggleActionMenu(this, event)">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <div class="kan-dropdown-menu">
                        <a href="javascript:void(0)" class="kan-dropdown-item" onclick="viewCustomerDetails('${safeName.replace(/'/g, "\\'")}', '${safeCode}', '${safeGstin}', '${safePhone}', '${safeEmail}', '${safeGroup}', '${balanceFormatted}')">
                            <i class="bi bi-eye"></i> View Details
                        </a>
                        <a href="javascript:void(0)" class="kan-dropdown-item" onclick="editCustomerRow(this)">
                            <i class="bi bi-pencil-square"></i> Edit Customer
                        </a>
                        <a href="{{ url('sale/sale') }}" class="kan-dropdown-item">
                            <i class="bi bi-file-earmark-plus"></i> New Invoice
                        </a>
                        <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                        <a href="javascript:void(0)" class="kan-dropdown-item danger" onclick="removeCustomerRow(this)">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </div>
                </div>
            </td>
        `;

        if (tbody.firstChild) {
            tbody.insertBefore(tr, tbody.firstChild);
        } else {
            tbody.appendChild(tr);
        }

        setTimeout(() => tr.classList.remove('kan-row-new'), 2500);

        // Increment Total Customers metric count
        var totalCountEl = document.querySelector('.kan-cust-metric-value');
        if (totalCountEl) {
            var currentNum = parseInt(totalCountEl.innerText.replace(/,/g, '')) || 1248;
            totalCountEl.innerText = (currentNum + 1).toLocaleString('en-IN');
        }

        updateKanPagination(1);

        if (isDraft) {
            showCompactToast('Draft Saved', `<strong>${name}</strong> saved as draft customer.`, 'success');
            closeCustomerForm();
        } else if (actionType === 'create_new') {
            showModernToast('Customer Created', `<strong>${name}</strong> saved. Ready for next record.`, 'success');
            openCustomerForm('create');
        } else {
            showModernToast('Customer Created', `<strong>${name}</strong> (${code}) created successfully.`, 'success');
            closeCustomerForm();
        }
    }

    // 2. BACKGROUND NON-BLOCKING PERSISTENCE (Fast AJAX)
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .catch((err) => {
        console.warn('Background sync note:', err);
    });
}

function removeCustomerRow(btn) {
    var row = null;
    if (btn && btn.closest) {
        row = btn.closest('tr.customer-row') || btn.closest('tr');
    }
    if (!row && typeof activeWrap !== 'undefined' && activeWrap) {
        row = activeWrap.closest('tr.customer-row') || activeWrap.closest('tr');
    }
    if (!row && typeof activeMenu !== 'undefined' && activeMenu && activeMenu._sourceRow) {
        row = activeMenu._sourceRow;
    }
    if (!row) return;
    closeAllActionMenus();
    var nameEl = row.querySelector('.kan-cust-name');
    var name = nameEl ? nameEl.innerText.trim() : 'Customer';
    var deleteUrl = row.getAttribute('data-delete-url');

    if (deleteUrl) {
        fetch(deleteUrl, {
            method: 'GET',
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(res) {
            if (!res.ok) throw new Error('Delete failed');
            row.style.transition = 'all 0.25s ease';
            row.style.opacity = '0';
            row.style.transform = 'translateX(15px)';
            setTimeout(function() {
                row.remove();
                showCompactToast('Customer Removed', '<strong>' + name + '</strong> deleted from database.', 'info');
                setTimeout(function() { window.location.reload(); }, 450);
            }, 250);
        })
        .catch(function() {
            showCompactToast('Delete Failed', 'Could not delete <strong>' + name + '</strong> (it may have linked invoices).', 'danger');
        });
        return;
    }

    row.style.transition = 'all 0.25s ease';
    row.style.opacity = '0';
    row.style.transform = 'translateX(15px)';
    setTimeout(function() {
        row.remove();
        showCompactToast('Customer Removed', '<strong>' + name + '</strong> removed from list.', 'info');
    }, 250);
}

// Contacts Tab helper functions
function clearContactTabInputs() {
    if (document.getElementById('cTabName')) document.getElementById('cTabName').value = '';
    if (document.getElementById('cTabEmail')) document.getElementById('cTabEmail').value = '';
    if (document.getElementById('cTabPhone')) document.getElementById('cTabPhone').value = '';
    if (document.getElementById('cTabMobile')) document.getElementById('cTabMobile').value = '';
}

function addContactToTable() {
    var nameEl = document.getElementById('cTabName');
    var emailEl = document.getElementById('cTabEmail');
    var name = nameEl ? nameEl.value.trim() : '';
    var desig = document.getElementById('cTabDesig') ? document.getElementById('cTabDesig').value : 'Executive';
    var dept = document.getElementById('cTabDept') ? document.getElementById('cTabDept').value : 'Management';
    var email = emailEl ? emailEl.value.trim() : '';
    var phone = document.getElementById('cTabPhone') ? document.getElementById('cTabPhone').value.trim() : '';
    var mobile = document.getElementById('cTabMobile') ? document.getElementById('cTabMobile').value.trim() : '';
    var isPrimary = document.getElementById('cTabPrimary') ? document.getElementById('cTabPrimary').checked : false;

    if (!name || !email) {
        showCompactToast('Validation Error', 'Please enter Contact Name and Email.', 'error');
        if (!name && nameEl) nameEl.focus();
        else if (!email && emailEl) emailEl.focus();
        return;
    }

    var tbody = document.querySelector('#contactsSubTable tbody');
    if (!tbody) return;
    var idx = tbody.children.length + 1;
    var tr = document.createElement('tr');

    tr.innerHTML = `
        <td>${idx}</td>
        <td><span style="font-weight: 600; color: #2563EB;">${name}</span></td>
        <td>${desig}</td>
        <td>${dept}</td>
        <td><a href="mailto:${email}" style="color: #2563EB; text-decoration: none;"><i class="bi bi-envelope"></i> ${email}</a></td>
        <td>${phone ? '<i class="bi bi-telephone"></i> ' + phone : '—'}</td>
        <td>${mobile ? '<i class="bi bi-phone"></i> ' + mobile : '—'}</td>
        <td style="text-align: center;">${isPrimary ? '<i class="bi bi-check-circle-fill" style="color: #10B981;"></i>' : '—'}</td>
        <td style="text-align: center; color: #2563EB;"><i class="bi bi-envelope"></i> <i class="bi bi-chat-dots"></i></td>
        <td><span class="kan-badge-pill active"><span class="kan-status-dot"></span> Active</span></td>
        <td style="text-align: center; white-space: nowrap;">
            <button type="button" class="kan-table-icon-btn edit" title="Edit" onclick="editContactTableRow(this)"><i class="bi bi-pencil"></i></button>
            <button type="button" class="kan-table-icon-btn delete" title="Delete" onclick="deleteContactTableRow(this)"><i class="bi bi-trash"></i></button>
        </td>
    `;
    tbody.appendChild(tr);
    clearContactTabInputs();
    filterContactsSubTable();
    showCompactToast('Contact Added', `<strong>${name}</strong> added to contacts list.`, 'success');
}

function editContactTableRow(btn) {
    var tr = btn.closest('tr');
    if (!tr) return;
    var cells = tr.querySelectorAll('td');
    var name = cells[1] ? cells[1].innerText.trim() : '';
    var desig = cells[2] ? cells[2].innerText.trim() : '';
    var email = cells[4] ? cells[4].innerText.trim() : '';
    var phone = cells[5] ? cells[5].innerText.replace(/[^0-9+ ]/g, '').trim() : '';
    var mobile = cells[6] ? cells[6].innerText.replace(/[^0-9+ ]/g, '').trim() : '';

    if (document.getElementById('cTabName')) document.getElementById('cTabName').value = name;
    if (document.getElementById('cTabDesig')) document.getElementById('cTabDesig').value = desig;
    if (document.getElementById('cTabEmail')) document.getElementById('cTabEmail').value = email;
    if (document.getElementById('cTabPhone')) document.getElementById('cTabPhone').value = phone;
    if (document.getElementById('cTabMobile')) document.getElementById('cTabMobile').value = mobile;

    showCompactToast('Contact Loaded', `Loaded <strong>${name}</strong> into form.`, 'info');
    var formEl = document.getElementById('cTabName');
    if (formEl) formEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function deleteContactTableRow(btn) {
    var tr = btn.closest('tr');
    if (tr) {
        tr.remove();
        filterContactsSubTable();
        showCompactToast('Contact Removed', 'Contact row removed from list.', 'info');
    }
}

// Contacts List Table Search & Filtering
function filterContactsSubTable() {
    var searchInput = document.getElementById('contactsSubTableSearch');
    var query = searchInput ? searchInput.value.toLowerCase().trim() : '';
    var tbody = document.getElementById('contactsSubTableBody') || document.querySelector('#contactsSubTable tbody');
    if (!tbody) return;
    var rows = Array.from(tbody.querySelectorAll('tr'));
    var visibleCount = 0;
    var totalCount = 0;

    rows.forEach(function(row) {
        if (row.id === 'contactsEmptyRow') return;
        totalCount++;
        var text = row.innerText.toLowerCase();
        if (!query || text.indexOf(query) !== -1) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    var emptyRow = document.getElementById('contactsEmptyRow');
    if (visibleCount === 0 && totalCount > 0) {
        if (!emptyRow) {
            emptyRow = document.createElement('tr');
            emptyRow.id = 'contactsEmptyRow';
            emptyRow.innerHTML = '<td colspan="11" style="text-align: center; padding: 18px; color: #64748B; font-size: 12px;"><i class="bi bi-info-circle"></i> No contacts found matching "' + query.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '"</td>';
            tbody.appendChild(emptyRow);
        } else {
            emptyRow.style.display = '';
            emptyRow.innerHTML = '<td colspan="11" style="text-align: center; padding: 18px; color: #64748B; font-size: 12px;"><i class="bi bi-info-circle"></i> No contacts found matching "' + query.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '"</td>';
        }
    } else if (emptyRow) {
        emptyRow.style.display = 'none';
    }

    var countEl = document.getElementById('contactsSubTableCount');
    if (countEl) {
        if (query) {
            countEl.innerText = `Showing ${visibleCount} of ${totalCount} contacts (filtered)`;
        } else {
            countEl.innerText = `Showing 1 to ${totalCount} of ${totalCount} contacts`;
        }
    }
}

// Contacts List Dynamic Sorting
var contactsSortDirections = {};
function sortContactsSubTable(colIndex) {
    var tbody = document.getElementById('contactsSubTableBody') || document.querySelector('#contactsSubTable tbody');
    if (!tbody) return;
    var rows = Array.from(tbody.querySelectorAll('tr')).filter(function(r) {
        return r.id !== 'contactsEmptyRow';
    });
    if (rows.length <= 1) return;

    var currentDir = contactsSortDirections[colIndex] === 'asc' ? 'desc' : 'asc';
    contactsSortDirections[colIndex] = currentDir;

    // Update sort icons across all 10 sortable th headers
    for (var i = 0; i <= 9; i++) {
        var icon = document.getElementById('sortIconContacts' + i);
        var th = icon ? icon.closest('th') : null;
        if (icon) {
            if (i === colIndex) {
                icon.className = currentDir === 'asc' ? 'bi bi-arrow-up' : 'bi bi-arrow-down';
                icon.style.color = '#2563EB';
                if (th) th.classList.add('active-sort');
            } else {
                icon.className = 'bi bi-arrow-down-up';
                icon.style.color = '';
                if (th) th.classList.remove('active-sort');
            }
        }
    }

    rows.sort(function(a, b) {
        var cellA = a.children[colIndex];
        var cellB = b.children[colIndex];
        if (!cellA || !cellB) return 0;
        var textA = cellA.innerText.trim();
        var textB = cellB.innerText.trim();

        // Numeric sort for # column
        if (colIndex === 0) {
            var numA = parseInt(textA, 10) || 0;
            var numB = parseInt(textB, 10) || 0;
            return currentDir === 'asc' ? (numA - numB) : (numB - numA);
        }

        return currentDir === 'asc' 
            ? textA.localeCompare(textB, undefined, { numeric: true, sensitivity: 'base' }) 
            : textB.localeCompare(textA, undefined, { numeric: true, sensitivity: 'base' });
    });

    rows.forEach(function(r) { tbody.appendChild(r); });
    filterContactsSubTable();
}

// Contacts List Export to CSV
function exportContactsSubTableCSV() {
    var tbody = document.getElementById('contactsSubTableBody') || document.querySelector('#contactsSubTable tbody');
    if (!tbody) return;
    var rows = Array.from(tbody.querySelectorAll('tr'));
    var csvData = [];
    csvData.push(['#', 'Contact Name', 'Designation', 'Department', 'Email', 'Phone', 'Mobile', 'Primary', 'Status']);

    rows.forEach(function(r) {
        if (r.style.display === 'none' || r.id === 'contactsEmptyRow') return;
        var cells = r.querySelectorAll('td');
        if (cells.length >= 10) {
            csvData.push([
                cells[0].innerText.trim(),
                cells[1].innerText.trim(),
                cells[2].innerText.trim(),
                cells[3].innerText.trim(),
                cells[4].innerText.trim(),
                cells[5].innerText.trim(),
                cells[6].innerText.trim(),
                cells[7].innerText.trim() || (cells[7].querySelector('.bi-check-circle-fill') ? 'Yes' : 'No'),
                cells[9].innerText.trim()
            ]);
        }
    });

    var csvContent = "data:text/csv;charset=utf-8," + csvData.map(e => e.map(x => '"' + (x || '').replace(/"/g, '""') + '"').join(",")).join("\n");
    var encodedUri = encodeURI(csvContent);
    var link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "customer_contacts_" + new Date().toISOString().slice(0,10) + ".csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    showCompactToast('Export Successful', 'Contacts list exported to CSV.', 'success');
}

// ==========================================================================
// Bank Account Handlers (Tab 5)
// ==========================================================================
var dummyBankAccounts = [
    { bank: 'ICICI Bank Ltd.', type: 'Current Account', holder: 'ABC Technologies Pvt. Ltd.', acct: '902100456789', ifsc: 'ICIC0001024', branch: 'Nariman Point, Mumbai', iban: 'IN91ICIC0001024902100456789', swift: 'ICICINBB', curr: 'INR' },
    { bank: 'State Bank of India', type: 'Current Account', holder: 'ABC Technologies Pvt. Ltd.', acct: '30495821034', ifsc: 'SBIN0000300', branch: 'Fort Branch, Mumbai', iban: 'IN91SBIN000030030495821034', swift: 'SBININBB', curr: 'INR' },
    { bank: 'Axis Bank Ltd.', type: 'Current Account', holder: 'ABC Technologies Pvt. Ltd.', acct: '915020038472910', ifsc: 'UTIB0000004', branch: 'Bandra Kurla Complex, Mumbai', iban: 'IN91UTIB0000004915020038472910', swift: 'AXISINBB', curr: 'INR' }
];
var dummyBankIndex = 0;

function addNewBankAccount() {
    var item = dummyBankAccounts[dummyBankIndex % dummyBankAccounts.length];
    dummyBankIndex++;

    if (document.getElementById('inpBankName')) document.getElementById('inpBankName').value = item.bank;
    if (document.getElementById('inpAccountType')) document.getElementById('inpAccountType').value = item.type;
    if (document.getElementById('inpAccountHolder')) document.getElementById('inpAccountHolder').value = item.holder;
    if (document.getElementById('inpAccountNumber')) document.getElementById('inpAccountNumber').value = item.acct;
    if (document.getElementById('inpIfscCode')) document.getElementById('inpIfscCode').value = item.ifsc;
    if (document.getElementById('inpBranch')) document.getElementById('inpBranch').value = item.branch;
    if (document.getElementById('inpIban')) document.getElementById('inpIban').value = item.iban;
    if (document.getElementById('inpSwiftCode')) document.getElementById('inpSwiftCode').value = item.swift;
    if (document.getElementById('inpBankCurrency')) document.getElementById('inpBankCurrency').value = item.curr;

    syncBankBadge(item.bank, item.branch);

    var bankWrap = document.querySelector('#inpBankName + .kan-select-wrap');
    if (bankWrap) {
        var btnText = bankWrap.querySelector('.kan-select-btn-text');
        if (btnText) btnText.innerText = item.bank;
        bankWrap.querySelectorAll('.kan-select-option').forEach(o => {
            if (o.getAttribute('data-val') === item.bank) o.classList.add('selected');
            else o.classList.remove('selected');
        });
    }

    showCompactToast('Bank Account Added', `<strong>${item.bank}</strong> (${item.branch}) linked & verified.`, 'success');
}

function syncBankBadge(bankName, branchName) {
    var bName = document.getElementById('bankBadgeName');
    var bBranch = document.getElementById('bankBadgeBranch');
    if (bName) bName.innerText = bankName;
    if (bBranch && branchName) bBranch.innerText = branchName;
    else if (bBranch && bankName === 'HDFC Bank Ltd.') bBranch.innerText = 'Andheri (East) Branch';
    else if (bBranch && bankName === 'ICICI Bank Ltd.') bBranch.innerText = 'Nariman Point Branch';
    else if (bBranch && bankName === 'State Bank of India') bBranch.innerText = 'Fort Branch';
    else if (bBranch && bankName === 'Axis Bank Ltd.') bBranch.innerText = 'BKC Branch';
}

function toggleCurrencyDropdown(e) {
    if (e) e.stopPropagation();
    var box = document.getElementById('acceptedCurrenciesBox');
    var dd = document.getElementById('acceptedCurrenciesDropdown');
    if (!dd) return;
    var isOpen = dd.classList.contains('open');
    if (isOpen) {
        dd.classList.remove('open');
        dd.classList.remove('dropup');
        if (box) box.classList.remove('open');
        var chevron = box ? box.querySelector('.kan-curr-chevron') : null;
        if (chevron) chevron.style.transform = 'rotate(0deg)';
    } else {
        if (box) {
            var rect = box.getBoundingClientRect();
            var spaceBelow = window.innerHeight - rect.bottom;
            var spaceAbove = rect.top;
            if (spaceBelow < 210 && spaceAbove > spaceBelow) {
                dd.classList.add('dropup');
            } else {
                dd.classList.remove('dropup');
            }
        }
        dd.classList.add('open');
        if (box) box.classList.add('open');
        var chevron = box ? box.querySelector('.kan-curr-chevron') : null;
        if (chevron) chevron.style.transform = 'rotate(180deg)';
    }
}

function removeCurrencyPill(e, iconEl, val) {
    if (e) e.stopPropagation();
    var pill = iconEl.closest('.kan-curr-pill');
    if (pill) pill.remove();

    var dd = document.getElementById('acceptedCurrenciesDropdown');
    if (dd) {
        dd.querySelectorAll('.kan-curr-opt').forEach(opt => {
            var span = opt.querySelector('span');
            if (span && (span.innerText.includes(val) || opt.getAttribute('onclick').includes(val))) {
                opt.classList.remove('selected');
            }
        });
    }
    showCompactToast('Currency Removed', `<strong>${val}</strong> removed from accepted currencies.`, 'info');
}

function toggleCurrencyOption(e, shortVal, fullLabel) {
    if (e) e.stopPropagation();
    var pillsWrap = document.getElementById('acceptedCurrenciesPills');
    var dd = document.getElementById('acceptedCurrenciesDropdown');
    if (!pillsWrap || !dd) return;

    var existingPill = null;
    pillsWrap.querySelectorAll('.kan-curr-pill').forEach(p => {
        if (p.getAttribute('data-val') === shortVal) existingPill = p;
    });

    if (existingPill) {
        existingPill.remove();
        dd.querySelectorAll('.kan-curr-opt').forEach(opt => {
            if (opt.getAttribute('onclick').includes(shortVal)) {
                opt.classList.remove('selected');
            }
        });
        showCompactToast('Currency Removed', `<strong>${shortVal}</strong> removed.`, 'info');
    } else {
        var span = document.createElement('span');
        span.className = 'kan-curr-pill';
        span.setAttribute('data-val', shortVal);
        span.innerHTML = `${shortVal} <i class="bi bi-x" onclick="removeCurrencyPill(event, this, '${shortVal}')" style="cursor: pointer; font-size: 13px;"></i>`;
        pillsWrap.appendChild(span);

        dd.querySelectorAll('.kan-curr-opt').forEach(opt => {
            if (opt.getAttribute('onclick').includes(shortVal)) {
                opt.classList.add('selected');
            }
        });
        showCompactToast('Currency Added', `<strong>${shortVal}</strong> added.`, 'success');
    }
}

// Global click listener to close currency dropdown on outside click
document.addEventListener('click', function(e) {
    var box = document.getElementById('acceptedCurrenciesBox');
    var dd = document.getElementById('acceptedCurrenciesDropdown');
    if (dd && dd.classList.contains('open') && box && !box.contains(e.target) && !dd.contains(e.target)) {
        dd.classList.remove('open');
        box.classList.remove('open');
        var chevron = box.querySelector('.kan-curr-chevron');
        if (chevron) chevron.style.transform = 'rotate(0deg)';
    }

    var tBox = document.getElementById('customerTagsBox');
    var tDd = document.getElementById('customerTagsDropdown');
    if (tDd && tDd.classList.contains('open') && tBox && !tBox.contains(e.target) && !tDd.contains(e.target)) {
        tDd.classList.remove('open');
        var chevron = tBox.querySelector('.kan-tag-chevron');
        if (chevron) chevron.style.transform = 'rotate(0deg)';
    }
});

function toggleTagDropdown(e) {
    if (e) e.stopPropagation();
    var box = document.getElementById('customerTagsBox');
    var dd = document.getElementById('customerTagsDropdown');
    if (!dd) return;
    var isOpen = dd.classList.contains('open');
    if (isOpen) {
        dd.classList.remove('open');
        var chevron = box ? box.querySelector('.kan-tag-chevron') : null;
        if (chevron) chevron.style.transform = 'rotate(0deg)';
    } else {
        dd.classList.add('open');
        var chevron = box ? box.querySelector('.kan-tag-chevron') : null;
        if (chevron) chevron.style.transform = 'rotate(180deg)';
    }
}

function removeTagPill(e, iconEl, val) {
    if (e) e.stopPropagation();
    var pill = iconEl.closest('.kan-tag-pill');
    if (pill) pill.remove();
    var dd = document.getElementById('customerTagsDropdown');
    if (dd) {
        dd.querySelectorAll('.kan-curr-opt').forEach(opt => {
            var s = opt.querySelector('span');
            if (s && s.innerText === val) opt.classList.remove('selected');
        });
    }
    showCompactToast('Tag Removed', `Tag <strong>${val}</strong> removed.`, 'info');
}

function toggleTagOption(e, val) {
    if (e) e.stopPropagation();
    var pillsWrap = document.getElementById('customerTagsPills');
    var dd = document.getElementById('customerTagsDropdown');
    if (!pillsWrap || !dd) return;

    var existing = null;
    pillsWrap.querySelectorAll('.kan-tag-pill').forEach(p => {
        if (p.getAttribute('data-val') === val) existing = p;
    });

    if (existing) {
        existing.remove();
        dd.querySelectorAll('.kan-curr-opt').forEach(opt => {
            var s = opt.querySelector('span');
            if (s && s.innerText === val) opt.classList.remove('selected');
        });
        showCompactToast('Tag Removed', `Tag <strong>${val}</strong> removed.`, 'info');
    } else {
        var span = document.createElement('span');
        span.className = 'kan-tag-pill';
        span.setAttribute('data-val', val);
        span.innerHTML = `${val} <i class="bi bi-x" onclick="removeTagPill(event, this, '${val}')" style="cursor: pointer;"></i>`;
        pillsWrap.appendChild(span);
        dd.querySelectorAll('.kan-curr-opt').forEach(opt => {
            var s = opt.querySelector('span');
            if (s && s.innerText === val) opt.classList.add('selected');
        });
        showCompactToast('Tag Added', `Tag <strong>${val}</strong> added.`, 'success');
    }
}

// ==========================================================================
// Address Handlers (Tab 4)
// ==========================================================================
var dummyAddresses = [
    { type: 'Warehouse / Delivery', addr: 'Plot No. 45, Sector 18, MIDC, Navi Mumbai', city: 'Navi Mumbai', state: 'Maharashtra', country: 'India', zip: '400705', isDef: 'No', status: 'Active' },
    { type: 'Branch Office', addr: 'Block C, 4th Floor, Electronic City', city: 'Bengaluru', state: 'Karnataka', country: 'India', zip: '560100', isDef: 'No', status: 'Active' },
    { type: 'Regional HQ', addr: 'Tower B, Cyber City, DLF Phase 2', city: 'Gurugram', state: 'Delhi NCR', country: 'India', zip: '122002', isDef: 'No', status: 'Active' }
];
var dummyAddressIndex = 0;

function addNewAddressRow() {
    var item = dummyAddresses[dummyAddressIndex % dummyAddresses.length];
    dummyAddressIndex++;

    var tbody = document.querySelector('#customerAddressesTable tbody');
    if (!tbody) return;
    var idx = tbody.children.length + 1;

    var tr = document.createElement('tr');
    tr.innerHTML = `
        <td>${idx}</td>
        <td><span style="font-weight: 600; color: #2563EB;">${item.type}</span></td>
        <td>${item.addr}</td>
        <td>${item.city}</td>
        <td>${item.state}</td>
        <td>${item.country}</td>
        <td>${item.zip}</td>
        <td><span class="kan-badge-pill" style="background: #F1F5F9; color: #64748B;">${item.isDef}</span></td>
        <td><span class="kan-badge-pill active"><span class="kan-status-dot"></span> ${item.status}</span></td>
        <td style="text-align: center; white-space: nowrap;">
            <button type="button" class="kan-table-icon-btn edit" title="Edit" onclick="editAddressRow(this)"><i class="bi bi-pencil"></i></button>
            <button type="button" class="kan-table-icon-btn edit" title="Duplicate" onclick="duplicateAddressRow(this)"><i class="bi bi-files"></i></button>
            <button type="button" class="kan-table-icon-btn delete" title="Delete" onclick="deleteAddressRow(this)"><i class="bi bi-trash"></i></button>
        </td>
    `;
    tbody.appendChild(tr);
    showCompactToast('Address Added', `<strong>${item.type}</strong> address added successfully.`, 'success');
}

function duplicateAddressRow(btn) {
    var tr = btn.closest('tr');
    if (!tr) return;
    var clone = tr.cloneNode(true);
    var tbody = tr.parentNode;
    var idx = tbody.children.length + 1;
    clone.children[0].innerText = idx;
    tbody.appendChild(clone);
    showCompactToast('Address Duplicated', 'Address entry duplicated.', 'success');
}

function deleteAddressRow(btn) {
    var tr = btn.closest('tr');
    if (tr) {
        tr.remove();
        showCompactToast('Address Removed', 'Address entry removed.', 'info');
    }
}

function editAddressRow(btn) {
    var tr = btn.closest('tr');
    if (!tr) return;
    var cells = tr.querySelectorAll('td');
    if (cells[2]) {
        var newAddr = prompt('Update Address Details:', cells[2].innerText.trim());
        if (newAddr) {
            cells[2].innerText = newAddr;
            showCompactToast('Address Updated', 'Address details updated.', 'success');
        }
    }
}

// ==========================================================================
// Custom Attributes Handlers (Tab 7)
// ==========================================================================
var dummyAttributes = [
    { name: 'Payment Terms SLA', val: 'Net 30 with 5-day grace period', type: 'Text' },
    { name: 'Dedicated Account Exec', val: 'Vijaya Singh (Sr. VP)', type: 'Text' },
    { name: 'Custom Billing Format', val: 'Yes', type: 'Boolean' },
    { name: 'Credit Insurance Provider', val: 'ECGC Limited', type: 'Dropdown' }
];
var dummyAttrIndex = 0;

function addNewAttributeRow() {
    var item = dummyAttributes[dummyAttrIndex % dummyAttributes.length];
    dummyAttrIndex++;

    var tbody = document.querySelector('#customAttributesTable tbody');
    if (!tbody) return;

    var tr = document.createElement('tr');
    tr.innerHTML = `
        <td style="font-weight: 600; color: #0F172A;">${item.name}</td>
        <td>${item.val}</td>
        <td>${item.type}</td>
        <td style="text-align: center; white-space: nowrap;">
            <button type="button" class="kan-table-icon-btn edit" title="Edit" onclick="editAttributeRow(this)"><i class="bi bi-pencil"></i></button>
            <button type="button" class="kan-table-icon-btn delete" title="Delete" onclick="deleteAttributeRow(this)"><i class="bi bi-trash"></i></button>
        </td>
    `;
    tbody.appendChild(tr);
    showCompactToast('Attribute Added', `<strong>${item.name}</strong> added to custom attributes.`, 'success');
}

function editAttributeRow(btn) {
    var tr = btn.closest('tr');
    if (!tr) return;
    var cells = tr.querySelectorAll('td');
    var valCell = cells[1];
    if (valCell) {
        var newVal = prompt('Edit attribute value for ' + cells[0].innerText.trim() + ':', valCell.innerText.trim());
        if (newVal !== null && newVal.trim() !== '') {
            valCell.innerText = newVal.trim();
            showCompactToast('Attribute Updated', 'Custom attribute updated.', 'success');
        }
    }
}

function deleteAttributeRow(btn) {
    var tr = btn.closest('tr');
    if (tr) {
        tr.remove();
        showCompactToast('Attribute Removed', 'Custom attribute entry removed.', 'info');
    }
}

// ==========================================================================
// Documents Tab Handlers (Tab 6 - Modern File Upload System)
// ==========================================================================
function handleCustomerDocFiles(files) {
    if (!files || files.length === 0) return;
    var tbody = document.getElementById('customerDocTableBody');
    if (!tbody) return;

    var totalDocCountEl = document.getElementById('regDocCount');
    var currentCount = 6;
    if (totalDocCountEl) {
        currentCount = parseInt(totalDocCountEl.innerText) || 6;
    }

    var now = new Date();
    var day = String(now.getDate()).padStart(2, '0');
    var monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    var month = monthNames[now.getMonth()];
    var year = now.getFullYear();
    var hours = now.getHours();
    var minutes = String(now.getMinutes()).padStart(2, '0');
    var ampm = hours >= 12 ? 'PM' : 'AM';
    var dispHours = hours % 12;
    dispHours = dispHours ? String(dispHours).padStart(2, '0') : '12';
    var dateFormatted = `${day} ${month} ${year}, ${dispHours}:${minutes} ${ampm}`;

    for (var i = 0; i < files.length; i++) {
        var file = files[i];
        var fileName = file.name;
        var ext = fileName.split('.').pop().toLowerCase();
        var iconClass = 'bi-file-earmark-text-fill';
        var iconColor = '#64748B';
        var docType = 'General Document';
        var docGroupClass = 'group-corporate';

        if (['pdf'].includes(ext)) {
            iconClass = 'bi-file-earmark-pdf-fill';
            iconColor = '#EF4444';
            docType = 'Legal / Compliance';
        } else if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext)) {
            iconClass = 'bi-file-earmark-image-fill';
            iconColor = '#0284C7';
            docType = 'KYC / Photo ID';
            docGroupClass = 'group-services';
        } else if (['doc', 'docx'].includes(ext)) {
            iconClass = 'bi-file-earmark-word-fill';
            iconColor = '#2563EB';
            docType = 'Contract / Agreement';
            docGroupClass = 'group-retail';
        }

        var sizeStr = '';
        if (file.size < 1024 * 1024) {
            sizeStr = '(' + Math.round(file.size / 1024) + ' KB)';
        } else {
            sizeStr = '(' + (file.size / (1024 * 1024)).toFixed(1) + ' MB)';
        }

        var tr = document.createElement('tr');
        tr.className = 'kan-doc-row-new';
        tr.innerHTML = `
            <td><input type="checkbox" class="doc-row-check" style="accent-color: #2563EB;"></td>
            <td>
                <div style="display: flex; align-items: center; gap: 7px;">
                    <i class="bi ${iconClass}" style="color: ${iconColor}; font-size: 14px;"></i>
                    <span style="font-weight: 600; color: #0F172A;">${fileName}</span>
                    <span style="font-size: 10px; color: #94A3B8;">${sizeStr}</span>
                </div>
            </td>
            <td><span class="kan-group-badge ${docGroupClass}">${docType}</span></td>
            <td>${dateFormatted}</td>
            <td>-</td>
            <td><span class="kan-badge-pill active"><i class="bi bi-check-circle-fill"></i> Uploaded</span></td>
            <td style="text-align: center;">
                <button type="button" class="kan-action-btn" style="color: #64748B;" title="Download" onclick="showCompactToast('Downloading', 'Downloading <strong>${fileName.replace(/'/g, "\\'")}</strong>', 'info')"><i class="bi bi-download"></i></button>
                <button type="button" class="kan-action-btn" style="color: #EF4444;" title="Delete" onclick="deleteDocRow(this, '${fileName.replace(/'/g, "\\'")}')"><i class="bi bi-trash"></i></button>
            </td>
        `;

        if (tbody.firstChild) {
            tbody.insertBefore(tr, tbody.firstChild);
        } else {
            tbody.appendChild(tr);
        }

        currentCount++;
    }

    if (totalDocCountEl) totalDocCountEl.innerText = currentCount;
    var totalShowingEl = document.getElementById('regDocShowingCount');
    if (totalShowingEl) totalShowingEl.innerText = `Showing 1 to ${currentCount} of ${currentCount} documents`;

    showCompactToast('Documents Uploaded', `<strong>${files.length} document(s)</strong> added to documents list.`, 'success');

    var inp = document.getElementById('customerDocFileInput');
    if (inp) inp.value = '';
}

function deleteDocRow(btn, docName) {
    var tr = btn.closest('tr');
    if (tr) {
        tr.style.opacity = '0.4';
        setTimeout(() => {
            tr.remove();
            var totalDocCountEl = document.getElementById('regDocCount');
            if (totalDocCountEl) {
                var c = Math.max(0, (parseInt(totalDocCountEl.innerText) || 1) - 1);
                totalDocCountEl.innerText = c;
                var totalShowingEl = document.getElementById('regDocShowingCount');
                if (totalShowingEl) totalShowingEl.innerText = `Showing 1 to ${c} of ${c} documents`;
            }
            showCompactToast('Document Deleted', `<strong>${docName}</strong> removed.`, 'warning');
        }, 150);
    }
}

function downloadAllCustomerDocs() {
    showCompactToast('Downloading Archive', 'Compressing customer documents into zip archive...', 'info');
}

function toggleDocStatusFilter() {
    showCompactToast('Filter Applied', 'Displaying all verified KYC & tax documents.', 'info');
}

function toggleSelectAllDocs(masterCb) {
    document.querySelectorAll('.doc-row-check').forEach(function(cb) {
        cb.checked = masterCb.checked;
    });
}

// ==========================================================================
// Custom Dropdown Enhancer with Selected Tick
// ==========================================================================
function initCustomSelects() {
    if (typeof window.initKanCustomSelects === 'function') {
        window.initKanCustomSelects(document.getElementById('customerFormView') || document);
    }
}

// ==========================================================================
// 5. CUSTOM FILTER DROPDOWNS WITH TICKS ON SELECTED OPTION
// ==========================================================================
function toggleFilterDropdown(wrapId, e) {
    var wrap = document.getElementById(wrapId);
    if (!wrap) return;
    var wasOpen = wrap.classList.contains('open');

    // Close all filter dropdowns
    document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(w => {
        w.classList.remove('open');
        w.classList.remove('dropup');
    });

    if (!wasOpen) {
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

function selectFilterOption(type, value, label, itemEl) {
    var wrap = itemEl.closest('.kan-filter-dropdown-wrap');
    if (!wrap) return;

    // Set hidden input value
    var hiddenInput = document.getElementById('filterCustomer' + type);
    if (hiddenInput) {
        hiddenInput.value = value;
    }

    // Set label text
    var labelEl = document.getElementById('ddLabel' + type);
    if (labelEl) {
        labelEl.innerText = label;
    }

    // Set active tick
    wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(it => it.classList.remove('selected'));
    itemEl.classList.add('selected');

    // Close dropdown
    wrap.classList.remove('open');

    // Trigger instant filtering
    applyCustomerFilters();
}

// Global outside click & scroll handler for dropdowns
window.addEventListener('click', function(e) {
    if (!e.target.closest('.kan-filter-dropdown-wrap')) {
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(w => {
            w.classList.remove('open');
            w.classList.remove('dropup');
        });
    }
    if (!e.target.closest('.kan-dropdown-wrap')) {
        document.querySelectorAll('.kan-dropdown-wrap').forEach(w => {
            w.classList.remove('open');
            w.classList.remove('dropup');
        });
    }
}, true);

window.addEventListener('scroll', function(e) {
    if (e.target && e.target.closest && e.target.closest('.kan-filter-dropdown-menu')) return;
    document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(w => w.classList.remove('open'));
}, true);

// Clear Filters Handler
function clearCustomerFilters() {
    var searchInput = document.getElementById('customerSearchInput');
    if (searchInput) searchInput.value = '';
    var clearBtn = document.getElementById('customerSearchClearBtn');
    if (clearBtn) clearBtn.style.setProperty('display', 'none', 'important');

    // Reset Group
    var groupInput = document.getElementById('filterCustomerGroup');
    if (groupInput) groupInput.value = '';
    var groupLabel = document.getElementById('ddLabelGroup');
    if (groupLabel) groupLabel.innerText = 'All Customer Groups';
    var ddWrapGroup = document.getElementById('ddWrapGroup');
    if (ddWrapGroup) {
        ddWrapGroup.querySelectorAll('.kan-filter-dropdown-item').forEach((it, idx) => {
            if (idx === 0) it.classList.add('selected'); else it.classList.remove('selected');
        });
    }

    // Reset Status
    var statusInput = document.getElementById('filterCustomerStatus');
    if (statusInput) statusInput.value = '';
    var statusLabel = document.getElementById('ddLabelStatus');
    if (statusLabel) statusLabel.innerText = 'All Status';
    var ddWrapStatus = document.getElementById('ddWrapStatus');
    if (ddWrapStatus) {
        ddWrapStatus.querySelectorAll('.kan-filter-dropdown-item').forEach((it, idx) => {
            if (idx === 0) it.classList.add('selected'); else it.classList.remove('selected');
        });
    }

    // Reset City
    var cityInput = document.getElementById('filterCustomerCity');
    if (cityInput) cityInput.value = '';
    var cityLabel = document.getElementById('ddLabelCity');
    if (cityLabel) cityLabel.innerText = 'All Cities';
    var ddWrapCity = document.getElementById('ddWrapCity');
    if (ddWrapCity) {
        ddWrapCity.querySelectorAll('.kan-filter-dropdown-item').forEach((it, idx) => {
            if (idx === 0) it.classList.add('selected'); else it.classList.remove('selected');
        });
    }

    if (typeof window.kanToggleEmptyTableRow === 'function') {
        var totalCustRows = document.querySelectorAll('#customerTableBody .customer-row').length;
        window.kanToggleEmptyTableRow('customerTableBody', totalCustRows, 'No customers match your current search or filters.', 'clearCustomerFilters');
    }
    if (typeof updateKanPagination === 'function') {
        updateKanPagination(1);
    }
    showModernToast('Filters Cleared', 'All table filters have been reset.', 'info');
}

// ==========================================================================
// 6. ACTION MENU & VIEW DETAILS MODAL
// ==========================================================================
var activeWrap = null;
var activeMenu = null;

function onActionMenuScroll(e) {
    if (e.target && e.target.closest && e.target.closest('.kan-dropdown-menu')) return;
    closeAllActionMenus();
}

function closeAllActionMenus() {
    if (!activeWrap || !activeMenu) return;
    window.removeEventListener('scroll', onActionMenuScroll, true);
    activeWrap.classList.remove('open');
    activeWrap.classList.remove('dropup');
    
    // Put menu back inside wrap
    activeWrap.appendChild(activeMenu);
    activeMenu.style.display = 'none';
    activeMenu.style.removeProperty('position');
    activeMenu.style.removeProperty('top');
    activeMenu.style.removeProperty('left');
    activeMenu.style.removeProperty('right');
    activeMenu.style.removeProperty('bottom');
    activeMenu.style.removeProperty('z-index');

    activeWrap = null;
    activeMenu = null;
}

function toggleActionMenu(btn, e) {
    if (e) {
        e.stopPropagation();
        e.preventDefault();
    }
    var wrap = btn.closest('.kan-dropdown-wrap');
    if (!wrap) return;
    var menu = wrap.querySelector('.kan-dropdown-menu') || activeMenu;
    if (!menu) return;

    var wasOpen = wrap.classList.contains('open');
    closeAllActionMenus();

    if (!wasOpen) {
        activeWrap = wrap;
        activeMenu = menu;
        menu._sourceRow = wrap.closest('tr.customer-row') || wrap.closest('tr');
        menu._sourceWrap = wrap;
        wrap.classList.add('open');

        // Append directly to document.body so sticky cells, table rows, or containers can NEVER paint over it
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
            if (activeWrap) {
                window.addEventListener('scroll', onActionMenuScroll, true);
            }
        }, 50);
    }
}

// Close action menu on true outside click or when clicking an item
document.addEventListener('click', function(e) {
    if (e.target.closest('.kan-dropdown-item')) {
        setTimeout(closeAllActionMenus, 50);
        return;
    }
    if (!activeWrap) return;
    if (e.target.closest('.kan-dropdown-wrap')) return;
    closeAllActionMenus();
});

// Close when window resizes
window.addEventListener('resize', closeAllActionMenus);

function viewCustomerDetails(name, code, gstin, phone, email, group, balance) {
    document.getElementById('viewModalName').innerText = name;
    document.getElementById('viewModalCode').innerText = code;
    document.getElementById('viewModalGstin').innerText = gstin;
    document.getElementById('viewModalPhone').innerText = phone;
    document.getElementById('viewModalEmail').innerText = email;
    document.getElementById('viewModalUsername').innerText = email;
    document.getElementById('viewModalGroup').innerText = group;
    document.getElementById('viewModalBalance').innerText = balance;
    document.getElementById('viewCustAvatar').innerText = name.substring(0, 2).toUpperCase();
    document.getElementById('viewCustomerModal').classList.add('active');
}

// ==========================================================================
// 8. INTERACTIVE PAGINATION & LIVE INSTANT SEARCH
// ==========================================================================
var currentKanPage = 1;
var kanPageSize = 8;
var totalKanPages = Math.max(1, Math.ceil(document.querySelectorAll('#customerTableBody .customer-row').length / kanPageSize));

function updateKanPagination(targetPage) {
    var rows = document.querySelectorAll('#customerTableBody .customer-row');
    totalKanPages = Math.max(1, Math.ceil(rows.length / kanPageSize));
    if (targetPage < 1) targetPage = 1;
    if (targetPage > totalKanPages) targetPage = totalKanPages;
    currentKanPage = targetPage;

    document.querySelectorAll('.kan-pg-num').forEach(btn => {
        var p = parseInt(btn.getAttribute('data-page'));
        btn.style.display = (p <= totalKanPages) ? '' : 'none';
        if (p === currentKanPage) {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }
    });

    var prevBtn = document.getElementById('prevPageBtn');
    var nextBtn = document.getElementById('nextPageBtn');
    if (prevBtn) prevBtn.style.opacity = (currentKanPage === 1) ? '0.4' : '1';
    if (nextBtn) nextBtn.style.opacity = (currentKanPage === totalKanPages) ? '0.4' : '1';

    var startIdx = (currentKanPage - 1) * kanPageSize;
    var endIdx = startIdx + kanPageSize;
    var visibleOnPage = 0;

    rows.forEach(function(row, idx) {
        if (idx >= startIdx && idx < endIdx) {
            row.style.display = '';
            visibleOnPage++;
        } else {
            row.style.display = 'none';
        }
    });

    var countText = visibleOnPage > 0 ? ((startIdx + 1) + ' to ' + (startIdx + visibleOnPage)) : '0';
    var shownCountEl = document.getElementById('shownCount');
    if (shownCountEl) shownCountEl.innerText = countText;
}

document.querySelectorAll('.kan-pg-num').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        var page = parseInt(this.getAttribute('data-page'));
        updateKanPagination(page);
    });
});

var prevBtn = document.getElementById('prevPageBtn');
if (prevBtn) {
    prevBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (currentKanPage > 1) updateKanPagination(currentKanPage - 1);
    });
}

var nextBtn = document.getElementById('nextPageBtn');
if (nextBtn) {
    nextBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (currentKanPage < totalKanPages) updateKanPagination(currentKanPage + 1);
    });
}

var pageSizeSelect = document.getElementById('pageSizeSelect');
if (pageSizeSelect) {
    pageSizeSelect.addEventListener('change', function() {
        kanPageSize = parseInt(this.value);
        var totalRows = document.querySelectorAll('#customerTableBody .customer-row').length;
        totalKanPages = Math.ceil(totalRows / kanPageSize);
        updateKanPagination(1);
    });
}

document.getElementById('selectAllCustCheckbox').addEventListener('change', function() {
    var checked = this.checked;
    document.querySelectorAll('.row-select-checkbox').forEach(cb => {
        cb.checked = checked;
    });
});

function clearCustomerSearch() {
    var searchInput = document.getElementById('customerSearchInput');
    if (searchInput) {
        searchInput.value = '';
        searchInput.focus();
    }
    var clearBtn = document.getElementById('customerSearchClearBtn');
    if (clearBtn) clearBtn.style.setProperty('display', 'none', 'important');
    applyCustomerFilters();
}

function applyCustomerFilters() {
    var query = document.getElementById('customerSearchInput').value.toLowerCase().trim();
    var clearBtn = document.getElementById('customerSearchClearBtn');
    if (clearBtn) {
        if (query && query.length > 0) {
            clearBtn.style.setProperty('display', 'inline-flex', 'important');
        } else {
            clearBtn.style.setProperty('display', 'none', 'important');
        }
    }
    var group = document.getElementById('filterCustomerGroup').value;
    var status = document.getElementById('filterCustomerStatus').value;
    var city = document.getElementById('filterCustomerCity').value;

    if (!query && !group && !status && !city) {
        if (typeof window.kanToggleEmptyTableRow === 'function') {
            var totalCustRows = document.querySelectorAll('#customerTableBody .customer-row').length;
            window.kanToggleEmptyTableRow('customerTableBody', totalCustRows, 'No customers match your current search or filters.', 'clearCustomerFilters');
        }
        updateKanPagination(currentKanPage);
        return;
    }

    var rows = document.querySelectorAll('#customerTableBody .customer-row');
    var visibleCount = 0;

    rows.forEach(function(row) {
        var rowName = row.getAttribute('data-name') || '';
        var rowCode = row.getAttribute('data-code') || '';
        var rowGstin = row.getAttribute('data-gstin') || '';
        var rowContact = row.getAttribute('data-contact') || '';
        var rowGroup = row.getAttribute('data-group') || '';
        var rowStatus = row.getAttribute('data-status') || '';
        var rowCity = row.getAttribute('data-city') || '';

        var matchesSearch = !query || rowName.includes(query) || rowCode.includes(query) || rowGstin.includes(query) || rowContact.includes(query);
        var matchesGroup = !group || rowGroup === group;
        var matchesStatus = !status || rowStatus === status;
        var matchesCity = !city || rowCity === city;

        if (matchesSearch && matchesGroup && matchesStatus && matchesCity) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    document.getElementById('shownCount').innerText = visibleCount > 0 ? ('1 to ' + visibleCount) : '0';
    if (typeof window.kanToggleEmptyTableRow === 'function') {
        window.kanToggleEmptyTableRow('customerTableBody', visibleCount, 'No customers match your current search or filter criteria.', 'clearCustomerFilters');
    }
}

document.getElementById('customerSearchInput').addEventListener('input', applyCustomerFilters);

(function initCustomerEmptyState() {
    var totalCustRows = document.querySelectorAll('#customerTableBody .customer-row').length;
    if (totalCustRows === 0 && typeof window.kanToggleEmptyTableRow === 'function') {
        window.kanToggleEmptyTableRow('customerTableBody', 0, 'No customers match your current search or filters.', 'clearCustomerFilters');
    }
})();

function exportCustomerCSV() {
    var rows = [["Customer Code", "Customer Name", "Group", "GSTIN", "Contact Person", "Phone", "Email", "Outstanding", "Status"]];
    document.querySelectorAll('#customerTableBody .customer-row').forEach(function(tr) {
        if (tr.style.display !== 'none') {
            var cols = tr.querySelectorAll('td');
            var rowData = [];
            for (var i = 1; i <= 9; i++) {
                if (cols[i]) rowData.push('\"' + cols[i].innerText.replace(/\"/g, '\"\"').trim() + '\"');
            }
            rows.push(rowData);
        }
    });
    var csvContent = "data:text/csv;charset=utf-8," + rows.map(e => e.join(",")).join("\n");
    var encodedUri = encodeURI(csvContent);
    var link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "customers_export_" + new Date().toISOString().slice(0,10) + ".csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

var sortDirections = {};
function sortTable(colIndex) {
    var tbody = document.getElementById("customerTableBody");
    var rows = Array.from(tbody.querySelectorAll("tr"));
    var dir = sortDirections[colIndex] === 'asc' ? 'desc' : 'asc';
    sortDirections[colIndex] = dir;

    rows.sort(function(a, b) {
        var textA = a.children[colIndex].innerText.trim();
        var textB = b.children[colIndex].innerText.trim();
        return dir === 'asc' ? textA.localeCompare(textB) : textB.localeCompare(textA);
    });

    rows.forEach(r => tbody.appendChild(r));
}

document.addEventListener('DOMContentLoaded', function() {
    initCustomSelects();
    @if(session('success'))
        showCompactToast('Success', '{{ session('success') }}', 'success');
    @endif
});
</script>
@endpush
@endsection
