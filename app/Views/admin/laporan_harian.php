<?php $this->extend('layouts/admin') ?>
<?php $this->section('content') ?>

<style>
/* ═══════════════════════════════════════
   LAPORAN HARIAN — K-ZOR Admin
═══════════════════════════════════════ */

.lap-eyebrow {
    display: block; font-size: 9px; font-weight: 700;
    letter-spacing: 3px; text-transform: uppercase;
    color: var(--gold); margin-bottom: 4px;
}
.lap-section-title {
    font-family: var(--ff-display);
    font-size: clamp(1.5rem, 2.5vw, 2rem);
    font-weight: 600; color: var(--ink-dk); line-height: 1.2;
}

/* ── Filter card ── */
.lap-filter {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--r-md); padding: 18px 22px;
    box-shadow: var(--sh-xs); margin-bottom: 20px;
}
.lap-select {
    border: 1px solid var(--border); border-radius: var(--r-xs);
    padding: 8px 32px 8px 12px; font-family: var(--ff-body);
    font-size: 13px; color: var(--ink); background: var(--card);
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12'%3E%3Cpath fill='%236A6460' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right 10px center;
    outline: none; transition: border-color var(--t), box-shadow var(--t);
    cursor: pointer; width: 100%;
}
.lap-select:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(184,150,62,.1); }
.lap-field-label {
    font-size: 9px; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; color: var(--muted);
    display: block; margin-bottom: 5px; font-family: var(--ff-body);
}

/* ── Revenue Hero ── */
.rev-hero {
    background: var(--ink-dk); border-radius: var(--r-sm);
    padding: 18px 20px; color: var(--white); height: 100%;
    display: flex; flex-direction: column; justify-content: space-between;
    position: relative; overflow: hidden;
}
.rev-hero::before {
    content: ''; position: absolute; top: -40px; right: -40px;
    width: 180px; height: 180px; border-radius: 50%;
    background: radial-gradient(circle, rgba(184,150,62,.1) 0%, transparent 70%);
    pointer-events: none;
}
.rev-hero > * { position: relative; z-index: 1; }
.rev-hero-eyebrow {
    font-size: 9px; font-weight: 700; letter-spacing: 2px;
    text-transform: uppercase; color: var(--gold-lt); margin-bottom: 6px;
    display: flex; align-items: center; gap: 6px; font-family: var(--ff-body);
}
.rev-hero-eyebrow::before { content: ''; width: 14px; height: 1px; background: var(--gold); }
.rev-hero-val {
    font-family: var(--ff-display); font-size: clamp(1.4rem, 2.5vw, 2rem);
    font-weight: 700; line-height: 1; margin-bottom: 4px;
}
.rev-hero-sub { font-size: 11px; color: rgba(255,255,255,.3); font-family: var(--ff-body); }
.rev-pills { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 14px; }
.rev-pill {
    flex: 1; min-width: 110px;
    border: 1px solid rgba(255,255,255,.1);
    border-radius: var(--r-xs); padding: 10px 12px;
    background: rgba(255,255,255,.04); transition: background var(--t);
}
.rev-pill:hover { background: rgba(255,255,255,.07); }
.rev-pill-lbl {
    font-size: 9px; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; color: rgba(255,255,255,.35);
    margin-bottom: 4px; font-family: var(--ff-body);
}
.rev-pill-val { font-family: var(--ff-display); font-size: 1rem; font-weight: 600; color: var(--white); }
.rev-pill.gold { border-color: rgba(184,150,62,.3); background: rgba(184,150,62,.09); }
.rev-pill.gold .rev-pill-val { color: var(--gold-lt); }
.rev-pill.red { border-color: rgba(239,68,68,.3); background: rgba(239,68,68,.09); }
.rev-pill.red .rev-pill-val { color: #FCA5A5; }

/* ── Stat grid ── */
.stat-grid-7 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
.lap-stat-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--r-sm); padding: 14px 16px;
    position: relative; overflow: hidden;
    transition: box-shadow var(--t), transform var(--t);
}
.lap-stat-card:hover { box-shadow: var(--sh-md); transform: translateY(-2px); }
.lap-stat-accent { position: absolute; top: 0; left: 0; width: 3px; height: 100%; border-radius: 3px 0 0 3px; }
.lap-stat-icon { position: absolute; right: 10px; top: 10px; font-size: 1.5rem; opacity: .08; color: var(--ink-dk); }
.lap-stat-val { font-family: var(--ff-display); font-size: 1.6rem; font-weight: 700; line-height: 1; margin-bottom: 4px; color: var(--ink-dk); }
.lap-stat-lbl { font-size: 9px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: var(--muted); font-family: var(--ff-body); }
.sa-blue   .lap-stat-accent { background: #3B82F6; } .sa-blue   .lap-stat-val { color: #1D4ED8; }
.sa-green  .lap-stat-accent { background: #22C55E; } .sa-green  .lap-stat-val { color: #15803D; }
.sa-sky    .lap-stat-accent { background: #06B6D4; } .sa-sky    .lap-stat-val { color: #0E7490; }
.sa-indigo .lap-stat-accent { background: #6366F1; } .sa-indigo .lap-stat-val { color: #3730A3; }
.sa-amber  .lap-stat-accent { background: #F59E0B; } .sa-amber  .lap-stat-val { color: #92400E; }
.sa-red    .lap-stat-accent { background: #EF4444; } .sa-red    .lap-stat-val { color: #C62828; }
.sa-purple .lap-stat-accent { background: #8B5CF6; } .sa-purple .lap-stat-val { color: #6D28D9; }

/* ── Revenue Breakdown Card ── */
.rev-breakdown {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--r-md); overflow: hidden; box-shadow: var(--sh-xs);
}
.rev-breakdown-head {
    padding: 12px 18px; border-bottom: 1px solid var(--border);
    background: var(--c-50); font-size: 10px; font-weight: 700;
    letter-spacing: 1.5px; text-transform: uppercase; color: var(--gold-dk);
    display: flex; align-items: center; gap: 6px;
}
.rev-breakdown-body { padding: 14px 18px; display: flex; flex-direction: column; gap: 10px; }
.rev-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 12px; border-radius: var(--r-xs); }
.rev-row-label { font-size: 12px; color: var(--ink); display: flex; align-items: center; gap: 7px; font-family: var(--ff-body); }
.rev-row-value { font-family: var(--ff-display); font-size: 1rem; font-weight: 700; }
.rev-row.green  { background: #F0FDF4; } .rev-row.green  .rev-row-value { color: #15803D; }
.rev-row.gold   { background: var(--gold-pale); } .rev-row.gold   .rev-row-value { color: var(--gold-dk); }
.rev-row.purple { background: #F5F3FF; } .rev-row.purple .rev-row-value { color: #6D28D9; }
.rev-row.total  { background: var(--ink-dk); } .rev-row.total  .rev-row-label { color: rgba(255,255,255,.7); }
.rev-row.total  .rev-row-value { color: var(--white); font-size: 1.1rem; }

/* ── Chart card ── */
.lap-chart-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--r-md); overflow: hidden; box-shadow: var(--sh-xs);
}
.lap-chart-head {
    padding: 12px 18px; border-bottom: 1px solid var(--border);
    background: var(--c-50); display: flex; align-items: center;
    justify-content: space-between; gap: 10px;
}
.lap-chart-title {
    font-size: 10px; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; color: var(--gold-dk);
    display: flex; align-items: center; gap: 6px;
}
.lap-chart-body { padding: 16px; }

/* ── Table card ── */
.lap-table-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--r-md); overflow: hidden;
    box-shadow: var(--sh-xs); margin-bottom: 20px;
}
.lap-table-head {
    padding: 12px 18px; border-bottom: 1px solid var(--border);
    background: var(--c-50); display: flex; align-items: center;
    justify-content: space-between; gap: 10px; flex-wrap: wrap;
}
.lap-table-title {
    font-size: 10px; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; color: var(--gold-dk);
    display: flex; align-items: center; gap: 6px;
}
.lap-tbl { width: 100%; border-collapse: collapse; font-size: 12px; }
.lap-tbl thead th {
    background: var(--c-50); padding: 9px 12px; text-align: left;
    font-size: 9px; font-weight: 700; text-transform: uppercase;
    letter-spacing: 1.5px; color: var(--muted); border-bottom: 1px solid var(--border);
    white-space: nowrap; font-family: var(--ff-body);
}
.lap-tbl thead th.tc { text-align: center; }
.lap-tbl thead th.tr { text-align: right; }
.lap-tbl tbody td {
    padding: 9px 12px; border-bottom: 1px solid var(--c-100);
    vertical-align: middle; color: var(--ink); font-family: var(--ff-body);
}
.lap-tbl tbody td.tc { text-align: center; }
.lap-tbl tbody td.tr { text-align: right; }
.lap-tbl tbody tr:hover { background: var(--c-50); }
.lap-tbl tbody tr:last-child td { border-bottom: none; }
.lap-tbl tfoot td {
    padding: 10px 12px; background: var(--c-50);
    font-weight: 700; border-top: 2px solid var(--border);
    font-size: 12px; font-family: var(--ff-body);
}
.lap-tbl tfoot td.tc { text-align: center; }
.lap-tbl tfoot td.tr { text-align: right; }

/* Status badges */
.sch {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 9px; border-radius: 40px;
    font-size: 10px; font-weight: 700; white-space: nowrap; font-family: var(--ff-body);
}
.sch-selesai    { background: #DCFCE7; color: #15803D; }
.sch-dikirim    { background: #E0F2FE; color: #075985; }
.sch-diproses   { background: #CFFAFE; color: #0E7490; }
.sch-dibayar    { background: #EEF2FF; color: #3730A3; }
.sch-pending    { background: #FEF3C7; color: #92400E; }
.sch-dibatalkan { background: #FEE2E2; color: #991B1B; }
.fee-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 8px; border-radius: 40px; font-size: 10px; font-weight: 700;
    background: #FDF4FF; color: #7E22CE; border: 1px solid #E9D5FF; font-family: var(--ff-body);
}

/* Date filter */
.date-filter-row { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
.date-filter-input {
    border: 1px solid var(--border); border-radius: var(--r-xs);
    padding: 6px 12px; font-family: var(--ff-body); font-size: 12px;
    color: var(--ink); background: var(--card); outline: none;
    transition: border-color var(--t), box-shadow var(--t);
}
.date-filter-input:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(184,150,62,.1); }

/* Export PDF btn */
.btn-export-pdf {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 7px 16px; background: #C62828; color: #fff;
    border: none; border-radius: var(--r-xs); font-size: 12px;
    font-weight: 700; cursor: pointer; font-family: var(--ff-body);
    text-decoration: none; transition: background var(--t), transform .18s;
}
.btn-export-pdf:hover { background: #B71C1C; color: #fff; transform: translateY(-1px); }

/* Empty state */
.lap-empty { text-align: center; padding: 40px 16px; }
.lap-empty-icon { font-size: 48px; opacity: .2; display: block; margin-bottom: 12px; }
.lap-empty-title { font-family: var(--ff-display); font-size: 1.2rem; font-weight: 600; color: var(--ink-dk); margin-bottom: 5px; }
.lap-empty-sub { font-size: 12px; color: var(--muted); font-family: var(--ff-body); }

/* Gold divider */
.dash-gold-divider { height:1px; background:linear-gradient(to right,transparent,var(--gold),transparent); margin:8px 0; }

/* Reveal */
.dash-reveal { opacity:0; transform:translateY(18px); animation:dashReveal .5s var(--ease) forwards; }
@keyframes dashReveal { to{opacity:1;transform:translateY(0)} }
.delay-1{animation-delay:.07s} .delay-2{animation-delay:.14s}
.delay-3{animation-delay:.21s} .delay-4{animation-delay:.28s}

/* Highlight row for max revenue day */
.row-highlight { background: rgba(184,150,62,.04) !important; }
.row-highlight td { border-left: 2px solid var(--gold); }

@media(max-width:576px) { .stat-grid-7 { grid-template-columns: repeat(2,1fr); } }
@media(max-width:768px) {
    .lap-tbl { min-width: 900px; }
    .lap-chart-body canvas { max-height: 220px; }
    .date-filter-row { flex-direction: column; align-items: stretch; }
    .date-filter-input { width: 100%; }
}
</style>

<!-- ════════════ HEADER ════════════ -->
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 dash-reveal">
    <div>
        <span class="lap-eyebrow">Laporan</span>
        <h1 class="lap-section-title">Laporan Harian</h1>
        <p style="font-size:12px;color:var(--muted);margin-top:3px;font-family:var(--ff-body)">
            Rekap penjualan harian K-ZOR Interior — Data selaras dengan dashboard &amp; laporan bulanan
        </p>
    </div>
    <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
        <a href="/admin" class="btn-admin-outline"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="/admin/laporan/bulanan" class="btn-admin-outline"><i class="bi bi-calendar-month"></i> Laporan Bulanan &rarr;</a>
    </div>
</div>

<!-- ════════════ FILTER ════════════ -->
<div class="lap-filter mb-4 dash-reveal delay-1">
    <form method="GET" action="/admin/laporan/harian" class="row g-3 align-items-end">
        <div class="col-md-3 col-6">
            <label class="lap-field-label"><i class="bi bi-calendar me-1"></i>Bulan</label>
            <select name="bulan" class="lap-select">
                <?php
                $namaBulanArr = [
                    1 => 'Januari', 2 => 'Februari', 3 => 'Maret',    4 => 'April',
                    5 => 'Mei',     6 => 'Juni',     7 => 'Juli',     8 => 'Agustus',
                    9 => 'September',10 => 'Oktober',11 => 'November',12 => 'Desember'
                ];
foreach ($namaBulanArr as $num => $nama): ?>
                <option value="<?= $num ?>" <?= $bulan == $num ? 'selected' : '' ?>><?= $nama ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 col-6">
            <label class="lap-field-label"><i class="bi bi-calendar3 me-1"></i>Tahun</label>
            <select name="tahun" class="lap-select">
                <?php for ($y = date('Y'); $y >= date('Y') - 3; $y--): ?>
                <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3 col-6">
            <label class="lap-field-label" style="opacity:0">_</label>
            <button type="submit" class="btn-admin-primary" style="width:100%;justify-content:center;padding:9px">
                <i class="bi bi-funnel"></i> Filter
            </button>
        </div>
        <div class="col-md-3 col-6">
            <label class="lap-field-label" style="opacity:0">_</label>
            <a href="/admin/laporan/export-pdf?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>"
               target="_blank" class="btn-export-pdf" style="width:100%;justify-content:center;padding:9px">
                <i class="bi bi-file-pdf"></i> Export PDF
            </a>
        </div>
    </form>
</div>

<!-- ════════════ STAT CARDS + REVENUE HERO ════════════ -->
<div class="row g-3 mb-4 dash-reveal delay-1">
    <div class="col-md-7">
        <div class="stat-grid-7">
            <?php
            $statCards = [
['val' => $totalOrder,        'lbl' => 'Total Order',  'icon' => 'bi-receipt',       'cls' => 'sa-blue'],
['val' => $totalSelesai,       'lbl' => 'Selesai',      'icon' => 'bi-check2-circle', 'cls' => 'sa-green'],
['val' => $totalDikirim,       'lbl' => 'Dikirim',      'icon' => 'bi-truck',         'cls' => 'sa-sky'],
['val' => $totalDiproses,      'lbl' => 'Diproses',     'icon' => 'bi-gear',          'cls' => 'sa-sky'],
['val' => $totalDibayar,       'lbl' => 'Dibayar',      'icon' => 'bi-credit-card',   'cls' => 'sa-indigo'],
['val' => $totalPending,       'lbl' => 'Pending',      'icon' => 'bi-clock-history', 'cls' => 'sa-amber'],
['val' => $totalBatal,         'lbl' => 'Dibatalkan',   'icon' => 'bi-x-circle',      'cls' => 'sa-red'],
['val' => $jumlahHariAktif,    'lbl' => 'Hari Aktif',   'icon' => 'bi-calendar-check','cls' => 'sa-purple'],
            ];
foreach ($statCards as $st): ?>
            <div class="lap-stat-card <?= $st['cls'] ?>">
                <div class="lap-stat-accent"></div>
                <div class="lap-stat-icon"><i class="bi <?= $st['icon'] ?>"></i></div>
                <div class="lap-stat-val"><?= $st['val'] ?></div>
                <div class="lap-stat-lbl"><?= $st['lbl'] ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-md-5">
        <div class="rev-hero h-100">
            <div>
                <div class="rev-hero-eyebrow">
                    Total Revenue Bersih — <?= $namaBulanArr[$bulan] ?> <?= $tahun ?>
                </div>
                <div class="rev-hero-val">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></div>
                <div class="rev-hero-sub">Revenue selesai + fee cancel 15%</div>
            </div>
            <div class="rev-pills">
                <div class="rev-pill">
                    <div class="rev-pill-lbl">Revenue Selesai</div>
                    <div class="rev-pill-val">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></div>
                </div>
                <div class="rev-pill gold">
                    <div class="rev-pill-lbl">Fee Cancel (15%)</div>
                    <div class="rev-pill-val">Rp <?= number_format($totalFeeCancel, 0, ',', '.') ?></div>
                </div>
                <div class="rev-pill red">
                    <div class="rev-pill-lbl">Order Batal</div>
                    <div class="rev-pill-val"><?= $totalBatal ?> order</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ════════════ BREAKDOWN REVENUE + CHARTS ════════════ -->
<div class="row g-3 mb-4 dash-reveal delay-2">
    <!-- Revenue Breakdown Detail -->
    <div class="col-md-4">
        <div class="rev-breakdown h-100">
            <div class="rev-breakdown-head"><i class="bi bi-wallet2"></i> Breakdown Pendapatan</div>
            <div class="rev-breakdown-body">
                <div class="rev-row green">
                    <div class="rev-row-label">
                        <i class="bi bi-check2-circle" style="color:#15803D"></i> Revenue Order Selesai
                    </div>
                    <div class="rev-row-value">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></div>
                </div>
                <div class="rev-row gold">
                    <div class="rev-row-label">
                        <i class="bi bi-scissors" style="color:var(--gold-dk)"></i> Fee Cancel 15%
                    </div>
                    <div class="rev-row-value">Rp <?= number_format($totalFeeCancel, 0, ',', '.') ?></div>
                </div>
                <div class="rev-row purple">
                    <div class="rev-row-label">
                        <i class="bi bi-bag-x" style="color:#6D28D9"></i> Nilai Order Batal
                    </div>
                    <div class="rev-row-value">Rp <?= number_format($nilaiOrderBatal, 0, ',', '.') ?></div>
                </div>
                <div style="height:1px;background:var(--border);margin:4px 0"></div>
                <div class="rev-row total">
                    <div class="rev-row-label">
                        <i class="bi bi-currency-dollar"></i> Total Bersih
                    </div>
                    <div class="rev-row-value">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></div>
                </div>
                <?php if ($totalOrder > 0): ?>
                <div style="font-size:10px;color:var(--muted);margin-top:8px;font-family:var(--ff-body)">
                    <i class="bi bi-info-circle"></i>
                    Rata-rata/hari: Rp <?= number_format($totalPendapatan / max(1, $jumlahHariAktif), 0, ',', '.') ?>
                    &nbsp;·&nbsp;
                    Rata-rata/order: Rp <?= number_format($totalRevenue / max(1, $totalSelesai), 0, ',', '.') ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- Chart Grafik -->
    <div class="col-md-8">
        <div class="lap-chart-card">
            <div class="lap-chart-head">
                <div class="lap-chart-title">
                    <i class="bi bi-bar-chart-line"></i>
                    Grafik Pendapatan Harian — <?= $namaBulanArr[$bulan] ?> <?= $tahun ?>
                </div>
            </div>
            <div class="lap-chart-body">
                <canvas id="grafikRevenue" height="130"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ════════════ DISTRIBUSI STATUS + RINCIAN STATUS ════════════ -->
<div class="row g-3 mb-4 dash-reveal delay-2">
    <div class="col-md-4">
        <div class="lap-chart-card h-100">
            <div class="lap-chart-head">
                <div class="lap-chart-title"><i class="bi bi-pie-chart"></i> Distribusi Status Order</div>
            </div>
            <div class="lap-chart-body d-flex align-items-center justify-content-center">
                <canvas id="grafikStatus" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="lap-chart-card h-100">
            <div class="lap-chart-head">
                <div class="lap-chart-title">
                    <i class="bi bi-table"></i> Rincian Status Order — <?= $namaBulanArr[$bulan] ?> <?= $tahun ?>
                </div>
            </div>
            <div style="padding:14px">
                <table style="width:100%;border-collapse:collapse;font-size:12px">
                    <thead>
                        <tr>
                            <th style="padding:6px 10px;font-size:9px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);border-bottom:1px solid var(--border);text-align:left">Status</th>
                            <th style="padding:6px 10px;font-size:9px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);border-bottom:1px solid var(--border);text-align:center">Jumlah</th>
                            <th style="padding:6px 10px;font-size:9px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);border-bottom:1px solid var(--border);text-align:center">Persentase</th>
                            <th style="padding:6px 10px;font-size:9px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);border-bottom:1px solid var(--border);text-align:right">Nilai (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
        $statuses = [
            ['lbl' => 'Selesai',   'val' => $totalSelesai,  'cls' => 'sch-selesai',   'icon' => 'bi-check2-circle','rev' => $totalRevenue],
            ['lbl' => 'Dikirim',   'val' => $totalDikirim,  'cls' => 'sch-dikirim',   'icon' => 'bi-truck',        'rev' => $revDikirim],
            ['lbl' => 'Diproses',  'val' => $totalDiproses, 'cls' => 'sch-diproses',  'icon' => 'bi-gear',         'rev' => $revDiproses],
            ['lbl' => 'Dibayar',   'val' => $totalDibayar,  'cls' => 'sch-dibayar',   'icon' => 'bi-credit-card',  'rev' => $revDibayar],
            ['lbl' => 'Pending',   'val' => $totalPending,  'cls' => 'sch-pending',   'icon' => 'bi-clock-history','rev' => $revPending],
            ['lbl' => 'Dibatalkan','val' => $totalBatal,    'cls' => 'sch-dibatalkan','icon' => 'bi-x-circle',     'rev' => $nilaiOrderBatal],
        ];
$tot = max(1, $totalOrder);
foreach ($statuses as $s):
    $pct = round(($s['val'] / $tot) * 100, 1);
    ?>
                    <tr style="border-bottom:1px solid var(--c-100)">
                        <td style="padding:8px 10px">
                            <span class="sch <?= $s['cls'] ?>">
                                <i class="bi <?= $s['icon'] ?>"></i> <?= $s['lbl'] ?>
                            </span>
                        </td>
                        <td style="padding:8px 10px;text-align:center;font-weight:700"><?= $s['val'] ?></td>
                        <td style="padding:8px 10px;text-align:center">
                            <div style="display:flex;align-items:center;gap:6px">
                                <div style="flex:1;height:4px;background:var(--c-100);border-radius:4px">
                                    <div style="width:<?= $pct ?>%;height:4px;background:#22C55E;border-radius:4px"></div>
                                </div>
                                <span style="font-size:10px;color:var(--muted);white-space:nowrap"><?= $pct ?>%</span>
                            </div>
                        </td>
                        <td style="padding:8px 10px;text-align:right;font-size:11px;color:var(--ink-lt)">
                            Rp <?= number_format($s['rev'], 0, ',', '.') ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td style="padding:8px 10px;font-weight:700;border-top:2px solid var(--border)">TOTAL</td>
                            <td style="padding:8px 10px;text-align:center;font-weight:700;border-top:2px solid var(--border)"><?= $totalOrder ?></td>
                            <td style="padding:8px 10px;text-align:center;border-top:2px solid var(--border)">100%</td>
                            <td style="padding:8px 10px;text-align:right;font-weight:700;border-top:2px solid var(--border);color:var(--gold-dk)">
                                Rp <?= number_format($totalPendapatan, 0, ',', '.') ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="dash-gold-divider mb-4"></div>

<!-- ════════════ TABEL HARIAN ════════════ -->
<div class="lap-table-card dash-reveal delay-3">
    <div class="lap-table-head">
        <div class="lap-table-title">
            <i class="bi bi-table"></i>
            Detail Laporan per Hari — <?= $namaBulanArr[$bulan] ?> <?= $tahun ?>
        </div>
    </div>
    <div style="overflow-x:auto">
        <?php if (empty($laporan)): ?>
        <div class="lap-empty">
            <span class="lap-empty-icon"><i class="bi bi-clipboard-data"></i></span>
            <div class="lap-empty-title">Tidak Ada Data</div>
            <p class="lap-empty-sub">Tidak ada data untuk periode yang dipilih</p>
        </div>
        <?php else:
            $maxRevDay = max(array_column($laporan, 'total_pendapatan'));
            ?>
        <table class="lap-tbl">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th class="tc">Total Order</th>
                    <th class="tc">Selesai</th>
                    <th class="tc">Dikirim</th>
                    <th class="tc">Diproses</th>
                    <th class="tc">Dibayar</th>
                    <th class="tc">Pending</th>
                    <th class="tc">Batal</th>
                    <th class="tr">Revenue Selesai</th>
                    <th class="tr">Fee Cancel (15%)</th>
                    <th class="tr">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($laporan as $row):
                $isMax = ($row['total_pendapatan'] == $maxRevDay && $maxRevDay > 0);
                ?>
            <tr class="<?= $isMax ? 'row-highlight' : '' ?>">
                <td style="font-weight:600">
                    <?= date('d F Y', strtotime($row['tanggal'])) ?>
                    <?php if ($isMax): ?>
                    <span style="font-size:9px;background:var(--gold-pale);color:var(--gold-dk);padding:1px 6px;border-radius:4px;margin-left:4px;font-weight:700">TERTINGGI</span>
                    <?php endif; ?>
                </td>
                <td class="tc" style="font-weight:700"><?= $row['total_order'] ?></td>
                <td class="tc"><span class="sch sch-selesai"><i class="bi bi-check2-circle"></i><?= $row['order_selesai'] ?></span></td>
                <td class="tc"><span class="sch sch-dikirim"><i class="bi bi-truck"></i><?= $row['order_dikirim'] ?></span></td>
                <td class="tc"><span class="sch sch-diproses"><i class="bi bi-gear"></i><?= $row['order_diproses'] ?></span></td>
                <td class="tc"><span class="sch sch-dibayar"><i class="bi bi-cash-coin"></i><?= $row['order_dibayar'] ?></span></td>
                <td class="tc"><span class="sch sch-pending"><i class="bi bi-clock-history"></i><?= $row['order_pending'] ?></span></td>
                <td class="tc"><span class="sch sch-dibatalkan"><i class="bi bi-x-circle"></i><?= $row['order_batal'] ?></span></td>
                <td class="tr" style="color:#15803D;font-weight:600">
                    Rp <?= number_format($row['revenue'], 0, ',', '.') ?>
                </td>
                <td class="tc">
                    <?php if ($row['fee_cancel'] > 0): ?>
                    <span class="fee-badge">
                        <i class="bi bi-scissors"></i>Rp <?= number_format($row['fee_cancel'], 0, ',', '.') ?>
                    </span>
                    <?php else: ?>
                    <span style="color:var(--muted)">—</span>
                    <?php endif; ?>
                </td>
                <td class="tr" style="color:var(--gold-dk);font-weight:700">
                    Rp <?= number_format($row['total_pendapatan'], 0, ',', '.') ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td>TOTAL <?= strtoupper($namaBulanArr[$bulan]) ?> <?= $tahun ?></td>
                    <td class="tc"><?= $totalOrder ?></td>
                    <td class="tc" style="color:#15803D"><?= $totalSelesai ?></td>
                    <td class="tc" style="color:#075985"><?= $totalDikirim ?></td>
                    <td class="tc" style="color:#0E7490"><?= $totalDiproses ?></td>
                    <td class="tc" style="color:#3730A3"><?= $totalDibayar ?></td>
                    <td class="tc" style="color:#92400E"><?= $totalPending ?></td>
                    <td class="tc" style="color:#C62828"><?= $totalBatal ?></td>
                    <td class="tr" style="color:#15803D">
                        Rp <?= number_format($totalRevenue, 0, ',', '.') ?>
                    </td>
                    <td class="tr" style="color:#7E22CE">
                        Rp <?= number_format($totalFeeCancel, 0, ',', '.') ?>
                    </td>
                    <td class="tr" style="color:var(--gold-dk);font-size:13px">
                        Rp <?= number_format($totalPendapatan, 0, ',', '.') ?>
                    </td>
                </tr>
            </tfoot>
        </table>
        <?php endif; ?>
    </div>
</div>

<!-- ════════════ TABEL PRODUK TERJUAL ════════════ -->
<div class="lap-table-card dash-reveal delay-4">
    <div class="lap-table-head">
        <div class="lap-table-title">
            <i class="bi bi-box-seam"></i> Produk Terjual —
            <span style="color:var(--ink-lt);font-weight:500;text-transform:none;letter-spacing:0">
                <?= date('d F Y', strtotime($tanggal)) ?>
            </span>
        </div>
        <form method="GET" action="/admin/laporan/harian" class="date-filter-row">
            <input type="hidden" name="bulan" value="<?= $bulan ?>">
            <input type="hidden" name="tahun" value="<?= $tahun ?>">
            <input type="date" name="tanggal" value="<?= $tanggal ?>"
                   max="<?= date('Y-m-d') ?>" class="date-filter-input">
            <button type="submit" class="btn-admin-primary" style="padding:6px 14px;font-size:12px">
                <i class="bi bi-search"></i>
            </button>
            <?php if ($tanggal !== date('Y-m-d')): ?>
            <a href="/admin/laporan/harian?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>"
               class="btn-admin-outline" style="padding:6px 12px;font-size:12px">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
            <?php endif; ?>
        </form>
    </div>
    <div style="overflow-x:auto">
        <?php if (empty($produkTerjual)): ?>
        <div class="lap-empty">
            <span class="lap-empty-icon"><i class="bi bi-box-seam"></i></span>
            <div class="lap-empty-title">Tidak Ada Data</div>
            <p class="lap-empty-sub">
                Tidak ada produk terjual pada <strong><?= date('d F Y', strtotime($tanggal)) ?></strong>
            </p>
        </div>
        <?php else:
            // Hitung total fee_cancel_produk dengan aman
            $totalFeeKolom = array_sum(array_column($produkTerjual, 'fee_cancel_produk'));
            ?>
        <table class="lap-tbl">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th class="tc">Total Qty</th>
                    <th class="tc">Selesai</th>
                    <th class="tc">Dikirim</th>
                    <th class="tc">Diproses</th>
                    <th class="tc">Dibayar</th>
                    <th class="tc">Pending</th>
                    <th class="tc">Batal</th>
                    <th class="tr">Subtotal</th>
                    <th class="tr">Revenue (Selesai)</th>
                    <th class="tr">Fee Cancel</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($produkTerjual as $item): ?>
            <tr>
                <td>
                    <a href="/admin/products/<?= $item['product_id'] ?>"
                       style="text-decoration:none;font-weight:600;color:var(--ink-dk)">
                        <i class="bi bi-box-seam me-1" style="color:var(--muted)"></i>
                        <?= esc($item['nama_produk']) ?>
                    </a>
                </td>
                <td class="tc" style="font-weight:700"><?= $item['total_qty'] ?></td>
                <td class="tc">
                    <?php if ($item['qty_selesai'] > 0): ?>
                        <span class="sch sch-selesai"><?= $item['qty_selesai'] ?></span>
                    <?php else: ?>
                        <span style="color:var(--muted)">—</span>
                    <?php endif; ?>
                </td>
                <td class="tc">
                    <?php if ($item['qty_dikirim'] > 0): ?>
                        <span class="sch sch-dikirim"><?= $item['qty_dikirim'] ?></span>
                    <?php else: ?>
                        <span style="color:var(--muted)">—</span>
                    <?php endif; ?>
                </td>
                <td class="tc">
                    <?php if ($item['qty_diproses'] > 0): ?>
                        <span class="sch sch-diproses"><?= $item['qty_diproses'] ?></span>
                    <?php else: ?>
                        <span style="color:var(--muted)">—</span>
                    <?php endif; ?>
                </td>
                <td class="tc">
                    <?php if ($item['qty_dibayar'] > 0): ?>
                        <span class="sch sch-dibayar"><?= $item['qty_dibayar'] ?></span>
                    <?php else: ?>
                        <span style="color:var(--muted)">—</span>
                    <?php endif; ?>
                </td>
                <td class="tc">
                    <?php if ($item['qty_pending'] > 0): ?>
                        <span class="sch sch-pending"><?= $item['qty_pending'] ?></span>
                    <?php else: ?>
                        <span style="color:var(--muted)">—</span>
                    <?php endif; ?>
                </td>
                <td class="tc">
                    <?php if ($item['qty_batal'] > 0): ?>
                        <span class="sch sch-dibatalkan"><?= $item['qty_batal'] ?></span>
                    <?php else: ?>
                        <span style="color:var(--muted)">—</span>
                    <?php endif; ?>
                </td>
                <td class="tr" style="color:var(--muted)">
                    Rp <?= number_format($item['total_subtotal'], 0, ',', '.') ?>
                </td>
                <td class="tr" style="color:#15803D;font-weight:700">
                    Rp <?= number_format($item['revenue_selesai'], 0, ',', '.') ?>
                </td>
                <td class="tr">
                    <?php if ($item['fee_cancel_produk'] > 0): ?>
                    <span class="fee-badge">
                        Rp <?= number_format($item['fee_cancel_produk'], 0, ',', '.') ?>
                    </span>
                    <?php else: ?>
                    <span style="color:var(--muted)">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td>Grand Total</td>
                    <td class="tc"><?= array_sum(array_column($produkTerjual, 'total_qty')) ?></td>
                    <td class="tc" style="color:#15803D"><?= array_sum(array_column($produkTerjual, 'qty_selesai')) ?></td>
                    <td class="tc" style="color:#075985"><?= array_sum(array_column($produkTerjual, 'qty_dikirim')) ?></td>
                    <td class="tc" style="color:#0E7490"><?= array_sum(array_column($produkTerjual, 'qty_diproses')) ?></td>
                    <td class="tc" style="color:#3730A3"><?= array_sum(array_column($produkTerjual, 'qty_dibayar')) ?></td>
                    <td class="tc" style="color:#92400E"><?= array_sum(array_column($produkTerjual, 'qty_pending')) ?></td>
                    <td class="tc" style="color:#C62828"><?= array_sum(array_column($produkTerjual, 'qty_batal')) ?></td>
                    <td class="tr">
                        Rp <?= number_format(array_sum(array_column($produkTerjual, 'total_subtotal')), 0, ',', '.') ?>
                    </td>
                    <td class="tr" style="color:#15803D">
                        Rp <?= number_format(array_sum(array_column($produkTerjual, 'revenue_selesai')), 0, ',', '.') ?>
                    </td>
                    <td class="tr" style="color:#7E22CE">
                        Rp <?= number_format($totalFeeKolom, 0, ',', '.') ?>
                    </td>
                </tr>
            </tfoot>
        </table>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
var chartFont = { family: "'DM Sans', system-ui, sans-serif", size: 11 };

new Chart(document.getElementById('grafikRevenue').getContext('2d'), {
    type: 'bar',
    data: {
        labels: <?= $grafikLabel ?>,
        datasets: [
            {
                label: 'Revenue Selesai',
                data: <?= $grafikRevenue ?>,
                backgroundColor: 'rgba(34,197,94,.7)',
                borderColor: 'rgba(22,163,74,1)',
                borderWidth: 1, borderRadius: 5, stack: 'p'
            },
            {
                label: 'Fee Cancel 15%',
                data: <?= $grafikFee ?>,
                backgroundColor: 'rgba(184,150,62,.65)',
                borderColor: 'rgba(154,124,48,1)',
                borderWidth: 1, borderRadius: 5, stack: 'p'
            }
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: {
            legend: { position: 'top', labels: { font: chartFont, usePointStyle: true } },
            tooltip: {
                callbacks: {
                    label:  c => c.dataset.label + ': Rp ' + c.raw.toLocaleString('id-ID'),
                    footer: items => 'Total: Rp ' + items.reduce((s, i) => s + i.raw, 0).toLocaleString('id-ID'),
                }
            }
        },
        scales: {
            x: { stacked: true, grid: { display: false }, ticks: { font: chartFont } },
            y: {
                stacked: true, beginAtZero: true,
                ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID'), font: chartFont }
            }
        }
    }
});

new Chart(document.getElementById('grafikStatus').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Selesai','Dikirim','Diproses','Dibayar','Pending','Batal'],
        datasets: [{
            data: [
                <?= $totalSelesai ?>, <?= $totalDikirim ?>, <?= $totalDiproses ?>,
                <?= $totalDibayar ?>, <?= $totalPending ?>, <?= $totalBatal ?>
            ],
            backgroundColor: ['#22C55E','#3B82F6','#06B6D4','#6366F1','#F59E0B','#EF4444'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { font: chartFont, padding: 10, usePointStyle: true }
            }
        }
    }
});
</script>

<?php $this->endSection() ?>
