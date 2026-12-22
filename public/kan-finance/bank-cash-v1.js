(function(){
'use strict';
const app=document.getElementById('kan-bank-cash'), source=document.getElementById('kan-bank-cash-data');if(!app||!source)return;
const d=JSON.parse(source.textContent), preview=!!d.preview, A=d.accounts||[], T=d.transactions||[], tabs={'overview':'Overview','bank-accounts':'Bank Accounts','cash-accounts':'Cash Accounts','transactions':'Transactions','reconciliation':'Reconciliation','feeds':'Bank Feeds','reports':'Reports'};
const esc=x=>String(x??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const amt=x=>x===null||x===undefined?'—':new Intl.NumberFormat(d.currency==='INR'?'en-IN':'en-US',{style:'currency',currency:d.currency,maximumFractionDigits:2,minimumFractionDigits:Number(x)%100===0?0:2}).format(Number(x)/100);
const num=x=>Number(x||0), sum=(rows,key)=>rows.reduce((a,r)=>a+num(r[key]),0), count=x=>new Intl.NumberFormat('en-IN').format(x);
const date=x=>x?new Date(x+'T00:00:00').toLocaleDateString('en-GB',{day:'2-digit',month:'short',year:'numeric'}):'—';
const iconPaths={bank:'<path d="M3 10h18L12 3 3 10ZM5 10v9m5-9v9m4-9v9m5-9v9M3 20h18"/>',cash:'<rect x="3" y="6" width="18" height="12" rx="2"/><circle cx="12" cy="12" r="3"/><path d="M6 9h1m10 6h1"/>',wallet:'<rect x="3" y="5" width="18" height="15" rx="2"/><path d="M3 9V5l13-3 2 3m3 7h-6a3 3 0 0 0 0 6h6"/><path d="M16 15h.01"/>',up:'<path d="M12 21V3m-7 7 7-7 7 7"/>',down:'<path d="M12 3v18m-7-7 7 7 7-7"/>',transfer:'<path d="M3 7h17l-4-4m4 4-4 4M21 17H4l4-4m-4 4 4 4"/>',overview:'<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 7v10m4-6v6m4-10v10"/>',calendar:'<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m-13 4h3m2 0h3m-8 3h3"/>',check:'<path d="m4 12 5 5L20 6"/>',hour:'<path d="M5 3h14M5 21h14M7 3c0 5 2 7 5 9-3 2-5 4-5 9m10-18c0 5-2 7-5 9 3 2 5 4 5 9"/>',link:'<path d="m9 15 6-6m-7 3-2 2a4 4 0 0 0 6 6l4-4a4 4 0 0 0 0-6m0 2 2-2a4 4 0 0 0-6-6L8 6a4 4 0 0 0 0 6"/>',report:'<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h8M8 11h8M8 15h5"/>',chart:'<path d="M3 3v18h18M7 15l4-5 4 2 5-7"/>',filter:'<path d="M3 4h18l-7 8v7l-4 2v-9Z"/>',refresh:'<path d="M20 7v5h-5M4 17v-5h5m-5 0a8 8 0 0 1 14-5l2 5m-16 0 2 5a8 8 0 0 0 14-5"/>',download:'<path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/>',eye:'<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',star:'<path d="m12 3 2.7 5.5 6 .9-4.3 4.2 1 5.9-5.4-2.8-5.4 2.8 1-5.9-4.3-4.2 6-.9Z"/>',plus:'<path d="M12 4v16M4 12h16"/>',settings:'<circle cx="12" cy="12" r="3"/><path d="M12 3v3m0 12v3M3 12h3m12 0h3M5.6 5.6l2 2m8.8 8.8 2 2m0-12.8-2 2m-8.8 8.8-2 2"/>'};
const ico=(name)=>'<svg class="kb-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'+(iconPaths[name]||iconPaths.report)+'</svg>';
const tabIcons=['overview','bank','cash','transfer','calendar','link','report'];
const safeUrl=u=>{if(!u)return '#';try{const url=new URL(u,location.href);if(url.protocol==='http:'||url.protocol==='https:'||String(u).startsWith('#'))return esc(u);}catch(e){}return '#';};
const current=(page)=>preview?'#'+page:safeUrl(d.urls[page]);
const btn=(label,action,cls='',icon='')=>'<button type="button" class="kb-button '+cls+'" data-action="'+esc(action)+'">'+(icon?ico(icon):'')+esc(label)+'</button>';
const disabled=(label,reason,icon='')=>'<button type="button" class="kb-button" disabled title="'+esc(reason)+'">'+(icon?ico(icon):'')+esc(label)+'</button>';
const link=(label,url,cls='',icon='')=>'<a class="kb-button '+cls+'" href="'+safeUrl(url)+'">'+(icon?ico(icon):'')+esc(label)+'</a>';
const title=(label,icon='report')=>'<h2>'+ico(icon)+esc(label)+'</h2>';
const panel=(label,body,action='',icon='report')=>'<section class="kb-panel"><div class="kb-panel-head">'+title(label,icon)+action+'</div>'+body+'</section>';
const badge=(label,tone='')=>'<span class="kb-badge '+tone+'">'+esc(label)+'</span>';
const typeBadge=t=>badge(t,({Receipt:'good',Payment:'bad',Expense:'warn',Transfer:'purple',Adjustment:'',Opening:'gray',Posted:'',Cleared:'good',Matched:'good',Unmatched:'warn',Active:'good',Inactive:'gray',Connected:'good',Exact:'good',Bank:'',Cash:'good',Reconciliation:'purple',Analysis:'warn',Summary:'teal',Transaction:''})[t]||'');
const cashCell=x=>'<span class="'+(num(x)<0?'kb-negative':'kb-positive')+'">'+esc(amt(x))+'</span>';
const metric=(label,val,icon,color,note='')=>'<article class="kb-metric"><span class="kb-metric-icon '+(color?'kb-'+color:'')+'">'+ico(icon)+'</span><div><div class="kb-label">'+esc(label)+'</div><strong class="kb-value">'+esc(val)+'</strong>'+(note?'<small>'+esc(note)+'</small>':'')+'</div></article>';
const metrics=items=>'<div class="kb-metrics">'+items.map(x=>metric(...x)).join('')+'</div>';
const bank=A.filter(a=>a.kind==='bank'), cash=A.filter(a=>a.kind==='cash'), unknown=A.filter(a=>a.kind==='unclassified');
const bankBalance=sum(bank,'balance'), cashBalance=sum(cash,'balance');
const totals=d.totals||{};
const totalMetrics=()=>metrics([['Total Bank Balance',amt(bankBalance),'bank',''],['Total Cash Balance',amt(cashBalance),'cash','green'],['Total Payments',amt(totals.payments),'down','red','Selected period · net external'],['Total Receipts',amt(totals.receipts),'up','green','Selected period · net external']]);
const bankName=a=>'<div class="kb-bank-name"><span class="kb-bank-avatar">'+ico(a.kind==='bank'?'bank':'wallet')+'</span><div><strong>'+esc(a.institution||a.name)+'</strong>'+(a.institution?'<small>'+esc(a.name)+'</small>':'')+(a.last4?'<small>A/c •••• '+esc(a.last4)+'</small>':'')+(a.description?'<small>'+esc(a.description)+'</small>':'')+'</div></div>';
const journalLink=t=>preview?'<button class="kb-button" data-action="detail" data-id="'+esc(t.id)+'" aria-label="View transaction">'+ico('eye')+'</button>':'<a class="kb-button" href="'+safeUrl(d.journalUrls[t.journal])+'" aria-label="View journal">'+ico('eye')+'</a>';
const options=(items,selected)=>items.map(x=>'<option value="'+esc(x[0])+'"'+(String(x[0])===String(selected??'')?' selected':'')+'>'+esc(x[1])+'</option>').join('');
const select=(label,key,items,value='')=>'<label><span>'+esc(label)+'</span><select name="'+key+'">'+options(items,value)+'</select></label>';
const search=(ph)=>'<label class="kb-search"><span>Search</span><input name="q" type="search" placeholder="'+esc(ph)+'"></label>';
const periodFields=()=>'<label class="kb-date"><span>Period from</span><input name="from" type="date" value="'+esc(d.from)+'" required></label><label class="kb-date"><span>Period to</span><input name="to" type="date" value="'+esc(d.to)+'" required></label>'+(!preview?select('Branch','branch',[['','All branches'],...Object.entries(d.branches||{})],d.branch):'');
const filterBox=(fields,id='main')=>'<form class="kb-filters" data-filter="'+id+'">'+fields+'<div class="kb-actions"><button class="kb-button kb-primary" type="submit">'+ico('filter')+'Apply</button>'+btn('Reset','reset','','refresh')+'</div></form>';
let page=preview?(location.hash.slice(1)||'overview'):d.page;
let state={q:'',account:'',type:'',status:'',institution:'',center:'',currency:'',size:10,p:1,category:'All Reports',qreport:'',recTab:'Matched',recAccount:String(bank[0]?.id||''),favorites:new Set(),generated:{}};
const resetState=()=>{state={...state,q:'',account:'',type:'',status:'',institution:'',center:'',currency:'',p:1};};
const accountOpts=(list=A)=>[['','All accounts'],...list.map(a=>[String(a.id),a.name])];
const transactionFilters=()=>filterBox(periodFields()+select('Account','account',accountOpts(),state.account)+select('Transaction Type','type',[['','All types'],...Array.from(new Set(T.map(t=>t.type))).map(t=>[t,t])],state.type)+select('Status','status',[['','All statuses'],...Array.from(new Set(T.map(t=>t.status))).map(t=>[t,t])],state.status)+search('Reference, party or description…'));
const filteredTransactions=(kind=null,apply=true)=>T.filter(t=>(!kind||t.kind===kind)&&(!apply||((!state.account||String(t.account)===state.account)&&(!state.type||t.type===state.type)&&(!state.status||t.status===state.status)&&[t.reference,t.description,t.accountName,t.party].join(' ').toLowerCase().includes(state.q.toLowerCase()))));
const filteredAccounts=(kind)=>A.filter(a=>a.kind===kind&&(!state.status||(a.active?'Active':'Inactive')===state.status)&&(!state.institution||a.institution===state.institution)&&(!state.center||a.center===state.center)&&(!state.currency||d.currency===state.currency)&&[a.code,a.name,a.institution,a.last4,a.description].join(' ').toLowerCase().includes(state.q.toLowerCase()));
function table(headers,rows,foot=''){
 return '<div class="kb-scroll"><table><thead><tr>'+headers.map(h=>'<th>'+esc(h)+'</th>').join('')+'</tr></thead><tbody>'+(rows.length?rows.map(r=>'<tr>'+r.map((cell,i)=>'<td'+(String(cell).startsWith('<span class="kb-positive')||String(cell).startsWith('<span class="kb-negative')?' class="kb-num"':'')+'>'+cell+'</td>').join('')+'</tr>').join(''):'<tr><td class="kb-empty" colspan="'+headers.length+'">No records match the current scope.</td></tr>')+'</tbody>'+(foot?'<tfoot>'+foot+'</tfoot>':'')+'</table></div>';
}
function paging(rows,defaultSize=10){const size=state.size||defaultSize,n=Math.max(1,Math.ceil(rows.length/size));state.p=Math.max(1,Math.min(state.p,n));const subset=rows.slice((state.p-1)*size,state.p*size);
 return {rows:subset,footer:'<div class="kb-table-footer"><span>Showing '+(rows.length?(state.p-1)*size+1:0)+' to '+Math.min(state.p*size,rows.length)+' of '+count(rows.length)+' records</span><div class="kb-pager"><span>Rows per page</span><select aria-label="Rows per page" data-size>'+options([[5,5],[10,10],[20,20],[50,50]],size)+'</select>'+btn('‹','prev')+'<span class="kb-button kb-primary">'+state.p+' / '+n+'</span>'+btn('›','next')+'</div></div>'};}
function transactionTable(rows,recent=false){
 let pag=recent?{rows:rows.slice(0,5),footer:''}:paging(rows);
 return table(['Date','Reference No.','Account','Transaction Type','Party','Description','Amount','Balance','Status','Actions'],pag.rows.map(t=>[esc(date(t.date)),preview?'<span class="kb-link">'+esc(t.reference)+'</span>':'<a class="kb-link" href="'+safeUrl(d.journalUrls[t.journal])+'">'+esc(t.reference)+'</a>',esc(t.accountName),typeBadge(t.type),esc(t.party||'—'),esc(t.description),cashCell(t.amount),esc(amt(t.balance)),typeBadge(t.status),journalLink(t)]))+pag.footer;
}
function accountTable(rows,kind){
 const pag=paging(rows);
 const bankMode=kind==='bank';
 const headers=bankMode?['Bank / Account Name','Account Number','Account Type','Currency','Opening Balance','Current Balance','Status','Actions']:['Account Code','Cash Account Name','Account Type','Cost Center','Currency','Opening Balance','Current Balance','Status','Actions'];
 const data=pag.rows.map(a=>{const action=preview?'<button class="kb-button" data-action="accountDetail" data-id="'+a.id+'">'+ico('eye')+'</button>':link('Ledger',d.ledgerUrls[a.id],'','eye');
 const end=[esc(d.currency),esc(amt(a.opening)),cashCell(a.balance),typeBadge(a.active?'Active':'Inactive'),action];
 return bankMode?[bankName(a),esc(a.last4?'•••• '+a.last4:'—'),badge(a.type||'Not set',a.type?'':'gray'),...end]:['<strong class="kb-link">'+esc(a.code)+'</strong>',bankName(a),badge(a.type||'Not set',a.type?'purple':'gray'),esc(a.center||'—'),...end];});
 const footer='<tr><td colspan="'+(bankMode?4:5)+'">Total · Filtered accounts</td><td>'+esc(amt(sum(rows,'opening')))+'</td><td>'+cashCell(sum(rows,'balance'))+'</td><td colspan="2"></td></tr>';
 return table(headers,data,footer)+pag.footer;
}
function trendChart(){
 const data=d.trend||[];if(!data.length)return '<p class="kb-empty">No balance history.</p>';
 const vals=data.flatMap(x=>[num(x.bank),num(x.cash)]),high=Math.max(1,...vals),low=Math.min(0,...vals),span=high-low||1;
 const x=i=>48+i*416/Math.max(1,data.length-1),y=n=>166-(n-low)*145/span;
 let grid='';for(let i=0;i<=5;i++){const v=low+span*i/5,yy=y(v);grid+='<line x1="48" x2="465" y1="'+yy+'" y2="'+yy+'" stroke="#e8edf5"/><text x="42" y="'+(yy+3)+'" text-anchor="end" font-size="10" fill="#44536c">'+esc(d.currency==='INR'&&Math.abs(v)>=100000000?((v/1000000000).toFixed(2)+' Cr'):(v/100000).toFixed(0)+'k')+'</text>';}
 const points=k=>data.map((r,i)=>x(i)+','+y(num(r[k]))).join(' ');
 return '<div class="kb-legend"><span><i class="kb-dot"></i>Bank Balance</span><span><i class="kb-dot" style="background:#06b96d"></i>Cash Balance</span></div><div class="kb-chart"><svg viewBox="0 0 480 190" role="img" aria-label="Eight month-end balance trend"><defs><linearGradient id="kb-area" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#1478ff" stop-opacity=".22"/><stop offset="1" stop-color="#1478ff" stop-opacity=".02"/></linearGradient></defs>'+grid+'<polygon points="48,'+y(0)+' '+points('bank')+' 464,'+y(0)+'" fill="url(#kb-area)"/>'+['bank','cash'].map((k,j)=>'<polyline points="'+points(k)+'" stroke="'+(j?'#06b96d':'#075cf0')+'" stroke-width="2.5" fill="none"/>'+data.map((r,i)=>'<circle cx="'+x(i)+'" cy="'+y(num(r[k]))+'" r="3" fill="'+(j?'#06b96d':'#075cf0')+'"><title>'+esc(amt(r[k]))+'</title></circle>').join('')).join('')+data.map((r,i)=>'<text x="'+x(i)+'" y="181" text-anchor="middle" font-size="10" fill="#34445f">'+esc(r.label)+'</text>').join('')+'</svg></div>';
}
function composition(){
 const total=bankBalance+cashBalance, valid=total>0&&bankBalance>=0&&cashBalance>=0, pct=valid?100*bankBalance/total:0;
 return '<div class="kb-inner"><div class="kb-ring" style="background:'+(valid?'conic-gradient(#075cf0 0 '+pct+'%,#00be78 '+pct+'% 100%)':'#e4eaf3')+'"><div><strong>'+esc(amt(total))+'</strong>Total classified funds</div></div><div class="kb-ring-legend"><div><span><i class="kb-dot"></i>Bank Balance</span><strong>'+(valid?pct.toFixed(2)+'%':'—')+'</strong></div><div><span><i class="kb-dot" style="background:#00be78"></i>Cash Balance</span><strong>'+(valid?(100-pct).toFixed(2)+'%':'—')+'</strong></div></div></div>';
}
const bankList=()=>'<div class="kb-bank-list">'+(bank.length?bank.slice(0,3).map(a=>'<div>'+bankName(a)+'<strong class="kb-amount">'+esc(amt(a.balance))+'</strong>'+badge(a.active?'Active':'Inactive',a.active?'good':'gray')+'</div>').join(''):'<p class="kb-empty">No classified bank ledgers.</p>')+'</div>';
function overview(){return totalMetrics()+'<div class="kb-grid kb-overview-grid">'+panel('Bank & Cash Balance Trend',trendChart(),'','chart')+panel('Bank Accounts ('+bank.length+')',bankList(),'<a class="kb-link" href="'+current('bank-accounts')+'">View All</a>','bank')+panel('Bank & Cash Composition',composition(),'','chart')+'</div>'+transactionFilters()+panel('Recent Bank & Cash Transactions',transactionTable(filteredTransactions()),btn('Export CSV','export','','download'),'calendar');}
function accountPage(kind){
 const list=kind==='bank'?bank:cash,label=kind==='bank'?'Bank':'Cash';
 const filters=filterBox(select('Account Status','status',[['','All Status'],['Active','Active'],['Inactive','Inactive']],state.status)+(kind==='bank'?select('Bank','institution',[['','All Banks'],...Array.from(new Set(list.map(a=>a.institution).filter(Boolean))).map(x=>[x,x])],state.institution):select('Cost Center','center',[['','All Cost Centers'],...Array.from(new Set(list.map(a=>a.center).filter(Boolean))).map(x=>[x,x])],state.center))+select('Currency','currency',[['','All Currencies'],[d.currency,d.currency]],state.currency)+search('Search by account name, code or number…')+periodFields());
 return metrics([['Total '+label+' Accounts',count(list.length),kind==='bank'?'bank':'wallet',''],['Total '+label+' Balance',amt(sum(list,'balance')),'cash','green'],[label+' In (Period)',amt(sum(list,'in')),'up','green','Gross ledger movement'],[label+' Out (Period)',amt(sum(list,'out')),'down','red','Gross ledger movement']])+filters+panel(label+' Accounts ('+list.length+')',accountTable(filteredAccounts(kind),kind),'',kind==='bank'?'bank':'cash')+(kind==='cash'?panel('Recent Cash Transactions',transactionTable(filteredTransactions('cash',false),true),'<a class="kb-link" href="'+current('transactions')+'">View All</a>','report'):'');
}
function transactions(){return metrics([['Total Transactions',count(T.length),'wallet',''],['Total Receipts',amt(totals.receipts),'up','green','Net external'],['Total Payments',amt(totals.payments),'down','red','Net external'],['Total Transfers',amt(totals.transfers),'transfer','purple','Internal transfers, one side']])+transactionFilters()+panel('Transactions ('+count(filteredTransactions().length)+')',transactionTable(filteredTransactions()),'','report');}
const rec=d.reconciliation||{}, feeds=d.feeds||[], feedRows=d.feedRows||[];
function reconciliation(){
 const a=bank.find(x=>String(x.id)===state.recAccount)||bank[0], book=a?.balance??null;
 const matched=preview?(rec.matched||[]):[], unmatched=preview?(rec.unmatched||[]):[], bookRows=preview?(rec.book||[]):T.filter(t=>a&&t.account===a.id), adjustments=preview?(rec.adjustments||[]):[];
 const matchedAmount=preview?rec.matchedAmount:null, unreconciled=preview?rec.unreconciled:null, statement=preview?rec.statement:null, progress=preview?rec.progress:0;
 const recItems=[['Matched',matched.length],['Unmatched – Bank',unmatched.length],['Unmatched – Book',preview?bookRows.length:0],['Adjustments',adjustments.length]];
 const tabsHTML='<div class="kb-subtabs" role="tablist">'+recItems.map(([name,n])=>'<button type="button" role="tab" data-rec-tab="'+esc(name)+'" aria-selected="'+(state.recTab===name)+'">'+esc(name)+' ('+(preview?n:'—')+')</button>').join('')+'</div>';
 const matchedTable=table(['Date','Reference No.','Description','Bank Amount','Book Amount','Match Type','Status'],matched.map(t=>[esc(date(t.date)),'<strong class="kb-link">'+esc(t.reference)+'</strong>',esc(t.description),cashCell(t.amount),cashCell(t.bookAmount),typeBadge('Exact'),typeBadge('Matched')]));
 const unmatchedTable=table(['Date','Statement Ref.','Description (Bank)','Amount','Possible Match','Action'],unmatched.map(t=>[esc(date(t.date)),esc(t.reference),esc(t.description),cashCell(t.amount),badge(t.possible?'1 Possible Match':'No Match Found',t.possible?'':'bad'),btn('Review','previewNotice')]));
 let left;
 if(!preview){
  const bookTable=table(['Date','Reference No.','Description','Book Amount','Status'],bookRows.map(t=>[esc(date(t.date)),esc(t.reference),esc(t.description),cashCell(t.amount),badge('Not assessed','gray')]));
  if(state.recTab==='Unmatched – Book')left=panel('Book Transactions — Not Assessed',tabsHTML+bookTable,'','report');
  else if(state.recTab==='Matched')left=panel('Matched Transactions',tabsHTML+'<div class="kb-empty">No statement matching service configured.</div>','','check')+panel('Book Transactions — Not Assessed',bookTable,'','report');
  else left=panel(state.recTab,tabsHTML+'<div class="kb-empty">No statement or reconciliation records available.</div>','','report');
 }
 else if(state.recTab==='Matched')left=panel('Matched Transactions ('+matched.length+')',tabsHTML+matchedTable,'','check')+panel('Unmatched – Bank Transactions ('+unmatched.length+')',unmatchedTable,'','bank');
 else if(state.recTab==='Unmatched – Bank')left=panel('Unmatched – Bank Transactions ('+unmatched.length+')',tabsHTML+unmatchedTable,'','bank');
 else left=panel(state.recTab,tabsHTML+table(['Date','Reference No.','Description','Amount','Status'],(state.recTab==='Adjustments'?adjustments:bookRows).map(t=>[esc(date(t.date)),esc(t.reference),esc(t.description),cashCell(t.amount),typeBadge(t.status||'Posted')])),'','report');
 const summary=panel('Reconciliation Summary','<div class="kb-facts">'+[['Bank Account',a?.name||'—'],['Statement Period',date(d.from)+' – '+date(d.to)],['Statement Balance',amt(statement)],['Book Balance',amt(book)],['Matched Amount',amt(matchedAmount)],['Unreconciled Amount',amt(unreconciled)]].map(x=>'<div><span>'+esc(x[0])+'</span><strong>'+esc(x[1])+'</strong></div>').join('')+'<div style="margin-top:9px"><strong>Reconciliation Progress</strong><strong>'+(preview?progress+'%':'Not available')+'</strong></div><div class="kb-progress"><i style="width:'+Math.max(0,Math.min(100,progress))+'%"></i></div></div>','','report');
 const next=panel('Next Actions','<div class="kb-next">'+['Import bank statement','Auto match transactions','Review unmatched transactions','Post adjustments','Complete reconciliation'].map((x,i)=>'<div><span style="color:'+(preview&&i<2?'#059d52':'#075cf0')+'">'+(preview&&i<2?ico('check'):ico('overview'))+'</span>'+esc(x)+'</div>').join('')+'</div>','','check');
 return metrics([['Statement Balance',amt(statement),'bank',''],['Book Balance',amt(book),'cash','green'],['Matched Amount',amt(matchedAmount),'check','purple'],['Unreconciled Amount',amt(unreconciled),'hour','amber']])+filterBox(select('Bank Account','recAccount',bank.map(a=>[String(a.id),a.name]),state.recAccount)+periodFields()+select('Reconciliation Status','recStatus',[[preview?'In Progress':'Not configured',preview?'In Progress':'Not configured']],preview?'In Progress':'Not configured'),'reconciliation')+'<div class="kb-grid kb-split"><div>'+left+'</div><aside>'+summary+next+'</aside></div>';
}
function feedsPage(){
 const totalFetched=preview?sum(feeds,'fetched'):null, totalUnmatched=preview?sum(feeds,'unmatched'):null, matched=preview?totalFetched-totalUnmatched:null;
 const connected=preview?feeds.length:0;
 const rows=bank.map(a=>{const f=feeds.find(x=>x.account===a.id),pct=f&&f.fetched?100*(f.fetched-f.unmatched)/f.fetched:0;
 return [bankName(a),badge(f?'Connected':'Not connected',f?'good':'gray'),esc(f?.lastSync||'—'),f?'<strong class="kb-positive">'+pct.toFixed(1)+'%</strong><div class="kb-progress"><i style="width:'+pct+'%"></i></div>':'—',f?count(f.fetched):'—',f?badge(String(f.unmatched),'warn'):'—',preview?btn('Sync','previewNotice','','refresh'):disabled('Sync','Bank connector not configured','refresh')];});
 const activity=d.feedActivity||[];
 const max=Math.max(1,...activity.map(x=>x.fetched));
 const chart=activity.length?'<div class="kb-legend"><span><i class="kb-dot"></i>Fetched</span><span><i class="kb-dot" style="background:#06b96d"></i>Matched</span><span><i class="kb-dot" style="background:#ffa51b"></i>Unmatched</span></div><div class="kb-chart"><svg viewBox="0 0 520 195" role="img" aria-label="Bank Feed Activity">'+[0,1,2,3,4,5].map(i=>'<line x1="36" x2="510" y1="'+(166-i*30)+'" y2="'+(166-i*30)+'" stroke="#e5ebf4"/><text x="30" y="'+(170-i*30)+'" font-size="10" text-anchor="end">'+Math.round(max*i/5)+'</text>').join('')+activity.map((r,i)=>{let x=45+i*66;return ['fetched','matched','unmatched'].map((k,j)=>{let h=150*num(r[k])/max;return '<rect x="'+(x+j*16)+'" y="'+(166-h)+'" width="13" height="'+h+'" rx="2" fill="'+['#075cf0','#06b96d','#ffa51b'][j]+'"/>';}).join('')+'<text x="'+(x+20)+'" y="184" font-size="10" text-anchor="middle">'+esc(r.label)+'</text>';}).join('')+'</svg></div>':'<div class="kb-empty">Bank feed activity will appear after a supported connector is configured.</div>';
 return metrics([['Connected Banks',count(connected),'link',''],['Transactions Fetched (Period)',totalFetched===null?'—':count(totalFetched),'download','green'],['Auto-Matched',matched===null?'—':count(matched),'check','purple'],['Pending for Review',totalUnmatched===null?'—':count(totalUnmatched),'hour','amber']])+panel('Connected Bank Feeds',table(['Bank / Account','Connection Status','Last Sync','Auto Match','Fetched','Unmatched','Actions'],rows),'','bank')+'<div class="kb-grid kb-feed-grid">'+panel('Recent Bank Feed Transactions',table(['Date','Bank','Description','Amount','Match Status'],feedRows.map(t=>[esc(date(t.date)),esc(t.bank),esc(t.description),cashCell(t.amount),typeBadge(t.status)])),'','report')+panel('Bank Feed Activity',chart,'','chart')+'</div>';
}
const reportCatalog=[
 ['bank-book','Bank Book','Detailed bank ledger transactions and running balances','Bank','Bank Reports'],
 ['cash-book','Cash Book','Cash receipts, payments and balance','Cash','Cash Reports'],
 ['bank-rec','Bank Reconciliation Statement','Bank statement vs. books reconciliation','Reconciliation','Reconciliation Reports'],
 ['bank-statement','Bank Statement','External bank statement — requires connector or import','Bank','Statement Reports'],
 ['cash-flow','Cash Flow Statement','Cash movement summary (management, not statutory)','Analysis','Analysis Reports'],
 ['summary','Bank/Cash Summary','Consolidated summary of bank and cash ledgers','Summary','Statement Reports'],
 ['unreconciled','Unreconciled Transactions','Bank transactions not yet reconciled','Reconciliation','Reconciliation Reports'],
 ['feed-activity','Bank Feed Activity','Bank feed sync and matching activity log','Analysis','Analysis Reports'],
 ['activity','Account Activity','Account-wise receipts, payments and balances','Transaction','Transaction Reports']
];
const reportAvailable=k=>preview||!['bank-rec','bank-statement','unreconciled','feed-activity'].includes(k);
const cats=['All Reports','Bank Reports','Cash Reports','Transaction Reports','Reconciliation Reports','Statement Reports','Analysis Reports','Custom Reports'];
function reportData(k,custom=null){
 const tx=(k==='bank-book'?T.filter(t=>t.kind==='bank'):k==='cash-book'?T.filter(t=>t.kind==='cash'):T);
 if(k==='summary')return {headers:['Code','Ledger','Kind','Opening','Period inflow','Period outflow','Closing'],rows:A.map(a=>[a.code,a.name,a.kind,(a.opening/100).toFixed(2),(a.in/100).toFixed(2),(a.out/100).toFixed(2),(a.balance/100).toFixed(2)])};
 if(k==='cash-flow')return {headers:['Particulars','Amount ('+d.currency+')'],rows:[['Opening funds',(sum(A,'opening')/100).toFixed(2)],['Net external receipts',(num(totals.receipts)/100).toFixed(2)],['Net external payments',(num(totals.payments)/100).toFixed(2)],['Opening batches within period',(sum(A,'openingMovement')/100).toFixed(2)],['Closing funds',(sum(A,'balance')/100).toFixed(2)]]};
 if(k==='bank-rec')return {headers:['Date','Reference','Description','Bank amount','Book amount','Status'],rows:(rec.matched||[]).map(t=>[t.date,t.reference,t.description,t.amount/100,t.bookAmount/100,'Matched'])};
 if(k==='unreconciled'||k==='bank-statement')return {headers:['Date','Reference','Description','Amount'],rows:(k==='bank-statement'?[...(rec.matched||[]),...(rec.unmatched||[])]:rec.unmatched||[]).map(t=>[t.date,t.reference,t.description,t.amount/100])};
 if(k==='feed-activity')return {headers:['Date','Fetched','Matched','Unmatched'],rows:(d.feedActivity||[]).map(t=>[t.label,t.fetched,t.matched,t.unmatched])};
 let fields=[['date','Date'],['reference','Reference'],['accountName','Account'],['type','Transaction Type'],['party','Party'],['description','Description'],['amount','Amount ('+d.currency+')'],['balance','Balance ('+d.currency+')'],['status','Status']];
 if(custom)fields=fields.filter(x=>custom.fields.includes(x[0]));
 return {headers:fields.map(x=>x[1]),rows:tx.filter(t=>!custom||((!custom.account||String(t.account)===custom.account)&&t.date>=custom.from&&t.date<=custom.to)).map(t=>fields.map(([key])=>['amount','balance'].includes(key)?(num(t[key])/100).toFixed(2):t[key]??''))};
}
function reports(){
 const list=reportCatalog.filter(r=>(state.category==='All Reports'||r[4]===state.category)&&r.join(' ').toLowerCase().includes(state.qreport.toLowerCase()));
 const categories=panel('Report Categories','<div class="kb-category-list">'+cats.map((c,i)=>'<button class="'+(state.category===c?'selected':'')+'" data-category="'+esc(c)+'">'+ico(['calendar','bank','wallet','transfer','check','report','chart','settings'][i])+esc(c)+'</button>').join('')+'</div>','','report');
 const reportTable=table(['','Report Name','Description','Report Type','Last Generated','Actions'],list.map(r=>['<button class="kb-button" data-favorite="'+r[0]+'" aria-label="Toggle favorite" aria-pressed="'+state.favorites.has(r[0])+'">'+(state.favorites.has(r[0])?'★':ico('star'))+'</button>','<strong>'+esc(r[1])+'</strong>',esc(r[2]),typeBadge(r[3]),esc(state.generated[r[0]]||'—'),reportAvailable(r[0])?'<div class="kb-actions">'+btn('Run','report:'+r[0],'','report')+btn('CSV','download:'+r[0],'','download')+'</div>':disabled('Not configured','Requires bank statement or feed data')]));
 const searchInput='<input aria-label="Search Reports" data-report-search type="search" placeholder="Search Reports…" value="'+esc(state.qreport)+'" style="max-width:260px">';
 return metrics([['Bank Balance',amt(bankBalance),'bank',''],['Cash Balance',amt(cashBalance),'wallet','green'],['Total Inflow (Period)',amt(totals.receipts),'transfer','purple'],['Total Outflow (Period)',amt(totals.payments),'down','red']])+filterBox(periodFields())+'<div class="kb-grid kb-reports-grid">'+categories+panel('Available Reports (Bank & Cash)',reportTable,searchInput,'calendar')+'</div><div class="kb-custom"><div><h2>'+ico('calendar')+' Generate Custom Report</h2><p>Create a report with your preferred account, columns and date range.</p></div>'+btn('Create Custom Report','custom','','plus')+'</div>';
}
const descriptions={overview:'Manage bank accounts, cash accounts, bank transactions and reconciliations','bank-accounts':'Manage company bank accounts, balances, limits and account details','cash-accounts':'Manage cash accounts, petty cash, imprest and on-hand cash balances',transactions:'View bank & cash transactions, receipts, payments, transfers and adjustments',reconciliation:'Reconcile bank and cash transactions with account statements',feeds:'Connect bank accounts, fetch transactions and keep your books up to date',reports:'Run, view and export comprehensive bank and cash reports'};
function heading(){
 const create=page==='bank-accounts'||page==='cash-accounts', transaction=page==='overview'||page==='transactions';
 let actions='';
 if(create||transaction){
  const label=create?'Add '+(page==='bank-accounts'?'Bank':'Cash')+' Account':'New Transaction';
  const url=create?d.newAccount:d.newJournal;
  actions+=(preview?btn(label,'previewNotice','kb-primary','plus'):url?link(label,url,'kb-primary','plus'):disabled(label,'Insufficient existing Finance role','plus'));
  if(page!=='overview')actions+=preview?btn('Import','previewNotice','','download'):disabled('Import','Import is not implemented','download');
  if(page==='overview')actions+=link('Bank Reconciliation',current('reconciliation'),'','settings');else actions+=btn('Export CSV','export','','download');
  actions+=btn('Print','print');
 }else if(page==='reconciliation')actions+=(preview?btn('Download Statement','download:bank-statement','','download')+btn('Auto Match','previewNotice','','refresh'):disabled('Download Statement','No statement connector','download')+disabled('Auto Match','No statement reconciliation service','refresh'))+btn('Print','print');
 else if(page==='feeds')actions+=(preview?btn('Connect Bank','previewNotice','kb-primary','plus')+btn('Sync Now','previewNotice','','refresh')+btn('Settings','previewNotice','','settings'):disabled('Connect Bank','No bank API integration','plus')+disabled('Sync Now','No bank feed connector','refresh')+disabled('Settings','No connector configuration','settings'));
 const company=!preview&&d.companies?.length>1?'<select class="kb-company" aria-label="Company" data-company>'+d.companies.map(c=>'<option value="'+safeUrl(c.url)+'" '+(c.selected?'selected':'')+'>'+esc(c.name)+'</option>').join('')+'</select>':'';
 return '<header class="kb-head"><a class="kb-back" aria-label="Finance dashboard" href="'+safeUrl(preview?'#overview':d.dashboard)+'">←</a><div class="kb-title"><h1>Finance <span>›</span> Bank &amp; Cash'+(page!=='overview'?' <span>›</span> '+esc(tabs[page]):'')+'</h1><p>'+esc(descriptions[page])+'</p></div><div class="kb-actions">'+company+actions+'</div></header><nav class="kb-tabs" aria-label="Bank and Cash navigation">'+Object.entries(tabs).map(([k,v],i)=>'<a href="'+current(k)+'"'+(page===k?' aria-current="page"':'')+'>'+ico(tabIcons[i])+esc(v)+'</a>').join('')+'</nav>';
}
function render(){
 if(!tabs[page])page='overview';
 const body=({overview, 'bank-accounts':()=>accountPage('bank'),'cash-accounts':()=>accountPage('cash'),transactions,reconciliation,feeds:feedsPage,reports})[page]();
 const note=unknown.length&&!preview?'<div class="kb-info warn">'+unknown.length+' liquid ledger(s) are unclassified (balance '+esc(amt(sum(unknown,'balance')))+'). Map their ledger codes in the Bank & Cash configuration. Transactions and consolidated activity retain them.</div>':'';
 const disabledNote=!preview&&['reconciliation','feeds'].includes(page)?'<div class="kb-info">This screen is ready for a bank statement/feed provider. No bank connection or cleared status is inferred from posted accounting entries.</div>':'';
 app.innerHTML=heading()+'<div class="kb-period-scope">'+esc(date(d.from))+' – '+esc(date(d.to))+(preview?' · Illustrative mock-up data':' · '+esc(d.branch?d.branches[d.branch]||d.branch:'All branches'))+'</div>'+note+disabledNote+body+'<dialog class="kb-modal" id="kb-modal"><div class="kb-panel-head"><h2 id="kb-modal-title"></h2>'+btn('Close','close')+'</div><div class="kb-modal-body" id="kb-modal-body"></div></dialog>';
 const f=app.querySelector('form[data-filter]');if(f){for(const key of ['q','account','type','status','institution','center','currency'])if(f.elements[key])f.elements[key].value=state[key]||'';}
}
function dialog(label,html){const m=app.querySelector('#kb-modal');m.querySelector('#kb-modal-title').textContent=label;m.querySelector('#kb-modal-body').innerHTML=html;m.showModal();}
function csv(name,report){
 const cell=x=>{let s=String(x??'');if(/^[\s]*[=+\-@\t\r]/.test(s)&&! /^-?\d+(\.\d+)?$/.test(s))s="'"+s;return '"'+s.replace(/"/g,'""')+'"';};
 const data=[report.headers,...report.rows].map(r=>r.map(cell).join(',')).join('\r\n');
 const url=URL.createObjectURL(new Blob(['\ufeff',data],{type:'text/csv;charset=utf-8'}));const a=document.createElement('a');a.href=url;a.download='KAN-Bank-Cash-'+name+'.csv';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);
}
function exportCurrent(){
 if(page==='bank-accounts'||page==='cash-accounts'){const rows=filteredAccounts(page==='bank-accounts'?'bank':'cash');csv('accounts',{headers:['Code','Account','Kind','Last four','Currency','Opening','Current','Status'],rows:rows.map(a=>[a.code,a.name,a.kind,a.last4,d.currency,a.opening/100,a.balance/100,a.active?'Active':'Inactive'])});}
 else {const r=filteredTransactions();csv('transactions',{headers:['Date','Reference','Account','Type','Party','Description','Amount','Balance','Status'],rows:r.map(t=>[t.date,t.reference,t.accountName,t.type,t.party,t.description,t.amount/100,t.balance/100,t.status])});}
}
function customDialog(){
 const fields=[['date','Date'],['reference','Reference'],['accountName','Account'],['type','Transaction Type'],['party','Party'],['description','Description'],['amount','Amount'],['balance','Balance'],['status','Status']];
 dialog('Create Custom Report','<form id="kb-custom-form"><div class="kb-filters">'+select('Account','account',accountOpts())+'<label><span>From</span><input type="date" name="from" min="'+esc(d.from)+'" max="'+esc(d.to)+'" value="'+esc(d.from)+'" required></label><label><span>To</span><input type="date" name="to" min="'+esc(d.from)+'" max="'+esc(d.to)+'" value="'+esc(d.to)+'" required></label></div><div style="display:flex;gap:14px;flex-wrap:wrap;padding:10px">'+fields.map(([k,l])=>'<label><input type="checkbox" name="fields" value="'+k+'" checked> '+esc(l)+'</label>').join('')+'</div><p class="kb-small">Custom reports use the selected loaded period. Change the period on the Reports screen to include more dates.</p><button class="kb-button kb-primary" type="submit">Generate CSV</button></form>');
}
app.addEventListener('submit',e=>{
 const form=e.target;if(form.id==='kb-custom-form'){e.preventDefault();const f=new FormData(form),fields=f.getAll('fields'),from=f.get('from'),to=f.get('to');if(!fields.length||from>to){alert('Choose at least one column and a valid date range.');return;}csv('custom',reportData('activity',{fields,account:f.get('account'),from,to}));return;}
 if(!form.matches('[data-filter]'))return;e.preventDefault();const f=new FormData(form);
 if(f.has('from')&&f.get('from')>f.get('to')){alert('Choose a valid date range.');return;}
 if(!preview&&f.has('from')&&(f.get('from')!==d.from||f.get('to')!==d.to||f.get('branch')!==d.branch)){
  const url=new URL(location.href);['from','to','branch'].forEach(k=>url.searchParams.set(k,f.get(k)||''));location.assign(url.href);return;
 }
 if(preview&&f.has('from')&&(f.get('from')!==d.from||f.get('to')!==d.to)){alert('The design preview uses a fixed sample period. Live dates work in the ERP.');}
 for(const key of ['q','account','type','status','institution','center','currency'])if(f.has(key))state[key]=String(f.get(key)||'');
 if(f.has('recAccount'))state.recAccount=String(f.get('recAccount'));state.p=1;render();
});
app.addEventListener('change',e=>{const el=e.target;if(el.matches('[data-size]')){state.size=Number(el.value);state.p=1;render();}if(el.matches('[data-company]'))location.assign(el.value);});
app.addEventListener('input',e=>{if(e.target.matches('[data-report-search]')){const pos=e.target.selectionStart;state.qreport=e.target.value;render();const el=app.querySelector('[data-report-search]');el.focus();el.setSelectionRange(pos,pos);}});
app.addEventListener('click',e=>{
 const target=e.target.closest('button');if(!target)return;
 if(target.dataset.category!==undefined){state.category=target.dataset.category;render();return;}
 if(target.dataset.favorite){const k=target.dataset.favorite;if(state.favorites.has(k))state.favorites.delete(k);else state.favorites.add(k);render();return;}
 if(target.dataset.recTab){state.recTab=target.dataset.recTab;render();return;}
 const action=target.dataset.action;if(!action)return;
 if(action==='reset'){resetState();if(!preview){const url=new URL(location.href);['from','to','branch'].forEach(k=>url.searchParams.delete(k));location.assign(url.href);}else render();}
 else if(action==='prev'){state.p--;render();}else if(action==='next'){state.p++;render();}
 else if(action==='print')window.print();else if(action==='export')exportCurrent();
 else if(action==='close')app.querySelector('#kb-modal').close();
 else if(action==='custom')customDialog();
 else if(action==='previewNotice')dialog('Design preview','<p>This control is included for visual review. It does not connect to a bank, import data, or update accounting records.</p>');
 else if(action==='detail'||action==='accountDetail'){const r=(action==='detail'?T:A).find(x=>String(x.id)===target.dataset.id);if(r)dialog(action==='detail'?'Transaction Details':'Account Details','<div class="kb-facts">'+Object.entries(r).filter(([k])=>!['id','journal'].includes(k)).map(([k,v])=>'<div><span>'+esc(k)+'</span><strong>'+esc(['amount','balance','opening','in','out'].includes(k)?amt(v):v)+'</strong></div>').join('')+'</div>');}
 else if(action.startsWith('report:')||action.startsWith('download:')){const k=action.split(':')[1],r=reportCatalog.find(x=>x[0]===k);if(!r||!reportAvailable(k))return;const result=reportData(k);state.generated[k]=new Date().toLocaleString('en-IN');if(action.startsWith('download:')){csv(k,result);render();}else {render();dialog(r[1],'<p class="kb-small">'+esc(date(d.from))+' – '+esc(date(d.to))+' · '+esc(d.currency)+' · '+result.rows.length+' rows</p>'+table(result.headers,result.rows.slice(0,100).map(row=>row.map(esc)))+(result.rows.length>100?'<p class="kb-small">Showing first 100 rows; CSV includes all rows in the loaded scope.</p>':'')+btn('Download CSV','download:'+k,'kb-primary','download'));}}
});
if(preview)window.addEventListener('hashchange',()=>{page=location.hash.slice(1)||'overview';resetState();state.size=page==='overview'?5:10;render();});
if(page==='overview')state.size=5;
render();
})();
