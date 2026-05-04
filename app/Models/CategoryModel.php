<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table         = 'categories';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama_kategori', 'slug', 'deskripsi'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Cari kategori berdasarkan slug
     */
    public function findBySlug(string $slug): array|null
    {
        return $this->where('slug', $slug)->first();
    }

    /**
     * Generate slug otomatis dari nama kategori
     */
    public static function generateSlug(string $nama): string
    {
        $slug = strtolower($nama);
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        return trim($slug, '-');
    }

    /**
     * Ambil semua kategori beserta jumlah produknya
     */
    public function withProductCount(): array
    {
        return $this->select('categories.*, COUNT(products.id) as jumlah_produk')
            ->join('products', 'products.kategori_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('nama_kategori', 'ASC')
            ->findAll();
    }
}
