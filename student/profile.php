<?php
// Server-side session guard – redirects to login if no session
session_name('rp_sc_session');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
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
StudentLayout.init('profile');
document.addEventListener('DOMContentLoaded', async () => {
  if (!await Auth.requireStudent()) return;
  await run(async () => {
    const s = (await API.me.profile()).data;
    $id('profile-photo-big').innerHTML = s.photo ? `<img src="${escHtml(s.photo)}" style="width:100%;height:100%;object-fit:cover;border-radius:50%">` : escHtml(getInitials(s.fullName));
    $id('pf-name').textContent = s.fullName; $id('pf-regno').textContent = s.regNo;
    $id('pf-status-badge').innerHTML = statusBadge(s.status);
    $id('pf-quick-info').innerHTML = [s.deptName, s.progName, s.levelName + ' · ' + s.yearLabel].map(x => `<div class="mb-1">${escHtml(x)}</div>`).join('');
    const rows = list => list.map(([l, v]) => detail(l, v)).join('');
    $id('personal-details').innerHTML = rows([['Full Name', s.fullName], ['Gender', s.gender], ['Date of Birth', formatDate(s.dob)], ['Nationality', s.nationality], ['Email', s.email], ['Phone', s.phone], ['Address', s.address]]);
    $id('academic-details').innerHTML = rows([['Registration No', s.regNo], ['College', 'Huye College'], ['Department', s.deptName], ['Programme', s.progName], ['Level', s.levelName], ['Academic Year', s.yearLabel], ['Intake', s.intake], ['Admission Date', formatDate(s.admissionDate)], ['Sponsorship', s.sponsorship], ['Academic Status', s.status]]);
    $id('emergency-details').innerHTML = rows([['Contact Name', s.emergencyName], ['Contact Phone', s.emergencyPhone]]);
    const p = (await API.me.updateRequests()).data.find(u => u.status === 'pending');
    if (p && $id('pf-pending-update')) $id('pf-pending-update').innerHTML = `<div class="alert alert-warning small">Update request <strong>${escHtml(p.refNo)}</strong> is pending admin approval.</div>`;
  });
});
</script>
</body>
</html>
