<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($title) ?> — K-ZOR Interior</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

:root{
    --ink-dk:#1C1A16; --ink:#38342E; --ink-lt:#6A6460; --muted:#9E9890;
    --gold:#B8963E; --gold-dk:#9A7C30; --gold-pale:#F2EBD9;
    --smoke:#EDEAE4; --c-50:#FAFAF8; --c-100:#F5F4F0; --c-800:#38342E;
    --white:#FFFFFF;
    --green:#16A34A; --green-light:#F0FDF4; --green-border:#BBF7D0;
    --red:#DC2626; --red-light:#FEF2F2; --red-border:#FECACA;
    --amber:#D97706; --amber-light:#FFFBEB; --amber-border:#FDE68A;
    --ff-display:'Cormorant Garamond',serif;
    --ff-body:'Plus Jakarta Sans',sans-serif;
    --r-lg:22px; --r-md:16px; --r-sm:12px; --r-xs:8px;
    --shadow-md:0 4px 20px rgba(0,0,0,0.06);
}

body {
    font-family: var(--ff-body);
    background: var(--c-50);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 32px 16px;
}

.refund-container { max-width: 540px; width: 100%; margin: 0 auto; }

/* Brand */
.brand { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 28px; text-decoration: none; }
.brand-icon { width: 44px; height: 44px; border-radius: 11px; background: var(--ink-dk); display: flex; align-items: center; justify-content: center; }
.brand-icon i { color: var(--gold); font-size: 22px; }
.brand-name { font-family: var(--ff-display); font-weight: 700; font-size: 1.35rem; color: var(--ink-dk); line-height: 1; }
.brand-sub  { font-size: 10px; color: var(--muted); letter-spacing: .5px; }

/* Card */
.refund-card { background: var(--white); border-radius: var(--r-lg); border: 1px solid var(--smoke); box-shadow: var(--shadow-md); overflow: hidden; }

/* Header */
.refund-header { background: var(--ink-dk); padding: 26px 26px; color: #fff; text-align: center; }
.refund-header .icon { font-size: 44px; margin-bottom: 10px; display: block; }
.refund-header h2 { font-family: var(--ff-display); font-weight: 700; font-size: 1.4rem; margin-bottom: 5px; letter-spacing: -.3px; }
.refund-header p  { font-size: 12px; opacity: .75; line-height: 1.5; }

/* Body */
.refund-body { padding: 26px; }

/* Order Info Box */
.order-info { background: var(--c-50); border: 1px solid var(--smoke); border-radius: var(--r-sm); padding: 14px 18px; margin-bottom: 20px; }
.order-info-row { display: flex; justify-content: space-between; align-items: center; font-size: 12px; padding: 6px 0; }
.order-info-row:not(:last-child) { border-bottom: 1px solid var(--smoke); }
.order-info-label { color: var(--muted); font-weight: 500; }
.order-info-val   { font-weight: 700; color: var(--ink-dk); }
.order-info-val.gold { color: var(--gold); font-family: var(--ff-display); font-size: 1rem; }
.order-info-val.red  { color: var(--red); }

/* Alert */
.m-info-box { border-radius: var(--r-xs); padding: 11px 13px; font-size: 11px; line-height: 1.5; margin-bottom: 16px; display: flex; gap: 8px; align-items: flex-start; border: 1px solid; }
.m-info-amber { background: var(--amber-light); border-color: var(--amber-border); color: #B45309; }
.m-info-red   { background: var(--red-light);   border-color: var(--red-border);   color: var(--red); }
.m-info-box i { flex-shrink: 0; margin-top: 1px; font-size: 13px; }

/* Form */
.form-group { margin-bottom: 16px; }
.m-lbl { display: block; font-size: 9px; font-weight: 800; color: var(--ink); text-transform: uppercase; letter-spacing: .8px; margin-bottom: 6px; }
.m-req { color: var(--red); margin-left: 3px; }
.m-field {
    width: 100%; padding: 10px 13px; border: 1.5px solid var(--smoke);
    border-radius: var(--r-xs); font-family: var(--ff-body); font-size: 12px;
    color: var(--ink-dk); background: var(--white); transition: all .2s; outline: none;
}
.m-field:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(184,150,62,.1); }
.m-field.error { border-color: var(--red); }
.m-hint       { font-size: 9px; color: var(--muted); margin-top: 5px; display: flex; align-items: center; gap: 4px; }
.field-error  { font-size: 10px; color: var(--red); margin-top: 3px; min-height: 14px; }

/* Bank group */
.bank-fields-wrap   { background: var(--green-light); border: 1px solid var(--green-border); border-radius: 10px; padding: 13px 14px; margin-bottom: 4px; }
.bank-fields-title  { font-size: 9px; font-weight: 800; color: var(--green); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 11px; display: flex; align-items: center; gap: 6px; }

/* Global Error */
.global-error { display: none; background: var(--red-light); border: 1px solid var(--red-border); border-radius: var(--r-xs); padding: 10px 13px; margin-bottom: 14px; font-size: 11px; color: var(--red); gap: 8px; align-items: center; }

/* Button */
.btn-submit {
    width: 100%; padding: 12px; background: var(--ink-dk); color: #fff; border: none;
    border-radius: var(--r-xs); font-family: var(--ff-body); font-size: 12px; font-weight: 700;
    cursor: pointer; transition: all .22s; display: flex; align-items: center; justify-content: center;
    gap: 8px; letter-spacing: .4px; margin-top: 6px;
}
.btn-submit:hover    { background: var(--c-800); transform: translateY(-1px); }
.btn-submit:disabled { opacity: .6; cursor: not-allowed; transform: none; }

/* Success State */
.success-wrap { text-align: center; padding: 18px 0; }
.success-wrap .big-icon { font-size: 60px; margin-bottom: 14px; display: block; }
.success-wrap h3 { font-family: var(--ff-display); font-weight: 700; color: var(--green); font-size: 1.25rem; margin-bottom: 8px; }
.success-wrap p  { font-size: 12px; color: var(--muted); line-height: 1.6; }
.success-detail-box { margin-top: 18px; padding: 14px 16px; background: var(--c-50); border-radius: var(--r-sm); border: 1px solid var(--smoke); text-align: left; }
.success-detail-title { font-weight: 800; font-size: 9px; text-transform: uppercase; letter-spacing: 1px; color: var(--gold); margin-bottom: 10px; display: flex; align-items: center; gap: 5px; }
.success-detail { font-size: 12px; color: var(--ink); line-height: 1.8; }
.success-detail strong { color: var(--gold-dk); }
.success-detail-row { display: flex; gap: 8px; padding: 5px 0; font-size: 11px; border-bottom: 1px solid var(--smoke); }
.success-detail-row:last-child { border-bottom: none; }
.success-detail-label { color: var(--muted); min-width: 130px; }
.success-detail-val   { font-weight: 700; color: var(--ink-dk); }

/* Back link */
.back-link { display: flex; justify-content: center; margin-top: 20px; }
.btn-back-shop {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--white); border: 1px solid var(--smoke); color: var(--muted);
    border-radius: var(--r-xs); padding: 9px 20px; font-size: 12px; font-weight: 600;
    text-decoration: none; transition: all .22s; letter-spacing: .4px;
    font-family: var(--ff-body);
}
.btn-back-shop:hover { border-color: var(--gold); color: var(--gold-dk); transform: translateY(-1px); }

/* Footer Note */
.footer-note { margin-top: 20px; font-size: 10px; color: var(--muted); text-align: center; line-height: 1.6; }
.footer-note i { color: var(--gold); margin-right: 3px; }

/* Spinner */
.spinner-sm { width: 14px; height: 14px; border: 2px solid rgba(255,255,255,.35); border-top-color: #fff; border-radius: 50%; animation: spin .7s linear infinite; display: inline-block; }
@keyframes spin { to { transform: rotate(360deg); } }

/* ─── MODAL SYSTEM — selaras riwayat ─── */
.modal-backdrop-custom {
    display: none; position: fixed; inset: 0;
    background: rgba(28,26,22,.6); backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px); z-index: 99999;
    align-items: center; justify-content: center; padding: 20px;
}
.modal-backdrop-custom.show { display: flex; }
.modal-box {
    background: var(--white); border-radius: 24px;
    max-width: 400px; width: 100%;
    box-shadow: 0 40px 90px rgba(28,26,22,.25);
    animation: modalPopIn .28s cubic-bezier(.34,1.56,.64,1) both;
    overflow: hidden; font-family: var(--ff-body);
}
@keyframes modalPopIn {
    from { opacity:0; transform:translateY(24px) scale(.96); }
    to   { opacity:1; transform:translateY(0) scale(1); }
}
.modal-strip         { height: 4px; width: 100%; }
.modal-strip.gold    { background: var(--gold); }
.modal-strip.danger  { background: #EF4444; }
.modal-strip.green   { background: #22C55E; }
.modal-box-body { padding: 24px 24px 16px; text-align: center; }
.modal-box-emoji { font-size: 40px; margin-bottom: 10px; display: block; line-height: 1; }
.modal-box h5 { font-family: var(--ff-display); font-weight: 800; font-size: 1.1rem; color: var(--ink-dk); margin-bottom: 6px; }
.modal-box p  { font-size: 12px; color: var(--muted); line-height: 1.6; }
.modal-box-footer { padding: 0 24px 20px; display: flex; gap: 10px; }
.btn-modal-confirm {
    flex: 1; padding: 10px; border-radius: var(--r-xs); font-weight: 700; font-size: 12px;
    cursor: pointer; background: var(--ink-dk); color: var(--white); border: none;
    transition: all .22s; letter-spacing: .4px; font-family: var(--ff-body);
    display: flex; align-items: center; justify-content: center; gap: 7px;
}
.btn-modal-confirm:hover { background: var(--c-800); transform: translateY(-1px); }
.btn-modal-confirm.green { background: #16A34A; }
.btn-modal-confirm.green:hover { background: #15803D; }

@media (max-width: 560px) {
    .refund-header  { padding: 22px 18px; }
    .refund-header .icon { font-size: 38px; }
    .refund-header h2 { font-size: 1.2rem; }
    .refund-body { padding: 18px; }
    body { padding: 20px 12px; }
    .modal-box { max-width: 95%; }
}
</style>
</head>
<body>

<div class="refund-container">

    <a href="/shop" class="brand">
        <div class="brand-icon"><i class="bi bi-house-heart-fill"></i></div>
        <div>
            <div class="brand-name">K-ZOR</div>
            <div class="brand-sub">Interior & Furniture</div>
        </div>
    </a>

    <div class="refund-card">
        <div class="refund-header">
            <span class="icon">💰</span>
            <h2>Form Refund</h2>
            <p>Isi data rekening di bawah ini untuk memproses pengembalian dana.</p>
        </div>

        <div class="refund-body">
            <?php
            $refundAmt = (float)($order['refund_amount'] ?? 0);
$isFull    = ($order['cancelled_by'] ?? '') === 'admin';
?>

            <!-- Order Info -->
            <div class="order-info">
                <div class="order-info-row">
                    <span class="order-info-label">Kode Pesanan</span>
                    <span class="order-info-val" style="font-family:monospace"><?= esc($order['kode_order']) ?></span>
                </div>
                <div class="order-info-row">
                    <span class="order-info-label">Nama</span>
                    <span class="order-info-val"><?= esc($order['nama']) ?></span>
                </div>
                <div class="order-info-row">
                    <span class="order-info-label">Total Pesanan</span>
                    <span class="order-info-val">Rp <?= number_format($order['total'], 0, ',', '.') ?></span>
                </div>
                <?php if (!$isFull): ?>
                <div class="order-info-row">
                    <span class="order-info-label">Potongan Admin (15%)</span>
                    <span class="order-info-val red">− Rp <?= number_format(round($order['total'] * 0.15), 0, ',', '.') ?></span>
                </div>
                <?php endif; ?>
                <div class="order-info-row">
                    <span class="order-info-label">Refund yang Diterima</span>
                    <span class="order-info-val gold">Rp <?= number_format($refundAmt, 0, ',', '.') ?></span>
                </div>
            </div>

            <!-- Cancel Reason -->
            <?php if (!empty($order['cancel_reason'])): ?>
            <div class="m-info-box m-info-amber">
                <i class="bi bi-info-circle-fill"></i>
                <div><strong>Alasan Pembatalan:</strong> <?= esc($order['cancel_reason']) ?>
                    <?php if (!empty($order['cancel_note'])): ?><br><span style="font-size:10px"><?= esc($order['cancel_note']) ?></span><?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Form Section -->
            <div id="formSection">
                <div class="m-info-box m-info-amber">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>Pastikan data rekening <strong>benar dan aktif</strong>. Refund tidak bisa diulang jika rekening salah.</div>
                </div>

                <div class="bank-fields-wrap">
                    <div class="bank-fields-title"><i class="bi bi-bank"></i> Data Rekening Tujuan Refund</div>
                    <div style="display:flex;flex-direction:column;gap:12px">
                        <div class="form-group" style="margin-bottom:0">
                            <label class="m-lbl">Nama Pemilik Rekening <span class="m-req">*</span></label>
                            <input type="text" id="refund_nama" class="m-field" placeholder="Sesuai buku tabungan / kartu ATM">
                            <div class="field-error" id="err_nama"></div>
                        </div>
                        <div class="form-group" style="margin-bottom:0">
                            <label class="m-lbl">Nama Bank / E-Wallet <span class="m-req">*</span></label>
                            <select id="refund_bank" class="m-field">
                                <option value="">— Pilih Bank / E-Wallet —</option>
                                <optgroup label="🏦 Bank Umum">
                                    <option>BCA</option><option>BRI</option><option>BNI</option>
                                    <option>Mandiri</option><option>CIMB Niaga</option>
                                    <option>BTN</option><option>BSI</option><option>Danamon</option>
                                </optgroup>
                                <optgroup label="📱 E-Wallet">
                                    <option>DANA</option><option>GoPay</option>
                                    <option>OVO</option><option>ShopeePay</option><option>LinkAja</option>
                                </optgroup>
                                <option>Lainnya</option>
                            </select>
                            <div class="field-error" id="err_bank"></div>
                        </div>
                        <div class="form-group" style="margin-bottom:0">
                            <label class="m-lbl">Nomor Rekening / HP <span class="m-req">*</span></label>
                            <input type="text" id="refund_no_rek" class="m-field" placeholder="Nomor rekening atau nomor HP e-wallet" inputmode="numeric">
                            <div class="field-error" id="err_norek"></div>
                            <div class="m-hint"><i class="bi bi-info-circle"></i> Untuk e-wallet, isi nomor HP yang terdaftar.</div>
                        </div>
                    </div>
                </div>

                <div id="globalError" class="global-error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span id="globalErrorMsg"></span>
                </div>

                <button class="btn-submit" id="btnSubmit" onclick="submitRekening()">
                    <i class="bi bi-send-fill" id="btnIcon"></i>
                    <span id="btnLabel">Kirim Data Rekening</span>
                </button>
            </div>

            <!-- Success Section -->
            <div id="successSection" class="success-wrap" style="display:none">
                <span class="big-icon">✅</span>
                <h3>Rekening Berhasil Dikirim!</h3>
                <p>Admin akan memverifikasi dan memproses refund<br>sebesar <strong>Rp <?= number_format($refundAmt, 0, ',', '.') ?></strong><br>dalam <strong>1–3 hari kerja</strong>.</p>
                <div class="success-detail-box">
                    <div class="success-detail-title"><i class="bi bi-bank"></i> Data Rekening yang Dikirim</div>
                    <div id="successDetailRows"></div>
                </div>
                <div class="back-link" style="margin-top:20px">
                    <a href="/shop/riwayat" class="btn-back-shop"><i class="bi bi-clock-history"></i> Lihat Riwayat Pesanan</a>
                </div>
            </div>

        </div>
    </div>

    <div class="footer-note">
        <i class="bi bi-shield-check"></i>
        Data rekening hanya digunakan untuk keperluan refund ini. Butuh bantuan?
        <a href="https://wa.me/628123456789" style="color:var(--gold);text-decoration:none" target="_blank">Hubungi WhatsApp</a>.
    </div>

</div>

<!-- ═══ MODAL: NOTIF ═══ -->
<div class="modal-backdrop-custom" id="modalNotif">
    <div class="modal-box">
        <div class="modal-strip" id="notifStrip"></div>
        <div class="modal-box-body">
            <div class="modal-box-emoji" id="notifEmoji"></div>
            <h5 id="notifTitle"></h5>
            <p id="notifMsg"></p>
        </div>
        <div class="modal-box-footer">
            <button class="btn-modal-confirm" id="btnNotifOk" onclick="tutupNotif()">
                <i class="bi bi-check"></i> Tutup
            </button>
        </div>
    </div>
</div>

<script>
const TOKEN     = '<?= esc($token) ?>';
const CSRF_NAME = '<?= csrf_token() ?>';
let   CSRF_HASH = '<?= csrf_hash() ?>';
let   notifCallback = null;

function tutupNotif() {
    document.getElementById('modalNotif').classList.remove('show');
    if (notifCallback) { notifCallback(); notifCallback = null; }
}

function showNotif(type, title, message, cb = null) {
    const stripClass = type === 'success' ? 'green' : type === 'error' ? 'danger' : 'gold';
    const btnClass   = type === 'success' ? 'green' : '';
    document.getElementById('notifStrip').className = 'modal-strip ' + stripClass;
    document.getElementById('notifEmoji').textContent = type === 'success' ? '✅' : type === 'error' ? '❌' : 'ℹ️';
    document.getElementById('notifTitle').textContent = title;
    document.getElementById('notifMsg').textContent   = message;
    document.getElementById('btnNotifOk').className   = 'btn-modal-confirm ' + btnClass;
    notifCallback = cb;
    document.getElementById('modalNotif').classList.add('show');
}

function showFieldErr(id, msg) {
    const el = document.getElementById(id);
    if (el) { el.textContent = msg || ''; el.style.color = msg ? 'var(--red)' : ''; }
}

function clearErrors() {
    ['err_nama','err_bank','err_norek'].forEach(id => showFieldErr(id, ''));
    ['refund_nama','refund_bank','refund_no_rek'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.classList.remove('error');
    });
    const ge = document.getElementById('globalError');
    ge.style.display = 'none';
    ge.style.flexDirection = '';
}

async function updateCsrf() {
    try {
        const r = await fetch('/shop/csrf-token');
        const d = await r.json();
        if (d.hash) CSRF_HASH = d.hash;
    } catch(e) {}
    return CSRF_HASH;
}

function escHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>]/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;'}[m]));
}

async function submitRekening() {
    clearErrors();
    const nama  = document.getElementById('refund_nama').value.trim();
    const bank  = document.getElementById('refund_bank').value.trim();
    const noRek = document.getElementById('refund_no_rek').value.trim();
    let valid   = true;
    if (!nama)  { document.getElementById('refund_nama').classList.add('error'); showFieldErr('err_nama', 'Nama pemilik rekening wajib diisi.'); valid = false; }
    if (!bank)  { document.getElementById('refund_bank').classList.add('error'); showFieldErr('err_bank', 'Pilih nama bank / e-wallet.'); valid = false; }
    if (!noRek) { document.getElementById('refund_no_rek').classList.add('error'); showFieldErr('err_norek', 'Nomor rekening / HP wajib diisi.'); valid = false; }
    if (noRek && !/^\d{6,20}$/.test(noRek.replace(/\s/g, ''))) {
        document.getElementById('refund_no_rek').classList.add('error');
        showFieldErr('err_norek', 'Nomor rekening / HP tidak valid (6–20 digit angka).');
        valid = false;
    }
    if (!valid) return;

    const btn   = document.getElementById('btnSubmit');
    const icon  = document.getElementById('btnIcon');
    const label = document.getElementById('btnLabel');
    btn.disabled = true;
    icon.className = '';
    label.textContent = 'Mengirim…';
    icon.outerHTML = '<span class="spinner-sm" id="btnIcon"></span>';

    await updateCsrf();
    try {
        const r = await fetch('/refund/submit/' + TOKEN, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: new URLSearchParams({ [CSRF_NAME]: CSRF_HASH, refund_nama: nama, refund_bank: bank, refund_no_rek: noRek })
        });
        const d = await r.json();

        if (d.success) {
            document.getElementById('formSection').style.display = 'none';
            document.getElementById('successSection').style.display = 'block';
            document.getElementById('successDetailRows').innerHTML = `
                <div class="success-detail-row"><span class="success-detail-label">👤 Nama Pemilik</span><span class="success-detail-val">${escHtml(nama)}</span></div>
                <div class="success-detail-row"><span class="success-detail-label">🏦 Bank / E-Wallet</span><span class="success-detail-val">${escHtml(bank)}</span></div>
                <div class="success-detail-row"><span class="success-detail-label">🔢 Nomor Rekening/HP</span><span class="success-detail-val">${escHtml(noRek)}</span></div>
            `;
        } else {
            const ge = document.getElementById('globalError');
            document.getElementById('globalErrorMsg').textContent = d.message || 'Terjadi kesalahan. Silakan coba lagi.';
            ge.style.display = 'flex';
            btn.disabled = false;
            document.getElementById('btnIcon').outerHTML = '<i class="bi bi-send-fill" id="btnIcon"></i>';
            document.getElementById('btnLabel').textContent = 'Kirim Data Rekening';
            if (d.csrf_hash) CSRF_HASH = d.csrf_hash;
        }
    } catch(e) {
        showNotif('error', 'Koneksi Error', 'Tidak dapat terhubung. Periksa jaringan Anda dan coba lagi.', () => {
            btn.disabled = false;
            document.getElementById('btnIcon').outerHTML = '<i class="bi bi-send-fill" id="btnIcon"></i>';
            document.getElementById('btnLabel').textContent = 'Kirim Data Rekening';
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.modal-backdrop-custom').forEach(el => {
        el.addEventListener('click', e => {
            if (e.target === el && el.id !== 'modalNotif') {
                el.classList.remove('show');
            }
        });
    });
});
</script>
</body>
</html>
