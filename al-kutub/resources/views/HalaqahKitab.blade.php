@extends('TemplateUser')

@section('meta_tags')
<meta name="robots" content="noindex,follow" />
<title>Halaqah — {{ $kitab->judul }} | Al-Kutub</title>
@endsection

@section('konten')
@php($uid = auth()->id())

<style>
    /* Override global container to remove bottom padding on halaqah page */
    body > .container {
        padding-bottom: 0 !important;
    }

    .halaqah-page {
        max-width: 1140px;
        margin: 0 auto;
        width: 100%;
    }
    .halaqah-topbar {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }
    .halaqah-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 14px;
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        color: var(--text-color);
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        transition: 0.2s;
    }
    .halaqah-back:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
    }
    .halaqah-book {
        flex: 1;
        min-width: 0;
    }
    .halaqah-book h1 {
        font-size: 1.15rem;
        font-weight: 800;
        margin: 0 0 4px 0;
        color: var(--text-color);
        line-height: 1.25;
    }
    .halaqah-book p {
        margin: 0;
        font-size: 12px;
        color: var(--light-text);
    }
    .halaqah-new-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 14px;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        color: #fff;
        font-weight: 700;
        font-size: 13px;
        border: none;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(27, 94, 59, 0.25);
    }
    .halaqah-new-btn:hover { filter: brightness(1.05); }

    .halaqah-shell {
        display: grid;
        grid-template-columns: minmax(0, 280px) minmax(0, 1fr);
        gap: 0;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid var(--border-color);
        background: var(--card-bg);
        box-shadow: 0 8px 32px rgba(15, 60, 35, 0.08);
        height: calc(100svh - 64px - 88px - 48px); /* svh - navbar - topbar - page padding */
        min-height: 480px;
        max-height: 780px;
    }
    @media (max-width: 900px) {
        .halaqah-shell {
            grid-template-columns: 1fr;
            height: auto;
            max-height: none;
        }
    }

    .halaqah-sidebar {
        border-right: 1px solid var(--border-color);
        background: var(--secondary-color);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    @media (max-width: 900px) {
        .halaqah-sidebar {
            border-right: none;
            border-bottom: 1px solid var(--border-color);
            max-height: 220px;
        }
    }
    .halaqah-sidebar-head {
        padding: 14px 16px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: var(--light-text);
        text-transform: uppercase;
        border-bottom: 1px solid var(--border-color);
    }
    .halaqah-thread-scroll {
        overflow-y: auto;
        flex: 1;
    }
    .halaqah-thread {
        display: block;
        padding: 12px 14px;
        text-decoration: none;
        color: inherit;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        transition: background 0.15s;
    }
    .halaqah-thread:hover { background: rgba(27, 94, 59, 0.04); }
    .halaqah-thread.active {
        background: #fff;
        border-left: 3px solid var(--primary-color);
        padding-left: 11px;
    }
    .halaqah-thread-title {
        font-weight: 700;
        font-size: 13px;
        color: var(--text-color);
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .halaqah-thread-meta {
        margin-top: 6px;
        font-size: 11px;
        color: var(--light-text);
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .halaqah-pin {
        font-size: 10px;
        font-weight: 800;
        color: var(--accent-color);
    }

    .halaqah-main {
        display: flex;
        flex-direction: column;
        overflow: hidden;
        background: #f6f8f6;
    }
    .halaqah-chat-head {
        padding: 14px 18px;
        background: #fff;
        border-bottom: 1px solid var(--border-color);
    }
    .halaqah-chat-head h2 {
        margin: 0 0 6px 0;
        font-size: 1rem;
        font-weight: 800;
        color: var(--text-color);
    }
    .halaqah-chat-head .sub {
        font-size: 12px;
        color: var(--light-text);
    }

    .halaqah-stream {
        flex: 1;
        overflow-y: auto;
        padding: 16px 18px 100px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .msg-row {
        display: flex;
        width: 100%;
        align-items: flex-end;
        gap: 8px;
    }
    .msg-row.me { justify-content: flex-end; }

    .msg-av {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        flex-shrink: 0;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        color: #fff;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    }
    .msg-av img { width: 100%; height: 100%; object-fit: cover; }

    .msg-bubble {
        max-width: min(78%, 420px);
        padding: 10px 14px 12px;
        border-radius: 18px;
        font-size: 14px;
        line-height: 1.45;
        position: relative;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    .msg-bubble.other {
        background: #fff;
        border: 1px solid var(--border-color);
        border-bottom-left-radius: 4px;
        color: var(--text-color);
    }
    .msg-bubble.me {
        background: linear-gradient(145deg, #1B5E3B, #2D7A52);
        color: #fff;
        border-bottom-right-radius: 4px;
    }
    .msg-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 6px;
        font-size: 11px;
        font-weight: 700;
        opacity: 0.85;
    }
    .msg-bubble.me .msg-meta { color: rgba(255,255,255,0.9); }
    .msg-bubble.other .msg-meta { color: var(--text-secondary); }

    .msg-opener {
        max-width: 100%;
        background: linear-gradient(135deg, rgba(27,94,59,0.06), rgba(200,169,81,0.08));
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 14px 16px;
        margin-bottom: 8px;
    }
    .msg-opener .badge-topic {
        display: inline-block;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.06em;
        color: var(--primary-color);
        margin-bottom: 8px;
        text-transform: uppercase;
    }
    .msg-opener h3 {
        margin: 0 0 8px 0;
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--text-color);
    }
    .msg-opener .body { font-size: 14px; color: var(--text-secondary); line-height: 1.5; white-space: pre-wrap; }

    .halaqah-composer {
        position: sticky;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 12px 16px 16px;
        background: linear-gradient(180deg, transparent, #f6f8f6 18%);
        border-top: 1px solid var(--border-color);
        margin-top: auto;
    }
    .halaqah-composer-inner {
        display: flex;
        gap: 10px;
        align-items: flex-end;
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 18px;
        padding: 8px 10px 8px 14px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.06);
    }
    .halaqah-composer textarea {
        flex: 1;
        border: none;
        resize: none;
        min-height: 42px;
        max-height: 120px;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        outline: none;
        background: transparent;
        color: var(--text-color);
    }
    .halaqah-send {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        border: none;
        background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
        color: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .halaqah-send:hover { filter: brightness(1.06); }

    .halaqah-empty {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 48px 24px;
        text-align: center;
        color: var(--light-text);
    }
    .halaqah-empty i { font-size: 3rem; opacity: 0.25; margin-bottom: 12px; color: var(--primary-color); }
    .halaqah-alert {
        margin-bottom: 14px;
        padding: 12px 16px;
        border-radius: 14px;
        background: #F0F7F3;
        border: 1px solid rgba(27,94,59,0.15);
        color: var(--primary-color);
        font-size: 13px;
        font-weight: 600;
    }
    body.dark-mode .halaqah-main { background: var(--background-color); }
    body.dark-mode .halaqah-chat-head,
    body.dark-mode .msg-bubble.other { background: var(--card-bg); }
    body.dark-mode .halaqah-composer-inner { background: var(--card-bg); }

    .halaqah-toast-err {
        margin-bottom: 12px;
        padding: 12px 14px;
        border-radius: 14px;
        background: #fdecea;
        border: 1px solid #f5c6cb;
        color: #721c24;
        font-size: 13px;
        font-weight: 600;
    }
    .halaqah-send:disabled {
        opacity: 0.55;
        cursor: not-allowed;
        pointer-events: none;
    }

</style>
<br><br><br><br>
<div class="halaqah-page">
    <div id="halaqahPageBoot" style="display:none" aria-hidden="true"
         data-csrf="{{ csrf_token() }}"
         data-store-url="{{ route('discussion.store') }}"
         data-reply-url-template="{{ route('discussion.reply', ['id' => '___ID___']) }}"
         data-thread-json-template="{{ route('kitab.halaqah.thread', ['id_kitab' => $kitab->id_kitab, 'id_discussion' => '___ID___']) }}"
         data-kitab-id="{{ $kitab->id_kitab }}"></div>
    <div id="halaqahFormError" class="halaqah-toast-err" style="display:none" role="alert"></div>

    @if(session('success'))
        <div class="halaqah-alert"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
    @endif

    <div class="halaqah-topbar">
        <a href="{{ route('kitab.view', $kitab->id_kitab) }}" class="halaqah-back">
            <i class="fas fa-arrow-left"></i> Detail kitab
        </a>
        <div class="halaqah-book">
            <h1>{{ $kitab->judul }}</h1>
            <p>{{ $kitab->penulis }} · Halaqah diskusi</p>
        </div>
        <button type="button" class="halaqah-new-btn" onclick="openNewTopicSwal()">
            <i class="fas fa-plus"></i> Topik baru
        </button>
    </div>

    <div class="halaqah-shell">
        <aside class="halaqah-sidebar">
            <div class="halaqah-sidebar-head">Percakapan</div>
            <div class="halaqah-thread-scroll">
                @forelse($discussions as $d)
                    <a href="{{ route('kitab.halaqah', ['id_kitab' => $kitab->id_kitab, 't' => $d->id_discussion]) }}"
                       class="halaqah-thread {{ $activeDiscussion && $activeDiscussion->id_discussion === $d->id_discussion ? 'active' : '' }}">
                        @if($d->is_pinned)<span class="halaqah-pin"><i class="fas fa-thumbtack"></i> Disematkan</span>@endif
                        <div class="halaqah-thread-title">{{ $d->title }}</div>
                        <div class="halaqah-thread-meta">
                            <span><i class="fas fa-users"></i> {{ $d->participants_count }}</span>
                            <span>{{ $d->created_at->diffForHumans() }}</span>
                        </div>
                    </a>
                @empty
                    <div class="p-4 text-center text-muted small halaqah-thread-empty">Belum ada topik. Mulai yang pertama!</div>
                @endforelse
            </div>
        </aside>

        <main class="halaqah-main">
            @if($activeDiscussion)
                <div class="halaqah-chat-head">
                    <h2>{{ $activeDiscussion->title }}</h2>
                    <div class="sub">
                        <i class="fas fa-users text-success"></i>
                        <span id="halaqahParticipantCount">{{ $activeDiscussion->participants_count }}</span> peserta
                        · dimulai {{ $activeDiscussion->created_at->diffForHumans() }}
                    </div>
                </div>

                <div class="halaqah-stream" id="halaqahStream">
                    <div class="msg-opener">
                        <span class="badge-topic">Pembuka topik</span>
                        <div class="d-flex align-items-start gap-2">
                            <div class="msg-av" style="margin-top:4px;">
                                @if($activeDiscussion->user->profile_picture)
                                    <img src="{{ url('profile_pictures/' . $activeDiscussion->user->profile_picture) }}" alt="">
                                @else
                                    {{ strtoupper(substr($activeDiscussion->user->username, 0, 1)) }}
                                @endif
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div class="msg-meta" style="margin-bottom:4px;">
                                    <span>{{ $activeDiscussion->user->username }}</span>
                                    <span>·</span>
                                    <span>{{ $activeDiscussion->created_at->format('d M Y, H:i') }}</span>
                                </div>
                                <div class="body">{{ $activeDiscussion->content }}</div>
                            </div>
                        </div>
                    </div>

                    <div id="halaqahRepliesSeparator" style="font-size:11px;font-weight:800;letter-spacing:0.06em;color:var(--light-text);text-transform:uppercase;margin:8px 0 4px;{{ $activeDiscussion->replies->isEmpty() ? 'display:none' : '' }}">Balasan</div>

                    @foreach($activeDiscussion->replies as $reply)
                        @php($isMe = $reply->user_id === $uid)
                        <div class="msg-row {{ $isMe ? 'me' : '' }}">
                            @unless($isMe)
                                <div class="msg-av">
                                    @if($reply->user->profile_picture)
                                        <img src="{{ url('profile_pictures/' . $reply->user->profile_picture) }}" alt="">
                                    @else
                                        {{ strtoupper(substr($reply->user->username, 0, 1)) }}
                                    @endif
                                </div>
                            @endunless
                            <div class="msg-bubble {{ $isMe ? 'me' : 'other' }}">
                                <div class="msg-meta">
                                    <span>{{ $reply->user->username }}</span>
                                    <span>· {{ $reply->created_at->diffForHumans() }}</span>
                                </div>
                                <div style="white-space: pre-wrap;">{{ $reply->content }}</div>
                            </div>
                            @if($isMe)
                                <div class="msg-av">
                                    @if($reply->user->profile_picture)
                                        <img src="{{ url('profile_pictures/' . $reply->user->profile_picture) }}" alt="">
                                    @else
                                        {{ strtoupper(substr($reply->user->username, 0, 1)) }}
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="halaqah-composer">
                    <form id="halaqahReplyForm" action="{{ route('discussion.reply', $activeDiscussion->id_discussion) }}" method="POST">
                        @csrf
                        <div class="halaqah-composer-inner">
                            <textarea name="content" rows="1" placeholder="Tulis balasan…" required></textarea>
                            <button type="submit" class="halaqah-send" aria-label="Kirim">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="halaqah-empty">
                    <i class="fas fa-comments"></i>
                    <p class="mb-2 fw-bold text-dark" style="font-size:1rem;">Belum ada percakapan</p>
                    <p class="small mb-0">Buka topik dari daftar kiri atau mulai Halaqah baru.</p>
                </div>
            @endif
        </main>
    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
    function escapeHtml(s) {
        if (s == null) return '';
        return String(s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function showPageError(data) {
        var el = document.getElementById('halaqahFormError');
        if (!el) return;
        var msg = (data && data.message) ? data.message : 'Terjadi kesalahan.';
        if (data && data.errors) {
            msg = Object.keys(data.errors).map(function (k) { return data.errors[k].join(' '); }).join(' ');
        }
        el.textContent = msg;
        el.style.display = 'block';
        clearTimeout(el._hideT);
        el._hideT = setTimeout(function () { el.style.display = 'none'; }, 7000);
    }

    function hidePageError() {
        var el = document.getElementById('halaqahFormError');
        if (el) el.style.display = 'none';
    }

    function avatarInnerHtml(u) {
        if (u.avatar_url) return '<img src="' + escapeHtml(u.avatar_url) + '" alt="">';
        return escapeHtml(u.initial || '?');
    }

    function appendReplyBubble(stream, r) {
        var isMe = r.is_me === true || r.is_me === 1;
        var row = document.createElement('div');
        row.className = 'msg-row' + (isMe ? ' me' : '');
        var bubbleHtml =
            '<div class="msg-bubble ' + (isMe ? 'me' : 'other') + '">' +
            '<div class="msg-meta"><span>' + escapeHtml(r.user.username) + '</span><span>· ' + escapeHtml(r.created_human) + '</span></div>' +
            '<div style="white-space:pre-wrap">' + escapeHtml(r.content) + '</div></div>';
        if (!isMe) {
            row.innerHTML = '<div class="msg-av">' + avatarInnerHtml(r.user) + '</div>' + bubbleHtml;
        } else {
            row.innerHTML = bubbleHtml + '<div class="msg-av">' + avatarInnerHtml(r.user) + '</div>';
        }
        stream.appendChild(row);
    }

    function scrollStreamBottom() {
        var el = document.getElementById('halaqahStream');
        if (el) el.scrollTop = el.scrollHeight;
    }

    function renderReplyRowsHtml(replies) {
        if (!replies || !replies.length) return '';
        return replies.map(function (r) {
            var isMe = r.is_me === true || r.is_me === 1;
            var bubble =
                '<div class="msg-bubble ' + (isMe ? 'me' : 'other') + '">' +
                '<div class="msg-meta"><span>' + escapeHtml(r.user.username) + '</span><span>· ' +
                escapeHtml(r.created_human) + '</span></div>' +
                '<div style="white-space:pre-wrap">' + escapeHtml(r.content) + '</div></div>';
            if (!isMe) {
                return '<div class="msg-row"><div class="msg-av">' + avatarInnerHtml(r.user) + '</div>' + bubble + '</div>';
            }
            return '<div class="msg-row me">' + bubble + '<div class="msg-av">' + avatarInnerHtml(r.user) + '</div></div>';
        }).join('');
    }

    function renderMainFull(d, replies, boot) {
        var replyUrl = boot.dataset.replyUrlTemplate.replace(/___ID___/g, String(d.id_discussion));
        var u = d.user;
        var av = avatarInnerHtml(u);
        var repliesArr = replies || [];
        var sepDisplay = repliesArr.length ? 'block' : 'none';
        var rows = renderReplyRowsHtml(repliesArr);
        return (
            '<div class="halaqah-chat-head">' +
            '<h2>' + escapeHtml(d.title) + '</h2>' +
            '<div class="sub"><i class="fas fa-users text-success"></i> <span id="halaqahParticipantCount">' +
            escapeHtml(String(d.participants_count)) + '</span> peserta · dimulai ' + escapeHtml(d.created_human) +
            '</div></div>' +
            '<div class="halaqah-stream" id="halaqahStream">' +
            '<div class="msg-opener"><span class="badge-topic">Pembuka topik</span>' +
            '<div class="d-flex align-items-start gap-2"><div class="msg-av" style="margin-top:4px;">' + av + '</div>' +
            '<div style="flex:1;min-width:0;"><div class="msg-meta" style="margin-bottom:4px;"><span>' +
            escapeHtml(u.username) + '</span><span>·</span><span>' + escapeHtml(d.created_human) + '</span></div>' +
            '<div class="body">' + escapeHtml(d.content) + '</div></div></div></div>' +
            '<div id="halaqahRepliesSeparator" class="msg-sep" style="display:' + sepDisplay + '"><span>Balasan</span></div>' +
            rows +
            '</div>' +
            '<div class="halaqah-composer">' +
            '<form id="halaqahReplyForm" action="' + escapeHtml(replyUrl) + '" method="POST">' +
            '<div class="halaqah-composer-inner">' +
            '<textarea name="content" rows="1" placeholder="Tulis balasan…" required></textarea>' +
            '<button type="submit" class="halaqah-send" aria-label="Kirim"><i class="fas fa-paper-plane"></i></button>' +
            '</div></form></div>'
        );
    }

    function prependThreadLink(d) {
        var boot = document.getElementById('halaqahPageBoot');
        var url = boot.dataset.replyUrlTemplate.replace(/___ID___/g, String(d.id_discussion));
        var tid = d.id_discussion;
        var baseKitab = boot.dataset.kitabId;
        var href = '/kitab/' + baseKitab + '/halaqah?t=' + tid;

        var a = document.createElement('a');
        a.href = href;
        a.className = 'halaqah-thread';
        var html = '';
        if (d.is_pinned) html += '<span class="halaqah-pin"><i class="fas fa-thumbtack"></i> Disematkan</span>';
        html += '<div class="halaqah-thread-title">' + escapeHtml(d.title) + '</div>' +
                '<div class="halaqah-thread-meta"><span><i class="fas fa-users"></i> ' + escapeHtml(String(d.participants_count)) + '</span>' +
                '<span>Baru saja</span></div>';
        a.innerHTML = html;

        var scroll = document.querySelector('.halaqah-thread-scroll');
        if (scroll) {
            var empty = scroll.querySelector('.halaqah-thread-empty');
            if (empty) empty.remove();
            if (scroll.firstChild) scroll.insertBefore(a, scroll.firstChild);
            else scroll.appendChild(a);
        }
        return a;
    }

    function wireReplyForm(boot) {
        var f = document.getElementById('halaqahReplyForm');
        if (!f) return;
        f.addEventListener('submit', function (e) {
            e.preventDefault();
            hidePageError();
            var btn = f.querySelector('button[type="submit"]');
            var ta = f.querySelector('textarea');
            if (btn) btn.disabled = true;
            var fd = new FormData(f);
            fetch(f.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': boot.dataset.csrf
                },
                body: fd,
                credentials: 'same-origin'
            }).then(function (res) {
                return res.json().then(function (data) { return { res: res, data: data }; }).catch(function () {
                    return { res: res, data: { message: 'Respons tidak valid.' } };
                });
            }).then(function (o) {
                if (!o.res.ok) {
                    if (o.res.status === 422) showPageError(o.data);
                    else showPageError(o.data || {});
                    return;
                }
                var stream = document.getElementById('halaqahStream');
                if (stream && o.data.reply) {
                    var sep = document.getElementById('halaqahRepliesSeparator');
                    if (sep) sep.style.display = 'block';
                    appendReplyBubble(stream, o.data.reply);
                }
                if (ta) ta.value = '';
                var pc = document.getElementById('halaqahParticipantCount');
                if (pc && o.data.participants_count != null) pc.textContent = String(o.data.participants_count);
                scrollStreamBottom();
            }).catch(function () {
                showPageError({ message: 'Gagal mengirim balasan. Coba lagi.' });
            }).finally(function () {
                if (btn) btn.disabled = false;
            });
        });
    }

    // Abstracted Load Thread Logic
    function loadThread(tid, pushState) {
        var boot = document.getElementById('halaqahPageBoot');
        if (!boot || !boot.dataset.threadJsonTemplate) return;
        
        hidePageError();
        
        if (!tid) {
            var main = document.querySelector('.halaqah-main');
            if (main) {
                main.innerHTML = '<div class="halaqah-empty"><i class="fas fa-comments"></i><p class="mb-2 fw-bold text-dark" style="font-size:1rem;">Belum ada percakapan dipilih</p><p class="small mb-0">Buka topik dari daftar kiri atau mulai Halaqah baru.</p></div>';
            }
            document.querySelectorAll('a.halaqah-thread').forEach(function (el) { el.classList.remove('active'); });
            if (pushState) {
                var uu = new URL(window.location.href);
                uu.searchParams.delete('t');
                history.pushState({}, '', uu.pathname + uu.search);
            }
            return;
        }

        var url = boot.dataset.threadJsonTemplate.replace(/___ID___/g, tid);
        fetch(url, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        }).then(function (r) {
            return r.json().then(function (data) { return { r: r, data: data }; }).catch(function () { return { r: r, data: null }; });
        }).then(function (o) {
            if (!o.r.ok || !o.data || !o.data.discussion) {
                showPageError({ message: 'Gagal memuat topik.' });
                return;
            }
            document.querySelectorAll('a.halaqah-thread').forEach(function (el) { el.classList.remove('active'); });
            var matchedLink = document.querySelector('a.halaqah-thread[href*="t=' + tid + '"]');
            if (matchedLink) matchedLink.classList.add('active');
            
            var main = document.querySelector('.halaqah-main');
            if (main) {
                main.innerHTML = renderMainFull(o.data.discussion, o.data.replies || [], boot);
                wireReplyForm(boot);
            }
            
            if (pushState) {
                try {
                    var uu = new URL(window.location.href);
                    uu.searchParams.set('t', tid);
                    history.pushState({}, '', uu.pathname + uu.search);
                } catch (err2) {}
            }
            scrollStreamBottom();
        }).catch(function () {
            showPageError({ message: 'Gagal memuat topik.' });
        });
    }

    // New Topic SweetAlert logic
    window.openNewTopicSwal = function() {
        Swal.fire({
            title: '<i class="fas fa-plus-circle text-success me-2"></i>Topik baru',
            html: `
                <div class="text-start mb-3 mt-3">
                    <label class="form-label fw-bold small">Judul</label>
                    <input type="text" id="swal-topic-title" class="form-control rounded-3" placeholder="Ringkas dan jelas..." maxlength="255">
                </div>
                <div class="text-start mb-0">
                    <label class="form-label fw-bold small">Pesan pembuka</label>
                    <textarea id="swal-topic-content" class="form-control rounded-3" rows="4" placeholder="Pertanyaan, kutipan kitab, atau refleksi..."></textarea>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Buka diskusi',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#198754',
            reverseButtons: true,
            focusConfirm: false,
            preConfirm: () => {
                const title = document.getElementById('swal-topic-title').value.trim();
                const content = document.getElementById('swal-topic-content').value.trim();
                
                if (!title) {
                    Swal.showValidationMessage('Judul wajib diisi!');
                    return false;
                }
                if (!content) {
                    Swal.showValidationMessage('Pesan pembuka wajib diisi!');
                    return false;
                }
                
                return { title: title, content: content };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                submitNewTopic(result.value.title, result.value.content);
            }
        });
    };

    function submitNewTopic(title, content) {
        var boot = document.getElementById('halaqahPageBoot');
        var fd = new FormData();
        fd.append('title', title);
        fd.append('content', content);
        fd.append('id_kitab', boot.dataset.kitabId);

        Swal.fire({
            title: 'Menyimpan...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        fetch(boot.dataset.storeUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': boot.dataset.csrf
            },
            body: fd
        }).then(function(r) {
            return r.json().then(function(data) { return { ok: r.ok, status: r.status, data: data }; }).catch(function() { return { ok: r.ok, status: r.status, data: {} }; });
        }).then(function(res) {
            if (res.ok && res.data && res.data.discussion) {
                Swal.fire({
                    toast: true, position: 'top-end', icon: 'success', title: 'Topik berhasil dibuat', showConfirmButton: false, timer: 3000
                });
                var newLink = prependThreadLink(res.data.discussion);
                loadThread(res.data.discussion.id_discussion, true);
            } else {
                var msg = res.data.message || 'Terjadi kesalahan.';
                if (res.data.errors) {
                    msg = Object.keys(res.data.errors).map(function (k) { return res.data.errors[k].join(' '); }).join('<br>');
                }
                Swal.fire({
                    icon: 'error', title: 'Gagal', html: msg
                });
            }
        }).catch(function() {
            Swal.fire({
                icon: 'error', title: 'Error', text: 'Terjadi kesalahan jaringan.'
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        var boot = document.getElementById('halaqahPageBoot');
        if (!boot) return;

        scrollStreamBottom();
        wireReplyForm(boot);

        var scrollEl = document.querySelector('.halaqah-thread-scroll');
        if (scrollEl && boot.dataset.threadJsonTemplate) {
            scrollEl.addEventListener('click', function (e) {
                var a = e.target.closest('a.halaqah-thread');
                if (!a) return;
                e.preventDefault();
                var m = (a.getAttribute('href') || '').match(/[?&]t=(\d+)/);
                if (!m) return;
                var tid = m[1];
                loadThread(tid, true);
            });
        }

        // Handle Browser Back Button correctly for dynamic threads
        window.addEventListener('popstate', function(event) {
            var m = window.location.search.match(/[?&]t=(\d+)/);
            if (m) {
                var tid = m[1];
                loadThread(tid, false);
            } else {
                loadThread(null, false);
            }
        });
    });
})();
</script>