@extends('layouts.market')

@section('enableRealtimeCounters', '1')

@section('content')
<style>
  #remoteVideo video {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover;
  }

  .live-card {
    border-radius: 28px;
    border: 1px solid rgba(230, 62, 109, 0.12);
    background: linear-gradient(180deg, #ffffff 0%, #fff9fb 100%);
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.05);
  }

  .live-chip {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    border-radius: 9999px;
    padding: .45rem .7rem;
    font-size: .75rem;
    font-weight: 800;
    line-height: 1;
  }

  .live-stat-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: .2rem;
    border-radius: 1rem;
    border: 1px solid rgb(226 232 240);
    padding: .7rem .8rem;
    transition: .2s ease;
    cursor: pointer;
    background: white;
  }
  .live-stat-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(15,23,42,0.08); }

  .live-focus-btn {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
    border-radius: 9999px;
    padding: .6rem .9rem;
    font-size: .75rem;
    font-weight: 800;
    line-height: 1;
    border: 1px solid rgba(255,255,255,0.16);
    background: rgba(15, 23, 42, 0.55);
    color: white;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    transition: .2s ease;
  }
  .live-focus-btn:hover { background: rgba(15, 23, 42, 0.72); }

  #chatBox::-webkit-scrollbar { width: 4px; }
  #chatBox::-webkit-scrollbar-track { background: transparent; }
  #chatBox::-webkit-scrollbar-thumb { background: rgba(230,62,109,0.2); border-radius: 9999px; }

  @media (max-width: 1023px) {
    body.live-mobile-focus > header,
    body.live-mobile-focus > footer,
    body.live-mobile-focus nav { display: none !important; }
    body.live-mobile-focus main {
      max-width: 100% !important; width: 100% !important; margin: 0 !important; padding: 0 !important;
    }
    body.live-mobile-focus #livePage {
      display: block !important; margin: 0 !important; padding: 0 !important;
    }
    body.live-mobile-focus #playerStage {
      position: fixed !important; inset: 0 !important; z-index: 999 !important;
      border: 0 !important; border-radius: 0 !important; background: #000 !important;
      box-shadow: none !important; margin: 0 !important;
    }
    body.live-mobile-focus #playerWrap {
      height: 100dvh !important; min-height: 100dvh !important; aspect-ratio: auto !important; border-radius: 0 !important;
    }
    body.live-mobile-focus #liveInfoCard,
    body.live-mobile-focus #liveMobileProducts,
    body.live-mobile-focus #liveChatCard,
    body.live-mobile-focus #liveDesktopProducts { display: none !important; }
    body.live-mobile-focus #playerMetaBar {
      display: block !important; position: absolute; left: 0; right: 0; bottom: 0; z-index: 12;
      padding: 14px;
      background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,.78) 70%);
    }
    body.live-mobile-focus #playerMetaInner { display: flex !important; }
    body.live-mobile-focus #playerMetaTitle,
    body.live-mobile-focus #playerMetaShop { color: white !important; }
  }
</style>

<div id="livePage" class="grid grid-cols-1 gap-5 lg:grid-cols-3">

  <div class="space-y-4 lg:col-span-2">

    {{-- Video Player --}}
    <div id="playerStage" class="live-card relative overflow-hidden bg-[#0b1120]">
      <div id="playerWrap" class="relative aspect-video overflow-hidden bg-black">
        <div id="remoteVideo" class="h-full w-full"></div>

        <div id="waitingOverlay" class="absolute inset-0 flex flex-col items-center justify-center gap-3 px-6 text-center text-white/80 z-[5]">
          <div class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center">
            <svg class="h-8 w-8 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M3 8a2 2 0 012-2h10a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/>
            </svg>
          </div>
          <div id="waitingText" class="text-sm font-semibold">
            @if($live->status === 'live') Menghubungkan ke siaran...
            @elseif($live->status === 'ended') Live sudah berakhir
            @else Live belum dimulai
            @endif
          </div>
          <div id="scheduleText" class="text-xs opacity-70 {{ $live->status === 'scheduled' && $live->scheduled_at ? '' : 'hidden' }}">
            @if($live->scheduled_at)
              Terjadwal: {{ $live->scheduled_at->translatedFormat('d M Y, H:i') }} WIB
            @endif
          </div>
        </div>

        <div class="absolute left-3 top-3 z-10 flex items-center gap-2">
          <div id="liveBadge" class="{{ $live->status === 'live' ? 'flex' : 'hidden' }} items-center gap-1.5 rounded-full bg-[#e63e6d] px-3 py-1.5 text-xs font-black text-white shadow-[0_4px_12px_rgba(230,62,109,0.4)]">
            <span class="inline-block h-2 w-2 rounded-full bg-white animate-pulse"></span> LIVE
          </div>
          <div id="viewerBadge" class="{{ $live->status === 'live' ? 'block' : 'hidden' }} rounded-full bg-black/55 px-3 py-1.5 text-xs font-bold text-white border border-white/10">
            👁 <span id="viewerCount">{{ number_format($live->viewer_count, 0, ',', '.') }}</span>
          </div>
        </div>

        <div class="absolute right-3 top-3 z-10 flex items-center gap-2">
          <button id="focusToggleBtn" type="button" class="live-focus-btn lg:hidden">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 3H5a2 2 0 0 0-2 2v3m16 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M5 16v3a2 2 0 0 0 2 2h3" />
            </svg>
            <span>Perbesar</span>
          </button>
          <button id="focusExitBtn" type="button" class="live-focus-btn" style="display:none;">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 9H5V5m10 0h4v4m0 6v4h-4M9 19H5v-4" />
            </svg>
            <span>Tutup</span>
          </button>
        </div>

        <div id="playerMetaBar" class="pointer-events-none absolute inset-x-0 bottom-0 z-[8] hidden">
          <div id="playerMetaInner" class="hidden items-end justify-between gap-3 p-4">
            <div class="min-w-0">
              <div id="playerMetaTitle" class="line-clamp-2 text-base font-black text-white">{{ $live->title }}</div>
              <div id="playerMetaShop" class="mt-1 text-xs font-semibold text-white/80">{{ $live->shop->name }}</div>
            </div>
            <div class="shrink-0 inline-flex items-center gap-1 rounded-full bg-white/10 px-3 py-1.5 text-xs font-bold text-white border border-white/10">Fokus Video</div>
          </div>
        </div>
      </div>
    </div>

    {{-- Live Info --}}
    <div id="liveInfoCard" class="live-card rounded-[28px] p-4 md:p-5">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <div class="flex flex-wrap items-center gap-2">
            <span class="live-chip bg-rose-50 text-[#e63e6d] border border-rose-100">
              <span class="w-1.5 h-1.5 rounded-full bg-[#e63e6d]"></span>
              Live Marketiva
            </span>
            @if($live->status === 'ended')
              <span class="live-chip bg-slate-100 text-slate-600">Siaran Berakhir</span>
            @elseif($live->status === 'scheduled')
              <span class="live-chip bg-amber-50 text-amber-700 border border-amber-100">Terjadwal</span>
            @endif
          </div>

          <h1 class="mt-3 line-clamp-2 text-xl font-black leading-tight text-[#16213e]">{{ $live->title }}</h1>

          <div class="mt-2 flex flex-wrap items-center gap-2 text-sm">
            <a href="{{ route('shop.show', $live->shop->slug) }}" class="font-bold text-[#e63e6d] hover:underline flex items-center gap-1">
              <x-ic name="store" class="w-4 h-4" />
              {{ $live->shop->name }}
            </a>
            <span class="text-slate-300">•</span>
            <span class="text-slate-500">Tonton live dan lihat produk unggulan</span>
          </div>
        </div>

        <div class="flex flex-shrink-0 items-center gap-2">
          @auth
            <button id="likeBtn"
              data-url="{{ route('live.like', $live) }}"
              data-liked="{{ $userLiked ? '1' : '0' }}"
              class="live-stat-btn {{ $userLiked ? 'border-rose-300 bg-rose-50 text-[#e63e6d]' : 'border-slate-200 text-slate-500 hover:border-rose-300 hover:text-[#e63e6d] hover:bg-rose-50' }}">
              <span id="likeIcon" class="text-xl">{{ $userLiked ? '❤️' : '🤍' }}</span>
              <span id="likeCount" class="text-xs font-black">{{ number_format($live->like_count, 0, ',', '.') }}</span>
            </button>
          @else
            <div class="live-stat-btn border-slate-200 text-slate-400">
              <span class="text-xl">🤍</span>
              <span id="likeCount" class="text-xs font-black">{{ number_format($live->like_count, 0, ',', '.') }}</span>
            </div>
          @endauth

          <button id="shareBtn"
            data-url="{{ route('live.share', $live) }}"
            data-share-link="{{ route('live.show', $live) }}"
            class="live-stat-btn border-slate-200 text-slate-500 hover:border-[#16213e]/20 hover:text-[#16213e] hover:bg-slate-50">
            <span class="text-xl">🔗</span>
            <span id="shareCount" class="text-xs font-black">{{ number_format($live->share_count, 0, ',', '.') }}</span>
          </button>
        </div>
      </div>

      @if($live->description)
        <div class="mt-4 rounded-2xl border border-rose-100 bg-white px-4 py-3 text-sm leading-6 text-slate-600">
          {{ $live->description }}
        </div>
      @endif

      <div class="mt-4 flex flex-wrap gap-2 lg:hidden">
        <button id="focusToggleBtn2" type="button" class="inline-flex items-center gap-2 rounded-full bg-[#16213e] px-4 py-2 text-sm font-bold text-white hover:bg-[#0f172f] transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 3H5a2 2 0 0 0-2 2v3m16 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M5 16v3a2 2 0 0 0 2 2h3" />
          </svg>
          Perbesar Layar
        </button>
      </div>
    </div>

    {{-- Mobile Products --}}
    <div id="liveMobileProducts" class="lg:hidden">
      @include('live._products', ['products' => $live->products])
    </div>

    {{-- Chat --}}
    <div id="liveChatCard" class="overflow-hidden rounded-[28px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
      <div class="flex items-center gap-2 border-b border-rose-100 px-4 py-3">
        <span class="text-sm font-black text-[#16213e] flex items-center gap-1.5">
          💬 Live Chat
        </span>
        <span id="chatStatusBadge" class="ml-auto text-xs font-semibold px-2 py-0.5 rounded-full {{ $live->status === 'live' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-slate-50 text-slate-400 border border-slate-100' }}">
          {{ $live->status === 'live' ? '● aktif' : '● menunggu' }}
        </span>
      </div>

      <div id="chatBox" class="flex h-64 flex-col gap-1.5 overflow-y-auto bg-[linear-gradient(180deg,#fffafc_0%,#fdfdfd_100%)] p-4 text-sm">
        @forelse($comments->reverse() as $c)
          <div class="flex gap-1.5">
            <span class="shrink-0 font-bold text-[#e63e6d]">{{ $c->user->name ?? 'Anonim' }}:</span>
            <span class="text-slate-700">{{ $c->body }}</span>
          </div>
        @empty
          <div class="mt-4 text-center text-xs text-slate-400" id="emptyChat">Belum ada komentar. Mulai percakapan! 👋</div>
        @endforelse
      </div>

      @auth
        <div class="flex gap-2 border-t border-rose-100 p-3 bg-white">
          <input id="chatInput" type="text" maxlength="300" placeholder="Tulis komentar..."
            class="flex-1 rounded-2xl border border-rose-100 px-3 py-2.5 text-sm focus:border-[#e63e6d] focus:ring-2 focus:ring-[#f5bfd0] transition">
          <button id="chatSend"
            data-url="{{ route('live.comment', $live) }}"
            class="rounded-2xl bg-[#e63e6d] px-4 py-2.5 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_6px_16px_rgba(230,62,109,0.25)]">
            Kirim
          </button>
        </div>
      @else
        <div class="border-t border-rose-100 p-3 text-center text-xs text-slate-500">
          <a href="{{ route('login') }}" class="font-semibold text-[#e63e6d] hover:underline">Login</a> untuk ikut komentar
        </div>
      @endauth
    </div>
  </div>

  {{-- Desktop Products Sidebar --}}
  <div id="liveDesktopProducts" class="hidden lg:block">
    @include('live._products', ['products' => $live->products])
  </div>
</div>
@endsection

@push('scripts')
<script src="https://download.agora.io/sdk/release/AgoraRTC_N-4.22.0.js"></script>
<script>
(function () {
  const POLL_URL = '{{ route("live.poll", $live) }}';
  const TOKEN_URL = '{{ route("live.agora-token", $live) }}';
  const HEARTBEAT_URL = '{{ route("live.heartbeat", $live) }}';
  const INITIAL_STATUS = @json($live->status);
  const INITIAL_SCHEDULED_AT = @json(optional($live->scheduled_at)->toISOString());

  const remoteVideoEl = document.getElementById('remoteVideo');
  const waitingOverlay = document.getElementById('waitingOverlay');
  const waitingText = document.getElementById('waitingText');
  const scheduleText = document.getElementById('scheduleText');
  const liveBadge = document.getElementById('liveBadge');
  const viewerBadge = document.getElementById('viewerBadge');
  const viewerEl = document.getElementById('viewerCount');
  const likeBtn = document.getElementById('likeBtn');
  const likeIcon = document.getElementById('likeIcon');
  const likeCount = document.getElementById('likeCount');
  const shareBtn = document.getElementById('shareBtn');
  const shareCount = document.getElementById('shareCount');
  const chatBox = document.getElementById('chatBox');
  const chatInput = document.getElementById('chatInput');
  const chatSend = document.getElementById('chatSend');
  const chatStatusBadge = document.getElementById('chatStatusBadge');
  const playerStage = document.getElementById('playerStage');
  const focusToggleBtn = document.getElementById('focusToggleBtn');
  const focusToggleBtn2 = document.getElementById('focusToggleBtn2');
  const focusExitBtn = document.getElementById('focusExitBtn');

  let currentStatus = INITIAL_STATUS;
  let lastCommentAt = @json(optional($comments->sortByDesc('created_at')->first())->created_at?->toISOString());
  let rtcClient = null;
  let joinedChannel = false;
  let remoteUsers = {};
  const localUid = Math.floor(Math.random() * 1000000) + 1;
  let pollTimer = null;
  let heartbeatTimer = null;
  const POLL_INTERVAL = 10000;
  const HEARTBEAT_INTERVAL = 25000;
  let focusActive = false;
  let autoLandscapeFocus = false;

  function esc(s) {
    return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  }
  function fmt(n) { return Number(n || 0).toLocaleString('id-ID'); }
  function isMobileViewport() { return window.matchMedia('(max-width: 1023px)').matches; }
  function isLandscapeMobile() { return isMobileViewport() && window.matchMedia('(orientation: landscape)').matches; }

  function syncFocusUi() {
    if (focusToggleBtn) focusToggleBtn.style.display = focusActive ? 'none' : 'inline-flex';
    if (focusExitBtn) focusExitBtn.style.display = focusActive ? 'inline-flex' : 'none';
    if (focusToggleBtn2) focusToggleBtn2.style.display = focusActive ? 'none' : 'inline-flex';
  }

  async function tryNativeFullscreen() {
    try { if (playerStage && playerStage.requestFullscreen && !document.fullscreenElement) await playerStage.requestFullscreen(); } catch (_) {}
  }

  async function enterFocusMode(auto = false) {
    if (!isMobileViewport() || focusActive) return;
    focusActive = true;
    document.body.classList.add('live-mobile-focus');
    syncFocusUi();
    if (!auto) await tryNativeFullscreen();
  }

  async function exitFocusMode(force = false) {
    if (!focusActive && !force) return;
    focusActive = false;
    autoLandscapeFocus = false;
    document.body.classList.remove('live-mobile-focus');
    syncFocusUi();
    try { if (document.fullscreenElement) await document.exitFullscreen(); } catch (_) {}
  }

  function handleOrientationFocus() {
    if (isLandscapeMobile()) { autoLandscapeFocus = true; enterFocusMode(true); }
    else if (autoLandscapeFocus) exitFocusMode(true);
  }

  focusToggleBtn?.addEventListener('click', () => { autoLandscapeFocus = false; enterFocusMode(false); });
  focusToggleBtn2?.addEventListener('click', () => { autoLandscapeFocus = false; enterFocusMode(false); });
  focusExitBtn?.addEventListener('click', () => exitFocusMode());

  function showWaiting(message, scheduledAt = null) {
    waitingOverlay.classList.remove('hidden');
    if (waitingText) waitingText.textContent = message;
    if (!scheduleText) return;
    if (!scheduledAt) { scheduleText.classList.add('hidden'); return; }
    try {
      const date = new Date(scheduledAt);
      scheduleText.textContent = 'Terjadwal: ' + date.toLocaleString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) + ' WIB';
      scheduleText.classList.remove('hidden');
    } catch (_) { scheduleText.classList.add('hidden'); }
  }

  function hideWaiting() {
    waitingOverlay.classList.add('hidden');
    if (scheduleText) scheduleText.classList.add('hidden');
  }

  function updateStatusUI(status, scheduledAt = null) {
    currentStatus = status;
    if (status === 'live') {
      liveBadge.classList.remove('hidden'); liveBadge.classList.add('flex');
      viewerBadge.classList.remove('hidden');
      chatStatusBadge.textContent = '● aktif';
      chatStatusBadge.className = 'ml-auto text-xs font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-100';
      hideWaiting(); startHeartbeat(); ensureJoined(); return;
    }
    liveBadge.classList.add('hidden'); liveBadge.classList.remove('flex');
    viewerBadge.classList.add('hidden');
    if (viewerEl) viewerEl.textContent = '0';
    stopHeartbeat(); leaveChannel();
    if (status === 'ended') {
      chatStatusBadge.textContent = '● berakhir';
      chatStatusBadge.className = 'ml-auto text-xs font-semibold px-2 py-0.5 rounded-full bg-slate-50 text-slate-400 border border-slate-100';
      showWaiting('Live sudah berakhir');
    } else {
      chatStatusBadge.textContent = '● menunggu';
      chatStatusBadge.className = 'ml-auto text-xs font-semibold px-2 py-0.5 rounded-full bg-slate-50 text-slate-400 border border-slate-100';
      showWaiting('Live belum dimulai', scheduledAt);
    }
  }

  function appendComment(name, body, createdAt) {
    const empty = document.getElementById('emptyChat');
    if (empty) empty.remove();
    const row = document.createElement('div');
    row.className = 'flex gap-1.5';
    row.innerHTML = `<span class="font-bold text-[#e63e6d] shrink-0">${esc(name)}:</span><span class="text-slate-700">${esc(body)}</span>`;
    chatBox.appendChild(row);
    chatBox.scrollTop = chatBox.scrollHeight;
    if (createdAt) lastCommentAt = createdAt;
  }

  async function ensureRtcClient() {
    if (rtcClient) return rtcClient;
    rtcClient = AgoraRTC.createClient({ mode: 'live', codec: 'vp8' });
    rtcClient.on('user-published', async (user, mediaType) => {
      remoteUsers[user.uid] = user;
      await rtcClient.subscribe(user, mediaType);
      if (mediaType === 'video') {
        remoteVideoEl.innerHTML = '';
        const player = document.createElement('div');
        player.id = `remote-player-${user.uid}`;
        player.className = 'h-full w-full';
        remoteVideoEl.appendChild(player);
        user.videoTrack.play(player.id);
        hideWaiting();
      }
      if (mediaType === 'audio') user.audioTrack.play();
    });
    const handleUserLeft = (user) => {
      delete remoteUsers[user.uid];
      const el = document.getElementById(`remote-player-${user.uid}`);
      if (el) el.remove();
      if (Object.keys(remoteUsers).length === 0 && currentStatus === 'live') showWaiting('Menunggu seller memulai kamera...');
    };
    rtcClient.on('user-unpublished', handleUserLeft);
    rtcClient.on('user-left', handleUserLeft);
    return rtcClient;
  }

  async function ensureJoined() {
    if (joinedChannel || currentStatus !== 'live') return;
    try {
      const res = await fetch(`${TOKEN_URL}?role=audience&uid=${localUid}`, { headers: { 'Accept': 'application/json' } });
      if (!res.ok) return showWaiting('Gagal mengambil config live');
      const info = await res.json();
      if (!info.appId || !info.channel) return showWaiting('Konfigurasi live belum lengkap');
      const client = await ensureRtcClient();
      await client.setClientRole('audience');
      await client.join(info.appId, info.channel, info.token || null, info.uid || localUid);
      joinedChannel = true;
      if (Object.keys(remoteUsers).length === 0) showWaiting('Menunggu seller memulai kamera...');
    } catch (err) { console.error('Agora join error:', err); showWaiting('Gagal menghubungkan ke siaran'); }
  }

  async function leaveChannel() {
    if (!rtcClient || !joinedChannel) { remoteVideoEl.innerHTML = ''; remoteUsers = {}; return; }
    try { await rtcClient.leave(); } catch (err) { console.error('Agora leave error:', err); }
    joinedChannel = false; remoteUsers = {}; remoteVideoEl.innerHTML = '';
  }

  async function pollLive() {
    try {
      const url = new URL(POLL_URL, window.location.origin);
      if (lastCommentAt) url.searchParams.set('since', lastCommentAt);
      const res = await fetch(url.toString(), { headers: { 'Accept': 'application/json' } });
      if (!res.ok) return;
      const data = await res.json();
      updateStatusUI(data.status, data.scheduled_at || null);
      if (likeCount) likeCount.textContent = fmt(data.like_count);
      if (shareCount) shareCount.textContent = fmt(data.share_count);
      if (viewerEl) viewerEl.textContent = fmt(data.viewer_count);
      if (Array.isArray(data.comments) && data.comments.length) {
        [...data.comments].reverse().forEach(c => appendComment(c.name, c.body, c.created_at));
      }
    } catch (err) { console.error('Polling live gagal:', err); }
  }

  function startPolling() { if (pollTimer) return; pollTimer = setInterval(pollLive, POLL_INTERVAL); }
  function stopPolling() { if (!pollTimer) return; clearInterval(pollTimer); pollTimer = null; }

  async function heartbeat() {
    if (currentStatus !== 'live') return;
    try {
      const res = await fetch(HEARTBEAT_URL, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
          'Accept': 'application/json'
        },
      });
      if (!res.ok) return;
      const data = await res.json();
      if (viewerEl) viewerEl.textContent = fmt(data.viewer_count);
      if (data.status && data.status !== currentStatus) updateStatusUI(data.status);
    } catch (err) { console.error('Heartbeat gagal:', err); }
  }

  function startHeartbeat() { if (heartbeatTimer) return; heartbeat(); heartbeatTimer = setInterval(heartbeat, HEARTBEAT_INTERVAL); }
  function stopHeartbeat() { if (!heartbeatTimer) return; clearInterval(heartbeatTimer); heartbeatTimer = null; }

  if (likeBtn) {
    likeBtn.addEventListener('click', async () => {
      likeBtn.disabled = true;
      try {
        const res = await fetch(likeBtn.dataset.url, {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '', 'Accept': 'application/json' },
        });
        const data = await res.json();
        if (likeIcon) likeIcon.textContent = data.liked ? '❤️' : '🤍';
        if (likeCount) likeCount.textContent = fmt(data.count);
        likeBtn.className = 'live-stat-btn ' + (data.liked
          ? 'border-rose-300 bg-rose-50 text-[#e63e6d]'
          : 'border-slate-200 text-slate-500 hover:border-rose-300 hover:text-[#e63e6d] hover:bg-rose-50');
      } catch (err) { console.error(err); } finally { likeBtn.disabled = false; }
    });
  }

  if (shareBtn) {
    shareBtn.addEventListener('click', async () => {
      try {
        if (navigator.share) await navigator.share({ title: document.title, url: shareBtn.dataset.shareLink });
        else { await navigator.clipboard.writeText(shareBtn.dataset.shareLink); alert('Link disalin!'); }
        const res = await fetch(shareBtn.dataset.url, {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '', 'Accept': 'application/json' },
        });
        const data = await res.json();
        if (shareCount) shareCount.textContent = fmt(data.count);
      } catch (_) {}
    });
  }

  async function sendComment() {
    if (!chatInput || !chatSend) return;
    const body = chatInput.value.trim();
    if (!body) return;
    chatSend.disabled = true;
    try {
      const res = await fetch(chatSend.dataset.url, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ body }),
      });
      const data = await res.json();
      if (data.body) { appendComment(data.name, data.body, data.created_at); chatInput.value = ''; }
    } catch (err) { console.error(err); } finally { chatSend.disabled = false; }
  }

  if (chatSend) chatSend.addEventListener('click', sendComment);
  if (chatInput) chatInput.addEventListener('keydown', e => { if (e.key === 'Enter') sendComment(); });

  syncFocusUi();
  updateStatusUI(INITIAL_STATUS, INITIAL_SCHEDULED_AT);
  startPolling();
  pollLive();
  handleOrientationFocus();

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) { stopPolling(); stopHeartbeat(); return; }
    pollLive(); startPolling();
    if (currentStatus === 'live') { startHeartbeat(); heartbeat(); }
  });

  window.addEventListener('resize', handleOrientationFocus);
  window.addEventListener('orientationchange', handleOrientationFocus);
  window.addEventListener('beforeunload', () => { stopPolling(); stopHeartbeat(); leaveChannel(); exitFocusMode(true); });
})();
</script>
@endpush