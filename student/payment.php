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
StudentLayout.init('payment');
let fees = {};
const METHODS = {'MTN MoMo':'mtn-momo', 'Airtel Money':'airtel-money', 'Bank Transfer':'bank-transfer'};
document.addEventListener('DOMContentLoaded', async () => {
  if (!await Auth.requireStudent()) return;
  await run(async () => {
    (await API.fees()).data.fees.forEach(f => fees[f.code] = f.amount);
    $id('fee-new').textContent = fees['new-card'].toLocaleString() + ' RWF';
    $id('fee-repl').textContent = fees['replacement'].toLocaleString() + ' RWF';
    $id('pay-type').addEventListener('change', updateAmount);
    await refresh();
  });
});
function updateAmount() { $id('pay-amount').value = (fees[$id('pay-type').value] || 0).toLocaleString() + ' RWF'; }
async function refresh() {
  const c = (await API.me.card()).data, pays = (await API.me.payments()).data;
  const pending = pays.find(p => p.status === 'pending');
  const [cls, icon, title, text, color] = c.hasValidPayment
    ? ['paid', 'bi-check-circle-fill', 'Card fee paid', 'Your card services are unlocked. This payment covers one card.', 'green']
    : pending ? ['unpaid', 'bi-hourglass-split', 'Waiting for confirmation', 'Your bank payment ' + pending.refNo + ' must be confirmed by the administration.', 'orange']
    : ['unpaid', 'bi-x-circle-fill', c.card ? 'Replacement payment required' : 'Card fee not paid', 'Pay the fee to request and download your card.', 'red'];
  $id('pay-state-icon').className = 'pay-state-icon ' + cls;
  $id('pay-state-icon').innerHTML = `<i class="bi ${icon}"></i>`;
  $id('pay-state-title').textContent = title; $id('pay-state-text').textContent = text;
  $id('pay-status-card').style.borderLeft = `4px solid var(--rp-${color})`;
  $id('pay-form-card').style.display = c.hasValidPayment || pending ? 'none' : '';
  $id('pay-type').value = c.card ? 'replacement' : 'new-card'; updateAmount();
  $id('pay-history').innerHTML = pays.length ? `<div class="table-responsive"><table class="rp-table"><thead><tr><th>Ref</th><th>Type</th><th>Amount</th><th>Method</th><th>Date</th><th>Status</th></tr></thead><tbody>${pays.map(p =>
    `<tr><td>${escHtml(p.refNo)}</td><td>${escHtml(p.typeLabel)}</td><td>${p.amount.toLocaleString()} RWF</td><td>${escHtml(p.methodLabel)}</td><td>${p.paidAt ? formatDate(p.paidAt) : '—'}</td><td>${statusBadge(p.status)}</td></tr>`).join('')}</tbody></table></div>`
    : '<p class="text-muted small mb-0">No payments recorded yet.</p>';
}
async function makePayment() {
  const method = METHODS[document.querySelector('input[name="pay-method"]:checked')?.value] || 'mtn-momo';
  await run(async () => {
    const p = (await API.me.pay({type: $id('pay-type').value, method, channelRef: $id('pay-ref-input').value.trim() || null})).data;
    Toast.success('Payment recorded', 'Ref: ' + p.refNo);
    $id('pay-ref-input').value = '';
    await refresh();
  });
}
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
