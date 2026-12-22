<?php
namespace App\Http\Controllers;
use App\Kan\Finance\Context;
use App\Kan\Finance\BudgetActual;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use DomainException;

class KanAdvancedReportsController extends Controller
{
    const PAGES=['summary','details','department','cost-center','project','trends'];
    public function open(Request $request,$module){
        $members=Context::memberships();$companies=(array)config('kan_finance.companies',[]);
        $chosen=$request->query('company');
        if($chosen!==null){abort_unless(is_string($chosen),403);$ctx=new Context($chosen);$ctx->require('read');return redirect()->route('kan.reports.finance.advanced.screen',[$chosen,$module,'summary']);}
        foreach($members as $key=>$role)if(isset($companies[$key])&&in_array($role,['viewer','maker','approver','admin'],true)){
            $ctx=new Context($key);$ctx->require('read');return redirect()->route('kan.reports.finance.advanced.screen',[$key,$module,'summary']);
        }
        abort(403);
    }
    public function screen(Request $request,$company,$module,$page){
        abort_if($module==='pnl'&&$page==='details',404);$ctx=new Context($company);$ctx->require('read');
        $today=Carbon::today();$currentFY=$today->year-($today->month<4?1:0);
        $valid=$request->validate(['fy'=>'nullable|integer|between:2000,2100']);$fy=(int)($valid['fy']??$currentFY);
        foreach(['kf_books','kf_accounts','kf_journals','kf_lines'] as $table)if(!Schema::hasTable($table))return response()->view('kan_finance.error',['ctx'=>$ctx,'message'=>'Complete Finance database setup first.'],503);
        $book=DB::table('kf_books')->where('company',$company)->first();
        if(!$book||$book->currency!==$ctx->currency())return response()->view('kan_finance.error',['ctx'=>$ctx,'message'=>'Initialize the authorized Finance book and verify its currency.'],422);
        try{$engine=new BudgetActual($ctx);$cutoff=$today->copy()->startOfMonth()->subDay()->toDateString();$data=$engine->snapshot($fy,$cutoff);$prior=$module==='pnl'?$engine->snapshot($fy-1,$cutoff):['facts'=>[]];$data['priorFacts']=$prior['facts'];}
        catch(DomainException $e){return response()->view('kan_finance.error',['ctx'=>$ctx,'message'=>$e->getMessage()],422);}
        $cfg=(array)config('kan_finance_advanced_reports.companies.'.$company,[]);
        $data['belowCodes']=array_values(array_map('strval',(array)($cfg['below_operating_codes']??[])));
        $data['forecastLabel']=(string)($cfg['forecast_label']??'Configured forecast');
        $data['module']=$module;$data['page']=$page;$data['fy']=$fy;$data['currency']=$ctx->currency();$data['company']=$ctx->settings['name']??$company;$data['preview']=false;
        $data['urls']=[];foreach(self::PAGES as $p)$data['urls'][$p]=route('kan.reports.finance.advanced.screen',[$company,$module,$p,'fy'=>$fy]);
        $data['companies']=[];foreach(Context::memberships() as $key=>$role)if(isset(config('kan_finance.companies',[])[$key])&&in_array($role,['viewer','maker','approver','admin'],true))$data['companies'][]=['name'=>config('kan_finance.companies.'.$key.'.name',$key),'url'=>route('kan.reports.finance.advanced.screen',[$key,$module,$page,'fy'=>$fy]),'selected'=>(string)$key===(string)$company];
        $data['landingUrl']=route('kan.reports.finance.screen',[$company,'landing']);return response()->view('kan_advanced_reports.workspace',compact('data'))->header('Cache-Control','private, no-store');
    }
}
