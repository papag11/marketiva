@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Iklan Produk
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Boost Produk
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                        Tingkatkan visibilitas produk dengan iklan boost dan raih lebih banyak penjualan.
                    </p>
                </div>

                <div class="sm:w-auto">
                    <a href="{{ route('seller.boosts.create') }}" 
                       class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-5 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                        <x-ic name="zap" class="h-5 w-5" />
                        <span>Tambah Boost</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Boosts List --}}
    <div class="rounded-[30px] border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="divide-y divide-slate-100">
            @forelse($boosts as $b)
                <div class="p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start gap-3">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-[20px] border border-rose-100 bg-rose-50 text-[#e63e6d]">
                                    <x-ic name="trending-up" class="h-6 w-6" />
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="text-base font-black text-[#16213e]">
                                        {{ $b->product?->name ?? ('Produk #'.$b->product_id) }}
                                    </div>
                                    
                                    <div class="mt-2 flex flex-wrap items-center gap-3 text-sm text-slate-600">
                                        <span class="flex items-center gap-1">
                                            <x-ic name="dollar-sign" class="h-4 w-4 text-slate-400" />
                                            <span>Bid: <span class="font-bold">Rp {{ number_format($b->bid_cpc, 0, ',', '.') }}</span></span>
                                        </span>
                                        <span class="text-slate-300">•</span>
                                        <span class="flex items-center gap-1">
                                            <x-ic name="wallet" class="h-4 w-4 text-slate-400" />
                                            <span>Budget: <span class="font-bold">Rp {{ number_format($b->daily_budget, 0, ',', '.') }}</span></span>
                                        </span>
                                    </div>

                                    <div class="mt-2">
                                        @if($b->is_active)
                                            <span class="inline-flex items-center rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                                <x-ic name="check-circle" class="mr-1 h-3 w-3" />
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-bold text-slate-600">
                                                <x-ic name="pause-circle" class="mr-1 h-3 w-3" />
                                                Nonaktif
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="shrink-0">
                            <form method="POST" action="{{ route('seller.boosts.destroy', $b) }}" onsubmit="return confirm('Hapus boost ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                                    <x-ic name="trash-2" class="h-4 w-4" />
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center md:p-12">
                    <x-ui.empty 
                        title="Belum ada boost aktif" 
                        message="Buat boost pertama untuk meningkatkan visibilitas produk Anda.">
                        <x-slot:action>
                            <a href="{{ route('seller.boosts.create') }}" 
                               class="inline-flex items-center gap-2 rounded-2xl bg-[#e63e6d] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#d83261]">
                                <x-ic name="zap" class="h-5 w-5" />
                                <span>Tambah Boost</span>
                            </a>
                        </x-slot:action>
                    </x-ui.empty>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Pagination --}}
    @if($boosts->hasPages())
        <div class="flex justify-center">
            {{ $boosts->links() }}
        </div>
    @endif
</div>
@endsection