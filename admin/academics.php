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
  <title>Academic Management � RP Huye SmartCard</title>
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
      <div class="nav-section-label">Academic</div><div class="nav-item-wrapper"><a href="departments.php" class="nav-link-rp"><i class="nav-icon bi bi-building"></i><span class="nav-label">Departments</span></a></div><div class="nav-item-wrapper"><a href="add-department.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-fill"></i><span class="nav-label">Add Department</span></a></div><div class="nav-item-wrapper"><a href="programmes.php" class="nav-link-rp"><i class="nav-icon bi bi-mortarboard-fill"></i><span class="nav-label">Programmes</span></a></div><div class="nav-item-wrapper"><a href="add-programme.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-dotted"></i><span class="nav-label">Add Programme</span></a></div><div class="nav-item-wrapper"><a href="academics.php" class="nav-link-rp active"><i class="nav-icon bi bi-calendar3"></i><span class="nav-label">Academic Years</span></a></div><div class="nav-item-wrapper"><a href="add-academic-year.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar-plus"></i><span class="nav-label">Add Academic Year</span></a></div><div class="nav-item-wrapper"><a href="add-level.php" class="nav-link-rp"><i class="nav-icon bi bi-layers"></i><span class="nav-label">Add Level</span></a></div>
      <div class="nav-section-label">ID Cards</div><div class="nav-item-wrapper"><a href="card-management.php" class="nav-link-rp"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div><div class="nav-item-wrapper"><a href="bulk-generation.php" class="nav-link-rp"><i class="nav-icon bi bi-stack"></i><span class="nav-label">Bulk Generation</span></a></div><div class="nav-item-wrapper"><a href="card-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs">0</span></a></div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="card-info-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-person-lines-fill"></i><span class="nav-label">Info Requests</span><span class="nav-badge" id="badge-info-reqs" style="background:var(--rp-purple)">0</span></a></div><div class="nav-item-wrapper"><a href="qr-verification.php" class="nav-link-rp"><i class="nav-icon bi bi-qr-code-scan"></i><span class="nav-label">QR Verification</span></a></div>
      <div class="nav-section-label">Management</div><div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div><div class="nav-item-wrapper"><a href="reports.php" class="nav-link-rp"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div><div class="nav-item-wrapper"><a href="activity-logs.php" class="nav-link-rp"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div><div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer"><div class="sidebar-user"><div class="user-avatar" id="sidebar-avatar">SA</div><div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Admin</div></div></div></div>
  </nav>

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb"><a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span><span class="tb-current">Academic Management</span></div>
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
      <div class="page-header"><div class="page-title-block"><h4><i class="bi bi-calendar3 me-2 text-rp-blue"></i>Academic Management</h4><p>Manage academic years, semesters, levels and intakes</p></div></div>

      <div class="row g-4">
        <!-- Academic Years -->
        <div class="col-md-6">
          <div class="table-card">
            <div class="table-card-header">
              <h6><i class="bi bi-calendar-range me-2"></i>Academic Years</h6>
              <a href="add-academic-year.php" class="btn btn-sm text-white" style="background:var(--rp-blue)"><i class="bi bi-plus me-1"></i>Add Year</a>
            </div>
            <div class="table-responsive">
              <table class="rp-table">
                <thead><tr><th>Year</th><th>Start</th><th>End</th><th>Current</th><th>Actions</th></tr></thead>
                <tbody id="years-tbody"></tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Semesters -->
        <div class="col-md-6">
          <div class="table-card">
            <div class="table-card-header"><h6><i class="bi bi-clock me-2"></i>Semesters / Periods</h6></div>
            <div class="table-responsive">
              <table class="rp-table">
                <thead><tr><th>Semester</th><th>Period</th></tr></thead>
                <tbody id="semesters-tbody"></tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Academic Levels -->
        <div class="col-md-6">
          <div class="table-card">
            <div class="table-card-header">
              <h6><i class="bi bi-layers me-2"></i>Academic Levels</h6>
              <a href="add-level.php" class="btn btn-sm text-white" style="background:var(--rp-teal)"><i class="bi bi-plus me-1"></i>Add Level</a>
            </div>
            <div class="table-responsive">
              <table class="rp-table">
                <thead><tr><th>Short Name</th><th>Full Name</th><th>Students</th><th>Actions</th></tr></thead>
                <tbody id="levels-tbody"></tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Intakes -->
        <div class="col-md-6">
          <div class="table-card">
            <div class="table-card-header">
              <h6><i class="bi bi-calendar-plus me-2"></i>Intakes</h6>
              <a href="add-intake.php" class="btn btn-sm text-white" style="background:var(--rp-green)"><i class="bi bi-plus me-1"></i>Add Intake</a>
            </div>
            <div class="table-responsive">
              <table class="rp-table">
                <thead><tr><th>Intake</th><th>Students</th><th>Actions</th></tr></thead>
                <tbody id="intakes-tbody"></tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Student Statuses -->
        <div class="col-md-6">
          <div class="table-card">
            <div class="table-card-header"><h6><i class="bi bi-person-check me-2"></i>Student Academic Statuses</h6></div>
            <div class="table-responsive">
              <table class="rp-table">
                <thead><tr><th>Status</th><th>Students</th></tr></thead>
                <tbody id="statuses-tbody"></tbody>
              </table>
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
let _user = null;
(async () => { _user = await Auth.requireAdmin('manage-academics'); if (!_user) return; await loadAll(); })();
async function loadAll() {
  try {
    const [aR, sR] = await Promise.all([API.academics(), API.students.list('perPage=200')]);
    const a = aR.data || {}; const studs = sR.data || [];
    // Years
    document.getElementById('years-tbody').innerHTML = (a.years||[]).map(y => `<tr>
      <td class="fw-600">${escHtml(y.label)}</td>
      <td style="font-size:0.7rem">${formatDate(y.startDate)}</td>
      <td style="font-size:0.7rem">${formatDate(y.endDate)}</td>
      <td>${y.current ? '<span class="badge-status badge-active">Current</span>' : ''}</td>
      <td><div class="td-actions">
        ${!y.current ? `<button class="btn-action btn-action-view" onclick="setCurrentYear(${y.id})" title="Set as current"><i class="bi bi-check-circle"></i></button>` : ''}
        <button class="btn-action btn-action-delete" onclick="deleteAcademic('years',${y.id})"><i class="bi bi-trash3"></i></button>
      </div></td>
    </tr>`).join('') || '<tr><td colspan="5" class="text-center text-muted small py-3">No academic years yet. <a href="add-academic-year.php">Add one</a></td></tr>';
    // Semesters
    document.getElementById('semesters-tbody').innerHTML = (a.semesters||[]).map(s => `<tr><td class="fw-600">${escHtml(s.name)}</td><td style="font-size:0.7rem;color:var(--text-muted)">${escHtml(s.months||s.monthsDesc||'')}</td></tr>`).join('');
    // Levels
    document.getElementById('levels-tbody').innerHTML = (a.levels||[]).map(l => `<tr>
      <td><span class="badge bg-primary bg-opacity-10 text-primary fw-700">${escHtml(l.shortName)}</span></td>
      <td style="font-size:0.775rem">${escHtml(l.name)}</td>
      <td><span class="fw-700 text-rp-blue">${studs.filter(s=>s.levelId===l.id).length}</span></td>
      <td><button class="btn-action btn-action-delete" onclick="deleteAcademic('levels',${l.id})"><i class="bi bi-trash3"></i></button></td>
    </tr>`).join('') || '<tr><td colspan="4" class="text-center text-muted small py-3">No levels yet. <a href="add-level.php">Add one</a></td></tr>';
    // Intakes
    document.getElementById('intakes-tbody').innerHTML = (a.intakes||[]).map((i,idx) => `<tr>
      <td class="fw-600">${escHtml(String(i))}</td>
      <td><span class="fw-700 text-rp-blue">${studs.filter(s=>s.intake===String(i)).length}</span></td>
      <td><button class="btn-action btn-action-delete" onclick="deleteIntake(${JSON.stringify(String(i))})"><i class="bi bi-trash3"></i></button></td>
    </tr>`).join('') || '<tr><td colspan="3" class="text-center text-muted small py-3">No intakes. <a href="add-intake.php">Add one</a></td></tr>';
    // Statuses
    document.getElementById('statuses-tbody').innerHTML = ['Active','Inactive','Suspended','Graduated','Deferred','Withdrawn'].map(st => `<tr><td>${statusBadge(st)}</td><td><span class="fw-700 text-rp-blue">${studs.filter(s=>s.status===st).length}</span></td></tr>`).join('');
  } catch(e) { Toast.error('Could not load academics', e.message); }
}
async function setCurrentYear(id) {
  try { await API.post('/academics/years/'+id+'/set-current', {}); Toast.success('Current year updated!'); loadAll(); }
  catch(e) { Toast.error('Error', e.message); }
}
async function deleteAcademic(kind, id) {
  const labels = {years:'academic year', levels:'level'};
  if (!await Confirm.show({title:'Delete', message:`Delete this ${labels[kind]||kind}?`, confirmText:'Delete', type:'danger'})) return;
  try { await API.delete('/academics/'+kind+'/'+id); Toast.success('Deleted.'); loadAll(); }
  catch(e) { Toast.error('Cannot delete', e.message); }
}
async function deleteIntake(val) {
  if (!await Confirm.show({title:'Delete Intake', message:`Delete "${val}"?`, confirmText:'Delete', type:'danger'})) return;
  Toast.info('Use the API endpoint to delete intakes by ID. Coming soon.');
}
</script>
</body>
</html>
