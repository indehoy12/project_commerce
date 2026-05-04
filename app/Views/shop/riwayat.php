<?php $this->extend('layouts/shop') ?>
<?php $this->section('content') ?>

<style>
/* ── RIWAYAT PAGE — selaras White Luxury Theme ── */
.success-wrap { max-width: 860px; margin: 0 auto; padding: 32px 14px 72px; }

/* Page Header */
.page-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
.page-title {
    font-family: var(--ff-display,'Cormorant Garamond',serif);
    font-size: 1.8rem; font-weight: 700; color: var(--ink-dk);
    display: flex; align-items: center; gap: 8px;
}
.btn-back-shop {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--white); border: 1px solid var(--smoke);
    color: var(--muted); border-radius: var(--r-xs);
    padding: 8px 18px; font-size: 12px; font-weight: 600;
    text-decoration: none; transition: all .22s; letter-spacing: .4px;
    font-family: var(--ff-body,sans-serif);
}
.btn-back-shop:hover { border-color: var(--gold); color: var(--gold-dk); transform: translateY(-1px); }

/* Search bar */
.search-bar {
    background: var(--white); border: 1px solid var(--smoke);
    border-radius: 8px; padding: 8px 14px;
    display: flex; gap: 10px; align-items: center;
    margin-bottom: 16px; transition: border-color .2s;
}
.search-bar:focus-within { border-color: var(--gold); }
.search-bar input {
    flex: 1; border: none; outline: none; font-size: 13px;
    color: var(--ink-dk); background: transparent;
    font-family: var(--ff-body,sans-serif);
}
.search-bar input::placeholder { color: #C4C0B8; }
.search-bar button {
    background: var(--ink-dk); border: none; color: var(--white);
    padding: 8px 18px; border-radius: var(--r-xs);
    font-size: 12px; font-weight: 600; cursor: pointer;
    font-family: var(--ff-body,sans-serif); letter-spacing: .4px;
    transition: all .22s;
}
.search-bar button:hover { background: var(--c-800); transform: translateY(-1px); }

/* Tab bar */
.tab-bar-wrap {
    background: var(--white); border-radius: 12px;
    border: 1px solid var(--smoke); overflow: hidden; margin-bottom: 20px;
}
.tab-bar { display: flex; overflow-x: auto; scrollbar-width: none; }
.tab-bar::-webkit-scrollbar { display: none; }
.tab-item {
    flex: 1; min-width: 86px; padding: 12px 8px; text-align: center;
    font-size: 12px; font-weight: 600; color: var(--muted);
    cursor: pointer; border-bottom: 2px solid transparent;
    white-space: nowrap; transition: all .2s; text-decoration: none;
    letter-spacing: .3px; font-family: var(--ff-body,sans-serif);
}
.tab-item:hover { color: var(--ink-dk); background: var(--c-50); }
.tab-item.active { color: var(--gold); border-bottom-color: var(--gold); background: #FFFBF5; }
.tab-badge {
    display: inline-flex; align-items: center; justify-content: center;
    background: var(--gold); color: var(--white);
    border-radius: 20px; font-size: 10px; min-width: 18px;
    height: 18px; padding: 0 5px; margin-left: 5px; font-weight: 700;
}

/* Order Card */
.order-card {
    background: var(--white); border-radius: 16px;
    border: 1px solid var(--smoke); margin-bottom: 16px;
    overflow: hidden; transition: box-shadow .2s, border-color .2s;
}
.order-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,.06); border-color: var(--gold); }

/* Card Head */
.order-card-head {
    display: flex; justify-content: space-between; align-items: center;
    padding: 14px 18px; border-bottom: 1px solid var(--smoke);
    background: var(--c-50); gap: 10px;
}
.shop-info { display: flex; align-items: center; gap: 8px; }
.shop-icon {
    width: 32px; height: 32px; border-radius: 8px;
    background: var(--ink-dk); display: flex; align-items: center;
    justify-content: center; flex-shrink: 0;
}
.shop-icon i { color: var(--gold); font-size: 14px; }
.shop-name-text { font-size: 13px; font-weight: 700; color: var(--ink-dk); }

/* Status Badge */
.status-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 12px; border-radius: 20px;
    font-size: 11px; font-weight: 700; letter-spacing: .3px;
}
.status-pending    { background: #FEF3C7; color: #B45309; }
.status-dibayar    { background: #EFF6FF; color: #2563EB; }
.status-diproses   { background: #FFF7ED; color: #9A3412; }
.status-dikirim    { background: #F0F9FF; color: #0284C7; }
.status-selesai    { background: #F0FDF4; color: #16A34A; }
.status-dibatalkan { background: #FEF2F2; color: #DC2626; }

/* Meta */
.order-meta-row { padding: 10px 18px 4px; }
.order-kode { font-size: 11px; color: var(--muted); }
.order-kode strong { font-family: monospace; color: var(--ink-dk); font-weight: 700; font-size: 12px; }
.order-date { font-size: 10px; color: #C4C0B8; margin-top: 3px; }

/* Product Row */
.product-row { display: flex; gap: 12px; padding: 12px 18px; align-items: flex-start; }
.product-row + .product-row { border-top: 1px dashed var(--smoke); }
.product-thumb {
    width: 60px; height: 60px; border-radius: 8px;
    border: 1px solid var(--smoke); overflow: hidden; flex-shrink: 0;
    background: var(--c-50); display: flex; align-items: center; justify-content: center;
}
.product-thumb img { width: 100%; height: 100%; object-fit: cover; }
.product-info { flex: 1; min-width: 0; }
.product-title {
    font-size: 13px; font-weight: 700; margin-bottom: 4px;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--ink-dk);
}
.product-meta  { font-size: 11px; color: var(--muted); margin-bottom: 2px; }
.product-qty   { font-size: 11px; color: var(--muted); }
.product-price {
    font-family: var(--ff-display,'Cormorant Garamond',serif);
    font-size: 14px; font-weight: 700; color: var(--ink-dk);
    white-space: nowrap; margin-left: auto; padding-left: 8px;
}

/* Toggle More */
.toggle-more { margin: 0 18px 8px; display: inline-flex; align-items: center; gap: 6px; font-size: 11px; color: var(--muted); cursor: pointer; }
.toggle-more-badge {
    background: var(--gold-pale); border: 1px solid rgba(184,150,62,.25);
    border-radius: 20px; padding: 3px 12px; color: var(--gold-dk);
    font-weight: 700; font-size: 11px; transition: all .2s;
}
.toggle-more:hover .toggle-more-badge { background: #E8DCC8; transform: translateY(-1px); }

/* Total */
.order-total-row {
    display: flex; justify-content: flex-end; align-items: center;
    padding: 12px 18px; border-top: 1px solid var(--smoke);
    background: var(--c-50); gap: 10px;
}
.total-label { font-size: 11px; font-weight: 600; color: var(--muted); letter-spacing: .5px; text-transform: uppercase; }
.total-value { font-family: var(--ff-display,'Cormorant Garamond',serif); font-size: 1.1rem; font-weight: 800; color: var(--gold); }

/* Tracking */
.tracking-section {
    margin: 0 18px 14px; background: var(--c-50);
    border-radius: 8px; border: 1px solid var(--smoke); padding: 14px 16px;
}
.tracking-title {
    font-size: 10px; font-weight: 700; color: var(--ink-dk);
    text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px;
    display: flex; align-items: center; gap: 6px;
}
.tracking-title i { color: var(--gold); font-size: 12px; }
.timeline-item { display: flex; gap: 12px; position: relative; padding-bottom: 12px; }
.timeline-item:last-child { padding-bottom: 0; }
.timeline-left { display: flex; flex-direction: column; align-items: center; width: 18px; flex-shrink: 0; }
.timeline-dot  { width: 10px; height: 10px; border-radius: 50%; border: 2px solid #D8D4CC; background: var(--white); flex-shrink: 0; }
.timeline-dot.done      { background: var(--gold); border-color: var(--gold); }
.timeline-dot.active    { background: var(--ink-dk); border-color: var(--ink-dk); box-shadow: 0 0 0 3px rgba(28,26,22,.1); }
.timeline-dot.cancelled { background: #DC2626; border-color: #DC2626; }
.timeline-line { flex: 1; width: 2px; background: var(--smoke); margin-top: 4px; min-height: 10px; }
.timeline-line.done-line { background: var(--gold); }
.timeline-content { flex: 1; }
.timeline-label { font-size: 11px; font-weight: 600; color: var(--ink-dk); margin-bottom: 2px; }
.timeline-label.active-label    { color: var(--gold); font-weight: 800; }
.timeline-label.cancelled-label { color: #DC2626; }
.timeline-label.muted-label     { color: #C4C0B8; }
.timeline-time { font-size: 9px; color: var(--muted); }

/* Cancel Strip */
.cancel-strip { margin: 0 18px 12px; border-radius: 8px; overflow: hidden; position: relative; padding: 12px 14px 12px 48px; }
.cancel-strip::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; }
.cancel-strip.by-admin    { background: #FFFBEB; border: 1px solid #FDE68A; }
.cancel-strip.by-admin::before    { background: #F59E0B; }
.cancel-strip.by-customer { background: #FEF2F2; border: 1px solid #FECACA; }
.cancel-strip.by-customer::before { background: #DC2626; }
.cs-icon  { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-size: 18px; line-height: 1; }
.cs-who   { font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 3px; }
.cs-who.admin    { color: #F59E0B; }
.cs-who.customer { color: #DC2626; }
.cs-reason { font-size: 11px; font-weight: 600; color: var(--ink-dk); }
.cs-meta   { font-size: 9px; color: var(--muted); margin-top: 3px; }

/* Refund Mini */
.refund-mini {
    margin: 0 18px 12px; border-radius: 8px; padding: 10px 14px;
    display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;
}
.refund-mini.sky    { background: #F0F9FF; border: 1px solid #BAE6FD; }
.refund-mini.amber  { background: #FFFBEB; border: 1px solid #FDE68A; }
.refund-mini.green  { background: #F0FDF4; border: 1px solid #BBF7D0; }
.refund-mini.red    { background: #FEF2F2; border: 1px solid #FECACA; }
.rm-left { display: flex; align-items: center; gap: 8px; }
.rm-icon { font-size: 18px; line-height: 1; }
.rm-label { font-size: 11px; font-weight: 700; }
.rm-sub   { font-size: 9px; margin-top: 2px; opacity: .8; }
.rm-amt   { font-family: var(--ff-display,'Cormorant Garamond',serif); font-size: 14px; font-weight: 800; white-space: nowrap; }

/* Rating Section */
.rating-section {
    margin: 0 18px 14px; padding: 14px 16px;
    background: #FFFBF5; border-radius: 8px; border: 1px solid rgba(184,150,62,.25);
}
.rating-section-title {
    font-size: 10px; font-weight: 700; color: var(--ink-dk); margin-bottom: 12px;
    display: flex; align-items: center; gap: 6px;
    text-transform: uppercase; letter-spacing: 1px;
}
.rating-product-item { display: flex; align-items: center; gap: 12px; padding: 8px 0; flex-wrap: wrap; }
.rating-product-item + .rating-product-item { border-top: 1px solid rgba(184,150,62,.2); }
.rating-product-name { flex: 1; font-size: 12px; font-weight: 600; min-width: 120px; color: var(--ink-dk); }
.star-row { display: flex; gap: 3px; }
.star-btn {
    font-size: 20px; cursor: pointer; color: #D8D4CC;
    background: none; border: none; padding: 2px;
    transition: all .1s; line-height: 1;
}
.star-btn.lit { color: #F59E0B; }
.star-btn:hover { transform: scale(1.15); }
.btn-kirim-ulasan {
    background: var(--ink-dk); color: var(--white); border: none;
    padding: 8px 18px; border-radius: var(--r-xs);
    font-size: 11px; font-weight: 700; cursor: pointer; margin-top: 10px;
    transition: all .22s; letter-spacing: .4px; font-family: var(--ff-body,sans-serif);
}
.btn-kirim-ulasan:hover { background: var(--c-800); transform: translateY(-1px); }
.btn-kirim-ulasan:disabled { opacity: .55; cursor: not-allowed; transform: none; }
.ulasan-done { font-size: 11px; color: #16A34A; font-weight: 700; display: flex; align-items: center; gap: 5px; white-space: nowrap; }
.komentar-area {
    width: 100%; border: 1px solid var(--smoke); border-radius: 6px;
    padding: 8px 12px; font-size: 11px; font-family: var(--ff-body,sans-serif);
    resize: none; background: var(--white); margin-top: 10px;
    transition: border-color .2s; outline: none; color: var(--ink-dk);
}
.komentar-area:focus { border-color: var(--gold); }

/* Action Row */
.action-row { display: flex; gap: 10px; justify-content: flex-end; padding: 0 18px 16px; flex-wrap: wrap; }
.btn-action {
    padding: 8px 18px; border-radius: var(--r-xs); font-size: 11px;
    font-weight: 700; cursor: pointer; border: none; transition: all .22s;
    text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
    letter-spacing: .4px; font-family: var(--ff-body,sans-serif);
}
.btn-primary-action { background: var(--ink-dk); color: var(--white); }
.btn-primary-action:hover { background: var(--c-800); transform: translateY(-1px); color: var(--white); }
.btn-outline-action { background: var(--white); color: var(--ink-dk); border: 1px solid var(--smoke); }
.btn-outline-action:hover { border-color: var(--gold); color: var(--gold-dk); transform: translateY(-1px); }
.btn-disabled-action { background: var(--c-100); color: #C4C0B8; cursor: not-allowed; border: 1px solid var(--smoke); }
.btn-danger-action { background: var(--white); color: #DC2626; border: 1px solid #FECACA; }
.btn-danger-action:hover { background: #DC2626; color: var(--white); transform: translateY(-1px); }
.btn-detail-action { background: var(--white); color: #2563EB; border: 1px solid #BFDBFE; }
.btn-detail-action:hover { background: #2563EB; color: var(--white); transform: translateY(-1px); }

/* Empty State */
.empty-state {
    text-align: center; padding: 60px 24px;
    background: var(--white); border-radius: 16px; border: 1px solid var(--smoke);
}
.empty-state-emoji { font-size: 64px; margin-bottom: 16px; line-height: 1; }
.empty-state h5 {
    font-family: var(--ff-display,'Cormorant Garamond',serif);
    font-size: 1.3rem; font-weight: 700; color: var(--ink-dk); margin-bottom: 10px;
}
.empty-state p { font-size: 12px; color: var(--muted); margin-bottom: 24px; }
.btn-shop {
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--ink-dk); color: var(--white); text-decoration: none;
    padding: 10px 28px; border-radius: var(--r-xs); font-weight: 700;
    font-size: 12px; transition: all .22s; letter-spacing: .4px;
    font-family: var(--ff-body,sans-serif);
}
.btn-shop:hover { background: var(--c-800); transform: translateY(-1px); color: var(--white); }

/* ── MODAL CUSTOM — selaras kzorAlertBox dari layout ── */
.modal-backdrop-custom {
    display: none; position: fixed; inset: 0;
    background: rgba(28,26,22,.6); backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px); z-index: 99999;
    align-items: center; justify-content: center; padding: 20px;
}
.modal-backdrop-custom.show { display: flex; }
.modal-box {
    background: var(--white); border-radius: 24px;
    padding: 0; max-width: 460px; width: 100%;
    box-shadow: 0 40px 90px rgba(28,26,22,.25);
    animation: modalPopIn .28s cubic-bezier(.34,1.56,.64,1) both;
    overflow: hidden; font-family: var(--ff-body,sans-serif);
}
@keyframes modalPopIn {
    from { opacity:0; transform:translateY(24px) scale(.96); }
    to   { opacity:1; transform:translateY(0)    scale(1); }
}
/* Strip warna di atas modal */
.modal-strip { height: 4px; width: 100%; }
.modal-strip.gold   { background: var(--gold); }
.modal-strip.danger { background: #EF4444; }
.modal-strip.ink    { background: var(--ink-dk); }
.modal-strip.green  { background: #22C55E; }
.modal-strip.amber  { background: #F59E0B; }

.modal-box-body { padding: 28px 28px 20px; }
.modal-box-emoji { font-size: 44px; text-align: center; margin-bottom: 12px; line-height: 1; }
.modal-box h5 {
    font-family: var(--ff-display,'Cormorant Garamond',serif);
    font-weight: 800; font-size: 1.2rem; color: var(--ink-dk);
    margin-bottom: 8px; text-align: center;
}
.modal-box p  { font-size: 12px; color: var(--muted); text-align: center; line-height: 1.6; margin: 0; }
.modal-box-footer {
    padding: 0 28px 24px; display: flex; gap: 10px;
}

/* Tombol modal — selaras layout */
.btn-modal-cancel {
    flex: 1; padding: 11px; border-radius: var(--r-xs);
    font-weight: 700; font-size: 12px; cursor: pointer;
    background: var(--white); border: 1px solid var(--smoke);
    color: var(--muted); transition: all .2s; letter-spacing: .4px;
    font-family: var(--ff-body,sans-serif);
}
.btn-modal-cancel:hover { border-color: var(--gold); color: var(--gold-dk); }
.btn-modal-confirm {
    flex: 1; padding: 11px; border-radius: var(--r-xs);
    font-weight: 700; font-size: 12px; cursor: pointer;
    background: var(--ink-dk); color: var(--white); border: none;
    transition: all .22s; letter-spacing: .4px;
    font-family: var(--ff-body,sans-serif);
}
.btn-modal-confirm:hover { background: var(--c-800); transform: translateY(-1px); }
.btn-modal-confirm.danger { background: #DC2626; }
.btn-modal-confirm.danger:hover { background: #B91C1C; }
.btn-modal-confirm.gold { background: var(--gold); }
.btn-modal-confirm.gold:hover { background: var(--gold-dk); }

/* Form fields dalam modal */
.m-field {
    width: 100%; padding: 10px 14px; border: 1px solid var(--smoke);
    border-radius: 6px; font-size: 12px; font-family: var(--ff-body,sans-serif);
    color: var(--ink-dk); background: var(--white); transition: border-color .2s;
    outline: none;
}
.m-field:focus { border-color: var(--gold); }
select.m-field { cursor: pointer; }
.m-err {
    display: none; background: #FEF2F2; border: 1px solid #FECACA;
    border-radius: 6px; padding: 10px 12px; margin-top: 10px;
    font-size: 11px; color: #DC2626;
}
.bank-fields-wrap {
    background: #F0FDF4; border: 1px solid #BBF7D0;
    border-radius: 10px; padding: 14px; margin-bottom: 4px;
}
.bank-fields-title {
    font-size: 9px; font-weight: 800; color: #16A34A;
    text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px;
    display: flex; align-items: center; gap: 6px;
}
.m-info-box {
    border-radius: 8px; padding: 12px 14px; margin-bottom: 14px;
    font-size: 11px; line-height: 1.5; display: flex; gap: 8px; align-items: flex-start;
}
.m-info-amber { background: #FFFBEB; border: 1px solid #FDE68A; color: #B45309; }
.m-info-sky   { background: #F0F9FF; border: 1px solid #BAE6FD; color: #0284C7; }
.m-breakdown  { background: var(--c-50); border: 1px solid var(--smoke); border-radius: 8px; padding: 12px 14px; margin-bottom: 14px; }
.m-br-row { display: flex; justify-content: space-between; font-size: 11px; padding: 5px 0; border-bottom: 1px solid rgba(0,0,0,.05); }
.m-br-row:last-child { border-bottom: none; }
.m-br-row.tot { border-top: 1px solid rgba(0,0,0,.1); border-bottom: none; padding-top: 8px; margin-top: 4px; }

.spinner-sm {
    width: 14px; height: 14px;
    border: 2px solid rgba(255,255,255,.35); border-top-color: var(--white);
    border-radius: 50%; animation: spin .7s linear infinite;
    display: inline-block; margin-right: 6px;
    vertical-align: middle;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* Responsive */
@media (max-width: 640px) {
    .success-wrap { padding: 20px 12px 60px; }
    .action-row { flex-wrap: wrap; }
    .btn-action { flex: 1; min-width: 110px; justify-content: center; }
    .modal-box { max-width: 95%; }
    .modal-box-body { padding: 22px 18px 16px; }
    .modal-box-footer { padding: 0 18px 20px; }
    .product-row { flex-wrap: wrap; }
    .product-price { margin-left: 70px; }
}
@media (max-width: 400px) {
    .tab-item { min-width: 70px; font-size: 11px; padding: 10px 6px; }
}
</style>

<div class="success-wrap">
    <div class="page-header">
        <h1 class="page-title">
            <i class="bi bi-clock-history" style="color:var(--gold)"></i> Pesanan Saya
        </h1>
        <a href="/shop" class="btn-back-shop">
            <i class="bi bi-shop"></i> Kembali ke Toko
        </a>
    </div>

    <!-- SEARCH -->
    <div class="search-bar">
        <i class="bi bi-search" style="color:#C4C0B8"></i>
        <input type="text" id="searchInput" placeholder="Cari nama produk atau kode pesanan..." oninput="filterOrders()">
        <button onclick="filterOrders()">Cari</button>
    </div>

    <!-- TAB BAR -->
    <div class="tab-bar-wrap">
        <div class="tab-bar">
            <?php
            $tabs = [
                'semua'      => 'Semua',
                'pending'    => 'Menunggu',
                'diproses'   => 'Diproses',
                'dikirim'    => 'Dikirim',
                'selesai'    => 'Selesai',
                'dibatalkan' => 'Dibatalkan',
            ];
foreach ($tabs as $key => $label):
    $isActive = ($activeTab === $key) ? 'active' : '';
    $badge = ($key !== 'semua' && !empty($counts[$key]))
           ? '<span class="tab-badge">' . $counts[$key] . '</span>' : '';
    ?>
            <a href="<?= base_url('shop/riwayat?tab=' . $key) ?>" class="tab-item <?= $isActive ?>">
                <?= $label . $badge ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ORDER LIST -->
    <div id="orderContainer">
        <?php
        $orderItemModel = new \App\Models\OrderItemModel();
$ratingModel    = new \App\Models\RatingModel();
$productModel   = new \App\Models\ProductModel();
$skuModel       = new \App\Models\ProductSkuModel();

$metode_label = [
    'cod'      => '💵 Bayar di Tempat (COD)',
    'transfer' => '🏦 Transfer Bank BCA',
    'ewallet'  => '📱 E-Wallet DANA',
];

if (empty($orders)):
    ?>
        <div class="empty-state">
            <div class="empty-state-emoji">📦</div>
            <h5>Belum Ada Pesanan</h5>
            <p><?= $activeTab === 'semua' ? 'Kamu belum pernah melakukan pembelian. Yuk mulai belanja!' : 'Tidak ada pesanan dengan status ini.' ?></p>
            <a href="/shop" class="btn-shop"><i class="bi bi-shop me-1"></i>Mulai Belanja</a>
        </div>
        <?php else: foreach ($orders as $order):

            $rawItems = $orderItemModel->where('order_id', $order['id'])->findAll();
            $items = [];
            foreach ($rawItems as $item) {
                $produk     = $productModel->find($item['product_id']);
                $gambarList = !empty($produk['gambar'])
                    ? \App\Models\ProductModel::decodeGambar($produk['gambar'])
                    : [];
                $item['gambar'] = $gambarList[0] ?? null;
                if (!empty($item['sku_id'])) {
                    $sku = $skuModel->find($item['sku_id']);
                    $item['variant_combination'] = $sku
                        ? json_decode((string)$sku['variant_combination'], true) : null;
                } else {
                    $item['variant_combination'] = null;
                }
                $items[] = $item;
            }

            $mainItems  = array_slice($items, 0, 2);
            $extraCount = count($items) - 2;
            $status     = $order['status'];

            $statusIcon = [
                'pending'    => 'bi-hourglass-split',
                'dibayar'    => 'bi-credit-card',
                'diproses'   => 'bi-gear',
                'dikirim'    => 'bi-truck',
                'selesai'    => 'bi-check-circle',
                'dibatalkan' => 'bi-x-circle',
            ];
            $statusLabel = [
                'pending'    => 'Menunggu Konfirmasi',
                'dibayar'    => 'Sudah Dibayar',
                'diproses'   => 'Sedang Diproses',
                'dikirim'    => 'Sedang Dikirim',
                'selesai'    => 'Pesanan Selesai',
                'dibatalkan' => 'Dibatalkan',
            ];

            $timelineSteps = [
                'pending'    => ['Pesanan Dibuat', 'Menunggu Konfirmasi Toko'],
                'dibayar'    => ['Pesanan Dibuat', 'Pembayaran Diterima', 'Menunggu Diproses'],
                'diproses'   => ['Pesanan Dibuat', 'Dikonfirmasi Toko', 'Sedang Dikemas'],
                'dikirim'    => ['Pesanan Dibuat', 'Dikonfirmasi Toko', 'Dikemas', 'Paket Dikirim', 'Dalam Perjalanan'],
                'selesai'    => ['Pesanan Dibuat', 'Dikonfirmasi Toko', 'Dikemas', 'Paket Dikirim', 'Pesanan Diterima'],
                'dibatalkan' => ['Pesanan Dibuat', 'Pesanan Dibatalkan'],
            ];
            $currentStep = [
                'pending'    => 1,
                'dibayar'    => 2,
                'diproses'   => 2,
                'dikirim'    => 4,
                'selesai'    => 5,
                'dibatalkan' => 1,
            ];

            $steps = $timelineSteps[$status] ?? [];
            $done  = $currentStep[$status] ?? 0;

            $dibatalkanAdmin    = $status === 'dibatalkan' && ($order['cancelled_by'] ?? '') === 'admin';
            $dibatalkanCustomer = $status === 'dibatalkan' && ($order['cancelled_by'] ?? '') === 'customer';
            $refundAmt    = (int)($order['refund_amount'] ?? 0);
            $refundStatus = $order['refund_status'] ?? 'no_refund';
            $rekSudahDiisi = !empty($order['refund_nama']);
            $isCOD = ($order['metode_pembayaran'] ?? '') === 'cod';
            $sudahBayar = !empty($order['bukti_bayar']) || $status === 'dibayar';
            ?>

        <div class="order-card" id="card-<?= $order['id'] ?>"
             data-search="<?= strtolower((string)esc($order['kode_order'])) ?> <?= strtolower(implode(' ', array_column($items, 'nama_produk'))) ?>">

            <!-- HEAD -->
            <div class="order-card-head">
                <div class="shop-info">
                    <div class="shop-icon"><i class="bi bi-shop"></i></div>
                    <div class="shop-name-text">K-ZOR Interior</div>
                </div>
                <span class="status-badge status-<?= $status ?>">
                    <i class="bi <?= $statusIcon[$status] ?? 'bi-circle' ?>"></i>
                    <?= $statusLabel[$status] ?? ucfirst($status) ?>
                </span>
            </div>

            <!-- META -->
            <div class="order-meta-row">
                <div class="order-kode">Kode: <strong><?= esc($order['kode_order']) ?></strong></div>
                <div class="order-date"><i class="bi bi-calendar3 me-1"></i><?= date('d F Y, H:i', strtotime($order['created_at'])) ?> WIB</div>
            </div>

            <!-- PRODUCTS -->
            <?php foreach ($mainItems as $item): ?>
            <div class="product-row">
                <div class="product-thumb">
                    <?php if (!empty($item['gambar'])): ?>
                        <img src="/uploads/products/<?= esc($item['gambar']) ?>" alt="<?= esc($item['nama_produk']) ?>">
                    <?php else: ?>
                        <span style="font-size:24px">🛋️</span>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <div class="product-title"><?= esc($item['nama_produk']) ?></div>
                    <?php if (!empty($item['variant_combination']) && is_array($item['variant_combination'])): ?>
                        <div class="product-meta">
                            <?= implode(', ', array_map(fn ($k, $v) => $k.': '.$v, array_keys($item['variant_combination']), $item['variant_combination'])) ?>
                        </div>
                    <?php endif; ?>
                    <div class="product-meta"><?= $metode_label[$order['metode_pembayaran'] ?? 'cod'] ?? '' ?></div>
                    <div class="product-qty">x<?= $item['qty'] ?> item</div>
                </div>
                <div class="product-price">Rp <?= number_format($item['harga'], 0, ',', '.') ?></div>
            </div>
            <?php endforeach; ?>

            <!-- TOGGLE MORE -->
            <?php if ($extraCount > 0): ?>
            <div class="toggle-more" id="toggle-<?= $order['id'] ?>" onclick="toggleExtra(<?= $order['id'] ?>)">
                <span class="toggle-more-badge">+<?= $extraCount ?> produk lainnya</span>
                <i class="bi bi-chevron-down" style="font-size:9px"></i>
            </div>
            <div id="extra-<?= $order['id'] ?>" style="display:none">
                <?php foreach (array_slice($items, 2) as $item): ?>
                <div class="product-row" style="background:var(--c-50)">
                    <div class="product-thumb">
                        <?php if (!empty($item['gambar'])): ?>
                            <img src="/uploads/products/<?= esc($item['gambar']) ?>" alt="">
                        <?php else: ?>
                            <span style="font-size:24px">🛋️</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <div class="product-title"><?= esc($item['nama_produk']) ?></div>
                        <div class="product-qty">x<?= $item['qty'] ?> item</div>
                    </div>
                    <div class="product-price">Rp <?= number_format($item['harga'], 0, ',', '.') ?></div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- TOTAL -->
            <div class="order-total-row">
                <span class="total-label">Total (<?= count($items) ?> produk)</span>
                <span class="total-value">Rp <?= number_format($order['total'], 0, ',', '.') ?></span>
            </div>

            <!-- TRACKING -->
            <?php if (in_array($status, ['pending','dibayar','diproses','dikirim','selesai'])): ?>
            <div class="tracking-section">
                <div class="tracking-title"><i class="bi bi-map"></i>Lacak Pesanan</div>
                <?php foreach ($steps as $idx => $step):
                    $stepNum  = $idx + 1;
                    $isDone   = $stepNum < $done;
                    $isActive = $stepNum === $done;
                    $isLast   = $idx === count($steps) - 1;
                    $dotClass   = $isDone ? 'done' : ($isActive ? 'active' : '');
                    $labelClass = $isDone ? '' : ($isActive ? 'active-label' : 'muted-label');
                    $lineClass  = ($isDone && !$isLast) ? 'done-line' : '';
                    ?>
                <div class="timeline-item">
                    <div class="timeline-left">
                        <div class="timeline-dot <?= $dotClass ?>"></div>
                        <?php if (!$isLast): ?><div class="timeline-line <?= $lineClass ?>"></div><?php endif; ?>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-label <?= $labelClass ?>"><?= $step ?></div>
                        <div class="timeline-time"><?= ($isDone || $isActive) ? date('d M Y, H:i', strtotime($order['created_at'])) : '—' ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- CANCEL INFO -->
            <?php if ($status === 'dibatalkan'): ?>
            <div class="cancel-strip <?= $dibatalkanAdmin ? 'by-admin' : 'by-customer' ?>">
                <div class="cs-icon"><?= $dibatalkanAdmin ? '🏪' : '🙍' ?></div>
                <div class="cs-who <?= $dibatalkanAdmin ? 'admin' : 'customer' ?>">
                    <?= $dibatalkanAdmin ? 'Dibatalkan oleh Toko' : 'Dibatalkan oleh Kamu' ?>
                </div>
                <div class="cs-reason"><?= esc($order['cancel_reason'] ?? 'Tidak ada keterangan') ?></div>
                <?php if (!empty($order['cancelled_at'])): ?>
                    <div class="cs-meta">⏰ <?= date('d F Y, H:i', strtotime($order['cancelled_at'])) ?></div>
                <?php endif; ?>
            </div>

            <!-- REFUND MINI -->
            <?php
            if ($refundAmt > 0):
                if ($refundStatus === 'refunded'):
                    $rmClass = 'green';
                    $rmIcon = '✅';
                    $rmLabel = 'Refund Berhasil';
                    $rmSub = 'Dana sudah dikirim ke rekeningmu';
                    $rmColor = '#16A34A';
                elseif ($refundStatus === 'rejected'):
                    $rmClass = 'red';
                    $rmIcon = '❌';
                    $rmLabel = 'Refund Ditolak';
                    $rmSub = 'Hubungi toko via WhatsApp';
                    $rmColor = '#DC2626';
                elseif ($refundStatus === 'pending_refund' && !$rekSudahDiisi && $dibatalkanAdmin):
                    $rmClass = 'amber';
                    $rmIcon = '⏳';
                    $rmLabel = 'Isi Rekening Dulu';
                    $rmSub = 'Refund 100% menunggu data rekeningmu';
                    $rmColor = '#F59E0B';
                else:
                    $rmClass = 'sky';
                    $rmIcon = '⏳';
                    $rmLabel = 'Refund Sedang Diproses';
                    $rmSub = ($dibatalkanAdmin ? 'Refund 100%' : 'Refund 85%') . ' · Estimasi 1–3 hari kerja';
                    $rmColor = '#0284C7';
                endif;
            ?>
            <div class="refund-mini <?= $rmClass ?>">
                <div class="rm-left">
                    <div class="rm-icon"><?= $rmIcon ?></div>
                    <div>
                        <div class="rm-label" style="color:<?= $rmColor ?>"><?= $rmLabel ?></div>
                        <div class="rm-sub" style="color:<?= $rmColor ?>"><?= $rmSub ?></div>
                    </div>
                </div>
                <div class="rm-amt" style="color:<?= $rmColor ?>">Rp <?= number_format($refundAmt, 0, ',', '.') ?></div>
            </div>
            <?php elseif ($status === 'dibatalkan'): ?>
            <div class="refund-mini sky" style="background:var(--c-50);border-color:var(--smoke)">
                <div class="rm-left">
                    <div class="rm-icon">ℹ️</div>
                    <div>
                        <div class="rm-label" style="color:var(--muted)">Tidak ada refund</div>
                        <div class="rm-sub" style="color:var(--muted)"><?= $isCOD ? 'Pesanan COD (bayar di tempat)' : 'Belum ada pembayaran saat dibatalkan' ?></div>
                    </div>
                </div>
            </div>
            <?php endif; endif; ?>

            <!-- RATING (selesai) -->
            <?php if ($status === 'selesai'):
                $allRated = true;
                $anyUnrated = false;
                foreach ($items as $item) {
                    $sudah = $ratingModel->where('product_id', $item['product_id'])
                                        ->where('customer_id', session()->get('customer_id'))
                                        ->where('order_id', $order['id'])->first();
                    if (!$sudah) {
                        $allRated = false;
                        $anyUnrated = true;
                    }
                }
                ?>
            <div class="rating-section" id="rating-section-<?= $order['id'] ?>">
                <div class="rating-section-title">
                    <i class="bi bi-star-fill" style="color:var(--gold)"></i>
                    <?= $allRated ? '✅ Semua Produk Sudah Dinilai' : 'Beri Penilaian Produk' ?>
                </div>
                <?php foreach ($items as $item):
                    $sudahReview = $ratingModel->where('product_id', $item['product_id'])
                        ->where('customer_id', session()->get('customer_id'))
                        ->where('order_id', $order['id'])->first();
                    ?>
                <div class="rating-product-item" id="rating-item-<?= $order['id'] ?>-<?= $item['product_id'] ?>">
                    <div class="rating-product-name"><?= esc($item['nama_produk']) ?></div>
                    <?php if ($sudahReview): ?>
                        <span class="ulasan-done"><i class="bi bi-patch-check-fill"></i> Sudah dinilai (<?= $sudahReview['rating'] ?>⭐)</span>
                    <?php else: ?>
                        <div class="star-row" id="stars-<?= $order['id'] ?>-<?= $item['product_id'] ?>">
                            <?php for ($st = 1; $st <= 5; $st++): ?>
                            <button type="button" class="star-btn"
                                data-order="<?= $order['id'] ?>" data-product="<?= $item['product_id'] ?>" data-star="<?= $st ?>"
                                onclick="setStar(<?= $order['id'] ?>, <?= $item['product_id'] ?>, <?= $st ?>)"
                                onmouseover="hoverStar(<?= $order['id'] ?>, <?= $item['product_id'] ?>, <?= $st ?>)"
                                onmouseout="resetStar(<?= $order['id'] ?>, <?= $item['product_id'] ?>)">★</button>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php if ($anyUnrated): ?>
                <div id="comment-area-<?= $order['id'] ?>" style="display:none;margin-top:12px">
                    <textarea id="comment-<?= $order['id'] ?>" class="komentar-area" rows="2" placeholder="Tulis ulasan singkat (opsional)..."></textarea>
                    <button class="btn-kirim-ulasan" id="btn-ulasan-<?= $order['id'] ?>" onclick="kirimUlasanBatch(<?= $order['id'] ?>)">
                        <i class="bi bi-send me-1"></i> Kirim Semua Ulasan
                    </button>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- ACTION BUTTONS -->
            <div class="action-row">
                <a href="/chat/order/<?= esc($order['id']) ?>" class="btn-action btn-outline-action">
                    <i class="bi bi-chat-dots"></i> Chat
                </a>

                <?php if ($status === 'selesai'): ?>
                    <a href="/shop" class="btn-action btn-outline-action">
                        <i class="bi bi-arrow-repeat"></i> Beli Lagi
                    </a>

                <?php elseif ($status === 'dikirim'): ?>
                    <button class="btn-action btn-primary-action" onclick="bukaModalTerima(<?= $order['id'] ?>)">
                        <i class="bi bi-check-circle"></i> Pesanan Diterima
                    </button>

                <?php elseif ($status === 'diproses'): ?>
                    <button class="btn-action btn-disabled-action" disabled>
                        <i class="bi bi-gear"></i> Sedang Dikemas
                    </button>

                <?php elseif ($status === 'pending'): ?>
                    <a href="/shop/payment/<?= esc($order['kode_order']) ?>" class="btn-action btn-primary-action">
                        <i class="bi bi-credit-card"></i> Bayar Sekarang
                    </a>
                    <button class="btn-action btn-danger-action"
                        onclick="bukaModalBatal(<?= $order['id'] ?>, '<?= esc($order['kode_order']) ?>', <?= $order['total'] ?? 0 ?>, '<?= $status ?>', '<?= $order['metode_pembayaran'] ?>')">
                        <i class="bi bi-x-circle"></i> Batalkan
                    </button>

                <?php elseif ($status === 'dibayar'): ?>
                    <?php if (!empty($order['bukti_bayar'])): ?>
                        <button class="btn-action btn-primary-action"
                                onclick="lihatBukti('<?= base_url('uploads/bukti_bayar/' . esc($order['bukti_bayar'])) ?>')">
                            <i class="bi bi-image"></i> Lihat Bukti Bayar
                        </button>
                    <?php else: ?>
                        <a href="/shop/payment/<?= esc($order['kode_order']) ?>" class="btn-action btn-primary-action">
                            <i class="bi bi-credit-card"></i> Upload Bukti Bayar
                        </a>
                    <?php endif; ?>
                    <button class="btn-action btn-danger-action"
                        onclick="bukaModalBatal(<?= $order['id'] ?>, '<?= esc($order['kode_order']) ?>', <?= $order['total'] ?? 0 ?>, '<?= $status ?>', '<?= $order['metode_pembayaran'] ?>')">
                        <i class="bi bi-x-circle"></i> Batalkan
                    </button>

                <?php elseif ($status === 'dibatalkan'): ?>
                    <?php if ($refundAmt > 0 && $refundStatus === 'pending_refund' && !$rekSudahDiisi && $dibatalkanAdmin): ?>
                        <button class="btn-action btn-primary-action"
                                onclick="bukaModalRekeningFromList(<?= $order['id'] ?>, <?= $refundAmt ?>)">
                            <i class="bi bi-credit-card-2-front"></i> Isi Rekening Refund
                        </button>
                    <?php endif; ?>
                    <a href="/shop" class="btn-action btn-outline-action">
                        <i class="bi bi-shop"></i> Belanja Lagi
                    </a>

                <?php endif; ?>

                <a href="/shop/riwayat/detail/<?= $order['id'] ?>" class="btn-action btn-detail-action">
                    <i class="bi bi-file-text"></i> Detail
                </a>
            </div>

        </div><!-- /order-card -->
        <?php endforeach; endif; ?>
    </div>

</div><!-- /success-wrap -->

<!-- ═══════════════════════════════════
     MODAL: KONFIRMASI TERIMA
═══════════════════════════════════ -->
<div class="modal-backdrop-custom" id="modalTerima">
    <div class="modal-box" style="max-width:400px">
        <div class="modal-strip gold"></div>
        <div class="modal-box-body">
            <div class="modal-box-emoji">📬</div>
            <h5>Konfirmasi Penerimaan</h5>
            <p>Pastikan semua barang sudah diterima dalam kondisi baik sebelum konfirmasi.</p>
        </div>
        <div class="modal-box-footer">
            <button class="btn-modal-cancel" onclick="tutupModal()">Batal</button>
            <button class="btn-modal-confirm gold" id="btnSubmitTerima" onclick="submitTerima()">
                <i class="bi bi-check-circle me-1"></i>Sudah Terima
            </button>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════
     MODAL: PILIH ALASAN BATAL
═══════════════════════════════════ -->
<div class="modal-backdrop-custom" id="modalBatal">
    <div class="modal-box" style="max-width:420px">
        <div class="modal-strip danger"></div>
        <div class="modal-box-body">
            <div class="modal-box-emoji">🚫</div>
            <h5>Batalkan Pesanan?</h5>
            <p>Pilih alasan pembatalan untuk melanjutkan.</p>
            <div style="margin-top:16px">
                <select id="cancelReason" class="m-field">
                    <option value="">— Pilih Alasan —</option>
                    <option value="Berubah pikiran">Berubah pikiran</option>
                    <option value="Salah pilih produk">Salah pilih produk</option>
                    <option value="Harga terlalu mahal">Harga terlalu mahal</option>
                    <option value="Ingin ganti metode pembayaran">Ingin ganti metode pembayaran</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
                <textarea id="cancelReasonLain" rows="2" class="m-field"
                          style="display:none;margin-top:8px;resize:none"
                          placeholder="Tuliskan alasan lainnya..."></textarea>
            </div>
            <div id="cancelError" class="m-err"></div>
        </div>
        <div class="modal-box-footer">
            <button class="btn-modal-cancel" onclick="tutupModal()">Tidak Jadi</button>
            <button class="btn-modal-confirm danger" onclick="lanjutKeRefund()">
                <i class="bi bi-arrow-right me-1"></i>Lanjutkan
            </button>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════
     MODAL: REFUND (customer cancel — dibayar)
═══════════════════════════════════ -->
<div class="modal-backdrop-custom" id="modalRefund">
    <div class="modal-box" style="max-width:460px">
        <div class="modal-strip danger"></div>
        <div class="modal-box-body">
            <div class="modal-box-emoji">💰</div>
            <h5>Batalkan & Ajukan Refund</h5>

            <div class="m-info-box m-info-amber" style="margin-top:14px">
                <i class="bi bi-info-circle-fill flex-shrink-0"></i>
                <div>Karena pembatalan dilakukan oleh kamu, terdapat <strong>potongan admin 15%</strong> dari total pesanan.</div>
            </div>

            <div class="m-breakdown">
                <div class="m-br-row">
                    <span>Total pesanan</span>
                    <strong id="refund_total_disp"></strong>
                </div>
                <div class="m-br-row">
                    <span style="color:#DC2626">Potongan admin (15%)</span>
                    <strong style="color:#DC2626" id="refund_fee_disp"></strong>
                </div>
                <div class="m-br-row tot">
                    <span style="color:#16A34A;font-weight:800">Refund yang kamu terima (85%)</span>
                    <strong style="color:#16A34A;font-size:12px" id="refund_nominal_disp"></strong>
                </div>
            </div>

            <div class="bank-fields-wrap">
                <div class="bank-fields-title">
                    <i class="bi bi-bank"></i> Data Rekening Tujuan Refund
                </div>
                <div style="display:flex;flex-direction:column;gap:10px">
                    <input type="text" id="refund_nama" class="m-field" placeholder="Nama pemilik rekening *">
                    <select id="refund_bank" class="m-field">
                        <option value="">— Pilih Bank —</option>
                        <optgroup label="Bank Umum">
                            <option value="BCA">BCA</option><option value="BRI">BRI</option>
                            <option value="BNI">BNI</option><option value="Mandiri">Mandiri</option>
                            <option value="CIMB Niaga">CIMB Niaga</option><option value="BTN">BTN</option>
                            <option value="BSI">BSI</option><option value="Danamon">Danamon</option>
                        </optgroup>
                        <optgroup label="E-Wallet">
                            <option value="GoPay">GoPay</option><option value="OVO">OVO</option>
                            <option value="DANA">DANA</option><option value="ShopeePay">ShopeePay</option>
                        </optgroup>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                    <input type="text" id="refund_no_rek" class="m-field"
                           placeholder="Nomor rekening / HP E-Wallet *" inputmode="numeric">
                    <div style="font-size:9px;color:#9CA3AF">Pastikan nomor benar — dana tidak dapat dikembalikan jika salah.</div>
                </div>
            </div>

            <div id="refundError" class="m-err"></div>
        </div>
        <div class="modal-box-footer">
            <button class="btn-modal-cancel" onclick="tutupModalBatalRefund()">Kembali</button>
            <button class="btn-modal-confirm danger" id="btnSubmitRefund" onclick="submitBatalWithRefund()">
                <span class="spinner-sm" id="spinnerRefund" style="display:none"></span>
                <i class="bi bi-x-circle" id="iconRefund"></i>
                <span id="lblRefund"> Batalkan & Refund</span>
            </button>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════
     MODAL: ISI REKENING (admin cancel dari list)
═══════════════════════════════════ -->
<div class="modal-backdrop-custom" id="modalRekeningList">
    <div class="modal-box" style="max-width:420px">
        <div class="modal-strip amber"></div>
        <div class="modal-box-body">
            <div class="modal-box-emoji">🏦</div>
            <h5>Isi Data Rekening Refund</h5>
            <div class="m-info-box m-info-amber" style="margin-top:10px">
                <i class="bi bi-info-circle-fill flex-shrink-0"></i>
                <div>Refund <strong>100%: <span id="rklist_amt"></span></strong>. Masukkan rekening <strong>atas namamu sendiri</strong>.</div>
            </div>
            <div class="bank-fields-wrap">
                <div class="bank-fields-title"><i class="bi bi-bank"></i>Data Rekening Tujuan Refund</div>
                <div style="display:flex;flex-direction:column;gap:10px">
                    <input type="text" id="rklist_nama"  class="m-field" placeholder="Nama pemilik rekening *">
                    <select id="rklist_bank" class="m-field">
                        <option value="">— Pilih Bank —</option>
                        <optgroup label="Bank Umum">
                            <option value="BCA">BCA</option><option value="BRI">BRI</option>
                            <option value="BNI">BNI</option><option value="Mandiri">Mandiri</option>
                            <option value="BSI">BSI</option><option value="BTN">BTN</option>
                        </optgroup>
                        <optgroup label="E-Wallet">
                            <option value="GoPay">GoPay</option><option value="OVO">OVO</option>
                            <option value="DANA">DANA</option><option value="ShopeePay">ShopeePay</option>
                        </optgroup>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                    <input type="text" id="rklist_norek" class="m-field"
                           placeholder="Nomor rekening / HP E-Wallet *" inputmode="numeric">
                </div>
            </div>
            <div id="rklistError" class="m-err"></div>
        </div>
        <div class="modal-box-footer">
            <button class="btn-modal-cancel" onclick="tutupModal()">Nanti Saja</button>
            <button class="btn-modal-confirm" id="btnRklistKirim" onclick="submitRekeningList()">
                <i class="bi bi-send-fill me-1"></i> Kirim Data Rekening
            </button>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════
     MODAL: BUKTI BAYAR
═══════════════════════════════════ -->
<div class="modal-backdrop-custom" id="modalBukti" onclick="if(event.target===this)tutupModal()">
    <div class="modal-box" style="max-width:480px">
        <div class="modal-strip ink"></div>
        <div class="modal-box-body">
            <div class="modal-box-emoji">🧾</div>
            <h5>Bukti Pembayaran</h5>
            <div style="margin:14px 0;border-radius:12px;overflow:hidden;border:1px solid var(--smoke)">
                <img id="buktiImg" src="" alt="Bukti Bayar"
                     style="width:100%;display:block;max-height:380px;object-fit:contain;background:var(--c-50)">
            </div>
            <a id="buktiDownload" href="" target="_blank"
               style="display:flex;align-items:center;justify-content:center;gap:6px;
                      background:var(--ink-dk);color:var(--white);text-decoration:none;
                      padding:11px;border-radius:var(--r-xs);font-size:12px;font-weight:700;
                      font-family:var(--ff-body,sans-serif);transition:all .22s;margin-bottom:8px"
               onmouseover="this.style.background='var(--c-800)'"
               onmouseout="this.style.background='var(--ink-dk)'">
                <i class="bi bi-box-arrow-up-right"></i> Buka di Tab Baru
            </a>
        </div>
        <div class="modal-box-footer" style="padding-top:0">
            <button class="btn-modal-cancel" style="flex:1" onclick="tutupModal()">Tutup</button>
        </div>
    </div>
</div>

<script>
const CSRF_NAME = '<?= csrf_token() ?>';
let   CSRF_HASH = '<?= csrf_hash() ?>';

let targetOrderId   = null;
let targetKodeOrder = '';
let targetTotal     = 0;
let hasRefund       = false;
let rklistOrderId   = null;

function fmt(n) { return 'Rp ' + parseInt(n).toLocaleString('id-ID'); }

function tutupModal() {
    document.querySelectorAll('.modal-backdrop-custom').forEach(m => m.classList.remove('show'));
}

function showFieldErr(id, msg) {
    const el = document.getElementById(id);
    if (el) { el.textContent = msg; el.style.display = msg ? 'block' : 'none'; }
}

async function freshCsrf() {
    try {
        const r = await fetch('/csrf-token', { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        if (r.ok) { const d = await r.json(); CSRF_HASH = d.hash || CSRF_HASH; }
    } catch(e) {}
    return CSRF_HASH;
}

function filterOrders() {
    const kw = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('.order-card').forEach(card => {
        card.style.display = (card.getAttribute('data-search') || '').toLowerCase().includes(kw) ? 'block' : 'none';
    });
}

function toggleExtra(orderId) {
    const el = document.getElementById('extra-' + orderId);
    const tg = document.getElementById('toggle-' + orderId);
    if (el) el.style.display = 'block';
    if (tg) tg.style.display = 'none';
}

/* Konfirmasi Terima */
function bukaModalTerima(orderId) {
    targetOrderId = orderId;
    const btn = document.getElementById('btnSubmitTerima');
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Sudah Terima';
    document.getElementById('modalTerima').classList.add('show');
}

async function submitTerima() {
    const btn = document.getElementById('btnSubmitTerima');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-sm"></span>Memproses…';
    await freshCsrf();
    try {
        const r = await fetch('/shop/konfirmasi-terima/' + targetOrderId, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ [CSRF_NAME]: CSRF_HASH })
        });
        const d = await r.json();
        tutupModal();
        if (d.success) {
            kzorAlertShow('success', d.message || 'Pesanan berhasil dikonfirmasi diterima.');
            document.getElementById('kzorAlertBtn').addEventListener('click', () => location.reload(), { once: true });
        } else {
            kzorAlertShow('error', d.message || 'Gagal mengonfirmasi pesanan.');
        }
    } catch(e) {
        kzorAlertShow('error', 'Koneksi error. Silakan coba lagi.');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Sudah Terima';
    }
}

/* Batalkan */
function bukaModalBatal(orderId, kodeOrder, total, status, metode) {
    targetOrderId   = orderId;
    targetKodeOrder = kodeOrder;
    targetTotal     = parseInt(total) || 0;
    hasRefund = (status === 'dibayar' && metode !== 'cod');

    document.getElementById('cancelReason').value = '';
    document.getElementById('cancelReasonLain').style.display = 'none';
    document.getElementById('cancelReasonLain').value = '';
    showFieldErr('cancelError', '');
    document.getElementById('modalBatal').classList.add('show');
}

function tutupModalBatalRefund() {
    document.getElementById('modalRefund').classList.remove('show');
    document.getElementById('modalBatal').classList.add('show');
}

function lanjutKeRefund() {
    const sel  = document.getElementById('cancelReason');
    const lain = document.getElementById('cancelReasonLain');
    showFieldErr('cancelError', '');

    if (!sel.value) {
        showFieldErr('cancelError', 'Pilih alasan pembatalan terlebih dahulu.');
        return;
    }
    if (sel.value === 'Lainnya' && !lain.value.trim()) {
        showFieldErr('cancelError', 'Tulis alasan pembatalan.');
        return;
    }

    document.getElementById('modalBatal').classList.remove('show');

    if (hasRefund && targetTotal > 0) {
        const fee    = Math.round(targetTotal * 0.15);
        const refund = Math.round(targetTotal * 0.85);
        document.getElementById('refund_total_disp').textContent   = fmt(targetTotal);
        document.getElementById('refund_fee_disp').textContent     = fmt(fee);
        document.getElementById('refund_nominal_disp').textContent = fmt(refund);

        document.getElementById('refund_nama').value   = '';
        document.getElementById('refund_no_rek').value = '';
        document.getElementById('refund_bank').value   = '';
        showFieldErr('refundError', '');

        const btn = document.getElementById('btnSubmitRefund');
        btn.disabled = false;
        document.getElementById('spinnerRefund').style.display = 'none';
        document.getElementById('iconRefund').style.display = 'inline-block';
        document.getElementById('lblRefund').textContent = ' Batalkan & Refund';

        document.getElementById('modalRefund').classList.add('show');
    } else {
        submitBatalLangsung();
    }
}

async function kirimBatal(extraParams = {}) {
    await freshCsrf();
    const sel = document.getElementById('cancelReason');
    const lain = document.getElementById('cancelReasonLain');
    let reason = sel.value === 'Lainnya' ? lain.value.trim() : sel.value;

    const params = new URLSearchParams({ [CSRF_NAME]: CSRF_HASH, cancel_reason: reason, ...extraParams });
    const r = await fetch('/shop/batalkan-pesanan/' + targetOrderId, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
        body: params.toString()
    });
    const text = await r.text();
    if (!r.ok) throw new Error('HTTP_' + r.status);
    try { return JSON.parse(text); } catch(e) { throw new Error('PARSE_ERROR'); }
}

async function submitBatalLangsung() {
    try {
        const d = await kirimBatal();
        tutupModal();
        if (d.success) {
            kzorAlertShow('success', d.message || 'Pesanan berhasil dibatalkan.');
            document.getElementById('kzorAlertBtn').addEventListener('click', () => location.reload(), { once: true });
        } else {
            kzorAlertShow('error', d.message || 'Gagal membatalkan pesanan.');
        }
    } catch(e) {
        kzorAlertShow('error', 'Koneksi error. Silakan coba lagi.');
    }
}

async function submitBatalWithRefund() {
    const selReason  = document.getElementById('cancelReason');
    const lainReason = document.getElementById('cancelReasonLain');
    let reason = selReason ? selReason.value : '';
    if (reason === 'Lainnya') reason = lainReason ? lainReason.value.trim() : '';

    const nama  = document.getElementById('refund_nama').value.trim();
    const noRek = document.getElementById('refund_no_rek').value.trim();
    const bank  = document.getElementById('refund_bank').value;

    showFieldErr('refundError', '');

    if (!reason) { showFieldErr('refundError', 'Pilih alasan pembatalan.'); return; }
    if (!nama)   { showFieldErr('refundError', 'Nama pemilik rekening wajib diisi.'); return; }
    if (!bank)   { showFieldErr('refundError', 'Pilih nama bank.'); return; }
    if (!noRek)  { showFieldErr('refundError', 'Nomor rekening wajib diisi.'); return; }
    if (!/^\d{6,20}$/.test(noRek.replace(/\s/g, ''))) {
        showFieldErr('refundError', 'Nomor rekening tidak valid (6–20 digit angka).');
        return;
    }

    const btn     = document.getElementById('btnSubmitRefund');
    const spinner = document.getElementById('spinnerRefund');
    const icon    = document.getElementById('iconRefund');
    const lbl     = document.getElementById('lblRefund');

    btn.disabled = true;
    spinner.style.display = 'inline-block';
    icon.style.display = 'none';
    lbl.textContent = ' Memproses…';

    try {
        const d = await kirimBatal({ refund_nama: nama, refund_no_rek: noRek, refund_bank: bank });
        tutupModal();
        if (d.success) {
            kzorAlertShow('success', d.message || 'Pesanan dibatalkan dan refund diajukan.');
            document.getElementById('kzorAlertBtn').addEventListener('click', () => location.reload(), { once: true });
        } else {
            showFieldErr('refundError', d.message || 'Gagal membatalkan. Coba lagi.');
            btn.disabled = false;
            spinner.style.display = 'none';
            icon.style.display = 'inline-block';
            lbl.textContent = ' Batalkan & Refund';
            document.getElementById('modalRefund').classList.add('show');
        }
    } catch(e) {
        showFieldErr('refundError', 'Koneksi error. Coba lagi.');
        btn.disabled = false;
        spinner.style.display = 'none';
        icon.style.display = 'inline-block';
        lbl.textContent = ' Batalkan & Refund';
        document.getElementById('modalRefund').classList.add('show');
    }
}

/* Isi rekening dari list */
function bukaModalRekeningFromList(orderId, refundAmt) {
    rklistOrderId = orderId;
    document.getElementById('rklist_amt').textContent = fmt(refundAmt);
    document.getElementById('rklist_nama').value  = '';
    document.getElementById('rklist_bank').value  = '';
    document.getElementById('rklist_norek').value = '';
    showFieldErr('rklistError', '');
    const btn = document.getElementById('btnRklistKirim');
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-send-fill me-1"></i> Kirim Data Rekening';
    document.getElementById('modalRekeningList').classList.add('show');
}

async function submitRekeningList() {
    const nama  = document.getElementById('rklist_nama').value.trim();
    const bank  = document.getElementById('rklist_bank').value;
    const noRek = document.getElementById('rklist_norek').value.trim();
    showFieldErr('rklistError', '');

    if (!nama || !bank || !noRek) { showFieldErr('rklistError', 'Semua field wajib diisi!'); return; }
    if (!/^\d{6,20}$/.test(noRek.replace(/\s/g, ''))) {
        showFieldErr('rklistError', 'Nomor rekening tidak valid (6–20 digit angka).');
        return;
    }

    const btn = document.getElementById('btnRklistKirim');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-sm"></span>Mengirim…';

    await freshCsrf();
    try {
        const r = await fetch('/shop/submit-rekening-refund/' + rklistOrderId, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body: new URLSearchParams({ [CSRF_NAME]: CSRF_HASH, refund_nama: nama, refund_bank: bank, refund_no_rek: noRek })
        });
        const d = await r.json();
        tutupModal();
        if (d.success) {
            kzorAlertShow('success', 'Data rekening berhasil disimpan. Refund akan segera diproses.');
            document.getElementById('kzorAlertBtn').addEventListener('click', () => location.reload(), { once: true });
        } else {
            showFieldErr('rklistError', d.message || 'Terjadi kesalahan.');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send-fill me-1"></i> Kirim Data Rekening';
            document.getElementById('modalRekeningList').classList.add('show');
        }
    } catch(e) {
        showFieldErr('rklistError', 'Koneksi gagal. Coba lagi.');
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-send-fill me-1"></i> Kirim Data Rekening';
        document.getElementById('modalRekeningList').classList.add('show');
    }
}

/* Rating logic */
const _ratingTemp = {};

function setStar(orderId, productId, star) {
    _ratingTemp[orderId + '_' + productId] = star;
    renderStars(orderId, productId, star);
    const ca = document.getElementById('comment-area-' + orderId);
    if (ca) ca.style.display = 'block';
}
function hoverStar(orderId, productId, star) { renderStars(orderId, productId, star); }
function resetStar(orderId, productId) {
    renderStars(orderId, productId, _ratingTemp[orderId + '_' + productId] || 0);
}
function renderStars(orderId, productId, star) {
    const c = document.getElementById('stars-' + orderId + '-' + productId);
    if (c) c.querySelectorAll('.star-btn').forEach((b, i) => b.classList.toggle('lit', i < star));
}

async function kirimUlasanBatch(orderId) {
    const ratings  = [];
    const komentar = (document.getElementById('comment-' + orderId)?.value || '').trim();
    for (const key in _ratingTemp) {
        if (!key.startsWith(orderId + '_')) continue;
        const productId = key.split('_')[1];
        const star = parseInt(_ratingTemp[key]);
        if (star >= 1 && star <= 5) {
            ratings.push({ product_id: parseInt(productId), rating: star, komentar, order_id: parseInt(orderId) });
        }
    }
    if (!ratings.length) {
        kzorAlertShow('info', 'Klik bintang untuk memberikan penilaian terlebih dahulu.');
        return;
    }

    const btn = document.getElementById('btn-ulasan-' + orderId);
    if (btn) { btn.disabled = true; btn.innerHTML = '<span class="spinner-sm"></span>Mengirim…'; }

    await freshCsrf();
    try {
        const params = new URLSearchParams();
        params.append(CSRF_NAME, CSRF_HASH);
        params.append('ratings', JSON.stringify(ratings));
        const r = await fetch('/shop/submit-batch-rating', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body: params.toString()
        });
        const d = await r.json();
        if (d.success) {
            kzorAlertShow('success', 'Terima kasih! Ulasan Anda telah berhasil dikirim. ⭐');
            document.getElementById('kzorAlertBtn').addEventListener('click', () => location.reload(), { once: true });
        } else {
            if (btn) { btn.disabled = false; btn.innerHTML = '<i class="bi bi-send me-1"></i> Kirim Semua Ulasan'; }
            kzorAlertShow('error', d.message || 'Gagal mengirim ulasan.');
        }
    } catch(e) {
        if (btn) { btn.disabled = false; btn.innerHTML = '<i class="bi bi-send me-1"></i> Kirim Semua Ulasan'; }
        kzorAlertShow('error', 'Koneksi error. Silakan coba lagi.');
    }
}

/* Event Listeners */
document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('cancelReason');
    if (sel) sel.addEventListener('change', function() {
        const lain = document.getElementById('cancelReasonLain');
        if (lain) lain.style.display = this.value === 'Lainnya' ? 'block' : 'none';
        showFieldErr('cancelError', '');
    });

    document.querySelectorAll('.modal-backdrop-custom').forEach(el => {
        el.addEventListener('click', e => { if (e.target === el) tutupModal(); });
    });
});

function lihatBukti(url) {
    document.getElementById('buktiImg').src = url;
    document.getElementById('buktiDownload').href = url;
    document.getElementById('modalBukti').classList.add('show');
}
</script>

<?php $this->endSection() ?>
