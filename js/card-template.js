/* ============================================================
   RP HUYE SMARTCARD – Card HTML Template
   
   Single source of truth for the student ID card HTML.
   Matches the physical RP Huye card (reference image) exactly.
   
   Usage:
     CardTemplate.render(containerEl, student, card)
     CardTemplate.getHTML(ids)   → raw HTML string
   ============================================================ */

'use strict';

const CardTemplate = {

  /* ── Default ID prefix (override per page if needed) ── */
  prefix: 'ct',

  /* ─────────────────────────────────────────────────────────
     Build the full card HTML (front + back) and inject into
     containerEl.  Then populate with student + card data.
  ───────────────────────────────────────────────────────── */
  render(containerEl, student, card, prefix) {
    if (!containerEl) return;
    prefix = prefix || this.prefix;
    containerEl.innerHTML = this.getHTML(prefix);
    this.populate(containerEl, student, card, prefix);
    /* Generate QR after a short tick so QRCode lib can run */
    setTimeout(() => {
      if (card && card.verifyRef && typeof QRGen !== 'undefined') {
        const qrEl = containerEl.querySelector(`#${prefix}-qr`);
        if (qrEl) {
          qrEl.innerHTML = '';
          QRGen.generate(qrEl, card.verifyRef, { width: 56, height: 56 });
        }
      }
    }, 80);
  },

  /* ─────────────────────────────────────────────────────────
     Fill in student-specific fields.
     Called by render() and also by updateCardPreview() so
     data can be refreshed without rebuilding the entire DOM.
  ───────────────────────────────────────────────────────── */
  populate(containerEl, student, card, prefix) {
    prefix = prefix || this.prefix;
    if (!student) return;

    const set = (id, value) => {
      const el = containerEl.querySelector(`#${prefix}-${id}`);
      if (el) el.textContent = value || '—';
    };

    const expiryDate = card ? new Date(card.expiryDate) : null;
    const months = ['January','February','March','April','May','June',
                    'July','August','September','October','November','December'];

    /* Reg No: format matches reference "Reg No:25RP11291" (no space after colon) */
    set('regno', 'Reg No:' + student.regNo);

    /* Names: SURNAME Firstname — reference shows "UMUTONIWASE Amina" */
    set('names', student.fullName.toUpperCase());

    /* Department */
    const deptFull = (typeof Storage !== 'undefined') ? Storage.getDeptName(student.deptId) : (student.deptName || '');
    set('dept', deptFull);

    /* Option (programme) — strip "Advanced Diploma in" / "Diploma in" */
    const progFull = (typeof Storage !== 'undefined') ? Storage.getProgName(student.progId) : (student.progName || '');
    set('option', progFull.replace(/^Advanced Diploma in\s*/i,'').replace(/^Diploma in\s*/i,''));

    /* Academic year */
    const yearLabel = (typeof Storage !== 'undefined') ? Storage.getYearLabel(student.academicYear) : (student.academicYear || '');
    set('year', yearLabel);

    /* Level */
    const levelLabel = (typeof Storage !== 'undefined') ? Storage.getLevelName(student.level) : (student.level || '');
    set('level', levelLabel);

    /* Valid until — reference shows "August,2026" */
    if (expiryDate) {
      set('valid', months[expiryDate.getMonth()] + ',' + expiryDate.getFullYear());
    } else {
      set('valid', '—');
    }

    /* Student photo */
    const photoWrap = containerEl.querySelector(`#${prefix}-photowrap`);
    if (photoWrap) {
      if (student.photo) {
        photoWrap.innerHTML =
          `<img class="card-student-photo" src="${student.photo}" alt="Student photo"
                onerror="this.parentElement.innerHTML='<span class=\\'card-student-photo-placeholder\\'><i class=\\'bi bi-person-fill\\'></i></span>'">`;
      } else {
        photoWrap.innerHTML =
          `<div class="card-student-photo-placeholder"><i class="bi bi-person-fill"></i></div>`;
      }
    }
  },

  /* ─────────────────────────────────────────────────────────
     Returns the card HTML string.
     All dynamic IDs are prefixed so multiple instances
     on one page don't conflict.
  ───────────────────────────────────────────────────────── */
  getHTML(prefix) {
    prefix = prefix || this.prefix;
    return `
<div class="id-card-flip" id="${prefix}-flip">
  <div class="id-card-inner">

    <!-- ═══════════════ FRONT FACE ═══════════════ -->
    <div class="id-card-front" id="${prefix}-front">

      <!-- TOP ROW: logo-spacer left + "STUDENT CARD" banner right -->
      <div class="card-top-row">
        <div class="card-top-logo-spacer"></div>
        <div class="card-student-card-banner">
          <span>STUDENT CARD</span>
        </div>
      </div>

      <!-- BODY: left col + right col -->
      <div class="card-body-area">

        <!-- ── LEFT COLUMN ── -->
        <div class="card-left-col">

          <!-- RP Rwanda Polytechnic logo -->
          <div class="card-logo-wrap">
            <svg class="rp-logo-svg" viewBox="0 0 118 56" xmlns="http://www.w3.org/2000/svg">
              <!-- Gear body -->
              <circle cx="24" cy="22" r="15.5" fill="#1a7ec8"/>
              <!-- Gear teeth -->
              <rect x="21" y="3"  width="6" height="6" rx="1.2" fill="#1a7ec8"/>
              <rect x="21" y="35" width="6" height="6" rx="1.2" fill="#1a7ec8"/>
              <rect x="3"  y="19" width="6" height="6" rx="1.2" fill="#1a7ec8"/>
              <rect x="39" y="19" width="6" height="6" rx="1.2" fill="#1a7ec8"/>
              <rect x="7.5" y="7.5" width="5.5" height="5.5" rx="1" fill="#1a7ec8"
                    transform="rotate(45,10.25,10.25)"/>
              <rect x="7.5"  y="30.5" width="5.5" height="5.5" rx="1" fill="#1a7ec8"
                    transform="rotate(-45,10.25,33.25)"/>
              <rect x="31.5" y="7.5"  width="5.5" height="5.5" rx="1" fill="#1a7ec8"
                    transform="rotate(-45,34.25,10.25)"/>
              <rect x="31.5" y="30.5" width="5.5" height="5.5" rx="1" fill="#1a7ec8"
                    transform="rotate(45,34.25,33.25)"/>
              <!-- Inner white ring -->
              <circle cx="24" cy="22" r="11.5" fill="white"/>
              <!-- Centre hub -->
              <circle cx="24" cy="22" r="4.5" fill="#1a7ec8"/>

              <!-- Rwanda flag diagonal stripe (green over yellow) -->
              <clipPath id="${prefix}-gear-clip">
                <circle cx="24" cy="22" r="15.5"/>
              </clipPath>
              <g clip-path="url(#${prefix}-gear-clip)">
                <!-- Green stripe -->
                <polygon points="14,8 28,8 14,22" fill="#43A047" opacity="0.9"/>
                <!-- Yellow stripe -->
                <polygon points="14,22 28,8 36,8 20,22" fill="#F9A825" opacity="0.85"/>
              </g>

              <!-- "RP" bold text -->
              <text x="48" y="36"
                font-family="'Arial Black','Arial',sans-serif"
                font-size="36" font-weight="900" fill="#1a7ec8"
                letter-spacing="-1">RP</text>

              <!-- "RWANDA POLYTECHNIC" small text -->
              <text x="2" y="52"
                font-family="'Calibri','Arial',sans-serif"
                font-size="6.5" font-weight="700" fill="#1a7ec8"
                letter-spacing="0.5">RWANDA POLYTECHNIC</text>
            </svg>
          </div>

          <!-- Student photograph -->
          <div class="card-photo-wrap" id="${prefix}-photowrap">
            <div class="card-student-photo-placeholder">
              <i class="bi bi-person-fill"></i>
            </div>
          </div>

          <!-- Reg No -->
          <div class="card-reg-no" id="${prefix}-regno">Reg No:—</div>
        </div>

        <!-- ── RIGHT COLUMN ── -->
        <div class="card-right-col">

          <!-- HUYE COLLEGE heading -->
          <div class="card-college-name">HUYE COLLEGE</div>

          <!-- Names -->
          <div class="card-info-row">
            <span class="card-info-label">Names:</span>
            <span class="card-info-value" id="${prefix}-names">—</span>
          </div>

          <!-- Department -->
          <div class="card-info-row">
            <span class="card-info-label">Department:</span>
            <span class="card-info-value dept-value" id="${prefix}-dept">—</span>
          </div>

          <!-- Option -->
          <div class="card-info-row">
            <span class="card-info-label">Option:</span>
            <span class="card-info-value" id="${prefix}-option">—</span>
          </div>

          <!-- Academic year -->
          <div class="card-info-row">
            <span class="card-info-label">Academic year:</span>
            <span class="card-info-value" id="${prefix}-year">—</span>
          </div>

          <!-- Level -->
          <div class="card-info-row">
            <span class="card-info-label">Level:</span>
            <span class="card-info-value" id="${prefix}-level">—</span>
          </div>

          <!-- Valid until -->
          <div class="card-info-row">
            <span class="card-info-label">Valid until:</span>
            <span class="card-info-value" id="${prefix}-valid">—</span>
          </div>

          <!-- Signature + QR -->
          <div class="card-signature-area">
            <!-- QR code -->
            <div class="card-qr-block">
              <div id="${prefix}-qr"></div>
            </div>
            <!-- Principal signature -->
            <div class="card-signature-block">
              <!-- Cursive signature shape -->
              <svg class="card-signature-svg" viewBox="0 0 58 22" xmlns="http://www.w3.org/2000/svg">
                <path d="M4 16 Q10 4 18 10 Q24 15 30 6 Q36 -1 42 8 Q48 15 54 10"
                  stroke="#222" stroke-width="1.4" fill="none"
                  stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <div class="card-signature-line-el"></div>
              <div class="card-signature-label">Principal</div>
            </div>
          </div>

        </div><!-- /right col -->
      </div><!-- /body -->

      <!-- BOTTOM STRIPE -->
      <div class="card-footer-stripe">
        <span class="card-motto">Skills for a better destiny</span>
      </div>

    </div><!-- /front face -->

    <!-- ═══════════════ BACK FACE ═══════════════ -->
    <div class="id-card-back" id="${prefix}-back">
      <div class="card-back-title">
        <span>this card remains the property of:</span><br>
        RP/Integrated Polytechnic Regional College – Huye<br>
        Huye District – Southern Province
      </div>
      <div class="card-back-address">
        <p class="back-blue-text">P.O BOX: 572 HUYE-RWANDA</p>
        <p class="back-blue-text">E-mail: info@iprchuye.rp.ac.rw</p>
        <p class="back-blue-text">Website: www.iprchuye.rp.ac.rw</p>
      </div>
      <div class="card-back-divider"></div>
      <div class="card-back-footer">
        <p>if found please return to the <span>ABOVE ADDRESS</span><br>
        or to the nearest police station</p>
      </div>
    </div><!-- /back face -->

  </div><!-- /inner -->
</div><!-- /flip -->`;
  },

  /* ─────────────────────────────────────────────────────────
     Convenience: flip the card over
  ───────────────────────────────────────────────────────── */
  flip(prefix) {
    prefix = prefix || this.prefix;
    const el = document.getElementById(`${prefix}-flip`);
    if (el) el.classList.toggle('flipped');
  },

  /* ─────────────────────────────────────────────────────────
     Download card as PDF (CR-80 landscape)
  ───────────────────────────────────────────────────────── */
  async downloadPDF(prefix, student, filename) {
    prefix = prefix || this.prefix;
    if (typeof html2canvas === 'undefined' || typeof jspdf === 'undefined') {
      Toast.warning('PDF library not loaded', 'Please use the Print option instead.');
      return;
    }
    Toast.info('Generating PDF…', 'Please wait.');
    try {
      const { jsPDF } = jspdf;
      const W = 85.6, H = 54;
      const pdf = new jsPDF({ orientation: 'landscape', unit: 'mm', format: [W, H] });

      const frontEl = document.getElementById(`${prefix}-front`);
      if (frontEl) {
        const canvas = await html2canvas(frontEl, {
          scale: 3, useCORS: true, allowTaint: true, backgroundColor: '#ffffff',
        });
        pdf.addImage(canvas.toDataURL('image/jpeg', 0.97), 'JPEG', 0, 0, W, H);
      }

      const backEl = document.getElementById(`${prefix}-back`);
      if (backEl) {
        pdf.addPage([W, H], 'landscape');
        const backCanvas = await html2canvas(backEl, {
          scale: 3, useCORS: true, allowTaint: true, backgroundColor: '#ffffff',
        });
        pdf.addImage(backCanvas.toDataURL('image/jpeg', 0.97), 'JPEG', 0, 0, W, H);
      }

      pdf.save(filename || `RP-Card-${student ? student.regNo : 'card'}.pdf`);
      Toast.success('PDF Downloaded', filename || `RP-Card-${student ? student.regNo : 'card'}.pdf`);
    } catch(e) {
      console.error('PDF error:', e);
      Toast.error('PDF Error', 'Could not generate PDF. Use Print instead.');
    }
  },

  /* ─────────────────────────────────────────────────────────
     Print the card
  ───────────────────────────────────────────────────────── */
  printCard(prefix) {
    prefix = prefix || this.prefix;
    const flipEl = document.getElementById(`${prefix}-flip`);
    if (!flipEl) { window.print(); return; }

    const existing = document.querySelector('.print-card-area');
    if (existing) existing.remove();

    const wrapper = document.createElement('div');
    wrapper.className = 'print-card-area';
    wrapper.style.cssText = 'position:fixed;left:0;top:0;z-index:999999;background:white;padding:5mm;';
    const clone = flipEl.cloneNode(true);
    clone.querySelectorAll('.id-card-flip.flipped').forEach(el => el.classList.remove('flipped'));
    wrapper.appendChild(clone);
    document.body.appendChild(wrapper);

    setTimeout(() => {
      window.print();
      setTimeout(() => wrapper.remove(), 600);
    }, 160);
  },
};

window.CardTemplate = CardTemplate;
