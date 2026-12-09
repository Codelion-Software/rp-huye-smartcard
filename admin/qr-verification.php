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
  <title>QR Verification � RP Huye SmartCard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../css/variables.css"><link rel="stylesheet" href="../css/style.css"><link rel="stylesheet" href="../css/components.css"><link rel="stylesheet" href="../css/admin.css"><link rel="stylesheet" href="../css/responsive.css">
  <style>
    .scan-mode-tabs { display:flex; background:#f0f2f5; border-radius:0.75rem; padding:3px; margin-bottom:1.5rem; }
    .scan-mode-tab { flex:1; text-align:center; padding:0.5rem; border-radius:0.6rem; font-size: 0.725rem; font-weight:600; cursor:pointer; transition:all 0.2s; color:var(--text-muted); border:none; background:transparent; }
    .scan-mode-tab.active { background:white; color:var(--rp-blue); box-shadow:0 1px 4px rgba(0,0,0,0.1); }
    .camera-panel { background:#111; border-radius:1rem; overflow:hidden; position:relative; aspect-ratio:1; max-width:360px; margin:0 auto; }
    .camera-placeholder { display:flex; flex-direction:column; align-items:center; justify-content:center; height:100%; color:rgba(255,255,255,0.5); gap:1rem; }
    .scan-anim-frame { width:200px; height:200px; border:3px solid rgba(255,255,255,0.4); border-radius:8px; position:relative; margin:1rem auto; }
    .scan-anim-corner { position:absolute; width:20px; height:20px; border-color:var(--rp-blue-light); border-style:solid; }
    .scan-anim-corner.tl { top:-2px; left:-2px; border-width:3px 0 0 3px; border-radius:4px 0 0 0; }
    .scan-anim-corner.tr { top:-2px; right:-2px; border-width:3px 3px 0 0; border-radius:0 4px 0 0; }
    .scan-anim-corner.bl { bottom:-2px; left:-2px; border-width:0 0 3px 3px; border-radius:0 0 0 4px; }
    .scan-anim-corner.br { bottom:-2px; right:-2px; border-width:0 3px 3px 0; border-radius:0 0 4px 0; }
    .scan-line-anim { position:absolute; left:5%; right:5%; height:2px; background:linear-gradient(90deg,transparent,var(--rp-blue-light),transparent); animation:scanMove 1.5s linear infinite; }
    @keyframes scanMove { 0%{top:5%} 50%{top:90%} 100%{top:5%} }
    #html5qr-code-full-region { border-radius:0.5rem; overflow:hidden; }
    #html5qr-code-full-region video { border-radius:0.5rem; }
    #html5qr-code-full-region img { display:none; }
  </style>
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
      <div class="nav-section-label">ID Cards</div><div class="nav-item-wrapper"><a href="card-management.php" class="nav-link-rp"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div><div class="nav-item-wrapper"><a href="bulk-generation.php" class="nav-link-rp"><i class="nav-icon bi bi-stack"></i><span class="nav-label">Bulk Generation</span></a></div><div class="nav-item-wrapper"><a href="card-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs">0</span></a></div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="card-info-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-person-lines-fill"></i><span class="nav-label">Info Requests</span><span class="nav-badge" id="badge-info-reqs" style="background:var(--rp-purple)">0</span></a></div><div class="nav-item-wrapper"><a href="qr-verification.php" class="nav-link-rp active"><i class="nav-icon bi bi-qr-code-scan"></i><span class="nav-label">QR Verification</span></a></div>
      <div class="nav-section-label">Management</div><div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div><div class="nav-item-wrapper"><a href="reports.php" class="nav-link-rp"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div><div class="nav-item-wrapper"><a href="activity-logs.php" class="nav-link-rp"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div><div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer"><div class="sidebar-user"><div class="user-avatar" id="sidebar-avatar">SA</div><div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Admin</div></div></div></div>
  </nav>

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb"><a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span><span class="tb-current">QR Verification</span></div>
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
        <div class="page-title-block"><h4><i class="bi bi-qr-code-scan me-2 text-rp-blue"></i>QR Code Verification</h4><p>Verify student ID cards by scanning the QR code or entering the verification reference manually</p></div>
      </div>

      <div class="alert alert-warning d-flex gap-2 align-items-start mb-4" style="font-size: 0.725rem">
        <i class="bi bi-info-circle-fill mt-1 flex-shrink-0"></i>
        <div><strong>Frontend Prototype:</strong> This demonstrates QR verification. Camera scanning requires HTTPS or localhost. Real cryptographic verification requires a PHP backend. The demo verifies codes against local storage records only.</div>
      </div>

      <div class="row g-4">
        <!-- Scanner Panel -->
        <div class="col-lg-5">
          <div class="bg-white rounded-4 border p-3" style="border-color:var(--border-light)!important">
            <div class="scan-mode-tabs">
              <button class="scan-mode-tab active" onclick="switchScanMode('camera')"><i class="bi bi-camera me-1"></i>Camera Scan</button>
              <button class="scan-mode-tab" onclick="switchScanMode('manual')"><i class="bi bi-keyboard me-1"></i>Manual Entry</button>
            </div>

            <!-- Camera Mode -->
            <div id="camera-mode">
              <div class="camera-panel mb-3" id="camera-panel">
                <div class="camera-placeholder" id="camera-placeholder">
                  <i class="bi bi-camera" style="font-size: 2.5rem"></i>
                  <p class="text-center mb-0 px-3" style="font-size: 0.7rem">Camera not started.<br>Click "Start Scanner" below.</p>
                </div>
                <div id="html5qr-code-full-region" style="display:none;width:100%;height:100%"></div>
              </div>
              <div class="d-flex gap-2 justify-content-center">
                <button class="btn text-white" id="btn-start-scan" style="background:var(--rp-blue)" onclick="startScan()"><i class="bi bi-play-fill me-1"></i>Start Scanner</button>
                <button class="btn btn-light border" id="btn-stop-scan" style="display:none" onclick="stopScan()"><i class="bi bi-stop-fill me-1"></i>Stop</button>
              </div>
              <div class="text-center mt-2 text-muted" style="font-size: 0.675rem" id="scan-status-msg">Point camera at the QR code on the student card</div>
            </div>

            <!-- Manual Mode -->
            <div id="manual-mode" style="display:none">
              <label class="form-label fw-600">Verification Reference</label>
              <div class="input-group mb-3">
                <input type="text" class="form-control" id="manual-ref" placeholder="e.g. VRF-25RP10198-�" style="text-transform:uppercase" oninput="this.value=this.value.toUpperCase()">
                <button class="btn text-white" style="background:var(--rp-blue)" onclick="verifyManual()"><i class="bi bi-search me-1"></i>Verify</button>
              </div>
              <p class="text-muted small">Enter the verification reference printed below the QR code, or scan from card-management and copy the Verify Ref.</p>

              <!-- Demo shortcuts -->
              <div class="bg-rp-pale p-3 rounded-3" style="font-size: 0.7rem">
                <div class="fw-700 mb-2 text-rp-blue"><i class="bi bi-lightbulb me-1"></i>Demo Quick Tests:</div>
                <div id="demo-refs-list">Loading�</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Result Panel -->
        <div class="col-lg-7">
          <div class="bg-white rounded-4 border p-3" style="border-color:var(--border-light)!important;min-height:400px">
            <!-- Idle -->
            <div id="verify-idle" class="empty-state py-5">
              <div class="empty-icon"><i class="bi bi-qr-code"></i></div>
              <h5>Awaiting Scan</h5>
              <p>Scan a student card QR code or enter the verification reference to see the result here.</p>
            </div>

            <!-- Scanning animation -->
            <div id="verify-scanning" style="display:none" class="text-center py-5">
              <div class="spinner-border text-primary mb-3" role="status" style="width:3rem;height:3rem"></div>
              <h6>Verifying Card�</h6>
              <p class="text-muted small">Checking verification reference against records�</p>
            </div>

            <!-- Result -->
            <div id="verify-result" style="display:none">
              <!-- Result type badge and icon shown by JS -->
              <div id="result-banner" class="verify-result mb-3">
                <div class="vr-icon" id="result-icon"></div>
                <h4 id="result-status"></h4>
                <p id="result-desc"></p>
              </div>

              <div id="result-student-card" style="display:none">
                <div class="d-flex gap-3 align-items-start mb-3 p-3 bg-light rounded-3">
                  <div class="avatar avatar-xl" style="background:var(--rp-blue-pale);color:var(--rp-blue);font-size: 1.25rem;font-weight:800;flex-shrink:0" id="result-photo-wrap"></div>
                  <div>
                    <h5 class="mb-1 fw-700" id="result-name"></h5>
                    <div class="text-muted small" id="result-regno"></div>
                  </div>
                </div>
                <div class="row g-2" style="font-size: 0.725rem" id="result-details"></div>
              </div>

              <button class="btn btn-light border mt-3 w-100" onclick="resetVerify()"><i class="bi bi-arrow-counterclockwise me-1"></i>Verify Another Card</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Verification History -->
      <div class="table-card mt-4">
        <div class="table-card-header"><h6><i class="bi bi-clock-history me-2"></i>Recent Verification History</h6><button class="btn btn-sm btn-light border" onclick="clearHistory()"><i class="bi bi-trash3 me-1"></i>Clear</button></div>
        <div class="table-responsive">
          <table class="rp-table"><thead><tr><th>Student</th><th>Card No</th><th>Result</th><th>Time</th></tr></thead>
          <tbody id="verify-history-tbody"></tbody></table>
        </div>
      </div>
    </main>
  </div>
</div>

<div class="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script><script src="../js/auth.js"></script><script src="../js/app.js"></script><script src="../js/qr-scanner.js"></script>
<script>
// Guard loaded asynchronously in DOMContentLoaded – see bottom of script
let verifyHistory = JSON.parse(sessionStorage.getItem('verify_history') || '[]');
let scanMode = 'camera';

document.addEventListener('DOMContentLoaded', () => {
  renderHistory();
  populateDemoRefs();
});

// Stop scanner on page leave
window.addEventListener('beforeunload', () => QRScanner.stop());

function switchScanMode(mode) {
  scanMode = mode;
  document.querySelectorAll('.scan-mode-tab').forEach((t,i) => t.classList.toggle('active', (i===0&&mode==='camera')||(i===1&&mode==='manual')));
  document.getElementById('camera-mode').style.display  = mode==='camera' ? '' : 'none';
  document.getElementById('manual-mode').style.display  = mode==='manual' ? '' : 'none';
  if (mode !== 'camera') QRScanner.stop();
}

function startScan() {
  document.getElementById('btn-start-scan').style.display = 'none';
  document.getElementById('btn-stop-scan').style.display  = '';
  document.getElementById('camera-placeholder').style.display = 'none';
  document.getElementById('html5qr-code-full-region').style.display = '';
  document.getElementById('scan-status-msg').textContent = 'Starting camera�';

  QRScanner.start('html5qr-code-full-region', result => {
    if (result.error) {
      handleScanError(result);
      return;
    }
    document.getElementById('scan-status-msg').textContent = 'QR code detected!';
    QRScanner.stop();
    document.getElementById('btn-start-scan').style.display = '';
    document.getElementById('btn-stop-scan').style.display = 'none';
    processVerification(result.text);
  });

  setTimeout(() => {
    document.getElementById('scan-status-msg').textContent = 'Point camera at QR code on the student card';
  }, 1200);
}

function stopScan() {
  QRScanner.stop();
  document.getElementById('btn-start-scan').style.display = '';
  document.getElementById('btn-stop-scan').style.display = 'none';
  document.getElementById('camera-placeholder').style.display = 'flex';
  document.getElementById('html5qr-code-full-region').style.display = 'none';
  document.getElementById('scan-status-msg').textContent = 'Scanner stopped.';
}

function handleScanError(result) {
  stopScan();
  const msgs = {
    permission_denied: 'Camera permission was denied. Please allow camera access and try again.',
    no_camera:         'No camera found on this device.',
    requires_https:    'Camera scanning requires HTTPS. Use the Manual Entry tab instead.',
    library_unavailable: 'QR scanner library not loaded. Use Manual Entry.',
  };
  document.getElementById('scan-status-msg').textContent = msgs[result.error] || 'Camera error. Use manual entry.';
  Toast.warning('Camera not available', msgs[result.error] || 'Use manual entry tab.');
  switchScanMode('manual');
}

function verifyManual() {
  const ref = document.getElementById('manual-ref').value.trim().toUpperCase();
  if (!ref) { Toast.warning('Enter a verification reference.'); return; }
  processVerification(ref);
}

function populateDemoRefs() {
  const cards = Storage.getCards().slice(0, 5);
  const list  = document.getElementById('demo-refs-list');
  if (!cards.length) { list.textContent = 'No cards generated yet.'; return; }
  list.innerHTML = cards.map(c => {
    const student = Storage.getStudent(c.studentId);
    return `<div class="d-flex align-items-center justify-content-between gap-2 mb-1 p-1 rounded" style="background:rgba(21,101,192,0.05)">
      <span style="font-size: 0.65rem;color:var(--text-muted)">${student?.regNo || '?'} (${c.status})</span>
      <button class="btn btn-xs btn-light border" onclick="document.getElementById('manual-ref').value='${c.verifyRef}';verifyManual()" style="font-size: 0.6rem;padding:1px 6px">Test</button>
    </div>`;
  }).join('');
}

function processVerification(ref) {
  document.getElementById('verify-idle').style.display     = 'none';
  document.getElementById('verify-scanning').style.display = '';
  document.getElementById('verify-result').style.display   = 'none';

  setTimeout(() => {
    const card    = Storage.getCardByRef(ref);
    const student = card ? Storage.getStudent(card.studentId) : null;
    const now     = new Date();
    const expiry  = card ? new Date(card.expiryDate) : null;

    let resultType, statusText, description;

    if (!card) {
      resultType  = 'invalid';
      statusText  = 'INVALID';
      description = 'This verification reference is not recognised in our records.';
    } else if (card.status === 'deactivated') {
      resultType  = 'inactive';
      statusText  = 'DEACTIVATED';
      description = `This card has been deactivated by administration.`;
    } else if (card.status === 'lost') {
      resultType  = 'inactive';
      statusText  = 'REPORTED LOST';
      description = 'This card has been reported as lost.';
    } else if (expiry && now > expiry) {
      resultType  = 'expired';
      statusText  = 'EXPIRED';
      description = `This card expired on ${formatDate(card.expiryDate)}.`;
    } else if (card.status === 'active') {
      resultType  = 'valid';
      statusText  = 'VALID';
      description = `Card is active and valid until ${formatDate(card.expiryDate)}.`;
    } else {
      resultType  = 'invalid';
      statusText  = card.status.toUpperCase();
      description = `Card status: ${card.status}`;
    }

    showResult(resultType, statusText, description, student, card);

    // Add to history
    verifyHistory.unshift({ ref, student: student?.fullName || '?', regNo: student?.regNo || '?', cardNo: card?.cardNo || '�', result: resultType, time: new Date().toISOString() });
    if (verifyHistory.length > 20) verifyHistory.length = 20;
    sessionStorage.setItem('verify_history', JSON.stringify(verifyHistory));
    renderHistory();
  }, 1200);
}

function showResult(type, statusText, description, student, card) {
  document.getElementById('verify-scanning').style.display = 'none';
  document.getElementById('verify-result').style.display   = '';

  const banner = document.getElementById('result-banner');
  banner.className = `verify-result mb-3 ${type}`;

  const icons = { valid:'bi-check-circle-fill', expired:'bi-clock-fill', inactive:'bi-slash-circle-fill', invalid:'bi-x-circle-fill' };
  document.getElementById('result-icon').innerHTML = `<i class="bi ${icons[type]}"></i>`;
  document.getElementById('result-status').textContent = statusText;
  document.getElementById('result-desc').textContent   = description;

  if (student && card) {
    document.getElementById('result-student-card').style.display = '';
    const photoWrap = document.getElementById('result-photo-wrap');
    photoWrap.innerHTML = student.photo
      ? `<img src="${student.photo}" style="width:100%;height:100%;object-fit:cover" onerror="this.parentElement.textContent='${getInitials(student.fullName)}'">` 
      : getInitials(student.fullName);
    document.getElementById('result-name').textContent   = student.fullName;
    document.getElementById('result-regno').textContent  = student.regNo;

    document.getElementById('result-details').innerHTML = [
      ['Department',   Storage.getDeptName(student.deptId)],
      ['Programme',    Storage.getProgName(student.progId)],
      ['Academic Year',Storage.getYearLabel(student.academicYear)],
      ['Level',        Storage.getLevelName(student.level)],
      ['Card Number',  card.cardNo],
      ['Issue Date',   formatDate(card.issueDate)],
      ['Expiry Date',  formatDate(card.expiryDate)],
      ['Card Status',  card.status],
    ].map(([label, value]) => `
      <div class="col-md-6">
        <div class="p-2 rounded-2" style="background:#f8f9fa">
          <div style="font-size: 0.6rem;text-transform:uppercase;color:var(--text-muted);font-weight:600;letter-spacing:0.04em">${escHtml(label)}</div>
          <div style="font-size: 0.775rem;font-weight:600;color:var(--text-dark)">${escHtml(String(value))}</div>
        </div>
      </div>`).join('');
  } else {
    document.getElementById('result-student-card').style.display = 'none';
  }
}

function resetVerify() {
  document.getElementById('verify-idle').style.display     = '';
  document.getElementById('verify-result').style.display   = 'none';
  document.getElementById('verify-scanning').style.display = 'none';
  document.getElementById('manual-ref').value = '';
}

function renderHistory() {
  const tbody = document.getElementById('verify-history-tbody');
  if (!verifyHistory.length) {
    tbody.innerHTML = '<tr><td colspan="4" class="text-center text-muted small py-3">No verification history yet.</td></tr>';
    return;
  }
  const badges = { valid:'badge-active', expired:'badge-expired', inactive:'badge-inactive', invalid:'badge-rejected' };
  tbody.innerHTML = verifyHistory.slice(0, 10).map(h => `
    <tr>
      <td><div class="student-name">${escHtml(h.student)}</div><div class="student-id">${h.regNo}</div></td>
      <td style="font-size: 0.7rem">${escHtml(h.cardNo)}</td>
      <td><span class="badge-status ${badges[h.result]||'badge-inactive'}">${h.result.toUpperCase()}</span></td>
      <td style="font-size: 0.7rem;color:var(--text-muted)">${formatTimeAgo(h.time)}</td>
    </tr>`).join('');
}

function clearHistory() {
  verifyHistory = [];
  sessionStorage.removeItem('verify_history');
  renderHistory();
  Toast.info('History cleared.');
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
