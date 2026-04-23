@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                    Affiliate
                </div>

                <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                    Program Affiliate
                </h1>

                <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                    Buat link affiliate untuk produk atau toko dan dapatkan komisi saat pesanan selesai.
                </p>
            </div>
        </div>
    </section>

    {{-- Create Affiliate Link --}}
    <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
        <div class="mb-5 flex items-center gap-2 text-lg font-black text-[#16213e]">
            <x-ic name="link" class="h-6 w-6 text-[#e63e6d]" />
            <span>Buat Link Baru</span>
        </div>

        <form method="POST" action="{{ route('affiliate.links.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Tipe <span class="text-[#e63e6d]">*</span>
                    </label>
                    <select name="type" 
                            class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]">
                        <option value="product">Produk</option>
                        <option value="shop">Toko</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        ID Target <span class="text-[#e63e6d]">*</span>
                    </label>
                    <input name="id" 
                           type="number" 
                           class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                           placeholder="ID Produk/Toko" 
                           required>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Komisi (bp)
                    </label>
                    <input name="commission_rate_bp" 
                           type="number" 
                           class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                           placeholder="Default 200">
                </div>

                <div class="flex items-end">
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-5 py-3 text-sm font-black text-white transition hover:bg-[#d83261]">
                        <x-ic name="plus-circle" class="h-5 w-5" />
                        <span>Buat Link</span>
                    </button>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <div class="flex items-start gap-3">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-rose-50 text-[#e63e6d]">
                        <x-ic name="info" class="h-4 w-4" />
                    </div>
                    <div class="text-xs text-slate-600">
                        <div class="font-bold text-slate-700">Catatan:</div>
                        <div class="mt-1">
                            Komisi default 2% (200 bp). Link affiliate digunakan via parameter 
                            <span class="font-mono rounded bg-white px-1.5 py-0.5 text-[#e63e6d]">?aff=KODE</span>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- My Links --}}
    <div class="rounded-[30px] border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
            <div class="text-lg font-black text-[#16213e]">Link Affiliate Saya</div>
            <div class="mt-1 text-sm text-slate-600">
                Kelola dan pantau performa link affiliate Anda.
            </div>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($links as $l)
                <div class="p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-sm font-black text-[#e63e6d]">
                                <x-ic name="hash" class="h-4 w-4" />
                                <span>{{ $l->code }}</span>
                            </div>

                            <div class="mt-3 space-y-2">
                                <div class="flex items-center gap-2 text-sm text-slate-600">
                                    <x-ic name="target" class="h-4 w-4 text-slate-400" />
                                    <span>
                                        Target: <span class="font-bold text-slate-700">
                                            {{ $l->product_id ? 'Produk #'.$l->product_id : 'Toko #'.$l->shop_id }}
                                        </span>
                                    </span>
                                </div>

                                <div class="flex items-center gap-2 text-sm text-slate-600">
                                    <x-ic name="percent" class="h-4 w-4 text-slate-400" />
                                    <span>
                                        Komisi: <span class="font-bold text-emerald-600">
                                            {{ number_format(($l->commission_rate_bp ?? 0)/100, 2) }}%
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                            <div class="text-xs font-bold text-slate-500">Gunakan kode:</div>
                            <div class="mt-1 font-mono text-sm font-bold text-[#e63e6d]">
                                ?aff={{ $l->code }}
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center md:p-12">
                    <x-ui.empty 
                        title="Belum ada link affiliate" 
                        message="Buat link affiliate pertama kamu untuk mulai mendapatkan komisi.">
                    </x-ui.empty>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Pagination --}}
    @if($links->hasPages())
        <div class="flex justify-center">
            {{ $links->links() }}
        </div>
    @endif
</div>
@endsection