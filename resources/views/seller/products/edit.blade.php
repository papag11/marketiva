@extends('layouts.market')

@section('content')
@php
    $existingOptions = $product->variantOptions()->orderBy('sort_order')->pluck('name')->values();
@endphp

<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Edit Produk
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Perbarui Produk
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Update informasi produk, stok, harga, dan varian sesuai kebutuhan.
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
        <form method="POST" action="{{ route('seller.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf 
            @method('PUT')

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
                               value="{{ $product->name }}" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                               required>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Kategori
                        </label>
                        <select name="category_id" 
                                class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]">
                            <option value="">Pilih kategori</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" @selected($product->category_id === $c->id)>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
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
                               value="{{ $product->price }}" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                               required>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Stok <span class="text-[#e63e6d]">*</span>
                        </label>
                        <input type="number" 
                               min="0" 
                               name="stock" 
                               value="{{ $product->stock }}" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                               required>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Tipe Diskon
                        </label>
                        <select name="discount_type" 
                                class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]">
                            <option value="none" @selected(($product->discount_type ?? 'none') === 'none')>Tidak ada</option>
                            <option value="percent" @selected(($product->discount_type ?? '') === 'percent')>Persen (%)</option>
                            <option value="amount" @selected(($product->discount_type ?? '') === 'amount')>Potongan (Rp)</option>
                        </select>
                        <div class="mt-1 text-xs text-slate-500">Diskon per produk. Contoh: 10% atau potongan Rp.</div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Nilai Diskon
                        </label>
                        <input type="number" 
                               min="0" 
                               name="discount_value" 
                               value="{{ (int)($product->discount_value ?? 0) }}" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Berat (gram) <span class="text-[#e63e6d]">*</span>
                    </label>
                    <input type="number" 
                           min="1" 
                           name="weight_grams" 
                           value="{{ old('weight_grams', $product->weight_grams) }}" 
                           class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                           required>
                    @error('weight_grams')
                        <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                    @enderror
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
                              class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]">{{ $product->description }}</textarea>
                </div>
            </div>

            {{-- Variants --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div class="mb-4 flex items-center justify-between">
                    <div class="flex items-center gap-2 text-sm font-black text-slate-700">
                        <x-ic name="layers" class="h-5 w-5 text-[#e63e6d]" />
                        <span>Kelola Varian</span>
                    </div>
                    <button type="button" 
                            id="addVariantBtnEdit" 
                            class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        <x-ic name="plus" class="h-4 w-4" />
                        <span>Tambah Varian</span>
                    </button>
                </div>

                <div class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-2">
                    <input id="variantOptionValues2Edit" 
                           class="rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                           placeholder="Nilai opsi 2 (S, M, L)">
                </div>

                <button type="button" 
                        id="generateVariantsBtnEdit" 
                        class="mb-4 inline-flex items-center gap-2 rounded-2xl bg-[#16213e] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0f172f]">
                    <x-ic name="zap" class="h-4 w-4" />
                    <span>Generate Kombinasi Otomatis</span>
                </button>

                <div id="variantRowsEdit" class="space-y-3">
                    @foreach($product->variants()->orderBy('id')->get() as $idx => $variant)
                        <div class="grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 variant-edit-row md:grid-cols-4">
                            <input type="hidden" name="variants[{{ $idx }}][id]" value="{{ $variant->id }}">
                            
                            <input name="variants[{{ $idx }}][name]" 
                                   value="{{ $variant->name }}" 
                                   class="rounded-2xl border-slate-200 px-4 py-2.5 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                                   placeholder="Nama varian (Merah / XL)">
                            
                            <input name="variants[{{ $idx }}][sku]" 
                                   value="{{ $variant->sku }}" 
                                   class="rounded-2xl border-slate-200 px-4 py-2.5 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                                   placeholder="SKU (opsional)">
                            
                            <input type="number" 
                                   min="0" 
                                   name="variants[{{ $idx }}][price]" 
                                   value="{{ $variant->price }}" 
                                   class="rounded-2xl border-slate-200 px-4 py-2.5 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                                   placeholder="Harga varian (opsional)">
                            
                            <div class="flex gap-2">
                                <input type="number" 
                                       min="0" 
                                       name="variants[{{ $idx }}][stock]" 
                                       value="{{ $variant->stock }}" 
                                       class="w-full rounded-2xl border-slate-200 px-4 py-2.5 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                                       placeholder="Stok">
                                <button type="button" 
                                        class="remove-variant flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50">
                                    <x-ic name="x" class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-3 text-xs text-slate-500">
                    Tips: Anda bisa ubah ukuran/harga varian langsung di halaman edit produk ini.
                </div>
            </div>

            {{-- Images --}}
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div class="mb-4 flex items-center gap-2 text-sm font-black text-slate-700">
                    <x-ic name="image" class="h-5 w-5 text-[#e63e6d]" />
                    <span>Foto Produk</span>
                </div>

                {{-- Current Images --}}
                @if($product->images->count() > 0)
                    <div class="mb-4">
                        <div class="mb-2 text-sm font-bold text-slate-700">Gambar Saat Ini</div>
                        <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                            @foreach($product->images as $img)
                                <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                                    <img src="{{ $img->url }}" 
                                         alt="Product image" 
                                         class="aspect-square w-full object-cover">
                                    <button type="button" 
                                            onclick="if(confirm('Hapus gambar ini?')) this.closest('div').querySelector('form').submit()"
                                            class="absolute right-2 top-2 flex h-8 w-8 items-center justify-center rounded-xl bg-rose-600 text-white shadow-lg transition hover:bg-rose-700">
                                        <x-ic name="trash-2" class="h-4 w-4" />
                                    </button>
                                    <form method="POST" 
                                          action="{{ route('seller.products.images.destroy', [$product, $img]) }}" 
                                          class="hidden">
                                        @csrf 
                                        @method('DELETE')
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Upload New Images --}}
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Upload Gambar Baru
                    </label>
                    <input type="file" 
                           name="images[]" 
                           multiple 
                           accept="image/*" 
                           class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm file:mr-4 file:rounded-xl file:border-0 file:bg-[#e63e6d] file:px-4 file:py-2 file:text-sm file:font-bold file:text-white hover:file:bg-[#d83261]">
                    <div class="mt-2 text-xs text-slate-500">
                        Maksimal 5 gambar. Format: JPG, PNG, WebP. Ukuran max 2MB per file.
                    </div>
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
                    <x-ic name="save" class="h-5 w-5" />
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
(function(){
    const existingOpts = @json($existingOptions);
    let varIdx = {{ $product->variants()->count() }};

    const addBtn = document.getElementById('addVariantBtnEdit');
    const generateBtn = document.getElementById('generateVariantsBtnEdit');
    const rowsContainer = document.getElementById('variantRowsEdit');
    const optVals2 = document.getElementById('variantOptionValues2Edit');

    addBtn.addEventListener('click', () => {
        const html = `
            <div class="grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 variant-edit-row md:grid-cols-4">
                <input name="variants[${varIdx}][name]" class="rounded-2xl border-slate-200 px-4 py-2.5 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" placeholder="Nama varian">
                <input name="variants[${varIdx}][sku]" class="rounded-2xl border-slate-200 px-4 py-2.5 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" placeholder="SKU (opsional)">
                <input type="number" min="0" name="variants[${varIdx}][price]" class="rounded-2xl border-slate-200 px-4 py-2.5 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" placeholder="Harga varian (opsional)">
                <div class="flex gap-2">
                    <input type="number" min="0" name="variants[${varIdx}][stock]" class="w-full rounded-2xl border-slate-200 px-4 py-2.5 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" placeholder="Stok">
                    <button type="button" class="remove-variant flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50">×</button>
                </div>
            </div>
        `;
        rowsContainer.insertAdjacentHTML('beforeend', html);
        varIdx++;
    });

    generateBtn.addEventListener('click', () => {
        const vals2 = optVals2.value.trim();
        if(!vals2) return;

        const arr2 = vals2.split(',').map(v => v.trim()).filter(Boolean);
        if(arr2.length === 0) return;

        rowsContainer.innerHTML = '';
        varIdx = 0;

        arr2.forEach(v2 => {
            const html = `
                <div class="grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 variant-edit-row md:grid-cols-4">
                    <input name="variants[${varIdx}][name]" value="${v2}" class="rounded-2xl border-slate-200 px-4 py-2.5 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" placeholder="Nama varian">
                    <input name="variants[${varIdx}][sku]" class="rounded-2xl border-slate-200 px-4 py-2.5 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" placeholder="SKU (opsional)">
                    <input type="number" min="0" name="variants[${varIdx}][price]" class="rounded-2xl border-slate-200 px-4 py-2.5 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" placeholder="Harga varian (opsional)">
                    <div class="flex gap-2">
                        <input type="number" min="0" name="variants[${varIdx}][stock]" class="w-full rounded-2xl border-slate-200 px-4 py-2.5 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" placeholder="Stok">
                        <button type="button" class="remove-variant flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200 bg-white text-slate-700 transition hover:bg-slate-50">×</button>
                    </div>
                </div>
            `;
            rowsContainer.insertAdjacentHTML('beforeend', html);
            varIdx++;
        });
    });

    rowsContainer.addEventListener('click', e => {
        if(e.target.closest('.remove-variant')){
            e.target.closest('.variant-edit-row').remove();
        }
    });
})();
</script>
@endpush
@endsection