@extends('layouts.market')

@section('enableRealtimeCounters', '1')

@section('content')
@php
  $agoraAppId = (string) config('services.agora.app_id', '');
  $agoraHostReady = filled($agoraAppId);
@endphp

<style>
  #localVideo video,
  #localPreviewVideo {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover;
  }

  .live-host-card {
    border-radius: 28px;
    border: 1px solid rgba(230, 62, 109, 0.12);
    background: linear-gradient(180deg, #ffffff 0%, #fff9fb 100%);
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.05);
  }

  .host-chip {
    display: inline-flex;
    align-items: center;
    gap: .35rem;
    border-radius: 9999px;
    padding: .45rem .7rem;
    font-size: .75rem;
    font-weight: 800;
    line-height: 1;
  }

  .host-action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: .55rem;
    border-radius: 1rem;
    padding: .8rem 1rem;
    font-size: .875rem;
    font-weight: 800;
    transition: .2s ease;
  }

  .host-action-btn:hover {
    transform: translateY(-1px);
  }

  .host-tool-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: .35rem;
    border-radius: 1.1rem;
    border: 1px solid rgb(226 232 240);
    padding: .95rem .8rem;
    text-align: center;
    transition: .2s ease;
    background: white;
  }

  .host-tool-btn:hover {
    transform: translateY(-1px);
    border-color: rgba(230, 62, 109, .22);
    background: rgb(255 248 251);
  }

  .host-focus-btn {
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
  }

  .host-focus-btn:hover {
    background: rgba(15, 23, 42, 0.72);
  }

  .focus-comments-panel {
    position: absolute;
    right: 12px;
    bottom: 12px;
    z-index: 13;
    width: min(340px, calc(100% - 24px));
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 20px;
    background: rgba(15, 23, 42, 0.58);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    color: white;
    box-shadow: 0 20px 35px rgba(0,0,0,.22);
    overflow: hidden;
    display: none;
  }

  .focus-comments-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    padding: .85rem .95rem;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    font-size: .8rem;
    font-weight: 800;
  }

  .focus-comments-body {
    max-height: 220px;
    overflow-y: auto;
    padding: .8rem .95rem;
    display: flex;
    flex-direction: column;
    gap: .55rem;
  }

  .focus-comment-item {
    font-size: .82rem;
    line-height: 1.35rem;
    color: rgba(255,255,255,.92);
    word-break: break-word;
  }

  .focus-comment-name {
    color: #ff9fbd;
    font-weight: 800;
    margin-right: .35rem;
  }

  .focus-comment-empty {
    font-size: .78rem;
    color: rgba(255,255,255,.65);
    text-align: center;
    padding: .4rem 0;
  }

  .focus-comments-toggle {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    border-radius: 9999px;
    background: rgba(255,255,255,.08);
    color: white;
    border: 1px solid rgba(255,255,255,.08);
    cursor: pointer;
  }

  .focus-comments-toggle:hover {
    background: rgba(255,255,255,.14);
  }

  .focus-comments-collapsed .focus-comments-body {
    display: none;
  }

  @media (max-width: 1023px) {
    body.seller-live-focus > header,
    body.seller-live-focus > footer,
    body.seller-live-focus nav {
      display: none !important;
    }

    body.seller-live-focus main {
      max-width: 100% !important;
      width: 100% !important;
      margin: 0 !important;
      padding: 0 !important;
    }

    body.seller-live-focus #sellerLivePage {
      display: block !important;
      margin: 0 !important;
      padding: 0 !important;
    }

    body.seller-live-focus #sellerPlayerStage {
      position: fixed !important;
      inset: 0 !important;
      z-index: 999 !important;
      border: 0 !important;
      border-radius: 0 !important;
      background: #000 !important;
      box-shadow: none !important;
      margin: 0 !important;
    }

    body.seller-live-focus #sellerPlayerWrap {
      height: 100dvh !important;
      min-height: 100dvh !important;
      aspect-ratio: auto !important;
      border-radius: 0 !important;
      background: #000 !important;
    }

    body.seller-live-focus #hostMetaCard,
    body.seller-live-focus #cameraToolsCard,
    body.seller-live-focus #hostInfoCard,
    body.seller-live-focus #hostSidePanel {
      display: none !important;
    }

    body.seller-live-focus #sellerMetaBar {
      display: block !important;
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 12;
      padding: 14px;
      background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,.78) 70%);
    }

    body.seller-live-focus #sellerMetaInner {
      display: flex !important;
    }

    body.seller-live-focus #sellerMetaTitle,
    body.seller-live-focus #sellerMetaText {
      color: white !important;
    }

    body.seller-live-focus #focusCommentsPanel {
      display: block !important;
    }
  }

  @media (max-width: 640px) {
    .focus-comments-panel {
      right: 10px;
      left: 10px;
      width: auto;
      bottom: 72px;
    }

    .focus-comments-body {
      max-height: 180px;
    }
  }
</style>

@if(session('success'))
  <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700 shadow-sm">
    ✅ {{ session('success') }}
  </div>
@endif

@if($errors->any())
  <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 shadow-sm">
    <div class="font-bold mb-1">Ada data yang perlu diperbaiki:</div>
    <ul class="list-disc pl-5 space-y-1">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

@if(!$agoraHostReady)
  <div class="mb-4 rounded-2xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-800 shadow-sm">
    <div class="font-bold mb-1">Konfigurasi live belum siap.</div>
    <div>Isi <span class="font-mono">AGORA_APP_ID</span> dulu. Tanpa itu host tidak bisa join ke live demo.</div>
  </div>
@endif

<div id="httpsWarning" class="hidden mb-4 rounded-2xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-800 shadow-sm"></div>
<div id="cameraStatus" class="hidden mb-4 rounded-2xl border px-4 py-3 text-sm shadow-sm"></div>

<div class="mb-5 flex flex-wrap items-start justify-between gap-3">
  <div>
    <div class="mb-2 flex flex-wrap items-center gap-2 text-xs font-semibold">
      <span id="statusBadge" class="rounded-full px-2.5 py-1 {{ $live->status === 'live' ? 'bg-rose-100 text-rose-600' : ($live->status === 'ended' ? 'bg-slate-100 text-slate-500' : 'bg-amber-100 text-amber-700') }}">
        {{ $live->status === 'scheduled' ? 'DRAFT' : strtoupper($live->status) }}
      </span>
      <span class="rounded-full bg-slate-100 px-2.5 py-1 text-slate-600">❤️ <span id="likeCount">{{ number_format($live->like_count ?? 0, 0, ',', '.') }}</span></span>
      <span class="rounded-full bg-slate-100 px-2.5 py-1 text-slate-600">👁 <span id="viewerCount">{{ number_format($live->viewer_count ?? 0, 0, ',', '.') }}</span></span>
      <span class="rounded-full bg-slate-100 px-2.5 py-1 text-slate-600">🔗 <span id="shareCount">{{ number_format($live->share_count ?? 0, 0, ',', '.') }}</span></span>
    </div>
    <h1 class="text-2xl font-black leading-tight text-[#16213e]">{{ $live->title }}</h1>
    <p class="mt-1 text-sm text-slate-500">Kelola kamera, status live, dan produk yang tampil dari satu halaman ini.</p>
  </div>

  <div class="flex flex-wrap gap-2">
    <a href="{{ route('live.show', $live) }}" target="_blank" class="rounded-full bg-[#e63e6d] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
      Buka Halaman Penonton
    </a>
    <a href="{{ route('seller.live.index') }}" class="rounded-full bg-slate-100 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-200">
      ← Kembali
    </a>
  </div>
</div>

<div id="sellerLivePage" class="grid grid-cols-1 gap-4 lg:grid-cols-3">
  <div class="space-y-4 lg:col-span-2">

    <div id="sellerPlayerStage" class="live-host-card relative overflow-hidden bg-[#0b1120]">
      <div id="sellerPlayerWrap" class="relative aspect-video overflow-hidden bg-black">
        <div id="localVideo" class="h-full w-full"></div>

        <div id="cameraOverlay" class="absolute inset-0 z-[5] flex flex-col items-center justify-center gap-3 bg-black/75 p-6 text-center text-white">
          <div class="text-5xl">📷</div>
          <div class="max-w-md">
            <div class="text-base font-bold">Preview kamera seller</div>
            <p class="mt-1 text-sm text-white/80">
              Klik tombol di bawah untuk mengaktifkan kamera dan mikrofon sebelum live dimulai.
            </p>
          </div>
          <button id="startCameraBtn" type="button" class="cursor-pointer rounded-full bg-[#e63e6d] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.20)]">
            Aktifkan Kamera
          </button>
        </div>

        <div class="absolute left-3 top-3 z-10 flex items-center gap-2">
          <div id="liveBadge" class="{{ $live->status === 'live' ? '' : 'hidden' }} rounded-full bg-[#e63e6d] px-3 py-1.5 text-xs font-black text-white animate-pulse shadow-lg">
            🔴 LIVE
          </div>

          <div id="liveDuration" class="{{ $live->status === 'live' && $live->started_at ? '' : 'hidden' }} rounded-full bg-black/60 px-3 py-1.5 text-xs font-mono text-white border border-white/10">
            00:00:00
          </div>
        </div>

        <div class="absolute right-3 top-3 z-10 flex items-center gap-2">
          <button id="hostFocusToggleBtn" type="button" class="host-focus-btn lg:hidden">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 3H5a2 2 0 0 0-2 2v3m16 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M5 16v3a2 2 0 0 0 2 2h3" />
            </svg>
            <span>Perbesar</span>
          </button>

          <button id="hostFocusExitBtn" type="button" class="host-focus-btn" style="display:none;">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 9H5V5m10 0h4v4m0 6v4h-4M9 19H5v-4" />
            </svg>
            <span>Tutup</span>
          </button>
        </div>

        <div id="focusCommentsPanel" class="focus-comments-panel focus-comments-collapsed">
          <div class="focus-comments-header">
            <div class="flex items-center gap-2">
              <span>💬</span>
              <span>Komentar Live</span>
            </div>
            <button id="focusCommentsToggle" type="button" class="focus-comments-toggle" aria-label="Toggle komentar">
              <svg id="focusCommentsChevron" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7" />
              </svg>
            </button>
          </div>
          <div id="focusCommentsBody" class="focus-comments-body">
            <div id="focusCommentsEmpty" class="focus-comment-empty">Belum ada komentar masuk.</div>
          </div>
        </div>

        <div id="sellerMetaBar" class="pointer-events-none absolute inset-x-0 bottom-0 z-[8] hidden">
          <div id="sellerMetaInner" class="hidden items-end justify-between gap-3">
            <div class="min-w-0">
              <div id="sellerMetaTitle" class="line-clamp-2 text-base font-black text-white">{{ $live->title }}</div>
              <div id="sellerMetaText" class="mt-1 text-xs font-semibold text-white/80">Preview host • Mode fokus video</div>
            </div>

            <div class="shrink-0 inline-flex items-center gap-1 rounded-full bg-white/10 px-3 py-1.5 text-xs font-bold text-white border border-white/10">
              Host Focus
            </div>
          </div>
        </div>
      </div>
    </div>

    <div id="hostMetaCard" class="live-host-card rounded-[28px] p-4 md:p-5">
      <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
        <div class="min-w-0">
          <div class="flex flex-wrap items-center gap-2">
            <span class="host-chip bg-rose-50 text-[#e63e6d] border border-rose-100">
              Host Live Marketiva
            </span>

            @if($live->status === 'ended')
              <span class="host-chip bg-slate-100 text-slate-600">Siaran Berakhir</span>
            @elseif($live->status === 'scheduled')
              <span class="host-chip bg-amber-50 text-amber-700">Siap Tayang</span>
            @endif
          </div>

          <div class="mt-3 text-xl font-black text-[#16213e] line-clamp-2">{{ $live->title }}</div>
          <div class="mt-1 text-sm text-slate-500">Monitor kamera, status live, dan kenyamanan tayangan dari perangkat seller.</div>
        </div>

        <div class="flex flex-wrap gap-2 lg:hidden">
          <button id="hostFocusToggleBtn2" type="button" class="host-action-btn bg-[#16213e] text-white hover:bg-[#0f172f]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M8 3H5a2 2 0 0 0-2 2v3m16 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M5 16v3a2 2 0 0 0 2 2h3" />
            </svg>
            Perbesar Layar
          </button>
        </div>
      </div>
    </div>

    <div id="cameraToolsCard" class="live-host-card rounded-[28px] p-4 md:p-5">
      <div class="mb-3">
        <div class="text-base font-black text-[#16213e]">Kontrol kamera & mikrofon</div>
        <div class="text-sm text-slate-500">Akses cepat untuk mengelola preview dan perangkat sebelum atau saat live berjalan.</div>
      </div>

      <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
        <button id="startCameraBtn2" type="button" class="host-tool-btn">
          <span class="text-2xl">📷</span>
          <span class="text-sm font-black text-[#16213e]">Kamera</span>
        </button>

        <button id="toggleMicBtn" type="button" class="host-tool-btn">
          <span class="text-2xl">🎙️</span>
          <span class="text-sm font-black text-[#16213e]">Mik ON</span>
        </button>

        <button id="toggleCamBtn" type="button" class="host-tool-btn">
          <span class="text-2xl">📹</span>
          <span class="text-sm font-black text-[#16213e]">Video ON</span>
        </button>

        <button id="flipCamBtn" type="button" class="host-tool-btn">
          <span class="text-2xl">🔄</span>
          <span class="text-sm font-black text-[#16213e]">Ganti Kamera</span>
        </button>
      </div>

      <div class="mt-4 rounded-2xl border border-rose-100 bg-white px-4 py-3 text-xs text-slate-500">
        Catatan: kamera browser hanya bisa aktif di halaman <span class="font-bold text-[#16213e]">HTTPS</span> atau <span class="font-bold text-[#16213e]">localhost</span>.
      </div>
    </div>

    <div id="hostInfoCard" class="live-host-card rounded-[28px] p-4 md:p-5">
      @if($live->status === 'scheduled')
        <p class="mb-3 text-sm text-slate-500">Aktifkan preview kamera dulu. Setelah siap, klik mulai live.</p>

        @if($agoraHostReady)
          <form method="POST" action="{{ route('seller.live.status', $live) }}">
            @csrf
            <input type="hidden" name="status" value="live">
            <button type="submit" class="w-full rounded-2xl bg-[#e63e6d] px-4 py-3 text-base font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
              🔴 Mulai Live Sekarang
            </button>
          </form>
        @else
          <button type="button" disabled class="w-full cursor-not-allowed rounded-2xl bg-slate-300 px-4 py-3 text-base font-black text-white">
            🔒 Mulai Live Dinonaktifkan
          </button>
        @endif

      @elseif($live->status === 'live')
        <div class="flex flex-col gap-3 md:flex-row">
          <div class="flex-1 rounded-2xl bg-rose-50 px-4 py-3 text-center text-sm font-bold text-rose-700 animate-pulse border border-rose-100">
            Live sedang berjalan dan kamera akan otomatis mencoba publish.
          </div>
          <form method="POST" action="{{ route('seller.live.status', $live) }}" class="md:w-auto">
            @csrf
            <input type="hidden" name="status" value="ended">
            <button type="submit" onclick="return confirm('Akhiri sesi live ini?')" class="w-full rounded-2xl bg-[#16213e] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#0f172f]">
              ⏹ Akhiri Live
            </button>
          </form>
        </div>
      @else
        <div class="rounded-2xl bg-slate-100 px-4 py-3 text-center text-sm font-semibold text-slate-500">
          ✅ Live sudah berakhir.
        </div>
      @endif

      <div class="mt-5 rounded-2xl border border-rose-100 bg-white p-4">
        <div class="mb-3 flex items-center justify-between gap-2">
          <h2 class="text-base font-black text-[#16213e]">Detail live</h2>
          <span class="text-xs text-slate-400">ID #{{ $live->id }}</span>
        </div>

        <dl class="grid grid-cols-1 gap-3 text-sm md:grid-cols-2">
          <div>
            <dt class="font-semibold text-slate-500">Judul</dt>
            <dd class="mt-1 text-slate-800">{{ $live->title }}</dd>
          </div>
          <div>
            <dt class="font-semibold text-slate-500">Jadwal</dt>
            <dd class="mt-1 text-slate-800">{{ $live->scheduled_at ? $live->scheduled_at->timezone('Asia/Jakarta')->format('d M Y H:i') . ' WIB' : 'Tidak dijadwalkan' }}</dd>
          </div>
          <div class="md:col-span-2">
            <dt class="font-semibold text-slate-500">Deskripsi</dt>
            <dd class="mt-1 whitespace-pre-line text-slate-800">{{ $live->description ?: 'Belum ada deskripsi live.' }}</dd>
          </div>
        </dl>
      </div>
    </div>
  </div>

  <div id="hostSidePanel" class="space-y-4">
    <div class="live-host-card rounded-[28px] p-4">
      <h2 class="mb-3 text-base font-black text-[#16213e]">Tautan live</h2>
      <div class="rounded-2xl bg-slate-50 p-3 text-xs text-slate-600 break-all border border-slate-200">
        {{ route('live.show', $live) }}
      </div>
      <button id="copyLiveLinkBtn" type="button" class="mt-3 w-full rounded-2xl bg-[#16213e] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#0f172f]">
        Salin Link Penonton
      </button>
    </div>

    <div class="live-host-card rounded-[28px] p-4">
      <h2 class="mb-3 text-base font-black text-[#16213e]">Stat live</h2>
      <div class="grid grid-cols-3 gap-2 text-center text-sm">
        <div class="rounded-2xl bg-rose-50 border border-rose-100 px-3 py-4">
          <div class="text-xs font-semibold text-slate-500">Like</div>
          <div class="mt-1 text-lg font-black text-[#16213e]" id="likeCountCard">{{ number_format($live->like_count ?? 0, 0, ',', '.') }}</div>
        </div>
        <div class="rounded-2xl bg-slate-50 border border-slate-200 px-3 py-4">
          <div class="text-xs font-semibold text-slate-500">Viewer</div>
          <div class="mt-1 text-lg font-black text-[#16213e]" id="viewerCountCard">{{ number_format($live->viewer_count ?? 0, 0, ',', '.') }}</div>
        </div>
        <div class="rounded-2xl bg-rose-50 border border-rose-100 px-3 py-4">
          <div class="text-xs font-semibold text-slate-500">Share</div>
          <div class="mt-1 text-lg font-black text-[#16213e]" id="shareCountCard">{{ number_format($live->share_count ?? 0, 0, ',', '.') }}</div>
        </div>
      </div>
    </div>

    <div class="live-host-card rounded-[28px] p-4">
      <h2 class="mb-3 text-base font-black text-[#16213e]">Produk yang tampil saat live</h2>
      <form method="POST" action="{{ route('seller.live.products', $live) }}" class="space-y-3">
        @csrf
        <div class="max-h-[28rem] space-y-2 overflow-y-auto rounded-2xl border border-slate-200 bg-slate-50 p-3">
          @forelse($products as $product)
            <label class="flex items-center gap-3 rounded-2xl border border-transparent bg-white p-2.5 text-sm transition hover:border-rose-200 hover:bg-rose-50 cursor-pointer">
              <input type="checkbox" name="product_ids[]" value="{{ $product->id }}" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500" @checked(in_array($product->id, $selectedIds))>

              <img src="{{ $product->mainImageUrl() }}" alt="{{ $product->name }}" class="h-12 w-12 rounded-xl object-cover border bg-slate-100">

              <div class="min-w-0 flex-1">
                <div class="truncate font-semibold text-slate-800">{{ $product->name }}</div>
                <div class="text-xs text-slate-500">Rp {{ number_format($product->discountedPrice(), 0, ',', '.') }}</div>
              </div>
            </label>
          @empty
            <div class="rounded-2xl bg-white px-3 py-4 text-center text-sm text-slate-500">
              Belum ada produk aktif di toko ini.
            </div>
          @endforelse
        </div>

        <button type="submit" class="w-full rounded-2xl bg-[#e63e6d] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
          Simpan Daftar Produk Live
        </button>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://download.agora.io/sdk/release/AgoraRTC_N-4.22.0.js"></script>
<script>
(function () {
  'use strict';

  const TOKEN_URL = @json(route('seller.live.agora-token', $live));
  const POLL_URL = @json(route('seller.live.poll', $live));
  const VIEWER_POLL_URL = @json(route('live.poll', $live));
  const LIVE_URL = @json(route('live.show', $live));
  const INITIAL_STATUS = @json($live->status);
  const STARTED_AT = @json(optional($live->started_at)?->toISOString());
  const HOST_READY = @json($agoraHostReady);

  const localVideoEl = document.getElementById('localVideo');
  const overlay = document.getElementById('cameraOverlay');
  const liveBadge = document.getElementById('liveBadge');
  const durationEl = document.getElementById('liveDuration');
  const httpsWarning = document.getElementById('httpsWarning');
  const cameraStatus = document.getElementById('cameraStatus');
  const statusBadge = document.getElementById('statusBadge');
  const likeCountEl = document.getElementById('likeCount');
  const viewerCountEl = document.getElementById('viewerCount');
  const shareCountEl = document.getElementById('shareCount');
  const likeCountCardEl = document.getElementById('likeCountCard');
  const viewerCountCardEl = document.getElementById('viewerCountCard');
  const shareCountCardEl = document.getElementById('shareCountCard');
  const micBtn = document.getElementById('toggleMicBtn');
  const camBtn = document.getElementById('toggleCamBtn');
  const startBtn = document.getElementById('startCameraBtn');
  const startBtn2 = document.getElementById('startCameraBtn2');
  const flipBtn = document.getElementById('flipCamBtn');
  const copyLiveLinkBtn = document.getElementById('copyLiveLinkBtn');

  const hostFocusToggleBtn = document.getElementById('hostFocusToggleBtn');
  const hostFocusToggleBtn2 = document.getElementById('hostFocusToggleBtn2');
  const hostFocusExitBtn = document.getElementById('hostFocusExitBtn');
  const sellerPlayerStage = document.getElementById('sellerPlayerStage');

  const focusCommentsPanel = document.getElementById('focusCommentsPanel');
  const focusCommentsBody = document.getElementById('focusCommentsBody');
  const focusCommentsEmpty = document.getElementById('focusCommentsEmpty');
  const focusCommentsToggle = document.getElementById('focusCommentsToggle');
  const focusCommentsChevron = document.getElementById('focusCommentsChevron');

  let currentStatus = INITIAL_STATUS;
  let agoraClient = null;
  let localAudioTrack = null;
  let localVideoTrack = null;
  let joinedChannel = false;
  let publishedTracks = false;
  let micEnabled = true;
  let camEnabled = true;
  let pollTimer = null;
  let commentPollTimer = null;
  let durationTimer = null;
  let lastCommentAt = null;
  const localUid = Math.floor(Math.random() * 1000000) + 1;
  const POLL_INTERVAL = 10000;
  const COMMENT_POLL_INTERVAL = 6000;

  let focusActive = false;
  let autoLandscapeFocus = false;
  let commentsCollapsed = true;

  function fmt(n) {
    return Number(n || 0).toLocaleString('id-ID');
  }

  function esc(s) {
    return String(s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;');
  }

  function isMobileViewport() {
    return window.matchMedia('(max-width: 1023px)').matches;
  }

  function isLandscapeMobile() {
    return isMobileViewport() && window.matchMedia('(orientation: landscape)').matches;
  }

  function syncFocusUi() {
    if (hostFocusToggleBtn) {
      hostFocusToggleBtn.style.display = focusActive ? 'none' : 'inline-flex';
      const span = hostFocusToggleBtn.querySelector('span');
      if (span) span.textContent = 'Perbesar';
    }

    if (hostFocusExitBtn) {
      hostFocusExitBtn.style.display = focusActive ? 'inline-flex' : 'none';
    }

    if (hostFocusToggleBtn2) {
      hostFocusToggleBtn2.style.display = focusActive ? 'none' : 'inline-flex';
    }
  }

  function syncCommentsPanelUi() {
    if (!focusCommentsPanel) return;
    focusCommentsPanel.classList.toggle('focus-comments-collapsed', commentsCollapsed);
    if (focusCommentsChevron) {
      focusCommentsChevron.style.transform = commentsCollapsed ? 'rotate(0deg)' : 'rotate(180deg)';
    }
  }

  async function tryNativeFullscreen() {
    try {
      if (sellerPlayerStage && sellerPlayerStage.requestFullscreen && !document.fullscreenElement) {
        await sellerPlayerStage.requestFullscreen();
      }
    } catch (_) {}
  }

  async function enterFocusMode(auto = false) {
    if (!isMobileViewport() || focusActive) return;
    focusActive = true;
    document.body.classList.add('seller-live-focus');
    syncFocusUi();

    if (!auto) {
      await tryNativeFullscreen();
    }
  }

  async function exitFocusMode(force = false) {
    if (!focusActive && !force) return;
    focusActive = false;
    autoLandscapeFocus = false;
    document.body.classList.remove('seller-live-focus');
    syncFocusUi();

    try {
      if (document.fullscreenElement) {
        await document.exitFullscreen();
      }
    } catch (_) {}
  }

  function handleOrientationFocus() {
    if (isLandscapeMobile()) {
      autoLandscapeFocus = true;
      enterFocusMode(true);
    } else if (autoLandscapeFocus) {
      exitFocusMode(true);
    }
  }

  hostFocusToggleBtn?.addEventListener('click', () => {
    autoLandscapeFocus = false;
    enterFocusMode(false);
  });

  hostFocusToggleBtn2?.addEventListener('click', () => {
    autoLandscapeFocus = false;
    enterFocusMode(false);
  });

  hostFocusExitBtn?.addEventListener('click', () => {
    exitFocusMode();
  });

  focusCommentsToggle?.addEventListener('click', () => {
    commentsCollapsed = !commentsCollapsed;
    syncCommentsPanelUi();
  });

  function showStatus(message, variant = 'info') {
    if (!cameraStatus) return;

    cameraStatus.classList.remove(
      'hidden',
      'border-emerald-200', 'bg-emerald-50', 'text-emerald-700',
      'border-amber-200', 'bg-amber-50', 'text-amber-700',
      'border-rose-200', 'bg-rose-50', 'text-rose-700',
      'border-sky-200', 'bg-sky-50', 'text-sky-700'
    );

    if (variant === 'success') {
      cameraStatus.classList.add('border-emerald-200', 'bg-emerald-50', 'text-emerald-700');
    } else if (variant === 'warning') {
      cameraStatus.classList.add('border-amber-200', 'bg-amber-50', 'text-amber-700');
    } else if (variant === 'error') {
      cameraStatus.classList.add('border-rose-200', 'bg-rose-50', 'text-rose-700');
    } else {
      cameraStatus.classList.add('border-sky-200', 'bg-sky-50', 'text-sky-700');
    }

    cameraStatus.textContent = message;
  }

  function showHttpsWarning(message) {
    if (!httpsWarning) return;
    httpsWarning.classList.remove('hidden');
    httpsWarning.innerHTML = message;
  }

  function isTrustedLocalhost(hostname) {
    return hostname === 'localhost' || hostname === '127.0.0.1' || hostname.endsWith('.localhost');
  }

  function ensureSecureContextForMedia() {
    const secure = window.location.protocol === 'https:' || isTrustedLocalhost(window.location.hostname);

    if (!secure) {
      showHttpsWarning(
        '<div class="font-bold mb-1">Browser memblokir kamera di halaman ini.</div>' +
        '<div>Alamat saat ini <span class="font-mono">' + window.location.origin + '</span> bukan secure context. Gunakan HTTPS atau localhost.</div>'
      );
      showStatus('Kamera tidak bisa aktif di domain HTTP biasa. Buka project lewat HTTPS atau localhost.', 'warning');
      return false;
    }

    if (httpsWarning) {
      httpsWarning.classList.add('hidden');
      httpsWarning.innerHTML = '';
    }

    return true;
  }

  function updateButtons() {
    if (micBtn) {
      const icon = micEnabled ? '🎙️' : '🔇';
      const label = micEnabled ? 'Mik ON' : 'Mik OFF';
      micBtn.innerHTML = `<span class="text-2xl">${icon}</span><span class="text-sm font-black text-[#16213e]">${label}</span>`;
    }

    if (camBtn) {
      const icon = camEnabled ? '📹' : '🚫';
      const label = camEnabled ? 'Video ON' : 'Video OFF';
      camBtn.innerHTML = `<span class="text-2xl">${icon}</span><span class="text-sm font-black text-[#16213e]">${label}</span>`;
    }
  }

  function updateCounts(data) {
    if (likeCountEl) likeCountEl.textContent = fmt(data.like_count);
    if (viewerCountEl) viewerCountEl.textContent = fmt(data.viewer_count);
    if (shareCountEl) shareCountEl.textContent = fmt(data.share_count);
    if (likeCountCardEl) likeCountCardEl.textContent = fmt(data.like_count);
    if (viewerCountCardEl) viewerCountCardEl.textContent = fmt(data.viewer_count);
    if (shareCountCardEl) shareCountCardEl.textContent = fmt(data.share_count);
  }

  function updateStatusBadge(status) {
    if (!statusBadge) return;

    statusBadge.textContent = status === 'scheduled' ? 'DRAFT' : String(status).toUpperCase();
    statusBadge.classList.remove('bg-rose-100', 'text-rose-600', 'bg-slate-100', 'text-slate-500', 'bg-amber-100', 'text-amber-700');

    if (status === 'live') {
      statusBadge.classList.add('bg-rose-100', 'text-rose-600');
      liveBadge?.classList.remove('hidden');
    } else if (status === 'ended') {
      statusBadge.classList.add('bg-slate-100', 'text-slate-500');
      liveBadge?.classList.add('hidden');
    } else {
      statusBadge.classList.add('bg-amber-100', 'text-amber-700');
      liveBadge?.classList.add('hidden');
    }
  }

  function normalizeAgoraError(err) {
    const code = err?.code || err?.name || '';
    const message = String(err?.message || err || 'Unknown error');

    if (code === 'PERMISSION_DENIED' || message.includes('Permission denied') || message.includes('NotAllowedError')) {
      return 'Izin kamera atau mikrofon ditolak. Klik ikon kamera di address bar browser lalu izinkan akses kamera dan mikrofon.';
    }

    if (code === 'NOT_SUPPORTED' || message.includes('getUserMedia') || message.includes('not supported')) {
      return 'Browser tidak bisa memakai getUserMedia di halaman ini. Gunakan Chrome atau Edge terbaru.';
    }

    if (code === 'DEVICE_NOT_FOUND' || code === 'NOT_FOUND' || message.includes('NotFoundError')) {
      return 'Kamera atau mikrofon tidak ditemukan. Pastikan perangkat ada dan tidak sedang dipakai aplikasi lain.';
    }

    if (code === 'NOT_READABLE' || message.includes('NotReadableError')) {
      return 'Kamera terdeteksi tetapi sedang dipakai aplikasi lain seperti Zoom, Meet, Teams, OBS, atau browser tab lain.';
    }

    return message;
  }

  function browserSupported() {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
      showStatus('Browser ini tidak menyediakan navigator.mediaDevices.getUserMedia. Gunakan Chrome, Edge, Firefox, atau Safari yang lebih baru.', 'error');
      return false;
    }

    if (!window.AgoraRTC) {
      showStatus('SDK Agora gagal dimuat. Coba reload halaman sekali lagi.', 'error');
      return false;
    }

    return ensureSecureContextForMedia();
  }

  async function fetchAgoraConfig(role = 'host') {
    const res = await fetch(`${TOKEN_URL}?role=${encodeURIComponent(role)}&uid=${localUid}`, {
      headers: { 'Accept': 'application/json' },
      credentials: 'same-origin',
    });

    if (!res.ok) {
      throw new Error('Gagal mengambil config Agora. HTTP ' + res.status);
    }

    const data = await res.json();

    if (!data.appId || !data.channel) {
      throw new Error('Konfigurasi Agora belum lengkap. Pastikan AGORA_APP_ID sudah terisi.');
    }

    return data;
  }

  async function ensureTracks() {
    if (localAudioTrack && localVideoTrack) return;

    const tracks = await AgoraRTC.createMicrophoneAndCameraTracks(
      { AEC: true, ANS: true },
      { encoderConfig: '480p_1' }
    );

    localAudioTrack = tracks[0];
    localVideoTrack = tracks[1];

    localVideoEl.innerHTML = '';
    localVideoTrack.play(localVideoEl);
    overlay?.classList.add('hidden');

    micEnabled = true;
    camEnabled = true;
    updateButtons();
  }

  async function ensureClient() {
    if (agoraClient) return agoraClient;

    agoraClient = AgoraRTC.createClient({ mode: 'live', codec: 'vp8' });
    await agoraClient.setClientRole('host');
    return agoraClient;
  }

  async function startPreviewOrLive() {
    if (!browserSupported()) return;

    try {
      showStatus('Meminta izin kamera dan mikrofon...', 'info');
      await ensureTracks();
      showStatus('Preview kamera aktif.', 'success');

      if (currentStatus === 'live') {
        await joinAndPublish();
      }
    } catch (err) {
      console.error('Camera start error:', err);
      showStatus(normalizeAgoraError(err), 'error');
    }
  }

  async function joinAndPublish() {
    if (!browserSupported()) return;
    if (!HOST_READY) {
      showStatus('Live demo belum bisa tayang karena AGORA_APP_ID belum terisi.', 'warning');
      return;
    }

    try {
      await ensureTracks();
      const info = await fetchAgoraConfig('host');
      const client = await ensureClient();

      if (!joinedChannel) {
        await client.join(info.appId, info.channel, info.token ?? null, info.uid || localUid);
        joinedChannel = true;
      }

      if (!publishedTracks) {
        await client.publish([localAudioTrack, localVideoTrack]);
        publishedTracks = true;
      }

      showStatus(info.demo_mode
        ? 'Kamera berhasil dipublish ke live demo tanpa certificate.'
        : 'Kamera berhasil dipublish ke channel live.', 'success');
    } catch (err) {
      console.error('Agora publish error:', err);
      showStatus(normalizeAgoraError(err), 'error');
    }
  }

  async function toggleMic() {
    if (!localAudioTrack) {
      await startPreviewOrLive();
      return;
    }

    micEnabled = !micEnabled;
    await localAudioTrack.setEnabled(micEnabled);
    updateButtons();
  }

  async function toggleCam() {
    if (!localVideoTrack) {
      await startPreviewOrLive();
      return;
    }

    camEnabled = !camEnabled;
    await localVideoTrack.setEnabled(camEnabled);
    updateButtons();
  }

  async function flipCamera() {
    if (!localVideoTrack) {
      await startPreviewOrLive();
      return;
    }

    try {
      const cameras = await AgoraRTC.getCameras();
      if (!Array.isArray(cameras) || cameras.length < 2) {
        showStatus('Hanya ada satu kamera yang terdeteksi.', 'warning');
        return;
      }

      const currentDeviceId = localVideoTrack.getMediaStreamTrack()?.getSettings?.().deviceId || null;
      const currentIndex = cameras.findIndex(cam => cam.deviceId === currentDeviceId);
      const nextCamera = cameras[(currentIndex + 1 + cameras.length) % cameras.length];

      await localVideoTrack.setDevice(nextCamera.deviceId);
      showStatus('Berhasil pindah ke kamera lain: ' + (nextCamera.label || 'kamera berikutnya') + '.', 'success');
    } catch (err) {
      console.error('Flip camera error:', err);
      showStatus('Gagal mengganti kamera: ' + normalizeAgoraError(err), 'error');
    }
  }

  async function stopEverything() {
    try {
      if (localAudioTrack) {
        localAudioTrack.stop();
        localAudioTrack.close();
        localAudioTrack = null;
      }

      if (localVideoTrack) {
        localVideoTrack.stop();
        localVideoTrack.close();
        localVideoTrack = null;
      }

      if (agoraClient && joinedChannel) {
        try {
          await agoraClient.leave();
        } catch (err) {
          console.error('Agora leave error:', err);
        }
      }
    } finally {
      joinedChannel = false;
      publishedTracks = false;
      agoraClient = null;
    }
  }

  function appendFocusComment(name, body, createdAt) {
    if (!focusCommentsBody) return;
    if (focusCommentsEmpty) {
      focusCommentsEmpty.remove();
    }

    const item = document.createElement('div');
    item.className = 'focus-comment-item';
    item.dataset.createdAt = createdAt || '';
    item.innerHTML = `<span class="focus-comment-name">${esc(name)}:</span><span>${esc(body)}</span>`;
    focusCommentsBody.appendChild(item);
    focusCommentsBody.scrollTop = focusCommentsBody.scrollHeight;

    const all = focusCommentsBody.querySelectorAll('.focus-comment-item');
    if (all.length > 35) {
      all[0].remove();
    }

    if (createdAt) {
      lastCommentAt = createdAt;
    }
  }

  async function pollViewerComments() {
    try {
      const url = new URL(VIEWER_POLL_URL, window.location.origin);
      if (lastCommentAt) {
        url.searchParams.set('since', lastCommentAt);
      }

      const res = await fetch(url.toString(), {
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin',
      });

      if (!res.ok) return;

      const data = await res.json();

      if (Array.isArray(data.comments) && data.comments.length) {
        [...data.comments].reverse().forEach(comment => {
          appendFocusComment(comment.name, comment.body, comment.created_at);
        });
      }
    } catch (err) {
      console.error('Focus comment poll error:', err);
    }
  }

  async function pollLive() {
    try {
      const res = await fetch(POLL_URL, {
        headers: { 'Accept': 'application/json' },
        credentials: 'same-origin',
      });

      if (!res.ok) return;

      const data = await res.json();
      currentStatus = data.status || currentStatus;
      updateCounts(data);
      updateStatusBadge(currentStatus);

      if (currentStatus === 'live' && joinedChannel === false && localAudioTrack && localVideoTrack && HOST_READY) {
        await joinAndPublish();
      }
    } catch (err) {
      console.error('Seller live poll error:', err);
    }
  }

  function startPolling() {
    if (pollTimer) return;
    pollTimer = setInterval(pollLive, POLL_INTERVAL);
  }

  function stopPolling() {
    if (!pollTimer) return;
    clearInterval(pollTimer);
    pollTimer = null;
  }

  function startCommentPolling() {
    if (commentPollTimer) return;
    pollViewerComments();
    commentPollTimer = setInterval(pollViewerComments, COMMENT_POLL_INTERVAL);
  }

  function stopCommentPolling() {
    if (!commentPollTimer) return;
    clearInterval(commentPollTimer);
    commentPollTimer = null;
  }

  function startDurationTimer() {
    if (!durationEl || !STARTED_AT || currentStatus !== 'live') return;

    const started = new Date(STARTED_AT);
    if (Number.isNaN(started.getTime())) return;

    durationEl.classList.remove('hidden');

    const tick = () => {
      const diff = Math.max(0, Math.floor((Date.now() - started.getTime()) / 1000));
      const h = String(Math.floor(diff / 3600)).padStart(2, '0');
      const m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
      const s = String(diff % 60).padStart(2, '0');
      durationEl.textContent = `${h}:${m}:${s}`;
    };

    tick();
    durationTimer = window.setInterval(tick, 1000);
  }

  function bindPress(el, handler) {
    if (!el) return;
    el.addEventListener('click', handler);
    el.addEventListener('touchend', (e) => {
      e.preventDefault();
      handler(e);
    }, { passive: false });
  }

  bindPress(startBtn, startPreviewOrLive);
  bindPress(startBtn2, startPreviewOrLive);

  micBtn?.addEventListener('click', toggleMic);
  camBtn?.addEventListener('click', toggleCam);
  flipBtn?.addEventListener('click', flipCamera);

  copyLiveLinkBtn?.addEventListener('click', async () => {
    try {
      await navigator.clipboard.writeText(LIVE_URL);
      showStatus('Link penonton berhasil disalin.', 'success');
    } catch (err) {
      showStatus('Gagal menyalin link. Salin manual dari kotak tautan.', 'warning');
    }
  });

  syncFocusUi();
  syncCommentsPanelUi();
  updateButtons();
  startDurationTimer();
  startPolling();
  startCommentPolling();
  pollLive();
  handleOrientationFocus();

  if (currentStatus === 'live' && HOST_READY) {
    startPreviewOrLive();
  }

  document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
      stopPolling();
      stopCommentPolling();
      return;
    }

    pollLive();
    pollViewerComments();
    startPolling();
    startCommentPolling();
  });

  window.addEventListener('resize', handleOrientationFocus);
  window.addEventListener('orientationchange', handleOrientationFocus);

  document.addEventListener('fullscreenchange', () => {
    if (!document.fullscreenElement && focusActive && !autoLandscapeFocus) {
      document.body.classList.add('seller-live-focus');
    }
  });

  window.addEventListener('beforeunload', () => {
    stopPolling();
    stopCommentPolling();
    if (durationTimer) clearInterval(durationTimer);
    stopEverything();
    exitFocusMode(true);
  });
})();
</script>
@endpush