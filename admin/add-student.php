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
  <title>Add Student � RP Huye SmartCard Admin</title>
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
      <div class="nav-item-wrapper"><a href="add-student.php" class="nav-link-rp active"><i class="nav-icon bi bi-person-plus-fill"></i><span class="nav-label">Add Student</span></a></div>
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
      <div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div>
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
        <span class="tb-current" id="page-title-breadcrumb">Add Student</span>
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
          <h4 id="form-page-title"><i class="bi bi-person-plus-fill me-2 text-rp-blue"></i>Add New Student</h4>
          <p>Register a new student at RP Huye College</p>
        </div>
        <div class="d-flex gap-2">
          <a href="students.php" class="btn btn-sm btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Students</a>
        </div>
      </div>

      <form id="student-form" novalidate>
        <div class="split-panel">
          <!-- Left col: forms -->
          <div>
            <!-- Personal Information -->
            <div class="form-card">
              <div class="form-card-title"><i class="bi bi-person-fill"></i>Personal Information</div>
              <div class="row g-3">
                <div class="col-md-4">
                  <label class="form-label">First Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="f-firstName" data-validate='["required","noSpecial"]' placeholder="e.g. Amina">
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Middle Name</label>
                  <input type="text" class="form-control" id="f-middleName" placeholder="Optional">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Last Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="f-lastName" data-validate='["required","noSpecial"]' placeholder="e.g. UMUTONIWASE">
                </div>
                <div class="col-md-4">
                  <label class="form-label">Gender <span class="text-danger">*</span></label>
                  <select class="form-select" id="f-gender" data-validate='["required"]'>
                    <option value="">Select�</option>
                    <option>Male</option>
                    <option>Female</option>
                  </select>
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                  <input type="date" class="form-control" id="f-dob" data-validate='["required","date"]'>
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Nationality <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="f-nationality" value="Rwandan" data-validate='["required"]'>
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Email Address <span class="text-danger">*</span></label>
                  <input type="email" class="form-control" id="f-email" data-validate='["required","email"]' placeholder="student@rp.ac.rw">
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                  <input type="tel" class="form-control" id="f-phone" data-validate='["required","phone"]' placeholder="+250 788 000 000">
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-12">
                  <label class="form-label">Address</label>
                  <input type="text" class="form-control" id="f-address" placeholder="District, Province">
                </div>
              </div>
            </div>

            <!-- Academic Information -->
            <div class="form-card">
              <div class="form-card-title"><i class="bi bi-mortarboard-fill"></i>Academic Information</div>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Registration Number <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="f-regNo" data-validate='["required","regNo"]' placeholder="25RP10000" style="text-transform:uppercase">
                  <div class="invalid-feedback"></div>
                  <div class="form-text">Format: YYRPnnnnn (e.g. 25RP10198)</div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Student ID (Auto)</label>
                  <input type="text" class="form-control" id="f-studentId" readonly placeholder="Auto-generated" style="background:#f8f9fa">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Department <span class="text-danger">*</span></label>
                  <select class="form-select" id="f-dept" data-validate='["required"]' onchange="filterProgrammes()">
                    <option value="">Select Department�</option>
                  </select>
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Programme <span class="text-danger">*</span></label>
                  <select class="form-select" id="f-prog" data-validate='["required"]'>
                    <option value="">Select Programme�</option>
                  </select>
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Academic Level <span class="text-danger">*</span></label>
                  <select class="form-select" id="f-level" data-validate='["required"]'>
                    <option value="">Select Level�</option>
                  </select>
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Academic Year <span class="text-danger">*</span></label>
                  <select class="form-select" id="f-year" data-validate='["required"]'>
                    <option value="">Select Year�</option>
                  </select>
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-4">
                  <label class="form-label">Semester <span class="text-danger">*</span></label>
                  <select class="form-select" id="f-semester" data-validate='["required"]'>
                    <option value="">Select�</option>
                  </select>
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Intake</label>
                  <select class="form-select" id="f-intake">
                    <option value="">Select Intake�</option>
                  </select>
                </div>
                <div class="col-md-3">
                  <label class="form-label">Admission Date <span class="text-danger">*</span></label>
                  <input type="date" class="form-control" id="f-admissionDate" data-validate='["required","date"]'>
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-3">
                  <label class="form-label">Expected Graduation</label>
                  <input type="date" class="form-control" id="f-graduationDate">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Student Status <span class="text-danger">*</span></label>
                  <select class="form-select" id="f-status" data-validate='["required"]'>
                    <option value="">Select Status�</option>
                  </select>
                  <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Sponsorship</label>
                  <select class="form-select" id="f-sponsorship">
                    <option value="Government">Government</option>
                    <option value="Private">Private</option>
                    <option value="Scholarship">Scholarship</option>
                    <option value="Other">Other</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Emergency Contact -->
            <div class="form-card">
              <div class="form-card-title"><i class="bi bi-telephone-fill"></i>Emergency Contact</div>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Emergency Contact Name</label>
                  <input type="text" class="form-control" id="f-emergencyName" placeholder="Full name">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Emergency Contact Phone</label>
                  <input type="tel" class="form-control" id="f-emergencyPhone" placeholder="+250 788 000 000">
                </div>
              </div>
            </div>
          </div>

          <!-- Right col: photo -->
          <div>
            <div class="form-card position-sticky" style="top:80px">
              <div class="form-card-title"><i class="bi bi-camera-fill"></i>Student Photograph</div>
              <div class="photo-upload-zone" id="photo-zone" onclick="document.getElementById('photo-input').click()">
                <input type="file" id="photo-input" accept="image/jpeg,image/png,image/webp" style="display:none" onchange="handlePhotoUpload(this)">
                <img class="upload-preview" id="photo-preview" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='120'%3E%3Crect width='100%25' height='100%25' fill='%23e9ecef'/%3E%3Ctext x='50%25' y='55%25' text-anchor='middle' font-size='40' fill='%23adb5bd'%3E%3C/text%3E%3C/svg%3E" alt="Photo preview">
                <i class="upload-icon bi bi-camera-fill" id="upload-icon-hint"></i>
                <p class="text-muted mb-0" style="font-size: 0.7rem" id="upload-hint">Click to upload photo<br><small>JPEG or PNG, max 2MB</small></p>
              </div>
              <p class="form-text mt-2">Photo should be a clear passport-style photograph. It will appear on the student ID card.</p>

              <!-- Preview card -->
              <div class="mt-3">
                <div class="form-card-title"><i class="bi bi-credit-card"></i>Card Preview</div>
                <div class="text-center p-2">
                  <div style="display:inline-block;background:#f0f6ff;border:2px dashed var(--border-color);border-radius:10px;padding:12px;min-width:200px">
                    <div style="font-size: 0.65rem;color:var(--text-muted)">Card preview will appear after saving</div>
                    <i class="bi bi-credit-card-2-front-fill" style="font-size: 2.5rem;color:var(--border-color);display:block;margin-top:0.5rem"></i>
                  </div>
                </div>
              </div>

              <!-- Action Buttons -->
              <div class="d-grid gap-2 mt-3">
                <button type="button" class="btn text-white fw-600" style="background:var(--rp-blue)" onclick="submitForm(false)">
                  <i class="bi bi-check-circle me-1"></i><span id="submit-btn-label">Save Student</span>
                </button>
                <button type="button" class="btn text-white" style="background:var(--rp-teal)" onclick="submitForm(true)" id="save-and-card-btn">
                  <i class="bi bi-credit-card me-1"></i>Save & Generate Card
                </button>
                <button type="button" class="btn btn-light border" onclick="resetForm()">
                  <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Form
                </button>
              </div>
            </div>
          </div>
        </div>
      </form>

    </main>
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
<script src="../js/validation.js"></script>

<script>
let _editMode = false, _editId = null, _user = null;
(async () => {
  _user = await Auth.requireAdmin(); if (!_user) return;
  const params = new URLSearchParams(location.search);
  _editId = params.get('edit') ? parseInt(params.get('edit')) : null;
  _editMode = !!_editId;
  if (_editMode) {
    document.getElementById('form-page-title').innerHTML = '<i class="bi bi-pencil-fill me-2 text-rp-blue"></i>Edit Student';
    document.getElementById('page-title-breadcrumb').textContent = 'Edit Student';
    document.getElementById('submit-btn-label').textContent = 'Update Student';
  }
  await loadDropdowns();
  if (_editMode) await loadEditData(_editId);
})();

async function loadDropdowns() {
  try {
    const [aR, dR] = await Promise.all([API.academics(), API.departments()]);
    const a = aR.data || {};
    const depts = dR.data || [];
    // Departments
    const deptSel = document.getElementById('f-dept');
    depts.forEach(d => deptSel.add(new Option(d.code + ' – ' + d.name, d.id)));
    // Programmes (all, filtered on dept change)
    await loadProgsForDept(depts[0]?.id || '');
    // Levels
    const levelSel = document.getElementById('f-level');
    (a.levels || []).forEach(l => levelSel.add(new Option(l.name, l.id)));
    // Years
    const yearSel = document.getElementById('f-year');
    (a.years || []).forEach(y => { const o = new Option(y.label, y.id); if(y.current) o.selected = true; yearSel.add(o); });
    // Semesters
    const semSel = document.getElementById('f-semester');
    (a.semesters || []).forEach(s => semSel.add(new Option(s.name, s.id)));
    // Intakes
    const intakeSel = document.getElementById('f-intake');
    (a.intakes || []).forEach(i => intakeSel.add(new Option(String(i), String(i))));
    // Statuses
    const statusSel = document.getElementById('f-status');
    (a.statuses || ['Active','Inactive','Suspended','Graduated','Deferred','Withdrawn']).forEach(s => statusSel.add(new Option(s,s)));
    statusSel.value = 'Active';
  } catch(e) { Toast.error('Could not load dropdowns', e.message); }
}

async function loadProgsForDept(deptId) {
  const progSel = document.getElementById('f-prog');
  if (!progSel) return;
  progSel.innerHTML = '<option value="">Select Programme…</option>';
  try {
    const r = await API.programmes(deptId ? 'departmentId='+deptId : '');
    (r.data || []).forEach(p => progSel.add(new Option(p.code + ' – ' + p.name, p.id)));
  } catch(e) {}
}

function filterProgrammes() {
  const deptId = document.getElementById('f-dept').value;
  loadProgsForDept(deptId);
}

function handlePhotoUpload(input) {
  const file = input.files && input.files[0];
  if (!file) return;
  if (file.size > 2 * 1024 * 1024) { Toast.warning('File too large', 'Maximum 2 MB.'); return; }
  const reader = new FileReader();
  reader.onload = e => {
    const prev = document.getElementById('photo-preview');
    if (prev) prev.src = e.target.result;
    document.getElementById('upload-hint').textContent = 'Click to change photo';
    const hint = document.getElementById('upload-icon-hint');
    if (hint) hint.style.display = 'none';
  };
  reader.readAsDataURL(file);
}

async function loadEditData(id) {
  try {
    const r = await API.students.get(id);
    const s = r.data;
    document.getElementById('f-firstName').value    = s.firstName    || '';
    document.getElementById('f-middleName').value   = s.middleName   || '';
    document.getElementById('f-lastName').value     = s.lastName     || '';
    document.getElementById('f-gender').value       = s.gender       || '';
    document.getElementById('f-dob').value          = s.dob          || '';
    document.getElementById('f-nationality').value  = s.nationality  || 'Rwandan';
    document.getElementById('f-email').value        = s.email        || '';
    document.getElementById('f-phone').value        = s.phone        || '';
    document.getElementById('f-address').value      = s.address      || '';
    document.getElementById('f-regNo').value        = s.regNo        || '';
    document.getElementById('f-dept').value         = s.deptId       || '';
    await loadProgsForDept(s.deptId);
    document.getElementById('f-prog').value         = s.progId       || '';
    document.getElementById('f-level').value        = s.levelId      || '';
    document.getElementById('f-year').value         = s.academicYearId || '';
    document.getElementById('f-semester').value     = s.semesterId   || '';
    document.getElementById('f-admissionDate').value= s.admissionDate|| '';
    document.getElementById('f-graduationDate').value = s.graduationDate || '';
    document.getElementById('f-status').value       = s.status       || 'Active';
    document.getElementById('f-sponsorship').value  = s.sponsorship  || 'Government';
    document.getElementById('f-emergencyName').value  = s.emergencyName  || '';
    document.getElementById('f-emergencyPhone').value = s.emergencyPhone || '';
    if (s.photo) {
      const prev = document.getElementById('photo-preview');
      if (prev) prev.src = s.photo;
    }
  } catch(e) { Toast.error('Could not load student data', e.message); }
}

async function submitForm(goToCard) {
<<<<<<< HEAD
  // Clear previous errors
  document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

  const regNo = document.getElementById('f-regNo').value.trim().toUpperCase();
  const firstName = document.getElementById('f-firstName').value.trim();
  const lastName  = document.getElementById('f-lastName').value.trim();
  const gender    = document.getElementById('f-gender').value;
  const dob       = document.getElementById('f-dob').value;
  const email     = document.getElementById('f-email').value.trim();
  const phone     = document.getElementById('f-phone').value.trim();
  const deptId    = document.getElementById('f-dept').value;
  const progId    = document.getElementById('f-prog').value;
  const levelId   = document.getElementById('f-level').value;
  const yearId    = document.getElementById('f-year').value;
  const semId     = document.getElementById('f-semester').value;
  const admDate   = document.getElementById('f-admissionDate').value;
  const status    = document.getElementById('f-status').value;
  const sponsor   = document.getElementById('f-sponsorship').value;

  // Validate required fields
  let hasError = false;
  const required = [
    ['f-regNo', regNo, 'Registration number is required (e.g. 25RP10198)'],
    ['f-firstName', firstName, 'First name is required'],
    ['f-lastName', lastName, 'Last name is required'],
    ['f-gender', gender, 'Gender is required'],
    ['f-dob', dob, 'Date of birth is required'],
    ['f-email', email, 'Email is required'],
    ['f-phone', phone, 'Phone is required'],
    ['f-dept', deptId, 'Department is required'],
    ['f-prog', progId, 'Programme is required'],
    ['f-level', levelId, 'Level is required'],
    ['f-year', yearId, 'Academic year is required'],
    ['f-semester', semId, 'Semester is required'],
    ['f-admissionDate', admDate, 'Admission date is required'],
  ];
  for (const [id, val, msg] of required) {
    if (!val) {
      const el = document.getElementById(id);
      if (el) el.classList.add('is-invalid');
      hasError = true;
    }
  }
  if (hasError) {
    Toast.error('Missing required fields', 'Please fill in all highlighted fields.');
    document.querySelector('.is-invalid')?.scrollIntoView({behavior:'smooth', block:'center'});
    return;
  }

  // Validate regNo format
  if (!/^\d{2}RP\d{5}$/.test(regNo)) {
    document.getElementById('f-regNo').classList.add('is-invalid');
    Toast.error('Invalid registration number', 'Format must be like 25RP10198 (2 digits + RP + 5 digits)');
    return;
  }

  if (!_editMode) {
    try {
      const cr = await API.students.checkReg(regNo);
      if (!cr.data?.available) {
        document.getElementById('f-regNo').classList.add('is-invalid');
        Toast.error('Duplicate registration number', 'A student with reg no ' + regNo + ' already exists.');
        return;
      }
    } catch(e) {}
  }

  const fd = new FormData();
  fd.append('regNo', regNo);
  fd.append('firstName',      firstName);
  fd.append('middleName',     document.getElementById('f-middleName').value.trim());
  fd.append('lastName',       lastName.toUpperCase());
  fd.append('gender',         gender);
  fd.append('dob',            dob);
  fd.append('nationality',    document.getElementById('f-nationality').value.trim() || 'Rwandan');
  fd.append('email',          email.toLowerCase());
  fd.append('phone',          phone);
  fd.append('address',        document.getElementById('f-address')?.value.trim() || '');
  fd.append('departmentId',   deptId);
  fd.append('programmeId',    progId);
  fd.append('levelId',        levelId);
  fd.append('academicYearId', yearId);
  fd.append('semesterId',     semId);
  fd.append('admissionDate',  admDate);
  fd.append('graduationDate', document.getElementById('f-graduationDate')?.value || '');
  fd.append('status',         status);
  fd.append('sponsorship',    sponsor);
  fd.append('emergencyName',  document.getElementById('f-emergencyName')?.value || '');
  fd.append('emergencyPhone', document.getElementById('f-emergencyPhone')?.value || '');
  fd.append('createLogin',    '1');

  const photoInput = document.getElementById('photo-input');
  if (photoInput && photoInput.files && photoInput.files[0]) {
    fd.append('photo', photoInput.files[0]);
  }

  if (_editMode) fd.append('_method', 'PUT');

  // Show saving state
  const btn = document.querySelector('[onclick*="submitForm"]');
  if (btn) { btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Saving…'; }

=======
  const regNo = document.getElementById('f-regNo').value.trim().toUpperCase();
  if (!regNo) { Toast.warning('Registration number is required.'); return; }
  if (!_editMode) {
    // Check for duplicate regNo
    try {
      const cr = await API.students.checkReg(regNo);
      if (!cr.data?.available) { Toast.error('Duplicate', 'A student with this registration number already exists.'); return; }
    } catch(e) {}
  }
  const fd = new FormData();
  fd.append('regNo', regNo);
  fd.append('firstName',    document.getElementById('f-firstName').value.trim());
  fd.append('middleName',   document.getElementById('f-middleName').value.trim());
  fd.append('lastName',     document.getElementById('f-lastName').value.trim().toUpperCase());
  fd.append('gender',       document.getElementById('f-gender').value);
  fd.append('dob',          document.getElementById('f-dob').value);
  fd.append('nationality',  document.getElementById('f-nationality').value.trim() || 'Rwandan');
  fd.append('email',        document.getElementById('f-email').value.trim().toLowerCase());
  fd.append('phone',        document.getElementById('f-phone').value.trim());
  fd.append('address',      document.getElementById('f-address').value.trim());
  fd.append('departmentId', document.getElementById('f-dept').value);
  fd.append('programmeId',  document.getElementById('f-prog').value);
  fd.append('levelId',      document.getElementById('f-level').value);
  fd.append('academicYearId', document.getElementById('f-year').value);
  fd.append('semesterId',   document.getElementById('f-semester').value);
  fd.append('admissionDate',document.getElementById('f-admissionDate').value);
  fd.append('graduationDate',document.getElementById('f-graduationDate')?.value || '');
  fd.append('status',       document.getElementById('f-status').value);
  fd.append('sponsorship',  document.getElementById('f-sponsorship').value);
  fd.append('emergencyName',document.getElementById('f-emergencyName')?.value || '');
  fd.append('emergencyPhone',document.getElementById('f-emergencyPhone')?.value || '');
  fd.append('createLogin',  '1'); // Always create login with Student@123
  const photoInput = document.querySelector('input[type=file]');
  if (photoInput && photoInput.files && photoInput.files[0]) fd.append('photo', photoInput.files[0]);
  if (_editMode) fd.append('_method', 'PUT');
>>>>>>> 0360521 (debugging files all students)
  try {
    let r;
    if (_editMode) r = await API.upload('/students/' + _editId, fd);
    else r = await API.upload('/students', fd);
    const s = r.data?.student || r.data;
<<<<<<< HEAD
    Toast.success(_editMode ? 'Student updated successfully!' : `Student registered! Login: ${s?.regNo || regNo} / Student@123`);
    setTimeout(() => {
      if (goToCard && s?.id) location.href = 'card-management.php?student=' + s.id;
      else location.href = 'students.php';
    }, 1500);
  } catch(e) {
    if (btn) { btn.disabled = false; btn.innerHTML = '<i class="bi bi-check-circle me-1"></i><span id="submit-btn-label">' + (_editMode ? 'Update Student' : 'Save Student') + '</span>'; }
    Toast.error('Error saving student', e.message);
  }
=======
    Toast.success(_editMode ? 'Student updated!' : `Student registered! Login: ${s?.regNo || regNo} / Student@123`);
    setTimeout(() => {
      if (goToCard && s?.id) location.href = 'card-management.php?student=' + s.id;
      else location.href = 'students.php';
    }, 1200);
  } catch(e) { Toast.error('Error saving student', e.message); }
>>>>>>> 0360521 (debugging files all students)
}
</script>
</body>
</html>
