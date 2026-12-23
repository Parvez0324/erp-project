@extends('backEnd.master')
@section('mainContent')
<style>
/* Dashboard-only scoped theme. Existing ERP shell stays intact. */
.kx-exec {
  --kx-ink:#10213d; --kx-muted:#53647a; --kx-blue:#146dc2; --kx-line:#dce4ed;
  --kx-green:#15845d; --kx-red:#cc3342;
  width:100%; min-width:0; padding:clamp(16px,2.05vw,34px);
  box-sizing:border-box; background:#f7f9fc; color:var(--kx-ink);
  font:400 14px/1.45 "Segoe UI",Arial,sans-serif;
}
.kx-exec *, .kx-exec *::before, .kx-exec *::after {box-sizing:border-box}
.kx-exec h1,.kx-exec h2,.kx-exec p {margin:0;font-family:inherit;text-transform:none;letter-spacing:normal}
.kx-exec h1{font-size:clamp(25px,2.25vw,35px);line-height:1.15;font-weight:760;color:#102448;letter-spacing:-.8px}
.kx-exec h2{font-size:clamp(18px,1.36vw,23px);line-height:1.3;font-weight:730;color:#102448;letter-spacing:-.35px}
.kx-exec .kx-head{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;flex-wrap:wrap;margin-bottom:24px}
.kx-exec .kx-head p{font-size:14px;color:var(--kx-muted);margin-top:5px;line-height:1.5}
.kx-exec .kx-controls{display:flex;align-items:center;gap:9px;flex-wrap:wrap}
.kx-exec .kx-period,.kx-exec .kx-icon-button,.kx-exec .kx-back{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:1px solid #d9e1eb;background:#fff;border-radius:9px;min-height:41px;padding:9px 13px;color:var(--kx-ink);font:600 13px/1.35 "Segoe UI",Arial,sans-serif;text-decoration:none}
.kx-exec .kx-icon-button{width:43px;padding:0;font-size:18px}
.kx-exec .kx-back{color:#155eaa;font-size:12px;min-height:30px;padding:6px 9px}
.kx-exec .kx-previewline{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:9px;color:#625026;font-size:12px}
.kx-exec .kx-preview-tag{background:#fff1d5;border:1px solid #f2dba5;border-radius:5px;padding:2px 7px;font-weight:650}
.kx-exec .kx-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px;margin-bottom:24px}
.kx-exec .kx-kpi{min-width:0;position:relative;overflow:hidden;border:1px solid var(--kx-tint-line);background:linear-gradient(135deg,var(--kx-tint),#fff 155%);border-radius:15px;box-shadow:0 2px 4px #152e4d0d;padding:16px 13px 14px;min-height:130px}
.kx-exec .kx-blue{--kx-tint:#e8f3ff;--kx-tint-line:#c9dfef;--kx-accent:#196cbd;--kx-icon-bg:#cde7ff}
.kx-exec .kx-green{--kx-tint:#eaf9f1;--kx-tint-line:#d5eade;--kx-accent:#19975d;--kx-icon-bg:#d0f2df}
.kx-exec .kx-amber{--kx-tint:#fff2de;--kx-tint-line:#f1e1c6;--kx-accent:#cf851a;--kx-icon-bg:#ffe6bd}
.kx-exec .kx-violet{--kx-tint:#efedfc;--kx-tint-line:#ded9f0;--kx-accent:#6450be;--kx-icon-bg:#e1dcfa}
.kx-exec .kx-cyan{--kx-tint:#eef9fb;--kx-tint-line:#d4e9ed;--kx-accent:#168795;--kx-icon-bg:#d6f1f3}
.kx-exec .kx-kpi-top{display:flex;align-items:center;gap:11px;min-width:0}
.kx-exec .kx-kpi-icon{width:54px;height:54px;flex:0 0 54px;display:grid;place-items:center;border-radius:50%;background:var(--kx-icon-bg);color:var(--kx-accent);font-size:28px;line-height:1}
.kx-exec .kx-kpi-copy{min-width:0}
.kx-exec .kx-kpi-label{font-size:14px;font-weight:660;color:#172741;white-space:normal}
.kx-exec .kx-value{font-size:clamp(20px,1.7vw,29px);line-height:1.18;font-weight:770;color:#10213d;font-variant-numeric:tabular-nums;letter-spacing:-.8px;white-space:nowrap;margin-top:5px}
.kx-exec .kx-kpi-bottom{display:flex;align-items:flex-end;gap:3px;margin-top:12px;justify-content:space-between}
.kx-exec .kx-delta{font-size:12px;white-space:nowrap;line-height:1.45;color:#34455a}
.kx-exec .kx-delta strong{color:var(--kx-green);font-weight:750;font-size:14px}
.kx-exec .kx-delta strong.kx-negative{color:var(--kx-red)}
.kx-exec .kx-spark{display:block;width:clamp(44px,5.3vw,100px);height:34px;flex:0 1 auto;min-width:35px}
.kx-exec .kx-chart-grid{display:grid;grid-template-columns:minmax(0,1.38fr) minmax(0,1fr);gap:15px;margin-bottom:22px}
.kx-exec .kx-bottom-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}
.kx-exec .kx-panel{min-width:0;background:#fff;border:1px solid var(--kx-line);border-radius:15px;box-shadow:0 2px 5px #18365708;padding:17px 19px}
.kx-exec .kx-panel-head{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:14px}
.kx-exec .kx-title{display:flex;align-items:center;gap:10px;min-width:0}
.kx-exec .kx-title>i{font-size:24px;color:#165a9e;line-height:1.1}
.kx-exec .kx-legend{display:flex;align-items:center;gap:13px;font-size:12px;color:#33455c}
.kx-exec .kx-dot{display:inline-block;width:10px;height:10px;flex:0 0 10px;border-radius:50%;background:var(--dot,#196dc2);vertical-align:middle;margin-right:5px}
.kx-exec .kx-plot{position:relative;width:100%;height:230px}
.kx-exec .kx-plot canvas{display:block;width:100%;height:100%}
.kx-exec .kx-order-body{display:grid;grid-template-columns:minmax(145px,.93fr) minmax(0,1.15fr);align-items:center;gap:17px;min-height:230px}
.kx-exec .kx-donut{width:100%;max-width:210px;aspect-ratio:1;position:relative;border-radius:50%;margin:auto;background:conic-gradient(#62b948 0 61.7%,#fff 61.7% 62.2%,#218ae2 62.2% 79.7%,#fff 79.7% 80.2%,#ffb532 80.2% 91.7%,#fff 91.7% 92.2%,#b8c5d3 92.2% 99.7%,#fff 99.7% 100%)}
.kx-exec .kx-donut-center{position:absolute;inset:21%;border-radius:50%;background:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;font-size:13px;font-weight:620;color:#10213d}
.kx-exec .kx-donut-center strong{font-size:30px;line-height:1.1;font-variant-numeric:tabular-nums}
.kx-exec .kx-status-list{margin:0;padding:0;list-style:none}
.kx-exec .kx-status-list li{display:flex;align-items:center;justify-content:space-between;gap:6px;border-bottom:1px solid #e9edf3;padding:11px 0;color:#172741;font-size:12.5px;line-height:1.3}
.kx-exec .kx-status-list li:last-child{border-bottom:0}
.kx-exec .kx-status-name{display:flex;align-items:center;gap:6px;min-width:0}
.kx-exec .kx-status-num{font-weight:650;white-space:nowrap;font-variant-numeric:tabular-nums}
.kx-exec .kx-actions{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:11px}
.kx-exec .kx-action{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;min-height:88px;text-align:center;padding:9px 5px;background:linear-gradient(135deg,var(--kx-tint),#fff 130%);border:1px solid var(--kx-tint-line);border-radius:11px;color:#14253f;font-size:12px;font-weight:600;text-decoration:none;line-height:1.3;transition:box-shadow .15s,border-color .15s,transform .15s;min-width:0}
.kx-exec .kx-action i{font-size:27px;color:var(--kx-accent);line-height:1.1}
.kx-exec a.kx-action[href]:hover{color:#10213d;border-color:var(--kx-accent);transform:translateY(-2px);box-shadow:0 3px 8px #102d4820;text-decoration:none}
.kx-exec [aria-disabled=true]{opacity:.65;cursor:default}
.kx-exec .kx-link{color:#1764ac;font-size:12px;font-weight:650;text-decoration:none;white-space:nowrap}
.kx-exec .kx-task-list{list-style:none;padding:0;margin:0;border:1px solid #e7ebf0;border-radius:12px;overflow:hidden}
.kx-exec .kx-task{display:flex;align-items:center;gap:11px;min-width:0;padding:10px 12px;border-bottom:1px solid #e9edf3}
.kx-exec .kx-task:last-child{border-bottom:0}
.kx-exec .kx-task-icon{display:grid;place-items:center;flex:0 0 39px;width:39px;height:39px;border-radius:12px;color:var(--kx-accent);background:var(--kx-tint);font-size:23px}
.kx-exec .kx-task-copy{flex:1;min-width:0;font-size:13px;line-height:1.4}
.kx-exec .kx-task-copy strong{font-weight:690;display:block;color:#182941}
.kx-exec .kx-task-copy small{font-size:12px;color:#52637a}
.kx-exec .kx-task-btn{flex:none;display:inline-flex;align-items:center;justify-content:center;border:1px solid #91c2eb;background:#eef7ff;color:#145e9f;min-width:73px;min-height:32px;border-radius:7px;padding:6px 9px;font-size:12px;font-weight:650;text-decoration:none}
.kx-exec .kx-task-btn.kx-primary{background:#196fbe;border-color:#196fbe;color:#fff}
.kx-exec a[href]:focus-visible{outline:3px solid #69aef6;outline-offset:3px}
.kx-exec .kx-sr{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
@media(max-width:1350px){.kx-exec .kx-kpi-icon{width:45px;height:45px;flex-basis:45px;font-size:23px}.kx-exec .kx-kpi-top{gap:8px}.kx-exec .kx-delta{font-size:11px}.kx-exec .kx-value{font-size:clamp(19px,1.65vw,25px)}.kx-exec .kx-order-body{gap:10px}.kx-exec .kx-panel{padding:15px}}
@media(max-width:1100px){.kx-exec .kx-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}.kx-exec .kx-chart-grid,.kx-exec .kx-bottom-grid{grid-template-columns:1fr}.kx-exec .kx-order-body{grid-template-columns:1fr 1fr;min-height:200px}.kx-exec .kx-value{font-size:25px}.kx-exec .kx-delta{font-size:12px}}
@media(max-width:620px){.kx-exec{padding:12px}.kx-exec .kx-head{margin-bottom:16px;gap:10px}.kx-exec .kx-kpis{gap:9px;margin-bottom:15px}.kx-exec .kx-kpi{padding:11px 9px;min-height:126px}.kx-exec .kx-kpi-top{align-items:flex-start;flex-direction:column;gap:6px}.kx-exec .kx-kpi-icon{width:36px;height:36px;flex-basis:36px;font-size:20px}.kx-exec .kx-value{font-size:clamp(16px,4.2vw,23px)}.kx-exec .kx-kpi-label{font-size:12px}.kx-exec .kx-kpi-bottom{margin-top:6px}.kx-exec .kx-delta{white-space:normal;font-size:10px}.kx-exec .kx-delta strong{font-size:12px}.kx-exec .kx-spark{width:38px;height:27px}.kx-exec .kx-plot{height:220px}.kx-exec .kx-order-body{grid-template-columns:1fr;gap:8px}.kx-exec .kx-donut{max-width:165px}.kx-exec .kx-actions{grid-template-columns:repeat(2,minmax(0,1fr))}.kx-exec .kx-task{padding:9px;gap:8px}.kx-exec .kx-task-btn{min-width:60px}.kx-exec .kx-task-icon{flex-basis:32px;width:32px;height:32px}.kx-exec .kx-panel{padding:13px}}
@media(prefers-reduced-motion:reduce){.kx-exec *{transition:none!important}}
@supports(container-type:inline-size){
  .kx-exec{container-type:inline-size}
  @container(max-width:1040px){
    .kx-kpis{grid-template-columns:repeat(2,minmax(0,1fr))!important}
    .kx-chart-grid,.kx-bottom-grid{grid-template-columns:1fr!important}
    .kx-value{font-size:25px!important}
    .kx-order-body{grid-template-columns:1fr 1fr!important}
  }
  @container(max-width:510px){
    .kx-value{font-size:clamp(16px,4.2vw,23px)!important}
    .kx-order-body{grid-template-columns:1fr!important}
    .kx-actions{grid-template-columns:repeat(2,minmax(0,1fr))!important}
    .kx-kpi-top{flex-direction:column;align-items:flex-start}
    .kx-delta{white-space:normal}
    .kx-spark{width:35px}
  }
}

</style>
<main class="kx-exec" id="kx-exec" aria-label="Executive dashboard preview">
  <header class="kx-head">
    <div><h1>ERP | Executive Dashboard</h1><p>Real-time business overview across Sales, Purchase, Inventory, Finance and Operations.</p>
      <div class="kx-previewline"><span class="kx-preview-tag">Design preview · Sample data</span><a class="kx-back" href="{{ route('home') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Return to current dashboard</a></div>
    </div>
    <div class="kx-controls"><span class="kx-period"><i class="bi bi-calendar3" aria-hidden="true"></i> This Month (Dec 1 – Dec 31, 2026)</span><a class="kx-icon-button" href="{{ route('home', ['dashboard' => 'executive']) }}" title="Refresh preview" aria-label="Refresh preview"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i></a></div>
  </header>
  <section class="kx-kpis" aria-label="Key performance indicators"><article class="kx-kpi kx-blue">
      <div class="kx-kpi-top"><span class="kx-kpi-icon"><i class="bi bi-database" aria-hidden="true"></i></span><div class="kx-kpi-copy"><div class="kx-kpi-label">Total Revenue</div><div class="kx-value">₹ 3,48,90,000</div></div></div>
      <div class="kx-kpi-bottom"><div class="kx-delta"><strong>▲ +12.6%</strong> vs last month</div><canvas class="kx-spark" aria-hidden="true"></canvas></div>
    </article><article class="kx-kpi kx-green">
      <div class="kx-kpi-top"><span class="kx-kpi-icon"><i class="bi bi-file-earmark-text" aria-hidden="true"></i></span><div class="kx-kpi-copy"><div class="kx-kpi-label">Total Orders</div><div class="kx-value">386</div></div></div>
      <div class="kx-kpi-bottom"><div class="kx-delta"><strong>▲ +18.9%</strong> vs last month</div><canvas class="kx-spark" aria-hidden="true"></canvas></div>
    </article><article class="kx-kpi kx-amber">
      <div class="kx-kpi-top"><span class="kx-kpi-icon"><i class="bi bi-cart3" aria-hidden="true"></i></span><div class="kx-kpi-copy"><div class="kx-kpi-label">Total Purchases</div><div class="kx-value">₹ 1,92,40,000</div></div></div>
      <div class="kx-kpi-bottom"><div class="kx-delta"><strong class="kx-negative">▼ -4.3%</strong> vs last month</div><canvas class="kx-spark" aria-hidden="true"></canvas></div>
    </article><article class="kx-kpi kx-violet">
      <div class="kx-kpi-top"><span class="kx-kpi-icon"><i class="bi bi-box-seam" aria-hidden="true"></i></span><div class="kx-kpi-copy"><div class="kx-kpi-label">Inventory Value</div><div class="kx-value">₹ 2,76,80,000</div></div></div>
      <div class="kx-kpi-bottom"><div class="kx-delta"><strong>▲ +7.8%</strong> vs last month</div><canvas class="kx-spark" aria-hidden="true"></canvas></div>
    </article></section>
  <section class="kx-chart-grid" aria-label="Business performance">
    <article class="kx-panel">
      <div class="kx-panel-head"><div class="kx-title"><i class="bi bi-bar-chart-line" aria-hidden="true"></i><h2>Revenue Trend</h2></div><div class="kx-legend"><span><i class="kx-dot" style="--dot:#1b65b3"></i>Revenue</span><span><i class="kx-dot" style="--dot:#39a1e7"></i>Target</span></div></div>
      <div class="kx-plot"><canvas id="kx-revenue" role="img" aria-label="Sample revenue and target in crore from April through December. Revenue increases from 1.10 crore to 3.489 crore."></canvas></div>
      <table class="kx-sr"><caption>Sample revenue trend in crore</caption><thead><tr><th>Month</th><th>Revenue</th><th>Target</th></tr></thead><tbody><tr><th>Apr</th><td>1.1</td><td>1.4</td></tr><tr><th>May</th><td>1.4</td><td>1.65</td></tr><tr><th>Jun</th><td>1.55</td><td>1.85</td></tr><tr><th>Jul</th><td>1.5</td><td>1.9</td></tr><tr><th>Aug</th><td>1.95</td><td>2.22</td></tr><tr><th>Sep</th><td>2.1</td><td>2.4</td></tr><tr><th>Oct</th><td>2.28</td><td>2.55</td></tr><tr><th>Nov</th><td>3.05</td><td>2.82</td></tr><tr><th>Dec</th><td>3.489</td><td>3.35</td></tr></tbody></table>
    </article>
    <article class="kx-panel"><div class="kx-panel-head"><div class="kx-title"><i class="bi bi-pie-chart" aria-hidden="true"></i><h2>Order Status</h2></div></div>
      <div class="kx-order-body"><div class="kx-donut" role="img" aria-label="386 sample orders: 239 completed, 69 in progress, 46 pending approval and 32 cancelled"><div class="kx-donut-center"><strong>386</strong><span>Orders</span></div></div>
      <ul class="kx-status-list"><li><span class="kx-status-name"><span class="kx-dot" style="--dot:#62b948"></span>Completed</span><span class="kx-status-num">62% (239)</span></li><li><span class="kx-status-name"><span class="kx-dot" style="--dot:#218ae2"></span>In Progress</span><span class="kx-status-num">18% (69)</span></li><li><span class="kx-status-name"><span class="kx-dot" style="--dot:#ffb532"></span>Pending Approval</span><span class="kx-status-num">12% (46)</span></li><li><span class="kx-status-name"><span class="kx-dot" style="--dot:#aab9ca"></span>Cancelled</span><span class="kx-status-num">8% (32)</span></li></ul></div></article></section>
  <section class="kx-bottom-grid" aria-label="Actions and upcoming tasks">
    <article class="kx-panel"><div class="kx-panel-head"><div class="kx-title"><i class="bi bi-lightning-charge" aria-hidden="true"></i><h2>Quick Actions</h2></div></div><div class="kx-actions"><a class="kx-action kx-blue" @if(\Illuminate\Support\Facades\Route::has('sale.orders.create')) href="{{ route('sale.orders.create') }}" @else aria-disabled="true" @endif><i class="bi bi-file-earmark-plus" aria-hidden="true"></i><span>Create Sales Order</span></a><a class="kx-action kx-green" @if(\Illuminate\Support\Facades\Route::has('invoice.create')) href="{{ route('invoice.create') }}" @else aria-disabled="true" @endif><i class="bi bi-file-earmark-text" aria-hidden="true"></i><span>Create Invoice</span></a><a class="kx-action kx-violet" @if(\Illuminate\Support\Facades\Route::has('purchase_order.create')) href="{{ route('purchase_order.create') }}" @else aria-disabled="true" @endif><i class="bi bi-cart-plus" aria-hidden="true"></i><span>Create Purchase Order</span></a><a class="kx-action kx-cyan" @if(\Illuminate\Support\Facades\Route::has('customer')) href="{{ route('customer') }}" @else aria-disabled="true" @endif><i class="bi bi-person-plus" aria-hidden="true"></i><span>Add Customer</span></a><a class="kx-action kx-amber" @if(\Illuminate\Support\Facades\Route::has('purchase.vendors')) href="{{ route('purchase.vendors') }}" @else aria-disabled="true" @endif><i class="bi bi-person" aria-hidden="true"></i><span>Add Vendor</span></a><a class="kx-action kx-blue" @if(\Illuminate\Support\Facades\Route::has('purchase.suggest')) href="{{ route('purchase.suggest') }}" @else aria-disabled="true" @endif><i class="bi bi-clipboard-check" aria-hidden="true"></i><span>Raise Request</span></a><a class="kx-action kx-violet" @if(\Illuminate\Support\Facades\Route::has('sales_report.index')) href="{{ route('sales_report.index') }}" @else aria-disabled="true" @endif><i class="bi bi-bar-chart-line" aria-hidden="true"></i><span>View Reports</span></a><a class="kx-action kx-green" @if(\Illuminate\Support\Facades\Route::has('kan.approvals.queue')) href="{{ route('kan.approvals.queue') }}" @else aria-disabled="true" @endif><i class="bi bi-shield-check" aria-hidden="true"></i><span>Manage Approvals</span></a></div></article>
    <article class="kx-panel"><div class="kx-panel-head"><div class="kx-title"><i class="bi bi-calendar2-week" aria-hidden="true"></i><h2>Upcoming Tasks &amp; Approvals</h2></div><a class="kx-link" @if(\Illuminate\Support\Facades\Route::has('kan.approvals.queue')) href="{{ route('kan.approvals.queue') }}" @else aria-disabled="true" @endif>View All</a></div>
      <ul class="kx-task-list"><li class="kx-task"><span class="kx-task-icon kx-green"><i class="bi bi-check2-circle" aria-hidden="true"></i></span><span class="kx-task-copy"><strong>3 Sales Invoices pending for approval</strong><small>Amount: ₹ 24,50,000</small></span><a class="kx-task-btn kx-primary" @if(\Illuminate\Support\Facades\Route::has('kan.approvals.queue')) href="{{ route('kan.approvals.queue') }}" @else aria-disabled="true" @endif>Review</a></li><li class="kx-task"><span class="kx-task-icon kx-amber"><i class="bi bi-cart3" aria-hidden="true"></i></span><span class="kx-task-copy"><strong>2 Purchase Orders awaiting approval</strong><small>Amount: ₹ 18,75,000</small></span><a class="kx-task-btn" @if(\Illuminate\Support\Facades\Route::has('purchase_order.index')) href="{{ route('purchase_order.index') }}" @else aria-disabled="true" @endif>Review</a></li><li class="kx-task"><span class="kx-task-icon kx-blue"><i class="bi bi-file-earmark-text" aria-hidden="true"></i></span><span class="kx-task-copy"><strong>Budget vs Actual – Q3 Review</strong><small>Due: 24 Dec 2026</small></span><a class="kx-task-btn" @if(\Illuminate\Support\Facades\Route::has('kan.reports.finance.open')) href="{{ route('kan.reports.finance.open', ['page'=>'summary']) }}" @else aria-disabled="true" @endif>Open</a></li></ul></article></section></main>
<script>
(function () {
  'use strict';
  var root = document.getElementById('kx-exec');
  if (!root) return;
  var month = ['Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
  var revenue = [1.10,1.40,1.55,1.50,1.95,2.10,2.28,3.05,3.489];
  var target = [1.40,1.65,1.85,1.90,2.22,2.40,2.55,2.82,3.35];
  function context(canvas) {
    var rect=canvas.getBoundingClientRect(), w=Math.round(rect.width), h=Math.round(rect.height);
    if(!w || !h) return null;
    var dpr=Math.min(window.devicePixelRatio || 1,2);
    canvas.width=Math.round(w*dpr);canvas.height=Math.round(h*dpr);
    var ctx=canvas.getContext('2d');if(!ctx)return null;
    ctx.setTransform(dpr,0,0,dpr,0,0);
    return {ctx:ctx,w:w,h:h};
  }
  function drawRevenue(){
    var canvas=root.querySelector('#kx-revenue'), box=canvas&&context(canvas);
    if(!box)return;
    var c=box.ctx,w=box.w,h=box.h, left=w<400?37:43,right=8,top=11,bottom=28;
    var plotW=w-left-right,plotH=h-top-bottom,step=plotW/month.length;
    var y=function(n){return top+plotH*(1-n/4);};
    c.font=(w<420?'10':'12')+'px Segoe UI, Arial, sans-serif'; c.textBaseline='middle';
    for(var n=0;n<=8;n++){
      var val=n/2,yy=y(val);c.strokeStyle='#dfe7f0';c.lineWidth=1;c.beginPath();c.moveTo(left,yy);c.lineTo(w-right,yy);c.stroke();
      c.fillStyle='#40516a';c.textAlign='right';c.fillText(val===0?'0':val===0.5?'50L':val+'Cr',left-7,yy);
    }
    c.strokeStyle='#aab9c9';c.beginPath();c.moveTo(left,top);c.lineTo(left,top+plotH);c.lineTo(w-right,top+plotH);c.stroke();
    var bw=Math.min(step*.58,45);
    revenue.forEach(function(val,i){
      var x=left+step*(i+.5),yy=y(val),grad=c.createLinearGradient(0,yy,0,top+plotH);
      grad.addColorStop(0,'#2999e3');grad.addColorStop(1,'#1456a4');c.fillStyle=grad;c.fillRect(x-bw/2,yy,bw,top+plotH-yy);
      c.fillStyle='#25364d';c.textAlign='center';c.fillText(month[i],x,h-bottom+16);
    });
    c.strokeStyle='#238bd6';c.lineWidth=2;
    c.beginPath();target.forEach(function(v,i){var x=left+step*(i+.5);if(i===0)c.moveTo(x,y(v));else c.lineTo(x,y(v));});c.stroke();
    target.forEach(function(v,i){c.beginPath();c.arc(left+step*(i+.5),y(v),3.6,0,Math.PI*2);c.fillStyle='#fff';c.fill();c.strokeStyle='#238bd6';c.lineWidth=1.7;c.stroke();});
  }
  var series=[[3,7,6,11,9,15,12,18,18,23],[4,13,9,15,10,17,23,18],[4,9,7,14,10,20,14,17],[2,8,6,12,9,16,13,20,17,25]];
  var colors=['#136fbc','#17965c','#d78a1b','#6550be'];
  function drawSparks(){
    root.querySelectorAll('.kx-spark').forEach(function(canvas,i){
      var box=context(canvas);if(!box)return;
      var c=box.ctx,w=box.w,h=box.h,v=series[i];if(!v)return;
      c.strokeStyle=colors[i];c.lineWidth=1.9;c.lineJoin='round';c.lineCap='round';c.beginPath();
      v.forEach(function(n,j){var x=2+(w-4)*j/(v.length-1), y=h-3-(h-6)*n/26;if(j===0)c.moveTo(x,y);else c.lineTo(x,y);});c.stroke();
    });
  }
  function draw(){drawRevenue();drawSparks();}
  var frame=0;function schedule(){if(frame)cancelAnimationFrame(frame);frame=requestAnimationFrame(function(){frame=0;draw();});}
  if(typeof ResizeObserver!=='undefined'){var ro=new ResizeObserver(schedule);ro.observe(root);var plot=root.querySelector('.kx-plot');if(plot)ro.observe(plot);}
  else window.addEventListener('resize',schedule);
  schedule();
}());

</script>
@endsection
