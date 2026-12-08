<?php
$path = $root . '/admin/notifications.html';
$script = <<<'JS'
let nPage=1;
(async()=>{if(!(await Auth.requireAdmin('send-notification'))) return; await loadNotifs();})();
async function loadNotifs(){
  const q=document.getElementById('search-notifs').value.toLowerCase();
  const p=new URLSearchParams({page:nPage,perPage:10}); if(q) p.set('search',q);
  try {
    const r=await API.notifications.list(p.toString()); const notifs=r.data||[]; const meta=r.meta||{};
    const catIcons={'card-ready':'bi-credit-card-fill','request-update':'bi-arrow-repeat','registration':'bi-person-check-fill','announcement':'bi-megaphone-fill'};
    const catColors={'card-ready':'var(--rp-blue)','request-update':'var(--rp-teal)','registration':'var(--rp-yellow)','announcement':'var(--rp-purple)'};
    const tbody=document.getElementById('notifs-tbody');
    if(!notifs.length){tbody.innerHTML='<tr><td colspan="6"><div class="empty-state py-3"><i class="bi bi-bell fs-2 text-muted d-block mb-2"></i><h5>No notifications yet</h5></div></td></tr>';document.getElementById('notifs-pagination').innerHTML='';return;}
    tbody.innerHTML=notifs.map(n=>{
      const icon=catIcons[n.category]||'bi-megaphone-fill', color=catColors[n.category]||'var(--rp-blue)';
      return `<tr>
        <td><div class="d-flex align-items-center gap-2"><div style="width:28px;height:28px;border-radius:50%;background:${color}22;color:${color};display:flex;align-items:center;justify-content:center;font-size:0.7rem;flex-shrink:0"><i class="bi ${icon}"></i></div>
        <div><div class="fw-600" style="font-size:0.725rem">${escHtml(n.title)}</div><div style="font-size:0.65rem;color:var(--text-muted)">${escHtml((n.message||'').slice(0,50))}…</div></div></div></td>
        <td><span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size:0.65rem">${escHtml(n.category)}</span></td>
        <td style="font-size:0.7rem">${escHtml(n.targetType==='all'?'Everyone':(n.targetType==='dept'?'Dept #'+n.targetId:'Student #'+n.targetId))}</td>
        <td style="font-size:0.7rem">${escHtml(n.sentByName||'System')}</td>
        <td style="font-size:0.7rem;white-space:nowrap;color:var(--text-muted)">${formatTimeAgo(n.sentAt)}</td>
        <td><span class="badge bg-primary bg-opacity-10 text-primary">${n.readCount||0}</span></td>
      </tr>`;
    }).join('');
    buildPagination('notifs-pagination',meta.total||notifs.length,10,nPage,(p)=>{nPage=p;loadNotifs();});
  } catch(e){Toast.error('Could not load notifications',e.message);}
}
JS;
replaceLastScript($path, $script);
