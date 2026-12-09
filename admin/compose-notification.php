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
  <title>Compose Notification – RP Huye SmartCard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../css/variables.css"><link rel="stylesheet" href="../css/style.css"><link rel="stylesheet" href="../css/components.css"><link rel="stylesheet" href="../css/admin.css"><link rel="stylesheet" href="../css/responsive.css">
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
      <div class="nav-section-label">ID Cards</div><div class="nav-item-wrapper"><a href="card-management.php" class="nav-link-rp"><i class="nav-icon bi bi-credit-card-2-front-fill"></i><span class="nav-label">Card Management</span></a></div><div class="nav-item-wrapper"><a href="bulk-generation.php" class="nav-link-rp"><i class="nav-icon bi bi-stack"></i><span class="nav-label">Bulk Generation</span></a></div><div class="nav-item-wrapper"><a href="card-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-inbox-fill"></i><span class="nav-label">Card Requests</span><span class="nav-badge" id="badge-pending-reqs">0</span></a></div><div class="nav-item-wrapper"><a href="student-updates.php" class="nav-link-rp"><i class="nav-icon bi bi-person-check-fill"></i><span class="nav-label">Update Approvals</span><span class="nav-badge" id="badge-pending-updates" style="background:var(--rp-orange)">0</span></a></div><div class="nav-item-wrapper"><a href="card-info-requests.php" class="nav-link-rp"><i class="nav-icon bi bi-person-lines-fill"></i><span class="nav-label">Info Requests</span><span class="nav-badge" id="badge-info-reqs" style="background:var(--rp-purple)">0</span></a></div><div class="nav-item-wrapper"><a href="qr-verification.php" class="nav-link-rp"><i class="nav-icon bi bi-qr-code-scan"></i><span class="nav-label">QR Verification</span></a></div>
      <div class="nav-section-label">Management</div><div class="nav-item-wrapper"><a href="notifications.php" class="nav-link-rp"><i class="nav-icon bi bi-bell-fill"></i><span class="nav-label">Notifications</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div><div class="nav-item-wrapper"><a href="compose-notification.php" class="nav-link-rp active"><i class="nav-icon bi bi-send-plus-fill"></i><span class="nav-label">Send Notification</span></a></div><div class="nav-item-wrapper"><a href="reports.php" class="nav-link-rp"><i class="nav-icon bi bi-graph-up-arrow"></i><span class="nav-label">Reports</span></a></div><div class="nav-item-wrapper"><a href="activity-logs.php" class="nav-link-rp"><i class="nav-icon bi bi-clock-history"></i><span class="nav-label">Activity Logs</span></a></div><div class="nav-item-wrapper"><a href="settings.php" class="nav-link-rp"><i class="nav-icon bi bi-gear-fill"></i><span class="nav-label">Settings</span></a></div>
    </div>
    <div class="sidebar-footer"><div class="sidebar-user"><div class="user-avatar" id="sidebar-avatar">SA</div><div class="user-info"><div class="user-name" id="sidebar-user-name">Admin</div><div class="user-role" id="sidebar-user-role">Admin</div></div></div></div>
  </nav>

  <div class="main-content" id="main-content">
    <header class="topbar">
      <button class="topbar-toggle"><i class="bi bi-list"></i></button>
      <div class="topbar-breadcrumb"><a href="dashboard.php">Dashboard</a><span class="tb-sep">/</span><a href="notifications.php">Notifications</a><span class="tb-sep">/</span><span class="tb-current">Compose Notification</span></div>
      <div class="topbar-spacer"></div>
      <div class="topbar-actions">
        <select class="topbar-year-select" id="topbar-year"></select>
        <div class="dropdown">
          <button class="topbar-btn" data-bs-toggle="dropdown" title="Notifications" style="position:relative"><i class="bi bi-bell-fill"></i><span class="notif-badge" id="topbar-notif-badge">0</span></button>
          <div class="dropdown-menu dropdown-menu-end notif-dropdown p-0" id="notif-dropdown-items"></div>
        </div>
        <div class="dropdown"><div class="topbar-user" data-bs-toggle="dropdown"><div class="avatar avatar-sm bg-rp-blue text-white" id="topbar-user-avatar">SA</div><div class="d-none d-md-block"><div class="user-name" id="topbar-user-name">Admin</div><div class="user-role-label" id="topbar-user-role">Role</div></div></div><ul class="dropdown-menu dropdown-menu-end shadow" style="border:none;border-radius:0.75rem"><li><a class="dropdown-item text-danger" href="#" data-action="logout"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li></ul></div></div>
    </header>

    <main class="content-area">
      <div class="page-header">
        <div class="page-title-block"><h4><i class="bi bi-send-plus-fill me-2 text-rp-blue"></i>Compose Notification</h4><p>Write and send a notification to all students, a department, or one student</p></div>
        <a href="notifications.php" class="btn btn-sm btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Notifications</a>
      </div>

      <div class="row g-4">
        <div class="col-xl-8">
          <div class="form-card">
            <div class="form-card-title"><i class="bi bi-pencil-square"></i>Notification Content</div>
            <div class="mb-3"><label class="form-label">Title <span class="text-danger">*</span></label><input type="text" class="form-control" id="notif-title" placeholder="Notification title" maxlength="100"></div>
            <div class="mb-3"><label class="form-label">Message <span class="text-danger">*</span></label><textarea class="form-control" id="notif-message" rows="5" placeholder="Write the message students will receive…"></textarea></div>
            <div class="row g-3">
              <div class="col-md-4"><label class="form-label">Category</label>
                <select class="form-select" id="notif-category">
                  <option value="announcement">Announcement</option>
                  <option value="card-ready">Card Ready</option>
                  <option value="request-update">Request Update</option>
                  <option value="registration">Registration</option>
                </select>
              </div>
              <div class="col-md-8"><label class="form-label">Send To</label>
                <select class="form-select" id="notif-target-type" onchange="updateTargetInput()">
                  <option value="all">All Users</option>
                  <option value="dept">Department</option>
                  <option value="student">Specific Student</option>
                </select>
              </div>
              <div class="col-md-6" id="notif-target-dept" style="display:none"><label class="form-label">Select Department</label><select class="form-select" id="notif-dept-sel"><option value="">Choose…</option></select></div>
              <div class="col-md-6" id="notif-target-student" style="display:none"><label class="form-label">Select Student</label><select class="form-select" id="notif-student-sel"><option value="">Choose…</option></select></div>
            </div>
            <div class="d-flex gap-2 justify-content-end mt-3">
              <a href="notifications.php" class="btn btn-light border btn-sm">Cancel</a>
              <button class="btn btn-sm text-white" style="background:var(--rp-blue)" onclick="sendNotification()"><i class="bi bi-send me-1"></i>Send Notification</button>
            </div>
          </div>
        </div>
        <div class="col-xl-4">
          <div class="form-card">
            <div class="form-card-title"><i class="bi bi-eye"></i>Preview</div>
            <div id="notif-preview"></div>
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
<script src="../js/storage.js"></script><script src="../js/auth.js"></script><script src="../js/app.js"></script><script src="../js/mailer.js"></script>
<script src="../js/notifications.js"></script>
<script>
let _user = null;
(async()=>{
  _user = await Auth.requireAdmin('send-notification'); if (!_user) return;
  try {
    const [dR,sR]=await Promise.all([API.departments(),API.students.list('perPage=200')]);
    const deptSel=document.getElementById('notif-dept-sel');
    if(deptSel) (dR.data||[]).forEach(d=>deptSel.add(new Option(d.code+' – '+d.name.substring(0,30),d.id)));
    const stuSel=document.getElementById('notif-student-sel');
    if(stuSel) (sR.data||[]).forEach(s=>stuSel.add(new Option(s.fullName+' ('+s.regNo+')',s.id)));
  } catch(e){}
  renderPreview();
  ['notif-title','notif-message','notif-category'].forEach(id=>document.getElementById(id)?.addEventListener('input',renderPreview));
})();
function updateTargetInput(){
  const type=document.getElementById('notif-target-type').value;
  document.getElementById('notif-target-dept').style.display=type==='dept'?'':'none';
  document.getElementById('notif-target-student').style.display=type==='student'?'':'none';
}
const CAT_META={'card-ready':{icon:'bi-credit-card-fill',bg:'#E3F2FD',col:'#1565C0'},'request-update':{icon:'bi-arrow-repeat',bg:'#E0F2F1',col:'#00897B'},'registration':{icon:'bi-person-check-fill',bg:'#FFF8E1',col:'#F9A825'},'announcement':{icon:'bi-megaphone-fill',bg:'#F3E5F5',col:'#7B1FA2'}};
function renderPreview(){
  const title=document.getElementById('notif-title')?.value||'Notification title';
  const msg=document.getElementById('notif-message')?.value||'Your message will appear here…';
  const cat=CAT_META[document.getElementById('notif-category')?.value]||CAT_META['announcement'];
  const type=document.getElementById('notif-target-type')?.value;
  const target=type==='dept'?document.getElementById('notif-dept-sel'):type==='student'?document.getElementById('notif-student-sel'):null;
  const targetName=target?(target.selectedOptions[0]?.textContent||'Not selected'):'All Users';
  const el=document.getElementById('notif-preview');
  if(el) el.innerHTML=`<div class="notif-item"><div class="notif-icon" style="background:${cat.bg};color:${cat.col}"><i class="bi ${cat.icon}"></i></div><div class="notif-text"><div class="notif-title">${escHtml(title)}</div><div class="notif-desc">${escHtml(msg)}</div><div class="notif-time">To: ${escHtml(targetName)} · now</div></div></div>`;
}
async function sendNotification(){
  const title=document.getElementById('notif-title').value.trim();
  const message=document.getElementById('notif-message').value.trim();
  if(!title||!message){Toast.warning('Title and message required.');return;}
  const targetType=document.getElementById('notif-target-type').value;
  let targetId=null;
  if(targetType==='dept'){targetId=parseInt(document.getElementById('notif-dept-sel').value)||null; if(!targetId){Toast.warning('Select a department.');return;}}
  if(targetType==='student'){targetId=parseInt(document.getElementById('notif-student-sel').value)||null; if(!targetId){Toast.warning('Select a student.');return;}}
  try {
    await API.notifications.send({title,message,category:document.getElementById('notif-category').value,targetType,targetId});
    Toast.success('Notification sent!',title);
    setTimeout(()=>location.href='notifications.php',1000);
  } catch(e){Toast.error('Could not send notification',e.message);}
}
</script>
</body>
</html>
