@extends('layouts.market')

@section('content')
<div class="grid grid-cols-1 gap-5 lg:grid-cols-3">

  <div class="space-y-4 lg:col-span-2">
    <div class="relative aspect-video overflow-hidden rounded-2xl bg-black" id="playerWrap">
      <div id="remoteVideo" class="h-full w-full"></div>

      <div id="waitingOverlay" class="absolute inset-0 flex flex-col items-center justify-center gap-3 px-6 text-center text-white/70">
        <svg class="h-14 w-14 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
            d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M3 8a2 2 0 012-2h10a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/>
        </svg>
        <div id="waitingText" class="text-sm font-semibold">
          @if($live->status === 'live')
            Menghubungkan ke siaran...
          @elseif($live->status === 'ended')
            Live sudah berakhir
          @else
            Live belum dimulai
          @endif
        </div>
        <div id="scheduleText" class="text-xs opacity-70 {{ $live->status === 'scheduled' && $live->scheduled_at ? '' : 'hidden' }}">
          @if($live->scheduled_at)
            Terjadwal: {{ $live->scheduled_at->translatedFormat('d M Y, H:i') }} WIB
          @endif
        </div>
      </div>

      <div id="liveBadge" class="absolute left-3 top-3 z-10 {{ $live->status === 'live' ? 'flex' : 'hidden' }} items-center gap-1 rounded-full bg-rose-600 px-2.5 py-1 text-xs font-bold text-white shadow-lg">
        <span class="inline-block h-2 w-2 rounded-full bg-white"></span>
        LIVE
      </div>

      <div id="viewerBadge" class="absolute right-3 top-3 z-10 {{ $live->status === 'live' ? 'block' : 'hidden' }} rounded-full bg-black/50 px-2 py-1 text-xs text-white">
        👁 <span id="viewerCount">{{ number_format($live->viewer_count, 0, ',', '.') }}</span>
      </div>
    </div>

    <div class="rounded-2xl border bg-white p-4">
      <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <h1 class="line-clamp-2 text-lg font-black leading-tight">{{ $live->title }}</h1>
          <div class="mt-1 flex items-center gap-2 text-sm">
            <a href="{{ route('shop.show', $live->shop->slug) }}" class="font-semibold text-rose-600 hover:underline">
              {{ $live->shop->name }}
            </a>
          </div>
        </div>

        <div class="flex flex-shrink-0 items-center gap-2">
          @auth
            <button id="likeBtn"
              data-url="{{ route('live.like', $live) }}"
              data-liked="{{ $userLiked ? '1' : '0' }}"
              class="flex flex-col items-center gap-0.5 rounded-xl border px-3 py-2 transition {{ $userLiked ? 'border-rose-400 bg-rose-50 text-rose-600' : 'border-slate-200 text-slate-500 hover:border-rose-300 hover:text-rose-500' }}">
              <span id="likeIcon" class="text-xl">{{ $userLiked ? '❤️' : '🤍' }}</span>
              <span id="likeCount" class="text-xs font-bold">{{ number_format($live->like_count, 0, ',', '.') }}</span>
            </button>
          @else
            <div class="flex flex-col items-center gap-0.5 rounded-xl border border-slate-200 px-3 py-2 text-slate-400">
              <span class="text-xl">🤍</span>
              <span id="likeCount" class="text-xs font-bold">{{ number_format($live->like_count, 0, ',', '.') }}</span>
            </div>
          @endauth

          <button id="shareBtn"
            data-url="{{ route('live.share', $live) }}"
            data-share-link="{{ route('live.show', $live) }}"
            class="flex flex-col items-center gap-0.5 rounded-xl border border-slate-200 px-3 py-2 text-slate-500 transition hover:border-blue-300 hover:text-blue-500">
            <span class="text-xl">🔗</span>
            <span id="shareCount" class="text-xs font-bold">{{ number_format($live->share_count, 0, ',', '.') }}</span>
          </button>
        </div>
      </div>

      @if($live->description)
        <div class="mt-3 whitespace-pre-line border-t pt-3 text-sm text-slate-600">{{ $live->description }}</div>
      @endif
    </div>

    <div class="lg:hidden">
      @include('live._products', ['products' => $live->products])
    </div>

    <div class="overflow-hidden rounded-2xl border bg-white">
      <div class="flex items-center gap-2 border-b p-3 text-sm font-bold">
        💬 Live Chat
        <span id="chatStatusBadge" class="ml-auto text-xs font-semibold {{ $live->status === 'live' ? 'text-emerald-600' : 'text-slate-400' }}">{{ $live->status === 'live' ? '● aktif' : '● menunggu' }}</span>
      </div>

      <div id="chatBox" class="flex h-64 flex-col gap-1 overflow-y-auto bg-slate-50 p-3 text-sm">
        @forelse($comments->reverse() as $c)
          <div class="flex gap-1.5">
            <span class="shrink-0 font-bold text-rose-600">{{ $c->user->name ?? 'Anonim' }}:</span>
            <span class="text-slate-700">{{ $c->body }}</span>
          </div>
        @empty
          <div class="mt-4 text-center text-xs text-slate-400" id="emptyChat">Belum ada komentar. Mulai percakapan! 👋</div>
        @endforelse
      </div>

      @auth
        <div class="flex gap-2 border-t p-3">
          <input id="chatInput" type="text" maxlength="300" placeholder="Tulis komentar..."
            class="flex-1 rounded-xl border-slate-200 px-3 py-2 text-sm focus:border-rose-500 focus:ring-rose-500">
          <button id="chatSend"
            data-url="{{ route('live.comment', $live) }}"
            class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-bold text-white transition hover:bg-rose-700">
            Kirim
          </button>
        </div>
      @else
        <div class="border-t p-3 text-center text-xs text-slate-500">
          <a href="{{ route('login') }}" class="font-semibold text-rose-600 hover:underline">Login</a> untuk ikut komentar
        </div>
      @endauth
    </div>
  </div>

  <div class="hidden lg:block">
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
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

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

  let currentStatus = INITIAL_STATUS;
  let lastCommentAt = @json(optional($comments->sortByDesc('created_at')->first())->created_at?->toISOString());
  let rtcClient = null;
  let joinedChannel = false;
  let remoteUsers = {};
  const localUid = Math.floor(Math.random() * 1000000) + 1;
  let pollTimer = null;
  let heartbeatTimer = null;

  function esc(s) {
    return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  }

  function fmt(n) {
    return Number(n || 0).toLocaleString('id-ID');
  }

  function showWaiting(message, scheduledAt = null) {
    waitingOverlay.classList.remove('hidden');
    if (waitingText) waitingText.textContent = message;
    if (!scheduleText) return;
    if (!scheduledAt) {
      scheduleText.classList.add('hidden');
      return;
    }
    try {
      const date = new Date(scheduledAt);
      scheduleText.textContent = 'Terjadwal: ' + date.toLocaleString('id-ID', {
        day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'
      }) + ' WIB';
      scheduleText.classList.remove('hidden');
    } catch (_) {
      scheduleText.classList.add('hidden');
    }
  }

  function hideWaiting() {
    waitingOverlay.classList.add('hidden');
    if (scheduleText) scheduleText.classList.add('hidden');
  }

  function updateStatusUI(status, scheduledAt = null) {
    currentStatus = status;

    if (status === 'live') {
      liveBadge.classList.remove('hidden');
      viewerBadge.classList.remove('hidden');
      chatStatusBadge.textContent = '● aktif';
      chatStatusBadge.className = 'ml-auto text-xs font-semibold text-emerald-600';
      hideWaiting();
      startHeartbeat();
      ensureJoined();
      return;
    }

    liveBadge.classList.add('hidden');
    viewerBadge.classList.add('hidden');
    if (viewerEl) viewerEl.textContent = '0';
    stopHeartbeat();
    leaveChannel();

    if (status === 'ended') {
      chatStatusBadge.textContent = '● berakhir';
      chatStatusBadge.className = 'ml-auto text-xs font-semibold text-slate-400';
      showWaiting('Live sudah berakhir');
    } else {
      chatStatusBadge.textContent = '● menunggu';
      chatStatusBadge.className = 'ml-auto text-xs font-semibold text-slate-400';
      showWaiting('Live belum dimulai', scheduledAt);
    }
  }

  function appendComment(name, body, createdAt) {
    const empty = document.getElementById('emptyChat');
    if (empty) empty.remove();
    const row = document.createElement('div');
    row.className = 'flex gap-1.5';
    row.innerHTML = `<span class="font-bold text-rose-600 shrink-0">${esc(name)}:</span><span class="text-slate-700">${esc(body)}</span>`;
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

      if (mediaType === 'audio') {
        user.audioTrack.play();
      }
    });

    const handleUserLeft = (user) => {
      delete remoteUsers[user.uid];
      const el = document.getElementById(`remote-player-${user.uid}`);
      if (el) el.remove();
      if (Object.keys(remoteUsers).length === 0 && currentStatus === 'live') {
        showWaiting('Menunggu seller memulai kamera...');
      }
    };

    rtcClient.on('user-unpublished', handleUserLeft);
    rtcClient.on('user-left', handleUserLeft);

    return rtcClient;
  }

  async function ensureJoined() {
    if (joinedChannel || currentStatus !== 'live') return;

    try {
      const res = await fetch(`${TOKEN_URL}?role=audience&uid=${localUid}`, { headers: { 'Accept': 'application/json' } });
      if (!res.ok) return showWaiting('Gagal mengambil token live');
      const info = await res.json();
      if (!info.appId || !info.channel) return showWaiting('Konfigurasi live belum lengkap');

      const client = await ensureRtcClient();
      await client.setClientRole('audience');
      await client.join(info.appId, info.channel, info.token ?? null, info.uid || localUid);
      joinedChannel = true;

      if (Object.keys(remoteUsers).length === 0) {
        showWaiting('Menunggu seller memulai kamera...');
      }
    } catch (err) {
      console.error('Agora join error:', err);
      showWaiting('Gagal menghubungkan ke siaran');
    }
  }

  async function leaveChannel() {
    if (!rtcClient || !joinedChannel) {
      remoteVideoEl.innerHTML = '';
      remoteUsers = {};
      return;
    }

    try {
      await rtcClient.leave();
    } catch (err) {
      console.error('Agora leave error:', err);
    }

    joinedChannel = false;
    remoteUsers = {};
    remoteVideoEl.innerHTML = '';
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
    } catch (err) {
      console.error('Polling live gagal:', err);
    }
  }

  function startPolling() {
    if (pollTimer) return;
    pollTimer = setInterval(pollLive, 3000);
  }

  function stopPolling() {
    if (!pollTimer) return;
    clearInterval(pollTimer);
    pollTimer = null;
  }

  async function heartbeat() {
    if (currentStatus !== 'live') return;
    try {
      const res = await fetch(HEARTBEAT_URL, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
      });
      if (!res.ok) return;
      const data = await res.json();
      if (viewerEl) viewerEl.textContent = fmt(data.viewer_count);
      if (data.status && data.status !== currentStatus) {
        updateStatusUI(data.status);
      }
    } catch (err) {
      console.error('Heartbeat gagal:', err);
    }
  }

  function startHeartbeat() {
    if (heartbeatTimer) return;
    heartbeat();
    heartbeatTimer = setInterval(heartbeat, 15000);
  }

  function stopHeartbeat() {
    if (!heartbeatTimer) return;
    clearInterval(heartbeatTimer);
    heartbeatTimer = null;
  }

  if (likeBtn) {
    likeBtn.addEventListener('click', async () => {
      likeBtn.disabled = true;
      try {
        const res = await fetch(likeBtn.dataset.url, {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        });
        const data = await res.json();
        if (likeIcon) likeIcon.textContent = data.liked ? '❤️' : '🤍';
        if (likeCount) likeCount.textContent = fmt(data.count);
        likeBtn.className = 'flex flex-col items-center gap-0.5 rounded-xl border px-3 py-2 transition ' + (data.liked
          ? 'border-rose-400 bg-rose-50 text-rose-600'
          : 'border-slate-200 text-slate-500 hover:border-rose-300 hover:text-rose-500');
      } catch (err) {
        console.error(err);
      } finally {
        likeBtn.disabled = false;
      }
    });
  }

  if (shareBtn) {
    shareBtn.addEventListener('click', async () => {
      try {
        if (navigator.share) {
          await navigator.share({ title: document.title, url: shareBtn.dataset.shareLink });
        } else {
          await navigator.clipboard.writeText(shareBtn.dataset.shareLink);
          alert('Link disalin!');
        }
        const res = await fetch(shareBtn.dataset.url, {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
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
          'X-CSRF-TOKEN': csrf,
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ body }),
      });
      const data = await res.json();
      if (data.body) {
        appendComment(data.name, data.body, data.created_at);
        chatInput.value = '';
      }
    } catch (err) {
      console.error(err);
    } finally {
      chatSend.disabled = false;
    }
  }

  if (chatSend) chatSend.addEventListener('click', sendComment);
  if (chatInput) chatInput.addEventListener('keydown', e => { if (e.key === 'Enter') sendComment(); });

  updateStatusUI(INITIAL_STATUS, INITIAL_SCHEDULED_AT);
  startPolling();
  pollLive();

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      stopHeartbeat();
    } else if (currentStatus === 'live') {
      startHeartbeat();
      heartbeat();
    }
  });

  window.addEventListener('beforeunload', () => {
    stopPolling();
    stopHeartbeat();
    leaveChannel();
  });
})();
</script>
@endpush
