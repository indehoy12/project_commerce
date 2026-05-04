<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table         = 'order_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['order_id', 'product_id', 'sku_id', 'varian_label', 'nama_produk', 'harga', 'qty', 'subtotal'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil semua item dalam satu order
     */
    public function getByOrder(int $orderId): array
    {
        return $this->where('order_id', $orderId)->findAll();
    }
}
