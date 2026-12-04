/* ============================================================
   RP HUYE SMARTCARD – Authentication Module (Demo Only)
   ⚠️ This is a frontend simulation. NOT production security.
   ============================================================ */

'use strict';

const Auth = {
  /* Simulate login for administration */
  adminLogin(email, password) {
    const users = Storage.getAdminUsers();
    const user  = users.find(u => u.email.toLowerCase() === email.toLowerCase() && u.password === password);
    if (!user) return { success: false, message: 'Invalid email or password. Please try again.' };
    const session = {
      id:        user.id,
      name:      user.name,
      email:     user.email,
      role:      user.role,
      roleLabel: user.roleLabel,
      avatar:    user.avatar,
      type:      'admin',
      loginAt:   new Date().toISOString(),
    };
    Storage.setCurrentUser(session);
    return { success: true, user: session };
  },

  /* Simulate login for student portal */
  studentLogin(regNo, password) {
    const student = Storage.getStudentByReg(regNo.trim().toUpperCase());
    if (!student) return { success: false, message: 'Registration number not found.' };
    // Demo: password is always first 4 chars of reg no + "Pass1"
    const demoPass = regNo.slice(0, 4).toLowerCase() + 'Pass1';
    if (password !== demoPass && password !== 'Student@123') {
      return { success: false, message: `Invalid password. Demo hint: use "${demoPass}" or "Student@123"` };
    }
    const session = {
      id:        student.id,
      name:      student.fullName,
      regNo:     student.regNo,
      email:     student.email,
      type:      'student',
      photo:     student.photo,
      loginAt:   new Date().toISOString(),
    };
    Storage.setCurrentUser(session);
    return { success: true, user: session };
  },

  logout() {
    Storage.clearCurrentUser();
    // Build a relative path back to index.html based on current path depth
    const path = window.location.pathname;
    const isSubDir = path.includes('/admin/') || path.includes('/student/');
    window.location.href = isSubDir ? '../index.html' : 'index.html';
  },

  getCurrentUser()     { return Storage.getCurrentUser(); },
  isLoggedIn()         { return !!Storage.getCurrentUser(); },
  isAdmin()            { const u = this.getCurrentUser(); return u && u.type === 'admin'; },
  isStudent()          { const u = this.getCurrentUser(); return u && u.type === 'student'; },

  hasPermission(action) {
    const u = this.getCurrentUser();
    if (!u) return false;
    if (u.role === 'super-admin') return true;
    const perms = {
      'card-officer':    ['view-students','generate-card','manage-cards','view-requests','process-requests','view-reports'],
      'registrar':       ['view-students','add-student','edit-student','view-reports','manage-academics'],
      'student-affairs': ['view-students','add-student','edit-student','view-requests','process-requests','send-notification'],
      'dept-admin':      ['view-students','view-reports'],
    };
    return (perms[u.role] || []).includes(action);
  },

  /* Guard – call at top of each admin page */
  requireAdmin() {
    if (!this.isLoggedIn() || !this.isAdmin()) {
      const path = window.location.pathname;
      const isSubDir = path.includes('/admin/') || path.includes('/student/');
      window.location.href = isSubDir ? '../index.html' : 'index.html';
      return false;
    }
    return true;
  },

  /* Guard – call at top of each student page */
  requireStudent() {
    if (!this.isLoggedIn() || !this.isStudent()) {
      const path = window.location.pathname;
      const isSubDir = path.includes('/admin/') || path.includes('/student/');
      window.location.href = isSubDir ? '../index.html' : 'index.html';
      return false;
    }
    return true;
  },
};

window.Auth = Auth;
