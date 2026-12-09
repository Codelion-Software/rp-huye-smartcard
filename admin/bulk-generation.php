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
  <title>Bulk Card Generation � RP Huye SmartCard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../css/variables.css"><link rel="stylesheet" href="../css/style.css"><link rel="stylesheet" href="../css/components.css"><link rel="stylesheet" href="../css/admin.css"><link rel="stylesheet" href="../css/cards.css"><link rel="stylesheet" href="../css/responsive.css">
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
      <div class="nav-section-label">ID Cards</div><div class="nav-item-wrapper"><a href="card-management.php" class="nav-link-rp"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div><div class="nav-item-wrapper"><a href="bulk-generation.php" class="nav-link-rp active"><i class="nav-icon bi bi-stack"></i><span class="nav-label">Bulk Generation</span></a></div><div class="nav-item-wrapper"><a href="card-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs">0</span></a></div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="card-info-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-person-lines-fill"></i><span class="nav-label">Info Requests</span><span class="nav-badge" id="badge-info-reqs" style="background:var(--rp-purple)">0</span></a></div><div class="nav-item-wrapper"><a href="qr-verification.php" class="nav-link-rp"><i class="nav-icon bi bi-qr-code-scan"></i><span class="nav-label">QR Verification</span></a></div>
      <div class="nav-section-label">Management</div><div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div><div class="nav-item-wrapper"><a href="reports.php" class="nav-link-rp"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div><div class="nav-item-wrapper"><a href="activity-logs.php" class="nav-link-rp"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div><div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer"><div class="sidebar-user"><div class="user-avatar" id="sidebar-avatar">SA</div><div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Admin</div></div></div></div>
  </nav>

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb"><a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span><a href="card-management.php">Cards</a><span class="tb-sep">/</span><span class="tb-current">Bulk Generation</span></div>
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
        <div class="page-title-block"><h4><i class="bi bi-stack me-2 text-rp-blue"></i>Bulk Card Generation</h4><p>Generate student ID cards for multiple students at once</p></div>
        <a href="card-management.php" class="btn btn-sm btn-light border"><i class="bi bi-arrow-left me-1"></i>Single Card</a>
      </div>

      <div class="row g-4">
        <!-- Filter & Selection Panel -->
        <div class="col-xl-5">
          <div class="bg-white rounded-4 border p-3 mb-3" style="border-color:var(--border-light)!important">
            <h6 class="fw-700 mb-3"><i class="bi bi-funnel me-2 text-rp-blue"></i>Filter Students</h6>
            <div class="row g-2">
              <div class="col-6">
                <label class="form-label small">Department</label>
                <select class="form-select form-select-sm" id="bulk-filter-dept" onchange="applyBulkFilters()"><option value="">All Depts</option></select>
              </div>
              <div class="col-6">
                <label class="form-label small">Programme</label>
                <select class="form-select form-select-sm" id="bulk-filter-prog" onchange="applyBulkFilters()"><option value="">All Progs</option></select>
              </div>
              <div class="col-6">
                <label class="form-label small">Academic Year</label>
                <select class="form-select form-select-sm" id="bulk-filter-year" onchange="applyBulkFilters()"><option value="">All Years</option></select>
              </div>
              <div class="col-6">
                <label class="form-label small">Card Status</label>
                <select class="form-select form-select-sm" id="bulk-filter-card" onchange="applyBulkFilters()">
                  <option value="">All</option>
                  <option value="no-card">No Card Yet</option>
                  <option value="expired">Expired Card</option>
                  <option value="has-card">Already Has Card</option>
                </select>
              </div>
            </div>
            <div class="mt-3 d-flex gap-2">
              <button class="btn btn-sm btn-light border" onclick="clearBulkFilters()"><i class="bi bi-x me-1"></i>Clear</button>
              <button class="btn btn-sm text-white ms-auto" style="background:var(--rp-blue)" onclick="selectAllFiltered()"><i class="bi bi-check-all me-1"></i>Select All</button>
              <button class="btn btn-sm btn-light border" onclick="clearBulkSelection()"><i class="bi bi-x-circle me-1"></i>Deselect All</button>
            </div>
          </div>

          <div class="table-card">
            <div class="table-card-header">
              <h6 id="bulk-table-heading">Students</h6>
              <span class="text-muted small"><span id="bulk-selected-count">0</span> selected</span>
            </div>
            <div style="max-height:400px;overflow-y:auto">
              <table class="rp-table" id="bulk-students-table">
                <thead style="position:sticky;top:0;z-index:1"><tr><th><input type="checkbox" id="bulk-select-all-cb" onchange="toggleBulkAll(this)"></th><th>Student</th><th>Card</th></tr></thead>
                <tbody id="bulk-students-tbody"></tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Generation Panel -->
        <div class="col-xl-7">
          <!-- Summary -->
          <div class="bg-white rounded-4 border p-3 mb-3" style="border-color:var(--border-light)!important">
            <h6 class="fw-700 mb-3"><i class="bi bi-info-circle me-2 text-rp-blue"></i>Generation Summary</h6>
            <div class="row g-3" id="bulk-summary-row">
              <div class="col-6"><div class="stat-card stat-blue"><div class="stat-icon"><i class="bi bi-people-fill"></i></div><div class="stat-value" id="sum-selected">0</div><div class="stat-label">Selected</div></div></div>
              <div class="col-6"><div class="stat-card stat-green"><div class="stat-icon"><i class="bi bi-credit-card-2-front-fill"></i></div><div class="stat-value" id="sum-no-card">0</div><div class="stat-label">No Card</div></div></div>
              <div class="col-6"><div class="stat-card stat-orange"><div class="stat-icon"><i class="bi bi-clock-history"></i></div><div class="stat-value" id="sum-expired">0</div><div class="stat-label">Expired Cards</div></div></div>
              <div class="col-6"><div class="stat-card stat-teal"><div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div><div class="stat-value" id="sum-active">0</div><div class="stat-label">Active Cards</div></div></div>
            </div>
            <button class="btn text-white w-100 mt-3 fw-600" id="btn-bulk-generate" style="background:var(--rp-blue)" onclick="startBulkGeneration()" disabled>
              <i class="bi bi-stack me-2"></i>Generate Cards for <span id="btn-generate-count">0</span> Students
            </button>
          </div>

          <!-- Progress -->
          <div class="bulk-progress-panel" id="bulk-progress-panel" style="display:none">
            <h6 class="fw-700 mb-3"><i class="bi bi-gear-fill me-2 text-rp-blue"></i>Generation Progress</h6>
            <div class="progress-rp mb-3" style="height:10px"><div class="progress-bar" id="bulk-progress-bar" style="width:0%;background:var(--rp-blue)"></div></div>
            <div class="text-center text-muted small mb-3" id="bulk-progress-text">0 / 0 cards generated</div>
            <div id="bulk-stages-list"></div>
          </div>

          <!-- Results -->
          <div id="bulk-results-panel" style="display:none">
            <div class="bg-white rounded-4 border p-3" style="border-color:var(--border-light)!important">
              <div class="text-center py-3">
                <div style="width:64px;height:64px;border-radius:50%;background:var(--rp-green-light);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size: 1.5rem;color:var(--rp-green)"><i class="bi bi-check-circle-fill"></i></div>
                <h5 class="fw-700 mb-1">Bulk Generation Complete!</h5>
                <p class="text-muted small" id="bulk-done-msg"></p>
              </div>
              <div class="d-grid gap-2 mt-3">
                <button class="btn text-white" style="background:var(--rp-blue)" onclick="Toast.info('PDF export','Bulk PDF download would generate all cards into one document via jsPDF.')"><i class="bi bi-download me-1"></i>Download All as PDF</button>
                <a href="card-management.php" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Card Management</a>
              </div>
              <div class="table-responsive mt-3">
                <table class="rp-table"><thead><tr><th>Student</th><th>Card No</th><th>Issue Date</th><th>Status</th></tr></thead>
                <tbody id="bulk-result-tbody"></tbody></table>
              </div>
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
// Guard loaded asynchronously in DOMContentLoaded – see bottom of script
let filteredBulkStudents = [];
let selectedBulkIds = new Set();

document.addEventListener('DOMContentLoaded', () => {
  populateBulkFilters();
  applyBulkFilters();

  // Pre-select from URL
  const params = new URLSearchParams(window.location.search);
  if (params.get('students')) {
    params.get('students').split(',').forEach(id => selectedBulkIds.add(id));
    updateBulkSummary();
  }
});

function populateBulkFilters() {
  const deptSel = document.getElementById('bulk-filter-dept');
  Storage.getDepts().forEach(d => deptSel.add(new Option(d.code+' � '+d.name.split(' ').slice(0,3).join(' '), d.id)));
  const progSel = document.getElementById('bulk-filter-prog');
  Storage.getProgs().forEach(p => progSel.add(new Option(p.code+' � '+p.name.split(' ').slice(0,4).join(' '), p.id)));
  const yearSel = document.getElementById('bulk-filter-year');
  Storage.getAcademics().years.forEach(y => yearSel.add(new Option(y.label, y.id)));
}

function applyBulkFilters() {
  const dept = document.getElementById('bulk-filter-dept').value;
  const prog = document.getElementById('bulk-filter-prog').value;
  const year = document.getElementById('bulk-filter-year').value;
  const card = document.getElementById('bulk-filter-card').value;
  filteredBulkStudents = Storage.getStudents().filter(s => {
    if (dept && s.deptId !== dept) return false;
    if (prog && s.progId !== prog) return false;
    if (year && s.academicYear !== year) return false;
    if (card) {
      const hasCard = !!Storage.getCardByStudent(s.id);
      const isExpired = hasCard && Storage.getCardByStudent(s.id)?.status === 'expired';
      if (card === 'no-card' && hasCard && !isExpired) return false;
      if (card === 'expired' && !isExpired) return false;
      if (card === 'has-card' && !hasCard) return false;
    }
    return true;
  });
  renderBulkTable();
}

function clearBulkFilters() {
  ['bulk-filter-dept','bulk-filter-prog','bulk-filter-year','bulk-filter-card'].forEach(id => document.getElementById(id).value='');
  applyBulkFilters();
}

function renderBulkTable() {
  const tbody = document.getElementById('bulk-students-tbody');
  document.getElementById('bulk-table-heading').textContent = `${filteredBulkStudents.length} students`;
  if (!filteredBulkStudents.length) {
    tbody.innerHTML = `<tr><td colspan="3" class="text-center text-muted small py-3">No students match the filter.</td></tr>`;
    return;
  }
  tbody.innerHTML = filteredBulkStudents.map(s => {
    const initials = getInitials(s.fullName);
    const card = Storage.getCardByStudent(s.id);
    const checked = selectedBulkIds.has(s.id) ? 'checked' : '';
    return `
      <tr>
        <td><input type="checkbox" class="bulk-row-check" value="${s.id}" ${checked} onchange="toggleBulkSelect('${s.id}',this.checked)"></td>
        <td>
          <div class="student-row-info">
            <div class="avatar avatar-sm" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-size: 0.6rem;font-weight:700">
              ${s.photo ? `<img src="${s.photo}" alt="" onerror="this.parentElement.textContent='${initials}'">` : initials}
            </div>
            <div><div class="student-name" style="font-size: 0.7rem">${escHtml(s.fullName)}</div><div class="student-id">${s.regNo}</div></div>
          </div>
        </td>
        <td>${card ? statusBadge(card.status) : '<span class="badge-status badge-inactive">None</span>'}</td>
      </tr>`;
  }).join('');
  updateBulkSummary();
}

function toggleBulkSelect(id, checked) {
  if (checked) selectedBulkIds.add(id); else selectedBulkIds.delete(id);
  updateBulkSummary();
}

function toggleBulkAll(cb) {
  filteredBulkStudents.forEach(s => {
    if (cb.checked) selectedBulkIds.add(s.id); else selectedBulkIds.delete(s.id);
  });
  document.querySelectorAll('.bulk-row-check').forEach(c => c.checked = cb.checked);
  updateBulkSummary();
}

function selectAllFiltered()   { filteredBulkStudents.forEach(s => selectedBulkIds.add(s.id));    document.querySelectorAll('.bulk-row-check').forEach(c=>c.checked=true);  updateBulkSummary(); }
function clearBulkSelection()  { filteredBulkStudents.forEach(s => selectedBulkIds.delete(s.id)); document.querySelectorAll('.bulk-row-check').forEach(c=>c.checked=false); updateBulkSummary(); }

function updateBulkSummary() {
  const selected = Array.from(selectedBulkIds).map(id => Storage.getStudent(id)).filter(Boolean);
  const noCard   = selected.filter(s => !Storage.getCardByStudent(s.id)).length;
  const expired  = selected.filter(s => { const c=Storage.getCardByStudent(s.id); return c&&c.status==='expired'; }).length;
  const active   = selected.filter(s => { const c=Storage.getCardByStudent(s.id); return c&&c.status==='active'; }).length;

  document.getElementById('bulk-selected-count').textContent = selectedBulkIds.size;
  document.getElementById('sum-selected').textContent = selected.length;
  document.getElementById('sum-no-card').textContent  = noCard;
  document.getElementById('sum-expired').textContent  = expired;
  document.getElementById('sum-active').textContent   = active;
  document.getElementById('btn-generate-count').textContent = selected.length;
  document.getElementById('btn-bulk-generate').disabled = selected.length === 0;
}

async function startBulkGeneration() {
  const ids = Array.from(selectedBulkIds);
  if (!ids.length) { Toast.warning('No students selected.'); return; }
  const ok = await Confirm.show({ title:'Bulk Card Generation', message:`Generate cards for ${ids.length} selected student(s)? Existing cards will be replaced.`, confirmText:'Generate', type:'info' });
  if (!ok) return;

  document.getElementById('btn-bulk-generate').disabled = true;
  document.getElementById('bulk-progress-panel').style.display = '';
  document.getElementById('bulk-results-panel').style.display  = 'none';

  const generatedCards = [];
  for (let i = 0; i < ids.length; i++) {
    const s = Storage.getStudent(ids[i]);
    if (!s) continue;

    // Show progress
    const pct = Math.round(((i+1)/ids.length)*100);
    document.getElementById('bulk-progress-bar').style.width = pct + '%';
    document.getElementById('bulk-progress-text').textContent = `${i+1} / ${ids.length} cards generated`;

    const stage = document.createElement('div');
    stage.className = 'progress-stage done';
    stage.innerHTML = `<i class="stage-icon bi bi-check-circle-fill" style="color:var(--rp-green)"></i><span style="font-size: 0.7rem">${escHtml(s.fullName)} � ${s.regNo}</span>`;
    document.getElementById('bulk-stages-list').prepend(stage);

    // Generate card
    await new Promise(r => setTimeout(r, 120)); // simulate delay

    const existing = Storage.getCardByStudent(s.id);
    if (existing) Storage.updateCard({ ...existing, status:'replaced' });

    const issueDate  = new Date().toISOString().split('T')[0];
    const expiryDate = new Date(); expiryDate.setFullYear(expiryDate.getFullYear()+1);
    const card = {
      id: Storage.newId('CARD'),
      cardNo: `RP-H-${new Date().getFullYear()}-${String(10000+i+Math.floor(Math.random()*1000)).slice(1)}`,
      studentId: s.id, regNo: s.regNo,
      verifyRef: `VRF-${s.regNo}-${Date.now().toString(36).toUpperCase()}`,
      issueDate, expiryDate: expiryDate.toISOString().split('T')[0],
      status: 'active', generatedBy: Auth.getCurrentUser()?.id,
      generatedAt: new Date().toISOString(),
    };
    Storage.addCard(card);
    generatedCards.push({ s, card });
  }

  Storage.addLog({ id:'LOG'+Date.now(), adminId:Auth.getCurrentUser()?.id, adminName:Auth.getCurrentUser()?.name, action:'Bulk Cards Generated', target:`${ids.length} student cards`, category:'card', createdAt:new Date().toISOString() });

  setTimeout(() => {
    document.getElementById('bulk-progress-panel').style.display = 'none';
    document.getElementById('bulk-results-panel').style.display  = '';
    document.getElementById('bulk-done-msg').textContent = `${generatedCards.length} cards generated successfully on ${formatDate(new Date().toISOString())}.`;
    document.getElementById('bulk-result-tbody').innerHTML = generatedCards.map(({s,card}) => `
      <tr>
        <td><div class="student-name">${escHtml(s.fullName)}</div><div class="student-id">${s.regNo}</div></td>
        <td style="font-size: 0.7rem">${card.cardNo}</td>
        <td style="font-size: 0.7rem">${formatDate(card.issueDate)}</td>
        <td>${statusBadge('active')}</td>
      </tr>`).join('');
    Toast.success('Bulk generation complete!', `${generatedCards.length} cards generated.`);
    selectedBulkIds.clear();
    updateBulkSummary();
  }, 300);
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
