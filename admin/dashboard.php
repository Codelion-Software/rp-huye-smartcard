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
  <title>Dashboard � RP Huye SmartCard Admin</title>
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

<!-- Page Loader -->
<!-- loader removed -->

<!-- Sidebar Backdrop (mobile) -->
<div class="sidebar-backdrop"></div>

<div class="admin-wrapper">

  <!-- --------------------------------------
       SIDEBAR
  -------------------------------------- -->
  <nav class="sidebar" id="sidebar">
    <!-- Brand -->
    <div class="sidebar-brand">
      <div class="brand-logo">
        <img data-rp-logo src="" alt="RP" class="rp-logo-img rp-logo-nav" style="width:36px;height:36px"><span class="brand-initials" style="display:none">RP</span>
      </div>
      <div class="brand-text">
        <div class="brand-name">RP SmartCard</div>
        <div class="brand-sub">Admin Panel</div>
      </div>
    </div>

    <!-- Navigation -->
    <div class="sidebar-nav">
      <!-- Dashboard -->
      <div class="nav-section-label">Main</div>
      <div class="nav-item-wrapper">
        <a href="dashboard.php" class="nav-link-rp active">
          <i class="nav-icon bi bi-speedometer2"></i>
          <span class="nav-label">Dashboard</span>
        </a>
      </div>

      <!-- Students -->
      <div class="nav-section-label">Students</div>
      <div class="nav-item-wrapper">
        <a href="students.php" class="nav-link-rp">
          <i class="nav-icon bi bi-people-fill"></i>
          <span class="nav-label">All Students</span>
          <span class="nav-badge" id="badge-total-students">0</span>
        </a>
      </div>
      <div class="nav-item-wrapper">
        <a href="add-student.php" class="nav-link-rp">
          <i class="nav-icon bi bi-person-plus-fill"></i>
          <span class="nav-label">Add Student</span>
        </a>
      </div>

      <!-- Academic -->
      <div class="nav-section-label">Academic</div>
      <div class="nav-item-wrapper">
        <a href="departments.php" class="nav-link-rp">
          <i class="nav-icon bi bi-building"></i>
          <span class="nav-label">Departments</span>
        </a>
      </div><div class="nav-item-wrapper"><a href="add-department.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-fill"></i><span class="nav-label">Add Department</span></a></div>
      <div class="nav-item-wrapper">
        <a href="programmes.php" class="nav-link-rp">
          <i class="nav-icon bi bi-mortarboard-fill"></i>
          <span class="nav-label">Programmes</span>
        </a>
      </div><div class="nav-item-wrapper"><a href="add-programme.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-dotted"></i><span class="nav-label">Add Programme</span></a></div>
      <div class="nav-item-wrapper">
        <a href="academics.php" class="nav-link-rp">
          <i class="nav-icon bi bi-calendar3"></i>
          <span class="nav-label">Academic Years</span>
        </a>
      </div><div class="nav-item-wrapper"><a href="add-academic-year.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar-plus"></i><span class="nav-label">Add Academic Year</span></a></div><div class="nav-item-wrapper"><a href="add-level.php" class="nav-link-rp"><i class="nav-icon bi bi-layers"></i><span class="nav-label">Add Level</span></a></div>

      <!-- Cards -->
      <div class="nav-section-label">ID Cards</div>
      <div class="nav-item-wrapper">
        <a href="card-management.php" class="nav-link-rp">
          <i class="nav-icon bi bi-credit-card-2-front-fill"></i>
          <span class="nav-label">Card Management</span>
        </a>
      </div>
      <div class="nav-item-wrapper">
        <a href="bulk-generation.php" class="nav-link-rp">
          <i class="nav-icon bi bi-stack"></i>
          <span class="nav-label">Bulk Generation</span>
        </a>
      </div>
      <div class="nav-item-wrapper">
        <a href="card-requests.php" class="nav-link-rp">
          <i class="nav-icon bi bi-inbox-fill"></i>
          <span class="nav-label">Card Requests</span>
          <span class="nav-badge" id="badge-pending-reqs">0</span>
        </a>
      </div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="card-info-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-person-lines-fill"></i><span class="nav-label">Info Requests</span><span class="nav-badge" id="badge-info-reqs" style="background:var(--rp-purple)">0</span></a></div>
      <div class="nav-item-wrapper">
        <a href="qr-verification.php" class="nav-link-rp">
          <i class="nav-icon bi bi-qr-code-scan"></i>
          <span class="nav-label">QR Verification</span>
        </a>
      </div>

      <!-- Management -->
      <div class="nav-section-label">Management</div>
      <div class="nav-item-wrapper">
        <a href="notifications.php" class="nav-link-rp">
          <i class="nav-icon bi bi-bell-fill"></i>
          <span class="nav-label">Notifications</span>
          <span class="nav-badge" id="badge-notif-count" style="background:var(--rp-red)">0</span>
        </a>
      </div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div>
      <div class="nav-item-wrapper">
        <a href="reports.php" class="nav-link-rp">
          <i class="nav-icon bi bi-graph-up-arrow"></i>
          <span class="nav-label">Reports</span>
        </a>
      </div>
      <div class="nav-item-wrapper">
        <a href="activity-logs.php" class="nav-link-rp">
          <i class="nav-icon bi bi-clock-history"></i>
          <span class="nav-label">Activity Logs</span>
        </a>
      </div>
      <div class="nav-item-wrapper">
        <a href="settings.php" class="nav-link-rp">
          <i class="nav-icon bi bi-gear-fill"></i>
          <span class="nav-label">Settings</span>
        </a>
      </div>

      <!-- Student Portal Link -->
      <div class="nav-section-label">Portal</div>
      <div class="nav-item-wrapper">
        <a href="../student/dashboard.php" class="nav-link-rp" target="_blank">
          <i class="nav-icon bi bi-box-arrow-up-right"></i>
          <span class="nav-label">Student Portal</span>
        </a>
      </div>
    </div>

    <!-- Footer user info -->
    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="user-avatar" id="sidebar-avatar">SA</div>
        <div class="user-info">
          <div class="user-name" id="sidebar-user-name">Admin</div>
          <div class="user-role" id="sidebar-user-role">Administrator</div>
        </div>
      </div>
    </div>
  </nav>

  <!-- --------------------------------------
       MAIN CONTENT
  -------------------------------------- -->
  <div class="main-content" id="main-content">

    <!-- Top Bar -->
    <header class="topbar">
      <button class="topbar-toggle" title="Toggle sidebar">
        <i class="bi bi-list"></i>
      </button>
      <div class="topbar-breadcrumb">
        <span>RP Huye SmartCard</span>
        <span class="tb-sep">/</span>
        <span class="tb-current">Dashboard</span>
      </div>
      <div class="topbar-spacer"></div>
      <div class="topbar-actions">
        <select class="topbar-year-select" id="topbar-year"></select>

        <!-- Notifications -->
        <div class="dropdown">
          <button class="topbar-btn" data-bs-toggle="dropdown" title="Notifications" style="position:relative">
            <i class="bi bi-bell-fill"></i>
            <span class="notif-badge" id="topbar-notif-badge">0</span>
          </button>
          <div class="dropdown-menu dropdown-menu-end notif-dropdown p-0" id="notif-dropdown-items"></div>
        </div>

        <!-- User menu -->
        <div class="dropdown">
          <div class="topbar-user" data-bs-toggle="dropdown">
            <div class="avatar avatar-sm bg-rp-blue text-white" id="topbar-user-avatar">SA</div>
            <div class="d-none d-md-block">
              <div class="user-name" id="topbar-user-name">Admin</div>
              <div class="user-role-label" id="topbar-user-role">Role</div>
            </div>
            <i class="bi bi-chevron-down ms-1 text-muted" style="font-size: 0.6rem"></i>
          </div>
          <ul class="dropdown-menu dropdown-menu-end shadow" style="min-width:200px;border:none;border-radius:0.75rem">
            <li><h6 class="dropdown-header" id="user-menu-name">Admin User</h6></li>
            <li><a class="dropdown-item" href="settings.php"><i class="bi bi-person-circle me-2"></i>My Profile</a></li>
            <li><a class="dropdown-item" href="settings.html#security"><i class="bi bi-lock me-2"></i>Change Password</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="../student/dashboard.php" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i>Student Portal</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="#" data-action="logout"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
          </ul>
        </div>
      </div>
    </header>

    <!-- Content Area -->
    <main class="content-area">

      <!-- Page Header -->
      <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div>
          <h4 class="mb-0 fw-700" id="welcome-heading">Welcome back, Admin!</h4>
          <p class="text-muted mb-0" style="font-size: 0.725rem" id="dashboard-date">Loading�</p>
        </div>
        <div class="d-flex gap-2">
          <button class="btn btn-sm btn-light border" onclick="resetDemoData()" title="Reset demo data">
            <i class="bi bi-arrow-clockwise me-1"></i>Reset Data
          </button>
          <a href="add-student.php" class="btn btn-sm text-white" style="background:var(--rp-blue)">
            <i class="bi bi-person-plus me-1"></i>Add Student
          </a>
          <a href="card-management.php" class="btn btn-sm" style="background:var(--rp-teal);color:white">
            <i class="bi bi-credit-card me-1"></i>Generate Card
          </a>
        </div>
      </div>

      <!-- -- STATISTICS ROW -- -->
      <div class="row g-3 mb-4" id="stats-row">
        <!-- loaded by JS -->
      </div>

      <!-- -- CHARTS ROW -- -->
      <div class="row g-3 mb-4">
        <div class="col-lg-8">
          <div class="chart-card">
            <div class="chart-header">
              <div>
                <h6 class="chart-title">Student Registration Trend</h6>
                <p class="chart-subtitle">Monthly registrations this academic year</p>
              </div>
              <select class="form-select form-select-sm" style="width:auto" id="trend-year-sel" onchange="renderTrendChart()"></select>
            </div>
            <canvas id="chartTrend" height="55"></canvas>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="chart-card">
            <div class="chart-header">
              <div>
                <h6 class="chart-title">Students by Department</h6>
                <p class="chart-subtitle">Distribution across departments</p>
              </div>
            </div>
            <canvas id="chartDept" height="120"></canvas>
          </div>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-lg-6">
          <div class="chart-card">
            <div class="chart-header">
              <div>
                <h6 class="chart-title">Card Generation Statistics</h6>
                <p class="chart-subtitle">Cards by status</p>
              </div>
            </div>
            <canvas id="chartCards" height="85"></canvas>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="chart-card">
            <div class="chart-header">
              <div>
                <h6 class="chart-title">Students by Academic Level</h6>
                <p class="chart-subtitle">Current enrolment per level</p>
              </div>
            </div>
            <canvas id="chartLevel" height="85"></canvas>
          </div>
        </div>
      </div>

      <!-- -- BOTTOM ROW -- -->
      <div class="row g-3">

        <!-- Recent Students -->
        <div class="col-xl-7">
          <div class="table-card">
            <div class="table-card-header">
              <h6>Recent Student Registrations</h6>
              <a href="students.php" class="btn btn-sm btn-light border">View All <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
            <div class="table-responsive">
              <table class="rp-table" id="recent-students-table">
                <thead>
                  <tr>
                    <th>Student</th>
                    <th>Reg No</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Card</th>
                  </tr>
                </thead>
                <tbody id="recent-students-body"></tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Right Column -->
        <div class="col-xl-5">
          <!-- Quick Actions -->
          <div class="bg-white rounded-3 border p-3 mb-3" style="border-color:var(--border-light)!important">
            <h6 class="fw-700 mb-3" style="font-size: 0.825rem">Quick Actions</h6>
            <div class="quick-actions">
              <a href="add-student.php" class="quick-action-btn">
                <div class="qa-icon"><i class="bi bi-person-plus-fill"></i></div>
                <div class="qa-label">Add Student</div>
              </a>
              <a href="card-management.php" class="quick-action-btn">
                <div class="qa-icon"><i class="bi bi-credit-card-2-front-fill"></i></div>
                <div class="qa-label">Generate Card</div>
              </a>
              <a href="card-requests.php" class="quick-action-btn">
                <div class="qa-icon"><i class="bi bi-inbox-fill"></i></div>
                <div class="qa-label">Card Requests</div>
              </a>
              <a href="student-updates.php" class="quick-action-btn">
                <div class="qa-icon"><i class="bi bi-person-check-fill"></i></div>
                <div class="qa-label">Approvals</div>
              </a>
              <a href="qr-verification.php" class="quick-action-btn">
                <div class="qa-icon"><i class="bi bi-qr-code-scan"></i></div>
                <div class="qa-label">Verify QR</div>
              </a>
              <a href="bulk-generation.php" class="quick-action-btn">
                <div class="qa-icon"><i class="bi bi-stack"></i></div>
                <div class="qa-label">Bulk Generate</div>
              </a>
              <a href="reports.php" class="quick-action-btn">
                <div class="qa-icon"><i class="bi bi-graph-up-arrow"></i></div>
                <div class="qa-label">Reports</div>
              </a>
              <a href="notifications.php" class="quick-action-btn">
                <div class="qa-icon"><i class="bi bi-bell-fill"></i></div>
                <div class="qa-label">Notify</div>
              </a>
              <a href="departments.php" class="quick-action-btn">
                <div class="qa-icon"><i class="bi bi-building"></i></div>
                <div class="qa-label">Departments</div>
              </a>
            </div>
          </div>

          <!-- Pending Requests -->
          <div class="table-card mb-3">
            <div class="table-card-header">
              <h6>Pending Card Requests</h6>
              <a href="card-requests.php" class="btn btn-sm btn-light border">View All</a>
            </div>
            <div id="pending-requests-list"></div>
          </div>
        </div>

                <!-- Payment Status Panel -->
        <div class="col-12" id="payment-status-panel">
          <div class="table-card">
            <div class="table-card-header">
              <h6><i class="bi bi-credit-card-fill me-2 text-rp-blue"></i>Student Card Payment Status</h6>
              <div class="table-actions">
                <div class="search-box"><i class="bi bi-search search-icon"></i><input type="text" class="form-control" id="pay-search" placeholder="Search student..." oninput="filterPaymentTable()"></div>
                <select class="form-select form-select-sm" id="pay-filter" onchange="filterPaymentTable()" style="width:auto">
                  <option value="">All</option><option value="paid">Paid</option><option value="unpaid">Not Paid</option>
                </select>
              </div>
            </div>
            <div class="table-responsive">
              <table class="rp-table" id="pay-table">
                <thead><tr><th>Student</th><th>Reg No</th><th>Department</th><th>Payment</th><th>Amount</th><th>Method</th><th>Paid On</th><th>Card</th></tr></thead>
                <tbody id="pay-tbody"></tbody>
              </table>
            </div>
            <div id="pay-pagination"></div>
          </div>
        </div>

        <!-- Activity Log -->
        <div class="col-12">
          <div class="table-card">
            <div class="table-card-header">
              <h6>Recent Activity</h6>
              <a href="activity-logs.php" class="btn btn-sm btn-light border">View Full Log <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
            <div class="p-3">
              <ul class="activity-timeline" id="activity-timeline"></ul>
            </div>
          </div>
        </div>

      </div>
      <!-- end bottom row -->
      <!-- Payment Status Row -->
      <div class="row g-3 mt-0">
        <div class="col-12">
          <div class="table-card">
            <div class="table-card-header">
              <h6><i class="bi bi-credit-card-fill"></i>Student Card Payment Status</h6>
              <div class="table-actions">
                <div class="search-box">
                  <i class="bi bi-search search-icon"></i>
                  <input type="text" class="form-control" id="search-pay-dash" placeholder="Search student…" oninput="filterPayDash()">
                </div>
                <select class="form-select form-select-sm" id="filter-pay-status" onchange="filterPayDash()" style="width:auto">
                  <option value="">All</option>
                  <option value="paid">Paid</option>
                  <option value="unpaid">Not Paid</option>
                </select>
              </div>
            </div>
            <div class="table-responsive">
              <table class="rp-table" id="payment-status-table">
                <thead><tr><th>Student</th><th>Reg No</th><th>Department</th><th>Payment Ref</th><th>Method</th><th>Paid On</th><th>Status</th><th>Action</th></tr></thead>
                <tbody id="pay-dash-tbody"></tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </main>
    <!-- end content-area -->

  </div>
  <!-- end main-content -->
</div>

<button id="back-to-top" title="Back to top"><i class="bi bi-chevron-up"></i></button>
<div class="toast-container"></div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script>
<script src="../js/auth.js"></script>
<script src="../js/app.js"></script>
<script src="../js/mailer.js"></script>
<script src="../js/notifications.js"></script>

<script>
/* Admin Dashboard – single API call, lazy charts */
let _dashUser = null, _dashData = {};

(async () => {
  _dashUser = await Auth.requireAdmin();
  if (!_dashUser) return;
  // Welcome greeting
  const hour = new Date().getHours();
  const g = hour < 12 ? 'Good morning' : hour < 17 ? 'Good afternoon' : 'Good evening';
  const ne = document.getElementById('welcome-heading');
  if (ne) ne.textContent = `${g}, ${(_dashUser.name||'Admin').split(' ')[0]}!`;
  const de = document.getElementById('dashboard-date');
  if (de) de.textContent = new Date().toLocaleDateString('en-GB',{weekday:'long',day:'numeric',month:'long',year:'numeric'});
  // Show loading skeletons
  const row = document.getElementById('stats-row');
  if (row) row.innerHTML = Array(9).fill('<div class="col-6 col-md-3 col-xl-3"><div class="stat-card stat-blue" style="opacity:0.3"><div class="stat-value">…</div><div class="stat-label">Loading</div></div></div>').join('');
  try {
    const res = await API.reports.dashboard();
    _dashData = res.data || {};
    const t = _dashData.totals || {};
    renderStats(t);
    renderActivityTimeline(_dashData.recentActivity || []);
    renderPendingRequests(t);
    renderRecentStudents();
    setTimeout(() => {
      const c = _dashData.charts || {};
      if (c.monthlyCards) renderTrendChart(c.monthlyCards);
      if (c.studentsByDepartment) renderDeptChart(c.studentsByDepartment);
      if (c.cardsByStatus) renderCardChart(c.cardsByStatus, t.noCardStudents||0);
      if (c.levelDistribution) renderLevelChart(c.levelDistribution);
      renderPaymentDash(_dashData.paymentStatus || []);
    }, 150);
  } catch(e) {
    if (row) row.innerHTML = `<div class="col-12 mt-3"><div class="alert alert-danger">Dashboard error: ${escHtml(e.message)}</div></div>`;
  }
})();

function renderStats(t) {
  const cards = t.cardsByStatus || {};
  const totalCards = Object.values(cards).reduce((a,b)=>a+Number(b),0);
  const stats = [
    {label:'Total Students',   value:t.students||0,         icon:'bi-people-fill',             cls:'stat-blue',   link:'students.php'},
    {label:'Active Students',  value:t.activeStudents||0,   icon:'bi-person-check-fill',       cls:'stat-teal',   link:'students.php?status=Active'},
    {label:'Cards Generated',  value:totalCards,             icon:'bi-credit-card-2-front-fill',cls:'stat-green',  link:'card-management.php'},
    {label:'Pending Requests', value:t.pendingRequests||0,  icon:'bi-inbox-fill',              cls:'stat-yellow', link:'card-requests.php'},
    {label:'Update Approvals', value:t.pendingUpdates||0,   icon:'bi-pencil-square',           cls:'stat-orange', link:'student-updates.php'},
    {label:'Expired Cards',    value:cards.expired||0,      icon:'bi-clock-history',           cls:'stat-orange', link:'card-management.php?status=expired'},
    {label:'No Card Yet',      value:t.noCardStudents||0,   icon:'bi-credit-card-fill',        cls:'stat-red',    link:'bulk-generation.php'},
    {label:'Active Cards',     value:cards.active||0,       icon:'bi-shield-check-fill',       cls:'stat-blue',   link:'card-management.php?status=active'},
    {label:'Graduated',        value:t.graduated||0,        icon:'bi-mortarboard-fill',        cls:'stat-purple', link:'students.php?status=Graduated'},
  ];
  const row = document.getElementById('stats-row');
  if (!row) return;
  row.innerHTML = stats.map(s=>`
    <div class="col-6 col-sm-6 col-md-3 col-xl-3">
      <a href="${s.link}" class="stat-card ${s.cls} d-block text-decoration-none">
        <div class="stat-icon"><i class="bi ${s.icon}"></i></div>
        <div class="stat-value">${s.value}</div>
        <div class="stat-label">${s.label}</div>
      </a>
    </div>`).join('');
}

async function renderRecentStudents() {
  const tbody = document.getElementById('recent-students-body'); if (!tbody) return;
  try {
    const r = await API.students.list('perPage=6&sort=created_at&order=desc');
    const students = r.data || [];
    if (!students.length) { tbody.innerHTML='<tr><td colspan="5" class="text-center text-muted py-4">No students yet.</td></tr>'; return; }
    tbody.innerHTML = students.map(s=>`<tr>
      <td><div class="student-row-info">
        <div class="avatar avatar-sm" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-weight:700;font-size:0.65rem">${s.photo?`<img src="${escHtml(s.photo)}" alt="">`:escHtml(getInitials(s.fullName))}</div>
        <div><div class="student-name"><a href="student-details.php?id=${s.id}" style="color:var(--text-dark);text-decoration:none">${escHtml(s.fullName)}</a></div><div class="student-id">${escHtml(s.regNo)}</div></div>
      </div></td>
      <td>${escHtml(s.regNo)}</td>
      <td style="font-size:0.7rem">${escHtml((s.deptName||'').split(' ').slice(0,3).join(' '))}</td>
      <td>${statusBadge(s.status)}</td>
      <td>${s.cardStatus!=='none'?statusBadge(s.cardStatus):'<span class="badge-status badge-inactive">None</span>'}</td>
    </tr>`).join('');
  } catch(e) { tbody.innerHTML='<tr><td colspan="5" class="text-center text-muted small py-3">Could not load students.</td></tr>'; }
}

function renderPendingRequests(t) {
  const c = document.getElementById('pending-requests-list'); if (!c) return;
  const n = t.pendingRequests || 0;
  c.innerHTML = `<div class="p-3 text-center text-muted small">${n} pending request(s). <a href="card-requests.php">Review them</a></div>`;
}

function renderActivityTimeline(logs) {
  const list = document.getElementById('activity-timeline'); if (!list) return;
  const cc = {student:{icon:'bi-person-fill',bg:'#E3F2FD',col:'#1565C0'},card:{icon:'bi-credit-card-fill',bg:'#E0F2F1',col:'#00897B'},request:{icon:'bi-inbox-fill',bg:'#FFF8E1',col:'#F9A825'},department:{icon:'bi-building',bg:'#F3E5F5',col:'#7B1FA2'},notification:{icon:'bi-bell-fill',bg:'#FFF3E0',col:'#F57C00'}};
  if (!logs.length) { list.innerHTML='<li class="text-muted small">No activity yet.</li>'; return; }
  list.innerHTML = logs.slice(0,8).map(log=>{
    const c = cc[log.category]||cc.student;
    return `<li><div class="act-icon" style="background:${c.bg};color:${c.col}"><i class="bi ${c.icon}"></i></div>
      <div class="act-content"><div class="act-title">${escHtml(log.action)}</div>
      <div class="act-meta">${escHtml(log.target||'')} · <span class="text-muted">${formatTimeAgo(log.createdAt)}</span> by ${escHtml(log.adminName||'System')}</div></div></li>`;
  }).join('');
}

let trendChart, deptChart, cardChart, levelChart;
function renderTrendChart(mc) {
  const ctx=document.getElementById('chartTrend')?.getContext('2d'); if(!ctx) return;
  if(trendChart) trendChart.destroy();
  trendChart=new Chart(ctx,{type:'line',data:{labels:mc.labels||[],datasets:[{label:'Cards',data:mc.values||[],fill:true,backgroundColor:'rgba(21,101,192,0.08)',borderColor:'rgba(21,101,192,0.9)',borderWidth:2.5,pointRadius:4,tension:0.4}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{x:{grid:{display:false},ticks:{font:{size:11}}},y:{beginAtZero:true,ticks:{font:{size:11},stepSize:2}}}}});
}
function renderDeptChart(bd) {
  const ctx=document.getElementById('chartDept')?.getContext('2d'); if(!ctx) return;
  if(deptChart) deptChart.destroy();
  deptChart=new Chart(ctx,{type:'doughnut',data:{labels:(bd.labels||[]).map(l=>String(l).split(' ').slice(0,3).join(' ')),datasets:[{data:bd.values||[],backgroundColor:['#1565C0','#00897B','#43A047','#F9A825','#E53935','#7B1FA2'],borderWidth:2,borderColor:'#fff'}]},options:{responsive:true,cutout:'65%',plugins:{legend:{position:'bottom',labels:{font:{size:10},boxWidth:10,padding:8}}}}});
}
function renderCardChart(bs,noCard) {
  const ctx=document.getElementById('chartCards')?.getContext('2d'); if(!ctx) return;
  if(cardChart) cardChart.destroy();
  cardChart=new Chart(ctx,{type:'bar',data:{labels:['Active','Expired','Deactivated','Lost','No Card'],datasets:[{data:[bs.active||0,bs.expired||0,bs.deactivated||0,bs.lost||0,noCard||0],backgroundColor:['#43A047','#F57C00','#9E9E9E','#E53935','#1565C0'],borderRadius:6,borderSkipped:false}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{x:{grid:{display:false},ticks:{font:{size:10}}},y:{beginAtZero:true,ticks:{font:{size:10},stepSize:1}}}}});
}
function renderLevelChart(bl) {
  const ctx=document.getElementById('chartLevel')?.getContext('2d'); if(!ctx) return;
  if(levelChart) levelChart.destroy();
  levelChart=new Chart(ctx,{type:'bar',data:{labels:bl.labels||[],datasets:[{label:'Students',data:bl.values||[],backgroundColor:'rgba(0,137,123,0.8)',borderRadius:6}]},options:{indexAxis:'y',responsive:true,plugins:{legend:{display:false}},scales:{x:{beginAtZero:true,ticks:{font:{size:10}}},y:{grid:{display:false},ticks:{font:{size:10}}}}}});
}
let _payRows=[];
function renderPaymentDash(rows){_payRows=rows||[];filterPayDash();}
function filterPayDash(){
  const q=(document.getElementById('search-pay-dash')?.value||'').toLowerCase();
  const f=document.getElementById('filter-pay-status')?.value||'';
  const rows=_payRows.filter(r=>(!q||r.studentName.toLowerCase().includes(q)||r.regNo.toLowerCase().includes(q))&&(!f||(f==='paid'&&r.paid)||(f==='unpaid'&&!r.paid)));
  const tbody=document.getElementById('pay-dash-tbody'); if(!tbody) return;
  if(!rows.length){tbody.innerHTML='<tr><td colspan="8" class="text-center text-muted py-3">No students found</td></tr>';return;}
  tbody.innerHTML=rows.slice(0,30).map(r=>`<tr>
    <td><div class="student-row-info"><div class="avatar avatar-sm" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-size:9px;font-weight:700">${escHtml(getInitials(r.studentName))}</div><span style="font-size:11px">${escHtml(r.studentName)}</span></div></td>
    <td style="font-size:10px">${escHtml(r.regNo)}</td>
    <td style="font-size:10px"></td>
    <td style="font-size:10px">${r.refNo?escHtml(r.refNo):'—'}</td>
    <td style="font-size:10px">${r.method?escHtml(r.method):'—'}</td>
    <td style="font-size:10px">${r.paidAt?formatDate(r.paidAt):'—'}</td>
    <td>${r.paid?'<span class="badge-status badge-active">Paid</span>':'<span class="badge-status badge-rejected">Not Paid</span>'}</td>
    <td>${r.paid?'':'<a href="student-details.php?id='+r.studentId+'" class="btn-action btn-action-view"><i class="bi bi-person"></i></a>'}</td>
  </tr>`).join('');
}
</script>
</body>
</html>
