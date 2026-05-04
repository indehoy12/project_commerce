<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kategori_id', 'nama_produk', 'deskripsi',
        'harga', 'satuan', 'stok', 'has_variant', 'is_active',
        'gambar', 'min_price', 'max_price',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // ── Gambar helpers ───────────────────────────────────────────────────────

    public static function encodeGambar(array $files): string
    {
        return json_encode(array_values($files));
    }

    public static function decodeGambar($gambar): array
    {
        if (empty($gambar)) {
            return [];
        }
        $gambar = (string) $gambar;
        if ($gambar[0] !== '[') {
            return [$gambar];
        } // backward-compat
        $arr = json_decode($gambar, true);
        return is_array($arr) ? $arr : [];
    }

    public static function thumbnail($gambar): string
    {
        $list = self::decodeGambar($gambar);
        return !empty($list) ? '/uploads/products/' . $list[0] : '';
    }

    public static function deleteFiles(array $fileNames): void
    {
        foreach ($fileNames as $f) {
            if (!$f) {
                continue;
            }
            $path = FCPATH . 'uploads/products/' . $f;
            if (file_exists($path)) {
                unlink($path);
            }
        }
    }

    // ── Price range sync ─────────────────────────────────────────────────────

    public function syncPriceRange(int $productId): void
    {
        $db  = \Config\Database::connect();
        $row = $db->table('product_skus')
            ->selectMin('harga', 'mn')
            ->selectMax('harga', 'mx')
            ->where('product_id', $productId)
            ->where('is_active', 1)
            ->get()->getRowArray();

        $this->set([
            'min_price'  => $row['mn'] ?? 0,
            'max_price'  => $row['mx'] ?? 0,
        ])->where('id', $productId)->update();
    }

    // ── Stok total dari SKU ──────────────────────────────────────────────────

    public function getTotalStok(int $productId): int
    {
        $db  = \Config\Database::connect();
        $row = $db->table('product_skus')
            ->selectSum('stok', 'total')
            ->where('product_id', $productId)
            ->where('is_active', 1)
            ->get()->getRowArray();
        return (int)($row['total'] ?? 0);
    }

    // ── Query helpers ────────────────────────────────────────────────────────

    public function withCategory()
    {
        return $this->db->table('products p')
            ->select('p.*, c.nama_kategori')
            ->join('categories c', 'c.id = p.kategori_id', 'left')
            ->orderBy('p.created_at', 'DESC')
            ->get()->getResultArray();
    }

    public function findWithCategory(int $id)
    {
        return $this->db->table('products p')
            ->select('p.*, c.nama_kategori')
            ->join('categories c', 'c.id = p.kategori_id', 'left')
            ->where('p.id', $id)
            ->get()->getRowArray();
    }

    public function byKategori(string $slug)
    {
        return $this->db->table('products p')
            ->select('p.*, c.nama_kategori')
            ->join('categories c', 'c.id = p.kategori_id', 'left')
            ->where('c.slug', $slug)
            ->where('p.is_active', 1)
            ->get()->getResultArray();
    }

    public function search(string $keyword)
    {
        return $this->db->table('products p')
            ->select('p.*, c.nama_kategori')
            ->join('categories c', 'c.id = p.kategori_id', 'left')
            ->like('p.nama_produk', $keyword)
            ->orLike('p.deskripsi', $keyword)
            ->get()->getResultArray();
    }

    public function withTerjualAndRating($limit = null)
    {
        $builder = $this->db->table('products p')
            ->select('p.*,
                COALESCE(SUM(oi.qty), 0) as terjual,
                COALESCE(AVG(r.rating), 0) as rating,
                COUNT(DISTINCT r.id) as jumlah_ulasan')
            ->join('order_items oi', 'oi.product_id = p.id', 'left')
            ->join('ratings r', 'r.product_id = p.id', 'left')
            ->where('p.is_active', 1)
            ->groupBy('p.id');

        if ($limit) {
            $builder->limit($limit);
        }
        return $builder->get()->getResultArray();
    }
}
