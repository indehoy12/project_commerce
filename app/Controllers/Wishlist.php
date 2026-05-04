<?php

namespace App\Controllers;

use App\Models\WishlistModel;

class Wishlist extends BaseController
{
    protected $wishlistModel;

    public function __construct()
    {
        $this->wishlistModel = new WishlistModel();
    }

    public function toggle()
    {
        $userId = session()->get('customer_id');
        if (!$userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Login dulu ya!',
                'csrf_token' => csrf_token(),
                'csrf_hash'  => csrf_hash(),
            ]);
        }

        $productId = $this->request->getPost('product_id');
        $existing  = $this->wishlistModel->isWishlisted($userId, $productId);

        if ($existing) {
            $this->wishlistModel->delete($existing['id']);
            $wishlisted = false;
        } else {
            $this->wishlistModel->insert(['customer_id' => $userId, 'product_id' => $productId]);
            $wishlisted = true;
        }

        // ✅ Kembalikan CSRF token baru agar request berikutnya tidak gagal
        return $this->response->setJSON([
            'success'    => true,
            'wishlisted' => $wishlisted,
            'csrf_token' => csrf_token(),  // ← token name
            'csrf_hash'  => csrf_hash(),   // ← token value baru
        ]);
    }

    // Halaman wishlist saya
    public function index()
    {
        $userId = session()->get('customer_id');
        if (!$userId) {
            return redirect()->to('/login');
        }

        $data = [
            'title'     => 'Wishlist Saya',
            'wishlists' => $this->wishlistModel->getByUser($userId),
        ];
        return view('shop/wishlist', $data);
    }

    // Ambil daftar product_id yang di-wishlist user (untuk inisialisasi ikon ❤️)
    public function myList()
    {
        $userId = session()->get('customer_id');
        if (!$userId) {
            return $this->response->setJSON([]);
        }

        $items = $this->wishlistModel->where('customer_id', $userId)->findAll();
        $ids   = array_column($items, 'product_id');
        return $this->response->setJSON($ids);
    }
}
