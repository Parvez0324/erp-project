<?php
namespace App\Http\Controllers;

use App\Kan\Finance\Context;
use App\Kan\Finance\BankCashOverview;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use DomainException;

class KanFinanceBankController extends Controller
{
    public function open(Request $request){
        $members=Context::memberships();$companies=(array)config('kan_finance.companies',[]);$chosen=$request->query('company');
        if($chosen!==null){abort_unless(is_string($chosen),403);$ctx=new Context($chosen);$ctx->require('read');return redirect()->route('kan.finance.bank.screen',[$chosen,'overview']);}
        foreach($members as $key=>$role){if(isset($companies[$key]) && in_array($role,['viewer','maker','approver','admin'],true)){ $ctx=new Context($key);$ctx->require('read');return redirect()->route('kan.finance.bank.screen',[$key,'overview']);}}
        abort(403);
    }
    public function screen(Request $request,$company,$page){
        $ctx=new Context($company);$ctx->require('read');
        $v=$request->validate(['from'=>'nullable|date_format:Y-m-d','to'=>'nullable|date_format:Y-m-d','branch'=>['nullable','string',Rule::in(array_keys($ctx->branches()))]]);
        $to=$v['to']??Carbon::today()->toDateString();$from=$v['from']??Carbon::parse($to)->startOfMonth()->toDateString();$branch=$v['branch']??'';
        if($from>$to||Carbon::parse($from)->diffInDays(Carbon::parse($to))>366*5)return response()->view('kan_finance.error',['ctx'=>$ctx,'message'=>'Choose a valid date range of at most five years.'],422);
        foreach(['kf_books','kf_accounts','kf_journals','kf_lines','kf_settlements','kf_documents'] as $table)if(!Schema::hasTable($table))return response()->view('kan_finance.error',['ctx'=>$ctx,'message'=>'Complete Finance V1 database setup first.'],503);
        $book=DB::table('kf_books')->where('company',$company)->first();
        if(!$book||$book->currency!==$ctx->currency())return response()->view('kan_finance.error',['ctx'=>$ctx,'message'=>'Initialize the Finance book and verify its currency before opening Bank & Cash.'],422);
        try{$data=(new BankCashOverview($ctx))->snapshot($from,$to,$branch);}catch(DomainException $e){return response()->view('kan_finance.error',['ctx'=>$ctx,'message'=>$e->getMessage()],422);}
        $data['page']=$page;$data['preview']=false;$data['currency']=$ctx->currency();$data['from']=$from;$data['to']=$to;$data['branch']=$branch;$data['branches']=$ctx->branches();
        $data['companies']=[];foreach(Context::memberships() as $key=>$role)if(isset(config('kan_finance.companies',[])[$key])&&in_array($role,['viewer','maker','approver','admin'],true))$data['companies'][]=['name'=>config('kan_finance.companies.'.$key.'.name',$key),'url'=>route('kan.finance.bank.screen',[$key,$page]),'selected'=>(string)$key===(string)$company];
        $data['urls']=[];foreach(['overview','bank-accounts','cash-accounts','transactions','reconciliation','feeds','reports'] as $p)$data['urls'][$p]=route('kan.finance.bank.screen',[$company,$p,'from'=>$from,'to'=>$to,'branch'=>$branch]);
        $data['dashboard']=route('kan.finance.screen',[$company,'dashboard']);$data['newJournal']=$ctx->can('make')?route('kan.finance.screen',[$company,'journals','create'=>1]):null;$data['newAccount']=$ctx->can('admin')?route('kan.finance.screen',[$company,'accounts','create'=>1]):null;
        $data['journalUrls']=[];foreach(array_unique(array_column($data['transactions'],'journal')) as $id)$data['journalUrls'][$id]=route('kan.finance.screen',[$company,'journals','selected'=>$id,'from'=>$from,'to'=>$to,'branch'=>$branch]);
        $data['ledgerUrls']=[];foreach($data['accounts'] as $a)$data['ledgerUrls'][$a['id']]=route('kan.finance.screen',[$company,'ledger','account'=>$a['id'],'from'=>$from,'to'=>$to,'branch'=>$branch]);
        return view('kan_finance_bank.workspace',compact('data'));
    }
}
