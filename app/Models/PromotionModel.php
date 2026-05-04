<?php

namespace App\Models;

use CodeIgniter\Model;

class PromotionModel extends Model
{
    protected $table            = 'promotions';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'nama_promo', 'discount_type', 'discount_value',
        'max_discount', 'min_purchase', 'start_date', 'end_date', 'is_active',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    /**
     * Ambil semua promo beserta targets-nya.
     * FIXED: gunakan query builder manual agar tidak error jika tabel promotion_targets kosong
     */
    public function withTargets(): array
    {
        $promotions = $this->orderBy('id', 'DESC')->findAll();

        if (empty($promotions)) {
            return [];
        }

        // Ambil semua targets sekaligus (lebih efisien)
        $promoIds = array_column($promotions, 'id');

        $targets = $this->db->table('promotion_targets')
            ->whereIn('promotion_id', $promoIds)
            ->get()
            ->getResultArray();

        // Group targets by promotion_id
        $targetsMap = [];
        foreach ($targets as $t) {
            $targetsMap[$t['promotion_id']][] = $t;
        }

        // Attach targets ke setiap promo
        foreach ($promotions as &$p) {
            $p['targets'] = $targetsMap[$p['id']] ?? [];
        }
        unset($p);

        return $promotions;
    }

    /**
     * Hitung diskon untuk produk tertentu.
     * FIXED: pastikan query mencari promo aktif dengan benar
     */
    public function getDiskonForProduct(int $productId, ?int $skuId = null, float $harga = 0): array
    {
        $default = [
            'harga_asal'    => $harga,
            'harga_diskon'  => $harga,
            'diskon_nominal' => 0,
            'persen'        => 0,
            'promo'         => null,
        ];

        if ($harga <= 0) {
            return $default;
        }

        $now = date('Y-m-d H:i:s');

        // Cari promo aktif yang berlaku sekarang
        // Priority: product-specific > category-specific > all
        $promo = $this->_findPromoForProduct($productId, $now);

        if (!$promo) {
            return $default;
        }

        // Hitung diskon
        $diskonNominal = 0;
        $persen        = 0;

        if ($promo['discount_type'] === 'percent') {
            $persen        = (float)$promo['discount_value'];
            $diskonNominal = $harga * $persen / 100;
            if (!empty($promo['max_discount']) && $diskonNominal > (float)$promo['max_discount']) {
                $diskonNominal = (float)$promo['max_discount'];
                $persen        = ($diskonNominal / $harga) * 100;
            }
        } else {
            $diskonNominal = (float)$promo['discount_value'];
            if ($diskonNominal >= $harga) {
                $diskonNominal = $harga - 1;
            }
            $persen = ($diskonNominal / $harga) * 100;
        }

        $hargaDiskon = max(0, $harga - $diskonNominal);

        // Cek min_purchase
        if (!empty($promo['min_purchase']) && $harga < (float)$promo['min_purchase']) {
            return $default;
        }

        return [
            'harga_asal'    => $harga,
            'harga_diskon'  => $hargaDiskon,
            'diskon_nominal' => $diskonNominal,
            'persen'        => round($persen, 2),
            'promo'         => $promo,
        ];
    }

    /**
     * Cari promo yang berlaku untuk produk tertentu
     * Priority: product > category > all
     */
    private function _findPromoForProduct(int $productId, string $now): ?array
    {
        // Ambil kategori produk
        $product = $this->db->table('products')
            ->select('kategori_id')
            ->where('id', $productId)
            ->get()->getRowArray();

        $kategoriId = $product['kategori_id'] ?? null;

        // Query dasar: promo aktif dan belum expire
        $baseQuery = $this->db->table('promotions p')
            ->select('p.*')
            ->join('promotion_targets pt', 'pt.promotion_id = p.id')
            ->where('p.is_active', 1)
            ->where('p.start_date <=', $now)
            ->where('p.end_date >=', $now);

        // 1. Cari promo spesifik untuk produk ini
        $promo = (clone $baseQuery)
            ->where('pt.target_type', 'product')
            ->where('pt.target_id', $productId)
            ->orderBy('p.discount_value', 'DESC')
            ->get()->getRowArray();

        if ($promo) {
            return $promo;
        }

        // 2. Cari promo untuk kategori produk ini
        if ($kategoriId) {
            $promo = (clone $baseQuery)
                ->where('pt.target_type', 'category')
                ->where('pt.target_id', $kategoriId)
                ->orderBy('p.discount_value', 'DESC')
                ->get()->getRowArray();

            if ($promo) {
                return $promo;
            }
        }

        // 3. Cari promo untuk semua produk
        $promo = $this->db->table('promotions p')
            ->select('p.*')
            ->join('promotion_targets pt', 'pt.promotion_id = p.id')
            ->where('p.is_active', 1)
            ->where('p.start_date <=', $now)
            ->where('p.end_date >=', $now)
            ->where('pt.target_type', 'all')
            ->orderBy('p.discount_value', 'DESC')
            ->get()->getRowArray();

        return $promo ?: null;
    }
}
