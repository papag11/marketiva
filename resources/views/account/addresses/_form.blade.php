@php
    $isEdit = isset($address);
    $provinceValue = old('province', $address->province ?? '');
    $cityValue = old('city', $address->city ?? '');
    $districtValue = old('district', $address->district ?? '');
    $villageValue = old('village', $address->village ?? '');
    $latValue = old('latitude', $address->latitude ?? '-6.2000000');
    $lngValue = old('longitude', $address->longitude ?? '106.8166667');
@endphp

{{-- Label & Postal Code --}}
<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div>
        <label class="mb-2 block text-sm font-bold text-slate-700">
            Label Alamat <span class="text-[#e63e6d]">*</span>
        </label>
        <input name="label" 
               value="{{ old('label', $address->label ?? 'Rumah') }}" 
               class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
               placeholder="Rumah, Kantor, dll"
               required>
        @error('label')
            <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
        @enderror
    </div>
    
    <div>
        <label class="mb-2 block text-sm font-bold text-slate-700">
            Kode Pos
        </label>
        <input name="postal_code" 
               value="{{ old('postal_code', $address->postal_code ?? '') }}" 
               class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
               placeholder="Contoh: 40123">
        @error('postal_code')
            <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
        @enderror
    </div>
</div>

{{-- Recipient Info --}}
<div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
    <div class="mb-4 flex items-center gap-2 text-sm font-black text-slate-700">
        <x-ic name="user" class="h-5 w-5 text-[#e63e6d]" />
        <span>Informasi Penerima</span>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700">
                Nama Penerima <span class="text-[#e63e6d]">*</span>
            </label>
            <input name="recipient_name" 
                   value="{{ old('recipient_name', $address->recipient_name ?? '') }}" 
                   class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                   required>
            @error('recipient_name')
                <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
            @enderror
        </div>
        
        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700">
                No. HP <span class="text-[#e63e6d]">*</span>
            </label>
            <input name="phone" 
                   value="{{ old('phone', $address->phone ?? '') }}" 
                   class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                   placeholder="08xx-xxxx-xxxx"
                   required>
            @error('phone')
                <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

{{-- Regional Selection --}}
<div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
    <div class="mb-4 flex items-center gap-2 text-sm font-black text-slate-700">
        <x-ic name="map-pin" class="h-5 w-5 text-[#e63e6d]" />
        <span>Wilayah</span>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700">
                Provinsi <span class="text-[#e63e6d]">*</span>
            </label>
            <select id="provinceSelect" 
                    name="province" 
                    class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                    required>
                <option value="">Pilih Provinsi</option>
            </select>
            @error('province')
                <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
            @enderror
        </div>
        
        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700">
                Kota/Kabupaten <span class="text-[#e63e6d]">*</span>
            </label>
            <select id="citySelect" 
                    name="city" 
                    class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                    required 
                    disabled>
                <option value="">Pilih Kota/Kabupaten</option>
            </select>
            @error('city')
                <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
            @enderror
        </div>
        
        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700">
                Kecamatan <span class="text-[#e63e6d]">*</span>
            </label>
            <select id="districtSelect" 
                    name="district" 
                    class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                    required 
                    disabled>
                <option value="">Pilih Kecamatan</option>
            </select>
            @error('district')
                <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
            @enderror
        </div>
        
        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700">
                Kelurahan <span class="text-[#e63e6d]">*</span>
            </label>
            <select id="villageSelect" 
                    name="village" 
                    class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                    required 
                    disabled>
                <option value="">Pilih Kelurahan</option>
            </select>
            @error('village')
                <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

{{-- Address Details --}}
<div>
    <label class="mb-2 block text-sm font-bold text-slate-700">
        Alamat Lengkap <span class="text-[#e63e6d]">*</span>
    </label>
    <textarea name="full_address" 
              rows="3" 
              class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
              placeholder="Nama jalan, nomor rumah, RT/RW, dll"
              required>{{ old('full_address', $address->full_address ?? '') }}</textarea>
    @error('full_address')
        <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
    @enderror
</div>

<div>
    <label class="mb-2 block text-sm font-bold text-slate-700">
        Detail Alamat (Patokan)
    </label>
    <textarea name="detail_address" 
              rows="2" 
              class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
              placeholder="Contoh: Rumah warna hijau, dekat masjid, gang kiri">{{ old('detail_address', $address->detail_address ?? '') }}</textarea>
    @error('detail_address')
        <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
    @enderror
</div>

{{-- Map & Coordinates --}}
<div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
    <div class="mb-4 flex items-center gap-2 text-sm font-black text-slate-700">
        <x-ic name="map" class="h-5 w-5 text-[#e63e6d]" />
        <span>Koordinat Lokasi</span>
    </div>

    <div class="mb-4 grid grid-cols-1 gap-4 md:grid-cols-2">
        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700">
                Latitude <span class="text-[#e63e6d]">*</span>
            </label>
            <input id="latInput" 
                   name="latitude" 
                   value="{{ $latValue }}" 
                   class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                   required 
                   readonly>
            @error('latitude')
                <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
            @enderror
        </div>
        
        <div>
            <label class="mb-2 block text-sm font-bold text-slate-700">
                Longitude <span class="text-[#e63e6d]">*</span>
            </label>
            <input id="lngInput" 
                   name="longitude" 
                   value="{{ $lngValue }}" 
                   class="w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                   required 
                   readonly>
            @error('longitude')
                <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-4">
        <label class="mb-2 block text-sm font-bold text-slate-700">
            Cari Lokasi
        </label>
        <div class="flex gap-2">
            <input id="mapSearchInput" 
                   class="flex-1 rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
                   placeholder="Cari alamat/lokasi...">
            <button type="button" 
                    id="mapSearchButton" 
                    class="inline-flex items-center gap-2 rounded-2xl bg-[#16213e] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0f172f]">
                <x-ic name="search" class="h-4 w-4" />
                <span class="hidden sm:inline">Cari</span>
            </button>
        </div>
        <div class="mt-2 text-xs text-slate-500">
            Klik lokasi pada peta atau drag marker untuk memperbarui koordinat.
        </div>
    </div>

    <div id="addressMap" 
         class="h-80 overflow-hidden rounded-2xl border border-slate-200 shadow-sm"></div>
</div>

{{-- Optional Fields --}}
<div>
    <label class="mb-2 block text-sm font-bold text-slate-700">
        RajaOngkir City ID <span class="text-slate-400">(opsional)</span>
    </label>
    <input name="rajaongkir_city_id" 
           value="{{ old('rajaongkir_city_id', $address->rajaongkir_city_id ?? '') }}" 
           class="w-full rounded-2xl border-slate-200 px-4 py-3 text-sm focus:border-[#e63e6d] focus:ring-[#f4bfd0]" 
           placeholder="contoh: 39">
    <div class="mt-2 text-xs text-slate-500">
        Biarkan kosong jika ongkir menggunakan skema demo shipping rate internal.
    </div>
    @error('rajaongkir_city_id')
        <div class="mt-1 text-xs text-[#e63e6d]">{{ $message }}</div>
    @enderror
</div>

{{-- Default Checkbox --}}
<label class="inline-flex items-center gap-3 cursor-pointer">
    <input type="checkbox" 
           name="is_default" 
           value="1" 
           {{ old('is_default', $address->is_default ?? false) ? 'checked' : '' }}
           class="h-5 w-5 rounded border-slate-300 text-[#e63e6d] focus:ring-[#f4bfd0]">
    <span class="text-sm font-bold text-slate-700">Jadikan alamat default</span>
</label>

@once
    @push('scripts')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    @endpush
@endonce

@push('scripts')
<script>
(async function () {
    const regionApi = 'https://www.emsifa.com/api-wilayah-indonesia/api';
    const oldValues = {
        province: @json($provinceValue),
        city: @json($cityValue),
        district: @json($districtValue),
        village: @json($villageValue),
    };

    const provinceSelect = document.getElementById('provinceSelect');
    const citySelect = document.getElementById('citySelect');
    const districtSelect = document.getElementById('districtSelect');
    const villageSelect = document.getElementById('villageSelect');

    const mapSearchInput = document.getElementById('mapSearchInput');
    const mapSearchButton = document.getElementById('mapSearchButton');
    const latInput = document.getElementById('latInput');
    const lngInput = document.getElementById('lngInput');

    function fillOptions(select, options, placeholder) {
        select.innerHTML = `<option value="">${placeholder}</option>`;
        for (const item of options) {
            const option = document.createElement('option');
            option.value = item.name;
            option.textContent = item.name;
            option.dataset.id = item.id;
            select.appendChild(option);
        }
        select.disabled = false;
    }

    function getSelectedId(select) {
        return select.options[select.selectedIndex]?.dataset?.id || null;
    }

    function resetSelect(select, placeholder) {
        select.innerHTML = `<option value="">${placeholder}</option>`;
        select.disabled = true;
    }

    async function fetchRegions(path) {
        const response = await fetch(`${regionApi}/${path}`);
        if (!response.ok) throw new Error('Gagal memuat data wilayah');
        return response.json();
    }

    async function loadProvinces() {
        const provinces = await fetchRegions('provinces.json');
        fillOptions(provinceSelect, provinces, 'Pilih Provinsi');

        if (oldValues.province) {
            provinceSelect.value = oldValues.province;
            await loadCities();
        }
    }

    async function loadCities() {
        resetSelect(citySelect, 'Pilih Kota/Kabupaten');
        resetSelect(districtSelect, 'Pilih Kecamatan');
        resetSelect(villageSelect, 'Pilih Kelurahan');

        const provinceId = getSelectedId(provinceSelect);
        if (!provinceId) return;

        const cities = await fetchRegions(`regencies/${provinceId}.json`);
        fillOptions(citySelect, cities, 'Pilih Kota/Kabupaten');

        if (oldValues.city) {
            citySelect.value = oldValues.city;
            oldValues.city = null;
            await loadDistricts();
        }
    }

    async function loadDistricts() {
        resetSelect(districtSelect, 'Pilih Kecamatan');
        resetSelect(villageSelect, 'Pilih Kelurahan');

        const cityId = getSelectedId(citySelect);
        if (!cityId) return;

        const districts = await fetchRegions(`districts/${cityId}.json`);
        fillOptions(districtSelect, districts, 'Pilih Kecamatan');

        if (oldValues.district) {
            districtSelect.value = oldValues.district;
            oldValues.district = null;
            await loadVillages();
        }
    }

    async function loadVillages() {
        resetSelect(villageSelect, 'Pilih Kelurahan');

        const districtId = getSelectedId(districtSelect);
        if (!districtId) return;

        const villages = await fetchRegions(`villages/${districtId}.json`);
        fillOptions(villageSelect, villages, 'Pilih Kelurahan');

        if (oldValues.village) {
            villageSelect.value = oldValues.village;
            oldValues.village = null;
        }
    }

    provinceSelect.addEventListener('change', loadCities);
    citySelect.addEventListener('change', loadDistricts);
    districtSelect.addEventListener('change', loadVillages);

    try {
        await loadProvinces();
    } catch (e) {
        console.error(e);
    }

    const map = L.map('addressMap').setView([parseFloat(latInput.value), parseFloat(lngInput.value)], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const marker = L.marker([parseFloat(latInput.value), parseFloat(lngInput.value)], { draggable: true }).addTo(map);

    function syncLatLng(lat, lng) {
        latInput.value = Number(lat).toFixed(7);
        lngInput.value = Number(lng).toFixed(7);
        marker.setLatLng([lat, lng]);
    }

    map.on('click', function (event) {
        syncLatLng(event.latlng.lat, event.latlng.lng);
    });

    marker.on('dragend', function (event) {
        const latlng = event.target.getLatLng();
        syncLatLng(latlng.lat, latlng.lng);
    });

    mapSearchButton.addEventListener('click', async function () {
        const query = mapSearchInput.value.trim();
        if (!query) return;

        const endpoint = new URL('https://nominatim.openstreetmap.org/search');
        endpoint.searchParams.set('format', 'jsonv2');
        endpoint.searchParams.set('q', query);
        endpoint.searchParams.set('countrycodes', 'id');
        endpoint.searchParams.set('limit', '1');

        const response = await fetch(endpoint.toString());
        const result = await response.json();
        if (!result.length) return;

        const found = result[0];
        const lat = parseFloat(found.lat);
        const lng = parseFloat(found.lon);

        map.setView([lat, lng], 16);
        syncLatLng(lat, lng);
    });
})();
</script>
@endpush