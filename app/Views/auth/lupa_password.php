<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Password — K-ZOR Interior</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
<style>
:root{
  --white:#FFFFFF;--c-50:#FAFAF8;--c-100:#F5F4F0;--c-150:#EDEAE4;--c-200:#D8D4CC;
  --c-400:#9E9890;--c-600:#6A6460;--c-800:#38342E;--c-900:#1C1A16;
  --gold-pale:#F2EBD9;--gold-lt:#D4AE6A;--gold:#B8963E;--gold-dk:#9A7C30;
  --ink:var(--c-800);--ink-lt:var(--c-600);--ink-dk:var(--c-900);
  --smoke:var(--c-150);--stone:var(--c-200);--muted:var(--c-400);
  --r-xs:4px;--r-sm:8px;--r-md:14px;--r-lg:22px;
  --sh-md:0 8px 36px rgba(28,26,22,.09);--sh-xl:0 40px 90px rgba(28,26,22,.13);
  --ease:cubic-bezier(.16,1,.3,1);--spring:cubic-bezier(.34,1.56,.64,1);--t:.26s;
  --ff-display:'Cormorant Garamond',Georgia,serif;--ff-body:'DM Sans',system-ui,sans-serif;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
body{font-family:var(--ff-body);color:var(--ink);background:var(--c-900);min-height:100vh;display:flex;flex-direction:column;-webkit-font-smoothing:antialiased;overflow-x:hidden;}
.page-bg{position:fixed;inset:0;z-index:0;background:var(--c-900);overflow:hidden;}
.page-bg::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 90% 60% at 50% 50%,rgba(184,150,62,.06) 0%,transparent 70%);}
.page-bg-lines{position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.015) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.015) 1px,transparent 1px);background-size:60px 60px;}
.auth-shell{position:relative;z-index:1;flex:1;display:flex;align-items:center;justify-content:center;padding:48px 16px;}
.auth-card{background:var(--white);border-radius:var(--r-lg);box-shadow:var(--sh-xl);width:100%;max-width:420px;overflow:hidden;animation:cardIn .55s var(--ease) both;}
@keyframes cardIn{from{opacity:0;transform:translateY(28px) scale(.97)}to{opacity:1;transform:none}}
.auth-header{background:var(--c-900);padding:34px 36px 28px;display:flex;flex-direction:column;align-items:center;text-align:center;position:relative;overflow:hidden;}
.auth-header::after{content:'';position:absolute;bottom:0;left:50%;transform:translateX(-50%);width:80px;height:1px;background:linear-gradient(90deg,transparent,var(--gold),transparent);}
.auth-logo{height:38px;width:auto;object-fit:contain;margin-bottom:16px;filter:brightness(1.1);}
.auth-eyebrow{font-size:9px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--gold);margin-bottom:8px;}
.auth-title{font-family:var(--ff-display);font-size:1.85rem;font-weight:600;color:var(--white);line-height:1.1;}
.auth-title em{font-style:italic;color:var(--gold-lt);}
.auth-sub{font-size:12px;color:rgba(255,255,255,.32);margin-top:6px;}
.auth-body{padding:28px 36px 26px;}
.steps{display:flex;align-items:center;gap:0;margin-bottom:26px;}
.step-item{display:flex;flex-direction:column;align-items:center;flex:1;position:relative;}
.step-item:not(:last-child)::after{content:'';position:absolute;top:12px;left:calc(50% + 14px);right:calc(-50% + 14px);height:1px;background:var(--smoke);}
.step-circle{width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;border:1px solid var(--smoke);background:var(--c-50);color:var(--muted);margin-bottom:5px;transition:all var(--t);}
.step-circle.active{background:var(--ink-dk);border-color:var(--ink-dk);color:var(--white);}
.step-circle.done{background:var(--gold);border-color:var(--gold);color:var(--white);}
.step-label{font-size:9px;text-transform:uppercase;letter-spacing:1px;color:var(--muted);font-weight:600;}
.step-label.active{color:var(--ink-dk);}
.field{margin-bottom:16px;}
.field-label{display:block;font-size:11px;font-weight:600;letter-spacing:.8px;text-transform:uppercase;color:var(--ink-lt);margin-bottom:7px;}
.field-wrap{position:relative;}
.field-input{width:100%;border:1px solid var(--smoke);border-radius:var(--r-xs);background:var(--c-50);color:var(--ink);padding:11px 40px 11px 13px;font-size:13px;font-family:var(--ff-body);transition:border-color var(--t),box-shadow var(--t),background var(--t);outline:none;}
.field-input:focus{border-color:var(--gold);background:var(--white);box-shadow:0 0 0 3px rgba(184,150,62,.1);}
.field-input::placeholder{color:var(--muted);}
.field-input.field-error{border-color:#FCA5A5;background:#FFF5F5;}
.field-input.field-ok{border-color:#86EFAC;background:var(--white);}
.field-icon{position:absolute;right:12px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:13px;pointer-events:none;}
.field-hint{font-size:10px;margin-top:5px;letter-spacing:.2px;}
.field-hint.err{color:#C62828;}
.info-box{background:var(--gold-pale);border:1px solid rgba(184,150,62,.2);border-radius:var(--r-xs);padding:12px 14px;margin-bottom:20px;font-size:12px;color:var(--ink-lt);line-height:1.65;display:flex;gap:9px;align-items:flex-start;}
.info-box i{color:var(--gold-dk);flex-shrink:0;margin-top:1px;font-size:13px;}
.btn-auth{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:12px 20px;background:var(--ink-dk);color:var(--white);border:none;border-radius:var(--r-xs);font-size:13px;font-weight:600;font-family:var(--ff-body);letter-spacing:.4px;cursor:pointer;transition:background var(--t),transform var(--t),box-shadow var(--t);position:relative;overflow:hidden;}
.btn-auth:hover{background:var(--c-800);transform:translateY(-2px);box-shadow:var(--sh-md);}
.btn-auth:active{transform:scale(.98);}
.btn-auth:disabled{opacity:.5;cursor:not-allowed;transform:none !important;}
.btn-auth-gold{background:var(--gold);box-shadow:0 4px 18px rgba(184,150,62,.22);}
.btn-auth-gold:hover{background:var(--gold-lt);box-shadow:0 8px 28px rgba(184,150,62,.32);}
.back-link{display:flex;align-items:center;gap:6px;margin-top:14px;font-size:12px;color:var(--muted);text-decoration:none;justify-content:center;transition:color var(--t);}
.back-link:hover{color:var(--gold-dk);}
.auth-footer{padding:15px 36px 18px;border-top:1px solid var(--smoke);background:var(--c-50);text-align:center;font-size:12px;color:var(--muted);}
.auth-footer a{color:var(--gold-dk);font-weight:600;text-decoration:none;transition:color var(--t);}
.auth-footer a:hover{color:var(--gold);}
.page-footer{position:relative;z-index:1;text-align:center;padding:16px;font-size:11px;color:rgba(255,255,255,.18);letter-spacing:.5px;}
.page-footer a{color:rgba(255,255,255,.3);text-decoration:none;}
.page-footer a:hover{color:var(--gold);}
.kzor-ripple{position:absolute;border-radius:50%;background:rgba(255,255,255,.2);transform:scale(0);animation:ripple .5s linear;pointer-events:none;}
@keyframes ripple{to{transform:scale(4);opacity:0}}

/* ═══ AUTH MODAL ═══ */
.auth-modal-overlay{position:fixed;inset:0;z-index:9999;background:rgba(28,26,22,.7);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);display:none;align-items:center;justify-content:center;padding:20px;}
.auth-modal-overlay.active{display:flex;}
.auth-modal-box{background:var(--white);border-radius:var(--r-lg);width:100%;max-width:380px;overflow:hidden;animation:modalIn .32s var(--spring) both;box-shadow:0 40px 90px rgba(0,0,0,.35);}
@keyframes modalIn{from{transform:translateY(24px) scale(.95);opacity:0}to{transform:translateY(0) scale(1);opacity:1}}
.auth-modal-strip{height:4px;width:100%;}
.auth-modal-body{padding:28px 28px 22px;text-align:center;}
.auth-modal-icon{font-size:42px;line-height:1;margin-bottom:14px;}
.auth-modal-title{font-size:16px;font-weight:700;color:var(--ink-dk);margin-bottom:8px;}
.auth-modal-msg{font-size:13px;color:var(--ink-lt);line-height:1.7;}
.auth-modal-list{margin:8px 0 0 18px;font-size:13px;color:var(--ink-lt);line-height:1.75;text-align:left;}
.auth-modal-footer{padding:0 28px 24px;display:flex;gap:8px;justify-content:center;}
.auth-modal-btn{padding:10px 32px;border:none;border-radius:var(--r-xs);font-size:13px;font-weight:600;font-family:var(--ff-body);cursor:pointer;color:var(--white);letter-spacing:.3px;transition:opacity .2s,transform .18s;}
.auth-modal-btn:hover{opacity:.88;transform:translateY(-1px);}
.auth-modal-btn-link{padding:10px 16px;border:none;background:transparent;font-size:13px;font-weight:500;font-family:var(--ff-body);cursor:pointer;color:var(--gold-dk);letter-spacing:.2px;text-decoration:none;transition:color var(--t);}
.auth-modal-btn-link:hover{color:var(--gold);}
@keyframes spin{to{transform:translateY(-50%) rotate(360deg)}}
.btn-loading{position:relative;pointer-events:none;}
.btn-loading::after{content:'';position:absolute;right:14px;top:50%;transform:translateY(-50%);width:14px;height:14px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite;}
@media(max-width:480px){.auth-header{padding:26px 22px 22px;}.auth-body{padding:22px 22px 18px;}.auth-footer{padding:13px 22px 16px;}.auth-card{border-radius:var(--r-md);}}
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
    <div class="auth-modal-footer" id="modalFooter">
      <button class="auth-modal-btn" id="modalBtn" onclick="closeModal()">OK, Mengerti</button>
    </div>
  </div>
</div>

<div class="auth-shell">
  <div class="auth-card">
    <div class="auth-header">
      <img src="/uploads/logo/logokzor.png" class="auth-logo" alt="K-ZOR"
           onerror="this.outerHTML='<div style=\'font-family:var(--ff-display);font-size:1.4rem;font-weight:600;color:var(--white);margin-bottom:16px\'>K-ZOR</div>'">
      <div class="auth-eyebrow">Pemulihan Akun</div>
      <h1 class="auth-title">Lupa <em>Password?</em></h1>
      <p class="auth-sub">Verifikasi identitas untuk mereset password</p>
    </div>

    <div class="auth-body">
      <div class="steps">
        <div class="step-item">
          <div class="step-circle active">1</div>
          <div class="step-label active">Verifikasi</div>
        </div>
        <div class="step-item">
          <div class="step-circle">2</div>
          <div class="step-label">Reset</div>
        </div>
        <div class="step-item">
          <div class="step-circle">3</div>
          <div class="step-label">Selesai</div>
        </div>
      </div>

      <div class="info-box">
        <i class="bi bi-shield-lock"></i>
        <div>Masukkan email dan nomor HP yang terdaftar di akun Anda untuk verifikasi kepemilikan.</div>
      </div>

      <form id="lupaForm" action="/lupa-password/process" method="post" onsubmit="return validateLupa(event)">
        <?= csrf_field() ?>

        <div class="field">
          <label class="field-label" for="fp-email">Email Terdaftar</label>
          <div class="field-wrap">
            <input class="field-input" id="fp-email" type="email" name="email"
                   placeholder="nama@email.com" autocomplete="email"
                   oninput="clearHint('email')"
                   value="<?= old('email') ?>">
            <i class="bi bi-envelope field-icon"></i>
          </div>
          <div class="field-hint err" id="hint-email"></div>
        </div>

        <div class="field" style="margin-bottom:22px">
          <label class="field-label" for="fp-hp">No. HP Terdaftar</label>
          <div class="field-wrap">
            <input class="field-input" id="fp-hp" type="tel" name="no_hp"
                   placeholder="08xxxxxxxxxx" autocomplete="tel"
                   oninput="clearHint('hp')"
                   value="<?= old('no_hp') ?>">
            <i class="bi bi-telephone field-icon"></i>
          </div>
          <div class="field-hint err" id="hint-hp"></div>
        </div>

        <button type="submit" class="btn-auth btn-auth-gold" id="lupaBtn">
          <i class="bi bi-shield-check"></i> Verifikasi & Lanjutkan
        </button>

        <a href="/login" class="back-link">
          <i class="bi bi-arrow-left"></i> Kembali ke halaman masuk
        </a>
      </form>
    </div>

    <div class="auth-footer">
      Ingat password? <a href="/login">Masuk sekarang</a>
    </div>
  </div>
</div>

<div class="page-footer">
  © <?= date('Y') ?> K-ZOR Interior &nbsp;·&nbsp; <a href="/shop">Kembali ke Toko</a>
</div>

<script>
/* ═══ MODAL ENGINE ═══ */
var _modalCfg = {
  error:   { strip:'#EF4444', icon:'❌', btnColor:'#EF4444', title:'Verifikasi Gagal' },
  success: { strip:'#22C55E', icon:'✅', btnColor:'#22C55E', title:'Terverifikasi' },
  warn:    { strip:'#F59E0B', icon:'⚠️', btnColor:'#F59E0B', title:'Perhatian' },
};
function showModal(type, msg, listItems, customTitle, extraLink) {
  var cfg = _modalCfg[type] || _modalCfg.error;
  document.getElementById('modalStrip').style.background  = cfg.strip;
  document.getElementById('modalIcon').textContent        = cfg.icon;
  document.getElementById('modalTitle').textContent       = customTitle || cfg.title;
  document.getElementById('modalBtn').style.background    = cfg.btnColor;
  var msgEl  = document.getElementById('modalMsg');
  var listEl = document.getElementById('modalList');
  var footer = document.getElementById('modalFooter');
  if (listItems && listItems.length) {
    msgEl.textContent    = msg || '';
    listEl.innerHTML     = listItems.map(function(i){return '<li>'+i+'</li>';}).join('');
    listEl.style.display = '';
  } else {
    msgEl.textContent    = msg || '';
    listEl.style.display = 'none';
  }
  // Extra link (misal: link ke register)
  var existing = footer.querySelector('.auth-modal-btn-link');
  if (existing) existing.remove();
  if (extraLink) {
    var a = document.createElement('a');
    a.className = 'auth-modal-btn-link';
    a.href = extraLink.href;
    a.textContent = extraLink.text;
    footer.appendChild(a);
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
  showModal('error',
    <?= json_encode(session()->getFlashdata('error')) ?>,
    [],
    'Data Tidak Cocok',
    {href:'/register', text:'Belum punya akun? Daftar'}
  );
});
<?php endif; ?>
<?php if (session()->getFlashdata('errors')): ?>
window.addEventListener('DOMContentLoaded',function(){
  showModal('error','Mohon perbaiki isian berikut:',<?= json_encode(array_values((array)session()->getFlashdata('errors'))) ?>);
});
<?php endif; ?>

/* ═══ HELPER ═══ */
function setHintError(inputId, fieldId, msg) {
  var el   = document.getElementById(inputId);
  var hint = document.getElementById('hint-' + fieldId);
  if (el)   { el.classList.add('field-error'); el.classList.remove('field-ok'); }
  if (hint) hint.textContent = msg;
}
function clearHint(id) {
  var inputMap = { email:'fp-email', hp:'fp-hp' };
  var el   = document.getElementById(inputMap[id] || 'fp-'+id);
  var hint = document.getElementById('hint-' + id);
  if (el)   { el.classList.remove('field-error','field-ok'); }
  if (hint) hint.textContent = '';
}

/* ═══ VALIDASI ═══ */
function validateLupa(e) {
  var errors = [];
  var email  = document.getElementById('fp-email');
  var hp     = document.getElementById('fp-hp');

  clearHint('email'); clearHint('hp');

  // Email
  if (!email.value.trim()) {
    setHintError('fp-email','email','Email wajib diisi');
    errors.push('Email wajib diisi');
  } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
    setHintError('fp-email','email','Format email tidak valid');
    errors.push('Format email tidak valid');
  } else {
    email.classList.add('field-ok');
  }

  // No HP
  if (!hp.value.trim()) {
    setHintError('fp-hp','hp','Nomor HP wajib diisi');
    errors.push('Nomor HP wajib diisi');
  } else if (!/^08[0-9]{7,12}$/.test(hp.value.trim())) {
    setHintError('fp-hp','hp','Format nomor HP tidak valid (contoh: 081234567890)');
    errors.push('Format nomor HP tidak valid');
  } else {
    hp.classList.add('field-ok');
  }

  if (errors.length) {
    e.preventDefault();
    showModal('error','Mohon perbaiki isian berikut:', errors, 'Periksa Data Anda');
    return false;
  }

  // Loading
  var btn = document.getElementById('lupaBtn');
  btn.classList.add('btn-loading');
  btn.disabled = true;
  btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Memverifikasi…';
  return true;
}

/* ═══ RIPPLE ═══ */
document.addEventListener('click', function(e) {
  var btn = e.target.closest('.btn-auth');
  if (!btn || btn.disabled) return;
  var r=btn.getBoundingClientRect(), sz=Math.max(r.width,r.height)*1.4;
  var rp=document.createElement('span'); rp.className='kzor-ripple';
  rp.style.cssText='width:'+sz+'px;height:'+sz+'px;left:'+(e.clientX-r.left-sz/2)+'px;top:'+(e.clientY-r.top-sz/2)+'px;';
  btn.appendChild(rp); rp.addEventListener('animationend',function(){rp.remove();});
});
</script>
</body>
</html>
