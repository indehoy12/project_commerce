<?php $this->extend('layouts/admin') ?>
<?php $this->section('content') ?>

<style>
/* ═══════════════════════════════════════
   PRODUCTS INDEX — K-ZOR Admin
   Selaras penuh dengan layouts/admin.php
═══════════════════════════════════════ */

.prod-eyebrow {
    display: block; font-size: 9px; font-weight: 700;
    letter-spacing: 3px; text-transform: uppercase;
    color: var(--gold); margin-bottom: 4px;
}
.prod-section-title {
    font-family: var(--ff-display);
    font-size: clamp(1.5rem, 2.5vw, 2rem);
    font-weight: 600; color: var(--ink-dk); line-height: 1.2;
}

/* ── Table card ── */
.prod-table-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    overflow: hidden;
    box-shadow: var(--sh-sm);
}
.prod-table-card table { width: 100%; border-collapse: collapse; }
.prod-table-card thead th {
    background: var(--c-50);
    padding: 11px 16px;
    text-align: left;
    font-size: 9px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 1.5px;
    color: var(--muted);
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}
.prod-table-card tbody td {
    padding: 13px 16px;
    border-bottom: 1px solid var(--c-100);
    vertical-align: middle;
    font-size: 13px; color: var(--ink);
    font-family: var(--ff-body);
}
.prod-table-card tbody tr { transition: background var(--t); }
.prod-table-card tbody tr:hover { background: var(--c-50); }
.prod-table-card tbody tr:last-child td { border-bottom: none; }

/* Product image */
.prod-img {
    width: 52px; height: 52px; object-fit: cover;
    border-radius: var(--r-sm);
    border: 1px solid var(--border);
    transition: transform var(--t);
    display: block;
}
.prod-img:hover { transform: scale(1.07); }
.prod-placeholder {
    width: 52px; height: 52px;
    background: var(--c-100); border-radius: var(--r-sm);
    border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; color: var(--muted);
}

/* Product name + meta */
.prod-name  { font-weight: 600; color: var(--ink-dk); font-size: 13.5px; }
.prod-cat   { font-size: 11px; color: var(--muted); display: block; margin-top: 2px; }

/* Variant badge */
.variant-badge {
    display: inline-flex; align-items: center; gap: 4px;
    background: var(--gold-pale);
    border: 1px solid rgba(184,150,62,.25);
    color: var(--gold-dk); border-radius: 20px;
    padding: 2px 8px; font-size: 10px; font-weight: 700;
    margin-left: 6px; vertical-align: middle;
    font-family: var(--ff-body);
}

/* Price */
.prod-price       { font-weight: 700; color: var(--ink-dk); font-size: 13px; }
.prod-price-promo { text-decoration: line-through; color: var(--muted); font-size: 11.5px; display: block; }
.prod-price-range { font-size: 11px; color: var(--muted); display: block; margin-top: 2px; }
.prod-price-sale  { color: #B91C1C; font-size: 11px; display: block; margin-top: 2px; }

/* Stock badge */
.stock-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 10px; border-radius: 40px;
    font-size: 11px; font-weight: 700;
    font-family: var(--ff-body);
}
.stock-high   { background: #DCFCE7; color: #15803D; border-left: 3px solid #22C55E; }
.stock-medium { background: #FFFBEB; color: #92400E; border-left: 3px solid #F59E0B; }
.stock-low    { background: #FEE2E2; color: #991B1B; border-left: 3px solid #EF4444; }

/* Status badge */
.status-active   { background:#DCFCE7; color:#15803D; border-left:3px solid #22C55E; display:inline-flex; align-items:center; gap:5px; padding:3px 10px; border-radius:20px; font-size:10px; font-weight:700; font-family:var(--ff-body); }
.status-inactive { background:var(--c-100); color:var(--muted); border-left:3px solid var(--stone); display:inline-flex; align-items:center; gap:5px; padding:3px 10px; border-radius:20px; font-size:10px; font-weight:700; font-family:var(--ff-body); }

/* Actions */
.prod-actions { display: flex; gap: 6px; justify-content: center; }

.btn-aksi-edit {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px; border-radius: var(--r-xs);
    background: var(--white); border: 1px solid var(--border);
    color: var(--ink-lt); font-size: 12px; font-weight: 500;
    font-family: var(--ff-body); text-decoration: none; cursor: pointer;
    transition: border-color var(--t), color var(--t), background var(--t);
    white-space: nowrap;
}
.btn-aksi-edit:hover {
    border-color: var(--gold); color: var(--gold-dk); background: var(--gold-pale);
}
.btn-aksi-del {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px; border-radius: var(--r-xs);
    background: var(--white); border: 1px solid var(--border);
    color: var(--ink-lt); font-size: 12px; font-weight: 500;
    font-family: var(--ff-body); cursor: pointer;
    transition: border-color var(--t), color var(--t), background var(--t);
    white-space: nowrap;
}
.btn-aksi-del:hover {
    border-color: #EF4444; color: #B91C1C; background: #FEF2F2;
}

/* Table footer */
.prod-table-footer {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 16px; background: var(--c-50);
    border-top: 1px solid var(--border);
    font-size: 12px; color: var(--muted);
    flex-wrap: wrap; gap: 8px;
    font-family: var(--ff-body);
}

/* Empty state */
.prod-empty { text-align: center; padding: 56px 24px; }
.prod-empty-icon { font-size: 56px; opacity: .2; margin-bottom: 14px; display: block; }
.prod-empty-title {
    font-family: var(--ff-display); font-size: 1.3rem; font-weight: 600;
    color: var(--ink-dk); margin-bottom: 6px;
}
.prod-empty-sub { font-size: 13px; color: var(--muted); font-family: var(--ff-body); }

/* Reveal */
.dash-reveal { opacity:0; transform:translateY(18px); animation:dashReveal .5s var(--ease) forwards; }
@keyframes dashReveal { to{opacity:1;transform:translateY(0)} }
.delay-1 { animation-delay:.07s; }

@media(max-width:768px){
    .prod-table-card table { min-width: 640px; }
    .prod-actions { flex-direction: column; gap: 4px; }
}
</style>

<!-- ════════════ HEADER ════════════ -->
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 dash-reveal">
    <div>
        <span class="prod-eyebrow">Katalog</span>
        <h1 class="prod-section-title">Manajemen Produk</h1>
        <p style="font-size:12px;color:var(--muted);margin-top:3px;font-family:var(--ff-body)">Kelola seluruh koleksi produk K-ZOR Interior</p>
    </div>
    <a href="/admin/products/create" class="btn-admin-gold">
        <i class="bi bi-plus-lg"></i> Tambah Produk
    </a>
</div>

<!-- ════════════ TABLE ════════════ -->
<div class="prod-table-card dash-reveal delay-1">
    <?php if (!empty($products)): ?>
        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th style="width:68px">Gambar</th>
                        <th>Nama Produk</th>
                        <th style="min-width:150px">Harga</th>
                        <th style="width:80px">Satuan</th>
                        <th style="width:110px">Stok</th>
                        <th style="width:85px">Status</th>
                        <th style="width:160px;text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p):
                        $gambarList = !empty($p['gambar']) ? \App\Models\ProductModel::decodeGambar($p['gambar']) : [];
                        $firstImage = $gambarList[0] ?? null;
                        $stok       = $p['stok_total'] ?? 0;
                        $isVariant  = (bool)$p['has_variant'];

                        if ($isVariant) {
                            $minP = (float)($p['min_price'] ?? 0);
                            $maxP = (float)($p['max_price'] ?? 0);
                            $hargaLabel = 'Rp ' . number_format($minP, 0, ',', '.');
                            if ($maxP > $minP) {
                                $hargaLabel .= ' – Rp ' . number_format($maxP, 0, ',', '.');
                            }
                        } else {
                            $hargaLabel = 'Rp ' . number_format((float)($p['harga'] ?? 0), 0, ',', '.');
                        }

                        $discountActive = !empty($p['discount_active']);
                        $finalPrice     = (float)($p['final_price'] ?? $p['display_price'] ?? $p['harga'] ?? 0);
                        $stockClass     = $stok <= 0 ? 'stock-low' : ($stok <= 10 ? 'stock-medium' : 'stock-high');
                        $namaEsc        = esc(addslashes($p['nama_produk']));
                        ?>
                    <tr>
                        <!-- Gambar -->
                        <td>
                            <?php if ($firstImage): ?>
                                <img src="<?= base_url('uploads/products/'.esc($firstImage)) ?>"
                                     class="prod-img" alt="<?= esc($p['nama_produk']) ?>"
                                     onerror="this.src='<?= base_url('uploads/products/default.jpg') ?>'">
                            <?php else: ?>
                                <div class="prod-placeholder"><i class="bi bi-image" style="font-size:20px"></i></div>
                            <?php endif; ?>
                        </td>

                        <!-- Nama -->
                        <td>
                            <span class="prod-name"><?= esc($p['nama_produk']) ?></span>
                            <?php if ($isVariant): ?>
                                <span class="variant-badge"><i class="bi bi-diagram-3"></i> Variant</span>
                            <?php endif; ?>
                            <?php if (!empty($p['nama_kategori'])): ?>
                                <span class="prod-cat"><i class="bi bi-tag" style="font-size:10px"></i> <?= esc($p['nama_kategori']) ?></span>
                            <?php endif; ?>
                        </td>

                        <!-- Harga -->
                        <td class="prod-price">
                            <?php if ($discountActive): ?>
                                <span class="prod-price-promo"><?= $hargaLabel ?></span>
                                Rp <?= number_format($finalPrice, 0, ',', '.') ?>
                                <span class="prod-price-sale"><i class="bi bi-tag-fill"></i> Promo aktif</span>
                            <?php else: ?>
                                <?= $hargaLabel ?>
                                <?php if ($isVariant): ?>
                                    <span class="prod-price-range">Rentang harga variant</span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>

                        <!-- Satuan -->
                        <td style="color:var(--ink-lt)">
                            <?= !empty($p['satuan']) ? esc($p['satuan']) : '<span style="color:var(--muted)">—</span>' ?>
                        </td>

                        <!-- Stok -->
                        <td>
                            <span class="stock-badge <?= $stockClass ?>">
                                <?= $stok ?> <?= $stok <= 0 ? '(habis)' : 'unit' ?>
                            </span>
                        </td>

                        <!-- Status -->
                        <td>
                            <?php if ($p['is_active']): ?>
                                <span class="status-active"><i class="bi bi-eye"></i> Aktif</span>
                            <?php else: ?>
                                <span class="status-inactive"><i class="bi bi-eye-slash"></i> Hidden</span>
                            <?php endif; ?>
                        </td>

                        <!-- Aksi -->
                        <td>
                            <div class="prod-actions">
                                <a href="/admin/products/edit/<?= $p['id'] ?>" class="btn-aksi-edit">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <button type="button" class="btn-aksi-del"
                                    onclick="kzrConfirm(
                                        'Hapus Produk',
                                        'Yakin ingin menghapus produk \u00AB<?= $namaEsc ?>\u00BB? Aksi ini tidak dapat dibatalkan.',
                                        '/admin/products/delete/<?= $p['id'] ?>',
                                        'Hapus',
                                        'danger'
                                    )">
                                    <i class="bi bi-trash3"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="prod-table-footer">
            <span><i class="bi bi-box-seam me-1"></i>Total <strong><?= count($products) ?></strong> produk</span>
            <?php if (isset($pager) && $pager): ?>
                <?= $pager->links('default', 'bootstrap_full') ?>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <div class="prod-empty">
            <span class="prod-empty-icon"><i class="bi bi-box-seam"></i></span>
            <div class="prod-empty-title">Belum Ada Produk</div>
            <p class="prod-empty-sub">Klik tombol "Tambah Produk" untuk mulai mengisi koleksi K-ZOR.</p>
            <a href="/admin/products/create" class="btn-admin-gold" style="margin-top:18px">
                <i class="bi bi-plus-lg"></i> Tambah Produk Sekarang
            </a>
        </div>
    <?php endif; ?>
</div>

<?php $this->endSection() ?>
