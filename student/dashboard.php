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
  <title>Dashboard – RP Huye Student Portal</title>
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

<!-- Layout injected by StudentLayout.init() -->
<div id="sp-topbar"></div>

<div class="student-layout">
  <div id="sp-sidebar"></div>

  <main class="student-main">

    <!-- Welcome banner -->
    <div class="student-welcome-banner" id="welcome-banner">
      <div class="welcome-photo" id="welcome-photo">?</div>
      <div class="flex-1">
        <h3 id="welcome-name">Welcome!</h3>
        <div class="welcome-meta">
          <span id="w-regno"></span>
          <span class="welcome-sep">|</span>
          <span id="w-dept"></span>
          <span class="welcome-sep">|</span>
          <span id="w-level"></span>
        </div>
        <div class="welcome-badges">
          <span class="welcome-badge" id="w-status-badge">Active</span>
          <span class="welcome-badge" id="w-year-badge">2026-2027</span>
        </div>
      </div>
    </div>

    <!-- Stat row -->
    <div class="row g-3 mb-4" id="dash-stats"></div>

    <!-- Quick actions -->
    <div class="sp-card mb-4">
      <div class="sp-card-header">
        <h6><i class="bi bi-lightning-charge-fill text-warning"></i>Quick Actions</h6>
      </div>
      <div class="sp-card-body">
        <div class="quick-actions">
          <a href="my-card.php"           class="quick-action-btn"><div class="qa-icon"><i class="bi bi-credit-card-2-front-fill"></i></div><div class="qa-label">View My Card</div></a>
          <a href="my-card.html#download"  class="quick-action-btn"><div class="qa-icon"><i class="bi bi-download"></i></div><div class="qa-label">Download Card</div></a>
          <a href="card-requests.php"     class="quick-action-btn"><div class="qa-icon"><i class="bi bi-inbox-fill"></i></div><div class="qa-label">Request Card</div></a>
          <a href="profile.php"           class="quick-action-btn"><div class="qa-icon"><i class="bi bi-person-gear"></i></div><div class="qa-label">My Profile</div></a>
          <a href="update-request.php"    class="quick-action-btn"><div class="qa-icon"><i class="bi bi-pencil-square"></i></div><div class="qa-label">Update Info</div></a>
          <a href="notifications.php"     class="quick-action-btn"><div class="qa-icon"><i class="bi bi-bell-fill"></i></div><div class="qa-label">Notifications</div></a>
          <a href="support.php"           class="quick-action-btn"><div class="qa-icon"><i class="bi bi-headset"></i></div><div class="qa-label">Support</div></a>
        </div>
      </div>
    </div>

    <!-- Admission details -->
    <div class="sp-card mb-4">
      <div class="sp-card-header">
        <h6><i class="bi bi-person-badge text-rp-teal"></i>Admission Details</h6>
      </div>
      <div class="sp-card-body pt-2">
        <div class="row g-2" id="admission-details-row" style="font-size: 0.775rem"></div>
      </div>
    </div>

    <!-- Card status + Recent notifications -->
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="student-card-section">
          <h6 class="fw-700 mb-3" style="font-size: 0.825rem"><i class="bi bi-credit-card-2-front-fill me-2 text-rp-blue"></i>My Student Card</h6>
          <div id="student-card-status-panel"></div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="sp-card h-100">
          <div class="sp-card-header">
            <h6><i class="bi bi-bell-fill text-rp-blue"></i>Recent Notifications</h6>
            <a href="notifications.php" style="font-size: 0.7rem;color:var(--rp-blue)">View all</a>
          </div>
          <div id="student-notif-list"></div>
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
<script src="../js/mailer.js"></script>
<script src="../js/notifications.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/student-layout.js"></script>
<script>
// Student page – loaded via API (see DOMContentLoaded guard)
let student = null;

StudentLayout.init('dashboard');

document.addEventListener('DOMContentLoaded', () => {
  if (!student) { Auth.logout(); return; }

  /* Welcome banner */
  const hour = new Date().getHours();
  const greeting = hour < 12 ? 'Good morning' : hour < 17 ? 'Good afternoon' : 'Good evening';
  document.getElementById('welcome-name').textContent = `${greeting}, ${student.firstName}!`;

  const photoEl = document.getElementById('welcome-photo');
  if (student.photo) {
    photoEl.innerHTML = `<img src="${student.photo}" onerror="this.parentElement.textContent='${getInitials(student.fullName)}'">`;
  } else {
    photoEl.textContent = getInitials(student.fullName);
  }

  document.getElementById('w-regno').textContent      = student.regNo;
  document.getElementById('w-dept').textContent       = Storage.getDeptName(student.deptId).split(' ').slice(0,3).join(' ');
  document.getElementById('w-level').textContent      = Storage.getLevelName(student.level);
  document.getElementById('w-status-badge').textContent = student.status;
  document.getElementById('w-year-badge').textContent   = Storage.getYearLabel(student.academicYear);

  /* Admission details */
  document.getElementById('admission-details-row').innerHTML = [
    ['Registration Number', `<strong>${student.regNo}</strong>`],
    ['Student Name',        `<strong>${student.fullName}</strong>`],
    ['Email',               student.email],
    ['College',             'Huye College'],
    ['Department',          Storage.getDeptName(student.deptId)],
    ['Program / Option',    Storage.getProgName(student.progId)],
    ['Academic Year',       Storage.getYearLabel(student.academicYear)],
    ['Sponsorship',         student.sponsorship || 'Government'],
  ].map(([label, value]) =>
    `<div class="col-md-6"><span class="text-muted" style="font-size: 0.7rem">${escHtml(label)}: </span>${value}</div>`
  ).join('');

  /* Stats */
  const card     = Storage.getCardByStudent(student.id);
  const requests = Storage.getRequests().filter(r => r.studentId === student.id);
  const notifs   = Notifications.getForUser(student.id, student.deptId);
  const unread   = notifs.filter(n => !n.readBy.includes(student.id)).length;

  document.getElementById('dash-stats').innerHTML = [
    { label:'Card Status',   value: card ? card.status.toUpperCase() : 'NOT ISSUED', icon:'bi-credit-card-2-front-fill', cls:'sp-blue',   link:'my-card.html'       },
    { label:'Card Requests', value: requests.length,                                 icon:'bi-inbox-fill',                cls:'sp-teal',   link:'card-requests.html' },
    { label:'Notifications', value: notifs.length,                                   icon:'bi-bell-fill',                 cls:'sp-yellow', link:'notifications.html' },
    { label:'Unread',        value: unread,                                           icon:'bi-bell-slash-fill',           cls:'sp-orange', link:'notifications.html' },
  ].map(s => `
    <div class="col-6 col-md-3">
      <a href="${s.link}" class="sp-stat ${s.cls}">
        <div class="sp-stat-icon"><i class="bi ${s.icon}"></i></div>
        <div class="sp-stat-value">${s.value}</div>
        <div class="sp-stat-label">${s.label}</div>
      </a>
    </div>`).join('');

  /* Card status panel */
  const cp = document.getElementById('student-card-status-panel');
  if (card) {
    const isExpired = new Date(card.expiryDate) < new Date();
    const valid     = card.status === 'active' && !isExpired;
    cp.innerHTML = `
      <div class="d-flex align-items-center justify-content-between mb-3">
        <span class="card-number-display">${card.cardNo}</span>
        <div class="card-status-indicator ${valid ? 'valid' : 'expired'}">${valid ? 'Valid' : 'Expired/Inactive'}</div>
      </div>
      <div class="detail-row" style="font-size: 0.7rem"><div class="detail-label">Issue Date</div><div class="detail-value">${formatDate(card.issueDate)}</div></div>
      <div class="detail-row" style="font-size: 0.7rem"><div class="detail-label">Valid Until</div><div class="detail-value">${formatDate(card.expiryDate)}</div></div>
      <div class="d-flex gap-2 mt-3">
        <a href="my-card.php" class="btn btn-sm text-white flex-fill" style="background:var(--rp-blue)"><i class="bi bi-eye me-1"></i>View Card</a>
        <a href="my-card.php" class="btn btn-sm btn-light border flex-fill"><i class="bi bi-download me-1"></i>Download</a>
      </div>`;
  } else {
    cp.innerHTML = `
      <div class="sp-empty py-3">
        <div class="sp-empty-icon"><i class="bi bi-credit-card"></i></div>
        <h5 style="font-size: 0.875rem">No Card Yet</h5>
        <p>Your student ID card has not been generated yet.</p>
        <a href="card-requests.php" class="btn btn-sm text-white" style="background:var(--rp-blue)"><i class="bi bi-inbox-fill me-1"></i>Request a Card</a>
      </div>`;
  }

  /* Recent notifications */
  const catIcons  = { 'card-ready':'bi-credit-card-fill','request-update':'bi-arrow-repeat','registration':'bi-person-check-fill','announcement':'bi-megaphone-fill' };
  const catColors = { 'card-ready':'var(--rp-blue)','request-update':'var(--rp-teal)','registration':'var(--rp-yellow)','announcement':'var(--rp-purple)' };
  const nl = document.getElementById('student-notif-list');

  if (!notifs.length) {
    nl.innerHTML = `<div class="text-center text-muted small py-4"><i class="bi bi-bell-slash d-block fs-3 mb-2"></i>No notifications yet.</div>`;
  } else {
    nl.innerHTML = notifs.slice(0, 5).map(n => {
      const isUnread = !n.readBy.includes(student.id);
      const icon     = catIcons[n.category]  || 'bi-megaphone-fill';
      const color    = catColors[n.category] || 'var(--rp-blue)';
      return `
        <div class="notif-row${isUnread ? ' unread' : ''}" onclick="markNotifRead('${n.id}',this)">
          <div class="notif-icon-wrap" style="background:${color}22;color:${color}"><i class="bi ${icon}"></i></div>
          <div class="flex-1">
            <div class="notif-title">${isUnread ? '<span class="badge bg-primary me-1" style="font-size: 0.52rem">NEW</span>' : ''}${escHtml(n.title)}</div>
            <div class="notif-time">${formatTimeAgo(n.sentAt)}</div>
          </div>
        </div>`;
    }).join('');
  }

  window.markNotifRead = function(id, el) {
    Storage.markNotifRead(id, student.id);
    el?.querySelector('.badge')?.remove();
    el?.classList.remove('unread');
  };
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
