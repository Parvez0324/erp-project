<?php
// CLI-only enrollment for a single explicitly authorized customer account.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit(1); }
function drFail($message) { throw new RuntimeException($message); }
function drRead($path) { $s=file_get_contents($path); if ($s===false) drFail("Cannot read $path"); return $s; }
function drWrite($path,$text) { if (file_put_contents($path,$text,LOCK_EX)!==strlen($text)) drFail("Cannot write $path"); }
function drArtisan($command) { passthru(escapeshellarg(PHP_BINARY).' artisan '.$command,$rc); if ($rc!==0) drFail("Artisan failed: $command"); }
$changed=[]; $backup=null;
try {
    if (empty($argv[1]) || !($root=realpath($argv[1])) || !in_array(($argv[2]??''),['--authorize-imran-maker','--verify-imran'],true)) {
        drFail('Usage: php Fix-DataResidencyAccess.php PROJECT_ROOT --authorize-imran-maker');
    }
    $verifyOnly=$argv[2]==='--verify-imran';
    $email='imran.khan@kaninfos.com'; $company='KAN Industries Pvt. Ltd.';
    $configPath=$root.'/config/kan_residency.php'; $envPath=$root.'/.env';
    foreach (['artisan','vendor/autoload.php','bootstrap/app.php','config/kan_residency.php','routes/kan_residency.php','app/Http/Controllers/KanResidencyController.php','.env'] as $file) {
        if (!is_file($root.'/'.$file)) drFail("Missing prerequisite: $file");
    }
    chdir($root); if (!$verifyOnly) { drArtisan('config:clear'); drArtisan('route:clear'); drArtisan('view:clear'); }
    require $root.'/vendor/autoload.php';
    $app=require $root.'/bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    foreach (['kan.residency.open','kan.residency.screen','kan.residency.action'] as $route) {
        if (!$app['router']->getRoutes()->getByName($route)) drFail("Missing named route: $route. Verify V1 route include.");
    }
    $guardName=$app['config']->get('auth.defaults.guard','web');
    $guard=$app['auth']->guard($guardName);
    if (!method_exists($guard,'getProvider') || !method_exists($guard,'setUser')) drFail('Default ERP guard is not a supported session guard.');
    $user=$guard->getProvider()->retrieveByCredentials(['email'=>$email]);
    if (!$user || strcasecmp((string)$user->email,$email)!==0) drFail('Exact authorized ERP email not found in the default authentication provider.');
    $id=(string)$user->getAuthIdentifier();
    if (!ctype_digit($id) || (int)$id<=0 || (string)(int)$id!==$id) drFail('ERP user ID is not a supported positive numeric identifier.');
    echo "Resolved ERP login: $email (ID $id); guard: $guardName\n";
    $cfg=$app['config']->get('kan_residency');
    if (!is_array($cfg) || !isset($cfg['tenants']) || !is_array($cfg['tenants'])) drFail('Unexpected Data Residency configuration structure.');
    $tenants=$cfg['tenants']; $matches=[];
    foreach ($tenants as $key=>$tenant) {
        if (is_array($tenant) && strcasecmp(trim((string)($tenant['name']??'')),$company)===0) $matches[]=(string)$key;
    }
    if (count($matches)>1) drFail('Multiple tenant keys match KAN Industries. Resolve ambiguous tenant mapping first.');
    $key=$matches[0]??'kan-industries';
    if (!preg_match('/^[a-zA-Z0-9_-]{1,64}$/D',$key)) drFail('Invalid existing tenant key.');
    if (!$matches && array_key_exists($key,$tenants)) drFail('Default tenant key already belongs to another company; no changes.');
    if (isset($tenants[$key]['members']) && !is_array($tenants[$key]['members'])) drFail('Invalid existing tenant members.');
    $role=$tenants[$key]['members'][$id]??null;
    if ($role!==null && !in_array($role,['viewer','maker','approver'],true)) drFail('Existing membership has an unrecognized role; review manually.');
    if ($verifyOnly) {
        if (!in_array($role,['maker','viewer','approver'],true)) drFail('Company membership not active.');
        $guard->setUser($user);
        if (!\App\Http\Controllers\KanResidencyController::menuAllowed()) drFail('Controller denies menu visibility. Check the effective feature flag and guard.');
        echo "VERIFIED: feature enabled and controller menuAllowed() is true for $email, $key.\n";
        foreach (['kan_dr_profiles','kan_dr_policies','kan_dr_events','kan_dr_receipts'] as $table) {
            if (!\Illuminate\Support\Facades\Schema::hasTable($table)) echo "MIGRATION REQUIRED: $table missing.\n";
        }
        exit(0);
    }
    $raw=drRead($configPath); $new=$raw;
    if ($role===null) {
        // Preserve original PHP configuration expressions and all other tenant entries.
        if (strpos($raw,'KAN_DR_IMRAN_ENROLLMENT_V1')!==false) drFail('Previous enrollment marker exists, but membership is missing. Review config manually.');
        if (strpos($raw,'?>')!==false || !preg_match('/\];\s*$/D',$raw)) drFail('Customized config structure; add the verified ID manually instead of overwriting it.');
        $new=preg_replace_callback('/^([ \t]*)return[ \t]*\[/m',function($m){return $m[1].'$kanResidencyConfig = [';},$raw,1,$count);
        if ($count!==1 || strpos($new,'$kanResidencyConfig = [')===false) drFail('Could not recognize the config return array.');
        $new=rtrim($new)."\n\n// KAN_DR_IMRAN_ENROLLMENT_V1 - authorized explicitly by the CLI operator.\n";
        $new.='$kanResidencyConfig[\'tenants\']['.var_export($key,true).'] = $kanResidencyConfig[\'tenants\']['.var_export($key,true).'] ?? [\'name\' => '.var_export($company,true).', \'members\' => []];'."\n";
        $new.='$kanResidencyConfig[\'tenants\']['.var_export($key,true).'][\'members\']['.(int)$id.'] = \'maker\';'."\nreturn \$kanResidencyConfig;\n";
        $tmp=tempnam(sys_get_temp_dir(),'kdraccess');
        if (!$tmp) drFail('Could not stage config.');
        try { drWrite($tmp,$new); passthru(escapeshellarg(PHP_BINARY).' -l '.escapeshellarg($tmp),$rc); if ($rc!==0) drFail('Staged configuration failed PHP lint.'); }
        finally { @unlink($tmp); }
        $role='maker';
    } else echo "Existing company role preserved: $role\n";
    $env=drRead($envPath); $envNew=$env;
    $lines=preg_match_all('/^[ \t]*(?:export[ \t]+)?KAN_RESIDENCY_ENABLED[ \t]*=[^\r\n]*/m',$env);
    if ($lines>1) drFail('Duplicate KAN_RESIDENCY_ENABLED entries in .env; keep one only.');
    if ($lines===1) $envNew=preg_replace('/^[ \t]*(?:export[ \t]+)?KAN_RESIDENCY_ENABLED[ \t]*=[^\r\n]*/m','KAN_RESIDENCY_ENABLED=true',$env);
    else { $eol=strpos($env,"\r\n")!==false?"\r\n":"\n"; $envNew=rtrim($env,"\r\n").$eol.'KAN_RESIDENCY_ENABLED=true'.$eol; }
    $backup=$root.'/storage/app/kan-residency-access-backup-'.date('Ymd-His').'-'.bin2hex(random_bytes(4));
    if ($new!==$raw) {
        if (!mkdir($backup,0775,true) || !copy($configPath,$backup.'/kan_residency.php')) drFail('Cannot back up existing config.');
        $changed[$configPath]=$raw; drWrite($configPath,$new);
    }
    if ($envNew!==$env) { $changed[$envPath]=$env; drWrite($envPath,$envNew); }
    drArtisan('config:clear'); drArtisan('view:clear');
    // Check the current configuration and actual controller in CLI only.
    // Fresh CLI process reloads .env (Laravel environment cannot reliably be reloaded in-process).
    $verify=__FILE__;
    passthru(escapeshellarg(PHP_BINARY).' '.escapeshellarg($verify).' '.escapeshellarg($root).' --verify-imran', $rc);
    if ($rc!==0) drFail('Fresh-process access verification failed; changes will be rolled back.');
    echo "SUCCESS: Access configured for $email / $company / $role.\n";
    if (is_dir($backup)) echo "Config backup: $backup\n";
    echo "Log out, log back in, then open Integrations > Data Residency.\n";
} catch (Throwable $e) {
    foreach (array_reverse($changed,true) as $path=>$original) {
        try { drWrite($path,$original); } catch (Throwable $rollback) { fwrite(STDERR,"Restore manually: $path\n"); }
    }
    fwrite(STDERR,'ACCESS FIX NOT VERIFIED: '.$e->getMessage()."\n");
    exit(1);
}
