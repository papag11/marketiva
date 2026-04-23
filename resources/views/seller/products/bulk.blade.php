@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Bulk Tools
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Edit Massal Produk
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Ubah harga, stok, aktif/nonaktif, dan diskon sekaligus.
                    </p>
                </div>

                <div class="sm:w-auto">
                    <a href="{{ route('seller.products.index') }}" 
                       class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        <x-ic name="arrow-left" class="h-4 w-4" />
                        <span>Kembali</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Search & Table --}}
    <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
        <form method="GET" class="flex gap-3">
            <input name="q" 
                   value="{{ $q }}" 
                   placeholder="Cari nama produk..." 
                   class="flex-1 rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]">
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#16213e] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0f172f]">
                <x-ic name="search" class="h-4 w-4" />
                <span>Cari</span>
            </button>
        </form>

        @if($products->count() === 0)
            <div class="mt-8 text-center">
                <x-ui.empty 
                    title="Tidak ada produk" 
                    message="Coba ubah kata kunci pencarian atau tambah produk baru.">
                </x-ui.empty>
            </div>
        @else
            <form method="POST" action="{{ route('seller.products.bulk.update') }}" class="mt-6">
                @csrf
                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50">
                            <tr class="text-left">
                                <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500">Produk</th>
                                <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500">Harga</th>
                                <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500">Stok</th>
                                <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500">Diskon</th>
                                <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500">Aktif</th>
                                <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($products as $p)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-4">
                                        <div class="font-bold text-[#16213e]">{{ $p->name }}</div>
                                        <div class="mt-1 text-xs text-slate-500">SKU: {{ $p->id }} • Berat: {{ (int)($p->weight_grams ?? 0) }}g</div>
                                        <input type="hidden" name="items[{{ $loop->index }}][id]" value="{{ $p->id }}">
                                    </td>
                                    <td class="px-4 py-4">
                                        <input type="number" 
                                               min="0" 
                                               class="w-36 rounded-xl border-slate-200 px-3 py-2 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                                               name="items[{{ $loop->index }}][price]" 
                                               value="{{ (int)$p->price }}">
                                    </td>
                                    <td class="px-4 py-4">
                                        <input type="number" 
                                               min="0" 
                                               class="w-28 rounded-xl border-slate-200 px-3 py-2 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                                               name="items[{{ $loop->index }}][stock]" 
                                               value="{{ (int)$p->stock }}">
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2">
                                            <select class="rounded-xl border-slate-200 px-3 py-2 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                                                    name="items[{{ $loop->index }}][discount_type]">
                                                <option value="none" @selected(($p->discount_type ?? 'none')==='none')>None</option>
                                                <option value="percent" @selected(($p->discount_type ?? '')==='percent')>%</option>
                                                <option value="amount" @selected(($p->discount_type ?? '')==='amount')>Rp</option>
                                            </select>
                                            <input type="number" 
                                                   min="0" 
                                                   class="w-24 rounded-xl border-slate-200 px-3 py-2 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                                                   name="items[{{ $loop->index }}][discount_value]" 
                                                   value="{{ (int)($p->discount_value ?? 0) }}">
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <label class="inline-flex cursor-pointer items-center gap-2">
                                            <input type="hidden" name="items[{{ $loop->index }}][is_active]" value="0">
                                            <input type="checkbox" 
                                                   name="items[{{ $loop->index }}][is_active]" 
                                                   value="1" 
                                                   @checked((bool)$p->is_active)
                                                   class="h-4 w-4 rounded border-slate-300 text-[#e63e6d] focus:ring-[#f4bfd0]">
                                            <span class="text-xs font-bold text-slate-600">Aktif</span>
                                        </label>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-bold {{ ($p->approval_status ?? '')==='approved' ? 'border-emerald-100 bg-emerald-50 text-emerald-700' : 'border-amber-100 bg-amber-50 text-amber-700' }}">
                                            {{ $p->approval_status ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3 text-xs text-blue-900">
                        <span class="font-bold">Info:</span> Bulk edit otomatis set status produk ke <span class="font-bold">pending</span> (butuh approval ulang).
                    </div>
                    
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-6 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                        <x-ic name="save" class="h-5 w-5" />
                        <span>Simpan Perubahan</span>
                    </button>
                </div>

                @if($products->hasPages())
                    <div class="mt-5 flex justify-center">
                        {{ $products->links() }}
                    </div>
                @endif
            </form>
        @endif
    </div>
</div>
@endsection