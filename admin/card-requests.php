<?php
// Server-side session guard – redirects if not logged in
session_name('rp_sc_session');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: /rp-huye-smartcard/index.php');
    exit;
}
?>
﻿<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Card Requests � RP Huye SmartCard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../css/variables.css"><link rel="stylesheet" href="../css/style.css"><link rel="stylesheet" href="../css/components.css"><link rel="stylesheet" href="../css/admin.css"><link rel="stylesheet" href="../css/responsive.css">
</head>
<body>
<div id="page-loader"><div class="loader-spinner"></div><div class="loader-text">Loading…</div></div>
<!-- loader removed -->
<div class="sidebar-backdrop"></div>
<div class="admin-wrapper">
  <nav class="sidebar" id="sidebar">
    <div class="sidebar-brand"><div class="brand-logo"><img data-rp-logo src="" alt="RP" class="rp-logo-img rp-logo-nav" style="width:36px;height:36px"><span class="brand-initials" style="display:none">RP</span></div><div class="brand-text"><div class="brand-name">RP SmartCard</div><div class="brand-sub">Admin Panel</div></div></div>
    <div class="sidebar-nav">
      <div class="nav-section-label">Main</div><div class="nav-item-wrapper"><a href="dashboard.php" class="nav-link-rp"><i class="nav-icon bi bi-speedometer2"></i><span class="nav-label">Dashboard</span></a></div>
      <div class="nav-section-label">Students</div><div class="nav-item-wrapper"><a href="students.php" class="nav-link-rp"><i class="nav-icon bi bi-people-fill"></i><span class="nav-label">All Students</span></a></div><div class="nav-item-wrapper"><a href="add-student.php" class="nav-link-rp"><i class="nav-icon bi bi-person-plus-fill"></i><span class="nav-label">Add Student</span></a></div>
      <div class="nav-section-label">Academic</div><div class="nav-item-wrapper"><a href="departments.php" class="nav-link-rp"><i class="nav-icon bi bi-building"></i><span class="nav-label">Departments</span></a></div><div class="nav-item-wrapper"><a href="add-department.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-fill"></i><span class="nav-label">Add Department</span></a></div><div class="nav-item-wrapper"><a href="programmes.php" class="nav-link-rp"><i class="nav-icon bi bi-mortarboard-fill"></i><span class="nav-label">Programmes</span></a></div><div class="nav-item-wrapper"><a href="add-programme.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-dotted"></i><span class="nav-label">Add Programme</span></a></div><div class="nav-item-wrapper"><a href="academics.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar3"></i><span class="nav-label">Academic Years</span></a></div><div class="nav-item-wrapper"><a href="add-academic-year.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar-plus"></i><span class="nav-label">Add Academic Year</span></a></div><div class="nav-item-wrapper"><a href="add-level.php" class="nav-link-rp"><i class="nav-icon bi bi-layers"></i><span class="nav-label">Add Level</span></a></div>
      <div class="nav-section-label">ID Cards</div><div class="nav-item-wrapper"><a href="card-management.php" class="nav-link-rp"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div><div class="nav-item-wrapper"><a href="bulk-generation.php" class="nav-link-rp"><i class="nav-icon bi bi-stack"></i><span class="nav-label">Bulk Generation</span></a></div><div class="nav-item-wrapper"><a href="card-requests.php" class="nav-link-rp active"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs">0</span></a></div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="card-info-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-person-lines-fill"></i><span class="nav-label">Info Requests</span><span class="nav-badge" id="badge-info-reqs" style="background:var(--rp-purple)">0</span></a></div><div class="nav-item-wrapper"><a href="qr-verification.php" class="nav-link-rp"><i class="nav-icon bi bi-qr-code-scan"></i><span class="nav-label">QR Verification</span></a></div>
      <div class="nav-section-label">Management</div><div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div><div class="nav-item-wrapper"><a href="reports.php" class="nav-link-rp"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div><div class="nav-item-wrapper"><a href="activity-logs.php" class="nav-link-rp"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div><div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer"><div class="sidebar-user"><div class="user-avatar" id="sidebar-avatar">SA</div><div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Admin</div></div></div></div>
  </nav>

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb"><a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span><span class="tb-current">Card Requests</span></div>
      <div class="topbar-spacer"></div>
      <div class="topbar-actions">
        <select class="topbar-year-select" id="topbar-year"></select>
        <div class="dropdown">
          <button class="topbar-btn" data-bs-toggle="dropdown" title="Notifications" style="position:relative">
            <i class="bi bi-bell-fill"></i>
            <span class="notif-badge" id="topbar-notif-badge">0</span>
          </button>
          <div class="dropdown-menu dropdown-menu-end notif-dropdown p-0" id="notif-dropdown-items"></div>
        </div>
        <div class="dropdown"><div class="topbar-user" data-bs-toggle="dropdown"><div class="avatar avatar-sm bg-rp-blue text-white" id="topbar-user-avatar">SA</div><div class="d-none d-md-block"><div class="user-name" id="topbar-user-name">Admin</div><div class="user-role-label" id="topbar-user-role">Role</div></div></div><ul class="dropdown-menu dropdown-menu-end shadow" style="border:none;border-radius:0.75rem"><li><a class="dropdown-item text-danger" href="#" data-action="logout"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li></ul></div></div>
    </header>

    <main class="content-area">
      <div class="page-header">
        <div class="page-title-block"><h4><i class="bi bi-inbox-fill me-2 text-rp-blue"></i>Card Request Management</h4><p>Review and process student card requests</p></div>
        <button class="btn btn-sm btn-light border" onclick="exportTableToCSV('requests-table','card-requests.csv')"><i class="bi bi-download me-1"></i>Export CSV</button>
      </div>

      <!-- Stats -->
      <div class="row g-3 mb-3" id="req-stats-row"></div>

      <!-- Filters -->
      <div class="filter-row mb-0 rounded-top" style="border-radius:var(--radius-lg) var(--radius-lg) 0 0">
        <div class="search-box"><i class="bi bi-search search-icon"></i><input type="text" class="form-control" id="search-reqs" placeholder="Search request�" oninput="applyReqFilters()"></div>
        <select class="form-select" id="filter-req-type" onchange="applyReqFilters()">
          <option value="">All Types</option>
          <option value="first-time">First Card</option>
          <option value="lost">Lost Card</option>
          <option value="damaged">Damaged Card</option>
          <option value="correction">Correction</option>
          <option value="expired">Expired Card</option>
        </select>
        <select class="form-select" id="filter-req-status" onchange="applyReqFilters()">
          <option value="">All Statuses</option>
          <option value="pending">Pending</option>
          <option value="review">Under Review</option>
          <option value="approved">Approved</option>
          <option value="rejected">Rejected</option>
          <option value="processing">Processing</option>
          <option value="completed">Completed</option>
        </select>
      </div>

      <div class="table-card" style="border-radius:0 0 var(--radius-lg) var(--radius-lg)">
        <div class="table-responsive">
          <table class="rp-table" id="requests-table">
            <thead><tr><th>Ref No</th><th>Student</th><th>Type</th><th>Reason</th><th>Submitted</th><th>Status</th><th class="no-export">Actions</th></tr></thead>
            <tbody id="requests-tbody"></tbody>
          </table>
        </div>
        <div id="requests-pagination"></div>
      </div>
    </main>
  </div>
</div>

<!-- Request Detail Modal -->
<div class="modal fade" id="reqModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title"><i class="bi bi-inbox-fill me-2 text-rp-blue"></i>Request Details</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body" id="req-modal-body">Loading�</div>
      <div class="modal-footer" id="req-modal-footer"></div>
    </div>
  </div>
</div>

<div class="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script><script src="../js/auth.js"></script><script src="../js/app.js"></script>
<script src="../js/mailer.js"></script>
<script>
// Guard loaded asynchronously in DOMContentLoaded – see bottom of script
let allReqs = [], filteredReqs = [], reqPage = 1;
const REQS_PER_PAGE = 10;
const typeLabels = { 'first-time':'First Card','lost':'Lost Card','damaged':'Damaged','correction':'Correction','expired':'Expired' };

document.addEventListener('DOMContentLoaded', () => {
  loadRequests();
  renderReqStats();
});

function loadRequests() {
  allReqs = Storage.getRequests().slice().reverse();
  filteredReqs = [...allReqs];
  renderReqsTable();
}

function applyReqFilters() {
  const q    = document.getElementById('search-reqs').value.toLowerCase();
  const type = document.getElementById('filter-req-type').value;
  const stat = document.getElementById('filter-req-status').value;
  filteredReqs = allReqs.filter(r => {
    const student = Storage.getStudent(r.studentId);
    const matchQ  = !q || r.refNo.toLowerCase().includes(q) || r.regNo.toLowerCase().includes(q) || (student && student.fullName.toLowerCase().includes(q));
    const matchT  = !type || r.type === type;
    const matchS  = !stat || r.status === stat;
    return matchQ && matchT && matchS;
  });
  reqPage = 1;
  renderReqsTable();
}

function renderReqsTable() {
  const start = (reqPage-1)*REQS_PER_PAGE;
  const page  = filteredReqs.slice(start, start+REQS_PER_PAGE);
  const tbody = document.getElementById('requests-tbody');
  if (!page.length) {
    tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state py-3"><div class="empty-icon"><i class="bi bi-inbox"></i></div><h5>No requests found</h5></div></td></tr>`;
    document.getElementById('requests-pagination').innerHTML = '';
    return;
  }
  tbody.innerHTML = page.map(r => {
    const student = Storage.getStudent(r.studentId);
    const initials = student ? getInitials(student.fullName) : '?';
    return `
      <tr>
        <td><span class="fw-600 text-rp-blue" style="font-size: 0.7rem">${r.refNo}</span></td>
        <td>
          <div class="student-row-info">
            <div class="avatar avatar-sm" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-size: 0.6rem;font-weight:700">
              ${student?.photo ? `<img src="${student.photo}" alt="" onerror="this.parentElement.textContent='${initials}'">` : initials}
            </div>
            <div><div class="student-name">${student ? escHtml(student.fullName) : r.regNo}</div><div class="student-id">${r.regNo}</div></div>
          </div>
        </td>
        <td><span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size: 0.65rem">${typeLabels[r.type]||r.type}</span></td>
        <td style="font-size: 0.7rem;max-width:200px"><div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${escHtml(r.reason.slice(0,50))}�</div></td>
        <td style="font-size: 0.7rem;white-space:nowrap">${formatTimeAgo(r.submittedAt)}</td>
        <td>${statusBadge(r.status)}</td>
        <td class="no-export">
          <div class="td-actions">
            <button class="btn-action btn-action-view" onclick="viewRequest('${r.id}')" title="View"><i class="bi bi-eye"></i></button>
            <a href="card-info-requests.html?student=${r.studentId}&type=${r.type==='first-time'?'new-card':'replacement'}" class="btn-action" style="background:var(--rp-purple-light);color:var(--rp-purple)" title="Send info request to student before generating card"><i class="bi bi-person-lines-fill"></i></a>
            ${r.status==='pending'||r.status==='review' ? `
            <button class="btn-action" style="background:var(--rp-green-light);color:var(--rp-green)" onclick="quickApprove('${r.id}')" title="Approve"><i class="bi bi-check-lg"></i></button>
            <button class="btn-action btn-action-delete" onclick="quickReject('${r.id}')" title="Reject"><i class="bi bi-x-lg"></i></button>` : ''}
          </div>
        </td>
      </tr>`;
  }).join('');
  buildPagination('requests-pagination', filteredReqs.length, REQS_PER_PAGE, reqPage, (p)=>{reqPage=p;renderReqsTable();});
}

function renderReqStats() {
  const reqs = Storage.getRequests();
  const stats = [
    { label:'Total Requests', value:reqs.length, icon:'bi-inbox-fill', cls:'stat-blue' },
    { label:'Pending',        value:reqs.filter(r=>r.status==='pending').length, icon:'bi-clock-fill', cls:'stat-yellow' },
    { label:'Approved',       value:reqs.filter(r=>r.status==='approved').length, icon:'bi-check-circle-fill', cls:'stat-green' },
    { label:'Rejected',       value:reqs.filter(r=>r.status==='rejected').length, icon:'bi-x-circle-fill', cls:'stat-red' },
  ];
  document.getElementById('req-stats-row').innerHTML = stats.map(s=>`<div class="col-6 col-md-3"><div class="stat-card ${s.cls}"><div class="stat-icon"><i class="bi ${s.icon}"></i></div><div class="stat-value">${s.value}</div><div class="stat-label">${s.label}</div></div></div>`).join('');
}

function viewRequest(id) {
  const r = Storage.getRequest(id);
  if (!r) return;
  const student = Storage.getStudent(r.studentId);
  const card    = student ? Storage.getCardByStudent(student.id) : null;

  document.getElementById('req-modal-body').innerHTML = `
    <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
      <div>
        <div class="fw-700" style="font-size: 0.9375rem">${r.refNo}</div>
        <div class="text-muted small">${typeLabels[r.type]||r.type} � ${formatDateTime(r.submittedAt)}</div>
      </div>
      <div class="ms-auto">${statusBadge(r.status)}</div>
    </div>
    <div class="row g-3">
      <div class="col-md-6">
        <div class="section-header-teal"><i class="bi bi-person-fill me-2"></i>Student</div>
        ${student ? `
          <div class="detail-row"><div class="detail-label">Name</div><div class="detail-value fw-600">${escHtml(student.fullName)}</div></div>
          <div class="detail-row"><div class="detail-label">Reg No</div><div class="detail-value">${student.regNo}</div></div>
          <div class="detail-row"><div class="detail-label">Department</div><div class="detail-value">${Storage.getDeptName(student.deptId)}</div></div>
          <div class="detail-row"><div class="detail-label">Programme</div><div class="detail-value">${Storage.getProgName(student.progId)}</div></div>
          <div class="detail-row"><div class="detail-label">Status</div><div class="detail-value">${statusBadge(student.status)}</div></div>
        ` : `<p class="text-muted small">Student not found (${r.regNo})</p>`}
      </div>
      <div class="col-md-6">
        <div class="section-header-blue"><i class="bi bi-inbox-fill me-2"></i>Request Details</div>
        <div class="detail-row"><div class="detail-label">Type</div><div class="detail-value">${typeLabels[r.type]||r.type}</div></div>
        <div class="detail-row"><div class="detail-label">Reason</div><div class="detail-value">${escHtml(r.reason)}</div></div>
        <div class="detail-row"><div class="detail-label">Description</div><div class="detail-value">${escHtml(r.description||'�')}</div></div>
        <div class="detail-row"><div class="detail-label">Submitted</div><div class="detail-value">${formatDateTime(r.submittedAt)}</div></div>
        ${r.reviewedAt ? `<div class="detail-row"><div class="detail-label">Reviewed</div><div class="detail-value">${formatDateTime(r.reviewedAt)}</div></div>` : ''}
        ${r.adminResponse ? `<div class="detail-row"><div class="detail-label">Admin Response</div><div class="detail-value text-muted">${escHtml(r.adminResponse)}</div></div>` : ''}
      </div>
      ${card ? `
      <div class="col-12">
        <div class="section-header-green"><i class="bi bi-credit-card-fill me-2"></i>Current Card</div>
        <div class="detail-row"><div class="detail-label">Card No</div><div class="detail-value">${card.cardNo}</div></div>
        <div class="detail-row"><div class="detail-label">Status</div><div class="detail-value">${statusBadge(card.status)}</div></div>
        <div class="detail-row"><div class="detail-label">Expiry</div><div class="detail-value">${formatDate(card.expiryDate)}</div></div>
      </div>` : ''}
    </div>

    ${r.status === 'pending' || r.status === 'review' ? `
    <hr>
    <h6 class="fw-700 mb-2">Administration Response</h6>
    <textarea class="form-control mb-3" id="admin-response-text" rows="3" placeholder="Enter response or notes for the student�">${r.adminResponse||''}</textarea>
    <div class="d-flex gap-2 flex-wrap">
      <button class="btn text-white" style="background:var(--rp-green)" onclick="processRequest('${r.id}','approved')"><i class="bi bi-check-circle me-1"></i>Approve</button>
      <button class="btn btn-warning text-white" onclick="processRequest('${r.id}','review')"><i class="bi bi-search me-1"></i>Send to Review</button>
      <button class="btn btn-danger" onclick="processRequest('${r.id}','rejected')"><i class="bi bi-x-circle me-1"></i>Reject</button>
      <a href="card-management.html?student=${r.studentId}" class="btn text-white ms-auto" style="background:var(--rp-teal)"><i class="bi bi-credit-card me-1"></i>Generate Card</a>
    </div>` : ''}
  `;
  document.getElementById('req-modal-footer').innerHTML = `<button class="btn btn-light" data-bs-dismiss="modal">Close</button>`;
  new bootstrap.Modal(document.getElementById('reqModal')).show();
}

function processRequest(id, newStatus) {
  const response = document.getElementById('admin-response-text')?.value || '';
  const user = Auth.getCurrentUser();
  Storage.updateRequest({ id, status: newStatus, reviewedAt: new Date().toISOString(), reviewedBy: user?.id, adminResponse: response });
  Storage.addLog({ id:'LOG'+Date.now(), adminId:user?.id, adminName:user?.name, action:`Request ${newStatus.charAt(0).toUpperCase()+newStatus.slice(1)}`, target:`Request ${id}`, category:'request', createdAt:new Date().toISOString() });
  bootstrap.Modal.getInstance(document.getElementById('reqModal'))?.hide();
  Toast.success(`Request ${newStatus}.`);
  loadRequests();
  renderReqStats();
}

async function quickApprove(id) {
  Storage.updateRequest({ id, status:'approved', reviewedAt:new Date().toISOString(), reviewedBy:Auth.getCurrentUser()?.id, adminResponse:'Request approved.' });
  Toast.success('Request approved.');
  loadRequests();
  renderReqStats();
}

async function quickReject(id) {
  const ok = await Confirm.show({ title:'Reject Request', message:'Are you sure you want to reject this request?', confirmText:'Reject', type:'danger' });
  if (!ok) return;
  Storage.updateRequest({ id, status:'rejected', reviewedAt:new Date().toISOString(), reviewedBy:Auth.getCurrentUser()?.id, adminResponse:'Request rejected.' });
  Toast.error('Request rejected.');
  loadRequests();
  renderReqStats();
}

// ── API Auth Guard ──
document.addEventListener('DOMContentLoaded', async () => {
  const _user = await Auth.requireAdmin();
  if (!_user) return;
  if (typeof initPage === 'function') initPage(_user);
});
</script>
</body>
</html>
