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
StudentLayout.init('card-requests');
const typeLabels = {'first-time':'First Card','lost':'Lost Card','damaged':'Damaged','correction':'Correction','expired':'Expired'};
let mine = [];
document.addEventListener('DOMContentLoaded', async () => {
  if (!await Auth.requireStudent()) return;
  await run(async () => {
    if (!(await API.me.card()).data.hasValidPayment) {
      $id('requests-list').insertAdjacentHTML('beforebegin', '<div class="alert alert-warning small">You must pay the card fee before a new request can be sent. <a href="payment.php" class="fw-700">Pay now →</a></div>');
    }
    await renderRequests();
  });
});
async function renderRequests() {
  mine = (await API.me.cardRequests()).data;
  $id('requests-list').innerHTML = mine.length ? mine.map(r => `<div class="sp-card mb-3 p-3">
    <div class="d-flex justify-content-between"><strong>${escHtml(r.refNo)} · ${escHtml(typeLabels[r.type] || r.type)}</strong>${statusBadge(r.status)}</div>
    ${detail('Reason', r.reason)}${detail('Submitted', formatDateTime(r.submittedAt))}${r.adminResponse ? detail('Admin response', r.adminResponse) : ''}
    <button class="btn btn-sm btn-light border mt-2" onclick="viewDetail(${r.id})">Details</button></div>`).join('')
    : '<div class="sp-card p-4 text-center">You have not submitted any card requests yet.</div>';
}
async function submitRequest() {
  const type = $id('req-type').value, reason = $id('req-reason').value.trim();
  if (!type || !reason) { Toast.warning('Request type and reason are required.'); return; }
  await run(async () => {
    const r = await API.post('/me/card-requests', {type, reason, description: $id('req-desc').value.trim()});
    modal('newRequestModal').hide();
    $id('req-type').value = $id('req-reason').value = $id('req-desc').value = '';
    Toast.success('Request submitted!', 'Reference: ' + r.data.refNo);
    await renderRequests();
  });
}
function viewDetail(id) {
  const r = mine.find(x => x.id === id);
  $id('req-detail-body').innerHTML = `<div class="mb-2"><strong>${escHtml(r.refNo)}</strong> ${statusBadge(r.status)}</div>${detail('Type', typeLabels[r.type] || r.type)}${detail('Reason', r.reason)}${detail('Description', r.description)}${detail('Submitted', formatDateTime(r.submittedAt))}${detail('Admin response', r.adminResponse)}`;
  modal('reqDetailModal').show();
}
</script>
</body>
</html>
