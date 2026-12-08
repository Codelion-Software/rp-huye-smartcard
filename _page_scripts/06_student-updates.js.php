<?php
$path = $root . '/admin/student-updates.html';
$script = <<<'JS'
const FIELD_LABELS={phone:'Phone',email:'Email',address:'Address',emergencyName:'Emergency Name',emergencyPhone:'Emergency Phone',firstName:'First Name',middleName:'Middle Name',lastName:'Last Name',nationality:'Nationality',gender:'Gender',dob:'Date of Birth'};
let _updates=[], reviewId=null, rejectId=null;
(async()=>{if(!(await Auth.requireAdmin('approve-updates'))) return; await loadUpdates();})();

async function loadUpdates(){
  const q=document.getElementById('search-updates').value.toLowerCase(), status=document.getElementById('filter-status').value;
  const p=new URLSearchParams({page:1,perPage:50}); if(q) p.set('search',q); if(status) p.set('status',status);
  try {
    const r=await API.updateRequests.list(p.toString()); _updates=r.data||[];
    renderStats(); renderUpdates(_updates);
  } catch(e){Toast.error('Could not load',e.message);}
}

function renderStats(){
  const stats=[
    {label:'Pending Review',value:_updates.filter(u=>u.status==='pending').length,icon:'bi-hourglass-split',cls:'stat-yellow'},
    {label:'Approved',value:_updates.filter(u=>u.status==='approved').length,icon:'bi-check-circle-fill',cls:'stat-green'},
    {label:'Rejected',value:_updates.filter(u=>u.status==='rejected').length,icon:'bi-x-circle-fill',cls:'stat-red'},
    {label:'Total',value:_updates.length,icon:'bi-arrow-repeat',cls:'stat-blue'},
  ];
  const el=document.getElementById('upd-stats');
  if(el) el.innerHTML=stats.map(s=>`<div class="col-6 col-md-3"><div class="stat-card ${s.cls}"><div class="stat-icon"><i class="bi ${s.icon}"></i></div><div class="stat-value">${s.value}</div><div class="stat-label">${s.label}</div></div></div>`).join('');
}

function renderUpdates(updates){
  const tbody=document.getElementById('updates-tbody');
  if(!updates.length){tbody.innerHTML='<tr><td colspan="8"><div class="empty-state py-3"><i class="bi bi-person-check fs-2 text-muted d-block mb-2"></i><h5>No update requests</h5></div></td></tr>';return;}
  tbody.innerHTML=updates.map(u=>{
    const changes=u.changes||{}; const nf=Object.keys(changes).length+(u.photo?1:0);
    const list=Object.keys(changes).slice(0,3).map(k=>FIELD_LABELS[k]||k).join(', ');
    return `<tr>
      <td class="fw-600" style="white-space:nowrap">${escHtml(u.refNo)}</td>
      <td><div class="d-flex align-items-center gap-2"><div class="avatar avatar-sm" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-weight:700">${getInitials(u.studentName||'?')}</div>
        <div><div class="fw-600">${escHtml(u.studentName||'–')}</div><div class="text-muted" style="font-size:var(--font-size-xxs)">${escHtml(u.regNo)}</div></div></div></td>
      <td><span class="badge bg-primary bg-opacity-10 text-primary">${nf} field(s)</span><div style="font-size:var(--font-size-xxs);color:var(--text-muted)">${escHtml(list)}${u.photo?(list?', ':'')+'Photo':''}</div></td>
      <td>${u.photo?'<span class="badge-status badge-pending">Yes</span>':'<span class="text-muted">—</span>'}</td>
      <td style="font-size:var(--font-size-xs);max-width:200px">${escHtml((u.reason||'—').slice(0,60))}…</td>
      <td style="font-size:var(--font-size-xs);white-space:nowrap;color:var(--text-muted)">${formatDateTime(u.submittedAt)}</td>
      <td>${statusBadge(u.status)}</td>
      <td><div class="td-actions">
        <button class="btn-action btn-action-view" onclick="reviewUpdate(${u.id})"><i class="bi bi-eye"></i></button>
        ${u.status==='pending'?`<button class="btn-action btn-action-edit" onclick="approveUpdate(${u.id})"><i class="bi bi-check-circle"></i></button>
        <button class="btn-action btn-action-delete" onclick="openReject(${u.id})"><i class="bi bi-x-circle"></i></button>`:''}
      </div></td>
    </tr>`;
  }).join('');
}

async function reviewUpdate(id){
  try {
    const r=await API.updateRequests.get(id); const u=r.data; const student=u.student||{};
    reviewId=id;
    const changes=u.changes||{};
    const rows=Object.entries(changes).map(([k,v])=>`<tr><td style="font-size:var(--font-size-xs)">${escHtml(FIELD_LABELS[k]||k)}</td><td style="font-size:var(--font-size-xs);color:var(--text-muted)">${escHtml(String(v.old??'–'))}</td><td style="font-size:var(--font-size-xs);font-weight:600;color:var(--rp-green)">${escHtml(String(v.new??'–'))}</td></tr>`).join('');
    document.getElementById('rv-ref').textContent='– '+u.refNo;
    document.getElementById('rv-body').innerHTML=`
      <div class="row g-3"><div class="col-md-5">
        <div class="section-header-blue mb-2">Student</div>
        <div class="d-flex align-items-center gap-2 mb-3"><div class="avatar" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-weight:700">${student.photo?`<img src="${escHtml(student.photo)}" style="width:100%;height:100%;object-fit:cover">`:getInitials(u.studentName||'?')}</div>
          <div><div class="fw-600">${escHtml(u.studentName||'–')}</div><div class="text-muted" style="font-size:var(--font-size-xxs)">${escHtml(u.regNo)} · ${escHtml(u.deptName||'')}</div></div></div>
        <div class="detail-row"><div class="detail-label">Ref</div><div class="detail-value">${escHtml(u.refNo)}</div></div>
        <div class="detail-row"><div class="detail-label">Submitted</div><div class="detail-value">${formatDateTime(u.submittedAt)}</div></div>
        <div class="detail-row"><div class="detail-label">Status</div><div class="detail-value">${statusBadge(u.status)}</div></div>
        <div class="mt-3"><div class="detail-label mb-1">Reason</div><div class="bg-light rounded p-2" style="font-size:var(--font-size-xs)">${escHtml(u.reason||'—')}</div></div>
      </div><div class="col-md-7">
        <div class="section-header-teal mb-2">Proposed Changes</div>
        ${u.photo?`<div class="row g-2 mb-3"><div class="col-6 text-center"><div class="text-muted mb-1" style="font-size:var(--font-size-xxs)">Current</div><div class="mx-auto rounded" style="width:90px;height:110px;overflow:hidden;border:1px solid var(--border-color)">${student.photo?`<img src="${escHtml(student.photo)}" style="width:100%;height:100%;object-fit:cover">`:getInitials(u.studentName||'?')}</div></div><div class="col-6 text-center"><div class="mb-1" style="font-size:var(--font-size-xxs);color:var(--status-pending)">New Photo</div><div class="mx-auto rounded" style="width:90px;height:110px;overflow:hidden;border:2px solid var(--status-pending)"><img src="${escHtml(u.photo)}" style="width:100%;height:100%;object-fit:cover"></div></div></div>`:''}
        ${rows?`<div class="table-responsive"><table class="rp-table"><thead><tr><th>Field</th><th>Current</th><th>Proposed</th></tr></thead><tbody>${rows}</tbody></table></div>`:'<p class="text-muted">No field changes.</p>'}
      </div></div>`;
    document.getElementById('rv-footer').innerHTML=u.status==='pending'?`<button class="btn btn-light" data-bs-dismiss="modal">Close</button>
      <button class="btn btn-danger" onclick="openReject(${u.id})"><i class="bi bi-x-circle me-1"></i>Reject</button>
      <button class="btn text-white" style="background:var(--rp-green)" onclick="approveUpdate(${u.id})"><i class="bi bi-check-circle me-1"></i>Approve & Apply</button>`:`<button class="btn btn-light" data-bs-dismiss="modal">Close</button>`;
    new bootstrap.Modal(document.getElementById('reviewModal')).show();
  } catch(e){Toast.error('Error',e.message);}
}

async function approveUpdate(id){
  const u=_updates.find(x=>x.id===id); const name=u?.studentName||'this student';
  const ok=await Confirm.show({title:'Approve Update',message:`Apply changes to ${name}'s record?`,confirmText:'Approve & Apply',type:'success'});
  if(!ok) return;
  try {
    await API.updateRequests.review(id,{decision:'approved',adminResponse:'Changes approved and applied.'});
    bootstrap.Modal.getInstance(document.getElementById('reviewModal'))?.hide();
    Toast.success('Update approved and applied.');
    loadUpdates();
  } catch(e){Toast.error('Error',e.message);}
}

function openReject(id){rejectId=id;document.getElementById('reject-reason').value='';bootstrap.Modal.getInstance(document.getElementById('reviewModal'))?.hide();new bootstrap.Modal(document.getElementById('rejectModal')).show();}

async function confirmReject(){
  const reason=document.getElementById('reject-reason').value.trim();
  if(!reason){Toast.warning('Reason required.');return;}
  try {
    await API.updateRequests.review(rejectId,{decision:'rejected',adminResponse:reason});
    bootstrap.Modal.getInstance(document.getElementById('rejectModal'))?.hide();
    Toast.error('Request rejected.');
    loadUpdates();
  } catch(e){Toast.error('Error',e.message);}
}
JS;
replaceLastScript($path, $script);
