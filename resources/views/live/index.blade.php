@extends('layouts.market')

@section('content')
<div class="space-y-6">

  {{-- Hero --}}
  <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

    <div class="relative px-5 py-6 md:px-7 md:py-7">
      <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
        <span class="flex h-2 w-2">
          <span class="absolute inline-flex h-2 w-2 animate-ping rounded-full bg-[#e63e6d] opacity-75"></span>
          <span class="relative inline-flex h-2 w-2 rounded-full bg-[#e63e6d]"></span>
        </span>
        Live Shopping
      </div>

      <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
        🔴 Live Streaming
      </h1>

      <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
        Tonton live shopping, beli produk langsung dari seller.
      </p>
    </div>
  </section>

  {{-- Streams Grid --}}
  @if($streams->isEmpty())
    <div class="rounded-[30px] border border-slate-200 bg-white p-12 text-center shadow-sm md:p-16">
      <div class="mx-auto max-w-md">
        <div class="mb-4 text-6xl">📺</div>
        <div class="text-lg font-black text-[#16213e]">Belum ada live stream aktif saat ini</div>
        <div class="mt-2 text-sm text-slate-600">Pantau terus untuk live shopping terbaru!</div>
      </div>
    </div>
  @else
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
      @foreach($streams as $live)
        <a href="{{ route('live.show', $live) }}"
           class="group relative overflow-hidden rounded-[24px] border border-slate-200 bg-white transition hover:shadow-lg">

          {{-- Thumbnail --}}
          <div class="relative aspect-video overflow-hidden bg-slate-900">
            @if($live->thumbnail_path)
              <img src="{{ asset('storage/'.$live->thumbnail_path) }}"
                   class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                   alt="{{ $live->title }}">
            @else
              <div class="flex h-full w-full items-center justify-center text-slate-600">
                <svg class="h-12 w-12 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M3 8a2 2 0 012-2h10a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8z"/>
                </svg>
              </div>
            @endif

            {{-- LIVE badge --}}
            @if($live->status === 'live')
              <div class="absolute left-2 top-2 flex animate-pulse items-center gap-1.5 rounded-full bg-[#e63e6d] px-3 py-1.5 text-xs font-black text-white shadow-lg">
                <span class="inline-block h-2 w-2 rounded-full bg-white"></span> LIVE
              </div>
            @else
              <div class="absolute left-2 top-2 rounded-full bg-slate-700 px-3 py-1.5 text-xs font-black text-white">
                TERJADWAL
              </div>
            @endif

            {{-- Like badge --}}
            @if($live->like_count > 0)
              <div class="absolute bottom-2 right-2 flex items-center gap-1 rounded-full bg-black/60 px-2.5 py-1 text-xs text-white backdrop-blur">
                ❤️ {{ number_format($live->like_count,0,',','.') }}
              </div>
            @endif
          </div>

          {{-- Info --}}
          <div class="p-4">
            <div class="line-clamp-2 text-sm font-bold text-[#16213e]">{{ $live->title }}</div>
            <div class="mt-2 flex items-center gap-1.5 text-xs text-slate-500">
              @if($live->shop->logo_path)
                <img src="{{ asset('storage/'.$live->shop->logo_path) }}" 
                     class="h-5 w-5 rounded-full border border-slate-200 object-cover">
              @else
                <div class="flex h-5 w-5 items-center justify-center rounded-full border border-slate-200 bg-slate-100">
                  <x-ic name="store" class="h-3 w-3 text-slate-400" />
                </div>
              @endif
              <span class="font-bold">{{ $live->shop->name }}</span>
            </div>
            @if($live->viewer_count)
              <div class="mt-2 flex items-center gap-1 text-xs text-slate-400">
                <x-ic name="eye" class="h-4 w-4" />
                <span>{{ number_format($live->viewer_count,0,',','.') }} penonton</span>
              </div>
            @endif
          </div>
        </a>
      @endforeach
    </div>

    @if($streams->hasPages())
      <div class="mt-6 flex justify-center">
        {{ $streams->links() }}
      </div>
    @endif
  @endif
</div>
@endsection