/* ============================================================
   RP HUYE SMARTCARD – API Client
   Wraps fetch: credentials, CSRF, error handling, 401 redirect.
   ============================================================ */
'use strict';

class ApiError extends Error {
  constructor(message, status, errors = {}) {
    super(message);
    this.name = 'ApiError';
    this.status = status;
    this.errors = errors;
  }
}

/* ── CSRF token cache (refreshed on login/me) ── */
const _csrf = { token: '' };

const _baseReq = async (method, path, data = null, isMultipart = false) => {
  const url = API_BASE + path;
  const headers = {};

  if (!isMultipart && data !== null) headers['Content-Type'] = 'application/json';
  if (['POST','PUT','PATCH','DELETE'].includes(method) && _csrf.token) {
    headers['X-CSRF-Token'] = _csrf.token;
  }

  const opts = { method, credentials: 'same-origin', headers };
  if (data !== null) {
    opts.body = isMultipart ? data : JSON.stringify(data);
  }

  /* Timeout: abort after 15 seconds so fetch never hangs forever */
  const controller = new AbortController();
  const timer = setTimeout(() => controller.abort(), 15000);
  opts.signal = controller.signal;

  let res;
  try {
    res = await fetch(url, opts);
    clearTimeout(timer);
  } catch (e) {
    clearTimeout(timer);
    if (e.name === 'AbortError') throw new ApiError('Request timed out. Server may be busy.', 0);
    throw new ApiError('Network error – server unreachable.', 0);
  }

  /* 401 → redirect to login (but NOT if we are already on the login page) */
  if (res.status === 401) {
    const isLogin = path === '/auth/admin/login' || path === '/auth/student/login';
    const isLoginPage = window.location.pathname.includes('index.php') || window.location.pathname.endsWith('/rp-huye-smartcard/') || window.location.pathname.endsWith('/rp-huye-smartcard');
    if (!isLogin && !isLoginPage) {
<<<<<<< HEAD
      clearTimeout(timer);
=======
>>>>>>> 0360521 (debugging files all students)
      window.location.href = '/rp-huye-smartcard/index.php';
      return;
    }
  }

  let json;
  try {
    json = await res.json();
  } catch (e) {
    if (e.name === 'AbortError') throw new ApiError('Request timed out. Server may be busy.', 0);
    json = { status: 'error', message: 'Invalid server response.', data: null };
  } finally {
    clearTimeout(timer);
  }

  if (!res.ok || json.status === 'error') {
    throw new ApiError(json.message || 'Request failed.', res.status, json.errors || {});
  }
  return json;
};

const API = {
  /* Inject CSRF token (called after login / me) */
  setCsrf(token) { _csrf.token = token; },
  getCsrf() { return _csrf.token; },

  get:    (path)                 => _baseReq('GET',    path),
  post:   (path, data)           => _baseReq('POST',   path, data),
  put:    (path, data)           => _baseReq('PUT',    path, data),
  patch:  (path, data)           => _baseReq('PATCH',  path, data),
  delete: (path)                 => _baseReq('DELETE', path),
  upload: (path, formData, method='POST') => _baseReq(method, path, formData, true),

  /* ── Auth ── */
  auth: {
    adminLogin:      (email, password)  => API.post('/auth/admin/login',   { email, password }),
    studentLogin:    (regNo, password)  => API.post('/auth/student/login',  { regNo, password }),
    logout:          ()                 => API.post('/auth/logout',         {}),
    me:              ()                 => API.get('/auth/me'),
    changePassword:  (currentPassword, newPassword) => API.post('/auth/change-password', { currentPassword, newPassword }),
    forgotPassword:  (identifier)       => API.post('/auth/forgot-password', { identifier }),
    resetPassword:   (token, newPassword) => API.post('/auth/reset-password', { token, newPassword }),
  },

  /* ── Lookups ── */
  academics:    () => API.get('/academics'),
  departments:  (params='') => API.get('/departments' + (params ? '?'+params : '')),
  programmes:   (deptId='') => API.get('/programmes' + (deptId ? '?departmentId='+deptId : '')),
  settings:     () => API.get('/settings'),
  faq:          () => API.get('/faq'),
  roles:        () => API.get('/roles'),
  rolePermissions: () => API.get('/roles/permissions'),
  saveRolePermissions: (roles) => API.put('/roles/permissions', { roles }),
  fees:         () => API.get('/payments/fees'),

  /* ── Students ── */
  students: {
    list:       (params='')   => API.get('/students?' + (typeof params === 'string' ? params
                  : new URLSearchParams(Object.entries(params).filter(([, v]) => v !== '' && v != null)).toString())),
    get:        (id)          => API.get('/students/' + id),
    history:    (id)          => API.get('/students/' + id + '/history'),
    checkReg:   (regNo)       => API.get('/students/check-reg?regNo=' + encodeURIComponent(regNo)),
    create:     (fd)          => API.upload('/students', fd),
    update:     (id, fd)      => API.upload('/students/' + id, fd),
    changeStatus: (id, data)  => API.patch('/students/' + id + '/status', data),
    delete:     (id)          => API.delete('/students/' + id),
  },

  /* ── Cards ── */
  cards: {
    list:       (params='')   => API.get('/cards?' + params),
    get:        (id)          => API.get('/cards/' + id),
    generate:   (data)        => API.post('/cards', data),
    bulk:       (data)        => API.post('/cards/bulk', data),
    eligible:   (params='')   => API.get('/cards/bulk/eligible?' + params),
    batches:    ()            => API.get('/cards/batches'),
    status:     (id, data)    => API.patch('/cards/' + id + '/status', data),
    replace:    (id)          => API.post('/cards/' + id + '/replace', {}),
    printRecord:(id, data)    => API.post('/cards/' + id + '/print-record', data),
    verify:     (params)      => API.get('/cards/verify?' + params),
    verifyHistory: ()         => API.get('/cards/verify/history'),
  },

  /* ── Card Requests ── */
  requests: {
    list:       (params='')   => API.get('/card-requests?' + params),
    get:        (id)          => API.get('/card-requests/' + id),
    changeStatus: (id, data)  => API.patch('/card-requests/' + id + '/status', data),
  },

  /* ── Update Requests ── */
  updateRequests: {
    list:       (params='')   => API.get('/update-requests?' + params),
    get:        (id)          => API.get('/update-requests/' + id),
    review:     (id, data)    => API.patch('/update-requests/' + id, data),
  },

  /* ── Card Info Requests ── */
  cir: {
    list:       (params='')   => API.get('/card-info-requests?' + params),
    get:        (id)          => API.get('/card-info-requests/' + id),
    send:       (data)        => API.post('/card-info-requests', data),
    review:     (id, data)    => API.patch('/card-info-requests/' + id, data),
  },

  /* ── Payments ── */
  payments: {
    list:       (params='')   => API.get('/payments?' + params),
    fees:       ()            => API.get('/payments/fees'),
    record:     (data)        => API.post('/payments', data),
    confirm:    (id)          => API.post('/payments/' + id + '/confirm', {}),
    updateFee:  (id, data)    => API.put('/payments/fees/' + id, data),
  },

  /* ── Notifications ── */
  notifications: {
    list:       (params='')   => API.get('/notifications?' + params),
    send:       (data)        => API.post('/notifications', data),
  },

  /* ── Reports ── */
  reports: {
    dashboard:      ()        => API.get('/reports/dashboard'),
    monthlyCards:   ()        => API.get('/reports/monthly-cards'),
    byDept:         ()        => API.get('/reports/students-by-department'),
    cardsByStatus:  ()        => API.get('/reports/cards-by-status'),
    levelDist:      ()        => API.get('/reports/level-distribution'),
    requestsByType: ()        => API.get('/reports/requests-by-type'),
    badges:         ()        => API.get('/reports/badges'),
    export:         (params)  => API.get('/reports/export?' + params),
  },

  /* ── Logs ── */
  logs:   { list: (params='') => API.get('/logs?' + params) },
  outbox: { list: (params='') => API.get('/outbox?' + params) },

  /* ── Admin Users ── */
  adminUsers: {
    list:           ()        => API.get('/admin-users'),
    create:         (data)    => API.post('/admin-users', data),
    update:         (id,data) => API.put('/admin-users/' + id, data),
    changeStatus:   (id,data) => API.patch('/admin-users/' + id + '/status', data),
    resetPassword:  (id,data) => API.post('/admin-users/' + id + '/reset-password', data),
  },

  /* ── Support ── */
  support: {
    list:    (params='')   => API.get('/support?' + params),
    update:  (id, data)    => API.patch('/support/' + id, data),
    message: (id, data)    => API.post('/support/' + id + '/messages', data),
  },

  /* ── Student self-service /me/* ── */
  me: {
    dashboard:        ()       => API.get('/me/dashboard'),
    profile:          ()       => API.get('/me/profile'),
    card:             ()       => API.get('/me/card'),
    printRecord:      ()       => API.post('/me/card/print-record', {}),
    payments:         ()       => API.get('/me/payments'),
    pay:              (data)   => API.post('/me/payments', data),
    notifications:    (f='all')=> API.get('/me/notifications?filter=' + f),
    unreadCount:      ()       => API.get('/me/notifications/unread-count'),
    markRead:         (id)     => API.post('/me/notifications/' + id + '/read', {}),
    markAllRead:      ()       => API.post('/me/notifications/read-all', {}),
    cardRequests:     ()       => API.get('/me/card-requests'),
    cardRequest:      (id)     => API.get('/me/card-requests/' + id),
    submitCardRequest:(fd)     => API.upload('/me/card-requests', fd),
    updateRequests:   ()       => API.get('/me/update-requests'),
    submitUpdate:     (fd)     => API.upload('/me/update-requests', fd),
    cirList:          ()       => API.get('/me/card-info-requests'),
    cirRespond:       (id,fd)  => API.upload('/me/card-info-requests/' + id + '/respond', fd),
    messages:         ()       => API.get('/me/messages'),
    support:          ()       => API.get('/me/support'),
    submitSupport:    (data)   => API.post('/me/support', data),
    supportMessage:   (id,data)=> API.post('/me/support/' + id + '/messages', data),
    counts:           ()       => API.get('/me/counts'),
    notifPrefs:       ()       => API.get('/me/notification-prefs'),
    updateNotifPrefs: (data)   => API.put('/me/notification-prefs', data),
    changePassword:   (c, n)   => API.post('/me/change-password', { currentPassword: c, newPassword: n }),
  },
};

window.API = API;
window.ApiError = ApiError;
