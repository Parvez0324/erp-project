(function(){'use strict';
function init(){
 const app=document.querySelector('.kfg-shell');if(!app)return;
 const find=s=>app.querySelector(s), all=s=>Array.from(app.querySelectorAll(s));
 const editor=find('.kf-editor');
 const open=()=>{if(editor){editor.open=true;editor.scrollIntoView({behavior:'smooth',block:'start'});const input=editor.querySelector('input:not([type=hidden]),select');if(input)input.focus({preventScroll:true});}};
 all('[data-kfg-open]').forEach(b=>b.addEventListener('click',open));
 if(new URLSearchParams(location.search).get('create')==='1')open();
 function pager(rows,footer,match,size){
  if(!footer||!rows.length)return ()=>{};
  let page=1;const label=document.createElement('span'),nav=document.createElement('div'),prev=document.createElement('button'),next=document.createElement('button'),number=document.createElement('span');
  nav.className='kfg-pagination';number.className='kfg-page-label';prev.className=next.className='kf-btn';prev.type=next.type='button';prev.textContent='‹';next.textContent='›';prev.setAttribute('aria-label','Previous page');next.setAttribute('aria-label','Next page');nav.append(prev,number,next);footer.replaceChildren(label,nav);
  function draw(reset){if(reset)page=1;const visible=rows.filter(match);const pages=Math.max(1,Math.ceil(visible.length/size));page=Math.min(page,pages);const shown=new Set(visible.slice((page-1)*size,page*size));rows.forEach(r=>r.hidden=!shown.has(r));label.textContent='Showing '+(visible.length?((page-1)*size+1):0)+'–'+Math.min(page*size,visible.length)+' of '+visible.length;number.textContent=page+' / '+pages;prev.disabled=page===1;next.disabled=page===pages;}
  prev.addEventListener('click',()=>{page--;draw(false);});next.addEventListener('click',()=>{page++;draw(false);});draw(true);return ()=>draw(true);
 }
 let type='',code='',category='';
 const accounts=all('[data-kfg-account-row]'),as=find('[data-kfg-account-search]'),status=find('[data-kfg-status]'),parents=new Map(accounts.map(r=>[r.dataset.code,r.dataset.parent]));
 function belongs(r){if(!code)return true;let cur=r.dataset.code;const seen=new Set();while(cur&&!seen.has(cur)){if(cur===code)return true;seen.add(cur);cur=parents.get(cur);}return false;}
 const accountUpdate=pager(accounts,find('[data-kfg-account-count]')?.parentElement,r=>(!type||r.dataset.type===type)&&belongs(r)&&(!status||!status.value||r.dataset.status===status.value)&&(!as||r.textContent.toLowerCase().includes(as.value.toLowerCase().trim())),10);
 if(as)as.addEventListener('input',accountUpdate);if(status)status.addEventListener('change',accountUpdate);
 all('[data-kfg-filter-type],[data-kfg-filter-account]').forEach(b=>b.addEventListener('click',()=>{type=b.dataset.kfgFilterType||'';code=b.dataset.kfgFilterAccount||'';all('[data-kfg-filter-type],[data-kfg-filter-account]').forEach(x=>x.classList.toggle('selected',x===b));accountUpdate();}));
 const reports=all('[data-kfg-report-row]'),rs=find('[data-kfg-report-search]');
 const reportUpdate=pager(reports,find('[data-kfg-report-count]'),r=>(!category||category===r.dataset.category)&&(!rs||r.textContent.toLowerCase().includes(rs.value.toLowerCase().trim())),8);
 if(rs)rs.addEventListener('input',reportUpdate);all('[data-kfg-category]').forEach(b=>b.addEventListener('click',()=>{category=b.dataset.kfgCategory;all('[data-kfg-category]').forEach(x=>x.classList.toggle('selected',x===b));reportUpdate();}));
 const os=find('[data-kfg-opening-search]');if(os)os.addEventListener('input',()=>{all('[data-kfg-opening-row]').forEach(r=>r.hidden=!r.textContent.toLowerCase().includes(os.value.toLowerCase().trim()));});
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
