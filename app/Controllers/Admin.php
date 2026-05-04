<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\CategoryModel;
use App\Models\VariantOptionModel;
use App\Models\VariantOptionValueModel;
use App\Models\ProductSkuModel;
use App\Models\PromotionModel;
use App\Models\PromotionTargetModel;
use App\Models\ChatModel;
use App\Models\ChatMessageModel;

class Admin extends BaseController
{
    protected ProductModel            $productModel;
    protected OrderModel              $orderModel;
    protected OrderItemModel          $orderItemModel;
    protected CategoryModel           $categoryModel;
    protected VariantOptionModel      $variantOptionModel;
    protected VariantOptionValueModel $variantOptionValueModel;
    protected ProductSkuModel         $productSkuModel;
    protected PromotionModel          $promotionModel;
    protected PromotionTargetModel    $promotionTargetModel;
    protected ChatModel               $chatModel;
    protected ChatMessageModel        $msgModel;

    public function __construct()
    {
        $this->productModel            = new ProductModel();
        $this->orderModel              = new OrderModel();
        $this->orderItemModel          = new OrderItemModel();
        $this->categoryModel           = new CategoryModel();
        $this->variantOptionModel      = new VariantOptionModel();
        $this->variantOptionValueModel = new VariantOptionValueModel();
        $this->productSkuModel         = new ProductSkuModel();
        $this->promotionModel          = new PromotionModel();
        $this->promotionTargetModel    = new PromotionTargetModel();
        $this->chatModel               = new ChatModel();
        $this->msgModel                = new ChatMessageModel();
    }

    // =========================================================================
    //  DASHBOARD
    // =========================================================================
    public function index(): string
    {
        $db = \Config\Database::connect();

        // ── Revenue ──────────────────────────────────────────────────────────
        $total_revenue    = (float)($db->table('orders')
                                ->where('status', 'selesai')
                                ->selectSum('total')
                                ->get()->getRow()->total ?? 0);

        $total_fee_cancel = (float)($db->table('orders')
                                ->where('status', 'dibatalkan')
                                ->where('cancelled_by', 'customer')
                                ->where('fee_cancel >', 0)
                                ->selectSum('fee_cancel')
                                ->get()->getRow()->fee_cancel ?? 0);

        // ── Order counts per status ───────────────────────────────────────────
        $order_stats = $db->query("
            SELECT
                COUNT(*)                        AS total_order,
                SUM(status = 'pending')         AS order_pending,
                SUM(status = 'dibayar')         AS order_dibayar,
                SUM(status = 'diproses')        AS order_diproses,
                SUM(status = 'dikirim')         AS order_dikirim,
                SUM(status = 'selesai')         AS order_selesai,
                SUM(status = 'dibatalkan')      AS order_batal
            FROM orders
        ")->getRowArray();

        // ── Top 5 Customer berdasarkan total belanja (order selesai) ──────────
        $top_customers = $db->query("
            SELECT
                nama,
                hp,
                COUNT(*)                                                            AS total_order,
                SUM(status = 'selesai')                                             AS order_selesai,
                COALESCE(SUM(CASE WHEN status = 'selesai' THEN total ELSE 0 END), 0) AS total_belanja
            FROM orders
            GROUP BY nama, hp
            ORDER BY total_belanja DESC, total_order DESC
            LIMIT 5
        ")->getResultArray();

        // ── Top 5 Produk Terlaris (dari order selesai) ────────────────────────
        $top_products = $db->query("
            SELECT
                oi.product_id,
                oi.nama_produk,
                SUM(oi.qty)                                                         AS total_terjual,
                SUM(CASE WHEN o.status = 'selesai' THEN oi.subtotal ELSE 0 END)    AS revenue_selesai
            FROM order_items oi
            JOIN orders o ON o.id = oi.order_id
            GROUP BY oi.product_id, oi.nama_produk
            ORDER BY total_terjual DESC
            LIMIT 5
        ")->getResultArray();

        // ── 10 Pesanan Terbaru ────────────────────────────────────────────────
        $recent_orders = $db->query("
            SELECT
                o.id,
                o.status,
                o.total,
                o.created_at,
                o.nama                                      AS nama_customer,
                GROUP_CONCAT(oi.nama_produk SEPARATOR ', ') AS nama_produk,
                o.total                                     AS total_harga
            FROM orders o
            LEFT JOIN order_items oi ON oi.order_id = o.id
            GROUP BY o.id, o.status, o.total, o.created_at, o.nama
            ORDER BY o.created_at DESC
            LIMIT 10
        ")->getResultArray();

        // ── Nilai order batal (untuk info dashboard) ──────────────────────────
        $nilai_order_batal = (float)($db->table('orders')
                                ->where('status', 'dibatalkan')
                                ->selectSum('total')
                                ->get()->getRow()->total ?? 0);

        return view('admin/dashboard', [
            // Produk & kategori
            'total_produk'    => $db->table('products')->countAllResults(),
            'total_kategori'  => $db->table('categories')->countAllResults(),

            // Customer
            'total_customer'  => $db->query("SELECT COUNT(DISTINCT CONCAT(nama, hp)) AS cnt FROM orders")->getRow()->cnt ?? 0,

            // Order counts
            'total_order'     => (int)($order_stats['total_order']   ?? 0),
            'order_pending'   => (int)($order_stats['order_pending']  ?? 0),
            'order_dibayar'   => (int)($order_stats['order_dibayar']  ?? 0),
            'order_diproses'  => (int)($order_stats['order_diproses'] ?? 0),
            'order_dikirim'   => (int)($order_stats['order_dikirim']  ?? 0),
            'order_selesai'   => (int)($order_stats['order_selesai']  ?? 0),
            'order_batal'     => (int)($order_stats['order_batal']    ?? 0),

            // Revenue
            'total_revenue'       => $total_revenue,
            'total_fee_cancel'    => $total_fee_cancel,
            'total_pendapatan'    => $total_revenue + $total_fee_cancel,
            'nilai_order_batal'   => $nilai_order_batal,

            // Tabel data
            'top_customers'   => $top_customers,
            'top_products'    => $top_products,
            'recent_orders'   => $recent_orders,
        ]);
    }

    // =========================================================================
    //  PRODUK
    // =========================================================================
    public function products(): string
    {
        $products = $this->productModel->withCategory();

        foreach ($products as &$p) {
            if ((int)$p['has_variant'] === 1) {
                $p['stok_total'] = $this->productModel->getTotalStok((int)$p['id']);
            } else {
                $sku = $this->productSkuModel
                    ->where('product_id', $p['id'])
                    ->orderBy('id', 'ASC')
                    ->first();
                $p['stok_total'] = $sku ? (int)$sku['stok'] : 0;
                if ($sku) {
                    $p['harga'] = $sku['harga'];
                }
            }
        }
        unset($p);

        return view('admin/products', [
            'title'    => 'Kelola Produk',
            'products' => $products,
        ]);
    }

    public function createProduct(): string
    {
        return view('admin/product_form', [
            'title'          => 'Tambah Produk',
            'product'        => null,
            'categories'     => $this->categoryModel->findAll(),
            'variantOptions' => [],
            'skus'           => [],
            'defaultSku'     => null,
        ]);
    }

    public function storeProduct(): \CodeIgniter\HTTP\RedirectResponse
    {
        $hasVariant = $this->request->getPost('has_variant') == '1' ? 1 : 0;

        $rules = ['nama_produk' => 'required|min_length[3]'];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (!$hasVariant) {
            $harga = $this->request->getPost('harga_default');
            $stok  = $this->request->getPost('stok_default');
            if (!is_numeric($harga) || (float)$harga <= 0) {
                return redirect()->back()->withInput()->with('errors', ['harga_default' => 'Harga harus diisi dan lebih dari 0.']);
            }
            if (!is_numeric($stok) || (int)$stok < 0) {
                return redirect()->back()->withInput()->with('errors', ['stok_default' => 'Stok tidak valid.']);
            }
        }

        $fileNames = $this->uploadGambarFiles(20);
        if (is_string($fileNames)) {
            return redirect()->back()->withInput()->with('errors', [$fileNames]);
        }

        $productData = [
            'kategori_id' => $this->request->getPost('kategori_id') ?: null,
            'nama_produk' => $this->request->getPost('nama_produk'),
            'deskripsi'   => $this->request->getPost('deskripsi') ?: null,
            'satuan'      => $this->request->getPost('satuan') ?: null,
            'has_variant' => $hasVariant,
            'is_active'   => $this->request->getPost('is_active') == '1' ? 1 : 0,
            'min_price'   => $hasVariant ? 0 : (float)$this->request->getPost('harga_default'),
            'max_price'   => $hasVariant ? 0 : (float)$this->request->getPost('harga_default'),
            'gambar'      => !empty($fileNames) ? ProductModel::encodeGambar($fileNames) : null,
        ];

        $productId = $this->productModel->insert($productData);

        if (!$productId) {
            return redirect()->back()->withInput()->with('errors', ['Gagal menyimpan produk. Coba lagi.']);
        }

        if ($hasVariant) {
            $this->saveVariantsAndSkus((int)$productId);
        } else {
            $skuGambarDefault = null;
            $skuFile = $this->request->getFile('sku_gambar_default');
            if ($skuFile && $skuFile->isValid() && !$skuFile->hasMoved()) {
                $uploadPath = FCPATH . 'uploads/products/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                $newName = $skuFile->getRandomName();
                if ($skuFile->move($uploadPath, $newName)) {
                    $skuGambarDefault = $newName;
                }
            }

            $this->productSkuModel->insert([
                'product_id'          => $productId,
                'sku_code'            => 'KZOR-P' . $productId . '-DEFAULT',
                'variant_combination' => '{}',
                'harga'               => (float)$this->request->getPost('harga_default'),
                'stok'                => (int)$this->request->getPost('stok_default'),
                'is_active'           => 1,
                'gambar'              => $skuGambarDefault,
            ]);
        }

        $this->productModel->syncPriceRange((int)$productId);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function editProduct(int $id): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $skus       = $this->productSkuModel->getByProduct($id);
        $defaultSku = null;
        if (!(int)$product['has_variant'] && !empty($skus)) {
            $defaultSku = $skus[0];
        }

        return view('admin/product_form', [
            'title'          => 'Edit Produk',
            'product'        => $product,
            'categories'     => $this->categoryModel->findAll(),
            'variantOptions' => $this->variantOptionModel->withValues($id),
            'skus'           => $skus,
            'defaultSku'     => $defaultSku,
        ]);
    }

    public function updateProduct(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $hasVariant = $this->request->getPost('has_variant') == '1' ? 1 : 0;

        $rules = ['nama_produk' => 'required|min_length[3]'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (!$hasVariant) {
            $harga = $this->request->getPost('harga_default');
            $stok  = $this->request->getPost('stok_default');
            if (!is_numeric($harga) || (float)$harga <= 0) {
                return redirect()->back()->withInput()->with('errors', ['harga_default' => 'Harga harus diisi dan lebih dari 0.']);
            }
            if (!is_numeric($stok) || (int)$stok < 0) {
                return redirect()->back()->withInput()->with('errors', ['stok_default' => 'Stok tidak valid.']);
            }
        }

        $existingList = ProductModel::decodeGambar($product['gambar'] ?? '');
        $hapus        = $this->request->getPost('hapus_gambar') ?? [];
        if (!empty($hapus)) {
            ProductModel::deleteFiles($hapus);
            $existingList = array_values(array_diff($existingList, $hapus));
        }

        $newFiles = $this->uploadGambarFiles(20);
        if (is_string($newFiles)) {
            return redirect()->back()->withInput()->with('errors', [$newFiles]);
        }

        $merged = array_slice(array_merge($existingList, $newFiles), 0, 20);

        $this->productModel->update($id, [
            'kategori_id' => $this->request->getPost('kategori_id') ?: null,
            'nama_produk' => $this->request->getPost('nama_produk'),
            'deskripsi'   => $this->request->getPost('deskripsi') ?: null,
            'satuan'      => $this->request->getPost('satuan') ?: null,
            'has_variant' => $hasVariant,
            'is_active'   => $this->request->getPost('is_active') == '1' ? 1 : 0,
            'min_price'   => $hasVariant ? 0 : (float)$this->request->getPost('harga_default'),
            'max_price'   => $hasVariant ? 0 : (float)$this->request->getPost('harga_default'),
            'gambar'      => !empty($merged) ? ProductModel::encodeGambar($merged) : null,
        ]);

        if ($hasVariant) {
            $oldOptions = $this->variantOptionModel->where('product_id', $id)->findAll();
            foreach ($oldOptions as $opt) {
                $this->variantOptionValueModel->where('variant_option_id', $opt['id'])->delete();
            }
            $this->variantOptionModel->where('product_id', $id)->delete();
            $this->productSkuModel->where('product_id', $id)->delete();
            $this->saveVariantsAndSkus($id);
        } else {
            $oldOptions = $this->variantOptionModel->where('product_id', $id)->findAll();
            foreach ($oldOptions as $opt) {
                $this->variantOptionValueModel->where('variant_option_id', $opt['id'])->delete();
            }
            $this->variantOptionModel->where('product_id', $id)->delete();

            $existing         = $this->productSkuModel->where('product_id', $id)->first();
            $skuGambarDefault = $existing['gambar'] ?? null;

            $skuFile = $this->request->getFile('sku_gambar_default');
            if ($skuFile && $skuFile->isValid() && !$skuFile->hasMoved()) {
                if (!empty($skuGambarDefault)) {
                    $oldPath = FCPATH . 'uploads/products/' . $skuGambarDefault;
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }
                $uploadPath = FCPATH . 'uploads/products/';
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0777, true);
                }
                $newName = $skuFile->getRandomName();
                if ($skuFile->move($uploadPath, $newName)) {
                    $skuGambarDefault = $newName;
                }
            }

            if ($this->request->getPost('hapus_sku_gambar') == '1' && !($skuFile && $skuFile->isValid())) {
                if (!empty($skuGambarDefault)) {
                    $oldPath = FCPATH . 'uploads/products/' . $skuGambarDefault;
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }
                $skuGambarDefault = null;
            }

            $skuData = [
                'harga'     => (float)$this->request->getPost('harga_default'),
                'stok'      => (int)$this->request->getPost('stok_default'),
                'is_active' => 1,
                'gambar'    => $skuGambarDefault,
            ];

            if ($existing) {
                $this->productSkuModel->update($existing['id'], $skuData);
            } else {
                $this->productSkuModel->insert(array_merge($skuData, [
                    'product_id'          => $id,
                    'sku_code'            => 'KZOR-P' . $id . '-DEFAULT',
                    'variant_combination' => '{}',
                ]));
            }
        }

        $this->productModel->syncPriceRange($id);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diupdate!');
    }

    public function deleteProduct(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        ProductModel::deleteFiles(ProductModel::decodeGambar($product['gambar'] ?? ''));

        $skus = $this->productSkuModel->where('product_id', $id)->findAll();
        foreach ($skus as $sku) {
            if (!empty($sku['gambar'])) {
                $path = FCPATH . 'uploads/products/' . $sku['gambar'];
                if (file_exists($path)) {
                    unlink($path);
                }
            }
        }

        $oldOptions = $this->variantOptionModel->where('product_id', $id)->findAll();
        foreach ($oldOptions as $opt) {
            $this->variantOptionValueModel->where('variant_option_id', $opt['id'])->delete();
        }
        $this->variantOptionModel->where('product_id', $id)->delete();
        $this->productSkuModel->where('product_id', $id)->delete();
        $this->productModel->delete($id);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus!');
    }

    // =========================================================================
    //  PROMO
    // =========================================================================
    public function promotions(): string
    {
        return view('admin/promotions', [
            'title'      => 'Kelola Promo & Diskon',
            'promotions' => $this->promotionModel->withTargets(),
        ]);
    }

    public function createPromotion(): string
    {
        return view('admin/promotion_form', [
            'title'      => 'Tambah Promo',
            'promotion'  => null,
            'targets'    => [],
            'products'   => $this->productModel->withCategory(),
            'categories' => $this->categoryModel->findAll(),
        ]);
    }

    public function storePromotion(): \CodeIgniter\HTTP\RedirectResponse
    {
        $rules = [
            'nama_promo'     => 'required|min_length[3]',
            'discount_type'  => 'required|in_list[percent,nominal]',
            'discount_value' => 'required|numeric|greater_than[0]',
            'start_date'     => 'required',
            'end_date'       => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $promoId = $this->promotionModel->insert([
            'nama_promo'     => $this->request->getPost('nama_promo'),
            'discount_type'  => $this->request->getPost('discount_type'),
            'discount_value' => (float)$this->request->getPost('discount_value'),
            'max_discount'   => $this->request->getPost('max_discount') ?: null,
            'min_purchase'   => $this->request->getPost('min_purchase') ?: null,
            'start_date'     => $this->request->getPost('start_date'),
            'end_date'       => $this->request->getPost('end_date'),
            'is_active'      => $this->request->getPost('is_active') == '1' ? 1 : 0,
        ]);

        $this->savePromotionTargets((int)$promoId);
        return redirect()->to('/admin/promotions')->with('success', 'Promo berhasil ditambahkan!');
    }

    public function editPromotion(int $id): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $promotion = $this->promotionModel->find($id);
        if (!$promotion) {
            return redirect()->to('/admin/promotions')->with('error', 'Promo tidak ditemukan.');
        }

        return view('admin/promotion_form', [
            'title'      => 'Edit Promo',
            'promotion'  => $promotion,
            'targets'    => $this->promotionTargetModel->where('promotion_id', $id)->findAll(),
            'products'   => $this->productModel->withCategory(),
            'categories' => $this->categoryModel->findAll(),
        ]);
    }

    public function updatePromotion(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $promotion = $this->promotionModel->find($id);
        if (!$promotion) {
            return redirect()->to('/admin/promotions')->with('error', 'Promo tidak ditemukan.');
        }

        $rules = [
            'nama_promo'     => 'required|min_length[3]',
            'discount_type'  => 'required|in_list[percent,nominal]',
            'discount_value' => 'required|numeric|greater_than[0]',
            'start_date'     => 'required',
            'end_date'       => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->promotionModel->update($id, [
            'nama_promo'     => $this->request->getPost('nama_promo'),
            'discount_type'  => $this->request->getPost('discount_type'),
            'discount_value' => (float)$this->request->getPost('discount_value'),
            'max_discount'   => $this->request->getPost('max_discount') ?: null,
            'min_purchase'   => $this->request->getPost('min_purchase') ?: null,
            'start_date'     => $this->request->getPost('start_date'),
            'end_date'       => $this->request->getPost('end_date'),
            'is_active'      => $this->request->getPost('is_active') == '1' ? 1 : 0,
        ]);

        $this->promotionTargetModel->where('promotion_id', $id)->delete();
        $this->savePromotionTargets($id);
        return redirect()->to('/admin/promotions')->with('success', 'Promo berhasil diupdate!');
    }

    public function deletePromotion(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $promotion = $this->promotionModel->find($id);
        if (!$promotion) {
            return redirect()->to('/admin/promotions')->with('error', 'Promo tidak ditemukan.');
        }
        $this->promotionTargetModel->where('promotion_id', $id)->delete();
        $this->promotionModel->delete($id);
        return redirect()->to('/admin/promotions')->with('success', 'Promo berhasil dihapus!');
    }

    public function togglePromotion(int $id): \CodeIgniter\HTTP\ResponseInterface
    {
        $promo = $this->promotionModel->find($id);
        if (!$promo) {
            return $this->response->setJSON(['success' => false, 'message' => 'Promo tidak ditemukan.']);
        }
        $newStatus = $promo['is_active'] ? 0 : 1;
        $this->promotionModel->update($id, ['is_active' => $newStatus]);
        return $this->response->setJSON(['success' => true, 'is_active' => (bool)$newStatus]);
    }

    // =========================================================================
    //  KATEGORI
    // =========================================================================
    public function categories(): string
    {
        return view('admin/categories', [
            'title'      => 'Kelola Kategori',
            'categories' => $this->categoryModel->withProductCount(),
        ]);
    }

    public function createCategory(): string
    {
        return view('admin/category_form', ['title' => 'Tambah Kategori', 'category' => null]);
    }

    public function storeCategory(): \CodeIgniter\HTTP\RedirectResponse
    {
        $rules = ['nama_kategori' => 'required|min_length[3]|is_unique[categories.nama_kategori]'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $nama = $this->request->getPost('nama_kategori');
        $this->categoryModel->insert([
            'nama_kategori' => $nama,
            'slug'          => CategoryModel::generateSlug($nama),
            'deskripsi'     => $this->request->getPost('deskripsi'),
        ]);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function editCategory(int $id): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }
        return view('admin/category_form', ['title' => 'Edit Kategori', 'category' => $category]);
    }

    public function updateCategory(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $rules = ['nama_kategori' => "required|min_length[3]|is_unique[categories.nama_kategori,id,{$id}]"];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $nama = $this->request->getPost('nama_kategori');
        $this->categoryModel->update($id, [
            'nama_kategori' => $nama,
            'slug'          => CategoryModel::generateSlug($nama),
            'deskripsi'     => $this->request->getPost('deskripsi'),
        ]);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diupdate!');
    }

    public function deleteCategory(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            return redirect()->to('/admin/categories')->with('error', 'Kategori tidak ditemukan.');
        }
        $this->productModel->where('kategori_id', $id)->set(['kategori_id' => null])->update();
        $this->categoryModel->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus!');
    }

    // =========================================================================
    //  ORDER
    // =========================================================================
    public function orders(): string
    {
        $status  = $this->request->getGet('status');
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');
        $query   = $this->orderModel->orderBy('created_at', 'DESC');
        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }
        $query->where('DATE(created_at)', $tanggal);

        return view('admin/orders', [
            'title'   => 'Kelola Order',
            'orders'  => $query->findAll(),
            'filter'  => $status ?? 'all',
            'tanggal' => $tanggal,
        ]);
    }
    public function pollNewOrders(): \CodeIgniter\HTTP\ResponseInterface
    {
        $lastId = (int) $this->request->getGet('last_id');
        $db = \Config\Database::connect();

        $orders = $db->table('orders')
            ->where('id >', $lastId)
            ->whereIn('status', ['pending', 'dibayar'])
            ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-24 hours')))
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON($orders);
    }

    public function orderDetail(int $id): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $order = $this->orderModel->find($id);
        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Order tidak ditemukan.');
        }
        return view('admin/order_detail', [
            'title' => 'Detail Order',
            'order' => $order,
            'items' => $this->orderItemModel->where('order_id', $id)->findAll(),
        ]);
    }

    public function updateOrderStatus(int $id): \CodeIgniter\HTTP\RedirectResponse
    {
        $order = $this->orderModel->find($id);
        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Order tidak ditemukan.');
        }

        $tanggal      = $this->request->getPost('tanggal');
        $refundAction = $this->request->getPost('refund_action');

        $isCancelledByCustomer = $order['status'] === 'dibatalkan'
            && ($order['cancelled_by'] ?? '') === 'customer';

        // ── Handle refund dari customer yang cancel ──
        if ($isCancelledByCustomer && $order['refund_amount'] > 0
            && in_array($refundAction, ['refunded', 'rejected'])) {

            $updateData = ['refund_status' => $refundAction];
            if ($refundAction === 'refunded') {
                $updateData['refunded_at'] = date('Y-m-d H:i:s');
            } else {
                $updateData['rejected_at'] = date('Y-m-d H:i:s');
            }
            $this->orderModel->update($id, $updateData);

            if (!empty($order['hp'])) {
                try {
                    helper('wa');
                    $no  = normalizePhone((string)$order['hp']);
                    $rp  = 'Rp ' . number_format((float)$order['refund_amount'], 0, ',', '.');
                    $msg = $refundAction === 'refunded'
                        ? "✅ *REFUND BERHASIL*\n\nHalo *{$order['nama']}*,\nRefund pesanan *{$order['kode_order']}* sebesar *{$rp}* telah diproses.\nDana masuk 1×24 jam kerja. Terima kasih 🙏"
                        : "❌ *REFUND DITOLAK*\n\nHalo *{$order['nama']}*,\nRefund pesanan *{$order['kode_order']}* tidak dapat diproses. Hubungi kami untuk info lebih lanjut. Terima kasih 🙏";
                    kirimWA($no, $msg);
                } catch (\Throwable $e) {
                    log_message('error', 'WA refund error: ' . $e->getMessage());
                }
            }

            $rp = 'Rp ' . number_format((float)$order['refund_amount'], 0, ',', '.');
            return redirect()->to('/admin/orders/' . $id)
                ->with('success', $refundAction === 'refunded'
                    ? "Refund {$rp} berhasil diproses."
                    : 'Refund ditolak.');
        }

        if ($isCancelledByCustomer) {
            return redirect()->to('/admin/orders/' . $id)
                ->with('error', 'Tidak dapat mengubah status pesanan yang dibatalkan customer.');
        }

        // ── Update status normal ──
        $newStatus       = $this->request->getPost('status');
        $allowedStatuses = ['pending', 'dibayar', 'diproses', 'dikirim', 'selesai', 'dibatalkan'];

        if (empty($newStatus) || !in_array($newStatus, $allowedStatuses)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        if ($newStatus === 'dibatalkan' && in_array($order['status'], ['diproses', 'dikirim', 'selesai'])) {
            return redirect()->to('/admin/orders/' . $id)
                ->with('error', 'Pesanan dengan status "' . ucfirst((string)$order['status']) . '" tidak dapat dibatalkan!');
        }

        $updateData = ['status' => $newStatus];

        // Kurangi stok saat → diproses
        if ($newStatus === 'diproses' && $order['status'] !== 'diproses') {
            $items = $this->orderItemModel->where('order_id', $id)->findAll();
            foreach ($items as $item) {
                if (!empty($item['sku_id'])) {
                    $this->productSkuModel->db->table('product_skus')
                        ->where('id', $item['sku_id'])
                        ->where('stok >=', $item['qty'])
                        ->set('stok', "stok - {$item['qty']}", false)
                        ->update();
                    $this->productModel->syncPriceRange((int)$item['product_id']);
                } elseif (!empty($item['product_id'])) {
                    $sku = $this->productSkuModel->where('product_id', $item['product_id'])->first();
                    if ($sku) {
                        $this->productSkuModel->update($sku['id'], [
                            'stok' => max(0, (int)$sku['stok'] - (int)$item['qty'])
                        ]);
                        $this->productModel->syncPriceRange((int)$item['product_id']);
                    }
                }
            }
        }

        // ── Pembatalan oleh admin ──
        if ($newStatus === 'dibatalkan') {
            $reason = $this->request->getPost('cancel_reason');
            $note   = $this->request->getPost('cancel_note');

            $updateData['cancel_reason'] = $reason ?: 'Dibatalkan oleh Admin';
            $updateData['cancel_note']   = $note ?: null;
            $updateData['cancelled_at']  = date('Y-m-d H:i:s');
            $updateData['cancelled_by']  = 'admin';

            $sudahBayar = ($order['status'] === 'dibayar') || !empty($order['bukti_bayar']);
            $isCOD      = ($order['metode_pembayaran'] ?? '') === 'cod';

            $refundToken = '';
            if ($sudahBayar && !$isCOD) {
                $refundToken = bin2hex(random_bytes(16));
                $updateData['refund_status'] = 'pending_refund';
                $updateData['refund_amount'] = (int)$order['total'];
                $updateData['refund_token']  = $refundToken;
            } else {
                $updateData['refund_status'] = 'no_refund';
                $updateData['refund_amount'] = 0;
            }

            if (!empty($order['hp'])) {
                try {
                    helper('wa');
                    $no = normalizePhone((string)$order['hp']);

                    if ($sudahBayar && !$isCOD) {
                        $rp           = 'Rp ' . number_format((float)$order['total'], 0, ',', '.');
                        $linkRekening = base_url('refund/form/' . $refundToken);
                        $msg = "❌ *PESANAN DIBATALKAN*\n\n"
                             . "Halo *{$order['nama']}*,\n"
                             . "Pesanan *{$order['kode_order']}* dibatalkan oleh toko.\n"
                             . "Alasan: {$updateData['cancel_reason']}\n\n"
                             . "💰 Karena Anda sudah melakukan pembayaran sebesar *{$rp}*, "
                             . "kami akan memproses *REFUND PENUH*.\n\n"
                             . "📋 *Silakan isi data rekening Anda di link berikut agar refund dapat diproses:*\n"
                             . $linkRekening . "\n\n"
                             . "Terima kasih 🙏";
                    } else {
                        $msg = "❌ *PESANAN DIBATALKAN*\n\n"
                             . "Halo *{$order['nama']}*,\n"
                             . "Pesanan *{$order['kode_order']}* telah dibatalkan oleh toko.\n"
                             . "Alasan: {$updateData['cancel_reason']}\n\n"
                             . "Karena pembayaran belum dilakukan, tidak ada refund yang diproses.\n\n"
                             . "Terima kasih 🙏";
                    }
                    kirimWA($no, $msg);
                } catch (\Throwable $e) {
                    log_message('error', 'WA cancel admin error: ' . $e->getMessage());
                }
            }
        }

        // Handle refund action dari admin cancel yang sudah bayar
        if (!$isCancelledByCustomer && ($order['cancelled_by'] ?? '') === 'admin'
            && $order['refund_amount'] > 0
            && in_array($refundAction, ['refunded', 'rejected'])) {

            $updateData['refund_status'] = $refundAction;
            if ($refundAction === 'refunded') {
                $updateData['refunded_at'] = date('Y-m-d H:i:s');
            } else {
                $updateData['rejected_at'] = date('Y-m-d H:i:s');
            }

            if (!empty($order['hp'])) {
                try {
                    helper('wa');
                    $no  = normalizePhone((string)$order['hp']);
                    $rp  = 'Rp ' . number_format((float)$order['refund_amount'], 0, ',', '.');
                    $msg = $refundAction === 'refunded'
                        ? "✅ *REFUND BERHASIL*\n\nHalo *{$order['nama']}*,\nRefund pesanan *{$order['kode_order']}* sebesar *{$rp}* telah diproses.\nDana masuk 1×24 jam kerja. Terima kasih 🙏"
                        : "❌ *REFUND DITOLAK*\n\nHalo *{$order['nama']}*,\nRefund pesanan *{$order['kode_order']}* tidak dapat diproses. Hubungi kami untuk info lebih lanjut. Terima kasih 🙏";
                    kirimWA($no, $msg);
                } catch (\Throwable $e) {
                    log_message('error', 'WA refund admin-cancel error: ' . $e->getMessage());
                }
            }
        }

        $this->orderModel->update($id, $updateData);

        if ($tanggal && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $tanggal = null;
        }

        if (($updateData['refund_status'] ?? '') === 'pending_refund') {
            return redirect()->to('/admin/orders/' . $id)
                ->with('warning', '⚠️ Pesanan dibatalkan. Customer sudah bayar — segera proses REFUND!');
        }

        if (in_array($refundAction ?? '', ['refunded', 'rejected'])) {
            $rp = 'Rp ' . number_format((float)$order['refund_amount'], 0, ',', '.');
            return redirect()->to('/admin/orders/' . $id)
                ->with('success', $refundAction === 'refunded'
                    ? "Refund {$rp} berhasil diproses."
                    : 'Refund ditolak.');
        }

        return redirect()->to('/admin/orders' . ($tanggal ? '?tanggal=' . $tanggal : ''))
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }

    // =========================================================================
    //  PRIVATE HELPERS
    // =========================================================================

    /**
     * @return array<string>|string
     */
    private function uploadGambarFiles(int $maxFiles = 20): array|string
    {
        $files      = $this->request->getFileMultiple('gambar');
        $validFiles = [];
        $errorFiles = [];

        if (!empty($files)) {
            foreach ($files as $file) {
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $validFiles[] = $file;
                } elseif ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                    $errorFiles[] = $file->getClientName() . ' (Error: ' . $file->getErrorString() . ')';
                }
            }
        }

        if (!empty($errorFiles)) {
            return 'Gagal upload: ' . implode(', ', $errorFiles) . '. Cek ukuran file (maks 2MB/foto) dan format (JPG/PNG/WEBP).';
        }

        if (empty($validFiles)) {
            return [];
        }

        if (count($validFiles) > $maxFiles) {
            return "Maksimal {$maxFiles} foto yang dapat diupload sekaligus.";
        }

        $uploadPath = FCPATH . 'uploads/products/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $names = [];
        foreach ($validFiles as $file) {
            $newName = $file->getRandomName();
            if ($file->move($uploadPath, $newName)) {
                $names[] = $newName;
            } else {
                return 'Gagal memindahkan file ke server. Cek permission folder uploads/products/';
            }
        }
        return $names;
    }

    private function saveVariantsAndSkus(int $productId): void
    {
        $options = $this->request->getPost('options') ?? [];
        if (empty($options)) {
            return;
        }

        foreach ($options as $sort => $opt) {
            $optName = trim($opt['name'] ?? '');
            if (!$optName) {
                continue;
            }

            $optionId = $this->variantOptionModel->insert([
                'product_id'  => $productId,
                'option_name' => $optName,
                'sort_order'  => (int)$sort,
            ]);

            $values = $opt['values'] ?? [];
            foreach ($values as $valSort => $val) {
                $val = trim($val);
                if ($val === '') {
                    continue;
                }
                $this->variantOptionValueModel->insert([
                    'variant_option_id' => $optionId,
                    'value'             => $val,
                    'sort_order'        => (int)$valSort,
                ]);
            }
        }

        $skus       = $this->request->getPost('skus') ?? [];
        $uploadPath = FCPATH . 'uploads/products/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $allFiles   = $this->request->getFiles();
        $skuFileMap = [];

        if (!empty($allFiles['sku_gambar']) && is_array($allFiles['sku_gambar'])) {
            foreach ($allFiles['sku_gambar'] as $skuCode => $fileObj) {
                if ($fileObj && $fileObj->isValid() && !$fileObj->hasMoved()) {
                    $skuFileMap[(string)$skuCode] = $fileObj;
                }
            }
        }

        foreach ($skus as $skuCode => $skuData) {
            $combination = $skuData['combination'] ?? '';
            if (empty($combination)) {
                continue;
            }

            $comboArr = json_decode($combination, true);
            if (!is_array($comboArr)) {
                continue;
            }

            $skuGambarName = null;
            $skuCodeStr    = (string)$skuCode;

            if (!empty($skuFileMap[$skuCodeStr])) {
                $fileObj = $skuFileMap[$skuCodeStr];
                $newName = $fileObj->getRandomName();
                if ($fileObj->move($uploadPath, $newName)) {
                    $skuGambarName = $newName;
                }
            }

            if (!$skuGambarName && !empty($skuData['gambar_existing'])) {
                $skuGambarName = $skuData['gambar_existing'];
            }

            $this->productSkuModel->insert([
                'product_id'          => $productId,
                'sku_code'            => $skuCodeStr,
                'variant_combination' => $combination,
                'harga'               => (float)($skuData['harga'] ?? 0),
                'stok'                => (int)($skuData['stok'] ?? 0),
                'is_active'           => isset($skuData['is_active']) ? 1 : 0,
                'gambar'              => $skuGambarName,
            ]);
        }
    }

    private function savePromotionTargets(int $promoId): void
    {
        $targetType = $this->request->getPost('target_type') ?? 'all';
        $targetIds  = $this->request->getPost('target_ids') ?? [];

        if ($targetType === 'all') {
            $this->promotionTargetModel->insert([
                'promotion_id' => $promoId,
                'target_type'  => 'all',
                'target_id'    => 0,
            ]);
        } else {
            foreach ($targetIds as $tid) {
                $tid = (int)$tid;
                if ($tid <= 0) {
                    continue;
                }
                $this->promotionTargetModel->insert([
                    'promotion_id' => $promoId,
                    'target_type'  => $targetType,
                    'target_id'    => $tid,
                ]);
            }
        }
    }

    // =========================================================================
    //  CHAT
    // =========================================================================
    public function chatList(): string
    {
        $chats       = $this->chatModel->getListForAdmin();
        $unreadCount = $this->chatModel->countUnreadAdmin();

        return view('admin/chat_list', [
            'title'       => 'Chat Pelanggan',
            'chats'       => $chats,
            'unreadCount' => $unreadCount,
        ]);
    }

    public function chatDetail(int $chatId): string|\CodeIgniter\HTTP\RedirectResponse
    {
        $chat = $this->chatModel->find($chatId);
        if (!$chat) {
            return redirect()->to('/admin/chat');
        }

        $messages = $this->msgModel->getMessages($chatId);
        $this->chatModel->markReadAdmin($chatId);

        return view('admin/chat_detail', [
            'title'    => 'Chat Pelanggan',
            'chat'     => $chat,
            'messages' => $messages,
            'orderId'  => $chat['order_id'] ?? null,
        ]);
    }

    public function chatSend(): \CodeIgniter\HTTP\ResponseInterface
    {
        $chatId = (int) $this->request->getPost('chat_id');
        $pesan  = trim($this->request->getPost('pesan') ?? '');

        if (!$chatId) {
            return $this->response->setJSON(['success' => false]);
        }

        $mediaName = null;
        $mediaType = null;

        $file = $this->request->getFile('media');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $result = $this->handleChatMediaUpload($file);
            if (!$result['success']) {
                return $this->response->setJSON(['success' => false, 'message' => $result['message']]);
            }
            $mediaName = $result['filename'];
            $mediaType = $result['type'];
        }

        if (!$pesan && !$mediaName) {
            return $this->response->setJSON(['success' => false]);
        }

        $id = $this->msgModel->insert([
            'chat_id'    => $chatId,
            'sender'     => 'admin',
            'pesan'      => $pesan,
            'media'      => $mediaName,
            'media_type' => $mediaType,
        ]);

        $this->chatModel->updateLastMessage($chatId, 'admin');

        $msg = $this->msgModel->find($id);
        return $this->response->setJSON(['success' => true, 'message' => $msg]);
    }

    /**
     * @param \CodeIgniter\HTTP\Files\UploadedFile $file
     * @return array{success: bool, filename?: string, type?: string, message?: string}
     */
    private function handleChatMediaUpload(\CodeIgniter\HTTP\Files\UploadedFile $file): array
    {
        $allowedImg = ['jpg','jpeg','png','webp','gif'];
        $allowedVid = ['mp4','mov','webm'];
        $ext        = strtolower($file->getExtension());

        if (in_array($ext, $allowedImg)) {
            $type = 'image';
            $max  = 5 * 1024 * 1024;
        } elseif (in_array($ext, $allowedVid)) {
            $type = 'video';
            $max  = 30 * 1024 * 1024;
        } else {
            return ['success' => false, 'message' => 'Format tidak didukung.'];
        }

        if ($file->getSize() > $max) {
            return ['success' => false, 'message' => 'File terlalu besar.'];
        }

        $uploadPath = FCPATH . 'uploads/chat/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $newName = uniqid('chat_', true) . '.' . $ext;
        $file->move($uploadPath, $newName);

        return ['success' => true, 'filename' => $newName, 'type' => $type];
    }

    public function chatPoll(int $chatId): \CodeIgniter\HTTP\ResponseInterface
    {
        $lastId   = (int) $this->request->getGet('last_id');
        $messages = $this->msgModel
                        ->where('chat_id', $chatId)
                        ->where('id >', $lastId)
                        ->orderBy('id', 'ASC')
                        ->findAll();

        return $this->response->setJSON($messages);
    }

    public function chatUnreadCount(): \CodeIgniter\HTTP\ResponseInterface
    {
        return $this->response->setJSON([
            'count' => $this->chatModel->countUnreadAdmin(),
        ]);
    }
}
