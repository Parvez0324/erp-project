<?php
namespace App\Http\Controllers;
use App\Kan\Expenses\{Access,Extractor,ReceiptParser,Listing,Fx};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Modules\Account\Entities\ChartAccount;
use Modules\Inventory\Entities\Expense;
use Modules\Inventory\Repositories\ExpenseRepositoryInterface;
class KanExpensesController extends Controller {
    private function receipts(int $scope){return DB::table('kan_expense_receipts')->where('showroom_id',$scope);}
    private function receipt(int $scope,int $id,bool $lock=false){$q=$this->receipts($scope)->where('id',$id);if($lock)$q->lockForUpdate();$r=$q->first();abort_unless($r,404);return $r;}
    private function currency():string {
        $c=strtoupper((string)config('kan_expenses.currency'));
        abort_unless(in_array($c,Fx::currencies(),true),503,'Configure the native currency.');
        abort_if(DB::table('kan_expense_receipts')->whereNotNull('base_currency')->where('base_currency','<>',$c)->exists(),503,'Base currency differs from saved expense records. Do not change the company base currency after recording transactions.');
        abort_if(DB::table('kan_expense_fx_rates')->where('base_currency','<>',$c)->exists(),503,'Base currency differs from existing exchange-rate master.');
        return $c;
    }
    private function expenseAccounts(){return ChartAccount::where('type','3')->where('status',1)->where('is_group',0);}
    private function paymentAccounts(){return ChartAccount::whereIn('configuration_group_id',[1,2])->where('status',1)->where('is_group',0);}
    private function fail(string $message){throw ValidationException::withMessages(['expense'=>$message]);}
    public function index(Request $request){
        $scope=Access::scope();$currency=$this->currency();$p=Listing::params($request);$k=Listing::kpis($scope,$p,$currency);
        $currencies=Fx::currencies();$canWrite=Access::canWrite($scope);$accounts=$this->expenseAccounts()->orderBy('name')->get(['id','name']);
        $inbox=$this->receipts($scope)->whereIn('state',['processing','review']);
        $inboxCount=(clone $inbox)->count();$rows=null;$receipts=null;
        if($p['tab']==='inbox'){$receipts=$inbox->orderByDesc('id')->paginate((int)$p['per_page'])->appends($request->query());}
        else $rows=Listing::query($scope,$p,$currency)->orderByDesc('expense_date')->orderByDesc('expense_id')->orderByDesc('receipt_id')->paginate((int)$p['per_page'])->appends($request->query());
        $ai= (bool)config('kan_expenses.ai_enabled') && (bool)config('kan_expenses.ai_key');
        return view('kan_expenses.index',compact('currency','p','k','canWrite','accounts','inboxCount','rows','receipts','ai','scope','currencies'));
    }
    public function export(Request $request){
        $scope=Access::scope();$p=Listing::params($request);$currency=$this->currency();abort_if($p['tab']==='inbox',422);
        $q=Listing::query($scope,$p,$currency)->orderByDesc('expense_date')->orderByDesc('expense_id')->limit(10000);
        return response()->streamDownload(function()use($q){
            $fp=fopen('php://output','w');fwrite($fp,"\xEF\xBB\xBF");fputcsv($fp,['Date','Expense account','Reference','Vendor','Paid through','Payment status','Document currency','Document amount','Bill FX rate','Bill FX date','Base currency','Base amount','Payment FX rate','Payment FX date']);
            foreach($q->cursor() as $r){$fields=[$r->expense_date,$r->account_name,$r->reference,$r->vendor,$r->paid_through,$r->payment_status,$r->document_currency,$r->document_amount,$r->bill_fx_rate,$r->bill_fx_date,$r->currency,$r->amount,$r->payment_fx_rate,$r->payment_fx_date];
                fputcsv($fp,array_map(function($s){$s=(string)$s;return preg_match('/^[\s]*[=+@\-]/u',$s)?"'".$s:$s;},$fields));}
            fclose($fp);
        },'expenses.csv',['Content-Type'=>'text/csv; charset=UTF-8']);
    }
    public function manual(){
        $scope=Access::scope(true);$id=$this->receipts($scope)->insertGetId(['showroom_id'=>$scope,'created_by'=>auth()->id(),'state'=>'review','source'=>'manual','currency'=>$this->currency(),'created_at'=>now(),'updated_at'=>now()]);
        return redirect()->route('kan.expenses.review',$id);
    }
    public function upload(Request $request,Extractor $extractor){
        $scope=Access::scope(true);
        $request->validate(['bill'=>'required|file|mimes:pdf,jpg,jpeg,png|max:8192','cloud'=>'nullable|boolean']);
        $file=$request->file('bill');$mime=$file->getMimeType();$map=['application/pdf'=>'pdf','image/jpeg'=>'jpg','image/png'=>'png'];
        if(!isset($map[$mime]))$this->fail('Upload a valid PDF, JPEG or PNG.');
        if($mime!=='application/pdf'){
            $size=@getimagesize($file->getRealPath());if(!$size||$size[0]*$size[1]>25000000)$this->fail('Image exceeds the 25 megapixel safety limit.');
        }elseif(file_get_contents($file->getRealPath(),false,null,0,5)!=='%PDF-')$this->fail('Invalid PDF signature.');
        $sha=hash_file('sha256',$file->getRealPath());$existing=$this->receipts($scope)->where('file_hash',$sha)->first();
        if($existing)return redirect()->route('kan.expenses.review',$existing->id)->with('notice','This exact file already exists. Review the original record.');
        $name=mb_substr(basename(str_replace('\\','/',$file->getClientOriginalName())),0,170);
        $dir=storage_path('app/kan-expenses/files/'.$scope);if(!is_dir($dir)&&!mkdir($dir,0700,true)&&!is_dir($dir))$this->fail('Private receipt directory cannot be created.');
        $key=bin2hex(random_bytes(20)).'.'.$map[$mime];$path=$dir.DIRECTORY_SEPARATOR.$key;$file->move($dir,$key);
        try{
            $id=DB::table('kan_expense_receipts')->insertGetId(['showroom_id'=>$scope,'created_by'=>auth()->id(),'filename'=>$name,'mime'=>$mime,'path'=>$key,'file_hash'=>$sha,'state'=>'processing','source'=>'manual','created_at'=>now(),'updated_at'=>now()]);
        }catch(\Throwable $e){@unlink($path);$existing=$this->receipts($scope)->where('file_hash',$sha)->first();if($existing)return redirect()->route('kan.expenses.review',$existing->id)->with('notice','Duplicate file already exists.');throw $e;}
        // No accounting action here. Persist a recoverable inbox row before extraction.
        try{$result=$extractor->extract($path,$mime,$request->boolean('cloud'));}catch(\Throwable $e){$result=['fields'=>ReceiptParser::blank(),'warnings'=>['Extraction could not finish. Enter details manually.'],'source'=>'manual'];}
        $this->receipts($scope)->where('id',$id)->where('state','processing')->update(['state'=>'review','source'=>$result['source'],'extracted'=>json_encode($result['fields'],JSON_INVALID_UTF8_SUBSTITUTE),'warnings'=>json_encode($result['warnings'],JSON_INVALID_UTF8_SUBSTITUTE),'updated_at'=>now()]);
        return redirect()->route('kan.expenses.review',$id)->with('notice','Receipt received. Verify extracted fields before recording.');
    }
    public function review(int $id){
        $scope=Access::scope();$receipt=$this->receipt($scope,$id);$canWrite=Access::canWrite($scope);
        $fields=ReceiptParser::blank();$fields=array_merge($fields,json_decode($receipt->extracted??'{}',true)?:[]);
        foreach(array_keys($fields) as $key)if(isset($receipt->$key))$fields[$key]=$receipt->$key;
        $warnings=json_decode($receipt->warnings??'[]',true)?:[];
        $accounts=$this->expenseAccounts()->orderBy('name')->get(['id','name']);$payments=$this->paymentAccounts()->orderBy('name')->get(['id','name','configuration_group_id']);
        $suggested=null;if($fields['category']){foreach($accounts as $a)if(strcasecmp(trim($a->name),trim($fields['category']))===0){$suggested=$a->id;break;}}
        // Reuse an exact, previously reviewed vendor mapping only if it is unambiguous in this showroom.
        if(!$suggested&&$fields['vendor']){
            $ids=$this->receipts($scope)->whereIn('state',['unpaid','recorded'])->where('vendor',$fields['vendor'])->whereNotNull('account_id')->distinct()->pluck('account_id');
            if($ids->count()===1&&$accounts->contains('id',$ids[0]))$suggested=$ids[0];
        }
        $currency=$this->currency();$currencies=Fx::currencies();
        $nativeExpense=$receipt->expense_id?Expense::where('showroom_id',$scope)->whereKey($receipt->expense_id)->with('voucher')->first():null;
        return view('kan_expenses.review',compact('receipt','canWrite','fields','warnings','accounts','payments','suggested','currency','nativeExpense','currencies'));
    }
    public function download(int $id){
        $scope=Access::scope();$r=$this->receipt($scope,$id);
        abort_unless($r->path && preg_match('/^[a-f0-9]{40}\.(pdf|jpg|png)$/D',$r->path),404);
        $path=storage_path('app/kan-expenses/files/'.$scope.'/'.$r->path);abort_unless(is_file($path),404);
        return response()->download($path,'receipt-'.$id.'.'.pathinfo($path,PATHINFO_EXTENSION),['Content-Type'=>$r->mime,'X-Content-Type-Options'=>'nosniff','Cache-Control'=>'private, no-store']);
    }
    public function save(Request $request,int $id,ExpenseRepositoryInterface $repo){
        $scope=Access::scope(true);$currency=$this->currency();
        $v=$request->validate([
            'intent'=>'required|in:track,paid','vendor'=>'required|string|max:180','reference'=>'required|string|max:100',
            'bill_date'=>'required|date_format:Y-m-d|before_or_equal:today','due_date'=>'nullable|date_format:Y-m-d|after_or_equal:bill_date',
            'tax_id'=>'nullable|string|max:30','currency'=>['required',Rule::in(Fx::currencies())],
            'bill_fx_rate'=>'nullable|string|max:17','bill_fx_date'=>'nullable|date_format:Y-m-d','bill_fx_source'=>'nullable|string|max:160',
            'payment_fx_rate'=>'nullable|string|max:17','payment_fx_date'=>'nullable|date_format:Y-m-d','payment_fx_source'=>'nullable|string|max:160',
            'base_account_confirm'=>'required_if:intent,paid|nullable|in:1',
            'net'=>'nullable|regex:/^\d{1,12}(\.\d{1,2})?$/D','tax'=>'nullable|regex:/^\d{1,12}(\.\d{1,2})?$/D','amount'=>'required|regex:/^\d{1,12}(\.\d{1,2})?$/D',
            'account_id'=>'required|integer|min:1','description'=>'nullable|string|max:160','billable'=>'nullable|boolean','confirm'=>'accepted',
            'payment_account_id'=>'required_if:intent,paid|nullable|integer|min:1','payment_date'=>'required_if:intent,paid|nullable|date_format:Y-m-d|before_or_equal:today',
            'payment_reference'=>'nullable|string|max:100'
        ]);
        if(ReceiptParser::minor($v['amount'])<=0)$this->fail('Total must be greater than zero.');
        if(($v['net']??null)!==null&&($v['tax']??null)!==null&&ReceiptParser::minor($v['net'])+ReceiptParser::minor($v['tax'])!==ReceiptParser::minor($v['amount']))$this->fail('Subtotal plus tax must equal total. Revise values or leave subtotal/tax blank where discount or charges prevent a direct match.');
        try {
            $billFx=Fx::snapshot($v['currency'],$currency,$v['amount'],$v['bill_fx_rate']??null,$v['bill_fx_date']??null,$v['bill_fx_source']??null,$v['bill_date']);
            $paymentFx=$v['intent']==='paid'?Fx::snapshot($v['currency'],$currency,$v['amount'],$v['payment_fx_rate']??null,$v['payment_fx_date']??null,$v['payment_fx_source']??null,$v['payment_date']):null;
        }catch(\InvalidArgumentException $e){$this->fail($e->getMessage());}
        $account=$this->expenseAccounts()->whereKey($v['account_id'])->first();if(!$account)$this->fail('Choose an active expense ledger account.');
        $key=hash('sha256',mb_strtolower(preg_replace('/\s+/u',' ',trim($v['vendor']))).'|'.mb_strtolower(trim($v['reference'])));
        try{
            DB::transaction(function()use($scope,$id,$v,$repo,$key,$account,$currency,$billFx,$paymentFx){
                $r=$this->receipt($scope,$id,true);
                if(!in_array($r->state,['review','unpaid','processing'],true)||$r->expense_id)$this->fail('This receipt is already recorded or discarded.');
                if($r->state==='unpaid'&&$r->base_currency!==$currency)$this->fail('Stored bill base currency differs from company base currency.');
                if($r->state==='unpaid'&&$v['intent']==='paid'&&($r->currency!==$v['currency']||ReceiptParser::money((string)$r->amount)!==ReceiptParser::money($v['amount'])||$r->bill_date!==$v['bill_date']||Fx::rate((string)$r->bill_fx_rate)!==$billFx['rate']||$r->bill_fx_date!==$billFx['date']||$r->bill_fx_source!==$billFx['source'])){
                    $this->fail('The original tracked bill valuation changed. Save the corrected unpaid bill first; then record its actual settlement separately.');
                }
                if($r->state==='processing'&&now()->diffInMinutes($r->updated_at)<3)$this->fail('Extraction is still running. Wait or reopen after three minutes.');
                if($this->receipts($scope)->where('bill_key',$key)->where('id','<>',$id)->exists())$this->fail('A reviewed receipt with this vendor and reference already exists.');
                $data=['vendor'=>$v['vendor'],'reference'=>$v['reference'],'bill_date'=>$v['bill_date'],'due_date'=>$v['due_date']??null,'tax_id'=>$v['tax_id']??null,'currency'=>$v['currency'],'net'=>$v['net']??null,'tax'=>$v['tax']??null,'amount'=>$v['amount'],'account_id'=>$account->id,'description'=>$v['description']??null,'billable'=>!empty($v['billable']),'bill_key'=>$key,'reviewed_by'=>auth()->id(),'reviewed_at'=>now(),'updated_at'=>now(),
                    'base_currency'=>$currency,'bill_fx_rate'=>$billFx['rate'],'bill_fx_date'=>$billFx['date'],'bill_fx_source'=>$billFx['source'],'base_amount'=>$billFx['amount']];
                if($v['intent']==='track'){
                    if(empty($v['due_date']))$this->fail('Enter a verified due date for an unpaid bill.');
                    $data['state']='unpaid';
                }else{
                    // The approval hook in the installed ExpenseRepository is mandatory when central workflows exist.
                    if(Schema::hasTable('kan_workflow_policies')){
                        $ref=new \ReflectionClass($repo);$code=file_get_contents($ref->getFileName());
                        if(strpos($code,'KAN_WORKFLOW_EXPENSE_SUBMIT')===false)$this->fail('Installed expense repository lacks the central approval hook. Update Approval Workflows before recording.');
                        if(DB::table('kan_workflow_policies')->where('module','expenses')->value('enabled')){
                            $profile=\App\Kan\EInvoice\Profiles::get('showroom:'.$scope);
                            $approvalCurrency=$profile['currency']??config('kan_workflow.native_currency');
                            if($approvalCurrency!==$currency)$this->fail('Expense approval currency must equal the ERP base currency. Verify the showroom issuing profile or KAN_WORKFLOW_NATIVE_CURRENCY before posting.');
                        }
                    }
                    $pay=$this->paymentAccounts()->whereKey($v['payment_account_id'])->first();if(!$pay)$this->fail('Choose an active cash or bank ledger account.');
                    if((string)$pay->id===(string)$account->id)$this->fail('Expense and payment accounts must differ.');
                    if($v['payment_date']<$v['bill_date'])$this->fail('Payment date cannot precede bill date.');
                    $amount=$paymentFx['amount'];
                    $narration=mb_substr('FX '.$v['currency'].' '.ReceiptParser::money($v['amount']).' x '.$paymentFx['rate'].' = '.$currency.' '.$amount.' as of '.$paymentFx['date'].' | '.$v['reference'].' | '.$v['vendor'].' | Pay ref: '.($v['payment_reference']??''),0,250);
                    // Force initial pending voucher; existing approval/posting procedure controls accounting.
                    $voucher=$repo->create(['voucher_type'=>(int)$pay->configuration_group_id===1?'CV':'BV','amount'=>$amount,'date'=>$v['payment_date'],'account_type'=>'credit','payment_type'=>'contra_voucher','account_id'=>$pay->id,'main_amount'=>$amount,'narration'=>$narration,'sub_account_id'=>[$account->id],'sub_amount'=>[$amount],'sub_narration'=>[mb_substr($v['description']??$v['reference'],0,160)],'cheque_no'=>$v['payment_reference']??null,'cheque_date'=>null,'bank_name'=>null,'bank_branch'=>null,'is_approve'=>0]);
                    $expense=Expense::where('voucher_id',$voucher->id)->where('showroom_id',$scope)->firstOrFail();
                    $data['expense_id']=$expense->id;$data['state']='recorded';$data['payment_fx_rate']=$paymentFx['rate'];$data['payment_fx_date']=$paymentFx['date'];$data['payment_fx_source']=$paymentFx['source'];$data['payment_base_amount']=$paymentFx['amount'];$data['payment_date']=$v['payment_date'];
                }
                $this->receipts($scope)->where('id',$id)->update($data);
            });
        }catch(\Illuminate\Database\QueryException $e){if((string)$e->getCode()==='23000')$this->fail('Duplicate or conflicting record. No expense was committed.');throw $e;}
        return redirect()->route('kan.expenses.index')->with('notice',$v['intent']==='track'?'Reviewed unpaid bill tracked. No ledger liability or payment was posted.':'Expense voucher created pending approval/posting. No bank transaction was initiated.');
    }
    public function rates(){
        $scope=Access::scope();$currency=$this->currency();$currencies=Fx::currencies();$admin=Access::admin();
        $rates=DB::table('kan_expense_fx_rates')->where('showroom_id',$scope)->where('base_currency',$currency)->orderByDesc('rate_date')->orderByDesc('id')->paginate(25);
        return view('kan_expenses.rates',compact('scope','currency','currencies','admin','rates'));
    }
    public function saveRate(Request $request){
        $scope=Access::scope(true);abort_unless(Access::admin(),403);$base=$this->currency();
        $v=$request->validate(['currency'=>['required',Rule::in(Fx::currencies())],'rate'=>'required|string|max:17','rate_date'=>'required|date_format:Y-m-d|before_or_equal:today','source'=>'required|string|max:160','verified'=>'accepted']);
        if($v['currency']===$base)$this->fail('Base currency always has an exchange rate of one.');
        try{$rate=Fx::rate($v['rate']);}catch(\InvalidArgumentException $e){$this->fail($e->getMessage());}
        DB::table('kan_expense_fx_rates')->insert(['showroom_id'=>$scope,'base_currency'=>$base,'currency'=>$v['currency'],'rate_date'=>$v['rate_date'],'rate'=>$rate,'source'=>$v['source'],'created_by'=>auth()->id(),'created_at'=>now(),'updated_at'=>now()]);
        return redirect()->route('kan.expenses.rates')->with('notice','Exchange-rate entry saved. Existing document snapshots are unchanged.');
    }
    public function rateQuote(Request $request){
        $scope=Access::scope();$base=$this->currency();
        $v=$request->validate(['currency'=>['required',Rule::in(Fx::currencies())],'date'=>'required|date_format:Y-m-d|before_or_equal:today']);
        if($v['currency']===$base)return response()->json(['rate'=>'1.00000000','date'=>$v['date'],'source'=>'Base currency (parity)'])->header('Cache-Control','private, no-store');
        $row=DB::table('kan_expense_fx_rates')->where('showroom_id',$scope)->where('base_currency',$base)->where('currency',$v['currency'])->where('rate_date',$v['date'])->latest('id')->first(['rate','rate_date','source']);
        return response()->json($row?['rate'=>(string)$row->rate,'date'=>$row->rate_date,'source'=>$row->source]:['rate'=>null])->header('Cache-Control','private, no-store');
    }
    public function discard(int $id){
        $scope=Access::scope(true);
        DB::transaction(function()use($scope,$id){$r=$this->receipt($scope,$id,true);abort_unless(in_array($r->state,['review','processing'],true)&&!$r->expense_id,409,'Only unrecorded inbox drafts can be discarded.');$this->receipts($scope)->where('id',$id)->update(['state'=>'discarded','updated_at'=>now()]);});
        return redirect()->route('kan.expenses.index',['tab'=>'inbox'])->with('notice','Draft discarded. Original retained for duplicate detection and audit.');
    }
}
