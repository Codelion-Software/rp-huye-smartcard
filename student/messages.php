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
  <title>My Messages â€“ RP Huye Student Portal</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../css/variables.css"><link rel="stylesheet" href="../css/style.css"><link rel="stylesheet" href="../css/components.css"><link rel="stylesheet" href="../css/student.css"><link rel="stylesheet" href="../css/responsive.css">
  <style>
    /* â”€â”€ Gmail-like message layout â”€â”€ */
    .gm-inbox { display:flex; flex-direction:column; gap:0.75rem; }
    .gm-message {
      background:var(--bg-card); border:1px solid var(--border-light);
      border-radius:var(--radius-lg); padding:1rem 1.25rem;
      box-shadow:var(--shadow-sm);
    }
    .gm-subject { font-size:var(--font-size-base); font-weight:700; color:var(--text-dark); margin-bottom:0.5rem; }
    .gm-row { display:flex; align-items:center; gap:0.75rem; padding-bottom:0.5rem; border-bottom:1px solid var(--border-light); margin-bottom:0.5rem; }
    .gm-avatar { width:36px;height:36px;border-radius:50%;background:var(--rp-blue);color:#fff;font-weight:700;font-size:var(--font-size-xs);display:flex;align-items:center;justify-content:center;flex-shrink:0; }
    .gm-meta { flex:1; min-width:0; }
    .gm-from { font-weight:600; font-size:var(--font-size-sm); color:var(--text-dark); }
    .gm-addr { font-weight:400; color:var(--text-muted); }
    .gm-to { font-size:var(--font-size-xxs); color:var(--text-muted); }
    .gm-date { font-size:var(--font-size-xxs); color:var(--text-muted); white-space:nowrap; }
    .gm-body p { margin-bottom:0.5rem; font-size:var(--font-size-sm); color:var(--text-body); }
    .gm-body p:empty { display:none; }
    .gm-footer { color:var(--text-muted); font-size:var(--font-size-xxs); margin-top:0.75rem; }
    .sms-message { background:#e8f0fe; border-radius:1rem 1rem 1rem 0.25rem; padding:0.6rem 0.9rem; max-width:75%; margin-left:auto; }
    .sms-from { color:var(--rp-blue); font-size:var(--font-size-xs); }
    .sms-date { font-size:var(--font-size-xxs); color:var(--text-muted); }
    .sms-text { font-size:var(--font-size-sm); color:var(--text-dark); margin-top:0.25rem; }
  </style>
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
        <h4><i class="bi bi-envelope-fill me-2 text-rp-blue"></i>My Messages</h4>
        <p class="sp-subtitle">Email and SMS notifications sent to you by the system</p>
      </div>
      <div class="d-flex gap-2">
        <div class="btn-group btn-group-sm">
          <button class="btn btn-outline-primary active" id="tab-all" onclick="filterChannel('all')"><i class="bi bi-inbox me-1"></i>All</button>
          <button class="btn btn-outline-primary" id="tab-email" onclick="filterChannel('email')"><i class="bi bi-envelope me-1"></i>Email</button>
          <button class="btn btn-outline-primary" id="tab-sms" onclick="filterChannel('sms')"><i class="bi bi-phone me-1"></i>SMS</button>
        </div>
      </div>
    </div>

    <div class="gm-inbox" id="messages-inbox"></div>
  </main>
</div>

<div id="sp-footer"></div>
<div class="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script><script src="../js/auth.js"></script><script src="../js/app.js"></script>
<script src="../js/mailer.js"></script><script src="../js/rp-logo-assets.js"></script><script src="../js/student-layout.js"></script>
<script>
// Student page – loaded via API (see DOMContentLoaded guard)
let student = null;
let channelFilter = 'all';

StudentLayout.init('messages');

document.addEventListener('DOMContentLoaded', () => {
  if (!student) { Auth.logout(); return; }
  renderMessages();
});

function filterChannel(c) {
  channelFilter = c;
  ['all','email','sms'].forEach(t => document.getElementById('tab-' + t).classList.toggle('active', t === c));
  renderMessages();
}

function renderMessages() {
  let msgs = Storage.getOutboxForStudent(student.id);
  if (channelFilter !== 'all') msgs = msgs.filter(m => m.channel === channelFilter);
  const box = document.getElementById('messages-inbox');

  if (!msgs.length) {
    box.innerHTML = `
      <div class="sp-card">
        <div class="sp-empty">
          <div class="sp-empty-icon"><i class="bi bi-envelope"></i></div>
          <h5>No Messages Yet</h5>
          <p>Emails and SMS notifications about your card requests, payments and updates will appear here.</p>
        </div>
      </div>`;
    return;
  }

  box.innerHTML = msgs.map(m => m.channel === 'email' ? Mailer.renderEmail(m) : Mailer.renderSms(m)).join('');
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
