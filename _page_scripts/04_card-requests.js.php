<?php
$path = $root . '/admin/card-requests.html';
$script = <<<'JS'
let reqPage=1, _reqs=[];
const typeLabels={'first-time':'First Card','lost':'Lost Card','damaged':'Damaged','correction':'Correction','expired':'Expired'};
(async()=>{if(!(await Auth.requireAdmin('view-requests'))) return; await loadRequests();})();

async function loadRequests(){
  const q=document.getElementById('search-reqs').value,type=document.getElementById('filter-req-type').value,stat=document.getElementById('filter-req-status').value;
  const p=new URLSearchParams({page:reqPage,perPage:10});
  if(q) p.set('search',q); if(type) p.set('type',type); if(stat) p.set('status',stat);
  try {
    const r=await API.requests.list(p.toString()); _reqs=r.data||[]; const meta=r.meta||{};
    renderReqStats(); renderReqsTable(_reqs,meta);
  } catch(e){Toast.error('Could not load requests',e.message);}
}

function applyReqFilters(){reqPage=1;loadRequests();}

function renderReqsTable(reqs,meta){
  const tbody=document.getElementById('requests-tbody');
  if(!reqs.length){tbody.innerHTML='<tr><td colspan="7"><div class="empty-state py-3"><i class="bi bi-inbox fs-2 text-muted d-block mb-2"></i><h5>No requests found</h5></div></td></tr>';document.getElementById('requests-pagination').innerHTML='';return;}
  tbody.innerHTML=reqs.map(r=>{
    return `<tr>
      <td><span class="fw-600 text-rp-blue" style="font-size:0.7rem">${escHtml(r.refNo)}</span></td>
      <td><div class="student-row-info"><div class="avatar avatar-sm" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-size:0.6rem;font-weight:700">${r.studentPhoto?`<img src="${escHtml(r.studentPhoto||'')}">`:escHtml(getInitials(r.studentName||r.regNo))}</div>
        <div><div class="student-name">${escHtml(r.studentName||'–')}</div><div class="student-id">${escHtml(r.regNo)}</div></div></div></td>
      <td><span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size:0.65rem">${escHtml(typeLabels[r.type]||r.typeLabel||r.type)}</span></td>
      <td style="font-size:0.7rem;max-width:200px"><div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${escHtml((r.reason||'').slice(0,50))}…</div></td>
      <td style="font-size:0.7rem;white-space:nowrap">${formatTimeAgo(r.submittedAt)}</td>
      <td>${statusBadge(r.status)}</td>
      <td class="no-export"><div class="td-actions">
        <button class="btn-action btn-action-view" onclick="viewRequest(${r.id})" title="View"><i class="bi bi-eye"></i></button>
        <a href="card-info-requests.html?student=${r.studentId}&type=${r.type==='first-time'?'new-card':'replacement'}" class="btn-action" style="background:var(--rp-purple-light);color:var(--rp-purple)" title="Info request"><i class="bi bi-person-lines-fill"></i></a>
        ${r.status==='pending'||r.status==='review'?`<button class="btn-action" style="background:var(--rp-green-light);color:var(--rp-green)" onclick="quickApprove(${r.id})" title="Approve"><i class="bi bi-check-lg"></i></button>
        <button class="btn-action btn-action-delete" onclick="quickReject(${r.id})" title="Reject"><i class="bi bi-x-lg"></i></button>`:''}
      </div></td>
    </tr>`;
  }).join('');
  buildPagination('requests-pagination',meta.total||reqs.length,10,reqPage,(p)=>{reqPage=p;loadRequests();});
}

function renderReqStats(){
  const stats=[
    {label:'Total',v:_reqs.length,icon:'bi-inbox-fill',cls:'stat-blue'},
    {label:'Pending',v:_reqs.filter(r=>r.status==='pending').length,icon:'bi-clock-fill',cls:'stat-yellow'},
    {label:'Approved',v:_reqs.filter(r=>r.status==='approved').length,icon:'bi-check-circle-fill',cls:'stat-green'},
    {label:'Rejected',v:_reqs.filter(r=>r.status==='rejected').length,icon:'bi-x-circle-fill',cls:'stat-red'},
  ];
  const el=document.getElementById('req-stats-row');
  if(el) el.innerHTML=stats.map(s=>`<div class="col-6 col-md-3"><div class="stat-card ${s.cls}"><div class="stat-icon"><i class="bi ${s.icon}"></i></div><div class="stat-value">${s.v}</div><div class="stat-label">${s.label}</div></div></div>`).join('');
}

async function viewRequest(id){
  try {
    const r=await API.requests.get(id); const req=r.data.request; const student=r.data.student||{}; const history=r.data.history||[];
    document.getElementById('req-modal-body').innerHTML=`
      <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
        <div><div class="fw-700" style="font-size:0.9375rem">${escHtml(req.refNo)}</div><div class="text-muted small">${escHtml(typeLabels[req.type]||req.typeLabel)} · ${formatDateTime(req.submittedAt)}</div></div>
        <div class="ms-auto">${statusBadge(req.status)}</div>
      </div>
      <div class="row g-3">
        <div class="col-md-6">
          <div class="section-header-teal"><i class="bi bi-person-fill me-2"></i>Student</div>
          <div class="detail-row"><div class="detail-label">Name</div><div class="detail-value fw-600">${escHtml(student.fullName||req.studentName||'–')}</div></div>
          <div class="detail-row"><div class="detail-label">Reg No</div><div class="detail-value">${escHtml(req.regNo)}</div></div>
          <div class="detail-row"><div class="detail-label">Department</div><div class="detail-value">${escHtml(student.deptName||'–')}</div></div>
          <div class="detail-row"><div class="detail-label">Status</div><div class="detail-value">${statusBadge(student.status||'–')}</div></div>
        </div>
        <div class="col-md-6">
          <div class="section-header-blue"><i class="bi bi-inbox-fill me-2"></i>Request</div>
          <div class="detail-row"><div class="detail-label">Type</div><div class="detail-value">${escHtml(typeLabels[req.type]||req.typeLabel)}</div></div>
          <div class="detail-row"><div class="detail-label">Reason</div><div class="detail-value">${escHtml(req.reason)}</div></div>
          ${req.description?`<div class="detail-row"><div class="detail-label">Description</div><div class="detail-value">${escHtml(req.description)}</div></div>`:''}
          ${req.adminResponse?`<div class="detail-row"><div class="detail-label">Admin Response</div><div class="detail-value text-muted">${escHtml(req.adminResponse)}</div></div>`:''}
        </div>
      </div>
      ${req.status==='pending'||req.status==='review'?`<hr>
      <h6 class="fw-700 mb-2">Administration Response</h6>
      <textarea class="form-control mb-3" id="admin-response-text" rows="3" placeholder="Notes for the student…">${escHtml(req.adminResponse||'')}</textarea>
      <div class="d-flex gap-2 flex-wrap">
        <button class="btn text-white" style="background:var(--rp-green)" onclick="processRequest(${req.id},'approved')"><i class="bi bi-check-circle me-1"></i>Approve</button>
        <button class="btn btn-warning text-white" onclick="processRequest(${req.id},'review')"><i class="bi bi-search me-1"></i>Review</button>
        <button class="btn btn-danger" onclick="processRequest(${req.id},'rejected')"><i class="bi bi-x-circle me-1"></i>Reject</button>
        <a href="card-management.html?student=${req.studentId}" class="btn text-white ms-auto" style="background:var(--rp-teal)"><i class="bi bi-credit-card me-1"></i>Generate Card</a>
      </div>`:''}`;
    document.getElementById('req-modal-footer').innerHTML=`<button class="btn btn-light" data-bs-dismiss="modal">Close</button>`;
    new bootstrap.Modal(document.getElementById('reqModal')).show();
  } catch(e){Toast.error('Error',e.message);}
}

async function processRequest(id,newStatus){
  const response=document.getElementById('admin-response-text')?.value||'';
  try {
    await API.requests.changeStatus(id,{status:newStatus,adminResponse:response});
    bootstrap.Modal.getInstance(document.getElementById('reqModal'))?.hide();
    Toast.success('Request '+newStatus+'.');
    loadRequests();
  } catch(e){Toast.error('Error',e.message);}
}

async function quickApprove(id){
  try { await API.requests.changeStatus(id,{status:'approved',adminResponse:'Request approved.'}); Toast.success('Request approved.'); loadRequests(); }
  catch(e){Toast.error('Error',e.message);}
}

async function quickReject(id){
  const ok=await Confirm.show({title:'Reject Request',message:'Reject this card request?',confirmText:'Reject',type:'danger'});
  if(!ok) return;
  try { await API.requests.changeStatus(id,{status:'rejected',adminResponse:'Request rejected.'}); Toast.error('Request rejected.'); loadRequests(); }
  catch(e){Toast.error('Error',e.message);}
}
JS;
replaceLastScript($path, $script);
