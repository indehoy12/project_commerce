<?php $this->extend('layouts/admin') ?>
<?php $this->section('content') ?>

<style>
/* ═══════════════════════════════════════
   CHAT LIST — K-ZOR Admin
   Selaras penuh dengan layouts/admin.php
═══════════════════════════════════════ */

.cl-eyebrow {
    display: block; font-size: 9px; font-weight: 700;
    letter-spacing: 3px; text-transform: uppercase;
    color: var(--gold); margin-bottom: 4px;
}
.cl-section-title {
    font-family: var(--ff-display);
    font-size: clamp(1.4rem, 2.5vw, 2rem);
    font-weight: 600; color: var(--ink-dk); line-height: 1.2;
}

/* ── Stat pill ── */
.cl-stat-row {
    display: flex; align-items: center; gap: 10px;
    margin-top: 6px; flex-wrap: wrap;
}
.cl-stat-pill {
    display: inline-flex; align-items: center; gap: 5px;
    border-radius: 20px; padding: 3px 12px;
    font-size: 11px; font-weight: 700; border: 1px solid;
}
.cl-stat-pill.total {
    background: var(--c-50); border-color: var(--smoke);
    color: var(--ink-lt);
}
.cl-stat-pill.unread {
    background: var(--gold-pale); border-color: rgba(184,150,62,.3);
    color: var(--gold-dk);
}
.cl-live-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: var(--gold);
    animation: liveKzr 1.6s ease-in-out infinite;
    flex-shrink: 0;
}
@keyframes liveKzr { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.4;transform:scale(.75)} }

/* ── Search & Filter ── */
.cl-toolbar {
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--r-md); padding: 14px 18px;
    display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
    box-shadow: var(--sh-xs); margin-bottom: 16px;
}
.cl-search-wrap { position: relative; flex: 1; min-width: 200px; }
.cl-search-wrap i {
    position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
    color: var(--muted); font-size: 13px; pointer-events: none;
}
.cl-search {
    width: 100%; padding: 8px 12px 8px 34px;
    border: 1px solid var(--border); border-radius: var(--r-xs);
    font-family: var(--ff-body); font-size: 13px;
    color: var(--ink); background: var(--c-50); outline: none;
    transition: border-color var(--t), box-shadow var(--t), background var(--t);
}
.cl-search:focus {
    border-color: var(--gold); background: var(--white);
    box-shadow: 0 0 0 3px rgba(184,150,62,.1);
}
.cl-filter-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px; border-radius: var(--r-xs);
    border: 1px solid var(--border); background: var(--c-50);
    color: var(--ink-lt); font-size: 12px; font-weight: 600;
    cursor: pointer; font-family: var(--ff-body);
    transition: border-color var(--t), color var(--t), background var(--t);
}
.cl-filter-btn:hover { border-color: var(--gold); color: var(--gold-dk); background: var(--gold-pale); }
.cl-filter-btn.active { border-color: var(--gold); color: var(--gold-dk); background: var(--gold-pale); }

/* ── Chat items ── */
.cl-list { display: flex; flex-direction: column; gap: 6px; }

.cl-item {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    padding: 14px 18px;
    display: flex; align-items: center; gap: 14px;
    text-decoration: none; color: inherit;
    transition: border-color var(--t), box-shadow var(--t), transform var(--t), background var(--t);
    position: relative; overflow: hidden;
}
.cl-item::before {
    content: ''; position: absolute; left: 0; top: 0; bottom: 0;
    width: 0; background: var(--gold);
    transition: width var(--t);
}
.cl-item:hover {
    border-color: rgba(184,150,62,.4);
    box-shadow: var(--sh-md);
    transform: translateY(-1px);
    color: inherit; text-decoration: none;
}
.cl-item.unread {
    background: var(--gold-pale);
    border-color: rgba(184,150,62,.35);
    border-left-width: 3px;
}
.cl-item.unread::before { width: 3px; }

/* ── Avatar ── */
.cl-avatar {
    width: 46px; height: 46px; border-radius: 50%;
    background: var(--ink-dk);
    display: flex; align-items: center; justify-content: center;
    font-family: var(--ff-display); font-size: 19px; font-weight: 600;
    color: var(--gold-lt); flex-shrink: 0;
    border: 1.5px solid var(--smoke);
    transition: box-shadow var(--t);
    position: relative;
}
.cl-item:hover .cl-avatar { box-shadow: 0 0 0 3px rgba(184,150,62,.18); }
.cl-item.unread .cl-avatar { background: var(--gold-dk); color: var(--white); }
.cl-avatar-online {
    position: absolute; bottom: 1px; right: 1px;
    width: 10px; height: 10px; border-radius: 50%;
    background: #22C55E; border: 2px solid var(--white);
}

/* ── Meta ── */
.cl-meta { flex: 1; min-width: 0; }
.cl-name-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 3px; }
.cl-name { font-weight: 600; font-size: 14px; color: var(--ink-dk); }
.cl-order-badge {
    display: inline-flex; align-items: center; gap: 4px;
    background: var(--gold-pale); border: 1px solid rgba(184,150,62,.25);
    border-radius: var(--r-xs); padding: 2px 8px;
    font-size: 10px; font-weight: 700; color: var(--gold-dk);
    font-family: var(--ff-body);
}
.cl-general-badge {
    display: inline-flex; align-items: center; gap: 4px;
    background: var(--c-100); border: 1px solid var(--smoke);
    border-radius: var(--r-xs); padding: 2px 8px;
    font-size: 10px; font-weight: 700; color: var(--ink-lt);
    font-family: var(--ff-body);
}
.cl-last {
    font-size: 12.5px; color: var(--muted);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    max-width: 440px; font-family: var(--ff-body);
}
.cl-last.customer-last { color: var(--ink); font-weight: 500; }
.cl-media-indicator {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 12px; color: var(--gold-dk);
}

/* ── Right col ── */
.cl-right { display: flex; flex-direction: column; align-items: flex-end; gap: 6px; flex-shrink: 0; }
.cl-time { font-size: 11px; color: var(--muted); font-family: var(--ff-body); white-space: nowrap; }
.cl-new-badge {
    display: inline-flex; align-items: center; gap: 4px;
    background: var(--gold); color: var(--white);
    border-radius: 20px; padding: 2px 9px;
    font-size: 10px; font-weight: 700; font-family: var(--ff-body);
}

/* ── Divider gold ── */
.dash-gold-divider {
    height: 1px;
    background: linear-gradient(to right, transparent, var(--gold), transparent);
    margin: 16px 0;
}

/* ── Empty state ── */
.cl-empty {
    text-align: center; padding: 70px 20px;
    background: var(--card); border: 1px solid var(--border);
    border-radius: var(--r-lg); box-shadow: var(--sh-sm);
}
.cl-empty-icon { font-size: 52px; display: block; margin-bottom: 14px; }
.cl-empty-title {
    font-family: var(--ff-display); font-size: 1.35rem; font-weight: 600;
    color: var(--ink-dk); margin-bottom: 6px;
}
.cl-empty-sub { font-size: 13px; color: var(--muted); font-family: var(--ff-body); }

/* ── Reveal ── */
.cl-reveal { opacity:0; transform:translateY(16px); animation:clReveal .45s var(--ease) forwards; }
@keyframes clReveal { to{opacity:1;transform:translateY(0)} }
.delay-1 { animation-delay:.06s; }
.delay-2 { animation-delay:.12s; }

@media(max-width:576px){
    .cl-item { padding: 12px 14px; gap: 10px; }
    .cl-avatar { width: 38px; height: 38px; font-size: 15px; }
    .cl-name { font-size: 13px; }
    .cl-last { max-width: 190px; font-size: 12px; }
    .cl-toolbar { flex-direction: column; align-items: stretch; }
}
</style>

<!-- ════════════ HEADER ════════════ -->
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 cl-reveal">
    <div>
        <span class="cl-eyebrow">Layanan Pelanggan</span>
        <h1 class="cl-section-title">Chat Pelanggan</h1>
        <div class="cl-stat-row">
            <span class="cl-stat-pill total">
                <i class="bi bi-chat-dots"></i>
                <?= count($chats) ?> percakapan
            </span>
            <?php if ($unreadCount > 0): ?>
            <span class="cl-stat-pill unread">
                <span class="cl-live-dot"></span>
                <?= $unreadCount ?> belum dibaca
            </span>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ════════════ TOOLBAR ════════════ -->
<div class="cl-toolbar cl-reveal delay-1">
    <div class="cl-search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" class="cl-search" id="clSearch"
               placeholder="Cari nama pelanggan atau pesanan...">
    </div>
    <button class="cl-filter-btn active" data-filter="all" onclick="setFilter(this,'all')">
        <i class="bi bi-grid-3x3-gap"></i> Semua
    </button>
    <button class="cl-filter-btn" data-filter="unread" onclick="setFilter(this,'unread')">
        <i class="bi bi-envelope-fill"></i> Belum Dibaca
    </button>
    <button class="cl-filter-btn" data-filter="read" onclick="setFilter(this,'read')">
        <i class="bi bi-envelope-open"></i> Sudah Dibaca
    </button>
</div>

<div class="dash-gold-divider"></div>

<!-- ════════════ CHAT LIST ════════════ -->
<?php if (empty($chats)): ?>
<div class="cl-empty cl-reveal delay-2">
    <span class="cl-empty-icon">💬</span>
    <div class="cl-empty-title">Belum ada chat masuk</div>
    <p class="cl-empty-sub">Chat dari pelanggan akan muncul di sini secara otomatis.</p>
</div>

<?php else: ?>

<div class="cl-list cl-reveal delay-2" id="clList">
    <?php foreach ($chats as $idx => $chat):
        $isUnread = !$chat['is_read_admin'] && $chat['last_sender'] === 'customer';
        ?>
    <a href="/admin/chat/<?= $chat['id'] ?>"
       class="cl-item <?= $isUnread ? 'unread' : '' ?>"
       data-unread="<?= $isUnread ? '1' : '0' ?>"
       data-name="<?= strtolower(esc($chat['customer_nama'])) ?>"
       style="animation-delay:<?= $idx * 0.035 ?>s">

        <!-- Avatar -->
        <div class="cl-avatar">
            <?= strtoupper(mb_substr($chat['customer_nama'], 0, 1)) ?>
        </div>

        <!-- Meta -->
        <div class="cl-meta">
            <div class="cl-name-row">
                <span class="cl-name"><?= esc($chat['customer_nama']) ?></span>
                <?php if ($chat['order_id']): ?>
                <span class="cl-order-badge">
                    <i class="bi bi-receipt"></i>
                    Pesanan #<?= esc($chat['order_id']) ?>
                </span>
                <?php else: ?>
                <span class="cl-general-badge">
                    <i class="bi bi-chat"></i> Umum
                </span>
                <?php endif; ?>
            </div>
            <div class="cl-last <?= $isUnread ? 'customer-last' : '' ?>">
                <?php if ($chat['last_pesan'] || !empty($chat['last_media'])): ?>
                    <?= $chat['last_sender'] === 'admin' ? '<span style="color:var(--muted)">Anda: </span>' : '' ?>
                    <?php if (!empty($chat['last_media'])): ?>
                        <?php $mtype = $chat['last_media_type'] ?? 'image'; ?>
                        <span class="cl-media-indicator">
                            <i class="bi bi-<?= $mtype === 'video' ? 'camera-video' : 'image' ?>"></i>
                            <?= $mtype === 'video' ? 'Video' : 'Foto' ?>
                        </span>
                        <?php if ($chat['last_pesan']): ?>
                            &ensp;<?= esc(mb_substr($chat['last_pesan'], 0, 50)) ?><?= mb_strlen($chat['last_pesan']) > 50 ? '…' : '' ?>
                        <?php endif; ?>
                    <?php else: ?>
                        <?= esc(mb_substr($chat['last_pesan'], 0, 90)) ?><?= mb_strlen($chat['last_pesan']) > 90 ? '…' : '' ?>
                    <?php endif; ?>
                <?php else: ?>
                    <em>Belum ada pesan</em>
                <?php endif; ?>
            </div>
        </div>

        <!-- Right -->
        <div class="cl-right">
            <span class="cl-time">
                <?= date('d/m H:i', strtotime($chat['last_message_at'])) ?>
            </span>
            <?php if ($isUnread): ?>
            <span class="cl-new-badge"><i class="bi bi-envelope-fill"></i> Baru</span>
            <?php endif; ?>
        </div>

    </a>
    <?php endforeach; ?>
</div>

<!-- Empty filtered -->
<div id="clEmptyFiltered" style="display:none">
    <div class="cl-empty">
        <span class="cl-empty-icon">🔍</span>
        <div class="cl-empty-title">Tidak ada hasil</div>
        <p class="cl-empty-sub">Coba ubah kata kunci atau filter pencarian.</p>
    </div>
</div>

<?php endif; ?>

<script>
/* ── Search & Filter ── */
var activeFilter = 'all';

function setFilter(btn, f) {
    activeFilter = f;
    document.querySelectorAll('.cl-filter-btn').forEach(function(b){ b.classList.remove('active'); });
    btn.classList.add('active');
    applyFilter();
}

document.getElementById('clSearch')?.addEventListener('input', applyFilter);

function applyFilter() {
    var q     = (document.getElementById('clSearch')?.value || '').toLowerCase().trim();
    var items = document.querySelectorAll('#clList .cl-item');
    var visible = 0;
    items.forEach(function(el){
        var name    = el.dataset.name || '';
        var unread  = el.dataset.unread === '1';
        var matchQ  = !q || name.includes(q);
        var matchF  = activeFilter === 'all' ||
                      (activeFilter === 'unread' && unread) ||
                      (activeFilter === 'read'   && !unread);
        var show = matchQ && matchF;
        el.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    var ef = document.getElementById('clEmptyFiltered');
    if (ef) ef.style.display = visible === 0 ? '' : 'none';
}
</script>

<?php $this->endSection() ?>
