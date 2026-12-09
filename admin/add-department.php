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
  <title>Add Department – RP Huye SmartCard</title>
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
      <div class="nav-section-label">ID Cards</div><div class="nav-item-wrapper"><a href="card-management.php" class="nav-link-rp"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div><div class="nav-item-wrapper"><a href="bulk-generation.php" class="nav-link-rp"><i class="nav-icon bi bi-stack"></i><span class="nav-label">Bulk Generation</span></a></div><div class="nav-item-wrapper"><a href="card-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs">0</span></a></div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="card-info-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-person-lines-fill"></i><span class="nav-label">Info Requests</span><span class="nav-badge" id="badge-info-reqs" style="background:var(--rp-purple)">0</span></a></div><div class="nav-item-wrapper"><a href="qr-verification.php" class="nav-link-rp"><i class="nav-icon bi bi-qr-code-scan"></i><span class="nav-label">QR Verification</span></a></div>
      <div class="nav-section-label">Management</div><div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div><div class="nav-item-wrapper"><a href="reports.php" class="nav-link-rp"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div><div class="nav-item-wrapper"><a href="activity-logs.php" class="nav-link-rp"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div><div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer"><div class="sidebar-user"><div class="user-avatar" id="sidebar-avatar">SA</div><div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Admin</div></div></div></div>
  </nav>

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb"><a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span><a href="departments.php">Departments</a><span class="tb-sep">/</span><span class="tb-current" id="bc-current">Add Department</span></div>
      <div class="topbar-spacer"></div>
      <div class="topbar-actions">
        <select class="topbar-year-select" id="topbar-year"></select>
        <div class="dropdown">
          <button class="topbar-btn" data-bs-toggle="dropdown" title="Notifications" style="position:relative"><i class="bi bi-bell-fill"></i><span class="notif-badge" id="topbar-notif-badge">0</span></button>
          <div class="dropdown-menu dropdown-menu-end notif-dropdown p-0" id="notif-dropdown-items"></div>
        </div>
        <div class="dropdown"><div class="topbar-user" data-bs-toggle="dropdown"><div class="avatar avatar-sm bg-rp-blue text-white" id="topbar-user-avatar">SA</div><div class="d-none d-md-block"><div class="user-name" id="topbar-user-name">Admin</div><div class="user-role-label" id="topbar-user-role">Role</div></div></div><ul class="dropdown-menu dropdown-menu-end shadow" style="border:none;border-radius:0.75rem"><li><a class="dropdown-item text-danger" href="#" data-action="logout"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li></ul></div></div>
    </header>

    <main class="content-area">
      <div class="page-header">
        <div class="page-title-block"><h4 id="page-title"><i class="bi bi-building me-2 text-rp-blue"></i>Add Department</h4><p id="page-subtitle">Register a new academic department at RP Huye College</p></div>
        <a href="departments.php" class="btn btn-sm btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Departments</a>
      </div>

      <div class="row justify-content-center">
        <div class="col-xl-8">
          <div class="form-card">
            <div class="form-card-title"><i class="bi bi-building"></i>Department Details</div>
            <div class="row g-3">
              <div class="col-md-4"><label class="form-label">Department Code <span class="text-danger">*</span></label><input type="text" class="form-control" id="d-code" placeholder="e.g. ICT" style="text-transform:uppercase" maxlength="6"></div>
              <div class="col-md-8"><label class="form-label">Department Name <span class="text-danger">*</span></label><input type="text" class="form-control" id="d-name" placeholder="Full department name"></div>
              <div class="col-md-6"><label class="form-label">Head of Department</label><input type="text" class="form-control" id="d-hod" placeholder="e.g. Dr. Jean Pierre NSHIMIYIMANA"></div>
              <div class="col-md-6"><label class="form-label">Status</label><select class="form-select" id="d-status"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
              <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" id="d-desc" rows="3" placeholder="Brief description of the department…"></textarea></div>
            </div>
            <div class="d-flex gap-2 justify-content-end mt-3">
              <a href="departments.php" class="btn btn-light border btn-sm">Cancel</a>
              <button class="btn btn-sm text-white" style="background:var(--rp-blue)" onclick="saveDept()"><i class="bi bi-check-circle me-1"></i>Save Department</button>
            </div>
          </div>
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
let _editId = null, _user = null;
(async () => {
  _user = await Auth.requireAdmin('manage-departments'); if (!_user) return;
  const params = new URLSearchParams(location.search);
  _editId = params.get('id') ? parseInt(params.get('id')) : null;
  if (_editId) {
    try {
      const r = await API.get('/departments/' + _editId);
      const d = r.data;
      document.getElementById('d-code').value = d.code || '';
      document.getElementById('d-name').value = d.name || '';
      document.getElementById('d-hod').value  = d.hod  || '';
      document.getElementById('d-desc').value = d.description || '';
      document.getElementById('d-status').value = d.status || 'active';
      const h = document.querySelector('h4.fw-700');
      if (h) h.innerHTML = '<i class="bi bi-pencil-fill me-2 text-rp-blue"></i>Edit Department';
    } catch(e) { Toast.error('Could not load department', e.message); }
  }
})();
async function saveDept() {
  const code = document.getElementById('d-code').value.trim().toUpperCase();
  const name = document.getElementById('d-name').value.trim();
  if (!code || !name) { Toast.warning('Required Fields', 'Code and Name are required.'); return; }
  const data = { code, name, hod: document.getElementById('d-hod').value.trim(), description: document.getElementById('d-desc').value.trim(), status: document.getElementById('d-status').value };
  try {
    if (_editId) { await API.put('/departments/' + _editId, data); }
    else { await API.post('/departments', data); }
    Toast.success(_editId ? 'Department updated!' : 'Department created!', name);
    setTimeout(() => location.href = 'departments.php', 900);
  } catch(e) { Toast.error('Error', e.message); }
}
</script>
</body>
</html>
