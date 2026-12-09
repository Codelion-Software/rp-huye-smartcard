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
﻿﻿﻿<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Departments � RP Huye SmartCard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../css/variables.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/components.css">
  <link rel="stylesheet" href="../css/admin.css">
  <link rel="stylesheet" href="../css/responsive.css">
</head>
<body>
<div id="page-loader"><div class="loader-spinner"></div><div class="loader-text">Loading…</div></div>
<!-- loader removed -->
<div class="sidebar-backdrop"></div>
<div class="admin-wrapper">

  <nav class="sidebar" id="sidebar">
    <div class="sidebar-brand"><div class="brand-logo"><img data-rp-logo src="" alt="RP" class="rp-logo-img rp-logo-nav" style="width:36px;height:36px"><span class="brand-initials" style="display:none">RP</span></div><div class="brand-text"><div class="brand-name">RP SmartCard</div><div class="brand-sub">Admin Panel</div></div></div>
    <div class="sidebar-nav">
      <div class="nav-section-label">Main</div>
      <div class="nav-item-wrapper"><a href="dashboard.php" class="nav-link-rp"><i class="nav-icon bi bi-speedometer2"></i><span class="nav-label">Dashboard</span></a></div>
      <div class="nav-section-label">Students</div>
      <div class="nav-item-wrapper"><a href="students.php" class="nav-link-rp"><i class="nav-icon bi bi-people-fill"></i><span class="nav-label">All Students</span></a></div>
      <div class="nav-item-wrapper"><a href="add-student.php" class="nav-link-rp"><i class="nav-icon bi bi-person-plus-fill"></i><span class="nav-label">Add Student</span></a></div>
      <div class="nav-section-label">Academic</div>
      <div class="nav-item-wrapper"><a href="departments.php" class="nav-link-rp active"><i class="nav-icon bi bi-building"></i><span class="nav-label">Departments</span></a></div><div class="nav-item-wrapper"><a href="add-department.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-fill"></i><span class="nav-label">Add Department</span></a></div>
      <div class="nav-item-wrapper"><a href="programmes.php" class="nav-link-rp"><i class="nav-icon bi bi-mortarboard-fill"></i><span class="nav-label">Programmes</span></a></div><div class="nav-item-wrapper"><a href="add-programme.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-dotted"></i><span class="nav-label">Add Programme</span></a></div>
      <div class="nav-item-wrapper"><a href="academics.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar3"></i><span class="nav-label">Academic Years</span></a></div><div class="nav-item-wrapper"><a href="add-academic-year.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar-plus"></i><span class="nav-label">Add Academic Year</span></a></div><div class="nav-item-wrapper"><a href="add-level.php" class="nav-link-rp"><i class="nav-icon bi bi-layers"></i><span class="nav-label">Add Level</span></a></div>
      <div class="nav-section-label">ID Cards</div>
      <div class="nav-item-wrapper"><a href="card-management.php" class="nav-link-rp"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div>
      <div class="nav-item-wrapper"><a href="bulk-generation.php" class="nav-link-rp"><i class="nav-icon bi bi-stack"></i><span class="nav-label">Bulk Generation</span></a></div>
      <div class="nav-item-wrapper"><a href="card-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs">0</span></a></div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="card-info-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-person-lines-fill"></i><span class="nav-label">Info Requests</span><span class="nav-badge" id="badge-info-reqs" style="background:var(--rp-purple)">0</span></a></div>
      <div class="nav-item-wrapper"><a href="qr-verification.php" class="nav-link-rp"><i class="nav-icon bi bi-qr-code-scan"></i><span class="nav-label">QR Verification</span></a></div>
      <div class="nav-section-label">Management</div>
      <div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div>
      <div class="nav-item-wrapper"><a href="reports.php" class="nav-link-rp"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div>
      <div class="nav-item-wrapper"><a href="activity-logs.php" class="nav-link-rp"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div>
      <div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer"><div class="sidebar-user"><div class="user-avatar" id="sidebar-avatar">SA</div><div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Admin</div></div></div></div>
  </nav>

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb"><a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span><span class="tb-current">Departments</span></div>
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
        <div class="dropdown"><div class="topbar-user" data-bs-toggle="dropdown"><div class="avatar avatar-sm bg-rp-blue text-white" id="topbar-user-avatar">SA</div><div class="d-none d-md-block"><div class="user-name" id="topbar-user-name">Admin</div><div class="user-role-label" id="topbar-user-role">Role</div></div></div><ul class="dropdown-menu dropdown-menu-end shadow" style="border:none;border-radius:0.75rem"><li><a class="dropdown-item text-danger" href="#" data-action="logout"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li></ul></div>
      </div>
    </header>

    <main class="content-area">
      <div class="page-header">
        <div class="page-title-block">
          <h4><i class="bi bi-building me-2 text-rp-blue"></i>Department Management</h4>
          <p>Manage academic departments at RP Huye College</p>
        </div>
        <div class="d-flex gap-2 align-items-center">
          <!-- View toggle -->
          <div class="btn-group btn-group-sm" role="group" id="dept-view-toggle" title="Switch view">
            <button type="button" class="btn btn-outline-secondary active" id="btn-view-card" onclick="setDeptView('card',this)" title="Card view">
              <i class="bi bi-grid-3x3-gap"></i>
            </button>
            <button type="button" class="btn btn-outline-secondary" id="btn-view-table" onclick="setDeptView('table',this)" title="Table view">
              <i class="bi bi-table"></i>
            </button>
          </div>
          <a href="add-department.php" class="btn btn-sm text-white" style="background:var(--rp-blue)">
            <i class="bi bi-plus-circle me-1"></i>Add Department
          </a>
        </div>
      </div>

      <!-- Department Cards Grid -->
      <div class="row g-3" id="dept-grid"></div>
      <!-- Department Table (hidden by default) -->
      <div class="table-card" id="dept-table-wrap" style="display:none">
        <div class="table-card-header">
          <h6><i class="bi bi-building me-2"></i>All Departments</h6>
          <div class="search-box table-actions">
            <i class="bi bi-search search-icon"></i>
            <input type="text" class="form-control" id="dept-search" placeholder="Search…" oninput="renderDepts()">
          </div>
        </div>
        <div class="table-responsive">
          <table class="rp-table" id="dept-tbl">
            <thead><tr><th>Code</th><th>Department Name</th><th>Head of Dept</th><th>Programmes</th><th>Students</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="dept-tbody"></tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
</div>

<!-- Dept Detail Modal -->
<div class="modal fade" id="deptDetailModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title" id="dept-detail-title">Department Details</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body" id="dept-detail-body"></div>
      <div class="modal-footer"><button class="btn btn-light" data-bs-dismiss="modal">Close</button></div>
    </div>
  </div>
</div>

<div class="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script>
<script src="../js/auth.js"></script>
<script src="../js/app.js"></script>
<script>
let deptView = localStorage.getItem('dept_view') || 'card';
let _depts = [], _user = null;
const deptColours = ['var(--rp-blue)','var(--rp-teal)','var(--rp-green)','var(--rp-yellow)','var(--rp-red)','var(--rp-purple)'];
const deptBg = ['#E3F2FD','#E0F2F1','#E8F5E9','#FFF8E1','#FFEBEE','#F3E5F5'];

(async () => {
  _user = await Auth.requireAdmin('view-students'); if (!_user) return;
  applyDeptView(deptView, false);
  await renderDepts();
})();

function setDeptView(v) {
  deptView = v; localStorage.setItem('dept_view', v);
  document.getElementById('btn-view-card').classList.toggle('active', v==='card');
  document.getElementById('btn-view-table').classList.toggle('active', v==='table');
  document.getElementById('dept-grid').style.display = v==='card' ? '' : 'none';
  document.getElementById('dept-table-wrap').style.display = v==='table' ? '' : 'none';
}

function applyDeptView(v, render=true) {
  deptView = v;
  document.getElementById('btn-view-card')?.classList.toggle('active', v==='card');
  document.getElementById('btn-view-table')?.classList.toggle('active', v==='table');
  const grid = document.getElementById('dept-grid');
  const tbl  = document.getElementById('dept-table-wrap');
  if (grid) grid.style.display = v==='card' ? '' : 'none';
  if (tbl)  tbl.style.display  = v==='table' ? '' : 'none';
}

async function renderDepts() {
  try {
    const r = await API.departments();
    _depts = r.data || [];
    const grid = document.getElementById('dept-grid');
    if (!_depts.length) {
      grid.innerHTML = '<div class="col-12"><div class="empty-state"><div class="empty-icon"><i class="bi bi-building"></i></div><h5>No departments yet</h5><a href="add-department.php" class="btn btn-sm text-white mt-2" style="background:var(--rp-blue)">Add Department</a></div></div>';
      return;
    }
    grid.innerHTML = _depts.map((d,i) => {
      const col = deptColours[i % deptColours.length];
      const bg  = deptBg[i % deptBg.length];
      return `<div class="col-md-6 col-xl-4">
        <div class="bg-white rounded-4 border p-0 overflow-hidden" style="border-color:var(--border-light)!important;box-shadow:var(--shadow-sm)">
          <div style="background:${col};padding:1.25rem 1.5rem;color:white">
            <div class="d-flex align-items-center justify-content-between">
              <div><div style="font-size:1.25rem;font-weight:900">${escHtml(d.code)}</div><div style="font-size:0.7rem;opacity:0.8">${escHtml(d.hod||'HoD not assigned')}</div></div>
              <div style="width:48px;height:48px;background:rgba(255,255,255,0.15);border-radius:12px;display:flex;align-items:center;justify-content:center"><i class="bi bi-building fs-5"></i></div>
            </div>
          </div>
          <div class="p-3">
            <h6 class="fw-700 mb-1" style="font-size:0.8rem">${escHtml(d.name)}</h6>
            <p class="text-muted mb-3" style="font-size:0.675rem">${escHtml(d.description||'–')}</p>
            <div class="d-flex gap-3 mb-3">
              <div class="text-center"><div class="fw-700" style="color:${col}">${d.studentCount||0}</div><div class="text-muted" style="font-size:0.6rem">Students</div></div>
              <div class="text-center"><div class="fw-700" style="color:${col}">${d.programmeCount||0}</div><div class="text-muted" style="font-size:0.6rem">Programmes</div></div>
              <div class="ms-auto">${statusBadge(d.status)}</div>
            </div>
            <div class="d-flex gap-2">
              <button class="btn btn-sm btn-light border flex-1" onclick="viewDept(${d.id})"><i class="bi bi-eye me-1"></i>View</button>
              <a href="add-department.php?id=${d.id}" class="btn btn-sm text-white" style="background:${col}"><i class="bi bi-pencil me-1"></i>Edit</a>
              <button class="btn btn-sm btn-danger" onclick="deleteDept(${d.id})"><i class="bi bi-trash3"></i></button>
            </div>
          </div>
        </div></div>`;
    }).join('');
    const tbody2 = document.getElementById('dept-tbody');
    if (tbody2) tbody2.innerHTML = _depts.map((d,i) => {
      const col = deptColours[i%deptColours.length];
      return `<tr><td><span class="badge fw-700" style="background:${col};color:#fff;font-size:9px;padding:2px 6px;border-radius:4px">${escHtml(d.code)}</span></td>
        <td class="fw-600" style="font-size:11px">${escHtml(d.name)}</td>
        <td style="font-size:10px">${escHtml(d.hod||'–')}</td>
        <td class="fw-700 text-center" style="color:${col}">${d.programmeCount||0}</td>
        <td class="fw-700 text-center" style="color:${col}">${d.studentCount||0}</td>
        <td>${statusBadge(d.status)}</td>
        <td><div class="td-actions">
          <button class="btn-action btn-action-view" onclick="viewDept(${d.id})"><i class="bi bi-eye"></i></button>
          <a href="add-department.php?id=${d.id}" class="btn-action btn-action-edit"><i class="bi bi-pencil"></i></a>
          <button class="btn-action btn-action-delete" onclick="deleteDept(${d.id})"><i class="bi bi-trash3"></i></button>
        </div></td></tr>`;
    }).join('');
  } catch(e) { Toast.error('Could not load departments', e.message); }
}

async function viewDept(id) {
  try {
    const [dR, pR, sR] = await Promise.all([API.get('/departments/'+id), API.programmes('departmentId='+id), API.students.list('department='+id+'&perPage=10')]);
    const d = dR.data; const progs = pR.data||[]; const studs = sR.data||[];
    document.getElementById('dept-detail-title').textContent = d.name;
    document.getElementById('dept-detail-body').innerHTML = `<div class="row g-3">
      <div class="col-md-6"><div class="section-header-teal"><i class="bi bi-info-circle me-2"></i>Info</div>
        <div class="detail-row"><div class="detail-label">Code</div><div class="detail-value">${escHtml(d.code)}</div></div>
        <div class="detail-row"><div class="detail-label">Head</div><div class="detail-value">${escHtml(d.hod||'–')}</div></div>
        <div class="detail-row"><div class="detail-label">Status</div><div class="detail-value">${statusBadge(d.status)}</div></div>
        <div class="detail-row"><div class="detail-label">Students</div><div class="detail-value fw-700">${d.studentCount||0}</div></div>
      </div>
      <div class="col-md-6"><div class="section-header-blue"><i class="bi bi-mortarboard-fill me-2"></i>Programmes (${progs.length})</div>
        ${progs.map(p=>`<div class="detail-row"><div class="detail-label">${escHtml(p.code)}</div><div class="detail-value">${escHtml(p.name)}</div></div>`).join('')||'<p class="text-muted small">No programmes.</p>'}
      </div>
      <div class="col-12"><div class="section-header-green"><i class="bi bi-people-fill me-2"></i>Students (${studs.length})</div>
        ${studs.length?`<div class="table-responsive"><table class="rp-table"><thead><tr><th>Name</th><th>Reg No</th><th>Level</th><th>Status</th></tr></thead><tbody>${studs.map(s=>`<tr><td>${escHtml(s.fullName)}</td><td>${escHtml(s.regNo)}</td><td style="font-size:0.7rem">${escHtml(s.levelShort||s.levelName||'')}</td><td>${statusBadge(s.status)}</td></tr>`).join('')}</tbody></table></div>`:'<p class="text-muted small">No students yet.</p>'}
      </div></div>`;
    new bootstrap.Modal(document.getElementById('deptDetailModal')).show();
  } catch(e) { Toast.error('Error', e.message); }
}

async function deleteDept(id) {
  const d = _depts.find(x=>x.id===id);
  if (!await Confirm.show({title:'Delete Department', message:`Delete "${d?.name}"? Cannot be undone.`, confirmText:'Delete', type:'danger'})) return;
  try { await API.delete('/departments/'+id); Toast.success('Department deleted.'); renderDepts(); }
  catch(e) { Toast.error('Cannot delete', e.message); }
}
</script>
</body>
</html>