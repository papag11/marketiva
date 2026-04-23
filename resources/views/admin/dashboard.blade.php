@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[28px] border border-slate-200 bg-white shadow-sm">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_38%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-6 py-7 md:px-8 md:py-8">
            <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-bold text-[#e63e6d]">
                        Panel Admin
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Marketiva Admin Dashboard
                    </h1>

                    <p class="mt-2 max-w-xl text-sm leading-6 text-slate-600 md:text-base">
                        Ringkasan kondisi marketplace, integrasi sistem, dan task otomatis. Halaman ini membantu admin
                        melihat mana fitur yang sudah siap dan mana yang masih perlu dilengkapi.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 md:w-[360px]">
                    <div class="rounded-2xl border border-rose-100 bg-rose-50 p-4">
                        <div class="text-xs font-bold uppercase tracking-wide text-[#e63e6d]">Brand Color</div>
                        <div class="mt-2 flex items-center gap-2">
                            <span class="h-8 w-8 rounded-xl border border-white bg-[#e63e6d] shadow-sm"></span>
                            <span class="text-sm font-semibold text-slate-700">Rose Red</span>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-[#16213e] p-4 text-white">
                        <div class="text-xs font-bold uppercase tracking-wide text-white/70">Accent</div>
                        <div class="mt-2 flex items-center gap-2">
                            <span class="h-8 w-8 rounded-xl border border-white/20 bg-white/10 shadow-sm"></span>
                            <span class="text-sm font-semibold">Navy</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-sm font-semibold text-slate-500">Total Users</div>
                    <div class="mt-2 text-4xl font-black leading-none text-[#16213e]">{{ $stats['users'] }}</div>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-[#e63e6d] shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20a5 5 0 0 0-10 0m10 0H7m10 0h1m-11 0H6m6-8a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-1.5 rounded-full bg-slate-100">
                <div class="h-1.5 w-2/3 rounded-full bg-[#e63e6d]"></div>
            </div>
        </div>

        <div class="rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-sm font-semibold text-slate-500">Total Products</div>
                    <div class="mt-2 text-4xl font-black leading-none text-[#16213e]">{{ $stats['products'] }}</div>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-[#16213e] shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20 7-8-4-8 4m16 0-8 4m8-4v10l-8 4m0-10-8-4m8 4v10" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-1.5 rounded-full bg-slate-100">
                <div class="h-1.5 w-1/2 rounded-full bg-[#16213e]"></div>
            </div>
        </div>

        <div class="rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-sm font-semibold text-slate-500">Total Orders</div>
                    <div class="mt-2 text-4xl font-black leading-none text-[#16213e]">{{ $stats['orders'] }}</div>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-[#e63e6d] shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H6.4m.6 8L5.4 5m1.6 8-1.2 6h12.4M9 19.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0Zm8 0a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0Z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 h-1.5 rounded-full bg-slate-100">
                <div class="h-1.5 w-3/4 rounded-full bg-[#e63e6d]"></div>
            </div>
        </div>
    </section>

    {{-- System Health --}}
    <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm md:p-6">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-xl font-black text-[#16213e]">System Health</h2>
                <p class="text-sm text-slate-500">
                    Status integrasi utama dan scheduler otomatis yang dipakai sistem.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                Monitoring Internal
            </div>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach($health as $item)
                @php
                    $ok = $item['ok'];
                    $wrapperClass = $ok
                        ? 'border-[#16213e]/10 bg-[linear-gradient(135deg,rgba(22,33,62,0.05),rgba(230,62,109,0.04))]'
                        : 'border-[#e63e6d]/20 bg-[linear-gradient(135deg,rgba(230,62,109,0.08),rgba(22,33,62,0.04))]';
                    $badgeClass = $ok
                        ? 'bg-[#16213e] text-white'
                        : 'bg-[#e63e6d] text-white';
                    $iconWrapClass = $ok
                        ? 'bg-[#16213e] text-white'
                        : 'bg-[#e63e6d] text-white';
                @endphp

                <div class="rounded-[24px] border p-4 md:p-5 {{ $wrapperClass }}">
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5 flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl {{ $iconWrapClass }}">
                            @if($ok)
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.1">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.1">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                                </svg>
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                <h3 class="text-lg font-black text-[#16213e]">{{ $item['label'] }}</h3>
                                <span class="inline-flex w-fit items-center rounded-full px-3 py-1 text-xs font-bold {{ $badgeClass }}">
                                    {{ $ok ? 'OK' : 'Perlu Dicek' }}
                                </span>
                            </div>

                            <p class="mt-2 text-sm leading-6 text-slate-600">
                                {{ $item['message'] }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-5 rounded-[24px] border border-slate-200 bg-slate-50 p-4 md:p-5">
            <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                <div>
                    <h3 class="text-base font-black text-[#16213e]">Catatan Scheduler</h3>
                    <p class="mt-1 text-sm leading-6 text-slate-600">
                        Supaya auto cancel expired order dan polling tracking benar-benar berjalan, server perlu menjalankan scheduler Laravel secara aktif.
                    </p>
                </div>
            </div>

            <div class="mt-4 overflow-hidden rounded-2xl bg-[#16213e]">
                <div class="border-b border-white/10 px-4 py-2 text-xs font-bold uppercase tracking-wide text-white/60">
                    Terminal
                </div>
                <pre class="overflow-x-auto px-4 py-4 text-sm font-semibold text-white">php artisan schedule:work</pre>
            </div>
        </div>
    </section>

    {{-- Quick Actions --}}
    <section class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm md:p-6">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-black text-[#16213e]">Quick Actions</h2>
                <p class="text-sm text-slate-500">Akses cepat ke halaman admin yang paling sering dipakai.</p>
            </div>
        </div>

        <div class="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-6">
            <a href="{{ route('admin.finance.index') }}" class="group rounded-[24px] border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-[#e63e6d]/30 hover:shadow-md">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-rose-50 text-[#e63e6d]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-2.21 0-4 .895-4 2s1.79 2 4 2 4 .895 4 2-1.79 2-4 2m0-8c1.11 0 2.12.228 2.89.598M12 8V6m0 12v-2m0 0c-1.11 0-2.12-.228-2.89-.598" />
                    </svg>
                </div>
                <div class="mt-3 text-sm font-black text-[#16213e]">Keuangan</div>
                <div class="mt-1 text-xs text-slate-500">Ringkasan transaksi</div>
            </a>

            <a href="{{ route('admin.categories.index') }}" class="group rounded-[24px] border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-[#e63e6d]/30 hover:shadow-md">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#16213e]/5 text-[#16213e]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h10.75M10.5 12h10.75M10.5 18h10.75M3.75 6h.008v.008H3.75V6Zm0 6h.008v.008H3.75V12Zm0 6h.008v.008H3.75V18Z" />
                    </svg>
                </div>
                <div class="mt-3 text-sm font-black text-[#16213e]">Kategori</div>
                <div class="mt-1 text-xs text-slate-500">Atur kategori produk</div>
            </a>

            <a href="{{ route('admin.users.index') }}" class="group rounded-[24px] border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-[#e63e6d]/30 hover:shadow-md">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-rose-50 text-[#e63e6d]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20a5 5 0 0 0-10 0m10 0H7m10 0h1m-11 0H6m6-8a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />
                    </svg>
                </div>
                <div class="mt-3 text-sm font-black text-[#16213e]">Users</div>
                <div class="mt-1 text-xs text-slate-500">Kelola akun pengguna</div>
            </a>

            <a href="{{ route('admin.payments.index') }}" class="group rounded-[24px] border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-[#e63e6d]/30 hover:shadow-md">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#16213e]/5 text-[#16213e]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5A2.5 2.5 0 0 1 5.5 5h13A2.5 2.5 0 0 1 21 7.5v9A2.5 2.5 0 0 1 18.5 19h-13A2.5 2.5 0 0 1 3 16.5v-9Zm0 3h18" />
                    </svg>
                </div>
                <div class="mt-3 text-sm font-black text-[#16213e]">Pembayaran</div>
                <div class="mt-1 text-xs text-slate-500">Verifikasi pembayaran</div>
            </a>

            <a href="{{ route('admin.shipping-rates.index') }}" class="group rounded-[24px] border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-[#e63e6d]/30 hover:shadow-md">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-rose-50 text-[#e63e6d]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17h6m-7-4h8m-9-4h10M5 21h14a2 2 0 0 0 2-2V7.828a2 2 0 0 0-.586-1.414l-3.828-3.828A2 2 0 0 0 15.172 2H5a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2Z" />
                    </svg>
                </div>
                <div class="mt-3 text-sm font-black text-[#16213e]">Tarif Ongkir</div>
                <div class="mt-1 text-xs text-slate-500">Fallback ongkir manual</div>
            </a>

            <a href="{{ route('admin.products.moderation.index') }}" class="group rounded-[24px] border border-slate-200 bg-white p-4 transition hover:-translate-y-0.5 hover:border-[#e63e6d]/30 hover:shadow-md">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#16213e]/5 text-[#16213e]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M20.25 12A8.25 8.25 0 1 1 3.75 12a8.25 8.25 0 0 1 16.5 0Z" />
                    </svg>
                </div>
                <div class="mt-3 text-sm font-black text-[#16213e]">Moderasi</div>
                <div class="mt-1 text-xs text-slate-500">Pantau produk seller</div>
            </a>
        </div>
    </section>
</div>
@endsection