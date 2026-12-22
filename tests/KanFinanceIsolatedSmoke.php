<?php
// Run on a development/UAT ERP only. Explicit isolated in-memory SQLite
// connection; never migrate or write to the configured ERP database.
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Kan\Finance\Context;
use App\Kan\Finance\Book;
use App\Kan\Finance\Reports;
if(!extension_loaded('pdo_sqlite'))throw new RuntimeException('Enable pdo_sqlite for isolated test.');
config(['database.connections.kf_isolated_test'=>['driver'=>'sqlite','database'=>':memory:','prefix'=>'','foreign_key_constraints'=>true],'kan_finance.maker_checker'=>true]);
DB::setDefaultConnection('kf_isolated_test');
$connection=DB::connection('kf_isolated_test');
if($connection->getDriverName()!=='sqlite'||$connection->getDatabaseName()!==':memory:'||DB::getDefaultConnection()!=='kf_isolated_test')throw new RuntimeException('Isolation check failed. No tests executed.');
$app->instance('db.schema',$connection->getSchemaBuilder());Schema::clearResolvedInstance('db.schema');
require __DIR__.'/../database/migrations/2026_12_20_180000_create_kan_finance_v1_tables.php';
(new CreateKanFinanceV1Tables)->up();
class SmokeContext extends Context {
    public function __construct($id,$role,$company='test-a'){
        $this->company=$company;$this->actor=$id;$this->role=$role;$this->settings=['currency'=>'INR','branches'=>['mumbai'=>'Mumbai'],'cost_centers'=>['finance'=>'Finance']];
    }
}
function ok($condition,$message){if(!$condition)throw new RuntimeException('FAIL: '.$message);echo "PASS: $message\n";}
function no(callable $fn,$message){try{$fn();}catch(DomainException $e){ok(true,$message);return;}throw new RuntimeException('FAIL: '.$message);}
$a=new SmokeContext(1,'admin');$b=new SmokeContext(2,'approver');$maker=new Book($a);$approver=new Book($b);
$maker->initialize();$maker->period('2026-12');$maker->initialize();
$accounts=DB::table('kf_accounts')->where('company','test-a')->get();
$role=function($x)use($accounts){return $accounts->firstWhere('role',$x)->id;};
$bank=$role('bank');$ar=$role('ar');$ap=$role('ap');$revenue=$role('revenue');$expense=$role('expense');$clearing=$role('opening_clearing');$capital=$accounts->firstWhere('code','310000')->id;
$base=['branch'=>'mumbai','cost_center'=>null,'date'=>'2026-12-01','reference'=>'OPEN','memo'=>'Opening'];
$id=$maker->journal($base+['lines'=>[['account_id'=>$bank,'debit'=>'5000','credit'=>'0'],['account_id'=>$capital,'debit'=>'0','credit'=>'5000']]],true);
no(function()use($maker,$id){$maker->post($id);},'maker cannot approve own journal');
$approver->post($id);
no(function()use($approver,$id){$approver->post($id);},'double posting rejected');
$base['date']='2026-12-05';$base['reference']='J-1';$base['memo']='Expense';
$id=$maker->journal($base+['lines'=>[['account_id'=>$expense,'debit'=>'100','credit'=>'0'],['account_id'=>$bank,'debit'=>'0','credit'=>'100']]]);
$approver->post($id);$approver->reverse($id,'2026-12-06','Correction');
no(function()use($approver,$id){$approver->reverse($id,'2026-12-06','Duplicate');},'duplicate reversal rejected');
no(function()use($maker,$base,$ar,$bank){$maker->journal($base+['lines'=>[['account_id'=>$ar,'debit'=>'100','credit'=>'0'],['account_id'=>$bank,'debit'=>'0','credit'=>'100']]]);},'manual control account posting rejected');
$doc=$maker->document(['direction'=>'ar','branch'=>'mumbai','date'=>'2026-12-08','due_date'=>'2026-12-20','party'=>'Example Customer','number'=>'INV-001','net'=>'1000','tax'=>'0','account_id'=>$revenue]);
$journal=DB::table('kf_documents')->where('id',$doc)->value('journal_id');$approver->post($journal);
$approver->settle(['document_id'=>$doc,'date'=>'2026-12-10','amount'=>'250','reference'=>'R-1','bank_account_id'=>$bank]);
no(function()use($approver,$doc,$bank){$approver->settle(['document_id'=>$doc,'date'=>'2026-12-10','amount'=>'751','reference'=>'R-2','bank_account_id'=>$bank]);},'overpayment rejected');
$bill=$maker->document(['direction'=>'ap','branch'=>'mumbai','date'=>'2026-12-08','due_date'=>'2026-12-20','party'=>'Example Supplier','number'=>'BILL-001','net'=>'400','tax'=>'0','account_id'=>$expense]);$approver->post(DB::table('kf_documents')->where('id',$bill)->value('journal_id'));
$approver->settle(['document_id'=>$bill,'date'=>'2026-12-12','amount'=>'100','reference'=>'P-1','bank_account_id'=>$bank]);
$f=['from'=>'2026-12-01','to'=>'2026-12-31','branch'=>'','center'=>'','type'=>'','q'=>'','status'=>''];
$r=new Reports($a,$f);$trial=collect($r->trial());
ok($trial->sum('closing_debit')===$trial->sum('closing_credit'),'trial balance agrees');
ok($r->subledger('ar')['outstanding']===75000,'AR outstanding');
ok($r->subledger('ap')['outstanding']===30000,'AP outstanding');
ok($r->profit('2026-12-01','2026-12-31')['net']===60000,'P&L after reversal');
ok($r->cash('2026-12-01','2026-12-31')['closing']===515000,'cash net settlement movement');
foreach($r->report('reconciliation')['rows'] as $row)ok($row[3]==='0.00','control account reconciled '.$row[0]);
$other=new Book(new SmokeContext(3,'admin','test-b'));$other->initialize();$otherReports=new Reports(new SmokeContext(3,'admin','test-b'),$f);
ok(collect($otherReports->trial())->sum('closing_debit')===0,'tenant data isolated');
$maker->period('2026-12',true);
no(function()use($maker,$base,$expense,$bank){$maker->journal($base+['lines'=>[['account_id'=>$expense,'debit'=>'1','credit'=>'0'],['account_id'=>$bank,'debit'=>'0','credit'=>'1']]]);},'closed period posting rejected');
echo "Isolated finance smoke checks passed. No ERP data used.\n";
