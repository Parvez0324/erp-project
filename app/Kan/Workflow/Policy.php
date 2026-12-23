<?php
namespace App\Kan\Workflow;
use App\User;
use App\Kan\EInvoice\{Access,Approval,SaleSource};
use Illuminate\Support\Facades\{DB,Schema};
use Illuminate\Validation\ValidationException;
final class Policy
{
    const MODULES=[
        'Purchases'=>['purchase_orders'=>'Purchase Orders','expenses'=>'Expenses','purchase_bills'=>'Purchase Bills','vendor_payments'=>'Vendor Payments'],
        'Sales'=>['sales_orders'=>'Sales Orders','sales_invoices'=>'Sales Invoices','credit_notes'=>'Credit Notes'],
        'Finance & inventory'=>['debit_notes'=>'Debit Notes','journal_entries'=>'Journal Entries','budgets'=>'Budget Approvals','stock_adjustments'=>'Stock Adjustments','stock_transfers'=>'Stock Transfers']
    ];
    public static function names(): array {return array_merge(...array_values(self::MODULES));}
    public static function ready(): bool {return Schema::hasTable('kan_workflow_policies') && Schema::hasTable('kan_workflow_requests') && Schema::hasTable('kan_workflow_steps') && Schema::hasTable('kan_workflow_events') && Schema::hasTable('kan_workflow_policy_versions');}
    public static function active(): bool {return (bool)config('kan_workflow.single_company_database',false) && self::ready();}
    public static function requireReady(): void {abort_unless(self::active() && Approval::ready(),503,'Install the workflow migration and confirm a single-company database first.');}
    public static function fail($message): void {throw ValidationException::withMessages(['workflow'=>$message]);}
    public static function adapter(string $module): ?DocumentAdapter {
        if (!isset(self::names()[$module]) || $module==='sales_invoices') return null;
        $class=config('kan_workflow.adapters.'.$module);
        if (!$class) return null;
        $adapter=app($class);
        if (!$adapter instanceof DocumentAdapter) throw new \RuntimeException('Invalid workflow document adapter.');
        return $adapter;
    }
    public static function connected(string $module): bool {
        return $module==='sales_invoices' ? Approval::ready() : self::adapter($module)!==null;
    }
    public static function get(string $module,bool $lock=false) {
        abort_unless(isset(self::names()[$module]),404);
        $q=DB::table('kan_workflow_policies')->where('module',$module); if($lock)$q->lockForUpdate();
        $p=$q->first(); if(!$p) self::fail('Workflow policy is missing.');
        return $p;
    }
    public static function effective(string $module) {
        $p=self::get($module);
        if($module==='sales_invoices'){
            $legacy=Approval::policy();
            // Existing installation is authoritative until first centralized save.
            $p->enabled=$legacy->enabled; $p->allow_self=$legacy->allow_self;
            if((int)$p->version===1){
                $ids=json_decode($legacy->levels,true);
                $p->rules=json_encode($ids?[['name'=>'Default invoice approval','currency'=>'ANY','min'=>null,'max'=>null,'levels'=>$ids]]:[]);
            }
        }
        return $p;
    }
    public static function save(string $module,bool $enabled,bool $allowSelf,array $rules,int $actor,int $expectedVersion): void
    {
        self::requireReady(); Access::adminOnly();
        if($module==='purchase_bills') self::fail('Purchase bills share the Purchase Orders policy in this ERP.'); abort_unless((int)auth()->id()===$actor,403);
        if($enabled&&!self::connected($module)) self::fail('This module has no verified transaction adapter. Save its rules disabled until integration is completed.');
        try{$rules=RuleSet::normalize($rules,$enabled);}catch(\InvalidArgumentException $e){self::fail($e->getMessage());}
        $ids=[]; foreach($rules as $rule) $ids=array_merge($ids,$rule['levels']); $ids=array_values(array_unique($ids));
        if(User::where('is_active',1)->whereIn('id',$ids)->count()!==count($ids)) self::fail('Every approver must be an active ERP user.');
        DB::transaction(function()use($module,$enabled,$allowSelf,$rules,$actor,$expectedVersion){
            // Match legacy submit lock order: legacy policy followed by central policy.
            if($module==='sales_invoices') Approval::policy(true);
            $p=self::get($module,true);
            if((int)$p->version!==$expectedVersion) self::fail('Policy changed in another session. Reload and review.');
            $encoded=json_encode($rules,JSON_THROW_ON_ERROR); $version=$p->version+1;
            if($module==='sales_invoices') {
                // Retain legacy table/queue/gates and keep default named approvers synchronized.
                $fallback=$rules?end($rules)['levels']:[];
                Approval::savePolicy($enabled,$allowSelf,$fallback,$actor);
            }
            DB::table('kan_workflow_policies')->where('module',$module)->update(['enabled'=>$enabled,'allow_self'=>$allowSelf,'rules'=>$encoded,'version'=>$version,'updated_by'=>$actor,'updated_at'=>now()]);
            DB::table('kan_workflow_policy_versions')->insert(['module'=>$module,'version'=>$version,'enabled'=>$enabled,'allow_self'=>$allowSelf,'rules'=>$encoded,'actor_id'=>$actor,'created_at'=>now()]);
            self::event($module,null,$actor,'policy_saved','Policy version '.$version.' saved.');
        });
    }
    // Invoked by the known e-Invoice Approval::submit while its sale and legacy policy are locked.
    public static function invoiceLevels($sale,array $legacyLevels): array {
        if(!Schema::hasTable('kan_workflow_policies')) return $legacyLevels;
        $p=self::get('sales_invoices',true);
        if((int)$p->version===1) return $legacyLevels;
        if(!self::active()) self::fail('Central approval policy is unavailable. Restore its configuration before submitting.');
        if(!$p->enabled) self::fail('Central and invoice policies differ. Re-save the invoice workflow in Settings.');
        $rules=json_decode($p->rules,true,512,JSON_THROW_ON_ERROR);
        if(count($rules)===1 && $rules[0]['currency']==='ANY') return $rules[0]['levels'];
        $profile=SaleSource::profile($sale);
        $currency=$profile['currency']??null;
        $amount=$sale->payable_amount===null?null:(string)$sale->payable_amount;
        try{return RuleSet::choose($rules,$currency,$amount)['levels'];}catch(\InvalidArgumentException $e){self::fail($e->getMessage());}
    }
    public static function event(string $module,?int $request,?int $actor,string $action,string $message): void {
        DB::table('kan_workflow_events')->insert(['module'=>$module,'request_id'=>$request,'actor_id'=>$actor,'action'=>$action,'message'=>$message,'created_at'=>now()]);
    }
}
