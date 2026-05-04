<?php $this->extend('layouts/admin') ?>
<?php $this->section('content') ?>

<style>
/* ═══════════════════════════════════════
   PROMOTIONS INDEX — K-ZOR Admin
   Selaras penuh dengan layouts/admin.php
═══════════════════════════════════════ */

.promo-eyebrow {
    display: block; font-size: 9px; font-weight: 700;
    letter-spacing: 3px; text-transform: uppercase;
    color: var(--gold); margin-bottom: 4px;
}
.promo-section-title {
    font-family: var(--ff-display);
    font-size: clamp(1.5rem, 2.5vw, 2rem);
    font-weight: 600; color: var(--ink-dk); line-height: 1.2;
}

/* ── Table card ── */
.promo-table-card {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--r-md); overflow: hidden; box-shadow: var(--sh-sm);
}
.promo-table-card table { width: 100%; border-collapse: collapse; }
.promo-table-card thead th {
    background: var(--c-50); padding: 11px 16px;
    text-align: left; font-size: 9px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 1.5px;
    color: var(--muted); border-bottom: 1px solid var(--border);
    white-space: nowrap;
}
.promo-table-card tbody td {
    padding: 14px 16px; border-bottom: 1px solid var(--c-100);
    vertical-align: middle; font-size: 13px; color: var(--ink);
    font-family: var(--ff-body);
}
.promo-table-card tbody tr { transition: background var(--t); }
.promo-table-card tbody tr:hover { background: var(--c-50); }
.promo-table-card tbody tr:last-child td { border-bottom: none; }

/* Discount badges */
.disc-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 4px 11px; border-radius: 40px;
    font-size: 11px; font-weight: 700; font-family: var(--ff-body);
}
.disc-pct { background: var(--gold-pale); color: var(--gold-dk); border-left: 3px solid var(--gold); }
.disc-nom { background: #FFFBEB; color: #92400E; border-left: 3px solid #F59E0B; }

/* Target chip */
.target-chip {
    display: inline-flex; align-items: center; gap: 4px;
    background: var(--c-50); border: 1px solid var(--border);
    border-radius: 20px; padding: 2px 9px;
    font-size: 10px; color: var(--ink-lt); margin: 2px;
    font-weight: 600; font-family: var(--ff-body);
}

/* Period info */
.promo-date     { font-size: 12.5px; color: var(--ink-lt); font-family: var(--ff-body); }
.promo-date-sub { font-size: 11px; color: var(--muted); display: block; margin-top: 2px; font-family: var(--ff-body); }
.period-tag {
    display: inline-block; font-size: 10px; font-weight: 700;
    margin-top: 4px; padding: 2px 8px; border-radius: 20px;
    font-family: var(--ff-body);
}
.period-active  { background: #DCFCE7; color: #15803D; }
.period-coming  { background: #FFFBEB; color: #92400E; }
.period-expired { background: #FEE2E2; color: #991B1B; }

/* Status toggle */
.status-toggle-btn { border: none; background: none; cursor: pointer; padding: 0; }

.badge-active {
    background: #DCFCE7; color: #15803D;
    border-left: 3px solid #22C55E;
    display: inline-flex; align-items: center; gap: 5px;
    padding: 3px 10px; border-radius: 20px;
    font-size: 10px; font-weight: 700; font-family: var(--ff-body);
    transition: opacity var(--t);
}
.badge-inactive {
    background: var(--c-100); color: var(--muted);
    border-left: 3px solid var(--stone);
    display: inline-flex; align-items: center; gap: 5px;
    padding: 3px 10px; border-radius: 20px;
    font-size: 10px; font-weight: 700; font-family: var(--ff-body);
    transition: opacity var(--t);
}
.status-toggle-btn:hover .badge-active,
.status-toggle-btn:hover .badge-inactive { opacity: .75; }

/* Action buttons */
.promo-actions { display: flex; gap: 6px; justify-content: center; }
.btn-aksi-edit, .btn-aksi-del {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px; border-radius: var(--r-xs);
    background: var(--card); border: 1px solid var(--border);
    font-size: 12px; font-weight: 500; font-family: var(--ff-body);
    color: var(--ink-lt); text-decoration: none; cursor: pointer;
    white-space: nowrap;
    transition: border-color var(--t), color var(--t), background var(--t);
}
.btn-aksi-edit:hover { border-color: var(--gold); color: var(--gold-dk); background: var(--gold-pale); }
.btn-aksi-del:hover  { border-color: #EF4444; color: #B91C1C; background: #FEF2F2; }

/* Table footer */
.promo-table-footer {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 16px; background: var(--c-50);
    border-top: 1px solid var(--border);
    font-size: 12px; color: var(--muted);
    flex-wrap: wrap; gap: 8px; font-family: var(--ff-body);
}

/* Promo name */
.promo-name { font-weight: 600; color: var(--ink-dk); font-size: 13.5px; }
.promo-min  { font-size: 11px; color: var(--muted); display: block; margin-top: 2px; }

/* Empty state */
.promo-empty { text-align: center; padding: 56px 24px; }
.promo-empty-icon { font-size: 56px; opacity: .22; margin-bottom: 14px; display: block; }
.promo-empty-title {
    font-family: var(--ff-display); font-size: 1.3rem; font-weight: 600;
    color: var(--ink-dk); margin-bottom: 6px;
}
.promo-empty-sub { font-size: 13px; color: var(--muted); font-family: var(--ff-body); }

/* Reveal */
.dash-reveal { opacity:0; transform:translateY(18px); animation:dashReveal .5s var(--ease) forwards; }
@keyframes dashReveal { to{opacity:1;transform:translateY(0)} }
.delay-1 { animation-delay:.07s; }

@media(max-width:768px){
    .promo-table-card table { min-width: 680px; }
}
</style>

<!-- ════════════ HEADER ════════════ -->
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 dash-reveal">
    <div>
        <span class="promo-eyebrow">Katalog</span>
        <h1 class="promo-section-title">Promo & Diskon</h1>
        <p style="font-size:12px;color:var(--muted);margin-top:3px;font-family:var(--ff-body)">Kelola semua promo dan diskon K-ZOR Interior</p>
    </div>
    <a href="/admin/promotions/create" class="btn-admin-gold">
        <i class="bi bi-plus-lg"></i> Tambah Promo
    </a>
</div>

<!-- ════════════ TABLE ════════════ -->
<div class="promo-table-card dash-reveal delay-1">
    <?php $promotions = $promotions ?? []; ?>
    <?php if (!empty($promotions)): ?>
        <div style="overflow-x:auto">
            <table>
                <thead>
                    <tr>
                        <th>Nama Promo</th>
                        <th>Diskon</th>
                        <th>Target</th>
                        <th>Periode</th>
                        <th style="width:95px">Status</th>
                        <th style="width:160px;text-align:center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($promotions as $p):
                        $now     = new DateTime();
                        $start   = new DateTime($p['start_date']);
                        $end     = new DateTime($p['end_date']);
                        $expired = $now > $end;
                        $coming  = $now < $start;
                        $targets = $p['targets'] ?? [];
                        $namaEsc = esc(addslashes($p['nama_promo']));
                        ?>
                    <tr>
                        <!-- Nama -->
                        <td>
                            <span class="promo-name"><?= esc($p['nama_promo']) ?></span>
                            <?php if (!empty($p['min_purchase'])): ?>
                                <span class="promo-min">
                                    Min. beli Rp <?= number_format((float)$p['min_purchase'], 0, ',', '.') ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- Diskon -->
                        <td>
                            <?php if ($p['discount_type'] === 'percent'): ?>
                                <span class="disc-badge disc-pct">
                                    <i class="bi bi-percent"></i>
                                    <?= round((float)$p['discount_value']) ?>%
                                    <?php if (!empty($p['max_discount'])): ?>
                                        <small style="font-weight:500;opacity:.75">
                                            maks Rp<?= number_format((float)$p['max_discount'], 0, ',', '.') ?>
                                        </small>
                                    <?php endif; ?>
                                </span>
                            <?php else: ?>
                                <span class="disc-badge disc-nom">
                                    <i class="bi bi-tag"></i>
                                    Rp <?= number_format((float)$p['discount_value'], 0, ',', '.') ?>
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- Target -->
                        <td>
                            <?php if (!empty($targets)): ?>
                                <?php foreach (array_slice($targets, 0, 3) as $t): ?>
                                    <?php if ($t['target_type'] === 'all'): ?>
                                        <span class="target-chip">🌐 Semua Produk</span>
                                    <?php elseif ($t['target_type'] === 'product'): ?>
                                        <span class="target-chip">📦 Produk #<?= $t['target_id'] ?></span>
                                    <?php elseif ($t['target_type'] === 'category'): ?>
                                        <span class="target-chip">🗂️ Kat. #<?= $t['target_id'] ?></span>
                                    <?php else: ?>
                                        <span class="target-chip"><?= esc(ucfirst($t['target_type'])) ?> #<?= $t['target_id'] ?></span>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <?php if (count($targets) > 3): ?>
                                    <span class="target-chip">+<?= count($targets) - 3 ?> lagi</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span style="color:var(--muted);font-size:12px">—</span>
                            <?php endif; ?>
                        </td>

                        <!-- Periode -->
                        <td>
                            <span class="promo-date"><?= date('d M Y', strtotime($p['start_date'])) ?></span>
                            <span class="promo-date-sub">s/d <?= date('d M Y', strtotime($p['end_date'])) ?></span>
                            <?php if ($expired): ?>
                                <span class="period-tag period-expired">⏰ Kadaluarsa</span>
                            <?php elseif ($coming): ?>
                                <span class="period-tag period-coming">🕐 Belum Mulai</span>
                            <?php else: ?>
                                <span class="period-tag period-active">✅ Berjalan</span>
                            <?php endif; ?>
                        </td>

                        <!-- Status toggle -->
                        <td>
                            <button type="button" class="status-toggle-btn"
                                    data-id="<?= $p['id'] ?>"
                                    data-nama="<?= $namaEsc ?>"
                                    data-aktif="<?= $p['is_active'] ? '1' : '0' ?>"
                                    title="Klik untuk toggle status">
                                <?php if ($p['is_active']): ?>
                                    <span class="badge-active"><i class="bi bi-eye"></i> Aktif</span>
                                <?php else: ?>
                                    <span class="badge-inactive"><i class="bi bi-eye-slash"></i> Hidden</span>
                                <?php endif; ?>
                            </button>
                        </td>

                        <!-- Aksi -->
                        <td>
                            <div class="promo-actions">
                                <a href="/admin/promotions/edit/<?= $p['id'] ?>"
                                   class="btn-aksi-edit">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <button type="button" class="btn-aksi-del"
                                        onclick="kzrConfirm(
                                            'Hapus Promo',
                                            'Yakin ingin menghapus promo \u00AB<?= $namaEsc ?>\u00BB? Aksi tidak dapat dibatalkan.',
                                            '/admin/promotions/delete/<?= $p['id'] ?>',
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
        <div class="promo-table-footer">
            <span><i class="bi bi-percent me-1"></i>Total <strong><?= count($promotions) ?></strong> promo</span>
        </div>

    <?php else: ?>
        <div class="promo-empty">
            <span class="promo-empty-icon"><i class="bi bi-tags"></i></span>
            <div class="promo-empty-title">Belum Ada Promo</div>
            <p class="promo-empty-sub">Buat promo diskon untuk menarik lebih banyak pembeli.</p>
            <a href="/admin/promotions/create" class="btn-admin-gold" style="margin-top:18px">
                <i class="bi bi-plus-lg"></i> Buat Promo Sekarang
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
/* ════════════════════════════════════════
   PROMOTIONS INDEX SCRIPT
   Toggle status pakai AJAX + kzrConfirm untuk error.
   Hapus promo pakai kzrConfirm (navigasi).
   Tidak ada alert() / confirm() browser.
════════════════════════════════════════ */

document.querySelectorAll('.status-toggle-btn').forEach(function(btn){
    btn.addEventListener('click', function(){
        var id     = this.dataset.id;
        var nama   = this.dataset.nama;
        var aktif  = this.dataset.aktif === '1';
        var label  = aktif ? 'nonaktifkan' : 'aktifkan';
        var btnEl  = this;

        kzrConfirm(
            (aktif ? 'Nonaktifkan' : 'Aktifkan') + ' Promo',
            'Yakin ingin ' + label + ' promo \u00AB' + nama + '\u00BB?',
            null,
            aktif ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan',
            aktif ? 'danger' : 'success',
            function(){
                /* Lakukan toggle via AJAX setelah user konfirmasi */
                fetch('/admin/promotions/toggle/' + id, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type':     'application/x-www-form-urlencoded'
                    },
                    body: '<?= csrf_token() ?>=<?= csrf_hash() ?>'
                })
                .then(function(r){ return r.json(); })
                .then(function(d){
                    if(d.success){
                        /* Update badge dan data-aktif tanpa reload */
                        var newAktif = !aktif;
                        btnEl.dataset.aktif = newAktif ? '1' : '0';
                        if(newAktif){
                            btnEl.innerHTML = '<span class="badge-active"><i class="bi bi-eye"></i> Aktif</span>';
                        } else {
                            btnEl.innerHTML = '<span class="badge-inactive"><i class="bi bi-eye-slash"></i> Hidden</span>';
                        }
                        /* Update tombol di baris yang sama */
                        var row = btnEl.closest('tr');
                        if(row) row.style.animation = 'dashReveal .3s ease forwards';
                    } else {
                        kzrConfirm('Gagal', 'Gagal mengubah status promo. Coba lagi.', null, 'Tutup', 'danger');
                    }
                })
                .catch(function(){
                    kzrConfirm('Koneksi Error', 'Terjadi kesalahan jaringan. Periksa koneksi dan coba lagi.', null, 'Tutup', 'danger');
                });
            }
        );
    });
});
</script>

<?php $this->endSection() ?>
