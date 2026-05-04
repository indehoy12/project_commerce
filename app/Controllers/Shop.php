<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\CategoryModel;
use App\Models\RatingModel;
use App\Models\ProductSkuModel;
use App\Models\VariantOptionModel;
use App\Models\PromotionModel;
use App\Models\CartModel;

class Shop extends BaseController
{
    protected $productModel;
    protected $orderModel;
    protected $orderItemModel;
    protected $categoryModel;
    protected $ratingModel;
    protected $skuModel;
    protected $variantOptionModel;
    protected $promotionModel;
    protected $cartModel;

    public function __construct()
    {
        $this->productModel       = new ProductModel();
        $this->orderModel         = new OrderModel();
        $this->orderItemModel     = new OrderItemModel();
        $this->categoryModel      = new CategoryModel();
        $this->ratingModel        = new RatingModel();
        $this->skuModel           = new ProductSkuModel();
        $this->variantOptionModel = new VariantOptionModel();
        $this->promotionModel     = new PromotionModel();
        $this->cartModel          = new CartModel();
    }

    public function profil()
    {
        $customerId = session()->get('customer_id');
        $db         = \Config\Database::connect();
        $customer   = $db->table('customers')
                         ->where('id', $customerId)
                         ->get()->getRow();

        // Sync foto terbaru ke session
        session()->set('user_foto', $customer->foto_profil ?? null);

        return view('shop/profil', [
            'title'    => 'Profil Saya — K-ZOR Interior',
            'customer' => $customer,
        ]);
    }

    public function updateProfil()
    {
        $customerId = session()->get('customer_id');
        $db         = \Config\Database::connect();

        $nama    = $this->request->getPost('nama');
        $email   = $this->request->getPost('email');
        $no_hp   = $this->request->getPost('no_hp');
        $alamat  = $this->request->getPost('alamat');
        $kota    = $this->request->getPost('kota');
        $kodepos = $this->request->getPost('kodepos');
        $lat     = $this->request->getPost('lat');
        $lng     = $this->request->getPost('lng');

        // Cek email duplikat (selain diri sendiri)
        $cek = $db->table('customers')
                  ->where('email', $email)
                  ->where('id !=', $customerId)
                  ->countAllResults();

        if ($cek > 0) {
            return redirect()->back()
                             ->with('error', 'Email sudah digunakan akun lain.');
        }

        // Siapkan data update
        $updateData = [
            'nama'    => $nama,
            'email'   => $email,
            'no_hp'   => $no_hp,
            'alamat'  => $alamat,
            'kota'    => $kota ?: null,
            'kodepos' => $kodepos ?: null,
        ];

        // Simpan koordinat hanya jika dikirim & valid
        if ($lat !== '' && $lng !== '' && $lat !== null && $lng !== null) {
            $updateData['lat'] = (float)$lat;
            $updateData['lng'] = (float)$lng;
        } elseif ($lat === '' && $lng === '') {
            // User me-reset pin → kosongkan koordinat
            $updateData['lat'] = null;
            $updateData['lng'] = null;
        }

        $db->table('customers')
           ->where('id', $customerId)
           ->update($updateData);

        // Update session supaya navbar langsung pakai data baru
        session()->set('user_nama', $nama);
        session()->set('user_email', $email);

        return redirect()->to('/shop/profil')
                         ->with('success', 'Profil berhasil diperbarui.');
    }

    // ────────────────────────────────────────────────────────
    //  GANTI PASSWORD
    // ────────────────────────────────────────────────────────
    public function gantiPassword()
    {
        $customerId   = session()->get('customer_id');
        $db           = \Config\Database::connect();
        $customer     = $db->table('customers')
                           ->where('id', $customerId)
                           ->get()->getRow();

        $passwordLama = $this->request->getPost('password_lama');
        $passwordBaru = $this->request->getPost('password_baru');
        $konfirmasi   = $this->request->getPost('konfirmasi_password');

        if (!password_verify($passwordLama, $customer->password)) {
            return redirect()->back()
                             ->with('error', 'Password lama tidak sesuai.');
        }

        if (strlen($passwordBaru) < 6) {
            return redirect()->back()
                             ->with('error', 'Password baru minimal 6 karakter.');
        }

        if ($passwordBaru !== $konfirmasi) {
            return redirect()->back()
                             ->with('error', 'Konfirmasi password tidak cocok.');
        }

        $db->table('customers')
           ->where('id', $customerId)
           ->update([
               'password' => password_hash($passwordBaru, PASSWORD_DEFAULT),
           ]);

        return redirect()->to('/shop/profil')
                         ->with('success', 'Password berhasil diubah. Silakan login ulang jika diperlukan.');
    }

    // ────────────────────────────────────────────────────────
    //  UPLOAD FOTO PROFIL
    // ────────────────────────────────────────────────────────
    public function uploadFotoProfil()
    {
        $customerId = session()->get('customer_id');
        $file       = $this->request->getFile('foto_profil');

        if (!$file || !$file->isValid()) {
            return redirect()->back()
                             ->with('error', 'File tidak valid atau tidak ada yang dipilih.');
        }

        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file->getMimeType(), $allowed)) {
            return redirect()->back()
                             ->with('error', 'Format file harus JPG, PNG, atau WEBP.');
        }

        if ($file->getSize() > 2 * 1024 * 1024) {
            return redirect()->back()
                             ->with('error', 'Ukuran file maksimal 2MB.');
        }

        $db       = \Config\Database::connect();
        $customer = $db->table('customers')
                       ->where('id', $customerId)
                       ->get()->getRow();

        // Hapus foto lama jika ada
        if (!empty($customer->foto_profil)) {
            $oldPath = FCPATH . 'uploads/profil/' . $customer->foto_profil;
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        // Simpan foto baru
        $newName = 'profil_' . $customerId . '_' . time() . '.' . $file->getExtension();
        $file->move(FCPATH . 'uploads/profil/', $newName);

        $db->table('customers')
           ->where('id', $customerId)
           ->update(['foto_profil' => $newName]);

        // Sync ke session supaya navbar langsung update
        session()->set('user_foto', $newName);

        return redirect()->to('/shop/profil')
                         ->with('success', 'Foto profil berhasil diperbarui.');
    }

    // =========================================================================
    //  HELPER: Normalisasi nomor HP → format 628xxx
    // =========================================================================
    private function normalizePhone(string $hp): string
    {
        $hp = preg_replace('/\D/', '', $hp);
        $hp = ltrim($hp, '0');

        if (!str_starts_with($hp, '62')) {
            $hp = '62' . $hp;
        }

        return $hp;
    }

    // =========================================================================
    //  HELPER: Terapkan diskon ke produk
    // =========================================================================
    private function applyDiskon(array &$product, ?int $skuId = null): void
    {
        $harga = (float)($product['harga'] ?? 0);
        $info  = $this->promotionModel->getDiskonForProduct((int)$product['id'], $skuId, $harga);

        $product['harga_asli']      = $info['harga_asal'];
        $product['harga']           = $info['harga_diskon'];
        $product['hemat']           = $info['diskon_nominal'] ?? 0;
        $product['discount_active'] = $info['promo'] !== null;
        $product['promo']           = $info['promo'];
        $product['persen_diskon']   = $info['persen'] ?? 0;
    }

    private function enrichProduct(array &$product): void
    {
        if ((int)($product['has_variant'] ?? 0) === 1) {
            $product['stok']  = $this->productModel->getTotalStok((int)$product['id']);
            $product['harga'] = (float)($product['min_price'] ?? 0);
            $this->applyDiskon($product);
        } else {
            $sku = $this->skuModel->where('product_id', $product['id'])->where('is_active', 1)->first();
            if (!$sku) {
                $sku = $this->skuModel->where('product_id', $product['id'])->first();
            }
            if ($sku) {
                $product['stok']  = (int)$sku['stok'];
                $product['harga'] = (float)$sku['harga'];
                $this->applyDiskon($product, (int)$sku['id']);
            } else {
                $product['stok']            = 0;
                $product['harga']           = (float)($product['min_price'] ?? 0);
                $product['discount_active'] = false;
                $product['harga_asli']      = $product['harga'];
                $product['hemat']           = 0;
                $product['persen_diskon']   = 0;
                $product['promo']           = null;
            }
        }
    }

    private function buildProductQuery()
    {
        return $this->productModel->db->table('products p')
            ->select('p.*, c.nama_kategori,
                COALESCE(SUM(oi.qty),0) as terjual,
                COALESCE(AVG(r.rating),0) as rating,
                COUNT(DISTINCT r.id) as jumlah_ulasan')
            ->join('categories c', 'c.id = p.kategori_id', 'left')
            ->join('order_items oi', 'oi.product_id = p.id', 'left')
->join('orders o', 'o.id = oi.order_id AND o.status = \'selesai\'', 'left')
            ->join('ratings r', 'r.product_id = p.id', 'left')
            ->where('p.is_active', 1)
            ->groupBy('p.id');
    }

    // =========================================================================
    //  INDEX
    // =========================================================================
    public function index()
    {
        $keyword = $this->request->getGet('q');

        if ($keyword) {
            $products = $this->productModel->search($keyword);
        } else {
            $products = $this->buildProductQuery()
                ->orderBy('p.created_at', 'DESC')
                ->limit(8)
                ->get()->getResultArray();
        }

        foreach ($products as &$p) {
            $this->enrichProduct($p);
        }
        unset($p);

        return view('shop/index', [
            'title'      => 'K-ZOR Interior',
            'products'   => $products,
            'keyword'    => $keyword,
            'categories' => $this->categoryModel->withProductCount(),
        ]);
    }

    // =========================================================================
    //  FILTER AJAX
    // =========================================================================
    public function filterAjax()
    {
        $slug  = trim((string)$this->request->getGet('kategori'));
        $limit = (int)($this->request->getGet('limit') ?? 0);

        $builder = $this->productModel->db->table('products p')
            ->select('p.*, c.nama_kategori,
            COALESCE(SUM(oi.qty),0) as terjual,
            COALESCE(AVG(r.rating),0) as rating,
            COUNT(DISTINCT r.id) as jumlah_ulasan')
            ->join('categories c', 'c.id = p.kategori_id', 'left')
            ->join('order_items oi', 'oi.product_id = p.id', 'left')
->join('orders o', 'o.id = oi.order_id AND o.status = \'selesai\'', 'left')
            ->join('ratings r', 'r.product_id = p.id', 'left')
            ->where('p.is_active', 1)
            ->groupBy('p.id')
            ->orderBy('p.created_at', 'DESC');

        if (!empty($slug) && $slug !== 'semua') {
            $builder->where('c.slug', $slug);
        }

        if ($limit > 0) {
            $builder->limit($limit);
        }

        $products = $builder->get()->getResultArray();

        foreach ($products as &$p) {
            $this->enrichProduct($p);
        }
        unset($p);

        $html = view('shop/partials/product_cards', ['products' => $products]);

        return $this->response->setJSON([
            'html'  => $html,
            'count' => count($products),
        ]);
    }

    // =========================================================================
    //  DETAIL
    // =========================================================================
    public function detail($id)
    {
        $product = $this->productModel->db->table('products p')
            ->select('p.*, c.nama_kategori, c.slug as slug_kategori,
                COALESCE(AVG(r.rating),0) as rating,
                COUNT(DISTINCT r.id) as jumlah_ulasan,
                COALESCE(SUM(oi.qty),0) as terjual')
            ->join('categories c', 'c.id = p.kategori_id', 'left')
            ->join('ratings r', 'r.product_id = p.id', 'left')
           ->join('order_items oi', 'oi.product_id = p.id', 'left')
->join('orders o', 'o.id = oi.order_id AND o.status = \'selesai\'', 'left')
            ->where('p.id', $id)->where('p.is_active', 1)
            ->groupBy('p.id')
            ->get()->getRowArray();

        if (!$product) {
            return redirect()->to('/shop')->with('error', 'Produk tidak ditemukan.');
        }

        $variantOptions = [];
        $skus           = [];
        if ((int)$product['has_variant']) {
            $variantOptions = $this->variantOptionModel->withValues((int)$id);
            $skus           = $this->skuModel->getByProduct((int)$id);
        }

        $this->enrichProduct($product);

        $rekomendasi = $this->buildProductQuery()
            ->where('p.id !=', $id)->orderBy('RAND()')->limit(4)
            ->get()->getResultArray();
        foreach ($rekomendasi as &$r) {
            $this->enrichProduct($r);
        }
        unset($r);

        return view('shop/detail', [
            'title'          => $product['nama_produk'] . ' – K-ZOR',
            'product'        => $product,
            'variantOptions' => $variantOptions,
            'skus'           => $skus,
            'rekomendasi'    => $rekomendasi,
        ]);
    }

    // =========================================================================
    //  GET PRODUCT (JSON)
    // =========================================================================
    public function getProduct($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return $this->response->setJSON(['error' => 'Not found'], 404);
        }
        $this->enrichProduct($product);
        return $this->response->setJSON($product);
    }

    // =========================================================================
    //  KATEGORI
    // =========================================================================
    public function kategori($slug)
    {
        $products = $this->buildProductQuery()->where('c.slug', $slug)
            ->get()->getResultArray();
        foreach ($products as &$p) {
            $this->enrichProduct($p);
        }
        unset($p);

        return view('shop/index', [
            'title'          => 'K-ZOR – Kategori',
            'products'       => $products,
            'categories'     => $this->categoryModel->withProductCount(),
            'aktif_kategori' => $slug,
        ]);
    }

    // =========================================================================
    //  SKU INFO AJAX
    // =========================================================================
    public function skuInfo()
    {
        $productId = (int)$this->request->getPost('product_id');
        $combo     = json_decode($this->request->getPost('combination') ?? '{}', true);
        if (!is_array($combo)) {
            return $this->response->setJSON(['found' => false]);
        }

        $skus = $this->skuModel->where('product_id', $productId)->where('is_active', 1)->findAll();
        foreach ($skus as $sku) {
            if (json_decode($sku['variant_combination'], true) == $combo) {
                $info      = $this->promotionModel->getDiskonForProduct($productId, (int)$sku['id'], (float)$sku['harga']);
                $skuGambar = !empty($sku['gambar']) ? base_url('uploads/products/' . $sku['gambar']) : null;

                return $this->response->setJSON([
                    'found'         => true,
                    'sku_id'        => $sku['id'],
                    'harga'         => $info['harga_diskon'],
                    'harga_asli'    => $info['harga_asal'],
                    'persen_diskon' => $info['persen'],
                    'stok'          => $sku['stok'],
                    'gambar'        => $skuGambar,
                    'promo_label'   => $info['promo']['nama_promo'] ?? null,
                ]);
            }
        }
        return $this->response->setJSON(['found' => false, 'stok' => 0]);
    }

    // =========================================================================
    //  CART - ADD
    // =========================================================================
    public function addToCart($productId)
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return redirect()->to('/login');
        }

        $skuId   = $this->request->getPost('sku_id') ? (int)$this->request->getPost('sku_id') : null;
        $qty     = max(1, (int)($this->request->getPost('quantity') ?? 1));
        $product = $this->productModel->find($productId);

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }
        if ((int)$product['has_variant'] && !$skuId) {
            return redirect()->back()->with('error', 'Pilih variant produk terlebih dahulu.');
        }

        // Cek stok saja, tidak dikurangi di sini
        $sku = $skuId ? $this->skuModel->find($skuId) : $this->skuModel->where('product_id', $productId)->first();
        if (!$sku || (int)$sku['stok'] < $qty) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi.');
        }

        $this->cartModel->addItem($customerId, (int)$productId, $skuId, $qty);
        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    // =========================================================================
    //  CART - VIEW
    // =========================================================================
    public function cart()
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return redirect()->to('/login');
        }

        session()->remove('beli_langsung');

        $rawItems = $this->cartModel->getItems($customerId);
        $cart     = [];

        foreach ($rawItems as $item) {
            $skuId = !empty($item['sku_id']) ? (int)$item['sku_id'] : null;

            if ($skuId) {
                $harga  = (float)($item['harga_sku'] ?? 0);
                $stok   = (int)($item['stok_sku'] ?? 0);
                $gambar = $item['gambar_sku'] ?: $item['gambar'];
            } else {
                $defSku = $this->skuModel->where('product_id', $item['product_id'])->first();
                $harga  = (float)($defSku['harga'] ?? $item['harga_produk'] ?? 0);
                $stok   = (int)($defSku['stok'] ?? 0);
                $gambar = $item['gambar'];
            }

            $info  = $this->promotionModel->getDiskonForProduct((int)$item['product_id'], $skuId, $harga);
            $combo = !empty($item['variant_combination']) ? json_decode($item['variant_combination'], true) : null;

            $cart[] = [
                'id'                  => $item['id'],
                'product_id'          => $item['product_id'],
                'sku_id'              => $skuId,
                'nama_produk'         => $item['nama_produk'],
                'gambar'              => $gambar,
                'satuan'              => $item['satuan'],
                'has_variant'         => $item['has_variant'],
                'variant_combination' => $combo,
                'harga'               => $info['harga_diskon'],
                'harga_asli'          => $info['harga_asal'],
                'discount_active'     => $info['promo'] !== null,
                'hemat'               => $info['diskon_nominal'] ?? 0,
                'qty'                 => (int)$item['qty'],
                'stok'                => $stok,
            ];
        }

        return view('shop/cart', ['title' => 'Keranjang Belanja', 'cart' => $cart]);
    }

    // =========================================================================
    //  CART - INCREASE / DECREASE / REMOVE / CLEAR / COUNT / UPDATE
    // =========================================================================
    public function increaseCart($cartId)
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return redirect()->to('/login');
        }

        $item = $this->cartModel->findItem((int)$cartId, $customerId);
        if ($item && !empty($item['sku_id'])) {
            $sku = $this->skuModel->find($item['sku_id']);
            if ($sku && (int)$item['qty'] >= (int)$sku['stok']) {
                return redirect()->to('/shop/cart')->with('error', 'Stok tidak mencukupi!');
            }
        }

        $this->cartModel->increaseQty((int)$cartId, $customerId);
        return redirect()->to('/shop/cart');
    }

    public function decreaseCart($cartId)
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return redirect()->to('/login');
        }
        $this->cartModel->decreaseQty((int)$cartId, $customerId);
        return redirect()->to('/shop/cart');
    }

    public function removeFromCart($cartId)
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return redirect()->to('/login');
        }
        $this->cartModel->removeItem((int)$cartId, $customerId);
        return redirect()->to('/shop/cart')->with('success', 'Item dihapus.');
    }

    public function clearCart()
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return redirect()->to('/login');
        }
        $this->cartModel->clearCart($customerId);
        return redirect()->to('/shop/cart')->with('success', 'Keranjang dikosongkan.');
    }

    public function cartCount()
    {
        $customerId = session()->get('customer_id');
        return $this->response->setJSON(['count' => $customerId ? $this->cartModel->totalQty($customerId) : 0]);
    }

    public function csrfToken()
    {
        return $this->response->setJSON(['name' => csrf_token(), 'hash' => csrf_hash()]);
    }

    public function updateCartItem($cartId)
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return redirect()->to('/login');
        }
        $qty = max(1, (int)$this->request->getPost('qty'));
        $this->cartModel->setQty((int)$cartId, $customerId, $qty);
        return redirect()->to('/shop/cart');
    }

    // =========================================================================
    //  BELI LANGSUNG
    // =========================================================================
    public function beliLangsung($productId)
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return redirect()->to('/login');
        }

        $skuId   = $this->request->getGet('sku_id') ? (int)$this->request->getGet('sku_id') : null;
        $qty     = max(1, (int)($this->request->getGet('qty') ?? 1));
        $product = $this->productModel->find($productId);

        if (!$product) {
            return redirect()->to('/shop')->with('error', 'Produk tidak ditemukan.');
        }
        if ((int)$product['has_variant'] && !$skuId) {
            return redirect()->to('/shop/detail/' . $productId)->with('error', 'Pilih variant terlebih dahulu.');
        }

        session()->set('beli_langsung', ['product_id' => $productId, 'sku_id' => $skuId, 'qty' => $qty]);
        return redirect()->to('/shop/checkout');
    }

    // =========================================================================
    //  CHECKOUT
    // =========================================================================
    public function checkout()
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return redirect()->to('/login');
        }

        if ($this->request->getGet('from') === 'cart') {
            session()->remove('beli_langsung');
        }

        $bl = session()->get('beli_langsung');

        $cart = $bl
            ? $this->buildCartFromBL($bl)
            : $this->buildCartForCheckout($customerId);

        if (empty($cart)) {
            session()->remove('beli_langsung');
            return redirect()->to('/shop/cart')->with('error', 'Keranjang kosong.');
        }

        [$subtotal] = $this->hitungSubtotal($cart);

        return view('shop/checkout', [
            'title'    => 'Checkout',
            'cart'     => $cart,
            'subtotal' => $subtotal,
        ]);
    }

    // =========================================================================
    //  ORDER
    //  PERUBAHAN: stok tidak dikurangi saat order dibuat.
    //  Stok hanya berkurang saat admin mengubah status → 'diproses' (di Admin.php).
    //  Validasi ketersediaan stok tetap dilakukan sebelum order disimpan.
    // =========================================================================
    public function order()
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return redirect()->to('/login');
        }

        $bl   = session()->get('beli_langsung');
        $cart = $bl ? $this->buildCartFromBL($bl) : $this->buildCartForCheckout($customerId);

        if (empty($cart)) {
            return redirect()->to('/shop/cart')->with('error', 'Keranjang kosong.');
        }

        $nama    = trim($this->request->getPost('nama') ?? '');
        $hpRaw   = trim($this->request->getPost('hp') ?? '');
        $alamat  = trim($this->request->getPost('alamat') ?? '');
        $kota    = trim($this->request->getPost('kota') ?? '');
        $kodepos = trim($this->request->getPost('kodepos') ?? '');
        $metode  = $this->request->getPost('pembayaran');

        $deliveryLat   = (float)($this->request->getPost('delivery_lat')  ?? 0);
        $deliveryLng   = (float)($this->request->getPost('delivery_lng')  ?? 0);
        $deliveryJarak = (float)($this->request->getPost('delivery_jarak') ?? 0);
        $ongkirPost    = (int)($this->request->getPost('ongkir') ?? 0);

        if (!$nama || !$hpRaw || !$alamat || !$kota || !$metode) {
            return redirect()->back()->with('error', 'Semua field wajib diisi!');
        }

        if ($deliveryLat == 0 || $deliveryLng == 0) {
            return redirect()->back()->with('error', 'Harap pilih titik pengiriman di peta.');
        }

        // ── Validasi stok sebelum order disimpan (tidak mengurangi) ──
        foreach ($cart as $item) {
            if (!empty($item['sku_id'])) {
                $sku = $this->skuModel->find($item['sku_id']);
                if (!$sku || (int)$sku['stok'] < (int)$item['qty']) {
                    return redirect()->back()->with(
                        'error',
                        'Stok produk "' . $item['nama_produk'] . '" tidak mencukupi.'
                    );
                }
            }
        }

        $hp = $this->normalizePhone($hpRaw);

        [$subtotal] = $this->hitungSubtotal($cart);

        $ongkir = $ongkirPost > 0
            ? $ongkirPost
            : (int)ceil($deliveryJarak * 7000);

        $total      = $subtotal + $ongkir;
        $alamatFull = $alamat . ', ' . $kota . ($kodepos ? ', ' . $kodepos : '');
        $kodeOrder  = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        $mapsUrl    = "https://maps.google.com/?q={$deliveryLat},{$deliveryLng}";

        $orderId = $this->orderModel->insert([
            'kode_order'        => $kodeOrder,
            'customer_id'       => $customerId,
            'nama'              => $nama,
            'hp'                => $hp,
            'alamat'            => $alamatFull,
            'total'             => $total,
            'ongkir'            => $ongkir,
            'delivery_lat'      => $deliveryLat,
            'delivery_lng'      => $deliveryLng,
            'delivery_jarak'    => $deliveryJarak,
            'status'            => 'pending',
            'metode_pembayaran' => $metode,
        ]);

        // Simpan order items — stok TIDAK dikurangi di sini
        foreach ($cart as $item) {
            $this->orderItemModel->insert([
                'order_id'    => $orderId,
                'product_id'  => $item['product_id'],
                'sku_id'      => $item['sku_id'] ?? null,
                'nama_produk' => $item['nama_produk'],
                'harga'       => $item['harga'],
                'qty'         => $item['qty'],
                'subtotal'    => $item['harga'] * $item['qty'],
            ]);
        }

        session()->remove('beli_langsung');
        if (!$bl) {
            $this->cartModel->clearCart($customerId);
        }

        try {
            helper('wa');

            $itemLines = '';
            foreach ($cart as $item) {
                $itemLines .= "  • {$item['nama_produk']} x{$item['qty']}"
                    . " @ Rp " . number_format($item['harga'], 0, ',', '.') . "\n";
            }

            $msg = "🛍️ *ORDER BARU — K-ZOR Interior*\n\n"
                 . "📋 *Kode:* {$kodeOrder}\n"
                 . "👤 *Pembeli:* {$nama}\n"
                 . "📞 *WhatsApp:* {$hp}\n"
                 . "🏠 *Alamat:* {$alamatFull}\n\n"
                 . "📦 *Produk:*\n{$itemLines}\n"
                 . "💵 Subtotal  : Rp " . number_format($subtotal, 0, ',', '.') . "\n"
                 . "🚚 Ongkir ({$deliveryJarak} km): Rp " . number_format($ongkir, 0, ',', '.') . "\n"
                 . "💰 *TOTAL    : Rp " . number_format($total, 0, ',', '.') . "*\n"
                 . "💳 Pembayaran: {$metode}\n\n"
                 . "📍 *Titik Antar (Maps):*\n{$mapsUrl}";

            kirimWA('6281563223539', $msg);
        } catch (\Throwable $e) {
            log_message('error', 'WA order baru error: ' . $e->getMessage());
        }

        return redirect()->to('/shop/payment/' . $kodeOrder);
    }

    public function submitRekeningRefund(int $orderId)
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return $this->response->setStatusCode(401)
                ->setJSON(['success' => false, 'message' => 'Sesi habis, silakan login ulang.']);
        }

        $order = $this->orderModel
            ->where('id', $orderId)
            ->where('customer_id', $customerId)
            ->first();

        if (!$order) {
            return $this->response->setStatusCode(404)
                ->setJSON(['success' => false, 'message' => 'Pesanan tidak ditemukan.']);
        }

        if (
            $order['status']                !== 'dibatalkan'      ||
            ($order['cancelled_by'] ?? '')  !== 'admin'           ||
            ($order['refund_status'] ?? '') !== 'pending_refund'  ||
            !empty($order['refund_nama'])
        ) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Permintaan tidak valid atau rekening sudah pernah diisi.',
            ]);
        }

        $nama  = trim($this->request->getPost('refund_nama') ?? '');
        $bank  = trim($this->request->getPost('refund_bank') ?? '');
        $noRek = preg_replace('/\s+/', '', $this->request->getPost('refund_no_rek') ?? '');

        if (!$nama || !$bank || !$noRek) {
            return $this->response->setJSON(['success' => false, 'message' => 'Semua field wajib diisi.']);
        }

        if (!preg_match('/^\d{6,20}$/', $noRek)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Nomor rekening tidak valid (6–20 digit angka).',
            ]);
        }

        $this->orderModel->update($orderId, [
            'refund_nama'             => $nama,
            'refund_bank'             => $bank,
            'refund_no_rek'           => $noRek,
            'refund_rek_submitted_at' => date('Y-m-d H:i:s'),
        ]);

        try {
            helper('wa');
            $rp  = 'Rp ' . number_format((float)($order['refund_amount'] ?? $order['total']), 0, ',', '.');
            $msg = "💳 *REKENING REFUND DITERIMA*\n\n"
                 . "📋 {$order['kode_order']}\n"
                 . "👤 {$order['nama']}\n"
                 . "💰 Refund: {$rp}\n\n"
                 . "🏦 *Data Rekening:*\n"
                 . "Atas Nama : {$nama}\n"
                 . "Bank      : {$bank}\n"
                 . "No. Rek   : {$noRek}\n\n"
                 . "Silakan proses refund di panel admin.";

            kirimWA('6281563223539', $msg);
        } catch (\Throwable $e) {
            log_message('error', 'WA submit rekening error: ' . $e->getMessage());
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Data rekening berhasil dikirim. Refund akan diproses dalam 1–3 hari kerja.',
        ]);
    }

    // =========================================================================
    //  PAYMENT, CONFIRM, SUCCESS
    // =========================================================================
    public function payment($kodeOrder)
    {
        $order = $this->orderModel->where('kode_order', $kodeOrder)->first();
        if (!$order) {
            return redirect()->to('/shop');
        }
        return view('shop/payment', ['title' => 'Pembayaran', 'order' => $order]);
    }

    public function confirmPayment($kodeOrder)
    {
        $customerId = session()->get('customer_id');
        $order = $this->orderModel->where('kode_order', $kodeOrder)->where('customer_id', $customerId)->first();
        if (!$order) {
            return redirect()->to('/shop');
        }

        $file = $this->request->getFile('bukti_bayar');
        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Bukti pembayaran wajib diupload!');
        }

        // Validasi tipe file
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file->getMimeType(), $allowedTypes)) {
            return redirect()->back()->with('error', 'Format file harus JPG, PNG, atau WEBP.');
        }

        // Pastikan folder ada
        $uploadPath = FCPATH . 'uploads/bukti_bayar/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $namaFile = 'bukti_' . $kodeOrder . '_' . time() . '.' . $file->getExtension();
        $file->move($uploadPath, $namaFile);

        // Pastikan file benar-benar tersimpan
        if (!file_exists($uploadPath . $namaFile)) {
            return redirect()->back()->with('error', 'Gagal menyimpan file. Coba lagi.');
        }

        $this->orderModel->update($order['id'], [
            'bukti_bayar' => $namaFile,
            'status'      => 'dibayar',
            'paid_at'     => date('Y-m-d H:i:s'),
        ]);

        // Ambil ulang order agar data fresh (bukti_bayar & status sudah terupdate)
        $order = $this->orderModel->find($order['id']);
        $items = $this->orderItemModel->where('order_id', $order['id'])->findAll();

        // Notif WA ke admin
        try {
            helper('wa');
            $msg = "💰 *PEMBAYARAN DITERIMA*\n\n"
                 . "📋 {$order['kode_order']}\n"
                 . "👤 {$order['nama']}\n"
                 . "💵 Rp " . number_format($order['total'], 0, ',', '.') . "\n"
                 . "🏦 {$order['metode_pembayaran']}\n\n"
                 . "Bukti: " . base_url('uploads/bukti_bayar/' . $namaFile);
            kirimWA('6281563223539', $msg);
        } catch (\Throwable $e) {
            log_message('error', 'WA confirm payment error: ' . $e->getMessage());
        }

        return view('shop/success', ['title' => 'Pesanan Berhasil', 'order' => $order, 'items' => $items]);
    }
    public function success($kodeOrder)
    {
        $order = $this->orderModel->where('kode_order', $kodeOrder)->first();
        if (!$order) {
            return redirect()->to('/shop');
        }
        $items = $this->orderItemModel->where('order_id', $order['id'])->findAll();
        return view('shop/success', ['title' => 'Pesanan Berhasil', 'order' => $order, 'items' => $items]);
    }

    // =========================================================================
    //  RIWAYAT
    // =========================================================================
    public function riwayat()
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return redirect()->to('/login');
        }

        $tab     = $this->request->getGet('tab') ?? 'semua';
        $allowed = ['semua', 'pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];
        if (!in_array($tab, $allowed)) {
            $tab = 'semua';
        }

        $builder = $this->orderModel->where('customer_id', $customerId)->orderBy('created_at', 'DESC');
        if ($tab !== 'semua') {
            if ($tab === 'pending') {
                $builder->groupStart()->where('status', 'pending')->orWhere('status', 'dibayar')->groupEnd();
            } else {
                $builder->where('status', $tab);
            }
        }

        $orders    = $builder->findAll();
        $countData = $this->orderModel->db->table('orders')
            ->select('status, COUNT(*) as total')
            ->where('customer_id', $customerId)
            ->groupBy('status')->get()->getResultArray();

        $counts = [];
        foreach ($countData as $row) {
            $counts[$row['status']] = (int)$row['total'];
        }
        $counts['pending'] = ($counts['pending'] ?? 0) + ($counts['dibayar'] ?? 0);

        return view('shop/riwayat', [
            'title'     => 'Pesanan Saya',
            'orders'    => $orders,
            'activeTab' => $tab,
            'counts'    => $counts,
        ]);
    }

    public function detailPesanan($id)
    {
        $customerId = session()->get('customer_id');
        $order = $this->orderModel->where('id', $id)->where('customer_id', $customerId)->first();
        if (!$order) {
            return redirect()->to('/shop/riwayat')->with('error', 'Pesanan tidak ditemukan.');
        }

        $items = $this->orderItemModel->where('order_id', $id)->findAll();
        foreach ($items as &$item) {
            $produk             = $this->productModel->find($item['product_id']);
            $gambarList         = \App\Models\ProductModel::decodeGambar($produk['gambar'] ?? '');
            $item['gambar']     = $gambarList[0] ?? null;
            if (!empty($item['sku_id'])) {
                $sku = $this->skuModel->find($item['sku_id']);
                $item['variant_combination'] = $sku ? json_decode((string)$sku['variant_combination'], true) : null;
            }
        }
        unset($item);

        return view('shop/detail_pesanan', ['title' => 'Detail Pesanan', 'order' => $order, 'items' => $items]);
    }

    public function cekRiwayat()
    {
        $kode  = $this->request->getPost('kode_order') ?? $this->request->getGet('kode_order');
        $order = $kode ? $this->orderModel->where('kode_order', $kode)->first() : null;
        $items = $order ? $this->orderItemModel->where('order_id', $order['id'])->findAll() : [];
        return view('shop/cek_riwayat', ['title' => 'Cek Pesanan', 'order' => $order, 'items' => $items]);
    }

    // =========================================================================
    //  KONFIRMASI TERIMA
    //  Stok sudah dikurangi saat 'diproses', tidak perlu aksi stok di sini.
    // =========================================================================
    public function konfirmasiTerima($id)
    {
        $customerId = session()->get('customer_id');
        $order = $this->orderModel->where('id', $id)->where('customer_id', $customerId)->first();
        if ($order && $order['status'] === 'dikirim') {
            $this->orderModel->update($id, ['status' => 'selesai']);
            return $this->response->setJSON(['success' => true]);
        }
        return $this->response->setJSON(['success' => false, 'message' => 'Status tidak valid.']);
    }

    // =========================================================================
    //  BATALKAN PESANAN
    //  PERUBAHAN: blok kembalikan stok dihapus sepenuhnya.
    //  Cancel hanya bisa terjadi di status 'pending' atau 'dibayar',
    //  di mana stok belum pernah dikurangi (stok baru berkurang saat 'diproses').
    // =========================================================================
    public function batalkanPesanan($id)
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return $this->response->setStatusCode(401)
                ->setJSON(['success' => false, 'message' => 'Sesi habis, silakan login ulang.']);
        }

        $order = $this->orderModel->where('id', $id)->where('customer_id', $customerId)->first();
        if (!$order) {
            return $this->response->setStatusCode(404)
                ->setJSON(['success' => false, 'message' => 'Pesanan tidak ditemukan.']);
        }

        if (!in_array($order['status'], ['pending', 'dibayar'])) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pesanan dengan status "' . $order['status'] . '" tidak dapat dibatalkan.',
            ]);
        }

        if ($order['status'] === 'dibatalkan') {
            return $this->response->setJSON(['success' => false, 'message' => 'Pesanan sudah dibatalkan.']);
        }

        $reason = trim($this->request->getPost('cancel_reason') ?? '');
        if (empty($reason)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Alasan pembatalan wajib diisi.']);
        }

        $sudahBayar   = $order['status'] === 'dibayar';
        $refundAmount = $sudahBayar ? (int) round($order['total'] * 0.85) : 0;
        $feeCancel    = $sudahBayar ? ($order['total'] - $refundAmount) : 0;

        $refundNama  = null;
        $refundNoRek = null;
        $refundBank  = null;

        if ($refundAmount > 0) {
            $refundNama  = trim($this->request->getPost('refund_nama') ?? '');
            $refundNoRek = trim($this->request->getPost('refund_no_rek') ?? '');
            $refundBank  = trim($this->request->getPost('refund_bank') ?? '');

            if (!$refundNama || !$refundNoRek || !$refundBank) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Data rekening refund wajib dilengkapi.',
                ]);
            }
        }

        $updateData = [
            'status'        => 'dibatalkan',
            'cancel_reason' => $reason,
            'cancelled_at'  => date('Y-m-d H:i:s'),
            'cancelled_by'  => 'customer',
            'refund_status' => $refundAmount > 0 ? 'pending_refund' : 'no_refund',
            'refund_amount' => $refundAmount,
            'fee_cancel'    => $feeCancel,
            'refund_nama'   => $refundNama,
            'refund_no_rek' => $refundNoRek,
            'refund_bank'   => $refundBank,
        ];

        $this->orderModel->update($id, $updateData);

        // TIDAK ada pengembalian stok di sini karena stok belum pernah dikurangi.
        // Stok baru berkurang saat admin mengubah status ke 'diproses'.

        // WA admin
        try {
            helper('wa');
            $rp  = 'Rp ' . number_format($order['total'], 0, ',', '.');
            $msg = "❌ *PEMBATALAN PESANAN*\n\n"
                 . "📋 {$order['kode_order']}\n"
                 . "👤 {$order['nama']}\n"
                 . "💰 {$rp}\n"
                 . "📌 Alasan: {$reason}\n"
                 . ($refundAmount > 0
                     ? "\n💳 *Refund 85%:* Rp " . number_format($refundAmount, 0, ',', '.') . "\n"
                       . "Bank: {$refundBank} – {$refundNoRek} a/n {$refundNama}\n"
                       . "💵 *Fee Admin (15%):* Rp " . number_format($feeCancel, 0, ',', '.')
                     : "\n💡 Tidak ada refund (COD/belum bayar)");
            kirimWA('6281563223539', $msg);
        } catch (\Throwable $e) {
            log_message('error', 'WA admin error: ' . $e->getMessage());
        }

        // WA customer
        try {
            if (!empty($order['hp'])) {
                helper('wa');
                $noCustomer = $this->normalizePhone($order['hp']);

                $msgCust = "❌ *PESANAN DIBATALKAN*\n\n"
                         . "Halo *{$order['nama']}*,\n"
                         . "Pesanan *{$order['kode_order']}* berhasil dibatalkan.\n"
                         . "Alasan: {$reason}\n"
                         . ($refundAmount > 0
                             ? "\n💰 Refund *Rp " . number_format($refundAmount, 0, ',', '.') . "* (85%) akan diproses admin dalam 1–3 hari kerja.\n"
                               . "Dana dikirim ke rek. {$refundBank} a/n {$refundNama}.\n"
                               . "_(Potongan 15% sesuai kebijakan pembatalan)_"
                             : "\nTidak ada refund karena pesanan belum dibayar.")
                         . "\n\nTerima kasih telah berbelanja di K-ZOR Interior 🙏";

                $sent = kirimWA($noCustomer, $msgCust);
                if (!$sent) {
                    log_message('warning', '[WA] Gagal kirim notif batal ke: ' . $noCustomer);
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'WA customer error: ' . $e->getMessage());
        }

        $pesanSuccess = $refundAmount > 0
            ? 'Pesanan dibatalkan. Refund Rp ' . number_format($refundAmount, 0, ',', '.') . ' (85%) akan diproses admin dalam 1–3 hari kerja.'
            : 'Pesanan berhasil dibatalkan.';

        return $this->response->setJSON([
            'success'       => true,
            'message'       => $pesanSuccess,
            'has_refund'    => $refundAmount > 0,
            'refund_amount' => $refundAmount,
            'fee_cancel'    => $feeCancel,
        ]);
    }

    // =========================================================================
    //  RATING
    // =========================================================================
    public function submitRating()
    {
        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Login diperlukan.']);
        }

        $productId = (int)$this->request->getPost('product_id');
        $rating    = (int)$this->request->getPost('rating');
        $komentar  = $this->request->getPost('komentar') ?? '';

        if ($productId <= 0 || $rating < 1 || $rating > 5) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak valid.']);
        }

        $db     = \Config\Database::connect();
        $pernah = $db->table('order_items oi')
            ->join('orders o', 'o.id = oi.order_id')
            ->where('oi.product_id', $productId)
            ->where('o.customer_id', $customerId)
            ->where('o.status', 'selesai')
            ->countAllResults();

        if (!$pernah) {
            return $this->response->setJSON(['success' => false, 'message' => 'Anda hanya bisa memberi ulasan untuk produk yang sudah dibeli dan diterima.']);
        }

        $existing = $this->ratingModel->where('product_id', $productId)->where('customer_id', $customerId)->first();
        if ($existing) {
            $this->ratingModel->update($existing['id'], ['rating' => $rating, 'komentar' => $komentar]);
        } else {
            $this->ratingModel->insert(['product_id' => $productId, 'customer_id' => $customerId, 'rating' => $rating, 'komentar' => $komentar]);
        }

        return $this->response->setJSON(['success' => true]);
    }

    public function submitBatchRating()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false]);
        }

        $customerId = session()->get('customer_id');
        if (!$customerId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Login diperlukan.']);
        }

        $ratingsRaw = $this->request->getPost('ratings');
        if (is_string($ratingsRaw)) {
            $ratingsRaw = json_decode($ratingsRaw, true);
        }
        if (empty($ratingsRaw) || !is_array($ratingsRaw)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data rating tidak valid.']);
        }

        $saved = 0;
        foreach ($ratingsRaw as $r) {
            $productId = (int)($r['product_id'] ?? 0);
            $orderId   = (int)($r['order_id'] ?? 0);
            $rating    = (int)($r['rating'] ?? 0);
            $komentar  = trim($r['komentar'] ?? '');

            if ($productId <= 0 || $rating < 1 || $rating > 5) {
                continue;
            }

            $existing = $this->ratingModel
                ->where('product_id', $productId)
                ->where('customer_id', $customerId)
                ->where('order_id', $orderId)
                ->first();

            if ($existing) {
                $this->ratingModel->update($existing['id'], ['rating' => $rating, 'komentar' => $komentar]);
            } else {
                $this->ratingModel->insert([
                    'product_id'  => $productId,
                    'customer_id' => $customerId,
                    'order_id'    => $orderId ?: null,
                    'rating'      => $rating,
                    'komentar'    => $komentar,
                ]);
            }
            $saved++;
        }

        return $this->response->setJSON([
            'success' => $saved > 0,
            'saved'   => $saved,
            'message' => $saved > 0 ? 'OK' : 'Tidak ada rating valid.',
        ]);
    }

    public function getReviews($productId)
    {
        $reviews = $this->productModel->db->table('ratings r')
            ->select('r.*, cu.nama as nama_pembeli')
            ->join('customers cu', 'cu.id = r.customer_id', 'left')
            ->where('r.product_id', $productId)
            ->orderBy('r.created_at', 'DESC')->limit(20)
            ->get()->getResultArray();
        return $this->response->setJSON(['reviews' => $reviews]);
    }

    // =========================================================================
    //  PRIVATE HELPERS
    // =========================================================================
    private function buildCartForCheckout(int $customerId): array
    {
        $rawItems = $this->cartModel->getItems($customerId);
        $cart = [];
        foreach ($rawItems as $item) {
            $skuId = !empty($item['sku_id']) ? (int)$item['sku_id'] : null;
            $harga = $skuId ? (float)($item['harga_sku'] ?? 0) : 0;
            $stok  = $skuId ? (int)($item['stok_sku'] ?? 0) : 0;

            if (!$skuId) {
                $sku   = $this->skuModel->where('product_id', $item['product_id'])->first();
                $harga = $sku ? (float)$sku['harga'] : (float)$item['harga_produk'];
                $stok  = $sku ? (int)$sku['stok'] : 0;
            }

            $info  = $this->promotionModel->getDiskonForProduct((int)$item['product_id'], $skuId, $harga);
            $combo = !empty($item['variant_combination']) ? json_decode($item['variant_combination'], true) : null;

            $cart[] = [
                'id'                  => $item['id'],
                'product_id'          => $item['product_id'],
                'sku_id'              => $skuId,
                'nama_produk'         => $item['nama_produk'],
                'gambar'              => $item['gambar_sku'] ?: $item['gambar'],
                'satuan'              => $item['satuan'],
                'variant_combination' => $combo,
                'harga'               => $info['harga_diskon'],
                'harga_asli'          => $info['harga_asal'],
                'discount_active'     => $info['promo'] !== null,
                'qty'                 => (int)$item['qty'],
                'stok'                => $stok,
            ];
        }
        return $cart;
    }

    private function buildCartFromBL(array $bl): array
    {
        $productId = (int)$bl['product_id'];
        $skuId     = !empty($bl['sku_id']) ? (int)$bl['sku_id'] : null;
        $qty       = max(1, (int)$bl['qty']);

        $product = $this->productModel->find($productId);
        if (!$product) {
            return [];
        }

        $sku   = $skuId ? $this->skuModel->find($skuId) : $this->skuModel->where('product_id', $productId)->first();
        $harga = $sku ? (float)$sku['harga'] : 0;
        $stok  = $sku ? (int)$sku['stok'] : 0;

        // Validasi stok sebelum lanjut ke checkout
        if ($stok < $qty) {
            return [];
        }

        $combo      = $sku ? json_decode($sku['variant_combination'], true) : null;
        $info       = $this->promotionModel->getDiskonForProduct($productId, $sku ? (int)$sku['id'] : null, $harga);
        $gambarList = \App\Models\ProductModel::decodeGambar($product['gambar'] ?? '');

        return [[
            'id'                  => 0,
            'product_id'          => $productId,
            'sku_id'              => $sku ? $sku['id'] : null,
            'nama_produk'         => $product['nama_produk'],
            'gambar'              => $gambarList[0] ?? null,
            'satuan'              => $product['satuan'] ?? null,
            'variant_combination' => ($combo && $combo !== []) ? $combo : null,
            'harga'               => $info['harga_diskon'],
            'harga_asli'          => $info['harga_asal'],
            'discount_active'     => $info['promo'] !== null,
            'qty'                 => $qty,
            'stok'                => $stok,
        ]];
    }

    private function hitungSubtotal(array $cart): array
    {
        $subtotal = $totalAsli = 0;
        foreach ($cart as $item) {
            $subtotal  += (float)$item['harga'] * (int)$item['qty'];
            $totalAsli += (float)($item['harga_asli'] ?? $item['harga']) * (int)$item['qty'];
        }
        return [$subtotal, $totalAsli];
    }
}
