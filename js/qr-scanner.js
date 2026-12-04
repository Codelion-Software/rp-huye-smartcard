/* ============================================================
   RP HUYE SMARTCARD – QR Code Scanner Module
   Uses html5-qrcode library
   ⚠️ Camera access requires HTTPS or localhost
   ============================================================ */

'use strict';

const QRScanner = {
  _scanner: null,
  _scanning: false,

  async start(elementId, onResult) {
    if (this._scanning) return;

    const el = document.getElementById(elementId);
    if (!el) return;

    // Check library availability
    if (typeof Html5Qrcode === 'undefined') {
      console.warn('html5-qrcode not loaded');
      onResult({ error: 'library_unavailable' });
      return;
    }

    try {
      this._scanner = new Html5Qrcode(elementId);
      this._scanning = true;

      const config = {
        fps: 10,
        qrbox: { width: 220, height: 220 },
        aspectRatio: 1.0,
      };

      await this._scanner.start(
        { facingMode: 'environment' },
        config,
        (decodedText) => {
          if (decodedText) {
            onResult({ success: true, text: decodedText });
          }
        },
        (errorMsg) => {
          // ignore frame errors
        }
      );
    } catch (err) {
      this._scanning = false;
      let reason = 'unknown';
      if (err.toString().includes('permission')) reason = 'permission_denied';
      else if (err.toString().includes('NotFound')) reason = 'no_camera';
      else if (err.toString().includes('https')) reason = 'requires_https';
      onResult({ error: reason, message: err.toString() });
    }
  },

  async stop() {
    if (!this._scanner || !this._scanning) return;
    try {
      await this._scanner.stop();
      this._scanner.clear();
    } catch (e) {
      console.warn('Scanner stop error:', e);
    }
    this._scanner  = null;
    this._scanning = false;
  },

  isScanning() { return this._scanning; },
};

window.QRScanner = QRScanner;
