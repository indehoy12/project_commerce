<?php $this->extend('layouts/shop') ?>
<?php $this->section('content') ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;1,9..144,300;1,9..144,600&display=swap" rel="stylesheet">

<style>
/* ═══════════════════════════════════════════
   UNIFIED DESIGN TOKENS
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
.pay-wrap   { max-width: 620px; margin: 0 auto; padding: 32px 20px 72px; }

/* ═══════════════════════════════════════════
   STEP BAR — UNIFIED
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

/* ═══ COUNTDOWN ═══ */
.countdown-bar { background: var(--ink); border-radius: var(--r-lg); padding: 14px 18px;
                 display: flex; align-items: center; gap: 14px; margin-bottom: 16px; }
.cd-icon    { font-size: 22px; flex-shrink: 0; }
.cd-body    { flex: 1; }
.cd-lbl     { font-size: 10px; font-weight: 700; color: rgba(255,255,255,.4);
              text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 4px; }
.cd-timer   { font-family: var(--ff-disp); font-size: 1.5rem; font-weight: 600;
              color: var(--gold-lt); letter-spacing: 2px; line-height: 1; }
.cd-timer.urgent { color: #FCA5A5; animation: pulse .9s ease-in-out infinite; }
.cd-sub     { font-size: 10px; color: rgba(255,255,255,.35); margin-top: 3px; }
.cd-ring-wrap { flex-shrink: 0; }
.cd-ring    { width: 44px; height: 44px; transform: rotate(-90deg); }
.cd-ring-bg { fill: none; stroke: rgba(255,255,255,.1); stroke-width: 3; }
.cd-ring-fill { fill: none; stroke: var(--gold-lt); stroke-width: 3;
                stroke-linecap: round; stroke-dasharray: 126; stroke-dashoffset: 0;
                transition: stroke-dashoffset 1s linear, stroke .5s; }
.cd-ring-fill.urgent { stroke: #FCA5A5; }
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }

/* ═══ MAIN CARD ═══ */
.pay-card   { background: var(--white); border: 1px solid var(--smoke); border-radius: var(--r-xl);
              padding: 26px; box-shadow: var(--shadow-lg); }

/* ═══ AMOUNT HERO ═══ */
.amt-hero   { text-align: center; padding-bottom: 20px; border-bottom: 1px solid var(--smoke); margin-bottom: 22px; }
.amt-method-badge { display: inline-flex; align-items: center; gap: 6px; padding: 5px 14px;
                    background: var(--bg); border: 1.5px solid var(--smoke); border-radius: 20px;
                    font-size: 11px; font-weight: 700; color: var(--ink-2); margin-bottom: 14px; letter-spacing: .3px; }
.amt-lbl    { font-size: 10px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: var(--muted); margin-bottom: 6px; }
.amt-val    { font-family: var(--ff-disp); font-size: 2.4rem; font-weight: 600; color: var(--ink); line-height: 1; font-style: italic; }
.amt-order  { font-size: 11px; color: var(--muted); margin-top: 6px; font-family: monospace; letter-spacing: .5px; }

/* ═══ SECTION TITLE ═══ */
.sec-ttl    { font-size: 10px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase;
              color: var(--ink); margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }
.sec-ttl i  { color: var(--gold); font-size: 14px; }

/* ═══ ACCOUNT BOX ═══ */
.acct-box   { background: var(--bg); border: 1.5px solid var(--smoke); border-radius: var(--r-md);
              overflow: hidden; margin-bottom: 14px; }
.acct-row   { display: flex; justify-content: space-between; align-items: center;
              padding: 11px 16px; border-bottom: 1px solid var(--smoke); }
.acct-row:last-child { border-bottom: none; }
.ar-lbl     { font-size: 10px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: var(--muted); margin-bottom: 3px; }
.ar-val     { font-size: 14px; font-weight: 600; color: var(--ink); }
.ar-val.mono{ font-family: monospace; letter-spacing: 1px; font-size: 15px; }
.ar-val.gold{ font-family: var(--ff-disp); font-size: 1.2rem; font-weight: 600; font-style: italic; color: var(--gold-dk); }

/* ═══ BTN — UNIFIED ═══ */
.btn        { display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px;
              border: none; border-radius: var(--r-sm); font-size: 12px; font-weight: 700;
              cursor: pointer; transition: all var(--t) var(--ease); font-family: var(--ff-body);
              text-decoration: none; letter-spacing: .3px; }
.btn-ink    { background: var(--ink); color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,.15); }
.btn-ink:hover { background: var(--ink-2); transform: translateY(-1px); color: #fff; }
.btn-ghost  { background: var(--white); color: var(--ink-3); border: 1.5px solid var(--smoke); }
.btn-ghost:hover { border-color: #C0B8AA; background: var(--bg); color: var(--ink); }

/* ═══ COPY BTN ═══ */
.btn-copy   { display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px;
              background: var(--ink); color: #fff; border: none; border-radius: var(--r-sm);
              font-size: 11px; font-weight: 700; cursor: pointer; font-family: var(--ff-body);
              transition: all var(--t) var(--ease); letter-spacing: .3px; flex-shrink: 0; }
.btn-copy:hover { background: var(--ink-2); transform: translateY(-1px); }
.btn-copy.copied { background: var(--green); }

/* ═══ BERITA BOX ═══ */
.berita-card { background: var(--gold-pale); border: 1.5px solid rgba(184,150,62,.3);
               border-radius: var(--r-md); padding: 14px 16px; margin-bottom: 14px; }
.bc-head    { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; }
.bc-head-ttl{ font-size: 11px; font-weight: 800; color: var(--gold-dk); letter-spacing: .5px; }
.bc-value   { font-family: monospace; font-size: 16px; font-weight: 700; color: var(--ink);
              letter-spacing: 1.5px; background: rgba(255,255,255,.7); border: 1px solid rgba(184,150,62,.3);
              border-radius: var(--r-sm); padding: 10px 14px; display: flex; justify-content: space-between; align-items: center; }
.bc-why     { font-size: 11px; color: var(--gold-dk); margin-top: 8px; line-height: 1.6; }

/* ═══ POIN PERHATIAN ═══ */
.attention-box { background: var(--white); border: 2px solid var(--smoke); border-radius: var(--r-md);
                 padding: 14px 16px; margin-bottom: 16px; }
.attn-ttl   { font-size: 10px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;
              color: var(--ink); margin-bottom: 10px; display: flex; align-items: center; gap: 7px; }
.attn-ttl i { color: var(--gold); }
.attn-item  { display: flex; align-items: flex-start; gap: 10px; padding: 7px 0;
              border-bottom: 1px solid var(--smoke); font-size: 12px; color: var(--ink-2); line-height: 1.6; }
.attn-item:last-child { border-bottom: none; padding-bottom: 0; }
.attn-num   { width: 20px; height: 20px; border-radius: 50%; background: var(--ink); color: #fff;
              font-size: 9px; font-weight: 800; display: flex; align-items: center; justify-content: center;
              flex-shrink: 0; margin-top: 1px; }
.attn-num.warn   { background: #F59E0B; }
.attn-num.danger { background: var(--red); }
.attn-num.ok     { background: var(--green); }

/* ═══ UPLOAD ═══ */
.upload-area { border: 2px dashed var(--smoke); border-radius: var(--r-md);
               padding: 22px; text-align: center; cursor: pointer; position: relative;
               transition: all .25s var(--ease); margin-bottom: 12px; }
.upload-area:hover { border-color: var(--gold); background: var(--gold-pale); }
.upload-area.has-file { border-color: var(--green); background: var(--green-bg); border-style: solid; }
.upload-file-input { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
.upload-ico  { font-size: 28px; color: var(--muted); margin-bottom: 6px; display: block; }
.upload-txt  { font-size: 13px; font-weight: 600; color: var(--ink-2); }
.upload-sub  { font-size: 11px; color: var(--muted); margin-top: 3px; }
.preview-wrap { display: none; text-align: center; margin-bottom: 12px; }
.preview-img { max-width: 100%; max-height: 140px; border-radius: var(--r-md);
               border: 1.5px solid var(--smoke); object-fit: contain; }

/* ═══ BTN SUBMIT ═══ */
.btn-submit { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%;
              padding: 15px; border: none; background: var(--ink); color: #fff; border-radius: var(--r-md);
              font-size: 15px; font-weight: 800; cursor: pointer; font-family: var(--ff-body);
              transition: all var(--t) var(--ease); letter-spacing: .3px;
              box-shadow: 0 4px 20px rgba(0,0,0,.2); }
.btn-submit:hover { background: var(--ink-2); transform: translateY(-2px); box-shadow: 0 8px 28px rgba(0,0,0,.25); }
.btn-submit:disabled { opacity: .4; cursor: not-allowed; transform: none; box-shadow: none; }

.divider    { height: 1px; background: var(--smoke); margin: 20px 0; }

/* ═══ MODAL ═══ */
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
    .pay-card { padding: 18px; }
    .amt-val  { font-size: 1.9rem; }
    .acct-row { flex-wrap: wrap; gap: 8px; }
    .step-lbl { display: none; }
    .step-connector { max-width: 40px; min-width: 20px; }
}
</style>

<?php
$createdAt  = strtotime($order['created_at'] ?? 'now');
$deadlineTs = $createdAt + 86400;
$nowTs      = time();
$sisaDetik  = max(0, $deadlineTs - $nowTs);
$isExpired  = $sisaDetik <= 0;
$isUrgent   = $sisaDetik > 0 && $sisaDetik < 3600;
?>

<div class="toast-el" id="toastEl"></div>

<!-- MODAL -->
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
<div class="pay-wrap">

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
        <div class="step-item active">
            <div class="step-dot">3</div>
            <div class="step-lbl">Bayar</div>
        </div>
        <div class="step-connector"></div>
        <div class="step-item">
            <div class="step-dot">4</div>
            <div class="step-lbl">Selesai</div>
        </div>
    </div>

    <!-- COUNTDOWN -->
    <div class="countdown-bar">
        <div class="cd-icon">⏳</div>
        <div class="cd-body">
            <div class="cd-lbl">Batas Waktu Pembayaran</div>
            <div class="cd-timer <?= $isUrgent ? 'urgent' : '' ?>" id="cdTimer">
                <?php
                $h = floor($sisaDetik / 3600);
$m = floor(($sisaDetik % 3600) / 60);
$s = $sisaDetik % 60;
echo sprintf('%02d:%02d:%02d', $h, $m, $s);
?>
            </div>
            <div class="cd-sub">Selesaikan sebelum <?= date('d M Y, H:i', $deadlineTs) ?> WIB</div>
        </div>
        <div class="cd-ring-wrap">
            <svg class="cd-ring" viewBox="0 0 44 44">
                <circle class="cd-ring-bg" cx="22" cy="22" r="20"/>
                <circle class="cd-ring-fill <?= $isUrgent ? 'urgent' : '' ?>" id="cdRingFill" cx="22" cy="22" r="20"/>
            </svg>
        </div>
    </div>

    <?php if ($isExpired): ?>
    <div style="background:var(--red-bg);border:2px solid #FCA5A5;border-radius:var(--r-md);padding:14px 18px;margin-bottom:16px;display:flex;align-items:center;gap:12px;">
        <span style="font-size:22px;">❌</span>
        <div>
            <div style="font-size:13px;font-weight:800;color:var(--red);margin-bottom:3px;">Batas Waktu Pembayaran Telah Habis</div>
            <div style="font-size:12px;color:#991B1B;line-height:1.5;">Pesanan ini telah kadaluarsa. Silakan hubungi admin untuk memproses pesanan baru.</div>
        </div>
    </div>
    <?php endif; ?>

    <div class="pay-card">

        <!-- AMOUNT HERO -->
        <div class="amt-hero">
            <div class="amt-method-badge">
                <?php if ($order['metode_pembayaran'] === 'transfer'): ?>
                    <i class="bi bi-bank" style="font-size:12px;color:var(--gold)"></i> Transfer Bank BCA
                <?php else: ?>
                    <i class="bi bi-phone" style="font-size:12px;color:var(--gold)"></i> E-Wallet DANA
                <?php endif; ?>
            </div>
            <div class="amt-lbl">Total yang Harus Dibayar</div>
            <div class="amt-val">Rp <?= number_format($order['total'], 0, ',', '.') ?></div>
            <div class="amt-order">Order #<?= esc($order['kode_order']) ?></div>
        </div>

        <!-- DETAIL PEMBAYARAN -->
        <?php if ($order['metode_pembayaran'] === 'transfer'): ?>
        <div class="sec-ttl"><i class="bi bi-bank"></i> Detail Rekening Tujuan</div>
        <div class="acct-box">
            <div class="acct-row">
                <div><div class="ar-lbl">Bank</div><div class="ar-val">BCA — Bank Central Asia</div></div>
            </div>
            <div class="acct-row">
                <div><div class="ar-lbl">Nomor Rekening</div><div class="ar-val mono" id="elRekening">1234567890</div></div>
                <button class="btn-copy" onclick="copyEl('elRekening',this)"><i class="bi bi-copy" style="font-size:10px"></i> Salin</button>
            </div>
            <div class="acct-row">
                <div><div class="ar-lbl">Atas Nama</div><div class="ar-val">K-ZOR Interior Official</div></div>
            </div>
            <div class="acct-row">
                <div><div class="ar-lbl">Jumlah Transfer</div><div class="ar-val gold">Rp <?= number_format($order['total'], 0, ',', '.') ?></div></div>
                <button class="btn-copy" onclick="copyText('<?= $order['total'] ?>',this)"><i class="bi bi-copy" style="font-size:10px"></i> Salin</button>
            </div>
        </div>
        <?php else: ?>
        <div class="sec-ttl"><i class="bi bi-phone"></i> Detail Akun DANA</div>
        <div class="acct-box">
            <div class="acct-row">
                <div><div class="ar-lbl">Nomor DANA</div><div class="ar-val mono" id="elDana">0812-3456-7890</div></div>
                <button class="btn-copy" onclick="copyEl('elDana',this)"><i class="bi bi-copy" style="font-size:10px"></i> Salin</button>
            </div>
            <div class="acct-row">
                <div><div class="ar-lbl">Atas Nama</div><div class="ar-val">K-ZOR Interior Official</div></div>
            </div>
            <div class="acct-row">
                <div><div class="ar-lbl">Jumlah Transfer</div><div class="ar-val gold">Rp <?= number_format($order['total'], 0, ',', '.') ?></div></div>
                <button class="btn-copy" onclick="copyText('<?= $order['total'] ?>',this)"><i class="bi bi-copy" style="font-size:10px"></i> Salin</button>
            </div>
        </div>
        <?php endif; ?>

        <!-- KODE BERITA -->
        <div class="berita-card">
            <div class="bc-head">
                <i class="bi bi-chat-right-text-fill" style="color:var(--gold-dk);font-size:14px"></i>
                <span class="bc-head-ttl">Kode Berita / Keterangan Transfer</span>
            </div>
            <div class="bc-value">
                <span id="elBerita"><?= esc($order['kode_order']) ?></span>
                <button class="btn-copy" onclick="copyEl('elBerita',this)" style="padding:5px 12px;font-size:10px">
                    <i class="bi bi-copy" style="font-size:9px"></i> Salin
                </button>
            </div>
            <div class="bc-why">
                💡 <strong>Kenapa perlu diisi?</strong> Kode ini membantu admin mengidentifikasi pembayaranmu secara otomatis. Tanpa kode ini, konfirmasi bisa tertunda hingga 1×24 jam.
            </div>
        </div>

        <div class="divider"></div>

        <!-- POIN PERHATIAN -->
        <div class="attention-box">
            <div class="attn-ttl"><i class="bi bi-exclamation-circle-fill"></i> Poin Penting Sebelum Transfer</div>
            <div class="attn-item">
                <div class="attn-num ok">1</div>
                <div><strong>Transfer sesuai nominal persis</strong> — transfer Rp <?= number_format($order['total'], 0, ',', '.') ?> tanpa dibulatkan.</div>
            </div>
            <div class="attn-item">
                <div class="attn-num ok">2</div>
                <div><strong>Isi kode berita/keterangan</strong> — wajib isi <code style="background:var(--bg);padding:1px 5px;border-radius:4px;font-size:11px"><?= esc($order['kode_order']) ?></code> di kolom keterangan saat transfer.</div>
            </div>
            <div class="attn-item">
                <div class="attn-num warn">3</div>
                <div><strong>Jangan transfer dari rekening orang lain</strong> — jika berbeda nama, hubungi admin via WhatsApp.</div>
            </div>
            <div class="attn-item">
                <div class="attn-num warn">4</div>
                <div><strong>Batas waktu pembayaran 1×24 jam</strong> — jika lewat batas waktu, pesanan otomatis dibatalkan.</div>
            </div>
            <div class="attn-item">
                <div class="attn-num danger">5</div>
                <div><strong>Upload bukti transfer asli</strong> — bukti yang dimanipulasi menyebabkan pesanan dibatalkan permanen.</div>
            </div>
        </div>

        <div class="divider"></div>

        <!-- UPLOAD BUKTI -->
        <div class="sec-ttl"><i class="bi bi-cloud-arrow-up"></i> Upload Bukti Pembayaran</div>

        <form id="payForm" action="/shop/confirm-payment/<?= esc($order['kode_order']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="preview-wrap" id="previewWrap">
                <img id="previewImg" src="" class="preview-img" alt="Preview bukti">
            </div>

            <div class="upload-area" id="uploadArea">
                <input type="file" name="bukti_bayar" id="buktiInput" accept="image/*"
                       class="upload-file-input" required onchange="handleFile(this)">
                <div id="uploadDefault">
                    <span class="upload-ico">⬆</span>
                    <div class="upload-txt">Klik atau drag foto bukti pembayaran</div>
                    <div class="upload-sub">JPG, PNG, WEBP · Maksimal 2MB</div>
                </div>
                <div id="uploadChosen" style="display:none">
                    <span style="font-size:22px">✅</span>
                    <div style="font-size:13px;font-weight:700;color:var(--green);margin-top:4px" id="uploadChosenName"></div>
                    <div style="font-size:11px;color:var(--muted);margin-top:2px">Klik untuk ganti file</div>
                </div>
            </div>

            <div style="display:flex;align-items:flex-start;gap:8px;padding:9px 12px;background:var(--bg);border:1px solid var(--smoke);border-radius:var(--r-sm);font-size:11px;color:var(--muted);line-height:1.6;margin-bottom:16px;">
                <i class="bi bi-shield-check" style="color:var(--gold);flex-shrink:0;margin-top:1px"></i>
                <span>Upload screenshot/foto struk transfer asli. Admin akan verifikasi dalam <strong>kurang dari 2 jam</strong> di hari kerja.</span>
            </div>

            <button type="button" id="btnSubmit" class="btn-submit" <?= $isExpired ? 'disabled' : '' ?>>
                <i class="bi bi-send-check-fill"></i>
                <?= $isExpired ? 'Pesanan Kadaluarsa' : 'Kirim Bukti & Konfirmasi Pembayaran' ?>
            </button>
        </form>

    </div><!-- /pay-card -->
</div>
</div>

<script>
/* ═══ CONFIG ═══ */
var DEADLINE_TS = <?= (int)$deadlineTs ?>;
var TOTAL_DETIK = 86400;

/* ═══ COUNTDOWN ═══ */
function updateCountdown(){
    var now=Math.floor(Date.now()/1000);
    var sisa=Math.max(0,DEADLINE_TS-now);
    var h=Math.floor(sisa/3600),m=Math.floor((sisa%3600)/60),s=sisa%60;
    var timerEl=document.getElementById('cdTimer');
    var ringEl=document.getElementById('cdRingFill');
    if(!timerEl)return;
    timerEl.textContent=pad(h)+':'+pad(m)+':'+pad(s);
    var pct=sisa/TOTAL_DETIK;
    if(ringEl)ringEl.style.strokeDashoffset=126*(1-pct);
    var isUrgent=sisa>0&&sisa<3600;
    timerEl.classList.toggle('urgent',isUrgent);
    if(ringEl)ringEl.classList.toggle('urgent',isUrgent);
    if(sisa===0){
        clearInterval(_cdInterval);
        timerEl.textContent='00:00:00';
        document.getElementById('btnSubmit').disabled=true;
        document.getElementById('btnSubmit').textContent='Pesanan Kadaluarsa';
        showModal({ico:'❌',title:'Waktu Habis',strip:'#B91C1C',
            msg:'Batas waktu pembayaran telah habis. Pesanan ini otomatis dibatalkan. Silakan buat pesanan baru.',
            btns:[{lbl:'Mengerti',cls:'btn-ink',action:null}]});
    }
}
function pad(n){return String(n).padStart(2,'0');}
var _cdInterval=setInterval(updateCountdown,1000);
updateCountdown();

/* ═══ FILE HANDLER ═══ */
function handleFile(input){
    if(!input.files||!input.files[0])return;
    var f=input.files[0];
    if(f.size>2*1024*1024){
        showModal({ico:'⚠️',title:'File Terlalu Besar',strip:'#F59E0B',
            msg:'Ukuran file maksimal 2MB. Kompres foto terlebih dahulu.',
            btns:[{lbl:'OK',cls:'btn-ink',action:null}]});
        input.value='';return;
    }
    var reader=new FileReader();
    reader.onload=function(e){document.getElementById('previewImg').src=e.target.result;document.getElementById('previewWrap').style.display='';};
    reader.readAsDataURL(f);
    document.getElementById('uploadArea').classList.add('has-file');
    document.getElementById('uploadDefault').style.display='none';
    document.getElementById('uploadChosen').style.display='';
    document.getElementById('uploadChosenName').textContent=f.name;
}

/* ═══ COPY ═══ */
function copyEl(id,btn){var el=document.getElementById(id);if(!el)return;copyText(el.innerText.trim(),btn);}
function copyText(txt,btn){
    navigator.clipboard.writeText(txt).then(function(){
        showToast('✓','Disalin',txt.length>30?txt.substring(0,30)+'…':txt,'ok');
        if(btn){
            var orig=btn.innerHTML;
            btn.innerHTML='<i class="bi bi-check-lg" style="font-size:10px"></i> Tersalin!';
            btn.classList.add('copied');
            setTimeout(function(){btn.innerHTML=orig;btn.classList.remove('copied');},2000);
        }
    }).catch(function(){showToast('⚠','Gagal menyalin','Salin manual','warn');});
}

/* ═══ SUBMIT ═══ */
document.getElementById('btnSubmit').addEventListener('click',function(){
    var fileInput=document.getElementById('buktiInput');
    if(!fileInput.files||!fileInput.files[0]){
        showModal({ico:'📎',title:'Bukti Belum Diupload',strip:'#F59E0B',
            msg:'Upload terlebih dahulu foto/screenshot bukti pembayaranmu sebelum konfirmasi.',
            btns:[{lbl:'Upload Sekarang',cls:'btn-ink',action:null}]});
        return;
    }
    var now=Math.floor(Date.now()/1000);
    if(now>=DEADLINE_TS){
        showModal({ico:'❌',title:'Waktu Habis',strip:'#B91C1C',
            msg:'Batas waktu pembayaran telah habis. Silakan buat pesanan baru.',
            btns:[{lbl:'Mengerti',cls:'btn-ink',action:null}]});
        return;
    }
    showModal({
        ico:'💸',title:'Konfirmasi Pembayaran',strip:'var(--gold)',
        msg:'Pastikan bukti transfer sudah benar dan nominal sesuai. Lanjutkan konfirmasi?',
        btns:[
            {lbl:'Batalkan',cls:'btn-ghost',action:null},
            {lbl:'Ya, Konfirmasi!',cls:'btn-ink',action:function(){document.getElementById('payForm').submit();}}
        ]
    });
});

/* ═══ MODAL ENGINE ═══ */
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
</script>

<?php $this->endSection() ?>
