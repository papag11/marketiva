@extends('layouts.market')

@section('content')
@php
    $cur = $status ?? 'all';

    $tabs = [
        'all' => 'Semua',
        'pending' => 'Belum Bayar',
        'processing' => 'Diproses',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    $totalOrders = method_exists($orders, 'total') ? $orders->total() : $orders->count();
    $pendingCount = $orders->where('status', 'pending')->count();
    $shippedCount = $orders->where('status', 'shipped')->count();
    $completedCount = $orders->where('status', 'completed')->count();
@endphp

<div class="space-y-6">

    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Pesanan Customer
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Pesanan Saya
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                        Lihat semua transaksi, pantau status pesanan, dan buka detail order dengan tampilan yang lebih rapi.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:w-[360px]">
                    <div class="rounded-[24px] border border-rose-100 bg-[linear-gradient(180deg,#fff8fb_0%,#ffffff_100%)] p-4 shadow-sm">
                        <div class="text-xs font-bold uppercase tracking-wide text-[#e63e6d]">Total Pesanan</div>
                        <div class="mt-2 text-xl font-black text-[#16213e]">
                            {{ $totalOrders }}
                        </div>
                    </div>

                    <div class="rounded-[24px] border border-slate-200 bg-[#16213e] p-4 text-white shadow-sm">
                        <div class="text-xs font-bold uppercase tracking-wide text-white/70">Tab Aktif</div>
                        <div class="mt-2 text-xl font-black">
                            {{ $tabs[$cur] ?? 'Semua' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Total</div>
            <div class="mt-2 text-3xl font-black text-[#16213e]">{{ $totalOrders }}</div>
        </div>

        <div class="rounded-[26px] border border-amber-200 bg-[linear-gradient(180deg,#fffaf2_0%,#ffffff_100%)] p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Belum Bayar</div>
            <div class="mt-2 text-3xl font-black text-amber-600">{{ $pendingCount }}</div>
        </div>

        <div class="rounded-[26px] border border-sky-200 bg-[linear-gradient(180deg,#f7fbff_0%,#ffffff_100%)] p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Dikirim</div>
            <div class="mt-2 text-3xl font-black text-sky-600">{{ $shippedCount }}</div>
        </div>

        <div class="rounded-[26px] border border-emerald-200 bg-[linear-gradient(180deg,#f4fff8_0%,#ffffff_100%)] p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Selesai</div>
            <div class="mt-2 text-3xl font-black text-emerald-600">{{ $completedCount }}</div>
        </div>
    </section>

    <section class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-6">
        <div class="flex flex-wrap gap-2 overflow-x-auto no-scrollbar">
            @foreach($tabs as $k => $label)
                <a href="{{ route('orders.mine', ['status' => $k]) }}"
                   class="inline-flex items-center rounded-2xl border px-4 py-2.5 text-sm font-semibold whitespace-nowrap transition {{ $cur===$k ? 'bg-[#16213e] text-white border-[#16213e]' : 'bg-white text-slate-700 border-slate-200 hover:bg-rose-50 hover:border-rose-200' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </section>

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
                            'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'processing' => 'bg-rose-50 text-rose-700 border-rose-200',
                            'shipped' => 'bg-sky-50 text-sky-700 border-sky-200',
                            'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'cancelled' => 'bg-slate-100 text-slate-600 border-slate-200',
                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                    @endphp

                    <a href="{{ route('orders.show', $o) }}"
                       class="block p-4 transition hover:bg-slate-50 md:p-5">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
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
                                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Toko</div>
                                        <div class="mt-1 text-sm font-black text-[#16213e]">
                                            {{ $o->shop->name }}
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

                                @if($o->status === 'pending' && $o->payment_method === 'manual_transfer' && $o->expires_at)
                                    <div class="mt-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                                        <span class="font-bold">Batas bayar:</span> {{ $o->expires_at->format('d M Y H:i') }}
                                    </div>
                                @endif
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
                <x-ui.empty title="Belum ada pesanan" message="Pesanan kamu akan muncul di halaman ini setelah checkout berhasil." />
            </div>
        @endif
    </section>

    <div>
        {{ $orders->links() }}
    </div>

</div>
@endsection