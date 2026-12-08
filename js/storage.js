/* ============================================================
   RP HUYE SMARTCARD – Storage Module (UI-preferences only)
   All application data now comes from the PHP API.
   Only harmless UI-state keys remain in localStorage.

   Permitted localStorage keys:
     sidebar_collapsed     – admin sidebar rail toggle
     sp_sidebar_collapsed  – student sidebar rail toggle
     sp_nav_*              – student nav group open/closed
     dept_view             – admin departments card/table toggle
   ============================================================ */
'use strict';

/* ── UI-preference helpers (safe to stay in localStorage) ── */
const UIPrefs = {
  get(key, def = null)    { try { return JSON.parse(localStorage.getItem(key)) ?? def; } catch { return def; } },
  set(key, val)           { localStorage.setItem(key, JSON.stringify(val)); },
  remove(key)             { localStorage.removeItem(key); },
};

window.UIPrefs = UIPrefs;

/* ── Lookup cache: loaded once per page from /academics, /departments, /programmes ── */
const Lookups = {
  _academics:    null,
  _departments:  null,
  _programmes:   null,

  async load() {
    const [a, d, p] = await Promise.all([
      this._academics   ? Promise.resolve({ data: this._academics })   : API.academics(),
      this._departments ? Promise.resolve({ data: this._departments }) : API.departments(),
      this._programmes  ? Promise.resolve({ data: this._programmes })  : API.programmes(),
    ]);
    this._academics   = a.data;
    this._departments = d.data;
    this._programmes  = p.data;
  },

  academics()   { return this._academics   || {}; },
  departments() { return this._departments || []; },
  programmes()  { return this._programmes  || []; },

  getDeptName(id)  { return (this._departments || []).find(d => d.id === id)?.name  || 'Unknown Department'; },
  getProgName(id)  { return (this._programmes  || []).find(p => p.id === id)?.name  || 'Unknown Programme'; },
  getProgCode(id)  { return (this._programmes  || []).find(p => p.id === id)?.code  || ''; },
  getLevelName(id) { return (this._academics?.levels || []).find(l => l.id === id)?.name || String(id); },
  getLevelShort(id){ return (this._academics?.levels || []).find(l => l.id === id)?.shortName || String(id); },
  getYearLabel(id) { return (this._academics?.years  || []).find(y => y.id === id)?.label || String(id); },
  getIntakeLabel(id){ return (this._academics?.intakes || []).find(i => i.id === id) || String(id); },
};

window.Lookups = Lookups;

/* ── BACKWARD-COMPAT STUB ──────────────────────────────────
   Old pages call Storage.xxx().  This stub logs a warning so
   we can track any missed migrations, but never crashes.
   ─────────────────────────────────────────────────────── */
const Storage = new Proxy({}, {
  get(target, prop) {
    /* Allow a few non-data helpers that may still be referenced */
    const passThrough = {
      getCurrentUser: () => Auth.getCurrentUser(),
      setCurrentUser: () => {},
      clearCurrentUser: () => {},
      getSettings: () => ({}),
      getAcademics: () => Lookups.academics(),
      getDepts: () => Lookups.departments(),
      getProgs: () => Lookups.programmes(),
      getDeptName: (id) => Lookups.getDeptName(id),
      getProgName: (id) => Lookups.getProgName(id),
      getProgCode: (id) => Lookups.getProgCode(id),
      getLevelName: (id) => Lookups.getLevelName(id),
      getYearLabel: (id) => Lookups.getYearLabel(id),
    };
    if (passThrough[prop]) return passThrough[prop];
    if (typeof prop === 'string' && !prop.startsWith('_')) {
      console.warn(`[Storage] '${prop}' called – migrate this call to the API.`);
    }
    return () => null;
  },
});

window.Storage = Storage;
