<?php
$userName   = session()->get('user_nama') ?? null;
$userEmail  = session()->get('user_email') ?? null;
$isLoggedIn = (bool) session()->get('customer_logged_in');
$customerId = session()->get('customer_id');
$userFoto = session()->get('user_foto');
$totalQty   = 0;
if ($customerId) {
    $cartModel = new \App\Models\CartModel();
    $totalQty  = $cartModel->totalQty((int)$customerId);
} else {
    foreach (session()->get('cart') ?? [] as $item) {
        $totalQty += $item['qty'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title ?></title>
<link rel="icon" type="image/png" href="/uploads/logo/logokzor.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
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
    --off-white: var(--c-50);
    --pearl:     var(--c-100);
    --smoke:     var(--c-150);
    --stone:     var(--c-200);
    --muted:     var(--c-400);
    --ink-lt:    var(--c-600);
    --ink:       var(--c-800);
    --ink-dk:    var(--c-900);
    --primary:       var(--gold);
    --primary-light: var(--gold-lt);
    --accent:        var(--gold);
    --accent2:       var(--gold-lt);
    --dark:          var(--c-900);
    --surface:       var(--c-50);
    --text:          var(--c-800);
    --border:        var(--c-150);
    --card:          var(--white);
    --gradient:      linear-gradient(135deg, var(--c-900) 0%, var(--c-800) 100%);
    --success:       #2E7D32;
    --sh-xs: 0 1px 4px rgba(28,26,22,.05);
    --sh-sm: 0 2px 14px rgba(28,26,22,.07);
    --sh-md: 0 8px 36px rgba(28,26,22,.09);
    --sh-lg: 0 20px 64px rgba(28,26,22,.11);
    --sh-xl: 0 40px 90px rgba(28,26,22,.13);
    --r-xs: 4px;
    --r-sm: 8px;
    --r-md: 14px;
    --r-lg: 22px;
    --r-xl: 34px;
    --spring: cubic-bezier(.34,1.56,.64,1);
    --ease:   cubic-bezier(.16,1,.3,1);
    --t:      .26s;
    --ff-display: 'Cormorant Garamond', Georgia, serif;
    --ff-body:    'DM Sans', system-ui, sans-serif;
}

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body {
    background: var(--white);
    font-family: var(--ff-body);
    color: var(--ink);
    overflow-x: hidden;
    -webkit-font-smoothing: antialiased;
}

/* ─── SCROLL PROGRESS ─── */
#kzorProgress {
    position: fixed; top: 0; left: 0; height: 2px;
    width: 0%; z-index: 20000; pointer-events: none;
    background: linear-gradient(90deg, var(--gold), var(--gold-lt));
    box-shadow: 0 0 6px rgba(184,150,62,.4);
    transition: width .08s linear;
}

/* ─── PAGE LOADER ─── */
#kzorPageLoader {
    position: fixed; inset: 0; z-index: 99999;
    background: var(--white);
    display: flex; align-items: center; justify-content: center;
    flex-direction: column; gap: 16px;
    opacity: 0; pointer-events: none;
    transition: opacity .2s ease;
}
#kzorPageLoader.active { opacity: 1; pointer-events: auto; }
.kzl-logo { height: 44px; width: auto; object-fit: contain; animation: lPulse 1.6s ease-in-out infinite; }
@keyframes lPulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.45;transform:scale(.93)} }
.kzl-ring {
    width: 36px; height: 36px;
    border: 2px solid var(--smoke); border-top-color: var(--gold);
    border-radius: 50%; animation: lSpin 1s linear infinite;
}
@keyframes lSpin { to{transform:rotate(360deg)} }
.kzl-txt { font-size: 10px; color: var(--muted); letter-spacing: 2.5px; text-transform: uppercase; }

/* ─── ALERT MODAL ─── */
#kzorAlertModal {
    position: fixed; inset: 0; z-index: 19999;
    background: rgba(28,26,22,.6);
    backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
    display: none;
    align-items: center; justify-content: center;
    padding: 20px;
}
#kzorAlertModal.active { display: flex; }
#kzorAlertBox {
    background: var(--white);
    border-radius: var(--r-lg);
    width: 92%; max-width: 400px;
    overflow: hidden;
    box-shadow: var(--sh-xl);
    animation: alertIn .32s var(--spring) both;
}
@keyframes alertIn {
    from { transform: translateY(28px) scale(.95); opacity: 0; }
    to   { transform: translateY(0)    scale(1);   opacity: 1; }
}
.kzr-modal-strip   { height: 4px; width: 100%; }
.kzr-modal-body    { padding: 28px 28px 20px; text-align: center; }
.kzr-modal-icon    { font-size: 44px; line-height: 1; margin-bottom: 14px; }
.kzr-modal-title   { font-size: 16px; font-weight: 700; color: var(--ink-dk); margin-bottom: 8px; letter-spacing: .2px; }
.kzr-modal-msg     { font-size: 13px; color: var(--ink-lt); line-height: 1.7; }
.kzr-modal-list    { margin: 10px 0 0 18px; font-size: 13px; color: var(--ink-lt); line-height: 1.75; text-align: left; }
.kzr-modal-footer  { padding: 0 28px 26px; display: flex; justify-content: center; }
.kzr-modal-btn {
    padding: 11px 44px; border: none; border-radius: var(--r-xs);
    font-size: 13px; font-weight: 600; cursor: pointer;
    letter-spacing: .4px; color: var(--white);
    transition: opacity .2s, transform .18s;
}
.kzr-modal-btn:hover { opacity: .88; transform: translateY(-1px); }

/* ─── TOAST ─── */
.toast-container-custom {
    position: fixed; bottom: 20px; right: 18px; z-index: 9999;
    display: flex; flex-direction: column; gap: 8px;
}
.toast-notif {
    background: var(--white); border-radius: var(--r-sm);
    padding: 11px 14px; box-shadow: var(--sh-lg);
    display: flex; align-items: center; gap: 10px;
    border: 1px solid var(--smoke); border-left: 2px solid var(--gold);
    font-size: 13px; animation: tIn .32s var(--spring) both; min-width: 210px;
}
@keyframes tIn { from{opacity:0;transform:translateY(12px)} to{opacity:1;transform:translateY(0)} }
.toast-close { margin-left: auto; background: none; border: none; cursor: pointer; color: var(--muted); font-size: 12px; }

/* ─── LIVE ACTIVITY ─── */
.live-activity {
    position: fixed; bottom: 24px; left: 18px; z-index: 9000;
    background: var(--white); border-radius: 40px;
    padding: 7px 14px; border: 1px solid var(--smoke);
    display: flex; align-items: center; gap: 8px;
    font-size: 11px; font-weight: 500; color: var(--ink-lt);
    box-shadow: var(--sh-xs); animation: fadeUp .6s var(--ease) .8s both;
}
@keyframes fadeUp { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }
.live-dot { width: 6px; height: 6px; background: #22C55E; border-radius: 50%; animation: lDot 2s infinite; flex-shrink:0; }
@keyframes lDot { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.5;transform:scale(1.4)} }
@media(max-width:480px) { .live-activity { display: none; } }

/* ─── FAB STACK ─── */
.kzor-fab-stack {
    position: fixed; bottom: 24px; right: 20px; z-index: 9500;
    display: flex; flex-direction: column; align-items: flex-end; gap: 10px;
}

/* ─── SCROLL TOP ─── */
#kzorScrollTop {
    width: 40px; height: 40px;
    border: 1px solid var(--smoke); border-radius: var(--r-xs);
    background: var(--white); color: var(--ink-lt);
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    box-shadow: var(--sh-xs);
    opacity: 0; transform: translateY(10px); pointer-events: none;
    transition: opacity .28s, transform .32s var(--spring),
                background var(--t), color var(--t), border-color var(--t);
    flex-shrink: 0;
}
#kzorScrollTop.show { opacity: 1; transform: translateY(0); pointer-events: auto; }
#kzorScrollTop:hover { background: var(--ink-dk); color: var(--white); border-color: var(--ink-dk); }

/* ─── CHAT FLOAT BUTTON ─── */
#chatFloatBtn {
    width: 52px; height: 52px; background: var(--ink-dk);
    border-radius: var(--r-xs); display: flex; align-items: center; justify-content: center;
    color: var(--white); font-size: 20px; box-shadow: var(--sh-md);
    text-decoration: none; transition: background var(--t), transform var(--t), box-shadow var(--t);
    cursor: pointer; position: relative; flex-shrink: 0;
    border: 1px solid rgba(255,255,255,.08);
}
#chatFloatBtn:hover { background: var(--c-800); color: var(--white); transform: translateY(-2px); box-shadow: var(--sh-lg); }
#chatFloatBadge {
    position: absolute; top: -5px; right: -5px;
    background: #DC2626; color: #fff; border-radius: 50%;
    width: 18px; height: 18px; font-size: 10px; font-weight: 700;
    display: none; align-items: center; justify-content: center;
    border: 2px solid var(--white); font-family: var(--ff-body);
}
@keyframes chatPulse {
    0%,100% { box-shadow: var(--sh-md); }
    50%      { box-shadow: 0 0 0 6px rgba(184,150,62,.18), var(--sh-md); }
}
#chatFloatBtn.has-notif { background: var(--gold-dk); animation: chatPulse 2s ease-in-out infinite; }
#chatFloatBtn.has-notif:hover { background: var(--gold); }

/* ═══════════════════════════════════════
   NAVBAR
═══════════════════════════════════════ */
.navbar-custom {
    background: rgba(255,255,255,.98); border-bottom: 1px solid var(--smoke);
    position: sticky; top: 0; z-index: 1000;
    backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
    transition: box-shadow var(--t);
}
.navbar-custom.scrolled { box-shadow: var(--sh-sm); }
.navbar-inner {
    display: flex; align-items: center; gap: 20px;
    height: 60px; padding: 0 24px; max-width: 1340px; margin: 0 auto;
}
.navbar-brand-text img { height: 34px; width: auto; object-fit: contain; transition: opacity var(--t); }
.navbar-brand-text:hover img { opacity: .65; }
.nav-search {
    display: flex; align-items: center;
    border: 1px solid var(--smoke); border-radius: var(--r-xs);
    background: var(--c-50); overflow: hidden;
    transition: border-color var(--t), background var(--t), box-shadow var(--t);
}
.nav-search:focus-within { border-color: var(--gold); background: var(--white); box-shadow: 0 0 0 3px rgba(184,150,62,.08); }
.nav-search input { flex: 1; border: none; background: transparent; padding: 9px 14px; font-size: 13px; font-family: var(--ff-body); color: var(--ink); outline: none; }
.nav-search input::placeholder { color: var(--muted); }
.nav-search button { width: 38px; height: 38px; border: none; background: transparent; color: var(--muted); cursor: pointer; display: flex; align-items: center; justify-content: center; transition: color var(--t); }
.nav-search button:hover { color: var(--gold); }
.cart-btn {
    display: flex; align-items: center; gap: 7px; padding: 8px 18px;
    background: var(--ink-dk); color: var(--white); border-radius: var(--r-xs);
    text-decoration: none; font-size: 13px; font-weight: 500; letter-spacing: .3px;
    transition: background var(--t), transform var(--t); white-space: nowrap;
}
.cart-btn:hover { background: var(--c-800); color: var(--white); transform: translateY(-1px); }
.cart-btn .badge { background: var(--gold) !important; color: var(--white) !important; font-size: 10px; font-weight: 700; width: 17px; height: 17px; border-radius: 50%; display: flex; align-items: center; justify-content: center; padding: 0; }
.btn-outline-custom {
    display: inline-flex; align-items: center; gap: 6px; padding: 7px 15px;
    border: 1px solid var(--smoke); border-radius: var(--r-xs); color: var(--ink-lt);
    text-decoration: none; font-size: 12px; font-weight: 500; background: transparent; white-space: nowrap;
    transition: border-color var(--t), color var(--t), background var(--t);
}
.btn-outline-custom:hover { border-color: var(--c-200); color: var(--ink); background: var(--c-50); }
.user-dropdown-wrap { position: relative; }
.user-trigger { display: flex; align-items: center; gap: 7px; padding: 5px 11px 5px 5px; border: 1px solid var(--smoke); border-radius: 40px; background: var(--white); cursor: pointer; transition: border-color var(--t); }
.user-trigger:hover { border-color: var(--stone); }
.user-avatar { width: 28px; height: 28px; border-radius: 50%; background: var(--ink-dk); display: flex; align-items: center; justify-content: center; color: var(--white); font-size: 11px; font-weight: 600; }
.user-dropdown-menu {
    position: absolute; top: calc(100% + 8px); right: 0;
    width: 270px; background: var(--white); border: 1px solid var(--smoke);
    border-radius: var(--r-md); box-shadow: var(--sh-xl);
    opacity: 0; visibility: hidden; transform: translateY(-6px) scale(.98);
    transition: all .2s var(--ease); z-index: 9999; overflow: hidden;
}
.user-dropdown-menu.open { opacity: 1; visibility: visible; transform: translateY(0) scale(1); }
.udm-header { padding: 16px 18px; background: var(--ink-dk); display: flex; align-items: center; gap: 11px; color: var(--white); }
.udm-avatar { width: 38px; height: 38px; border-radius: 50%; background: linear-gradient(135deg, var(--gold-dk), var(--gold-lt)); display: flex; align-items: center; justify-content: center; font-family: var(--ff-display); font-size: 17px; color: var(--white); font-weight: 700; box-shadow: 0 2px 10px rgba(184,150,62,.35); }
.udm-name  { font-size: 13px; font-weight: 600; }
.udm-email { font-size: 11px; color: rgba(255,255,255,.4); margin-top: 2px; }
.udm-section { padding: 6px 0; }
.udm-item { display: flex; align-items: center; gap: 10px; padding: 9px 18px; color: var(--ink-lt); text-decoration: none; font-size: 13px; transition: background var(--t), color var(--t); }
.udm-item:hover { background: var(--c-50); color: var(--ink); }
.udm-divider { height: 1px; background: var(--smoke); }
.udm-logout { color: #C62828 !important; }
.navbar-mobile-search { padding: 7px 14px 9px; border-top: 1px solid var(--smoke); display: none; }
@media(max-width:768px) { .navbar-mobile-search { display: block; } .nav-search.desktop { display: none !important; } .navbar-inner { padding: 0 14px; gap: 10px; } .cart-btn .cart-label { display: none; } }

/* ═══════════════════════════════════════
   HERO
═══════════════════════════════════════ */
.hero { background: var(--ink-dk); padding: 100px 0 80px; color: var(--white); position: relative; overflow: hidden; }
.hero-bg { position: absolute; inset: 0; background: url('/uploads/hero/interior3.png') center/cover no-repeat; opacity: .13; }
.hero-overlay { position: absolute; inset: 0; background: linear-gradient(105deg, rgba(28,26,22,.97) 38%, rgba(28,26,22,.3) 100%); }
.hero > .container { position: relative; z-index: 1; }
.hero-eyebrow { display: inline-block; font-size: 10px; font-weight: 500; letter-spacing: 3.5px; text-transform: uppercase; color: var(--gold-lt); margin-bottom: 20px; }
.hero h1 { font-family: var(--ff-display); font-size: clamp(2.6rem, 5.5vw, 4.8rem); font-weight: 600; line-height: 1.08; margin-bottom: 18px; }
.hero h1 em { font-style: italic; color: var(--gold-lt); }
.hero-sub { font-size: 14px; color: rgba(255,255,255,.45); line-height: 1.8; max-width: 400px; }
.hero-stats { margin-top: 44px; padding-top: 30px; border-top: 1px solid rgba(255,255,255,.1); }
.stat-num { font-family: var(--ff-display); font-size: 2rem; font-weight: 600; color: var(--white); line-height: 1; }
.stat-lbl { font-size: 10px; color: rgba(255,255,255,.32); letter-spacing: 1.5px; text-transform: uppercase; margin-top: 5px; }
.stat-divider { width: 1px; background: rgba(255,255,255,.1); align-self: stretch; }
@media(max-width:768px) { .hero { padding: 68px 0 52px; } }

/* ═══════════════════════════════════════
   BUTTONS
═══════════════════════════════════════ */
.btn-hero-primary { display: inline-flex; align-items: center; gap: 6px; padding: 12px 28px; background: var(--gold); color: var(--white); border: none; border-radius: var(--r-xs); font-size: 13px; font-weight: 600; letter-spacing: .5px; text-decoration: none; cursor: pointer; box-shadow: 0 4px 20px rgba(184,150,62,.28); transition: background var(--t), transform var(--t), box-shadow var(--t); position: relative; overflow: hidden; }
.btn-hero-primary:hover { background: var(--gold-lt); color: var(--white); transform: translateY(-2px); box-shadow: 0 8px 28px rgba(184,150,62,.38); }
.btn-hero-primary:active { transform: scale(.98); }
.btn-hero-secondary { display: inline-flex; align-items: center; gap: 6px; padding: 11px 24px; background: transparent; color: rgba(255,255,255,.6); border: 1px solid rgba(255,255,255,.15); border-radius: var(--r-xs); font-size: 13px; font-weight: 400; text-decoration: none; transition: border-color var(--t), color var(--t), background var(--t); }
.btn-hero-secondary:hover { border-color: rgba(255,255,255,.4); color: var(--white); background: rgba(255,255,255,.05); }
.btn-hero-primary-dark { display: inline-flex; align-items: center; gap: 6px; padding: 12px 28px; background: var(--ink-dk); color: var(--white); border: none; border-radius: var(--r-xs); font-size: 13px; font-weight: 600; text-decoration: none; cursor: pointer; transition: background var(--t), transform var(--t); }
.btn-hero-primary-dark:hover { background: var(--c-800); color: var(--white); transform: translateY(-1px); }

/* ═══════════════════════════════════════
   SECTION HELPERS
═══════════════════════════════════════ */
.section-eyebrow { display: block; font-size: 10px; font-weight: 600; letter-spacing: 3px; text-transform: uppercase; color: var(--gold); margin-bottom: 10px; }
.section-title { font-family: var(--ff-display); font-size: clamp(1.8rem, 3.2vw, 2.7rem); font-weight: 600; color: var(--ink-dk); line-height: 1.2; }

/* ═══════════════════════════════════════
   STEP CARDS
═══════════════════════════════════════ */
.step-card { background: var(--white); border: 1px solid var(--smoke); border-radius: var(--r-md); position: relative; overflow: hidden; transition: border-color var(--t), box-shadow var(--t), transform var(--t); }
.step-card:hover { border-color: var(--gold); box-shadow: var(--sh-md); transform: translateY(-4px); }
.step-number { position: absolute; top: 12px; left: 13px; font-size: 9px; font-weight: 700; letter-spacing: 1px; color: var(--gold-dk); background: var(--gold-pale); padding: 2px 8px; border-radius: 20px; }
.step-icon { font-size: 28px; transition: transform .3s var(--spring); }
.step-card:hover .step-icon { transform: scale(1.14) rotate(5deg); }
.step-card h6 { font-size: 13px; font-weight: 600; color: var(--ink-dk); margin-bottom: 4px; }
.step-card p  { font-size: 12px; color: var(--muted); line-height: 1.5; }
.step-wrapper .col-lg-2 { position: relative; }
.step-wrapper .col-lg-2::after { content: ''; position: absolute; top: 44px; right: -12px; width: 24px; height: 1px; background: var(--stone); }
.step-wrapper .col-lg-2:last-child::after { display: none; }
@media(max-width:991px) { .step-wrapper .col-lg-2::after { display: none; } }

/* ═══════════════════════════════════════
   KATEGORI PILLS
═══════════════════════════════════════ */
.kategori-pill { display: inline-flex; align-items: center; gap: 7px; padding: 7px 16px; white-space: nowrap; background: var(--white); border: 1px solid var(--smoke); border-radius: var(--r-xs); color: var(--ink-lt); text-decoration: none; font-size: 12px; font-weight: 500; letter-spacing: .2px; transition: all .2s var(--ease); }
.kategori-pill:hover { border-color: var(--gold); color: var(--gold-dk); }
.kategori-pill.active { background: var(--ink-dk); border-color: var(--ink-dk); color: var(--white); }

/* ═══════════════════════════════════════
   PRODUCT CARDS
═══════════════════════════════════════ */
.product-card { background: var(--white); border: 1px solid var(--smoke); border-radius: var(--r-md); overflow: hidden; transition: border-color var(--t), box-shadow var(--t), transform var(--t); height: 100%; display: flex; flex-direction: column; }
.product-card:hover { border-color: var(--stone); box-shadow: var(--sh-lg); transform: translateY(-4px); }
.product-img-wrap { position: relative; overflow: hidden; background: var(--c-100); }
.product-img, .product-img-placeholder { width: 100%; height: 220px; object-fit: cover; }
.product-img { transition: transform .55s var(--ease); }
.product-card:hover .product-img { transform: scale(1.04); }
.product-img-placeholder { display: flex; align-items: center; justify-content: center; font-size: 48px; color: var(--stone); background: var(--c-100); }
.product-wishlist { position: absolute; top: 10px; right: 10px; width: 30px; height: 30px; border-radius: 50%; background: var(--white); border: 1px solid var(--smoke); cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 13px; box-shadow: var(--sh-xs); transition: transform .22s var(--spring), box-shadow .22s; }
.product-wishlist:hover { transform: scale(1.15); box-shadow: var(--sh-sm); }
.product-body { padding: 14px; flex: 1; }
.product-name { font-size: 14px; font-weight: 500; color: var(--ink-dk); margin-bottom: 6px; line-height: 1.45; }
.product-footer { padding: 11px 14px; border-top: 1px solid var(--smoke); background: var(--c-50); }
.product-carousel-img { transition: opacity .35s ease; }
.action-buttons { display: flex; gap: 6px; align-items: center; margin-bottom: 7px; }
.btn-buy, .btn-cart { flex: 1; border-radius: var(--r-xs); font-size: 12px; font-weight: 600; padding: 8px 10px; border: none; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 5px; letter-spacing: .2px; position: relative; overflow: hidden; transition: transform .18s, opacity .18s, box-shadow .18s, background .18s; }
.btn-buy  { background: var(--c-50); color: var(--ink); border: 1px solid var(--smoke); }
.btn-cart { background: var(--ink-dk); color: var(--white); }
.btn-buy:hover  { background: var(--c-100); transform: translateY(-1px); }
.btn-cart:hover { background: var(--c-800); transform: translateY(-1px); }
.btn-buy:active, .btn-cart:active { transform: scale(.97); }
.btn-buy:disabled, .btn-cart:disabled { opacity: .28; cursor: not-allowed; transform: none; }
.btn-detail { display: block; text-align: center; padding: 7px; border: 1px solid var(--smoke); border-radius: var(--r-xs); color: var(--ink-lt); background: var(--white); font-size: 12px; font-weight: 500; text-decoration: none; letter-spacing: .2px; transition: border-color var(--t), color var(--t), background var(--t); }
.btn-detail:hover { border-color: var(--gold); color: var(--gold-dk); background: var(--gold-pale); }
.quantity-control { display: flex; align-items: center; gap: 4px; background: var(--c-100); border-radius: var(--r-xs); padding: 3px 6px; flex-shrink: 0; border: 1px solid var(--smoke); }
.qty-btn { width: 22px; height: 22px; border: none; border-radius: 3px; background: var(--white); color: var(--ink); font-weight: 600; font-size: 13px; cursor: pointer; transition: background var(--t); }
.qty-btn:hover { background: var(--smoke); }
.qty-value { font-size: 12px; font-weight: 600; min-width: 20px; text-align: center; }
@media(max-width:576px) { .product-img, .product-img-placeholder { height: 160px; } .product-body { padding: 10px; } .product-name { font-size: 13px; } .btn-buy, .btn-cart { width: 34px; height: 34px; flex: none; border-radius: 50%; padding: 0; font-size: 0; } .btn-buy i, .btn-cart i { font-size: 13px; margin: 0; } .btn-buy .btn-text, .btn-cart .btn-text { display: none; } .action-buttons { gap: 5px; } }
@media(min-width:577px) and (max-width:768px) { .btn-buy .btn-text, .btn-cart .btn-text { display: none; } .btn-buy, .btn-cart { padding: 9px; } }
.kzor-ripple { position: absolute; border-radius: 50%; background: rgba(255,255,255,.24); transform: scale(0); animation: ripple .5s linear; pointer-events: none; }
@keyframes ripple { to{transform:scale(4);opacity:0} }

/* ═══════════════════════════════════════
   PROFIL, TESTI, KONTAK, FOOTER
═══════════════════════════════════════ */
.profil-img-main { border-radius: var(--r-lg); object-fit: cover; width: 100%; height: 420px; }
.testi-card { background: var(--white); border: 1px solid var(--smoke); border-radius: var(--r-md); padding: 26px; position: relative; transition: border-color var(--t), box-shadow var(--t), transform var(--t); }
.testi-card:hover { border-color: var(--gold); box-shadow: var(--sh-md); transform: translateY(-3px); }
.testi-card::before { content: '\201C'; position: absolute; top: 12px; left: 20px; font-family: var(--ff-display); font-size: 64px; line-height: 1; color: var(--gold-pale); pointer-events: none; }
.kontak-section { background: var(--ink-dk); color: var(--white); }
.kontak-card { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.07); border-radius: var(--r-md); padding: 18px; display: flex; gap: 13px; height: 100%; transition: background .22s, transform .22s; }
.kontak-card:hover { background: rgba(255,255,255,.08); transform: translateY(-3px); }
.kontak-icon { font-size: 22px; flex-shrink: 0; margin-top: 1px; }
.kontak-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px; color: rgba(255,255,255,.3); margin-bottom: 4px; }
.kontak-val   { font-size: 14px; font-weight: 500; color: var(--white); }
#map { height: 300px; border-radius: var(--r-md); overflow: hidden; border: 1px solid rgba(255,255,255,.07); }
.btn-map { display: inline-flex; align-items: center; gap: 6px; padding: 11px 26px; background: var(--gold); color: var(--white); border: none; border-radius: var(--r-xs); font-size: 13px; font-weight: 600; letter-spacing: .4px; text-decoration: none; transition: background var(--t), transform var(--t); }
.btn-map:hover { background: var(--gold-lt); color: var(--white); transform: translateY(-1px); }
.footer { background: var(--ink-dk); color: rgba(255,255,255,.35); border-top: 1px solid rgba(255,255,255,.05); }
.footer-brand { display: flex; align-items: center; gap: 10px; font-family: var(--ff-display); font-size: 1.3rem; font-weight: 600; color: var(--white); margin-bottom: 14px; }
.footer-brand img { height: 30px; width: auto; }
.footer p { font-size: 13px; line-height: 1.75; }
.footer h6 { color: var(--white); font-size: 10px; font-weight: 600; letter-spacing: 2.5px; text-transform: uppercase; margin-bottom: 18px; }
.footer a { color: rgba(255,255,255,.32); text-decoration: none; display: block; margin-bottom: 11px; font-size: 13px; transition: color var(--t); }
.footer a:hover { color: rgba(255,255,255,.75); }
.footer-social { display: flex; gap: 8px; margin-top: 18px; }
.social-btn { width: 32px; height: 32px; background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.07); border-radius: var(--r-xs); display: flex; align-items: center; justify-content: center; font-size: 14px; color: rgba(255,255,255,.32); text-decoration: none; transition: all var(--t); }
.social-btn:hover { background: var(--gold); border-color: var(--gold); color: var(--white); transform: translateY(-2px); }
.footer-divider { border-top: 1px solid rgba(255,255,255,.06); margin: 26px 0 18px; }
.footer-bottom { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; font-size: 11px; letter-spacing: .5px; padding-bottom: 26px; }
.footer .btn-subscribe { background: var(--gold); color: var(--white); border: none; border-radius: var(--r-xs); font-weight: 600; font-size: 12px; padding: 9px 16px; letter-spacing: .3px; cursor: pointer; transition: background var(--t), transform var(--t); }
.footer .btn-subscribe:hover { background: var(--gold-lt); transform: translateY(-1px); }
.footer input { border-radius: var(--r-xs); border: 1px solid rgba(255,255,255,.1); background: rgba(255,255,255,.05); color: var(--white); padding: 9px 13px; font-size: 13px; font-family: var(--ff-body); }
.footer input::placeholder { color: rgba(255,255,255,.22); }
.footer input:focus { outline: none; border-color: var(--gold); }
@media(max-width:768px) { .footer-bottom { flex-direction: column; text-align: center; } }

/* ═══════════════════════════════════════
   REVEAL
═══════════════════════════════════════ */
.reveal { opacity: 0; transform: translateY(22px); transition: opacity .6s var(--ease), transform .6s var(--ease); will-change: opacity, transform; }
.reveal.visible { opacity: 1; transform: translateY(0); }
</style>
</head>
<body>

<div id="kzorProgress" aria-hidden="true"></div>

<div id="kzorPageLoader" aria-hidden="true">
    <img src="/uploads/logo/logokzor.png" alt="K-ZOR" class="kzl-logo" onerror="this.style.display='none'">
    <div class="kzl-ring"></div>
    <span class="kzl-txt">Memuat</span>
</div>

<!-- ═══════ ALERT MODAL (menggantikan flash alert pojok) ═══════ -->
<div id="kzorAlertModal" role="dialog" aria-modal="true" aria-labelledby="kzorAlertTitle"
     onclick="if(event.target===this)kzorAlertClose()">
    <div id="kzorAlertBox">
        <div class="kzr-modal-strip" id="kzorAlertStrip"></div>
        <div class="kzr-modal-body">
            <div class="kzr-modal-icon" id="kzorAlertIcon"></div>
            <div class="kzr-modal-title" id="kzorAlertTitle"></div>
            <div class="kzr-modal-msg"  id="kzorAlertMsg"></div>
            <ul  class="kzr-modal-list" id="kzorAlertList" style="display:none"></ul>
        </div>
        <div class="kzr-modal-footer">
            <button class="kzr-modal-btn" id="kzorAlertBtn" onclick="kzorAlertClose()">
                OK, Mengerti
            </button>
        </div>
    </div>
</div>

<div class="toast-container-custom" id="toastContainer"></div>
<div class="live-activity"><div class="live-dot"></div><span id="liveText">24 orang melihat koleksi</span></div>

<!-- FAB Stack -->
<div class="kzor-fab-stack">
    <?php if (session()->get('customer_id')): ?>
    <a href="/chat" id="chatFloatBtn" title="Chat dengan Toko">
        <i class="bi bi-chat-dots-fill"></i>
        <span id="chatFloatBadge"></span>
    </a>
    <?php endif; ?>
    <button id="kzorScrollTop" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up" style="font-size:13px"></i>
    </button>
</div>

<?php
$db = \Config\Database::connect();
$totalQty = 0;
if (session()->get('customer_id')) {
    $r = $db->table('carts')->selectSum('qty', 'total_qty')->where('customer_id', session()->get('customer_id'))->get()->getRow();
    $totalQty = $r->total_qty ?? 0;
}
?>

<nav class="navbar-custom" id="navbar">
    <div class="navbar-inner">
        <a href="/shop" class="navbar-brand-text" data-no-loader>
            <img src="/uploads/logo/logokzor.png" alt="K-ZOR Interior"
                 onerror="this.outerHTML='<span style=\'font-family:var(--ff-display);font-weight:600;font-size:1.35rem;color:var(--ink-dk)\'>K-ZOR</span>'">
        </a>
        <form action="/shop" method="get" class="nav-search desktop flex-grow-1" style="max-width:360px" data-no-loader>
            <input type="text" name="q" placeholder="Cari furniture, dekorasi…" value="<?= esc($keyword ?? '') ?>">
            <button type="submit"><i class="bi bi-search" style="font-size:12px"></i></button>
        </form>
        <div class="d-flex align-items-center gap-2 ms-auto">

            <?php if (session()->get('customer_id')): ?>
            <!-- LOGGED IN: Riwayat + Keranjang + Avatar -->
            <a href="/shop/riwayat" class="btn-outline-custom d-none d-sm-flex">
                <i class="bi bi-clock-history" style="font-size:12px"></i> Riwayat
            </a>
            <a href="/shop/profil" class="btn-outline-custom d-none d-sm-flex" 
   style="border-color:var(--gold);color:var(--gold-dk);background:var(--gold-pale)"
   title="Profil & Pengaturan Akun">
    <i class="bi bi-person-circle" style="font-size:13px"></i>
    <span class="d-none d-md-inline">Profil</span>
</a>
            <a href="/shop/cart" class="cart-btn">
                <i class="bi bi-bag" style="font-size:13px"></i>
                <span class="cart-label">Keranjang</span>
                <?php if ($totalQty > 0): ?><span class="badge"><?= $totalQty ?></span><?php endif; ?>
            </a>
            <?php else: ?>
            <!-- GUEST: Keranjang + Masuk + Daftar -->
            <a href="/shop/cart" class="cart-btn" style="background:var(--c-800)">
                <i class="bi bi-bag" style="font-size:13px"></i>
                <span class="cart-label">Keranjang</span>
                <?php if ($totalQty > 0): ?><span class="badge"><?= $totalQty ?></span><?php endif; ?>
            </a>
            <a href="/login" class="btn-outline-custom">
                <i class="bi bi-box-arrow-in-right" style="font-size:12px"></i>
                <span class="d-none d-sm-inline">Masuk</span>
            </a>
            <a href="/register" class="cart-btn" style="background:var(--gold);box-shadow:0 4px 14px rgba(184,150,62,.25)">
                <i class="bi bi-person-plus" style="font-size:13px"></i>
                <span class="cart-label">Daftar</span>
            </a>
            <?php endif; ?>

            <?php if (session()->get('customer_id')): ?>
            <div class="user-dropdown-wrap" id="userDropdownWrap">
                <button class="user-trigger" onclick="toggleUserMenu()">
                    <!-- BARU -->
<div class="user-avatar" style="overflow:hidden">
    <?php if (!empty($userFoto)): ?>
        <img src="/uploads/profil/<?= esc($userFoto) ?>"
             alt="Foto"
             style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
    <?php elseif ($isLoggedIn && $userName): ?>
        <?= strtoupper(substr($userName, 0, 1)) ?>
    <?php else: ?>
        <i class="bi bi-person" style="font-size:12px"></i>
    <?php endif; ?>
</div>
                    <span class="d-none d-md-inline" style="font-size:12px;font-weight:500;color:var(--ink-lt)">
                        <?= $isLoggedIn ? esc(explode(' ', $userName)[0]) : 'Akun' ?>
                    </span>
                    <i class="bi bi-chevron-down" id="userChevron" style="font-size:10px;color:var(--muted);transition:transform .22s"></i>
                </button>
                <div class="user-dropdown-menu" id="userDropdownMenu">
                    <div class="udm-header">
                        <!-- BARU -->
<div class="udm-avatar" style="overflow:hidden">
    <?php if (!empty($userFoto)): ?>
        <img src="/uploads/profil/<?= esc($userFoto) ?>"
             alt="Foto Profil"
             style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
    <?php else: ?>
        <?= $isLoggedIn ? strtoupper(substr($userName ?? 'T', 0, 1)) : '✦' ?>
    <?php endif; ?>
</div>
                        <div>
                            <?php if ($isLoggedIn): ?>
                                <div class="udm-name">Halo, <?= esc(explode(' ', $userName)[0]) ?></div>
                                <div class="udm-email"><?= esc($userEmail ?? 'Pelanggan Setia') ?></div>
                            <?php else: ?>
                                <div class="udm-name">Selamat Datang</div>
                                <div class="udm-email">Masuk untuk pengalaman lebih baik</div>
                            <?php endif; ?>
                        </div>
                    </div>
                   <?php if ($isLoggedIn): ?>
<div class="udm-section">
    <a href="/shop/profil" class="udm-item">
        <span>👤</span>
        <div>
            <strong style="font-size:13px">Profil &amp; Akun</strong><br>
            <span style="font-size:11px;color:var(--muted)">Edit data diri</span>
        </div>
    </a>
    <a href="/shop/riwayat" class="udm-item">
        <span>📦</span>
        <div>
            <strong style="font-size:13px">Pesanan Saya</strong><br>
            <span style="font-size:11px;color:var(--muted)">Cek status &amp; riwayat</span>
        </div>
    </a>
    <a href="/shop/cart" class="udm-item">
        <span>🛍</span>
        <div>
            <strong style="font-size:13px">Keranjang</strong><br>
            <span style="font-size:11px;color:var(--muted)">
                <?php if ($totalQty > 0): ?>
                    <?= $totalQty ?> item di keranjang
                <?php else: ?>
                    Lihat isi keranjang
                <?php endif; ?>
            </span>
        </div>
    </a>
    <a href="/wishlist" class="udm-item">
        <span>♡</span>
        <div><strong style="font-size:13px">Wishlist</strong></div>
    </a>
</div>
<div class="udm-divider"></div>
<div class="udm-section" style="padding: 4px 10px 8px;">
    <a href="#" class="udm-item udm-logout"
       style="border-radius:var(--r-xs);background:rgba(198,40,40,.05);border:1px solid rgba(198,40,40,.12);padding:9px 10px;"
       onclick="showLogoutModal();return false;">
        <span>🚪</span>
        <strong style="font-size:13px">Keluar dari Akun</strong>
    </a>
</div>
<?php else: ?>
                    <div class="udm-section">
                        <a href="/login"        class="udm-item"><span>→</span><strong style="font-size:13px">Masuk</strong></a>
                        <a href="/register"     class="udm-item"><span>✦</span><strong style="font-size:13px">Daftar Gratis</strong></a>
                        <a href="/wishlist"     class="udm-item"><span>♡</span><strong style="font-size:13px">Wishlist</strong></a>
                        <a href="/shop/riwayat" class="udm-item"><span>📦</span><strong style="font-size:13px">Cek Pesanan</strong></a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="navbar-mobile-search">
        <form action="/shop" method="get" data-no-loader class="nav-search" style="max-width:100%">
            <input type="text" name="q" placeholder="Cari produk…" value="<?= esc($keyword ?? '') ?>" style="width:100%">
            <button type="submit"><i class="bi bi-search" style="font-size:12px"></i></button>
        </form>
    </div>
</nav>

<?= $this->renderSection('content') ?>

<footer class="footer pt-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-md-4">
                <div class="footer-brand">
                    <img src="/uploads/logo/logokzor.png" alt="K-ZOR" onerror="this.style.display='none'">
                    <span>K-ZOR Interior</span>
                </div>
                <p>Menciptakan ruang indah dengan furniture berkualitas. Desain timeless, harga terbaik.</p>
                <div class="footer-social">
                    <a href="https://instagram.com/kzor.interior" target="_blank" rel="noopener" class="social-btn"><i class="bi bi-instagram"></i></a>
                    <a href="https://facebook.com/kzor.interior" target="_blank" rel="noopener" class="social-btn"><i class="bi bi-facebook"></i></a>
                    <a href="https://youtube.com/@kzorinterior" target="_blank" rel="noopener" class="social-btn"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
            <div class="col-6 col-md-2">
                <h6>Toko</h6>
                <a href="/shop">Semua Produk</a>
                <a href="/shop/riwayat">Riwayat Order</a>
                <a href="/shop/cart">Keranjang</a>
                <a href="/shop#profil" data-no-loader>Tentang Kami</a>
            </div>
            <div class="col-6 col-md-2">
                <h6>Bantuan</h6>
                <a href="/shop#produk" data-no-loader>Cara Berbelanja</a>
                <a href="https://wa.me/6281234567890?text=Halo%20K-ZOR%2C%20saya%20ingin%20tanya%20kebijakan%20return" target="_blank" rel="noopener">Kebijakan Return</a>
                <a href="https://wa.me/6281234567890?text=Halo%20K-ZOR%2C%20saya%20punya%20pertanyaan" target="_blank" rel="noopener">FAQ / Pertanyaan</a>
                <a href="/shop#kontak" data-no-loader>Hubungi Kami</a>
            </div>
            <div class="col-md-4">
                <h6>Newsletter</h6>
                <p style="margin-bottom:16px">Dapatkan update koleksi terbaru & penawaran eksklusif.</p>
                <div class="d-flex gap-2">
                    <input type="email" placeholder="Email Anda" class="form-control" style="border-radius:var(--r-xs);border:1px solid rgba(255,255,255,.1);background:rgba(255,255,255,.05);color:#fff;padding:9px 13px;font-size:13px">
                    <button class="btn btn-subscribe" onclick="subscribeNewsletter(this)">Kirim</button>
                </div>
            </div>
        </div>
        <div class="footer-divider"></div>
        <div class="footer-bottom">
            <span>© <?= date('Y') ?> K-ZOR Interior. All rights reserved.</span>
            <div style="display:flex;gap:18px">
                <a href="#" style="display:inline;margin:0">Privasi</a>
                <a href="#" style="display:inline;margin:0">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
var csrfToken='<?= csrf_token() ?>';
var csrfHash='<?= csrf_hash() ?>';

/* ─── PAGE LOADER ─── */
var _ld=document.getElementById('kzorPageLoader');
function showLoader(){_ld&&_ld.classList.add('active');}
function hideLoader(){_ld&&_ld.classList.remove('active');}
document.addEventListener('click',function(e){
    var a=e.target.closest('a');if(!a)return;
    var h=a.getAttribute('href');
    if(!h||h.startsWith('#')||h.startsWith('javascript')||a.target==='_blank'||a.hasAttribute('data-no-loader'))return;
    try{var u=new URL(h,location.href);if(u.origin!==location.origin)return;if(u.pathname===location.pathname&&u.search===location.search)return;}catch(_){}
    if(a.id==='chatFloatBtn')return;
    showLoader();
});
document.addEventListener('submit',function(e){if(!e.target.hasAttribute('data-no-loader'))showLoader();});
window.addEventListener('pageshow',hideLoader);window.addEventListener('load',hideLoader);

/* ─── SCROLL ─── */
var _prog=document.getElementById('kzorProgress'),_nav=document.getElementById('navbar'),_stt=document.getElementById('kzorScrollTop'),_tick=false;
window.addEventListener('scroll',function(){
    if(_tick)return;_tick=true;
    requestAnimationFrame(function(){
        var s=window.scrollY,dh=document.documentElement.scrollHeight-window.innerHeight;
        if(_prog)_prog.style.width=(dh>0?Math.min(100,s/dh*100):0)+'%';
        if(_nav)_nav.classList.toggle('scrolled',s>40);
        if(_stt)_stt.classList.toggle('show',s>280);
        _tick=false;
    });
},{passive:true});
_stt&&_stt.addEventListener('click',function(){window.scrollTo({top:0,behavior:'smooth'});});

/* ─── ALERT MODAL ─── */
var _kzrCfg = {
    success: { strip:'#22C55E', icon:'✅', btnColor:'#22C55E', title:'Berhasil' },
    error:   { strip:'#EF4444', icon:'❌', btnColor:'#EF4444', title:'Terjadi Kesalahan' },
    info:    { strip:'#3B82F6', icon:'ℹ️', btnColor:'#3B82F6', title:'Informasi' },
};

function kzorAlertShow(type, msg, errors) {
    var cfg  = _kzrCfg[type] || _kzrCfg.info;
    var modal = document.getElementById('kzorAlertModal');
    document.getElementById('kzorAlertStrip').style.background = cfg.strip;
    document.getElementById('kzorAlertIcon').textContent  = cfg.icon;
    document.getElementById('kzorAlertTitle').textContent = cfg.title;
    document.getElementById('kzorAlertBtn').style.background = cfg.btnColor;

    var msgEl  = document.getElementById('kzorAlertMsg');
    var listEl = document.getElementById('kzorAlertList');

    if (errors && errors.length) {
        document.getElementById('kzorAlertTitle').textContent = 'Mohon Periksa Input';
        msgEl.textContent = '';
        listEl.innerHTML  = errors.map(function(e){ return '<li>' + e + '</li>'; }).join('');
        listEl.style.display = '';
    } else {
        msgEl.textContent    = msg || '';
        listEl.style.display = 'none';
    }

    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function kzorAlertClose() {
    document.getElementById('kzorAlertModal').classList.remove('active');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e){
    if (e.key === 'Escape') kzorAlertClose();
});

/* Auto-trigger flash session */
<?php if (session()->getFlashdata('success')): ?>
window.addEventListener('load', function(){ kzorAlertShow('success', <?= json_encode(session()->getFlashdata('success')) ?>); });
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
window.addEventListener('load', function(){ kzorAlertShow('error', <?= json_encode(session()->getFlashdata('error')) ?>); });
<?php endif; ?>
<?php if (session()->getFlashdata('errors')): ?>
window.addEventListener('load', function(){ kzorAlertShow('error', '', <?= json_encode(array_values((array)session()->getFlashdata('errors'))) ?>); });
<?php endif; ?>
<?php if (session()->getFlashdata('info')): ?>
window.addEventListener('load', function(){ kzorAlertShow('info', <?= json_encode(session()->getFlashdata('info')) ?>); });
<?php endif; ?>

/* ─── TOAST (tetap untuk notif kecil non-flash) ─── */
function showToast(icon,title,msg){
    var c=document.getElementById('toastContainer');
    var t=document.createElement('div');t.className='toast-notif';
    t.innerHTML='<span style="font-size:15px">'+icon+'</span>'
        +'<div><div style="font-weight:600;font-size:13px;color:var(--ink-dk)">'+title+'</div>'
        +(msg?'<div style="font-size:12px;color:var(--muted);margin-top:2px">'+msg+'</div>':'')+'</div>'
        +'<button class="toast-close" onclick="this.closest(\'.toast-notif\').remove()">✕</button>';
    c.appendChild(t);
    setTimeout(function(){
        t.style.transition='opacity .26s,transform .26s';
        t.style.opacity='0';t.style.transform='translateY(8px)';
        setTimeout(function(){t.remove();},280);
    },4000);
}

/* ─── USER DROPDOWN ─── */
function toggleUserMenu(){
    var m=document.getElementById('userDropdownMenu'),c=document.getElementById('userChevron');
    m&&m.classList.toggle('open');
    if(c)c.style.transform=(m&&m.classList.contains('open'))?'rotate(180deg)':'';
}
document.addEventListener('click',function(e){
    var w=document.getElementById('userDropdownWrap');
    if(!w||w.contains(e.target))return;
    document.getElementById('userDropdownMenu')?.classList.remove('open');
    var c=document.getElementById('userChevron');if(c)c.style.transform='';
});

/* ─── SECRET ADMIN ─── */
var _tap=0,_tapT=null,_brand=document.querySelector('.navbar-brand-text');
if(_brand)_brand.addEventListener('click',function(e){
    e.preventDefault();_tap++;clearTimeout(_tapT);_tapT=setTimeout(function(){_tap=0;},1500);
    if(_tap>=5){_tap=0;var a=document.createElement('a');a.href='/admin/login';a.target='_blank';a.rel='noopener';document.body.appendChild(a);a.click();document.body.removeChild(a);}
    else{window.location.href='/shop';}
});

/* ─── WISHLIST ─── */
function toggleWishlist(btn,id){
    var lg=<?= session()->get('customer_logged_in') ? 'true' : 'false' ?>;
    if(!lg){showToast('—','Login Diperlukan','Silakan login untuk menyimpan wishlist');setTimeout(function(){window.location.href='/login';},1500);return;}
    btn.disabled=true;
    fetch('/wishlist/toggle',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'product_id='+id+'&'+csrfToken+'='+csrfHash})
    .then(function(r){return r.json();})
    .then(function(d){
        if(d.csrf_token&&d.csrf_hash){csrfToken=d.csrf_token;csrfHash=d.csrf_hash;}
        if(d.success){btn.textContent=d.wishlisted?'♥':'♡';showToast(d.wishlisted?'♥':'♡',d.wishlisted?'Disimpan':'Dihapus',d.wishlisted?'Ditambahkan ke wishlist':'Dihapus dari wishlist');}
        else showToast('—','Gagal',d.message||'Terjadi kesalahan');
    }).catch(function(){showToast('—','Error','Gagal terhubung');}).finally(function(){btn.disabled=false;});
}
<?php if (session()->get('customer_logged_in')): ?>
fetch('/wishlist/my-list').then(function(r){return r.json();}).then(function(ids){
    document.querySelectorAll('.product-wishlist').forEach(function(b){if(ids.includes(parseInt(b.dataset.productId)))b.textContent='♥';});
});
<?php endif; ?>

/* ─── CART/QTY ─── */
function updateQuantity(btn,delta,id,stok){var el=document.getElementById('qty-'+id);if(!el)return;el.textContent=Math.max(1,Math.min(stok,parseInt(el.textContent)+delta));}
function addToCart(id,stok){
    var qty=parseInt((document.getElementById('qty-'+id)||{}).textContent||1);
    if(qty<1||qty>stok){showToast('—','Stok tidak cukup','Periksa kembali jumlah');return;}
    var f=document.createElement('form');f.method='POST';f.action='/shop/add/'+id;f.style.display='none';
    [[csrfToken,csrfHash],['quantity',qty]].forEach(function(p){var i=document.createElement('input');i.type='hidden';i.name=p[0];i.value=p[1];f.appendChild(i);});
    document.body.appendChild(f);setTimeout(function(){f.submit();},180);
}
function checkoutNow(id,n,p,stok){
    var el=document.getElementById('detail-qty')||document.getElementById('qty-'+id);
    var qty=el?parseInt(el.textContent):1;if(isNaN(qty)||qty<1)qty=1;
    if(qty>stok){showToast('—','Stok tidak cukup','Tersedia '+stok+' unit');return;}
    window.location.href='/shop/beli-langsung/'+id+'?qty='+qty;
}

/* ─── FILTER/LOAD MORE ─── */
function lihatSemuaProduk(){
    var wrap=document.getElementById('productsWrapper'),btn=document.getElementById('lihatSemuaWrap');
    if(!wrap)return;if(btn)btn.remove();wrap.style.opacity='.3';
    fetch('/shop/filter-ajax').then(function(r){return r.json();}).then(function(d){
        wrap.innerHTML=d.html||'';
        wrap.querySelectorAll('.reveal').forEach(function(e){e.classList.remove('reveal');e.classList.add('visible');});
        wrap.style.opacity='1';
        if(typeof window.initProductCarousels==='function')setTimeout(window.initProductCarousels,100);
    }).catch(function(){wrap.style.opacity='1';});
}
function filterKategori(el,slug){
    document.querySelectorAll('.kategori-pill').forEach(function(p){p.classList.remove('active');});
    if(el)el.classList.add('active');
    var wrap=document.getElementById('productsWrapper');if(!wrap)return;
    wrap.style.opacity='.3';wrap.style.transition='opacity .2s';
    fetch((slug&&slug!=='')?'/shop/filter-ajax?kategori='+encodeURIComponent(slug):'/shop/filter-ajax')
    .then(function(r){return r.json();}).then(function(d){
        wrap.innerHTML=d.html||'';
        wrap.querySelectorAll('.reveal').forEach(function(e){e.classList.remove('reveal');e.classList.add('visible');});
        wrap.style.opacity='1';
        if(typeof window.initProductCarousels==='function')setTimeout(window.initProductCarousels,80);
    }).catch(function(){wrap.style.opacity='1';});
}

/* ─── COUNTDOWN ─── */
function updateCountdown(){
    var end=new Date();end.setHours(23,59,59,999);
    var d=end-new Date(),h=Math.floor(d/3600000),m=Math.floor((d%3600000)/60000),s=Math.floor((d%60000)/1000);
    var pad=function(n){return String(n).padStart(2,'0');};
    if(document.getElementById('cd-h')){document.getElementById('cd-h').textContent=pad(h);document.getElementById('cd-m').textContent=pad(m);document.getElementById('cd-s').textContent=pad(s);}
}
setInterval(updateCountdown,1000);

/* ─── REVEAL ─── */
(function(){
    if(!window.IntersectionObserver)return;
    function obs(){document.querySelectorAll('.reveal:not(.visible)').forEach(function(el){
        var io=new IntersectionObserver(function(en,o){en.forEach(function(e){if(e.isIntersecting){e.target.classList.add('visible');o.unobserve(e.target);}});},{threshold:.08,rootMargin:'0px 0px -18px 0px'});
        io.observe(el);
    });}
    document.addEventListener('DOMContentLoaded',obs);
    new MutationObserver(obs).observe(document.body,{childList:true,subtree:true});
})();

/* ─── RIPPLE ─── */
document.addEventListener('click',function(e){
    var btn=e.target.closest('.btn-hero-primary,.btn-hero-primary-dark,.btn-cart,.btn-buy,.btn-map,.cart-btn');
    if(!btn)return;
    var r=btn.getBoundingClientRect(),sz=Math.max(r.width,r.height)*1.4;
    var rp=document.createElement('span');rp.className='kzor-ripple';
    rp.style.cssText='width:'+sz+'px;height:'+sz+'px;left:'+(e.clientX-r.left-sz/2)+'px;top:'+(e.clientY-r.top-sz/2)+'px;';
    btn.style.position='relative';btn.style.overflow='hidden';btn.appendChild(rp);
    rp.addEventListener('animationend',function(){rp.remove();});
});

/* ─── MAP ─── */
var mapEl=document.getElementById('map');
if(mapEl){
    var map=L.map('map').setView([-6.894163922676638,109.61709635677549],16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(map);
    L.marker([-6.894163922676638,109.61709635677549]).addTo(map).bindPopup('<b>K-ZOR Interior</b><br>Jl. Mayjen Sutoyo No.226, Pekalongan').openPopup();
}

/* ─── NEWSLETTER ─── */
function subscribeNewsletter(btn){
    var input=btn.previousElementSibling;
    var email=input?input.value.trim():'';
    if(!email||!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){showToast('✉','Email Tidak Valid','Masukkan alamat email yang benar');return;}
    btn.disabled=true;btn.textContent='...';
    setTimeout(function(){
        showToast('✓','Terima Kasih!','Anda akan menerima info koleksi terbaru');
        input.value='';btn.disabled=false;btn.textContent='Kirim';
    },800);
}

/* ─── CHAT BADGE POLLING ─── */
<?php if (session()->get('customer_id')): ?>
(function(){
    async function check(){
        try{
            var res=await fetch('/chat/unread-count');
            var data=await res.json();
            var n=data.count||0;
            var btn=document.getElementById('chatFloatBtn');
            var badge=document.getElementById('chatFloatBadge');
            if(!btn||!badge)return;
            if(n>0){badge.textContent=n>9?'9+':n;badge.style.display='flex';btn.classList.add('has-notif');}
            else{badge.style.display='none';btn.classList.remove('has-notif');}
        }catch(e){}
    }
    check();setInterval(check,8000);
})();
<?php endif; ?>
</script>

<!-- ═══ MODAL LOGOUT ═══ -->
<div id="logoutModal"
     style="display:none;position:fixed;inset:0;z-index:19998;
            background:rgba(28,26,22,.65);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);
            align-items:center;justify-content:center;padding:20px"
     onclick="if(event.target===this)closeLogoutModal()">
    <div style="background:var(--white);border-radius:var(--r-lg);
                width:100%;max-width:360px;overflow:hidden;
                animation:alertIn .32s var(--spring) both;
                box-shadow:0 40px 90px rgba(0,0,0,.35)">

        <!-- Strip merah -->
        <div style="height:4px;background:#EF4444"></div>

        <!-- Body -->
        <div style="padding:28px 28px 20px;text-align:center">
            <div style="font-size:42px;line-height:1;margin-bottom:14px">🚪</div>
            <div style="font-size:16px;font-weight:700;color:var(--ink-dk);margin-bottom:8px">
                Yakin ingin keluar?
            </div>
            <div style="font-size:13px;color:var(--ink-lt);line-height:1.7">
                Sesi belanja Anda akan diakhiri.<br>
                Keranjang yang tersimpan tetap aman.
            </div>
        </div>

        <!-- Tombol -->
        <div style="padding:0 28px 24px;display:flex;gap:8px">
            <button onclick="closeLogoutModal()"
                    style="flex:1;padding:11px;border:1px solid var(--smoke);
                           border-radius:var(--r-xs);background:var(--white);
                           color:var(--ink-lt);font-size:13px;font-weight:600;
                           font-family:var(--ff-body);cursor:pointer;
                           transition:background .2s,border-color .2s,color .2s"
                    onmouseover="this.style.background='var(--c-50)';this.style.borderColor='var(--stone)';this.style.color='var(--ink)'"
                    onmouseout="this.style.background='var(--white)';this.style.borderColor='var(--smoke)';this.style.color='var(--ink-lt)'">
                <i class="bi bi-x-lg" style="font-size:11px;margin-right:5px"></i>Batal
            </button>
            <a href="/logout" data-no-loader
               style="flex:1;padding:11px;border:none;border-radius:var(--r-xs);
                      background:#EF4444;color:var(--white);font-size:13px;font-weight:600;
                      font-family:var(--ff-body);cursor:pointer;text-decoration:none;
                      display:flex;align-items:center;justify-content:center;gap:6px;
                      transition:background .2s,transform .18s"
               onmouseover="this.style.background='#DC2626';this.style.transform='translateY(-1px)'"
               onmouseout="this.style.background='#EF4444';this.style.transform=''">
                <i class="bi bi-box-arrow-right" style="font-size:13px"></i>Keluar
            </a>
        </div>
    </div>
</div>

<script>
function showLogoutModal() {
    /* Tutup dropdown dulu */
    document.getElementById('userDropdownMenu')?.classList.remove('open');
    var c = document.getElementById('userChevron');
    if (c) c.style.transform = '';

    var m = document.getElementById('logoutModal');
    m.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}
function closeLogoutModal() {
    document.getElementById('logoutModal').style.display = 'none';
    document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeLogoutModal();
});
</script>
</body>
</html>
