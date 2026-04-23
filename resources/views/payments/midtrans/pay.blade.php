<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6 p-4">
        <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-100 bg-rose-50 px-3 py-1 text-xs font-black uppercase tracking-[0.16em] text-[#e63e6d]">
                        Pembayaran
                    </div>
                    
                    <h1 class="mt-3 text-2xl font-black text-[#16213e]">Bayar Pesanan</h1>
                    
                    <p class="mt-2 text-sm text-slate-600">
                        {{ $order->order_no }} • Total: <span class="font-black text-[#16213e]">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                    </p>
                </div>
                
                <a href="{{ route('orders.show', $order) }}" 
                   class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    <x-ic name="eye" class="h-4 w-4" />
                    <span>Lihat Detail</span>
                </a>
            </div>

            @if($order->expires_at)
                <div class="mt-5 rounded-2xl border border-rose-100 bg-rose-50 p-4">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-rose-100 text-[#e63e6d]">
                            <x-ic name="clock" class="h-5 w-5" />
                        </div>
                        <div class="flex-1">
                            <div class="text-sm font-bold text-rose-900">Batas Waktu Pembayaran</div>
                            <div class="mt-1 text-sm text-rose-700">
                                <span id="expires_at" data-expires="{{ $order->expires_at->toIso8601String() }}">{{ $order->expires_at->format('d M Y H:i') }}</span>
                                <span class="ml-2 font-mono font-bold" id="countdown"></span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="mt-6 space-y-4">
                <button id="payBtn" 
                        class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-6 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                    <x-ic name="credit-card" class="h-5 w-5" />
                    <span>Bayar Sekarang</span>
                </button>
                
                <div class="rounded-2xl border border-blue-200 bg-blue-50 p-4">
                    <div class="flex items-start gap-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                            <x-ic name="info" class="h-4 w-4" />
                        </div>
                        <div class="text-xs text-blue-900">
                            <span class="font-bold">Metode Pembayaran:</span> Virtual Account (VA), QRIS, e-Wallet (tergantung yang tersedia di Midtrans)
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php($snapUrl = config('ilmishop.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js')
    <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
    <script>
        (function(){
            const token = @json($order->snap_token);
            const btn = document.getElementById('payBtn');
            if(btn){
                btn.addEventListener('click', function(){
                    if(window.snap && token){
                        window.snap.pay(token, {
                            onSuccess: function(){ window.location.href = @json(route('orders.show', $order)); },
                            onPending: function(){ window.location.href = @json(route('orders.show', $order)); },
                            onError: function(){ alert('Pembayaran gagal. Silakan coba lagi.'); },
                            onClose: function(){ /* user closed popup */ },
                        });
                    }
                });
            }

            // countdown
            const el = document.getElementById('expires_at');
            const cd = document.getElementById('countdown');
            if(el && cd){
                const expires = new Date(el.dataset.expires);
                const tick = () => {
                    const now = new Date();
                    const diff = expires - now;
                    if(diff <= 0){
                        cd.textContent = '(expired)';
                        return;
                    }
                    const s = Math.floor(diff/1000);
                    const hh = String(Math.floor(s/3600)).padStart(2,'0');
                    const mm = String(Math.floor((s%3600)/60)).padStart(2,'0');
                    const ss = String(s%60).padStart(2,'0');
                    cd.textContent = `(${hh}:${mm}:${ss})`;
                    requestAnimationFrame(()=>setTimeout(tick, 500));
                };
                tick();
            }
        })();
    </script>
</x-app-layout>