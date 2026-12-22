(function(g){
'use strict';
const D=g.KanReportData,P=D.palette,B=P[0],G=P[1],V=P[2],Y=P[3],R='#f24957',T='#03bf82',N='#14234c';
const familyNames={'balance-sheet':'Balance Sheet','cash-flow':'Cash Flow Statement','operational':'Operational Reports'};
const views=['overview','department','cost-center','project','trend'];
const viewNames={overview:'',department:'By Department','cost-center':'By Cost Center',project:'By Project',trend:'By Trend'};
const viewIcons=['chart','users','layers','briefcase','trend'];
const fyears=['FY 2026–27'],company=['KAN Industries Pvt. Ltd.'],curr=['INR (₹)'];
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const round=n=>Math.round((n+Number.EPSILON)*100)/100;
const sum=a=>round(a.reduce((x,y)=>x+y,0));
const mean=a=>a.length?sum(a)/a.length:0;
const pct=(x,y)=>y?x/y*100:0;
const pc=(n,d=1)=>Number(n).toFixed(d)+'%';
const no=n=>Math.round(n).toLocaleString('en-IN');
const amt=(n,cr=false,rupee=true)=>{n=round(n);let x=cr?Math.abs(n).toFixed(2)+' Cr':Math.round(Math.abs(n)*1e7).toLocaleString('en-IN');let v=(rupee?'₹ ':'')+x;return n<0?'('+v+')':v};
const delta=(n,suffix='%',invert=false)=>'<span class="kr-tag '+((n>=0)!==invert?'good':'bad')+'">'+(n<0?'▼ −':'▲ +')+Math.abs(n).toFixed(suffix==='x'?2:1)+esc(suffix)+'</span>';
const status=s=>'<span class="kr-tag '+(s==='On Track'?'good':s==='At Risk'?'warn':'bad')+'">'+esc(s)+'</span>';
const icons=g.KanReportIcons||{};
const icon=(name,cls='')=>'<svg class="kr-icon '+cls+'" viewBox="0 0 24 24" aria-hidden="true">'+(icons[name]||icons.chart||'<path d="M4 20h16M6 18V9m6 9V4m6 14v-6"/>')+'</svg>';
const button=(text,ico,act,primary=false,extra='')=>'<button type="button" class="kr-btn '+(primary?'primary ':'')+extra+'" data-action="'+act+'">'+icon(ico)+esc(text)+'</button>';
const cell=(x,cls='',raw=false)=>({x,cls,raw});
const raw=(x,cls='')=>cell(x,cls,true);
const money=(n,den=null)=>cell(den===null?amt(n,false,false):pc(pct(n,den)), 'num');
const num=x=>cell(x,'num');
const group=(s,v,d,children,variance=null)=>({section:s,amount:v,den:d,children,variance});
function table(headers,rows,totals=null,opts={}){
 const th=headers.map(h=>'<th scope="col">'+esc(h)+'</th>').join('');
 const cells=r=>r.map(x=>{const v=(typeof x==='object'&&x!==null)?x:cell(x);return '<td class="'+esc(v.cls||'')+'">'+(v.raw?v.x:esc(v.x))+'</td>'}).join('');
 return '<div class="kr-table-scroll" tabindex="0" aria-label="Scrollable report table"><table class="kr-table '+(opts.class||'')+'" data-export-table><thead>'+ (opts.groupHeader||'') +'<tr>'+th+'</tr></thead><tbody>'+rows.map(r=>'<tr>'+cells(r)+'</tr>').join('')+'</tbody>'+(totals?'<tfoot><tr>'+cells(totals)+'</tr></tfoot>':'')+'</table></div>';
}
function card(title,body,extra='',action=''){return '<section class="kr-card '+extra+'"><div class="kr-card-head"><h2>'+esc(title)+'</h2>'+action+'</div>'+body+'</section>'}
function layout(cls,...cards){return '<div class="kr-grid '+cls+'">'+cards.join('')+'</div>'}
function chart(title,labels,series,opts={}){
 const config={labels,series,unit:opts.unit||'₹ Cr',stack:!!opts.stack,area:!!opts.area,min:opts.min,max:opts.max,labelsOn:!!opts.labelsOn,percent:!!opts.percent,showLegend:opts.legend!==false};
 const legend=config.showLegend?'<div class="kr-chart-legend">'+series.map(s=>'<span><i style="--c:'+s.color+'" class="'+(s.type==='line'?'line':'')+'"></i>'+esc(s.label)+'</span>').join('')+'</div>':'';
 return card(title,'<div class="kr-chart-wrap"><canvas class="kr-chart" role="img" aria-label="'+esc(title)+'" data-chart="'+esc(JSON.stringify(config))+'"></canvas></div>'+legend,'kr-chart-card',opts.badge?'<span class="kr-tag good">'+esc(opts.badge)+'</span>':'');
}
const ser=(label,color,values,type='bar',dash=false)=>({label,color,values,type,dash});
function donut(title,items,center,sub,opts={}){
 let total=sum(items.map(x=>Math.abs(x[1]))),pos=0,grad=[];
 items.forEach((x,i)=>{let next=pos+(total?Math.abs(x[1])/total*100:0);if(next>pos)grad.push((x[2]||P[i%P.length])+' '+pos.toFixed(3)+'% '+Math.max(pos,next-.28).toFixed(3)+'%, white '+Math.max(pos,next-.28).toFixed(3)+'% '+next.toFixed(3)+'%');pos=next});
 let legend=items.map((x,i)=>'<div class="kr-donut-row"><i style="--c:'+(x[2]||P[i%P.length])+'"></i><span>'+esc(x[0])+'</span><b>'+esc(opts.count?no(x[1]):amt(x[1],true))+'</b><strong>'+pc(pct(Math.abs(x[1]),total))+'</strong></div>').join('');
 return card(title,'<div class="kr-donut-block"><div class="kr-donut" style="--ring:'+(grad.length?'conic-gradient('+grad.join(',')+')':'#e4ebf5')+'" role="img" aria-label="'+esc(title)+'"><div><strong>'+esc(center)+'</strong><small>'+esc(sub)+'</small></div></div><div class="kr-donut-legend">'+legend+'</div></div>'+(opts.note?'<small class="kr-chart-note">'+esc(opts.note)+'</small>':''),'kr-donut-card');
}
function kpis(items){return '<div class="kr-kpis" style="--n:'+items.length+'">'+items.map(([label,value,change,ico,col,negative])=>'<section class="kr-kpi" style="--tone:'+col+'"><div class="kr-kpi-icon">'+icon(ico)+'</div><div class="kr-kpi-text"><h3>'+esc(label)+'</h3><strong>'+esc(value)+'</strong><span class="'+(negative?'kr-red':'kr-green')+'">'+esc(change)+'</span></div></section>').join('')+'</div>'}
function insight(title,items){return card(title,'<ul class="kr-insights">'+items.map(x=>'<li><i>'+icon('check')+'</i><span>'+esc(x)+'</span></li>').join('')+'</ul>','kr-insight-card')}
function stats(title,items){return card(title,'<dl class="kr-stats">'+items.map(([n,v,c])=>'<div class="'+(c||'')+'"><dt>'+esc(n)+'</dt><dd>'+esc(v)+'</dd></div>').join('')+'</dl>')}
function sectionTable(headers,groups,footerRows,opts={}){
 let content='<div class="kr-table-scroll" tabindex="0"><table class="kr-table kr-statement" data-export-table><thead><tr>'+headers.map(h=>'<th>'+esc(h)+'</th>').join('')+'</tr></thead><tbody>';
 groups.forEach((s,i)=>{
 let id='kr-sec-'+i+'-'+(opts.key||'main');let third=pc(pct(s.amount,s.den));
 content+='<tr class="kr-section"><td><button type="button" class="kr-expand" data-section="'+id+'" aria-expanded="true">'+icon('chevron')+esc(s.section)+'</button></td><td class="num">'+esc(amt(s.amount,false,false))+'</td><td class="num">'+third+'</td>'+(opts.variance?'<td class="num">'+(s.variance==null?'—':delta(s.variance,'% ',s.section==='Operating Expense'))+'</td>':'')+'</tr>';
 s.children.forEach(r=>{content+='<tr data-parent="'+id+'"><td class="kr-indent">'+esc(r[0])+'</td><td class="num">'+esc(amt(r[1],false,false))+'</td><td class="num">'+(opts.childPct===false?'':pc(pct(r[1],s.den)))+'</td>'+(opts.variance?'<td class="num">'+(r[2]===undefined?'—':delta(r[2],'%',s.section==='Operating Expense'))+'</td>':'')+'</tr>'})
 });
 footerRows.forEach(r=>{content+='<tr class="'+(r[3]||'kr-total-row')+'"><td>'+esc(r[0])+'</td><td class="num">'+esc(amt(r[1],false,false))+'</td><td class="num">'+(r[2]===null?'':pc(r[2]))+'</td>'+(opts.variance?'<td class="num">'+(r[4]===undefined?'—':delta(r[4]))+'</td>':'')+'</tr>'});
 return content+'</tbody></table></div>';
}
function bsTotals(rows){
 const a=[2,3,4,5].map(i=>sum(rows.map(r=>r[i]))),assets=sum(a.slice(0,2)),liab=sum(a.slice(2,4)),equity=round(assets-liab);
 return {ca:a[0],nca:a[1],cl:a[2],ncl:a[3],assets,liab,equity,ratio:a[2]?a[0]/a[2]:0,de:equity?liab/equity:0,prev:sum(rows.map(r=>r[6]))};
}
function bsKpi(t,view,filtered=false){
 let note=filtered?'Selected sample segment':'▲ +6.8% vs. Mar’26';
 let cards=[['Total Assets'+(view==='trend'?' (Oct 2026)':''),amt(t.assets,view==='trend'),note,'coins',B],['Total Liabilities'+(view==='trend'?' (Oct 2026)':''),amt(t.liab,view==='trend'),filtered?'Selected sample segment':'▲ +4.1% vs. Mar’26','layers',T],['Total Equity'+(view==='trend'?' (Oct 2026)':''),amt(t.equity,view==='trend'),filtered?'Selected sample segment':'▲ +9.9% vs. Mar’26','bank',V]];
 if(['overview','department','trend'].includes(view))cards.push(['Debt to Equity',t.de.toFixed(2)+'x',filtered?'Selected segment':'▼ 0.06x vs. Mar’26','percent',Y]);
 if(['overview','department'].includes(view))cards.push(['Current Ratio',t.ratio.toFixed(2)+'x',filtered?'Selected segment':'Calculated from sample balances','chart','#2196f4']);
 return kpis(cards);
}
function bsOverview(){
 let t=bsTotals(D.balance.department);
 let assets=sectionTable(['Particulars','Amount (₹)','% of Total'],[
 group('Non-Current Assets',28.4,t.assets,[['Property, Plant & Equipment',17.8],['Right of Use Assets',3.2],['Intangible Assets',2.1],['Capital Work in Progress',1.3],['Other Non-Current Assets',4]]),
 group('Current Assets',18.4,t.assets,[['Inventories',4.2],['Trade Receivables',8.7],['Cash & Bank Balances',3.1],['Short Term Loans & Advances',1.4],['Other Current Assets',1]])
 ],[['Total Assets',t.assets,100]],{key:'assets'});
 let liabilities=sectionTable(['Particulars','Amount (₹)','% of Total'],[
 group('Non-Current Liabilities',12.6,t.assets,[['Term Loans',10.2],['Lease Liabilities',1.4],['Other Long Term Liabilities',1]]),
 group('Current Liabilities',11.6,t.assets,[['Trade Payables',6.2],['Short Term Borrowings',2.1],['Accrued Expenses',1.4],['Other Current Liabilities',1.9]]),
 group('Equity',22.6,t.assets,[['Equity Share Capital',5],['Reserves & Surplus',17.6]])
 ],[['Total Liabilities & Equity',t.assets,100]],{key:'liab'});
 let ratios=table(['Ratio','Current','Previous','Change'],[
 ['Current Ratio',num(t.ratio.toFixed(2)+'x'),num('1.68x'),raw(delta(round(t.ratio-1.68),'x'),'num')],
 ['Debt to Equity',num(t.de.toFixed(2)+'x'),num('1.13x'),raw(delta(round(t.de-1.13),'x',true),'num')],
 ['Total Asset Turnover',num('0.74x'),num('0.71x'),raw('<span class="kr-tag good">▲ +0.03x</span>','num')],
 ['Equity Ratio',num(pc(pct(t.equity,t.assets))),num('46.9%'),raw(delta(pct(t.equity,t.assets)-46.9,' pp'),'num')],
 ['Working Capital (₹)',money(t.ca-t.cl),money(5.9),raw(delta(pct(t.ca-t.cl-5.9,5.9)),'num')]
 ]);
 return bsKpi(t,'overview')+layout('bs-overview',card('Assets',assets,'kr-statement-card'),card('Liabilities & Equity',liabilities,'kr-statement-card'),'<div class="kr-stack">'+donut('Assets Composition',[['PPE & CWIP',19.1,B],['Current Assets',18.4,G],['ROU Assets',3.2,V],['Intangible Assets',2.1,Y],['Other Assets',4,P[4]]],amt(t.assets),'Total Assets')+card('Key Ratios',ratios)+'</div>');
}
function bsDimension(view,filter,amountMode){
 let all=D.balance[view],rows=all.filter(r=>!filter||r[0]===filter||r[1]===filter),t=bsTotals(rows);
 let names=rows.map(r=>view==='project'?r[1]:r[0]),as=rows.map(r=>sum(r.slice(2,4))),li=rows.map(r=>sum(r.slice(4,6))),eq=as.map((v,i)=>round(v-li[i]));
 let trend=D.bsTrend.assets.slice(1).map(v=>round(v*t.assets/46.8));
 let first=view==='department'?chart('Department-wise Total Assets',names,[ser('Current Assets',B,rows.map(r=>r[2])),ser('Non-Current Assets',G,rows.map(r=>r[3]))],{stack:true,labelsOn:true}):view==='cost-center'?donut('Assets Composition (By Cost Center)',rows.map((r,i)=>[r[1]+' – '+r[0],as[i],P[i%P.length]]),amt(t.assets,true),'Total Assets'):chart('Assets, Liabilities & Equity by Project (₹ Cr)',names,[ser('Assets',B,as),ser('Liabilities',G,li),ser('Equity',V,eq)],{labelsOn:true});
 let second=view==='cost-center'?chart('Liabilities vs Equity (By Cost Center)',names,[ser('Liabilities',B,li),ser('Equity',G,eq)],{labelsOn:true}):donut(view==='project'?'Assets Composition (All Selected Projects)':'Assets by Department (₹)',rows.map((r,i)=>[(view==='project'?r[1]+' ':'')+r[0],as[i],P[i%P.length]]),amt(t.assets),'Total Assets');
 let third=view==='project'?chart('Project-wise Net Worth Trend (₹ Cr)',D.months.slice(0,7),[ser('Total Assets',B,D.bsTrend.assets.map(x=>round(x*t.assets/46.8)),'line'),ser('Total Liabilities',G,D.bsTrend.liab.map(x=>round(x*t.liab/24.2)),'line'),ser('Equity',V,D.bsTrend.assets.map((x,i)=>round(x*t.assets/46.8-D.bsTrend.liab[i]*t.liab/24.2)),'line')],{area:true}):chart('Total Assets Trend (Last 6 Months)',D.months.slice(1,7),[ser('Total Assets',B,trend,'line')],{area:true,labelsOn:true,legend:false});
 const isDept=view==='department',isProj=view==='project',den=amountMode==='percent'?t.assets:null;
 const headers=(isDept?['Department']:isProj?['Project Code','Project Name']:['Cost Center Code','Cost Center Name']).concat(['Current Assets','Non-Current Assets','Total Assets','Current Liabilities','Non-Current Liabilities','Total Liabilities','Total Equity'],isProj?['Prev. Assets','Variance (₹)','Variance %']:['Assets %','Liabilities %','Equity %'],isDept?['Current Ratio','Debt to Equity']:[]);
 const tr=rows.map((r,i)=>{let variance=as[i]-r[6];return (isDept?[r[0]]:[r[1],r[0]]).concat([money(r[2],den),money(r[3],den),money(as[i],den),money(r[4],den),money(r[5],den),money(li[i],den),money(eq[i],den)],isProj?[money(r[6],den),money(variance,den),raw(delta(pct(variance,r[6])),'num')]:[raw(delta(pct(variance,r[6])),'num'),raw(delta(r[7]),'num'),raw(delta(r[8]),'num')],isDept?[num((r[4]?r[2]/r[4]:0).toFixed(2)+'x'),num((eq[i]?li[i]/eq[i]:0).toFixed(2)+'x')]:[])});
 let total=(isDept?['Total']:['Total','']).concat([money(t.ca,den),money(t.nca,den),money(t.assets,den),money(t.cl,den),money(t.ncl,den),money(t.liab,den),money(t.equity,den)],isProj?[money(t.prev,den),money(t.assets-t.prev,den),raw(delta(pct(t.assets-t.prev,t.prev)),'num')]:[raw(delta(pct(t.assets-t.prev,t.prev)),'num'),num('—'),num('—')],isDept?[num(t.ratio.toFixed(2)+'x'),num(t.de.toFixed(2)+'x')]:[]);
 let label=isDept?'Department':isProj?'Project':'Cost Center';
 let count=isDept?1:2;
 let groupHeader='<tr class="kr-super-head"><th colspan="'+count+'"></th><th colspan="3">Assets</th><th colspan="3">Liabilities</th><th>Equity</th><th colspan="3">'+(isProj?'Variance':'Variance vs. Mar’26')+'</th>'+(isDept?'<th colspan="2">Key Ratios</th>':'')+'</tr>';
 let action='<div class="kr-segment"><button type="button" data-mode="amount" class="'+(amountMode==='amount'?'on':'')+'">Amount (₹)</button><button type="button" data-mode="percent" class="'+(amountMode==='percent'?'on':'')+'">Amount (%)</button></div>';
 return bsKpi(t,view,!!filter)+layout('triple',first,second,third)+card(label+'-wise Balance Sheet (As of 31 Oct 2026)',table(headers,tr,total,{groupHeader,class:'kr-wide'}),'',action);
}
function bsTrend(range){
 let end=range==='Jun–Oct 2026'?2:0, idx=D.bsTrend.assets.map((x,i)=>i).slice(end), labels=idx.map(i=>D.months[i]),a=idx.map(i=>D.bsTrend.assets[i]),l=idx.map(i=>D.bsTrend.liab[i]),e=a.map((x,i)=>round(x-l[i])),t=bsTotals(D.balance.department);
 let tr=idx.map((i,j)=>[D.months[i],num(a[j].toFixed(2)),j?raw(delta(pct(a[j]-a[j-1],a[j-1])),'num'):num('—'),num(l[j].toFixed(2)),j?raw(delta(pct(l[j]-l[j-1],l[j-1])),'num'):num('—'),num(e[j].toFixed(2)),j?raw(delta(pct(e[j]-e[j-1],e[j-1])),'num'):num('—'),num((l[j]/e[j]).toFixed(2)+'x')]);
 return bsKpi(t,'trend')+layout('triple',chart('Total Assets – Trend',labels,[ser('Total Assets',B,a,'line')],{area:true,labelsOn:true,legend:false}),chart('Total Liabilities – Trend',labels,[ser('Total Liabilities',G,l,'line')],{area:true,labelsOn:true,legend:false}),chart('Total Equity – Trend',labels,[ser('Total Equity',V,e,'line')],{area:true,labelsOn:true,legend:false}))+layout('bs-trend-bottom',card('Balance Sheet Trend – Monthly Summary',table(['Period','Total Assets (₹ Cr)','Δ vs. Prev.','Total Liabilities (₹ Cr)','Δ vs. Prev.','Total Equity (₹ Cr)','Δ vs. Prev.','Debt to Equity'],tr,null,{class:'kr-compact'})),donut('Assets & Liabilities Composition (Oct 2026)',[['Property, Plant & Equipment',17.8,B],['Current Assets',18.4,G],['Right of Use Assets',3.2,V],['Intangible Assets',2.1,Y],['Other Assets',5.3,P[5]]],amt(t.assets,true),'Total Assets'),insight('Key Insights',['Total assets increased by 6.8% (₹ 3.0 Cr) vs. March 2026.','Total liabilities increased by 4.1% vs. March 2026.','Equity strengthened to ₹ 22.60 Cr.','Debt to equity improved to 1.07x.']));
}
function cashTotals(rows){let [op,inv,fin]=[2,3,4].map(i=>sum(rows.map(r=>r[i])));return {op,inv,fin,net:sum([op,inv,fin])}}
function cashKpi(t,view,filter=false){let cr=view==='trend',note=filter?(view==='trend'?'Full-year sample incl. forecast':'Selected sample segment'):null;return kpis([
 ['Net Cash from Operations',amt(t.op,cr),note||'▲ +12.5% vs. previous period','coins',B],
 ['Net Cash from Investing',amt(t.inv,cr),note||'▼ −8.7% vs. previous period','layers',T,true],
 ['Net Cash from Financing',amt(t.fin,cr),note||'▲ +25.0% vs. previous period','bank',V],
 ['Net Change in Cash',amt(t.net,cr),note||'▲ +14.3% vs. previous period','wallet',Y]
])}
function cashSeries(n=7,scale=1){
 let x=[D.cashTrend.op.slice(0,n),D.cashTrend.inv.slice(0,n),D.cashTrend.fin.slice(0,n)].map(a=>a.map(v=>round(v*scale)));
 let running=0,net=x[0].map((v,i)=>{running=round(running+v+x[1][i]+x[2][i]);return running});
 return {op:x[0],inv:x[1],fin:x[2],net};
}
function cashChart(title,t=null){let d=cashSeries(7);if(t){for(const key of ['op','inv','fin']){let base=sum(d[key]);d[key]=d[key].map(x=>round(x*t[key]/base));d[key][6]=round(t[key]-sum(d[key].slice(0,6)))}let running=0;d.net=d.op.map((x,i)=>{running=round(running+x+d.inv[i]+d.fin[i]);return running})}return chart(title,D.months.slice(0,7),[ser('Operating CF',B,d.op),ser('Investing CF',R,d.inv),ser('Financing CF',G,d.fin),ser('Net Change in Cash',N,d.net,'line')],{stack:true});}
function cashOverview(){
 let t=cashTotals(D.cash.department);
 let body=sectionTable(['Particulars','Amount (₹)','% of Total'],[
 group('A. Cash Flow from Operating Activities',t.op,t.net,[['Cash Receipts from Customers',28.4],['Cash Paid to Suppliers & Employees',-12.9],['Operating Expenses Paid',-2.9],['Income Tax Paid',-1.8]]),
 group('B. Cash Flow from Investing Activities',t.inv,t.net,[['Purchase of Property, Plant & Equipment',-3.4],['Purchase of Intangible Assets',-.6],['Investment in Subsidiaries / Others',-.2]]),
 group('C. Cash Flow from Financing Activities',t.fin,t.net,[['Proceeds from Long-term Borrowings',4],['Repayment of Borrowings',-1.2],['Interest Paid',-.2],['Dividend Paid',-.1]])
 ],[['Net Change in Cash & Cash Equivalents (A+B+C)',t.net,100],['Opening Cash & Cash Equivalents',5.4,null,'kr-normal-row'],['Closing Cash & Cash Equivalents',round(5.4+t.net),null,'kr-green-total']],{key:'cash',childPct:false});
 let mix=donut('Cash Flow Composition (YTD)',[['Operating Activities',t.op,B],['Investing Activities',t.inv,R],['Financing Activities',t.fin,G]],amt(t.net,true),'Net Change in Cash',{note:'Shares of absolute movements; investing is an outflow.'});
 return cashKpi(t,'overview')+layout('summary-layout',card('Cash Flow Statement (YTD Apr – Oct 2026)',body,'kr-statement-card'),'<div class="kr-stack">'+layout('summary-top',cashChart('Cash Flow Trend (Monthly)'),insight('Key Insights',['Positive operating cash flow of ₹ 10.80 Cr, up 12.5% vs. previous period.','Investing cash outflow of ₹ 4.20 Cr, mainly from PPE purchases.','Financing cash inflow of ₹ 2.50 Cr from borrowings.','Net cash increased by ₹ 9.10 Cr, closing at ₹ 14.50 Cr.']))+layout('summary-bottom',mix,stats('Cash Position Summary',[['Opening Cash Balance',amt(5.4,true)],['Net Change in Cash',amt(t.net,true),'kr-blue-stat'],['Closing Cash Balance',amt(t.net+5.4,true),'kr-green-stat']]))+'</div>');
}
function cashDimension(view,filter){
 let rows=D.cash[view].filter(r=>!filter||r[0]===filter||r[1]===filter),t=cashTotals(rows),nets=rows.map(r=>sum(r.slice(2,5))),names=rows.map(r=>view==='project'?r[1]:r[0]);
 let label=view==='department'?'Department':view==='cost-center'?'Cost Center':'Project';
 let bars=chart('Cash Flow by '+label+' (YTD)',names,[ser('Operating CF',B,rows.map(r=>r[2])),ser('Investing CF',R,rows.map(r=>r[3])),ser('Financing CF',G,rows.map(r=>r[4]))],{labelsOn:true});
 let mix=donut('Net Change in Cash by '+label,rows.map((r,i)=>[(view==='project'?r[1]+' ':'')+r[0],nets[i],P[i%P.length]]),amt(t.net,true),'Net Change in Cash',{note:nets.some(x=>x<0)?'Shares of absolute net movements; table preserves signs.':''});
 let tend=view==='department'?chart('Operating Cash Trend by Department',D.months.slice(0,7),rows.map((r,i)=>ser(r[0],P[i%P.length],D.cashTrend.op.slice(0,7).map((x,i)=>round(sum(D.cashTrend.op.slice(0,i+1))*r[2]/10.8)),'line')),{area:false}):view==='cost-center'?cashChart('Cash Flow Trend (Cost Center View)',t):chart('Cash Flow Trend by Project Portfolio',D.months.slice(0,7),[ser('Net Change in Cash',B,cashSeries(7).net.map(v=>round(v*t.net/9.1)),'line')],{area:true,labelsOn:true});
 let headers=(view==='department'?['Department']:view==='project'?['Project Code','Project Name']:['Cost Center Code','Cost Center Name']).concat(['Operating CF (₹)','Investing CF (₹)','Financing CF (₹)','Net Change in Cash (₹)'],view==='project'?['Variance %','Project Status']:['Share %','Variance %']);
 let tr=rows.map((r,i)=>(view==='department'?[r[0]]:[r[1],r[0]]).concat([money(r[2]),money(r[3]),money(r[4]),cell(amt(nets[i],false,false),'num kr-highlight')],view==='project'?[raw(delta(r[5]),'num'),raw(status(r[6]))]:[num(pc(pct(nets[i],t.net))),raw(delta(r[5]),'num')]));
 let tot=(view==='department'?['Total']:['Total','']).concat([money(t.op),money(t.inv),money(t.fin),cell(amt(t.net,false,false),'num kr-highlight')],view==='project'?[num('—'),num('—')]:[num(t.net?'100.0%':'—'),num('—')]);
 return cashKpi(t,view,!!filter)+layout('triple',bars,mix,tend)+card(label+'-wise Cash Flow Statement (YTD Apr–Oct)',table(headers,tr,tot,{class:'kr-wide'}));
}
function cashTrend(period){
 let n=period==='YTD (Apr – Oct)'?7:12,d=cashSeries(n),labels=D.months.slice(0,n),net=d.op.map((x,i)=>sum([x,d.inv[i],d.fin[i]])),t={op:sum(d.op),inv:sum(d.inv),fin:sum(d.fin),net:sum(net)};
 const prevs=[d.op,d.inv,d.fin,net].map(a=>a.map(x=>round(x*.88)));
 function line(title,key,vals,col,i){return chart(title,labels,[ser('FY 2026–27 sample',col,vals,'line'),ser(i===3?'Illustrative Target':'Previous period sample',col,prevs[i],'line',true)],{area:true,legend:true})}
 let cash=5.4,tr=labels.map((m,i)=>{let start=cash;cash=round(cash+net[i]);return [m+(i>=7?' (F)':''),money(d.op[i]),money(d.inv[i]),money(d.fin[i]),money(net[i]),money(start),money(cash),raw(delta(pct(net[i]-prevs[3][i],Math.abs(prevs[3][i]))),'num')]});
 return cashKpi(t,'trend',n===12)+layout('quad',line('Operating Cash Flow Trend','op',d.op,B,0),line('Investing Cash Flow Trend','inv',d.inv,R,1),line('Financing Cash Flow Trend','fin',d.fin,G,2),line('Net Change in Cash Trend','net',net,V,3))+layout('trend-detail',card('Cash Flow Trend – Monthly Summary'+(n===12?' (Nov–Mar forecast sample)':''),table(['Month','Operating CF (₹)','Investing CF (₹)','Financing CF (₹)','Net Change in Cash (₹)','Opening Cash (₹)','Closing Cash (₹)','Variance %'],tr,['Total',money(t.op),money(t.inv),money(t.fin),money(t.net),money(5.4),money(cash),num('—')],{class:'kr-compact'})),insight('Key Insights',['Net cash change: '+amt(t.net,true)+' across the selected sample period.','Operating cash inflows total '+amt(t.op,true)+'.','Investing cash outflow totals '+amt(t.inv,true)+'.','Financing cash inflow totals '+amt(t.fin,true)+'.','Closing cash balance: '+amt(cash,true)+'.']));
}
function opOverview(){
 let rev=16.8,exp=11.9,profit=4.9, margin=pct(profit,rev);
 let body=sectionTable(['Particulars','Amount (₹)','% of Revenue','vs. Prev. Period'],[
 group('Operating Revenue',rev,rev,[['Service Revenue',12.65,6.2],['Product Revenue',3.15,4.1],['Other Operating Income',1,2]],5.6),
 group('Operating Expense',exp,rev,[['Employee Cost',5.01,4.4],['Subcontracting / Resource Cost',2.71,4.2],['Operating & Administrative Cost',1.86,3.3],['Sales & Marketing',1.7,6.3],['Other Expenses',.62,-48.3]],4.8)
 ],[['Operating Profit (before D&A)',profit,margin,'kr-green-total',7.1],['Depreciation & Amortization',.6,pct(.6,rev),'kr-normal-row',2.6],['Finance Cost',.4,pct(.4,rev),'kr-normal-row',1.8],['Profit Before Tax (PBT)',3.9,pct(3.9,rev),'kr-total-row',8.5]],{key:'op',variance:true});
 let revenue=[9.4,10.2,11.3,12.2,13.4,14.8,16.8],expenses=[8.1,8.6,9.4,9.8,10.2,11,11.9],p=revenue.map((v,i)=>round(v-expenses[i]));
 return kpis([['Operating Revenue',amt(rev),'▲ +5.6% vs. previous period','coins',B],['Operating Expense',amt(exp),'▲ +4.8% vs. previous period','layers',T,true],['Operating Profit',amt(profit),'▲ +7.1% vs. previous period','chart',V],['Operating Margin',pc(margin),'▲ +0.4 pp vs. previous period','percent',Y]])+layout('summary-layout',card('Operational Financial Summary (YTD Apr – Oct 2026)',body,'kr-statement-card'),'<div class="kr-stack">'+layout('summary-top',chart('Revenue vs Expense Trend (Cumulative)',D.months.slice(0,7),[ser('Revenue',B,revenue),ser('Expense','#b695f4',expenses),ser('Operating Profit',G,p,'line')]),insight('Key Operational Insights',['Operating revenue increased by 5.6% (₹ 0.90 Cr) vs. previous period.','Operating expense growth of 4.8% is lower than revenue growth.','Operating profit improved by 7.1%.','Operating margin is 29.2%, up by 0.4 percentage points.']))+layout('summary-bottom',donut('Revenue Mix (YTD)',[['Service Revenue',12.65,B],['Product Revenue',3.15,V],['Other Operating Income',1,G]],amt(rev,true),'Total Revenue'),stats('Operating Metrics',[['Operating Margin','29.2%'],['Expense to Revenue Ratio','70.8%'],['Resource Utilization','86.4%'],['Billable Utilization','78.9%'],['DSO (Days Sales Outstanding)','42 Days'],['DPO (Days Payable Outstanding)','36 Days']]))+'</div>');
}
function opDepartment(filter){
 let rows=D.operational.department.filter(r=>!filter||r[0]===filter),projects=sum(rows.map(r=>r[1])),tasks=sum(rows.map(r=>r[2])),done=sum(rows.map(r=>r[3])),ontime=mean(rows.map(r=>r[4])),util=mean(rows.map(r=>r[5])),eff=mean(rows.map(r=>r[6]));
 let m=['Projects Active','Tasks Completed','On-Time Delivery','Resource Utilization','Operational Efficiency'],values=[no(projects),no(done),pc(ontime),pc(util),pc(eff)],notes=['▲ +12.9%','▲ +14.2%','▲ +3.8 pp','▲ +4.1 pp','▲ +2.9 pp'];
 let tr=rows.map(r=>[r[0],num(no(r[1])),num(no(r[2])),num(no(r[3])),num(pc(pct(r[3],r[2]))),num(pc(r[4])),num(pc(r[5])),num(pc(r[6]))]);
 return kpis(m.map((x,i)=>[x,values[i],filter?'Selected department':notes[i],['users','check','target','clock','chart'][i],[B,T,V,Y,B][i]]))+layout('double',chart('Task Completion by Department',rows.map(r=>r[0]),[ser('Completed',B,rows.map(r=>r[3])),ser('Pending','#b99bf4',rows.map(r=>r[2]-r[3]))],{stack:true,unit:'Tasks'}),donut('Department-wise Workload',rows.map((r,i)=>[r[0],r[2],P[i%P.length]]),no(tasks),'Tasks',{count:true}))+card('Department-wise Operational Performance',table(['Department','Projects','Tasks Assigned','Tasks Completed','Completion %','On-Time %','Resource Util. %','Operational Efficiency %'],tr,['Total / Average',num(no(projects)),num(no(tasks)),num(no(done)),num(pc(pct(done,tasks))),num(pc(ontime)),num(pc(util)),num(pc(eff))],{class:'kr-wide'}));
}
function opCost(filter){
 let rows=D.operational['cost-center'].filter(r=>!filter||r[0]===filter),active=sum(rows.map(r=>r[2])),done=sum(rows.map(r=>r[3])),sla=mean(rows.map(r=>r[4])),util=mean(rows.map(r=>r[5])),eff=mean(rows.map(r=>r[6]));
 let tr=rows.map(r=>[r[0],r[1],num(no(r[2])),num(no(r[3])),num(pc(pct(r[3],r[2]))),num(pc(r[4])),num(pc(r[5])),num(pc(r[6]))]);
 return kpis([['Active Work Items',no(active),filter?'Selected cost center':'▲ +8.6%','coins',B],['Completed Items',no(done),filter?'Selected cost center':'▲ +11.9%','check',T],['SLA Compliance',pc(sla),'▲ +2.8 pp','clock',V],['Resource Utilization',pc(util),'▲ +4.6 pp','users',Y],['Operational Efficiency',pc(eff),'▲ +3.2 pp','chart',B]])+layout('double',chart('Cost Center – Operational Performance',rows.map(r=>r[0]),[ser('Completion %',B,rows.map(r=>pct(r[3],r[2]))),ser('SLA Compliance %','#b99bf4',rows.map(r=>r[4])),ser('Resource Utilization %',G,rows.map(r=>r[5]),'line')],{unit:'%',percent:true,min:70,max:100}),donut('Workload by Cost Center',rows.map((r,i)=>[r[0]+' '+r[1],r[2],P[i%P.length]]),no(active),'Work Items',{count:true}))+card('Cost Center-wise Operational Performance',table(['Cost Center','Description','Active Items','Completed Items','Completion %','SLA Compliance %','Resource Util. %','Operational Efficiency %'],tr,['Total / Average','—',num(no(active)),num(no(done)),num(pc(pct(done,active))),num(pc(sla)),num(pc(util)),num(pc(eff))]));
}
function opProject(filter){
 let rows=D.operational.project.filter(r=>!filter||r[0]===filter),counts=filter?['On Track','At Risk','Delayed'].map(x=>rows.filter(r=>r[3]===x).length):[32,7,3],total=sum(counts),health=filter?mean(rows.map(r=>r[7])):92.1,progress=mean(rows.map(r=>r[4]));
 let tr=rows.map(r=>[r[0],r[1],r[2],raw(status(r[3])),num(pc(r[4],0)),r[5],r[6],raw('<span class="kr-tag '+(r[7]>=90?'good':'warn')+'">'+pc(r[7])+'</span>','num')]);
 let trend=filter?[health-3.7,health-3,health-2,health-1.3,health-.6,health-.2,health]:[88.4,89.1,90.2,90.8,91.5,91.9,92.1];
 return kpis([['Total Projects',no(total),filter?'Selected project':'▲ +10.5%','users',B],['On Track',no(counts[0]),'('+pc(pct(counts[0],total))+')','check',T],['At Risk',no(counts[1]),'('+pc(pct(counts[1],total))+')','target',V],['Delayed',no(counts[2]),'('+pc(pct(counts[2],total))+')','clock',Y],['Avg. Project Health',pc(health),'▲ +3.7 pp','target',B]])+layout('double',donut('Project Status Distribution',[['On Track',counts[0],G],['At Risk',counts[1],Y],['Delayed',counts[2],R]],no(total),'Projects',{count:true}),chart('Project Health Trend',D.months.slice(0,7),[ser('Project Health',B,trend,'line')],{unit:'%',percent:true,area:true,labelsOn:true,min:Math.min(80,Math.floor((Math.min(...trend)-1)/5)*5),max:100,legend:false}))+card('Project-wise Operational Performance',table(['Project Code','Project Name','Department','Status','Progress %','Planned End','Actual / Forecast End','Health %'],tr,[filter?'Selected project':'Portfolio summary',no(total)+' Projects','—',pc(pct(counts[0],total))+' On Track',pc(progress,0),'—','—',pc(health)],{class:'kr-wide'})+(filter?'':'<small class="kr-chart-note">Five illustrative project records; status counts and health represent a 42-project portfolio. Progress is the mean of the five displayed records.</small>'));
}
function opTrend(range){
 let idx=D.months.slice(0,7).map((_,i)=>i).slice(range==='Jun–Oct 2026'?2:0),labels=idx.map(i=>D.months[i]),rows=D.operational.trend,colors=[B,G,V,Y,'#58a4e9'];
 let last=rows.map(r=>r[1][6]),first=rows.map(r=>r[1][idx[0]]);
 let tr=rows.map((r,i)=>[r[0],...idx.map(j=>num(i===4?r[1][j].toFixed(1):pc(r[1][j]))),num(i===4?mean(idx.map(j=>r[1][j])).toFixed(1):pc(mean(idx.map(j=>r[1][j])))),raw(i===4?'<span class="kr-tag good">−'+Math.abs(last[i]-first[i]).toFixed(1)+' Days</span>':delta(last[i]-first[i],' pp'),'num')]);
 return kpis(rows.map((r,i)=>[i===4?'Process Cycle Time':r[0].replace(' %',''),i===4?last[i].toFixed(1)+' Days':pc(last[i]),i===4?'▼ −'+pc(pct(first[i]-last[i],first[i])):'▲ +'+(last[i]-first[i]).toFixed(1)+' pp',['coins','check','clock','users','clock'][i],[B,T,V,Y,B][i]]))+layout('op-trend',chart('Operational Metrics Trend',labels,rows.slice(0,4).map((r,i)=>ser(r[0],colors[i],idx.map(j=>r[1][j]),'line')),{unit:'%',percent:true,min:80,max:100}),insight('Trend Summary (YTD)',rows.map((r,i)=>i===4?'Process cycle time reduced from '+first[i].toFixed(1)+' to '+last[i].toFixed(1)+' days.':r[0].replace(' %','')+' improved by '+(last[i]-first[i]).toFixed(1)+' percentage points ('+pc(first[i])+' → '+pc(last[i])+').')))+card('Operational Metrics – Monthly Summary',table(['Metric',...labels,'Period Avg.','Change'],tr));
}
function field(label,values,key,value){return '<label class="kr-field"><span>'+esc(label)+'</span><select name="'+key+'" aria-label="'+esc(label)+'">'+values.map(([v,n])=>'<option value="'+esc(v)+'"'+(v===value?' selected':'')+'>'+esc(n)+'</option>').join('')+'</select></label>'}
const staticField=(label,val)=>field(label,[[val,val]],label,val);
function filters(family,view,filter,range){
 let common=family==='balance-sheet'?(view==='trend'?staticField('Date Range','Apr 2026 – Oct 2026'):staticField('As of Date','31 Oct 2026')):staticField('Financial Year','FY 2026–27');
 if(family==='balance-sheet'&&view!=='overview'&&view!=='trend')common+=staticField('Financial Year','FY 2026–27');
 if(view==='trend'&&family==='cash-flow')common+=field('Period',[['FY (Apr – Mar)','Apr 2026 – Mar 2027'],['YTD (Apr – Oct)','YTD (Apr – Oct)']],'range',range);
 else if(view==='trend'&&family==='balance-sheet')common+=field('Period',[['Apr–Oct 2026','Monthly (Apr – Oct)'],['Jun–Oct 2026','Monthly (Jun – Oct)']],'range',range);
 else if(view==='trend'&&family==='operational')common+=field('Period',[['Apr–Oct 2026','YTD (Apr – Oct)'],['Jun–Oct 2026','Jun – Oct 2026']],'range',range);
 else if(family!=='balance-sheet')common+=staticField('Period','YTD (Apr – Oct)');
 common+=staticField('Company',company[0]);
 if(view==='overview'&&family==='balance-sheet')common+=staticField('Department','All Departments')+staticField('Cost Center','All Cost Centers')+staticField('Project','All Projects');
 if(['department','cost-center','project'].includes(view)){
  let label={department:'Department','cost-center':'Cost Center',project:'Project'}[view],rows=family==='balance-sheet'?D.balance[view]:family==='cash-flow'?D.cash[view]:D.operational[view],choices=rows.map(r=>family==='operational'?(view==='department'?[r[0],r[0]]:[r[0],r[0]+' – '+r[1]]):[r[1]||r[0],r[1]?r[1]+' – '+r[0]:r[0]]);
  common+=field(label,[['','All '+(view==='cost-center'?'Cost Centers':label+'s')],...choices],'filter',filter);
 }
 if(family==='balance-sheet'&&view==='department')common+=staticField('View','Consolidated');
 if(view==='project'&&family!=='operational')common+=staticField('Project Status','All Sample Projects');
 if(family==='cash-flow'&&view!=='project'||family==='balance-sheet'&&view==='trend'||family==='operational'&&view==='overview')common+=staticField('Currency','INR (₹)');
 if(family==='operational'&&view!=='overview')common+=staticField('Metric Set',view==='project'?'Project Operations':'Operations Overview');
 return '<form class="kr-filters" data-filter-form>'+common+'<div class="kr-filter-actions">'+button('Apply','filter','apply',true)+button('Reset','refresh','reset')+'</div></form>';
}
function body(family,view,filter,range,mode){
 if(family==='balance-sheet')return view==='overview'?bsOverview():view==='trend'?bsTrend(range):bsDimension(view,filter,mode);
 if(family==='cash-flow')return view==='overview'?cashOverview():view==='trend'?cashTrend(range):cashDimension(view,filter);
 return view==='overview'?opOverview():view==='department'?opDepartment(filter):view==='cost-center'?opCost(filter):view==='project'?opProject(filter):opTrend(range);
}
const description={
 'balance-sheet':'Statement of financial position showing Assets, Liabilities and Equity as of the selected date.',
 'cash-flow':'Statement of cash inflows and outflows from operating, investing and financing activities for the selected period.',
 operational:'Key operational financial reports to monitor day-to-day business performance and efficiency.'
};
function renderPage(family,view,filter,range,mode,href){
 let name=familyNames[family],title=name+(view==='overview'?'':' – '+viewNames[view]),crumb='Reports <i>›</i> '+(family==='operational'?'': 'Financial Reports <i>›</i> ')+esc(name)+(view==='overview'?'':' <i>›</i> '+esc(viewNames[view]));
 let tab='<nav class="kr-tabs" aria-label="Report views">'+views.map((v,i)=>'<a class="kr-tab '+(v===view?'active':'')+'" data-kan-full-page="true" href="'+esc(href(family,v))+'"'+(v===view?' aria-current="page"':'')+'>'+icon(viewIcons[i])+esc(v==='overview'?name:viewNames[v])+'</a>').join('')+'</nav>';
 let heading='<header class="kr-heading"><div class="kr-heading-left"><a class="kr-back" data-kan-full-page="true" aria-label="Report overview" title="Report overview" href="'+esc(href(family,'overview'))+'">'+icon('back')+'</a><div><div class="kr-breadcrumb">'+crumb+'</div><h1>'+esc(title)+'</h1><p>'+esc(description[family])+'</p></div></div><div class="kr-actions">'+button('Save View','bookmark','save')+button('Schedule','calendar','schedule')+button('Export','download','export')+button('Share','share','share',true)+'</div></header>';
 return heading+tab+filters(family,view,filter,range)+body(family,view,filter,range,mode)+'<p class="kr-footnote">Illustrative mock-up data · INR · UI preview only; no live ERP ledger or operational records are queried.</p>';
}
// Canvas charts; local, dependency-free. Data labels and axes adapt to container width.
function draw(canvas){
 const c=JSON.parse(canvas.dataset.chart),ctx=canvas.getContext('2d');if(!ctx)return;
 let w=canvas.clientWidth,h=canvas.clientHeight;if(w<10||h<10)return;
 let dpr=Math.min(g.devicePixelRatio||1,2);canvas.width=Math.round(w*dpr);canvas.height=Math.round(h*dpr);ctx.setTransform(dpr,0,0,dpr,0,0);ctx.clearRect(0,0,w,h);
 let bars=c.series.filter(s=>s.type!=='line'),lines=c.series.filter(s=>s.type==='line'),values=c.series.flatMap(s=>s.values).filter(Number.isFinite);
 let vmin=Math.min(...values),vmax=Math.max(...values);
 if(c.stack&&bars.length){for(let i=0;i<c.labels.length;i++){let bv=bars.map(s=>s.values[i]||0);vmin=Math.min(vmin,sum(bv.filter(v=>v<0)));vmax=Math.max(vmax,sum(bv.filter(v=>v>0)))}}
 let min=c.min??(bars.length?Math.min(0,vmin):Math.max(vmin<0?-Infinity:0,vmin-(vmax-vmin)*.25)),max=c.max??(vmax+(vmax-vmin||Math.abs(vmax)||1)*.13);
 if(max<=min)max=min+1;
 let span=max-min,rough=span/5,pow=10**Math.floor(Math.log10(rough)),step=[1,2,2.5,5,10].map(v=>v*pow).find(v=>v>=rough)||10*pow;
 if(c.min===undefined)min=Math.floor(min/step)*step;if(c.max===undefined)max=Math.ceil(max/step)*step;if(max<=min)max=min+step;
 let left=w<300?35:43,right=12,top=15,bottom=c.labels.length>9?27:30,pw=w-left-right,ph=h-top-bottom,xd=pw/c.labels.length;
 let X=i=>left+xd*(i+.5),Y=v=>top+(max-v)/(max-min)*ph;
 let zero=Y(Math.max(min,Math.min(max,0)));
 ctx.font='11px "Segoe UI",Arial';ctx.textAlign='right';ctx.textBaseline='middle';ctx.fillStyle='#687b99';
 let tickCount=0;for(let v=min;v<=max+step*.15&&tickCount<10;v+=step,tickCount++){
  let y=Y(v);ctx.beginPath();ctx.strokeStyle=Math.abs(v)<1e-8?'#b3c1d6':'#edf1f8';ctx.lineWidth=1;ctx.moveTo(left,y);ctx.lineTo(w-right,y);ctx.stroke();ctx.fillText((Math.abs(v)<1e-8?0:Number(v.toFixed(2))).toLocaleString('en-IN')+(c.percent?'%':''),left-5,y);
 }
 ctx.textAlign='center';ctx.textBaseline='top';let every=w<300&&c.labels.length>6?2:1;
 c.labels.forEach((lab,i)=>{if(i%every===0||i===c.labels.length-1){let tx=lab.length>13&&xd<80?lab.slice(0,12)+'…':lab;ctx.fillStyle='#3a4b66';ctx.fillText(tx,X(i),h-bottom+10)}});
 if(c.unit&&!c.percent&&w>320){ctx.save();ctx.translate(10,top+ph/2);ctx.rotate(-Math.PI/2);ctx.textAlign='center';ctx.fillStyle='#51617a';ctx.fillText(c.unit,0,0);ctx.restore()}
 let marks=[],positive=Array(c.labels.length).fill(0),negative=Array(c.labels.length).fill(0),bw=Math.min(32,xd*.72/Math.max(c.stack?1:bars.length,1));
 bars.forEach((s,j)=>s.values.forEach((v,i)=>{if(!Number.isFinite(v))return;let a=c.stack?(v>=0?positive[i]:negative[i]):Math.max(min,Math.min(max,0)),b=c.stack?a+v:v;if(c.stack){if(v>=0)positive[i]=b;else negative[i]=b;}let px=X(i)+(c.stack?0:(j-(bars.length-1)/2)*bw)-bw*.43,y1=Y(Math.max(a,b)),y2=Y(Math.min(a,b));ctx.fillStyle=s.color;ctx.fillRect(px,y1,bw*.86,Math.max(1,y2-y1));marks.push({x:px+bw*.43,y:Y(b),label:c.labels[i]+' · '+s.label,value:v});if(c.labelsOn&&!c.stack&&w>300&&c.labels.length<8){ctx.fillStyle='#172333';ctx.font='600 10px "Segoe UI",Arial';ctx.textBaseline=v>=0?'bottom':'top';ctx.fillText(Number(v.toFixed(2)),px+bw*.43,v>=0?y1-3:y2+3)} }));
 if(c.stack&&c.labelsOn&&w>300){positive.forEach((v,i)=>{ctx.font='600 10px "Segoe UI",Arial';ctx.fillStyle='#172333';ctx.textBaseline='bottom';ctx.fillText(Number(v.toFixed(2)),X(i),Y(v)-4)})}
 lines.forEach((s,j)=>{let valid=s.values.map((v,i)=>({v,i})).filter(x=>Number.isFinite(x.v));if(!valid.length)return;if(c.area&&!s.dash&&j===0){let gr=ctx.createLinearGradient(0,top,0,h-bottom);gr.addColorStop(0,s.color+'48');gr.addColorStop(1,s.color+'00');ctx.beginPath();ctx.moveTo(X(valid[0].i),Y(min));valid.forEach(x=>ctx.lineTo(X(x.i),Y(x.v)));ctx.lineTo(X(valid[valid.length-1].i),Y(min));ctx.closePath();ctx.fillStyle=gr;ctx.fill()}ctx.setLineDash(s.dash?[4,4]:[]);ctx.beginPath();valid.forEach((x,jj)=>jj?ctx.lineTo(X(x.i),Y(x.v)):ctx.moveTo(X(x.i),Y(x.v)));ctx.strokeStyle=s.color;ctx.lineWidth=s.dash?1.3:2.3;ctx.stroke();ctx.setLineDash([]);valid.forEach(x=>{ctx.beginPath();ctx.arc(X(x.i),Y(x.v),s.dash?2.5:3.4,0,Math.PI*2);ctx.fillStyle='#fff';ctx.fill();ctx.strokeStyle=s.color;ctx.lineWidth=s.dash?1:2;ctx.stroke();marks.push({x:X(x.i),y:Y(x.v),label:c.labels[x.i]+' · '+s.label,value:x.v});if(c.labelsOn&&w>300&&!s.dash&&c.labels.length<9){ctx.fillStyle='#172333';ctx.font='600 10px "Segoe UI",Arial';ctx.textBaseline='bottom';ctx.fillText(Number(x.v.toFixed(2))+(c.percent?'%':''),X(x.i),Y(x.v)-7)}})});
 canvas._marks=marks;canvas.title=c.series.map(s=>s.label+': '+s.values.map(v=>Number(v.toFixed(2))).join(', ')).join(' | ');
 if(!canvas.dataset.bound){canvas.dataset.bound='1';canvas.addEventListener('mousemove',ev=>{let r=canvas.getBoundingClientRect(),x=ev.clientX-r.left,y=ev.clientY-r.top,n=(canvas._marks||[]).map(m=>[Math.hypot(x-m.x,y-m.y),m]).sort((a,b)=>a[0]-b[0])[0];if(n&&n[0]<35)canvas.title=n[1].label+': '+n[1].value.toFixed(2)+' '+(c.percent?'%':c.unit)})}
}
// On a native report page open only the ancestors of the installed family link.
 // The installer need not rewrite any existing parent Blade condition.
function syncReportSidebar(root,doc){
 if(root.dataset.mode!=='laravel'||!familyNames[root.dataset.family]||!root.dataset.base)return false;
 const sidebar=doc.getElementById('sidebar');
 if(!sidebar)return false;
 let expected;
 try{expected=new URL(root.dataset.base.replace(/\/$/,'')+'/'+root.dataset.family+'/overview',doc.baseURI);}
 catch{return false;}
 const links=Array.from(sidebar.querySelectorAll('a.kan-subnav-link[data-kan-full-page]')).filter(a=>{
  try{const u=new URL(a.getAttribute('href'),doc.baseURI);return u.origin===expected.origin&&u.pathname.replace(/\/+$/,'')===expected.pathname.replace(/\/+$/,'');}
  catch{return false;}
 });
 // Avoid guessing if the expected link is absent or duplicated.
 if(links.length!==1)return false;
 const link=links[0],top=link.closest('.kan-nav-item.has-submenu');
 if(!top||!sidebar.contains(top))return false;
 function open(item,toggleSelector){
  if(!item.classList.contains('open'))item.classList.add('open');
  const toggle=Array.from(item.children).find(el=>el.matches(toggleSelector));
  if(toggle)toggle.setAttribute('aria-expanded','true');
 }
 let branch=link.closest('.kan-subnav-nested-item');
 // Existing accordion logic remains responsible for sibling modules.
 while(branch&&top.contains(branch)){
  open(branch,'.kan-subnav-nested-toggle');
  branch=branch.parentElement?.closest('.kan-subnav-nested-item')||null;
 }
 link.classList.add('active');
 link.setAttribute('aria-current','page');
 top.classList.add('active');
 open(top,'.kan-submenu-toggle');
 return true;
}
function mount(root){
 let standalone=root.dataset.mode==='preview',family=root.dataset.family||'balance-sheet',view=root.dataset.view||'overview',filter='',range='',mode='amount',frame;
 const href=(fam,v)=>standalone?'#'+fam+'/'+v:root.dataset.base.replace(/\/$/,'')+'/'+fam+'/'+v;
 function readHash(){if(!standalone)return;let [f,v]=location.hash.slice(1).split('/');family=familyNames[f]?f:'balance-sheet';view=views.includes(v)?v:'overview'}
 function defaultRange(){return family==='cash-flow'?'FY (Apr – Mar)':'Apr–Oct 2026'}
 function storageKey(){return 'kan-reports-demo:'+family+':'+view}
 function load(){filter='';range=defaultRange();mode='amount';try{let saved=JSON.parse(sessionStorage.getItem(storageKey())||'null');if(saved){filter=saved.filter||'';range=saved.range||range;mode=saved.mode==='percent'?'percent':'amount'}}catch{}}
 function update(){if(filter&&['department','cost-center','project'].includes(view)){let rows=family==='balance-sheet'?D.balance[view]:family==='cash-flow'?D.cash[view]:D.operational[view];if(!rows.some(r=>r[0]===filter||r[1]===filter))filter=''}root.innerHTML=renderPage(family,view,filter,range,mode,href);document.title='KAN ERP | '+familyNames[family]+(view==='overview'?'':' – '+viewNames[view]);root.querySelectorAll('a[data-kan-full-page]').forEach(a=>a.addEventListener('click',e=>e.stopPropagation()));queueDraw();document.querySelectorAll('[data-preview-family]').forEach(a=>{a.classList.toggle('active',a.dataset.previewFamily===family);if(a.dataset.previewFamily===family)a.setAttribute('aria-current','page');else a.removeAttribute('aria-current')});}
 function queueDraw(){cancelAnimationFrame(frame);frame=requestAnimationFrame(()=>root.querySelectorAll('canvas.kr-chart').forEach(draw))}
 function toast(s){let t=document.createElement('div');t.className='kr-toast';t.setAttribute('role','status');t.textContent=s;root.append(t);setTimeout(()=>t.remove(),4200)}
 function dialog(title,body,handler){let d=document.createElement('dialog');d.className='kr-dialog';d.innerHTML='<form method="dialog"><header><h2>'+esc(title)+'</h2><button type="button" data-close aria-label="Close">×</button></header><div class="kr-dialog-content">'+body+'</div><footer><button type="button" class="kr-btn" data-close>Cancel</button><button class="kr-btn primary" value="confirm">Continue</button></footer></form>';root.append(d);d.querySelectorAll('[data-close]').forEach(x=>x.addEventListener('click',()=>d.close()));d.querySelector('form').addEventListener('submit',e=>{e.preventDefault();if(handler(d)!==false)d.close()});d.addEventListener('close',()=>d.remove());d.showModal()}
 function csv(){let tables=[...root.querySelectorAll('table[data-export-table]')];if(!tables.length){toast('No tabular records on this view.');return}
 let sanitize=t=>{let v=t.textContent.trim().replace(/\s+/g,' ');if(/^[=+\-@]/.test(v))v="'"+v;return '"'+v.replace(/"/g,'""')+'"'};
 let text=tables.map(tab=>[...tab.rows].map(r=>[...r.cells].map(sanitize).join(',')).join('\r\n')).join('\r\n\r\n');
 let a=document.createElement('a'),url=URL.createObjectURL(new Blob(['\uFEFF'+text],{type:'text/csv;charset=utf-8'}));a.href=url;a.download='KAN-'+family+'-'+view+'-sample.csv';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);toast('Sample CSV downloaded.')}
 root.addEventListener('click',e=>{
  let b=e.target.closest('button');if(!b||!root.contains(b))return;
  if(b.dataset.section){let open=b.getAttribute('aria-expanded')==='true';b.setAttribute('aria-expanded',String(!open));root.querySelectorAll('[data-parent="'+b.dataset.section+'"]').forEach(r=>r.hidden=open);return}
  if(b.dataset.mode){mode=b.dataset.mode;update();return}
  let a=b.dataset.action;if(!a)return;
  if(a==='apply'){let form=root.querySelector('[data-filter-form]');filter=form.elements.filter?.value||'';range=form.elements.range?.value||defaultRange();update();toast('Sample view filters applied.');return}
  if(a==='reset'){filter='';range=defaultRange();mode='amount';try{sessionStorage.removeItem(storageKey())}catch{}update();return}
  if(a==='save'){try{sessionStorage.setItem(storageKey(),JSON.stringify({filter,range,mode}));toast('View saved for this browser session.')}catch{toast('Browser storage is unavailable.')}return}
  if(a==='export'){dialog('Export Report','<label class="kr-dialog-field">Format<select name="format"><option value="csv">CSV (tables)</option><option value="pdf">Print / Save as PDF</option></select></label><p>Exports the sample data displayed in this view.</p>',d=>{if(d.querySelector('select').value==='csv')csv();else {d.close();g.print()}});return}
  if(a==='schedule'){dialog('Schedule Report','<label class="kr-dialog-field">Report name<input required value="'+esc(familyNames[family]+' '+viewNames[view])+'"></label><label class="kr-dialog-field">Frequency<select><option>Weekly</option><option>Monthly</option><option>Daily</option></select></label><label class="kr-dialog-field">Recipient email<input type="email" placeholder="recipient@example.com" required></label><p>Preview only. A live report scheduler and email service are not connected.</p>',()=>{toast('Schedule form validated; no job or email was created.')});return}
  if(a==='share'){dialog('Share Report','<label class="kr-dialog-field">View link<input readonly value="'+esc(location.href)+'"></label><p>Share the view URL, not live financial data.</p>',d=>{let text=d.querySelector('input').value;if(navigator.clipboard?.writeText)navigator.clipboard.writeText(text).then(()=>toast('View URL copied.'),()=>toast('Copy the link manually from the address bar.'));else{d.querySelector('input').select();try{document.execCommand('copy');toast('View URL copied.')}catch{toast('Copy the link manually from the address bar.')}}});return}
 });
 root.addEventListener('submit',e=>{if(e.target.matches('[data-filter-form]')){e.preventDefault();root.querySelector('[data-action=apply]').click()}});
 if(standalone){g.addEventListener('hashchange',()=>{readHash();load();update();g.scrollTo(0,0)});readHash()}
 load();update();if(!standalone)syncReportSidebar(root,document);if(typeof ResizeObserver!=='undefined')new ResizeObserver(queueDraw).observe(root);else g.addEventListener('resize',queueDraw);
}
g.KanReportUI={renderPage,body,bsTotals,cashTotals,cashSeries,familyNames,views,syncReportSidebar};
if(typeof document!=='undefined'){const root=document.getElementById('kan-reports-workspace');if(root&&!root.dataset.ready){root.dataset.ready='1';mount(root)}}
})(typeof window!=='undefined'?window:globalThis);
