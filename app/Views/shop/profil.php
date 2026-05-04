<?= $this->extend('layouts/shop') ?>
<?= $this->section('content') ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,300;1,9..144,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
/* ═══════════════════════════════════════════
   UNIFIED DESIGN TOKENS — selaras checkout & payment
═══════════════════════════════════════════ */
:root {
    --gold:      #B8963E;
    --gold-dk:   #9A7C30;
    --gold-lt:   #D4AE6A;
    --gold-pale: #FBF5E6;
    --ink:       #18140F;
    --ink-2:     #3A342A;
    --ink-3:     #6B6158;
    --muted:     #9E9788;
    --smoke:     #ECEAE3;
    --bg:        #F9F7F3;
    --white:     #FFFFFF;
    --green:     #166534;
    --green-bg:  #F0FDF4;
    --green-bd:  #86EFAC;
    --red:       #B91C1C;
    --red-bg:    #FEF2F2;
    --amber:     #92400E;
    --amber-bg:  #FFFBEB;
    --r-sm:      10px;
    --r-md:      14px;
    --r-lg:      20px;
    --r-xl:      26px;
    --shadow:    0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.06);
    --shadow-lg: 0 8px 32px rgba(0,0,0,.12);
    --ff-disp:   'Fraunces', Georgia, serif;
    --ff-body:   'Plus Jakarta Sans', system-ui, sans-serif;
    --ease:      cubic-bezier(.4,0,.2,1);
    --t:         .2s;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: var(--ff-body); background: var(--bg); color: var(--ink); }

/* ═══ LAYOUT ═══ */
.profil-wrap { max-width: 720px; margin: 0 auto; padding: 32px 20px 80px; }

/* ═══ PAGE HEADER ═══ */
.page-hd    { margin-bottom: 28px; }
.back-link  { display: inline-flex; align-items: center; gap: 6px; font-size: 12px;
              font-weight: 600; color: var(--muted); text-decoration: none;
              margin-bottom: 12px; transition: color var(--t); }
.back-link:hover { color: var(--gold); }
.page-ttl   { font-family: var(--ff-disp); font-size: 2rem; font-weight: 600;
              font-style: italic; color: var(--ink); line-height: 1.1; }
.page-sub   { font-size: 12px; color: var(--muted); margin-top: 4px; }

/* ═══ BANNER PERINGATAN ═══ */
.banner-warn { background: var(--amber-bg); border: 2px solid #FCD34D;
               border-radius: var(--r-lg); padding: 20px 22px; margin-bottom: 22px; }
.bw-head     { display: flex; align-items: flex-start; gap: 14px; margin-bottom: 14px; }
.bw-ico      { font-size: 26px; flex-shrink: 0; line-height: 1; margin-top: 2px; }
.bw-title    { font-size: 14px; font-weight: 800; color: var(--amber); margin-bottom: 5px; }
.bw-desc     { font-size: 12px; color: #78350F; line-height: 1.7; }
.bw-tips     { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 16px; }
.bw-tip      { display: flex; align-items: flex-start; gap: 7px; background: rgba(255,255,255,.6);
               border-radius: var(--r-sm); padding: 8px 10px; font-size: 11px; color: #78350F; }
.bw-footer   { display: flex; align-items: center; justify-content: space-between;
               flex-wrap: wrap; gap: 10px; padding-top: 14px;
               border-top: 1px solid rgba(245,158,11,.3); }

/* ═══ BADGE ═══ */
.badge      { display: inline-flex; align-items: center; gap: 5px; padding: 5px 13px;
              border-radius: 20px; font-size: 11px; font-weight: 700; }
.badge-ok   { background: var(--green-bg); color: var(--green); border: 1px solid var(--green-bd); }
.badge-warn { background: var(--red-bg); color: var(--red); border: 1px solid #FCA5A5; }

/* ═══ BTN — UNIFIED (identik checkout & payment) ═══ */
.btn        { display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px;
              border: none; border-radius: var(--r-sm); font-size: 12px; font-weight: 700;
              cursor: pointer; transition: all var(--t) var(--ease); font-family: var(--ff-body);
              text-decoration: none; letter-spacing: .3px; }
.btn-ink    { background: var(--ink); color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,.15); }
.btn-ink:hover { background: var(--ink-2); transform: translateY(-1px); color: #fff; }
.btn-ghost  { background: var(--white); color: var(--ink-3); border: 1.5px solid var(--smoke); }
.btn-ghost:hover { border-color: #C0B8AA; background: var(--bg); color: var(--ink); }
.btn-red    { background: var(--red-bg); color: var(--red); border: 1.5px solid #FCA5A5; }
.btn-red:hover { background: #fee2e2; }
.btn-amber  { background: var(--amber-bg); color: var(--amber); border: 1.5px solid #FCD34D; }
.btn-amber:hover { background: #fef0c7; }

/* ═══ CARD ═══ */
.card       { background: var(--white); border: 1px solid var(--smoke); border-radius: var(--r-xl);
              overflow: hidden; margin-bottom: 20px; box-shadow: var(--shadow); }
.card-hd    { padding: 18px 24px; border-bottom: 1px solid var(--smoke); background: var(--bg);
              display: flex; align-items: center; gap: 12px; }
.card-hd-icon { width: 36px; height: 36px; border-radius: var(--r-sm); background: var(--ink);
                display: flex; align-items: center; justify-content: center;
                color: var(--white); font-size: 14px; flex-shrink: 0; }
.card-hd-title { font-size: 14px; font-weight: 700; color: var(--ink); }
.card-hd-sub   { font-size: 11px; color: var(--muted); margin-top: 2px; }
.card-body  { padding: 24px; display: grid; gap: 18px; }

/* ═══ AVATAR ═══ */
.avatar-wrap { position: relative; flex-shrink: 0; }
.avatar     { width: 72px; height: 72px; border-radius: 50%;
              background: linear-gradient(135deg, var(--gold-dk), var(--gold-lt));
              display: flex; align-items: center; justify-content: center;
              font-family: var(--ff-disp); font-size: 28px; font-weight: 600;
              color: var(--white); box-shadow: 0 4px 16px rgba(184,150,62,.3);
              overflow: hidden; }
.avatar-cam { position: absolute; bottom: 0; right: 0; width: 24px; height: 24px;
              border-radius: 50%; background: var(--gold); color: var(--white);
              display: flex; align-items: center; justify-content: center;
              cursor: pointer; font-size: 10px; border: 2px solid var(--white);
              box-shadow: 0 2px 6px rgba(0,0,0,.2); transition: all .2s var(--ease); }
.avatar-cam:hover { background: var(--gold-lt); transform: scale(1.15); }
.avatar-info { flex: 1; min-width: 0; }
.avatar-name { font-size: 16px; font-weight: 700; color: var(--ink);
               white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.avatar-email { font-size: 12px; color: var(--muted); margin-top: 3px; }
.avatar-hint  { font-size: 11px; color: var(--muted); margin-top: 7px;
                display: flex; align-items: center; gap: 5px; }

/* ═══ FORM ═══ */
.f-group    { display: grid; gap: 6px; }
.f-label    { font-size: 10px; font-weight: 800; color: var(--ink-2); letter-spacing: .8px;
              text-transform: uppercase; display: flex; align-items: center; gap: 6px; }
.f-input    { width: 100%; border: 1.5px solid var(--smoke); border-radius: var(--r-sm);
              padding: 11px 14px; font-size: 14px; font-family: var(--ff-body);
              color: var(--ink); background: var(--white); outline: none;
              transition: border-color var(--t), box-shadow var(--t); appearance: none; }
.f-input:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(184,150,62,.1); }
.f-input::placeholder { color: var(--muted); }
textarea.f-input { resize: vertical; min-height: 68px; line-height: 1.6; }
.input-row  { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

/* Auto badge */
.auto-badge { display: none; font-size: 9px; font-weight: 700; color: var(--gold-dk);
              background: var(--gold-pale); padding: 2px 8px; border-radius: 6px;
              letter-spacing: .5px; text-transform: uppercase; }
.auto-badge.show { display: inline-flex; align-items: center; gap: 3px; }

/* Password input */
.pwd-wrap   { position: relative; }
.pwd-wrap .f-input { padding-right: 44px; }
.pwd-toggle { position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
              border: none; background: none; color: var(--muted); cursor: pointer;
              font-size: 14px; padding: 0; transition: color .2s; }
.pwd-toggle:hover { color: var(--ink); }

/* Password strength */
.pwd-bars   { display: flex; gap: 4px; height: 3px; margin-top: 8px; }
.pwd-bar    { flex: 1; background: var(--smoke); border-radius: 2px; transition: background .3s; }
.pwd-strength-lbl { font-size: 11px; color: var(--muted); margin-top: 5px; }
.match-msg  { font-size: 11px; margin-top: 5px; }

/* ═══ SEKSI ALAMAT ═══ */
.sec-sep    { border-top: 1px solid var(--smoke); padding-top: 20px; display: grid; gap: 14px; }
.sec-lbl    { display: flex; align-items: center; gap: 10px; }
.sec-lbl-icon { width: 28px; height: 28px; border-radius: var(--r-sm); background: var(--ink);
                display: flex; align-items: center; justify-content: center;
                color: var(--white); font-size: 12px; flex-shrink: 0; }
.sec-lbl-text { font-size: 13px; font-weight: 700; color: var(--ink); }
.sec-lbl-sub  { font-size: 11px; color: var(--muted); margin-top: 1px; }

/* Info strips */
.info-strip { display: flex; align-items: flex-start; gap: 8px; padding: 10px 14px;
              border-radius: var(--r-sm); font-size: 12px; line-height: 1.6; }
.info-strip i { flex-shrink: 0; margin-top: 1px; }
.info-ok    { background: var(--green-bg); border: 1px solid var(--green-bd); color: var(--green); }
.info-hint  { background: var(--gold-pale); border: 1px solid rgba(184,150,62,.3); color: var(--gold-dk); }

/* Map toolbar */
.map-toolbar { display: flex; gap: 8px; flex-wrap: wrap; }

/* Map */
#profil-map  { height: 260px; border-radius: var(--r-md); border: 1.5px solid var(--smoke);
               box-shadow: var(--shadow); }

/* Map status */
.map-status { display: flex; align-items: center; gap: 7px; padding: 9px 14px;
              border-radius: var(--r-sm); background: var(--bg); border: 1px solid var(--smoke);
              font-size: 11px; color: var(--muted); line-height: 1.5; }
.map-status i { flex-shrink: 0; color: var(--gold); }

/* Upload spinner */
.upload-spinner { display: none; width: 28px; height: 28px; border: 2px solid var(--smoke);
                  border-top-color: var(--gold); border-radius: 50%;
                  animation: spin .7s linear infinite; flex-shrink: 0; }
@keyframes spin { to { transform: rotate(360deg); } }

/* ═══ MODAL — UNIFIED ═══ */
.modal-bd   { display: none; position: fixed; inset: 0; background: rgba(18,14,9,.75);
              backdrop-filter: blur(8px); z-index: 9999;
              align-items: center; justify-content: center; padding: 20px; }
.modal-bd.show { display: flex; }
.modal-box  { background: var(--white); border-radius: var(--r-xl); max-width: 380px; width: 100%;
              box-shadow: 0 40px 80px rgba(0,0,0,.3); overflow: hidden;
              animation: mUp .3s cubic-bezier(.34,1.56,.64,1); }
@keyframes mUp { from{opacity:0;transform:translateY(20px) scale(.95)} to{opacity:1;transform:none} }
.modal-strip{ height: 4px; }
.modal-body { padding: 28px 24px 22px; text-align: center; }
.modal-ico  { font-size: 44px; display: block; margin-bottom: 12px; }
.modal-title{ font-family: var(--ff-disp); font-size: 22px; font-weight: 600; color: var(--ink);
              margin-bottom: 8px; font-style: italic; }
.modal-msg  { font-size: 13px; color: var(--ink-3); line-height: 1.75; margin-bottom: 22px; }
.modal-btns { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }

/* ═══ TOAST ═══ */
.toast-el   { position: fixed; bottom: 24px; right: 24px; background: var(--white);
              border-left: 3px solid var(--gold); border-radius: var(--r-md);
              padding: 12px 16px; box-shadow: var(--shadow-lg); z-index: 10000;
              display: flex; align-items: center; gap: 10px; font-size: 13px;
              opacity: 0; transform: translateY(16px); transition: all .3s var(--ease);
              pointer-events: none; min-width: 200px; max-width: 280px; }
.toast-el.show { opacity: 1; transform: translateY(0); }
.toast-el.ok   { border-left-color: var(--green); }
.toast-el.warn { border-left-color: var(--red); }

/* RESPONSIVE */
@media (max-width: 576px) {
    .card-body { padding: 18px; }
    .input-row { grid-template-columns: 1fr; }
    .bw-tips   { grid-template-columns: 1fr; }
    .page-ttl  { font-size: 1.6rem; }
}
</style>

<div class="toast-el" id="toastEl"></div>

<!-- MODAL UNIFIED -->
<div class="modal-bd" id="modalEl" onclick="if(event.target===this)closeModal()">
    <div class="modal-box">
        <div class="modal-strip" id="modalStrip" style="background:var(--gold)"></div>
        <div class="modal-body">
            <span class="modal-ico"  id="modalIco">ℹ️</span>
            <div  class="modal-title" id="modalTitle">Info</div>
            <div  class="modal-msg"   id="modalMsg"></div>
            <div  class="modal-btns"  id="modalBtns"></div>
        </div>
    </div>
</div>

<?php
$alamatSudahDiisi = !empty($customer->lat) && !empty($customer->lng);
?>

<div class="container px-3">
<div class="profil-wrap">

    <!-- PAGE HEADER -->
    <div class="page-hd">
        <a href="/shop" class="back-link"><i class="bi bi-arrow-left"></i> Kembali ke Toko</a>
        <div class="page-ttl">Profil & Pengaturan</div>
        <div class="page-sub">Kelola data diri dan alamat pengiriman default</div>
    </div>

    <!-- BANNER PERINGATAN ALAMAT -->
    <div class="banner-warn">
        <div class="bw-head">
            <div class="bw-ico">⚠️</div>
            <div>
                <div class="bw-title">Pastikan Alamat Pengiriman Benar & Akurat</div>
                <p class="bw-desc">
                    Alamat yang kamu simpan di sini akan <strong>digunakan otomatis saat checkout</strong>.
                    Ongkos kirim dihitung berdasarkan jarak dari toko ke titik yang kamu pilih di peta.
                </p>
            </div>
        </div>
        <div class="bw-tips">
            <?php foreach ([
                'Klik titik di peta seakurat mungkin',
                'Seret marker tepat ke depan rumah/gedung',
                'Isi Alamat Lengkap dengan detail (No. rumah, RT/RW)',
                'Pastikan Kota & Kode Pos sudah benar',
            ] as $tip): ?>
            <div class="bw-tip"><span>✅</span> <span><?= $tip ?></span></div>
            <?php endforeach; ?>
        </div>
        <div class="bw-footer">
            <div>
                <?php if ($alamatSudahDiisi): ?>
                <span class="badge badge-ok"><i class="bi bi-check-circle-fill"></i> Lokasi & alamat tersimpan</span>
                <?php else: ?>
                <span class="badge badge-warn"><i class="bi bi-exclamation-circle-fill"></i> Belum ada titik pengiriman</span>
                <span style="font-size:12px;color:var(--amber);margin-left:8px;font-weight:600">Wajib diisi sebelum checkout</span>
                <?php endif; ?>
            </div>
            <a href="#profil-map" class="btn btn-amber">
                <i class="bi bi-pin-map-fill"></i>
                <?= $alamatSudahDiisi ? 'Perbarui di Peta' : 'Tandai Lokasi di Peta' ?>
            </a>
        </div>
    </div>

    <!-- ══ KARTU DATA DIRI ══ -->
    <div class="card">
        <!-- Card header: avatar -->
        <div class="card-hd">
            <div class="avatar-wrap">
                <div id="avatarPreview" class="avatar">
                    <?php if (!empty($customer->foto_profil)): ?>
                        <img src="/uploads/profil/<?= esc($customer->foto_profil) ?>"
                             alt="Foto Profil" style="width:100%;height:100%;object-fit:cover">
                    <?php else: ?>
                        <?= strtoupper(substr($customer->nama ?? 'U', 0, 1)) ?>
                    <?php endif; ?>
                </div>
                <label for="inputFoto" class="avatar-cam" title="Ganti foto profil">
                    <i class="bi bi-camera-fill"></i>
                </label>
            </div>
            <div class="avatar-info">
                <div class="avatar-name"><?= esc($customer->nama ?? '-') ?></div>
                <div class="avatar-email"><?= esc($customer->email ?? '-') ?></div>
                <div class="avatar-hint">
                    <i class="bi bi-image" style="color:var(--muted);font-size:10px"></i>
                    Klik ikon kamera · JPG / PNG / WEBP · Maks. 2MB
                </div>
            </div>
            <div id="uploadSpinner" class="upload-spinner"></div>
        </div>

        <!-- Form upload foto (hidden) -->
        <form id="formFoto" action="/shop/profil/upload-foto" method="post"
              enctype="multipart/form-data" style="display:none" data-no-loader>
            <?= csrf_field() ?>
            <input type="file" id="inputFoto" name="foto_profil"
                   accept="image/jpeg,image/png,image/webp">
        </form>

        <!-- Form data diri -->
        <form action="/shop/profil/update" method="post" class="card-body">
            <?= csrf_field() ?>
            <input type="hidden" name="lat" id="profil_lat" value="<?= esc($customer->lat ?? '') ?>">
            <input type="hidden" name="lng" id="profil_lng" value="<?= esc($customer->lng ?? '') ?>">

            <div class="f-group">
                <label class="f-label">Nama Lengkap</label>
                <input type="text" name="nama" class="f-input"
                       value="<?= esc($customer->nama ?? '') ?>" required>
            </div>
            <div class="f-group">
                <label class="f-label">Email</label>
                <input type="email" name="email" class="f-input"
                       value="<?= esc($customer->email ?? '') ?>" required>
            </div>
            <div class="f-group">
                <label class="f-label">No. HP / WhatsApp</label>
                <input type="text" name="no_hp" class="f-input"
                       value="<?= esc($customer->no_hp ?? '') ?>" placeholder="cth: 08123456789">
            </div>

            <!-- ══ SEKSI ALAMAT ══ -->
            <div class="sec-sep">

                <div class="sec-lbl">
                    <div class="sec-lbl-icon"><i class="bi bi-pin-map-fill"></i></div>
                    <div>
                        <div class="sec-lbl-text">Alamat Pengantaran Default</div>
                        <div class="sec-lbl-sub">Otomatis terisi saat checkout — tetap bisa diganti</div>
                    </div>
                </div>

                <?php if ($alamatSudahDiisi): ?>
                <div class="info-strip info-ok">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Titik pengantaran sudah tersimpan — klik peta untuk mengubah posisi pin.</span>
                </div>
                <?php else: ?>
                <div class="info-strip info-hint">
                    <i class="bi bi-cursor-fill"></i>
                    <span>Klik peta atau gunakan <strong>"Lokasi Saya"</strong> untuk menentukan titik pengantaran. Alamat akan terisi otomatis.</span>
                </div>
                <?php endif; ?>

                <!-- Toolbar peta -->
                <div class="map-toolbar">
                    <button type="button" id="btnProfilLokasi" class="btn btn-ink"
                            onclick="profilGunakanLokasi()">
                        <i class="bi bi-geo-fill"></i> Lokasi Saya
                    </button>
                    <button type="button" id="btnProfilReset" class="btn btn-red"
                            onclick="profilResetPin()"
                            style="display:<?= $alamatSudahDiisi ? 'inline-flex' : 'none' ?>">
                        <i class="bi bi-x-circle"></i> Reset Pin
                    </button>
                </div>

                <!-- Peta -->
                <div id="profil-map"></div>

                <!-- Status peta -->
                <div class="map-status">
                    <i class="bi bi-info-circle"></i>
                    <span id="profil-map-status">
                        <?php if ($alamatSudahDiisi): ?>
                            ✓ Titik tersimpan di (<?= round($customer->lat, 4) ?>, <?= round($customer->lng, 4) ?>)
                        <?php else: ?>
                            Belum ada titik — klik peta atau gunakan "Lokasi Saya"
                        <?php endif; ?>
                    </span>
                </div>

                <!-- Alamat teks -->
                <div class="f-group">
                    <label class="f-label">
                        Alamat Lengkap
                        <span id="addrAutoBadgeProfil" class="auto-badge">
                            <i class="bi bi-magic"></i> Terisi dari peta
                        </span>
                    </label>
                    <textarea name="alamat" id="profilAlamat" rows="2" class="f-input"
                              placeholder="Klik peta — alamat terisi otomatis"><?= esc($customer->alamat ?? '') ?></textarea>
                </div>

                <div class="input-row">
                    <div class="f-group">
                        <label class="f-label">Kota</label>
                        <input type="text" name="kota" id="profilKota" class="f-input"
                               value="<?= esc($customer->kota ?? '') ?>" placeholder="Pekalongan">
                    </div>
                    <div class="f-group">
                        <label class="f-label">Kode Pos</label>
                        <input type="text" name="kodepos" id="profilKodepos" class="f-input"
                               value="<?= esc($customer->kodepos ?? '') ?>" placeholder="51111">
                    </div>
                </div>

            </div><!-- /sec-sep -->

            <div style="display:flex;justify-content:flex-end;padding-top:4px">
                <button type="submit" class="btn btn-ink" style="padding:13px 26px;font-size:14px">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div><!-- /card -->

    <!-- ══ KARTU GANTI PASSWORD ══ -->
    <div class="card">
        <div class="card-hd">
            <div class="card-hd-icon"><i class="bi bi-shield-lock-fill"></i></div>
            <div>
                <div class="card-hd-title">Ganti Password</div>
                <div class="card-hd-sub">Gunakan kombinasi huruf, angka, dan simbol</div>
            </div>
        </div>
        <form action="/shop/profil/ganti-password" method="post" class="card-body" id="formPassword">
            <?= csrf_field() ?>

            <div class="f-group">
                <label class="f-label">Password Lama</label>
                <div class="pwd-wrap">
                    <input type="password" name="password_lama" id="pwdLama"
                           class="f-input" required autocomplete="current-password">
                    <button type="button" class="pwd-toggle" onclick="togglePwd('pwdLama',this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="f-group">
                <label class="f-label">Password Baru</label>
                <div class="pwd-wrap">
                    <input type="password" name="password_baru" id="pwdBaru"
                           class="f-input" required minlength="6"
                           autocomplete="new-password" oninput="cekKuatan(this.value)">
                    <button type="button" class="pwd-toggle" onclick="togglePwd('pwdBaru',this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <div class="pwd-bars">
                    <div id="bar1" class="pwd-bar"></div>
                    <div id="bar2" class="pwd-bar"></div>
                    <div id="bar3" class="pwd-bar"></div>
                    <div id="bar4" class="pwd-bar"></div>
                </div>
                <div id="pwdLabel" class="pwd-strength-lbl"></div>
            </div>

            <div class="f-group">
                <label class="f-label">Konfirmasi Password Baru</label>
                <div class="pwd-wrap">
                    <input type="password" name="konfirmasi_password" id="pwdKonfirm"
                           class="f-input" required minlength="6"
                           autocomplete="new-password" oninput="cekKonfirmasi(this.value)">
                    <button type="button" class="pwd-toggle" onclick="togglePwd('pwdKonfirm',this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <div id="matchMsg" class="match-msg"></div>
            </div>

            <div style="display:flex;justify-content:flex-end;padding-top:4px">
                <button type="submit" class="btn btn-ink" id="btnGantiPwd" style="padding:13px 26px;font-size:14px">
                    <i class="bi bi-shield-lock"></i> Update Password
                </button>
            </div>
        </form>
    </div><!-- /card -->

</div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
/* ═══ MODAL ENGINE — UNIFIED ═══ */
function showModal(opts){
    document.getElementById('modalIco').textContent=opts.ico||'ℹ️';
    document.getElementById('modalTitle').textContent=opts.title||'';
    document.getElementById('modalMsg').innerHTML=opts.msg||'';
    document.getElementById('modalStrip').style.background=opts.strip||'var(--gold)';
    var btnsEl=document.getElementById('modalBtns');btnsEl.innerHTML='';
    (opts.btns||[{lbl:'OK',cls:'btn-ink',action:null}]).forEach(function(b){
        var el=document.createElement('button');
        el.className='btn '+(b.cls||'btn-ink');
        el.textContent=b.lbl;
        el.onclick=function(){closeModal();if(b.action)b.action();};
        btnsEl.appendChild(el);
    });
    document.getElementById('modalEl').classList.add('show');
    document.body.style.overflow='hidden';
}
function closeModal(){document.getElementById('modalEl').classList.remove('show');document.body.style.overflow='';}
document.addEventListener('keydown',function(e){if(e.key==='Escape')closeModal();});

/* ═══ TOAST ═══ */
var _toastTmr;
function showToast(ico,title,msg,type){
    var el=document.getElementById('toastEl');
    el.className='toast-el '+(type||'');
    el.innerHTML='<span style="font-size:16px">'+ico+'</span><div><strong style="color:var(--ink);font-size:13px">'+title+'</strong><br><span style="font-size:11px;color:var(--muted)">'+msg+'</span></div>';
    el.classList.add('show');
    clearTimeout(_toastTmr);
    _toastTmr=setTimeout(function(){el.classList.remove('show');},3000);
}

/* ═══ UPLOAD FOTO ═══ */
document.getElementById('inputFoto').addEventListener('change', function(){
    var file=this.files[0];
    if(!file)return;
    if(!['image/jpeg','image/png','image/webp'].includes(file.type)){
        showModal({ico:'⚠️',title:'Format Tidak Didukung',msg:'File harus berformat JPG, PNG, atau WEBP.',strip:'#F59E0B',btns:[{lbl:'OK',cls:'btn-ink',action:null}]});
        this.value='';return;
    }
    if(file.size>2*1024*1024){
        showModal({ico:'⚠️',title:'File Terlalu Besar',msg:'Ukuran file maksimal <strong>2MB</strong>. Kompres foto terlebih dahulu.',strip:'#F59E0B',btns:[{lbl:'OK',cls:'btn-ink',action:null}]});
        this.value='';return;
    }
    var reader=new FileReader();
    reader.onload=function(e){
        document.getElementById('avatarPreview').innerHTML='<img src="'+e.target.result+'" style="width:100%;height:100%;object-fit:cover">';
    };
    reader.readAsDataURL(file);
    document.getElementById('uploadSpinner').style.display='block';
    document.getElementById('formFoto').submit();
});

/* ═══ PETA PROFIL ═══ */
var TOKO_LAT=-6.8941799,TOKO_LNG=109.6169542;
var savedLat=<?= !empty($customer->lat) ? (float)$customer->lat : 'null' ?>;
var savedLng=<?= !empty($customer->lng) ? (float)$customer->lng : 'null' ?>;

var profilMap=L.map('profil-map').setView(
    savedLat?[savedLat,savedLng]:[TOKO_LAT,TOKO_LNG],
    savedLat?16:14
);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap',maxZoom:19}).addTo(profilMap);

function buatIcon(emoji,warna){
    return L.divIcon({
        className:'',
        html:'<div style="background:'+warna+';color:#fff;border-radius:50% 50% 50% 0;width:32px;height:32px;transform:rotate(-45deg);border:2px solid #fff;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,.3)"><span style="transform:rotate(45deg);font-size:15px">'+emoji+'</span></div>',
        iconSize:[32,32],iconAnchor:[16,32],popupAnchor:[0,-34]
    });
}

L.marker([TOKO_LAT,TOKO_LNG],{icon:buatIcon('🏠','#18140F')})
    .addTo(profilMap).bindPopup('<b>K-ZOR Interior</b>');

var profilMarker=null;
var _geoCtrl=null,_geoTmr=null;

if(savedLat&&savedLng){pasangMarkerProfil(savedLat,savedLng,true);}

profilMap.on('click',function(e){pasangMarkerProfil(e.latlng.lat,e.latlng.lng,false);});

function pasangMarkerProfil(lat,lng,skipGeocode){
    if(profilMarker)profilMap.removeLayer(profilMarker);
    profilMarker=L.marker([lat,lng],{icon:buatIcon('📦','#B8963E'),draggable:true})
        .addTo(profilMap)
        .bindPopup('📦 Titik pengantaranmu<br><small>Seret untuk menyesuaikan</small>')
        .openPopup();
    profilMarker.on('dragend',function(){
        var p=profilMarker.getLatLng();
        simpanKoordinat(p.lat,p.lng);
        doGeocode(p.lat,p.lng);
    });
    simpanKoordinat(lat,lng);
    if(!skipGeocode)doGeocode(lat,lng);
    document.getElementById('btnProfilReset').style.display='inline-flex';
}

function simpanKoordinat(lat,lng){
    document.getElementById('profil_lat').value=lat.toFixed(7);
    document.getElementById('profil_lng').value=lng.toFixed(7);
    document.getElementById('profil-map-status').textContent=
        '✓ Titik ditandai di ('+lat.toFixed(4)+', '+lng.toFixed(4)+') — simpan untuk menyimpan';
}

function doGeocode(lat,lng){
    if(_geoTmr)clearTimeout(_geoTmr);
    _geoTmr=setTimeout(function(){
        if(_geoCtrl){try{_geoCtrl.abort();}catch(e){}}
        _geoCtrl=new AbortController();
        fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat='+lat+'&lon='+lng+'&addressdetails=1',
            {headers:{'Accept-Language':'id',Accept:'application/json'},signal:_geoCtrl.signal})
            .then(function(r){return r.json();})
            .then(function(data){
                if(!data||!data.address)return;
                var a=data.address;
                var jalan=(a.road||a.pedestrian||a.footway||'');
                var nomor=a.house_number?' No.'+a.house_number:'';
                var rt=a.quarter||a.neighbourhood||'';
                var kel=a.village||a.suburb||'';
                var kec=a.county||a.city_district||'';
                var baris1=(jalan+nomor).trim();
                var baris2=[rt,kel,kec].filter(Boolean).join(', ');
                var alamat=[baris1,baris2].filter(Boolean).join(', ')||data.display_name.split(',').slice(0,3).join(',').trim();
                document.getElementById('profilAlamat').value=alamat;
                document.getElementById('profilKota').value=a.city||a.town||a.municipality||a.regency||'';
                document.getElementById('profilKodepos').value=a.postcode||'';
                document.getElementById('addrAutoBadgeProfil').classList.add('show');
            })
            .catch(function(e){if(e&&e.name!=='AbortError')console.warn('Geocode error:',e);});
    },350);
}

function profilGunakanLokasi(){
    var btn=document.getElementById('btnProfilLokasi');
    if(!navigator.geolocation){
        showModal({ico:'📍',title:'Browser Tidak Mendukung',msg:'Browser kamu tidak mendukung geolokasi. Klik langsung di peta.',btns:[{lbl:'OK',cls:'btn-ink',action:null}]});
        return;
    }
    setLokasiLoading(btn,true);
    var selesai=false;
    var timer=setTimeout(function(){if(!selesai){selesai=true;gunakanIP(btn);}},6000);
    navigator.geolocation.getCurrentPosition(
        function(pos){
            if(selesai)return;selesai=true;clearTimeout(timer);
            pasangMarkerProfil(pos.coords.latitude,pos.coords.longitude,false);
            profilMap.setView([pos.coords.latitude,pos.coords.longitude],17);
            setLokasiLoading(btn,false);
            showToast('📍','Lokasi GPS Terdeteksi','Marker dipasang di lokasi kamu','ok');
        },
        function(err){
            if(selesai)return;selesai=true;clearTimeout(timer);
            if(err.code===1){
                setLokasiLoading(btn,false);
                showModal({ico:'📍',title:'Izin Lokasi Ditolak',msg:'Browser memblokir akses lokasi.<br><br>Aktifkan izin lokasi di pengaturan browser, atau <strong>klik langsung di peta</strong> untuk menandai titik.',strip:'#F59E0B',btns:[{lbl:'Mengerti',cls:'btn-ink',action:function(){document.getElementById('profil-map').scrollIntoView({behavior:'smooth',block:'center'});}}]});
            }else{gunakanIP(btn);}
        },
        {enableHighAccuracy:true,timeout:5000,maximumAge:30000}
    );
}

function gunakanIP(btn){
    setLokasiLoading(btn,true,'Mendeteksi…');
    fetch('https://ipapi.co/json/')
        .then(function(r){return r.json();})
        .then(function(d){
            if(d&&d.latitude&&d.longitude){
                pasangMarkerProfil(parseFloat(d.latitude),parseFloat(d.longitude),false);
                profilMap.setView([parseFloat(d.latitude),parseFloat(d.longitude)],14);
                showToast('⚠️','Akurasi Perkiraan','Seret marker ke lokasi tepat rumahmu','warn');
            }else{
                showModal({ico:'🗺️',title:'Lokasi Tidak Terdeteksi',msg:'Tidak dapat mendeteksi lokasi otomatis. <strong>Klik langsung di peta</strong> untuk menentukan titik.',btns:[{lbl:'OK, Klik Peta',cls:'btn-ink',action:function(){document.getElementById('profil-map').scrollIntoView({behavior:'smooth',block:'center'});}}]});
            }
        })
        .catch(function(){
            showModal({ico:'🗺️',title:'Lokasi Tidak Terdeteksi',msg:'Tidak dapat mendeteksi lokasi. <strong>Klik langsung di peta</strong> untuk menentukan titik pengantaran.',btns:[{lbl:'OK',cls:'btn-ink',action:null}]});
        })
        .finally(function(){setLokasiLoading(btn,false);});
}

function setLokasiLoading(btn,loading,label){
    btn.disabled=loading;
    btn.innerHTML=loading
        ?'<span style="display:inline-block;animation:spin .5s linear infinite">↻</span> '+(label||'Mencari…')
        :'<i class="bi bi-geo-fill"></i> Lokasi Saya';
}

function profilResetPin(){
    if(profilMarker){profilMap.removeLayer(profilMarker);profilMarker=null;}
    document.getElementById('profil_lat').value='';
    document.getElementById('profil_lng').value='';
    document.getElementById('profil-map-status').textContent='Belum ada titik — klik peta atau gunakan "Lokasi Saya"';
    document.getElementById('btnProfilReset').style.display='none';
    document.getElementById('addrAutoBadgeProfil').classList.remove('show');
    profilMap.setView([TOKO_LAT,TOKO_LNG],14);
    showToast('🔄','Pin Direset','Klik peta untuk menandai ulang','ok');
}

/* ═══ PASSWORD ═══ */
function togglePwd(id,btn){
    var input=document.getElementById(id);
    var isText=input.type==='text';
    input.type=isText?'password':'text';
    btn.innerHTML=isText?'<i class="bi bi-eye"></i>':'<i class="bi bi-eye-slash"></i>';
}

function cekKuatan(val){
    var skor=0;
    if(val.length>=6)skor++;
    if(val.length>=10)skor++;
    if(/[A-Z]/.test(val)&&/[0-9]/.test(val))skor++;
    if(/[^A-Za-z0-9]/.test(val))skor++;
    var warna=['#EF4444','#F97316','#EAB308','#22C55E'];
    var label=['Lemah','Cukup','Kuat','Sangat Kuat'];
    ['bar1','bar2','bar3','bar4'].forEach(function(id,i){
        document.getElementById(id).style.background=i<skor?warna[skor-1]:'var(--smoke)';
    });
    var el=document.getElementById('pwdLabel');
    el.textContent=val.length>0?(label[skor-1]||''):'';
    el.style.color=skor>0?warna[skor-1]:'var(--muted)';
}

function cekKonfirmasi(val){
    var baru=document.getElementById('pwdBaru').value;
    var msg=document.getElementById('matchMsg');
    if(!val){msg.textContent='';return;}
    if(val===baru){msg.textContent='✓ Password cocok';msg.style.color='#22C55E';}
    else{msg.textContent='✗ Password tidak cocok';msg.style.color='#EF4444';}
}

document.getElementById('formPassword').addEventListener('submit',function(e){
    if(document.getElementById('pwdBaru').value!==document.getElementById('pwdKonfirm').value){
        e.preventDefault();
        showModal({
            ico:'🔐',title:'Password Tidak Cocok',
            msg:'Konfirmasi password baru tidak sesuai. Periksa kembali sebelum menyimpan.',
            strip:'#B91C1C',
            btns:[{lbl:'Periksa Lagi',cls:'btn-ink',action:null}]
        });
    }
});

/* Flash message dari session → modal */
(function(){
    var alertStack=document.getElementById('kzorAlertStack');
    if(!alertStack)return;
    var alerts=alertStack.querySelectorAll('.kzr-alert');
    if(!alerts.length)return;
    var first=alerts[0];
    var title=first.querySelector('.kzr-al-title')?.innerText||'Informasi';
    var message=first.querySelector('.kzr-al-msg')?.innerText||'';
    var isError=first.classList.contains('kzr-alert--error');
    alertStack.innerHTML='';
    showModal({
        ico:isError?'⚠️':'✅',
        title:title,
        msg:message,
        strip:isError?'#B91C1C':'var(--gold)',
        btns:[{lbl:'Mengerti',cls:'btn-ink',action:null}]
    });
})();
</script>

<?= $this->endSection() ?>
