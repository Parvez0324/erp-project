(function(g){
'use strict';
const E=g.KanInvoiceEngine;
const layouts=E.templates.map(t=>t.layout);
let builderReturn=null,editingId=null,applied=null,settingsLink="";
const esc=x=>String(x??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const paths={back:'M19 12H5m7-7-7 7 7 7',plus:'M12 5v14M5 12h14',eye:'M2 12s3.7-7 10-7 10 7 10 7-3.7 7-10 7-10-7-10-7Z M12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z',save:'M5 3h12l4 4v14H3V3h2Zm2 0v7h10V3M7 21v-7h10v7',settings:'M4 6h16M4 12h16M4 18h16M8 4v4m8 2v4m-6 2v4',check:'m5 12 4 4L19 6',file:'M6 3h8l4 4v14H6V3Zm8 0v5h4M9 12h6m-6 4h6',grid:'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',trash:'M4 7h16M9 7V4h6v3M6 7l1 14h10l1-14M10 11v6m4-6v6',external:'M14 3h7v7m0-7L10 14m10-1v8H3V4h8',upload:'M12 16V3m-5 5 5-5 5 5M4 16v5h16v-5',download:'M12 3v13m-5-5 5 5 5-5M4 17v4h16v-4',print:'M7 8V3h10v5M7 17H3V8h18v9h-4M7 15h10v6H7z',chevron:'m9 5 7 7-7 7',building:'M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6M9 10h.01M15 10h.01',user:'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM4 21a8 8 0 0 1 16 0',lock:'M6 11V7a6 6 0 0 1 12 0v4M4 11h16v10H4z',globe:'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm-10 10h20M12 2c5 5 5 15 0 20-5-5-5-15 0-20Z',alert:'M12 3 2 21h20L12 3Zm0 6v5m0 3h.01',copy:'M8 8h13v13H8zM3 16V3h13',menu:'M4 6h16M4 12h16M4 18h16'};
const ic=n=>'<svg class="ki-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="'+(paths[n]||paths.file)+'"/></svg>';
let root,preview,profiles=[],state,template,custom=[],defaultsByIndustry={},page='invoice',storage,sessionPersistent=true,modeKey,config,integrationLink,invoiceLink,assetsCSS,prefStore,prefPersistent=false,selectedIndustry="services",selectedTemplateId="",createLink="",resumeLink="";
const btn=(label,action,icon='',cls='')=>'<button class="ki-btn '+cls+'" type="button" data-action="'+esc(action)+'">'+(icon?ic(icon):'')+esc(label)+'</button>';
const field=(label,key,options={})=>'<label class="ki-field '+(options.wide?'wide':'')+'"><span>'+esc(label)+(options.required?' <b class="req">*</b>':'')+'</span>'+input(key,state[key],options)+'</label>';
function input(key,val,o={}){
 if(o.options){return '<select data-key="'+esc(key)+'" aria-label="'+esc(o.label||key)+'">'+o.options.map(a=>{const [v,n]=Array.isArray(a)?a:[a,a];return '<option value="'+esc(v)+'"'+(String(v)===String(val)?' selected':'')+'>'+esc(n)+'</option>'}).join('')+'</select>';}
 if(o.area)return '<textarea data-key="'+esc(key)+'" rows="'+(o.rows||2)+'" placeholder="'+esc(o.placeholder||'')+'">'+esc(val)+'</textarea>';
 return '<input data-key="'+esc(key)+'" type="'+(o.type||'text')+'" value="'+esc(val)+'" placeholder="'+esc(o.placeholder||'')+'" '+(o.type==='number'?'min="'+(o.min??0)+'" step="0.01" '+(o.max!=null?'max="'+o.max+'"':''):'')+(o.required?' required':'')+'>';
}
const section=(title,icon,body,action='')=>'<section class="ki-card"><header class="ki-cardhead"><h2>'+ic(icon)+esc(title)+'</h2>'+action+'</header>'+body+'</section>';
const fmt=v=>E.money(v/100,state.country);
const taxName=()=>state.country==='AE'?'VAT':'GST';
const lineInput=(i,k,v,type='text',attrs='')=>'<input aria-label="'+esc(k)+' for line '+(i+1)+'" data-line="'+i+'" data-lkey="'+k+'" type="'+type+'" value="'+esc(v)+'" '+attrs+'>';
const selLine=(i,k,value,options)=>'<select aria-label="'+esc(k)+' for line '+(i+1)+'" data-line="'+i+'" data-lkey="'+k+'">'+(k==='unit'&&value&&!options.includes(value)?[...options,value]:options).map(a=>{let [v,n]=Array.isArray(a)?a:[a,a];return '<option value="'+esc(v)+'"'+(v===value?' selected':'')+'>'+esc(n)+'</option>'}).join('')+'</select>';
function allTemplates(){return [...E.templates,...custom];}
function findTemplate(id){return allTemplates().find(t=>t.id===id)||E.templates[0];}
function hydrate(t){return {...structuredClone(E.templates.find(x=>x.layout===t.layout)||E.templates[0]),...structuredClone(t),columns:{...E.templates[0].columns,...t.columns},extraFields:Array.isArray(t.extraFields)?t.extraFields:[]};}
function useTemplate(id){const t=findTemplate(id);template=hydrate(t);state.templateId=t.id;state.logo=template.logo||'';}
function loadPrefs(){
 try{
  const raw=(storage.getItem(modeKey+'prefs-fallback')==='1'?storage.getItem(modeKey+'prefs'):prefStore.getItem(modeKey+'prefs')||storage.getItem(modeKey+'prefs'))||'{}';
  const p=JSON.parse(raw);
  custom=Array.isArray(p.custom)?p.custom.filter(t=>t&&typeof t.id==='string'&&t.id.startsWith('custom-')&&layouts.includes(t.layout)&&t.columns&&typeof t.name==='string'):[];
  defaultsByIndustry=p.defaults&&typeof p.defaults==='object'?p.defaults:{};
  selectedIndustry=Object.hasOwn(E.industry,p.industry)?p.industry:'services';
  // V1 stored per-industry defaults but not the selected industry. Infer a
  // single saved industry only when unambiguous; otherwise keep Services.
  if(!p.industry){const keys=Object.keys(defaultsByIndustry).filter(k=>Object.hasOwn(E.industry,k));if(keys.length===1)selectedIndustry=keys[0];}
  selectedTemplateId=allTemplates().some(t=>t.id===p.selected)?p.selected:'';
  const a=p.applied;
  if(a&&['IN','AE'].includes(a.country)&&Object.hasOwn(E.industry,a.industry)&&['standard','einvoice'].includes(a.mode)&&typeof a.location==='string'&&a.template&&layouts.includes(a.template.layout)&&a.template.columns&&typeof a.template.id==='string'&&typeof a.template.name==='string'){
    applied={country:a.country,industry:a.industry,location:a.location,mode:a.mode,template:hydrate(a.template),appliedAt:String(a.appliedAt||'')};
  }

 }catch{}
}
function savePrefs(){
 const data=JSON.stringify({custom,defaults:defaultsByIndustry,industry:selectedIndustry,selected:selectedTemplateId,applied});
 try{prefStore.setItem(modeKey+'prefs',data);try{storage.setItem(modeKey+'prefs-fallback','0');}catch{}return prefPersistent||sessionPersistent;}catch{
  try{storage.setItem(modeKey+'prefs',data);storage.setItem(modeKey+'prefs-fallback','1');prefStore=storage;prefPersistent=false;return sessionPersistent;}catch{return false;}
 }
}
const nativeLink=(text,href,icon,cls='')=>'<a class="ki-btn '+cls+'" href="'+esc(href)+'" data-kan-full-page="true">'+(icon?ic(icon):'')+esc(text)+'</a>';
function getProfile(){return E.resolveProfile(state,profiles);}
function today(){const d=new Date();return [d.getFullYear(),String(d.getMonth()+1).padStart(2,'0'),String(d.getDate()).padStart(2,'0')].join('-');}
function readAppliedLocation(a){return !a.location||profiles.some(p=>p.key===a.location&&p.country===a.country);}
function setupSnapshot(){return {country:state.country,location:state.location,industry:state.industry,mode:state.mode,template:hydrate(template)};}
function configChanged(){if(!applied)return true;const current=setupSnapshot();return ['country','location','industry','mode'].some(k=>applied[k]!==current[k])||JSON.stringify(applied.template)!==JSON.stringify(current.template);}
function startSettings(){
 const a=applied;state=E.defaults(a?.country||'IN',a?.industry||selectedIndustry);
 state.date=today();state.location=a?.location??'';state.mode=a?.mode||'standard';
 useTemplate(a?.template.id||selectedTemplateId||'classic');
 if(a){template=hydrate(a.template);state.templateId=template.id;state.logo=template.logo||'';}
 // Restore the exact applied snapshot. Selecting a library card may choose a newer version.
}
function applySettings(){
 if(!['IN','AE'].includes(state.country)||!Object.hasOwn(E.industry,state.industry)||!['standard','einvoice'].includes(state.mode)){toast('Choose a valid invoice configuration.');return;}
 if(!readAppliedLocation(state)){toast('Select a legal location that belongs to the chosen region.');return;}
 if(state.mode==='einvoice'&&!getProfile().available){toast('Cannot apply e-Invoicing: '+getProfile().reason);return;}
 if(!allTemplates().some(t=>t.id===template.id)){toast('Select a saved template.');return;}
 const prior=applied,oldIndustry=selectedIndustry,oldTemplate=selectedTemplateId;
 applied={...setupSnapshot(),appliedAt:new Date().toISOString()};
 selectedIndustry=state.industry;selectedTemplateId=template.id;
 if(!savePrefs()){applied=prior;selectedIndustry=oldIndustry;selectedTemplateId=oldTemplate;toast('Settings were not applied. Browser storage is unavailable.');return;}
 render();toast(prefPersistent?'Invoice settings applied to new invoices in this browser.':'Invoice settings applied for the available browser session only.');
}
function settingsAction(){return preview?btn('Open Template Settings','go-templates','settings','primary'):nativeLink('Open Template Settings',settingsLink,'settings','primary');}
function setupRequired(){
 return section('Invoice configuration required','settings','<div class="ki-setup-required"><span class="ki-setup-icon">'+ic('settings')+'</span><h2>'+(!applied?'Apply your invoice settings first.':'Review your saved legal location.')+'</h2><p>'+(!applied?'Region, legal location, invoice workflow and the default template are managed under Settings → Sales Invoice → Template Settings. Apply the configuration once, then return to Create Invoice.':'The saved legal location is no longer available for this region. Review and apply the configuration in Settings before starting a new invoice.')+'</p>'+settingsAction()+'</div>');
}
function shell(){
 const sales=page==='invoice'||page==='setup-required',builder=page==='builder',gallery=page==='templates';
 const crumb=sales?'Sales <span>›</span> Invoices <span>›</span> Create Invoice':'Settings <span>›</span> Sales Invoice <span>›</span> '+(builder?'Invoice Template Builder':gallery?'Template Settings':'Integration Preview');
 const title=sales?'Create Sales Invoice':builder?'Invoice Template Builder':gallery?'Invoice Template Settings':'Integration Preview';
 const sub=page==='setup-required'?'Configure the invoice workspace in Settings before creating an invoice.':sales?'Create an invoice using the applied region and template.':builder?'Design a reusable invoice layout and its fields.':gallery?'Set the invoice profile and reusable document format for new sales invoices.':preview?'Demonstration only · configure sample activation.':'Read-only legal-location activation from Integrations.';
 const resume=sales&&root.dataset.fresh==='1'&&storage.getItem(modeKey+'draft')&&!preview&&resumeLink?nativeLink('Resume Saved Draft',resumeLink,'file'):'';
 const actions=page==='invoice'?resume+btn('Save Draft','save','save')+btn('Preview','preview','eye')+btn('Validate Draft','validate','check','primary'):page==='setup-required'?resume:builder?btn('Cancel','cancel-builder')+btn('Save Template','save-template','save','primary'):gallery?btn('Create Invoice Template','create-template','plus')+btn('Apply Settings','apply-settings','check','primary'):'';
 const nav=preview?'<div class="ki-nav"><button class="'+(sales?'selected':'')+'" data-action="go-invoice">'+ic('file')+' Create Invoice</button><button class="'+(gallery||builder?'selected':'')+'" data-action="go-templates">'+ic('grid')+' Template Settings</button><button class="'+(page==='integration'?'selected':'')+'" data-action="go-integration">'+ic('settings')+' Integration Preview</button><span class="ki-mode-chip">DEMO</span></div>':'';
 return '<header class="ki-header"><div class="ki-title"><a class="ki-back" '+(sales&&invoiceLink?'href="'+esc(invoiceLink)+'" data-kan-full-page="true"':'href="#back" data-studio-back="true"')+' aria-label="Back">'+ic('back')+'</a><div><div class="ki-crumb">'+crumb+'</div><h1>'+title+'</h1><p>'+sub+'</p></div></div><div class="ki-actions">'+actions+'</div></header>'+nav;
}
const actionFor=(label,action,id,cls='')=>'<button class="ki-btn '+cls+'" type="button" data-action="'+action+'" data-template="'+esc(id)+'">'+esc(label)+'</button>';
function formatCards(){
 return '<div class="ki-format-grid">'+allTemplates().map(t=>{
 const picked=template.id===t.id,isApplied=applied?.template.id===t.id;
 return '<article class="ki-format-card '+(picked?'is-selected':'')+' '+(t.id==='classic'?'featured':'')+'"><button class="ki-format-thumb" data-action="select-format" data-template="'+esc(t.id)+'" aria-label="'+esc('Select '+t.name)+'">'+mini(t)+(picked?'<span class="ki-format-check">'+ic('check')+'</span>':'')+'</button><div class="ki-format-info"><div class="ki-format-name"><strong>'+esc(t.name)+'</strong><span class="ki-inline">'+(picked?'<span class="ki-status good">Selected</span>':'')+(isApplied?'<span class="ki-status">Applied</span>':'')+'</span></div><p>'+esc(t.description||'Custom invoice format')+'</p><div class="ki-inline">'+actionFor(picked?'Selected':'Select','select-format',t.id,picked?'selected-action':'')+actionFor('Preview','preview-format',t.id)+actionFor('Customize','edit-template',t.id)+actionFor('Duplicate','duplicate-template',t.id)+(t.id.startsWith('custom-')?actionFor('Delete','delete-template',t.id):'')+'</div></div></article>';
 }).join('')+'</div>';
}
function profileSettings(){
 const p=getProfile(),active=state.mode==='einvoice',locs=profiles.filter(x=>x.country===state.country).map(x=>[x.key,x.label||x.key]);
 const missing=state.location&&!locs.some(x=>x[0]===state.location);
 const locationOptions=[['','No integration profile (standard only)'],...(missing?[[state.location,'Unavailable: '+state.location]]:[]),...locs];
 return '<section class="ki-card ki-select-context ki-profile-settings"><header class="ki-cardhead"><h2>'+ic('building')+' Regional & invoice preferences</h2><span class="ki-config-status '+(configChanged()?'pending':'applied')+'">'+(configChanged()?'Unapplied changes':'Settings applied')+'</span></header><div class="ki-context-grid">'+field('Region / jurisdiction','country',{options:[['IN','India'],['AE','United Arab Emirates']]})+'<label class="ki-field"><span>Billing currency</span><input value="'+E.currency(state.country)+'" readonly aria-label="Billing currency"></label>'+field('Legal location','location',{options:locationOptions})+field('Industry profile','industry',{options:Object.entries(E.industry).map(([k,v])=>[k,v.name])})+'</div><div class="ki-mode-strip"><button data-action="standard" class="ki-mode '+(!active?'active':'')+'">'+ic('file')+'<span><strong>Standard Invoice</strong><small>Regular invoice workflow</small></span></button><button data-action="einvoice" class="ki-mode '+(active?'active':'')+(!p.available?' locked':'')+'" '+(!p.available?'aria-disabled="true"':'')+'>'+ic(p.available?'globe':'lock')+'<span><strong>'+(state.country==='AE'?'UAE':'India')+' e-Invoicing</strong><small>'+esc(p.available?'Enabled in Integrations':'Unavailable for this location')+'</small></span></button><div class="ki-mode-state"><span class="ki-status '+(p.available?'good':'neutral')+'">'+esc(p.available?'Integration enabled':'Integration unavailable')+'</span><small>'+esc(p.reason)+'</small></div></div><div class="ki-settings-reference"><span>'+ic('lock')+' Applied preferences will be read-only on new sales invoices.</span>'+(preview?btn('Integration Preview','go-integration','settings'):integrationLink?nativeLink('Integration Settings',integrationLink,'external'):'')+'</div></section>';
}
function invoicePage(){
 const p=getProfile(),active=state.mode==='einvoice',ei=state.country==='AE'?'UAE e-Invoicing':'India e-Invoicing',i=E.industry[state.industry]||E.industry.services;
 const notice=active&&!p.available?'<div class="ki-config-warning" role="alert">'+ic('alert')+'<div><strong>e-Invoicing is unavailable for this invoice date or legal location.</strong><small>'+esc(p.reason)+' The applied mode has not been changed. Correct the date or review Settings and Integrations before validating.</small></div></div>':!readAppliedLocation(state)?'<div class="ki-config-warning" role="alert">'+ic('alert')+'<div><strong>Saved legal location is unavailable.</strong><small>This draft retains its original location. Review configuration before validation.</small></div></div>':'';
 const context='<div class="ki-invoice-context"><div><small>Invoice template</small><strong>'+esc(template.name)+'</strong></div><div><small>Jurisdiction / currency</small><strong>'+ (state.country==='IN'?'India · INR':'UAE · AED')+'</strong></div><div><small>Legal location</small><strong>'+esc(profiles.find(x=>x.key===state.location)?.label||state.location||'Not configured')+'</strong></div><div><small>Industry</small><strong>'+esc(i.name)+'</strong></div><div><small>Invoice mode</small><strong>'+esc(active?ei:'Standard Invoice')+'</strong></div></div>';
 const buyer=section('Customer Details','user','<div class="ki-fields">'+field('Customer / legal name','customer',{required:true,wide:true})+field(state.country==='AE'?'Buyer TRN':'Buyer GSTIN','buyerTax',{placeholder:state.country==='AE'?'15-digit TRN':'GSTIN',wide:true})+field('Billing address','buyerAddress',{area:true,wide:true})+(state.country==='IN'&&template.showPan!==false?field('Buyer PAN','buyerPan',{wide:true}):'')+'</div>');
 const details=section('Invoice Details','file','<div class="ki-fields">'+field('Invoice number','number',{required:true})+field('Invoice date','date',{type:'date',required:true})+field('Due date','due',{type:'date',required:true})+field('Sales order / PO','order')+'<label class="ki-field"><span>Currency</span><input value="'+E.currency(state.country)+'" readonly></label>'+field('Pricing method','pricing',{options:[['exclusive','Tax Exclusive'],['inclusive','Tax Inclusive']]})+'</div>');
 const issuer=section('Business & Tax Details','building','<div class="ki-fields">'+field('Seller / legal name','seller',{wide:true})+field('Seller address','sellerAddress',{area:true,wide:true})+field(state.country==='AE'?'Seller TRN':'Seller GSTIN','sellerTax',{wide:true,placeholder:'Enter registration number'})+field(state.country==='AE'?'Supply treatment':'Tax treatment','taxType',{options:state.country==='AE'?[['intra','UAE VAT']]:[['intra','CGST + SGST'],['inter','IGST']],wide:true})+'</div>');
 const compliance=active?section(state.country==='IN'?'India e-Invoice Data':'UAE e-Invoice Data','globe','<div class="ki-info"><div>'+ic('alert')+'</div><span><strong>Draft only · no provider transmission</strong><small>'+esc(state.country==='IN'?'IRN, acknowledgement and signed QR are returned by the existing IRP workflow.':'Electronic invoice exchange must use the configured accredited provider; a PDF is not the structured submission.')+'</small></span></div><div class="ki-fields compliance">'+(state.country==='IN'?field('Supplier state code','sellerState')+field('Buyer state code','buyerState')+field('Place of supply code','pos')+field('Transaction type','transaction',{options:['B2B']}):field('Seller emirate','emirate')+field('Buyer emirate','buyerEmirate')+field('Seller participant ID','endpoint')+field('Buyer participant ID','buyerEndpoint'))+'</div><div class="ki-compliance-meta"><span>Provider status: <strong>'+esc(p.profile?.connection||'Not verified')+'</strong></span><span>Effective from: <strong>'+esc(p.profile?.startDate||'Not configured')+'</strong></span></div>'):'';
 let cols='<th>#</th><th>Product / Service</th><th>'+esc(i.ref)+'</th><th>HSN / SAC</th><th>Qty / Unit</th><th>Unit rate ('+E.currency(state.country)+')</th><th>Disc. %</th><th>'+taxName()+' %</th><th>Amount</th><th></th>';
 const totals=E.calculate(state),lines=state.items.map((x,j)=>'<tr><td class="line-num">'+(j+1)+'</td><td class="item-cell">'+lineInput(j,'name',x.name)+lineInput(j,'desc',x.desc)+'</td><td>'+lineInput(j,'ref',x.ref)+'</td><td>'+lineInput(j,'code',x.code)+'</td><td><div class="ki-qty">'+lineInput(j,'qty',x.qty,'number','min="0" step="0.01"')+selLine(j,'unit',x.unit,['Nos','Hours','Days','Months','Nights','Kg','Meter','Box','Milestone','Service'])+'</div></td><td>'+lineInput(j,'rate',x.rate,'number','min="0" step="0.01"')+'</td><td>'+lineInput(j,'discount',x.discount,'number','min="0" max="100" step="0.01"')+'</td><td>'+lineInput(j,'tax',x.tax,'number','min="0" max="100" step="0.01"')+(state.country==='AE'?selLine(j,'category',x.category,[['standard','Standard'],['zero','Zero rated'],['exempt','Exempt'],['out','Out of scope']]):'')+'</td><td class="ki-amount" data-line-total="'+j+'">'+esc(fmt(totals.rows[j].total))+'</td><td><button data-action="delete-line" data-index="'+j+'" class="ki-icon-btn danger" aria-label="Delete line">'+ic('trash')+'</button></td></tr>').join('');
 const items=section('Invoice Items','grid','<div class="ki-table-scroll"><table class="ki-items"><thead><tr>'+cols+'</tr></thead><tbody>'+lines+'</tbody></table></div><div class="ki-item-foot">'+btn('Add Line','add-line','plus','text')+'<span>'+state.items.length+' line item(s)</span></div>','<div class="ki-inline">'+btn('Load Industry Sample','sample','file')+btn('Bulk CSV','csv-import','upload')+btn('Add Product / Service','add-line','plus','primary')+'<input type="file" accept=".csv,text/csv" data-csv hidden aria-label="Import item CSV">'+'</div>');
 const metaRows=state.meta.map((m,j)=>'<div class="ki-meta-row"><input data-meta="'+j+'" data-mkey="label" aria-label="Custom field name" value="'+esc(m.label)+'" placeholder="Field name"><input data-meta="'+j+'" data-mkey="value" aria-label="Custom field value" value="'+esc(m.value)+'" placeholder="Value"><button data-action="remove-meta" data-index="'+j+'" class="ki-icon-btn danger" aria-label="Remove field">'+ic('trash')+'</button></div>').join('');
 const meta=section('Additional Information','grid','<div class="ki-fields">'+field('Tags / classification','tag',{wide:true})+'</div><div class="ki-meta">'+metaRows+'</div>',btn('Add Custom Field','add-meta','plus'));
 const terms=section('Payment & Terms','file','<div class="ki-fields">'+field('Payment terms','terms',{options:['Net 30 Days','Net 15 Days','Due on Receipt','Net 60 Days']})+field('Payment mode','payment',{options:['Bank Transfer','UPI','Card','Cash','Cheque','Online']})+field('Payment instructions','bank',{area:true,wide:true})+field('Remarks / Terms','remarks',{area:true,wide:true,rows:3})+'</div>');
 const ship=section('Shipping & Adjustments','building','<div class="ki-fields">'+field('Shipping method','shipMethod',{options:['Not applicable','Courier','Road','Pickup','Air','Sea']})+field('Shipping / Delivery address','shipAddress',{area:true,wide:true})+field('Ship-to legal name','shipName')+field(state.country==='IN'?'Ship-to GSTIN':'Ship-to TRN','shipTax')+(state.country==='IN'&&template.showPan!==false?field('Ship-to PAN','shipPan'):'')+field('Shipping fee','shipping',{type:'number',max:10000000})+field('Shipping '+taxName()+' %','shippingTax',{type:'number',max:100})+field('Rounding / adjustment','adjustment',{type:'number',min:-1000000000,max:1000000000,wide:true})+'</div>');
 const sum=section('Invoice Summary','file','<div id="ki-summary"></div>');
 return '<div class="ki-main ki-invoice-wide">'+context+notice+'<div class="ki-three">'+buyer+details+issuer+'</div>'+compliance+items+'<div class="ki-two">'+terms+ship+'</div><div class="ki-two">'+meta+sum+'</div><footer class="ki-note">Draft workspace only. Original ERP posting, payment, inventory and provider submission remain unchanged.</footer></div>';

}
function summaryHTML(t){
 const lines=[[state.pricing==='inclusive'?'Item subtotal (tax inc.)':'Item subtotal',t.gross],['Line discounts',-t.discount],['Taxable / net amount',t.base],['Shipping included in net',t.ship.base]];
 let tax=state.country==='AE'?[['VAT',t.vat]]:state.taxType==='inter'?[['IGST',t.igst]]:[['CGST',t.cgst],['SGST',t.sgst]];
 return '<dl class="ki-summary">'+[...lines,...tax,['Adjustment',t.adjustment]].filter(([n,v])=>v!==0||['Item subtotal','Item subtotal (tax inc.)','Taxable / net amount'].includes(n)).map(([n,v])=>'<div><dt>'+esc(n)+'</dt><dd>'+esc(fmt(v))+'</dd></div>').join('')+'</dl><div class="ki-total"><span>Total Amount</span><strong>'+esc(fmt(t.total))+'</strong></div>';
}
function genericPaperHTML(t){
 const c=template.columns||{},active=state.mode==='einvoice',taxId=state.country==='IN'?'GSTIN':'TRN',ind=E.industry[state.industry]||E.industry.services;
 // Mandatory demonstration columns are locked on electronic mode; layout changes cannot remove tax data.
 const code=active&&state.country==='IN'||c.code, tax=active||c.tax, discount=c.discount||state.items.some(x=>Number(x.discount)>0);
 const font=['Inter','Segoe UI','Arial','Georgia'].includes(template.font)?template.font:'Arial',accent=/^#[0-9a-f]{6}$/i.test(template.accent)?template.accent:'#1459e0';
 const logo=template.showLogo&&/^data:image\/(?:png|jpeg|webp);base64,[A-Za-z0-9+/=]+$/.test(state.logo)?'<img class="ki-logo-img" alt="Company logo" src="'+esc(state.logo)+'">':'<span class="ki-brand-mark">K</span>';
 const head='<header class="ki-paper-header"><div class="ki-brand">'+(template.showLogo?logo:'')+'<div><strong>'+esc(state.seller)+'</strong><small>'+esc(state.sellerAddress)+'</small>'+(state.sellerTax?'<small>'+taxId+': '+esc(state.sellerTax)+'</small>':'')+'</div></div><div class="ki-doc-title"><strong>'+esc(template.title||'TAX INVOICE')+'</strong><span>'+esc(state.number)+'</span><small>DRAFT · NOT ISSUED</small></div></header>';
 const parties='<div class="ki-paper-parties"><div><label>BILL TO</label><b>'+esc(state.customer||'Customer')+'</b><small>'+esc(state.buyerAddress)+'</small>'+(state.buyerTax?'<small>'+taxId+': '+esc(state.buyerTax)+'</small>':'')+'</div><div><dl><div><dt>Invoice date</dt><dd>'+esc(state.date)+'</dd></div><div><dt>Due date</dt><dd>'+esc(state.due)+'</dd></div><div><dt>Order ref.</dt><dd>'+esc(state.order||'—')+'</dd></div><div><dt>Currency</dt><dd>'+E.currency(state.country)+'</dd></div></dl></div></div>';
 const compliance=active?'<div class="ki-paper-compliance"><b>'+esc(state.country==='IN'?'INDIA E-INVOICE · PENDING IRP':'UAE E-INVOICE · PENDING PROVIDER')+'</b><span>'+esc(state.country==='IN'?'Place of supply: '+(state.pos||'—')+' · IRN / signed QR not issued':'Emirate: '+state.emirate+' · Participant: '+(state.endpoint||'Not entered'))+'</span><small>No registration or exchange has occurred.</small></div>':'';
 const meta=template.showCustom&&state.meta.length?'<div class="ki-paper-custom">'+state.meta.filter(m=>m.label.trim()).map(m=>'<div><label>'+esc(m.label)+'</label><span>'+esc(m.value)+'</span></div>').join('')+'</div>':'';
 let headers=['#','Item',...(c.reference?[ind.ref]:[]),...(code?['Code']:[]),'Qty','Rate',...(discount?['Disc.']:[]),...(tax?[taxName()]:[]),'Amount'];
 let rows=state.items.map((x,i)=>'<tr><td>'+(i+1)+'</td><td><b>'+esc(x.name||'Item')+'</b>'+(c.description&&x.desc?'<small>'+esc(x.desc)+'</small>':'')+'</td>'+(c.reference?'<td>'+esc(x.ref)+'</td>':'')+(code?'<td>'+esc(x.code)+'</td>':'')+'<td>'+esc(x.qty)+(c.unit?'<small>'+esc(x.unit)+'</small>':'')+'</td><td>'+esc(fmt(E.minor(x.rate)))+'</td>'+(discount?'<td>'+esc(x.discount)+'%</td>':'')+(tax?'<td>'+esc(t.rows[i].rate)+'%</td>':'')+'<td>'+esc(fmt(t.rows[i].total))+'</td></tr>').join('');
 return '<article class="ki-paper layout-'+esc(template.layout)+'" style="--paper-accent:'+accent+';--paper-font:'+esc(font)+'">'+head+parties+compliance+meta+'<table class="ki-paper-table"><thead><tr>'+headers.map(x=>'<th>'+esc(x)+'</th>').join('')+'</tr></thead><tbody>'+rows+'</tbody></table><div class="ki-paper-bottom"><div class="ki-paper-text">'+(template.showShip&&state.shipAddress?'<b>Delivery</b><small>'+esc(state.shipAddress)+'</small>':'')+(template.showTerms?'<b>Payment Terms</b><small>'+esc(state.terms)+' · '+esc(state.payment)+'</small><small>'+esc(state.remarks)+'</small>':'')+(template.showBank?'<b>Payment Instructions</b><small>'+esc(state.bank)+'</small>':'')+'</div><div class="ki-paper-money">'+summaryHTML(t)+'</div></div><footer class="ki-paper-footer"><small>Thank you for your business.</small>'+(template.showSignature!==false?'<span>For '+esc(state.seller)+'<br><b>Authorised Signatory</b></span>':'')+'</footer><div class="ki-paper-disclaimer">DRAFT PREVIEW · Illustrative only · Not a statutory invoice or registered e-Invoice.</div></article>';
}
function paperHTML(t){
 if(template.layout!=='classic')return genericPaperHTML(t);
 const taxId=state.country==='IN'?'GSTIN':'TRN',isIn=state.country==='IN',accent=/^#[0-9a-f]{6}$/i.test(template.accent)?template.accent:'#626970',font=['Inter','Segoe UI','Arial','Georgia'].includes(template.font)?template.font:'Arial';
 const lines=state.items.map(x=>x.code).filter(Boolean),hsn=state.hsnHeader||(lines.length&&new Set(lines).size===1?lines[0]:'');
 const date=v=>/^\d{4}-\d{2}-\d{2}$/.test(v||'')?v.split('-').reverse().join('/'):v;
 const entry=(label,value)=>'<div class="ki-classic-entry"><dt>'+esc(label)+'</dt><dd>: '+esc(value||'—')+'</dd></div>';
 const addr=(name,address,tax,pan)=>'<strong>'+esc(name||'—')+'</strong><div class="ki-address-lines">'+esc(address||'')+'</div>'+(tax?'<div>'+taxId+' '+esc(tax)+'</div>':'')+(isIn&&template.showPan!==false&&pan?'<div>PAN '+esc(pan)+'</div>':'');
 const logo=template.showLogo&&/^data:image\/(?:png|jpeg|webp);base64,[A-Za-z0-9+/=]+$/.test(state.logo)?'<img class="ki-classic-logo" alt="Company logo" src="'+esc(state.logo)+'">':template.showLogo?'<span class="ki-classic-logo-placeholder">COMPANY<br>LOGO</span>':'';
 const generic=genericPaperHTML(t);
 const tail=generic.substring(generic.indexOf(state.mode==='einvoice'?'<div class="ki-paper-compliance"':template.showCustom&&state.meta.length?'<div class="ki-paper-custom"':'<table class="ki-paper-table"'));
 const same=state.shipAddress==='Same as billing address'||!state.shipAddress;
 return '<article class="ki-paper layout-classic density-'+(template.density==='compact'?'compact':'standard')+'" style="--paper-accent:'+accent+';--paper-font:'+esc(font)+'"><div class="ki-classic-box"><header class="ki-classic-header"><div>'+logo+'</div><div class="ki-classic-issuer"><strong>'+esc(state.seller||'Company name')+'</strong><div class="ki-address-lines">'+esc(state.sellerAddress)+'</div>'+(state.sellerTax?'<div>'+taxId+' '+esc(state.sellerTax)+'</div>':'')+'</div><div class="ki-classic-title">'+esc(template.title||'TAX INVOICE')+'<small>DRAFT · NOT ISSUED</small></div></header><div class="ki-classic-grid"><dl>'+entry('Invoice #',state.number)+entry('Invoice Date',date(state.date))+entry('P.O.#',state.order)+'</dl><dl>'+entry('Place Of Supply',isIn?(state.posLabel||state.pos):state.emirate)+(isIn?entry('HSN Code',hsn)+(template.showMsme!==false?entry('MSME',state.msme):'')+(template.showTds!==false?entry('Tax Deduction Comment',state.taxComment):''):'')+entry('Due Date',date(state.due))+'</dl></div><div class="ki-classic-grid '+(!template.showShip?'single':'')+'"><div class="ki-classic-address"><h3>'+esc(template.billTitle||'Billing Details')+'</h3><div>'+addr(state.customer,state.buyerAddress,state.buyerTax,state.buyerPan)+'</div></div>'+(template.showShip?'<div class="ki-classic-address"><h3>'+esc(template.shipTitle||'Shipping Details')+'</h3><div>'+addr(state.shipName||state.customer,same?state.buyerAddress:state.shipAddress,state.shipTax||(same?state.buyerTax:''),state.shipPan||(same?state.buyerPan:''))+'</div></div>':'')+'</div>'+tail.replace('</article>','')+'</div></article>';
}
function mini(t){if(t.layout==='classic')return '<div class="ki-mini mini-classic" style="--paper-accent:'+esc(/^#[a-f0-9]{6}$/i.test(t.accent)?t.accent:'#626970')+'"><div class="mini-classic-head"><b>LOGO</b><div><strong>Company Limited</strong><i></i><i></i></div><span>'+esc(t.title||'TAX INVOICE')+'</span></div><div class="mini-classic-metadata"><div>Invoice # <i></i><br>Invoice Date <i></i><br>P.O.# <i></i></div><div>Place Of Supply <i></i><br>HSN Code <i></i><br>MSME <i></i><br>Tax Deduction Comment <i></i><br>Due Date <i></i></div></div><div class="mini-classic-address"><div><b>Billing Details</b><i></i><i></i><i></i><i></i></div><div><b>Shipping Details</b><i></i><i></i><i></i><i></i></div></div><div class="ki-mini-table">'+Array.from({length:4},()=>'<i></i>').join('')+'</div><div class="ki-mini-total"></div></div>';return '<div class="ki-mini layout-'+esc(t.layout)+'" style="--paper-accent:'+esc(/^#[a-f0-9]{6}$/i.test(t.accent)?t.accent:'#1459e0')+'"><div class="ki-mini-head"><b>K</b><span>'+esc(t.title||'INVOICE')+'</span></div><div class="ki-mini-pair"><div><i></i><i></i><i></i></div><div><i></i><i></i></div></div><div class="ki-mini-table">'+Array.from({length:4},(_,i)=>'<i></i>').join('')+'</div><div class="ki-mini-total"></div><div class="ki-mini-end"></div></div>';}
function templatePage(){
 const status=applied?'<div class="ki-applied-summary"><div><small>Currently applied</small><strong>'+esc(applied.country==='IN'?'India · INR':'UAE · AED')+' &nbsp;·&nbsp; '+esc(applied.template.name)+'</strong><small>'+esc(E.industry[applied.industry].name)+' · '+esc(applied.mode==='einvoice'?'e-Invoicing':'Standard Invoice')+'</small></div><span class="ki-status good">'+ic('check')+' Active for new invoices</span></div>':'<div class="ki-applied-summary"><div><small>Current configuration</small><strong>Not applied</strong><small>Apply settings to enable new invoice entry.</small></div></div>';
 return status+profileSettings()+section('Default invoice template','grid','<div class="ki-gallery-heading"><div><strong>'+allTemplates().length+' available formats</strong><small>Choose a format and apply the settings. Saved drafts keep their existing format.</small></div></div>'+formatCards())+'<div class="ki-selection-footer"><div><strong>'+esc(template.name)+'</strong><small>'+esc(state.country==='IN'?'India · INR':'UAE · AED')+' · '+esc(E.industry[state.industry].name)+' · '+(state.mode==='einvoice'?'e-Invoicing':'Standard Invoice')+'</small></div><div class="ki-inline">'+btn('Reset Changes','reset-settings')+btn('Apply Settings','apply-settings','check','primary')+'</div></div>';
}
function builderPage(){
 const tf=(title,key,opts='')=>'<label class="ki-field"><span>'+esc(title)+'</span><input data-tkey="'+esc(key)+'" value="'+esc(template[key]||'')+'" '+opts+'></label>';
 const ts=(title,key,options)=>'<label class="ki-field"><span>'+esc(title)+'</span><select data-tkey="'+key+'">'+options.map(([v,n])=>'<option value="'+esc(v)+'" '+(template[key]===v?'selected':'')+'>'+esc(n)+'</option>').join('')+'</select></label>';
 const ck=(name,key)=>'<label class="ki-check"><input type="checkbox" data-tkey="'+key+'" '+((key.startsWith('columns.')?template.columns[key.split('.')[1]]:template[key]!==false)?'checked':'')+'><span>'+esc(name)+'</span></label>';
 const columns=[['Description','columns.description'],['HSN / SAC','columns.code'],['Unit of measure','columns.unit'],['Line discount','columns.discount'],['Tax rate','columns.tax'],['Item reference','columns.reference']];
 const blocks=[['Company logo','showLogo'],['Shipping details','showShip'],['Payment instructions','showBank'],['Terms & remarks','showTerms'],['Custom fields','showCustom'],['Authorised signature area','showSignature'],...(template.layout==='classic'?[['MSME registration','showMsme'],['Tax deduction comment','showTds'],['Buyer / ship-to PAN','showPan']]:[])];
 const extras=template.extraFields.map((m,j)=>'<div class="ki-meta-row"><input data-extra="'+j+'" data-ekey="label" value="'+esc(m.label)+'" placeholder="Field label" aria-label="Field label"><input data-extra="'+j+'" data-ekey="value" value="'+esc(m.value||'')+'" placeholder="Default value (optional)" aria-label="Default field value"><button class="ki-icon-btn danger" data-action="remove-extra" data-index="'+j+'" aria-label="Remove custom field">'+ic('trash')+'</button></div>').join('');
 return '<div class="ki-builder-layout"><div class="ki-main">'+section('Template identity','file','<div class="ki-fields">'+tf('Template name','name','maxlength="80"')+tf('Document title','title','maxlength="50"')+ts('Base layout','layout',E.templates.map(t=>[t.layout,t.name]))+ts('Typography','font',['Inter','Segoe UI','Arial','Georgia'].map(x=>[x,x]))+tf('Accent / border colour','accent','type="color"')+(template.layout==='classic'?ts('Spacing','density',[['standard','Standard'],['compact','Compact']])+tf('Billing heading','billTitle','maxlength="40"')+tf('Shipping heading','shipTitle','maxlength="40"'):'')+'<label class="ki-field wide"><span>Company logo (PNG, JPG or WebP · 512 KB max)</span><input type="file" accept="image/png,image/jpeg,image/webp" data-logo></label></div>'+btn('Remove Logo','remove-logo','trash'))+section('Document sections','settings','<div class="ki-checkgrid">'+blocks.map(([n,k])=>ck(n,k)).join('')+'</div>')+section('Line item columns','grid','<div class="ki-checkgrid">'+columns.map(([n,k])=>ck(n,k)).join('')+'</div><p class="ki-note">Electronic mode retains mandatory tax columns; discounts in use remain visible.</p>')+section('Reusable custom fields','grid','<div class="ki-meta">'+extras+'</div><p class="ki-note">These fields will be available in new invoices using this format.</p>',btn('Add Field','add-extra','plus'))+'</div><aside class="ki-preview ki-builder-preview"><div class="ki-preview-head"><div><strong>Template preview</strong><small>Illustrative sample · builder only</small></div>'+btn('Enlarge','preview','eye')+'</div><div id="ki-paper"></div></aside></div>';
}
function sampleForTemplate(){
 let s=E.defaults(state.country,state.industry);
 return {...s,mode:page==='builder'?'standard':state.mode,number:'INV-DEMO-001',seller:state.country==='AE'?'Demo Company LLC':'Demo Company Pvt. Ltd.',customer:'Sample Customer Ltd.',sellerTax:'',buyerTax:'',sellerAddress:state.country==='AE'?'123 Business Avenue\nDubai, UAE':'123 Business Park\nMumbai, Maharashtra, India',buyerAddress:state.country==='AE'?'45 Business Bay\nDubai, UAE':'45 Business Avenue\nMumbai, Maharashtra, India',posLabel:'Maharashtra (27)',hsnHeader:'',msme:'',taxComment:'',logo:template.logo||'',meta:[...s.meta,...template.extraFields.map(x=>({...x}))]};
}
function withSample(fn){const prev=state;state=sampleForTemplate();try{return fn();}finally{state=prev;}}
function openBuilder(id,duplicate=false){
 builderReturn={state:structuredClone(state),template:structuredClone(template)};
 const original=findTemplate(id||'classic');editingId=!duplicate&&id?.startsWith('custom-')?id:null;template=hydrate(original);if(!editingId){template.id='custom-draft';template.name=duplicate?original.name+' Copy':id?original.name+' Custom':'New Invoice Template';}
 state=sampleForTemplate();go('builder');
}
function closeBuilder(){if(builderReturn){state=builderReturn.state;template=builderReturn.template;builderReturn=null;}editingId=null;go('templates');}
function attachTemplateFields(){for(const m of template.extraFields||[]){if(m.label.trim()&&!state.meta.some(x=>x.label.toLowerCase()===m.label.toLowerCase()))state.meta.push({label:m.label,value:m.value||''});}}
function initialiseNewInvoice(){
 if(!applied||!readAppliedLocation(applied)){startSettings();page='setup-required';return;}
 const {country,industry,location,mode}=applied,date=today();
 template=hydrate(applied.template);
 state={...E.defaults(country,industry),country,industry,location,date,mode,templateId:template.id,logo:template.logo||'',number:'',order:'',customer:'',buyerTax:'',buyerAddress:'',seller:'',sellerAddress:'',sellerTax:'',shipAddress:'Same as billing address',items:[E.emptyItem()],meta:E.industry[industry].meta.map(([label])=>({label,value:''})),bank:'',tag:'',buyerState:'',sellerState:'',pos:'',emirate:'',buyerEmirate:'',sellerEmail:''};
 const d=new Date(date+'T00:00:00Z');d.setUTCDate(d.getUTCDate()+30);state.due=d.toISOString().slice(0,10);
 attachTemplateFields();page='invoice';
}
function newInvoice(){initialiseNewInvoice();render();g.scrollTo(0,0);}
function integrationPage(){
 const intro=preview?'Standalone sample profiles: changes are not sent to ERP.':'Live, read-only status from the existing Integration configuration. No changes or provider requests are made here.';
 const cards=profiles.map(p=>'<div class="ki-profile"><div><span class="ki-flag">'+esc(p.country)+'</span><h3>'+esc(p.label)+'</h3><p>'+esc(p.country==='IN'?'India · IRP workflow':'UAE · Electronic invoice exchange')+'</p></div>'+(preview?'<label class="ki-switch"><input type="checkbox" data-profile="'+esc(p.key)+'" data-pkey="enabled" '+(p.enabled?'checked':'')+'><span>Enabled</span></label>':'<span class="ki-status '+(p.enabled?'good':'neutral')+'">'+(p.enabled?'Enabled':'Disabled')+'</span>')+(preview?'<label class="ki-field"><span>Effective date</span><input type="date" data-profile="'+esc(p.key)+'" data-pkey="startDate" value="'+esc(p.startDate)+'"></label>':'<div><small>Effective date</small><h3>'+esc(p.startDate||'Not configured')+'</h3></div>')+'<div><small>Provider connection</small><p>'+esc(p.connection||'Not verified')+'</p></div></div>').join('');
 return '<div class="ki-integration">'+section('Location-based e-Invoicing activation','globe','<p class="ki-note">'+intro+'</p><div class="ki-profiles">'+(cards||'<div class="ki-info"><span>No India or UAE location profile is available. Configure the existing integration and reload.</span></div>')+'</div><p class="ki-note">Activation status does not establish legal applicability, provider readiness or certification.</p>',!preview&&integrationLink?nativeLink('Open Integration Settings',integrationLink,'external','primary'):'')+'</div>';
}
function refreshPreview(){
 const t=E.calculate(state),paper=root.querySelector('#ki-paper'),summary=root.querySelector('#ki-summary');
 if(paper)paper.innerHTML=page==='builder'?withSample(()=>paperHTML(E.calculate(state))):paperHTML(t);if(summary)summary.innerHTML=summaryHTML(t);
 t.rows.forEach((row,i)=>{const td=root.querySelector('[data-line-total="'+i+'"]');if(td)td.textContent=fmt(row.total);});
}
function render(){root.innerHTML=shell()+(page==='setup-required'?setupRequired():page==='invoice'?invoicePage():page==='builder'?builderPage():page==='templates'?templatePage():integrationPage());refreshPreview();}
function toast(msg){const el=document.createElement('div');el.className='ki-toast';el.setAttribute('role','status');el.textContent=msg;root.append(el);setTimeout(()=>el.remove(),3500);}
function dialog(title,html){const d=document.createElement('dialog');d.className='ki-dialog';d.innerHTML='<header><h2>'+esc(title)+'</h2><button data-action="close-dialog" class="ki-icon-btn" aria-label="Close">×</button></header><div class="ki-dialog-content">'+html+'</div>';root.append(d);d.showModal();d.addEventListener('close',()=>d.remove());return d;}
function showPreview(){const doc=page==='builder'?withSample(()=>paperHTML(E.calculate(state))):paperHTML(E.calculate(state));dialog('Invoice Preview · Draft','<div class="ki-full-paper">'+doc+'</div><div class="ki-inline ki-dialog-actions">'+(page==='builder'?'':btn('Print / Save PDF','print','print','primary')+btn('Export Draft JSON','export','download'))+btn('Close','close-dialog')+'</div>');}
function exportDraft(){let obj={draft:true,mode:state.mode,invoice:{...state,logo:undefined},template:{...template},totals:E.calculate(state),integration:{location:state.location,available:getProfile().available},warning:'Draft workspace only — not an IRP/ASP payload and not posted.'};const url=URL.createObjectURL(new Blob([JSON.stringify(obj,null,2)],{type:'application/json'}));const a=document.createElement('a');a.href=url;a.download='KAN-invoice-draft.json';a.click();setTimeout(()=>URL.revokeObjectURL(url),1500);}
function printPaper(){const d=document.createElement('div');d.id='ki-print-area';d.innerHTML=paperHTML(E.calculate(state));document.body.append(d);document.body.classList.add('ki-printing');try{g.print();}finally{document.body.classList.remove('ki-printing');d.remove();}}
function go(next){page=next;render();g.scrollTo(0,0);}
function setValue(key,value){
 if(['country','location','industry','templateId','mode'].includes(key)&&page!=='templates')return;
 if(key==='country'){if(!['IN','AE'].includes(value)||state.country===value)return;state.country=value;state.location='';state.taxType='intra';state.mode='standard';state.sellerTax='';state.buyerTax='';state.sellerAddress='';state.buyerAddress='';state.pos='';state.posLabel='';render();return;}
 if(key==='industry'){if(!Object.hasOwn(E.industry,value))return;state.industry=value;render();return;}
 if(key==='location'){if(value&&!profiles.some(p=>p.key===value&&p.country===state.country))return;state.location=value;render();return;}
 if(key==='templateId'){useTemplate(value);render();return;}
 state[key]=value;
 if(key==='terms'&&state.date){const days={'Net 30 Days':30,'Net 15 Days':15,'Due on Receipt':0,'Net 60 Days':60}[value];if(days!==undefined){const d=new Date(state.date+'T00:00:00Z');if(!isNaN(d.getTime())){d.setUTCDate(d.getUTCDate()+days);state.due=d.toISOString().slice(0,10);}}render();return;}
 if(key==='date'||key==='taxType'||key==='pricing'){render();return;}
 refreshPreview();
}
function handleInput(el,change=false){
 if(el.dataset.profile&&preview&&change){let p=profiles.find(x=>x.key===el.dataset.profile);if(p){p[el.dataset.pkey]=el.type==='checkbox'?el.checked:el.value;render();}return;}
 if(el.hasAttribute('data-csv')&&change){const f=el.files[0];if(!f||f.size>250000){toast('Select a CSV file under 250 KB.');return;}const r=new FileReader();r.onload=()=>{try{const lines=E.parseCSV(String(r.result));if(state.items.length+lines.length>100)throw Error('Invoice workspace supports up to 100 items.');state.items.push(...lines);render();toast(lines.length+' CSV item(s) appended to the draft.');}catch(e){toast(e.message);}};r.readAsText(f);el.value='';return;}
 if(el.hasAttribute('data-logo')&&change){const f=el.files[0];if(!f||!['image/png','image/jpeg','image/webp'].includes(f.type)||f.size>512000){toast('Choose PNG, JPG or WebP under 512 KB.');return;}let r=new FileReader();r.onload=()=>{state.logo=r.result;template.logo=r.result;refreshPreview();toast('Logo added. Save Template to reuse it.');};r.readAsDataURL(f);return;}
 if(el.dataset.extra!=null&&page==='builder'){const x=template.extraFields[Number(el.dataset.extra)];if(x)x[el.dataset.ekey]=el.value;refreshPreview();return;}
 if(el.dataset.tkey&&page==='builder'){if(el.type==='checkbox'&&!change)return;const k=el.dataset.tkey,v=el.type==='checkbox'?el.checked:el.value;if(k.startsWith('columns.'))template.columns[k.split('.')[1]]=v;else template[k]=v;if(k==='layout'&&change){template=hydrate(template);render();}else refreshPreview();return;}
 if(el.dataset.line!=null){const line=state.items[Number(el.dataset.line)];if(!line)return;line[el.dataset.lkey]=el.type==='number'?Number(el.value):el.value;refreshPreview();return;}
 if(el.dataset.meta!=null){const m=state.meta[Number(el.dataset.meta)];if(m)m[el.dataset.mkey]=el.value;refreshPreview();return;}
 if(el.dataset.key){const k=el.dataset.key,struct=['country','location','industry','templateId','pricing','taxType','date'];if(struct.includes(k)&&!change)return;if(!struct.includes(k)&&change&&el.tagName!=='SELECT')return;setValue(k,el.type==='number'?Number(el.value):el.value);}
}
function mount(){
 root=document.getElementById('kan-invoice-studio');if(!root)return;preview=root.dataset.mode==='preview';
 page=['invoice','templates','integration'].includes(root.dataset.page)?root.dataset.page:'invoice';
 try{storage=g.sessionStorage;storage.getItem('kan-invoice-probe');}catch{sessionPersistent=false;const map=new Map();storage={getItem:k=>map.get(k)||null,setItem:(k,v)=>map.set(k,v)};}
 modeKey='kan-invoice-studio-v1:'+ (root.dataset.user||'preview')+':'; // preserve V1 saved browser preferences
 prefStore=storage;try{if(g.localStorage){g.localStorage.getItem('kan-invoice-probe');prefStore=g.localStorage;prefPersistent=true;}}catch{}
 config={};try{config=JSON.parse(root.dataset.profiles||'[]');}catch{config=[];}
 profiles=preview?[{key:'demo-in',country:'IN',label:'Mumbai · GST profile',enabled:true,startDate:'2026-01-01',connection:'Not connected (demo)'},{key:'demo-ae',country:'AE',label:'Dubai · VAT profile',enabled:false,startDate:'2026-01-01',connection:'Not connected (demo)'}]:Array.isArray(config)?config:[];
 invoiceLink=root.dataset.invoiceUrl||'';integrationLink=root.dataset.integrationUrl||'';createLink=root.dataset.createUrl||'';resumeLink=root.dataset.resumeUrl||'';settingsLink=root.dataset.settingsUrl||'';
 loadPrefs();startSettings();
 // Fresh create always opens the selected format, never an older saved invoice.
 let restored=false;if(page==='invoice'&&root.dataset.fresh!=='1')try{const saved=JSON.parse(storage.getItem(modeKey+'draft')||'null');if(saved&&saved.state&&Array.isArray(saved.state.items)&&Array.isArray(saved.state.meta)&&Object.hasOwn(E.industry,saved.state.industry)){const oldLogo=saved.state.logo;state={...state,...saved.state};useTemplate(state.templateId);if(saved.template&&saved.template.columns&&layouts.includes(saved.template.layout))template=hydrate(saved.template);state.logo=oldLogo||template.logo||'';state.templateId=template.id;restored=true;}}catch{}
 if(page==='invoice'&&!restored)initialiseNewInvoice();
 root.addEventListener('input',ev=>{if(ev.target.matches('input:not([type=checkbox]):not([type=file]),textarea'))handleInput(ev.target,false);});
 root.addEventListener('change',ev=>handleInput(ev.target,true));
 root.addEventListener('click',ev=>{if(ev.target.closest('a[data-studio-back]')){ev.preventDefault();if(page==='builder')closeBuilder();else if(preview){if(page==='templates'||page==='integration')newInvoice();else {startSettings();go('templates');}}else if(invoiceLink)g.location.href=invoiceLink;return;}if(ev.target.closest('a[data-kan-full-page]')){ev.stopPropagation();return;}const b=ev.target.closest('button[data-action]');if(!b)return;const a=b.dataset.action,j=Number(b.dataset.index);
  if(a.startsWith('go-')){if(preview){if(page==='builder')closeBuilder();if(a==='go-invoice')newInvoice();else if(a==='go-templates'){startSettings();go('templates');}else go(a.slice(3));}return;}
  if(a==='apply-settings'&&page==='templates'){applySettings();return;}
  if(a==='reset-settings'&&page==='templates'){startSettings();render();return;}
  if((a==='select-format'||a==='set-default')&&page==='templates'){useTemplate(b.dataset.template);render();return;}
  if(a==='preview-format'&&page==='templates'){const original=template;template=hydrate(findTemplate(b.dataset.template));const html=withSample(()=>paperHTML(E.calculate(state)));template=original;dialog('Template Preview · Sample','<div class="ki-full-paper">'+html+'</div>'+btn('Close','close-dialog'));return;}
  if(a==='create-template'&&page==='templates'){openBuilder(null);return;}
  if((a==='edit-template'||a==='duplicate-template')&&page==='templates'){openBuilder(b.dataset.template,a==='duplicate-template');return;}
  if(a==='cancel-builder'&&page==='builder'){closeBuilder();return;}
  if(a==='remove-logo'){template.logo='';state.logo='';render();return;}
  if(a==='add-extra'){if(template.extraFields.length>=20){toast('Maximum 20 custom fields.');return;}template.extraFields.push({label:'',value:''});template.showCustom=true;render();return;}
  if(a==='remove-extra'){template.extraFields.splice(j,1);render();return;}
  if(a==='delete-template'&&page==='templates'){const id=b.dataset.template;if(!id.startsWith('custom-'))return;if(applied?.template.id===id){toast('This template is currently applied. Apply another template before deleting it.');return;}dialog('Delete custom template','<p>Delete '+esc(findTemplate(id).name)+' from this browser? Existing saved drafts retain their format.</p>'+actionFor('Delete Template','confirm-delete-template',id,'primary')+btn('Cancel','close-dialog'));return;}
  if(a==='confirm-delete-template'&&page==='templates'){const id=b.dataset.template;if(!id.startsWith('custom-')||applied?.template.id===id)return;const old=custom;custom=custom.filter(t=>t.id!==id);if(!savePrefs()){custom=old;toast('Could not save template library.');return;}if(template.id===id)useTemplate('classic');render();toast('Template deleted.');return;}
  if(a==='standard'&&page==='templates'){state.mode='standard';render();return;}
  if(a==='einvoice'&&page==='templates'){if(!getProfile().available){toast(getProfile().reason);return;}state.mode='einvoice';render();return;}
  if(page!=='invoice'&&page!=='builder'&&!['close-dialog'].includes(a))return;
  if(a==='add-line'){if(state.items.length>=100){toast('Invoice workspace supports up to 100 items.');return;}state.items.push(E.emptyItem());render();return;}
  if(a==='delete-line'){state.items.splice(j,1);render();return;}
  if(a==='csv-import'){dialog('Bulk CSV import','<p>Append up to 100 items from a CSV without posting an ERP invoice. Use the provided header and review item master mapping before live use.</p><div class="ki-inline">'+btn('Download CSV Sample','csv-template','download')+btn('Choose CSV','csv-choose','upload','primary')+'</div>');return;}
  if(a==='csv-template'){const data='name,desc,code,qty,unit,rate,discount,tax,ref,category\r\n"Consulting services","Monthly support",998313,2,Hours,1000,0,18,PRJ-1042,standard\r\n';const url=URL.createObjectURL(new Blob([data],{type:'text/csv;charset=utf-8'}));const link=document.createElement('a');link.href=url;link.download='KAN-invoice-items-sample.csv';link.click();setTimeout(()=>URL.revokeObjectURL(url),1500);return;}
  if(a==='csv-choose'){b.closest('dialog')?.close();root.querySelector('[data-csv]')?.click();return;}
  if(a==='sample'){dialog('Load Industry Sample','<p>Replace current line items and custom fields with illustrative '+esc(E.industry[state.industry].name)+' records?</p><div class="ki-inline">'+btn('Replace sample','confirm-sample','check','primary')+btn('Cancel','close-dialog')+'</div>');return;}
  if(a==='confirm-sample'){state.items=E.sampleItems(state.industry,state.country);state.meta=E.industry[state.industry].meta.map(([label,value])=>({label,value}));attachTemplateFields();render();toast('Industry sample loaded. Tax rates are illustrative.');return;}
  if(a==='add-meta'){state.meta.push({label:'Custom reference',value:''});render();return;}
  if(a==='remove-meta'){state.meta.splice(j,1);render();return;}
  if(a==='save'){try{storage.setItem(modeKey+'draft',JSON.stringify({state,template}));toast(sessionPersistent?'Draft saved in this browser session. No ERP record created.':'Draft retained in memory only. Export JSON before leaving.');}catch{toast('Browser storage unavailable. Use Export Draft JSON.');}return;}
  if(a==='preview'){showPreview();return;}
  if(a==='print'){printPaper();return;}
  if(a==='export'){exportDraft();return;}
  if(a==='validate'&&page==='invoice'){const errors=E.validation(state,profiles);if(!readAppliedLocation(state))errors.push('The saved legal location is unavailable for this region.');dialog('Draft validation',errors.length?'<div class="ki-validation bad">'+errors.map(x=>'<p>'+ic('alert')+esc(x)+'</p>').join('')+'</div><p class="ki-note">This is a UI check, not statutory validation or an ERP write.</p>'+btn('Back to invoice','close-dialog'):'<div class="ki-validation good">'+ic('check')+' Draft inputs passed basic checks.</div><p class="ki-note">No ERP invoice or provider submission was created. Connect the existing invoice store and approval workflow before production use.</p><div class="ki-inline">'+btn('Export Draft JSON','export','download','primary')+btn('Close','close-dialog')+'</div>');return;}
  if(a==='close-dialog'){b.closest('dialog')?.close();return;}
  if(a==='save-template'&&page==='builder'){
   const name=template.name.trim(),title=template.title.trim();if(!name||!title||name.length>80||title.length>50){toast('Enter a valid template name and document title.');return;}
   if(allTemplates().some(x=>x.id!==editingId&&x.name.toLowerCase()===name.toLowerCase())){toast('A template with this name already exists.');return;}
   if(!editingId&&custom.length>=25){toast('Maximum 25 custom formats.');return;}
   const labels=template.extraFields.map(x=>x.label.trim().toLowerCase());if(labels.some(l=>!l||l.length>80)||new Set(labels).size!==labels.length){toast('Custom fields need unique, non-empty labels (up to 80 characters).');return;}
   const id=editingId||'custom-'+Date.now()+'-'+Math.random().toString(36).slice(2,8);
   const t={...hydrate(template),id,name,title,description:'Custom invoice format',extraFields:template.extraFields.map(x=>({label:x.label.trim(),value:x.value||''}))};
   const old=custom;custom=custom.filter(x=>x.id!==id);custom.push(t);if(!savePrefs()){custom=old;toast('Template could not be saved. Browser storage unavailable.');return;}closeBuilder();useTemplate(id);render();toast('Template saved to library. Apply Settings to use it for new invoices.');return;
  }

 });
 render();
}
g.KanInvoiceStudio={paperHTML,summaryHTML};if(typeof document!=='undefined')mount();
})(typeof window==='undefined'?globalThis:window);
