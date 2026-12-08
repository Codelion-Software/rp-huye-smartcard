/* ============================================================
   RP HUYE SMARTCARD – Authentication Module
   Real API calls – replaces the localStorage demo version.
   ============================================================ */
'use strict';

const Auth = {
  _user: null,   /* in-memory cache; never written to localStorage */

  /* ── Getters ── */
  getCurrentUser()     { return this._user; },
  isLoggedIn()         { return !!this._user; },
  isAdmin()            { return this._user && !!(this._user.isAdmin); },
  isStudent()          { return this._user && !this._user.isAdmin; },
  hasPermission(perm)  {
    if (!this._user) return false;
    if (this._user.role === 'super-admin') return true;
    return (this._user.permissions || []).includes(perm);
  },

  /* ── Load session from API (called on every protected page load) ── */
  async loadMe() {
    try {
      const r = await API.auth.me();
      this._user = r.data;
      API.setCsrf(r.data.csrfToken);
      return this._user;
    } catch {
      this._user = null;
      return null;
    }
  },

  /* ── Admin login ── */
  async adminLogin(email, password) {
    try {
      const r = await API.auth.adminLogin(email, password);
      this._user = r.data;
      API.setCsrf(r.data.csrfToken);
      return { success: true, user: r.data };
    } catch (e) {
      return { success: false, message: e.message };
    }
  },

  /* ── Student login ── */
  async studentLogin(regNo, password) {
    try {
      const r = await API.auth.studentLogin(regNo, password);
      this._user = r.data;
      API.setCsrf(r.data.csrfToken);
      return { success: true, user: r.data };
    } catch (e) {
      return { success: false, message: e.message };
    }
  },

  /* ── Logout ── */
  async logout() {
    try { await API.auth.logout(); } catch { /* ignore */ }
    this._user = null;
    const path = window.location.pathname;
    const isSubDir = path.includes('/admin/') || path.includes('/student/');
    window.location.href = isSubDir ? '../index.html' : 'index.html';
  },

  /* ── Page guards ── */

  /**
   * requireAdmin() — call at top of admin pages.
   * Fetches /auth/me, redirects if not an admin.
   * Returns the user object on success.
   */
  async requireAdmin(permission = null) {
    const user = await this.loadMe();
    if (!user || !user.isAdmin) {
      const path = window.location.pathname;
      const isSubDir = path.includes('/admin/') || path.includes('/student/');
      window.location.href = isSubDir ? '../index.html' : 'index.html';
      return null;
    }
    if (permission && !this.hasPermission(permission)) {
      /* Still show the page but guard renders will hide restricted controls */
    }
    return user;
  },

  /**
   * requireStudent() — call at top of student pages.
   * Returns the student data object on success.
   */
  async requireStudent() {
    const user = await this.loadMe();
    if (!user || user.isAdmin) {
      const path = window.location.pathname;
      const isSubDir = path.includes('/admin/') || path.includes('/student/');
      window.location.href = isSubDir ? '../index.html' : 'index.html';
      return null;
    }
    return user.student || user;
  },

  /* Convenience – used by sidebar badge hiding */
  can(perm) { return this.hasPermission(perm); },
};

window.Auth = Auth;

/* ── Backward-compat shims so old code that calls Storage.getCurrentUser() still works ── */
if (window.Storage_legacy) {
  Storage_legacy.getCurrentUser = () => Auth.getCurrentUser();
}
