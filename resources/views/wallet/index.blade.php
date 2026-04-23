@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                    Wallet
                </div>

                <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                    Saldo Marketiva
                </h1>

                <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                    Refund dan penyesuaian saldo masuk ke sini. Kamu bisa gunakan saldo ini untuk checkout berikutnya.
                </p>
            </div>
        </div>
    </section>

    {{-- Balance Card --}}
    <div class="rounded-[30px] border border-slate-200 bg-white p-6 shadow-sm md:p-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 lg:items-center">
            <div>
                <div class="flex items-center gap-2 text-sm font-bold uppercase tracking-wide text-slate-500">
                    <x-ic name="wallet" class="h-5 w-5" />
                    <span>Saldo Tersedia</span>
                </div>
                <div class="mt-3 text-4xl font-black text-[#16213e] md:text-5xl">
                    Rp {{ number_format((int)($wallet->balance ?? 0), 0, ',', '.') }}
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-[#e63e6d]">
                        <x-ic name="info" class="h-5 w-5" />
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-700">Catatan Penting</div>
                        <div class="mt-1 text-sm leading-relaxed text-slate-600">
                            Saldo ini berasal dari refund (dispute/cancel setelah bayar) dan bisa digunakan untuk checkout.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Transaction History --}}
    <div class="rounded-[30px] border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
            <div class="text-lg font-black text-[#16213e]">Riwayat Transaksi</div>
            <div class="mt-1 text-sm text-slate-600">
                Semua aktivitas saldo akan tercatat di sini.
            </div>
        </div>

        <div class="divide-y divide-slate-100">
            @if($wallet)
                @forelse($transactions as $t)
                    <div class="p-5">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start gap-3">
                                    {{-- Icon --}}
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-[20px] border {{ $t->amount >= 0 ? 'border-emerald-100 bg-emerald-50 text-emerald-700' : 'border-rose-100 bg-rose-50 text-rose-700' }}">
                                        <x-ic name="{{ $t->amount >= 0 ? 'arrow-down-left' : 'arrow-up-right' }}" class="h-6 w-6" />
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <div class="text-base font-black text-[#16213e]">
                                            {{ $t->type === 'refund_credit' ? 'Refund' : ucfirst(str_replace('_',' ', $t->type)) }}
                                        </div>
                                        
                                        <div class="mt-1 text-sm text-slate-600">
                                            @if($t->order_id)
                                                Order: <span class="font-mono font-semibold">{{ $t->meta['order_no'] ?? ('#'.$t->order_id) }}</span>
                                            @else
                                                {{ $t->meta['note'] ?? 'Tidak ada catatan' }}
                                            @endif
                                        </div>
                                        
                                        <div class="mt-2 flex items-center gap-2 text-xs text-slate-400">
                                            <x-ic name="clock" class="h-3 w-3" />
                                            <span>{{ $t->created_at->format('d M Y H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Amount --}}
                            <div class="shrink-0 text-right">
                                <div class="inline-flex items-center gap-1 rounded-2xl border px-4 py-2.5 text-lg font-black {{ $t->amount >= 0 ? 'border-emerald-100 bg-emerald-50 text-emerald-700' : 'border-rose-100 bg-rose-50 text-rose-700' }}">
                                    <span>{{ $t->amount >= 0 ? '+' : '-' }}</span>
                                    <span>Rp {{ number_format(abs((int)$t->amount), 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center md:p-12">
                        <x-ui.empty 
                            title="Belum ada transaksi" 
                            message="Transaksi saldo akan muncul setelah ada refund atau aktivitas lainnya.">
                        </x-ui.empty>
                    </div>
                @endforelse
            @else
                <div class="p-8 text-center md:p-12">
                    <x-ui.empty 
                        title="Wallet belum aktif" 
                        message="Wallet kamu akan dibuat otomatis saat ada refund pertama.">
                    </x-ui.empty>
                </div>
            @endif
        </div>
    </div>

    {{-- Pagination --}}
    @if($wallet && $transactions->hasPages())
        <div class="flex justify-center">
            {{ $transactions->links() }}
        </div>
    @endif
</div>
@endsection