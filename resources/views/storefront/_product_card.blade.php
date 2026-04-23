@props(['p'])

<div class="group overflow-hidden rounded-[24px] border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-lg" data-product-card>
  <a href="{{ route('product.show',$p->slug) }}" class="block">
    <div class="relative aspect-square overflow-hidden bg-slate-100">
      {{-- skeleton --}}
      <div class="absolute inset-0 animate-pulse bg-slate-200" data-skel></div>
      <img
        src="{{ $p->mainImageUrl() }}"
        class="h-full w-full object-cover opacity-0 transition duration-300 group-hover:scale-105"
        alt="{{ $p->name }}"
        loading="lazy"
        data-skel-img
      >
@php
  $flashPriceMap = $flashPriceMap ?? [];
  $flashPromo = $flashPriceMap[$p->id] ?? null;

  $basePrice = method_exists($p,'discountedPrice') ? (int)$p->discountedPrice() : (int)$p->price;
  $shownPrice = $flashPromo ?? $basePrice;

  $showStrikethrough = $flashPromo !== null || (method_exists($p,'hasDiscount') && $p->hasDiscount());
@endphp

      <div class="absolute bottom-2 left-2 flex items-center gap-2">
        <div class="rounded-full border border-slate-200 bg-white/90 px-2.5 py-1 text-[11px] font-bold text-slate-700 backdrop-blur">
          Stok {{ $p->stock }}
        </div>
        @if((int)($p->sold_count ?? 0) > 0)
          <div class="rounded-full bg-[#e63e6d] px-2.5 py-1 text-[11px] font-black text-white shadow">
            Terjual {{ (int)$p->sold_count }}
          </div>
        @endif
      </div>

      @if($flashPromo !== null)
        <div class="absolute right-2 top-2 rounded-full bg-[#e63e6d] px-2.5 py-1 text-[11px] font-black text-white shadow">
          FLASH SALE
        </div>
      @endif
    </div>

    <div class="p-3">
      <div class="line-clamp-2 min-h-[3rem] text-sm font-bold text-[#16213e]">{{ $p->name }}</div>

      <div class="mt-2 flex items-end justify-between gap-2">
        <div class="flex flex-col gap-0.5">
          <div class="text-base font-black text-[#e63e6d]">Rp {{ number_format($shownPrice,0,',','.') }}</div>
          @if($showStrikethrough)
            <div class="text-xs text-slate-400 line-through">
              Rp {{ number_format($flashPromo !== null ? $basePrice : (int)$p->price,0,',','.') }}
            </div>
          @endif
        </div>
        
        <div class="flex items-center gap-1 text-xs text-slate-600">
          <x-ic name="star" class="h-4 w-4 text-[#e63e6d]" />
          @php($avg = (float)($p->reviews_avg_rating ?? 0))
          <span class="font-bold">{{ $avg > 0 ? number_format($avg, 1) : '0.0' }}</span>
          <span class="text-slate-400">({{ (int)($p->reviews_count ?? 0) }})</span>
        </div>
      </div>

      <div class="mt-2 flex items-center justify-between gap-2 text-xs text-slate-500">
        <div class="min-w-0 flex-1 truncate">
          @if($p->shop)
            <span class="inline-flex items-center gap-1">
              <x-ic name="store" class="h-4 w-4 text-slate-400" />
              <span class="truncate">{{ $p->shop->name }}</span>
            </span>
          @else
            <span>-</span>
          @endif
        </div>
        <span class="shrink-0 font-bold text-[#e63e6d] group-hover:underline">Lihat</span>
      </div>
    </div>
  </a>

  {{-- Quick actions --}}
  <div class="px-3 pb-3">
    <div class="flex items-center gap-2">
      @auth
        <form action="{{ route('cart.add', $p->id) }}" method="POST" class="flex-1 js-quick-add">
          @csrf
          <input type="hidden" name="qty" value="1">
          <button
            type="submit"
            class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-[#16213e] px-3 py-2.5 text-sm font-bold text-white transition hover:bg-[#0f172f]"
          >
            <x-ic name="shopping-cart" class="h-4 w-4" />
            <span>Tambah</span>
          </button>
        </form>

        <form action="{{ route('cart.add', $p->id) }}" method="POST" class="js-buy-now">
          @csrf
          <input type="hidden" name="qty" value="1">
          <input type="hidden" name="buy_now" value="1">
          <button
            type="submit"
            class="flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white font-black transition hover:bg-slate-50"
            title="Beli Sekarang"
          >
            <x-ic name="zap" class="h-5 w-5 text-[#e63e6d]" />
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-[#16213e] px-3 py-2.5 text-sm font-bold text-white transition hover:bg-[#0f172f]">
          <x-ic name="shopping-cart" class="h-4 w-4" />
          <span>Login untuk beli</span>
        </a>
      @endauth
    </div>
  </div>
</div>