@extends('backEnd.master')
@section('mainContent')
<link rel="stylesheet" href="{{ asset('kan-einvoice/einvoice.css') }}?v=4">
<div class="ke">
 <div class="breadcrumb-line">Integrations <span aria-hidden="true">/</span> <strong>e-Invoicing</strong></div>
 <div class="top"><div><h1>Approval queue</h1><p class="muted">{{ $admin?'All submitted invoice revisions':'Requests submitted by you or assigned to you' }}</p></div><a class="bt" href="{{ route('invoice.index') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back to invoices</a></div>
 @include('kan_einvoice.nav')
 @include('kan_einvoice.alerts')
 <div class="metrics">
 <div class="panel metric"><span class="mini-icon"><i class="bi bi-files" aria-hidden="true"></i></span><div><span>Total requests</span><strong>{{ $rows->total() }}</strong></div></div>
 <div class="panel metric"><span class="mini-icon amber"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span><div><span>Pending · this page</span><strong>{{ $rows->getCollection()->where('status','pending')->count() }}</strong></div></div>
 <div class="panel metric"><span class="mini-icon green"><i class="bi bi-check-circle" aria-hidden="true"></i></span><div><span>Approved · this page</span><strong>{{ $rows->getCollection()->where('status','approved')->count() }}</strong></div></div>
 </div>
 <section class="panel flush" data-ke-table><div class="panel-head"><div><h2>Approval requests</h2><p class="muted">Search or filter requests on the current page.</p></div>
 <div class="table-toolbar"><input type="search" data-ke-search placeholder="Search requests" aria-label="Search approval requests on this page"><select data-ke-status aria-label="Filter request status"><option value="">All statuses</option></select><button type="button" class="bt small" data-ke-reset>Clear</button></div></div>
 <div class="scroll"><table><thead><tr><th scope="col">Invoice / revision</th><th scope="col">Submitted by</th><th scope="col">Submitted on</th><th scope="col">Current level</th><th scope="col">Status</th><th scope="col">Action</th></tr></thead><tbody>
 @forelse($rows as $r)<tr data-ke-row="{{ $r->status }}"><td><a class="record-link" href="{{ route('kan.approvals.show',$r->id) }}">{{ $numbers[$r->sale_id]??'Invoice #'.$r->sale_id }}</a><span class="subtext">Revision {{ $r->revision }}</span></td><td>{{ $names[$r->submitted_by]??'User #'.$r->submitted_by }}</td><td>{{ $r->created_at }}</td><td>Level {{ $r->current_level }}</td><td><span class="tag {{ $r->status }}">{{ ucfirst($r->status) }}</span></td><td><a class="bt small" href="{{ route('kan.approvals.show',$r->id) }}">Review details <i class="bi bi-arrow-right" aria-hidden="true"></i></a></td></tr>
 @empty<tr><td colspan="6" class="empty">No approval requests found.</td></tr>@endforelse
 <tr data-ke-no-results hidden><td colspan="6" class="empty">No matching requests on this page. Clear the filters or navigate to another page.</td></tr>
 </tbody></table></div><div class="table-bottom"><span class="note" data-ke-count role="status" aria-live="polite"></span>{{ $rows->links() }}</div></section>
</div>
<script src="{{ asset('kan-einvoice/settings.js') }}?v=4" defer></script>
@endsection
