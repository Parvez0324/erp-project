@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-workflow/workflow.css') }}">
<div class="kw"><header class="kw-top"><div><nav>Approval Workflows / My Approvals</nav><h1>My Approvals</h1><p>Review your assigned transactions and submission history.</p></div>@if($admin)<a class="kw-btn" href="{{ route('kan.workflow.settings') }}">Configure workflows</a>@endif</header>
@include('kan_workflow.alerts')
<div class="kw-card"><div class="kw-tabs">@foreach(['mine'=>'Pending my approval','submitted'=>'Submitted by me','history'=>'My history','all'=>'All requests'] as $key=>$label)@if($key!=='all'||$admin)<a class="{{ $tab===$key?'active':'' }}" href="{{ route('kan.workflow.queue',['tab'=>$key]) }}">{{ $label }}</a>@endif @endforeach</div>
<div class="kw-scroll"><table class="kw-table"><thead><tr><th>Transaction</th><th>Module</th><th>Submitted by</th><th>Submitted</th><th>Level</th><th>Status</th><th></th></tr></thead><tbody>
@forelse($rows as $r)<tr><td><a href="{{ $r->source==='invoice'?route('kan.approvals.show',$r->id):route('kan.workflow.show',$r->id) }}">{{ $r->reference }}</a><small>Revision {{ $r->revision }}</small></td><td>{{ $names[$r->module]??$r->module }}</td><td>{{ $users[$r->submitted_by]??'User #'.$r->submitted_by }}</td><td>{{ $r->created_at }}</td><td>{{ $r->current_level }}</td><td><span class="kw-tag {{ $r->status }}">{{ ucfirst($r->status) }}</span></td><td><a class="kw-btn" href="{{ $r->source==='invoice'?route('kan.approvals.show',$r->id):route('kan.workflow.show',$r->id) }}">Review →</a></td></tr>
@empty<tr><td colspan="7" class="kw-empty">No matching approval requests.</td></tr>@endforelse
</tbody></table></div><div class="kw-pagination">{{ $rows->links() }}</div></div></div>
@endsection
