@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                    Following
                </div>

                <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                    Toko yang Diikuti
                </h1>

                <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                    Pantau update dan produk terbaru dari toko favorit kamu.
                </p>
            </div>
        </div>
    </section>

    @if($shops->count() === 0)
        <div class="rounded-[30px] border border-slate-200 bg-white p-8 shadow-sm md:p-12">
            <x-ui.empty 
                title="Belum ada toko yang diikuti" 
                message="Yuk jelajahi produk dan follow toko yang kamu suka untuk mendapat update terbaru.">
                <x-slot:action>
                    <a href="{{ route('home') }}" 
                       class="inline-flex items-center gap-2 rounded-2xl bg-[#e63e6d] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#d83261]">
                        <x-ic name="shopping-bag" class="h-5 w-5" />
                        <span>Cari Produk</span>
                    </a>
                </x-slot:action>
            </x-ui.empty>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach($shops as $s)
                <a href="{{ route('shop.show', $s->slug) }}" 
                   class="group rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm transition hover:border-rose-100 hover:shadow-lg">
                    <div class="flex items-start gap-4">
                        {{-- Shop Avatar --}}
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-[22px] border border-rose-100 bg-rose-50 text-lg font-black text-[#e63e6d]">
                            {{ strtoupper(mb_substr($s->name, 0, 1)) }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="truncate text-base font-black text-[#16213e] group-hover:text-[#e63e6d]">
                                {{ $s->name }}
                            </div>
                            
                            @if($s->description)
                                <div class="mt-1 line-clamp-2 text-sm text-slate-600">
                                    {{ $s->description }}
                                </div>
                            @else
                                <div class="mt-1 text-sm text-slate-400">
                                    Tidak ada deskripsi
                                </div>
                            @endif

                            <div class="mt-3 inline-flex items-center gap-2 text-sm font-bold text-[#e63e6d]">
                                <span>Lihat Toko</span>
                                <x-ic name="arrow-right" class="h-4 w-4" />
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($shops->hasPages())
            <div class="flex justify-center">
                {{ $shops->links() }}
            </div>
        @endif
    @endif
</div>
@endsection