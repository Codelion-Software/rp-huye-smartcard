<?php
// Server-side session guard – redirects if not logged in
session_name('rp_sc_session');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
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
let selectedCIRStudent = null, _cirs = [], cirPage = 1, _found = [];
const FIELD_LABELS = {firstName:'First Name',lastName:'Last Name',middleName:'Middle Name',dob:'Date of Birth',phone:'Phone',email:'Email',address:'Address',photo:'Profile Photo',emergencyName:'Emergency Contact Name',emergencyPhone:'Emergency Contact Phone'};

document.addEventListener('DOMContentLoaded', async () => {
  if (!await guardAdmin('send-info-request')) return;
  await renderCIR();
  const p = new URLSearchParams(location.search);
  if (p.get('student')) await run(async () => {
    openSendModal(); setCIRStudent((await API.students.get(p.get('student'))).data);
    if (p.get('type')) $id('cir-type').value = p.get('type');
  });
});

async function renderCIR() {
  await run(async () => {
    const all = await allRows(x => API.cir.list(x));
    statCards('cir-stats-row', [['Total Sent', all.length, 'bi-send-fill', 'stat-blue'],
      ['Pending Response', count(all, 'pending'), 'bi-hourglass-split', 'stat-yellow'],
      ['Awaiting Review', count(all, 'submitted'), 'bi-inbox-fill', 'stat-purple'],
      ['Ready to Generate', count(all, 'approved'), 'bi-check-circle-fill', 'stat-green']]);
    const q = $id('cir-search').value.toLowerCase(), st = $id('cir-filter-status').value, tp = $id('cir-filter-type').value;
    _cirs = all.filter(r => (!st || r.status === st) && (!tp || r.type === tp) && (!q || `${r.studentName} ${r.regNo} ${r.refNo}`.toLowerCase().includes(q)));
    const page = _cirs.slice((cirPage - 1) * 12, cirPage * 12);
    $id('cir-tbody').innerHTML = page.length ? page.map(r => `<tr><td class="fw-600">${escHtml(r.refNo)}</td>
      <td><div class="student-name">${escHtml(r.studentName)}</div><div class="student-id">${escHtml(r.regNo)}</div></td>
      <td>${r.type === 'replacement' ? 'Replacement' : 'New Card'}</td><td>${escHtml(r.message.slice(0, 60))}</td>
      <td>${formatTimeAgo(r.sentAt)}</td><td>${statusBadge(r.status)}</td>
      <td><div class="td-actions"><button class="btn-action btn-action-view" onclick="reviewCIR(${r.id})" title="View"><i class="bi bi-eye"></i></button>
      ${r.status === 'approved' ? `<a class="btn-action btn-action-edit" href="card-management.php?student=${r.studentId}" title="Generate card"><i class="bi bi-credit-card-fill"></i></a>` : ''}</div></td></tr>`).join('')
      : emptyRow(7, 'No info requests found');
    buildPagination('cir-pagination', _cirs.length, 12, cirPage, p => { cirPage = p; renderCIR(); });
    initTopbarUserMenu();
  });
}
function openSendModal() {
  selectedCIRStudent = null;
  $id('cir-student-search').value = '';
  $id('cir-student-results').style.display = $id('cir-student-selected').style.display = 'none';
  $id('cir-message').value = 'Please review and confirm your personal information before we generate your student ID card.';
  modal('sendCIRModal').show();
}
async function searchCIRStudent() {
  const q = $id('cir-student-search').value.trim(), box = $id('cir-student-results');
  if (q.length < 2) { box.style.display = 'none'; return; }
  await run(async () => {
    _found = (await API.students.list({search: q, perPage: 8})).data || [];
    box.style.display = '';
    box.innerHTML = _found.length ? _found.map((s, i) => `<div class="p-2 border-bottom" style="cursor:pointer" onclick="setCIRStudent(_found[${i}])"><strong>${escHtml(s.fullName)}</strong> <small class="text-muted">${escHtml(s.regNo)}</small></div>`).join('') : '<div class="p-2 text-muted">No students found</div>';
  });
}
function setCIRStudent(s) {
  selectedCIRStudent = s;
  $id('cir-student-results').style.display = 'none';
  $id('cir-student-search').value = s.fullName;
  const el = $id('cir-student-selected'); el.style.display = '';
  el.innerHTML = `<i class="bi bi-check-circle-fill text-success me-1"></i><strong>${escHtml(s.fullName)}</strong> <small>${escHtml(s.regNo)}</small>`;
}
async function sendCIR() {
  if (!selectedCIRStudent) { Toast.warning('Select a student first.'); return; }
  const message = $id('cir-message').value.trim();
  if (!message) { Toast.warning('Please write a message.'); return; }
  const requiredFields = [...document.querySelectorAll('#cir-fields-wrap input:checked')].map(c => c.value);
  await run(async () => {
    await API.cir.send({studentId: selectedCIRStudent.id, requestType: $id('cir-type').value, message, requiredFields});
    modal('sendCIRModal').hide(); Toast.success('Info request sent.'); await renderCIR();
  });
}
function reviewCIR(id) {
  const r = _cirs.find(x => x.id === id); if (!r) return;
  $id('rcir-ref').textContent = '– ' + r.refNo;
  run(async () => {
    const full = (await API.cir.get(id)).data, s = full.student, sent = full.linkedUpdateRequest;
    const rows = (r.response || []).map(f => `<tr><td>${escHtml(FIELD_LABELS[f.field_name] || f.field_name)}</td><td>${escHtml(s[f.field_name] || '—')}</td><td class="fw-600">${escHtml(f.field_value || '—')}</td></tr>`).join('');
    $id('rcir-body').innerHTML = `${detail('Student', s.fullName + ' (' + s.regNo + ')')}${detail('Status', r.status)}${detail('Your message', r.message)}${detail('Student note', r.studentNote)}
      ${sent?.photo ? `<div class="my-2">New photo:<br><img src="${escHtml(sent.photo)}" style="max-width:130px;border-radius:8px"></div>` : ''}
      ${r.status === 'pending' ? '<div class="alert alert-warning mt-2">Waiting for the student to respond.</div>' : rows ? `<table class="rp-table mt-2"><thead><tr><th>Field</th><th>On record</th><th>Submitted</th></tr></thead><tbody>${rows}</tbody></table>` : ''}`;
    $id('rcir-footer').innerHTML = `<button class="btn btn-light" data-bs-dismiss="modal">Close</button>` + (r.status === 'submitted'
      ? `<button class="btn btn-danger" onclick="decideCIR(${id},'rejected')">Reject</button><button class="btn btn-success" onclick="decideCIR(${id},'approved')">Approve</button>` : '');
    modal('reviewCIRModal').show();
  });
}
async function decideCIR(id, decision) {
  await run(async () => {
    await API.cir.review(id, {decision, adminResponse: decision === 'approved' ? 'Information approved.' : 'Information rejected.'});
    modal('reviewCIRModal').hide(); Toast.success('Response ' + decision + '.'); await renderCIR();
  });
}
</script>
</body>
</html>
