/* ============================================================
   RP HUYE SMARTCARD – PDF / Print Generator
   Uses html2canvas + jsPDF for card PDF export
   ============================================================ */

'use strict';

const PDFGen = {
  /* Download a single card as PDF */
  async downloadCard(cardFrontEl, cardBackEl, filename = 'student-card.pdf') {
    if (typeof html2canvas === 'undefined' || typeof jspdf === 'undefined') {
      Toast.warning('PDF library not loaded', 'Please try using the Print option instead.');
      return;
    }

    Toast.info('Generating PDF…', 'Please wait.');

    try {
      const { jsPDF } = jspdf;

      // CR-80 card dimensions in mm
      const W = 85.6, H = 54;
      const pdf = new jsPDF({ orientation:'landscape', unit:'mm', format:[W, H] });

      // Front side
      const frontCanvas = await html2canvas(cardFrontEl, {
        scale: 3,
        useCORS: true,
        allowTaint: true,
        backgroundColor: '#ffffff',
      });
      pdf.addImage(frontCanvas.toDataURL('image/jpeg', 0.95), 'JPEG', 0, 0, W, H);

      if (cardBackEl) {
        pdf.addPage([W, H], 'landscape');
        const backCanvas = await html2canvas(cardBackEl, {
          scale: 3,
          useCORS: true,
          allowTaint: true,
          backgroundColor: '#ffffff',
        });
        pdf.addImage(backCanvas.toDataURL('image/jpeg', 0.95), 'JPEG', 0, 0, W, H);
      }

      pdf.save(filename);
      Toast.success('PDF Downloaded', filename);
    } catch (e) {
      console.error('PDF generation error:', e);
      Toast.error('PDF Error', 'Could not generate PDF. Try using Print instead.');
    }
  },

  /* Print the card using print CSS */
  printCard(cardContainerEl) {
    if (!cardContainerEl) { window.print(); return; }

    // Create a temporary print wrapper that the CSS targets
    const existing = document.querySelector('.print-card-area');
    if (existing) existing.remove();

    const wrapper = document.createElement('div');
    wrapper.className = 'print-card-area';
    wrapper.style.cssText = 'position:fixed;left:0;top:0;z-index:999999;background:white;padding:10mm;';

    // Deep clone to avoid modifying the live card
    const clone = cardContainerEl.cloneNode(true);
    // Remove any flipped state so front is showing first
    clone.querySelectorAll('.id-card-flip.flipped').forEach(el => el.classList.remove('flipped'));
    wrapper.appendChild(clone);
    document.body.appendChild(wrapper);

    setTimeout(() => {
      window.print();
      setTimeout(() => wrapper.remove(), 500);
    }, 150);
  },

  /* Generate bulk PDF */
  async downloadBulk(cardElements, filename = 'bulk-cards.pdf') {
    if (typeof html2canvas === 'undefined' || typeof jspdf === 'undefined') {
      Toast.warning('PDF library not loaded', 'Using print fallback.');
      window.print();
      return;
    }

    Toast.info(`Generating PDF for ${cardElements.length} cards…`, 'Please wait.');

    try {
      const { jsPDF } = jspdf;
      const W = 85.6, H = 54;
      const pdf = new jsPDF({ orientation:'landscape', unit:'mm', format:[W, H] });

      for (let i = 0; i < cardElements.length; i++) {
        if (i > 0) pdf.addPage([W, H], 'landscape');
        const canvas = await html2canvas(cardElements[i], {
          scale: 2,
          useCORS: true,
          allowTaint: true,
          backgroundColor: '#ffffff',
        });
        pdf.addImage(canvas.toDataURL('image/jpeg', 0.9), 'JPEG', 0, 0, W, H);
      }

      pdf.save(filename);
      Toast.success('Bulk PDF Downloaded', `${cardElements.length} cards saved to ${filename}`);
    } catch (e) {
      console.error('Bulk PDF error:', e);
      Toast.error('PDF Error', 'Could not generate bulk PDF.');
    }
  },
};

window.PDFGen = PDFGen;
