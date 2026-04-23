@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                KYC Seller
            </div>

            <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                Verifikasi Identitas
            </h1>

            <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                Lengkapi data KYC untuk verifikasi sebagai seller terverifikasi.
            </p>
        </div>
    </section>

    {{-- Status Info --}}
    <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
        <div class="flex items-start gap-4">
            @php
                $statusColors = [
                    'pending' => ['bg' => 'bg-yellow-50', 'border' => 'border-yellow-100', 'text' => 'text-yellow-700', 'icon' => 'text-yellow-600'],
                    'approved' => ['bg' => 'bg-emerald-50', 'border' => 'border-emerald-100', 'text' => 'text-emerald-700', 'icon' => 'text-emerald-600'],
                    'rejected' => ['bg' => 'bg-rose-50', 'border' => 'border-rose-100', 'text' => 'text-rose-700', 'icon' => 'text-rose-600'],
                ];
                $colors = $statusColors[$kyc->status] ?? ['bg' => 'bg-slate-50', 'border' => 'border-slate-100', 'text' => 'text-slate-700', 'icon' => 'text-slate-600'];
            @endphp
            
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border {{ $colors['border'] }} {{ $colors['bg'] }} {{ $colors['icon'] }}">
                <x-ic name="shield" class="h-6 w-6" />
            </div>

            <div class="flex-1">
                <div class="text-sm font-bold text-slate-700">Status KYC</div>
                <div class="mt-1 inline-flex items-center rounded-full border px-3 py-1 text-sm font-black {{ $colors['border'] }} {{ $colors['bg'] }} {{ $colors['text'] }}">
                    {{ ucfirst($kyc->status) }}
                </div>
                
                @if($kyc->admin_note)
                    <div class="mt-3 rounded-2xl border border-rose-100 bg-rose-50 p-4">
                        <div class="text-xs font-bold uppercase tracking-wide text-rose-700">Catatan Admin</div>
                        <div class="mt-1 text-sm text-rose-900">{{ $kyc->admin_note }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- KYC Form --}}
    <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
        <form method="POST" action="{{ route('seller.kyc.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- KTP Number --}}
            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Nomor KTP <span class="text-[#e63e6d]">*</span>
                </label>
                <input name="ktp_number" 
                       class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                       value="{{ old('ktp_number', $kyc->ktp_number) }}"
                       placeholder="Masukkan 16 digit nomor KTP"
                       required>
                @error('ktp_number')
                    <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                @enderror
            </div>

            {{-- Images --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                {{-- KTP Image --}}
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <div class="mb-3 flex items-center gap-2 text-sm font-bold text-slate-700">
                        <x-ic name="credit-card" class="h-5 w-5 text-[#e63e6d]" />
                        <span>Foto KTP</span>
                    </div>

                    @if($kyc->ktp_image_path)
                        <div class="mb-4">
                            <img src="{{ asset('storage/'.$kyc->ktp_image_path) }}" 
                                 class="w-full rounded-2xl border border-slate-200 bg-white" 
                                 alt="KTP">
                        </div>
                    @endif

                    <input type="file" 
                           name="ktp_image" 
                           accept="image/*" 
                           class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm file:mr-4 file:rounded-xl file:border-0 file:bg-[#e63e6d] file:px-4 file:py-2 file:text-sm file:font-bold file:text-white hover:file:bg-[#d83261]">
                    
                    <div class="mt-2 text-xs text-slate-500">
                        Upload foto KTP yang jelas dan tidak blur
                    </div>
                    
                    @error('ktp_image')
                        <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Selfie Image --}}
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <div class="mb-3 flex items-center gap-2 text-sm font-bold text-slate-700">
                        <x-ic name="camera" class="h-5 w-5 text-[#e63e6d]" />
                        <span>Selfie + KTP</span>
                    </div>

                    @if($kyc->selfie_image_path)
                        <div class="mb-4">
                            <img src="{{ asset('storage/'.$kyc->selfie_image_path) }}" 
                                 class="w-full rounded-2xl border border-slate-200 bg-white" 
                                 alt="Selfie">
                        </div>
                    @endif

                    <input type="file" 
                           name="selfie_image" 
                           accept="image/*" 
                           class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm file:mr-4 file:rounded-xl file:border-0 file:bg-[#e63e6d] file:px-4 file:py-2 file:text-sm file:font-bold file:text-white hover:file:bg-[#d83261]">
                    
                    <div class="mt-2 text-xs text-slate-500">
                        Selfie sambil memegang KTP dengan jelas
                    </div>
                    
                    @error('selfie_image')
                        <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Info Box --}}
            <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-blue-100 text-blue-700">
                        <x-ic name="info" class="h-5 w-5" />
                    </div>
                    <div>
                        <div class="text-sm font-bold text-blue-900">Tips Verifikasi KYC</div>
                        <ul class="mt-2 space-y-1 text-xs text-blue-800">
                            <li>• Pastikan foto KTP jelas dan tidak blur</li>
                            <li>• Selfie harus menunjukkan wajah dan KTP dengan jelas</li>
                            <li>• Nomor KTP harus sesuai dengan yang ada di foto</li>
                            <li>• Proses verifikasi biasanya 1-3 hari kerja</li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-6 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                <x-ic name="send" class="h-5 w-5" />
                <span>Kirim / Update KYC</span>
            </button>
        </form>
    </div>
</div>
@endsection