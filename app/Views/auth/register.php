<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar — K-ZOR Interior</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
<style>
:root {
  --white:#FFFFFF;--c-50:#FAFAF8;--c-100:#F5F4F0;--c-150:#EDEAE4;--c-200:#D8D4CC;
  --c-400:#9E9890;--c-600:#6A6460;--c-800:#38342E;--c-900:#1C1A16;
  --gold-pale:#F2EBD9;--gold-lt:#D4AE6A;--gold:#B8963E;--gold-dk:#9A7C30;
  --ink:var(--c-800);--ink-lt:var(--c-600);--ink-dk:var(--c-900);
  --smoke:var(--c-150);--stone:var(--c-200);--muted:var(--c-400);--surface:var(--c-50);
  --r-xs:4px;--r-sm:8px;--r-md:14px;--r-lg:22px;
  --sh-sm:0 2px 14px rgba(28,26,22,.07);--sh-md:0 8px 36px rgba(28,26,22,.09);
  --sh-xl:0 40px 90px rgba(28,26,22,.13);
  --spring:cubic-bezier(.34,1.56,.64,1);--ease:cubic-bezier(.16,1,.3,1);--t:.26s;
  --ff-display:'Cormorant Garamond',Georgia,serif;
  --ff-body:'DM Sans',system-ui,sans-serif;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
body{
  font-family:var(--ff-body);color:var(--ink);background:var(--c-900);
  min-height:100vh;display:flex;flex-direction:column;
  -webkit-font-smoothing:antialiased;overflow-x:hidden;
}
.page-bg{position:fixed;inset:0;z-index:0;background:var(--c-900);overflow:hidden;}
.page-bg::before{
  content:'';position:absolute;inset:0;
  background:
    radial-gradient(ellipse 70% 50% at 80% 20%,rgba(184,150,62,.07) 0%,transparent 60%),
    radial-gradient(ellipse 50% 70% at 15% 80%,rgba(184,150,62,.05) 0%,transparent 60%);
}
.page-bg-lines{
  position:absolute;inset:0;
  background-image:linear-gradient(rgba(255,255,255,.02) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,255,255,.02) 1px,transparent 1px);
  background-size:60px 60px;
}
.auth-shell{
  position:relative;z-index:1;flex:1;
  display:flex;align-items:center;justify-content:center;padding:48px 16px;
}
.auth-card{
  background:var(--white);border-radius:var(--r-lg);
  box-shadow:var(--sh-xl);width:100%;max-width:460px;overflow:hidden;
  animation:cardIn .55s var(--ease) both;
}
@keyframes cardIn{from{opacity:0;transform:translateY(28px) scale(.97)}to{opacity:1;transform:none}}
.auth-header{
  background:var(--c-900);padding:34px 36px 28px;
  display:flex;flex-direction:column;align-items:center;text-align:center;
  position:relative;overflow:hidden;
}
.auth-header::after{
  content:'';position:absolute;bottom:0;left:50%;transform:translateX(-50%);
  width:80px;height:1px;background:linear-gradient(90deg,transparent,var(--gold),transparent);
}
.auth-logo{height:38px;width:auto;object-fit:contain;margin-bottom:16px;filter:brightness(1.1);}
.auth-eyebrow{font-size:9px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:8px;}
.auth-title{font-family:var(--ff-display);font-size:1.85rem;font-weight:600;color:var(--white);line-height:1.1;}
.auth-title em{font-style:italic;color:var(--gold-lt);}
.auth-sub{font-size:12px;color:rgba(255,255,255,.32);margin-top:6px;}
.auth-body{padding:28px 36px 26px;}
.field{margin-bottom:16px;}
.field-label{display:block;font-size:11px;font-weight:600;letter-spacing:.8px;text-transform:uppercase;color:var(--ink-lt);margin-bottom:7px;}
.field-optional{font-weight:400;font-size:10px;color:var(--muted);letter-spacing:0;text-transform:none;margin-left:3px;}
.field-wrap{position:relative;}
.field-input{
  width:100%;border:1px solid var(--smoke);border-radius:var(--r-xs);
  background:var(--c-50);color:var(--ink);
  padding:11px 40px 11px 13px;font-size:13px;font-family:var(--ff-body);
  transition:border-color var(--t),box-shadow var(--t),background var(--t);outline:none;
}
.field-input:focus{border-color:var(--gold);background:var(--white);box-shadow:0 0 0 3px rgba(184,150,62,.1);}
.field-input::placeholder{color:var(--muted);}
.field-input.field-error{border-color:#FCA5A5;background:#FFF5F5;}
.field-input.field-ok{border-color:#86EFAC;background:var(--white);}
.field-icon{position:absolute;right:12px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:13px;pointer-events:none;}
.field-toggle{
  position:absolute;right:11px;top:50%;transform:translateY(-50%);
  background:none;border:none;color:var(--muted);cursor:pointer;font-size:13px;
  padding:2px 3px;transition:color var(--t);
}
.field-toggle:hover{color:var(--gold);}
.field-hint{font-size:10px;margin-top:5px;letter-spacing:.2px;}
.field-hint.err{color:#C62828;}
.field-hint.ok{color:#166534;}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
@media(max-width:480px){.field-row{grid-template-columns:1fr;}}
.pass-strength{margin-top:6px;display:flex;gap:3px;align-items:center;}
.ps-bar{flex:1;height:2px;border-radius:2px;background:var(--smoke);transition:background .3s;}
.ps-label{font-size:10px;color:var(--muted);min-width:40px;text-align:right;transition:color .3s;}
.btn-auth{
  display:flex;align-items:center;justify-content:center;gap:8px;
  width:100%;padding:12px 20px;background:var(--ink-dk);color:var(--white);
  border:none;border-radius:var(--r-xs);font-size:13px;font-weight:600;font-family:var(--ff-body);
  letter-spacing:.4px;cursor:pointer;
  transition:background var(--t),transform var(--t),box-shadow var(--t);
  position:relative;overflow:hidden;
}
.btn-auth:hover{background:var(--c-800);transform:translateY(-2px);box-shadow:var(--sh-md);}
.btn-auth:active{transform:scale(.98);}
.btn-auth:disabled{opacity:.5;cursor:not-allowed;transform:none !important;}
.btn-auth-gold{background:var(--gold);box-shadow:0 4px 18px rgba(184,150,62,.22);}
.btn-auth-gold:hover{background:var(--gold-lt);box-shadow:0 8px 28px rgba(184,150,62,.32);}
.auth-divider{display:flex;align-items:center;gap:12px;margin:20px 0;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--muted);}
.auth-divider::before,.auth-divider::after{content:'';flex:1;height:1px;background:var(--smoke);}
.btn-ghost{
  display:flex;align-items:center;justify-content:center;gap:8px;
  width:100%;padding:11px 20px;background:transparent;color:var(--ink-lt);
  border:1px solid var(--smoke);border-radius:var(--r-xs);
  font-size:13px;font-weight:500;font-family:var(--ff-body);
  cursor:pointer;text-decoration:none;
  transition:border-color var(--t),color var(--t),background var(--t);
}
.btn-ghost:hover{border-color:var(--stone);color:var(--ink);background:var(--c-50);}
.terms-note{font-size:11px;color:var(--muted);text-align:center;margin-top:14px;line-height:1.6;}
.terms-note a{color:var(--gold-dk);text-decoration:none;}
.terms-note a:hover{color:var(--gold);}
.auth-footer{padding:15px 36px 18px;border-top:1px solid var(--smoke);background:var(--c-50);text-align:center;font-size:12px;color:var(--muted);}
.auth-footer a{color:var(--gold-dk);font-weight:600;text-decoration:none;transition:color var(--t);}
.auth-footer a:hover{color:var(--gold);}
.page-footer{position:relative;z-index:1;text-align:center;padding:16px;font-size:11px;color:rgba(255,255,255,.18);letter-spacing:.5px;}
.page-footer a{color:rgba(255,255,255,.3);text-decoration:none;}
.page-footer a:hover{color:var(--gold);}
.kzor-ripple{position:absolute;border-radius:50%;background:rgba(255,255,255,.2);transform:scale(0);animation:ripple .5s linear;pointer-events:none;}
@keyframes ripple{to{transform:scale(4);opacity:0}}

/* ═══ AUTH MODAL ═══ */
.auth-modal-overlay{
  position:fixed;inset:0;z-index:9999;
  background:rgba(28,26,22,.7);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);
  display:none;align-items:center;justify-content:center;padding:20px;
}
.auth-modal-overlay.active{display:flex;}
.auth-modal-box{
  background:var(--white);border-radius:var(--r-lg);
  width:100%;max-width:380px;overflow:hidden;
  animation:modalIn .32s var(--spring) both;
  box-shadow:0 40px 90px rgba(0,0,0,.35);
}
@keyframes modalIn{from{transform:translateY(24px) scale(.95);opacity:0}to{transform:translateY(0) scale(1);opacity:1}}
.auth-modal-strip{height:4px;width:100%;}
.auth-modal-body{padding:28px 28px 22px;text-align:center;}
.auth-modal-icon{font-size:42px;line-height:1;margin-bottom:14px;}
.auth-modal-title{font-size:16px;font-weight:700;color:var(--ink-dk);margin-bottom:8px;}
.auth-modal-msg{font-size:13px;color:var(--ink-lt);line-height:1.7;}
.auth-modal-list{margin:8px 0 0 18px;font-size:13px;color:var(--ink-lt);line-height:1.75;text-align:left;}
.auth-modal-footer{padding:0 28px 24px;display:flex;gap:8px;justify-content:center;}
.auth-modal-btn{
  padding:10px 32px;border:none;border-radius:var(--r-xs);
  font-size:13px;font-weight:600;font-family:var(--ff-body);
  cursor:pointer;color:var(--white);letter-spacing:.3px;
  transition:opacity .2s,transform .18s;
}
.auth-modal-btn:hover{opacity:.88;transform:translateY(-1px);}
@keyframes spin{to{transform:translateY(-50%) rotate(360deg)}}
.btn-loading{position:relative;pointer-events:none;}
.btn-loading::after{content:'';position:absolute;right:14px;top:50%;transform:translateY(-50%);width:14px;height:14px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite;}

@media(max-width:480px){
  .auth-header{padding:26px 22px 22px;}
  .auth-body{padding:22px 22px 18px;}
  .auth-footer{padding:13px 22px 16px;}
  .auth-card{border-radius:var(--r-md);}
}
</style>
</head>
<body>
<div class="page-bg"><div class="page-bg-lines"></div></div>

<!-- ═══ MODAL ═══ -->
<div class="auth-modal-overlay" id="authModal" onclick="if(event.target===this)closeModal()">
  <div class="auth-modal-box">
    <div class="auth-modal-strip" id="modalStrip"></div>
    <div class="auth-modal-body">
      <div class="auth-modal-icon"  id="modalIcon"></div>
      <div class="auth-modal-title" id="modalTitle"></div>
      <div class="auth-modal-msg"   id="modalMsg"></div>
      <ul  class="auth-modal-list"  id="modalList" style="display:none"></ul>
    </div>
    <div class="auth-modal-footer">
      <button class="auth-modal-btn" id="modalBtn" onclick="closeModal()">OK, Mengerti</button>
    </div>
  </div>
</div>

<div class="auth-shell">
  <div class="auth-card">
    <div class="auth-header">
      <img src="/uploads/logo/logokzor.png" class="auth-logo" alt="K-ZOR"
           onerror="this.outerHTML='<div style=\'font-family:var(--ff-display);font-size:1.4rem;font-weight:600;color:var(--white);margin-bottom:16px\'>K-ZOR</div>'">
      <div class="auth-eyebrow">Bergabung Sekarang</div>
      <h1 class="auth-title">Buat <em>Akun</em> Baru</h1>
      <p class="auth-sub">Gratis · Selamanya · Mulai belanja dalam 1 menit</p>
    </div>

    <div class="auth-body">
      <form id="registerForm" action="/register/process" method="post" onsubmit="return validateRegister(event)">
        <?= csrf_field() ?>

        <!-- Nama -->
        <div class="field">
          <label class="field-label" for="reg-nama">Nama Lengkap</label>
          <div class="field-wrap">
            <input class="field-input" id="reg-nama" type="text" name="nama"
                   placeholder="Nama kamu" autocomplete="name"
                   oninput="clearHint('nama')"
                   value="<?= old('nama') ?>">
            <i class="bi bi-person field-icon"></i>
          </div>
          <div class="field-hint err" id="hint-nama"></div>
        </div>

        <!-- Email -->
        <div class="field">
          <label class="field-label" for="reg-email">Email</label>
          <div class="field-wrap">
            <input class="field-input" id="reg-email" type="email" name="email"
                   placeholder="nama@email.com" autocomplete="email"
                   oninput="clearHint('email')"
                   value="<?= old('email') ?>">
            <i class="bi bi-envelope field-icon"></i>
          </div>
          <div class="field-hint err" id="hint-email"></div>
        </div>

        <!-- No HP -->
        <div class="field">
          <label class="field-label" for="reg-hp">No. HP <span class="field-optional">(opsional)</span></label>
          <div class="field-wrap">
            <input class="field-input" id="reg-hp" type="tel" name="no_hp"
                   placeholder="08xxxxxxxxxx" autocomplete="tel"
                   oninput="clearHint('hp')"
                   value="<?= old('no_hp') ?>">
            <i class="bi bi-telephone field-icon"></i>
          </div>
          <div class="field-hint err" id="hint-hp"></div>
        </div>

        <!-- Password row -->
        <div class="field-row" style="margin-bottom:16px">
          <div class="field" style="margin-bottom:0">
            <label class="field-label" for="reg-pass">Password</label>
            <div class="field-wrap">
              <input class="field-input" id="reg-pass" type="password" name="password"
                     placeholder="Min. 6 karakter" autocomplete="new-password"
                     oninput="checkStrength(this.value);clearHint('pass');checkMatch()"
                     style="padding-right:40px">
              <button type="button" class="field-toggle" onclick="togglePass('reg-pass',this)">
                <i class="bi bi-eye"></i>
              </button>
            </div>
            <div class="pass-strength">
              <div class="ps-bar" id="sb1"></div>
              <div class="ps-bar" id="sb2"></div>
              <div class="ps-bar" id="sb3"></div>
              <div class="ps-label" id="sbLabel"></div>
            </div>
            <div class="field-hint err" id="hint-pass"></div>
          </div>
          <div class="field" style="margin-bottom:0">
            <label class="field-label" for="reg-confirm">Konfirmasi</label>
            <div class="field-wrap">
              <input class="field-input" id="reg-confirm" type="password" name="konfirmasi_password"
                     placeholder="Ulangi password" autocomplete="new-password"
                     oninput="checkMatch();clearHint('confirm')"
                     style="padding-right:40px">
              <button type="button" class="field-toggle" onclick="togglePass('reg-confirm',this)">
                <i class="bi bi-eye"></i>
              </button>
            </div>
            <div class="field-hint" id="hint-confirm"></div>
          </div>
        </div>

        <button type="submit" class="btn-auth btn-auth-gold" id="regBtn">
          <i class="bi bi-person-plus"></i> Buat Akun
        </button>

        <p class="terms-note">
          Dengan mendaftar, Anda menyetujui <a href="#">Syarat & Ketentuan</a> dan <a href="#">Kebijakan Privasi</a> K-ZOR Interior.
        </p>
      </form>

      <div class="auth-divider">atau</div>
      <a href="/shop" class="btn-ghost">
        <i class="bi bi-shop" style="font-size:12px"></i> Lanjut sebagai Tamu
      </a>
    </div>

    <div class="auth-footer">
      Sudah punya akun? <a href="/login">Masuk di sini</a>
    </div>
  </div>
</div>

<div class="page-footer">
  © <?= date('Y') ?> K-ZOR Interior &nbsp;·&nbsp; <a href="/shop">Kembali ke Toko</a>
</div>

<script>
/* ═══ MODAL ENGINE ═══ */
var _modalCfg = {
  error:   { strip:'#EF4444', icon:'❌', btnColor:'#EF4444', title:'Gagal Mendaftar' },
  success: { strip:'#22C55E', icon:'✅', btnColor:'#22C55E', title:'Berhasil' },
  warn:    { strip:'#F59E0B', icon:'⚠️', btnColor:'#F59E0B', title:'Perhatian' },
};
function showModal(type, msg, listItems, customTitle) {
  var cfg = _modalCfg[type] || _modalCfg.error;
  document.getElementById('modalStrip').style.background  = cfg.strip;
  document.getElementById('modalIcon').textContent        = cfg.icon;
  document.getElementById('modalTitle').textContent       = customTitle || cfg.title;
  document.getElementById('modalBtn').style.background    = cfg.btnColor;
  var msgEl  = document.getElementById('modalMsg');
  var listEl = document.getElementById('modalList');
  if (listItems && listItems.length) {
    msgEl.textContent    = msg || '';
    listEl.innerHTML     = listItems.map(function(i){return '<li>'+i+'</li>';}).join('');
    listEl.style.display = '';
  } else {
    msgEl.textContent    = msg || '';
    listEl.style.display = 'none';
  }
  document.getElementById('authModal').classList.add('active');
  document.body.style.overflow = 'hidden';
}
function closeModal() {
  document.getElementById('authModal').classList.remove('active');
  document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeModal(); });

/* Flash dari server */
<?php if (session()->getFlashdata('error')): ?>
window.addEventListener('DOMContentLoaded',function(){
  showModal('error', <?= json_encode(session()->getFlashdata('error')) ?>, [], 'Email Sudah Terdaftar');
});
<?php endif; ?>
<?php if (session()->getFlashdata('errors')): ?>
window.addEventListener('DOMContentLoaded',function(){
  showModal('error', 'Mohon perbaiki isian berikut:', <?= json_encode(array_values((array)session()->getFlashdata('errors'))) ?>);
});
<?php endif; ?>

/* ═══ HELPER ═══ */
function setError(id, msg) {
  var el   = document.getElementById('reg-' + id);
  var hint = document.getElementById('hint-' + id);
  if (el)   { el.classList.add('field-error'); el.classList.remove('field-ok'); }
  if (hint) hint.textContent = msg;
}
function clearHint(id) {
  var el   = document.getElementById('reg-' + id);
  var hint = document.getElementById('hint-' + id);
  if (el)   { el.classList.remove('field-error','field-ok'); }
  if (hint) hint.textContent = '';
}

/* ═══ PASSWORD STRENGTH ═══ */
function checkStrength(val) {
  var levels = [{c:'var(--smoke)',t:''},{c:'#FCA5A5',t:'Lemah'},{c:'#FCD34D',t:'Sedang'},{c:'#86EFAC',t:'Kuat'}];
  var score  = 0;
  if (val.length >= 6)  score++;
  if (val.length >= 10) score++;
  if (/[A-Z]/.test(val) || /\d/.test(val) || /[^a-zA-Z0-9]/.test(val)) score++;
  ['sb1','sb2','sb3'].forEach(function(id,i){
    document.getElementById(id).style.background = i < score ? levels[score].c : 'var(--smoke)';
  });
  var lbl = document.getElementById('sbLabel');
  lbl.textContent = val.length ? levels[score].t : '';
  lbl.style.color = levels[score].c;
}

/* ═══ MATCH CHECK ═══ */
function checkMatch() {
  var p1   = document.getElementById('reg-pass').value;
  var p2   = document.getElementById('reg-confirm').value;
  var hint = document.getElementById('hint-confirm');
  var el   = document.getElementById('reg-confirm');
  if (!p2) { hint.textContent=''; el.className='field-input'; return; }
  if (p1 === p2) {
    hint.className='field-hint ok'; hint.textContent='✓ Password cocok';
    el.classList.add('field-ok'); el.classList.remove('field-error');
  } else {
    hint.className='field-hint err'; hint.textContent='✗ Password tidak cocok';
    el.classList.add('field-error'); el.classList.remove('field-ok');
  }
}

/* ═══ VALIDASI REGISTER ═══ */
function validateRegister(e) {
  var errors = [];
  var nama    = document.getElementById('reg-nama');
  var email   = document.getElementById('reg-email');
  var hp      = document.getElementById('reg-hp');
  var pass    = document.getElementById('reg-pass');
  var confirm = document.getElementById('reg-confirm');

  // Reset semua
  ['nama','email','hp','pass','confirm'].forEach(clearHint);

  // Nama
  if (!nama.value.trim()) {
    setError('nama','Nama lengkap wajib diisi');
    errors.push('Nama lengkap wajib diisi');
  } else if (nama.value.trim().length < 2) {
    setError('nama','Nama minimal 2 karakter');
    errors.push('Nama minimal 2 karakter');
  } else {
    nama.classList.add('field-ok');
  }

  // Email
  if (!email.value.trim()) {
    setError('email','Email wajib diisi');
    errors.push('Email wajib diisi');
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
    setError('email','Format email tidak valid (contoh: nama@email.com)');
    errors.push('Format email tidak valid');
  } else {
    email.classList.add('field-ok');
  }

  // No HP (opsional tapi kalau diisi harus valid)
  if (hp.value.trim() && !/^08[0-9]{7,12}$/.test(hp.value.trim())) {
    setError('hp','Format nomor HP tidak valid (contoh: 081234567890)');
    errors.push('Format nomor HP tidak valid');
  } else if (hp.value.trim()) {
    hp.classList.add('field-ok');
  }

  // Password
  if (!pass.value) {
    setError('pass','Password wajib diisi');
    errors.push('Password wajib diisi');
  } else if (pass.value.length < 6) {
    setError('pass','Password minimal 6 karakter');
    errors.push('Password minimal 6 karakter');
  } else if (pass.value.length > 72) {
    setError('pass','Password maksimal 72 karakter');
    errors.push('Password maksimal 72 karakter');
  } else {
    pass.classList.add('field-ok');
  }

  // Konfirmasi password
  if (!confirm.value) {
    setError('confirm','Konfirmasi password wajib diisi');
    errors.push('Konfirmasi password wajib diisi');
  } else if (pass.value !== confirm.value) {
    setError('confirm','Password dan konfirmasi tidak cocok');
    errors.push('Password dan konfirmasi tidak cocok');
  } else {
    confirm.classList.add('field-ok');
  }

  if (errors.length) {
    e.preventDefault();
    showModal('error', 'Mohon perbaiki isian berikut:', errors, 'Periksa Form Anda');
    return false;
  }

  // Loading
  var btn = document.getElementById('regBtn');
  btn.classList.add('btn-loading');
  btn.disabled = true;
  btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Mendaftarkan…';
  return true;
}

/* ═══ TOGGLE PASSWORD ═══ */
function togglePass(inputId, btn) {
  var input = document.getElementById(inputId);
  var icon  = btn.querySelector('i');
  input.type = input.type === 'password' ? 'text' : 'password';
  icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}

/* ═══ RIPPLE ═══ */
document.addEventListener('click', function(e) {
  var btn = e.target.closest('.btn-auth,.btn-ghost');
  if (!btn || btn.disabled) return;
  var r=btn.getBoundingClientRect(), sz=Math.max(r.width,r.height)*1.4;
  var rp=document.createElement('span'); rp.className='kzor-ripple';
  rp.style.cssText='width:'+sz+'px;height:'+sz+'px;left:'+(e.clientX-r.left-sz/2)+'px;top:'+(e.clientY-r.top-sz/2)+'px;';
  btn.appendChild(rp); rp.addEventListener('animationend',function(){rp.remove();});
});
</script>
</body>
</html>
