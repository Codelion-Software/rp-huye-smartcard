/* ============================================================
   RP HUYE SMARTCARD – Canvas Card Engine
   
   Draws the ORIGINAL student card photo as a fixed background,
   then overlays student-specific information at measured
   pixel positions that match the reference image exactly.
   
   The template image is NEVER modified — student data is
   painted on top of it on a fresh canvas each time.
   ============================================================ */

'use strict';

const CardCanvas = {
  /* ── Physical card dimensions rendered at 2× for crispness ── */
  W: 856,   // 428 × 2  (CR-80 width at ~100dpi × 2)
  H: 540,   // 270 × 2

  /* ── Template image path ── */
  TEMPLATE_SRC: '../images/card-template-front.jpg',

  /* ── Cached template image ── */
  _templateImg: null,

  /* ─────────────────────────────────────────────────────────
     Load template once and cache it
  ───────────────────────────────────────────────────────── */
  loadTemplate() {
    return new Promise((resolve, reject) => {
      if (this._templateImg && this._templateImg.complete) {
        resolve(this._templateImg);
        return;
      }
      const img = new Image();
      img.crossOrigin = 'anonymous';
      img.onload  = () => { this._templateImg = img; resolve(img); };
      img.onerror = () => reject(new Error('Could not load card template image'));
      img.src = this.TEMPLATE_SRC;
    });
  },

  /* ─────────────────────────────────────────────────────────
     Main render function.
     Draws background + all student data onto a canvas.
     Returns the canvas element.
     
     studentData = {
       photo        : dataURL or ''
       fullName     : string
       regNo        : string
       deptName     : string
       progName     : string
       academicYear : string  e.g. "2025-2026"
       level        : string  e.g. "Level 6 Year 1"
       validUntil   : string  e.g. "August,2026"
       qrDataURL    : string  (PNG dataURL from QRGen)
     }
  ───────────────────────────────────────────────────────── */
  async render(studentData) {
    const W = this.W, H = this.H;
    const canvas = document.createElement('canvas');
    canvas.width  = W;
    canvas.height = H;
    const ctx = canvas.getContext('2d');

    /* 1 ── Draw the original template image as background */
    try {
      const tpl = await this.loadTemplate();
      ctx.drawImage(tpl, 0, 0, W, H);
    } catch(e) {
      /* Fallback: draw a white card so something renders */
      this._drawFallbackBackground(ctx, W, H);
    }

    /* 2 ── Student photograph
            Position measured from reference image:
            left column, below the RP logo
            x:14, y:94  size:118×148  (at 2× scale) */
    if (studentData.photo) {
      await this._drawPhoto(ctx, studentData.photo, 14, 94, 118, 148);
    }

    /* 3 ── Reg No (below photo, blue bold)
            x:14, y:254  centred in 118px width */
    ctx.save();
    ctx.font = 'bold 15px Arial';
    ctx.fillStyle = '#1565C0';
    ctx.textAlign = 'center';
    ctx.fillText('Reg No:' + studentData.regNo, 73, 260);
    ctx.restore();

    /* 4 ── Student information fields (right column)
            Each field:  label already on template → we write value only
            
            From reference image, the value starts right after the label colon.
            We write only the value text; the labels (Names:, Department:, etc.)
            are part of the original template image.
            
            Y positions measured per row (2× scale):
              Names           y ≈ 182
              Department      y ≈ 218
              Option          y ≈ 254
              Academic year   y ≈ 290
              Level           y ≈ 326
              Valid until     y ≈ 360
    */

    const VALUE_X     = 232;   /* x start for values (after label text) */
    const VALUE_COLOR = '#1a1a2e';
    const DEPT_COLOR  = '#1a1a2e';

    /* Names — same size/weight as reference */
    ctx.save();
    ctx.font = 'bold 20px Arial';
    ctx.fillStyle = VALUE_COLOR;
    ctx.textAlign = 'left';
    ctx.fillText(studentData.fullName, VALUE_X, 182);
    ctx.restore();

    /* Department — slightly smaller italic to match reference */
    ctx.save();
    ctx.font = 'italic 14px Arial';
    ctx.fillStyle = DEPT_COLOR;
    ctx.textAlign = 'left';
    const deptText = this._truncate(ctx, studentData.deptName, 580);
    ctx.fillText(deptText, VALUE_X, 218);
    ctx.restore();

    /* Option */
    ctx.save();
    ctx.font = 'bold 18px Arial';
    ctx.fillStyle = VALUE_COLOR;
    ctx.textAlign = 'left';
    ctx.fillText(this._truncate(ctx, studentData.progName, 380), VALUE_X, 254);
    ctx.restore();

    /* Academic year */
    ctx.save();
    ctx.font = 'bold 18px Arial';
    ctx.fillStyle = VALUE_COLOR;
    ctx.textAlign = 'left';
    ctx.fillText(studentData.academicYear, VALUE_X, 290);
    ctx.restore();

    /* Level */
    ctx.save();
    ctx.font = 'bold 18px Arial';
    ctx.fillStyle = VALUE_COLOR;
    ctx.textAlign = 'left';
    ctx.fillText(studentData.level, VALUE_X, 326);
    ctx.restore();

    /* Valid until */
    ctx.save();
    ctx.font = 'bold 18px Arial';
    ctx.fillStyle = VALUE_COLOR;
    ctx.textAlign = 'left';
    ctx.fillText(studentData.validUntil, VALUE_X, 362);
    ctx.restore();

    /* 5 ── QR code  (bottom-right of card body)
            Position: x:638, y:272  size:110×110 */
    if (studentData.qrDataURL) {
      await this._drawImage(ctx, studentData.qrDataURL, 638, 272, 110, 110);
    }

    return canvas;
  },

  /* ─────────────────────────────────────────────────────────
     Draw student photo clipped to a rectangle
  ───────────────────────────────────────────────────────── */
  _drawPhoto(ctx, src, x, y, w, h) {
    return new Promise(resolve => {
      const img = new Image();
      img.onload = () => {
        ctx.save();
        /* Clip to photo rectangle */
        ctx.beginPath();
        ctx.rect(x, y, w, h);
        ctx.clip();
        /* Cover-fit: maintain aspect ratio */
        const scale = Math.max(w / img.width, h / img.height);
        const sw = img.width  * scale;
        const sh = img.height * scale;
        const sx = x + (w - sw) / 2;
        const sy = y + (h - sh) / 2;
        ctx.drawImage(img, sx, sy, sw, sh);
        ctx.restore();
        /* Blue border around photo */
        ctx.save();
        ctx.strokeStyle = '#1565C0';
        ctx.lineWidth   = 2.5;
        ctx.strokeRect(x, y, w, h);
        ctx.restore();
        resolve();
      };
      img.onerror = resolve;  /* skip if photo missing */
      img.src = src;
    });
  },

  /* Generic image draw helper */
  _drawImage(ctx, src, x, y, w, h) {
    return new Promise(resolve => {
      const img = new Image();
      img.onload = () => { ctx.drawImage(img, x, y, w, h); resolve(); };
      img.onerror = resolve;
      img.src = src;
    });
  },

  /* Truncate text to fit within maxWidth */
  _truncate(ctx, text, maxWidth) {
    if (ctx.measureText(text).width <= maxWidth) return text;
    let t = text;
    while (t.length > 0 && ctx.measureText(t + '…').width > maxWidth) {
      t = t.slice(0, -1);
    }
    return t + '…';
  },

  /* Fallback card background if template image fails to load */
  _drawFallbackBackground(ctx, W, H) {
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, W, H);

    /* Blue top bar */
    ctx.fillStyle = '#1565C0';
    ctx.fillRect(0, 0, W, 36);
    ctx.fillStyle = '#ffffff';
    ctx.font = 'bold 14px Arial';
    ctx.textAlign = 'center';
    ctx.fillText('STUDENT CARD', W / 2, 23);

    /* Blue bottom bar */
    ctx.fillStyle = '#1565C0';
    ctx.fillRect(0, H - 36, W, 36);
    ctx.fillStyle = '#ffffff';
    ctx.font = 'italic bold 13px Arial';
    ctx.textAlign = 'center';
    ctx.fillText('Skills for a better destiny', W / 2, H - 12);

    /* "HUYE COLLEGE" */
    ctx.fillStyle = '#1565C0';
    ctx.font = 'bold 28px Arial Black, Arial';
    ctx.textAlign = 'left';
    ctx.fillText('HUYE COLLEGE', 160, 100);

    /* Labels */
    const labels = ['Names:', 'Department:', 'Option:', 'Academic year:', 'Level:', 'Valid until:'];
    const ys     = [182, 218, 254, 290, 326, 362];
    ctx.font = 'bold italic 16px Arial';
    ctx.fillStyle = '#1565C0';
    labels.forEach((l, i) => ctx.fillText(l, 160, ys[i]));

    /* "RP" watermark */
    ctx.save();
    ctx.globalAlpha = 0.07;
    ctx.fillStyle = '#1565C0';
    ctx.font = 'bold 220px Arial Black';
    ctx.textAlign = 'right';
    ctx.fillText('RP', W - 20, H - 30);
    ctx.restore();
  },

  /* ─────────────────────────────────────────────────────────
     High-level helper: build a card for a student record.
     Accepts the same objects used throughout storage.js.
  ───────────────────────────────────────────────────────── */
  async buildCard(student, card) {
    const expiryDate = card ? new Date(card.expiryDate) : null;
    const months = ['January','February','March','April','May','June',
                    'July','August','September','October','November','December'];

    /* Build QR data URL */
    let qrDataURL = '';
    if (card && card.verifyRef) {
      qrDataURL = await this._generateQRDataURL(card.verifyRef);
    }

    const deptName = (typeof Storage !== 'undefined') ? Storage.getDeptName(student.deptId)  : (student.deptName  || '');
    const progName = (typeof Storage !== 'undefined') ? Storage.getProgName(student.progId)   : (student.progName  || '');
    const yearLabel= (typeof Storage !== 'undefined') ? Storage.getYearLabel(student.academicYear) : (student.academicYear || '');
    const levelName= (typeof Storage !== 'undefined') ? Storage.getLevelName(student.level)   : (student.level     || '');

    const data = {
      photo        : student.photo || '',
      fullName     : student.fullName ? student.fullName.toUpperCase() : '',
      regNo        : student.regNo  || '',
      deptName     : deptName,
      progName     : progName.replace('Advanced Diploma in ','').replace('Diploma in ',''),
      academicYear : yearLabel,
      level        : levelName,
      validUntil   : expiryDate
                       ? months[expiryDate.getMonth()] + ',' + expiryDate.getFullYear()
                       : '',
      qrDataURL    : qrDataURL,
    };

    return this.render(data);
  },

  /* ─────────────────────────────────────────────────────────
     Generate QR code as a data URL using qrcode.js
  ───────────────────────────────────────────────────────── */
  _generateQRDataURL(text) {
    return new Promise(resolve => {
      const div = document.createElement('div');
      div.style.cssText = 'position:absolute;left:-9999px;top:-9999px';
      document.body.appendChild(div);
      try {
        new QRCode(div, {
          text: text,
          width:  128,
          height: 128,
          correctLevel: QRCode.CorrectLevel.M,
        });
        setTimeout(() => {
          const img = div.querySelector('img') || div.querySelector('canvas');
          const url = img ? (img.src || img.toDataURL()) : '';
          div.remove();
          resolve(url);
        }, 100);
      } catch(e) {
        div.remove();
        resolve('');
      }
    });
  },

  /* ─────────────────────────────────────────────────────────
     Mount a canvas card into a container element.
     Clears the container and appends the canvas.
     Returns the canvas element.
  ───────────────────────────────────────────────────────── */
  async mount(containerEl, student, card) {
    if (!containerEl) return null;
    containerEl.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:200px;color:#888;font-size:0.875rem"><i class="bi bi-hourglass-split me-2"></i>Building card…</div>';
    try {
      const canvas = await this.buildCard(student, card);
      /* Scale canvas to display size via CSS while keeping pixel density */
      canvas.style.width  = '100%';
      canvas.style.maxWidth = '428px';
      canvas.style.height = 'auto';
      canvas.style.borderRadius = '10px';
      canvas.style.boxShadow = '0 6px 24px rgba(13,33,55,0.22), 0 2px 6px rgba(0,0,0,0.12)';
      canvas.style.display = 'block';
      canvas.style.margin  = '0 auto';
      containerEl.innerHTML = '';
      containerEl.appendChild(canvas);
      return canvas;
    } catch(e) {
      containerEl.innerHTML = `<div class="alert alert-warning m-2" style="font-size:0.8rem"><i class="bi bi-exclamation-triangle me-2"></i>Card could not render: ${e.message}</div>`;
      return null;
    }
  },

  /* ─────────────────────────────────────────────────────────
     Download the rendered canvas as a PDF (CR-80 dimensions)
  ───────────────────────────────────────────────────────── */
  async downloadPDF(student, card, filename) {
    if (typeof jspdf === 'undefined') {
      Toast.warning('PDF library not loaded', 'Please try using Print instead.');
      return;
    }
    Toast.info('Generating PDF…', 'Please wait.');
    try {
      const canvas = await this.buildCard(student, card);
      const { jsPDF } = jspdf;
      const W = 85.6, H = 54;
      const pdf = new jsPDF({ orientation:'landscape', unit:'mm', format:[W, H] });
      pdf.addImage(canvas.toDataURL('image/jpeg', 0.97), 'JPEG', 0, 0, W, H);
      pdf.save(filename || `RP-Card-${student.regNo}.pdf`);
      Toast.success('PDF Downloaded', `RP-Card-${student.regNo}.pdf`);
    } catch(e) {
      Toast.error('PDF Error', e.message);
    }
  },

  /* Print the card canvas */
  async printCard(student, card) {
    const canvas = await this.buildCard(student, card);
    if (!canvas) return;
    const dataURL = canvas.toDataURL('image/png');
    const win = window.open('', '_blank');
    win.document.write(`<!DOCTYPE html>
<html><head>
<style>
  @page { size: 85.6mm 54mm landscape; margin: 0; }
  body { margin: 0; padding: 0; }
  img  { width: 85.6mm; height: 54mm; display: block; }
</style>
</head><body>
<img src="${dataURL}" onload="window.print();window.close()">
</body></html>`);
    win.document.close();
  },
};

window.CardCanvas = CardCanvas;
