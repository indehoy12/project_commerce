<?php $this->extend('layouts/shop') ?>
<?php $this->section('content') ?>

<style>
/* ═══════════════════════════════════════════════════
   CHAT CUSTOMER — selaras layouts/shop + admin detail
═══════════════════════════════════════════════════ */

.chat-wrapper {
    max-width: 700px;
    margin: 32px auto 80px;
    padding: 0 16px;
}

/* ── Eyebrow ── */
.cd-eyebrow {
    display: block; font-size: 9px; font-weight: 700;
    letter-spacing: 3px; text-transform: uppercase;
    color: var(--gold); margin-bottom: 4px;
}
.cd-title {
    font-family: var(--ff-display);
    font-size: clamp(1.5rem, 3vw, 2rem);
    font-weight: 600; color: var(--ink-dk); line-height: 1.2;
}

/* ── Order Badge ── */
.chat-order-badge {
    background: var(--gold-pale);
    border: 1px solid rgba(184,150,62,.25);
    color: var(--gold-dk);
    border-radius: var(--r-sm);
    padding: 10px 16px;
    font-size: 12px; font-weight: 500;
    display: flex; align-items: center; gap: 8px;
    margin-bottom: 14px; font-family: var(--ff-body);
}
.chat-order-badge strong { font-weight: 700; }
.chat-order-badge a {
    color: var(--gold-dk); text-decoration: none; font-size: 11px;
    font-weight: 700; margin-left: auto; white-space: nowrap;
}
.chat-order-badge a:hover { text-decoration: underline; }

/* ── Chat Panel ── */
.chat-panel {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    overflow: hidden;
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
    width: 44px; height: 44px; border-radius: 50%;
    background: rgba(184,150,62,.18);
    border: 1.5px solid rgba(184,150,62,.35);
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; flex-shrink: 0; position: relative; z-index: 1;
}
.cph-info { flex: 1; position: relative; z-index: 1; min-width: 0; }
.cph-name {
    font-family: var(--ff-display); font-size: 1.1rem;
    font-weight: 600; color: var(--white); line-height: 1.2;
}
.cph-sub { font-size: 11px; color: rgba(255,255,255,.4); margin-top: 2px; }
.cph-online {
    width: 9px; height: 9px; background: #4ADE80; border-radius: 50%;
    flex-shrink: 0; z-index: 1; position: relative;
    box-shadow: 0 0 0 3px rgba(74,222,128,.2);
    animation: onlinePulse 2.4s ease-in-out infinite;
}
@keyframes onlinePulse {
    0%,100% { box-shadow: 0 0 0 3px rgba(74,222,128,.2); }
    50%      { box-shadow: 0 0 0 5px rgba(74,222,128,.06); }
}

/* ── Messages ── */
.chat-messages {
    background: var(--c-50);
    min-height: 380px;
    max-height: 500px;
    overflow-y: auto;
    padding: 20px 16px;
    display: flex; flex-direction: column; gap: 14px;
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
.msg-av.customer { background: var(--c-100); color: var(--ink-lt); }
.msg-av.store-av { background: var(--ink-dk); color: var(--gold-lt); }

.msg-bubble {
    max-width: 340px; padding: 10px 14px;
    border-radius: 18px; font-size: 13.5px; line-height: 1.55;
    word-break: break-word; overflow-wrap: break-word;
    font-family: var(--ff-body); white-space: pre-wrap;
}
.msg-group.msg-left .msg-bubble {
    background: var(--white); border: 1px solid var(--smoke);
    color: var(--ink-dk); border-bottom-left-radius: 4px;
    box-shadow: var(--sh-xs);
}
.msg-group.msg-right .msg-bubble {
    background: var(--ink-dk); color: var(--white);
    border-bottom-right-radius: 4px;
}

.msg-media {
    max-width: 280px; border-radius: 14px;
    overflow: hidden; border: 1px solid var(--smoke);
    box-shadow: var(--sh-xs);
}
.msg-group.msg-right .msg-media { border-color: transparent; }
.msg-media img { display: block; max-width: 100%; max-height: 260px; object-fit: cover; cursor: pointer; transition: opacity var(--t); }
.msg-media img:hover { opacity: .88; }
.msg-media video { display: block; max-width: 100%; max-height: 220px; }
.msg-media-caption { padding: 8px 13px 9px; font-size: 13px; line-height: 1.45; word-break: break-word; }
.msg-group.msg-left  .msg-media-caption { background: var(--white); color: var(--ink-dk); }
.msg-group.msg-right .msg-media-caption { background: var(--ink-dk); color: var(--white); }

.msg-time {
    font-size: 10px; color: var(--muted); margin-top: 4px;
    font-family: var(--ff-body);
}
.msg-time.right { text-align: right; }

/* ── Chat Empty ── */
.chat-empty {
    flex: 1; display: flex; flex-direction: column;
    align-items: center; justify-content: center; gap: 10px;
    padding: 48px 0;
}
.chat-empty-icon {
    width: 60px; height: 60px; background: var(--c-150);
    border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 26px;
}
.chat-empty p { font-size: 13px; color: var(--muted); margin: 0; text-align: center; line-height: 1.65; }

/* ── Preview strip ── */
.preview-strip {
    display: none; padding: 10px 16px 8px;
    border-top: 1px solid var(--border);
    background: var(--white); gap: 8px; flex-wrap: wrap;
    align-items: flex-start;
}
.preview-strip.show { display: flex; }
.preview-thumb { position: relative; }
.preview-thumb img,
.preview-thumb video {
    width: 64px; height: 64px; object-fit: cover; display: block;
    border-radius: var(--r-xs); border: 1.5px solid var(--smoke);
}
.preview-thumb-info {
    font-size: 10px; color: var(--muted); text-align: center;
    margin-top: 3px; max-width: 64px; overflow: hidden;
    text-overflow: ellipsis; white-space: nowrap; font-family: var(--ff-body);
}
.preview-thumb-del {
    position: absolute; top: -5px; right: -5px;
    background: #EF4444; color: var(--white); border: none; border-radius: 50%;
    width: 17px; height: 17px; font-size: 11px; cursor: pointer;
    display: flex; align-items: center; justify-content: center; padding: 0;
    transition: background var(--t); box-shadow: 0 1px 4px rgba(0,0,0,.2);
}
.preview-thumb-del:hover { background: #C62828; }

/* ── Attach info bar ── */
.attach-info-bar {
    background: var(--c-50); border-top: 1px dashed var(--border);
    padding: 6px 18px; display: flex; align-items: center; gap: 8px;
    font-size: 11px; color: var(--muted); font-family: var(--ff-body);
}
.attach-info-bar i { font-size: 12px; color: var(--gold); flex-shrink: 0; }

/* ═══════════════════════════════════════
   QUICK REPLY DROPDOWN
   — identik dengan admin/chat/detail
═══════════════════════════════════════ */
.qr-wrap { position: relative; flex-shrink: 0; }

.btn-quick-reply {
    background: var(--c-50);
    border: 1px solid var(--border);
    color: var(--gold-dk);
    font-size: 17px; cursor: pointer;
    width: 38px; height: 38px;
    border-radius: var(--r-xs);
    display: flex; align-items: center; justify-content: center;
    align-self: flex-end;
    transition: background var(--t), border-color var(--t), color var(--t);
    font-family: var(--ff-body);
}
.btn-quick-reply:hover,
.btn-quick-reply.open {
    background: var(--gold-pale);
    border-color: var(--gold);
    color: var(--gold-dk);
}

/* Dropdown panel — identik admin */
.qr-dropdown {
    display: none;
    position: absolute;
    bottom: calc(100% + 8px);
    left: 0;
    width: 320px;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    box-shadow: var(--sh-xl);
    overflow: hidden;
    z-index: 600;
}
.qr-dropdown.open {
    display: block;
    animation: qrIn .18s var(--ease);
}
@keyframes qrIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Dropdown header — identik admin ("— JAWABAN CEPAT") */
.qr-dropdown-head {
    padding: 10px 14px 8px;
    border-bottom: 1px solid var(--border);
    font-size: 9px; font-weight: 700;
    letter-spacing: 2px; text-transform: uppercase;
    color: var(--gold-dk);
    display: flex; align-items: center; gap: 6px;
    font-family: var(--ff-body);
    background: var(--c-50);
}
.qr-dropdown-head::before {
    content: ''; width: 12px; height: 2px; background: var(--gold);
    flex-shrink: 0;
}

/* Dropdown scroll list */
.qr-dropdown-list {
    max-height: 300px; overflow-y: auto;
}
.qr-dropdown-list::-webkit-scrollbar { width: 3px; }
.qr-dropdown-list::-webkit-scrollbar-thumb {
    background: rgba(184,150,62,.3); border-radius: 3px;
}

/* Dropdown item — identik admin (icon + label bold berwarna + teks deskripsi) */
.qr-option {
    display: flex; align-items: flex-start; gap: 10px;
    padding: 11px 14px; cursor: pointer;
    border-bottom: 1px solid var(--c-100);
    transition: background var(--t);
    font-family: var(--ff-body);
}
.qr-option:last-child { border-bottom: none; }
.qr-option:hover { background: var(--gold-pale); }
.qr-option:active { background: rgba(184,150,62,.15); }

.qr-option-icon {
    font-size: 16px; flex-shrink: 0; margin-top: 1px;
    width: 24px; text-align: center;
}
.qr-option-body { flex: 1; min-width: 0; }
.qr-option-label {
    font-size: 11px; font-weight: 700;
    color: var(--gold-dk); margin-bottom: 2px;
}
.qr-option-text {
    font-size: 12px; color: var(--ink-lt); line-height: 1.45;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}

/* ── Attach button ── */
.btn-attach {
    background: var(--c-50); border: 1px solid var(--border);
    color: var(--ink-lt); font-size: 17px; cursor: pointer;
    width: 38px; height: 38px; border-radius: var(--r-xs);
    display: flex; align-items: center; justify-content: center;
    align-self: flex-end; flex-shrink: 0;
    transition: background var(--t), border-color var(--t), color var(--t);
}
.btn-attach:hover { background: var(--gold-pale); border-color: var(--gold); color: var(--gold-dk); }

/* ── Input bar ── */
.input-bar {
    padding: 12px 14px; border-top: 1px solid var(--border);
    display: flex; gap: 8px; align-items: flex-end;
    background: var(--white); position: relative;
}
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

/* ── Toast ── */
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

/* ── Validation Modal ── */
#chatValidModal {
    position: fixed; inset: 0; z-index: 19999;
    background: rgba(28,26,22,.6);
    backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
    display: none; align-items: center; justify-content: center;
    padding: 20px;
}
#chatValidModal.active { display: flex; }
#chatValidBox {
    background: var(--white);
    border-radius: var(--r-lg);
    width: 92%; max-width: 380px;
    overflow: hidden; box-shadow: var(--sh-xl);
    animation: cvIn .3s var(--spring) both;
}
@keyframes cvIn {
    from { transform: translateY(24px) scale(.96); opacity: 0; }
    to   { transform: translateY(0) scale(1); opacity: 1; }
}
.cvm-strip  { height: 4px; width: 100%; }
.cvm-body   { padding: 26px 26px 18px; text-align: center; }
.cvm-icon   { font-size: 42px; line-height: 1; margin-bottom: 12px; }
.cvm-title  { font-size: 15px; font-weight: 700; color: var(--ink-dk); margin-bottom: 6px; letter-spacing: .2px; }
.cvm-msg    { font-size: 13px; color: var(--ink-lt); line-height: 1.7; }
.cvm-footer { padding: 0 26px 24px; display: flex; justify-content: center; }
.cvm-btn {
    padding: 10px 44px; border: none; border-radius: var(--r-xs);
    font-size: 13px; font-weight: 600; cursor: pointer; letter-spacing: .4px;
    color: var(--white); font-family: var(--ff-body);
    transition: opacity .2s, transform .18s;
}
.cvm-btn:hover { opacity: .88; transform: translateY(-1px); }

/* ── Reveal animation ── */
.chat-reveal { opacity: 0; transform: translateY(16px); animation: cReveal .45s var(--ease) forwards; }
@keyframes cReveal { to { opacity: 1; transform: translateY(0); } }
.delay-1 { animation-delay: .08s; }

/* ── Responsive ── */
@media(max-width: 576px) {
    .chat-panel-header { padding: 14px 14px; gap: 10px; }
    .chat-messages { padding: 14px 12px; min-height: 320px; }
    .msg-bubble, .msg-media { max-width: 84%; }
    .input-bar { padding: 10px 10px; gap: 6px; }
    .btn-quick-reply, .btn-attach { width: 34px; height: 34px; font-size: 15px; }
    .qr-dropdown { width: 280px; left: auto; right: 0; }
    .btn-send { width: 40px; height: 40px; }
}
</style>

<!-- ════ VALIDATION MODAL ════ -->
<div id="chatValidModal" onclick="if(event.target===this)closeChatModal()">
    <div id="chatValidBox">
        <div class="cvm-strip" id="cvmStrip"></div>
        <div class="cvm-body">
            <div class="cvm-icon"  id="cvmIcon"></div>
            <div class="cvm-title" id="cvmTitle"></div>
            <div class="cvm-msg"   id="cvmMsg"></div>
        </div>
        <div class="cvm-footer">
            <button class="cvm-btn" id="cvmBtn" onclick="closeChatModal()">Oke, Mengerti</button>
        </div>
    </div>
</div>

<!-- ════ TOAST ════ -->
<div class="chat-toast" id="chatToast">
    <span id="chatToastIcon"></span>
    <span id="chatToastMsg"></span>
</div>

<div class="chat-wrapper">

    <!-- Eyebrow + judul -->
    <div class="chat-reveal" style="margin-bottom:16px">
        <span class="cd-eyebrow">Layanan Pelanggan</span>
        <div class="cd-title">Chat dengan Toko</div>
    </div>

    <!-- Order badge -->
    <?php if ($orderId): ?>
    <div class="chat-order-badge chat-reveal delay-1">
        <i class="bi bi-receipt" style="font-size:14px"></i>
        Chat terkait pesanan <strong>#<?= esc($chat['order_id']) ?></strong>
        <a href="/shop/riwayat/detail/<?= esc($orderId) ?>">Lihat Pesanan →</a>
    </div>
    <?php endif; ?>

    <!-- ════ CHAT PANEL ════ -->
    <div class="chat-panel chat-reveal delay-1">

        <!-- Header -->
        <div class="chat-panel-header">
            <div class="cph-avatar">🪑</div>
            <div class="cph-info">
                <div class="cph-name">K-ZOR Interior</div>
                <div class="cph-sub">Admin akan membalas segera</div>
            </div>
            <div class="cph-online"></div>
        </div>

        <!-- Messages -->
        <div class="chat-messages" id="chatBox">
            <?php if (empty($messages)): ?>
            <div class="chat-empty" id="chatEmpty">
                <div class="chat-empty-icon">💬</div>
                <p>Belum ada pesan.<br>Mulai chat sekarang!</p>
            </div>
            <?php else: ?>
                <?php foreach ($messages as $msg):
                    $isMe = $msg['sender'] === 'customer';
                    $hhmm = date('d/m H:i', strtotime($msg['created_at']));
                    $murl = !empty($msg['media']) ? '/uploads/chat/' . esc($msg['media']) : null;
                    ?>
                <div class="msg-group <?= $isMe ? 'msg-right' : 'msg-left' ?>">
                    <?php if (!$isMe): ?>
                    <div class="msg-sender-label">K-ZOR Interior</div>
                    <?php endif; ?>
                    <div class="msg-row-inner">
                        <?php if (!$isMe): ?>
                        <div class="msg-av store-av">
                            <i class="bi bi-shop-window" style="font-size:12px"></i>
                        </div>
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
                            <div class="msg-time <?= $isMe ? 'right' : '' ?>"><?= $hhmm ?></div>
                        </div>
                        <?php if ($isMe): ?>
                        <div class="msg-av customer">👤</div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
            <div id="typingWrap"></div>
        </div>

        <!-- Preview strip -->
        <div class="preview-strip" id="previewStrip">
            <div id="previewList" style="display:flex;gap:8px;flex-wrap:wrap;align-items:flex-start;"></div>
        </div>

        <!-- Attach info bar -->
        <div class="attach-info-bar">
            <i class="bi bi-info-circle"></i>
            <span>
                📷 Foto maks <strong>5 file</strong>, tiap file &le; <strong>5 MB</strong> (JPG/PNG/WEBP/GIF)
                &nbsp;&middot;&nbsp;
                🎬 Video maks <strong>1 file</strong> &le; <strong>30 MB</strong> (MP4/MOV/WEBM)
                &nbsp;&middot;&nbsp;
                <strong>Shift+Enter</strong> = baris baru
            </span>
        </div>

        <!-- ════ INPUT BAR: [⚡ QR] [📎 Attach] [Textarea] [Send] ════ -->
        <div class="input-bar">

            <!-- ════ QUICK REPLY DROPDOWN — identik admin/chat/detail ════ -->
            <div class="qr-wrap" id="qrWrap">
                <button class="btn-quick-reply" id="qrToggle"
                        title="Pertanyaan Cepat"
                        onclick="toggleQR(event)">
                    <i class="bi bi-lightning-charge-fill"></i>
                </button>

                <div class="qr-dropdown" id="qrDropdown">
                    <div class="qr-dropdown-head">Pertanyaan Cepat</div>
                    <div class="qr-dropdown-list" id="qrList">
                        <!-- Diisi oleh JavaScript — render identik admin -->
                    </div>
                </div>
            </div>

            <!-- File attach -->
            <label for="fileInput" class="btn-attach" title="Lampirkan foto / video">
                <i class="bi bi-paperclip"></i>
            </label>
            <input type="file" id="fileInput"
                   accept="image/jpeg,image/png,image/webp,image/gif,video/mp4,video/quicktime,video/webm"
                   multiple style="display:none" onchange="handleFile(this)">

            <!-- Textarea -->
            <textarea id="pesanInput" rows="1"
                      placeholder="Ketik pesan... (Enter kirim, Shift+Enter baris baru)"
                      oninput="autoResize(this)"></textarea>

            <!-- Send -->
            <button class="btn-send" id="btnSend" onclick="kirimPesan()" title="Kirim (Enter)">
                <i class="bi bi-send-fill" style="margin-left:2px"></i>
            </button>

        </div><!-- .input-bar -->

    </div><!-- .chat-panel -->

</div><!-- .chat-wrapper -->

<script>
/* ══════════════════════════════
   CONFIG
══════════════════════════════ */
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

/* ══════════════════════════════
   QUICK REPLY DATA
   — konteks pelanggan/customer
   — identik struktur dengan admin
══════════════════════════════ */
var QR_DATA = [
    { icon: '📦', label: 'Status Pengiriman',   text: 'Kapan pesanan saya dikirim? Mohon info status pengirimannya.' },
    { icon: '💳', label: 'Cek Bukti Bayar',     text: 'Apakah bukti pembayaran saya sudah diterima dan diproses?' },
    { icon: '📍', label: 'Ubah Alamat',         text: 'Saya ingin mengubah alamat pengiriman pesanan saya.' },
    { icon: '🎨', label: 'Tanya Varian',        text: 'Apakah produk ini tersedia dalam warna atau ukuran lain?' },
    { icon: '🔄', label: 'Retur & Garansi',     text: 'Bagaimana prosedur pengembalian barang dan klaim garansi?' },
    { icon: '🚚', label: 'Tanya Ongkir',        text: 'Berapa estimasi ongkos kirim ke alamat saya?' },
    { icon: '🪑', label: 'Info Produk',         text: 'Saya ingin tahu lebih detail tentang bahan dan dimensi produk ini.' },
    { icon: '⏰', label: 'Estimasi Tiba',       text: 'Kapan perkiraan barang tiba setelah pembayaran dikonfirmasi?' },
    { icon: '🔧', label: 'Jasa Perakitan',      text: 'Apakah tersedia jasa perakitan furniture? Bagaimana cara memesannya?' },
    { icon: '💰', label: 'Diskon & Promo',      text: 'Apakah ada promo atau diskon yang sedang berlaku saat ini?' },
];

/* ══════════════════════════════
   RENDER QUICK REPLY LIST
   — identik admin: icon + label bold + teks preview
══════════════════════════════ */
(function() {
    var list = document.getElementById('qrList');
    QR_DATA.forEach(function(item) {
        var el = document.createElement('div');
        el.className = 'qr-option';
        el.innerHTML =
            '<span class="qr-option-icon">' + item.icon + '</span>' +
            '<div class="qr-option-body">' +
                '<div class="qr-option-label">' + item.label + '</div>' +
                '<div class="qr-option-text">'  + item.text  + '</div>' +
            '</div>';
        el.onclick = function() { setQuickReply(item.text); };
        list.appendChild(el);
    });
})();

function toggleQR(e) {
    e.stopPropagation();
    var dd  = document.getElementById('qrDropdown');
    var btn = document.getElementById('qrToggle');
    dd.classList.toggle('open');
    btn.classList.toggle('open');
}

/* Tutup dropdown saat klik di luar */
document.addEventListener('click', function(e) {
    var wrap = document.getElementById('qrWrap');
    if (wrap && !wrap.contains(e.target)) {
        document.getElementById('qrDropdown').classList.remove('open');
        document.getElementById('qrToggle').classList.remove('open');
    }
});

/* Isi textarea + tutup dropdown */
function setQuickReply(text) {
    var input = document.getElementById('pesanInput');
    input.value = text;
    autoResize(input);
    input.focus();
    input.setSelectionRange(text.length, text.length);
    document.getElementById('qrDropdown').classList.remove('open');
    document.getElementById('qrToggle').classList.remove('open');
}

/* ══════════════════════════════
   VALIDATION MODAL
══════════════════════════════ */
function showChatModal(type, title, msg) {
    var cfg = {
        error: { strip: '#EF4444', icon: '❌', btn: '#EF4444' },
        warn:  { strip: '#B45309', icon: '⚠️', btn: '#B45309' },
        ok:    { strip: '#22C55E', icon: '✅', btn: '#15803D' },
    };
    var c = cfg[type] || cfg.warn;
    document.getElementById('cvmStrip').style.background = c.strip;
    document.getElementById('cvmIcon').textContent       = c.icon;
    document.getElementById('cvmTitle').textContent      = title;
    document.getElementById('cvmMsg').textContent        = msg;
    document.getElementById('cvmBtn').style.background   = c.btn;
    document.getElementById('chatValidModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeChatModal() {
    document.getElementById('chatValidModal').classList.remove('active');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeChatModal();
});

/* ══════════════════════════════
   TOAST — notif ringan
══════════════════════════════ */
var _toastTimer = null;
function showToast(msg, type) {
    var icons = { error: '❌', warn: '⚠️', ok: '✅', '': 'ℹ️' };
    document.getElementById('chatToastIcon').textContent = icons[type || ''] || 'ℹ️';
    document.getElementById('chatToastMsg').textContent  = msg;
    var t = document.getElementById('chatToast');
    t.className = 'chat-toast show ' + (type || '');
    clearTimeout(_toastTimer);
    _toastTimer = setTimeout(function() { t.className = 'chat-toast'; }, 3800);
}

/* ══════════════════════════════
   HELPERS
══════════════════════════════ */
function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = Math.min(el.scrollHeight, 100) + 'px';
}
function scrollBottom() {
    var b = document.getElementById('chatBox');
    b.scrollTop = b.scrollHeight;
}
scrollBottom();

function escHtml(s) {
    return String(s)
        .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
        .replace(/\n/g, '<br>');
}
function pad(n) { return String(n).padStart(2, '0'); }
function nowStr() {
    var d = new Date();
    return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) +
           ' ' + pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds());
}
function fmtTime(s) {
    var d = new Date(s.replace(' ', 'T'));
    return pad(d.getDate()) + '/' + pad(d.getMonth() + 1) +
           ' ' + pad(d.getHours()) + ':' + pad(d.getMinutes());
}
function fmtSize(b) {
    return b < 1048576 ? (b / 1024).toFixed(0) + ' KB' : (b / 1048576).toFixed(1) + ' MB';
}
function getExt(f) { return f.name.split('.').pop().toLowerCase(); }

/* ══════════════════════════════
   FILE VALIDATION
══════════════════════════════ */
function validateFile(f) {
    var ext   = getExt(f);
    var isImg = ALLOWED_IMG.includes(ext);
    var isVid = ALLOWED_VID.includes(ext);

    if (!isImg && !isVid) {
        showChatModal('error', 'Format Tidak Didukung',
            'Format ".' + ext + '" belum didukung.\nGunakan JPG/PNG/WEBP/GIF untuk foto, atau MP4/MOV/WEBM untuk video.');
        return null;
    }
    if (isImg && f.size > MAX_IMG_SIZE) {
        showChatModal('error', 'Foto Terlalu Besar',
            'File "' + f.name + '" berukuran ' + fmtSize(f.size) + '.\nMaksimal 5 MB per foto.');
        return null;
    }
    if (isVid && f.size > MAX_VID_SIZE) {
        showChatModal('error', 'Video Terlalu Besar',
            'File "' + f.name + '" berukuran ' + fmtSize(f.size) + '.\nMaksimal 30 MB per video.');
        return null;
    }
    return isImg ? 'image' : 'video';
}

function handleFile(input) {
    var files = Array.from(input.files);
    var photos = [], videos = [];

    for (var i = 0; i < files.length; i++) {
        var type = validateFile(files[i]);
        if (!type) { input.value = ''; return; }
        if (type === 'image') photos.push(files[i]);
        else videos.push(files[i]);
    }

    if (photos.length > 0 && (selectedVideo || videos.length > 0)) {
        showChatModal('warn', 'Tidak Bisa Dicampur',
            'Foto dan video tidak bisa dikirim bersamaan.\nKirim secara terpisah ya!');
        input.value = ''; return;
    }
    if (videos.length > 0 && selectedFiles.length > 0) {
        showChatModal('warn', 'Tidak Bisa Dicampur',
            'Hapus foto yang sudah dipilih sebelum menambahkan video.');
        input.value = ''; return;
    }
    if (photos.length + selectedFiles.length > MAX_PHOTOS) {
        showChatModal('warn', 'Batas Foto Tercapai',
            'Maksimal ' + MAX_PHOTOS + ' foto sekaligus.\nKamu sudah memilih ' + selectedFiles.length + ' foto.');
        input.value = ''; return;
    }
    if (videos.length > 1 || (selectedVideo && videos.length > 0)) {
        showChatModal('warn', 'Batas Video Tercapai',
            'Maksimal 1 video per pengiriman.');
        input.value = ''; return;
    }

    photos.forEach(function(f) { selectedFiles.push(f); });
    if (videos.length > 0) selectedVideo = videos[0];

    showToast((selectedVideo ? 1 : selectedFiles.length) + ' file siap dikirim.', 'ok');
    renderPreview();
    input.value = '';
}

/* ══════════════════════════════
   PREVIEW STRIP
══════════════════════════════ */
function renderPreview() {
    var strip = document.getElementById('previewStrip');
    var list  = document.getElementById('previewList');
    list.innerHTML = '';

    var all = selectedVideo ? [selectedVideo] : selectedFiles;
    if (!all.length) { strip.classList.remove('show'); return; }
    strip.classList.add('show');

    all.forEach(function(f) {
        var url   = URL.createObjectURL(f);
        var isImg = f.type.startsWith('image/');

        var thumb = document.createElement('div');
        thumb.className = 'preview-thumb';

        var el = document.createElement(isImg ? 'img' : 'video');
        el.src = url;
        if (!isImg) el.muted = true;

        var info = document.createElement('div');
        info.className   = 'preview-thumb-info';
        info.textContent = fmtSize(f.size);
        info.title       = f.name + ' (' + fmtSize(f.size) + ')';

        var del = document.createElement('button');
        del.className = 'preview-thumb-del';
        del.innerHTML = '&times;';
        del.title     = 'Hapus ' + f.name;
        del.onclick   = function() {
            if (selectedVideo === f) selectedVideo = null;
            else selectedFiles = selectedFiles.filter(function(x) { return x !== f; });
            renderPreview();
        };

        thumb.appendChild(el);
        thumb.appendChild(del);
        thumb.appendChild(info);
        list.appendChild(thumb);
    });
}

/* ══════════════════════════════
   BUILD MESSAGE HTML
══════════════════════════════ */
function buildMsg(msg, sender) {
    var isMe   = sender === 'customer';
    var side   = isMe ? 'msg-right' : 'msg-left';
    var hhmm   = fmtTime(msg.created_at);
    var murl   = msg._blobUrl || (msg.media ? '/uploads/chat/' + msg.media : null);
    var tAlign = isMe ? 'right' : '';

    var avLeft  = !isMe
        ? '<div class="msg-av store-av"><i class="bi bi-shop-window" style="font-size:12px"></i></div>'
        : '';
    var avRight = isMe
        ? '<div class="msg-av customer">👤</div>'
        : '';
    var label = !isMe
        ? '<div class="msg-sender-label">K-ZOR Interior</div>'
        : '';

    var content = '';
    if (murl) {
        content = '<div class="msg-media">';
        if ((msg.media_type || '') === 'video')
            content += '<video src="' + murl + '" controls></video>';
        else
            content += '<img src="' + murl + '" onclick="window.open(\'' + murl + '\',\'_blank\')">';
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
                       '<div class="msg-time ' + tAlign + '">' + hhmm + '</div>' +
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
    document.getElementById('chatBox')
            .insertBefore(wrap.firstChild, document.getElementById('typingWrap'));
    scrollBottom();
}

/* ══════════════════════════════
   KIRIM PESAN
══════════════════════════════ */
async function kirimPesan() {
    if (isSending) return;

    var input  = document.getElementById('pesanInput');
    var btn    = document.getElementById('btnSend');
    var pesan  = input.value.trim();
    var toSend = selectedVideo ? [selectedVideo] : [...selectedFiles];

    if (!pesan && toSend.length === 0) {
        showToast('Tulis pesan atau pilih foto/video terlebih dahulu.', 'warn');
        return;
    }

    isSending    = true;
    btn.disabled = true;
    input.value  = '';
    input.style.height = 'auto';
    selectedFiles = [];
    selectedVideo = null;
    renderPreview();

    if (toSend.length > 0) {
        toSend.forEach(function(f, i) {
            appendMsg({
                pesan:      i === 0 ? pesan : '',
                created_at: nowStr(),
                media:      null,
                media_type: f.type.startsWith('image/') ? 'image' : 'video',
                _blobUrl:   URL.createObjectURL(f)
            }, 'customer');
        });
        for (var j = 0; j < toSend.length; j++) {
            var fd = new FormData();
            fd.append('chat_id', CHAT_ID);
            fd.append('pesan', j === 0 ? pesan : '');
            fd.append(CSRF_NAME, CSRF_VALUE);
            fd.append('media', toSend[j]);
            try { await fetch('/chat/send', { method: 'POST', body: fd }); }
            catch(e) { console.error(e); }
        }
    } else {
        appendMsg({ pesan: pesan, created_at: nowStr(), media: null, media_type: null }, 'customer');
        var p = new URLSearchParams();
        p.append('chat_id', CHAT_ID);
        p.append('pesan', pesan);
        p.append(CSRF_NAME, CSRF_VALUE);
        try {
            await fetch('/chat/send', {
                method:  'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body:    p.toString()
            });
        } catch(e) { console.error(e); }
    }

    isSending    = false;
    btn.disabled = false;
    input.focus();
}

/* Enter = kirim, Shift+Enter = baris baru */
document.getElementById('pesanInput').addEventListener('keydown', function(e) {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); kirimPesan(); }
});

/* ══════════════════════════════
   POLLING — terima pesan admin
══════════════════════════════ */
setInterval(function() {
    fetch('/chat/poll/' + CHAT_ID + '?last_id=' + lastId)
        .then(function(r) { return r.json(); })
        .then(function(msgs) {
            msgs.forEach(function(m) {
                if (m.sender === 'admin') appendMsg(m, 'admin');
                if (parseInt(m.id) > lastId) lastId = parseInt(m.id);
            });
        })
        .catch(function() {});
}, 4000);
</script>

<?php $this->endSection() ?>
