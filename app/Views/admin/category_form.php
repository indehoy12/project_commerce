<?php $this->extend('layouts/admin') ?>
<?php $this->section('content') ?>

<style>
/* ═══════════════════════════════════════
   KATEGORI FORM — K-ZOR Admin
   Selaras penuh dengan layouts/admin.php
═══════════════════════════════════════ */

.catf-eyebrow {
    display: block; font-size: 9px; font-weight: 700;
    letter-spacing: 3px; text-transform: uppercase;
    color: var(--gold); margin-bottom: 4px;
}
.catf-section-title {
    font-family: var(--ff-display);
    font-size: clamp(1.4rem, 2.5vw, 1.9rem);
    font-weight: 600; color: var(--ink-dk); line-height: 1.2;
}

/* ── Form Card ── */
.catf-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    overflow: hidden; box-shadow: var(--sh-sm);
    max-width: 680px; margin: 0 auto;
}

/* ── Card Header ── */
.catf-card-header {
    background: var(--ink-dk);
    padding: 20px 26px;
    display: flex; align-items: center; gap: 14px;
    position: relative; overflow: hidden;
}
.catf-card-header::before {
    content: '';
    position: absolute; top: -40px; right: -40px;
    width: 160px; height: 160px; border-radius: 50%;
    background: radial-gradient(circle, rgba(184,150,62,.12) 0%, transparent 70%);
    pointer-events: none;
}
.catf-header-icon {
    width: 40px; height: 40px; border-radius: var(--r-sm);
    background: rgba(255,255,255,.08);
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; flex-shrink: 0; position: relative; z-index: 1;
}
.catf-header-text { position: relative; z-index: 1; }
.catf-header-title {
    font-family: var(--ff-display);
    font-size: 1.15rem; font-weight: 600; color: var(--white); line-height: 1; margin-bottom: 3px;
}
.catf-header-sub { font-size: 11px; color: rgba(255,255,255,.35); font-family: var(--ff-body); }

/* ── Card Body ── */
.catf-card-body { padding: 28px; }

/* ── Field Group ── */
.catf-field { margin-bottom: 22px; }
.catf-field:last-child { margin-bottom: 0; }

/* ── Form Label ── */
.catf-label {
    display: block;
    font-size: 10px; font-weight: 700;
    letter-spacing: 1.5px; text-transform: uppercase;
    color: var(--ink-lt); margin-bottom: 8px;
    font-family: var(--ff-body);
}
.catf-label .req { color: #EF4444; margin-left: 2px; }

/* ── Input ── */
.catf-input {
    width: 100%;
    border: 1.5px solid var(--border);
    border-radius: var(--r-sm);
    padding: 11px 16px;
    background: var(--c-50);
    font-family: var(--ff-body);
    font-size: 14px; color: var(--ink-dk);
    transition: border-color var(--t), background var(--t), box-shadow var(--t);
    outline: none; display: block;
}
.catf-input:focus {
    border-color: var(--gold); background: var(--white);
    box-shadow: 0 0 0 3px rgba(184,150,62,.12);
}
.catf-input::placeholder { color: var(--muted); }
.catf-input.is-invalid { border-color: #EF4444; box-shadow: 0 0 0 3px rgba(239,68,68,.1); }

/* ── Field hint ── */
.catf-hint {
    font-size: 11px; color: var(--muted);
    margin-top: 7px; display: flex; align-items: center; gap: 5px;
    font-family: var(--ff-body);
}
.catf-hint i { font-size: 10px; color: var(--gold); }

/* ── Slug preview ── */
.catf-slug-preview {
    display: none; margin-top: 10px;
    background: var(--gold-pale);
    border: 1px solid rgba(184,150,62,.25);
    border-radius: var(--r-xs); padding: 8px 14px;
    font-size: 12px; color: var(--gold-dk);
    align-items: center; gap: 7px;
    font-family: var(--ff-body);
}
.catf-slug-preview.show { display: flex; }
.catf-slug-preview i { font-size: 11px; flex-shrink: 0; }
.catf-slug-preview code {
    font-family: 'Courier New', monospace;
    font-size: 11px; color: var(--gold-dk); font-weight: 700;
}

/* ── Validation inline error ── */
.catf-field-error {
    font-size: 11.5px; color: #B91C1C;
    margin-top: 6px; display: flex; align-items: center; gap: 5px;
    font-family: var(--ff-body);
}
.catf-field-error i { font-size: 11px; flex-shrink: 0; }

/* ── Server-side error box ── */
.catf-error-box {
    background: #FEF2F2; border: 1px solid #FECACA;
    border-left: 3px solid #EF4444;
    border-radius: var(--r-sm); padding: 14px 18px;
    margin: 0 auto 22px; max-width: 680px;
    display: flex; gap: 12px; align-items: flex-start;
    font-size: 13px; color: #B91C1C;
    font-family: var(--ff-body);
    animation: catfReveal .45s var(--ease) forwards;
}
.catf-error-box i { font-size: 16px; flex-shrink: 0; margin-top: 1px; }
.catf-error-box ul { margin: 0; padding-left: 16px; line-height: 1.75; }

/* ── Divider ── */
.catf-divider { height: 1px; background: var(--border); margin: 24px 0; }

/* ── Footer actions ── */
.catf-footer {
    display: flex; gap: 10px; padding: 18px 28px;
    border-top: 1px solid var(--border);
    background: var(--c-50); flex-wrap: wrap;
}

/* ── Tips Card ── */
.catf-tips {
    background: var(--card); border: 1px solid var(--border);
    border-left: 3px solid var(--gold);
    border-radius: var(--r-md); padding: 18px 20px;
    margin: 20px auto 0; max-width: 680px;
    display: flex; gap: 14px; align-items: flex-start;
    font-size: 13px; color: var(--ink);
    font-family: var(--ff-body);
}
.catf-tips-icon { font-size: 22px; flex-shrink: 0; color: var(--gold-dk); }
.catf-tips-title {
    font-family: var(--ff-display); font-size: 1rem;
    font-weight: 600; color: var(--ink-dk); margin-bottom: 8px;
}
.catf-tips ul {
    margin: 0; padding-left: 16px;
    color: var(--ink-lt); font-size: 12px; line-height: 1.85;
}
.catf-tips code {
    background: var(--c-100); border: 1px solid var(--border);
    padding: 1px 6px; border-radius: 4px; font-size: 11px;
    font-family: 'Courier New', monospace; color: var(--ink-dk);
}

/* ── Reveal ── */
.catf-reveal { opacity:0; transform:translateY(16px); animation:catfReveal .45s var(--ease) forwards; }
@keyframes catfReveal { to{opacity:1;transform:translateY(0)} }
.cfr-1{animation-delay:.06s} .cfr-2{animation-delay:.12s} .cfr-3{animation-delay:.18s}

@media(max-width:576px){
    .catf-card-body, .catf-footer { padding: 18px 16px; }
    .catf-footer { flex-direction: column; }
    .catf-footer > * { width: 100%; justify-content: center; }
    .catf-tips { padding: 14px 16px; }
}
</style>

<!-- ════════ HEADER ════════ -->
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 catf-reveal">
    <div>
        <span class="catf-eyebrow">Manajemen Katalog</span>
        <h1 class="catf-section-title">
            <?= isset($category) ? 'Edit Kategori' : 'Tambah Kategori Baru' ?>
        </h1>
        <p style="font-size:12px;color:var(--muted);margin-top:3px;font-family:var(--ff-body)">Kelompokkan produk furniture &amp; interior K-ZOR</p>
    </div>
    <a href="/admin/categories" class="btn-admin-outline catf-reveal cfr-1">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<!-- ════════ ERROR BOX (server-side validation) ════════ -->
<?php if (session()->getFlashdata('errors')): ?>
<div class="catf-error-box catf-reveal">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <div>
        <strong style="display:block;margin-bottom:4px">Terdapat kesalahan:</strong>
        <ul>
            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
<?php endif; ?>

<!-- ════════ FORM CARD ════════ -->
<div class="catf-card catf-reveal cfr-2">

    <!-- Header -->
    <div class="catf-card-header">
        <div class="catf-header-icon">
            <?= isset($category) ? '✏️' : '🏷️' ?>
        </div>
        <div class="catf-header-text">
            <div class="catf-header-title">
                <?= isset($category) ? 'Form Edit Kategori' : 'Form Kategori Baru' ?>
            </div>
            <div class="catf-header-sub">Field bertanda <span style="color:#FCA5A5">*</span> wajib diisi</div>
        </div>
    </div>

    <!-- Form -->
    <form id="catForm"
          action="<?= isset($category) ? '/admin/categories/update/' . $category['id'] : '/admin/categories/store' ?>"
          method="post"
          novalidate>
        <?= csrf_field() ?>

        <div class="catf-card-body">

            <!-- Nama Kategori -->
            <div class="catf-field">
                <label class="catf-label" for="nama_kategori">
                    Nama Kategori <span class="req">*</span>
                </label>
                <input type="text"
                       id="nama_kategori"
                       name="nama_kategori"
                       class="catf-input <?= session()->getFlashdata('errors') ? 'is-invalid' : '' ?>"
                       value="<?= esc(old('nama_kategori', $category['nama_kategori'] ?? '')) ?>"
                       placeholder="Contoh: Kursi, Meja, Lampu Hias"
                       autocomplete="off"
                       required>
                <div class="catf-hint">
                    <i class="bi bi-info-circle"></i>
                    Nama kategori akan tampil di toko online dan digunakan sebagai filter produk.
                </div>
            </div>

            <div class="catf-divider"></div>

            <!-- Slug -->
            <div class="catf-field">
                <label class="catf-label" for="slug">Slug URL</label>
                <input type="text"
                       id="slug"
                       name="slug"
                       class="catf-input"
                       value="<?= esc(old('slug', $category['slug'] ?? '')) ?>"
                       placeholder="Digenerate otomatis dari nama kategori"
                       autocomplete="off">
                <div class="catf-hint">
                    <i class="bi bi-link-45deg"></i>
                    Digunakan untuk URL filter. Kosongkan untuk generate otomatis dari nama.
                </div>
                <div class="catf-slug-preview" id="slugPreview">
                    <i class="bi bi-globe"></i>
                    <span>Preview: <code id="previewText"></code></span>
                </div>
            </div>

        </div><!-- /catf-card-body -->

        <!-- Footer Actions -->
        <div class="catf-footer">
            <?php if (isset($category)): ?>
                <!-- Edit mode: tombol simpan dengan konfirmasi -->
                <button type="button" class="btn-admin-gold" style="flex:1;justify-content:center"
                    onclick="catfSubmitConfirm()">
                    <i class="bi bi-check-lg"></i> Update Kategori
                </button>
            <?php else: ?>
                <!-- Create mode: submit langsung -->
                <button type="submit" class="btn-admin-gold" style="flex:1;justify-content:center">
                    <i class="bi bi-save"></i> Simpan Kategori
                </button>
            <?php endif; ?>
            <a href="/admin/categories" class="btn-admin-outline" style="flex:1;justify-content:center">
                <i class="bi bi-x-lg"></i> Batal
            </a>
        </div>

    </form>
</div>

<!-- ════════ TIPS ════════ -->
<div class="catf-tips catf-reveal cfr-3">
    <div class="catf-tips-icon"><i class="bi bi-lightbulb"></i></div>
    <div>
        <div class="catf-tips-title">Tips mengisi kategori</div>
        <ul>
            <li>Nama kategori sebaiknya singkat, jelas, dan mudah diingat — contoh: <em>Kursi</em>, <em>Meja</em>, <em>Pencahayaan</em>.</li>
            <li>Slug dibuat otomatis dari nama — contoh: <em>Kursi Kayu</em> → <code>kursi-kayu</code>.</li>
            <li>Slug hanya boleh mengandung huruf kecil, angka, dan tanda hubung <code>-</code>.</li>
            <li>Kategori yang memiliki produk tidak bisa dihapus untuk menjaga integritas data.</li>
        </ul>
    </div>
</div>

<script>
/* ════════════════════════════════════════
   KATEGORI FORM — Script
   Semua konfirmasi pakai kzrConfirm() dari layout,
   tidak ada alert() / confirm() browser sama sekali.
════════════════════════════════════════ */

/* ── Slug auto-generate ── */
var namaInput  = document.getElementById('nama_kategori');
var slugInput  = document.getElementById('slug');
var preview    = document.getElementById('slugPreview');
var previewTxt = document.getElementById('previewText');

function toSlug(str) {
    return str.toLowerCase().trim()
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .replace(/^-|-$/g, '');
}

function refreshPreview() {
    var val = slugInput.value.trim();
    if (val) {
        previewTxt.textContent = '/shop/kategori/' + val;
        preview.classList.add('show');
    } else {
        preview.classList.remove('show');
    }
}

if (namaInput) {
    namaInput.addEventListener('input', function () {
        if (!slugInput.dataset.manual) {
            slugInput.value = toSlug(this.value);
            refreshPreview();
        }
    });
}

if (slugInput) {
    slugInput.addEventListener('input', function () {
        /* Bersihkan input: hapus karakter tidak valid saat mengetik */
        var clean = this.value.replace(/[^a-z0-9-]/g, '').replace(/-+/g, '-');
        if (clean !== this.value) this.value = clean;
        slugInput.dataset.manual = this.value ? 'true' : '';
        refreshPreview();
    });
    if (slugInput.value) refreshPreview();
}

/* ── Client-side validation (tanpa alert) ── */
function catfValidate() {
    var nama = namaInput ? namaInput.value.trim() : '';
    if (!nama) {
        /* Tandai field invalid */
        if (namaInput) {
            namaInput.classList.add('is-invalid');
            namaInput.focus();
        }
        /* Tampilkan modal error via kzrConfirm */
        kzrConfirm(
            'Data Tidak Lengkap',
            'Nama Kategori wajib diisi sebelum menyimpan.',
            null,
            'Mengerti',
            'danger'
        );
        return false;
    }
    var slug = slugInput ? slugInput.value.trim() : '';
    if (slug && !/^[a-z0-9-]+$/.test(slug)) {
        if (slugInput) {
            slugInput.classList.add('is-invalid');
            slugInput.focus();
        }
        kzrConfirm(
            'Slug Tidak Valid',
            'Slug hanya boleh berisi huruf kecil, angka, dan tanda hubung (-). Contoh: kursi-kayu',
            null,
            'Mengerti',
            'danger'
        );
        return false;
    }
    return true;
}

/* Hapus class is-invalid saat user mulai mengetik */
[namaInput, slugInput].forEach(function(el) {
    if (el) el.addEventListener('input', function() { this.classList.remove('is-invalid'); });
});

/* ── Submit konfirmasi (mode edit) ── */
function catfSubmitConfirm() {
    if (!catfValidate()) return;
    kzrConfirm(
        'Update Kategori',
        'Apakah Anda yakin ingin menyimpan perubahan pada kategori ini?',
        null,
        'Ya, Update',
        'success',
        function () { document.getElementById('catForm').submit(); }
    );
}

/* ── Override submit form agar validasi jalan di mode create ── */
var catForm = document.getElementById('catForm');
if (catForm) {
    catForm.addEventListener('submit', function(e) {
        if (!catfValidate()) {
            e.preventDefault();
            return false;
        }
    });
}
</script>

<?php $this->endSection() ?>
