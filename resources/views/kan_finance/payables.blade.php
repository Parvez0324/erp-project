@php
$ap=$data['ap'];$s=$ap['s'];
$fmt=function($n)use($money){$x=$money($n);return substr($x,-3)==='.00'?substr($x,0,-3):$x;};
$compact=function($n)use($fmt,$currency){if($currency==='INR'&&abs($n)>=1000000000)return '₹ '.number_format($n/1000000000,2).' Cr';if($currency==='INR'&&abs($n)>=10000000)return '₹ '.number_format($n/10000000,2).' L';return $fmt($n);};
$kp=[['period_total','Total Payables','layers','blue',false],['outstanding','Outstanding Payable','file-earmark-text','red',true],['overdue','Overdue Payable','exclamation-triangle','amber',true],['next','Due in Next 30 Days','calendar-check','green',true]];
$colors=['#0873f2','#0dc175','#ffb719','#f68c23','#f24855'];$angle=0;$stops=[];
foreach(array_values($s['aging']) as $i=>$amount){if($amount<=0||$s['outstanding']<=0)continue;$next=$angle+100*$amount/$s['outstanding'];$stops[]=$colors[$i].' '.$angle.'% '.$next.'%';$angle=$next;}
$ring=$stops?'conic-gradient('.implode(',',$stops).')':'#e6edf7';
$topMax=max(1,$ap['top']?max($ap['top']):0);
@endphp
<div class="kfa-content" data-kfa-currency="{{ $currency }}">
 @include('kan_finance.payables_editor')
 @if($ap['tab']==='overview')
 <div class="kfa-kpis">
  @foreach($kp as $k)
   @php $key=$k[0];$prev=$ap['prior'][$key];$change=$prev===null||(float)$prev===0.0?null:round(100*($s[$key]-$prev)/abs($prev),1);$tone=$change===null||$change==0?'neutral':((($change>0)!==$k[4])?'good':'bad');$trend=array_column($ap['months'],$key); @endphp
   <article class="kfa-card kfa-kpi"><div class="kfa-icon {{ $k[3] }}"><i class="bi bi-{{ $k[2] }}" aria-hidden="true"></i></div><div class="kfa-kpi-data"><h2>{{ $k[1] }}</h2><strong title="{{ $money($s[$key]) }}">{{ $fmt($s[$key]) }}</strong><div class="kfa-comparison"><span class="{{ $tone }}">{{ $change===null?'No prior baseline':(($change>0?'↑ +':($change<0?'↓ ':'')).number_format($change,1).'%') }}</span>@if($change!==null)<small>vs. previous period</small>@endif</div></div><canvas class="kfa-spark" data-kfa-spark="{{ json_encode($trend) }}" data-color="{{ ['blue'=>'#0968e9','red'=>'#e83e50','amber'=>'#f09a12','green'=>'#13ab67'][$k[3]] }}" aria-hidden="true"></canvas></article>
  @endforeach
 </div>
 <div class="kfa-charts">
  @include('kan_finance.payables_aging')
  <section class="kfa-card kfa-trend"><h2>Payables Trend (Last 6 Months)</h2><div class="kfa-legend"><span><i class="bar"></i>Payables</span><span><i class="line"></i>Outstanding</span></div><div class="kfa-plot"><canvas data-kfa-chart="{{ json_encode($ap['months']) }}" role="img" aria-label="Monthly posted payables and outstanding as of each month end. Exact values below."></canvas></div><details class="kfa-values"><summary>Monthly values</summary><div class="kfa-scroll"><table><thead><tr><th>Month</th><th>Payables</th><th>Outstanding</th></tr></thead><tbody>@foreach($ap['months'] as $m)<tr><td>{{ $m['label'] }}</td><td>{{ $fmt($m['period_total']) }}</td><td>{{ $fmt($m['outstanding']) }}</td></tr>@endforeach</tbody></table></div></details></section>
  <section class="kfa-card kfa-top-vendors"><h2>Top Vendors by Outstanding</h2><div class="kfa-vendor-bars">@forelse($ap['top'] as $name=>$amount)<div><a title="{{ $name }}" href="{{ $url('payables',['ap_tab'=>'bills','vendor'=>$name]) }}">{{ $name }}</a><div class="kfa-vendor-track"><span style="width:{{ $amount/$topMax*100 }}%;opacity:{{ max(.45,1-$loop->index*.14) }}"></span></div><strong>{{ $fmt($amount) }}</strong></div>@empty<p class="kfa-note">No outstanding posted vendor bills.</p>@endforelse</div></section>
 </div>
 @elseif($ap['tab']==='aging')
 <div class="kfa-aging-only">@include('kan_finance.payables_aging')</div>
 @endif

 @if($ap['tab']!=='reports') @include('kan_finance.payables_filters') @endif
 @if(in_array($ap['tab'],['overview','bills','aging'],true))
 @include('kan_finance.payables_table')
 @elseif($ap['tab']==='payments')
 <section class="kfa-card kfa-register"><div class="kfa-register-title"><h2>Posted vendor payments</h2><span>{{ $ap['payments']->total() }} payments</span></div><div class="kfa-scroll"><table class="kfa-table"><thead><tr><th>Payment date</th><th>Reference</th><th>Vendor</th><th>Bill No.</th><th class="num">Amount ({{ $currency }})</th><th>Journal</th></tr></thead><tbody>
 @forelse($ap['payments'] as $row)<tr><td>{{ \Carbon\Carbon::parse($row->payment_date)->format('d M Y') }}</td><td>{{ $row->reference }}</td><td>{{ $row->party }}</td><td>{{ $row->number }}</td><td class="num">{{ $fmt($row->amount) }}</td><td><a class="kfa-link" href="{{ $url('journals',['selected'=>$row->journal_id]) }}">View journal</a></td></tr>@empty<tr><td colspan="6" class="kfa-empty">No posted payments in the selected period.</td></tr>@endforelse
 </tbody></table></div><div class="kfa-page-footer"><span>Showing {{ $ap['payments']->firstItem()??0 }}–{{ $ap['payments']->lastItem()??0 }} of {{ $ap['payments']->total() }}</span>{{ $ap['payments']->links() }}</div></section>
 @elseif($ap['tab']==='vendors')
 <section class="kfa-card kfa-register"><div class="kfa-register-title"><h2>Vendor balances as of {{ $f['to'] }}</h2><span>Posted documents</span></div><div class="kfa-scroll"><table class="kfa-table"><thead><tr><th>Vendor</th><th>Posted bills</th><th class="num">Bill amount</th><th class="num">Paid</th><th class="num">Outstanding</th><th>Actions</th></tr></thead><tbody>
 @forelse($ap['vendorRows'] as $v)<tr><td>{{ $v['name'] }}</td><td>{{ $v['count'] }}</td><td class="num">{{ $fmt($v['amount']) }}</td><td class="num">{{ $fmt($v['paid']) }}</td><td class="num">{{ $fmt($v['outstanding']) }}</td><td><a class="kfa-link" href="{{ $url('payables',['ap_tab'=>'bills','vendor'=>$v['name']]) }}">View bills</a></td></tr>@empty<tr><td colspan="6" class="kfa-empty">No posted vendors match the filters.</td></tr>@endforelse
 </tbody></table></div><div class="kfa-page-footer"><span>Showing {{ $ap['vendorRows']->firstItem()??0 }}–{{ $ap['vendorRows']->lastItem()??0 }} of {{ $ap['vendorRows']->total() }}</span>{{ $ap['vendorRows']->links() }}</div></section>
 @else
 <section class="kfa-card kfa-report-list"><h2>Accounts Payable Reports</h2>@foreach(['ap-aging'=>['Payables aging','Open supplier bills by contractual due date'],'reconciliation'=>['Control account reconciliation','Compare subledger and general ledger balances'],'cash'=>['Cash movement summary','Posted cash and bank movements']] as $key=>$report)<div><div><strong>{{ $report[0] }}</strong><p>{{ $report[1] }}</p></div><a class="kfa-button" href="{{ $url('reports',['report'=>$key]) }}">Open report</a><a class="kfa-button" href="{{ $exp($key) }}"><i class="bi bi-download"></i> CSV</a></div>@endforeach</section>
 @endif
 <footer class="kfa-foot"><span>Company: {{ $ctx->settings['name']??$ctx->company }} · {{ $currency }} · {{ $f['branch']!==''?($ctx->branches()[$f['branch']]??$f['branch']):'All branches' }} · {{ $f['center']!==''?($ctx->centers()[$f['center']]??$f['center']):'All cost centers' }}</span><span>Posted KPI totals for date/branch/cost-center scope; table filters affect the register only.</span></footer>
</div>
