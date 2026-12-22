<?php
// Run from the local ERP root. No database changes, no Git commit or push.
if (PHP_SAPI !== 'cli') { exit(1); }
function stopRepair($message) {
    fwrite(STDERR, "NOT VERIFIED: " . $message . PHP_EOL);
    exit(1);
}
function hasConflict($source) {
    return preg_match('/^[ \t]*(?:<{7}(?:[ \t]|\r?$)|={7}[ \t]*\r?$|>{7}(?:[ \t]|\r?$)|\|{7}(?:[ \t]|\r?$))/m', $source) === 1;
}
$root = getcwd();
$file = $root . '/resources/views/backEnd/partials/sidebar.blade.php';
foreach (['artisan', 'vendor/autoload.php', 'bootstrap/app.php', 'resources/views/backEnd/partials/sidebar.blade.php'] as $required) {
    if (!is_file($root . '/' . $required)) { stopRepair("Run from the ERP root with dependencies installed. Missing: " . $required); }
}
$original = file_get_contents($file);
if ($original === false) { stopRepair('Unable to read sidebar.'); }
$marker = hasConflict($original);
$restore = in_array('--restore-conflicted-sidebar', $argv, true);
if ($marker && !$restore) {
    stopRepair('Conflict markers found. Review the bundled recovery file against your local changes first; rerun with --restore-conflicted-sidebar only if you approve replacing the conflicted file with the Dec 20 baseline.');
}
$candidate = $marker ? file_get_contents(__DIR__ . '/sidebar.blade.php') : $original;
if ($candidate === false || hasConflict($candidate)) { stopRepair('Candidate missing or contains conflict markers.'); }
$begin = substr_count($candidate, 'KAN-SIDEBAR-SPACING-V1: BEGIN');
$end = substr_count($candidate, 'KAN-SIDEBAR-SPACING-V1: END');
if ($begin !== $end || $begin > 1) { stopRepair('Duplicate or incomplete spacing patch. Resolve manually.'); }
if ($begin === 0) {
    $spacing = file_get_contents(__DIR__ . '/spacing.txt');
    if ($spacing === false) { stopRepair('Missing spacing.txt'); }
    if (strpos($candidate, 'class="kan-sidebar"') === false || strpos($candidate, 'kan-nav-submenu') === false) {
        stopRepair('Unexpected sidebar markup; manual review required.');
    }
    $candidate .= $spacing;
}
try {
    require $root . '/vendor/autoload.php';
    $app = require $root . '/bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    $compiled = $app->make('blade.compiler')->compileString($candidate);
} catch (Throwable $e) { stopRepair('Blade compiler: ' . $e->getMessage()); }
$tmp = tempnam(sys_get_temp_dir(), 'kan-blade-');
if ($tmp === false || file_put_contents($tmp, $compiled) === false) { stopRepair('Unable to stage compiled Blade.'); }
passthru(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($tmp), $lintStatus);
unlink($tmp);
if ($lintStatus !== 0) { stopRepair('Compiled Blade failed PHP syntax check; original unchanged.'); }
if ($candidate !== $original) {
    $backup = tempnam(sys_get_temp_dir(), 'kan-sidebar-backup-');
    if ($backup === false || file_put_contents($backup, $original) !== strlen($original)) {
        stopRepair('Unable to save original backup. No changes made.');
    }
    echo "Original saved outside repository: " . $backup . PHP_EOL;
    if (file_get_contents($file) !== $original) { stopRepair('File changed during validation. Rerun after resolving concurrent edits.'); }
    if (file_put_contents($file, $candidate, LOCK_EX) !== strlen($candidate)) {
        file_put_contents($file, $original, LOCK_EX);
        stopRepair('Write failed; attempted rollback. Backup: ' . $backup);
    }
}
passthru(escapeshellarg(PHP_BINARY) . ' artisan view:clear', $cacheStatus);
if ($cacheStatus !== 0) { stopRepair('Compiled source passed syntax check, but view:clear failed. Run it manually before testing.'); }
echo "VERIFIED: compiled sidebar passes PHP syntax check and view cache cleared." . PHP_EOL;
echo "Review the Git diff and test the Home, Sales Invoices and menus before committing." . PHP_EOL;