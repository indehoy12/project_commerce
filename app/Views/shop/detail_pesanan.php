<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>

<?php
$statusConfig = [
    'pending'    => ['label' => 'Menunggu Konfirmasi','class' => 'pending', 'icon' => '⏳'],
    'dibayar'    => ['label' => 'Sudah Dibayar',       'class' => 'dibayar','icon' => '💳'],
    'diproses'   => ['label' => 'Sedang Diproses',     'class' => 'diproses','icon' => '⚙️'],
    'dikirim'    => ['label' => 'Sedang Dikirim',       'class' => 'dikirim','icon' => '🚚'],
    'selesai'    => ['label' => 'Pesanan Selesai',      'class' => 'selesai','icon' => '✅'],
    'dibatalkan' => ['label' => 'Dibatalkan',           'class' => 'dibatalkan','icon' => '❌'],
];
$s = $statusConfig[$order['status']] ?? ['label' => ucfirst($order['status']),'class' => 'secondary','icon' => '❓'];
$metodeTeks = ['transfer' => '🏦 Transfer Bank BCA','ewallet' => '📱 E-Wallet DANA'][$order['metode_pembayaran']] ?? $order['metode_pembayaran'];
$subtotal = $order['total'] - $order['ongkir'];
$dibatalkanAdmin    = $order['status'] === 'dibatalkan' && ($order['cancelled_by'] ?? '') === 'admin';
$dibatalkanCustomer = $order['status'] === 'dibatalkan' && ($order['cancelled_by'] ?? '') === 'customer';
$refundAmt    = (int)($order['refund_amount'] ?? 0);
$refundStatus = $order['refund_status'] ?? 'no_refund';
$rekSudahDiisi = !empty($order['refund_nama']);
$sudahBayar = !empty($order['bukti_bayar']) || $order['status'] === 'dibayar';
$isCOD = $order['metode_pembayaran'] === 'cod';
?>

<style>
/* ── DETAIL PAGE — selaras White Luxury Theme (riwayat) ── */
.detail-wrap { max-width: 760px; margin: 0 auto; padding: 24px 14px 60px; }

/* Back button — selaras .btn-back-shop */
.btn-back-detail {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--white); border: 1px solid var(--smoke);
    color: var(--muted); border-radius: var(--r-xs);
    padding: 8px 18px; font-size: 12px; font-weight: 600;
    text-decoration: none; transition: all .22s; letter-spacing: .4px;
    font-family: var(--ff-body,sans-serif); margin-bottom: 20px;
}
.btn-back-detail:hover { border-color: var(--gold); color: var(--gold-dk); transform: translateY(-1px); }

/* Card */
.dc { background: var(--white); border-radius: 16px; border: 1px solid var(--smoke);
      box-shadow: 0 1px 12px rgba(0,0,0,0.04); overflow: hidden; margin-bottom: 16px; }
.dc-head { padding: 13px 20px; border-bottom: 1px solid var(--smoke); font-weight: 700; font-size: 11px;
           color: var(--ink-dk); display: flex; align-items: center; gap: 8px;
           background: var(--c-50); letter-spacing: .6px; text-transform: uppercase; }
.dc-head i { color: var(--gold); font-size: 14px; }
.dc-body { padding: 18px 20px; }

/* Order Header */
.oh { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; }
.oh-title { font-family: var(--ff-display,'Cormorant Garamond',serif); font-size: 1.3rem; font-weight: 700;
            color: var(--ink-dk); margin-bottom: 6px; display: flex; align-items: center; gap: 8px; }
.oh-code { font-size: 11px; color: var(--muted); }
.oh-code strong { font-family: monospace; color: var(--ink-dk); font-size: 12px; }
.oh-date { font-size: 10px; color: #C4C0B8; margin-top: 4px; display: flex; align-items: center; gap: 4px; }

/* Status Badge — selaras riwayat */
.status-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; letter-spacing: .3px; }
.status-pending    { background: #FEF3C7; color: #B45309; }
.status-dibayar    { background: #EFF6FF; color: #2563EB; }
.status-diproses   { background: #FFF7ED; color: #9A3412; }
.status-dikirim    { background: #F0F9FF; color: #0284C7; }
.status-selesai    { background: #F0FDF4; color: #16A34A; }
.status-dibatalkan { background: #FEF2F2; color: #DC2626; }

/* Cancel Banner */
.cb { position: relative; border-radius: 10px; overflow: hidden; padding: 13px 14px 13px 52px; border: 1px solid; }
.cb::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; }
.cb-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); font-size: 20px; line-height: 1; }
.cb--admin    { background: #FFFBEB; border-color: #FDE68A; }
.cb--admin::before { background: #F59E0B; }
.cb--customer { background: #FEF2F2; border-color: #FECACA; }
.cb--customer::before { background: #DC2626; }
.cb-who { font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: .7px; margin-bottom: 4px; }
.cb-who--admin    { color: #F59E0B; }
.cb-who--customer { color: #DC2626; }
.cb-reason { font-size: 12px; font-weight: 700; color: var(--ink-dk); }
.cb-meta { font-size: 10px; color: var(--muted); margin-top: 3px; }

/* Refund Box */
.rfbox { border-radius: 12px; border: 1px solid; overflow: hidden; margin-top: 14px; }
.rfbox--sky   { background: #F0F9FF; border-color: #BAE6FD; }
.rfbox--amber { background: #FFFBEB; border-color: #FDE68A; }
.rfbox--green { background: #F0FDF4; border-color: #BBF7D0; }
.rfbox--red   { background: #FEF2F2; border-color: #FECACA; }
.rfbox-head { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px; padding: 11px 16px; border-bottom: 1px solid rgba(0,0,0,0.05); }
.rfbox-title { font-size: 11px; font-weight: 800; display: flex; align-items: center; gap: 7px; text-transform: uppercase; letter-spacing: .5px; }
.rfbox-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 11px; border-radius: 20px; font-size: 10px; font-weight: 700; border: 1px solid; white-space: nowrap; }
.rfbox-body { padding: 14px 16px; }

/* Refund Breakdown */
.rbreak { background: rgba(255,255,255,0.7); border: 1px solid rgba(0,0,0,0.06); border-radius: 8px; padding: 11px 13px; margin-bottom: 11px; }
.rbreak-lbl { font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: .6px; color: #9CA3AF; margin-bottom: 7px; }
.rbreak-row { display: flex; justify-content: space-between; align-items: center; padding: 5px 0; font-size: 11px; border-bottom: 1px solid rgba(0,0,0,0.05); }
.rbreak-row:last-child { border-bottom: none; }
.rbreak-row.total { border-top: 1px solid rgba(0,0,0,0.09); border-bottom: none; padding-top: 8px; margin-top: 4px; }
.rbreak-key { color: var(--muted); }
.rbreak-val { font-weight: 700; }

/* Bank Card */
.bcard { background: rgba(255,255,255,0.88); border-radius: 8px; border: 1px solid; padding: 11px 13px; }
.bcard--green { border-color: #BBF7D0; }
.bcard--amber { border-color: #FDE68A; }
.bcard--red   { border-color: #FECACA; }
.bcard-lbl { font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: .5px; color: #9CA3AF; margin-bottom: 7px; display: flex; align-items: center; gap: 5px; }
.bcard-name { font-weight: 800; font-size: 12px; color: var(--ink-dk); margin-bottom: 2px; }
.bcard-bank { font-size: 10px; color: var(--muted); margin-bottom: 2px; }
.bcard-num  { font-family: monospace; font-size: 13px; font-weight: 800; letter-spacing: 1px; }

/* Fill Rekening CTA */
.rfill { background: rgba(255,255,255,0.75); border-radius: 8px; padding: 14px; }
.rfill-top { display: flex; gap: 12px; align-items: flex-start; margin-bottom: 13px; }
.rfill-emoji { font-size: 30px; flex-shrink: 0; line-height: 1; }
.rfill-hed { font-weight: 800; font-size: 12px; color: #92400E; margin-bottom: 3px; }
.rfill-sub { font-size: 11px; color: #78716C; line-height: 1.55; }

/* Waiting State */
.rwait { padding: 13px; background: rgba(255,255,255,0.65); border-radius: 8px; }
.rwait-amt { display: flex; justify-content: space-between; align-items: center; padding-bottom: 11px; margin-bottom: 11px; border-bottom: 1px solid rgba(22,163,74,0.15); }
.rwait-lbl { font-size: 11px; font-weight: 700; color: #166534; }
.rwait-val { font-size: 1rem; font-weight: 900; color: #16A34A; }
.rwait-note { background: rgba(255,255,255,0.7); border: 1px solid #BBF7D0; border-radius: 6px; padding: 8px 12px; font-size: 10px; color: #166534; display: flex; align-items: center; gap: 6px; margin-top: 10px; }

/* Refund Hero */
.rfhero { text-align: center; padding: 13px; background: rgba(255,255,255,0.65); border-radius: 8px; margin-bottom: 11px; }
.rfhero-emoji { font-size: 38px; line-height: 1; margin-bottom: 5px; }
.rfhero-title { font-weight: 800; font-size: 13px; margin-bottom: 2px; }
.rfhero-sub { font-size: 10px; color: var(--muted); }

/* Info Inline */
.inf { border-radius: 6px; padding: 9px 12px; font-size: 10px; font-weight: 600; display: flex; align-items: flex-start; gap: 7px; line-height: 1.55; margin-top: 10px; border: 1px solid; }
.inf--sky   { background: #E0F2FE; color: #0284C7; border-color: #BAE6FD; }
.inf--green { background: #DCFCE7; color: #16A34A; border-color: #BBF7D0; }
.inf--amber { background: #FEF3C7; color: #D97706; border-color: #FDE68A; }
.inf--red   { background: #FEE2E2; color: #DC2626; border-color: #FECACA; }

/* No Refund */
.no-rf { display: flex; align-items: center; gap: 10px; background: var(--c-50); border: 1px solid var(--smoke); border-radius: 8px; padding: 11px 14px; font-size: 11px; color: var(--muted); margin-top: 12px; }

/* Item Row */
.item-row { display: flex; gap: 12px; align-items: flex-start; padding: 12px 0; }
.item-row + .item-row { border-top: 1px dashed var(--smoke); }
.item-thumb { width: 64px; height: 64px; border-radius: 10px; flex-shrink: 0; border: 1px solid var(--smoke); overflow: hidden; background: var(--c-50); display: flex; align-items: center; justify-content: center; }
.item-thumb img { width: 100%; height: 100%; object-fit: cover; }
.item-name { font-size: 12px; font-weight: 700; margin-bottom: 4px; color: var(--ink-dk); }
.item-meta { font-size: 10px; color: var(--muted); }
.item-sub  { font-size: 12px; font-weight: 800; color: var(--gold); white-space: nowrap; margin-left: auto; padding-left: 8px; }

/* Summary Rows */
.sr { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; font-size: 11px; }
.sr + .sr { border-top: 1px solid #F7F2EC; }
.sr.total { border-top: 2px solid var(--smoke); padding-top: 13px; margin-top: 5px; }
.sr-lbl { color: var(--muted); }
.sr-val { font-weight: 700; color: var(--ink-dk); }
.sr.total .sr-lbl { font-weight: 800; font-size: 12px; color: var(--ink-dk); }
.sr.total .sr-val { font-family: var(--ff-display,'Cormorant Garamond',serif); font-size: 1.1rem; font-weight: 900; color: var(--gold); }

/* Info Table */
.itbl { width: 100%; border-collapse: collapse; font-size: 11px; }
.itbl td { padding: 6px 0; vertical-align: top; }
.itbl td:first-child { color: var(--muted); width: 110px; }
.itbl td:last-child  { font-weight: 600; color: var(--ink-dk); }

/* Action Buttons — selaras riwayat */
.act { display: flex; gap: 10px; flex-wrap: wrap; }
.btn-action {
    padding: 9px 20px; border-radius: var(--r-xs); font-size: 11px; font-weight: 700;
    cursor: pointer; border: none; transition: all .22s;
    display: inline-flex; align-items: center; gap: 7px; text-decoration: none;
    letter-spacing: .4px; font-family: var(--ff-body,sans-serif);
}
.btn-primary-action { background: var(--ink-dk); color: var(--white); }
.btn-primary-action:hover { background: var(--c-800); transform: translateY(-1px); color: var(--white); }
.btn-danger-action { background: var(--white); color: #DC2626; border: 1px solid #FECACA; }
.btn-danger-action:hover { background: #DC2626; color: var(--white); transform: translateY(-1px); }
.btn-outline-action { background: var(--white); color: var(--ink-dk); border: 1px solid var(--smoke); }
.btn-outline-action:hover { border-color: var(--gold); color: var(--gold-dk); transform: translateY(-1px); }

/* ─── MODAL SYSTEM — selaras riwayat ─── */
.modal-backdrop-custom {
    display: none; position: fixed; inset: 0;
    background: rgba(28,26,22,.6); backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px); z-index: 99999;
    align-items: center; justify-content: center; padding: 20px;
}
.modal-backdrop-custom.show { display: flex; }
.modal-box {
    background: var(--white); border-radius: 24px;
    max-width: 460px; width: 100%;
    box-shadow: 0 40px 90px rgba(28,26,22,.25);
    animation: modalPopIn .28s cubic-bezier(.34,1.56,.64,1) both;
    overflow: hidden; font-family: var(--ff-body,sans-serif);
}
@keyframes modalPopIn {
    from { opacity:0; transform:translateY(24px) scale(.96); }
    to   { opacity:1; transform:translateY(0)    scale(1); }
}
.modal-strip { height: 4px; width: 100%; }
.modal-strip.gold   { background: var(--gold); }
.modal-strip.danger { background: #EF4444; }
.modal-strip.ink    { background: var(--ink-dk); }
.modal-strip.green  { background: #22C55E; }
.modal-strip.amber  { background: #F59E0B; }

.modal-box-body { padding: 26px 26px 18px; }
.modal-box-emoji { font-size: 42px; text-align: center; margin-bottom: 10px; line-height: 1; }
.modal-box h5 {
    font-family: var(--ff-display,'Cormorant Garamond',serif);
    font-weight: 800; font-size: 1.15rem; color: var(--ink-dk);
    margin-bottom: 6px; text-align: center;
}
.modal-box p { font-size: 12px; color: var(--muted); text-align: center; line-height: 1.6; margin: 0; }
.modal-box-footer { padding: 0 26px 22px; display: flex; gap: 10px; }

/* Tombol modal */
.btn-modal-cancel {
    flex: 1; padding: 10px; border-radius: var(--r-xs);
    font-weight: 700; font-size: 12px; cursor: pointer;
    background: var(--white); border: 1px solid var(--smoke);
    color: var(--muted); transition: all .2s; letter-spacing: .4px;
    font-family: var(--ff-body,sans-serif);
}
.btn-modal-cancel:hover { border-color: var(--gold); color: var(--gold-dk); }
.btn-modal-confirm {
    flex: 1; padding: 10px; border-radius: var(--r-xs);
    font-weight: 700; font-size: 12px; cursor: pointer;
    background: var(--ink-dk); color: var(--white); border: none;
    transition: all .22s; letter-spacing: .4px;
    font-family: var(--ff-body,sans-serif);
    display: flex; align-items: center; justify-content: center; gap: 7px;
}
.btn-modal-confirm:hover { background: var(--c-800); transform: translateY(-1px); }
.btn-modal-confirm:disabled { opacity: .55; cursor: not-allowed; transform: none; }
.btn-modal-confirm.danger { background: #DC2626; }
.btn-modal-confirm.danger:hover { background: #B91C1C; }
.btn-modal-confirm.amber { background: var(--gold); }
.btn-modal-confirm.amber:hover { background: var(--gold-dk); }

/* Form fields modal */
.m-field {
    width: 100%; padding: 10px 13px; border: 1.5px solid var(--smoke);
    border-radius: 6px; font-size: 12px; font-family: var(--ff-body,sans-serif);
    color: var(--ink-dk); background: var(--white); transition: border-color .2s;
    outline: none;
}
.m-field:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(184,150,62,.1); }
.m-lbl { font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: .6px; color: var(--muted); margin-bottom: 5px; display: block; }
.m-req { color: #DC2626; }
.m-hint { font-size: 9px; color: #9CA3AF; margin-top: 4px; }
.m-err {
    display: none; background: #FEF2F2; border: 1px solid #FECACA;
    border-radius: 6px; padding: 9px 12px; margin-top: 10px;
    font-size: 11px; color: #DC2626;
}
.m-info-box {
    border-radius: 8px; padding: 11px 13px; margin-bottom: 13px;
    font-size: 11px; line-height: 1.5; display: flex; gap: 8px; align-items: flex-start;
    border: 1px solid;
}
.m-info-amber { background: #FFFBEB; border-color: #FDE68A; color: #B45309; }
.m-info-sky   { background: #F0F9FF; border-color: #BAE6FD; color: #0284C7; }
.m-breakdown  { background: var(--c-50); border: 1px solid var(--smoke); border-radius: 8px; padding: 11px 13px; margin-bottom: 13px; }
.m-br-row { display: flex; justify-content: space-between; font-size: 11px; padding: 5px 0; border-bottom: 1px solid rgba(0,0,0,.05); }
.m-br-row:last-child { border-bottom: none; }
.m-br-row.tot { border-top: 1px solid rgba(0,0,0,.1); border-bottom: none; padding-top: 8px; margin-top: 4px; }
.bank-fields-wrap { background: #F0FDF4; border: 1px solid #BBF7D0; border-radius: 10px; padding: 13px 14px; margin-bottom: 3px; }
.bank-fields-title { font-size: 9px; font-weight: 800; color: #16A34A; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 11px; display: flex; align-items: center; gap: 6px; }

.spinner-sm {
    width: 14px; height: 14px; border: 2px solid rgba(255,255,255,.35);
    border-top-color: var(--white); border-radius: 50%;
    animation: spin .7s linear infinite; flex-shrink: 0;
}
@keyframes spin { to { transform: rotate(360deg); } }

/* Responsive */
@media (max-width: 640px) {
    .detail-wrap { padding: 16px 12px 60px; }
    .dc-body { padding: 14px 16px; }
    .act { flex-direction: column; }
    .btn-action { width: 100%; justify-content: center; }
    .itbl td:first-child { width: 95px; }
    .item-row { flex-wrap: wrap; }
    .item-sub { margin-left: 72px; }
    .modal-box { max-width: 95%; }
    .modal-box-body { padding: 20px 18px 14px; }
    .modal-box-footer { padding: 0 18px 18px; }
}
</style>

<div class="detail-wrap">
    <a href="/shop/riwayat" class="btn-back-detail"><i class="bi bi-arrow-left"></i> Kembali ke Riwayat</a>

    <!-- ORDER HEADER -->
    <div class="dc">
        <div class="dc-body">
            <div class="oh">
                <div>
                    <div class="oh-title"><i class="bi bi-receipt" style="color:var(--gold)"></i>Detail Pesanan</div>
                    <div class="oh-code">Kode: <strong><?= esc($order['kode_order']) ?></strong></div>
                    <div class="oh-date"><i class="bi bi-calendar3"></i> <?= date('d F Y, H:i', strtotime($order['created_at'])) ?> WIB</div>
                </div>
                <span class="status-badge status-<?= $s['class'] ?>"><?= $s['icon'] ?> <?= $s['label'] ?></span>
            </div>
        </div>
    </div>

    <!-- SECTION PEMBATALAN & REFUND -->
    <?php if ($order['status'] === 'dibatalkan'): ?>
    <div class="dc">
        <div class="dc-head" style="background:<?= $dibatalkanAdmin ? '#FFFBEB' : '#FEF2F2' ?>; color:<?= $dibatalkanAdmin ? '#F59E0B' : '#DC2626' ?>">
            <i class="bi bi-x-octagon-fill"></i>
            Pesanan Dibatalkan oleh <?= $dibatalkanAdmin ? 'Toko' : 'Kamu' ?>
        </div>
        <div class="dc-body">
            <div class="cb <?= $dibatalkanAdmin ? 'cb--admin' : 'cb--customer' ?>">
                <div class="cb-icon"><?= $dibatalkanAdmin ? '🏪' : '🙍' ?></div>
                <div class="cb-who <?= $dibatalkanAdmin ? 'cb-who--admin' : 'cb-who--customer' ?>">
                    <?= $dibatalkanAdmin ? '🏪 Dibatalkan oleh Toko' : '❌ Dibatalkan oleh Kamu' ?>
                </div>
                <div class="cb-reason"><strong>Alasan:</strong> <?= esc($order['cancel_reason'] ?? 'Tidak ada keterangan') ?></div>
                <?php if (!empty($order['cancelled_at'])): ?>
                    <div class="cb-meta">⏰ <?= date('d F Y, H:i', strtotime($order['cancelled_at'])) ?></div>
                <?php endif; ?>
            </div>

            <?php if ($dibatalkanAdmin && $refundAmt > 0): ?>
                <?php if (!$rekSudahDiisi && $refundStatus === 'pending_refund'): ?>
                <div class="rfbox rfbox--amber">
                    <div class="rfbox-head">
                        <div class="rfbox-title" style="color:#D97706"><i class="bi bi-cash-coin"></i>Refund 100% — Isi Rekening</div>
                        <span class="rfbox-badge" style="background:#FEF3C7;color:#D97706;border-color:#FDE68A"><i class="bi bi-exclamation-circle-fill"></i> Perlu Tindakan</span>
                    </div>
                    <div class="rfbox-body">
                        <div class="rfill">
                            <div class="rfill-top">
                                <div class="rfill-emoji">💰</div>
                                <div>
                                    <div class="rfill-hed">Toko membatalkan pesananmu</div>
                                    <div class="rfill-sub">Karena kamu sudah membayar <strong>Rp <?= number_format($refundAmt, 0, ',', '.') ?></strong>, toko akan mengembalikan dana <strong>penuh 100%</strong> ke rekeningmu.</div>
                                </div>
                            </div>
                            <button class="btn-action btn-primary-action" style="width:100%;justify-content:center" onclick="bukaModalRekening()">
                                <i class="bi bi-credit-card-2-front"></i> Isi Data Rekening Sekarang
                            </button>
                            <div class="inf inf--amber"><i class="bi bi-info-circle-fill"></i>Refund diproses setelah kamu mengisi rekening. Estimasi 1-3 hari kerja.</div>
                        </div>
                    </div>
                </div>

                <?php elseif ($rekSudahDiisi && $refundStatus === 'pending_refund'): ?>
                <div class="rfbox rfbox--green">
                    <div class="rfbox-head">
                        <div class="rfbox-title" style="color:#16A34A"><i class="bi bi-cash-coin"></i>Refund 100% — Menunggu Diproses</div>
                        <span class="rfbox-badge" style="background:#DCFCE7;color:#16A34A;border-color:#BBF7D0"><i class="bi bi-hourglass-split"></i> Menunggu Admin</span>
                    </div>
                    <div class="rfbox-body">
                        <div class="rwait">
                            <div class="rwait-amt">
                                <div>
                                    <div class="rwait-lbl">💰 Jumlah Refund (100%)</div>
                                    <div style="font-size:10px;color:#166534;margin-top:2px">Tidak ada potongan — admin yang membatalkan</div>
                                </div>
                                <div class="rwait-val">Rp <?= number_format($refundAmt, 0, ',', '.') ?></div>
                            </div>
                            <div class="bcard bcard--green">
                                <div class="bcard-lbl"><i class="bi bi-bank"></i> Dikirim ke Rekening</div>
                                <div class="bcard-name"><?= esc($order['refund_nama']) ?></div>
                                <div class="bcard-bank"><?= esc($order['refund_bank']) ?></div>
                                <div class="bcard-num"><?= esc($order['refund_no_rek']) ?></div>
                            </div>
                            <div class="rwait-note"><i class="bi bi-check-circle-fill"></i> Data rekening sudah diterima. Refund dikirim dalam 1-3 hari kerja.</div>
                        </div>
                    </div>
                </div>

                <?php elseif ($refundStatus === 'refunded'): ?>
                <div class="rfbox rfbox--green">
                    <div class="rfbox-head">
                        <div class="rfbox-title" style="color:#16A34A"><i class="bi bi-cash-coin"></i>Refund 100% — Berhasil</div>
                        <span class="rfbox-badge" style="background:#DCFCE7;color:#16A34A;border-color:#BBF7D0"><i class="bi bi-check-circle-fill"></i> Refund Berhasil</span>
                    </div>
                    <div class="rfbox-body">
                        <div class="rfhero">
                            <div class="rfhero-emoji">✅</div>
                            <div class="rfhero-title" style="color:#16A34A">Refund Berhasil Dikirim!</div>
                            <div class="rfhero-sub">Dana sudah ditransfer ke rekening kamu</div>
                        </div>
                        <div class="rbreak">
                            <div class="rbreak-lbl">Detail Refund</div>
                            <div class="rbreak-row">
                                <span class="rbreak-key">Jumlah Refund (100%)</span>
                                <span class="rbreak-val" style="color:#16A34A">Rp <?= number_format($refundAmt, 0, ',', '.') ?></span>
                            </div>
                        </div>
                        <div class="bcard bcard--green">
                            <div class="bcard-lbl"><i class="bi bi-bank"></i> Dikirim ke Rekening</div>
                            <div class="bcard-name"><?= esc($order['refund_nama'] ?? '—') ?></div>
                            <div class="bcard-bank"><?= esc($order['refund_bank'] ?? '—') ?></div>
                            <div class="bcard-num"><?= esc($order['refund_no_rek'] ?? '—') ?></div>
                        </div>
                        <div class="inf inf--green"><i class="bi bi-check-circle-fill"></i> Dana sudah dikirim ke rekeningmu.</div>
                    </div>
                </div>
                <?php endif; ?>

            <?php elseif ($dibatalkanCustomer && $refundAmt > 0 && $sudahBayar && !$isCOD): ?>
            <?php
            $potongan = $order['total'] - $refundAmt;
                $rMap = [
                    'pending_refund' => ['box' => 'rfbox--amber','title-c' => '#D97706','badge-bg' => '#FEF3C7','badge-c' => '#D97706','badge-b' => '#FDE68A','badge-icon' => 'bi-hourglass-split','badge-lbl' => 'Menunggu Diproses','bcard' => 'bcard--amber'],
                    'refunded'       => ['box' => 'rfbox--green','title-c' => '#16A34A','badge-bg' => '#DCFCE7','badge-c' => '#16A34A','badge-b' => '#BBF7D0','badge-icon' => 'bi-check-circle-fill','badge-lbl' => 'Refund Berhasil','bcard' => 'bcard--green'],
                    'rejected'       => ['box' => 'rfbox--red',  'title-c' => '#DC2626','badge-bg' => '#FEE2E2','badge-c' => '#DC2626','badge-b' => '#FECACA','badge-icon' => 'bi-x-circle-fill','badge-lbl' => 'Refund Ditolak','bcard' => 'bcard--red'],
                ];
                $rm = $rMap[$refundStatus] ?? $rMap['pending_refund'];
                ?>
            <div class="rfbox <?= $rm['box'] ?>">
                <div class="rfbox-head">
                    <div class="rfbox-title" style="color:<?= $rm['title-c'] ?>"><i class="bi bi-cash-coin"></i>Refund 85% — Customer Cancel</div>
                    <span class="rfbox-badge" style="background:<?= $rm['badge-bg'] ?>;color:<?= $rm['badge-c'] ?>;border-color:<?= $rm['badge-b'] ?>">
                        <i class="bi <?= $rm['badge-icon'] ?>"></i> <?= $rm['badge-lbl'] ?>
                    </span>
                </div>
                <div class="rfbox-body">
                    <?php if ($refundStatus === 'refunded'): ?>
                    <div class="rfhero">
                        <div class="rfhero-emoji">✅</div>
                        <div class="rfhero-title" style="color:#16A34A">Refund Berhasil Dikirim!</div>
                        <div class="rfhero-sub">Dana 85% sudah ditransfer ke rekening kamu</div>
                    </div>
                    <?php endif; ?>
                    <div class="rbreak">
                        <div class="rbreak-lbl">Rincian Refund</div>
                        <div class="rbreak-row"><span class="rbreak-key">Total pesanan</span><span class="rbreak-val">Rp <?= number_format($order['total'], 0, ',', '.') ?></span></div>
                        <div class="rbreak-row"><span class="rbreak-key" style="color:#DC2626">Potongan admin (15%)</span><span class="rbreak-val" style="color:#DC2626">− Rp <?= number_format($potongan, 0, ',', '.') ?></span></div>
                        <div class="rbreak-row total">
                            <span class="rbreak-key" style="color:#16A34A;font-weight:800">Refund yang kamu terima (85%)</span>
                            <span class="rbreak-val" style="color:#16A34A">Rp <?= number_format($refundAmt, 0, ',', '.') ?></span>
                        </div>
                    </div>
                    <?php if (!empty($order['refund_nama'])): ?>
                    <div class="bcard <?= $rm['bcard'] ?>">
                        <div class="bcard-lbl"><i class="bi bi-bank"></i> Rekening Tujuan Refund</div>
                        <div class="bcard-name"><?= esc($order['refund_nama']) ?></div>
                        <div class="bcard-bank"><?= esc($order['refund_bank'] ?? '—') ?></div>
                        <div class="bcard-num"><?= esc($order['refund_no_rek'] ?? '—') ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if ($refundStatus === 'pending_refund'): ?>
                    <div class="inf inf--amber"><i class="bi bi-hourglass-split"></i> Refund sedang menunggu diproses admin. Estimasi 1-3 hari kerja.</div>
                    <?php elseif ($refundStatus === 'refunded'): ?>
                    <div class="inf inf--green"><i class="bi bi-check-circle-fill"></i> Dana sudah dikirim ke rekeningmu.</div>
                    <?php elseif ($refundStatus === 'rejected'): ?>
                    <div class="inf inf--red"><i class="bi bi-exclamation-triangle-fill"></i> Refund ditolak. Hubungi kami via WhatsApp.</div>
                    <?php endif; ?>
                </div>
            </div>
            <?php else: ?>
            <div class="no-rf"><i class="bi bi-info-circle"></i> Tidak ada refund — <?= $isCOD ? 'Pesanan COD' : 'Pesanan belum dibayar' ?> saat dibatalkan.</div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- PRODUK DIPESAN -->
    <div class="dc">
        <div class="dc-head"><i class="bi bi-bag-check"></i> Produk Dipesan</div>
        <div class="dc-body" style="padding-top:5px;padding-bottom:5px">
            <?php foreach ($items as $item): ?>
            <div class="item-row">
                <div class="item-thumb">
                    <?php if (!empty($item['gambar'])): ?>
                        <img src="/uploads/products/<?= esc($item['gambar']) ?>" alt="<?= esc($item['nama_produk']) ?>">
                    <?php else: ?>
                        <span style="font-size:24px">🛋️</span>
                    <?php endif; ?>
                </div>
                <div style="flex:1;min-width:0">
                    <div class="item-name"><?= esc($item['nama_produk']) ?></div>
                    <div class="item-meta">Rp <?= number_format($item['harga'], 0, ',', '.') ?> × <?= $item['qty'] ?> item</div>
                    <?php if (!empty($item['variant_combination']) && is_array($item['variant_combination'])): ?>
                    <div class="item-meta" style="font-size:9px;color:#A1A1AA">
                        <?php foreach ($item['variant_combination'] as $val): echo esc($val).' '; endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="item-sub">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- INFO PENGIRIMAN -->
    <div class="dc">
        <div class="dc-head"><i class="bi bi-geo-alt"></i> Info Pengiriman</div>
        <div class="dc-body">
            <table class="itbl">
                <tr><td>Nama Penerima</td><td>: <?= esc($order['nama']) ?></td></tr>
                <tr><td>No. HP</td><td>: <?= esc($order['hp']) ?></td></tr>
                <tr><td>Alamat</td><td>: <?= nl2br((string)esc($order['alamat'])) ?></td></tr>
            </table>
        </div>
    </div>

    <!-- RINGKASAN PEMBAYARAN -->
    <div class="dc">
        <div class="dc-head"><i class="bi bi-wallet2"></i> Ringkasan Pembayaran</div>
        <div class="dc-body">
            <div class="sr"><span class="sr-lbl">Subtotal Produk</span><span class="sr-val">Rp <?= number_format($subtotal, 0, ',', '.') ?></span></div>
            <div class="sr">
                <span class="sr-lbl">Ongkos Kirim</span>
                <span class="sr-val"><?= $order['ongkir'] == 0 ? '<span style="color:#16A34A;font-weight:800">GRATIS 🎉</span>' : 'Rp '.number_format($order['ongkir'], 0, ',', '.') ?></span>
            </div>
            <div class="sr"><span class="sr-lbl">Metode Pembayaran</span><span class="sr-val"><?= $metodeTeks ?></span></div>
            <div class="sr total"><span class="sr-lbl">Total Bayar</span><span class="sr-val">Rp <?= number_format($order['total'], 0, ',', '.') ?></span></div>
        </div>
    </div>

    <!-- BUKTI BAYAR -->
    <?php if (!empty($order['bukti_bayar'])): ?>
    <div class="dc">
        <div class="dc-head"><i class="bi bi-image"></i> Bukti Pembayaran</div>
        <div class="dc-body" style="text-align:center">
            <img src="/uploads/bukti_bayar/<?= esc($order['bukti_bayar']) ?>"
                 style="max-width:100%;max-height:280px;border-radius:10px;border:1px solid var(--smoke);cursor:pointer"
                 alt="Bukti Bayar"
                 onclick="lihatBukti('<?= base_url('uploads/bukti_bayar/' . esc($order['bukti_bayar'])) ?>')">
        </div>
    </div>
    <?php endif; ?>

    <!-- AKSI -->
    <?php if (in_array($order['status'], ['pending','dibayar','dikirim'])): ?>
    <div class="dc">
        <div class="dc-body">
            <div class="act">
                <?php if ($order['status'] === 'dikirim'): ?>
                    <button class="btn-action btn-primary-action" onclick="bukaModalTerima(<?= $order['id'] ?>)"><i class="bi bi-check-circle-fill"></i> Konfirmasi Pesanan Diterima</button>
                <?php endif; ?>
                <?php if ($order['status'] === 'pending'): ?>
                    <a href="/shop/payment/<?= esc($order['kode_order']) ?>" class="btn-action btn-primary-action"><i class="bi bi-credit-card"></i> Bayar Sekarang</a>
                    <button class="btn-action btn-danger-action" onclick="bukaModalBatal(<?= $order['id'] ?>, '<?= esc($order['kode_order']) ?>', <?= $order['total'] ?>, 'pending', '<?= $order['metode_pembayaran'] ?>')"><i class="bi bi-x-circle"></i> Batalkan Pesanan</button>
                <?php endif; ?>
                <?php if ($order['status'] === 'dibayar' && !$isCOD): ?>
                    <button class="btn-action btn-danger-action" onclick="bukaModalBatal(<?= $order['id'] ?>, '<?= esc($order['kode_order']) ?>', <?= $order['total'] ?>, 'dibayar', '<?= $order['metode_pembayaran'] ?>')"><i class="bi bi-x-circle"></i> Batalkan & Ajukan Refund 85%</button>
                <?php endif; ?>
                <a href="/chat/order/<?= esc($order['id']) ?>" class="btn-action btn-outline-action"><i class="bi bi-chat-dots-fill"></i> Tanya soal pesanan ini</a>
                <a href="/shop/riwayat" class="btn-action btn-outline-action"><i class="bi bi-arrow-left"></i> Kembali ke Riwayat</a>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>

<!-- ═══ MODAL: KONFIRMASI TERIMA ═══ -->
<div class="modal-backdrop-custom" id="modalTerima">
    <div class="modal-box" style="max-width:400px">
        <div class="modal-strip amber"></div>
        <div class="modal-box-body">
            <div class="modal-box-emoji">📬</div>
            <h5>Konfirmasi Penerimaan</h5>
            <p>Pastikan semua barang sudah diterima dalam kondisi baik sebelum konfirmasi.</p>
        </div>
        <div class="modal-box-footer">
            <button class="btn-modal-cancel" onclick="tutupModal()">Batal</button>
            <button class="btn-modal-confirm amber" id="btnSubmitTerima" onclick="submitTerima()">
                <i class="bi bi-check-circle-fill" id="iconTerima"></i>
                <span id="lblTerima">Sudah Terima</span>
            </button>
        </div>
    </div>
</div>

<!-- ═══ MODAL: PILIH ALASAN BATAL ═══ -->
<div class="modal-backdrop-custom" id="modalBatal">
    <div class="modal-box" style="max-width:420px">
        <div class="modal-strip danger"></div>
        <div class="modal-box-body">
            <div class="modal-box-emoji">🚫</div>
            <h5>Batalkan Pesanan?</h5>
            <p>Pilih alasan pembatalan untuk melanjutkan.</p>
            <div style="margin-top:14px">
                <select id="cancelReason" class="m-field">
                    <option value="">— Pilih Alasan —</option>
                    <option value="Salah pesan produk">Salah pesan produk</option>
                    <option value="Ingin ganti alamat">Ingin ganti alamat</option>
                    <option value="Menemukan harga lebih murah">Menemukan harga lebih murah</option>
                    <option value="Berubah pikiran">Berubah pikiran</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
                <textarea id="cancelReasonLain" rows="2" class="m-field" style="display:none;margin-top:8px;resize:none" placeholder="Tuliskan alasan lainnya..."></textarea>
            </div>
            <div id="cancelError" class="m-err"></div>
        </div>
        <div class="modal-box-footer">
            <button class="btn-modal-cancel" onclick="tutupModal()">Tidak Jadi</button>
            <button class="btn-modal-confirm danger" onclick="lanjutKeRefund()">
                <i class="bi bi-arrow-right"></i> Lanjutkan
            </button>
        </div>
    </div>
</div>

<!-- ═══ MODAL: REFUND 85% (dibayar) ═══ -->
<div class="modal-backdrop-custom" id="modalRefund">
    <div class="modal-box">
        <div class="modal-strip danger"></div>
        <div class="modal-box-body">
            <div class="modal-box-emoji">💰</div>
            <h5>Batalkan & Ajukan Refund</h5>
            <div class="m-info-box m-info-amber" style="margin-top:12px">
                <i class="bi bi-info-circle-fill flex-shrink-0"></i>
                <div>Karena pembatalan dilakukan oleh kamu, terdapat <strong>potongan admin 15%</strong> dari total pesanan.</div>
            </div>
            <div class="m-breakdown">
                <div class="m-br-row"><span>Total pesanan</span><strong id="refund_total_disp"></strong></div>
                <div class="m-br-row"><span style="color:#DC2626">Potongan admin (15%)</span><strong style="color:#DC2626" id="refund_fee_disp"></strong></div>
                <div class="m-br-row tot"><span style="color:#16A34A;font-weight:800">Refund yang kamu terima (85%)</span><strong style="color:#16A34A" id="refund_nominal_disp"></strong></div>
            </div>
            <div class="bank-fields-wrap">
                <div class="bank-fields-title"><i class="bi bi-bank"></i> Rekening Tujuan Refund</div>
                <div style="display:flex;flex-direction:column;gap:10px">
                    <div><label class="m-lbl">Nama Pemilik <span class="m-req">*</span></label><input type="text" id="refund_nama" class="m-field" placeholder="Sesuai buku tabungan"></div>
                    <div>
                        <label class="m-lbl">Nama Bank <span class="m-req">*</span></label>
                        <select id="refund_bank" class="m-field">
                            <option value="">— Pilih Bank —</option>
                            <optgroup label="Bank Umum"><option>BCA</option><option>BRI</option><option>BNI</option><option>Mandiri</option><option>BSI</option><option>BTN</option><option>CIMB Niaga</option></optgroup>
                            <optgroup label="E-Wallet"><option>GoPay</option><option>OVO</option><option>DANA</option><option>ShopeePay</option></optgroup>
                            <option>Lainnya</option>
                        </select>
                    </div>
                    <div>
                        <label class="m-lbl">Nomor Rekening / HP <span class="m-req">*</span></label>
                        <input type="text" id="refund_no_rek" class="m-field" placeholder="Nomor rekening atau HP" inputmode="numeric">
                        <div class="m-hint">Pastikan nomor benar — dana tidak dapat dikembalikan jika salah.</div>
                    </div>
                </div>
            </div>
            <div id="refundError" class="m-err"></div>
        </div>
        <div class="modal-box-footer">
            <button class="btn-modal-cancel" onclick="tutupModalRefund()">Kembali</button>
            <button class="btn-modal-confirm danger" id="btnSubmitRefund" onclick="submitBatalWithRefund()">
                <span class="spinner-sm" id="spinnerRefund" style="display:none"></span>
                <i class="bi bi-x-circle" id="iconRefund"></i>
                <span id="lblRefund">Batalkan & Refund</span>
            </button>
        </div>
    </div>
</div>

<!-- ═══ MODAL: ISI REKENING (admin cancel) ═══ -->
<div class="modal-backdrop-custom" id="modalRekening">
    <div class="modal-box">
        <div class="modal-strip amber"></div>
        <div class="modal-box-body">
            <div class="modal-box-emoji">🏦</div>
            <h5>Isi Data Rekening Refund</h5>
            <div class="m-info-box m-info-amber" style="margin-top:12px">
                <i class="bi bi-info-circle-fill"></i>
                <div>Pesanan <strong><?= esc($order['kode_order']) ?></strong> — Refund <strong>100%: Rp <?= number_format($refundAmt, 0, ',', '.') ?></strong>.<br>Masukkan rekening <strong>atas namamu sendiri</strong>.</div>
            </div>
            <div style="display:flex;flex-direction:column;gap:12px;margin-top:4px">
                <div><label class="m-lbl">Nama Pemilik Rekening <span class="m-req">*</span></label><input type="text" id="rekNama" class="m-field" placeholder="Sesuai buku tabungan / ATM"></div>
                <div>
                    <label class="m-lbl">Nama Bank <span class="m-req">*</span></label>
                    <select id="rekBank" class="m-field">
                        <option value="">— Pilih Bank —</option>
                        <optgroup label="Bank Umum"><option>BCA</option><option>BRI</option><option>BNI</option><option>Mandiri</option><option>BSI</option></optgroup>
                        <optgroup label="E-Wallet"><option>GoPay</option><option>OVO</option><option>DANA</option><option>ShopeePay</option></optgroup>
                    </select>
                </div>
                <div>
                    <label class="m-lbl">Nomor Rekening / HP <span class="m-req">*</span></label>
                    <input type="text" id="rekNoRek" class="m-field" placeholder="Nomor rekening atau HP" inputmode="numeric">
                    <div class="m-hint">Pastikan nomor benar — dana tidak dapat dikembalikan jika salah.</div>
                </div>
            </div>
            <div id="errRekening" class="m-err"></div>
        </div>
        <div class="modal-box-footer">
            <button class="btn-modal-cancel" onclick="tutupModal()">Nanti Saja</button>
            <button class="btn-modal-confirm" id="btnKirimRek" onclick="kirimDataRekening(<?= $order['id'] ?>)">
                <span class="spinner-sm" id="spinnerRek" style="display:none"></span>
                <i class="bi bi-send-fill" id="iconRek"></i>
                <span id="lblRek">Kirim Data Rekening</span>
            </button>
        </div>
    </div>
</div>

<!-- ═══ MODAL: NOTIF (sukses / error) ═══ -->
<div class="modal-backdrop-custom" id="modalNotif">
    <div class="modal-box" style="max-width:360px">
        <div class="modal-strip" id="notifStrip"></div>
        <div class="modal-box-body">
            <div class="modal-box-emoji" id="notifEmoji">✅</div>
            <h5 id="notifTitle">Berhasil</h5>
            <p id="notifMessage"></p>
        </div>
        <div class="modal-box-footer">
            <button class="btn-modal-confirm amber" id="btnNotifOk" onclick="tutupNotif()">
                <i class="bi bi-check"></i> Tutup
            </button>
        </div>
    </div>
</div>

<!-- ═══ MODAL: BUKTI BAYAR ═══ -->
<div class="modal-backdrop-custom" id="modalBukti" onclick="if(event.target===this)tutupModal()">
    <div class="modal-box" style="max-width:480px">
        <div class="modal-strip ink"></div>
        <div class="modal-box-body">
            <div class="modal-box-emoji">🧾</div>
            <h5>Bukti Pembayaran</h5>
            <div style="margin:12px 0;border-radius:10px;overflow:hidden;border:1px solid var(--smoke)">
                <img id="buktiImg" src="" alt="Bukti Bayar" style="width:100%;display:block;max-height:340px;object-fit:contain;background:var(--c-50)">
            </div>
            <a id="buktiDownload" href="" target="_blank"
               style="display:flex;align-items:center;justify-content:center;gap:6px;background:var(--ink-dk);color:#fff;text-decoration:none;padding:10px;border-radius:var(--r-xs);font-size:12px;font-weight:700;font-family:var(--ff-body,sans-serif)">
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
let CSRF_HASH   = '<?= csrf_hash() ?>';

let targetOrderId = null;
let targetTotal   = 0;
let hasRefund     = false;
let notifCallback = null;

function fmt(n) { return 'Rp ' + parseInt(n).toLocaleString('id-ID'); }

function tutupModal() {
    document.querySelectorAll('.modal-backdrop-custom').forEach(m => m.classList.remove('show'));
}
function tutupModalRefund() {
    document.getElementById('modalRefund').classList.remove('show');
    document.getElementById('modalBatal').classList.add('show');
}
function tutupNotif() {
    document.getElementById('modalNotif').classList.remove('show');
    if (notifCallback) { notifCallback(); notifCallback = null; }
}

function showNotif(type, title, message, cb = null) {
    const strip = document.getElementById('notifStrip');
    strip.className = 'modal-strip ' + (type === 'success' ? 'green' : type === 'error' ? 'danger' : 'amber');
    document.getElementById('notifEmoji').textContent = type === 'success' ? '✅' : type === 'error' ? '❌' : 'ℹ️';
    document.getElementById('notifTitle').textContent = title;
    document.getElementById('notifMessage').textContent = message;
    notifCallback = cb;
    document.getElementById('modalNotif').classList.add('show');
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

/* Konfirmasi Terima */
function bukaModalTerima(orderId) {
    targetOrderId = orderId;
    const btn = document.getElementById('btnSubmitTerima');
    btn.disabled = false;
    document.getElementById('iconTerima').style.display = 'inline-block';
    document.getElementById('lblTerima').textContent = 'Sudah Terima';
    document.getElementById('modalTerima').classList.add('show');
}

async function submitTerima() {
    const btn = document.getElementById('btnSubmitTerima');
    btn.disabled = true;
    document.getElementById('iconTerima').style.display = 'none';
    document.getElementById('lblTerima').textContent = 'Memproses…';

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
            showNotif('success', 'Berhasil!', d.message || 'Pesanan berhasil dikonfirmasi diterima.', () => {
                location.href = '/shop/riwayat/detail/' + targetOrderId;
            });
        } else {
            showNotif('error', 'Gagal', d.message || 'Gagal mengonfirmasi pesanan.');
        }
    } catch(e) {
        tutupModal();
        showNotif('error', 'Koneksi Error', 'Tidak dapat terhubung. Silakan coba lagi.');
    }
}

/* Batalkan */
function bukaModalBatal(orderId, kodeOrder, total, status, metode) {
    targetOrderId = orderId;
    targetTotal   = parseInt(total) || 0;
    hasRefund     = (status === 'dibayar' && metode !== 'cod');
    document.getElementById('cancelReason').value = '';
    document.getElementById('cancelReasonLain').style.display = 'none';
    document.getElementById('cancelReasonLain').value = '';
    showFieldErr('cancelError', '');
    document.getElementById('modalBatal').classList.add('show');
}

function lanjutKeRefund() {
    const sel  = document.getElementById('cancelReason');
    const lain = document.getElementById('cancelReasonLain');
    showFieldErr('cancelError', '');
    if (!sel.value) { showFieldErr('cancelError', 'Pilih alasan pembatalan terlebih dahulu.'); return; }
    if (sel.value === 'Lainnya' && !lain.value.trim()) { showFieldErr('cancelError', 'Tulis alasan pembatalan.'); return; }
    document.getElementById('modalBatal').classList.remove('show');
    if (hasRefund && targetTotal > 0) {
        const fee = Math.round(targetTotal * 0.15);
        const rfnd = Math.round(targetTotal * 0.85);
        document.getElementById('refund_total_disp').textContent   = fmt(targetTotal);
        document.getElementById('refund_fee_disp').textContent     = fmt(fee);
        document.getElementById('refund_nominal_disp').textContent = fmt(rfnd);
        document.getElementById('refund_nama').value   = '';
        document.getElementById('refund_bank').value   = '';
        document.getElementById('refund_no_rek').value = '';
        showFieldErr('refundError', '');
        const btn = document.getElementById('btnSubmitRefund');
        btn.disabled = false;
        document.getElementById('spinnerRefund').style.display = 'none';
        document.getElementById('iconRefund').style.display = 'inline-block';
        document.getElementById('lblRefund').textContent = 'Batalkan & Refund';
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
    try { return JSON.parse(text); } catch(e) { throw new Error('PARSE_ERROR'); }
}

async function submitBatalLangsung() {
    try {
        const d = await kirimBatal();
        tutupModal();
        if (d.success) {
            showNotif('success', 'Berhasil!', d.message || 'Pesanan berhasil dibatalkan.', () => {
                location.href = '/shop/riwayat';
            });
        } else {
            showNotif('error', 'Gagal', d.message || 'Gagal membatalkan pesanan.');
        }
    } catch(e) {
        tutupModal();
        showNotif('error', 'Koneksi Error', 'Tidak dapat terhubung. Silakan coba lagi.');
    }
}

async function submitBatalWithRefund() {
    const nama  = document.getElementById('refund_nama').value.trim();
    const noRek = document.getElementById('refund_no_rek').value.trim();
    const bank  = document.getElementById('refund_bank').value;
    showFieldErr('refundError', '');
    if (!nama)  { showFieldErr('refundError', 'Nama pemilik rekening wajib diisi.'); return; }
    if (!bank)  { showFieldErr('refundError', 'Pilih nama bank.'); return; }
    if (!noRek) { showFieldErr('refundError', 'Nomor rekening wajib diisi.'); return; }
    if (!/^\d{6,20}$/.test(noRek.replace(/\s/g, ''))) { showFieldErr('refundError', 'Nomor rekening tidak valid (6–20 digit angka).'); return; }
    const btn = document.getElementById('btnSubmitRefund');
    btn.disabled = true;
    document.getElementById('spinnerRefund').style.display = 'inline-block';
    document.getElementById('iconRefund').style.display = 'none';
    document.getElementById('lblRefund').textContent = 'Memproses…';
    try {
        const d = await kirimBatal({ refund_nama: nama, refund_no_rek: noRek, refund_bank: bank });
        tutupModal();
        if (d.success) {
            showNotif('success', 'Berhasil!', d.message || 'Pesanan dibatalkan dan refund diajukan.', () => {
                location.href = '/shop/riwayat';
            });
        } else {
            showFieldErr('refundError', d.message || 'Terjadi kesalahan.');
            btn.disabled = false;
            document.getElementById('spinnerRefund').style.display = 'none';
            document.getElementById('iconRefund').style.display = 'inline-block';
            document.getElementById('lblRefund').textContent = 'Batalkan & Refund';
            document.getElementById('modalRefund').classList.add('show');
        }
    } catch(e) {
        showFieldErr('refundError', 'Koneksi error. Coba lagi.');
        btn.disabled = false;
        document.getElementById('spinnerRefund').style.display = 'none';
        document.getElementById('iconRefund').style.display = 'inline-block';
        document.getElementById('lblRefund').textContent = 'Batalkan & Refund';
        document.getElementById('modalRefund').classList.add('show');
    }
}

/* Isi Rekening Admin Cancel */
function bukaModalRekening() {
    document.getElementById('rekNama').value = '';
    document.getElementById('rekBank').value = '';
    document.getElementById('rekNoRek').value = '';
    showFieldErr('errRekening', '');
    document.getElementById('modalRekening').classList.add('show');
}

async function kirimDataRekening(orderId) {
    const nama  = document.getElementById('rekNama').value.trim();
    const bank  = document.getElementById('rekBank').value;
    const noRek = document.getElementById('rekNoRek').value.trim();
    showFieldErr('errRekening', '');
    if (!nama || !bank || !noRek) { showFieldErr('errRekening', 'Semua field wajib diisi!'); return; }
    if (!/^\d{6,20}$/.test(noRek.replace(/\s/g, ''))) { showFieldErr('errRekening', 'Nomor rekening tidak valid (6–20 digit angka).'); return; }
    const btn = document.getElementById('btnKirimRek');
    btn.disabled = true;
    document.getElementById('spinnerRek').style.display = 'inline-block';
    document.getElementById('iconRek').style.display = 'none';
    document.getElementById('lblRek').textContent = 'Mengirim…';
    await freshCsrf();
    try {
        const r = await fetch('/shop/submit-rekening-refund/' + orderId, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ [CSRF_NAME]: CSRF_HASH, refund_nama: nama, refund_bank: bank, refund_no_rek: noRek })
        });
        const d = await r.json();
        tutupModal();
        if (d.success) {
            showNotif('success', 'Berhasil!', 'Data rekening berhasil disimpan.', () => location.reload());
        } else {
            showFieldErr('errRekening', d.message || 'Terjadi kesalahan.');
            btn.disabled = false;
            document.getElementById('spinnerRek').style.display = 'none';
            document.getElementById('iconRek').style.display = 'inline-block';
            document.getElementById('lblRek').textContent = 'Kirim Data Rekening';
            document.getElementById('modalRekening').classList.add('show');
        }
    } catch(e) {
        showFieldErr('errRekening', 'Koneksi gagal. Coba lagi.');
        btn.disabled = false;
        document.getElementById('spinnerRek').style.display = 'none';
        document.getElementById('iconRek').style.display = 'inline-block';
        document.getElementById('lblRek').textContent = 'Kirim Data Rekening';
        document.getElementById('modalRekening').classList.add('show');
    }
}

/* Bukti Bayar */
function lihatBukti(url) {
    document.getElementById('buktiImg').src = url;
    document.getElementById('buktiDownload').href = url;
    document.getElementById('modalBukti').classList.add('show');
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
        el.addEventListener('click', e => {
            if (e.target === el && el.id !== 'modalNotif') tutupModal();
        });
    });
});
</script>

<?= $this->endSection() ?>
