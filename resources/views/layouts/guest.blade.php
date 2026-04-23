<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Marketiva') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600;700;800;900&display=swap" rel="stylesheet" />

        @include('partials.vite-assets', ['entries' => ['resources/css/app.css', 'resources/js/app.js']])
    </head>
    @php
        $brandLogoExists = file_exists(public_path('images/logo.png'));
    @endphp
    <body class="min-h-screen bg-[linear-gradient(180deg,#fff5f9_0%,#fffafc_24%,#f8fafc_58%,#f8fafc_100%)] font-sans text-slate-900 antialiased">
        <div class="relative min-h-screen overflow-hidden">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-20 -left-16 h-72 w-72 rounded-full bg-[#e63e6d]/10 blur-3xl"></div>
                <div class="absolute top-24 right-0 h-80 w-80 rounded-full bg-[#16213e]/10 blur-3xl"></div>
                <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-rose-200/30 blur-3xl"></div>
            </div>

            <div class="relative mx-auto flex min-h-screen w-full max-w-7xl items-center px-4 py-8 sm:px-6 lg:px-8">
                <div class="grid w-full items-center gap-8 lg:grid-cols-[1.1fr_minmax(420px,520px)]">

                    <div class="hidden lg:block">
                        <div class="max-w-xl">
                            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                                <div class="flex items-center justify-center rounded-[26px] border border-rose-100 bg-white px-3 py-2 shadow-[0_18px_36px_rgba(230,62,109,0.12)]">
                                    @if($brandLogoExists)
                                        <img src="{{ asset('images/logo.png') }}" alt="Marketiva" class="h-16 w-auto object-contain">
                                    @else
                                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[#e63e6d] text-2xl font-black text-white">
                                            ma
                                        </div>
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <div class="text-4xl font-black tracking-tight text-[#16213e]">
                                        Market<span class="text-[#e63e6d]">iva</span>
                                    </div>
                                    <div class="mt-1 text-sm font-semibold uppercase tracking-[0.18em] text-slate-400">
                                        Marketplace Modern
                                    </div>
                                </div>
                            </a>

                            <div class="mt-8 space-y-5">
                                <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-white/80 px-4 py-2 text-xs font-black uppercase tracking-wide text-[#e63e6d] shadow-sm">
                                    Aman • Modern • Nyaman
                                </div>

                                <h1 class="text-5xl font-black leading-[1.05] tracking-tight text-[#16213e]">
                                    Masuk ke pengalaman belanja yang lebih
                                    <span class="text-[#e63e6d]">rapi</span> dan
                                    <span class="text-[#16213e]">interaktif</span>.
                                </h1>

                                <p class="max-w-lg text-base leading-7 text-slate-600">
                                    Marketiva dirancang untuk pengalaman marketplace yang lebih modern:
                                    belanja, buka toko, chat penjual, dan live shopping dalam satu sistem.
                                </p>
                            </div>

                            <div class="mt-8 grid max-w-xl grid-cols-3 gap-3">
                                <div class="rounded-[24px] border border-rose-100 bg-white/85 p-4 shadow-sm backdrop-blur">
                                    <div class="text-2xl">🛍️</div>
                                    <div class="mt-3 text-sm font-black text-[#16213e]">Belanja Mudah</div>
                                    <div class="mt-1 text-xs leading-5 text-slate-500">Cari produk, simpan wishlist, dan checkout lebih rapi.</div>
                                </div>

                                <div class="rounded-[24px] border border-slate-200 bg-white/85 p-4 shadow-sm backdrop-blur">
                                    <div class="text-2xl">🏪</div>
                                    <div class="mt-3 text-sm font-black text-[#16213e]">Buka Toko</div>
                                    <div class="mt-1 text-xs leading-5 text-slate-500">User bisa jadi seller dan kelola tokonya sendiri.</div>
                                </div>

                                <div class="rounded-[24px] border border-rose-100 bg-white/85 p-4 shadow-sm backdrop-blur">
                                    <div class="text-2xl">🎥</div>
                                    <div class="mt-3 text-sm font-black text-[#16213e]">Live Demo</div>
                                    <div class="mt-1 text-xs leading-5 text-slate-500">Interaksi live seller dan penonton terasa lebih modern.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="w-full">
                        <div class="mx-auto w-full max-w-md">
                            <div class="mb-5 flex items-center justify-center lg:hidden">
                                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                                    <div class="flex items-center justify-center rounded-[22px] border border-rose-100 bg-white px-2.5 py-1.5 shadow-[0_14px_30px_rgba(230,62,109,0.10)]">
                                        @if($brandLogoExists)
                                            <img src="{{ asset('images/logo.png') }}" alt="Marketiva" class="h-12 w-auto object-contain">
                                        @else
                                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#e63e6d] text-lg font-black text-white">
                                                ma
                                            </div>
                                        @endif
                                    </div>

                                    <div>
                                        <div class="text-2xl font-black tracking-tight text-[#16213e]">
                                            Market<span class="text-[#e63e6d]">iva</span>
                                        </div>
                                        <div class="text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">
                                            Marketplace Modern
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="rounded-[30px] border border-white/70 bg-white/90 p-5 shadow-[0_20px_48px_rgba(15,23,42,0.10)] backdrop-blur sm:p-7">
                                {{ $slot }}
                            </div>

                            <div class="mt-4 text-center text-xs text-slate-400">
                                © {{ date('Y') }} Marketiva
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </body>
</html>