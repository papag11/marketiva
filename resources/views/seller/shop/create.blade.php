@extends('layouts.market')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                Buka Toko
            </div>

            <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                Mulai Berjualan di Marketiva
            </h1>

            <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                Isi data toko kamu di bawah. Setelah berhasil, akun kamu langsung aktif sebagai seller dan akan diarahkan ke dashboard seller.
            </p>
        </div>
    </section>

    {{-- Form --}}
    <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
        <form method="POST" action="{{ route('seller.shop.store') }}" class="space-y-6">
            @csrf

            {{-- Shop Name --}}
            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Nama Toko <span class="text-[#e63e6d]">*</span>
                </label>
                <input name="name" 
                       value="{{ old('name') }}" 
                       class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                       placeholder="Contoh: Toko Elektronik Jaya"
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
                          placeholder="Ceritakan tentang toko Anda, jenis produk yang dijual, dll">{{ old('description') }}</textarea>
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
                       value="{{ old('origin_city_id') }}" 
                       class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                       placeholder="contoh: 39">
                
                <div class="mt-2 text-xs text-slate-600">
                    Isi City ID asal toko untuk ongkir real (RajaOngkir). Kalau kosong, ongkir pakai demo shipping rate internal.
                </div>
                
                @error('origin_city_id')
                    <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('account.profile') }}" 
                   class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    <x-ic name="x" class="h-4 w-4" />
                    <span>Batal</span>
                </a>
                
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-6 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                    <x-ic name="store" class="h-5 w-5" />
                    <span>Buka Toko Sekarang</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection