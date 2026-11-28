<style>
/* ═══════════════════════════════════════
   SISWA SHARED NAV STYLES
   Include di <head> setiap halaman siswa
═══════════════════════════════════════ */

/* ── SIDEBAR DESKTOP ── */
.siswa-sidebar {
    width: 240px; height: 100vh; position: fixed; top: 0; left: 0;
    background: linear-gradient(160deg, #3478f6, #2147b8);
    padding: 24px 14px; color: white;
    display: flex; flex-direction: column; overflow-y: auto; z-index: 100;
}
.sb-brand { display: flex; align-items: center; gap: 11px; margin-bottom: 28px; padding: 0 6px; }
.sb-brand-icon {
    background: white; color: #2860d8; width: 38px; height: 38px;
    border-radius: 10px; display: grid; place-items: center; font-size: 17px; flex-shrink: 0;
}
.sb-brand-name { font-size: 14px; font-weight: 700; margin-bottom: 2px; }
.sb-brand-sub  { color: #d9e6ff; font-size: 10px; }
.sb-menu-title { color: #c5d8ff; font-size: 10px; letter-spacing: 1.4px; margin: 0 8px 10px; text-transform: uppercase; }
.sb-menu {
    display: flex; align-items: center; gap: 10px; color: #e1eaff;
    text-decoration: none; padding: 11px 12px; border-radius: 9px;
    font-size: 12px; margin-bottom: 4px; transition: background .15s;
}
.sb-menu i { width: 16px; text-align: center; }
.sb-menu:hover { background: rgba(255,255,255,.13); }
.sb-menu.active { background: white; color: #2860d8; font-weight: 700; }
.sb-footer {
    margin-top: auto; padding: 12px; border-radius: 10px;
    background: rgba(255,255,255,.12); font-size: 11px; line-height: 1.7;
}

/* ── BOTTOM NAV MOBILE ── */
.siswa-bottom-nav {
    display: none;
    position: fixed; bottom: 0; left: 0; right: 0; z-index: 100;
    background: white; border-top: 1px solid #e5edf8;
    box-shadow: 0 -2px 10px rgba(0,0,0,.08);
    height: 60px;
}
.siswa-bottom-nav a {
    flex: 1; display: flex; flex-direction: column; align-items: center;
    justify-content: center; gap: 3px; text-decoration: none;
    color: #8492a6; font-size: 10px; padding: 6px 0; transition: color .15s;
}
.siswa-bottom-nav a i { font-size: 18px; }
.siswa-bottom-nav a.active { color: #3478f6; }

/* ── MAIN CONTENT OFFSET ── */
.siswa-main { margin-left: 240px; min-height: 100vh; }

/* ── RESPONSIVE ── */
@media (max-width: 767px) {
    .siswa-sidebar     { display: none !important; }
    .siswa-bottom-nav  { display: flex !important; }
    .siswa-main        { margin-left: 0 !important; padding-bottom: 72px !important; }
}
</style>
