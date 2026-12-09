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
  <title>Programmes � RP Huye SmartCard</title>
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
      <div class="nav-section-label">Academic</div><div class="nav-item-wrapper"><a href="departments.php" class="nav-link-rp"><i class="nav-icon bi bi-building"></i><span class="nav-label">Departments</span></a></div><div class="nav-item-wrapper"><a href="add-department.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-fill"></i><span class="nav-label">Add Department</span></a></div><div class="nav-item-wrapper"><a href="programmes.php" class="nav-link-rp active"><i class="nav-icon bi bi-mortarboard-fill"></i><span class="nav-label">Programmes</span></a></div><div class="nav-item-wrapper"><a href="add-programme.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-dotted"></i><span class="nav-label">Add Programme</span></a></div><div class="nav-item-wrapper"><a href="academics.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar3"></i><span class="nav-label">Academic Years</span></a></div><div class="nav-item-wrapper"><a href="add-academic-year.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar-plus"></i><span class="nav-label">Add Academic Year</span></a></div><div class="nav-item-wrapper"><a href="add-level.php" class="nav-link-rp"><i class="nav-icon bi bi-layers"></i><span class="nav-label">Add Level</span></a></div>
      <div class="nav-section-label">ID Cards</div><div class="nav-item-wrapper"><a href="card-management.php" class="nav-link-rp"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div><div class="nav-item-wrapper"><a href="bulk-generation.php" class="nav-link-rp"><i class="nav-icon bi bi-stack"></i><span class="nav-label">Bulk Generation</span></a></div><div class="nav-item-wrapper"><a href="card-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs">0</span></a></div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="card-info-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-person-lines-fill"></i><span class="nav-label">Info Requests</span><span class="nav-badge" id="badge-info-reqs" style="background:var(--rp-purple)">0</span></a></div><div class="nav-item-wrapper"><a href="qr-verification.php" class="nav-link-rp"><i class="nav-icon bi bi-qr-code-scan"></i><span class="nav-label">QR Verification</span></a></div>
      <div class="nav-section-label">Management</div><div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div><div class="nav-item-wrapper"><a href="reports.php" class="nav-link-rp"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div><div class="nav-item-wrapper"><a href="activity-logs.php" class="nav-link-rp"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div><div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer"><div class="sidebar-user"><div class="user-avatar" id="sidebar-avatar">SA</div><div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Admin</div></div></div></div>
  </nav>

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb"><a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span><span class="tb-current">Programmes</span></div>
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
        <div class="page-title-block"><h4><i class="bi bi-mortarboard-fill me-2 text-rp-blue"></i>Programme Management</h4><p>Manage academic programmes across departments</p></div>
        <a href="add-programme.php" class="btn btn-sm text-white" style="background:var(--rp-blue)"><i class="bi bi-plus-circle me-1"></i>Add Programme</a>
      </div>

      <!-- Filter -->
      <div class="filter-row mb-3">
        <div class="search-box"><i class="bi bi-search search-icon"></i><input type="text" class="form-control" id="search-progs" placeholder="Search programme�" oninput="renderProgs()"></div>
        <select class="form-select" id="filter-dept-progs" onchange="renderProgs()">
          <option value="">All Departments</option>
        </select>
      </div>

      <div class="table-card">
        <div class="table-responsive">
          <table class="rp-table" id="progs-table">
            <thead><tr><th>Code</th><th>Programme Name</th><th>Department</th><th>Level</th><th>Duration</th><th>Students</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="progs-tbody"></tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</div>

<div class="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script><script src="../js/auth.js"></script><script src="../js/app.js"></script>
<script>
let _progs = [], _user = null;
(async () => {
  _user = await Auth.requireAdmin('view-students'); if (!_user) return;
  try {
    const dR = await API.departments();
    const deptFilter = document.getElementById('filter-dept-progs');
    if (deptFilter) (dR.data||[]).forEach(d => deptFilter.add(new Option(d.code+' – '+d.name.substring(0,25), d.id)));
  } catch(e) {}
  await renderProgs();
})();
async function renderProgs() {
  const q    = document.getElementById('search-progs')?.value?.toLowerCase() || '';
  const dept = document.getElementById('filter-dept-progs')?.value || '';
  try {
    const r = await API.programmes(dept ? 'departmentId='+dept : '');
    _progs = r.data || [];
    let progs = _progs;
    if (q) progs = progs.filter(p => p.name.toLowerCase().includes(q) || p.code.toLowerCase().includes(q));
    const tbody = document.getElementById('progs-tbody');
    if (!progs.length) { tbody.innerHTML = '<tr><td colspan="8"><div class="empty-state py-3"><i class="bi bi-mortarboard fs-2 text-muted d-block mb-2"></i><h5>No programmes found</h5></div></td></tr>'; return; }
    tbody.innerHTML = progs.map(p => `<tr>
      <td><span class="badge bg-primary bg-opacity-10 text-primary fw-700">${escHtml(p.code)}</span></td>
      <td><div class="fw-600" style="font-size:0.775rem">${escHtml(p.name)}</div></td>
      <td style="font-size:0.7rem">${escHtml((p.deptName||'').split(' ').slice(0,3).join(' '))}</td>
      <td style="font-size:0.7rem">${escHtml(p.level||'–')}</td>
      <td style="font-size:0.7rem">${p.duration||''} yr${(p.duration||1)!==1?'s':''}</td>
      <td><span class="fw-700 text-rp-blue">${p.studentCount||0}</span></td>
      <td>${statusBadge(p.status)}</td>
      <td><div class="td-actions">
        <a href="add-programme.php?id=${p.id}" class="btn-action btn-action-edit"><i class="bi bi-pencil"></i></a>
        <button class="btn-action btn-action-delete" onclick="deleteProg(${p.id})"><i class="bi bi-trash3"></i></button>
      </div></td>
    </tr>`).join('');
  } catch(e) { Toast.error('Could not load programmes', e.message); }
}
async function deleteProg(id) {
  const p = _progs.find(x=>x.id===id);
  if (!await Confirm.show({title:'Delete Programme', message:`Delete "${p?.name}"?`, confirmText:'Delete', type:'danger'})) return;
  try { await API.delete('/programmes/'+id); Toast.success('Programme deleted.'); renderProgs(); }
  catch(e) { Toast.error('Cannot delete', e.message); }
}
</script>
</body>
</html>