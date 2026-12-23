@if(Route::has('kan.workflow.queue') && config('kan_workflow.single_company_database') && \App\Kan\EInvoice\Access::active(auth()->user()))
<li class="kan-nav-item {{ request()->routeIs('kan.workflow.queue','kan.workflow.show')?'active':'' }}"><a href="{{ route('kan.workflow.queue') }}" class="kan-nav-link" title="My Approvals" data-kan-full-page="true"><span class="kan-nav-icon-wrap"><i class="bi bi-check2-square"></i></span><span class="kan-nav-text">My Approvals</span></a></li>
@endif
