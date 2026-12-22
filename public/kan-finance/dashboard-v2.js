(function () {
 'use strict';
 var company=document.querySelector('.kfd-shell [data-kf-company]');
 if(company)company.addEventListener('change',function(){if(company.value)window.location.assign(company.value);});
 var period=document.querySelector('.kfd-period');
 if(period){
  document.addEventListener('click',function(e){if(period.open&&!period.contains(e.target))period.open=false;});
  document.addEventListener('keydown',function(e){if(e.key==='Escape'&&period.open){period.open=false;period.querySelector('summary').focus();}});
 }
 var root=document.querySelector('.kfd-dashboard');
 if(!root)return;
 var currency=root.dataset.kfdCurrency||'INR';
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
  var data;try{data=JSON.parse(canvas.dataset.kfdMonths);}catch(e){return;}
  if(!Array.isArray(data)||!data.length)return;
  var g=prepare(canvas);if(!g)return;var c=g.ctx,w=g.w,h=g.h;
  var keys=canvas.dataset.kfdChart==='cash'?['in','out','flow']:['revenue','expense','net'];
  var values=[];data.forEach(function(m){keys.forEach(function(k){values.push(Number(m[k])||0);});});
  var min=Math.min.apply(null,values.concat([0])),max=Math.max.apply(null,values.concat([0]));
  var step=nice((max-min)/4||100),lo=Math.floor(min/step)*step,hi=Math.ceil(max/step)*step;
  if(hi===lo)hi=lo+step*4;
  c.font='10px Segoe UI, Arial, sans-serif';c.textBaseline='middle';
  var left=Math.min(w*.29,Math.max(45,c.measureText(label(hi)).width+10,c.measureText(label(lo)).width+10)),right=7,top=9,bottom=23;
  var pw=Math.max(1,w-left-right),ph=Math.max(1,h-top-bottom),y=function(v){return top+(hi-v)/(hi-lo)*ph;};
  var x=function(i){return left+(i+.5)*pw/data.length;},zero=y(0),slot=pw/data.length,bw=Math.max(2,Math.min(28,slot*.34));
  for(var t=lo;t<=hi+step*.001;t+=step){
   var yy=y(t);c.strokeStyle=t===0?'#a8bbd3':'#e9eef5';c.lineWidth=1;c.beginPath();c.moveTo(left,yy);c.lineTo(w-right,yy);c.stroke();
   c.fillStyle='#63758e';c.textAlign='right';c.fillText(label(t),left-6,yy);
  }
  data.forEach(function(m,i){
   [0,1].forEach(function(j){var v=Number(m[keys[j]])||0,yy=y(v),xx=x(i)+(j===0?-bw:0)+.5;
    if(v!==0){var grad=c.createLinearGradient(0,Math.min(yy,zero),0,Math.max(yy,zero));grad.addColorStop(0,j===0?'#1681f6':'#8dbcf6');grad.addColorStop(1,j===0?'#0864dc':'#b5d6fb');c.fillStyle=grad;c.fillRect(xx,Math.min(yy,zero),Math.max(1,bw-1),Math.abs(yy-zero));}
   });
   c.fillStyle='#455b78';c.textAlign='center';c.fillText(String(m.label).split(' ')[0],x(i),h-10);
  });
  c.strokeStyle='#0ab564';c.lineWidth=2.5;c.beginPath();data.forEach(function(m,i){var yy=y(Number(m[keys[2]])||0);if(i===0)c.moveTo(x(i),yy);else c.lineTo(x(i),yy);});c.stroke();
  data.forEach(function(m,i){c.beginPath();c.arc(x(i),y(Number(m[keys[2]])||0),3.9,0,Math.PI*2);c.fillStyle='#fff';c.fill();c.strokeStyle='#0ab564';c.lineWidth=2;c.stroke();});
 }
 function spark(canvas){
  var vals;try{vals=JSON.parse(canvas.dataset.kfdSpark);}catch(e){return;}if(!Array.isArray(vals)||!vals.length)return;
  var g=prepare(canvas);if(!g)return;var c=g.ctx,w=g.w,h=g.h,lo=Math.min.apply(null,vals),hi=Math.max.apply(null,vals),r=hi-lo||1;
  var points=vals.map(function(v,i){return [2+i*(w-4)/Math.max(vals.length-1,1),hi===lo?h/2:3+(hi-v)*(h-8)/r];});
  var col=canvas.dataset.color||'#0ab564',grad=c.createLinearGradient(0,0,0,h);grad.addColorStop(0,col+'36');grad.addColorStop(1,col+'00');
  c.beginPath();c.moveTo(points[0][0],h);points.forEach(function(p){c.lineTo(p[0],p[1]);});c.lineTo(points[points.length-1][0],h);c.closePath();c.fillStyle=grad;c.fill();
  c.beginPath();points.forEach(function(p,i){if(i===0)c.moveTo(p[0],p[1]);else c.lineTo(p[0],p[1]);});c.strokeStyle=col;c.lineWidth=1.8;c.lineJoin='round';c.stroke();
 }
 var charts=Array.from(root.querySelectorAll('[data-kfd-chart]')),sparks=Array.from(root.querySelectorAll('[data-kfd-spark]'));
 function render(){charts.forEach(chart);sparks.forEach(spark);}
 var frame;function schedule(){if(frame)cancelAnimationFrame(frame);frame=requestAnimationFrame(render);}
 if(window.ResizeObserver){var ro=new ResizeObserver(schedule);charts.concat(sparks).forEach(function(c){ro.observe(c);});}
 window.addEventListener('resize',schedule);window.addEventListener('beforeprint',render);schedule();
})();
