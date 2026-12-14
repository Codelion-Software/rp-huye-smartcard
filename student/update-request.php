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
  <title>Update My Info – RP Huye Student Portal</title>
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
        <h4><i class="bi bi-pencil-square me-2 text-rp-blue"></i>Update My Information</h4>
        <p class="sp-subtitle">Request changes to your personal details or profile photo — applied after admin approval</p>
      </div>
      <a href="profile.php" class="btn btn-sm btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Profile</a>
    </div>

    <!-- Pending banner -->
    <div id="pending-banner" class="mb-3" style="display:none"></div>

    <div class="row g-4">
      <!-- Photo upload -->
      <div class="col-md-4 col-xl-3">
        <div class="sp-card p-3 text-center">
          <div class="form-card-title mb-3" style="text-align:left"><i class="bi bi-image me-1"></i>Profile Photo</div>
          <div class="mx-auto mb-3 rounded" id="photo-preview" style="width:140px;height:170px;overflow:hidden;border:2px dashed var(--border-color);background:var(--bg-hover);display:flex;align-items:center;justify-content:center;color:var(--text-light)">
            <i class="bi bi-person" style="font-size: 1.7rem"></i>
          </div>
          <p class="text-muted" style="font-size: var(--font-size-xs)">Passport-style photo, plain background. It will be used on your student card after approval.</p>
          <input type="file" id="photo-input" accept="image/png,image/jpeg" class="d-none">
          <div class="d-grid gap-2">
            <button class="btn btn-sm text-white" style="background:var(--rp-blue)" onclick="document.getElementById('photo-input').click()">
              <i class="bi bi-upload me-1"></i>Choose New Photo
            </button>
            <button class="btn btn-sm btn-light border" id="photo-remove" style="display:none" onclick="clearPhoto()"><i class="bi bi-trash3 me-1"></i>Remove Selected</button>
          </div>
          <div id="photo-note" class="mt-2" style="font-size: var(--font-size-xxs);color:var(--status-pending)"></div>
        </div>
      </div>

      <!-- Info form -->
      <div class="col-md-8 col-xl-9">
        <div class="form-card mb-3">
          <div class="form-card-title"><i class="bi bi-pencil-square"></i>Information to Update</div>
          <div class="alert alert-info d-flex gap-2 mb-3" style="font-size: var(--font-size-xs)">
            <i class="bi bi-info-circle-fill mt-1"></i>
            <div>Changes are not applied immediately. They are sent as a request to the administration, and your record is updated once approved. Leave a field unchanged if it doesn't need updating.</div>
          </div>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Phone Number</label><input type="tel" class="form-control" id="u-phone" placeholder="+2507…"></div>
            <div class="col-md-6"><label class="form-label">Email Address</label><input type="email" class="form-control" id="u-email" placeholder="name@example.com"></div>
            <div class="col-md-12"><label class="form-label">Residential Address</label><input type="text" class="form-control" id="u-address" placeholder="District, sector…"></div>
            <div class="col-md-6"><label class="form-label">Emergency Contact Name</label><input type="text" class="form-control" id="u-ename" placeholder="Contact person"></div>
            <div class="col-md-6"><label class="form-label">Emergency Contact Phone</label><input type="tel" class="form-control" id="u-ephone" placeholder="+2507…"></div>
            <div class="col-12"><label class="form-label">Reason for the update <span class="text-danger">*</span></label><textarea class="form-control" id="u-reason" rows="2" placeholder="Explain why you need this change…"></textarea></div>
          </div>
          <div class="d-flex gap-2 justify-content-end mt-3">
            <a href="profile.php" class="btn btn-light border btn-sm">Cancel</a>
            <button class="btn btn-sm text-white" style="background:var(--rp-blue)" onclick="submitUpdateRequest()"><i class="bi bi-send me-1"></i>Submit for Approval</button>
          </div>
        </div>

        <!-- Previous requests -->
        <div class="form-card">
          <div class="form-card-title"><i class="bi bi-clock-history me-1"></i>My Previous Requests</div>
          <div id="prev-requests"></div>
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
<script src="../js/storage.js"></script><script src="../js/auth.js"></script><script src="../js/app.js"></script>
<script src="../js/rp-logo-assets.js"></script><script src="../js/student-layout.js"></script>
<script>
StudentLayout.init('update-request');
let student = null, photoFile = null;
const FIELDS = [['phone','u-phone'], ['email','u-email'], ['address','u-address'], ['emergencyName','u-ename'], ['emergencyPhone','u-ephone']];
const submitBtn = () => document.querySelector('button[onclick="submitUpdateRequest()"]');
document.addEventListener('DOMContentLoaded', async () => {
  if (!await Auth.requireStudent()) return;
  await run(async () => {
    student = (await API.me.profile()).data;
    FIELDS.forEach(([k, id]) => $id(id).value = student[k] || '');
    await renderPrev();
    $id('photo-input').addEventListener('change', function () {
      const f = this.files[0]; if (!f) return;
      if (!/^image\/(png|jpe?g)$/.test(f.type) || f.size > 2 * 1024 * 1024) { Toast.warning('Choose a PNG or JPG under 2 MB.'); this.value = ''; return; }
      photoFile = f;
      $id('photo-preview').innerHTML = `<img src="${URL.createObjectURL(f)}" style="width:100%;height:100%;object-fit:cover">`;
      $id('photo-remove').style.display = '';
      $id('photo-note').textContent = 'New photo selected — applied after approval.';
    });
  });
});
function clearPhoto() {
  photoFile = null; $id('photo-input').value = '';
  $id('photo-preview').innerHTML = '<i class="bi bi-person" style="font-size:1.7rem"></i>';
  $id('photo-remove').style.display = 'none'; $id('photo-note').textContent = '';
}
async function submitUpdateRequest() {
  const reason = $id('u-reason').value.trim();
  if (!reason) { Toast.warning('Please explain why you need this update.'); return; }
  const changes = {};
  FIELDS.forEach(([k, id]) => { const v = $id(id).value.trim(); if (v && v !== String(student[k] || '')) changes[k] = v; });
  if (!Object.keys(changes).length && !photoFile) { Toast.warning('Change at least one field or choose a new photo.'); return; }
  const fd = new FormData();
  fd.append('changes', JSON.stringify(changes)); fd.append('reason', reason);
  if (photoFile) fd.append('photo', photoFile);
  await run(async () => {
    const r = await API.me.submitUpdate(fd);
    Toast.success('Request submitted!', 'Ref: ' + r.data.refNo);
    $id('u-reason').value = ''; clearPhoto(); await renderPrev();
  });
}
async function renderPrev() {
  const list = (await API.me.updateRequests()).data, pending = list.find(u => u.status === 'pending');
  $id('pending-banner').style.display = pending ? '' : 'none';
  if (pending) $id('pending-banner').innerHTML = `<div class="alert alert-warning">Request <strong>${escHtml(pending.refNo)}</strong> is waiting for admin approval.</div>`;
  submitBtn().disabled = $id('photo-input').disabled = !!pending;
  $id('prev-requests').innerHTML = list.length ? `<div class="table-responsive"><table class="rp-table"><thead><tr><th>Ref</th><th>Fields</th><th>Photo</th><th>Submitted</th><th>Status</th><th>Admin Response</th></tr></thead><tbody>${list.map(u =>
    `<tr><td>${escHtml(u.refNo)}</td><td>${escHtml(Object.keys(u.changes || {}).join(', ') || '—')}</td><td>${u.photo ? 'Yes' : '—'}</td><td>${formatDate(u.submittedAt)}</td><td>${statusBadge(u.status)}</td><td>${escHtml(u.adminResponse || '—')}</td></tr>`).join('')}</tbody></table></div>`
    : '<p class="text-muted small mb-0">You have not submitted any update requests yet.</p>';
}
</script>
</body>
</html>
