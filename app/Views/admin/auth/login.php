<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin Login' ?> - K-ZOR Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Fraunces:ital,wght@0,700;0,900;1,700&display=swap" rel="stylesheet">
    <style>
        /* ═══════════════════════════════════════
           CSS Variables — selaras dengan admin layout & dashboard
        ═══════════════════════════════════════ */
        :root {
            --gold:        #B8963E;
            --gold-lt:     #D4AE6A;
            --gold-dk:     #8C6D24;
            --gold-pale:   #F9F3E6;
            --ink-dk:      #1A1814;
            --ink:         #2C2418;
            --ink-lt:      #4A3F33;
            --white:       #FFFFFF;
            --smoke:       #EBEBEB;
            --stone:       #D5CABB;
            --muted:       #7C6E5D;
            --c-50:        #FAFAF9;
            --c-100:       #F4F3F0;
            --ff-display:  'Fraunces', Georgia, serif;
            --ff-body:     'Plus Jakarta Sans', sans-serif;
            --r-xs:  6px;
            --r-sm:  10px;
            --r-md:  14px;
            --r-lg:  20px;
            --r-xl:  28px;
            --sh-sm: 0 2px 8px rgba(26,24,20,.07);
            --sh-md: 0 6px 24px rgba(26,24,20,.12);
            --sh-lg: 0 16px 48px rgba(26,24,20,.18);
            --t:     .2s ease;
            --ease:  cubic-bezier(.25,.46,.45,.94);
            --spring: cubic-bezier(.34,1.56,.64,1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background: var(--c-100);
            font-family: var(--ff-body);
            display: flex;
            flex-direction: column;
        }

        /* ══════════════════════════════════
           TOP NAVBAR
        ══════════════════════════════════ */
        .top-navbar {
            background: rgba(255,255,250,0.96);
            backdrop-filter: blur(20px);
            padding: 10px 24px;
            border-bottom: 1px solid rgba(184,150,62,.25);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--sh-sm);
        }

        .brand-link {
            font-family: var(--ff-display);
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--ink-dk);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .brand-link img { height: 34px; width: auto; }
        .brand-link .brand-accent { color: var(--gold); }

        .nav-badge {
            font-size: 11px;
            font-weight: 600;
            color: var(--muted);
            background: var(--gold-pale);
            border: 1px solid rgba(184,150,62,.3);
            border-radius: 20px;
            padding: 4px 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .nav-badge i { color: var(--gold-dk); }

        /* ══════════════════════════════════
           LAYOUT WRAPPER
        ══════════════════════════════════ */
        .login-wrapper {
            flex: 1;
            display: flex;
            min-height: calc(100vh - 56px);
        }

        /* ══════════════════════════════════
           LEFT PANEL — dark sidebar (selaras admin layout)
        ══════════════════════════════════ */
        .panel-left {
            width: 400px;
            flex-shrink: 0;
            background: var(--ink-dk);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        /* Decorative orbs */
        .panel-left::before {
            content: '';
            position: absolute;
            width: 350px; height: 350px; border-radius: 50%;
            background: radial-gradient(circle, rgba(184,150,62,.10) 0%, transparent 70%);
            top: -100px; right: -80px;
            pointer-events: none;
        }
        .panel-left::after {
            content: '';
            position: absolute;
            width: 220px; height: 220px; border-radius: 50%;
            background: radial-gradient(circle, rgba(212,174,106,.07) 0%, transparent 65%);
            bottom: -50px; left: -40px;
            pointer-events: none;
        }
        .panel-left > * { position: relative; z-index: 1; }

        /* Gold divider strip */
        .panel-gold-strip {
            width: 32px; height: 3px;
            background: linear-gradient(90deg, var(--gold), var(--gold-lt));
            border-radius: 2px;
            margin-bottom: 20px;
        }

        .panel-brand {
            font-family: var(--ff-display);
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--white);
        }
        .panel-brand .brand-accent { color: var(--gold-lt); }
        .panel-brand small {
            display: block;
            font-family: var(--ff-body);
            font-size: 11px;
            color: rgba(255,255,255,.3);
            font-weight: 400;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .panel-tagline h2 {
            font-family: var(--ff-display);
            font-size: 1.9rem;
            font-weight: 700;
            color: var(--white);
            line-height: 1.2;
            margin-bottom: 14px;
        }
        .panel-tagline h2 em {
            color: var(--gold-lt);
            font-style: normal;
        }
        .panel-tagline p {
            color: rgba(255,255,255,.4);
            font-size: .875rem;
            line-height: 1.7;
        }

        .panel-features {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: 28px;
        }
        .panel-feature {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: var(--r-sm);
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.06);
            color: rgba(255,255,255,.6);
            font-size: 12.5px;
            font-weight: 500;
            transition: background var(--t), border-color var(--t);
        }
        .panel-feature:hover {
            background: rgba(255,255,255,.08);
            border-color: rgba(184,150,62,.2);
        }
        .panel-feature i { color: var(--gold); width: 16px; font-size: 14px; }

        .panel-footer {
            font-size: 11px;
            color: rgba(255,255,255,.2);
            letter-spacing: .5px;
        }

        /* ══════════════════════════════════
           RIGHT PANEL
        ══════════════════════════════════ */
        .panel-right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
            background: var(--c-100);
        }

        /* ══════════════════════════════════
           LOGIN CARD
        ══════════════════════════════════ */
        .login-card {
            background: var(--white);
            border-radius: var(--r-xl);
            border: 1px solid var(--smoke);
            box-shadow: var(--sh-lg);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            animation: cardReveal .45s var(--ease) both;
        }
        @keyframes cardReveal {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .login-card-header {
            background: var(--ink-dk);
            padding: 26px 30px;
            position: relative;
            overflow: hidden;
        }
        .login-card-header::before {
            content: '';
            position: absolute;
            width: 200px; height: 200px; border-radius: 50%;
            background: radial-gradient(circle, rgba(184,150,62,.12) 0%, transparent 70%);
            top: -80px; right: -60px;
            pointer-events: none;
        }
        .lch-inner { position: relative; z-index: 1; display: flex; align-items: center; gap: 14px; }
        .lch-icon {
            width: 48px; height: 48px;
            background: rgba(184,150,62,.15);
            border: 1px solid rgba(184,150,62,.3);
            border-radius: var(--r-md);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; color: var(--gold-lt);
            flex-shrink: 0;
        }
        .lch-title {
            font-family: var(--ff-display);
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 3px;
        }
        .lch-sub {
            font-size: 11.5px;
            color: rgba(255,255,255,.4);
            display: flex; align-items: center; gap: 6px;
        }
        .status-dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: #22C55E;
            box-shadow: 0 0 6px #22C55E;
            animation: blink 2s infinite;
            display: inline-block;
        }
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50%       { opacity: .2; }
        }

        /* Gold accent bar below header */
        .lch-gold-bar {
            height: 2px;
            background: linear-gradient(90deg, var(--gold), var(--gold-lt), transparent);
        }

        .login-card-body { padding: 28px 30px; }

        /* Form elements */
        .field-label {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 7px;
        }
        .field-wrap {
            position: relative;
        }
        .field-icon {
            position: absolute;
            left: 13px; top: 50%;
            transform: translateY(-50%);
            color: var(--stone);
            font-size: 15px;
            pointer-events: none;
            transition: color var(--t);
        }
        .field-input {
            width: 100%;
            padding: 11px 42px 11px 40px;
            border: 1.5px solid var(--smoke);
            border-radius: var(--r-md);
            font-family: var(--ff-body);
            font-size: 13.5px;
            color: var(--ink);
            background: var(--white);
            transition: border-color var(--t), box-shadow var(--t);
            outline: none;
        }
        .field-input::placeholder { color: var(--stone); }
        .field-input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(184,150,62,.12);
        }
        .field-input:focus ~ .field-icon,
        .field-wrap:focus-within .field-icon {
            color: var(--gold);
        }
        .field-toggle {
            position: absolute;
            right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            color: var(--stone); cursor: pointer;
            font-size: 15px; padding: 2px;
            transition: color var(--t);
        }
        .field-toggle:hover { color: var(--gold); }

        /* Remember me */
        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
        }
        .remember-check {
            width: 16px; height: 16px;
            accent-color: var(--gold-dk);
            cursor: pointer;
        }
        .remember-label {
            font-size: 12.5px;
            color: var(--muted);
            cursor: pointer;
            user-select: none;
        }

        /* Submit Button */
        .btn-login {
            width: 100%;
            padding: 13px;
            background: var(--ink-dk);
            color: var(--white);
            border: none;
            border-radius: var(--r-md);
            font-family: var(--ff-body);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            transition: background var(--t), box-shadow var(--t), transform var(--t);
            position: relative; overflow: hidden;
        }
        .btn-login::before {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(184,150,62,.18), transparent);
            opacity: 0;
            transition: opacity var(--t);
        }
        .btn-login:hover { background: var(--ink); box-shadow: var(--sh-md); transform: translateY(-2px); }
        .btn-login:hover::before { opacity: 1; }
        .btn-login:active { transform: scale(.98); }
        .btn-login .gold-arrow { color: var(--gold-lt); }

        /* Loading state */
        .btn-login.loading { pointer-events: none; opacity: .8; }
        .btn-spinner {
            width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,.3);
            border-top-color: var(--white);
            border-radius: 50%;
            animation: spin .6s linear infinite;
            display: none;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .btn-login.loading .btn-spinner { display: block; }
        .btn-login.loading .btn-text   { display: none; }

        .login-card-footer {
            padding: 14px 30px;
            background: var(--c-50);
            border-top: 1px solid var(--smoke);
            text-align: center;
            font-size: 12.5px;
            color: var(--muted);
        }
        .login-card-footer a {
            color: var(--gold-dk);
            font-weight: 600;
            text-decoration: none;
        }
        .login-card-footer a:hover { text-decoration: underline; }

        /* ══════════════════════════════════
           MODAL — menggantikan semua alert
        ══════════════════════════════════ */
        .kzor-modal-backdrop {
            position: fixed; inset: 0;
            background: rgba(26,24,20,.6);
            backdrop-filter: blur(4px);
            z-index: 9000;
            display: none; align-items: center; justify-content: center;
            padding: 20px;
            animation: backdropIn .2s ease;
        }
        @keyframes backdropIn { from{opacity:0} to{opacity:1} }
        .kzor-modal-backdrop.show { display: flex; }

        .kzor-modal {
            background: var(--white);
            border-radius: var(--r-xl);
            box-shadow: var(--sh-lg);
            width: 100%; max-width: 400px;
            overflow: hidden;
            animation: modalIn .3s var(--spring);
        }
        @keyframes modalIn {
            from { opacity: 0; transform: scale(.9) translateY(10px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }

        .kzor-modal-header {
            padding: 22px 24px 18px;
            display: flex; align-items: flex-start; gap: 14px;
        }
        .kzor-modal-icon {
            width: 46px; height: 46px; border-radius: var(--r-md);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; flex-shrink: 0;
        }
        .kzor-modal-icon.error   { background: #FEF2F2; color: #C62828; }
        .kzor-modal-icon.success { background: #F0FDF4; color: #15803D; }
        .kzor-modal-icon.warning { background: var(--gold-pale); color: var(--gold-dk); }

        .kzor-modal-title {
            font-family: var(--ff-display);
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--ink-dk);
            margin-bottom: 5px;
        }
        .kzor-modal-message {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.6;
        }
        .kzor-modal-message ul {
            margin: 6px 0 0;
            padding-left: 16px;
        }
        .kzor-modal-message ul li { margin-bottom: 3px; }

        /* Gold divider */
        .kzor-modal-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--smoke), transparent);
            margin: 0 24px;
        }

        .kzor-modal-footer {
            padding: 16px 24px;
            display: flex; justify-content: flex-end;
        }
        .btn-modal-close {
            padding: 9px 22px;
            background: var(--ink-dk);
            color: var(--white);
            border: none;
            border-radius: var(--r-sm);
            font-family: var(--ff-body);
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            display: flex; align-items: center; gap: 6px;
            transition: background var(--t), transform var(--t);
        }
        .btn-modal-close:hover { background: var(--ink); transform: translateY(-1px); }
        .btn-modal-close .btn-icon-gold { color: var(--gold-lt); }

        /* Accent bar on modal top */
        .kzor-modal-accent {
            height: 3px;
        }
        .kzor-modal-accent.error   { background: linear-gradient(90deg, #EF4444, #F87171); }
        .kzor-modal-accent.success { background: linear-gradient(90deg, #22C55E, #4ADE80); }
        .kzor-modal-accent.warning { background: linear-gradient(90deg, var(--gold), var(--gold-lt)); }

        /* Field error highlight */
        .field-input.is-invalid {
            border-color: #EF4444;
            box-shadow: 0 0 0 3px rgba(239,68,68,.1);
        }

        /* ══════════════════════════════════
           RESPONSIVE
        ══════════════════════════════════ */
        @media (max-width: 991px) {
            .panel-left { width: 320px; padding: 2.5rem 2rem; }
            .panel-tagline h2 { font-size: 1.6rem; }
        }
        @media (max-width: 767px) {
            .panel-left { display: none; }
            .panel-right { padding: 1.5rem; background: var(--c-100); }
        }
        @media (max-width: 480px) {
            .panel-right { padding: 1rem; }
            .login-card-body { padding: 22px 20px; }
            .login-card-header { padding: 20px; }
            .login-card-footer { padding: 12px 20px; }
        }
    </style>
</head>
<body>

<!-- ════════ TOP NAVBAR ════════ -->
<div class="top-navbar">
    <a href="/shop" class="brand-link">
        <img src="/uploads/logo/logokzor.png" alt="K-ZOR" onerror="this.style.display='none'">
        K-ZOR<span class="brand-accent"> Admin</span>
    </a>
    <div class="nav-badge">
        <i class="bi bi-shield-lock-fill"></i>
        Area Terbatas
    </div>
</div>

<div class="login-wrapper">

    <!-- ════════ LEFT PANEL ════════ -->
    <div class="panel-left">
        <div>
            <div class="panel-brand">
                K-ZOR<span class="brand-accent"> Panel</span>
                <small>Sistem Manajemen Toko</small>
            </div>
        </div>

        <div class="panel-tagline">
            <div class="panel-gold-strip"></div>
            <h2>Kelola<br><em>Seluruh Toko</em><br>dari Satu Tempat</h2>
            <p>Akses penuh ke produk, pesanan, kategori, promo, dan laporan penjualan interior premium K-ZOR.</p>

            <div class="panel-features">
                <div class="panel-feature">
                    <i class="bi bi-speedometer2"></i> Dashboard & Statistik Real-time
                </div>
                <div class="panel-feature">
                    <i class="bi bi-box-seam"></i> Kelola Produk & Varian
                </div>
                <div class="panel-feature">
                    <i class="bi bi-receipt"></i> Manajemen Order & Refund
                </div>
                <div class="panel-feature">
                    <i class="bi bi-megaphone"></i> Promo & Diskon
                </div>
                <div class="panel-feature">
                    <i class="bi bi-graph-up"></i> Laporan Penjualan
                </div>
            </div>
        </div>

        <div class="panel-footer">© <?= date('Y') ?> K-ZOR Interior · Admin Panel v1.0</div>
    </div>

    <!-- ════════ RIGHT PANEL ════════ -->
    <div class="panel-right">
        <div class="login-card">

            <!-- Header -->
            <div class="login-card-header">
                <div class="lch-inner">
                    <div class="lch-icon">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <div>
                        <div class="lch-title">Admin Sign In</div>
                        <div class="lch-sub">
                            <span class="status-dot"></span>
                            Sistem aktif · Akses terbatas
                        </div>
                    </div>
                </div>
            </div>
            <div class="lch-gold-bar"></div>

            <!-- Body -->
            <div class="login-card-body">
                <form action="/admin/login/process" method="post" id="loginForm" novalidate>
                    <?= csrf_field() ?>

                    <!-- Email -->
                    <div class="mb-4">
                        <label class="field-label" for="inputEmail">Alamat Email</label>
                        <div class="field-wrap">
                            <i class="bi bi-envelope field-icon"></i>
                            <input
                                type="email"
                                id="inputEmail"
                                name="email"
                                class="field-input"
                                placeholder="admin@k-zor.com"
                                value="<?= old('email') ?>"
                                autocomplete="email"
                            >
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label class="field-label" for="inputPassword">Password</label>
                        <div class="field-wrap">
                            <i class="bi bi-lock field-icon"></i>
                            <input
                                type="password"
                                id="inputPassword"
                                name="password"
                                class="field-input"
                                placeholder="••••••••"
                                autocomplete="current-password"
                            >
                            <button type="button" class="field-toggle" onclick="togglePassword()" aria-label="Toggle password">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember -->
                    <div class="remember-row">
                        <input type="checkbox" id="rememberMe" name="remember" class="remember-check" value="1">
                        <label for="rememberMe" class="remember-label">Ingat saya di perangkat ini</label>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn-login" id="btnLogin">
                        <span class="btn-text">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Masuk ke Panel
                            <span class="gold-arrow">→</span>
                        </span>
                        <div class="btn-spinner"></div>
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="login-card-footer">
                <a href="/shop"><i class="bi bi-shop me-1"></i>Kembali ke toko</a>
            </div>

        </div>
    </div>
</div>

<!-- ════════════════════════════════
     MODAL — menggantikan semua alert
════════════════════════════════ -->
<div class="kzor-modal-backdrop" id="kzorModalBackdrop">
    <div class="kzor-modal" id="kzorModal" role="dialog" aria-modal="true" aria-labelledby="kzorModalTitle">
        <div class="kzor-modal-accent" id="kzorModalAccent"></div>
        <div class="kzor-modal-header">
            <div class="kzor-modal-icon" id="kzorModalIcon">
                <i id="kzorModalIconI"></i>
            </div>
            <div>
                <div class="kzor-modal-title" id="kzorModalTitle"></div>
                <div class="kzor-modal-message" id="kzorModalMessage"></div>
            </div>
        </div>
        <div class="kzor-modal-divider"></div>
        <div class="kzor-modal-footer">
            <button class="btn-modal-close" id="kzorModalCloseBtn" onclick="closeKzorModal()">
                OK <span class="btn-icon-gold">✓</span>
            </button>
        </div>
    </div>
</div>

<script>
/* ═══════════════════════════════════════
   MODAL SYSTEM
═══════════════════════════════════════ */
function showKzorModal(type, title, message) {
    const backdrop = document.getElementById('kzorModalBackdrop');
    const accent   = document.getElementById('kzorModalAccent');
    const icon     = document.getElementById('kzorModalIcon');
    const iconI    = document.getElementById('kzorModalIconI');
    const titleEl  = document.getElementById('kzorModalTitle');
    const msgEl    = document.getElementById('kzorModalMessage');

    const config = {
        error:   { icon: 'bi bi-exclamation-circle-fill', label: title || 'Terjadi Kesalahan' },
        success: { icon: 'bi bi-check-circle-fill',       label: title || 'Berhasil'          },
        warning: { icon: 'bi bi-exclamation-triangle-fill', label: title || 'Perhatian'       },
    };

    const c = config[type] || config.error;

    accent.className = 'kzor-modal-accent ' + type;
    icon.className   = 'kzor-modal-icon '   + type;
    iconI.className  = c.icon;
    titleEl.textContent = c.label;
    msgEl.innerHTML  = message;

    backdrop.classList.add('show');

    // Focus modal close button for accessibility
    setTimeout(() => document.getElementById('kzorModalCloseBtn').focus(), 50);
}

function closeKzorModal() {
    const backdrop = document.getElementById('kzorModalBackdrop');
    backdrop.classList.remove('show');
}

// Close on backdrop click
document.getElementById('kzorModalBackdrop').addEventListener('click', function(e) {
    if (e.target === this) closeKzorModal();
});

// Close on Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeKzorModal();
});

/* ═══════════════════════════════════════
   PHP FLASH → MODAL (CI4 flashdata)
═══════════════════════════════════════ */
<?php if (session()->getFlashdata('error')): ?>
window.addEventListener('DOMContentLoaded', function () {
    showKzorModal('error', 'Login Gagal', <?= json_encode(session()->getFlashdata('error')) ?>);
});
<?php endif; ?>

<?php if (session()->getFlashdata('success')): ?>
window.addEventListener('DOMContentLoaded', function () {
    showKzorModal('success', 'Berhasil', <?= json_encode(session()->getFlashdata('success')) ?>);
});
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
window.addEventListener('DOMContentLoaded', function () {
    const errs = <?= json_encode(session()->getFlashdata('errors')) ?>;
    let html = '<ul>';
    if (Array.isArray(errs)) {
        errs.forEach(function(e) { html += '<li>' + e + '</li>'; });
    } else {
        Object.values(errs).forEach(function(e) { html += '<li>' + e + '</li>'; });
    }
    html += '</ul>';
    showKzorModal('error', 'Validasi Gagal', html);
});
<?php endif; ?>

/* ═══════════════════════════════════════
   CLIENT-SIDE VALIDATION (sebelum submit)
═══════════════════════════════════════ */
document.getElementById('loginForm').addEventListener('submit', function(e) {
    const email    = document.getElementById('inputEmail');
    const password = document.getElementById('inputPassword');
    const errors   = [];

    // Reset state
    email.classList.remove('is-invalid');
    password.classList.remove('is-invalid');

    // Validasi email
    if (!email.value.trim()) {
        errors.push('Email tidak boleh kosong.');
        email.classList.add('is-invalid');
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
        errors.push('Format email tidak valid.');
        email.classList.add('is-invalid');
    }

    // Validasi password
    if (!password.value) {
        errors.push('Password tidak boleh kosong.');
        password.classList.add('is-invalid');
    } else if (password.value.length < 6) {
        errors.push('Password minimal 6 karakter.');
        password.classList.add('is-invalid');
    }

    if (errors.length > 0) {
        e.preventDefault();
        let html = '<ul>';
        errors.forEach(function(err) { html += '<li>' + err + '</li>'; });
        html += '</ul>';
        showKzorModal('error', 'Validasi Gagal', html);
        return;
    }

    // Loading state
    const btn = document.getElementById('btnLogin');
    btn.classList.add('loading');
});

/* ═══════════════════════════════════════
   TOGGLE PASSWORD
═══════════════════════════════════════ */
function togglePassword() {
    const input = document.getElementById('inputPassword');
    const icon  = document.getElementById('eyeIcon');
    input.type  = input.type === 'password' ? 'text' : 'password';
    icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
</script>

</body>
</html>
