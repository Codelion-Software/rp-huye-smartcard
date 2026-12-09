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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Card Management � RP Huye SmartCard Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../css/variables.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/components.css">
  <link rel="stylesheet" href="../css/admin.css">
  <link rel="stylesheet" href="../css/cards.css">
  <link rel="stylesheet" href="../css/responsive.css">
  <style>
    .generator-panel { background:white; border-radius:var(--radius-xl); border:1px solid var(--border-light); overflow:hidden; box-shadow:var(--shadow-sm); }
    .generator-top { background:linear-gradient(135deg,var(--rp-blue-dark) 0%,var(--rp-blue) 100%); padding:1.25rem; color:white; }
    .student-search-result { border:1.5px solid var(--border-light); border-radius:var(--radius-md); padding:0.5rem 0.65rem; display:flex; gap:0.6rem; align-items:center; margin-top:0.4rem; cursor:pointer; transition:all 0.15s; }
    .student-search-result:hover, .student-search-result.selected { border-color:var(--rp-blue); background:var(--rp-blue-pale); }
    .wizard-panel { padding:1.25rem; }
    .step-content { display:none; }
    .step-content.active { display:block; }

    /* ── Wizard steps with connecting lines ── */
    .card-wizard-steps { display:flex; align-items:flex-start; width:100%; }
    .wizard-step { flex:1; text-align:center; position:relative; min-width:0; }
    .wizard-step .step-num {
      width:30px; height:30px; margin:0 auto;
      border-radius:50%;
      background:#e9eef5; color:var(--text-muted);
      font-weight:700; font-size:var(--font-size-xs);
      display:flex; align-items:center; justify-content:center;
      border:2px solid #dfe6ee;
      position:relative; z-index:2;
      transition:all var(--transition-base);
    }
    .wizard-step .step-label {
      margin-top:0.35rem;
      font-size:var(--font-size-xxs);
      font-weight:600;
      color:var(--text-muted);
      letter-spacing:0.03em;
      white-space:nowrap;
      overflow:hidden; text-overflow:ellipsis;
    }
    /* the connecting line between steps */
    .wizard-step:not(:last-child)::after {
      content:''; position:absolute; top:15px; left:calc(50% + 20px);
      width:calc(100% - 40px); height:2px;
      background:#dfe6ee; z-index:1;
      transition:background var(--transition-base);
    }
    .wizard-step.active .step-num {
      background:var(--rp-blue); border-color:var(--rp-blue); color:white;
      box-shadow:0 0 0 4px rgba(21,101,192,0.18);
    }
    .wizard-step.active .step-label { color:var(--rp-blue); }
    .wizard-step.done .step-num {
      background:var(--rp-green); border-color:var(--rp-green); color:white;
    }
    .wizard-step.done .step-label { color:var(--rp-green); }
    .wizard-step.done::after { background:var(--rp-green); }

    /* status pill in preview header */
    .card-status-indicator {
      display:inline-flex; align-items:center; gap:0.3rem;
      font-size:var(--font-size-xxs); font-weight:700;
      padding:0.15rem 0.6rem; border-radius:var(--radius-full);
      background:var(--bg-hover); color:var(--text-muted);
      border:1px solid var(--border-light);
    }
    .card-status-indicator.valid   { background:var(--rp-green-light); color:var(--rp-green); border-color:transparent; }
    .card-status-indicator.expired { background:var(--rp-orange-light); color:var(--rp-orange); border-color:transparent; }
    .card-status-indicator.inactive{ background:var(--bg-hover); color:var(--text-muted); }

    /* injected PDF / Print buttons share the template side-button style */
    .card-side-button.cm-extra-btn { background:var(--rp-blue-pale); color:var(--rp-blue); border:1px solid rgba(21,101,192,0.25); }
    .card-side-button.cm-extra-btn:hover { background:var(--rp-blue); color:#fff; }
  </style>
</head>
<body>
<div id="page-loader"><div class="loader-spinner"></div><div class="loader-text">Loading…</div></div>
<!-- loader removed -->
<div class="sidebar-backdrop"></div>
<div class="admin-wrapper">

  <!-- SIDEBAR -->
  <nav class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="brand-logo"><img data-rp-logo src="" alt="RP" class="rp-logo-img rp-logo-nav" style="width:36px;height:36px"><span class="brand-initials" style="display:none">RP</span></div>
      <div class="brand-text"><div class="brand-name">RP SmartCard</div><div class="brand-sub">Admin Panel</div></div>
    </div>
    <div class="sidebar-nav">
      <div class="nav-section-label">Main</div>
      <div class="nav-item-wrapper"><a href="dashboard.php" class="nav-link-rp"><i class="nav-icon bi bi-speedometer2"></i><span class="nav-label">Dashboard</span></a></div>
      <div class="nav-section-label">Students</div>
      <div class="nav-item-wrapper"><a href="students.php" class="nav-link-rp"><i class="nav-icon bi bi-people-fill"></i><span class="nav-label">All Students</span></a></div>
      <div class="nav-item-wrapper"><a href="add-student.php" class="nav-link-rp"><i class="nav-icon bi bi-person-plus-fill"></i><span class="nav-label">Add Student</span></a></div>
      <div class="nav-section-label">Academic</div>
      <div class="nav-item-wrapper"><a href="departments.php" class="nav-link-rp"><i class="nav-icon bi bi-building"></i><span class="nav-label">Departments</span></a></div><div class="nav-item-wrapper"><a href="add-department.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-fill"></i><span class="nav-label">Add Department</span></a></div>
      <div class="nav-item-wrapper"><a href="programmes.php" class="nav-link-rp"><i class="nav-icon bi bi-mortarboard-fill"></i><span class="nav-label">Programmes</span></a></div><div class="nav-item-wrapper"><a href="add-programme.php" class="nav-link-rp"><i class="nav-icon bi bi-plus-square-dotted"></i><span class="nav-label">Add Programme</span></a></div>
      <div class="nav-item-wrapper"><a href="academics.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar3"></i><span class="nav-label">Academic Years</span></a></div><div class="nav-item-wrapper"><a href="add-academic-year.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar-plus"></i><span class="nav-label">Add Academic Year</span></a></div><div class="nav-item-wrapper"><a href="add-level.php" class="nav-link-rp"><i class="nav-icon bi bi-layers"></i><span class="nav-label">Add Level</span></a></div>
      <div class="nav-section-label">ID Cards</div>
      <div class="nav-item-wrapper"><a href="card-management.php" class="nav-link-rp active"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div>
      <div class="nav-item-wrapper"><a href="bulk-generation.php" class="nav-link-rp"><i class="nav-icon bi bi-stack"></i><span class="nav-label">Bulk Generation</span></a></div>
      <div class="nav-item-wrapper"><a href="card-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs">0</span></a></div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="card-info-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-person-lines-fill"></i><span class="nav-label">Info Requests</span><span class="nav-badge" id="badge-info-reqs" style="background:var(--rp-purple)">0</span></a></div>
      <div class="nav-item-wrapper"><a href="qr-verification.php" class="nav-link-rp"><i class="nav-icon bi bi-qr-code-scan"></i><span class="nav-label">QR Verification</span></a></div>
      <div class="nav-section-label">Management</div>
      <div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div>
      <div class="nav-item-wrapper"><a href="reports.php" class="nav-link-rp"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div>
      <div class="nav-item-wrapper"><a href="activity-logs.php" class="nav-link-rp"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div>
      <div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="user-avatar" id="sidebar-avatar">SA</div>
        <div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Admin</div></div>
      </div>
    </div>
  </nav>

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb">
        <a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span>
        <span class="tb-current">Card Management</span>
      </div>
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
        <div class="dropdown">
          <div class="topbar-user" data-bs-toggle="dropdown">
            <div class="avatar avatar-sm bg-rp-blue text-white" id="topbar-user-avatar">SA</div>
            <div class="d-none d-md-block"><div class="user-name" id="topbar-user-name">Admin</div><div class="user-role-label" id="topbar-user-role">Role</div></div>
          </div>
          <ul class="dropdown-menu dropdown-menu-end shadow" style="border:none;border-radius:0.75rem">
            <li><a class="dropdown-item text-danger" href="#" data-action="logout"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
          </ul>
        </div>
      </div>
    </header>

    <main class="content-area">
      <div class="page-header">
        <div class="page-title-block">
          <h4><i class="bi bi-credit-card-2-front-fill me-2 text-rp-blue"></i>Student ID Card Management</h4>
          <p>Generate, preview, download and manage student identification cards</p>
        </div>
        <div class="d-flex gap-2">
          <a href="bulk-generation.php" class="btn btn-sm btn-light border"><i class="bi bi-stack me-1"></i>Bulk Generate</a>
          <a href="qr-verification.php" class="btn btn-sm text-white" style="background:var(--rp-teal)"><i class="bi bi-qr-code-scan me-1"></i>Verify QR</a>
        </div>
      </div>

      <!-- Stats -->
      <div class="row g-3 mb-4" id="card-stats-row"></div>

      <div class="row g-4">
        <!-- Left: Generator Wizard -->
        <div class="col-xl-5">
          <div class="generator-panel">
            <div class="generator-top">
              <h5 class="mb-1 fw-700"><i class="bi bi-credit-card-fill me-2"></i>Card Generator</h5>
              <p class="mb-0" style="font-size: 0.725rem;opacity:0.8">Generate a new student ID card</p>
            </div>

            <!-- Wizard Steps -->
            <div class="wizard-panel">
              <div class="card-wizard-steps mb-4" id="wizard-steps">
                <div class="wizard-step active" id="ws1"><div class="step-num">1</div><div class="step-label">Select Student</div></div>
                <div class="wizard-step"          id="ws2"><div class="step-num">2</div><div class="step-label">Review Info</div></div>
                <div class="wizard-step"          id="ws3"><div class="step-num">3</div><div class="step-label">Generate</div></div>
                <div class="wizard-step"          id="ws4"><div class="step-num">4</div><div class="step-label">Download</div></div>
              </div>

              <!-- Step 1: Select student -->
              <div class="step-content active" id="step1">
                <label class="form-label fw-600">Search Student</label>
                <div class="search-box mb-2" style="max-width:100%">
                  <i class="bi bi-search search-icon"></i>
                  <input type="text" class="form-control" id="student-search-gen" placeholder="Name, reg no, or email�" oninput="searchStudentsGen()">
                </div>
                <div id="search-results-gen" style="max-height:280px;overflow-y:auto"></div>
                <div id="selected-student-preview" style="display:none" class="mt-3">
                  <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-check-circle-fill text-success"></i>
                    <strong style="font-size: 0.775rem">Student Selected</strong>
                  </div>
                  <div class="student-search-result selected" id="selected-card"></div>
                  <button class="btn btn-sm btn-light border mt-2 w-100" onclick="clearSelectedStudent()">
                    <i class="bi bi-x me-1"></i>Change Student
                  </button>
                </div>
              </div>

              <!-- Step 2: Review -->
              <div class="step-content" id="step2">
                <div id="review-content"></div>
              </div>

              <!-- Step 3: Generate -->
              <div class="step-content" id="step3">
                <div class="text-center py-3" id="gen-progress">
                  <div class="spinner-border text-primary mb-3" role="status" style="width:3rem;height:3rem"></div>
                  <h6>Generating Card�</h6>
                  <p class="text-muted small" id="gen-status-msg">Retrieving student information�</p>
                  <div class="progress-rp mt-3" style="height:6px">
                    <div class="progress-bar" id="gen-progress-bar" style="width:0%;background:var(--rp-blue);transition:width 0.3s"></div>
                  </div>
                </div>
              </div>

              <!-- Step 4: Done -->
              <div class="step-content" id="step4">
                <div class="text-center py-2">
                  <div style="width:64px;height:64px;border-radius:50%;background:var(--rp-green-light);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size: 1.5rem;color:var(--rp-green)">
                    <i class="bi bi-check-circle-fill"></i>
                  </div>
                  <h5 class="fw-700 mb-1">Card Generated!</h5>
                  <p class="text-muted small mb-3" id="card-success-msg">Card generated successfully.</p>
                  <div class="d-grid gap-2">
                    <button class="btn text-white" style="background:var(--rp-blue)" onclick="downloadCard()"><i class="bi bi-download me-1"></i>Download PDF</button>
                    <button class="btn btn-light border" onclick="printCard()"><i class="bi bi-printer me-1"></i>Print Card</button>
                    <button class="btn btn-light border" onclick="resetWizard()"><i class="bi bi-arrow-counterclockwise me-1"></i>Generate Another</button>
                  </div>
                </div>
              </div>

              <!-- Navigation Buttons -->
              <div class="d-flex gap-2 mt-4" id="wizard-nav">
                <button class="btn btn-light border" id="btn-prev" onclick="wizardPrev()" style="display:none"><i class="bi bi-chevron-left me-1"></i>Back</button>
                <button class="btn text-white ms-auto" id="btn-next" style="background:var(--rp-blue)" onclick="wizardNext()">Next <i class="bi bi-chevron-right ms-1"></i></button>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Card Preview + Table -->
        <div class="col-xl-7">

          <!-- Card Preview -->
          <div class="bg-white rounded-4 border p-3 mb-4" id="card-preview-panel" style="border-color:var(--border-light)!important;">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <h6 class="fw-700 mb-0"><i class="bi bi-credit-card me-2 text-rp-blue"></i>Card Preview</h6>
              <span class="card-status-indicator" id="card-status-pill" style="display:none"><span id="card-status-text">—</span></span>
            </div>

            <!-- Empty state -->
            <div id="card-empty-state" class="empty-state py-4">
              <div class="empty-icon"><i class="bi bi-credit-card-2-front"></i></div>
              <h5>No Card Selected</h5>
              <p>Select a student from the generator to preview their card.</p>
            </div>

            <!-- Card display area � CardTemplate renders into this div -->
            <div id="card-display-area" style="display:none">
              <div id="card-tpl-mount" class="id-card-container"></div>
            </div>
          </div>

          <!-- All Cards Table -->
          <div class="table-card">
            <div class="table-card-header">
              <h6><i class="bi bi-table me-2"></i>All Generated Cards</h6>
              <div class="table-actions">
                <div class="search-box">
                  <i class="bi bi-search search-icon"></i>
                  <input type="text" class="form-control" id="search-cards" placeholder="Search�" oninput="filterCards()">
                </div>
                <select class="form-select form-select-sm" id="filter-card-status" onchange="filterCards()" style="width:auto">
                  <option value="">All Statuses</option>
                  <option value="active">Active</option>
                  <option value="expired">Expired</option>
                  <option value="deactivated">Deactivated</option>
                  <option value="lost">Lost</option>
                </select>
              </div>
            </div>
            <div class="table-responsive">
              <table class="rp-table" id="cards-table">
                <thead>
                  <tr>
                    <th>Student</th>
                    <th>Card No</th>
                    <th>Issue Date</th>
                    <th>Expiry</th>
                    <th>Status</th>
                    <th class="no-export">Actions</th>
                  </tr>
                </thead>
                <tbody id="cards-tbody"></tbody>
              </table>
            </div>
            <div id="cards-pagination"></div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>

<!-- Print area (hidden) -->
<div id="print-card-area" class="print-only">
  <div id="print-front"></div>
  <div id="print-back" style="page-break-before:always"></div>
</div>

<div class="toast-container"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script>
<script src="../js/auth.js"></script>
<script src="../js/app.js"></script>
<script src="../js/qr-generator.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/card-template.js"></script>
<script src="../js/mailer.js"></script>

<script>
// Guard loaded asynchronously in DOMContentLoaded – see bottom of script

let currentStep   = 1;
let selectedStudent = null;
let generatedCard   = null;
let allCards = [];
let filteredCards = [];
let cardPage = 1;
const CARDS_PER_PAGE = 8;

document.addEventListener('DOMContentLoaded', () => {
  renderCardStats();
  loadCardsTable();

  // Check if student pre-selected from URL
  const params = new URLSearchParams(window.location.search);
  if (params.get('student')) {
    const s = Storage.getStudent(params.get('student'));
    if (s) { selectStudent(s); }
  }

  // Check status filter
  if (params.get('status')) {
    document.getElementById('filter-card-status').value = params.get('status');
    filterCards();
  }
});

// -- STATS --
function renderCardStats() {
  const cards    = Storage.getCards();
  const students = Storage.getStudents();
  const stats = [
    { label:'Total Cards',   value:cards.length,                        icon:'bi-credit-card-2-front-fill', cls:'stat-blue' },
    { label:'Active',        value:cards.filter(c=>c.status==='active').length, icon:'bi-shield-check-fill', cls:'stat-green' },
    { label:'Expired',       value:cards.filter(c=>c.status==='expired').length, icon:'bi-clock-history', cls:'stat-orange' },
    { label:'No Card Yet',   value:students.filter(s=>!Storage.getCardByStudent(s.id)).length, icon:'bi-credit-card-fill', cls:'stat-red' },
  ];
  document.getElementById('card-stats-row').innerHTML = stats.map(s=>`
    <div class="col-6 col-md-3">
      <div class="stat-card ${s.cls}">
        <div class="stat-icon"><i class="bi ${s.icon}"></i></div>
        <div class="stat-value">${s.value}</div>
        <div class="stat-label">${s.label}</div>
      </div>
    </div>`).join('');
}

// -- STUDENT SEARCH --
function searchStudentsGen() {
  const q = document.getElementById('student-search-gen').value.toLowerCase();
  if (!q || q.length < 2) { document.getElementById('search-results-gen').innerHTML = ''; return; }
  const results = Storage.getStudents().filter(s =>
    s.fullName.toLowerCase().includes(q) ||
    s.regNo.toLowerCase().includes(q) ||
    s.email.toLowerCase().includes(q)
  ).slice(0, 8);

  const container = document.getElementById('search-results-gen');
  if (!results.length) {
    container.innerHTML = `<div class="text-muted small p-2">No students found.</div>`;
    return;
  }
  container.innerHTML = results.map(s => {
    const initials = getInitials(s.fullName);
    const card = Storage.getCardByStudent(s.id);
    return `
      <div class="student-search-result" onclick="selectStudent(Storage.getStudent('${s.id}'))">
        <div class="avatar avatar-sm" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-weight:700;font-size: 0.62rem">
          ${s.photo ? `<img src="${s.photo}" alt="${s.firstName}" onerror="this.parentElement.textContent='${initials}'">` : initials}
        </div>
        <div class="flex-1">
          <div class="fw-600" style="font-size: 0.775rem">${escHtml(s.fullName)}</div>
          <div class="text-muted" style="font-size: 0.675rem">${s.regNo} � ${Storage.getDeptName(s.deptId).split(' ').slice(0,3).join(' ')}</div>
        </div>
        <div>${card ? statusBadge(card.status) : '<span class="badge-status badge-inactive">No Card</span>'}</div>
      </div>`;
  }).join('');
}

function selectStudent(student) {
  if (!student) return;
  selectedStudent = student;
  document.getElementById('search-results-gen').innerHTML = '';
  document.getElementById('student-search-gen').value = '';

  const initials = getInitials(student.fullName);
  const card = Storage.getCardByStudent(student.id);
  document.getElementById('selected-card').innerHTML = `
    <div class="avatar avatar-md" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-weight:700">
      ${student.photo ? `<img src="${student.photo}" alt="${student.firstName}" onerror="this.parentElement.textContent='${initials}'">` : initials}
    </div>
    <div>
      <div class="fw-600">${escHtml(student.fullName)}</div>
      <div class="text-muted small">${student.regNo} � ${Storage.getDeptName(student.deptId).split(' ').slice(0,3).join(' ')}</div>
      <div class="mt-1">${card ? statusBadge(card.status) : '<span class="badge-status badge-inactive">No Card Yet</span>'}</div>
    </div>`;
  document.getElementById('selected-student-preview').style.display = '';

  // Update card preview
  updateCardPreview(student, card);
}

function clearSelectedStudent() {
  selectedStudent = null;
  document.getElementById('selected-student-preview').style.display = 'none';
  document.getElementById('card-display-area').style.display = 'none';
  document.getElementById('card-empty-state').style.display = '';
  document.getElementById('card-status-pill').style.display = 'none';
}

// -- CARD PREVIEW (CardTemplate-based) --
function updateCardPreview(student, existingCard) {
  document.getElementById('card-empty-state').style.display = 'none';
  document.getElementById('card-display-area').style.display = '';

  // Status pill (in the preview header)
  const status = existingCard ? existingCard.status : 'preview';
  const statusPill = document.getElementById('card-status-pill');
  statusPill.style.display = 'inline-flex';
  statusPill.className = `card-status-indicator ${status === 'active' ? 'valid' : status === 'expired' ? 'expired' : 'inactive'}`;
  document.getElementById('card-status-text').textContent = existingCard
    ? (status.charAt(0).toUpperCase() + status.slice(1)) : 'Preview';

  // Render card using the shared HTML template
  CardTemplate.render(document.getElementById('card-tpl-mount'), student, existingCard, 'adm');

  // Inject Download PDF + Print buttons alongside Show Front / Show Back
  injectPreviewActionButtons();
}

function injectPreviewActionButtons() {
  const sideControls = document.querySelector('#card-tpl-mount .card-side-controls');
  if (!sideControls || sideControls.querySelector('.cm-extra-btn')) return;
  const pdfBtn = document.createElement('button');
  pdfBtn.type = 'button';
  pdfBtn.className = 'card-side-button cm-extra-btn';
  pdfBtn.innerHTML = '<i class="bi bi-download"></i> Download PDF';
  pdfBtn.onclick = () => downloadCard();

  const printBtn = document.createElement('button');
  printBtn.type = 'button';
  printBtn.className = 'card-side-button cm-extra-btn';
  printBtn.innerHTML = '<i class="bi bi-printer"></i> Print';
  printBtn.onclick = () => printCard();

  sideControls.appendChild(pdfBtn);
  sideControls.appendChild(printBtn);
}

// -- WIZARD --
function wizardNext() {
  if (currentStep === 1) {
    if (!selectedStudent) { Toast.warning('No student selected', 'Please search and select a student first.'); return; }
    showReviewStep();
    goToStep(2);
  } else if (currentStep === 2) {
    goToStep(3);
    runGeneration();
  }
}

function wizardPrev() {
  if (currentStep > 1) goToStep(currentStep - 1);
}

function goToStep(n) {
  currentStep = n;
  document.querySelectorAll('.step-content').forEach((el, i) => el.classList.toggle('active', i + 1 === n));
  document.querySelectorAll('.wizard-step').forEach((el, i) => {
    el.classList.remove('active','done');
    if (i + 1 < n) el.classList.add('done');
    if (i + 1 === n) el.classList.add('active');
  });
  document.getElementById('btn-prev').style.display = n > 1 && n < 4 ? '' : 'none';
  document.getElementById('btn-next').style.display = n < 3 ? '' : 'none';
}

function showReviewStep() {
  const s = selectedStudent;
  const existing = Storage.getCardByStudent(s.id);
  const issueDate = new Date().toISOString().split('T')[0];
  const expiry    = new Date(); expiry.setFullYear(expiry.getFullYear()+1);

  document.getElementById('review-content').innerHTML = `
    <div class="d-flex gap-3 align-items-center mb-3">
      <div class="avatar avatar-lg" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-weight:700;font-size: 0.9375rem">
        ${s.photo ? `<img src="${s.photo}" alt="${s.firstName}" onerror="this.parentElement.textContent='${getInitials(s.fullName)}'">` : getInitials(s.fullName)}
      </div>
      <div>
        <h6 class="mb-0 fw-700">${escHtml(s.fullName)}</h6>
        <small class="text-muted">${s.regNo}</small>
      </div>
    </div>
    ${existing ? `<div class="alert alert-warning d-flex gap-2 align-items-center" style="font-size: 0.7rem"><i class="bi bi-exclamation-triangle-fill"></i>This student already has a card (<strong>${existing.status}</strong>). Generating a new card will replace it.</div>` : ''}
    <div style="font-size: 0.7rem">
      <div class="detail-row"><div class="detail-label">Department</div><div class="detail-value">${Storage.getDeptName(s.deptId)}</div></div>
      <div class="detail-row"><div class="detail-label">Programme</div><div class="detail-value">${Storage.getProgName(s.progId)}</div></div>
      <div class="detail-row"><div class="detail-label">Level</div><div class="detail-value">${Storage.getLevelName(s.level)}</div></div>
      <div class="detail-row"><div class="detail-label">Academic Year</div><div class="detail-value">${Storage.getYearLabel(s.academicYear)}</div></div>
      <div class="detail-row"><div class="detail-label">Issue Date</div><div class="detail-value">${formatDate(issueDate)}</div></div>
      <div class="detail-row"><div class="detail-label">Valid Until</div><div class="detail-value">${formatDate(expiry.toISOString().split('T')[0])}</div></div>
    </div>`;
}

function runGeneration() {
  const bar = document.getElementById('gen-progress-bar');
  const msg = document.getElementById('gen-status-msg');
  const steps = [
    [10, 'Retrieving student information�'],
    [30, 'Generating card number�'],
    [55, 'Creating QR verification code�'],
    [75, 'Rendering card template�'],
    [90, 'Saving card record�'],
    [100, 'Card generated successfully!'],
  ];
  let i = 0;
  const tick = () => {
    if (i >= steps.length) {
      setTimeout(finishGeneration, 300);
      return;
    }
    bar.style.width = steps[i][0] + '%';
    msg.textContent = steps[i][1];
    i++;
    setTimeout(tick, 400);
  };
  tick();
}

function finishGeneration() {
  const s = selectedStudent;
  const existing = Storage.getCardByStudent(s.id);
  const issueDate  = new Date().toISOString().split('T')[0];
  const expiryDate = new Date(); expiryDate.setFullYear(expiryDate.getFullYear()+1);
  const cardNo     = `RP-H-${new Date().getFullYear()}-${String(Math.floor(Math.random()*90000)+10000)}`;
  const verifyRef  = QRGen.makeVerifyRef(s.regNo);

  if (existing && existing.status !== 'replaced') {
    Storage.updateCard({ ...existing, status: 'replaced', replacedAt: new Date().toISOString() });
  }

  generatedCard = {
    id:          Storage.newId('CARD'),
    cardNo,
    studentId:   s.id,
    regNo:       s.regNo,
    verifyRef,
    issueDate,
    expiryDate:  expiryDate.toISOString().split('T')[0],
    status:      'active',
    generatedBy: Auth.getCurrentUser()?.id,
    generatedAt: new Date().toISOString(),
    printedAt:   null,
    replacedBy:  null,
    notes:       '',
  };
  Storage.addCard(generatedCard);
  Storage.updateStudent({ ...s, cardStatus: 'active' });
  if (window.Mailer) Mailer.cardReady(s, generatedCard);
  Storage.addLog({
    id: 'LOG'+Date.now(),
    adminId: Auth.getCurrentUser()?.id,
    adminName: Auth.getCurrentUser()?.name,
    action: 'Student Card Generated',
    target: `${s.fullName} � Card ${cardNo}`,
    category: 'card',
    createdAt: new Date().toISOString(),
  });

  // Update card preview with new data
  updateCardPreview(s, generatedCard);

  document.getElementById('card-success-msg').textContent = `Card ${cardNo} generated for ${s.fullName}.`;
  goToStep(4);
  document.querySelectorAll('#wizard-steps .wizard-step').forEach(el => { el.classList.remove('active'); el.classList.add('done'); });
  loadCardsTable();
  renderCardStats();
}

function resetWizard() {
  currentStep = 1;
  selectedStudent = null;
  generatedCard = null;
  goToStep(1);
  clearSelectedStudent();
  document.getElementById('gen-progress-bar').style.width = '0%';
}

// -- CARDS TABLE --
function loadCardsTable() {
  allCards = Storage.getCards().slice().reverse();
  filteredCards = [...allCards];
  cardPage = 1;
  renderCardsTable();
}

function filterCards() {
  const q    = document.getElementById('search-cards').value.toLowerCase();
  const stat = document.getElementById('filter-card-status').value;
  filteredCards = allCards.filter(c => {
    const student = Storage.getStudent(c.studentId);
    const matchQ  = !q || c.cardNo.toLowerCase().includes(q) || c.regNo.toLowerCase().includes(q) || (student && student.fullName.toLowerCase().includes(q));
    const matchS  = !stat || c.status === stat;
    return matchQ && matchS;
  });
  cardPage = 1;
  renderCardsTable();
}

function renderCardsTable() {
  const start = (cardPage-1) * CARDS_PER_PAGE;
  const page  = filteredCards.slice(start, start+CARDS_PER_PAGE);
  const tbody = document.getElementById('cards-tbody');
  if (!page.length) {
    tbody.innerHTML = `<tr><td colspan="6"><div class="empty-state py-3"><div class="empty-icon"><i class="bi bi-credit-card"></i></div><h5>No cards found</h5></div></td></tr>`;
    document.getElementById('cards-pagination').innerHTML = '';
    return;
  }
  tbody.innerHTML = page.map(c => {
    const student = Storage.getStudent(c.studentId);
    const initials = student ? getInitials(student.fullName) : '?';
    return `
      <tr>
        <td>
          <div class="student-row-info">
            <div class="avatar avatar-sm" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-size: 0.6rem;font-weight:700">
              ${student?.photo ? `<img src="${student.photo}" alt="" onerror="this.parentElement.textContent='${initials}'">` : initials}
            </div>
            <div class="d-flex align-items-baseline gap-2" style="white-space:nowrap">
              <span class="student-name">${student ? escHtml(student.fullName) : c.regNo}</span>
              <span class="student-id">${c.regNo}</span>
            </div>
          </div>
        </td>
        <td><span class="card-number-display">${c.cardNo}</span></td>
        <td style="font-size: 0.7rem">${formatDate(c.issueDate)}</td>
        <td style="font-size: 0.7rem">${formatDate(c.expiryDate)}</td>
        <td>${statusBadge(c.status)}</td>
        <td class="no-export">
          <div class="td-actions">
            <button class="btn-action btn-action-view" onclick="previewExistingCard('${c.id}')" title="Preview card"><i class="bi bi-eye"></i></button>
            ${c.status === 'active'
              ? `<button class="btn-action btn-action-delete" onclick="deactivateCard('${c.id}')" title="Deactivate"><i class="bi bi-slash-circle"></i></button>`
              : `<button class="btn-action btn-action-view" onclick="reactivateCard('${c.id}')" title="Reactivate" style="background:var(--rp-green-light);color:var(--rp-green)"><i class="bi bi-check-circle"></i></button>`
            }
          </div>
        </td>
      </tr>`;
  }).join('');
  buildPagination('cards-pagination', filteredCards.length, CARDS_PER_PAGE, cardPage, (p)=>{cardPage=p;renderCardsTable();});
}

function previewExistingCard(cardId) {
  const card    = Storage.getCard(cardId);
  const student = card ? Storage.getStudent(card.studentId) : null;
  if (!student || !card) { Toast.error('Card data not found.'); return; }
  selectedStudent = student;
  generatedCard   = card;
  updateCardPreview(student, card);
  window.scrollTo({ top:0, behavior:'smooth' });
}

async function deactivateCard(id) {
  const ok = await Confirm.show({ title:'Deactivate Card', message:'This card will be marked as deactivated and will no longer be valid.', confirmText:'Deactivate', type:'danger' });
  if (!ok) return;
  Storage.updateCard({ id, status:'deactivated' });
  Storage.addLog({ id:'LOG'+Date.now(), adminId:Auth.getCurrentUser()?.id, adminName:Auth.getCurrentUser()?.name, action:'Card Deactivated', target:`Card ${id}`, category:'card', createdAt:new Date().toISOString() });
  Toast.success('Card deactivated.');
  loadCardsTable();
  renderCardStats();
}

function reactivateCard(id) {
  Storage.updateCard({ id, status:'active' });
  Toast.success('Card reactivated.');
  loadCardsTable();
  renderCardStats();
}

// -- DOWNLOAD / PRINT --
async function downloadCard() {
  if (!selectedStudent) { Toast.warning('No card selected.'); return; }
  const fname = `RP-Card-${selectedStudent.regNo}.pdf`;
  await CardTemplate.downloadPDF('adm', selectedStudent, fname);
  if (generatedCard) Storage.updateCard({ ...generatedCard, printedAt: new Date().toISOString() });
}

async function printCard() {
  if (!selectedStudent) { Toast.warning('No card selected.'); return; }
  CardTemplate.printCard('adm');
  if (generatedCard) Storage.updateCard({ ...generatedCard, printedAt: new Date().toISOString() });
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
