@php
    $route = request()->route() ? request()->route()->getName() : null;
    $is = fn($name) => $route === $name;
    $user = auth()->user();
    $hasShop = $user && $user->shop;
@endphp

<nav class="fixed bottom-0 left-0 right-0 z-50 border-t border-rose-100/80 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/88 shadow-[0_-10px_30px_rgba(15,23,42,0.08)] md:hidden">
    <div class="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#16213e] via-[#e63e6d] to-[#ff7da6]"></div>

    <div class="max-w-6xl mx-auto px-3 pt-2 pb-[calc(0.55rem+env(safe-area-inset-bottom))]">
        <div class="grid grid-cols-5 gap-1">
            <a href="{{ route('home') }}"
               class="group flex flex-col items-center justify-center gap-1 rounded-2xl py-2.5 transition {{ $is('home') ? 'bg-rose-50 text-[#e63e6d]' : 'text-slate-500 hover:bg-rose-50/70 hover:text-[#16213e]' }}">
                <span class="flex h-9 w-9 items-center justify-center rounded-2xl transition {{ $is('home') ? 'bg-[#e63e6d] text-white shadow-[0_10px_20px_rgba(230,62,109,0.25)]' : 'bg-white border border-slate-200 text-[#16213e] group-hover:border-rose-100' }}">
                    <x-ic name="home" class="w-5 h-5" />
                </span>
                <span class="text-[11px] font-bold leading-none">Home</span>
            </a>

            @auth
                <a href="{{ route('cart.index') }}"
                   class="group flex flex-col items-center justify-center gap-1 rounded-2xl py-2.5 transition {{ str_starts_with((string)$route,'cart.') ? 'bg-rose-50 text-[#e63e6d]' : 'text-slate-500 hover:bg-rose-50/70 hover:text-[#16213e]' }}">
                    <span class="relative flex h-9 w-9 items-center justify-center rounded-2xl transition {{ str_starts_with((string)$route,'cart.') ? 'bg-[#e63e6d] text-white shadow-[0_10px_20px_rgba(230,62,109,0.25)]' : 'bg-white border border-slate-200 text-[#16213e] group-hover:border-rose-100' }}">
                        <x-ic name="shopping-cart" class="w-5 h-5" />
                        <span id="bottomCartBadge" class="hidden absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#16213e] text-white text-[10px] font-black items-center justify-center">0</span>
                    </span>
                    <span class="text-[11px] font-bold leading-none">Keranjang</span>
                </a>

                <a href="{{ route('orders.mine') }}"
                   class="group flex flex-col items-center justify-center gap-1 rounded-2xl py-2.5 transition {{ str_starts_with((string)$route,'orders.') ? 'bg-rose-50 text-[#e63e6d]' : 'text-slate-500 hover:bg-rose-50/70 hover:text-[#16213e]' }}">
                    <span class="flex h-9 w-9 items-center justify-center rounded-2xl transition {{ str_starts_with((string)$route,'orders.') ? 'bg-[#e63e6d] text-white shadow-[0_10px_20px_rgba(230,62,109,0.25)]' : 'bg-white border border-slate-200 text-[#16213e] group-hover:border-rose-100' }}">
                        <x-ic name="package" class="w-5 h-5" />
                    </span>
                    <span class="text-[11px] font-bold leading-none">Pesanan</span>
                </a>

                @if($hasShop)
                    <a href="{{ route('seller.dashboard') }}"
                       class="group flex flex-col items-center justify-center gap-1 rounded-2xl py-2.5 transition {{ str_starts_with((string)$route,'seller.') ? 'bg-[#16213e] text-white' : 'text-slate-500 hover:bg-rose-50/70 hover:text-[#16213e]' }}">
                        <span class="flex h-9 w-9 items-center justify-center rounded-2xl transition {{ str_starts_with((string)$route,'seller.') ? 'bg-white text-[#16213e] shadow-[0_10px_20px_rgba(15,23,42,0.20)]' : 'bg-white border border-slate-200 text-[#16213e] group-hover:border-rose-100' }}">
                            <x-ic name="store" class="w-5 h-5" />
                        </span>
                        <span class="text-[11px] font-bold leading-none">Toko</span>
                    </a>
                @else
                    <a href="{{ route('seller.shop.create') }}"
                       class="group flex flex-col items-center justify-center gap-1 rounded-2xl py-2.5 transition {{ str_starts_with((string)$route,'seller.shop.') ? 'bg-[#16213e] text-white' : 'text-slate-500 hover:bg-rose-50/70 hover:text-[#16213e]' }}">
                        <span class="flex h-9 w-9 items-center justify-center rounded-2xl transition {{ str_starts_with((string)$route,'seller.shop.') ? 'bg-white text-[#16213e] shadow-[0_10px_20px_rgba(15,23,42,0.20)]' : 'bg-white border border-slate-200 text-[#16213e] group-hover:border-rose-100' }}">
                            <x-ic name="store" class="w-5 h-5" />
                        </span>
                        <span class="text-[11px] font-bold leading-none">Toko</span>
                    </a>
                @endif

                <a href="{{ route('account.profile') }}"
                   class="group flex flex-col items-center justify-center gap-1 rounded-2xl py-2.5 transition {{ str_starts_with((string)$route,'account.') ? 'bg-rose-50 text-[#e63e6d]' : 'text-slate-500 hover:bg-rose-50/70 hover:text-[#16213e]' }}">
                    <span class="relative flex h-9 w-9 items-center justify-center rounded-2xl transition {{ str_starts_with((string)$route,'account.') ? 'bg-[#e63e6d] text-white shadow-[0_10px_20px_rgba(230,62,109,0.25)]' : 'bg-white border border-slate-200 text-[#16213e] group-hover:border-rose-100' }}">
                        <x-ic name="user" class="w-5 h-5" />
                        <span id="bottomNotifDot" class="hidden absolute -top-1 -right-1 h-3 w-3 rounded-full bg-[#e63e6d] border-2 border-white"></span>
                    </span>
                    <span class="text-[11px] font-bold leading-none">Akun</span>
                </a>
            @else
                <a href="{{ route('cart.index') }}"
                   class="group flex flex-col items-center justify-center gap-1 rounded-2xl py-2.5 transition {{ str_starts_with((string)$route,'cart.') ? 'bg-rose-50 text-[#e63e6d]' : 'text-slate-500 hover:bg-rose-50/70 hover:text-[#16213e]' }}">
                    <span class="flex h-9 w-9 items-center justify-center rounded-2xl transition {{ str_starts_with((string)$route,'cart.') ? 'bg-[#e63e6d] text-white shadow-[0_10px_20px_rgba(230,62,109,0.25)]' : 'bg-white border border-slate-200 text-[#16213e] group-hover:border-rose-100' }}">
                        <x-ic name="shopping-cart" class="w-5 h-5" />
                    </span>
                    <span class="text-[11px] font-bold leading-none">Keranjang</span>
                </a>

                <a href="{{ route('live.index') }}"
                   class="group flex flex-col items-center justify-center gap-1 rounded-2xl py-2.5 transition {{ str_starts_with((string)$route,'live.') ? 'bg-rose-50 text-[#e63e6d]' : 'text-slate-500 hover:bg-rose-50/70 hover:text-[#16213e]' }}">
                    <span class="flex h-9 w-9 items-center justify-center rounded-2xl transition {{ str_starts_with((string)$route,'live.') ? 'bg-[#e63e6d] text-white shadow-[0_10px_20px_rgba(230,62,109,0.25)]' : 'bg-white border border-slate-200 text-[#16213e] group-hover:border-rose-100' }}">
                        <x-ic name="video" class="w-5 h-5" />
                    </span>
                    <span class="text-[11px] font-bold leading-none">Live</span>
                </a>

                <a href="{{ route('register') }}"
                   class="group flex flex-col items-center justify-center gap-1 rounded-2xl py-2.5 transition {{ $is('register') ? 'bg-[#16213e] text-white' : 'text-slate-500 hover:bg-rose-50/70 hover:text-[#16213e]' }}">
                    <span class="flex h-9 w-9 items-center justify-center rounded-2xl transition {{ $is('register') ? 'bg-white text-[#16213e] shadow-[0_10px_20px_rgba(15,23,42,0.20)]' : 'bg-white border border-slate-200 text-[#16213e] group-hover:border-rose-100' }}">
                        <x-ic name="user-plus" class="w-5 h-5" />
                    </span>
                    <span class="text-[11px] font-bold leading-none">Daftar</span>
                </a>

                <a href="{{ route('login') }}"
                   class="group flex flex-col items-center justify-center gap-1 rounded-2xl py-2.5 transition {{ $is('login') ? 'bg-rose-50 text-[#e63e6d]' : 'text-slate-500 hover:bg-rose-50/70 hover:text-[#16213e]' }}">
                    <span class="flex h-9 w-9 items-center justify-center rounded-2xl transition {{ $is('login') ? 'bg-[#e63e6d] text-white shadow-[0_10px_20px_rgba(230,62,109,0.25)]' : 'bg-white border border-slate-200 text-[#16213e] group-hover:border-rose-100' }}">
                        <x-ic name="user" class="w-5 h-5" />
                    </span>
                    <span class="text-[11px] font-bold leading-none">Login</span>
                </a>
            @endauth
        </div>
    </div>
</nav>

<script>
(function () {
    const desktopCart = document.getElementById('cartBadge');
    const desktopNotif = document.getElementById('notifBadge');
    const bottomCart = document.getElementById('bottomCartBadge');
    const bottomNotifDot = document.getElementById('bottomNotifDot');

    function syncBottomCart() {
        if (!desktopCart || !bottomCart) return;

        const isHidden = desktopCart.classList.contains('hidden');
        if (isHidden) {
            bottomCart.classList.add('hidden');
            bottomCart.classList.remove('flex');
            bottomCart.textContent = '0';
            return;
        }

        bottomCart.textContent = desktopCart.textContent || '0';
        bottomCart.classList.remove('hidden');
        bottomCart.classList.add('flex');
    }

    function syncBottomNotif() {
        if (!desktopNotif || !bottomNotifDot) return;

        const isHidden = desktopNotif.classList.contains('hidden');
        if (isHidden) {
            bottomNotifDot.classList.add('hidden');
            return;
        }

        bottomNotifDot.classList.remove('hidden');
    }

    function syncAll() {
        syncBottomCart();
        syncBottomNotif();
    }

    syncAll();
    window.addEventListener('app:header-counts-updated', syncAll);

    const observer = new MutationObserver(syncAll);
    if (desktopCart) observer.observe(desktopCart, { attributes: true, childList: true, subtree: true });
    if (desktopNotif) observer.observe(desktopNotif, { attributes: true, childList: true, subtree: true });
})();
</script>