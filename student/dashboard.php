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
StudentLayout.init('dashboard');
document.addEventListener('DOMContentLoaded', async () => {
  const me = await Auth.requireStudent(); if (!me) return;
  await run(async () => {
    const d = (await API.me.dashboard()).data, s = d.student, card = d.card;
    const notifs = (await API.me.notifications()).data || [];
    const h = new Date().getHours();
    $id('welcome-name').textContent = `${h < 12 ? 'Good morning' : h < 17 ? 'Good afternoon' : 'Good evening'}, ${s.firstName}!`;
    $id('welcome-photo').innerHTML = s.photo ? `<img src="${escHtml(s.photo)}">` : escHtml(getInitials(s.fullName));
    $id('w-regno').textContent = s.regNo; $id('w-dept').textContent = s.deptName; $id('w-level').textContent = s.levelName;
    $id('w-status-badge').textContent = s.status; $id('w-year-badge').textContent = s.yearLabel;
    $id('admission-details-row').innerHTML = [['Registration Number', s.regNo], ['Student Name', s.fullName], ['Email', s.email], ['College', 'Huye College'],
      ['Department', s.deptName], ['Program / Option', s.progName], ['Academic Year', s.yearLabel], ['Sponsorship', s.sponsorship]]
      .map(([l, v]) => `<div class="col-md-6"><span class="text-muted">${l}: </span><strong>${escHtml(v || '—')}</strong></div>`).join('');
    $id('dash-stats').innerHTML = [['Card Status', card ? card.status.toUpperCase() : 'NOT ISSUED', 'bi-credit-card-2-front-fill', 'sp-blue', 'my-card.php'],
      ['Card Requests', d.openRequestCount, 'bi-inbox-fill', 'sp-teal', 'card-requests.php'],
      ['Notifications', notifs.length, 'bi-bell-fill', 'sp-yellow', 'notifications.php'],
      ['Unread', d.unreadCount, 'bi-bell-slash-fill', 'sp-orange', 'notifications.php']]
      .map(([l, v, i, c, u]) => `<div class="col-6 col-md-3"><a href="${u}" class="sp-stat ${c}"><div class="sp-stat-icon"><i class="bi ${i}"></i></div><div class="sp-stat-value">${v}</div><div class="sp-stat-label">${l}</div></a></div>`).join('');
    $id('student-card-status-panel').innerHTML = card
      ? `${detail('Card Number', card.cardNo)}${detail('Status', card.status)}${detail('Valid Until', formatDate(card.expiryDate))}<a href="my-card.php" class="btn btn-sm btn-primary mt-3">View Card</a>`
      : `<div class="text-center py-3"><p>Your student ID card has not been generated yet.</p><a href="${d.hasValidPayment ? 'card-requests.php' : 'payment.php'}" class="btn btn-sm btn-primary">${d.hasValidPayment ? 'Request a Card' : 'Pay Card Fee'}</a></div>`;
    $id('student-notif-list').innerHTML = notifs.length ? notifs.slice(0, 5).map(n => `<a href="notifications.php" class="notif-row${n.isRead ? '' : ' unread'} d-block text-decoration-none"><div class="notif-title">${escHtml(n.title)}</div><div class="notif-time">${formatTimeAgo(n.sentAt)}</div></a>`).join('') : '<div class="text-center text-muted small py-4">No notifications yet.</div>';
  });
});
</script>
</body>
</html>
