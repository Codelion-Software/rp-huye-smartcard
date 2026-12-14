/* ============================================================
   RP HUYE SMARTCARD – Core App Module
   Shared utilities, UI helpers, toast, sidebar
   ============================================================ */

'use strict';

/* ── TOAST NOTIFICATIONS ── */
const Toast = {
  _container: null,

  _getContainer() {
    if (!this._container) {
      this._container = document.querySelector('.toast-container');
      if (!this._container) {
        this._container = document.createElement('div');
        this._container.className = 'toast-container';
        document.body.appendChild(this._container);
      }
    }
    return this._container;
  },

  show(title, message = '', type = 'info', duration = 4000) {
    const icons = { success:'bi-check-circle-fill', error:'bi-x-circle-fill', warning:'bi-exclamation-triangle-fill', info:'bi-info-circle-fill' };
    const container = this._getContainer();

    const item = document.createElement('div');
    item.className = `toast-item toast-${type}`;
    item.innerHTML = `
      <i class="toast-icon bi ${icons[type] || icons.info}"></i>
      <div class="toast-body">
        <div class="toast-title">${title}</div>
        ${message ? `<div class="toast-message">${message}</div>` : ''}
      </div>
      <button class="toast-close" onclick="Toast._dismiss(this.closest('.toast-item'))"><i class="bi bi-x"></i></button>
    `;

    container.appendChild(item);

    if (duration > 0) {
      setTimeout(() => this._dismiss(item), duration);
    }
    return item;
  },

  _dismiss(item) {
    if (!item || item._dismissing) return;
    item._dismissing = true;
    item.classList.add('toast-removing');
    setTimeout(() => item.remove(), 300);
  },

  success(msg, sub='', dur=4000) { return this.show(msg, sub, 'success', dur); },
  error(msg, sub='', dur=5000)   { return this.show(msg, sub, 'error',   dur); },
  warning(msg, sub='', dur=5000) { return this.show(msg, sub, 'warning', dur); },
  info(msg, sub='', dur=4000)    { return this.show(msg, sub, 'info',    dur); },
};

/* ── CONFIRM DIALOG ── */
const Confirm = {
  show({ title='Confirm Action', message='Are you sure?', confirmText='Confirm', cancelText='Cancel', type='warning' } = {}) {
    return new Promise(resolve => {
      const colours = { warning:'var(--rp-yellow)', danger:'var(--rp-red)', info:'var(--rp-blue)', success:'var(--rp-green)' };
      const icons   = { warning:'bi-exclamation-triangle', danger:'bi-trash3', info:'bi-info-circle', success:'bi-check-circle' };

      const overlay = document.createElement('div');
      overlay.className = 'confirm-overlay';
      overlay.innerHTML = `
        <div class="bg-white rounded-4 shadow-lg p-4" style="max-width:420px;width:90%;animation:slideDown 0.2s ease">
          <div class="text-center mb-3">
            <div style="width:56px;height:56px;border-radius:50%;background:${colours[type]}22;display:flex;align-items:center;justify-content:center;margin:0 auto 0.75rem;font-size: 1.25rem;color:${colours[type]}">
              <i class="bi ${icons[type] || icons.warning}"></i>
            </div>
            <h5 class="fw-700 mb-1">${title}</h5>
            <p class="text-muted mb-0" style="font-size: 0.775rem">${message}</p>
          </div>
          <div class="d-flex gap-2 justify-content-center mt-3">
            <button class="btn btn-light border px-4 btn-cancel" style="font-size: 0.775rem">${cancelText}</button>
            <button class="btn px-4 btn-confirm" style="background:${colours[type]};color:white;font-size: 0.775rem;border:none">${confirmText}</button>
          </div>
        </div>
      `;

      overlay.querySelector('.btn-cancel').onclick  = () => { overlay.remove(); resolve(false); };
      overlay.querySelector('.btn-confirm').onclick = () => { overlay.remove(); resolve(true); };
      overlay.addEventListener('click', e => { if(e.target===overlay){ overlay.remove(); resolve(false); } });
      document.body.appendChild(overlay);
    });
  },
};

/* ── SIDEBAR MANAGER ── */
const Sidebar = {
  el: null,
  mainEl: null,
  collapsed: false,

  init() {
    this.el     = document.querySelector('.sidebar');
    this.mainEl = document.querySelector('.main-content');
    if (!this.el) return;

    // restore collapsed state
    this.collapsed = localStorage.getItem('sidebar_collapsed') === '1';
    this._apply();

    // toggle button
    document.querySelectorAll('.topbar-toggle, .sidebar-toggle-btn').forEach(btn => {
      btn.addEventListener('click', () => this.toggle());
    });

    // mobile backdrop
    const backdrop = document.querySelector('.sidebar-backdrop');
    if (backdrop) {
      backdrop.addEventListener('click', () => this.closeMobile());
    }

    // sub-menu toggles
    this.el.querySelectorAll('[data-sub-toggle]').forEach(btn => {
      btn.addEventListener('click', e => {
        e.preventDefault();
        const targetId = btn.getAttribute('data-sub-toggle');
        const sub = document.getElementById(targetId);
        if (!sub) return;
        const isOpen = sub.classList.contains('show');
        // close all
        this.el.querySelectorAll('.sidebar-submenu.show').forEach(s => {
          s.classList.remove('show');
          s.previousElementSibling?.setAttribute('aria-expanded','false');
        });
        if (!isOpen) {
          sub.classList.add('show');
          btn.setAttribute('aria-expanded','true');
        }
      });
    });

    // active link
    this._setActive();
  },

  toggle() {
    if (window.innerWidth <= 991) {
      this._toggleMobile();
    } else {
      this.collapsed = !this.collapsed;
      localStorage.setItem('sidebar_collapsed', this.collapsed ? '1' : '0');
      this._apply();
    }
  },

  _apply() {
    if (!this.el) return;
    this.el.classList.toggle('collapsed', this.collapsed);
    if (this.mainEl) this.mainEl.classList.toggle('sidebar-collapsed', this.collapsed);
  },

  _toggleMobile() {
    this.el.classList.toggle('mobile-open');
    const backdrop = document.querySelector('.sidebar-backdrop');
    if (backdrop) backdrop.classList.toggle('show', this.el.classList.contains('mobile-open'));
  },

  closeMobile() {
    this.el?.classList.remove('mobile-open');
    document.querySelector('.sidebar-backdrop')?.classList.remove('show');
  },

  _setActive() {
    const page = window.location.pathname.split('/').pop();
    this.el.querySelectorAll('.nav-link-rp').forEach(link => {
      const href = link.getAttribute('href');
      if (href && href.includes(page) && page !== '') {
        link.classList.add('active');
        // Open parent submenu
        const sub = link.closest('.sidebar-submenu');
        if (sub) {
          sub.classList.add('show');
          const parentToggle = sub.previousElementSibling;
          if (parentToggle) parentToggle.setAttribute('aria-expanded','true');
        }
      }
    });
  },
};

/* ── TOP BAR USER MENU (API-driven badges) ── */
async function initTopbarUserMenu() {
  const user = Auth.getCurrentUser();
  if (!user) return;

  const nameEl    = document.getElementById('topbar-user-name');
  const roleEl    = document.getElementById('topbar-user-role');
  const avatarEl  = document.getElementById('topbar-user-avatar');
  const sbNameEl  = document.querySelector('.sidebar-user .user-name');
  const sbRoleEl  = document.querySelector('.sidebar-user .user-role');

  const displayName = user.name || user.email || 'Admin';
  const roleLbl     = user.roleLabel || user.role || '';

  if (nameEl)   nameEl.textContent   = displayName;
  if (roleEl)   roleEl.textContent   = roleLbl;
  if (sbNameEl) sbNameEl.textContent = displayName;
  if (sbRoleEl) sbRoleEl.textContent = roleLbl;

  if (avatarEl) {
    avatarEl.textContent = getInitials(displayName);
  }
  const sbAvatarEl = document.getElementById('sidebar-avatar');
  if (sbAvatarEl) {
    sbAvatarEl.textContent = getInitials(displayName);
  }

  /* Load sidebar badges from API */
  if (user.isAdmin) {
    try {
      const r = await API.reports.badges();
      const b = r.data || {};
      updateBadge('badge-pending-reqs',    b.pendingRequests   || 0);
      updateBadge('badge-expired-cards',   b.expiredCards      || 0);
      updateBadge('badge-pending-updates', b.pendingUpdates    || 0);
      updateBadge('badge-info-reqs',       b.submittedCirs     || 0);
      /* Topbar notification badge */
      updateBadge('topbar-notif-badge', 0);
    } catch { /* badges non-critical */ }
  }

  /* Year selector */
  const yrSelect = document.getElementById('topbar-year');
  if (yrSelect && !yrSelect.options.length) {
    try {
      const r = await API.academics();
      const years = r.data?.years || [];
      years.forEach(y => {
        const o = document.createElement('option');
        o.value = y.id;
        o.textContent = y.label;
        if (y.current) o.selected = true;
        yrSelect.appendChild(o);
      });
    } catch { /* non-critical */ }
  }
}

function updateBadge(id, count) {
  const el = document.getElementById(id);
  if (!el) return;
  el.textContent = count > 99 ? '99+' : count;
  el.style.display = count > 0 ? '' : 'none';
}

/* ── POPULATE NOTIFICATION DROPDOWN (API) ── */
async function populateNotifDropdown() {
  const container = document.getElementById('notif-dropdown-items');
  if (!container) return;
  if (!Auth.getCurrentUser() || !Auth.hasPermission('send-notification')) {
    container.innerHTML = `<div class="p-3 text-center text-muted small">No notifications</div>`;
    return;
  }
  try {
    const r = await API.notifications.list('perPage=10');
    const notifs = r.data || [];
    const catIcons = {
      'card-ready':    { icon:'bi-credit-card-fill',   bg:'#E3F2FD', col:'#1565C0' },
      'request-update':{ icon:'bi-arrow-repeat',       bg:'#E0F2F1', col:'#00897B' },
      'registration':  { icon:'bi-person-check-fill',  bg:'#FFF8E1', col:'#F9A825' },
      'announcement':  { icon:'bi-megaphone-fill',     bg:'#F3E5F5', col:'#7B1FA2' },
    };
    if (!notifs.length) {
      container.innerHTML = `<div class="p-3 text-center text-muted small">No notifications</div>`;
      return;
    }
    container.innerHTML = notifs.map(n => {
      const cat = catIcons[n.category] || catIcons['announcement'];
      return `<div class="notif-item">
        <div class="notif-icon" style="background:${cat.bg};color:${cat.col}"><i class="bi ${cat.icon}"></i></div>
        <div class="notif-text">
          <div class="notif-title">${escHtml(n.title)}</div>
          <div class="notif-desc">${escHtml((n.message||'').slice(0,80))}</div>
          <div class="notif-time">${formatTimeAgo(n.sentAt)}</div>
        </div>
      </div>`;
    }).join('');
  } catch { container.innerHTML = `<div class="p-3 text-center text-muted small">Could not load notifications</div>`; }
}

function markNotifRead(id, el) { el?.classList.remove('unread'); }
window.markNotifRead = markNotifRead;

/* ── PAGE LOADER ── */
function hidePageLoader() {
  const loader = document.getElementById('page-loader');
  if (!loader) return;
  loader.style.display = 'none';   /* instant — no fade, no race condition */
}
/* Hide loader immediately on DOMContentLoaded */
document.addEventListener('DOMContentLoaded', hidePageLoader);
/* Hard safety net at 500ms regardless */
setTimeout(hidePageLoader, 500);

/* ── FORMAT HELPERS ── */
function formatDate(dateStr) {
  if (!dateStr) return '—';
  try {
    return new Date(dateStr).toLocaleDateString('en-GB', { day:'2-digit', month:'short', year:'numeric' });
  } catch { return dateStr; }
}
function formatDateTime(dateStr) {
  if (!dateStr) return '—';
  try {
    return new Date(dateStr).toLocaleString('en-GB', { day:'2-digit', month:'short', year:'numeric', hour:'2-digit', minute:'2-digit' });
  } catch { return dateStr; }
}
function formatTimeAgo(dateStr) {
  if (!dateStr) return '';
  const diff = Date.now() - new Date(dateStr).getTime();
  const mins  = Math.floor(diff / 60000);
  const hours = Math.floor(diff / 3600000);
  const days  = Math.floor(diff / 86400000);
  if (mins < 1)   return 'Just now';
  if (mins < 60)  return `${mins}m ago`;
  if (hours < 24) return `${hours}h ago`;
  if (days < 7)   return `${days}d ago`;
  return formatDate(dateStr);
}
function getInitials(name) {
  if (!name) return '?';
  return name.split(' ').filter(Boolean).map(w=>w[0]).join('').toUpperCase().slice(0,2);
}
function escHtml(str) {
  const d = document.createElement('div');
  d.textContent = str || '';
  return d.innerHTML;
}
function statusBadge(status) {
  const map = {
    'Active':'badge-active','Inactive':'badge-inactive','Suspended':'badge-rejected',
    'Graduated':'badge-completed','Deferred':'badge-pending','Withdrawn':'badge-inactive',
    'active':'badge-active','expired':'badge-expired','deactivated':'badge-inactive',
    'lost':'badge-lost','replaced':'badge-replaced','damaged':'badge-damaged','none':'badge-inactive',
    'pending':'badge-pending','approved':'badge-approved','rejected':'badge-rejected',
    'processing':'badge-processing','completed':'badge-completed','review':'badge-review',
    'under-review':'badge-review',
  };
  const cls = map[status] || 'badge-inactive';
  return `<span class="badge-status ${cls}">${escHtml(status)}</span>`;
}

/* ── PAGINATION ── */
function buildPagination(containerId, total, perPage, current, onPage) {
  const el = document.getElementById(containerId);
  if (!el) return;
  const pages = Math.ceil(total / perPage);
  if (pages <= 1) { el.innerHTML = ''; return; }

  let html = `
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 p-3 border-top">
      <span class="pagination-info">Showing ${Math.min((current-1)*perPage+1,total)}–${Math.min(current*perPage,total)} of ${total}</span>
      <div class="rp-pagination">
        <button class="page-btn" onclick="(${onPage})(${current-1})" ${current===1?'disabled':''}>
          <i class="bi bi-chevron-left"></i>
        </button>`;

  const range = pageRange(current, pages);
  range.forEach(p => {
    if (p === '...') {
      html += `<button class="page-btn" disabled>…</button>`;
    } else {
      html += `<button class="page-btn ${p===current?'active':''}" onclick="(${onPage})(${p})">${p}</button>`;
    }
  });

  html += `
        <button class="page-btn" onclick="(${onPage})(${current+1})" ${current===pages?'disabled':''}>
          <i class="bi bi-chevron-right"></i>
        </button>
      </div>
    </div>`;
  el.innerHTML = html;
}

function pageRange(current, total) {
  if (total <= 7) return Array.from({length:total},(_,i)=>i+1);
  const pages = [];
  if (current <= 4) {
    for (let i=1;i<=5;i++) pages.push(i);
    pages.push('...'); pages.push(total);
  } else if (current >= total - 3) {
    pages.push(1); pages.push('...');
    for (let i=total-4;i<=total;i++) pages.push(i);
  } else {
    pages.push(1); pages.push('...');
    for (let i=current-1;i<=current+1;i++) pages.push(i);
    pages.push('...'); pages.push(total);
  }
  return pages;
}

/* ── TABLE SORTING ── */
function initTableSort(tableId) {
  const table = document.getElementById(tableId);
  if (!table) return;
  table.querySelectorAll('th.sortable').forEach(th => {
    th.addEventListener('click', () => {
      const col = th.dataset.col;
      const dir = th.classList.contains('sort-asc') ? 'desc' : 'asc';
      table.querySelectorAll('th').forEach(t => t.classList.remove('sort-asc','sort-desc'));
      th.classList.add(`sort-${dir}`);
      sortTableByCol(table, col, dir);
    });
  });
}

function sortTableByCol(table, col, dir) {
  const tbody = table.querySelector('tbody');
  const rows  = Array.from(tbody.querySelectorAll('tr'));
  rows.sort((a, b) => {
    const av = a.querySelector(`[data-val="${col}"]`)?.textContent?.trim() || '';
    const bv = b.querySelector(`[data-val="${col}"]`)?.textContent?.trim() || '';
    return dir === 'asc' ? av.localeCompare(bv) : bv.localeCompare(av);
  });
  rows.forEach(r => tbody.appendChild(r));
}

/* ── SEARCH FILTER ── */
function filterTable(inputId, tableId) {
  const input = document.getElementById(inputId);
  const table = document.getElementById(tableId);
  if (!input || !table) return;
  const q = input.value.toLowerCase();
  let visible = 0;
  table.querySelectorAll('tbody tr').forEach(row => {
    const match = row.textContent.toLowerCase().includes(q);
    row.style.display = match ? '' : 'none';
    if (match) visible++;
  });
  // show empty state if needed
  const emptyRow = table.querySelector('.empty-row');
  if (emptyRow) emptyRow.style.display = visible === 0 ? '' : 'none';
}

/* ── EXPORT TO CSV ── */
function exportTableToCSV(tableId, filename = 'export.csv') {
  const table = document.getElementById(tableId);
  if (!table) return;
  const rows = [];
  table.querySelectorAll('tr').forEach(row => {
    const cells = Array.from(row.querySelectorAll('th, td'))
      .filter(c => !c.classList.contains('no-export'))
      .map(c => `"${c.textContent.trim().replace(/"/g,'""')}"`);
    rows.push(cells.join(','));
  });
  const blob = new Blob([rows.join('\n')], { type: 'text/csv' });
  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = filename;
  a.click();
  URL.revokeObjectURL(a.href);
  Toast.success('Export successful', `${filename} downloaded.`);
}

/* ── BACK TO TOP ── */
function initBackToTop() {
  const btn = document.getElementById('back-to-top');
  if (!btn) return;
  window.addEventListener('scroll', () => {
    btn.classList.toggle('visible', window.scrollY > 300);
  });
  btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

/* ── DROPDOWN CLOSE ON OUTSIDE CLICK ── */
document.addEventListener('click', e => {
  if (!e.target.closest('.dropdown')) {
    document.querySelectorAll('.dropdown-menu.show').forEach(m => m.classList.remove('show'));
  }
});

/* ── INIT ── */
document.addEventListener('DOMContentLoaded', async () => {
  hidePageLoader();
  Sidebar.init();
  await initTopbarUserMenu();
  await populateNotifDropdown();
  initBackToTop();
  initLogoutBtn();
  initStudentMobileSidebar();
});

/* Wire up student portal sidebar mobile close */
function initStudentMobileSidebar() {
  const backdrop = document.querySelector('.sidebar-backdrop');
  const sidebar  = document.getElementById('student-sidebar');
  if (!backdrop || !sidebar) return;
  backdrop.addEventListener('click', () => {
    sidebar.classList.remove('mobile-open');
    backdrop.classList.remove('show');
  });
}

function initLogoutBtn() {
  document.querySelectorAll('[data-action="logout"]').forEach(btn => {
    btn.addEventListener('click', async e => {
      e.preventDefault();
      const ok = await Confirm.show({ title:'Sign Out', message:'Are you sure you want to sign out?', confirmText:'Sign Out', type:'warning' });
      if (ok) Auth.logout();
    });
  });
}

/* ── RESET DATA (dev helper) ── */
function resetDemoData() {
  Confirm.show({ title:'Reset Demo Data', message:'This will clear all your changes and restore the original demo data. Are you sure?', confirmText:'Reset', type:'danger' })
    .then(ok => { if (ok) Storage.reset(); });
}
window.resetDemoData = resetDemoData;

/* Export globals */
window.Toast       = Toast;
window.Confirm     = Confirm;
window.Sidebar     = Sidebar;
window.formatDate  = formatDate;
window.formatDateTime = formatDateTime;
window.formatTimeAgo  = formatTimeAgo;
window.getInitials = getInitials;
window.escHtml     = escHtml;
window.statusBadge = statusBadge;
window.buildPagination = buildPagination;
window.initTableSort   = initTableSort;
window.filterTable     = filterTable;
window.exportTableToCSV= exportTableToCSV;
window.updateBadge     = updateBadge;

/* ── Shared page helpers ── */
const $id = id => document.getElementById(id);
const modal = id => bootstrap.Modal.getOrCreateInstance($id(id));
const count = (rows, status) => rows.filter(r => r.status === status).length;
const emptyRow = (cols, text) => `<tr><td colspan="${cols}" class="text-center text-muted small py-3">${escHtml(text)}</td></tr>`;
const detail = (label, value) => `<div class="detail-row"><div class="detail-label">${escHtml(label)}</div><div class="detail-value">${escHtml(String(value || '—'))}</div></div>`;
function statCards(id, list) {
  const el = $id(id);
  if (el) el.innerHTML = list.map(([label, value, icon, cls]) => `<div class="col-6 col-md-3"><div class="stat-card ${cls}"><div class="stat-icon"><i class="bi ${icon}"></i></div><div class="stat-value">${value}</div><div class="stat-label">${label}</div></div></div>`).join('');
}
/* Run an action and show any server error to the user */
async function run(fn) {
  try { await fn(); } catch (e) { console.error(e); Toast.error(e.message || 'Something went wrong.'); }
}
/* Fetch every page of a paginated list */
async function allRows(list) {
  let rows = [], page = 1, pages = 1;
  do {
    const r = await list('perPage=100&page=' + page);
    rows = rows.concat(r.data || []);
    pages = r.meta?.totalPages || 1;
  } while (++page <= pages);
  return rows;
}
async function guardAdmin(permission = null) {
  const user = await Auth.requireAdmin();
  if (!user) return null;
  if (permission && !Auth.hasPermission(permission)) {
    const main = document.querySelector('.content-area');
    if (main) main.innerHTML = '<div class="alert alert-warning">Your role does not have access to this page.</div>';
    return null;
  }
  return user;
}
