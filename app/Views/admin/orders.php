<?php $this->extend('layouts/admin') ?>
<?php $this->section('content') ?>

<style>
/* ═══════════════════════════════════════
   ORDERS INDEX — K-ZOR Admin
   Selaras penuh dengan layouts/admin.php
═══════════════════════════════════════ */

/* ── Page Header ── */
.ord-eyebrow {
    display: block; font-size: 9px; font-weight: 700;
    letter-spacing: 3px; text-transform: uppercase;
    color: var(--gold); margin-bottom: 4px;
}
.ord-section-title {
    font-family: var(--ff-display);
    font-size: clamp(1.5rem, 2.5vw, 2rem);
    font-weight: 600; color: var(--ink-dk); line-height: 1.2;
}

/* ── Filter Date Bar ── */
.filter-bar {
    display: flex; align-items: center; gap: 8px;
    flex-wrap: wrap;
}
.filter-date-input {
    border: 1px solid var(--border);
    border-radius: var(--r-xs);
    padding: 8px 14px;
    font-family: var(--ff-body); font-size: 13px;
    color: var(--ink); background: var(--white);
    outline: none;
    transition: border-color var(--t), box-shadow var(--t);
}
.filter-date-input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(184,150,62,.1);
}

/* ── Status Filter Tabs ── */
.status-tabs {
    display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 20px;
}
.status-tab {
    padding: 7px 16px; border-radius: 50px;
    background: var(--card); border: 1px solid var(--border);
    color: var(--muted); text-decoration: none;
    font-size: 12px; font-weight: 600; font-family: var(--ff-body);
    transition: all var(--t); display: inline-flex; align-items: center; gap: 5px;
    white-space: nowrap;
}
.status-tab:hover {
    border-color: var(--gold); color: var(--ink-dk); background: var(--gold-pale);
}
.status-tab.active {
    background: var(--ink-dk); border-color: var(--ink-dk);
    color: var(--white); box-shadow: var(--sh-sm);
}
.status-tab.active i { color: var(--gold-lt); }

/* ── Table Card ── */
.ord-table-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    overflow: hidden;
    box-shadow: var(--sh-sm);
}
.ord-table-card table { width: 100%; border-collapse: collapse; }
.ord-table-card thead th {
    background: var(--c-50); padding: 11px 16px;
    text-align: left; font-size: 9px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 1.5px;
    color: var(--muted); border-bottom: 1px solid var(--border);
    white-space: nowrap;
}
.ord-table-card tbody td {
    padding: 14px 16px; border-bottom: 1px solid var(--c-100);
    vertical-align: middle; font-size: 13px; color: var(--ink);
    font-family: var(--ff-body);
}
.ord-table-card tbody tr {
    transition: background var(--t); cursor: pointer;
}
.ord-table-card tbody tr:hover { background: var(--c-50); }
.ord-table-card tbody tr:last-child td { border-bottom: none; }

/* Order code */
.order-kode {
    font-family: monospace; font-size: 11px; font-weight: 700;
    color: var(--gold-dk); background: var(--gold-pale);
    border: 1px solid rgba(184,150,62,.2);
    padding: 3px 10px; border-radius: 20px;
    display: inline-block; letter-spacing: .3px;
}

/* Customer name */
.cust-name { font-weight: 600; color: var(--ink-dk); font-size: 13.5px; }
.cust-sub  { font-size: 11px; color: var(--muted); display: block; margin-top: 2px; }

/* Total */
.ord-total { font-weight: 700; color: var(--ink-dk); font-size: 13.5px; }

/* Status chips */
.sch {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 11px; border-radius: 40px;
    font-size: 10px; font-weight: 700;
    letter-spacing: .3px; white-space: nowrap;
    font-family: var(--ff-body);
}
.sch-pending    { background:#FEF3C7; color:#92400E; }
.sch-dibayar    { background:#EEF2FF; color:#3730A3; }
.sch-diproses   { background:#FFF7ED; color:#9A3412; }
.sch-dikirim    { background:#E0F2FE; color:#075985; }
.sch-selesai    { background:#DCFCE7; color:#15803D; }
.sch-dibatalkan { background:#FEE2E2; color:#991B1B; }

/* Date */
.ord-date { font-size: 12.5px; color: var(--ink-lt); }
.ord-time { font-size: 11px; color: var(--muted); display: block; margin-top: 2px; }

/* Action */
.btn-ord-detail {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px; border-radius: var(--r-xs);
    font-size: 12px; font-weight: 600; font-family: var(--ff-body);
    border: 1px solid var(--border); color: var(--ink-lt);
    background: var(--card); text-decoration: none;
    transition: border-color var(--t), color var(--t), background var(--t);
    white-space: nowrap;
}
.btn-ord-detail:hover {
    border-color: var(--gold); color: var(--gold-dk); background: var(--gold-pale);
}

/* Empty state */
.ord-empty { text-align: center; padding: 56px 24px; }
.ord-empty-icon { font-size: 56px; opacity:.22; margin-bottom: 16px; display: block; }
.ord-empty-title {
    font-family: var(--ff-display); font-size: 1.3rem; font-weight: 600;
    color: var(--ink-dk); margin-bottom: 6px;
}
.ord-empty-sub { font-size: 13px; color: var(--muted); font-family: var(--ff-body); }

/* Table footer */
.ord-table-footer {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 16px; background: var(--c-50);
    border-top: 1px solid var(--border);
    font-size: 12px; color: var(--muted);
    flex-wrap: wrap; gap: 8px; font-family: var(--ff-body);
}

/* Reveal */
.dash-reveal { opacity:0; transform:translateY(18px); animation:dashReveal .5s var(--ease) forwards; }
@keyframes dashReveal { to{opacity:1;transform:translateY(0)} }
.delay-1{animation-delay:.07s} .delay-2{animation-delay:.14s} .delay-3{animation-delay:.21s}

@media(max-width:768px){
    .ord-table-card table { min-width: 640px; }
    .filter-bar { flex-direction: column; align-items: stretch; }
    .filter-date-input { width: 100%; }
    .status-tabs { flex-wrap: nowrap; overflow-x: auto; padding-bottom: 6px; }
    .status-tab { flex: 0 0 auto; }
}
</style>

<!-- ════════════ HEADER ════════════ -->
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 dash-reveal">
    <div>
        <span class="ord-eyebrow">Transaksi</span>
        <h1 class="ord-section-title">Manajemen Pesanan</h1>
        <p style="font-size:12px;color:var(--muted);margin-top:3px;font-family:var(--ff-body)">Pantau dan kelola semua pesanan masuk</p>
    </div>
    <!-- Filter Tanggal -->
    <form method="GET" action="/admin/orders" class="filter-bar">
        <input type="hidden" name="status" value="<?= $filter ?>">
        <input type="date" name="tanggal" value="<?= $tanggal ?>"
               max="<?= date('Y-m-d') ?>" class="filter-date-input">
        <button type="submit" class="btn-admin-primary">
            <i class="bi bi-search"></i> Cari
        </button>
        <?php if ($tanggal !== date('Y-m-d')): ?>
            <a href="/admin/orders" class="btn-admin-outline">
                <i class="bi bi-arrow-counterclockwise"></i> Hari Ini
            </a>
        <?php endif; ?>
    </form>
</div>

<!-- ════════════ STATUS TABS ════════════ -->
<div class="status-tabs dash-reveal delay-1">
    <?php
    $tabs = [
        'all'        => ['bi-list-ul',        'Semua'],
        'pending'    => ['bi-clock-history',  'Pending'],
        'dibayar'    => ['bi-cash-coin',      'Dibayar'],
        'diproses'   => ['bi-arrow-repeat',   'Diproses'],
        'dikirim'    => ['bi-truck',          'Dikirim'],
        'selesai'    => ['bi-check2-circle',  'Selesai'],
        'dibatalkan' => ['bi-x-circle',       'Dibatalkan'],
    ];
foreach ($tabs as $key => [$icon, $label]):
    $href   = $key === 'all'
        ? '/admin/orders?tanggal='.$tanggal
        : "/admin/orders?status={$key}&tanggal={$tanggal}";
    $active = $filter === $key ? 'active' : '';
    ?>
        <a href="<?= $href ?>" class="status-tab <?= $active ?>">
            <i class="bi <?= $icon ?>"></i> <?= $label ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- ════════════ TABLE ════════════ -->
<div class="ord-table-card dash-reveal delay-2">
    <?php if (!empty($orders)): ?>
        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Kode Order</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th style="width:90px;text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $schMap = [
                        'pending'    => ['sch-pending',    'bi-clock-history', 'Pending'],
                        'dibayar'    => ['sch-dibayar',    'bi-cash-coin',     'Dibayar'],
                        'diproses'   => ['sch-diproses',   'bi-arrow-repeat',  'Diproses'],
                        'dikirim'    => ['sch-dikirim',    'bi-truck',         'Dikirim'],
                        'selesai'    => ['sch-selesai',    'bi-check2-circle', 'Selesai'],
                        'dibatalkan' => ['sch-dibatalkan', 'bi-x-circle',      'Dibatalkan'],
                    ];
        foreach ($orders as $o):
            [$cls, $icon, $lbl] = $schMap[$o['status']] ?? ['sch-pending','bi-circle',ucfirst($o['status'])];
            ?>
                    <tr onclick="window.location='/admin/orders/<?= $o['id'] ?>'">
                        <td><span class="order-kode">#<?= esc($o['kode_order']) ?></span></td>
                        <td>
                            <span class="cust-name"><?= esc($o['nama']) ?></span>
                            <?php if (!empty($o['email'])): ?>
                                <span class="cust-sub"><?= esc($o['email']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="ord-total">Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                        <td>
                            <span class="sch <?= $cls ?>">
                                <i class="bi <?= $icon ?>"></i><?= $lbl ?>
                            </span>
                        </td>
                        <td>
                            <span class="ord-date"><?= date('d M Y', strtotime($o['created_at'])) ?></span>
                            <span class="ord-time"><?= date('H:i', strtotime($o['created_at'])) ?> WIB</span>
                        </td>
                        <td style="text-align:center">
                            <a href="/admin/orders/<?= $o['id'] ?>"
                               class="btn-ord-detail"
                               onclick="event.stopPropagation()">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="ord-table-footer">
            <span><i class="bi bi-receipt me-1"></i><strong><?= count($orders) ?></strong> pesanan ditemukan</span>
            <?php if (isset($pager) && $pager): ?>
                <?= $pager->links('default', 'bootstrap_full') ?>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <div class="ord-empty">
            <span class="ord-empty-icon"><i class="bi bi-receipt"></i></span>
            <div class="ord-empty-title">Tidak Ada Pesanan</div>
            <p class="ord-empty-sub">
                <?php if ($filter !== 'all'): ?>
                    Tidak ada pesanan dengan status <strong><?= ucfirst($filter) ?></strong> pada
                <?php else: ?>
                    Belum ada pesanan pada
                <?php endif; ?>
                tanggal <strong><?= date('d F Y', strtotime($tanggal)) ?></strong>.
            </p>
            <?php if ($tanggal !== date('Y-m-d')): ?>
                <a href="/admin/orders" class="btn-admin-primary" style="margin-top:18px">
                    <i class="bi bi-arrow-counterclockwise"></i> Kembali ke Hari Ini
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php $this->endSection() ?>
