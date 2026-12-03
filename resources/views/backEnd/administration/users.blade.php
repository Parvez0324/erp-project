@extends('backEnd.master')

@section('mainContent')
<!-- Modern Floating Toast Notification Container -->
<div class="kan-toast-container" id="kanToastContainer"></div>

<div class="kan-customer-container" id="adminUsersView">

    <!-- 1. PAGE HEADER -->
    <div class="kan-cust-header">
        <div class="kan-cust-header-left">
            <a href="{{ route('home') }}" class="kan-cust-back-btn" title="Back to Dashboard">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-cust-title">Users &amp; Staff Management</h1>
                <p class="kan-cust-subtitle">Manage enterprise system users, role allocations, signatures, and credentials</p>
            </div>
        </div>
        <div class="kan-cust-header-actions">
            <a href="{{ route('admin.roles.index') }}" class="kan-btn-outline-action" title="Configure Roles &amp; Permissions">
                <i class="bi bi-shield-check" style="color: #2563EB;"></i> Roles &amp; Permissions
            </a>
            <a href="{{ route('admin.branding.index') }}" class="kan-btn-outline-action" title="Manage Company Logos &amp; Signatures">
                <i class="bi bi-images" style="color: #7C3AED;"></i> Company Branding
            </a>
            <button type="button" class="kan-btn-outline-action" onclick="exportUsersCSV()" title="Export Users to CSV">
                <i class="bi bi-download"></i> Export
            </button>
            <button type="button" class="kan-btn-primary-action" onclick="openUserModal('create')">
                <i class="bi bi-plus-lg"></i> Add User
            </button>
        </div>
    </div>

    <!-- 2. TOP METRIC SUMMARY CARDS -->
    <div class="kan-cust-metrics-grid">
        <!-- Card 1: Total Users -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-blue">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Total Users</span>
                    <span class="kan-cust-metric-value" id="metricTotalUsersValue">{{ $totalUsers }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> Enterprise</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="userBlueSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#userBlueSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 2: Active Accounts -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Active Accounts</span>
                    <span class="kan-cust-metric-value" id="metricActiveAccountsValue">{{ $activeUsers }}</span>
                    @php
                        $actPct = $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100) : 100;
                    @endphp
                    <span class="kan-cust-metric-trend trend-up" id="metricActiveAccountsTrend"><i class="bi bi-arrow-up-short"></i> {{ $actPct }}% Active</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="userGreenSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#userGreenSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 3: Administrators -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-purple">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Administrators</span>
                    <span class="kan-cust-metric-value" id="metricAdminUsersValue">{{ $adminCount }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-shield-fill-check"></i> Privileged</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="userPurpleSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#userPurpleSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 4: Digital Signatures -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-orange">
                    <i class="bi bi-pen-fill" style="color: #FFFFFF; font-size: 18px;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Digital Signatures</span>
                    <span class="kan-cust-metric-value" id="metricDigitalSignaturesValue">{{ $withSignature }}</span>
                    <span class="kan-cust-metric-trend" style="color: #0284C7; font-size: 11px; font-weight: 600;"><i class="bi bi-check2"></i> Verified</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="userOrangeSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#0284C7" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#0284C7" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#userOrangeSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#0284C7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <!-- 3. SEARCH & FILTER TOOLBAR (Instant Zero-Reload Filtering) -->
    <div class="kan-cust-filter-bar">
        <form method="GET" action="{{ route('admin.users.index') }}" class="kan-cust-filter-left" id="adminUserFilterForm" onsubmit="event.preventDefault(); applyUserFilters();" style="display: flex; align-items: center; gap: 8px; flex: 1 1 auto; margin: 0;">
            <!-- Search Box with Live Cross / Clear Button -->
            <div class="kan-cust-search-box" style="min-width: 280px; max-width: 380px; position: relative;">
                <i class="bi bi-search kan-cust-search-icon"></i>
                <input type="text" name="search" id="adminUserSearchInput" value="" class="kan-cust-search-input" placeholder="Search by name, email, or username..." autocomplete="off">
                <button type="button" id="adminUserSearchClearBtn" class="kan-search-clear-btn" onclick="clearUserSearchInput()" title="Clear search" style="display: none;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Custom Dropdown: Role with Tick -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapRole">
                <input type="hidden" name="role_id" id="filterRoleId" value="all">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleFilterDropdown('ddWrapRole', event)">
                    <span id="ddLabelRole">All Roles</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectUserFilter('Role', 'all', 'All Roles', this)">
                        <span>All Roles</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    @foreach($roles as $r)
                        <div class="kan-filter-dropdown-item" onclick="selectUserFilter('Role', '{{ $r->id }}', '{{ $r->name }}', this)">
                            <span>{{ $r->name }}</span>
                            <i class="bi bi-check2 kan-check-tick"></i>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Custom Dropdown: Status with Tick -->
            <div class="kan-filter-dropdown-wrap" id="ddWrapStatus">
                <input type="hidden" name="status" id="filterStatus" value="all">
                <button type="button" class="kan-filter-dropdown-btn" onclick="toggleFilterDropdown('ddWrapStatus', event)">
                    <span id="ddLabelStatus">All Status</span>
                    <i class="bi bi-chevron-down" style="font-size: 10px; color: #64748B;"></i>
                </button>
                <div class="kan-filter-dropdown-menu">
                    <div class="kan-filter-dropdown-item selected" onclick="selectUserFilter('Status', 'all', 'All Status', this)">
                        <span>All Status</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectUserFilter('Status', 'active', 'Active', this)">
                        <span>Active</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                    <div class="kan-filter-dropdown-item" onclick="selectUserFilter('Status', 'inactive', 'Inactive', this)">
                        <span>Inactive</span>
                        <i class="bi bi-check2 kan-check-tick"></i>
                    </div>
                </div>
            </div>
        </form>

        <div class="kan-cust-filter-right">
            <button type="button" id="clearUserFiltersBtn" class="kan-cust-clear-btn" onclick="resetAllUserFilters()" style="display: none;">
                <i class="bi bi-arrow-counterclockwise"></i> Clear Filters
            </button>
        </div>
    </div>

    <!-- 4. USERS ENTERPRISE DATA TABLE (100% Card Fit, Zero Horizontal Scroll, 3-Dot Actions) -->
    <div class="kan-cust-table-card">
        <div class="kan-cust-table-wrap" style="overflow: visible !important;">
            <table class="kan-cust-table" id="adminUsersTable" style="width: 100% !important; min-width: 0 !important; table-layout: fixed !important; border-collapse: separate !important; border-spacing: 0 !important;">
                <thead>
                    <tr>
                        <th style="width: 32px; text-align: center; padding: 8px 4px;">
                            <input type="checkbox" class="kan-cust-checkbox" id="checkAllUsers" onclick="toggleAllUserRows(this.checked)">
                        </th>
                        <th style="width: 21%; padding: 8px 8px;">User Profile</th>
                        <th style="width: 19%; padding: 8px 8px;">Email &amp; Contact</th>
                        <th style="width: 17%; padding: 8px 8px;">Designation &amp; Dept</th>
                        <th style="width: 14%; padding: 8px 8px;">Assigned Role</th>
                        <th style="width: 10%; text-align: center; padding: 8px 4px;">Digital Signature</th>
                        <th style="width: 12%; text-align: center; padding: 8px 6px; white-space: nowrap;">Status</th>
                        <th class="col-actions" style="width: 65px; text-align: center; padding: 8px 4px; white-space: nowrap;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $u)
                        @php
                            $roleName = $u->role->name ?? 'Standard User';
                            $isSuperAdmin = ($u->id == 1 || $u->role_id == 1);
                            $roleBadgeColor = '#2563EB';
                            $roleBgColor = '#EFF6FF';
                            if ($isSuperAdmin) {
                                $roleBadgeColor = '#7C3AED';
                                $roleBgColor = '#F5F3FF';
                            } elseif (stripos($roleName, 'manager') !== false) {
                                $roleBadgeColor = '#059669';
                                $roleBgColor = '#ECFDF5';
                            } elseif (stripos($roleName, 'accountant') !== false) {
                                $roleBadgeColor = '#D97706';
                                $roleBgColor = '#FFFBEB';
                            } elseif (stripos($roleName, 'staff') !== false) {
                                $roleBadgeColor = '#0891B2';
                                $roleBgColor = '#ECFEFF';
                            }
                        @endphp
                        <tr class="customer-row" 
                            id="userRow_{{ $u->id }}"
                            data-user-id="{{ $u->id }}"
                            data-role-id="{{ $u->role_id ?? '' }}" 
                            data-status="{{ $u->is_active ? 'active' : 'inactive' }}" 
                            data-search="{{ strtolower($u->name . ' ' . $u->email . ' ' . ($u->username ?? '') . ' ' . ($u->phone ?? '') . ' ' . ($u->designation ?? '') . ' ' . ($u->department ?? '') . ' ' . ($roleName ?? '')) }}">
                            <!-- Checkbox -->
                            <td style="text-align: center; padding: 7px 4px;">
                                <input type="checkbox" class="kan-cust-checkbox user-row-chk" value="{{ $u->id }}">
                            </td>

                            <!-- User Profile -->
                            <td style="padding: 7px 8px; overflow: hidden;">
                                <div style="display: flex; align-items: center; gap: 7px; min-width: 0;">
                                    @if(!empty($u->avatar) && file_exists(base_path($u->avatar)))
                                        <img src="{{ asset($u->avatar) }}" alt="{{ $u->name }}" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover; border: 1px solid #CBD5E1; flex-shrink: 0;">
                                    @else
                                        <div style="width: 30px; height: 30px; border-radius: 50%; background: linear-gradient(135deg, #3B82F6, #1D4ED8); color: #FFFFFF; font-weight: 700; font-size: 10.5px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 1px 3px rgba(37,99,235,0.2);">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}{{ strtoupper(substr(strstr($u->name, ' ') ?: ' ', 1, 1)) }}
                                        </div>
                                    @endif
                                    <div style="min-width: 0; overflow: hidden;">
                                        <div style="font-weight: 600; color: #0F172A; font-size: 12px; display: flex; align-items: center; gap: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            <span style="overflow: hidden; text-overflow: ellipsis;">{{ $u->name }}</span>
                                            @if($isSuperAdmin)
                                                <span title="Primary Super Administrator" style="display: inline-flex; align-items: center; gap: 2px; padding: 0 4px; font-size: 9px; font-weight: 700; border-radius: 3px; background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; flex-shrink: 0;">
                                                    <i class="bi bi-star-fill" style="font-size: 7.5px;"></i> Super Admin
                                                </span>
                                            @endif
                                        </div>
                                        <span class="kan-cust-code" style="font-size: 10px; color: #64748B;">&#64;{{ $u->username ?? 'user' }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Email & Phone -->
                            <td style="padding: 7px 8px; overflow: hidden;">
                                <div style="font-weight: 500; color: #334155; font-size: 11.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $u->email }}</div>
                                <div style="font-size: 10px; color: #64748B;">{!! $u->phone ? e($u->phone) : '&mdash;' !!}</div>
                            </td>

                            <!-- Designation & Dept -->
                            <td style="padding: 7px 8px; overflow: hidden;">
                                <div style="font-weight: 500; color: #1E293B; font-size: 11.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $u->designation ?? 'Team Member' }}</div>
                                <div style="font-size: 10px; color: #64748B;">{{ $u->department ?? 'General' }}</div>
                            </td>

                            <!-- Assigned Role -->
                            <td style="padding: 7px 8px; overflow: hidden;">
                                <span style="display: inline-flex; align-items: center; gap: 4px; padding: 2px 7px; border-radius: 4px; font-size: 11px; font-weight: 600; background: {{ $roleBgColor }}; color: {{ $roleBadgeColor }}; border: 1px solid {{ $roleBadgeColor }}33; white-space: nowrap;">
                                    <i class="bi bi-shield-lock" style="font-size: 9.5px;"></i>
                                    {{ $roleName }}
                                </span>
                            </td>

                            <!-- Digital Signature -->
                            <td style="text-align: center; padding: 7px 4px;">
                                @if(!empty($u->signature) && file_exists(base_path($u->signature)))
                                    <button type="button" style="border: 1px solid #BBF7D0; background: #F0FDF4; padding: 2px 6px; border-radius: 4px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" onclick="previewSignature('{{ asset($u->signature) }}', '{{ $u->name }}')" title="View Digital Signature">
                                        <img src="{{ asset($u->signature) }}" alt="Sign" style="height: 15px; max-width: 40px; object-fit: contain;">
                                        <span style="font-size: 9.5px; color: #16A34A; font-weight: 600;">Uploaded</span>
                                    </button>
                                @else
                                    <span style="display: inline-flex; align-items: center; gap: 2px; padding: 1px 5px; border-radius: 4px; font-size: 10px; color: #94A3B8; background: #F8FAFC; border: 1px dashed #CBD5E1;">
                                        <i class="bi bi-dash"></i> None
                                    </span>
                                @endif
                            </td>

                            <!-- Status Toggle (Never truncated) -->
                            <td style="text-align: center; padding: 7px 6px; white-space: nowrap;">
                                @if($isSuperAdmin)
                                    <span style="display: inline-flex; align-items: center; gap: 3px; padding: 2px 8px; border-radius: 10px; background: #DCFCE7; color: #16A34A; font-size: 10.5px; font-weight: 600;">
                                        <i class="bi bi-shield-check"></i> Always Active
                                    </span>
                                @else
                                    <button type="button" onclick="toggleUserStatus({{ $u->id }}, this)" style="border: none; background: none; cursor: pointer; padding: 0;" title="Click to toggle status">
                                        @if($u->is_active)
                                            <span style="display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 10px; background: #DCFCE7; color: #16A34A; font-size: 10.5px; font-weight: 600;">
                                                <span style="width: 5px; height: 5px; border-radius: 50%; background: #16A34A;"></span> Active
                                            </span>
                                        @else
                                            <span style="display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 10px; background: #F1F5F9; color: #64748B; font-size: 10.5px; font-weight: 600;">
                                                <span style="width: 5px; height: 5px; border-radius: 50%; background: #94A3B8;"></span> Inactive
                                            </span>
                                        @endif
                                    </button>
                                @endif
                            </td>

                            <!-- 3-Dot Actions Column with Smart Popup Menu -->
                            <td class="col-actions" style="text-align: center; padding: 7px 4px; width: 64px; overflow: visible !important;">
                                <div class="kan-dropdown-wrap" id="userActionWrap_{{ $u->id }}">
                                    <button type="button" class="kan-action-btn" onclick="toggleUserActionDropdown('userActionWrap_{{ $u->id }}', event)" title="User Actions">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <div class="kan-dropdown-menu">
                                        <div class="kan-dd-header">User Actions</div>
                                        <a href="javascript:void(0)" class="kan-dropdown-item" onclick="openEditUserModal({{ $u->id }}); closeAllDropdowns();">
                                            <i class="bi bi-pencil-square" style="font-size: 11px; color: #2563EB;"></i>
                                            <span>Edit User Details</span>
                                        </a>
                                        <a href="{{ route('admin.roles.index') }}" class="kan-dropdown-item" onclick="closeAllDropdowns();">
                                            <i class="bi bi-shield-check" style="font-size: 11px; color: #7C3AED;"></i>
                                            <span>Roles &amp; Permissions</span>
                                        </a>
                                        <a href="javascript:void(0)" class="kan-dropdown-item" onclick="openResetPasswordModal({{ $u->id }}); closeAllDropdowns();">
                                            <i class="bi bi-key" style="font-size: 11px; color: #D97706;"></i>
                                            <span>Reset Password</span>
                                        </a>
                                        @if(!empty($u->signature) && file_exists(base_path($u->signature)))
                                            <a href="javascript:void(0)" class="kan-dropdown-item" onclick="previewSignature('{{ asset($u->signature) }}', '{{ addslashes($u->name) }}'); closeAllDropdowns();">
                                                <i class="bi bi-eye" style="font-size: 11px; color: #0D9488;"></i>
                                                <span>View Signature</span>
                                            </a>
                                        @else
                                            <a href="javascript:void(0)" class="kan-dropdown-item" onclick="openSignatureUploadModal({{ $u->id }}); closeAllDropdowns();">
                                                <i class="bi bi-pen" style="font-size: 11px; color: #0D9488;"></i>
                                                <span>Upload Signature</span>
                                            </a>
                                        @endif
                                        <div class="kan-dropdown-divider"></div>
                                        @if($isSuperAdmin)
                                            <div class="kan-dropdown-item" style="cursor: default; opacity: 0.7; justify-content: space-between;">
                                                <div style="display: flex; align-items: center; gap: 7px;">
                                                    <i class="bi bi-shield-lock-fill" style="font-size: 11px; color: #64748B;"></i>
                                                    <span style="color: #64748B; font-size: 10.5px;">System Root</span>
                                                </div>
                                                <span style="font-size: 8.5px; font-weight: 700; padding: 1px 5px; border-radius: 4px; background: #F1F5F9; color: #64748B;">PROTECTED</span>
                                            </div>
                                        @else
                                            <a href="javascript:void(0)" class="kan-dropdown-item" onclick="toggleUserStatusFromMenu({{ $u->id }}); closeAllDropdowns();">
                                                @if($u->is_active)
                                                    <i class="bi bi-pause-circle" style="font-size: 11px; color: #F59E0B;"></i>
                                                    <span>Deactivate Account</span>
                                                @else
                                                    <i class="bi bi-play-circle" style="font-size: 11px; color: #16A34A;"></i>
                                                    <span>Activate Account</span>
                                                @endif
                                            </a>
                                            @if($u->id != auth()->id())
                                                <a href="javascript:void(0)" class="kan-dropdown-item danger" onclick="deleteUserRecord({{ $u->id }}, '{{ addslashes($u->name) }}'); closeAllDropdowns();">
                                                    <i class="bi bi-trash3" style="font-size: 11px; color: #DC2626;"></i>
                                                    <span>Delete Account</span>
                                                </a>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="usersServerEmptyRow">
                            <td colspan="8" style="text-align: center; padding: 36px 16px; color: #64748B;">
                                <i class="bi bi-people" style="font-size: 28px; color: #CBD5E1; display: block; margin-bottom: 6px;"></i>
                                <div style="font-weight: 600; font-size: 12.5px; color: #334155;">No users found</div>
                                <div style="font-size: 11px; color: #94A3B8; margin-top: 3px;">Try adjusting search terms or click Add User above.</div>
                            </td>
                        </tr>
                    @endforelse
                    <tr id="usersEmptyStateRow" style="display: none;">
                        <td colspan="8" style="text-align: center; padding: 36px 16px; color: #64748B;">
                            <i class="bi bi-people" style="font-size: 28px; color: #CBD5E1; display: block; margin-bottom: 6px;"></i>
                            <div style="font-weight: 600; font-size: 12.5px; color: #334155;">No users found</div>
                            <div style="font-size: 11px; color: #94A3B8; margin-top: 3px;">No user records match your selected filters.</div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Table Footer / Stats -->
        <div class="kan-cust-table-footer">
            <div>
                Showing <strong id="usersVisibleCount">{{ count($users) }}</strong> enterprise user account(s)
            </div>
            <div style="font-size: 11px; color: #64748B;">
                Protected by Role-Based Access Control (RBAC)
            </div>
        </div>
    </div>
</div>

<!-- =========================================================================
     NEXT-GEN COMPACT ENTERPRISE USER MODAL (Widescreen, Interactive, Zero-Scroll)
     ========================================================================= -->
<div id="userFormModal" class="kan-luxury-modal-overlay" style="display: none;" onclick="if(event.target===this) closeUserModal()">
    <div class="kan-luxury-modal kan-compact-user-modal">
        <!-- Elevated Modal Header -->
        <div class="kan-luxury-modal-header">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div class="kan-modal-icon-badge">
                    <i class="bi bi-person-fill-gear"></i>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <h3 id="userModalTitle" style="font-size: 14px; font-weight: 700; color: #0F172A; margin: 0; line-height: 1.2;">Add New Enterprise User</h3>
                        <span class="kan-badge-rbac">RBAC</span>
                    </div>
                    <p style="font-size: 11px; color: #64748B; margin: 1px 0 0 0;">Configure user credentials, roles, and digital authentication assets</p>
                </div>
            </div>
            <button type="button" onclick="closeUserModal()" class="kan-modal-close-btn" title="Close Modal">
                <i class="bi bi-x-lg" style="font-size: 11px;"></i>
            </button>
        </div>

        <!-- Modal Form Body -->
        <form id="userForm" method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="user_id" id="userIdField" value="">

            <div class="kan-user-modal-split-body">
                <!-- LEFT COLUMN: Profile Credentials & Role Details (62%) -->
                <div class="kan-user-form-left-col">
                    <div class="kan-form-sec-title">
                        <i class="bi bi-person-vcard"></i> CREDENTIALS &amp; ROLE
                    </div>

                    <!-- Row 1: Full Name & Username -->
                    <div class="kan-form-row-2col">
                        <div>
                            <label class="kan-form-label">
                                Full Name <span class="req-star">*</span>
                            </label>
                            <div class="kan-form-input-wrap">
                                <i class="bi bi-person kan-input-lead-icon"></i>
                                <input type="text" name="name" id="userNameInput" required placeholder="e.g. Imran Khan" class="kan-luxury-input">
                            </div>
                        </div>

                        <div>
                            <label class="kan-form-label">
                                Username <span class="kan-opt-hint">(handle)</span>
                            </label>
                            <div class="kan-form-input-wrap">
                                <i class="bi bi-at kan-input-lead-icon"></i>
                                <input type="text" name="username" id="userUsernameInput" placeholder="e.g. imran.khan" class="kan-luxury-input">
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Email & Phone -->
                    <div class="kan-form-row-2col">
                        <div>
                            <label class="kan-form-label">
                                Email Address <span class="req-star">*</span>
                            </label>
                            <div class="kan-form-input-wrap">
                                <i class="bi bi-envelope kan-input-lead-icon"></i>
                                <input type="email" name="email" id="userEmailInput" required placeholder="name@company.com" class="kan-luxury-input">
                            </div>
                        </div>

                        <div>
                            <label class="kan-form-label">
                                Phone Number
                            </label>
                            <div class="kan-form-input-wrap">
                                <i class="bi bi-telephone kan-input-lead-icon"></i>
                                <input type="text" name="phone" id="userPhoneInput" placeholder="+91 98765 43210" class="kan-luxury-input">
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Role & Password -->
                    <div class="kan-form-row-2col">
                        <div>
                            <label class="kan-form-label">
                                Assign Role <span class="req-star">*</span>
                            </label>
                            <div class="kan-custom-select-wrap" id="userRoleCustomWrap">
                                <input type="hidden" name="role_id" id="userRoleIdInput" value="2" required>
                                <button type="button" class="kan-custom-select-trigger" onclick="toggleCustomRoleSelect(event)" id="userRoleTriggerBtn">
                                    <span style="display: flex; align-items: center; gap: 8px; overflow: hidden;">
                                        <i id="userRoleTriggerIcon" class="bi bi-shield-lock-fill" style="color: #2563EB; font-size: 13px;"></i>
                                        <span id="userRoleTriggerLabel" class="kan-select-value-text">Admin</span>
                                    </span>
                                    <i class="bi bi-chevron-down kan-select-chevron"></i>
                                </button>
                                <div class="kan-custom-select-menu" id="userRoleMenu">
                                    @foreach($roles as $r)
                                        <div class="kan-custom-select-option {{ $r->id == 2 ? 'selected' : '' }}" 
                                             data-id="{{ $r->id }}" 
                                             data-name="{{ $r->name }}"
                                             onclick="setCustomRoleSelection({{ $r->id }}, '{{ addslashes($r->name) }}', this)">
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                @if($r->id == 1)
                                                    <i class="bi bi-star-fill" style="color: #F59E0B; font-size: 11px;"></i>
                                                @elseif($r->id == 2)
                                                    <i class="bi bi-shield-lock-fill" style="color: #2563EB; font-size: 11px;"></i>
                                                @elseif(stripos($r->name, 'manager') !== false)
                                                    <i class="bi bi-person-badge" style="color: #10B981; font-size: 11px;"></i>
                                                @elseif(stripos($r->name, 'accountant') !== false)
                                                    <i class="bi bi-calculator" style="color: #F59E0B; font-size: 11px;"></i>
                                                @elseif(stripos($r->name, 'sales') !== false)
                                                    <i class="bi bi-graph-up-arrow" style="color: #3B82F6; font-size: 11px;"></i>
                                                @else
                                                    <i class="bi bi-person" style="color: #64748B; font-size: 11px;"></i>
                                                @endif
                                                <span>{{ $r->name }}</span>
                                            </div>
                                            <i class="bi bi-check2 kan-option-tick"></i>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="kan-form-label">
                                Password <span id="pwdRequiredStar" class="req-star">*</span>
                                <span id="pwdHint" class="kan-pwd-hint">(keep current if blank)</span>
                            </label>
                            <div class="kan-form-input-wrap">
                                <i class="bi bi-key kan-input-lead-icon"></i>
                                <input type="password" name="password" id="userPasswordInput" placeholder="Min 6 characters" class="kan-luxury-input" style="padding-right: 32px;">
                                <button type="button" onclick="togglePasswordVisibility('userPasswordInput', this)" class="kan-pwd-eye-btn" title="Toggle Password Visibility">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Row 4: Designation & Department -->
                    <div class="kan-form-row-2col" style="margin-bottom: 0;">
                        <div>
                            <label class="kan-form-label">
                                Designation / Title
                            </label>
                            <div class="kan-form-input-wrap">
                                <i class="bi bi-briefcase kan-input-lead-icon"></i>
                                <input type="text" name="designation" id="userDesignationInput" placeholder="e.g. Accounts Manager" class="kan-luxury-input">
                            </div>
                        </div>

                        <div>
                            <label class="kan-form-label">
                                Department
                            </label>
                            <div class="kan-form-input-wrap">
                                <i class="bi bi-building kan-input-lead-icon"></i>
                                <input type="text" name="department" id="userDepartmentInput" placeholder="e.g. Finance &amp; Accounts" class="kan-luxury-input">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: Digital Assets & Sign-in Status (38%) -->
                <div class="kan-user-form-right-col">
                    <div class="kan-form-sec-title">
                        <i class="bi bi-shield-lock-fill"></i> ASSETS &amp; ACCESS
                    </div>

                    <div class="kan-assets-stack">
                        <!-- Avatar / Photo Card -->
                        <div class="kan-asset-drop-card" onclick="document.getElementById('avatarFileInput').click()" id="avatarDropCard" title="Click to browse profile photo">
                            <input type="file" name="avatar" id="avatarFileInput" accept="image/*" style="display: none;" onchange="handleFileDropzone(this, 'avatarPreviewImg', 'avatarPlaceholder')">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="kan-asset-thumb-box">
                                    <img id="avatarPreviewImg" src="" class="kan-dropzone-avatar-preview" style="display: none;">
                                    <div id="avatarPlaceholder" class="kan-asset-icon-badge blue">
                                        <i class="bi bi-camera"></i>
                                    </div>
                                </div>
                                <div style="text-align: left; flex: 1;">
                                    <div class="kan-asset-title">Profile Photo</div>
                                    <div class="kan-asset-hint">Click or drop avatar (PNG, JPG)</div>
                                </div>
                                <span class="kan-asset-upload-btn"><i class="bi bi-upload"></i></span>
                            </div>
                        </div>

                        <!-- Signature Card -->
                        <div class="kan-asset-drop-card" onclick="document.getElementById('signatureFileInput').click()" id="sigDropCard" title="Click to browse digital signature">
                            <input type="file" name="signature" id="signatureFileInput" accept="image/*" style="display: none;" onchange="handleFileDropzone(this, 'sigPreviewImg', 'sigPlaceholder')">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="kan-asset-thumb-box">
                                    <img id="sigPreviewImg" src="" class="kan-dropzone-sig-preview" style="display: none;">
                                    <div id="sigPlaceholder" class="kan-asset-icon-badge purple">
                                        <i class="bi bi-pen"></i>
                                    </div>
                                </div>
                                <div style="text-align: left; flex: 1;">
                                    <div class="kan-asset-title">Digital Signature</div>
                                    <div class="kan-asset-hint">For Invoices &amp; Bills (SVG, PNG)</div>
                                </div>
                                <span class="kan-asset-upload-btn"><i class="bi bi-upload"></i></span>
                            </div>
                        </div>

                        <!-- Account Status Card -->
                        <div class="kan-status-pill-card">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span class="kan-status-icon-dot"></span>
                                <div>
                                    <div class="kan-status-main-text">Account Active</div>
                                    <div class="kan-status-sub-text">Authorized to sign in to ERP</div>
                                </div>
                            </div>
                            <label class="kan-switch">
                                <input type="checkbox" name="is_active" id="userActiveCheck" value="1" checked>
                                <span class="kan-switch-slider"></span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Elevated Modal Footer -->
            <div class="kan-luxury-modal-footer">
                <button type="button" onclick="closeUserModal()" class="kan-btn-outline-action" style="height: 32px; padding: 0 16px; font-size: 11.5px;">
                    Cancel
                </button>
                <button type="submit" class="kan-btn-primary-action" style="height: 32px; padding: 0 18px; font-size: 11.5px; font-weight: 600; border-radius: 7px; background: linear-gradient(135deg, #2563EB, #1D4ED8); box-shadow: 0 2px 6px rgba(37,99,235,0.25);">
                    <i class="bi bi-check2-circle"></i> Save User Record
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SIGNATURE POPUP MODAL -->
<div id="sigPreviewModal" style="display: none; position: fixed; inset: 0; z-index: 9999999; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(2px); align-items: center; justify-content: center;">
    <div style="background: #FFFFFF; border-radius: 8px; padding: 16px; width: 100%; max-width: 320px; text-align: center; box-shadow: 0 16px 28px rgba(0,0,0,0.12);">
        <h4 id="sigModalUser" style="font-size: 12.5px; font-weight: 700; color: #0F172A; margin: 0 0 10px 0;">Digital Signature</h4>
        <div style="border: 1px dashed #CBD5E1; border-radius: 6px; padding: 14px; background: #FAFAFA; margin-bottom: 12px;">
            <img id="sigModalImg" src="" alt="Signature" style="max-height: 60px; max-width: 100%; object-fit: contain;">
        </div>
        <button type="button" onclick="closeSigPreviewModal()" class="kan-btn-outline-action" style="padding: 4px 14px; font-size: 11px;">
            Close
        </button>
    </div>
</div>

<script>
window.allUsersMap = {
@foreach($users as $u)
    {{ $u->id }}: @json($u),
@endforeach
};

function showCompactToast(title, msg, type) {
    if (typeof window.showModernToast === 'function') {
        window.showModernToast(title, msg, type);
    } else if (typeof window.showToast === 'function') {
        window.showToast(title, msg, type);
    }
}

// Dropdown controllers for Filter (Roles/Status) and 3-Dot Actions
function toggleFilterDropdown(wrapId, e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    var wrap = document.getElementById(wrapId);
    if (!wrap) return;

    var wasOpen = wrap.classList.contains('open');
    closeAllDropdowns();

    if (!wasOpen) {
        var rect = wrap.getBoundingClientRect();
        var spaceBelow = window.innerHeight - rect.bottom;
        if (spaceBelow < 220) {
            wrap.classList.add('dropup');
        } else {
            wrap.classList.remove('dropup');
        }
        wrap.classList.add('open');
    }
}

function toggleUserActionDropdown(wrapId, e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    var wrap = document.getElementById(wrapId);
    if (!wrap) return;

    var wasOpen = wrap.classList.contains('open');
    closeAllDropdowns();

    if (!wasOpen) {
        var rect = wrap.getBoundingClientRect();
        var spaceBelow = window.innerHeight - rect.bottom;
        if (spaceBelow < 230) {
            wrap.classList.add('dropup');
        } else {
            wrap.classList.remove('dropup');
        }
        wrap.classList.add('open');

        // Elevate current td and tr stacking contexts so popup sits above all lower table rows
        var td = wrap.closest('td');
        var tr = wrap.closest('tr');
        if (td) {
            td.classList.add('dropdown-open');
            td.style.zIndex = '1000';
            td.style.position = 'relative';
        }
        if (tr) {
            tr.classList.add('has-open-dropdown');
            tr.style.zIndex = '1000';
            tr.style.position = 'relative';
        }
    }
}

function closeAllDropdowns() {
    document.querySelectorAll('.kan-dropdown-wrap.open, .kan-filter-dropdown-wrap.open, .kan-custom-select-wrap.open').forEach(function(el) {
        el.classList.remove('open');
    });
    document.querySelectorAll('#adminUsersTable td.col-actions').forEach(function(td) {
        td.classList.remove('dropdown-open');
        td.style.zIndex = '';
        td.style.position = '';
    });
    document.querySelectorAll('#adminUsersTable tr').forEach(function(tr) {
        tr.classList.remove('has-open-dropdown');
        tr.style.zIndex = '';
        tr.style.position = '';
    });
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('.kan-dropdown-wrap') && !e.target.closest('.kan-filter-dropdown-wrap') && !e.target.closest('.kan-custom-select-wrap')) {
        closeAllDropdowns();
    }
});

// Custom Luxury Role Select Functions
function toggleCustomRoleSelect(e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }
    var wrap = document.getElementById('userRoleCustomWrap');
    if (!wrap) return;
    var wasOpen = wrap.classList.contains('open');
    closeAllDropdowns();
    if (!wasOpen) {
        var rect = wrap.getBoundingClientRect();
        var spaceBelow = window.innerHeight - rect.bottom;
        if (spaceBelow < 220) {
            wrap.classList.add('dropup');
        } else {
            wrap.classList.remove('dropup');
        }
        wrap.classList.add('open');
    }
}

function setCustomRoleSelection(id, name, el) {
    var input = document.getElementById('userRoleIdInput');
    if (input) input.value = id;
    var label = document.getElementById('userRoleTriggerLabel');
    if (label) label.innerText = name;

    var iconEl = document.getElementById('userRoleTriggerIcon');
    if (iconEl) {
        var lower = (name || '').toLowerCase();
        if (id == 1) {
            iconEl.className = 'bi bi-star-fill';
            iconEl.style.color = '#F59E0B';
        } else if (id == 2) {
            iconEl.className = 'bi bi-shield-lock-fill';
            iconEl.style.color = '#2563EB';
        } else if (lower.indexOf('manager') !== -1) {
            iconEl.className = 'bi bi-person-badge';
            iconEl.style.color = '#10B981';
        } else if (lower.indexOf('accountant') !== -1) {
            iconEl.className = 'bi bi-calculator';
            iconEl.style.color = '#F59E0B';
        } else if (lower.indexOf('sales') !== -1) {
            iconEl.className = 'bi bi-graph-up-arrow';
            iconEl.style.color = '#3B82F6';
        } else {
            iconEl.className = 'bi bi-person';
            iconEl.style.color = '#64748B';
        }
    }

    var menu = document.getElementById('userRoleMenu');
    if (menu) {
        menu.querySelectorAll('.kan-custom-select-option').forEach(function(opt) {
            opt.classList.remove('selected');
        });
    }
    if (el) {
        el.classList.add('selected');
    } else {
        var match = document.querySelector('.kan-custom-select-option[data-id="' + id + '"]');
        if (match) match.classList.add('selected');
    }
    var wrap = document.getElementById('userRoleCustomWrap');
    if (wrap) wrap.classList.remove('open');
}

function selectUserFilter(type, value, label, el) {
    var hidden = document.getElementById('filter' + type + (type === 'Role' ? 'Id' : ''));
    if (hidden) hidden.value = value;
    var labelEl = document.getElementById('ddLabel' + type);
    if (labelEl) labelEl.innerText = label;

    var menu = el.closest('.kan-filter-dropdown-menu');
    if (menu) {
        menu.querySelectorAll('.kan-filter-dropdown-item').forEach(function(i) {
            i.classList.remove('selected');
        });
        el.classList.add('selected');
    }
    var wrap = el.closest('.kan-filter-dropdown-wrap');
    if (wrap) wrap.classList.remove('open');

    // Instant client-side filtering (Zero Page Reload, Zero URL pollution)
    applyUserFilters();
}

// 0ms Instant Client-Side Live Filter Engine
function applyUserFilters() {
    var searchInput = document.getElementById('adminUserSearchInput');
    var q = searchInput ? searchInput.value.toLowerCase().trim() : '';

    // Toggle search clear (cross) button
    var clearSearchBtn = document.getElementById('adminUserSearchClearBtn');
    if (clearSearchBtn) {
        if (q.length > 0) {
            clearSearchBtn.style.setProperty('display', 'inline-flex', 'important');
        } else {
            clearSearchBtn.style.setProperty('display', 'none', 'important');
        }
    }

    var roleHidden = document.getElementById('filterRoleId');
    var selectedRole = roleHidden ? roleHidden.value : 'all';

    var statusHidden = document.getElementById('filterStatus');
    var selectedStatus = statusHidden ? statusHidden.value : 'all';

    var rows = document.querySelectorAll('#adminUsersTable tbody tr.customer-row');
    var visibleCount = 0;

    rows.forEach(function(r) {
        var rowRoleId = r.getAttribute('data-role-id') || '';
        var rowStatus = r.getAttribute('data-status') || '';
        var searchTarget = (r.getAttribute('data-search') || r.textContent).toLowerCase();

        var matchesSearch = (!q || searchTarget.indexOf(q) !== -1);
        var matchesRole = (selectedRole === 'all' || rowRoleId === selectedRole);
        var matchesStatus = (selectedStatus === 'all' || rowStatus === selectedStatus);

        if (matchesSearch && matchesRole && matchesStatus) {
            r.style.display = '';
            visibleCount++;
        } else {
            r.style.display = 'none';
        }
    });

    // Update visible accounts counter in footer
    var countEl = document.getElementById('usersVisibleCount');
    if (countEl) countEl.innerText = visibleCount;

    // Toggle empty state placeholder row
    var emptyRow = document.getElementById('usersEmptyStateRow');
    if (emptyRow) {
        emptyRow.style.display = (visibleCount === 0) ? '' : 'none';
    }

    // Toggle interactive "Clear Filters" button
    var clearFiltersBtn = document.getElementById('clearUserFiltersBtn');
    if (clearFiltersBtn) {
        var hasActiveFilter = (q.length > 0 || (selectedRole !== 'all' && selectedRole !== '') || (selectedStatus !== 'all' && selectedStatus !== ''));
        if (hasActiveFilter) {
            clearFiltersBtn.classList.add('visible');
            clearFiltersBtn.style.setProperty('display', 'inline-flex', 'important');
        } else {
            clearFiltersBtn.classList.remove('visible');
            clearFiltersBtn.style.setProperty('display', 'none', 'important');
        }
    }

    // Always keep browser URL clean (Zero query string parameters)
    if (window.location.search) {
        window.history.replaceState({}, document.title, window.location.pathname);
    }
}

// Clear Search input cross button handler
function clearUserSearchInput() {
    var searchInput = document.getElementById('adminUserSearchInput');
    if (searchInput) {
        searchInput.value = '';
        searchInput.focus();
    }
    var clearSearchBtn = document.getElementById('adminUserSearchClearBtn');
    if (clearSearchBtn) {
        clearSearchBtn.style.setProperty('display', 'none', 'important');
    }
    applyUserFilters();
}

// Interactive "Clear Filters" button handler
function resetAllUserFilters() {
    // 1. Reset search input
    var searchInput = document.getElementById('adminUserSearchInput');
    if (searchInput) searchInput.value = '';
    var clearSearchBtn = document.getElementById('adminUserSearchClearBtn');
    if (clearSearchBtn) {
        clearSearchBtn.style.setProperty('display', 'none', 'important');
    }

    // 2. Reset Role filter
    var roleHidden = document.getElementById('filterRoleId');
    if (roleHidden) roleHidden.value = 'all';
    var ddLabelRole = document.getElementById('ddLabelRole');
    if (ddLabelRole) ddLabelRole.innerText = 'All Roles';
    var ddWrapRole = document.getElementById('ddWrapRole');
    if (ddWrapRole) {
        ddWrapRole.querySelectorAll('.kan-filter-dropdown-item').forEach(function(item, idx) {
            if (idx === 0) item.classList.add('selected');
            else item.classList.remove('selected');
        });
    }

    // 3. Reset Status filter
    var statusHidden = document.getElementById('filterStatus');
    if (statusHidden) statusHidden.value = 'all';
    var ddLabelStatus = document.getElementById('ddLabelStatus');
    if (ddLabelStatus) ddLabelStatus.innerText = 'All Status';
    var ddWrapStatus = document.getElementById('ddWrapStatus');
    if (ddWrapStatus) {
        ddWrapStatus.querySelectorAll('.kan-filter-dropdown-item').forEach(function(item, idx) {
            if (idx === 0) item.classList.add('selected');
            else item.classList.remove('selected');
        });
    }

    // 4. Reset Clear Filters button state immediately
    var clearFiltersBtn = document.getElementById('clearUserFiltersBtn');
    if (clearFiltersBtn) {
        clearFiltersBtn.classList.remove('visible');
        clearFiltersBtn.style.setProperty('display', 'none', 'important');
    }

    // 5. Run instant filter & update UI
    applyUserFilters();
}

// Instant live search & address bar cleanup on page load
document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('adminUserSearchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            applyUserFilters();
        });
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyUserFilters();
            }
        });
        if (searchInput.value.trim().length > 0) {
            var clearSearchBtn = document.getElementById('adminUserSearchClearBtn');
            if (clearSearchBtn) clearSearchBtn.style.display = 'inline-flex';
        }
    }

    // Clean address bar immediately if previous navigation left query params
    if (window.location.search) {
        window.history.replaceState({}, document.title, window.location.pathname);
    }

    // Initial state alignment
    applyUserFilters();
});

function toggleAllUserRows(checked) {
    document.querySelectorAll('.user-row-chk').forEach(c => c.checked = checked);
}

function openUserModal(mode) {
    var modal = document.getElementById('userFormModal');
    var form = document.getElementById('userForm');
    var title = document.getElementById('userModalTitle');
    var pwdStar = document.getElementById('pwdRequiredStar');
    var pwdHint = document.getElementById('pwdHint');
    var pwdInput = document.getElementById('userPasswordInput');
    var idField = document.getElementById('userIdField');

    if (mode === 'create') {
        title.innerText = 'Add New Enterprise User';
        form.action = "{{ route('admin.users.store') }}";
        idField.value = '';
        form.reset();
        pwdStar.style.display = 'inline';
        pwdHint.style.display = 'none';
        pwdInput.required = true;
        document.getElementById('avatarPreviewImg').style.display = 'none';
        document.getElementById('sigPreviewImg').style.display = 'none';
        var avPh = document.getElementById('avatarPlaceholder');
        if (avPh) avPh.style.display = 'block';
        var sigPh = document.getElementById('sigPlaceholder');
        if (sigPh) sigPh.style.display = 'block';
        setCustomRoleSelection(2, 'Admin', document.querySelector('.kan-custom-select-option[data-id="2"]'));
    }
    modal.classList.add('open');
    modal.style.display = 'flex';
}

function closeUserModal() {
    var modal = document.getElementById('userFormModal');
    if (modal) {
        modal.classList.remove('open');
        modal.style.display = 'none';
    }
    window.scrollTo({ left: 0 });
    var tableWrap = document.querySelector('.kan-cust-table-wrap');
    if (tableWrap) tableWrap.scrollLeft = 0;
}

function previewSignature(src, userName) {
    var modalImg = document.getElementById('sigModalImg');
    if (modalImg) modalImg.src = src;
    var modalUser = document.getElementById('sigModalUser');
    if (modalUser) modalUser.innerText = userName + ' — Authorized Signature';
    var modal = document.getElementById('sigPreviewModal');
    if (modal) modal.style.display = 'flex';
}

function closeSigPreviewModal() {
    var modal = document.getElementById('sigPreviewModal');
    if (modal) modal.style.display = 'none';
}

function previewImgFile(input, imgId) {
    var img = document.getElementById(imgId);
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            if (img) {
                img.src = e.target.result;
                img.style.display = 'inline-block';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeUserModal();
        closeSigPreviewModal();
    }
});

function togglePasswordVisibility(inputId, btn) {
    var input = document.getElementById(inputId);
    if (!input) return;
    var icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        if (icon) icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        if (icon) icon.className = 'bi bi-eye';
    }
}

function handleFileDropzone(input, imgId, placeholderId) {
    var img = document.getElementById(imgId);
    var ph = document.getElementById(placeholderId);
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            img.style.display = 'block';
            if (ph) ph.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function setupDropCard(cardId, inputId, imgId, placeholderId) {
    var card = document.getElementById(cardId);
    var input = document.getElementById(inputId);
    if (!card || !input) return;

    ['dragenter', 'dragover'].forEach(function(eventName) {
        card.addEventListener(eventName, function(e) {
            e.preventDefault();
            e.stopPropagation();
            card.style.borderColor = '#2563EB';
            card.style.background = '#EFF6FF';
        }, false);
    });

    ['dragleave', 'drop'].forEach(function(eventName) {
        card.addEventListener(eventName, function(e) {
            e.preventDefault();
            e.stopPropagation();
            card.style.borderColor = '';
            card.style.background = '';
        }, false);
    });

    card.addEventListener('drop', function(e) {
        var dt = e.dataTransfer;
        if (dt && dt.files && dt.files.length) {
            input.files = dt.files;
            handleFileDropzone(input, imgId, placeholderId);
        }
    }, false);
}

document.addEventListener('DOMContentLoaded', function() {
    setupDropCard('avatarDropCard', 'avatarFileInput', 'avatarPreviewImg', 'avatarPlaceholder');
    setupDropCard('sigDropCard', 'signatureFileInput', 'sigPreviewImg', 'sigPlaceholder');
});

function openEditUserModal(userOrId) {
    var user = (typeof userOrId === 'object' && userOrId !== null) ? userOrId : (window.allUsersMap ? window.allUsersMap[userOrId] : null);
    if (!user) return;
    openUserModal('edit');
    var form = document.getElementById('userForm');
    var title = document.getElementById('userModalTitle');
    var pwdStar = document.getElementById('pwdRequiredStar');
    var pwdHint = document.getElementById('pwdHint');
    var pwdInput = document.getElementById('userPasswordInput');
    var idField = document.getElementById('userIdField');

    title.innerText = 'Edit User: ' + user.name;
    form.action = "{{ url('admin/users') }}/" + user.id + "/update";
    idField.value = user.id;

    document.getElementById('userNameInput').value = user.name || '';
    document.getElementById('userUsernameInput').value = user.username || '';
    document.getElementById('userEmailInput').value = user.email || '';
    document.getElementById('userPhoneInput').value = user.phone || '';
    
    var roleId = user.role_id || 2;
    var targetOpt = document.querySelector('.kan-custom-select-option[data-id="' + roleId + '"]');
    var roleName = (user.role && user.role.name) ? user.role.name : (targetOpt ? targetOpt.getAttribute('data-name') : 'Admin');
    setCustomRoleSelection(roleId, roleName, targetOpt);

    document.getElementById('userDesignationInput').value = user.designation || '';
    document.getElementById('userDepartmentInput').value = user.department || '';
    document.getElementById('userActiveCheck').checked = !!user.is_active;

    pwdStar.style.display = 'none';
    pwdHint.style.display = 'inline';
    pwdInput.required = false;
    pwdInput.value = '';

    var avImg = document.getElementById('avatarPreviewImg');
    var avPh = document.getElementById('avatarPlaceholder');
    if (user.avatar) {
        avImg.src = user.avatar.startsWith('http') ? user.avatar : ("{{ asset('/') }}" + user.avatar.replace(/^\//, ''));
        avImg.style.display = 'block';
        if (avPh) avPh.style.display = 'none';
    } else {
        avImg.style.display = 'none';
        if (avPh) avPh.style.display = 'block';
    }

    var sigImg = document.getElementById('sigPreviewImg');
    var sigPh = document.getElementById('sigPlaceholder');
    if (user.signature) {
        sigImg.src = user.signature.startsWith('http') ? user.signature : ("{{ asset('/') }}" + user.signature.replace(/^\//, ''));
        sigImg.style.display = 'block';
        if (sigPh) sigPh.style.display = 'none';
    } else {
        sigImg.style.display = 'none';
        if (sigPh) sigPh.style.display = 'block';
    }
}

function openResetPasswordModal(userOrId) {
    var user = (typeof userOrId === 'object' && userOrId !== null) ? userOrId : (window.allUsersMap ? window.allUsersMap[userOrId] : null);
    if (!user) return;
    openEditUserModal(user);
    setTimeout(function() {
        var pwdInput = document.getElementById('userPasswordInput');
        if (pwdInput) {
            pwdInput.focus();
            pwdInput.style.borderColor = '#F59E0B';
            pwdInput.style.boxShadow = '0 0 0 3px rgba(245, 158, 11, 0.25)';
            setTimeout(function() {
                pwdInput.style.borderColor = '';
                pwdInput.style.boxShadow = '';
            }, 2500);
        }
    }, 150);
}

function openSignatureUploadModal(userOrId) {
    var user = (typeof userOrId === 'object' && userOrId !== null) ? userOrId : (window.allUsersMap ? window.allUsersMap[userOrId] : null);
    if (!user) return;
    openEditUserModal(user);
    setTimeout(function() {
        var sigDropzone = document.getElementById('sigDropzone');
        if (sigDropzone) {
            sigDropzone.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            sigDropzone.style.borderColor = '#0D9488';
            sigDropzone.style.backgroundColor = '#F0FDFA';
            setTimeout(function() {
                sigDropzone.style.borderColor = '';
                sigDropzone.style.backgroundColor = '';
            }, 2500);
        }
    }, 150);
}

function toggleUserStatusFromMenu(userId) {
    var wrap = document.getElementById('userActionWrap_' + userId);
    var tr = wrap ? wrap.closest('tr') : null;
    var btn = tr ? tr.querySelector('td:nth-child(7) button') : null;
    toggleUserStatus(userId, btn);
}

function applyUserStatusUI(userId, btn, isActive, activeUsersCount, totalUsersCount) {
    var tr = btn ? btn.closest('tr') : (document.getElementById('userActionWrap_' + userId) ? document.getElementById('userActionWrap_' + userId).closest('tr') : null);
    if (tr) {
        tr.setAttribute('data-status', isActive ? 'active' : 'inactive');
    }

    if (btn) {
        if (isActive) {
            btn.innerHTML = '<span style="display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 10px; background: #DCFCE7; color: #16A34A; font-size: 10.5px; font-weight: 600;"><span style="width: 5px; height: 5px; border-radius: 50%; background: #16A34A;"></span> Active</span>';
        } else {
            btn.innerHTML = '<span style="display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 10px; background: #F1F5F9; color: #64748B; font-size: 10.5px; font-weight: 600;"><span style="width: 5px; height: 5px; border-radius: 50%; background: #94A3B8;"></span> Inactive</span>';
        }
    }

    var wrap = document.getElementById('userActionWrap_' + userId);
    if (wrap) {
        var menuAction = wrap.querySelector('a[onclick*="toggleUserStatusFromMenu"]');
        if (menuAction) {
            if (isActive) {
                menuAction.innerHTML = '<i class="bi bi-pause-circle" style="font-size: 11px; color: #F59E0B;"></i> <span>Deactivate Account</span>';
            } else {
                menuAction.innerHTML = '<i class="bi bi-play-circle" style="font-size: 11px; color: #16A34A;"></i> <span>Activate Account</span>';
            }
        }
    }

    if (window.allUsersMap && window.allUsersMap[userId]) {
        window.allUsersMap[userId].is_active = isActive ? 1 : 0;
    }

    if (activeUsersCount !== undefined && activeUsersCount !== null) {
        var cardActive = document.getElementById('metricActiveAccountsValue');
        if (cardActive) cardActive.innerText = activeUsersCount;

        var cardTrend = document.getElementById('metricActiveAccountsTrend');
        var cardTotal = document.getElementById('metricTotalUsersValue');
        var tot = cardTotal ? parseInt(cardTotal.innerText, 10) : (totalUsersCount || 1);
        if (cardTrend && tot > 0) {
            var pct = Math.round((activeUsersCount / tot) * 100);
            cardTrend.innerHTML = '<i class="bi bi-arrow-up-short"></i> ' + pct + '% Active';
        }
    }

    if (typeof applyUserFilters === 'function') {
        applyUserFilters();
    }
}

function toggleUserStatus(userId, btn) {
    var tr = btn ? btn.closest('tr') : (document.getElementById('userActionWrap_' + userId) ? document.getElementById('userActionWrap_' + userId).closest('tr') : null);
    var wasActive = tr ? (tr.getAttribute('data-status') === 'active') : true;
    var nextActive = !wasActive;

    var cardActiveEl = document.getElementById('metricActiveAccountsValue');
    var prevActiveCount = cardActiveEl ? parseInt(cardActiveEl.innerText, 10) : null;
    var optimisticCount = prevActiveCount !== null ? Math.max(0, prevActiveCount + (nextActive ? 1 : -1)) : null;

    // 0ms optimistic UI update immediately on click
    applyUserStatusUI(userId, btn, nextActive, optimisticCount, null);

    fetch("{{ url('admin/users') }}/" + userId + "/toggle-status", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showCompactToast('Status Updated', data.message, 'success');
            applyUserStatusUI(userId, btn, !!data.is_active, data.active_users, data.total_users);
            if (window.KanInstantRouter && typeof window.KanInstantRouter.clearCache === 'function') {
                window.KanInstantRouter.invalidate ? window.KanInstantRouter.invalidate(window.location.href) : null;
            }
        } else {
            applyUserStatusUI(userId, btn, wasActive, prevActiveCount, null);
            showCompactToast('Notice', data.message || 'Operation restricted', 'warning');
        }
    })
    .catch(err => {
        applyUserStatusUI(userId, btn, wasActive, prevActiveCount, null);
        showCompactToast('Error', 'Failed to toggle user status.', 'error');
    });
}

function deleteUserRecord(userId, userName) {
    if (!confirm('Are you sure you want to delete user ' + userName + '?')) return;
    fetch("{{ url('admin/users') }}/" + userId + "/delete", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showCompactToast('Deleted', data.message, 'success');
            var wrap = document.getElementById('userActionWrap_' + userId);
            var tr = wrap ? wrap.closest('tr') : null;
            if (tr) {
                tr.style.transition = 'all 0.3s ease';
                tr.style.opacity = '0';
                tr.style.transform = 'scale(0.95)';
                setTimeout(function() {
                    tr.remove();
                    // Update metric counts
                    var cardTotal = document.getElementById('metricTotalUsersValue');
                    if (cardTotal) {
                        var curTot = Math.max(0, parseInt(cardTotal.innerText, 10) - 1);
                        cardTotal.innerText = curTot;
                    }
                    if (typeof applyUserFilters === 'function') applyUserFilters();
                }, 300);
            }
        } else {
            showCompactToast('Notice', data.message, 'error');
        }
    })
    .catch(err => {
        showCompactToast('Error', 'Deletion failed.', 'error');
    });
}

function exportUsersCSV() {
    var rows = [
        ['#', 'Full Name', 'Username', 'Email', 'Phone', 'Role', 'Designation', 'Department', 'Status']
    ];
    document.querySelectorAll('#adminUsersTable tbody tr.customer-row').forEach(function(tr, idx) {
        var cols = tr.querySelectorAll('td');
        if (cols.length >= 7) {
            var name = cols[1].querySelector('div > div > span') ? cols[1].querySelector('div > div > span').innerText.trim() : '';
            var username = cols[1].querySelector('.kan-cust-code') ? cols[1].querySelector('.kan-cust-code').innerText.trim() : '';
            var email = cols[2].querySelector('div:first-child') ? cols[2].querySelector('div:first-child').innerText.trim() : '';
            var phone = cols[2].querySelector('div:last-child') ? cols[2].querySelector('div:last-child').innerText.trim() : '';
            var desig = cols[3].querySelector('div:first-child') ? cols[3].querySelector('div:first-child').innerText.trim() : '';
            var dept = cols[3].querySelector('div:last-child') ? cols[3].querySelector('div:last-child').innerText.trim() : '';
            var role = cols[4].innerText.trim();
            var status = cols[6].innerText.trim();
            rows.push([
                idx + 1,
                '"' + name.replace(/"/g, '""') + '"',
                '"' + username.replace(/"/g, '""') + '"',
                '"' + email.replace(/"/g, '""') + '"',
                '"' + phone.replace(/"/g, '""') + '"',
                '"' + role.replace(/"/g, '""') + '"',
                '"' + desig.replace(/"/g, '""') + '"',
                '"' + dept.replace(/"/g, '""') + '"',
                '"' + status.replace(/"/g, '""') + '"'
            ]);
        }
    });

    var csvContent = "data:text/csv;charset=utf-8," + rows.map(e => e.join(",")).join("\n");
    var encodedUri = encodeURI(csvContent);
    var link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "erp_users_export_" + new Date().toISOString().slice(0,10) + ".csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    showCompactToast('Export Complete', 'Users list exported to CSV successfully.', 'success');
}

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function getRoleBadgeConfig(roleName, isSuperAdmin) {
    var name = roleName || 'Standard User';
    var lower = name.toLowerCase();
    if (isSuperAdmin) {
        return { badgeColor: '#7C3AED', bgColor: '#F5F3FF', name: name };
    } else if (lower.includes('manager')) {
        return { badgeColor: '#059669', bgColor: '#ECFDF5', name: name };
    } else if (lower.includes('accountant')) {
        return { badgeColor: '#D97706', bgColor: '#FFFBEB', name: name };
    } else if (lower.includes('staff')) {
        return { badgeColor: '#0891B2', bgColor: '#ECFEFF', name: name };
    } else if (lower.includes('admin')) {
        return { badgeColor: '#1E40AF', bgColor: '#EFF6FF', name: name };
    }
    return { badgeColor: '#2563EB', bgColor: '#EFF6FF', name: name };
}

function renderUserRowInnerHTML(user) {
    var isSuperAdmin = (user.id == 1 || user.role_id == 1);
    var roleName = (user.role && user.role.name) ? user.role.name : (user.role_name || 'Admin');
    var roleConf = getRoleBadgeConfig(roleName, isSuperAdmin);
    var assetBase = "{{ asset('/') }}";
    
    // Initials
    var initials = '';
    if (user.name) {
        var parts = user.name.trim().split(/\s+/);
        initials = parts[0].charAt(0).toUpperCase();
        if (parts.length > 1) initials += parts[parts.length - 1].charAt(0).toUpperCase();
    }
    
    var avatarHtml = '';
    if (user.avatar) {
        var avatarUrl = user.avatar.startsWith('http') ? user.avatar : (assetBase + user.avatar.replace(/^\//, ''));
        avatarHtml = '<img src="' + avatarUrl + '" alt="' + escapeHtml(user.name) + '" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover; border: 1px solid #CBD5E1; flex-shrink: 0;">';
    } else {
        avatarHtml = '<div style="width: 30px; height: 30px; border-radius: 50%; background: linear-gradient(135deg, #3B82F6, #1D4ED8); color: #FFFFFF; font-weight: 700; font-size: 10.5px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 1px 3px rgba(37,99,235,0.2);">' + initials + '</div>';
    }

    var superAdminBadge = isSuperAdmin ? '<span title="Primary Super Administrator" style="display: inline-flex; align-items: center; gap: 2px; padding: 0 4px; font-size: 9px; font-weight: 700; border-radius: 3px; background: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; flex-shrink: 0;"><i class="bi bi-star-fill" style="font-size: 7.5px;"></i> Super Admin</span>' : '';

    var sigHtml = '';
    if (user.signature) {
        var sigUrl = user.signature.startsWith('http') ? user.signature : (assetBase + user.signature.replace(/^\//, ''));
        sigHtml = '<button type="button" style="border: 1px solid #BBF7D0; background: #F0FDF4; padding: 2px 6px; border-radius: 4px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" onclick="previewSignature(\'' + sigUrl + '\', \'' + escapeHtml(user.name) + '\')" title="View Digital Signature"><img src="' + sigUrl + '" alt="Sign" style="height: 15px; max-width: 40px; object-fit: contain;"><span style="font-size: 9.5px; color: #16A34A; font-weight: 600;">Uploaded</span></button>';
    } else {
        sigHtml = '<span style="display: inline-flex; align-items: center; gap: 2px; padding: 1px 5px; border-radius: 4px; font-size: 10px; color: #94A3B8; background: #F8FAFC; border: 1px dashed #CBD5E1;"><i class="bi bi-dash"></i> None</span>';
    }

    var statusHtml = '';
    if (isSuperAdmin) {
        statusHtml = '<span style="display: inline-flex; align-items: center; gap: 3px; padding: 2px 8px; border-radius: 10px; background: #DCFCE7; color: #16A34A; font-size: 10.5px; font-weight: 600;"><i class="bi bi-shield-check"></i> Always Active</span>';
    } else {
        var pillClass = user.is_active ? 'background: #DCFCE7; color: #16A34A;' : 'background: #F1F5F9; color: #64748B;';
        var dotColor = user.is_active ? '#16A34A' : '#94A3B8';
        var statusLabel = user.is_active ? 'Active' : 'Inactive';
        statusHtml = '<button type="button" onclick="toggleUserStatus(' + user.id + ', this)" style="border: none; background: none; cursor: pointer; padding: 0;" title="Click to toggle status"><span style="display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 10px; ' + pillClass + ' font-size: 10.5px; font-weight: 600;"><span style="width: 5px; height: 5px; border-radius: 50%; background: ' + dotColor + ';"></span> ' + statusLabel + '</span></button>';
    }

    var signatureMenu = '';
    if (user.signature) {
        var sigUrl = user.signature.startsWith('http') ? user.signature : (assetBase + user.signature.replace(/^\//, ''));
        signatureMenu = '<a href="javascript:void(0)" class="kan-dropdown-item" onclick="previewSignature(\'' + sigUrl + '\', \'' + escapeHtml(user.name) + '\'); closeAllDropdowns();"><i class="bi bi-eye" style="font-size: 11px; color: #0D9488;"></i><span>View Signature</span></a>';
    } else {
        signatureMenu = '<a href="javascript:void(0)" class="kan-dropdown-item" onclick="openSignatureUploadModal(' + user.id + '); closeAllDropdowns();"><i class="bi bi-pen" style="font-size: 11px; color: #0D9488;"></i><span>Upload Signature</span></a>';
    }

    var protectedOrActions = '';
    if (isSuperAdmin) {
        protectedOrActions = '<div class="kan-dropdown-item" style="cursor: default; opacity: 0.7; justify-content: space-between;"><div style="display: flex; align-items: center; gap: 7px;"><i class="bi bi-shield-lock-fill" style="font-size: 11px; color: #64748B;"></i><span style="color: #64748B; font-size: 10.5px;">System Root</span></div><span style="font-size: 8.5px; font-weight: 700; padding: 1px 5px; border-radius: 4px; background: #F1F5F9; color: #64748B;">PROTECTED</span></div>';
    } else {
        var toggleLabel = user.is_active ? 'Deactivate Account' : 'Activate Account';
        var toggleIcon = user.is_active ? 'bi-pause-circle' : 'bi-play-circle';
        var toggleColor = user.is_active ? '#F59E0B' : '#16A34A';
        protectedOrActions = '<a href="javascript:void(0)" class="kan-dropdown-item" onclick="toggleUserStatusFromMenu(' + user.id + '); closeAllDropdowns();"><i class="bi ' + toggleIcon + '" style="font-size: 11px; color: ' + toggleColor + ';"></i><span>' + toggleLabel + '</span></a>' +
            '<a href="javascript:void(0)" class="kan-dropdown-item danger" onclick="deleteUserRecord(' + user.id + ', \'' + escapeHtml(user.name) + '\'); closeAllDropdowns();"><i class="bi bi-trash3" style="font-size: 11px; color: #DC2626;"></i><span>Delete Account</span></a>';
    }

    return `
        <!-- Checkbox -->
        <td style="text-align: center; padding: 7px 4px;">
            <input type="checkbox" class="kan-cust-checkbox user-row-chk" value="${user.id}">
        </td>

        <!-- User Profile -->
        <td style="padding: 7px 8px; overflow: hidden;">
            <div style="display: flex; align-items: center; gap: 7px; min-width: 0;">
                ${avatarHtml}
                <div style="min-width: 0; overflow: hidden;">
                    <div style="font-weight: 600; color: #0F172A; font-size: 12px; display: flex; align-items: center; gap: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        <span style="overflow: hidden; text-overflow: ellipsis;">${escapeHtml(user.name)}</span>
                        ${superAdminBadge}
                    </div>
                    <span class="kan-cust-code" style="font-size: 10px; color: #64748B;">@${escapeHtml(user.username || 'user')}</span>
                </div>
            </div>
        </td>

        <!-- Email & Contact -->
        <td style="padding: 7px 8px; overflow: hidden;">
            <div style="font-weight: 500; color: #334155; font-size: 11.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${escapeHtml(user.email)}</div>
            <div style="font-size: 10px; color: #64748B;">${escapeHtml(user.phone || '—')}</div>
        </td>

        <!-- Designation & Dept -->
        <td style="padding: 7px 8px; overflow: hidden;">
            <div style="font-weight: 500; color: #1E293B; font-size: 11.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${escapeHtml(user.designation || 'Team Member')}</div>
            <div style="font-size: 10px; color: #64748B;">${escapeHtml(user.department || 'General')}</div>
        </td>

        <!-- Assigned Role -->
        <td style="padding: 7px 8px; overflow: hidden;">
            <span style="display: inline-flex; align-items: center; gap: 4px; padding: 2px 7px; border-radius: 4px; font-size: 11px; font-weight: 600; background: ${roleConf.bgColor}; color: ${roleConf.badgeColor}; border: 1px solid ${roleConf.badgeColor}33; white-space: nowrap;">
                <i class="bi bi-shield-lock" style="font-size: 9.5px;"></i>
                ${escapeHtml(roleConf.name)}
            </span>
        </td>

        <!-- Digital Signature -->
        <td style="text-align: center; padding: 7px 4px;">
            ${sigHtml}
        </td>

        <!-- Status Toggle -->
        <td style="text-align: center; padding: 7px 6px; white-space: nowrap;">
            ${statusHtml}
        </td>

        <!-- 3-Dot Actions -->
        <td class="col-actions" style="text-align: center; padding: 7px 4px; width: 64px; overflow: visible !important;">
            <div class="kan-dropdown-wrap" id="userActionWrap_${user.id}">
                <button type="button" class="kan-action-btn" onclick="toggleUserActionDropdown('userActionWrap_${user.id}', event)" title="User Actions">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
                <div class="kan-dropdown-menu">
                    <div class="kan-dd-header">User Actions</div>
                    <a href="javascript:void(0)" class="kan-dropdown-item" onclick="openEditUserModal(${user.id}); closeAllDropdowns();">
                        <i class="bi bi-pencil-square" style="font-size: 11px; color: #2563EB;"></i>
                        <span>Edit User Details</span>
                    </a>
                    <a href="{{ route('admin.roles.index') }}" class="kan-dropdown-item" onclick="closeAllDropdowns();">
                        <i class="bi bi-shield-check" style="font-size: 11px; color: #7C3AED;"></i>
                        <span>Roles &amp; Permissions</span>
                    </a>
                    <a href="javascript:void(0)" class="kan-dropdown-item" onclick="openResetPasswordModal(${user.id}); closeAllDropdowns();">
                        <i class="bi bi-key" style="font-size: 11px; color: #D97706;"></i>
                        <span>Reset Password</span>
                    </a>
                    ${signatureMenu}
                    <div class="kan-dropdown-divider"></div>
                    ${protectedOrActions}
                </div>
            </div>
        </td>
    `;
}

function updateOrInsertUserRow(user) {
    if (!user || !user.id) return;
    window.allUsersMap[user.id] = user;

    var tr = document.getElementById('userRow_' + user.id);
    var searchStr = [
        user.name,
        user.email,
        user.username || '',
        user.phone || '',
        user.designation || '',
        user.department || '',
        (user.role ? user.role.name : '')
    ].join(' ').toLowerCase();

    if (tr) {
        tr.setAttribute('data-role-id', user.role_id || '');
        tr.setAttribute('data-status', user.is_active ? 'active' : 'inactive');
        tr.setAttribute('data-search', searchStr);
        tr.innerHTML = renderUserRowInnerHTML(user);

        // Flash highlight animation
        tr.style.transition = 'background-color 0.4s ease';
        tr.style.backgroundColor = '#EFF6FF';
        setTimeout(function() {
            tr.style.backgroundColor = '';
        }, 1200);
    } else {
        // New user row: create and insert at top of table
        var tbody = document.querySelector('#adminUsersTable tbody');
        var newTr = document.createElement('tr');
        newTr.className = 'customer-row';
        newTr.id = 'userRow_' + user.id;
        newTr.setAttribute('data-user-id', user.id);
        newTr.setAttribute('data-role-id', user.role_id || '');
        newTr.setAttribute('data-status', user.is_active ? 'active' : 'inactive');
        newTr.setAttribute('data-search', searchStr);
        newTr.innerHTML = renderUserRowInnerHTML(user);

        // Hide empty rows if present
        var emptyRow = document.getElementById('usersEmptyStateRow');
        if (emptyRow) emptyRow.style.display = 'none';
        var serverEmptyRow = document.getElementById('usersServerEmptyRow');
        if (serverEmptyRow) serverEmptyRow.style.display = 'none';

        if (tbody.firstChild) {
            tbody.insertBefore(newTr, tbody.firstChild);
        } else {
            tbody.appendChild(newTr);
        }

        // Animate entrance
        newTr.style.transition = 'background-color 0.4s ease, transform 0.3s ease';
        newTr.style.backgroundColor = '#ECFDF5';
        setTimeout(function() {
            newTr.style.backgroundColor = '';
        }, 1500);

        var countEl = document.getElementById('usersVisibleCount');
        if (countEl) {
            var curr = parseInt(countEl.innerText) || 0;
            countEl.innerText = curr + 1;
        }
    }
}

// Deep-Link Profile / Password Modal (supports both full load & SPA navigation)
function handleUserModalDeepLink() {
    var params = new URLSearchParams(window.location.search);
    var editUserId = params.get('edit_user');
    var resetPwdId = params.get('reset_password');
    if (resetPwdId && typeof openResetPasswordModal === 'function') {
        openResetPasswordModal(parseInt(resetPwdId, 10));
    } else if (editUserId && typeof openEditUserModal === 'function') {
        openEditUserModal(parseInt(editUserId, 10));
    }
}
if (document.readyState !== 'loading') {
    handleUserModalDeepLink();
} else {
    document.addEventListener('DOMContentLoaded', handleUserModalDeepLink);
}

// Zero-Reload User Form AJAX Submission
document.addEventListener('DOMContentLoaded', function() {
    var uForm = document.getElementById('userForm');
    if (!uForm) return;

    uForm.addEventListener('submit', function(e) {
        e.preventDefault();
        var form = this;
        var submitBtn = form.querySelector('button[type="submit"]');
        var originalBtnHtml = submitBtn ? submitBtn.innerHTML : 'Save User Record';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" style="width: 14px; height: 14px; margin-right: 6px; display: inline-block; vertical-align: middle; border: 2px solid #fff; border-right-color: transparent; border-radius: 50%; animation: kanSpin 0.75s linear infinite;"></span> Saving...';
        }

        var formData = new FormData(form);
        // Explicitly set is_active
        var activeChk = document.getElementById('userActiveCheck');
        if (activeChk) {
            formData.set('is_active', activeChk.checked ? '1' : '0');
        }

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(function(res) {
            return res.json().then(function(data) {
                return { ok: res.ok, status: res.status, data: data };
            }).catch(function() {
                return { ok: res.ok, status: res.status, data: null };
            });
        })
        .then(function(resObj) {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }

            if (resObj.ok && resObj.data && resObj.data.success) {
                var user = resObj.data.user;
                closeUserModal();
                showCompactToast('Saved Successfully', resObj.data.message || 'User details updated.', 'success');

                // 1. Update metric cards
                if (resObj.data.stats) {
                    var stats = resObj.data.stats;
                    var totalEl = document.getElementById('metricTotalUsersValue');
                    if (totalEl && stats.total_users !== undefined) totalEl.innerText = stats.total_users;
                    var activeEl = document.getElementById('metricActiveAccountsValue');
                    if (activeEl && stats.active_users !== undefined) activeEl.innerText = stats.active_users;
                    var trendEl = document.getElementById('metricActiveAccountsTrend');
                    if (trendEl && stats.active_percentage !== undefined) trendEl.innerHTML = '<i class="bi bi-arrow-up-short"></i> ' + stats.active_percentage + '% Active';
                    var adminEl = document.getElementById('metricAdminUsersValue');
                    if (adminEl && stats.admin_count !== undefined) adminEl.innerText = stats.admin_count;
                    var sigEl = document.getElementById('metricDigitalSignaturesValue');
                    if (sigEl && stats.with_signature !== undefined) sigEl.innerText = stats.with_signature;
                }

                // 2. Update or Insert Row in-place with zero reload!
                updateOrInsertUserRow(user);
            } else {
                var errMsg = 'Failed to save user.';
                if (resObj.data && resObj.data.errors) {
                    var errorKeys = Object.keys(resObj.data.errors);
                    if (errorKeys.length > 0) {
                        errMsg = resObj.data.errors[errorKeys[0]][0];
                    }
                } else if (resObj.data && resObj.data.message) {
                    errMsg = resObj.data.message;
                }
                showCompactToast('Validation Error', errMsg, 'error');
            }
        })
        .catch(function(err) {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnHtml;
            }
            showCompactToast('Error', 'An error occurred while saving user.', 'error');
        });
    });
});
</script>
@endsection
