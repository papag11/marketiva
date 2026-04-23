@extends('layouts.market')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Pengaturan Toko
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Edit Toko
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Slug toko: <span class="font-mono font-bold text-[#e63e6d]">{{ $shop->slug }}</span>
                    </p>
                </div>

                <div class="sm:w-auto">
                    <a href="{{ route('shop.show', $shop->slug) }}" 
                       class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
                       target="_blank">
                        <x-ic name="external-link" class="h-4 w-4" />
                        <span>Lihat Toko</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Form --}}
    <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
        <form method="POST" action="{{ route('seller.shop.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Shop Name --}}
            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Nama Toko <span class="text-[#e63e6d]">*</span>
                </label>
                <input name="name" 
                       value="{{ old('name', $shop->name) }}" 
                       class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                       required>
                @error('name')
                    <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Deskripsi Toko <span class="text-slate-400">(opsional)</span>
                </label>
                <textarea name="description" 
                          rows="4" 
                          class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                          placeholder="Ceritakan tentang toko Anda">{{ old('description', $shop->description) }}</textarea>
                @error('description')
                    <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                @enderror
            </div>

            {{-- Origin City ID --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div class="mb-3 flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-[#e63e6d]">
                        <x-ic name="truck" class="h-5 w-5" />
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-700">Origin City ID (RajaOngkir)</div>
                        <div class="mt-1 text-xs text-slate-500">
                            Opsional - untuk integrasi ongkir RajaOngkir
                        </div>
                    </div>
                </div>

                <input name="origin_city_id" 
                       value="{{ old('origin_city_id', $shop->origin_city_id) }}" 
                       class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                       placeholder="contoh: 39">
                
                <div class="mt-2 text-xs text-slate-600">
                    Isi City ID asal toko untuk ongkir real (RajaOngkir). Kalau kosong, ongkir tetap pakai demo shipping rate internal.
                </div>
                
                @error('origin_city_id')
                    <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                @enderror
            </div>

            {{-- Active Status --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <label class="inline-flex cursor-pointer items-center gap-3">
                    <input type="checkbox" 
                           name="is_active" 
                           value="1" 
                           {{ old('is_active', $shop->is_active) ? 'checked' : '' }}
                           class="h-5 w-5 rounded border-slate-300 text-[#e63e6d] focus:ring-[#f4bfd0]">
                    <div>
                        <span class="text-sm font-bold text-slate-700">Toko Aktif</span>
                        <div class="text-xs text-slate-500">Jika dinonaktifkan, toko tidak akan muncul di pencarian</div>
                    </div>
                </label>
            </div>

            {{-- Submit --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('seller.dashboard') }}" 
                   class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    <x-ic name="arrow-left" class="h-4 w-4" />
                    <span>Kembali</span>
                </a>
                
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-6 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                    <x-ic name="save" class="h-5 w-5" />
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection