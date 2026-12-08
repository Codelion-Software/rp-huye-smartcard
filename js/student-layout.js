/* ============================================================
   RP HUYE SMARTCARD – Student Portal Layout Module
   
   Injects the shared chrome (topbar + sidebar + footer) into
   every student page so it doesn't have to be copy-pasted.
   
   Usage in each page:
     <div id="sp-topbar"></div>
     <div id="sp-sidebar"></div>
     ...page content...
     <div id="sp-footer"></div>
     <script>StudentLayout.init('dashboard');</script>
   
   The active-page argument must match one of the keys in
   NAV_ITEMS below so the correct link gets .active.
   ============================================================ */

'use strict';

const StudentLayout = {

  NAV_ITEMS: [
    { key: 'dashboard',      href: 'dashboard.html',      icon: 'bi-house-fill',              label: 'Dashboard'        },
    { key: 'profile',        href: 'profile.html',        icon: 'bi-person-circle',           label: 'My Profile'       },
    { key: 'my-card',        href: 'my-card.html',        icon: 'bi-credit-card-2-front-fill', label: 'My Student Card' },
    { key: 'payment',        href: 'payment.html',        icon: 'bi-credit-card-fill',        label: 'Card Payment'    },
    { key: 'update-request', href: 'update-request.html', icon: 'bi-pencil-square',           label: 'Update My Info'  },
    { key: 'info-request',   href: 'info-request.html',   icon: 'bi-person-lines-fill',       label: 'Info Request', badgeId: 'sb-cir-badge' },
    { key: 'card-requests',  href: 'card-requests.html',  icon: 'bi-inbox-fill',              label: 'Card Requests'    },
    { key: 'messages',       href: 'messages.html',       icon: 'bi-envelope-fill',           label: 'My Messages'     },
    { key: 'notifications',  href: 'notifications.html',  icon: 'bi-bell-fill',               label: 'Notifications', badgeId: 'sb-notif-badge' },
    { key: 'support',        href: 'support.html',        icon: 'bi-headset',                 label: 'Help & Support'   },
    { key: 'settings',       href: 'settings.html',       icon: 'bi-gear-fill',               label: 'Settings'         },
  ],

  /* ── Collapsible nav sections ── */
  NAV_GROUPS: [
    { key: 'main',   label: 'Main',        icon: 'bi-house',         items: ['dashboard'] },
    { key: 'card',   label: 'My ID Card',  icon: 'bi-credit-card',   items: ['my-card', 'payment', 'card-requests'] },
    { key: 'info',   label: 'My Info',     icon: 'bi-person',        items: ['profile', 'update-request', 'info-request'] },
    { key: 'comms',  label: 'Messages',    icon: 'bi-envelope',      items: ['messages', 'notifications'] },
    { key: 'other',  label: 'Support',     icon: 'bi-headset',       items: ['support', 'settings'] },
  ],

  /* ── Desktop top-nav items (subset) ── */
  TOP_NAV: ['dashboard','profile','my-card','notifications'],

  /* ─────────────────────────────────────────
     Main entry point
  ───────────────────────────────────────── */
  init(activePage) {
    this._injectTopbar(activePage);
    this._injectSidebar(activePage);
    this._injectFooter();
    this._wireBackdrop();
    this._populateUser();
  },

  /* ─────────────────────────────────────────
     Topbar
  ───────────────────────────────────────── */
  _injectTopbar(activePage) {
    const el = document.getElementById('sp-topbar');
    if (!el) return;

    const topNavLinks = this.TOP_NAV.map(key => {
      const item = this.NAV_ITEMS.find(n => n.key === key);
      if (!item) return '';
      return `<a href="${item.href}" class="student-nav-link${activePage===key?' active':''}">`
           + `<i class="bi ${item.icon} me-1"></i>${item.label}</a>`;
    }).join('');

    el.innerHTML = `
<header class="student-topbar">
  <div class="student-topbar-info">
    <span class="topbar-contact"><i class="bi bi-telephone me-1"></i>+250 791 447 408 &nbsp;|&nbsp; <i class="bi bi-envelope me-1"></i>info@iprchuye.rp.ac.rw</span>
    <span>Academic Year: <strong id="topbar-year-label">2026–2027</strong> &nbsp;|&nbsp; <a href="https://www.rp.ac.rw" target="_blank">www.rp.ac.rw</a></span>
  </div>
  <div class="student-navbar">
    <a href="../index.html" class="nav-brand">
      <div class="brand-logo-wrap">
        <img data-rp-logo="true" src="" alt="RP" style="width:30px;height:30px;object-fit:contain;display:none">
        <svg width="26" height="26" viewBox="0 0 36 36" id="sp-logo-fallback">
          <circle cx="18" cy="18" r="16" fill="#E3F2FD"/>
          <text x="50%" y="62%" text-anchor="middle" font-size="12" font-weight="900" fill="#1565C0" font-family="Arial Black">RP</text>
        </svg>
      </div>
      <div>
        <div class="brand-name">RP SmartCard</div>
        <div class="brand-sub">Student Portal</div>
      </div>
    </a>
    <div class="nav-spacer"></div>
    <div class="d-none d-xl-flex gap-1">${topNavLinks}</div>
    <div class="d-flex align-items-center gap-2 ms-2">
      <span class="student-year-badge d-none d-md-block" id="student-year-badge">—</span>
      <div class="dropdown">
        <div class="d-flex align-items-center gap-2 cursor-pointer" data-bs-toggle="dropdown" style="cursor:pointer">
          <div class="avatar avatar-sm text-white" id="student-nav-avatar" style="background:var(--rp-teal);font-weight:700">?</div>
          <span class="d-none d-md-block text-white" style="font-size: 0.725rem;font-weight:600" id="student-nav-name">Student</span>
          <i class="bi bi-chevron-down text-white" style="font-size: 0.56rem"></i>
        </div>
        <ul class="dropdown-menu dropdown-menu-end shadow" style="border:none;border-radius:0.75rem;min-width:180px">
          <li><a class="dropdown-item" href="profile.html"><i class="bi bi-person-circle me-2"></i>My Profile</a></li>
          <li><a class="dropdown-item" href="my-card.html"><i class="bi bi-credit-card-fill me-2"></i>My Card</a></li>
          <li><a class="dropdown-item" href="settings.html"><i class="bi bi-gear me-2"></i>Settings</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="#" data-action="logout"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
        </ul>
      </div>
      <button class="nav-hamburger" id="sp-menu-btn" aria-label="Toggle menu" title="Collapse menu">
        <i class="bi bi-list fs-5"></i>
      </button>
    </div>
  </div>
</header>`;
  },

  /* ─────────────────────────────────────────
     Sidebar
  ───────────────────────────────────────── */
  _injectSidebar(activePage) {
    const el = document.getElementById('sp-sidebar');
    if (!el) return;

    /* Which group holds the active page? (always rendered open) */
    const activeGroup = (this.NAV_GROUPS.find(g => g.items.includes(activePage)) || {}).key;

    const groupsHtml = this.NAV_GROUPS.map(g => {
      const savedOpen = localStorage.getItem('sp_nav_' + g.key);
      const isOpen = savedOpen !== null ? savedOpen === '1' : true;
      const open = (g.key === activeGroup) ? true : isOpen;

      const items = g.items.map(key => {
        const item = this.NAV_ITEMS.find(n => n.key === key);
        if (!item) return '';
        const badge = item.badgeId
          ? `<span class="nav-badge" id="${item.badgeId}" style="display:none">0</span>`
          : '';
        return `<div class="nav-item-wrapper">
          <a href="${item.href}" class="nav-link-rp${activePage===item.key?' active':''}">
            <i class="nav-icon bi ${item.icon}"></i>
            <span class="nav-label">${item.label}</span>${badge}
          </a>
        </div>`;
      }).join('');

      return `
      <div class="nav-group" data-group="${g.key}">
        <button type="button" class="nav-group-toggle${open ? ' open' : ''}" onclick="StudentLayout.toggleNavGroup('${g.key}', this)" aria-expanded="${open}">
          <i class="nav-icon bi ${g.icon}"></i>
          <span class="nav-label">${g.label}</span>
          <i class="bi bi-chevron-down nav-group-arrow"></i>
        </button>
        <div class="nav-group-items"${open ? '' : ' style="display:none"'}>${items}</div>
      </div>`;
    }).join('');

    el.innerHTML = `
<aside class="student-sidebar" id="student-sidebar">
  <div class="sidebar-profile">
    <div class="sidebar-avatar" id="sidebar-avatar">?</div>
    <div class="sidebar-profile-info">
      <div class="sp-name" id="sidebar-name">Student</div>
      <div class="sp-regno" id="sidebar-regno">—</div>
    </div>
  </div>
  <div class="sidebar-scroll" id="student-sidebar-scroll">
    ${groupsHtml}
    <div class="sidebar-divider"></div>
    <div class="nav-item-wrapper">
      <a href="#" class="nav-link-rp text-danger" data-action="logout">
        <i class="nav-icon bi bi-box-arrow-right"></i>
        <span class="nav-label">Sign Out</span>
      </a>
    </div>
  </div>
</aside>`;
  },

  /* Expand / collapse a nav section (persisted) */
  toggleNavGroup(key, btn) {
    const group = btn.closest('.nav-group');
    const items = group.querySelector('.nav-group-items');
    const isOpen = items.style.display !== 'none';
    items.style.display = isOpen ? 'none' : '';
    btn.classList.toggle('open', !isOpen);
    btn.setAttribute('aria-expanded', String(!isOpen));
    localStorage.setItem('sp_nav_' + key, isOpen ? '0' : '1');
  },

  /* ─────────────────────────────────────────
     Footer
  ───────────────────────────────────────── */
  _injectFooter() {
    const el = document.getElementById('sp-footer');
    if (!el) return;
    el.innerHTML = `
<footer class="portal-footer-pattern">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <svg width="28" height="28" viewBox="0 0 36 36" style="vertical-align:middle;margin-right:0.5rem;opacity:0.6">
        <circle cx="18" cy="18" r="16" fill="white" fill-opacity="0.15" stroke="white" stroke-opacity="0.3" stroke-width="1.5"/>
        <text x="50%" y="62%" text-anchor="middle" font-size="12" font-weight="900" fill="white" font-family="Arial">RP</text>
      </svg>
      Rwanda Polytechnic – Huye College
    </div>
    <div>&copy; 2026 RP Huye SmartCard v1.0 | Student Portal</div>
  </div>
</footer>`;
  },

  /* ─────────────────────────────────────────
     Mobile backdrop + sidebar toggle
  ───────────────────────────────────────── */
  _wireBackdrop() {
    document.addEventListener('DOMContentLoaded', () => {
      const btn      = document.getElementById('sp-menu-btn');
      const sidebar  = document.getElementById('student-sidebar');
      const backdrop = document.getElementById('sp-backdrop');
      if (!sidebar) return;
      /* Desktop: restore collapsed rail state */
      if (window.innerWidth >= 1200 && localStorage.getItem('sp_sidebar_collapsed') === '1') {
        sidebar.classList.add('collapsed');
        StudentLayout._setToggleIcon(true);
      }

      const open  = () => { sidebar.classList.add('mobile-open');    if (backdrop) backdrop.classList.add('show'); };
      const close = () => { sidebar.classList.remove('mobile-open'); if (backdrop) backdrop.classList.remove('show'); };

      if (btn) btn.addEventListener('click', () => {
        if (window.innerWidth < 1200) {
          sidebar.classList.contains('mobile-open') ? close() : open();
        } else {
          const collapsed = sidebar.classList.toggle('collapsed');
          localStorage.setItem('sp_sidebar_collapsed', collapsed ? '1' : '0');
          StudentLayout._setToggleIcon(collapsed);
        }
      });
      if (backdrop) backdrop.addEventListener('click', close);
    });
  },

  /* Desktop collapsed-rail toggle icon */
  _setToggleIcon(collapsed) {
    const btn = document.getElementById('sp-menu-btn');
    if (!btn) return;
    btn.innerHTML = `<i class="bi ${collapsed ? 'bi-text-indent-left' : 'bi-list'} fs-5"></i>`;
    btn.title = collapsed ? 'Expand menu' : 'Collapse menu';
  },

  /* ─────────────────────────────────────────
     Populate topbar + sidebar with student data
     Accepts the student object directly (from the async guard)
  ───────────────────────────────────────── */
  populateUser(student) {
    if (!student) return;

    /* Topbar */
    const navAvatar = document.getElementById('student-nav-avatar');
    if (navAvatar) navAvatar.textContent = getInitials(student.fullName || student.name || '?');

    const navName = document.getElementById('student-nav-name');
    if (navName) navName.textContent = student.firstName || (student.fullName || '').split(' ')[0] || 'Student';

    /* Academic year badge */
    const yearBadge = document.getElementById('student-year-badge');
    if (yearBadge && student.yearLabel) yearBadge.textContent = student.yearLabel;

    /* Topbar year label (info bar) */
    const topYearLabel = document.getElementById('topbar-year-label');
    if (topYearLabel && student.yearLabel) topYearLabel.textContent = student.yearLabel;

    /* Sidebar */
    const sbAvatar = document.getElementById('sidebar-avatar');
    if (sbAvatar) {
      if (student.photo) {
        sbAvatar.innerHTML = `<img src="${student.photo}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%" onerror="this.parentElement.textContent='${getInitials(student.fullName || '?')}'">`;
      } else {
        sbAvatar.textContent = getInitials(student.fullName || '?');
      }
    }

    const sbName = document.getElementById('sidebar-name');
    if (sbName) sbName.textContent = student.fullName || student.name || 'Student';

    const sbRegno = document.getElementById('sidebar-regno');
    if (sbRegno) sbRegno.textContent = student.regNo || '';

    /* Load notification + CIR badges from API */
    StudentLayout._loadBadges(student);
  },

  async _loadBadges(student) {
    try {
      const r = await API.me.counts();
      const counts = r.data || {};
      const notifBadge = document.getElementById('sb-notif-badge');
      if (notifBadge) {
        const n = counts.unreadNotifications || 0;
        notifBadge.textContent = n > 99 ? '99+' : n;
        notifBadge.style.display = n > 0 ? '' : 'none';
      }
      const cirBadge = document.getElementById('sb-cir-badge');
      if (cirBadge && counts.pendingCardInfoRequest) {
        cirBadge.textContent = '!';
        cirBadge.style.display = '';
        cirBadge.style.background = 'var(--rp-purple)';
      } else if (cirBadge) {
        cirBadge.style.display = 'none';
      }
    } catch { /* non-critical */ }
  },

  /* Legacy stub — kept for backward compat but does nothing useful */
  _populateUser() { /* superseded by populateUser(student) */ },
};

window.StudentLayout = StudentLayout;
