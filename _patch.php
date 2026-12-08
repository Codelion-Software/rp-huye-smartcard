<?php
function patch(string $path, array $replacements): void {
    $content = file_get_contents($path);
    // Normalize to LF
    $content = str_replace("\r\n", "\n", $content);
    $content = str_replace("\r", "\n", $content);
    foreach ($replacements as [$old, $new]) {
        $old = str_replace("\r\n", "\n", str_replace("\r", "\n", $old));
        if (strpos($content, $old) !== false) {
            $content = str_replace($old, $new, $content);
            echo "  patched: " . substr($old, 0, 60) . "\n";
        } else {
            echo "  NOT FOUND: " . substr($old, 0, 80) . "\n";
        }
    }
    file_put_contents($path, $content);
}

$INDEX = __DIR__ . '/index.html';

patch($INDEX, [
    // 1. Add api.js, remove pi.js
    [
        "<script src=\"js/config.js\"></script>\n<script src=\"js/pi.js\"></script>\n",
        "<script src=\"js/config.js\"></script>\n<script src=\"js/api.js\"></script>\n",
    ],
    // 2. Replace localStorage session check with API /auth/me check
    [
        '  // If already logged in, redirect (only after page loads to avoid loop)
  (function() {
    try {
      const raw = localStorage.getItem(\'rp_current_user\');
      if (!raw) return;
      const user = JSON.parse(raw);
      // Only redirect if the session was set within the last 8 hours to avoid stale loops
      const loginAt = new Date(user.loginAt || 0).getTime();
      if (user && (Date.now() - loginAt) < 8 * 3600 * 1000) {
        window.location.href = user.type === \'admin\' ? \'admin/dashboard.html\' : \'student/dashboard.html\';
      }
    } catch(e) {
      localStorage.removeItem(\'rp_current_user\');
    }
  })();',
        '  // Check session via API
  (async function() {
    try {
      const r = await API.auth.me();
      if (r && r.data) {
        API.setCsrf(r.data.csrfToken);
        window.location.href = r.data.isAdmin ? \'admin/dashboard.html\' : \'student/dashboard.html\';
      }
    } catch { /* not logged in */ }
  })();',
    ],
    // 3. Replace doAdminLogin
    [
        '  function doAdminLogin() {
    clearAlerts();
    const email = document.getElementById(\'admin-email\').value.trim();
    const pwd   = document.getElementById(\'admin-password\').value;
    if (!email || !pwd) { showAlert(\'admin\',\'Please enter your email and password.\'); return; }
    setLoading(\'btn-admin-login\', true);
    setTimeout(() => {
      const result = Auth.adminLogin(email, pwd);
      setLoading(\'btn-admin-login\', false);
      if (result.success) {
        window.location.href = \'admin/dashboard.html\';
      } else {
        showAlert(\'admin\', result.message);
        document.getElementById(\'admin-password\').value = \'\';
      }
    }, 900);
  }',
        '  async function doAdminLogin() {
    clearAlerts();
    const email = document.getElementById(\'admin-email\').value.trim();
    const pwd   = document.getElementById(\'admin-password\').value;
    if (!email || !pwd) { showAlert(\'admin\',\'Please enter your email and password.\'); return; }
    setLoading(\'btn-admin-login\', true);
    const result = await Auth.adminLogin(email, pwd);
    setLoading(\'btn-admin-login\', false);
    if (result.success) {
      window.location.href = \'admin/dashboard.html\';
    } else {
      showAlert(\'admin\', result.message);
      document.getElementById(\'admin-password\').value = \'\';
    }
  }',
    ],
    // 4. Replace doStudentLogin
    [
        '  function doStudentLogin() {
    clearAlerts();
    const reg = document.getElementById(\'student-reg\').value.trim().toUpperCase();
    const pwd = document.getElementById(\'student-password\').value;
    if (!reg || !pwd) { showAlert(\'student\',\'Please enter your registration number and password.\'); return; }
    setLoading(\'btn-student-login\', true);
    setTimeout(() => {
      const result = Auth.studentLogin(reg, pwd);
      setLoading(\'btn-student-login\', false);
      if (result.success) {
        window.location.href = \'student/dashboard.html\';
      } else {
        showAlert(\'student\', result.message);
        document.getElementById(\'student-password\').value = \'\';
      }
    }, 900);
  }',
        '  async function doStudentLogin() {
    clearAlerts();
    const reg = document.getElementById(\'student-reg\').value.trim().toUpperCase();
    const pwd = document.getElementById(\'student-password\').value;
    if (!reg || !pwd) { showAlert(\'student\',\'Please enter your registration number and password.\'); return; }
    setLoading(\'btn-student-login\', true);
    const result = await Auth.studentLogin(reg, pwd);
    setLoading(\'btn-student-login\', false);
    if (result.success) {
      window.location.href = \'student/dashboard.html\';
    } else {
      showAlert(\'student\', result.message);
      document.getElementById(\'student-password\').value = \'\';
    }
  }',
    ],
    // 5. Replace simulateReset
    [
        '  function simulateReset() {
    bootstrap.Modal.getInstance(document.getElementById(\'forgotModal\'))?.hide();
    setTimeout(() => {
      alert(\'Demo: Password reset link simulated. Check the demo credentials on the login screen.\\n\\nIn production, this would send a real reset email via PHP backend.\');
    }, 300);
  }',
        '  async function simulateReset() {
    const val = document.querySelector(\'#forgotModal .form-control\')?.value?.trim();
    bootstrap.Modal.getInstance(document.getElementById(\'forgotModal\'))?.hide();
    if (val) { try { await API.auth.forgotPassword(val); } catch {} }
    setTimeout(() => alert(\'If the account exists, a reset link has been sent to the registered email.\'), 300);
  }',
    ],
]);

echo "index.html patched.\n";
