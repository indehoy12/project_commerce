<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Harian — K-ZOR Interior</title>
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
.sum-box {
    border: 1px solid #d0d0d0;
    padding: 10px 12px;
    font-family: Arial, sans-serif;
}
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
.rev-item-val.total { color: #1a1a1a; font-size: 13pt; }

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
    margin-top: 20px;
}
.sec-header:first-of-type { margin-top: 0; }

/* ── INSIGHTS ROW ── */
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

/* ── TABLES ── */
table { width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 9pt; margin-bottom: 6px; }
thead th {
    background: #1a1a1a;
    color: #fff;
    padding: 6px 8px;
    font-size: 7.5pt;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    text-align: left;
    white-space: nowrap;
}
thead th.tc { text-align: center; }
thead th.tr { text-align: right; }
tbody td {
    padding: 6px 8px;
    border-bottom: 1px solid #ebebeb;
    vertical-align: middle;
    color: #1a1a1a;
}
tbody td.tc { text-align: center; }
tbody td.tr { text-align: right; }
tbody tr:nth-child(even) { background: #fafafa; }
tbody tr:last-child td { border-bottom: none; }
tfoot td {
    padding: 7px 8px;
    font-weight: bold;
    border-top: 2px solid #1a1a1a;
    background: #f2f2f2;
    font-size: 9.5pt;
}
tfoot td.tc { text-align: center; }
tfoot td.tr { text-align: right; }

.peak-row { background: #fffbf0 !important; }
.peak-row td { border-left: 3px solid #8B6914; }
.peak-mark { font-size: 8pt; color: #8B6914; font-weight: bold; margin-left: 4px; }

/* ── STATUS COUNTS ── */
.sc { font-size: 9pt; font-weight: bold; }
.sc-0       { color: #aaa; }
.sc-selesai { color: #166534; }
.sc-dikirim { color: #075985; }
.sc-diproses{ color: #0e7490; }
.sc-dibayar { color: #3730a3; }
.sc-pending { color: #92400e; }
.sc-batal   { color: #991b1b; }

/* ── FOOTER ── */
.doc-footer {
    margin-top: 28px;
    border-top: 1px solid #d0d0d0;
    padding-top: 10px;
    font-family: Arial, sans-serif;
    font-size: 8pt;
    color: #999;
    display: flex;
    justify-content: space-between;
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
// ── Nama bulan (sesuai controller: $namaBulanArr) ──────────────────────────
$namaBulanArr = [
    1  => 'Januari',   2  => 'Februari', 3  => 'Maret',
    4  => 'April',     5  => 'Mei',      6  => 'Juni',
    7  => 'Juli',      8  => 'Agustus',  9  => 'September',
    10 => 'Oktober',   11 => 'November', 12 => 'Desember',
];

// ── Kalkulasi insights dari $laporan ──────────────────────────────────────
// Controller mengirim: $jumlahHariAktif (sudah dihitung)
// Kita butuh $peakDay, $peakRevenue untuk sorot baris tertinggi
$peakDay     = null;
$peakRevenue = 0;

if (!empty($laporan)) {
    foreach ($laporan as $row) {
        if ((float)$row['revenue'] > $peakRevenue) {
            $peakRevenue = (float)$row['revenue'];
            $peakDay     = $row['tanggal'];
        }
    }
}

// $jumlahHariAktif sudah dikirim oleh controller
$daysInMonth        = cal_days_in_month(CAL_GREGORIAN, (int)$bulan, (int)$tahun);
$avgRevPerActiveDay = $jumlahHariAktif > 0 ? round($totalRevenue / $jumlahHariAktif) : 0;
$conversionRate     = $totalOrder > 0 ? round(($totalSelesai / $totalOrder) * 100, 1) : 0;
$cancelRate         = $totalOrder > 0 ? round(($totalBatal   / $totalOrder) * 100, 1) : 0;

// Total fee_cancel_produk — dihitung aman dari array
$totalFeeKolomProduk = !empty($produkTerjual)
    ? array_sum(array_column($produkTerjual, 'fee_cancel_produk'))
    : 0;
?>

<!-- ════ HEADER ════ -->
<div class="doc-header">
    <div>
        <div class="doc-company">K-ZOR <span>Interior</span></div>
        <div class="doc-subtitle">Laporan Penjualan Harian</div>
    </div>
    <div class="doc-meta">
        <div class="doc-period"><?= $namaBulanArr[$bulan] ?> <?= $tahun ?></div><br>
        Dicetak: <?= date('d F Y, H:i') ?> WIB<br>
        Periode: 01 – <?= $daysInMonth ?> <?= $namaBulanArr[$bulan] ?> <?= $tahun ?>
    </div>
</div>

<!-- ════ RINGKASAN ORDER ════ -->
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
        <div class="sum-box-val"><?= $jumlahHariAktif ?>/<?= $daysInMonth ?></div>
        <div class="sum-box-lbl">Hari Aktif</div>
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
        <div class="rev-item-lbl">Rata-rata / Hari Aktif</div>
        <div class="rev-item-val">Rp <?= number_format($avgRevPerActiveDay, 0, ',', '.') ?></div>
    </div>
    <div class="rev-item">
        <div class="rev-item-lbl">Total Pendapatan Bersih</div>
        <div class="rev-item-val total">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></div>
    </div>
</div>

<!-- ════ INSIGHTS ════ -->
<div class="insights">
    <div class="ins-item">
        <div class="ins-lbl">Hari Transaksi Terbaik</div>
        <div class="ins-val"><?= $peakDay ? date('d M Y', strtotime($peakDay)) : '—' ?></div>
    </div>
    <div class="ins-item">
        <div class="ins-lbl">Revenue Hari Terbaik</div>
        <div class="ins-val">Rp <?= number_format($peakRevenue, 0, ',', '.') ?></div>
    </div>
    <div class="ins-item">
        <div class="ins-lbl">Conversion Rate</div>
        <div class="ins-val"><?= $conversionRate ?>%</div>
    </div>
    <div class="ins-item">
        <div class="ins-lbl">Cancel Rate</div>
        <div class="ins-val"><?= $cancelRate ?>%</div>
    </div>
</div>

<!-- ════ TABEL DETAIL PER HARI ════ -->
<div class="sec-header">Detail Transaksi Per Hari — <?= $namaBulanArr[$bulan] ?> <?= $tahun ?></div>

<?php if (empty($laporan)): ?>
<p style="text-align:center;padding:20px;color:#aaa;font-family:Arial,sans-serif;font-size:9pt">
    Tidak ada data untuk periode ini.
</p>
<?php else: ?>
<table>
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
            <th class="tr">Fee Cancel</th>
            <th class="tr">Total Pendapatan</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($laporan as $row):
        $isPeak = ($row['tanggal'] === $peakDay && $peakRevenue > 0);
        ?>
    <tr class="<?= $isPeak ? 'peak-row' : '' ?>">
        <td style="font-weight:bold">
            <?= date('d F Y', strtotime($row['tanggal'])) ?>
            <?php if ($isPeak): ?>
                <span class="peak-mark">&#9733; Tertinggi</span>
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
    </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td>TOTAL <?= strtoupper($namaBulanArr[$bulan]) ?> <?= $tahun ?></td>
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
        </tr>
    </tfoot>
</table>
<?php endif; ?>

<!-- ════ TABEL PRODUK TERJUAL ════ -->
<!-- Controller mengirim: $produkTerjual (filter by $tanggal), $tanggal -->
<?php if (!empty($produkTerjual)): ?>
<div class="sec-header" style="margin-top:22px">
    Produk Terjual — <?= date('d F Y', strtotime($tanggal)) ?>
</div>
<table>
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
        <td style="font-weight:bold"><?= esc($item['nama_produk']) ?></td>
        <td class="tc" style="font-weight:bold"><?= $item['total_qty'] ?></td>
        <td class="tc">
            <span class="sc <?= $item['qty_selesai']  > 0 ? 'sc-selesai' : 'sc-0' ?>">
                <?= $item['qty_selesai']  > 0 ? $item['qty_selesai'] : '—' ?>
            </span>
        </td>
        <td class="tc">
            <span class="sc <?= $item['qty_dikirim']  > 0 ? 'sc-dikirim' : 'sc-0' ?>">
                <?= $item['qty_dikirim']  > 0 ? $item['qty_dikirim'] : '—' ?>
            </span>
        </td>
        <td class="tc">
            <span class="sc <?= $item['qty_diproses'] > 0 ? 'sc-diproses' : 'sc-0' ?>">
                <?= $item['qty_diproses'] > 0 ? $item['qty_diproses'] : '—' ?>
            </span>
        </td>
        <td class="tc">
            <span class="sc <?= $item['qty_dibayar']  > 0 ? 'sc-dibayar' : 'sc-0' ?>">
                <?= $item['qty_dibayar']  > 0 ? $item['qty_dibayar'] : '—' ?>
            </span>
        </td>
        <td class="tc">
            <span class="sc <?= $item['qty_pending']  > 0 ? 'sc-pending' : 'sc-0' ?>">
                <?= $item['qty_pending']  > 0 ? $item['qty_pending'] : '—' ?>
            </span>
        </td>
        <td class="tc">
            <span class="sc <?= $item['qty_batal']    > 0 ? 'sc-batal' : 'sc-0' ?>">
                <?= $item['qty_batal']    > 0 ? $item['qty_batal'] : '—' ?>
            </span>
        </td>
        <td class="tr" style="color:#555">
            Rp <?= number_format($item['total_subtotal'], 0, ',', '.') ?>
        </td>
        <td class="tr" style="color:#166534;font-weight:bold">
            Rp <?= number_format($item['revenue_selesai'], 0, ',', '.') ?>
        </td>
        <td class="tr">
            <?php if ($item['fee_cancel_produk'] > 0): ?>
                <span style="color:#8B6914;font-weight:bold">
                    Rp <?= number_format($item['fee_cancel_produk'], 0, ',', '.') ?>
                </span>
            <?php else: ?>
                <span style="color:#ccc">—</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td>Grand Total</td>
            <td class="tc"><?= array_sum(array_column($produkTerjual, 'total_qty')) ?></td>
            <td class="tc" style="color:#166534"><?= array_sum(array_column($produkTerjual, 'qty_selesai')) ?></td>
            <td class="tc" style="color:#075985"><?= array_sum(array_column($produkTerjual, 'qty_dikirim')) ?></td>
            <td class="tc" style="color:#0e7490"><?= array_sum(array_column($produkTerjual, 'qty_diproses')) ?></td>
            <td class="tc" style="color:#3730a3"><?= array_sum(array_column($produkTerjual, 'qty_dibayar')) ?></td>
            <td class="tc" style="color:#92400e"><?= array_sum(array_column($produkTerjual, 'qty_pending')) ?></td>
            <td class="tc" style="color:#991b1b"><?= array_sum(array_column($produkTerjual, 'qty_batal')) ?></td>
            <td class="tr">
                Rp <?= number_format(array_sum(array_column($produkTerjual, 'total_subtotal')), 0, ',', '.') ?>
            </td>
            <td class="tr" style="color:#166534">
                Rp <?= number_format(array_sum(array_column($produkTerjual, 'revenue_selesai')), 0, ',', '.') ?>
            </td>
            <td class="tr" style="color:#8B6914">
                Rp <?= number_format($totalFeeKolomProduk, 0, ',', '.') ?>
            </td>
        </tr>
    </tfoot>
</table>
<?php endif; ?>

<!-- ════ FOOTER ════ -->
<div class="doc-footer">
    <span>K-ZOR Interior &nbsp;&bull;&nbsp; Laporan Harian &nbsp;&bull;&nbsp; <?= $namaBulanArr[$bulan] ?> <?= $tahun ?></span>
    <span>Digenerate: <?= date('d/m/Y H:i:s') ?> WIB</span>
</div>

<button class="print-btn" onclick="window.print()">&#128438; Cetak / Simpan PDF</button>

</body>
</html>
