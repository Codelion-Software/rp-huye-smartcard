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
  <title>Card Payment â€“ RP Huye Student Portal</title>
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
        <h4><i class="bi bi-credit-card-fill me-2 text-rp-blue"></i>Student ID Card Payment</h4>
        <p class="sp-subtitle">Pay your card fee to unlock card requests, downloads and printing</p>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-lg-7">
        <!-- Payment status -->
        <div class="sp-card p-3 mb-3" id="pay-status-card">
          <div class="d-flex align-items-center gap-3">
            <div class="pay-state-icon" id="pay-state-icon"><i class="bi bi-hourglass-split"></i></div>
            <div class="flex-grow-1">
              <div class="fw-700" id="pay-state-title">Checking payment statusâ€¦</div>
              <div class="text-muted" style="font-size: var(--font-size-xs)" id="pay-state-text">Please wait.</div>
            </div>
          </div>
        </div>

        <!-- Fee breakdown -->
        <div class="form-card mb-3">
          <div class="form-card-title"><i class="bi bi-receipt"></i>Card Fees</div>
          <div class="detail-row"><div class="detail-label">New ID Card</div><div class="detail-value fw-700" id="fee-new">â€”</div></div>
          <div class="detail-row"><div class="detail-label">Replacement (lost / damaged / expired)</div><div class="detail-value fw-700" id="fee-repl">â€”</div></div>
          <div class="alert alert-info d-flex gap-2 mt-2 mb-0" style="font-size: var(--font-size-xs)">
            <i class="bi bi-info-circle-fill flex-shrink-0 mt-1"></i>
            <div>Each payment covers one card issuance. A replacement card requires a new payment.</div>
          </div>
        </div>

        <!-- Payment form -->
        <div class="form-card" id="pay-form-card">
          <div class="form-card-title"><i class="bi bi-wallet2"></i>Make a Payment</div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Payment Type</label>
              <select class="form-select" id="pay-type">
                <option value="new-card">New ID Card</option>
                <option value="replacement">Replacement Card</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Amount (RWF)</label>
              <input type="text" class="form-control" id="pay-amount" readonly>
            </div>
            <div class="col-12">
              <label class="form-label">Payment Method <span class="text-danger">*</span></label>
              <div class="row g-2">
                <div class="col-md-4"><label class="pay-method"><input type="radio" name="pay-method" value="MTN MoMo" checked><i class="bi bi-phone"></i>MTN MoMo</label></div>
                <div class="col-md-4"><label class="pay-method"><input type="radio" name="pay-method" value="Airtel Money"><i class="bi bi-phone-fill"></i>Airtel Money</label></div>
                <div class="col-md-4"><label class="pay-method"><input type="radio" name="pay-method" value="Bank Transfer"><i class="bi bi-bank"></i>Bank</label></div>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label">Phone / Reference (demo)</label>
              <input type="text" class="form-control" id="pay-ref-input" placeholder="+2507â€¦ or bank slip no.">
            </div>
          </div>
          <div class="d-flex gap-2 justify-content-end mt-3">
            <button class="btn btn-sm text-white" style="background:var(--rp-green)" onclick="makePayment()">
              <i class="bi bi-check-circle me-1"></i>Pay Now
            </button>
          </div>
          <div class="text-muted mt-2" style="font-size: var(--font-size-xxs)">
            <i class="bi bi-shield-check me-1"></i>Simulated payment for the demo â€” no real money is charged.
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="form-card">
          <div class="form-card-title"><i class="bi bi-clock-history me-1"></i>My Payment History</div>
          <div id="pay-history"></div>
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
<script src="../js/mailer.js"></script><script src="../js/rp-logo-assets.js"></script><script src="../js/student-layout.js"></script>
<script>
// Student page – loaded via API (see DOMContentLoaded guard)
let student = null;

StudentLayout.init('payment');

document.addEventListener('DOMContentLoaded', () => {
  if (!student) { Auth.logout(); return; }
  document.getElementById('fee-new').textContent  = (window.CARD_FEES ? CARD_FEES['new-card'] : 2000).toLocaleString() + ' RWF';
  document.getElementById('fee-repl').textContent = (window.CARD_FEES ? CARD_FEES['replacement'] : 3000).toLocaleString() + ' RWF';
  const typeSel = document.getElementById('pay-type');
  typeSel.addEventListener('change', updateAmount);
  updateAmount();
  refreshStatus();
  renderHistory();
});

function updateAmount() {
  const t = document.getElementById('pay-type').value;
  document.getElementById('pay-amount').value = ((window.CARD_FEES ? CARD_FEES[t] : 2000) || 2000).toLocaleString() + ' RWF';
}

function refreshStatus() {
  const valid = Storage.hasValidPayment(student.id);
  const card  = Storage.getCardByStudent(student.id);
  const icon  = document.getElementById('pay-state-icon');
  const title = document.getElementById('pay-state-title');
  const text  = document.getElementById('pay-state-text');
  const form  = document.getElementById('pay-form-card');

  if (valid) {
    icon.className = 'pay-state-icon paid';
    icon.innerHTML = '<i class="bi bi-check-circle-fill"></i>';
    title.textContent = 'Card fee paid';
    text.textContent = 'Your card services (request, download, print) are unlocked. This payment covers one card issuance.';
    document.getElementById('pay-status-card').style.borderLeft = '4px solid var(--rp-green)';
    form.style.display = 'none';
  } else if (card) {
    icon.className = 'pay-state-icon unpaid';
    icon.innerHTML = '<i class="bi bi-exclamation-circle-fill"></i>';
    title.textContent = 'Replacement payment required';
    text.textContent = 'You already received your first card. A new payment is required for a replacement (lost / damaged / expired).';
    document.getElementById('pay-status-card').style.borderLeft = '4px solid var(--rp-orange)';
    form.style.display = '';
    document.getElementById('pay-type').value = 'replacement';
    updateAmount();
  } else {
    icon.className = 'pay-state-icon unpaid';
    icon.innerHTML = '<i class="bi bi-x-circle-fill"></i>';
    title.textContent = 'Card fee not paid';
    text.textContent = 'Card requests, downloads and printing are locked until the card fee is paid.';
    document.getElementById('pay-status-card').style.borderLeft = '4px solid var(--rp-red)';
    form.style.display = '';
  }
}

function makePayment() {
  const method = document.querySelector('input[name="pay-method"]:checked')?.value || 'MTN MoMo';
  const type    = document.getElementById('pay-type').value;
  const amount  = (window.CARD_FEES ? CARD_FEES[type] : 2000) || 2000;

  const n = Storage.getPayments().length + 1;
  const payment = {
    id: Storage.newId('PAY'),
    refNo: 'RCP-' + new Date().getFullYear() + '-' + String(10000 + n),
    studentId: student.id, regNo: student.regNo,
    type, amount, method,
    status: 'completed',
    paidAt: new Date().toISOString(),
    usedForCard: null, consumedAt: null,
    channelRef: document.getElementById('pay-ref-input').value.trim(),
  };
  Storage.addPayment(payment);
  Storage.addLog({ id: 'LOG' + Date.now(), adminId: 'SYSTEM', adminName: 'Payment Gateway', action: 'Card Fee Paid', target: `${student.fullName} (${student.regNo}) â€“ ${amount.toLocaleString()} RWF via ${method}`, category: 'payment', createdAt: new Date().toISOString() });

  if (window.Mailer) Mailer.paymentReceived(student, payment);

  Toast.success('Payment successful!', `Ref: ${payment.refNo} â€“ ${amount.toLocaleString()} RWF`);
  refreshStatus();
  renderHistory();
  document.getElementById('pay-ref-input').value = '';
}

function renderHistory() {
  const mine = Storage.getPaymentsFor(student.id);
  const el = document.getElementById('pay-history');
  if (!mine.length) {
    el.innerHTML = '<p class="text-muted mb-0" style="font-size: var(--font-size-xs)">No payments recorded yet.</p>';
    return;
  }
  el.innerHTML = `
    <div class="table-responsive">
      <table class="rp-table">
        <thead><tr><th>Ref</th><th>Type</th><th>Amount</th><th>Method</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
          ${mine.map(p => `
          <tr>
            <td class="fw-600">${escHtml(p.refNo)}</td>
            <td>${p.type === 'replacement' ? 'Replacement' : 'New Card'}</td>
            <td class="fw-700" style="color:var(--rp-green)">${p.amount.toLocaleString()} RWF</td>
            <td>${escHtml(p.method)}</td>
            <td>${formatDate(p.paidAt)}</td>
            <td>${p.usedForCard ? '<span class="badge-status badge-completed">Used</span>' : '<span class="badge-status badge-active">Available</span>'}</td>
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
<style>
.pay-state-icon { width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0; }
.pay-state-icon.paid   { background:var(--rp-green-light); color:var(--rp-green); }
.pay-state-icon.unpaid { background:var(--rp-red-light);   color:var(--rp-red); }
.pay-method { display:flex;align-items:center;gap:0.4rem;border:1.5px solid var(--border-light);border-radius:var(--radius-md);padding:0.4rem 0.6rem;cursor:pointer;font-size:var(--font-size-xs);transition:all .15s; }
.pay-method:hover { border-color:var(--rp-blue); }
.pay-method:has(input:checked) { border-color:var(--rp-blue); background:var(--rp-blue-pale); }
.pay-method input { margin:0; }
</style>
</body>
</html>
