<?php
namespace App\Http\Controllers;
use App\Kan\Finance\Context;
use App\Kan\Finance\BudgetActual;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use DomainException;

class KanBudgetReportController extends Controller
{
    const PAGES=['landing','summary','details','department','cost-center','project','trends'];
    public function open(Request $request,$page){
        $members=Context::memberships();$companies=(array)config('kan_finance.companies',[]);
        $chosen=$request->query('company');
        if($chosen!==null){abort_unless(is_string($chosen),403);$ctx=new Context($chosen);$ctx->require('read');return redirect()->route('kan.reports.finance.screen',[$chosen,$page]);}
        foreach($members as $key=>$role)if(isset($companies[$key])&&in_array($role,['viewer','maker','approver','admin'],true)){
            $ctx=new Context($key);$ctx->require('read');return redirect()->route('kan.reports.finance.screen',[$key,$page]);
        }
        abort(403);
    }
    public function screen(Request $request,$company,$page){
        $ctx=new Context($company);$ctx->require('read');
        $today=Carbon::today();$currentFY=$today->year-($today->month<4?1:0);
        $valid=$request->validate(['fy'=>'nullable|integer|between:2000,2100']);$fy=(int)($valid['fy']??$currentFY);
        foreach(['kf_books','kf_accounts','kf_journals','kf_lines'] as $table)if(!Schema::hasTable($table))return response()->view('kan_finance.error',['ctx'=>$ctx,'message'=>'Complete Finance database setup first.'],503);
        $book=DB::table('kf_books')->where('company',$company)->first();
        if(!$book||$book->currency!==$ctx->currency())return response()->view('kan_finance.error',['ctx'=>$ctx,'message'=>'Initialize the authorized Finance book and verify its currency.'],422);
        try{$data=(new BudgetActual($ctx))->snapshot($fy,$today->copy()->startOfMonth()->subDay()->toDateString());}
        catch(DomainException $e){return response()->view('kan_finance.error',['ctx'=>$ctx,'message'=>$e->getMessage()],422);}
        $data['page']=$page;$data['fy']=$fy;$data['currency']=$ctx->currency();$data['company']=$ctx->settings['name']??$company;$data['preview']=false;
        $data['urls']=[];foreach(self::PAGES as $p)$data['urls'][$p]=route('kan.reports.finance.screen',[$company,$p,'fy'=>$fy]);
        $data['companies']=[];foreach(Context::memberships() as $key=>$role)if(isset(config('kan_finance.companies',[])[$key])&&in_array($role,['viewer','maker','approver','admin'],true))$data['companies'][]=['name'=>config('kan_finance.companies.'.$key.'.name',$key),'url'=>route('kan.reports.finance.screen',[$key,$page,'fy'=>$fy]),'selected'=>(string)$key===(string)$company];
        return response()->view('kan_budget.workspace',compact('data'))->header('Cache-Control','private, no-store');
    }
}
