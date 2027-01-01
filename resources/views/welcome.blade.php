<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Unit OHS - PT. Semen Tonasa</title>
  <meta name="description" content="Sistem Unit OHS PT. Semen Tonasa untuk pengajuan izin kerja, notifikasi/OP/SPK, JSA, working permit, dan dokumentasi K3.">
  <meta name="robots" content="index,follow">
  <meta name="author" content="PT. Semen Tonasa">
  <meta name="theme-color" content="#065f46">
  <link rel="canonical" href="{{ url('/') }}">
  <meta property="og:title" content="Unit OHS - PT. Semen Tonasa">
  <meta property="og:description" content="Sistem Unit OHS PT. Semen Tonasa untuk pengajuan izin kerja, notifikasi/OP/SPK, JSA, working permit, dan dokumentasi K3.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="{{ url('/') }}">
  <meta property="og:image" content="{{ asset('images/logo-st2.png') }}">
  <meta property="og:site_name" content="Unit OHS - PT. Semen Tonasa">
  <meta name="twitter:card" content="summary">
  <meta name="twitter:title" content="Unit OHS - PT. Semen Tonasa">
  <meta name="twitter:description" content="Sistem Unit OHS PT. Semen Tonasa untuk pengajuan izin kerja, notifikasi/OP/SPK, JSA, working permit, dan dokumentasi K3.">
  <meta name="twitter:image" content="{{ asset('images/logo-st2.png') }}">
  <link rel="icon" type="image/png" href="{{ asset('images/logo-st2.png') }}?v=1">
  <link rel="apple-touch-icon" href="{{ asset('images/logo-st2.png') }}?v=1">

  {{-- Halaman ini mandiri tanpa Vite/CDN/video agar muat secepat kilat. --}}
  <script>document.documentElement.classList.add('js');</script>

  <style>
    :root {
      --emerald-950: #042921;
      --emerald-900: #064e3b;
      --emerald-800: #065f46;
      --emerald-700: #047857;
      --emerald-600: #059669;
      --emerald-500: #10b981;
      --emerald-100: #d1fae5;
      --emerald-50: #ecfdf5;
      --amber: #d97706;
      --amber-soft: #fef3c7;
      --blue: #2563eb;
      --blue-soft: #dbeafe;
      --red: #c8102e;
      --ink: #0f172a;
      --slate-700: #334155;
      --muted: #64748b;
      --line: #e2e8f0;
      --bg: #ffffff;
      --bg-soft: #f8fafc;
      --radius: 20px;
      --wrap: 1280px;
    }

    *, *::before, *::after { box-sizing: border-box; }
    html { scroll-behavior: smooth; -webkit-text-size-adjust: 100%; }
    body {
      margin: 0;
      font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      color: var(--ink);
      background: linear-gradient(180deg, #f1f5f9 0%, #f8fafc 32%, #ffffff 100%);
      line-height: 1.55;
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }
    img { max-width: 100%; display: block; }
    a { color: inherit; text-decoration: none; }
    button { font: inherit; color: inherit; cursor: pointer; }
    h1, h2, h3, p { margin: 0; }

    .wrap { width: 100%; max-width: var(--wrap); margin: 0 auto; padding-inline: 16px; }
    @media (min-width: 640px) { .wrap { padding-inline: 24px; } }
    .section { padding-block: 68px; }
    .section-soft { background: var(--bg-soft); }

    .eyebrow {
      display: inline-flex; align-items: center; gap: 8px;
      font-size: 12.5px; font-weight: 600; color: var(--emerald-700);
      background: var(--emerald-50); border: 1px solid var(--emerald-100);
      padding: 5px 12px; border-radius: 999px;
    }
    .eyebrow-dot {
      width: 7px; height: 7px; border-radius: 50%; background: var(--emerald-500);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, .2);
    }

    /* ===== Tombol ===== */
    .btn {
      display: inline-flex; align-items: center; justify-content: center; gap: 8px;
      min-height: 46px; padding: 0 22px; border-radius: 13px;
      font-weight: 600; font-size: 14.5px; border: 1px solid transparent;
      transition: transform .18s ease, background-color .18s ease, box-shadow .18s ease, border-color .18s ease;
      -webkit-tap-highlight-color: transparent;
    }
    .btn:active { transform: scale(.98); }
    .btn-primary {
      background: linear-gradient(135deg, var(--emerald-800), var(--emerald-700));
      color: #fff;
      box-shadow: 0 10px 24px -10px rgba(6, 95, 70, .6);
    }
    .btn-primary:hover {
      background: linear-gradient(135deg, var(--emerald-900), var(--emerald-800));
      box-shadow: 0 14px 28px -10px rgba(6, 95, 70, .7);
      transform: translateY(-1px);
    }
    .btn-ghost {
      background: #fff; color: var(--ink); border-color: var(--line);
      box-shadow: 0 2px 6px rgba(15, 23, 42, .04);
    }
    .btn-ghost:hover { border-color: #cbd5e1; background: #f8fafc; }
    .btn-sm { min-height: 38px; padding: 0 16px; font-size: 13.5px; border-radius: 11px; }

    /* ===== Floating Frosted Glass Header (Selaras Dashboard) ===== */
    .header-wrap {
      position: sticky; top: 0; z-index: 60;
      padding: calc(12px + env(safe-area-inset-top, 0px)) 12px 0;
    }
    @media (min-width: 640px) { .header-wrap { padding-inline: 24px; } }
    .header-bar {
      max-width: var(--wrap); margin: 0 auto;
      height: 64px; padding: 0 14px;
      border-radius: 18px;
      background: rgba(255, 255, 255, .88);
      backdrop-filter: saturate(170%) blur(16px);
      -webkit-backdrop-filter: saturate(170%) blur(16px);
      border: 1px solid rgba(226, 232, 240, .85);
      box-shadow: 0 8px 30px rgba(15, 23, 42, .06);
      display: flex; align-items: center; justify-content: space-between; gap: 14px;
      transition: box-shadow .2s ease, border-color .2s ease;
    }
    .header-wrap.is-scrolled .header-bar {
      box-shadow: 0 12px 34px rgba(15, 23, 42, .10);
      border-color: rgba(203, 213, 225, .95);
    }
    .brand { display: flex; align-items: center; gap: 11px; min-width: 0; }
    .logo-capsule {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 5px; border-radius: 12px;
      background: rgba(236, 253, 245, .85); border: 1px solid rgba(167, 243, 208, .75);
      flex: none;
    }
    .logo-capsule img {
      width: 30px; height: 30px; border-radius: 8px;
      background: #fff; padding: 2px; object-fit: contain;
      box-shadow: 0 1px 2px rgba(15, 23, 42, .08);
    }
    .brand-text { min-width: 0; }
    .brand-title {
      display: block; font-weight: 700; font-size: 14px; color: var(--ink);
      letter-spacing: -.015em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .brand-sub {
      display: block; font-size: 11.5px; color: var(--muted); white-space: nowrap;
    }
    .nav-links {
      display: none; align-items: center; gap: 26px;
      font-size: 13.5px; font-weight: 600; color: var(--slate-700);
    }
    .nav-links a { position: relative; padding: 4px 0; transition: color .18s ease; }
    .nav-links a:hover { color: var(--emerald-700); }
    .nav-links a::after {
      content: ""; position: absolute; left: 0; right: 0; bottom: -2px; height: 2px;
      border-radius: 99px; background: var(--emerald-600);
      transform: scaleX(0); transition: transform .2s ease;
    }
    .nav-links a:hover::after { transform: scaleX(1); }

    /* ===== Hero + Efek Ambient Cursor ===== */
    .hero {
      position: relative; overflow: hidden;
      background:
        radial-gradient(55% 65% at 80% 35%, rgba(16, 185, 129, .13), transparent 70%),
        radial-gradient(45% 45% at 12% 75%, rgba(6, 95, 70, .06), transparent 70%),
        linear-gradient(180deg, #f1f5f9 0%, #f0fdf7 55%, #ffffff 100%);
    }
    .hero::before {
      content: ""; position: absolute; inset: 0; pointer-events: none;
      background-image:
        linear-gradient(rgba(15, 23, 42, .035) 1px, transparent 1px),
        linear-gradient(90deg, rgba(15, 23, 42, .035) 1px, transparent 1px);
      background-size: 36px 36px;
      -webkit-mask-image: radial-gradient(75% 65% at 62% 42%, #000, transparent 78%);
              mask-image: radial-gradient(75% 65% at 62% 42%, #000, transparent 78%);
    }

    /* Interactive Cursor Spotlight & Ring (Desktop fine pointer only) */
    .cursor-glow {
      position: absolute; top: 0; left: 0; width: 420px; height: 420px;
      border-radius: 50%; pointer-events: none; z-index: 1;
      background: radial-gradient(circle, rgba(16, 185, 129, .18) 0%, rgba(5, 150, 105, .07) 38%, transparent 70%);
      transform: translate3d(-999px, -999px, 0);
      opacity: 0; transition: opacity .35s ease;
      will-change: transform;
    }
    .cursor-ring {
      position: fixed; top: 0; left: 0; width: 30px; height: 30px;
      border-radius: 50%; pointer-events: none; z-index: 90;
      border: 1.5px solid rgba(5, 150, 105, .45);
      background: rgba(16, 185, 129, .06);
      transform: translate3d(-999px, -999px, 0);
      opacity: 0;
      transition: opacity .25s ease, width .2s ease, height .2s ease, border-color .2s ease, background-color .2s ease;
      will-change: transform;
    }
    .cursor-ring.is-hover {
      width: 44px; height: 44px;
      border-color: rgba(5, 150, 105, .75);
      background: rgba(16, 185, 129, .14);
    }
    @media (hover: none), (pointer: coarse) {
      .cursor-glow, .cursor-ring { display: none !important; }
    }

    .hero-grid {
      position: relative; z-index: 2;
      display: grid; gap: 28px; align-items: center;
      padding-block: 34px 56px;
    }
    .hero-copy h1 {
      font-size: clamp(32px, 7.6vw, 54px); line-height: 1.08;
      letter-spacing: -.035em; font-weight: 800; margin-top: 16px;
      color: var(--ink);
    }
    .hero-copy h1 em {
      font-style: normal;
      background: linear-gradient(120deg, var(--emerald-700), var(--emerald-500));
      -webkit-background-clip: text; background-clip: text; color: transparent;
    }
    .hero-lead {
      margin-top: 16px; max-width: 520px;
      font-size: clamp(15px, 2vw, 16.5px); color: var(--slate-700);
    }
    .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 26px; }
    .hero-stats {
      margin-top: 28px; padding-top: 20px;
      border-top: 1px solid rgba(203, 213, 225, .65);
      display: flex; flex-wrap: wrap; gap: 14px 24px;
      font-size: 13px; font-weight: 600; color: var(--slate-700);
    }
    .hero-stat { display: inline-flex; align-items: center; gap: 7px; }
    .hero-stat svg { width: 16px; height: 16px; color: var(--emerald-600); flex: none; }

    /* ===== Real-Time 3D WebGL Diorama Stage (Retina HD, Zero Clipping) ===== */
    .diorama-col { position: relative; z-index: 4; }
    .diorama-shell {
      position: relative; width: 100%; max-width: 640px; margin: 0 auto;
      aspect-ratio: 1.06 / 1;
      min-height: 360px;
      border-radius: 28px;
      background: radial-gradient(circle at 52% 48%, rgba(255, 255, 255, .92) 0%, rgba(236, 253, 245, .62) 60%, rgba(241, 245, 249, .35) 100%);
      border: 1px solid rgba(203, 213, 225, .75);
      box-shadow: 0 26px 56px -28px rgba(6, 78, 59, .24), inset 0 1px 0 rgba(255, 255, 255, .9);
      overflow: visible;
      user-select: none; -webkit-user-select: none;
    }
    .diorama-canvas-wrap {
      position: absolute; inset: 0; z-index: 2;
      border-radius: 27px; overflow: hidden;
      cursor: grab;
    }
    .diorama-canvas-wrap:active { cursor: grabbing; }
    .diorama-fallback {
      position: absolute; inset: 8%; width: 84%; height: 84%;
      object-fit: contain; pointer-events: none; z-index: 1;
      transition: opacity .45s ease;
    }
    .diorama-fallback.is-hidden { opacity: 0; }

    /* Layer Pin Anotasi 3D (Selalu di Atas Kanvas & Tajam HD) */
    .pins3d-layer {
      position: absolute; inset: 0; z-index: 20;
      pointer-events: none; overflow: visible;
    }
    .pin3d {
      position: absolute; top: 0; left: 0;
      pointer-events: auto;
      display: inline-flex; align-items: center; gap: 6px;
      padding: 4px 10px 4px 4px;
      border-radius: 999px;
      border: 1.5px solid rgba(255, 255, 255, .95);
      background: rgba(15, 23, 42, .84);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      color: #fff;
      font-size: 11.5px; font-weight: 700; white-space: nowrap;
      box-shadow: 0 10px 24px -6px rgba(15, 23, 42, .38);
      transition: background-color .2s ease, border-color .2s ease, box-shadow .2s ease, opacity .25s ease;
      will-change: transform;
    }
    .pin3d:hover {
      background: var(--emerald-800);
      border-color: #a7f3d0;
      box-shadow: 0 14px 28px -6px rgba(6, 95, 70, .48);
      z-index: 25;
    }
    .pin3d.is-active {
      background: var(--emerald-700);
      border-color: #fff;
      box-shadow: 0 0 0 4px rgba(16, 185, 129, .28), 0 14px 28px -6px rgba(6, 95, 70, .5);
      z-index: 26;
    }
    .pin3d-num {
      width: 21px; height: 21px; border-radius: 50%; flex: none;
      display: grid; place-items: center;
      background: var(--pin-color, var(--emerald-500));
      color: #fff; font-size: 11px; font-weight: 800;
      box-shadow: 0 0 0 2px rgba(255, 255, 255, .28);
    }
    .pin3d-label { padding-right: 2px; }

    /* Kartu Info Kaca Mengambang (Atas Kiri agar Tidak Menutupi Objek 3D) */
    .zone-card {
      position: absolute; top: 14px; left: 14px; right: 14px; max-width: 340px; z-index: 30;
      padding: 13px 15px; border-radius: 16px;
      background: rgba(255, 255, 255, .92);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid rgba(226, 232, 240, .95);
      box-shadow: 0 18px 40px -14px rgba(15, 23, 42, .24);
      opacity: 0; pointer-events: none;
      transform: translateY(-8px);
      transition: opacity .26s ease, transform .26s ease;
    }
    .diorama-shell.is-zoomed .zone-card {
      opacity: 1; pointer-events: auto; transform: translateY(0);
    }
    .zone-card-top {
      display: flex; align-items: center; justify-content: space-between; gap: 10px;
    }
    .zone-badge {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 3px 10px; border-radius: 999px;
      font-size: 11px; font-weight: 700;
      background: var(--emerald-50); color: var(--emerald-700);
    }
    .zone-badge[data-tone="amber"] { background: var(--amber-soft); color: #92400e; }
    .zone-badge[data-tone="blue"] { background: var(--blue-soft); color: #1d4ed8; }
    .zone-reset {
      display: inline-flex; align-items: center; gap: 4px;
      padding: 4px 9px; border-radius: 9px;
      font-size: 11px; font-weight: 600; color: var(--slate-700);
      background: #f1f5f9; border: 1px solid var(--line);
      transition: background-color .18s ease, color .18s ease;
    }
    .zone-reset:hover { background: #e2e8f0; color: var(--ink); }
    .zone-title { margin-top: 7px; font-size: 14.5px; font-weight: 700; color: var(--ink); line-height: 1.3; }
    .zone-desc { margin-top: 4px; font-size: 12.5px; color: var(--muted); line-height: 1.45; }

    /* Navigasi Bawah ala Sketchfab (◀  1 / 4 · Zona  ▶) */
    .nav3d-bar {
      position: absolute; left: 50%; bottom: 14px; transform: translateX(-50%); z-index: 30;
      display: inline-flex; align-items: center; gap: 6px;
      padding: 5px 6px;
      border-radius: 999px;
      background: rgba(15, 23, 42, .82);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, .16);
      box-shadow: 0 12px 28px -8px rgba(15, 23, 42, .4);
      color: #fff; font-size: 12px; font-weight: 600;
      max-width: calc(100% - 24px);
    }
    .nav3d-btn {
      width: 28px; height: 28px; border-radius: 50%; border: 0;
      background: rgba(255, 255, 255, .12); color: #fff;
      display: grid; place-items: center; flex: none;
      transition: background-color .18s ease;
    }
    .nav3d-btn:hover { background: var(--emerald-600); }
    .nav3d-status {
      padding: 0 8px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
      min-width: 118px; text-align: center; font-variant-numeric: tabular-nums;
    }
    .nav3d-reset-pill {
      padding: 5px 10px; border-radius: 999px; border: 0;
      background: rgba(16, 185, 129, .24); color: #d1fae5;
      font-size: 11px; font-weight: 700; white-space: nowrap;
      transition: background-color .18s ease, color .18s ease;
    }
    .nav3d-reset-pill:hover { background: var(--emerald-600); color: #fff; }
    .nav3d-reset-pill[hidden] { display: none; }

    .diorama-hint {
      margin-top: 12px; text-align: center;
      font-size: 12px; font-weight: 500; color: var(--muted);
      display: flex; align-items: center; justify-content: center; gap: 6px;
    }

    /* ===== Section Header Reusable ===== */
    .sec-head-row {
      display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between;
      gap: 16px; margin-bottom: 32px;
    }
    .sec-head-row h2 {
      font-size: clamp(24px, 4.2vw, 34px); line-height: 1.18;
      letter-spacing: -.025em; font-weight: 800; margin-top: 12px;
    }
    .sec-head-row p { color: var(--muted); margin-top: 8px; max-width: 560px; font-size: 14.5px; }

    /* ===== Berita K3 ===== */
    .news-controls { display: inline-flex; align-items: center; gap: 8px; }
    .icon-btn {
      width: 40px; height: 40px; border-radius: 999px;
      border: 1px solid var(--line); background: #fff; color: var(--slate-700);
      display: inline-flex; align-items: center; justify-content: center;
      box-shadow: 0 2px 6px rgba(15, 23, 42, .04);
      transition: background-color .18s ease, border-color .18s ease, color .18s ease;
    }
    .icon-btn:hover { background: var(--emerald-50); border-color: var(--emerald-100); color: var(--emerald-700); }
    .news {
      display: grid; grid-auto-flow: column; grid-auto-columns: 84%; gap: 16px;
      overflow-x: auto; scroll-snap-type: x mandatory;
      padding: 4px 16px 20px; margin-inline: -16px; scroll-padding-inline: 16px;
      scrollbar-width: none;
    }
    .news::-webkit-scrollbar { display: none; }
    .news-card {
      scroll-snap-align: start; background: #fff;
      border: 1px solid var(--line); border-radius: var(--radius);
      overflow: hidden; display: flex; flex-direction: column;
      box-shadow: 0 12px 30px -22px rgba(15, 23, 42, .28);
      transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }
    .news-card:hover {
      transform: translateY(-4px);
      border-color: rgba(16, 185, 129, .4);
      box-shadow: 0 22px 38px -22px rgba(6, 78, 59, .28);
    }
    .news-card img { width: 100%; height: auto; aspect-ratio: 16 / 10; object-fit: cover; background: #eef2f6; }
    .news-body { padding: 18px; display: flex; flex-direction: column; gap: 8px; flex: 1; }
    .news-src {
      align-self: flex-start; font-size: 11.5px; font-weight: 700;
      color: var(--emerald-700); background: var(--emerald-50);
      padding: 3px 9px; border-radius: 999px;
    }
    .news-title { font-weight: 700; font-size: 16px; line-height: 1.35; color: var(--ink); }
    .news-desc { color: var(--muted); font-size: 13.5px; line-height: 1.5; }
    .news-link { margin-top: auto; padding-top: 6px; font-size: 13.5px; font-weight: 600; color: var(--emerald-700); }

    /* ===== Alur Pengajuan (Tab Vendor 13 Tahap vs PGO 3 Tahap) ===== */
    .flow-tabs {
      display: inline-flex; align-items: center; gap: 4px;
      padding: 4px; border-radius: 14px;
      background: #f1f5f9; border: 1px solid var(--line);
    }
    .flow-tab {
      padding: 8px 14px; border-radius: 10px; border: 0;
      background: transparent; font-size: 13px; font-weight: 600; color: var(--muted);
      transition: background-color .18s ease, color .18s ease, box-shadow .18s ease;
    }
    .flow-tab.is-active {
      background: var(--emerald-800); color: #fff;
      box-shadow: 0 4px 12px -4px rgba(6, 95, 70, .5);
    }
    .flow-grid {
      list-style: none; margin: 0; padding: 0;
      display: grid; gap: 12px; grid-template-columns: 1fr;
    }
    .flow-grid[hidden] { display: none; }
    .flow-card {
      display: flex; align-items: center; justify-content: space-between; gap: 12px;
      padding: 15px 16px; border-radius: 16px;
      background: #fff; border: 1px solid var(--line);
      transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease;
    }
    .flow-card:hover {
      border-color: rgba(16, 185, 129, .45);
      box-shadow: 0 10px 24px -18px rgba(6, 78, 59, .35);
      transform: translateY(-2px);
    }
    .flow-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .flow-num {
      flex: none; width: 34px; height: 34px; border-radius: 10px;
      display: grid; place-items: center;
      font-size: 12.5px; font-weight: 800;
      background: var(--emerald-50); color: var(--emerald-800);
      border: 1px solid var(--emerald-100);
    }
    .flow-title { font-size: 14px; font-weight: 600; color: var(--ink); line-height: 1.3; }
    .flow-sub { font-size: 12px; color: var(--muted); margin-top: 2px; }
    .flow-pill {
      flex: none; font-size: 11px; font-weight: 600;
      padding: 4px 9px; border-radius: 999px;
      background: #f1f5f9; color: var(--slate-700); white-space: nowrap;
    }
    .flow-card.is-final {
      grid-column: 1 / -1;
      background: linear-gradient(120deg, var(--emerald-950), var(--emerald-800));
      border-color: rgba(16, 185, 129, .35);
      color: #fff; padding: 18px 20px;
    }
    .flow-card.is-final .flow-num {
      background: rgba(255, 255, 255, .16); color: #fff; border-color: rgba(255, 255, 255, .25);
    }
    .flow-card.is-final .flow-title { color: #fff; font-size: 15px; }
    .flow-card.is-final .flow-sub { color: rgba(209, 250, 229, .85); }
    .flow-card.is-final .flow-pill {
      background: rgba(255, 255, 255, .16); color: #ecfdf5; border: 1px solid rgba(255, 255, 255, .24);
    }
    .pgo-grid { grid-template-columns: 1fr; }
    .pgo-note {
      margin-top: 14px; font-size: 13px; color: var(--muted);
      display: flex; align-items: center; gap: 8px;
    }

    /* ===== Poster K3 ===== */
    .poster-frame {
      background: #fff; border: 1px solid var(--line); border-radius: 24px;
      padding: 18px; box-shadow: 0 12px 32px -24px rgba(15, 23, 42, .22);
    }
    .poster-head {
      display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
      gap: 12px; padding-bottom: 16px; margin-bottom: 16px;
      border-bottom: 1px solid #f1f5f9;
    }
    .poster-head h2 { font-size: 18px; font-weight: 700; color: var(--ink); }
    .poster-img-wrap {
      border-radius: 16px; overflow: hidden; border: 1px solid #eef2f6; background: #f8fafc;
    }
    .poster-img-wrap img { width: 100%; height: auto; }

    /* ===== CTA Emerald (Selaras Toolbar Dashboard) ===== */
    .cta {
      position: relative; overflow: hidden; border-radius: 26px;
      padding: 40px 24px; text-align: center; color: #fff;
      border: 1px solid rgba(6, 95, 70, .45);
      box-shadow: 0 20px 44px -22px rgba(4, 41, 33, .55);
      background-color: #042921;
      background-image:
        linear-gradient(120deg, rgba(4, 41, 33, .95) 0%, rgba(6, 78, 59, .86) 55%, rgba(6, 95, 70, .80) 100%),
        url('{{ asset('images/bg-login.jpg') }}');
      background-size: cover; background-position: center 35%;
    }
    .cta h2 { font-size: clamp(24px, 4.5vw, 34px); letter-spacing: -.025em; font-weight: 800; }
    .cta p { color: rgba(209, 250, 229, .9); margin-top: 10px; font-size: 15px; }
    .cta .btn {
      margin-top: 24px; background: #fff; color: var(--emerald-900);
      box-shadow: 0 10px 24px -10px rgba(0, 0, 0, .35);
    }
    .cta .btn:hover { background: var(--emerald-50); transform: translateY(-1px); }

    /* ===== Footer ===== */
    .footer {
      border-top: 1px solid var(--line); background: #fff;
      padding-block: 32px calc(32px + env(safe-area-inset-bottom, 0px));
      color: var(--muted); font-size: 13px;
    }
    .footer-top {
      display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
      gap: 20px; padding-bottom: 20px; border-bottom: 1px solid #f1f5f9;
    }
    .footer-motto {
      display: inline-flex; align-items: center; gap: 6px; margin-top: 6px;
      padding: 4px 10px; border-radius: 999px;
      background: var(--emerald-50); color: var(--emerald-700);
      font-size: 11.5px; font-weight: 600;
    }
    .footer-links { display: flex; flex-wrap: wrap; gap: 18px; font-weight: 600; color: var(--slate-700); }
    .footer-links a:hover { color: var(--emerald-700); }
    .footer-bottom {
      margin-top: 16px; display: flex; flex-wrap: wrap; gap: 10px;
      align-items: center; justify-content: space-between; font-size: 12.5px;
    }

    /* ===== Reveal saat scroll ===== */
    .js .reveal { opacity: 0; transform: translateY(16px); transition: opacity .55s ease, transform .55s ease; }
    .js .reveal.in { opacity: 1; transform: none; }

    /* ===== Responsive Breakpoints ===== */
    @media (min-width: 640px) {
      .news { grid-auto-columns: calc((100% - 28px) / 2.2); }
      .flow-grid { grid-template-columns: repeat(2, 1fr); }
      .pgo-grid { grid-template-columns: repeat(3, 1fr); }
      .cta { padding: 54px 40px; }
      .poster-frame { padding: 24px; }
    }
    @media (min-width: 900px) {
      .nav-links { display: flex; }
      .section { padding-block: 84px; }
      .hero-grid {
        grid-template-columns: 1.02fr 1.08fr;
        gap: 36px;
        padding-block: 44px 72px;
      }
      .flow-grid { grid-template-columns: repeat(3, 1fr); }
      .news {
        grid-auto-columns: calc((100% - 48px) / 3);
        gap: 24px; margin-inline: 0; padding: 6px 0 22px; scroll-padding-inline: 0;
      }
    }
    @media (min-width: 1180px) {
      .flow-grid { grid-template-columns: repeat(4, 1fr); }
      .pgo-grid { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 479px) {
      .logo-capsule img + img { display: none; }
      .hotspot { padding: 4px 8px 4px 5px; font-size: 10.5px; }
    }
    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      .diorama-float, .steam-wisp, .kiln-glow, .pin-pulse { animation: none !important; }
      .cursor-glow, .cursor-ring { display: none !important; }
      .js .reveal { opacity: 1; transform: none; transition: none; }
    }
  </style>

  <script type="importmap">
  {
    "imports": {
      "three": "https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.min.js",
      "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.170.0/examples/jsm/"
    }
  }
  </script>
</head>

@php
  $isLoggedIn = \Illuminate\Support\Facades\Auth::check();
  $portalUrl = $isLoggedIn
      ? (\Illuminate\Support\Facades\Auth::user()?->usertype === 'admin' ? route('admin.dashboard') : route('dashboard'))
      : route('login');
  $portalLabel = $isLoggedIn ? 'Buka Dashboard' : 'Masuk';
  $portalCtaLabel = $isLoggedIn ? 'Buka Dashboard' : 'Masuk ke Sistem';

  $vendorSteps = [
      ['Notifikasi / OP / SPK', 'Form', true],
      ['Data Kontraktor', 'Form', false],
      ['BPJS Ketenagakerjaan', 'Upload', false],
      ['Job Safety Analysis (JSA)', 'Form', true],
      ['Working Permit', 'Form', true],
      ['Fakta Integritas', 'Upload', false],
      ['Sertifikasi AK3', 'Upload', false],
      ['KTP Pekerja', 'Upload', false],
      ['Surat Hasil MCU', 'Upload', false],
      ['Struktur Organisasi', 'Upload', false],
      ['Dokumen Safety Induction', 'Upload', false],
      ['Berita Acara Serah Terima', 'Upload', false],
      ['Surat Izin Kerja Terbit', 'TTD Digital', false],
  ];

  $pgoSteps = [
      ['Notifikasi / OP / SPK', 'Form', 'Pengajuan awal nomor notifikasi, OP, atau SPK pekerjaan internal.'],
      ['Job Safety Analysis (JSA)', 'Form', 'Identifikasi potensi bahaya dan langkah pengendalian risiko kerja.'],
      ['Working Permit', 'Form', 'Permit Umum dan 10 jenis permit khusus sesuai risiko pekerjaan.'],
  ];

  $hotspots = [
      [
          'id' => 'silo',
          'label' => 'Silo Kembar',
          'badge' => 'Ketinggian & Perancah',
          'tone' => 'emerald',
          'title' => 'Permit Ketinggian & Perancah',
          'desc' => 'Wajib verifikasi sertifikasi AK3, kelayakan full-body harness, dan persetujuan Admin K3 sebelum bekerja di ketinggian.',
          'color' => '#10b981',
          'anchor' => [-3.1, 4.75, -0.85],
          'camPos' => [1.8, 5.2, 5.0],
          'camTarget' => [-2.85, 2.35, -1.35],
      ],
      [
          'id' => 'kiln',
          'label' => 'Rotary Kiln',
          'badge' => 'Area Panas',
          'tone' => 'amber',
          'title' => 'Permit Risiko Panas & Gas Panas',
          'desc' => 'Wajib JSA terverifikasi, pengukuran paparan gas/suhu area, serta checklist APD tahan panas sebelum pengerjaan.',
          'color' => '#f59e0b',
          'anchor' => [2.55, 2.35, 0.25],
          'camPos' => [7.8, 4.4, 5.0],
          'camTarget' => [2.5, 1.8, -0.45],
      ],
      [
          'id' => 'gardu',
          'label' => 'Gardu Listrik',
          'badge' => 'Tegangan Tinggi',
          'tone' => 'blue',
          'title' => 'Permit Listrik Tegangan Tinggi',
          'desc' => 'Memerlukan prosedur LOTO (Lockout/Tagout), isolasi daya, dan otorisasi personel berkompeten K3 Listrik.',
          'color' => '#2563eb',
          'anchor' => [-2.9, 2.05, 1.38],
          'camPos' => [-0.1, 3.8, 6.8],
          'camTarget' => [-2.85, 0.85, 1.38],
      ],
      [
          'id' => 'gerbang',
          'label' => 'Gerbang K3',
          'badge' => 'Otorisasi Digital',
          'tone' => 'emerald',
          'title' => 'SIK Terbit & Tanda Tangan Digital',
          'desc' => 'Seluruh dokumen izin kerja terpantau real-time dan diterbitkan secara digital oleh Unit OHS PT. Semen Tonasa.',
          'color' => '#059669',
          'anchor' => [2.85, 2.35, 2.95],
          'camPos' => [7.0, 3.4, 7.6],
          'camTarget' => [2.75, 0.9, 3.05],
      ],
  ];
@endphp

<body>

{{-- Efek Lingkaran Kursor Interaktif (Khusus Desktop) --}}
<div class="cursor-ring" id="cursorRing" aria-hidden="true"></div>

{{-- ================= FLOATING FROSTED HEADER ================= --}}
<div class="header-wrap" id="headerWrap">
  <header class="header-bar">
    <a href="{{ url('/') }}" class="brand" aria-label="Unit Occupational Health and Safety PT. Semen Tonasa">
      <span class="logo-capsule">
        <img src="{{ asset('images/logo-k3-128.png') }}" width="30" height="30" alt="Logo K3">
        <img src="{{ asset('images/logo-st-128.png') }}" width="30" height="30" alt="Logo Semen Tonasa">
      </span>
      <span class="brand-text">
        <span class="brand-title">Unit Occupational Health &amp; Safety</span>
        <span class="brand-sub">PT. Semen Tonasa</span>
      </span>
    </a>

    <nav class="nav-links" aria-label="Navigasi halaman">
      @if ($news->isNotEmpty())
        <a href="#berita">Berita</a>
      @endif
      <a href="#alur">Alur</a>
      <a href="#poster">Poster K3</a>
    </nav>

    <a href="{{ $portalUrl }}" class="btn btn-primary btn-sm" data-cursor-hover>{{ $portalLabel }}</a>
  </header>
</div>

<main>

  {{-- ================= HERO ================= --}}
  <section class="hero" id="hero">
    <div class="cursor-glow" id="cursorGlow" aria-hidden="true"></div>

    <div class="wrap hero-grid">
      <div class="hero-copy">
        <span class="eyebrow"><span class="eyebrow-dot" aria-hidden="true"></span>Sistem Izin Kerja Digital</span>
        <h1>Izin kerja yang <em>aman</em>, cepat, dan tertelusur.</h1>
        <p class="hero-lead">
          Kelola pengajuan Notifikasi/OP/SPK, Data Kontraktor, JSA, hingga 11 jenis Working Permit dan penerbitan Surat Izin Kerja secara digital di lingkungan PT. Semen Tonasa.
        </p>

        <div class="hero-actions">
          <a href="{{ $portalUrl }}" class="btn btn-primary" data-cursor-hover>
            <span>{{ $portalCtaLabel }}</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
            </svg>
          </a>
          <a href="#alur" class="btn btn-ghost" data-cursor-hover>Lihat Alur</a>
        </div>

        <div class="hero-stats">
          <span class="hero-stat">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="m9 15 2 2 4-4"/></svg>
            11 Jenis Working Permit
          </span>
          <span class="hero-stat">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
            Tanda Tangan Digital
          </span>
          <span class="hero-stat">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            Tracking Real-Time
          </span>
        </div>
      </div>

      {{-- Diorama 3D WebGL Interaktif (Three.js Retina HD ala Sketchfab) --}}
      <div class="diorama-col">
        <div class="diorama-shell" id="dioramaShell">
          {{-- Poster fallback instan saat Three.js inisialisasi --}}
          <img
            src="{{ asset('images/hero-plant-3d.webp') }}"
            width="920"
            height="795"
            alt="Miniatur 3D Pabrik PT. Semen Tonasa dengan zona keselamatan kerja K3"
            class="diorama-fallback"
            id="dioramaFallback"
            fetchpriority="high"
            decoding="async"
          >

          {{-- Kanvas WebGL 3D Asli --}}
          <div class="diorama-canvas-wrap" id="plant3dCanvas" aria-label="Model 3D interaktif Pabrik PT. Semen Tonasa"></div>

          {{-- Layer Pin Anotasi 3D (Selalu tajam di atas kanvas) --}}
          <div class="pins3d-layer" id="pins3dLayer"></div>

          {{-- Kartu Kaca Detail Zona K3 (muncul saat klik pin / navigasi) --}}
          <div class="zone-card" id="zoneCard" role="region" aria-live="polite" aria-label="Detail zona keselamatan kerja">
            <div class="zone-card-top">
              <span class="zone-badge" id="zoneBadge">Zona K3</span>
              <button type="button" class="zone-reset" id="zoneReset" data-cursor-hover>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                <span>Tutup</span>
              </button>
            </div>
            <h3 class="zone-title" id="zoneTitle"></h3>
            <p class="zone-desc" id="zoneDesc"></p>
          </div>

          {{-- Navigasi Zona Bawah ala Sketchfab (◀  1 / 4  ▶) --}}
          <div class="nav3d-bar" id="nav3dBar" aria-label="Navigasi zona 3D">
            <button type="button" class="nav3d-btn" id="nav3dPrev" aria-label="Zona sebelumnya" data-cursor-hover>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
            </button>
            <span class="nav3d-status" id="nav3dStatus">Jelajahi 4 Zona K3</span>
            <button type="button" class="nav3d-btn" id="nav3dNext" aria-label="Zona berikutnya" data-cursor-hover>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
            </button>
            <button type="button" class="nav3d-reset-pill" id="nav3dReset" hidden data-cursor-hover>Reset</button>
          </div>
        </div>

        <p class="diorama-hint">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/></svg>
          <span>Seret untuk putar 360&deg; &bull; Scroll untuk zoom HD &bull; Klik nomor 1&ndash;4 untuk fokus zona</span>
        </p>
      </div>
    </div>
  </section>

  {{-- ================= BERITA K3 (dinamis; hilang bila belum ada berita aktif) ================= --}}
  @if ($news->isNotEmpty())
  <section class="section section-soft" id="berita">
    <div class="wrap">
      <div class="sec-head-row reveal">
        <div>
          <span class="eyebrow"><span class="eyebrow-dot" aria-hidden="true"></span>Berita &amp; Informasi K3</span>
          <h2>Kabar terbaru seputar keselamatan kerja.</h2>
        </div>

        <div class="news-controls" aria-label="Navigasi berita">
          <button type="button" class="icon-btn" id="newsPrev" aria-label="Berita sebelumnya" data-cursor-hover>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
          </button>
          <button type="button" class="icon-btn" id="newsNext" aria-label="Berita berikutnya" data-cursor-hover>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
          </button>
        </div>
      </div>

      <div class="news" id="newsTrack" data-interval="5000">
        @foreach ($news as $item)
          <a class="news-card" href="{{ $item->link }}" target="_blank" rel="noopener noreferrer" data-cursor-hover>
            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" width="640" height="400" loading="lazy" decoding="async">
            <div class="news-body">
              @if ($item->source_label)<span class="news-src">{{ $item->source_label }}</span>@endif
              <span class="news-title">{{ $item->title }}</span>
              <span class="news-desc">{{ $item->description }}</span>
              <span class="news-link">Baca selengkapnya &rarr;</span>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  {{-- ================= ALUR PENGAJUAN (Tab Vendor 13 Tahap vs Karyawan PGO 3 Tahap) ================= --}}
  <section class="section" id="alur">
    <div class="wrap">
      <div class="sec-head-row reveal">
        <div>
          <span class="eyebrow"><span class="eyebrow-dot" aria-hidden="true"></span>Alur Pengajuan</span>
          <h2>Dari notifikasi sampai Surat Izin Kerja.</h2>
          <p>Pilih peran Anda untuk melihat tahapan persetujuan yang perlu dilengkapi secara berurutan.</p>
        </div>

        <div class="flow-tabs" role="tablist" aria-label="Pilih alur pengajuan">
          <button type="button" class="flow-tab is-active" role="tab" aria-selected="true" data-flow-tab="vendor" data-cursor-hover>
            Vendor (13 Tahap)
          </button>
          <button type="button" class="flow-tab" role="tab" aria-selected="false" data-flow-tab="pgo" data-cursor-hover>
            Karyawan PGO (3 Tahap)
          </button>
        </div>
      </div>

      {{-- Daftar Vendor 13 Tahap --}}
      <ol class="flow-grid reveal" id="flowVendor" role="tabpanel">
        @foreach ($vendorSteps as $i => [$title, $type, $sharedPgo])
          <li class="flow-card {{ $loop->last ? 'is-final' : '' }}">
            <div class="flow-left">
              <span class="flow-num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
              <div>
                <div class="flow-title">{{ $title }}</div>
                @if ($loop->last)
                  <div class="flow-sub">Diterbitkan secara digital oleh Unit OHS PT. Semen Tonasa setelah seluruh tahap disetujui.</div>
                @endif
              </div>
            </div>
            <span class="flow-pill">{{ $type }}</span>
          </li>
        @endforeach
      </ol>

      {{-- Daftar Karyawan PGO 3 Tahap --}}
      <ol class="flow-grid pgo-grid" id="flowPgo" role="tabpanel" hidden>
        @foreach ($pgoSteps as $i => [$title, $type, $desc])
          <li class="flow-card">
            <div class="flow-left">
              <span class="flow-num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
              <div>
                <div class="flow-title">{{ $title }}</div>
                <div class="flow-sub">{{ $desc }}</div>
              </div>
            </div>
            <span class="flow-pill">{{ $type }}</span>
          </li>
        @endforeach
      </ol>

      <p class="pgo-note reveal">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="color:var(--emerald-600);flex:none" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
        <span>Setiap tahap memerlukan verifikasi Admin K3 sebelum membuka tahap berikutnya.</span>
      </p>
    </div>
  </section>

  {{-- ================= POSTER K3 ================= --}}
  <section class="section section-soft" id="poster">
    <div class="wrap">
      <div class="poster-frame reveal">
        <div class="poster-head">
          <div>
            <span class="eyebrow"><span class="eyebrow-dot" aria-hidden="true"></span>Kampanye Keselamatan</span>
            <h2 style="margin-top:10px">Poster K3 PT. Semen Tonasa</h2>
          </div>
          <a href="{{ asset('images/posterk3.jpg') }}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm" data-cursor-hover>
            <span>Buka Resolusi Penuh</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
          </a>
        </div>

        <figure style="margin:0">
          <div class="poster-img-wrap">
            <img src="{{ asset('images/posterk3-web.jpg') }}" width="1400" height="990" loading="lazy" decoding="async" alt="Poster K3 PT. Semen Tonasa">
          </div>
        </figure>
      </div>
    </div>
  </section>

  {{-- ================= CTA EMERALD ================= --}}
  <section class="section">
    <div class="wrap">
      <div class="cta reveal">
        <h2>Siap mengajukan izin kerja?</h2>
        <p>Masuk dengan akun yang telah didaftarkan oleh Unit OHS PT. Semen Tonasa.</p>
        <a href="{{ $portalUrl }}" class="btn" data-cursor-hover>
          <span>{{ $portalCtaLabel }}</span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
      </div>
    </div>
  </section>

</main>

{{-- ================= FOOTER ================= --}}
<footer class="footer">
  <div class="wrap">
    <div class="footer-top">
      <div>
        <div class="brand">
          <span class="logo-capsule">
            <img src="{{ asset('images/logo-k3-128.png') }}" width="28" height="28" alt="Logo K3">
            <img src="{{ asset('images/logo-st-128.png') }}" width="28" height="28" alt="Logo Semen Tonasa">
          </span>
          <span class="brand-text">
            <span class="brand-title">Unit Occupational Health &amp; Safety</span>
            <span class="brand-sub">PT. Semen Tonasa</span>
          </span>
        </div>
        <span class="footer-motto">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
          Berangkat sehat, pulang selamat
        </span>
      </div>

      <div class="footer-links">
        @if ($news->isNotEmpty())
          <a href="#berita">Berita</a>
        @endif
        <a href="#alur">Alur Pengajuan</a>
        <a href="#poster">Poster K3</a>
        <a href="#hero">Kembali ke atas &uarr;</a>
      </div>
    </div>

    <div class="footer-bottom">
      <span>&copy; {{ date('Y') }} PT. Semen Tonasa &middot; Unit Occupational Health &amp; Safety</span>
      <span>Sistem Informasi Izin Kerja K3</span>
    </div>
  </div>
</footer>

<script>
(() => {
  const headerWrap = document.getElementById('headerWrap');
  const onScroll = () => headerWrap.classList.toggle('is-scrolled', window.scrollY > 8);
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  // Reveal saat scroll
  const reveals = document.querySelectorAll('.reveal');
  if (reduce || !('IntersectionObserver' in window)) {
    reveals.forEach((el) => el.classList.add('in'));
  } else {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    reveals.forEach((el) => io.observe(el));
  }

  // Tab Alur Vendor vs PGO
  const flowTabs = document.querySelectorAll('[data-flow-tab]');
  const flowVendor = document.getElementById('flowVendor');
  const flowPgo = document.getElementById('flowPgo');
  flowTabs.forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.flowTab;
      flowTabs.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-selected', active ? 'true' : 'false');
      });
      if (flowVendor && flowPgo) {
        flowVendor.hidden = target !== 'vendor';
        flowPgo.hidden = target !== 'pgo';
      }
    });
  });

  // Carousel Berita + Panah Kiri/Kanan
  const news = document.getElementById('newsTrack');
  if (news) {
    const interval = Math.max(2000, parseInt(news.dataset.interval, 10) || 5000);
    let timer = null, hovering = false, visible = true;

    const getStepWidth = () => {
      const cards = news.querySelectorAll('.news-card');
      if (cards.length < 2) return 320;
      return cards[1].offsetLeft - cards[0].offsetLeft;
    };

    const advanceBy = (dir) => {
      const max = news.scrollWidth - news.clientWidth;
      if (max <= 2) return;
      const behavior = reduce ? 'auto' : 'smooth';
      const stepW = getStepWidth();
      if (dir > 0 && news.scrollLeft >= max - 2) news.scrollTo({ left: 0, behavior });
      else if (dir < 0 && news.scrollLeft <= 2) news.scrollTo({ left: max, behavior });
      else news.scrollBy({ left: dir * stepW, behavior });
    };

    const stop = () => { clearInterval(timer); timer = null; };
    const start = () => {
      stop();
      if (!hovering && visible && !document.hidden) timer = setInterval(() => advanceBy(1), interval);
    };

    document.getElementById('newsPrev')?.addEventListener('click', () => { stop(); advanceBy(-1); start(); });
    document.getElementById('newsNext')?.addEventListener('click', () => { stop(); advanceBy(1); start(); });

    news.addEventListener('pointerenter', () => { hovering = true; stop(); });
    news.addEventListener('pointerleave', () => { hovering = false; start(); });
    news.addEventListener('touchstart', stop, { passive: true });
    news.addEventListener('touchend', start, { passive: true });
    document.addEventListener('visibilitychange', start);
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(([e]) => { visible = e.isIntersecting; start(); }).observe(news);
    }
    start();
  }

  // ===== Efek Spotlight & Ring Kursor Interaktif (Khusus Desktop) =====
  const hero = document.getElementById('hero');
  if (!reduce && finePointer && hero) {
    const glow = document.getElementById('cursorGlow');
    const ring = document.getElementById('cursorRing');

    let gx = -999, gy = -999, cgx = -999, cgy = -999;
    let rx = -999, ry = -999, crx = -999, cry = -999;
    let raf = 0;

    const tick = () => {
      if (glow && gx > -500) {
        cgx += (gx - cgx) * 0.14;
        cgy += (gy - cgy) * 0.14;
        glow.style.transform = `translate3d(${(cgx - 210).toFixed(1)}px, ${(cgy - 210).toFixed(1)}px, 0)`;
      }
      if (ring && rx > -500) {
        crx += (rx - crx) * 0.22;
        cry += (ry - cry) * 0.22;
        const half = ring.classList.contains('is-hover') ? 22 : 15;
        ring.style.transform = `translate3d(${(crx - half).toFixed(1)}px, ${(cry - half).toFixed(1)}px, 0)`;
      }
      const movingGlow = Math.abs(gx - cgx) > 0.5 || Math.abs(gy - cgy) > 0.5;
      const movingRing = Math.abs(rx - crx) > 0.4 || Math.abs(ry - cry) > 0.4;
      raf = (movingGlow || movingRing) ? requestAnimationFrame(tick) : 0;
    };
    const kick = () => { if (!raf) raf = requestAnimationFrame(tick); };

    hero.addEventListener('pointermove', (e) => {
      const hr = hero.getBoundingClientRect();
      gx = e.clientX - hr.left;
      gy = e.clientY - hr.top;
      if (cgx < -500) { cgx = gx; cgy = gy; }
      if (glow) glow.style.opacity = '1';
      kick();
    }, { passive: true });

    hero.addEventListener('pointerleave', () => {
      if (glow) glow.style.opacity = '0';
    });

    window.addEventListener('pointermove', (e) => {
      rx = e.clientX; ry = e.clientY;
      if (crx < -500) { crx = rx; cry = ry; }
      if (ring) ring.style.opacity = '1';
      kick();
    }, { passive: true });

    document.addEventListener('pointerleave', () => {
      if (ring) ring.style.opacity = '0';
    });

    // Delegasi hover agar pin 3D dinamis juga memicu efek ring kursor
    document.addEventListener('pointerover', (e) => {
      if (e.target.closest?.('[data-cursor-hover]')) ring?.classList.add('is-hover');
    });
    document.addEventListener('pointerout', (e) => {
      if (e.target.closest?.('[data-cursor-hover]')) ring?.classList.remove('is-hover');
    });
  }
})();
</script>

{{-- Inisialisasi Modul Diorama 3D WebGL (Three.js) --}}
<script type="module">
import { initPlantDiorama3D } from '{{ asset('js/plant-diorama-3d.js') }}?v=1';

const shell = document.getElementById('dioramaShell');
const zoneBadge = document.getElementById('zoneBadge');
const zoneTitle = document.getElementById('zoneTitle');
const zoneDesc = document.getElementById('zoneDesc');
const zoneReset = document.getElementById('zoneReset');
const navStatus = document.getElementById('nav3dStatus');
const navReset = document.getElementById('nav3dReset');

const zones = @json($hotspots);

const diorama = initPlantDiorama3D({
  container: document.getElementById('plant3dCanvas'),
  pinsLayer: document.getElementById('pins3dLayer'),
  fallbackImg: document.getElementById('dioramaFallback'),
  logoUrl: '{{ asset('images/logo-st2.png') }}',
  zones,
  onZoneChange(zone) {
    if (!zone) {
      shell?.classList.remove('is-zoomed');
      if (navStatus) navStatus.textContent = 'Jelajahi 4 Zona K3';
      if (navReset) navReset.hidden = true;
      return;
    }
    if (zoneBadge) {
      zoneBadge.textContent = zone.badge || 'Zona K3';
      zoneBadge.dataset.tone = zone.tone || 'emerald';
    }
    if (zoneTitle) zoneTitle.textContent = zone.title || '';
    if (zoneDesc) zoneDesc.textContent = zone.desc || '';
    if (navStatus) navStatus.textContent = `${zone.index + 1} / ${zones.length} · ${zone.label}`;
    if (navReset) navReset.hidden = false;
    shell?.classList.add('is-zoomed');
  },
});

if (diorama) {
  document.getElementById('nav3dPrev')?.addEventListener('click', () => diorama.stepZone(-1));
  document.getElementById('nav3dNext')?.addEventListener('click', () => diorama.stepZone(1));
  navReset?.addEventListener('click', () => diorama.resetView());
  zoneReset?.addEventListener('click', () => diorama.resetView());
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && diorama.getActiveZone()) diorama.resetView();
  });
}
</script>

</body>
</html>
