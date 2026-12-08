<?php
$path = $root . '/admin/activity-logs.html';
$script = <<<'JS'
let logPage = 1;
(async () => { if (!(await Auth.requireAdmin('view-activity-logs'))) return; await loadLogs(); })();
async function loadLogs() {
  const q=document.getElementById('search-logs').value.toLowerCase(), cat=document.getElementById('filter-log-cat').value;
  const p=new URLSearchParams({page:logPage,perPage:15}); if(q) p.set('search',q); if(cat) p.set('category',cat);
  try {
    const r=await API.logs.list(p.toString()); const logs=r.data||[]; const meta=r.meta||{};
    const cc={student:{icon:'bi-person-fill',col:'var(--rp-blue)',bg:'#E3F2FD'},card:{icon:'bi-credit-card-fill',col:'var(--rp-teal)',bg:'#E0F2F1'},request:{icon:'bi-inbox-fill',col:'var(--rp-yellow)',bg:'#FFF8E1'},department:{icon:'bi-building',col:'var(--rp-purple)',bg:'#F3E5F5'},notification:{icon:'bi-bell-fill',col:'var(--rp-orange)',bg:'#FFF3E0'}};
    const tbody=document.getElementById('logs-tbody');
    if(!logs.length){tbody.innerHTML='<tr><td colspan="6"><div class="empty-state py-3"><i class="bi bi-clock-history fs-2 text-muted d-block mb-2"></i><h5>No logs found</h5></div></td></tr>';document.getElementById('logs-pagination').innerHTML='';return;}
    tbody.innerHTML=logs.map((log,i)=>{const c=cc[log.category]||cc.student;return `<tr>
      <td style="font-size:0.7rem;color:var(--text-muted)">${(logPage-1)*15+i+1}</td>
      <td><div class="d-flex align-items-center gap-2"><div style="width:28px;height:28px;border-radius:50%;background:${c.bg};color:${c.col};display:flex;align-items:center;justify-content:center;font-size:0.7rem;flex-shrink:0"><i class="bi ${c.icon}"></i></div><span class="fw-600" style="font-size:0.725rem">${escHtml(log.action)}</span></div></td>
      <td style="font-size:0.7rem;max-width:260px"><div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${escHtml(log.target||'–')}</div></td>
      <td><div style="font-size:0.7rem;font-weight:600">${escHtml(log.adminName||'System')}</div></td>
      <td><span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size:0.65rem">${escHtml(log.category||'–')}</span></td>
      <td style="font-size:0.7rem;white-space:nowrap;color:var(--text-muted)">${formatDateTime(log.createdAt)}</td>
    </tr>`;}).join('');
    buildPagination('logs-pagination',meta.total||logs.length,15,logPage,(p)=>{logPage=p;loadLogs();});
  } catch(e){Toast.error('Could not load logs',e.message);}
}
function applyLogFilter(){logPage=1;loadLogs();}
function exportLogs(){window.open('/rp-huye-smartcard/api/reports/export?type=logs&format=csv','_blank');}
JS;
replaceLastScript($path, $script);
