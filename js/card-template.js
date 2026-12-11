
/*
 * HUYE COLLEGE — Student Card Demonstration
 * Front + Back
 * Preserves the CardTemplate API:
 * render, populate, getHTML, flip, downloadPDF, printCard
 */

'use strict';

const SCHOOL = {
  name: 'HUYE COLLEGE',
  parentName: 'RWANDA POLYTECHNIC',
  backTitle: 'RP / INTEGRATED POLYTECHNIC\nREGIONAL COLLEGE - HUYE',
  motto: 'Skills for a better destiny',

  poBox: 'P.O BOX: 572 HUYE-RWANDA',
  district: 'Huye District – Southern Province',
  email: 'info@iprchuye.rp.ac.rw',
  website: 'www.iprchuye.rp.ac.rw',

  /* Paths resolved at runtime by rp-logo-assets.js.
     Falls back to PNG in assets/ relative to the page. */
  get logo() {
    if (window.RP_LOGO && window.RP_LOGO.src) return window.RP_LOGO.src;
    const p = window.location.pathname.replace(/\\/g, '/');
    const sub = /\/(admin|student)\//.test(p);
    return (sub ? '../' : '') + 'assets/rp-logo.png';
  },
  get watermark() {
    if (window.RP_LOGO && window.RP_LOGO.watermarkSrc) return window.RP_LOGO.watermarkSrc;
    const p = window.location.pathname.replace(/\\/g, '/');
    const sub = /\/(admin|student)\//.test(p);
    return (sub ? '../' : '') + 'assets/rp-watermark.png';
  },
};

const CardTemplate = {

  prefix: 'ct',

  // ----------------------------------
  // RENDER
  // ----------------------------------

  render(containerEl, student, card, prefix) {
    if (!containerEl) return;

    prefix = prefix || this.prefix;

    containerEl.innerHTML = this.getHTML(prefix);

    this.populate(
      containerEl,
      student || {},
      card || {},
      prefix
    );

    this.bindSideButtons(containerEl, prefix);
  },

  // ----------------------------------
  // FRONT / BACK BUTTONS
  // ----------------------------------

  bindSideButtons(containerEl, prefix) {

    const frontBtn = containerEl.querySelector(
      `#${prefix}-show-front`
    );

    const backBtn = containerEl.querySelector(
      `#${prefix}-show-back`
    );

    if (frontBtn) {
      frontBtn.addEventListener('click', () => {
        this.showSide('front', prefix);
      });
    }

    if (backBtn) {
      backBtn.addEventListener('click', () => {
        this.showSide('back', prefix);
      });
    }
  },

  showSide(side, prefix) {

    const el = document.getElementById(
      `${prefix || this.prefix}-flip`
    );

    if (!el) return;

    el.classList.toggle('flipped', side === 'back');

    const frontBtn = document.getElementById(
      `${prefix || this.prefix}-show-front`
    );

    const backBtn = document.getElementById(
      `${prefix || this.prefix}-show-back`
    );

    if (frontBtn) {
      frontBtn.setAttribute(
        'aria-pressed',
        String(side === 'front')
      );
    }

    if (backBtn) {
      backBtn.setAttribute(
        'aria-pressed',
        String(side === 'back')
      );
    }
  },

  // ----------------------------------
  // POPULATE STUDENT INFORMATION
  // ----------------------------------

  populate(containerEl, student, card, prefix) {

    prefix = prefix || this.prefix;

    if (!containerEl || !student) return;

    const find = id =>
      containerEl.querySelector(`#${prefix}-${id}`);

    const set = (id, value) => {

      const el = find(id);

      if (!el) return;

      el.textContent =
        value === undefined ||
        value === null ||
        value === ''
          ? '—'
          : String(value);
    };

    const lookup = (fn, key, fallback) => {

      try {

        if (
          typeof Storage !== 'undefined' &&
          typeof Storage[fn] === 'function'
        ) {
          return Storage[fn](key);
        }

      } catch (error) {
        console.warn('Storage lookup:', error);
      }

      return fallback || '';
    };

    // STUDENT INFORMATION

    set(
      'regno',
      'Reg No: ' + (student.regNo || '—')
    );

    set(
      'names',
      student.fullName || student.name
    );

    set(
      'dept',
      student.deptName || lookup(
        'getDeptName',
        student.deptId,
        student.deptName
      )
    );

    set(
      'option',
      String(
        student.progName || lookup(
          'getProgName',
          student.progId,
          student.progName
        ) || ''
      ).replace(
        /^(Advanced )?Diploma in\s*/i,
        ''
      )
    );

    set(
      'year',
      student.yearLabel || lookup(
        'getYearLabel',
        student.academicYear,
        student.academicYear
      )
    );

    set(
      'level',
      student.levelName || lookup(
        'getLevelName',
        student.level,
        student.level
      )
    );

    // VALIDITY DATE

    const expiry = card && card.expiryDate
      ? new Date(card.expiryDate)
      : null;

    set(
      'valid',
      expiry && !Number.isNaN(expiry.getTime())
        ? expiry.toLocaleDateString('en-GB', {
            month: 'long',
            year: 'numeric'
          })
        : ''
    );

    // SCHOOL LOGO

    const logo = find('school-logo');

    if (logo) {

      logo.src = SCHOOL.logo;

      logo.onerror = () => {
        logo.style.display = 'none';
      };
    }

    // SCHOOL WATERMARK

    const watermark = find('school-watermark');

    if (watermark) {

      watermark.src = SCHOOL.watermark;

      watermark.onerror = () => {
        watermark.style.display = 'none';
      };
    }

    // STUDENT PHOTO

    const photo = find('photowrap');

    if (photo) {

      photo.replaceChildren();

      if (student.photo) {

        const img = new Image();

        img.alt = 'Student photograph';

        img.onload = () => {
          photo.replaceChildren(img);
        };

        img.onerror = () => {
          photo.textContent = 'PHOTO';
        };

        img.src = student.photo;

      } else {

        photo.textContent = 'PHOTO';

      }
    }

    // UNIQUE QR VERIFICATION

    const qr = find('qr');

    if (qr) {

      qr.replaceChildren();

      const verificationValue =
        card &&
        (card.verifyUrl || card.verifyRef);

      if (
        verificationValue &&
        typeof QRGen !== 'undefined' &&
        typeof QRGen.generate === 'function'
      ) {

        try {

          QRGen.generate(
            qr,
            String(verificationValue),
            {
              width: 68,
              height: 68
            }
          );

        } catch (error) {

          console.error('QR generation failed:', error);

          qr.textContent = 'QR unavailable';

        }

      } else {

        qr.textContent = 'QR unavailable';

      }
    }
  },

  // ----------------------------------
  // HTML STRUCTURE
  // ----------------------------------

  getHTML(prefix) {

    prefix = prefix || this.prefix;

    const row = (label, id) => `
      <div class="card-info-row">

        <span class="card-info-label">
          ${label}:
        </span>

        <span
          class="card-info-value"
          id="${prefix}-${id}"
        >—</span>

      </div>
    `;

    return `

      <div class="card-preview-shell">

        <div
          class="id-card-flip"
          id="${prefix}-flip"
        >

          <div class="id-card-inner">

            <!-- =====================
                 FRONT SIDE
            ====================== -->

            <div
              class="id-card-front"
              id="${prefix}-front"
            >

              <!-- WATERMARK -->

              <img
                class="card-school-watermark"
                id="${prefix}-school-watermark"
                alt=""
              >

              <!-- HEADER -->

              <div class="card-header">

                <div class="card-logo-wrap">

                  <img
                    class="card-logo-image"
                    id="${prefix}-school-logo"
                    src="${SCHOOL.logo}"
                    alt="RP logo"
                  >

                </div>

                <div class="card-heading">

                  <div class="card-banner">
                    STUDENT CARD
                  </div>

                  <div class="card-college-name">
                    ${SCHOOL.name}
                  </div>

                </div>

              </div>

              <!-- BODY -->

              <div class="card-body-area">

                <!-- LEFT COLUMN -->

                <div class="card-left-col">

                  <div
                    class="card-photo-wrap"
                    id="${prefix}-photowrap"
                  >
                    PHOTO
                  </div>

                  <div
                    class="card-reg-no"
                    id="${prefix}-regno"
                  >
                    Reg No: —
                  </div>

                </div>

                <!-- RIGHT COLUMN -->

                <div class="card-right-col">

                  <div class="card-details">

                    ${row('Names', 'names')}

                    ${row('Department', 'dept')}

                    ${row('Option', 'option')}

                    ${row('Academic year', 'year')}

                    ${row('Level', 'level')}

                    ${row('Valid until', 'valid')}

                  </div>

                  <!-- QR AND AUTHORIZATION -->

                  <div class="card-approval-row">

                    <div class="card-qr-area">

                      <div
                        class="card-qr-block"
                        id="${prefix}-qr"
                      ></div>

                      <small>DEMO QR</small>

                    </div>

                    <div class="card-signature">

                      <div class="signature-line"></div>

                      <strong>Principal</strong>

                      <small>
                        Authorization area
                      </small>

                    </div>

                  </div>

                </div>

              </div>

              <!-- FOOTER -->

              <div class="card-footer-stripe">

                ${SCHOOL.motto}

              </div>

              <!-- DEMONSTRATION NOTICE -->

              <div class="card-watermark">
                DEMONSTRATION ONLY
              </div>

            </div>


            <!-- =====================
                 BACK SIDE
            ====================== -->

            <div
              class="id-card-back"
              id="${prefix}-back"
            >

              <img
                class="card-school-watermark"
                src="${SCHOOL.watermark}"
                alt=""
              >

              <div class="back-content">

                <p class="back-property">
                  This sample card remains the property of:
                </p>

                <h3 class="back-school">
                  RP / INTEGRATED POLYTECHNIC
                  REGIONAL COLLEGE - HUYE
                </h3>

                <p class="back-location">
                  ${SCHOOL.district}
                </p>

                <div class="back-contact">

                  <p>
                    ${SCHOOL.address}
                  </p>

                  <p>
                    E-mail:
                    <span>${SCHOOL.email}</span>
                  </p>

                  <p>
                    Website:
                    <span>${SCHOOL.website}</span>
                  </p>

                </div>

              </div>

              <div class="card-back-footer">

                If found, please return to the
                institution at the address above

                <br>

                or to the nearest police station.

              </div>

              <div class="card-watermark">
                DEMONSTRATION ONLY
              </div>

            </div>

          </div>

        </div>


        <!-- SIDE SWITCHING -->

        <div class="card-side-controls">

          <button
            type="button"
            id="${prefix}-show-front"
            class="card-side-button active"
            aria-pressed="true"
          >
            Show front
          </button>

          <button
            type="button"
            id="${prefix}-show-back"
            class="card-side-button"
            aria-pressed="false"
          >
            Show back
          </button>

        </div>

      </div>

    `;
  },

  // ----------------------------------
  // ORIGINAL FLIP API
  // ----------------------------------

  flip(prefix) {

    const el = document.getElementById(
      `${prefix || this.prefix}-flip`
    );

    if (!el) return;

    const showBack = !el.classList.contains('flipped');

    this.showSide(
      showBack ? 'back' : 'front',
      prefix
    );
  },

  // ----------------------------------
  // PDF DOWNLOAD
  // ----------------------------------

  async downloadPDF(prefix, student, filename) {

    prefix = prefix || this.prefix;

    const JsPDF =
      window.jspdf?.jsPDF ||
      window.jsPDF;

    if (
      typeof html2canvas === 'undefined' ||
      !JsPDF
    ) {

      alert(
        'PDF libraries are missing. Load html2canvas and jsPDF.'
      );

      return;
    }

    const stage = document.createElement('div');

    stage.className = 'card-export';

    document.body.appendChild(stage);

    try {

      const pdf = new JsPDF({
        orientation: 'landscape',
        unit: 'mm',
        format: [85.6, 54]
      });

      for (
        const [i, side] of ['front', 'back'].entries()
      ) {

        const face = document.getElementById(
          `${prefix}-${side}`
        );

        if (!face) {
          throw new Error('Card side not found');
        }

        const copy = face.cloneNode(true);

        copy.classList.add('export-face');

        const originalCanvas =
          face.querySelector('canvas');

        const copiedCanvas =
          copy.querySelector('canvas');

        if (originalCanvas && copiedCanvas) {

          copiedCanvas.width = originalCanvas.width;
          copiedCanvas.height = originalCanvas.height;

          copiedCanvas.getContext('2d').drawImage(
            originalCanvas,
            0,
            0
          );
        }

        stage.replaceChildren(copy);

        const canvas = await html2canvas(copy, {
          scale: 3,
          useCORS: true,
          backgroundColor: '#ffffff',
          logging: false
        });

        if (i > 0) {
          pdf.addPage([85.6, 54], 'landscape');
        }

        pdf.addImage(
          canvas.toDataURL('image/png'),
          'PNG',
          0,
          0,
          85.6,
          54
        );
      }

      const regNo =
        student?.regNo || 'sample';

      const outputName =
        filename ||
        `Huye-College-Demo-${regNo}.pdf`;

      pdf.save(outputName);

    } catch (error) {

      console.error('PDF error:', error);

      alert('PDF generation failed. Please try Print.');

    } finally {

      stage.remove();

    }
  },

  // ----------------------------------
  // PRINT BOTH SIDES
  // ----------------------------------

  printCard(prefix) {

    prefix = prefix || this.prefix;

    const source = document.getElementById(
      `${prefix}-flip`
    );

    if (!source) return;

    const area = document.createElement('div');

    area.className = 'print-card-area';

    ['front', 'back'].forEach(side => {

      const face = document.getElementById(
        `${prefix}-${side}`
      );

      if (!face) return;

      const clone = face.cloneNode(true);

      clone.classList.add('print-face');

      const originalCanvas =
        face.querySelector('canvas');

      const copiedCanvas =
        clone.querySelector('canvas');

      if (originalCanvas && copiedCanvas) {

        copiedCanvas.width = originalCanvas.width;
        copiedCanvas.height = originalCanvas.height;

        copiedCanvas.getContext('2d').drawImage(
          originalCanvas,
          0,
          0
        );
      }

      area.appendChild(clone);

    });

    document.body.appendChild(area);

    const cleanup = () => {
      area.remove();
      window.removeEventListener('afterprint', cleanup);
    };

    window.addEventListener('afterprint', cleanup);

    window.print();
  }

};


// GLOBAL API

window.CardTemplate = CardTemplate;
