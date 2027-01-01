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

    /* ===== 3D Isometric Plant Stage + Zoom + Hotspot + Animasi ===== */
    .diorama-col { position: relative; }
    .diorama-shell {
      position: relative; width: 100%; max-width: 580px; margin: 0 auto;
      aspect-ratio: 920 / 795;
      perspective: 1100px; perspective-origin: 50% 45%;
      border-radius: 26px;
      overflow: hidden;
      touch-action: pan-y; user-select: none; -webkit-user-select: none;
    }
    .diorama-shell.is-zoomed {
      background: radial-gradient(circle at 50% 50%, rgba(255, 255, 255, .92), rgba(236, 253, 245, .85));
      border: 1px solid rgba(167, 243, 208, .85);
      box-shadow: 0 24px 54px -26px rgba(6, 78, 59, .32);
    }
    .diorama-zoom {
      position: absolute; inset: 0;
      transform-origin: var(--zx, 50%) var(--zy, 50%);
      transform: scale(var(--zs, 1));
      transition: transform .65s cubic-bezier(.22, 1, .36, 1), transform-origin .5s ease;
      transform-style: preserve-3d;
      will-change: transform;
    }
    .diorama-stage {
      position: absolute; inset: 0;
      transform-style: preserve-3d;
      transform: rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg));
      will-change: transform;
    }
    .diorama-float {
      position: absolute; inset: 0;
      transform-style: preserve-3d;
      animation: dioramaFloat 7s ease-in-out infinite;
    }
    .diorama-shell.is-zoomed .diorama-float,
    .diorama-shell.is-paused .diorama-float,
    .diorama-shell.is-paused .steam-wisp,
    .diorama-shell.is-paused .kiln-glow,
    .diorama-shell.is-paused .pin-pulse {
      animation-play-state: paused;
    }
    .diorama-glow {
      position: absolute; inset: 12% 10% 8%;
      border-radius: 50%;
      background: radial-gradient(closest-side, rgba(16, 185, 129, .22), transparent 72%);
      transform: translateZ(-35px);
      pointer-events: none;
    }
    .diorama-img {
      position: absolute; inset: 0; width: 100%; height: 100%;
      object-fit: contain;
      transform: translateZ(16px);
      filter: drop-shadow(0 26px 30px rgba(6, 78, 59, .18));
      pointer-events: none;
    }

    /* Animasi Halus di Atas Pabrik (Asap Preheater & Kilau Kiln) */
    .steam-emitter {
      position: absolute; left: 60%; top: 9%; width: 54px; height: 64px;
      transform: translate(-50%, -85%) translateZ(24px);
      pointer-events: none;
    }
    .steam-wisp {
      position: absolute; left: 50%; bottom: 0;
      width: 20px; height: 20px; margin-left: -10px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(255, 255, 255, .85), rgba(209, 250, 229, .25) 60%, transparent 75%);
      filter: blur(4px);
      animation: steamRise 4.2s ease-out infinite;
    }
    .steam-wisp:nth-child(2) { left: 62%; width: 16px; height: 16px; animation-delay: 1.4s; animation-duration: 4.8s; }
    .steam-wisp:nth-child(3) { left: 42%; width: 22px; height: 22px; animation-delay: 2.7s; animation-duration: 4.5s; }

    .kiln-glow {
      position: absolute; left: 71.5%; top: 43%;
      width: 11%; height: 8%;
      transform: translate(-50%, -50%) rotate(28deg) translateZ(22px);
      border-radius: 50%;
      background: radial-gradient(circle, rgba(251, 146, 60, .58) 0%, rgba(245, 158, 11, .22) 55%, transparent 75%);
      filter: blur(5px);
      pointer-events: none;
      animation: kilnPulse 2.8s ease-in-out infinite;
    }

    /* 4 Pin Hotspot Interaktif (Lapisan Depan 3D Parallax) */
    .hotspot {
      position: absolute; left: var(--hx); top: var(--hy);
      transform: translate(-50%, -50%) translateZ(52px);
      z-index: 12;
      display: inline-flex; align-items: center; gap: 6px;
      padding: 5px 10px 5px 6px;
      border-radius: 999px;
      border: 1px solid rgba(255, 255, 255, .92);
      background: rgba(255, 255, 255, .90);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      box-shadow: 0 10px 24px -8px rgba(15, 23, 42, .28);
      font-size: 11.5px; font-weight: 700; color: var(--ink);
      white-space: nowrap;
      transition: transform .22s ease, background-color .2s ease, box-shadow .2s ease, opacity .25s ease;
    }
    .hotspot:hover {
      transform: translate(-50%, -50%) translateZ(64px) scale(1.06);
      background: #fff;
      box-shadow: 0 14px 30px -8px rgba(6, 95, 70, .35);
    }
    .hotspot.is-active {
      background: var(--emerald-800); color: #fff;
      border-color: rgba(167, 243, 208, .9);
    }
    .diorama-shell.is-zoomed .hotspot:not(.is-active) {
      opacity: .22; pointer-events: none;
    }
    .pin-dot {
      position: relative; width: 10px; height: 10px; border-radius: 50%; flex: none;
      background: var(--pin-color, var(--emerald-500));
    }
    .pin-pulse {
      position: absolute; inset: -4px; border-radius: 50%;
      border: 2px solid var(--pin-color, var(--emerald-500));
      opacity: .75;
      animation: pinPulse 2.2s cubic-bezier(0, 0, .2, 1) infinite;
    }
    .hotspot.is-active .pin-dot { background: #34d399; }
    .hotspot.is-active .pin-pulse { border-color: #a7f3d0; }

    /* Kartu Info Kaca Saat Zoom-In */
    .zone-card {
      position: absolute; left: 16px; right: 16px; bottom: 16px; z-index: 30;
      padding: 16px 18px; border-radius: 18px;
      background: rgba(255, 255, 255, .94);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid rgba(226, 232, 240, .95);
      box-shadow: 0 20px 44px -14px rgba(15, 23, 42, .25);
      opacity: 0; pointer-events: none;
      transform: translateY(14px);
      transition: opacity .28s ease, transform .28s ease;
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
      display: inline-flex; align-items: center; gap: 5px;
      padding: 5px 10px; border-radius: 10px;
      font-size: 11.5px; font-weight: 600; color: var(--slate-700);
      background: #f1f5f9; border: 1px solid var(--line);
      transition: background-color .18s ease, color .18s ease;
    }
    .zone-reset:hover { background: #e2e8f0; color: var(--ink); }
    .zone-title { margin-top: 8px; font-size: 15.5px; font-weight: 700; color: var(--ink); }
    .zone-desc { margin-top: 4px; font-size: 13px; color: var(--muted); line-height: 1.45; }

    .diorama-hint {
      margin-top: 10px; text-align: center;
      font-size: 12px; font-weight: 500; color: var(--muted);
      display: flex; align-items: center; justify-content: center; gap: 6px;
    }

    @keyframes dioramaFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-7px); } }
    @keyframes steamRise {
      0% { transform: translateY(0) scale(.55); opacity: 0; }
      25% { opacity: .75; }
      100% { transform: translateY(-48px) translateX(8px) scale(1.65); opacity: 0; }
    }
    @keyframes kilnPulse { 0%, 100% { opacity: .45; } 50% { opacity: .95; } }
    @keyframes pinPulse {
      0% { transform: scale(.85); opacity: .8; }
      100% { transform: scale(1.95); opacity: 0; }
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
          'x' => '26%',
          'y' => '24%',
          'color' => '#10b981',
      ],
      [
          'id' => 'kiln',
          'label' => 'Rotary Kiln',
          'badge' => 'Area Panas',
          'tone' => 'amber',
          'title' => 'Permit Risiko Panas & Gas Panas',
          'desc' => 'Wajib JSA terverifikasi, pengukuran paparan gas/suhu area, serta checklist APD tahan panas sebelum pengerjaan.',
          'x' => '72%',
          'y' => '43%',
          'color' => '#f59e0b',
      ],
      [
          'id' => 'gardu',
          'label' => 'Gardu Listrik',
          'badge' => 'Tegangan Tinggi',
          'tone' => 'blue',
          'title' => 'Permit Listrik Tegangan Tinggi',
          'desc' => 'Memerlukan prosedur LOTO (Lockout/Tagout), isolasi daya, dan otorisasi personel berkompeten K3 Listrik.',
          'x' => '38%',
          'y' => '58%',
          'color' => '#2563eb',
      ],
      [
          'id' => 'gerbang',
          'label' => 'Gerbang K3',
          'badge' => 'Otorisasi Digital',
          'tone' => 'emerald',
          'title' => 'SIK Terbit & Tanda Tangan Digital',
          'desc' => 'Seluruh dokumen izin kerja terpantau real-time dan diterbitkan secara digital oleh Unit OHS PT. Semen Tonasa.',
          'x' => '64%',
          'y' => '56%',
          'color' => '#059669',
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

      {{-- Visual 3D Isometrik Miniatur Pabrik + Zoom Hotspot --}}
      <div class="diorama-col">
        <div class="diorama-shell" id="dioramaShell">
          <div class="diorama-zoom" id="dioramaZoom">
            <div class="diorama-stage" id="dioramaStage">
              <div class="diorama-float">
                <div class="diorama-glow" aria-hidden="true"></div>

                <img
                  src="{{ asset('images/hero-plant-3d.webp') }}"
                  width="920"
                  height="795"
                  alt="Miniatur 3D Pabrik PT. Semen Tonasa dengan zona keselamatan kerja K3"
                  class="diorama-img"
                  fetchpriority="high"
                  decoding="async"
                >

                {{-- Animasi uap halus di cerobong preheater --}}
                <div class="steam-emitter" aria-hidden="true">
                  <span class="steam-wisp"></span>
                  <span class="steam-wisp"></span>
                  <span class="steam-wisp"></span>
                </div>

                {{-- Pendaran hangat di rotary kiln --}}
                <div class="kiln-glow" aria-hidden="true"></div>

                {{-- 4 Pin Hotspot Interaktif --}}
                @foreach ($hotspots as $spot)
                  <button
                    type="button"
                    class="hotspot"
                    style="--hx: {{ $spot['x'] }}; --hy: {{ $spot['y'] }}; --pin-color: {{ $spot['color'] }};"
                    data-spot="{{ $spot['id'] }}"
                    data-x="{{ $spot['x'] }}"
                    data-y="{{ $spot['y'] }}"
                    data-badge="{{ $spot['badge'] }}"
                    data-tone="{{ $spot['tone'] }}"
                    data-title="{{ $spot['title'] }}"
                    data-desc="{{ $spot['desc'] }}"
                    data-cursor-hover
                    aria-label="Zoom ke zona {{ $spot['label'] }}: {{ $spot['title'] }}"
                  >
                    <span class="pin-dot" aria-hidden="true"><span class="pin-pulse"></span></span>
                    <span>{{ $spot['label'] }}</span>
                  </button>
                @endforeach
              </div>
            </div>
          </div>

          {{-- Kartu Kaca Info Zona (muncul saat hotspot diklik & zoom-in) --}}
          <div class="zone-card" id="zoneCard" role="region" aria-live="polite" aria-label="Detail zona keselamatan kerja">
            <div class="zone-card-top">
              <span class="zone-badge" id="zoneBadge">Zona K3</span>
              <button type="button" class="zone-reset" id="zoneReset" data-cursor-hover>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                <span>Reset View</span>
              </button>
            </div>
            <h3 class="zone-title" id="zoneTitle"></h3>
            <p class="zone-desc" id="zoneDesc"></p>
          </div>
        </div>

        <p class="diorama-hint">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/><path d="M11 8v6"/><path d="M8 11h6"/></svg>
          <span>Geser kursor untuk 3D tilt &bull; Klik titik pada pabrik untuk zoom zona</span>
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

  // ===== Interaksi 3D Diorama: Tilt Parallax + Smooth Zoom-In Hotspot =====
  const shell = document.getElementById('dioramaShell');
  const zoomLayer = document.getElementById('dioramaZoom');
  const stage = document.getElementById('dioramaStage');
  const hero = document.getElementById('hero');
  const zoneBadge = document.getElementById('zoneBadge');
  const zoneTitle = document.getElementById('zoneTitle');
  const zoneDesc = document.getElementById('zoneDesc');
  const zoneReset = document.getElementById('zoneReset');
  const hotspots = document.querySelectorAll('.hotspot');

  let zoomed = false;
  let activeSpotId = null;

  const resetZoom = () => {
    zoomed = false;
    activeSpotId = null;
    if (!shell || !zoomLayer) return;
    shell.classList.remove('is-zoomed');
    zoomLayer.style.setProperty('--zs', '1');
    zoomLayer.style.setProperty('--zx', '50%');
    zoomLayer.style.setProperty('--zy', '50%');
    hotspots.forEach((h) => h.classList.remove('is-active'));
  };

  hotspots.forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const id = btn.dataset.spot;
      if (activeSpotId === id) {
        resetZoom();
        return;
      }
      activeSpotId = id;
      zoomed = true;
      hotspots.forEach((h) => h.classList.toggle('is-active', h === btn));
      if (zoneBadge) {
        zoneBadge.textContent = btn.dataset.badge || 'Zona K3';
        zoneBadge.dataset.tone = btn.dataset.tone || 'emerald';
      }
      if (zoneTitle) zoneTitle.textContent = btn.dataset.title || '';
      if (zoneDesc) zoneDesc.textContent = btn.dataset.desc || '';

      if (zoomLayer && shell) {
        zoomLayer.style.setProperty('--zx', btn.dataset.x || '50%');
        zoomLayer.style.setProperty('--zy', btn.dataset.y || '50%');
        zoomLayer.style.setProperty('--zs', window.innerWidth < 640 ? '1.32' : '1.46');
        shell.classList.add('is-zoomed');
      }
      if (stage) {
        stage.style.setProperty('--rx', '0deg');
        stage.style.setProperty('--ry', '0deg');
      }
    });
  });

  zoneReset?.addEventListener('click', (e) => { e.stopPropagation(); resetZoom(); });
  document.addEventListener('click', (e) => {
    if (zoomed && shell && !shell.contains(e.target)) resetZoom();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && zoomed) resetZoom();
  });

  // Pause animasi 3D saat keluar viewport / tab disembunyikan
  let dioramaVisible = true;
  if (shell && 'IntersectionObserver' in window) {
    new IntersectionObserver(([e]) => {
      dioramaVisible = e.isIntersecting;
      shell.classList.toggle('is-paused', !dioramaVisible);
    }).observe(shell);
  }
  document.addEventListener('visibilitychange', () => {
    if (shell) shell.classList.toggle('is-paused', document.hidden || !dioramaVisible);
  });

  // 3D Tilt + Efek Spotlight & Ring Kursor Interaktif (Desktop)
  if (!reduce && finePointer && hero) {
    const glow = document.getElementById('cursorGlow');
    const ring = document.getElementById('cursorRing');

    let tx = 0, ty = 0, cx = 0, cy = 0;
    let gx = -999, gy = -999, cgx = -999, cgy = -999;
    let rx = -999, ry = -999, crx = -999, cry = -999;
    let raf = 0;

    const tick = () => {
      if (dioramaVisible) {
        cx += (tx - cx) * 0.09;
        cy += (ty - cy) * 0.09;
        if (stage && !zoomed) {
          stage.style.setProperty('--ry', (cx * 11).toFixed(2) + 'deg');
          stage.style.setProperty('--rx', (-cy * 9).toFixed(2) + 'deg');
        }

        if (glow && gx > -500) {
          cgx += (gx - cgx) * 0.14;
          cgy += (gy - cgy) * 0.14;
          glow.style.transform = `translate3d(${(cgx - 210).toFixed(1)}px, ${(cgy - 210).toFixed(1)}px, 0)`;
        }
      }

      if (ring && rx > -500) {
        crx += (rx - crx) * 0.22;
        cry += (ry - cry) * 0.22;
        const half = ring.classList.contains('is-hover') ? 22 : 15;
        ring.style.transform = `translate3d(${(crx - half).toFixed(1)}px, ${(cry - half).toFixed(1)}px, 0)`;
      }

      const movingTilt = dioramaVisible && (Math.abs(tx - cx) > 0.002 || Math.abs(ty - cy) > 0.002);
      const movingGlow = dioramaVisible && (Math.abs(gx - cgx) > 0.5 || Math.abs(gy - cgy) > 0.5);
      const movingRing = Math.abs(rx - crx) > 0.4 || Math.abs(ry - cry) > 0.4;
      raf = (movingTilt || movingGlow || movingRing) ? requestAnimationFrame(tick) : 0;
    };
    const kick = () => { if (!raf) raf = requestAnimationFrame(tick); };

    hero.addEventListener('pointermove', (e) => {
      const hr = hero.getBoundingClientRect();
      gx = e.clientX - hr.left;
      gy = e.clientY - hr.top;
      if (cgx < -500) { cgx = gx; cgy = gy; }
      if (glow) glow.style.opacity = '1';

      if (shell && !zoomed) {
        const sr = shell.getBoundingClientRect();
        tx = Math.max(-1, Math.min(1, (e.clientX - (sr.left + sr.width / 2)) / (sr.width / 2)));
        ty = Math.max(-1, Math.min(1, (e.clientY - (sr.top + sr.height / 2)) / (sr.height / 2)));
      }
      kick();
    }, { passive: true });

    hero.addEventListener('pointerleave', () => {
      tx = 0; ty = 0;
      if (glow) glow.style.opacity = '0';
      kick();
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

    document.querySelectorAll('[data-cursor-hover]').forEach((el) => {
      el.addEventListener('pointerenter', () => ring?.classList.add('is-hover'));
      el.addEventListener('pointerleave', () => ring?.classList.remove('is-hover'));
    });
  }
})();
</script>

</body>
</html>
