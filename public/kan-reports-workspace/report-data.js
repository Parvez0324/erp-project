/* All amounts are example crores of INR. These fixtures do not query or post to the ERP. */
(function (g) {
'use strict';
const months=['Apr’26','May’26','Jun’26','Jul’26','Aug’26','Sep’26','Oct’26','Nov’26','Dec’26','Jan’27','Feb’27','Mar’27'];
const palette=['#0877ef','#35c94c','#793df2','#ffb900','#ff8cae','#37c4e6','#9aa7b7'];
const balance = {
 // name, code, current assets, non-current assets, current liabilities, non-current liabilities, prior assets, % changes liabilities / equity.
 department:[
 ['IT','',5.4,8.2,3.1,3.6,12.57,5.4,11.1],
 ['Sales','',4.9,6.3,2.8,2.9,10.55,3.9,8.5],
 ['Operations','',3.1,6.4,2.2,2.6,8.85,4.4,10.4],
 ['Finance','',2.3,3.5,1.2,1.7,5.48,3.6,8.3],
 ['HR','',1.5,2.2,.9,1.1,3.46,5.1,8.9],
 ['Admin','',1.2,1.8,1.4,.7,2.87,-.8,12.4]
 ],
 'cost-center':[
 ['Corporate','CC-1001',4.7,8.7,3.2,3.7,12.5,5.4,9.1],
 ['Operations','CC-1002',4,6.7,2.7,2.9,10.05,3.9,9.6],
 ['Delivery','CC-1003',3.2,5.5,2.2,2.1,8.22,4.5,7.2],
 ['R&D','CC-1004',2.4,3.9,1.1,1.6,5.79,6.7,11.4],
 ['Sales & Mktg','CC-1005',2.3,2.2,1.3,1,4.24,-1.2,13.5],
 ['G&A','CC-1006',1.8,1.4,1.1,1.3,3.05,2.8,7.7]
 ],
 project:[
 ['BSE Analytics','P-1001',3.6,8.4,2.8,3.4,11.2,5.4,9.1],
 ['NSDL Data','P-1002',2.8,7,2.1,3.1,9.4,3.9,9.6],
 ['HDFC Ergo BI','P-1003',2.4,6.2,1.3,3.2,8.8,4.5,7.2],
 ['Kotak Securities','P-1004',1.6,3.8,.8,1.9,5,6.7,11.4],
 ['Holcim Analytics','P-1005',.9,2.1,.4,1,2.8,-1.2,13.5],
 ['Other Projects','OTH',7.1,.9,4.2,0,6.6,2.8,7.7]
 ]
};
const cash={
department:[
 ['Sales','',4.2,-1.6,1,15.8],['IT','',.9,-.5,.2,6.7],['Operations','',2.8,-1.2,.6,12.4],['Finance','',1.6,-.6,.4,26.8],['HR','',.7,-.2,.2,-4.1],['Admin','',.6,-.1,.1,18.3]
],
'cost-center':[
 ['Corporate','CC-1001',4.2,-1.6,1,16.8],['Delivery','CC-1002',2.4,-.9,.7,12.4],['Sales Ops','CC-1003',1.5,-.6,.3,9.7],['R&D','CC-1004',1.2,-.5,.4,22.9],['Support','CC-1005',.8,-.4,.1,-3.6],['G&A','CC-1006',.7,-.2,0,11.8]
],
 project:[
 ['BSE Analytics','P-1001',4.3,-1.2,.9,15.8,'On Track'],['NSDL Data','P-1002',2.1,-.6,.4,12.4,'On Track'],['HDFC Ergo BI','P-1003',1.9,-.7,.5,-5.6,'At Risk'],['Kotak Securities','P-1004',1.3,-.4,.3,28.7,'On Track'],['Holcim Analytics','P-1005',.9,-.5,.2,-10.3,'Delayed'],['Others','OTH',.3,-.8,.2,35,'At Risk']
 ]
};
const bsTrend={assets:[41.2,42.1,42.8,43.6,44.2,45.5,46.8],liab:[21.8,22.1,22.4,22.6,23,23.5,24.2]};
const cashTrend={op:[1.1,1.25,1.4,1.55,1.7,1.8,2,1.85,1.9,2,2.05,2.15],inv:[-.4,-.45,-.55,-.6,-.7,-.7,-.8,-.55,-.5,-.45,-.4,-.4],fin:[.2,.25,.3,.35,.4,.45,.55,.35,.4,.4,.45,.5]};
const operational={
 department:[
 ['IT',12,2240,2070,94.1,88.5,93.8],['BI & Analytics',8,1720,1590,93,87.2,92.7],['Delivery',10,1680,1520,91.8,86.4,91.9],['Sales',5,980,915,92.1,86.9,92.8],['Finance',4,640,590,91.7,84.6,91.5],['HR',3,600,575,95.1,85,93.9]
 ],
 'cost-center':[
 ['CC-1001','Delivery Operations',358,322,95,88.7,92.4],['CC-1002','Technology & Engineering',300,276,95.6,89.1,93.7],['CC-1003','Support & Services',232,216,95.8,86.9,93],['CC-1004','Operations & Admin',202,189,94.8,85.8,92.9],['CC-1005','Corporate (Shared)',156,144,94.9,86.4,91.8]
 ],
 project:[
 ['PRJ-1001','Qlik Migration – BSE','BI & Analytics','On Track',95,'30 Nov 2026','30 Nov 2026',96.8],
 ['PRJ-1002','Data Quality – HDFC Ergo','Delivery','On Track',88,'15 Dec 2026','15 Dec 2026',93.4],
 ['PRJ-1003','BI Modernization – NSDL','BI & Analytics','At Risk',72,'20 Dec 2026','05 Jan 2027',87.6],
 ['PRJ-1004','Analytics Platform – Holcim','Delivery','Delayed',60,'10 Dec 2026','20 Dec 2026',82.1],
 ['PRJ-1005','CRM Implementation – Internal','IT','On Track',98,'30 Nov 2026','30 Nov 2026',97.9]
 ],
 trend:[
 ['Task Completion %',[88.2,89.1,90.2,90.8,91.5,91.9,92.4]],
 ['SLA Compliance %',[92.4,93,93.8,94.1,94.6,94.9,95.2]],
 ['Resource Utilization %',[83.3,84.9,85.6,86.1,86.9,87.4,87.9]],
 ['Operational Efficiency %',[89.4,90.1,90.8,91.6,92.1,92.3,92.6]],
 ['Process Cycle Time (Days)',[4.3,4.2,4.1,4,3.9,3.8,3.8]]
 ]
};
g.KanReportData={months,palette,balance,cash,bsTrend,cashTrend,operational};
})(typeof window!=='undefined'?window:globalThis);
