<?php
/**
 * shop/partials/product_cards.php
 * Pure White Luxury — selaras dengan layouts/shop.php & shop/index.php
 * toggleWishlist() sudah tersedia global dari layouts/shop.php
 */
?>
<?php if (empty($products)): ?>
    <div class="text-center" style="padding:80px 20px">
        <div style="font-size:48px;color:var(--smoke);margin-bottom:16px">◻</div>
        <div style="font-family:var(--ff-display,serif);font-size:1.5rem;font-weight:600;color:var(--ink-dk);margin-bottom:8px">
            Produk tidak ditemukan
        </div>
        <p style="font-size:13px;color:var(--muted);max-width:300px;margin:0 auto;line-height:1.7">
            Coba kata kunci lain atau jelajahi semua koleksi interior kami.
        </p>
    </div>
<?php else: ?>
<div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
    <?php foreach ($products as $i => $product):
        $pid        = (int)$product['id'];
        $hasVariant = (int)($product['has_variant'] ?? 0) === 1;
        $stok       = (int)($product['stok'] ?? 0);
        $gambarList = !empty($product['gambar'])
            ? \App\Models\ProductModel::decodeGambar($product['gambar']) : [];
        $firstImage = $gambarList[0] ?? null;
        $imgCount   = count($gambarList);
        $harga      = (float)($product['harga'] ?? 0);
        $hargaAsli  = (float)($product['harga_asli'] ?? $harga);
        $hasDiskon  = !empty($product['discount_active']) && $hargaAsli > $harga && $harga > 0;
        $persen     = $hasDiskon ? (float)($product['persen_diskon'] ?? 0) : 0;
        $hemat      = $hasDiskon ? ($hargaAsli - $harga) : 0;
        $maxPrice   = (float)($product['max_price'] ?? 0);
        $rating     = min(5, max(0, (int)round((float)($product['rating'] ?? 0))));
        ?>
    <div class="col reveal" style="transition-delay:<?= ($i % 4) * 0.07 ?>s">
        <div class="product-card">

            <!-- GAMBAR -->
            <div class="product-img-wrap"
                 data-images='<?= json_encode(array_map(fn ($g) => base_url('uploads/products/'.$g), $gambarList)) ?>'
                 data-count="<?= $imgCount ?>">

                <?php if ($firstImage): ?>
                    <img src="<?= base_url('uploads/products/'.esc($firstImage)) ?>"
                         class="product-img product-carousel-img"
                         loading="lazy"
                         alt="<?= esc($product['nama_produk']) ?>"
                         onerror="this.onerror=null;this.src='/assets/img/placeholder.jpg'">
                <?php else: ?>
                    <div class="product-img-placeholder">◻</div>
                <?php endif; ?>

                <!-- Badges kiri atas -->
                <div style="position:absolute;top:9px;left:9px;display:flex;flex-direction:column;gap:4px;z-index:2">
                    <?php if ($stok > 0 && $stok < 10): ?>
                        <span style="background:var(--gold);color:var(--white);
                                     padding:2px 8px;border-radius:var(--r-xs);
                                     font-size:9px;font-weight:700;letter-spacing:.8px;text-transform:uppercase">
                            Sisa <?= $stok ?>
                        </span>
                    <?php endif; ?>
                    <?php if ($hasDiskon && $persen > 0): ?>
                        <span style="background:var(--ink-dk);color:var(--white);
                                     padding:2px 8px;border-radius:var(--r-xs);
                                     font-size:9px;font-weight:700;letter-spacing:.8px">
                            −<?= round($persen) ?>%
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Badge variant -->
                <?php if ($hasVariant): ?>
                    <div style="position:absolute;bottom:9px;left:9px;z-index:2;
                                background:rgba(28,26,22,.72);color:rgba(255,255,255,.82);
                                padding:2px 9px;border-radius:var(--r-xs);
                                font-size:9px;font-weight:600;letter-spacing:1px;text-transform:uppercase;
                                backdrop-filter:blur(4px)">
                        Varian
                    </div>
                <?php endif; ?>

                <!-- Wishlist — memanggil toggleWishlist() global dari layouts/shop.php -->
                <button class="product-wishlist"
                        data-product-id="<?= $pid ?>"
                        onclick="toggleWishlist(this,<?= $pid ?>)"
                        aria-label="Simpan ke wishlist">♡</button>

                <!-- Carousel dots -->
                <?php if ($imgCount > 1): ?>
                    <div style="position:absolute;bottom:10px;right:10px;display:flex;gap:4px;z-index:2">
                        <?php for ($d = 0; $d < min($imgCount, 5); $d++): ?>
                            <span class="cdot" style="width:5px;height:5px;border-radius:50%;
                                  background:<?= $d === 0 ? 'rgba(255,255,255,.9)' : 'rgba(255,255,255,.35)' ?>;
                                  display:inline-block;transition:background .3s"></span>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>

                <!-- Stok habis overlay -->
                <?php if ($stok <= 0): ?>
                    <div style="position:absolute;inset:0;background:rgba(255,255,255,.72);
                                display:flex;align-items:center;justify-content:center;z-index:3">
                        <span style="font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;
                                     color:var(--muted);border:1px solid var(--stone);
                                     padding:5px 14px;border-radius:var(--r-xs);background:var(--white)">
                            Stok Habis
                        </span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- BODY -->
            <div class="product-body" style="text-align:center">
                <?php if (!empty($product['nama_kategori'])): ?>
                    <div style="font-size:9px;font-weight:700;letter-spacing:2px;
                                text-transform:uppercase;color:var(--gold);margin-bottom:7px">
                        <?= esc($product['nama_kategori']) ?>
                    </div>
                <?php endif; ?>

                <div class="product-name" style="font-size:1rem"><?= esc($product['nama_produk']) ?></div>

                <!-- Harga -->
                <div style="margin:8px 0 5px">
                    <?php if ($hasDiskon): ?>
                        <div style="font-size:10px;color:var(--muted);text-decoration:line-through;margin-bottom:2px">
                            Rp <?= number_format($hargaAsli, 0, ',', '.') ?><?= !empty($product['satuan']) ? '/'.esc($product['satuan']) : '' ?>
                        </div>
                        <div style="font-family:var(--ff-display,serif);font-size:1.1rem;font-weight:600;color:var(--ink-dk)">
                            Rp <?= number_format($harga, 0, ',', '.') ?>
                            <?php if (!empty($product['satuan'])): ?>
                                <span style="font-size:11px;font-weight:400;color:var(--muted);font-family:var(--ff-body,sans-serif)">/<?= esc($product['satuan']) ?></span>
                            <?php endif; ?>
                        </div>
                    <?php elseif ($hasVariant && $maxPrice > $harga && $harga > 0): ?>
                        <div style="font-family:var(--ff-display,serif);font-size:1rem;font-weight:600;color:var(--ink-dk)">
                            Rp <?= number_format($harga, 0, ',', '.') ?> – <?= number_format($maxPrice, 0, ',', '.') ?>
                            <?php if (!empty($product['satuan'])): ?>
                                <span style="font-size:11px;font-weight:400;color:var(--muted);font-family:var(--ff-body,sans-serif)">/<?= esc($product['satuan']) ?></span>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div style="font-family:var(--ff-display,serif);font-size:1.1rem;font-weight:600;color:var(--ink-dk)">
                            <?php if ($harga > 0): ?>
                                Rp <?= number_format($harga, 0, ',', '.') ?>
                                <?php if (!empty($product['satuan'])): ?>
                                    <span style="font-size:11px;font-weight:400;color:var(--muted);font-family:var(--ff-body,sans-serif)">/<?= esc($product['satuan']) ?></span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span style="color:var(--stone)">—</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Rating & Stok sejajar | Hemat & Terjual sejajar -->
                <div style="text-align:left;margin-top:8px">
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:4px">
                        <div style="color:var(--gold);letter-spacing:1px;font-size:12px;white-space:nowrap">
                            <?= str_repeat('★', $rating).str_repeat('☆', 5 - $rating) ?>
                            <span style="color:var(--muted);font-size:10px;margin-left:2px">(<?= number_format($product['jumlah_ulasan'] ?? 0) ?>)</span>
                        </div>
                        <?php if ($stok <= 0): ?>
                            <span style="font-size:10px;font-weight:700;color:#C62828;white-space:nowrap">Stok Habis</span>
                        <?php elseif ($stok < 10): ?>
                            <span style="font-size:10px;font-weight:700;color:var(--gold-dk);white-space:nowrap">Sisa <strong><?= $stok ?></strong> unit</span>
                        <?php else: ?>
                            <span style="font-size:10px;color:var(--muted);white-space:nowrap">Stok <strong style="color:#2E7D32"><?= $stok ?></strong> unit</span>
                        <?php endif; ?>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:4px;margin-top:5px">
                        <div>
                            <?php if ($hasDiskon && $hemat > 0): ?>
                                <span style="font-size:9px;font-weight:700;letter-spacing:.8px;
                                             color:var(--gold-dk);background:var(--gold-pale);
                                             padding:2px 8px;border-radius:var(--r-xs)">
                                    HEMAT Rp <?= number_format($hemat, 0, ',', '.') ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <div style="font-size:10px;color:var(--stone);white-space:nowrap">
                            <?= number_format($product['terjual'] ?? 0) ?> terjual
                        </div>
                    </div>
                </div>
            </div><!-- end product-body -->

            <!-- FOOTER -->
            <div class="product-footer">
                <div class="action-buttons">
                    <?php if ($stok > 0): ?>
                        <button class="btn-buy" onclick="bukaModalVariant(<?= $pid ?>,'beli')" title="Beli Sekarang">
                            <i class="bi bi-bag"></i><span class="btn-text">Beli</span>
                        </button>
                        <button class="btn-cart" onclick="bukaModalVariant(<?= $pid ?>,'cart')" title="Tambah ke Keranjang">
                            <i class="bi bi-bag-plus"></i><span class="btn-text">Keranjang</span>
                        </button>
                    <?php else: ?>
                        <button class="btn-buy" disabled style="flex:1;opacity:.45;cursor:not-allowed">Habis</button>
                        <button class="btn-cart" disabled style="flex:1;opacity:.45;cursor:not-allowed">Habis</button>
                    <?php endif; ?>
                    <a href="/shop/detail/<?= $pid ?>" class="btn-detail" title="Lihat Detail">
                        <i class="bi bi-eye"></i><span class="btn-text">Detail</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
