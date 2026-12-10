<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration – RP Huye SmartCard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/variables.css">
  <link rel="stylesheet" href="css/style.css">
  <style>
    body { background: var(--rp-blue-dark); min-height: 100vh; }
    .reg-card { max-width: 680px; margin: 2rem auto; background: #fff; border-radius: 1rem; box-shadow: 0 10px 40px rgba(0,0,0,0.3); }
    .reg-header { background: linear-gradient(135deg,#0d2137,#1565C0); padding: 2rem; border-radius: 1rem 1rem 0 0; color: #fff; text-align: center; }
    .reg-body { padding: 2rem; }
    .step { display: none; } .step.active { display: block; }
    .success-box { text-align: center; padding: 2rem; }
    .success-icon { font-size: 4rem; color: var(--rp-green); }
  </style>
</head>
<body>
<div class="reg-card">
  <div class="reg-header">
    <h4 class="mb-1"><i class="bi bi-person-plus-fill me-2"></i>New Student Registration</h4>
    <p class="mb-0" style="font-size:0.85rem;opacity:0.85">Rwanda Polytechnic – Huye College</p>
  </div>
  <div class="reg-body">

    <!-- Step 1: Personal Info -->
    <div class="step active" id="step1">
      <h5 class="fw-700 mb-3">Step 1: Personal Information</h5>
      <div class="row g-3">
        <div class="col-md-4"><label class="form-label">First Name <span class="text-danger">*</span></label><input type="text" class="form-control" id="r-firstName" placeholder="e.g. Kevin"></div>
        <div class="col-md-4"><label class="form-label">Middle Name</label><input type="text" class="form-control" id="r-middleName"></div>
        <div class="col-md-4"><label class="form-label">Last Name <span class="text-danger">*</span></label><input type="text" class="form-control" id="r-lastName" placeholder="e.g. ISHIMWE"></div>
        <div class="col-md-6"><label class="form-label">Gender <span class="text-danger">*</span></label>
          <select class="form-select" id="r-gender"><option value="">Select…</option><option>Male</option><option>Female</option><option>Other</option></select></div>
        <div class="col-md-6"><label class="form-label">Date of Birth <span class="text-danger">*</span></label><input type="date" class="form-control" id="r-dob"></div>
        <div class="col-md-6"><label class="form-label">Email <span class="text-danger">*</span></label><input type="email" class="form-control" id="r-email" placeholder="yourname@rp.ac.rw"></div>
        <div class="col-md-6"><label class="form-label">Phone <span class="text-danger">*</span></label><input type="tel" class="form-control" id="r-phone" placeholder="+250788000000"></div>
        <div class="col-12"><label class="form-label">Address</label><input type="text" class="form-control" id="r-address" placeholder="District, Province"></div>
        <div class="col-md-6"><label class="form-label">Emergency Contact Name</label><input type="text" class="form-control" id="r-emergencyName"></div>
        <div class="col-md-6"><label class="form-label">Emergency Contact Phone</label><input type="tel" class="form-control" id="r-emergencyPhone" placeholder="+250788000000"></div>
      </div>
      <div class="d-flex justify-content-between mt-4">
        <a href="index.php" class="btn btn-light border"><i class="bi bi-arrow-left me-1"></i>Back to Login</a>
        <button class="btn text-white" style="background:var(--rp-blue)" onclick="goStep2()"><i class="bi bi-arrow-right me-1"></i>Next: Academic Info</button>
      </div>
    </div>

    <!-- Step 2: Academic Info -->
    <div class="step" id="step2">
      <h5 class="fw-700 mb-3">Step 2: Academic Information</h5>
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Registration Number <span class="text-danger">*</span></label><input type="text" class="form-control" id="r-regNo" placeholder="e.g. 25RP10198" style="text-transform:uppercase"></div>
        <div class="col-md-6"><label class="form-label">Department <span class="text-danger">*</span></label><select class="form-select" id="r-dept"><option value="">Loading…</option></select></div>
        <div class="col-md-6"><label class="form-label">Programme <span class="text-danger">*</span></label><select class="form-select" id="r-prog"><option value="">Select department first</option></select></div>
        <div class="col-md-6"><label class="form-label">Academic Level <span class="text-danger">*</span></label><select class="form-select" id="r-level"><option value="">Loading…</option></select></div>
        <div class="col-md-6"><label class="form-label">Academic Year <span class="text-danger">*</span></label><select class="form-select" id="r-year"><option value="">Loading…</option></select></div>
        <div class="col-md-6"><label class="form-label">Semester <span class="text-danger">*</span></label><select class="form-select" id="r-semester"><option value="">Loading…</option></select></div>
        <div class="col-md-6"><label class="form-label">Intake</label><select class="form-select" id="r-intake"><option value="">Select…</option></select></div>
        <div class="col-md-6"><label class="form-label">Admission Date <span class="text-danger">*</span></label><input type="date" class="form-control" id="r-admissionDate"></div>
        <div class="col-md-6"><label class="form-label">Sponsorship <span class="text-danger">*</span></label>
          <select class="form-select" id="r-sponsorship"><option value="Government">Government</option><option value="Private">Private</option><option value="Scholarship">Scholarship</option></select></div>
        <div class="col-12">
          <label class="form-label">Profile Photo (optional — for ID card)</label>
          <input type="file" class="form-control" id="r-photo" accept="image/jpeg,image/png,image/webp">
          <div class="form-text">Your photo will be reviewed by administration before appearing on your ID card.</div>
        </div>
      </div>
      <div class="d-flex justify-content-between mt-4">
        <button class="btn btn-light border" onclick="document.getElementById('step1').classList.add('active');document.getElementById('step2').classList.remove('active')"><i class="bi bi-arrow-left me-1"></i>Back</button>
        <button class="btn text-white" style="background:var(--rp-blue)" onclick="submitRegistration()" id="reg-submit-btn"><i class="bi bi-send me-1"></i>Submit Registration</button>
      </div>
    </div>

    <!-- Success -->
    <div class="step" id="step-success">
      <div class="success-box">
        <div class="success-icon mb-3"><i class="bi bi-check-circle-fill"></i></div>
        <h4 class="fw-700 text-success">Registration Submitted!</h4>
        <p class="text-muted" id="success-msg">Your registration has been submitted for admin approval.</p>
        <div class="alert alert-info text-start mt-3" style="font-size:0.85rem">
          <i class="bi bi-info-circle-fill me-2"></i>
          <strong>What happens next?</strong><br>
          1. Administration will review your registration<br>
          2. Once approved, you can log in with your registration number<br>
          3. Your default password is: <strong id="default-pwd-display">Student@123</strong><br>
          4. Change your password after first login
        </div>
        <a href="index.php" class="btn text-white mt-3" style="background:var(--rp-blue)"><i class="bi bi-box-arrow-in-right me-1"></i>Go to Login</a>
      </div>
    </div>

  </div>
</div>
<div class="toast-container"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/config.js"></script>
<script src="js/api.js"></script>
<script src="js/app.js"></script>
<script>
// Load dropdowns on page load (no auth needed for public lookups)
(async function() {
  try {
    const [aR, dR] = await Promise.all([API.academics(), API.departments()]);
    const a = aR.data || {}, depts = dR.data || [];
    const deptSel = document.getElementById('r-dept');
    deptSel.innerHTML = '<option value="">Select department…</option>';
    depts.forEach(d => deptSel.add(new Option(d.code + ' – ' + d.name, d.id)));
    const levelSel = document.getElementById('r-level');
    levelSel.innerHTML = '<option value="">Select level…</option>';
    (a.levels||[]).forEach(l => levelSel.add(new Option(l.name, l.id)));
    const yearSel = document.getElementById('r-year');
    yearSel.innerHTML = '<option value="">Select year…</option>';
    (a.years||[]).forEach(y => { const o = new Option(y.label, y.id); if(y.current) o.selected=true; yearSel.add(o); });
    const semSel = document.getElementById('r-semester');
    semSel.innerHTML = '<option value="">Select semester…</option>';
    (a.semesters||[]).forEach(s => semSel.add(new Option(s.name, s.id)));
    const intakeSel = document.getElementById('r-intake');
    intakeSel.innerHTML = '<option value="">Select intake…</option>';
    (a.intakes||[]).forEach(i => intakeSel.add(new Option(String(i), String(i))));
  } catch(e) {}
})();

document.getElementById('r-dept').addEventListener('change', async function() {
  const deptId = this.value;
  const progSel = document.getElementById('r-prog');
  progSel.innerHTML = '<option value="">Loading…</option>';
  if (!deptId) { progSel.innerHTML = '<option value="">Select department first</option>'; return; }
  try {
    const r = await API.programmes('departmentId='+deptId);
    progSel.innerHTML = '<option value="">Select programme…</option>';
    (r.data||[]).forEach(p => progSel.add(new Option(p.code+' – '+p.name, p.id)));
  } catch(e) { progSel.innerHTML = '<option value="">Error loading</option>'; }
});

function goStep2() {
  const firstName = document.getElementById('r-firstName').value.trim();
  const lastName  = document.getElementById('r-lastName').value.trim();
  const gender    = document.getElementById('r-gender').value;
  const dob       = document.getElementById('r-dob').value;
  const email     = document.getElementById('r-email').value.trim();
  const phone     = document.getElementById('r-phone').value.trim();
  if (!firstName||!lastName||!gender||!dob||!email||!phone) {
    alert('Please fill in all required fields (marked with *).');
    return;
  }
  document.getElementById('step1').classList.remove('active');
  document.getElementById('step2').classList.add('active');
}

async function submitRegistration() {
  const regNo = document.getElementById('r-regNo').value.trim().toUpperCase();
  const deptId = document.getElementById('r-dept').value;
  const progId = document.getElementById('r-prog').value;
  const levelId = document.getElementById('r-level').value;
  const yearId  = document.getElementById('r-year').value;
  const semId   = document.getElementById('r-semester').value;
  const admDate = document.getElementById('r-admissionDate').value;
  if (!regNo||!deptId||!progId||!levelId||!yearId||!semId||!admDate) {
    alert('Please fill in all required fields marked with *.');
    return;
  }
  if (!/^\d{2}RP\d{5}$/.test(regNo)) {
    alert('Registration number format must be like 25RP10198 (2 digits + RP + 5 digits)');
    return;
  }

  const btn = document.getElementById('reg-submit-btn');
  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Submitting…';

  const fd = new FormData();
  fd.append('regNo',          regNo);
  fd.append('firstName',      document.getElementById('r-firstName').value.trim());
  fd.append('middleName',     document.getElementById('r-middleName').value.trim());
  fd.append('lastName',       document.getElementById('r-lastName').value.trim().toUpperCase());
  fd.append('gender',         document.getElementById('r-gender').value);
  fd.append('dob',            document.getElementById('r-dob').value);
  fd.append('email',          document.getElementById('r-email').value.trim().toLowerCase());
  fd.append('phone',          document.getElementById('r-phone').value.trim());
  fd.append('address',        document.getElementById('r-address').value.trim());
  fd.append('emergencyName',  document.getElementById('r-emergencyName').value.trim());
  fd.append('emergencyPhone', document.getElementById('r-emergencyPhone').value.trim());
  fd.append('departmentId',   deptId);
  fd.append('programmeId',    progId);
  fd.append('levelId',        levelId);
  fd.append('academicYearId', yearId);
  fd.append('semesterId',     semId);
  fd.append('admissionDate',  admDate);
  fd.append('sponsorship',    document.getElementById('r-sponsorship').value);
  fd.append('nationality',    'Rwandan');
  fd.append('status',         'Inactive'); // Needs admin approval
  fd.append('createLogin',    '1');
  const photoInput = document.getElementById('r-photo');
  if (photoInput.files && photoInput.files[0]) fd.append('photo', photoInput.files[0]);

  try {
    const r = await API.upload('/students', fd);
    const s = r.data?.student;
    document.getElementById('step2').classList.remove('active');
    document.getElementById('step-success').classList.add('active');
    document.getElementById('success-msg').textContent =
      `Your registration (${regNo}) has been submitted. Administration will review and activate your account.`;
  } catch(e) {
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-send me-1"></i>Submit Registration';
    alert('Registration failed: ' + e.message);
  }
}
</script>
</body>
</html>
