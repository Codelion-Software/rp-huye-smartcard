<?php
$path = $root . '/admin/reports.html';
$script = <<<'JS'
let barChart, pieChart;
const palette=['#1565C0','#00897B','#43A047','#F9A825','#E53935','#7B1FA2','#F57C00','#0288D1'];

(async()=>{
  if(!(await Auth.requireAdmin('view-reports'))) return;
  try {
    const [dR,aR]=await Promise.all([API.departments(),API.academics()]);
    const deptSel=document.getElementById('report-dept');
    if(deptSel) (dR.data||[]).forEach(d=>deptSel.add(new Option(d.code+' – '+d.name.split(' ').slice(0,3).join(' '),d.id)));
    const yearSel=document.getElementById('report-year');
    if(yearSel) (aR.data?.years||[]).forEach(y=>yearSel.add(new Option(y.label,y.id)));
    await renderStats(); await renderReport();
  } catch(e){Toast.error('Could not load',e.message);}
})();

async function renderStats(){
  try {
    const r=await API.reports.dashboard();const t=r.data?.totals||{};
    const cards=t.cardsByStatus||{}; const total=Object.values(cards).reduce((a,b)=>a+Number(b),0);
    const stats=[
      {label:'Total Students',value:t.students||0,icon:'bi-people-fill',cls:'stat-blue'},
      {label:'Total Cards',value:total,icon:'bi-credit-card-2-front-fill',cls:'stat-teal'},
      {label:'Active Cards',value:cards.active||0,icon:'bi-shield-check-fill',cls:'stat-green'},
      {label:'Total Requests',value:Object.values(t.requestsByStatus||{}).reduce((a,b)=>a+Number(b),0),icon:'bi-inbox-fill',cls:'stat-yellow'},
    ];
    const el=document.getElementById('report-stats-row');
    if(el) el.innerHTML=stats.map(s=>`<div class="col-6 col-md-3"><div class="stat-card ${s.cls}"><div class="stat-icon"><i class="bi ${s.icon}"></i></div><div class="stat-value">${s.value}</div><div class="stat-label">${s.label}</div></div></div>`).join('');
  } catch(e){}
}

async function renderReport(){
  const type=document.getElementById('report-type').value;
  const deptId=document.getElementById('report-dept').value;
  const yearId=document.getElementById('report-year').value;
  let labels=[],values=[],tableRows=[],thead='',title='';
  try {
    const params=new URLSearchParams();
    if(deptId) params.set('department',deptId);
    if(yearId) params.set('year',yearId);
    let r;
    switch(type){
      case 'students-dept':
        r=await API.reports.byDept();title='Students by Department';
        labels=r.data.labels||[];values=r.data.values||[];
        tableRows=labels.map((l,i)=>[l,values[i]]);thead='<tr><th>Department</th><th>Students</th></tr>';break;
      case 'students-prog':
        r=await API.students.list(params.set('perPage','200')&&params.toString());
        title='Students by Programme';
        const progMap={};(r.data||[]).forEach(s=>{progMap[s.progName]=(progMap[s.progName]||0)+1;});
        labels=Object.keys(progMap);values=Object.values(progMap);
        tableRows=labels.map((l,i)=>[l,values[i]]);thead='<tr><th>Programme</th><th>Students</th></tr>';break;
      case 'students-year':
        r=await API.reports.monthlyCards();title='Monthly Cards';
        labels=r.data.labels||[];values=r.data.values||[];
        tableRows=labels.map((l,i)=>[l,values[i]]);thead='<tr><th>Month</th><th>Cards</th></tr>';break;
      case 'students-status':
        r=await API.students.list(params.set('perPage','200')&&params.toString());
        title='Students by Status';
        const stMap={};(r.data||[]).forEach(s=>{stMap[s.status]=(stMap[s.status]||0)+1;});
        labels=Object.keys(stMap);values=Object.values(stMap);
        tableRows=labels.map((l,i)=>[l,values[i]]);thead='<tr><th>Status</th><th>Count</th></tr>';break;
      case 'cards-status':
        r=await API.reports.cardsByStatus();title='Cards by Status';
        labels=Object.keys(r.data);values=Object.values(r.data);
        tableRows=labels.map((l,i)=>[l,values[i]]);thead='<tr><th>Status</th><th>Count</th></tr>';break;
      case 'requests-type':
        r=await API.reports.requestsByType();title='Requests by Type';
        labels=r.data.labels||[];values=r.data.values||[];
        tableRows=labels.map((l,i)=>[l,values[i]]);thead='<tr><th>Type</th><th>Count</th></tr>';break;
      default:
        r=await API.reports.levelDist();title='Students by Level';
        labels=r.data.labels||[];values=r.data.values||[];
        tableRows=labels.map((l,i)=>[l,values[i]]);thead='<tr><th>Level</th><th>Students</th></tr>';
    }
    document.getElementById('report-chart-title').textContent=title;
    document.getElementById('report-table-title').textContent=title;
    document.getElementById('report-thead').innerHTML=thead;
    document.getElementById('report-tbody').innerHTML=tableRows.map(row=>`<tr>${row.map(c=>`<td style="font-size:0.775rem">${escHtml(String(c))}</td>`).join('')}</tr>`).join('');
    renderCharts(labels,values,palette);
  } catch(e){Toast.error('Could not load report',e.message);}
}

function renderCharts(labels,values,colors){
  if(barChart) barChart.destroy();
  if(pieChart) pieChart.destroy();
  const barCtx=document.getElementById('reportChart')?.getContext('2d');
  if(barCtx) barChart=new Chart(barCtx,{type:'bar',data:{labels,datasets:[{data:values,backgroundColor:colors.slice(0,labels.length),borderRadius:6,borderSkipped:false}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{x:{grid:{display:false},ticks:{font:{size:10}}},y:{beginAtZero:true,ticks:{font:{size:10},stepSize:1}}}}});
  const pieCtx=document.getElementById('reportPie')?.getContext('2d');
  if(pieCtx) pieChart=new Chart(pieCtx,{type:'doughnut',data:{labels,datasets:[{data:values,backgroundColor:colors.slice(0,labels.length),borderWidth:2,borderColor:'#fff'}]},options:{responsive:true,cutout:'60%',plugins:{legend:{position:'bottom',labels:{font:{size:10},boxWidth:10,padding:8}}}}});
}

function clearReportFilters(){document.getElementById('report-dept').value='';document.getElementById('report-year').value='';renderReport();}
function exportCurrentReport(){window.open('/rp-huye-smartcard/api/reports/export?type='+document.getElementById('report-type').value+'&format=csv','_blank');}
JS;
replaceLastScript($path, $script);
