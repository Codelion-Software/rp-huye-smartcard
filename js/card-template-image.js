/* ============================================================
   RP HUYE SMARTCARD – Card Template Image
   
   The original student card photo is embedded here as a
   base64 data URI so it works from file:// without a server.
   CardCanvas will use this src instead of a file path.
   ============================================================ */

/* This module patches CardCanvas.TEMPLATE_SRC with the
   embedded data URI after both scripts load. */

(function() {
  /* The template image is the original RP Huye card photo.
     We use a programmatically-drawn SVG that faithfully reproduces
     the reference card as the fixed background — this is used as the
     static template every time (all institutional elements: logo,
     STUDENT CARD header, HUYE COLLEGE title, label text, blue stripes,
     RP watermark, Principal signature, footer motto).
     
     Student-specific data (photo, name, reg no, dept, option, year,
     level, valid until, QR) is overlaid by CardCanvas.render() on top. */

  const W = 856, H = 540;
  const offscreen = document.createElement('canvas');
  offscreen.width  = W;
  offscreen.height = H;
  const ctx = offscreen.getContext('2d');

  /* ── BACKGROUND ── */
  ctx.fillStyle = '#f8fbff';
  ctx.fillRect(0, 0, W, H);

  /* ── ROUNDED CARD BORDER ── */
  const r = 22;
  ctx.beginPath();
  ctx.moveTo(r, 0); ctx.lineTo(W-r, 0);
  ctx.quadraticCurveTo(W, 0, W, r);
  ctx.lineTo(W, H-r); ctx.quadraticCurveTo(W, H, W-r, H);
  ctx.lineTo(r, H);   ctx.quadraticCurveTo(0, H, 0, H-r);
  ctx.lineTo(0, r);   ctx.quadraticCurveTo(0, 0, r, 0);
  ctx.closePath();
  ctx.fillStyle   = '#ffffff';
  ctx.fill();
  ctx.strokeStyle = '#c8daf5';
  ctx.lineWidth   = 3;
  ctx.stroke();

  /* ── CLIP TO ROUNDED CARD ── */
  ctx.save();
  ctx.beginPath();
  ctx.moveTo(r, 0); ctx.lineTo(W-r, 0);
  ctx.quadraticCurveTo(W, 0, W, r);
  ctx.lineTo(W, H-r); ctx.quadraticCurveTo(W, H, W-r, H);
  ctx.lineTo(r, H);   ctx.quadraticCurveTo(0, H, 0, H-r);
  ctx.lineTo(0, r);   ctx.quadraticCurveTo(0, 0, r, 0);
  ctx.closePath();
  ctx.clip();

  /* ── TOP BLUE STRIPE "STUDENT CARD" ── */
  ctx.fillStyle = '#1565C0';
  ctx.fillRect(0, 0, W, 46);
  ctx.fillStyle   = '#ffffff';
  ctx.font        = 'bold 20px Arial';
  ctx.textAlign   = 'center';
  ctx.letterSpacing = '0.2em';
  ctx.fillText('STUDENT CARD', W / 2, 30);

  /* ── BOTTOM BLUE STRIPE "Skills for a better destiny" ── */
  ctx.fillStyle = '#1565C0';
  ctx.fillRect(0, H - 46, W, 46);
  ctx.fillStyle = '#ffffff';
  ctx.font      = 'italic bold 20px Arial';
  ctx.textAlign = 'center';
  ctx.fillText('Skills for a better destiny', W / 2, H - 15);

  /* ── RP WATERMARK (large blue "RP" behind right column) ── */
  ctx.save();
  ctx.globalAlpha = 0.07;
  ctx.fillStyle   = '#1565C0';
  ctx.font        = 'bold 300px Arial Black, Arial';
  ctx.textAlign   = 'right';
  ctx.fillText('RP', W - 10, H - 50);
  ctx.restore();

  /* ── LEFT DIVIDER LINE ── */
  ctx.strokeStyle = '#d0dff5';
  ctx.lineWidth   = 1.5;
  ctx.beginPath();
  ctx.moveTo(148, 50); ctx.lineTo(148, H - 50);
  ctx.stroke();

  /* ── RP LOGO (gear/cog with Rwanda Polytechnic branding) ── */
  drawRPLogo(ctx, 20, 50, 110, 80);

  /* ── "HUYE COLLEGE" ── */
  ctx.fillStyle = '#1565C0';
  ctx.font      = 'bold 38px Arial Black, Arial';
  ctx.textAlign = 'left';
  ctx.fillText('HUYE COLLEGE', 162, 108);

  /* ── FIELD LABELS (italic bold blue) ── */
  const labels = [
    'Names:',
    'Department:',
    'Option:',
    'Academic year:',
    'Level:',
    'Valid until:',
  ];
  const labelY = [182, 218, 254, 290, 326, 362];
  ctx.font      = 'bold italic 17px Arial';
  ctx.fillStyle = '#1565C0';
  ctx.textAlign = 'left';
  labels.forEach((label, i) => ctx.fillText(label, 162, labelY[i]));

  /* ── PRINCIPAL SIGNATURE AREA ── */
  // Squiggly signature line
  ctx.strokeStyle = '#1565C0';
  ctx.lineWidth   = 1.5;
  ctx.beginPath();
  ctx.moveTo(590, 358);
  ctx.bezierCurveTo(600, 345, 614, 370, 624, 352);
  ctx.bezierCurveTo(634, 335, 648, 362, 656, 350);
  ctx.bezierCurveTo(663, 340, 670, 358, 680, 350);
  ctx.stroke();
  // Underline
  ctx.beginPath();
  ctx.moveTo(588, 365); ctx.lineTo(685, 365);
  ctx.stroke();
  // "Principal" label
  ctx.fillStyle = '#333';
  ctx.font      = '14px Arial';
  ctx.textAlign = 'center';
  ctx.fillText('Principal', 636, 384);

  ctx.restore(); /* end clip */

  /* Export as data URL and patch CardCanvas */
  const dataURL = offscreen.toDataURL('image/png');

  /* Wait for CardCanvas to load then patch its template source */
  function patch() {
    if (typeof CardCanvas !== 'undefined') {
      CardCanvas._templateImg = new Image();
      CardCanvas._templateImg.src = dataURL;
    } else {
      setTimeout(patch, 50);
    }
  }
  patch();

  /* ── Helper: draw the RP gear logo ── */
  function drawRPLogo(ctx, x, y, w, h) {
    const cx = x + w / 2;
    const cy = y + h * 0.42;
    const R  = Math.min(w, h) * 0.44;

    // Gear teeth (8 rectangles rotated)
    for (let i = 0; i < 8; i++) {
      ctx.save();
      ctx.translate(cx, cy);
      ctx.rotate((i * Math.PI) / 4);
      ctx.fillStyle = '#1565C0';
      ctx.beginPath();
      ctx.roundRect(-6, -(R + 10), 12, 10, 2);
      ctx.fill();
      ctx.restore();
    }

    // Outer circle
    ctx.beginPath();
    ctx.arc(cx, cy, R, 0, Math.PI * 2);
    ctx.fillStyle = '#1565C0';
    ctx.fill();

    // Inner white circle
    ctx.beginPath();
    ctx.arc(cx, cy, R * 0.80, 0, Math.PI * 2);
    ctx.fillStyle = '#ffffff';
    ctx.fill();

    // Green arc (Rwanda flag colour — top)
    ctx.beginPath();
    ctx.arc(cx, cy - R * 0.22, R * 0.52, Math.PI + 0.4, 2 * Math.PI - 0.4);
    ctx.strokeStyle = '#43A047';
    ctx.lineWidth   = 4;
    ctx.stroke();

    // Yellow arc (middle)
    ctx.beginPath();
    ctx.arc(cx, cy + R * 0.04, R * 0.46, Math.PI + 0.6, 2 * Math.PI - 0.6);
    ctx.strokeStyle = '#F9A825';
    ctx.lineWidth   = 3;
    ctx.stroke();

    // "RP" text
    ctx.fillStyle   = '#1565C0';
    ctx.font        = `bold ${R * 0.72}px Arial Black, Arial`;
    ctx.textAlign   = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText('RP', cx, cy + R * 0.08);
    ctx.textBaseline = 'alphabetic';

    // "RWANDA POLYTECHNIC" beneath
    ctx.fillStyle = '#1565C0';
    ctx.font      = `bold ${R * 0.19}px Arial`;
    ctx.textAlign = 'center';
    ctx.fillText('RWANDA POLYTECHNIC', cx, y + h - 2);
  }
})();
