@php
$ar=$data['ar'];$s=$ar['s'];$metrics=$ar['metrics'];
$fmt=function($n)use($money){$x=$money($n);return substr($x,-3)==='.00'?substr($x,0,-3):$x;};
$compact=function($n)use($currency,$fmt){if($currency==='INR'&&abs($n)>=1000000000)return '₹ '.number_format($n/1000000000,2).' Cr';if($currency==='INR'&&abs($n)>=10000000)return '₹ '.number_format($n/10000000,2).' L';return $fmt($n);};
$kp=[['period_total','Total Receivables','database','blue',false],['outstanding','Outstanding Balance','check-circle','green',true],['overdue','Overdue Receivables','clock','purple',true],['collection_days','Avg. Collection Days','calendar-check','amber',true],['active_customers','Active Customers','people','teal',false]];
$colors=['#1177f1','#0cbf76','#ffb42a','#8e43e8','#71b4f6','#bec7d4'];$ageColors=['#147cf1','#0abc73','#ffb534','#f15b66','#9848e8'];$angle=0;$stops=[];
foreach(array_values($ar['categories']) as $i=>$val){if($val<=0||$s['outstanding']<=0)continue;$next=$angle+100*$val/$s['outstanding'];$stops[]=$colors[$i].' '.$angle.'% '.$next.'%';$angle=$next;}
$ring=$stops?'conic-gradient('.implode(',',$stops).')':'#e6edf7';
$topMax=max(1,$ar['top']?max($ar['top']):0);
$collectionBase=$s['collected']+$s['outstanding'];$collectionPercent=$collectionBase>0?100*$s['collected']/$collectionBase:0;
$collectionRing=$collectionBase>0?'conic-gradient(#0b70ef 0% '.$collectionPercent.'%,#18bd76 '.$collectionPercent.'% 100%)':'#e6edf7';
$canReceive=$ctx->can('post')&&$ar['invoices']->getCollection()->contains(function($row){return $row->outstanding>0;});
$aging=[];foreach($s['aging'] as $label=>$amount)$aging[]=['label'=>$label,'amount'=>$amount];
@endphp
<div class="kfr-content" data-kfr-currency="{{ $currency }}">
 @include('kan_finance.receivables_editor')
 <div class="kfr-kpis">
 @foreach($kp as $k)
  @php
  $key=$k[0];$value=$metrics[$key];$prev=$ar['prior'][$key];
  $change=$prev===null||$value===null||(float)$prev===0.0?null:round(100*($value-$prev)/abs($prev),1);
  $tone=$change===null||$change==0?'neutral':((($change>0)!==$k[4])?'good':'bad');
  $display=$value===null?'—':($key==='collection_days'?number_format($value,1).' Days':($key==='active_customers'?number_format($value):$fmt($value)));
  $trend=array_column($ar['months'],$key);
  @endphp
  <article class="kfr-card kfr-kpi"><div class="kfr-icon {{ $k[3] }}"><i class="bi bi-{{ $k[2] }}" aria-hidden="true"></i></div><div class="kfr-kpi-data"><h2>{{ $k[1] }}</h2><strong title="{{ $display }}">{{ $display }}</strong><div class="kfr-comparison"><span class="{{ $tone }}">{{ $change===null?($value===null?'No completed collections':'No prior baseline'):(($change>0?'↑ +':($change<0?'↓ ':'')).number_format($change,1).'%') }}</span>@if($change!==null)<small>vs. previous period</small>@endif</div></div><canvas class="kfr-spark" data-kfr-spark="{{ json_encode($trend) }}" data-color="{{ ['blue'=>'#0968e9','green'=>'#13ab67','purple'=>'#8c3bea','amber'=>'#f09a12','teal'=>'#13a99a'][$k[3]] }}" aria-hidden="true"></canvas></article>
 @endforeach
 </div>
 <div class="kfr-charts">
  <section class="kfr-card kfr-aging"><h2>Receivables Aging</h2><div class="kfr-plot"><canvas data-kfr-aging="{{ json_encode($aging) }}" role="img" aria-label="Receivables aging by due-date bucket. Exact values in the data table."></canvas></div><details class="kfr-values"><summary>Aging values</summary><div class="kfr-scroll"><table><thead><tr><th>Bucket</th><th>Outstanding</th></tr></thead><tbody>@foreach($s['aging'] as $label=>$amount)<tr><td>{{ $label }}</td><td>{{ $fmt($amount) }}</td></tr>@endforeach</tbody></table></div></details></section>
  <section class="kfr-card kfr-category"><h2>Receivables by Customer Type</h2><div class="kfr-category-body"><div class="kfr-donut" style="background:{{ $ring }}" role="img" aria-label="Outstanding receivables by configured customer type"><div><strong title="{{ $money($s['outstanding']) }}">{{ $compact($s['outstanding']) }}</strong><small>Outstanding</small></div></div><div class="kfr-category-list">@forelse($ar['categories'] as $label=>$amount)<div><span><i style="background:{{ $colors[$loop->index] }}"></i>{{ $label }}</span><b>{{ $s['outstanding']>0?number_format(100*$amount/$s['outstanding'],1):'0.0' }}%</b></div>@empty<p class="kfr-note">No outstanding receivables.</p>@endforelse</div></div>@if(isset($ar['categories']['Unclassified']))<p class="kfr-note">Unclassified balances have no verified customer-type mapping.</p>@endif</section>
  <section class="kfr-card kfr-top-customers"><h2>Top 5 Customers by Outstanding</h2><div class="kfr-vendor-bars">@forelse($ar['top'] as $name=>$amount)<div><a title="{{ $name }}" href="{{ $url('receivables',['customer'=>$name]) }}#kfr-register">{{ $name }}</a><div class="kfr-vendor-track"><span style="width:{{ $amount/$topMax*100 }}%;opacity:{{ max(.45,1-$loop->index*.14) }}"></span></div><strong>{{ $fmt($amount) }}</strong></div>@empty<p class="kfr-note">No outstanding posted customer invoices.</p>@endforelse</div></section>
 </div>
 <div class="kfr-lower">
  <div class="kfr-register-wrap">@include('kan_finance.receivables_filters') @include('kan_finance.receivables_table')</div>
  <aside class="kfr-right">
   <section class="kfr-card kfr-performance"><h2>Collection Performance</h2><div class="kfr-performance-body"><div class="kfr-donut small" style="background:{{ $collectionRing }}" role="img" aria-label="{{ $collectionBase>0?number_format($collectionPercent,1):0 }} percent collected"><div><strong>{{ $collectionBase>0?number_format($collectionPercent,0):'0' }}%</strong><small>Collected</small></div></div><div class="kfr-collection-values"><div><span>Collected</span><strong>{{ $fmt($s['collected']) }}</strong></div><div><span>Outstanding</span><strong>{{ $fmt($s['outstanding']) }}</strong></div></div></div><p class="kfr-note">Cumulative posted balances through {{ $f['to'] }}.</p></section>
   <section class="kfr-card kfr-quick"><h2>Quick Actions</h2><a href="{{ $url('reports',['report'=>'ar-aging']) }}"><i class="bi bi-file-earmark-bar-graph"></i><span>View Aging Report</span><i class="bi bi-arrow-right"></i></a>@if($canReceive)<a href="#kfr-register"><i class="bi bi-wallet2"></i><span>Apply Payment · choose invoice</span><i class="bi bi-arrow-right"></i></a>@endif<a href="{{ $exp('ar-aging') }}"><i class="bi bi-download"></i><span>Export AR Report</span><i class="bi bi-arrow-right"></i></a><a href="{{ $url('reports',['report'=>'reconciliation']) }}"><i class="bi bi-journal-check"></i><span>Control Reconciliation</span><i class="bi bi-arrow-right"></i></a><div class="kfr-information"><i class="bi bi-info-circle"></i><div><b>Collection days</b><span>Average time to final receipt for normal invoices fully settled in the selected period.</span></div></div></section>
  </aside>
 </div>
 <footer class="kfr-foot"><span>{{ $ctx->settings['name']??$ctx->company }} · {{ $currency }} · {{ $f['branch']!==''?($ctx->branches()[$f['branch']]??$f['branch']):'All branches' }} · {{ $f['center']!==''?($ctx->centers()[$f['center']]??$f['center']):'All cost centers' }}</span><span>KPIs/charts use the selected period and scope; customer/search/status filters affect invoices only.</span></footer>
</div>
