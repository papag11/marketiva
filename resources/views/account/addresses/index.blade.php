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
                        Alamat Saya
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Daftar Alamat Pengiriman
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                        Kelola alamat pengiriman untuk checkout yang lebih cepat dan mudah. Tambahkan atau edit alamat sesuai kebutuhan.
                    </p>
                </div>

                <div class="sm:w-auto">
                    <a href="{{ route('account.addresses.create') }}" 
                       class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-5 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                        <x-ic name="plus" class="h-5 w-5" />
                        <span>Tambah Alamat</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    @if($addresses->isEmpty())
        <div class="rounded-[30px] border border-slate-200 bg-white p-6 shadow-sm md:p-8">
            <x-ui.empty 
                title="Belum ada alamat tersimpan" 
                message="Tambahkan alamat pengiriman untuk checkout yang lebih cepat.">
                <x-slot:action>
                    <a href="{{ route('account.addresses.create') }}"
                       class="inline-flex items-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-3 text-sm font-bold text-white transition hover:bg-[#d83261]">
                        <x-ic name="plus" class="h-5 w-5" />
                        <span>Tambah Alamat</span>
                    </a>
                </x-slot:action>
            </x-ui.empty>
        </div>
    @else
        <div class="space-y-4">
            @foreach($addresses as $a)
                <div class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div class="flex-1 space-y-3">
                            {{-- Label & Default Badge --}}
                            <div class="flex items-center gap-2">
                                <div class="text-lg font-black text-[#16213e]">{{ $a->label }}</div>
                                @if($a->is_default)
                                    <span class="inline-flex items-center rounded-full border border-emerald-100 bg-emerald-50 px-2.5 py-1 text-xs font-bold text-emerald-700">
                                        <x-ic name="check-circle" class="mr-1 h-3 w-3" />
                                        Default
                                    </span>
                                @endif
                            </div>

                            {{-- Recipient Info --}}
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 text-base font-bold text-slate-700">
                                    <x-ic name="user" class="h-4 w-4 text-slate-400" />
                                    <span>{{ $a->recipient_name }}</span>
                                </div>
                                <div class="flex items-center gap-2 text-sm text-slate-600">
                                    <x-ic name="phone" class="h-4 w-4 text-slate-400" />
                                    <span>{{ $a->phone }}</span>
                                </div>
                            </div>

                            {{-- Address --}}
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <div class="mb-2 flex items-center gap-2 text-xs font-bold uppercase tracking-wide text-slate-500">
                                    <x-ic name="map-pin" class="h-4 w-4" />
                                    <span>Alamat Lengkap</span>
                                </div>
                                <div class="text-sm leading-relaxed text-slate-700">
                                    {{ $a->full_address }}
                                    @if($a->detail_address)
                                        <div class="mt-1 text-slate-500">Patokan: {{ $a->detail_address }}</div>
                                    @endif
                                </div>
                                <div class="mt-2 text-xs text-slate-500">
                                    {{ $a->village }} {{ $a->district }}, {{ $a->city }}, {{ $a->province }} {{ $a->postal_code }}
                                </div>
                            </div>

                            {{-- Map Link --}}
                            @if($a->latitude && $a->longitude)
                                <a target="_blank" 
                                   rel="noopener" 
                                   href="https://www.google.com/maps?q={{ $a->latitude }},{{ $a->longitude }}"
                                   class="inline-flex items-center gap-2 text-sm font-bold text-[#e63e6d] transition hover:text-[#d83261]">
                                    <x-ic name="map" class="h-4 w-4" />
                                    <span>Lihat di Google Maps</span>
                                    <x-ic name="external-link" class="h-3 w-3" />
                                </a>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-row gap-3 lg:flex-col lg:w-40">
                            <a href="{{ route('account.addresses.edit', $a) }}" 
                               class="flex-1 inline-flex items-center justify-center gap-2 rounded-2xl bg-[#16213e] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#0f172f] lg:w-full">
                                <x-ic name="edit-2" class="h-4 w-4" />
                                <span>Edit</span>
                            </a>
                            
                            <form method="POST" action="{{ route('account.addresses.destroy', $a) }}" class="flex-1 lg:w-full">
                                @csrf 
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Hapus alamat ini?')"
                                        class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-slate-100 px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-200">
                                    <x-ic name="trash-2" class="h-4 w-4" />
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection