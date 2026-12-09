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
  <title>Card Info Requests â€“ RP Huye SmartCard Admin</title>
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
      <div class="nav-section-label">ID Cards</div><div class="nav-item-wrapper"><a href="card-management.php" class="nav-link-rp"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div><div class="nav-item-wrapper"><a href="bulk-generation.php" class="nav-link-rp"><i class="nav-icon bi bi-stack"></i><span class="nav-label">Bulk Generation</span></a></div><div class="nav-item-wrapper"><a href="card-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs">0</span></a></div><div class="nav-item-wrapper"><a href="card-info-requests.php" class="nav-link-rp active"><i class="nav-icon bi bi-person-lines-fill"></i><span class="nav-label">Info Requests</span><span class="nav-badge" id="badge-info-reqs" style="background:var(--rp-purple)">0</span></a></div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="qr-verification.php" class="nav-link-rp"><i class="nav-icon bi bi-qr-code-scan"></i><span class="nav-label">QR Verification</span></a></div>
      <div class="nav-section-label">Management</div><div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div><div class="nav-item-wrapper"><a href="reports.php" class="nav-link-rp"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div><div class="nav-item-wrapper"><a href="activity-logs.php" class="nav-link-rp"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div><div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer"><div class="sidebar-user"><div class="user-avatar" id="sidebar-avatar">SA</div><div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Admin</div></div></div></div>
  </nav>

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb"><a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span><span class="tb-current">Card Info Requests</span></div>
      <div class="topbar-spacer"></div>
      <div class="topbar-actions">
        <select class="topbar-year-select" id="topbar-year"></select>
        <div class="dropdown">
          <button class="topbar-btn" data-bs-toggle="dropdown" title="Notifications" style="position:relative"><i class="bi bi-bell-fill"></i><span class="notif-badge" id="topbar-notif-badge">0</span></button>
          <div class="dropdown-menu dropdown-menu-end notif-dropdown p-0" id="notif-dropdown-items"></div>
        </div>
        <div class="dropdown"><div class="topbar-user" data-bs-toggle="dropdown"><div class="avatar avatar-sm bg-rp-blue text-white" id="topbar-user-avatar">SA</div><div class="d-none d-md-block"><div class="user-name" id="topbar-user-name">Admin</div><div class="user-role-label" id="topbar-user-role">Role</div></div></div><ul class="dropdown-menu dropdown-menu-end shadow" style="border:none;border-radius:0.75rem"><li><a class="dropdown-item text-danger" href="#" data-action="logout"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li></ul></div>
      </div>
    </header>

    <main class="content-area">
      <div class="page-header">
        <div class="page-title-block">
          <h4><i class="bi bi-person-lines-fill me-2 text-rp-blue"></i>Card Info Requests</h4>
          <p>Send requests to students to confirm or update their information before generating a card</p>
        </div>
        <button class="btn btn-sm text-white" style="background:var(--rp-blue)" onclick="openSendModal()">
          <i class="bi bi-send-plus me-1"></i>Send New Request
        </button>
      </div>

      <!-- Stats -->
      <div class="row g-3 mb-3" id="cir-stats-row"></div>

      <!-- Filter bar -->
      <div class="filter-row">
        <div class="search-box"><i class="bi bi-search search-icon"></i><input type="text" class="form-control" id="cir-search" placeholder="Search student, refâ€¦" oninput="renderCIR()"></div>
        <select class="form-select" id="cir-filter-status" onchange="renderCIR()">
          <option value="">All Statuses</option>
          <option value="pending">Pending Student Response</option>
          <option value="submitted">Awaiting Admin Review</option>
          <option value="approved">Approved â€“ Ready to Generate</option>
          <option value="rejected">Rejected</option>
          <option value="card-generated">Card Generated</option>
        </select>
        <select class="form-select" id="cir-filter-type" onchange="renderCIR()">
          <option value="">All Types</option>
          <option value="new-card">New Card</option>
          <option value="replacement">Replacement</option>
        </select>
      </div>

      <div class="table-card">
        <div class="table-card-header">
          <h6><i class="bi bi-person-lines-fill"></i>Info Request Log</h6>
        </div>
        <div class="table-responsive">
          <table class="rp-table">
            <thead><tr><th>Ref</th><th>Student</th><th>Type</th><th>Message to Student</th><th>Sent</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="cir-tbody"></tbody>
          </table>
        </div>
        <div id="cir-pagination"></div>
      </div>
    </main>
  </div>
</div>

<!-- Send Request Modal -->
<div class="modal fade" id="sendCIRModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title"><i class="bi bi-send-plus me-2 text-rp-blue"></i>Send Card Info Request to Student</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="alert alert-info d-flex gap-2 mb-3" style="font-size:var(--font-size-xs)">
          <i class="bi bi-info-circle-fill flex-shrink-0 mt-1"></i>
          <div>The student will receive an in-system notification <strong>and an email</strong> asking them to confirm or update their personal information before their card is generated. Once they submit, you review and approve, then generate the card.</div>
        </div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Student <span class="text-danger">*</span></label>
            <div class="search-box mb-1" style="max-width:100%">
              <i class="bi bi-search search-icon"></i>
              <input type="text" class="form-control" id="cir-student-search" placeholder="Search name or reg noâ€¦" oninput="searchCIRStudent()">
            </div>
            <div id="cir-student-results" style="max-height:180px;overflow-y:auto;border:1px solid var(--border-light);border-radius:var(--radius-md);display:none"></div>
            <div id="cir-student-selected" style="display:none" class="mt-2 p-2 rounded" style="background:var(--rp-blue-pale)"></div>
          </div>
          <div class="col-md-6">
            <label class="form-label">Request Type <span class="text-danger">*</span></label>
            <select class="form-select" id="cir-type">
              <option value="new-card">New Card â€“ confirm all info before first issue</option>
              <option value="replacement">Replacement â€“ confirm info for replacement card</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label">Message to Student <span class="text-danger">*</span></label>
            <textarea class="form-control" id="cir-message" rows="3" placeholder="e.g. Please verify your personal details before we generate your student ID card."></textarea>
          </div>
          <div class="col-12">
            <label class="form-label">Fields Student Must Confirm</label>
            <div class="d-flex flex-wrap gap-2" id="cir-fields-wrap">
              <label class="d-flex align-items-center gap-1" style="font-size:var(--font-size-xs)"><input type="checkbox" value="firstName" checked> First Name</label>
              <label class="d-flex align-items-center gap-1" style="font-size:var(--font-size-xs)"><input type="checkbox" value="lastName" checked> Last Name</label>
              <label class="d-flex align-items-center gap-1" style="font-size:var(--font-size-xs)"><input type="checkbox" value="dob"> Date of Birth</label>
              <label class="d-flex align-items-center gap-1" style="font-size:var(--font-size-xs)"><input type="checkbox" value="phone" checked> Phone</label>
              <label class="d-flex align-items-center gap-1" style="font-size:var(--font-size-xs)"><input type="checkbox" value="email"> Email</label>
              <label class="d-flex align-items-center gap-1" style="font-size:var(--font-size-xs)"><input type="checkbox" value="address"> Address</label>
              <label class="d-flex align-items-center gap-1" style="font-size:var(--font-size-xs)"><input type="checkbox" value="photo" checked> Profile Photo</label>
              <label class="d-flex align-items-center gap-1" style="font-size:var(--font-size-xs)"><input type="checkbox" value="emergencyName"> Emergency Contact</label>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-sm text-white" style="background:var(--rp-blue)" onclick="sendCIR()"><i class="bi bi-send me-1"></i>Send Request</button>
      </div>
    </div>
  </div>
</div>

<!-- Review modal (after student responds) -->
<div class="modal fade" id="reviewCIRModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title"><i class="bi bi-person-lines-fill me-2 text-rp-blue"></i>Review Student Response <span id="rcir-ref" class="text-muted"></span></h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body" id="rcir-body"></div>
      <div class="modal-footer" id="rcir-footer"></div>
    </div>
  </div>
</div>

<div class="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script><script src="../js/auth.js"></script><script src="../js/app.js"></script>
<script src="../js/mailer.js"></script><script src="../js/notifications.js"></script>
<script>
// Guard loaded asynchronously in DOMContentLoaded – see bottom of script
let cirPage = 1, selectedCIRStudent = null;
const CIR_PER_PAGE = 12;

const FIELD_LABELS = {
  firstName:'First Name', lastName:'Last Name', middleName:'Middle Name',
  dob:'Date of Birth', phone:'Phone', email:'Email', address:'Address',
  photo:'Profile Photo', emergencyName:'Emergency Contact Name', emergencyPhone:'Emergency Contact Phone',
};

document.addEventListener('DOMContentLoaded', () => {
  renderCIRStats();
  renderCIR();
  updateBadge('badge-info-reqs', Storage.getCardInfoRequests().filter(r => r.status === 'submitted').length);

  /* If arrived from card-requests with ?student=...&type=... pre-open the modal */
  const params = new URLSearchParams(location.search);
  const qs = params.get('student'), qt = params.get('type');
  if (qs) {
    setTimeout(() => {
      openSendModal();
      selectCIRStudent(qs);
      if (qt) { const sel = document.getElementById('cir-type'); if (sel) sel.value = qt; }
    }, 400);
  }
});

function renderCIRStats() {
  const all = Storage.getCardInfoRequests();
  const stats = [
    { label:'Total Sent',          value: all.length,                                     icon:'bi-send-fill',          cls:'stat-blue' },
    { label:'Pending Response',    value: all.filter(r=>r.status==='pending').length,      icon:'bi-hourglass-split',    cls:'stat-yellow' },
    { label:'Awaiting Review',     value: all.filter(r=>r.status==='submitted').length,    icon:'bi-inbox-fill',         cls:'stat-purple' },
    { label:'Ready to Generate',   value: all.filter(r=>r.status==='approved').length,     icon:'bi-check-circle-fill',  cls:'stat-green' },
  ];
  document.getElementById('cir-stats-row').innerHTML = stats.map(s=>`
    <div class="col-6 col-md-3"><div class="stat-card ${s.cls}">
      <div class="stat-icon"><i class="bi ${s.icon}"></i></div>
      <div class="stat-value">${s.value}</div>
      <div class="stat-label">${s.label}</div>
    </div></div>`).join('');
}

function renderCIR() {
  const q   = document.getElementById('cir-search').value.toLowerCase();
  const st  = document.getElementById('cir-filter-status').value;
  const tp  = document.getElementById('cir-filter-type').value;
  let all   = Storage.getCardInfoRequests();
  if (q)  all = all.filter(r => { const s=Storage.getStudent(r.studentId); return r.refNo.toLowerCase().includes(q)||(s&&s.fullName.toLowerCase().includes(q))||(s&&s.regNo.toLowerCase().includes(q)); });
  if (st) all = all.filter(r => r.status === st);
  if (tp) all = all.filter(r => r.type   === tp);

  const start = (cirPage-1)*CIR_PER_PAGE;
  const page  = all.slice(start, start+CIR_PER_PAGE);
  const tbody = document.getElementById('cir-tbody');

  if (!page.length) {
    tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state py-3"><div class="empty-icon"><i class="bi bi-person-lines-fill"></i></div><h5>No info requests found</h5><p>Send a request to a student to confirm their details before card generation.</p></div></td></tr>`;
    document.getElementById('cir-pagination').innerHTML = '';
    return;
  }

  const statusColors = { pending:'badge-pending', submitted:'badge-review', approved:'badge-approved', rejected:'badge-rejected', 'card-generated':'badge-completed' };
  const statusLabels = { pending:'Pending Response', submitted:'Submitted â€“ Review', approved:'Approved â€“ Generate', rejected:'Rejected', 'card-generated':'Card Generated' };

  tbody.innerHTML = page.map(r => {
    const s = Storage.getStudent(r.studentId);
    const initials = s ? getInitials(s.fullName) : '?';
    const statusBadgeStr = `<span class="badge-status ${statusColors[r.status]||'badge-inactive'}">${statusLabels[r.status]||r.status}</span>`;
    return `<tr>
      <td class="fw-600" style="font-size:var(--font-size-xxs);white-space:nowrap">${escHtml(r.refNo)}</td>
      <td>
        <div class="student-row-info">
          <div class="avatar avatar-sm" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-size:9px;font-weight:700">
            ${s?.photo ? `<img src="${s.photo}" style="width:100%;height:100%;object-fit:cover">` : initials}
          </div>
          <div class="d-flex align-items-baseline gap-2">
            <span class="student-name">${escHtml(s?.fullName||'Unknown')}</span>
            <span class="student-id">${s?.regNo||r.studentId}</span>
          </div>
        </div>
      </td>
      <td><span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size:var(--font-size-xxs)">${r.type==='replacement'?'Replacement':'New Card'}</span></td>
      <td style="font-size:var(--font-size-xs);max-width:200px"><div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${escHtml((r.message||'').slice(0,60))}â€¦</div></td>
      <td style="font-size:var(--font-size-xxs);white-space:nowrap;color:var(--text-muted)">${formatTimeAgo(r.sentAt)}</td>
      <td>${statusBadgeStr}</td>
      <td><div class="td-actions">
        <button class="btn-action btn-action-view" onclick="reviewCIR('${r.id}')" title="View details"><i class="bi bi-eye"></i></button>
        ${r.status==='submitted' ? `<button class="btn-action" style="background:var(--rp-green-light);color:var(--rp-green)" onclick="approveCIR('${r.id}')" title="Approve info"><i class="bi bi-check-lg"></i></button>
        <button class="btn-action btn-action-delete" onclick="rejectCIR('${r.id}')" title="Reject"><i class="bi bi-x-lg"></i></button>` : ''}
        ${r.status==='approved' ? `<a href="card-management.html?student=${r.studentId}" class="btn-action" style="background:var(--rp-blue-pale);color:var(--rp-blue)" title="Generate card now"><i class="bi bi-credit-card-fill"></i></a>` : ''}
        ${r.status==='pending' ? `<button class="btn-action" style="background:var(--rp-orange-light);color:var(--rp-orange)" onclick="resendCIR('${r.id}')" title="Resend reminder"><i class="bi bi-arrow-repeat"></i></button>` : ''}
      </div></td>
    </tr>`;
  }).join('');
  buildPagination('cir-pagination', all.length, CIR_PER_PAGE, cirPage, (p)=>{cirPage=p;renderCIR();});
}

/* â”€â”€ Send new request â”€â”€ */
function openSendModal() {
  selectedCIRStudent = null;
  document.getElementById('cir-student-search').value = '';
  document.getElementById('cir-student-results').style.display = 'none';
  document.getElementById('cir-student-selected').style.display = 'none';
  document.getElementById('cir-message').value = 'Please review and confirm your personal information before we generate your student ID card.';
  new bootstrap.Modal(document.getElementById('sendCIRModal')).show();
}

function searchCIRStudent() {
  const q = document.getElementById('cir-student-search').value.toLowerCase();
  const box = document.getElementById('cir-student-results');
  if (q.length < 2) { box.style.display = 'none'; return; }
  const results = Storage.getStudents().filter(s =>
    s.fullName.toLowerCase().includes(q) || s.regNo.toLowerCase().includes(q)
  ).slice(0, 8);
  if (!results.length) { box.innerHTML = '<div class="p-2 text-muted" style="font-size:var(--font-size-xs)">No students found</div>'; box.style.display = ''; return; }
  box.style.display = '';
  box.innerHTML = results.map(s => `
    <div class="student-search-result" style="padding:0.4rem 0.6rem;border-bottom:1px solid var(--border-light);cursor:pointer" onclick="selectCIRStudent('${s.id}')">
      <div class="d-flex align-items-center gap-2">
        <div class="avatar avatar-sm" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-size:9px;font-weight:700">
          ${s.photo ? `<img src="${s.photo}" style="width:100%;height:100%;object-fit:cover">` : getInitials(s.fullName)}
        </div>
        <div>
          <div style="font-size:var(--font-size-xs);font-weight:600">${escHtml(s.fullName)}</div>
          <div style="font-size:var(--font-size-xxs);color:var(--text-muted)">${s.regNo} Â· ${Storage.getDeptName(s.deptId).split(' ').slice(0,3).join(' ')}</div>
        </div>
      </div>
    </div>`).join('');
}

function selectCIRStudent(id) {
  selectedCIRStudent = Storage.getStudent(id);
  const box = document.getElementById('cir-student-results');
  box.style.display = 'none';
  document.getElementById('cir-student-search').value = selectedCIRStudent.fullName;
  const sel = document.getElementById('cir-student-selected');
  sel.style.display = '';
  sel.innerHTML = `<div class="d-flex align-items-center gap-2 p-2 rounded" style="background:var(--rp-blue-pale)">
    <i class="bi bi-check-circle-fill text-success"></i>
    <span style="font-size:var(--font-size-xs);font-weight:600">${escHtml(selectedCIRStudent.fullName)}</span>
    <span class="text-muted" style="font-size:var(--font-size-xxs)">${selectedCIRStudent.regNo}</span>
  </div>`;
}

function sendCIR() {
  if (!selectedCIRStudent) { Toast.warning('Select a student first.'); return; }
  const message = document.getElementById('cir-message').value.trim();
  const type    = document.getElementById('cir-type').value;
  if (!message) { Toast.warning('Please write a message for the student.'); return; }

  const fields = Array.from(document.querySelectorAll('#cir-fields-wrap input[type=checkbox]:checked')).map(cb => cb.value);

  const n    = Storage.getCardInfoRequests().length + 1;
  const req  = {
    id: Storage.newId('CIR'),
    refNo: 'CIR-' + new Date().getFullYear() + '-' + String(n).padStart(4,'0'),
    studentId:    selectedCIRStudent.id,
    regNo:        selectedCIRStudent.regNo,
    type,
    message,
    requiredFields: fields,
    status: 'pending',
    sentBy: Auth.getCurrentUser()?.id,
    sentAt: new Date().toISOString(),
    studentResponse: null,
    respondedAt: null,
    reviewedBy: null,
    reviewedAt: null,
    adminNote: '',
  };
  Storage.addCardInfoRequest(req);

  /* System notification â†’ student (triggers email via enhanced Notifications.send) */
  Notifications.send({
    title: `Action Required: Confirm Your Info for ${type === 'replacement' ? 'Replacement' : 'New'} ID Card`,
    message: `${message} Please visit the portal and go to "My Info Request" to review and submit your details. Reference: ${req.refNo}`,
    category: 'registration',
    targetType: 'student',
    targetId: selectedCIRStudent.id,
  });

  /* Additional direct email */
  Mailer.email({
    student: selectedCIRStudent,
    subject: `RP Huye SmartCard â€“ Confirm Your Info (Ref: ${req.refNo})`,
    greeting: `Hello ${selectedCIRStudent.firstName},`,
    lines: [
      message,
      `This is for your ${type === 'replacement' ? 'replacement' : 'new'} ID card (Ref: ${req.refNo}).`,
      'Please log in to the Student Portal â†’ "My Info Request" and confirm or update the following fields:',
      fields.map(f => 'â€¢ ' + (FIELD_LABELS[f] || f)).join('\n'),
      'Once you submit, the administration will review and generate your card.',
    ],
    relatedTo: req.id,
  });

  Storage.addLog({ id:'LOG'+Date.now(), adminId:Auth.getCurrentUser()?.id, adminName:Auth.getCurrentUser()?.name, action:'Card Info Request Sent', target:`${selectedCIRStudent.fullName} (${selectedCIRStudent.regNo}) â€“ ${req.refNo}`, category:'card', createdAt:new Date().toISOString() });
  bootstrap.Modal.getInstance(document.getElementById('sendCIRModal'))?.hide();
  Toast.success('Info request sent!', `${selectedCIRStudent.firstName} has been notified by system and email.`);
  renderCIRStats(); renderCIR();
  updateBadge('badge-info-reqs', Storage.getCardInfoRequests().filter(r => r.status === 'submitted').length);
}

function resendCIR(id) {
  const r = Storage.getCardInfoRequest(id);
  const s = Storage.getStudent(r?.studentId);
  if (!r || !s) return;
  Notifications.send({ title:'Reminder: Please Complete Your Card Info Request', message:`We haven't received your response for ${r.refNo} yet. Please log in and complete the form.`, category:'registration', targetType:'student', targetId:s.id });
  Toast.info('Reminder sent', s.firstName + ' has been notified again.');
}

/* â”€â”€ Review student response â”€â”€ */
function reviewCIR(id) {
  const r = Storage.getCardInfoRequest(id);
  const s = Storage.getStudent(r?.studentId);
  if (!r) return;

  document.getElementById('rcir-ref').textContent = 'â€“ ' + r.refNo;

  const resp = r.studentResponse || {};
  const fieldRows = (r.requiredFields || []).map(f => {
    const current = s ? String(s[f] || 'â€”') : 'â€”';
    const updated = resp[f] || null;
    return `<tr>
      <td style="font-size:var(--font-size-xs);font-weight:600">${FIELD_LABELS[f]||f}</td>
      <td style="font-size:var(--font-size-xs)">${escHtml(current)}</td>
      <td style="font-size:var(--font-size-xs);font-weight:600;color:${updated&&updated!==current?'var(--rp-green)':'var(--text-muted)'}">${escHtml(updated||'(no change)')}</td>
    </tr>`;
  }).join('');

  document.getElementById('rcir-body').innerHTML = `
    <div class="row g-3">
      <div class="col-md-4">
        <div class="section-header-blue"><i class="bi bi-person me-2"></i>Student</div>
        <div class="d-flex align-items-center gap-2 mb-2">
          <div class="avatar" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-weight:700">${s?.photo?`<img src="${s.photo}" style="width:100%;height:100%;object-fit:cover">`:getInitials(s?.fullName||'?')}</div>
          <div><div class="fw-600">${escHtml(s?.fullName||'Unknown')}</div><div class="text-muted" style="font-size:var(--font-size-xxs)">${s?.regNo||r.studentId}</div></div>
        </div>
        <div class="detail-row"><div class="detail-label">Request Type</div><div class="detail-value">${r.type==='replacement'?'Replacement':'New Card'}</div></div>
        <div class="detail-row"><div class="detail-label">Sent</div><div class="detail-value">${formatDateTime(r.sentAt)}</div></div>
        <div class="detail-row"><div class="detail-label">Status</div><div class="detail-value">${r.status}</div></div>
        ${r.respondedAt ? `<div class="detail-row"><div class="detail-label">Responded</div><div class="detail-value">${formatDateTime(r.respondedAt)}</div></div>` : ''}
        <div class="mt-3"><div class="detail-label mb-1">Admin message</div><div class="bg-light rounded p-2" style="font-size:var(--font-size-xs)">${escHtml(r.message)}</div></div>
        ${r.studentResponse?.note ? `<div class="mt-2"><div class="detail-label mb-1">Student note</div><div class="bg-light rounded p-2" style="font-size:var(--font-size-xs)">${escHtml(r.studentResponse.note)}</div></div>` : ''}
      </div>
      <div class="col-md-8">
        <div class="section-header-teal"><i class="bi bi-arrow-left-right me-2"></i>Field Comparison (Current â†’ Submitted)</div>
        ${r.status === 'pending' ? '<div class="alert alert-warning" style="font-size:var(--font-size-xs)"><i class="bi bi-hourglass-split me-2"></i>Waiting for student to respond.</div>' : ''}
        ${resp && r.status !== 'pending' ? `
        ${resp.photo ? `
        <div class="row g-2 mb-3">
          <div class="col-6 text-center"><div class="text-muted mb-1" style="font-size:var(--font-size-xxs)">Current Photo</div><div class="mx-auto rounded" style="width:80px;height:95px;overflow:hidden;border:1px solid var(--border-color)">${s?.photo?`<img src="${s.photo}" style="width:100%;height:100%;object-fit:cover">`:'<div class="d-flex align-items-center justify-content-center h-100 text-muted" style="font-size:var(--font-size-xxs)">None</div>'}</div></div>
          <div class="col-6 text-center"><div class="mb-1" style="font-size:var(--font-size-xxs);color:var(--status-pending)">New Photo</div><div class="mx-auto rounded" style="width:80px;height:95px;overflow:hidden;border:2px solid var(--status-pending)"><img src="${resp.photo}" style="width:100%;height:100%;object-fit:cover"></div></div>
        </div>` : ''}
        ${fieldRows ? `<div class="table-responsive"><table class="rp-table"><thead><tr><th>Field</th><th>Current</th><th>Submitted</th></tr></thead><tbody>${fieldRows}</tbody></table></div>` : ''}
        ` : ''}
      </div>
    </div>`;

  document.getElementById('rcir-footer').innerHTML = r.status === 'submitted' ? `
    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
    <button class="btn btn-danger btn-sm" onclick="rejectCIR('${r.id}')"><i class="bi bi-x-circle me-1"></i>Reject</button>
    <button class="btn btn-sm text-white" style="background:var(--rp-green)" onclick="approveCIR('${r.id}')"><i class="bi bi-check-circle me-1"></i>Approve & Apply</button>` :
    r.status === 'approved' ? `
    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
    <a href="card-management.html?student=${r.studentId}" class="btn btn-sm text-white" style="background:var(--rp-blue)"><i class="bi bi-credit-card-fill me-1"></i>Generate Card Now</a>` :
    `<button class="btn btn-light" data-bs-dismiss="modal">Close</button>`;

  new bootstrap.Modal(document.getElementById('reviewCIRModal')).show();
}

async function approveCIR(id) {
  const r = Storage.getCardInfoRequest(id);
  const s = Storage.getStudent(r?.studentId);
  if (!r || !s) return;
  const ok = await Confirm.show({ title:'Approve & Apply', message:`Apply ${s.fullName}'s submitted information and mark as ready for card generation?`, confirmText:'Approve', type:'success' });
  if (!ok) return;

  /* Apply changes to student record */
  const resp = r.studentResponse || {};
  const changes = {};
  (r.requiredFields || []).forEach(f => { if (resp[f] && f !== 'photo') changes[f] = resp[f]; });
  if (Object.keys(changes).length) {
    const updated = { ...s, ...changes };
    if (updated.firstName || updated.lastName) updated.fullName = `${updated.firstName} ${updated.middleName?updated.middleName+' ':''}${updated.lastName}`.trim();
    if (resp.photo) updated.photo = resp.photo;
    updated.updatedAt = new Date().toISOString();
    Storage.updateStudent(updated);
  }

  r.status = 'approved';
  r.reviewedBy = Auth.getCurrentUser()?.id;
  r.reviewedAt = new Date().toISOString();
  Storage.updateCardInfoRequest(r);

  Notifications.send({ title:`Info Confirmed â€“ Card Ready to Generate (${r.refNo})`, message:'Your information has been verified. The admin will now generate your student ID card.', category:'card-ready', targetType:'student', targetId:s.id });
  Storage.addLog({ id:'LOG'+Date.now(), adminId:Auth.getCurrentUser()?.id, adminName:Auth.getCurrentUser()?.name, action:'Card Info Approved', target:`${s.fullName} â€“ ${r.refNo}`, category:'card', createdAt:new Date().toISOString() });

  bootstrap.Modal.getInstance(document.getElementById('reviewCIRModal'))?.hide();
  Toast.success('Approved!', 'Info applied. You can now generate the card.');
  renderCIRStats(); renderCIR();
  updateBadge('badge-info-reqs', Storage.getCardInfoRequests().filter(x => x.status === 'submitted').length);
}

async function rejectCIR(id) {
  const r = Storage.getCardInfoRequest(id);
  const s = Storage.getStudent(r?.studentId);
  if (!r) return;
  const ok = await Confirm.show({ title:'Reject Request', message:'Reject this info submission? The student will be notified and may need to resubmit.', confirmText:'Reject', type:'danger' });
  if (!ok) return;
  r.status = 'rejected';
  r.reviewedBy = Auth.getCurrentUser()?.id;
  r.reviewedAt = new Date().toISOString();
  Storage.updateCardInfoRequest(r);
  Notifications.send({ title:`Info Request Rejected (${r.refNo})`, message:'Your submitted information was rejected. Please contact the Student Affairs office for more details.', category:'request-update', targetType:'student', targetId:r.studentId });
  bootstrap.Modal.getInstance(document.getElementById('reviewCIRModal'))?.hide();
  Toast.info('Rejected.', 'The student has been notified.');
  renderCIRStats(); renderCIR();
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
