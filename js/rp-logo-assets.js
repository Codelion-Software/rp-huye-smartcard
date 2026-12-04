/* ============================================================
   RP RWANDA POLYTECHNIC — Branding Asset Module
   
   Provides the official RP logo and watermark PNG paths,
   resolves them relative to the calling page's depth,
   and patches SCHOOL + CardTemplate on load.
   
   Usage:
     Load this script BEFORE card-template.js.
     window.RP_LOGO.src       → logo PNG path
     window.RP_LOGO.fullSrc   → same PNG (has text beneath gear)
     window.RP_LOGO.watermarkSrc → watermark PNG path
   
   HTML usage:
     <img data-rp-logo src="" alt="Rwanda Polytechnic">
     <img data-rp-logo="watermark" src="" alt="">
   ============================================================ */

(function () {
  'use strict';

  /* ── Resolve asset path based on page directory depth ── */
  function assetPath(filename) {
    const p = window.location.pathname.replace(/\\/g, '/');
    // admin/ or student/ pages are one level deep from root
    const inSubDir = /\/(admin|student)\//.test(p);
    return (inSubDir ? '../' : '') + 'assets/' + filename;
  }

  const logoPath      = assetPath('rp-logo.png');
  const watermarkPath = assetPath('rp-watermark.png');

  window.RP_LOGO = {
    src:          logoPath,
    fullSrc:      logoPath,       /* same file — has gear + RP + RWANDA POLYTECHNIC */
    watermarkSrc: watermarkPath,
  };

  /* ── Patch SCHOOL object in card-template.js if already loaded ── */
  function patchSchool() {
    if (typeof SCHOOL !== 'undefined') {
      /* Override the getters with concrete paths */
      Object.defineProperty(SCHOOL, 'logo',      { get: () => logoPath,      configurable: true });
      Object.defineProperty(SCHOOL, 'watermark', { get: () => watermarkPath, configurable: true });
    }
  }

  patchSchool(); /* try immediately */

  document.addEventListener('DOMContentLoaded', () => {
    patchSchool(); /* try again after all scripts parsed */

    /* ── Inject real logo into every [data-rp-logo] img element ── */
    document.querySelectorAll('img[data-rp-logo]').forEach(el => {
      const val = el.getAttribute('data-rp-logo');
      const isWatermark = val === 'watermark';
      /* "full", "true", "" → logo PNG; "watermark" → watermark PNG */
      el.src = isWatermark ? watermarkPath : logoPath;
      el.style.display = '';
      /* hide sibling fallback SVG if any */
      el.addEventListener('load', () => {
        /* sibling fallback */
        const sib = el.nextElementSibling;
        if (sib && (sib.tagName === 'svg' || sib.id === 'sp-logo-fallback' || sib.id === 'login-logo-fallback' || sib.id === 'card-logo-fallback')) {
          sib.style.display = 'none';
        }
        /* parent fallback spans */
        const parentFallback = el.parentElement && el.parentElement.querySelector('.brand-initials');
        if (parentFallback) parentFallback.style.display = 'none';
      });
      el.addEventListener('error', () => {
        /* Show fallback if PNG can't load */
        el.style.display = 'none';
        const sib = el.nextElementSibling;
        if (sib) sib.style.display = '';
        const parentFallback = el.parentElement && el.parentElement.querySelector('.brand-initials');
        if (parentFallback) parentFallback.style.display = '';
      });
    });

    /* ── Apply watermark to [data-rp-watermark] backgrounds ── */
    document.querySelectorAll('[data-rp-watermark]').forEach(el => {
      el.style.backgroundImage = `url('${watermarkPath}')`;
    });
  });

})();
