@php
$d=$data['dashboard'];$p=$d['profit'];$prev=$d['previous'];
$compactMoney=function($amount)use($money){$formatted=$money($amount);return substr($formatted,-3)==='.00'?substr($formatted,0,-3):$formatted;};
$donutMoney=function($amount)use($currency,$compactMoney){if($currency==='INR'&&abs($amount)>=1000000000)return '₹ '.number_format($amount/1000000000,2).' Cr';if($currency==='INR'&&abs($amount)>=10000000)return '₹ '.number_format($amount/10000000,2).' L';return $compactMoney($amount);};
$delta=function($current,$previous){return (float)$previous===0.0?null:round(100*($current-$previous)/abs($previous),1);};
$deltaClass=function($change,$lowerIsBetter=false){if($change===null||$change==0)return 'neutral';return (($change>0)!==$lowerIsBetter)?'good':'bad';};
$deltaLabel=function($change){return $change===null?'No prior baseline':($change>0?'↑ +':($change<0?'↓ ':'')).number_format($change,1).'%';};
$metrics=[['revenue','Total Revenue','database','blue',false],['expense','Total Expenses','wallet2','green',true],['operating','Operating Profit','bar-chart-line','purple',false],['net','Net Profit','bullseye','amber',false]];
$colors=['#0871ec','#0dbb73','#ffae18','#8b42ec','#79b3f2','#bec8d7'];
$agingColors=['#0868ef','#16bf76','#f5b625','#f88b34','#f14b56'];
$ratioIcons=['bar-chart-line','layers','arrow-repeat','calculator','bank'];
$ratioIndex=0;
$categories=$d['expense_categories'];$categoryTotal=$p['expense'];$canShare=!$d['expense_has_credit']&&$categoryTotal>0;
$stops=[];$angle=0;
if($canShare){foreach($categories as $i=>$cat){$next=$angle+100*$cat['amount']/$categoryTotal;$stops[]=$colors[$i].' '.$angle.'% '.$next.'%';$angle=$next;}}
$gradient=$stops?'conic-gradient('.implode(',',$stops).')':'#e5eaf3';
$chartMonths=[];foreach($d['months'] as $m){$chartMonths[]=['label'=>$m['label'],'revenue'=>$m['profit']['revenue'],'expense'=>$m['profit']['expense'],'net'=>$m['profit']['net'],'in'=>$m['cash']['in'],'out'=>$m['cash']['out'],'flow'=>$m['cash']['in']-$m['cash']['out']];}
$periodLabel=\Carbon\Carbon::parse($f['from'])->format('d M Y').' – '.\Carbon\Carbon::parse($f['to'])->format('d M Y');
@endphp
<div class="kfd-dashboard" data-kfd-currency="{{ $currency }}">
 <div class="kfd-kpis">
 @foreach($metrics as $metric)
  @php $key=$metric[0];$change=$delta($p[$key],$prev[$key]);$tone=$deltaClass($change,$metric[4]);$trend=array_map(function($m)use($key){return $m['profit'][$key];},$d['months']); @endphp
  <article class="kfd-card kfd-kpi">
   <div class="kfd-icon {{ $metric[3] }}"><i class="bi bi-{{ $metric[2] }}" aria-hidden="true"></i></div>
   <div class="kfd-kpi-data"><h2>{{ $metric[1] }}</h2><strong title="{{ $money($p[$key]) }}">{{ $compactMoney($p[$key]) }}</strong><div class="kfd-comparison"><span class="{{ $tone }}">{{ $deltaLabel($change) }}</span>@if($change!==null)<small>vs. previous period</small>@endif</div></div>
   <canvas class="kfd-spark" data-kfd-spark="{{ json_encode($trend) }}" data-color="{{ ['blue'=>'#11aa70','green'=>'#e94c59','purple'=>'#8738e8','amber'=>'#ee9412'][$metric[3]] }}" aria-hidden="true"></canvas>
  </article>
 @endforeach
 </div>
 <div class="kfd-top">
  <section class="kfd-card kfd-trend-card">
   <h2>Revenue vs Expenses Trend</h2>
   <div class="kfd-legend"><span><i class="legend-blue"></i>Revenue</span><span><i class="legend-light"></i>Expenses</span><span><i class="legend-line"></i>Net Profit</span></div>
   <div class="kfd-plot"><canvas data-kfd-chart="profit" data-kfd-months="{{ json_encode($chartMonths) }}" role="img" aria-label="Revenue, expenses and net profit, last six months. Exact values in the data table below."></canvas></div>
   <details class="kfd-chart-data"><summary>Monthly values</summary><div class="kfd-table-scroll"><table><thead><tr><th>Month</th><th>Revenue</th><th>Expenses</th><th>Net profit</th></tr></thead><tbody>@foreach($chartMonths as $m)<tr><td>{{ $m['label'] }}</td><td>{{ $compactMoney($m['revenue']) }}</td><td>{{ $compactMoney($m['expense']) }}</td><td>{{ $compactMoney($m['net']) }}</td></tr>@endforeach</tbody></table></div></details>
  </section>
  <section class="kfd-card kfd-expense">
   <h2>Expenses by Category</h2>
   <div class="kfd-expense-body">
    <div class="kfd-donut" style="background:{{ $gradient }}" role="img" aria-label="Expense account composition"><div><strong title="{{ $money($categoryTotal) }}">{{ $donutMoney($categoryTotal) }}</strong><small>Total Expenses</small></div></div>
    <div class="kfd-expense-list">
    @forelse($categories as $index=>$cat)
     <div title="{{ $cat['label'] }}: {{ $money($cat['amount']) }}"><span><i class="kfd-dot" style="background:{{ $colors[$index] }}"></i>{{ $cat['label'] }}</span><b>{{ $canShare?number_format(100*$cat['amount']/$categoryTotal,1).'%':$compactMoney($cat['amount']) }}</b></div>
    @empty
     <div class="kfd-empty-text">No expense activity in this period.</div>
    @endforelse
    </div>
   </div>
   @if($d['expense_has_credit'])<p class="kfd-note">Shares unavailable: one or more expense accounts have a net credit.</p>@endif
  </section>
  <section class="kfd-card kfd-ratios">
   <h2>Key Financial Ratios</h2>
   @foreach($d['ratios'] as $label=>$value)
    @php $percent=strpos($label,'%')!==false;$old=$d['previous_ratios'][$label]??null;$diff=$value!==null&&$old!==null?$value-$old:null;$ratioTone=$deltaClass($diff,$label==='Liabilities / equity'); @endphp
    <div class="kfd-ratio-row"><span class="kfd-ratio-icon"><i class="bi bi-{{ $ratioIcons[$ratioIndex++] }}" aria-hidden="true"></i></span><span>{{ str_replace(' %','',$label) }}</span><strong>{{ $value===null?'—':number_format($value,$percent?1:2).($percent?'%':'') }}</strong><b class="{{ $ratioTone }}" title="Change from previous period">{{ $diff===null?'—':(($diff>0?'↑ +':($diff<0?'↓ ':'')).number_format($diff,$percent?1:2).($percent?' pp':'')) }}</b></div>
   @endforeach
  </section>
 </div>
 <div class="kfd-middle">
 @foreach(['ar'=>'Accounts Receivable (AR)','ap'=>'Accounts Payable (AP)'] as $key=>$label)
  @php $sub=$d[$key];$total=$sub['outstanding'];$change=$delta($total,$d[$key.'_previous']);$tone=$deltaClass($change,true); @endphp
  <section class="kfd-card kfd-aging">
   <div class="kfd-aging-head"><div class="kfd-icon soft"><i class="bi bi-{{ $key==='ar'?'people':'credit-card' }}" aria-hidden="true"></i></div><div><h2><a href="{{ $url($key==='ar'?'receivables':'payables') }}">{{ $label }}</a></h2><strong title="{{ $money($total) }}">{{ $compactMoney($total) }}</strong><div class="kfd-comparison"><span class="{{ $tone }}">{{ $deltaLabel($change) }}</span>@if($change!==null)<small>vs. previous</small>@endif</div></div></div>
   <div class="kfd-aging-strip" aria-hidden="true">@foreach($sub['aging'] as $bucket=>$amount)@if($amount>0)<span style="flex-grow:{{ $amount }};background:{{ $agingColors[$loop->index] }}"></span>@endif @endforeach</div>
   <div class="kfd-aging-list">@foreach($sub['aging'] as $bucket=>$amount)<div><span><i class="kfd-dot" style="background:{{ $agingColors[$loop->index] }}"></i>{{ $bucket }}</span><b>{{ $total>0?number_format(100*$amount/$total,1):'0.0' }}%</b><strong>{{ $compactMoney($amount) }}</strong></div>@endforeach</div>
  </section>
 @endforeach
 <section class="kfd-card kfd-cash">
  <h2><span class="kfd-icon small soft"><i class="bi bi-arrow-left-right" aria-hidden="true"></i></span><a href="{{ $url('reports',['report'=>'cash']) }}">Cash Flow Summary</a></h2>
  @foreach(['opening'=>'Opening / initial cash balance','in'=>'Cash inflows','out'=>'Cash outflows','closing'=>'Closing cash balance'] as $key=>$label)<div class="kfd-cash-row {{ $key }}"><span>{{ $label }}</span><strong title="{{ $money($d['cash'][$key]) }}">{{ $compactMoney($d['cash'][$key]) }}</strong></div>@endforeach
  <p class="kfd-note">Net journal cash movements; internal transfers excluded.</p>
 </section>
 </div>
 <div class="kfd-bottom">
  <section class="kfd-card kfd-pnl">
   <h2><a href="{{ $url('reports',['report'=>'profit-loss']) }}">P&amp;L Summary</a> <span>({{ $periodLabel }})</span></h2>
   <div class="kfd-table-scroll"><table class="kfd-pnl-table"><thead><tr><th>Particulars</th><th>Current period</th><th>Previous period</th><th>Variance</th><th>Variance (%)</th></tr></thead><tbody>
   @foreach($metrics as $metric)
   @php $key=$metric[0];$change=$delta($p[$key],$prev[$key]); @endphp
   <tr><td>{{ ['revenue'=>'Revenue','expense'=>'Total Expenses','operating'=>'Operating Profit','net'=>'Net Profit'][$key] }}</td><td>{{ $compactMoney($p[$key]) }}</td><td>{{ $compactMoney($prev[$key]) }}</td><td>{{ $compactMoney($p[$key]-$prev[$key]) }}</td><td class="{{ $deltaClass($change,$metric[4]) }}">{{ $change===null?'—':(($change>0?'+':'').number_format($change,1).'%') }}</td></tr>
   @endforeach
   </tbody></table></div>
  </section>
  <section class="kfd-card kfd-trend-card kfd-cash-trend">
   <h2>Monthly Cash Flow Trend</h2>
   <div class="kfd-legend"><span><i class="legend-blue"></i>Cash Inflow</span><span><i class="legend-light"></i>Cash Outflow</span><span><i class="legend-line"></i>Net Cash Flow</span></div>
   <div class="kfd-plot"><canvas data-kfd-chart="cash" data-kfd-months="{{ json_encode($chartMonths) }}" role="img" aria-label="Cash inflows, outflows and net cash movements, last six months. Exact values in the data table below."></canvas></div>
   <details class="kfd-chart-data"><summary>Monthly values</summary><div class="kfd-table-scroll"><table><thead><tr><th>Month</th><th>Cash in</th><th>Cash out</th><th>Net flow</th></tr></thead><tbody>@foreach($chartMonths as $m)<tr><td>{{ $m['label'] }}</td><td>{{ $compactMoney($m['in']) }}</td><td>{{ $compactMoney($m['out']) }}</td><td>{{ $compactMoney($m['flow']) }}</td></tr>@endforeach</tbody></table></div></details>
  </section>
 </div>
 <footer class="kfd-foot"><span>Posted ledger data · Aging as of {{ \Carbon\Carbon::parse($f['to'])->format('d M Y') }} · Trends cover six months through period end</span><span>Comparison: {{ \Carbon\Carbon::parse($d['prior_from'])->format('d M Y') }} – {{ \Carbon\Carbon::parse($d['prior_to'])->format('d M Y') }}</span></footer>
</div>
