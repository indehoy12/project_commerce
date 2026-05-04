<?php

namespace App\Models;

use CodeIgniter\Model;

class WishlistModel extends Model
{
    protected $table         = 'wishlists';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['customer_id', 'product_id'];
    protected $useTimestamps = false;

    /**
     * Ambil semua wishlist milik user beserta info produk
     */
    public function getByUser(int $userId): array
    {
        return $this->select('wishlists.*, products.nama_produk, products.harga, products.gambar, products.stok, products.satuan')
            ->join('products', 'products.id = wishlists.product_id')
            ->where('wishlists.customer_id', $userId)
            ->findAll();
    }

    /**
     * Cek apakah produk sudah ada di wishlist user
     */
    public function isWishlisted(int $userId, int $productId): array|null
    {
        return $this->where('customer_id', $userId)
            ->where('product_id', $productId)
            ->first();
    }
}
