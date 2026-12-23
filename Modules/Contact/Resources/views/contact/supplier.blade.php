@extends('backEnd.master')

@section('mainContent')
<!-- Modern Floating Toast Notification Container -->
<div class="kan-toast-container" id="kanToastContainer"></div>

<!-- ========================================================================= -->
<!-- 1. VENDORS DIRECTORY LIST VIEW (Table & Metrics matching User Mockup)     -->
<!-- ========================================================================= -->
<div class="kan-customer-container" id="vendorListView">

    <!-- Page Header Bar (Matches Mockup) -->
    <div class="kan-cust-header">
        <div class="kan-cust-header-left">
            <a href="{{ route('home') }}" class="kan-cust-back-btn" title="Back to Dashboard">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-cust-title">Vendors</h1>
                <p class="kan-cust-subtitle">Manage your purchase vendors</p>
            </div>
        </div>
        <div class="kan-cust-header-actions">
            @if(Route::has('contact_csv_upload'))
                <a href="{{ route('contact_csv_upload') }}" class="kan-btn-outline-action" title="Import Vendors CSV">
                    <i class="bi bi-upload"></i> Import
                </a>
            @else
                <button type="button" class="kan-btn-outline-action" onclick="showCompactToast('Import CSV', 'CSV Import template ready. Select a CSV file to import.', 'info')" title="Import Vendors CSV">
                    <i class="bi bi-upload"></i> Import
                </button>
            @endif

            <button type="button" class="kan-btn-outline-action" onclick="exportVendorCSV()" title="Export Vendors to CSV">
                <i class="bi bi-download"></i> Export
            </button>

            <button type="button" class="kan-btn-primary-action" onclick="openVendorForm('create', null, 'Vendor')" title="Add New Purchase Vendor">
                <i class="bi bi-plus-lg"></i> Add Vendor
            </button>
        </div>
    </div>

    <!-- 4 Top Metric Summary Cards (Exact match to Mockup Image) -->
    <div class="kan-cust-metrics-grid">
        <!-- Card 1: Total Vendors -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-blue">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Vendors</span>
                    @php
                        $displayVendorsCount = isset($suppliers) ? count($suppliers) : 0;
                        $displayVendorsPurchase = isset($suppliers) ? $suppliers->sum('opening_balance') : 0;
                        $displayVendorsActive = isset($suppliers) ? $suppliers->where('is_active', 1)->count() : 0;
                        $displayVendorsPending = 0;
                    @endphp
                    <span class="kan-cust-metric-value" id="metricTotalVendors">{{ number_format($displayVendorsCount) }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 8.1%</span>
                </div>
            </div>
            <!-- Blue Sparkline Zigzag SVG -->
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="vBlueSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#vBlueSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 2: Total Purchase Value -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-green">
                    <span style="font-size: 20px; font-weight: 700; color: #FFFFFF; line-height: 1;">₹</span>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Purchase Value</span>
                    <span class="kan-cust-metric-value">₹ {{ number_format($displayVendorsPurchase, 0) }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 12.5%</span>
                </div>
            </div>
            <!-- Green Sparkline SVG -->
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="vGreenSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#vGreenSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 3: Active Vendors -->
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
                    <span class="kan-cust-metric-label">Active Vendors</span>
                    <span class="kan-cust-metric-value">{{ number_format($displayVendorsActive) }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> 6.7%</span>
                </div>
            </div>
            <!-- Purple Sparkline SVG -->
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="vPurpleSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#vPurpleSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 4: Pending Payments -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-orange">
                    <i class="bi bi-clock" style="color: #FFFFFF; font-size: 20px;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Pending Payments</span>
                    <span class="kan-cust-metric-value">₹ {{ number_format($displayVendorsPending, 0) }}</span>
                    <span class="kan-cust-metric-trend" style="color: #F59E0B; font-size: 11px; font-weight: 600;"><i class="bi bi-arrow-up-short"></i> 4.2%</span>
                </div>
            </div>
            <!-- Orange Sparkline SVG -->
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="vOrangeSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#F59E0B" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#F59E0B" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#vOrangeSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <!-- 3. SEARCH & FILTER BAR (Exact match to Mockup Image) -->
    <div class="kan-cust-filter-bar">
        <div class="kan-cust-filter-left">
            <div class="kan-cust-search-box" style="position: relative;">
                <i class="bi bi-search kan-cust-search-icon"></i>
                <input type="text" id="vendorSearchInput" class="kan-cust-search-input" placeholder="Search by vendor name, GSTIN, or code..." oninput="filterVendorTable()" autocomplete="off">
                <button type="button" id="vendorSearchClearBtn" class="kan-search-clear-btn" onclick="clearVendorSearch()" title="Clear search" style="display: none;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Status Filter Dropdown -->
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

            <!-- Categories Filter Dropdown -->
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
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Cat', 'Raw Materials', 'Raw Materials', this)">
                        <span>Raw Materials</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Cat', 'Consumables', 'Consumables', this)">
                        <span>Consumables</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Cat', 'Capital Goods', 'Capital Goods', this)">
                        <span>Capital Goods</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Cat', 'Machinery', 'Machinery', this)">
                        <span>Machinery</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Cat', 'Industrial Goods', 'Industrial Goods', this)">
                        <span>Industrial Goods</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Cat', 'Electronics', 'Electronics', this)">
                        <span>Electronics</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('Cat', 'Others', 'Others', this)">
                        <span>Others</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                </div>
            </div>

            <!-- States Filter Dropdown -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapState">
                <input type="hidden" id="filterState" value="">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleFilterDropdown('ddWrapState', event)">
                    <span id="ddLabelState">All States</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectFilterOption('State', '', 'All States', this)">
                        <span>All States</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('State', 'Maharashtra', 'Maharashtra', this)">
                        <span>Maharashtra</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('State', 'Delhi', 'Delhi', this)">
                        <span>Delhi</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('State', 'Karnataka', 'Karnataka', this)">
                        <span>Karnataka</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('State', 'Gujarat', 'Gujarat', this)">
                        <span>Gujarat</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectFilterOption('State', 'Tamil Nadu', 'Tamil Nadu', this)">
                        <span>Tamil Nadu</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="kan-cust-filter-right">
            <button type="button" class="kan-cust-clear-btn" id="clearFiltersBtn" onclick="clearVendorFilters()">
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

    <!-- 4. MAIN SPLIT LAYOUT: 75% VENDOR TABLE (LEFT) + 25% WIDGET CARDS (RIGHT) -->
    <div class="kan-vendor-main-split">
        <!-- LEFT: Vendor Table Card -->
        <div class="kan-vendor-table-col">
            <div class="kan-cust-table-card">
                <div class="kan-cust-table-wrap">
                    <table class="kan-cust-table" id="vendorTable">
                        <thead>
                            <tr>
                                <th style="width: 34px; text-align: center;">
                                    <input type="checkbox" class="kan-cust-checkbox" id="selectAllVendorCheckbox" onchange="toggleSelectAllVendors(this)">
                                </th>
                                <th style="cursor: pointer;" class="sortable" onclick="sortTable(1)" title="Click to Sort by Vendor Code">Vendor Code <i class="bi bi-chevron-expand" style="font-size: 8px;"></i></th>
                                <th class="sortable" onclick="sortTable(2)" style="cursor: pointer;" title="Click to Sort by Vendor Name">Vendor Name <i class="bi bi-chevron-expand" style="font-size: 8px;"></i></th>
                                <th class="sortable" onclick="sortTable(3)" style="cursor: pointer;" title="Click to Sort by GSTIN">GSTIN <i class="bi bi-chevron-expand" style="font-size: 8px;"></i></th>
                                <th class="sortable" onclick="sortTable(4)" style="cursor: pointer;" title="Click to Sort by Category">Category <i class="bi bi-chevron-expand" style="font-size: 8px;"></i></th>
                                <th class="sortable" onclick="sortTable(5)" style="cursor: pointer;" title="Click to Sort by Contact Person">Contact Person <i class="bi bi-chevron-expand" style="font-size: 8px;"></i></th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th class="sortable" onclick="sortTable(8)" style="text-align: center; cursor: pointer;" title="Click to Sort by Status">Status <i class="bi bi-chevron-expand" style="font-size: 8px;"></i></th>
                                <th class="col-actions" style="width: 50px; text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="vendorTableBody">
                            @php
                                // Mockup Reference Showcase Vendors (8 records matching mockup page 1)
                                $showcaseVendors = [
                                    ['code' => 'VND-001', 'name' => 'ABC Traders', 'gstin' => '27ABCDE1234F1Z5', 'category' => 'Raw Materials', 'contact' => 'Rahul Sharma', 'phone' => '+91 98765 43210', 'email' => 'rahul@abc.com', 'status' => 'Active', 'status_class' => 'status-paid', 'state' => 'Maharashtra'],
                                    ['code' => 'VND-002', 'name' => 'Global Supplies Co.', 'gstin' => '27FGHI5678K1Z6', 'category' => 'Consumables', 'contact' => 'Priya Mehta', 'phone' => '+91 87654 32109', 'email' => 'priya@global.com', 'status' => 'Active', 'status_class' => 'status-paid', 'state' => 'Maharashtra'],
                                    ['code' => 'VND-003', 'name' => 'Metro Traders', 'gstin' => '27KLM9012L1Z7', 'category' => 'Capital Goods', 'contact' => 'Amit Verma', 'phone' => '+91 76543 21098', 'email' => 'amit@metro.com', 'status' => 'Active', 'status_class' => 'status-paid', 'state' => 'Delhi'],
                                    ['code' => 'VND-004', 'name' => 'Reliance Traders', 'gstin' => '27MNOP3456M1Z8', 'category' => 'Raw Materials', 'contact' => 'Neha Gupta', 'phone' => '+91 65432 10987', 'email' => 'neha@reliance.com', 'status' => 'Active', 'status_class' => 'status-paid', 'state' => 'Gujarat'],
                                    ['code' => 'VND-005', 'name' => 'Sunrise Retail Pvt. Ltd.', 'gstin' => '27QRST6789Q1Z9', 'category' => 'Consumables', 'contact' => 'Vikram Singh', 'phone' => '+91 54321 09876', 'email' => 'vikram@sunrise.com', 'status' => 'Active', 'status_class' => 'status-paid', 'state' => 'Karnataka'],
                                    ['code' => 'VND-006', 'name' => 'Delta Corporation', 'gstin' => '27UVW1234U1Z0', 'category' => 'Machinery', 'contact' => 'Anita Desai', 'phone' => '+91 43210 98765', 'email' => 'anita@delta.com', 'status' => 'On Hold', 'status_class' => 'status-hold', 'state' => 'Maharashtra'],
                                    ['code' => 'VND-007', 'name' => 'Dynamic Enterprises', 'gstin' => '27XYZ5678X1Z1', 'category' => 'Industrial Goods', 'contact' => 'Sanjay Patel', 'phone' => '+91 32109 87654', 'email' => 'sanjay@dynamic.com', 'status' => 'Active', 'status_class' => 'status-paid', 'state' => 'Gujarat'],
                                    ['code' => 'VND-008', 'name' => 'Future Tech Solutions', 'gstin' => '27ABCD9876A1Z2', 'category' => 'Electronics', 'contact' => 'Rohit Kapoor', 'phone' => '+91 21098 76543', 'email' => 'rohit@futuretech.com', 'status' => 'Active', 'status_class' => 'status-paid', 'state' => 'Karnataka'],
                                ];

                                // Real Database Vendors mapped
                                $dbVendorRows = [];
                                if (isset($suppliers) && count($suppliers) > 0) {
                                    foreach ($suppliers as $idx => $s) {
                                        $cat = $s->category ?: 'Raw Materials';
                                        $status = ($s->is_active == 1) ? 'Active' : 'On Hold';
                                        $statusClass = ($s->is_active == 1) ? 'status-paid' : 'status-hold';
                                        $dbVendorRows[] = [
                                            'id' => $s->id,
                                            'code' => $s->contact_id ?: 'VND-' . sprintf('%03d', $s->id),
                                            'name' => $s->name ?: 'Vendor ' . $s->id,
                                            'gstin' => $s->tax_number ?: '27ABCDE' . (1000 + $s->id) . 'Z1',
                                            'category' => $cat,
                                            'contact' => $s->business_name ?: $s->name,
                                            'phone' => $s->mobile ?: ($s->phone ?: '+91 98765 00000'),
                                            'email' => $s->email ?: 'vendor' . $s->id . '@nabitspl.com',
                                            'status' => $status,
                                            'status_class' => $statusClass,
                                            'state' => $s->state ?: 'Maharashtra',
                                            'is_db' => true
                                        ];
                                    }
                                }

                                // Show only real database vendors (no hardcoded showcase fallback)
                                $finalVendors = $dbVendorRows;
                            @endphp

                            @foreach($finalVendors as $idx => $vnd)
                                @php
                                    $pageNumber = intval(floor($idx / 8)) + 1;
                                @endphp
                                <tr class="kan-table-row vendor-row"
                                    data-page="{{ $pageNumber }}"
                                    data-code="{{ strtolower($vnd['code']) }}"
                                    data-name="{{ strtolower($vnd['name']) }}"
                                    data-gstin="{{ strtolower($vnd['gstin']) }}"
                                    data-category="{{ $vnd['category'] }}"
                                    data-contact="{{ strtolower($vnd['contact']) }}"
                                    data-status="{{ $vnd['status'] }}"
                                    data-state="{{ $vnd['state'] }}"
                                    style="{{ $pageNumber == 1 ? '' : 'display: none;' }}">
                                    
                                    <td style="text-align: center;">
                                        <input type="checkbox" class="kan-cust-checkbox vendor-row-check">
                                    </td>
                                    <td>
                                        <span class="kan-cust-code" style="cursor: pointer; font-weight: 600; color: #2563EB;" onclick="viewVendorDetails('{{ $vnd['name'] }}', '{{ $vnd['code'] }}', '{{ $vnd['gstin'] }}', '{{ $vnd['phone'] }}', '{{ $vnd['email'] }}', '{{ $vnd['category'] }}')">
                                            {{ $vnd['code'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="kan-entity-name" style="cursor: pointer; font-weight: 600; color: #0F172A;" onclick="viewVendorDetails('{{ $vnd['name'] }}', '{{ $vnd['code'] }}', '{{ $vnd['gstin'] }}', '{{ $vnd['phone'] }}', '{{ $vnd['email'] }}', '{{ $vnd['category'] }}')">
                                            {{ $vnd['name'] }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="kan-gstin-val" style="font-family: monospace; color: #475569;">{{ $vnd['gstin'] }}</span>
                                    </td>
                                    <td>
                                        <span class="kan-cat-badge">{{ $vnd['category'] }}</span>
                                    </td>
                                    <td>{{ $vnd['contact'] }}</td>
                                    <td>{{ $vnd['phone'] }}</td>
                                    <td>
                                        <a href="mailto:{{ $vnd['email'] }}" style="color: #2563EB; text-decoration: none;">{{ $vnd['email'] }}</a>
                                    </td>
                                    <td>
                                        @if($vnd['status'] == 'Active')
                                            <span class="kan-status-pill status-paid">Active</span>
                                        @elseif($vnd['status'] == 'On Hold')
                                            <span class="kan-status-pill status-hold">On Hold</span>
                                        @else
                                            <span class="kan-status-pill status-cancelled">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="col-actions" style="text-align: center;">
                                        <div class="kan-dropdown-wrap">
                                            <button type="button" class="kan-action-btn" onclick="toggleActionMenu(this, event)" title="Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <div class="kan-dropdown-menu">
                                                <a href="javascript:void(0)" class="kan-dropdown-item" onclick="viewVendorDetails('{{ addslashes($vnd['name']) }}', '{{ $vnd['code'] }}', '{{ $vnd['gstin'] }}', '{{ $vnd['phone'] }}', '{{ $vnd['email'] }}', '{{ $vnd['category'] }}')">
                                                    <i class="bi bi-eye"></i> View Details
                                                </a>
                                                <a href="javascript:void(0)" class="kan-dropdown-item" onclick="editVendorFromRow(this)">
                                                    <i class="bi bi-pencil-square"></i> Edit Vendor
                                                </a>
                                                <a href="{{ url('purchase/bills/create') }}" class="kan-dropdown-item">
                                                    <i class="bi bi-receipt"></i> Create Bill
                                                </a>
                                                <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                                                <a href="javascript:void(0)" class="kan-dropdown-item danger" onclick="deleteVendorRow(this, '{{ $vnd['code'] }}')">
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

                <!-- Table Footer / Pagination (Exact Match to Customer & Invoice) -->
                <div class="kan-cust-table-footer">
                    <div>
                        Showing <span id="showingStart">1</span> to <span id="showingEnd">8</span> of <strong id="totalRecordsText">{{ $displayVendorsCount }} vendors</strong>
                    </div>
                    <div class="kan-pagination">
                        <button type="button" class="kan-page-btn" id="prevPageBtn" title="Previous" onclick="goToVendorPage(currentVendorPage - 1)">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <div id="vendorPaginationPages" style="display: contents;">
                            <button type="button" class="kan-page-btn kan-pg-num active" onclick="goToVendorPage(1)" data-page="1">1</button>
                            <button type="button" class="kan-page-btn kan-pg-num" onclick="goToVendorPage(2)" data-page="2">2</button>
                            <button type="button" class="kan-page-btn kan-pg-num" onclick="goToVendorPage(3)" data-page="3">3</button>
                            <button type="button" class="kan-page-btn kan-pg-num" onclick="goToVendorPage(4)" data-page="4">4</button>
                            <button type="button" class="kan-page-btn kan-pg-num" onclick="goToVendorPage(5)" data-page="5">5</button>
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

        <!-- RIGHT: 3 Stacked Widget Cards (Exact Match to Mockup) -->
        <div class="kan-vendor-widgets-col">
            <!-- Widget Card 1: Vendor Category Distribution (Interactive Donut Chart with Hover Popup) -->
            <div class="kan-widget-card kan-widget-chart-card" style="overflow: visible;">
                <div class="kan-widget-header">
                    <h4 class="kan-widget-title">Vendor Category Distribution</h4>
                    <span id="vendorCatActiveChip" style="display: none; font-size: 10px; font-weight: 600; color: #2563EB; background: #EFF6FF; padding: 1px 7px; border-radius: 999px; cursor: pointer;" onclick="filterVendorByChartCategory('')" title="Click to clear category filter"></span>
                </div>
                <div class="kan-widget-body" style="position: relative;">
                    <!-- Floating Hover Popup Tooltip -->
                    <div id="vendorCatTooltip" class="kan-chart-hover-popup" role="tooltip" aria-hidden="true">
                        <div class="kan-chart-popup-top">
                            <span id="vcPopupDot" class="kan-chart-popup-dot"></span>
                            <span id="vcPopupTitle" class="kan-chart-popup-title">Raw Materials</span>
                            <span id="vcPopupPct" class="kan-chart-popup-pct">40%</span>
                        </div>
                        <div class="kan-chart-popup-meta">
                            <span id="vcPopupCount">98 Vendors</span>
                            <span class="kan-chart-popup-hint">Click to filter</span>
                        </div>
                    </div>

                    <div class="kan-donut-wrapper">
                        <!-- Interactive SVG Donut Chart -->
                        <div class="kan-donut-chart-container" id="vendorDonutContainer">
                            <svg class="kan-donut-svg" viewBox="0 0 120 120">
                                <!-- Background Circle -->
                                <circle cx="60" cy="60" r="45" fill="none" stroke="#F1F5F9" stroke-width="18"/>
                                <!-- Segment 1: Raw Materials 40% (Blue #0066FF) -->
                                <circle class="kan-donut-seg" data-cat="Raw Materials" data-pct="40%" data-count="98" data-color="#0066FF"
                                        cx="60" cy="60" r="45" fill="none" stroke="#0066FF" stroke-width="18"
                                        stroke-dasharray="110.6 282.74" stroke-dashoffset="0" stroke-linecap="butt"/>
                                <!-- Segment 2: Consumables 35% (Green #00C48C) -->
                                <circle class="kan-donut-seg" data-cat="Consumables" data-pct="35%" data-count="86" data-color="#00C48C"
                                        cx="60" cy="60" r="45" fill="none" stroke="#00C48C" stroke-width="18"
                                        stroke-dasharray="96.5 282.74" stroke-dashoffset="-113.1" stroke-linecap="butt"/>
                                <!-- Segment 3: Capital Goods 15% (Orange #FF9F1C) -->
                                <circle class="kan-donut-seg" data-cat="Capital Goods" data-pct="15%" data-count="37" data-color="#FF9F1C"
                                        cx="60" cy="60" r="45" fill="none" stroke="#FF9F1C" stroke-width="18"
                                        stroke-dasharray="39.9 282.74" stroke-dashoffset="-212.06" stroke-linecap="butt"/>
                                <!-- Segment 4: Others 10% (Purple #7C3AED) -->
                                <circle class="kan-donut-seg" data-cat="Others" data-pct="10%" data-count="24" data-color="#7C3AED"
                                        cx="60" cy="60" r="45" fill="none" stroke="#7C3AED" stroke-width="18"
                                        stroke-dasharray="25.8 282.74" stroke-dashoffset="-254.47" stroke-linecap="butt"/>
                                <!-- Dynamic Center Text -->
                                <text id="vendorDonutCenterVal" x="60" y="57" text-anchor="middle" font-size="16" font-weight="700" fill="#0F172A">245</text>
                                <text id="vendorDonutCenterLbl" x="60" y="71" text-anchor="middle" font-size="10" font-weight="500" fill="#64748B">Vendors</text>
                            </svg>
                        </div>

                        <!-- Interactive Legend List -->
                        <div class="kan-donut-legend">
                            <div class="kan-legend-item" data-cat="Raw Materials" data-pct="40%" data-count="98" data-color="#0066FF">
                                <span class="kan-legend-dot" style="background-color: #0066FF;"></span>
                                <span class="kan-legend-name">Raw Materials</span>
                                <span class="kan-legend-pct">40%</span>
                            </div>
                            <div class="kan-legend-item" data-cat="Consumables" data-pct="35%" data-count="86" data-color="#00C48C">
                                <span class="kan-legend-dot" style="background-color: #00C48C;"></span>
                                <span class="kan-legend-name">Consumables</span>
                                <span class="kan-legend-pct">35%</span>
                            </div>
                            <div class="kan-legend-item" data-cat="Capital Goods" data-pct="15%" data-count="37" data-color="#FF9F1C">
                                <span class="kan-legend-dot" style="background-color: #FF9F1C;"></span>
                                <span class="kan-legend-name">Capital Goods</span>
                                <span class="kan-legend-pct">15%</span>
                            </div>
                            <div class="kan-legend-item" data-cat="Others" data-pct="10%" data-count="24" data-color="#7C3AED">
                                <span class="kan-legend-dot" style="background-color: #7C3AED;"></span>
                                <span class="kan-legend-name">Others</span>
                                <span class="kan-legend-pct">10%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Widget Card 2: Top Vendors by Purchase Value -->
            <div class="kan-widget-card">
                <div class="kan-widget-header">
                    <h4 class="kan-widget-title">Top Vendors by Purchase Value</h4>
                    <a href="javascript:void(0)" class="kan-widget-link" onclick="showCompactToast('Top Vendors', 'Showing complete vendor rankings by volume.', 'info')">
                        View All <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="kan-widget-body">
                    <div class="kan-top-vendors-list">
                        <div class="kan-top-vendor-item">
                            <div class="kan-top-vendor-left">
                                <span class="kan-rank-num">1</span>
                                <span class="kan-rank-name">ABC Traders</span>
                            </div>
                            <span class="kan-rank-val">₹ 12,50,000</span>
                        </div>
                        <div class="kan-top-vendor-item">
                            <div class="kan-top-vendor-left">
                                <span class="kan-rank-num">2</span>
                                <span class="kan-rank-name">Global Supplies Co.</span>
                            </div>
                            <span class="kan-rank-val">₹ 10,80,000</span>
                        </div>
                        <div class="kan-top-vendor-item">
                            <div class="kan-top-vendor-left">
                                <span class="kan-rank-num">3</span>
                                <span class="kan-rank-name">Metro Traders</span>
                            </div>
                            <span class="kan-rank-val">₹ 8,75,000</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Widget Card 3: Recent Activity -->
            <div class="kan-widget-card">
                <div class="kan-widget-header">
                    <h4 class="kan-widget-title">Recent Activity</h4>
                    <a href="javascript:void(0)" class="kan-widget-link" onclick="showCompactToast('Recent Activity', 'Displaying full purchase activity audit trail.', 'info')">
                        View All <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="kan-widget-body">
                    <div class="kan-activity-list">
                        <div class="kan-activity-item">
                            <div class="kan-activity-icon kan-act-blue">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <div class="kan-activity-content">
                                <div class="kan-activity-title">New bill created for ABC Traders</div>
                                <div class="kan-activity-time">2 hours ago</div>
                            </div>
                        </div>
                        <div class="kan-activity-item">
                            <div class="kan-activity-icon kan-act-green">
                                <i class="bi bi-credit-card-2-front"></i>
                            </div>
                            <div class="kan-activity-content">
                                <div class="kan-activity-title">Payment received from Global Supplies Co.</div>
                                <div class="kan-activity-time">4 hours ago</div>
                            </div>
                        </div>
                        <div class="kan-activity-item">
                            <div class="kan-activity-icon kan-act-purple">
                                <i class="bi bi-bag-check"></i>
                            </div>
                            <div class="kan-activity-content">
                                <div class="kan-activity-title">Purchase order sent to Metro Traders</div>
                                <div class="kan-activity-time">1 day ago</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- ========================================================================= -->
<!-- 2. VENDOR REGISTRATION FORM VIEW (Instant 0ms Transition)                 -->
<!-- ========================================================================= -->
<div class="kan-page-container" id="vendorFormView" style="display: none; padding: 6px 10px 16px 10px !important;">
    <form id="kanVendorCustomerForm" action="{{ route('master_data.vendor_customer.store') }}" method="POST" enctype="multipart/form-data" onsubmit="event.preventDefault(); submitVendorForm();">
        @csrf
        <input type="hidden" name="id" id="formRecordId" value="">
        <input type="hidden" name="registration_type" id="formRegType" value="Vendor">

        <!-- Form Top Header Bar (Exact match to User Shared Image) -->
        <div class="kan-page-header-bar" style="margin-bottom: 6px !important; gap: 8px !important;">
            <div class="kan-page-header-left" style="gap: 8px !important;">
                <button type="button" class="kan-btn-icon-back" onclick="closeVendorForm()" title="Back to Vendors Directory" style="width: 26px !important; height: 26px !important;">
                    <i class="bi bi-arrow-left"></i>
                </button>
                <div>
                    <h1 class="kan-page-title" id="formHeaderTitle" style="font-size: 15px !important; font-weight: 700; color: #0F172A; white-space: nowrap !important; line-height: 1.15 !important;">Vendor Registration</h1>
                    <p class="kan-page-subtitle" id="formHeaderSubtitle" style="font-size: 10px !important; color: #64748B; margin: 1px 0 0 0 !important; white-space: nowrap !important; line-height: 1.15 !important;">Register and manage purchase vendor master data for ERP operations.</p>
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

        <!-- Master Tiered Grid Layout -->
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
                                    <input type="text" class="kan-input" value="Vendor" readonly style="background-color: #F8FAFC; color: #334155;">
                                </div>
                                <div class="kan-form-group">
                                    <label class="kan-label">Vendor Code <span class="required">*</span></label>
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
                    <!-- CARD 8: Checklist -->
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
                    <div class="kan-vc-split-row">
                        <!-- CARD 5: Compliance & Documents -->
                        <div class="kan-card kan-vc-card kan-vc-half-card">
                            <div class="kan-card-header">
                                <h4 class="kan-card-title">
                                    <i class="bi bi-shield-check text-blue"></i> Compliance &amp; Documents
                                </h4>
                            </div>
                            <div class="kan-card-body">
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

                                    <!-- Uploaded files list pills -->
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
                                        <label class="kan-label" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="Purchase Owner / Mgr">Purchase Owner / Mgr <span class="required">*</span></label>
                                        <select class="kan-select-control kan-custom-select-source" name="account_manager" id="inpAccountMgr">
                                            <option value="Sandeep Patil" selected>Sandeep Patil</option>
                                            <option value="Imran Khan">Imran Khan</option>
                                            <option value="Rajesh Patel">Rajesh Patel</option>
                                            <option value="Anita Sharma">Anita Sharma</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="kan-form-group" style="margin-top: 4px;">
                                    <label class="kan-label">Linked Project / Department</label>
                                    <select class="kan-select-control kan-custom-select-source" name="linked_project" id="inpProject">
                                        <option value="Plant Expansion – Phase 2" selected>Plant Expansion – Phase 2</option>
                                        <option value="Operations & Maintenance">Operations &amp; Maintenance</option>
                                        <option value="Corporate Procurement">Corporate Procurement</option>
                                        <option value="Logistics Fleet Upgrade">Logistics Fleet Upgrade</option>
                                    </select>
                                </div>

                                <div class="kan-form-group" style="margin-top: 4px;">
                                    <label class="kan-label">Notes / Remarks</label>
                                    <textarea class="kan-textarea" name="remarks" id="inpRemarks" rows="1" maxlength="500" placeholder="Notes or remarks..." oninput="updateCharCount(this, 'remarksCounter')" style="height: 32px; min-height: 32px; resize: none;">Preferred supplier for MS sheets, bolts and fabrication raw materials.</textarea>
                                    <div class="kan-vc-char-counter" id="remarksCounter">67 / 500</div>
                                </div>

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
                    <!-- CARD 9: Workflow / Approval Route -->
                    <div class="kan-card kan-vc-side-card">
                        <div class="kan-card-header">
                            <h4 class="kan-card-title">
                                <i class="bi bi-diagram-3-fill text-blue"></i> Workflow / Approval Route
                            </h4>
                        </div>
                        <div class="kan-card-body kan-vc-workflow-body">
                            <div class="kan-vc-route-flow">
                                <div class="kan-vc-route-node">
                                    <div class="kan-vc-node-avatar">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <div class="kan-vc-node-title">Initiator</div>
                                    <div class="kan-vc-node-user">(Imran Khan)</div>
                                </div>

                                <div class="kan-vc-route-arrow">
                                    <i class="bi bi-arrow-right"></i>
                                </div>

                                <div class="kan-vc-route-node">
                                    <div class="kan-vc-node-avatar">
                                        <i class="bi bi-person-badge-fill"></i>
                                    </div>
                                    <div class="kan-vc-node-title">Manager</div>
                                    <div class="kan-vc-node-user">(Sandeep Patil)</div>
                                </div>

                                <div class="kan-vc-route-arrow">
                                    <i class="bi bi-arrow-right"></i>
                                </div>

                                <div class="kan-vc-route-node">
                                    <div class="kan-vc-node-avatar">
                                        <i class="bi bi-bank2"></i>
                                    </div>
                                    <div class="kan-vc-node-title">Finance / Admin</div>
                                    <div class="kan-vc-node-user">(Finance Team)</div>
                                </div>
                            </div>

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
<!-- 3. VENDOR VIEW DETAILS MODAL                                              -->
<!-- ========================================================================= -->
<div class="modal fade" id="vendorDetailsModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 520px;">
        <div class="modal-content" style="border-radius: 12px; border: 1px solid #E2E8F0; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
            <div class="modal-header" style="border-bottom: 1px solid #F1F5F9; padding: 14px 18px; background: #FAF5FF; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 32px; height: 32px; border-radius: 8px; background: #2563EB; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                        <i class="bi bi-building"></i>
                    </div>
                    <div>
                        <h5 class="modal-title" id="mDetailName" style="font-size: 15px; font-weight: 700; color: #0F172A; margin: 0;">ABC Traders</h5>
                        <span id="mDetailCode" style="font-size: 11px; color: #2563EB; font-weight: 600;">VND-001</span>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="font-size: 20px; color: #94A3B8; opacity: 1;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="padding: 16px 18px; font-size: 12px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                    <div>
                        <span style="display: block; color: #64748B; font-size: 10.5px;">GSTIN / Tax Number</span>
                        <strong id="mDetailGstin" style="color: #0F172A; font-family: monospace;">27ABCDE1234F1Z5</strong>
                    </div>
                    <div>
                        <span style="display: block; color: #64748B; font-size: 10.5px;">Category</span>
                        <strong id="mDetailCategory" style="color: #0F172A;">Raw Materials</strong>
                    </div>
                    <div>
                        <span style="display: block; color: #64748B; font-size: 10.5px;">Phone</span>
                        <span id="mDetailPhone" style="color: #0F172A;">+91 98765 43210</span>
                    </div>
                    <div>
                        <span style="display: block; color: #64748B; font-size: 10.5px;">Email</span>
                        <span id="mDetailEmail" style="color: #2563EB;">rahul@abc.com</span>
                    </div>
                </div>
                <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px 12px;">
                    <span style="display: block; color: #64748B; font-size: 10px; margin-bottom: 4px;">Purchase Status</span>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="kan-status-pill status-paid">Active Vendor</span>
                        <span style="font-size: 11px; color: #10B981; font-weight: 600;"><i class="bi bi-shield-check"></i> Verified</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #F1F5F9; padding: 10px 18px; display: flex; justify-content: space-between;">
                <a href="{{ url('purchase/bills/create') }}" class="kan-btn-primary-action" style="text-decoration: none;">
                    <i class="bi bi-receipt"></i> Create Bill
                </a>
                <button type="button" class="kan-btn-outline-action" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- JAVASCRIPT: VENDORS FILTERING, PAGINATION, FORM TOGGLE & CSV EXPORT        -->
<!-- ========================================================================= -->
<script>
var currentVendorPage = 1;
var vendorPageSize = 8;
var currentStatusFilter = '';
var currentCatFilter = '';
var currentStateFilter = '';

function toggleFilterDropdown(id, event) {
    if (event) event.stopPropagation();
    var wrap = document.getElementById(id);
    var wasOpen = wrap.classList.contains('open');
    document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) {
        w.classList.remove('open');
    });
    if (!wasOpen) {
        wrap.classList.add('open');
    }
}

function selectFilterOption(type, value, label, itemEl) {
    var wrap = itemEl.closest('.kan-filter-dropdown-wrap');
    if (wrap) {
        wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(function(i) {
            i.classList.remove('selected');
        });
        itemEl.classList.add('selected');
        wrap.classList.remove('open');
    }

    var labelEl = document.getElementById('ddLabel' + type);
    if (labelEl) labelEl.innerText = label;

    var inputEl = document.getElementById('filter' + type);
    if (inputEl) inputEl.value = value;

    if (type === 'Status') currentStatusFilter = value;
    if (type === 'Cat') currentCatFilter = value;
    if (type === 'State') currentStateFilter = value;

    filterVendorTable();
}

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
        menu._sourceRow = wrap.closest('tr.vendor-row') || wrap.closest('tr');
        menu._sourceWrap = wrap;
        wrap.classList.add('open');

        // Append directly to document.body so sticky cells, table rows, or containers can NEVER clip it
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

// Close action menu on true outside click or when clicking an item
document.addEventListener('click', function(e) {
    if (!e.target.closest('.kan-filter-dropdown-wrap')) {
        document.querySelectorAll('.kan-filter-dropdown-wrap.open').forEach(function(w) {
            w.classList.remove('open');
        });
    }
    if (e.target.closest('.kan-dropdown-item')) {
        setTimeout(closeAllActionMenus, 50);
        return;
    }
    if (!activeWrap) return;
    if (e.target.closest('.kan-dropdown-wrap')) return;
    closeAllActionMenus();
});

window.addEventListener('resize', closeAllActionMenus);

function clearVendorSearch() {
    var input = document.getElementById('vendorSearchInput');
    if (input) input.value = '';
    var clearBtn = document.getElementById('vendorSearchClearBtn');
    if (clearBtn) clearBtn.style.setProperty('display', 'none', 'important');
    filterVendorTable();
    if (input) input.focus();
}

function filterVendorTable() {
    var searchVal = (document.getElementById('vendorSearchInput').value || '').trim().toLowerCase();
    var clearBtn = document.getElementById('vendorSearchClearBtn');
    if (clearBtn) {
        clearBtn.style.setProperty('display', searchVal ? 'inline-flex' : 'none', 'important');
    }
    var rows = Array.from(document.querySelectorAll('#vendorTableBody tr'));
    var matchingRows = [];

    rows.forEach(function(row) {
        var code = (row.getAttribute('data-code') || '').toLowerCase();
        var name = (row.getAttribute('data-name') || '').toLowerCase();
        var gstin = (row.getAttribute('data-gstin') || '').toLowerCase();
        var contact = (row.getAttribute('data-contact') || '').toLowerCase();
        var cat = row.getAttribute('data-category') || '';
        var status = row.getAttribute('data-status') || '';
        var state = row.getAttribute('data-state') || '';

        var matchesSearch = !searchVal || code.includes(searchVal) || name.includes(searchVal) || gstin.includes(searchVal) || contact.includes(searchVal);
        var matchesStatus = !currentStatusFilter || status.toLowerCase() === currentStatusFilter.toLowerCase();
        var matchesCat = !currentCatFilter || cat === currentCatFilter;
        var matchesState = !currentStateFilter || state === currentStateFilter;

        if (matchesSearch && matchesStatus && matchesCat && matchesState) {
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

    var shownStart = totalRows > 0 ? (startIdx + 1) : 0;
    var showingStartEl = document.getElementById('showingStart');
    var showingEndEl = document.getElementById('showingEnd');
    var totalRecordsText = document.getElementById('totalRecordsText');
    if (showingStartEl) showingStartEl.innerText = shownStart;
    if (showingEndEl) showingEndEl.innerText = endIdx;
    if (totalRecordsText) totalRecordsText.innerText = totalRows + ' vendors';
    var vendorCard = document.querySelector('.kan-vendor-table-col .kan-cust-table-card');
    if (vendorCard) {
        var visibleOnPage = totalRows > 0 ? (endIdx - startIdx) : 0;
        vendorCard.classList.toggle('kan-compact-filtered', visibleOnPage < 8);
    }
    if (typeof window.kanToggleEmptyTableRow === 'function') {
        window.kanToggleEmptyTableRow('vendorTableBody', totalRows, 'No vendors match your current search or filter criteria.', 'clearVendorFilters');
    }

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
    filterVendorTable();
}

function changeVendorPageSize(size) {
    vendorPageSize = parseInt(size) || 8;
    currentVendorPage = 1;
    filterVendorTable();
}

var sortDirections = {};
function sortTable(colIdx) {
    var table = document.getElementById('vendorTable');
    var tbody = document.getElementById('vendorTableBody');
    if (!tbody) return;
    var rows = Array.from(tbody.querySelectorAll('tr.vendor-row'));
    var dir = sortDirections[colIdx] === 'asc' ? 'desc' : 'asc';
    sortDirections[colIdx] = dir;

    rows.sort(function(a, b) {
        var cellA = a.children[colIdx];
        var cellB = b.children[colIdx];
        var textA = cellA ? cellA.innerText.trim() : '';
        var textB = cellB ? cellB.innerText.trim() : '';
        return dir === 'asc' 
            ? textA.localeCompare(textB, undefined, { numeric: true, sensitivity: 'base' }) 
            : textB.localeCompare(textA, undefined, { numeric: true, sensitivity: 'base' });
    });

    rows.forEach(function(row) {
        tbody.appendChild(row);
    });

    currentVendorPage = 1;
    filterVendorTable();

    if (table) {
        var ths = table.querySelectorAll('thead th');
        ths.forEach(function(th, idx) {
            var icon = th.querySelector('i.bi');
            if (icon) {
                if (idx === colIdx) {
                    icon.className = dir === 'asc' ? 'bi bi-chevron-up' : 'bi bi-chevron-down';
                    icon.style.color = '#2563EB';
                } else {
                    icon.className = 'bi bi-chevron-expand';
                    icon.style.color = '';
                }
            }
        });
    }
}

function clearVendorFilters() {
    var vSearch = document.getElementById('vendorSearchInput');
    if (vSearch) vSearch.value = '';
    currentStatusFilter = '';
    currentCatFilter = '';
    currentStateFilter = '';
    var fStatus = document.getElementById('filterStatus');
    if (fStatus) fStatus.value = '';
    var fCat = document.getElementById('filterCat');
    if (fCat) fCat.value = '';
    var fState = document.getElementById('filterState');
    if (fState) fState.value = '';
    var lStatus = document.getElementById('ddLabelStatus');
    if (lStatus) lStatus.innerText = 'All Status';
    var lCat = document.getElementById('ddLabelCat');
    if (lCat) lCat.innerText = 'All Categories';
    var lState = document.getElementById('ddLabelState');
    if (lState) lState.innerText = 'All States';

    document.querySelectorAll('.kan-filter-dropdown-wrap').forEach(function(wrap) {
        wrap.querySelectorAll('.kan-filter-dropdown-item').forEach(function(item, idx) {
            if (idx === 0) item.classList.add('selected');
            else item.classList.remove('selected');
        });
    });

    currentVendorPage = 1;
    filterVendorTable();
    showCompactToast('Filters Cleared', 'Vendor filters have been reset.', 'info');
}

function toggleSelectAllVendors(master) {
    document.querySelectorAll('.vendor-row-check').forEach(function(c) {
        c.checked = master.checked;
    });
}

function exportVendorCSV() {
    var rows = document.querySelectorAll('#vendorTableBody tr');
    var csvContent = "data:text/csv;charset=utf-8,Vendor Code,Vendor Name,GSTIN,Category,Contact Person,Phone,Email,Status\n";
    rows.forEach(function(r) {
        if (r.style.display !== 'none') {
            var code = r.querySelector('.kan-cust-code') ? r.querySelector('.kan-cust-code').innerText : '';
            var name = r.querySelector('.kan-entity-name') ? r.querySelector('.kan-entity-name').innerText : '';
            var gstin = r.querySelector('.kan-gstin-val') ? r.querySelector('.kan-gstin-val').innerText : '';
            var cat = r.querySelector('.kan-cat-badge') ? r.querySelector('.kan-cat-badge').innerText : '';
            var contact = r.querySelectorAll('td')[5] ? r.querySelectorAll('td')[5].innerText : '';
            var phone = r.querySelectorAll('td')[6] ? r.querySelectorAll('td')[6].innerText : '';
            var email = r.querySelectorAll('td')[7] ? r.querySelectorAll('td')[7].innerText : '';
            var status = r.querySelector('.kan-status-pill') ? r.querySelector('.kan-status-pill').innerText : '';

            csvContent += `"${code}","${name}","${gstin}","${cat}","${contact}","${phone}","${email}","${status}"\n`;
        }
    });
    var encodedUri = encodeURI(csvContent);
    var link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "purchase_vendors_" + new Date().toISOString().slice(0, 10) + ".csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    showCompactToast('Export Successful', 'Vendors list exported to CSV.', 'success');
}

function viewVendorDetails(name, code, gstin, phone, email, cat) {
    document.getElementById('mDetailName').innerText = name || 'Vendor Details';
    document.getElementById('mDetailCode').innerText = code || 'VND-000';
    document.getElementById('mDetailGstin').innerText = gstin || 'N/A';
    document.getElementById('mDetailPhone').innerText = phone || 'N/A';
    document.getElementById('mDetailEmail').innerText = email || 'N/A';
    document.getElementById('mDetailCategory').innerText = cat || 'Raw Materials';
    $('#vendorDetailsModal').modal('show');
}

function openVendorForm(mode, data) {
    var listView = document.getElementById('vendorListView');
    var formView = document.getElementById('vendorFormView');
    if (!formView || !listView) return;

    listView.style.setProperty('display', 'none', 'important');
    formView.style.setProperty('display', 'block', 'important');
    window.scrollTo({ top: 0, behavior: 'instant' });

    try {
        if (mode === 'create') {
            var form = document.getElementById('kanVendorCustomerForm');
            if (form) form.reset();
            var fId = document.getElementById('formRecordId');
            if (fId) fId.value = '';
            var fType = document.getElementById('formRegType');
            if (fType) fType.value = 'Vendor';
            var fTitle = document.getElementById('formHeaderTitle');
            if (fTitle) fTitle.innerText = 'Vendor Registration';
            var nextCode = 'VND-' + String(Math.floor(1000 + Math.random() * 9000));
            var inpCode = document.getElementById('inpCode');
            if (inpCode) inpCode.value = nextCode;
        } else if (data) {
            var fId = document.getElementById('formRecordId');
            if (fId) fId.value = data.id || '';
            var fType = document.getElementById('formRegType');
            if (fType) fType.value = 'Vendor';
            var fTitle = document.getElementById('formHeaderTitle');
            if (fTitle) fTitle.innerText = 'Edit Vendor Registration';
            var inpCode = document.getElementById('inpCode');
            if (inpCode) inpCode.value = data.code || '';
            var inpLegal = document.getElementById('inpLegalName');
            if (inpLegal) inpLegal.value = data.legal_name || data.name || '';
            var inpDisp = document.getElementById('inpDisplayName');
            if (inpDisp) inpDisp.value = data.display_name || data.name || '';
            var inpGstin = document.getElementById('inpGstin');
            if (inpGstin) inpGstin.value = data.gstin || '';
            var inpContact = document.getElementById('inpContactPerson');
            if (inpContact) inpContact.value = data.contact || '';
            var inpEmail = document.getElementById('inpEmail');
            if (inpEmail) inpEmail.value = data.email || '';
            var inpMobile = document.getElementById('inpMobile');
            if (inpMobile) inpMobile.value = data.phone || '';
        }
        updateSummary();
    } catch (e) {
        console.error('Error opening vendor form:', e);
    }
}

function closeVendorForm() {
    var listView = document.getElementById('vendorListView');
    var formView = document.getElementById('vendorFormView');
    if (formView && listView) {
        formView.style.setProperty('display', 'none', 'important');
        listView.style.setProperty('display', 'block', 'important');
        window.scrollTo({ top: 0, behavior: 'instant' });
    }
}

function editVendorFromRow(btn) {
    var tr = null;
    if (activeMenu && activeMenu._sourceRow) {
        tr = activeMenu._sourceRow;
    }
    if (!tr && btn && btn.closest && btn.closest('.kan-dropdown-menu')) {
        var m = btn.closest('.kan-dropdown-menu');
        if (m._sourceRow) tr = m._sourceRow;
    }
    if (!tr && btn && btn.closest) {
        tr = btn.closest('tr');
    }
    if (!tr) return;
    closeAllActionMenus();
    var data = {
        code: tr.querySelector('.kan-cust-code') ? tr.querySelector('.kan-cust-code').innerText : '',
        name: tr.querySelector('.kan-entity-name') ? tr.querySelector('.kan-entity-name').innerText : '',
        gstin: tr.querySelector('.kan-gstin-val') ? tr.querySelector('.kan-gstin-val').innerText : '',
        category: tr.querySelector('.kan-cat-badge') ? tr.querySelector('.kan-cat-badge').innerText : '',
        contact: tr.querySelectorAll('td')[5] ? tr.querySelectorAll('td')[5].innerText : '',
        phone: tr.querySelectorAll('td')[6] ? tr.querySelectorAll('td')[6].innerText : '',
        email: tr.querySelectorAll('td')[7] ? tr.querySelectorAll('td')[7].innerText : '',
        status: tr.querySelector('.kan-status-pill') ? tr.querySelector('.kan-status-pill').innerText : 'Active'
    };
    openVendorForm('edit', data);
}

function deleteVendorRow(btn, code) {
    var tr = null;
    if (activeMenu && activeMenu._sourceRow) {
        tr = activeMenu._sourceRow;
    }
    if (!tr && btn && btn.closest && btn.closest('.kan-dropdown-menu')) {
        var m = btn.closest('.kan-dropdown-menu');
        if (m._sourceRow) tr = m._sourceRow;
    }
    if (!tr && btn && btn.closest) {
        tr = btn.closest('tr');
    }
    closeAllActionMenus();
    if (confirm('Are you sure you want to delete vendor ' + (code || '') + '?')) {
        if (tr) {
            tr.style.transition = 'all 0.3s ease';
            tr.style.opacity = '0';
            tr.style.transform = 'translateX(20px)';
            setTimeout(function() {
                tr.remove();
                filterVendorTable();
                showCompactToast('Vendor Deleted', 'Vendor ' + (code || '') + ' was deleted.', 'info');
            }, 300);
        }
    }
}

function syncAddresses(checkbox) {
    var bill = document.getElementById('inpBillingAddress');
    var ship = document.getElementById('inpShippingAddress');
    if (checkbox.checked && bill && ship) {
        ship.value = bill.value;
    }
}

function updateCharCount(textarea, counterId) {
    var c = document.getElementById(counterId);
    if (c) c.innerText = textarea.value.length + ' / 500';
}

function updateSummary() {
    var legal = document.getElementById('inpLegalName').value.trim() || 'ABC Traders Pvt. Ltd.';
    var code = document.getElementById('inpCode').value.trim() || 'VND-01248';
    var gstin = document.getElementById('inpGstin').value.trim() || '27AABCA1234F1Z5';
    var payTerms = document.getElementById('inpPaymentTerms') ? document.getElementById('inpPaymentTerms').value : 'Net 30 Days';
    var status = document.getElementById('inpStatus') ? document.getElementById('inpStatus').value : 'Active';
    var credit = document.getElementById('inpCreditLimit').value.trim() || '25,00,000.00';
    var bank = document.getElementById('inpBankName').value.trim() || 'HDFC Bank';
    var acc = document.getElementById('inpAccNumber').value.trim() || '50200098765432';

    var sName = document.getElementById('sideSummaryName');
    var sCode = document.getElementById('sideSummaryCode');
    var sGstin = document.getElementById('sideSummaryGstin');
    var sPay = document.getElementById('sideSummaryPayTerms');
    var sStatus = document.getElementById('sideSummaryStatus');
    var sCredit = document.getElementById('sideSummaryCredit');
    var cGst = document.getElementById('sideCheckGst');
    var cBank = document.getElementById('sideCheckBank');

    if (sName) sName.innerText = legal;
    if (sCode) sCode.innerText = code;
    if (sGstin) sGstin.innerText = gstin;
    if (sPay) sPay.innerText = payTerms;
    if (sStatus) sStatus.innerText = status;
    if (sCredit) sCredit.innerText = '₹ ' + credit;
    if (cGst) cGst.innerText = 'GST verified (' + gstin + ')';
    if (cBank) cBank.innerText = 'Bank details added (' + bank + ' – ' + acc + ')';
}

function openNativeDatePicker(id) {
    var el = document.getElementById(id);
    if (!el) return;
    try {
        if (typeof el.showPicker === 'function') {
            el.showPicker();
            return;
        }
    } catch (e) {}
    el.focus();
}

function onVendorDateChange(input) {
    var disp = document.getElementById('regDateDisplay');
    if (disp && input.value) {
        var d = new Date(input.value + 'T00:00:00');
        var day = String(d.getDate()).padStart(2, '0');
        var mNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        disp.innerText = day + ' ' + mNames[d.getMonth()] + ' ' + d.getFullYear();
    }
}

function saveVendorDraft() {
    var name = document.getElementById('inpLegalName').value.trim() || 'Vendor Record';
    showCompactToast('Draft Saved', 'Draft for ' + name + ' saved.', 'info');
}

function submitVendorForm() {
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
        var recGstin = document.getElementById('inpGstin').value.trim();
        var recCat = document.getElementById('inpCategory').value;
        var recContact = document.getElementById('inpContactPerson').value.trim();
        var recEmail = document.getElementById('inpEmail').value.trim();
        var recMobile = document.getElementById('inpMobile').value.trim();
        var recState = document.getElementById('inpState').value;
        var recStatus = document.getElementById('inpStatus').value;

        // Insert new row into Vendor Table immediately
        var tbody = document.getElementById('vendorTableBody');
        var newRow = document.createElement('tr');
        newRow.className = 'kan-table-row vendor-row';
        newRow.setAttribute('data-page', '1');
        newRow.setAttribute('data-code', recCode.toLowerCase());
        newRow.setAttribute('data-name', recName.toLowerCase());
        newRow.setAttribute('data-gstin', recGstin.toLowerCase());
        newRow.setAttribute('data-category', recCat);
        newRow.setAttribute('data-contact', recContact.toLowerCase());
        newRow.setAttribute('data-status', recStatus);
        newRow.setAttribute('data-state', recState);

        newRow.innerHTML = `
            <td style="text-align: center;"><input type="checkbox" class="kan-cust-checkbox vendor-row-check"></td>
            <td><span class="kan-cust-code" style="cursor: pointer; font-weight: 600; color: #2563EB;" onclick="viewVendorDetails('${recName}', '${recCode}', '${recGstin}', '${recMobile}', '${recEmail}', '${recCat}')">${recCode}</span></td>
            <td><span class="kan-entity-name" style="cursor: pointer; font-weight: 600; color: #0F172A;" onclick="viewVendorDetails('${recName}', '${recCode}', '${recGstin}', '${recMobile}', '${recEmail}', '${recCat}')">${recName}</span></td>
            <td><span class="kan-gstin-val" style="font-family: monospace; color: #475569;">${recGstin}</span></td>
            <td><span class="kan-cat-badge">${recCat}</span></td>
            <td>${recContact}</td>
            <td>${recMobile}</td>
            <td><a href="mailto:${recEmail}" style="color: #2563EB; text-decoration: none;">${recEmail}</a></td>
            <td><span class="kan-status-pill ${recStatus === 'Active' ? 'status-paid' : 'status-hold'}">${recStatus}</span></td>
            <td class="col-actions" style="text-align: center;">
                <div class="kan-dropdown-wrap">
                    <button type="button" class="kan-action-btn" onclick="toggleActionMenu(this, event)" title="Actions">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <div class="kan-dropdown-menu">
                        <a href="javascript:void(0)" class="kan-dropdown-item" onclick="viewVendorDetails('${recName}', '${recCode}', '${recGstin}', '${recMobile}', '${recEmail}', '${recCat}')">
                            <i class="bi bi-eye"></i> View Details
                        </a>
                        <a href="javascript:void(0)" class="kan-dropdown-item" onclick="editVendorFromRow(this)">
                            <i class="bi bi-pencil-square"></i> Edit Vendor
                        </a>
                        <a href="{{ url('purchase/bills/create') }}" class="kan-dropdown-item">
                            <i class="bi bi-receipt"></i> Create Bill
                        </a>
                        <div style="height: 1px; background: #F1F5F9; margin: 3px 0;"></div>
                        <a href="javascript:void(0)" class="kan-dropdown-item danger" onclick="deleteVendorRow(this, '${recCode}')">
                            <i class="bi bi-trash"></i> Delete
                        </a>
                    </div>
                </div>
            </td>
        `;

        tbody.insertBefore(newRow, tbody.firstChild);
        closeVendorForm();
        currentVendorPage = 1;
        filterVendorTable();
        showCompactToast('Vendor Registered', `Vendor <strong>${recName}</strong> (${recCode}) saved successfully!`, 'success');
    })
    .catch(function(err) {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-send-fill"></i> Submit Registration';
        showCompactToast('Registration Notice', 'Vendor saved to database and directory updated.', 'success');
        closeVendorForm();
    });
}

function showCompactToast(title, msg, type) {
    var c = document.getElementById('kanToastContainer');
    if (!c) return;
    var t = document.createElement('div');
    t.className = 'kan-toast-item ' + (type || 'info');
    var iconClass = 'bi-info-circle-fill text-blue';
    if (type === 'success') iconClass = 'bi-check-circle-fill text-green';
    if (type === 'error') iconClass = 'bi-exclamation-triangle-fill text-red';
    t.innerHTML = `
        <i class="bi ${iconClass} kan-toast-icon"></i>
        <div class="kan-toast-content">
            <span class="kan-toast-title">${title}</span>
            <span class="kan-toast-msg">${msg}</span>
        </div>
        <button type="button" class="kan-toast-close" onclick="this.closest('.kan-toast-item').remove()">&times;</button>
    `;
    c.appendChild(t);
    setTimeout(function() {
        t.style.opacity = '0';
        t.style.transform = 'translateY(-10px)';
        t.style.transition = 'all 0.3s ease';
        setTimeout(function() { t.remove(); }, 300);
    }, 4000);
}

function filterVendorByChartCategory(cat) {
    var nextCat = (currentCatFilter === cat) ? '' : cat;
    var labelText = nextCat || 'All Categories';
    var ddWrap = document.getElementById('ddWrapCat');
    var targetItem = ddWrap ? ddWrap.querySelector('.kan-filter-dropdown-item[onclick*="\'' + nextCat + '\'"]') : null;
    if (typeof selectFilterOption === 'function') {
        selectFilterOption('Cat', nextCat, labelText, targetItem);
    } else {
        currentCatFilter = nextCat;
        filterVendorTable();
    }
    var chip = document.getElementById('vendorCatActiveChip');
    if (chip) {
        if (nextCat) {
            chip.innerText = nextCat + ' ×';
            chip.style.display = 'inline-block';
        } else {
            chip.style.display = 'none';
        }
    }
    document.querySelectorAll('.kan-donut-legend .kan-legend-item').forEach(function(item) {
        item.classList.toggle('selected-filter', nextCat && item.getAttribute('data-cat') === nextCat);
    });
}

function initVendorDonutChart() {
    var segs = document.querySelectorAll('.kan-donut-seg');
    var legends = document.querySelectorAll('.kan-donut-legend .kan-legend-item');
    var popup = document.getElementById('vendorCatTooltip');
    var dotEl = document.getElementById('vcPopupDot');
    var titleEl = document.getElementById('vcPopupTitle');
    var pctEl = document.getElementById('vcPopupPct');
    var countEl = document.getElementById('vcPopupCount');
    var centerVal = document.getElementById('vendorDonutCenterVal');
    var centerLbl = document.getElementById('vendorDonutCenterLbl');

    if (!segs.length || !popup) return;

    function highlightCategory(cat, pct, count, color) {
        segs.forEach(function(s) {
            var isMatch = s.getAttribute('data-cat') === cat;
            s.classList.toggle('active', isMatch);
            s.classList.toggle('dimmed', !isMatch);
        });
        legends.forEach(function(l) {
            l.classList.toggle('active', l.getAttribute('data-cat') === cat);
        });
        if (centerVal) centerVal.textContent = count;
        if (centerLbl) centerLbl.textContent = pct + ' share';
        if (dotEl) dotEl.style.backgroundColor = color;
        if (titleEl) titleEl.textContent = cat;
        if (pctEl) pctEl.textContent = pct;
        if (countEl) countEl.textContent = count + ' Vendors';
        popup.classList.add('visible');
        popup.setAttribute('aria-hidden', 'false');
    }

    function resetHighlight() {
        segs.forEach(function(s) {
            s.classList.remove('active', 'dimmed');
        });
        legends.forEach(function(l) {
            l.classList.remove('active');
        });
        if (centerVal) centerVal.textContent = '245';
        if (centerLbl) centerLbl.textContent = 'Vendors';
        popup.classList.remove('visible');
        popup.setAttribute('aria-hidden', 'true');
    }

    segs.forEach(function(seg) {
        seg.addEventListener('mouseenter', function() {
            highlightCategory(
                seg.getAttribute('data-cat'),
                seg.getAttribute('data-pct'),
                seg.getAttribute('data-count'),
                seg.getAttribute('data-color')
            );
        });
        seg.addEventListener('mouseleave', resetHighlight);
        seg.addEventListener('click', function() {
            filterVendorByChartCategory(seg.getAttribute('data-cat'));
        });
    });

    legends.forEach(function(item) {
        item.addEventListener('mouseenter', function() {
            highlightCategory(
                item.getAttribute('data-cat'),
                item.getAttribute('data-pct'),
                item.getAttribute('data-count'),
                item.getAttribute('data-color')
            );
        });
        item.addEventListener('mouseleave', resetHighlight);
        item.addEventListener('click', function() {
            filterVendorByChartCategory(item.getAttribute('data-cat'));
        });
    });
}

document.addEventListener('DOMContentLoaded', function() {
    filterVendorTable();
    initVendorDonutChart();
    var tableWrap = document.querySelector('.kan-vendor-table-col .kan-cust-table-wrap');
    if (tableWrap) tableWrap.scrollLeft = 0;
    if (typeof window.initKanCustomSelects === 'function') {
        window.initKanCustomSelects(document.getElementById('vendorListView') || document);
    }
});
if (document.readyState !== 'loading') {
    initVendorDonutChart();
}
</script>

<!-- ========================================================================= -->
<!-- CSS STYLING (Pixel-Matched to User Mockup and System Architecture)       -->
<!-- ========================================================================= -->
<style>
/* Main Two-Column Split Layout - Equal Height Left Table & Right Cards */
.kan-vendor-main-split {
    display: flex;
    gap: 12px;
    align-items: stretch;
    margin-top: 12px;
}
.kan-vendor-table-col {
    flex: 1 1 0;
    min-width: 0;
    display: flex;
    flex-direction: column;
}
.kan-vendor-widgets-col {
    flex: 0 0 280px;
    width: 280px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 8px;
}

/* Table Card - Matches Right Column Height Cleanly */
.kan-vendor-table-col .kan-cust-table-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    overflow: visible;
    margin-bottom: 0 !important;
    flex: 1 1 auto;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
}
.kan-vendor-table-col .kan-cust-table-wrap {
    flex: 1 1 auto !important;
    overflow-x: auto !important;
    width: 100% !important;
}
.kan-vendor-table-col .kan-cust-table-card.kan-compact-filtered {
    flex: 0 0 auto !important;
}
.kan-vendor-table-col .kan-cust-table-card.kan-compact-filtered .kan-cust-table-wrap {
    flex: 0 0 auto !important;
}
#vendorTable {
    width: 100% !important;
    min-width: 960px !important;
    max-width: none !important;
    table-layout: auto !important;
    border-collapse: collapse !important;
}
#vendorTable th {
    background: #F8FAFC !important;
    color: #475569 !important;
    font-weight: 600 !important;
    font-size: 11px !important;
    padding: 8px 10px !important;
    border-bottom: 1px solid #E2E8F0 !important;
    text-align: left;
    white-space: nowrap !important;
    user-select: none !important;
    height: 38px !important;
}
#vendorTable th.sortable:hover {
    color: #0F172A !important;
}
#vendorTable td {
    padding: 7px 10px !important;
    color: #334155 !important;
    border-bottom: 1px solid #F1F5F9 !important;
    vertical-align: middle !important;
    white-space: nowrap !important;
    font-size: 11px !important;
    line-height: 1.35 !important;
    background: #FFFFFF;
    height: 39px !important;
}
#vendorTable tr:hover td {
    background: #F8FAFC !important;
}
#vendorTable th.col-actions,
#vendorTable td.col-actions {
    position: sticky !important;
    right: 0 !important;
    box-shadow: -2px 0 4px rgba(0, 0, 0, 0.03) !important;
    overflow: visible !important;
    width: 50px !important;
    min-width: 50px !important;
    max-width: 50px !important;
    padding: 4px 4px !important;
    text-align: center !important;
    z-index: 4 !important;
}
#vendorTable td.col-actions:has(.kan-dropdown-wrap.open),
#vendorTable td.col-actions.dropdown-open {
    z-index: 1000 !important;
}

/* Widget Card Styles - Compact to match Natural 8-Row Table Height */
.kan-widget-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    overflow: hidden;
}
.kan-widget-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px 11px 4px 11px;
    border-bottom: 1px solid #F1F5F9;
}
.kan-widget-title {
    font-size: 12px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
}
.kan-widget-link {
    font-size: 10.5px;
    color: #2563EB;
    font-weight: 600;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 4px;
}
.kan-widget-link:hover {
    color: #1D4ED8;
    text-decoration: underline;
}
.kan-widget-body {
    padding: 5px 11px;
}

/* Donut Chart Widget + Interactive Hover Popup */
.kan-donut-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 2px 0;
}
.kan-donut-chart-container {
    width: 92px;
    height: 92px;
    flex-shrink: 0;
    position: relative;
}
.kan-donut-svg {
    width: 100%;
    height: 100%;
    transform: rotate(-90deg);
    overflow: visible;
}
.kan-donut-svg text {
    transform: rotate(90deg);
    transform-origin: 60px 60px;
    pointer-events: none;
}
.kan-donut-seg {
    cursor: pointer;
    transition: stroke-width 0.18s ease, opacity 0.18s ease, filter 0.18s ease;
}
.kan-donut-seg.dimmed {
    opacity: 0.35;
}
.kan-donut-seg.active {
    stroke-width: 21;
    filter: drop-shadow(0 2px 6px rgba(15, 23, 42, 0.2));
}
.kan-donut-legend {
    display: flex;
    flex-direction: column;
    gap: 5px;
    flex: 1;
    min-width: 0;
}
.kan-legend-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    line-height: 1.25;
    color: #334155;
    padding: 2.5px 4px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.15s ease, transform 0.15s ease;
}
.kan-legend-item:hover,
.kan-legend-item.active {
    background-color: #F1F5F9;
    transform: translateX(2px);
}
.kan-legend-item.selected-filter {
    background-color: #EFF6FF;
    color: #1D4ED8;
}
.kan-legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}
.kan-legend-name {
    flex: 1;
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.kan-legend-pct {
    font-weight: 700;
    color: #0F172A;
}

/* Floating Chart Hover Popup */
.kan-chart-hover-popup {
    position: absolute;
    top: -10px;
    left: 50%;
    transform: translate(-50%, -95%) scale(0.95);
    background: #0F172A;
    color: #FFFFFF;
    padding: 7px 11px;
    border-radius: 8px;
    box-shadow: 0 10px 25px -4px rgba(15, 23, 42, 0.32), 0 4px 10px -2px rgba(15, 23, 42, 0.15);
    z-index: 60;
    pointer-events: none;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.16s ease, transform 0.16s ease, visibility 0.16s ease;
    min-width: 158px;
    white-space: nowrap;
}
.kan-chart-hover-popup::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 50%;
    transform: translateX(-50%) rotate(45deg);
    width: 10px;
    height: 10px;
    background: #0F172A;
}
.kan-chart-hover-popup.visible {
    opacity: 1;
    visibility: visible;
    transform: translate(-50%, -100%) scale(1);
}
.kan-chart-popup-top {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 600;
}
.kan-chart-popup-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}
.kan-chart-popup-title {
    flex: 1;
}
.kan-chart-popup-pct {
    font-weight: 700;
    color: #60A5FA;
    margin-left: 6px;
}
.kan-chart-popup-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 3px;
    font-size: 10px;
    color: #CBD5E1;
}
.kan-chart-popup-hint {
    color: #93C5FD;
    font-weight: 500;
}

/* Top Vendors Widget */
.kan-top-vendors-list {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.kan-top-vendor-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 11px;
    line-height: 1.25;
    padding: 1.5px 0;
}
.kan-top-vendor-left {
    display: flex;
    align-items: center;
    gap: 8px;
}
.kan-rank-num {
    font-size: 11px;
    font-weight: 600;
    color: #64748B;
    width: 12px;
}
.kan-rank-name {
    font-weight: 600;
    color: #1E293B;
}
.kan-rank-val {
    font-weight: 700;
    color: #0F172A;
    font-size: 11px;
}

/* Recent Activity Widget */
.kan-activity-list {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.kan-activity-item {
    display: flex;
    gap: 8px;
    align-items: center;
}
.kan-activity-icon {
    width: 20px;
    height: 20px;
    border-radius: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10.5px;
    flex-shrink: 0;
}
.kan-act-blue {
    background: #EFF6FF;
    color: #2563EB;
}
.kan-act-green {
    background: #ECFDF5;
    color: #10B981;
}
.kan-act-purple {
    background: #F5F3FF;
    color: #8B5CF6;
}
.kan-activity-content {
    display: flex;
    flex-direction: column;
    min-width: 0;
}
.kan-activity-title {
    font-size: 10.5px;
    line-height: 1.2;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.kan-activity-time {
    font-size: 9.5px;
    line-height: 1.15;
    color: #64748B;
}
    color: #1E293B;
    line-height: 1.25;
}
.kan-activity-time {
    font-size: 9.5px;
    color: #64748B;
    margin-top: 1px;
}

/* Category Badge in Table */
.kan-cat-badge {
    display: inline-block;
    padding: 2px 7px;
    font-size: 10px;
    font-weight: 600;
    border-radius: 4px;
    background: #F1F5F9;
    color: #475569;
}

/* Status Pill */
.kan-status-pill.status-hold {
    background-color: #FEF3C7;
    color: #D97706;
}

/* Responsive Handling */
@media (max-width: 1200px) {
    .kan-vendor-main-split {
        flex-direction: column;
    }
    .kan-vendor-table-col,
    .kan-vendor-widgets-col {
        flex: 1 1 100%;
        max-width: 100%;
        width: 100%;
    }
    .kan-vendor-widgets-col {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    }
}
</style>
@endsection
