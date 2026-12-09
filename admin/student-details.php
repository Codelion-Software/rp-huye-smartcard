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
  <title>Student Details � RP Huye SmartCard Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../css/variables.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/components.css">
  <link rel="stylesheet" href="../css/admin.css">
  <link rel="stylesheet" href="../css/cards.css">
  <link rel="stylesheet" href="../css/responsive.css">
  <style>
    .profile-hero {
      background: linear-gradient(135deg, var(--rp-blue-dark) 0%, var(--rp-blue) 100%);
      border-radius: var(--radius-xl);
      padding: 2rem;
      color: white;
      display: flex;
      align-items: center;
      gap: 2rem;
      position: relative;
      overflow: hidden;
      margin-bottom: 1.5rem;
    }
    .profile-hero::after {
      content: 'RP';
      position: absolute;
      right: -10px; bottom: -20px;
      font-size: 130px; font-weight: 900;
      color: rgba(255,255,255,0.05);
      font-family: 'Arial Black', sans-serif;
      pointer-events: none;
    }
    .profile-hero .hero-photo {
      width: 100px; height: 100px;
      border-radius: 50%;
      border: 4px solid rgba(255,255,255,0.4);
      object-fit: cover;
      flex-shrink: 0;
      background: rgba(255,255,255,0.1);
      display: flex; align-items: center; justify-content: center;
      font-size: 1.7rem; font-weight: 800; color: white;
    }
    .profile-hero .hero-photo img { width:100%; height:100%; object-fit:cover; border-radius:50%; }
    .profile-hero h3 { color: white; margin: 0 0 0.25rem; font-size: 1.25rem; font-weight: 800; }
    .profile-hero .hero-meta { font-size: 0.775rem; color: rgba(255,255,255,0.75); display: flex; gap: 1rem; flex-wrap: wrap; }
    .profile-hero .hero-badges { display: flex; gap: 0.5rem; margin-top: 0.75rem; flex-wrap: wrap; }

    .tab-nav { display: flex; gap: 0; border-bottom: 2px solid var(--border-light); margin-bottom: 1.5rem; overflow-x: auto; }
    .tab-nav-item {
      padding: 0.75rem 1.25rem;
      font-size: 0.775rem;
      font-weight: 600;
      color: var(--text-muted);
      cursor: pointer;
      border-bottom: 2.5px solid transparent;
      margin-bottom: -2px;
      white-space: nowrap;
      transition: color 0.15s;
      background: none; border-top: none; border-left: none; border-right: none;
    }
    .tab-nav-item:hover { color: var(--rp-blue); }
    .tab-nav-item.active { color: var(--rp-blue); border-bottom-color: var(--rp-blue); }
    .tab-pane { display: none; }
    .tab-pane.active { display: block; }

    @media (max-width: 768px) {
      .profile-hero { flex-direction: column; text-align: center; padding: 1.5rem; }
      .profile-hero .hero-badges { justify-content: center; }
      .profile-hero .hero-meta   { justify-content: center; }
    }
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

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb">
        <a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span>
        <a href="students.php">Students</a><span class="tb-sep">/</span>
        <span class="tb-current" id="bc-student-name">Student Details</span>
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
            <li><a class="dropdown-item" href="settings.php"><i class="bi bi-person-circle me-2"></i>My Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="#" data-action="logout"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
          </ul>
        </div>
      </div>
    </header>

    <main class="content-area">

      <!-- Not Found -->
      <div id="not-found-panel" style="display:none" class="empty-state bg-white rounded-4 border p-5" style="border-color:var(--border-light)!important">
        <div class="empty-icon"><i class="bi bi-person-x-fill"></i></div>
        <h5>Student Not Found</h5>
        <p>No student record matches the provided ID.</p>
        <a href="students.php" class="btn text-white mt-2" style="background:var(--rp-blue)"><i class="bi bi-arrow-left me-1"></i>Back to Students</a>
      </div>

      <!-- Main Profile Content -->
      <div id="profile-content" style="display:none">

        <!-- Hero Banner -->
        <div class="profile-hero" id="profile-hero">
          <div class="hero-photo" id="hero-photo"></div>
          <div>
            <h3 id="hero-name">�</h3>
            <div class="hero-meta">
              <span><i class="bi bi-hash me-1"></i><span id="hero-regno">�</span></span>
              <span><i class="bi bi-envelope me-1"></i><span id="hero-email">�</span></span>
              <span><i class="bi bi-phone me-1"></i><span id="hero-phone">�</span></span>
            </div>
            <div class="hero-badges" id="hero-badges"></div>
          </div>
          <div class="ms-auto d-flex flex-column gap-2 d-none d-md-flex">
            <a href="#" id="hero-edit-btn" class="btn text-white" style="background:rgba(255,255,255,0.15);border-color:rgba(255,255,255,0.3);font-size: 0.725rem">
              <i class="bi bi-pencil me-1"></i>Edit Student
            </a>
            <a href="#" id="hero-card-btn" class="btn text-white" style="background:rgba(255,255,255,0.15);border-color:rgba(255,255,255,0.3);font-size: 0.725rem">
              <i class="bi bi-credit-card me-1"></i>Manage Card
            </a>
          </div>
        </div>

        <!-- Tabs -->
        <div class="tab-nav">
          <button class="tab-nav-item active" onclick="showTab('personal')"><i class="bi bi-person-fill me-1"></i>Personal</button>
          <button class="tab-nav-item" onclick="showTab('academic')"><i class="bi bi-mortarboard-fill me-1"></i>Academic</button>
          <button class="tab-nav-item" onclick="showTab('card')"><i class="bi bi-credit-card-fill me-1"></i>ID Card</button>
          <button class="tab-nav-item" onclick="showTab('requests')"><i class="bi bi-inbox-fill me-1"></i>Requests</button>
          <button class="tab-nav-item" onclick="showTab('activity')"><i class="bi bi-clock-history me-1"></i>Activity</button>
        </div>

        <!-- PERSONAL TAB -->
        <div class="tab-pane active" id="tab-personal">
          <div class="row g-4">
            <div class="col-md-6">
              <div class="form-card">
                <div class="form-card-title"><i class="bi bi-person-fill"></i>Personal Information</div>
                <div id="personal-info"></div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-card">
                <div class="form-card-title"><i class="bi bi-telephone-fill"></i>Emergency Contact</div>
                <div id="emergency-info"></div>
              </div>
              <div class="form-card mt-3">
                <div class="form-card-title"><i class="bi bi-camera-fill"></i>Photograph</div>
                <div class="text-center p-2">
                  <img id="profile-photo-large" src="" alt="Student Photo"
                    style="max-width:160px;max-height:200px;object-fit:cover;border:3px solid var(--rp-blue);border-radius:var(--radius-md);display:none">
                  <div id="profile-photo-placeholder" class="avatar avatar-2xl mx-auto" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-size: 1.7rem;font-weight:800"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ACADEMIC TAB -->
        <div class="tab-pane" id="tab-academic">
          <div class="row g-4">
            <div class="col-md-6">
              <div class="form-card">
                <div class="form-card-title"><i class="bi bi-mortarboard-fill"></i>Academic Information</div>
                <div id="academic-info"></div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-card">
                <div class="form-card-title"><i class="bi bi-building"></i>Department &amp; Programme</div>
                <div id="dept-prog-info"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- CARD TAB -->
        <div class="tab-pane" id="tab-card">
          <div class="row g-4" id="card-tab-content">
            <!-- Loaded by JS -->
          </div>
        </div>

        <!-- REQUESTS TAB -->
        <div class="tab-pane" id="tab-requests">
          <div class="table-card">
            <div class="table-card-header">
              <h6>Card Requests</h6>
              <a href="card-requests.php" class="btn btn-sm btn-light border">View All Requests</a>
            </div>
            <div class="table-responsive">
              <table class="rp-table">
                <thead><tr><th>Ref No</th><th>Type</th><th>Reason</th><th>Submitted</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody id="student-requests-tbody"></tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- ACTIVITY TAB -->
        <div class="tab-pane" id="tab-activity">
          <div class="bg-white rounded-4 border p-4" style="border-color:var(--border-light)!important">
            <h6 class="fw-700 mb-3">Recent Activity for This Student</h6>
            <ul class="activity-timeline" id="student-activity"></ul>
          </div>
        </div>

      </div>
      <!-- end profile-content -->

    </main>
  </div>
</div>

<!-- Status Change Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title"><i class="bi bi-person-check me-2"></i>Update Student Status</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <label class="form-label">New Status</label>
        <select class="form-select" id="new-status-sel">
          <option>Active</option><option>Inactive</option><option>Suspended</option>
          <option>Graduated</option><option>Deferred</option><option>Withdrawn</option>
        </select>
        <div class="mt-3"><label class="form-label">Reason (optional)</label><textarea class="form-control" id="status-reason" rows="2" placeholder="Reason for status change�"></textarea></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button class="btn text-white" style="background:var(--rp-blue)" onclick="applyStatusChange()">Update Status</button>
      </div>
    </div>
  </div>
</div>

<button id="back-to-top"><i class="bi bi-chevron-up"></i></button>
<div class="toast-container"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script>
<script src="../js/auth.js"></script>
<script src="../js/app.js"></script>
<script src="../js/qr-generator.js"></script>
<script src="../js/card-template.js"></script>

<script>
// Guard loaded asynchronously in DOMContentLoaded – see bottom of script

let studentId = null;
let student   = null;
let card      = null;

document.addEventListener('DOMContentLoaded', () => {
  const params = new URLSearchParams(window.location.search);
  studentId = params.get('id');

  if (!studentId) {
    document.getElementById('not-found-panel').style.display = '';
    return;
  }

  student = Storage.getStudent(studentId);
  if (!student) {
    document.getElementById('not-found-panel').style.display = '';
    return;
  }

  document.getElementById('profile-content').style.display = '';
  card = Storage.getCardByStudent(studentId);

  renderHero();
  renderPersonal();
  renderAcademic();
  renderCardTab();
  renderRequests();
  renderActivity();

  document.getElementById('bc-student-name').textContent = student.fullName;
  document.getElementById('hero-edit-btn').href = `add-student.html?edit=${studentId}`;
  document.getElementById('hero-card-btn').href = `card-management.html?student=${studentId}`;
});

function showTab(id) {
  document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.tab-nav-item').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-' + id).classList.add('active');
  event.currentTarget.classList.add('active');
}

function dr(label, value) {
  return `<div class="detail-row"><div class="detail-label">${escHtml(label)}</div><div class="detail-value">${typeof value === 'string' ? escHtml(value) : value}</div></div>`;
}

// -- HERO --
function renderHero() {
  const initials = getInitials(student.fullName);
  const photoEl  = document.getElementById('hero-photo');
  if (student.photo) {
    photoEl.innerHTML = `<img src="${student.photo}" alt="${student.firstName}" onerror="this.parentElement.textContent='${initials}'">`;
  } else {
    photoEl.textContent = initials;
  }

  document.getElementById('hero-name').textContent   = student.fullName;
  document.getElementById('hero-regno').textContent  = student.regNo;
  document.getElementById('hero-email').textContent  = student.email;
  document.getElementById('hero-phone').textContent  = student.phone;

  const badges = document.getElementById('hero-badges');
  badges.innerHTML = `
    <span class="badge" style="background:rgba(255,255,255,0.2);color:white;font-size: 0.675rem">${student.status}</span>
    <span class="badge" style="background:rgba(255,255,255,0.15);color:rgba(255,255,255,0.9);font-size: 0.675rem">${Storage.getDeptName(student.deptId).split(' ').slice(0,2).join(' ')}</span>
    <span class="badge" style="background:rgba(255,255,255,0.15);color:rgba(255,255,255,0.9);font-size: 0.675rem">${Storage.getLevelName(student.level)}</span>
    <span class="badge" style="background:rgba(255,255,255,0.15);color:rgba(255,255,255,0.9);font-size: 0.675rem">${Storage.getYearLabel(student.academicYear)}</span>
    <button class="btn btn-sm" style="background:rgba(255,255,255,0.15);color:white;border-color:rgba(255,255,255,0.3);font-size: 0.65rem;padding:2px 10px" onclick="document.getElementById('new-status-sel').value='${student.status}';new bootstrap.Modal(document.getElementById('statusModal')).show()">
      <i class="bi bi-pencil-square me-1"></i>Change Status
    </button>`;
}

// -- PERSONAL --
function renderPersonal() {
  document.getElementById('personal-info').innerHTML =
    dr('Full Name',  student.fullName) +
    dr('Gender',     student.gender) +
    dr('Date of Birth', formatDate(student.dob)) +
    dr('Nationality', student.nationality) +
    dr('Email',      student.email) +
    dr('Phone',      student.phone) +
    dr('Address',    student.address || '�');

  document.getElementById('emergency-info').innerHTML =
    dr('Contact Name',  student.emergencyName  || '�') +
    dr('Contact Phone', student.emergencyPhone || '�');

  const photoEl = document.getElementById('profile-photo-large');
  const placeholder = document.getElementById('profile-photo-placeholder');
  if (student.photo) {
    photoEl.src = student.photo;
    photoEl.style.display = '';
    placeholder.style.display = 'none';
    photoEl.onerror = () => { photoEl.style.display='none'; placeholder.style.display=''; placeholder.textContent=getInitials(student.fullName); };
  } else {
    placeholder.textContent = getInitials(student.fullName);
  }
}

// -- ACADEMIC --
function renderAcademic() {
  document.getElementById('academic-info').innerHTML =
    dr('Registration No', `<strong>${student.regNo}</strong>`) +
    dr('College',        'RP Huye College') +
    dr('Academic Level', Storage.getLevelName(student.level)) +
    dr('Academic Year',  Storage.getYearLabel(student.academicYear)) +
    dr('Semester',       student.semester) +
    dr('Intake',         student.intake || '�') +
    dr('Admission Date', formatDate(student.admissionDate)) +
    dr('Expected Graduation', formatDate(student.graduationDate)) +
    dr('Sponsorship',    student.sponsorship || '�') +
    dr('Status',         statusBadge(student.status));

  document.getElementById('dept-prog-info').innerHTML =
    dr('Department', Storage.getDeptName(student.deptId)) +
    dr('Programme',  Storage.getProgName(student.progId)) +
    dr('Programme Code', Storage.getProgCode(student.progId));
}

// -- CARD TAB --
function renderCardTab() {
  const container = document.getElementById('card-tab-content');

  if (!card) {
    container.innerHTML = `
      <div class="col-12">
        <div class="empty-state bg-white rounded-4 border p-5" style="border-color:var(--border-light)!important">
          <div class="empty-icon"><i class="bi bi-credit-card-2-front"></i></div>
          <h5>No Card Generated</h5>
          <p>No ID card has been generated for this student yet.</p>
          <a href="card-management.html?student=${studentId}" class="btn text-white mt-2" style="background:var(--rp-blue)">
            <i class="bi bi-credit-card me-1"></i>Generate Card
          </a>
        </div>
      </div>`;
    return;
  }

  const expiryDate = new Date(card.expiryDate);
  const isExpired  = expiryDate < new Date();
  const months     = ['January','February','March','April','May','June','July','August','September','October','November','December'];

  container.innerHTML = `
    <div class="col-xl-5">
      <div class="bg-white rounded-4 border p-3 text-center" style="border-color:var(--border-light)!important">
        <h6 class="fw-700 mb-3">Card Preview</h6>
        <div id="detail-canvas-mount" style="margin:0 auto;overflow:hidden"></div>
        <div class="d-flex gap-2 justify-content-center mt-3 flex-wrap">
          <a href="card-management.html?student=${studentId}" class="btn btn-sm text-white" style="background:var(--rp-blue)"><i class="bi bi-credit-card me-1"></i>Manage Card</a>
          <a href="qr-verification.php" class="btn btn-sm text-white" style="background:var(--rp-teal)"><i class="bi bi-qr-code-scan me-1"></i>Verify QR</a>
        </div>
      </div>
    </div>
    <div class="col-xl-7">
      <div class="form-card">
        <div class="form-card-title"><i class="bi bi-credit-card-fill"></i>Card Details</div>
        ${dr('Card Number', `<span class="card-number-display">${card.cardNo}</span>`)}
        ${dr('Verification Ref', `<span style="font-size: 0.65rem;word-break:break-all;color:var(--text-muted)">${card.verifyRef}</span>`)}
        ${dr('Issue Date',   formatDate(card.issueDate))}
        ${dr('Expiry Date',  formatDate(card.expiryDate))}
        ${dr('Card Status',  statusBadge(card.status))}
        ${dr('Generated By', card.generatedBy || '�')}
        ${dr('Generated At', formatDateTime(card.generatedAt))}
        ${dr('Printed At',   formatDateTime(card.printedAt) || '�')}
      </div>
      <div class="form-card mt-3">
        <div class="form-card-title"><i class="bi bi-shield-check-fill"></i>Card Status Actions</div>
        <div class="d-flex gap-2 flex-wrap">
          ${card.status === 'active'
            ? `<button class="btn btn-sm btn-danger" onclick="deactivateThisCard()"><i class="bi bi-slash-circle me-1"></i>Deactivate Card</button>`
            : `<button class="btn btn-sm text-white" style="background:var(--rp-green)" onclick="reactivateThisCard()"><i class="bi bi-check-circle me-1"></i>Reactivate Card</button>`}
          <a href="card-management.html?student=${studentId}" class="btn btn-sm text-white" style="background:var(--rp-blue)"><i class="bi bi-arrow-repeat me-1"></i>Regenerate Card</a>
        </div>
        <div class="mt-3 alert alert-warning d-flex gap-2" style="font-size: 0.7rem">
          <i class="bi bi-exclamation-triangle-fill mt-1 flex-shrink-0"></i>
          <div>Deactivating a card invalidates it immediately. The student's QR code will return "DEACTIVATED" on verification.</div>
        </div>
      </div>
    </div>`;

  // Mount card preview using CardTemplate
  setTimeout(() => {
    const mountEl = document.getElementById('detail-canvas-mount');
    if (mountEl && card) CardTemplate.render(mountEl, student, card, 'det');
  }, 100);
}

// -- REQUESTS --
function renderRequests() {
  const myReqs = Storage.getRequests().filter(r => r.studentId === studentId);
  const tbody  = document.getElementById('student-requests-tbody');
  const typeLabels = { 'first-time':'First Card','lost':'Lost Card','damaged':'Damaged','correction':'Correction','expired':'Expired' };

  if (!myReqs.length) {
    tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted small py-4">No card requests from this student.</td></tr>`;
    return;
  }

  tbody.innerHTML = myReqs.map(r => `
    <tr>
      <td><span class="fw-600 text-rp-blue" style="font-size: 0.7rem">${r.refNo}</span></td>
      <td style="font-size: 0.7rem">${typeLabels[r.type]||r.type}</td>
      <td style="font-size: 0.7rem;max-width:180px"><div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${escHtml(r.reason)}</div></td>
      <td style="font-size: 0.7rem">${formatTimeAgo(r.submittedAt)}</td>
      <td>${statusBadge(r.status)}</td>
      <td><a href="card-requests.php" class="btn-action btn-action-view"><i class="bi bi-eye"></i></a></td>
    </tr>`).join('');
}

// -- ACTIVITY --
function renderActivity() {
  const logs = Storage.getLog().filter(l => (l.target||'').includes(student.regNo) || (l.target||'').includes(student.fullName));
  const list = document.getElementById('student-activity');

  if (!logs.length) {
    list.innerHTML = '<li class="text-muted small">No specific activity recorded for this student.</li>';
    return;
  }

  const catConfig = {
    student:  { icon:'bi-person-fill', bg:'#E3F2FD', col:'#1565C0' },
    card:     { icon:'bi-credit-card-fill', bg:'#E0F2F1', col:'#00897B' },
    request:  { icon:'bi-inbox-fill', bg:'#FFF8E1', col:'#F9A825' },
  };

  list.innerHTML = logs.map(log => {
    const cat = catConfig[log.category] || catConfig.student;
    return `
      <li>
        <div class="act-icon" style="background:${cat.bg};color:${cat.col}"><i class="bi ${cat.icon}"></i></div>
        <div class="act-content">
          <div class="act-title">${escHtml(log.action)}</div>
          <div class="act-meta">${formatTimeAgo(log.createdAt)} by ${escHtml(log.adminName||'System')}</div>
        </div>
      </li>`;
  }).join('');
}

// -- STATUS CHANGE --
function applyStatusChange() {
  const newStatus = document.getElementById('new-status-sel').value;
  const reason    = document.getElementById('status-reason').value.trim();
  if (!newStatus) return;

  student.status = newStatus;
  student.updatedAt = new Date().toISOString();
  Storage.updateStudent(student);
  Storage.addLog({
    id: 'LOG'+Date.now(),
    adminId: Auth.getCurrentUser()?.id,
    adminName: Auth.getCurrentUser()?.name,
    action: `Student Status Changed to ${newStatus}`,
    target: `${student.fullName} (${student.regNo})${reason ? ' � '+reason : ''}`,
    category: 'student',
    createdAt: new Date().toISOString(),
  });

  bootstrap.Modal.getInstance(document.getElementById('statusModal'))?.hide();
  Toast.success(`Status updated to "${newStatus}".`);
  renderHero();
  renderAcademic();
}

async function deactivateThisCard() {
  const ok = await Confirm.show({ title:'Deactivate Card', message:'This card will be deactivated immediately.', confirmText:'Deactivate', type:'danger' });
  if (!ok || !card) return;
  Storage.updateCard({ ...card, status:'deactivated' });
  card = Storage.getCardByStudent(studentId);
  Storage.addLog({ id:'LOG'+Date.now(), adminId:Auth.getCurrentUser()?.id, adminName:Auth.getCurrentUser()?.name, action:'Card Deactivated', target:`${student.fullName} � Card ${card?.cardNo}`, category:'card', createdAt:new Date().toISOString() });
  Toast.success('Card deactivated.');
  renderCardTab();
}

function reactivateThisCard() {
  if (!card) return;
  Storage.updateCard({ ...card, status:'active' });
  card = Storage.getCardByStudent(studentId);
  Toast.success('Card reactivated.');
  renderCardTab();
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
