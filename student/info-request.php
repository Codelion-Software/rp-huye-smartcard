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
  <title>My Info Request â€“ RP Huye Student Portal</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="../css/variables.css"><link rel="stylesheet" href="../css/style.css"><link rel="stylesheet" href="../css/components.css"><link rel="stylesheet" href="../css/student.css"><link rel="stylesheet" href="../css/responsive.css">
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
        <h4><i class="bi bi-person-lines-fill me-2 text-rp-blue"></i>My Info Request</h4>
        <p class="sp-subtitle">Confirm or update your details when the administration requests it before generating your ID card</p>
      </div>
      <a href="profile.php" class="btn btn-sm btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Profile</a>
    </div>

    <!-- Active pending request -->
    <div id="active-cir-panel"></div>

    <!-- History -->
    <div class="form-card mt-3">
      <div class="form-card-title"><i class="bi bi-clock-history me-1"></i>Request History</div>
      <div id="cir-history"></div>
    </div>
  </main>
</div>

<div id="sp-footer"></div>
<div class="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script><script src="../js/auth.js"></script><script src="../js/app.js"></script>
<script src="../js/mailer.js"></script><script src="../js/notifications.js"></script>
<script src="../js/rp-logo-assets.js"></script><script src="../js/student-layout.js"></script>
<script>
StudentLayout.init('info-request');
let student = null, pending = null, photoFile = null;
const FIELD_LABELS = {firstName:'First Name',lastName:'Last Name',middleName:'Middle Name',dob:'Date of Birth',phone:'Phone',email:'Email',address:'Address',emergencyName:'Emergency Contact Name',emergencyPhone:'Emergency Contact Phone'};
document.addEventListener('DOMContentLoaded', async () => {
  if (!await Auth.requireStudent()) return;
  await run(render);
});
async function render() {
  student = (await API.me.profile()).data;
  const all = (await API.me.cirList()).data;
  pending = all.find(r => r.status === 'pending'); photoFile = null;
  const fields = pending ? Object.values(pending.requiredFields) : [];
  $id('active-cir-panel').innerHTML = !pending ? '<div class="sp-card p-4 text-center">You have no pending info request right now.</div>' : `<div class="sp-card p-3">
    <h6 class="fw-700">Action required – ${escHtml(pending.refNo)}</h6><div class="alert alert-info small">${escHtml(pending.message)}</div>
    <div class="row g-3">${fields.filter(f => f !== 'photo').map(f => `<div class="col-md-6"><label class="form-label">${FIELD_LABELS[f] || f}</label><input class="form-control" type="${f === 'dob' ? 'date' : 'text'}" id="cir-field-${f}" value="${escHtml(student[f] || '')}"></div>`).join('')}
    ${fields.includes('photo') ? '<div class="col-12"><label class="form-label">New photo (PNG/JPG, max 2 MB)</label><input type="file" class="form-control" accept="image/png,image/jpeg" onchange="photoFile=this.files[0]"></div>' : ''}
    <div class="col-12"><label class="form-label">Note (optional)</label><textarea class="form-control" id="cir-note" rows="2"></textarea></div></div>
    <button class="btn btn-success mt-3" onclick="submitCIRResponse()">Submit My Information</button></div>`;
  $id('cir-history').innerHTML = all.length ? `<div class="table-responsive"><table class="rp-table"><thead><tr><th>Ref</th><th>Type</th><th>Message</th><th>Sent</th><th>Responded</th><th>Status</th></tr></thead><tbody>${all.map(r =>
    `<tr><td>${escHtml(r.refNo)}</td><td>${r.type === 'replacement' ? 'Replacement' : 'New Card'}</td><td>${escHtml(r.message.slice(0, 55))}</td><td>${formatDate(r.sentAt)}</td><td>${r.respondedAt ? formatDate(r.respondedAt) : '—'}</td><td>${statusBadge(r.status)}</td></tr>`).join('')}</tbody></table></div>`
    : '<p class="text-muted small mb-0">No info requests received yet.</p>';
}
async function submitCIRResponse() {
  const values = {};
  Object.values(pending.requiredFields).filter(f => f !== 'photo').forEach(f => values[f] = $id('cir-field-' + f).value.trim());
  const fd = new FormData();
  fd.append('fields', JSON.stringify(values)); fd.append('note', $id('cir-note').value.trim());
  if (photoFile) fd.append('photo', photoFile);
  await run(async () => { await API.me.cirRespond(pending.id, fd); Toast.success('Submitted! The administration will review it.'); await render(); });
}
</script>
</body>
</html>
