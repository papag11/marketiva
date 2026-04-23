<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - {{ $title ?? 'Marketiva' }}</title>
    @include('partials.vite-assets', ['entries' => ['resources/css/app.css', 'resources/js/app.js']])

    <style>
        .skeleton{
            position:relative;
            overflow:hidden;
            background:#eef2f7;
            border-radius:12px;
        }
        .skeleton::after{
            content:"";
            position:absolute;
            inset:0;
            transform:translateX(-100%);
            background:linear-gradient(90deg,transparent,rgba(255,255,255,.65),transparent);
            animation:shimmer 1.2s infinite;
        }
        @keyframes shimmer{100%{transform:translateX(100%)}}
        body.page-loading{cursor:progress;}
    </style>
</head>

@php
    $brandLogoExists = file_exists(public_path('images/logo.png'));
@endphp

<body class="min-h-screen bg-[linear-gradient(180deg,#fff6fa_0%,#fffafc_18%,#f8fafc_55%,#f8fafc_100%)] text-slate-900 selection:bg-rose-200 selection:text-rose-900">

<div id="topLoader" class="fixed top-0 left-0 h-[4px] w-0 bg-gradient-to-r from-[#e63e6d] via-[#ff6b98] to-[#16213e] z-[9999] transition-all"></div>

@auth
    <script>
        window.App = window.App || {};
        window.App.userId = @json(auth()->id());
    </script>
@endauth

<header class="sticky top-0 z-40 border-b border-rose-100/70 bg-white/90 backdrop-blur supports-[backdrop-filter]:bg-white/82 shadow-[0_8px_30px_rgba(15,23,42,0.06)]">
    <div class="h-[5px] bg-gradient-to-r from-[#16213e] via-[#e63e6d] to-[#ff7da6]"></div>

    <div class="max-w-6xl mx-auto px-4 py-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="shrink-0 flex items-center gap-3 min-w-0">
                <div class="shrink-0 flex items-center justify-center rounded-[22px] border border-rose-100 bg-white px-2 py-1 shadow-[0_10px_24px_rgba(230,62,109,0.10)]">
                    @if($brandLogoExists)
                        <img src="{{ asset('images/logo.png') }}" alt="Marketiva" class="h-12 md:h-14 w-auto object-contain">
                    @else
                        <div class="flex h-12 w-12 md:h-14 md:w-14 items-center justify-center rounded-2xl bg-[#e63e6d] text-white font-black shadow-sm text-lg">
                            ma
                        </div>
                    @endif
                </div>

                <div class="hidden sm:flex flex-col leading-none min-w-0">
                    <span class="text-2xl md:text-[28px] font-black tracking-tight text-[#16213e] truncate">
                        Market<span class="text-[#e63e6d]">iva</span>
                    </span>
                    <span class="mt-1 text-[11px] md:text-xs font-semibold tracking-wide text-slate-400 uppercase">Marketplace Modern</span>
                </div>
            </a>

            <form action="{{ route('home') }}" method="GET" class="flex-1 min-w-0">
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <x-ic name="search" class="w-5 h-5" />
                    </span>

                    <input
                        name="q"
                        value="{{ request('q') }}"
                        id="searchInput"
                        class="w-full h-12 pl-12 pr-28 rounded-full border border-rose-100 bg-white text-slate-800 placeholder:text-slate-400 shadow-[0_8px_20px_rgba(15,23,42,0.04)] focus:border-[#e63e6d] focus:ring-[#f7bfd0]"
                        placeholder="Cari produk... (contoh: headset)"
                    >

                    <button
                        class="absolute right-1.5 top-1/2 -translate-y-1/2 px-6 py-2.5 rounded-full bg-[#e63e6d] text-white font-bold hover:bg-[#d83261] active:scale-[0.99] transition shadow-[0_10px_24px_rgba(230,62,109,0.25)]">
                        Cari
                    </button>

                    <div id="searchSuggest" class="hidden absolute left-0 right-0 mt-2 bg-white border border-rose-100 rounded-2xl shadow-xl overflow-hidden">
                        <div class="p-2">
                            <div class="text-[11px] uppercase tracking-wide text-slate-400 px-2 py-1">Saran pencarian</div>
                            <div id="searchSuggestList" class="divide-y"></div>
                        </div>
                    </div>
                </div>
            </form>

            <div class="hidden md:flex items-center gap-1.5">
                <a href="{{ route('cart.index') }}" class="relative px-3 py-2.5 rounded-2xl hover:bg-rose-50 active:scale-[0.98] transition text-[#16213e]" title="Keranjang" aria-label="Keranjang">
                    <x-ic name="shopping-cart" class="w-5 h-5" />
                    <span id="cartBadge" class="hidden absolute -top-1 -right-1 text-[10px] font-black bg-[#e63e6d] text-white rounded-full px-2 py-0.5 shadow">0</span>
                </a>

                @auth
                    <a href="{{ route('wishlist.index') }}" class="px-3 py-2.5 rounded-2xl hover:bg-rose-50 active:scale-[0.98] transition text-[#16213e]" title="Wishlist" aria-label="Wishlist">
                        <x-ic name="heart" class="w-5 h-5" />
                    </a>

                    <a href="{{ route('messages.index') }}" class="relative px-3 py-2.5 rounded-2xl hover:bg-rose-50 active:scale-[0.98] transition text-[#16213e]" title="Pesan" aria-label="Pesan">
                        <x-ic name="messages-square" class="w-5 h-5" />
                        <span id="msgBadge" class="hidden absolute -top-1 -right-1 text-[10px] font-bold bg-[#e63e6d] text-white rounded-full px-2 py-0.5 shadow">0</span>
                    </a>

                    <a href="{{ route('notifications.index') }}" class="px-3 py-2.5 rounded-2xl hover:bg-rose-50 active:scale-[0.98] transition relative text-[#16213e]" title="Notifikasi" aria-label="Notifikasi">
                        <x-ic name="bell" class="w-5 h-5" />
                        <span id="notifBadge" class="hidden absolute -top-1 -right-1 text-[10px] font-bold bg-[#e63e6d] text-white rounded-full px-2 py-0.5 shadow">0</span>
                    </a>

                    <a href="{{ route('wallet.index') }}" class="px-3 py-2.5 rounded-2xl hover:bg-rose-50 active:scale-[0.98] transition text-[#16213e]" title="Saldo" aria-label="Saldo">
                        <x-ic name="wallet" class="w-5 h-5" />
                    </a>

                    @if(auth()->user()->shop)
                        <a href="{{ route('seller.dashboard') }}" class="px-3 py-2.5 rounded-2xl hover:bg-rose-50 active:scale-[0.98] transition text-[#16213e]" title="Toko Saya" aria-label="Toko Saya">
                            <x-ic name="store" class="w-5 h-5" />
                        </a>
                    @else
                        <a href="{{ route('seller.shop.create') }}" class="px-3 py-2.5 rounded-2xl hover:bg-rose-50 active:scale-[0.98] transition inline-flex items-center gap-2 text-sm font-semibold text-[#16213e]" title="Buka Toko" aria-label="Buka Toko">
                            <x-ic name="store" class="w-5 h-5" />
                            <span class="hidden xl:inline">Buka Toko</span>
                        </a>
                    @endif

                    @if(auth()->user()->role === 'seller' && Route::has('seller.live.index'))
                        <a href="{{ route('seller.live.index') }}" class="px-3 py-2.5 rounded-2xl hover:bg-rose-50 active:scale-[0.98] transition text-[#16213e]" title="Live Seller" aria-label="Live Seller">
                            <x-ic name="video" class="w-5 h-5" />
                        </a>
                    @endif

                    <a href="{{ route('account.profile') }}" class="px-3 py-2.5 rounded-2xl hover:bg-rose-50 active:scale-[0.98] transition text-[#16213e]" title="Akun" aria-label="Akun">
                        <x-ic name="user" class="w-5 h-5" />
                    </a>
                @else
                    <a href="{{ route('register') }}" class="hidden lg:inline-flex px-4 py-2.5 rounded-full border border-[#16213e]/15 bg-white text-[#16213e] font-bold hover:bg-slate-50 active:scale-[0.99] transition shadow-sm">
                        Register
                    </a>

                    <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-full bg-[#16213e] text-white font-bold hover:bg-[#0f172f] active:scale-[0.99] transition shadow-sm">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <div class="border-t border-rose-100/70 bg-[linear-gradient(90deg,rgba(255,245,249,1)_0%,rgba(255,255,255,1)_38%,rgba(245,247,255,1)_100%)]">
        <div class="max-w-6xl mx-auto px-4 py-2.5 flex items-center justify-between gap-4 text-sm">
            <div class="flex items-center gap-2 min-w-0">
                <span class="shrink-0 inline-flex items-center rounded-full bg-[#e63e6d] px-3 py-1 text-white font-bold shadow-sm">
                    Promo
                </span>
                <div class="truncate text-slate-600 font-medium">
                    Gratis ongkir* • Pembayaran aman • Chat penjual
                </div>
            </div>

            <div class="hidden md:block text-[#16213e]/70 font-semibold whitespace-nowrap">
                Belanja nyaman & aman
            </div>
        </div>
    </div>
</header>

<main class="max-w-6xl mx-auto px-4 py-6 pb-28">
    @if ($errors->any())
        <div class="mb-4 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm">
            <div class="font-black mb-1">Ada yang perlu diperbaiki:</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="mb-4 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 shadow-sm">
            <div class="font-bold">Berhasil</div>
            <div class="text-sm">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm">
            <div class="font-bold">Gagal</div>
            <div class="text-sm">{{ session('error') }}</div>
        </div>
    @endif

    {{ $slot ?? '' }}
    @yield('content')
</main>

@include('partials.mobile-nav')

<footer class="fixed bottom-0 left-0 right-0 z-40 hidden md:block">
    <div class="border-t border-[#16213e]/10 bg-[#16213e] text-white shadow-[0_-8px_24px_rgba(15,23,42,0.18)]">
        <div class="max-w-6xl mx-auto px-4 py-3">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="flex items-center justify-center rounded-2xl bg-white/10 px-2 py-1 border border-white/10">
                        @if($brandLogoExists)
                            <img src="{{ asset('images/logo.png') }}" alt="Marketiva" class="h-10 w-auto object-contain rounded-lg">
                        @else
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e63e6d] text-white font-black shadow-sm">
                                ma
                            </div>
                        @endif
                    </div>

                    <div class="min-w-0">
                        <div class="text-sm font-black text-white">
                            Market<span class="text-[#ff7da6]">iva</span>
                        </div>
                        <div class="text-xs text-white/65 truncate">Jual Beli Online — Modern, Aman, dan Nyaman</div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-white/70">
                    <span class="inline-flex items-center gap-1"><x-ic name="shield-check" class="w-4 h-4 text-[#ff7da6]" /><span>Garansi</span></span>
                    <span class="inline-flex items-center gap-1"><x-ic name="truck" class="w-4 h-4 text-[#ff7da6]" /><span>Gratis Ongkir*</span></span>
                    <span class="inline-flex items-center gap-1"><x-ic name="credit-card" class="w-4 h-4 text-[#ff7da6]" /><span>Pembayaran Aman</span></span>
                    <span class="hidden md:inline text-white/20">|</span>
                    <a href="#" class="hover:text-white hover:underline">Tentang</a>
                    <a href="#" class="hover:text-white hover:underline">Bantuan</a>
                    <a href="#" class="hover:text-white hover:underline">S&amp;K</a>
                </div>
            </div>

            <div class="mt-2 flex items-center justify-between text-[11px] text-white/45">
                <div>© {{ date('Y') }} Marketiva</div>
                <div class="hidden sm:block">*S&amp;K berlaku</div>
            </div>
        </div>
        <div class="h-[4px] bg-gradient-to-r from-[#ff7da6] via-[#e63e6d] to-[#16213e]"></div>
    </div>
</footer>

<audio id="notifSound" preload="auto">
    <source src="{{ asset('sounds/notification.mp3') }}" type="audio/mpeg">
</audio>

<div id="notifToast"
     class="fixed top-5 right-5 z-[99999] hidden w-[320px] max-w-[calc(100vw-2rem)] rounded-2xl border border-rose-100 bg-white shadow-2xl overflow-hidden">
    <div class="flex items-start gap-3 p-4">
        <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-[#e63e6d]">
            <x-ic name="bell" class="w-5 h-5" />
        </div>

        <div class="flex-1">
            <div id="notifToastTitle" class="font-black text-[#16213e]">Notifikasi Baru</div>
            <div id="notifToastBody" class="mt-1 text-sm text-slate-600">Ada pemberitahuan baru untuk Anda.</div>

            <div class="mt-3 flex items-center gap-2">
                <a href="{{ route('notifications.index') }}"
                   class="inline-flex items-center rounded-xl bg-[#e63e6d] px-3 py-2 text-sm font-semibold text-white hover:bg-[#d83261]">
                    Lihat
                </a>
                <button type="button" id="notifToastClose"
                        class="inline-flex items-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@stack('scripts')

<script>
(function () {
    const notifSound = document.getElementById('notifSound');
    const notifToast = document.getElementById('notifToast');
    const notifToastTitle = document.getElementById('notifToastTitle');
    const notifToastBody = document.getElementById('notifToastBody');
    const notifToastClose = document.getElementById('notifToastClose');

    const cartBadge = document.getElementById('cartBadge');
    const notifBadge = document.getElementById('notifBadge');
    const msgBadge = document.getElementById('msgBadge');

    const enableRealtimeCounters = @json(trim($__env->yieldContent('enableRealtimeCounters')) === '1');
    const headerCountsUrl = @auth @json(route('realtime.header-counts')) @else null @endauth;
    const sseUrl = @auth @json(route('realtime.stream')) @else null @endauth;

    let toastTimer = null;
    let audioPrimed = false;
    let headerPollTimer = null;
    let eventSource = null;
    let lastNotifCount = 0;

    function primeAudioSilently() {
        if (!notifSound || audioPrimed) return;

        notifSound.muted = true;
        const promise = notifSound.play();

        if (promise !== undefined) {
            promise.then(() => {
                notifSound.pause();
                notifSound.currentTime = 0;
                notifSound.muted = false;
                audioPrimed = true;
            }).catch(() => {
                notifSound.muted = false;
            });
        } else {
            notifSound.muted = false;
        }
    }

    function playNotifSound() {
        if (!notifSound) return;
        notifSound.currentTime = 0;
        const promise = notifSound.play();
        if (promise !== undefined) promise.catch(() => {});
    }

    function showNotifToast(title, message) {
        if (!notifToast) return;

        if (notifToastTitle) notifToastTitle.textContent = title || 'Notifikasi Baru';
        if (notifToastBody) notifToastBody.textContent = message || 'Ada pemberitahuan baru untuk Anda.';

        notifToast.classList.remove('hidden');
        notifToast.classList.add('block');
        notifToast.style.opacity = '0';
        notifToast.style.transform = 'translateY(-8px)';
        notifToast.style.transition = 'opacity .2s ease, transform .2s ease';

        requestAnimationFrame(() => {
            notifToast.style.opacity = '1';
            notifToast.style.transform = 'translateY(0)';
        });

        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(hideNotifToast, 4500);
    }

    function hideNotifToast() {
        if (!notifToast) return;
        notifToast.style.opacity = '0';
        notifToast.style.transform = 'translateY(-8px)';
        setTimeout(() => {
            notifToast.classList.add('hidden');
            notifToast.classList.remove('block');
        }, 200);
    }

    function updateBadge(el, count) {
        if (!el) return;
        const num = Number(count || 0);

        if (!Number.isFinite(num) || num <= 0) {
            el.textContent = '0';
            el.classList.add('hidden');
            return;
        }

        el.textContent = num > 99 ? '99+' : String(num);
        el.classList.remove('hidden');
    }

    function applyCounters(data, showIncreaseFeedback = false) {
        const notifCount = Number(data.unread_notifications ?? 0);
        const msgCount = Number(data.unread_messages ?? 0);
        const cartCount = Number(data.cart_count ?? 0);

        if (showIncreaseFeedback && notifCount > lastNotifCount) {
            const diff = notifCount - lastNotifCount;
            showNotifToast(
                'Notifikasi Baru',
                diff > 1 ? `Ada ${diff} notifikasi baru untuk Anda.` : 'Ada notifikasi baru untuk Anda.'
            );
            playNotifSound();
        }

        lastNotifCount = notifCount;

        updateBadge(notifBadge, notifCount);
        updateBadge(msgBadge, msgCount);
        updateBadge(cartBadge, cartCount);

        window.dispatchEvent(new CustomEvent('app:header-counts-updated', {
            detail: {
                unread_notifications: notifCount,
                unread_messages: msgCount,
                cart_count: cartCount,
            },
        }));
    }

    async function fetchHeaderCounts(showIncreaseFeedback = false) {
        if (!headerCountsUrl || document.hidden) return;

        try {
            const res = await fetch(headerCountsUrl, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
            });

            if (!res.ok) return;
            const data = await res.json();
            applyCounters(data, showIncreaseFeedback);
        } catch (_) {
        }
    }

    function startHeaderPolling() {
        if (headerPollTimer || !headerCountsUrl) return;

        headerPollTimer = window.setInterval(() => {
            fetchHeaderCounts(true);
        }, 20000);
    }

    function stopHeaderPolling() {
        if (!headerPollTimer) return;
        clearInterval(headerPollTimer);
        headerPollTimer = null;
    }

    function connectSSE() {
        if (!sseUrl || eventSource) return;

        try {
            eventSource = new EventSource(sseUrl, { withCredentials: true });
        } catch (_) {
            startHeaderPolling();
            return;
        }

        eventSource.addEventListener('counters', (e) => {
            try {
                const data = JSON.parse(e.data);
                applyCounters(data, true);
            } catch (_) {
            }
        });

        eventSource.addEventListener('bye', () => {
            if (eventSource) {
                eventSource.close();
                eventSource = null;
            }
        });

        eventSource.onerror = () => {
            if (eventSource) {
                eventSource.close();
                eventSource = null;
            }
            startHeaderPolling();
        };
    }

    function disconnectSSE() {
        if (!eventSource) return;
        eventSource.close();
        eventSource = null;
    }

    if (notifToastClose) {
        notifToastClose.addEventListener('click', hideNotifToast);
    }

    document.addEventListener('pointerdown', primeAudioSilently, { once: true, passive: true });

    const bar = document.getElementById('topLoader');
    function startBar() {
        if (!bar) return;
        bar.style.width = '30%';
        setTimeout(() => bar.style.width = '60%', 200);
        setTimeout(() => bar.style.width = '85%', 600);
    }
    function doneBar() {
        if (!bar) return;
        bar.style.width = '100%';
        setTimeout(() => bar.style.width = '0%', 250);
    }

    const grid = document.getElementById('productGrid');
    const skel = document.getElementById('productSkeleton');

    function showSkeleton() {
        if (!grid || !skel) return;
        document.body.classList.add('page-loading');
        grid.classList.add('hidden');
        skel.classList.remove('hidden');
    }
    function hideSkeleton() {
        if (!grid || !skel) return;
        document.body.classList.remove('page-loading');
        skel.classList.add('hidden');
        grid.classList.remove('hidden');
    }

    const conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    if (conn && (conn.effectiveType === '2g' || conn.effectiveType === 'slow-2g' || conn.saveData)) {
        showSkeleton();
        window.addEventListener('load', () => setTimeout(hideSkeleton, 250));
    }

    document.addEventListener('click', (e) => {
        const a = e.target.closest('a');
        if (!a) return;
        const href = a.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
        if (a.getAttribute('target') === '_blank') return;

        startBar();
        showSkeleton();
    });

    document.addEventListener('submit', () => {
        startBar();
        showSkeleton();
    });

    window.addEventListener('load', () => {
        doneBar();
        hideSkeleton();

        @auth
        fetchHeaderCounts(false);
        if (enableRealtimeCounters) {
            setTimeout(connectSSE, 500);
        } else {
            startHeaderPolling();
        }
        @endauth
    });

    window.addEventListener('pageshow', (e) => {
        doneBar();
        if (e.persisted) hideSkeleton();
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stopHeaderPolling();
            disconnectSSE();
            return;
        }

        @auth
        fetchHeaderCounts(false);
        if (enableRealtimeCounters) {
            connectSSE();
        } else {
            startHeaderPolling();
        }
        @endauth
    });

    function pad(n) {
        return String(n).padStart(2, '0');
    }

    function tickFlash() {
        document.querySelectorAll('[data-fs-ends]').forEach((el) => {
            const ends = el.getAttribute('data-fs-ends');
            const t = Date.parse(ends);
            if (!t) return;

            const now = Date.now();
            let diff = Math.max(0, Math.floor((t - now) / 1000));

            const h = Math.floor(diff / 3600);
            diff -= h * 3600;
            const m = Math.floor(diff / 60);
            const s = diff - (m * 60);

            const hh = (h > 99 ? 99 : h);
            const timer = el.querySelector('.fs-timer');
            if (timer) timer.textContent = `${pad(hh)}:${pad(m)}:${pad(s)}`;
        });
    }
    tickFlash();
    setInterval(tickFlash, 1000);
})();
</script>
</body>
</html>