/* ============================================================
   RP HUYE SMARTCARD – Mailer Module (Simulated Email + SMS)
   ─────────────────────────────────────────────────────────
   This is a frontend simulation: real Gmail/SMS delivery needs
   a backend (SMTP service / SMS gateway). Messages composed
   here are stored in the local message outbox
   (rp_message_outbox) and rendered in a Gmail-like layout on
   the student "My Messages" page and the admin "Email / SMS
   Log" page.
   ============================================================ */

'use strict';

const Mailer = {

  SENDER_EMAIL: 'rp.smartcard@rp.ac.rw',
  SENDER_NAME:  'RP Huye SmartCard',
  SENDER_SMS:   'RP-HUYE',

  /* ── Low-level send ── */
  email({ student, subject, greeting = 'Hello,', lines = [], footer = null, relatedTo = null }) {
    if (!student) return null;
    const msg = {
      id:        'MSG' + Date.now() + Math.random().toString(36).slice(2, 4).toUpperCase(),
      channel:   'email',
      studentId: student.id,
      to:        student.email,
      from:      `${this.SENDER_NAME} <${this.SENDER_EMAIL}>`,
      subject,
      greeting,
      lines,
      footer:    footer || 'RP Huye SmartCard\nRwanda Polytechnic – Huye College',
      relatedTo,
      sentAt:    new Date().toISOString(),
    };
    Storage.addOutbox(msg);
    return msg;
  },

  sms({ student, text, relatedTo = null }) {
    if (!student) return null;
    const msg = {
      id:        'MSG' + Date.now() + Math.random().toString(36).slice(2, 4).toUpperCase(),
      channel:   'sms',
      studentId: student.id,
      to:        student.phone,
      from:      this.SENDER_SMS,
      text,
      relatedTo,
      sentAt:    new Date().toISOString(),
    };
    Storage.addOutbox(msg);
    return msg;
  },

  /* ── Both channels at once ── */
  notifyAll(student, { subject, lines, smsText, relatedTo }) {
    this.email({ student, subject, lines, relatedTo });
    this.sms({ student, text: smsText || subject, relatedTo });
  },

  /* ── Templates ── */

  /* Gmail-style verification code, per the requested format */
  verificationCode(student, code, { expiryMinutes = 10, purpose = 'portal sign-in' } = {}) {
    return this.email({
      student,
      subject: `RP Huye SmartCard verification code: ${code}`,
      greeting: `Hello ${student.firstName || ''},`.trim() + ',',
      lines: [
        `Your RP Huye SmartCard verification code is:`,
        code,
        `It expires in ${expiryMinutes} minutes. If you did not try to ${purpose}, ignore this email.`,
      ],
      relatedTo: 'verification',
    });
  },

  paymentReceived(student, payment) {
    this.notifyAll(student, {
      subject: `Card payment received – ${payment.refNo}`,
      lines: [
        'Your student ID card fee payment has been received.',
        `Reference: ${payment.refNo}`,
        `Amount: ${payment.amount.toLocaleString()} RWF (${payment.method})`,
        'Your card services (request, download and printing) are now unlocked.',
      ],
      smsText: `RP-HUYE: Payment of ${payment.amount.toLocaleString()} RWF received (Ref ${payment.refNo}). Card services unlocked.`,
      relatedTo: payment.id,
    });
  },

  cardRequestReceived(student, request) {
    this.notifyAll(student, {
      subject: `Card request received – ${request.refNo}`,
      lines: [
        'We have received your student ID card request.',
        `Reference: ${request.refNo}`,
        'You will be notified when it is reviewed and processed.',
      ],
      smsText: `RP-HUYE: Card request ${request.refNo} received and pending review.`,
      relatedTo: request.id,
    });
  },

  cardReady(student, card) {
    this.notifyAll(student, {
      subject: `Your student ID card is ready – ${card.cardNo}`,
      lines: [
        'Your student ID card has been generated.',
        `Card number: ${card.cardNo}`,
        'You can now download it from the portal or collect the printed copy at the Student Affairs office.',
      ],
      smsText: `RP-HUYE: Your ID card ${card.cardNo} is ready. Collect at Student Affairs office.`,
      relatedTo: card.id,
    });
  },

  requestApproved(student, request) {
    this.notifyAll(student, {
      subject: `Card request approved – ${request.refNo}`,
      lines: [
        `Your card request (${request.refNo}) has been approved.`,
        request.adminResponse || 'It will be processed shortly.',
      ],
      smsText: `RP-HUYE: Card request ${request.refNo} approved.`,
      relatedTo: request.id,
    });
  },

  requestRejected(student, request) {
    this.notifyAll(student, {
      subject: `Card request rejected – ${request.refNo}`,
      lines: [
        `Your card request (${request.refNo}) was rejected.`,
        `Reason: ${request.adminResponse || '—'}`,
        'You may submit a new request after addressing the reason above.',
      ],
      smsText: `RP-HUYE: Card request ${request.refNo} rejected. Check your email for details.`,
      relatedTo: request.id,
    });
  },

  infoUpdateResult(student, update, approved) {
    this.notifyAll(student, {
      subject: `Information update ${approved ? 'approved' : 'rejected'} – ${update.refNo}`,
      lines: approved ? [
        `Your information update request (${update.refNo}) was approved and applied to your record.`,
      ] : [
        `Your information update request (${update.refNo}) was rejected.`,
        `Reason: ${update.adminResponse || '—'}`,
      ],
      smsText: `RP-HUYE: Info update ${update.refNo} ${approved ? 'approved' : 'rejected'}.`,
      relatedTo: update.id,
    });
  },

  /* Admin-side system notice (e.g. a student submitted something) */
  adminAlert(subject, lines) {
    const msg = {
      id: 'MSG' + Date.now() + Math.random().toString(36).slice(2, 4).toUpperCase(),
      channel: 'email',
      studentId: null,
      to: 'cards@rp.ac.rw',
      from: `${this.SENDER_NAME} <${this.SENDER_EMAIL}>`,
      subject,
      greeting: 'Hello Administrator,',
      lines,
      footer: 'RP Huye SmartCard (system message)',
      relatedTo: 'admin-alert',
      sentAt: new Date().toISOString(),
    };
    Storage.addOutbox(msg);
    return msg;
  },

  /* ── Rendering helpers (Gmail-like layout) ── */
  renderEmail(m) {
    const date = new Date(m.sentAt);
    const dateStr = date.toLocaleDateString('en-GB', { weekday: 'short', day: 'numeric', month: 'short' }) +
      ', ' + date.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });
    return `
    <div class="gm-message">
      <div class="gm-subject">${escHtml(m.subject)}</div>
      <div class="gm-row">
        <div class="gm-avatar">${getInitials(m.from.replace(/<.*>/, ''))}</div>
        <div class="gm-meta">
          <div class="gm-from">${escHtml(m.from.split('<')[0].trim())} <span class="gm-addr">&lt;${escHtml((m.from.match(/<(.+)>/) || [])[1] || m.SENDER_EMAIL || '')}&gt;</span></div>
          <div class="gm-to">To me</div>
        </div>
        <div class="gm-date">${escHtml(dateStr)}</div>
      </div>
      <div class="gm-body">
        <p>${escHtml(m.greeting || 'Hello,')}</p>
        ${(m.lines || []).map(l => `<p>${escHtml(l)}</p>`).join('')}
        <p class="gm-footer">${escHtml(m.footer || '').replace(/\n/g, '<br>')}</p>
      </div>
    </div>`;
  },

  renderSms(m) {
    const date = new Date(m.sentAt);
    return `
    <div class="sms-message">
      <div class="d-flex justify-content-between">
        <strong class="sms-from">${escHtml(m.from || 'RP-HUYE')}</strong>
        <span class="sms-date">${date.toLocaleString('en-GB', { day:'2-digit', month:'short', hour:'2-digit', minute:'2-digit' })}</span>
      </div>
      <div class="sms-text">${escHtml(m.text)}</div>
    </div>`;
  },
};

window.Mailer = Mailer;
