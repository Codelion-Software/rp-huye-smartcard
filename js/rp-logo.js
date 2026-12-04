/* ============================================================
   RP RWANDA POLYTECHNIC LOGO — SVG string
   Matches the official RP logo visible in the reference card:
   - Blue gear/cog shape integrated with letter R
   - Bold blue "RP" text
   - Green & yellow diagonal stripe (Rwanda flag colours)
   - "RWANDA POLYTECHNIC" in small text beneath
   ============================================================ */

/* Returns an SVG string for the RP logo at the given width/height */
function getRPLogoSVG(w, h) {
  w = w || 118; h = h || 56;
  return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 118 56" width="${w}" height="${h}">
  <!-- Gear/cog icon (top-left part of logo) -->
  <g transform="translate(4,2)">
    <!-- Gear body -->
    <circle cx="20" cy="20" r="15.5" fill="#1a7ec8"/>
    <!-- Gear teeth (8 directions) -->
    <rect x="17" y="1"  width="6" height="6" rx="1" fill="#1a7ec8"/>
    <rect x="17" y="33" width="6" height="6" rx="1" fill="#1a7ec8"/>
    <rect x="1"  y="17" width="6" height="6" rx="1" fill="#1a7ec8"/>
    <rect x="33" y="17" width="6" height="6" rx="1" fill="#1a7ec8"/>
    <rect x="6"  y="6"  width="5" height="5" rx="1" fill="#1a7ec8" transform="rotate(45 8.5 8.5)"/>
    <rect x="6"  y="29" width="5" height="5" rx="1" fill="#1a7ec8" transform="rotate(-45 8.5 31.5)"/>
    <rect x="29" y="6"  width="5" height="5" rx="1" fill="#1a7ec8" transform="rotate(-45 31.5 8.5)"/>
    <rect x="29" y="29" width="5" height="5" rx="1" fill="#1a7ec8" transform="rotate(45 31.5 31.5)"/>
    <!-- Inner white circle -->
    <circle cx="20" cy="20" r="11" fill="white"/>
    <!-- Inner hole -->
    <circle cx="20" cy="20" r="4" fill="#1a7ec8"/>
  </g>

  <!-- Rwanda flag colour diagonal stripe on gear -->
  <line x1="12" y1="2"  x2="4"  y2="10" stroke="#43A047" stroke-width="3" stroke-linecap="round"/>
  <line x1="4"  y1="10" x2="12" y2="18" stroke="#F9A825" stroke-width="2.5" stroke-linecap="round"/>

  <!-- "RP" bold text -->
  <text x="48" y="34"
    font-family="'Arial Black','Arial',sans-serif"
    font-size="38"
    font-weight="900"
    fill="#1a7ec8"
    letter-spacing="-2">RP</text>

  <!-- "RWANDA POLYTECHNIC" small text -->
  <text x="4" y="52"
    font-family="'Arial','Calibri',sans-serif"
    font-size="6.2"
    font-weight="700"
    fill="#1a7ec8"
    letter-spacing="0.3">RWANDA POLYTECHNIC</text>
</svg>`;
}

window.getRPLogoSVG = getRPLogoSVG;
