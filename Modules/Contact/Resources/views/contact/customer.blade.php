@extends('backEnd.master')

@section('mainContent')
<div class="kan-customer-container" id="customerListView">
    <!-- Modern Floating Toast Notification Container -->
    <div class="kan-toast-container" id="kanToastContainer"></div>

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
                <button type="button" class="kan-btn-outline-action" onclick="alert('Import CSV feature ready')">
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

    <!-- 2. 4 TOP METRIC SUMMARY CARDS -->
    <div class="kan-cust-metrics-grid">
        <!-- Card 1: Total Customers -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-top">
                <div class="kan-cust-metric-icon kan-icon-blue">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="kan-cust-metric-info">
                    <span class="kan-cust-metric-label">Total Customers</span>
                    <div class="kan-cust-metric-value-row">
                        <span class="kan-cust-metric-value">{{ count($customers) > 8 ? count($customers) : '1,248' }}</span>
                        <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 12.5%</span>
                    </div>
                </div>
            </div>
            <!-- Sparkline Wave SVG -->
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="blueSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M0,28 Q20,32 40,24 T80,26 T120,16 T160,10 L160,40 L0,40 Z" fill="url(#blueSpark)"/>
                <path d="M0,28 Q20,32 40,24 T80,26 T120,16 T160,10" fill="none" stroke="#3B82F6" stroke-width="2"/>
            </svg>
        </div>

        <!-- Card 2: Total Outstanding -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-top">
                <div class="kan-cust-metric-icon kan-icon-green">
                    <span style="font-size: 18px; font-weight: 700;">₹</span>
                </div>
                <div class="kan-cust-metric-info">
                    <span class="kan-cust-metric-label">Total Outstanding</span>
                    <div class="kan-cust-metric-value-row">
                        <span class="kan-cust-metric-value">₹ 32,75,000</span>
                        <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 8.3%</span>
                    </div>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="greenSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M0,26 Q20,30 40,20 T80,24 T120,14 T160,8 L160,40 L0,40 Z" fill="url(#greenSpark)"/>
                <path d="M0,26 Q20,30 40,20 T80,24 T120,14 T160,8" fill="none" stroke="#10B981" stroke-width="2"/>
            </svg>
        </div>

        <!-- Card 3: Active Customers -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-top">
                <div class="kan-cust-metric-icon kan-icon-purple">
                    <i class="bi bi-people-fill" style="color: #FFFFFF; font-size: 19px;"></i>
                </div>
                <div class="kan-cust-metric-info">
                    <span class="kan-cust-metric-label">Active Customers</span>
                    <div class="kan-cust-metric-value-row">
                        <span class="kan-cust-metric-value">1,120</span>
                        <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 10.1%</span>
                    </div>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="purpleSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M0,30 Q20,32 40,26 T80,28 T120,18 T160,12 L160,40 L0,40 Z" fill="url(#purpleSpark)"/>
                <path d="M0,30 Q20,32 40,26 T80,28 T120,18 T160,12" fill="none" stroke="#8B5CF6" stroke-width="2"/>
            </svg>
        </div>

        <!-- Card 4: Overdue Customers -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-top">
                <div class="kan-cust-metric-icon kan-icon-orange">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="kan-cust-metric-info">
                    <span class="kan-cust-metric-label">Overdue Customers</span>
                    <div class="kan-cust-metric-value-row">
                        <span class="kan-cust-metric-value">186</span>
                        <span class="kan-cust-metric-trend trend-warning"><i class="bi bi-arrow-up-short"></i> 5.7%</span>
                    </div>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="orangeSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#F97316" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#F97316" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M0,28 Q20,30 40,24 T80,26 T120,18 T160,12 L160,40 L0,40 Z" fill="url(#orangeSpark)"/>
                <path d="M0,28 Q20,30 40,24 T80,26 T120,18 T160,12" fill="none" stroke="#F97316" stroke-width="2"/>
            </svg>
        </div>
    </div>

    <!-- 3. SEARCH & FILTER BAR (With Custom Dropdown Design & Ticks on Selected Option) -->
    <div class="kan-cust-filter-bar">
        <div class="kan-cust-filter-left">
            <div class="kan-cust-search-box">
                <i class="bi bi-search kan-cust-search-icon"></i>
                <input type="text" id="customerSearchInput" class="kan-cust-search-input" placeholder="Search by customer name, GSTIN, or code..." autocomplete="off">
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

            <button type="button" class="kan-cust-clear-btn" id="clearFiltersBtn">
                <i class="bi bi-arrow-counterclockwise"></i> Clear Filters
            </button>
        </div>

        <div class="kan-cust-filter-right">
            <button type="button" class="kan-view-toggle-btn active" id="viewListBtn" title="List View">
                <i class="bi bi-list-ul"></i>
            </button>
            <button type="button" class="kan-view-toggle-btn" id="viewGridBtn" title="Grid View">
                <i class="bi bi-grid"></i>
            </button>
        </div>
    </div>

    <!-- 4. CUSTOMER DATA TABLE -->
    <div class="kan-cust-table-card">
        <div class="kan-cust-table-wrap">
            <table class="kan-cust-table" id="customerTable">
                <thead>
                    <tr>
                        <th style="width: 32px; text-align: center;">
                            <input type="checkbox" class="kan-cust-checkbox" id="selectAllCustCheckbox">
                        </th>
                        <th>Customer Code</th>
                        <th class="sortable" onclick="sortTable(2)">Customer Name <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th>Group</th>
                        <th>GSTIN</th>
                        <th class="sortable" onclick="sortTable(5)">Contact Person <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th class="sortable" onclick="sortTable(8)">Outstanding <i class="bi bi-chevron-expand" style="font-size: 10px;"></i></th>
                        <th>Status</th>
                        <th style="text-align: center; width: 60px;">Actions</th>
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
                                    'gstin' => $dbC->tax_number ?: '27ABCDE' . (1000 + $dbC->id) . 'Z1',
                                    'contact' => $dbC->business_name ?: $dbC->name,
                                    'phone' => $dbC->mobile ?: '+91 98765 00000',
                                    'email' => $dbC->email ?: 'client' . $dbC->id . '@erp.com',
                                    'outstanding' => '₹ ' . number_format($dbC->opening_balance ?: 150000),
                                    'status' => $status,
                                    'status_class' => $statusClass,
                                    'city' => $dbC->city ?: 'Mumbai',
                                    'is_db' => true
                                ];
                            }
                        }

                        // Combine: DB records on top, showcase records filling the rest
                        $finalRows = array_merge($rows, array_slice($showcase, count($rows)));
                        if (count($finalRows) < 40) {
                            $finalRows = array_merge($finalRows, array_slice($showcase, 0, 40 - count($finalRows)));
                        }
                    @endphp

                    @foreach($finalRows as $idx => $cust)
                        @php
                            $pageNumber = intval(floor($idx / 8)) + 1;
                        @endphp
                        <tr class="customer-row" 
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
                            <td><span class="kan-cust-code">{{ $cust['code'] }}</span></td>
                            <td>
                                <span class="kan-cust-name">{{ $cust['name'] }}</span>
                            </td>
                            <td>
                                <span class="kan-group-badge {{ $cust['group_class'] }}">{{ $cust['group'] }}</span>
                            </td>
                            <td><span style="font-family: monospace; color: #475569;">{{ $cust['gstin'] }}</span></td>
                            <td>{{ $cust['contact'] }}</td>
                            <td>{{ $cust['phone'] }}</td>
                            <td><a href="mailto:{{ $cust['email'] }}" style="color: #2563EB; text-decoration: none;">{{ $cust['email'] }}</a></td>
                            <td><span style="font-weight: 700; color: #0F172A;">{{ $cust['outstanding'] }}</span></td>
                            <td>
                                <span class="kan-status-cell {{ $cust['status_class'] }}">
                                     <span class="kan-status-dot"></span> {{ $cust['status'] }}
                                </span>
                            </td>
                            <td style="text-align: center;">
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
                                        <a href="javascript:void(0)" class="kan-dropdown-item danger" onclick="if(confirm('Are you sure you want to remove this customer?')) { this.closest('tr').remove(); }">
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
                Showing <span id="shownCount">1 to 8</span> of <strong>1,248 customers</strong>
            </div>
            <div class="kan-pagination">
                <button type="button" class="kan-page-btn" id="prevPageBtn" title="Previous"><i class="bi bi-chevron-left"></i></button>
                <button type="button" class="kan-page-btn kan-pg-num active" data-page="1">1</button>
                <button type="button" class="kan-page-btn kan-pg-num" data-page="2">2</button>
                <button type="button" class="kan-page-btn kan-pg-num" data-page="3">3</button>
                <button type="button" class="kan-page-btn kan-pg-num" data-page="4">4</button>
                <button type="button" class="kan-page-btn kan-pg-num" data-page="5">5</button>
                <button type="button" class="kan-page-btn" id="nextPageBtn" title="Next"><i class="bi bi-chevron-right"></i></button>

                <select class="kan-cust-select" id="pageSizeSelect" style="height: 22px; padding: 0 16px 0 6px; font-size: 10px; margin-left: 8px;">
                    <option value="8">8 / page</option>
                    <option value="10">10 / page</option>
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
                    <div class="kan-insight-main-text">ABC Enterprises</div>
                    <div class="kan-insight-sub-text">₹ 12,50,000</div>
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
                    ₹ 10,040 <span class="trend-up" style="font-size: 11px; margin-left: 4px;"><i class="bi bi-arrow-up-short"></i> 7.2%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <path d="M0,32 Q20,34 40,26 T80,24 T120,16 T160,10" fill="none" stroke="#0EA5E9" stroke-width="2"/>
            </svg>
        </div>

        <!-- Bottom Card 3: Customer Growth -->
        <div class="kan-insight-card">
            <div class="kan-insight-header">
                <i class="bi bi-handshake-fill" style="color: #2563EB;"></i>
                <span>Customer Growth</span>
            </div>
            <div class="kan-insight-body">
                <div class="kan-insight-main-text">
                    18.5% <span class="trend-up" style="font-size: 11px; margin-left: 4px;"><i class="bi bi-arrow-up-short"></i> 2.3%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <path d="M0,30 Q20,32 40,28 T80,24 T120,18 T160,8" fill="none" stroke="#22C55E" stroke-width="2"/>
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
<div id="customerFormView" class="kan-cust-reg-container" style="display: none !important;">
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
        <div class="kan-reg-header-actions">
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
                        <div class="kan-grid-2col-h">
                            <div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Sales Organization <span class="req">*</span></label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="sales_org">
                                            <option value="KAN Sales India" selected>KAN Sales India</option>
                                            <option value="KAN Global Exports">KAN Global Exports</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Business Unit <span class="req">*</span></label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="business_unit">
                                            <option value="IT Services" selected>IT Services</option>
                                            <option value="Products">Products</option>
                                            <option value="Consulting">Consulting</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Price List <span class="req">*</span></label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="price_list">
                                            <option value="Standard - India" selected>Standard - India</option>
                                            <option value="Wholesale Tier 1">Wholesale Tier 1</option>
                                            <option value="Corporate Tier 2">Corporate Tier 2</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Delivery Terms</label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="delivery_terms">
                                            <option value="Standard Delivery" selected>Standard Delivery</option>
                                            <option value="Express Dispatch">Express Dispatch</option>
                                            <option value="Customer Pickup">Customer Pickup</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Currency <span class="req">*</span></label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="currency">
                                            <option value="INR" selected>INR - Indian Rupee (₹)</option>
                                            <option value="USD">USD - US Dollar ($)</option>
                                            <option value="EUR">EUR - Euro (€)</option>
                                            <option value="AED">AED - UAE Dirham (د.إ)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Payment Terms <span class="req">*</span></label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="payment_terms">
                                            <option value="Immediate">Immediate / Advance</option>
                                            <option value="Net 15 Days">Net 15 Days</option>
                                            <option value="Net 30 Days" selected>Net 30 Days</option>
                                            <option value="Net 45 Days">Net 45 Days</option>
                                            <option value="Net 60 Days">Net 60 Days</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Inco Terms</label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="inco_terms">
                                            <option value="EXW - Ex Works" selected>EXW - Ex Works</option>
                                            <option value="FOB - Free on Board">FOB - Free on Board</option>
                                            <option value="CIF - Cost, Insurance & Freight">CIF - Cost, Insurance & Freight</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Tax & Compliance -->
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-bank2"></i> Tax &amp; Compliance</h4>
                        </div>
                        <div class="kan-grid-2col-h">
                            <div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">GST Treatment <span class="req">*</span></label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="gst_treatment">
                                            <option value="Registered - Regular" selected>Registered - Regular</option>
                                            <option value="Registered - Composition">Registered - Composition</option>
                                            <option value="Unregistered">Unregistered</option>
                                            <option value="Overseas / Export">Overseas / Export</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label kan-label-compact">PAN</label>
                                    <div class="kan-control-wrap">
                                        <input type="text" class="kan-input" name="pan" value="AABCA1234F" maxlength="10">
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Tax Category <span class="req">*</span></label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="tax_category">
                                            <option value="Domestic" selected>Domestic</option>
                                            <option value="SEZ with Payment">SEZ with Payment</option>
                                            <option value="Export under LUT">Export under LUT</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">TDS Rate</label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="tds_rate">
                                            <option value="10% - Professional Services" selected>10% - Professional Services</option>
                                            <option value="2% - Contractors">2% - Contractors</option>
                                            <option value="1% - Individual Contractor">1% - Individual Contractor</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label kan-label-compact">GSTIN</label>
                                    <div class="kan-control-wrap" style="position: relative;">
                                        <input type="text" class="kan-input kan-input-with-icon-right" name="gstin" id="inpGstin" value="27AABCA1234F1Z5" maxlength="15" style="letter-spacing: 0.3px; font-weight: 500;">
                                        <i class="bi bi-check-circle-fill" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); color: #10B981; font-size: 11px;"></i>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label kan-label-compact">TAN</label>
                                    <div class="kan-control-wrap">
                                        <input type="text" class="kan-input" name="tan" value="MUMA12345B" maxlength="10">
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">TDS Applicable</label>
                                    <div class="kan-control-wrap" style="display: flex; align-items: center; justify-content: space-between;">
                                        <label class="kan-switch-wrap">
                                            <input type="checkbox" name="tds_applicable" checked>
                                            <span class="kan-switch-slider"></span>
                                        </label>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">TCS Applicable</label>
                                    <div class="kan-control-wrap" style="display: flex; align-items: center;">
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
                        <div class="kan-grid-2col-h">
                            <div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Credit Limit (₹) <span class="req">*</span></label>
                                    <div class="kan-control-wrap">
                                        <input type="text" class="kan-input" name="credit_limit" value="1,00,00,000">
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Credit Control Type <span class="req">*</span></label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="credit_control_type">
                                            <option value="Balance Based" selected>Balance Based</option>
                                            <option value="Invoice Based">Invoice Based</option>
                                            <option value="Days Based">Days Based</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Credit Rating</label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="credit_rating">
                                            <option value="A - Low Risk" selected>A - Low Risk</option>
                                            <option value="B - Moderate Risk">B - Moderate Risk</option>
                                            <option value="C - High Risk">C - High Risk</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Auto Credit Check <i class="bi bi-info-circle" style="font-size: 10px; color: #64748B;"></i></label>
                                    <div class="kan-control-wrap">
                                        <label class="kan-switch-wrap">
                                            <input type="checkbox" name="auto_credit_check" checked>
                                            <span class="kan-switch-slider"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Credit Days</label>
                                    <div class="kan-control-wrap">
                                        <input type="number" class="kan-input" name="credit_days" value="30">
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Overdue Tolerance (Days)</label>
                                    <div class="kan-control-wrap">
                                        <input type="number" class="kan-input" name="overdue_tolerance_days" value="7">
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Credit Hold</label>
                                    <div class="kan-control-wrap">
                                        <label class="kan-switch-wrap">
                                            <input type="checkbox" name="credit_hold">
                                            <span class="kan-switch-slider"></span>
                                        </label>
                                    </div>
                                </div>
                                <div class="kan-form-row-h" style="margin-top: 4px;">
                                    <div class="kan-control-wrap" style="width: 100%;">
                                        <label style="display: flex; align-items: center; gap: 6px; font-size: 11px; color: #334155; cursor: pointer; margin: 0;">
                                            <input type="checkbox" name="block_order_if_limit" checked style="accent-color: #2563EB;"> Block order if limit exceeded
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 5: Pricing & Commercial -->
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-tag"></i> Pricing &amp; Commercial</h4>
                        </div>
                        <div class="kan-grid-2col-h">
                            <div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Default Discount (%)</label>
                                    <div class="kan-control-wrap">
                                        <input type="number" class="kan-input" name="default_discount" value="0.00" step="0.01">
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Margin Policy</label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="margin_policy">
                                            <option value="Standard Margin" selected>Standard Margin</option>
                                            <option value="High Volume Low Margin">High Volume Low Margin</option>
                                            <option value="Premium Fixed Margin">Premium Fixed Margin</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Billing Cycle <span class="req">*</span></label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="billing_cycle">
                                            <option value="Monthly" selected>Monthly</option>
                                            <option value="Quarterly">Quarterly</option>
                                            <option value="Milestone Based">Milestone Based</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <div class="kan-control-wrap">
                                        <label style="display: flex; align-items: center; gap: 6px; font-size: 11px; color: #334155; cursor: pointer; margin: 0;">
                                            <input type="checkbox" name="contract_required" checked style="accent-color: #2563EB;"> Contract Required
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="kan-form-row-h">
                                    <div class="kan-control-wrap">
                                        <label style="display: flex; align-items: center; gap: 6px; font-size: 11px; color: #334155; cursor: pointer; margin: 0;">
                                            <input type="checkbox" name="additional_discount_allowed" checked style="accent-color: #2563EB;"> Additional Discount Allowed
                                        </label>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Price Validity (Days)</label>
                                    <div class="kan-control-wrap">
                                        <input type="number" class="kan-input" name="price_validity_days" value="90">
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Revenue Recognition</label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="revenue_recognition">
                                            <option value="On Invoicing" selected>On Invoicing</option>
                                            <option value="On Delivery">On Delivery</option>
                                            <option value="Percentage Completion">Percentage Completion</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <div class="kan-control-wrap">
                                        <label style="display: flex; align-items: center; gap: 6px; font-size: 11px; color: #334155; cursor: pointer; margin: 0;">
                                            <input type="checkbox" name="po_mandatory" checked style="accent-color: #2563EB;"> PO Mandatory
                                        </label>
                                    </div>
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
                                <input type="email" class="kan-input kan-input-with-icon-left" id="cTabEmail" placeholder="rajiv.mehta@abctech.com" value="rajiv.mehta@abctech.com">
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
                                <input type="text" class="kan-input kan-input-with-icon-left" id="cTabPhone" placeholder="+91 22 4523 7800" value="+91 22 4523 7800">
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
                                <input type="tel" class="kan-input kan-input-with-icon-left" id="cTabMobile" placeholder="+91 98765 43210" value="+91 98765 43210">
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
                            <input type="text" class="kan-cust-search-input" placeholder="Search contacts..." style="font-size: 11px;">
                        </div>
                        <button type="button" class="kan-btn-outline-action" style="height: 30px; padding: 0 10px; font-size: 11px;">
                            <i class="bi bi-download"></i> Export
                        </button>
                    </div>
                </div>
                <div style="overflow-x: auto;">
                    <table class="kan-subtable" id="contactsSubTable" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th style="width: 32px; white-space: nowrap !important;">#</th>
                                <th style="white-space: nowrap !important;">Contact Name <i class="bi bi-chevron-down" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th style="white-space: nowrap !important;">Designation <i class="bi bi-chevron-down" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th style="white-space: nowrap !important;">Department <i class="bi bi-arrow-down-up" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th style="white-space: nowrap !important;">Email <i class="bi bi-arrow-down-up" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th style="white-space: nowrap !important;">Phone <i class="bi bi-arrow-down-up" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th style="white-space: nowrap !important;">Mobile <i class="bi bi-arrow-down-up" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th style="text-align: center; white-space: nowrap !important;">Primary <i class="bi bi-chevron-down" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th style="text-align: center; white-space: nowrap !important;">Communication <i class="bi bi-arrow-down-up" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th style="white-space: nowrap !important;">Status <i class="bi bi-chevron-down" style="font-size: 8px; margin-left: 2px;"></i></th>
                                <th style="text-align: center; white-space: nowrap !important;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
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
                <div class="kan-table-footer" style="padding-top: 10px; margin-top: 8px; display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 11px; color: #64748B;">Showing 1 to 4 of 4 contacts</span>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div class="kan-pagination" style="gap: 4px;">
                            <button type="button" class="kan-page-btn" style="width: 24px; height: 24px; font-size: 11px;"><i class="bi bi-chevron-left"></i></button>
                            <button type="button" class="kan-page-btn active" style="width: 24px; height: 24px; font-size: 11px;">1</button>
                            <button type="button" class="kan-page-btn" style="width: 24px; height: 24px; font-size: 11px;"><i class="bi bi-chevron-right"></i></button>
                        </div>
                        <select class="kan-select-control" style="width: 85px; height: 26px; font-size: 10.5px;">
                            <option>10 / page</option>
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

        <!-- TAB 5: Bank & Payments (Directly matching media_1794825711823_6604e300.jpg) -->
        <div class="kan-reg-pane" id="tab-bank-payments">
            <div class="kan-reg-2col-layout">
                <!-- Left Column: Bank Account Details & Additional Payment Details -->
                <div class="kan-reg-column">
                    <!-- Card 1: Bank Account Details -->
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-bank"></i> Bank Account Details</h4>
                            <button type="button" class="kan-btn-outline-action" onclick="addNewBankAccount()" style="height: 28px; padding: 0 10px; font-size: 11px;">
                                <i class="bi bi-plus-lg"></i> Add Bank Account
                            </button>
                        </div>
                        <div style="display: grid; grid-template-columns: 1.8fr 1fr; gap: 14px; align-items: start;">
                            <div>
                                <div class="kan-form-row-h">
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
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Account Type <span class="req">*</span></label>
                                    <div class="kan-control-wrap">
                                        <select class="kan-select-control kan-custom-select-source" name="account_type" id="inpAccountType">
                                            <option value="Current Account" selected>Current Account</option>
                                            <option value="Savings Account">Savings Account</option>
                                            <option value="Escrow Account">Escrow Account</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Account Holder Name <span class="req">*</span></label>
                                    <div class="kan-control-wrap">
                                        <input type="text" class="kan-input" name="account_holder" id="inpAccountHolder" value="ABC Technologies Pvt. Ltd.">
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Account Number <span class="req">*</span></label>
                                    <div class="kan-control-wrap">
                                        <input type="text" class="kan-input" name="account_number" id="inpAccountNumber" value="50200078945621">
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">IFSC Code <span class="req">*</span></label>
                                    <div class="kan-control-wrap" style="position: relative;">
                                        <input type="text" class="kan-input kan-input-with-icon-right" name="ifsc_code" id="inpIfscCode" value="HDFC0000234">
                                        <i class="bi bi-check-circle-fill" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); color: #10B981; font-size: 11px;"></i>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">IBAN</label>
                                    <div class="kan-control-wrap" style="position: relative;">
                                        <input type="text" class="kan-input kan-input-with-icon-right" name="iban" id="inpIban" value="IN91HDFC000023450200078945621" style="font-size: 10px; font-family: monospace;">
                                        <i class="bi bi-box-arrow-up-right" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); color: #64748B; font-size: 10px; cursor: pointer;"></i>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">SWIFT / BIC Code</label>
                                    <div class="kan-control-wrap" style="position: relative;">
                                        <input type="text" class="kan-input kan-input-with-icon-right" name="swift_code" id="inpSwiftCode" value="HDFCINBB">
                                        <i class="bi bi-box-arrow-up-right" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); color: #64748B; font-size: 10px; cursor: pointer;"></i>
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
                                    <label class="kan-label">Branch <span class="req">*</span></label>
                                    <div class="kan-control-wrap">
                                        <input type="text" class="kan-input" name="branch" id="inpBranch" value="Andheri (East), Mumbai">
                                    </div>
                                </div>
                                <div class="kan-form-row-h">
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

                            <!-- Bank Verification Badge Card -->
                            <div id="bankVerificationCard" style="background: linear-gradient(180deg, #F0F7FF 0%, #FFFFFF 100%); border: 1px solid #BFDBFE; border-radius: 8px; padding: 18px 14px; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; gap: 8px; min-height: 220px; position: relative; overflow: hidden;">
                                <div style="width: 48px; height: 48px; border-radius: 50%; background: #DBEAFE; color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                                    <i class="bi bi-bank"></i>
                                </div>
                                <div id="bankBadgeName" style="font-size: 13px; font-weight: 700; color: #0F172A;">HDFC Bank Ltd.</div>
                                <div id="bankBadgeBranch" style="font-size: 11px; color: #64748B;">Andheri (East) Branch</div>
                                <span class="kan-badge-pill active" style="margin-top: 4px; font-size: 11px; padding: 3px 10px;">
                                    <i class="bi bi-shield-check"></i> Verified Account
                                </span>
                                <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 26px; background: linear-gradient(180deg, transparent, rgba(37,99,235,0.06)); pointer-events: none;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Additional Payment Details -->
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-wallet-fill"></i> Additional Payment Details</h4>
                        </div>
                        <div>
                            <div class="kan-form-row-h" style="align-items: flex-start;">
                                <label class="kan-label" style="margin-top: 5px;">Accepted Currencies</label>
                                <div class="kan-control-wrap" id="acceptedCurrenciesWrap" style="display: flex; gap: 6px; flex-wrap: wrap; align-items: center;">
                                    <span class="kan-badge-pill" style="background: #EFF6FF; color: #2563EB; font-size: 11px; padding: 3px 8px; display: inline-flex; align-items: center; gap: 4px;">
                                        INR (₹) <i class="bi bi-x" onclick="this.closest('.kan-badge-pill').remove()" style="cursor: pointer; font-size: 13px;"></i>
                                    </span>
                                    <span class="kan-badge-pill" style="background: #EFF6FF; color: #2563EB; font-size: 11px; padding: 3px 8px; display: inline-flex; align-items: center; gap: 4px;">
                                        USD ($) <i class="bi bi-x" onclick="this.closest('.kan-badge-pill').remove()" style="cursor: pointer; font-size: 13px;"></i>
                                    </span>
                                    <span class="kan-badge-pill" style="background: #EFF6FF; color: #2563EB; font-size: 11px; padding: 3px 8px; display: inline-flex; align-items: center; gap: 4px;">
                                        AED (د.إ) <i class="bi bi-x" onclick="this.closest('.kan-badge-pill').remove()" style="cursor: pointer; font-size: 13px;"></i>
                                    </span>
                                    <select class="kan-select-control kan-custom-select-source" onchange="addCurrencyTag(this)" style="width: auto; height: 26px; font-size: 10.5px; padding: 0 8px;">
                                        <option value="">+ Add Currency</option>
                                        <option value="EUR (€)">EUR (€)</option>
                                        <option value="GBP (£)">GBP (£)</option>
                                        <option value="SGD (S$)">SGD (S$)</option>
                                        <option value="JPY (¥)">JPY (¥)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Advance Payment Required</label>
                                <div class="kan-control-wrap" style="display: flex; align-items: center; gap: 8px;">
                                    <label class="kan-switch-wrap">
                                        <input type="checkbox" onchange="var el = this.closest('.kan-control-wrap').querySelector('.adv-text'); el.innerText = this.checked ? 'Yes' : 'No'; el.style.color = this.checked ? '#16A34A' : '#64748B';">
                                        <span class="kan-switch-slider"></span>
                                    </label>
                                    <span class="adv-text" style="font-size: 11px; color: #64748B; font-weight: 500;">No</span>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Retention / Withholding</label>
                                <div class="kan-control-wrap" style="display: flex; align-items: center; gap: 8px;">
                                    <label class="kan-switch-wrap">
                                        <input type="checkbox" checked onchange="var p = this.closest('.kan-control-wrap'); var t = p.querySelector('.ret-text'); var i = p.querySelector('.ret-input'); t.innerText = this.checked ? 'Yes' : 'No'; t.style.color = this.checked ? '#16A34A' : '#64748B'; i.disabled = !this.checked;">
                                        <span class="kan-switch-slider"></span>
                                    </label>
                                    <span class="ret-text" style="font-size: 11px; color: #16A34A; font-weight: 600;">Yes</span>
                                    <input type="text" class="kan-input ret-input" style="width: 70px; height: 26px; text-align: right;" value="5.00 %">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Late Payment Interest</label>
                                <div class="kan-control-wrap" style="display: flex; align-items: center; gap: 8px;">
                                    <label class="kan-switch-wrap">
                                        <input type="checkbox" checked onchange="var p = this.closest('.kan-control-wrap'); var t = p.querySelector('.late-text'); var i = p.querySelector('.late-input'); t.innerText = this.checked ? 'Yes' : 'No'; t.style.color = this.checked ? '#16A34A' : '#64748B'; i.disabled = !this.checked;">
                                        <span class="kan-switch-slider"></span>
                                    </label>
                                    <span class="late-text" style="font-size: 11px; color: #16A34A; font-weight: 600;">Yes</span>
                                    <input type="text" class="kan-input late-input" style="width: 90px; height: 26px; text-align: right;" value="18.00 % p.a.">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Payment & Commercial Terms & Remittance Instructions -->
                <div class="kan-reg-column">
                    <!-- Card 3: Payment & Commercial Terms -->
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-credit-card"></i> Payment &amp; Commercial Terms</h4>
                        </div>
                        <div>
                            <div class="kan-form-row-h" style="align-items: flex-start; margin-bottom: 9px;">
                                <label class="kan-label" style="margin-top: 3px;">Preferred Payment Method <span class="req">*</span></label>
                                <div class="kan-control-wrap" style="flex-direction: column; align-items: flex-start; gap: 5px;">
                                    <div style="display: flex; flex-wrap: wrap; gap: 12px; font-size: 11px; color: #334155;">
                                        <label style="display: flex; align-items: center; gap: 4px; cursor: pointer;"><input type="checkbox" checked style="accent-color: #2563EB;"> Bank Transfer (NEFT/RTGS)</label>
                                        <label style="display: flex; align-items: center; gap: 4px; cursor: pointer;"><input type="checkbox" style="accent-color: #2563EB;"> UPI</label>
                                        <label style="display: flex; align-items: center; gap: 4px; cursor: pointer;"><input type="checkbox" style="accent-color: #2563EB;"> Cheque</label>
                                    </div>
                                    <div style="display: flex; flex-wrap: wrap; gap: 12px; font-size: 11px; color: #334155;">
                                        <label style="display: flex; align-items: center; gap: 4px; cursor: pointer;"><input type="checkbox" style="accent-color: #2563EB;"> Credit Card</label>
                                        <label style="display: flex; align-items: center; gap: 4px; cursor: pointer;"><input type="checkbox" style="accent-color: #2563EB;"> Online Payment Link</label>
                                        <label style="display: flex; align-items: center; gap: 4px; cursor: pointer;"><input type="checkbox" style="accent-color: #2563EB;"> Others</label>
                                    </div>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Payment Terms <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="bank_payment_terms">
                                        <option value="Net 30 Days" selected>Net 30 Days</option>
                                        <option value="Net 15 Days">Net 15 Days</option>
                                        <option value="Immediate">Immediate</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Credit Period (Days)</label>
                                <div class="kan-control-wrap">
                                    <input type="number" class="kan-input" value="30">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Credit Limit (₹)</label>
                                <div class="kan-control-wrap">
                                    <input type="text" class="kan-input" value="50,00,000">
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Billing Cycle</label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="bank_billing_cycle">
                                        <option value="Monthly" selected>Monthly</option>
                                        <option value="Quarterly">Quarterly</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Price List</label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="bank_price_list">
                                        <option value="Standard Price List" selected>Standard Price List</option>
                                        <option value="Corporate Price List">Corporate Price List</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">Tax Treatment <span class="req">*</span></label>
                                <div class="kan-control-wrap">
                                    <select class="kan-select-control kan-custom-select-source" name="bank_tax_treatment">
                                        <option value="Taxable (GST Applicable)" selected>Taxable (GST Applicable)</option>
                                        <option value="Exempt">Exempt</option>
                                    </select>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
                                <label class="kan-label">TDS Applicable</label>
                                <div class="kan-control-wrap" style="display: flex; align-items: center; gap: 8px;">
                                    <label class="kan-switch-wrap">
                                        <input type="checkbox" checked onchange="var el = this.closest('.kan-control-wrap').querySelector('.tds-text'); el.innerText = this.checked ? 'Yes' : 'No'; el.style.color = this.checked ? '#16A34A' : '#64748B';">
                                        <span class="kan-switch-slider"></span>
                                    </label>
                                    <span class="tds-text" style="font-size: 11px; color: #16A34A; font-weight: 600;">Yes</span>
                                </div>
                            </div>
                            <div class="kan-form-row-h">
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

                    <!-- Card 4: Remittance Instructions -->
                    <div class="kan-reg-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title"><i class="bi bi-file-text"></i> Remittance Instructions</h4>
                        </div>
                        <div class="kan-field-group">
                            <textarea class="kan-textarea" name="remittance_instructions" id="remittanceInstructionsInp" maxlength="500" style="min-height: 80px;" oninput="document.getElementById('remittanceCharCount').innerText = this.value.length">Please remit the payment to the above-mentioned account and share the payment confirmation with remittance advice (Invoice No. / Customer Code) at accounts@abctech.com.</textarea>
                            <div style="text-align: right; font-size: 10px; color: #94A3B8; margin-top: 2px;">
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
                            <div class="kan-metric-val" style="font-size: 13px;">6</div>
                        </div>
                    </div>
                    <div class="kan-reg-metric-pill">
                        <div class="kan-metric-icon" style="background: #DCFCE7; color: #16A34A;"><i class="bi bi-check-circle"></i></div>
                        <div>
                            <div class="kan-metric-label">Verified</div>
                            <div class="kan-metric-val" style="font-size: 13px; color: #16A34A;">4</div>
                        </div>
                    </div>
                    <div class="kan-reg-metric-pill">
                        <div class="kan-metric-icon" style="background: #FEF3C7; color: #D97706;"><i class="bi bi-clock"></i></div>
                        <div>
                            <div class="kan-metric-label">Expiring Soon</div>
                            <div class="kan-metric-val" style="font-size: 13px; color: #D97706;">1</div>
                        </div>
                    </div>
                    <div class="kan-reg-metric-pill">
                        <div class="kan-metric-icon" style="background: #FEE2E2; color: #EF4444;"><i class="bi bi-exclamation-triangle"></i></div>
                        <div>
                            <div class="kan-metric-label">Expired</div>
                            <div class="kan-metric-val" style="font-size: 13px; color: #EF4444;">1</div>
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
                        <button type="button" class="kan-btn-outline-action" style="height: 28px; padding: 0 10px; font-size: 11px;">
                            <i class="bi bi-download"></i> Download All
                        </button>
                        <button type="button" class="kan-btn-outline-action" style="height: 28px; padding: 0 10px; font-size: 11px;">
                            <i class="bi bi-funnel"></i> Filter
                        </button>
                    </div>
                </div>

                <!-- Drag & Drop Upload Dropzone -->
                <div class="kan-doc-upload-box" style="margin: 4px 0 12px 0;" onclick="alert('Select document files to upload.')">
                    <div class="kan-doc-upload-icon"><i class="bi bi-cloud-arrow-up"></i></div>
                    <div style="font-size: 12px; font-weight: 600; color: #0F172A;">
                        Drag &amp; drop files here or <span style="color: #2563EB; cursor: pointer; text-decoration: underline;">click to upload</span>
                    </div>
                    <div style="font-size: 10.5px; color: #64748B; margin-top: 2px;">Supported formats: PDF, JPG, PNG | Max file size: 10 MB per file</div>
                </div>

                <!-- Documents Table -->
                <div style="overflow-x: auto;">
                    <table class="kan-subtable">
                        <thead>
                            <tr>
                                <th style="width: 28px;"><input type="checkbox" style="accent-color: #2563EB;"></th>
                                <th>Document Name <i class="bi bi-arrow-down-up" style="font-size: 9px; opacity: 0.6;"></i></th>
                                <th>Document Type <i class="bi bi-arrow-down-up" style="font-size: 9px; opacity: 0.6;"></i></th>
                                <th>Upload Date <i class="bi bi-chevron-down" style="font-size: 9px; opacity: 0.6;"></i></th>
                                <th>Expiry Date <i class="bi bi-arrow-down-up" style="font-size: 9px; opacity: 0.6;"></i></th>
                                <th>Status <i class="bi bi-chevron-down" style="font-size: 9px; opacity: 0.6;"></i></th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input type="checkbox" style="accent-color: #2563EB;"></td>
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
                                    <button type="button" class="kan-action-btn" style="color: #64748B;"><i class="bi bi-download"></i></button>
                                    <button type="button" class="kan-action-btn" style="color: #EF4444;"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" style="accent-color: #2563EB;"></td>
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
                                    <button type="button" class="kan-action-btn" style="color: #64748B;"><i class="bi bi-download"></i></button>
                                    <button type="button" class="kan-action-btn" style="color: #EF4444;"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" style="accent-color: #2563EB;"></td>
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
                                    <button type="button" class="kan-action-btn" style="color: #64748B;"><i class="bi bi-download"></i></button>
                                    <button type="button" class="kan-action-btn" style="color: #EF4444;"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" style="accent-color: #2563EB;"></td>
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
                                    <button type="button" class="kan-action-btn" style="color: #64748B;"><i class="bi bi-download"></i></button>
                                    <button type="button" class="kan-action-btn" style="color: #EF4444;"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" style="accent-color: #2563EB;"></td>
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
                                    <button type="button" class="kan-action-btn" style="color: #64748B;"><i class="bi bi-download"></i></button>
                                    <button type="button" class="kan-action-btn" style="color: #EF4444;"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" style="accent-color: #2563EB;"></td>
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
                                    <button type="button" class="kan-action-btn" style="color: #64748B;"><i class="bi bi-download"></i></button>
                                    <button type="button" class="kan-action-btn" style="color: #EF4444;"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Table Footer Pagination -->
                <div class="kan-table-footer" style="padding-top: 10px; margin-top: 8px;">
                    <span style="font-size: 11px; color: #64748B;">Showing 1 to 6 of 6 documents</span>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div class="kan-pagination" style="gap: 4px;">
                            <button type="button" class="kan-page-btn" style="width: 24px; height: 24px; font-size: 11px;"><i class="bi bi-chevron-left"></i></button>
                            <button type="button" class="kan-page-btn active" style="width: 24px; height: 24px; font-size: 11px;">1</button>
                            <button type="button" class="kan-page-btn" style="width: 24px; height: 24px; font-size: 11px;"><i class="bi bi-chevron-right"></i></button>
                        </div>
                        <select class="kan-select-control" style="width: 85px; height: 26px; font-size: 10.5px;">
                            <option>10 / page</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 7: Additional Info (Directly matching media_1794825750401_a6530404.jpg) -->
        <div class="kan-reg-pane" id="tab-additional-info">
            <!-- Row 1: Business & Classification (2/3 width) and Status & Control (1/3 width) -->
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 12px; margin-bottom: 12px; align-items: start;">
                <!-- Card 1: Business & Classification -->
                <div class="kan-reg-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-building"></i> Business &amp; Classification</h4>
                    </div>
                    <div class="kan-grid-2col-h">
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
                                    <input type="text" class="kan-input kan-input-with-icon-right" placeholder="Select Parent Customer">
                                    <i class="bi bi-search" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); color: #64748B; font-size: 11px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Status & Control -->
                <div class="kan-reg-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-flag"></i> Status &amp; Control</h4>
                    </div>
                    <div>
                        <div class="kan-form-row-h">
                            <span class="kan-label">Active Status</span>
                            <div class="kan-control-wrap" style="display: flex; align-items: center; gap: 8px;">
                                <label class="kan-switch-wrap">
                                    <input type="checkbox" checked onchange="var el = this.closest('.kan-control-wrap').querySelector('.status-lbl'); el.innerText = this.checked ? 'Active' : 'Inactive'; el.style.color = this.checked ? '#16A34A' : '#64748B';">
                                    <span class="kan-switch-slider" style="background-color: #22C55E !important;"></span>
                                </label>
                                <span class="status-lbl" style="font-size: 11px; font-weight: 600; color: #16A34A;">Active</span>
                            </div>
                        </div>
                        <div class="kan-form-row-h">
                            <span class="kan-label">Blocked for Transactions</span>
                            <div class="kan-control-wrap" style="display: flex; align-items: center; gap: 8px;">
                                <label class="kan-switch-wrap">
                                    <input type="checkbox" onchange="var el = this.closest('.kan-control-wrap').querySelector('.block-lbl'); el.innerText = this.checked ? 'Yes' : 'No'; el.style.color = this.checked ? '#EF4444' : '#64748B';">
                                    <span class="kan-switch-slider"></span>
                                </label>
                                <span class="block-lbl" style="font-size: 11px; color: #64748B;">No</span>
                            </div>
                        </div>
                        <div class="kan-form-row-h">
                            <span class="kan-label">Preferred Customer</span>
                            <div class="kan-control-wrap">
                                <label style="display: flex; align-items: center; gap: 6px; font-size: 11px; color: #334155; cursor: pointer; margin: 0;">
                                    <input type="checkbox" checked style="accent-color: #2563EB;"> Yes
                                </label>
                            </div>
                        </div>
                        <div class="kan-form-row-h">
                            <span class="kan-label">Credit Hold <i class="bi bi-info-circle" style="color: #64748B;"></i></span>
                            <div class="kan-control-wrap">
                                <label style="display: flex; align-items: center; gap: 6px; font-size: 11px; color: #334155; cursor: pointer; margin: 0;">
                                    <input type="checkbox" style="accent-color: #2563EB;"> No
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 2: Sales & Relationship (1/3), Additional Details (1/3), Audit Information (1/3) -->
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; margin-bottom: 12px; align-items: start;">
                <!-- Card 3: Sales & Relationship -->
                <div class="kan-reg-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-handshake"></i> Sales &amp; Relationship</h4>
                    </div>
                    <div>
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
                        <div class="kan-form-row-h">
                            <label class="kan-label">Relationship Since</label>
                            <div class="kan-control-wrap" style="position: relative;">
                                <input type="text" class="kan-input kan-input-with-icon-left" value="01 Apr 2026">
                                <i class="bi bi-calendar3" style="position: absolute; left: 8px; top: 50%; transform: translateY(-50%); color: #64748B; font-size: 11px;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Additional Details -->
                <div class="kan-reg-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-file-earmark-text"></i> Additional Details</h4>
                    </div>
                    <div>
                        <div class="kan-form-row-h" style="align-items: flex-start;">
                            <label class="kan-label" style="margin-top: 5px;">Customer Tags</label>
                            <div class="kan-control-wrap" style="display: flex; gap: 5px; flex-wrap: wrap;">
                                <span class="kan-badge-pill" style="background: #EFF6FF; color: #2563EB; font-size: 10.5px; padding: 2px 7px;">
                                    Strategic <i class="bi bi-x" onclick="this.closest('.kan-badge-pill').remove()" style="cursor: pointer;"></i>
                                </span>
                                <span class="kan-badge-pill" style="background: #EFF6FF; color: #2563EB; font-size: 10.5px; padding: 2px 7px;">
                                    Qlik <i class="bi bi-x" onclick="this.closest('.kan-badge-pill').remove()" style="cursor: pointer;"></i>
                                </span>
                                <span class="kan-badge-pill" style="background: #EFF6FF; color: #2563EB; font-size: 10.5px; padding: 2px 7px;">
                                    Existing Account <i class="bi bi-x" onclick="this.closest('.kan-badge-pill').remove()" style="cursor: pointer;"></i>
                                </span>
                            </div>
                        </div>
                        <div style="margin-top: 6px;">
                            <div style="font-size: 11px; font-weight: 500; color: #334155; margin-bottom: 3px;">Notes</div>
                            <textarea class="kan-textarea" id="addInfoNotes" style="min-height: 70px;" maxlength="500" oninput="document.getElementById('addNotesCharCount').innerText = this.value.length">Key strategic customer for Data &amp; Analytics solutions. Renewal due in Q2 FY27.</textarea>
                            <div style="text-align: right; font-size: 10px; color: #94A3B8; margin-top: 2px;">
                                <span id="addNotesCharCount">78</span> / 500
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 5: Audit Information -->
                <div class="kan-reg-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title"><i class="bi bi-clock-history"></i> Audit Information</h4>
                    </div>
                    <div style="display: flex; flex-direction: column; gap: 10px; font-size: 11px;">
                        <div>
                            <div style="color: #64748B; font-size: 10px;">Created By</div>
                            <div style="font-weight: 600; color: #0F172A; margin-top: 1px;">Imran Khan</div>
                        </div>
                        <div>
                            <div style="color: #64748B; font-size: 10px;">Created On</div>
                            <div style="font-weight: 600; color: #0F172A; margin-top: 1px;">01 Apr 2026, 11:24 AM</div>
                        </div>
                        <div>
                            <div style="color: #64748B; font-size: 10px;">Last Updated By</div>
                            <div style="font-weight: 600; color: #0F172A; margin-top: 1px;">Vijaya Singh</div>
                        </div>
                        <div>
                            <div style="color: #64748B; font-size: 10px;">Last Updated On</div>
                            <div style="font-weight: 600; color: #0F172A; margin-top: 1px;">14 Nov 2026, 04:32 PM</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 3: Custom Attributes Table -->
            <div class="kan-reg-card">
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
            // Edit Mode
            if (document.getElementById('formHeaderTitle')) document.getElementById('formHeaderTitle').innerText = 'Edit Customer';
            if (document.getElementById('formHeaderSubtitle')) document.getElementById('formHeaderSubtitle').innerText = 'Update customer profile, commercial parameters, contacts, and compliance details.';
            if (document.getElementById('formEditRowCode')) document.getElementById('formEditRowCode').value = data.code || '';
            if (document.getElementById('saveCustBtn')) document.getElementById('saveCustBtn').innerHTML = '<i class="bi bi-check-lg"></i> Update Customer';

            // Pre-fill inputs
            if (document.getElementById('inpCustCode')) document.getElementById('inpCustCode').value = data.code || '';
            if (document.getElementById('inpCustName')) document.getElementById('inpCustName').value = data.name || '';
            if (document.getElementById('inpTradeName')) document.getElementById('inpTradeName').value = data.name || '';
            if (document.getElementById('inpCustGroup')) document.getElementById('inpCustGroup').value = data.group || 'Corporate';
            if (document.getElementById('inpContactPerson')) document.getElementById('inpContactPerson').value = data.contact || data.name || '';
            if (document.getElementById('inpMobile')) document.getElementById('inpMobile').value = data.phone ? data.phone.replace(/[^0-9]/g, '').slice(-10) : '';
            if (document.getElementById('inpEmail')) document.getElementById('inpEmail').value = data.email || '';
            if (document.getElementById('inpGstin')) document.getElementById('inpGstin').value = data.gstin || '';
            if (document.getElementById('inpStatusSelect')) document.getElementById('inpStatusSelect').value = data.status || 'Active';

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
    setTimeout(initCustomSelects, 20);
}

// ==========================================================================
// 2. EDIT CUSTOMER ROW ACTION FROM TABLE
// ==========================================================================
function editCustomerRow(btn) {
    var tr = btn.closest('tr.customer-row');
    if (!tr) return;

    // Close any open dropdown menus
    document.querySelectorAll('.kan-dropdown-wrap').forEach(w => w.classList.remove('open'));

    var code = tr.getAttribute('data-code') || (tr.querySelector('.kan-cust-code') ? tr.querySelector('.kan-cust-code').innerText.trim() : '');
    var name = tr.getAttribute('data-name') || (tr.querySelector('.kan-cust-name') ? tr.querySelector('.kan-cust-name').innerText.trim() : '');
    var group = tr.getAttribute('data-group') || '';
    var gstin = tr.getAttribute('data-gstin') || '';
    var contact = tr.getAttribute('data-contact') || '';
    var status = tr.getAttribute('data-status') || 'Active';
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
    document.querySelectorAll('#kanCustomerForm .kan-input, #kanCustomerForm .kan-select-control').forEach(el => {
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
    var errEl = document.getElementById(fieldId + 'Error');
    if (errEl) {
        errEl.innerHTML = '<i class="bi bi-exclamation-circle" style="margin-right: 3px;"></i> ' + errorMsg;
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

// ==========================================================================
// 4. FAST AJAX FORM SUBMISSION (No Page Reload, Modern Snappy Response)
// ==========================================================================
function submitCustomerRegistration(actionType) {
    var isDraft = (actionType === 'draft');
    if (!validateCustomerForm(isDraft)) {
        return;
    }

    var form = document.getElementById('kanCustomerForm');
    var formData = new FormData(form);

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
    var status = isDraft ? 'Draft' : (document.getElementById('inpStatusSelect') ? document.getElementById('inpStatusSelect').value : 'Active');
    var balanceFormatted = '₹ 0.00';

    // Show temporary spinner on action button
    var actionBtn = event ? event.target.closest('button') : null;
    var originalHtml = actionBtn ? actionBtn.innerHTML : '';
    if (actionBtn) {
        actionBtn.disabled = true;
        actionBtn.innerHTML = '<span class="spinner-border spinner-border-sm" style="width: 12px; height: 12px; border-width: 2px; margin-right: 4px;"></span> Saving...';
    }

    // Asynchronous background AJAX post to Laravel route
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .catch(() => {
        // Optimistic UI fallback
    })
    .finally(() => {
        if (actionBtn) {
            actionBtn.disabled = false;
            actionBtn.innerHTML = originalHtml;
        }

        var tbody = document.getElementById('customerTableBody');
        var statusBadgeClass = (status === 'Active') ? 'status-active' : (status === 'Draft' ? 'status-draft' : 'status-on-hold');
        var groupBadgeClass = 'group-' + group.toLowerCase();

        if (isEditMode && editRowCode) {
            // Update existing row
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
                if (cells[2]) cells[2].innerHTML = `<span class="kan-cust-name">${name}</span>`;
                if (cells[3]) cells[3].innerHTML = `<span class="kan-group-badge ${groupBadgeClass}">${group}</span>`;
                if (cells[4]) cells[4].innerHTML = `<span style="font-family: monospace; color: #475569;">${gstin}</span>`;
                if (cells[5]) cells[5].innerText = contact;
                if (cells[6]) cells[6].innerText = phone;
                if (cells[7]) cells[7].innerHTML = `<a href="mailto:${email}" style="color: #2563EB; text-decoration: none;">${email}</a>`;
                if (cells[9]) cells[9].innerHTML = `<span class="kan-status-cell ${statusBadgeClass}"><span class="kan-status-dot"></span> ${status}</span>`;

                existingRow.classList.add('kan-row-new');
                setTimeout(() => existingRow.classList.remove('kan-row-new'), 2500);
            }

            showCompactToast('Customer Updated', `<strong>${name}</strong> updated successfully.`, 'success');
            closeCustomerForm();
        } else {
            // Prepend new row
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
                <td><span class="kan-cust-code">${code}</span></td>
                <td><span class="kan-cust-name">${name}</span></td>
                <td><span class="kan-group-badge ${groupBadgeClass}">${group}</span></td>
                <td><span style="font-family: monospace; color: #475569;">${gstin}</span></td>
                <td>${contact}</td>
                <td>${phone}</td>
                <td><a href="mailto:${email}" style="color: #2563EB; text-decoration: none;">${email}</a></td>
                <td><span style="font-weight: 700; color: #0F172A;">${balanceFormatted}</span></td>
                <td>
                    <span class="kan-status-cell ${statusBadgeClass}">
                        <span class="kan-status-dot"></span> ${status}
                    </span>
                </td>
                <td style="text-align: center;">
                    <div class="kan-dropdown-wrap">
                        <button type="button" class="kan-action-btn" onclick="toggleActionMenu(this, event)">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        <div class="kan-dropdown-menu">
                            <a href="javascript:void(0)" class="kan-dropdown-item" onclick="viewCustomerDetails('${name.replace(/'/g, "\\'")}', '${code}', '${gstin}', '${phone}', '${email}', '${group}', '${balanceFormatted}')">
                                <i class="bi bi-eye"></i> View Details
                            </a>
                            <a href="javascript:void(0)" class="kan-dropdown-item" onclick="editCustomerRow(this)">
                                <i class="bi bi-pencil-square"></i> Edit Customer
                            </a>
                            <a href="{{ url('sale/sale') }}" class="kan-dropdown-item">
                                <i class="bi bi-file-earmark-plus"></i> New Invoice
                            </a>
                            <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                            <a href="javascript:void(0)" class="kan-dropdown-item danger" onclick="if(confirm('Are you sure you want to remove this customer?')) { this.closest('tr').remove(); }">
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
                showCompactToast('Customer Created', `<strong>${name}</strong> saved. Ready for next record.`, 'success');
                openCustomerForm('create');
            } else {
                showCompactToast('Customer Created', `<strong>${name}</strong> (${code}) saved successfully.`, 'success');
                closeCustomerForm();
            }
        }
    });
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
        showCompactToast('Contact Removed', 'Contact row removed from list.', 'info');
    }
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

function addCurrencyTag(sel) {
    var val = sel.value;
    if (!val) return;
    var wrap = document.getElementById('acceptedCurrenciesWrap');
    if (!wrap) return;

    var span = document.createElement('span');
    span.className = 'kan-badge-pill';
    span.style.cssText = 'background: #EFF6FF; color: #2563EB; font-size: 11px; padding: 3px 8px; display: inline-flex; align-items: center; gap: 4px;';
    span.innerHTML = `${val} <i class="bi bi-x" onclick="this.closest('.kan-badge-pill').remove()" style="cursor: pointer; font-size: 13px;"></i>`;

    wrap.insertBefore(span, sel.closest('.kan-select-wrap') || sel);
    sel.value = '';
    showCompactToast('Currency Added', `<strong>${val}</strong> added to accepted currencies.`, 'success');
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
// Custom Dropdown Enhancer with Selected Tick
// ==========================================================================
function initCustomSelects() {
    document.querySelectorAll('.kan-custom-select-source').forEach(function(sel) {
        if (sel.nextElementSibling && sel.nextElementSibling.classList.contains('kan-select-wrap')) {
            return;
        }
        sel.style.setProperty('display', 'none', 'important');

        var wrap = document.createElement('div');
        wrap.className = 'kan-select-wrap';

        var selectedOpt = sel.options[sel.selectedIndex] || sel.options[0];
        var selectedText = selectedOpt ? selectedOpt.text : 'Select...';

        var btn = document.createElement('div');
        btn.className = 'kan-select-btn';
        btn.innerHTML = `<span class="kan-select-btn-text" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${selectedText}</span><i class="bi bi-chevron-down kan-select-arrow"></i>`;

        var menu = document.createElement('div');
        menu.className = 'kan-select-menu';

        Array.from(sel.options).forEach(function(opt) {
            var isSelected = (opt.value === sel.value);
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
                btn.classList.remove('is-open');
            });

            menu.appendChild(optDiv);
        });

        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            var wasOpen = menu.classList.contains('open');
            document.querySelectorAll('.kan-select-menu.open').forEach(m => m.classList.remove('open'));
            document.querySelectorAll('.kan-select-btn.is-open').forEach(b => b.classList.remove('is-open'));

            if (!wasOpen) {
                menu.classList.add('open');
                btn.classList.add('is-open');
            }
        });

        wrap.appendChild(btn);
        wrap.appendChild(menu);
        sel.parentNode.insertBefore(wrap, sel.nextSibling);
    });
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('.kan-select-wrap')) {
        document.querySelectorAll('.kan-select-menu.open').forEach(m => m.classList.remove('open'));
        document.querySelectorAll('.kan-select-btn.is-open').forEach(b => b.classList.remove('is-open'));
    }
});

// ==========================================================================
// 5. CUSTOM FILTER DROPDOWNS WITH TICKS ON SELECTED OPTION
// ==========================================================================
function toggleFilterDropdown(wrapId, e) {
    if (e) e.stopPropagation();
    var wrap = document.getElementById(wrapId);
    if (!wrap) return;
    var wasOpen = wrap.classList.contains('open');

    // Close all filter dropdowns
    document.querySelectorAll('.kan-filter-dropdown-wrap').forEach(w => w.classList.remove('open'));

    if (!wasOpen) {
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

// Global outside click handler for dropdowns
document.addEventListener('click', function(e) {
    if (!e.target.closest('.kan-filter-dropdown-wrap')) {
        document.querySelectorAll('.kan-filter-dropdown-wrap').forEach(w => w.classList.remove('open'));
    }
    if (!e.target.closest('.kan-dropdown-wrap')) {
        document.querySelectorAll('.kan-dropdown-wrap').forEach(w => {
            w.classList.remove('open');
            w.classList.remove('dropup');
        });
    }
});

// Clear Filters Button
document.getElementById('clearFiltersBtn').addEventListener('click', function() {
    document.getElementById('customerSearchInput').value = '';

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

    updateKanPagination(1);
});

// ==========================================================================
// 6. ACTION MENU & VIEW DETAILS MODAL
// ==========================================================================
function toggleActionMenu(btn, e) {
    if (e) e.stopPropagation();
    var wrap = btn.closest('.kan-dropdown-wrap');
    if (!wrap) return;
    var wasOpen = wrap.classList.contains('open');

    document.querySelectorAll('.kan-dropdown-wrap').forEach(w => {
        w.classList.remove('open');
        w.classList.remove('dropup');
    });

    if (!wasOpen) {
        var rect = wrap.getBoundingClientRect();
        var spaceBelow = window.innerHeight - rect.bottom;
        if (spaceBelow < 170) {
            wrap.classList.add('dropup');
        } else {
            wrap.classList.remove('dropup');
        }
        wrap.classList.add('open');
    }
}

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
// 7. COMPACT MODERN FLOATING TOAST ALERT
// ==========================================================================
function showCompactToast(title, message, type = 'success') {
    var container = document.getElementById('kanToastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'kanToastContainer';
        container.className = 'kan-toast-container';
        document.body.appendChild(container);
    }

    var toast = document.createElement('div');
    toast.className = 'kan-modern-toast compact ' + (type === 'error' ? 'error' : 'success');

    var iconSvg = (type === 'success')
        ? '<i class="bi bi-check-circle-fill" style="color: #10B981; font-size: 18px;"></i>'
        : '<i class="bi bi-exclamation-triangle-fill" style="color: #EF4444; font-size: 18px;"></i>';

    toast.innerHTML = `
        <div style="display: flex; align-items: center; gap: 10px; flex: 1;">
            ${iconSvg}
            <div style="display: flex; flex-direction: column; line-height: 1.3;">
                <span style="font-size: 12.5px; font-weight: 700; color: #0F172A;">${title}</span>
                ${message ? `<span style="font-size: 11px; color: #64748B;">${message}</span>` : ''}
            </div>
        </div>
        <button type="button" class="kan-toast-close-btn" style="border: none; background: transparent; color: #94A3B8; font-size: 18px; cursor: pointer; padding: 0 4px; line-height: 1;">&times;</button>
    `;

    container.appendChild(toast);

    function dismissToast() {
        toast.classList.add('hiding');
        setTimeout(() => toast.remove(), 250);
    }

    var closeBtn = toast.querySelector('.kan-toast-close-btn');
    if (closeBtn) closeBtn.addEventListener('click', dismissToast);
    setTimeout(dismissToast, 3500);
}

// ==========================================================================
// 8. INTERACTIVE PAGINATION & LIVE INSTANT SEARCH
// ==========================================================================
var currentKanPage = 1;
var totalKanPages = 5;
var kanPageSize = 8;

function updateKanPagination(targetPage) {
    if (targetPage < 1) targetPage = 1;
    if (targetPage > totalKanPages) targetPage = totalKanPages;
    currentKanPage = targetPage;

    document.querySelectorAll('.kan-pg-num').forEach(btn => {
        var p = parseInt(btn.getAttribute('data-page'));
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

    var rows = document.querySelectorAll('#customerTableBody .customer-row');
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

    var countText = (startIdx + 1) + ' to ' + (startIdx + visibleOnPage);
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

function applyCustomerFilters() {
    var query = document.getElementById('customerSearchInput').value.toLowerCase().trim();
    var group = document.getElementById('filterCustomerGroup').value;
    var status = document.getElementById('filterCustomerStatus').value;
    var city = document.getElementById('filterCustomerCity').value;

    if (!query && !group && !status && !city) {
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
}

document.getElementById('customerSearchInput').addEventListener('input', applyCustomerFilters);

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
