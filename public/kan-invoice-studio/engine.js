(function(g){
'use strict';
const moneyRound=n=>Math.round((n+Number.EPSILON)*100)/100;
const clamp=(n,min,max)=>Math.min(max,Math.max(min,Number.isFinite(Number(n))?Number(n):min));
const minor=n=>Math.round((Number(n)+Number.EPSILON)*100);
const currency=c=>c==='AE'?'AED':'INR';
const money=(v,c='IN')=>new Intl.NumberFormat(c==='AE'?'en-AE':'en-IN',{style:'currency',currency:currency(c),minimumFractionDigits:2,maximumFractionDigits:2}).format(v);
const templates=[
 {id:'classic',name:'Classic Tax Invoice',layout:'classic',accent:'#626970',font:'Arial',title:'TAX INVOICE',description:'Your reference format — bordered header, tax particulars, billing and shipping.',columns:{description:true,code:true,unit:true,discount:true,tax:true,reference:false},showBank:true,showShip:true,showTerms:true,showLogo:true,showCustom:true,showMsme:true,showTds:true,showPan:true,showSignature:true,billTitle:'Billing Details',shipTitle:'Shipping Details',density:'standard',extraFields:[]},
 {id:'modern',name:'Modern',layout:'modern',accent:'#1459e0',font:'Inter',title:'TAX INVOICE',description:'Balanced, business-ready format.',columns:{description:true,code:true,unit:true,discount:true,tax:true,reference:true},showBank:true,showShip:true,showTerms:true,showLogo:true,showCustom:true},
 {id:'corporate',name:'Corporate',layout:'corporate',accent:'#142c50',font:'Segoe UI',title:'TAX INVOICE',description:'Structured header and strong typography.',columns:{description:true,code:true,unit:true,discount:true,tax:true,reference:true},showBank:true,showShip:true,showTerms:true,showLogo:true,showCustom:true},
 {id:'minimal',name:'Minimal',layout:'minimal',accent:'#35445b',font:'Arial',title:'INVOICE',description:'White space with restrained dividers.',columns:{description:true,code:false,unit:true,discount:true,tax:true,reference:false},showBank:true,showShip:false,showTerms:true,showLogo:true,showCustom:true},
 {id:'service',name:'Service Detailed',layout:'service',accent:'#087f85',font:'Inter',title:'SERVICE INVOICE',description:'Project references and service periods.',columns:{description:true,code:true,unit:true,discount:true,tax:true,reference:true},showBank:true,showShip:false,showTerms:true,showLogo:true,showCustom:true},
 {id:'retail',name:'Retail Compact',layout:'retail',accent:'#334155',font:'Arial',title:'TAX INVOICE',description:'Compact item-centric document.',columns:{description:false,code:true,unit:true,discount:true,tax:true,reference:false},showBank:false,showShip:false,showTerms:true,showLogo:true,showCustom:true},
 {id:'hospitality',name:'Hospitality',layout:'hospitality',accent:'#815d28',font:'Georgia',title:'GUEST INVOICE',description:'Guest, stay and reservation information.',columns:{description:true,code:true,unit:true,discount:true,tax:true,reference:true},showBank:false,showShip:false,showTerms:true,showLogo:true,showCustom:true}
];
const industry={
 services:{name:'Services & Consulting',template:'service',ref:'Project / Contract',extra:'Service period',labels:['Consulting services','Implementation & support'],descs:['Professional services · December 2026','Application maintenance and SLA support'],units:['Hours','Days'],qty:[40,8],prices:[2500,6500],codes:['998313','998314'],refs:['PRJ-1042','Dec 2026'],meta:[['PO / Contract','PO-2026-0085'],['Service period','01 – 31 Dec 2026']]},
 manufacturing:{name:'Manufacturing',template:'corporate',ref:'Batch / Serial',extra:'Batch / Lot',labels:['Industrial control panel','Precision mounting bracket'],descs:['Panel assembly, tested and packed','Machined steel component'],units:['Nos','Nos'],qty:[10,100],prices:[18500,420],codes:['853710','732690'],refs:['LOT-2601','LOT-2602'],meta:[['Dispatch reference','DC-2026-041'],['Batch / Lot','LOT-2601']]},
 retail:{name:'Retail & Wholesale',template:'retail',ref:'SKU / Barcode',extra:'Store / Counter',labels:['Wireless keyboard','USB-C charging cable'],descs:['Standard wireless keyboard','2m charging cable'],units:['Nos','Nos'],qty:[12,25],prices:[1450,480],codes:['847160','854442'],refs:['SKU-KB-01','SKU-CB-02'],meta:[['Store code','MUM-01'],['Counter / Channel','Wholesale']]},
 hospitality:{name:'Hospitality',template:'hospitality',ref:'Room / Folio',extra:'Stay period',labels:['Deluxe room accommodation','Food and beverage services'],descs:['Guest stay · 3 nights','Restaurant and room-service charges'],units:['Nights','Nos'],qty:[3,2],prices:[4800,1200],codes:['996311','996331'],refs:['Room 204','Folio 1508'],meta:[['Reservation / Folio','RES-1508'],['Check-in / Check-out','18 – 21 Dec 2026']]},
 projects:{name:'Projects & Milestones',template:'service',ref:'Milestone / WBS',extra:'Billing milestone',labels:['Milestone 1 – Discovery','Milestone 2 – Deployment'],descs:['Requirements and solution design','Implementation milestone'],units:['Milestone','Milestone'],qty:[1,1],prices:[125000,185000],codes:['998313','998314'],refs:['WBS-01','WBS-02'],meta:[['Project reference','PRJ-2031'],['Milestone','Phase 1 & 2']]},
 general:{name:'General Business',template:'modern',ref:'Reference',extra:'Custom reference',labels:['Product / service A','Product / service B'],descs:['Contracted supply','Additional services'],units:['Nos','Nos'],qty:[5,2],prices:[2500,1200],codes:['',''],refs:['',''],meta:[['Reference','REF-001']]}
};
const defaultTemplate=id=>structuredClone(templates.find(x=>x.id===id)||templates[0]);
const emptyItem=()=>({name:'',desc:'',code:'',unit:'Nos',qty:1,rate:0,discount:0,tax:0,ref:'',category:'standard'});
function sampleItems(id,country){
 const p=industry[id]||industry.general;
 return p.labels.map((name,i)=>({...emptyItem(),name,desc:p.descs[i],code:p.codes[i],unit:p.units[i],qty:p.qty[i],rate:country==='AE'?moneyRound(p.prices[i]/20):p.prices[i],discount:0,tax:country==='AE'?5:18,ref:p.refs[i]}));
}
function lineCalc(line,inclusive=false){
 let q=clamp(line.qty,0,10000),r=clamp(line.rate,0,10000000),d=clamp(line.discount,0,100),tax=clamp(line.tax,0,100);
 if(['zero','exempt','out'].includes(line.category))tax=0;
 const gross=minor(q*r),discount=Math.round(gross*d/100),net=gross-discount;
 const base=inclusive?Math.round(net/(1+tax/100)):net;
 const t=inclusive?net-base:Math.round(base*tax/100);
 return {gross,discount,base,tax:t,total:base+t,rate:tax};
}
function calculate(s){
 const rows=s.items.map(l=>lineCalc(l,s.pricing==='inclusive'));
 const ship=lineCalc({qty:1,rate:s.shipping,discount:0,tax:s.shippingTax,category:'standard'},s.pricing==='inclusive');
 const gross=rows.reduce((a,b)=>a+b.gross,0),discount=rows.reduce((a,b)=>a+b.discount,0),base=rows.reduce((a,b)=>a+b.base,0)+ship.base;
 const tax=rows.reduce((a,b)=>a+b.tax,0)+ship.tax;
 const adjustment=minor(clamp(s.adjustment,-1e9,1e9)),total=base+tax+adjustment;
 let breakdown={};
 [...rows,ship].forEach(r=>{if(r.base===0&&r.tax===0)return;const k=String(r.rate);breakdown[k]??={base:0,tax:0};breakdown[k].base+=r.base;breakdown[k].tax+=r.tax});
 const cgst=s.country==='IN'&&s.taxType==='intra'?Math.floor(tax/2):0,sgst=s.country==='IN'&&s.taxType==='intra'?tax-cgst:0;
 return {rows,ship,gross,discount,base,tax,total,adjustment,cgst,sgst,igst:s.country==='IN'&&s.taxType==='inter'?tax:0,vat:s.country==='AE'?tax:0,breakdown};
}
function resolveProfile(s,profiles){
 const p=profiles.find(p=>p.key===s.location);
 if(!p)return {available:false,reason:'Choose a configured legal location.',profile:null};
 if(p.country!==s.country)return {available:false,reason:'The selected country differs from the legal location.',profile:p};
 if(!p.enabled)return {available:false,reason:'e-Invoicing is disabled in Integrations.',profile:p};
 if(!p.startDate||!s.date||s.date<p.startDate)return {available:false,reason:'Invoice date is before the configured activation date.',profile:p};
 return {available:true,reason:'Enabled for this legal location.',profile:p};
}
function validation(s,profiles){
 const checks=[];
 if(!s.customer.trim())checks.push('Customer name is required.');
 if(!s.number.trim())checks.push('Invoice number is required.');
 if(!s.date||!s.due||s.due<s.date)checks.push('Provide a valid invoice date and due date.');
 if(!s.items.length||s.items.some(x=>!x.name.trim()||![x.qty,x.rate,x.discount,x.tax].every(v=>Number.isFinite(Number(v)))||Number(x.qty)<=0||Number(x.qty)>10000||Number(x.rate)<0||Number(x.rate)>10000000||Number(x.discount)<0||Number(x.discount)>100||Number(x.tax)<0||Number(x.tax)>100))checks.push('Each line requires an item name, quantity > 0 and ≤ 10,000, rate 0–10,000,000 and valid discount/tax percentages.');
 if(![s.shipping,s.shippingTax,s.adjustment].every(v=>Number.isFinite(Number(v)))||Number(s.shipping)<0||Number(s.shipping)>10000000||Number(s.shippingTax)<0||Number(s.shippingTax)>100||Math.abs(Number(s.adjustment))>1e9)checks.push('Shipping fee, shipping tax and adjustment must be within the allowed draft ranges.');
 const totals=calculate(s);if(totals.total<0)checks.push('The invoice total must not be negative.');
 if(s.mode==='einvoice'){
  if(!resolveProfile(s,profiles).available)checks.push('e-Invoicing is not enabled for this location and invoice date.');
  if(!s.sellerTax.trim()||!s.buyerTax.trim())checks.push('Seller and buyer tax identifiers are required in this B2B sample workflow.');
  if(s.country==='IN'){
   if(!s.pos.trim()||!s.sellerState.trim()||!s.buyerState.trim())checks.push('Provide GST state codes and place of supply.');
   if(s.items.some(x=>!x.code.trim()))checks.push('Provide HSN/SAC for each item.');
  }else if(!s.endpoint.trim()||!s.buyerEndpoint.trim())checks.push('Provide seller and buyer electronic participant identifiers.');
  if(s.items.some(x=>Number(x.discount)!==0)||Number(s.shipping)!==0||Number(s.adjustment)!==0||s.pricing==='inclusive')checks.push('Existing bridge compatibility requires further review for discounts, inclusive prices and invoice-level adjustments.');
 }
 return checks;
}
function defaults(country='IN',kind='services'){
 const p=industry[kind]||industry.services;
 return {posLabel:'',hsnHeader:'',msme:'',taxComment:'',buyerPan:'',shipName:'',shipTax:'',shipPan:'',country,industry:kind,mode:'standard',location:country==='AE'?'demo-ae':'demo-in',number:'INV-2026-27-0046',date:'2026-12-20',due:'2027-01-19',order:'SO-2026-0123',customer:country==='AE'?'Gulf Business Services LLC':'ABC Enterprises',buyerTax:country==='AE'?'':'',buyerAddress:country==='AE'?'Business Bay, Dubai, UAE':'123 Business Park, Mumbai – 400001, India',seller:country==='AE'?'KAN Industries LLC':'KAN Industries Pvt. Ltd.',sellerAddress:country==='AE'?'Business Bay, Dubai, UAE':'123 Business Park, Mumbai – 400001, India',sellerTax:'',buyerState:'27',sellerState:'27',pos:'27',emirate:'Dubai',buyerEmirate:'Dubai',endpoint:'',buyerEndpoint:'',transaction:'B2B',pricing:'exclusive',taxType:'intra',items:sampleItems(kind,country),shipping:0,shippingTax:0,adjustment:0,terms:'Net 30 Days',payment:'Bank Transfer',remarks:'Thank you for your business.',bank:'Bank transfer · details to be added by finance',shipMethod:'Not applicable',shipAddress:'Same as billing address',tag:'Corporate',meta:p.meta.map(x=>({label:x[0],value:x[1]})),templateId:p.template,logo:'',sellerEmail:'accounts@example.com'};
}
function parseCSV(text){
 if(typeof text!=='string'||text.length>250000)throw Error('CSV is too large.');
 text=text.replace(/^\uFEFF/,'');let rows=[],row=[],v='',quoted=false,closed=false;
 function endCell(){row.push(v);v='';closed=false;}function endRow(){endCell();if(row.some(x=>x.trim()))rows.push(row);row=[];if(rows.length>101)throw Error('Import is limited to 100 items.');}
 for(let i=0;i<text.length;i++){const c=text[i];if(quoted){if(c==='"'){if(text[i+1]==='"'){v+='"';i++;}else{quoted=false;closed=true;}}else v+=c;continue;}
  if(c===','){endCell();continue;}if(c==='\n'||c==='\r'){if(c==='\r'&&text[i+1]==='\n')i++;endRow();continue;}
  if(closed)throw Error('Unexpected content after a quoted CSV field.');
  if(c==='"'){if(v!=='')throw Error('Invalid quote in CSV field.');quoted=true;continue;}v+=c;
 }
 if(quoted)throw Error('Unclosed CSV quote.');if(row.length||v||closed)endRow();
 if(rows.length<2)throw Error('CSV needs a header and at least one item.');
 const header=rows.shift().map(x=>x.trim().toLowerCase());if(new Set(header).size!==header.length)throw Error('Duplicate CSV headers.');
 for(const k of ['name','qty','rate'])if(!header.includes(k))throw Error('Required CSV column missing: '+k);
 const allowed=['name','desc','code','qty','unit','rate','discount','tax','ref','category'];
 if(header.some(k=>!allowed.includes(k)))throw Error('Unexpected CSV column. Use the sample header.');
 return rows.map((r,i)=>{
  if(r.length!==header.length)throw Error('CSV column count differs on line '+(i+2)+'.');
  const line=emptyItem();header.forEach((k,j)=>{line[k]=r[j].trim();});
  for(const k of ['qty','rate','discount','tax'])line[k]=line[k]===''?0:Number(line[k]);
  if(!line.name||![line.qty,line.rate,line.discount,line.tax].every(Number.isFinite)||line.qty<=0||line.qty>10000||line.rate<0||line.rate>10000000||line.discount<0||line.discount>100||line.tax<0||line.tax>100)throw Error('Invalid name, quantity, rate, discount or tax on line '+(i+2)+'.');
  line.unit=line.unit||'Nos';if(!['standard','zero','exempt','out'].includes(line.category))line.category='standard';return line;
 });
}
g.KanInvoiceEngine={parseCSV,templates,industry,defaultTemplate,emptyItem,sampleItems,lineCalc,calculate,resolveProfile,validation,defaults,currency,money,minor,moneyRound,clamp};
})(typeof window==='undefined'?globalThis:window);
