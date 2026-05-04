<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\ProductSkuModel;
use App\Models\VariantOptionModel;
use App\Models\PromotionModel;

class Api extends BaseController
{
    protected $productModel;
    protected $skuModel;
    protected $variantOptionModel;
    protected $promotionModel;

    public function __construct()
    {
        $this->productModel       = new ProductModel();
        $this->skuModel           = new ProductSkuModel();
        $this->variantOptionModel = new VariantOptionModel();
        $this->promotionModel     = new PromotionModel();
    }

    /**
     * POST /api/sku-info
     * Dipakai AJAX halaman detail produk — cek harga/stok SKU berdasarkan kombinasi variant.
     */
    public function skuInfo()
    {
        $productId = (int)$this->request->getPost('product_id');
        $combo     = json_decode($this->request->getPost('combination') ?? '{}', true);

        if (!is_array($combo) || !$productId) {
            return $this->response->setJSON(['found' => false]);
        }

        $skus = $this->skuModel
            ->where('product_id', $productId)
            ->where('is_active', 1)
            ->findAll();

        foreach ($skus as $sku) {
            $skuCombo = json_decode($sku['variant_combination'], true);
            if ($skuCombo == $combo) {
                $info = $this->promotionModel->getDiskonForProduct(
                    $productId,
                    (int)$sku['id'],
                    (float)$sku['harga']
                );

                $skuGambar = null;
                if (!empty($sku['gambar'])) {
                    $skuGambar = base_url('uploads/products/' . $sku['gambar']);
                }

                return $this->response->setJSON([
                    'found'         => true,
                    'sku_id'        => (int)$sku['id'],
                    'harga'         => (float)$info['harga_diskon'],
                    'harga_asli'    => (float)$info['harga_asal'],
                    'persen_diskon' => (float)($info['persen'] ?? 0),
                    'stok'          => (int)$sku['stok'],
                    'gambar'        => $skuGambar,
                    'promo_label'   => $info['promo']['nama_promo'] ?? null,
                ]);
            }
        }

        return $this->response->setJSON(['found' => false, 'stok' => 0]);
    }

    /**
     * GET /api/sku-list?product_id=X
     * Dipakai modal variant di shop/index — load opsi variant + SKU lengkap dengan diskon.
     *
     * Response:
     * {
     *   nama_produk: string,
     *   satuan: string|null,
     *   variantOptions: [ { option_name, values: [{value}] } ],
     *   skus: [ { id, sku_code, variant_combination, harga, harga_asli, persen_diskon, stok, gambar, is_active } ]
     * }
     */
    public function skuList($productIdFromUrl = null)
    {
        $productId = (int)($productIdFromUrl ?? $this->request->getGet('product_id'));

        if (!$productId) {
            return $this->response->setJSON(['error' => 'product_id required'], 400);
        }

        $product = $this->productModel->find($productId);
        if (!$product) {
            return $this->response->setJSON(['error' => 'Product not found'], 404);
        }

        // ============================
        // 🔥 FIX: NON VARIANT
        // ============================
        if (!(int)$product['has_variant']) {

            $sku = $this->skuModel
                ->where('product_id', $productId)
                ->first();

            // kalau SKU tidak ada → fallback ke tabel produk
            if (!$sku) {
                $harga = (float)$product['harga'];
                $stok  = (int)$product['stok'];
                $gambar = !empty($product['gambar'])
                    ? base_url('uploads/products/' . $product['gambar'])
                    : null;

                return $this->response->setJSON([
                    'nama_produk'    => $product['nama_produk'],
                    'satuan'         => $product['satuan'] ?? null,
                    'variantOptions' => [],
                    'skus' => [[
                        'id'                  => 0,
                        'sku_code'            => null,
                        'variant_combination' => [],
                        'harga'               => $harga,
                        'harga_asli'          => $harga,
                        'persen_diskon'       => 0,
                        'stok'                => $stok,
                        'gambar'              => $gambar,
                        'is_active'           => 1,
                    ]]
                ]);
            }

            // kalau SKU ada → pakai SKU
            $info = $this->promotionModel->getDiskonForProduct(
                $productId,
                (int)$sku['id'],
                (float)$sku['harga']
            );

            return $this->response->setJSON([
                'nama_produk'    => $product['nama_produk'],
                'satuan'         => $product['satuan'] ?? null,
                'variantOptions' => [],
                'skus' => [[
                    'id'                  => (int)$sku['id'],
                    'sku_code'            => $sku['sku_code'],
                    'variant_combination' => [],
                    'harga'               => (float)$info['harga_diskon'],
                    'harga_asli'          => (float)$info['harga_asal'],
                    'persen_diskon'       => (float)($info['persen'] ?? 0),
                    'stok'                => (int)$sku['stok'],
                    'gambar'              => !empty($sku['gambar'])
                        ? base_url('uploads/products/' . $sku['gambar'])
                        : (!empty($product['gambar']) ? base_url('uploads/products/' . $product['gambar']) : null),
                    'is_active'           => 1,
                ]]
            ]);
        }

        // ============================
        // ✅ VARIANT (NORMAL)
        // ============================

        $variantOptions = $this->variantOptionModel->withValues($productId);

        $rawSkus = $this->skuModel
            ->where('product_id', $productId)
            ->where('is_active', 1)
            ->findAll();

        $skus = [];

        foreach ($rawSkus as $sku) {
            $info = $this->promotionModel->getDiskonForProduct(
                $productId,
                (int)$sku['id'],
                (float)$sku['harga']
            );

            $skus[] = [
                'id'                  => (int)$sku['id'],
                'sku_code'            => $sku['sku_code'],
                'variant_combination' => json_decode($sku['variant_combination'], true) ?? [],
                'harga'               => (float)$info['harga_diskon'],
                'harga_asli'          => (float)$info['harga_asal'],
                'persen_diskon'       => (float)($info['persen'] ?? 0),
                'stok'                => (int)$sku['stok'],
                'gambar'              => !empty($sku['gambar'])
                    ? base_url('uploads/products/' . $sku['gambar'])
                    : null,
                'is_active'           => (int)$sku['is_active'],
            ];
        }

        return $this->response->setJSON([
            'nama_produk'    => $product['nama_produk'],
            'satuan'         => $product['satuan'] ?? null,
            'variantOptions' => $variantOptions,
            'skus'           => $skus,
        ]);
    }
}
