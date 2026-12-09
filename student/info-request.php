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
// Student page – loaded via API (see DOMContentLoaded guard)
let student = null;
let newPhoto = null;

StudentLayout.init('info-request');

const FIELD_LABELS = {
  firstName:'First Name', lastName:'Last Name', middleName:'Middle Name',
  dob:'Date of Birth', phone:'Phone', email:'Email', address:'Address',
  photo:'Profile Photo', emergencyName:'Emergency Contact Name', emergencyPhone:'Emergency Contact Phone',
};
const FIELD_TYPES = { dob:'date', phone:'tel', email:'email' };

document.addEventListener('DOMContentLoaded', () => {
  if (!student) { Auth.logout(); return; }
  renderActiveRequest();
  renderHistory();
});

function renderActiveRequest() {
  const pending = Storage.getPendingCardInfoRequest(student.id);
  const panel   = document.getElementById('active-cir-panel');

  if (!pending) {
    panel.innerHTML = `
      <div class="sp-card p-4 text-center">
        <div class="sp-empty-icon mx-auto mb-3"><i class="bi bi-person-check"></i></div>
        <h5>No Active Request</h5>
        <p class="text-muted" style="font-size:var(--font-size-xs)">You have no pending info request from the administration right now. If you receive a notification asking you to confirm your details, it will appear here.</p>
      </div>`;
    return;
  }

  const fields = pending.requiredFields || [];
  const fieldHtml = fields.filter(f => f !== 'photo').map(f => {
    const currentVal = student[f] || '';
    const inputType  = FIELD_TYPES[f] || 'text';
    return `
      <div class="col-md-6">
        <label class="form-label">${FIELD_LABELS[f] || f} <span class="text-muted" style="font-weight:400">(current: ${escHtml(String(currentVal||'â€”'))})</span></label>
        <input type="${inputType}" class="form-control" id="cir-field-${f}" placeholder="Leave blank to keep current" value="${escHtml(currentVal)}">
      </div>`;
  }).join('');

  const hasPhoto = fields.includes('photo');

  panel.innerHTML = `
    <div class="sp-card overflow-hidden">
      <div class="p-3" style="background:linear-gradient(135deg,var(--rp-blue-dark),var(--rp-blue));color:white">
        <div class="d-flex align-items-center gap-3">
          <div style="width:44px;height:44px;border-radius:50%;background:rgba(255,255,255,0.15);display:flex;align-items:center;justify-content:center;font-size:1.3rem"><i class="bi bi-person-lines-fill"></i></div>
          <div>
            <div class="fw-700" style="font-size:var(--font-size-sm)">Action Required â€“ Ref: ${escHtml(pending.refNo)}</div>
            <div style="font-size:var(--font-size-xxs);opacity:0.85">Requested by Administration Â· ${formatTimeAgo(pending.sentAt)}</div>
          </div>
          <div class="ms-auto"><span class="badge bg-warning text-dark" style="font-size:var(--font-size-xxs)">Pending Your Response</span></div>
        </div>
      </div>
      <div class="p-3">
        <div class="alert alert-info d-flex gap-2 mb-3" style="font-size:var(--font-size-xs)">
          <i class="bi bi-info-circle-fill flex-shrink-0 mt-1"></i>
          <div><strong>Admin message:</strong> ${escHtml(pending.message)}</div>
        </div>
        <div class="row g-3">
          ${hasPhoto ? `
          <div class="col-12 col-md-4">
            <div class="text-center">
              <div class="form-card-title text-start"><i class="bi bi-image"></i>Profile Photo</div>
              <div id="cir-photo-prev" class="mx-auto mb-2 rounded" style="width:120px;height:145px;overflow:hidden;border:2px dashed var(--border-color);background:var(--bg-hover);display:flex;align-items:center;justify-content:center;color:var(--text-light)">
                ${student.photo ? `<img src="${student.photo}" style="width:100%;height:100%;object-fit:cover">` : '<i class="bi bi-person" style="font-size:1.6rem"></i>'}
              </div>
              <input type="file" id="cir-photo-input" accept="image/png,image/jpeg" class="d-none">
              <div class="d-grid gap-1">
                <button class="btn btn-sm text-white" style="background:var(--rp-blue)" onclick="document.getElementById('cir-photo-input').click()"><i class="bi bi-upload me-1"></i>Choose New Photo</button>
                <button class="btn btn-sm btn-light border" id="cir-photo-clear" style="display:none" onclick="clearCIRPhoto()"><i class="bi bi-trash3 me-1"></i>Remove</button>
              </div>
              <p id="cir-photo-note" class="text-muted mt-1 mb-0" style="font-size:var(--font-size-xxs)">Passport-style, plain background</p>
            </div>
          </div>
          <div class="col-12 col-md-8">
            <div class="form-card-title text-start"><i class="bi bi-pencil-square"></i>Information Fields</div>
            <div class="row g-2">${fieldHtml}</div>
          </div>` : `<div class="col-12"><div class="row g-2">${fieldHtml}</div></div>`}
          <div class="col-12">
            <label class="form-label">Additional Note (optional)</label>
            <textarea class="form-control" id="cir-note" rows="2" placeholder="Anything you want to tell the admin about your submissionâ€¦"></textarea>
          </div>
        </div>
        <div class="d-flex gap-2 justify-content-end mt-3">
          <button class="btn btn-sm text-white" style="background:var(--rp-green)" onclick="submitCIRResponse('${pending.id}')">
            <i class="bi bi-send me-1"></i>Submit My Information
          </button>
        </div>
      </div>
    </div>`;

  if (hasPhoto) {
    document.getElementById('cir-photo-input').addEventListener('change', function() {
      const file = this.files && this.files[0];
      if (!file) return;
      if (!/^image\/(png|jpe?g)$/.test(file.type)) { Toast.warning('Invalid file', 'PNG or JPG only.'); return; }
      resizeCIRPhoto(file, url => {
        newPhoto = url;
        const prev = document.getElementById('cir-photo-prev');
        prev.style.border = '2px solid var(--status-pending)';
        prev.innerHTML = `<img src="${url}" style="width:100%;height:100%;object-fit:cover">`;
        document.getElementById('cir-photo-clear').style.display = '';
        document.getElementById('cir-photo-note').textContent = 'New photo selected â€“ applied after admin approval';
      });
    });
  }
}

function clearCIRPhoto() {
  newPhoto = null;
  const prev = document.getElementById('cir-photo-prev');
  if (!prev) return;
  prev.style.border = '2px dashed var(--border-color)';
  prev.innerHTML = student.photo ? `<img src="${student.photo}" style="width:100%;height:100%;object-fit:cover">` : '<i class="bi bi-person" style="font-size:1.6rem"></i>';
  document.getElementById('cir-photo-clear').style.display = 'none';
  document.getElementById('cir-photo-input').value = '';
  document.getElementById('cir-photo-note').textContent = 'Passport-style, plain background';
}

function resizeCIRPhoto(file, cb) {
  const reader = new FileReader();
  reader.onload = e => {
    const img = new Image();
    img.onload = () => {
      const scale = Math.min(480/img.width, 480/img.height, 1);
      const c = document.createElement('canvas');
      c.width = Math.round(img.width*scale); c.height = Math.round(img.height*scale);
      c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
      cb(c.toDataURL('image/jpeg', 0.82));
    };
    img.src = e.target.result;
  };
  reader.readAsDataURL(file);
}

async function submitCIRResponse(cirId) {
  const r = Storage.getCardInfoRequest(cirId);
  if (!r || r.status !== 'pending') return;

  const fields = r.requiredFields || [];
  const resp   = { note: (document.getElementById('cir-note')?.value || '').trim() };
  let hasChange = false;

  fields.filter(f => f !== 'photo').forEach(f => {
    const el = document.getElementById('cir-field-' + f);
    if (el && el.value.trim() && el.value.trim() !== String(student[f]||'')) {
      resp[f] = el.value.trim();
      hasChange = true;
    } else if (el) {
      resp[f] = el.value.trim() || (student[f] || '');
    }
  });
  if (fields.includes('photo') && newPhoto) {
    resp.photo = newPhoto;
    hasChange = true;
  }

  if (!hasChange && !resp.note) {
    const ok = await Confirm.show({ title:'Submit Without Changes?', message:'You have not changed any fields. Submit anyway to confirm all current information is correct?', confirmText:'Yes, Confirm', type:'info' });
    if (!ok) return;
  }

  r.studentResponse = resp;
  r.status = 'submitted';
  r.respondedAt = new Date().toISOString();
  Storage.updateCardInfoRequest(r);

  /* Notify admin */
  const adminUsers = Storage.getAdminUsers();
  const sentBy = r.sentBy ? Storage.getAdminUsers().find(a => a.id === r.sentBy) : null;
  Storage.addNotification({
    id: 'N' + Date.now(),
    title: `Student Responded: ${r.refNo}`,
    message: `${student.fullName} (${student.regNo}) has submitted their info for review. Please approve and generate the card.`,
    category: 'request-update',
    targetType: 'all',
    targetId: null,
    sentAt: new Date().toISOString(),
    readBy: [],
    sentBy: 'system',
  });

  /* Mailer confirmation to student */
  Mailer.email({
    student,
    subject: `Submission Received â€“ ${r.refNo}`,
    greeting: `Hello ${student.firstName},`,
    lines: [
      'Thank you! Your information has been submitted and is pending review by the administration.',
      `Reference: ${r.refNo}`,
      'You will receive a notification once your information is approved and your card is being prepared.',
    ],
    relatedTo: cirId,
  });

  Toast.success('Submitted!', 'The administration has been notified and will review shortly.');
  setTimeout(() => location.reload(), 1000);
}

function renderHistory() {
  const all = Storage.getCardInfoRequestsForStudent(student.id);
  const el  = document.getElementById('cir-history');
  if (!all.length) {
    el.innerHTML = '<p class="text-muted mb-0" style="font-size:var(--font-size-xs)">No info requests received yet.</p>';
    return;
  }
  const statusColors = { pending:'badge-pending', submitted:'badge-review', approved:'badge-approved', rejected:'badge-rejected', 'card-generated':'badge-completed' };
  const statusLabels = { pending:'Pending Your Response', submitted:'Submitted â€“ Under Review', approved:'Approved', rejected:'Rejected', 'card-generated':'Card Generated' };
  el.innerHTML = `
    <div class="table-responsive">
      <table class="rp-table">
        <thead><tr><th>Ref</th><th>Type</th><th>Message</th><th>Sent</th><th>Responded</th><th>Status</th></tr></thead>
        <tbody>
          ${all.map(r => `<tr>
            <td class="fw-600">${escHtml(r.refNo)}</td>
            <td>${r.type==='replacement'?'Replacement':'New Card'}</td>
            <td style="font-size:var(--font-size-xxs);max-width:160px"><div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${escHtml((r.message||'').slice(0,55))}â€¦</div></td>
            <td style="font-size:var(--font-size-xxs)">${formatDate(r.sentAt)}</td>
            <td style="font-size:var(--font-size-xxs)">${r.respondedAt ? formatDate(r.respondedAt) : 'â€”'}</td>
            <td><span class="badge-status ${statusColors[r.status]||'badge-inactive'}">${statusLabels[r.status]||r.status}</span></td>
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
