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
<<<<<<< HEAD
﻿<!DOCTYPE html>
=======
<!DOCTYPE html>
>>>>>>> 0360521 (debugging files all students)
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Students — RP Huye SmartCard Admin</title>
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

  <!-- SIDEBAR (shared) -->
  <nav class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="brand-logo"><img data-rp-logo src="" alt="RP" class="rp-logo-img rp-logo-nav" style="width:36px;height:36px"><span class="brand-initials" style="display:none">RP</span></div>
      <div class="brand-text"><div class="brand-name">RP SmartCard</div><div class="brand-sub">Admin Panel</div></div>
    </div>
    <div class="sidebar-nav">
      <div class="nav-section-label">Main</div>
      <div class="nav-item-wrapper"><a href="dashboard.php" class="nav-link-rp"><i class="nav-icon bi bi-speedometer2"></i><span class="nav-label">Dashboard</span></a></div>
      <div class="nav-section-label">Students</div>
      <div class="nav-item-wrapper"><a href="students.php" class="nav-link-rp active"><i class="nav-icon bi bi-people-fill"></i><span class="nav-label">All Students</span></a></div>
      <div class="nav-item-wrapper"><a href="add-student.php" class="nav-link-rp"><i class="nav-icon bi bi-person-plus-fill"></i><span class="nav-label">Add Student</span></a></div>
      <div class="nav-section-label">Academic</div>
      <div class="nav-item-wrapper"><a href="departments.php" class="nav-link-rp"><i class="nav-icon bi bi-building"></i><span class="nav-label">Departments</span></a></div><div class="nav-item-wrapper"><a href="add-department.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-fill"></i><span class="nav-label">Add Department</span></a></div>
      <div class="nav-item-wrapper"><a href="programmes.php" class="nav-link-rp"><i class="nav-icon bi bi-mortarboard-fill"></i><span class="nav-label">Programmes</span></a></div><div class="nav-item-wrapper"><a href="add-programme.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-dotted"></i><span class="nav-label">Add Programme</span></a></div>
      <div class="nav-item-wrapper"><a href="academics.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar3"></i><span class="nav-label">Academic Years</span></a></div><div class="nav-item-wrapper"><a href="add-academic-year.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar-plus"></i><span class="nav-label">Add Academic Year</span></a></div><div class="nav-item-wrapper"><a href="add-level.php" class="nav-link-rp"><i class="nav-icon bi bi-layers"></i><span class="nav-label">Add Level</span></a></div>
      <div class="nav-section-label">ID Cards</div>
      <div class="nav-item-wrapper"><a href="card-management.php" class="nav-link-rp"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div>
      <div class="nav-item-wrapper"><a href="bulk-generation.php" class="nav-link-rp"><i class="nav-icon bi bi-stack"></i><span class="nav-label">Bulk Generation</span></a></div>
      <div class="nav-item-wrapper"><a href="card-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs">0</span></a></div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="card-info-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-person-lines-fill"></i><span class="nav-label">Info Requests</span><span class="nav-badge" id="badge-info-reqs" style="background:var(--rp-purple)">0</span></a></div>
      <div class="nav-item-wrapper"><a href="qr-verification.php" class="nav-link-rp"><i class="nav-icon bi bi-qr-code-scan"></i><span class="nav-label">QR Verification</span></a></div>
      <div class="nav-section-label">Management</div>
      <div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span><span class="nav-badge" id="badge-notif-count" style="background:var(--rp-red)">0</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div>
      <div class="nav-item-wrapper"><a href="reports.php" class="nav-link-rp"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div>
      <div class="nav-item-wrapper"><a href="activity-logs.php" class="nav-link-rp"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div>
      <div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="user-avatar" id="sidebar-avatar">SA</div>
        <div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Administrator</div></div>
      </div>
    </div>
  </nav>

  <!-- MAIN -->
  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb">
        <a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span>
        <span class="tb-current">Students</span>
      </div>
      <div class="topbar-spacer"></div>
      <div class="topbar-actions">
        <select class="topbar-year-select" id="topbar-year"></select>
        <div class="dropdown">
          <button class="topbar-btn" data-bs-toggle="dropdown" style="position:relative">
            <i class="bi bi-bell-fill"></i><span class="notif-badge" id="topbar-notif-badge">0</span>
          </button>
          <div class="dropdown-menu dropdown-menu-end notif-dropdown p-0" id="notif-dropdown-items"></div>
        </div>
        <div class="dropdown">
          <div class="topbar-user" data-bs-toggle="dropdown">
            <div class="avatar avatar-sm bg-rp-blue text-white" id="topbar-user-avatar">SA</div>
            <div class="d-none d-md-block"><div class="user-name" id="topbar-user-name">Admin</div><div class="user-role-label" id="topbar-user-role">Role</div></div>
            <i class="bi bi-chevron-down ms-1 text-muted" style="font-size: 0.6rem"></i>
          </div>
          <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width:200px;border:none;border-radius:0.75rem">
            <li><a class="dropdown-item" href="settings.php"><i class="bi bi-person-circle me-2"></i>My Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="#" data-action="logout"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
          </ul>
        </div>
      </div>
    </header>

    <main class="content-area">
      <!-- Page Header -->
      <div class="page-header">
        <div class="page-title-block">
          <h4><i class="bi bi-people-fill me-2 text-rp-blue"></i>Student Management</h4>
          <p>Manage all registered students at RP Huye College</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
          <button class="btn btn-sm btn-light border" onclick="exportStudentsCSV()"><i class="bi bi-download me-1"></i>Export CSV</button>
          <a href="add-student.php" class="btn btn-sm text-white" style="background:var(--rp-blue)"><i class="bi bi-person-plus me-1"></i>Add Student</a>
        </div>
      </div>

      <!-- Stats Row -->
      <div class="row g-3 mb-3" id="student-stats-row"></div>

      <!-- Bulk action bar -->
      <div id="bulk-bar" class="bulk-bar" style="display:none">
        <i class="bi bi-check-square-fill"></i>
        <span><span id="bulk-count">0</span> students selected</span>
        <div class="bulk-actions">
          <button class="btn-bulk" onclick="bulkGenerateCards()"><i class="bi bi-credit-card me-1"></i>Generate Cards</button>
          <button class="btn-bulk" onclick="clearSelection()"><i class="bi bi-x me-1"></i>Clear</button>
        </div>
      </div>

            <!-- Table Card -->
      <div class="table-card">
        <!-- Redesigned filter toolbar -->
        <div class="filter-row" id="students-filter-bar">
          <div class="search-box">
            <i class="bi bi-search search-icon"></i>
            <input type="text" class="form-control" id="search-students" placeholder="Search name, reg no, email..." oninput="applyFilters()">
          </div>
          <div class="filter-group" title="Department">
            <i class="bi bi-building"></i>
            <select class="form-select" id="filter-dept" onchange="applyFilters()">
              <option value="">All Departments</option>
            </select>
          </div>
          <div class="filter-group" title="Status">
            <i class="bi bi-person-check"></i>
            <select class="form-select" id="filter-status" onchange="applyFilters()">
              <option value="">All Statuses</option>
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
              <option value="Suspended">Suspended</option>
              <option value="Graduated">Graduated</option>
              <option value="Deferred">Deferred</option>
            </select>
          </div>
          <div class="filter-group" title="Registration approval">
            <i class="bi bi-shield-check"></i>
            <select class="form-select" id="filter-registration" onchange="applyFilters()">
              <option value="">All Registrations</option>
              <option value="not-started">Not Started</option>
              <option value="pending">Awaiting Approval</option>
              <option value="approved">Approved</option>
              <option value="rejected">Rejected</option>
            </select>
          </div>
          <div class="filter-group" title="Academic Year">
            <i class="bi bi-calendar3"></i>
            <select class="form-select" id="filter-year" onchange="applyFilters()">
              <option value="">All Years</option>
            </select>
          </div>
          <div class="filter-group" title="Card Status">
            <i class="bi bi-credit-card-2-front"></i>
            <select class="form-select" id="filter-card" onchange="applyFilters()">
              <option value="">Card Status</option>
              <option value="has-card">Has Card</option>
              <option value="no-card">No Card</option>
            </select>
          </div>
          <button class="btn btn-sm btn-light border" onclick="clearFilters()" title="Clear all filters"><i class="bi bi-x-circle me-1"></i>Clear</button>
          <div class="ms-auto filter-count" id="filter-count-label"></div>
        </div>        <div class="table-card-header">
          <h6 id="table-heading">All Students</h6>
          <div class="table-actions">
            <label class="d-flex align-items-center gap-2 text-muted" style="font-size: 0.7rem;cursor:pointer;">
              <input type="checkbox" id="select-all" onchange="toggleSelectAll(this)"> Select All
            </label>
            <select class="form-select form-select-sm" style="width:auto" id="per-page-sel" onchange="perPage=+this.value;currentPage=1;loadStudents()">
              <option value="10">10 / page</option>
              <option value="25">25 / page</option>
              <option value="50">50 / page</option>
            </select>
          </div>
        </div>

        <div class="table-responsive">
          <table class="rp-table" id="students-table">
            <thead>
              <tr>
                <th style="width:36px"><input type="checkbox" id="th-check" onchange="toggleSelectAll(this)"></th>
                <th>#</th>
                <th class="sortable" data-col="name">Student</th>
                <th class="sortable" data-col="regNo">Reg No</th>
                <th class="sortable" data-col="dept">Department</th>
                <th class="sortable" data-col="level">Level</th>
                <th class="sortable" data-col="status">Status</th>
                <th>Card</th>
                <th class="no-export">Actions</th>
              </tr>
            </thead>
            <tbody id="students-tbody"></tbody>
          </table>
        </div>

        <div id="students-pagination"></div>
      </div>

    </main>
  </div>
</div>

<div class="modal fade" id="registrationInviteModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Student Registration Invitation</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <p class="text-muted small">Share this one-time link securely with the student. It expires in 7 days and can only be used once.</p>
        <label class="form-label">Invitation link</label>
        <div class="input-group mb-3"><input class="form-control" id="registration-invite-link" readonly><button class="btn btn-outline-primary" onclick="copyRegistrationInvite()">Copy</button></div>
        <label class="form-label">One-time code</label>
        <input class="form-control" id="registration-invite-code" readonly>
      </div>
      <div class="modal-footer"><button class="btn btn-light border" data-bs-dismiss="modal">Done</button></div>
    </div>
  </div>
</div>

<!-- Student Details Modal -->
<div class="modal fade" id="studentModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-person-badge me-2 text-rp-blue"></i>Student Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="modal-student-body">Loading…</div>
      <div class="modal-footer">
        <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
        <button class="btn text-white" id="modal-edit-btn" style="background:var(--rp-yellow)"><i class="bi bi-pencil me-1"></i>Edit</button>
        <button class="btn text-white" id="modal-card-btn" style="background:var(--rp-teal)"><i class="bi bi-credit-card me-1"></i>Manage Card</button>
      </div>
    </div>
  </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title text-danger"><i class="bi bi-trash3 me-2"></i>Delete Student</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <p>Are you sure you want to delete <strong id="delete-student-name"></strong>?</p>
        <p class="text-muted small">This action cannot be undone. All associated cards and requests will also be removed.</p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-danger" id="confirm-delete-btn">Delete</button>
      </div>
    </div>
  </div>
</div>

<button id="back-to-top"><i class="bi bi-chevron-up"></i></button>
<div class="toast-container"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script>
<script src="../js/auth.js"></script>
<script src="../js/app.js"></script>

<script>
/* Students list – server-side search/filter/pagination */
let currentPage = 1;
let perPage = 10;
let total = 0;
let selectedIds = new Set();
let _statTotals = { students: 0, activeStudents: 0, graduated: 0 };

(async () => { if (await Auth.requireAdmin()) init(); })();

async function init() {
  // FIX: a filter problem must never stop the student list from loading
  try { await populateFilters(); } catch (e) { console.error('Filter load error:', e); }
  const params = new URLSearchParams(location.search);
  if (params.get('status')) document.getElementById('filter-status').value = params.get('status');
  if (params.get('search')) document.getElementById('search-students').value = params.get('search');
  const listLoaded = await loadStudents();
  await renderStats();
  const wasAdded = params.get('added') === '1';
  const wasUpdated = params.get('updated') === '1';
  if (wasAdded || wasUpdated) {
    const rawRegNo = params.get('search') || '';
    const regNo = escHtml(rawRegNo || 'Student');
    const studentIsVisible = Array.isArray(listLoaded)
      && listLoaded.some(student => String(student.regNo || '').toUpperCase() === rawRegNo.toUpperCase());
    if (studentIsVisible) {
      const loginMessage = params.get('login') === '1'
        ? ' A student login account was created.'
        : (wasAdded ? ' You can create a registration invitation from this row if needed.' : '');
      Toast.success(wasAdded ? 'Student added successfully' : 'Student updated successfully', `${regNo} is displayed in the table.${loginMessage}`);
    } else {
      Toast.warning('Student saved, but not shown in the table', `The save was confirmed for ${regNo}, but the list did not return this record. Refresh or check the filters.`);
    }
    if (rawRegNo) history.replaceState(null, '', 'students.php?search=' + encodeURIComponent(rawRegNo));
  }
}

// FIX: load filter options straight from the API (Lookups.departments was not a list)
async function populateFilters() {
  const [dR, aR] = await Promise.all([API.departments(), API.academics()]);
  const depts = Array.isArray(dR.data) ? dR.data : [];
  const years = (aR.data && Array.isArray(aR.data.years)) ? aR.data.years : [];
  const deptSel = document.getElementById('filter-dept');
  depts.forEach(d => {
    const o = document.createElement('option');
    o.value = d.id; o.textContent = d.code + ' – ' + String(d.name || '').split(' ').slice(0,3).join(' ');
    deptSel.appendChild(o);
  });
  const yrSel = document.getElementById('filter-year');
  years.forEach(y => {
    const o = document.createElement('option');
    o.value = y.id; o.textContent = y.label;
    yrSel.appendChild(o);
  });
}

async function loadStudents() {
  const tbody = document.getElementById('students-tbody');
  tbody.innerHTML = `<tr><td colspan="9" class="text-center py-4"><div class="spinner-border text-primary spinner-border-sm"></div> Loading…</td></tr>`;
  try {
    const res = await API.students.list({
      page: currentPage, perPage,
      search: document.getElementById('search-students').value.trim(),
      department: document.getElementById('filter-dept').value,
      status: document.getElementById('filter-status').value,
      registrationStatus: document.getElementById('filter-registration').value,
      year: document.getElementById('filter-year').value,
      cardStatus: document.getElementById('filter-card').value === 'has-card' ? 'active' : (document.getElementById('filter-card').value === 'no-card' ? 'none' : ''),
    });
    // FIX: accept the list even if the server sends it as an object instead of an array
    const list = Array.isArray(res.data) ? res.data : Object.values(res.data || {});
    total = (res.meta && res.meta.total) || list.length;
    renderTable(list);
    return list;
  } catch (e) {
    tbody.innerHTML = `<tr><td colspan="9" class="text-center text-danger py-3">${escHtml(e.message)}</td></tr>`;
    return false;
  }
}

function applyFilters() { currentPage = 1; loadStudents(); }
function clearFilters() {
  ['search-students','filter-dept','filter-status','filter-registration','filter-year','filter-card'].forEach(id => { const el = document.getElementById(id); if (el) el.value = ''; });
  applyFilters();
}
function goToPage(p) { currentPage = p; loadStudents(); }

function renderTable(students) {
  const tbody = document.getElementById('students-tbody');
  const heading = document.getElementById('table-heading');
  heading.textContent = `${total} student${total !== 1 ? 's' : ''} found`;

  if (!students.length) {
    tbody.innerHTML = `
      <tr><td colspan="9">
        <div class="empty-state">
          <div class="empty-icon"><i class="bi bi-people"></i></div>
          <h5>No students found</h5>
          <p>Try adjusting your search or filters.</p>
          <a href="add-student.php" class="btn btn-sm text-white mt-2" style="background:var(--rp-blue)"><i class="bi bi-person-plus me-1"></i>Add Student</a>
        </div>
      </td></tr>`;
    document.getElementById('students-pagination').innerHTML = '';
    return;
  }

  const start = (currentPage - 1) * perPage;
  tbody.innerHTML = students.map((s, i) => {
    const initials = getInitials(s.fullName);
    const checked  = selectedIds.has(s.id) ? 'checked' : '';
    const hasCard = s.cardStatus && s.cardStatus !== 'none';
    return `
      <tr>
        <td><input type="checkbox" class="row-check" value="${s.id}" ${checked} onchange="toggleSelect(${s.id},this.checked)"></td>
        <td class="text-muted" style="font-size: 0.7rem">${start + i + 1}</td>
        <td>
          <div class="student-row-info">
            <div class="avatar avatar-sm" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-size: 0.62rem;font-weight:700">
              ${s.photo ? `<img src="${escHtml(s.photo)}" alt="">` : initials}
            </div>
            <div class="d-flex align-items-baseline gap-2" style="white-space:nowrap">
              <span class="student-name">${escHtml(s.firstName)} ${escHtml(s.lastName)}</span>
              <span class="student-id">${escHtml(s.regNo)}</span>
            </div>
          </div>
        </td>
        <td><span class="fw-600" style="font-size: 0.75rem">${escHtml(s.regNo)}</span></td>
        <td style="font-size: 0.7rem">${escHtml(String(s.deptName || '').split(' ').slice(0,3).join(' '))}</td>
        <td style="font-size: 0.7rem">${escHtml(s.levelShort || s.levelName)}</td>
        <td>${statusBadge(s.status)}${s.registrationStatus !== 'approved' ? `<br><small class="text-muted">${escHtml({pending:'Awaiting approval','not-started':'Not registered',rejected:'Registration rejected'}[s.registrationStatus] || '')}</small>` : ''}</td>
        <td>${hasCard ? statusBadge(s.cardStatus) : '<span class="badge-status badge-inactive">None</span>'}</td>
        <td class="no-export">
          <div class="td-actions">
            <a href="student-details.php?id=${s.id}" class="btn-action btn-action-view" title="View full profile"><i class="bi bi-eye"></i></a>
            <a href="add-student.php?edit=${s.id}" class="btn-action btn-action-edit" title="Edit student"><i class="bi bi-pencil"></i></a>
            <a href="card-management.php?student=${s.id}" class="btn-action btn-action-card" title="Manage card"><i class="bi bi-credit-card"></i></a>
            ${s.registrationStatus === 'pending' ? `<button class="btn-action btn-action-view" onclick="reviewRegistration(${s.id},'approved')" title="Approve registration"><i class="bi bi-check-circle"></i></button><button class="btn-action btn-action-delete" onclick="reviewRegistration(${s.id},'rejected')" title="Reject registration"><i class="bi bi-x-circle"></i></button>` : ''}
            ${['not-started','rejected'].includes(s.registrationStatus) ? `<button class="btn-action btn-action-view" onclick="createRegistrationInvitation(${s.id})" title="Create registration invitation"><i class="bi bi-send"></i></button>` : ''}
            <button class="btn-action btn-action-delete" onclick="confirmDelete(${s.id})" title="Delete"><i class="bi bi-trash3"></i></button>
          </div>
        </td>
      </tr>`;
  }).join('');

  buildPagination('students-pagination', total, perPage, currentPage, 'goToPage');
}

async function renderStats() {
  try {
    const res = await API.students.list({ page: 1, perPage: 100, sort: 'reg_no' });
    const all = Array.isArray(res.data) ? res.data : Object.values(res.data || {}); // FIX
    _statTotals.students = (res.meta && res.meta.total) || all.length;
    _statTotals.activeStudents = all.filter(s => s.status === 'Active').length;
    _statTotals.graduated = all.filter(s => s.status === 'Graduated').length;
    _statTotals.other = Math.max(0, _statTotals.students - _statTotals.activeStudents - _statTotals.graduated);
  } catch (e) { Toast.error('Could not load student statistics', e.message); }
  const stats = [
    { label:'Total', value:_statTotals.students || total, icon:'bi-people-fill', cls:'stat-blue' },
    { label:'Active', value:_statTotals.activeStudents, icon:'bi-person-check-fill', cls:'stat-teal' },
    { label:'Graduated', value:_statTotals.graduated, icon:'bi-mortarboard-fill', cls:'stat-green' },
    { label:'Inactive/Other', value:_statTotals.other || 0, icon:'bi-person-x-fill', cls:'stat-orange' },
  ];
  document.getElementById('student-stats-row').innerHTML = stats.map(s => `
    <div class="col-6 col-md-3">
      <div class="stat-card ${s.cls}">
        <div class="stat-icon"><i class="bi ${s.icon}"></i></div>
        <div class="stat-value">${s.value}</div>
        <div class="stat-label">${s.label}</div>
      </div>
    </div>`).join('');
}

function toggleSelect(id, checked) {
  if (checked) selectedIds.add(id); else selectedIds.delete(id);
  updateBulkBar();
}

function toggleSelectAll(checkbox) {
  document.querySelectorAll('.row-check').forEach(c => { c.checked = checkbox.checked; toggleSelect(Number(c.value), checkbox.checked); });
}

function updateBulkBar() {
  const bar = document.getElementById('bulk-bar');
  const count = document.getElementById('bulk-count');
  if (selectedIds.size > 0) { bar.style.display = 'flex'; count.textContent = selectedIds.size; }
  else bar.style.display = 'none';
}

function clearSelection() {
  selectedIds.clear();
  document.querySelectorAll('.row-check').forEach(c => c.checked = false);
  const sa = document.getElementById('select-all'); if (sa) sa.checked = false;
  updateBulkBar();
}

function bulkGenerateCards() {
  window.location.href = `bulk-generation.php?students=${Array.from(selectedIds).join(',')}`;
}

let deleteTargetId = null;
function confirmDelete(id) {
  deleteTargetId = id;
  const s = document.querySelector(`.row-check[value="${id}"]`)?.closest('tr');
  document.getElementById('delete-student-name').textContent =
    (s ? s.querySelector('.student-name').textContent + ' ' : '') + '(student #' + id + ')';
  new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

document.getElementById('confirm-delete-btn').addEventListener('click', async () => {
  if (!deleteTargetId) return;
  const btn = document.getElementById('confirm-delete-btn');
  btn.disabled = true;
  try {
    await API.students.delete(deleteTargetId);
    bootstrap.Modal.getInstance(document.getElementById('deleteModal'))?.hide();
    Toast.success('Student deleted successfully.');
    await loadStudents();
    await renderStats();
  } catch (e) {
    if (e.status === 409) {
      bootstrap.Modal.getInstance(document.getElementById('deleteModal'))?.hide();
      Toast.warning('Cannot delete', e.message);
    } else {
      Toast.error('Delete failed', e.message);
    }
  } finally {
    btn.disabled = false;
    deleteTargetId = null;
  }
});

async function createRegistrationInvitation(studentId) {
  try {
    const r = await API.students.createRegistrationInvitation(studentId);
    const token = r.data.token;
    const url = new URL('../register.php', window.location.href);
    url.searchParams.set('regNo', r.data.regNo);
    url.searchParams.set('token', token);
    document.getElementById('registration-invite-link').value = url.href;
    document.getElementById('registration-invite-code').value = token;
    new bootstrap.Modal(document.getElementById('registrationInviteModal')).show();
    await loadStudents();
  } catch(e) { Toast.error('Could not create registration invitation', e.message); }
}

async function copyRegistrationInvite() {
  const field = document.getElementById('registration-invite-link');
  try {
    await navigator.clipboard.writeText(field.value);
    Toast.success('Invitation link copied.');
  } catch(e) {
    field.select();
    Toast.info('Select and copy the invitation link.');
  }
}

async function reviewRegistration(studentId, decision) {
  const adminResponse = decision === 'rejected' ? (prompt('Reason for rejecting this registration:') || '').trim() : '';
  if (decision === 'rejected' && !adminResponse) { Toast.warning('A rejection reason is required.'); return; }
  try {
    await API.students.reviewRegistration(studentId, decision, adminResponse);
    Toast.success('Student registration ' + decision + '. The student has been notified.');
    await loadStudents();
    await renderStats();
  } catch(e) { Toast.error('Could not review student registration', e.message); }
}

function exportStudentsCSV() {
  window.location.href = API_BASE + '/reports/export?type=students';
  Toast.success('Export started', 'rp-huye students CSV');
}
</script>
</body>
</html>