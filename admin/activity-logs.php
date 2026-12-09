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
  <title>Activity Logs � RP Huye SmartCard</title>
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
      <div class="nav-section-label">ID Cards</div><div class="nav-item-wrapper"><a href="card-management.php" class="nav-link-rp"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div><div class="nav-item-wrapper"><a href="card-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs">0</span></a></div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="card-info-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-person-lines-fill"></i><span class="nav-label">Info Requests</span><span class="nav-badge" id="badge-info-reqs" style="background:var(--rp-purple)">0</span></a></div>
      <div class="nav-section-label">Management</div><div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div><div class="nav-item-wrapper"><a href="reports.php" class="nav-link-rp"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div><div class="nav-item-wrapper"><a href="activity-logs.php" class="nav-link-rp active"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div><div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer"><div class="sidebar-user"><div class="user-avatar" id="sidebar-avatar">SA</div><div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Admin</div></div></div></div>
  </nav>

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb"><a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span><span class="tb-current">Activity Logs</span></div>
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
        <div class="page-title-block"><h4><i class="bi bi-clock-history me-2 text-rp-blue"></i>Administration Activity Logs</h4><p>Complete audit trail of all system actions</p></div>
        <div class="d-flex gap-2">
          <button class="btn btn-sm btn-light border" onclick="exportTableToCSV('logs-table','activity-logs.csv')"><i class="bi bi-download me-1"></i>Export CSV</button>
        </div>
      </div>

      <div class="filter-row mb-0 rounded-top" style="border-radius:var(--radius-lg) var(--radius-lg) 0 0">
        <div class="search-box"><i class="bi bi-search search-icon"></i><input type="text" class="form-control" id="search-logs" placeholder="Search action, admin, target�" oninput="applyLogFilter()"></div>
        <select class="form-select" id="filter-log-cat" onchange="applyLogFilter()">
          <option value="">All Categories</option>
          <option value="student">Student</option>
          <option value="card">Card</option>
          <option value="request">Request</option>
          <option value="department">Department</option>
          <option value="notification">Notification</option>
        </select>
      </div>

      <div class="table-card" style="border-radius:0 0 var(--radius-lg) var(--radius-lg)">
        <div class="table-responsive">
          <table class="rp-table" id="logs-table">
            <thead><tr><th>#</th><th>Action</th><th>Target / Details</th><th>Administrator</th><th>Category</th><th>Date &amp; Time</th></tr></thead>
            <tbody id="logs-tbody"></tbody>
          </table>
        </div>
        <div id="logs-pagination"></div>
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
let logPage = 1;
(async () => { if (!(await Auth.requireAdmin('view-activity-logs'))) return; await loadLogs(); })();
async function loadLogs() {
  const q=document.getElementById('search-logs')?.value||'', cat=document.getElementById('filter-log-cat')?.value||'';
  const p=new URLSearchParams({page:logPage,perPage:15}); if(q) p.set('search',q); if(cat) p.set('category',cat);
  try {
    const r=await API.logs.list(p.toString()); const logs=r.data||[]; const meta=r.meta||{};
    const cc={student:{icon:'bi-person-fill',col:'var(--rp-blue)',bg:'#E3F2FD'},card:{icon:'bi-credit-card-fill',col:'var(--rp-teal)',bg:'#E0F2F1'},request:{icon:'bi-inbox-fill',col:'var(--rp-yellow)',bg:'#FFF8E1'},department:{icon:'bi-building',col:'var(--rp-purple)',bg:'#F3E5F5'},notification:{icon:'bi-bell-fill',col:'var(--rp-orange)',bg:'#FFF3E0'}};
    const tbody=document.getElementById('logs-tbody');
    if(!logs.length){tbody.innerHTML='<tr><td colspan="6"><div class="empty-state py-3"><i class="bi bi-clock-history fs-2 text-muted d-block mb-2"></i><h5>No logs found</h5></div></td></tr>';document.getElementById('logs-pagination').innerHTML='';return;}
    tbody.innerHTML=logs.map((log,i)=>{const c=cc[log.category]||cc.student;return `<tr>
      <td style="font-size:0.7rem;color:var(--text-muted)">${(logPage-1)*15+i+1}</td>
      <td><div class="d-flex align-items-center gap-2"><div style="width:28px;height:28px;border-radius:50%;background:${c.bg};color:${c.col};display:flex;align-items:center;justify-content:center;font-size:0.7rem;flex-shrink:0"><i class="bi ${c.icon}"></i></div><span class="fw-600" style="font-size:0.725rem">${escHtml(log.action)}</span></div></td>
      <td style="font-size:0.7rem;max-width:260px"><div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${escHtml(log.target||'–')}</div></td>
      <td><div style="font-size:0.7rem;font-weight:600">${escHtml(log.adminName||'System')}</div></td>
      <td><span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size:0.65rem">${escHtml(log.category||'–')}</span></td>
      <td style="font-size:0.7rem;white-space:nowrap;color:var(--text-muted)">${formatDateTime(log.createdAt)}</td>
    </tr>`;}).join('');
    buildPagination('logs-pagination',meta.total||logs.length,15,logPage,(p)=>{logPage=p;loadLogs();});
  } catch(e){Toast.error('Could not load logs',e.message);}
}
function applyLogFilter(){logPage=1;loadLogs();}
function exportLogs(){window.open('/rp-huye-smartcard/api/reports/export?type=logs&format=csv','_blank');}
</script>
</body>
</html>
