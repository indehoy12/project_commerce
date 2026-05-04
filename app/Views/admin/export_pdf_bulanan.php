<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Bulanan — K-ZOR Interior</title>
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Georgia', 'Times New Roman', serif;
    font-size: 10.5pt;
    color: #1a1a1a;
    background: #fff;
    padding: 32px 36px;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
    line-height: 1.5;
}

/* ── HEADER ── */
.doc-header {
    border-bottom: 2px solid #1a1a1a;
    padding-bottom: 14px;
    margin-bottom: 18px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
}
.doc-company { font-size: 18pt; font-weight: bold; letter-spacing: -0.5px; color: #1a1a1a; }
.doc-company span { color: #8B6914; }
.doc-subtitle { font-size: 9pt; color: #555; margin-top: 2px; font-family: Arial, sans-serif; letter-spacing: 1px; text-transform: uppercase; }
.doc-meta { text-align: right; font-family: Arial, sans-serif; font-size: 9pt; color: #555; line-height: 1.7; }
.doc-period {
    display: inline-block;
    background: #1a1a1a;
    color: #fff;
    padding: 3px 12px;
    font-size: 9pt;
    font-weight: bold;
    letter-spacing: 0.5px;
    margin-bottom: 4px;
}

/* ── SUMMARY BOXES ── */
.summary-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
    margin-bottom: 18px;
}
.sum-box { border: 1px solid #d0d0d0; padding: 10px 12px; font-family: Arial, sans-serif; }
.sum-box-val { font-size: 16pt; font-weight: bold; color: #1a1a1a; line-height: 1; margin-bottom: 3px; }
.sum-box-lbl { font-size: 7.5pt; text-transform: uppercase; letter-spacing: 1px; color: #777; }
.sum-box.accent { background: #1a1a1a; border-color: #1a1a1a; }
.sum-box.accent .sum-box-val { color: #D4AE6A; }
.sum-box.accent .sum-box-lbl { color: rgba(255,255,255,0.5); }

/* ── REVENUE SUMMARY ROW ── */
.rev-summary {
    border: 1px solid #d0d0d0;
    padding: 12px 16px;
    margin-bottom: 18px;
    display: flex;
    gap: 0;
    font-family: Arial, sans-serif;
}
.rev-item { flex: 1; padding: 0 16px; border-right: 1px solid #d0d0d0; }
.rev-item:first-child { padding-left: 0; }
.rev-item:last-child { border-right: none; }
.rev-item-lbl { font-size: 7.5pt; text-transform: uppercase; letter-spacing: 1px; color: #777; margin-bottom: 4px; }
.rev-item-val { font-size: 12pt; font-weight: bold; color: #1a1a1a; }
.rev-item-val.green { color: #166534; }
.rev-item-val.amber { color: #8B6914; }
.rev-item-val.total { font-size: 13pt; }

/* ── INSIGHTS ── */
.insights {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0;
    border: 1px solid #d0d0d0;
    margin-bottom: 18px;
    font-family: Arial, sans-serif;
}
.ins-item { padding: 10px 14px; border-right: 1px solid #d0d0d0; }
.ins-item:last-child { border-right: none; }
.ins-lbl { font-size: 7.5pt; text-transform: uppercase; letter-spacing: 1px; color: #777; margin-bottom: 4px; }
.ins-val { font-size: 11pt; font-weight: bold; color: #1a1a1a; }

/* ── SECTION HEADER ── */
.sec-header {
    font-family: Arial, sans-serif;
    font-size: 7.5pt;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #555;
    border-bottom: 1px solid #d0d0d0;
    padding-bottom: 5px;
    margin-bottom: 8px;
    margin-top: 22px;
}

/* ── TABLES ── */
table { width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 9pt; margin-bottom: 6px; }
thead th {
    background: #1a1a1a; color: #fff;
    padding: 6px 8px; font-size: 7.5pt; font-weight: bold;
    text-transform: uppercase; letter-spacing: 0.5px;
    text-align: left; white-space: nowrap;
}
thead th.tc { text-align: center; }
thead th.tr { text-align: right; }
tbody td { padding: 6px 8px; border-bottom: 1px solid #ebebeb; vertical-align: middle; color: #1a1a1a; }
tbody td.tc { text-align: center; }
tbody td.tr { text-align: right; }
tbody tr:nth-child(even) { background: #fafafa; }
tbody tr:last-child td { border-bottom: none; }
tfoot td { padding: 7px 8px; font-weight: bold; border-top: 2px solid #1a1a1a; background: #f2f2f2; font-size: 9.5pt; }
tfoot td.tc { text-align: center; }
tfoot td.tr { text-align: right; }

.best-row { background: #fffbf0 !important; }
.best-row td { border-left: 3px solid #8B6914; }
.best-mark { font-size: 8pt; color: #8B6914; font-weight: bold; margin-left: 4px; }

/* ── STATUS COLORS ── */
.sc { font-size: 9pt; font-weight: bold; }
.sc-0       { color: #aaa; }
.sc-selesai { color: #166534; }
.sc-dikirim { color: #075985; }
.sc-diproses{ color: #0e7490; }
.sc-dibayar { color: #3730a3; }
.sc-pending { color: #92400e; }
.sc-batal   { color: #991b1b; }

/* ── TOP PRODUK RANK BADGE ── */
.rank {
    display: inline-block;
    width: 20px; height: 20px;
    border-radius: 50%;
    text-align: center; line-height: 20px;
    font-size: 8.5pt; font-weight: bold;
}
.rank-1 { background: #FEF9C3; color: #A16207; border: 1px solid #FDE047; }
.rank-2 { background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; }
.rank-3 { background: #FEF3C7; color: #92400E; border: 1px solid #FCD34D; }
.rank-n { background: #f5f5f5; color: #888; border: 1px solid #ddd; }

/* ── FOOTER ── */
.doc-footer {
    margin-top: 28px;
    border-top: 1px solid #d0d0d0;
    padding-top: 10px;
    font-family: Arial, sans-serif;
    font-size: 8pt; color: #999;
    display: flex; justify-content: space-between;
}

/* ── PRINT BUTTON ── */
.print-btn {
    position: fixed; bottom: 20px; right: 20px;
    background: #1a1a1a; color: #fff;
    border: none; padding: 10px 22px; border-radius: 4px;
    font-size: 12px; font-weight: bold; cursor: pointer;
    font-family: Arial, sans-serif;
    box-shadow: 0 2px 8px rgba(0,0,0,0.25);
}
.print-btn:hover { background: #8B6914; }

@media print {
    .print-btn { display: none; }
    body { padding: 0; }
    @page { margin: 12mm 14mm; size: A4 landscape; }
}
</style>
</head>
<body>

<?php
// ── Nama bulan (sesuai controller: $namaBulan) ────────────────────────────
// Controller bulanan mengirim $namaBulan (bukan $namaBulanArr)
$namaBulan = [
    1  => 'Januari',   2  => 'Februari', 3  => 'Maret',
    4  => 'April',     5  => 'Mei',      6  => 'Juni',
    7  => 'Juli',      8  => 'Agustus',  9  => 'September',
    10 => 'Oktober',   11 => 'November', 12 => 'Desember',
];

// ── Kalkulasi insights dari $laporan ──────────────────────────────────────
// Controller mengirim: $bulanAktif (sudah dihitung)
// Kita hitung $bestBulan dan $bestRevenue untuk sorot baris terbaik
$bestBulan   = null;
$bestRevenue = 0;

if (!empty($laporan)) {
    foreach ($laporan as $row) {
        if ((float)$row['revenue'] > $bestRevenue) {
            $bestRevenue = (float)$row['revenue'];
            $bestBulan   = (int)$row['bulan'];
        }
    }
}

// $bulanAktif sudah dikirim controller
$avgMonthlyRevenue = $bulanAktif > 0 ? round($totalRevenue / $bulanAktif) : 0;
$conversionRate    = $totalOrder > 0 ? round(($totalSelesai / $totalOrder) * 100, 1) : 0;
$cancelRate        = $totalOrder > 0 ? round(($totalBatal   / $totalOrder) * 100, 1) : 0;
$avgPerOrder       = $totalSelesai > 0 ? round($totalRevenue / $totalSelesai) : 0;
?>

<!-- ════ HEADER ════ -->
<div class="doc-header">
    <div>
        <div class="doc-company">K-ZOR <span>Interior</span></div>
        <div class="doc-subtitle">Laporan Penjualan Bulanan</div>
    </div>
    <div class="doc-meta">
        <div class="doc-period">Tahun <?= $tahun ?></div><br>
        Dicetak: <?= date('d F Y, H:i') ?> WIB<br>
        Periode: Januari – Desember <?= $tahun ?>
    </div>
</div>

<!-- ════ RINGKASAN ORDER ════ -->
<!-- Controller mengirim: $totalOrder, $totalSelesai, $totalDikirim, $totalDiproses,
     $totalDibayar, $totalPending, $totalBatal, $bulanAktif -->
<div class="summary-grid">
    <!-- Baris 1 -->
    <div class="sum-box">
        <div class="sum-box-val"><?= $totalOrder ?></div>
        <div class="sum-box-lbl">Total Order</div>
    </div>
    <div class="sum-box">
        <div class="sum-box-val" style="color:#166534"><?= $totalSelesai ?></div>
        <div class="sum-box-lbl">Selesai</div>
    </div>
    <div class="sum-box">
        <div class="sum-box-val" style="color:#991b1b"><?= $totalBatal ?></div>
        <div class="sum-box-lbl">Dibatalkan</div>
    </div>
    <div class="sum-box accent">
        <div class="sum-box-val"><?= $bulanAktif ?>/12</div>
        <div class="sum-box-lbl">Bulan Aktif</div>
    </div>
    <!-- Baris 2 -->
    <div class="sum-box">
        <div class="sum-box-val" style="color:#075985"><?= $totalDikirim ?></div>
        <div class="sum-box-lbl">Dikirim</div>
    </div>
    <div class="sum-box">
        <div class="sum-box-val" style="color:#0e7490"><?= $totalDiproses ?></div>
        <div class="sum-box-lbl">Diproses</div>
    </div>
    <div class="sum-box">
        <div class="sum-box-val" style="color:#3730a3"><?= $totalDibayar ?></div>
        <div class="sum-box-lbl">Dibayar</div>
    </div>
    <div class="sum-box">
        <div class="sum-box-val" style="color:#92400e"><?= $totalPending ?></div>
        <div class="sum-box-lbl">Pending</div>
    </div>
</div>

<!-- ════ RINGKASAN PENDAPATAN ════ -->
<!-- Controller mengirim: $totalRevenue, $totalFeeCancel, $totalPendapatan, $nilaiOrderBatal -->
<div class="rev-summary">
    <div class="rev-item">
        <div class="rev-item-lbl">Revenue Order Selesai</div>
        <div class="rev-item-val green">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></div>
    </div>
    <div class="rev-item">
        <div class="rev-item-lbl">Fee Pembatalan (15%)</div>
        <div class="rev-item-val amber">Rp <?= number_format($totalFeeCancel, 0, ',', '.') ?></div>
    </div>
    <div class="rev-item">
        <div class="rev-item-lbl">Rata-rata / Bulan Aktif</div>
        <div class="rev-item-val">Rp <?= number_format($avgMonthlyRevenue, 0, ',', '.') ?></div>
    </div>
    <div class="rev-item">
        <div class="rev-item-lbl">Total Pendapatan Bersih</div>
        <div class="rev-item-val total">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></div>
    </div>
</div>

<!-- ════ INSIGHTS ════ -->
<div class="insights">
    <div class="ins-item">
        <div class="ins-lbl">Bulan Terbaik</div>
        <div class="ins-val"><?= $bestBulan ? $namaBulan[$bestBulan] : '—' ?></div>
    </div>
    <div class="ins-item">
        <div class="ins-lbl">Conversion Rate</div>
        <div class="ins-val"><?= $conversionRate ?>%</div>
    </div>
    <div class="ins-item">
        <div class="ins-lbl">Cancel Rate</div>
        <div class="ins-val"><?= $cancelRate ?>%</div>
    </div>
    <div class="ins-item">
        <div class="ins-lbl">Rata-rata per Order</div>
        <div class="ins-val">Rp <?= number_format($avgPerOrder, 0, ',', '.') ?></div>
    </div>
</div>

<!-- ════ TABEL DETAIL PER BULAN ════ -->
<div class="sec-header">Detail Transaksi Per Bulan — Tahun <?= $tahun ?></div>

<?php if (empty($laporan)): ?>
<p style="text-align:center;padding:20px;color:#aaa;font-family:Arial,sans-serif;font-size:9pt">
    Tidak ada data untuk tahun <?= $tahun ?>.
</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Bulan</th>
            <th class="tc">Total Order</th>
            <th class="tc">Selesai</th>
            <th class="tc">Dikirim</th>
            <th class="tc">Diproses</th>
            <th class="tc">Dibayar</th>
            <th class="tc">Pending</th>
            <th class="tc">Batal</th>
            <th class="tr">Revenue Selesai</th>
            <th class="tr">Fee Cancel</th>
            <th class="tr">Total Pendapatan</th>
            <th class="tr">% Rev</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($laporan as $row):
        $isBest = ((int)$row['bulan'] === $bestBulan && $bestRevenue > 0);
        $pct    = $totalRevenue > 0 ? round(((float)$row['revenue'] / $totalRevenue) * 100, 1) : 0;
        ?>
    <tr class="<?= $isBest ? 'best-row' : '' ?>">
        <td style="font-weight:bold">
            <?= $namaBulan[$row['bulan']] ?>
            <?php if ($isBest): ?>
                <span class="best-mark">&#9733; Terbaik</span>
            <?php endif; ?>
        </td>
        <td class="tc" style="font-weight:bold"><?= $row['total_order'] ?></td>
        <td class="tc"><span class="sc sc-selesai"><?= $row['order_selesai'] ?></span></td>
        <td class="tc"><span class="sc sc-dikirim"><?= $row['order_dikirim'] ?></span></td>
        <td class="tc"><span class="sc sc-diproses"><?= $row['order_diproses'] ?></span></td>
        <td class="tc"><span class="sc sc-dibayar"><?= $row['order_dibayar'] ?></span></td>
        <td class="tc"><span class="sc sc-pending"><?= $row['order_pending'] ?></span></td>
        <td class="tc"><span class="sc sc-batal"><?= $row['order_batal'] ?></span></td>
        <td class="tr" style="color:#166534;font-weight:bold">
            Rp <?= number_format($row['revenue'], 0, ',', '.') ?>
        </td>
        <td class="tr">
            <?php if ($row['fee_cancel'] > 0): ?>
                <span style="color:#8B6914;font-weight:bold">
                    Rp <?= number_format($row['fee_cancel'], 0, ',', '.') ?>
                </span>
            <?php else: ?>
                <span style="color:#ccc">—</span>
            <?php endif; ?>
        </td>
        <td class="tr" style="color:#8B6914;font-weight:bold">
            Rp <?= number_format($row['total_pendapatan'], 0, ',', '.') ?>
        </td>
        <td class="tr" style="color:#555;font-size:8.5pt">
            <?= $pct > 0 ? $pct.'%' : '—' ?>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td>TOTAL <?= $tahun ?></td>
            <td class="tc"><?= $totalOrder ?></td>
            <td class="tc" style="color:#166534"><?= $totalSelesai ?></td>
            <td class="tc" style="color:#075985"><?= $totalDikirim ?></td>
            <td class="tc" style="color:#0e7490"><?= $totalDiproses ?></td>
            <td class="tc" style="color:#3730a3"><?= $totalDibayar ?></td>
            <td class="tc" style="color:#92400e"><?= $totalPending ?></td>
            <td class="tc" style="color:#991b1b"><?= $totalBatal ?></td>
            <td class="tr" style="color:#166534">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></td>
            <td class="tr" style="color:#8B6914">Rp <?= number_format($totalFeeCancel, 0, ',', '.') ?></td>
            <td class="tr" style="color:#8B6914">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></td>
            <td class="tr">100%</td>
        </tr>
    </tfoot>
</table>
<?php endif; ?>

<!-- ════ TABEL PERFORMA PER BULAN ════ -->
<!-- Dihitung dari $laporan — semua variabel sudah tersedia -->
<?php if (!empty($laporan) && $totalRevenue > 0): ?>
<div class="sec-header">Ringkasan Performa Per Bulan</div>
<table>
    <thead>
        <tr>
            <th>Bulan</th>
            <th class="tc">Order Masuk</th>
            <th class="tc">Conversion Rate</th>
            <th class="tc">Cancel Rate</th>
            <th class="tr">Avg / Order</th>
            <th class="tr">Kontribusi Revenue</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($laporan as $row):
        $rowConv   = $row['total_order']   > 0 ? round(($row['order_selesai'] / $row['total_order']) * 100, 1) : 0;
        $rowCancel = $row['total_order']   > 0 ? round(($row['order_batal']   / $row['total_order']) * 100, 1) : 0;
        $rowAvg    = $row['order_selesai'] > 0 ? round($row['revenue'] / $row['order_selesai']) : 0;
        $rowShare  = $totalRevenue         > 0 ? round(((float)$row['revenue'] / $totalRevenue) * 100, 1) : 0;
        $isZero    = $row['total_order'] == 0;
        $isBest    = ((int)$row['bulan'] === $bestBulan);
        $convColor = $rowConv >= 70 ? '#166534' : ($rowConv >= 40 ? '#92400e' : '#991b1b');
        $cancColor = $rowCancel > 20 ? '#991b1b' : ($rowCancel > 0 ? '#92400e' : '#166534');
        ?>
    <tr style="<?= $isZero ? 'opacity:.4' : '' ?>">
        <td style="font-weight:bold">
            <?= $namaBulan[$row['bulan']] ?>
            <?php if ($isBest): ?><span class="best-mark">&#9733;</span><?php endif; ?>
        </td>
        <td class="tc"><?= !$isZero ? $row['total_order'].' order' : '—' ?></td>
        <td class="tc" style="font-weight:bold;color:<?= $convColor ?>">
            <?= !$isZero ? $rowConv.'%' : '—' ?>
        </td>
        <td class="tc" style="font-weight:bold;color:<?= $cancColor ?>">
            <?= !$isZero ? $rowCancel.'%' : '—' ?>
        </td>
        <td class="tr">
            <?= $rowAvg > 0 ? 'Rp '.number_format($rowAvg, 0, ',', '.') : '—' ?>
        </td>
        <td class="tr" style="font-weight:bold;color:#8B6914">
            <?= $rowShare > 0 ? $rowShare.'%' : '—' ?>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td>TOTAL <?= $tahun ?></td>
            <td class="tc"><?= $totalOrder ?> order</td>
            <td class="tc" style="color:<?= $conversionRate >= 70 ? '#166534' : '#92400e' ?>">
                <?= $conversionRate ?>%
            </td>
            <td class="tc" style="color:<?= $cancelRate > 20 ? '#991b1b' : '#92400e' ?>">
                <?= $cancelRate ?>%
            </td>
            <td class="tr">Rp <?= number_format($avgPerOrder, 0, ',', '.') ?></td>
            <td class="tr" style="color:#8B6914">100%</td>
        </tr>
    </tfoot>
</table>
<?php endif; ?>

<!-- ════ TOP PRODUK TERLARIS ════ -->
<!-- Controller mengirim: $topProdukTahunan -->
<?php if (!empty($topProdukTahunan)): ?>
<div class="sec-header">Top Produk Terlaris — Tahun <?= $tahun ?></div>
<table>
    <thead>
        <tr>
            <th style="width:30px">#</th>
            <th>Nama Produk</th>
            <th class="tc">Total Terjual</th>
            <th class="tc">Qty Selesai</th>
            <th class="tc">Qty Batal</th>
            <th class="tr">Revenue Selesai</th>
            <th class="tr">Fee Cancel</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($topProdukTahunan as $i => $prod):
        if ($i === 0) {
            $rankCls = 'rank-1';
        } elseif ($i === 1) {
            $rankCls = 'rank-2';
        } elseif ($i === 2) {
            $rankCls = 'rank-3';
        } else {
            $rankCls = 'rank-n';
        }
        ?>
    <tr>
        <td class="tc">
            <span class="rank <?= $rankCls ?>"><?= $i + 1 ?></span>
        </td>
        <td style="font-weight:bold"><?= esc($prod['nama_produk']) ?></td>
        <td class="tc" style="font-weight:bold">
            <?= number_format($prod['total_terjual']) ?> pcs
        </td>
        <td class="tc">
            <span class="sc sc-selesai"><?= $prod['qty_selesai'] ?></span>
        </td>
        <td class="tc">
            <span class="sc sc-batal"><?= $prod['qty_batal'] ?></span>
        </td>
        <td class="tr" style="color:#166534;font-weight:bold">
            Rp <?= number_format($prod['revenue_selesai'], 0, ',', '.') ?>
        </td>
        <td class="tr">
            <?php if ($prod['fee_cancel'] > 0): ?>
                <span style="color:#8B6914;font-weight:bold">
                    Rp <?= number_format($prod['fee_cancel'], 0, ',', '.') ?>
                </span>
            <?php else: ?>
                <span style="color:#ccc">—</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>

<!-- ════ FOOTER ════ -->
<div class="doc-footer">
    <span>K-ZOR Interior &nbsp;&bull;&nbsp; Laporan Bulanan &nbsp;&bull;&nbsp; Tahun <?= $tahun ?></span>
    <span>Digenerate: <?= date('d/m/Y H:i:s') ?> WIB</span>
</div>

<button class="print-btn" onclick="window.print()">&#128438; Cetak / Simpan PDF</button>

</body>
</html>
