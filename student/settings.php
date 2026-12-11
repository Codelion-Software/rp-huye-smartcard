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
  <title>Settings � RP Huye Student Portal</title>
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
        <h4><i class="bi bi-gear-fill me-2 text-rp-blue"></i>Account Settings</h4>
        <p class="sp-subtitle">Manage your portal preferences and account security</p>
      </div>
    </div>

    <div class="row g-4">
      <!-- Left column -->
      <div class="col-lg-6">
        <!-- Account info -->
        <div class="form-card mb-4">
          <div class="form-card-title"><i class="bi bi-person-circle"></i>Account Information</div>
          <div class="d-flex align-items-center gap-3 p-3 mb-3 rounded-3" style="background:var(--rp-blue-pale)">
            <div class="avatar avatar-xl bg-rp-blue text-white" id="settings-avatar" style="font-size: 1.2rem;font-weight:800;background:var(--rp-blue);color:#fff">?</div>
            <div>
              <h6 class="mb-0 fw-700" id="settings-name">Student</h6>
              <div class="text-muted small" id="settings-email">�</div>
              <div class="text-muted small" id="settings-regno">�</div>
            </div>
          </div>
          <p class="text-muted small mb-0">To update your personal information, go to your <a href="profile.php">Profile</a> and submit a correction request.</p>
        </div>

        <!-- Change Password -->
        <div class="form-card">
          <div class="form-card-title"><i class="bi bi-lock-fill"></i>Change Password</div>
          <div class="alert alert-warning" style="font-size: 0.7rem"><i class="bi bi-exclamation-triangle me-1"></i>Frontend demo only � changes are not saved securely.</div>
          <div class="mb-3"><label class="form-label">Current Password</label><input type="password" class="form-control" id="s-cur-pwd" placeholder="Enter current password"></div>
          <div class="mb-3"><label class="form-label">New Password</label><input type="password" class="form-control" id="s-new-pwd" placeholder="Minimum 8 characters"></div>
          <div class="mb-3"><label class="form-label">Confirm New Password</label><input type="password" class="form-control" id="s-conf-pwd" placeholder="Repeat new password"></div>
          <button class="btn text-white" style="background:var(--rp-blue)" onclick="changePwd()"><i class="bi bi-lock me-1"></i>Change Password</button>
        </div>
      </div>

      <!-- Right column -->
      <div class="col-lg-6">
        <!-- Notification Preferences -->
        <div class="form-card mb-4">
          <div class="form-card-title"><i class="bi bi-bell-fill"></i>Notification Preferences</div>
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <div><div class="fw-600" style="font-size: 0.775rem">Card Ready Notifications</div><div class="text-muted small">When your card is ready for collection</div></div>
            <div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" checked></div>
          </div>
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <div><div class="fw-600" style="font-size: 0.775rem">Request Status Updates</div><div class="text-muted small">Card request approvals and rejections</div></div>
            <div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" checked></div>
          </div>
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <div><div class="fw-600" style="font-size: 0.775rem">Academic Announcements</div><div class="text-muted small">Important notices from the college</div></div>
            <div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" checked></div>
          </div>
          <div class="d-flex justify-content-between align-items-center py-2">
            <div><div class="fw-600" style="font-size: 0.775rem">Card Expiry Reminders</div><div class="text-muted small">30 days before card expiry</div></div>
            <div class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" checked></div>
          </div>
          <button class="btn btn-sm btn-light border mt-3 w-100" onclick="Toast.success('Preferences saved!')">Save Preferences</button>
        </div>

        <!-- Account Actions -->
        <div class="form-card">
          <div class="form-card-title text-danger"><i class="bi bi-exclamation-triangle-fill"></i>Account Actions</div>
          <div class="d-grid">
            <button class="btn btn-light border text-danger" data-action="logout"><i class="bi bi-box-arrow-right me-1"></i>Sign Out of Portal</button>
          </div>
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

StudentLayout.init('settings');

document.addEventListener('DOMContentLoaded', () => {
  if (!student) return;
  const avatarEl = document.getElementById('settings-avatar');
  if (student.photo) {
    avatarEl.innerHTML = `<img src="${student.photo}" style="width:100%;height:100%;object-fit:cover;border-radius:50%">`;
  } else {
    avatarEl.textContent = getInitials(student.fullName);
  }
  document.getElementById('settings-name').textContent  = student.fullName;
  document.getElementById('settings-email').textContent = student.email;
  document.getElementById('settings-regno').textContent = `Registration: ${student.regNo}`;
});

async function changePwd() {
  const cur  = document.getElementById('s-cur-pwd').value;
  const nw   = document.getElementById('s-new-pwd').value;
  const conf = document.getElementById('s-conf-pwd').value;
  if (!cur || !nw || !conf) { Toast.warning('All fields are required.'); return; }
  if (nw !== conf) { Toast.error('Passwords do not match.'); return; }
  if (nw.length < 8) { Toast.warning('Password must be at least 8 characters.'); return; }
  try {
    await API.me.changePassword(cur, nw);
    ['s-cur-pwd','s-new-pwd','s-conf-pwd'].forEach(id => document.getElementById(id).value = '');
    Toast.success('Password changed successfully!');
  } catch(e) { Toast.error('Password change failed', e.message); }
<<<<<<< HEAD
}
  if (nw !== conf) { Toast.error('Passwords do not match.'); return; }
  if (nw.length < 8) { Toast.warning('Password must be at least 8 characters.'); return; }
  ['s-cur-pwd','s-new-pwd','s-conf-pwd'].forEach(id => document.getElementById(id).value = '');
  Toast.success('Password changed! (Demo only)');
=======
>>>>>>> 0360521 (debugging files all students)
}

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
