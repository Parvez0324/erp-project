<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\User;
use Modules\RolePermission\Entities\Role;
use Modules\RolePermission\Entities\Permission;

class AdministrationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /* =========================================================================
       1. USER MANAGEMENT
       ========================================================================= */

    public function usersIndex(Request $request)
    {
        $this->ensureAdminSchemaReady();
        $this->ensureErpPermissionsSeeded();

        // Always load all enterprise users for instant 0ms zero-reload client-side filtering & RBAC management
        $users = User::with('role')->orderBy('id', 'asc')->get();
        $roles = Role::all();

        // Metrics
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', 1)->count();
        $adminCount = User::whereIn('role_id', [1, 2])->count();
        $withSignature = User::whereNotNull('signature')->where('signature', '!=', '')->count();

        return view('backEnd.administration.users', compact(
            'users', 'roles', 'totalUsers', 'activeUsers', 'adminCount', 'withSignature'
        ));
    }

    public function userStore(Request $request)
    {
        $this->ensureAdminSchemaReady();

        $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|max:191|unique:users,email',
            'username' => 'nullable|string|max:191|unique:users,username',
            'role_id' => 'required|integer',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|max:50',
            'designation' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'signature' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $username = $request->username;
        if (empty($username)) {
            $base = Str::slug($request->name, '');
            $username = $base . rand(100, 999);
        }

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $fileName = 'avatar_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/avatar');
            if (!File::exists($dest)) {
                File::makeDirectory($dest, 0755, true, true);
            }
            $file->move($dest, $fileName);
            $avatarPath = 'public/uploads/avatar/' . $fileName;
        }

        $signaturePath = null;
        if ($request->hasFile('signature')) {
            $file = $request->file('signature');
            $fileName = 'sig_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/signatures');
            if (!File::exists($dest)) {
                File::makeDirectory($dest, 0755, true, true);
            }
            $file->move($dest, $fileName);
            $signaturePath = 'public/uploads/signatures/' . $fileName;
        }

        $user = User::create([
            'name' => $request->name,
            'username' => $username,
            'email' => $request->email,
            'phone' => $request->phone,
            'designation' => $request->designation,
            'department' => $request->department,
            'role_id' => $request->role_id,
            'password' => Hash::make($request->password),
            'avatar' => $avatarPath,
            'photo' => $avatarPath,
            'signature' => $signaturePath,
            'is_active' => $request->has('is_active') ? 1 : ($request->input('status', '1') == '1' ? 1 : 0),
            'email_verified_at' => now(),
            'current_workspace_id' => 1,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            $user->load('role');
            $totalUsers = User::count();
            $activeUsers = User::where('is_active', 1)->count();
            $adminCount = User::whereIn('role_id', [1, 2])->count();
            $withSignature = User::whereNotNull('signature')->where('signature', '!=', '')->count();
            return response()->json([
                'success' => true,
                'message' => 'User ' . $user->name . ' created successfully!',
                'user' => $user,
                'stats' => [
                    'total_users' => $totalUsers,
                    'active_users' => $activeUsers,
                    'active_percentage' => $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100) : 0,
                    'admin_count' => $adminCount,
                    'with_signature' => $withSignature
                ]
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'User ' . $user->name . ' created successfully!');
    }

    public function userUpdate(Request $request, $id)
    {
        $this->ensureAdminSchemaReady();

        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|max:191|unique:users,email,' . $id,
            'username' => 'nullable|string|max:191|unique:users,username,' . $id,
            'role_id' => 'required|integer',
            'phone' => 'nullable|string|max:50',
            'designation' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'signature' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'designation' => $request->designation,
            'department' => $request->department,
            'role_id' => $request->role_id,
            'is_active' => $request->input('is_active', 1),
        ];

        if ($request->filled('username')) {
            $data['username'] = $request->username;
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $fileName = 'avatar_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/avatar');
            if (!File::exists($dest)) {
                File::makeDirectory($dest, 0755, true, true);
            }
            $file->move($dest, $fileName);
            $data['avatar'] = 'public/uploads/avatar/' . $fileName;
            $data['photo'] = $data['avatar'];
        }

        if ($request->hasFile('signature')) {
            $file = $request->file('signature');
            $fileName = 'sig_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/signatures');
            if (!File::exists($dest)) {
                File::makeDirectory($dest, 0755, true, true);
            }
            $file->move($dest, $fileName);
            $data['signature'] = 'public/uploads/signatures/' . $fileName;
        }

        $user->update($data);

        if ($request->ajax() || $request->wantsJson()) {
            $user->load('role');
            $totalUsers = User::count();
            $activeUsers = User::where('is_active', 1)->count();
            $adminCount = User::whereIn('role_id', [1, 2])->count();
            $withSignature = User::whereNotNull('signature')->where('signature', '!=', '')->count();
            return response()->json([
                'success' => true,
                'message' => 'User ' . $user->name . ' updated successfully!',
                'user' => $user,
                'stats' => [
                    'total_users' => $totalUsers,
                    'active_users' => $activeUsers,
                    'active_percentage' => $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100) : 0,
                    'admin_count' => $adminCount,
                    'with_signature' => $withSignature
                ]
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', 'User ' . $user->name . ' updated successfully!');
    }

    public function userToggleStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->id == 1 || $user->id == auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Cannot alter active status of primary administrator or current user.'], 403);
        }

        $user->is_active = $user->is_active ? 0 : 1;
        $user->save();

        $activeCount = User::where('is_active', 1)->count();
        $totalCount = User::count();

        return response()->json([
            'success' => true,
            'is_active' => (int) $user->is_active,
            'active_users' => $activeCount,
            'total_users' => $totalCount,
            'message' => 'User ' . $user->name . ' status updated to ' . ($user->is_active ? 'Active' : 'Inactive') . '.'
        ]);
    }

    public function userDestroy(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->id == 1) {
            return response()->json(['success' => false, 'message' => 'The Super Admin account cannot be deleted.'], 403);
        }
        if ($user->id == auth()->id()) {
            return response()->json(['success' => false, 'message' => 'You cannot delete your own logged-in account.'], 403);
        }

        $name = $user->name;
        $user->delete();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'User ' . $name . ' deleted successfully.']);
        }

        return redirect()->route('admin.users.index')->with('success', 'User ' . $name . ' deleted successfully.');
    }

    /* =========================================================================
       2. ROLES & PERMISSIONS MANAGEMENT
       ========================================================================= */

    public function rolesIndex(Request $request)
    {
        $this->ensureErpPermissionsSeeded();

        $roles = Role::withCount('permissions')->get();

        // Single grouped queries instead of N+1 per-role queries
        $userCountsByRole = User::select('role_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('role_id')
            ->pluck('cnt', 'role_id');

        $permsByRole = DB::table('role_permission')
            ->select('role_id', 'permission_id')
            ->get()
            ->groupBy('role_id');

        $rolesDataMap = [];
        foreach ($roles as $role) {
            $role->users_count = (int) ($userCountsByRole[$role->id] ?? 0);
            $rPermIds = isset($permsByRole[$role->id]) ? $permsByRole[$role->id]->pluck('permission_id')->toArray() : [];
            $rolesDataMap[$role->id] = [
                'id' => $role->id,
                'name' => $role->name,
                'details' => $role->details,
                'users_count' => $role->users_count,
                'is_super' => ($role->id == 1),
                'is_admin' => ($role->id == 2),
                'permission_ids' => $rPermIds,
                'permissions_count' => count($rPermIds),
            ];
        }

        $selectedRoleId = $request->get('role_id', 2); // Default to Admin (id 2) or requested
        $selectedRole = Role::with('permissions')->find($selectedRoleId) ?? $roles->first();

        // Get permissions grouped hierarchically - Restricted strictly to official ERP Business Modules matching specifications
        $allowedMainIds = [1, 1010, 1020, 1030, 1040, 1050, 1060];
        $allPermissions = Permission::whereIn('id', $allowedMainIds)
            ->orWhereIn('parent_id', $allowedMainIds)
            ->orWhereIn('parent_id', function($q) use ($allowedMainIds) {
                $q->select('id')->from('permissions')->whereIn('parent_id', $allowedMainIds);
            })
            ->orderBy('id', 'asc')
            ->get()
            ->unique('id');

        $mainMenus = $allPermissions->where('type', 1)->sortBy(function($m) use ($allowedMainIds) {
            return array_search($m->id, $allowedMainIds);
        });
        $subMenus = $allPermissions->where('type', 2);
        $actions = $allPermissions->where('type', 3);

        $rolePermissionIds = $selectedRole ? $selectedRole->permissions->pluck('id')->toArray() : [];

        // Build hierarchical tree
        $permissionTree = [];
        foreach ($mainMenus as $main) {
            $children = $subMenus->where('parent_id', $main->id);
            $mainItem = [
                'id' => $main->id,
                'name' => $main->name,
                'route' => $main->route,
                'module_id' => $main->module_id,
                'is_checked' => in_array($main->id, $rolePermissionIds),
                'submenus' => []
            ];

            foreach ($children as $sub) {
                $subActions = $actions->where('parent_id', $sub->id);
                $subItem = [
                    'id' => $sub->id,
                    'name' => $sub->name,
                    'route' => $sub->route,
                    'is_checked' => in_array($sub->id, $rolePermissionIds),
                    'actions' => []
                ];

                foreach ($subActions as $act) {
                    $subItem['actions'][] = [
                        'id' => $act->id,
                        'name' => $act->name,
                        'route' => $act->route,
                        'is_checked' => in_array($act->id, $rolePermissionIds)
                    ];
                }

                $mainItem['submenus'][] = $subItem;
            }

            $permissionTree[] = $mainItem;
        }

        return view('backEnd.administration.roles', compact(
            'roles', 'selectedRole', 'permissionTree', 'rolePermissionIds', 'allPermissions', 'rolesDataMap'
        ));
    }

    public function roleStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:roles,name',
            'details' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:50'
        ]);

        $role = Role::create([
            'name' => $request->name,
            'details' => $request->details,
            'type' => $request->input('type', 'system_user')
        ]);

        return redirect()->route('admin.roles.index', ['role_id' => $role->id])
            ->with('success', 'Role ' . $role->name . ' created successfully!');
    }

    public function roleUpdate(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100|unique:roles,name,' . $id,
            'details' => 'nullable|string|max:255'
        ]);

        $role->update([
            'name' => $request->name,
            'details' => $request->details
        ]);

        return redirect()->route('admin.roles.index', ['role_id' => $role->id])
            ->with('success', 'Role ' . $role->name . ' updated successfully!');
    }

    public function roleUpdatePermissions(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        if ($role->id == 1) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Super Administrator retains full, unrestricted system access and cannot have permissions curtailed.'], 403);
            }
            return redirect()->back()->with('error', 'Super Administrator retains full, unrestricted system access and cannot have permissions curtailed.');
        }

        $permissions = $request->input('permissions', []);

        DB::beginTransaction();
        try {
            $role->permissions()->detach();
            if (!empty($permissions)) {
                $role->permissions()->attach(array_unique($permissions));
            }
            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Permissions for ' . $role->name . ' updated successfully!',
                    'role_id' => $role->id,
                    'permissions_count' => count($permissions)
                ]);
            }

            return redirect()->route('admin.roles.index')
                ->with('success', 'Permissions for ' . $role->name . ' updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to update permissions: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Failed to update permissions: ' . $e->getMessage());
        }
    }

    public function roleDestroy(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        if (in_array($role->id, [1, 2])) {
            return redirect()->back()->with('error', 'System core roles cannot be deleted.');
        }

        $userCount = User::where('role_id', $role->id)->count();
        if ($userCount > 0) {
            return redirect()->back()->with('error', "Cannot delete role {$role->name} as {$userCount} user(s) are currently assigned to it.");
        }

        $name = $role->name;
        $role->permissions()->detach();
        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role ' . $name . ' deleted successfully.');
    }

    /* =========================================================================
       3. COMPANY & BRANDING (Logo, Signature, Stamp, Corporate Details)
       ========================================================================= */

    public function brandingIndex()
    {
        $this->ensureAdminSchemaReady();
        $settings = DB::table('general_settings')->first();
        return view('backEnd.administration.branding', compact('settings'));
    }

    public function brandingUpdate(Request $request)
    {
        $this->ensureAdminSchemaReady();

        $request->validate([
            'company_name' => 'required|string|max:191',
            'email' => 'nullable|email|max:191',
            'phone' => 'nullable|string|max:50',
            'gstin' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'currency_code' => 'nullable|string|max:10',
            'currency_symbol' => 'nullable|string|max:10',
            'sidebar_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'invoice_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'signature_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'stamp_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
        ]);

        $data = [
            'company_name' => $request->company_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gstin' => $request->gstin,
            'vat_number' => $request->gstin,
            'address' => $request->address,
            'currency_code' => $request->input('currency_code', 'INR'),
            'currency_symbol' => $request->input('currency_symbol', '₹'),
            'updated_at' => now(),
        ];

        // 1. Sidebar Logo (Light on dark)
        if ($request->hasFile('sidebar_logo')) {
            $file = $request->file('sidebar_logo');
            $fileName = 'sidebar_logo_' . time() . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/branding');
            if (!File::exists($dest)) {
                File::makeDirectory($dest, 0755, true, true);
            }
            $file->move($dest, $fileName);
            $data['logo'] = 'public/uploads/branding/' . $fileName;

            // Also copy to public/images/kan-logo-white.png for instant sidebar sync
            @copy(public_path('uploads/branding/' . $fileName), public_path('images/kan-logo-white.png'));
        }

        // 2. Invoice / Light Logo (Dark on white)
        if ($request->hasFile('invoice_logo')) {
            $file = $request->file('invoice_logo');
            $fileName = 'invoice_logo_' . time() . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/branding');
            if (!File::exists($dest)) {
                File::makeDirectory($dest, 0755, true, true);
            }
            $file->move($dest, $fileName);
            $data['invoice_logo'] = 'public/uploads/branding/' . $fileName;
        }

        // 3. Authorized Signature
        if ($request->hasFile('signature_image')) {
            $file = $request->file('signature_image');
            $fileName = 'auth_signature_' . time() . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/branding');
            if (!File::exists($dest)) {
                File::makeDirectory($dest, 0755, true, true);
            }
            $file->move($dest, $fileName);
            $data['signature_image'] = 'public/uploads/branding/' . $fileName;
        }

        // 4. Official Seal / Stamp
        if ($request->hasFile('stamp_image')) {
            $file = $request->file('stamp_image');
            $fileName = 'official_stamp_' . time() . '.' . $file->getClientOriginalExtension();
            $dest = public_path('uploads/branding');
            if (!File::exists($dest)) {
                File::makeDirectory($dest, 0755, true, true);
            }
            $file->move($dest, $fileName);
            $data['stamp_image'] = 'public/uploads/branding/' . $fileName;
        }

        DB::table('general_settings')->where('id', 1)->update($data);

        return redirect()->route('admin.branding.index')
            ->with('success', 'Company branding, logos, and signatures updated successfully!');
    }

    /**
     * Ensure the official ERP business module permissions (Dashboard + 1010-1060)
     * and standard ERP roles (Manager, Accountant, Sales Executive, etc.) exist
     * without duplicates on fresh or live environments.
     */
    private function ensureErpPermissionsSeeded(): void
    {
        // Clean up any duplicate rows (e.g. if live table lacks a primary key on id)
        $this->deduplicateTableById('permissions');
        $this->deduplicateTableById('roles');

        $hasAllModules = Permission::whereIn('id', [1, 1010, 1020, 1030, 1040, 1050, 1060])->count() >= 7;
        $hasFullTree = Permission::where('id', '>=', 1000)->count() >= 200;
        $hasAllRoles = Role::count() >= 8;

        if ($hasAllModules && $hasFullTree && $hasAllRoles) {
            return;
        }

        $jsonPath = database_path('erp_permissions.json');
        if (!File::exists($jsonPath)) {
            return;
        }

        $data = json_decode(File::get($jsonPath), true);
        if (!is_array($data)) {
            return;
        }

        if (!empty($data['roles']) && is_array($data['roles'])) {
            $existingRoleIds = DB::table('roles')->pluck('id')->flip()->toArray();
            $missingRoles = array_values(array_filter($data['roles'], function ($row) use ($existingRoleIds) {
                return isset($row['id']) && !isset($existingRoleIds[$row['id']]);
            }));
            foreach (array_chunk($missingRoles, 20) as $chunk) {
                DB::table('roles')->insert($chunk);
            }
        }

        if (!empty($data['permissions']) && is_array($data['permissions'])) {
            $existingPermIds = DB::table('permissions')->pluck('id')->flip()->toArray();
            $missingPerms = array_values(array_filter($data['permissions'], function ($row) use ($existingPermIds) {
                return isset($row['id']) && !isset($existingPermIds[$row['id']]);
            }));
            foreach (array_chunk($missingPerms, 50) as $chunk) {
                DB::table('permissions')->insert($chunk);
            }
        }
    }

    /**
     * Remove duplicate rows sharing the same `id` while preserving one row per `id`.
     */
    private function deduplicateTableById(string $table): void
    {
        $dups = DB::table($table)
            ->select('id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($dups as $dup) {
            DB::table($table)->where('id', $dup->id)->limit((int) $dup->cnt - 1)->delete();
        }
    }

    /**
     * Ensure new Administration Suite columns exist on live databases where
     * `php artisan migrate` is not run automatically during Git deploy.
     */
    private function ensureAdminSchemaReady(): void
    {
        if (
            !Schema::hasColumn('users', 'phone') ||
            !Schema::hasColumn('users', 'designation') ||
            !Schema::hasColumn('users', 'department')
        ) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'phone')) {
                    $table->string('phone', 50)->nullable()->after('email');
                }
                if (!Schema::hasColumn('users', 'designation')) {
                    $table->string('designation', 100)->nullable()->after('phone');
                }
                if (!Schema::hasColumn('users', 'department')) {
                    $table->string('department', 100)->nullable()->after('designation');
                }
            });
        }

        if (
            !Schema::hasColumn('general_settings', 'invoice_logo') ||
            !Schema::hasColumn('general_settings', 'signature_image') ||
            !Schema::hasColumn('general_settings', 'stamp_image') ||
            !Schema::hasColumn('general_settings', 'gstin')
        ) {
            Schema::table('general_settings', function (Blueprint $table) {
                if (!Schema::hasColumn('general_settings', 'invoice_logo')) {
                    $table->string('invoice_logo', 255)->nullable()->after('logo');
                }
                if (!Schema::hasColumn('general_settings', 'signature_image')) {
                    $table->string('signature_image', 255)->nullable()->after('invoice_logo');
                }
                if (!Schema::hasColumn('general_settings', 'stamp_image')) {
                    $table->string('stamp_image', 255)->nullable()->after('signature_image');
                }
                if (!Schema::hasColumn('general_settings', 'gstin')) {
                    $table->string('gstin', 50)->nullable()->after('vat_number');
                }
            });
        }
    }
}
