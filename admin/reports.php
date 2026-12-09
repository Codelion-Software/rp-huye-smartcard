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
  <title>Reports � RP Huye SmartCard</title>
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
      <div class="nav-section-label">Students</div><div class="nav-item-wrapper"><a href="students.php" class="nav-link-rp"><i class="nav-icon bi bi-people-fill"></i><span class="nav-label">All Students</span></a></div>
      <div class="nav-section-label">Academic</div><div class="nav-item-wrapper"><a href="departments.php" class="nav-link-rp"><i class="nav-icon bi bi-building"></i><span class="nav-label">Departments</span></a></div><div class="nav-item-wrapper"><a href="add-department.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-fill"></i><span class="nav-label">Add Department</span></a></div><div class="nav-item-wrapper"><a href="programmes.php" class="nav-link-rp"><i class="nav-icon bi bi-mortarboard-fill"></i><span class="nav-label">Programmes</span></a></div><div class="nav-item-wrapper"><a href="add-programme.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-dotted"></i><span class="nav-label">Add Programme</span></a></div><div class="nav-item-wrapper"><a href="academics.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar3"></i><span class="nav-label">Academic Years</span></a></div><div class="nav-item-wrapper"><a href="add-academic-year.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar-plus"></i><span class="nav-label">Add Academic Year</span></a></div><div class="nav-item-wrapper"><a href="add-level.php" class="nav-link-rp"><i class="nav-icon bi bi-layers"></i><span class="nav-label">Add Level</span></a></div>
      <div class="nav-section-label">ID Cards</div><div class="nav-item-wrapper"><a href="card-management.php" class="nav-link-rp"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div><div class="nav-item-wrapper"><a href="card-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs">0</span></a></div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="card-info-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-person-lines-fill"></i><span class="nav-label">Info Requests</span><span class="nav-badge" id="badge-info-reqs" style="background:var(--rp-purple)">0</span></a></div>
      <div class="nav-section-label">Management</div><div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div><div class="nav-item-wrapper"><a href="reports.php" class="nav-link-rp active"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div><div class="nav-item-wrapper"><a href="activity-logs.php" class="nav-link-rp"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div><div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer"><div class="sidebar-user"><div class="user-avatar" id="sidebar-avatar">SA</div><div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Admin</div></div></div></div>
  </nav>

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb"><a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span><span class="tb-current">Reports</span></div>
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
        <div class="page-title-block"><h4><i class="bi bi-graph-up-arrow me-2 text-rp-blue"></i>Reports &amp; Analytics</h4><p>Comprehensive reports for student registration, card generation and requests</p></div>
        <div class="d-flex gap-2">
          <button class="btn btn-sm btn-light border" onclick="exportCurrentReport()"><i class="bi bi-download me-1"></i>Export CSV</button>
          <button class="btn btn-sm btn-light border" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print</button>
        </div>
      </div>

      <!-- Summary Stats -->
      <div class="row g-3 mb-4" id="report-stats-row"></div>

      <!-- Filters -->
      <div class="bg-white rounded-3 border p-3 mb-4" style="border-color:var(--border-light)!important">
        <div class="row g-3 align-items-end">
          <div class="col-md-3"><label class="form-label small fw-600">Report Type</label>
            <select class="form-select" id="report-type" onchange="renderReport()">
              <option value="students-dept">Students by Department</option>
              <option value="students-prog">Students by Programme</option>
              <option value="students-year">Students by Academic Year</option>
              <option value="students-status">Students by Status</option>
              <option value="cards-status">Cards by Status</option>
              <option value="requests-type">Requests by Type</option>
            </select>
          </div>
          <div class="col-md-3"><label class="form-label small fw-600">Department Filter</label>
            <select class="form-select" id="report-dept" onchange="renderReport()"><option value="">All Departments</option></select>
          </div>
          <div class="col-md-3"><label class="form-label small fw-600">Academic Year</label>
            <select class="form-select" id="report-year" onchange="renderReport()"><option value="">All Years</option></select>
          </div>
          <div class="col-md-3"><button class="btn btn-light border w-100" onclick="clearReportFilters()"><i class="bi bi-x-circle me-1"></i>Clear Filters</button></div>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-lg-7">
          <div class="chart-card">
            <div class="chart-header"><div><h6 class="chart-title" id="report-chart-title">Report</h6></div></div>
            <canvas id="reportChart" height="110"></canvas>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="chart-card">
            <div class="chart-header"><div><h6 class="chart-title">Distribution</h6></div></div>
            <canvas id="reportPie" height="150"></canvas>
          </div>
        </div>
        <div class="col-12">
          <div class="table-card">
            <div class="table-card-header"><h6 id="report-table-title">Report Data</h6></div>
            <div class="table-responsive">
              <table class="rp-table" id="report-data-table">
                <thead id="report-thead"></thead>
                <tbody id="report-tbody"></tbody>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script><script src="../js/auth.js"></script><script src="../js/app.js"></script>
<script>
// Guard loaded asynchronously in DOMContentLoaded – see bottom of script
let barChart, pieChart;
const palette = ['#1565C0','#00897B','#43A047','#F9A825','#E53935','#7B1FA2','#F57C00','#0288D1'];

document.addEventListener('DOMContentLoaded', () => {
  const deptSel = document.getElementById('report-dept');
  Storage.getDepts().forEach(d => deptSel.add(new Option(d.code+' � '+d.name.split(' ').slice(0,3).join(' '), d.id)));
  const yearSel = document.getElementById('report-year');
  Storage.getAcademics().years.forEach(y => yearSel.add(new Option(y.label, y.id)));
  renderStats();
  renderReport();
});

function renderStats() {
  const students = Storage.getStudents();
  const cards    = Storage.getCards();
  const requests = Storage.getRequests();
  const stats = [
    { label:'Total Students',    value:students.length, icon:'bi-people-fill', cls:'stat-blue' },
    { label:'Total Cards',       value:cards.length,    icon:'bi-credit-card-2-front-fill', cls:'stat-teal' },
    { label:'Active Cards',      value:cards.filter(c=>c.status==='active').length, icon:'bi-shield-check-fill', cls:'stat-green' },
    { label:'Total Requests',    value:requests.length, icon:'bi-inbox-fill', cls:'stat-yellow' },
  ];
  document.getElementById('report-stats-row').innerHTML = stats.map(s=>`<div class="col-6 col-md-3"><div class="stat-card ${s.cls}"><div class="stat-icon"><i class="bi ${s.icon}"></i></div><div class="stat-value">${s.value}</div><div class="stat-label">${s.label}</div></div></div>`).join('');
}

function getFilteredStudents() {
  const dept = document.getElementById('report-dept').value;
  const year = document.getElementById('report-year').value;
  return Storage.getStudents().filter(s => (!dept||s.deptId===dept) && (!year||s.academicYear===year));
}

function renderReport() {
  const type = document.getElementById('report-type').value;
  const students = getFilteredStudents();
  const cards    = Storage.getCards();
  const requests = Storage.getRequests();

  let labels = [], values = [], tableData = [], thead = '', title = '';

  switch (type) {
    case 'students-dept': {
      title = 'Students by Department';
      Storage.getDepts().forEach(d => {
        const count = students.filter(s=>s.deptId===d.id).length;
        labels.push(d.code); values.push(count);
        tableData.push([d.code, d.name, count, Storage.getProgs().filter(p=>p.deptId===d.id).length]);
      });
      thead = '<tr><th>Code</th><th>Department</th><th>Students</th><th>Programmes</th></tr>';
      break;
    }
    case 'students-prog': {
      title = 'Students by Programme';
      Storage.getProgs().forEach(p => {
        const count = students.filter(s=>s.progId===p.id).length;
        labels.push(p.code); values.push(count);
        tableData.push([p.code, p.name, Storage.getDeptName(p.deptId).split(' ').slice(0,2).join(' '), count]);
      });
      thead = '<tr><th>Code</th><th>Programme</th><th>Department</th><th>Students</th></tr>';
      break;
    }
    case 'students-year': {
      title = 'Students by Academic Year';
      Storage.getAcademics().years.forEach(y => {
        const count = students.filter(s=>s.academicYear===y.id).length;
        labels.push(y.label); values.push(count);
        tableData.push([y.label, count, y.current?'Current':'']);
      });
      thead = '<tr><th>Year</th><th>Students</th><th>Current</th></tr>';
      break;
    }
    case 'students-status': {
      title = 'Students by Status';
      ['Active','Inactive','Suspended','Graduated','Deferred'].forEach(st => {
        const count = students.filter(s=>s.status===st).length;
        labels.push(st); values.push(count);
        tableData.push([st, count, students.length ? Math.round((count/students.length)*100)+'%' : '0%']);
      });
      thead = '<tr><th>Status</th><th>Count</th><th>Percentage</th></tr>';
      break;
    }
    case 'cards-status': {
      title = 'Cards by Status';
      ['active','expired','deactivated','lost','replaced'].forEach(st => {
        const count = cards.filter(c=>c.status===st).length;
        labels.push(st.charAt(0).toUpperCase()+st.slice(1)); values.push(count);
        tableData.push([st, count]);
      });
      thead = '<tr><th>Status</th><th>Count</th></tr>';
      break;
    }
    case 'requests-type': {
      title = 'Card Requests by Type';
      const typeLabels = { 'first-time':'First Card','lost':'Lost','damaged':'Damaged','correction':'Correction','expired':'Expired' };
      Object.entries(typeLabels).forEach(([key, label]) => {
        const count = requests.filter(r=>r.type===key).length;
        labels.push(label); values.push(count);
        tableData.push([label, count, requests.filter(r=>r.type===key&&r.status==='completed').length]);
      });
      thead = '<tr><th>Type</th><th>Total</th><th>Completed</th></tr>';
      break;
    }
  }

  document.getElementById('report-chart-title').textContent = title;
  document.getElementById('report-table-title').textContent  = title;
  document.getElementById('report-thead').innerHTML = thead;
  document.getElementById('report-tbody').innerHTML = tableData.map(row=>`<tr>${row.map(c=>`<td style="font-size: 0.775rem">${escHtml(String(c))}</td>`).join('')}</tr>`).join('');

  renderCharts(labels, values, palette);
}

function renderCharts(labels, values, colors) {
  if (barChart) barChart.destroy();
  if (pieChart) pieChart.destroy();

  const barCtx = document.getElementById('reportChart')?.getContext('2d');
  if (barCtx) barChart = new Chart(barCtx, {
    type:'bar',
    data:{ labels, datasets:[{ data:values, backgroundColor: colors.slice(0,labels.length), borderRadius:6, borderSkipped:false }] },
    options:{ responsive:true, plugins:{legend:{display:false}}, scales:{ x:{grid:{display:false},ticks:{font:{size:10}}}, y:{beginAtZero:true,grid:{color:'rgba(0,0,0,0.04)'},ticks:{font:{size:10},stepSize:1}} } }
  });

  const pieCtx = document.getElementById('reportPie')?.getContext('2d');
  if (pieCtx) pieChart = new Chart(pieCtx, {
    type:'doughnut',
    data:{ labels, datasets:[{ data:values, backgroundColor:colors.slice(0,labels.length), borderWidth:2, borderColor:'#fff' }] },
    options:{ responsive:true, cutout:'60%', plugins:{legend:{position:'bottom',labels:{font:{size:10},boxWidth:10,padding:8}}} }
  });
}

function clearReportFilters() {
  document.getElementById('report-dept').value = '';
  document.getElementById('report-year').value = '';
  renderReport();
}

function exportCurrentReport() {
  exportTableToCSV('report-data-table', `rp-report-${document.getElementById('report-type').value}.csv`);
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
