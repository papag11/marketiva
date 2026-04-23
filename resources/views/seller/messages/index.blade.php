@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                    Pesan Masuk
                </div>

                <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                    Chat Dengan Pembeli
                </h1>

                <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                    Balas pertanyaan pembeli dengan cepat untuk meningkatkan penjualan.
                </p>
            </div>
        </div>
    </section>

    {{-- Conversations --}}
    <div class="rounded-[30px] border border-slate-200 bg-white shadow-sm overflow-hidden">
        @forelse($conversations as $c)
            @php
                $name = $c->user->name ?? 'Pembeli';
                $initial = strtoupper(mb_substr($name, 0, 1));
                $preview = $c->latestMessage?->body ?? 'Belum ada pesan';
                $time = optional($c->last_message_at)->diffForHumans();
                $unread = $c->unread_count ?? null;
            @endphp

            <a href="{{ route('seller.messages.show', $c) }}" 
               class="block border-b border-slate-100 p-5 transition hover:bg-slate-50 last:border-b-0">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-[22px] border border-rose-100 bg-rose-50 text-lg font-black text-[#e63e6d]">
                        {{ $initial }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <div class="truncate text-base font-black text-[#16213e]">{{ $name }}</div>
                                <div class="mt-1 truncate text-sm text-slate-600">{{ $preview }}</div>
                            </div>

                            <div class="flex shrink-0 flex-col items-end gap-2">
                                <div class="whitespace-nowrap text-xs text-slate-400">{{ $time }}</div>
                                @if(!is_null($unread) && (int)$unread > 0)
                                    <div class="flex min-w-[24px] h-6 items-center justify-center rounded-full bg-[#e63e6d] px-2 text-xs font-black text-white">
                                        {{ (int)$unread > 99 ? '99+' : (int)$unread }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="shrink-0 text-slate-300">
                        <x-ic name="chevron-right" class="h-5 w-5" />
                    </div>
                </div>
            </a>
        @empty
            <div class="p-8 text-center md:p-12">
                <x-ui.empty 
                    title="Belum ada pesan" 
                    message="Pesan dari pembeli akan muncul di sini.">
                </x-ui.empty>
            </div>
        @endforelse
    </div>

    @if($conversations->hasPages())
        <div class="flex justify-center">
            {{ $conversations->links() }}
        </div>
    @endif
</div>
@endsection