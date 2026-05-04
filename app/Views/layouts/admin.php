<?php
/* ─────────────────────────────────────────────────────────────
   layouts/admin.php  —  K-ZOR Interior Admin Panel  [FIXED]
   Perbaikan:
   • kzrConfirm() mendukung callback function (untuk refund confirm/tolak)
   • Modal confirm selaras warna & font dengan dashboard
   • Tidak ada alert() browser
───────────────────────────────────────────────────────────── */
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($title ?? 'Admin Panel') ?> — K-ZOR Interior</title>

<link rel="icon" type="image/png" href="/uploads/logo/logokzor.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">

<style>
/* ═══════════════════════════════════════
   DESIGN TOKENS
═══════════════════════════════════════ */
:root {
    --white:     #FFFFFF;
    --c-50:      #FAFAF8;
    --c-100:     #F5F4F0;
    --c-150:     #EDEAE4;
    --c-200:     #D8D4CC;
    --c-400:     #9E9890;
    --c-600:     #6A6460;
    --c-800:     #38342E;
    --c-900:     #1C1A16;
    --gold-pale: #F2EBD9;
    --gold-lt:   #D4AE6A;
    --gold:      #B8963E;
    --gold-dk:   #9A7C30;
    --smoke:     #EDEAE4;
    --stone:     #D8D4CC;
    --muted:     #9E9890;
    --ink-lt:    #6A6460;
    --ink:       #38342E;
    --ink-dk:    #1C1A16;
    --surface:   #FAFAF8;
    --card:      #FFFFFF;
    --border:    #EDEAE4;
    --sh-xs: 0 1px 4px rgba(28,26,22,.05);
    --sh-sm: 0 2px 14px rgba(28,26,22,.07);
    --sh-md: 0 8px 36px rgba(28,26,22,.09);
    --sh-lg: 0 20px 64px rgba(28,26,22,.11);
    --sh-xl: 0 40px 90px rgba(28,26,22,.13);
    --r-xs: 4px; --r-sm: 8px; --r-md: 14px; --r-lg: 22px;
    --spring: cubic-bezier(.34,1.56,.64,1);
    --ease:   cubic-bezier(.16,1,.3,1);
    --t: .24s;
    --ff-display: 'Cormorant Garamond', Georgia, serif;
    --ff-body:    'DM Sans', system-ui, sans-serif;
    --sidebar-w: 256px;
    --topbar-h:  60px;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body {
    font-family: var(--ff-body);
    background: var(--surface);
    color: var(--ink);
    -webkit-font-smoothing: antialiased;
    overflow-x: hidden;
}

/* ═══════════════════════════════════════
   SCROLL PROGRESS
═══════════════════════════════════════ */
#adminProgress {
    position: fixed; top: 0; left: 0; height: 2px;
    width: 0%; z-index: 20000; pointer-events: none;
    background: linear-gradient(90deg, var(--gold), var(--gold-lt));
    transition: width .08s linear;
}

/* ═══════════════════════════════════════
   SIDEBAR
═══════════════════════════════════════ */
.admin-sidebar {
    position: fixed;
    left: 0; top: 0; bottom: 0;
    width: var(--sidebar-w);
    background: var(--ink-dk);
    z-index: 1050;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    transition: transform .28s var(--ease), box-shadow .28s;
    box-shadow: 4px 0 32px rgba(28,26,22,.18);
}
.admin-sidebar::before {
    content: '';
    position: absolute; inset: 0;
    background: radial-gradient(ellipse 200% 120% at 10% 0%, rgba(184,150,62,.07) 0%, transparent 60%);
    pointer-events: none;
}

.sb-header {
    padding: 20px 18px 16px;
    border-bottom: 1px solid rgba(255,255,255,.06);
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: 11px;
    position: relative;
}
.sb-logo { height: 30px; width: auto; object-fit: contain; opacity: .9; }
.sb-brand { display: flex; flex-direction: column; gap: 2px; }
.sb-brand-name {
    font-family: var(--ff-display);
    font-size: 1.2rem; font-weight: 700;
    color: var(--white); line-height: 1; letter-spacing: -.3px;
}
.sb-brand-name span { color: var(--gold-lt); }
.sb-brand-sub {
    font-size: 9px; letter-spacing: 2.5px;
    text-transform: uppercase; color: rgba(255,255,255,.28); font-weight: 500;
}

.sb-body {
    flex: 1; overflow-y: auto; padding: 10px 10px;
    scrollbar-width: thin; scrollbar-color: rgba(184,150,62,.2) transparent;
}
.sb-body::-webkit-scrollbar { width: 3px; }
.sb-body::-webkit-scrollbar-thumb { background: rgba(184,150,62,.25); border-radius: 3px; }

.sb-section-label {
    display: block; font-size: 9px; font-weight: 700;
    letter-spacing: 2.5px; text-transform: uppercase;
    color: rgba(255,255,255,.22); padding: 14px 10px 5px;
}

.sb-nav-link {
    display: flex; align-items: center; gap: 10px;
    padding: 9px 12px; border-radius: var(--r-sm);
    color: rgba(255,255,255,.5);
    text-decoration: none; font-size: 13px; font-weight: 500;
    margin-bottom: 1px;
    transition: background var(--t), color var(--t), transform .18s;
    position: relative;
}
.sb-nav-link i { font-size: 15px; width: 18px; text-align: center; flex-shrink: 0; }
.sb-nav-link:hover { background: rgba(255,255,255,.07); color: rgba(255,255,255,.85); transform: translateX(2px); }
.sb-nav-link.active {
    background: linear-gradient(90deg, rgba(184,150,62,.22), rgba(184,150,62,.08));
    color: var(--gold-lt); border-left: 2px solid var(--gold); padding-left: 10px;
}
.sb-nav-link.active i { color: var(--gold-lt); }
.sb-badge {
    margin-left: auto; background: var(--gold); color: var(--white);
    border-radius: 20px; padding: 1px 7px; font-size: 10px; font-weight: 700;
    line-height: 1.5; display: none; align-items: center;
}
.sb-badge.show { display: inline-flex; }
.sb-divider { height: 1px; background: rgba(255,255,255,.06); margin: 6px 4px; }

.sb-footer { padding: 10px; border-top: 1px solid rgba(255,255,255,.06); flex-shrink: 0; }
.sb-footer .sb-nav-link { color: rgba(255,255,255,.38); }
.sb-footer .sb-nav-link:hover { color: rgba(255,255,255,.7); }
.sb-footer .sb-nav-link.sb-logout:hover { background: rgba(220,53,69,.12); color: #f87171; }

#sbOverlay { display: none; position: fixed; inset: 0; background: rgba(28,26,22,.5); backdrop-filter: blur(4px); z-index: 1049; }

/* ═══════════════════════════════════════
   MAIN CONTENT
═══════════════════════════════════════ */
.admin-main { margin-left: var(--sidebar-w); min-height: 100vh; transition: margin-left .28s var(--ease); display: flex; flex-direction: column; }

/* ── Order notification toast ── */
.order-notif-wrap { position: fixed; top: 20px; right: 20px; z-index: 99999; display: flex; flex-direction: column; gap: 10px; pointer-events: none; }
.order-notif {
    background: var(--white); border: 1px solid var(--smoke); border-left: 4px solid var(--gold);
    border-radius: var(--r-md); padding: 14px 16px; min-width: 290px; max-width: 340px;
    box-shadow: var(--sh-xl); display: flex; align-items: flex-start; gap: 12px;
    pointer-events: all; cursor: pointer;
    opacity: 0; transform: translateX(60px);
    transition: opacity .35s, transform .35s cubic-bezier(.34,1.2,.64,1);
}
.order-notif.show { opacity: 1; transform: translateX(0); }
.order-notif.hide { opacity: 0; transform: translateX(60px); }
.order-notif-icon { width: 38px; height: 38px; flex-shrink: 0; background: var(--gold-pale); border: 1.5px solid rgba(184,150,62,.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px; }
.order-notif-body { flex: 1; min-width: 0; }
.order-notif-title { font-size: 13px; font-weight: 700; color: var(--ink-dk); margin-bottom: 3px; }
.order-notif-sub { font-size: 11.5px; color: var(--muted); line-height: 1.45; }
.order-notif-close { background: none; border: none; cursor: pointer; color: var(--muted); font-size: 16px; padding: 0; flex-shrink: 0; align-self: flex-start; line-height: 1; transition: color var(--t); }
.order-notif-close:hover { color: var(--ink); }

.topbar-order-btn { position: relative; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; border-radius: var(--r-xs); background: var(--c-50); border: 1px solid var(--smoke); text-decoration: none; color: var(--ink-lt); font-size: 17px; transition: background var(--t), color var(--t), border-color var(--t); flex-shrink: 0; }
.topbar-order-btn:hover { background: var(--gold-pale); border-color: var(--gold); color: var(--gold-dk); }
.topbar-order-badge { position: absolute; top: -4px; right: -4px; background: #EF4444; color: var(--white); border-radius: 50%; width: 16px; height: 16px; font-size: 9px; font-weight: 700; display: none; align-items: center; justify-content: center; border: 2px solid var(--white); }

/* ── Top bar ── */
.admin-topbar {
    height: var(--topbar-h); background: rgba(255,255,255,.97);
    border-bottom: 1px solid var(--smoke); position: sticky; top: 0; z-index: 1040;
    backdrop-filter: blur(20px); display: flex; align-items: center;
    padding: 0 24px; gap: 16px; box-shadow: var(--sh-xs);
}
.admin-topbar-title { font-family: var(--ff-display); font-size: 1.35rem; font-weight: 600; color: var(--ink-dk); flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.topbar-divider { width: 1px; height: 20px; background: var(--smoke); flex-shrink: 0; }
.topbar-datetime { display: flex; align-items: center; gap: 7px; background: var(--c-50); border: 1px solid var(--smoke); border-radius: var(--r-xs); padding: 5px 12px; font-size: 11px; font-weight: 500; color: var(--ink-lt); white-space: nowrap; }
.topbar-datetime i { font-size: 10px; color: var(--gold); }
.sb-menu-toggle { display: none; background: none; border: none; color: var(--ink-lt); font-size: 20px; cursor: pointer; padding: 6px; border-radius: var(--r-xs); transition: background var(--t), color var(--t); }
.sb-menu-toggle:hover { background: var(--c-100); color: var(--ink); }
.topbar-avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--ink-dk); display: flex; align-items: center; justify-content: center; font-family: var(--ff-display); font-size: 15px; font-weight: 600; color: var(--gold-lt); flex-shrink: 0; cursor: pointer; transition: box-shadow var(--t); border: 1.5px solid var(--smoke); }
.topbar-avatar:hover { box-shadow: 0 0 0 3px rgba(184,150,62,.15); }

.topbar-dropdown { position: relative; }
.topbar-dropdown-menu { position: absolute; top: calc(100% + 8px); right: 0; width: 220px; background: var(--white); border: 1px solid var(--smoke); border-radius: var(--r-md); box-shadow: var(--sh-xl); opacity: 0; visibility: hidden; transform: translateY(-6px) scale(.97); transition: all .2s var(--ease); z-index: 9999; overflow: hidden; }
.topbar-dropdown-menu.open { opacity: 1; visibility: visible; transform: translateY(0) scale(1); }
.tdm-header { padding: 14px 16px; background: var(--ink-dk); color: var(--white); }
.tdm-name { font-size: 13px; font-weight: 600; }
.tdm-role { font-size: 10px; color: rgba(255,255,255,.35); margin-top: 2px; letter-spacing: .5px; }
.tdm-item { display: flex; align-items: center; gap: 9px; padding: 9px 16px; color: var(--ink-lt); text-decoration: none; font-size: 13px; transition: background var(--t), color var(--t); }
.tdm-item:hover { background: var(--c-50); color: var(--ink); }
.tdm-item.danger { color: #C62828; }
.tdm-item.danger:hover { background: #FEF2F2; }
.tdm-divider { height: 1px; background: var(--smoke); }

.topbar-chat-btn { position: relative; width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; border-radius: var(--r-xs); background: var(--c-50); border: 1px solid var(--smoke); text-decoration: none; color: var(--ink-lt); font-size: 17px; transition: background var(--t), color var(--t), border-color var(--t); flex-shrink: 0; }
.topbar-chat-btn:hover { background: var(--gold-pale); border-color: var(--gold); color: var(--gold-dk); }
.topbar-chat-badge { position: absolute; top: -4px; right: -4px; background: var(--gold); color: var(--white); border-radius: 50%; width: 16px; height: 16px; font-size: 9px; font-weight: 700; display: none; align-items: center; justify-content: center; border: 2px solid var(--white); }

.admin-content { flex: 1; padding: 28px 28px; }

/* ── Flash alerts ── */
.kzr-admin-alert { display: flex; align-items: flex-start; gap: 11px; border-radius: var(--r-sm); padding: 13px 16px; border: 1px solid; margin-bottom: 16px; animation: alertIn .3s var(--spring); position: relative; }
@keyframes alertIn { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:translateY(0)} }
.kzr-admin-alert--success { background: #F0FDF4; border-color: #BBF7D0; color: #166534; }
.kzr-admin-alert--error   { background: #FEF2F2; border-color: #FECACA; color: #C62828; }
.kzr-admin-alert .al-icon { font-size: 15px; flex-shrink: 0; margin-top: 1px; }
.kzr-admin-alert .al-body { flex: 1; font-size: 13px; line-height: 1.5; }
.kzr-admin-alert .al-close { flex-shrink: 0; background: none; border: none; cursor: pointer; font-size: 13px; opacity: .5; padding: 0 2px; transition: opacity var(--t); color: inherit; }
.kzr-admin-alert .al-close:hover { opacity: 1; }

/* ═══════════════════════════════════════
   CONFIRM MODAL — FIXED (mendukung callback)
═══════════════════════════════════════ */
#kzrConfirmOverlay {
    display: none; position: fixed; inset: 0; z-index: 19999;
    background: rgba(28,26,22,.6); backdrop-filter: blur(10px);
    align-items: center; justify-content: center;
}
#kzrConfirmOverlay.show { display: flex; }
#kzrConfirmBox {
    background: var(--white); border-radius: var(--r-lg);
    width: 92%; max-width: 400px;
    box-shadow: var(--sh-xl); animation: confIn .28s var(--spring); overflow: hidden;
    border: 1px solid var(--smoke);
}
@keyframes confIn { from{opacity:0;transform:translateY(16px) scale(.96)} to{opacity:1;transform:translateY(0) scale(1)} }
.kzrc-header { background: var(--ink-dk); padding: 18px 20px; display: flex; align-items: center; gap: 12px; }
.kzrc-icon { width: 36px; height: 36px; border-radius: 50%; background: rgba(184,150,62,.18); display: flex; align-items: center; justify-content: center; font-size: 17px; color: var(--gold-lt); flex-shrink: 0; }
.kzrc-icon.danger { background: rgba(239,68,68,.18); color: #FCA5A5; }
.kzrc-title { font-family: var(--ff-display); font-size: 1.15rem; font-weight: 600; color: var(--white); flex: 1; }
.kzrc-body { padding: 20px 20px 14px; font-size: 13px; color: var(--ink-lt); line-height: 1.65; }
.kzrc-footer { display: flex; gap: 8px; padding: 12px 20px 20px; justify-content: flex-end; }
.kzrc-btn-cancel { padding: 9px 20px; border: 1px solid var(--smoke); border-radius: var(--r-xs); background: var(--c-50); color: var(--ink-lt); font-size: 13px; font-weight: 500; cursor: pointer; font-family: var(--ff-body); transition: background var(--t), border-color var(--t); }
.kzrc-btn-cancel:hover { background: var(--c-100); border-color: var(--stone); }
.kzrc-btn-ok { padding: 9px 22px; border: none; border-radius: var(--r-xs); background: var(--ink-dk); color: var(--white); font-size: 13px; font-weight: 600; cursor: pointer; font-family: var(--ff-body); transition: background var(--t), transform .18s; }
.kzrc-btn-ok:hover { background: var(--c-800); transform: translateY(-1px); }
.kzrc-btn-ok.danger { background: #C62828; box-shadow: 0 4px 12px rgba(198,40,40,.25); }
.kzrc-btn-ok.danger:hover { background: #B71C1C; }
.kzrc-btn-ok.success { background: #22C55E; box-shadow: 0 4px 12px rgba(34,197,94,.25); }
.kzrc-btn-ok.success:hover { background: #16A34A; }

/* ═══════════════════════════════════════
   ADMIN UTILITY CLASSES
═══════════════════════════════════════ */
.btn-admin-primary { display: inline-flex; align-items: center; gap: 6px; padding: 9px 20px; background: var(--ink-dk); color: var(--white); border: none; border-radius: var(--r-xs); font-size: 13px; font-weight: 600; font-family: var(--ff-body); cursor: pointer; text-decoration: none; transition: background var(--t), transform .18s; }
.btn-admin-primary:hover { background: var(--c-800); color: var(--white); transform: translateY(-1px); }
.btn-admin-save { display: inline-flex; align-items: center; gap: 6px; padding: 9px 20px; background: var(--ink-dk); color: var(--white); border: none; border-radius: var(--r-xs); font-size: 13px; font-weight: 600; font-family: var(--ff-body); cursor: pointer; text-decoration: none; transition: background var(--t), transform .18s; }
.btn-admin-save:hover { background: var(--c-800); color: var(--white); transform: translateY(-1px); }
.btn-admin-gold { display: inline-flex; align-items: center; gap: 6px; padding: 9px 20px; background: var(--gold); color: var(--white); border: none; border-radius: var(--r-xs); font-size: 13px; font-weight: 600; font-family: var(--ff-body); cursor: pointer; text-decoration: none; transition: background var(--t), transform .18s; box-shadow: 0 4px 16px rgba(184,150,62,.25); }
.btn-admin-gold:hover { background: var(--gold-lt); color: var(--white); transform: translateY(-1px); }
.btn-admin-outline { display: inline-flex; align-items: center; gap: 6px; padding: 8px 18px; background: transparent; color: var(--ink-lt); border: 1px solid var(--smoke); border-radius: var(--r-xs); font-size: 13px; font-weight: 500; font-family: var(--ff-body); cursor: pointer; text-decoration: none; transition: border-color var(--t), color var(--t), background var(--t); }
.btn-admin-outline:hover { border-color: var(--stone); color: var(--ink); background: var(--c-50); }

/* ═══════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════ */
@media (max-width: 992px) {
    .admin-sidebar { transform: translateX(-100%); box-shadow: none; }
    .admin-sidebar.open { transform: translateX(0); box-shadow: 4px 0 40px rgba(28,26,22,.3); }
    #sbOverlay.show { display: block; }
    .admin-main { margin-left: 0 !important; }
    .sb-menu-toggle { display: flex; }
    .admin-content { padding: 18px 16px; }
}
@media (max-width: 576px) { .topbar-datetime { display: none; } .admin-content { padding: 14px 12px; } }
</style>
</head>
<body>

<div id="adminProgress" aria-hidden="true"></div>

<!-- ════════════ CONFIRM MODAL (FIXED - mendukung callback) ════════════ -->
<div id="kzrConfirmOverlay" role="dialog" aria-modal="true">
    <div id="kzrConfirmBox">
        <div class="kzrc-header">
            <div class="kzrc-icon" id="kzrcIcon"><i class="bi bi-question-lg"></i></div>
            <div class="kzrc-title" id="kzrcTitle">Konfirmasi</div>
        </div>
        <div class="kzrc-body" id="kzrcBody">Apakah Anda yakin?</div>
        <div class="kzrc-footer">
            <button class="kzrc-btn-cancel" onclick="kzrConfirmClose(false)">Batal</button>
            <button class="kzrc-btn-ok" id="kzrcBtnOk" onclick="kzrConfirmClose(true)">Ya, Lanjutkan</button>
        </div>
    </div>
</div>

<div id="sbOverlay" onclick="sbClose()"></div>

<!-- ═══════════ SIDEBAR ═══════════ -->
<aside class="admin-sidebar" id="adminSidebar">
    <div class="sb-header">
        <img src="/uploads/logo/logokzor.png" alt="K-ZOR" class="sb-logo" onerror="this.style.display='none'">
        <div class="sb-brand">
            <div class="sb-brand-name">K-ZOR <span>Admin</span></div>
            <div class="sb-brand-sub">Panel Manajemen</div>
        </div>
    </div>
    <div class="sb-body">
        <span class="sb-section-label">Utama</span>
        <a href="/admin" class="sb-nav-link <?= (url_is('admin') || url_is('admin/')) ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
        <span class="sb-section-label">Katalog</span>
        <a href="/admin/products" class="sb-nav-link <?= url_is('admin/products*') ? 'active' : '' ?>">
            <i class="bi bi-box-seam"></i><span>Produk</span>
        </a>
        <a href="/admin/categories" class="sb-nav-link <?= url_is('admin/categories*') ? 'active' : '' ?>">
            <i class="bi bi-tags"></i><span>Kategori</span>
        </a>
        <a href="/admin/promotions" class="sb-nav-link <?= url_is('admin/promotions*') ? 'active' : '' ?>">
            <i class="bi bi-percent"></i><span>Promo & Diskon</span>
        </a>
        <span class="sb-section-label">Transaksi</span>
        <a href="/admin/orders" class="sb-nav-link <?= url_is('admin/orders*') ? 'active' : '' ?>" id="sidebarOrderLink">
            <i class="bi bi-receipt"></i><span>Pesanan</span>
            <span class="sb-badge" id="sidebarOrderBadge"></span>
        </a>
        <a href="/admin/chat" class="sb-nav-link <?= url_is('admin/chat*') ? 'active' : '' ?>" id="sidebarChatLink">
            <i class="bi bi-chat-dots"></i><span>Chat</span>
            <span class="sb-badge" id="sidebarChatBadge"></span>
        </a>
        <span class="sb-section-label">Laporan</span>
        <a href="/admin/laporan/harian" class="sb-nav-link <?= url_is('admin/laporan*') ? 'active' : '' ?>">
            <i class="bi bi-graph-up-arrow"></i><span>Laporan</span>
        </a>
        <div class="sb-divider"></div>
        <a href="/shop" class="sb-nav-link" target="_blank" rel="noopener">
            <i class="bi bi-shop-window"></i><span>Lihat Toko</span>
            <i class="bi bi-box-arrow-up-right" style="margin-left:auto;font-size:10px;opacity:.4"></i>
        </a>
    </div>
    <div class="sb-footer">
        <a href="/admin/logout" class="sb-nav-link sb-logout"
           onclick="return kzrConfirm('Konfirmasi Keluar','Apakah Anda yakin ingin keluar dari panel admin?',this.href,'Keluar','danger')">
            <i class="bi bi-box-arrow-right"></i><span>Logout</span>
        </a>
    </div>
</aside>

<!-- ═══════════ MAIN ═══════════ -->
<div class="admin-main" id="adminMain">
    <nav class="admin-topbar">
        <button class="sb-menu-toggle" onclick="sbToggle()" aria-label="Menu"><i class="bi bi-list"></i></button>
        <div class="admin-topbar-title"><?= esc($title ?? 'Dashboard') ?></div>
        <div class="d-flex align-items-center gap-2">
            <div class="topbar-datetime d-none d-sm-flex">
                <i class="bi bi-calendar3"></i><span id="tbDate"></span>
                <span style="opacity:.3">·</span>
                <i class="bi bi-clock"></i><span id="tbTime"></span>
            </div>
            <a href="/admin/orders" class="topbar-order-btn" id="topbarOrderBtn" title="Pesanan Baru">
                <i class="bi bi-receipt"></i>
                <span class="topbar-order-badge" id="topbarOrderBadge"></span>
            </a>
            <a href="/admin/chat" class="topbar-chat-btn" id="topbarChatBtn" title="Chat">
                <i class="bi bi-chat-dots"></i>
                <span class="topbar-chat-badge" id="topbarChatBadge"></span>
            </a>
            <div class="topbar-divider d-none d-md-block"></div>
            <div class="topbar-dropdown" id="topbarUserWrap">
                <div class="topbar-avatar" onclick="tdmToggle()" title="Akun">
                    <?= esc(strtoupper(substr(session()->get('admin_nama') ?? 'A', 0, 1))) ?>
                </div>
                <div class="topbar-dropdown-menu" id="topbarDropdownMenu">
                    <div class="tdm-header">
                        <div class="tdm-name"><?= esc(session()->get('admin_nama') ?? 'Administrator') ?></div>
                        <div class="tdm-role">Administrator</div>
                    </div>
                    <a href="/shop" target="_blank" class="tdm-item"><i class="bi bi-shop-window"></i> Lihat Toko</a>
                    <div class="tdm-divider"></div>
                    <a href="/admin/logout" class="tdm-item danger"
                       onclick="return kzrConfirm('Konfirmasi Keluar','Apakah Anda yakin ingin keluar dari panel admin?',this.href,'Keluar','danger')">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="admin-content">
        <?php if (session()->getFlashdata('success')): ?>
        <div class="kzr-admin-alert kzr-admin-alert--success">
            <span class="al-icon"><i class="bi bi-check-circle-fill"></i></span>
            <div class="al-body"><?= session()->getFlashdata('success') ?></div>
            <button class="al-close" onclick="this.closest('.kzr-admin-alert').remove()">✕</button>
        </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
        <div class="kzr-admin-alert kzr-admin-alert--error">
            <span class="al-icon"><i class="bi bi-exclamation-triangle-fill"></i></span>
            <div class="al-body"><?= session()->getFlashdata('error') ?></div>
            <button class="al-close" onclick="this.closest('.kzr-admin-alert').remove()">✕</button>
        </div>
        <?php endif; ?>
        <?= $this->renderSection('content') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* ── Scroll progress ── */
window.addEventListener('scroll', function(){
    var s=document.documentElement.scrollTop, h=document.documentElement.scrollHeight-window.innerHeight;
    var p=document.getElementById('adminProgress');
    if(p) p.style.width=(h>0?Math.min(100,s/h*100):0)+'%';
},{passive:true});

/* ── Sidebar ── */
function sbOpen()  { document.getElementById('adminSidebar').classList.add('open'); document.getElementById('sbOverlay').classList.add('show'); document.body.style.overflow='hidden'; }
function sbClose() { document.getElementById('adminSidebar').classList.remove('open'); document.getElementById('sbOverlay').classList.remove('show'); document.body.style.overflow=''; }
function sbToggle(){ document.getElementById('adminSidebar').classList.contains('open')?sbClose():sbOpen(); }
window.addEventListener('resize',function(){ if(window.innerWidth>992)sbClose(); });

/* ── Topbar user dropdown ── */
function tdmToggle(){ var m=document.getElementById('topbarDropdownMenu'); m&&m.classList.toggle('open'); }
document.addEventListener('click',function(e){ var w=document.getElementById('topbarUserWrap'); if(!w||w.contains(e.target))return; document.getElementById('topbarDropdownMenu')?.classList.remove('open'); });

/* ── Datetime ── */
function updateDT(){
    var now=new Date();
    var d=document.getElementById('tbDate'), t=document.getElementById('tbTime');
    if(d) d.textContent=now.toLocaleDateString('id-ID',{timeZone:'Asia/Jakarta',weekday:'short',day:'numeric',month:'short',year:'numeric'});
    if(t) t.textContent=now.toLocaleTimeString('id-ID',{timeZone:'Asia/Jakarta',hour:'2-digit',minute:'2-digit'});
}
updateDT(); setInterval(updateDT,1000);

/* ══════════════════════════════════════════════════
   CONFIRM MODAL — FIXED
   Mendukung 2 mode:
   1. kzrConfirm(title, msg, href, label, type)   — navigasi ke URL
   2. kzrConfirm(title, msg, null, label, type, callback) — jalankan fungsi
══════════════════════════════════════════════════ */
var _kzrcHref     = null;
var _kzrcCallback = null;

function kzrConfirm(title, msg, href, okLabel, type, callback) {
    document.getElementById('kzrcTitle').textContent = title  || 'Konfirmasi';
    document.getElementById('kzrcBody').textContent  = msg    || 'Apakah Anda yakin?';

    var ok  = document.getElementById('kzrcBtnOk');
    var ico = document.getElementById('kzrcIcon');

    ok.textContent = okLabel || 'Ya, Lanjutkan';
    ok.className   = 'kzrc-btn-ok';
    ico.className  = 'kzrc-icon';

    if (type === 'danger') {
        ok.classList.add('danger');
        ico.classList.add('danger');
        ico.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i>';
    } else if (type === 'success') {
        ok.classList.add('success');
        ico.innerHTML = '<i class="bi bi-check-circle-fill"></i>';
    } else {
        ico.innerHTML = '<i class="bi bi-question-lg"></i>';
    }

    _kzrcHref     = href     || null;
    _kzrcCallback = callback || null;

    document.getElementById('kzrConfirmOverlay').classList.add('show');
    document.body.style.overflow = 'hidden';
    return false; /* selalu cegah default link/form */
}

function kzrConfirmClose(yes) {
    document.getElementById('kzrConfirmOverlay').classList.remove('show');
    document.body.style.overflow = '';

    if (yes) {
        if (_kzrcCallback) {
            var cb = _kzrcCallback;
            _kzrcCallback = null; _kzrcHref = null;
            cb();
        } else if (_kzrcHref) {
            var href = _kzrcHref;
            _kzrcHref = null; _kzrcCallback = null;
            window.location.href = href;
        }
    } else {
        _kzrcHref = null; _kzrcCallback = null;
    }
}

/* Tutup modal saat klik backdrop atau tekan Escape */
document.getElementById('kzrConfirmOverlay').addEventListener('click', function(e){
    if (e.target === this) kzrConfirmClose(false);
});
document.addEventListener('keydown', function(e){
    var ov = document.getElementById('kzrConfirmOverlay');
    if (!ov.classList.contains('show')) return;
    if (e.key === 'Escape') kzrConfirmClose(false);
    if (e.key === 'Enter')  kzrConfirmClose(true);
});

/* ── Flash alert auto-dismiss ── */
setTimeout(function(){
    document.querySelectorAll('.kzr-admin-alert').forEach(function(el){
        el.style.transition='opacity .3s,transform .3s';
        el.style.opacity='0'; el.style.transform='translateY(-6px)';
        setTimeout(function(){ el.remove(); }, 300);
    });
}, 5000);

/* ── Chat badge polling ── */
(function pollChat(){
    async function check(){
        try{
            var res=await fetch('/admin/chat/unread-count');
            var data=await res.json();
            var n=data.count||0;
            var sb=document.getElementById('sidebarChatBadge');
            var tb=document.getElementById('topbarChatBadge');
            if(sb){sb.textContent=n>9?'9+':n;sb.classList.toggle('show',n>0);}
            if(tb){tb.textContent=n>9?'9+':n;tb.style.display=n>0?'flex':'none';}
        }catch(e){}
    }
    check(); setInterval(check,8000);
})();

/* ── Order badge & toast polling ── */
(function() {
    var lastOrderId = 0;
    var orderCount  = 0;
    var initialized = false;

    function updateOrderBadge(n) {
        var sb = document.getElementById('sidebarOrderBadge');
        var tb = document.getElementById('topbarOrderBadge');
        if (sb) { sb.textContent = n > 9 ? '9+' : n; sb.classList.toggle('show', n > 0); }
        if (tb) { tb.textContent = n > 9 ? '9+' : n; tb.style.display = n > 0 ? 'flex' : 'none'; }
    }

    function showOrderNotif(order) {
        var wrap = document.getElementById('orderNotifWrap');
        if (!wrap) return;
        var el = document.createElement('div');
        el.className = 'order-notif';
        el.innerHTML =
            '<div class="order-notif-icon">🛍️</div>' +
            '<div class="order-notif-body">' +
                '<div class="order-notif-title">Pesanan Baru Masuk!</div>' +
                '<div class="order-notif-sub">Pesanan <strong>#' + order.id + '</strong> — ' +
                    (order.nama || 'Customer') + '<br>' +
                    'Rp ' + parseInt(order.total || 0).toLocaleString('id-ID') +
                '</div>' +
            '</div>' +
            '<button class="order-notif-close" title="Tutup">&times;</button>';
        el.querySelector('.order-notif-close').onclick = function(e){ e.stopPropagation(); dismissNotif(el); };
        el.onclick = function(){ window.location.href = '/admin/orders/' + order.id; };
        wrap.appendChild(el);
        requestAnimationFrame(function(){ requestAnimationFrame(function(){ el.classList.add('show'); }); });
        try {
            var ctx=new (window.AudioContext||window.webkitAudioContext)();
            var osc=ctx.createOscillator(); var gain=ctx.createGain();
            osc.connect(gain); gain.connect(ctx.destination);
            osc.frequency.setValueAtTime(900,ctx.currentTime);
            osc.frequency.setValueAtTime(680,ctx.currentTime+.12);
            gain.gain.setValueAtTime(.25,ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(.001,ctx.currentTime+.45);
            osc.start(ctx.currentTime); osc.stop(ctx.currentTime+.45);
        } catch(e) {}
        setTimeout(function(){ dismissNotif(el); }, 7000);
    }

    function dismissNotif(el){ el.classList.remove('show'); el.classList.add('hide'); setTimeout(function(){ el.remove(); }, 400); }

    function pollOrders() {
        fetch('/admin/orders/poll-new?last_id=' + lastOrderId)
            .then(function(r){ return r.json(); })
            .then(function(orders){
                if (!initialized) {
                    if (orders.length > 0) lastOrderId = Math.max.apply(null, orders.map(function(o){ return parseInt(o.id); }));
                    initialized = true;
                    if (window.location.pathname.indexOf('/admin/orders') === -1 && orders.length > 0) {
                        orderCount = orders.length; updateOrderBadge(orderCount);
                    }
                    return;
                }
                orders.forEach(function(o){
                    var oid = parseInt(o.id);
                    if (oid > lastOrderId) { lastOrderId = oid; showOrderNotif(o); orderCount++; }
                });
                if (orders.length > 0) updateOrderBadge(orderCount);
            }).catch(function(){});
    }

    if (window.location.pathname.indexOf('/admin/orders') !== -1) { orderCount = 0; updateOrderBadge(0); }
    pollOrders(); setInterval(pollOrders, 10000);
})();
</script>
<div class="order-notif-wrap" id="orderNotifWrap"></div>

</body>
</html>
