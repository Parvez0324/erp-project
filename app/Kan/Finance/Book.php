<?php
namespace App\Kan\Finance;

use Illuminate\Support\Facades\DB;
use DomainException;

class Book
{
    private $ctx;
    public function __construct(Context $ctx){$this->ctx=$ctx;}
    public static function classifications()
    {
        return ['asset'=>['current_asset','fixed_asset','other_asset','cash'],
            'liability'=>['current_liability','long_term_liability'], 'equity'=>['equity'],
            'income'=>['operating_income','other_income'],
            'expense'=>['cost_of_sales','operating_expense','other_expense','income_tax']];
    }
    private function q($table){return DB::table($table)->where('company',$this->ctx->company);}
    private function audit($action,$entity,$id=null,$meta=[]){
        DB::table('kf_audit')->insert(['company'=>$this->ctx->company,'actor'=>$this->ctx->actor,'action'=>$action,'entity'=>$entity,'entity_id'=>$id,'metadata'=>json_encode($meta),'created_at'=>now()]);
    }
    private function transaction(callable $fn)
    {
        return DB::transaction(function()use($fn){
            $book=$this->q('kf_books')->lockForUpdate()->first();
            if(!$book || $book->currency!==$this->ctx->currency()) throw new DomainException('Initialize the finance book or review its configured currency.');
            return $fn();
        },3);
    }
    public function initialize()
    {
        $this->ctx->require('admin');
        return DB::transaction(function(){
            DB::table('kf_books')->insertOrIgnore(['company'=>$this->ctx->company,'currency'=>$this->ctx->currency(),'created_at'=>now(),'updated_at'=>now()]);
            $book=$this->q('kf_books')->lockForUpdate()->first();
            if($book->currency!==$this->ctx->currency()) throw new DomainException('Existing book currency cannot be changed.');
            if($this->q('kf_accounts')->exists())return;
            $seed=[
                ['100000','Assets','asset','current_asset',null,false,null],
                ['110100','Cash in Hand','asset','cash','100000',true,'cash'],
                ['110200','Bank account','asset','cash','100000',true,'bank'],
                ['110300','Accounts receivable','asset','current_asset','100000',true,'ar'],
                ['110400','Inventory','asset','current_asset','100000',true,null],
                ['110500','Input tax recoverable','asset','current_asset','100000',true,'input_tax'],
                ['160000','Fixed assets','asset','fixed_asset','100000',true,null],
                ['200000','Liabilities','liability','current_liability',null,false,null],
                ['210100','Accounts payable','liability','current_liability','200000',true,'ap'],
                ['210200','Output tax payable','liability','current_liability','200000',true,'output_tax'],
                ['220000','Borrowings','liability','long_term_liability','200000',true,null],
                ['300000','Equity','equity','equity',null,false,null],
                ['310000','Share capital','equity','equity','300000',true,null],
                ['320000','Retained earnings','equity','equity','300000',true,null],
                ['330000','Opening subledger clearing','equity','equity','300000',true,'opening_clearing'],
                ['400000','Income','income','operating_income',null,false,null],
                ['410000','Sales revenue','income','operating_income','400000',true,'revenue'],
                ['420000','Other income','income','other_income','400000',true,null],
                ['500000','Expenses','expense','operating_expense',null,false,null],
                ['510000','Cost of sales','expense','cost_of_sales','500000',true,null],
                ['520000','Operating expenses','expense','operating_expense','500000',true,'expense'],
                ['521000','Employee costs','expense','operating_expense','500000',true,null],
                ['522000','Rent and facilities','expense','operating_expense','500000',true,null],
                ['530000','Finance costs','expense','other_expense','500000',true,null],
                ['540000','Income tax expense','expense','income_tax','500000',true,null],
            ];$ids=[];
            foreach($seed as $a){$ids[$a[0]]=DB::table('kf_accounts')->insertGetId(['company'=>$this->ctx->company,'code'=>$a[0],'name'=>$a[1],'type'=>$a[2],'classification'=>$a[3],'parent_id'=>$a[4]?$ids[$a[4]]:null,'posting'=>$a[5],'active'=>true,'role'=>$a[6],'created_at'=>now(),'updated_at'=>now()]);}
            $this->audit('initialize','book',null,['currency'=>$book->currency]);
        },3);
    }
    public function addAccount($v)
    {
        $this->ctx->require('admin');
        return $this->transaction(function()use($v){
            if(!in_array($v['classification'],self::classifications()[$v['type']]??[],true))throw new DomainException('Account classification does not match its type.');
            $parent=null;if(!empty($v['parent_id'])){
                $parent=$this->q('kf_accounts')->where('id',$v['parent_id'])->first();
                if(!$parent||$parent->posting||!$parent->active||$parent->type!==$v['type'])throw new DomainException('Select an active non-posting parent of the same account type.');
            }
            if($this->q('kf_accounts')->where('code',$v['code'])->exists())throw new DomainException('Account code already exists.');
            $id=DB::table('kf_accounts')->insertGetId(['company'=>$this->ctx->company,'code'=>$v['code'],'name'=>$v['name'],'type'=>$v['type'],'classification'=>$v['classification'],'parent_id'=>$parent?$parent->id:null,'posting'=>(bool)$v['posting'],'active'=>true,'created_at'=>now(),'updated_at'=>now()]);
            $this->audit('create','account',$id);return $id;
        });
    }
    public function deactivate($id)
    {
        $this->ctx->require('admin');
        return $this->transaction(function()use($id){
            $a=$this->q('kf_accounts')->where('id',$id)->first();
            if(!$a||$a->role||$this->q('kf_accounts')->where('parent_id',$id)->where('active',true)->exists())throw new DomainException('Account is missing, reserved, or has active children.');
            if(DB::table('kf_lines')->where('account_id',$id)->exists())throw new DomainException('An account with journal history cannot be deactivated in this release.');
            $this->q('kf_accounts')->where('id',$id)->update(['active'=>false,'updated_at'=>now()]);$this->audit('deactivate','account',$id);
        });
    }
    public function period($period,$close=false)
    {
        $this->ctx->require('admin');
        if(!preg_match('/^[0-9]{4}-(0[1-9]|1[0-2])$/D',$period))throw new DomainException('Invalid period.');
        return $this->transaction(function()use($period,$close){
            $row=$this->q('kf_periods')->where('period',$period)->first();
            if($close){
                if(!$row||$row->closed)throw new DomainException('Period is missing or already closed.');
                if($this->q('kf_journals')->where('entry_date','like',$period.'-%')->where('status','draft')->exists())throw new DomainException('Resolve draft journals before closing the period.');
                $this->q('kf_periods')->where('id',$row->id)->update(['closed'=>true,'updated_at'=>now()]);
            }else{
                if($row)throw new DomainException('Period already exists. Closed periods cannot be reopened here.');
                DB::table('kf_periods')->insert(['company'=>$this->ctx->company,'period'=>$period,'closed'=>false,'created_at'=>now(),'updated_at'=>now()]);
            }
            $this->audit($close?'close':'open','period',null,['period'=>$period]);
        });
    }
    private function open($date)
    {
        $p=$this->q('kf_periods')->where('period',substr($date,0,7))->first();
        if(!$p||$p->closed)throw new DomainException('Accounting period is not open.');
    }
    private function ensureCutover($branch,$date)
    {
        $opening=$this->q('kf_journals')->where('branch',$branch)->where('kind','opening')->where('status','posted')->first();
        if($opening && $date<$opening->entry_date)throw new DomainException('Posting before the branch opening balance date is not allowed.');
    }
    private function account($id,$allowControl=false)
    {
        $a=$this->q('kf_accounts')->where('id',$id)->where('active',true)->where('posting',true)->first();
        if(!$a || (!$allowControl && in_array($a->role,['ar','ap'],true)))throw new DomainException('Choose an active posting account; receivables/payables control accounts require subledger transactions.');
        return $a;
    }
    private function roleAccount($role)
    {
        $a=$this->q('kf_accounts')->where('role',$role)->where('active',true)->where('posting',true)->first();
        if(!$a)throw new DomainException('Missing required account mapping: '.$role);
        return $a->id;
    }
    private function line($id,$d,$c,$memo=null){return ['account_id'=>$id,'debit'=>$d,'credit'=>$c,'memo'=>$memo];}
    private function inputLines(array $input,$opening=false)
    {
        $lines=[];
        foreach($input as $r){
            $d=Money::parse($r['debit']??'0');$c=Money::parse($r['credit']??'0');
            if(!$d&&!$c&&empty($r['account_id']))continue;
            $a=$this->account($r['account_id']??0);
            if($opening && in_array($a->type,['income','expense'],true))throw new DomainException('Opening balances must use balance-sheet accounts; carry prior earnings into equity.');
            $lines[]=$this->line($a->id,$d,$c,$r['memo']??null);
        }
        Money::balanced($lines);return $lines;
    }
    private function insertJournal($v,$lines,$kind,$status='draft',$source=null,$reversal=null)
    {
        Money::balanced($lines);
        $this->ctx->dimension($v['branch'],$v['cost_center']??null);
        $this->open($v['date']);$this->ensureCutover($v['branch'],$v['date']);
        $id=DB::table('kf_journals')->insertGetId([
            'company'=>$this->ctx->company,'branch'=>$v['branch'],'cost_center'=>$v['cost_center']??null,
            'entry_date'=>$v['date'],'reference'=>$v['reference'],'memo'=>$v['memo'],'kind'=>$kind,'status'=>$status,
            'source_key'=>$source,'reversal_of'=>$reversal,'created_by'=>$this->ctx->actor,
            'posted_by'=>$status==='posted'?$this->ctx->actor:null,'posted_at'=>$status==='posted'?now():null,'created_at'=>now(),'updated_at'=>now()]);
        foreach($lines as $line){$line['journal_id']=$id;DB::table('kf_lines')->insert($line);}
        $this->audit($status==='posted'?'post':'draft','journal',$id,['kind'=>$kind]);return $id;
    }
    public function journal($v,$opening=false)
    {
        $this->ctx->require($opening?'admin':'make');
        return $this->transaction(function()use($v,$opening){
            if($opening){
                if($this->q('kf_journals')->where('branch',$v['branch'])->exists())throw new DomainException('Opening balances must be the first journal for this branch. Use a journal adjustment thereafter.');
                if(!empty($v['cost_center']))throw new DomainException('Opening balances are branch-level, not cost-center allocations.');
            }
            return $this->insertJournal($v,$this->inputLines($v['lines'],$opening),$opening?'opening':'manual','draft',$opening?'opening:'.$v['branch']:null);
        });
    }
    public function post($id)
    {
        $this->ctx->require('post');
        return $this->transaction(function()use($id){
            $j=$this->q('kf_journals')->where('id',$id)->first();
            if(!$j||$j->status!=='draft')throw new DomainException('Journal is missing or already posted.');
            if(config('kan_finance.maker_checker',true) && (int)$j->created_by===$this->ctx->actor)throw new DomainException('A different authorized approver must post this draft.');
            $this->open($j->entry_date);$this->ensureCutover($j->branch,$j->entry_date);
            if($j->kind!=='opening' && $this->q('kf_journals')->where('branch',$j->branch)->where('kind','opening')->where('status','draft')->exists())throw new DomainException('Post or discard the opening draft before posting other journals for this branch.');
            if($j->kind==='opening' && $this->q('kf_journals')->where('branch',$j->branch)->where('id','<>',$j->id)->where('status','posted')->exists())throw new DomainException('Opening balance must precede all posted movements in its branch.');
            $lines=[];foreach(DB::table('kf_lines')->where('journal_id',$j->id)->get() as $r){
                $this->account($r->account_id,in_array($j->kind,['ar','ap'],true));$lines[]=$this->line($r->account_id,(int)$r->debit,(int)$r->credit,$r->memo);
            }
            Money::balanced($lines);
            $this->q('kf_journals')->where('id',$id)->update(['status'=>'posted','posted_by'=>$this->ctx->actor,'posted_at'=>now(),'updated_at'=>now()]);
            $this->audit('post','journal',$id,['kind'=>$j->kind]);
        });
    }
    public function discard($id)
    {
        $this->ctx->require('make');
        return $this->transaction(function()use($id){
            $j=$this->q('kf_journals')->where('id',$id)->first();
            if(!$j||$j->status!=='draft'||((int)$j->created_by!==$this->ctx->actor && !$this->ctx->can('admin')))throw new DomainException('Only the maker or administrator may discard an unposted draft.');
            $this->q('kf_documents')->where('journal_id',$id)->delete();
            DB::table('kf_lines')->where('journal_id',$id)->delete();
            $this->q('kf_journals')->where('id',$id)->delete();
            $this->audit('discard','journal',$id,['reference'=>$j->reference,'kind'=>$j->kind]);
        });
    }
    public function reverse($id,$date,$reason)
    {
        $this->ctx->require('post');
        return $this->transaction(function()use($id,$date,$reason){
            $j=$this->q('kf_journals')->where('id',$id)->first();
            if(!$j||$j->status!=='posted'||$j->kind!=='manual'||$date<$j->entry_date||$this->q('kf_journals')->where('reversal_of',$id)->exists())throw new DomainException('Only unreversed posted manual journals can be reversed, on or after their original date.');
            $lines=[];foreach(DB::table('kf_lines')->where('journal_id',$id)->get() as $r){$lines[]=$this->line($r->account_id,(int)$r->credit,(int)$r->debit,$r->memo);}
            return $this->insertJournal(['branch'=>$j->branch,'cost_center'=>$j->cost_center,'date'=>$date,'reference'=>'REV-'.$id,'memo'=>$reason],$lines,'reversal','posted','reverse:'.$id,$id);
        });
    }
    public function document($v)
    {
        $this->ctx->require('make');
        return $this->transaction(function()use($v){
            $direction=$v['direction'];$net=Money::parse($v['net']);$tax=Money::parse($v['tax']);$total=$net+$tax;$opening=!empty($v['opening_item']);
            $docDate=$opening?($v['original_date']??''):$v['date'];
            if($net<=0||$total>Money::MAX||!$docDate||$v['due_date']<$docDate)throw new DomainException('Review document amount and due date.');
            if($opening){
                $this->ctx->require('admin');
                $batch=$this->q('kf_journals')->where('branch',$v['branch'])->where('kind','opening')->where('status','posted')->first();
                if(!$batch||$batch->entry_date!==$v['date']||$docDate>$v['date']||$tax!==0)throw new DomainException('Opening subledger items must post at the branch cutover date, with original document date on or before cutover and zero tax (already recognized historically).');
            }
            if($this->q('kf_documents')->where('direction',$direction)->where('branch',$v['branch'])->where('number',$v['number'])->exists())throw new DomainException('Document number already exists for this branch.');
            $ar=$direction==='ar';
            if($opening){$account=$this->account($this->roleAccount('opening_clearing'));}
            else{$account=$this->account($v['account_id']??0);if($account->type!==($ar?'income':'expense'))throw new DomainException('Choose an income account for receivables or expense account for payables.');}
            $control=$this->roleAccount($ar?'ar':'ap');
            $lines=[$this->line($control,$ar?$total:0,$ar?0:$total),$this->line($account->id,$ar?0:$net,$ar?$net:0)];
            if($tax)$lines[]=$this->line($this->roleAccount($ar?'output_tax':'input_tax'),$ar?0:$tax,$ar?$tax:0);
            $v['reference']=$v['number'];$v['memo']=($ar?'Customer invoice: ':'Vendor bill: ').$v['party'];
            $source='doc:'.$direction.':'.hash('sha256',$v['branch'].'|'.$v['number']);
            $jid=$this->insertJournal($v,$lines,$direction,'draft',$source);
            $id=DB::table('kf_documents')->insertGetId(['company'=>$this->ctx->company,'branch'=>$v['branch'],'cost_center'=>$v['cost_center']??null,'direction'=>$direction,'number'=>$v['number'],'party'=>$v['party'],'external_ref'=>$v['external_ref']??null,'document_date'=>$docDate,'due_date'=>$v['due_date'],'opening_item'=>$opening,'amount'=>$total,'tax'=>$tax,'journal_id'=>$jid,'created_at'=>now(),'updated_at'=>now()]);
            $this->audit('create','document',$id,['journal_id'=>$jid]);return $id;
        });
    }
    public function settle($v)
    {
        $this->ctx->require('post');
        return $this->transaction(function()use($v){
            $doc=$this->q('kf_documents')->where('id',$v['document_id'])->first();
            if(!$doc||$v['date']<$doc->document_date)throw new DomainException('Invalid document or payment date.');
            $journal=$this->q('kf_journals')->where('id',$doc->journal_id)->first();
            if(!$journal||$journal->status!=='posted'||$v['date']<$journal->entry_date)throw new DomainException('Post the document before settlement; settlement date cannot precede its posting date.');
            $paid=(int)$this->q('kf_settlements')->where('document_id',$doc->id)->sum('amount');
            $amount=Money::parse($v['amount']);
            if(!$amount||$amount>((int)$doc->amount-$paid))throw new DomainException('Settlement must be positive and cannot exceed the unpaid balance.');
            if($this->q('kf_settlements')->where('document_id',$doc->id)->where('reference',$v['reference'])->exists())throw new DomainException('Settlement reference already exists.');
            $bank=$this->account($v['bank_account_id']);
            if($bank->type!=='asset'||$bank->classification!=='cash')throw new DomainException('Choose a cash or bank account.');
            $ar=$doc->direction==='ar';$control=$this->roleAccount($ar?'ar':'ap');
            $lines=[$this->line($bank->id,$ar?$amount:0,$ar?0:$amount),$this->line($control,$ar?0:$amount,$ar?$amount:0)];
            $jid=$this->insertJournal(['branch'=>$doc->branch,'cost_center'=>$doc->cost_center,'date'=>$v['date'],'reference'=>$v['reference'],'memo'=>($ar?'Receipt: ':'Payment: ').$doc->number],$lines,'settlement','posted','settle:'.hash('sha256',$doc->id.'|'.$v['reference']));
            $id=DB::table('kf_settlements')->insertGetId(['company'=>$this->ctx->company,'document_id'=>$doc->id,'journal_id'=>$jid,'payment_date'=>$v['date'],'amount'=>$amount,'reference'=>$v['reference'],'created_at'=>now(),'updated_at'=>now()]);
            $this->audit('settle','document',$doc->id,['settlement_id'=>$id,'amount'=>$amount]);
        });
    }
}
