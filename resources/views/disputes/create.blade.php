@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                Ajukan Dispute
            </div>

            <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                Dispute / Retur
            </h1>

            <p class="mt-2 text-sm leading-6 text-slate-600">
                Order: <span class="font-bold text-[#16213e]">{{ $order->order_no }}</span>
            </p>
        </div>
    </section>

    {{-- Form --}}
    <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
        <form method="POST" action="{{ route('disputes.store', $order) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Alasan Dispute <span class="text-[#e63e6d]">*</span>
                </label>
                <input name="reason" 
                       class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                       placeholder="Contoh: Barang rusak, tidak sesuai, dll"
                       required>
                @error('reason')
                    <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Detail Lengkap
                </label>
                <textarea name="description" 
                          rows="4" 
                          class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                          placeholder="Jelaskan masalah secara detail untuk mempercepat proses"></textarea>
                @error('description')
                    <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Nominal Refund Diminta (Rp) <span class="text-[#e63e6d]">*</span>
                </label>
                <input type="number" 
                       min="0" 
                       name="requested_amount" 
                       class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                       placeholder="100000"
                       required>
                @error('requested_amount')
                    <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Bukti Foto <span class="text-slate-400">(opsional)</span>
                </label>
                <input type="file" 
                       name="evidences[]" 
                       multiple
                       accept="image/*"
                       class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm file:mr-4 file:rounded-xl file:border-0 file:bg-[#16213e] file:px-4 file:py-2 file:text-sm file:font-bold file:text-white hover:file:bg-[#0f172f]">
                <div class="mt-2 text-xs text-slate-500">
                    Upload bukti foto barang rusak, tidak sesuai, dll. Bisa upload banyak foto.
                </div>
                @error('evidences.*')
                    <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-6 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                <x-ic name="alert-circle" class="h-5 w-5" />
                <span>Kirim Dispute</span>
            </button>
        </form>
    </div>
</div>
@endsection