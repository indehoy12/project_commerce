<?php $this->extend('layouts/shop') ?>
<?php $this->section('content') ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,300;1,9..144,600&display=swap" rel="stylesheet">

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
.wl-wrap    { max-width: 1200px; margin: 0 auto; padding: 32px 20px 72px; }

/* ═══ PAGE HEADER ═══ */
.page-hd    { display: flex; justify-content: space-between; align-items: flex-end;
              flex-wrap: wrap; gap: 14px; margin-bottom: 28px; }
.page-hd-left {}
.page-hd-ttl { font-family: var(--ff-disp); font-size: 2rem; font-weight: 600; font-style: italic;
               color: var(--ink); display: flex; align-items: center; gap: 10px; line-height: 1.1; }
.page-hd-ttl i { color: var(--gold); font-size: 1.6rem; }
.page-hd-sub { font-size: 12px; color: var(--muted); margin-top: 5px; }

/* ═══ BTN — UNIFIED (identik checkout & payment) ═══ */
.btn        { display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px;
              border: none; border-radius: var(--r-sm); font-size: 12px; font-weight: 700;
              cursor: pointer; transition: all var(--t) var(--ease); font-family: var(--ff-body);
              text-decoration: none; letter-spacing: .3px; }
.btn-ink    { background: var(--ink); color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,.15); }
.btn-ink:hover { background: var(--ink-2); transform: translateY(-1px); color: #fff; }
.btn-ghost  { background: var(--white); color: var(--ink-3); border: 1.5px solid var(--smoke); }
.btn-ghost:hover { border-color: #C0B8AA; background: var(--bg); color: var(--ink); }

/* ═══ PRODUCT CARD ═══ */
.prod-card  { background: var(--white); border: 1px solid var(--smoke); border-radius: var(--r-lg);
              overflow: hidden; transition: all .3s var(--ease); height: 100%;
              display: flex; flex-direction: column; box-shadow: var(--shadow); }
.prod-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); border-color: rgba(184,150,62,.35); }

/* Image wrapper */
.prod-img-wrap { position: relative; overflow: hidden; background: var(--bg); }
.prod-img   { width: 100%; height: 200px; object-fit: cover;
              transition: transform .4s var(--ease); }
.prod-card:hover .prod-img { transform: scale(1.04); }
.prod-img-ph { width: 100%; height: 200px; background: var(--bg);
               display: flex; align-items: center; justify-content: center;
               font-size: 52px; color: var(--smoke); }

/* Wishlist toggle btn */
.wl-btn     { position: absolute; top: 12px; right: 12px; width: 34px; height: 34px;
              background: var(--white); border-radius: 50%; border: 1.5px solid var(--smoke);
              display: flex; align-items: center; justify-content: center;
              font-size: 14px; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,.1);
              transition: all .25s var(--ease); color: var(--red); }
.wl-btn:hover { transform: scale(1.12); background: var(--red); color: #fff; border-color: var(--red); }

/* Badges (diskon/variant) */
.badge-tag  { position: absolute; top: 12px; left: 12px; display: flex; flex-direction: column; gap: 4px; }
.chip       { display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px;
              border-radius: 6px; font-size: 9px; font-weight: 800; letter-spacing: .3px; }
.chip-disc  { background: var(--red); color: #fff; }
.chip-var   { background: var(--ink); color: #fff; }

/* Product body */
.prod-body  { padding: 14px 16px; flex: 1; display: flex; flex-direction: column; gap: 6px; }
.prod-name  { font-size: 13px; font-weight: 700; color: var(--ink); line-height: 1.4;
              display: -webkit-box; -webkit-line-clamp: 2; line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
.prod-price { font-family: var(--ff-disp); font-size: 1.05rem; font-weight: 600; color: var(--gold-dk); }
.prod-price-old { font-size: 10px; color: var(--muted); text-decoration: line-through;
                  font-family: var(--ff-body); font-weight: 500; margin-bottom: 1px; }
.prod-stock { font-size: 10px; display: inline-flex; align-items: center; gap: 4px; margin-top: 2px; }
.prod-stock.ok   { color: var(--green); }
.prod-stock.out  { color: var(--red); }

/* Card footer btn */
.prod-foot  { border-top: 1px solid var(--smoke); }
.btn-detail { display: block; padding: 11px 16px; text-align: center;
              font-size: 11px; font-weight: 700; color: var(--ink-3);
              text-decoration: none; background: var(--white);
              transition: all .2s var(--ease); letter-spacing: .3px; }
.btn-detail:hover { background: var(--bg); color: var(--gold); }

/* ═══ EMPTY STATE ═══ */
.empty-state { text-align: center; padding: 64px 24px;
               background: var(--white); border: 1px solid var(--smoke);
               border-radius: var(--r-xl); box-shadow: var(--shadow); }
.empty-ico  { font-size: 64px; margin-bottom: 16px; display: block;
              animation: float 3s ease-in-out infinite; }
@keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
.empty-ttl  { font-family: var(--ff-disp); font-size: 1.5rem; font-weight: 600;
              font-style: italic; color: var(--ink); margin-bottom: 8px; }
.empty-sub  { font-size: 13px; color: var(--muted); margin-bottom: 24px; }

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
              pointer-events: none; min-width: 200px; max-width: 300px; }
.toast-el.show { opacity: 1; transform: translateY(0); }
.toast-el.ok   { border-left-color: var(--green); }
.toast-el.warn { border-left-color: var(--red); }

/* RESPONSIVE */
@media (max-width: 768px) {
    .prod-img, .prod-img-ph { height: 160px; }
}
@media (max-width: 576px) {
    .page-hd-ttl { font-size: 1.5rem; }
    .prod-img, .prod-img-ph { height: 140px; }
    .prod-body { padding: 10px 12px; }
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

<div class="container px-3">
<div class="wl-wrap">

    <!-- PAGE HEADER -->
    <div class="page-hd">
        <div class="page-hd-left">
            <div class="page-hd-ttl">
                <i class="bi bi-heart-fill"></i>
                Wishlist Saya
            </div>
            <div class="page-hd-sub"><?= count($wishlists) ?> produk tersimpan</div>
        </div>
        <a href="javascript:history.back()" class="btn btn-ghost">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if (empty($wishlists)): ?>
    <!-- EMPTY STATE -->
    <div class="empty-state">
        <span class="empty-ico">🤍</span>
        <div class="empty-ttl">Wishlist masih kosong</div>
        <p class="empty-sub">Yuk tambahkan produk favoritmu ke wishlist!</p>
        <a href="/shop" class="btn btn-ink">
            <i class="bi bi-shop"></i> Belanja Sekarang
        </a>
    </div>

    <?php else: ?>
    <!-- PRODUCT GRID -->
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
        <?php foreach ($wishlists as $item):
            $gambarList = !empty($item['gambar'])
                ? \App\Models\ProductModel::decodeGambar($item['gambar'])
                : [];
            $firstImg   = $gambarList[0] ?? null;
            $isVariant  = (int)($item['has_variant'] ?? 0);
            $minP       = (float)($item['min_price'] ?? 0);
            $maxP       = (float)($item['max_price'] ?? 0);
            $hasDiskon  = !empty($item['discount_active']) && isset($item['harga_asli']) && $item['harga_asli'] > $item['harga'];
            $stok       = (int)($item['stok'] ?? 0);
            ?>
        <div class="col" id="wishlist-item-<?= $item['product_id'] ?>">
            <div class="prod-card">

                <!-- Image -->
                <div class="prod-img-wrap">
                    <?php if ($firstImg): ?>
                        <img src="<?= base_url('uploads/products/'.$firstImg) ?>"
                             class="prod-img" alt="<?= esc($item['nama_produk']) ?>">
                    <?php else: ?>
                        <div class="prod-img-ph">🪑</div>
                    <?php endif; ?>

                    <!-- Chips -->
                    <div class="badge-tag">
                        <?php if ($hasDiskon): ?><span class="chip chip-disc"><i class="bi bi-tag-fill"></i> PROMO</span><?php endif; ?>
                        <?php if ($isVariant): ?><span class="chip chip-var"><i class="bi bi-diagram-3"></i> Variant</span><?php endif; ?>
                    </div>

                    <!-- Wishlist toggle -->
                    <button class="wl-btn"
                            data-product-id="<?= $item['product_id'] ?>"
                            onclick="toggleWishlist(this, <?= $item['product_id'] ?>)">
                        <i class="bi bi-heart-fill"></i>
                    </button>
                </div>

                <!-- Body -->
                <div class="prod-body">
                    <div class="prod-name"><?= esc($item['nama_produk']) ?></div>

                    <?php if ($hasDiskon): ?>
                    <div class="prod-price-old">Rp <?= number_format($item['harga_asli'], 0, ',', '.') ?></div>
                    <?php endif; ?>

                    <div class="prod-price">
                        <?php if ($isVariant && $maxP > $minP): ?>
                            Rp <?= number_format($minP, 0, ',', '.') ?> – <?= number_format($maxP, 0, ',', '.') ?>
                        <?php else: ?>
                            Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                        <?php endif; ?>
                        <?php if (!empty($item['satuan'])): ?>
                            <small style="font-size:9px;font-weight:500;color:var(--muted);font-family:var(--ff-body)">/ <?= esc($item['satuan']) ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="prod-stock <?= $stok > 0 ? 'ok' : 'out' ?>">
                        <?php if ($stok > 0): ?>
                            <i class="bi bi-check-circle-fill"></i> Stok tersedia
                        <?php else: ?>
                            <i class="bi bi-x-circle-fill"></i> Stok habis
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Footer -->
                <div class="prod-foot">
                    <a href="/shop/detail/<?= $item['product_id'] ?>" class="btn-detail">
                        <i class="bi bi-eye"></i> Lihat Detail
                    </a>
                </div>

            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

</div>
</div>

<script>
let csrfToken = '<?= csrf_token() ?>';
let csrfHash  = '<?= csrf_hash() ?>';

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

/* ═══ UPDATE CSRF ═══ */
async function updateCsrf(){
    try{
        const r=await fetch('/shop/csrf-token');
        const d=await r.json();
        if(d.hash)csrfHash=d.hash;
    }catch(e){}
    return csrfHash;
}

/* ═══ TOGGLE WISHLIST ═══ */
async function toggleWishlist(btn, productId){
    btn.disabled=true;
    await updateCsrf();
    try{
        const r=await fetch('/wishlist/toggle',{
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:`product_id=${productId}&${csrfToken}=${csrfHash}`
        });
        const data=await r.json();
        if(data.csrf_token){csrfToken=data.csrf_token;csrfHash=data.csrf_hash;}

        if(data.success&&!data.wishlisted){
            const card=document.getElementById(`wishlist-item-${productId}`);
            if(card){
                card.style.transition='all .35s ease';
                card.style.opacity='0';
                card.style.transform='scale(0.8)';
                setTimeout(function(){card.remove();},350);
            }
            showToast('💔','Dihapus dari Wishlist','Produk berhasil dihapus','warn');
        }else if(data.success){
            showToast('❤️','Ditambahkan ke Wishlist','Produk berhasil disimpan','ok');
        }else{
            showModal({
                ico:'⚠️',title:'Gagal',
                msg:data.message||'Terjadi kesalahan, coba lagi.',
                strip:'#F59E0B',
                btns:[{lbl:'OK',cls:'btn-ink',action:null}]
            });
        }
    }catch(e){
        showModal({
            ico:'❌',title:'Koneksi Gagal',
            msg:'Tidak dapat terhubung ke server. Periksa koneksi internet kamu.',
            strip:'#B91C1C',
            btns:[{lbl:'Coba Lagi',cls:'btn-ink',action:function(){toggleWishlist(btn,productId);}},{lbl:'Tutup',cls:'btn-ghost',action:null}]
        });
    }finally{
        btn.disabled=false;
    }
}
</script>

<?php $this->endSection() ?>
