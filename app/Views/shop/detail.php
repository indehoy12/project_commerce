<?php $this->extend('layouts/shop') ?>
<?php $this->section('content') ?>

<?php
$images         = \App\Models\ProductModel::decodeGambar($product['gambar'] ?? '');
$hasVariant     = (int)($product['has_variant'] ?? 0);
$variantOptions = $variantOptions ?? [];
$skus           = $skus ?? [];
$skusJson       = json_encode(array_map(function ($s) {
    return [
        'id'                  => (int)$s['id'],
        'sku_code'            => $s['sku_code'],
        'variant_combination' => json_decode($s['variant_combination'], true) ?? [],
        'harga'               => (float)($s['harga_diskon'] ?? $s['harga']),
        'harga_asli'          => (float)($s['harga_asal'] ?? $s['harga_asli'] ?? $s['harga']),
        'persen_diskon'       => (float)($s['persen_diskon'] ?? 0),
        'stok'                => (int)$s['stok'],
        'gambar'              => !empty($s['gambar']) ? base_url('uploads/products/'.$s['gambar']) : null,
        'is_active'           => (int)$s['is_active'],
    ];
}, $skus));
$hargaTampil     = (float)($product['harga'] ?? 0);
$hargaAsliTampil = (float)($product['harga_asli'] ?? $hargaTampil);
$hasDiskon       = !empty($product['discount_active']) && $hargaAsliTampil > $hargaTampil;
$persenDiskon    = (float)($product['persen_diskon'] ?? 0);
$hematNominal    = $hasDiskon ? ($hargaAsliTampil - $hargaTampil) : 0;
$minPrice        = (float)($product['min_price'] ?? 0);
$maxPrice        = (float)($product['max_price'] ?? 0);
$rating          = min(5, max(0, (int)round((float)($product['rating'] ?? 0))));
?>

<style>
/* ── DETAIL PAGE — selaras dengan White Luxury Theme ── */
.det-wrap   { padding: 32px 0 80px; }
.det-bc     { display:flex;align-items:center;gap:7px;flex-wrap:wrap;
              font-size:12px;color:var(--muted);margin-bottom:28px; }
.det-bc a   { color:var(--muted);text-decoration:none;transition:color var(--t); }
.det-bc a:hover { color:var(--gold-dk); }
.det-bc span { color:var(--ink);font-weight:500; }
.det-bc i   { font-size:9px;color:var(--stone); }

/* Gallery */
.gal-main   { background:var(--c-100);border-radius:var(--r-lg);
              border:1px solid var(--smoke);overflow:hidden;position:relative; }
.gal-img    { width:100%;height:420px;object-fit:cover;transition:opacity .22s;display:block; }
.gal-ph     { width:100%;height:420px;background:var(--c-100);
              display:flex;align-items:center;justify-content:center;
              font-size:80px;color:var(--stone); }
.gal-arrow  { position:absolute;top:50%;transform:translateY(-50%);
              background:var(--white);border:1px solid var(--smoke);border-radius:50%;
              width:34px;height:34px;display:flex;align-items:center;justify-content:center;
              font-size:14px;cursor:pointer;z-index:3;
              box-shadow:var(--sh-sm);transition:background var(--t),border-color var(--t); }
.gal-arrow:hover { background:var(--ink-dk);border-color:var(--ink-dk);color:var(--white); }
.gal-arrow.prev { left:12px; }
.gal-arrow.next { right:12px; }
.gal-count  { position:absolute;bottom:10px;right:12px;
              background:rgba(28,26,22,.65);color:rgba(255,255,255,.85);
              font-size:10px;font-weight:600;padding:3px 10px;
              border-radius:20px;backdrop-filter:blur(4px);letter-spacing:.5px; }
.gal-stok   { position:absolute;top:12px;left:12px;
              padding:4px 12px;border-radius:var(--r-xs);
              font-size:10px;font-weight:700;letter-spacing:.8px;text-transform:uppercase; }
.gal-stok.ada   { background:rgba(46,125,50,.9);color:#fff; }
.gal-stok.habis { background:rgba(198,40,40,.9);color:#fff; }
.gal-wish   { position:absolute;top:12px;right:12px;
              width:34px;height:34px;background:var(--white);
              border:1px solid var(--smoke);border-radius:50%;
              display:flex;align-items:center;justify-content:center;
              font-size:16px;cursor:pointer;box-shadow:var(--sh-xs);
              transition:transform .22s var(--spring),box-shadow .22s; }
.gal-wish:hover { transform:scale(1.14);box-shadow:var(--sh-sm); }
.gal-thumbs { display:flex;gap:8px;flex-wrap:wrap;margin-top:10px; }
.gal-thumb  { width:66px;height:66px;border-radius:var(--r-sm);object-fit:cover;
              border:1px solid var(--smoke);cursor:pointer;
              transition:border-color .2s,transform .2s; }
.gal-thumb:hover { transform:scale(1.04); }
.gal-thumb.active { border-color:var(--gold);box-shadow:0 0 0 2px rgba(184,150,62,.18); }

/* Info card */
.info-card  { background:var(--white);border:1px solid var(--smoke);
              border-radius:var(--r-lg);padding:30px; }
.info-cat   { font-size:9px;font-weight:700;letter-spacing:2.5px;
              text-transform:uppercase;color:var(--gold);margin-bottom:12px;display:block; }
.info-name  { font-family:var(--ff-display,serif);font-size:2rem;
              font-weight:600;color:var(--ink-dk);line-height:1.2;margin-bottom:14px; }
.info-divider { border:none;border-top:1px solid var(--smoke);margin:20px 0; }

/* Price */
.price-orig { font-size:12px;color:var(--muted);text-decoration:line-through;margin-bottom:3px; }
.price-curr { font-family:var(--ff-display,serif);font-size:2rem;font-weight:600;color:var(--ink-dk); }
.price-curr.disc { color:#C62828; }
.price-range-lbl { font-size:12px;color:var(--muted);margin-top:4px; }
.price-badge { display:inline-block;font-size:9px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;
               color:var(--gold-dk);background:var(--gold-pale);padding:3px 10px;border-radius:var(--r-xs);margin-top:5px; }
.promo-tag  { display:inline-flex;align-items:center;gap:7px;
              background:var(--gold-pale);border:1px solid rgba(184,150,62,.25);
              color:var(--gold-dk);border-radius:var(--r-xs);
              padding:4px 12px;font-size:11px;font-weight:700;margin-bottom:14px; }

/* Rating */
.rating-row { display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:16px; }
.rating-stars { color:var(--gold);font-size:15px;letter-spacing:1.5px; }
.rating-count { font-size:12px;color:var(--muted);cursor:pointer;transition:color var(--t); }
.rating-count:hover { color:var(--gold-dk); }
.rating-btn { border:none;background:none;color:var(--gold-dk);font-size:12px;
              font-weight:600;cursor:pointer;padding:0;transition:opacity var(--t); }
.rating-btn:hover { opacity:.75; }
.sold-lbl { font-size:12px;color:var(--muted); }

/* Variant */
.var-section { margin-bottom:18px; }
.var-group   { margin-bottom:12px; }
.var-label   { font-size:10px;font-weight:700;letter-spacing:2px;
               text-transform:uppercase;color:var(--muted);margin-bottom:8px; }
.var-label span { color:var(--gold-dk);text-transform:none;letter-spacing:0;font-size:12px; }
.var-opts    { display:flex;flex-wrap:wrap;gap:7px; }
.var-btn     { border:1px solid var(--smoke);background:var(--white);
               border-radius:var(--r-xs);padding:6px 14px;
               font-size:12px;font-weight:500;cursor:pointer;color:var(--ink-lt);
               font-family:var(--ff-body,sans-serif);
               transition:border-color .2s,color .2s,background .2s; }
.var-btn:hover   { border-color:var(--gold);color:var(--gold-dk); }
.var-btn.selected { border-color:var(--ink-dk);background:var(--ink-dk);color:var(--white); }
.var-alert   { font-size:12px;color:#C62828;margin-top:8px;display:none;
               background:#FEF2F2;padding:8px 12px;border-radius:var(--r-xs);border:1px solid #FECACA; }

/* Stok info */
.stok-info   { display:flex;align-items:center;gap:9px;padding:12px 16px;
               border-radius:var(--r-sm);margin-bottom:20px;font-size:13px;font-weight:500; }
.stok-info.ada   { background:#F0FDF4;color:#166534;border:1px solid #BBF7D0; }
.stok-info.habis { background:#FEF2F2;color:#991B1B;border:1px solid #FECACA; }

/* Qty */
.qty-sec  { margin-bottom:18px; }
.qty-lbl  { font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:10px; }
.qty-ctrl { display:inline-flex;align-items:center;gap:10px;
            border:1px solid var(--smoke);border-radius:var(--r-xs);padding:5px 12px; }
.qty-btn2 { width:26px;height:26px;border:none;border-radius:3px;
            background:var(--c-100);color:var(--ink);font-weight:600;font-size:15px;
            cursor:pointer;font-family:var(--ff-body,sans-serif);transition:background var(--t); }
.qty-btn2:hover { background:var(--smoke); }
.qty-val  { font-size:15px;font-weight:600;min-width:32px;text-align:center;color:var(--ink-dk); }

/* Action buttons — selaras dengan tema */
.act-btns { display:flex;gap:10px;margin-bottom:14px; }
.btn-act-cart { flex:1;border:1px solid var(--smoke);border-radius:var(--r-xs);
                padding:13px 16px;font-weight:600;font-size:14px;
                cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;
                background:var(--white);color:var(--ink);
                font-family:var(--ff-body,sans-serif);
                transition:background var(--t),border-color var(--t),transform .18s; }
.btn-act-cart:hover { background:var(--c-50);border-color:var(--stone);transform:translateY(-1px); }
.btn-act-buy  { flex:1;border:none;border-radius:var(--r-xs);
                padding:13px 16px;font-weight:600;font-size:14px;
                cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;
                background:var(--ink-dk);color:var(--white);
                font-family:var(--ff-body,sans-serif);
                transition:background var(--t),transform .18s;box-shadow:var(--sh-sm); }
.btn-act-buy:hover { background:var(--c-800);transform:translateY(-1px); }
.btn-act-cart:disabled,.btn-act-buy:disabled { opacity:.28;cursor:not-allowed;transform:none; }
.btn-back  { display:inline-flex;align-items:center;gap:7px;
             padding:11px 20px;border:1px solid var(--smoke);
             border-radius:var(--r-xs);color:var(--ink-lt);background:var(--white);
             text-decoration:none;font-size:13px;font-weight:500;
             transition:border-color var(--t),color var(--t),background var(--t); }
.btn-back:hover { border-color:var(--stone);color:var(--ink);background:var(--c-50); }

/* Features list */
.feat-list { display:flex;flex-direction:column;gap:10px;margin-bottom:24px; }
.feat-item { display:flex;align-items:center;gap:12px;font-size:13px;color:var(--ink-lt); }
.feat-icon { width:30px;height:30px;background:var(--gold-pale);border-radius:var(--r-xs);
             display:flex;align-items:center;justify-content:center;
             font-size:13px;flex-shrink:0;color:var(--gold-dk); }

/* Rekomendasi */
.rec-card { background:var(--white);border:1px solid var(--smoke);
            border-radius:var(--r-md);overflow:hidden;
            transition:border-color var(--t),box-shadow var(--t),transform var(--t);height:100%; }
.rec-card:hover { border-color:var(--stone);box-shadow:var(--sh-lg);transform:translateY(-4px); }
.rec-img  { width:100%;height:180px;object-fit:cover;transition:transform .5s var(--ease); }
.rec-card:hover .rec-img { transform:scale(1.04); }
.rec-ph   { width:100%;height:180px;background:var(--c-100);
            display:flex;align-items:center;justify-content:center;font-size:44px;color:var(--stone); }
.rec-body { padding:13px; }
.rec-cat  { font-size:9px;font-weight:700;letter-spacing:2px;text-transform:uppercase;
            color:var(--gold);margin-bottom:6px; }
.rec-name { font-size:13px;font-weight:500;color:var(--ink-dk);margin-bottom:6px;line-height:1.4; }
.rec-price{ font-family:var(--ff-display,serif);font-size:1rem;font-weight:600;color:var(--ink-dk); }
.rec-foot { padding:0 13px 13px; }
.rec-btn  { display:block;text-align:center;padding:8px;
            border:1px solid var(--smoke);border-radius:var(--r-xs);
            color:var(--ink-lt);background:var(--white);
            font-size:12px;font-weight:500;text-decoration:none;
            transition:border-color var(--t),color var(--t),background var(--t); }
.rec-btn:hover { border-color:var(--gold);color:var(--gold-dk);background:var(--gold-pale); }

/* ── MODAL RATING & ULASAN — selaras layout ── */
.modal-content {
    border-radius:22px !important;
    border:1px solid var(--smoke) !important;
    overflow:hidden;
    font-family:var(--ff-body,sans-serif);
}
.modal-header {
    background:var(--c-50);
    border-bottom:1px solid var(--smoke) !important;
    padding:16px 22px !important;
}
.modal-title {
    font-family:var(--ff-display,serif) !important;
    font-size:1.2rem !important;
    font-weight:700 !important;
    color:var(--ink-dk) !important;
}
.modal-body { padding:22px !important; }
.modal-footer {
    border-top:1px solid var(--smoke) !important;
    padding:14px 22px !important;
    background:var(--c-50);
}

/* Star input */
.star-input-wrap { display:flex;gap:4px;margin-bottom:14px; }
.star-input { font-size:32px;cursor:pointer;color:var(--smoke);
              transition:color .15s,transform .1s;line-height:1; }
.star-input:hover,.star-input.lit { color:var(--gold); }
.star-input:hover { transform:scale(1.15); }

/* Review textarea */
.review-textarea {
    width:100%;border:1px solid var(--smoke);border-radius:var(--r-sm);
    padding:10px 14px;font-size:13px;font-family:var(--ff-body,sans-serif);
    color:var(--ink-dk);resize:none;outline:none;
    transition:border-color .2s;background:var(--white);
}
.review-textarea:focus { border-color:var(--gold); }

/* Submit rating button */
.btn-submit-rating {
    width:100%;padding:12px;background:var(--ink-dk);color:var(--white);
    border:none;border-radius:var(--r-xs);font-weight:700;font-size:13px;
    cursor:pointer;font-family:var(--ff-body,sans-serif);letter-spacing:.4px;
    transition:background var(--t),transform .18s;
}
.btn-submit-rating:hover { background:var(--c-800);transform:translateY(-1px); }

/* Review item */
.review-item { padding:12px 0;border-bottom:1px solid var(--smoke); }
.review-item:last-child { border-bottom:none;padding-bottom:0; }
.review-stars { color:var(--gold);font-size:14px;letter-spacing:1px;margin-bottom:5px; }
.review-text { font-size:13px;color:var(--ink-lt);line-height:1.6;margin-bottom:4px; }
.review-author { font-size:11px;color:var(--muted);font-weight:600; }

@media(max-width:768px) {
    .gal-img,.gal-ph { height:300px; }
    .info-card { padding:20px; }
    .info-name { font-size:1.5rem; }
    .act-btns  { flex-direction:column; }
}
@media(max-width:576px) {
    .gal-img,.gal-ph { height:220px; }
    .info-card { padding:16px; }
    .info-name { font-size:1.3rem; }
}
</style>

<div class="container det-wrap">

    <!-- Breadcrumb -->
    <div class="det-bc">
        <a href="/shop"><i class="bi bi-house-door"></i> Beranda</a>
        <i class="bi bi-chevron-right"></i>
        <?php if (!empty($product['nama_kategori'])): ?>
            <a href="/shop/kategori/<?= urlencode($product['slug_kategori'] ?? '') ?>"><?= esc($product['nama_kategori']) ?></a>
            <i class="bi bi-chevron-right"></i>
        <?php endif; ?>
        <span><?= esc($product['nama_produk']) ?></span>
    </div>

    <div class="row g-4">

        <!-- GALERI -->
        <div class="col-md-5">
            <div class="gal-main">
                <?php if (!empty($images)): ?>
                    <img src="/uploads/products/<?= esc($images[0]) ?>"
                         id="galleryMainImg" class="gal-img"
                         alt="<?= esc($product['nama_produk']) ?>"
                         onerror="this.src='/assets/img/placeholder.jpg'">
                    <?php if (count($images) > 1): ?>
                        <button class="gal-arrow prev" onclick="galleryNav(-1)"><i class="bi bi-chevron-left"></i></button>
                        <button class="gal-arrow next" onclick="galleryNav(1)"><i class="bi bi-chevron-right"></i></button>
                        <div class="gal-count" id="photoCount">1 / <?= count($images) ?></div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="gal-ph">◻</div>
                <?php endif; ?>
                <span id="stokBadge" class="gal-stok <?= $product['stok'] > 0 ? 'ada' : 'habis' ?>">
                    <?= $product['stok'] > 0 ? 'Tersedia' : 'Stok Habis' ?>
                </span>
                <!-- toggleWishlist() tersedia global dari layouts/shop.php -->
                <button class="gal-wish" id="wishBtn" onclick="toggleWishlist(this,<?= $product['id'] ?>)">♡</button>
            </div>

            <?php if (count($images) > 1): ?>
            <div class="gal-thumbs">
                <?php foreach ($images as $idx => $img): ?>
                <img src="/uploads/products/<?= esc($img) ?>"
                     class="gal-thumb <?= $idx === 0 ? 'active' : '' ?>"
                     id="thumb-<?= $idx ?>"
                     onclick="gallerySelect(<?= $idx ?>)"
                     onerror="this.style.display='none'">
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- INFO -->
        <div class="col-md-7">
            <div class="info-card">

                <?php if (!empty($product['nama_kategori'])): ?>
                    <span class="info-cat"><?= esc($product['nama_kategori']) ?></span>
                <?php endif; ?>

                <h1 class="info-name"><?= esc($product['nama_produk']) ?></h1>

                <!-- Rating row -->
                <div class="rating-row">
                    <span class="rating-stars"><?= str_repeat('★', $rating).str_repeat('☆', 5 - $rating) ?></span>
                    <span class="rating-count" onclick="showReviewsModal(<?= $product['id'] ?>,'<?= esc(addslashes($product['nama_produk'])) ?>')">
                        (<?= number_format($product['jumlah_ulasan'] ?? 0) ?> ulasan)
                    </span>
                    <button class="rating-btn" onclick="showRatingModal(<?= $product['id'] ?>,'<?= esc(addslashes($product['nama_produk'])) ?>')">
                        <i class="bi bi-star"></i> Beri Rating
                    </button>
                    <span class="sold-lbl"><?= number_format($product['terjual'] ?? 0) ?> terjual</span>
                </div>

                <!-- Promo tag -->
                <?php if ($hasDiskon && $persenDiskon > 0): ?>
                <div class="promo-tag">
                    <i class="bi bi-tag"></i>
                    <?= esc($product['promo']['nama_promo'] ?? 'Promo Aktif') ?>
                    <span style="background:var(--gold-dk);color:var(--white);padding:1px 7px;border-radius:3px;font-size:10px">
                        −<?= round($persenDiskon) ?>%
                    </span>
                </div>
                <?php endif; ?>

                <!-- Harga -->
                <div id="priceBox" style="margin-bottom:18px">
                    <?php if ($hasVariant): ?>
                        <div id="priceOriginalWrap" style="<?= $hasDiskon ? '' : 'display:none' ?>">
                            <div class="price-orig" id="priceOriginal">
                                Rp <?= number_format($hargaAsliTampil, 0, ',', '.') ?><?= !empty($product['satuan']) ? '/'.esc($product['satuan']) : '' ?>
                            </div>
                        </div>
                        <div class="price-curr <?= $hasDiskon ? 'disc' : '' ?>" id="displayHarga">
                            Rp <?= number_format($hargaTampil, 0, ',', '.') ?>
                            <?php if ($maxPrice > $minPrice && $maxPrice > 0): ?>
                                &ndash; Rp <?= number_format($maxPrice, 0, ',', '.') ?>
                            <?php endif; ?>
                            <?php if (!empty($product['satuan'])): ?>
                                <small style="font-size:1rem;font-weight:400;color:var(--muted);font-family:var(--ff-body,sans-serif)">/<?= esc($product['satuan']) ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="price-range-lbl" id="priceRangeLabel">Pilih variant untuk melihat harga pasti</div>
                        <?php if ($hasDiskon && $hematNominal > 0): ?>
                            <div id="hematWrap"><span class="price-badge">HEMAT Rp <?= number_format($hematNominal, 0, ',', '.') ?></span></div>
                        <?php else: ?>
                            <div id="hematWrap" style="display:none"></div>
                        <?php endif; ?>
                    <?php else: ?>
                        <?php if ($hasDiskon): ?>
                            <div class="price-orig">Rp <?= number_format($hargaAsliTampil, 0, ',', '.') ?><?= !empty($product['satuan']) ? '/'.esc($product['satuan']) : '' ?></div>
                            <div class="price-curr disc" id="displayHarga">
                                Rp <?= number_format($hargaTampil, 0, ',', '.') ?>
                                <?php if (!empty($product['satuan'])): ?>
                                    <small style="font-size:1rem;font-weight:400;color:var(--muted);font-family:var(--ff-body,sans-serif)">/<?= esc($product['satuan']) ?></small>
                                <?php endif; ?>
                            </div>
                            <span class="price-badge">HEMAT Rp <?= number_format($hematNominal, 0, ',', '.') ?></span>
                        <?php else: ?>
                            <div class="price-curr" id="displayHarga">
                                Rp <?= number_format($hargaTampil, 0, ',', '.') ?>
                                <?php if (!empty($product['satuan'])): ?>
                                    <small style="font-size:1rem;font-weight:400;color:var(--muted);font-family:var(--ff-body,sans-serif)">/<?= esc($product['satuan']) ?></small>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <hr class="info-divider">

                <!-- Variant selector -->
                <?php if ($hasVariant && !empty($variantOptions)): ?>
                <div class="var-section">
                    <?php foreach ($variantOptions as $optIdx => $opt): ?>
                    <div class="var-group">
                        <div class="var-label">
                            <?= esc($opt['option_name']) ?>:
                            <span id="selected-<?= $optIdx ?>"></span>
                        </div>
                        <div class="var-opts">
                            <?php foreach ($opt['values'] as $val): ?>
                            <button type="button" class="var-btn"
                                    data-opt="<?= $optIdx ?>"
                                    data-val="<?= esc($val['value']) ?>"
                                    onclick="selectVariant(this,<?= $optIdx ?>,'<?= esc(addslashes($val['value'])) ?>')">
                                <?= esc($val['value']) ?>
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <div class="var-alert" id="skuAlert">
                        <i class="bi bi-exclamation-circle me-1"></i>Kombinasi ini tidak tersedia / stok habis.
                    </div>
                </div>
                <?php endif; ?>

                <!-- Stok -->
                <div class="stok-info <?= $product['stok'] > 0 ? 'ada' : 'habis' ?>" id="stokInfo">
                    <i class="bi bi-box-seam"></i>
                    <span id="stokLabel">
                        <?php if ($product['stok'] > 0): ?>
                            Stok: <strong><?= number_format($product['stok']) ?> unit</strong>
                            <?php if ($product['stok'] < 10): ?>
                                <span style="margin-left:8px;font-size:11px;font-weight:700;color:var(--gold-dk);background:var(--gold-pale);padding:2px 8px;border-radius:3px">Sisa <?= $product['stok'] ?></span>
                            <?php endif; ?>
                        <?php else: ?>
                            Stok habis
                        <?php endif; ?>
                    </span>
                </div>

                <!-- Qty -->
                <?php if ($product['stok'] > 0): ?>
                <div class="qty-sec" id="qtySection">
                    <div class="qty-lbl">Jumlah</div>
                    <div class="qty-ctrl">
                        <button class="qty-btn2" id="btnMinus" type="button">−</button>
                        <span class="qty-val" id="detailQty">1</span>
                        <button class="qty-btn2" id="btnPlus" type="button">+</button>
                    </div>
                </div>
                <?php endif; ?>

                <hr class="info-divider">

                <!-- Deskripsi -->
                <div style="margin-bottom:20px">
                    <div style="font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:10px">Deskripsi Produk</div>
                    <div style="font-size:13px;color:var(--ink-lt);line-height:1.8;white-space:pre-line">
                        <?= nl2br((string)esc($product['deskripsi'] ?? 'Tidak ada deskripsi.')) ?>
                    </div>
                </div>

                <hr class="info-divider">

                <!-- Features -->
                <div class="feat-list">
                    <?php foreach ([
                        ['bi-truck',               '🚚 Pengiriman cepat ke seluruh Indonesia'],
                        ['bi-shield-check',         '✅ Produk original & bergaransi 1 tahun'],
                        ['bi-arrow-counterclockwise','↩️ Mudah dikembalikan dalam 7 hari'],
                        ['bi-whatsapp',             '💬 Konsultasi desain gratis via WhatsApp'],
                    ] as $f): ?>
                    <div class="feat-item">
                        <div class="feat-icon"><i class="bi <?= $f[0] ?>"></i></div>
                        <span><?= $f[1] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Tombol aksi -->
                <div class="act-btns" id="actionButtons">
                    <?php if ($product['stok'] > 0): ?>
                        <?php if ($hasVariant): ?>
                            <button type="button" class="btn-act-cart" id="btnKeranjang" disabled onclick="addVariantToCart()">
                                <i class="bi bi-bag"></i> Tambah ke Keranjang
                            </button>
                            <button type="button" class="btn-act-buy" id="btnBeli" disabled onclick="beliVariantLangsung()">
                                <i class="bi bi-lightning"></i> Beli Sekarang
                            </button>
                        <?php else: ?>
                            <form action="/shop/add/<?= $product['id'] ?>" method="post" style="flex:1" onsubmit="return setCartQty()">
                                <?= csrf_field() ?>
                                <input type="hidden" name="quantity" id="cartQty" value="1">
                                <button type="submit" class="btn-act-cart w-100">
                                    <i class="bi bi-bag"></i> Tambah ke Keranjang
                                </button>
                            </form>
                            <button type="button" class="btn-act-buy" onclick="window.location.href='/shop/beli-langsung/<?= $product['id'] ?>?qty='+document.getElementById('detailQty').textContent">
                                <i class="bi bi-lightning"></i> Beli Sekarang
                            </button>
                        <?php endif; ?>
                    <?php else: ?>
                        <button class="btn-act-cart" disabled style="flex:1">Stok Habis</button>
                        <button class="btn-act-buy"  disabled style="flex:1">Stok Habis</button>
                    <?php endif; ?>
                    <a href="/shop" class="btn-back" style="flex:0 0 auto">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </div>

                <?php if ($hasVariant): ?>
                <form action="/shop/add/<?= $product['id'] ?>" method="post" id="variantCartForm" style="display:none">
                    <?= csrf_field() ?>
                    <input type="hidden" name="sku_id" id="variantSkuId">
                    <input type="hidden" name="quantity" id="variantQty" value="1">
                </form>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- REKOMENDASI -->
    <?php if (!empty($rekomendasi)): ?>
    <section style="margin-top:64px">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="section-eyebrow">Rekomendasi</span>
                <h2 class="section-title" style="font-size:clamp(1.5rem,2.5vw,2rem)">Produk Lainnya</h2>
            </div>
            <a href="/shop" class="btn-back">Lihat Semua <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row row-cols-2 row-cols-md-4 g-3">
            <?php foreach ($rekomendasi as $item):
                if ($item['id'] == $product['id']) {
                    continue;
                }
                $rThumb = \App\Models\ProductModel::thumbnail($item['gambar'] ?? '');
                $rHasV  = (int)($item['has_variant'] ?? 0);
                $rHarga = (float)($item['harga'] ?? 0);
                $rAsli  = (float)($item['harga_asli'] ?? $rHarga);
                $rDiskon = !empty($item['discount_active']) && $rAsli > $rHarga;
                $rMin   = (float)($item['min_price'] ?? 0);
                $rMax   = (float)($item['max_price'] ?? 0);
                ?>
            <div class="col">
                <div class="rec-card">
                    <div style="overflow:hidden">
                        <?php if ($rThumb): ?>
                            <img src="<?= esc($rThumb) ?>" class="rec-img" alt="<?= esc($item['nama_produk']) ?>" loading="lazy">
                        <?php else: ?>
                            <div class="rec-ph">◻</div>
                        <?php endif; ?>
                    </div>
                    <div class="rec-body">
                        <?php if (!empty($item['nama_kategori'])): ?>
                            <div class="rec-cat"><?= esc($item['nama_kategori']) ?></div>
                        <?php endif; ?>
                        <div class="rec-name"><?= esc($item['nama_produk']) ?></div>
                        <?php if ($rDiskon): ?>
                            <div style="font-size:10px;color:var(--muted);text-decoration:line-through">Rp <?= number_format($rAsli, 0, ',', '.') ?></div>
                            <div class="rec-price" style="color:#C62828">Rp <?= number_format($rHarga, 0, ',', '.') ?></div>
                        <?php elseif ($rHasV && $rMax > $rMin): ?>
                            <div class="rec-price">Rp <?= number_format($rMin, 0, ',', '.') ?> – <?= number_format($rMax, 0, ',', '.') ?></div>
                        <?php else: ?>
                            <div class="rec-price">Rp <?= number_format($rHarga, 0, ',', '.') ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="rec-foot">
                        <a href="/shop/detail/<?= $item['id'] ?>" class="rec-btn">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

</div>

<!-- ═══════════════════════════════════════════
     MODAL RATING — selaras tema White Luxury
═══════════════════════════════════════════ -->
<div class="modal fade" id="ratingModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div style="display:flex;flex-direction:column;gap:4px">
                    <h5 class="modal-title"><i class="bi bi-star-fill" style="color:var(--gold);margin-right:7px;font-size:14px"></i>Beri Rating & Ulasan</h5>
                    <p style="font-size:11px;color:var(--muted);margin:0" id="ratingProductName"></p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="margin-left:auto"></button>
            </div>
            <div class="modal-body">
                <div class="star-input-wrap" id="starInputWrap">
                    <span data-star="1" class="star-input">★</span>
                    <span data-star="2" class="star-input">★</span>
                    <span data-star="3" class="star-input">★</span>
                    <span data-star="4" class="star-input">★</span>
                    <span data-star="5" class="star-input">★</span>
                </div>
                <textarea id="reviewText" class="review-textarea" rows="3"
                          placeholder="Tulis ulasan Anda… (opsional)"></textarea>
                <div id="ratingError" style="display:none;margin-top:10px;padding:10px 14px;
                     background:#FEF2F2;border:1px solid #FECACA;border-radius:var(--r-xs);
                     font-size:12px;color:#C62828"></div>
            </div>
            <div class="modal-footer" style="justify-content:flex-end;gap:10px">
                <button type="button" data-bs-dismiss="modal"
                        style="padding:9px 20px;border:1px solid var(--smoke);border-radius:var(--r-xs);
                               background:var(--white);color:var(--muted);font-size:12px;font-weight:600;
                               cursor:pointer;font-family:var(--ff-body,sans-serif);transition:all .2s"
                        onmouseover="this.style.borderColor='var(--gold)';this.style.color='var(--gold-dk)'"
                        onmouseout="this.style.borderColor='var(--smoke)';this.style.color='var(--muted)'">
                    Batal
                </button>
                <button class="btn-submit-rating" onclick="submitRating()" id="btnSubmitRating">
                    <i class="bi bi-send-fill me-1"></i> Kirim Rating
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════
     MODAL ULASAN — selaras tema White Luxury
═══════════════════════════════════════════ -->
<div class="modal fade" id="reviewsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-chat-quote-fill" style="color:var(--gold);margin-right:7px;font-size:14px"></i>Ulasan Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="margin-left:auto"></button>
            </div>
            <div class="modal-body" id="reviewsList" style="max-height:70vh;overflow-y:auto">
                <div style="text-align:center;padding:24px;color:var(--muted);font-size:13px">
                    <div style="font-size:24px;margin-bottom:8px;opacity:.4">⏳</div>
                    Memuat ulasan…
                </div>
            </div>
        </div>
    </div>
</div>

<script>
/* ── Constants dari layout ── */
const PROD_CSRF_N = '<?= csrf_token() ?>';
const PROD_CSRF_H = '<?= csrf_hash() ?>';
const galleryImages = <?= json_encode($images) ?>;
const HAS_VARIANT   = <?= $hasVariant ? 'true' : 'false' ?>;
const ALL_SKUS      = <?= $skusJson ?>;
const PROD_ID       = <?= (int)$product['id'] ?>;
const SATUAN        = '<?= esc($product['satuan'] ?? '') ?>';
const TOTAL_OPTS    = <?= count($variantOptions) ?>;

let galleryIdx=0, selVariants={}, selSkuId=null;
let curStok=<?= (int)($product['stok'] ?? 0) ?>, curQty=1;
const maxStokDefault=<?= (int)($product['stok'] ?? 0) ?>;

/* GALLERY */
function gallerySelect(idx){
    if(idx<0||idx>=galleryImages.length)return;
    galleryIdx=idx;
    const main=document.getElementById('galleryMainImg');
    if(!main)return;
    main.style.opacity='0';
    setTimeout(()=>{main.src='/uploads/products/'+galleryImages[idx];main.style.opacity='1';},180);
    document.querySelectorAll('.gal-thumb').forEach((t,i)=>t.classList.toggle('active',i===idx));
    const ctr=document.getElementById('photoCount');
    if(ctr)ctr.textContent=(idx+1)+' / '+galleryImages.length;
}
function galleryNav(d){
    let n=galleryIdx+d;
    if(n<0)n=galleryImages.length-1;
    if(n>=galleryImages.length)n=0;
    gallerySelect(n);
}
document.addEventListener('keydown',e=>{
    if(e.key==='ArrowLeft')galleryNav(-1);
    if(e.key==='ArrowRight')galleryNav(1);
});

/* QTY */
document.getElementById('btnMinus')?.addEventListener('click',()=>{
    if(curQty>1){curQty--;document.getElementById('detailQty').textContent=curQty;}
});
document.getElementById('btnPlus')?.addEventListener('click',()=>{
    const max=HAS_VARIANT?curStok:maxStokDefault;
    if(curQty<max){
        curQty++;document.getElementById('detailQty').textContent=curQty;
    } else {
        kzorAlertShow('info','Batas stok tercapai. Maksimal '+max+' unit.');
    }
});
function setCartQty(){document.getElementById('cartQty').value=curQty;return true;}

/* VARIANT */
function selectVariant(btn,optIdx,val){
    document.querySelectorAll('.var-btn[data-opt="'+optIdx+'"]').forEach(b=>b.classList.remove('selected'));
    btn.classList.add('selected');
    selVariants[optIdx]=val;
    const lbl=document.getElementById('selected-'+optIdx);
    if(lbl)lbl.textContent=val;
    curQty=1;document.getElementById('detailQty').textContent='1';
    if(Object.keys(selVariants).length<TOTAL_OPTS)return;

    const combo={};
    <?php foreach ($variantOptions as $oi => $opt): ?>
    if(selVariants[<?= $oi ?>]!==undefined)combo[<?= json_encode($opt['option_name']) ?>]=selVariants[<?= $oi ?>];
    <?php endforeach; ?>

    const found=ALL_SKUS.find(s=>{
        if(!s.is_active)return false;
        const c=s.variant_combination||{};
        return Object.keys(combo).every(k=>c[k]===combo[k]);
    });

    const alertEl=document.getElementById('skuAlert');
    const btnK=document.getElementById('btnKeranjang');
    const btnB=document.getElementById('btnBeli');

    if(!found||found.stok<=0){
        alertEl.style.display='block';
        if(btnK)btnK.disabled=true;
        if(btnB)btnB.disabled=true;
        updateStokUI(0);selSkuId=null;
    } else {
        alertEl.style.display='none';selSkuId=found.id;curStok=found.stok;
        if(btnK)btnK.disabled=false;
        if(btnB)btnB.disabled=false;
        updateStokUI(found.stok);updateHargaUI(found);
        if(found.gambar){
            const main=document.getElementById('galleryMainImg');
            if(main){main.style.opacity='0';setTimeout(()=>{main.src=found.gambar;main.style.opacity='1';},180);}
        }
    }
}

function updateHargaUI(sku){
    const el=document.getElementById('displayHarga');
    const rl=document.getElementById('priceRangeLabel');
    const poW=document.getElementById('priceOriginalWrap');
    const po=document.getElementById('priceOriginal');
    const hw=document.getElementById('hematWrap');
    if(!el)return;
    const satStr=SATUAN?` <small style="font-size:1rem;font-weight:400;color:var(--muted);font-family:var(--ff-body,sans-serif)">/${SATUAN}</small>`:'';
    if(sku.harga_asli&&sku.harga_asli>sku.harga){
        if(po)po.textContent='Rp '+numFmt(sku.harga_asli)+(SATUAN?'/'+SATUAN:'');
        if(poW)poW.style.display='';
        el.innerHTML=`<span style="color:#C62828">Rp ${numFmt(sku.harga)}</span>${satStr}`;
        if(hw){hw.innerHTML=`<span class="price-badge">HEMAT Rp ${numFmt(Math.round(sku.harga_asli-sku.harga))}</span>`;hw.style.display='';}
    } else {
        if(poW)poW.style.display='none';
        el.innerHTML=`Rp ${numFmt(sku.harga)}${satStr}`;
        if(hw)hw.style.display='none';
    }
    if(rl)rl.style.display='none';
}

function updateStokUI(stok){
    const info=document.getElementById('stokInfo');
    const label=document.getElementById('stokLabel');
    const badge=document.getElementById('stokBadge');
    const qtySection=document.getElementById('qtySection');
    if(info)info.className='stok-info '+(stok>0?'ada':'habis');
    if(label)label.innerHTML=stok>0
        ?`Stok: <strong>${stok} unit</strong>`+(stok<10?` <span style="margin-left:8px;font-size:11px;font-weight:700;color:var(--gold-dk);background:var(--gold-pale);padding:2px 8px;border-radius:3px">Sisa ${stok}</span>`:'')
        :'Stok habis';
    if(badge){badge.className='gal-stok '+(stok>0?'ada':'habis');badge.textContent=stok>0?'Tersedia':'Stok Habis';}
    if(qtySection)qtySection.style.display=stok>0?'':'none';
}

function numFmt(n){return parseInt(n).toLocaleString('id-ID');}

/* CART & BELI — kzorAlertShow dari layout */
function addVariantToCart(){
    if(!selSkuId){
        kzorAlertShow('info','Silakan pilih semua opsi variant terlebih dahulu.');
        return;
    }
    document.getElementById('variantSkuId').value=selSkuId;
    document.getElementById('variantQty').value=curQty;
    document.getElementById('variantCartForm').submit();
}
function beliVariantLangsung(){
    if(!selSkuId){
        kzorAlertShow('info','Silakan pilih semua opsi variant terlebih dahulu.');
        return;
    }
    window.location.href='/shop/beli-langsung/'+PROD_ID+'?sku_id='+selSkuId+'&qty='+curQty;
}

/* RATING — gunakan kzorAlertShow dari layout untuk error */
let ratingProdId=null, selRating=0;

function showRatingModal(id,name){
    ratingProdId=id;
    document.getElementById('ratingProductName').textContent=name;
    selRating=0;
    document.querySelectorAll('.star-input').forEach(s=>s.classList.remove('lit'));
    document.getElementById('reviewText').value='';
    const errEl=document.getElementById('ratingError');
    if(errEl)errEl.style.display='none';
    new bootstrap.Modal(document.getElementById('ratingModal')).show();
}

document.querySelectorAll('.star-input').forEach(star=>{
    star.addEventListener('mouseover',function(){
        const v=parseInt(this.dataset.star);
        document.querySelectorAll('.star-input').forEach((s,i)=>{
            s.style.color=i<v?'var(--gold)':'var(--stone)';
        });
    });
    star.addEventListener('mouseout',()=>{
        document.querySelectorAll('.star-input').forEach((s,i)=>{
            s.style.color=i<selRating?'var(--gold)':'var(--stone)';
        });
    });
    star.addEventListener('click',function(){
        selRating=parseInt(this.dataset.star);
        document.querySelectorAll('.star-input').forEach((s,i)=>{
            s.style.color=i<selRating?'var(--gold)':'var(--stone)';
        });
    });
});

async function submitRating(){
    const errEl=document.getElementById('ratingError');
    if(!selRating){
        errEl.textContent='Klik bintang untuk memilih penilaian terlebih dahulu.';
        errEl.style.display='block';
        return;
    }
    errEl.style.display='none';
    const btn=document.getElementById('btnSubmitRating');
    btn.disabled=true;
    btn.innerHTML='<span style="display:inline-block;width:14px;height:14px;border:2px solid rgba(255,255,255,.35);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite;margin-right:6px;vertical-align:middle"></span>Mengirim…';

    try {
        const r=await fetch('/shop/submit-rating',{
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:new URLSearchParams({
                [PROD_CSRF_N]:PROD_CSRF_H,
                product_id:ratingProdId,
                rating:selRating,
                komentar:document.getElementById('reviewText').value
            })
        });
        const d=await r.json();
        if(d.success){
            bootstrap.Modal.getInstance(document.getElementById('ratingModal')).hide();
            showToast('★','Terima Kasih!','Rating Anda berhasil disimpan.');
        } else {
            errEl.textContent=d.message||'Gagal menyimpan rating. Coba lagi.';
            errEl.style.display='block';
        }
    } catch(e){
        errEl.textContent='Koneksi error. Silakan coba lagi.';
        errEl.style.display='block';
    } finally {
        btn.disabled=false;
        btn.innerHTML='<i class="bi bi-send-fill me-1"></i> Kirim Rating';
    }
}

function showReviewsModal(id,name){
    const listEl=document.getElementById('reviewsList');
    listEl.innerHTML='<div style="text-align:center;padding:24px;color:var(--muted);font-size:13px"><div style="font-size:24px;margin-bottom:8px;opacity:.4">⏳</div>Memuat ulasan…</div>';
    new bootstrap.Modal(document.getElementById('reviewsModal')).show();

    fetch('/shop/reviews/'+id)
        .then(r=>r.json())
        .then(d=>{
            const reviews=d.reviews||[];
            const esc=s=>String(s||'').replace(/[&<>]/g,m=>({'&':'&amp;','<':'&lt;','>':'&gt;'}[m]));
            if(!reviews.length){
                listEl.innerHTML=`<div style="text-align:center;padding:32px 16px">
                    <div style="font-size:36px;margin-bottom:12px;opacity:.4">⭐</div>
                    <div style="font-size:13px;color:var(--muted)">Belum ada ulasan untuk produk ini.</div>
                    <div style="font-size:12px;color:var(--stone);margin-top:6px">Jadilah yang pertama memberi ulasan!</div>
                </div>`;
                return;
            }
            listEl.innerHTML=reviews.map(rv=>`
                <div class="review-item">
                    <div class="review-stars">${'★'.repeat(rv.rating)}${'☆'.repeat(5-rv.rating)}</div>
                    <div class="review-text">${esc(rv.komentar||'Tidak ada komentar tertulis.')}</div>
                    <div class="review-author">— ${esc(rv.nama_pembeli||'Pembeli Anonim')}</div>
                </div>
            `).join('');
        })
        .catch(()=>{
            listEl.innerHTML='<div style="text-align:center;padding:24px;color:var(--muted);font-size:13px">Gagal memuat ulasan.</div>';
        });
}
</script>

<?php $this->endSection() ?>
