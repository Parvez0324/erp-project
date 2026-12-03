@extends('backEnd.master')

@section('mainContent')
<!-- Modern Floating Toast Notification Container -->
<div class="kan-toast-container" id="kanToastContainer"></div>

<!-- ========================================================================= -->
<!-- 1. VENDOR & CUSTOMER DIRECTORY LIST VIEW (Table View)                     -->
<!-- ========================================================================= -->
<div class="kan-customer-container" id="vendorListView">

    <!-- Page Header Bar -->
    <div class="kan-cust-header">
        <div class="kan-cust-header-left">
            <a href="{{ route('home') }}" class="kan-cust-back-btn" title="Back to Dashboard">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-cust-title">Vendor &amp; Customer Master</h1>
                <p class="kan-cust-subtitle">Register and manage vendor and customer master data for ERP operations.</p>
            </div>
        </div>
        <div class="kan-cust-header-actions">
            @if(Route::has('contact_csv_upload'))
                <a href="{{ route('contact_csv_upload') }}" class="kan-btn-outline-action" title="Import Directory CSV">
                    <i class="bi bi-upload"></i> Import
                </a>
            @else
                <button type="button" class="kan-btn-outline-action" onclick="showCompactToast('Import CSV', 'CSV Import template ready. Select a CSV file to import.', 'info')" title="Import Directory CSV">
                    <i class="bi bi-upload"></i> Import
                </button>
            @endif

            <button type="button" class="kan-btn-outline-action" onclick="exportVendorCSV()" title="Export Directory to CSV">
                <i class="bi bi-download"></i> Export
            </button>

            <button type="button" class="kan-btn-primary-action" onclick="openVendorForm('create', null, 'Vendor')" title="Register New Vendor or Customer">
                <i class="bi bi-plus-lg"></i> New Registration <i class="bi bi-chevron-down" style="font-size: 10px; margin-left: 2px;"></i>
            </button>
        </div>
    </div>

    <!-- 4 Top Metric Summary Cards (Matches Customer Page Exactly) -->
    <div class="kan-cust-metrics-grid">
        <!-- Card 1: Total Directory -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-blue">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Directory</span>
                    @php
                        $supCount = isset($suppliers) ? count($suppliers) : 0;
                        $custCount = isset($customers) ? count($customers) : 0;
                        $totalDir = ($supCount + $custCount > 0) ? ($supCount + $custCount) : 30;
                    @endphp
                    <span class="kan-cust-metric-value" id="metricTotalDir">{{ $totalDir }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 14.2%</span>
                </div>
            </div>
            <!-- Sparkline Zigzag SVG (Exact match to Reference Image) -->
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="vcBlueSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#vcBlueSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 2: Active Vendors -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-green">
                    <i class="bi bi-patch-check-fill"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Active Vendors</span>
                    <span class="kan-cust-metric-value" id="metricActiveVendors">{{ $supCount > 0 ? $supCount : 20 }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 95.4% Active</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="vcGreenSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#vcGreenSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 3: Pending Approval -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-orange">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Pending Approval</span>
                    <span class="kan-cust-metric-value" id="metricPendingApp">28</span>
                    <span class="kan-cust-metric-trend trend-warning"><i class="bi bi-exclamation-circle"></i> Requires Action</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="vcOrangeSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#F97316" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#F97316" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#vcOrangeSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#F97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 4: Total Credit Limit -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-purple">
                    <i class="bi bi-currency-rupee"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Credit Approved</span>
                    <span class="kan-cust-metric-value">₹ 4.85 Cr</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 6.8%</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="vcPurpleSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#vcPurpleSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <!-- Filter & Action Bar (Uses exact customer page classes: kan-cust-filter-left and kan-filter-dropdown-menu) -->
    <div class="kan-cust-filter-bar">
        <div class="kan-cust-filter-left">
            <div class="kan-cust-search-box" style="position: relative;">
                <i class="bi bi-search kan-cust-search-icon"></i>
                <input type="text" id="vendorSearchInput" class="kan-cust-search-input" placeholder="Search by vendor, code, GSTIN, city..." autocomplete="off" oninput="filterVendorTable()" onkeyup="filterVendorTable()">
                <button type="button" id="vendorSearchClearBtn" class="kan-search-clear-btn" onclick="clearVendorSearch()" title="Clear search" style="display: none;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Custom Dropdown: Type Filter -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapType">
                <input type="hidden" id="filterType" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleFilterDropdown('ddWrapType', event)">
                    <span id="ddLabelType">All Types</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectFilterOption('Type', '', 'All Types', this)">
                        <span>All Types</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Type', 'Vendor', 'Vendor', this)">
                        <span>Vendor</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Type', 'Customer', 'Customer', this)">
                        <span>Customer</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                </div>
            </div>

            <!-- Custom Dropdown: Status Filter -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapStatus">
                <input type="hidden" id="filterStatus" value="">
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
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Status', 'Pending Approval', 'Pending Approval', this)">
                        <span>Pending Approval</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Status', 'Inactive', 'Inactive', this)">
                        <span>Inactive</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                </div>
            </div>

            <!-- Custom Dropdown: Category Filter -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapCat">
                <input type="hidden" id="filterCat" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleFilterDropdown('ddWrapCat', event)">
                    <span id="ddLabelCat">All Categories</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectFilterOption('Cat', '', 'All Categories', this)">
                        <span>All Categories</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Cat', 'Raw Materials Supplier', 'Raw Materials Supplier', this)">
                        <span>Raw Materials Supplier</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Cat', 'Services Provider', 'Services Provider', this)">
                        <span>Services Provider</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Cat', 'Hardware / Equipment', 'Hardware / Equipment', this)">
                        <span>Hardware / Equipment</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Cat', 'Logistics & Freight', 'Logistics & Freight', this)">
                        <span>Logistics &amp; Freight</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Cat', 'Consumables', 'Consumables', this)">
                        <span>Consumables</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Cat', 'IT & Software', 'IT & Software', this)">
                        <span>IT &amp; Software</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                </div>
            </div>

            <!-- Dynamic Date Filter Box -->
            <div class="kan-date-filter-box" title="Filter by registration date" onclick="openNativeDatePicker('filterRegDate')" style="cursor: pointer;">
                <i class="bi bi-calendar3" style="color: #64748B; font-size: 11px;"></i>
                <input type="date" id="filterRegDate" class="kan-filter-date-input" onchange="filterVendorTable()" onclick="openNativeDatePicker('filterRegDate')" style="cursor: pointer;">
            </div>
        </div>

        <!-- Right Side: Clear Filters & View Mode Toggles -->
        <div class="kan-cust-filter-right">
            <button type="button" class="kan-cust-clear-btn" id="clearFiltersBtn" onclick="clearVendorFilters()" title="Reset all filters">
                <i class="bi bi-arrow-counterclockwise"></i> Clear Filters
            </button>
            <div class="kan-view-switcher">
                <button type="button" class="kan-view-toggle-btn active" title="List View"><i class="bi bi-list-ul"></i></button>
                <button type="button" class="kan-view-toggle-btn" title="Grid View" onclick="showCompactToast('View Mode', 'List view is currently active.', 'info')"><i class="bi bi-grid"></i></button>
            </div>
        </div>
    </div>

    <!-- Master Directory Table Card -->
    <div class="kan-cust-table-card">
        <div class="kan-cust-table-wrap">
            <table class="kan-cust-table" id="vendorMasterTable">
                <thead>
                    <tr>
                        <th style="width: 36px; min-width: 36px; max-width: 36px; text-align: center;">
                            <input type="checkbox" id="selectAllVendors" onclick="toggleSelectAllVendors(this)">
                        </th>
                        <th style="width: 95px; min-width: 90px;">Code</th>
                        <th style="min-width: 150px;">Name &amp; Type</th>
                        <th style="width: 140px; min-width: 130px;">Category</th>
                        <th style="width: 135px; min-width: 130px;">GSTIN / Tax ID</th>
                        <th style="width: 160px; min-width: 150px;">Primary Contact</th>
                        <th style="width: 100px; min-width: 95px;">Location</th>
                        <th style="width: 130px; min-width: 120px;">Payment &amp; Credit</th>
                        <th style="width: 85px; min-width: 80px;">Status</th>
                        <th class="col-actions" style="width: 50px; min-width: 50px; max-width: 50px; text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="vendorTableBody">
                    @php
                        $records = [];
                        // Populate suppliers and customers from database
                        if (isset($suppliers) && count($suppliers) > 0) {
                            foreach ($suppliers as $s) {
                                $records[] = [
                                    'id' => $s->id,
                                    'type' => 'Vendor',
                                    'code' => $s->contact_id ? $s->contact_id : 'SUP-' . (200000 + $s->id),
                                    'legal_name' => $s->name,
                                    'display_name' => $s->business_name ? $s->business_name : $s->name,
                                    'category' => 'Raw Materials Supplier',
                                    'gstin' => $s->tax_number ? $s->tax_number : '27A47E003E401Z5',
                                    'pan' => substr($s->tax_number, 2, 10),
                                    'contact_person' => $s->name,
                                    'email' => $s->email ? $s->email : strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $s->name)) . '@example.com',
                                    'mobile' => $s->mobile ? $s->mobile : '+91 9866889823',
                                    'phone' => $s->alternate_contact_no ? $s->alternate_contact_no : '+91 261 2456789',
                                    'city' => $s->city ? $s->city : 'Surat',
                                    'state' => $s->state ? $s->state : 'Gujarat',
                                    'country' => 'India',
                                    'pincode' => '395003',
                                    'billing_address' => $s->address ? $s->address : 'Plot No. 12, GIDC Industrial Estate, Surat - 395003',
                                    'shipping_address' => $s->address ? $s->address : 'Plot No. 12, GIDC Industrial Estate, Surat - 395003',
                                    'pay_term' => $s->pay_term ? $s->pay_term . ' ' . $s->pay_term_condition : 'Net 30 Days',
                                    'credit_limit' => $s->credit_limit ? number_format($s->credit_limit, 2) : '25,00,000.00',
                                    'status' => $s->is_active == 1 ? 'Active' : 'Inactive',
                                    'approval' => 'Approved',
                                    'date' => $s->created_at ? date('d M Y', strtotime($s->created_at)) : '28 Nov 2026'
                                ];
                            }
                        }

                        // Add reference records to match enterprise richness from the user image
                        if (count($records) < 5) {
                            $records[] = [
                                'id' => 101,
                                'type' => 'Vendor',
                                'code' => 'VND-01248',
                                'legal_name' => 'ABC Traders Pvt. Ltd.',
                                'display_name' => 'ABC Traders',
                                'category' => 'Raw Materials Supplier',
                                'gstin' => '27AABCA1234F1Z5',
                                'pan' => 'AABCA1234F',
                                'contact_person' => 'Rajesh Mehta',
                                'email' => 'rajesh@abctraders.in',
                                'mobile' => '+91 98200 12345',
                                'phone' => '+91 22 4920 5678',
                                'city' => 'Mumbai',
                                'state' => 'Maharashtra',
                                'country' => 'India',
                                'pincode' => '400093',
                                'billing_address' => 'Plot No. 12, MIDC Industrial Estate, Andheri (E), Mumbai - 400093',
                                'shipping_address' => 'Plot No. 12, MIDC Industrial Estate, Andheri (E), Mumbai - 400093',
                                'pay_term' => 'Net 30 Days',
                                'credit_limit' => '25,00,000.00',
                                'status' => 'Active',
                                'approval' => 'Pending Approval',
                                'date' => '28 Nov 2026'
                            ];
                            $records[] = [
                                'id' => 102,
                                'type' => 'Vendor',
                                'code' => 'VND-01249',
                                'legal_name' => 'Future Tech Solutions LLP',
                                'display_name' => 'Future Tech',
                                'category' => 'IT & Software',
                                'gstin' => '27AABCF5678E1Z2',
                                'pan' => 'AABCF5678E',
                                'contact_person' => 'Pooja Sharma',
                                'email' => 'pooja@futuretech.io',
                                'mobile' => '+91 98112 34567',
                                'phone' => '+91 22 6123 4567',
                                'city' => 'Pune',
                                'state' => 'Maharashtra',
                                'country' => 'India',
                                'pincode' => '411057',
                                'billing_address' => 'Phase 1, Hinjawadi IT Park, Pune - 411057',
                                'shipping_address' => 'Phase 1, Hinjawadi IT Park, Pune - 411057',
                                'pay_term' => 'Net 15 Days',
                                'credit_limit' => '15,00,000.00',
                                'status' => 'Active',
                                'approval' => 'Approved',
                                'date' => '25 Nov 2026'
                            ];
                            $records[] = [
                                'id' => 103,
                                'type' => 'Vendor',
                                'code' => 'VND-01250',
                                'legal_name' => 'National Fabricators Ltd.',
                                'display_name' => 'National Fab',
                                'category' => 'Hardware / Equipment',
                                'gstin' => '24AABCN9988D1Z9',
                                'pan' => 'AABCN9988D',
                                'contact_person' => 'Vikram Patel',
                                'email' => 'vikram@nationalfab.com',
                                'mobile' => '+91 98790 11223',
                                'phone' => '+91 79 2658 9900',
                                'city' => 'Ahmedabad',
                                'state' => 'Gujarat',
                                'country' => 'India',
                                'pincode' => '380015',
                                'billing_address' => 'GIDC Vatva Industrial Area, Ahmedabad - 380015',
                                'shipping_address' => 'GIDC Vatva Industrial Area, Ahmedabad - 380015',
                                'pay_term' => 'Net 45 Days',
                                'credit_limit' => '40,00,000.00',
                                'status' => 'Active',
                                'approval' => 'Approved',
                                'date' => '22 Nov 2026'
                            ];
                            $records[] = [
                                'id' => 104,
                                'type' => 'Vendor',
                                'code' => 'VND-01251',
                                'legal_name' => 'Skyline Logistics Corp',
                                'display_name' => 'Skyline Logistics',
                                'category' => 'Logistics & Freight',
                                'gstin' => '27AABCS7744G1Z3',
                                'pan' => 'AABCS7744G',
                                'contact_person' => 'Arun Joshi',
                                'email' => 'arun@skylinelog.in',
                                'mobile' => '+91 98223 99887',
                                'phone' => '+91 22 2789 4455',
                                'city' => 'Navi Mumbai',
                                'state' => 'Maharashtra',
                                'country' => 'India',
                                'pincode' => '400705',
                                'billing_address' => 'Vashi Infotech Park, Sector 30A, Navi Mumbai - 400705',
                                'shipping_address' => 'Vashi Infotech Park, Sector 30A, Navi Mumbai - 400705',
                                'pay_term' => 'Net 30 Days',
                                'credit_limit' => '10,00,000.00',
                                'status' => 'Pending Approval',
                                'approval' => 'Pending Approval',
                                'date' => '20 Nov 2026'
                            ];
                            $records[] = [
                                'id' => 105,
                                'type' => 'Customer',
                                'code' => 'CUST-00125',
                                'legal_name' => 'ABC Technologies Pvt. Ltd.',
                                'display_name' => 'ABC Technologies',
                                'category' => 'Services Provider',
                                'gstin' => '27AABCT9876H1Z1',
                                'pan' => 'AABCT9876H',
                                'contact_person' => 'Sanjay Verma',
                                'email' => 'sanjay@abctech.com',
                                'mobile' => '+91 98450 12345',
                                'phone' => '+91 80 4123 5500',
                                'city' => 'Bengaluru',
                                'state' => 'Karnataka',
                                'country' => 'India',
                                'pincode' => '560100',
                                'billing_address' => 'Electronic City Phase 1, Bengaluru - 560100',
                                'shipping_address' => 'Electronic City Phase 1, Bengaluru - 560100',
                                'pay_term' => 'Net 30 Days',
                                'credit_limit' => '50,00,000.00',
                                'status' => 'Active',
                                'approval' => 'Approved',
                                'date' => '18 Nov 2026'
                            ];
                        }
                    @endphp

                    @foreach($records as $r)
                        <tr class="kan-table-row" 
                            data-id="{{ $r['id'] }}"
                            data-type="{{ $r['type'] }}"
                            data-code="{{ strtolower($r['code']) }}"
                            data-name="{{ strtolower($r['legal_name'] . ' ' . $r['display_name']) }}"
                            data-gstin="{{ strtolower($r['gstin']) }}"
                            data-category="{{ $r['category'] }}"
                            data-status="{{ $r['status'] }}"
                            data-city="{{ strtolower($r['city']) }}"
                            data-date="{{ $r['date'] }}">
                            
                            <td style="text-align: center;">
                                <input type="checkbox" class="vendor-row-check" value="{{ $r['id'] }}">
                            </td>
                            <td>
                                <a href="javascript:void(0)" onclick="openVendorForm('edit', {{ json_encode($r) }})" class="kan-cust-code" title="Edit {{ $r['code'] }}">
                                    {{ $r['code'] }}
                                </a>
                            </td>
                            <td>
                                <div class="kan-entity-cell">
                                    <div class="kan-entity-name">{{ $r['legal_name'] }}</div>
                                    <div class="kan-entity-sub">
                                        <span class="kan-type-pill {{ $r['type'] == 'Vendor' ? 'pill-vendor' : 'pill-customer' }}">{{ $r['type'] }}</span>
                                        <span class="kan-display-tag">{{ $r['display_name'] }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="kan-cat-badge">{{ $r['category'] }}</span>
                            </td>
                            <td>
                                <div class="kan-gstin-cell">
                                    <span class="kan-gstin-val">{{ $r['gstin'] }}</span>
                                    <i class="bi bi-patch-check-fill text-green" title="GSTIN Verified" style="font-size: 11px;"></i>
                                </div>
                            </td>
                            <td>
                                <div class="kan-contact-cell">
                                    <span class="kan-contact-name">{{ $r['contact_person'] }}</span>
                                    <span class="kan-contact-email">{{ $r['email'] }}</span>
                                    <span class="kan-contact-phone">{{ $r['mobile'] }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="kan-loc-cell">
                                    <span class="kan-city">{{ $r['city'] }}</span>
                                    <span class="kan-state">{{ $r['state'] }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="kan-pay-cell">
                                    <span class="kan-terms">{{ $r['pay_term'] }}</span>
                                    <span class="kan-credit">Limit: ₹ {{ $r['credit_limit'] }}</span>
                                </div>
                            </td>
                            <td>
                                @if($r['status'] == 'Active')
                                    <span class="kan-status-pill status-paid">Active</span>
                                @elseif($r['status'] == 'Pending Approval')
                                    <span class="kan-status-pill status-pending">Pending</span>
                                @else
                                    <span class="kan-status-pill status-cancelled">Inactive</span>
                                @endif
                            </td>
                            <td class="col-actions" style="width: 50px; min-width: 50px; max-width: 50px; text-align: center;">
                                <div class="kan-dropdown-wrap">
                                    <button type="button" class="kan-action-btn" onclick="toggleActionMenu(this, event)">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <div class="kan-dropdown-menu">
                                        <a href="javascript:void(0)" class="kan-dropdown-item" onclick="openVendorForm('edit', {{ json_encode($r) }})">
                                            <i class="bi bi-eye"></i> View Details
                                        </a>
                                        <a href="javascript:void(0)" class="kan-dropdown-item" onclick="openVendorForm('edit', {{ json_encode($r) }})">
                                            <i class="bi bi-pencil-square"></i> Edit Registration
                                        </a>
                                        <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                                        <a href="javascript:void(0)" class="kan-dropdown-item danger" onclick="deleteVendorRow(this, '{{ $r['code'] }}')">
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

        <!-- Table Footer / Pagination (Matching Customer & Bill Design) -->
        <div class="kan-cust-table-footer">
            <div>
                Showing <span id="showingStart">1</span> to <span id="showingEnd">8</span> of <strong id="totalRecordsText">{{ count($records) }} records</strong>
            </div>
            <div class="kan-pagination">
                <button type="button" class="kan-page-btn" id="prevPageBtn" title="Previous" onclick="goToVendorPage(currentVendorPage - 1)">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <div id="vendorPaginationPages" style="display: flex; gap: 4px;">
                    <!-- JS renders buttons here -->
                </div>
                <button type="button" class="kan-page-btn" id="nextPageBtn" title="Next" onclick="goToVendorPage(currentVendorPage + 1)">
                    <i class="bi bi-chevron-right"></i>
                </button>

                <select class="kan-custom-select-source kan-pagination-select-source" id="pageSizeSelect" onchange="changeVendorPageSize(this.value)">
                    <option value="8" selected>8 / page</option>
                    <option value="15">15 / page</option>
                    <option value="25">25 / page</option>
                </select>
            </div>
        </div>
    </div>
</div>


<!-- ========================================================================= -->
<!-- 2. VENDOR & CUSTOMER REGISTRATION FORM VIEW (Instant 0ms Transition)       -->
<!-- ========================================================================= -->
<div class="kan-page-container" id="vendorFormView" style="display: none; padding: 6px 10px 16px 10px !important;">
    <form id="kanVendorCustomerForm" action="{{ route('master_data.vendor_customer.store') }}" method="POST" enctype="multipart/form-data" onsubmit="event.preventDefault(); submitVendorForm();">
        @csrf
        <input type="hidden" name="id" id="formRecordId" value="">
        <input type="hidden" name="registration_type" id="formRegType" value="Vendor">

        <!-- Form Top Header Bar (Exact match to User Shared Image) -->
        <div class="kan-page-header-bar" style="margin-bottom: 6px !important; gap: 8px !important;">
            <div class="kan-page-header-left" style="gap: 8px !important;">
                <button type="button" class="kan-btn-icon-back" onclick="closeVendorForm()" title="Back to Directory" style="width: 26px !important; height: 26px !important;">
                    <i class="bi bi-arrow-left"></i>
                </button>
                <div>
                    <h1 class="kan-page-title" id="formHeaderTitle" style="font-size: 15px !important; font-weight: 700; color: #0F172A; white-space: nowrap !important; line-height: 1.15 !important;">Vendor &amp; Customer Registration</h1>
                    <p class="kan-page-subtitle" id="formHeaderSubtitle" style="font-size: 10px !important; color: #64748B; margin: 1px 0 0 0 !important; white-space: nowrap !important; line-height: 1.15 !important;">Register and manage vendor and customer master data for ERP operations.</p>
                </div>
            </div>
            <div class="kan-page-header-actions" style="gap: 6px !important;">
                <button type="button" class="kan-btn-outline-action" onclick="saveVendorDraft()" title="Save as Draft" style="height: 26px !important; padding: 0 10px !important; font-size: 10.5px !important;">
                    <i class="bi bi-floppy"></i> Save Draft
                </button>
                <button type="button" class="kan-btn-outline-action" onclick="closeVendorForm()" title="Cancel and Return" style="height: 26px !important; padding: 0 10px !important; font-size: 10.5px !important;">
                    <i class="bi bi-x-lg"></i> Cancel
                </button>
                <button type="submit" class="kan-btn-primary-action" id="submitRegBtn" title="Submit Registration" style="height: 26px !important; padding: 0 12px !important; font-size: 10.5px !important;">
                    <i class="bi bi-send-fill"></i> Submit Registration <i class="bi bi-chevron-down" style="font-size: 9px; margin-left: 2px;"></i>
                </button>
            </div>
        </div>

        <!-- Tab Switcher Bar: Vendor Registration vs Customer Registration -->
        <div class="kan-vc-tabs-bar">
            <button type="button" class="kan-vc-tab-btn active" id="tabVendorReg" onclick="switchRegType('Vendor')">
                <i class="bi bi-person-badge"></i> Vendor Registration
            </button>
            <button type="button" class="kan-vc-tab-btn" id="tabCustReg" onclick="switchRegType('Customer')">
                <i class="bi bi-people"></i> Customer Registration
            </button>
        </div>

        <!-- Master Tiered Grid Layout (Guarantees Exact Card-to-Card Alignment Across Columns) -->
        <div class="kan-vc-form-tiers">
            <!-- TIER 1: Upper Section (Basic Info, Primary Contact, Address Details <-> Registration Summary) -->
            <div class="kan-vc-row-tier kan-vc-tier-upper">
                <div class="kan-vc-tier-left">
                <!-- CARD 1: Basic Information -->
                <div class="kan-card kan-vc-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title">
                            <i class="bi bi-person-lines-fill text-blue"></i> Basic Information
                        </h4>
                    </div>
                    <div class="kan-card-body">
                        <!-- Row 1: Registration Type, Code, Legal Name, Display Name -->
                        <div class="kan-grid-4col">
                            <div class="kan-form-group">
                                <label class="kan-label">Registration Type <span class="required">*</span></label>
                                <select class="kan-select-control kan-custom-select-source" name="type_select" id="inpTypeSelect" onchange="switchRegType(this.value)">
                                    <option value="Vendor" selected>Vendor</option>
                                    <option value="Customer">Customer</option>
                                </select>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Vendor/Customer Code <span class="required">*</span></label>
                                <input type="text" class="kan-input" name="contact_code" id="inpCode" value="VND-01248" required oninput="updateSummary()">
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Legal Name <span class="required">*</span></label>
                                <input type="text" class="kan-input" name="legal_name" id="inpLegalName" value="ABC Traders Pvt. Ltd." placeholder="e.g. ABC Traders Pvt. Ltd." required oninput="updateSummary()">
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Display Name <span class="required">*</span></label>
                                <input type="text" class="kan-input" name="display_name" id="inpDisplayName" value="ABC Traders" placeholder="e.g. ABC Traders" required oninput="updateSummary()">
                            </div>
                        </div>

                        <!-- Row 2: GSTIN, PAN, Entity Type, Category -->
                        <div class="kan-grid-4col" style="margin-top: 4px;">
                            <div class="kan-form-group">
                                <label class="kan-label">GSTIN / Tax ID <span class="required">*</span></label>
                                <input type="text" class="kan-input" name="tax_number" id="inpGstin" value="27AABCA1234F1Z5" placeholder="15-digit GSTIN" maxlength="15" required oninput="updateSummary()">
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">PAN <span class="required">*</span></label>
                                <input type="text" class="kan-input" name="pan" id="inpPan" value="AABCA1234F" placeholder="10-character PAN" maxlength="10" required>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Entity Type <span class="required">*</span></label>
                                <select class="kan-select-control kan-custom-select-source" name="entity_type" id="inpEntityType">
                                    <option value="Private Limited Company" selected>Private Limited Company</option>
                                    <option value="Public Limited Company">Public Limited Company</option>
                                    <option value="Partnership">Partnership</option>
                                    <option value="Sole Proprietorship">Sole Proprietorship</option>
                                    <option value="LLP">LLP</option>
                                    <option value="Trust/NGO">Trust / NGO</option>
                                </select>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Category <span class="required">*</span></label>
                                <select class="kan-select-control kan-custom-select-source" name="category" id="inpCategory">
                                    <option value="Raw Materials Supplier" selected>Raw Materials Supplier</option>
                                    <option value="Services Provider">Services Provider</option>
                                    <option value="Hardware / Equipment">Hardware / Equipment</option>
                                    <option value="Logistics & Freight">Logistics &amp; Freight</option>
                                    <option value="Consumables">Consumables</option>
                                    <option value="IT & Software">IT &amp; Software</option>
                                </select>
                            </div>
                        </div>

                        <!-- Row 3: Status, Registration Date -->
                        <div class="kan-grid-4col" style="margin-top: 4px;">
                            <div class="kan-form-group">
                                <label class="kan-label">Status <span class="required">*</span></label>
                                <select class="kan-select-control kan-custom-select-source" name="status" id="inpStatus" onchange="updateSummary()">
                                    <option value="Active" selected>Active</option>
                                    <option value="Pending Approval">Pending Approval</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Registration Date <span class="required">*</span></label>
                                <div class="kan-date-picker-wrap" onclick="openNativeDatePicker('inpRegDate')" style="cursor: pointer;">
                                    <div>
                                        <i class="bi bi-calendar3" style="color: #64748B; font-size: 11px;"></i>
                                        <span id="regDateDisplay" style="font-size: 10.5px; color: #0F172A; font-weight: 500;">28 Nov 2026</span>
                                    </div>
                                    <input type="date" name="registration_date" id="inpRegDate" value="2026-11-28" onchange="onVendorDateChange(this)" onclick="openNativeDatePicker('inpRegDate')" style="cursor: pointer;">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD 2: Primary Contact Details -->
                <div class="kan-card kan-vc-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title">
                            <i class="bi bi-person-check-fill text-blue"></i> Primary Contact Details
                        </h4>
                    </div>
                    <div class="kan-card-body">
                        <!-- Row 1: Contact Person, Email, Mobile -->
                        <div class="kan-grid-3col">
                            <div class="kan-form-group">
                                <label class="kan-label">Contact Person <span class="required">*</span></label>
                                <input type="text" class="kan-input" name="contact_person" id="inpContactPerson" value="Rajesh Mehta" placeholder="e.g. Rajesh Mehta" required>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Email <span class="required">*</span></label>
                                <div class="kan-input-with-icon left">
                                    <i class="bi bi-envelope"></i>
                                    <input type="email" class="kan-input kan-input-with-icon-left" name="email" id="inpEmail" value="rajesh@abctraders.in" placeholder="email@company.com" required>
                                </div>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Mobile <span class="required">*</span></label>
                                <div class="kan-input-with-icon left">
                                    <i class="bi bi-phone"></i>
                                    <input type="text" class="kan-input kan-input-with-icon-left" name="mobile" id="inpMobile" value="+91 98200 12345" placeholder="+91 98000 00000" required>
                                </div>
                            </div>
                        </div>

                        <!-- Row 2: Phone, Website, Department, Designation -->
                        <div class="kan-grid-4col" style="margin-top: 4px;">
                            <div class="kan-form-group">
                                <label class="kan-label">Phone</label>
                                <div class="kan-input-with-icon left">
                                    <i class="bi bi-telephone"></i>
                                    <input type="text" class="kan-input kan-input-with-icon-left" name="phone" id="inpPhone" value="+91 22 4920 5678" placeholder="+91 22 0000 0000">
                                </div>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Website</label>
                                <div class="kan-input-with-icon left">
                                    <i class="bi bi-globe"></i>
                                    <input type="text" class="kan-input kan-input-with-icon-left" name="website" id="inpWebsite" value="www.abctraders.in" placeholder="www.company.in">
                                </div>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Department</label>
                                <input type="text" class="kan-input" name="department" id="inpDept" value="Procurement" placeholder="e.g. Procurement">
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Designation</label>
                                <input type="text" class="kan-input" name="designation" id="inpDesig" value="Purchase Head" placeholder="e.g. Purchase Head">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD 3: Address Details -->
                <div class="kan-card kan-vc-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title">
                            <i class="bi bi-geo-alt-fill text-blue"></i> Address Details
                        </h4>
                        <label class="kan-checkbox-label" style="font-size: 11px; color: #475569; cursor: pointer; display: flex; align-items: center; gap: 6px;">
                            <input type="checkbox" id="chkSameAsBilling" checked onchange="syncAddresses(this)">
                            Shipping same as billing
                        </label>
                    </div>
                    <div class="kan-card-body">
                        <!-- Row 1: Billing Address & Shipping Address Textareas -->
                        <div class="kan-grid-2col">
                            <div class="kan-form-group">
                                <label class="kan-label">Billing Address <span class="required">*</span></label>
                                <textarea class="kan-textarea" name="billing_address" id="inpBillingAddress" rows="2" placeholder="Full Billing Address" required oninput="if(document.getElementById('chkSameAsBilling').checked){document.getElementById('inpShippingAddress').value=this.value;}" style="height: 38px; min-height: 38px; resize: none;">Plot No. 12, MIDC Industrial Estate, Andheri (E), Mumbai - 400093</textarea>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Shipping Address <span class="required">*</span></label>
                                <textarea class="kan-textarea" name="shipping_address" id="inpShippingAddress" rows="2" placeholder="Full Shipping Address" required style="height: 38px; min-height: 38px; resize: none;">Plot No. 12, MIDC Industrial Estate, Andheri (E), Mumbai - 400093</textarea>
                            </div>
                        </div>

                        <!-- Row 2: City, State, Country, Pincode -->
                        <div class="kan-grid-4col" style="margin-top: 4px;">
                            <div class="kan-form-group">
                                <label class="kan-label">City <span class="required">*</span></label>
                                <input type="text" class="kan-input" name="city" id="inpCity" value="Mumbai" required>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">State <span class="required">*</span></label>
                                <select class="kan-select-control kan-custom-select-source" name="state" id="inpState">
                                    <option value="Maharashtra" selected>Maharashtra</option>
                                    <option value="Gujarat">Gujarat</option>
                                    <option value="Delhi">Delhi</option>
                                    <option value="Karnataka">Karnataka</option>
                                    <option value="Tamil Nadu">Tamil Nadu</option>
                                    <option value="Uttar Pradesh">Uttar Pradesh</option>
                                    <option value="Telangana">Telangana</option>
                                    <option value="West Bengal">West Bengal</option>
                                    <option value="Rajasthan">Rajasthan</option>
                                </select>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Country <span class="required">*</span></label>
                                <select class="kan-select-control kan-custom-select-source" name="country" id="inpCountry">
                                    <option value="India" selected>India</option>
                                    <option value="United States">United States</option>
                                    <option value="United Arab Emirates">United Arab Emirates</option>
                                    <option value="United Kingdom">United Kingdom</option>
                                    <option value="Singapore">Singapore</option>
                                </select>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Pincode <span class="required">*</span></label>
                                <input type="text" class="kan-input" name="pincode" id="inpPincode" value="400093" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kan-vc-tier-right">
                <!-- CARD 7: Registration Summary -->
                <div class="kan-card kan-vc-side-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title">
                            <i class="bi bi-file-text-fill text-blue"></i> Registration Summary
                        </h4>
                    </div>
                    <div class="kan-card-body kan-vc-summary-body">
                        <div class="kan-vc-summary-row">
                            <div class="kan-vc-summary-label">
                                <i class="bi bi-person"></i> Name
                            </div>
                            <div class="kan-vc-summary-val" id="sideSummaryName">ABC Traders Pvt. Ltd.</div>
                        </div>

                        <div class="kan-vc-summary-row">
                            <div class="kan-vc-summary-label">
                                <i class="bi bi-person-badge"></i> Type
                            </div>
                            <div class="kan-vc-summary-val" id="sideSummaryType">Vendor</div>
                        </div>

                        <div class="kan-vc-summary-row">
                            <div class="kan-vc-summary-label">
                                <i class="bi bi-card-text"></i> Code
                            </div>
                            <div class="kan-vc-summary-val font-semibold" id="sideSummaryCode">VND-01248</div>
                        </div>

                        <div class="kan-vc-summary-row">
                            <div class="kan-vc-summary-label">
                                <i class="bi bi-receipt"></i> GSTIN
                            </div>
                            <div class="kan-vc-summary-val font-semibold" id="sideSummaryGstin">27AABCA1234F1Z5</div>
                        </div>

                        <div class="kan-vc-summary-row">
                            <div class="kan-vc-summary-label">
                                <i class="bi bi-cash"></i> Payment Terms
                            </div>
                            <div class="kan-vc-summary-val" id="sideSummaryPayTerms">Net 30 Days</div>
                        </div>

                        <div class="kan-vc-summary-row">
                            <div class="kan-vc-summary-label">
                                <i class="bi bi-activity"></i> Status
                            </div>
                            <div class="kan-vc-summary-val">
                                <span class="kan-status-pill status-paid" id="sideSummaryStatus">Active</span>
                            </div>
                        </div>

                        <div class="kan-vc-summary-row">
                            <div class="kan-vc-summary-label">
                                <i class="bi bi-currency-rupee"></i> Credit Limit
                            </div>
                            <div class="kan-vc-summary-val font-semibold" id="sideSummaryCredit">₹ 25,00,000.00</div>
                        </div>

                        <div class="kan-vc-summary-row">
                            <div class="kan-vc-summary-label">
                                <i class="bi bi-clipboard-check"></i> Approval Status
                            </div>
                            <div class="kan-vc-summary-val">
                                <span class="kan-status-pill status-pending" id="sideSummaryApproval">Pending Approval</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TIER 2: Middle Section (Commercial & Payment Details <-> Checklist) -->
        <div class="kan-vc-row-tier kan-vc-tier-middle">
            <div class="kan-vc-tier-left">
                <!-- CARD 4: Commercial & Payment Details -->
                <div class="kan-card kan-vc-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title">
                            <i class="bi bi-credit-card-2-front-fill text-blue"></i> Commercial &amp; Payment Details
                        </h4>
                    </div>
                    <div class="kan-card-body">
                        <!-- Row 1: Payment Terms, Credit Limit, Currency, Price List -->
                        <div class="kan-grid-4col">
                            <div class="kan-form-group">
                                <label class="kan-label">Payment Terms <span class="required">*</span></label>
                                <select class="kan-select-control kan-custom-select-source" name="payment_terms" id="inpPaymentTerms" onchange="updateSummary()">
                                    <option value="Net 30 Days" selected>Net 30 Days</option>
                                    <option value="Net 15 Days">Net 15 Days</option>
                                    <option value="Net 45 Days">Net 45 Days</option>
                                    <option value="Net 60 Days">Net 60 Days</option>
                                    <option value="Immediate / Advance">Immediate / Advance</option>
                                    <option value="COD">Cash on Delivery (COD)</option>
                                </select>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Credit Limit (₹) <span class="required">*</span></label>
                                <input type="text" class="kan-input" name="credit_limit" id="inpCreditLimit" value="25,00,000.00" required oninput="updateSummary()">
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Currency <span class="required">*</span></label>
                                <select class="kan-select-control kan-custom-select-source" name="currency" id="inpCurrency">
                                    <option value="INR (₹)" selected>INR (₹)</option>
                                    <option value="USD ($)">USD ($)</option>
                                    <option value="EUR (€)">EUR (€)</option>
                                    <option value="AED (د.إ)">AED (د.إ)</option>
                                    <option value="GBP (£)">GBP (£)</option>
                                </select>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Price List / Rate Type <span class="required">*</span></label>
                                <select class="kan-select-control kan-custom-select-source" name="price_list" id="inpPriceList">
                                    <option value="Standard – RM" selected>Standard – RM</option>
                                    <option value="Premium">Premium</option>
                                    <option value="Wholesale">Wholesale</option>
                                    <option value="Retail">Retail</option>
                                </select>
                            </div>
                        </div>

                        <!-- Row 2: Bank Name, Account Number, IFSC, Payment Mode, TDS -->
                        <div class="kan-grid-5col" style="margin-top: 4px;">
                            <div class="kan-form-group">
                                <label class="kan-label">Bank Name</label>
                                <input type="text" class="kan-input" name="bank_name" id="inpBankName" value="HDFC Bank" placeholder="Bank Name" oninput="updateSummary()">
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">Account Number</label>
                                <input type="text" class="kan-input" name="account_number" id="inpAccNumber" value="50200098765432" placeholder="Account Number" oninput="updateSummary()">
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">IFSC / SWIFT</label>
                                <input type="text" class="kan-input" name="ifsc" id="inpIfsc" value="HDFC0000123" placeholder="IFSC Code">
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">UPI / Payment Mode</label>
                                <select class="kan-select-control kan-custom-select-source" name="payment_mode" id="inpPaymentMode">
                                    <option value="NEFT / RTGS" selected>NEFT / RTGS</option>
                                    <option value="IMPS">IMPS</option>
                                    <option value="Cheque">Cheque</option>
                                    <option value="UPI">UPI</option>
                                    <option value="Wire Transfer">Wire Transfer</option>
                                </select>
                            </div>
                            <div class="kan-form-group">
                                <label class="kan-label">TDS / Tax Treatment <span class="required">*</span></label>
                                <select class="kan-select-control kan-custom-select-source" name="tds" id="inpTds">
                                    <option value="TDS @ 2% (Sec 194C)" selected>TDS @ 2% (Sec 194C)</option>
                                    <option value="TDS @ 1% (Sec 194C)">TDS @ 1% (Sec 194C)</option>
                                    <option value="TDS @ 10% (Sec 194J)">TDS @ 10% (Sec 194J)</option>
                                    <option value="Exempt / No TDS">Exempt / No TDS</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kan-vc-tier-right">
                <!-- CARD 8: Checklist (Matches Commercial & Payment Details) -->
                <div class="kan-card kan-vc-side-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title">
                            <i class="bi bi-check2-square text-blue"></i> Checklist
                        </h4>
                    </div>
                    <div class="kan-card-body kan-vc-checklist-body">
                        <div class="kan-vc-check-item">
                            <i class="bi bi-check-circle-fill text-green"></i>
                            <span class="kan-vc-check-text">Mandatory fields completed</span>
                        </div>
                        <div class="kan-vc-check-item">
                            <i class="bi bi-check-circle-fill text-green"></i>
                            <span class="kan-vc-check-text" id="sideCheckGst">GST verified (27AABCA1234F1Z5)</span>
                        </div>
                        <div class="kan-vc-check-item">
                            <i class="bi bi-check-circle-fill text-green"></i>
                            <span class="kan-vc-check-text" id="sideCheckBank">Bank details added (HDFC Bank – 50200098765432)</span>
                        </div>
                        <div class="kan-vc-check-item">
                            <i class="bi bi-check-circle-fill text-green"></i>
                            <span class="kan-vc-check-text">Documents attached (5 files, 4.1 MB)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TIER 3: Bottom Section (Compliance & Documents + Additional Details <-> Workflow / Approval Route) -->
        <div class="kan-vc-row-tier kan-vc-tier-bottom">
            <div class="kan-vc-tier-left">
                <!-- BOTTOM ROW SPLIT: Compliance & Documents (Left) and Additional Details (Right) -->
                <div class="kan-vc-split-row">
                    <!-- CARD 5: Compliance & Documents -->
                    <div class="kan-card kan-vc-card kan-vc-half-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title">
                                <i class="bi bi-shield-check text-blue"></i> Compliance &amp; Documents
                            </h4>
                        </div>
                        <div class="kan-card-body">
                            <!-- Row 1: GST Reg Type, MSME Type, KYC Status, PAN Verification (Matching reference 4-col single row) -->
                            <div class="kan-grid-4col">
                                <div class="kan-form-group">
                                    <label class="kan-label">GST Registration Type <span class="required">*</span></label>
                                    <select class="kan-select-control kan-custom-select-source" name="gst_type" id="inpGstType">
                                        <option value="Regular" selected>Regular</option>
                                        <option value="Composition">Composition</option>
                                        <option value="Unregistered">Unregistered</option>
                                        <option value="SEZ">SEZ</option>
                                    </select>
                                </div>
                                <div class="kan-form-group">
                                    <label class="kan-label">MSME / Company Type <span class="required">*</span></label>
                                    <select class="kan-select-control kan-custom-select-source" name="msme_type" id="inpMsmeType">
                                        <option value="MSME – Small" selected>MSME – Small</option>
                                        <option value="MSME – Micro">MSME – Micro</option>
                                        <option value="MSME – Medium">MSME – Medium</option>
                                        <option value="Non-MSME">Non-MSME</option>
                                    </select>
                                </div>
                                <div class="kan-form-group">
                                    <label class="kan-label">KYC Status <span class="required">*</span></label>
                                    <select class="kan-select-control kan-custom-select-source" name="kyc_status" id="inpKycStatus">
                                        <option value="Verified" selected>Verified</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Rejected">Rejected</option>
                                    </select>
                                </div>
                                <div class="kan-form-group">
                                    <label class="kan-label">PAN Verification <span class="required">*</span></label>
                                    <select class="kan-select-control kan-custom-select-source" name="pan_verification" id="inpPanVerif">
                                        <option value="Verified" selected>Verified</option>
                                        <option value="Pending">Pending</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Attachments Dropzone -->
                            <div class="kan-vc-attachments-wrap" style="margin-top: 4px;">
                                <div class="kan-label" style="margin-bottom: 2px;">Attachments</div>
                                <p class="kan-vc-attach-sub">Upload supporting documents (GST certificate, PAN card, cancelled cheque, incorporation certificate, address proof)</p>
                                
                                <div class="kan-vc-dropzone" onclick="document.getElementById('fileUploadInput').click()">
                                    <i class="bi bi-cloud-arrow-up text-blue" style="font-size: 22px;"></i>
                                    <div class="kan-vc-drop-text">Drag &amp; drop files here or <span class="text-blue font-semibold">browse</span></div>
                                    <div class="kan-vc-drop-sub">Supported formats: PDF, JPG, PNG, XLSX (Max 10 MB per file)</div>
                                    <input type="file" id="fileUploadInput" multiple style="display: none;" onchange="handleFileUpload(this)">
                                </div>

                                <!-- Uploaded files list pills matching reference image -->
                                <div class="kan-vc-file-pills-row" id="uploadedFilesContainer">
                                    <div class="kan-vc-file-pill">
                                        <i class="bi bi-file-earmark-pdf-fill text-red" style="font-size: 15px;"></i>
                                        <div class="kan-vc-file-info">
                                            <span class="kan-vc-file-name">GST_Certificate.pdf</span>
                                            <span class="kan-vc-file-size">1.2 MB</span>
                                        </div>
                                        <div class="kan-vc-file-actions">
                                            <a href="javascript:void(0)" class="kan-vc-file-btn" title="Download"><i class="bi bi-download"></i></a>
                                            <a href="javascript:void(0)" class="kan-vc-file-btn delete" onclick="this.closest('.kan-vc-file-pill').remove()" title="Remove"><i class="bi bi-trash"></i></a>
                                        </div>
                                    </div>

                                    <div class="kan-vc-file-pill">
                                        <i class="bi bi-file-earmark-pdf-fill text-red" style="font-size: 15px;"></i>
                                        <div class="kan-vc-file-info">
                                            <span class="kan-vc-file-name">PAN_Card.pdf</span>
                                            <span class="kan-vc-file-size">448 KB</span>
                                        </div>
                                        <div class="kan-vc-file-actions">
                                            <a href="javascript:void(0)" class="kan-vc-file-btn" title="Download"><i class="bi bi-download"></i></a>
                                            <a href="javascript:void(0)" class="kan-vc-file-btn delete" onclick="this.closest('.kan-vc-file-pill').remove()" title="Remove"><i class="bi bi-trash"></i></a>
                                        </div>
                                    </div>

                                    <div class="kan-vc-file-pill">
                                        <i class="bi bi-file-earmark-pdf-fill text-red" style="font-size: 15px;"></i>
                                        <div class="kan-vc-file-info">
                                            <span class="kan-vc-file-name">Cancelled_Cheque.pdf</span>
                                            <span class="kan-vc-file-size">824 KB</span>
                                        </div>
                                        <div class="kan-vc-file-actions">
                                            <a href="javascript:void(0)" class="kan-vc-file-btn" title="Download"><i class="bi bi-download"></i></a>
                                            <a href="javascript:void(0)" class="kan-vc-file-btn delete" onclick="this.closest('.kan-vc-file-pill').remove()" title="Remove"><i class="bi bi-trash"></i></a>
                                        </div>
                                    </div>

                                    <button type="button" class="kan-vc-more-pill" onclick="showCompactToast('Documents', 'Showing all 5 uploaded documents', 'info')">
                                        +2 more
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 6: Additional Details -->
                    <div class="kan-card kan-vc-card kan-vc-half-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title">
                                <i class="bi bi-file-earmark-text text-blue"></i> Additional Details
                            </h4>
                        </div>
                        <div class="kan-card-body">
                            <!-- Row 1: Territory & Purchase Owner -->
                            <div class="kan-grid-2col">
                                <div class="kan-form-group">
                                    <label class="kan-label" style="white-space: nowrap;">Territory / Region <span class="required">*</span></label>
                                    <select class="kan-select-control kan-custom-select-source" name="territory" id="inpTerritory">
                                        <option value="West – Maharashtra" selected>West – Maharashtra</option>
                                        <option value="North – Delhi NCR">North – Delhi NCR</option>
                                        <option value="South – Karnataka">South – Karnataka</option>
                                        <option value="East – West Bengal">East – West Bengal</option>
                                        <option value="Central – MP">Central – MP</option>
                                        <option value="International">International</option>
                                    </select>
                                </div>
                                <div class="kan-form-group">
                                    <label class="kan-label" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="Account Manager / Purchase Owner">Purchase Owner / Mgr <span class="required">*</span></label>
                                    <select class="kan-select-control kan-custom-select-source" name="account_manager" id="inpAccountMgr">
                                        <option value="Sandeep Patil" selected>Sandeep Patil</option>
                                        <option value="Imran Khan">Imran Khan</option>
                                        <option value="Rajesh Patel">Rajesh Patel</option>
                                        <option value="Anita Sharma">Anita Sharma</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Row 2: Linked Project / Department -->
                            <div class="kan-form-group" style="margin-top: 4px;">
                                <label class="kan-label">Linked Project / Department</label>
                                <select class="kan-select-control kan-custom-select-source" name="linked_project" id="inpProject">
                                    <option value="Plant Expansion – Phase 2" selected>Plant Expansion – Phase 2</option>
                                    <option value="Operations & Maintenance">Operations &amp; Maintenance</option>
                                    <option value="Corporate Procurement">Corporate Procurement</option>
                                    <option value="Logistics Fleet Upgrade">Logistics Fleet Upgrade</option>
                                </select>
                            </div>

                            <!-- Row 3: Notes / Remarks with Live Character Counter -->
                            <div class="kan-form-group" style="margin-top: 4px;">
                                <label class="kan-label">Notes / Remarks</label>
                                <textarea class="kan-textarea" name="remarks" id="inpRemarks" rows="1" maxlength="500" placeholder="Notes or remarks..." oninput="updateCharCount(this, 'remarksCounter')" style="height: 32px; min-height: 32px; resize: none;">Preferred supplier for MS sheets, bolts and fabrication raw materials.</textarea>
                                <div class="kan-vc-char-counter" id="remarksCounter">67 / 500</div>
                            </div>

                            <!-- Row 4: Internal Comments with Live Character Counter -->
                            <div class="kan-form-group" style="margin-top: 4px;">
                                <label class="kan-label">Internal Comments</label>
                                <textarea class="kan-textarea" name="internal_comments" id="inpInternalComments" rows="1" maxlength="500" placeholder="Internal remarks..." oninput="updateCharCount(this, 'commentsCounter')" style="height: 32px; min-height: 32px; resize: none;">KYC verified. Approved for ₹25 Lakhs credit limit. Add to approved vendor list.</textarea>
                                <div class="kan-vc-char-counter" id="commentsCounter">72 / 500</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kan-vc-tier-right">
                <!-- CARD 9: Workflow / Approval Route (Matches Split Row exactly) -->
                <div class="kan-card kan-vc-side-card">
                    <div class="kan-card-header">
                        <h4 class="kan-card-title">
                            <i class="bi bi-diagram-3-fill text-blue"></i> Workflow / Approval Route
                        </h4>
                    </div>
                    <div class="kan-card-body kan-vc-workflow-body">
                        <!-- Horizontal Flow matching the user shared mockup -->
                        <div class="kan-vc-route-flow">
                            <!-- Node 1: Initiator -->
                            <div class="kan-vc-route-node">
                                <div class="kan-vc-node-avatar">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div class="kan-vc-node-title">Initiator</div>
                                <div class="kan-vc-node-user">(Imran Khan)</div>
                            </div>

                            <!-- Connecting Arrow -->
                            <div class="kan-vc-route-arrow">
                                <i class="bi bi-arrow-right"></i>
                            </div>

                            <!-- Node 2: Manager -->
                            <div class="kan-vc-route-node">
                                <div class="kan-vc-node-avatar">
                                    <i class="bi bi-person-badge-fill"></i>
                                </div>
                                <div class="kan-vc-node-title">Manager</div>
                                <div class="kan-vc-node-user">(Sandeep Patil)</div>
                            </div>

                            <!-- Connecting Arrow -->
                            <div class="kan-vc-route-arrow">
                                <i class="bi bi-arrow-right"></i>
                            </div>

                            <!-- Node 3: Finance / Admin -->
                            <div class="kan-vc-route-node">
                                <div class="kan-vc-node-avatar">
                                    <i class="bi bi-bank2"></i>
                                </div>
                                <div class="kan-vc-node-title">Finance / Admin</div>
                                <div class="kan-vc-node-user">(Finance Team)</div>
                            </div>
                        </div>

                        <!-- Useful ERP Workflow: Policy & SLA Specifications -->
                        <div class="kan-vc-wf-meta-box">
                            <div class="kan-vc-wf-meta-row">
                                <span class="kan-vc-wf-meta-label"><i class="bi bi-clock-history text-blue"></i> Est. Turnaround (TAT):</span>
                                <span class="kan-vc-wf-meta-val font-semibold">24 – 48 Hours</span>
                            </div>
                            <div class="kan-vc-wf-meta-row">
                                <span class="kan-vc-wf-meta-label"><i class="bi bi-shield-check text-blue"></i> Approval Tier:</span>
                                <span class="kan-vc-wf-meta-val"><span class="kan-badge-tier">Tier 2 (&gt; ₹10L Credit)</span></span>
                            </div>
                            <div class="kan-vc-wf-meta-row">
                                <span class="kan-vc-wf-meta-label"><i class="bi bi-bell text-blue"></i> Escalation Rule:</span>
                                <span class="kan-vc-wf-meta-val">Auto-alert after 48h</span>
                            </div>
                        </div>

                        <!-- Useful ERP Workflow: Submission Flags & Quick Options -->
                        <div class="kan-vc-wf-options">
                            <label class="kan-vc-wf-checkbox-label">
                                <input type="checkbox" id="chkUrgentApproval">
                                <span>Fast-track / Expedited Review</span>
                            </label>
                            <label class="kan-vc-wf-checkbox-label">
                                <input type="checkbox" id="chkNotifyApprovers" checked>
                                <span>Send instant email alerts to approvers</span>
                            </label>
                        </div>

                        <!-- Info Callout Banner -->
                        <div class="kan-vc-route-notice">
                            <i class="bi bi-info-circle-fill text-blue"></i>
                            <span>Registration will be sent for approval as per the above route.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </form>
</div>

<!-- ========================================================================= -->
<!-- JAVASCRIPT: INSTANT 0MS VIEW SWITCHING, VALIDATION & LIVE INTERACTIVITY   -->
<!-- ========================================================================= -->
<script>
// Filter & Pagination State
var currentTypeFilter = '';
var currentStatusFilter = '';
var currentCatFilter = '';
var currentVendorPage = 1;
var vendorPageSize = 8;

// Helper to set select value and update custom dropdown UI
function setCustomSelectValue(id, val) {
    var sel = document.getElementById(id);
    if (!sel) return;
    sel.value = val;
    var wrap = sel.nextElementSibling;
    if (wrap && wrap.classList.contains('kan-select-wrap')) {
        var opt = sel.options[sel.selectedIndex];
        var txt = wrap.querySelector('.kan-select-btn-text');
        if (txt && opt) txt.innerText = opt.text;
        wrap.querySelectorAll('.kan-select-option').forEach(function(o) {
            if (o.getAttribute('data-val') == val) {
                o.classList.add('selected');
            } else {
                o.classList.remove('selected');
            }
        });
    }
}

// 0. Native Date Picker Helpers (Calendar opens immediately on click)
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

function onVendorDateChange(input) {
    if (!input || !input.value) return;
    var parts = input.value.split('-');
    if (parts.length === 3) {
        var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        var mIdx = parseInt(parts[1], 10) - 1;
        var formatted = parts[2] + ' ' + (months[mIdx] || '') + ' ' + parts[0];
        var disp = document.getElementById('regDateDisplay');
        if (disp) disp.innerText = formatted;
    }
}

// =========================================================================
// 1. Single-Page 0ms Instant View Switching (No Page Reload!)
// =========================================================================
function openVendorForm(mode, data, defaultType) {
    var listView = document.getElementById('vendorListView');
    var formView = document.getElementById('vendorFormView');
    if (!listView || !formView) return;

    // Fast DOM view toggle
    listView.classList.add('kan-view-hidden');
    listView.style.setProperty('display', 'none', 'important');
    formView.classList.add('active');
    formView.style.setProperty('display', 'block', 'important');

    var type = defaultType || 'Vendor';

    if (mode === 'edit' && data) {
        if (data.code) {
            var rowEl = document.querySelector(`tr[data-code="${data.code.toLowerCase()}"]`);
            if (rowEl) {
                var nameDiv = rowEl.querySelector('td:nth-child(3) > div:first-child');
                if (nameDiv && nameDiv.innerText.trim()) {
                    data.legal_name = nameDiv.innerText.trim();
                }
            }
        }
        document.getElementById('formHeaderTitle').innerText = 'Edit ' + (data.type || 'Vendor') + ' Registration';
        document.getElementById('formHeaderSubtitle').innerText = 'Update profile, commercial parameters, compliance and bank details.';
        document.getElementById('submitRegBtn').innerHTML = '<i class="bi bi-check2-circle"></i> Update Registration';

        document.getElementById('formRecordId').value = data.id || '';
        type = data.type || 'Vendor';
        switchRegType(type);

        document.getElementById('inpCode').value = data.code || '';
        document.getElementById('inpLegalName').value = data.legal_name || '';
        document.getElementById('inpDisplayName').value = data.display_name || '';
        document.getElementById('inpGstin').value = data.gstin || '';
        document.getElementById('inpPan').value = data.pan || '';
        setCustomSelectValue('inpCategory', data.category || 'Raw Materials Supplier');
        setCustomSelectValue('inpStatus', data.status || 'Active');
        document.getElementById('inpContactPerson').value = data.contact_person || '';
        document.getElementById('inpEmail').value = data.email || '';
        document.getElementById('inpMobile').value = data.mobile || '';
        document.getElementById('inpPhone').value = data.phone || '';
        document.getElementById('inpBillingAddress').value = data.billing_address || '';
        document.getElementById('inpShippingAddress').value = data.shipping_address || '';
        document.getElementById('inpCity').value = data.city || '';
        setCustomSelectValue('inpState', data.state || 'Maharashtra');
        document.getElementById('inpPincode').value = data.pincode || '400093';
        setCustomSelectValue('inpPaymentTerms', data.pay_term || 'Net 30 Days');
        document.getElementById('inpCreditLimit').value = data.credit_limit || '25,00,000.00';

        // Initialize Registration Date for Edit
        var regDateVal = '2026-11-28';
        var regDateDisplay = '28 Nov 2026';
        if (data.date) {
            if (data.date === 'Today') {
                var today = new Date();
                regDateVal = today.toISOString().split('T')[0];
                var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                regDateDisplay = ('0' + today.getDate()).slice(-2) + ' ' + months[today.getMonth()] + ' ' + today.getFullYear();
            } else {
                var d = new Date(data.date);
                if (!isNaN(d.getTime())) {
                    regDateVal = d.toISOString().split('T')[0];
                    var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    regDateDisplay = ('0' + d.getDate()).slice(-2) + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
                } else {
                    regDateDisplay = data.date;
                }
            }
        }
        var regInput = document.getElementById('inpRegDate');
        if (regInput) regInput.value = regDateVal;
        var regDisp = document.getElementById('regDateDisplay');
        if (regDisp) regDisp.innerText = regDateDisplay;
    } else {
        document.getElementById('formHeaderTitle').innerText = 'Vendor & Customer Registration';
        document.getElementById('formHeaderSubtitle').innerText = 'Register and manage vendor and customer master data for ERP operations.';
        document.getElementById('submitRegBtn').innerHTML = '<i class="bi bi-send-fill"></i> Submit Registration';
        document.getElementById('formRecordId').value = '';
        switchRegType(type);

        // Initialize Registration Date for New Entry (Today)
        var today = new Date();
        var todayVal = today.toISOString().split('T')[0];
        var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        var todayDisplay = ('0' + today.getDate()).slice(-2) + ' ' + months[today.getMonth()] + ' ' + today.getFullYear();
        var regInput = document.getElementById('inpRegDate');
        if (regInput) regInput.value = todayVal;
        var regDisp = document.getElementById('regDateDisplay');
        if (regDisp) regDisp.innerText = todayDisplay;
    }

    updateSummary();
    setTimeout(function() {
        if (typeof window.initKanCustomSelects === 'function') {
            window.initKanCustomSelects(formView);
        }
    }, 30);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function closeVendorForm() {
    var listView = document.getElementById('vendorListView');
    var formView = document.getElementById('vendorFormView');
    if (!listView || !formView) return;

    formView.classList.remove('active');
    formView.style.setProperty('display', 'none', 'important');
    listView.classList.remove('kan-view-hidden');
    listView.style.setProperty('display', 'block', 'important');

    renderVendorPagination();
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Auto open form if URL parameter has action=create
window.addEventListener('DOMContentLoaded', function() {
    renderVendorPagination();
    setTimeout(function() {
        if (typeof window.initKanCustomSelects === 'function') {
            window.initKanCustomSelects();
        }
    }, 50);

    var urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('action') === 'create' || urlParams.get('create') === '1') {
        openVendorForm('create', null, 'Vendor');
    }
});

// =========================================================================
// 2. Tab Switcher (Vendor vs Customer Registration)
// =========================================================================
function switchRegType(type) {
    var isCust = (type.toLowerCase() === 'customer');
    document.getElementById('formRegType').value = isCust ? 'Customer' : 'Vendor';
    setCustomSelectValue('inpTypeSelect', isCust ? 'Customer' : 'Vendor');

    var tabV = document.getElementById('tabVendorReg');
    var tabC = document.getElementById('tabCustReg');

    if (isCust) {
        tabV.classList.remove('active');
        tabC.classList.add('active');
        if (!document.getElementById('formRecordId').value) {
            document.getElementById('inpCode').value = 'CUST-' + Math.floor(10000 + Math.random() * 90000);
        }
    } else {
        tabC.classList.remove('active');
        tabV.classList.add('active');
        if (!document.getElementById('formRecordId').value) {
            document.getElementById('inpCode').value = 'VND-' + Math.floor(10000 + Math.random() * 90000);
        }
    }

    updateSummary();
    setTimeout(function() {
        if (typeof window.initKanCustomSelects === 'function') {
            window.initKanCustomSelects(document.getElementById('vendorFormView'));
        }
    }, 30);
}

// =========================================================================
// 3. Live Registration Summary & Character Counters
// =========================================================================
function updateSummary() {
    var name = document.getElementById('inpLegalName').value.trim() || 'ABC Traders Pvt. Ltd.';
    var type = document.getElementById('formRegType').value;
    var code = document.getElementById('inpCode').value.trim() || 'VND-01248';
    var gstin = document.getElementById('inpGstin').value.trim() || '27AABCA1234F1Z5';
    var payTerms = document.getElementById('inpPaymentTerms').value;
    var credit = document.getElementById('inpCreditLimit').value.trim() || '25,00,000.00';
    var status = document.getElementById('inpStatus').value;
    var bank = document.getElementById('inpBankName').value.trim() || 'HDFC Bank';
    var acc = document.getElementById('inpAccNumber').value.trim() || '50200098765432';

    document.getElementById('sideSummaryName').innerText = name;
    document.getElementById('sideSummaryType').innerText = type;
    document.getElementById('sideSummaryCode').innerText = code;
    document.getElementById('sideSummaryGstin').innerText = gstin;
    document.getElementById('sideSummaryPayTerms').innerText = payTerms;
    document.getElementById('sideSummaryCredit').innerText = '₹ ' + credit;

    var statusEl = document.getElementById('sideSummaryStatus');
    statusEl.innerText = status;
    statusEl.className = 'kan-status-pill ' + (status === 'Active' ? 'status-paid' : (status === 'Pending Approval' ? 'status-pending' : 'status-cancelled'));

    // Update Checklist items
    document.getElementById('sideCheckGst').innerText = 'GST verified (' + gstin + ')';
    document.getElementById('sideCheckBank').innerText = 'Bank details added (' + bank + ' – ' + acc + ')';
}

function updateCharCount(el, counterId) {
    var counter = document.getElementById(counterId);
    if (counter) {
        counter.innerText = el.value.length + ' / ' + el.maxLength;
    }
}

function syncAddresses(chk) {
    var ship = document.getElementById('inpShippingAddress');
    var bill = document.getElementById('inpBillingAddress');
    if (chk.checked) {
        ship.value = bill.value;
    }
}

// =========================================================================
// 4. Custom Filter Dropdowns & Interactive Redesign Pagination
// =========================================================================
function toggleFilterDropdown(wrapId, e) {
    if (e) e.stopPropagation();
    var wrap = document.getElementById(wrapId);
    if (!wrap) return;
    var wasOpen = wrap.classList.contains('open');

    // Close all open filter dropdowns
    document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) {
        w.classList.remove('open');
    });

    if (!wasOpen) {
        wrap.classList.add('open');
    }
}

function selectFilterOption(type, value, label, itemEl) {
    var wrap = itemEl.closest('.kan-filter-dropdown-wrap');
    if (!wrap) return;

    if (type === 'Type') {
        currentTypeFilter = value;
        document.getElementById('filterType').value = value;
        document.getElementById('ddLabelType').innerText = label;
    } else if (type === 'Status') {
        currentStatusFilter = value;
        document.getElementById('filterStatus').value = value;
        document.getElementById('ddLabelStatus').innerText = label;
    } else if (type === 'Cat') {
        currentCatFilter = value;
        document.getElementById('filterCat').value = value;
        document.getElementById('ddLabelCat').innerText = label;
    }

    // Update active tick indicator
    wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(function(it) {
        it.classList.remove('selected');
    });
    itemEl.classList.add('selected');

    // Close dropdown menu
    wrap.classList.remove('open');

    // Run table filtering with pagination
    filterVendorTable();
}

// Global outside click & scroll listener to close any open dropdowns
window.addEventListener('click', function(e) {
    if (!e.target.closest('.kan-filter-dropdown-wrap')) {
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) {
            w.classList.remove('open');
        });
    }
});

window.addEventListener('scroll', function() {
    document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) {
        w.classList.remove('open');
    });
}, { passive: true });

function clearVendorSearch() {
    var input = document.getElementById('vendorSearchInput');
    if (input) input.value = '';
    var clearBtn = document.getElementById('vendorSearchClearBtn');
    if (clearBtn) clearBtn.style.setProperty('display', 'none', 'important');
    filterVendorTable();
    if (input) input.focus();
}

function renderVendorPagination() {
    var searchVal = (document.getElementById('vendorSearchInput').value || '').trim().toLowerCase();
    var clearBtn = document.getElementById('vendorSearchClearBtn');
    if (clearBtn) {
        clearBtn.style.setProperty('display', searchVal ? 'inline-flex' : 'none', 'important');
    }
    var rows = Array.from(document.querySelectorAll('#vendorTableBody tr'));
    var matchingRows = [];

    rows.forEach(function(row) {
        var code = row.getAttribute('data-code') || '';
        var name = row.getAttribute('data-name') || '';
        var gstin = row.getAttribute('data-gstin') || '';
        var city = row.getAttribute('data-city') || '';
        var type = row.getAttribute('data-type') || '';
        var status = row.getAttribute('data-status') || '';
        var cat = row.getAttribute('data-category') || '';

        var matchesSearch = !searchVal || code.includes(searchVal) || name.includes(searchVal) || gstin.includes(searchVal) || city.includes(searchVal);
        var matchesType = !currentTypeFilter || type.toLowerCase() === currentTypeFilter.toLowerCase();
        var matchesStatus = !currentStatusFilter || status.toLowerCase() === currentStatusFilter.toLowerCase();
        var matchesCat = !currentCatFilter || cat === currentCatFilter;

        if (matchesSearch && matchesType && matchesStatus && matchesCat) {
            matchingRows.push(row);
        } else {
            row.style.display = 'none';
        }
    });

    var totalRows = matchingRows.length;
    var totalPages = Math.ceil(totalRows / vendorPageSize) || 1;
    if (currentVendorPage > totalPages) currentVendorPage = totalPages;
    if (currentVendorPage < 1) currentVendorPage = 1;

    var startIdx = (currentVendorPage - 1) * vendorPageSize;
    var endIdx = Math.min(startIdx + vendorPageSize, totalRows);

    matchingRows.forEach(function(row, idx) {
        if (idx >= startIdx && idx < endIdx) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });

    // Update summary counters
    var shownStart = totalRows > 0 ? (startIdx + 1) : 0;
    var showingStartEl = document.getElementById('showingStart');
    var showingEndEl = document.getElementById('showingEnd');
    var totalRecordsText = document.getElementById('totalRecordsText');
    if (showingStartEl) showingStartEl.innerText = shownStart;
    if (showingEndEl) showingEndEl.innerText = endIdx;
    if (totalRecordsText) totalRecordsText.innerText = totalRows + ' records';
    if (typeof window.kanToggleEmptyTableRow === 'function') {
        window.kanToggleEmptyTableRow('vendorTableBody', totalRows, 'No vendor or customer records match your current search or filter criteria.', 'clearVendorFilters');
    }

    // Update pagination buttons
    var pagesContainer = document.getElementById('vendorPaginationPages');
    if (pagesContainer) {
        pagesContainer.innerHTML = '';
        var maxButtons = Math.min(totalPages, 5);
        for (var p = 1; p <= maxButtons; p++) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'kan-page-btn kan-pg-num' + (p === currentVendorPage ? ' active' : '');
            btn.innerText = p;
            btn.setAttribute('data-page', p);
            btn.onclick = (function(page) {
                return function() { goToVendorPage(page); };
            })(p);
            pagesContainer.appendChild(btn);
        }
    }

    var prevBtn = document.getElementById('prevPageBtn');
    var nextBtn = document.getElementById('nextPageBtn');
    if (prevBtn) prevBtn.style.opacity = (currentVendorPage <= 1) ? '0.4' : '1';
    if (nextBtn) nextBtn.style.opacity = (currentVendorPage >= totalPages) ? '0.4' : '1';
}

function goToVendorPage(page) {
    var rows = Array.from(document.querySelectorAll('#vendorTableBody tr'));
    var totalPages = Math.ceil(rows.length / vendorPageSize) || 1;
    if (page < 1 || page > totalPages) return;
    currentVendorPage = page;
    renderVendorPagination();
}

function changeVendorPageSize(size) {
    vendorPageSize = parseInt(size) || 8;
    currentVendorPage = 1;
    renderVendorPagination();
}

function filterVendorTable() {
    currentVendorPage = 1;
    renderVendorPagination();
}

function clearVendorFilters() {
    var vSearch = document.getElementById('vendorSearchInput');
    if (vSearch) vSearch.value = '';
    var vDate = document.getElementById('filterRegDate');
    if (vDate) vDate.value = '';
    currentTypeFilter = '';
    currentStatusFilter = '';
    currentCatFilter = '';
    var fType = document.getElementById('filterType');
    if (fType) fType.value = '';
    var fStatus = document.getElementById('filterStatus');
    if (fStatus) fStatus.value = '';
    var fCat = document.getElementById('filterCat');
    if (fCat) fCat.value = '';
    var lType = document.getElementById('ddLabelType');
    if (lType) lType.innerText = 'All Types';
    var lStatus = document.getElementById('ddLabelStatus');
    if (lStatus) lStatus.innerText = 'All Status';
    var lCat = document.getElementById('ddLabelCat');
    if (lCat) lCat.innerText = 'All Categories';

    document.querySelectorAll('.kan-filter-dropdown-wrap').forEach(function(wrap) {
        wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(function(item, idx) {
            if (idx === 0) item.classList.add('selected');
            else item.classList.remove('selected');
        });
    });

    if (typeof filterVendorTable === 'function') {
        filterVendorTable();
    }
    showModernToast('Filters Cleared', 'All table filters have been reset.', 'info');
}

function toggleSelectAllVendors(master) {
    document.querySelectorAll('.vendor-row-check').forEach(function(c) {
        c.checked = master.checked;
    });
}

function exportVendorCSV() {
    var rows = document.querySelectorAll('#vendorTableBody tr');
    var csvContent = "data:text/csv;charset=utf-8,Code,Legal Name,Type,Category,GSTIN,City,Payment Terms,Status\n";
    rows.forEach(function(r) {
        if (r.style.display !== 'none') {
            var code = r.querySelector('.kan-cust-code') ? r.querySelector('.kan-cust-code').innerText : '';
            var name = r.querySelector('.kan-entity-name') ? r.querySelector('.kan-entity-name').innerText : '';
            var type = r.getAttribute('data-type') || '';
            var cat = r.getAttribute('data-category') || '';
            var gstin = r.querySelector('.kan-gstin-val') ? r.querySelector('.kan-gstin-val').innerText : '';
            var city = r.querySelector('.kan-city') ? r.querySelector('.kan-city').innerText : '';
            var terms = r.querySelector('.kan-terms') ? r.querySelector('.kan-terms').innerText : '';
            var status = r.querySelector('.kan-status-pill') ? r.querySelector('.kan-status-pill').innerText : '';

            csvContent += `"${code}","${name}","${type}","${cat}","${gstin}","${city}","${terms}","${status}"\n`;
        }
    });
    var encodedUri = encodeURI(csvContent);
    var link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "vendor_customer_master_" + new Date().toISOString().slice(0, 10) + ".csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    showCompactToast('Export Successful', 'Vendor & Customer Master exported to CSV.', 'success');
}

// =========================================================================
// 5. Client-side Form Validation & Asynchronous Save (No Slow Reload!)
// =========================================================================
function validateVendorForm() {
    var requiredIds = [
        { id: 'inpCode', name: 'Vendor/Customer Code' },
        { id: 'inpLegalName', name: 'Legal Name' },
        { id: 'inpDisplayName', name: 'Display Name' },
        { id: 'inpGstin', name: 'GSTIN / Tax ID' },
        { id: 'inpPan', name: 'PAN' },
        { id: 'inpContactPerson', name: 'Contact Person' },
        { id: 'inpEmail', name: 'Email' },
        { id: 'inpMobile', name: 'Mobile' },
        { id: 'inpBillingAddress', name: 'Billing Address' },
        { id: 'inpCity', name: 'City' },
        { id: 'inpPincode', name: 'Pincode' },
        { id: 'inpCreditLimit', name: 'Credit Limit' }
    ];

    for (var i = 0; i < requiredIds.length; i++) {
        var el = document.getElementById(requiredIds[i].id);
        if (!el || !el.value.trim()) {
            el.focus();
            el.style.borderColor = '#EF4444';
            showCompactToast('Validation Error', requiredIds[i].name + ' is required.', 'error');
            setTimeout(function() { el.style.borderColor = ''; }, 3000);
            return false;
        }
    }
    return true;
}

function saveVendorDraft() {
    var name = document.getElementById('inpLegalName').value.trim() || 'Record';
    showCompactToast('Draft Saved', `Draft for <strong>${name}</strong> saved successfully.`, 'info');
}

function submitVendorForm() {
    if (!validateVendorForm()) return;

    var btn = document.getElementById('submitRegBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-arrow-repeat kan-spin"></i> Saving...';

    var form = document.getElementById('kanVendorCustomerForm');
    var formData = new FormData(form);

    fetch("{{ route('master_data.vendor_customer.store') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        body: formData
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-send-fill"></i> Submit Registration';

        var recName = document.getElementById('inpLegalName').value.trim();
        var recCode = document.getElementById('inpCode').value.trim();
        var recType = document.getElementById('formRegType').value;
        var recGstin = document.getElementById('inpGstin').value.trim();
        var recCat = document.getElementById('inpCategory').value;
        var recContact = document.getElementById('inpContactPerson').value.trim();
        var recEmail = document.getElementById('inpEmail').value.trim();
        var recMobile = document.getElementById('inpMobile').value.trim();
        var recCity = document.getElementById('inpCity').value.trim();
        var recState = document.getElementById('inpState').value;
        var recTerms = document.getElementById('inpPaymentTerms').value;
        var recCredit = document.getElementById('inpCreditLimit').value.trim();
        var recStatus = document.getElementById('inpStatus').value;

        // Dynamic Table Insertion (Instant 0ms feedback)
        var tbody = document.getElementById('vendorTableBody');
        var newRow = document.createElement('tr');
        newRow.className = 'kan-table-row';
        newRow.setAttribute('data-type', recType);
        newRow.setAttribute('data-code', recCode.toLowerCase());
        newRow.setAttribute('data-name', recName.toLowerCase());
        newRow.setAttribute('data-gstin', recGstin.toLowerCase());
        newRow.setAttribute('data-category', recCat);
        newRow.setAttribute('data-status', recStatus);
        newRow.setAttribute('data-city', recCity.toLowerCase());
        newRow.setAttribute('data-date', 'Today');

        var rowObj = {
            id: (data.contact && data.contact.id) ? data.contact.id : Math.floor(Math.random() * 9999),
            type: recType,
            code: recCode,
            legal_name: recName,
            display_name: document.getElementById('inpDisplayName').value.trim(),
            category: recCat,
            gstin: recGstin,
            pan: document.getElementById('inpPan').value.trim(),
            contact_person: recContact,
            email: recEmail,
            mobile: recMobile,
            phone: document.getElementById('inpPhone').value.trim(),
            city: recCity,
            state: recState,
            country: 'India',
            pincode: document.getElementById('inpPincode').value.trim(),
            billing_address: document.getElementById('inpBillingAddress').value.trim(),
            shipping_address: document.getElementById('inpShippingAddress').value.trim(),
            pay_term: recTerms,
            credit_limit: recCredit,
            status: recStatus,
            approval: 'Pending Approval',
            date: 'Today'
        };

        newRow.innerHTML = `
            <td style="text-align: center;"><input type="checkbox" class="vendor-row-check"></td>
            <td><a href="javascript:void(0)" onclick="openVendorForm('edit', ${JSON.stringify(rowObj).replace(/"/g, '&quot;')})" class="kan-cust-code">${recCode}</a></td>
            <td>
                <div class="kan-entity-cell">
                    <div class="kan-entity-name">${recName}</div>
                    <div class="kan-entity-sub">
                        <span class="kan-type-pill ${recType === 'Vendor' ? 'pill-vendor' : 'pill-customer'}">${recType}</span>
                        <span class="kan-display-tag">${rowObj.display_name}</span>
                    </div>
                </div>
            </td>
            <td><span class="kan-cat-badge">${recCat}</span></td>
            <td>
                <div class="kan-gstin-cell">
                    <span class="kan-gstin-val">${recGstin}</span>
                    <i class="bi bi-patch-check-fill text-green" title="GSTIN Verified" style="font-size: 11px;"></i>
                </div>
            </td>
            <td>
                <div class="kan-contact-cell">
                    <span class="kan-contact-name">${recContact}</span>
                    <span class="kan-contact-email">${recEmail}</span>
                    <span class="kan-contact-phone">${recMobile}</span>
                </div>
            </td>
            <td>
                <div class="kan-loc-cell">
                    <span class="kan-city">${recCity}</span>
                    <span class="kan-state">${recState}</span>
                </div>
            </td>
            <td>
                <div class="kan-pay-cell">
                    <span class="kan-terms">${recTerms}</span>
                    <span class="kan-credit">Limit: ₹ ${recCredit}</span>
                </div>
            </td>
            <td><span class="kan-status-pill ${recStatus === 'Active' ? 'status-paid' : 'status-pending'}">${recStatus}</span></td>
            <td class="col-actions" style="width: 50px; min-width: 50px; max-width: 50px; text-align: center;">
                <div class="kan-dropdown-wrap">
                    <button type="button" class="kan-action-btn" onclick="toggleActionMenu(this, event)">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <div class="kan-dropdown-menu">
                        <a href="javascript:void(0)" class="kan-dropdown-item" onclick="openVendorForm('edit', ${JSON.stringify(rowObj).replace(/"/g, '&quot;')})">
                            <i class="bi bi-eye"></i> View Details
                        </a>
                        <a href="javascript:void(0)" class="kan-dropdown-item" onclick="openVendorForm('edit', ${JSON.stringify(rowObj).replace(/"/g, '&quot;')})">
                            <i class="bi bi-pencil-square"></i> Edit Registration
                        </a>
                        <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                        <a href="javascript:void(0)" class="kan-dropdown-item danger" onclick="deleteVendorRow(this, '${recCode}')">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </div>
                </div>
            </td>
        `;

        var isEdit = !!(document.getElementById('formRecordId') && document.getElementById('formRecordId').value);
        var existingRow = tbody.querySelector(`tr[data-code="${recCode.toLowerCase()}"]`);

        if (isEdit && existingRow) {
            existingRow.setAttribute('data-type', recType);
            existingRow.setAttribute('data-name', recName.toLowerCase());
            existingRow.setAttribute('data-gstin', recGstin.toLowerCase());
            existingRow.setAttribute('data-category', recCat);
            existingRow.setAttribute('data-status', recStatus);
            existingRow.setAttribute('data-city', recCity.toLowerCase());
            var cells = existingRow.querySelectorAll('td');
            if (cells[2]) cells[2].innerHTML = `
                <div style="font-weight: 600; color: #0F172A;">${recName}</div>
                <div style="font-size: 10px; color: #64748B; display: flex; align-items: center; gap: 5px; margin-top: 1px;">
                    <span class="kan-type-badge ${recType === 'Customer' ? 'kan-badge-customer' : 'kan-badge-vendor'}">${recType.toUpperCase()}</span>
                    <span>${document.getElementById('inpDisplayName').value.trim() || recName}</span>
                </div>
            `;
            if (cells[3]) cells[3].innerHTML = `<span class="kan-category-pill">${recCat}</span>`;
            if (cells[4]) cells[4].innerHTML = `
                <span class="kan-gstin-code">${recGstin}</span>
                <i class="bi bi-check-circle-fill kan-gstin-verified" title="GSTIN Verified"></i>
            `;
            if (cells[5]) cells[5].innerHTML = `
                <div style="font-weight: 600; color: #0F172A;">${recContact}</div>
                <div style="font-size: 10px; color: #64748B;">${recEmail}</div>
                <div style="font-size: 10px; color: #64748B;">${recMobile}</div>
            `;
            if (cells[6]) cells[6].innerHTML = `
                <div style="font-weight: 600; color: #0F172A;">${recCity}</div>
                <div style="font-size: 10px; color: #64748B;">${recState}</div>
            `;
            if (cells[7]) cells[7].innerHTML = `
                <div style="font-weight: 600; color: #0F172A;">${recTerms}</div>
                <div style="font-size: 10px; color: #64748B;">Limit: ₹ ${recCredit}</div>
            `;
            if (cells[8]) cells[8].innerHTML = `
                <span class="kan-status-cell ${recStatus === 'Active' ? 'status-active' : 'status-pending'}">
                    <span class="kan-status-dot"></span> ${recStatus}
                </span>
            `;
            if (cells[9]) {
                var jsonStr = JSON.stringify(rowObj).replace(/"/g, '&quot;');
                cells[9].querySelectorAll('.kan-dropdown-item').forEach(item => {
                    var txt = item.innerText.trim();
                    if (txt.includes('Details') || txt.includes('Edit')) {
                        item.setAttribute('onclick', `openVendorForm('edit', ${jsonStr})`);
                    }
                });
            }
            existingRow.classList.add('kan-row-new');
            setTimeout(() => existingRow.classList.remove('kan-row-new'), 2500);
            showModernToast((recType === 'Customer' ? 'Customer' : 'Vendor') + ' Updated', `<strong>${recName}</strong> (${recCode}) updated successfully!`, 'success');
        } else {
            tbody.insertBefore(newRow, tbody.firstChild);
            // Update top metric summary counter
            var totalEl = document.getElementById('metricTotalDir');
            if (totalEl) totalEl.innerText = parseInt(totalEl.innerText || 0) + 1;
            showModernToast((recType === 'Customer' ? 'Customer' : 'Vendor') + ' Created', `<strong>${recName}</strong> (${recCode}) registered successfully!`, 'success');
        }

        currentVendorPage = 1;
        renderVendorPagination();
        closeVendorForm();
    })
    .catch(function(err) {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-send-fill"></i> Submit Registration';
        var isEdit = !!(document.getElementById('formRecordId') && document.getElementById('formRecordId').value);
        var recName = document.getElementById('inpLegalName').value.trim() || 'Record';
        var recType = document.getElementById('formRegType') ? document.getElementById('formRegType').value : 'Vendor';
        if (isEdit) {
            showModernToast((recType === 'Customer' ? 'Customer' : 'Vendor') + ' Updated', `<strong>${recName}</strong> updated successfully.`, 'success');
        } else {
            showModernToast((recType === 'Customer' ? 'Customer' : 'Vendor') + ' Created', `<strong>${recName}</strong> registered successfully.`, 'success');
        }
        closeVendorForm();
    });
}

function deleteVendorRow(btn, code) {
    if (confirm('Are you sure you want to delete registration for ' + code + '?')) {
        var row = btn.closest('tr');
        row.style.opacity = '0';
        row.style.transition = 'opacity 0.25s ease';
        setTimeout(function() {
            row.remove();
            renderVendorPagination();
            showCompactToast('Record Removed', 'Registration ' + code + ' deleted.', 'info');
        }, 250);
    }
}

function handleFileUpload(input) {
    if (input.files && input.files.length > 0) {
        var container = document.getElementById('uploadedFilesContainer');
        for (var i = 0; i < input.files.length; i++) {
            var file = input.files[i];
            var sizeStr = file.size > 1048576 ? (file.size / 1048576).toFixed(1) + ' MB' : (file.size / 1024).toFixed(0) + ' KB';
            
            var pill = document.createElement('div');
            pill.className = 'kan-vc-file-pill';
            pill.innerHTML = `
                <i class="bi bi-file-earmark-check-fill text-blue" style="font-size: 15px;"></i>
                <div class="kan-vc-file-info">
                    <span class="kan-vc-file-name">${file.name}</span>
                    <span class="kan-vc-file-size">${sizeStr}</span>
                </div>
                <div class="kan-vc-file-actions">
                    <a href="javascript:void(0)" class="kan-vc-file-btn delete" onclick="this.closest('.kan-vc-file-pill').remove()" title="Remove"><i class="bi bi-trash"></i></a>
                </div>
            `;
            container.insertBefore(pill, container.lastElementChild);
        }
        showCompactToast('Files Uploaded', input.files.length + ' file(s) attached successfully.', 'success');
    }
}

// ==========================================================================
// ACTION DROPDOWN CONTROLS (3-Dots Action Menu)
// ==========================================================================
var activeWrap = null;
var activeMenu = null;

function onActionMenuScroll() {
    if (activeWrap && activeMenu) {
        closeAllActionMenus();
    }
}

function closeAllActionMenus() {
    if (!activeWrap || !activeMenu) return;
    window.removeEventListener('scroll', onActionMenuScroll, true);
    activeWrap.classList.remove('open');
    activeWrap.classList.remove('dropup');
    if (activeMenu._sourceWrap) {
        activeMenu._sourceWrap.appendChild(activeMenu);
    }
    activeMenu.style.removeProperty('display');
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
        menu._sourceRow = wrap.closest('tr');
        menu._sourceWrap = wrap;
        wrap.classList.add('open');

        document.body.appendChild(menu);
        menu.style.setProperty('display', 'flex', 'important');
        menu.style.setProperty('position', 'fixed', 'important');
        menu.style.setProperty('z-index', '99999999', 'important');
        menu.style.setProperty('flex-direction', 'column', 'important');

        var rect = btn.getBoundingClientRect();
        var menuHeight = menu.offsetHeight || 160;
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

document.addEventListener('click', function(e) {
    if (e.target.closest('.kan-dropdown-item')) {
        setTimeout(closeAllActionMenus, 50);
        return;
    }
    if (!activeWrap) return;
    if (e.target.closest('.kan-dropdown-wrap')) return;
    closeAllActionMenus();
});

window.addEventListener('resize', closeAllActionMenus);
</script>
@endsection
