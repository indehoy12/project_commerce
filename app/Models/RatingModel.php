<?php

namespace App\Models;

use CodeIgniter\Model;

class RatingModel extends Model
{
    protected $table         = 'ratings';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'product_id',
        'customer_id',
        'order_id',
        'nama',
        'rating',
        'komentar',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function sudahReview(int $orderId, int $productId): bool
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return false;
        }

        return $this->where('product_id', $productId)
                    ->where('customer_id', $customerId)
                    ->first() !== null;
    }

    public function getRating(int $productId, int $customerId): ?array
    {
        return $this->where('product_id', $productId)
                    ->where('customer_id', $customerId)
                    ->first();
    }
}
