<?php $this->extend('layouts/admin') ?>
<?php $this->section('content') ?>

<style>
/* ═══════════════════════════════════════
   DASHBOARD — K-ZOR Admin (Enhanced)
═══════════════════════════════════════ */

.dash-eyebrow {
    display: block; font-size: 9px; font-weight: 700;
    letter-spacing: 3px; text-transform: uppercase;
    color: var(--gold); margin-bottom: 4px;
}
.dash-section-title {
    font-family: var(--ff-display);
    font-size: clamp(1.5rem, 2.5vw, 2rem);
    font-weight: 600; color: var(--ink-dk); line-height: 1.2;
}

/* ── Revenue Hero Card ── */
.revenue-hero {
    background: var(--ink-dk);
    border-radius: var(--r-lg);
    padding: 28px 30px;
    color: var(--white);
    position: relative; overflow: hidden;
    box-shadow: var(--sh-md);
}
.revenue-hero::before {
    content: '';
    position: absolute; top: -60px; right: -60px;
    width: 240px; height: 240px; border-radius: 50%;
    background: radial-gradient(circle, rgba(184,150,62,.12) 0%, transparent 70%);
    pointer-events: none;
}
.revenue-hero::after {
    content: '';
    position: absolute; bottom: -30px; left: 40%;
    width: 160px; height: 160px; border-radius: 50%;
    background: radial-gradient(circle, rgba(212,174,106,.07) 0%, transparent 65%);
    pointer-events: none;
}
.revenue-hero > * { position: relative; z-index: 1; }
.rh-eyebrow {
    font-size: 9px; font-weight: 700; letter-spacing: 3px;
    text-transform: uppercase; color: var(--gold-lt);
    display: flex; align-items: center; gap: 7px; margin-bottom: 10px;
}
.rh-eyebrow::before { content: ''; width: 18px; height: 1px; background: var(--gold); }
.rh-amount {
    font-family: var(--ff-display);
    font-size: clamp(1.9rem, 3.5vw, 2.9rem);
    font-weight: 700; line-height: 1; margin-bottom: 6px;
    letter-spacing: -.5px;
}
.rh-sub { font-size: 12px; color: rgba(255,255,255,.35); letter-spacing: .5px; }
.rh-pills { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 22px; }
.rh-pill {
    flex: 1; min-width: 130px;
    border: 1px solid rgba(255,255,255,.1);
    border-radius: var(--r-sm); padding: 12px 16px;
    background: rgba(255,255,255,.04);
    transition: background var(--t), border-color var(--t);
}
.rh-pill:hover { background: rgba(255,255,255,.07); border-color: rgba(255,255,255,.18); }
.rh-pill-label {
    font-size: 9px; font-weight: 700; letter-spacing: 2px;
    text-transform: uppercase; color: rgba(255,255,255,.35); margin-bottom: 5px;
}
.rh-pill-value {
    font-family: var(--ff-display); font-size: 1.15rem; font-weight: 600; color: var(--white);
}
.rh-pill.gold { border-color: rgba(184,150,62,.3); background: rgba(184,150,62,.09); }
.rh-pill.gold .rh-pill-value { color: var(--gold-lt); }
.rh-pill.red { border-color: rgba(239,68,68,.3); background: rgba(239,68,68,.09); }
.rh-pill.red .rh-pill-value { color: #FCA5A5; }

/* ── Stat Cards ── */
.stat-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 14px; }
@media(max-width:992px){ .stat-grid { grid-template-columns: repeat(4,1fr); } }
@media(max-width:768px){ .stat-grid { grid-template-columns: repeat(2,1fr); } }
@media(max-width:420px){ .stat-grid { grid-template-columns: 1fr 1fr; gap: 10px; } }

.stat-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    padding: 16px 18px;
    position: relative; overflow: hidden;
    transition: border-color var(--t), box-shadow var(--t), transform var(--t);
}
.stat-card:hover {
    border-color: var(--stone);
    box-shadow: var(--sh-md);
    transform: translateY(-3px);
}
.stat-card-accent {
    position: absolute; top: 0; left: 0;
    width: 3px; height: 100%; border-radius: 3px 0 0 3px;
}
.stat-card-icon {
    width: 34px; height: 34px; border-radius: var(--r-xs);
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; margin-bottom: 11px; flex-shrink: 0;
}
.stat-card-value {
    font-family: var(--ff-display);
    font-size: 1.6rem; font-weight: 700;
    color: var(--ink-dk); line-height: 1; margin-bottom: 4px;
}
.stat-card-label {
    font-size: 9px; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; color: var(--muted);
}
.sc--gold .stat-card-accent   { background: var(--gold); }
.sc--gold .stat-card-icon     { background: var(--gold-pale); color: var(--gold-dk); }
.sc--green .stat-card-accent  { background: #22C55E; }
.sc--green .stat-card-icon    { background: #F0FDF4; color: #15803D; }
.sc--amber .stat-card-accent  { background: #F59E0B; }
.sc--amber .stat-card-icon    { background: #FFFBEB; color: #B45309; }
.sc--red .stat-card-accent    { background: #EF4444; }
.sc--red .stat-card-icon      { background: #FEF2F2; color: #C62828; }
.sc--blue .stat-card-accent   { background: #3B82F6; }
.sc--blue .stat-card-icon     { background: #EFF6FF; color: #1D4ED8; }
.sc--sky .stat-card-accent    { background: #06B6D4; }
.sc--sky .stat-card-icon      { background: #ECFEFF; color: #0E7490; }
.sc--indigo .stat-card-accent { background: #6366F1; }
.sc--indigo .stat-card-icon   { background: #EEF2FF; color: #3730A3; }
.sc--ink .stat-card-accent    { background: var(--ink-dk); }
.sc--ink .stat-card-icon      { background: var(--c-100); color: var(--ink-lt); }
.sc--purple .stat-card-accent { background: #8B5CF6; }
.sc--purple .stat-card-icon   { background: #F5F3FF; color: #6D28D9; }

/* ── Section Card ── */
.dash-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    overflow: hidden;
    box-shadow: var(--sh-xs);
}
.dash-card-head {
    padding: 12px 18px;
    border-bottom: 1px solid var(--border);
    background: var(--c-50);
    display: flex; align-items: center; justify-content: space-between; gap: 10px;
}
.dash-card-title {
    font-size: 10px; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; color: var(--gold-dk);
    display: flex; align-items: center; gap: 6px;
}
.dash-card-link {
    font-size: 11px; font-weight: 600; color: var(--gold-dk);
    text-decoration: none; display: flex; align-items: center; gap: 4px;
    transition: color var(--t);
}
.dash-card-link:hover { color: var(--ink-dk); }

/* ── Table ── */
.dash-tbl { width: 100%; border-collapse: collapse; font-size: 12px; }
.dash-tbl thead th {
    background: var(--c-50); padding: 8px 14px;
    font-size: 9px; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; color: var(--muted);
    border-bottom: 1px solid var(--border); text-align: left;
}
.dash-tbl thead th.tr { text-align: right; }
.dash-tbl thead th.tc { text-align: center; }
.dash-tbl tbody td {
    padding: 9px 14px; border-bottom: 1px solid var(--c-100);
    vertical-align: middle; color: var(--ink);
}
.dash-tbl tbody td.tr { text-align: right; }
.dash-tbl tbody td.tc { text-align: center; }
.dash-tbl tbody tr:hover { background: var(--c-50); }
.dash-tbl tbody tr:last-child td { border-bottom: none; }

/* Rank badge */
.rank-badge {
    display: inline-flex; align-items: center; justify-content: center;
    width: 24px; height: 24px; border-radius: 50%;
    font-size: 10px; font-weight: 800; flex-shrink: 0;
}
.rank-1 { background: #FEF9C3; color: #A16207; border: 1px solid #FDE047; }
.rank-2 { background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; }
.rank-3 { background: #FEF3C7; color: #92400E; border: 1px solid #FCD34D; }
.rank-4, .rank-5 { background: var(--c-50); color: var(--muted); border: 1px solid var(--smoke); }

/* Avatar */
.cust-avatar {
    width: 30px; height: 30px; border-radius: 50%;
    background: var(--gold-pale); border: 1px solid rgba(184,150,62,.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700; color: var(--gold-dk); flex-shrink: 0;
}

/* Progress bar */
.prod-bar-wrap { width: 100%; background: var(--c-100); border-radius: 4px; height: 5px; margin-top: 3px; }
.prod-bar { height: 5px; border-radius: 4px; background: var(--gold); }

/* ── Order Status Pill Row ── */
.status-pill-row { display: flex; gap: 8px; flex-wrap: wrap; }
.status-pill {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 11px; border-radius: 40px;
    font-size: 11px; font-weight: 600;
}
.sp-selesai   { background: #DCFCE7; color: #15803D; }
.sp-dikirim   { background: #E0F2FE; color: #075985; }
.sp-diproses  { background: #CFFAFE; color: #0E7490; }
.sp-dibayar   { background: #EEF2FF; color: #3730A3; }
.sp-pending   { background: #FEF3C7; color: #92400E; }
.sp-batal     { background: #FEE2E2; color: #991B1B; }

/* ── Shortcut Cards ── */
.shortcut-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--r-md); padding: 22px 18px;
    text-align: center; height: 100%;
    transition: border-color var(--t), box-shadow var(--t), transform var(--t);
    display: flex; flex-direction: column; align-items: center;
}
.shortcut-card:hover {
    border-color: var(--gold); box-shadow: var(--sh-md);
    transform: translateY(-4px);
}
.shortcut-icon {
    width: 52px; height: 52px; border-radius: var(--r-md);
    display: flex; align-items: center; justify-content: center;
    font-size: 24px; margin: 0 auto 14px;
    background: var(--c-50); border: 1px solid var(--border);
    transition: background var(--t), border-color var(--t);
}
.shortcut-card:hover .shortcut-icon { background: var(--gold-pale); border-color: rgba(184,150,62,.3); }
.shortcut-card h6 { font-size: 14px; font-weight: 600; color: var(--ink-dk); margin-bottom: 5px; }
.shortcut-card p  { font-size: 12px; color: var(--muted); line-height: 1.55; margin-bottom: 16px; flex: 1; }

/* ── Pending Alert Banner ── */
.pending-banner {
    background: var(--gold-pale); border: 1px solid rgba(184,150,62,.3);
    border-left: 3px solid var(--gold); border-radius: var(--r-sm);
    padding: 13px 18px; display: flex; align-items: center; gap: 12px;
    font-size: 13px; color: var(--ink);
}
.pending-banner i { color: var(--gold-dk); font-size: 16px; flex-shrink: 0; }
.pending-banner a { color: var(--gold-dk); font-weight: 700; text-decoration: none; margin-left: 6px; }
.pending-banner a:hover { text-decoration: underline; }

/* ── Divider ── */
.dash-gold-divider {
    height: 1px;
    background: linear-gradient(to right, transparent, var(--gold), transparent);
    margin: 8px 0;
}

/* Reveal */
.dash-reveal { opacity:0; transform:translateY(18px); animation:dashReveal .5s var(--ease) forwards; }
@keyframes dashReveal { to{opacity:1;transform:translateY(0)} }
.delay-1{animation-delay:.07s} .delay-2{animation-delay:.14s}
.delay-3{animation-delay:.21s} .delay-4{animation-delay:.28s}
.delay-5{animation-delay:.35s} .delay-6{animation-delay:.42s}
.delay-7{animation-delay:.49s} .delay-8{animation-delay:.56s}

@media(max-width:576px){
    .revenue-hero { padding: 20px 18px; }
    .rh-amount { font-size: 1.7rem; }
    .rh-pill { min-width: 110px; padding: 10px 12px; }
    .stat-card { padding: 14px 16px; }
    .stat-card-value { font-size: 1.35rem; }
}
</style>

<!-- ════════════ HEADER ════════════ -->
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 dash-reveal">
    <div>
        <span class="dash-eyebrow">Panel Manajemen</span>
        <h1 class="dash-section-title">Ringkasan Toko</h1>
    </div>
    <div style="font-size:12px;color:var(--muted);display:flex;align-items:center;gap:6px">
        <i class="bi bi-circle-fill" style="font-size:6px;color:#22C55E"></i>
        Sistem Aktif &nbsp;·&nbsp; <?= date('d F Y') ?>
    </div>
</div>

<!-- ════════════ PENDING ALERT ════════════ -->
<?php if ($order_pending > 0): ?>
<div class="pending-banner mb-4 dash-reveal">
    <i class="bi bi-clock-history"></i>
    <div>
        Ada <strong><?= $order_pending ?> pesanan pending</strong> yang menunggu diproses.
        <a href="/admin/orders">Proses sekarang →</a>
    </div>
</div>
<?php endif; ?>

<!-- ════════════ REVENUE HERO ════════════ -->
<div class="revenue-hero mb-4 dash-reveal delay-1">
    <div class="rh-eyebrow">Total Pendapatan Bersih (All Time)</div>
    <div class="rh-amount">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></div>
    <div class="rh-sub">Revenue order selesai + fee cancel 15% dari semua pesanan</div>
    <div class="rh-pills">
        <div class="rh-pill">
            <div class="rh-pill-label">Revenue Selesai</div>
            <div class="rh-pill-value">Rp <?= number_format($total_revenue, 0, ',', '.') ?></div>
        </div>
        <div class="rh-pill gold">
            <div class="rh-pill-label">Fee Cancel (15%)</div>
            <div class="rh-pill-value">Rp <?= number_format($total_fee_cancel, 0, ',', '.') ?></div>
        </div>
        <div class="rh-pill">
            <div class="rh-pill-label">Order Selesai</div>
            <div class="rh-pill-value"><?= number_format($order_selesai) ?> order</div>
        </div>
        <div class="rh-pill red">
            <div class="rh-pill-label">Order Dibatalkan</div>
            <div class="rh-pill-value"><?= number_format($order_batal) ?> order</div>
        </div>
    </div>
</div>

<!-- ════════════ STAT CARDS — ROW 1: ORDER STATUS ════════════ -->
<div class="stat-grid mb-3 dash-reveal delay-1">
    <div class="stat-card sc--blue">
        <div class="stat-card-accent"></div>
        <div class="stat-card-icon"><i class="bi bi-receipt"></i></div>
        <div class="stat-card-value"><?= number_format($total_order) ?></div>
        <div class="stat-card-label">Total Order</div>
    </div>
    <div class="stat-card sc--green">
        <div class="stat-card-accent"></div>
        <div class="stat-card-icon"><i class="bi bi-check2-circle"></i></div>
        <div class="stat-card-value"><?= number_format($order_selesai) ?></div>
        <div class="stat-card-label">Selesai</div>
    </div>
    <div class="stat-card sc--sky">
        <div class="stat-card-accent"></div>
        <div class="stat-card-icon"><i class="bi bi-truck"></i></div>
        <div class="stat-card-value"><?= number_format($order_dikirim) ?></div>
        <div class="stat-card-label">Dikirim</div>
    </div>
    <div class="stat-card sc--sky">
        <div class="stat-card-accent"></div>
        <div class="stat-card-icon"><i class="bi bi-gear"></i></div>
        <div class="stat-card-value"><?= number_format($order_diproses) ?></div>
        <div class="stat-card-label">Diproses</div>
    </div>
</div>
<div class="stat-grid mb-4 dash-reveal delay-2">
    <div class="stat-card sc--indigo">
        <div class="stat-card-accent"></div>
        <div class="stat-card-icon"><i class="bi bi-credit-card"></i></div>
        <div class="stat-card-value"><?= number_format($order_dibayar) ?></div>
        <div class="stat-card-label">Dibayar</div>
    </div>
    <div class="stat-card sc--amber">
        <div class="stat-card-accent"></div>
        <div class="stat-card-icon"><i class="bi bi-clock-history"></i></div>
        <div class="stat-card-value"><?= number_format($order_pending) ?></div>
        <div class="stat-card-label">Pending</div>
    </div>
    <div class="stat-card sc--red">
        <div class="stat-card-accent"></div>
        <div class="stat-card-icon"><i class="bi bi-x-circle"></i></div>
        <div class="stat-card-value"><?= number_format($order_batal) ?></div>
        <div class="stat-card-label">Dibatalkan</div>
    </div>
    <div class="stat-card sc--gold">
        <div class="stat-card-accent"></div>
        <div class="stat-card-icon"><i class="bi bi-box-seam"></i></div>
        <div class="stat-card-value"><?= number_format($total_produk) ?></div>
        <div class="stat-card-label">Total Produk</div>
    </div>
</div>

<!-- ════════════ RINGKASAN STATUS ORDER ════════════ -->
<div class="dash-card mb-4 dash-reveal delay-2">
    <div class="dash-card-head">
        <div class="dash-card-title"><i class="bi bi-pie-chart"></i> Distribusi Status Pesanan</div>
        <a href="/admin/orders" class="dash-card-link">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div style="padding:16px 18px">
        <div class="status-pill-row mb-3">
            <span class="status-pill sp-selesai"><i class="bi bi-check2-circle"></i> Selesai: <strong><?= $order_selesai ?></strong></span>
            <span class="status-pill sp-dikirim"><i class="bi bi-truck"></i> Dikirim: <strong><?= $order_dikirim ?></strong></span>
            <span class="status-pill sp-diproses"><i class="bi bi-gear"></i> Diproses: <strong><?= $order_diproses ?></strong></span>
            <span class="status-pill sp-dibayar"><i class="bi bi-credit-card"></i> Dibayar: <strong><?= $order_dibayar ?></strong></span>
            <span class="status-pill sp-pending"><i class="bi bi-clock-history"></i> Pending: <strong><?= $order_pending ?></strong></span>
            <span class="status-pill sp-batal"><i class="bi bi-x-circle"></i> Batal: <strong><?= $order_batal ?></strong></span>
        </div>
        <?php
            $tot          = max(1, $total_order);
$pct_selesai  = round(($order_selesai  / $tot) * 100);
$pct_dikirim  = round(($order_dikirim  / $tot) * 100);
$pct_diproses = round(($order_diproses / $tot) * 100);
$pct_dibayar  = round(($order_dibayar  / $tot) * 100);
$pct_pending  = round(($order_pending  / $tot) * 100);
$pct_batal    = round(($order_batal    / $tot) * 100);
?>
        <!-- Stacked progress bar -->
        <div style="display:flex;height:8px;border-radius:6px;overflow:hidden;gap:1px">
            <div style="width:<?= $pct_selesai ?>%;background:#22C55E" title="Selesai <?= $pct_selesai ?>%"></div>
            <div style="width:<?= $pct_dikirim ?>%;background:#3B82F6" title="Dikirim <?= $pct_dikirim ?>%"></div>
            <div style="width:<?= $pct_diproses ?>%;background:#06B6D4" title="Diproses <?= $pct_diproses ?>%"></div>
            <div style="width:<?= $pct_dibayar ?>%;background:#6366F1" title="Dibayar <?= $pct_dibayar ?>%"></div>
            <div style="width:<?= $pct_pending ?>%;background:#F59E0B" title="Pending <?= $pct_pending ?>%"></div>
            <div style="width:<?= $pct_batal ?>%;background:#EF4444" title="Batal <?= $pct_batal ?>%"></div>
        </div>
        <div style="display:flex;gap:14px;margin-top:8px;flex-wrap:wrap">
            <span style="font-size:10px;color:var(--muted)"><span style="color:#22C55E">●</span> Selesai <?= $pct_selesai ?>%</span>
            <span style="font-size:10px;color:var(--muted)"><span style="color:#3B82F6">●</span> Dikirim <?= $pct_dikirim ?>%</span>
            <span style="font-size:10px;color:var(--muted)"><span style="color:#06B6D4">●</span> Diproses <?= $pct_diproses ?>%</span>
            <span style="font-size:10px;color:var(--muted)"><span style="color:#6366F1">●</span> Dibayar <?= $pct_dibayar ?>%</span>
            <span style="font-size:10px;color:var(--muted)"><span style="color:#F59E0B">●</span> Pending <?= $pct_pending ?>%</span>
            <span style="font-size:10px;color:var(--muted)"><span style="color:#EF4444">●</span> Batal <?= $pct_batal ?>%</span>
        </div>
    </div>
</div>

<!-- Gold Divider -->
<div class="dash-gold-divider mb-4 dash-reveal"></div>

<!-- ════════════ TOP CUSTOMERS + TOP PRODUCTS ════════════ -->
<div class="row g-3 mb-4">
    <!-- Top 5 Customer -->
    <div class="col-lg-6 dash-reveal delay-3">
        <div class="dash-card h-100">
            <div class="dash-card-head">
                <div class="dash-card-title"><i class="bi bi-trophy"></i> Top 5 Customer</div>
                <a href="/admin/orders" class="dash-card-link">Semua <i class="bi bi-arrow-right"></i></a>
            </div>
            <?php if (empty($top_customers)): ?>
            <div style="text-align:center;padding:30px 16px;color:var(--muted);font-size:12px">
                <i class="bi bi-people" style="font-size:32px;opacity:.2;display:block;margin-bottom:8px"></i>
                Belum ada data customer
            </div>
            <?php else: ?>
            <div style="overflow-x:auto">
                <table class="dash-tbl">
                    <thead>
                        <tr>
                            <th style="width:32px">#</th>
                            <th>Customer</th>
                            <th class="tc">Order</th>
                            <th class="tc">Selesai</th>
                            <th class="tr">Total Belanja</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($top_customers as $i => $cust): ?>
                    <tr>
                        <td><span class="rank-badge rank-<?= $i + 1 ?>"><?= $i + 1 ?></span></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px">
                                <div class="cust-avatar"><?= strtoupper(substr($cust['nama'] ?? 'U', 0, 1)) ?></div>
                                <div>
                                    <div style="font-weight:600;color:var(--ink-dk);font-size:12px"><?= esc($cust['nama'] ?? '-') ?></div>
                                    <div style="font-size:10px;color:var(--muted)"><?= esc($cust['hp'] ?? '') ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="tc" style="font-weight:700"><?= $cust['total_order'] ?></td>
                        <td class="tc">
                            <span style="background:#DCFCE7;color:#15803D;padding:2px 7px;border-radius:40px;font-size:10px;font-weight:700">
                                <?= $cust['order_selesai'] ?? 0 ?>
                            </span>
                        </td>
                        <td class="tr" style="font-weight:700;color:var(--gold-dk)">
                            Rp <?= number_format($cust['total_belanja'] ?? 0, 0, ',', '.') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Top 5 Produk Terlaris -->
    <div class="col-lg-6 dash-reveal delay-4">
        <div class="dash-card h-100">
            <div class="dash-card-head">
                <div class="dash-card-title"><i class="bi bi-fire"></i> Top 5 Produk Terlaris</div>
                <a href="/admin/products" class="dash-card-link">Semua <i class="bi bi-arrow-right"></i></a>
            </div>
            <?php if (empty($top_products)): ?>
            <div style="text-align:center;padding:30px 16px;color:var(--muted);font-size:12px">
                <i class="bi bi-box-seam" style="font-size:32px;opacity:.2;display:block;margin-bottom:8px"></i>
                Belum ada data produk terjual
            </div>
            <?php else:
                $max_qty = max(array_column($top_products, 'total_terjual'));
                ?>
            <div style="overflow-x:auto">
                <table class="dash-tbl">
                    <thead>
                        <tr>
                            <th style="width:32px">#</th>
                            <th>Produk</th>
                            <th class="tc">Terjual</th>
                            <th class="tr">Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($top_products as $i => $prod):
                        $pct = $max_qty > 0 ? round(($prod['total_terjual'] / $max_qty) * 100) : 0;
                        ?>
                    <tr>
                        <td><span class="rank-badge rank-<?= $i + 1 ?>"><?= $i + 1 ?></span></td>
                        <td>
                            <div style="font-weight:600;color:var(--ink-dk);font-size:12px"><?= esc($prod['nama_produk']) ?></div>
                            <div class="prod-bar-wrap"><div class="prod-bar" style="width:<?= $pct ?>%"></div></div>
                        </td>
                        <td class="tc" style="font-weight:700"><?= number_format($prod['total_terjual']) ?> pcs</td>
                        <td class="tr" style="font-weight:700;color:#15803D">
                            Rp <?= number_format($prod['revenue_selesai'] ?? 0, 0, ',', '.') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ════════════ RECENT ORDERS ════════════ -->
<div class="dash-card mb-4 dash-reveal delay-5">
    <div class="dash-card-head">
        <div class="dash-card-title"><i class="bi bi-clock-history"></i> 10 Pesanan Terbaru</div>
        <a href="/admin/orders" class="dash-card-link">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <?php if (empty($recent_orders)): ?>
    <div style="text-align:center;padding:30px 16px;color:var(--muted);font-size:12px">
        <i class="bi bi-receipt" style="font-size:32px;opacity:.2;display:block;margin-bottom:8px"></i>
        Belum ada pesanan
    </div>
    <?php else: ?>
    <div style="overflow-x:auto">
        <table class="dash-tbl">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Produk</th>
                    <th class="tc">Status</th>
                    <th class="tr">Total</th>
                    <th class="tc">Tanggal</th>
                    <th class="tc">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($recent_orders as $ord):
                $statusMap = [
                    'selesai'    => ['cls' => 'sp-selesai',  'icon' => 'bi-check2-circle'],
                    'dikirim'    => ['cls' => 'sp-dikirim',  'icon' => 'bi-truck'],
                    'diproses'   => ['cls' => 'sp-diproses', 'icon' => 'bi-gear'],
                    'dibayar'    => ['cls' => 'sp-dibayar',  'icon' => 'bi-credit-card'],
                    'pending'    => ['cls' => 'sp-pending',  'icon' => 'bi-clock-history'],
                    'dibatalkan' => ['cls' => 'sp-batal',    'icon' => 'bi-x-circle'],
                ];
                $sm = $statusMap[$ord['status']] ?? ['cls' => 'sp-pending', 'icon' => 'bi-clock-history'];
                ?>
            <tr>
                <td>
                    <a href="/admin/orders/<?= $ord['id'] ?>" style="font-family:monospace;font-weight:700;font-size:11px;color:var(--gold-dk);text-decoration:none">
                        #<?= $ord['id'] ?>
                    </a>
                </td>
                <td style="font-weight:600;font-size:12px"><?= esc($ord['nama_customer'] ?? '-') ?></td>
                <td style="color:var(--muted);font-size:11px;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                    <?= esc($ord['nama_produk'] ?? '-') ?>
                </td>
                <td class="tc">
                    <span class="status-pill <?= $sm['cls'] ?>" style="font-size:10px;padding:3px 9px">
                        <i class="bi <?= $sm['icon'] ?>"></i> <?= ucfirst($ord['status']) ?>
                    </span>
                </td>
                <td class="tr" style="font-weight:700;color:var(--ink-dk)">
                    Rp <?= number_format($ord['total'] ?? 0, 0, ',', '.') ?>
                </td>
                <td class="tc" style="font-size:11px;color:var(--muted)"><?= date('d/m/Y H:i', strtotime($ord['created_at'])) ?></td>
                <td class="tc">
                    <a href="/admin/orders/<?= $ord['id'] ?>" style="font-size:10px;color:var(--gold-dk);font-weight:700;text-decoration:none">
                        Detail <i class="bi bi-arrow-right"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- Gold Divider -->
<div class="dash-gold-divider mb-4 dash-reveal"></div>

<!-- ════════════ SHORTCUT CARDS ════════════ -->
<div class="mb-3 dash-reveal delay-6">
    <span class="dash-eyebrow">Akses Cepat</span>
    <div style="font-family:var(--ff-display);font-size:1.35rem;font-weight:600;color:var(--ink-dk)">Kelola Toko</div>
</div>
<div class="row g-3 dash-reveal delay-6">
    <div class="col-6 col-md-3">
        <div class="shortcut-card">
            <div class="shortcut-icon">📦</div>
            <h6>Kelola Produk</h6>
            <p>Tambah, edit, hapus produk &amp; upload gambar</p>
            <a href="/admin/products" class="btn-admin-primary" style="width:100%;justify-content:center">
                <i class="bi bi-box-seam"></i> Kelola
            </a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="shortcut-card">
            <div class="shortcut-icon">🏷️</div>
            <h6>Kelola Kategori</h6>
            <p>Atur kategori produk untuk filter di toko</p>
            <a href="/admin/categories" class="btn-admin-gold" style="width:100%;justify-content:center">
                <i class="bi bi-tags"></i> Kelola
            </a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="shortcut-card">
            <div class="shortcut-icon">🧾</div>
            <h6>Kelola Pesanan</h6>
            <p>Lihat dan update status pesanan masuk</p>
            <a href="/admin/orders" class="btn-admin-outline" style="width:100%;justify-content:center">
                <i class="bi bi-receipt"></i> Kelola
            </a>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="shortcut-card">
            <div class="shortcut-icon">📊</div>
            <h6>Laporan Penjualan</h6>
            <p>Lihat laporan penjualan harian dan bulanan</p>
            <a href="/admin/laporan/harian" class="btn-admin-outline" style="width:100%;justify-content:center">
                <i class="bi bi-graph-up"></i> Lihat
            </a>
        </div>
    </div>
</div>

<?php $this->endSection() ?>
