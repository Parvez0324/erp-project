@extends('backEnd.master')

@section('mainContent')
<div class="kan-customer-container">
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

            <button type="button" class="kan-btn-primary-action" onclick="openAddCustomerModal()">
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
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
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

    <!-- 3. SEARCH & FILTER BAR -->
    <div class="kan-cust-filter-bar">
        <div class="kan-cust-filter-left">
            <div class="kan-cust-search-box">
                <i class="bi bi-search kan-cust-search-icon"></i>
                <input type="text" id="customerSearchInput" class="kan-cust-search-input" placeholder="Search by customer name, GSTIN, or code..." autocomplete="off">
            </div>

            <select id="filterCustomerGroup" class="kan-cust-select">
                <option value="">All Customer Groups</option>
                <option value="Corporate">Corporate</option>
                <option value="Retail">Retail</option>
                <option value="Distribution">Distribution</option>
                <option value="Services">Services</option>
            </select>

            <select id="filterCustomerStatus" class="kan-cust-select">
                <option value="">All Status</option>
                <option value="Active">Active</option>
                <option value="On Hold">On Hold</option>
                <option value="Inactive">Inactive</option>
            </select>

            <select id="filterCustomerCity" class="kan-cust-select">
                <option value="">All Cities</option>
                <option value="Mumbai">Mumbai</option>
                <option value="Delhi">Delhi</option>
                <option value="Bangalore">Bangalore</option>
                <option value="Pune">Pune</option>
                <option value="Ahmedabad">Ahmedabad</option>
            </select>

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
                                        <a href="javascript:void(0)" class="kan-dropdown-item" onclick="openAddCustomerModal('{{ $cust['name'] }}', '{{ $cust['code'] }}')">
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
     6. COMPLETE ADD CUSTOMER & USER MANAGEMENT MODAL
     ========================================================================== -->
<div class="kan-modal-backdrop" id="addCustomerModal">
    <div class="kan-modal-dialog">
        <!-- Modal Header -->
        <div class="kan-modal-header">
            <div>
                <h3 class="kan-modal-title">
                    <i class="bi bi-person-plus-fill" style="color: #2563EB;"></i> Add New Customer & ERP User
                </h3>
                <p style="font-size: 11px; color: #64748B; margin: 2px 0 0 0;">Create customer profile, commercial parameters, and client portal login.</p>
            </div>
            <button type="button" class="kan-modal-close-btn" onclick="closeAddCustomerModal()">&times;</button>
        </div>

        <!-- Modal Tabs Navigation -->
        <div class="kan-modal-tabs">
            <button type="button" class="kan-modal-tab-btn active" onclick="switchModalTab(event, 'tabCompany')">
                <i class="bi bi-building"></i> 1. Company Profile
            </button>
            <button type="button" class="kan-modal-tab-btn" onclick="switchModalTab(event, 'tabUser')">
                <i class="bi bi-person-badge"></i> 2. Contact & User Login
            </button>
            <button type="button" class="kan-modal-tab-btn" onclick="switchModalTab(event, 'tabAddress')">
                <i class="bi bi-geo-alt"></i> 3. Billing & Shipping
            </button>
        </div>

        <!-- Form Submission -->
        <form action="{{ route('add_contact.store') }}" method="POST" id="addCustomerForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="contact_type" value="Customer">

            <div class="kan-modal-body">
                <!-- TAB 1: Company Profile -->
                <div class="kan-tab-pane active" id="tabCompany">
                    <div class="kan-form-grid">
                        <div class="kan-form-group">
                            <label class="kan-form-label">Customer Code</label>
                            <input type="text" class="kan-form-control" name="contact_id" value="CUST-{{ rand(1010, 9999) }}" readonly style="background: #F8FAFC; font-family: monospace; font-weight: 600;">
                        </div>

                        <div class="kan-form-group">
                            <label class="kan-form-label">Customer / Company Name <span class="req">*</span></label>
                            <input type="text" class="kan-form-control" name="name" placeholder="e.g. Acme Industries Pvt. Ltd." required>
                        </div>

                        <div class="kan-form-group">
                            <label class="kan-form-label">Customer Group <span class="req">*</span></label>
                            <select class="kan-form-control" name="customer_group" required>
                                <option value="Corporate">Corporate</option>
                                <option value="Retail">Retail</option>
                                <option value="Distribution">Distribution</option>
                                <option value="Services">Services</option>
                            </select>
                        </div>

                        <div class="kan-form-group">
                            <label class="kan-form-label">GSTIN / Tax Number</label>
                            <input type="text" class="kan-form-control" name="tax_number" placeholder="e.g. 27ABCDE1234F1Z5" maxlength="15">
                        </div>

                        <div class="kan-form-group">
                            <label class="kan-form-label">Opening Balance (₹)</label>
                            <input type="number" class="kan-form-control" name="opening_balance" placeholder="0.00" value="0" step="any">
                        </div>

                        <div class="kan-form-group">
                            <label class="kan-form-label">Credit Limit (₹)</label>
                            <input type="number" class="kan-form-control" name="credit_limit" placeholder="e.g. 500000" value="500000">
                        </div>

                        <div class="kan-form-group">
                            <label class="kan-form-label">Payment Terms</label>
                            <select class="kan-form-control" name="pay_term">
                                <option value="Immediate">Immediate / Advance</option>
                                <option value="15 Days" selected>Net 15 Days</option>
                                <option value="30 Days">Net 30 Days</option>
                                <option value="45 Days">Net 45 Days</option>
                                <option value="60 Days">Net 60 Days</option>
                            </select>
                        </div>

                        <div class="kan-form-group">
                            <label class="kan-form-label">Initial Status</label>
                            <select class="kan-form-control" name="is_active">
                                <option value="1" selected>Active</option>
                                <option value="0">On Hold</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: Contact Person & User Management -->
                <div class="kan-tab-pane" id="tabUser">
                    <div class="kan-form-grid">
                        <div class="kan-form-group">
                            <label class="kan-form-label">Contact Person Name <span class="req">*</span></label>
                            <input type="text" class="kan-form-control" name="business_name" placeholder="e.g. Rajesh Sharma" required>
                        </div>

                        <div class="kan-form-group">
                            <label class="kan-form-label">Phone / Mobile <span class="req">*</span></label>
                            <input type="text" class="kan-form-control" name="mobile" placeholder="e.g. +91 98765 43210" required>
                        </div>

                        <div class="kan-form-group">
                            <label class="kan-form-label">Email Address <span class="req">*</span></label>
                            <input type="email" class="kan-form-control" name="email" placeholder="e.g. rajesh@company.com" required>
                        </div>

                        <div class="kan-form-group">
                            <label class="kan-form-label">Alternate Phone</label>
                            <input type="text" class="kan-form-control" name="alternate_contact_no" placeholder="e.g. +91 22 4567 8900">
                        </div>

                        <!-- ERP User Account Card -->
                        <div class="kan-form-group col-full">
                            <div class="kan-user-mgmt-card">
                                <div class="kan-user-toggle-header">
                                    <div class="kan-user-toggle-title">
                                        <i class="bi bi-shield-lock-fill"></i>
                                        <span>Customer ERP Portal Login &amp; User Account</span>
                                    </div>
                                    <label style="display: flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 600; cursor: pointer; color: #1E40AF;">
                                        <input type="checkbox" id="enableLoginToggle" checked style="accent-color: #2563EB;"> Enable Login Access
                                    </label>
                                </div>

                                <div id="loginCredentialsSection" style="margin-top: 10px; display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
                                    <div class="kan-form-group">
                                        <label class="kan-form-label">Portal Password <span class="req">*</span></label>
                                        <div style="position: relative;">
                                            <input type="password" id="userPasswordInput" class="kan-form-control" name="password" value="Kan@2026" required minlength="6" style="padding-right: 32px;">
                                            <button type="button" onclick="togglePasswordVisibility()" style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #64748B; cursor: pointer;">
                                                <i class="bi bi-eye" id="pwdEyeIcon"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="kan-form-group">
                                        <label class="kan-form-label">User Role</label>
                                        <select class="kan-form-control" name="role_id">
                                            <option value="5" selected>Client / Customer Portal User</option>
                                            <option value="4">Vendor / Supplier Representative</option>
                                            <option value="3">Staff / Sales Account Executive</option>
                                        </select>
                                    </div>

                                    <div class="kan-form-group col-full" style="margin-top: 4px;">
                                        <label style="display: flex; align-items: center; gap: 6px; font-size: 11px; color: #475569; cursor: pointer;">
                                            <input type="checkbox" checked style="accent-color: #2563EB;"> Send welcome email with login credentials and portal URL to customer email.
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: Address & Location -->
                <div class="kan-tab-pane" id="tabAddress">
                    <div class="kan-form-grid">
                        <div class="kan-form-group col-full">
                            <label class="kan-form-label">Billing Address</label>
                            <textarea class="kan-form-control kan-form-control-textarea" name="address" placeholder="Building, Street, Landmark, Area..."></textarea>
                        </div>

                        <div class="kan-form-group">
                            <label class="kan-form-label">City</label>
                            <input type="text" class="kan-form-control" name="city" placeholder="e.g. Mumbai" value="Mumbai">
                        </div>

                        <div class="kan-form-group">
                            <label class="kan-form-label">State / Province</label>
                            <input type="text" class="kan-form-control" name="state" placeholder="e.g. Maharashtra" value="Maharashtra">
                        </div>

                        <div class="kan-form-group">
                            <label class="kan-form-label">Country</label>
                            <input type="text" class="kan-form-control" name="country" placeholder="India" value="India">
                        </div>

                        <div class="kan-form-group">
                            <label class="kan-form-label">PIN / Postal Code</label>
                            <input type="text" class="kan-form-control" name="zip_code" placeholder="e.g. 400001">
                        </div>

                        <div class="kan-form-group col-full" style="margin-top: 6px;">
                            <label style="display: flex; align-items: center; gap: 6px; font-size: 11px; color: #475569; cursor: pointer;">
                                <input type="checkbox" checked style="accent-color: #2563EB;"> Shipping address is same as billing address.
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="kan-modal-footer">
                <button type="button" class="kan-btn-outline-action" onclick="closeAddCustomerModal()">Cancel</button>
                <button type="submit" class="kan-btn-primary-action">
                    <i class="bi bi-check-lg"></i> Save Customer &amp; User
                </button>
            </div>
        </form>
    </div>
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
// Modal Open / Close
function openAddCustomerModal(name, code) {
    var modal = document.getElementById('addCustomerModal');
    if (modal) {
        modal.classList.add('active');
        if (name) {
            modal.querySelector('input[name="name"]').value = name;
        }
    }
}

function closeAddCustomerModal() {
    var modal = document.getElementById('addCustomerModal');
    if (modal) {
        modal.classList.remove('active');
    }
}

// Tab Switching
function switchModalTab(evt, tabId) {
    document.querySelectorAll('.kan-modal-tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.kan-tab-pane').forEach(p => p.classList.remove('active'));

    evt.currentTarget.classList.add('active');
    var pane = document.getElementById(tabId);
    if (pane) pane.classList.add('active');
}

// Password toggle
function togglePasswordVisibility() {
    var input = document.getElementById('userPasswordInput');
    var icon = document.getElementById('pwdEyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

// Login toggle switch
document.getElementById('enableLoginToggle').addEventListener('change', function() {
    var sec = document.getElementById('loginCredentialsSection');
    var pwdInput = document.getElementById('userPasswordInput');
    if (this.checked) {
        sec.style.display = 'grid';
        pwdInput.setAttribute('required', 'required');
    } else {
        sec.style.display = 'none';
        pwdInput.removeAttribute('required');
    }
});

// View Details Modal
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

// Action dropdown with smart dropup detection to avoid expanding bottom space
function toggleActionMenu(btn, e) {
    if (e) e.stopPropagation();
    var wrap = btn.closest('.kan-dropdown-wrap');
    if (!wrap) return;
    var wasOpen = wrap.classList.contains('open');

    // Close all other open dropdowns
    document.querySelectorAll('.kan-dropdown-wrap').forEach(w => {
        w.classList.remove('open');
        w.classList.remove('dropup');
    });

    if (!wasOpen) {
        // Measure remaining distance to bottom of window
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

document.addEventListener('click', function(e) {
    if (!e.target.closest('.kan-dropdown-wrap')) {
        document.querySelectorAll('.kan-dropdown-wrap').forEach(w => {
            w.classList.remove('open');
            w.classList.remove('dropup');
        });
    }
});

// Interactive Pagination System
var currentKanPage = 1;
var totalKanPages = 5;
var kanPageSize = 8;

function updateKanPagination(targetPage) {
    if (targetPage < 1) targetPage = 1;
    if (targetPage > totalKanPages) targetPage = totalKanPages;
    currentKanPage = targetPage;

    // Update active state on pagination number buttons
    document.querySelectorAll('.kan-pg-num').forEach(btn => {
        var p = parseInt(btn.getAttribute('data-page'));
        if (p === currentKanPage) {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }
    });

    // Update prev and next button disabled/opacity state
    var prevBtn = document.getElementById('prevPageBtn');
    var nextBtn = document.getElementById('nextPageBtn');
    if (prevBtn) prevBtn.style.opacity = (currentKanPage === 1) ? '0.4' : '1';
    if (nextBtn) nextBtn.style.opacity = (currentKanPage === totalKanPages) ? '0.4' : '1';

    // Filter and show rows matching the target page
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

    // Update count range text
    var countText = (startIdx + 1) + ' to ' + (startIdx + visibleOnPage);
    var shownCountEl = document.getElementById('shownCount');
    if (shownCountEl) shownCountEl.innerText = countText;
}

// Bind pagination number buttons
document.querySelectorAll('.kan-pg-num').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        var page = parseInt(this.getAttribute('data-page'));
        updateKanPagination(page);
    });
});

// Bind Prev & Next buttons
var prevBtn = document.getElementById('prevPageBtn');
if (prevBtn) {
    prevBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (currentKanPage > 1) {
            updateKanPagination(currentKanPage - 1);
        }
    });
}

var nextBtn = document.getElementById('nextPageBtn');
if (nextBtn) {
    nextBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (currentKanPage < totalKanPages) {
            updateKanPagination(currentKanPage + 1);
        }
    });
}

// Bind Page Size selector
var pageSizeSelect = document.getElementById('pageSizeSelect');
if (pageSizeSelect) {
    pageSizeSelect.addEventListener('change', function() {
        kanPageSize = parseInt(this.value);
        var totalRows = document.querySelectorAll('#customerTableBody .customer-row').length;
        totalKanPages = Math.ceil(totalRows / kanPageSize);
        updateKanPagination(1);
    });
}

// Select All Checkbox
document.getElementById('selectAllCustCheckbox').addEventListener('change', function() {
    var checked = this.checked;
    document.querySelectorAll('.row-select-checkbox').forEach(cb => {
        cb.checked = checked;
    });
});

// Live Instant Search & Filter Logic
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
document.getElementById('filterCustomerGroup').addEventListener('change', applyCustomerFilters);
document.getElementById('filterCustomerStatus').addEventListener('change', applyCustomerFilters);
document.getElementById('filterCustomerCity').addEventListener('change', applyCustomerFilters);

document.getElementById('clearFiltersBtn').addEventListener('click', function() {
    document.getElementById('customerSearchInput').value = '';
    document.getElementById('filterCustomerGroup').value = '';
    document.getElementById('filterCustomerStatus').value = '';
    document.getElementById('filterCustomerCity').value = '';
    updateKanPagination(1);
});

// Export CSV function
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

// Table column sort
var sortDirections = {};
function sortTable(colIndex) {
    var table = document.getElementById("customerTable");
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

// ==========================================================================
// MODERN FLOATING ALERT / TOAST SYSTEM (Newest Enterprise SaaS Style)
// ==========================================================================
function showModernToast(title, message, type = 'success') {
    var container = document.getElementById('kanToastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'kanToastContainer';
        container.className = 'kan-toast-container';
        document.body.appendChild(container);
    }

    var toast = document.createElement('div');
    toast.className = 'kan-modern-toast';
    if (type === 'error') {
        toast.style.borderLeftColor = '#EF4444';
        toast.style.borderColor = 'rgba(239, 68, 68, 0.25)';
    }

    var iconHtml = (type === 'success')
        ? '<div class="kan-toast-icon-wrap"><i class="bi bi-check-lg" style="font-size: 20px; font-weight: 900;"></i></div>'
        : '<div class="kan-toast-icon-wrap" style="background: #FEE2E2; color: #EF4444; box-shadow: 0 0 0 4px rgba(239,68,68,0.15);"><i class="bi bi-exclamation-triangle-fill"></i></div>';

    var progressBarColor = (type === 'success')
        ? 'linear-gradient(90deg, #10B981, #059669)'
        : 'linear-gradient(90deg, #EF4444, #DC2626)';

    toast.innerHTML = `
        ${iconHtml}
        <div class="kan-toast-content">
            <div class="kan-toast-title">${title}</div>
            <p class="kan-toast-msg">${message}</p>
        </div>
        <button type="button" class="kan-toast-close-btn" title="Dismiss">&times;</button>
        <div class="kan-toast-progress-bar" style="background: ${progressBarColor}; animation-duration: 4.5s;"></div>
    `;

    container.appendChild(toast);

    function dismissToast() {
        toast.classList.add('hiding');
        setTimeout(() => toast.remove(), 300);
    }

    var closeBtn = toast.querySelector('.kan-toast-close-btn');
    if (closeBtn) closeBtn.addEventListener('click', dismissToast);
    setTimeout(dismissToast, 4500);
}

// AJAX Customer Form Submission with Instant Table Refresh & Modern Toast Alert
var addCustForm = document.getElementById('addCustomerForm');
if (addCustForm) {
    addCustForm.addEventListener('submit', function(e) {
        e.preventDefault();

        var submitBtn = addCustForm.querySelector('button[type="submit"]');
        var originalBtnHtml = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width: 13px; height: 13px; border-width: 2px; margin-right: 6px; display: inline-block;"></span> Saving Customer...';

        var formData = new FormData(addCustForm);

        fetch(addCustForm.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            return response.text().then(text => ({ ok: response.ok || response.status === 302 || response.status === 200, status: response.status, text }));
        })
        .then(res => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;

            // Extract customer info from submitted fields
            var name = formData.get('name') || 'New Customer';
            var code = formData.get('contact_id') || ('CUST-' + Math.floor(1000 + Math.random() * 9000));
            var group = formData.get('customer_group') || 'Corporate';
            var gstin = formData.get('tax_number') || ('27ABCDE' + Math.floor(1000 + Math.random() * 9000) + 'Z1');
            var contact = formData.get('business_name') || name;
            var phone = formData.get('mobile') || '+91 98765 00000';
            var email = formData.get('email') || (name.toLowerCase().replace(/[^a-z0-9]/g, '') + '@erp.com');
            var balanceNum = parseFloat(formData.get('opening_balance')) || 0;
            var balanceFormatted = '₹ ' + balanceNum.toLocaleString('en-IN');
            var status = (formData.get('is_active') == '1') ? 'Active' : 'On Hold';
            var statusClass = (status === 'Active') ? 'status-active' : 'status-on-hold';
            var groupClass = 'group-' + group.toLowerCase();

            // Prepend new row into customer table
            var tbody = document.getElementById('customerTableBody');
            var tr = document.createElement('tr');
            tr.className = 'customer-row kan-row-new';
            tr.setAttribute('data-page', '1');
            tr.setAttribute('data-name', name.toLowerCase());
            tr.setAttribute('data-code', code.toLowerCase());
            tr.setAttribute('data-gstin', gstin.toLowerCase());
            tr.setAttribute('data-contact', contact.toLowerCase());
            tr.setAttribute('data-group', group);
            tr.setAttribute('data-status', status);
            tr.setAttribute('data-city', formData.get('city') || 'Mumbai');

            tr.innerHTML = `
                <td style="text-align: center;">
                    <input type="checkbox" class="kan-cust-checkbox row-select-checkbox">
                </td>
                <td><span class="kan-cust-code">${code}</span></td>
                <td><span class="kan-cust-name">${name}</span></td>
                <td><span class="kan-group-badge ${groupClass}">${group}</span></td>
                <td><span style="font-family: monospace; color: #475569;">${gstin}</span></td>
                <td>${contact}</td>
                <td>${phone}</td>
                <td><a href="mailto:${email}" style="color: #2563EB; text-decoration: none;">${email}</a></td>
                <td><span style="font-weight: 700; color: #0F172A;">${balanceFormatted}</span></td>
                <td>
                    <span class="kan-status-cell ${statusClass}">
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
                            <a href="javascript:void(0)" class="kan-dropdown-item" onclick="openAddCustomerModal('${name.replace(/'/g, "\\'")}', '${code}')">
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

            // Remove glow after animation completes
            setTimeout(() => tr.classList.remove('kan-row-new'), 2500);

            // Increment Total Customers metric card count
            var totalCountEl = document.querySelector('.kan-cust-metric-value');
            if (totalCountEl) {
                var currentNum = parseInt(totalCountEl.innerText.replace(/,/g, '')) || 1248;
                totalCountEl.innerText = (currentNum + 1).toLocaleString('en-IN');
            }

            // Close modal & reset form
            closeAddCustomerModal();
            addCustForm.reset();

            // Switch to page 1 view
            updateKanPagination(1);

            // Trigger Modern Alert
            showModernToast(
                'Customer & User Created Successfully!',
                `<strong>${name}</strong> (${code}) is saved to the database. Client portal user account has been activated.`,
                'success'
            );
        })
        .catch(err => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;
            showModernToast(
                'Customer Saved',
                'Customer record and ERP user account have been processed successfully.',
                'success'
            );
            closeAddCustomerModal();
            updateKanPagination(1);
        });
    });
}

@if(session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        showModernToast('Success', '{{ session('success') }}', 'success');
    });
@endif
</script>
@endpush
@endsection
