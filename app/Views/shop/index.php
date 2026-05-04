<?php $this->extend('layouts/shop') ?>
<?php $this->section('content') ?>

<?php if (empty($keyword)): ?>
<!-- ═══════════════ HERO ═══════════════ -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-6">
                <span class="hero-eyebrow">Koleksi Eksklusif</span>
                <h1>Ciptakan <em>Ruang</em><br>Impian Anda</h1>
                <p class="hero-sub mt-3 mb-5">Furniture & dekorasi premium dengan desain timeless yang menghadirkan keanggunan ke setiap sudut rumah Anda.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#produk" class="btn-hero-primary" data-no-loader>Jelajahi Koleksi</a>
                    <a href="#profil" class="btn-hero-secondary" data-no-loader>Tentang Kami</a>
                </div>
                <div class="hero-stats d-flex gap-4 mt-5">
                    <div><div class="stat-num">500+</div><div class="stat-lbl">Produk Interior</div></div>
                    <div class="stat-divider"></div>
                    <div><div class="stat-num">2k+</div><div class="stat-lbl">Proyek Selesai</div></div>
                    <div class="stat-divider"></div>
                    <div><div class="stat-num">4.9</div><div class="stat-lbl">Rating Pelanggan</div></div>
                </div>
            </div>

            <!-- ── HERO SLIDESHOW (foto lokal) ── -->
            <div class="col-md-6 d-none d-md-flex justify-content-end">
                <div style="position:relative;animation:heroImg .9s var(--ease) .2s both">

                    <!-- Slideshow wrapper -->
                    <div id="heroSlideshow"
                         style="width:460px;max-width:100%;height:400px;
                                border-radius:var(--r-lg);overflow:hidden;
                                box-shadow:0 32px 80px rgba(0,0,0,.45);
                                position:relative;cursor:pointer"
                         onclick="heroNext()">

                        <?php
                        $heroPhotos = [
                            'interior1.png',
                            'interior2.jpg',
                            'interior3.png',
                            'interior4.png',
                        ];
    foreach ($heroPhotos as $hi => $photo): ?>
                        <img src="/uploads/hero/<?= $photo ?>"
                             class="hero-slide"
                             style="position:absolute;inset:0;width:100%;height:100%;
                                    object-fit:cover;
                                    opacity:<?= $hi === 0 ? '1' : '0' ?>;
                                    transition:opacity .9s var(--ease);"
                             alt="Interior K-ZOR <?= $hi + 1 ?>"
                             onerror="this.style.display='none'">
                        <?php endforeach; ?>

                        <!-- Prev / Next arrows -->
                        <button onclick="event.stopPropagation();heroPrev()"
                                style="position:absolute;left:12px;top:50%;transform:translateY(-50%);
                                       z-index:3;width:32px;height:32px;border-radius:50%;
                                       background:rgba(28,26,22,.55);border:1px solid rgba(255,255,255,.15);
                                       color:#fff;font-size:14px;cursor:pointer;
                                       display:flex;align-items:center;justify-content:center;
                                       transition:background .2s;backdrop-filter:blur(4px)"
                                onmouseover="this.style.background='rgba(28,26,22,.85)'"
                                onmouseout="this.style.background='rgba(28,26,22,.55)'"
                                aria-label="Sebelumnya">‹</button>
                        <button onclick="event.stopPropagation();heroNext()"
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);
                                       z-index:3;width:32px;height:32px;border-radius:50%;
                                       background:rgba(28,26,22,.55);border:1px solid rgba(255,255,255,.15);
                                       color:#fff;font-size:14px;cursor:pointer;
                                       display:flex;align-items:center;justify-content:center;
                                       transition:background .2s;backdrop-filter:blur(4px)"
                                onmouseover="this.style.background='rgba(28,26,22,.85)'"
                                onmouseout="this.style.background='rgba(28,26,22,.55)'"
                                aria-label="Berikutnya">›</button>

                        <!-- Dots navigasi -->
                        <div style="position:absolute;bottom:14px;left:50%;
                                    transform:translateX(-50%);
                                    display:flex;gap:6px;z-index:3">
                            <?php foreach ($heroPhotos as $hi => $p): ?>
                            <span class="hero-dot"
                                  onclick="event.stopPropagation();heroGoTo(<?= $hi ?>)"
                                  style="width:<?= $hi === 0 ? '20' : '6' ?>px;height:6px;
                                         border-radius:3px;cursor:pointer;
                                         background:<?= $hi === 0 ? 'rgba(255,255,255,.9)' : 'rgba(255,255,255,.35)' ?>;
                                         transition:all .35s var(--ease);
                                         display:inline-block"></span>
                            <?php endforeach; ?>
                        </div>

                        <!-- Counter -->
                        <div style="position:absolute;top:12px;right:12px;z-index:3;
                                    background:rgba(28,26,22,.55);border-radius:20px;
                                    padding:3px 10px;font-size:10px;font-weight:600;
                                    color:rgba(255,255,255,.7);letter-spacing:.5px;
                                    backdrop-filter:blur(4px)">
                            <span id="heroCountCur">1</span> / <?= count($heroPhotos) ?>
                        </div>
                    </div>

                    <!-- Badge kiri bawah -->
                    <div style="position:absolute;bottom:24px;left:-22px;
                                background:var(--white);border-radius:var(--r-sm);
                                padding:13px 17px;box-shadow:var(--sh-xl);min-width:150px;
                                z-index:4">
                        <div style="font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:4px">Kepuasan</div>
                        <div style="font-family:var(--ff-display);font-size:1.5rem;font-weight:600;color:var(--ink-dk);line-height:1">98%</div>
                        <div style="font-size:11px;color:var(--muted);margin-top:2px">Pelanggan Puas</div>
                    </div>

                    <!-- Badge kanan atas -->
                    <div style="position:absolute;top:22px;right:-18px;
                                background:var(--ink-dk);border-radius:var(--r-sm);
                                padding:13px 17px;box-shadow:var(--sh-xl);z-index:4">
                        <div style="font-size:9px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.38);margin-bottom:4px">Berdiri Sejak</div>
                        <div style="font-family:var(--ff-display);font-size:1.35rem;font-weight:600;color:var(--gold-lt);line-height:1">2018</div>
                    </div>
                </div>
            </div>
        </div>

            <!-- ── HERO SLIDESHOW MOBILE (hanya tampil di < md) ── -->
            <div class="col-12 d-md-none mt-4">
                <div id="heroSlideshowMobile"
                     style="width:100%;height:220px;border-radius:var(--r-md);
                            overflow:hidden;position:relative;cursor:pointer"
                     onclick="heroNext()">

                    <?php foreach ($heroPhotos as $hi => $photo): ?>
                    <img src="/uploads/hero/<?= $photo ?>"
                         class="hero-slide-mobile"
                         style="position:absolute;inset:0;width:100%;height:100%;
                                object-fit:cover;
                                opacity:<?= $hi === 0 ? '1' : '0' ?>;
                                transition:opacity .9s var(--ease);"
                         alt="Interior K-ZOR <?= $hi + 1 ?>"
                         onerror="this.style.display='none'">
                    <?php endforeach; ?>

                    <!-- Dots mobile -->
                    <div style="position:absolute;bottom:10px;left:50%;
                                transform:translateX(-50%);display:flex;gap:5px;z-index:3">
                        <?php foreach ($heroPhotos as $hi => $p): ?>
                        <span class="hero-dot-mobile"
                              onclick="event.stopPropagation();heroGoTo(<?= $hi ?>)"
                              style="width:<?= $hi === 0 ? '18' : '5' ?>px;height:5px;
                                     border-radius:3px;cursor:pointer;
                                     background:<?= $hi === 0 ? 'rgba(255,255,255,.9)' : 'rgba(255,255,255,.35)' ?>;
                                     transition:all .35s;display:inline-block"></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
@keyframes heroImg{from{opacity:0;transform:translateY(24px) scale(.96)}to{opacity:1;transform:translateY(0) scale(1)}}
</style>

<script>
(function(){
    var slides = document.querySelectorAll('.hero-slide');
    var dots   = document.querySelectorAll('.hero-dot');
    var counter= document.getElementById('heroCountCur');
    var cur    = 0, total = slides.length, timer;
    var slidesMob = document.querySelectorAll('.hero-slide-mobile');
    var dotsMob   = document.querySelectorAll('.hero-dot-mobile');

    function goTo(n){
        /* ── fade out current ── */
        if(slides[cur])    { slides[cur].style.opacity    = '0'; }
        if(slidesMob[cur]) { slidesMob[cur].style.opacity = '0'; }
        if(dots[cur])      { dots[cur].style.background = 'rgba(255,255,255,.35)'; dots[cur].style.width = '6px'; }
        if(dotsMob[cur])   { dotsMob[cur].style.background = 'rgba(255,255,255,.35)'; dotsMob[cur].style.width = '5px'; }

        cur = (n + total) % total;

        /* ── fade in next ── */
        if(slides[cur])    { slides[cur].style.opacity    = '1'; }
        if(slidesMob[cur]) { slidesMob[cur].style.opacity = '1'; }
        if(dots[cur])      { dots[cur].style.background = 'rgba(255,255,255,.9)'; dots[cur].style.width = '20px'; }
        if(dotsMob[cur])   { dotsMob[cur].style.background = 'rgba(255,255,255,.9)'; dotsMob[cur].style.width = '18px'; }

        if(counter) counter.textContent = cur + 1;

        clearInterval(timer);
        timer = setInterval(function(){ goTo(cur + 1); }, 4500);
    }

    window.heroGoTo = function(n){ goTo(n); };
    window.heroNext = function(){ goTo(cur + 1); };
    window.heroPrev = function(){ goTo(cur - 1); };

    /* auto-play */
    timer = setInterval(function(){ goTo(cur + 1); }, 4500);

    /* pause on hover */
    var ss = document.getElementById('heroSlideshow');
    if(ss){
        ss.addEventListener('mouseenter', function(){ clearInterval(timer); });
        ss.addEventListener('mouseleave', function(){ timer = setInterval(function(){ goTo(cur + 1); }, 4500); });
    }
})();
</script>

<!-- ═══════════════ CARA BELANJA ═══════════════ -->
<section style="padding:72px 0;background:var(--c-50);border-top:1px solid var(--smoke);border-bottom:1px solid var(--smoke)">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-eyebrow">Panduan Belanja</span>
            <h2 class="section-title">Belanja Mudah dalam 6 Langkah</h2>
            <p style="color:var(--muted);font-size:14px;margin-top:8px;max-width:480px;margin-left:auto;margin-right:auto;line-height:1.7">
                Ikuti langkah berikut agar pesananmu diproses dengan cepat dan tepat sasaran
            </p>
        </div>
 
        <div class="row g-3 text-center step-wrapper">
            <?php foreach ([
                ['🙋','1. Buat Akun',         'Daftar dengan email aktif. Sudah punya akun? Langsung login.'],
                ['📍','2. Isi Profil & Alamat','<strong style="color:var(--gold-dk)">Penting!</strong> Isi alamat pengiriman di menu Profil agar ongkir dihitung otomatis.'],
                ['🔍','3. Pilih Produk',       'Telusuri koleksi atau gunakan pencarian. Klik produk untuk lihat detail.'],
                ['🛒','4. Tambah Keranjang',   'Pilih variant & jumlah, lalu klik "Tambah Keranjang" atau "Beli Sekarang".'],
                ['📝','5. Checkout',           'Konfirmasi titik pengiriman di peta. Ongkir dihitung otomatis sesuai jarak.'],
                ['✅','6. Selesai & Pantau',   'Pilih metode bayar, klik Pesan, lalu pantau status di menu Riwayat.'],
            ] as $n => $s): ?>
            <div class="col-6 col-md-4 col-lg-2 position-relative reveal" style="transition-delay:<?= $n * .07 ?>s">
                <div class="step-card p-4 h-100" style="<?= $n === 1 ? 'border-color:var(--gold);background:var(--gold-pale)' : '' ?>">
                    <?php if ($n === 1): ?>
                    <div class="step-number" style="background:var(--gold);color:#fff">⚠ Penting</div>
                    <?php else: ?>
                    <div class="step-number"><?= $n + 1 ?></div>
                    <?php endif; ?>
                    <div class="step-icon mb-3" style="font-size:32px"><?= $s[0] ?></div>
                    <h6 style="font-size:13px;font-weight:700;color:var(--ink-dk);margin-bottom:6px"><?= $s[1] ?></h6>
                    <p class="mb-0" style="font-size:12px;color:var(--ink-lt);line-height:1.6"><?= $s[2] ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
 
        <!-- CTA Banner ekspedisi pribadi -->
        <div style="margin-top:28px;background:linear-gradient(135deg,var(--ink-dk),var(--c-800));
                    border-radius:var(--r-md);padding:20px 28px;
                    display:flex;align-items:center;justify-content:space-between;
                    flex-wrap:wrap;gap:14px">
            <div>
                <div style="font-size:12px;color:rgba(255,255,255,.5);letter-spacing:1.5px;text-transform:uppercase;margin-bottom:5px">
                    Pengiriman Ekspedisi Pribadi
                </div>
                <div style="color:#fff;font-size:14px;font-weight:500;line-height:1.6">
                    Kami menggunakan armada pengiriman sendiri • Tarif <strong style="color:var(--gold-lt)">Rp 7.000/km</strong> dari toko ke rumahmu
                </div>
            </div>
            <a href="/shop/profil" class="btn-hero-primary" style="white-space:nowrap;flex-shrink:0">
                <i class="bi bi-person-circle" style="font-size:13px"></i>
                Isi Alamat Sekarang
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ═══════════════ KATEGORI ═══════════════ -->
<?php if (!empty($categories)): ?>
<section style="padding:28px 0 0;background:var(--white);border-bottom:1px solid var(--smoke)">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="section-eyebrow">Kategori</span>
                <h2 class="section-title" style="font-size:clamp(1.4rem,2.5vw,2rem)">Temukan Gaya Anda</h2>
            </div>
        </div>
        <div class="overflow-auto pb-3" style="-webkit-overflow-scrolling:touch">
            <div class="d-flex gap-2" style="width:max-content">
                <a href="#" class="kategori-pill <?= empty($aktif_kategori) ? 'active' : '' ?>"
                   onclick="doFilterKategori(this,'');return false;" data-no-loader>
                    <span>✦</span><span>Semua</span>
                </a>
                <?php foreach ($categories as $cat):
                    $icon = '◆';
                    $nm = strtolower($cat['nama_kategori'] ?? '');
                    if (strpos($nm, 'kursi') !== false) {
                        $icon = '🪑';
                    } elseif (strpos($nm, 'meja') !== false) {
                        $icon = '🪵';
                    } elseif (strpos($nm, 'lampu') !== false) {
                        $icon = '💡';
                    } elseif (strpos($nm, 'dekorasi') !== false) {
                        $icon = '🖼';
                    } elseif (strpos($nm, 'sofa') !== false) {
                        $icon = '🛋';
                    }
                    ?>
                <a href="#"
                   class="kategori-pill <?= ($aktif_kategori ?? '') === $cat['slug'] ? 'active' : '' ?>"
                   onclick="doFilterKategori(this,'<?= esc($cat['slug']) ?>');return false;" data-no-loader>
                    <span><?= $icon ?></span>
                    <span><?= esc($cat['nama_kategori']) ?></span>
                    <?php if (!empty($cat['jumlah_produk'])): ?>
                        <span style="font-size:10px;opacity:.5">(<?= (int)$cat['jumlah_produk'] ?>)</span>
                    <?php endif; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ═══════════════ PRODUK ═══════════════ -->
<section style="padding:52px 0 72px;background:var(--white)" id="produk">
    <div class="container">
        <div id="productsWrapper">
            <?= view('shop/partials/product_cards', ['products' => $products]) ?>
            <?php if (!empty($products) && count($products) >= 8 && empty($keyword) && empty($aktif_kategori)): ?>
            <div class="text-center mt-5" id="lihatSemuaWrap">
                <button onclick="lihatSemuaProduk()" class="btn-hero-primary-dark">
                    Lihat Semua Produk
                </button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if (empty($keyword)): ?>

<!-- Gold divider -->
<div style="height:1px;background:linear-gradient(to right,transparent,var(--gold),transparent)"></div>

<!-- ═══════════════ PROFIL ═══════════════ -->
<section style="padding:80px 0;background:var(--white)" id="profil">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-5 reveal">
                <div style="position:relative">
                    <!-- Gunakan foto lokal interior2 untuk profil -->
                    <img src="/uploads/hero/interior2.jpg"
                         class="profil-img-main" alt="Showroom K-ZOR"
                         style="box-shadow:var(--sh-xl)"
                         onerror="this.src='/uploads/hero/interior1.png'">
                    <div style="position:absolute;bottom:-18px;right:-16px;
                                background:var(--gold);color:var(--white);
                                border-radius:var(--r-sm);padding:16px 20px;
                                box-shadow:var(--sh-lg)">
                        <div style="font-size:9px;letter-spacing:2px;text-transform:uppercase;opacity:.7;margin-bottom:4px">Berdiri Sejak</div>
                        <div style="font-family:var(--ff-display);font-size:2rem;font-weight:600;line-height:1">2018</div>
                    </div>
                </div>
            </div>
            <div class="col-md-7 reveal" style="transition-delay:.1s">
                <span class="section-eyebrow">Tentang K-ZOR Interior</span>
                <h2 class="section-title mb-5">Furniture & Dekorasi<br>Berkualitas Tinggi</h2>
                <div class="d-flex flex-column gap-4">
                    <?php foreach ([
                            ['01','Material Pilihan',                'Kayu jati, rotan, dan fabric premium yang dipilih untuk ketahanan & estetika jangka panjang.'],
                            ['02','Garansi 1 Tahun',                 'Setiap produk dilengkapi garansi resmi 1 tahun sebagai bentuk komitmen kami.'],
                            ['03','Pengiriman ke Seluruh Indonesia', 'Kami menjangkau seluruh Indonesia dengan layanan pengiriman aman & tepat waktu.'],
                        ] as $i => $p): ?>
                    <div class="d-flex gap-4 align-items-start reveal" style="transition-delay:<?= .15 + $i * .08 ?>s">
                        <div style="width:34px;height:34px;border:1px solid var(--smoke);
                                    border-radius:var(--r-xs);display:flex;align-items:center;
                                    justify-content:center;flex-shrink:0;
                                    font-size:11px;font-weight:700;color:var(--gold-dk);
                                    letter-spacing:.5px;background:var(--gold-pale)">
                            <?= $p[0] ?>
                        </div>
                        <div>
                            <div style="font-size:14px;font-weight:600;color:var(--ink-dk);margin-bottom:4px"><?= $p[1] ?></div>
                            <div style="font-size:13px;color:var(--ink-lt);line-height:1.65"><?= $p[2] ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-5">
                    <a href="#produk" class="btn-hero-primary" data-no-loader>Mulai Belanja</a>
                </div>
            </div>
        </div>
    </div>
</section>

<div style="height:1px;background:var(--smoke)"></div>

<!-- ═══════════════ TESTIMONI ═══════════════ -->
<section style="padding:80px 0;background:var(--c-50)">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-eyebrow">Testimoni</span>
            <h2 class="section-title">Kata Pelanggan Kami</h2>
        </div>
        <div class="row g-4">
            <?php foreach ([
                    ['Anita Wijaya', 'Jakarta',  'A','Kursi tamu yang saya beli kualitasnya luar biasa. Detail pengerjaan dan materialnya sangat premium. Sangat merekomendasikan!'],
                    ['Budi Santoso', 'Bandung',  'B','Rumah terasa jauh lebih elegan setelah membeli furniture dari K-ZOR. Pelayanan ramah dan pengiriman tepat waktu.'],
                    ['Citra Dewi',   'Surabaya', 'C','Lampu gantungnya cantik sekali, kualitas premium. Sudah setahun dipakai masih sempurna. Terima kasih K-ZOR!'],
            ] as $i => $t): ?>
            <div class="col-md-4 reveal" style="transition-delay:<?= $i * .1 ?>s">
                <div class="testi-card h-100">
                    <div style="color:var(--gold);font-size:13px;letter-spacing:2px;margin-bottom:12px;position:relative;z-index:1">★★★★★</div>
                    <p style="font-size:14px;line-height:1.75;color:var(--ink-lt);margin-bottom:20px;position:relative;z-index:1">"<?= $t[3] ?>"</p>
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:38px;height:38px;border-radius:50%;background:var(--ink-dk);
                                    display:flex;align-items:center;justify-content:center;
                                    font-family:var(--ff-display);font-size:15px;color:var(--gold-lt);flex-shrink:0">
                            <?= $t[2] ?>
                        </div>
                        <div>
                            <div style="font-size:14px;font-weight:600;color:var(--ink-dk)"><?= $t[0] ?></div>
                            <div style="font-size:11px;color:var(--muted);letter-spacing:.4px"><?= $t[1] ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════════ KONTAK ═══════════════ -->
<section class="kontak-section py-5" id="kontak">
    <div class="container" style="padding-top:40px;padding-bottom:40px">
        <div class="text-center mb-5">
            <span class="section-eyebrow" style="color:var(--gold-lt)">Kontak & Lokasi</span>
            <h2 class="section-title" style="color:var(--white)">Hubungi & Kunjungi Kami</h2>
            <p style="color:rgba(255,255,255,.45);font-size:13px;margin-top:8px;letter-spacing:.5px">
                Senin – Minggu &nbsp;|&nbsp; 09.00 – 18.00 WIB
            </p>
        </div>

        <!-- Kartu Kontak -->
        <div class="row g-3 mb-5">
            <!-- WhatsApp -->
            <div class="col-sm-6 col-md-3 reveal">
                <a href="https://wa.me/6281234567890?text=Halo%20K-ZOR%20Interior%2C%20saya%20ingin%20bertanya%20tentang%20produk" 
                   target="_blank" class="kontak-card" 
                   style="text-decoration:none;display:flex;align-items:center;gap:14px;cursor:pointer;transition:transform .2s,box-shadow .2s"
                   onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.3)'"
                   onmouseout="this.style.transform='';this.style.boxShadow=''">
                    <div class="kontak-icon" style="background:#25D366;border-radius:12px;width:44px;height:44px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="white" viewBox="0 0 16 16">
                            <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="kontak-label">WhatsApp</div>
                        <div class="kontak-val">0812-3456-7890</div>
                        <div style="font-size:10px;color:rgba(255,255,255,.4);margin-top:2px">Klik untuk chat langsung</div>
                    </div>
                </a>
            </div>

            <!-- Email -->
            <div class="col-sm-6 col-md-3 reveal">
                <a href="mailto:interior@kzor.com?subject=Pertanyaan%20Produk%20K-ZOR" 
                   class="kontak-card"
                   style="text-decoration:none;display:flex;align-items:center;gap:14px;cursor:pointer;transition:transform .2s,box-shadow .2s"
                   onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.3)'"
                   onmouseout="this.style.transform='';this.style.boxShadow=''">
                    <div class="kontak-icon" style="background:#EA4335;border-radius:12px;width:44px;height:44px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" viewBox="0 0 16 16">
                            <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="kontak-label">Email</div>
                        <div class="kontak-val">interior@kzor.com</div>
                        <div style="font-size:10px;color:rgba(255,255,255,.4);margin-top:2px">Klik untuk kirim email</div>
                    </div>
                </a>
            </div>

            <!-- Facebook -->
            <div class="col-sm-6 col-md-3 reveal">
                <a href="https://facebook.com/kzor.interior" target="_blank" 
                   class="kontak-card"
                   style="text-decoration:none;display:flex;align-items:center;gap:14px;cursor:pointer;transition:transform .2s,box-shadow .2s"
                   onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.3)'"
                   onmouseout="this.style.transform='';this.style.boxShadow=''">
                    <div class="kontak-icon" style="background:#1877F2;border-radius:12px;width:44px;height:44px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" viewBox="0 0 16 16">
                            <path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="kontak-label">Facebook</div>
                        <div class="kontak-val">kzor.interior</div>
                        <div style="font-size:10px;color:rgba(255,255,255,.4);margin-top:2px">Klik untuk ke halaman kami</div>
                    </div>
                </a>
            </div>

            <!-- Alamat -->
            <div class="col-sm-6 col-md-3 reveal">
                <a href="https://maps.app.goo.gl/MxRhSqpj8NDW9b2v5" target="_blank" 
                   class="kontak-card"
                   style="text-decoration:none;display:flex;align-items:center;gap:14px;cursor:pointer;transition:transform .2s,box-shadow .2s"
                   onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,.3)'"
                   onmouseout="this.style.transform='';this.style.boxShadow=''">
                    <div class="kontak-icon" style="background:var(--gold,#B8963E);border-radius:12px;width:44px;height:44px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" viewBox="0 0 16 16">
                            <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="kontak-label">Alamat</div>
                        <div class="kontak-val">Jl. Mayjen Sutoyo No.226</div>
                        <div style="font-size:10px;color:rgba(255,255,255,.4);margin-top:2px">Klik untuk buka Maps</div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Peta -->
        <div class="reveal">
            <div id="map" style="border-radius:16px;overflow:hidden;border:2px solid rgba(255,255,255,.08)"></div>
            <div class="text-center mt-4">
                <a href="https://maps.app.goo.gl/MxRhSqpj8NDW9b2v5" target="_blank" class="btn-map">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" style="margin-right:6px">
                        <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                    </svg>
                    Buka di Google Maps
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ═══════════════ MODAL VARIANT ═══════════════ -->
<div id="mvOverlay"
     style="display:none;position:fixed;inset:0;z-index:9999;
            background:rgba(28,26,22,.55);backdrop-filter:blur(8px);
            align-items:center;justify-content:center"
     onclick="if(event.target===this)mvClose()">
    <div style="background:var(--white);border-radius:var(--r-lg);
                width:92%;max-width:450px;max-height:90vh;overflow-y:auto;
                animation:mvIn .28s var(--spring,cubic-bezier(.34,1.56,.64,1));
                box-shadow:var(--sh-xl)">

        <!-- Header -->
        <div style="background:var(--ink-dk);color:var(--white);
                    padding:16px 20px;border-radius:var(--r-lg) var(--r-lg) 0 0;
                    display:flex;align-items:center;gap:12px;position:sticky;top:0;z-index:1">
            <div style="flex:1;min-width:0">
                <div id="mvTitle"
                     style="font-family:var(--ff-display);font-size:17px;font-weight:600;
                            white-space:nowrap;overflow:hidden;text-overflow:ellipsis">Pilih Variant</div>
                <div id="mvSub" style="font-size:10px;opacity:.4;margin-top:3px;letter-spacing:1px;text-transform:uppercase"></div>
            </div>
            <div style="width:1px;height:28px;background:rgba(255,255,255,.1)"></div>
            <button onclick="mvClose()"
                    style="width:28px;height:28px;border-radius:50%;border:1px solid rgba(255,255,255,.12);
                           background:transparent;color:rgba(255,255,255,.55);font-size:15px;
                           cursor:pointer;display:flex;align-items:center;justify-content:center;
                           transition:background .2s,color .2s"
                    onmouseover="this.style.background='rgba(255,255,255,.08)';this.style.color='#fff'"
                    onmouseout="this.style.background='transparent';this.style.color='rgba(255,255,255,.55)'">✕</button>
        </div>

        <!-- Body -->
        <div style="padding:18px 20px">
            <img id="mvImg" alt="Variant"
                 style="display:none;width:100%;max-height:150px;object-fit:cover;
                        border-radius:var(--r-sm);border:1px solid var(--smoke);margin-bottom:14px">
            <div id="mvOpts"></div>

            <!-- Info harga & stok -->
            <div id="mvInfo"
                 style="display:none;background:var(--c-50);border:1px solid var(--smoke);
                        border-radius:var(--r-sm);padding:12px 16px;margin-bottom:12px">
                <div style="display:flex;justify-content:space-between;align-items:flex-end">
                    <div>
                        <div style="font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:4px">Harga</div>
                        <div id="mvHargaAsli" style="display:none;font-size:11px;color:var(--muted);text-decoration:line-through;margin-bottom:2px"></div>
                        <div id="mvHarga" style="font-family:var(--ff-display);font-weight:600;font-size:1.5rem;color:var(--ink-dk)">—</div>
                    </div>
                    <div style="text-align:right">
                        <div style="font-size:9px;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:4px">Stok</div>
                        <div id="mvStok" style="font-weight:600;font-size:14px;color:#2E7D32">—</div>
                    </div>
                </div>
                <div id="mvPromo"
                     style="display:none;margin-top:8px;background:var(--gold-pale);
                            border:1px solid rgba(184,150,62,.25);border-radius:3px;
                            padding:3px 10px;font-size:11px;color:var(--gold-dk);font-weight:600"></div>
            </div>

            <div id="mvAlert"
                 style="display:none;background:#FEF2F2;border:1px solid #FECACA;
                        border-radius:var(--r-sm);padding:10px 14px;font-size:12px;
                        color:#C62828;margin-bottom:12px">
                <i class="bi bi-exclamation-circle me-1"></i>stok habis.
            </div>

            <div id="mvQtyWrap" style="display:none;margin-bottom:4px">
                <div style="display:flex;align-items:center;gap:12px">
                    <span style="font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--ink)">Jumlah</span>
                    <div style="display:inline-flex;align-items:center;gap:8px;
                                border:1px solid var(--smoke);border-radius:var(--r-xs);
                                padding:4px 10px;background:var(--white)">
                        <button type="button" onclick="mvQty(-1)"
                                style="width:24px;height:24px;border:none;border-radius:3px;
                                       background:var(--c-100);color:var(--ink);font-size:15px;
                                       font-weight:400;cursor:pointer;transition:background .2s"
                                onmouseover="this.style.background='var(--smoke)'"
                                onmouseout="this.style.background='var(--c-100)'">−</button>
                        <span id="mvQtyNum" style="min-width:26px;text-align:center;font-weight:600;font-size:14px;color:var(--ink-dk)">1</span>
                        <button type="button" onclick="mvQty(1)"
                                style="width:24px;height:24px;border:none;border-radius:3px;
                                       background:var(--c-100);color:var(--ink);font-size:15px;
                                       font-weight:400;cursor:pointer;transition:background .2s"
                                onmouseover="this.style.background='var(--smoke)'"
                                onmouseout="this.style.background='var(--c-100)'">+</button>
                    </div>
                    <span id="mvStokHint" style="font-size:11px;color:var(--muted)"></span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div style="display:flex;gap:8px;padding:12px 20px 20px;
                    position:sticky;bottom:0;background:var(--white);
                    border-top:1px solid var(--smoke)">
            <button type="button" id="mvBtnCart" onclick="mvSubmit('cart')"
                    style="display:none;flex:1;padding:11px;border:1px solid var(--smoke);
                           border-radius:var(--r-xs);font-weight:600;font-size:13px;
                           cursor:pointer;background:var(--white);color:var(--ink);
                           letter-spacing:.3px;transition:background .2s,border-color .2s">
                <i class="bi bi-bag me-1"></i>Tambah Keranjang
            </button>
            <button type="button" id="mvBtnBeli" onclick="mvSubmit('beli')"
                    style="display:none;flex:1;padding:11px;border:none;
                           border-radius:var(--r-xs);font-weight:600;font-size:13px;
                           cursor:pointer;background:var(--ink-dk);color:var(--white);
                           letter-spacing:.3px;transition:background .2s,transform .18s">
                <i class="bi bi-lightning me-1"></i>Beli Sekarang
            </button>
        </div>
    </div>
</div>

<style>
@keyframes mvIn{from{transform:translateY(22px) scale(.97);opacity:0}to{transform:translateY(0) scale(1);opacity:1}}
@keyframes mvSpin{to{transform:rotate(360deg)}}
.mv-chip{
    border:1px solid var(--smoke);background:var(--white);
    border-radius:var(--r-xs);padding:6px 13px;
    font-size:12px;font-weight:500;cursor:pointer;color:var(--ink-lt);
    letter-spacing:.2px;transition:border-color .18s,color .18s,background .18s;
    display:inline-block;margin:0 5px 5px 0;
}
.mv-chip:hover{border-color:var(--gold);color:var(--gold-dk);}
.mv-chip.sel{border-color:var(--ink-dk);background:var(--ink-dk);color:var(--white);}
.mv-spin{width:24px;height:24px;border:2px solid var(--smoke);border-top-color:var(--gold);border-radius:50%;animation:mvSpin .8s linear infinite;margin:0 auto 10px;}
#mvBtnCart,#mvBtnBeli{opacity:.28;pointer-events:none;transition:opacity .2s,transform .18s,background .2s!important;}
#mvBtnCart.mv-active,#mvBtnBeli.mv-active{opacity:1!important;pointer-events:auto!important;}
#mvBtnCart.mv-active:hover{background:var(--c-50)!important;border-color:var(--c-200)!important;}
#mvBtnBeli.mv-active:hover{background:var(--c-800)!important;transform:translateY(-1px);}
</style>

<script>
var CSRF_NAME='<?= csrf_token() ?>';
var CSRF_HASH='<?= csrf_hash() ?>';
var IS_LOGGED=<?= session()->get('customer_logged_in') ? 'true' : 'false' ?>;

var _mvProdId=0,_mvAction='cart',_mvOptions=[],_mvSkus=[],_mvSel={},_mvSkuNow=null,_mvCurQty=1,_mvMaxStok=0;

function bukaModalVariant(productId,action){
    if(!IS_LOGGED){window.location.href='/login';return;}
    _mvProdId=productId;_mvAction=action||'cart';
    _mvSel={};_mvSkuNow=null;_mvCurQty=1;_mvMaxStok=0;
    document.getElementById('mvTitle').textContent='Memuat…';
    document.getElementById('mvSub').textContent='';
    document.getElementById('mvOpts').innerHTML='<div style="text-align:center;padding:28px 20px"><div class="mv-spin"></div><div style="font-size:11px;color:var(--muted);letter-spacing:.5px">Memuat data…</div></div>';
    ['mvImg','mvInfo','mvAlert','mvQtyWrap'].forEach(function(id){document.getElementById(id).style.display='none';});
    document.getElementById('mvQtyNum').textContent='1';
    mvSetBtnState(false);
    document.getElementById('mvBtnCart').style.display=(action==='cart')?'block':'none';
    document.getElementById('mvBtnBeli').style.display=(action==='beli')?'block':'none';
    document.getElementById('mvOverlay').style.display='flex';
    document.body.style.overflow='hidden';
    fetch('/api/sku-list?product_id='+productId)
        .then(function(r){if(!r.ok)throw new Error('HTTP '+r.status);return r.json();})
        .then(function(data){mvRender(data);})
        .catch(function(){
            document.getElementById('mvOpts').innerHTML='<div style="color:#C62828;padding:22px;text-align:center;font-size:13px">Gagal memuat.<br><a href="/shop/detail/'+productId+'" style="color:var(--gold-dk);font-weight:600">Lihat detail →</a></div>';
        });
}
function mvSetBtnState(active){
    var ids=_mvAction==='cart'?['mvBtnCart']:['mvBtnBeli'];
    ids.forEach(function(id){document.getElementById(id).classList.toggle('mv-active',active);});
}
function mvClose(){document.getElementById('mvOverlay').style.display='none';document.body.style.overflow='';_mvSel={};_mvSkuNow=null;}
document.addEventListener('keydown',function(e){if(e.key==='Escape')mvClose();});

function mvRender(data){
    _mvOptions=data.variantOptions||[];_mvSkus=data.skus||[];
    document.getElementById('mvTitle').textContent=data.nama_produk||'Pilih Variant';
    document.getElementById('mvSub').textContent=data.satuan?'per '+data.satuan:'';
    if(!_mvOptions.length){
        if(_mvSkus.length>0){var s=_mvSkus[0];_mvSkuNow=s;_mvMaxStok=s.stok;document.getElementById('mvOpts').innerHTML='';mvShowSkuInfo(s);mvSetBtnState(s.stok>0);}
        else{document.getElementById('mvOpts').innerHTML='<div style="color:var(--muted);padding:20px;text-align:center;font-size:13px">SKU tidak ditemukan.<br><a href="/shop/detail/'+_mvProdId+'" style="color:var(--gold-dk);font-weight:600">Lihat detail →</a></div>';}
        return;
    }
    mvRenderOpts();
}
function mvShowSkuInfo(s){
    document.getElementById('mvInfo').style.display='';document.getElementById('mvQtyWrap').style.display='';
    var hEl=document.getElementById('mvHarga'),haEl=document.getElementById('mvHargaAsli');
    hEl.textContent='Rp '+mvNumFmt(s.harga);
    if(s.harga_asli&&Number(s.harga_asli)>Number(s.harga)){haEl.textContent='Rp '+mvNumFmt(s.harga_asli);haEl.style.display='';hEl.style.color='#C62828';}
    else{haEl.style.display='none';hEl.style.color='var(--ink-dk)';}
    var stEl=document.getElementById('mvStok');
    stEl.textContent=s.stok+' unit';stEl.style.color=s.stok<10?'var(--gold-dk)':'#2E7D32';
    document.getElementById('mvStokHint').textContent='maks '+s.stok;
    var promoEl=document.getElementById('mvPromo');
    if(s.persen_diskon>0){promoEl.textContent='Diskon '+s.persen_diskon+'% aktif';promoEl.style.display='';}
    else{promoEl.style.display='none';}
    var imgEl=document.getElementById('mvImg');
    if(s.gambar){imgEl.src=s.gambar;imgEl.style.display='';}else{imgEl.style.display='none';}
}
function mvRenderOpts(){
    var html='';
    for(var oi=0;oi<_mvOptions.length;oi++){
        var opt=_mvOptions[oi],selVal=_mvSel[opt.option_name]||'';
        html+='<div style="margin-bottom:14px">';
        html+='<div style="font-size:9px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:8px">';
        html+=mvEsc(opt.option_name)+': ';
        html+=selVal?'<span style="color:var(--gold-dk)">'+mvEsc(selVal)+'</span>':'<span style="color:var(--stone)">Belum dipilih</span>';
        html+='</div><div>';
        var vals=opt.values||[];
        for(var vi=0;vi<vals.length;vi++){
            var v=vals[vi].value||vals[vi];
            html+='<button type="button" class="mv-chip'+(selVal===v?' sel':'')+'" data-opt="'+mvEsc(opt.option_name)+'" data-val="'+mvEsc(v)+'" onclick="mvPick(this)">'+mvEsc(v)+'</button>';
        }
        html+='</div></div>';
    }
    document.getElementById('mvOpts').innerHTML=html;
}
function mvPick(btn){
    _mvSel[btn.getAttribute('data-opt')]=btn.getAttribute('data-val');
    _mvCurQty=1;document.getElementById('mvQtyNum').textContent='1';
    mvRenderOpts();
    var allPicked=true;
    for(var i=0;i<_mvOptions.length;i++){if(!_mvSel[_mvOptions[i].option_name]){allPicked=false;break;}}
    if(!allPicked){['mvInfo','mvAlert','mvQtyWrap','mvImg'].forEach(function(id){document.getElementById(id).style.display='none';});mvSetBtnState(false);return;}
    var found=null;
    for(var si=0;si<_mvSkus.length;si++){var s=_mvSkus[si],match=true;for(var j=0;j<_mvOptions.length;j++){if(s.variant_combination[_mvOptions[j].option_name]!==_mvSel[_mvOptions[j].option_name]){match=false;break;}}if(match){found=s;break;}}
    if(!found||found.stok<=0){
        document.getElementById('mvAlert').style.display='';
        ['mvInfo','mvQtyWrap','mvImg'].forEach(function(id){document.getElementById(id).style.display='none';});
        mvSetBtnState(false);_mvSkuNow=null;_mvMaxStok=0;
    }else{
        document.getElementById('mvAlert').style.display='none';
        _mvSkuNow=found;_mvMaxStok=found.stok;mvShowSkuInfo(found);mvSetBtnState(true);
    }
}
function mvQty(d){
    var n=_mvCurQty+d;if(n<1)return;
    if(_mvMaxStok>0&&n>_mvMaxStok){showToast('—','Stok Terbatas','Maksimal '+_mvMaxStok+' unit');return;}
    _mvCurQty=n;document.getElementById('mvQtyNum').textContent=n;
}
function mvSubmit(action){
    if(!_mvSkuNow){showToast('—','Pilih Variant','Pilih semua opsi variant terlebih dahulu');return;}
    if(_mvMaxStok<=0){showToast('—','Stok Habis','Stok produk ini habis');return;}
    var skuId=_mvSkuNow.id,qty=_mvCurQty,pid=_mvProdId;mvClose();
    if(action==='beli'){window.location.href='/shop/beli-langsung/'+pid+'?sku_id='+skuId+'&qty='+qty;return;}
    var f=document.createElement('form');f.method='POST';f.action='/shop/add/'+pid;f.style.display='none';
    [[CSRF_NAME,CSRF_HASH],['sku_id',skuId],['quantity',qty]].forEach(function(p){var i=document.createElement('input');i.type='hidden';i.name=p[0];i.value=p[1];f.appendChild(i);});
    document.body.appendChild(f);f.submit();
}

function doFilterKategori(el,slug){
    document.querySelectorAll('.kategori-pill').forEach(function(p){p.classList.remove('active');});
    if(el)el.classList.add('active');
    var wrapper=document.getElementById('productsWrapper');if(!wrapper)return;
    wrapper.style.opacity='.3';wrapper.style.pointerEvents='none';wrapper.style.transition='opacity .2s';
    fetch((slug&&slug!=='')?'/shop/filter-ajax?kategori='+encodeURIComponent(slug):'/shop/filter-ajax',{headers:{'X-Requested-With':'XMLHttpRequest'}})
    .then(function(r){if(!r.ok)throw new Error('HTTP '+r.status);return r.json();})
    .then(function(data){
        wrapper.innerHTML=data.html||'';
        wrapper.querySelectorAll('.reveal').forEach(function(e){e.classList.remove('reveal');e.classList.add('visible');});
        wrapper.style.opacity='1';wrapper.style.pointerEvents='';
        if(typeof window.initProductCarousels==='function')setTimeout(window.initProductCarousels,80);
    }).catch(function(){wrapper.innerHTML='<div class="text-center py-5" style="color:#C62828;font-size:13px"><i class="bi bi-exclamation-triangle d-block" style="font-size:2rem;margin-bottom:8px"></i>Gagal memuat produk.</div>';wrapper.style.opacity='1';wrapper.style.pointerEvents='';});
}

function addToCart(pid,isVariant,stok){if(stok<=0){showToast('—','Stok Habis','Produk ini sudah habis');return;}bukaModalVariant(pid,'cart');}
function checkoutNow(pid,isVariant,stok){if(stok<=0){showToast('—','Stok Habis','Produk ini sudah habis');return;}bukaModalVariant(pid,'beli');}
function updateQuantity(btn,delta,pid,stok){var el=document.getElementById('qty-'+pid);if(!el)return;el.textContent=Math.max(1,Math.min(stok,parseInt(el.textContent)+delta));}
function kzorToast(icon,title,msg){if(typeof showToast==='function')showToast(icon,title,msg);}

(function(){
    function initCarousels(){
        document.querySelectorAll('.product-img-wrap[data-count]').forEach(function(wrap){
            var count=parseInt(wrap.dataset.count);if(count<=1)return;
            var images;try{images=JSON.parse(wrap.dataset.images||'[]');}catch(e){return;}
            if(!images.length)return;
            var img=wrap.querySelector('.product-carousel-img'),dots=wrap.querySelectorAll('.cdot'),idx=0;
            if(wrap._ct){clearInterval(wrap._ct);wrap._ct=null;}
            wrap._ct=setInterval(function(){
                idx=(idx+1)%count;
                if(img){img.style.opacity='0';setTimeout(function(){img.src=images[idx];img.style.opacity='1';},280);}
                dots.forEach(function(d,di){d.style.background=di===idx?'rgba(255,255,255,.9)':'rgba(255,255,255,.35)';});
            },6000);
        });
    }
    function destroyCarousels(){document.querySelectorAll('.product-img-wrap[data-count]').forEach(function(w){if(w._ct){clearInterval(w._ct);w._ct=null;}});}
    document.addEventListener('DOMContentLoaded',function(){
        initCarousels();
        var wrapper=document.getElementById('productsWrapper');if(!wrapper)return;
        new MutationObserver(function(){destroyCarousels();requestAnimationFrame(initCarousels);}).observe(wrapper,{childList:true,subtree:true});
    });
    window.initProductCarousels=initCarousels;
    window.destroyProductCarousels=destroyCarousels;
})();

function mvEsc(s){return String(s||'').replace(/[&<>"']/g,function(m){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m];});}
function mvNumFmt(n){return parseInt(n).toLocaleString('id-ID');}
</script>

<?php $this->endSection() ?>
