<?php
// CLI-only additive sidebar patch. No permission or database changes.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit(1); }
function fail($s) { throw new RuntimeException($s); }
function norm($s) { return str_replace("\r\n", "\n", $s); }
function readFileSafe($p) { $s = file_get_contents($p); if ($s === false) fail("Cannot read $p"); return $s; }
function writeSafe($p, $s) { if (file_put_contents($p, $s, LOCK_EX) !== strlen($s)) fail("Cannot write $p"); }
function artisan($cmd) { passthru(escapeshellarg(PHP_BINARY) . ' artisan ' . $cmd, $rc); if ($rc !== 0) fail("Artisan failed: $cmd"); }
$before = <<<'BEFORE'
            <!-- 11. Integrations — KAN_V2_INTEGRATIONS_MENU -->
            @if(Route::has('kan.einvoice.settings'))
            <li class="kan-nav-item has-submenu {{ request()->is('kan/integrations/einvoice*') || request()->is('kan/approvals*') || request()->is('kan/einvoice*') || request()->is('kan/integrations/eway*') ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="kan-nav-link kan-submenu-toggle" onclick="toggleKanSubmenu(this, event)" title="Integrations">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-plugin"></i></span>
                    <span class="kan-nav-text">Integrations</span><i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
                <ul class="kan-nav-submenu">
                    @if(\App\Kan\EInvoice\Access::admin())
                    <li class="kan-subnav-item"><a href="{{ route('kan.einvoice.settings') }}" class="kan-subnav-link {{ request()->is('kan/integrations/einvoice*') || request()->is('kan/approvals*') || request()->is('kan/einvoice*') ? 'active' : '' }}"><span class="kan-subnav-bullet"></span>e-Invoicing</a></li>
                    {{-- KAN_EWAY_MENU_V1 --}}
                    @if(Route::has('kan.eway.settings'))
                    <li class="kan-subnav-item"><a href="{{ route('kan.eway.settings') }}" class="kan-subnav-link {{ request()->is('kan/integrations/eway*') ? 'active' : '' }}"><span class="kan-subnav-bullet"></span>e-Way Bills</a></li>
                    @endif
                    @else
                    <li class="kan-subnav-item"><a href="{{ route('kan.approvals.queue') }}" class="kan-subnav-link {{ request()->is('kan/approvals*') ? 'active' : '' }}"><span class="kan-subnav-bullet"></span>e-Invoicing</a></li>
                    @endif
                </ul>
            </li>
            @endif
BEFORE;
$after = <<<'AFTER'
            <!-- 11. Integrations — KAN_V2_INTEGRATIONS_MENU -->
            {{-- KAN_DATA_RESIDENCY_INTEGRATION_V2 --}}
            @php
                $kanResidencyVisible = Route::has('kan.residency.open')
                    && class_exists(\App\Http\Controllers\KanResidencyController::class)
                    && \App\Http\Controllers\KanResidencyController::menuAllowed();
            @endphp
            @if(Route::has('kan.einvoice.settings') || $kanResidencyVisible)
            <li class="kan-nav-item has-submenu {{ request()->is('kan/integrations/einvoice*') || request()->is('kan/approvals*') || request()->is('kan/einvoice*') || request()->is('kan/integrations/eway*') || request()->routeIs('kan.residency.*') ? 'active open' : '' }}">
                <a href="javascript:void(0)" class="kan-nav-link kan-submenu-toggle" onclick="toggleKanSubmenu(this, event)" title="Integrations">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-plugin"></i></span>
                    <span class="kan-nav-text">Integrations</span><i class="bi bi-chevron-right kan-nav-arrow"></i>
                </a>
                <ul class="kan-nav-submenu">
                    @if(Route::has('kan.einvoice.settings'))
                    @if(\App\Kan\EInvoice\Access::admin())
                    <li class="kan-subnav-item"><a href="{{ route('kan.einvoice.settings') }}" class="kan-subnav-link {{ request()->is('kan/integrations/einvoice*') || request()->is('kan/approvals*') || request()->is('kan/einvoice*') ? 'active' : '' }}"><span class="kan-subnav-bullet"></span>e-Invoicing</a></li>
                    {{-- KAN_EWAY_MENU_V1 --}}
                    @if(Route::has('kan.eway.settings'))
                    <li class="kan-subnav-item"><a href="{{ route('kan.eway.settings') }}" class="kan-subnav-link {{ request()->is('kan/integrations/eway*') ? 'active' : '' }}"><span class="kan-subnav-bullet"></span>e-Way Bills</a></li>
                    @endif
                    @else
                    <li class="kan-subnav-item"><a href="{{ route('kan.approvals.queue') }}" class="kan-subnav-link {{ request()->is('kan/approvals*') ? 'active' : '' }}"><span class="kan-subnav-bullet"></span>e-Invoicing</a></li>
                    @endif
                    @endif
                    @if($kanResidencyVisible)
                    <li class="kan-subnav-item">
                        <a href="{{ route('kan.residency.open') }}" class="kan-subnav-link {{ request()->routeIs('kan.residency.*') ? 'active' : '' }}" title="Data Residency &amp; Sovereignty">
                            <span class="kan-subnav-bullet {{ request()->routeIs('kan.residency.*') ? 'active-dot' : '' }}"></span>
                            Data Residency
                        </a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif
AFTER;
$standalone = <<<'STANDALONE'
            {{-- KAN_DATA_RESIDENCY_V1 --}}
            @if(Route::has('kan.residency.open') && \App\Http\Controllers\KanResidencyController::menuAllowed())
            <li class="kan-nav-item {{ request()->routeIs('kan.residency.*') ? 'active' : '' }}">
                <a href="{{ route('kan.residency.open') }}" class="kan-nav-link" title="Data Residency &amp; Sovereignty">
                    <span class="kan-nav-icon-wrap"><i class="bi bi-shield-lock-fill"></i></span>
                    <span class="kan-nav-text">Data Residency</span>
                </a>
            </li>
            @endif
STANDALONE;
$before = rtrim($before) . "\n"; $after = rtrim($after) . "\n"; $standalone = rtrim($standalone) . "\n";
$backup = null; $sidebar = null; $changed = false;
try {
    $root = isset($argv[1]) ? realpath($argv[1]) : false;
    if (!$root) fail('Usage: php Fix-DataResidencyMenu.php "ERP_PROJECT_ROOT" [--sidebar=resources/views/.../sidebar.blade.php] [--check]');
    $explicit = null; $check = false;
    foreach (array_slice($argv, 2) as $arg) {
        if (strpos($arg, '--sidebar=') === 0) $explicit = substr($arg, 10);
        elseif ($arg === '--check') $check = true;
        else fail("Unknown option: $arg");
    }
    foreach (['artisan', 'vendor/autoload.php', 'bootstrap/app.php', 'config/kan_residency.php', 'routes/kan_residency.php', 'app/Http/Controllers/KanResidencyController.php'] as $rel) {
        if (!is_file($root . '/' . $rel)) fail("Module prerequisite missing: $rel. Install Data Residency V1 first.");
    }
    $views = realpath($root . '/resources/views');
    if (!$views) fail('resources/views not found.');
    $candidates = [];
    if ($explicit !== null) {
        $p = realpath($root . '/' . $explicit);
        if (!$p || !is_file($p) || strpos(str_replace('\\', '/', $p), str_replace('\\', '/', $views) . '/') !== 0) fail('Sidebar must be inside resources/views.');
        $candidates[] = $p;
    } else {
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($views, FilesystemIterator::SKIP_DOTS)) as $f) {
            if (!$f->isFile() || substr($f->getFilename(), -10) !== '.blade.php') continue;
            $s = norm(readFileSafe($f->getPathname()));
            if (strpos($s, 'KAN_V2_INTEGRATIONS_MENU') !== false && strpos($s, 'kan-nav-submenu') !== false) $candidates[] = $f->getPathname();
        }
    }
    if (count($candidates) !== 1) fail('Expected exactly one KAN Integration sidebar. Specify --sidebar=resources/views/.../sidebar.blade.php');
    $sidebar = $candidates[0]; $raw = readFileSafe($sidebar); $s = norm($raw);
    if (substr_count($s, $after) === 1 && substr_count($s, 'KAN_DATA_RESIDENCY_INTEGRATION_V2') === 1) {
        $patched = $s;
    } elseif (substr_count($s, $before) === 1 && strpos($s, 'KAN_DATA_RESIDENCY_INTEGRATION_V2') === false) {
        $patched = str_replace($before, $after, $s);
    } else fail('Integration section differs from the previously supplied sidebar. No sidebar changes made. Share your current sidebar.blade.php for a custom patch.');
    if (substr_count($patched, $standalone) === 1) $patched = str_replace($standalone, '', $patched);
    if (strpos($patched, 'KAN_DATA_RESIDENCY_V1') !== false) fail('Custom old Data Residency entry found. No changes made; inspect sidebar manually.');
    if (substr_count($patched, "route('kan.residency.open')") !== 1) fail('Unexpected duplicate Data Residency link. No changes made.');
    chdir($root);
    if (!$check) { artisan('config:clear'); artisan('route:clear'); artisan('view:clear'); }
    require $root . '/vendor/autoload.php';
    $app = require $root . '/bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    foreach (['kan.residency.open','kan.residency.screen','kan.residency.action'] as $name)
        if (!$app['router']->getRoutes()->getByName($name)) fail("Named route missing: $name. Verify routes/web.php includes kan_residency.php and clear route cache.");
    $compiled = $app['blade.compiler']->compileString($patched);
    $tmp = tempnam(sys_get_temp_dir(), 'kan-dr-menu');
    if (!$tmp) fail('Unable to create lint file.');
    try { writeSafe($tmp, $compiled); passthru(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($tmp), $rc); if ($rc !== 0) fail('Compiled sidebar failed PHP lint.'); }
    finally { @unlink($tmp); }
    if (!$check && $patched !== $s) {
        $dir = $root . '/storage/app/kan-menu-backups';
        if (!is_dir($dir) && !mkdir($dir, 0775, true)) fail('Unable to create backup directory.');
        $backup = $dir . '/sidebar-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.blade.php.bak';
        writeSafe($backup, $raw); $changed = true;
        writeSafe($sidebar, strpos($raw, "\r\n") !== false ? str_replace("\n", "\r\n", $patched) : $patched);
        artisan('view:clear');
    }
    echo "\n" . ($check ? 'CHECK ONLY: sidebar patch and routes verified; nothing modified.' : 'SUCCESS: Data Residency nested under Integrations; routes and compiled Blade verified.') . "\n";
    echo "Sidebar: $sidebar\n";
    if ($backup) echo "Backup: $backup\n";
    echo 'Feature enabled: ' . (config('kan_residency.enabled') ? 'YES' : 'NO (set KAN_RESIDENCY_ENABLED=true and clear config cache)') . "\n";
    $tenants = (array) config('kan_residency.tenants', []);
    echo 'Configured tenants: ' . count($tenants) . "\n";
    try {
        $model = config('auth.providers.users.model');
        if (!$model || !class_exists($model)) { echo "Cannot automatically inspect the ERP user; verify numeric ID manually.\n"; }
        else {
            $user = $model::query()->where('email', 'imran.khan@kaninfos.com')->first();
            if (!$user) echo "Imran Khan account not found through configured users model. Verify actual ERP login.\n";
            else {
                $uid = $user->getAuthIdentifier(); $roles = [];
                foreach ($tenants as $key => $t) {
                    $role = $t['members'][$uid] ?? null;
                    if (in_array($role, ['maker','approver','viewer'], true)) $roles[] = $key . ':' . $role;
                }
                echo "Imran Khan ERP user ID: $uid\n";
                echo 'Authorized Data Residency memberships: ' . ($roles ? implode(', ', $roles) : 'NONE — configure verified tenant membership; menu remains hidden') . "\n";
            }
        }
    } catch (Throwable $e) { echo "User diagnostic unavailable; verify numeric ID and membership manually.\n"; }
    echo "No user permissions or data were changed.\n";
} catch (Throwable $e) {
    if ($changed && $backup && !copy($backup, $sidebar)) fwrite(STDERR, "Restore manually from $backup\n");
    fwrite(STDERR, 'MENU FIX NOT VERIFIED: ' . $e->getMessage() . "\n");
    exit(1);
}
