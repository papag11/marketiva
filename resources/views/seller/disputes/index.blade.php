@extends('layouts.market')

@section('content')
<div class="space-y-6">

    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                    Dispute
                </div>

                <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                    Kelola Dispute
                </h1>

                <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                    Tangani dispute dari pembeli dengan cepat dan profesional.
                </p>
            </div>
        </div>
    </section>

    <div class="rounded-[30px] border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="divide-y divide-slate-100">
            @forelse($disputes as $d)
                <a href="{{ route('seller.disputes.show', $d) }}" class="block p-5 transition hover:bg-slate-50">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start gap-3">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-[20px] border border-rose-100 bg-rose-50 text-[#e63e6d]">
                                    <x-ic name="alert-circle" class="h-6 w-6" />
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="text-base font-black text-[#16213e]">
                                        Order: {{ $d->order->order_no }}
                                    </div>
                                    
                                    <div class="mt-1 text-sm text-slate-600">
                                        {{ $d->reason }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex shrink-0 flex-col items-end gap-2">
                            @php
                                $statusColors = [
                                    'pending' => 'border-yellow-100 bg-yellow-50 text-yellow-700',
                                    'approved' => 'border-emerald-100 bg-emerald-50 text-emerald-700',
                                    'rejected' => 'border-rose-100 bg-rose-50 text-rose-700',
                                ];
                                $color = $statusColors[$d->status] ?? 'border-slate-100 bg-slate-50 text-slate-700';
                            @endphp
                            
                            <span class="inline-flex items-center rounded-full border px-3 py-1 text-xs font-bold {{ $color }}">
                                {{ ucfirst($d->status) }}
                            </span>
                            
                            <div class="text-sm font-black text-[#16213e]">
                                Rp {{ number_format($d->requested_amount, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="p-8 text-center md:p-12">
                    <x-ui.empty 
                        title="Belum ada dispute" 
                        message="Dispute dari pembeli akan muncul di sini.">
                    </x-ui.empty>
                </div>
            @endforelse
        </div>
    </div>

    @if($disputes->hasPages())
        <div class="flex justify-center">
            {{ $disputes->links() }}
        </div>
    @endif
</div>
@endsection