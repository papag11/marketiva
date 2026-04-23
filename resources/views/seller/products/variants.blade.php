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
                        Varian Advanced
                    </div>

                    <h1 class="mt-3 text-2xl font-black tracking-tight text-[#16213e] md:text-3xl">
                        Kelola Varian Produk
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        {{ $product->name }}
                    </p>
                    
                    <p class="mt-1 text-xs text-slate-500">
                        Contoh opsi: Warna (Merah, Hitam) + Ukuran (S, M, L). Sistem akan generate kombinasi otomatis.
                    </p>
                </div>

                <div class="sm:w-auto">
                    <a href="{{ route('seller.products.index') }}" 
                       class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        <x-ic name="arrow-left" class="h-4 w-4" />
                        <span>Kembali</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Variant Generator --}}
    <div class="rounded-[30px] border border-slate-200 bg-white p-5 shadow-sm md:p-7">
        <div class="mb-5 flex items-center gap-2 text-lg font-black text-[#16213e]">
            <x-ic name="layers" class="h-6 w-6 text-[#e63e6d]" />
            <span>Generator Varian</span>
        </div>

        <form method="POST" action="{{ route('seller.products.variants.generate', $product) }}" id="variantGeneratorForm" class="space-y-6">
            @csrf

            <div id="optionRows" class="space-y-4">
                <div class="grid grid-cols-1 gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-4 option-row md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">Nama Opsi</label>
                        <input name="options[0][name]" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                               placeholder="Warna" 
                               required>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">Nilai Opsi (pisahkan koma)</label>
                        <input name="options[0][values]" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                               placeholder="Merah, Hitam" 
                               required>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-4 option-row md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">Nama Opsi</label>
                        <input name="options[1][name]" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                               placeholder="Ukuran">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">Nilai Opsi (pisahkan koma)</label>
                        <input name="options[1][values]" 
                               class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                               placeholder="S, M, L">
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="button" 
                        id="addOptionBtn" 
                        class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    <x-ic name="plus" class="h-4 w-4" />
                    <span>Tambah Opsi</span>
                </button>
                
                <button type="button" 
                        id="generateBtn" 
                        class="inline-flex items-center gap-2 rounded-2xl bg-[#16213e] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#0f172f]">
                    <x-ic name="zap" class="h-4 w-4" />
                    <span>Generate Kombinasi</span>
                </button>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-200">
                <table class="min-w-full text-sm" id="variantTable">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="p-4 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Kombinasi</th>
                            <th class="p-4 text-left text-xs font-bold uppercase tracking-wide text-slate-500">SKU</th>
                            <th class="p-4 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Harga</th>
                            <th class="p-4 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Stok</th>
                        </tr>
                    </thead>
                    <tbody id="variantRows" class="divide-y divide-slate-100 bg-white">
                        <tr>
                            <td colspan="4" class="p-6 text-center text-sm text-slate-500">Klik "Generate Kombinasi" untuk membuat varian otomatis.</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-[#e63e6d] px-6 py-3 text-sm font-black text-white transition hover:bg-[#d83261] shadow-[0_10px_24px_rgba(230,62,109,0.18)]">
                <x-ic name="save" class="h-5 w-5" />
                <span>Simpan Kombinasi Varian</span>
            </button>
        </form>
    </div>

    {{-- Active Variants --}}
    <div class="rounded-[30px] border border-slate-200 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
            <div class="text-lg font-black text-[#16213e]">Kombinasi Aktif Saat Ini</div>
            <div class="mt-1 text-sm text-slate-600">Varian yang sedang aktif untuk produk ini.</div>
        </div>
        
        <div class="divide-y divide-slate-100">
            @forelse($variants as $v)
                <div class="p-5">
                    <div class="text-base font-black text-[#16213e]">{{ $v->name }}</div>
                    <div class="mt-2 text-sm text-slate-600">
                        SKU: <span class="font-bold">{{ $v->sku ?: '-' }}</span> | 
                        Harga: <span class="font-bold">{{ $v->price ? 'Rp '.number_format($v->price,0,',','.') : 'Harga utama produk' }}</span> | 
                        Stok: <span class="font-bold">{{ $v->stock }}</span>
                    </div>
                    @if($v->items->count())
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach($v->items as $item)
                                <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-bold text-slate-700">
                                    {{ $item->option?->name }}: {{ $item->value }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-8 text-center">
                    <x-ui.empty 
                        title="Belum ada varian" 
                        message="Generate varian baru menggunakan form di atas.">
                    </x-ui.empty>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const optionRows = document.getElementById('optionRows');
    const addOptionBtn = document.getElementById('addOptionBtn');
    const generateBtn = document.getElementById('generateBtn');
    const variantRows = document.getElementById('variantRows');

    const getOptions = () => {
        const rows = [...optionRows.querySelectorAll('.option-row')];
        return rows.map((row, index) => {
            const name = row.querySelector(`input[name="options[${index}][name]"]`)?.value?.trim();
            const valuesRaw = row.querySelector(`input[name="options[${index}][values]"]`)?.value || '';
            const values = valuesRaw.split(',').map(v => v.trim()).filter(Boolean);
            return { name, values };
        }).filter(opt => opt.name && opt.values.length);
    };

    const cartesian = (arrays) => arrays.reduce((acc, curr) => acc.flatMap(a => curr.map(c => [...a, c])), [[]]);

    const renderVariantRows = () => {
        const options = getOptions();
        if (!options.length) {
            variantRows.innerHTML = '<tr><td colspan="4" class="p-6 text-center text-sm text-slate-500">Isi minimal 1 opsi varian.</td></tr>';
            return;
        }

        const valueArrays = options.map(o => o.values.map(v => ({ option: o.name, value: v })));
        const combos = cartesian(valueArrays);

        variantRows.innerHTML = '';
        combos.forEach((combo, idx) => {
            const comboName = combo.map(x => x.value).join(' / ');
            const itemsHidden = combo.map((item, itemIdx) => `
                <input type="hidden" name="variants[${idx}][items][${itemIdx}][option]" value="${item.option}">
                <input type="hidden" name="variants[${idx}][items][${itemIdx}][value]" value="${item.value}">
            `).join('');

            const row = document.createElement('tr');
            row.className = 'hover:bg-slate-50';
            row.innerHTML = `
                <td class="p-4">
                    <div class="font-bold text-[#16213e]">${comboName}</div>
                    <input type="hidden" name="variants[${idx}][name]" value="${comboName}">
                    ${itemsHidden}
                </td>
                <td class="p-4"><input name="variants[${idx}][sku]" class="w-full rounded-xl border-slate-200 px-3 py-2 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" placeholder="Opsional"></td>
                <td class="p-4"><input type="number" min="0" name="variants[${idx}][price]" class="w-full rounded-xl border-slate-200 px-3 py-2 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" placeholder="Ikuti harga produk"></td>
                <td class="p-4"><input type="number" min="0" name="variants[${idx}][stock]" class="w-full rounded-xl border-slate-200 px-3 py-2 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" required></td>
            `;
            variantRows.appendChild(row);
        });
    };

    addOptionBtn.addEventListener('click', () => {
        const idx = optionRows.querySelectorAll('.option-row').length;
        const div = document.createElement('div');
        div.className = 'grid grid-cols-1 gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-4 option-row md:grid-cols-2';
        div.innerHTML = `
            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">Nama Opsi</label>
                <input name="options[${idx}][name]" class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" placeholder="Contoh: Material">
            </div>
            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">Nilai Opsi (pisahkan koma)</label>
                <input name="options[${idx}][values]" class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" placeholder="Cotton, Linen">
            </div>
        `;
        optionRows.appendChild(div);
    });

    generateBtn.addEventListener('click', renderVariantRows);
})();
</script>
@endpush