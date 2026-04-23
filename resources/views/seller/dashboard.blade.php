@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.12),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Seller Center
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Dashboard Seller Marketiva
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                        Pantau performa toko, lihat ringkasan saldo, kelola produk, pesanan, payout, dan live dari satu halaman yang lebih rapi.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:w-[360px]">
                    <div class="rounded-[24px] border border-rose-100 bg-[linear-gradient(180deg,#fff7fa_0%,#ffffff_100%)] p-4 shadow-sm">
                        <div class="text-xs font-bold uppercase tracking-wide text-[#e63e6d]">Saldo Tersedia</div>
                        <div class="mt-2 text-xl font-black text-[#16213e]">
                            Rp {{ number_format($balance ?? 0,0,',','.') }}
                        </div>
                    </div>

                    <div class="rounded-[24px] border border-slate-200 bg-[#16213e] p-4 text-white shadow-sm">
                        <div class="text-xs font-bold uppercase tracking-wide text-white/70">Seller Status</div>
                        <div class="mt-2 text-xl font-black">Aktif</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Financial summary --}}
    <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-sm font-semibold text-slate-500">Saldo Tersedia</div>
                    <div class="mt-2 text-3xl font-black leading-none text-[#16213e]">
                        Rp {{ number_format($balance ?? 0,0,',','.') }}
                    </div>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-[#e63e6d]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-2.21 0-4 .895-4 2s1.79 2 4 2 4 .895 4 2-1.79 2-4 2m0-8c1.11 0 2.12.228 2.89.598M12 8V6m0 12v-2m0 0c-1.11 0-2.12-.228-2.89-.598" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-1.5 rounded-full bg-slate-100">
                <div class="h-1.5 w-2/3 rounded-full bg-[#e63e6d]"></div>
            </div>
        </div>

        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-sm font-semibold text-slate-500">Pendapatan Settled</div>
                    <div class="mt-2 text-3xl font-black leading-none text-[#16213e]">
                        Rp {{ number_format($totalEarnings ?? 0,0,',','.') }}
                    </div>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-[#16213e]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 17.25V6.75A2.25 2.25 0 0 1 5.25 4.5h13.5A2.25 2.25 0 0 1 21 6.75v10.5A2.25 2.25 0 0 1 18.75 19.5H5.25A2.25 2.25 0 0 1 3 17.25Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9h18" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-1.5 rounded-full bg-slate-100">
                <div class="h-1.5 w-1/2 rounded-full bg-[#16213e]"></div>
            </div>
        </div>

        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-sm font-semibold text-slate-500">Total Sudah Dibayar</div>
                    <div class="mt-2 text-3xl font-black leading-none text-[#16213e]">
                        Rp {{ number_format($totalPaidOut ?? 0,0,',','.') }}
                    </div>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-[#e63e6d]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 15 21 9m0 0-6-6m6 6H9a6 6 0 0 0 0 12h3" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-1.5 rounded-full bg-slate-100">
                <div class="h-1.5 w-3/4 rounded-full bg-[#e63e6d]"></div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-black text-[#16213e]">Ringkasan Toko</h2>
                <p class="text-sm text-slate-500">Statistik utama untuk memantau aktivitas seller.</p>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-6">
            @foreach($stats as $k => $v)
                @php
                    $labelMap = [
                        'products' => 'Produk',
                        'orders' => 'Pesanan',
                        'live_streams' => 'Live',
                        'messages' => 'Pesan',
                        'payouts' => 'Payout',
                        'disputes' => 'Dispute',
                    ];
                    $niceLabel = $labelMap[$k] ?? ucwords(str_replace('_', ' ', $k));
                @endphp

                <div class="rounded-[24px] border border-rose-100 bg-[linear-gradient(180deg,#fff9fb_0%,#ffffff_100%)] p-4">
                    <div class="text-xs font-bold uppercase tracking-wide text-slate-400">{{ $niceLabel }}</div>
                    <div class="mt-2 text-3xl font-black text-[#16213e]">{{ $v }}</div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Quick actions --}}
    <section class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-black text-[#16213e]">Aksi Cepat</h2>
                <p class="text-sm text-slate-500">Halaman yang paling sering dipakai seller.</p>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4">
            <a href="{{ route('seller.products.index') }}" class="group rounded-[24px] border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-[#e63e6d]/30 hover:shadow-md">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-rose-50 text-[#e63e6d]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20 7-8-4-8 4m16 0-8 4m8-4v10l-8 4m0-10-8-4m8 4v10" />
                    </svg>
                </div>
                <div class="mt-3 text-sm font-black text-[#16213e]">Kelola Produk</div>
                <div class="mt-1 text-xs text-slate-500">Tambah dan atur katalog toko</div>
            </a>

            <a href="{{ route('seller.orders.index') }}" class="group rounded-[24px] border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-[#e63e6d]/30 hover:shadow-md">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#16213e]/5 text-[#16213e]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H6.4m.6 8L5.4 5m1.6 8-1.2 6h12.4M9 19.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0Zm8 0a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0Z" />
                    </svg>
                </div>
                <div class="mt-3 text-sm font-black text-[#16213e]">Kelola Pesanan</div>
                <div class="mt-1 text-xs text-slate-500">Pantau pesanan masuk</div>
            </a>

            <a href="{{ route('seller.payouts.index') }}" class="group rounded-[24px] border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-[#e63e6d]/30 hover:shadow-md">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-rose-50 text-[#e63e6d]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M3.75 6.75h16.5A1.5 1.5 0 0 1 21.75 8.25v7.5a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5v-7.5a1.5 1.5 0 0 1 1.5-1.5Z" />
                    </svg>
                </div>
                <div class="mt-3 text-sm font-black text-[#16213e]">Payout</div>
                <div class="mt-1 text-xs text-slate-500">Atur pencairan saldo</div>
            </a>

            <a href="{{ route('seller.live.index') }}" class="group rounded-[24px] border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-[#e63e6d]/30 hover:shadow-md">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#16213e]/5 text-[#16213e]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0 1 21 8.618v6.764a1 1 0 0 1-1.447.894L15 14M4 6h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z" />
                    </svg>
                </div>
                <div class="mt-3 text-sm font-black text-[#16213e]">Live Seller</div>
                <div class="mt-1 text-xs text-slate-500">Kelola live shopping</div>
            </a>
        </div>
    </section>

</div>
@endsection