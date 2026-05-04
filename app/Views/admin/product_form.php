<?php $this->extend('layouts/admin') ?>
<?php $this->section('content') ?>

<?php
$isEdit         = isset($product) && !empty($product);
$action         = $isEdit
    ? '/admin/products/update/' . $product['id']
    : '/admin/products/store';
$existingImages = $isEdit
    ? \App\Models\ProductModel::decodeGambar($product['gambar'] ?? '')
    : [];
$hasVariant     = $isEdit ? (int)($product['has_variant'] ?? 0) : 0;
$variantOptions = $variantOptions ?? [];
$skus           = $skus ?? [];
$defaultSku     = $defaultSku ?? null;
?>

<style>
/* ═══════════════════════════════════════
   PRODUCT FORM — K-ZOR Admin
   Selaras penuh dengan layouts/admin.php
═══════════════════════════════════════ */

.pf-eyebrow {
    display: block; font-size: 9px; font-weight: 700;
    letter-spacing: 3px; text-transform: uppercase;
    color: var(--gold); margin-bottom: 4px;
}
.pf-section-title {
    font-family: var(--ff-display);
    font-size: clamp(1.5rem, 2.5vw, 2rem);
    font-weight: 600; color: var(--ink-dk); line-height: 1.2;
}

/* ── Form card ── */
.pf-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--r-md); overflow: hidden;
    box-shadow: var(--sh-sm); margin-bottom: 20px;
}
.pf-card-head {
    padding: 14px 22px; border-bottom: 1px solid var(--border);
    background: var(--c-50); display: flex; align-items: center; gap: 10px;
}
.pf-card-title {
    font-size: 10px; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; color: var(--gold-dk);
    display: flex; align-items: center; gap: 6px; flex: 1;
}
.pf-card-sub { font-size: 11px; color: var(--muted); font-family: var(--ff-body); }
.pf-card-body { padding: 22px; }

/* Section label */
.sec-label {
    font-size: 9px; font-weight: 700; letter-spacing: 2px;
    text-transform: uppercase; color: var(--gold-dk);
    display: flex; align-items: center; gap: 8px; margin-bottom: 14px;
}
.sec-label::after { content: ''; flex: 1; height: 1px; background: var(--border); }

/* Form fields */
.pf-label {
    display: block; font-size: 10px; font-weight: 700;
    letter-spacing: 1px; text-transform: uppercase;
    color: var(--muted); margin-bottom: 6px; font-family: var(--ff-body);
}
.pf-req { color: #C62828; }

.pf-control, .pf-select, .pf-textarea {
    width: 100%; border: 1px solid var(--border);
    border-radius: var(--r-xs); padding: 9px 13px;
    font-family: var(--ff-body); font-size: 13px;
    color: var(--ink); background: var(--card);
    outline: none; transition: border-color var(--t), box-shadow var(--t);
    display: block;
}
.pf-control:focus, .pf-select:focus, .pf-textarea:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(184,150,62,.1);
}
.pf-control::placeholder, .pf-textarea::placeholder { color: var(--muted); }
.pf-hint { font-size: 11px; color: var(--muted); margin-top: 4px; font-family: var(--ff-body); }

.pfx-wrap { position: relative; }
.pfx-wrap .pfx {
    position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
    color: var(--muted); font-weight: 600; font-size: 12px;
    pointer-events: none; z-index: 2;
}
.pfx-wrap .pf-control { padding-left: 36px; }

/* Toggle variant */
.toggle-box {
    background: linear-gradient(135deg, var(--c-50), var(--gold-pale));
    border: 1px solid rgba(184,150,62,.25);
    border-radius: var(--r-sm); padding: 16px 20px; margin-bottom: 20px;
}
.form-switch .form-check-input {
    width: 2.8rem; height: 1.4rem; cursor: pointer;
}
.form-switch .form-check-input:checked { background-color: var(--gold); border-color: var(--gold); }
.toggle-title { font-size: 14px; font-weight: 700; color: var(--ink-dk); font-family: var(--ff-body); }
.toggle-sub   { font-size: 11px; color: var(--muted); margin-top: 2px; font-family: var(--ff-body); }

/* Variant option card */
.opt-card {
    border: 1px solid var(--border); border-radius: var(--r-sm);
    padding: 14px 16px; margin-bottom: 8px; background: var(--card);
}
.opt-head { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; }
.opt-num {
    width: 26px; height: 26px; border-radius: 50%;
    background: var(--ink-dk); color: var(--gold-lt);
    font-weight: 800; font-size: 11px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.btn-rm-opt {
    width: 28px; height: 28px; border-radius: 50%;
    background: #FEE2E2; color: #C62828; border: none;
    font-size: 1rem; cursor: pointer;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    transition: background var(--t), color var(--t);
}
.btn-rm-opt:hover { background: #C62828; color: #fff; }

.tags-wrap { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 5px; }
.val-tag {
    display: inline-flex; align-items: center; gap: 5px;
    background: var(--gold-pale); border: 1px solid rgba(184,150,62,.3);
    border-radius: 40px; padding: 3px 10px;
    font-size: 12px; font-weight: 600; color: var(--gold-dk);
    font-family: var(--ff-body);
}
.rm-val { cursor: pointer; color: var(--muted); line-height: 1; font-size: .9rem; }
.rm-val:hover { color: #C62828; }

.add-val-row { display: flex; gap: 7px; margin-top: 8px; }
.add-val-row input {
    flex: 1; border-radius: 40px; padding: 7px 14px; font-size: 12px;
    border: 1px solid var(--border); font-family: var(--ff-body);
    outline: none; transition: border-color var(--t);
}
.add-val-row input:focus { border-color: var(--gold); }
.btn-add-val {
    border: none; background: var(--ink-dk); color: var(--white);
    border-radius: 40px; padding: 7px 14px; font-size: 12px;
    font-weight: 700; cursor: pointer; white-space: nowrap;
    font-family: var(--ff-body); transition: background var(--t);
}
.btn-add-val:hover { background: var(--c-800); }

.btn-add-opt {
    border: 1.5px dashed var(--stone); background: transparent;
    color: var(--ink-lt); border-radius: var(--r-sm);
    padding: 9px 18px; font-weight: 600; font-size: 13px;
    cursor: pointer; transition: all var(--t); width: 100%;
    font-family: var(--ff-body);
}
.btn-add-opt:hover { border-color: var(--gold); color: var(--gold-dk); background: var(--gold-pale); }

/* SKU table */
.sku-wrap {
    border-radius: var(--r-sm); overflow: hidden;
    border: 1px solid var(--border); overflow-x: auto;
}
.sku-tbl { width: 100%; border-collapse: collapse; font-size: 12px; min-width: 640px; }
.sku-tbl thead th {
    background: var(--c-50); padding: 9px 12px; font-weight: 700;
    text-align: left; border-bottom: 1px solid var(--border);
    font-size: 9px; text-transform: uppercase; letter-spacing: 1.5px; color: var(--muted);
}
.sku-tbl tbody td {
    padding: 8px 12px; border-bottom: 1px solid var(--c-100); vertical-align: middle;
}
.sku-tbl tbody tr:last-child td { border-bottom: none; }
.sku-tbl tbody tr:hover { background: var(--c-50); }

.sku-inp {
    border: 1px solid var(--border); border-radius: var(--r-xs);
    padding: 6px 8px; font-size: 12px; width: 100%; min-width: 80px;
    font-family: var(--ff-body); outline: none; transition: border-color var(--t);
}
.sku-inp:focus { border-color: var(--gold); }
.sku-badge {
    display: inline-block; background: var(--gold-pale);
    border: 1px solid rgba(184,150,62,.2); border-radius: var(--r-xs);
    padding: 2px 7px; font-size: 10px; font-family: monospace; color: var(--gold-dk);
}
.sku-toggle { width: 38px; height: 18px; accent-color: var(--gold); cursor: pointer; }

.sku-img-wrap {
    position: relative; width: 50px; height: 50px;
    border-radius: var(--r-sm); overflow: hidden;
    border: 1px solid var(--border); background: var(--c-50);
    cursor: pointer; flex-shrink: 0;
}
.sku-img-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; }
.sku-img-add { display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; font-size: 18px; }
.sku-img-wrap input[type=file] {
    position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
}

/* Generate SKU btn */
.btn-gen-sku {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 7px 16px; background: var(--gold); color: var(--white);
    border: none; border-radius: var(--r-xs); font-size: 12px; font-weight: 700;
    cursor: pointer; font-family: var(--ff-body);
    transition: background var(--t), transform .18s;
    box-shadow: 0 2px 8px rgba(184,150,62,.25);
}
.btn-gen-sku:hover { background: var(--gold-dk); transform: translateY(-1px); }

/* Image gallery */
.img-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(85px, 1fr));
    gap: 10px; margin-bottom: 12px;
}
.img-item {
    position: relative; border-radius: var(--r-sm); overflow: hidden;
    border: 1px solid var(--border); background: var(--c-50); aspect-ratio: 1;
}
.img-item img { width: 100%; height: 100%; object-fit: cover; display: block; }
.img-badge {
    position: absolute; top: 5px; left: 5px;
    background: var(--ink-dk); color: var(--gold-lt);
    font-size: 9px; font-weight: 700; padding: 2px 7px; border-radius: 20px;
}
.img-remove {
    position: absolute; top: 5px; right: 5px;
    width: 20px; height: 20px; border-radius: 50%;
    background: #C62828; color: #fff; border: none;
    font-size: 11px; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: background var(--t);
}
.img-remove:hover { background: #991B1B; }

.drop-zone {
    border: 1.5px dashed var(--stone); border-radius: var(--r-sm);
    padding: 24px 16px; text-align: center; background: var(--c-50);
    cursor: pointer; transition: background var(--t), border-color var(--t);
}
.drop-zone:hover { background: var(--gold-pale); border-color: rgba(184,150,62,.4); }
.drop-zone input[type=file] { display: none; }
.img-counter { font-size: 11px; color: var(--muted); margin-bottom: 8px; font-family: var(--ff-body); }
.img-counter span { font-weight: 700; color: var(--ink-dk); }

/* Tips card */
.tips-card {
    background: linear-gradient(135deg, var(--c-50), var(--gold-pale));
    border: 1px solid rgba(184,150,62,.2); border-left: 4px solid var(--gold);
    border-radius: var(--r-sm); padding: 14px 18px; margin-top: 16px;
    font-family: var(--ff-body);
}

/* Reveal */
.dash-reveal { opacity:0; transform:translateY(18px); animation:dashReveal .5s var(--ease) forwards; }
@keyframes dashReveal { to{opacity:1;transform:translateY(0)} }
.delay-1 { animation-delay:.07s; }

@media(max-width:768px){
    .pf-card-body { padding: 16px; }
    .img-grid { grid-template-columns: repeat(auto-fill, minmax(70px, 1fr)); gap: 8px; }
}
</style>

<!-- ════════════ HEADER ════════════ -->
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 dash-reveal">
    <div>
        <span class="pf-eyebrow">Katalog</span>
        <h1 class="pf-section-title"><?= $isEdit ? 'Edit Produk' : 'Tambah Produk Baru' ?></h1>
        <p style="font-size:12px;color:var(--muted);margin-top:3px;font-family:var(--ff-body)">Kelola koleksi produk K-ZOR Interior</p>
    </div>
    <a href="/admin/products" class="btn-admin-outline">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<!-- ════════════ FORM CARD ════════════ -->
<div class="pf-card dash-reveal delay-1">
    <div class="pf-card-head">
        <div class="pf-card-title">
            <i class="bi bi-pencil-square"></i>
            <?= $isEdit ? 'Form Edit Produk' : 'Form Produk Baru' ?>
        </div>
        <div class="pf-card-sub">Field bertanda <span style="color:#C62828">*</span> wajib diisi</div>
    </div>
    <div class="pf-card-body">

        <form action="<?= $action ?>" method="post" enctype="multipart/form-data" id="pForm">
            <?= csrf_field() ?>
            <input type="hidden" name="has_variant" id="hidVariant" value="<?= $hasVariant ?>">
            <input type="hidden" name="is_active"   id="hidActive"  value="<?= old('is_active', $product['is_active'] ?? 1) ? 1 : 0 ?>">

            <!-- ── INFORMASI DASAR ── -->
            <div class="sec-label"><i class="bi bi-info-circle"></i> Informasi Dasar</div>

            <div class="mb-3">
                <label class="pf-label">Nama Produk <span class="pf-req">*</span></label>
                <input type="text" name="nama_produk" class="pf-control" required
                       value="<?= esc(old('nama_produk', $product['nama_produk'] ?? '')) ?>"
                       placeholder="Contoh: PVC Wall Panel Motif Marmer">
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-8">
                    <label class="pf-label">Kategori</label>
                    <select name="kategori_id" class="pf-select">
                        <option value="">— Pilih Kategori —</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"
                                <?= old('kategori_id', $product['kategori_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                <?= esc($cat['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="pf-label">Satuan</label>
                    <input type="text" name="satuan" class="pf-control"
                           value="<?= esc(old('satuan', $product['satuan'] ?? '')) ?>"
                           placeholder="pcs / m² / roll">
                </div>
            </div>

            <div class="mb-3">
                <label class="pf-label">Deskripsi</label>
                <textarea name="deskripsi" class="pf-textarea" rows="4"
                          placeholder="Material, dimensi, keunggulan produk..."><?= esc(old('deskripsi', $product['deskripsi'] ?? '')) ?></textarea>
            </div>

            <div class="mb-4">
                <label class="pf-label d-block">Status</label>
                <div class="form-check form-switch d-inline-flex align-items-center gap-2">
                    <input class="form-check-input" type="checkbox" id="chkActive"
                           onchange="document.getElementById('hidActive').value = this.checked ? 1 : 0"
                           <?= old('is_active', $product['is_active'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" style="font-size:13px;font-weight:600;font-family:var(--ff-body)" for="chkActive">
                        Tampilkan di toko
                    </label>
                </div>
            </div>

            <!-- ── TOGGLE VARIANT ── -->
            <div class="toggle-box mb-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="toggle-title">
                            <i class="bi bi-diagram-3 me-2" style="color:var(--gold)"></i>Produk dengan Variant
                        </div>
                        <div class="toggle-sub">Aktifkan jika produk punya pilihan ukuran / motif / warna.</div>
                    </div>
                    <div class="form-check form-switch mb-0 ms-3">
                        <input class="form-check-input" type="checkbox" id="chkVariant"
                               <?= $hasVariant ? 'checked' : '' ?>>
                    </div>
                </div>
            </div>

            <!-- ── PRODUK BIASA (tanpa variant) ── -->
            <div id="simpleBox" class="mb-4" style="<?= $hasVariant ? 'display:none' : '' ?>">
                <div class="sec-label"><i class="bi bi-tag"></i> Harga & Stok</div>
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="pf-label">Harga <span class="pf-req">*</span></label>
                        <div class="pfx-wrap">
                            <span class="pfx">Rp</span>
                            <input type="number" name="harga_default" id="inpHarga" class="pf-control" min="0"
                                   value="<?= esc(old('harga_default', $defaultSku['harga'] ?? '')) ?>"
                                   placeholder="0">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="pf-label">Stok <span class="pf-req">*</span></label>
                        <input type="number" name="stok_default" id="inpStok" class="pf-control" min="0"
                               value="<?= esc(old('stok_default', $defaultSku['stok'] ?? '')) ?>"
                               placeholder="0">
                    </div>
                    <div class="col-md-3">
                        <label class="pf-label">Gambar SKU</label>
                        <div class="sku-img-wrap" id="defaultSkuImgWrap" title="Klik untuk upload"
                             onclick="document.getElementById('defaultSkuFile').click()">
                            <?php if (!empty($defaultSku['gambar'])): ?>
                                <img src="/uploads/products/<?= esc($defaultSku['gambar']) ?>"
                                     id="defaultSkuPreview" alt="SKU">
                                <input type="hidden" name="sku_gambar_default_existing"
                                       value="<?= esc($defaultSku['gambar']) ?>">
                            <?php else: ?>
                                <div class="sku-img-add" id="defaultSkuPreview">📷</div>
                            <?php endif; ?>
                            <input type="file" id="defaultSkuFile" name="sku_gambar_default" accept="image/*"
                                   style="position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;"
                                   onchange="previewDefaultSku(this)">
                        </div>
                        <div class="pf-hint">Opsional</div>
                    </div>
                </div>
            </div>

            <!-- ── VARIANT BUILDER ── -->
            <div id="variantBox" style="<?= $hasVariant ? '' : 'display:none' ?>">
                <div class="sec-label"><i class="bi bi-tags"></i> Opsi Variant</div>

                <div id="optList">
                    <?php foreach ($variantOptions as $oi => $opt): ?>
                    <div class="opt-card" data-idx="<?= $oi ?>">
                        <div class="opt-head">
                            <span class="opt-num"><?= $oi + 1 ?></span>
                            <input type="text" class="pf-control opt-name"
                                   name="options[<?= $oi ?>][name]"
                                   value="<?= esc($opt['option_name']) ?>"
                                   placeholder="Nama opsi: Ukuran / Motif / Warna">
                            <button type="button" class="btn-rm-opt" onclick="rmOpt(this)">×</button>
                        </div>
                        <div class="tags-wrap" id="tags-<?= $oi ?>">
                            <?php foreach ($opt['values'] as $val): ?>
                            <div class="val-tag" data-val="<?= esc($val['value']) ?>">
                                <input type="hidden" name="options[<?= $oi ?>][values][]" value="<?= esc($val['value']) ?>">
                                <?= esc($val['value']) ?>
                                <span class="rm-val" onclick="rmVal(this)">×</span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="add-val-row">
                            <input type="text" placeholder="Ketik nilai, Enter…"
                                   onkeydown="if(event.key==='Enter'){event.preventDefault();doAddVal(this,<?= $oi ?>)}">
                            <button type="button" class="btn-add-val"
                                    onclick="doAddVal(this.previousElementSibling,<?= $oi ?>)">+ Tambah</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <button type="button" class="btn-add-opt mb-4" id="btnAddOpt" onclick="addOpt()">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Opsi Variant
                </button>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="sec-label mb-0"><i class="bi bi-table"></i> Harga & Stok per Variant (SKU)</div>
                    <button type="button" class="btn-gen-sku" onclick="genSkus()">
                        <i class="bi bi-lightning"></i> Generate SKU
                    </button>
                </div>

                <div id="skuBox" style="<?= !empty($skus) ? '' : 'display:none' ?>">
                    <div class="sku-wrap">
                        <table class="sku-tbl" id="skuTbl">
                            <thead>
                                <tr>
                                    <th>Kombinasi</th><th>SKU Code</th><th>Gambar</th>
                                    <th>Harga (Rp)</th><th>Stok</th><th>Aktif</th>
                                </tr>
                            </thead>
                            <tbody id="skuBody">
                            <?php foreach ($skus as $sku):
                                $combo    = json_decode($sku['variant_combination'], true) ?? [];
                                $comboStr = implode(' / ', array_values($combo));
                                $sc       = esc($sku['sku_code']);
                                ?>
                            <tr>
                                <td><?= esc($comboStr) ?></td>
                                <td><span class="sku-badge"><?= $sc ?></span></td>
                                <td>
                                    <div class="sku-img-wrap" title="Klik untuk upload">
                                        <?php if (!empty($sku['gambar'])): ?>
                                            <img src="/uploads/products/<?= esc($sku['gambar']) ?>"
                                                 id="preview-img-<?= $sc ?>" alt="SKU">
                                            <input type="hidden" name="skus[<?= $sc ?>][gambar_existing]"
                                                   value="<?= esc($sku['gambar']) ?>">
                                        <?php else: ?>
                                            <div class="sku-img-add" id="preview-img-<?= $sc ?>">📷</div>
                                        <?php endif; ?>
                                        <input type="file" name="sku_gambar[<?= $sc ?>]" accept="image/*"
                                               onchange="previewSkuImg(this,'<?= addslashes((string)$sc) ?>')">
                                    </div>
                                </td>
                                <td>
                                    <input type="number" class="sku-inp" min="0" placeholder="0"
                                           name="skus[<?= $sc ?>][harga]" value="<?= esc($sku['harga']) ?>">
                                    <input type="hidden" name="skus[<?= $sc ?>][combination]"
                                           value="<?= esc($sku['variant_combination']) ?>">
                                </td>
                                <td><input type="number" class="sku-inp" min="0" placeholder="0"
                                           name="skus[<?= $sc ?>][stok]" value="<?= esc($sku['stok']) ?>"></td>
                                <td><input type="checkbox" class="sku-toggle"
                                           name="skus[<?= $sc ?>][is_active]" value="1"
                                           <?= $sku['is_active'] ? 'checked' : '' ?>></td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="pf-hint mt-2"><i class="bi bi-info-circle me-1"></i>Klik ikon 📷 untuk menambah gambar per variant.</div>
                </div>
            </div>

            <!-- ── FOTO PRODUK ── -->
            <div class="mt-4 mb-4">
                <div class="sec-label"><i class="bi bi-images"></i> Foto Produk</div>
                <div class="img-counter">
                    Tersimpan: <span id="cEx"><?= count($existingImages) ?></span> &nbsp;·&nbsp;
                    Baru: <span id="cNew">0</span> &nbsp;·&nbsp;
                    Total: <span id="cTot"><?= count($existingImages) ?></span> / <span id="cMax">20</span>
                </div>

                <?php if (!empty($existingImages)): ?>
                <div class="img-grid" id="exGrid">
                    <?php foreach ($existingImages as $i => $fname): ?>
                    <div class="img-item" id="ex-<?= $i ?>">
                        <img src="/uploads/products/<?= esc($fname) ?>"
                             onerror="this.src='/assets/img/no-image.jpg'">
                        <?php if ($i === 0): ?><span class="img-badge">Utama</span><?php endif; ?>
                        <button type="button" class="img-remove"
                                onclick="markDel(this,'<?= esc($fname) ?>',<?= $i ?>)">✕</button>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="img-grid" id="newGrid"></div>

                <div class="drop-zone" id="dropZone" onclick="document.getElementById('fGambar').click()">
                    <i class="bi bi-cloud-arrow-up" style="font-size:2rem;color:var(--gold)"></i>
                    <div style="margin-top:8px;font-weight:600;color:var(--ink-dk);font-family:var(--ff-body)">Klik atau seret foto ke sini</div>
                    <div class="pf-hint mt-1">Maks <strong>20 foto</strong> · JPG PNG WEBP · Maks 2 MB/foto</div>
                    <input type="file" id="fGambar" name="gambar[]"
                           accept="image/jpeg,image/png,image/webp" multiple>
                </div>
            </div>

            <!-- ── SUBMIT ── -->
            <div class="d-flex gap-3 mt-4">
                <button type="button" class="btn-admin-gold flex-fill" id="btnSubmit"
                        style="justify-content:center;padding:11px"
                        onclick="doSubmitForm()">
                    <i class="bi bi-<?= $isEdit ? 'check-lg' : 'save' ?> me-2"></i>
                    <?= $isEdit ? 'Update Produk' : 'Simpan Produk' ?>
                </button>
                <a href="/admin/products" class="btn-admin-outline flex-fill"
                   style="justify-content:center;padding:11px">
                    <i class="bi bi-x-lg me-2"></i> Batal
                </a>
            </div>
        </form>

    </div>
</div>

<!-- Tips card -->
<div class="tips-card dash-reveal">
    <div class="d-flex gap-3 align-items-start">
        <i class="bi bi-lightbulb" style="font-size:1.4rem;color:var(--gold);flex-shrink:0"></i>
        <div>
            <strong style="font-size:13px;color:var(--ink-dk)">✨ Tips Pengisian Produk</strong>
            <ul style="font-size:12px;margin:.4rem 0 0;padding-left:1.2rem;color:var(--muted);line-height:1.7">
                <li>Aktifkan <b>Produk dengan Variant</b> jika ada pilihan ukuran / motif / warna.</li>
                <li>Klik <b>Generate SKU</b> setelah mengisi semua opsi dan nilainya.</li>
                <li>Klik ikon 📷 di tabel SKU untuk menambah gambar per variant.</li>
                <li>Isi harga &amp; stok di setiap baris SKU (harga harus &gt; 0).</li>
                <li>Foto pertama akan jadi thumbnail utama di toko. Maksimal <b>20 foto</b>.</li>
            </ul>
        </div>
    </div>
</div>

<script>
/* ══════════════════════════════════════════
   PRODUCT FORM SCRIPT
   Semua notifikasi pakai kzrConfirm() dari layout.
   Tidak ada alert() / confirm() browser.
══════════════════════════════════════════ */

const MAXPIC = 20;
const MAXOPT = 3;
let exCount  = <?= count($existingImages) ?>;
let newFiles = [];
let delFiles = [];
let optCount = <?= count($variantOptions) ?>;
const PROD_ID = <?= $isEdit ? (int)$product['id'] : 0 ?>;

function h(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

/* ── TOGGLE VARIANT ── */
const chkVariant = document.getElementById('chkVariant');
const hidVariant = document.getElementById('hidVariant');

function syncVariant(){
    const on = chkVariant.checked;
    hidVariant.value = on ? 1 : 0;
    document.getElementById('variantBox').style.display = on ? '' : 'none';
    document.getElementById('simpleBox').style.display  = on ? 'none' : '';
    document.getElementById('inpHarga').required = !on;
    document.getElementById('inpStok').required  = !on;
}
chkVariant.addEventListener('change', syncVariant);
syncVariant();

/* ── VARIANT OPTION BUILDER ── */
function addOpt(){
    if(optCount >= MAXOPT){
        kzrConfirm('Batas Maksimal Opsi', 'Maksimal ' + MAXOPT + ' opsi variant yang dapat ditambahkan.', null, 'Mengerti', null);
        return;
    }
    const idx = optCount;
    const card = document.createElement('div');
    card.className = 'opt-card'; card.dataset.idx = idx;
    card.innerHTML = `
        <div class="opt-head">
            <span class="opt-num">${idx+1}</span>
            <input type="text" class="pf-control opt-name" name="options[${idx}][name]"
                   placeholder="Nama opsi: Ukuran / Motif / Warna">
            <button type="button" class="btn-rm-opt" onclick="rmOpt(this)">×</button>
        </div>
        <div class="tags-wrap" id="tags-${idx}"></div>
        <div class="add-val-row">
            <input type="text" placeholder="Ketik nilai, Enter…"
                   onkeydown="if(event.key==='Enter'){event.preventDefault();doAddVal(this,${idx})}">
            <button type="button" class="btn-add-val"
                    onclick="doAddVal(this.previousElementSibling,${idx})">+ Tambah</button>
        </div>`;
    document.getElementById('optList').appendChild(card);
    optCount++;
    reindexOpts();
}

function rmOpt(btn){
    btn.closest('.opt-card').remove();
    optCount = document.querySelectorAll('.opt-card').length;
    reindexOpts();
}

function reindexOpts(){
    document.querySelectorAll('.opt-card').forEach((card, i) => {
        card.dataset.idx = i;
        card.querySelector('.opt-num').textContent = i + 1;
        card.querySelector('.opt-name').name = `options[${i}][name]`;
        card.querySelectorAll('.val-tag input[type=hidden]').forEach(inp => {
            inp.name = `options[${i}][values][]`;
        });
        const inp = card.querySelector('.add-val-row input');
        const btn = card.querySelector('.btn-add-val');
        inp.setAttribute('onkeydown', `if(event.key==='Enter'){event.preventDefault();doAddVal(this,${i})}`);
        btn.setAttribute('onclick',   `doAddVal(this.previousElementSibling,${i})`);
    });
    document.getElementById('btnAddOpt').style.opacity = optCount >= MAXOPT ? '.5' : '1';
}

function doAddVal(inp, optIdx){
    const v = inp.value.trim(); if(!v) return;
    const container = document.getElementById('tags-' + optIdx); if(!container) return;
    const existing = [...container.querySelectorAll('.val-tag')].map(t => t.dataset.val);
    if(existing.includes(v)){ inp.value = ''; return; }
    const tag = document.createElement('div');
    tag.className = 'val-tag'; tag.dataset.val = v;
    tag.innerHTML = `<input type="hidden" name="options[${optIdx}][values][]" value="${h(v)}">${h(v)}<span class="rm-val" onclick="rmVal(this)">×</span>`;
    container.appendChild(tag);
    inp.value = '';
}

function rmVal(span){ span.closest('.val-tag').remove(); }

/* ── GENERATE SKU ── */
function genSkus(){
    const cards = document.querySelectorAll('.opt-card');
    const options = [];
    cards.forEach(card => {
        const name   = card.querySelector('.opt-name').value.trim();
        const values = [...card.querySelectorAll('.val-tag')].map(t => t.dataset.val);
        if(name && values.length) options.push({name, values});
    });
    if(!options.length){
        kzrConfirm('Opsi Kosong', 'Tambahkan minimal 1 opsi variant beserta nilainya sebelum generate SKU.', null, 'Mengerti', null);
        return;
    }
    /* Simpan nilai lama */
    const prev = {};
    document.querySelectorAll('#skuBody tr').forEach(tr => {
        const badge  = tr.querySelector('.sku-badge');
        const hInput = tr.querySelector('input[name*="[harga]"]');
        const sInput = tr.querySelector('input[name*="[stok]"]');
        const aInput = tr.querySelector('input[type=checkbox]');
        const gExist = tr.querySelector('input[name*="[gambar_existing]"]');
        if(badge) prev[badge.textContent.trim()] = {
            harga: hInput ? hInput.value : '',
            stok:  sInput ? sInput.value : '0',
            aktif: aInput ? aInput.checked : true,
            gambar_existing: gExist ? gExist.value : ''
        };
    });
    const combos = cartesian(options.map(o => o.values));
    const tbody  = document.getElementById('skuBody');
    tbody.innerHTML = '';
    combos.forEach(combo => {
        const obj = {};
        options.forEach((o, i) => obj[o.name] = combo[i]);
        const parts = ['KZOR'];
        if(PROD_ID) parts.push('P' + PROD_ID);
        combo.forEach(v => parts.push(v.replace(/[^a-zA-Z0-9]/g, '').toUpperCase().slice(0, 8)));
        const code   = parts.join('-');
        const p      = prev[code] || {};
        const comboJ = JSON.stringify(obj).replace(/"/g, '&quot;');
        const comboS = combo.join(' / ');
        const sc     = h(code);
        tbody.insertAdjacentHTML('beforeend', `
        <tr>
            <td>${h(comboS)}</td>
            <td><span class="sku-badge">${sc}</span></td>
            <td>
                <div class="sku-img-wrap" title="Klik untuk upload"
                     onclick="document.getElementById('sku-file-${sc}').click()">
                    <div class="sku-img-add" id="preview-${sc}">📷</div>
                    <input type="file" id="sku-file-${sc}" name="sku_gambar[${sc}]" accept="image/*"
                           style="position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;"
                           onchange="previewSkuImgNew(this,'${sc}')">
                    ${p.gambar_existing ? `<input type="hidden" name="skus[${sc}][gambar_existing]" value="${h(p.gambar_existing)}">` : ''}
                </div>
            </td>
            <td>
                <input type="number" class="sku-inp" min="0" placeholder="0"
                       name="skus[${sc}][harga]" value="${h(p.harga || '')}">
                <input type="hidden" name="skus[${sc}][combination]" value="${comboJ}">
            </td>
            <td><input type="number" class="sku-inp" min="0" placeholder="0"
                       name="skus[${sc}][stok]" value="${h(p.stok || '0')}"></td>
            <td><input type="checkbox" class="sku-toggle"
                       name="skus[${sc}][is_active]" value="1"
                       ${p.aktif !== false ? 'checked' : ''}></td>
        </tr>`);
    });
    document.getElementById('skuBox').style.display = '';
}

function previewSkuImg(input, skuCode){
    if(!input.files || !input.files[0]) return;
    const r = new FileReader();
    r.onload = e => {
        const wrap = input.closest('.sku-img-wrap');
        if(wrap){
            wrap.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;display:block;">
                <input type="file" name="sku_gambar[${skuCode}]" accept="image/*"
                       style="position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;"
                       onchange="previewSkuImg(this,'${skuCode}')">`;
        }
    };
    r.readAsDataURL(input.files[0]);
}

function previewSkuImgNew(input, safeCode){
    if(!input.files || !input.files[0]) return;
    const r = new FileReader();
    r.onload = e => {
        const p = document.getElementById('preview-' + safeCode);
        if(p) p.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;display:block;">`;
    };
    r.readAsDataURL(input.files[0]);
}

function cartesian(arrs){
    return arrs.reduce((a, c) => {
        const r = [];
        a.forEach(x => c.forEach(y => r.push([].concat(x, y))));
        return r;
    }, [[]]);
}

/* ── MULTI GAMBAR ── */
function updCtr(){
    document.getElementById('cEx').textContent  = exCount;
    document.getElementById('cNew').textContent = newFiles.length;
    document.getElementById('cTot').textContent = exCount + newFiles.length;
}

document.getElementById('fGambar').addEventListener('change', function(){
    const sel     = Array.from(this.files);
    const allowed = MAXPIC - exCount - newFiles.length;
    if(allowed <= 0){
        kzrConfirm('Batas Foto Tercapai', 'Batas maksimal ' + MAXPIC + ' foto sudah tercapai.', null, 'Mengerti', null);
        this.value = ''; return;
    }
    const toAdd = sel.slice(0, allowed);
    if(sel.length > allowed){
        kzrConfirm('Sebagian Foto Diabaikan',
            'Hanya ' + allowed + ' foto lagi yang bisa ditambahkan. ' +
            (sel.length - allowed) + ' foto diabaikan karena melebihi batas.',
            null, 'Mengerti', null);
    }
    toAdd.forEach(f => { newFiles.push(f); renderPreview(f, newFiles.length - 1); });
    updCtr(); this.value = '';
});

function previewDefaultSku(input){
    if(!input.files || !input.files[0]) return;
    const r = new FileReader();
    r.onload = e => {
        const wrap = document.getElementById('defaultSkuImgWrap');
        if(wrap){
            const oldH = wrap.querySelector('input[name="sku_gambar_default_existing"]');
            if(oldH) oldH.remove();
            const preview = document.getElementById('defaultSkuPreview');
            if(preview) preview.outerHTML = `<img id="defaultSkuPreview" src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;display:block;">`;
        }
    };
    r.readAsDataURL(input.files[0]);
}

function renderPreview(file, idx){
    const r = new FileReader();
    r.onload = ev => {
        const d = document.createElement('div');
        d.className = 'img-item'; d.id = 'nw-' + idx;
        d.innerHTML = `<img src="${ev.target.result}">
            <span class="img-badge" style="background:#22C55E">Baru</span>
            <button type="button" class="img-remove" onclick="rmNew(${idx})">✕</button>`;
        document.getElementById('newGrid').appendChild(d);
    };
    r.readAsDataURL(file);
}

function rmNew(idx){
    newFiles.splice(idx, 1);
    document.getElementById('newGrid').innerHTML = '';
    newFiles.forEach((f, i) => renderPreview(f, i));
    updCtr(); rebuildFileInput();
}

function rebuildFileInput(){
    try{
        const dt = new DataTransfer();
        newFiles.forEach(f => dt.items.add(f));
        document.getElementById('fGambar').files = dt.files;
    }catch(e){}
}

function markDel(btn, fname, idx){
    const item = document.getElementById('ex-' + idx);
    if(delFiles.includes(fname)){
        delFiles = delFiles.filter(f => f !== fname);
        item.style.opacity = '1'; item.style.border = '1px solid var(--border)';
        btn.style.background = '#C62828'; btn.textContent = '✕';
        document.getElementById('del-' + idx)?.remove();
        exCount++;
    } else {
        delFiles.push(fname);
        item.style.opacity = '.4'; item.style.border = '1.5px dashed #C62828';
        btn.style.background = '#6b7280'; btn.textContent = '↩';
        const inp = document.createElement('input');
        inp.type = 'hidden'; inp.name = 'hapus_gambar[]';
        inp.value = fname; inp.id = 'del-' + idx;
        document.getElementById('pForm').appendChild(inp);
        exCount--;
    }
    updCtr();
}

/* Drag & drop */
const dz = document.getElementById('dropZone');
dz.addEventListener('dragover',  e => { e.preventDefault(); dz.style.background = 'var(--gold-pale)'; });
dz.addEventListener('dragleave', () => dz.style.background = 'var(--c-50)');
dz.addEventListener('drop', e => {
    e.preventDefault(); dz.style.background = 'var(--c-50)';
    const files = [...e.dataTransfer.files].filter(f => f.type.startsWith('image/'));
    const dt = new DataTransfer(); files.forEach(f => dt.items.add(f));
    document.getElementById('fGambar').files = dt.files;
    document.getElementById('fGambar').dispatchEvent(new Event('change'));
});

/* ── SUBMIT — validasi via kzrConfirm, bukan alert() ── */
function doSubmitForm(){
    rebuildFileInput();

    if(chkVariant.checked){
        const rows = document.querySelectorAll('#skuBody tr');
        if(!rows.length){
            kzrConfirm('SKU Belum Dibuat',
                'Klik tombol "Generate SKU" terlebih dahulu sebelum menyimpan produk.',
                null, 'Mengerti', null);
            return;
        }
        let allOk = true;
        rows.forEach(tr => {
            const hInp = tr.querySelector('input[name*="[harga]"]');
            if(hInp && (hInp.value === '' || parseFloat(hInp.value) <= 0)) allOk = false;
        });
        if(!allOk){
            kzrConfirm('Harga Belum Diisi',
                'Semua variant harus memiliki harga yang diisi dan lebih dari 0.',
                null, 'Mengerti', null);
            return;
        }
    }

    if(exCount + newFiles.length > MAXPIC){
        kzrConfirm('Terlalu Banyak Foto',
            'Total foto tidak boleh lebih dari ' + MAXPIC + '. Hapus beberapa foto terlebih dahulu.',
            null, 'Mengerti', null);
        return;
    }

    /* Semua validasi lolos → submit */
    document.getElementById('pForm').submit();
}
</script>

<?php $this->endSection() ?>
