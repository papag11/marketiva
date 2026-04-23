@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Notifikasi
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Update Terbaru
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                        Pantau semua aktivitas terkait pesanan, chat, dan update penting lainnya.
                    </p>
                </div>

                <div class="sm:w-auto">
                    <form method="POST" action="{{ route('notifications.read_all') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50 sm:w-auto">
                            <x-ic name="check-check" class="h-5 w-5" />
                            <span>Tandai Semua Dibaca</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Notifications List --}}
    <div class="rounded-[30px] border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div id="notifList" class="divide-y divide-slate-100">
            @forelse($notifications as $n)
                @php
                    $data = $n->data;
                    $title = $data['title'] ?? 'Notifikasi';
                    $msg = $data['message'] ?? '';
                    $url = $data['url'] ?? null;
                    $isUnread = !$n->read_at;
                @endphp
                
                <div class="relative p-5 transition {{ $isUnread ? 'bg-rose-50/50' : 'bg-white hover:bg-slate-50' }}" 
                     data-nid="{{ $n->id }}">
                    {{-- Unread indicator --}}
                    @if($isUnread)
                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-[#e63e6d] rounded-r-full"></div>
                    @endif

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start gap-3">
                                {{-- Icon --}}
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-[20px] border border-rose-100 bg-rose-50 text-[#e63e6d]">
                                    <x-ic name="bell" class="h-6 w-6" />
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <div class="text-base font-black text-[#16213e]">
                                            {{ $title }}
                                        </div>
                                        @if($isUnread)
                                            <span class="inline-flex items-center rounded-full bg-[#e63e6d] px-2 py-0.5 text-[10px] font-black text-white">
                                                BARU
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <div class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                                        {{ $msg }}
                                    </div>
                                    
                                    <div class="mt-3 flex items-center gap-2 text-xs text-slate-400">
                                        <x-ic name="clock" class="h-3 w-3" />
                                        <span>{{ $n->created_at->format('d M Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex shrink-0 gap-2 sm:flex-col">
                            @if($url)
                                <a href="{{ $url }}" 
                                   class="inline-flex flex-1 items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#d83261] sm:flex-none">
                                    <x-ic name="arrow-right" class="h-4 w-4" />
                                    <span>Lihat</span>
                                </a>
                            @endif
                            
                            @if($isUnread)
                                <form method="POST" action="{{ route('notifications.read', $n->id) }}" class="flex-1 sm:flex-none">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                                        <x-ic name="check" class="h-4 w-4" />
                                        <span>Tandai</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div id="notifEmpty" class="p-8 text-center md:p-12">
                    <x-ui.empty 
                        title="Belum ada notifikasi" 
                        message="Notifikasi akan muncul setelah ada aktivitas di akun Anda.">
                    </x-ui.empty>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Pagination --}}
    @if($notifications->hasPages())
        <div class="flex justify-center">
            {{ $notifications->links() }}
        </div>
    @endif
</div>

@auth
<script>
(function(){
    const list = document.getElementById('notifList');
    const empty = document.getElementById('notifEmpty');
    const userId = @json(auth()->id());

    if(!window.Echo || !userId || !list) return;

    window.Echo.private(`App.Models.User.${userId}`)
        .notification((notification) => {
            if(empty) {
                empty.remove();
            }

            const data = notification;
            const title = data.title || 'Notifikasi';
            const msg = data.message || '';
            const url = data.url || null;

            const notifHTML = `
                <div class="relative p-5 transition bg-rose-50/50" data-nid="new">
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-[#e63e6d] rounded-r-full"></div>
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start gap-3">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-[20px] border border-rose-100 bg-rose-50 text-[#e63e6d]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-2">
                                        <div class="text-base font-black text-[#16213e]">${title}</div>
                                        <span class="inline-flex items-center rounded-full bg-[#e63e6d] px-2 py-0.5 text-[10px] font-black text-white">BARU</span>
                                    </div>
                                    <div class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">${msg}</div>
                                    <div class="mt-3 flex items-center gap-2 text-xs text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Baru saja</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ${url ? `
                            <div class="flex shrink-0 gap-2 sm:flex-col">
                                <a href="${url}" class="inline-flex flex-1 items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#d83261] sm:flex-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                    <span>Lihat</span>
                                </a>
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;

            list.insertAdjacentHTML('afterbegin', notifHTML);
        });
})();
</script>
@endauth
@endsection