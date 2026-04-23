@extends('layouts.market')

@section('content')
<div class="space-y-6">

    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Detail Dispute
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Dispute #{{ $dispute->id }}
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Order: <span class="font-bold text-[#16213e]">{{ $dispute->order->order_no }}</span>
                    </p>
                </div>

                <div class="sm:w-auto">
                    @php
                        $statusColors = [
                            'pending' => 'border-yellow-100 bg-yellow-50 text-yellow-700',
                            'approved' => 'border-emerald-100 bg-emerald-50 text-emerald-700',
                            'rejected' => 'border-rose-100 bg-rose-50 text-rose-700',
                        ];
                        $color = $statusColors[$dispute->status] ?? 'border-slate-100 bg-slate-50 text-slate-700';
                    @endphp
                    
                    <div class="inline-flex items-center gap-2 rounded-2xl border px-5 py-3 text-sm font-black {{ $color }}">
                        <x-ic name="info" class="h-5 w-5" />
                        <span>{{ ucfirst($dispute->status) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
        <div class="space-y-5">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-bold uppercase tracking-wide text-slate-500">Alasan</div>
                    <div class="mt-2 text-base font-black text-[#16213e]">{{ $dispute->reason }}</div>
                </div>

                <div class="rounded-2xl border border-rose-100 bg-rose-50 p-4">
                    <div class="text-xs font-bold uppercase tracking-wide text-[#e63e6d]">Nominal Diminta</div>
                    <div class="mt-2 text-xl font-black text-[#16213e]">
                        Rp {{ number_format($dispute->requested_amount, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            @if($dispute->description)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <div class="mb-2 text-sm font-bold text-slate-700">Detail Masalah</div>
                    <div class="text-sm leading-relaxed text-slate-600">{{ $dispute->description }}</div>
                </div>
            @endif

            @if($dispute->evidence_paths)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <div class="mb-4 flex items-center gap-2 text-sm font-bold text-slate-700">
                        <x-ic name="image" class="h-5 w-5 text-[#e63e6d]" />
                        <span>Bukti Foto/Video</span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                        @foreach($dispute->evidence_paths as $path)
                            <a href="{{ asset('storage/'.$path) }}" target="_blank" class="group relative block overflow-hidden rounded-2xl border border-slate-200 bg-white">
                                @php($ext = strtolower(pathinfo($path, PATHINFO_EXTENSION)))
                                
                                @if(in_array($ext, ['mp4','mov','webm'], true))
                                    <video class="aspect-square w-full object-cover" src="{{ asset('storage/'.$path) }}" controls></video>
                                @else
                                    <img class="aspect-square w-full object-cover transition group-hover:scale-105" src="{{ asset('storage/'.$path) }}" alt="Bukti">
                                @endif
                                
                                <div class="absolute inset-0 flex items-center justify-center bg-black/50 opacity-0 transition group-hover:opacity-100">
                                    <x-ic name="external-link" class="h-6 w-6 text-white" />
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($dispute->status === 'pending')
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <div class="mb-4 text-sm font-bold text-slate-700">Tanggapan Seller</div>
                    
                    <form method="POST" action="{{ route('seller.disputes.respond', $dispute) }}" class="space-y-4">
                        @csrf
                        
                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">Catatan</label>
                            <textarea name="seller_note" rows="3" class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" placeholder="Jelaskan tanggapan Anda..." required></textarea>
                        </div>

                        <div class="flex flex-col gap-3 sm:flex-row">
                            <button type="submit" name="action" value="approve" class="flex-1 inline-flex items-center justify-center gap-2 rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-700">
                                <x-ic name="check" class="h-4 w-4" />
                                <span>Setujui</span>
                            </button>
                            
                            <button type="submit" name="action" value="reject" class="flex-1 inline-flex items-center justify-center gap-2 rounded-2xl bg-rose-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-rose-700">
                                <x-ic name="x" class="h-4 w-4" />
                                <span>Tolak</span>
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            @if($dispute->seller_note)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <div class="mb-2 flex items-center gap-2 text-sm font-bold text-slate-700">
                        <x-ic name="message-square" class="h-4 w-4 text-[#e63e6d]" />
                        <span>Catatan Seller</span>
                    </div>
                    <div class="text-sm leading-relaxed text-slate-600">{{ $dispute->seller_note }}</div>
                </div>
            @endif

            @if($dispute->admin_note)
                <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5">
                    <div class="mb-2 flex items-center gap-2 text-sm font-bold text-blue-700">
                        <x-ic name="shield" class="h-4 w-4" />
                        <span>Catatan Admin</span>
                    </div>
                    <div class="text-sm leading-relaxed text-blue-900">{{ $dispute->admin_note }}</div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection