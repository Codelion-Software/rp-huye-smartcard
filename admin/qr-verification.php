<?php
// Server-side session guard – redirects if not logged in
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
document.addEventListener('DOMContentLoaded', async () => {
  if (!await guardAdmin()) return;
  document.querySelector('.content-area .alert-warning')?.remove();
  await run(async () => { await renderHistory(); await quickTests(); });
});
window.addEventListener('beforeunload', () => QRScanner.stop());

function switchScanMode(mode) {
  document.querySelectorAll('.scan-mode-tab').forEach((t, i) => t.classList.toggle('active', (i === 0) === (mode === 'camera')));
  $id('camera-mode').style.display = mode === 'camera' ? '' : 'none';
  $id('manual-mode').style.display = mode === 'manual' ? '' : 'none';
  if (mode !== 'camera') stopScan();
}
function scanUi(on) {
  $id('btn-start-scan').style.display = on ? 'none' : ''; $id('btn-stop-scan').style.display = on ? '' : 'none';
  $id('camera-placeholder').style.display = on ? 'none' : 'flex'; $id('html5qr-code-full-region').style.display = on ? '' : 'none';
}
function startScan() {
  scanUi(true);
  QRScanner.start('html5qr-code-full-region', r => {
    if (r.error) { stopScan(); Toast.warning('Camera not available', 'Use the Manual Entry tab.'); switchScanMode('manual'); return; }
    stopScan(); processVerification(r.text);
  });
}
function stopScan() { QRScanner.stop(); scanUi(false); }
function verifyManual() {
  const v = $id('manual-ref').value.trim();
  if (!v) { Toast.warning('Enter a verification reference.'); return; }
  processVerification(v);
}
async function quickTests() {
  const list = $id('demo-refs-list');
  if (!Auth.hasPermission('generate-card')) { list.textContent = 'Type the reference printed on the card.'; return; }
  const cards = (await API.cards.list('perPage=5')).data || [];
  list.innerHTML = cards.length ? cards.map(c => `<div class="d-flex justify-content-between mb-1"><span>${escHtml(c.regNo)} (${escHtml(c.status)})</span>
    <button class="btn btn-sm btn-light border" data-ref="${escHtml(c.verifyRef)}" onclick="processVerification(this.dataset.ref)">Test</button></div>`).join('') : 'No cards generated yet.';
}
async function processVerification(text) {
  const m = String(text).match(/VRF-[A-Z0-9-]+/i);
  const value = (m ? m[0] : String(text)).trim().toUpperCase();
  const key = value.startsWith('VRF-') ? 'ref' : /^\d{2}RP\d+$/.test(value) ? 'regNo' : 'cardNo';
  $id('verify-idle').style.display = 'none';
  await run(async () => {
    const r = (await API.cards.verify(key + '=' + encodeURIComponent(value))).data;
    $id('verify-result').style.display = '';
    const type = r.valid ? 'valid' : r.reason === 'expired' ? 'expired' : r.reason === 'invalid' ? 'invalid' : 'inactive';
    const icons = {valid:'bi-check-circle-fill', expired:'bi-clock-fill', inactive:'bi-slash-circle-fill', invalid:'bi-x-circle-fill'};
    $id('result-banner').className = 'verify-result mb-3 ' + type;
    $id('result-icon').innerHTML = `<i class="bi ${icons[type]}"></i>`;
    $id('result-status').textContent = r.valid ? 'VALID' : r.reason.toUpperCase();
    $id('result-desc').textContent = r.valid ? 'Card is active and valid until ' + formatDate(r.card.expiryDate) : 'This card is not valid.';
    const s = r.student, c = r.card;
    $id('result-student-card').style.display = s && c ? '' : 'none';
    if (s && c) {
      $id('result-photo-wrap').innerHTML = s.photo ? `<img src="${escHtml(s.photo)}" style="width:100%;height:100%;object-fit:cover">` : escHtml(getInitials(s.fullName));
      $id('result-name').textContent = s.fullName; $id('result-regno').textContent = s.regNo;
      $id('result-details').innerHTML = [['Department', s.deptName], ['Programme', s.progName], ['Academic Year', s.yearLabel], ['Level', s.levelName],
        ['Card Number', c.cardNo], ['Issue Date', formatDate(c.issueDate)], ['Expiry Date', formatDate(c.expiryDate)], ['Card Status', c.status]]
        .map(([l, v]) => `<div class="col-md-6">${detail(l, v)}</div>`).join('');
    }
    await renderHistory();
  });
}
function resetVerify() { $id('verify-idle').style.display = ''; $id('verify-result').style.display = 'none'; $id('manual-ref').value = ''; }
async function renderHistory() {
  const h = (await API.cards.verifyHistory()).data || [];
  $id('verify-history-tbody').innerHTML = h.length ? h.slice(0, 10).map(x => `<tr><td>${escHtml(x.target)}</td><td>—</td>
    <td>${statusBadge(x.result === 'valid' ? 'active' : 'rejected')}</td><td>${formatTimeAgo(x.time)}</td></tr>`).join('') : emptyRow(4, 'No verification history yet.');
}
function clearHistory() { $id('verify-history-tbody').innerHTML = emptyRow(4, 'Hidden until the next scan. The audit log is kept.'); }
</script>
</body>
</html>
