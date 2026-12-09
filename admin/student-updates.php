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
// Guard loaded asynchronously in DOMContentLoaded – see bottom of script

const FIELD_LABELS = {
  phone: 'Phone Number', email: 'Email', address: 'Address',
  emergencyName: 'Emergency Contact Name', emergencyPhone: 'Emergency Contact Phone',
  firstName: 'First Name', middleName: 'Middle Name', lastName: 'Last Name',
  nationality: 'Nationality', gender: 'Gender', dob: 'Date of Birth',
};
let reviewId = null, rejectId = null;

document.addEventListener('DOMContentLoaded', () => {
  renderStats();
  renderUpdates();
});

function renderStats() {
  const all = Storage.getStudentUpdates();
  const pending  = all.filter(u => u.status === 'pending').length;
  const approved = all.filter(u => u.status === 'approved').length;
  const rejected = all.filter(u => u.status === 'rejected').length;
  const stats = [
    { label: 'Pending Review', value: pending,  icon: 'bi-hourglass-split',   cls: 'stat-yellow' },
    { label: 'Approved',        value: approved, icon: 'bi-check-circle-fill', cls: 'stat-green'  },
    { label: 'Rejected',        value: rejected, icon: 'bi-x-circle-fill',     cls: 'stat-red'    },
    { label: 'Total Requests', value: all.length, icon: 'bi-arrow-repeat',      cls: 'stat-blue'   },
  ];
  document.getElementById('upd-stats').innerHTML = stats.map(s => `
    <div class="col-6 col-md-3">
      <div class="stat-card ${s.cls}">
        <div class="stat-icon"><i class="bi ${s.icon}"></i></div>
        <div class="stat-value">${s.value}</div>
        <div class="stat-label">${s.label}</div>
      </div>
    </div>`).join('');
}

function renderUpdates() {
  const q = document.getElementById('search-updates').value.toLowerCase();
  const status = document.getElementById('filter-status').value;
  let updates = Storage.getStudentUpdates().slice().sort((a, b) => new Date(b.submittedAt) - new Date(a.submittedAt));
  updates = updates.filter(u => {
    const s = Storage.getStudent(u.studentId);
    const hay = `${s?.fullName || ''} ${u.regNo} ${u.refNo}`.toLowerCase();
    return (!q || hay.includes(q)) && (!status || u.status === status);
  });

  const tbody = document.getElementById('updates-tbody');
  if (!updates.length) {
    tbody.innerHTML = `<tr><td colspan="8"><div class="empty-state py-3"><div class="empty-icon"><i class="bi bi-person-check"></i></div><h5>No update requests found</h5><p class="text-muted" style="font-size: var(--font-size-sm)">Students can request information and photo changes from their portal profile.</p></div></td></tr>`;
    return;
  }

  tbody.innerHTML = updates.map(u => {
    const s = Storage.getStudent(u.studentId);
    const nChanges = Object.keys(u.changes || {}).length + (u.photo ? 1 : 0);
    const changeList = Object.entries(u.changes || {}).slice(0, 3).map(([k]) => FIELD_LABELS[k] || k).join(', ');
    return `
    <tr>
      <td class="fw-600" style="white-space:nowrap">${escHtml(u.refNo)}</td>
      <td>
        <div class="d-flex align-items-center gap-2">
          <div class="avatar avatar-sm" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-weight:700">${s?.photo ? `<img src="${s.photo}" style="width:100%;height:100%;object-fit:cover">` : getInitials(s?.fullName || '?')}</div>
          <div><div class="fw-600">${escHtml(s?.fullName || 'Unknown')}</div><div class="text-muted" style="font-size: var(--font-size-xxs)">${escHtml(u.regNo)}</div></div>
        </div>
      </td>
      <td><span class="badge bg-primary bg-opacity-10 text-primary">${nChanges} field(s)</span><div style="font-size: var(--font-size-xxs);color:var(--text-muted)">${escHtml(changeList)}${u.photo ? (changeList ? ', ' : '') + 'New Photo' : ''}</div></td>
      <td>${u.photo ? '<span class="badge-status badge-pending">Yes</span>' : '<span class="text-muted">—</span>'}</td>
      <td style="font-size: var(--font-size-xs);max-width:200px">${escHtml((u.reason || '—').slice(0, 60))}${(u.reason||'').length > 60 ? '…' : ''}</td>
      <td style="font-size: var(--font-size-xs);white-space:nowrap;color:var(--text-muted)">${formatDateTime(u.submittedAt)}</td>
      <td>${statusBadge(u.status === 'approved' ? 'approved' : u.status === 'rejected' ? 'rejected' : 'pending')}</td>
      <td><div class="td-actions">
        <button class="btn-action btn-action-view" onclick="reviewUpdate('${u.id}')" title="Review"><i class="bi bi-eye"></i></button>
        ${u.status === 'pending' ? `
        <button class="btn-action btn-action-edit" onclick="approveUpdate('${u.id}')" title="Approve & apply"><i class="bi bi-check-circle"></i></button>
        <button class="btn-action btn-action-delete" onclick="openReject('${u.id}')" title="Reject"><i class="bi bi-x-circle"></i></button>` : ''}
      </div></td>
    </tr>`;
  }).join('');
}

/* ── Review modal: full before/after diff ── */
function reviewUpdate(id) {
  const u = Storage.getStudentUpdate(id);
  const s = Storage.getStudent(u.studentId);
  if (!u || !s) return;
  reviewId = id;

  const rows = Object.entries(u.changes || {}).map(([k, v]) => `
    <tr>
      <td style="font-size: var(--font-size-xs)">${FIELD_LABELS[k] || k}</td>
      <td style="font-size: var(--font-size-xs);color:var(--text-muted)">${escHtml(String(s[k] ?? '—'))}</td>
      <td style="font-size: var(--font-size-xs);font-weight:600;color:var(--rp-green)">${escHtml(String(v))}</td>
    </tr>`).join('');

  document.getElementById('rv-ref').textContent = `– ${u.refNo}`;
  document.getElementById('rv-body').innerHTML = `
    <div class="row g-3">
      <div class="col-md-5">
        <div class="section-header-blue"><i class="bi bi-person me-2"></i>Student</div>
        <div class="d-flex align-items-center gap-2 mb-2">
          <div class="avatar" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-weight:700">${s.photo ? `<img src="${s.photo}" style="width:100%;height:100%;object-fit:cover">` : getInitials(s.fullName)}</div>
          <div>
            <div class="fw-600">${escHtml(s.fullName)}</div>
            <div class="text-muted" style="font-size: var(--font-size-xxs)">${escHtml(s.regNo)} · ${escHtml(Storage.getDeptName(s.deptId))}</div>
          </div>
        </div>
        <div class="detail-row"><div class="detail-label">Request Ref</div><div class="detail-value">${escHtml(u.refNo)}</div></div>
        <div class="detail-row"><div class="detail-label">Submitted</div><div class="detail-value">${formatDateTime(u.submittedAt)}</div></div>
        <div class="detail-row"><div class="detail-label">Status</div><div class="detail-value">${statusBadge(u.status === 'approved' ? 'approved' : u.status === 'rejected' ? 'rejected' : 'pending')}</div></div>
        <div class="mt-3">
          <div class="detail-label mb-1">Reason given by student</div>
          <div class="bg-light rounded p-2" style="font-size: var(--font-size-xs)">${escHtml(u.reason || '—')}</div>
        </div>
      </div>
      <div class="col-md-7">
        <div class="section-header-teal"><i class="bi bi-arrow-left-right me-2"></i>Proposed Changes</div>
        ${u.photo ? `
        <div class="row g-2 mb-3">
          <div class="col-6 text-center">
            <div class="text-muted mb-1" style="font-size: var(--font-size-xxs)">Current Photo</div>
            <div class="mx-auto rounded" style="width:90px;height:110px;overflow:hidden;border:1px solid var(--border-color)">${s.photo ? `<img src="${s.photo}" style="width:100%;height:100%;object-fit:cover">` : '<div class="d-flex align-items-center justify-content-center h-100 text-muted">None</div>'}</div>
          </div>
          <div class="col-6 text-center">
            <div class="mb-1" style="font-size: var(--font-size-xxs);color:var(--status-pending)"><i class="bi bi-arrow-right"></i> New Photo (pending approval)</div>
            <div class="mx-auto rounded" style="width:90px;height:110px;overflow:hidden;border:2px solid var(--status-pending)"><img src="${u.photo}" style="width:100%;height:100%;object-fit:cover"></div>
          </div>
        </div>` : ''}
        ${rows ? `
        <div class="table-responsive">
          <table class="rp-table">
            <thead><tr><th>Field</th><th>Current Value</th><th>Requested Value</th></tr></thead>
            <tbody>${rows}</tbody>
          </table>
        </div>` : `<p class="text-muted">No field changes.</p>`}
        ${u.status !== 'pending' ? `
        <div class="mt-3 detail-row"><div class="detail-label">Reviewed</div><div class="detail-value">${formatDateTime(u.reviewedAt)} by ${escHtml(Storage.getAdminUsers().find(a => a.id === u.reviewedBy)?.name || u.reviewedBy || '—')}</div></div>
        ${u.adminResponse ? `<div class="detail-row"><div class="detail-label">Admin Response</div><div class="detail-value">${escHtml(u.adminResponse)}</div></div>` : ''}` : ''}
      </div>
    </div>`;

  document.getElementById('rv-footer').innerHTML = u.status === 'pending' ? `
    <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
    <button class="btn btn-danger" onclick="openReject('${u.id}')"><i class="bi bi-x-circle me-1"></i>Reject</button>
    <button class="btn text-white" style="background:var(--rp-green)" onclick="approveUpdate('${u.id}')"><i class="bi bi-check-circle me-1"></i>Approve &amp; Apply Changes</button>` :
    `<button class="btn btn-light" data-bs-dismiss="modal">Close</button>`;
  new bootstrap.Modal(document.getElementById('reviewModal')).show();
}

async function approveUpdate(id) {
  const u = Storage.getStudentUpdate(id);
  const s = Storage.getStudent(u.studentId);
  if (!u || u.status !== 'pending') return;
  const ok = await Confirm.show({
    title: 'Approve Update Request',
    message: `Apply the requested changes to ${s?.fullName || 'this student'}'s record?${u.photo ? ' This includes a new profile photo.' : ''}`,
    confirmText: 'Approve & Apply', type: 'success',
  });
  if (!ok) return;

  u.status = 'approved';
  u.reviewedAt = new Date().toISOString();
  u.reviewedBy = Auth.getCurrentUser()?.id;
  u.adminResponse = 'Changes approved and applied to the student record.';
  Storage.applyStudentUpdate(u);

  Storage.addNotification({
    id: 'N' + Date.now(),
    title: 'Information Update Approved',
    message: `Your update request (${u.refNo}) was approved and your record has been updated.`,
    category: 'request-update', targetType: 'student', targetId: u.studentId,
    sentAt: new Date().toISOString(), readBy: [], sentBy: Auth.getCurrentUser()?.id,
  });
  if (window.Mailer) { const stu = Storage.getStudent(u.studentId); if (stu) Mailer.infoUpdateResult(stu, u, true); }
  Storage.addLog({
    id: 'LOG' + Date.now(), adminId: Auth.getCurrentUser()?.id, adminName: Auth.getCurrentUser()?.name,
    action: 'Student Update Approved', target: `${s?.fullName} (${u.regNo}) – ${u.refNo}`,
    category: 'student', createdAt: new Date().toISOString(),
  });

  bootstrap.Modal.getInstance(document.getElementById('reviewModal'))?.hide();
  Toast.success('Update approved', 'The student record has been updated.');
  renderStats();
  renderUpdates();
  const b = document.getElementById('badge-pending-updates');
  if (b) { const left = Storage.getStudentUpdates().filter(x => x.status === 'pending').length; b.textContent = left; b.style.display = left ? '' : 'none'; }
}

function openReject(id) {
  rejectId = id;
  document.getElementById('reject-reason').value = '';
  bootstrap.Modal.getInstance(document.getElementById('reviewModal'))?.hide();
  new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

function confirmReject() {
  const reason = document.getElementById('reject-reason').value.trim();
  if (!reason) { Toast.warning('Reason required', 'Please explain why the request is rejected.'); return; }
  const u = Storage.getStudentUpdate(rejectId);
  if (!u) return;
  u.status = 'rejected';
  u.reviewedAt = new Date().toISOString();
  u.reviewedBy = Auth.getCurrentUser()?.id;
  u.adminResponse = reason;
  Storage.updateStudentUpdate(u);

  Storage.addNotification({
    id: 'N' + Date.now(),
    title: 'Information Update Rejected',
    message: `Your update request (${u.refNo}) was rejected. Reason: ${reason}`,
    category: 'request-update', targetType: 'student', targetId: u.studentId,
    sentAt: new Date().toISOString(), readBy: [], sentBy: Auth.getCurrentUser()?.id,
  });
  if (window.Mailer) { const stu = Storage.getStudent(u.studentId); if (stu) Mailer.infoUpdateResult(stu, u, false); }

  bootstrap.Modal.getInstance(document.getElementById('rejectModal'))?.hide();
  Toast.info('Request rejected', 'The student has been notified.');
  renderStats();
  renderUpdates();
  const b = document.getElementById('badge-pending-updates');
  if (b) { const left = Storage.getStudentUpdates().filter(x => x.status === 'pending').length; b.textContent = left; b.style.display = left ? '' : 'none'; }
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
