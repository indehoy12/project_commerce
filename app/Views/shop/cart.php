<?php $this->extend('layouts/shop') ?>
<?php $this->section('content') ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,300;1,9..144,600&display=swap" rel="stylesheet">

<style>
/* ═══════════════════════════════════════════
   UNIFIED DESIGN TOKENS — sama di semua halaman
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
.cart-wrap  { max-width: 1080px; margin: 0 auto; padding: 32px 20px 72px; }

/* ═══════════════════════════════════════════
   STEP BAR — UNIFIED (sama persis di semua halaman)
═══════════════════════════════════════════ */
.step-bar   { display: flex; align-items: center; justify-content: center; margin-bottom: 36px; }
.step-item  { display: flex; flex-direction: column; align-items: center; gap: 6px; position: relative; }
.step-dot   { width: 34px; height: 34px; border-radius: 50%; border: 2px solid var(--smoke);
              background: var(--white); display: flex; align-items: center; justify-content: center;
              font-size: 12px; font-weight: 700; color: var(--muted);
              transition: all .3s var(--ease); z-index: 1; position: relative; }
.step-item.done   .step-dot { background: var(--gold);  border-color: var(--gold);  color: #fff; box-shadow: 0 0 0 4px rgba(184,150,62,.15); }
.step-item.active .step-dot { background: var(--ink);   border-color: var(--ink);   color: #fff; box-shadow: 0 0 0 4px rgba(24,20,15,.1); }
.step-lbl   { font-size: 10px; font-weight: 700; color: var(--muted); letter-spacing: .5px; text-transform: uppercase; white-space: nowrap; }
.step-item.done   .step-lbl { color: var(--gold-dk); }
.step-item.active .step-lbl { color: var(--ink); }
/* Garis penghubung — kunci: flex + height di wrapper */
.step-connector { flex: 1; height: 2px; background: var(--smoke); max-width: 80px; min-width: 32px;
                  margin: 0 4px; margin-bottom: 26px; border-radius: 2px; transition: background .4s; }
.step-connector.done { background: var(--gold); }

/* ═══ BREADCRUMB ═══ */
.cart-bc    { display: flex; align-items: center; gap: 6px; flex-wrap: wrap;
              font-size: 12px; color: var(--muted); margin-bottom: 20px; }
.cart-bc a  { color: var(--muted); text-decoration: none; transition: color var(--t); }
.cart-bc a:hover { color: var(--gold-dk); }
.cart-bc i  { font-size: 9px; color: var(--smoke); }

/* ═══ CARD ═══ */
.kzr-card   { background: var(--white); border: 1px solid var(--smoke); border-radius: var(--r-lg);
              overflow: hidden; box-shadow: var(--shadow); }
.kzr-card-hd{ padding: 12px 20px; border-bottom: 1px solid var(--smoke); background: var(--bg);
              font-size: 10px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase;
              color: var(--ink); display: flex; align-items: center; gap: 8px; }
.kzr-card-hd i { color: var(--gold); font-size: 14px; }

/* ═══ CART ITEM ═══ */
.cart-item  { display: flex; align-items: center; gap: 16px; padding: 16px 20px;
              border-bottom: 1px solid var(--smoke); transition: background .18s; }
.cart-item:last-child { border-bottom: none; }
.cart-item:hover { background: var(--bg); }
.ci-img     { width: 68px; height: 68px; border-radius: var(--r-sm); background: var(--bg);
              flex-shrink: 0; overflow: hidden; border: 1px solid var(--smoke); }
.ci-img img { width: 100%; height: 100%; object-fit: cover; }
.ci-placeholder { display: flex; align-items: center; justify-content: center; height: 100%;
                  font-size: 22px; color: var(--smoke); }
.ci-name    { font-weight: 700; font-size: 13px; color: var(--ink); margin-bottom: 3px; }
.ci-variant { display: inline-flex; align-items: center; gap: 4px; font-size: 10px; font-weight: 700;
              letter-spacing: .5px; text-transform: uppercase; color: var(--gold-dk);
              background: var(--gold-pale); border-radius: 4px; padding: 2px 8px; margin-bottom: 4px; }
.ci-price   { font-size: 11px; color: var(--muted); }
.ci-price .orig { text-decoration: line-through; margin-right: 4px; }
.ci-price .disc { color: var(--red); font-weight: 700; }
.ci-disc-tag{ display: inline-block; font-size: 9px; font-weight: 700; letter-spacing: .8px;
              text-transform: uppercase; color: var(--gold-dk); background: var(--gold-pale);
              padding: 1px 6px; border-radius: 3px; margin-left: 4px; }

/* ═══ QTY CONTROL ═══ */
.qty-ctrl   { display: inline-flex; align-items: center; gap: 4px; border: 1.5px solid var(--smoke);
              border-radius: var(--r-sm); padding: 4px; background: var(--white); }
.qty-btn    { width: 26px; height: 26px; border: none; border-radius: 6px; background: var(--bg);
              color: var(--ink); font-size: 14px; font-weight: 700; cursor: pointer; text-decoration: none;
              display: flex; align-items: center; justify-content: center; transition: all var(--t) var(--ease); }
.qty-btn:hover { background: var(--ink); color: #fff; }
.qty-num    { font-size: 13px; font-weight: 800; color: var(--ink); min-width: 24px; text-align: center; }
.ci-subtotal{ font-family: var(--ff-disp); font-weight: 600; font-size: 15px; color: var(--ink); }

/* ═══ BTN — UNIFIED ═══ */
.btn        { display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px;
              border: none; border-radius: var(--r-sm); font-size: 12px; font-weight: 700;
              cursor: pointer; transition: all var(--t) var(--ease); font-family: var(--ff-body);
              text-decoration: none; letter-spacing: .3px; }
.btn-ink    { background: var(--ink); color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,.15); }
.btn-ink:hover   { background: var(--ink-2); transform: translateY(-1px); color: #fff; }
.btn-ghost  { background: var(--white); color: var(--ink-3); border: 1.5px solid var(--smoke); }
.btn-ghost:hover { border-color: #C0B8AA; background: var(--bg); color: var(--ink); }
.btn-red    { background: var(--red-bg); color: var(--red); border: 1.5px solid #FCA5A5; }
.btn-red:hover { background: #fee2e2; color: #991b1b; }
.btn-del    { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; font-weight: 600;
              color: var(--muted); background: transparent; border: 1.5px solid var(--smoke);
              border-radius: 6px; padding: 4px 10px; cursor: pointer; text-decoration: none;
              transition: all .2s; margin-top: 4px; font-family: var(--ff-body); }
.btn-del:hover { border-color: #fca5a5; color: var(--red); background: var(--red-bg); }

/* ═══ CART ACTIONS ═══ */
.cart-actions { display: flex; gap: 8px; margin-top: 14px; flex-wrap: wrap; }

/* ═══ SUMMARY SIDEBAR ═══ */
.sum-card   { background: var(--white); border: 1px solid var(--smoke); border-radius: var(--r-lg);
              overflow: hidden; position: sticky; top: 80px; box-shadow: var(--shadow-lg); }
.sum-head   { padding: 16px 20px; background: var(--ink); }
.sum-head-t { font-family: var(--ff-disp); font-size: 18px; font-weight: 300;
              color: rgba(255,255,255,.9); font-style: italic; }
.sum-head-s { font-size: 10px; color: rgba(255,255,255,.4); letter-spacing: 1px;
              text-transform: uppercase; margin-top: 2px; }
.sum-body   { padding: 18px 20px; }
.sum-row    { display: flex; justify-content: space-between; font-size: 12px;
              color: var(--ink-3); margin-bottom: 10px; }
.sum-row .disc { color: var(--red); font-weight: 700; }
.sum-divider{ height: 1px; background: var(--smoke); margin: 12px 0; }
.sum-grand  { display: flex; justify-content: space-between; align-items: center; }
.sum-grand-lbl { font-size: 11px; font-weight: 800; color: var(--ink); text-transform: uppercase; letter-spacing: .5px; }
.sum-grand-val { font-family: var(--ff-disp); font-size: 1.4rem; font-weight: 600; color: var(--ink); }
.hemat-box  { margin-top: 10px; padding: 9px 13px; background: var(--gold-pale);
              border-radius: var(--r-sm); font-size: 11px; font-weight: 700;
              color: var(--gold-dk); text-align: center; letter-spacing: .3px; }
.btn-checkout { display: block; text-align: center; padding: 14px;
                background: var(--ink); color: #fff; border-radius: var(--r-sm);
                font-size: 13px; font-weight: 700; letter-spacing: .4px; text-decoration: none;
                margin-top: 14px; transition: all .22s; }
.btn-checkout:hover { background: var(--ink-2); transform: translateY(-1px); color: #fff; }
.btn-secure { display: flex; align-items: center; justify-content: center; gap: 5px;
              margin-top: 8px; font-size: 10px; color: var(--muted); letter-spacing: .5px; }

/* ═══ EMPTY STATE ═══ */
.empty-state { text-align: center; padding: 72px 20px; }
.empty-icon  { font-size: 56px; color: var(--smoke); margin-bottom: 16px;
               animation: floatIcon 3s ease-in-out infinite; }
@keyframes floatIcon { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-8px)} }
.empty-title { font-family: var(--ff-disp); font-size: 1.6rem; font-weight: 600;
               color: var(--ink); margin-bottom: 6px; font-style: italic; }
.empty-sub   { font-size: 13px; color: var(--muted); margin-bottom: 22px; }

/* ═══ MODAL ═══ */
.modal-bd   { display: none; position: fixed; inset: 0; background: rgba(18,14,9,.72);
              backdrop-filter: blur(6px); z-index: 9999;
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
.toast-el   { position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%) translateY(16px);
              background: var(--ink); color: #fff; padding: 11px 22px; border-radius: 50px;
              font-size: 12px; font-weight: 700; box-shadow: 0 8px 24px rgba(0,0,0,.25);
              z-index: 9800; opacity: 0; transition: all .35s var(--ease);
              display: flex; align-items: center; gap: 8px; white-space: nowrap;
              pointer-events: none; }
.toast-el.show { opacity: 1; transform: translateX(-50%) translateY(0); }
.toast-el.ok   { background: var(--green); }
.toast-el.warn { background: var(--red); }

/* RESPONSIVE */
@media(max-width:767px) {
    .sum-card { position: static; margin-top: 16px; }
    .cart-item { flex-wrap: wrap; gap: 10px; padding: 14px; }
}
@media(max-width:480px) {
    .ci-img { width: 54px; height: 54px; }
    .step-lbl { display: none; }
    .step-connector { max-width: 40px; min-width: 20px; }
}
</style>

<div class="toast-el" id="toastEl"></div>

<!-- MODAL -->
<div class="modal-bd" id="modalEl" onclick="if(event.target===this)closeModal()">
    <div class="modal-box">
        <div class="modal-strip" id="modalStrip" style="background:var(--gold)"></div>
        <div class="modal-body">
            <span class="modal-ico"  id="modalIco">⚠️</span>
            <div  class="modal-title" id="modalTitle">Perhatian</div>
            <div  class="modal-msg"   id="modalMsg"></div>
            <div  class="modal-btns"  id="modalBtns"></div>
        </div>
    </div>
</div>

<div class="cart-wrap">

    <!-- Breadcrumb -->
    <div class="cart-bc">
        <a href="/shop"><i class="bi bi-house-door"></i> Beranda</a>
        <i class="bi bi-chevron-right"></i>
        <span>Keranjang</span>
    </div>

    <!-- ═══ STEP BAR UNIFIED ═══ -->
    <div class="step-bar">
        <div class="step-item active">
            <div class="step-dot">1</div>
            <div class="step-lbl">Keranjang</div>
        </div>
        <div class="step-connector"></div>
        <div class="step-item">
            <div class="step-dot">2</div>
            <div class="step-lbl">Checkout</div>
        </div>
        <div class="step-connector"></div>
        <div class="step-item">
            <div class="step-dot">3</div>
            <div class="step-lbl">Bayar</div>
        </div>
        <div class="step-connector"></div>
        <div class="step-item">
            <div class="step-dot">4</div>
            <div class="step-lbl">Selesai</div>
        </div>
    </div>

    <?php if (empty($cart)): ?>

    <div class="kzr-card">
        <div class="empty-state">
            <div class="empty-icon"><i class="bi bi-bag" style="font-size:54px;color:var(--smoke)"></i></div>
            <div class="empty-title">Keranjang Masih Kosong</div>
            <p class="empty-sub">Mulai tambahkan produk furniture impianmu.</p>
            <a href="/shop" class="btn btn-ink">
                <i class="bi bi-arrow-left" style="font-size:11px"></i> Jelajahi Produk
            </a>
        </div>
    </div>

    <?php else:
        $total      = 0;
        $totalAsli  = 0;
        foreach ($cart as $item) {
            $harga = (float)($item['harga'] ?? 0);
            $asli  = (float)($item['harga_asli'] ?? $harga);
            $qty   = (int)$item['qty'];
            $total     += $harga * $qty;
            $totalAsli += $asli  * $qty;
        }
        $totalDiskon = max(0, $totalAsli - $total);
        ?>

    <div class="row g-3">
        <!-- ══ DAFTAR PRODUK ══ -->
        <div class="col-md-8">
            <div class="kzr-card">
                <div class="kzr-card-hd">
                    <i class="bi bi-bag"></i>
                    Daftar Belanja
                    <span style="margin-left:auto;font-size:11px;color:var(--muted);font-weight:500;text-transform:none;letter-spacing:0">
                        <?= count($cart) ?> produk
                    </span>
                </div>

                <?php foreach ($cart as $item):
                    $gambarList = !empty($item['gambar'])
                        ? \App\Models\ProductModel::decodeGambar($item['gambar']) : [];
                    $firstImg   = $gambarList[0] ?? null;
                    $harga      = (float)($item['harga'] ?? 0);
                    $hargaAsli  = (float)($item['harga_asli'] ?? $harga);
                    $hasDiskon  = !empty($item['discount_active']) && $hargaAsli > $harga;
                    $combo      = $item['variant_combination'] ?? null;
                    $comboStr   = is_array($combo) ? implode(' / ', array_values($combo)) : '';
                    ?>
                <div class="cart-item">
                    <div class="ci-img">
                        <?php if ($firstImg): ?>
                            <img src="<?= base_url('uploads/products/'.$firstImg) ?>" alt="<?= esc($item['nama_produk']) ?>">
                        <?php else: ?>
                            <div class="ci-placeholder"><i class="bi bi-image" style="font-size:20px"></i></div>
                        <?php endif; ?>
                    </div>
                    <div style="flex:1;min-width:0">
                        <div class="ci-name"><?= esc($item['nama_produk']) ?></div>
                        <?php if ($comboStr): ?>
                            <div class="ci-variant"><i class="bi bi-diagram-3" style="font-size:9px"></i><?= esc($comboStr) ?></div>
                        <?php endif; ?>
                        <div class="ci-price">
                            <?php if ($hasDiskon): ?>
                                <span class="orig">Rp <?= number_format($hargaAsli, 0, ',', '.') ?></span>
                                <span class="disc">Rp <?= number_format($harga, 0, ',', '.') ?></span>
                                <span class="ci-disc-tag">DISKON</span>
                            <?php else: ?>
                                Rp <?= number_format($harga, 0, ',', '.') ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <div class="qty-ctrl">
                            <a href="/shop/cart/decrease/<?= $item['id'] ?>"
                               class="qty-btn"
                               onclick="if(<?= $item['qty'] <= 1 ? 'true' : 'false' ?>){event.preventDefault();confirmHapus('<?= $item['id'] ?>','<?= esc(addslashes($item['nama_produk'])) ?>')}">
                                <i class="bi bi-dash" style="font-size:13px;pointer-events:none"></i>
                            </a>
                            <span class="qty-num"><?= $item['qty'] ?></span>
                            <a href="/shop/cart/increase/<?= $item['id'] ?>" class="qty-btn">
                                <i class="bi bi-plus" style="font-size:13px;pointer-events:none"></i>
                            </a>
                        </div>
                    </div>
                    <div class="text-end" style="min-width:90px;flex-shrink:0">
                        <div class="ci-subtotal">Rp <?= number_format($harga * $item['qty'], 0, ',', '.') ?></div>
                        <a href="#" class="btn-del" onclick="event.preventDefault();confirmHapus('<?= $item['id'] ?>','<?= esc(addslashes($item['nama_produk'])) ?>')">
                            <i class="bi bi-trash3" style="font-size:10px"></i> Hapus
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="cart-actions">
                <a href="/shop" class="btn btn-ghost" style="flex:1">
                    <i class="bi bi-arrow-left" style="font-size:11px"></i> Lanjut Belanja
                </a>
                <a href="#" class="btn btn-red" onclick="event.preventDefault();confirmKosong()">
                    <i class="bi bi-trash3" style="font-size:11px"></i> Kosongkan
                </a>
            </div>
        </div>

        <!-- ══ RINGKASAN ══ -->
        <div class="col-md-4">
            <div class="sum-card">
                <div class="sum-head">
                    <div class="sum-head-t">Ringkasan</div>
                    <div class="sum-head-s"><?= count($cart) ?> produk · K-ZOR Interior</div>
                </div>
                <div class="sum-body">
                    <div class="sum-row">
                        <span>Subtotal (<?= count($cart) ?> produk)</span>
                        <span>Rp <?= number_format($totalAsli, 0, ',', '.') ?></span>
                    </div>
                    <?php if ($totalDiskon > 0): ?>
                    <div class="sum-row">
                        <span>Diskon Promo</span>
                        <span class="disc">− Rp <?= number_format($totalDiskon, 0, ',', '.') ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="sum-row">
                        <span>Ongkir</span>
                        <span style="color:var(--muted)">Dihitung saat checkout</span>
                    </div>
                    <div class="sum-divider"></div>
                    <div class="sum-grand">
                        <span class="sum-grand-lbl">Total Produk</span>
                        <span class="sum-grand-val">Rp <?= number_format($total, 0, ',', '.') ?></span>
                    </div>
                    <?php if ($totalDiskon > 0): ?>
                    <div class="hemat-box">🎉 Hemat Rp <?= number_format($totalDiskon, 0, ',', '.') ?> dari promo</div>
                    <?php endif; ?>
                    <a href="/shop/checkout?from=cart" class="btn-checkout">
                        <i class="bi bi-arrow-right" style="font-size:12px"></i> Lanjut ke Checkout
                    </a>
                    <div class="btn-secure">
                        <i class="bi bi-shield-check"></i> Pembayaran aman & terenkripsi
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php endif; ?>
</div><!-- /cart-wrap -->

<script>
var _toastTmr;
function showToast(msg,type){
    var el=document.getElementById('toastEl');
    el.className='toast-el '+(type||'');
    el.innerHTML=(type==='ok'?'✓ ':type==='warn'?'⚠ ':'ℹ ')+msg;
    el.classList.add('show');
    clearTimeout(_toastTmr);
    _toastTmr=setTimeout(function(){el.classList.remove('show');},3000);
}
function showModal(opts){
    var o=Object.assign({ico:'⚠️',title:'Perhatian',msg:'',strip:'var(--gold)',btns:[{lbl:'OK',cls:'btn-ink',action:null}]},opts);
    document.getElementById('modalIco').textContent=o.ico;
    document.getElementById('modalTitle').textContent=o.title;
    document.getElementById('modalMsg').innerHTML=o.msg;
    document.getElementById('modalStrip').style.background=o.strip;
    var w=document.getElementById('modalBtns'); w.innerHTML='';
    o.btns.forEach(function(b){
        var el=document.createElement(b.href?'a':'button');
        if(b.href) el.href=b.href;
        el.className='btn '+(b.cls||'btn-ink');
        el.textContent=b.lbl;
        el.onclick=function(){
            if(!b.href){closeModal();if(b.action)b.action();}
        };
        w.appendChild(el);
    });
    document.getElementById('modalEl').classList.add('show');
    document.body.style.overflow='hidden';
}
function closeModal(){
    document.getElementById('modalEl').classList.remove('show');
    document.body.style.overflow='';
}
document.addEventListener('keydown',function(e){if(e.key==='Escape')closeModal();});

function confirmHapus(id,nama){
    showModal({
        ico:'🗑️',title:'Hapus Produk?',
        msg:'Yakin ingin menghapus <strong>'+nama+'</strong> dari keranjang?',
        strip:'#B91C1C',
        btns:[
            {lbl:'Batal',cls:'btn-ghost',action:null},
            {lbl:'Ya, Hapus',cls:'btn-ink',href:'/shop/remove/'+id}
        ]
    });
}
function confirmKosong(){
    showModal({
        ico:'🗑️',title:'Kosongkan Keranjang?',
        msg:'Semua produk di keranjang akan dihapus. Tindakan ini tidak bisa dibatalkan.',
        strip:'#B91C1C',
        btns:[
            {lbl:'Batal',cls:'btn-ghost',action:null},
            {lbl:'Ya, Kosongkan',cls:'btn-ink',href:'/shop/clear-cart'}
        ]
    });
}
</script>

<?php $this->endSection() ?>
