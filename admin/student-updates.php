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
  <title>Update Approvals – RP Huye SmartCard</title>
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
      <div class="nav-section-label">ID Cards</div><div class="nav-item-wrapper"><a href="card-management.php" class="nav-link-rp"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div><div class="nav-item-wrapper"><a href="bulk-generation.php" class="nav-link-rp"><i class="nav-icon bi bi-stack"></i><span class="nav-label">Bulk Generation</span></a></div><div class="nav-item-wrapper"><a href="card-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs">0</span></a></div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp active"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="qr-verification.php" class="nav-link-rp"><i class="nav-icon bi bi-qr-code-scan"></i><span class="nav-label">QR Verification</span></a></div>
      <div class="nav-section-label">Management</div><div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div><div class="nav-item-wrapper"><a href="reports.php" class="nav-link-rp"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div><div class="nav-item-wrapper"><a href="activity-logs.php" class="nav-link-rp"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div><div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer"><div class="sidebar-user"><div class="user-avatar" id="sidebar-avatar">SA</div><div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Admin</div></div></div></div>
  </nav>

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb"><a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span><span class="tb-current">Update Approvals</span></div>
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
        <div class="page-title-block"><h4><i class="bi bi-person-check-fill me-2 text-rp-blue"></i>Student Update Approvals</h4><p>Review and approve student information &amp; photo update requests</p></div>
        <div class="d-flex gap-2">
          <select class="form-select form-select-sm" id="filter-status" onchange="renderUpdates()" style="width:auto">
            <option value="">All Statuses</option><option value="pending">Pending</option><option value="approved">Approved</option><option value="rejected">Rejected</option>
          </select>
        </div>
      </div>

      <!-- Pending summary -->
      <div class="row g-3 mb-3" id="upd-stats"></div>

      <div class="table-card">
        <div class="table-card-header">
          <h6><i class="bi bi-arrow-repeat me-2"></i>Update Requests</h6>
          <div class="table-actions">
            <div class="search-box"><i class="bi bi-search search-icon"></i><input type="text" class="form-control" id="search-updates" placeholder="Search name / reg no…" oninput="renderUpdates()"></div>
          </div>
        </div>
        <div class="table-responsive">
          <table class="rp-table">
            <thead><tr><th>Ref</th><th>Student</th><th>Requested Changes</th><th>Photo</th><th>Reason</th><th>Submitted</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="updates-tbody"></tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</div>

<!-- Review / Approve Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title"><i class="bi bi-person-check-fill me-2 text-rp-blue"></i>Review Update Request <span id="rv-ref" class="text-muted"></span></h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body" id="rv-body"></div>
      <div class="modal-footer" id="rv-footer"></div>
    </div>
  </div>
</div>

<!-- Reject reason modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title"><i class="bi bi-x-circle me-2 text-rp-red"></i>Reject Update Request</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Rejection Reason <span class="text-danger">*</span></label><textarea class="form-control" id="reject-reason" rows="3" placeholder="Explain why this request is rejected…"></textarea></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger" onclick="confirmReject()"><i class="bi bi-x-circle me-1"></i>Reject Request</button>
      </div>
    </div>
  </div>
</div>

<div class="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script><script src="../js/auth.js"></script><script src="../js/app.js"></script><script src="../js/notifications.js"></script>
<script src="../js/mailer.js"></script>
<script>
const FIELD_LABELS = {phone:'Phone',email:'Email',address:'Address',emergencyName:'Emergency Name',emergencyPhone:'Emergency Phone',firstName:'First Name',middleName:'Middle Name',lastName:'Last Name',gender:'Gender',dob:'Date of Birth'};
let _updates = [], rejectId = null;

document.addEventListener('DOMContentLoaded', async () => {
  if (await guardAdmin('approve-updates')) await renderUpdates();
});

async function renderUpdates() {
  await run(async () => {
    const all = await allRows(x => API.updateRequests.list(x));
    statCards('upd-stats', [['Pending Review', count(all, 'pending'), 'bi-hourglass-split', 'stat-yellow'],
      ['Approved', count(all, 'approved'), 'bi-check-circle-fill', 'stat-green'],
      ['Rejected', count(all, 'rejected'), 'bi-x-circle-fill', 'stat-red'],
      ['Total', all.length, 'bi-arrow-repeat', 'stat-blue']]);
    const q = $id('search-updates').value.toLowerCase(), st = $id('filter-status').value;
    _updates = all.filter(u => (!st || u.status === st) && (!q || `${u.studentName} ${u.regNo} ${u.refNo}`.toLowerCase().includes(q)));
    $id('updates-tbody').innerHTML = _updates.length ? _updates.map(u => {
      const keys = Object.keys(u.changes || {});
      return `<tr><td class="fw-600">${escHtml(u.refNo)}</td>
        <td><div class="student-name">${escHtml(u.studentName)}</div><div class="student-id">${escHtml(u.regNo)}</div></td>
        <td>${escHtml(keys.map(k => FIELD_LABELS[k] || k).join(', ') || '—')}</td>
        <td>${u.photo ? 'Yes' : '—'}</td><td>${escHtml((u.reason || '').slice(0, 60))}</td>
        <td>${formatDateTime(u.submittedAt)}</td><td>${statusBadge(u.status)}</td>
        <td><div class="td-actions"><button class="btn-action btn-action-view" onclick="reviewUpdate(${u.id})" title="Review"><i class="bi bi-eye"></i></button>
        ${u.status === 'pending' ? `<button class="btn-action btn-action-edit" onclick="approveUpdate(${u.id})" title="Approve"><i class="bi bi-check-circle"></i></button>
        <button class="btn-action btn-action-delete" onclick="openReject(${u.id})" title="Reject"><i class="bi bi-x-circle"></i></button>` : ''}</div></td></tr>`;
    }).join('') : emptyRow(8, 'No update requests found');
    initTopbarUserMenu();
  });
}

function reviewUpdate(id) {
  const u = _updates.find(x => x.id === id); if (!u) return;
  $id('rv-ref').textContent = '– ' + u.refNo;
  const rows = Object.entries(u.changes || {}).map(([k, v]) => `<tr><td>${escHtml(FIELD_LABELS[k] || k)}</td><td>${escHtml(v.old || '—')}</td><td class="fw-600 text-success">${escHtml(v.new || '—')}</td></tr>`).join('');
  $id('rv-body').innerHTML = `${detail('Student', u.studentName + ' (' + u.regNo + ')')}${detail('Reason', u.reason)}${detail('Admin response', u.adminResponse)}
    ${u.photo ? `<div class="my-2">New photo:<br><img src="${escHtml(u.photo)}" style="max-width:130px;border-radius:8px"></div>` : ''}
    ${rows ? `<table class="rp-table mt-2"><thead><tr><th>Field</th><th>Current</th><th>Requested</th></tr></thead><tbody>${rows}</tbody></table>` : '<p class="text-muted">No field changes.</p>'}`;
  $id('rv-footer').innerHTML = `<button class="btn btn-light" data-bs-dismiss="modal">Close</button>` + (u.status === 'pending'
    ? `<button class="btn btn-danger" onclick="openReject(${u.id})">Reject</button><button class="btn btn-success" onclick="approveUpdate(${u.id})">Approve &amp; Apply</button>` : '');
  modal('reviewModal').show();
}
async function approveUpdate(id) {
  if (!await Confirm.show({title:'Approve Update', message:"Apply these changes to the student's record?", confirmText:'Approve & Apply', type:'success'})) return;
  await run(async () => {
    await API.updateRequests.review(id, {decision:'approved', adminResponse:'Changes approved and applied.'});
    modal('reviewModal').hide(); Toast.success('Update approved and applied.'); await renderUpdates();
  });
}
function openReject(id) { rejectId = id; $id('reject-reason').value = ''; modal('reviewModal').hide(); modal('rejectModal').show(); }
async function confirmReject() {
  const reason = $id('reject-reason').value.trim();
  if (!reason) { Toast.warning('Reason required.'); return; }
  await run(async () => {
    await API.updateRequests.review(rejectId, {decision:'rejected', adminResponse: reason});
    modal('rejectModal').hide(); Toast.success('Request rejected.'); await renderUpdates();
  });
}
</script>
</body>
</html>
