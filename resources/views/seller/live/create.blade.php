@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Create Live
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Buat Sesi Live Baru
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                        Siapkan judul live, jadwal, thumbnail, dan pilih produk yang ingin ditampilkan saat live shopping berlangsung.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('seller.live.index') }}"
                       class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        <x-ic name="arrow-left" class="h-5 w-5 text-[#16213e]" />
                        <span>Kembali ke Live</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    @if ($errors->any())
        <div class="rounded-[26px] border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700 shadow-sm">
            <div class="mb-1 font-bold">Ada data yang perlu diperbaiki:</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('seller.live.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 gap-6 xl:grid-cols-12">
        @csrf

        {{-- Left content --}}
        <div class="space-y-6 xl:col-span-8">

            <section class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                <div class="mb-5">
                    <h2 class="text-xl font-black text-[#16213e]">Informasi Live</h2>
                    <p class="text-sm text-slate-500">Isi detail utama sesi live yang akan dibuat.</p>
                </div>

                <div class="space-y-5">
                    <div>
                        <label for="title" class="mb-2 block text-sm font-bold text-[#16213e]">
                            Judul Live
                        </label>
                        <input
                            id="title"
                            name="title"
                            type="text"
                            value="{{ old('title') }}"
                            required
                            maxlength="180"
                            placeholder="Contoh: Flash Sale Skincare Malam Ini"
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                        >
                    </div>

                    <div>
                        <label for="description" class="mb-2 block text-sm font-bold text-[#16213e]">
                            Deskripsi Live
                        </label>
                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            maxlength="2000"
                            placeholder="Jelaskan isi live, promo, atau produk yang akan dibahas..."
                            class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                        >{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <label for="scheduled_at" class="mb-2 block text-sm font-bold text-[#16213e]">
                                Jadwal Live
                            </label>
                            <input
                                id="scheduled_at"
                                name="scheduled_at"
                                type="datetime-local"
                                value="{{ old('scheduled_at') }}"
                                class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                            >
                            <p class="mt-2 text-xs text-slate-500">
                                Boleh dikosongkan jika ingin membuat draft live tanpa jadwal.
                            </p>
                        </div>

                        <div>
                            <label for="thumbnail" class="mb-2 block text-sm font-bold text-[#16213e]">
                                Thumbnail Live
                            </label>
                            <input
                                id="thumbnail"
                                name="thumbnail"
                                type="file"
                                accept="image/*"
                                class="block w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 file:mr-4 file:rounded-xl file:border-0 file:bg-rose-50 file:px-4 file:py-2 file:text-sm file:font-bold file:text-[#e63e6d] hover:file:bg-rose-100"
                            >
                            <p class="mt-2 text-xs text-slate-500">
                                Format gambar, maksimal 3 MB.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                <div class="mb-5 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-black text-[#16213e]">Pilih Produk untuk Live</h2>
                        <p class="text-sm text-slate-500">Produk yang dipilih akan lebih mudah ditampilkan saat sesi live berlangsung.</p>
                    </div>

                    <div class="rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-500">
                        {{ $products->count() }} produk
                    </div>
                </div>

                @if($products->count())
                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        @foreach($products as $product)
                            <label class="flex cursor-pointer items-center gap-3 rounded-[24px] border border-slate-200 bg-white p-3 transition hover:border-rose-200 hover:bg-rose-50/50">
                                <input
                                    type="checkbox"
                                    name="product_ids[]"
                                    value="{{ $product->id }}"
                                    class="rounded border-slate-300 text-[#e63e6d] focus:ring-[#e63e6d]"
                                    @checked(collect(old('product_ids', []))->contains($product->id))
                                >

                                <img
                                    src="{{ $product->mainImageUrl() }}"
                                    alt="{{ $product->name }}"
                                    class="h-14 w-14 rounded-2xl border border-slate-200 bg-slate-100 object-cover"
                                >

                                <div class="min-w-0 flex-1">
                                    <div class="truncate text-sm font-black text-[#16213e]">
                                        {{ $product->name }}
                                    </div>
                                    <div class="mt-1 text-xs font-semibold text-slate-500">
                                        Rp {{ number_format($product->discountedPrice(),0,',','.') }}
                                    </div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-[24px] border border-slate-200 bg-slate-50 p-6 text-center">
                        <div class="text-base font-black text-[#16213e]">Belum ada produk aktif</div>
                        <div class="mt-2 text-sm text-slate-500">Tambahkan produk dulu sebelum membuat sesi live.</div>
                        <a href="{{ route('seller.products.create') }}"
                           class="mt-4 inline-flex items-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#d83261]">
                            <x-ic name="plus" class="h-5 w-5" />
                            <span>Tambah Produk</span>
                        </a>
                    </div>
                @endif
            </section>
        </div>

        {{-- Right sidebar --}}
        <div class="space-y-6 xl:col-span-4">
            <section class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-black text-[#16213e]">Ringkasan</h2>
                <p class="mt-1 text-sm text-slate-500">Pastikan data live sudah sesuai sebelum disimpan.</p>

                <div class="mt-5 space-y-3">
                    <div class="rounded-2xl border border-rose-100 bg-[linear-gradient(180deg,#fff8fb_0%,#ffffff_100%)] p-4">
                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Status Awal</div>
                        <div class="mt-1 text-sm font-black text-[#e63e6d]">SCHEDULED / DRAFT</div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Produk Tersedia</div>
                        <div class="mt-1 text-sm font-black text-[#16213e]">{{ $products->count() }}</div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Thumbnail</div>
                        <div class="mt-1 text-sm font-black text-[#16213e]">Opsional</div>
                    </div>
                </div>

                <div class="mt-6 space-y-3">
                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                        <x-ic name="save" class="h-5 w-5" />
                        <span>Simpan Live</span>
                    </button>

                    <a href="{{ route('seller.live.index') }}"
                       class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        <x-ic name="x" class="h-5 w-5 text-[#16213e]" />
                        <span>Batal</span>
                    </a>
                </div>
            </section>

            <section class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-black text-[#16213e]">Tips Live</h2>
                <div class="mt-4 space-y-3 text-sm text-slate-600">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                        Gunakan judul yang singkat, jelas, dan menarik.
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                        Pilih produk yang memang ingin dipromosikan saat live.
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                        Siapkan thumbnail agar halaman live terlihat lebih menarik.
                    </div>
                </div>
            </section>
        </div>
    </form>
</div>
@endsection