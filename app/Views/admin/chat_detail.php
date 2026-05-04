<?php $this->extend('layouts/admin') ?>
<?php $this->section('content') ?>

<style>
/* ═══════════════════════════════════════
   CHAT DETAIL — K-ZOR Admin
   Selaras penuh dengan layouts/admin.php
═══════════════════════════════════════ */

/* ── Eyebrow ── */
.cd-eyebrow {
    display: block; font-size: 9px; font-weight: 700;
    letter-spacing: 3px; text-transform: uppercase;
    color: var(--gold); margin-bottom: 4px;
}

/* ── Chat Panel ── */
.chat-panel {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    overflow: hidden;
    max-width: 860px;
    margin: 0 auto;
    box-shadow: var(--sh-sm);
}

/* ── Panel Header ── */
.chat-panel-header {
    background: var(--ink-dk);
    padding: 18px 22px;
    display: flex; align-items: center; gap: 14px;
    position: relative; overflow: hidden;
}
.chat-panel-header::before {
    content: '';
    position: absolute; top: -50px; right: -50px;
    width: 200px; height: 200px; border-radius: 50%;
    background: radial-gradient(circle, rgba(184,150,62,.12) 0%, transparent 65%);
    pointer-events: none;
}
.cph-avatar {
    width: 46px; height: 46px; border-radius: 50%;
    background: rgba(255,255,255,.1);
    border: 1.5px solid rgba(255,255,255,.15);
    display: flex; align-items: center; justify-content: center;
    font-family: var(--ff-display); font-size: 20px; font-weight: 600;
    color: var(--gold-lt); flex-shrink: 0; position: relative; z-index: 1;
}
.cph-info { flex: 1; position: relative; z-index: 1; min-width: 0; }
.cph-name {
    font-family: var(--ff-display); font-size: 1.1rem; font-weight: 600;
    color: var(--white); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.cph-email { font-size: 11px; color: rgba(255,255,255,.35); margin-top: 1px; }
.cph-order-btn {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15);
    color: var(--white); border-radius: var(--r-xs);
    padding: 7px 14px; font-size: 12px; font-weight: 500;
    text-decoration: none; flex-shrink: 0;
    font-family: var(--ff-body);
    transition: background var(--t), border-color var(--t);
    position: relative; z-index: 1;
}
.cph-order-btn:hover {
    background: rgba(184,150,62,.25); border-color: rgba(184,150,62,.4); color: var(--white);
}
.cph-back-btn {
    display: inline-flex; align-items: center; gap: 5px;
    color: rgba(255,255,255,.5); font-size: 12px; font-family: var(--ff-body);
    text-decoration: none; z-index: 1; position: relative;
    border: 1px solid rgba(255,255,255,.12); border-radius: var(--r-xs);
    padding: 6px 12px; background: rgba(255,255,255,.07);
    transition: color var(--t), background var(--t);
}
.cph-back-btn:hover { color: var(--white); background: rgba(255,255,255,.14); }

/* ── Order banner ── */
.chat-order-banner {
    background: var(--gold-pale);
    border-bottom: 1px solid rgba(184,150,62,.2);
    padding: 9px 20px;
    font-size: 12.5px; color: var(--gold-dk);
    display: flex; align-items: center; gap: 8px;
    font-family: var(--ff-body);
}
.chat-order-banner i { flex-shrink: 0; }

/* ── Messages ── */
.chat-messages {
    padding: 20px;
    min-height: 360px;
    max-height: 480px;
    overflow-y: auto;
    display: flex; flex-direction: column; gap: 12px;
    background: var(--c-50);
}
.chat-messages::-webkit-scrollbar { width: 3px; }
.chat-messages::-webkit-scrollbar-thumb { background: rgba(184,150,62,.3); border-radius: 3px; }

/* ── Message Group ── */
.msg-group { display: flex; flex-direction: column; }
.msg-group.msg-left  { align-items: flex-start; }
.msg-group.msg-right { align-items: flex-end; }

.msg-sender-label {
    font-size: 10px; font-weight: 600;
    color: var(--muted); margin-bottom: 3px;
    margin-left: 38px; font-family: var(--ff-body); letter-spacing: .3px;
}
.msg-row-inner { display: flex; align-items: flex-end; gap: 8px; }
.msg-group.msg-right .msg-row-inner { flex-direction: row-reverse; }

.msg-av {
    width: 30px; height: 30px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; flex-shrink: 0; border: 1px solid var(--smoke);
}
.msg-av.customer  { background: var(--c-100); color: var(--ink-lt); }
.msg-av.admin-av  { background: var(--ink-dk); color: var(--gold-lt); }

.msg-bubble {
    max-width: 340px; padding: 10px 14px;
    border-radius: 18px; font-size: 13.5px; line-height: 1.55;
    word-break: break-word; overflow-wrap: break-word;
    font-family: var(--ff-body);
}
.msg-group.msg-left  .msg-bubble {
    background: var(--white); border: 1px solid var(--smoke);
    color: var(--ink-dk); border-bottom-left-radius: 4px;
}
.msg-group.msg-right .msg-bubble {
    background: var(--ink-dk); color: var(--white);
    border-bottom-right-radius: 4px;
}
.msg-media {
    max-width: 260px; border-radius: 14px;
    overflow: hidden; border: 1px solid var(--smoke);
}
.msg-group.msg-right .msg-media { border-color: transparent; }
.msg-media img { display: block; max-width: 100%; max-height: 240px; object-fit: cover; cursor: pointer; transition: opacity var(--t); }
.msg-media img:hover { opacity: .88; }
.msg-media video { display: block; max-width: 100%; max-height: 200px; }
.msg-media-caption { padding: 8px 13px 9px; font-size: 13px; line-height: 1.45; word-break: break-word; }
.msg-group.msg-left  .msg-media-caption { background: var(--white); color: var(--ink-dk); }
.msg-group.msg-right .msg-media-caption { background: var(--ink-dk); color: var(--white); }

.msg-time {
    font-size: 10px; color: var(--muted); margin-top: 4px;
    font-family: var(--ff-body);
}
.msg-time.right { text-align: right; }

.chat-empty {
    flex: 1; display: flex; flex-direction: column;
    align-items: center; justify-content: center; gap: 8px;
}
.chat-empty span:first-child { font-size: 40px; }
.chat-empty span:last-child  { font-size: 13px; color: var(--muted); }

/* ── Preview strip ── */
.preview-strip {
    display: none; padding: 10px 16px 8px;
    border-top: 1px solid var(--border);
    background: var(--white); gap: 8px; flex-wrap: wrap;
}
.preview-strip.show { display: flex; }
.preview-thumb { position: relative; }
.preview-thumb img,
.preview-thumb video { width: 64px; height: 64px; object-fit: cover; display: block; border-radius: var(--r-xs); border: 1.5px solid var(--smoke); }
.preview-thumb-info { font-size: 10px; color: var(--muted); text-align: center; margin-top: 3px; max-width: 64px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-family: var(--ff-body); }
.preview-thumb-del {
    position: absolute; top: -5px; right: -5px;
    background: #EF4444; color: var(--white); border: none; border-radius: 50%;
    width: 17px; height: 17px; font-size: 11px; cursor: pointer;
    display: flex; align-items: center; justify-content: center; padding: 0;
    transition: background var(--t);
}
.preview-thumb-del:hover { background: #C62828; }

/* ── Attach info ── */
.attach-info-bar {
    background: var(--c-50); border-top: 1px dashed var(--border);
    padding: 6px 18px; display: flex; align-items: center; gap: 8px;
    font-size: 11px; color: var(--muted); font-family: var(--ff-body);
}
.attach-info-bar i { font-size: 12px; color: var(--gold); flex-shrink: 0; }

/* ── Input bar ── */
.input-bar {
    padding: 12px 14px; border-top: 1px solid var(--border);
    display: flex; gap: 8px; align-items: flex-end;
    background: var(--white); position: relative;
}

/* ── Quick Reply DROPDOWN ── */
.qr-wrap { position: relative; flex-shrink: 0; }
.btn-quick-reply {
    background: var(--c-50); border: 1px solid var(--border);
    color: var(--gold-dk); font-size: 17px; cursor: pointer;
    width: 38px; height: 38px; border-radius: var(--r-xs);
    display: flex; align-items: center; justify-content: center;
    align-self: flex-end;
    transition: background var(--t), border-color var(--t), color var(--t);
    font-family: var(--ff-body);
}
.btn-quick-reply:hover, .btn-quick-reply.open {
    background: var(--gold-pale); border-color: var(--gold); color: var(--gold-dk);
}
.qr-dropdown {
    display: none; position: absolute; bottom: calc(100% + 8px); left: 0;
    width: 310px; background: var(--white); border: 1px solid var(--border);
    border-radius: var(--r-md); box-shadow: var(--sh-xl); overflow: hidden; z-index: 500;
}
.qr-dropdown.open { display: block; animation: qrIn .18s var(--ease); }
@keyframes qrIn { from{opacity:0;transform:translateY(8px)} to{opacity:1;transform:translateY(0)} }
.qr-dropdown-head {
    padding: 10px 14px 8px;
    border-bottom: 1px solid var(--border);
    font-size: 9px; font-weight: 700; letter-spacing: 2px;
    text-transform: uppercase; color: var(--gold-dk);
    display: flex; align-items: center; gap: 6px;
    font-family: var(--ff-body); background: var(--c-50);
}
.qr-dropdown-head::before { content: ''; width: 12px; height: 2px; background: var(--gold); }
.qr-dropdown-list { max-height: 280px; overflow-y: auto; }
.qr-dropdown-list::-webkit-scrollbar { width: 3px; }
.qr-dropdown-list::-webkit-scrollbar-thumb { background: rgba(184,150,62,.3); border-radius: 3px; }
.qr-option {
    display: flex; align-items: flex-start; gap: 10px;
    padding: 11px 14px; cursor: pointer;
    border-bottom: 1px solid var(--c-100);
    transition: background var(--t); font-family: var(--ff-body);
}
.qr-option:last-child { border-bottom: none; }
.qr-option:hover { background: var(--gold-pale); }
.qr-option-icon { font-size: 14px; flex-shrink: 0; margin-top: 1px; }
.qr-option-body { flex: 1; min-width: 0; }
.qr-option-label { font-size: 11px; font-weight: 700; color: var(--gold-dk); margin-bottom: 2px; }
.qr-option-text { font-size: 12px; color: var(--ink-lt); line-height: 1.45; }

/* ── Attach button ── */
.btn-attach {
    background: var(--c-50); border: 1px solid var(--border);
    color: var(--ink-lt); font-size: 17px; cursor: pointer;
    width: 38px; height: 38px; border-radius: var(--r-xs);
    display: flex; align-items: center; justify-content: center;
    align-self: flex-end;
    transition: background var(--t), border-color var(--t), color var(--t);
}
.btn-attach:hover { background: var(--gold-pale); border-color: var(--gold); color: var(--gold-dk); }

.input-bar textarea {
    flex: 1; border: 1.5px solid var(--border); border-radius: var(--r-sm);
    padding: 10px 14px; font-size: 13.5px; resize: none; outline: none;
    font-family: var(--ff-body); max-height: 100px;
    background: var(--c-50); color: var(--ink-dk);
    transition: border-color var(--t), background var(--t), box-shadow var(--t);
}
.input-bar textarea:focus {
    border-color: var(--gold); background: var(--white);
    box-shadow: 0 0 0 3px rgba(184,150,62,.1);
}
.input-bar textarea::placeholder { color: var(--muted); }

.btn-send {
    background: var(--ink-dk); color: var(--white);
    border: none; border-radius: var(--r-sm);
    width: 44px; height: 44px;
    display: flex; align-items: center; justify-content: center;
    font-size: 17px; cursor: pointer; flex-shrink: 0;
    align-self: flex-end;
    transition: background var(--t), transform .18s;
}
.btn-send:hover:not(:disabled) { background: var(--c-800); transform: translateY(-1px); }
.btn-send:disabled { opacity: .35; cursor: not-allowed; transform: none; }

/* ── Toast (selaras admin) ── */
.chat-toast {
    position: fixed; bottom: 24px; left: 50%;
    transform: translateX(-50%) translateY(16px);
    background: var(--ink-dk); color: var(--white);
    padding: 10px 20px; border-radius: var(--r-sm);
    font-size: 13px; z-index: 19000; opacity: 0;
    transition: opacity .25s, transform .25s;
    pointer-events: none; max-width: 360px;
    text-align: center; line-height: 1.5; white-space: pre-line;
    box-shadow: var(--sh-xl); font-family: var(--ff-body);
    display: flex; align-items: center; gap: 8px;
}
.chat-toast.show  { opacity: 1; transform: translateX(-50%) translateY(0); }
.chat-toast.error { background: #C62828; }
.chat-toast.warn  { background: var(--gold-dk); }
.chat-toast.ok    { background: #15803D; }

/* ── Reveal ── */
.chat-reveal { opacity:0; transform:translateY(16px); animation:chatReveal .45s var(--ease) forwards; }
@keyframes chatReveal { to{opacity:1;transform:translateY(0)} }
.delay-1 { animation-delay:.06s; }

@media(max-width:576px){
    .chat-panel-header { padding: 14px 14px; gap: 10px; }
    .cph-order-btn { padding: 5px 10px; font-size: 11px; }
    .chat-messages { padding: 14px; }
    .msg-bubble, .msg-media { max-width: 80%; }
    .input-bar { padding: 10px 10px; gap: 6px; }
    .qr-dropdown { width: 260px; left: auto; right: 0; }
    .btn-quick-reply, .btn-attach { width: 34px; height: 34px; font-size: 15px; }
}
</style>

<!-- ════════════ TOAST ════════════ -->
<div class="chat-toast" id="chatToast">
    <span id="chatToastIcon"></span>
    <span id="chatToastMsg"></span>
</div>

<?php
$customerModel = new \App\Models\CustomerModel();
$cust          = $customerModel->find($chat['customer_id']);
$custNama      = $cust['nama']  ?? 'Customer';
$custEmail     = $cust['email'] ?? '';
?>

<!-- ════════════ HEADER ════════════ -->
<div class="d-flex align-items-center gap-3 mb-4 chat-reveal">
    <a href="/admin/chat" class="btn-admin-outline">
        <i class="bi bi-arrow-left"></i> Daftar Chat
    </a>
    <div>
        <span class="cd-eyebrow">Chat Detail</span>
    </div>
</div>

<!-- ════════════ CHAT PANEL ════════════ -->
<div class="chat-panel chat-reveal delay-1">

    <!-- Header -->
    <div class="chat-panel-header">
        <div class="cph-avatar">
            <?= strtoupper(mb_substr($custNama, 0, 1)) ?>
        </div>
        <div class="cph-info">
            <div class="cph-name"><?= esc($custNama) ?></div>
            <div class="cph-email"><?= esc($custEmail) ?></div>
        </div>
        <?php if ($chat['order_id']): ?>
        <a href="/admin/orders/<?= esc($chat['order_id']) ?>" class="cph-order-btn">
            <i class="bi bi-receipt"></i>
            Pesanan #<?= esc($chat['order_id']) ?>
        </a>
        <?php endif; ?>
    </div>

    <!-- Order banner -->
    <?php if ($chat['order_id']): ?>
    <div class="chat-order-banner">
        <i class="bi bi-info-circle-fill"></i>
        Chat ini berkaitan dengan pesanan <strong>#<?= esc($chat['order_id']) ?></strong>
        &nbsp;·&nbsp;
        <a href="/admin/orders/<?= esc($chat['order_id']) ?>" style="color:var(--gold-dk);font-weight:700;text-decoration:none">
            Lihat Detail Pesanan →
        </a>
    </div>
    <?php endif; ?>

    <!-- Messages -->
    <div class="chat-messages" id="chatBox">
        <?php if (empty($messages)): ?>
        <div class="chat-empty" id="chatEmpty">
            <span>💬</span>
            <span>Belum ada pesan</span>
        </div>
        <?php else: ?>
            <?php foreach ($messages as $msg):
                $isAdmin = $msg['sender'] === 'admin';
                $hhmm    = date('d/m H:i', strtotime($msg['created_at']));
                $murl    = !empty($msg['media']) ? '/uploads/chat/' . esc($msg['media']) : null;
                ?>
            <div class="msg-group <?= $isAdmin ? 'msg-right' : 'msg-left' ?>">
                <?php if (!$isAdmin): ?>
                <div class="msg-sender-label">Customer</div>
                <?php endif; ?>
                <div class="msg-row-inner">
                    <?php if (!$isAdmin): ?>
                    <div class="msg-av customer">👤</div>
                    <?php endif; ?>
                    <div class="msg-content">
                        <?php if ($murl): ?>
                            <div class="msg-media">
                                <?php if (($msg['media_type'] ?? '') === 'video'): ?>
                                    <video src="<?= $murl ?>" controls></video>
                                <?php else: ?>
                                    <img src="<?= $murl ?>" alt="foto"
                                         onclick="window.open('<?= $murl ?>','_blank')">
                                <?php endif; ?>
                                <?php if (!empty($msg['pesan'])): ?>
                                <div class="msg-media-caption"><?= nl2br(esc($msg['pesan'])) ?></div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="msg-bubble"><?= nl2br(esc($msg['pesan'])) ?></div>
                        <?php endif; ?>
                        <div class="msg-time <?= $isAdmin ? 'right' : '' ?>">
                            <?= $isAdmin ? 'Anda · ' : '' ?><?= $hhmm ?>
                        </div>
                    </div>
                    <?php if ($isAdmin): ?>
                    <div class="msg-av admin-av"><i class="bi bi-shop-window"></i></div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Preview strip -->
    <div class="preview-strip" id="previewStrip">
        <div id="previewList" style="display:flex;gap:8px;flex-wrap:wrap;align-items:flex-start;"></div>
    </div>

    <!-- Attach info -->
    <div class="attach-info-bar">
        <i class="bi bi-info-circle"></i>
        <span>
            📷 Foto maks <strong>5 file</strong>, tiap file ≤ <strong>5 MB</strong> (JPG/PNG/WEBP/GIF)
            &nbsp;·&nbsp;
            🎬 Video maks <strong>1 file</strong> ≤ <strong>30 MB</strong> (MP4/MOV/WEBM)
            &nbsp;·&nbsp;
            <strong>Shift+Enter</strong> = baris baru
        </span>
    </div>

    <!-- Input bar: [Quick Reply] [Attach] [Textarea] [Send] -->
    <div class="input-bar">

        <!-- Quick Reply Dropdown -->
        <div class="qr-wrap" id="qrWrap">
            <button class="btn-quick-reply" id="qrToggle" title="Jawaban Cepat" onclick="toggleQR(event)">
                <i class="bi bi-lightning-charge-fill"></i>
            </button>
            <div class="qr-dropdown" id="qrDropdown">
                <div class="qr-dropdown-head">Jawaban Cepat</div>
                <div class="qr-dropdown-list" id="qrList">
                    <!-- diisi JS -->
                </div>
            </div>
        </div>

        <!-- File input -->
        <label for="fileInput" class="btn-attach" title="Lampirkan foto / video">
            <i class="bi bi-paperclip"></i>
        </label>
        <input type="file" id="fileInput"
               accept="image/jpeg,image/png,image/webp,image/gif,video/mp4,video/quicktime,video/webm"
               multiple style="display:none" onchange="handleFile(this)">

        <!-- Textarea -->
        <textarea id="pesanInput" rows="1"
                  placeholder="Ketik balasan... (Enter untuk kirim, Shift+Enter baris baru)"
                  oninput="autoResize(this)"></textarea>

        <!-- Send -->
        <button class="btn-send" id="btnSend" onclick="kirimPesan()" title="Kirim (Enter)">
            <i class="bi bi-send-fill"></i>
        </button>

    </div>
</div>

<script>
/* ── Config ── */
const CHAT_ID    = <?= (int) $chat['id'] ?>;
const CSRF_NAME  = '<?= csrf_token() ?>';
const CSRF_VALUE = '<?= csrf_hash() ?>';

var lastId        = <?= !empty($messages) ? (int) end($messages)['id'] : 0 ?>;
var isSending     = false;
var selectedFiles = [];
var selectedVideo = null;

const MAX_PHOTOS   = 5;
const MAX_IMG_SIZE = 5  * 1024 * 1024;
const MAX_VID_SIZE = 30 * 1024 * 1024;
const ALLOWED_IMG  = ['jpg','jpeg','png','webp','gif'];
const ALLOWED_VID  = ['mp4','mov','webm'];

/* ── Quick Reply data ── */
var QR_DATA = [
    { icon: '👋', label: 'Salam Pembuka',       text: 'Halo! Ada yang bisa kami bantu? 😊' },
    { icon: '⏳', label: 'Sedang Diproses',      text: 'Pesanan sedang kami proses, mohon ditunggu ya.' },
    { icon: '🚚', label: 'Sudah Dikirim',        text: 'Pesanan sudah kami kirim, harap ditunggu kedatangannya.' },
    { icon: '✅', label: 'Akan Dicek',           text: 'Baik, kami akan segera cek dan konfirmasi kembali.' },
    { icon: '🙏', label: 'Mohon Maaf',           text: 'Mohon maaf atas ketidaknyamanannya. Kami akan segera tindak lanjuti.' },
    { icon: '🎉', label: 'Terima Kasih',         text: 'Terima kasih sudah berbelanja di K-ZOR Interior! 🛋️' },
    { icon: '📦', label: 'Stok Habis',           text: 'Stok untuk produk tersebut saat ini sedang habis, kami informasikan kembali jika sudah tersedia.' },
    { icon: '💳', label: 'Bukti Diterima',       text: 'Bukti pembayaran sudah kami terima, pesanan akan segera diproses.' },
    { icon: '🔄', label: 'Mohon Konfirmasi',     text: 'Mohon konfirmasi kembali pesanan Anda agar kami bisa proses lebih lanjut.' },
    { icon: '📞', label: 'Hubungi Kami',         text: 'Untuk info lebih lanjut, silakan hubungi kami melalui nomor yang tertera di website.' },
];

/* ── Render QR list ── */
(function(){
    var list = document.getElementById('qrList');
    QR_DATA.forEach(function(item){
        var el = document.createElement('div');
        el.className = 'qr-option';
        el.innerHTML =
            '<span class="qr-option-icon">' + item.icon + '</span>' +
            '<div class="qr-option-body">' +
                '<div class="qr-option-label">' + item.label + '</div>' +
                '<div class="qr-option-text">' + item.text + '</div>' +
            '</div>';
        el.onclick = function(){ setQuickReply(item.text); };
        list.appendChild(el);
    });
})();

function toggleQR(e) {
    e.stopPropagation();
    var dd = document.getElementById('qrDropdown');
    var btn= document.getElementById('qrToggle');
    dd.classList.toggle('open');
    btn.classList.toggle('open');
}
document.addEventListener('click', function(e){
    var wrap = document.getElementById('qrWrap');
    if (wrap && !wrap.contains(e.target)) {
        document.getElementById('qrDropdown').classList.remove('open');
        document.getElementById('qrToggle').classList.remove('open');
    }
});
function setQuickReply(text) {
    var input = document.getElementById('pesanInput');
    input.value = text;
    autoResize(input);
    input.focus();
    input.setSelectionRange(text.length, text.length);
    document.getElementById('qrDropdown').classList.remove('open');
    document.getElementById('qrToggle').classList.remove('open');
}

/* ── Toast (pengganti alert) ── */
var _toastTimer = null;
function showToast(msg, type) {
    var icons = { error:'❌', warn:'⚠️', ok:'✅', '':'ℹ️' };
    document.getElementById('chatToastIcon').textContent = icons[type||''] || 'ℹ️';
    document.getElementById('chatToastMsg').textContent  = msg;
    var t = document.getElementById('chatToast');
    t.className = 'chat-toast show ' + (type||'');
    clearTimeout(_toastTimer);
    _toastTimer = setTimeout(function(){ t.className = 'chat-toast'; }, 3800);
}

/* ── kzrConfirm wrapper (gunakan modal dari admin layout) ── */
function chatConfirm(title, msg, cb) {
    if (typeof kzrConfirm === 'function') {
        kzrConfirm(title, msg, null, 'Ya, Kirim', null, cb);
    } else {
        if (confirm(msg)) cb();
    }
}

/* ── Helpers ── */
function autoResize(el) { el.style.height='auto'; el.style.height=Math.min(el.scrollHeight,100)+'px'; }
function scrollBottom() { var b=document.getElementById('chatBox'); b.scrollTop=b.scrollHeight; }
scrollBottom();
function escHtml(s) {
    return String(s)
        .replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')
        .replace(/\n/g,'<br>');
}
function pad(n){ return String(n).padStart(2,'0'); }
function nowStr(){ var d=new Date(); return d.getFullYear()+'-'+pad(d.getMonth()+1)+'-'+pad(d.getDate())+' '+pad(d.getHours())+':'+pad(d.getMinutes())+':'+pad(d.getSeconds()); }
function fmtTime(s){ var d=new Date(s.replace(' ','T')); return pad(d.getDate())+'/'+pad(d.getMonth()+1)+' '+pad(d.getHours())+':'+pad(d.getMinutes()); }
function fmtSize(b){ return b<1048576?(b/1024).toFixed(0)+' KB':(b/1048576).toFixed(1)+' MB'; }
function getExt(f){ return f.name.split('.').pop().toLowerCase(); }

/* ── Validation ── */
function validateFile(f) {
    var ext=getExt(f), isImg=ALLOWED_IMG.includes(ext), isVid=ALLOWED_VID.includes(ext);
    if (!isImg && !isVid) { showToast('Format ".'+ext+'" tidak didukung. Gunakan JPG/PNG/WEBP/GIF atau MP4/MOV/WEBM.','error'); return null; }
    if (isImg && f.size>MAX_IMG_SIZE){ showToast('Foto "'+f.name+'" terlalu besar ('+fmtSize(f.size)+'). Maks 5 MB.','error'); return null; }
    if (isVid && f.size>MAX_VID_SIZE){ showToast('Video "'+f.name+'" terlalu besar ('+fmtSize(f.size)+'). Maks 30 MB.','error'); return null; }
    return isImg ? 'image' : 'video';
}

function handleFile(input) {
    var files=Array.from(input.files), photos=[], videos=[];
    for (var i=0;i<files.length;i++){
        var type=validateFile(files[i]);
        if (!type){ input.value=''; return; }
        if (type==='image') photos.push(files[i]); else videos.push(files[i]);
    }
    if (photos.length>0 && (selectedVideo||videos.length>0)){ showToast('Tidak bisa kirim foto dan video bersamaan.','warn'); input.value=''; return; }
    if (videos.length>0 && selectedFiles.length>0){ showToast('Tidak bisa kirim foto dan video bersamaan.','warn'); input.value=''; return; }
    if (photos.length+selectedFiles.length>MAX_PHOTOS){ showToast('Maksimal '+MAX_PHOTOS+' foto sekaligus.','warn'); input.value=''; return; }
    if (videos.length>1||(selectedVideo&&videos.length>0)){ showToast('Maksimal 1 video per pengiriman.','warn'); input.value=''; return; }
    photos.forEach(function(f){ selectedFiles.push(f); });
    if (videos.length>0) selectedVideo=videos[0];
    showToast((selectedVideo?1:selectedFiles.length)+' file siap dikirim.','ok');
    renderPreview(); input.value='';
}

/* ── Preview ── */
function renderPreview() {
    var strip=document.getElementById('previewStrip');
    var list=document.getElementById('previewList');
    list.innerHTML='';
    var all=selectedVideo?[selectedVideo]:selectedFiles;
    if (!all.length){ strip.classList.remove('show'); return; }
    strip.classList.add('show');
    all.forEach(function(f){
        var url=URL.createObjectURL(f);
        var isImg=f.type.startsWith('image/');
        var thumb=document.createElement('div'); thumb.className='preview-thumb';
        var el=document.createElement(isImg?'img':'video'); el.src=url;
        if (!isImg) el.muted=true;
        var info=document.createElement('div'); info.className='preview-thumb-info';
        info.textContent=fmtSize(f.size); info.title=f.name+' ('+fmtSize(f.size)+')';
        var del=document.createElement('button'); del.className='preview-thumb-del';
        del.innerHTML='&times;'; del.title='Hapus '+f.name;
        del.onclick=function(){
            if (selectedVideo===f) selectedVideo=null;
            else selectedFiles=selectedFiles.filter(function(x){ return x!==f; });
            renderPreview();
        };
        thumb.appendChild(el); thumb.appendChild(del); thumb.appendChild(info);
        list.appendChild(thumb);
    });
}

/* ── Build message HTML ── */
function buildMsg(msg, sender) {
    var isAdmin  = sender === 'admin';
    var side     = isAdmin ? 'msg-right' : 'msg-left';
    var hhmm     = fmtTime(msg.created_at);
    var mediaUrl = msg._blobUrl || (msg.media ? '/uploads/chat/' + msg.media : null);
    var avLeft   = !isAdmin ? '<div class="msg-av customer">👤</div>' : '';
    var avRight  = isAdmin  ? '<div class="msg-av admin-av"><i class="bi bi-shop-window"></i></div>' : '';
    var label    = !isAdmin ? '<div class="msg-sender-label">Customer</div>' : '';
    var timeAlign= isAdmin ? 'right' : '';
    var timeLabel= (isAdmin ? 'Anda · ' : '') + hhmm;

    var content = '';
    if (mediaUrl) {
        content = '<div class="msg-media">';
        if ((msg.media_type || '') === 'video')
            content += '<video src="' + mediaUrl + '" controls></video>';
        else
            content += '<img src="' + mediaUrl + '" onclick="window.open(\'' + mediaUrl + '\',\'_blank\')">';
        if (msg.pesan)
            content += '<div class="msg-media-caption">' + escHtml(msg.pesan) + '</div>';
        content += '</div>';
    } else if (msg.pesan) {
        content = '<div class="msg-bubble">' + escHtml(msg.pesan) + '</div>';
    }

    return '<div class="msg-group ' + side + '">' +
               label +
               '<div class="msg-row-inner">' +
                   avLeft +
                   '<div class="msg-content">' +
                       content +
                       '<div class="msg-time ' + timeAlign + '">' + timeLabel + '</div>' +
                   '</div>' +
                   avRight +
               '</div>' +
           '</div>';
}

function appendMsg(msg, sender) {
    var empty = document.getElementById('chatEmpty');
    if (empty) empty.remove();
    var wrap = document.createElement('div');
    wrap.innerHTML = buildMsg(msg, sender);
    document.getElementById('chatBox').appendChild(wrap.firstChild);
    scrollBottom();
}

/* ── Send ── */
async function kirimPesan() {
    if (isSending) return;
    var input  = document.getElementById('pesanInput');
    var btn    = document.getElementById('btnSend');
    var pesan  = input.value.trim();
    var toSend = selectedVideo ? [selectedVideo] : [...selectedFiles];

    if (!pesan && toSend.length === 0) {
        showToast('Tulis pesan atau pilih foto/video terlebih dahulu.','warn'); return;
    }

    isSending = true; btn.disabled = true;
    input.value = ''; input.style.height = 'auto';
    selectedFiles = []; selectedVideo = null;
    renderPreview();

    if (toSend.length > 0) {
        toSend.forEach(function(f, i){
            appendMsg({
                pesan: i === 0 ? pesan : '',
                created_at: nowStr(),
                media: null,
                media_type: f.type.startsWith('image/') ? 'image' : 'video',
                _blobUrl: URL.createObjectURL(f)
            }, 'admin');
        });
        for (var j = 0; j < toSend.length; j++) {
            var fd = new FormData();
            fd.append('chat_id', CHAT_ID);
            fd.append('pesan', j === 0 ? pesan : '');
            fd.append(CSRF_NAME, CSRF_VALUE);
            fd.append('media', toSend[j]);
            try { await fetch('/admin/chat/send', { method: 'POST', body: fd }); }
            catch(e) { console.error(e); }
        }
    } else {
        appendMsg({ pesan: pesan, created_at: nowStr(), media: null, media_type: null }, 'admin');
        var p = new URLSearchParams();
        p.append('chat_id', CHAT_ID); p.append('pesan', pesan); p.append(CSRF_NAME, CSRF_VALUE);
        try {
            await fetch('/admin/chat/send', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: p.toString()
            });
        } catch(e) { console.error(e); }
    }

    isSending = false; btn.disabled = false; input.focus();
}

/* ── Enter to send ── */
document.getElementById('pesanInput').addEventListener('keydown', function(e){
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); kirimPesan(); }
});

/* ── Polling (customer messages) ── */
setInterval(function(){
    fetch('/admin/chat/poll/' + CHAT_ID + '?last_id=' + lastId)
        .then(function(r){ return r.json(); })
        .then(function(msgs){
            msgs.forEach(function(m){
                if (m.sender === 'customer') appendMsg(m, 'customer');
                if (parseInt(m.id) > lastId) lastId = parseInt(m.id);
            });
        }).catch(function(){});
}, 4000);
</script>

<?php $this->endSection() ?>
