@extends('layouts.market')

@section('content')
@php
    $totalPayouts = method_exists($payouts, 'total') ? $payouts->total() : $payouts->count();
    $requestedCount = $payouts->where('status', 'requested')->count();
    $approvedCount = $payouts->where('status', 'approved')->count();
    $paidCount = $payouts->where('status', 'paid')->count();
@endphp

<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Seller Payouts
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Payout Seller
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                        Pantau saldo, lihat riwayat pencairan, dan ajukan penarikan dana dengan tampilan yang lebih rapi dan mudah dibaca.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('seller.dashboard') }}"
                       class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        <x-ic name="layout-dashboard" class="h-5 w-5 text-[#16213e]" />
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('seller.payouts.create') }}"
                       class="inline-flex items-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.20)]">
                        <x-ic name="wallet" class="h-5 w-5" />
                        <span>Ajukan Payout</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Financial summary --}}
    <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-sm font-semibold text-slate-500">Total Pendapatan (Settled)</div>
                    <div class="mt-2 text-3xl font-black leading-none text-[#16213e]">
                        Rp {{ number_format($totalEarnings,0,',','.') }}
                    </div>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-[#e63e6d]">
                    <x-ic name="badge-dollar-sign" class="h-6 w-6" />
                </div>
            </div>
            <div class="mt-4 h-1.5 rounded-full bg-slate-100">
                <div class="h-1.5 w-2/3 rounded-full bg-[#e63e6d]"></div>
            </div>
        </div>

        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-sm font-semibold text-slate-500">Total Sudah Dibayar</div>
                    <div class="mt-2 text-3xl font-black leading-none text-[#16213e]">
                        Rp {{ number_format($totalPaidOut,0,',','.') }}
                    </div>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-[#16213e]">
                    <x-ic name="arrow-up-right" class="h-6 w-6" />
                </div>
            </div>
            <div class="mt-4 h-1.5 rounded-full bg-slate-100">
                <div class="h-1.5 w-1/2 rounded-full bg-[#16213e]"></div>
            </div>
        </div>

        <div class="rounded-[26px] border border-rose-100 bg-[linear-gradient(180deg,#fff8fb_0%,#ffffff_100%)] p-5 shadow-sm">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="text-sm font-semibold text-slate-500">Saldo Tersedia</div>
                    <div class="mt-2 text-3xl font-black leading-none text-[#e63e6d]">
                        Rp {{ number_format($balance,0,',','.') }}
                    </div>
                    <div class="mt-2 text-xs font-medium text-slate-500">
                        Minimal penarikan: Rp {{ number_format($min,0,',','.') }}
                    </div>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-[#e63e6d] border border-rose-100">
                    <x-ic name="wallet" class="h-6 w-6" />
                </div>
            </div>
            <div class="mt-4 h-1.5 rounded-full bg-rose-100">
                <div class="h-1.5 w-3/4 rounded-full bg-[#e63e6d]"></div>
            </div>
        </div>
    </section>

    {{-- Payout stats --}}
    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Total Permintaan</div>
            <div class="mt-2 text-3xl font-black text-[#16213e]">{{ $totalPayouts }}</div>
        </div>

        <div class="rounded-[26px] border border-amber-200 bg-[linear-gradient(180deg,#fffaf2_0%,#ffffff_100%)] p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Requested</div>
            <div class="mt-2 text-3xl font-black text-amber-600">{{ $requestedCount }}</div>
        </div>

        <div class="rounded-[26px] border border-sky-200 bg-[linear-gradient(180deg,#f7fbff_0%,#ffffff_100%)] p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Approved</div>
            <div class="mt-2 text-3xl font-black text-sky-600">{{ $approvedCount }}</div>
        </div>

        <div class="rounded-[26px] border border-emerald-200 bg-[linear-gradient(180deg,#f4fff8_0%,#ffffff_100%)] p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Paid</div>
            <div class="mt-2 text-3xl font-black text-emerald-600">{{ $paidCount }}</div>
        </div>
    </section>

    {{-- Payout list --}}
    <section class="overflow-hidden rounded-[30px] border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4 md:px-6">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-xl font-black text-[#16213e]">Riwayat Payout</h2>
                    <p class="text-sm text-slate-500">Pantau seluruh pengajuan payout, status, rekening tujuan, dan catatan admin.</p>
                </div>

                <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-500">
                    Halaman {{ method_exists($payouts, 'currentPage') ? $payouts->currentPage() : 1 }}
                </div>
            </div>
        </div>

        @if($payouts->count())
            <div class="divide-y divide-slate-100">
                @foreach($payouts as $p)
                    @php
                        $statusClasses = match($p->status) {
                            'requested' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'approved' => 'bg-sky-50 text-sky-700 border-sky-200',
                            'paid' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                    @endphp

                    <div class="p-4 md:p-5">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <div class="text-lg font-black text-[#16213e]">
                                        Rp {{ number_format($p->amount,0,',','.') }}
                                    </div>

                                    <span class="inline-flex items-center rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $statusClasses }}">
                                        {{ strtoupper($p->status) }}
                                    </span>
                                </div>

                                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3">
                                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Bank</div>
                                        <div class="mt-1 text-sm font-black text-[#16213e]">
                                            {{ $p->bank_name }}
                                        </div>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3">
                                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">No. Rekening</div>
                                        <div class="mt-1 text-sm font-black text-[#16213e]">
                                            {{ $p->account_number }}
                                        </div>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3">
                                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Atas Nama</div>
                                        <div class="mt-1 text-sm font-black text-[#16213e]">
                                            {{ $p->account_name }}
                                        </div>
                                    </div>
                                </div>

                                @if($p->note)
                                    <div class="mt-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600">
                                        <span class="font-bold text-[#16213e]">Catatan Seller:</span> {{ $p->note }}
                                    </div>
                                @endif

                                @if($p->admin_note)
                                    <div class="mt-3 rounded-2xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                                        <span class="font-bold">Catatan Admin:</span> {{ $p->admin_note }}
                                    </div>
                                @endif
                            </div>

                            <div class="shrink-0 lg:text-right">
                                <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Dibuat</div>
                                <div class="mt-1 text-sm font-black text-[#16213e]">
                                    {{ $p->created_at->format('d M Y') }}
                                </div>
                                <div class="text-xs text-slate-500">
                                    {{ $p->created_at->format('H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-6 md:p-8">
                <x-ui.empty title="Belum ada permintaan payout" message="Riwayat payout seller akan muncul di halaman ini setelah kamu mengajukan pencairan saldo.">
                    <x-slot:action>
                        <a href="{{ route('seller.payouts.create') }}"
                           class="inline-flex items-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#d83261]">
                            <x-ic name="wallet" class="h-5 w-5" />
                            <span>Ajukan Payout</span>
                        </a>
                    </x-slot:action>
                </x-ui.empty>
            </div>
        @endif
    </section>

    <div>
        {{ $payouts->links() }}
    </div>

</div>
@endsection