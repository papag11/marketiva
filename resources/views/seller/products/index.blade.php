@extends('layouts.market')

@section('content')
@php
    $totalProducts = method_exists($products, 'total') ? $products->total() : $products->count();
    $activeProducts = $products->where('is_active', true)->count();
    $inactiveProducts = $products->where('is_active', false)->count();
    $pendingProducts = $products->where('approval_status', 'pending')->count();
@endphp

<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Seller Products
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Produk Saya
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                        Kelola katalog toko, pantau status approval, edit varian, dan atur produk yang siap ditampilkan ke pembeli.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('seller.live.index') }}"
                       class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        <x-ic name="video" class="h-5 w-5 text-[#16213e]" />
                        <span>Live Streaming</span>
                    </a>

                    <a href="{{ route('seller.products.bulk') }}"
                       class="inline-flex items-center gap-2 rounded-2xl bg-[#16213e] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#0f172f]">
                        <x-ic name="settings-2" class="h-5 w-5" />
                        <span>Bulk Tools</span>
                    </a>

                    <a href="{{ route('seller.products.create') }}"
                       class="inline-flex items-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.20)]">
                        <x-ic name="plus" class="h-5 w-5" />
                        <span>Tambah Produk</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Total Produk</div>
            <div class="mt-2 text-3xl font-black text-[#16213e]">{{ $totalProducts }}</div>
        </div>

        <div class="rounded-[26px] border border-rose-100 bg-[linear-gradient(180deg,#fff8fb_0%,#ffffff_100%)] p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Aktif</div>
            <div class="mt-2 text-3xl font-black text-[#e63e6d]">{{ $activeProducts }}</div>
        </div>

        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Nonaktif</div>
            <div class="mt-2 text-3xl font-black text-[#16213e]">{{ $inactiveProducts }}</div>
        </div>

        <div class="rounded-[26px] border border-amber-200 bg-[linear-gradient(180deg,#fffaf2_0%,#ffffff_100%)] p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Pending Approval</div>
            <div class="mt-2 text-3xl font-black text-amber-600">{{ $pendingProducts }}</div>
        </div>
    </section>

    {{-- Products list --}}
    <section class="rounded-[30px] border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-200 px-5 py-4 md:px-6">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-xl font-black text-[#16213e]">Daftar Produk</h2>
                    <p class="text-sm text-slate-500">Lihat status produk, stok, harga, dan akses cepat untuk edit.</p>
                </div>

                <div class="inline-flex items-center gap-2 rounded-full bg-slate-50 px-3 py-2 text-xs font-bold text-slate-500 border border-slate-200">
                    Halaman {{ method_exists($products, 'currentPage') ? $products->currentPage() : 1 }}
                </div>
            </div>
        </div>

        @if($products->count())
            <div class="divide-y divide-slate-100">
                @foreach($products as $p)
                    @php
                        $approval = $p->approval_status ?? 'approved';

                        $approvalClasses = match($approval) {
                            'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        };

                        $activeClasses = $p->is_active
                            ? 'bg-[#e63e6d] text-white border-[#e63e6d]'
                            : 'bg-slate-100 text-slate-600 border-slate-200';
                    @endphp

                    <div class="p-4 md:p-5">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <div class="line-clamp-2 text-lg font-black text-[#16213e]">
                                        {{ $p->name }}
                                    </div>

                                    <span class="inline-flex items-center rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $activeClasses }}">
                                        {{ $p->is_active ? 'AKTIF' : 'NONAKTIF' }}
                                    </span>

                                    <span class="inline-flex items-center rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $approvalClasses }}">
                                        {{ strtoupper($approval) }}
                                    </span>
                                </div>

                                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3">
                                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Harga</div>
                                        <div class="mt-1 text-sm font-black text-[#16213e]">
                                            Rp {{ number_format($p->price,0,',','.') }}
                                        </div>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3">
                                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Stok</div>
                                        <div class="mt-1 text-sm font-black text-[#16213e]">
                                            {{ $p->stock }}
                                        </div>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3">
                                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Status</div>
                                        <div class="mt-1 text-sm font-black text-[#16213e]">
                                            {{ ucfirst($approval) }}
                                        </div>
                                    </div>
                                </div>

                                @if(($p->approval_status ?? '') === 'rejected' && $p->rejected_reason)
                                    <div class="mt-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                                        <span class="font-bold">Ditolak:</span> {{ $p->rejected_reason }}
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-wrap gap-2 lg:w-auto lg:flex-col lg:items-stretch">
                                <a href="{{ route('seller.products.variants.index', $p) }}"
                                   class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                                    <x-ic name="layers-3" class="h-4 w-4 text-[#16213e]" />
                                    <span>Varian</span>
                                </a>

                                <a href="{{ route('seller.products.edit', $p) }}"
                                   class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#16213e] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#0f172f]">
                                    <x-ic name="pencil" class="h-4 w-4" />
                                    <span>Edit</span>
                                </a>

                                <form method="POST" action="{{ route('seller.products.destroy', $p) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#d83261]">
                                        <x-ic name="trash-2" class="h-4 w-4" />
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-6 md:p-8">
                <x-ui.empty title="Belum ada produk" message="Tambahkan produk pertama kamu agar toko mulai terlihat oleh pembeli.">
                    <x-slot:action>
                        <a href="{{ route('seller.products.create') }}"
                           class="inline-flex items-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#d83261]">
                            <x-ic name="plus" class="h-5 w-5" />
                            <span>Tambah Produk</span>
                        </a>
                    </x-slot:action>
                </x-ui.empty>
            </div>
        @endif
    </section>

    <div>
        {{ $products->links() }}
    </div>

</div>
@endsection