@extends('layouts.market')

@section('content')
@php
    $totalOrders = method_exists($orders, 'total') ? $orders->total() : $orders->count();
    $packedCount = $orders->where('status', 'packed')->count();
    $shippedCount = $orders->where('status', 'shipped')->count();
    $doneCount = $orders->where('status', 'done')->count();
@endphp

<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Seller Orders
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Pesanan Masuk
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                        Pantau semua pesanan toko, lihat pembeli, cek total transaksi, dan buka detail order dengan tampilan yang lebih rapi.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('seller.dashboard') }}"
                       class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        <x-ic name="layout-dashboard" class="h-5 w-5 text-[#16213e]" />
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('seller.products.index') }}"
                       class="inline-flex items-center gap-2 rounded-2xl bg-[#16213e] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#0f172f]">
                        <x-ic name="package" class="h-5 w-5" />
                        <span>Produk</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Total Pesanan</div>
            <div class="mt-2 text-3xl font-black text-[#16213e]">{{ $totalOrders }}</div>
        </div>

        <div class="rounded-[26px] border border-rose-100 bg-[linear-gradient(180deg,#fff8fb_0%,#ffffff_100%)] p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Dikemas</div>
            <div class="mt-2 text-3xl font-black text-[#e63e6d]">{{ $packedCount }}</div>
        </div>

        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Dikirim</div>
            <div class="mt-2 text-3xl font-black text-[#16213e]">{{ $shippedCount }}</div>
        </div>

        <div class="rounded-[26px] border border-emerald-200 bg-[linear-gradient(180deg,#f4fff8_0%,#ffffff_100%)] p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Selesai</div>
            <div class="mt-2 text-3xl font-black text-emerald-600">{{ $doneCount }}</div>
        </div>
    </section>

    {{-- Orders list --}}
    <section class="overflow-hidden rounded-[30px] border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4 md:px-6">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-xl font-black text-[#16213e]">Daftar Pesanan</h2>
                    <p class="text-sm text-slate-500">Klik salah satu pesanan untuk melihat detail lengkap.</p>
                </div>

                <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-500">
                    Halaman {{ method_exists($orders, 'currentPage') ? $orders->currentPage() : 1 }}
                </div>
            </div>
        </div>

        @if($orders->count())
            <div class="divide-y divide-slate-100">
                @foreach($orders as $o)
                    @php
                        $statusClasses = match($o->status) {
                            'unpaid' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'paid' => 'bg-sky-50 text-sky-700 border-sky-200',
                            'packed' => 'bg-rose-50 text-rose-700 border-rose-200',
                            'shipped' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                            'done' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'cancelled' => 'bg-slate-100 text-slate-600 border-slate-200',
                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                    @endphp

                    <a href="{{ route('seller.orders.show', $o) }}"
                       class="block p-4 transition hover:bg-slate-50 md:p-5">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <div class="text-lg font-black text-[#16213e]">
                                        {{ $o->order_no }}
                                    </div>

                                    <span class="inline-flex items-center rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $statusClasses }}">
                                        {{ strtoupper($o->status) }}
                                    </span>
                                </div>

                                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3">
                                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Pembeli</div>
                                        <div class="mt-1 text-sm font-black text-[#16213e]">
                                            {{ $o->user->name }}
                                        </div>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3">
                                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Tanggal</div>
                                        <div class="mt-1 text-sm font-black text-[#16213e]">
                                            {{ $o->created_at->format('d M Y H:i') }}
                                        </div>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3">
                                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Total</div>
                                        <div class="mt-1 text-sm font-black text-[#e63e6d]">
                                            Rp {{ number_format($o->grand_total,0,',','.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="shrink-0">
                                <span class="inline-flex items-center gap-2 rounded-2xl bg-[#16213e] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#0f172f]">
                                    <span>Lihat Detail</span>
                                    <x-ic name="chevron-right" class="h-4 w-4" />
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="p-6 md:p-8">
                <x-ui.empty title="Belum ada pesanan masuk" message="Pesanan dari pembeli akan muncul di halaman ini." />
            </div>
        @endif
    </section>

    <div>
        {{ $orders->links() }}
    </div>
</div>
@endsection