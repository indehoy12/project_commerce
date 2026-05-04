<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$isCancelledByCustomer = $order['status'] === 'dibatalkan' && ($order['cancelled_by'] ?? '') === 'customer';
$isCancelledByAdmin    = $order['status'] === 'dibatalkan' && ($order['cancelled_by'] ?? '') === 'admin';
$refundAmt    = (int)($order['refund_amount'] ?? 0);
$refundStatus = $order['refund_status'] ?? 'no_refund';
$refundToken  = $order['refund_token'] ?? null;
$rekSudahDiisi = !empty($order['refund_nama']);
$canAdminCancel = in_array($order['status'], ['pending', 'dibayar']);
$isLocked = in_array($order['status'], ['dibatalkan', 'selesai']);
$isCOD = $order['metode_pembayaran'] === 'cod';
$sudahBayar = $order['status'] === 'dibayar' || !empty($order['bukti_bayar']);
?>

<style>
/* ═══════════════════════════════════════
   ORDER DETAIL — K-ZOR Admin
   Selaras penuh dengan layouts/admin.php
═══════════════════════════════════════ */

.od-wrap { max-width: 1040px; margin: 0 auto; }

.od-eyebrow { display: block; font-size: 9px; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; color: var(--gold); margin-bottom: 4px; }
.od-title { font-family: var(--ff-display); font-size: clamp(1.5rem, 2.5vw, 2rem); font-weight: 600; color: var(--ink-dk); line-height: 1.2; display: flex; align-items: center; gap: 12px; }
.od-title-icon { width: 42px; height: 42px; border-radius: var(--r-sm); background: var(--ink-dk); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.od-title-icon i { color: var(--gold-lt); font-size: 17px; }
.order-pill { display: inline-flex; align-items: center; gap: 6px; background: var(--gold-pale); border: 1px solid rgba(184,150,62,.3); color: var(--gold-dk); border-radius: 40px; padding: 5px 14px; font-size: 12px; font-weight: 700; font-family: monospace; }

.od-card { background: var(--card); border: 1px solid var(--border); border-radius: var(--r-md); overflow: hidden; box-shadow: var(--sh-sm); margin-bottom: 20px; transition: box-shadow var(--t); }
.od-card:hover { box-shadow: var(--sh-md); }
.od-card-head { padding: 13px 20px; border-bottom: 1px solid var(--border); background: var(--c-50); display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
.od-card-title { font-size: 10px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--gold-dk); display: flex; align-items: center; gap: 7px; }
.od-card-body { padding: 22px; }

.od-ig { display: grid; grid-template-columns: 1fr 1fr; gap: 0; }
.od-ig-item { padding: 11px 0; border-bottom: 1px solid var(--c-100); display: flex; flex-direction: column; gap: 3px; }
.od-ig-item:nth-child(odd)  { padding-right: 22px; }
.od-ig-item:nth-child(even) { padding-left: 22px; border-left: 1px solid var(--c-100); }
.od-ig-span { grid-column: 1/-1; }
.od-ig-span.od-ig-item { padding-right: 0; }
.od-lbl { font-size: 9px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--muted); }
.od-val { font-size: 13px; font-weight: 600; color: var(--ink-dk); line-height: 1.4; font-family: var(--ff-body); }

.sch { display: inline-flex; align-items: center; gap: 5px; padding: 5px 12px; border-radius: 40px; font-size: 10px; font-weight: 700; letter-spacing: .3px; }
.sch-pending    { background:#FEF3C7; color:#92400E; }
.sch-dibayar    { background:#EEF2FF; color:#3730A3; }
.sch-diproses   { background:#FFF7ED; color:#9A3412; }
.sch-dikirim    { background:#E0F2FE; color:#075985; }
.sch-selesai    { background:#DCFCE7; color:#15803D; }
.sch-dibatalkan { background:#FEE2E2; color:#991B1B; }

.proof-img { max-width: 180px; border-radius: var(--r-sm); border: 1.5px solid var(--border); cursor: zoom-in; transition: transform var(--t), box-shadow var(--t); display: block; }
.proof-img:hover { transform: scale(1.04); box-shadow: var(--sh-lg); }
.proof-badge { display: inline-flex; align-items: center; gap: 6px; padding: 7px 12px; border-radius: var(--r-xs); font-size: 12px; font-weight: 600; font-family: var(--ff-body); }
.proof-none { background: #FFFBEB; color: #B45309; }
.proof-cod  { background: #F0FDF4; color: #15803D; }

.pm-badge { display: inline-flex; align-items: center; gap: 5px; border-radius: 40px; padding: 4px 12px; font-size: 11px; font-weight: 700; }
.pm-cod      { background: #F0FDF4; color: #15803D; }
.pm-transfer { background: #EFF6FF; color: #1D4ED8; }
.pm-ewallet  { background: #FDF4FF; color: #7E22CE; }

/* Map */
#admin-delivery-map { height: 260px; border-radius: var(--r-sm); border: 1px solid var(--border); z-index: 1; }
.map-meta { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px; }
.map-chip { display: inline-flex; align-items: center; gap: 6px; background: var(--c-50); border: 1px solid var(--border); border-radius: 40px; padding: 5px 12px; font-size: 11px; font-weight: 600; color: var(--ink); font-family: var(--ff-body); }
.map-chip i { color: var(--gold); }
.map-btn-row { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 14px; }
.btn-gmaps { display: inline-flex; align-items: center; gap: 7px; background: #4285F4; color: #fff; border: none; border-radius: var(--r-sm); padding: 10px 18px; font-family: var(--ff-body); font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none; transition: background var(--t), transform .18s; box-shadow: 0 4px 12px rgba(66,133,244,.28); }
.btn-gmaps:hover { background: #3367D6; transform: translateY(-1px); color: #fff; }
.btn-gmaps-nav { background: #22C55E; box-shadow: 0 4px 12px rgba(34,197,94,.28); }
.btn-gmaps-nav:hover { background: #16A34A; }

/* Cancel info box */
.cancel-box { position: relative; border-radius: var(--r-sm); overflow: hidden; padding: 14px 18px 14px 58px; border: 1px solid; display: flex; flex-direction: column; gap: 3px; margin-bottom: 16px; }
.cancel-box::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; }
.cancel-box-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); font-size: 1.4rem; line-height: 1; }
.cb--admin    { background: #FFFBEB; border-color: #FDE68A; }
.cb--admin::before { background: #F59E0B; }
.cb--customer { background: #FEF2F2; border-color: #FECACA; }
.cb--customer::before { background: #EF4444; }
.cb-who { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 2px; }
.cb-who--admin    { color: #B45309; }
.cb-who--customer { color: #C62828; }
.cb-reason { font-size: 13px; font-weight: 600; color: var(--ink-dk); font-family: var(--ff-body); }
.cb-meta   { font-size: 11px; color: var(--muted); line-height: 1.5; font-family: var(--ff-body); }

/* Refund boxes */
.rf-box { border-radius: var(--r-sm); border: 1px solid; overflow: hidden; margin-top: 4px; }
.rf-box--sky   { background: #F0F9FF; border-color: #7DD3FC; }
.rf-box--amber { background: #FFFBEB; border-color: #FDE68A; }
.rf-box--green { background: #F0FDF4; border-color: #86EFAC; }
.rf-box--red   { background: #FEF2F2; border-color: #FECACA; }
.rf-box-head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; padding: 12px 18px; border-bottom: 1px solid rgba(0,0,0,.07); }
.rf-box-title { font-size: 13px; font-weight: 700; display: flex; align-items: center; gap: 6px; font-family: var(--ff-body); }
.rf-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 11px; border-radius: 40px; font-size: 10px; font-weight: 700; border: 1px solid; font-family: var(--ff-body); }
.rf-box-body { padding: 16px 18px; }

.rf-table { width: 100%; font-size: 13px; border-collapse: collapse; font-family: var(--ff-body); }
.rf-table td { padding: 4px 0; }
.rf-table .rt-val { text-align: right; font-weight: 700; }
.rf-div { border-top: 1px solid rgba(0,0,0,.08); }
.rf-div td { padding-top: 10px; }
.rf-total td { font-size: 14px; font-weight: 800; }

.rf-note { margin-top: 8px; padding: 7px 10px; border-radius: var(--r-xs); font-size: 11px; font-weight: 600; display: flex; gap: 6px; line-height: 1.5; align-items: flex-start; font-family: var(--ff-body); }
.rf-note--sky   { background: #E0F2FE; color: #0C4A6E; }
.rf-note--green { background: #DCFCE7; color: #15803D; }

.bank-card { background: rgba(255,255,255,.85); border-radius: var(--r-sm); border: 1px solid; padding: 12px 14px; }
.bank-card--green { border-color: #86EFAC; background: rgba(240,253,244,.9); }
.bank-card--amber { border-color: #FDE68A; background: rgba(255,251,235,.9); }
.bank-card--red   { border-color: #FECACA; background: rgba(254,242,242,.9); }
.bank-card--sky   { border-color: #7DD3FC; background: rgba(240,249,255,.9); }
.bank-lbl { font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: var(--muted); margin-bottom: 7px; display: flex; align-items: center; gap: 5px; }
.bank-name { font-weight: 700; font-size: 13px; color: var(--ink-dk); margin-bottom: 1px; font-family: var(--ff-body); }
.bank-bank { font-size: 11px; color: var(--muted); margin-bottom: 2px; font-family: var(--ff-body); }
.bank-num  { font-family: monospace; font-size: 15px; font-weight: 800; color: #1D4ED8; letter-spacing: 1.2px; }

.wait-box { background: rgba(255,255,255,.7); border: 1.5px dashed #7DD3FC; border-radius: var(--r-sm); padding: 18px 14px; text-align: center; }
.wait-pulse { width: 48px; height: 48px; border-radius: 50%; background: #E0F2FE; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; margin: 0 auto 10px; animation: waitPulse 1.8s ease-in-out infinite; }
@keyframes waitPulse { 0%,100%{ transform:scale(1); box-shadow:0 0 0 0 rgba(2,132,199,.2); } 50%{ transform:scale(1.06); box-shadow:0 0 0 8px rgba(2,132,199,0); } }
.wait-title { font-weight: 700; font-size: 13px; color: #0284C7; margin-bottom: 4px; font-family: var(--ff-body); }
.wait-sub   { font-size: 11px; color: var(--muted); line-height: 1.55; margin-bottom: 10px; font-family: var(--ff-body); }

.btn-copy-link { display: inline-flex; align-items: center; gap: 5px; background: var(--card); border: 1px solid #7DD3FC; color: #0284C7; border-radius: var(--r-xs); padding: 6px 12px; font-size: 11px; font-weight: 700; cursor: pointer; font-family: var(--ff-body); transition: background var(--t); }
.btn-copy-link:hover { background: #E0F2FE; }
.btn-copy-link.copied { background: #DCFCE7; border-color: #86EFAC; color: #15803D; }

/* Refund action buttons */
.rf-actions { display: flex; gap: 8px; margin-top: 14px; flex-wrap: wrap; }
.btn-rf-ok {
    flex: 1; min-width: 140px; display: flex; align-items: center; justify-content: center; gap: 7px;
    padding: 11px 14px; border: none; border-radius: var(--r-sm);
    font-family: var(--ff-body); font-size: 13px; font-weight: 700; cursor: pointer;
    background: #22C55E; color: #fff; box-shadow: 0 4px 12px rgba(34,197,94,.2);
    transition: background var(--t), transform .18s;
}
.btn-rf-ok:hover  { background: #16A34A; transform: translateY(-1px); }
.btn-rf-rej {
    flex: 1; min-width: 140px; display: flex; align-items: center; justify-content: center; gap: 7px;
    padding: 11px 14px; border: none; border-radius: var(--r-sm);
    font-family: var(--ff-body); font-size: 13px; font-weight: 700; cursor: pointer;
    background: #EF4444; color: #fff; box-shadow: 0 4px 12px rgba(239,68,68,.2);
    transition: background var(--t), transform .18s;
}
.btn-rf-rej:hover { background: #DC2626; transform: translateY(-1px); }

.rf-warn { margin-top: 10px; padding: 8px 12px; background: rgba(255,255,255,.55); border: 1px dashed #FDE68A; border-radius: var(--r-xs); font-size: 11px; color: #92400E; display: flex; gap: 6px; line-height: 1.5; font-family: var(--ff-body); }

.done-row { display: flex; align-items: flex-start; gap: 12px; padding: 12px 14px; border-radius: var(--r-sm); margin-top: 12px; background: rgba(255,255,255,.6); border: 1px solid; }
.done-row--green { border-color: #86EFAC; }
.done-row--red   { border-color: #FECACA; }
.done-emoji { font-size: 1.7rem; line-height: 1; flex-shrink: 0; margin-top: 2px; }
.done-title { font-weight: 700; font-size: 13px; margin-bottom: 3px; font-family: var(--ff-body); }
.done-sub   { font-size: 11px; color: var(--muted); line-height: 1.5; font-family: var(--ff-body); }

.rf-tl { display: flex; gap: 6px; flex-wrap: wrap; align-items: flex-start; padding: 12px; background: rgba(255,255,255,.5); border-radius: var(--r-sm); margin-top: 12px; }
.tl-label-row { font-size: 9px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 10px; width: 100%; display: flex; align-items: center; gap: 5px; }
.tl-node { flex: 1; min-width: 80px; }
.tl-arrow { color: #86EFAC; font-size: 1.1rem; margin-top: 10px; flex-shrink: 0; }
.tl-lbl  { font-size: 9px; font-weight: 700; color: var(--muted); margin-bottom: 2px; }
.tl-date { font-size: 11px; font-weight: 700; color: var(--ink-dk); font-family: var(--ff-body); }
.tl-time { font-size: 10px; color: var(--muted); font-family: var(--ff-body); }
.tl-done { background: #DCFCE7; border-radius: var(--r-xs); padding: 6px 8px; }
.tl-done .tl-lbl, .tl-done .tl-date { color: #15803D; }

.no-rf { display: flex; align-items: center; gap: 10px; background: var(--c-50); border: 1px solid var(--border); border-radius: var(--r-sm); padding: 12px 14px; font-size: 13px; color: var(--muted); font-family: var(--ff-body); }

.od-inf { border-radius: var(--r-xs); padding: 8px 11px; font-size: 11px; font-weight: 600; display: flex; gap: 6px; line-height: 1.5; margin-top: 10px; border: 1px solid; align-items: flex-start; font-family: var(--ff-body); }
.od-inf--sky   { background: #E0F2FE; color: #075985; border-color: #7DD3FC; }
.od-inf--green { background: #DCFCE7; color: #15803D; border-color: #86EFAC; }
.od-inf--amber { background: #FFFBEB; color: #92400E; border-color: #FDE68A; }

.locked-box { display: flex; align-items: center; gap: 10px; background: var(--c-50); border: 1px solid var(--border); border-radius: var(--r-sm); padding: 12px 14px; font-size: 13px; color: var(--muted); font-family: var(--ff-body); }

/* Status form */
.status-form { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
.status-select {
    flex: 1; min-width: 200px; padding: 9px 34px 9px 14px;
    border: 1px solid var(--border); border-radius: var(--r-xs);
    font-family: var(--ff-body); font-size: 13px; color: var(--ink);
    background: var(--card); appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12'%3E%3Cpath fill='%236A6460' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right 12px center;
    outline: none; transition: border-color var(--t); cursor: pointer;
}
.status-select:focus { border-color: var(--gold); }

.btn-admin-cancel {
    width: 100%; margin-top: 12px;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    background: #FEF2F2; color: #C62828;
    border: 1px solid #FECACA; border-radius: var(--r-sm);
    padding: 11px 18px; font-family: var(--ff-body); font-size: 13px; font-weight: 700;
    cursor: pointer; transition: background var(--t), color var(--t), border-color var(--t);
}
.btn-admin-cancel:hover { background: #C62828; color: #fff; border-color: #C62828; }
.btn-admin-cancel .note { font-size: 11px; opacity: .65; font-weight: 500; }

/* Items table */
.items-table { width: 100%; border-collapse: collapse; font-size: 13px; font-family: var(--ff-body); }
.items-table thead th { background: var(--c-50); padding: 10px 14px; text-align: left; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: var(--muted); border-bottom: 1px solid var(--border); }
.items-table tbody td { padding: 12px 14px; border-bottom: 1px solid var(--c-100); color: var(--ink); vertical-align: middle; }
.items-table tfoot td { padding: 10px 14px; background: var(--c-50); font-weight: 700; border-top: 2px solid var(--border); font-size: 13px; }
.items-total { font-family: var(--ff-display); font-size: 1.1rem; font-weight: 700; color: var(--gold-dk); }

/* Cancel modal (custom, bukan kzrConfirm — perlu form+textarea) */
.cancel-modal-overlay { display: none; position: fixed; inset: 0; z-index: 19998; background: rgba(28,26,22,.55); backdrop-filter: blur(8px); align-items: center; justify-content: center; }
.cancel-modal-overlay.show { display: flex; }
.cancel-modal-box { background: var(--card); border-radius: var(--r-lg); width: 92%; max-width: 420px; box-shadow: var(--sh-xl); overflow: hidden; animation: cmIn .28s var(--spring); border: 1px solid var(--border); }
@keyframes cmIn { from{opacity:0;transform:translateY(14px) scale(.97)} to{opacity:1;transform:translateY(0) scale(1)} }
.cm-head { background: var(--ink-dk); padding: 16px 20px; display: flex; align-items: center; gap: 12px; }
.cm-head-icon { width: 36px; height: 36px; border-radius: 50%; background: rgba(239,68,68,.2); display: flex; align-items: center; justify-content: center; font-size: 16px; color: #F87171; flex-shrink: 0; }
.cm-head-title { font-family: var(--ff-display); font-size: 1.1rem; font-weight: 600; color: var(--white); }
.cm-body { padding: 18px 20px; }
.cm-info { border-radius: var(--r-sm); padding: 10px 14px; margin-bottom: 14px; font-size: 12px; line-height: 1.55; border: 1px solid; display: flex; gap: 8px; align-items: flex-start; font-family: var(--ff-body); }
.cm-info--blue  { background: #EFF6FF; color: #1D4ED8; border-color: #BFDBFE; }
.cm-info--amber { background: #FFFBEB; color: #92400E; border-color: #FDE68A; }
.cm-info--green { background: #F0FDF4; color: #15803D; border-color: #86EFAC; }
.cm-label { display: block; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); margin-bottom: 5px; font-family: var(--ff-body); }
.cm-req { color: #C62828; }
.cm-select, .cm-textarea { width: 100%; padding: 9px 12px; border: 1px solid var(--border); border-radius: var(--r-xs); font-family: var(--ff-body); font-size: 13px; color: var(--ink); background: var(--card); outline: none; transition: border-color var(--t); }
.cm-select:focus, .cm-textarea:focus { border-color: var(--gold); }
.cm-footer { display: flex; gap: 8px; padding: 12px 20px 18px; justify-content: flex-end; border-top: 1px solid var(--border); }

/* Refund hero */
.rf-hero { text-align: center; padding: 14px; background: rgba(255,255,255,.6); border-radius: var(--r-sm); margin-bottom: 12px; }
.rf-hero-emoji  { font-size: 2.4rem; line-height: 1; margin-bottom: 5px; }
.rf-hero-title  { font-weight: 700; font-size: 14px; margin-bottom: 2px; font-family: var(--ff-body); }
.rf-hero-sub    { font-size: 11px; color: var(--muted); font-family: var(--ff-body); }

/* Reveal */
.dash-reveal { opacity:0; transform:translateY(18px); animation:dashReveal .5s var(--ease) forwards; }
@keyframes dashReveal { to{opacity:1;transform:translateY(0)} }
.delay-1 { animation-delay:.07s; }
.delay-2 { animation-delay:.14s; }
.delay-3 { animation-delay:.21s; }

@media(max-width:768px){
    .od-ig { grid-template-columns: 1fr; }
    .od-ig-item:nth-child(even) { padding-left: 0; border-left: none; }
    .od-ig-item:nth-child(odd)  { padding-right: 0; }
    .rf-actions { flex-direction: column; }
    .btn-rf-ok, .btn-rf-rej { min-width: unset; }
    .status-form { flex-direction: column; }
    .status-select, .btn-admin-save { width: 100%; }
    .map-btn-row { flex-direction: column; }
    .rf-tl { flex-direction: column; }
    .tl-arrow { transform: rotate(90deg); align-self: center; margin: 0; }
    .od-card-body { padding: 16px; }
}
</style>

<div class="od-wrap">

<!-- ════════════ HEADER ════════════ -->
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4 dash-reveal">
    <div class="d-flex flex-column gap-2">
        <h1 class="od-title">
            <span class="od-title-icon"><i class="bi bi-receipt"></i></span>
            Detail Pesanan
        </h1>
        <span class="order-pill">
            <i class="bi bi-upc-scan"></i><?= esc($order['kode_order']) ?>
        </span>
    </div>
    <a href="/admin/orders?tanggal=<?= date('Y-m-d', strtotime($order['created_at'])) ?>"
       class="btn-admin-outline">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<!-- ════════════ CARD 1 — INFO PEMESAN ════════════ -->
<div class="od-card dash-reveal delay-1">
    <div class="od-card-head">
        <div class="od-card-title"><i class="bi bi-person-fill"></i>Informasi Pemesan</div>
        <?php
        $pm = $order['metode_pembayaran'] ?? 'cod';
$pmMap = [
    'cod'      => ['pm-cod',      'bi-cash-coin', 'COD'],
    'transfer' => ['pm-transfer', 'bi-bank',      'Transfer BCA'],
    'ewallet'  => ['pm-ewallet',  'bi-phone',     'E-Wallet DANA'],
];
[$pmCls, $pmIco, $pmLbl] = $pmMap[$pm] ?? ['pm-cod','bi-cash-coin',ucfirst($pm)];
?>
        <span class="pm-badge <?= $pmCls ?>">
            <i class="bi <?= $pmIco ?>"></i><?= $pmLbl ?>
        </span>
    </div>
    <div class="od-card-body">
        <div class="row g-4">
            <div class="col-md-7">
                <div class="od-ig">
                    <div class="od-ig-item">
                        <div class="od-lbl">Nama Lengkap</div>
                        <div class="od-val" style="font-weight:800"><?= esc($order['nama']) ?></div>
                    </div>
                    <div class="od-ig-item">
                        <div class="od-lbl">Nomor HP</div>
                        <div class="od-val">
                            <i class="bi bi-whatsapp me-1" style="color:#25D366"></i><?= esc($order['hp']) ?>
                        </div>
                    </div>
                    <div class="od-ig-item">
                        <div class="od-lbl">Tanggal Order</div>
                        <div class="od-val"><?= date('d F Y, H:i', strtotime($order['created_at'])) ?> WIB</div>
                    </div>
                    <div class="od-ig-item">
                        <div class="od-lbl">Total Pembayaran</div>
                        <div class="od-val"
                             style="color:var(--gold-dk);font-family:var(--ff-display);font-size:1.15rem">
                            Rp <?= number_format($order['total'], 0, ',', '.') ?>
                        </div>
                    </div>
                    <div class="od-ig-item od-ig-span">
                        <div class="od-lbl">Alamat Pengiriman</div>
                        <div class="od-val"><?= esc($order['alamat']) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="od-lbl mb-3">Bukti Pembayaran</div>
                <?php if (!empty($order['bukti_bayar'])): ?>
                    <a href="/uploads/bukti_bayar/<?= esc($order['bukti_bayar']) ?>" target="_blank">
                        <img src="/uploads/bukti_bayar/<?= esc($order['bukti_bayar']) ?>"
                             class="proof-img" alt="Bukti Bayar">
                    </a>
                    <div style="margin-top:6px;font-size:11px;color:var(--muted);font-family:var(--ff-body)">
                        Klik untuk lihat ukuran penuh
                    </div>
                <?php elseif ($pm !== 'cod'): ?>
                    <span class="proof-badge proof-none">
                        <i class="bi bi-hourglass-split"></i>Belum ada bukti bayar
                    </span>
                <?php else: ?>
                    <span class="proof-badge proof-cod">
                        <i class="bi bi-check-circle"></i>Bayar di tempat (COD)
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ════════════ CARD PETA ════════════ -->
<?php if (!empty($order['delivery_lat']) && !empty($order['delivery_lng'])): ?>
<?php
    $dlat    = (float)$order['delivery_lat'];
    $dlng    = (float)$order['delivery_lng'];
    $tokoLat = -6.8941799;
    $tokoLng = 109.6169542;
    $gmapsNav = 'https://www.google.com/maps/dir/?api=1&origin='.$tokoLat.','.$tokoLng.'&destination='.$dlat.','.$dlng.'&travelmode=driving';
    $gmapsPin = 'https://www.google.com/maps?q='.$dlat.','.$dlng;
    $jarakKm  = number_format((float)($order['delivery_jarak'] ?? 0), 1, '.', '');
    $ongkir   = (int)($order['ongkir'] ?? 0);
    ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<div class="od-card dash-reveal delay-2">
    <div class="od-card-head">
        <div class="od-card-title"><i class="bi bi-pin-map-fill"></i>Lokasi Pengiriman</div>
        <span style="font-size:12px;color:var(--muted);font-weight:600;font-family:var(--ff-body)">
            <i class="bi bi-rulers me-1"></i><?= $jarakKm ?> km &nbsp;·&nbsp;
            <i class="bi bi-truck me-1"></i>Rp <?= number_format($ongkir, 0, ',', '.') ?>
        </span>
    </div>
    <div class="od-card-body">
        <div id="admin-delivery-map"></div>
        <div class="map-meta">
            <span class="map-chip"><i class="bi bi-geo-alt-fill"></i><?= esc($order['alamat'] ?? '—') ?></span>
            <span class="map-chip"><i class="bi bi-signpost-split"></i><?= $jarakKm ?> km</span>
        </div>
        <div class="map-btn-row">
            <a href="<?= $gmapsNav ?>" target="_blank" rel="noopener" class="btn-gmaps btn-gmaps-nav">
                <i class="bi bi-navigation-fill"></i> Navigasi ke Sini
            </a>
            <a href="<?= $gmapsPin ?>" target="_blank" rel="noopener" class="btn-gmaps">
                <i class="bi bi-map-fill"></i> Lihat di Maps
            </a>
        </div>
        <div style="font-size:11px;color:var(--muted);margin-top:8px;font-family:var(--ff-body)">
            <i class="bi bi-info-circle me-1"></i>"Navigasi ke Sini" membuka rute dari toko → customer.
        </div>
    </div>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function(){
    var map = L.map('admin-delivery-map',{scrollWheelZoom:false,dragging:true});
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap',maxZoom:19}).addTo(map);
    var mkIco = function(emoji,bg){return L.divIcon({className:'',html:'<div style="background:'+bg+';border-radius:50% 50% 50% 0;width:34px;height:34px;transform:rotate(-45deg);border:2.5px solid #fff;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,.25)"><span style="transform:rotate(45deg);font-size:16px">'+emoji+'</span></div>',iconSize:[34,34],iconAnchor:[17,34],popupAnchor:[0,-36]});};
    L.marker([<?= $tokoLat ?>,<?= $tokoLng ?>],{icon:mkIco('🏠','#1C1A16')}).addTo(map).bindPopup('<b>🏠 K-ZOR Interior</b><br><small>Pekalongan</small>');
    L.marker([<?= $dlat ?>,<?= $dlng ?>],{icon:mkIco('📦','#B8963E')}).addTo(map).bindPopup('<b>📦 Lokasi Pengiriman</b><br><small><?= esc(addslashes($order['nama'] ?? '')) ?></small>').openPopup();
    L.polyline([[<?= $tokoLat ?>,<?= $tokoLng ?>],[<?= $dlat ?>,<?= $dlng ?>]],{color:'#B8963E',weight:2.5,dashArray:'7,5',opacity:.65}).addTo(map);
    map.fitBounds([[<?= $tokoLat ?>,<?= $tokoLng ?>],[<?= $dlat ?>,<?= $dlng ?>]],{padding:[44,44]});
})();
</script>
<?php endif; ?>

<!-- ════════════ CARD 2 — STATUS & REFUND ════════════ -->
<?php
    $sc = ['pending' => 'sch-pending','dibayar' => 'sch-dibayar','diproses' => 'sch-diproses','dikirim' => 'sch-dikirim','selesai' => 'sch-selesai','dibatalkan' => 'sch-dibatalkan'];
$si = ['pending' => 'bi-clock-history','dibayar' => 'bi-cash-coin','diproses' => 'bi-arrow-repeat','dikirim' => 'bi-truck','selesai' => 'bi-check2-circle','dibatalkan' => 'bi-x-circle'];
$sl = ['pending' => 'Menunggu Konfirmasi','dibayar' => 'Sudah Dibayar','diproses' => 'Sedang Diproses','dikirim' => 'Sedang Dikirim','selesai' => 'Pesanan Selesai','dibatalkan' => 'Dibatalkan'];
$s  = $order['status'];
$potongan = $isCancelledByAdmin ? 0 : ($order['total'] - $refundAmt);
$persen   = $isCancelledByAdmin ? '100%' : '85%';
$cancelLabel = $isCancelledByAdmin ? 'Admin Cancel' : 'Customer Cancel';
$hasRefund   = $refundAmt > 0 && ($isCancelledByAdmin || ($sudahBayar && !$isCOD));
?>
<div class="od-card dash-reveal delay-2">
    <div class="od-card-head">
        <div class="od-card-title"><i class="bi bi-activity"></i>Status Pesanan</div>
        <span class="sch <?= $sc[$s] ?? '' ?>">
            <i class="bi <?= $si[$s] ?? 'bi-circle' ?>"></i><?= $sl[$s] ?? ucfirst($s) ?>
        </span>
    </div>
    <div class="od-card-body">

    <?php if ($isCancelledByCustomer || $isCancelledByAdmin): ?>
        <!-- Cancel info -->
        <div class="cancel-box <?= $isCancelledByAdmin ? 'cb--admin' : 'cb--customer' ?>">
            <div class="cancel-box-icon"><?= $isCancelledByAdmin ? '🏪' : '🙍' ?></div>
            <div class="cb-who <?= $isCancelledByAdmin ? 'cb-who--admin' : 'cb-who--customer' ?>">
                <?= $isCancelledByAdmin ? '🏪 Dibatalkan oleh Admin Toko' : '❌ Dibatalkan oleh Customer' ?>
            </div>
            <div class="cb-reason"><strong>Alasan:</strong> <?= esc($order['cancel_reason'] ?? 'Tidak ada keterangan') ?></div>
            <?php if (!empty($order['cancel_note'])): ?>
                <div class="cb-meta">📝 <?= esc($order['cancel_note']) ?></div>
            <?php endif; ?>
            <div class="cb-meta">⏰ <?= date('d F Y, H:i', strtotime($order['cancelled_at'] ?? $order['updated_at'])) ?></div>
        </div>

        <?php if ($hasRefund): ?>

            <?php if ($refundStatus === 'pending_refund' && !$rekSudahDiisi): ?>
            <!-- Waiting for rekening -->
            <div class="rf-box rf-box--sky">
                <div class="rf-box-head">
                    <div class="rf-box-title" style="color:#0284C7">
                        <i class="bi bi-cash-coin"></i>Refund <?= $persen ?> — <?= $cancelLabel ?>
                    </div>
                    <span class="rf-badge" style="background:#E0F2FE;color:#0284C7;border-color:#7DD3FC">
                        <i class="bi bi-hourglass-split"></i> Menunggu Rekening
                    </span>
                </div>
                <div class="rf-box-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <table class="rf-table">
                                <tr><td style="color:var(--muted)">Total pesanan</td><td class="rt-val">Rp <?= number_format($order['total'], 0, ',', '.') ?></td></tr>
                                <?php if ($isCancelledByCustomer): ?>
                                <tr><td style="color:#C62828">Potongan admin (15%)</td><td class="rt-val" style="color:#C62828">− Rp <?= number_format($potongan, 0, ',', '.') ?></td></tr>
                                <?php else: ?>
                                <tr><td style="color:#15803D">Persentase refund</td><td class="rt-val" style="color:#15803D">100%</td></tr>
                                <?php endif; ?>
                                <tr class="rf-div rf-total"><td style="color:#15803D">💰 Refund (<?= $persen ?>)</td><td class="rt-val" style="color:#15803D">Rp <?= number_format($refundAmt, 0, ',', '.') ?></td></tr>
                            </table>
                            <div class="rf-note rf-note--sky">
                                <i class="bi bi-info-circle-fill flex-shrink-0"></i>
                                <?= $isCancelledByAdmin ? 'Refund 100% — tidak ada potongan.' : 'Refund 85% — dipotong biaya admin 15%.' ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="wait-box">
                                <div class="wait-pulse">⏳</div>
                                <div class="wait-title">Menunggu Customer Isi Rekening</div>
                                <p class="wait-sub">Link form dikirim via WhatsApp.<br>Refresh untuk cek status terbaru.</p>
                                <?php if ($refundToken): ?>
                                    <button class="btn-copy-link" id="btnCopyLink"
                                            onclick="copyLink('<?= base_url('refund/form/'.$refundToken) ?>')">
                                        <i class="bi bi-clipboard"></i> Salin Link Form
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="od-inf od-inf--sky">
                        <i class="bi bi-info-circle-fill flex-shrink-0"></i>
                        Tombol proses refund muncul setelah customer mengisi data rekening.
                    </div>
                </div>
            </div>

            <?php elseif ($refundStatus === 'pending_refund' && $rekSudahDiisi): ?>
            <!-- Ready to process — kzrConfirm dengan callback, bukan alert() -->
            <div class="rf-box rf-box--amber">
                <div class="rf-box-head">
                    <div class="rf-box-title" style="color:#B45309">
                        <i class="bi bi-cash-coin"></i>Refund <?= $persen ?> — Siap Diproses
                    </div>
                    <span class="rf-badge" style="background:#FFFBEB;color:#B45309;border-color:#FDE68A">
                        <i class="bi bi-exclamation-circle-fill"></i> Siap Diproses
                    </span>
                </div>
                <div class="rf-box-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <table class="rf-table">
                                <tr><td style="color:var(--muted)">Total pesanan</td><td class="rt-val">Rp <?= number_format($order['total'], 0, ',', '.') ?></td></tr>
                                <?php if ($isCancelledByCustomer): ?>
                                <tr><td style="color:#C62828">Potongan admin (15%)</td><td class="rt-val" style="color:#C62828">− Rp <?= number_format($potongan, 0, ',', '.') ?></td></tr>
                                <?php endif; ?>
                                <tr class="rf-div rf-total"><td style="color:#15803D">💰 Refund (<?= $persen ?>)</td><td class="rt-val" style="color:#15803D">Rp <?= number_format($refundAmt, 0, ',', '.') ?></td></tr>
                            </table>
                            <div class="rf-note rf-note--green">
                                <i class="bi bi-check-circle-fill flex-shrink-0"></i>
                                Rekening diisi: <?= !empty($order['refund_rek_submitted_at']) ? date('d F Y, H:i', strtotime($order['refund_rek_submitted_at'])) : '—' ?>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bank-card bank-card--green">
                                <div class="bank-lbl"><i class="bi bi-bank"></i>Rekening Tujuan Refund</div>
                                <div class="bank-name"><?= esc($order['refund_nama']) ?></div>
                                <div class="bank-bank"><?= esc($order['refund_bank']) ?></div>
                                <div class="bank-num"><?= esc($order['refund_no_rek']) ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden forms untuk refund action — submit via kzrConfirm callback -->
                    <form id="fmRfOk" action="<?= base_url('admin/orders/status/'.$order['id']) ?>"
                          method="post" style="display:none">
                        <?= csrf_field() ?>
                        <input type="hidden" name="tanggal" value="<?= date('Y-m-d', strtotime($order['created_at'])) ?>">
                        <input type="hidden" name="status" value="dibatalkan">
                        <input type="hidden" name="refund_action" value="refunded">
                    </form>
                    <form id="fmRfRej" action="<?= base_url('admin/orders/status/'.$order['id']) ?>"
                          method="post" style="display:none">
                        <?= csrf_field() ?>
                        <input type="hidden" name="tanggal" value="<?= date('Y-m-d', strtotime($order['created_at'])) ?>">
                        <input type="hidden" name="status" value="dibatalkan">
                        <input type="hidden" name="refund_action" value="rejected">
                    </form>

                    <!-- FIXED: pakai kzrConfirm + callback, bukan alert/confirm browser -->
                    <div class="rf-actions">
                        <button type="button" class="btn-rf-ok" id="btnRfOk">
                            <i class="bi bi-check-circle-fill"></i> Refund Sudah Dikirim
                        </button>
                        <button type="button" class="btn-rf-rej" id="btnRfRej">
                            <i class="bi bi-x-circle-fill"></i> Tolak Refund
                        </button>
                    </div>
                    <div class="rf-warn">
                        <i class="bi bi-info-circle-fill flex-shrink-0" style="color:#B45309"></i>
                        Klik <strong>"Refund Sudah Dikirim"</strong> hanya setelah transfer berhasil ke rekening di atas.
                    </div>
                </div>
            </div>

            <?php elseif ($refundStatus === 'refunded'): ?>
            <!-- Refunded -->
            <div class="rf-box rf-box--green">
                <div class="rf-box-head">
                    <div class="rf-box-title" style="color:#15803D">
                        <i class="bi bi-cash-coin"></i>Refund <?= $persen ?> — <?= $cancelLabel ?>
                    </div>
                    <span class="rf-badge" style="background:#DCFCE7;color:#15803D;border-color:#86EFAC">
                        <i class="bi bi-check-circle-fill"></i> Refund Berhasil
                    </span>
                </div>
                <div class="rf-box-body">
                    <div class="rf-hero">
                        <div class="rf-hero-emoji">✅</div>
                        <div class="rf-hero-title" style="color:#15803D">REFUND TELAH DIKIRIMKAN</div>
                        <div class="rf-hero-sub">Dana sudah ditransfer ke rekening customer</div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <table class="rf-table">
                                <tr><td style="color:var(--muted)">Total pesanan</td><td class="rt-val">Rp <?= number_format($order['total'], 0, ',', '.') ?></td></tr>
                                <?php if ($isCancelledByCustomer): ?>
                                <tr><td style="color:#C62828">Potongan admin (15%)</td><td class="rt-val" style="color:#C62828">− Rp <?= number_format($potongan, 0, ',', '.') ?></td></tr>
                                <?php endif; ?>
                                <tr class="rf-div rf-total"><td style="color:#15803D">Refund (<?= $persen ?>)</td><td class="rt-val" style="color:#15803D">Rp <?= number_format($refundAmt, 0, ',', '.') ?></td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="bank-card bank-card--green">
                                <div class="bank-lbl"><i class="bi bi-bank"></i>Dikirim ke Rekening</div>
                                <div class="bank-name"><?= esc($order['refund_nama'] ?? '—') ?></div>
                                <div class="bank-bank"><?= esc($order['refund_bank'] ?? '—') ?></div>
                                <div class="bank-num"><?= esc($order['refund_no_rek'] ?? '—') ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="rf-tl">
                        <div class="tl-label-row"><i class="bi bi-clock-history"></i>Timeline Proses Refund</div>
                        <div class="tl-node">
                            <div class="tl-lbl"><?= $cancelLabel ?></div>
                            <div class="tl-date"><?= date('d/m/Y', strtotime($order['cancelled_at'] ?? $order['created_at'])) ?></div>
                            <div class="tl-time"><?= date('H:i', strtotime($order['cancelled_at'] ?? $order['created_at'])) ?></div>
                        </div>
                        <div class="tl-arrow"><i class="bi bi-arrow-right-short"></i></div>
                        <div class="tl-node">
                            <div class="tl-lbl">Rekening Diisi</div>
                            <div class="tl-date"><?= !empty($order['refund_rek_submitted_at']) ? date('d/m/Y', strtotime($order['refund_rek_submitted_at'])) : '—' ?></div>
                            <div class="tl-time"><?= !empty($order['refund_rek_submitted_at']) ? date('H:i', strtotime($order['refund_rek_submitted_at'])) : '' ?></div>
                        </div>
                        <div class="tl-arrow"><i class="bi bi-arrow-right-short"></i></div>
                        <div class="tl-node tl-done">
                            <div class="tl-lbl">✅ Refund Selesai</div>
                            <div class="tl-date"><?= !empty($order['refunded_at']) ? date('d/m/Y H:i', strtotime($order['refunded_at'])) : date('d/m/Y H:i') ?></div>
                        </div>
                    </div>
                    <div class="done-row done-row--green">
                        <div class="done-emoji">✅</div>
                        <div>
                            <div class="done-title" style="color:#15803D">Refund Berhasil Dikirim</div>
                            <div class="done-sub">Rp <?= number_format($refundAmt, 0, ',', '.') ?> telah ditransfer</div>
                            <?php if (!empty($order['refunded_at'])): ?>
                                <div class="done-sub">📅 <?= date('d F Y, H:i', strtotime($order['refunded_at'])) ?> WIB</div>
                            <?php endif; ?>
                            <div class="done-sub"><i class="bi bi-whatsapp" style="color:#25D366"></i> Notifikasi WA terkirim ke customer</div>
                        </div>
                    </div>
                </div>
            </div>

            <?php elseif ($refundStatus === 'rejected'): ?>
            <div class="rf-box rf-box--red">
                <div class="rf-box-head">
                    <div class="rf-box-title" style="color:#C62828">
                        <i class="bi bi-cash-coin"></i>Refund <?= $persen ?> — <?= $cancelLabel ?>
                    </div>
                    <span class="rf-badge" style="background:#FEE2E2;color:#C62828;border-color:#FECACA">
                        <i class="bi bi-x-circle-fill"></i> Refund Ditolak
                    </span>
                </div>
                <div class="rf-box-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <table class="rf-table">
                                <tr><td style="color:var(--muted)">Total pesanan</td><td class="rt-val">Rp <?= number_format($order['total'], 0, ',', '.') ?></td></tr>
                                <?php if ($isCancelledByCustomer): ?>
                                <tr><td style="color:#C62828">Potongan admin (15%)</td><td class="rt-val" style="color:#C62828">− Rp <?= number_format($potongan, 0, ',', '.') ?></td></tr>
                                <?php endif; ?>
                                <tr class="rf-div rf-total"><td style="color:#C62828">Refund ditolak</td><td class="rt-val" style="color:#C62828">Rp <?= number_format($refundAmt, 0, ',', '.') ?></td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="bank-card bank-card--red">
                                <div class="bank-lbl"><i class="bi bi-bank"></i>Rekening (Ditolak)</div>
                                <div class="bank-name"><?= esc($order['refund_nama'] ?? '—') ?></div>
                                <div class="bank-bank"><?= esc($order['refund_bank'] ?? '—') ?></div>
                                <div class="bank-num"><?= esc($order['refund_no_rek'] ?? '—') ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="done-row done-row--red">
                        <div class="done-emoji">❌</div>
                        <div>
                            <div class="done-title" style="color:#C62828">Refund Ditolak oleh Admin</div>
                            <div class="done-sub">Rp <?= number_format($refundAmt, 0, ',', '.') ?> tidak diproses</div>
                            <?php if (!empty($order['rejected_at'])): ?>
                                <div class="done-sub">📅 <?= date('d F Y, H:i', strtotime($order['rejected_at'])) ?></div>
                            <?php endif; ?>
                            <div class="done-sub"><i class="bi bi-whatsapp" style="color:#25D366"></i> Customer sudah diberitahu via WA</div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        <?php else: ?>
            <div class="no-rf">
                <i class="bi bi-info-circle" style="font-size:1.1rem"></i>
                <span>
                    <strong>Tidak ada refund</strong> —
                    <?= $isCOD ? 'Pesanan COD (bayar di tempat)' : 'Pesanan belum dibayar' ?> saat dibatalkan.
                </span>
            </div>
        <?php endif; ?>

    <?php elseif ($isLocked): ?>
        <div class="locked-box">
            <i class="bi bi-lock-fill"></i>
            Pesanan sudah <strong><?= ucfirst($order['status']) ?></strong> dan tidak dapat diubah.
        </div>

    <?php else: ?>
        <form action="<?= base_url('admin/orders/status/'.$order['id']) ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="tanggal" value="<?= date('Y-m-d', strtotime($order['created_at'])) ?>">
            <div class="status-form">
                <select name="status" class="status-select">
                    <?php foreach (['pending' => 'Menunggu Konfirmasi','dibayar' => 'Sudah Dibayar','diproses' => 'Sedang Diproses','dikirim' => 'Sedang Dikirim','selesai' => 'Pesanan Selesai'] as $val => $lbl): ?>
                        <option value="<?= $val ?>" <?= $order['status'] === $val ? 'selected' : '' ?>>
                            <?= $lbl ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-admin-gold">
                    <i class="bi bi-save"></i> Simpan Status
                </button>
            </div>
        </form>

        <?php if ($canAdminCancel): ?>
        <button type="button" class="btn-admin-cancel" id="btnOpenCancelModal">
            <i class="bi bi-x-circle-fill"></i> Batalkan Pesanan
            <?php if ($sudahBayar && !$isCOD): ?>
                <span class="note">(kirim link rekening via WA — refund 100%)</span>
            <?php else: ?>
                <span class="note">(belum bayar / COD — tidak ada refund)</span>
            <?php endif; ?>
        </button>
        <?php elseif (in_array($order['status'], ['diproses','dikirim'])): ?>
        <div class="locked-box" style="margin-top:12px">
            <i class="bi bi-lock-fill"></i>
            Pesanan <strong><?= ucfirst($order['status']) ?></strong> tidak dapat dibatalkan.
        </div>
        <?php endif; ?>
    <?php endif; ?>

    </div>
</div>

<!-- ════════════ CARD 3 — ITEM PESANAN ════════════ -->
<div class="od-card dash-reveal delay-3">
    <div class="od-card-head">
        <div class="od-card-title"><i class="bi bi-bag-fill"></i>Item Pesanan</div>
        <span style="font-size:12px;color:var(--muted);font-weight:600;font-family:var(--ff-body)">
            <?= count($items) ?> produk · <?= array_sum(array_column($items, 'qty')) ?> unit
        </span>
    </div>
    <div style="overflow-x:auto">
        <table class="items-table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th style="text-align:center;width:130px">Harga</th>
                    <th style="text-align:center;width:80px">Qty</th>
                    <th style="text-align:right;width:150px">Subtotal</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td style="font-weight:600"><?= esc($item['nama_produk']) ?></td>
                    <td style="text-align:center">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                    <td style="text-align:center"><?= $item['qty'] ?> pcs</td>
                    <td style="text-align:right;font-weight:700">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align:right;color:var(--muted)">Ongkir</td>
                    <td style="text-align:right">Rp <?= number_format($order['ongkir'] ?? 0, 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align:right">Total</td>
                    <td style="text-align:right" class="items-total">
                        Rp <?= number_format($order['total'], 0, ',', '.') ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

</div><!-- /od-wrap -->

<!-- ════════════ CANCEL MODAL ════════════ -->
<?php if ($canAdminCancel): ?>
<div class="cancel-modal-overlay" id="cancelModalOverlay">
    <div class="cancel-modal-box">
        <div class="cm-head">
            <div class="cm-head-icon"><i class="bi bi-x-circle-fill"></i></div>
            <div class="cm-head-title">Batalkan Pesanan (Admin)</div>
        </div>
        <form action="<?= base_url('admin/orders/status/'.$order['id']) ?>" method="post" id="fmCancelAdmin">
            <?= csrf_field() ?>
            <input type="hidden" name="status" value="dibatalkan">
            <input type="hidden" name="tanggal" value="<?= date('Y-m-d', strtotime($order['created_at'])) ?>">
            <div class="cm-body">
                <?php if ($sudahBayar && !$isCOD): ?>
                    <div class="cm-info cm-info--blue">
                        <i class="bi bi-info-circle-fill flex-shrink-0 mt-1"></i>
                        <div><strong>Info Refund 100%</strong><br>Customer sudah membayar <strong>Rp <?= number_format($order['total'], 0, ',', '.') ?></strong>. Sistem akan otomatis mengirim link form rekening via WhatsApp. <strong>Tidak ada potongan (refund 100%).</strong></div>
                    </div>
                <?php elseif ($isCOD): ?>
                    <div class="cm-info cm-info--amber">
                        <i class="bi bi-info-circle-fill flex-shrink-0 mt-1"></i>
                        <div>Pesanan COD. <strong>Tidak ada refund</strong> yang diproses.</div>
                    </div>
                <?php else: ?>
                    <div class="cm-info cm-info--green">
                        <i class="bi bi-info-circle-fill flex-shrink-0 mt-1"></i>
                        <div>Customer belum membayar. <strong>Tidak ada refund</strong> yang diproses.</div>
                    </div>
                <?php endif; ?>
                <div class="mb-3">
                    <label class="cm-label">Alasan Pembatalan <span class="cm-req">*</span></label>
                    <select name="cancel_reason" class="cm-select" required>
                        <option value="">— Pilih Alasan —</option>
                        <option value="Stok habis">Stok habis</option>
                        <option value="Customer tidak merespon">Customer tidak merespon</option>
                        <option value="Alamat tidak valid">Alamat tidak valid</option>
                        <option value="Pembayaran tidak valid">Pembayaran tidak valid</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="cm-label">
                        Keterangan Tambahan
                        <span style="text-transform:none;letter-spacing:0;font-weight:500;color:var(--muted)">(opsional)</span>
                    </label>
                    <textarea name="cancel_note" class="cm-textarea" rows="3"
                              placeholder="Keterangan tambahan jika diperlukan..."></textarea>
                </div>
            </div>
            <div class="cm-footer">
                <button type="button" class="btn-admin-outline" id="btnCloseCancelModal">Batal</button>
                <button type="submit" class="btn-admin-primary" style="background:#C62828">
                    <i class="bi bi-x-circle"></i> Ya, Batalkan
                </button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
/* ════════════════════════════════════════
   ORDER DETAIL SCRIPT
   Semua konfirmasi pakai kzrConfirm() dari layout.
   Tidak ada alert() / confirm() browser.
════════════════════════════════════════ */

/* ── Cancel modal (pakai modal custom karena butuh form+dropdown) ── */
<?php if ($canAdminCancel): ?>
document.getElementById('btnOpenCancelModal').addEventListener('click', function(){
    document.getElementById('cancelModalOverlay').classList.add('show');
    document.body.style.overflow = 'hidden';
});
document.getElementById('btnCloseCancelModal').addEventListener('click', closeCancelModal);
document.getElementById('cancelModalOverlay').addEventListener('click', function(e){
    if(e.target === this) closeCancelModal();
});
document.addEventListener('keydown', function(e){
    if(e.key === 'Escape' && document.getElementById('cancelModalOverlay').classList.contains('show')){
        closeCancelModal();
    }
});
function closeCancelModal(){
    document.getElementById('cancelModalOverlay').classList.remove('show');
    document.body.style.overflow = '';
}
<?php endif; ?>

/* ── Refund action — kzrConfirm dengan callback ── */
var btnRfOk  = document.getElementById('btnRfOk');
var btnRfRej = document.getElementById('btnRfRej');

if(btnRfOk){
    btnRfOk.addEventListener('click', function(){
        kzrConfirm(
            'Konfirmasi Refund Berhasil',
            'Pastikan transfer Rp <?= number_format($refundAmt, 0, ',', '.') ?> ke <?= addslashes($order['refund_bank'] ?? '') ?> No. <?= addslashes($order['refund_no_rek'] ?? '') ?> a/n <?= addslashes($order['refund_nama'] ?? '') ?> sudah berhasil sebelum konfirmasi.',
            null,
            'Ya, Sudah Transfer',
            'success',
            function(){ document.getElementById('fmRfOk').submit(); }
        );
    });
}
if(btnRfRej){
    btnRfRej.addEventListener('click', function(){
        kzrConfirm(
            'Tolak Refund',
            'Tolak refund ini? Customer akan mendapat notifikasi bahwa refund ditolak.',
            null,
            'Ya, Tolak Refund',
            'danger',
            function(){ document.getElementById('fmRfRej').submit(); }
        );
    });
}

/* ── Copy link ── */
function copyLink(url){
    navigator.clipboard.writeText(url).then(function(){
        var btn = document.getElementById('btnCopyLink');
        if(!btn) return;
        btn.classList.add('copied');
        btn.innerHTML = '<i class="bi bi-check-lg"></i> Link Tersalin!';
        setTimeout(function(){
            btn.classList.remove('copied');
            btn.innerHTML = '<i class="bi bi-clipboard"></i> Salin Link Form';
        }, 2500);
    }).catch(function(){ prompt('Salin link berikut:', url); });
}
</script>

<?= $this->endSection() ?>
