<?php
// Server-side session guard – redirects to login if no session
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
  <title>My Profile – RP Huye Student Portal</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../css/variables.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/components.css">
  <link rel="stylesheet" href="../css/student.css">
  <link rel="stylesheet" href="../css/responsive.css">
</head>
<body class="student-portal">
<div id="page-loader"><div class="loader-spinner"></div><div class="loader-text">Loading…</div></div>

<!-- loader removed -->
<div class="sidebar-backdrop" id="sp-backdrop"></div>
<div id="sp-topbar"></div>

<div class="student-layout">
  <div id="sp-sidebar"></div>

  <main class="student-main">
    <div class="sp-page-header">
      <div>
        <h4><i class="bi bi-person-circle me-2 text-rp-blue"></i>My Profile</h4>
        <p class="sp-subtitle">View your academic and personal information</p>
      </div>
      <div class="d-flex gap-2">
        <a href="update-request.php" class="btn btn-sm text-white" style="background:var(--rp-blue)">
          <i class="bi bi-pencil-square me-1"></i>Update Info / Photo
        </a>
      </div>
    </div>

    <div class="row g-4">
      <!-- Photo & Summary -->
      <div class="col-md-4 col-xl-3">
        <div class="sp-card text-center p-3 mb-3">
          <div class="avatar avatar-2xl mx-auto mb-3" id="profile-photo-big" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-size: 1.7rem;font-weight:800"></div>
          <h5 class="fw-700 mb-0" id="pf-name">—</h5>
          <div class="text-muted small mb-2" id="pf-regno">—</div>
          <div id="pf-status-badge" class="mb-3"></div>
          <div id="pf-pending-update" class="mb-3"></div>
          <div style="font-size: 0.7rem;color:var(--text-muted)" id="pf-quick-info"></div>
          <div class="d-grid gap-2 mt-3">
            <a href="my-card.php" class="btn btn-sm text-white" style="background:var(--rp-blue)"><i class="bi bi-credit-card me-1"></i>View My Card</a>
            <a href="update-request.php" class="btn btn-sm btn-light border"><i class="bi bi-pencil-square me-1"></i>Update Info / Photo</a>
          </div>
        </div>
      </div>

      <!-- Details -->
      <div class="col-md-8 col-xl-9">
        <div class="form-card mb-3">
          <div class="form-card-title"><i class="bi bi-person-fill"></i>Personal Information</div>
          <div id="personal-details"></div>
        </div>
        <div class="form-card mb-3">
          <div class="form-card-title"><i class="bi bi-mortarboard-fill"></i>Academic Information</div>
          <div id="academic-details"></div>
        </div>
        <div class="form-card">
          <div class="form-card-title"><i class="bi bi-telephone-fill"></i>Emergency Contact</div>
          <div id="emergency-details"></div>
        </div>
      </div>
    </div>
  </main>
</div>

<div id="sp-footer"></div>

<div class="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script>
<script src="../js/auth.js"></script>
<script src="../js/app.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/student-layout.js"></script>
<script>
// Student page – loaded via API (see DOMContentLoaded guard)
let student = null;

StudentLayout.init('profile');

document.addEventListener('DOMContentLoaded', () => {
  if (!student) { Auth.logout(); return; }

  const photoEl = document.getElementById('profile-photo-big');
  if (student.photo) {
    photoEl.innerHTML = `<img src="${student.photo}" style="width:100%;height:100%;object-fit:cover;border-radius:50%" onerror="this.parentElement.textContent='${getInitials(student.fullName)}'">`;
  } else {
    photoEl.textContent = getInitials(student.fullName);
  }

  document.getElementById('pf-name').textContent         = student.fullName;
  document.getElementById('pf-regno').textContent        = student.regNo;
  document.getElementById('pf-status-badge').innerHTML   = statusBadge(student.status);
  document.getElementById('pf-quick-info').innerHTML     = `
    <div class="mb-1 fw-600">${Storage.getDeptName(student.deptId).split(' ').slice(0,3).join(' ')}</div>
    <div class="mb-1">${Storage.getProgName(student.progId)}</div>
    <div>${Storage.getLevelName(student.level)} · ${Storage.getYearLabel(student.academicYear)}</div>`;

  const dr = (label, value) =>
    `<div class="detail-row"><div class="detail-label">${escHtml(label)}</div><div class="detail-value">${escHtml(String(value||'—'))}</div></div>`;

  document.getElementById('personal-details').innerHTML =
    dr('Full Name',    student.fullName)      +
    dr('Gender',       student.gender)        +
    dr('Date of Birth',formatDate(student.dob)) +
    dr('Nationality',  student.nationality)   +
    dr('Email',        student.email)         +
    dr('Phone',        student.phone)         +
    dr('Address',      student.address||'—');

  document.getElementById('academic-details').innerHTML =
    dr('Registration No',       student.regNo)                       +
    dr('College',               'Huye College')                      +
    dr('Department',            Storage.getDeptName(student.deptId)) +
    dr('Programme',             Storage.getProgName(student.progId)) +
    dr('Level',                 Storage.getLevelName(student.level)) +
    dr('Academic Year',         Storage.getYearLabel(student.academicYear)) +
    dr('Intake',                student.intake||'—')                 +
    dr('Admission Date',        formatDate(student.admissionDate))   +
    dr('Expected Graduation',   formatDate(student.graduationDate))  +
    dr('Sponsorship',           student.sponsorship||'—')            +
    dr('Academic Status',       student.status);

  document.getElementById('emergency-details').innerHTML =
    dr('Contact Name',  student.emergencyName||'—')  +
    dr('Contact Phone', student.emergencyPhone||'—');

  /* Pending update request banner */
  const pending = Storage.getPendingStudentUpdate ? Storage.getPendingStudentUpdate(student.id) : null;
  const pendEl = document.getElementById('pf-pending-update');
  if (pending && pendEl) {
    pendEl.innerHTML = `
      <div class="rounded p-2" style="background:var(--rp-orange-light);border-left:3px solid var(--status-pending)">
        <div style="font-size: var(--font-size-xxs);color:var(--rp-orange)">
          <i class="bi bi-hourglass-split me-1"></i>Update request <strong>${escHtml(pending.refNo)}</strong> is pending admin approval.
          <a href="update-request.php" style="color:var(--rp-blue)">View details</a>
        </div>
      </div>`;
  }
});



// ── API Student Guard ──
document.addEventListener('DOMContentLoaded', async function _apiGuard() {
  document.removeEventListener('DOMContentLoaded', _apiGuard);
  const _u = await Auth.requireStudent();
  if (!_u) return;
  student = _u;
  if (typeof initPage === 'function') initPage(student);
});
</script>
</body>
</html>
