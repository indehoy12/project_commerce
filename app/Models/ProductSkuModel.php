<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductSkuModel extends Model
{
    protected $table         = 'product_skus';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'product_id', 'sku_code', 'variant_combination',
        'harga', 'stok', 'gambar', 'is_active',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getByProduct(int $productId): array
    {
        return $this->where('product_id', $productId)
                    ->orderBy('id', 'ASC')
                    ->findAll();
    }

    public static function generateCode(string $prefix, array $comboValues): string
    {
        $parts = array_map(function ($v) {
            return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $v));
        }, $comboValues);

        return $prefix . '-' . implode('-', $parts);
    }
}
