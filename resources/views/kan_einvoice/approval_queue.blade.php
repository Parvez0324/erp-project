@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-einvoice/einvoice.css') }}?v=enterprise-ui-4">
<div class="ke">
 <div class="top">
  <div>
   <div class="breadcrumb-line">Integrations <i class="bi bi-chevron-right"></i> <strong>Approval queue</strong></div>
   <div class="ke-head-title-row"><h1>Invoice approval queue</h1><p class="muted">{{ $admin?'Monitor all submitted invoice revisions and their review progress.':'Review invoice requests submitted by you or assigned to you.' }}</p></div>
  </div>
  <div class="header-actions"><a class="bt" href="{{ route('invoice.index') }}"><i class="bi bi-arrow-left"></i> Sales invoices</a>@if($admin)<a class="bt primary" href="{{ route('kan.approvals.settings') }}"><i class="bi bi-sliders"></i> Approval settings</a>@endif</div>
 </div>
 @include('kan_einvoice.nav')
 @include('kan_einvoice.alerts')
 <div class="metrics">
  <div class="panel metric"><span class="mini-icon"><i class="bi bi-files"></i></span><div><span>Total requests</span><strong>{{ $rows->total() }}</strong></div></div>
  <div class="panel metric"><span class="mini-icon amber"><i class="bi bi-hourglass-split"></i></span><div><span>Pending · this page</span><strong>{{ $rows->getCollection()->where('status','pending')->count() }}</strong></div></div>
  <div class="panel metric"><span class="mini-icon green"><i class="bi bi-check-circle"></i></span><div><span>Approved · this page</span><strong>{{ $rows->getCollection()->where('status','approved')->count() }}</strong></div></div>
 </div>
 <div class="panel flush" data-ke-table>
  <div class="panel-head"><div><h2>Approval requests</h2><p class="muted">Filter requests on the current page.</p></div><div class="table-toolbar"><input type="search" data-ke-search aria-label="Search requests on this page" placeholder="Search invoice or submitter"><select data-ke-status aria-label="Filter approval status"><option value="">All statuses</option><option value="pending">Pending</option><option value="approved">Approved</option><option value="rejected">Rejected</option><option value="withdrawn">Withdrawn</option><option value="stale">Stale</option></select></div></div>
  <div class="scroll"><table><thead><tr><th>Invoice</th><th>Submitted by</th><th>Submitted on</th><th>Current level</th><th>Status</th><th>Action</th></tr></thead><tbody>
   @forelse($rows as $r)
    <tr data-ke-row="{{ $r->status }}"><td><a class="record-link" href="{{ route('kan.approvals.show',$r->id) }}">{{ $numbers[$r->sale_id]??'Invoice #'.$r->sale_id }}</a><span class="subtext">Revision {{ $r->revision }}</span></td><td>{{ $names[$r->submitted_by]??'User #'.$r->submitted_by }}</td><td>{{ $r->created_at }}</td><td>Level {{ $r->current_level }}</td><td><span class="tag {{ $r->status }}">{{ ucfirst($r->status) }}</span></td><td><a class="bt small" href="{{ route('kan.approvals.show',$r->id) }}">Review details <i class="bi bi-chevron-right"></i></a></td></tr>
   @empty<tr><td colspan="6" class="empty"><i class="bi bi-check2-square"></i>No approval requests found.</td></tr>@endforelse
   <tr data-ke-no-results hidden><td colspan="6" class="empty">No requests match your filter on this page.</td></tr>
  </tbody></table></div>
  <div class="table-bottom"><span class="note" data-ke-count>{{ $rows->count() }} records on this page</span>{{ $rows->links() }}</div>
 </div>
</div>
<script src="{{ asset('kan-einvoice/settings.js') }}?v=3" defer></script>
@endsection
