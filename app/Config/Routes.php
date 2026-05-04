<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', function () {
    return redirect()->to('/shop');
});

// ─────────────────────────────────────────────
//  Auth Customer
// ─────────────────────────────────────────────
$routes->get('login', 'Auth::login');
$routes->post('login/process', 'Auth::loginProcess');
$routes->get('register', 'Auth::register');
$routes->post('register/process', 'Auth::registerProcess');
$routes->get('lupa-password', 'Auth::lupaPassword');
$routes->post('lupa-password/process', 'Auth::lupaPasswordProcess');
$routes->get('reset-password/(:segment)', 'Auth::resetPassword/$1');
$routes->post('reset-password/process', 'Auth::resetPasswordProcess');
$routes->get('logout', 'Auth::logout');

// ─────────────────────────────────────────────
//  API Publik
// ─────────────────────────────────────────────
$routes->get('api/sku-list', 'Api::skuList');
$routes->get('api/sku-info', 'Api::skuInfo');
$routes->post('api/sku-info', 'Api::skuInfo');
$routes->get('api/variant-options/(:num)', 'Api::skuList');
$routes->get('csrf-token', 'Shop::csrfToken');

// ─────────────────────────────────────────────
//  Shop Publik
// ─────────────────────────────────────────────
$routes->get('shop', 'Shop::index');
$routes->get('shop/detail/(:num)', 'Shop::detail/$1');
$routes->get('shop/kategori/(:segment)', 'Shop::kategori/$1');
$routes->get('shop/filter-ajax', 'Shop::filterAjax');
$routes->get('shop/reviews/(:num)', 'Shop::getReviews/$1');
$routes->get('shop/product/(:num)', 'Shop::getProduct/$1');
$routes->get('refund/form/(:segment)', 'Refund::form/$1');
$routes->post('refund/submit/(:segment)', 'Refund::submit/$1');

// ─────────────────────────────────────────────
//  Shop — Customer Login Required
// ─────────────────────────────────────────────
$routes->group('', ['filter' => 'authCustomer'], function ($routes) {

    // Profil Customer
    $routes->get('shop/profil', 'Shop::profil');
    $routes->post('shop/profil/update', 'Shop::updateProfil');
    $routes->post('shop/profil/ganti-password', 'Shop::gantiPassword');
    $routes->post('shop/profil/upload-foto', 'Shop::uploadFotoProfil');
    $routes->get('shop/riwayat', 'Shop::riwayat');
    $routes->get('shop/riwayat/detail/(:num)', 'Shop::detailPesanan/$1');
    $routes->get('shop/cek-riwayat', 'Shop::cekRiwayat');
    $routes->post('shop/cek-riwayat', 'Shop::cekRiwayat');

    // Chat customer
    $routes->get('chat', 'Chat::index');
    $routes->post('chat/send', 'Chat::send');
    $routes->get('chat/unread-count', 'Chat::unreadCount');
    $routes->get('chat/poll/(:num)', 'Chat::poll/$1');
    $routes->get('chat/order/(:num)', 'Chat::index/$1');

    // Wishlist
    $routes->post('wishlist/toggle', 'Wishlist::toggle');
    $routes->get('wishlist', 'Wishlist::index');
    $routes->get('wishlist/my-list', 'Wishlist::myList');

    // Cart & Checkout
    $routes->post('shop/add/(:num)', 'Shop::addToCart/$1');
    $routes->get('shop/cart', 'Shop::cart');
    $routes->get('shop/cart/increase/(:num)', 'Shop::increaseCart/$1');
    $routes->get('shop/cart/decrease/(:num)', 'Shop::decreaseCart/$1');
    $routes->get('shop/remove/(:num)', 'Shop::removeFromCart/$1');
    $routes->get('shop/clear-cart', 'Shop::clearCart');
    $routes->get('shop/cart/count', 'Shop::cartCount');
    $routes->post('shop/cart/update/(:num)', 'Shop::updateCartItem/$1');
    $routes->get('shop/beli-langsung/(:num)', 'Shop::beliLangsung/$1');
    $routes->post('shop/beli-langsung/(:num)', 'Shop::beliLangsung/$1');
    $routes->get('shop/checkout', 'Shop::checkout');
    $routes->post('shop/order', 'Shop::order');
    $routes->get('shop/payment/(:any)', 'Shop::payment/$1');
    $routes->post('shop/confirm-payment/(:any)', 'Shop::confirmPayment/$1');
    $routes->get('shop/success/(:any)', 'Shop::success/$1');

    // Rating & Pesanan
    $routes->post('shop/submit-rating', 'Shop::submitRating');
    $routes->post('shop/submit-batch-rating', 'Shop::submitBatchRating');
    $routes->post('shop/konfirmasi-terima/(:num)', 'Shop::konfirmasiTerima/$1');
    $routes->post('shop/batalkan-pesanan/(:num)', 'Shop::batalkanPesanan/$1');
    $routes->post('shop/submit-rekening-refund/(:num)', 'Shop::submitRekeningRefund/$1');
});

// ─────────────────────────────────────────────
//  Admin Login
// ─────────────────────────────────────────────
$routes->get('admin/login', 'AuthAdmin::login');
$routes->post('admin/login/process', 'AuthAdmin::loginProcess');
$routes->get('admin/logout', 'AuthAdmin::logout');

// ─────────────────────────────────────────────
//  Admin — Auth Required
// ─────────────────────────────────────────────
$routes->group('admin', ['filter' => 'authAdmin'], function ($routes) {

    // Dashboard
    $routes->get('/', 'Admin::index');

    // Produk
    $routes->get('products', 'Admin::products');
    $routes->get('products/create', 'Admin::createProduct');
    $routes->post('products/store', 'Admin::storeProduct');
    $routes->get('products/edit/(:num)', 'Admin::editProduct/$1');
    $routes->post('products/update/(:num)', 'Admin::updateProduct/$1');
    $routes->get('products/delete/(:num)', 'Admin::deleteProduct/$1');

    // Kategori
    $routes->get('categories', 'Admin::categories');
    $routes->get('categories/create', 'Admin::createCategory');
    $routes->post('categories/store', 'Admin::storeCategory');
    $routes->get('categories/edit/(:num)', 'Admin::editCategory/$1');
    $routes->post('categories/update/(:num)', 'Admin::updateCategory/$1');
    $routes->get('categories/delete/(:num)', 'Admin::deleteCategory/$1');

    // Promo
    $routes->get('promotions', 'Admin::promotions');
    $routes->get('promotions/create', 'Admin::createPromotion');
    $routes->post('promotions/store', 'Admin::storePromotion');
    $routes->get('promotions/edit/(:num)', 'Admin::editPromotion/$1');
    $routes->post('promotions/update/(:num)', 'Admin::updatePromotion/$1');
    $routes->get('promotions/delete/(:num)', 'Admin::deletePromotion/$1');
    $routes->post('promotions/toggle/(:num)', 'Admin::togglePromotion/$1');

    // Orders
    $routes->get('orders/poll-new', 'Admin::pollNewOrders');   // spesifik DULU
    $routes->get('orders', 'Admin::orders');
    $routes->get('orders/(:num)', 'Admin::orderDetail/$1');
    $routes->post('orders/status/(:num)', 'Admin::updateOrderStatus/$1');

    // Chat admin — spesifik sebelum greedy
    $routes->get('chat/unread-count', 'Admin::chatUnreadCount');
    $routes->post('chat/send', 'Admin::chatSend');
    $routes->get('chat/poll/(:num)', 'Admin::chatPoll/$1');
    $routes->get('chat', 'Admin::chatList');
    $routes->get('chat/(:num)', 'Admin::chatDetail/$1');   // greedy TERAKHIR

    // ── Laporan — controller Laporan, bukan Admin ──────────────────────────
    // PENTING: gunakan namespace penuh agar CI4 tidak salah resolve controller
    $routes->get('laporan/harian', 'Laporan::harian');
    $routes->get('laporan/bulanan', 'Laporan::bulanan');

    // Export PDF — pakai controller Laporan
    // harian: /admin/laporan/export-pdf?bulan=X&tahun=Y
    $routes->get('laporan/export-pdf', 'Laporan::exportPdf');
    // bulanan: /admin/laporan/export-pdf-bulanan?tahun=Y
    $routes->get('laporan/export-pdf-bulanan', 'Laporan::exportPdfBulanan');
});
