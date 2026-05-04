<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Laporan extends BaseController
{
    // =========================================================================
    //  LAPORAN HARIAN
    // =========================================================================
    public function harian()
    {
        $bulan   = (int)($this->request->getGet('bulan')   ?? date('n'));
        $tahun   = (int)($this->request->getGet('tahun')   ?? date('Y'));
        $tanggal = $this->request->getGet('tanggal')       ?? date('Y-m-d');

        $db = \Config\Database::connect();

        // ── Tabel laporan per hari ────────────────────────────────────────────
        $laporan = $db->query("
            SELECT
                DATE(created_at)                                                            AS tanggal,
                COUNT(*)                                                                    AS total_order,
                SUM(status = 'selesai')                                                     AS order_selesai,
                SUM(status = 'dikirim')                                                     AS order_dikirim,
                SUM(status = 'diproses')                                                    AS order_diproses,
                SUM(status = 'dibayar')                                                     AS order_dibayar,
                SUM(status = 'pending')                                                     AS order_pending,
                SUM(status = 'dibatalkan')                                                  AS order_batal,

                COALESCE(SUM(CASE WHEN status = 'selesai' THEN total ELSE 0 END), 0)       AS revenue,

                COALESCE(SUM(CASE
                    WHEN status       = 'dibatalkan'
                     AND cancelled_by = 'customer'
                     AND fee_cancel   > 0
                    THEN fee_cancel ELSE 0 END), 0)                                         AS fee_cancel,

                COALESCE(SUM(CASE WHEN status = 'selesai' THEN total ELSE 0 END), 0)
                + COALESCE(SUM(CASE
                    WHEN status       = 'dibatalkan'
                     AND cancelled_by = 'customer'
                     AND fee_cancel   > 0
                    THEN fee_cancel ELSE 0 END), 0)                                         AS total_pendapatan

            FROM orders
            WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?
            GROUP BY DATE(created_at)
            ORDER BY tanggal ASC
        ", [$bulan, $tahun])->getResultArray();

        // ── Statistik ringkasan ───────────────────────────────────────────────
        $stats = $db->query("
            SELECT
                COUNT(*)                                                                    AS total_order,
                SUM(status = 'selesai')                                                     AS total_selesai,
                SUM(status = 'dikirim')                                                     AS total_dikirim,
                SUM(status = 'diproses')                                                    AS total_diproses,
                SUM(status = 'dibayar')                                                     AS total_dibayar,
                SUM(status = 'pending')                                                     AS total_pending,
                SUM(status = 'dibatalkan')                                                  AS total_batal,

                COALESCE(SUM(CASE WHEN status = 'selesai' THEN total ELSE 0 END), 0)       AS total_revenue,

                COALESCE(SUM(CASE
                    WHEN status       = 'dibatalkan'
                     AND cancelled_by = 'customer'
                     AND fee_cancel   > 0
                    THEN fee_cancel ELSE 0 END), 0)                                         AS total_fee_cancel,

                COALESCE(SUM(CASE WHEN status = 'selesai' THEN total ELSE 0 END), 0)
                + COALESCE(SUM(CASE
                    WHEN status       = 'dibatalkan'
                     AND cancelled_by = 'customer'
                     AND fee_cancel   > 0
                    THEN fee_cancel ELSE 0 END), 0)                                         AS total_pendapatan,

                -- Nilai order batal (total asli sebelum cancel)
                COALESCE(SUM(CASE WHEN status = 'dibatalkan' THEN total ELSE 0 END), 0)    AS nilai_order_batal,

                -- Revenue per status aktif (untuk breakdown tabel status)
                COALESCE(SUM(CASE WHEN status = 'dikirim'  THEN total ELSE 0 END), 0)      AS rev_dikirim,
                COALESCE(SUM(CASE WHEN status = 'diproses' THEN total ELSE 0 END), 0)      AS rev_diproses,
                COALESCE(SUM(CASE WHEN status = 'dibayar'  THEN total ELSE 0 END), 0)      AS rev_dibayar,
                COALESCE(SUM(CASE WHEN status = 'pending'  THEN total ELSE 0 END), 0)      AS rev_pending

            FROM orders
            WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?
        ", [$bulan, $tahun])->getRowArray();

        // ── Produk terjual per tanggal ────────────────────────────────────────
        $produkTerjual = $db->query("
            SELECT
                oi.product_id,
                oi.nama_produk,
                SUM(oi.qty)                                                                 AS total_qty,
                SUM(CASE WHEN o.status = 'selesai'    THEN oi.qty ELSE 0 END)              AS qty_selesai,
                SUM(CASE WHEN o.status = 'dikirim'    THEN oi.qty ELSE 0 END)              AS qty_dikirim,
                SUM(CASE WHEN o.status = 'diproses'   THEN oi.qty ELSE 0 END)              AS qty_diproses,
                SUM(CASE WHEN o.status = 'dibayar'    THEN oi.qty ELSE 0 END)              AS qty_dibayar,
                SUM(CASE WHEN o.status = 'pending'    THEN oi.qty ELSE 0 END)              AS qty_pending,
                SUM(CASE WHEN o.status = 'dibatalkan' THEN oi.qty ELSE 0 END)              AS qty_batal,
                SUM(oi.subtotal)                                                            AS total_subtotal,
                SUM(CASE WHEN o.status = 'selesai'    THEN oi.subtotal ELSE 0 END)        AS revenue_selesai,
                COALESCE(SUM(CASE
                    WHEN o.status       = 'dibatalkan'
                     AND o.cancelled_by = 'customer'
                     AND o.fee_cancel   > 0
                    THEN (oi.qty / (
                        SELECT SUM(oi2.qty) FROM order_items oi2 WHERE oi2.order_id = o.id
                    )) * o.fee_cancel ELSE 0 END), 0)                                       AS fee_cancel_produk
            FROM order_items oi
            JOIN orders o ON o.id = oi.order_id
            WHERE DATE(o.created_at) = ?
            GROUP BY oi.product_id, oi.nama_produk
            ORDER BY total_qty DESC
        ", [$tanggal])->getResultArray();

        // ── Jumlah hari aktif (ada transaksi) ────────────────────────────────
        $jumlahHariAktif = count(array_filter($laporan, fn ($r) => $r['total_order'] > 0));

        // ── Data grafik ───────────────────────────────────────────────────────
        $grafikLabel      = json_encode(array_column($laporan, 'tanggal'));
        $grafikRevenue    = json_encode(array_column($laporan, 'revenue'));
        $grafikFee        = json_encode(array_column($laporan, 'fee_cancel'));
        $grafikPendapatan = json_encode(array_column($laporan, 'total_pendapatan'));

        $namaBulanArr = $this->getNamaBulan();

        return view('admin/laporan_harian', [
            'bulan'            => $bulan,
            'tahun'            => $tahun,
            'tanggal'          => $tanggal,
            'laporan'          => $laporan,
            'produkTerjual'    => $produkTerjual,
            'grafikLabel'      => $grafikLabel,
            'grafikRevenue'    => $grafikRevenue,
            'grafikFee'        => $grafikFee,
            'grafikPendapatan' => $grafikPendapatan,
            'namaBulanArr'     => $namaBulanArr,

            // Ringkasan total
            'totalOrder'       => (int)($stats['total_order']      ?? 0),
            'totalSelesai'     => (int)($stats['total_selesai']    ?? 0),
            'totalDikirim'     => (int)($stats['total_dikirim']    ?? 0),
            'totalDiproses'    => (int)($stats['total_diproses']   ?? 0),
            'totalDibayar'     => (int)($stats['total_dibayar']    ?? 0),
            'totalPending'     => (int)($stats['total_pending']    ?? 0),
            'totalBatal'       => (int)($stats['total_batal']      ?? 0),
            'totalRevenue'     => (float)($stats['total_revenue']    ?? 0),
            'totalFeeCancel'   => (float)($stats['total_fee_cancel'] ?? 0),
            'totalPendapatan'  => (float)($stats['total_pendapatan'] ?? 0),

            // Nilai order batal (total asli, bukan fee)
            'nilaiOrderBatal'  => (float)($stats['nilai_order_batal'] ?? 0),

            // Revenue per status aktif (untuk tabel rincian status)
            'revDikirim'       => (float)($stats['rev_dikirim']  ?? 0),
            'revDiproses'      => (float)($stats['rev_diproses'] ?? 0),
            'revDibayar'       => (float)($stats['rev_dibayar']  ?? 0),
            'revPending'       => (float)($stats['rev_pending']  ?? 0),

            // Jumlah hari ada transaksi
            'jumlahHariAktif'  => $jumlahHariAktif,
        ]);
    }

    // =========================================================================
    //  LAPORAN BULANAN
    // =========================================================================
    public function bulanan()
    {
        $tahun    = (int)($this->request->getGet('tahun') ?? date('Y'));
        $db       = \Config\Database::connect();
        $namaBulan = $this->getNamaBulan();

        // ── Tabel laporan per bulan ───────────────────────────────────────────
        $laporan = $db->query("
            SELECT
                MONTH(created_at)                                                           AS bulan,
                COUNT(*)                                                                    AS total_order,
                SUM(status = 'selesai')                                                     AS order_selesai,
                SUM(status = 'dikirim')                                                     AS order_dikirim,
                SUM(status = 'diproses')                                                    AS order_diproses,
                SUM(status = 'dibayar')                                                     AS order_dibayar,
                SUM(status = 'pending')                                                     AS order_pending,
                SUM(status = 'dibatalkan')                                                  AS order_batal,

                COALESCE(SUM(CASE WHEN status = 'selesai' THEN total ELSE 0 END), 0)       AS revenue,

                COALESCE(SUM(CASE
                    WHEN status       = 'dibatalkan'
                     AND cancelled_by = 'customer'
                     AND fee_cancel   > 0
                    THEN fee_cancel ELSE 0 END), 0)                                         AS fee_cancel,

                COALESCE(SUM(CASE WHEN status = 'selesai' THEN total ELSE 0 END), 0)
                + COALESCE(SUM(CASE
                    WHEN status       = 'dibatalkan'
                     AND cancelled_by = 'customer'
                     AND fee_cancel   > 0
                    THEN fee_cancel ELSE 0 END), 0)                                         AS total_pendapatan

            FROM orders
            WHERE YEAR(created_at) = ?
            GROUP BY MONTH(created_at)
            ORDER BY bulan ASC
        ", [$tahun])->getResultArray();

        // ── Statistik ringkasan ───────────────────────────────────────────────
        $stats = $db->query("
            SELECT
                COUNT(*)                                                                    AS total_order,
                SUM(status = 'selesai')                                                     AS total_selesai,
                SUM(status = 'dikirim')                                                     AS total_dikirim,
                SUM(status = 'diproses')                                                    AS total_diproses,
                SUM(status = 'dibayar')                                                     AS total_dibayar,
                SUM(status = 'pending')                                                     AS total_pending,
                SUM(status = 'dibatalkan')                                                  AS total_batal,

                COALESCE(SUM(CASE WHEN status = 'selesai' THEN total ELSE 0 END), 0)       AS total_revenue,

                COALESCE(SUM(CASE
                    WHEN status       = 'dibatalkan'
                     AND cancelled_by = 'customer'
                     AND fee_cancel   > 0
                    THEN fee_cancel ELSE 0 END), 0)                                         AS total_fee_cancel,

                COALESCE(SUM(CASE WHEN status = 'selesai' THEN total ELSE 0 END), 0)
                + COALESCE(SUM(CASE
                    WHEN status       = 'dibatalkan'
                     AND cancelled_by = 'customer'
                     AND fee_cancel   > 0
                    THEN fee_cancel ELSE 0 END), 0)                                         AS total_pendapatan,

                -- Nilai order batal (total asli sebelum cancel)
                COALESCE(SUM(CASE WHEN status = 'dibatalkan' THEN total ELSE 0 END), 0)    AS nilai_order_batal,

                -- Revenue per status aktif
                COALESCE(SUM(CASE WHEN status = 'dikirim'  THEN total ELSE 0 END), 0)      AS rev_dikirim,
                COALESCE(SUM(CASE WHEN status = 'diproses' THEN total ELSE 0 END), 0)      AS rev_diproses,
                COALESCE(SUM(CASE WHEN status = 'dibayar'  THEN total ELSE 0 END), 0)      AS rev_dibayar,
                COALESCE(SUM(CASE WHEN status = 'pending'  THEN total ELSE 0 END), 0)      AS rev_pending

            FROM orders
            WHERE YEAR(created_at) = ?
        ", [$tahun])->getRowArray();

        // ── Top produk terlaris tahunan ───────────────────────────────────────
        $topProdukTahunan = $db->query("
            SELECT
                oi.product_id,
                oi.nama_produk,
                SUM(oi.qty)                                                                 AS total_terjual,
                SUM(CASE WHEN o.status = 'selesai'    THEN oi.qty ELSE 0 END)              AS qty_selesai,
                SUM(CASE WHEN o.status = 'dibatalkan' THEN oi.qty ELSE 0 END)              AS qty_batal,
                SUM(CASE WHEN o.status = 'selesai'    THEN oi.subtotal ELSE 0 END)        AS revenue_selesai,
                COALESCE(SUM(CASE
                    WHEN o.status       = 'dibatalkan'
                     AND o.cancelled_by = 'customer'
                     AND o.fee_cancel   > 0
                    THEN (oi.qty / (
                        SELECT SUM(oi2.qty) FROM order_items oi2 WHERE oi2.order_id = o.id
                    )) * o.fee_cancel ELSE 0 END), 0)                                       AS fee_cancel
            FROM order_items oi
            JOIN orders o ON o.id = oi.order_id
            WHERE YEAR(o.created_at) = ?
            GROUP BY oi.product_id, oi.nama_produk
            ORDER BY total_terjual DESC
            LIMIT 10
        ", [$tahun])->getResultArray();

        // ── Bulan aktif (ada transaksi) ───────────────────────────────────────
        $bulanAktif = count(array_filter($laporan, fn ($r) => $r['total_order'] > 0));

        // ── Data grafik ───────────────────────────────────────────────────────
        $grafikLabel      = json_encode(array_map(fn ($r) => $namaBulan[$r['bulan']], $laporan));
        $grafikRevenue    = json_encode(array_column($laporan, 'revenue'));
        $grafikFee        = json_encode(array_column($laporan, 'fee_cancel'));
        $grafikPendapatan = json_encode(array_column($laporan, 'total_pendapatan'));

        return view('admin/laporan_bulanan', [
            'tahun'            => $tahun,
            'namaBulan'        => $namaBulan,
            'laporan'          => $laporan,
            'topProdukTahunan' => $topProdukTahunan,
            'grafikLabel'      => $grafikLabel,
            'grafikRevenue'    => $grafikRevenue,
            'grafikFee'        => $grafikFee,
            'grafikPendapatan' => $grafikPendapatan,

            // Ringkasan total
            'totalOrder'       => (int)($stats['total_order']      ?? 0),
            'totalSelesai'     => (int)($stats['total_selesai']    ?? 0),
            'totalDikirim'     => (int)($stats['total_dikirim']    ?? 0),
            'totalDiproses'    => (int)($stats['total_diproses']   ?? 0),
            'totalDibayar'     => (int)($stats['total_dibayar']    ?? 0),
            'totalPending'     => (int)($stats['total_pending']    ?? 0),
            'totalBatal'       => (int)($stats['total_batal']      ?? 0),
            'totalRevenue'     => (float)($stats['total_revenue']    ?? 0),
            'totalFeeCancel'   => (float)($stats['total_fee_cancel'] ?? 0),
            'totalPendapatan'  => (float)($stats['total_pendapatan'] ?? 0),

            // Nilai order batal (total asli, bukan fee)
            'nilaiOrderBatal'  => (float)($stats['nilai_order_batal'] ?? 0),

            // Revenue per status aktif
            'revDikirim'       => (float)($stats['rev_dikirim']  ?? 0),
            'revDiproses'      => (float)($stats['rev_diproses'] ?? 0),
            'revDibayar'       => (float)($stats['rev_dibayar']  ?? 0),
            'revPending'       => (float)($stats['rev_pending']  ?? 0),

            // Jumlah bulan ada transaksi
            'bulanAktif'       => $bulanAktif,
        ]);
    }

    // =========================================================================
    //  EXPORT PDF — HARIAN
    // =========================================================================
    public function exportPdf()
    {
        $bulan   = (int)($this->request->getGet('bulan')  ?? date('n'));
        $tahun   = (int)($this->request->getGet('tahun')  ?? date('Y'));
        $tanggal = $this->request->getGet('tanggal')      ?? date('Y-m-d');

        $db           = \Config\Database::connect();
        $namaBulanArr = $this->getNamaBulan();

        $laporan = $db->query("
            SELECT
                DATE(created_at)                                                            AS tanggal,
                COUNT(*)                                                                    AS total_order,
                SUM(status = 'selesai')                                                     AS order_selesai,
                SUM(status = 'dikirim')                                                     AS order_dikirim,
                SUM(status = 'diproses')                                                    AS order_diproses,
                SUM(status = 'dibayar')                                                     AS order_dibayar,
                SUM(status = 'pending')                                                     AS order_pending,
                SUM(status = 'dibatalkan')                                                  AS order_batal,
                COALESCE(SUM(CASE WHEN status = 'selesai' THEN total ELSE 0 END), 0)       AS revenue,
                COALESCE(SUM(CASE
                    WHEN status       = 'dibatalkan'
                     AND cancelled_by = 'customer'
                     AND fee_cancel   > 0
                    THEN fee_cancel ELSE 0 END), 0)                                         AS fee_cancel,
                COALESCE(SUM(CASE WHEN status = 'selesai' THEN total ELSE 0 END), 0)
                + COALESCE(SUM(CASE
                    WHEN status       = 'dibatalkan'
                     AND cancelled_by = 'customer'
                     AND fee_cancel   > 0
                    THEN fee_cancel ELSE 0 END), 0)                                         AS total_pendapatan
            FROM orders
            WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?
            GROUP BY DATE(created_at)
            ORDER BY tanggal ASC
        ", [$bulan, $tahun])->getResultArray();

        $produkTerjual = $db->query("
            SELECT
                oi.product_id,
                oi.nama_produk,
                SUM(oi.qty)                                                                 AS total_qty,
                SUM(CASE WHEN o.status = 'selesai'    THEN oi.qty ELSE 0 END)              AS qty_selesai,
                SUM(CASE WHEN o.status = 'dikirim'    THEN oi.qty ELSE 0 END)              AS qty_dikirim,
                SUM(CASE WHEN o.status = 'diproses'   THEN oi.qty ELSE 0 END)              AS qty_diproses,
                SUM(CASE WHEN o.status = 'dibayar'    THEN oi.qty ELSE 0 END)              AS qty_dibayar,
                SUM(CASE WHEN o.status = 'pending'    THEN oi.qty ELSE 0 END)              AS qty_pending,
                SUM(CASE WHEN o.status = 'dibatalkan' THEN oi.qty ELSE 0 END)              AS qty_batal,
                SUM(oi.subtotal)                                                            AS total_subtotal,
                SUM(CASE WHEN o.status = 'selesai'    THEN oi.subtotal ELSE 0 END)        AS revenue_selesai,
                COALESCE(SUM(CASE
                    WHEN o.status       = 'dibatalkan'
                     AND o.cancelled_by = 'customer'
                     AND o.fee_cancel   > 0
                    THEN (oi.qty / (
                        SELECT SUM(oi2.qty) FROM order_items oi2 WHERE oi2.order_id = o.id
                    )) * o.fee_cancel ELSE 0 END), 0)                                       AS fee_cancel_produk
            FROM order_items oi
            JOIN orders o ON o.id = oi.order_id
            WHERE DATE(o.created_at) = ?
            GROUP BY oi.product_id, oi.nama_produk
            ORDER BY total_qty DESC
        ", [$tanggal])->getResultArray();

        // Hitung total dari hasil query
        $totalOrder      = (int)array_sum(array_column($laporan, 'total_order'));
        $totalSelesai    = (int)array_sum(array_column($laporan, 'order_selesai'));
        $totalDikirim    = (int)array_sum(array_column($laporan, 'order_dikirim'));
        $totalDiproses   = (int)array_sum(array_column($laporan, 'order_diproses'));
        $totalDibayar    = (int)array_sum(array_column($laporan, 'order_dibayar'));
        $totalPending    = (int)array_sum(array_column($laporan, 'order_pending'));
        $totalBatal      = (int)array_sum(array_column($laporan, 'order_batal'));
        $totalRevenue    = (float)array_sum(array_column($laporan, 'revenue'));
        $totalFeeCancel  = (float)array_sum(array_column($laporan, 'fee_cancel'));
        $totalPendapatan = (float)array_sum(array_column($laporan, 'total_pendapatan'));

        $jumlahHariAktif = count(array_filter($laporan, fn ($r) => $r['total_order'] > 0));

        return view('admin/export_pdf_harian', [
            'bulan'           => $bulan,
            'tahun'           => $tahun,
            'tanggal'         => $tanggal,
            'laporan'         => $laporan,
            'produkTerjual'   => $produkTerjual,
            'namaBulanArr'    => $namaBulanArr,
            'totalOrder'      => $totalOrder,
            'totalSelesai'    => $totalSelesai,
            'totalDikirim'    => $totalDikirim,
            'totalDiproses'   => $totalDiproses,
            'totalDibayar'    => $totalDibayar,
            'totalPending'    => $totalPending,
            'totalBatal'      => $totalBatal,
            'totalRevenue'    => $totalRevenue,
            'totalFeeCancel'  => $totalFeeCancel,
            'totalPendapatan' => $totalPendapatan,
            'jumlahHariAktif' => $jumlahHariAktif,
        ]);
    }

    // =========================================================================
    //  EXPORT PDF — BULANAN
    // =========================================================================
    public function exportPdfBulanan()
    {
        $tahun     = (int)($this->request->getGet('tahun') ?? date('Y'));
        $db        = \Config\Database::connect();
        $namaBulan = $this->getNamaBulan();

        $laporan = $db->query("
            SELECT
                MONTH(created_at)                                                           AS bulan,
                COUNT(*)                                                                    AS total_order,
                SUM(status = 'selesai')                                                     AS order_selesai,
                SUM(status = 'dikirim')                                                     AS order_dikirim,
                SUM(status = 'diproses')                                                    AS order_diproses,
                SUM(status = 'dibayar')                                                     AS order_dibayar,
                SUM(status = 'pending')                                                     AS order_pending,
                SUM(status = 'dibatalkan')                                                  AS order_batal,
                COALESCE(SUM(CASE WHEN status = 'selesai' THEN total ELSE 0 END), 0)       AS revenue,
                COALESCE(SUM(CASE
                    WHEN status       = 'dibatalkan'
                     AND cancelled_by = 'customer'
                     AND fee_cancel   > 0
                    THEN fee_cancel ELSE 0 END), 0)                                         AS fee_cancel,
                COALESCE(SUM(CASE WHEN status = 'selesai' THEN total ELSE 0 END), 0)
                + COALESCE(SUM(CASE
                    WHEN status       = 'dibatalkan'
                     AND cancelled_by = 'customer'
                     AND fee_cancel   > 0
                    THEN fee_cancel ELSE 0 END), 0)                                         AS total_pendapatan
            FROM orders
            WHERE YEAR(created_at) = ?
            GROUP BY MONTH(created_at)
            ORDER BY bulan ASC
        ", [$tahun])->getResultArray();

        // Top produk tahunan untuk export PDF
        $topProdukTahunan = $db->query("
            SELECT
                oi.product_id,
                oi.nama_produk,
                SUM(oi.qty)                                                                 AS total_terjual,
                SUM(CASE WHEN o.status = 'selesai'    THEN oi.qty ELSE 0 END)              AS qty_selesai,
                SUM(CASE WHEN o.status = 'dibatalkan' THEN oi.qty ELSE 0 END)              AS qty_batal,
                SUM(CASE WHEN o.status = 'selesai'    THEN oi.subtotal ELSE 0 END)        AS revenue_selesai,
                COALESCE(SUM(CASE
                    WHEN o.status       = 'dibatalkan'
                     AND o.cancelled_by = 'customer'
                     AND o.fee_cancel   > 0
                    THEN (oi.qty / (
                        SELECT SUM(oi2.qty) FROM order_items oi2 WHERE oi2.order_id = o.id
                    )) * o.fee_cancel ELSE 0 END), 0)                                       AS fee_cancel
            FROM order_items oi
            JOIN orders o ON o.id = oi.order_id
            WHERE YEAR(o.created_at) = ?
            GROUP BY oi.product_id, oi.nama_produk
            ORDER BY total_terjual DESC
            LIMIT 10
        ", [$tahun])->getResultArray();

        $totalOrder      = (int)array_sum(array_column($laporan, 'total_order'));
        $totalSelesai    = (int)array_sum(array_column($laporan, 'order_selesai'));
        $totalDikirim    = (int)array_sum(array_column($laporan, 'order_dikirim'));
        $totalDiproses   = (int)array_sum(array_column($laporan, 'order_diproses'));
        $totalDibayar    = (int)array_sum(array_column($laporan, 'order_dibayar'));
        $totalPending    = (int)array_sum(array_column($laporan, 'order_pending'));
        $totalBatal      = (int)array_sum(array_column($laporan, 'order_batal'));
        $totalRevenue    = (float)array_sum(array_column($laporan, 'revenue'));
        $totalFeeCancel  = (float)array_sum(array_column($laporan, 'fee_cancel'));
        $totalPendapatan = (float)array_sum(array_column($laporan, 'total_pendapatan'));
        $bulanAktif      = count(array_filter($laporan, fn ($r) => $r['total_order'] > 0));

        return view('admin/export_pdf_bulanan', [
            'tahun'            => $tahun,
            'namaBulan'        => $namaBulan,
            'laporan'          => $laporan,
            'topProdukTahunan' => $topProdukTahunan,
            'totalOrder'       => $totalOrder,
            'totalSelesai'     => $totalSelesai,
            'totalDikirim'     => $totalDikirim,
            'totalDiproses'    => $totalDiproses,
            'totalDibayar'     => $totalDibayar,
            'totalPending'     => $totalPending,
            'totalBatal'       => $totalBatal,
            'totalRevenue'     => $totalRevenue,
            'totalFeeCancel'   => $totalFeeCancel,
            'totalPendapatan'  => $totalPendapatan,
            'bulanAktif'       => $bulanAktif,
        ]);
    }

    // =========================================================================
    //  HELPER — nama bulan
    // =========================================================================
    private function getNamaBulan(): array
    {
        return [
            1  => 'Januari',   2  => 'Februari', 3  => 'Maret',
            4  => 'April',     5  => 'Mei',       6  => 'Juni',
            7  => 'Juli',      8  => 'Agustus',   9  => 'September',
            10 => 'Oktober',   11 => 'November',  12 => 'Desember',
        ];
    }
}
