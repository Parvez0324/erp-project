@extends('backEnd.master')

@section('mainContent')
<!-- Modern Floating Toast Notification Container -->
<div class="kan-toast-container" id="kanToastContainer"></div>

<div class="kan-customer-container" id="adminRolesView">

    <!-- 1. PAGE HEADER -->
    <div class="kan-cust-header">
        <div class="kan-cust-header-left">
            <a href="{{ route('admin.users.index') }}" class="kan-cust-back-btn" title="Back to Users">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="kan-cust-title">Roles &amp; Permissions Matrix</h1>
                <p class="kan-cust-subtitle">Assign role-based access control (RBAC), menu visibility, and granular operational permissions</p>
            </div>
        </div>
        <div class="kan-cust-header-actions">
            <a href="{{ route('admin.users.index') }}" class="kan-btn-outline-action" title="Manage Users">
                <i class="bi bi-people" style="color: #2563EB;"></i> Users Management
            </a>
            <button type="button" class="kan-btn-outline-action" onclick="openCreateRoleModal()" title="Define a new role">
                <i class="bi bi-plus-lg" style="color: #10B981;"></i> New Role
            </button>
            @php
                $isSuperAdminRole = ($selectedRole && $selectedRole->id == 1);
            @endphp
            @if(!$isSuperAdminRole)
                <button type="button" class="kan-btn-primary-action" onclick="submitPermissionForm()" title="Save changes to current role">
                    <i class="bi bi-check2"></i> Save Permissions
                </button>
            @endif
        </div>
    </div>

    <!-- 2. TOP METRIC SUMMARY CARDS -->
    <div class="kan-cust-metrics-grid">
        <!-- Card 1: Defined Roles -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-blue">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Defined Roles</span>
                    <span class="kan-cust-metric-value">{{ count($roles) }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-shield-fill-check"></i> Enterprise RBAC</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="rolesBlueSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#3B82F6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#3B82F6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#rolesBlueSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#2563EB" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 2: Assigned Users -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-green">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Assigned Users</span>
                    <span class="kan-cust-metric-value">{{ $roles->sum('users_count') }}</span>
                    <span class="kan-cust-metric-trend trend-up"><i class="bi bi-arrow-up-short"></i> Active Staff</span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="rolesGreenSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#10B981" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#rolesGreenSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 3: Active Selected Role -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-purple">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Active Role</span>
                    <span class="kan-cust-metric-value" id="cardActiveRoleName" style="font-size: 15px; font-weight: 700;">{{ $selectedRole->name ?? 'Role' }}</span>
                    @php
                        $activeRoleUserCount = 0;
                        if ($selectedRole) {
                            $foundRole = $roles->firstWhere('id', $selectedRole->id);
                            $activeRoleUserCount = $foundRole ? $foundRole->users_count : 0;
                        }
                    @endphp
                    <span class="kan-cust-metric-trend" style="color: #7C3AED; font-size: 11px; font-weight: 600;">
                        <i class="bi bi-person-check"></i> <span id="cardActiveRoleUsersCount">{{ $activeRoleUserCount }}</span> user(s)
                    </span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="rolesPurpleSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#8B5CF6" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#8B5CF6" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#rolesPurpleSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#8B5CF6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <!-- Card 4: Granted Permissions -->
        <div class="kan-cust-metric-card">
            <div class="kan-cust-metric-body">
                <div class="kan-cust-metric-icon kan-icon-orange">
                    <i class="bi bi-key-fill" style="color: #FFFFFF; font-size: 16px;"></i>
                </div>
                <div class="kan-cust-metric-content">
                    <span class="kan-cust-metric-label">Granted Permissions</span>
                    <span class="kan-cust-metric-value" id="cardGrantedPermsValue">
                        @if($isSuperAdminRole)
                            Full Access
                        @else
                            {{ count($rolePermissionIds) }}
                        @endif
                    </span>
                    <span class="kan-cust-metric-trend" style="color: #D97706; font-size: 11px; font-weight: 600;">
                        <i class="bi bi-list-check"></i> of <span id="cardTotalRulesCount">{{ $allPermissions->count() }}</span> total rules
                    </span>
                </div>
            </div>
            <svg class="kan-cust-metric-sparkline" viewBox="0 0 160 40" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="rolesOrangeSpark" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#F59E0B" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="#F59E0B" stop-opacity="0.0"/>
                    </linearGradient>
                </defs>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4 L 160,40 L 0,40 Z" fill="url(#rolesOrangeSpark)"/>
                <path d="M 0,35 L 22,26 L 40,32 L 64,18 L 84,25 L 110,12 L 130,19 L 160,4" fill="none" stroke="#F59E0B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>

    <!-- 3. ROLE SELECTION RIBBON (Horizontal Pills with Instant 0ms Zero-Reload Switching) -->
    <div class="kan-role-ribbon">
        @foreach($roles as $role)
            @php
                $isSelected = ($selectedRole && $selectedRole->id == $role->id);
                $isSuper = ($role->id == 1);
                $isAdmin = ($role->id == 2);
            @endphp
            <a href="javascript:void(0)"
               onclick="switchRoleClient({{ $role->id }}, this); return false;"
               class="kan-role-pill {{ $isSelected ? 'active' : '' }}"
               id="rolePill_{{ $role->id }}"
               data-role-id="{{ $role->id }}"
               title="{{ $role->details ?? $role->name }}">
                <i class="bi {{ $isSuper ? 'bi-award-fill' : ($isAdmin ? 'bi-shield-lock-fill' : 'bi-person-badge') }}"></i>
                <span>{{ $role->name }}</span>
                <span class="kan-role-count">{{ $role->users_count }}</span>
            </a>
        @endforeach
        <button type="button" class="kan-role-pill" onclick="openCreateRoleModal()" style="border-style: dashed; background: #F8FAFC; color: #2563EB;">
            <i class="bi bi-plus-lg"></i> Add Role
        </button>
    </div>

    <!-- 4. PERMISSIONS MATRIX TABLE CARD -->
    <div class="kan-cust-table-card">

        <!-- Toolbar / Role Status Banner -->
        <div class="kan-matrix-toolbar">
            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <span id="toolbarRoleName" style="font-size: 13px; font-weight: 700; color: #0F172A;">
                        Role: {{ $selectedRole->name ?? 'None' }}
                    </span>
                    <span id="toolbarRoleBadge">
                        @if($isSuperAdminRole)
                            <span style="font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 4px; background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A;">
                                SUPER ADMIN (FULL ACCESS)
                            </span>
                        @else
                            <span style="font-size: 10.5px; font-weight: 600; padding: 2px 7px; border-radius: 4px; background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE;">
                                {{ count($rolePermissionIds) }} Granted Permissions
                            </span>
                        @endif
                    </span>
                </div>

                <div id="toolbarRoleActions" style="display: flex; align-items: center; gap: 6px; padding-left: 8px; border-left: 1px solid #E2E8F0; {{ ($selectedRole && $selectedRole->id > 2) ? '' : 'display: none;' }}">
                    @if($selectedRole && $selectedRole->id > 2)
                        <button type="button" id="toolbarRenameBtn" onclick="openEditRoleModal(window.rolesData[{{ $selectedRole->id }}])" style="font-size: 11px; color: #475569; background: none; border: 1px solid #E2E8F0; padding: 3px 8px; border-radius: 4px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                            <i class="bi bi-pencil"></i> Rename
                        </button>
                        <form id="toolbarDeleteForm" method="POST" action="{{ route('admin.roles.destroy', $selectedRole->id) }}" onsubmit="return confirm('Delete this role?')" style="display: {{ $selectedRole->users_count == 0 ? 'inline' : 'none' }};">
                            @csrf
                            <button type="submit" style="font-size: 11px; color: #DC2626; background: none; border: 1px solid #FEE2E2; padding: 3px 8px; border-radius: 4px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                <!-- Filter Input with Clear Button -->
                <div class="kan-cust-search-box" style="width: 220px; height: 32px; position: relative;">
                    <i class="bi bi-search kan-cust-search-icon"></i>
                    <input type="text" id="matrixSearchInput" class="kan-cust-search-input" placeholder="Filter module or action..." oninput="onMatrixSearchInput(this.value)" onkeyup="onMatrixSearchInput(this.value)" autocomplete="off" style="font-size: 11.5px; height: 100%;">
                    <button type="button" id="matrixSearchClearBtn" class="kan-search-clear-btn" onclick="clearMatrixSearchInput()" title="Clear filter" style="display: none;">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <!-- Smart Accordion Toggles -->
                <button type="button" class="kan-btn-outline-action" onclick="toggleAllAccordions(false)" style="height: 30px; padding: 0 10px; font-size: 11.5px;" title="Collapse all modules into compact overview">
                    <i class="bi bi-arrows-collapse"></i> Collapse All
                </button>
                <button type="button" class="kan-btn-outline-action" onclick="toggleAllAccordions(true)" style="height: 30px; padding: 0 10px; font-size: 11.5px;" title="Expand all modules">
                    <i class="bi bi-arrows-expand"></i> Expand All
                </button>

                <div id="toolbarPermissionsButtons" style="{{ $isSuperAdminRole ? 'display: none;' : 'display: flex; align-items: center; gap: 8px;' }}">
                    <button type="button" class="kan-btn-outline-action" onclick="toggleAllPermissions(true)" style="height: 30px; padding: 0 10px; font-size: 11.5px;">
                        <i class="bi bi-check-all" style="color: #16A34A;"></i> Select All
                    </button>
                    <button type="button" class="kan-btn-outline-action" onclick="toggleAllPermissions(false)" style="height: 30px; padding: 0 10px; font-size: 11.5px;">
                        <i class="bi bi-x" style="color: #DC2626;"></i> Deselect All
                    </button>
                    <button type="button" id="toolbarSaveBtn" class="kan-btn-primary-action" onclick="submitPermissionForm()" style="height: 30px; padding: 0 14px; font-size: 11.5px;">
                        <i class="bi bi-save"></i> Save
                    </button>
                </div>
            </div>
        </div>

        <!-- SMART MODULE SEGMENTED NAVIGATION BAR (Instant Zero-Scroll Module Filter) -->
        <div class="kan-mod-pills-bar" id="modulePillsBar">
            <button type="button" class="kan-mod-pill active" onclick="filterByModule('all', this)" id="modPillAll">
                <i class="bi bi-grid-fill" style="color: #2563EB;"></i>
                <span>All Modules</span>
                <span class="kan-mod-count">{{ count($permissionTree) }}</span>
            </button>
            @foreach($permissionTree as $module)
                @php
                    $activeModCount = 0;
                    $totalModCount = 0;
                    foreach($module['submenus'] as $s) {
                        $totalModCount++;
                        if ($s['is_checked'] || $isSuperAdminRole) $activeModCount++;
                        foreach($s['actions'] as $a) {
                            $totalModCount++;
                            if ($a['is_checked'] || $isSuperAdminRole) $activeModCount++;
                        }
                    }
                @endphp
                <button type="button" class="kan-mod-pill" onclick="filterByModule({{ $module['id'] }}, this)" title="{{ $module['name'] }}">
                    <span>{{ $module['name'] }}</span>
                    <span class="kan-mod-count">{{ $activeModCount }}/{{ $totalModCount }}</span>
                </button>
            @endforeach
        </div>

        <!-- Super Admin Warning Banner -->
        <div id="superAdminWarningBanner" style="{{ $isSuperAdminRole ? '' : 'display: none;' }} padding: 10px 14px; background: #FFFBEB; border-bottom: 1px solid #FDE68A; display: {{ $isSuperAdminRole ? 'flex' : 'none' }}; align-items: center; gap: 10px; font-size: 12px; color: #92400E;">
            <i class="bi bi-info-circle-fill" style="color: #D97706; font-size: 15px;"></i>
            <span><strong>Master Administrator:</strong> The Super Admin role inherently holds non-restrictable access across all ERP modules, transactions, settings, and audits.</span>
        </div>

        <!-- 5. PERMISSION MATRIX TABLE -->
        <form id="permissionsForm" method="POST" action="{{ route('admin.roles.update_permissions', $selectedRole->id) }}">
            @csrf

            <div class="kan-cust-table-wrap" style="max-height: 640px; overflow-y: auto;">
                <table class="kan-matrix-table" id="matrixTable">
                    <thead>
                        <tr>
                            <th style="width: 260px; text-align: left; padding-left: 14px;">Module &amp; Feature</th>
                            <th style="width: 95px; text-align: center;">View Access</th>
                            <th style="text-align: left; padding-left: 12px;">Operational Actions &amp; Capabilities</th>
                            <th style="width: 75px; text-align: center;">Row All</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissionTree as $module)
                            @php
                                $totalSubCount = 0;
                                $activeSubCount = 0;
                                foreach($module['submenus'] as $sub) {
                                    $totalSubCount++;
                                    if ($sub['is_checked'] || $isSuperAdminRole) $activeSubCount++;
                                    foreach($sub['actions'] as $act) {
                                        $totalSubCount++;
                                        if ($act['is_checked'] || $isSuperAdminRole) $activeSubCount++;
                                    }
                                }
                            @endphp

                            <!-- MODULE GROUP HEADER ROW (Smart Accordion with Instant Collapse) -->
                            <tr class="kan-matrix-group-row mod-group-{{ $module['id'] }}" data-module-id="{{ $module['id'] }}" onclick="handleModuleRowClick({{ $module['id'] }}, event)" style="cursor: pointer;">
                                <td>
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <i class="bi bi-chevron-down kan-acc-chevron chevron-mod-{{ $module['id'] }}" style="font-size: 11px; color: #64748B;"></i>
                                            <label style="display: flex; align-items: center; gap: 8px; margin: 0; cursor: pointer;" onclick="event.stopPropagation()">
                                                <input type="checkbox"
                                                       name="permissions[]"
                                                       value="{{ $module['id'] }}"
                                                       class="kan-matrix-chk mod-head-chk"
                                                       data-module-id="{{ $module['id'] }}"
                                                       {{ ($module['is_checked'] || $isSuperAdminRole) ? 'checked' : '' }}
                                                       {{ $isSuperAdminRole ? 'disabled' : '' }}
                                                       onchange="toggleModuleGroup({{ $module['id'] }}, this.checked)">
                                                <span style="font-weight: 700; color: #0F172A;">
                                                    <i class="bi bi-folder2-open" style="color: #2563EB; margin-right: 4px;"></i>
                                                    {{ $module['name'] }}
                                                </span>
                                            </label>
                                        </div>
                                        <span class="mod-counter" style="font-size: 10px; color: #475569; font-weight: 600; padding: 2px 8px; border-radius: 12px; background: #E2E8F0;">
                                            {{ $activeSubCount }}/{{ $totalSubCount }} active
                                        </span>
                                    </div>
                                </td>
                                <td class="col-center">
                                    <span style="font-size: 10px; color: #64748B; font-weight: 600; text-transform: uppercase; background: #E2E8F0; padding: 2px 6px; border-radius: 4px;">Menu</span>
                                </td>
                                <td>
                                    <span style="font-size: 11px; color: #64748B;">Grants top-level visibility for <strong>{{ $module['name'] }}</strong> navigation</span>
                                </td>
                                <td class="col-center" onclick="event.stopPropagation()">
                                    <input type="checkbox"
                                           class="kan-matrix-chk mod-toggle-all"
                                           data-module-id="{{ $module['id'] }}"
                                           title="Select all in this module"
                                           {{ ($activeSubCount == $totalSubCount && $totalSubCount > 0) ? 'checked' : '' }}
                                           {{ $isSuperAdminRole ? 'disabled' : '' }}
                                           onchange="toggleModuleGroup({{ $module['id'] }}, this.checked)">
                                </td>
                            </tr>

                            <!-- SUBMENU / FEATURE ROWS -->
                            @foreach($module['submenus'] as $sub)
                                @php
                                    $subActiveCount = ($sub['is_checked'] || $isSuperAdminRole) ? 1 : 0;
                                    $subTotalCount = 1 + count($sub['actions']);
                                    foreach($sub['actions'] as $act) {
                                        if ($act['is_checked'] || $isSuperAdminRole) $subActiveCount++;
                                    }
                                    $allSubChecked = ($subActiveCount == $subTotalCount);
                                @endphp
                                <tr class="feature-row mod-row-{{ $module['id'] }}" data-feature-name="{{ strtolower($module['name'] . ' ' . $sub['name']) }}">
                                    <!-- Col 1: Feature Name -->
                                    <td style="padding-left: 28px;">
                                        <div class="kan-matrix-feature-name">
                                            <i class="bi bi-arrow-return-right"></i>
                                            <span>{{ $sub['name'] }}</span>
                                        </div>
                                    </td>

                                    <!-- Col 2: View / Page Access -->
                                    <td class="col-center">
                                        <input type="checkbox"
                                               name="permissions[]"
                                               value="{{ $sub['id'] }}"
                                               id="perm_sub_{{ $sub['id'] }}"
                                               class="kan-matrix-chk perm-chk mod-child-{{ $module['id'] }} row-item-{{ $sub['id'] }}"
                                               {{ ($sub['is_checked'] || $isSuperAdminRole) ? 'checked' : '' }}
                                               {{ $isSuperAdminRole ? 'disabled' : '' }}
                                               title="View / Access {{ $sub['name'] }}">
                                    </td>

                                    <!-- Col 3: Actions / Capabilities Chips -->
                                    <td>
                                        @if(count($sub['actions']) > 0)
                                            <div class="kan-action-chips-container">
                                                @foreach($sub['actions'] as $act)
                                                    <label class="kan-action-chip {{ ($act['is_checked'] || $isSuperAdminRole) ? 'checked' : '' }}" title="{{ $act['name'] }}">
                                                        <input type="checkbox"
                                                               name="permissions[]"
                                                               value="{{ $act['id'] }}"
                                                               class="perm-chk mod-child-{{ $module['id'] }} row-item-{{ $sub['id'] }}"
                                                               {{ ($act['is_checked'] || $isSuperAdminRole) ? 'checked' : '' }}
                                                               {{ $isSuperAdminRole ? 'disabled' : '' }}
                                                               onchange="this.parentElement.classList.toggle('checked', this.checked)">
                                                        <span>{{ $act['name'] }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @else
                                            <span style="font-size: 11px; color: #94A3B8; font-style: italic;">Standard page access (no sub-actions)</span>
                                        @endif
                                    </td>

                                    <!-- Col 4: Row All Checkbox -->
                                    <td class="col-center">
                                        <input type="checkbox"
                                               class="kan-matrix-chk row-all-chk"
                                               data-row-id="{{ $sub['id'] }}"
                                               title="Toggle all for {{ $sub['name'] }}"
                                               {{ $allSubChecked ? 'checked' : '' }}
                                               {{ $isSuperAdminRole ? 'disabled' : '' }}
                                               onchange="toggleFeatureRow({{ $sub['id'] }}, this.checked)">
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Bottom Floating Sticky Action Bar -->
            <div id="bottomPermissionsBar" style="{{ $isSuperAdminRole ? 'display: none;' : '' }} padding: 10px 16px; background: #F8FAFC; border-top: 1px solid #E2E8F0; display: {{ $isSuperAdminRole ? 'none' : 'flex' }}; align-items: center; justify-content: space-between;">
                <div style="font-size: 11.5px; color: #64748B;">
                    Click <strong>Save Permissions</strong> to persist all rule changes for role <strong id="bottomRoleName">{{ $selectedRole->name }}</strong>.
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <button type="button" class="kan-btn-outline-action" onclick="toggleAllPermissions(true)">
                        <i class="bi bi-check-all" style="color: #16A34A;"></i> Select All
                    </button>
                    <button type="button" class="kan-btn-outline-action" onclick="toggleAllPermissions(false)">
                        <i class="bi bi-x" style="color: #DC2626;"></i> Deselect All
                    </button>
                    <button type="submit" id="bottomSaveBtn" class="kan-btn-primary-action">
                        <i class="bi bi-check2"></i> Save Permissions
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================================
     MODAL: CREATE NEW ROLE (Compact ERP Modal)
     ========================================================================= -->
<div id="createRoleModal" style="display: none; position: fixed; inset: 0; z-index: 9999999; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(2px); align-items: center; justify-content: center;">
    <div style="background: #FFFFFF; border-radius: 8px; width: 100%; max-width: 420px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); margin: 20px; overflow: hidden; border: 1px solid #E2E8F0;">
        <div style="padding: 12px 16px; border-bottom: 1px solid #E2E8F0; background: #F8FAFC; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 6px;">
                <i class="bi bi-shield-plus" style="color: #2563EB;"></i>
                <h3 style="font-size: 13px; font-weight: 700; color: #0F172A; margin: 0;">Create New Role</h3>
            </div>
            <button type="button" onclick="closeRoleModal()" style="border: none; background: none; border-radius: 4px; width: 24px; height: 24px; cursor: pointer; color: #64748B; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-x-lg" style="font-size: 12px;"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.roles.store') }}" style="padding: 16px;">
            @csrf
            <div style="margin-bottom: 10px;">
                <label style="display: block; font-size: 11px; font-weight: 600; color: #334155; margin-bottom: 4px;">Role Name <span style="color: #EF4444;">*</span></label>
                <input type="text" name="name" required placeholder="e.g. Warehouse Supervisor" style="width: 100%; height: 32px; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 10px; font-size: 12px; color: #0F172A; outline: none; box-sizing: border-box;">
            </div>
            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 11px; font-weight: 600; color: #334155; margin-bottom: 4px;">Role Description</label>
                <input type="text" name="details" placeholder="Brief description of responsibilities" style="width: 100%; height: 32px; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 10px; font-size: 12px; color: #0F172A; outline: none; box-sizing: border-box;">
            </div>
            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                <button type="button" onclick="closeRoleModal()" class="kan-btn-outline-action" style="height: 30px; padding: 0 12px; font-size: 11.5px;">
                    Cancel
                </button>
                <button type="submit" class="kan-btn-primary-action" style="height: 30px; padding: 0 14px; font-size: 11.5px;">
                    Create Role
                </button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================================
     MODAL: EDIT / RENAME ROLE (Compact ERP Modal)
     ========================================================================= -->
<div id="editRoleModal" style="display: none; position: fixed; inset: 0; z-index: 9999999; background: rgba(15, 23, 42, 0.45); backdrop-filter: blur(2px); align-items: center; justify-content: center;">
    <div style="background: #FFFFFF; border-radius: 8px; width: 100%; max-width: 420px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); margin: 20px; overflow: hidden; border: 1px solid #E2E8F0;">
        <div style="padding: 12px 16px; border-bottom: 1px solid #E2E8F0; background: #F8FAFC; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 6px;">
                <i class="bi bi-pencil-square" style="color: #2563EB;"></i>
                <h3 style="font-size: 13px; font-weight: 700; color: #0F172A; margin: 0;">Rename Role</h3>
            </div>
            <button type="button" onclick="closeEditRoleModal()" style="border: none; background: none; border-radius: 4px; width: 24px; height: 24px; cursor: pointer; color: #64748B; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-x-lg" style="font-size: 12px;"></i>
            </button>
        </div>
        <form id="editRoleForm" method="POST" action="" style="padding: 16px;">
            @csrf
            <div style="margin-bottom: 10px;">
                <label style="display: block; font-size: 11px; font-weight: 600; color: #334155; margin-bottom: 4px;">Role Title <span style="color: #EF4444;">*</span></label>
                <input type="text" name="name" id="editRoleNameInput" required style="width: 100%; height: 32px; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 10px; font-size: 12px; color: #0F172A; outline: none; box-sizing: border-box;">
            </div>
            <div style="margin-bottom: 14px;">
                <label style="display: block; font-size: 11px; font-weight: 600; color: #334155; margin-bottom: 4px;">Role Description</label>
                <input type="text" name="details" id="editRoleDetailsInput" style="width: 100%; height: 32px; border: 1px solid #CBD5E1; border-radius: 6px; padding: 0 10px; font-size: 12px; color: #0F172A; outline: none; box-sizing: border-box;">
            </div>
            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                <button type="button" onclick="closeEditRoleModal()" class="kan-btn-outline-action" style="height: 30px; padding: 0 12px; font-size: 11.5px;">
                    Cancel
                </button>
                <button type="submit" class="kan-btn-primary-action" style="height: 30px; padding: 0 14px; font-size: 11.5px;">
                    Update Role
                </button>
            </div>
        </form>
    </div>
</div>

<script>
window.rolesData = @json($rolesDataMap);
window.currentRoleId = {{ $selectedRole->id }};
window.allRulesCount = {{ $allPermissions->count() }};

// Clean URL on page load so address bar remains 100% clean with zero query strings
if (window.location.search) {
    window.history.replaceState({}, document.title, window.location.pathname);
}

function showCompactToast(title, msg, type) {
    if (typeof window.showModernToast === 'function') {
        window.showModernToast(title, msg, type);
    } else if (typeof window.showToast === 'function') {
        window.showToast(title, msg, type);
    }
}

// 0ms Instant Client-Side Role Switcher (Zero Page Reload, Zero Query Strings in URL)
function switchRoleClient(roleId, el) {
    var role = window.rolesData[roleId];
    if (!role) return;
    window.currentRoleId = roleId;

    // 1. Update Ribbon Active State
    document.querySelectorAll('.kan-role-pill').forEach(function(pill) {
        pill.classList.remove('active');
    });
    if (el) el.classList.add('active');
    else {
        var targetPill = document.getElementById('rolePill_' + roleId);
        if (targetPill) targetPill.classList.add('active');
    }

    // 2. Update Card 3 (Active Role)
    var cardName = document.getElementById('cardActiveRoleName');
    if (cardName) cardName.innerText = role.name;
    var cardUsers = document.getElementById('cardActiveRoleUsersCount');
    if (cardUsers) cardUsers.innerText = role.users_count;

    // 3. Update Card 4 (Granted Permissions)
    var cardPerms = document.getElementById('cardGrantedPermsValue');
    if (cardPerms) {
        cardPerms.innerText = role.is_super ? 'Full Access' : (role.permission_ids ? role.permission_ids.length : 0);
    }

    // 4. Update Toolbar Role Title & Granted Badge
    var toolbarName = document.getElementById('toolbarRoleName');
    if (toolbarName) toolbarName.innerText = 'Role: ' + role.name;
    var toolbarBadge = document.getElementById('toolbarRoleBadge');
    if (toolbarBadge) {
        if (role.is_super) {
            toolbarBadge.innerHTML = '<span style="font-size: 10px; font-weight: 700; padding: 2px 7px; border-radius: 4px; background: #FEF3C7; color: #92400E; border: 1px solid #FDE68A;">SUPER ADMIN (FULL ACCESS)</span>';
        } else {
            var count = role.permission_ids ? role.permission_ids.length : 0;
            toolbarBadge.innerHTML = '<span style="font-size: 10.5px; font-weight: 600; padding: 2px 7px; border-radius: 4px; background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE;">' + count + ' Granted Permissions</span>';
        }
    }

    // 5. Update Toolbar Role Action Buttons (Rename / Delete)
    var roleActionsWrap = document.getElementById('toolbarRoleActions');
    if (roleActionsWrap) {
        if (roleId > 2) {
            roleActionsWrap.style.display = 'flex';
            var renameBtn = document.getElementById('toolbarRenameBtn');
            if (renameBtn) {
                renameBtn.onclick = function() { openEditRoleModal(role); };
            }
            var delForm = document.getElementById('toolbarDeleteForm');
            if (delForm) {
                delForm.action = "{{ url('admin/roles') }}/" + roleId + "/delete";
                delForm.style.display = (role.users_count === 0) ? 'inline' : 'none';
            }
        } else {
            roleActionsWrap.style.display = 'none';
        }
    }

    // 6. Update Super Admin Warning Banner & Buttons
    var superBanner = document.getElementById('superAdminWarningBanner');
    if (superBanner) superBanner.style.display = role.is_super ? 'flex' : 'none';

    var toolbarButtons = document.getElementById('toolbarPermissionsButtons');
    if (toolbarButtons) toolbarButtons.style.display = role.is_super ? 'none' : 'flex';

    var bottomBar = document.getElementById('bottomPermissionsBar');
    if (bottomBar) bottomBar.style.display = role.is_super ? 'none' : 'flex';

    var bottomRoleName = document.getElementById('bottomRoleName');
    if (bottomRoleName) bottomRoleName.innerText = role.name;

    // 7. Update Form Action URL
    var form = document.getElementById('permissionsForm');
    if (form) {
        form.action = "{{ url('admin/roles') }}/" + roleId + "/permissions";
    }

    // 8. Update All Matrix Checkboxes in DOM
    var permSet = new Set((role.permission_ids || []).map(Number));
    var allCheckboxes = document.querySelectorAll('#permissionsForm input[type="checkbox"]');

    allCheckboxes.forEach(function(chk) {
        var pId = Number(chk.value);
        if (role.is_super) {
            chk.checked = true;
            chk.disabled = true;
            if (chk.parentElement && chk.parentElement.classList.contains('kan-action-chip')) {
                chk.parentElement.classList.add('checked');
            }
        } else {
            chk.disabled = false;
            var isChecked = permSet.has(pId);
            chk.checked = isChecked;
            if (chk.parentElement && chk.parentElement.classList.contains('kan-action-chip')) {
                chk.parentElement.classList.toggle('checked', isChecked);
            }
        }
    });

    // 9. Recalculate Group Headers & Row All Checkboxes
    document.querySelectorAll('.kan-matrix-group-row').forEach(function(gRow) {
        var mId = gRow.getAttribute('data-module-id');
        var childBoxes = document.querySelectorAll('.mod-child-' + mId);
        var activeCount = 0;
        childBoxes.forEach(function(c) { if (c.checked) activeCount++; });
        var totalCount = childBoxes.length;

        var headChk = gRow.querySelector('.mod-head-chk');
        if (headChk) {
            headChk.checked = role.is_super ? true : permSet.has(Number(headChk.value));
            headChk.disabled = role.is_super;
        }

        var toggleAll = gRow.querySelector('.mod-toggle-all');
        if (toggleAll) {
            toggleAll.checked = role.is_super ? true : (totalCount > 0 && activeCount === totalCount);
            toggleAll.disabled = role.is_super;
        }

        var counterBadge = gRow.querySelector('.mod-counter');
        if (counterBadge) {
            counterBadge.innerText = (role.is_super ? totalCount : activeCount) + '/' + totalCount + ' active';
        }
    });

    // 10. Recalculate Module Pills Counter Badges
    document.querySelectorAll('#modulePillsBar .kan-mod-pill').forEach(function(btn) {
        var mMatch = btn.getAttribute('onclick') ? btn.getAttribute('onclick').match(/filterByModule\((\d+|'all')/) : null;
        if (mMatch && mMatch[1] !== "'all'") {
            var mId = mMatch[1];
            var childBoxes = document.querySelectorAll('.mod-child-' + mId);
            var activeCount = 0;
            childBoxes.forEach(function(c) { if (c.checked) activeCount++; });
            var totalCount = childBoxes.length;
            var countSpan = btn.querySelector('.kan-mod-count');
            if (countSpan) {
                countSpan.innerText = (role.is_super ? totalCount : activeCount) + '/' + totalCount;
            }
        }
    });

    // 11. Update Row-All Checkboxes
    document.querySelectorAll('.feature-row').forEach(function(fRow) {
        var rowAllChk = fRow.querySelector('.row-all-chk');
        if (rowAllChk) {
            var rId = rowAllChk.getAttribute('data-row-id');
            var rItems = document.querySelectorAll('.row-item-' + rId);
            var allRowChecked = true;
            rItems.forEach(function(it) { if (!it.checked) allRowChecked = false; });
            rowAllChk.checked = role.is_super ? true : (rItems.length > 0 && allRowChecked);
            rowAllChk.disabled = role.is_super;
        }
    });

    // 12. Ensure URL remains 100% clean with zero query strings
    if (window.location.search) {
        window.history.replaceState({}, document.title, window.location.pathname);
    }

    showCompactToast('Active Role', 'Permissions loaded for ' + role.name + '.', 'info');
}

// Search Filter & Cross Clear Button
function onMatrixSearchInput(val) {
    var clearBtn = document.getElementById('matrixSearchClearBtn');
    if (clearBtn) {
        clearBtn.style.display = (val && val.trim().length > 0) ? 'inline-flex' : 'none';
    }
    filterMatrixTable(val);
}

function clearMatrixSearchInput() {
    var inp = document.getElementById('matrixSearchInput');
    if (inp) {
        inp.value = '';
        inp.focus();
    }
    var clearBtn = document.getElementById('matrixSearchClearBtn');
    if (clearBtn) clearBtn.style.display = 'none';
    filterMatrixTable('');
}

function openCreateRoleModal() {
    document.getElementById('createRoleModal').style.display = 'flex';
}
function closeRoleModal() {
    document.getElementById('createRoleModal').style.display = 'none';
}
function openEditRoleModal(role) {
    if (!role) return;
    var modal = document.getElementById('editRoleModal');
    var form = document.getElementById('editRoleForm');
    form.action = "{{ url('admin/roles') }}/" + role.id + "/update";
    document.getElementById('editRoleNameInput').value = role.name || '';
    document.getElementById('editRoleDetailsInput').value = role.details || '';
    modal.style.display = 'flex';
}
function closeEditRoleModal() {
    document.getElementById('editRoleModal').style.display = 'none';
}

function toggleModuleGroup(moduleId, isChecked) {
    var children = document.querySelectorAll('.mod-child-' + moduleId);
    children.forEach(function(chk) {
        if (!chk.disabled) {
            chk.checked = isChecked;
            if (chk.parentElement && chk.parentElement.classList.contains('kan-action-chip')) {
                chk.parentElement.classList.toggle('checked', isChecked);
            }
        }
    });

    var rowAlls = document.querySelectorAll('.mod-row-' + moduleId + ' .row-all-chk');
    rowAlls.forEach(function(chk) {
        if (!chk.disabled) chk.checked = isChecked;
    });

    var headChk = document.querySelector('.mod-head-chk[data-module-id="' + moduleId + '"]');
    if (headChk && !headChk.disabled) headChk.checked = isChecked;
    var toggleAll = document.querySelector('.mod-toggle-all[data-module-id="' + moduleId + '"]');
    if (toggleAll && !toggleAll.disabled) toggleAll.checked = isChecked;

    updateCurrentRoleGrantedCount();
}

function toggleFeatureRow(rowId, isChecked) {
    var items = document.querySelectorAll('.row-item-' + rowId);
    items.forEach(function(chk) {
        if (!chk.disabled) {
            chk.checked = isChecked;
            if (chk.parentElement && chk.parentElement.classList.contains('kan-action-chip')) {
                chk.parentElement.classList.toggle('checked', isChecked);
            }
        }
    });
    updateCurrentRoleGrantedCount();
}

function toggleAllPermissions(check) {
    document.querySelectorAll('#permissionsForm input[type="checkbox"]').forEach(function(chk) {
        if (!chk.disabled) {
            chk.checked = check;
            if (chk.parentElement && chk.parentElement.classList.contains('kan-action-chip')) {
                chk.parentElement.classList.toggle('checked', check);
            }
        }
    });
    updateCurrentRoleGrantedCount();
    showCompactToast('Permissions', check ? 'All module permissions & actions selected.' : 'All permissions deselected.', 'info');
}

function updateCurrentRoleGrantedCount() {
    var checkedBoxes = document.querySelectorAll('#permissionsForm input[name="permissions[]"]:checked');
    var count = checkedBoxes.length;

    var cardPerms = document.getElementById('cardGrantedPermsValue');
    if (cardPerms) cardPerms.innerText = count;

    var toolbarBadge = document.getElementById('toolbarRoleBadge');
    if (toolbarBadge) {
        toolbarBadge.innerHTML = '<span style="font-size: 10.5px; font-weight: 600; padding: 2px 7px; border-radius: 4px; background: #EFF6FF; color: #2563EB; border: 1px solid #BFDBFE;">' + count + ' Granted Permissions</span>';
    }
}

function filterMatrixTable(query) {
    var q = (query || '').toLowerCase().trim();
    var rows = document.querySelectorAll('#matrixTable tbody tr');
    var currentGroupVisible = false;
    var currentGroupRow = null;

    rows.forEach(function(row) {
        if (row.classList.contains('kan-matrix-group-row')) {
            currentGroupRow = row;
            currentGroupVisible = false;
            if (!q) {
                row.style.display = '';
            }
        } else if (row.classList.contains('feature-row')) {
            var featureName = row.getAttribute('data-feature-name') || '';
            var chips = row.innerText.toLowerCase();
            if (!q || featureName.indexOf(q) > -1 || chips.indexOf(q) > -1) {
                row.style.display = '';
                currentGroupVisible = true;
                if (currentGroupRow) currentGroupRow.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    });

    if (q && currentGroupRow && !currentGroupVisible) {
        currentGroupRow.style.display = 'none';
    }
}

var activeModuleFilter = 'all';

function filterByModule(moduleId, btn) {
    activeModuleFilter = moduleId;
    document.querySelectorAll('.kan-mod-pill').forEach(function(p) { p.classList.remove('active'); });
    if (btn) btn.classList.add('active');

    var groupRows = document.querySelectorAll('#matrixTable tbody tr.kan-matrix-group-row');
    var featureRows = document.querySelectorAll('#matrixTable tbody tr.feature-row');

    if (moduleId === 'all') {
        groupRows.forEach(function(r) { r.style.display = ''; });
        featureRows.forEach(function(r) {
            var mId = r.className.match(/mod-row-(\d+)/);
            if (mId) {
                var gRow = document.querySelector('.mod-group-' + mId[1]);
                var isCollapsed = gRow && gRow.classList.contains('collapsed');
                r.style.display = isCollapsed ? 'none' : '';
            } else {
                r.style.display = '';
            }
        });
        showCompactToast('Module View', 'Showing all modules.', 'info');
    } else {
        groupRows.forEach(function(r) {
            var rModId = r.getAttribute('data-module-id');
            if (rModId == moduleId) {
                r.style.display = '';
                r.classList.remove('collapsed');
            } else {
                r.style.display = 'none';
            }
        });
        featureRows.forEach(function(r) {
            if (r.classList.contains('mod-row-' + moduleId)) {
                r.style.display = '';
            } else {
                r.style.display = 'none';
            }
        });
        var modName = btn ? btn.querySelector('span').innerText : 'Module';
        showCompactToast('Smart Jump', 'Viewing ' + modName + ' (zero scroll).', 'info');
    }
}

function handleModuleRowClick(moduleId, event) {
    if (event.target.tagName.toLowerCase() === 'input') return;
    toggleModuleAccordion(moduleId);
}

function toggleModuleAccordion(moduleId) {
    var groupRow = document.querySelector('.mod-group-' + moduleId);
    if (!groupRow) return;
    var isCurrentlyCollapsed = groupRow.classList.contains('collapsed');
    var rows = document.querySelectorAll('.mod-row-' + moduleId);

    if (isCurrentlyCollapsed) {
        groupRow.classList.remove('collapsed');
        rows.forEach(function(r) { r.style.display = ''; });
    } else {
        groupRow.classList.add('collapsed');
        rows.forEach(function(r) { r.style.display = 'none'; });
    }
}

function toggleAllAccordions(expand) {
    var groupRows = document.querySelectorAll('#matrixTable tbody tr.kan-matrix-group-row');
    groupRows.forEach(function(gRow) {
        var mId = gRow.getAttribute('data-module-id');
        var rows = document.querySelectorAll('.mod-row-' + mId);
        if (expand) {
            gRow.classList.remove('collapsed');
            if (activeModuleFilter === 'all' || activeModuleFilter == mId) {
                rows.forEach(function(r) { r.style.display = ''; });
            }
        } else {
            gRow.classList.add('collapsed');
            rows.forEach(function(r) { r.style.display = 'none'; });
        }
    });
    showCompactToast('View Mode', expand ? 'All module features expanded.' : 'All modules collapsed into compact overview.', 'info');
}

// 0ms Zero-Reload AJAX Permission Submission
function submitPermissionForm() {
    var form = document.getElementById('permissionsForm');
    if (!form) return;

    var saveBtn = document.getElementById('toolbarSaveBtn');
    var bottomBtn = document.getElementById('bottomSaveBtn');
    var origSaveHtml = saveBtn ? saveBtn.innerHTML : '';
    var origBottomHtml = bottomBtn ? bottomBtn.innerHTML : '';

    if (saveBtn) { saveBtn.innerHTML = '<i class="bi bi-arrow-repeat spin"></i> Saving...'; saveBtn.disabled = true; }
    if (bottomBtn) { bottomBtn.innerHTML = '<i class="bi bi-arrow-repeat spin"></i> Saving...'; bottomBtn.disabled = true; }

    var formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (saveBtn) { saveBtn.innerHTML = origSaveHtml; saveBtn.disabled = false; }
        if (bottomBtn) { bottomBtn.innerHTML = origBottomHtml; bottomBtn.disabled = false; }

        if (data.success) {
            var checkedValues = [];
            document.querySelectorAll('#permissionsForm input[name="permissions[]"]:checked').forEach(function(c) {
                checkedValues.push(Number(c.value));
            });
            if (window.rolesData[window.currentRoleId]) {
                window.rolesData[window.currentRoleId].permission_ids = checkedValues;
            }
            showCompactToast('Permissions Saved', data.message || 'Permissions updated successfully!', 'success');
        } else {
            showCompactToast('Error', data.message || 'Failed to save permissions.', 'error');
        }
    })
    .catch(function(err) {
        if (saveBtn) { saveBtn.innerHTML = origSaveHtml; saveBtn.disabled = false; }
        if (bottomBtn) { bottomBtn.innerHTML = origBottomHtml; bottomBtn.disabled = false; }
        showCompactToast('Error', 'An error occurred while saving permissions.', 'error');
    });
}

// Bind form submit event to AJAX handler as well
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('permissionsForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            submitPermissionForm();
        });
    }
});
</script>
</script>
@endsection
