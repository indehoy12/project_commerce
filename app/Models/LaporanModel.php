<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanModel extends Model
{
    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [];
    protected $useTimestamps = false;

    /**
     * Laporan harian per tanggal dalam bulan & tahun tertentu
     */
    public function laporanHarian(int|string $bulan, int|string $tahun): array
    {
        return $this->select(
            'DATE(created_at) as tanggal,
            COUNT(*) as total_order,
            SUM(CASE WHEN status = "selesai"    THEN 1 ELSE 0 END) as order_selesai,
            SUM(CASE WHEN status = "dikirim"    THEN 1 ELSE 0 END) as order_dikirim,
            SUM(CASE WHEN status = "diproses"   THEN 1 ELSE 0 END) as order_diproses,
            SUM(CASE WHEN status = "dibayar"    THEN 1 ELSE 0 END) as order_dibayar,
            SUM(CASE WHEN status = "pending"    THEN 1 ELSE 0 END) as order_pending,
            SUM(CASE WHEN status = "dibatalkan" THEN 1 ELSE 0 END) as order_batal,
            SUM(CASE WHEN status = "selesai"    THEN total ELSE 0 END) as revenue'
        )
        ->where('MONTH(created_at)', $bulan)
        ->where('YEAR(created_at)', $tahun)
        ->groupBy('DATE(created_at)')
        ->orderBy('tanggal', 'ASC')
        ->findAll();
    }

    /**
     * Produk terjual per tanggal tertentu (dipakai di laporan harian)
     */
    public function produkTerjualPerTanggal(string $tanggal): array
    {
        $db = \Config\Database::connect();
        return $db->query("
            SELECT
                DATE(o.created_at)                                             AS tanggal,
                oi.nama_produk,
                oi.product_id,
                SUM(oi.qty)                                                    AS total_qty,
                COUNT(DISTINCT o.id)                                           AS jumlah_order,
                SUM(CASE WHEN o.status = 'selesai'    THEN oi.qty ELSE 0 END) AS qty_selesai,
                SUM(CASE WHEN o.status = 'dikirim'    THEN oi.qty ELSE 0 END) AS qty_dikirim,
                SUM(CASE WHEN o.status = 'diproses'   THEN oi.qty ELSE 0 END) AS qty_diproses,
                SUM(CASE WHEN o.status = 'dibayar'    THEN oi.qty ELSE 0 END) AS qty_dibayar,
                SUM(CASE WHEN o.status = 'pending'    THEN oi.qty ELSE 0 END) AS qty_pending,
                SUM(CASE WHEN o.status = 'dibatalkan' THEN oi.qty ELSE 0 END) AS qty_batal,
                SUM(CASE WHEN o.status != 'dibatalkan' THEN oi.subtotal ELSE 0 END) AS total_subtotal,
                SUM(CASE WHEN o.status = 'selesai'    THEN oi.subtotal ELSE 0 END) AS revenue_selesai
            FROM order_items oi
            JOIN orders o ON o.id = oi.order_id
            WHERE DATE(o.created_at) = ?
            GROUP BY oi.product_id, oi.nama_produk
            ORDER BY total_qty DESC
        ", [$tanggal])->getResultArray();
    }

    /**
     * Produk terjual per bulan & tahun (untuk keperluan analisis tambahan)
     */
    public function produkTerjualBulanan(int|string $bulan, int|string $tahun): array
    {
        $db = \Config\Database::connect();
        return $db->query("
            SELECT
                oi.nama_produk,
                oi.product_id,
                SUM(oi.qty)          AS total_qty,
                SUM(oi.subtotal)     AS total_subtotal,
                COUNT(DISTINCT o.id) AS jumlah_order,
                SUM(CASE WHEN o.status = 'selesai' THEN oi.subtotal ELSE 0 END) AS revenue_selesai
            FROM order_items oi
            JOIN orders o ON o.id = oi.order_id
            WHERE MONTH(o.created_at) = ?
              AND YEAR(o.created_at)  = ?
            GROUP BY oi.product_id, oi.nama_produk
            ORDER BY total_qty DESC
        ", [$bulan, $tahun])->getResultArray();
    }

    /**
     * Laporan bulanan per bulan dalam tahun tertentu
     */
    public function laporanBulanan(int|string $tahun): array
    {
        return $this->select(
            'MONTH(created_at) as bulan,
            COUNT(*) as total_order,
            SUM(CASE WHEN status = "selesai"    THEN 1 ELSE 0 END) as order_selesai,
            SUM(CASE WHEN status = "dikirim"    THEN 1 ELSE 0 END) as order_dikirim,
            SUM(CASE WHEN status = "diproses"   THEN 1 ELSE 0 END) as order_diproses,
            SUM(CASE WHEN status = "dibayar"    THEN 1 ELSE 0 END) as order_dibayar,
            SUM(CASE WHEN status = "pending"    THEN 1 ELSE 0 END) as order_pending,
            SUM(CASE WHEN status = "dibatalkan" THEN 1 ELSE 0 END) as order_batal,
            SUM(CASE WHEN status = "selesai"    THEN total ELSE 0 END) as revenue'
        )
        ->where('YEAR(created_at)', $tahun)
        ->groupBy('MONTH(created_at)')
        ->orderBy('bulan', 'ASC')
        ->findAll();
    }

    /**
     * Ringkasan status order untuk bulan & tahun tertentu
     */
    public function ringkasanStatus(int|string $bulan, int|string $tahun): array
    {
        return $this->select('status, COUNT(*) as jumlah, SUM(total) as total_nominal')
            ->where('MONTH(created_at)', $bulan)
            ->where('YEAR(created_at)', $tahun)
            ->groupBy('status')
            ->findAll();
    }
}
