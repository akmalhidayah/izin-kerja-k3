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
    .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 24px; }

    /* ===== Real-Time 3D WebGL Diorama Stage (Frameless, Floating, Retina HD) ===== */
    .diorama-col { position: relative; z-index: 4; overflow: visible; }
    .diorama-shell {
      position: relative; width: 100%; max-width: 660px; margin: 0 auto;
      aspect-ratio: 1.04 / 1;
      min-height: 360px;
      background: transparent;
      border: 0;
      box-shadow: none;
      overflow: visible;
      user-select: none; -webkit-user-select: none;
    }
    .diorama-canvas-wrap {
      position: absolute; inset: -18px -16px -12px -16px; z-index: 2;
      cursor: grab;
    }
    @media (min-width: 900px) {
      .diorama-canvas-wrap { inset: -34px -44px -20px -44px; }
    }
    .diorama-canvas-wrap:active { cursor: grabbing; }
    .diorama-fallback {
      position: absolute; inset: 4%; width: 92%; height: 92%;
      object-fit: contain; pointer-events: none; z-index: 1;
      transition: opacity .45s ease;
    }
    .diorama-fallback.is-hidden { opacity: 0; }

    /* Layer Pin Anotasi 3D (Selalu di Atas Kanvas & Tajam HD) */
    .pins3d-layer {
      position: absolute; inset: 0; z-index: 20;
      pointer-events: none; overflow: hidden;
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

    /* Kartu Info Minimalis Frosted-Glass (Bawah Kiri agar Objek 3D Tetap Lapang) */
    .zone-card {
      position: absolute; bottom: 14px; left: 14px; right: 14px; max-width: 288px; z-index: 30;
      padding: 12px 14px; border-radius: 16px;
      background: rgba(255, 255, 255, .86);
      backdrop-filter: saturate(180%) blur(18px);
      -webkit-backdrop-filter: saturate(180%) blur(18px);
      border: 1px solid rgba(255, 255, 255, .92);
      box-shadow: 0 16px 36px -14px rgba(15, 23, 42, .22), 0 1px 3px rgba(15, 23, 42, .06);
      opacity: 0; pointer-events: none;
      transform: translateY(10px);
      transition: opacity .26s ease, transform .26s ease;
    }
    .diorama-shell.is-zoomed .zone-card {
      opacity: 1; pointer-events: auto; transform: translateY(0);
    }
    .zone-card-top {
      display: flex; align-items: center; justify-content: space-between; gap: 8px;
    }
    .zone-badge {
      display: inline-flex; align-items: center; gap: 6px;
      font-size: 10.5px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase;
      color: var(--emerald-700);
    }
    .zone-badge::before {
      content: ""; width: 6px; height: 6px; border-radius: 50%; flex: none;
      background: var(--emerald-500);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, .2);
    }
    .zone-badge[data-tone="amber"] { color: #b45309; }
    .zone-badge[data-tone="amber"]::before { background: #f59e0b; box-shadow: 0 0 0 3px rgba(245, 158, 11, .2); }
    .zone-badge[data-tone="blue"] { color: #1d4ed8; }
    .zone-badge[data-tone="blue"]::before { background: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, .18); }
    .zone-reset {
      width: 24px; height: 24px; border-radius: 999px; flex: none;
      display: grid; place-items: center;
      color: var(--muted); background: rgba(15, 23, 42, .05); border: 0;
      transition: background-color .18s ease, color .18s ease, transform .18s ease;
    }
    .zone-reset:hover { background: rgba(15, 23, 42, .11); color: var(--ink); transform: rotate(90deg); }
    .zone-title {
      margin-top: 6px; font-size: 14px; font-weight: 700; letter-spacing: -.015em;
      color: var(--ink); line-height: 1.28;
    }
    .zone-desc {
      margin-top: 3px; font-size: 12px; color: #475569; line-height: 1.45;
    }
    .zone-tags {
      display: flex; flex-wrap: wrap; gap: 5px;
      margin-top: 9px; padding-top: 8px;
      border-top: 1px solid rgba(15, 23, 42, .06);
    }
    .zone-tag {
      font-size: 10.5px; font-weight: 600; color: var(--slate-700);
      background: rgba(15, 23, 42, .045);
      padding: 2px 8px; border-radius: 999px;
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

    /* ===== Alur Pengajuan (Route Stepper Selaras Halaman Pengajuan) ===== */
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
    .route-card {
      background: #fff; border: 1px solid var(--line); border-radius: 22px;
      padding: 24px 20px;
      box-shadow: 0 12px 32px -24px rgba(15, 23, 42, .18);
    }
    .route-card[hidden] { display: none; }
    .route-list {
      list-style: none; margin: 0; padding: 0;
      display: flex; flex-direction: column; gap: 0;
    }
    .route-step {
      position: relative;
      display: flex; align-items: flex-start; gap: 14px;
      padding: 10px 0;
    }
    .route-step:not(:last-child)::before {
      content: ""; position: absolute; left: 19px; top: 44px; bottom: -10px; width: 2px;
      background: linear-gradient(180deg, var(--emerald-500), var(--emerald-100));
    }
    .route-node {
      position: relative; z-index: 2; flex: none;
      width: 40px; height: 40px; border-radius: 999px;
      display: grid; place-items: center;
      font-size: 13px; font-weight: 800;
      background: var(--emerald-50); color: var(--emerald-800);
      border: 2px solid var(--emerald-500);
      box-shadow: 0 4px 12px -6px rgba(16, 185, 129, .55);
      transition: transform .18s ease, background-color .18s ease, color .18s ease;
    }
    .route-step:hover .route-node {
      transform: scale(1.07);
      background: var(--emerald-700); color: #fff;
    }
    .route-step.is-final .route-node {
      background: linear-gradient(135deg, var(--emerald-800), var(--emerald-600));
      color: #fff; border-color: var(--emerald-700);
      box-shadow: 0 0 0 4px rgba(16, 185, 129, .2), 0 8px 18px -6px rgba(6, 95, 70, .6);
    }
    .route-meta { padding-top: 3px; min-width: 0; }
    .route-title { font-size: 13.5px; font-weight: 700; color: var(--ink); line-height: 1.3; }
    .route-type {
      display: inline-block; margin-top: 4px;
      font-size: 11px; font-weight: 600;
      padding: 2px 8px; border-radius: 999px;
      background: #f1f5f9; color: var(--slate-700);
    }
    .route-step.is-final .route-type {
      background: var(--emerald-50); color: var(--emerald-800);
      border: 1px solid var(--emerald-100);
    }
    .route-s-wrap { display: none; }

    @media (min-width: 960px) {
      .route-card { padding: 34px 28px 30px; }
      .route-row {
        position: relative;
        display: grid; gap: 8px;
        list-style: none; margin: 0; padding: 0;
      }
      .route-row.is-7 { grid-template-columns: repeat(7, 1fr); }
      .route-row.is-6 { grid-template-columns: repeat(6, 1fr); }
      .route-row.is-3 { grid-template-columns: repeat(3, 1fr); max-width: 780px; margin: 0 auto; }
      .route-row .route-step {
        flex-direction: column; align-items: center; text-align: center;
        gap: 10px; padding: 0 4px;
      }
      .route-row .route-step::before { display: none; }
      .route-row .route-step:not(:last-child)::after {
        content: ""; position: absolute; top: 19px; left: calc(50% + 22px); right: calc(-50% + 14px);
        height: 2px; background: linear-gradient(90deg, var(--emerald-500), #a7f3d0);
        z-index: 1;
      }
      .route-row .route-meta { padding-top: 0; }
      .route-row .route-title { font-size: 12.5px; line-height: 1.32; }
      .route-s-wrap {
        display: block; position: relative; height: 42px; margin: 4px 0;
      }
      .route-s-svg { width: 100%; height: 100%; overflow: visible; }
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

    /* ===== Footer Hitam Elegan ===== */
    .footer {
      border-top: 1px solid rgba(255, 255, 255, .08);
      background: #090d12;
      padding-block: 36px calc(36px + env(safe-area-inset-bottom, 0px));
      color: #94a3b8; font-size: 13px;
    }
    .footer-top {
      display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
      gap: 20px; padding-bottom: 22px; border-bottom: 1px solid rgba(255, 255, 255, .08);
    }
    .footer .logo-capsule {
      background: rgba(255, 255, 255, .08); border-color: rgba(255, 255, 255, .14);
    }
    .footer .brand-title { color: #f8fafc; }
    .footer .brand-sub { color: #94a3b8; }
    .footer-motto {
      display: inline-flex; align-items: center; gap: 6px; margin-top: 8px;
      padding: 4px 10px; border-radius: 999px;
      background: rgba(16, 185, 129, .14); color: #6ee7b7;
      border: 1px solid rgba(16, 185, 129, .24);
      font-size: 11.5px; font-weight: 600;
    }
    .footer-links { display: flex; flex-wrap: wrap; gap: 18px; font-weight: 600; color: #cbd5e1; }
    .footer-links a:hover { color: #34d399; }
    .footer-bottom {
      margin-top: 18px; display: flex; flex-wrap: wrap; gap: 10px;
      align-items: center; justify-content: space-between; font-size: 12.5px; color: #64748b;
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
          'badge' => 'Ketinggian',
          'tone' => 'emerald',
          'title' => 'Permit Ketinggian & Perancah',
          'desc' => 'Verifikasi AK3 dan harness sebelum kerja di ketinggian.',
          'tags' => ['Sertifikasi AK3', 'Full-Body Harness'],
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
          'title' => 'Permit Panas & Gas Panas',
          'desc' => 'JSA aktif, ukur suhu/gas area, dan APD tahan panas.',
          'tags' => ['JSA & Cek Gas', 'APD Tahan Panas'],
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
          'desc' => 'Wajib isolasi daya LOTO dan personel K3 Listrik.',
          'tags' => ['Prosedur LOTO', 'Isolasi Daya'],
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
          'title' => 'SIK & Tanda Tangan Digital',
          'desc' => 'Penerbitan izin kerja dan pemantauan real-time Unit OHS.',
          'tags' => ['SIK Digital', 'TTD Elektronik'],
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
        <h1 style="margin-top:0">Izin kerja yang <em>aman</em>, cepat, dan tertelusur.</h1>
        <p class="hero-lead">Pengajuan izin kerja K3 digital Unit OHS PT. Semen Tonasa.</p>

        <div class="hero-actions">
          <a href="{{ $portalUrl }}" class="btn btn-primary" data-cursor-hover>
            <span>{{ $portalCtaLabel }}</span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
            </svg>
          </a>
          <a href="#alur" class="btn btn-ghost" data-cursor-hover>Lihat Alur</a>
        </div>
      </div>

      {{-- Diorama 3D WebGL Interaktif (Three.js Retina HD Frameless) --}}
      <div class="diorama-col">
        <div class="diorama-shell" id="dioramaShell">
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

          <div class="diorama-canvas-wrap" id="plant3dCanvas" aria-label="Model 3D interaktif Pabrik PT. Semen Tonasa"></div>
          <div class="pins3d-layer" id="pins3dLayer"></div>

          {{-- Kartu Minimalis Detail Zona K3 (muncul saat pin diklik) --}}
          <div class="zone-card" id="zoneCard" role="region" aria-live="polite" aria-label="Detail zona keselamatan kerja">
            <div class="zone-card-top">
              <span class="zone-badge" id="zoneBadge">Zona K3</span>
              <button type="button" class="zone-reset" id="zoneReset" aria-label="Tutup detail zona" data-cursor-hover>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
              </button>
            </div>
            <h3 class="zone-title" id="zoneTitle"></h3>
            <p class="zone-desc" id="zoneDesc"></p>
            <div class="zone-tags" id="zoneTags"></div>
          </div>
        </div>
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

  {{-- ================= ALUR PENGAJUAN (Route Stepper Vendor 13 Tahap vs PGO 3 Tahap) ================= --}}
  <section class="section" id="alur">
    <div class="wrap">
      <div class="sec-head-row reveal">
        <div>
          <h2 style="margin-top:0">Alur Pengajuan Izin Kerja</h2>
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

      {{-- Route Stepper Vendor 13 Tahap (Baris 1–7 → S-Connector → Baris 8–13) --}}
      <div class="route-card reveal" id="flowVendor" role="tabpanel">
        <ol class="route-list route-row is-7">
          @foreach (array_slice($vendorSteps, 0, 7) as $i => [$title, $type])
            <li class="route-step">
              <span class="route-node">{{ $i + 1 }}</span>
              <div class="route-meta">
                <div class="route-title">{{ $title }}</div>
                <span class="route-type">{{ $type }}</span>
              </div>
            </li>
          @endforeach
        </ol>

        {{-- S-Connector halus dari Tahap 7 (kanan) menuju Tahap 8 (kiri) di desktop --}}
        <div class="route-s-wrap" aria-hidden="true">
          <svg class="route-s-svg" viewBox="0 0 1000 42" preserveAspectRatio="none" fill="none">
            <path d="M 928 0 L 928 14 Q 928 21 916 21 L 95 21 Q 83 21 83 28 L 83 42" stroke="#10b981" stroke-width="2" stroke-dasharray="5 5" opacity=".7"/>
          </svg>
        </div>

        <ol class="route-list route-row is-6" start="8">
          @foreach (array_slice($vendorSteps, 7) as $i => [$title, $type])
            <li class="route-step {{ $loop->last ? 'is-final' : '' }}">
              <span class="route-node">
                @if ($loop->last)
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                @else
                  {{ $i + 8 }}
                @endif
              </span>
              <div class="route-meta">
                <div class="route-title">{{ $title }}</div>
                <span class="route-type">{{ $type }}</span>
              </div>
            </li>
          @endforeach
        </ol>
      </div>

      {{-- Route Stepper Karyawan PGO 3 Tahap --}}
      <div class="route-card" id="flowPgo" role="tabpanel" hidden>
        <ol class="route-list route-row is-3">
          @foreach ($pgoSteps as $i => [$title, $type])
            <li class="route-step {{ $loop->last ? 'is-final' : '' }}">
              <span class="route-node">{{ $i + 1 }}</span>
              <div class="route-meta">
                <div class="route-title">{{ $title }}</div>
                <span class="route-type">{{ $type }}</span>
              </div>
            </li>
          @endforeach
        </ol>
      </div>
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
import { initPlantDiorama3D } from '{{ asset('js/plant-diorama-3d.js') }}?v=4';

const shell = document.getElementById('dioramaShell');
const zoneBadge = document.getElementById('zoneBadge');
const zoneTitle = document.getElementById('zoneTitle');
const zoneDesc = document.getElementById('zoneDesc');
const zoneTags = document.getElementById('zoneTags');
const zoneReset = document.getElementById('zoneReset');

const zones = @json($hotspots);

const diorama = initPlantDiorama3D({
  container: document.getElementById('plant3dCanvas'),
  pinsLayer: document.getElementById('pins3dLayer'),
  fallbackImg: document.getElementById('dioramaFallback'),
  logoUrl: '{{ asset('images/logo-st2.png') }}',
  k3LogoUrl: '{{ asset('images/logo-k3-128.png') }}',
  zones,
  onZoneChange(zone) {
    if (!zone) {
      shell?.classList.remove('is-zoomed');
      return;
    }
    if (zoneBadge) {
      zoneBadge.textContent = zone.badge || 'Zona K3';
      zoneBadge.dataset.tone = zone.tone || 'emerald';
    }
    if (zoneTitle) zoneTitle.textContent = zone.title || '';
    if (zoneDesc) zoneDesc.textContent = zone.desc || '';
    if (zoneTags) {
      zoneTags.replaceChildren(...(zone.tags || []).map((t) => {
        const el = document.createElement('span');
        el.className = 'zone-tag';
        el.textContent = t;
        return el;
      }));
    }
    shell?.classList.add('is-zoomed');
  },
});

if (diorama) {
  zoneReset?.addEventListener('click', () => diorama.resetView());
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && diorama.getActiveZone()) diorama.resetView();
  });
}
</script>

</body>
</html>
