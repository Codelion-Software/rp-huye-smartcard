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
// Student page – loaded via API (see DOMContentLoaded guard)
let student = null;
let newPhoto = null;

StudentLayout.init('update-request');

document.addEventListener('DOMContentLoaded', () => {
  if (!student) { Auth.logout(); return; }

  /* Pre-fill current values */
  document.getElementById('u-phone').value    = student.phone    || '';
  document.getElementById('u-email').value    = student.email    || '';
  document.getElementById('u-address').value  = student.address || '';
  document.getElementById('u-ename').value    = student.emergencyName  || '';
  document.getElementById('u-ephone').value   = student.emergencyPhone || '';

  /* Pending request banner */
  const pending = Storage.getPendingStudentUpdate(student.id);
  const banner = document.getElementById('pending-banner');
  if (pending) {
    banner.style.display = '';
    banner.innerHTML = `
      <div class="sp-card p-3 d-flex align-items-center gap-3" style="border-left:4px solid var(--status-pending)">
        <i class="bi bi-hourglass-split" style="font-size: 1.25rem;color:var(--status-pending)"></i>
        <div class="flex-grow-1">
          <div class="fw-600">You have a pending update request (${escHtml(pending.refNo)})</div>
          <div class="text-muted" style="font-size: var(--font-size-xs)">Submitted ${formatDateTime(pending.submittedAt)}. Your changes will apply once an administrator approves them. Please wait for the review before submitting a new request.</div>
        </div>
      </div>`;
    document.querySelector('button[onclick="submitUpdateRequest()"]').disabled = true;
    document.getElementById('photo-input').disabled = true;
  }

  renderPrevRequests();

  /* Photo input */
  document.getElementById('photo-input').addEventListener('change', function () {
    const file = this.files && this.files[0];
    if (!file) return;
    if (!/^image\/(png|jpe?g)$/.test(file.type)) { Toast.warning('Invalid file', 'Please choose a PNG or JPG image.'); return; }
    if (file.size > 5 * 1024 * 1024) { Toast.warning('File too large', 'Maximum size is 5 MB.'); return; }
    resizeImage(file, dataUrl => {
      newPhoto = dataUrl;
      const prev = document.getElementById('photo-preview');
      prev.style.border = '2px solid var(--status-pending)';
      prev.innerHTML = `<img src="${dataUrl}" style="width:100%;height:100%;object-fit:cover">`;
      document.getElementById('photo-remove').style.display = '';
      document.getElementById('photo-note').textContent = 'New photo selected — applied after approval.';
    });
  });
});

/* Resize to max 480px height so it fits in localStorage */
function resizeImage(file, cb) {
  const img = new Image();
  const reader = new FileReader();
  reader.onload = e => { img.src = e.target.result; };
  img.onload = () => {
    const maxH = 480, maxW = 480;
    let { width: w, height: h } = img;
    const scale = Math.min(maxW / w, maxH / h, 1);
    const c = document.createElement('canvas');
    c.width = Math.round(w * scale); c.height = Math.round(h * scale);
    c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
    cb(c.toDataURL('image/jpeg', 0.82));
  };
  reader.readAsDataURL(file);
}

function clearPhoto() {
  newPhoto = null;
  const prev = document.getElementById('photo-preview');
  prev.style.border = '2px dashed var(--border-color)';
  prev.innerHTML = '<i class="bi bi-person" style="font-size: 1.7rem"></i>';
  document.getElementById('photo-remove').style.display = 'none';
  document.getElementById('photo-input').value = '';
  document.getElementById('photo-note').textContent = '';
}

function submitUpdateRequest() {
  if (Storage.getPendingStudentUpdate(student.id)) {
    Toast.warning('Request already pending', 'Please wait for the current request to be reviewed.');
    return;
  }
  const reason = document.getElementById('u-reason').value.trim();
  if (!reason) { Toast.warning('Reason required', 'Please explain why you need this update.'); return; }

  /* Collect only changed fields */
  const changes = {};
  const pairs = [
    ['phone', 'u-phone'], ['email', 'u-email'], ['address', 'u-address'],
    ['emergencyName', 'u-ename'], ['emergencyPhone', 'u-ephone'],
  ];
  pairs.forEach(([key, id]) => {
    const v = document.getElementById(id).value.trim();
    if (v && v !== String(student[key] || '')) changes[key] = v;
  });
  if (!Object.keys(changes).length && !newPhoto) {
    Toast.warning('Nothing to update', 'Change at least one field or select a new photo.');
    return;
  }

  const n = Storage.getStudentUpdates().length + 1;
  const request = {
    id: Storage.newId('UPD'),
    refNo: 'SIR-' + new Date().getFullYear() + '-' + String(n).padStart(4, '0'),
    studentId: student.id,
    regNo: student.regNo,
    changes,
    photo: newPhoto || null,
    reason,
    status: 'pending',
    submittedAt: new Date().toISOString(),
    reviewedAt: null, reviewedBy: null, adminResponse: '', appliedAt: null,
  };
  Storage.addStudentUpdate(request);

  Storage.addNotification({
    id: 'N' + Date.now(),
    title: 'Update Request Received',
    message: `Your information update request (${request.refNo}) was submitted and is pending admin approval.`,
    category: 'request-update', targetType: 'student', targetId: student.id,
    sentAt: new Date().toISOString(), readBy: [], sentBy: 'system',
  });

  Toast.success('Request submitted!', `Ref: ${request.refNo}. You will be notified once reviewed.`);
  setTimeout(() => location.href = 'profile.php', 1200);
}

function renderPrevRequests() {
  const mine = Storage.getStudentUpdates().filter(u => u.studentId === student.id).sort((a, b) => new Date(b.submittedAt) - new Date(a.submittedAt));
  const el = document.getElementById('prev-requests');
  if (!mine.length) {
    el.innerHTML = '<p class="text-muted mb-0" style="font-size: var(--font-size-xs)">You have not submitted any update requests yet.</p>';
    return;
  }
  el.innerHTML = `
    <div class="table-responsive">
      <table class="rp-table">
        <thead><tr><th>Ref</th><th>Fields</th><th>Photo</th><th>Submitted</th><th>Status</th><th>Admin Response</th></tr></thead>
        <tbody>
          ${mine.map(u => `
          <tr>
            <td class="fw-600">${escHtml(u.refNo)}</td>
            <td style="font-size: var(--font-size-xs)">${Object.keys(u.changes || {}).map(k => k.replace(/([A-Z])/g, ' $1').replace(/^./, c => c.toUpperCase())).join(', ') || '—'}</td>
            <td>${u.photo ? '<i class="bi bi-check-circle-fill text-success"></i>' : '—'}</td>
            <td style="font-size: var(--font-size-xs)">${formatDate(u.submittedAt)}</td>
            <td>${statusBadge(u.status === 'approved' ? 'approved' : u.status === 'rejected' ? 'rejected' : 'pending')}</td>
            <td style="font-size: var(--font-size-xs);max-width:220px">${escHtml(u.adminResponse || '—')}</td>
          </tr>`).join('')}
        </tbody>
      </table>
    </div>`;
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
