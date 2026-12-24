@if(session('notice'))<div class="kw-note success" role="status">{{ session('notice') }}</div>@endif
@if($errors->any())<div class="kw-note warning" role="alert"><strong>Review the following:</strong><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
