<?php
session_name('rp_sc_session');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
// If already logged in, redirect to right dashboard
if (!empty($_SESSION['user_id'])) {
    if (!empty($_SESSION['is_student'])) {
        header('Location: /rp-huye-smartcard/student/dashboard.php');
    } else {
        header('Location: /rp-huye-smartcard/admin/dashboard.php');
    }
    exit;
}
?>
﻿<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RP Huye SmartCard – Login</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/variables.css">
  <link rel="stylesheet" href="css/style.css">
  <style>
    body {
      background: var(--rp-blue-dark);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      font-family: var(--font-family);
    }

    /* Top info bar */
    .info-bar {
      background: var(--rp-blue);
      color: rgba(255,255,255,0.85);
      font-size: 0.65rem;
      padding: 5px 2rem;
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 0.25rem;
    }
    .info-bar a { color: rgba(255,255,255,0.85); text-decoration: none; }
    .info-bar a:hover { color: white; }
    .info-bar span { display: flex; align-items: center; gap: 0.4rem; }

    /* Hero section */
    .hero-section {
      flex: 1;
      background:
        linear-gradient(135deg, rgba(13,33,55,0.95) 0%, rgba(21,101,192,0.9) 100%),
        url('https://images.unsplash.com/photo-1562774053-701939374585?w=1600&q=80') center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
      position: relative;
      overflow: hidden;
    }
    .hero-section::before {
      content: '';
      position: absolute;
      bottom: 0; left: 0; right: 0;
      height: 6px;
      background: repeating-linear-gradient(
        90deg,
        var(--rp-blue)   0px, var(--rp-blue)   20px,
        var(--rp-teal)   20px, var(--rp-teal)   40px,
        var(--rp-yellow) 40px, var(--rp-yellow) 60px,
        var(--rp-green)  60px, var(--rp-green)  80px
      );
    }

    .login-container {
      display: grid;
      grid-template-columns: 1fr 400px;
      gap: 3rem;
      align-items: center;
      max-width: 900px;
      width: 100%;
    }

    .hero-info { color: white; }
    .hero-info .college-brand {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1.5rem;
    }
    .hero-info .college-brand .logo-wrap {
      width: 64px; height: 64px;
      background: white;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .rp-logo-inline {
      display: flex;
      align-items: center;
      gap: 0;
      font-size: 1.5rem;
      font-weight: 900;
      color: var(--rp-blue);
    }
    .rp-logo-inline .rp-gear {
      font-size: 1.5rem;
      color: var(--rp-green);
    }
    .hero-info .system-title {
      font-size: 1.7rem;
      font-weight: 800;
      line-height: 1.1;
      margin-bottom: 0.5rem;
    }
    .hero-info .system-subtitle {
      font-size: 0.825rem;
      color: rgba(255,255,255,0.7);
      margin-bottom: 1.5rem;
    }
    .hero-info .feature-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 0.6rem;
    }
    .hero-info .feature-list li {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      font-size: 0.775rem;
      color: rgba(255,255,255,0.8);
    }
    .hero-info .feature-list li i {
      color: var(--rp-teal);
      font-size: 0.875rem;
    }

    /* Login card */
    .login-card {
      background: white;
      border-radius: 1.25rem;
      box-shadow: 0 20px 60px rgba(0,0,0,0.3);
      padding: 2.25rem;
    }
    .login-card .card-brand {
      text-align: center;
      margin-bottom: 1.75rem;
    }
    .login-card .card-brand .logo-box {
      width: 56px; height: 56px;
      background: var(--rp-blue);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 0.75rem;
      color: white;
      font-size: 1.25rem;
    }
    .login-card .card-brand h4 {
      font-size: 0.9375rem;
      font-weight: 800;
      color: var(--rp-blue-dark);
      margin: 0 0 0.2rem;
    }
    .login-card .card-brand p {
      font-size: 0.7rem;
      color: var(--text-muted);
      margin: 0;
    }

    .login-tabs {
      display: flex;
      background: var(--bg-body);
      border-radius: 0.75rem;
      padding: 3px;
      margin-bottom: 1.5rem;
    }
    .login-tab {
      flex: 1;
      text-align: center;
      padding: 0.5rem;
      border-radius: 0.6rem;
      font-size: 0.725rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      color: var(--text-muted);
      border: none;
      background: transparent;
    }
    .login-tab.active {
      background: white;
      color: var(--rp-blue);
      box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    }

    .login-pane { display: none; }
    .login-pane.active { display: block; }

    .input-group-rp {
      position: relative;
      margin-bottom: 1rem;
    }
    .input-group-rp label {
      display: block;
      font-size: 0.7rem;
      font-weight: 600;
      color: var(--text-body);
      margin-bottom: 0.375rem;
    }
    .input-group-rp .field-wrap {
      position: relative;
    }
    .input-group-rp .field-icon {
      position: absolute;
      right: 0.875rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
      font-size: 0.875rem;
      pointer-events: none;
    }
    .input-group-rp .field-icon.clickable {
      pointer-events: all;
      cursor: pointer;
      transition: color 0.15s;
    }
    .input-group-rp .field-icon.clickable:hover { color: var(--rp-blue); }
    .input-group-rp input {
      width: 100%;
      border: 1.5px solid var(--border-color);
      border-radius: 0.5rem;
      padding: 0.6rem 2.5rem 0.6rem 0.9rem;
      font-size: 0.775rem;
      transition: border-color 0.15s, box-shadow 0.15s;
      color: var(--text-body);
      background: white;
    }
    .input-group-rp input:focus {
      outline: none;
      border-color: var(--rp-blue-mid);
      box-shadow: 0 0 0 3px rgba(21,101,192,0.1);
    }
    .input-group-rp input.error {
      border-color: var(--rp-red);
    }
    .error-msg {
      font-size: 0.675rem;
      color: var(--rp-red);
      margin-top: 0.25rem;
    }

    .btn-login {
      width: 100%;
      background: var(--rp-blue);
      color: white;
      border: none;
      border-radius: 0.5rem;
      padding: 0.7rem;
      font-size: 0.825rem;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.15s, transform 0.1s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      margin-top: 0.5rem;
    }
    .btn-login:hover { background: var(--rp-blue-mid); }
    .btn-login:active { transform: scale(0.99); }
    .btn-login:disabled { opacity: 0.6; cursor: not-allowed; }

    .login-footer-links {
      text-align: center;
      margin-top: 1rem;
      font-size: 0.7rem;
      color: var(--text-muted);
    }
    .login-footer-links a {
      color: var(--rp-blue);
      text-decoration: none;
    }

    .demo-hint {
      background: var(--rp-blue-pale);
      border-left: 3px solid var(--rp-blue);
      border-radius: 0.375rem;
      padding: 0.75rem;
      font-size: 0.675rem;
      color: var(--text-body);
      margin-top: 1rem;
    }
    .demo-hint strong { color: var(--rp-blue); }
    .demo-cred {
      display: flex;
      flex-direction: column;
      gap: 0.2rem;
      margin-top: 0.4rem;
    }
    .demo-cred code {
      background: rgba(21,101,192,0.1);
      padding: 1px 5px;
      border-radius: 3px;
      font-size: 0.65rem;
    }

    .alert-login {
      border-radius: 0.5rem;
      padding: 0.75rem 1rem;
      font-size: 0.725rem;
      margin-bottom: 1rem;
      display: none;
    }
    .alert-login.show { display: flex; align-items: flex-start; gap: 0.5rem; }
    .alert-error   { background: var(--rp-red-light); color: #c62828; border-left: 3px solid var(--rp-red); }
    .alert-success { background: var(--rp-green-light); color: #2e7d32; border-left: 3px solid var(--rp-green); }

    /* Footer */
    .login-page-footer {
      background: var(--rp-blue-dark);
      color: rgba(255,255,255,0.5);
      text-align: center;
      padding: 0.875rem;
      font-size: 0.65rem;
      border-top: 1px solid rgba(255,255,255,0.08);
    }
    .login-page-footer a { color: rgba(255,255,255,0.65); text-decoration: none; }

    @media (max-width: 768px) {
      .login-container { grid-template-columns: 1fr; gap: 2rem; }
      .hero-info { text-align: center; }
      .hero-info .college-brand { justify-content: center; }
      .hero-info .feature-list { align-items: flex-start; display: none; }
      .hero-info .system-title { font-size: 1.25rem; }
    }
  </style>
</head>
<body>

<!-- Page loader -->
<div id="page-loader">
  <div class="loader-logo">
    <img src="assets/rp-logo.png" alt="Rwanda Polytechnic" style="width:72px;height:72px;object-fit:contain;filter:brightness(0) invert(1);opacity:0.9"
         onerror="this.style.display='none';document.getElementById('loader-logo-fallback').style.display='block'">
    <svg id="loader-logo-fallback" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg" style="display:none">
      <circle cx="30" cy="30" r="28" fill="white" fill-opacity="0.1" stroke="white" stroke-opacity="0.3" stroke-width="2"/>
      <text x="50%" y="55%" text-anchor="middle" font-size="22" font-weight="900" fill="white" font-family="Arial">RP</text>
    </svg>
  </div>
  <div class="loader-spinner"></div>
  <div class="loader-text">RP HUYE SMARTCARD</div>
</div>

<!-- Info Bar -->
<div class="info-bar">
  <span><i class="bi bi-telephone-fill"></i> +250 791 447 408 &nbsp;|&nbsp; <i class="bi bi-envelope-fill"></i> info@iprchuye.rp.ac.rw</span>
  <span>Academic Year: <strong>2026–2027</strong> &nbsp;|&nbsp; <a href="https://www.rp.ac.rw" target="_blank">www.rp.ac.rw</a></span>
</div>

<!-- Hero + Login -->
<div class="hero-section">
  <div class="login-container">

    <!-- Left: Brand info -->
    <div class="hero-info">
      <div class="college-brand">
        <div class="logo-wrap">
          <!-- RP Official Logo — resolved by rp-logo-assets.js -->
          <img data-rp-logo="full" src="" alt="Rwanda Polytechnic" style="width:52px;height:52px;object-fit:contain;display:none">
          <!-- fallback while asset loads -->
          <svg id="login-logo-fallback" width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="26" cy="26" r="22" fill="#E3F2FD"/>
            <text x="50%" y="58%" text-anchor="middle" font-size="20" font-weight="900" fill="#1565C0" font-family="Arial Black">RP</text>
            <circle cx="26" cy="26" r="22" fill="none" stroke="#1565C0" stroke-width="2.5"/>
          </svg>
        </div>
        <div>
          <div style="font-size: 0.6rem;text-transform:uppercase;letter-spacing:0.1em;color:rgba(255,255,255,0.6);margin-bottom:2px;">Rwanda Polytechnic</div>
          <div style="font-size: 0.9375rem;font-weight:800;color:white;">Huye College</div>
        </div>
      </div>

      <div class="system-title">RP Huye<br>SmartCard</div>
      <div class="system-subtitle">Student Identification &amp; Management System</div>

      <ul class="feature-list">
        <li><i class="bi bi-credit-card-2-front-fill"></i> Digital &amp; Physical Student ID Cards</li>
        <li><i class="bi bi-qr-code-scan"></i> QR Code Generation &amp; Instant Verification</li>
        <li><i class="bi bi-people-fill"></i> Complete Student Record Management</li>
        <li><i class="bi bi-shield-check-fill"></i> Card Lifecycle &amp; Replacement Tracking</li>
        <li><i class="bi bi-graph-up-arrow"></i> Analytics, Reports &amp; Activity Logs</li>
      </ul>

      <div style="margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid rgba(255,255,255,0.1);">
        <div style="font-size: 0.65rem;color:rgba(255,255,255,0.5);font-style:italic;">"Skills for a better destiny"</div>
      </div>
    </div>

    <!-- Right: Login Card -->
    <div class="login-card">
      <div class="card-brand">
        <div class="logo-box" style="background:transparent;border:none;padding:0;width:72px;height:72px;display:flex;align-items:center;justify-content:center;margin:0 auto 0.75rem">
          <img data-rp-logo src="" alt="Rwanda Polytechnic"
               style="width:72px;height:72px;object-fit:contain"
               onerror="this.style.display='none';document.getElementById('card-logo-fallback').style.display='flex'">
          <div id="card-logo-fallback" style="display:none;width:60px;height:60px;background:var(--rp-blue);border-radius:12px;align-items:center;justify-content:center;color:white;font-size: 1.2rem;font-weight:900">RP</div>
        </div>
        <h4>RP Huye SmartCard</h4>
        <p>Sign in to access your portal</p>
      </div>

      <!-- Tabs -->
      <div class="login-tabs">
        <button class="login-tab active" onclick="switchTab('admin')">
          <i class="bi bi-shield-lock me-1"></i>Administration
        </button>
        <button class="login-tab" onclick="switchTab('student')">
          <i class="bi bi-person-badge me-1"></i>Student
        </button>
      </div>

      <!-- Admin Login -->
      <div class="login-pane active" id="pane-admin">
        <div id="alert-admin" class="alert-login alert-error">
          <i class="bi bi-exclamation-circle-fill"></i>
          <span id="alert-admin-msg"></span>
        </div>

        <div class="input-group-rp">
          <label for="admin-email">Email Address</label>
          <div class="field-wrap">
            <input type="email" id="admin-email" placeholder="admin@rp.ac.rw" autocomplete="email">
            <i class="bi bi-envelope field-icon"></i>
          </div>
        </div>

        <div class="input-group-rp">
          <label for="admin-password">Password</label>
          <div class="field-wrap">
            <input type="password" id="admin-password" placeholder="Enter your password" autocomplete="current-password">
            <i class="bi bi-eye-slash field-icon clickable" id="admin-eye" onclick="togglePwd('admin-password','admin-eye')"></i>
          </div>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;">
          <label style="display:flex;align-items:center;gap:0.4rem;font-size: 0.7rem;cursor:pointer;">
            <input type="checkbox" id="admin-remember" class="form-check-input m-0"> Remember me
          </label>
          <a href="#" style="font-size: 0.7rem;" onclick="showForgotModal()">Forgot Password?</a>
        </div>

        <button class="btn-login" id="btn-admin-login" onclick="doAdminLogin()">
          <span class="btn-label"><i class="bi bi-box-arrow-in-right me-1"></i>Sign In</span>
          <span class="btn-loading d-none"><span class="spinner-border spinner-border-sm me-1"></span>Signing in…</span>
        </button>

        <div class="demo-hint">
          <strong>🔑 Demo Accounts:</strong>
          <div class="demo-cred">
            <div>Super Admin: <code>admin@rp.ac.rw</code> / <code>Admin@123</code></div>
            <div>Card Officer: <code>cards@rp.ac.rw</code> / <code>Card@123</code></div>
            <div>Registrar: <code>registrar@rp.ac.rw</code> / <code>Reg@1234</code></div>
          </div>
        </div>
      </div>

      <!-- Student Login -->
      <div class="login-pane" id="pane-student">
        <div id="alert-student" class="alert-login alert-error">
          <i class="bi bi-exclamation-circle-fill"></i>
          <span id="alert-student-msg"></span>
        </div>

        <div class="input-group-rp">
          <label for="student-reg">Registration Number</label>
          <div class="field-wrap">
            <input type="text" id="student-reg" placeholder="e.g. 25RP10198" autocomplete="username" style="text-transform:uppercase;">
            <i class="bi bi-person-badge field-icon"></i>
          </div>
        </div>

        <div class="input-group-rp">
          <label for="student-password">Password</label>
          <div class="field-wrap">
            <input type="password" id="student-password" placeholder="Enter your password" autocomplete="current-password">
            <i class="bi bi-eye-slash field-icon clickable" id="student-eye" onclick="togglePwd('student-password','student-eye')"></i>
          </div>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem;">
          <label style="display:flex;align-items:center;gap:0.4rem;font-size: 0.7rem;cursor:pointer;">
            <input type="checkbox" class="form-check-input m-0"> Remember me
          </label>
          <a href="#" style="font-size: 0.7rem;" onclick="showForgotModal()">Forgot Password?</a>
        </div>

        <button class="btn-login" id="btn-student-login" onclick="doStudentLogin()">
          <span class="btn-label"><i class="bi bi-box-arrow-in-right me-1"></i>Sign In</span>
          <span class="btn-loading d-none"><span class="spinner-border spinner-border-sm me-1"></span>Signing in…</span>
        </button>

        <div class="demo-hint">
          <strong>🔑 Demo Student Login:</strong>
          <div class="demo-cred">
            <div>Reg No: <code>25RP10198</code> (Kevin ISHIMWE)</div>
            <div>Password: <code>Student@123</code></div>
            <div style="margin-top:3px;color:#666;">Or try: <code>25RP11291</code> / <code>Student@123</code></div>
          </div>
        </div>
      </div>

      <div class="login-footer-links">
        <a href="admin/dashboard.php">Administration Panel</a> &nbsp;|&nbsp;
        <a href="student/dashboard.php">Student Portal</a>
      </div>
    </div>

  </div>
</div>

<!-- Footer -->
<div class="login-page-footer">
  &copy; 2026 Rwanda Polytechnic – Huye College &nbsp;|&nbsp; RP Huye SmartCard v1.0 &nbsp;|&nbsp;
  <a href="#">Privacy Policy</a> &nbsp;|&nbsp; Powered by IPRC Huye ICT Department
</div>

<!-- Forgot Password Modal -->
<div class="modal fade" id="forgotModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-key me-2 text-rp-blue"></i>Password Reset (Demo)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info d-flex gap-2 align-items-start" style="font-size: 0.775rem;">
          <i class="bi bi-info-circle-fill mt-1"></i>
          <div>This is a frontend prototype. Password reset is simulated. For the demo, use the credentials shown on the login screen.</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Email Address or Registration Number</label>
          <input type="text" class="form-control" placeholder="Enter your email or reg no">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-rp-primary text-white" onclick="simulateReset()" style="background:var(--rp-blue);">
          <i class="bi bi-send me-1"></i>Send Reset Link
        </button>
      </div>
    </div>
  </div>
</div>

<div class="toast-container"></div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/config.js"></script>
<script src="js/api.js"></script>
<script src="js/storage.js"></script>
<script src="js/auth.js"></script>
<script src="js/rp-logo-assets.js"></script>

<script>
  // Check session via API
  (async function() {
    try {
      const r = await API.auth.me();
      if (r && r.data) {
        API.setCsrf(r.data.csrfToken);
        window.location.href = r.data.isAdmin ? 'admin/dashboard.php' : 'student/dashboard.php';
      }
    } catch { /* not logged in */ }
  })();

  // Hide loader
  window.addEventListener('load', () => {
    const loader = document.getElementById('page-loader');
    if (loader) {
      setTimeout(() => {
        loader.style.opacity = '0';
        setTimeout(() => loader.remove(), 400);
      }, 500);
    }
  });

  function switchTab(type) {
    document.querySelectorAll('.login-tab').forEach((t, i) => {
      t.classList.toggle('active', (i===0 && type==='admin') || (i===1 && type==='student'));
    });
    document.getElementById('pane-admin').classList.toggle('active', type==='admin');
    document.getElementById('pane-student').classList.toggle('active', type==='student');
    clearAlerts();
  }

  function togglePwd(inputId, iconId) {
    const inp = document.getElementById(inputId);
    const ico = document.getElementById(iconId);
    if (inp.type === 'password') {
      inp.type = 'text';
      ico.className = ico.className.replace('bi-eye-slash','bi-eye');
    } else {
      inp.type = 'password';
      ico.className = ico.className.replace('bi-eye','bi-eye-slash');
    }
  }

  function clearAlerts() {
    ['alert-admin','alert-student'].forEach(id => {
      const el = document.getElementById(id);
      if (el) el.classList.remove('show');
    });
  }

  function showAlert(pane, msg) {
    const el = document.getElementById(`alert-${pane}`);
    const msgEl = document.getElementById(`alert-${pane}-msg`);
    if (el && msgEl) {
      msgEl.textContent = msg;
      el.classList.add('show');
    }
  }

  function setLoading(btnId, loading) {
    const btn  = document.getElementById(btnId);
    if (!btn) return;
    const lbl  = btn.querySelector('.btn-label');
    const spin = btn.querySelector('.btn-loading');
    btn.disabled = loading;
    lbl?.classList.toggle('d-none', loading);
    spin?.classList.toggle('d-none', !loading);
  }

  async function doAdminLogin() {
    clearAlerts();
    const email = document.getElementById('admin-email').value.trim();
    const pwd   = document.getElementById('admin-password').value;
    if (!email || !pwd) { showAlert('admin','Please enter your email and password.'); return; }
    setLoading('btn-admin-login', true);
    const result = await Auth.adminLogin(email, pwd);
    setLoading('btn-admin-login', false);
    if (result.success) {
      window.location.href = 'admin/dashboard.php';
    } else {
      showAlert('admin', result.message);
      document.getElementById('admin-password').value = '';
    }
  }

  async function doStudentLogin() {
    clearAlerts();
    const reg = document.getElementById('student-reg').value.trim().toUpperCase();
    const pwd = document.getElementById('student-password').value;
    if (!reg || !pwd) { showAlert('student','Please enter your registration number and password.'); return; }
    setLoading('btn-student-login', true);
    const result = await Auth.studentLogin(reg, pwd);
    setLoading('btn-student-login', false);
    if (result.success) {
      window.location.href = 'student/dashboard.php';
    } else {
      showAlert('student', result.message);
      document.getElementById('student-password').value = '';
    }
  }

  function showForgotModal() {
    new bootstrap.Modal(document.getElementById('forgotModal')).show();
  }

  async function simulateReset() {
    const val = document.querySelector('#forgotModal .form-control')?.value?.trim();
    bootstrap.Modal.getInstance(document.getElementById('forgotModal'))?.hide();
    if (val) { try { await API.auth.forgotPassword(val); } catch {} }
    setTimeout(() => alert('If the account exists, a reset link has been sent to the registered email.'), 300);
  }

  // Enter key support
  document.addEventListener('keydown', e => {
    if (e.key !== 'Enter') return;
    if (document.getElementById('pane-admin').classList.contains('active')) doAdminLogin();
    else doStudentLogin();
  });
</script>

</body>
</html>
