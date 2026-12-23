@if(Route::has('kan.workflow.settings') && config('kan_workflow.single_company_database') && \App\Kan\EInvoice\Access::admin())
<li class="kan-subnav-item"><a href="{{ route('kan.workflow.settings') }}" class="kan-subnav-link {{ request()->routeIs('kan.workflow.settings')?'active':'' }}" data-kan-full-page="true"><span class="kan-subnav-bullet"></span>Approval Workflows</a></li>
@endif
