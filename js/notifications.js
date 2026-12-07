/* ============================================================
   RP HUYE SMARTCARD – Notifications Module
   Every in-system notification also fires a Mailer email +
   SMS to the target student so they receive it at their
   registered email address.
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
      id:        'LOG' + Date.now(),
      adminId:   user?.id,
      adminName: user?.name,
      action:    'Notification Sent',
      target:    `"${title}" → ${targetType === 'all' ? 'All users' : targetId}`,
      category:  'notification',
      createdAt: new Date().toISOString(),
    });

    /* ── Deliver via email + SMS ── */
    if (typeof Mailer !== 'undefined') {
      this._deliverEmail(notif, title, message);
    }

    return notif;
  },

  /* Resolve target students and send email+SMS to each */
  _deliverEmail(notif, title, message) {
    const students = Storage.getStudents();
    let targets = [];

    if (notif.targetType === 'all') {
      targets = students;
    } else if (notif.targetType === 'student') {
      const s = Storage.getStudent(notif.targetId);
      if (s) targets = [s];
    } else if (notif.targetType === 'dept') {
      targets = students.filter(s => s.deptId === notif.targetId);
    }

    targets.forEach(student => {
      Mailer.email({
        student,
        subject: title,
        greeting: `Hello ${student.firstName || 'Student'},`,
        lines: [message],
        relatedTo: notif.id,
      });
      Mailer.sms({
        student,
        text: `RP-HUYE: ${title} – ${message.slice(0, 120)}`,
        relatedTo: notif.id,
      });
    });
  },

  /* Get notifications relevant to a user/student */
  getForUser(userId, deptId = null) {
    return Storage.getNotifications().filter(n =>
      n.targetType === 'all' ||
      (n.targetType === 'student' && n.targetId === userId) ||
      (n.targetType === 'dept'    && n.targetId === deptId)
    ).sort((a, b) => new Date(b.sentAt) - new Date(a.sentAt));
  },

  getUnreadCount(userId, deptId = null) {
    return this.getForUser(userId, deptId).filter(n => !n.readBy.includes(userId)).length;
  },
};

window.Notifications = Notifications;
