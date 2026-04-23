@extends('layouts.market')

@section('content')
@php
  $avg = number_format($product->avgRating(), 1, ',', '.');
  $ratingCount = $product->ratingCount();
  $sold = (int)($product->sold_count ?? 0);
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

  {{-- LEFT COLUMN --}}
  <div class="lg:col-span-5 space-y-4">

    {{-- Image Gallery --}}
    <div class="rounded-[28px] border border-rose-100 bg-white shadow-[0_14px_30px_rgba(15,23,42,0.05)] overflow-hidden">
      <div class="relative aspect-square bg-slate-50 overflow-hidden">
        <img id="mainImg" src="{{ $product->mainImageUrl() }}" class="w-full h-full object-cover transition duration-300" alt="{{ $product->name }}">

        <div class="absolute top-3 left-3 flex flex-wrap gap-2">
          <span class="text-[11px] font-black px-2.5 py-1 rounded-full bg-[#e63e6d] text-white shadow-[0_4px_10px_rgba(230,62,109,0.3)]">Promo</span>
        </div>
        <div class="absolute bottom-3 left-3 text-[11px] font-semibold px-2.5 py-1 rounded-full bg-white/90 backdrop-blur border border-slate-200 text-[#16213e]">
          Stok {{ $product->stock }}
        </div>
      </div>

      @if($product->images->count() > 1)
        <div class="p-3 grid grid-cols-5 gap-2">
          @foreach($product->images->sortBy('sort_order') as $img)
            <button type="button" class="thumbBtn rounded-2xl border-2 border-transparent overflow-hidden aspect-square bg-slate-100 hover:border-[#e63e6d] transition" data-src="{{ asset('storage/'.$img->path) }}" aria-label="Pilih gambar">
              <img class="w-full h-full object-cover" src="{{ asset('storage/'.$img->path) }}" alt="">
            </button>
          @endforeach
        </div>
      @endif
    </div>

    {{-- Shop Info --}}
    @if($shop)
      <div class="rounded-[28px] border border-slate-100 bg-white shadow-[0_14px_30px_rgba(15,23,42,0.05)] p-4 sm:p-5">
        <div class="flex items-start justify-between gap-3">
          <div class="flex items-center gap-3 min-w-0">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center shrink-0 shadow-sm">
              <x-ic name="store" class="w-6 h-6 text-[#e63e6d]" />
            </div>
            <div class="min-w-0">
              <div class="font-black text-[#16213e] leading-tight truncate">{{ $shop->name }}</div>
              <div class="text-xs text-slate-500 mt-0.5 flex items-center gap-1">
                <span class="w-1.5 h-1.5 rounded-full {{ $sellerRepliedRecently ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                {{ $sellerRepliedRecently ? 'Aktif membalas chat' : 'Belum ada data balasan chat' }}
              </div>
            </div>
          </div>
          <a href="{{ route('shop.show', $shop->slug) }}" class="px-3 py-1.5 rounded-xl border border-slate-200 font-bold text-sm text-[#16213e] hover:bg-slate-50 shrink-0 transition">Kunjungi</a>
        </div>

        <div class="mt-4 grid grid-cols-3 gap-2">
          <div class="rounded-2xl bg-rose-50 border border-rose-100 p-3 text-center">
            <div class="text-[#e63e6d] text-xs font-semibold">Rating</div>
            <div class="font-black text-[#16213e] mt-0.5 inline-flex items-center gap-1">
              <x-ic name="star" class="w-4 h-4 text-[#e63e6d]" /> {{ $avg }}
            </div>
          </div>
          <div class="rounded-2xl bg-slate-50 border border-slate-100 p-3 text-center">
            <div class="text-slate-500 text-xs font-semibold">Produk</div>
            <div class="font-black text-[#16213e] mt-0.5">{{ number_format($productsCount, 0, ',', '.') }}</div>
          </div>
          <div class="rounded-2xl bg-slate-50 border border-slate-100 p-3 text-center">
            <div class="text-slate-500 text-xs font-semibold">Pengikut</div>
            <div class="font-black text-[#16213e] mt-0.5">{{ number_format($followersCount, 0, ',', '.') }}</div>
          </div>
        </div>

        <div class="mt-4 flex gap-2">
          @auth
            @if($canChat)
              <form method="POST" action="{{ route('messages.start', $shop) }}" class="flex-1">
                @csrf
                <button class="w-full px-3 py-2.5 rounded-2xl bg-[#16213e] text-white font-black hover:bg-[#0f172f] inline-flex items-center justify-center gap-2 shadow-[0_8px_20px_rgba(22,33,62,0.2)] transition">
                  <x-ic name="message-circle" class="w-5 h-5" /><span>Chat</span>
                </button>
              </form>
            @else
              <button class="flex-1 px-3 py-2.5 rounded-2xl bg-slate-100 text-slate-400 font-black cursor-not-allowed inline-flex items-center justify-center gap-2" title="Chat aktif setelah kamu membeli dari toko ini">
                <x-ic name="message-circle" class="w-5 h-5" /><span>Chat</span>
              </button>
            @endif
          @else
            <a href="{{ route('login') }}" class="flex-1 text-center px-3 py-2.5 rounded-2xl bg-[#16213e] text-white font-black inline-flex items-center justify-center gap-2 shadow-[0_8px_20px_rgba(22,33,62,0.2)]">
              <x-ic name="log-in" class="w-5 h-5" /><span>Login untuk Chat</span>
            </a>
          @endauth

          @auth
            @if(Route::has('shops.follow.toggle'))
              <form method="POST" action="{{ route('shops.follow.toggle', $shop) }}" class="flex-1">
                @csrf
                <button class="w-full px-3 py-2.5 rounded-2xl border border-rose-100 font-black hover:bg-rose-50 inline-flex items-center justify-center gap-2 transition">
                  <x-ic name="user-plus" class="w-5 h-5 text-[#e63e6d]" /><span>Follow</span>
                </button>
              </form>
            @endif
          @endauth
        </div>
      </div>
    @endif
  </div>

  {{-- RIGHT COLUMN --}}
  <div class="lg:col-span-7 space-y-4">

    {{-- Product Info --}}
    <div class="rounded-[28px] border border-slate-100 bg-white shadow-[0_14px_30px_rgba(15,23,42,0.05)] p-5 sm:p-6">
      <h1 class="text-2xl font-black leading-tight text-[#16213e]">{{ $product->name }}</h1>

      <div class="text-slate-500 text-sm mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1">
        @if($shop)
          <span>Toko:</span>
          <a class="font-semibold text-[#e63e6d] hover:underline" href="{{ route('shop.show', $shop->slug) }}">{{ $shop->name }}</a>
        @endif
        @if($product->category)
          <span class="text-slate-300">•</span>
          <span>{{ $product->category->name }}</span>
        @endif
      </div>

      <div class="mt-5 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        @php
          $orig = (int)($product->price ?? 0);
          $dp = $flashPromo !== null
            ? (int)$flashPromo
            : (method_exists($product,'discountedPrice') ? (int)$product->discountedPrice() : (int)$product->price);
        @endphp
        <div>
          <div class="text-3xl font-black text-[#e63e6d]">Rp {{ number_format($dp,0,',','.') }}</div>
          @if(($flashPromo !== null) || (method_exists($product,'hasDiscount') && $product->hasDiscount()))
            <div class="text-sm text-slate-400 line-through mt-0.5">Rp {{ number_format($orig,0,',','.') }}</div>
          @endif
          @if($flashPromo !== null)
            <div class="mt-2 flex flex-wrap gap-2">
              <span class="px-2.5 py-1 rounded-full text-xs font-black bg-[#e63e6d] text-white shadow-[0_4px_10px_rgba(230,62,109,0.25)]">⚡ FLASH SALE</span>
              @if($flashRemaining !== null)
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 border border-slate-200 text-slate-700">Sisa {{ $flashRemaining }}</span>
              @endif
              @if($flashEndsAt)
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 border border-amber-200 text-amber-700" data-flash-ends="{{ $flashEndsAt->toIso8601String() }}">Berakhir: {{ $flashEndsAt->format('d M Y H:i') }}</span>
              @endif
            </div>
          @endif
        </div>

        <div class="flex flex-wrap gap-2">
          <x-ui.badge class="bg-amber-50 border-amber-200 text-amber-700">
            <x-ic name="star" class="w-4 h-4 text-amber-500" /> {{ $avg }} <span class="opacity-70 font-semibold">({{ $ratingCount }})</span>
          </x-ui.badge>
          <x-ui.badge>
            <x-ic name="shopping-bag" class="w-4 h-4 text-[#e63e6d]" /> Terjual {{ number_format($sold, 0, ',', '.') }}
          </x-ui.badge>
          <x-ui.badge>
            <x-ic name="weight" class="w-4 h-4 text-slate-400" /> {{ $product->weight_grams ?? 500 }}g
          </x-ui.badge>

          <form method="POST" action="{{ route('report.store') }}" class="inline-flex">
            @csrf
            <input type="hidden" name="type" value="product">
            <input type="hidden" name="id" value="{{ $product->id }}">
            <input type="hidden" name="reason" value="Produk bermasalah">
            <button type="submit" class="inline-flex items-center gap-1 px-3 py-1 rounded-full border border-slate-200 text-xs font-semibold hover:bg-slate-50 text-slate-500 transition" title="Laporkan">
              <x-ic name="flag" class="w-4 h-4" /> Laporkan
            </button>
          </form>
        </div>
      </div>

      <div class="mt-2 text-sm text-slate-600">Stok tersedia: <span class="font-bold text-[#16213e]" id="stockLabel">{{ $product->stock }}</span></div>

      @if($product->variants->count())
        <div class="mt-4 p-4 rounded-2xl border border-rose-100 bg-rose-50/50">
          <div class="font-bold text-[#16213e] mb-3">Pilih Varian</div>
          <div id="variantSelector" class="flex flex-wrap gap-2">
            @foreach($product->variants->where('is_active', true) as $variant)
              @php
                $variantPrice = (int)($variant->price ?? $product->price);
                $variantStock = (int)$variant->stock;
              @endphp
              <button
                type="button"
                class="variant-btn px-4 py-2 rounded-xl border-2 border-slate-200 bg-white text-sm font-semibold hover:border-[#e63e6d] transition"
                data-id="{{ $variant->id }}"
                data-name="{{ $variant->name }}"
                data-price="{{ $variantPrice }}"
                data-stock="{{ $variantStock }}"
              >{{ $variant->name }}</button>
            @endforeach
          </div>
          <div id="variantInfo" class="mt-2 text-sm text-slate-500">Silakan pilih varian sebelum checkout.</div>
        </div>
      @endif

      <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
        @auth
          <form method="POST" action="{{ route('cart.add',$product->id) }}">
            @csrf
            <input type="hidden" name="qty" value="1">
            <input type="hidden" name="product_variant_id" class="variantInput">
            <button class="w-full px-4 py-3 rounded-2xl border-2 border-[#16213e] font-black text-[#16213e] hover:bg-[#16213e] hover:text-white inline-flex items-center justify-center gap-2 transition">
              <x-ic name="shopping-cart" class="w-5 h-5" /><span>Masukkan Keranjang</span>
            </button>
          </form>
          <form method="POST" action="{{ route('cart.add',$product->id) }}">
            @csrf
            <input type="hidden" name="qty" value="1">
            <input type="hidden" name="buy_now" value="1">
            <input type="hidden" name="product_variant_id" class="variantInput">
            <button class="w-full px-4 py-3 rounded-2xl bg-[#e63e6d] text-white font-black hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.30)] inline-flex items-center justify-center gap-2 transition">
              <x-ic name="zap" class="w-5 h-5" /><span>Beli Sekarang</span>
            </button>
          </form>
        @else
          <a href="{{ route('login') }}" class="col-span-full block text-center w-full px-4 py-3 rounded-2xl bg-[#16213e] text-white font-black inline-flex items-center justify-center gap-2 shadow-[0_8px_20px_rgba(22,33,62,0.2)]">
            <x-ic name="log-in" class="w-5 h-5" /><span>Login untuk Membeli</span>
          </a>
        @endauth
      </div>

      <div class="mt-6 pt-5 border-t border-slate-100">
        <div class="font-black text-[#16213e] mb-3 flex items-center gap-2">
          <x-ic name="file-text" class="w-4 h-4 text-[#e63e6d]" /> Deskripsi Produk
        </div>
        <div class="text-slate-700 whitespace-pre-line leading-relaxed text-sm">{{ $product->description }}</div>
      </div>
    </div>

    {{-- Lainnya dari seller --}}
    @if($shop && $otherFromSeller->count() > 0)
      <div class="rounded-[28px] border border-slate-100 bg-white shadow-[0_14px_30px_rgba(15,23,42,0.05)] p-5">
        <div class="flex items-center justify-between">
          <div class="font-black text-lg text-[#16213e]">Lainnya dari <span class="text-[#e63e6d]">{{ $shop->name }}</span></div>
          <a href="{{ route('shop.show', $shop->slug) }}" class="text-sm text-[#e63e6d] font-bold hover:underline flex items-center gap-1">
            Lihat semua <x-ic name="chevron-right" class="w-4 h-4" />
          </a>
        </div>
        <div class="mt-4 grid grid-cols-2 md:grid-cols-3 gap-3">
          @foreach($otherFromSeller as $p)
            <a href="{{ route('product.show', $p->slug) }}" class="group bg-white border border-slate-100 rounded-[20px] overflow-hidden hover:shadow-md transition hover:-translate-y-0.5">
              <div class="aspect-square bg-slate-100 overflow-hidden">
                <img src="{{ $p->mainImageUrl() }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" alt="{{ $p->name }}">
              </div>
              <div class="p-3">
                <div class="font-semibold line-clamp-2 min-h-[2.5rem] text-sm text-[#16213e]">{{ $p->name }}</div>
                @php $dp = method_exists($p,'discountedPrice') ? (int)$p->discountedPrice() : (int)$p->price; @endphp
                <div class="mt-1.5 font-black text-[#e63e6d]">Rp {{ number_format($dp,0,',','.') }}</div>
                @if(method_exists($p,'hasDiscount') && $p->hasDiscount())
                  <div class="text-xs text-slate-400 line-through">Rp {{ number_format((int)$p->price,0,',','.') }}</div>
                @endif
                <div class="text-xs text-slate-500 mt-1">Terjual {{ (int)($p->sold_count ?? 0) }} • ⭐ {{ number_format((float)($p->reviews_avg_rating ?? 0), 1, ',', '.') }}</div>
              </div>
            </a>
          @endforeach
        </div>
      </div>
    @endif

    {{-- Produk serupa --}}
    @if($similar->count() > 0)
      <div class="rounded-[28px] border border-slate-100 bg-white shadow-[0_14px_30px_rgba(15,23,42,0.05)] p-5">
        <div class="font-black text-lg text-[#16213e]">Produk Serupa</div>
        <div class="mt-4 grid grid-cols-2 md:grid-cols-3 gap-3">
          @foreach($similar as $p)
            <a href="{{ route('product.show', $p->slug) }}" class="group bg-white border border-slate-100 rounded-[20px] overflow-hidden hover:shadow-md transition hover:-translate-y-0.5">
              <div class="aspect-square bg-slate-100 overflow-hidden">
                <img src="{{ $p->mainImageUrl() }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" alt="{{ $p->name }}">
              </div>
              <div class="p-3">
                <div class="font-semibold line-clamp-2 min-h-[2.5rem] text-sm text-[#16213e]">{{ $p->name }}</div>
                @php $dp = method_exists($p,'discountedPrice') ? (int)$p->discountedPrice() : (int)$p->price; @endphp
                <div class="mt-1.5 font-black text-[#e63e6d]">Rp {{ number_format($dp,0,',','.') }}</div>
                @if(method_exists($p,'hasDiscount') && $p->hasDiscount())
                  <div class="text-xs text-slate-400 line-through">Rp {{ number_format((int)$p->price,0,',','.') }}</div>
                @endif
                <div class="text-xs text-slate-500 mt-1">Terjual {{ (int)($p->sold_count ?? 0) }} • ⭐ {{ number_format((float)($p->reviews_avg_rating ?? 0), 1, ',', '.') }}</div>
              </div>
            </a>
          @endforeach
        </div>
      </div>
    @endif
  </div>
</div>

{{-- Reviews --}}
<div class="mt-5 rounded-[28px] border border-slate-100 bg-white shadow-[0_14px_30px_rgba(15,23,42,0.05)] p-5 sm:p-6">
  <div class="flex items-center justify-between">
    <div class="font-black text-lg text-[#16213e] flex items-center gap-2">
      <x-ic name="star" class="w-5 h-5 text-amber-400" />
      Ulasan Pembeli
    </div>
    <div class="text-sm text-slate-500">Dari pesanan selesai</div>
  </div>

  <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="rounded-2xl bg-gradient-to-br from-amber-50 to-amber-100/50 border border-amber-100 p-5 text-center">
      <div class="text-4xl font-black text-[#16213e]">{{ number_format((float)($ratingAvg ?? 0), 1, ',', '.') }}</div>
      <div class="mt-1 flex items-center justify-center gap-0.5">
        @for($s=1;$s<=5;$s++)
          <svg class="w-4 h-4 {{ $s <= round($ratingAvg ?? 0) ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
        @endfor
      </div>
      <div class="mt-2 text-sm text-slate-600">{{ (int)($ratingTotal ?? 0) }} ulasan</div>
    </div>

    <div class="md:col-span-2 rounded-2xl border border-slate-100 bg-slate-50/50 p-5">
      <div class="text-sm font-bold text-[#16213e] mb-3">Rincian Rating</div>
      <div class="space-y-2.5">
        @for($i=5;$i>=1;$i--)
          @php($row = $ratingBreakdown[$i] ?? ['count'=>0,'percent'=>0])
          <div class="flex items-center gap-3">
            <div class="w-8 text-sm font-bold text-slate-600 text-right">{{ $i }}★</div>
            <div class="flex-1 h-2 rounded-full bg-slate-200 overflow-hidden">
              <div class="h-full bg-[#e63e6d] rounded-full transition-all duration-500" style="width: {{ (int)$row['percent'] }}%"></div>
            </div>
            <div class="w-10 text-right text-sm text-slate-500 font-semibold">{{ (int)$row['count'] }}</div>
          </div>
        @endfor
      </div>
    </div>
  </div>

  @if($reviews->count() === 0)
    <div class="mt-6 text-center py-8 text-slate-400">
      <x-ic name="message-square" class="w-10 h-10 mx-auto mb-2 opacity-30" />
      <div>Belum ada ulasan untuk produk ini.</div>
    </div>
  @else
    <div class="mt-5 space-y-4">
      @foreach($reviews as $rv)
        <div class="border border-slate-100 rounded-2xl p-4 hover:border-rose-100 transition">
          <div class="flex items-center justify-between">
            <div class="font-bold text-[#16213e] flex items-center gap-2">
              <span class="w-8 h-8 rounded-full bg-rose-50 border border-rose-100 flex items-center justify-center text-[#e63e6d] font-black text-sm">{{ strtoupper(mb_substr($rv->user->name, 0, 1)) }}</span>
              {{ $rv->user->name }}
            </div>
            <div class="flex items-center gap-1 text-sm font-bold text-amber-500">
              @for($s=1;$s<=5;$s++)
                <svg class="w-3.5 h-3.5 {{ $s <= $rv->rating ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
              @endfor
              <span class="ml-1 text-slate-500 font-normal">{{ $rv->rating }}/5</span>
            </div>
          </div>
          @if($rv->comment)
            <div class="mt-2 text-slate-700 whitespace-pre-line text-sm leading-relaxed">{{ $rv->comment }}</div>
          @endif
          <div class="mt-2 text-xs text-slate-400">{{ $rv->created_at->format('d M Y H:i') }}</div>
        </div>
      @endforeach
    </div>
    <div class="mt-4">{{ $reviews->links() }}</div>
  @endif
</div>

<script>
(function(){
  const buttons = document.querySelectorAll('.variant-btn');
  if(!buttons.length) return;

  const priceEl = document.querySelector('.text-3xl.font-black.text-\\[\\#e63e6d\\]');
  const stockLabel = document.getElementById('stockLabel');
  const info = document.getElementById('variantInfo');
  const variantInputs = document.querySelectorAll('.variantInput');
  const forms = document.querySelectorAll('form[action*="/cart/add/"]');
  let selected = null;

  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      buttons.forEach(b => b.classList.remove('bg-[#e63e6d]','text-white','border-[#e63e6d]'));
      btn.classList.add('bg-[#e63e6d]','text-white','border-[#e63e6d]');
      selected = btn.dataset.id;
      variantInputs.forEach(i => i.value = selected);
      if(info) info.textContent = `Varian ${btn.dataset.name} dipilih • stok ${btn.dataset.stock}`;
      if(stockLabel) stockLabel.textContent = btn.dataset.stock;
      if(priceEl) priceEl.textContent = `Rp ${Number(btn.dataset.price).toLocaleString('id-ID')}`;
    });
  });

  forms.forEach(form => {
    form.addEventListener('submit', (e) => {
      if (!selected) { e.preventDefault(); alert('Silakan pilih varian produk terlebih dahulu.'); }
    });
  });
})();
</script>

<script>
(function(){
  const main = document.getElementById('mainImg');
  if(!main) return;
  document.querySelectorAll('.thumbBtn').forEach(btn => {
    btn.addEventListener('click', () => {
      const src = btn.getAttribute('data-src');
      if(src) {
        main.style.opacity = '0.5';
        setTimeout(() => { main.src = src; main.style.opacity = '1'; }, 150);
      }
    });
  });
})();
</script>

<script>
(function(){
  const el = document.querySelector('[data-flash-ends]');
  if(!el) return;
  const ends = new Date(el.getAttribute('data-flash-ends')).getTime();
  function tick(){
    const now = Date.now();
    let diff = Math.max(0, ends - now);
    const h = Math.floor(diff / 3600000); diff%=3600000;
    const m = Math.floor(diff / 60000); diff%=60000;
    const s = Math.floor(diff / 1000);
    el.textContent = 'Berakhir dalam: ' + String(h).padStart(2,'0') + ':' + String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
    if(ends - now <= 0) clearInterval(timer);
  }
  tick();
  const timer = setInterval(tick, 1000);
})();
</script>
@endsection