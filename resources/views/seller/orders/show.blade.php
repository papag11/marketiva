@extends('layouts.market')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-[30px] border border-rose-100 bg-white shadow-[0_18px_34px_rgba(15,23,42,0.05)]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(230,62,109,0.10),_transparent_35%),radial-gradient(circle_at_bottom_left,_rgba(22,33,62,0.10),_transparent_42%)]"></div>

        <div class="relative px-5 py-6 md:px-7 md:py-7">
            <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                Detail Pesanan
            </div>

            <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                {{ $order->order_no }}
            </h1>

            <p class="mt-2 text-sm leading-6 text-slate-600">
                Status: <span class="font-bold text-[#16213e]">{{ ucfirst($order->status) }}</span>
            </p>
        </div>
    </section>

    {{-- Timeline --}}
    <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
        <x-order-timeline :order="$order" />
    </div>

    {{-- Order Info --}}
    <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
        <div class="space-y-5">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-bold uppercase tracking-wide text-slate-500">Metode Bayar</div>
                    <div class="mt-2 text-base font-black text-[#16213e]">
                        {{ $order->payment_method }}
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="text-xs font-bold uppercase tracking-wide text-slate-500">Pengiriman</div>
                    <div class="mt-2 text-base font-black text-[#16213e]">
                        {{ $order->shipping_courier ? $order->shipping_courier.' ' : '' }}{{ $order->shipping_service ?? '-' }}
                    </div>
                    @if($order->shipping_etd)
                        <div class="mt-1 text-xs text-slate-500">({{ $order->shipping_etd }})</div>
                    @endif
                </div>

                <div class="rounded-2xl border border-rose-100 bg-rose-50 p-4">
                    <div class="text-xs font-bold uppercase tracking-wide text-[#e63e6d]">Total</div>
                    <div class="mt-2 text-base font-black text-[#16213e]">
                        Rp {{ number_format($order->total, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            @if($order->payment_method === 'manual_transfer' && $order->payment_proof_path)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <div class="mb-3 text-sm font-bold text-slate-700">Bukti Transfer</div>
                    <img class="w-full max-w-md rounded-2xl border border-slate-200" 
                         src="{{ asset('storage/'.$order->payment_proof_path) }}" 
                         alt="Bukti transfer">
                </div>
            @endif

            <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                @if($order->paid_at)
                    <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-3">
                        <div class="text-xs font-bold text-emerald-700">Dibayar</div>
                        <div class="mt-1 text-sm font-black text-[#16213e]">{{ $order->paid_at->format('d M Y H:i') }}</div>
                    </div>
                @endif
                @if($order->shipped_at)
                    <div class="rounded-2xl border border-blue-100 bg-blue-50 p-3">
                        <div class="text-xs font-bold text-blue-700">Dikirim</div>
                        <div class="mt-1 text-sm font-black text-[#16213e]">{{ $order->shipped_at->format('d M Y H:i') }}</div>
                    </div>
                @endif
                @if($order->delivered_at)
                    <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-3">
                        <div class="text-xs font-bold text-emerald-700">Sampai</div>
                        <div class="mt-1 text-sm font-black text-[#16213e]">{{ $order->delivered_at->format('d M Y H:i') }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Actions --}}
    @if(in_array($order->status, ['paid','processing'], true))
        <div class="rounded-[30px] border border-rose-100 bg-rose-50 p-5 shadow-sm md:p-7">
            <div class="mb-4 flex items-center gap-2 text-sm font-black text-slate-700">
                <x-ic name="truck" class="h-5 w-5 text-[#e63e6d]" />
                <span>Kirim Pesanan</span>
            </div>

            <form method="POST" action="{{ route('seller.orders.status', $order) }}" class="space-y-4">
                @csrf
                <input type="hidden" name="status" value="shipped" />
                
                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Nomor Resi <span class="text-[#e63e6d]">*</span>
                    </label>
                    <input name="tracking_no" 
                           value="{{ $order->tracking_no }}" 
                           placeholder="Masukkan nomor resi pengiriman"
                           class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                           required>
                </div>

                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-6 py-3 text-sm font-black text-white transition hover:bg-[#d83261]">
                    <x-ic name="send" class="h-5 w-5" />
                    <span>Kirim Pesanan</span>
                </button>

                <div class="text-xs text-slate-600">
                    Setelah dikirim, pembeli bisa melacak resi dan mengonfirmasi "Pesanan Diterima".
                </div>
            </form>
        </div>
    @else
        <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
            <div class="mb-4 text-sm font-black text-slate-700">Update Status Pesanan</div>
            
            <form method="POST" action="{{ route('seller.orders.status', $order) }}" class="grid grid-cols-1 gap-4 md:grid-cols-3">
                @csrf
                <select name="status" 
                        class="rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]">
                    @foreach(['pending','paid','processing','shipped','completed','cancelled'] as $st)
                        <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                
                <input name="tracking_no" 
                       value="{{ $order->tracking_no }}" 
                       placeholder="Resi (opsional)"
                       class="rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]">
                
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-2xl bg-[#16213e] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0f172f]">
                    <x-ic name="refresh-cw" class="h-4 w-4" />
                    <span>Update</span>
                </button>
            </form>
        </div>
    @endif

    @if($order->status === 'shipped' && !$order->delivered_at)
        <div class="rounded-[30px] border border-emerald-100 bg-emerald-50 p-5 shadow-sm md:p-7">
            <form method="POST" action="{{ route('seller.orders.delivered', $order) }}" onsubmit="return confirm('Tandai pesanan sudah sampai (delivered)?');">
                @csrf
                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-emerald-700">
                    <x-ic name="check-circle" class="h-5 w-5" />
                    <span>Tandai Sudah Sampai</span>
                </button>
                <div class="mt-3 text-xs text-slate-600">
                    MVP: tombol ini untuk simulasi status "delivered" sebelum integrasi tracking kurir otomatis.
                </div>
            </form>
        </div>
    @endif
</div>
@endsection