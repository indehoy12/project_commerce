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
.suc-wrap { max-width: 620px; margin: 0 auto; padding: 32px 20px 72px; }

/* ═══════════════════════════════════════════
   STEP BAR — UNIFIED (identik checkout & payment)
═══════════════════════════════════════════ */
.step-bar   { display: flex; align-items: center; justify-content: center; margin-bottom: 36px; }
.step-item  { display: flex; flex-direction: column; align-items: center; gap: 6px; position: relative; }
.step-dot   { width: 34px; height: 34px; border-radius: 50%; border: 2px solid var(--smoke);
              background: var(--white); display: flex; align-items: center; justify-content: center;
              font-size: 12px; font-weight: 700; color: var(--muted);
              transition: all .3s var(--ease); z-index: 1; }
.step-item.done   .step-dot { background: var(--gold);  border-color: var(--gold);  color: #fff; box-shadow: 0 0 0 4px rgba(184,150,62,.15); }
.step-item.active .step-dot { background: var(--ink);   border-color: var(--ink);   color: #fff; box-shadow: 0 0 0 4px rgba(24,20,15,.1); }
.step-lbl   { font-size: 10px; font-weight: 700; color: var(--muted); letter-spacing: .5px; text-transform: uppercase; white-space: nowrap; }
.step-item.done   .step-lbl { color: var(--gold-dk); }
.step-item.active .step-lbl { color: var(--ink); }
.step-connector { flex: 1; height: 2px; background: var(--smoke); max-width: 80px; min-width: 32px;
                  margin: 0 4px; margin-bottom: 26px; border-radius: 2px; transition: background .4s; }
.step-connector.done { background: var(--gold); }

/* ═══ MAIN CARD ═══ */
.suc-card   { background: var(--white); border: 1px solid var(--smoke); border-radius: var(--r-xl);
              padding: 32px 28px; box-shadow: var(--shadow-lg);
              animation: cardIn .5s cubic-bezier(.34,1.2,.64,1); }
@keyframes cardIn { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:none} }

/* ═══ HERO ═══ */
.hero-box   { text-align: center; margin-bottom: 28px; }
.hero-anim  { font-size: 56px; margin-bottom: 14px; display: block;
              animation: popIn .6s cubic-bezier(.34,1.56,.64,1) .15s both; }
@keyframes popIn { from{opacity:0;transform:scale(.5)} to{opacity:1;transform:scale(1)} }
.hero-title { font-family: var(--ff-disp); font-size: 2.1rem; font-weight: 600;
              color: var(--ink); font-style: italic; line-height: 1.1; margin-bottom: 8px; }
.hero-sub   { font-size: 13px; color: var(--ink-3); line-height: 1.7; }
.hero-sub strong { color: var(--ink); }
.kode-order { display: inline-flex; align-items: center; gap: 7px; background: var(--gold-pale);
              border: 1.5px solid rgba(184,150,62,.3); border-radius: 30px;
              padding: 7px 20px; font-size: 12px; font-weight: 700; font-family: monospace;
              color: var(--gold-dk); margin-top: 12px; letter-spacing: .8px; }

/* ═══ DIVIDER ═══ */
.divider    { height: 1px; background: var(--smoke); margin: 22px 0; }

/* ═══ SECTION TITLE ═══ */
.sec-ttl    { font-size: 10px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase;
              color: var(--ink); margin-bottom: 14px; display: flex; align-items: center; gap: 8px; }
.sec-ttl i  { color: var(--gold); font-size: 14px; }

/* ═══ INFO ROWS ═══ */
.info-grid  { display: flex; flex-direction: column; gap: 0; }
.info-row   { display: flex; align-items: flex-start; gap: 12px;
              padding: 11px 0; border-bottom: 1px solid var(--smoke); }
.info-row:last-child { border-bottom: none; }
.info-icon  { width: 32px; height: 32px; background: var(--bg); border: 1.5px solid var(--smoke);
              border-radius: var(--r-sm); display: flex; align-items: center; justify-content: center;
              color: var(--gold); font-size: 13px; flex-shrink: 0; }
.info-label { font-size: 10px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;
              color: var(--muted); margin-bottom: 3px; }
.info-value { font-size: 13px; font-weight: 600; color: var(--ink); line-height: 1.5; }

/* ═══ STATUS BADGE ═══ */
.status-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px;
                border-radius: 20px; font-size: 11px; font-weight: 700; }
.badge-amber  { background: var(--amber-bg); color: var(--amber); border: 1px solid #FCD34D; }
.badge-green  { background: var(--green-bg); color: var(--green); border: 1px solid var(--green-bd); }

/* ═══ ORDER ITEMS ═══ */
.order-item { display: flex; align-items: center; gap: 12px; padding: 11px 0;
              border-bottom: 1px solid var(--smoke); }
.order-item:last-child { border-bottom: none; }
.oi-qty     { width: 28px; height: 28px; border-radius: 8px; background: var(--bg);
              border: 1.5px solid var(--smoke); display: flex; align-items: center; justify-content: center;
              font-size: 11px; font-weight: 800; color: var(--ink-2); flex-shrink: 0; }
.oi-name    { flex: 1; font-size: 13px; font-weight: 700; color: var(--ink); line-height: 1.4; }
.oi-meta    { font-size: 11px; color: var(--muted); margin-top: 2px; }
.oi-price   { font-family: var(--ff-disp); font-size: 14px; font-weight: 700; color: var(--ink); flex-shrink: 0; }

/* ═══ TOTAL BOX ═══ */
.total-box  { background: var(--bg); border: 1.5px solid var(--smoke); border-radius: var(--r-md);
              padding: 16px 18px; margin-top: 14px; }
.total-row  { display: flex; justify-content: space-between; font-size: 12px; color: var(--ink-3);
              margin-bottom: 8px; }
.grand-total{ display: flex; justify-content: space-between; align-items: center;
              border-top: 1.5px solid var(--smoke); padding-top: 12px; margin-top: 10px; }
.gt-lbl     { font-size: 11px; font-weight: 700; color: var(--ink); text-transform: uppercase; letter-spacing: .5px; }
.gt-val     { font-family: var(--ff-disp); font-size: 1.35rem; font-weight: 600; color: var(--gold-dk); font-style: italic; }

/* ═══ INSTRUKSI BOX ═══ */
.instruksi-box { background: var(--gold-pale); border: 1.5px solid rgba(184,150,62,.3);
                 border-radius: var(--r-md); padding: 16px 18px; margin: 22px 0; }
.instruksi-ttl { font-size: 11px; font-weight: 800; color: var(--gold-dk); margin-bottom: 10px;
                 display: flex; align-items: center; gap: 7px; letter-spacing: .3px; }
.instruksi-list{ padding-left: 18px; display: flex; flex-direction: column; gap: 7px; }
.instruksi-list li { font-size: 12px; color: var(--ink-2); line-height: 1.6; }

/* ═══ BTN — UNIFIED (identik checkout & payment) ═══ */
.btn        { display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px;
              border: none; border-radius: var(--r-sm); font-size: 12px; font-weight: 700;
              cursor: pointer; transition: all var(--t) var(--ease); font-family: var(--ff-body);
              text-decoration: none; letter-spacing: .3px; }
.btn-ink    { background: var(--ink); color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,.15); }
.btn-ink:hover { background: var(--ink-2); transform: translateY(-1px); color: #fff; }
.btn-ghost  { background: var(--white); color: var(--ink-3); border: 1.5px solid var(--smoke); }
.btn-ghost:hover { border-color: #C0B8AA; background: var(--bg); color: var(--ink); }

/* ═══ CTA GROUP ═══ */
.cta-group  { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; padding-top: 4px; }
.cta-group .btn { padding: 12px 24px; font-size: 13px; }

/* ═══ CONFETTI STRIP ═══ */
.confetti-strip { height: 4px; background: linear-gradient(90deg, var(--gold) 0%, var(--gold-lt) 40%, var(--gold) 100%);
                  border-radius: var(--r-xl) var(--r-xl) 0 0; margin: -32px -28px 28px;
                  background-size: 200% 100%; animation: shimmer 2s ease infinite; }
@keyframes shimmer { 0%{background-position:200% 0} 100%{background-position:-200% 0} }

/* ═══ MODAL — UNIFIED (identik payment) ═══ */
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
    .suc-card { padding: 22px 16px; }
    .confetti-strip { margin: -22px -16px 22px; }
    .hero-title { font-size: 1.65rem; }
    .step-lbl { display: none; }
    .step-connector { max-width: 40px; min-width: 20px; }
    .cta-group .btn { flex: 1; justify-content: center; }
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
<div class="suc-wrap">

    <!-- ═══ STEP BAR UNIFIED ═══ -->
    <div class="step-bar">
        <div class="step-item done">
            <div class="step-dot"><i class="bi bi-check-lg" style="font-size:11px"></i></div>
            <div class="step-lbl">Keranjang</div>
        </div>
        <div class="step-connector done"></div>
        <div class="step-item done">
            <div class="step-dot"><i class="bi bi-check-lg" style="font-size:11px"></i></div>
            <div class="step-lbl">Checkout</div>
        </div>
        <div class="step-connector done"></div>
        <div class="step-item done">
            <div class="step-dot"><i class="bi bi-check-lg" style="font-size:11px"></i></div>
            <div class="step-lbl">Bayar</div>
        </div>
        <div class="step-connector done"></div>
        <div class="step-item active">
            <div class="step-dot">4</div>
            <div class="step-lbl">Selesai</div>
        </div>
    </div>

    <!-- MAIN CARD -->
    <div class="suc-card">

        <!-- Gold shimmer strip -->
        <div class="confetti-strip"></div>

        <!-- HERO -->
        <div class="hero-box">
            <span class="hero-anim">🎉</span>
            <div class="hero-title">Pesanan Berhasil!</div>
            <p class="hero-sub">
                Terima kasih <strong><?= esc($order['nama']) ?></strong>,<br>
                pesanan kamu sedang kami proses.
            </p>
            <div class="kode-order">
                <i class="bi bi-receipt"></i> <?= esc($order['kode_order']) ?>
            </div>
        </div>

        <div class="divider"></div>

        <!-- INFO PEMESAN -->
        <div class="sec-ttl"><i class="bi bi-person-circle"></i> Info Pemesan</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-icon"><i class="bi bi-person"></i></div>
                <div><div class="info-label">Nama Lengkap</div><div class="info-value"><?= esc($order['nama']) ?></div></div>
            </div>
            <div class="info-row">
                <div class="info-icon"><i class="bi bi-telephone"></i></div>
                <div><div class="info-label">Nomor HP / WA</div><div class="info-value"><?= esc($order['hp']) ?></div></div>
            </div>
            <div class="info-row">
                <div class="info-icon"><i class="bi bi-geo-alt"></i></div>
                <div><div class="info-label">Alamat Pengiriman</div><div class="info-value"><?= esc($order['alamat']) ?></div></div>
            </div>
            <div class="info-row">
                <div class="info-icon"><i class="bi bi-credit-card"></i></div>
                <div>
                    <div class="info-label">Metode Pembayaran</div>
                    <div class="info-value">
                        <?php
                        $pm = $order['metode_pembayaran'] ?? 'transfer';
echo $pm === 'transfer' ? '🏦 Transfer Bank BCA' : ($pm === 'ewallet' ? '📱 E-Wallet DANA' : ucfirst($pm));
?>
                    </div>
                </div>
            </div>
            <div class="info-row">
                <div class="info-icon"><i class="bi bi-hourglass-split"></i></div>
                <div>
                    <div class="info-label">Status Pesanan</div>
                    <div class="info-value">
                        <span class="status-badge badge-amber">
                            <i class="bi bi-hourglass-split"></i> Menunggu Konfirmasi
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="divider"></div>

        <!-- ITEM PESANAN -->
        <div class="sec-ttl"><i class="bi bi-bag"></i> Item Pesanan</div>
        <?php $total = 0; ?>
        <?php foreach ($items as $item):
            $subtotal = $item['harga'] * $item['qty'];
            $total   += $subtotal;
            ?>
        <div class="order-item">
            <div class="oi-qty"><?= $item['qty'] ?>×</div>
            <div style="flex:1">
                <div class="oi-name"><?= esc($item['nama_produk']) ?></div>
                <div class="oi-meta">Rp <?= number_format($item['harga'], 0, ',', '.') ?>/pcs</div>
            </div>
            <div class="oi-price">Rp <?= number_format($subtotal, 0, ',', '.') ?></div>
        </div>
        <?php endforeach; ?>

        <?php $ongkir = $order['ongkir'] ?? 0; ?>
        <div class="total-box">
            <div class="total-row"><span>Subtotal</span><span>Rp <?= number_format($total, 0, ',', '.') ?></span></div>
            <div class="total-row">
                <span>Ongkos Kirim</span>
                <span><?= $ongkir > 0 ? 'Rp ' . number_format($ongkir, 0, ',', '.') : '<span style="color:var(--green);font-weight:700">Gratis</span>' ?></span>
            </div>
            <div class="grand-total">
                <span class="gt-lbl">Total Bayar</span>
                <span class="gt-val">Rp <?= number_format($order['total'], 0, ',', '.') ?></span>
            </div>
        </div>

        <!-- INSTRUKSI -->
        <div class="instruksi-box">
            <div class="instruksi-ttl">
                <i class="bi bi-info-circle-fill"></i> Langkah Selanjutnya
            </div>
            <ol class="instruksi-list">
                <li>Simpan kode order <strong><?= esc($order['kode_order']) ?></strong> untuk cek status pesanan</li>
                <li>Tim kami akan memverifikasi dalam <strong>1×24 jam</strong></li>
                <li>Kamu akan dihubungi via <strong>WhatsApp</strong> untuk konfirmasi</li>
                <li>Pesanan diproses segera setelah konfirmasi selesai</li>
            </ol>
        </div>

        <!-- CTA -->
        <div class="cta-group">
            <a href="/shop" class="btn btn-ink">
                <i class="bi bi-shop"></i> Lanjut Belanja
            </a>
            <a href="/shop/riwayat" class="btn btn-ghost">
                <i class="bi bi-clock-history"></i> Cek Riwayat
            </a>
        </div>

    </div><!-- /suc-card -->

</div>
</div>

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
    _toastTmr=setTimeout(function(){el.classList.remove('show');},3500);
}

/* Tampilkan flash message dari session via modal */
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
        ico: isError?'⚠️':'✅',
        title: title,
        msg: message,
        strip: isError?'#B91C1C':'var(--gold)',
        btns:[{lbl:'Mengerti',cls:'btn-ink',action:null}]
    });
})();
</script>

<?php $this->endSection() ?>
