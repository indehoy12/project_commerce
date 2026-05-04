<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table      = 'carts';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'customer_id',
        'product_id',
        'sku_id',
        'qty',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // ─────────────────────────────────────────────
    //  Ambil semua item cart milik customer
    //  JOIN ke products, dan juga ke product_skus
    // ─────────────────────────────────────────────
    public function getItems(int $customerId): array
    {
        return $this->db->table('carts c')
            ->select('c.id, c.customer_id, c.product_id, c.sku_id, c.qty,
                      p.nama_produk, p.gambar, p.satuan, p.has_variant,
                      p.harga as harga_produk,
                      s.harga as harga_sku, s.stok as stok_sku,
                      s.variant_combination, s.gambar as gambar_sku')
            ->join('products p', 'p.id = c.product_id', 'left')
            ->join('product_skus s', 's.id = c.sku_id', 'left')
            ->where('c.customer_id', $customerId)
            ->orderBy('c.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    // ─────────────────────────────────────────────
    //  Tambah item atau update qty jika sudah ada
    //  Atomic: INSERT ... ON DUPLICATE KEY UPDATE
    //  Aman dari race condition & duplicate entry
    //
    //  Syarat: unique_cart harus pakai kolom
    //  (customer_id, product_id, sku_id_key) di mana
    //  sku_id_key adalah generated column:
    //    COALESCE(sku_id, 0)
    //  Lihat catatan migrasi di bawah file ini.
    // ─────────────────────────────────────────────
    public function addItem(int $customerId, int $productId, ?int $skuId, int $qty): bool
    {
        $sql = "
            INSERT INTO {$this->table}
                (customer_id, product_id, sku_id, qty, created_at, updated_at)
            VALUES
                (?, ?, ?, ?, NOW(), NOW())
            ON DUPLICATE KEY UPDATE
                qty        = qty + VALUES(qty),
                updated_at = NOW()
        ";

        return $this->db->query($sql, [
            $customerId,
            $productId,
            $skuId,   // null → tersimpan sebagai NULL di DB
            $qty,
        ]);
    }

    // ─────────────────────────────────────────────
    //  Tambah qty +1 berdasarkan cart id
    // ─────────────────────────────────────────────
    public function increaseQty(int $cartId, int $customerId): bool
    {
        $item = $this->where('id', $cartId)
                     ->where('customer_id', $customerId)
                     ->first();

        if (!$item) {
            return false;
        }

        return $this->update($cartId, ['qty' => $item['qty'] + 1]);
    }

    // ─────────────────────────────────────────────
    //  Kurangi qty -1 berdasarkan cart id
    //  Return 'removed' jika qty jadi 0
    // ─────────────────────────────────────────────
    public function decreaseQty(int $cartId, int $customerId): string
    {
        $item = $this->where('id', $cartId)
                     ->where('customer_id', $customerId)
                     ->first();

        if (!$item) {
            return 'not_found';
        }

        if ($item['qty'] <= 1) {
            $this->delete($cartId);
            return 'removed';
        }

        $this->update($cartId, ['qty' => $item['qty'] - 1]);
        return 'decreased';
    }

    // ─────────────────────────────────────────────
    //  Set qty langsung (untuk update form)
    // ─────────────────────────────────────────────
    public function setQty(int $cartId, int $customerId, int $qty): bool
    {
        $item = $this->where('id', $cartId)
                     ->where('customer_id', $customerId)
                     ->first();

        if (!$item) {
            return false;
        }

        return $this->update($cartId, ['qty' => $qty]);
    }

    // ─────────────────────────────────────────────
    //  Hapus satu item berdasarkan cart id
    // ─────────────────────────────────────────────
    public function removeItem(int $cartId, int $customerId): bool
    {
        return $this->where('id', $cartId)
                    ->where('customer_id', $customerId)
                    ->delete();
    }

    // ─────────────────────────────────────────────
    //  Kosongkan semua cart milik customer
    // ─────────────────────────────────────────────
    public function clearCart(int $customerId): bool
    {
        return $this->where('customer_id', $customerId)->delete();
    }

    // ─────────────────────────────────────────────
    //  Hitung total qty (untuk badge navbar)
    // ─────────────────────────────────────────────
    public function totalQty(int $customerId): int
    {
        $result = $this->db->table('carts')
            ->selectSum('qty', 'total_qty')
            ->where('customer_id', $customerId)
            ->get()
            ->getRow();

        return (int) ($result->total_qty ?? 0);
    }

    // ─────────────────────────────────────────────
    //  Cek satu item ada di cart (by cart id)
    // ─────────────────────────────────────────────
    public function findItem(int $cartId, int $customerId): ?array
    {
        return $this->where('id', $cartId)
                    ->where('customer_id', $customerId)
                    ->first();
    }

    // ─────────────────────────────────────────────
    //  Merge session cart → DB setelah login
    // ─────────────────────────────────────────────
    public function mergeFromSession(int $customerId, array $sessionCart): void
    {
        foreach ($sessionCart as $item) {
            if (empty($item['product_id']) || empty($item['qty'])) {
                continue;
            }

            $this->addItem(
                $customerId,
                (int) $item['product_id'],
                !empty($item['sku_id']) ? (int) $item['sku_id'] : null,
                (int) $item['qty']
            );
        }
    }
}
