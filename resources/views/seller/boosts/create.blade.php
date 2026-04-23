@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                Tambah Boost
            </div>

            <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                Buat Iklan Boost Baru
            </h1>

            <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                Atur budget dan target untuk meningkatkan visibilitas produk Anda.
            </p>
        </div>
    </section>

    {{-- Form --}}
    <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
        <form method="POST" action="{{ route('seller.boosts.store') }}" class="space-y-6">
            @csrf

            {{-- Product Selection --}}
            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Pilih Produk <span class="text-[#e63e6d]">*</span>
                </label>
                <select name="product_id" 
                        class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                        required>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                    @endforeach
                </select>
                @error('product_id')
                    <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                @enderror
            </div>

            {{-- Bid & Budget --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div class="mb-4 flex items-center gap-2 text-sm font-black text-slate-700">
                    <x-ic name="dollar-sign" class="h-5 w-5 text-[#e63e6d]" />
                    <span>Budget & Bid</span>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Bid CPC (Rp) <span class="text-[#e63e6d]">*</span>
                        </label>
                        <input type="number" 
                               min="0" 
                               name="bid_cpc" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                               value="100"
                               placeholder="100"
                               required>
                        <div class="mt-1 text-xs text-slate-500">Cost per click (biaya per klik)</div>
                        @error('bid_cpc')
                            <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Budget Harian (Rp) <span class="text-[#e63e6d]">*</span>
                        </label>
                        <input type="number" 
                               min="0" 
                               name="daily_budget" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                               value="10000"
                               placeholder="10000"
                               required>
                        <div class="mt-1 text-xs text-slate-500">Maksimal pengeluaran per hari</div>
                        @error('daily_budget')
                            <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Schedule --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div class="mb-4 flex items-center gap-2 text-sm font-black text-slate-700">
                    <x-ic name="calendar" class="h-5 w-5 text-[#e63e6d]" />
                    <span>Jadwal Iklan</span>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Tanggal Mulai
                        </label>
                        <input type="date" 
                               name="start_date" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]">
                        @error('start_date')
                            <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Tanggal Selesai
                        </label>
                        <input type="date" 
                               name="end_date" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]">
                        @error('end_date')
                            <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Active Status --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <label class="inline-flex cursor-pointer items-center gap-3">
                    <input type="checkbox" 
                           name="is_active" 
                           value="1" 
                           checked
                           class="h-5 w-5 rounded border-slate-300 text-[#e63e6d] focus:ring-[#f4bfd0]">
                    <div>
                        <span class="text-sm font-bold text-slate-700">Aktifkan Boost Sekarang</span>
                        <div class="text-xs text-slate-500">Boost akan langsung tayang setelah disimpan</div>
                    </div>
                </label>
            </div>

            {{-- Submit --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('seller.boosts.index') }}" 
                   class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    <x-ic name="x" class="h-4 w-4" />
                    <span>Batal</span>
                </a>
                
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-6 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                    <x-ic name="zap" class="h-5 w-5" />
                    <span>Buat Boost</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection