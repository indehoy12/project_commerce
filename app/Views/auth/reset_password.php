<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password — K-ZOR Interior</title>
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
.page-bg::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 60% 40% at 30% 60%,rgba(184,150,62,.07) 0%,transparent 60%),radial-gradient(ellipse 40% 60% at 70% 30%,rgba(184,150,62,.05) 0%,transparent 60%);}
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
.steps{display:flex;align-items:center;gap:0;margin-bottom:24px;}
.step-item{display:flex;flex-direction:column;align-items:center;flex:1;position:relative;}
.step-item:not(:last-child)::after{content:'';position:absolute;top:12px;left:calc(50% + 14px);right:calc(-50% + 14px);height:1px;background:var(--smoke);}
.step-circle{width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;border:1px solid var(--smoke);background:var(--c-50);color:var(--muted);margin-bottom:5px;transition:all var(--t);}
.step-circle.done{background:var(--gold);border-color:var(--gold);color:var(--white);}
.step-circle.active{background:var(--ink-dk);border-color:var(--ink-dk);color:var(--white);}
.step-label{font-size:9px;text-transform:uppercase;letter-spacing:1px;color:var(--muted);font-weight:600;}
.step-label.done{color:var(--gold-dk);}
.step-label.active{color:var(--ink-dk);}
.verified-badge{display:flex;align-items:center;gap:10px;background:var(--gold-pale);border:1px solid rgba(184,150,62,.25);border-radius:var(--r-xs);padding:11px 14px;margin-bottom:20px;font-size:12px;color:var(--ink-lt);}
.verified-badge i{color:var(--gold-dk);font-size:14px;flex-shrink:0;}
.field{margin-bottom:16px;}
.field-label{display:block;font-size:11px;font-weight:600;letter-spacing:.8px;text-transform:uppercase;color:var(--ink-lt);margin-bottom:7px;}
.field-wrap{position:relative;}
.field-input{width:100%;border:1px solid var(--smoke);border-radius:var(--r-xs);background:var(--c-50);color:var(--ink);padding:11px 40px 11px 13px;font-size:13px;font-family:var(--ff-body);transition:border-color var(--t),box-shadow var(--t),background var(--t);outline:none;}
.field-input:focus{border-color:var(--gold);background:var(--white);box-shadow:0 0 0 3px rgba(184,150,62,.1);}
.field-input::placeholder{color:var(--muted);}
.field-input.field-error{border-color:#FCA5A5;background:#FFF5F5;}
.field-input.field-ok{border-color:#86EFAC;background:var(--white);}
.field-toggle{position:absolute;right:11px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--muted);cursor:pointer;font-size:13px;padding:2px 3px;transition:color var(--t);}
.field-toggle:hover{color:var(--gold);}
.field-hint{font-size:10px;margin-top:5px;letter-spacing:.2px;}
.field-hint.err{color:#C62828;}
.field-hint.ok{color:#166534;}
.pass-strength{margin-top:7px;display:flex;gap:3px;align-items:center;}
.ps-bar{flex:1;height:2px;border-radius:2px;background:var(--smoke);transition:background .3s;}
.ps-label{font-size:10px;color:var(--muted);min-width:40px;text-align:right;transition:color .3s;}
.token-timer{display:flex;align-items:center;gap:7px;font-size:11px;color:var(--muted);margin-bottom:18px;background:var(--c-50);border:1px solid var(--smoke);border-radius:var(--r-xs);padding:9px 13px;}
.token-timer i{font-size:13px;color:var(--gold);}
#timerVal{font-weight:700;color:var(--ink-dk);font-variant-numeric:tabular-nums;}
#timerVal.urgent{color:#C62828;}
.btn-auth{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;padding:12px 20px;background:var(--ink-dk);color:var(--white);border:none;border-radius:var(--r-xs);font-size:13px;font-weight:600;font-family:var(--ff-body);letter-spacing:.4px;cursor:pointer;transition:background var(--t),transform var(--t),box-shadow var(--t);position:relative;overflow:hidden;}
.btn-auth:hover{background:var(--c-800);transform:translateY(-2px);box-shadow:var(--sh-md);}
.btn-auth:active{transform:scale(.98);}
.btn-auth:disabled{opacity:.4;cursor:not-allowed;transform:none !important;}
.btn-auth-gold{background:var(--gold);box-shadow:0 4px 18px rgba(184,150,62,.22);}
.btn-auth-gold:hover{background:var(--gold-lt);box-shadow:0 8px 28px rgba(184,150,62,.32);}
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
@keyframes spin{to{transform:translateY(-50%) rotate(360deg)}}
.btn-loading{position:relative;pointer-events:none;}
.btn-loading::after{content:'';position:absolute;right:14px;top:50%;transform:translateY(-50%);width:14px;height:14px;border:2px solid rgba(255,255,255,.3);border-top-color:#fff;border-radius:50%;animation:spin .7s linear infinite;}
@media(max-width:480px){.auth-header{padding:26px 22px 22px;}.auth-body{padding:22px 22px 18px;}.auth-footer{padding:13px 22px 16px;}.auth-card{border-radius:var(--r-md);}}
</style>
</head>
<body>
<div class="page-bg"><div class="page-bg-lines"></div></div>

<!-- ═══ MODAL ═══ -->
<div class="auth-modal-overlay" id="authModal" onclick="if(event.target===this&&!_modalPersist)closeModal()">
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
  <div class="auth-card" id="mainCard">
    <div class="auth-header">
      <img src="/uploads/logo/logokzor.png" class="auth-logo" alt="K-ZOR"
           onerror="this.outerHTML='<div style=\'font-family:var(--ff-display);font-size:1.4rem;font-weight:600;color:var(--white);margin-bottom:16px\'>K-ZOR</div>'">
      <div class="auth-eyebrow">Keamanan Akun</div>
      <h1 class="auth-title">Password <em>Baru</em></h1>
      <p class="auth-sub">Buat password yang kuat dan mudah diingat</p>
    </div>

    <div class="auth-body">
      <div class="steps">
        <div class="step-item">
          <div class="step-circle done"><i class="bi bi-check" style="font-size:11px"></i></div>
          <div class="step-label done">Verifikasi</div>
        </div>
        <div class="step-item">
          <div class="step-circle active">2</div>
          <div class="step-label active">Reset</div>
        </div>
        <div class="step-item">
          <div class="step-circle">3</div>
          <div class="step-label">Selesai</div>
        </div>
      </div>

      <div class="verified-badge">
        <i class="bi bi-patch-check-fill"></i>
        <div>Identitas terverifikasi. Silakan buat password baru untuk akun Anda.</div>
      </div>

      <div class="token-timer">
        <i class="bi bi-clock"></i>
        <span>Token berlaku: <strong id="timerVal">30:00</strong></span>
      </div>

      <form id="resetForm" action="/reset-password/process" method="post" onsubmit="return validateReset(event)">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= esc($token) ?>">

        <div class="field">
          <label class="field-label" for="rp-pass">Password Baru</label>
          <div class="field-wrap">
            <input class="field-input" id="rp-pass" type="password" name="password"
                   placeholder="Minimal 6 karakter" autocomplete="new-password"
                   oninput="checkStrength(this.value);clearHint('pass');checkMatch()"
                   style="padding-right:40px">
            <button type="button" class="field-toggle" onclick="togglePass('rp-pass',this)">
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

        <div class="field" style="margin-bottom:22px">
          <label class="field-label" for="rp-confirm">Konfirmasi Password</label>
          <div class="field-wrap">
            <input class="field-input" id="rp-confirm" type="password" name="konfirmasi_password"
                   placeholder="Ulangi password baru" autocomplete="new-password"
                   oninput="checkMatch();clearHint('confirm')"
                   style="padding-right:40px">
            <button type="button" class="field-toggle" onclick="togglePass('rp-confirm',this)">
              <i class="bi bi-eye"></i>
            </button>
          </div>
          <div class="field-hint" id="hint-confirm"></div>
        </div>

        <button type="submit" class="btn-auth btn-auth-gold" id="submitBtn">
          <i class="bi bi-check-circle"></i> Simpan Password Baru
        </button>
      </form>
    </div>

    <div class="auth-footer">
      Token berlaku <strong>30 menit</strong> sejak verifikasi &nbsp;·&nbsp; <a href="/login">Kembali</a>
    </div>
  </div>
</div>

<div class="page-footer">
  © <?= date('Y') ?> K-ZOR Interior &nbsp;·&nbsp; <a href="/shop">Kembali ke Toko</a>
</div>

<script>
var _modalPersist = false;

/* ═══ MODAL ENGINE ═══ */
var _modalCfg = {
  error:   { strip:'#EF4444', icon:'❌', btnColor:'#EF4444', title:'Reset Gagal' },
  success: { strip:'#22C55E', icon:'✅', btnColor:'#22C55E', title:'Password Diperbarui!' },
  warn:    { strip:'#F59E0B', icon:'⚠️', btnColor:'#F59E0B', title:'Perhatian' },
  expired: { strip:'#6B7280', icon:'⏰', btnColor:'#6B7280', title:'Token Kedaluwarsa' },
};
function showModal(type, msg, listItems, customTitle, btnAction, persist) {
  var cfg = _modalCfg[type] || _modalCfg.error;
  _modalPersist = !!persist;
  document.getElementById('modalStrip').style.background  = cfg.strip;
  document.getElementById('modalIcon').textContent        = cfg.icon;
  document.getElementById('modalTitle').textContent       = customTitle || cfg.title;
  var btn = document.getElementById('modalBtn');
  btn.style.background = cfg.btnColor;
  btn.textContent = 'OK, Mengerti';
  btn.onclick = btnAction || closeModal;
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
  if (_modalPersist) return;
  document.getElementById('authModal').classList.remove('active');
  document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e){ if(e.key==='Escape'&&!_modalPersist) closeModal(); });

/* Flash dari server */
<?php if (session()->getFlashdata('error')): ?>
window.addEventListener('DOMContentLoaded',function(){
  showModal('error', <?= json_encode(session()->getFlashdata('error')) ?>);
});
<?php endif; ?>
<?php if (session()->getFlashdata('errors')): ?>
window.addEventListener('DOMContentLoaded',function(){
  showModal('error','Mohon perbaiki isian:',<?= json_encode(array_values((array)session()->getFlashdata('errors'))) ?>);
});
<?php endif; ?>

/* ═══ HELPER ═══ */
function setHintError(inputId, hintId, msg) {
  var el   = document.getElementById(inputId);
  var hint = document.getElementById('hint-' + hintId);
  if (el)   { el.classList.add('field-error'); el.classList.remove('field-ok'); }
  if (hint) hint.textContent = msg;
}
function clearHint(id) {
  var inputMap = { pass:'rp-pass', confirm:'rp-confirm' };
  var el   = document.getElementById(inputMap[id] || 'rp-'+id);
  var hint = document.getElementById('hint-' + id);
  if (el)   { el.classList.remove('field-error','field-ok'); }
  if (hint) { hint.textContent=''; hint.className='field-hint'; }
}

/* ═══ STRENGTH ═══ */
function checkStrength(val) {
  var levels=[{c:'var(--smoke)',t:''},{c:'#FCA5A5',t:'Lemah'},{c:'#FCD34D',t:'Sedang'},{c:'#86EFAC',t:'Kuat'}];
  var score=0;
  if(val.length>=6)score++;
  if(val.length>=10)score++;
  if(/[A-Z]/.test(val)||/\d/.test(val)||/[^a-zA-Z0-9]/.test(val))score++;
  ['sb1','sb2','sb3'].forEach(function(id,i){
    document.getElementById(id).style.background=i<score?levels[score].c:'var(--smoke)';
  });
  var lbl=document.getElementById('sbLabel');
  lbl.textContent=val.length?levels[score].t:'';
  lbl.style.color=levels[score].c;
}

/* ═══ MATCH ═══ */
function checkMatch() {
  var p1   = document.getElementById('rp-pass').value;
  var p2   = document.getElementById('rp-confirm').value;
  var hint = document.getElementById('hint-confirm');
  var el   = document.getElementById('rp-confirm');
  if (!p2) { hint.textContent=''; hint.className='field-hint'; el.className='field-input'; return; }
  if (p1===p2) {
    hint.className='field-hint ok'; hint.textContent='✓ Password cocok';
    el.classList.add('field-ok'); el.classList.remove('field-error');
  } else {
    hint.className='field-hint err'; hint.textContent='✗ Password tidak cocok';
    el.classList.add('field-error'); el.classList.remove('field-ok');
  }
}

/* ═══ VALIDASI RESET ═══ */
function validateReset(e) {
  var errors  = [];
  var pass    = document.getElementById('rp-pass');
  var confirm = document.getElementById('rp-confirm');

  clearHint('pass'); clearHint('confirm');

  // Password kosong
  if (!pass.value) {
    setHintError('rp-pass','pass','Password baru wajib diisi');
    errors.push('Password baru wajib diisi');
  } else if (pass.value.length < 6) {
    setHintError('rp-pass','pass','Password minimal 6 karakter');
    errors.push('Password minimal 6 karakter');
  } else if (pass.value.length > 72) {
    setHintError('rp-pass','pass','Password maksimal 72 karakter');
    errors.push('Password maksimal 72 karakter');
  } else {
    pass.classList.add('field-ok');
  }

  // Konfirmasi kosong
  if (!confirm.value) {
    setHintError('rp-confirm','confirm','Konfirmasi password wajib diisi');
    errors.push('Konfirmasi password wajib diisi');
  } else if (pass.value !== confirm.value) {
    setHintError('rp-confirm','confirm','Password dan konfirmasi tidak cocok');
    errors.push('Password baru dan konfirmasi tidak cocok');
  } else if (!errors.length) {
    confirm.classList.add('field-ok');
  }

  if (errors.length) {
    e.preventDefault();
    showModal('error','Mohon perbaiki isian berikut:', errors, 'Periksa Password Anda');
    return false;
  }

  // Loading
  var btn = document.getElementById('submitBtn');
  btn.classList.add('btn-loading');
  btn.disabled = true;
  btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Menyimpan…';
  return true;
}

/* ═══ TIMER — 30 menit countdown ═══ */
(function(){
  var end = Date.now() + 30 * 60 * 1000;
  var el  = document.getElementById('timerVal');
  var btn = document.getElementById('submitBtn');
  function tick() {
    var rem = Math.max(0, end - Date.now());
    var m   = Math.floor(rem / 60000);
    var s   = Math.floor((rem % 60000) / 1000);
    el.textContent = ('0'+m).slice(-2) + ':' + ('0'+s).slice(-2);
    if (rem < 5*60*1000) el.classList.add('urgent');
    if (rem > 0) {
      setTimeout(tick, 1000);
    } else {
      el.textContent = 'Kedaluwarsa';
      btn.disabled = true;
      // Tampilkan modal expired, tidak bisa ditutup — harus redirect
      showModal('expired',
        'Token reset password Anda telah kedaluwarsa. Silakan ulangi proses lupa password.',
        [],
        'Token Kedaluwarsa',
        function(){ window.location.href = '/lupa-password'; },
        true // persist — tidak bisa ditutup sembarang
      );
      document.getElementById('modalBtn').textContent = 'Ulangi Proses';
    }
  }
  tick();
})();

/* ═══ TOGGLE PASSWORD ═══ */
function togglePass(inputId, btn) {
  var input = document.getElementById(inputId);
  var icon  = btn.querySelector('i');
  input.type = input.type === 'password' ? 'text' : 'password';
  icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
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
