<?php $this->extend('layouts/admin') ?>
<?php $this->section('content') ?>

<style>
/* ═══════════════════════════════════════
   KATEGORI INDEX — K-ZOR Admin
   Selaras penuh dengan layouts/admin.php
═══════════════════════════════════════ */

/* ── Eyebrow ── */
.cat-eyebrow {
    display: block; font-size: 9px; font-weight: 700;
    letter-spacing: 3px; text-transform: uppercase;
    color: var(--gold); margin-bottom: 4px;
}
.cat-section-title {
    font-family: var(--ff-display);
    font-size: clamp(1.4rem, 2.5vw, 1.9rem);
    font-weight: 600; color: var(--ink-dk); line-height: 1.2;
}

/* ── Card ── */
.cat-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    overflow: hidden;
    box-shadow: var(--sh-sm);
}

/* ── Table ── */
.cat-table { width: 100%; border-collapse: collapse; }
.cat-table thead th {
    background: var(--c-50);
    font-size: 9px; font-weight: 700;
    letter-spacing: 2px; text-transform: uppercase;
    color: var(--muted);
    padding: 11px 18px;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}
.cat-table tbody td {
    padding: 14px 18px;
    vertical-align: middle;
    border-bottom: 1px solid var(--c-100);
    color: var(--ink); font-size: 13px;
    font-family: var(--ff-body);
}
.cat-table tbody tr { transition: background var(--t); }
.cat-table tbody tr:hover { background: var(--c-50); }
.cat-table tbody tr:last-child td { border-bottom: none; }

/* ── Category icon ── */
.cat-icon-wrap {
    width: 40px; height: 40px;
    background: var(--gold-pale);
    border: 1px solid rgba(184,150,62,.2);
    border-radius: var(--r-sm);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
    transition: background var(--t), border-color var(--t);
}
.cat-table tbody tr:hover .cat-icon-wrap {
    background: rgba(184,150,62,.18);
    border-color: rgba(184,150,62,.35);
}

/* ── Category name ── */
.cat-name {
    font-weight: 600; font-size: 13.5px; color: var(--ink-dk);
    font-family: var(--ff-body);
}

/* ── Slug badge ── */
.slug-pill {
    display: inline-block;
    background: var(--c-100);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 3px 12px;
    font-family: 'Courier New', monospace;
    font-size: 11px; font-weight: 600;
    color: var(--ink-lt); letter-spacing: .3px;
}

/* ── Product count badge ── */
.prod-count-badge {
    display: inline-flex; align-items: center; gap: 5px;
    background: var(--gold-pale);
    border: 1px solid rgba(184,150,62,.2);
    border-radius: 20px; padding: 4px 12px;
    font-size: 11px; font-weight: 700;
    color: var(--gold-dk); font-family: var(--ff-body);
}

/* ── Action buttons ── */
.cat-actions {
    display: flex; gap: 6px; justify-content: center;
    flex-wrap: nowrap; align-items: center;
}
.btn-cat-edit,
.btn-cat-del {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px; background: var(--card);
    border: 1px solid var(--border); border-radius: var(--r-xs);
    font-size: 12px; font-weight: 500;
    color: var(--ink-lt); text-decoration: none;
    font-family: var(--ff-body); cursor: pointer;
    white-space: nowrap;
    transition: border-color var(--t), color var(--t), background var(--t);
}
.btn-cat-edit:hover {
    border-color: var(--gold); color: var(--gold-dk); background: var(--gold-pale);
}
.btn-cat-del:hover {
    border-color: #EF4444; color: #B91C1C; background: #FEF2F2;
}

/* ── Card footer ── */
.cat-card-footer {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 18px; background: var(--c-50);
    border-top: 1px solid var(--border);
    font-size: 12px; color: var(--muted);
    gap: 10px; flex-wrap: wrap; font-family: var(--ff-body);
}

/* ── Empty state ── */
.cat-empty { text-align: center; padding: 60px 20px; }
.cat-empty-icon { font-size: 56px; color: var(--stone); margin-bottom: 14px; display: block; }
.cat-empty h5 {
    font-family: var(--ff-display); font-size: 1.35rem; font-weight: 600;
    color: var(--ink-dk); margin-bottom: 6px;
}
.cat-empty p { font-size: 13px; color: var(--muted); margin-bottom: 20px; font-family: var(--ff-body); }

/* ── Info note ── */
.cat-info-note {
    display: flex; align-items: flex-start; gap: 12px;
    background: var(--gold-pale);
    border: 1px solid rgba(184,150,62,.25);
    border-left: 3px solid var(--gold);
    border-radius: var(--r-sm); padding: 14px 18px;
    margin-top: 20px; font-size: 13px; color: var(--ink);
    font-family: var(--ff-body);
    animation: catReveal .45s var(--ease) forwards;
}
.cat-info-note i { color: var(--gold-dk); flex-shrink: 0; font-size: 16px; margin-top: 1px; }

/* ── Reveal ── */
.cat-reveal { opacity:0; transform:translateY(16px); animation:catReveal .45s var(--ease) forwards; }
@keyframes catReveal { to{opacity:1;transform:translateY(0)} }
.cr-1{animation-delay:.06s} .cr-2{animation-delay:.12s} .cr-3{animation-delay:.18s}

@media(max-width:768px){
    .cat-table { min-width: 540px; }
    .cat-table thead th, .cat-table tbody td { padding: 10px 12px; }
}
@media(max-width:576px){
    .cat-icon-wrap { width: 32px; height: 32px; font-size: 15px; }
    .btn-cat-edit, .btn-cat-del { padding: 5px 9px; font-size: 11px; }
}
</style>

<!-- ════════ HEADER ════════ -->
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 cat-reveal">
    <div>
        <span class="cat-eyebrow">Manajemen Katalog</span>
        <h1 class="cat-section-title">Kategori Produk</h1>
        <p style="font-size:12px;color:var(--muted);margin-top:3px;font-family:var(--ff-body)">Kelompokkan produk furniture &amp; interior K-ZOR</p>
    </div>
    <a href="/admin/categories/create" class="btn-admin-gold cat-reveal cr-1">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </a>
</div>

<!-- ════════ TABEL ════════ -->
<div class="cat-card cat-reveal cr-2">
    <?php if (!empty($categories) && count($categories) > 0): ?>
        <div style="overflow-x:auto">
            <table class="cat-table">
                <thead>
                    <tr>
                        <th style="width:52px">#</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Jumlah Produk</th>
                        <th style="width:190px;text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $icons = ['🪑','🛋️','💡','🖼️','🪵','🏺','🕯️','🧺','🚪','🪞'];
        foreach ($categories as $i => $c):
            $iconIdx = ($c['id'] ?? $i) % count($icons);
            $namaEsc = esc(addslashes($c['nama_kategori']));
            ?>
                    <tr>
                        <td>
                            <span style="font-size:12px;font-weight:600;color:var(--muted)"><?= $i + 1 ?></span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="cat-icon-wrap"><?= $icons[$iconIdx] ?></div>
                                <span class="cat-name"><?= esc($c['nama_kategori']) ?></span>
                            </div>
                        </td>
                        <td><span class="slug-pill"><?= esc($c['slug']) ?></span></td>
                        <td>
                            <span class="prod-count-badge">
                                <i class="bi bi-box-seam"></i>
                                <?= $c['jumlah_produk'] ?? 0 ?> produk
                            </span>
                        </td>
                        <td>
                            <div class="cat-actions">
                                <a href="/admin/categories/edit/<?= $c['id'] ?>" class="btn-cat-edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <button type="button" class="btn-cat-del"
                                    onclick="kzrConfirm(
                                        'Hapus Kategori',
                                        'Yakin hapus kategori \u00AB<?= $namaEsc ?>\u00BB? Produk terkait tidak akan terhapus.',
                                        '/admin/categories/delete/<?= $c['id'] ?>',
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

        <div class="cat-card-footer">
            <div><i class="bi bi-database me-1"></i>Total <strong><?= count($categories) ?></strong> kategori</div>
            <?php if (isset($pager) && $pager): ?>
                <?= $pager->links('default', 'bootstrap_full') ?>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <div class="cat-empty">
            <span class="cat-empty-icon"><i class="bi bi-tags"></i></span>
            <h5>Belum ada kategori</h5>
            <p>Klik tombol "Tambah Kategori" untuk mulai mengelompokkan produk K-ZOR.</p>
            <a href="/admin/categories/create" class="btn-admin-gold">
                <i class="bi bi-plus-lg"></i> Tambah Kategori Sekarang
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- ════════ INFO NOTE ════════ -->
<?php if (!empty($categories)): ?>
<div class="cat-info-note cat-reveal cr-3">
    <i class="bi bi-info-circle-fill"></i>
    <div>
        <strong>Informasi:</strong>
        Menghapus kategori <strong>tidak akan menghapus produk</strong> yang terkait.
        Produk akan otomatis dipindahkan ke kategori <em>Uncategorized</em>.
    </div>
</div>
<?php endif; ?>

<?php $this->endSection() ?>
