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
StudentLayout.init('notifications');
let currentTab = 'all';
document.addEventListener('DOMContentLoaded', async () => {
  if (await Auth.requireStudent()) await run(renderNotifs);
});
function showTab(tab) {
  currentTab = tab;
  $id('tab-all').classList.toggle('active', tab === 'all'); $id('tab-unread').classList.toggle('active', tab === 'unread');
  run(renderNotifs);
}
async function renderNotifs() {
  const list = (await API.me.notifications(currentTab)).data || [];
  const unread = (await API.me.unreadCount()).data.count;
  updateBadge('unread-count-badge', unread);
  $id('notif-list-container').innerHTML = list.length ? list.map(n => `<div class="notif-row${n.isRead ? '' : ' unread'}" onclick="readNotif(${n.id})"><div class="flex-1">
    <div class="notif-title">${n.isRead ? '' : '<span class="badge bg-primary me-1">NEW</span>'}${escHtml(n.title)}</div>
    <div class="notif-body">${escHtml(n.message)}</div><div class="notif-time">${formatTimeAgo(n.sentAt)}</div></div></div>`).join('')
    : '<div class="sp-empty py-5"><h5>No notifications</h5></div>';
}
async function readNotif(id) { await run(async () => { await API.me.markRead(id); await renderNotifs(); }); }
async function markAllRead() { await run(async () => { await API.me.markAllRead(); Toast.success('All marked as read.'); await renderNotifs(); }); }
</script>
</body>
</html>
