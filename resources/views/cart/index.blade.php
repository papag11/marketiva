@extends('layouts.market')

@section('content')
@php
    $cartCount = $items->count();
@endphp

<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Keranjang Belanja
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Keranjang Saya
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                        Periksa kembali barang yang ingin kamu beli, atur jumlah produk, lalu lanjutkan ke checkout dengan tampilan yang lebih rapi.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:w-[360px]">
                    <div class="rounded-[24px] border border-rose-100 bg-[linear-gradient(180deg,#fff8fb_0%,#ffffff_100%)] p-4 shadow-sm">
                        <div class="text-xs font-bold uppercase tracking-wide text-[#e63e6d]">Jumlah Item</div>
                        <div class="mt-2 text-xl font-black text-[#16213e]">
                            {{ $cartCount }}
                        </div>
                    </div>

                    <div class="rounded-[24px] border border-slate-200 bg-[#16213e] p-4 text-white shadow-sm">
                        <div class="text-xs font-bold uppercase tracking-wide text-white/70">Subtotal</div>
                        <div class="mt-2 text-xl font-black">
                            Rp {{ number_format($subtotal,0,',','.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($items->isEmpty())
        <div class="rounded-[30px] border border-slate-200 bg-white p-6 shadow-sm md:p-8">
            <x-ui.empty title="Keranjang kamu kosong" message="Yuk cari produk menarik dulu.">
                <x-slot:action>
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#d83261]">
                        <x-ic name="shopping-bag" class="h-5 w-5" />
                        <span>Mulai Belanja</span>
                    </a>
                </x-slot:action>
            </x-ui.empty>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">

            {{-- Items --}}
            <section class="space-y-4 xl:col-span-8">
                @foreach($items as $it)
                    @php
                        $p = $it->product;
                        $orig = (int)($p->price ?? 0);
                        $flashPromo = $flashPriceMap[$p->id] ?? null;
                        $price = $flashPromo !== null
                            ? (int)$flashPromo
                            : (method_exists($p,'discountedPrice') ? (int)$p->discountedPrice() : (int)$p->price);
                        $line = $price * (int)$it->qty;
                    @endphp

                    <div class="rounded-[28px] border border-slate-200 bg-white p-4 shadow-sm md:p-5">
                        <div class="flex flex-col gap-4 md:flex-row">
                            <div class="shrink-0">
                                <img
                                    src="{{ $p->mainImageUrl() }}"
                                    alt="{{ $p->name }}"
                                    class="h-24 w-24 rounded-[22px] border border-slate-200 bg-slate-100 object-cover md:h-28 md:w-28"
                                >
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                                    <div class="min-w-0">
                                        <div class="line-clamp-2 text-lg font-black text-[#16213e]">
                                            {{ $p->name }}
                                        </div>

                                        @if($it->variant)
                                            <div class="mt-2 inline-flex items-center rounded-full border border-rose-100 bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-[#e63e6d]">
                                                Varian: {{ $it->variant->name }}
                                            </div>
                                        @endif

                                        <div class="mt-2 inline-flex items-center gap-2 text-sm text-slate-500">
                                            <x-ic name="store" class="h-4 w-4 text-slate-400" />
                                            <span class="truncate">{{ $p->shop->name ?? '-' }}</span>
                                        </div>
                                    </div>

                                    <form method="POST" action="{{ route('cart.remove', $it->id) }}"
                                          onsubmit="return confirm('Hapus item ini dari keranjang?')">
                                        @csrf
                                        <button
                                            class="inline-flex items-center gap-2 rounded-2xl bg-slate-100 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-200"
                                            title="Hapus"
                                            aria-label="Hapus">
                                            <x-ic name="trash-2" class="h-4 w-4" />
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>

                                <div class="mt-4 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <div class="text-lg font-black text-[#e63e6d]">
                                                Rp {{ number_format($price,0,',','.') }}
                                            </div>

                                            @if($flashPromo !== null)
                                                <span class="rounded-full bg-[#e63e6d] px-2 py-0.5 text-[11px] font-black text-white">
                                                    FLASH SALE
                                                </span>
                                            @endif
                                        </div>

                                        @if(method_exists($p,'hasDiscount') && $p->hasDiscount())
                                            <div class="mt-1 text-xs text-slate-500 line-through">
                                                Rp {{ number_format($orig,0,',','.') }}
                                            </div>
                                        @endif

                                        <div class="mt-2 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm">
                                            <span class="font-semibold text-slate-500">Subtotal:</span>
                                            <span class="ml-2 font-black text-[#16213e]">
                                                Rp {{ number_format($line,0,',','.') }}
                                            </span>
                                        </div>
                                    </div>

                                    <form method="POST" action="{{ route('cart.update', $it->id) }}" class="qtyForm flex items-center gap-2">
                                        @csrf

                                        <button type="button"
                                                class="qtyMinus flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200 bg-white font-black text-[#16213e] transition hover:bg-slate-50"
                                                aria-label="Kurangi">
                                            −
                                        </button>

                                        <input
                                            name="qty"
                                            type="number"
                                            min="1"
                                            value="{{ $it->qty }}"
                                            class="qtyInput w-16 rounded-2xl border border-slate-200 bg-slate-50 text-center text-sm font-black text-[#16213e] focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                                        >

                                        <button type="button"
                                                class="qtyPlus flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200 bg-white font-black text-[#16213e] transition hover:bg-slate-50"
                                                aria-label="Tambah">
                                            +
                                        </button>

                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-2 rounded-2xl bg-[#16213e] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#0f172f]">
                                            <x-ic name="refresh-cw" class="h-4 w-4" />
                                            <span>Update</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- Summary --}}
            <aside class="space-y-4 xl:col-span-4">
                <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm">
                    <h2 class="text-xl font-black text-[#16213e]">Ringkasan Belanja</h2>
                    <p class="mt-1 text-sm text-slate-500">Periksa total keranjang sebelum lanjut checkout.</p>

                    <div class="mt-5 space-y-3">
                        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <span class="text-sm font-semibold text-slate-500">Jumlah Item</span>
                            <span class="text-sm font-black text-[#16213e]">{{ $cartCount }}</span>
                        </div>

                        <div class="flex items-center justify-between rounded-2xl border border-rose-100 bg-[linear-gradient(180deg,#fff8fb_0%,#ffffff_100%)] px-4 py-3">
                            <span class="text-sm font-semibold text-slate-500">Subtotal</span>
                            <span class="text-base font-black text-[#e63e6d]">
                                Rp {{ number_format($subtotal,0,',','.') }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <span class="text-sm font-semibold text-slate-500">Ongkir</span>
                            <span class="text-sm font-bold text-slate-500">Dihitung saat checkout</span>
                        </div>
                    </div>

                    <div class="mt-6 space-y-3">
                        <a href="{{ route('checkout.show') }}"
                           class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                            <x-ic name="credit-card" class="h-5 w-5" />
                            <span>Checkout</span>
                        </a>

                        <a href="{{ route('home') }}"
                           class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                            <x-ic name="shopping-bag" class="h-5 w-5 text-[#16213e]" />
                            <span>Lanjut Belanja</span>
                        </a>
                    </div>

                    <div class="mt-3 text-xs text-slate-500">*S&K berlaku</div>
                </div>
            </aside>
        </div>

        {{-- Mobile sticky summary --}}
        <div class="fixed bottom-0 left-0 right-0 z-30 lg:hidden">
            <div class="mx-auto max-w-6xl px-4 pb-3">
                <div class="flex items-center gap-3 rounded-[24px] border border-slate-200 bg-white p-3 shadow-lg">
                    <div class="flex-1">
                        <div class="text-xs text-slate-500">Total</div>
                        <div class="font-black text-[#e63e6d]">
                            Rp {{ number_format($subtotal,0,',','.') }}
                        </div>
                    </div>

                    <a href="{{ route('checkout.show') }}"
                       class="inline-flex items-center gap-2 rounded-2xl bg-[#e63e6d] px-5 py-3 text-sm font-black text-white transition hover:bg-[#d83261]">
                        <x-ic name="credit-card" class="h-4 w-4" />
                        <span>Checkout</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="h-24 lg:hidden"></div>

        <script>
        (function(){
            function clamp(v){
                v = parseInt(v || '1', 10);
                if (isNaN(v) || v < 1) v = 1;
                return v;
            }

            document.querySelectorAll('.qtyForm').forEach(form => {
                const input = form.querySelector('.qtyInput');
                const minus = form.querySelector('.qtyMinus');
                const plus  = form.querySelector('.qtyPlus');

                minus.addEventListener('click', () => {
                    input.value = Math.max(1, clamp(input.value) - 1);
                    form.submit();
                });

                plus.addEventListener('click', () => {
                    input.value = clamp(input.value) + 1;
                    form.submit();
                });

                input.addEventListener('change', () => {
                    input.value = clamp(input.value);
                    form.submit();
                });
            });
        })();
        </script>
    @endif
</div>
@endsection