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
                        Checkout Marketiva
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Selesaikan Pesananmu
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600 md:text-base">
                        Pilih alamat, atur voucher, tentukan pengiriman, lalu selesaikan pembayaran dengan tampilan checkout yang lebih rapi.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:w-[360px]">
                    <div class="rounded-[24px] border border-rose-100 bg-[linear-gradient(180deg,#fff8fb_0%,#ffffff_100%)] p-4 shadow-sm">
                        <div class="text-xs font-bold uppercase tracking-wide text-[#e63e6d]">Subtotal</div>
                        <div class="mt-2 text-lg font-black text-[#16213e]">
                            Rp {{ number_format($subtotalAll,0,',','.') }}
                        </div>
                    </div>

                    <div class="rounded-[24px] border border-slate-200 bg-[#16213e] p-4 text-white shadow-sm">
                        <div class="text-xs font-bold uppercase tracking-wide text-white/70">Total Akhir</div>
                        <div class="mt-2 text-lg font-black">
                            Rp {{ number_format($grandTotalAll,0,',','.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Address + vouchers --}}
    <section class="grid grid-cols-1 gap-6 xl:grid-cols-12">
        <div class="space-y-6 xl:col-span-8">

            <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                <div class="mb-5">
                    <h2 class="text-xl font-black text-[#16213e]">Alamat Pengiriman</h2>
                    <p class="text-sm text-slate-500">Ongkir akan dihitung berdasarkan alamat yang kamu pilih.</p>
                </div>

                <div class="space-y-3">
                    <select id="address_select" class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]">
                        @foreach($addresses as $a)
                            <option value="{{ $a->id }}" @selected($selectedAddress->id === $a->id)>
                                {{ $a->label }} — {{ $a->recipient_name }} ({{ $a->phone }}) — {{ $a->full_address }}
                            </option>
                        @endforeach
                    </select>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
                        Ongkir dihitung otomatis dari alamat ini. Kelola alamat di menu
                        <a class="font-bold text-[#e63e6d] hover:underline" href="{{ route('account.addresses.index') }}">Alamat</a>.
                    </div>
                </div>
            </div>

            <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                <div class="mb-5">
                    <h2 class="text-xl font-black text-[#16213e]">Voucher</h2>
                    <p class="text-sm text-slate-500">Gunakan voucher platform atau voucher toko jika tersedia.</p>
                </div>

                <form method="GET" action="{{ route('checkout.show') }}" class="space-y-4">
                    <input type="hidden" name="address_id" value="{{ $selectedAddress->id }}">

                    <div>
                        <label class="mb-2 block text-sm font-bold text-[#16213e]">Voucher Platform</label>
                        <div class="flex flex-col gap-2 sm:flex-row">
                            <input
                                name="platform_voucher"
                                value="{{ $platformVoucherCode ?? '' }}"
                                placeholder="Contoh: ILMIHEMAT"
                                class="flex-1 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                            >
                            <button class="rounded-2xl bg-[#16213e] px-5 py-3 text-sm font-bold text-white hover:bg-[#0f172f]">
                                Hitung
                            </button>
                        </div>

                        @if(!empty($platformVoucherError))
                            <div class="mt-2 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                                {{ $platformVoucherError }}
                            </div>
                        @endif
                    </div>

                    <div class="rounded-[24px] border border-slate-200 bg-slate-50 p-4">
                        <div class="text-sm font-black text-[#16213e]">Voucher Toko</div>
                        <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-2">
                            @foreach($shopSummaries as $s)
                                <div class="rounded-2xl border border-slate-200 bg-white p-4">
                                    <div class="text-sm font-black text-[#16213e]">{{ $s['shop']->name }}</div>
                                    <input
                                        class="mt-3 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-[#e63e6d] focus:ring-[#f4bfd0]"
                                        name="shop_voucher[{{ $s['shop']->id }}]"
                                        value="{{ $shopVoucherCodes[$s['shop']->id] ?? '' }}"
                                        placeholder="Kode voucher toko"
                                    >
                                </div>
                            @endforeach
                        </div>

                        @if(!empty($voucherErrors) && count($voucherErrors))
                            <div class="mt-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 space-y-1">
                                @foreach($voucherErrors as $e)
                                    <div>• {{ $e }}</div>
                                @endforeach
                            </div>
                        @endif

                        <div class="mt-3 text-xs text-slate-500">
                            Voucher toko berlaku per toko. Voucher platform dipakai satu kali untuk toko dengan diskon terbesar.
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <aside class="space-y-6 xl:col-span-4">
            <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-xl font-black text-[#16213e]">Ringkasan Awal</h2>

                <div class="mt-5 space-y-3">
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <span class="text-sm font-semibold text-slate-500">Subtotal</span>
                        <span class="text-sm font-black text-[#16213e]">Rp {{ number_format($subtotalAll,0,',','.') }}</span>
                    </div>

                    <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <span class="text-sm font-semibold text-slate-500">Ongkir</span>
                        <span class="text-sm font-black text-[#16213e]">Rp {{ number_format($shippingAll,0,',','.') }}</span>
                    </div>

                    @if(!empty($discountAll) && $discountAll > 0)
                        <div class="flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3">
                            <span class="text-sm font-semibold text-emerald-700">Diskon</span>
                            <span class="text-sm font-black text-emerald-700">- Rp {{ number_format($discountAll,0,',','.') }}</span>
                        </div>
                    @endif

                    <div class="flex items-center justify-between rounded-2xl border border-rose-100 bg-[linear-gradient(180deg,#fff8fb_0%,#ffffff_100%)] px-4 py-3">
                        <span class="text-sm font-semibold text-slate-500">Total</span>
                        <span class="text-base font-black text-[#e63e6d]">Rp {{ number_format($grandTotalAll,0,',','.') }}</span>
                    </div>
                </div>
            </div>
        </aside>
    </section>

    {{-- Main place-order form --}}
    <form method="POST" action="{{ route('checkout.place') }}" class="grid grid-cols-1 gap-6 xl:grid-cols-12">
        @csrf
        <input type="hidden" name="address_id" value="{{ $selectedAddress->id }}" id="address_id_hidden">
        <input type="hidden" name="platform_voucher" value="{{ $platformVoucherCode ?? '' }}">
        @foreach(($shopVoucherCodes ?? []) as $sid => $code)
            <input type="hidden" name="shop_voucher[{{ (int)$sid }}]" value="{{ $code }}">
        @endforeach

        <div class="space-y-6 xl:col-span-8">
            <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                <div class="mb-5">
                    <h2 class="text-xl font-black text-[#16213e]">Metode Pembayaran</h2>
                    <p class="text-sm text-slate-500">Pilih cara pembayaran yang ingin kamu gunakan.</p>
                </div>

                <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                    <label class="cursor-pointer rounded-[24px] border border-slate-200 bg-slate-50 p-4 transition hover:border-rose-200 hover:bg-rose-50/40">
                        <div class="flex items-start gap-3">
                            <input type="radio" name="payment_method" value="cod" checked class="mt-1">
                            <div>
                                <div class="font-black text-[#16213e]">COD</div>
                                <div class="mt-1 text-sm text-slate-500">Bayar saat barang diterima</div>
                            </div>
                        </div>
                    </label>

                    <label class="cursor-pointer rounded-[24px] border border-slate-200 bg-slate-50 p-4 transition hover:border-rose-200 hover:bg-rose-50/40">
                        <div class="flex items-start gap-3">
                            <input type="radio" name="payment_method" value="manual_transfer" class="mt-1">
                            <div>
                                <div class="font-black text-[#16213e]">Transfer Manual</div>
                                <div class="mt-1 text-sm text-slate-500">Upload bukti transfer setelah order dibuat</div>
                            </div>
                        </div>
                    </label>

                    <label class="cursor-pointer rounded-[24px] border border-slate-200 bg-slate-50 p-4 transition hover:border-rose-200 hover:bg-rose-50/40">
                        <div class="flex items-start gap-3">
                            <input type="radio" name="payment_method" value="midtrans" class="mt-1">
                            <div>
                                <div class="font-black text-[#16213e]">Pembayaran Otomatis</div>
                                <div class="mt-1 text-sm text-slate-500">VA / QRIS / e-Wallet</div>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-6">
                <div class="mb-5">
                    <h2 class="text-xl font-black text-[#16213e]">Item Checkout</h2>
                    <p class="text-sm text-slate-500">Item dipisah otomatis per toko dan setiap toko bisa memilih pengiriman sendiri.</p>
                </div>

                <div class="space-y-5">
                    @foreach($shopSummaries as $s)
                        <div class="rounded-[26px] border border-slate-200 bg-slate-50 p-4 md:p-5">
                            <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                                <div>
                                    <div class="text-lg font-black text-[#16213e]">{{ $s['shop']->name }}</div>
                                    <div class="mt-1 text-xs text-slate-500">
                                        Berat: {{ number_format($s['shippingMeta']['total_weight_grams']/1000, 2, ',', '.') }} kg • Tarif: {{ $s['shippingMeta']['rate']->name ?? 'Default' }}
                                    </div>
                                </div>

                                <div class="rounded-full border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-500">
                                    {{ count($s['groupItems']) }} item
                                </div>
                            </div>

                            <div class="mt-4">
                                <div class="text-sm font-black text-[#16213e]">Pilih Pengiriman</div>
                                <div class="mt-3 grid grid-cols-1 gap-3 md:grid-cols-3">
                                    @foreach(($s['shippingOptions'] ?? []) as $opt)
                                        <label class="cursor-pointer rounded-[22px] border border-slate-200 bg-white p-4 transition hover:border-rose-200 hover:bg-rose-50/40">
                                            <div class="flex items-start gap-3">
                                                <input
                                                    type="radio"
                                                    name="shipping_option[{{ $s['shop']->id }}]"
                                                    value="{{ $opt['code'] }}"
                                                    @checked(($s['shippingSelected'] ?? 'regular') === $opt['code'])>
                                                <div class="min-w-0 flex-1">
                                                    <div class="font-black text-[#16213e]">{{ $opt['label'] }}</div>
                                                    <div class="mt-1 text-xs text-slate-500">Estimasi: {{ $opt['etd'] }}</div>
                                                    <div class="mt-2 text-sm font-black text-[#e63e6d]">Rp {{ number_format($opt['fee'],0,',','.') }}</div>
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>

                                <div class="mt-2 text-xs text-slate-500">
                                    * Ringkasan awal memakai opsi default. Saat submit, ongkir akan mengikuti pilihan kamu di toko ini.
                                </div>
                            </div>

                            <div class="mt-4 space-y-3">
                                @foreach($s['groupItems'] as $it)
                                    @php
                                        $flashPriceMap = $flashPriceMap ?? [];
                                        $p = $it->product;
                                        $unit = $flashPriceMap[$p->id] ?? (method_exists($p,'discountedPrice') ? (int)$p->discountedPrice() : (int)$p->price);
                                    @endphp

                                    <div class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm">
                                        <div class="min-w-0">
                                            <div class="truncate font-bold text-[#16213e]">{{ $it->product->name }}</div>
                                            <div class="text-slate-500">× {{ $it->qty }}</div>
                                        </div>
                                        <div class="shrink-0 font-black text-[#16213e]">
                                            Rp {{ number_format($unit * (int)$it->qty,0,',','.') }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4 space-y-2 rounded-[22px] border border-slate-200 bg-white p-4 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Subtotal</span>
                                    <span class="font-bold text-[#16213e]">Rp {{ number_format($s['subtotal'],0,',','.') }}</span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-slate-500">Ongkir</span>
                                    <span class="font-bold text-[#16213e]">Rp {{ number_format($s['shippingFee'],0,',','.') }}</span>
                                </div>

                                @if(!empty($s['discount']) && $s['discount'] > 0)
                                    @if(!empty($s['shippingDiscount']) && $s['shippingDiscount'] > 0)
                                        <div class="flex justify-between">
                                            <span class="text-emerald-700">Diskon Ongkir ({{ $s['voucherApplied'] }})</span>
                                            <span class="font-bold text-emerald-700">- Rp {{ number_format($s['discount'],0,',','.') }}</span>
                                        </div>
                                    @else
                                        <div class="flex justify-between">
                                            <span class="text-emerald-700">Diskon ({{ $s['voucherApplied'] }})</span>
                                            <span class="font-bold text-emerald-700">- Rp {{ number_format($s['discount'],0,',','.') }}</span>
                                        </div>
                                    @endif
                                @endif

                                <div class="border-t border-slate-200 pt-2 flex justify-between">
                                    <span class="font-black text-[#16213e]">Total Toko</span>
                                    <span class="font-black text-[#e63e6d]">Rp {{ number_format($s['grandTotal'],0,',','.') }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <aside class="space-y-4 xl:col-span-4">
            <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-xl font-black text-[#16213e]">Total Pembayaran</h2>
                <p class="mt-1 text-sm text-slate-500">Pastikan semua detail sudah benar sebelum membuat pesanan.</p>

                <div class="mt-5 space-y-3">
                    <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <span class="text-sm font-semibold text-slate-500">Subtotal</span>
                        <span class="text-sm font-black text-[#16213e]">Rp {{ number_format($subtotalAll,0,',','.') }}</span>
                    </div>

                    <div class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <span class="text-sm font-semibold text-slate-500">Ongkir</span>
                        <span class="text-sm font-black text-[#16213e]">Rp {{ number_format($shippingAll,0,',','.') }}</span>
                    </div>

                    @if(!empty($discountAll) && $discountAll > 0)
                        <div class="flex items-center justify-between rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3">
                            <span class="text-sm font-semibold text-emerald-700">Diskon</span>
                            <span class="text-sm font-black text-emerald-700">- Rp {{ number_format($discountAll,0,',','.') }}</span>
                        </div>
                    @endif

                    <div class="flex items-center justify-between rounded-2xl border border-rose-100 bg-[linear-gradient(180deg,#fff8fb_0%,#ffffff_100%)] px-4 py-3">
                        <span class="text-sm font-semibold text-slate-500">Grand Total</span>
                        <span class="text-base font-black text-[#e63e6d]">Rp {{ number_format($grandTotalAll,0,',','.') }}</span>
                    </div>
                </div>

                <div class="mt-6 space-y-3">
                    <button class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-4 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                        <x-ic name="credit-card" class="h-5 w-5" />
                        <span>Buat Pesanan</span>
                    </button>

                    <a href="{{ route('cart.index') }}"
                       class="inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        <x-ic name="shopping-cart" class="h-5 w-5 text-[#16213e]" />
                        <span>Kembali ke Keranjang</span>
                    </a>
                </div>
            </div>
        </aside>
    </form>
</div>

<script>
    const sel = document.getElementById('address_select');
    const hidden = document.getElementById('address_id_hidden');

    if (sel && hidden) {
        sel.addEventListener('change', () => {
            hidden.value = sel.value;
            const url = new URL(window.location.href);
            url.searchParams.set('address_id', sel.value);
            window.location.href = url.toString();
        });
    }
</script>
@endsection