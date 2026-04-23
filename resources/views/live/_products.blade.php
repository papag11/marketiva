<div class="sticky top-20 overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-sm">
  <div class="border-b border-slate-200 bg-slate-50 px-4 py-3">
    <div class="flex items-center gap-2 text-sm font-black text-[#16213e]">
      <x-ic name="shopping-bag" class="h-5 w-5 text-[#e63e6d]" />
      <span>Produk di Live Ini</span>
    </div>
  </div>
  
  <div class="max-h-[70vh] divide-y divide-slate-100 overflow-y-auto">
    @forelse($products as $p)
      <a href="{{ route('product.show', $p->slug) }}"
         class="group flex items-center gap-3 p-4 transition hover:bg-rose-50">
        @php($img = $p->images->first())
        <img src="{{ $img ? asset('storage/'.$img->image_path) : asset('images/placeholder.png') }}"
             class="h-16 w-16 shrink-0 rounded-2xl border border-slate-200 object-cover"
             alt="{{ $p->name }}">
        <div class="min-w-0 flex-1">
          <div class="line-clamp-2 text-sm font-bold text-[#16213e] transition group-hover:text-[#e63e6d]">{{ $p->name }}</div>
          <div class="mt-1 text-base font-black text-[#e63e6d]">Rp {{ number_format($p->price,0,',','.') }}</div>
          @if($p->stock > 0)
            <span class="mt-2 inline-block rounded-full bg-[#e63e6d] px-3 py-1 text-xs font-bold text-white">Beli Sekarang</span>
          @else
            <span class="mt-2 inline-block rounded-full bg-slate-200 px-3 py-1 text-xs font-bold text-slate-500">Habis</span>
          @endif
        </div>
      </a>
    @empty
      <div class="p-8 text-center">
        <div class="mb-3 text-4xl">📦</div>
        <div class="text-sm text-slate-500">Belum ada produk ditampilkan</div>
      </div>
    @endforelse
  </div>
</div>