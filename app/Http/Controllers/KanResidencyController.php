<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class KanResidencyController extends Controller {
 const PAGES=['overview','connections','policies','activity','governance'];
 const PROVIDERS=['mysql','postgresql','sqlserver','oracle','local','s3','azure','gcs','databricks','snowflake','api'];
 const DATASETS=['finance','sales','purchase','inventory','crm','hr','documents','all'];
 const MODES=['customer-copy','customer-primary'];
 // Resolve explicitly configured memberships by authenticated email or
 // an explicitly enrolled numeric ID. Never infer access from admin status.
 private static function membershipRole($tenant)
 {
     if (!is_array($tenant) || !Auth::check()) {
         return null;
     }
     $user = Auth::user();
     if ((int) ($user->is_active ?? 0) !== 1) {
         return null;
     }
     $members = $tenant['members'] ?? [];
     if (!is_array($members)) {
         return null;
     }
     $email = strtolower(trim((string) ($user->email ?? '')));
     $role = ($email !== '' ? ($members[$email] ?? null) : null)
         ?? ($members[Auth::id()] ?? null);

     return in_array($role, ['viewer', 'maker', 'approver'], true) ? $role : null;
 }

 public static function menuAllowed()
 {
     if (!config('kan_residency.enabled') || !Auth::check()) {
         return false;
     }
     foreach ((array) config('kan_residency.tenants', []) as $tenant) {
         if (self::membershipRole($tenant) !== null) {
             return true;
         }
     }
     return false;
 }
 private function tenant($key){
  abort_unless(config('kan_residency.enabled')&&Auth::check(),403);
  abort_unless(is_string($key)&&preg_match('/^[a-zA-Z0-9_-]{1,64}$/D',$key),404);
  $cfg=config('kan_residency.tenants.'.$key);$role=self::membershipRole($cfg);
  abort_unless(is_array($cfg)&&in_array($role,['viewer','maker','approver'],true),403);
  return ['name'=>$cfg['name']??$key,'role'=>$role];
 }
 public function open(){abort_unless(config('kan_residency.enabled')&&Auth::check(),403);foreach((array)config('kan_residency.tenants',[]) as $key=>$cfg)if(self::membershipRole($cfg)!==null){ $this->tenant($key);return redirect()->route('kan.residency.screen',[$key,'overview']);}abort(403);}
 private function ready(){foreach(['kan_dr_profiles','kan_dr_policies','kan_dr_events','kan_dr_receipts'] as $t)abort_unless(Schema::hasTable($t),503,'Run the Data Residency module migration first.');}
 public function screen($tenant,$page='overview'){
  $ctx=$this->tenant($tenant);$this->ready();$data=['tenant'=>$tenant,'name'=>$ctx['name'],'role'=>$ctx['role'],'actor'=>(int)Auth::id(),'page'=>$page,'preview'=>false,'csrf'=>csrf_token(),'urls'=>[],'actions'=>[]];
  foreach(self::PAGES as $p)$data['urls'][$p]=route('kan.residency.screen',[$tenant,$p]);
  foreach(['profile','policy','approve','reject','retire','receipt'] as $a)$data['actions'][$a]=route('kan.residency.action',[$tenant,$a]);
  foreach(['profiles','policies','receipts','events'] as $key)$data[$key]=DB::table('kan_dr_'.$key)->where('tenant',$tenant)->orderByDesc('id')->limit($key==='events'||$key==='receipts'?100:500)->get()->all();
  $data['counts']=[];foreach(['profiles','policies','receipts'] as $k)$data['counts'][$k]=DB::table('kan_dr_'.$k)->where('tenant',$tenant)->count();
  $data['counts']['approved']=DB::table('kan_dr_policies')->where('tenant',$tenant)->where('status','approved')->count();
  $data['message']=session('kan_dr_message','');$data['errors']=session('errors')?session('errors')->all():[];
  return response()->view('kan_residency.workspace',compact('data'))->header('Cache-Control','private, no-store');
 }
 private function event($tenant,$name,$subject,$detail){DB::table('kan_dr_events')->insert(['tenant'=>$tenant,'actor'=>Auth::id(),'event'=>$name,'subject'=>$subject,'detail'=>$detail,'created_at'=>now(),'updated_at'=>now()]);}
 public function action(Request $request,$tenant,$action){
  $ctx=$this->tenant($tenant);$this->ready();$user=(int)Auth::id();$role=$ctx['role'];$now=now();$table=function($name)use($tenant){return DB::table('kan_dr_'.$name)->where('tenant',$tenant);};
  $page='policies';
  if($action==='profile'){
   abort_unless($role==='maker',403);$v=$request->validate(['name'=>'required|string|max:100','provider'=>['required',Rule::in(self::PROVIDERS)],'location'=>'required|string|max:100','reference'=>['required','string','max:120','regex:/^[A-Za-z0-9._\/-]+$/D']]);
   DB::transaction(function()use($tenant,$user,$now,$v){$id=DB::table('kan_dr_profiles')->insertGetId(array_merge($v,['tenant'=>$tenant,'created_by'=>$user,'created_at'=>$now,'updated_at'=>$now]));$this->event($tenant,'profile_created',$id,'Customer-managed connection profile registered; not verified.');});$page='connections';
  }elseif($action==='policy'){
   abort_unless($role==='maker',403);$v=$request->validate(['profile_id'=>'required|integer|min:1','dataset'=>['required',Rule::in(self::DATASETS)],'mode'=>['required',Rule::in(self::MODES)],'frequency'=>['required',Rule::in(['manual','daily','weekly','continuous'])],'retention_days'=>'required|integer|min:1|max:36500']);
   DB::transaction(function()use($table,$tenant,$user,$now,$v){$p=$table('profiles')->where('id',$v['profile_id'])->first();abort_unless($p,404);if($v['mode']==='customer-primary'){abort_unless(in_array($p->provider,['mysql','postgresql','sqlserver','oracle'],true),422,'Only an independently validated transactional database can be primary.');abort_unless($v['dataset']==='all',422,'Dedicated primary deployment requires the whole ERP data plane.');} $id=DB::table('kan_dr_policies')->insertGetId(array_merge($v,['tenant'=>$tenant,'status'=>'pending','created_by'=>$user,'created_at'=>$now,'updated_at'=>$now]));$this->event($tenant,'policy_requested',$id,'Requested design review only; no data routing changed.');});
  }elseif(in_array($action,['approve','reject','retire'],true)){
   abort_unless($role==='approver',403);$v=$request->validate(['id'=>'required|integer|min:1']);DB::transaction(function()use($table,$tenant,$user,$now,$action,$v){$p=$table('policies')->where('id',$v['id'])->lockForUpdate()->first();abort_unless($p,404);abort_unless((int)$p->created_by!==$user,403);abort_unless($action==='retire'?$p->status==='approved':$p->status==='pending',409);$status=['approve'=>'approved','reject'=>'rejected','retire'=>'retired'][$action];$table('policies')->where('id',$p->id)->update(['status'=>$status,'reviewed_by'=>$user,'updated_at'=>$now]);$this->event($tenant,'policy_'.$status,$p->id,'Design decision recorded; execution remains external.');});
  }elseif($action==='receipt'){
   abort_unless($role==='maker',403);$v=$request->validate(['policy_id'=>'required|integer|min:1','run_id'=>['required','uuid'],'sha256'=>['required','regex:/^[a-f0-9]{64}$/D'],'bytes'=>'required|integer|min:1|max:100000000000']);
   DB::transaction(function()use($table,$tenant,$user,$now,$v){$p=$table('policies')->where('id',$v['policy_id'])->lockForUpdate()->first();abort_unless($p&&$p->status==='approved'&&$p->mode==='customer-copy',422,'Only an approved copy policy accepts receipts.');abort_if($table('receipts')->where('run_id',$v['run_id'])->exists(),409);$id=DB::table('kan_dr_receipts')->insertGetId(array_merge($v,['tenant'=>$tenant,'status'=>'reported','recorded_by'=>$user,'created_at'=>$now,'updated_at'=>$now]));$this->event($tenant,'receipt_recorded',$id,'Operator-reported evidence; not independent verification.');});$page='activity';
  }else abort(404);
  return redirect()->route('kan.residency.screen',[$tenant,$page])->with('kan_dr_message','Record saved. Production data routing has not been changed.');
 }
}
