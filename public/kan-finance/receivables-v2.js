(function () {
 'use strict';
 var root=document.querySelector('.kfr-content');
 if(!root)return;
 var company=document.querySelector('[data-kfr-company]');if(company)company.addEventListener('change',function(){if(company.value)window.location.assign(company.value);});
 var periodTrigger=document.querySelector('[data-kfr-period-trigger]'),period=document.getElementById('kfr-period');
 if(periodTrigger&&period)periodTrigger.addEventListener('click',function(e){e.stopPropagation();period.open=true;period.scrollIntoView({block:'center'});period.querySelector('summary').focus();});
 var editor=document.getElementById('kfr-invoice-editor'),create=document.querySelector('[data-kfr-create]');
 function editorState(open){if(!editor)return;editor.open=open;if(create)create.setAttribute('aria-expanded',String(open));if(open){editor.scrollIntoView({block:'nearest'});var first=editor.querySelector('select,input:not([type=hidden])');if(first)first.focus();}}
 if(create)create.addEventListener('click',function(){editorState(!editor.open);});
 if(editor){editor.addEventListener('toggle',function(){if(create)create.setAttribute('aria-expanded',String(editor.open));});}
 root.querySelectorAll('[data-kfr-close-editor]').forEach(function(b){b.addEventListener('click',function(){editorState(false);if(create)create.focus();});});
 document.querySelectorAll('.kfr-shell [data-kfr-print]').forEach(function(b){b.addEventListener('click',function(){window.print();});});
 root.querySelectorAll('[data-kfr-toggle]').forEach(function(b){b.addEventListener('click',function(){var target=document.getElementById(b.dataset.kfrToggle);if(target){target.hidden=!target.hidden;b.setAttribute('aria-expanded',String(!target.hidden));if(!target.hidden){var input=target.querySelector('input:not([type=hidden])');if(input)input.focus();}}});});
 root.querySelectorAll('[data-kfr-confirm]').forEach(function(b){b.addEventListener('click',function(e){if(!window.confirm(b.dataset.kfrConfirm))e.preventDefault();});});
 document.addEventListener('click',function(e){document.querySelectorAll('.kfr-popover[open]').forEach(function(d){if(!d.contains(e.target))d.open=false;});});
 document.addEventListener('keydown',function(e){if(e.key==='Escape')document.querySelectorAll('.kfr-popover[open]').forEach(function(d){d.open=false;d.querySelector('summary').focus();});});
 var currency=root.dataset.kfrCurrency||'INR';
 var symbols={INR:'₹',AED:'AED ',USD:'$',EUR:'€',GBP:'£'};
 var sign=symbols[currency]||currency+' ';
 function label(n){
  var a=Math.abs(n/100),s=n<0?'-':'',unit='',v=a;
  if(currency==='INR'&&a>=1e7){unit=' Cr';v=a/1e7;}
  else if(currency==='INR'&&a>=1e5){unit=' L';v=a/1e5;}
  else if(a>=1e9){unit='B';v=a/1e9;}
  else if(a>=1e6){unit='M';v=a/1e6;}
  else if(a>=1e3){unit='K';v=a/1e3;}
  return s+sign+Number(v.toPrecision(3)).toLocaleString('en-US',{maximumFractionDigits:2})+unit;
 }
 function prepare(canvas){
  var w=canvas.clientWidth,h=canvas.clientHeight;if(!w||!h)return null;
  var dpr=Math.min(window.devicePixelRatio||1,2);canvas.width=Math.round(w*dpr);canvas.height=Math.round(h*dpr);
  var ctx=canvas.getContext('2d');if(!ctx)return null;ctx.setTransform(dpr,0,0,dpr,0,0);
  ctx.clearRect(0,0,w,h);return {ctx:ctx,w:w,h:h};
 }
 function nice(n){if(!n||n<0)return 1;var p=Math.pow(10,Math.floor(Math.log10(n))),x=n/p;return (x<=1?1:x<=2?2:x<=2.5?2.5:x<=5?5:10)*p;}
 function chart(canvas){
  var data;try{data=JSON.parse(canvas.dataset.kfrAging);}catch(e){return;}if(!Array.isArray(data)||!data.length)return;
  var g=prepare(canvas);if(!g)return;var c=g.ctx,w=g.w,h=g.h;
  var values=data.map(function(x){return Math.max(0,Number(x.amount)||0);});
  var mx=Math.max.apply(null,values.concat([0])),step=nice(mx/4||100),hi=Math.max(4*step,Math.ceil(mx/step)*step);
  c.font='10px Segoe UI, Arial, sans-serif';c.textBaseline='middle';
  var left=Math.min(w*.3,Math.max(42,c.measureText(label(hi)).width+10)),right=7,top=18,bottom=32;
  var pw=Math.max(1,w-left-right),ph=Math.max(1,h-top-bottom),y=function(n){return top+(hi-n)/hi*ph;},slot=pw/data.length,bw=Math.min(62,slot*.72);
  for(var t=0;t<=hi+step*.001;t+=step){var yy=y(t);c.strokeStyle=t===0?'#a8bbd3':'#e9eef5';c.lineWidth=1;c.beginPath();c.moveTo(left,yy);c.lineTo(w-right,yy);c.stroke();c.fillStyle='#63758e';c.textAlign='right';c.fillText(label(t),left-6,yy);}
  var colors=['#147cf1','#0abc73','#ffb534','#f15b66','#9848e8'];
  data.forEach(function(m,i){var val=values[i],x=left+(i+.5)*slot,yy=y(val),base=y(0);if(val>0){var gr=c.createLinearGradient(0,yy,0,base);gr.addColorStop(0,colors[i]);gr.addColorStop(1,colors[i]+'b5');c.fillStyle=gr;c.fillRect(x-bw/2,yy,bw,base-yy);c.fillStyle='#243d5c';c.textAlign='center';c.font='600 10px Segoe UI, Arial';c.fillText(label(val),x,Math.max(7,yy-8),Math.max(1,slot-4));}c.font='10px Segoe UI, Arial';c.fillStyle='#455b78';c.textAlign='center';var text=String(m.label);if(text==='Not due'){c.fillText(text,x,h-15);}else{c.fillText(text.replace(/ days$/,''),x,h-21);c.fillText('days',x,h-9);}});
 }
 function spark(canvas){
  var vals;try{vals=JSON.parse(canvas.dataset.kfrSpark);}catch(e){return;}if(!Array.isArray(vals)||!vals.length)return;
  var valid=vals.filter(function(v){return typeof v==='number'&&isFinite(v);});if(!valid.length)return;
  var g=prepare(canvas);if(!g)return;var c=g.ctx,w=g.w,h=g.h,lo=Math.min.apply(null,valid),hi=Math.max.apply(null,valid),r=hi-lo||1;
  var points=vals.map(function(v,i){return typeof v==='number'&&isFinite(v)?[2+i*(w-4)/Math.max(vals.length-1,1),hi===lo?h/2:3+(hi-v)*(h-8)/r]:null;});
  c.strokeStyle=canvas.dataset.color||'#0ab564';c.lineWidth=1.8;c.lineJoin='round';c.beginPath();var pen=false;points.forEach(function(p){if(!p){pen=false;return;}if(pen)c.lineTo(p[0],p[1]);else c.moveTo(p[0],p[1]);pen=true;});c.stroke();
 }
 var charts=Array.from(root.querySelectorAll('[data-kfr-aging]')),sparks=Array.from(root.querySelectorAll('[data-kfr-spark]'));
 function render(){charts.forEach(chart);sparks.forEach(spark);}
 var frame;function schedule(){if(frame)cancelAnimationFrame(frame);frame=requestAnimationFrame(render);}
 if(window.ResizeObserver){var ro=new ResizeObserver(schedule);charts.concat(sparks).forEach(function(c){ro.observe(c);});}
 window.addEventListener('resize',schedule);window.addEventListener('beforeprint',render);schedule();
})();
