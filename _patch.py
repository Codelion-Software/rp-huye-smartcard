import re

def patch_file(path, replacements):
    with open(path, encoding='utf-8', errors='replace') as f:
        content = f.read()
    for old, new in replacements:
        if old in content:
            content = content.replace(old, new, 1)
            print(f'  patched: {repr(old[:60])}')
        else:
            # Try stripping Windows \r
            old2 = old.replace('\r','')
            norm = content.replace('\r\n','\n').replace('\r','\n')
            if old2 in norm:
                content = norm.replace(old2, new, 1)
                print(f'  patched (norm): {repr(old2[:60])}')
            else:
                print(f'  NOT FOUND: {repr(old[:80])}')
    with open(path, 'w', encoding='utf-8') as f:
        f.write(content)

# ── index.html ──────────────────────────────────────────────
INDEX = r'C:\RP_project\rp-huye-smartcard\index.html'
patch_file(INDEX, [
    # 1. Replace script block to add api.js, remove pi.js (typo for api.js)
    (
        '<script src="js/config.js"></script>\n<script src="js/pi.js"></script>\n',
        '<script src="js/config.js"></script>\n<script src="js/api.js"></script>\n'
    ),
    # 2. Replace the entire inline <script> block (login logic)
    (
        '''<script>
  // If already logged in, redirect (only after page loads to avoid loop)
  (function() {
    try {
      const raw = localStorage.getItem('rp_current_user');
      if (!raw) return;
      const user = JSON.parse(raw);
      // Only redirect if the session was set within the last 8 hours to avoid stale loops
      const loginAt = new Date(user.loginAt || 0).getTime();
      if (user && (Date.now() - loginAt) < 8 * 3600 * 1000) {
        window.location.href = user.type === 'admin' ? 'admin/dashboard.html' : 'student/dashboard.html';
      }
    } catch(e) {
      localStorage.removeItem('rp_current_user');
    }
  })();''',
        '''<script>
  // Check if already logged in via API session
  (async function() {
    try {
      const r = await API.auth.me();
      if (r && r.data) {
        const u = r.data;
        API.setCsrf(u.csrfToken);
        window.location.href = u.isAdmin ? 'admin/dashboard.html' : 'student/dashboard.html';
      }
    } catch { /* not logged in – stay on login page */ }
  })();'''
    ),
    # 3. Replace doAdminLogin
    (
        '''  function doAdminLogin() {
    clearAlerts();
    const email = document.getElementById('admin-email').value.trim();
    const pwd   = document.getElementById('admin-password').value;
    if (!email || !pwd) { showAlert('admin','Please enter your email and password.'); return; }
    setLoading('btn-admin-login', true);
    setTimeout(() => {
      const result = Auth.adminLogin(email, pwd);
      setLoading('btn-admin-login', false);
      if (result.success) {
        window.location.href = 'admin/dashboard.html';
      } else {
        showAlert('admin', result.message);
        document.getElementById('admin-password').value = '';
      }
    }, 900);
  }''',
        '''  async function doAdminLogin() {
    clearAlerts();
    const email = document.getElementById('admin-email').value.trim();
    const pwd   = document.getElementById('admin-password').value;
    if (!email || !pwd) { showAlert('admin','Please enter your email and password.'); return; }
    setLoading('btn-admin-login', true);
    const result = await Auth.adminLogin(email, pwd);
    setLoading('btn-admin-login', false);
    if (result.success) {
      window.location.href = 'admin/dashboard.html';
    } else {
      showAlert('admin', result.message);
      document.getElementById('admin-password').value = '';
    }
  }'''
    ),
    # 4. Replace doStudentLogin
    (
        '''  function doStudentLogin() {
    clearAlerts();
    const reg = document.getElementById('student-reg').value.trim().toUpperCase();
    const pwd = document.getElementById('student-password').value;
    if (!reg || !pwd) { showAlert('student','Please enter your registration number and password.'); return; }
    setLoading('btn-student-login', true);
    setTimeout(() => {
      const result = Auth.studentLogin(reg, pwd);
      setLoading('btn-student-login', false);
      if (result.success) {
        window.location.href = 'student/dashboard.html';
      } else {
        showAlert('student', result.message);
        document.getElementById('student-password').value = '';
      }
    }, 900);
  }''',
        '''  async function doStudentLogin() {
    clearAlerts();
    const reg = document.getElementById('student-reg').value.trim().toUpperCase();
    const pwd = document.getElementById('student-password').value;
    if (!reg || !pwd) { showAlert('student','Please enter your registration number and password.'); return; }
    setLoading('btn-student-login', true);
    const result = await Auth.studentLogin(reg, pwd);
    setLoading('btn-student-login', false);
    if (result.success) {
      window.location.href = 'student/dashboard.html';
    } else {
      showAlert('student', result.message);
      document.getElementById('student-password').value = '';
    }
  }'''
    ),
    # 5. Replace simulateReset with real API call
    (
        '''  function simulateReset() {
    bootstrap.Modal.getInstance(document.getElementById('forgotModal'))?.hide();
    setTimeout(() => {
      alert('Demo: Password reset link simulated. Check the demo credentials on the login screen.\\n\\nIn production, this would send a real reset email via PHP backend.');
    }, 300);
  }''',
        '''  async function simulateReset() {
    const val = document.querySelector('#forgotModal .form-control')?.value?.trim();
    if (!val) return;
    bootstrap.Modal.getInstance(document.getElementById('forgotModal'))?.hide();
    try {
      await API.auth.forgotPassword(val);
    } catch { /* always show generic message */ }
    setTimeout(() => alert('If the account exists, a password reset link has been sent to the registered email address.'), 300);
  }'''
    ),
    # 6. Enter key: await async functions
    (
        '''    if (e.key !== 'Enter') return;
    if (document.getElementById('pane-admin').classList.contains('active')) doAdminLogin();
    else doStudentLogin();''',
        '''    if (e.key !== 'Enter') return;
    if (document.getElementById('pane-admin').classList.contains('active')) await doAdminLogin();
    else await doStudentLogin();'''
    ),
])

print('index.html patched.')
