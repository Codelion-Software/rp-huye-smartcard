/* ============================================================
   RP HUYE SMARTCARD – API Configuration
   Override API_BASE here if the app moves to a different path.
   ============================================================ */
'use strict';

/* Detected from this script's own URL, so the project works in any folder. */
const APP_BASE = new URL('../', document.currentScript.src).pathname;
const API_BASE = APP_BASE + 'api';
window.APP_BASE = APP_BASE;

window.API_BASE = API_BASE;
