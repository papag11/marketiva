@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Edit Alamat
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Perbarui Alamat
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Ubah detail alamat pengiriman Anda sesuai kebutuhan.
                    </p>
                </div>

                <div class="sm:w-auto">
                    <a href="{{ route('account.addresses.index') }}" 
                       class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        <x-ic name="arrow-left" class="h-4 w-4" />
                        <span>Kembali</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Form --}}
    <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
        <form method="POST" action="{{ route('account.addresses.update', $address) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('account.addresses._form')

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('account.addresses.index') }}" 
                   class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    <x-ic name="x" class="h-4 w-4" />
                    <span>Batal</span>
                </a>
                
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-6 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                    <x-ic name="save" class="h-5 w-5" />
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection