<?php
session_name('rp_sc_session');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: /rp-huye-smartcard/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Settings – RP Huye SmartCard</title>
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
  <nav class="sidebar" id="sidebar">
    <div class="sidebar-brand">
      <div class="brand-logo"><img data-rp-logo src="" alt="RP" class="rp-logo-img rp-logo-nav" style="width:36px;height:36px"><span class="brand-initials" style="display:none">RP</span></div>
      <div class="brand-text"><div class="brand-name" id="sidebar-college-short">RP SmartCard</div><div class="brand-sub">Admin Panel</div></div>
    </div>
    <div class="sidebar-nav">
      <div class="nav-section-label">Main</div>
      <div class="nav-item-wrapper"><a href="dashboard.php" class="nav-link-rp"><i class="nav-icon bi bi-speedometer2"></i><span class="nav-label">Dashboard</span></a></div>
      <div class="nav-section-label perm-section" data-perm="view-students">Students</div>
      <div class="nav-item-wrapper perm-item" data-perm="view-students"><a href="students.php" class="nav-link-rp"><i class="nav-icon bi bi-people-fill"></i><span class="nav-label">All Students</span></a></div>
      <div class="nav-item-wrapper perm-item" data-perm="add-student"><a href="add-student.php" class="nav-link-rp"><i class="nav-icon bi bi-person-plus-fill"></i><span class="nav-label">Add Student</span></a></div>
      <div class="nav-section-label">Academic</div>
      <div class="nav-item-wrapper perm-item" data-perm="manage-departments"><a href="departments.php" class="nav-link-rp"><i class="nav-icon bi bi-building"></i><span class="nav-label">Departments</span></a></div>
      <div class="nav-item-wrapper perm-item" data-perm="manage-programmes"><a href="programmes.php" class="nav-link-rp"><i class="nav-icon bi bi-mortarboard-fill"></i><span class="nav-label">Programmes</span></a></div>
      <div class="nav-item-wrapper perm-item" data-perm="manage-academics"><a href="academics.php" class="nav-link-rp"><i class="nav-icon bi bi-calendar3"></i><span class="nav-label">Academic Years</span></a></div>
      <div class="nav-section-label">ID Cards</div>
      <div class="nav-item-wrapper perm-item" data-perm="generate-card"><a href="card-management.php" class="nav-link-rp"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div>
      <div class="nav-item-wrapper perm-item" data-perm="view-requests"><a href="card-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs" style="display:none">0</span></a></div>
      <div class="nav-item-wrapper perm-item" data-perm="approve-updates"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="display:none;background:var(--rp-orange)">0</span></a></div>
      <div class="nav-section-label">Management</div>
      <div class="nav-item-wrapper perm-item" data-perm="send-notification"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div>
      <div class="nav-item-wrapper perm-item" data-perm="view-reports"><a href="reports.php" class="nav-link-rp"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div>
      <div class="nav-item-wrapper perm-item" data-perm="view-activity-logs"><a href="activity-logs.php" class="nav-link-rp"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div>
      <div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp active"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer"><div class="sidebar-user"><div class="user-avatar" id="sidebar-avatar">SA</div><div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Admin</div></div></div></div>
  </nav>

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb"><a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span><span class="tb-current">Settings</span></div>
      <div class="topbar-spacer"></div>
      <div class="topbar-actions">
        <div class="dropdown"><div class="topbar-user" data-bs-toggle="dropdown"><div class="avatar avatar-sm bg-rp-blue text-white" id="topbar-user-avatar">SA</div><div class="d-none d-md-block"><div class="user-name" id="topbar-user-name">Admin</div><div class="user-role-label" id="topbar-user-role">Role</div></div></div>
          <ul class="dropdown-menu dropdown-menu-end shadow" style="border:none;border-radius:0.75rem">
            <li><a class="dropdown-item text-danger" href="#" data-action="logout"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
          </ul>
        </div>
      </div>
    </header>

    <main class="content-area">
      <div class="page-header"><div class="page-title-block"><h4><i class="bi bi-gear-fill me-2 text-rp-blue"></i>System Settings</h4><p>Configure system preferences and college information</p></div></div>

      <div class="row g-4">
        <!-- Left Tabs -->
        <div class="col-xl-3">
          <div class="bg-white rounded-4 border p-2" style="border-color:var(--border-light)!important">
            <div class="nav flex-column gap-1" id="settings-tabs">
              <button class="btn text-start px-3 py-2 rounded-3 fw-600" style="font-size:0.775rem" onclick="showTab('college',this)"><i class="bi bi-building me-2"></i>College Info</button>
              <button class="btn text-start px-3 py-2 rounded-3" style="font-size:0.775rem" onclick="showTab('card-template',this)"><i class="bi bi-credit-card me-2"></i>Card Template</button>
              <button class="btn text-start px-3 py-2 rounded-3" style="font-size:0.775rem" onclick="showTab('profile',this)"><i class="bi bi-person-circle me-2"></i>My Profile</button>
              <button class="btn text-start px-3 py-2 rounded-3" id="security-tab-btn" style="font-size:0.775rem" onclick="showTab('security',this)"><i class="bi bi-lock me-2"></i>Security</button>
              <button class="btn text-start px-3 py-2 rounded-3 perm-item" data-perm="assign-roles" id="roles-tab-btn" style="font-size:0.775rem;display:none" onclick="showTab('roles',this)"><i class="bi bi-shield-lock me-2"></i>Role Management</button>
              <button class="btn text-start px-3 py-2 rounded-3 perm-item" data-perm="assign-roles" style="font-size:0.775rem;display:none" onclick="showTab('admin-users',this)"><i class="bi bi-people me-2"></i>Admin Users</button>
              <hr class="my-1">
              <button class="btn text-start px-3 py-2 rounded-3 text-danger" style="font-size:0.775rem" data-action="logout"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</button>
            </div>
          </div>
        </div>

        <!-- Right Panels -->
        <div class="col-xl-9">

          <!-- COLLEGE INFO -->
          <div class="settings-tab" id="tab-college" style="display:none">
            <div class="form-card">
              <div class="form-card-title"><i class="bi bi-building"></i>College Information</div>
              <div class="alert alert-info" style="font-size:0.7rem"><i class="bi bi-info-circle me-2"></i>These settings appear on student ID cards and throughout the system.</div>
              <div class="row g-3">
                <div class="col-md-8"><label class="form-label">College Full Name</label><input type="text" class="form-control" id="s-college-name" placeholder="Rwanda Polytechnic – Huye College"></div>
                <div class="col-md-4"><label class="form-label">Short Name</label><input type="text" class="form-control" id="s-college-short" placeholder="RP Huye"></div>
                <div class="col-12"><label class="form-label">Address</label><input type="text" class="form-control" id="s-address"></div>
                <div class="col-md-4"><label class="form-label">P.O. Box</label><input type="text" class="form-control" id="s-pobox"></div>
                <div class="col-md-4"><label class="form-label">Email</label><input type="email" class="form-control" id="s-email"></div>
                <div class="col-md-4"><label class="form-label">Website</label><input type="text" class="form-control" id="s-website"></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input type="text" class="form-control" id="s-phone"></div>
                <div class="col-md-6"><label class="form-label">Principal Name</label><input type="text" class="form-control" id="s-principal"></div>
                <div class="col-12"><label class="form-label">Card Motto</label><input type="text" class="form-control" id="s-motto" placeholder="Skills for a better destiny"></div>
              </div>
              <div class="d-flex gap-2 mt-3">
                <button class="btn text-white" style="background:var(--rp-blue)" onclick="saveCollegeSettings()"><i class="bi bi-check-circle me-1"></i>Save Settings</button>
                <span id="college-save-msg" class="text-success small align-self-center" style="display:none"><i class="bi bi-check2-circle me-1"></i>Saved successfully</span>
              </div>
            </div>
          </div>

          <!-- CARD TEMPLATE -->
          <div class="settings-tab" id="tab-card-template" style="display:none">
            <div class="form-card">
              <div class="form-card-title"><i class="bi bi-credit-card"></i>Card Template Settings</div>
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Card Validity (months)</label><input type="number" class="form-control" id="s-card-validity" min="1" max="60" value="12"></div>
                <div class="col-md-6"><label class="form-label">Card Size</label><select class="form-select"><option>CR-80 Standard (3.375" × 2.125")</option></select></div>
                <div class="col-12">
                  <div class="bg-light rounded-3 p-3" style="font-size:0.7rem"><strong><i class="bi bi-info-circle me-1"></i>Note:</strong> The card template uses the official RP Huye design. Validity period affects when new cards expire from their issue date.</div>
                </div>
              </div>
              <button class="btn text-white mt-3" style="background:var(--rp-blue)" onclick="saveCardSettings()"><i class="bi bi-check-circle me-1"></i>Save Card Settings</button>
            </div>
          </div>

          <!-- MY PROFILE -->
          <div class="settings-tab" id="tab-profile" style="display:none">
            <div class="form-card">
              <div class="form-card-title"><i class="bi bi-person-circle"></i>My Profile</div>
              <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded-3" style="background:var(--rp-blue-pale)">
                <div class="avatar avatar-xl bg-rp-blue text-white" style="font-size:1.25rem;font-weight:800;width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:var(--rp-blue);color:#fff" id="profile-avatar">SA</div>
                <div>
                  <h5 class="mb-0 fw-700" id="profile-name-display">Admin</h5>
                  <div class="text-muted small" id="profile-email-display">admin@rp.ac.rw</div>
                  <div class="mt-1" id="profile-role-badge"><span class="badge bg-primary bg-opacity-10 text-primary">Super Administrator</span></div>
                </div>
              </div>
              <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" class="form-control" id="p-name"></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" id="p-email"></div>
                <div class="col-md-6"><label class="form-label">Role</label><input type="text" class="form-control" id="p-role" readonly style="background:#f8f9fa"></div>
              </div>
              <div class="d-flex gap-2 mt-3">
                <button class="btn text-white" style="background:var(--rp-blue)" onclick="saveProfile()"><i class="bi bi-check-circle me-1"></i>Update Profile</button>
              </div>
            </div>
          </div>

          <!-- SECURITY -->
          <div class="settings-tab" id="tab-security" style="display:none">
            <div class="form-card">
              <div class="form-card-title"><i class="bi bi-lock"></i>Change Password</div>
              <div class="alert alert-info" style="font-size:0.7rem"><i class="bi bi-info-circle me-2"></i>Password must be at least 8 characters with uppercase, lowercase, digit and symbol (e.g. Admin@123).</div>
              <div class="row g-3" style="max-width:450px">
                <div class="col-12"><label class="form-label">Current Password</label><input type="password" class="form-control" id="s-current-pwd" placeholder="Enter current password"></div>
                <div class="col-12"><label class="form-label">New Password</label><input type="password" class="form-control" id="s-new-pwd" placeholder="Minimum 8 chars with uppercase and symbol"></div>
                <div class="col-12"><label class="form-label">Confirm New Password</label><input type="password" class="form-control" id="s-confirm-pwd" placeholder="Repeat new password"></div>
              </div>
              <button class="btn text-white mt-3" style="background:var(--rp-blue)" onclick="changePassword()"><i class="bi bi-lock me-1"></i>Change Password</button>
            </div>
          </div>

          <!-- ROLE MANAGEMENT -->
          <div class="settings-tab" id="tab-roles" style="display:none">
            <div class="form-card">
              <div class="form-card-title"><i class="bi bi-shield-lock"></i>Role Management <span class="badge bg-warning text-dark ms-2" style="font-size:var(--font-size-xxs)">Super Admin Only</span></div>
<<<<<<< HEAD
              <p class="text-muted" style="font-size:0.775rem">Select which features each role can access. Changes are saved to the database, apply to users immediately, and notify affected administrators.</p>

              <!-- Permissions Matrix -->
              <div class="table-responsive mt-3">
                <table class="table table-bordered table-sm" id="permissions-matrix-table" style="font-size:0.75rem;min-width:700px">
                  <thead id="permissions-matrix-head" style="background:var(--rp-blue);color:#fff"></thead>
                  <tbody id="permissions-matrix-body">
                    <tr><td colspan="5" class="text-center text-muted py-3">Loading permissions…</td></tr>
                  </tbody>
                </table>
              </div>
              <div class="d-flex gap-2 mt-3">
                <button class="btn text-white" style="background:var(--rp-blue)" onclick="savePermissionsMatrix()"><i class="bi bi-check-circle me-1"></i>Save Permissions</button>
                <button class="btn btn-light border" onclick="loadPermissionsMatrix()"><i class="bi bi-arrow-clockwise me-1"></i>Reset</button>
              </div>
            </div>

            <!-- Role assignment per admin -->
            <div class="form-card mt-3">
              <div class="form-card-title"><i class="bi bi-person-badge"></i>Assign Roles to Admins</div>
              <div class="table-responsive">
                <table class="rp-table">
                  <thead><tr><th>Admin Name</th><th>Email</th><th>Current Role</th><th>Assign New Role</th><th></th></tr></thead>
=======
              <p class="text-muted" style="font-size:0.775rem">Change the role assigned to each administrator. The role determines what menus and features that admin can access and use.</p>
              <div class="table-responsive">
                <table class="rp-table">
                  <thead><tr><th>Admin Name</th><th>Email</th><th>Current Role</th><th>Assign Role</th><th></th></tr></thead>
>>>>>>> 0360521 (debugging files all students)
                  <tbody id="roles-tbody"><tr><td colspan="5" class="text-center text-muted small py-3">Loading…</td></tr></tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- ADMIN USERS -->
          <div class="settings-tab" id="tab-admin-users" style="display:none">
            <div class="form-card">
              <div class="form-card-title"><i class="bi bi-people"></i>Admin User Accounts</div>
              <p class="text-muted" style="font-size:0.775rem">View and manage all administrator accounts in the system.</p>
              <div class="mb-3">
                <button class="btn btn-sm text-white" style="background:var(--rp-blue)" onclick="showCreateAdmin()"><i class="bi bi-plus-circle me-1"></i>Add Admin User</button>
              </div>
              <div class="table-responsive">
                <table class="rp-table">
                  <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
                  <tbody id="admin-users-tbody"><tr><td colspan="5" class="text-center text-muted small py-3">Loading…</td></tr></tbody>
                </table>
              </div>
            </div>
            <!-- Create Admin Form -->
            <div id="create-admin-form" class="form-card mt-3" style="display:none">
              <div class="form-card-title"><i class="bi bi-person-plus"></i>Add New Admin User</div>
              <div class="row g-3" style="max-width:600px">
                <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" class="form-control" id="new-admin-name" placeholder="e.g. Jean HAKIZIMANA"></div>
                <div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" id="new-admin-email" placeholder="email@rp.ac.rw"></div>
                <div class="col-md-6"><label class="form-label">Role</label>
                  <select class="form-select" id="new-admin-role">
                    <option value="card-officer">Card Management Officer</option>
                    <option value="registrar">Registrar</option>
                    <option value="student-affairs">Student Affairs Administrator</option>
                    <option value="dept-admin">Department Administrator</option>
                  </select>
                </div>
                <div class="col-md-6"><label class="form-label">Password</label><input type="password" class="form-control" id="new-admin-pass" placeholder="Min 8 chars with uppercase and symbol"></div>
              </div>
              <div class="d-flex gap-2 mt-3">
                <button class="btn text-white" style="background:var(--rp-blue)" onclick="createAdmin()"><i class="bi bi-check-circle me-1"></i>Create Account</button>
                <button class="btn btn-light border" onclick="document.getElementById('create-admin-form').style.display='none'">Cancel</button>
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
<script src="../js/storage.js"></script>
<script src="../js/auth.js"></script>
<script src="../js/app.js"></script>
<script>
let _user = null;
let _settings = {};

(async () => {
  _user = await Auth.requireAdmin();
  if (!_user) return;
  applyPermissions(_user);
  await Promise.all([loadSettings(), loadProfileInfo()]);
  showTab('college', document.querySelector('#settings-tabs .btn'));
  if (window.location.hash === '#security') {
    showTab('security', document.getElementById('security-tab-btn'));
  }
  if (_user.role === 'super-admin') {
    await loadAdminUsers();
  }
})();

function applyPermissions(user) {
  // Show/hide sidebar items based on permissions
  document.querySelectorAll('.perm-item').forEach(el => {
    const perm = el.getAttribute('data-perm');
    if (!perm) return;
    const allowed = user.role === 'super-admin' || (user.permissions || []).includes(perm);
    el.style.display = allowed ? '' : 'none';
  });
  document.querySelectorAll('.perm-section').forEach(el => {
    const perm = el.getAttribute('data-perm');
    if (!perm) return;
    const allowed = user.role === 'super-admin' || (user.permissions || []).includes(perm);
    el.style.display = allowed ? '' : 'none';
  });
  // Show Role Management tab only for super-admin
  if (user.role === 'super-admin') {
    document.getElementById('roles-tab-btn').style.display = '';
  }
}

// ── Load settings from API ──────────────────────────────────────────────────
async function loadSettings() {
  try {
    const r = await API.settings();
    _settings = r.data || {};
    document.getElementById('s-college-name').value  = _settings.collegeName  || '';
    document.getElementById('s-college-short').value = _settings.collegeShort || '';
    document.getElementById('s-address').value       = _settings.address      || '';
    document.getElementById('s-pobox').value         = _settings.poBox        || '';
    document.getElementById('s-email').value         = _settings.email        || '';
    document.getElementById('s-website').value       = _settings.website      || '';
    document.getElementById('s-phone').value         = _settings.phone        || '';
    document.getElementById('s-principal').value     = _settings.principalName|| '';
    document.getElementById('s-motto').value         = _settings.motto        || '';
    document.getElementById('s-card-validity').value = _settings.cardValidity || 12;
    // Update sidebar brand name
    const shortEl = document.getElementById('sidebar-college-short');
    if (shortEl && _settings.collegeShort) shortEl.textContent = _settings.collegeShort;
  } catch(e) { Toast.error('Could not load settings', e.message); }
}

// ── Save College Info ────────────────────────────────────────────────────────
async function saveCollegeSettings() {
  const data = {
    collegeName:   document.getElementById('s-college-name').value.trim(),
    collegeShort:  document.getElementById('s-college-short').value.trim(),
    address:       document.getElementById('s-address').value.trim(),
    poBox:         document.getElementById('s-pobox').value.trim(),
    email:         document.getElementById('s-email').value.trim(),
    website:       document.getElementById('s-website').value.trim(),
    phone:         document.getElementById('s-phone').value.trim(),
    principalName: document.getElementById('s-principal').value.trim(),
    motto:         document.getElementById('s-motto').value.trim(),
  };
  try {
    await API.put('/settings', data);
    Toast.success('College settings saved! Changes are now reflected across the entire system.');
    // Update sidebar immediately
    const shortEl = document.getElementById('sidebar-college-short');
    if (shortEl && data.collegeShort) shortEl.textContent = data.collegeShort;
    const msgEl = document.getElementById('college-save-msg');
    if (msgEl) { msgEl.style.display = ''; setTimeout(() => msgEl.style.display = 'none', 3000); }
  } catch(e) { Toast.error('Could not save settings', e.message); }
}

// ── Save Card Template ───────────────────────────────────────────────────────
async function saveCardSettings() {
  try {
    await API.put('/settings', { cardValidity: parseInt(document.getElementById('s-card-validity').value) });
    Toast.success('Card settings saved! New cards will use the updated validity period.');
  } catch(e) { Toast.error('Could not save card settings', e.message); }
}

// ── Load Profile ─────────────────────────────────────────────────────────────
async function loadProfileInfo() {
  if (!_user) return;
  document.getElementById('profile-avatar').textContent   = getInitials(_user.name || 'A');
  document.getElementById('profile-name-display').textContent = _user.name || '';
  document.getElementById('profile-email-display').textContent = _user.email || '';
  document.getElementById('profile-role-badge').innerHTML = `<span class="badge bg-primary bg-opacity-10 text-primary">${escHtml(_user.roleLabel || _user.role || '')}</span>`;
  document.getElementById('p-name').value  = _user.name  || '';
  document.getElementById('p-email').value = _user.email || '';
  document.getElementById('p-role').value  = _user.roleLabel || _user.role || '';
}

// ── Save Profile ─────────────────────────────────────────────────────────────
async function saveProfile() {
  const name  = document.getElementById('p-name').value.trim();
  const email = document.getElementById('p-email').value.trim();
  if (!name || !email) { Toast.warning('Name and email are required.'); return; }
  try {
    // Update via admin-users endpoint
    await API.put('/admin-users/' + _user.id, { name, email: email });
    // Update topbar display
    document.getElementById('topbar-user-name').textContent = name;
    document.getElementById('sidebar-user-name').textContent = name;
    document.getElementById('profile-name-display').textContent = name;
    Toast.success('Profile updated successfully!');
  } catch(e) { Toast.error('Could not update profile', e.message); }
}

// ── Change Password (real API) ────────────────────────────────────────────────
async function changePassword() {
  const cur  = document.getElementById('s-current-pwd').value;
  const nw   = document.getElementById('s-new-pwd').value;
  const conf = document.getElementById('s-confirm-pwd').value;
  if (!cur || !nw || !conf) { Toast.warning('All password fields are required.'); return; }
  if (nw !== conf) { Toast.error('New passwords do not match.'); return; }
  if (nw.length < 8) { Toast.warning('Password must be at least 8 characters.'); return; }
  try {
    await API.auth.changePassword(cur, nw);
    ['s-current-pwd','s-new-pwd','s-confirm-pwd'].forEach(id => document.getElementById(id).value = '');
    Toast.success('Password changed successfully! Use your new password next time you log in.');
  } catch(e) { Toast.error('Password change failed', e.message); }
}

// ── Role Management ──────────────────────────────────────────────────────────
const ROLE_OPTIONS = [
  { value:'card-officer',    label:'Card Management Officer' },
  { value:'registrar',       label:'Registrar' },
  { value:'student-affairs', label:'Student Affairs Administrator' },
  { value:'dept-admin',      label:'Department Administrator' },
  { value:'super-admin',     label:'Super Administrator' },
];

async function loadAdminUsers() {
  try {
    const r = await API.adminUsers.list();
    const admins = r.data || [];
    // Role management table (exclude self)
    const others = admins.filter(a => a.id !== _user.id);
    const rolesTbody = document.getElementById('roles-tbody');
    if (rolesTbody) {
      rolesTbody.innerHTML = others.length ? others.map(a => {
        const opts = ROLE_OPTIONS.map(ro =>
          `<option value="${ro.value}"${a.role===ro.value?' selected':''}>${ro.label}</option>`
        ).join('');
        return `<tr>
          <td class="fw-600">${escHtml(a.name)}</td>
          <td style="font-size:0.75rem">${escHtml(a.email)}</td>
          <td>${escHtml(a.roleLabel || a.role)}</td>
          <td><select class="form-select form-select-sm" id="role-sel-${a.id}" style="min-width:200px">${opts}</select></td>
          <td><button class="btn btn-sm text-white" style="background:var(--rp-blue)" onclick="saveRole(${a.id})"><i class="bi bi-check me-1"></i>Save</button></td>
        </tr>`;
      }).join('') : '<tr><td colspan="5" class="text-center text-muted small py-3">No other admins found.</td></tr>';
    }
    // Admin users table
    const adminsTbody = document.getElementById('admin-users-tbody');
    if (adminsTbody) {
      adminsTbody.innerHTML = admins.map(a => `<tr>
        <td class="fw-600">${escHtml(a.name)}</td>
        <td style="font-size:0.75rem">${escHtml(a.email)}</td>
        <td><span class="badge bg-primary bg-opacity-10 text-primary" style="font-size:0.65rem">${escHtml(a.roleLabel||a.role)}</span></td>
        <td>${a.isActive ? '<span class="badge-status badge-active">Active</span>' : '<span class="badge-status badge-inactive">Inactive</span>'}</td>
        <td><div class="td-actions">
          ${a.id !== _user.id ? `
          <button class="btn-action ${a.isActive?'btn-action-delete':'btn-action-view'}" onclick="toggleAdminStatus(${a.id},${a.isActive})" title="${a.isActive?'Deactivate':'Activate'}"><i class="bi bi-${a.isActive?'slash-circle':'check-circle'}"></i></button>
          <button class="btn-action btn-action-edit" onclick="resetAdminPwd(${a.id})" title="Reset Password"><i class="bi bi-key"></i></button>
          ` : '<span class="text-muted small">You</span>'}
        </div></td>
      </tr>`).join('');
    }
  } catch(e) { console.error('Could not load admin users', e); }
}

async function saveRole(adminId) {
  const sel = document.getElementById('role-sel-' + adminId);
  if (!sel) return;
  const newRole = sel.value;
  try {
    await API.adminUsers.update(adminId, { roleCode: newRole });
    Toast.success('Role updated! The user will see the new permissions on their next page load.');
    await loadAdminUsers();
  } catch(e) { Toast.error('Could not update role', e.message); }
}

async function toggleAdminStatus(adminId, isActive) {
  try {
    await API.adminUsers.changeStatus(adminId, { isActive: !isActive });
    Toast.success('Account status updated.');
    await loadAdminUsers();
  } catch(e) { Toast.error('Could not update status', e.message); }
}

async function resetAdminPwd(adminId) {
  const newPwd = prompt('Enter new password for this admin (min 8 chars with uppercase and symbol):');
  if (!newPwd) return;
  if (newPwd.length < 8) { Toast.warning('Password too short.'); return; }
  try {
    await API.adminUsers.resetPassword(adminId, { newPassword: newPwd });
    Toast.success('Password reset successfully!');
  } catch(e) { Toast.error('Could not reset password', e.message); }
}

function showCreateAdmin() {
  document.getElementById('create-admin-form').style.display = '';
  document.getElementById('new-admin-name').focus();
}

async function createAdmin() {
  const name  = document.getElementById('new-admin-name').value.trim();
  const email = document.getElementById('new-admin-email').value.trim();
  const role  = document.getElementById('new-admin-role').value;
  const pass  = document.getElementById('new-admin-pass').value;
  if (!name || !email || !pass) { Toast.warning('All fields are required.'); return; }
  try {
    await API.adminUsers.create({ name, email, roleCode: role, password: pass });
    Toast.success('Admin account created!');
    document.getElementById('create-admin-form').style.display = 'none';
    ['new-admin-name','new-admin-email','new-admin-pass'].forEach(id => document.getElementById(id).value = '');
    await loadAdminUsers();
  } catch(e) { Toast.error('Could not create admin', e.message); }
}

// ── Tab switching ─────────────────────────────────────────────────────────────
function showTab(id, btn) {
  document.querySelectorAll('.settings-tab').forEach(t => t.style.display = 'none');
  const tab = document.getElementById('tab-' + id);
  if (tab) tab.style.display = '';
  document.querySelectorAll('#settings-tabs .btn').forEach(b => { b.style.background = ''; b.style.color = ''; });
  if (btn) { btn.style.background = 'var(--rp-blue-pale)'; btn.style.color = 'var(--rp-blue)'; btn.style.fontWeight = '600'; }
<<<<<<< HEAD
  if (id === 'roles' || id === 'admin-users') { loadAdminUsers(); loadPermissionsMatrix(); }
}
function showSettingsTab(id, btn) { showTab(id, btn); }
function resetDemoData() { Toast.info('The system uses only real database data. No demo data to reset.'); }

// ── Permissions Matrix ────────────────────────────────────────────────────────
let _matrixRoles = [];
let _allPermissions = [];
let _currentPerms = {};

async function loadPermissionsMatrix() {
  if (_user?.role !== 'super-admin') return;
  const tbody = document.getElementById('permissions-matrix-body');
  if (tbody) tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Loading permissions…</td></tr>';
  try {
    const r = await API.rolePermissions();
    _matrixRoles = r.data?.roles || [];
    _allPermissions = r.data?.permissions || [];
    _currentPerms = {};
    _matrixRoles.forEach(role => { _currentPerms[role.code] = new Set(role.permissionCodes || []); });
    renderPermissionsMatrix();
  } catch(e) {
    if (tbody) tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-3">${escHtml(e.message)}</td></tr>`;
  }
}

function renderPermissionsMatrix() {
  const head = document.getElementById('permissions-matrix-head');
  const tbody = document.getElementById('permissions-matrix-body');
  if (!head || !tbody) return;
  head.innerHTML = `<tr><th style="min-width:160px">Feature / Permission</th>${_matrixRoles.map(role => `<th class="text-center">${escHtml(role.label)}</th>`).join('')}</tr>`;
  tbody.innerHTML = _allPermissions.map(permission => {
    const cells = _matrixRoles.map(role => {
      const checked = _currentPerms[role.code]?.has(permission.code) ? 'checked' : '';
      return `<td class="text-center"><input type="checkbox" class="form-check-input perm-checkbox" data-role="${escHtml(role.code)}" data-perm="${escHtml(permission.code)}" ${checked} onchange="updatePerm(this)"></td>`;
    }).join('');
    return `<tr><td style="font-size:0.75rem;padding:6px 8px">${escHtml(permission.label)}<br><small class="text-muted">${escHtml(permission.code)}</small></td>${cells}</tr>`;
  }).join('') || '<tr><td colspan="5" class="text-center text-muted py-3">No permissions are configured.</td></tr>';
}

function updatePerm(checkbox) {
  const role = checkbox.getAttribute('data-role');
  const permission = checkbox.getAttribute('data-perm');
  if (!_currentPerms[role]) _currentPerms[role] = new Set();
  if (checkbox.checked) _currentPerms[role].add(permission);
  else _currentPerms[role].delete(permission);
}

async function savePermissionsMatrix() {
  if (_user?.role !== 'super-admin') { Toast.error('Only Super Admin can change permissions.'); return; }
  const roles = _matrixRoles.map(role => ({
    code: role.code,
    permissionCodes: Array.from(_currentPerms[role.code] || []),
  }));
  try {
    await API.saveRolePermissions(roles);
    Toast.success('Permissions saved. Affected administrators have been notified.');
    await loadPermissionsMatrix();
  } catch(e) { Toast.error('Could not save permissions', e.message); }
}

=======
  if (id === 'roles' || id === 'admin-users') loadAdminUsers();
}

function showSettingsTab(id, btn) { showTab(id, btn); } // alias for old calls

// Keep resetDemoData as a no-op since we use real data
function resetDemoData() { Toast.info('The system uses only real database data. No demo data to reset.'); }
>>>>>>> 0360521 (debugging files all students)
</script>
</body>
</html>
