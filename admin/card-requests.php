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
let reqPage = 1, _reqs = [];
const typeLabels = {'first-time':'First Card','lost':'Lost Card','damaged':'Damaged','correction':'Correction','expired':'Expired'};

document.addEventListener('DOMContentLoaded', async () => {
  if (await guardAdmin('view-requests')) await loadRequests();
});

async function loadRequests() {
  const p = new URLSearchParams({page: reqPage, perPage: 10});
  const q = $id('search-reqs').value.trim(), t = $id('filter-req-type').value, s = $id('filter-req-status').value;
  if (q) p.set('search', q); if (t) p.set('type', t); if (s) p.set('status', s);
  await run(async () => {
    const r = await API.requests.list(p.toString()); _reqs = r.data || [];
    renderReqs(r.meta || {});
    const all = await allRows(x => API.requests.list(x));
    statCards('req-stats-row', [['Total Requests', all.length, 'bi-inbox-fill', 'stat-blue'],
      ['Pending', count(all, 'pending'), 'bi-clock-fill', 'stat-yellow'],
      ['Approved', count(all, 'approved'), 'bi-check-circle-fill', 'stat-green'],
      ['Rejected', count(all, 'rejected'), 'bi-x-circle-fill', 'stat-red']]);
    initTopbarUserMenu();
  });
}
function applyReqFilters() { reqPage = 1; loadRequests(); }

function renderReqs(meta) {
  const body = $id('requests-tbody');
  if (!_reqs.length) { body.innerHTML = emptyRow(7, 'No requests found'); $id('requests-pagination').innerHTML = ''; return; }
  body.innerHTML = _reqs.map(r => `<tr>
    <td><span class="fw-600 text-rp-blue">${escHtml(r.refNo)}</span></td>
    <td><div class="student-name">${escHtml(r.studentName)}</div><div class="student-id">${escHtml(r.regNo)}</div></td>
    <td>${escHtml(typeLabels[r.type] || r.type)}</td>
    <td>${escHtml((r.reason || '').slice(0, 60))}</td>
    <td>${formatTimeAgo(r.submittedAt)}</td>
    <td>${statusBadge(r.status)}</td>
    <td class="no-export"><div class="td-actions">
      <button class="btn-action btn-action-view" onclick="viewRequest(${r.id})" title="View"><i class="bi bi-eye"></i></button>
      ${['pending','review'].includes(r.status) ? `<button class="btn-action btn-action-edit" onclick="setStatus(${r.id},'approved','Request approved.')" title="Approve"><i class="bi bi-check-lg"></i></button>
      <button class="btn-action btn-action-delete" onclick="quickReject(${r.id})" title="Reject"><i class="bi bi-x-lg"></i></button>` : ''}
    </div></td></tr>`).join('');
  buildPagination('requests-pagination', meta.total || _reqs.length, 10, reqPage, p => { reqPage = p; loadRequests(); });
}

async function viewRequest(id) {
  await run(async () => {
    const { request: q, student: s } = (await API.requests.get(id)).data;
    const open = ['pending','review'].includes(q.status);
    $id('req-modal-body').innerHTML = `<div class="d-flex justify-content-between mb-2"><strong>${escHtml(q.refNo)}</strong>${statusBadge(q.status)}</div>
      ${detail('Student', s.fullName + ' (' + s.regNo + ')')}${detail('Department', s.deptName)}${detail('Programme', s.progName)}
      ${detail('Type', typeLabels[q.type] || q.type)}${detail('Reason', q.reason)}${detail('Description', q.description)}
      ${detail('Submitted', formatDateTime(q.submittedAt))}${detail('Admin response', q.adminResponse)}
      ${open ? '<textarea class="form-control mt-3" id="admin-response-text" rows="3" placeholder="Response to the student (required to reject)"></textarea>' : ''}`;
    $id('req-modal-footer').innerHTML = `<button class="btn btn-light" data-bs-dismiss="modal">Close</button>` +
      (open ? `<button class="btn btn-danger" onclick="setStatus(${q.id},'rejected')">Reject</button>
        ${q.status === 'pending' ? `<button class="btn btn-warning" onclick="setStatus(${q.id},'review')">Send to Review</button>` : ''}
        <button class="btn btn-success" onclick="setStatus(${q.id},'approved')">Approve</button>` : '') +
      (['approved','processing'].includes(q.status) ? `<a class="btn btn-primary" href="card-management.php?student=${q.studentId}">Generate Card</a>` : '');
    modal('reqModal').show();
  });
}
async function setStatus(id, status, note) {
  const response = note || $id('admin-response-text')?.value.trim() || '';
  if (status === 'rejected' && !response) { Toast.warning('Please write the reason for rejecting.'); return; }
  await run(async () => {
    await API.requests.changeStatus(id, {status, adminResponse: response});
    modal('reqModal').hide();
    Toast.success('Request ' + status + '.');
    await loadRequests();
  });
}
async function quickReject(id) {
  if (await Confirm.show({title:'Reject Request', message:'Reject this card request?', confirmText:'Reject', type:'danger'}))
    setStatus(id, 'rejected', 'Request rejected by administration.');
}
</script>
</body>
</html>
