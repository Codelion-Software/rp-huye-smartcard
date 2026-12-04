/* ============================================================
   RP HUYE SMARTCARD – Form Validation Module
   ============================================================ */

'use strict';

const Validate = {
  rules: {
    required:    (v) => v != null && String(v).trim() !== '',
    email:       (v) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v),
    phone:       (v) => /^\+?\d{10,15}$/.test(v.replace(/\s/g,'')),
    minLen:      (v, n) => String(v).length >= n,
    maxLen:      (v, n) => String(v).length <= n,
    regNo:       (v) => /^\d{2}RP\d{5,}$/i.test(v),
    date:        (v) => !isNaN(Date.parse(v)),
    noSpecial:   (v) => /^[a-zA-Z0-9\s\-'\.]+$/.test(v),
    password:    (v) => v.length >= 8 && /[A-Z]/.test(v) && /[0-9]/.test(v),
  },

  messages: {
    required:    'This field is required.',
    email:       'Please enter a valid email address.',
    phone:       'Please enter a valid phone number (10–15 digits).',
    minLen:      (n) => `Minimum ${n} characters required.`,
    maxLen:      (n) => `Maximum ${n} characters allowed.`,
    regNo:       'Registration number format: 25RP10198',
    date:        'Please enter a valid date.',
    noSpecial:   'No special characters allowed.',
    password:    'Password must be at least 8 characters with one uppercase letter and one number.',
  },

  /* Validate a form element against a list of rule names */
  field(el, rules = [], customMsg = null) {
    const val = el.value;
    for (const rule of rules) {
      let ruleName = rule;
      let ruleArg  = null;

      if (typeof rule === 'object') {
        ruleName = rule.rule;
        ruleArg  = rule.arg;
      }

      const fn = this.rules[ruleName];
      if (!fn) continue;

      const valid = ruleArg !== null ? fn(val, ruleArg) : fn(val);
      if (!valid) {
        this._setInvalid(el, customMsg || (typeof this.messages[ruleName] === 'function' ? this.messages[ruleName](ruleArg) : this.messages[ruleName]));
        return false;
      }
    }
    this._setValid(el);
    return true;
  },

  _setInvalid(el, msg) {
    el.classList.add('is-invalid');
    el.classList.remove('is-valid');
    let fb = el.parentElement.querySelector('.invalid-feedback');
    if (!fb) {
      fb = document.createElement('div');
      fb.className = 'invalid-feedback';
      el.parentElement.appendChild(fb);
    }
    fb.textContent = msg;
  },

  _setValid(el) {
    el.classList.remove('is-invalid');
    el.classList.add('is-valid');
    const fb = el.parentElement.querySelector('.invalid-feedback');
    if (fb) fb.textContent = '';
  },

  clearAll(formEl) {
    formEl.querySelectorAll('.is-invalid, .is-valid').forEach(el => {
      el.classList.remove('is-invalid','is-valid');
    });
    formEl.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
  },

  /* Validate entire form by data attributes */
  form(formEl) {
    let valid = true;
    formEl.querySelectorAll('[data-validate]').forEach(el => {
      const rules = JSON.parse(el.getAttribute('data-validate') || '[]');
      const custom = el.getAttribute('data-validate-msg') || null;
      if (!this.field(el, rules, custom)) valid = false;
    });
    return valid;
  },

  /* Live validation */
  attachLive(formEl) {
    formEl.querySelectorAll('[data-validate]').forEach(el => {
      el.addEventListener('blur', () => {
        const rules  = JSON.parse(el.getAttribute('data-validate') || '[]');
        const custom = el.getAttribute('data-validate-msg') || null;
        this.field(el, rules, custom);
      });
      el.addEventListener('input', () => {
        if (el.classList.contains('is-invalid')) {
          el.classList.remove('is-invalid');
        }
      });
    });
  },
};

window.Validate = Validate;
