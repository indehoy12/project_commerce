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
    --ink-dk:#1C1A16; --ink:#38342E; --muted:#9E9890;
    --gold:#B8963E; --gold-dk:#9A7C30; --gold-pale:#F2EBD9;
    --smoke:#EDEAE4; --c-50:#FAFAF8; --c-800:#38342E; --white:#FFFFFF;
    --red:#DC2626; --red-light:#FEF2F2; --red-border:#FECACA;
    --amber-light:#FFFBEB; --amber-border:#FDE68A;
    --ff-display:'Cormorant Garamond',serif;
    --ff-body:'Plus Jakarta Sans',sans-serif;
    --r-lg:22px; --r-sm:12px; --r-xs:8px;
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

.error-container { max-width: 480px; width: 100%; margin: 0 auto; }

/* Brand */
.brand { display: flex; align-items: center; justify-content: center; gap: 10px; margin-bottom: 28px; text-decoration: none; }
.brand-icon { width: 44px; height: 44px; border-radius: 11px; background: var(--ink-dk); display: flex; align-items: center; justify-content: center; }
.brand-icon i { color: var(--gold); font-size: 22px; }
.brand-name { font-family: var(--ff-display); font-weight: 700; font-size: 1.35rem; color: var(--ink-dk); line-height: 1; }
.brand-sub  { font-size: 10px; color: var(--muted); letter-spacing: .5px; }

/* Error Card */
.error-card {
    background: var(--white); border-radius: var(--r-lg); border: 1px solid var(--smoke);
    box-shadow: var(--shadow-md); overflow: hidden;
}

/* Top strip */
.card-strip { height: 4px; background: var(--red); }

/* Card Body */
.error-body { padding: 36px 28px; text-align: center; }

/* Icon Circle */
.error-icon-wrap {
    width: 76px; height: 76px; border-radius: 50%;
    background: var(--red-light); border: 1px solid var(--red-border);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px;
}
.error-icon-wrap i { font-size: 36px; color: var(--red); }

/* Title */
.error-title { font-family: var(--ff-display); font-weight: 700; font-size: 1.7rem; color: var(--ink-dk); margin-bottom: 10px; }

/* Message Box */
.error-message-box {
    background: var(--c-50); border: 1px solid var(--smoke);
    border-radius: var(--r-sm); padding: 14px 18px; margin: 18px 0;
}
.error-message { font-size: 13px; color: var(--ink); line-height: 1.6; }

/* Alert Note */
.alert-note {
    background: var(--amber-light); border: 1px solid var(--amber-border);
    border-radius: var(--r-xs); padding: 11px 13px; margin-bottom: 22px;
    display: flex; align-items: flex-start; gap: 8px;
    font-size: 11px; color: #92400E; text-align: left; line-height: 1.5;
}
.alert-note i { flex-shrink: 0; margin-top: 1px; font-size: 13px; }

/* CTA Button */
.btn-back {
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--ink-dk); color: #fff; border: none; border-radius: var(--r-xs);
    padding: 11px 26px; font-family: var(--ff-body); font-size: 12px; font-weight: 700;
    text-decoration: none; transition: all .22s; letter-spacing: .4px;
}
.btn-back:hover { background: var(--c-800); transform: translateY(-1px); color: #fff; }

/* Divider */
.divider { height: 1px; background: var(--smoke); margin: 22px 0; }

/* Helper Links */
.helper-title { font-size: 10px; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: .8px; margin-bottom: 14px; }
.link-list { display: flex; justify-content: center; gap: 18px; flex-wrap: wrap; }
.link-item {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 11px; color: var(--gold); text-decoration: none;
    font-weight: 600; transition: all .2s;
}
.link-item:hover { color: var(--gold-dk); transform: translateX(2px); }

/* Footer Note */
.footer-note { margin-top: 20px; font-size: 10px; color: var(--muted); text-align: center; line-height: 1.6; }
.footer-note i { color: var(--gold); margin-right: 3px; }

@media (max-width: 480px) {
    .error-body { padding: 28px 20px; }
    .error-title { font-size: 1.4rem; }
    .error-icon-wrap { width: 60px; height: 60px; }
    .error-icon-wrap i { font-size: 28px; }
    .btn-back { padding: 10px 22px; }
    body { padding: 20px 12px; }
}
</style>
</head>
<body>

<div class="error-container">

    <a href="/shop" class="brand">
        <div class="brand-icon"><i class="bi bi-house-heart-fill"></i></div>
        <div>
            <div class="brand-name">K-ZOR</div>
            <div class="brand-sub">Interior & Furniture</div>
        </div>
    </a>

    <div class="error-card">
        <div class="card-strip"></div>
        <div class="error-body">

            <div class="error-icon-wrap">
                <i class="bi bi-link-45deg"></i>
            </div>

            <h1 class="error-title">Link Tidak Valid</h1>

            <div class="error-message-box">
                <p class="error-message"><?= esc($message) ?></p>
            </div>

            <div class="alert-note">
                <i class="bi bi-info-circle-fill"></i>
                <div>Link refund mungkin sudah kadaluwarsa, sudah digunakan, atau tidak valid. Silakan cek kembali email atau hubungi customer service kami.</div>
            </div>

            <a href="/shop" class="btn-back">
                <i class="bi bi-shop"></i> Kembali ke Toko
            </a>

            <div class="divider"></div>

            <div class="helper-title">Butuh Bantuan?</div>
            <div class="link-list">
                <a href="/shop/riwayat" class="link-item">
                    <i class="bi bi-clock-history"></i> Riwayat Pesanan
                </a>
                <a href="https://wa.me/628123456789" class="link-item" target="_blank">
                    <i class="bi bi-whatsapp"></i> WhatsApp CS
                </a>
                <a href="/shop" class="link-item">
                    <i class="bi bi-house-door"></i> Beranda
                </a>
            </div>

        </div>
    </div>

    <div class="footer-note">
        <i class="bi bi-shield-check"></i>
        Jika Anda merasa ini adalah kesalahan, silakan hubungi tim customer service kami.
    </div>

</div>

</body>
</html>
