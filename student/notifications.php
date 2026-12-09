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
  <title>Notifications � RP Huye Student Portal</title>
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
        <h4><i class="bi bi-bell-fill me-2 text-rp-blue"></i>Notifications</h4>
        <p class="sp-subtitle">Messages from administration</p>
      </div>
      <button class="btn btn-sm btn-light border" onclick="markAllRead()">
        <i class="bi bi-check-all me-1"></i>Mark All Read
      </button>
    </div>

    <div class="sp-card overflow-hidden">
      <div class="sp-tabs">
        <button class="sp-tab active" id="tab-all"    onclick="showTab('all')">All</button>
        <button class="sp-tab"        id="tab-unread" onclick="showTab('unread')">Unread <span id="unread-count-badge" class="badge bg-primary ms-1" style="font-size: 0.56rem;display:none">0</span></button>
      </div>
      <div id="notif-list-container" style="min-height:300px"></div>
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
<script src="../js/mailer.js"></script>
<script src="../js/notifications.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/student-layout.js"></script>
<script>
// Student page – loaded via API (see DOMContentLoaded guard)
let student = null;
let currentTab = 'all';

StudentLayout.init('notifications');

document.addEventListener('DOMContentLoaded', () => {
  renderNotifs();
  updateUnreadBadge();
});

const catIcons  = { 'card-ready':'bi-credit-card-fill','request-update':'bi-arrow-repeat','registration':'bi-person-check-fill','announcement':'bi-megaphone-fill' };
const catColors = { 'card-ready':'var(--rp-blue)','request-update':'var(--rp-teal)','registration':'var(--rp-yellow)','announcement':'var(--rp-purple)' };

function showTab(tab) {
  currentTab = tab;
  document.getElementById('tab-all').classList.toggle('active',    tab === 'all');
  document.getElementById('tab-unread').classList.toggle('active', tab === 'unread');
  renderNotifs();
}

function renderNotifs() {
  let notifs = Notifications.getForUser(student?.id||'', student?.deptId||'');
  if (currentTab === 'unread') notifs = notifs.filter(n => !n.readBy.includes(student?.id||''));
  const container = document.getElementById('notif-list-container');

  if (!notifs.length) {
    container.innerHTML = `
      <div class="sp-empty py-5">
        <div class="sp-empty-icon"><i class="bi bi-bell-slash"></i></div>
        <h5>${currentTab==='unread' ? 'No unread notifications' : 'No notifications yet'}</h5>
      </div>`;
    return;
  }

  container.innerHTML = notifs.map(n => {
    const unread = !n.readBy.includes(student?.id||'');
    const icon   = catIcons[n.category]  || 'bi-megaphone-fill';
    const color  = catColors[n.category] || 'var(--rp-blue)';
    return `
      <div class="notif-row${unread?' unread':''}" onclick="readNotif('${n.id}',this)">
        <div class="notif-icon-wrap" style="background:${color}22;color:${color}"><i class="bi ${icon}"></i></div>
        <div class="flex-1">
          <div class="notif-title">${unread ? '<span class="badge bg-primary me-1" style="font-size: 0.52rem">NEW</span>' : ''}${escHtml(n.title)}</div>
          <div class="notif-body">${escHtml(n.message)}</div>
          <div class="notif-time">${formatTimeAgo(n.sentAt)}</div>
        </div>
      </div>`;
  }).join('');
}

function updateUnreadBadge() {
  const notifs = Notifications.getForUser(student?.id||'', student?.deptId||'');
  const unread = notifs.filter(n => !n.readBy.includes(student?.id||'')).length;
  const badge  = document.getElementById('unread-count-badge');
  if (badge) {
    badge.textContent = unread;
    badge.style.display = unread > 0 ? '' : 'none';
  }
}

function readNotif(id, el) {
  Storage.markNotifRead(id, student?.id||'');
  el.classList.remove('unread');
  el.querySelector('.badge')?.remove();
  updateUnreadBadge();
}

function markAllRead() {
  Notifications.getForUser(student?.id||'', student?.deptId||'')
    .forEach(n => Storage.markNotifRead(n.id, student?.id||''));
  Toast.success('All notifications marked as read.');
  renderNotifs();
  updateUnreadBadge();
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
