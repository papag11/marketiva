@extends('layouts.market')

@section('content')
<div class="space-y-6">

  {{-- Hero --}}
  <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_34%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

    <div class="relative px-5 py-6 md:px-7 md:py-7">
      <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-2xl">
          <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
            Akun Marketiva
          </div>

          <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
            Halo, {{ $user->name }}
          </h1>

          <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
            Kelola profil, pantau pesanan, lihat notifikasi, simpan alamat, dan akses fitur seller dari satu halaman yang lebih rapi.
          </p>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:w-[360px]">
          <div class="rounded-[24px] border border-rose-100 bg-[linear-gradient(180deg,#fff7fa_0%,#ffffff_100%)] p-4 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wide text-[#e63e6d]">Status Akun</div>
            <div class="mt-2 text-lg font-black text-[#16213e]">
              {{ $user->shop ? 'Seller Aktif' : 'Customer' }}
            </div>
          </div>

          <div class="rounded-[24px] border border-slate-200 bg-[#16213e] p-4 text-white shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wide text-white/70">Notifikasi</div>
            <div class="mt-2 text-lg font-black">
              {{ $unreadNotif > 99 ? '99+' : $unreadNotif }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

    {{-- Sidebar --}}
    <aside class="lg:col-span-4 xl:col-span-3">
      <div class="space-y-4">

        <div class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm">
          <div class="flex items-center gap-4">
            <div class="flex h-14 w-14 items-center justify-center rounded-[20px] border border-rose-100 bg-rose-50">
              <x-ic name="user" class="h-7 w-7 text-[#e63e6d]" />
            </div>

            <div class="min-w-0">
              <div class="truncate text-lg font-black text-[#16213e]">{{ $user->name }}</div>
              <div class="truncate text-sm text-slate-500">{{ $user->email }}</div>
            </div>
          </div>

          <div class="mt-4 grid grid-cols-2 gap-3">
            <div class="rounded-2xl border border-rose-100 bg-[linear-gradient(180deg,#fff8fb_0%,#ffffff_100%)] px-3 py-3">
              <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Role</div>
              <div class="mt-1 text-sm font-black text-[#16213e]">
                {{ $user->shop ? 'Seller' : 'Customer' }}
              </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3">
              <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Notif</div>
              <div class="mt-1 text-sm font-black text-[#16213e]">
                {{ $unreadNotif > 99 ? '99+' : $unreadNotif }}
              </div>
            </div>
          </div>
        </div>

        <div class="rounded-[28px] border border-slate-200 bg-white p-4 shadow-sm">
          <div class="mb-3 text-sm font-black uppercase tracking-[0.16em] text-slate-400">
            Menu Akun
          </div>

          <div class="space-y-1.5">
            <a href="{{ route('account.profile', ['tab'=>'orders']) }}"
               class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold transition {{ $tab==='orders' ? 'bg-[#16213e] text-white shadow-sm' : 'text-slate-700 hover:bg-rose-50' }}">
              <x-ic name="receipt" class="h-5 w-5 {{ $tab==='orders' ? 'text-white' : 'text-[#e63e6d]' }}" />
              <span>Pesanan Saya</span>
            </a>

            <a href="{{ route('notifications.index') }}"
               class="flex items-center justify-between rounded-2xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50">
              <span class="flex items-center gap-3">
                <x-ic name="bell" class="h-5 w-5 text-[#e63e6d]" />
                <span>Notifikasi</span>
              </span>
              @if($unreadNotif>0)
                <span class="rounded-full bg-[#e63e6d] px-2 py-0.5 text-[11px] font-black text-white">
                  {{ $unreadNotif > 99 ? '99+' : $unreadNotif }}
                </span>
              @endif
            </a>

            <a href="{{ route('account.addresses.index') }}"
               class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50">
              <x-ic name="map-pin" class="h-5 w-5 text-[#e63e6d]" />
              <span>Alamat</span>
            </a>

            <a href="{{ route('messages.index') }}"
               class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50">
              <x-ic name="messages-square" class="h-5 w-5 text-[#e63e6d]" />
              <span>Pesan</span>
            </a>

            <a href="{{ route('followings.index') }}"
               class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50">
              <x-ic name="store" class="h-5 w-5 text-[#e63e6d]" />
              <span>Toko Diikuti</span>
            </a>

            <a href="{{ route('disputes.index') }}"
               class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50">
              <x-ic name="rotate-ccw" class="h-5 w-5 text-[#e63e6d]" />
              <span>Pengembalian / Dispute</span>
            </a>

            @if($user->shop)
              <a href="{{ route('seller.shop.edit') }}"
                 class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50">
                <x-ic name="store" class="h-5 w-5 text-[#e63e6d]" />
                <span>Edit Toko Anda</span>
              </a>
            @else
              <a href="{{ route('seller.shop.create') }}"
                 class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50">
                <x-ic name="store" class="h-5 w-5 text-[#e63e6d]" />
                <span>Buka Toko</span>
              </a>
            @endif
          </div>
        </div>

        @if($user->isSeller())
          <div class="rounded-[28px] border border-slate-200 bg-white p-4 shadow-sm">
            <div class="mb-3 text-sm font-black uppercase tracking-[0.16em] text-slate-400">
              Seller
            </div>

            <div class="space-y-1.5">
              <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50">
                <x-ic name="layout-dashboard" class="h-5 w-5 text-[#e63e6d]" />
                <span>Dashboard Seller</span>
              </a>

              <a href="{{ route('seller.messages.index') }}" class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50">
                <x-ic name="inbox" class="h-5 w-5 text-[#e63e6d]" />
                <span>Inbox Seller</span>
              </a>

              <a href="{{ route('seller.orders.index') }}" class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50">
                <x-ic name="package" class="h-5 w-5 text-[#e63e6d]" />
                <span>Pesanan Masuk</span>
              </a>

              <a href="{{ route('seller.payouts.index') }}" class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50">
                <x-ic name="wallet" class="h-5 w-5 text-[#e63e6d]" />
                <span>Payout</span>
              </a>
            </div>
          </div>
        @endif

        @if($user->isAdmin())
          <div class="rounded-[28px] border border-slate-200 bg-white p-4 shadow-sm">
            <div class="mb-3 text-sm font-black uppercase tracking-[0.16em] text-slate-400">
              Admin
            </div>

            <div class="space-y-1.5">
              <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50">
                <x-ic name="shield" class="h-5 w-5 text-[#e63e6d]" />
                <span>Admin Dashboard</span>
              </a>

              <a href="{{ route('admin.payments.index') }}" class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50">
                <x-ic name="credit-card" class="h-5 w-5 text-[#e63e6d]" />
                <span>Verifikasi Pembayaran</span>
              </a>

              <a href="{{ route('admin.products.moderation.index') }}" class="flex items-center gap-3 rounded-2xl px-3 py-3 text-sm font-semibold text-slate-700 transition hover:bg-rose-50">
                <x-ic name="badge-check" class="h-5 w-5 text-[#e63e6d]" />
                <span>Moderasi Produk</span>
              </a>
            </div>
          </div>
        @endif

        <div class="rounded-[28px] border border-rose-100 bg-[linear-gradient(180deg,#fff8fb_0%,#ffffff_100%)] p-4 shadow-sm">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-3 text-sm font-black text-white transition hover:bg-[#d83261]">
              <x-ic name="log-out" class="h-5 w-5" />
              <span>Logout</span>
            </button>
          </form>
        </div>
      </div>
    </aside>

    {{-- Content --}}
    <section class="lg:col-span-8 xl:col-span-9">
      <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
          <div>
            <div class="text-xl font-black text-[#16213e]">Pesanan Saya</div>
            <div class="mt-1 text-sm text-slate-500">Pantau status pesanan dan cari transaksi dengan lebih mudah.</div>
          </div>

          <form method="GET" action="{{ route('account.profile') }}" class="w-full lg:max-w-md">
            <input type="hidden" name="tab" value="orders">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                <x-ic name="search" class="h-5 w-5" />
              </span>
              <input
                name="q"
                value="{{ $q }}"
                class="w-full rounded-2xl border border-slate-200 bg-white py-3 pl-10 pr-24 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                placeholder="Cari penjual, no pesanan, atau produk"
              >
              <button class="absolute right-1.5 top-1/2 -translate-y-1/2 rounded-xl bg-[#16213e] px-4 py-2 text-sm font-bold text-white hover:bg-[#0f172f]">
                Cari
              </button>
            </div>
          </form>
        </div>

        @php
          $tabs = [
              'all' => 'Semua',
              'unpaid' => 'Belum Bayar',
              'packed' => 'Dikemas',
              'shipped' => 'Dikirim',
              'done' => 'Selesai',
              'cancelled' => 'Dibatalkan',
              'returns' => 'Pengembalian',
          ];
        @endphp

        <div class="mt-5 flex flex-wrap gap-2">
          @foreach($tabs as $key => $label)
            <a href="{{ route('account.profile', ['tab'=>'orders','status'=>$key,'q'=>$q]) }}"
               class="inline-flex items-center gap-2 rounded-2xl border px-3 py-2 text-sm font-semibold transition {{ $status===$key ? 'border-[#e63e6d] bg-[#e63e6d] text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-rose-50 hover:border-rose-200' }}">
              <span>{{ $label }}</span>
              <span class="rounded-full px-2 py-0.5 text-[11px] font-black {{ $status===$key ? 'bg-white/15 text-white' : 'bg-slate-100 text-slate-500' }}">
                {{ $counts[$key] ?? 0 }}
              </span>
            </a>
          @endforeach
        </div>
      </div>

      <div class="mt-4 space-y-3">
        @forelse($orders as $o)
          <a href="{{ route('orders.show', $o) }}"
             class="block rounded-[26px] border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-rose-200 hover:bg-slate-50">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
              <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                  <div class="text-base font-black text-[#16213e] truncate">{{ $o->shop->name }}</div>
                  <span class="rounded-full bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-[#e63e6d] border border-rose-100">
                    {{ strtoupper($o->status) }}
                  </span>
                </div>

                <div class="mt-1 text-sm text-slate-500">
                  No Pesanan:
                  <span class="font-semibold text-slate-700">{{ $o->order_no }}</span>
                </div>
              </div>

              <div class="shrink-0 text-left sm:text-right">
                <div class="text-xs font-semibold uppercase tracking-wide text-slate-400">Total</div>
                <div class="mt-1 text-lg font-black text-[#16213e]">
                  Rp {{ number_format($o->grand_total,0,',','.') }}
                </div>
              </div>
            </div>
          </a>
        @empty
          <div class="rounded-[26px] border border-slate-200 bg-white p-6 shadow-sm">
            <x-ui.empty title="Belum ada pesanan" message="Pesanan kamu akan muncul di sini setelah transaksi dibuat." />
          </div>
        @endforelse
      </div>

      <div class="mt-4">
        {{ $orders->links() }}
      </div>
    </section>
  </div>
</div>
@endsection