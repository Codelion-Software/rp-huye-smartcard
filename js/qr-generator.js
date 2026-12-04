/* ============================================================
   RP HUYE SMARTCARD – QR Code Generator
   Uses qrcode.js library (included via CDN)
   ============================================================ */

'use strict';

const QRGen = {
  /* Generate QR into a container element */
  generate(containerId, text, options = {}) {
    const el = typeof containerId === 'string'
      ? document.getElementById(containerId)
      : containerId;
    if (!el) return null;
    el.innerHTML = '';

    const defaults = {
      width:  100,
      height: 100,
      colorDark:  '#000000',
      colorLight: '#ffffff',
      correctLevel: QRCode.CorrectLevel.M,
    };
    const opts = { ...defaults, ...options };

    try {
      const qr = new QRCode(el, {
        text:         text || 'NO-DATA',
        width:        opts.width,
        height:       opts.height,
        colorDark:    opts.colorDark,
        colorLight:   opts.colorLight,
        correctLevel: opts.correctLevel,
      });
      return qr;
    } catch (e) {
      console.warn('QR generation failed:', e);
      el.innerHTML = `<div style="width:${opts.width}px;height:${opts.height}px;background:#eee;display:flex;align-items:center;justify-content:center;font-size:9px;color:#999;border:1px solid #ccc;border-radius:3px;">QR</div>`;
      return null;
    }
  },

  /* Generate a unique verification reference for a card */
  makeVerifyRef(regNo) {
    const ts = Date.now().toString(36).toUpperCase();
    const rnd = Math.random().toString(36).slice(2,6).toUpperCase();
    return `VRF-${regNo}-${ts}-${rnd}`;
  },

  /* Get the data URL of the QR canvas */
  getDataURL(containerId) {
    const el = typeof containerId === 'string'
      ? document.getElementById(containerId)
      : containerId;
    if (!el) return null;
    const canvas = el.querySelector('canvas');
    if (!canvas) {
      const img = el.querySelector('img');
      return img ? img.src : null;
    }
    return canvas.toDataURL('image/png');
  },
};

window.QRGen = QRGen;
