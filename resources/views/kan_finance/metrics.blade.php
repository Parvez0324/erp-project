<div class="kf-metrics" style="--kf-cols:{{ min(5,count($metrics)) }}">
 @foreach($metrics as $i=>$metric)
 <article class="kf-metric"><div class="kf-metric-icon tone-{{ $i%5 }}" aria-hidden="true">{{ $metric[3]??['▥','↗','▤','◷','✓'][$i%5] }}</div><div><p>{{ $metric[0] }}</p><strong>{{ $metric[1] }}</strong>@if(!empty($metric[2]))<small>{{ $metric[2] }}</small>@endif</div></article>
 @endforeach
</div>
