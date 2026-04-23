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
                        Tambah Produk
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Produk Baru
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Lengkapi semua informasi produk dengan detail yang jelas untuk menarik pembeli.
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

    {{-- Form --}}
    <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-5">
                <div class="mb-2 flex items-center gap-2 text-sm font-black text-[#e63e6d]">
                    <x-ic name="alert-circle" class="h-5 w-5" />
                    <span>Ada beberapa error yang perlu diperbaiki:</span>
                </div>
                <ul class="ml-7 space-y-1 text-sm text-rose-700">
                    @foreach ($errors->all() as $err)
                        <li class="list-disc">{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Basic Info --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div class="mb-4 flex items-center gap-2 text-sm font-black text-slate-700">
                    <x-ic name="package" class="h-5 w-5 text-[#e63e6d]" />
                    <span>Informasi Dasar</span>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Nama Produk <span class="text-[#e63e6d]">*</span>
                        </label>
                        <input name="name" 
                               value="{{ old('name') }}" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                               placeholder="Masukkan nama produk yang menarik"
                               required>
                        @error('name')
                            <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Kategori
                        </label>
                        <select name="category_id" 
                                class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]">
                            <option value="">Pilih kategori</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Pricing & Stock --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div class="mb-4 flex items-center gap-2 text-sm font-black text-slate-700">
                    <x-ic name="tag" class="h-5 w-5 text-[#e63e6d]" />
                    <span>Harga & Stok</span>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Harga (Rp) <span class="text-[#e63e6d]">*</span>
                        </label>
                        <input type="number" 
                               min="0" 
                               name="price" 
                               value="{{ old('price') }}" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                               placeholder="50000"
                               required>
                        @error('price')
                            <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Stok <span class="text-[#e63e6d]">*</span>
                        </label>
                        <input type="number" 
                               min="0" 
                               name="stock" 
                               value="{{ old('stock') }}" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                               placeholder="100"
                               required>
                        @error('stock')
                            <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Diskon (%)
                        </label>
                        <input type="number" 
                               min="0" 
                               max="100" 
                               step="0.01" 
                               name="discount_percentage" 
                               value="{{ old('discount_percentage') }}" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                               placeholder="0">
                        @error('discount_percentage')
                            <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Berat (gram) <span class="text-[#e63e6d]">*</span>
                        </label>
                        <input type="number" 
                               min="1" 
                               name="weight_grams" 
                               value="{{ old('weight_grams') }}" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                               placeholder="500"
                               required>
                        @error('weight_grams')
                            <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Description --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div class="mb-4 flex items-center gap-2 text-sm font-black text-slate-700">
                    <x-ic name="file-text" class="h-5 w-5 text-[#e63e6d]" />
                    <span>Deskripsi Produk</span>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Deskripsi <span class="text-[#e63e6d]">*</span>
                    </label>
                    <textarea name="description" 
                              rows="6" 
                              class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                              placeholder="Jelaskan detail produk, keunggulan, material, ukuran, dll"
                              required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Images --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div class="mb-4 flex items-center gap-2 text-sm font-black text-slate-700">
                    <x-ic name="image" class="h-5 w-5 text-[#e63e6d]" />
                    <span>Foto Produk</span>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Upload Gambar <span class="text-[#e63e6d]">*</span>
                    </label>
                    <input type="file" 
                           name="images[]" 
                           multiple 
                           accept="image/*" 
                           class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm file:mr-4 file:rounded-xl file:border-0 file:bg-[#e63e6d] file:px-4 file:py-2 file:text-sm file:font-bold file:text-white hover:file:bg-[#d83261]" 
                           required>
                    <div class="mt-2 text-xs text-slate-500">
                        Maksimal 5 gambar. Format: JPG, PNG, WebP. Ukuran max 2MB per file.
                    </div>
                    @error('images')
                        <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                    @enderror
                    @error('images.*')
                        <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('seller.products.index') }}" 
                   class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    <x-ic name="x" class="h-4 w-4" />
                    <span>Batal</span>
                </a>
                
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-6 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                    <x-ic name="plus-circle" class="h-5 w-5" />
                    <span>Tambah Produk</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection