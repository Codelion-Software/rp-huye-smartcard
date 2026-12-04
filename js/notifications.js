/* ============================================================
   RP HUYE SMARTCARD – Notifications Module
   ============================================================ */

'use strict';

const Notifications = {
  send({ title, message, category = 'announcement', targetType = 'all', targetId = null }) {
    const user = Auth.getCurrentUser();
    const notif = {
      id:         'N' + Date.now(),
      title,
      message,
      category,
      targetType, // 'all' | 'student' | 'dept' | 'year'
      targetId,   // studentId | deptId | yearId | null
      sentAt:     new Date().toISOString(),
      readBy:     [],
      sentBy:     user?.id || 'system',
    };
    Storage.addNotification(notif);
    Storage.addLog({
      id:         'LOG' + Date.now(),
      adminId:    user?.id,
      adminName:  user?.name,
      action:     'Notification Sent',
      target:     `"${title}" → ${targetType === 'all' ? 'All users' : targetId}`,
      category:   'notification',
      createdAt:  new Date().toISOString(),
    });
    return notif;
  },

  /* Get notifications relevant to a user/student */
  getForUser(userId, deptId = null) {
    return Storage.getNotifications().filter(n =>
      n.targetType === 'all' ||
      (n.targetType === 'student' && n.targetId === userId) ||
      (n.targetType === 'dept' && n.targetId === deptId)
    ).sort((a,b) => new Date(b.sentAt) - new Date(a.sentAt));
  },

  getUnreadCount(userId, deptId = null) {
    return this.getForUser(userId, deptId).filter(n => !n.readBy.includes(userId)).length;
  },
};

window.Notifications = Notifications;
