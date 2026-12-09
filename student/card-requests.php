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
  <title>Card Requests � RP Huye Student Portal</title>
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
        <h4><i class="bi bi-inbox-fill me-2 text-rp-blue"></i>Card Requests</h4>
        <p class="sp-subtitle">Submit and track your student card requests</p>
      </div>
      <button class="btn text-white btn-sm" style="background:var(--rp-blue)" data-bs-toggle="modal" data-bs-target="#newRequestModal">
        <i class="bi bi-plus-circle me-1"></i>New Request
      </button>
    </div>

    <div id="requests-list"></div>
  </main>
</div>

<div id="sp-footer"></div>

<!-- New Request Modal -->
<div class="modal fade" id="newRequestModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-inbox-fill me-2 text-rp-blue"></i>New Card Request</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Request Type <span class="text-danger">*</span></label>
          <select class="form-select" id="req-type">
            <option value="">Select type�</option>
            <option value="first-time">First-Time Card</option>
            <option value="lost">Lost Card Replacement</option>
            <option value="damaged">Damaged Card Replacement</option>
            <option value="correction">Incorrect Information Correction</option>
            <option value="expired">Expired Card Replacement</option>
          </select>
        </div>
        <div class="mb-3"><label class="form-label">Reason <span class="text-danger">*</span></label><input type="text" class="form-control" id="req-reason" placeholder="Brief reason for request"></div>
        <div class="mb-3"><label class="form-label">Additional Description</label><textarea class="form-control" id="req-desc" rows="3" placeholder="Provide more details�"></textarea></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button class="btn text-white" style="background:var(--rp-blue)" onclick="submitRequest()"><i class="bi bi-send me-1"></i>Submit Request</button>
      </div>
    </div>
  </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="reqDetailModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Request Details</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body" id="req-detail-body"></div>
      <div class="modal-footer"><button class="btn btn-light" data-bs-dismiss="modal">Close</button></div>
    </div>
  </div>
</div>

<div class="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/config.js"></script>
<script src="../js/api.js"></script>
<script src="../js/storage.js"></script>
<script src="../js/auth.js"></script>
<script src="../js/app.js"></script>
<script src="../js/mailer.js"></script>
<script src="../js/rp-logo-assets.js"></script>
<script src="../js/student-layout.js"></script>
<script>
// Student page – loaded via API (see DOMContentLoaded guard)
let student = null;

StudentLayout.init('card-requests');

document.addEventListener('DOMContentLoaded', () => {
  /* Payment gate banner */
  if (!Storage.hasValidPayment(student?.id)) {
    const btn = document.querySelector('[data-bs-target="#newRequestModal"]');
    if (btn) {
      btn.removeAttribute('data-bs-toggle');
      btn.removeAttribute('data-bs-target');
      btn.addEventListener('click', e => {
        e.preventDefault();
        Toast.warning('Payment required', 'Please pay the card fee before submitting a card request.');
        window.location.href = 'payment.php';
      });
    }
    const payBanner = document.createElement('div');
    payBanner.className = 'alert alert-warning d-flex gap-2 mb-3';
    payBanner.style.fontSize = 'var(--font-size-xs)';
    payBanner.innerHTML = '<i class="bi bi-lock-fill flex-shrink-0 mt-1"></i><div>Card requests are locked until the card fee is paid. <a href="payment.php" class="fw-700">Pay now →</a></div>';
    document.querySelector('.student-main').insertBefore(payBanner, document.querySelector('.student-main').firstElementChild.nextElementSibling);
  }
  renderRequests();
});

const typeLabels = { 'first-time':'First Card','lost':'Lost Card','damaged':'Damaged','correction':'Correction','expired':'Expired' };

function renderRequests() {
  const myReqs = Storage.getRequests().filter(r => r.studentId === student?.id).reverse();
  const list   = document.getElementById('requests-list');

  if (!myReqs.length) {
    list.innerHTML = `
      <div class="sp-card">
        <div class="sp-empty">
          <div class="sp-empty-icon"><i class="bi bi-inbox"></i></div>
          <h5>No Requests Yet</h5>
          <p>You haven't submitted any card requests yet.</p>
          <button class="btn text-white" style="background:var(--rp-blue)" data-bs-toggle="modal" data-bs-target="#newRequestModal">
            <i class="bi bi-plus-circle me-1"></i>Submit First Request
          </button>
        </div>
      </div>`;
    return;
  }

  list.innerHTML = myReqs.map(r => `
    <div class="sp-card mb-3 overflow-hidden">
      <div class="d-flex align-items-center justify-content-between px-3 py-2" style="background:#f8f9fb;border-bottom:1px solid var(--border-light)">
        <div class="d-flex align-items-center gap-2">
          <span class="fw-700 text-rp-blue" style="font-size: 0.8rem">${r.refNo}</span>
          <span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size: 0.62rem">${typeLabels[r.type]||r.type}</span>
        </div>
        ${statusBadge(r.status)}
      </div>
      <div class="p-3">
        <div class="request-tracker mb-3">
          ${['pending','review','approved','processing','completed'].map((step,i) => {
            const doneMap = { completed:5, processing:4, approved:3, review:2, 'under-review':2, pending:1, rejected:0 };
            const cur = doneMap[r.status] || 1;
            const n   = i + 1;
            const cls = n < cur ? 'done' : n === cur ? 'active' : '';
            const lbl = ['Submitted','Under Review','Approved','Processing','Completed'];
            return `<div class="tracker-step ${cls}"><div class="ts-dot"><i class="bi ${n<=cur?'bi-check-lg':'bi-clock'}"></i></div><div class="ts-label">${lbl[i]}</div></div>`;
          }).join('')}
        </div>
        <div class="detail-row" style="font-size: 0.725rem"><div class="detail-label">Reason</div><div class="detail-value">${escHtml(r.reason)}</div></div>
        <div class="detail-row" style="font-size: 0.725rem"><div class="detail-label">Submitted</div><div class="detail-value">${formatTimeAgo(r.submittedAt)}</div></div>
        ${r.adminResponse ? `<div class="detail-row" style="font-size: 0.725rem"><div class="detail-label">Admin Response</div><div class="detail-value fw-600" style="color:var(--rp-teal)">${escHtml(r.adminResponse)}</div></div>` : ''}
        <button class="btn btn-sm btn-light border mt-2" onclick="viewDetail('${r.id}')"><i class="bi bi-eye me-1"></i>Details</button>
      </div>
    </div>`).join('');
}

function submitRequest() {
  if (!student) return;
  const type   = document.getElementById('req-type').value;
  const reason = document.getElementById('req-reason').value.trim();
  if (!type || !reason) { Toast.warning('Request type and reason are required.'); return; }

  const req = {
    id: Storage.newId('REQ'),
    refNo: 'CREQ-'+new Date().getFullYear()+'-'+String(Storage.getRequests().length + 100).slice(-4),
    studentId: student.id, regNo: student.regNo,
    type, reason,
    description: document.getElementById('req-desc').value.trim(),
    status: 'pending', submittedAt: new Date().toISOString(),
    reviewedAt:null, reviewedBy:null, adminResponse:'', supportDoc:null,
  };
  Storage.addRequest(req);
  if (window.Mailer) Mailer.cardRequestReceived(student, req);
  bootstrap.Modal.getInstance(document.getElementById('newRequestModal'))?.hide();
  document.getElementById('req-type').value = '';
  document.getElementById('req-reason').value = '';
  document.getElementById('req-desc').value = '';
  Toast.success('Request submitted!', `Reference: ${req.refNo}`);
  renderRequests();
}

function viewDetail(id) {
  const r = Storage.getRequest(id);
  if (!r) return;
  document.getElementById('req-detail-body').innerHTML = `
    <div class="mb-3"><strong class="text-rp-blue">${r.refNo}</strong> ${statusBadge(r.status)}</div>
    <div class="detail-row"><div class="detail-label">Type</div><div class="detail-value">${typeLabels[r.type]||r.type}</div></div>
    <div class="detail-row"><div class="detail-label">Reason</div><div class="detail-value">${escHtml(r.reason)}</div></div>
    <div class="detail-row"><div class="detail-label">Description</div><div class="detail-value">${escHtml(r.description||'�')}</div></div>
    <div class="detail-row"><div class="detail-label">Submitted</div><div class="detail-value">${formatDateTime(r.submittedAt)}</div></div>
    ${r.reviewedAt ? `<div class="detail-row"><div class="detail-label">Reviewed</div><div class="detail-value">${formatDateTime(r.reviewedAt)}</div></div>` : ''}
    ${r.adminResponse ? `<div class="detail-row"><div class="detail-label">Admin Response</div><div class="detail-value fw-600" style="color:var(--rp-teal)">${escHtml(r.adminResponse)}</div></div>` : ''}`;
  new bootstrap.Modal(document.getElementById('reqDetailModal')).show();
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
