@extends('layouts.market')

@section('content')
@php
    $totalStreams = method_exists($streams, 'total') ? $streams->total() : $streams->count();
    $liveCount = $streams->where('status', 'live')->count();
    $scheduledCount = $streams->where('status', 'scheduled')->count();
    $endedCount = $streams->where('status', 'ended')->count();
@endphp

<div class="space-y-6">

    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Seller Live
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Live Streaming Seller
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                        Kelola sesi live toko kamu, mulai siaran, atur jadwal, dan pantau status setiap live dari halaman yang lebih rapi.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('seller.dashboard') }}"
                       class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        <x-ic name="layout-dashboard" class="h-5 w-5 text-[#16213e]" />
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('seller.live.create') }}"
                       class="inline-flex items-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.20)]">
                        <x-ic name="plus" class="h-5 w-5" />
                        <span>Buat Live Baru</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Total Live</div>
            <div class="mt-2 text-3xl font-black text-[#16213e]">{{ $totalStreams }}</div>
        </div>

        <div class="rounded-[26px] border border-rose-100 bg-[linear-gradient(180deg,#fff8fb_0%,#ffffff_100%)] p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Sedang Live</div>
            <div class="mt-2 text-3xl font-black text-[#e63e6d]">{{ $liveCount }}</div>
        </div>

        <div class="rounded-[26px] border border-amber-200 bg-[linear-gradient(180deg,#fffaf2_0%,#ffffff_100%)] p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Terjadwal</div>
            <div class="mt-2 text-3xl font-black text-amber-600">{{ $scheduledCount }}</div>
        </div>

        <div class="rounded-[26px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-500">Berakhir</div>
            <div class="mt-2 text-3xl font-black text-[#16213e]">{{ $endedCount }}</div>
        </div>
    </section>

    <section class="overflow-hidden rounded-[30px] border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4 md:px-6">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-xl font-black text-[#16213e]">Daftar Live</h2>
                    <p class="text-sm text-slate-500">Klik salah satu sesi live untuk membuka halaman host dan mengelola siaran.</p>
                </div>

                <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-bold text-slate-500">
                    Halaman {{ method_exists($streams, 'currentPage') ? $streams->currentPage() : 1 }}
                </div>
            </div>
        </div>

        @if($streams->count())
            <div class="divide-y divide-slate-100">
                @foreach($streams as $live)
                    @php
                        $statusClasses = match($live->status) {
                            'live' => 'bg-rose-50 text-rose-700 border-rose-200',
                            'scheduled' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'ended' => 'bg-slate-100 text-slate-600 border-slate-200',
                            default => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                    @endphp

                    <a href="{{ route('seller.live.show', $live) }}"
                       class="block p-4 transition hover:bg-slate-50 md:p-5">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <div class="line-clamp-2 text-lg font-black text-[#16213e]">
                                        {{ $live->title }}
                                    </div>

                                    <span class="inline-flex items-center rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $statusClasses }}">
                                        {{ strtoupper($live->status) }}
                                    </span>
                                </div>

                                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3">
                                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Jadwal</div>
                                        <div class="mt-1 text-sm font-black text-[#16213e]">
                                            {{ $live->scheduled_at ? $live->scheduled_at->format('d M Y H:i') : 'Tidak dijadwalkan' }}
                                        </div>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3">
                                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Viewer</div>
                                        <div class="mt-1 text-sm font-black text-[#16213e]">
                                            {{ number_format($live->viewer_count ?? 0,0,',','.') }}
                                        </div>
                                    </div>

                                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-3 py-3">
                                        <div class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Like</div>
                                        <div class="mt-1 text-sm font-black text-[#e63e6d]">
                                            {{ number_format($live->like_count ?? 0,0,',','.') }}
                                        </div>
                                    </div>
                                </div>

                                @if($live->description)
                                    <div class="mt-3 line-clamp-2 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600">
                                        {{ $live->description }}
                                    </div>
                                @endif
                            </div>

                            <div class="shrink-0">
                                <span class="inline-flex items-center gap-2 rounded-2xl bg-[#16213e] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#0f172f]">
                                    <span>Buka Host</span>
                                    <x-ic name="chevron-right" class="h-4 w-4" />
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="p-6 md:p-8">
                <x-ui.empty title="Belum ada sesi live" message="Buat live pertama kamu untuk mulai berjualan secara interaktif ke pembeli.">
                    <x-slot:action>
                        <a href="{{ route('seller.live.create') }}"
                           class="inline-flex items-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#d83261]">
                            <x-ic name="plus" class="h-5 w-5" />
                            <span>Buat Live Baru</span>
                        </a>
                    </x-slot:action>
                </x-ui.empty>
            </div>
        @endif
    </section>

    <div>
        {{ $streams->links() }}
    </div>

</div>
@endsection