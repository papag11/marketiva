@extends('layouts.market')

@section('content')
@php
    $wishlistCount = method_exists($products, 'total') ? $products->total() : $products->count();
@endphp

<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Wishlist Marketiva
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Wishlist Saya
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                        Simpan produk favoritmu di sini, lalu pindahkan ke keranjang kapan saja dengan tampilan yang lebih rapi.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:w-[360px]">
                    <div class="rounded-[24px] border border-rose-100 bg-[linear-gradient(180deg,#fff8fb_0%,#ffffff_100%)] p-4 shadow-sm">
                        <div class="text-xs font-bold uppercase tracking-wide text-[#e63e6d]">Jumlah Item</div>
                        <div class="mt-2 text-xl font-black text-[#16213e]">
                            {{ $wishlistCount }}
                        </div>
                    </div>

                    <div class="rounded-[24px] border border-slate-200 bg-[#16213e] p-4 text-white shadow-sm">
                        <div class="text-xs font-bold uppercase tracking-wide text-white/70">Status</div>
                        <div class="mt-2 text-xl font-black">
                            Favorit
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($products->isEmpty())
        <div class="rounded-[30px] border border-slate-200 bg-white p-6 shadow-sm md:p-8">
            <x-ui.empty title="Wishlist kamu masih kosong" message="Produk favorit yang kamu simpan akan muncul di sini.">
                <x-slot:action>
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#d83261]">
                        <x-ic name="shopping-bag" class="h-5 w-5" />
                        <span>Jelajahi Produk</span>
                    </a>
                </x-slot:action>
            </x-ui.empty>
        </div>
    @else
        <div class="flex justify-end">
            <form method="POST" action="{{ route('wishlist.move_all') }}">
                @csrf
                <button class="inline-flex items-center gap-2 rounded-2xl bg-[#16213e] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#0f172f]">
                    <x-ic name="shopping-cart" class="h-5 w-5" />
                    <span>Pindahkan Semua ke Keranjang</span>
                </button>
            </form>
        </div>

        <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-4">
            @foreach($products as $p)
                <div class="overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-rose-200 hover:shadow-md">
                    <a href="{{ route('product.show', $p->slug) }}" class="block">
                        <div class="aspect-square bg-slate-100 overflow-hidden">
                            <img src="{{ $p->mainImageUrl() }}" class="h-full w-full object-cover transition duration-300 hover:scale-[1.03]" alt="{{ $p->name }}">
                        </div>
                    </a>

                    <div class="p-4">
                        <div class="line-clamp-2 min-h-[3.2rem] text-sm font-black text-[#16213e]">
                            {{ $p->name }}
                        </div>

                        <div class="mt-2 text-lg font-black text-[#e63e6d]">
                            Rp {{ number_format($p->price,0,',','.') }}
                        </div>

                        <div class="mt-1 text-xs font-semibold text-slate-500">
                            {{ $p->shop->name }}
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-2 sm:grid-cols-2">
                            <form method="POST" action="{{ route('wishlist.toggle', $p) }}">
                                @csrf
                                <button class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-rose-50 px-3 py-2.5 text-sm font-bold text-[#e63e6d] transition hover:bg-rose-100">
                                    <x-ic name="heart" class="h-4 w-4 fill-current" />
                                    <span>Hapus</span>
                                </button>
                            </form>

                            <form method="POST" action="{{ route('wishlist.move_to_cart', $p) }}">
                                @csrf
                                <button class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-[#16213e] px-3 py-2.5 text-sm font-bold text-white transition hover:bg-[#0f172f]">
                                    <x-ic name="shopping-cart" class="h-4 w-4" />
                                    <span>Ke Cart</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div>
            {{ $products->links() }}
        </div>
    @endif

</div>
@endsection