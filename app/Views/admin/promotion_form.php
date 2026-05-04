<?php $this->extend('layouts/admin') ?>
<?php $this->section('content') ?>

<?php
$isEdit     = isset($promotion) && !empty($promotion);
$action     = $isEdit
    ? '/admin/promotions/update/' . $promotion['id']
    : '/admin/promotions/store';
$targets    = $targets ?? [];
$targetType = 'all';
$targetIds  = [];
if (!empty($targets)) {
    $targetType = $targets[0]['target_type'];
    $targetIds  = array_column($targets, 'target_id');
}
?>

<style>
/* ═══════════════════════════════════════
   PROMOTION FORM — K-ZOR Admin
   Selaras penuh dengan layouts/admin.php
═══════════════════════════════════════ */

.prf-eyebrow {
    display: block; font-size: 9px; font-weight: 700;
    letter-spacing: 3px; text-transform: uppercase;
    color: var(--gold); margin-bottom: 4px;
}
.prf-section-title {
    font-family: var(--ff-display);
    font-size: clamp(1.5rem, 2.5vw, 2rem);
    font-weight: 600; color: var(--ink-dk); line-height: 1.2;
}

/* ── Form card ── */
.prf-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--r-md); overflow: hidden;
    box-shadow: var(--sh-sm); margin-bottom: 20px;
}
.prf-card-head {
    padding: 14px 22px; border-bottom: 1px solid var(--border);
    background: var(--c-50); display: flex; align-items: center; gap: 10px;
}
.prf-card-title {
    font-size: 10px; font-weight: 700; letter-spacing: 1.5px;
    text-transform: uppercase; color: var(--gold-dk);
    display: flex; align-items: center; gap: 6px; flex: 1;
}
.prf-card-sub { font-size: 11px; color: var(--muted); font-family: var(--ff-body); }
.prf-card-body { padding: 22px; }

/* Section label */
.sec-label {
    font-size: 9px; font-weight: 700; letter-spacing: 2px;
    text-transform: uppercase; color: var(--gold-dk);
    display: flex; align-items: center; gap: 8px; margin-bottom: 14px;
}
.sec-label::after { content: ''; flex: 1; height: 1px; background: var(--border); }

/* Form fields */
.prf-label {
    display: block; font-size: 10px; font-weight: 700;
    letter-spacing: 1px; text-transform: uppercase;
    color: var(--muted); margin-bottom: 6px; font-family: var(--ff-body);
}
.prf-req { color: #C62828; }

.prf-control, .prf-select {
    width: 100%; border: 1px solid var(--border);
    border-radius: var(--r-xs); padding: 9px 13px;
    font-family: var(--ff-body); font-size: 13px;
    color: var(--ink); background: var(--card);
    outline: none; transition: border-color var(--t), box-shadow var(--t);
    display: block;
}
.prf-control:focus, .prf-select:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(184,150,62,.1);
}
.prf-control::placeholder { color: var(--muted); }
.prf-hint { font-size: 11px; color: var(--muted); margin-top: 4px; font-family: var(--ff-body); }

/* Prefix / suffix wrap */
.pfx-wrap { position: relative; }
.pfx-wrap .pfx {
    position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
    color: var(--muted); font-weight: 600; font-size: 12px;
    pointer-events: none; z-index: 2;
}
.pfx-wrap .prf-control { padding-left: 36px; }

.sfx-wrap { position: relative; }
.sfx-wrap .sfx {
    position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
    color: var(--muted); font-weight: 600; font-size: 12px;
    pointer-events: none; z-index: 2;
}
.sfx-wrap .prf-control { padding-right: 36px; }

/* Discount type cards */
.disc-type-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 16px; }
.disc-type-card {
    border: 1.5px solid var(--border); border-radius: var(--r-sm);
    padding: 14px 16px; cursor: pointer; text-align: center;
    background: var(--card); transition: all var(--t);
}
.disc-type-card:hover { border-color: var(--gold); background: var(--gold-pale); }
.disc-type-card.selected {
    border-color: var(--gold); background: var(--gold-pale);
    box-shadow: 0 0 0 2px rgba(184,150,62,.15);
}
.disc-type-icon  { font-size: 1.5rem; margin-bottom: 4px; line-height: 1; }
.disc-type-label { font-weight: 700; font-size: 13px; color: var(--ink-dk); font-family: var(--ff-body); }
.disc-type-desc  { font-size: 11px; color: var(--muted); margin-top: 3px; font-family: var(--ff-body); }

/* Target option cards */
.target-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 14px; }
.target-card {
    border: 1.5px solid var(--border); border-radius: var(--r-sm);
    padding: 13px 14px; cursor: pointer; background: var(--card);
    transition: all var(--t);
}
.target-card:hover { border-color: var(--gold); background: var(--gold-pale); }
.target-card.selected {
    border-color: var(--gold); background: var(--gold-pale);
    box-shadow: 0 0 0 2px rgba(184,150,62,.15);
}
.target-title { font-weight: 700; font-size: 13px; color: var(--ink-dk); font-family: var(--ff-body); }
.target-desc  { font-size: 11px; color: var(--muted); margin-top: 3px; font-family: var(--ff-body); }

/* Picker list */
.picker-list {
    max-height: 260px; overflow-y: auto;
    border: 1px solid var(--border); border-radius: var(--r-xs); padding: 6px;
    background: var(--card);
}
.picker-list::-webkit-scrollbar { width: 4px; }
.picker-list::-webkit-scrollbar-thumb { background: var(--stone); border-radius: 4px; }
.picker-item {
    display: flex; align-items: center; gap: 10px;
    padding: 8px 10px; border-radius: var(--r-xs);
    cursor: pointer; transition: background var(--t);
}
.picker-item:hover { background: var(--c-50); }
.picker-item input { width: 15px; height: 15px; accent-color: var(--gold); cursor: pointer; flex-shrink: 0; }
.picker-item label { cursor: pointer; font-size: 13px; flex: 1; color: var(--ink); font-family: var(--ff-body); }

/* Toggle active */
.toggle-box {
    background: linear-gradient(135deg, var(--c-50), var(--gold-pale));
    border: 1px solid rgba(184,150,62,.25);
    border-radius: var(--r-sm); padding: 14px 18px; margin-bottom: 18px;
}
.form-switch .form-check-input { width: 2.8rem; height: 1.4rem; cursor: pointer; }
.form-switch .form-check-input:checked { background-color: var(--gold); border-color: var(--gold); }

/* Validation state */
.prf-control.is-invalid { border-color: #EF4444; box-shadow: 0 0 0 3px rgba(239,68,68,.1); }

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
    .disc-type-grid { grid-template-columns: 1fr 1fr; }
    .target-grid    { grid-template-columns: 1fr; }
    .prf-card-body  { padding: 16px; }
}
</style>

<!-- ════════════ HEADER ════════════ -->
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 dash-reveal">
    <div>
        <span class="prf-eyebrow">Katalog</span>
        <h1 class="prf-section-title"><?= $isEdit ? 'Edit Promo' : 'Tambah Promo Baru' ?></h1>
        <p style="font-size:12px;color:var(--muted);margin-top:3px;font-family:var(--ff-body)">Buat dan kelola promo diskon K-ZOR Interior</p>
    </div>
    <a href="/admin/promotions" class="btn-admin-outline">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<!-- ════════════ FORM CARD ════════════ -->
<div class="prf-card dash-reveal delay-1">
    <div class="prf-card-head">
        <div class="prf-card-title">
            <i class="bi bi-tag"></i>
            <?= $isEdit ? 'Form Edit Promo' : 'Form Promo Baru' ?>
        </div>
        <div class="prf-card-sub">Field bertanda <span style="color:#C62828">*</span> wajib diisi</div>
    </div>
    <div class="prf-card-body">

        <form action="<?= $action ?>" method="post" id="promoForm" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="is_active" id="hidIsActive" value="0">

            <!-- ── INFORMASI PROMO ── -->
            <div class="sec-label"><i class="bi bi-info-circle"></i> Informasi Promo</div>

            <div class="mb-3">
                <label class="prf-label">Nama Promo <span class="prf-req">*</span></label>
                <input type="text" name="nama_promo" id="inpNamaPromo" class="prf-control" required
                       value="<?= esc(old('nama_promo', $promotion['nama_promo'] ?? '')) ?>"
                       placeholder="Contoh: Flash Sale Lebaran, Diskon Akhir Tahun">
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="prf-label">Tanggal Mulai <span class="prf-req">*</span></label>
                    <input type="datetime-local" name="start_date" id="inpStartDate" class="prf-control" required
                           value="<?= esc(old('start_date', isset($promotion['start_date']) ? date('Y-m-d\TH:i', strtotime($promotion['start_date'])) : '')) ?>">
                </div>
                <div class="col-md-6">
                    <label class="prf-label">Tanggal Selesai <span class="prf-req">*</span></label>
                    <input type="datetime-local" name="end_date" id="inpEndDate" class="prf-control" required
                           value="<?= esc(old('end_date', isset($promotion['end_date']) ? date('Y-m-d\TH:i', strtotime($promotion['end_date'])) : '')) ?>">
                </div>
            </div>

            <!-- Status aktif -->
            <div class="toggle-box mb-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div style="font-size:14px;font-weight:700;color:var(--ink-dk);font-family:var(--ff-body)">
                            <i class="bi bi-toggle-on me-2" style="color:var(--gold)"></i>Status Promo
                        </div>
                        <div style="font-size:11px;color:var(--muted);margin-top:2px;font-family:var(--ff-body)">Aktifkan agar promo langsung berlaku di toko</div>
                    </div>
                    <div class="form-check form-switch mb-0 ms-3">
                        <input class="form-check-input" type="checkbox" id="chkAktif"
                               <?= old('is_active', $promotion['is_active'] ?? 1) ? 'checked' : '' ?>>
                    </div>
                </div>
            </div>

            <!-- ── JENIS & NILAI DISKON ── -->
            <div class="sec-label"><i class="bi bi-scissors"></i> Jenis & Nilai Diskon</div>

            <?php $selType = old('discount_type', $promotion['discount_type'] ?? 'percent'); ?>
            <div class="disc-type-grid">
                <div class="disc-type-card <?= $selType === 'percent' ? 'selected' : '' ?>"
                     onclick="setDiscType('percent', this)">
                    <div class="disc-type-icon">%</div>
                    <div class="disc-type-label">Persentase</div>
                    <div class="disc-type-desc">Diskon sekian persen dari harga</div>
                </div>
                <div class="disc-type-card <?= $selType === 'nominal' ? 'selected' : '' ?>"
                     onclick="setDiscType('nominal', this)">
                    <div class="disc-type-icon">Rp</div>
                    <div class="disc-type-label">Nominal</div>
                    <div class="disc-type-desc">Potongan harga tetap (Rp)</div>
                </div>
            </div>
            <input type="hidden" name="discount_type" id="hidDiscType"
                   value="<?= esc(old('discount_type', $promotion['discount_type'] ?? 'percent')) ?>">

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="prf-label">Nilai Diskon <span class="prf-req">*</span></label>
                    <div id="discValWrap"><!-- diisi JS --></div>
                </div>
                <div class="col-md-4" id="maxDiscCol"
                     style="<?= $selType === 'nominal' ? 'display:none' : '' ?>">
                    <label class="prf-label">Maks. Potongan (Rp)</label>
                    <div class="pfx-wrap">
                        <span class="pfx">Rp</span>
                        <input type="number" name="max_discount" class="prf-control" min="0"
                               value="<?= esc(old('max_discount', $promotion['max_discount'] ?? '')) ?>"
                               placeholder="Kosongkan jika tidak ada batas">
                    </div>
                    <div class="prf-hint">Opsional. Batas maks. diskon persen.</div>
                </div>
                <div class="col-md-4">
                    <label class="prf-label">Min. Pembelian (Rp)</label>
                    <div class="pfx-wrap">
                        <span class="pfx">Rp</span>
                        <input type="number" name="min_purchase" class="prf-control" min="0"
                               value="<?= esc(old('min_purchase', $promotion['min_purchase'] ?? '')) ?>"
                               placeholder="0 = tidak ada min.">
                    </div>
                </div>
            </div>

            <!-- ── TARGET PROMO ── -->
            <div class="sec-label"><i class="bi bi-bullseye"></i> Target Promo</div>

            <?php $selTarget = old('target_type', $targetType); ?>
            <div class="target-grid">
                <div class="target-card <?= $selTarget === 'all' ? 'selected' : '' ?>"
                     onclick="setTarget('all', this)">
                    <div class="target-title">🌐 Semua Produk</div>
                    <div class="target-desc">Berlaku untuk seluruh produk di toko</div>
                </div>
                <div class="target-card <?= $selTarget === 'product' ? 'selected' : '' ?>"
                     onclick="setTarget('product', this)">
                    <div class="target-title">📦 Produk Tertentu</div>
                    <div class="target-desc">Pilih satu atau beberapa produk</div>
                </div>
                <div class="target-card <?= $selTarget === 'category' ? 'selected' : '' ?>"
                     onclick="setTarget('category', this)">
                    <div class="target-title">🗂️ Kategori</div>
                    <div class="target-desc">Semua produk di kategori tertentu</div>
                </div>
            </div>
            <input type="hidden" name="target_type" id="hidTargetType" value="<?= esc($selTarget) ?>">

            <!-- Pilih Produk -->
            <div id="productPicker" class="mb-4"
                 style="<?= $selTarget === 'product' ? '' : 'display:none' ?>">
                <label class="prf-label">Pilih Produk <span class="prf-req">*</span></label>
                <div class="picker-list">
                    <?php foreach ($products as $p): ?>
                    <div class="picker-item">
                        <input type="checkbox" name="target_ids[]"
                               value="<?= $p['id'] ?>" id="pp-<?= $p['id'] ?>"
                               <?= in_array($p['id'], $targetIds) ? 'checked' : '' ?>>
                        <label for="pp-<?= $p['id'] ?>">
                            <?= esc($p['nama_produk']) ?>
                            <?php if ($p['has_variant']): ?>
                                <span style="font-size:10px;color:var(--gold-dk);margin-left:4px;font-weight:700">Variant</span>
                            <?php endif; ?>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="prf-hint">Centang minimal 1 produk.</div>
            </div>

            <!-- Pilih Kategori -->
            <div id="categoryPicker" class="mb-4"
                 style="<?= $selTarget === 'category' ? '' : 'display:none' ?>">
                <label class="prf-label">Pilih Kategori <span class="prf-req">*</span></label>
                <div class="picker-list">
                    <?php foreach ($categories as $cat): ?>
                    <div class="picker-item">
                        <input type="checkbox" name="target_ids[]"
                               value="<?= $cat['id'] ?>" id="cp-<?= $cat['id'] ?>"
                               <?= in_array($cat['id'], $targetIds) ? 'checked' : '' ?>>
                        <label for="cp-<?= $cat['id'] ?>"><?= esc($cat['nama_kategori']) ?></label>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="prf-hint">Centang minimal 1 kategori.</div>
            </div>

            <!-- ── SUBMIT ── -->
            <div class="d-flex gap-3 mt-4">
                <button type="button" class="btn-admin-gold flex-fill"
                        style="justify-content:center;padding:11px"
                        onclick="prfSubmit()">
                    <i class="bi bi-<?= $isEdit ? 'check-lg' : 'save' ?> me-2"></i>
                    <?= $isEdit ? 'Update Promo' : 'Simpan Promo' ?>
                </button>
                <a href="/admin/promotions" class="btn-admin-outline flex-fill"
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
            <strong style="font-size:13px;color:var(--ink-dk)">✨ Tips Promo</strong>
            <ul style="font-size:12px;margin:.4rem 0 0;padding-left:1.2rem;color:var(--muted);line-height:1.7">
                <li><b>Persentase</b>: cocok untuk diskon relatif, bisa dibatasi nominal maks.</li>
                <li><b>Nominal</b>: potongan tetap, mudah dikomunikasikan ke pelanggan.</li>
                <li>Target <b>Semua Produk</b> cocok untuk flash sale atau promo hari besar.</li>
                <li>Pastikan tanggal mulai &amp; selesai sudah benar sebelum disimpan.</li>
            </ul>
        </div>
    </div>
</div>

<script>
/* ════════════════════════════════════════
   PROMOTION FORM SCRIPT
   Semua validasi & konfirmasi pakai kzrConfirm() dari layout.
   Tidak ada alert() / confirm() browser.
════════════════════════════════════════ */

/* ── is_active sync ── */
var chkAktif   = document.getElementById('chkAktif');
var hidIsActive = document.getElementById('hidIsActive');
function syncAktif(){ hidIsActive.value = chkAktif.checked ? 1 : 0; }
chkAktif.addEventListener('change', syncAktif);
syncAktif();

/* ── DISCOUNT TYPE ── */
var discVal     = <?= json_encode(old('discount_value', $promotion['discount_value'] ?? '')) ?>;
var currentType = document.getElementById('hidDiscType').value;

function renderDiscInput(type){
    var wrap = document.getElementById('discValWrap');
    if(type === 'percent'){
        wrap.innerHTML =
            '<div class="sfx-wrap">' +
                '<input type="number" name="discount_value" id="inpDiscVal" class="prf-control" ' +
                       'min="0.01" max="100" step="0.01" ' +
                       'value="' + (discVal || '') + '" placeholder="Contoh: 20">' +
                '<span class="sfx">%</span>' +
            '</div>';
        document.getElementById('maxDiscCol').style.display = '';
    } else {
        wrap.innerHTML =
            '<div class="pfx-wrap">' +
                '<span class="pfx">Rp</span>' +
                '<input type="number" name="discount_value" id="inpDiscVal" class="prf-control" ' +
                       'min="1" value="' + (discVal || '') + '" placeholder="Contoh: 25000">' +
            '</div>';
        document.getElementById('maxDiscCol').style.display = 'none';
    }
}

function setDiscType(type, el){
    document.querySelectorAll('.disc-type-card').forEach(function(c){ c.classList.remove('selected'); });
    el.classList.add('selected');
    document.getElementById('hidDiscType').value = type;
    currentType = type;
    renderDiscInput(type);
}

renderDiscInput(currentType);

/* ── TARGET ── */
function setTarget(type, el){
    document.querySelectorAll('.target-card').forEach(function(c){ c.classList.remove('selected'); });
    el.classList.add('selected');
    document.getElementById('hidTargetType').value  = type;
    document.getElementById('productPicker').style.display  = type === 'product'  ? '' : 'none';
    document.getElementById('categoryPicker').style.display = type === 'category' ? '' : 'none';
    if(type === 'all'){
        document.querySelectorAll('[name="target_ids[]"]').forEach(function(cb){ cb.checked = false; });
    }
}

/* ── CLIENT VALIDATION — semua error pakai kzrConfirm ── */
function prfValidate(){
    var nama = document.getElementById('inpNamaPromo');
    if(!nama || !nama.value.trim()){
        if(nama) nama.classList.add('is-invalid');
        kzrConfirm('Data Tidak Lengkap', 'Nama Promo wajib diisi.', null, 'Mengerti', 'danger');
        return false;
    }

    var startDate = document.getElementById('inpStartDate');
    var endDate   = document.getElementById('inpEndDate');
    if(!startDate.value || !endDate.value){
        kzrConfirm('Tanggal Belum Diisi', 'Tanggal mulai dan tanggal selesai wajib diisi.', null, 'Mengerti', 'danger');
        return false;
    }
    if(new Date(endDate.value) <= new Date(startDate.value)){
        endDate.classList.add('is-invalid');
        kzrConfirm('Tanggal Tidak Valid', 'Tanggal selesai harus lebih akhir dari tanggal mulai.', null, 'Mengerti', 'danger');
        return false;
    }

    var discInp = document.getElementById('inpDiscVal');
    if(!discInp || !discInp.value || parseFloat(discInp.value) <= 0){
        if(discInp) discInp.classList.add('is-invalid');
        kzrConfirm('Nilai Diskon Kosong', 'Nilai diskon wajib diisi dan harus lebih dari 0.', null, 'Mengerti', 'danger');
        return false;
    }
    if(currentType === 'percent' && parseFloat(discInp.value) > 100){
        discInp.classList.add('is-invalid');
        kzrConfirm('Diskon Tidak Valid', 'Diskon persentase tidak boleh melebihi 100%.', null, 'Mengerti', 'danger');
        return false;
    }

    var targetType = document.getElementById('hidTargetType').value;
    if(targetType === 'product' || targetType === 'category'){
        var checked = document.querySelectorAll('[name="target_ids[]"]:checked');
        if(!checked.length){
            kzrConfirm(
                'Target Belum Dipilih',
                targetType === 'product'
                    ? 'Pilih minimal 1 produk sebagai target promo.'
                    : 'Pilih minimal 1 kategori sebagai target promo.',
                null, 'Mengerti', 'danger'
            );
            return false;
        }
    }

    return true;
}

/* Hapus is-invalid saat user mulai edit */
document.querySelectorAll('.prf-control').forEach(function(el){
    el.addEventListener('input', function(){ this.classList.remove('is-invalid'); });
});

/* ── SUBMIT dengan konfirmasi ── */
function prfSubmit(){
    syncAktif();
    if(!prfValidate()) return;

    var namaPromo = document.getElementById('inpNamaPromo').value.trim();
    var discInp   = document.getElementById('inpDiscVal');
    var discText  = currentType === 'percent'
        ? discInp.value + '%'
        : 'Rp ' + parseInt(discInp.value).toLocaleString('id-ID');

    kzrConfirm(
        <?= $isEdit ? "'Update Promo'" : "'Simpan Promo Baru'" ?>,
        <?= $isEdit
            ? "'Simpan perubahan promo \u00AB' + namaPromo + '\u00BB?'"
            : "'Simpan promo \u00AB' + namaPromo + '\u00BB dengan diskon ' + discText + '?'" ?>,
        null,
        <?= $isEdit ? "'Ya, Update'" : "'Ya, Simpan'" ?>,
        'success',
        function(){ document.getElementById('promoForm').submit(); }
    );
}
</script>

<?php $this->endSection() ?>
