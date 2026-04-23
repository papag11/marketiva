<x-guest-layout>
    <div class="space-y-6">
        <div class="text-center">
            <div class="mx-auto inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-4 py-2 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d] shadow-sm">
                Buat Akun Baru
            </div>

            <h1 class="mt-4 text-3xl font-black tracking-tight text-[#16213e]">
                Daftar di Market<span class="text-[#e63e6d]">iva</span>
            </h1>

            <p class="mt-2 text-sm leading-6 text-slate-500">
                Buat akun untuk mulai belanja, membuka toko, mengelola pesanan, dan menikmati pengalaman marketplace yang lebih modern.
            </p>
        </div>

        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 shadow-sm">
                <div class="font-bold mb-1">Pendaftaran belum berhasil:</div>
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div class="space-y-2">
                <label for="name" class="text-sm font-bold text-[#16213e]">
                    Nama Lengkap
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.964 0a9 9 0 1 0-11.964 0m11.964 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </span>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        class="w-full rounded-2xl border border-slate-200 bg-white py-3.5 pl-12 pr-4 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                        placeholder="Masukkan nama lengkap"
                    >
                </div>
            </div>

            <div class="space-y-2">
                <label for="email" class="text-sm font-bold text-[#16213e]">
                    Email
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5A2.25 2.25 0 0 1 19.5 19.5h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15A2.25 2.25 0 0 0 2.25 6.75m19.5 0-8.69 5.52a2 2 0 0 1-2.12 0L2.25 6.75" />
                        </svg>
                    </span>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        class="w-full rounded-2xl border border-slate-200 bg-white py-3.5 pl-12 pr-4 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                        placeholder="Masukkan email aktif"
                    >
                </div>
            </div>

            <div class="space-y-2">
                <label for="password" class="text-sm font-bold text-[#16213e]">
                    Password
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V7.875a4.125 4.125 0 1 0-8.25 0V10.5m-.75 0h9A2.25 2.25 0 0 1 18.75 12.75v6A2.25 2.25 0 0 1 16.5 21h-9a2.25 2.25 0 0 1-2.25-2.25v-6A2.25 2.25 0 0 1 7.5 10.5Z" />
                        </svg>
                    </span>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        class="w-full rounded-2xl border border-slate-200 bg-white py-3.5 pl-12 pr-4 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                        placeholder="Buat password"
                    >
                </div>
            </div>

            <div class="space-y-2">
                <label for="password_confirmation" class="text-sm font-bold text-[#16213e]">
                    Konfirmasi Password
                </label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m6 2.25a8.25 8.25 0 1 1-16.5 0 8.25 8.25 0 0 1 16.5 0Z" />
                        </svg>
                    </span>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        class="w-full rounded-2xl border border-slate-200 bg-white py-3.5 pl-12 pr-4 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                        placeholder="Ulangi password"
                    >
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs leading-6 text-slate-500">
                Dengan membuat akun, kamu bisa mulai sebagai <span class="font-bold text-[#16213e]">customer</span>.
                Jika nanti ingin berjualan, kamu bisa langsung <span class="font-bold text-[#e63e6d]">buka toko</span> dari akun yang sama.
            </div>

            <button
                type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-5 py-3.5 text-sm font-black text-white shadow-[0_14px_28px_rgba(230,62,109,0.22)] transition hover:bg-[#d83261] active:scale-[0.99]"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v9A2.25 2.25 0 0 1 15.75 18.75h-9A2.25 2.25 0 0 1 4.5 16.5v-9A2.25 2.25 0 0 1 6.75 5.25h9A2.25 2.25 0 0 1 18 7.5ZM12 8.25v7.5m3.75-3.75h-7.5" />
                </svg>
                Daftar Sekarang
            </button>
        </form>

        <div class="rounded-[24px] border border-rose-100 bg-[linear-gradient(180deg,#fff7fa_0%,#ffffff_100%)] px-4 py-4 text-center shadow-sm">
            <div class="text-sm text-slate-600">
                Sudah punya akun?
            </div>
            <a href="{{ route('login') }}" class="mt-2 inline-flex items-center justify-center rounded-full bg-[#16213e] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#0f172f]">
                Masuk di Sini
            </a>
        </div>
    </div>
</x-guest-layout>