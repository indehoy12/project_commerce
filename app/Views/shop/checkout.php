<?php $this->extend('layouts/shop') ?>
<?php $this->section('content') ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,700;1,9..144,300&display=swap" rel="stylesheet">

<style>
/* ═══════════════════════════════════════════
   UNIFIED DESIGN TOKENS
═══════════════════════════════════════════ */
:root {
    --gold:       #B8963E;
    --gold-dk:    #9A7C30;
    --gold-lt:    #D4AE6A;
    --gold-pale:  #FBF5E6;
    --ink:        #18140F;
    --ink-2:      #3A342A;
    --ink-3:      #6B6158;
    --muted:      #9E9788;
    --smoke:      #ECEAE3;
    --bg:         #F9F7F3;
    --white:      #FFFFFF;
    --green:      #166534;
    --green-bg:   #F0FDF4;
    --green-bd:   #86EFAC;
    --red:        #B91C1C;
    --red-bg:     #FEF2F2;
    --amber:      #92400E;
    --amber-bg:   #FFFBEB;
    --r-sm:       10px;
    --r-md:       14px;
    --r-lg:       20px;
    --r-xl:       26px;
    --shadow:     0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.06);
    --shadow-lg:  0 8px 32px rgba(0,0,0,.12);
    --ff-disp:    'Fraunces', Georgia, serif;
    --ff-body:    'Plus Jakarta Sans', system-ui, sans-serif;
    --ease:       cubic-bezier(.4,0,.2,1);
    --t:          .2s;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: var(--ff-body); background: var(--bg); color: var(--ink); }

/* ═══ LAYOUT ═══ */
.ck-wrap  { max-width: 1080px; margin: 0 auto; padding: 32px 20px 80px; }
.ck-grid  { display: grid; grid-template-columns: 1fr 360px; gap: 24px; align-items: start; }

/* ═══════════════════════════════════════════
   STEP BAR — UNIFIED
═══════════════════════════════════════════ */
.step-bar   { display: flex; align-items: center; justify-content: center; margin-bottom: 36px; }
.step-item  { display: flex; flex-direction: column; align-items: center; gap: 6px; position: relative; }
.step-dot   { width: 34px; height: 34px; border-radius: 50%; border: 2px solid var(--smoke);
              background: var(--white); display: flex; align-items: center; justify-content: center;
              font-size: 12px; font-weight: 700; color: var(--muted);
              transition: all .3s var(--ease); z-index: 1; }
.step-item.done   .step-dot { background: var(--gold);  border-color: var(--gold);  color: #fff; box-shadow: 0 0 0 4px rgba(184,150,62,.15); }
.step-item.active .step-dot { background: var(--ink);   border-color: var(--ink);   color: #fff; box-shadow: 0 0 0 4px rgba(24,20,15,.1); }
.step-lbl   { font-size: 10px; font-weight: 700; color: var(--muted); letter-spacing: .5px; text-transform: uppercase; white-space: nowrap; }
.step-item.done   .step-lbl { color: var(--gold-dk); }
.step-item.active .step-lbl { color: var(--ink); }
.step-connector { flex: 1; height: 2px; background: var(--smoke); max-width: 80px; min-width: 32px;
                  margin: 0 4px; margin-bottom: 26px; border-radius: 2px; transition: background .4s; }
.step-connector.done { background: var(--gold); }

/* ═══ SECTION HEADER ═══ */
.sec-head   { display: flex; align-items: center; gap: 10px; margin-bottom: 16px; }
.sec-num    { width: 28px; height: 28px; border-radius: 50%; background: var(--ink); color: #fff;
              font-size: 11px; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.sec-title  { font-size: 13px; font-weight: 700; color: var(--ink); letter-spacing: .2px; }
.sec-badge  { margin-left: auto; }

/* ═══ CARD ═══ */
.card       { background: var(--white); border: 1px solid var(--smoke); border-radius: var(--r-lg);
              padding: 20px 22px; margin-bottom: 16px; box-shadow: var(--shadow); }

/* ═══ FORM ═══ */
.f-group    { margin-bottom: 14px; }
.f-group:last-child { margin-bottom: 0; }
.f-label    { display: block; font-size: 10px; font-weight: 800; color: var(--ink-2); margin-bottom: 6px;
              letter-spacing: .5px; text-transform: uppercase; }
.f-input    { width: 100%; border: 1.5px solid var(--smoke); border-radius: var(--r-sm);
              padding: 11px 14px; font-size: 14px; font-family: var(--ff-body);
              color: var(--ink); background: var(--white); transition: border-color var(--t), box-shadow var(--t);
              -webkit-appearance: none; appearance: none; }
.f-input:focus { border-color: var(--gold); outline: none; box-shadow: 0 0 0 3px rgba(184,150,62,.12); }
.f-input::placeholder { color: var(--muted); }
textarea.f-input { resize: vertical; min-height: 72px; line-height: 1.6; }
.f-hint     { font-size: 11px; color: var(--muted); margin-top: 5px; display: flex; align-items: center; gap: 5px; line-height: 1.5; }
.input-row  { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.input-pre-wrap { display: flex; }
.input-pre  { border-radius: var(--r-sm) 0 0 var(--r-sm); border: 1.5px solid var(--smoke); border-right: none;
              background: var(--bg); font-size: 13px; font-weight: 700; padding: 11px 14px;
              color: var(--ink-2); display: flex; align-items: center; white-space: nowrap; flex-shrink: 0; }
.input-pre-wrap .f-input { border-radius: 0 var(--r-sm) var(--r-sm) 0; }

/* ═══ BADGE ═══ */
.badge      { display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px;
              border-radius: 20px; font-size: 10px; font-weight: 700; letter-spacing: .3px; }
.badge-ok   { background: #D1FAE5; color: #065F46; border: 1px solid var(--green-bd); }
.badge-pend { background: #FEF3C7; color: var(--amber); border: 1px solid #FCD34D; }

/* ═══ MAP ═══ */
.map-ship-info { display: flex; align-items: center; gap: 12px; background: var(--ink);
                 border-radius: var(--r-md); padding: 12px 16px; margin-bottom: 14px; }
.msi-icon  { font-size: 22px; flex-shrink: 0; }
.msi-body  { flex: 1; }
.msi-title { font-size: 12px; font-weight: 700; color: #fff; margin-bottom: 2px; }
.msi-desc  { font-size: 11px; color: rgba(255,255,255,.5); line-height: 1.5; }
.msi-rate  { text-align: right; flex-shrink: 0; }
.msi-rl    { font-size: 9px; color: rgba(255,255,255,.3); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 2px; }
.msi-rv    { font-size: 16px; font-weight: 700; color: var(--gold-lt); font-family: var(--ff-disp); }

.map-toolbar { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin-bottom: 12px; }
.map-wrap  { position: relative; }
#delivery-map { height: 270px; border-radius: var(--r-md); border: 1.5px solid var(--smoke); box-shadow: var(--shadow); }
.map-overlay { display: none; position: absolute; inset: 0; border-radius: var(--r-md);
               background: rgba(255,255,255,.82); backdrop-filter: blur(4px); z-index: 500;
               flex-direction: column; align-items: center; justify-content: center; gap: 10px; }
.map-overlay.show { display: flex; }
.map-spin  { width: 34px; height: 34px; border: 3px solid var(--smoke); border-top-color: var(--gold);
             border-radius: 50%; animation: spin .7s linear infinite; }
.map-ov-txt{ font-size: 12px; font-weight: 700; color: var(--ink); }
.map-ov-sub{ font-size: 10px; color: var(--muted); margin-top: -4px; }

.ongkir-boxes { display: grid; grid-template-columns: repeat(3,1fr); gap: 10px; margin: 14px 0; }
.ong-box   { background: var(--bg); border: 1.5px solid var(--smoke); border-radius: var(--r-md);
             padding: 12px; text-align: center; transition: all .3s; }
.ong-lbl   { font-size: 9px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--muted); margin-bottom: 5px; }
.ong-val   { font-family: var(--ff-disp); font-size: 1.05rem; font-weight: 700; color: var(--ink); }
.ong-val.gold { color: var(--gold-dk); }
.ong-disc  { font-size: 9px; color: var(--green); font-weight: 700; margin-top: 3px; display: none; }

.addr-detect { display: none; background: var(--bg); border: 1.5px solid var(--smoke);
               border-radius: var(--r-md); padding: 12px 14px; margin-bottom: 14px; }
.addr-detect.show { display: flex; align-items: flex-start; gap: 10px; }
.ad-lbl    { font-size: 9px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--gold-dk); margin-bottom: 3px; }
.ad-txt    { color: var(--ink); line-height: 1.6; font-size: 13px; }

.map-status { display: flex; align-items: flex-start; gap: 7px; padding: 9px 12px; border-radius: var(--r-sm);
              background: var(--bg); border: 1px solid var(--smoke); font-size: 11px; color: var(--muted); margin-top: 10px; line-height: 1.5; }
.map-status i { flex-shrink: 0; margin-top: 1px; }

.promo-strip { display: none; align-items: center; gap: 8px; padding: 10px 14px; border-radius: var(--r-sm);
               font-size: 12px; font-weight: 600; margin-top: 10px; }
.promo-ok-s  { background: var(--green-bg); border: 1.5px solid var(--green-bd); color: var(--green); }
.promo-hint-s{ background: var(--amber-bg); border: 1.5px solid #FCD34D; color: var(--amber); }

.auto-badge  { display: none; font-size: 9px; font-weight: 700; color: var(--gold-dk);
               background: var(--gold-pale); padding: 2px 8px; border-radius: 6px; margin-left: 6px;
               letter-spacing: .5px; text-transform: uppercase; vertical-align: middle; }
.auto-badge.show { display: inline; }

.profil-bar  { display: flex; align-items: flex-start; gap: 12px; background: var(--green-bg);
               border: 1.5px solid var(--green-bd); border-radius: var(--r-md); padding: 14px 18px; margin-bottom: 20px; }
.pb-ico      { font-size: 20px; flex-shrink: 0; margin-top: 1px; }
.pb-text     { flex: 1; }
.pb-title    { font-size: 13px; font-weight: 700; color: var(--green); margin-bottom: 3px; }
.pb-desc     { font-size: 11px; color: #15803D; line-height: 1.6; }
.pb-edit-btn { flex-shrink: 0; font-size: 11px; font-weight: 700; color: var(--green);
               text-decoration: none; background: rgba(255,255,255,.7); border: 1px solid var(--green-bd);
               padding: 6px 12px; border-radius: var(--r-sm); display: inline-flex; align-items: center; gap: 5px;
               transition: background var(--t); }
.pb-edit-btn:hover { background: rgba(255,255,255,.95); }

/* ═══ PAYMENT OPTIONS ═══ */
.pay-opts   { display: grid; gap: 10px; }
.pay-opt    { border: 2px solid var(--smoke); border-radius: var(--r-md); padding: 14px 16px;
              cursor: pointer; display: flex; align-items: center; gap: 14px;
              background: var(--white); transition: all var(--t) var(--ease); }
.pay-opt:hover { border-color: #C9C0B0; background: var(--bg); }
.pay-opt input[type=radio] { accent-color: var(--ink); width: 18px; height: 18px; cursor: pointer; flex-shrink: 0; }
.pay-opt.selected { border-color: var(--ink); background: var(--bg); box-shadow: 0 0 0 3px rgba(24,20,15,.05); }
.pay-name   { font-size: 14px; font-weight: 700; color: var(--ink); }
.pay-desc   { font-size: 11px; color: var(--muted); margin-top: 2px; line-height: 1.5; }

/* ═══ BTN — UNIFIED ═══ */
.btn        { display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px;
              border: none; border-radius: var(--r-sm); font-size: 12px; font-weight: 700;
              cursor: pointer; transition: all var(--t) var(--ease); font-family: var(--ff-body);
              text-decoration: none; letter-spacing: .3px; }
.btn-ink    { background: var(--ink); color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,.15); }
.btn-ink:hover   { background: var(--ink-2); transform: translateY(-1px); color: #fff; }
.btn-ghost  { background: var(--white); color: var(--ink-3); border: 1.5px solid var(--smoke); }
.btn-ghost:hover { border-color: #C0B8AA; background: var(--bg); color: var(--ink); }
.btn-green  { background: var(--green); color: #fff; }
.btn-green:hover { background: #14532D; transform: translateY(-1px); color: #fff; }
.btn-red    { background: var(--red-bg); color: var(--red); border: 1.5px solid #FCA5A5; }
.btn-red:hover { background: #fee2e2; }

/* ═══ ORDER BUTTON ═══ */
.order-cta  { display: flex; flex-direction: column; gap: 8px; margin-top: 14px; }
.btn-order  { display: flex; align-items: center; justify-content: center; gap: 10px; padding: 16px;
              border: none; background: var(--ink); color: #fff; border-radius: var(--r-md);
              font-size: 15px; font-weight: 800; cursor: pointer; transition: all var(--t) var(--ease);
              box-shadow: 0 4px 20px rgba(0,0,0,.2); font-family: var(--ff-body); letter-spacing: .3px; }
.btn-order:hover:not(:disabled) { background: var(--ink-2); transform: translateY(-2px); box-shadow: 0 8px 28px rgba(0,0,0,.25); }
.btn-order:disabled { opacity: .3; cursor: not-allowed; transform: none !important; box-shadow: none; }
.order-hint { font-size: 11px; color: var(--muted); text-align: center; display: flex; align-items: center; justify-content: center; gap: 5px; line-height: 1.5; }

/* ═══ GUIDE STEPS ═══ */
.guide-box  { background: var(--white); border: 1px solid var(--smoke); border-radius: var(--r-lg);
              padding: 18px 20px; margin-bottom: 20px; box-shadow: var(--shadow); }
.guide-ttl  { font-size: 10px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase;
              color: var(--ink); margin-bottom: 14px; display: flex; align-items: center; gap: 7px; }
.guide-ttl span { color: var(--gold); }
.guide-steps{ display: grid; grid-template-columns: repeat(5,1fr); gap: 8px; }
.gs         { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 5px; }
.gs-ico-wrap{ position: relative; }
.gs-ico     { width: 38px; height: 38px; border-radius: 50%; background: var(--bg);
              border: 1.5px solid var(--smoke); display: flex; align-items: center; justify-content: center;
              font-size: 18px; }
.gs-n       { position: absolute; top: -4px; right: -4px; width: 16px; height: 16px;
              border-radius: 50%; background: var(--gold); color: #fff;
              font-size: 8px; font-weight: 800; display: flex; align-items: center; justify-content: center; }
.gs-lbl     { font-size: 9px; font-weight: 700; color: var(--ink-2); line-height: 1.4; }
.gs-sub     { font-size: 9px; color: var(--muted); line-height: 1.3; }

/* ═══ SUMMARY SIDEBAR ═══ */
.sum-card   { background: var(--white); border: 1px solid var(--smoke); border-radius: var(--r-lg);
              overflow: hidden; position: sticky; top: 72px; box-shadow: var(--shadow-lg); }
.sum-head   { padding: 16px 20px; background: var(--ink); }
.sum-head-t { font-family: var(--ff-disp); font-size: 18px; font-weight: 300; color: rgba(255,255,255,.9);
              font-style: italic; }
.sum-head-s { font-size: 10px; color: rgba(255,255,255,.4); letter-spacing: 1px; text-transform: uppercase; margin-top: 2px; }
.sum-body   { padding: 16px 20px; }
.sum-item   { display: flex; justify-content: space-between; align-items: flex-start;
              padding: 10px 0; border-bottom: 1px solid var(--smoke); }
.sum-item:last-of-type { border-bottom: none; }
.si-name    { font-weight: 700; color: var(--ink); margin-bottom: 3px; font-size: 13px; }
.si-meta    { font-size: 11px; color: var(--muted); line-height: 1.5; }
.si-disc    { font-size: 10px; text-decoration: line-through; color: var(--muted); }
.si-price   { font-family: var(--ff-disp); font-weight: 700; font-size: 14px; color: var(--ink); flex-shrink: 0; margin-left: 12px; }
.sum-divider{ height: 1px; background: var(--smoke); margin: 4px 0 14px; }
.sum-row    { display: flex; justify-content: space-between; align-items: center; font-size: 12px;
              color: var(--ink-3); margin-bottom: 8px; }
.sum-grand  { display: flex; justify-content: space-between; align-items: center;
              border-top: 1.5px solid var(--smoke); padding-top: 12px; margin-top: 10px; }
.sum-grand-lbl { font-size: 11px; font-weight: 700; color: var(--ink); text-transform: uppercase; letter-spacing: .5px; }
.sum-grand-val { font-family: var(--ff-disp); font-size: 1.3rem; font-weight: 700; color: var(--ink); }
.sum-sec    { display: flex; align-items: center; justify-content: center; gap: 6px; font-size: 10px; color: var(--muted); margin-top: 14px; }

/* ═══ MODAL BLOKIR ALAMAT ═══ */
.modal-block { display: none; position: fixed; inset: 0; background: rgba(18,14,9,.85);
               backdrop-filter: blur(10px); z-index: 9900;
               align-items: center; justify-content: center; padding: 20px; }
.modal-block.show { display: flex; }

/* ═══ MODAL UMUM ═══ */
.modal-bd   { display: none; position: fixed; inset: 0; background: rgba(18,14,9,.72);
              backdrop-filter: blur(6px); z-index: 9980;
              align-items: center; justify-content: center; padding: 20px; }
.modal-bd.show { display: flex; }
.modal-box  { background: var(--white); border-radius: var(--r-xl); max-width: 420px; width: 100%;
              box-shadow: 0 40px 80px rgba(0,0,0,.3); overflow: hidden;
              animation: mUp .3s cubic-bezier(.34,1.56,.64,1); }
@keyframes mUp { from{opacity:0;transform:translateY(20px) scale(.95)} to{opacity:1;transform:none} }
.modal-strip{ height: 4px; }
.modal-body { padding: 28px 24px 22px; text-align: center; }
.modal-ico  { font-size: 44px; display: block; margin-bottom: 12px; }
.modal-title{ font-family: var(--ff-disp); font-size: 22px; font-weight: 600; color: var(--ink);
              margin-bottom: 8px; font-style: italic; }
.modal-msg  { font-size: 13px; color: var(--ink-3); line-height: 1.75; margin-bottom: 22px; }
.modal-btns { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
.modal-foot { padding: 0 24px 24px; display: flex; gap: 10px; }

/* ═══ MODAL REVIEW ORDER ═══ */
#modalReview { display: none; position: fixed; inset: 0; z-index: 9990;
               background: rgba(18,14,9,.78); backdrop-filter: blur(8px);
               align-items: flex-start; justify-content: center; padding: 16px; overflow-y: auto; }
#modalReview.show { display: flex; }
.rv-box     { background: var(--white); border-radius: var(--r-xl); width: 100%; max-width: 560px;
              margin: auto; box-shadow: 0 40px 100px rgba(0,0,0,.35);
              animation: mUp .35s cubic-bezier(.34,1.56,.64,1); overflow: hidden; }
.rv-head    { background: var(--ink); padding: 22px 26px 20px; }
.rv-head-t  { font-family: var(--ff-disp); font-size: 24px; font-weight: 300; color: rgba(255,255,255,.9); margin-bottom: 4px; font-style: italic; }
.rv-head-s  { font-size: 11px; color: rgba(255,255,255,.4); letter-spacing: .5px; }
.rv-body    { padding: 20px 24px; }
.rv-sec     { margin-bottom: 20px; }
.rv-sec-lbl { font-size: 10px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase;
              color: var(--muted); margin-bottom: 10px; display: flex; align-items: center; gap: 6px; }
.rv-sec-lbl i { color: var(--gold); font-size: 12px; }
.rv-row     { display: flex; justify-content: space-between; align-items: flex-start;
              padding: 8px 0; border-bottom: 1px solid var(--smoke); font-size: 13px; }
.rv-row:last-child { border-bottom: none; }
.rv-key     { color: var(--ink-3); flex-shrink: 0; margin-right: 12px; }
.rv-val     { color: var(--ink); font-weight: 600; text-align: right; line-height: 1.5; }
.rv-val.gold{ color: var(--gold-dk); }
.rv-item    { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--smoke); }
.rv-item:last-child { border-bottom: none; }
.rv-item-qty{ width: 28px; height: 28px; border-radius: 8px; background: var(--bg);
              border: 1.5px solid var(--smoke); display: flex; align-items: center; justify-content: center;
              font-size: 12px; font-weight: 800; color: var(--ink-2); flex-shrink: 0; }
.rv-item-name { flex: 1; font-size: 13px; font-weight: 700; color: var(--ink); line-height: 1.4; }
.rv-item-meta { font-size: 11px; color: var(--muted); margin-top: 2px; }
.rv-item-price { font-family: var(--ff-disp); font-size: 14px; font-weight: 700; color: var(--ink); flex-shrink: 0; margin-left: 8px; }
.rv-total   { background: var(--bg); border: 1.5px solid var(--smoke); border-radius: var(--r-md); padding: 14px 16px; margin-top: 6px; }
.rv-t-row   { display: flex; justify-content: space-between; font-size: 12px; color: var(--ink-3); margin-bottom: 8px; }
.rv-t-row:last-child { margin-bottom: 0; }
.rv-t-grand { display: flex; justify-content: space-between; align-items: center;
              border-top: 1.5px solid var(--smoke); padding-top: 12px; margin-top: 10px; }
.rv-t-g-lbl { font-size: 12px; font-weight: 700; color: var(--ink); text-transform: uppercase; letter-spacing: .5px; }
.rv-t-g-val { font-family: var(--ff-disp); font-size: 1.25rem; font-weight: 700; color: var(--ink); }
.rv-checks  { background: var(--bg); border: 1.5px solid var(--smoke); border-radius: var(--r-md);
              padding: 14px 16px; margin-bottom: 18px; }
.rv-check-ttl { font-size: 10px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;
                color: var(--ink-2); margin-bottom: 12px; display: flex; align-items: center; gap: 6px; }
.rv-chk     { display: flex; align-items: flex-start; gap: 10px; padding: 8px 0; border-bottom: 1px solid var(--smoke); }
.rv-chk:last-child { border-bottom: none; }
.rv-chk input[type=checkbox] { width: 17px; height: 17px; accent-color: var(--ink); cursor: pointer; flex-shrink: 0; margin-top: 1px; }
.rv-chk-lbl { font-size: 12px; color: var(--ink-2); cursor: pointer; line-height: 1.5; }
.rv-chk-lbl strong { color: var(--ink); }
.rv-foot    { padding: 0 24px 24px; display: flex; gap: 10px; }
.rv-progress { height: 4px; background: var(--smoke); border-radius: 2px; margin-bottom: 14px; overflow: hidden; }
.rv-progress-fill { height: 100%; background: var(--gold); border-radius: 2px; width: 0%; transition: width .4s var(--ease); }
.btn-confirm { flex: 1; padding: 15px; border: none; border-radius: var(--r-md);
               background: var(--ink); color: #fff; font-size: 14px; font-weight: 800;
               cursor: pointer; font-family: var(--ff-body); transition: all var(--t) var(--ease);
               display: flex; align-items: center; justify-content: center; gap: 8px;
               box-shadow: 0 4px 20px rgba(0,0,0,.2); letter-spacing: .3px; }
.btn-confirm:hover:not(:disabled) { background: var(--ink-2); transform: translateY(-1px); }
.btn-confirm:disabled { opacity: .4; cursor: not-allowed; transform: none; }

/* ═══ TOAST ═══ */
.toast-el   { position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%) translateY(16px);
              background: var(--ink); color: #fff; padding: 11px 22px; border-radius: 50px;
              font-size: 12px; font-weight: 700; box-shadow: 0 8px 24px rgba(0,0,0,.25);
              z-index: 9800; opacity: 0; transition: all .35s var(--ease);
              display: flex; align-items: center; gap: 8px; white-space: nowrap;
              pointer-events: none; }
.toast-el.show { opacity: 1; transform: translateX(-50%) translateY(0); }
.toast-el.ok   { background: var(--green); }
.toast-el.warn { background: var(--red); }

/* ═══ MISC ═══ */
.info-strip { display: flex; align-items: flex-start; gap: 7px; padding: 9px 12px;
              background: var(--bg); border: 1px solid var(--smoke); border-radius: var(--r-sm);
              font-size: 11px; color: var(--muted); line-height: 1.6; margin-top: 10px; }
.info-strip i { color: var(--gold); flex-shrink: 0; margin-top: 1px; }
.map-hint-box { display: flex; align-items: flex-start; gap: 10px;
                background: var(--gold-pale); border: 1px solid rgba(184,150,62,.3);
                border-radius: var(--r-md); padding: 12px 14px; font-size: 12px; color: var(--gold-dk);
                margin-bottom: 14px; line-height: 1.6; }

/* RESPONSIVE */
@media (max-width: 860px) {
    .ck-grid { grid-template-columns: 1fr; }
    .sum-card { position: static; }
    #delivery-map { height: 220px; }
}
@media (max-width: 600px) {
    .guide-steps { grid-template-columns: repeat(3,1fr); }
    .step-lbl { display: none; }
    .step-connector { max-width: 40px; min-width: 20px; }
    .input-row { grid-template-columns: 1fr; }
    .rv-box { border-radius: var(--r-lg); }
}
@keyframes spin { to { transform: rotate(360deg); } }
@keyframes fadeUp { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:none} }
.pop { animation: fadeUp .3s ease forwards; }
</style>

<?php
$db             = \Config\Database::connect();
$profilCustomer = $db->table('customers')
                     ->where('id', session()->get('customer_id'))
                     ->get()->getRow();
$hasProfilLokasi = !empty($profilCustomer->lat) && !empty($profilCustomer->lng);

$noHpProfil = ltrim(preg_replace('/\D/', '', $profilCustomer->no_hp ?? ''), '0');
if (str_starts_with($noHpProfil, '62')) {
    $noHpProfil = substr($noHpProfil, 2);
}

$subtotal     = 0;
$subtotalAsli = 0;
foreach ($cart as $item) {
    $subtotal     += $item['harga'] * $item['qty'];
    $subtotalAsli += ($item['harga_asli'] ?? $item['harga']) * $item['qty'];
}
$totalDiskon = max(0, $subtotalAsli - $subtotal);
$jumlahItem  = array_sum(array_column($cart, 'qty'));
?>

<div class="toast-el" id="toastEl"></div>

<!-- MODAL BLOKIR ALAMAT -->
<?php if (!$hasProfilLokasi): ?>
<div id="modalAlamatWajib" class="modal-block show">
    <div class="modal-box">
        <div class="modal-strip" style="background:linear-gradient(90deg,#F59E0B,#EF4444)"></div>
        <div class="modal-body">
            <span class="modal-ico">📍</span>
            <div class="modal-title">Alamat Belum Diisi</div>
            <div class="modal-msg">
                Sebelum checkout, isi dulu <strong>titik pengiriman</strong> di halaman Profil.<br>
                Ongkir dihitung otomatis dari jarak toko ke rumahmu.
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:20px;text-align:left">
                <?php foreach ([['1','Buka Profil','Klik tombol bawah'],['2','Tandai Peta','Klik lokasi rumah'],['3','Kembali & Pesan','Ongkir otomatis']] as $s): ?>
                <div style="background:var(--bg);border:1px solid var(--smoke);border-radius:var(--r-md);padding:12px 10px">
                    <div style="width:22px;height:22px;border-radius:50%;background:var(--ink);color:#fff;font-size:10px;font-weight:800;display:flex;align-items:center;justify-content:center;margin-bottom:7px"><?= $s[0] ?></div>
                    <div style="font-size:12px;font-weight:700;color:var(--ink);margin-bottom:3px"><?= $s[1] ?></div>
                    <div style="font-size:10px;color:var(--muted);line-height:1.4"><?= $s[2] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="modal-foot">
            <button onclick="document.getElementById('modalAlamatWajib').classList.remove('show');document.body.style.overflow=''"
                    class="btn btn-ghost" style="flex:1">Lihat dulu</button>
            <a href="/shop/profil" class="btn btn-ink" style="flex:2;justify-content:center">
                <i class="bi bi-person-circle"></i> Lengkapi Alamat di Profil
            </a>
        </div>
    </div>
</div>
<script>document.body.style.overflow='hidden';</script>
<?php endif; ?>

<!-- MODAL UMUM -->
<div class="modal-bd" id="coModal" onclick="if(event.target===this)closeModal()">
    <div class="modal-box">
        <div class="modal-strip" id="mStrip" style="background:var(--gold)"></div>
        <div class="modal-body">
            <span class="modal-ico"  id="mIco">⚠️</span>
            <div class="modal-title" id="mTitle">Perhatian</div>
            <div class="modal-msg"   id="mMsg"></div>
            <div class="modal-btns"  id="mBtns"></div>
        </div>
    </div>
</div>

<!-- MODAL REVIEW ORDER -->
<div id="modalReview" onclick="if(event.target===this)closeReview()">
    <div class="rv-box">
        <div class="rv-head">
            <div class="rv-head-t">Cek Pesananmu</div>
            <div class="rv-head-s">Pastikan semua data benar sebelum konfirmasi</div>
        </div>
        <div class="rv-body">
            <div class="rv-progress"><div class="rv-progress-fill" id="rvProgress"></div></div>

            <!-- PRODUK -->
            <div class="rv-sec">
                <div class="rv-sec-lbl"><i class="bi bi-bag"></i> Produk yang Dipesan (<?= $jumlahItem ?> item)</div>
                <?php foreach ($cart as $item): $sub = $item['harga'] * $item['qty']; ?>
                <div class="rv-item">
                    <div class="rv-item-qty"><?= $item['qty'] ?>×</div>
                    <div style="flex:1">
                        <div class="rv-item-name"><?= esc($item['nama_produk']) ?></div>
                        <div class="rv-item-meta">
                            Rp <?= number_format($item['harga'], 0, ',', '.') ?>/pcs
                            <?php if (!empty($item['discount_active']) && ($item['harga_asli'] ?? 0) > $item['harga']): ?>
                            <span style="text-decoration:line-through;margin-left:4px">Rp <?= number_format($item['harga_asli'], 0, ',', '.') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="rv-item-price">Rp <?= number_format($sub, 0, ',', '.') ?></div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- DATA PEMESAN -->
            <div class="rv-sec">
                <div class="rv-sec-lbl"><i class="bi bi-person"></i> Data Pemesan</div>
                <div class="rv-row"><span class="rv-key">Nama</span><span class="rv-val" id="rv-nama">—</span></div>
                <div class="rv-row"><span class="rv-key">WhatsApp</span><span class="rv-val" id="rv-wa">—</span></div>
            </div>

            <!-- PENGIRIMAN -->
            <div class="rv-sec">
                <div class="rv-sec-lbl"><i class="bi bi-pin-map"></i> Pengiriman</div>
                <div class="rv-row"><span class="rv-key">Alamat</span><span class="rv-val" id="rv-alamat">—</span></div>
                <div class="rv-row"><span class="rv-key">Kota</span><span class="rv-val" id="rv-kota">—</span></div>
                <div class="rv-row"><span class="rv-key">Jarak Rute</span><span class="rv-val" id="rv-jarak">—</span></div>
                <div class="rv-row"><span class="rv-key">Ongkir</span><span class="rv-val gold" id="rv-ongkir">—</span></div>
            </div>

            <!-- PEMBAYARAN -->
            <div class="rv-sec">
                <div class="rv-sec-lbl"><i class="bi bi-credit-card"></i> Pembayaran</div>
                <div class="rv-row"><span class="rv-key">Metode</span><span class="rv-val" id="rv-bayar">—</span></div>
            </div>

            <!-- TOTAL -->
            <div class="rv-total">
                <div class="rv-t-row"><span>Subtotal</span><span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span></div>
                <?php if ($totalDiskon > 0): ?>
                <div class="rv-t-row"><span>Diskon produk</span><span style="color:var(--red)">−Rp <?= number_format($totalDiskon, 0, ',', '.') ?></span></div>
                <?php endif; ?>
                <div class="rv-t-row"><span>Ongkir</span><span id="rv-ong-t">—</span></div>
                <div id="rv-disc-ong-row" style="display:none" class="rv-t-row">
                    <span id="rv-disc-ong-lbl" style="color:var(--green)"></span>
                    <span id="rv-disc-ong-val" style="color:var(--green);font-weight:700"></span>
                </div>
                <div class="rv-t-grand">
                    <span class="rv-t-g-lbl">Total Bayar</span>
                    <span class="rv-t-g-val" id="rv-grand">—</span>
                </div>
            </div>

            <!-- CHECKLIST -->
            <div class="rv-checks" style="margin-top:16px">
                <div class="rv-check-ttl">✅ Konfirmasi Sebelum Order</div>
                <div class="rv-chk">
                    <input type="checkbox" id="chk1" onchange="updateChecks()">
                    <label class="rv-chk-lbl" for="chk1"><strong>Barang sudah benar</strong> — nama produk, jumlah, dan harga sesuai</label>
                </div>
                <div class="rv-chk">
                    <input type="checkbox" id="chk2" onchange="updateChecks()">
                    <label class="rv-chk-lbl" for="chk2"><strong>Alamat pengiriman benar</strong> — titik peta dan teks alamat sudah sesuai</label>
                </div>
                <div class="rv-chk">
                    <input type="checkbox" id="chk3" onchange="updateChecks()">
                    <label class="rv-chk-lbl" for="chk3"><strong>Nomor WhatsApp aktif</strong> — notifikasi pesanan akan dikirim ke nomor tersebut</label>
                </div>
                <div class="rv-chk">
                    <input type="checkbox" id="chk4" onchange="updateChecks()">
                    <label class="rv-chk-lbl" for="chk4"><strong>Metode pembayaran dipilih</strong> — saya siap melakukan pembayaran</label>
                </div>
            </div>
        </div>
        <div class="rv-foot">
            <button class="btn btn-ghost" onclick="closeReview()" style="padding:15px 18px">
                <i class="bi bi-pencil"></i> Edit Dulu
            </button>
            <button id="btnKonfirmasi" class="btn-confirm" disabled onclick="submitOrder()">
                <i class="bi bi-bag-check-fill"></i> Konfirmasi Pesanan!
            </button>
        </div>
    </div>
</div>

<!-- KONTEN UTAMA -->
<div class="container px-3">
<div class="ck-wrap">

    <!-- ═══ STEP BAR UNIFIED ═══ -->
    <div class="step-bar">
        <div class="step-item done">
            <div class="step-dot"><i class="bi bi-check-lg" style="font-size:11px"></i></div>
            <div class="step-lbl">Keranjang</div>
        </div>
        <div class="step-connector done"></div>
        <div class="step-item active">
            <div class="step-dot">2</div>
            <div class="step-lbl">Checkout</div>
        </div>
        <div class="step-connector"></div>
        <div class="step-item">
            <div class="step-dot">3</div>
            <div class="step-lbl">Bayar</div>
        </div>
        <div class="step-connector"></div>
        <div class="step-item">
            <div class="step-dot">4</div>
            <div class="step-lbl">Selesai</div>
        </div>
    </div>

    <!-- PANDUAN -->
    <div class="guide-box">
        <div class="guide-ttl"><span>⚡</span> Cara Checkout — Ikuti 5 Langkah Ini</div>
        <div class="guide-steps">
            <?php foreach ([
                ['✏️','Isi Nama & WA',  'Pastikan nomor aktif'],
                ['🗺️','Klik Titik Peta','Tandai lokasi rumah'],
                ['🚚','Cek Ongkir',     'Dihitung otomatis'],
                ['💳','Pilih Bayar',    'BCA atau DANA'],
                ['🛍️','Klik Pesan',     'Cek ulang di popup'],
            ] as $n => $g): ?>
            <div class="gs">
                <div class="gs-ico-wrap">
                    <div class="gs-ico"><?= $g[0] ?></div>
                    <div class="gs-n"><?= $n + 1 ?></div>
                </div>
                <div class="gs-lbl"><?= $g[1] ?></div>
                <div class="gs-sub"><?= $g[2] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- BANNER PROFIL -->
    <?php if ($hasProfilLokasi): ?>
    <div class="profil-bar">
        <div class="pb-ico">📍</div>
        <div class="pb-text">
            <div class="pb-title">Alamat profil ditemukan — sudah disiapkan otomatis!</div>
            <div class="pb-desc">
                <strong><?= esc($profilCustomer->alamat ?? '-') ?></strong><?php if (!empty($profilCustomer->kota)): ?>, <?= esc($profilCustomer->kota) ?><?php endif; ?><br>
                <span style="font-size:10px">✓ Ongkir dihitung otomatis · Klik peta untuk pilih alamat lain</span>
            </div>
        </div>
        <a href="/shop/profil" class="pb-edit-btn"><i class="bi bi-pencil-square" style="font-size:11px"></i> Edit</a>
    </div>
    <?php endif; ?>

    <div class="ck-grid">
        <!-- ══ KIRI: FORM ══ -->
        <div>
            <form action="/shop/order" method="post" id="checkoutForm">
                <?= csrf_field() ?>
                <input type="hidden" name="delivery_lat"   id="input_lat"    value="">
                <input type="hidden" name="delivery_lng"   id="input_lng"    value="">
                <input type="hidden" name="delivery_jarak" id="input_jarak"  value="">
                <input type="hidden" name="ongkir"         id="input_ongkir" value="">

                <!-- 1. DATA PEMESAN -->
                <div class="card">
                    <div class="sec-head">
                        <div class="sec-num">1</div>
                        <div class="sec-title">Data Pemesan</div>
                    </div>
                    <div class="f-group">
                        <label class="f-label">Nama Lengkap</label>
                        <input type="text" name="nama" id="fieldNama" class="f-input" required
                               placeholder="Masukkan nama lengkap"
                               value="<?= esc($profilCustomer->nama ?? '') ?>">
                    </div>
                    <div class="f-group">
                        <label class="f-label">Nomor HP / WhatsApp</label>
                        <div class="input-pre-wrap">
                            <span class="input-pre">+62</span>
                            <input type="text" name="hp" id="fieldHp" class="f-input" required
                                   placeholder="81234567890" value="<?= esc($noHpProfil) ?>">
                        </div>
                        <div class="f-hint">
                            <i class="bi bi-whatsapp" style="color:#25D366"></i>
                            Notifikasi pesanan dikirim via WhatsApp ke nomor ini
                        </div>
                    </div>
                </div>

                <!-- 2. PETA -->
                <div class="card">
                    <div class="sec-head">
                        <div class="sec-num">2</div>
                        <div class="sec-title">Titik Pengiriman</div>
                        <span class="sec-badge">
                            <span class="badge badge-pend" id="badgePeta">
                                <i class="bi bi-exclamation-circle" style="font-size:10px"></i> Perlu dikonfirmasi
                            </span>
                        </span>
                    </div>

                    <?php if (!$hasProfilLokasi): ?>
                    <div class="map-hint-box" id="mapHintDefault">
                        <i class="bi bi-cursor-fill" style="flex-shrink:0;margin-top:1px"></i>
                        <span>Klik peta atau gunakan <b>"Lokasi Saya"</b> untuk menentukan titik pengiriman.</span>
                    </div>
                    <?php endif; ?>

                    <div class="map-ship-info">
                        <div class="msi-icon">🚚</div>
                        <div class="msi-body">
                            <div class="msi-title">Ekspedisi Pribadi K-ZOR Interior</div>
                            <div class="msi-desc">Ongkos kirim = <strong style="color:var(--gold-lt)">Rp 7.000 × jarak (km)</strong></div>
                        </div>
                        <div class="msi-rate">
                            <div class="msi-rl">Tarif</div>
                            <div class="msi-rv">Rp 7K/km</div>
                        </div>
                    </div>

                    <div class="map-toolbar">
                        <?php if ($hasProfilLokasi): ?>
                        <button type="button" id="btnBackProfil" class="btn btn-green" onclick="kembaliProfil()" style="display:none">
                            <i class="bi bi-person-check-fill"></i> Alamat Profil
                        </button>
                        <?php endif; ?>
                        <button type="button" class="btn btn-ink" id="btnMyLoc" onclick="lokasiSaya()">
                            <i class="bi bi-geo-fill" style="font-size:12px"></i> Lokasi Saya
                        </button>
                        <button type="button" class="btn btn-red" id="btnReset" onclick="resetPin()" style="display:none">
                            <i class="bi bi-x-circle" style="font-size:12px"></i> Reset
                        </button>
                    </div>

                    <div class="map-wrap">
                        <div id="delivery-map"></div>
                        <div id="mapOverlay" class="map-overlay">
                            <div class="map-spin"></div>
                            <div class="map-ov-txt" id="mapOvTxt">Menghitung rute…</div>
                            <div class="map-ov-sub" id="mapOvSub">Mohon tunggu</div>
                        </div>
                    </div>

                    <div class="addr-detect" id="detectedAddr">
                        <i class="bi bi-geo-alt-fill" style="color:var(--gold);flex-shrink:0;margin-top:2px"></i>
                        <div>
                            <div class="ad-lbl">Alamat Terdeteksi dari Peta</div>
                            <div class="ad-txt" id="detectedAddrTxt">—</div>
                            <div style="font-size:10px;color:var(--muted);margin-top:3px">Bisa diedit manual di bawah jika perlu.</div>
                        </div>
                    </div>

                    <div class="ongkir-boxes" id="ongkirBoxes">
                        <div class="ong-box">
                            <div class="ong-lbl">Jarak Rute</div>
                            <div class="ong-val" id="disp_jarak">—</div>
                        </div>
                        <div class="ong-box">
                            <div class="ong-lbl">Tarif/km</div>
                            <div class="ong-val">Rp 7.000</div>
                            <div class="ong-disc" id="disp_disc_pct"></div>
                        </div>
                        <div class="ong-box">
                            <div class="ong-lbl">Ongkir</div>
                            <div class="ong-val gold" id="disp_ongkir">—</div>
                        </div>
                    </div>

                    <div class="info-strip">
                        <i class="bi bi-info-circle"></i>
                        <span>Ongkir dihitung berdasarkan <strong>rute jalan</strong> · Armada ekspedisi pribadi K-ZOR Interior</span>
                    </div>

                    <div class="promo-strip promo-ok-s" id="promoOk">
                        <i class="bi bi-check-circle-fill"></i>
                        <span id="promoOkTxt"></span>
                    </div>
                    <div class="promo-strip promo-hint-s" id="promoHint">
                        <i class="bi bi-lightbulb"></i>
                        <span id="promoHintTxt"></span>
                    </div>

                    <div class="map-status" id="mapStatus">
                        <i class="bi bi-info-circle"></i>
                        <span id="mapStatusTxt"><?= $hasProfilLokasi ? 'Menghitung ongkir dari titik profil…' : 'Belum memilih titik — klik peta atau gunakan "Lokasi Saya"' ?></span>
                    </div>
                </div>

                <!-- 3. ALAMAT -->
                <div class="card">
                    <div class="sec-head">
                        <div class="sec-num">3</div>
                        <div class="sec-title">
                            Alamat Pengiriman
                            <span class="auto-badge" id="addrAutoBadge"><i class="bi bi-magic" style="font-size:9px"></i> Terisi dari peta</span>
                        </div>
                    </div>
                    <div class="f-group">
                        <label class="f-label">Alamat Lengkap</label>
                        <textarea name="alamat" id="fieldAlamat" class="f-input" rows="2"
                                  placeholder="Cth: Jl. Melati No. 12, RT 03/RW 05, Kel. Bendan" required><?= esc($profilCustomer->alamat ?? '') ?></textarea>
                        <div class="f-hint">
                            <i class="bi bi-lightbulb" style="color:var(--gold)"></i>
                            Sertakan nomor rumah, RT/RW, dan patokan untuk pengiriman akurat
                        </div>
                    </div>
                    <div class="input-row">
                        <div class="f-group" style="margin-bottom:0">
                            <label class="f-label">Kota</label>
                            <input type="text" name="kota" id="fieldKota" class="f-input" placeholder="Pekalongan" required value="<?= esc($profilCustomer->kota ?? '') ?>">
                        </div>
                        <div class="f-group" style="margin-bottom:0">
                            <label class="f-label">Kode Pos</label>
                            <input type="text" name="kodepos" id="fieldKodepos" class="f-input" placeholder="51111" value="<?= esc($profilCustomer->kodepos ?? '') ?>">
                        </div>
                    </div>
                </div>

                <!-- 4. PEMBAYARAN -->
                <div class="card">
                    <div class="sec-head">
                        <div class="sec-num">4</div>
                        <div class="sec-title">Metode Pembayaran</div>
                    </div>
                    <div class="pay-opts">
                        <label class="pay-opt" onclick="selectPay(this)">
                            <input type="radio" name="pembayaran" value="transfer" required>
                            <div>
                                <div class="pay-name">🏦 Transfer Bank BCA</div>
                                <div class="pay-desc">Transfer ke rekening BCA — konfirmasi via WhatsApp ke admin kami</div>
                            </div>
                        </label>
                        <label class="pay-opt" onclick="selectPay(this)">
                            <input type="radio" name="pembayaran" value="ewallet">
                            <div>
                                <div class="pay-name">📱 E-Wallet DANA</div>
                                <div class="pay-desc">Pembayaran digital via DANA — cepat dan mudah</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- CTA -->
                <div class="order-cta">
                    <button type="button" class="btn-order" id="btnOrder" disabled onclick="bukaReview()">
                        <i class="bi bi-bag-check-fill"></i> Periksa & Konfirmasi Pesanan
                    </button>
                    <p class="order-hint" id="orderHint">
                        <?= $hasProfilLokasi ? '⏳ Menghitung ongkir, harap tunggu…' : '📍 Pilih titik pengiriman di peta untuk melanjutkan' ?>
                    </p>
                </div>
            </form>
        </div>

        <!-- ══ KANAN: SUMMARY ══ -->
        <div>
            <div class="sum-card">
                <div class="sum-head">
                    <div class="sum-head-t">Ringkasan Pesanan</div>
                    <div class="sum-head-s"><?= $jumlahItem ?> item · K-ZOR Interior</div>
                </div>
                <div class="sum-body">
                    <?php foreach ($cart as $item): $sub = $item['harga'] * $item['qty']; ?>
                    <div class="sum-item">
                        <div style="flex:1">
                            <div class="si-name"><?= esc($item['nama_produk']) ?></div>
                            <div class="si-meta"><?= $item['qty'] ?> × Rp <?= number_format($item['harga'], 0, ',', '.') ?></div>
                            <?php if (!empty($item['discount_active']) && ($item['harga_asli'] ?? 0) > $item['harga']): ?>
                            <div class="si-disc">Normal: Rp <?= number_format($item['harga_asli'], 0, ',', '.') ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="si-price">Rp <?= number_format($sub, 0, ',', '.') ?></div>
                    </div>
                    <?php endforeach; ?>
                    <div class="sum-divider"></div>
                    <div class="sum-row"><span>Subtotal</span><span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span></div>
                    <?php if ($totalDiskon > 0): ?>
                    <div class="sum-row"><span>Diskon Produk</span><span style="color:var(--red)">−Rp <?= number_format($totalDiskon, 0, ',', '.') ?></span></div>
                    <?php endif; ?>
                    <div class="sum-row">
                        <span>Ongkos Kirim</span>
                        <span id="sumOngkir" style="color:var(--muted)">Pilih titik peta</span>
                    </div>
                    <div id="sumDiscOng" style="display:none" class="sum-row">
                        <span class="sdl" style="color:var(--green);font-size:11px"></span>
                        <span class="sdv" style="color:var(--green);font-weight:700"></span>
                    </div>
                    <div class="sum-grand">
                        <span class="sum-grand-lbl">Total Bayar</span>
                        <span class="sum-grand-val" id="sumTotal">—</span>
                    </div>
                    <div class="map-ship-info" style="margin-top:16px">
                        <div class="msi-icon">🚚</div>
                        <div class="msi-body">
                            <div class="msi-title">Ekspedisi K-ZOR</div>
                            <div class="msi-desc">Armada pribadi · Rp 7.000/km</div>
                        </div>
                    </div>
                    <div class="sum-sec"><i class="bi bi-shield-check"></i> Transaksi aman & terpercaya</div>
                    <div style="text-align:center;margin-top:12px">
                        <a href="/shop/cart" class="btn btn-ghost" style="font-size:11px">
                            <i class="bi bi-arrow-left" style="font-size:10px"></i> Kembali ke Keranjang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
/* ═══ TOAST & MODAL ═══ */
var _toastTmr;
function showToast(msg,type){
    var el=document.getElementById('toastEl');
    el.className='toast-el '+(type||'');
    el.innerHTML=(type==='ok'?'✓ ':type==='warn'?'⚠ ':'ℹ ')+msg;
    el.classList.add('show');
    clearTimeout(_toastTmr);
    _toastTmr=setTimeout(function(){el.classList.remove('show');},3000);
}
function showModal(opts){
    var o=Object.assign({ico:'⚠️',title:'Perhatian',msg:'',strip:'var(--gold)',btns:[{lbl:'OK',cls:'btn-ink',action:null}]},opts);
    document.getElementById('mIco').textContent=o.ico;
    document.getElementById('mTitle').textContent=o.title;
    document.getElementById('mMsg').innerHTML=o.msg;
    document.getElementById('mStrip').style.background=o.strip;
    var w=document.getElementById('mBtns'); w.innerHTML='';
    o.btns.forEach(function(b){
        var el=document.createElement('button');
        el.className='btn '+(b.cls||'btn-ink');
        el.textContent=b.lbl;
        el.onclick=function(){closeModal();if(b.action)b.action();};
        w.appendChild(el);
    });
    document.getElementById('coModal').classList.add('show');
    document.body.style.overflow='hidden';
}
function closeModal(){document.getElementById('coModal').classList.remove('show');document.body.style.overflow='';}
document.addEventListener('keydown',function(e){if(e.key==='Escape'){closeModal();closeReview();}});

function selectPay(el){
    document.querySelectorAll('.pay-opt').forEach(function(e){e.classList.remove('selected');});
    el.classList.add('selected');
}

/* ═══ KONFIGURASI PETA ═══ */
var TOKO_LAT=-6.8941799, TOKO_LNG=109.6169542;
var RATE_PER_KM=7000;
var SUBTOTAL=<?= (int)$subtotal ?>;
var PROFIL_LAT=<?= $hasProfilLokasi ? (float)$profilCustomer->lat : 'null' ?>;
var PROFIL_LNG=<?= $hasProfilLokasi ? (float)$profilCustomer->lng : 'null' ?>;
var PROFIL_ALAMAT=<?= json_encode($profilCustomer->alamat ?? '') ?>;
var PROFIL_KOTA=<?= json_encode($profilCustomer->kota ?? '') ?>;
var PROFIL_KODEPOS=<?= json_encode($profilCustomer->kodepos ?? '') ?>;

var markerUser=null,garisPeta=null;
var _osrmCtrl=null,_geoCtrl=null,_geoTmr=null;
var pakaiProfil=false;
var _ongkirData=null;

var peta=L.map('delivery-map').setView(
    PROFIL_LAT?[PROFIL_LAT,PROFIL_LNG]:[TOKO_LAT,TOKO_LNG],
    PROFIL_LAT?16:14
);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap',maxZoom:19}).addTo(peta);

function buatIcon(emoji,warna){
    return L.divIcon({
        className:'',
        html:'<div style="background:'+warna+';color:#fff;border-radius:50% 50% 50% 0;width:34px;height:34px;transform:rotate(-45deg);border:2px solid #fff;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,.3)"><span style="transform:rotate(45deg);font-size:16px">'+emoji+'</span></div>',
        iconSize:[34,34],iconAnchor:[17,34],popupAnchor:[0,-36]
    });
}
L.marker([TOKO_LAT,TOKO_LNG],{icon:buatIcon('🏠','#18140F')}).addTo(peta).bindPopup('<b>K-ZOR Interior</b>');

peta.on('click',function(e){
    var h=document.getElementById('mapHintDefault');
    if(h)h.style.display='none';
    pasangMarker(e.latlng.lat,e.latlng.lng,false);
});

if(PROFIL_LAT){_buatMarker(PROFIL_LAT,PROFIL_LNG,true);setTimeout(function(){prosesLokasi(PROFIL_LAT,PROFIL_LNG,true);},300);}

function _buatMarker(lat,lng,isProfil){
    if(markerUser)peta.removeLayer(markerUser);
    if(garisPeta)peta.removeLayer(garisPeta);
    pakaiProfil=isProfil;
    markerUser=L.marker([lat,lng],{icon:buatIcon('📦','#B8963E'),draggable:true}).addTo(peta)
        .bindPopup(isProfil?'📦 Lokasi dari profilmu':'📦 Lokasi pengirimanmu').openPopup();
    markerUser.on('dragend',function(){
        var p=markerUser.getLatLng();
        pakaiProfil=false;
        tampilBtnReset(true);
        if(PROFIL_LAT)tampilBtnBackProfil(true);
        prosesLokasi(p.lat,p.lng,false);
    });
    markerUser.on('drag',function(){
        var p=markerUser.getLatLng();
        if(garisPeta)peta.removeLayer(garisPeta);
        garisPeta=L.polyline([[TOKO_LAT,TOKO_LNG],[p.lat,p.lng]],{color:'#B8963E',weight:2,dashArray:'7,5',opacity:.7}).addTo(peta);
    });
    if(garisPeta)peta.removeLayer(garisPeta);
    garisPeta=L.polyline([[TOKO_LAT,TOKO_LNG],[lat,lng]],{color:'#B8963E',weight:2,dashArray:'7,5',opacity:.7}).addTo(peta);
    if(isProfil){tampilBtnReset(false);tampilBtnBackProfil(false);}
    else{tampilBtnReset(true);if(PROFIL_LAT)tampilBtnBackProfil(true);}
}

function pasangMarker(lat,lng,isProfil){_buatMarker(lat,lng,isProfil);prosesLokasi(lat,lng,isProfil);}

function kembaliProfil(){
    if(!PROFIL_LAT)return;
    cancelAbort();setOverlay(false);resetUiOngkir();
    _buatMarker(PROFIL_LAT,PROFIL_LNG,true);
    peta.setView([PROFIL_LAT,PROFIL_LNG],16);
    document.getElementById('fieldAlamat').value=PROFIL_ALAMAT;
    document.getElementById('fieldKota').value=PROFIL_KOTA;
    document.getElementById('fieldKodepos').value=PROFIL_KODEPOS;
    document.getElementById('addrAutoBadge').classList.remove('show');
    document.getElementById('detectedAddr').classList.remove('show');
    prosesLokasi(PROFIL_LAT,PROFIL_LNG,true);
    showToast('Kembali ke alamat profil','ok');
}

function resetPin(){
    cancelAbort();setOverlay(false);
    if(markerUser){peta.removeLayer(markerUser);markerUser=null;}
    if(garisPeta){peta.removeLayer(garisPeta);garisPeta=null;}
    resetUiOngkir();
    document.getElementById('detectedAddr').classList.remove('show');
    document.getElementById('addrAutoBadge').classList.remove('show');
    if(PROFIL_LAT){
        document.getElementById('fieldAlamat').value=PROFIL_ALAMAT;
        document.getElementById('fieldKota').value=PROFIL_KOTA;
        document.getElementById('fieldKodepos').value=PROFIL_KODEPOS;
        _buatMarker(PROFIL_LAT,PROFIL_LNG,true);
        peta.setView([PROFIL_LAT,PROFIL_LNG],16);
        setTimeout(function(){prosesLokasi(PROFIL_LAT,PROFIL_LNG,true);},200);
    } else {
        peta.setView([TOKO_LAT,TOKO_LNG],14);
        tampilBtnReset(false);
        setStatusTxt('Belum memilih titik — klik peta atau gunakan "Lokasi Saya"');
        var h=document.getElementById('mapHintDefault');
        if(h)h.style.display='';
    }
}

function prosesLokasi(lat,lng,isProfil){
    cancelAbort();
    document.getElementById('input_lat').value=lat.toFixed(7);
    document.getElementById('input_lng').value=lng.toFixed(7);
    setOverlay(true,'Menghitung rute jalan…','Mohon tunggu sebentar');
    setStatusTxt('Menghitung rute…');
    if(!isProfil)_geoTmr=setTimeout(function(){eksekusiGeocode(lat,lng);},100);
    eksekusiOSRM(lat,lng);
}

function eksekusiOSRM(lat,lng){
    _osrmCtrl=new AbortController();
    var url='https://router.project-osrm.org/route/v1/driving/'+TOKO_LNG+','+TOKO_LAT+';'+lng+','+lat+'?overview=false';
    fetch(url,{signal:_osrmCtrl.signal})
        .then(function(r){if(!r.ok)throw new Error('OSRM '+r.status);return r.json();})
        .then(function(d){if(!d.routes||!d.routes[0])throw new Error('no route');terapkanOngkir(d.routes[0].distance/1000,lat,lng,false);})
        .catch(function(e){if(e&&e.name==='AbortError')return;terapkanOngkir(haversine(TOKO_LAT,TOKO_LNG,lat,lng),lat,lng,true);});
}

function terapkanOngkir(jarakKm,lat,lng,isFallback){
    setOverlay(false);
    var jR=Math.round(jarakKm*10)/10;
    var ongNormal=Math.ceil(jR*RATE_PER_KM);
    var pct=0,lbl='',disc=0;
    if(SUBTOTAL>=5000000){pct=10;lbl='Diskon ongkir 10% (≥ Rp 5 jt)';}
    else if(SUBTOTAL>=2000000){pct=5;lbl='Diskon ongkir 5% (≥ Rp 2 jt)';}
    disc=Math.floor(ongNormal*pct/100);
    var ongFinal=ongNormal-disc;
    var total=SUBTOTAL+ongFinal;

    document.querySelectorAll('.ong-box').forEach(function(el,i){el.classList.remove('pop');setTimeout(function(){el.classList.add('pop');},i*80);});

    document.getElementById('disp_jarak').textContent=jR.toFixed(1)+' km'+(isFallback?'*':'');
    var pEl=document.getElementById('disp_disc_pct');
    if(pct>0){pEl.textContent='Diskon '+pct+'%';pEl.style.display='';}else{pEl.style.display='none';}
    var oEl=document.getElementById('disp_ongkir');
    oEl.innerHTML=pct>0?'<span style="text-decoration:line-through;font-size:11px;color:var(--muted);display:block">Rp '+fmt(ongNormal)+'</span>Rp '+fmt(ongFinal):'Rp '+fmt(ongFinal);

    var sO=document.getElementById('sumOngkir');
    sO.innerHTML=pct>0?'<span style="text-decoration:line-through;color:var(--muted);font-size:11px">Rp '+fmt(ongNormal)+'</span> <span style="color:var(--green);font-weight:700">Rp '+fmt(ongFinal)+'</span>':'Rp '+fmt(ongFinal);
    var sd=document.getElementById('sumDiscOng');
    if(pct>0){sd.style.display='flex';sd.querySelector('.sdl').textContent=lbl;sd.querySelector('.sdv').textContent='-Rp '+fmt(disc);}else{sd.style.display='none';}
    document.getElementById('sumTotal').textContent='Rp '+fmt(total);

    var poEl=document.getElementById('promoOk'),phEl=document.getElementById('promoHint');
    if(pct>0){poEl.style.display='flex';phEl.style.display='none';document.getElementById('promoOkTxt').innerHTML='Selamat! Dapat <strong>diskon ongkir '+pct+'%</strong> (hemat Rp '+fmt(disc)+')';}
    else if(SUBTOTAL>=1000000){poEl.style.display='none';phEl.style.display='flex';document.getElementById('promoHintTxt').innerHTML='Tambah <strong>Rp '+fmt(2000000-SUBTOTAL)+'</strong> lagi → diskon ongkir 5%';}
    else{poEl.style.display='none';phEl.style.display='none';}

    setStatusTxt('✓ '+jR.toFixed(1)+' km'+(isFallback?' (estimasi*)':' (rute jalan)')+' · Ongkir Rp '+fmt(ongFinal)+(pct>0?' (hemat '+pct+'%)':''));

    document.getElementById('input_lat').value=lat.toFixed(7);
    document.getElementById('input_lng').value=lng.toFixed(7);
    document.getElementById('input_jarak').value=jR.toFixed(1);
    document.getElementById('input_ongkir').value=ongFinal;

    var badge=document.getElementById('badgePeta');
    badge.className='badge badge-ok';
    badge.innerHTML='<i class="bi bi-check-circle-fill" style="font-size:10px"></i> Terkonfirmasi';

    document.getElementById('btnOrder').disabled=false;
    document.getElementById('orderHint').style.display='none';
    if(pakaiProfil)tampilBtnReset(true);

    _ongkirData={jarakKm:jR,ongNormal:ongNormal,ongFinal:ongFinal,disc:disc,lbl:lbl,pct:pct,total:total};
}

function eksekusiGeocode(lat,lng){
    document.getElementById('detectedAddr').classList.add('show');
    document.getElementById('detectedAddrTxt').textContent='Mendeteksi alamat…';
    _geoCtrl=new AbortController();
    fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat='+lat+'&lon='+lng+'&addressdetails=1',
        {headers:{'Accept-Language':'id','Accept':'application/json'},signal:_geoCtrl.signal})
        .then(function(r){return r.json();})
        .then(function(d){
            if(!d||!d.address)return;
            var a=d.address;
            var jln=(a.road||a.pedestrian||a.footway||'');
            var no=a.house_number?' No.'+a.house_number:'';
            var b2=[a.quarter||a.neighbourhood||'',a.village||a.suburb||'',a.county||a.city_district||''].filter(Boolean).join(', ');
            var al=[(jln+no).trim(),b2].filter(Boolean).join(', ')||d.display_name.split(',').slice(0,3).join(',').trim();
            var kota=a.city||a.town||a.municipality||a.regency||'';
            var pos=a.postcode||'';
            document.getElementById('detectedAddrTxt').textContent=al+(kota?', '+kota:'')+(pos?' '+pos:'');
            document.getElementById('fieldAlamat').value=al;
            document.getElementById('fieldKota').value=kota;
            document.getElementById('fieldKodepos').value=pos;
            document.getElementById('addrAutoBadge').classList.add('show');
        })
        .catch(function(e){if(e&&e.name==='AbortError')return;document.getElementById('detectedAddrTxt').textContent='Gagal mendeteksi. Isi manual.';});
}

function lokasiSaya(){
    var btn=document.getElementById('btnMyLoc');
    if(!navigator.geolocation){_cariIP(btn);return;}
    btn.disabled=true;
    btn.innerHTML='<span style="display:inline-block;animation:spin .5s linear infinite">↻</span> Mencari…';
    var done=false;
    var tmr=setTimeout(function(){if(!done){done=true;_cariIP(btn);}},4000);
    navigator.geolocation.getCurrentPosition(
        function(p){if(done)return;done=true;clearTimeout(tmr);peta.setView([p.coords.latitude,p.coords.longitude],16);pasangMarker(p.coords.latitude,p.coords.longitude,false);_resetBtnLokasi(btn);showToast('Lokasi GPS berhasil dideteksi','ok');},
        function(e){if(done)return;done=true;clearTimeout(tmr);if(e.code===1){_resetBtnLokasi(btn);showModal({ico:'📍',title:'Izin Lokasi Ditolak',msg:'Browser memblokir akses lokasi.<br><br>Aktifkan izin lokasi, atau <b>klik langsung di peta</b>.',btns:[{lbl:'Mengerti',cls:'btn-ink',action:function(){document.getElementById('delivery-map').scrollIntoView({behavior:'smooth',block:'center'});}}]});}else{_cariIP(btn);}},
        {enableHighAccuracy:false,timeout:3000,maximumAge:60000}
    );
}
function _cariIP(btn){
    btn.innerHTML='<span style="display:inline-block;animation:spin .5s linear infinite">↻</span> Mendeteksi…';
    fetch('https://ipapi.co/json/')
        .then(function(r){return r.json();})
        .then(function(d){if(d&&d.latitude&&d.longitude){peta.setView([parseFloat(d.latitude),parseFloat(d.longitude)],14);pasangMarker(parseFloat(d.latitude),parseFloat(d.longitude),false);showToast('Akurasi perkiraan kota — seret marker ke titik tepat','warn');}else{_gagalDeteksi();}})
        .catch(_gagalDeteksi)
        .finally(function(){_resetBtnLokasi(btn);});
}
function _gagalDeteksi(){showModal({ico:'🗺️',title:'Lokasi Tidak Terdeteksi',msg:'Tidak dapat mendeteksi lokasi otomatis.<br><b>Klik langsung di peta</b> untuk menentukan titik.',btns:[{lbl:'OK, Klik Peta',cls:'btn-ink',action:function(){document.getElementById('delivery-map').scrollIntoView({behavior:'smooth',block:'center'});}}]});}
function _resetBtnLokasi(btn){btn.disabled=false;btn.innerHTML='<i class="bi bi-geo-fill" style="font-size:12px"></i> Lokasi Saya';}

/* ═══ MODAL REVIEW ═══ */
function bukaReview(){
    var nama=document.getElementById('fieldNama').value.trim();
    var hp=document.getElementById('fieldHp').value.trim();
    var lat=document.getElementById('input_lat').value;
    var ongkir=document.getElementById('input_ongkir').value;
    var alamat=document.getElementById('fieldAlamat').value.trim();
    var kota=document.getElementById('fieldKota').value.trim();
    var bayar=document.querySelector('input[name=pembayaran]:checked');

    if(!nama){showModal({ico:'✏️',title:'Nama Belum Diisi',msg:'Silakan isi nama lengkap terlebih dahulu.',btns:[{lbl:'Isi Sekarang',cls:'btn-ink',action:function(){document.getElementById('fieldNama').focus();}}]});return;}
    if(!hp){showModal({ico:'📱',title:'Nomor WA Belum Diisi',msg:'Silakan isi nomor WhatsApp yang aktif.',btns:[{lbl:'Isi Sekarang',cls:'btn-ink',action:function(){document.getElementById('fieldHp').focus();}}]});return;}
    if(!lat||!ongkir){showModal({ico:'🗺️',title:'Titik Pengiriman Belum Dipilih',msg:'Harap pilih titik pengiriman di peta terlebih dahulu.',btns:[{lbl:'Pilih di Peta',cls:'btn-ink',action:function(){document.getElementById('delivery-map').scrollIntoView({behavior:'smooth',block:'center'});}}]});return;}
    if(!alamat||!kota){showModal({ico:'📍',title:'Alamat Belum Lengkap',msg:'Pastikan <strong>Alamat Lengkap</strong> dan <strong>Kota</strong> sudah terisi.',btns:[{lbl:'OK',cls:'btn-ink',action:null}]});return;}
    if(!bayar){showModal({ico:'💳',title:'Metode Pembayaran Belum Dipilih',msg:'Pilih salah satu metode pembayaran terlebih dahulu.',btns:[{lbl:'Pilih',cls:'btn-ink',action:null}]});return;}

    document.getElementById('rv-nama').textContent=nama;
    document.getElementById('rv-wa').textContent='+62 '+hp;
    document.getElementById('rv-alamat').textContent=alamat+(kota?', '+kota:'')+(document.getElementById('fieldKodepos').value?' '+document.getElementById('fieldKodepos').value:'');
    document.getElementById('rv-kota').textContent=kota||'—';
    document.getElementById('rv-bayar').textContent=bayar.value==='transfer'?'🏦 Transfer Bank BCA':'📱 E-Wallet DANA';

    if(_ongkirData){
        var d=_ongkirData;
        document.getElementById('rv-jarak').textContent=d.jarakKm.toFixed(1)+' km';
        document.getElementById('rv-ongkir').textContent='Rp '+fmt(d.ongFinal);
        document.getElementById('rv-ong-t').textContent='Rp '+fmt(d.ongFinal);
        document.getElementById('rv-grand').textContent='Rp '+fmt(d.total);
        var rdo=document.getElementById('rv-disc-ong-row');
        if(d.pct>0){rdo.style.display='flex';document.getElementById('rv-disc-ong-lbl').textContent=d.lbl;document.getElementById('rv-disc-ong-val').textContent='-Rp '+fmt(d.disc);}else{rdo.style.display='none';}
    }

    ['chk1','chk2','chk3','chk4'].forEach(function(id){document.getElementById(id).checked=false;});
    document.getElementById('btnKonfirmasi').disabled=true;
    document.getElementById('rvProgress').style.width='0%';
    document.getElementById('modalReview').classList.add('show');
    document.body.style.overflow='hidden';
}

function closeReview(){document.getElementById('modalReview').classList.remove('show');document.body.style.overflow='';}

function updateChecks(){
    var ids=['chk1','chk2','chk3','chk4'];
    var checked=ids.filter(function(id){return document.getElementById(id).checked;}).length;
    document.getElementById('rvProgress').style.width=(checked/ids.length*100)+'%';
    document.getElementById('btnKonfirmasi').disabled=(checked<ids.length);
}

function submitOrder(){
    var btn=document.getElementById('btnKonfirmasi');
    btn.disabled=true;
    btn.innerHTML='<span style="display:inline-block;animation:spin .7s linear infinite">↻</span> Memproses…';
    document.getElementById('checkoutForm').submit();
}

/* ═══ UTIL ═══ */
function fmt(n){return n.toLocaleString('id-ID');}
function haversine(la1,ln1,la2,ln2){var R=6371,t=Math.PI/180;var a=Math.sin((la2-la1)*t/2)**2+Math.cos(la1*t)*Math.cos(la2*t)*Math.sin((ln2-ln1)*t/2)**2;return R*2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a));}
function cancelAbort(){if(_osrmCtrl){try{_osrmCtrl.abort();}catch(e){}}if(_geoCtrl){try{_geoCtrl.abort();}catch(e){}}if(_geoTmr)clearTimeout(_geoTmr);}
function setOverlay(show,txt,sub){var ov=document.getElementById('mapOverlay');if(show){if(txt)document.getElementById('mapOvTxt').textContent=txt;if(sub)document.getElementById('mapOvSub').textContent=sub;ov.classList.add('show');}else{ov.classList.remove('show');}}
function setStatusTxt(txt){document.getElementById('mapStatusTxt').textContent=txt;}
function tampilBtnReset(s){var e=document.getElementById('btnReset');if(e)e.style.display=s?'':'none';}
function tampilBtnBackProfil(s){var e=document.getElementById('btnBackProfil');if(!e)return;e.style.display=s?'':'none';}
function resetUiOngkir(){
    ['input_lat','input_lng','input_jarak','input_ongkir'].forEach(function(id){document.getElementById(id).value='';});
    document.getElementById('disp_jarak').textContent='—';
    document.getElementById('disp_ongkir').textContent='—';
    document.getElementById('sumOngkir').textContent='Pilih titik peta';
    document.getElementById('sumTotal').textContent='—';
    var sd=document.getElementById('sumDiscOng');if(sd)sd.style.display='none';
    var dp=document.getElementById('disp_disc_pct');if(dp)dp.style.display='none';
    document.getElementById('promoOk').style.display='none';
    document.getElementById('promoHint').style.display='none';
    var badge=document.getElementById('badgePeta');
    badge.className='badge badge-pend';
    badge.innerHTML='<i class="bi bi-exclamation-circle" style="font-size:10px"></i> Perlu dikonfirmasi';
    document.getElementById('btnOrder').disabled=true;
    document.getElementById('orderHint').style.display='';
    _ongkirData=null;
}
</script>

<?php $this->endSection() ?>
