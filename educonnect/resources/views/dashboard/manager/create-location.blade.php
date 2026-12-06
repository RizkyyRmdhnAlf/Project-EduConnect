<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tambah Tempat Belajar - EduConnect</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link
            rel="stylesheet"
            href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
            integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
            crossorigin=""
        >
        <script
            src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""
            defer
        ></script>
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans antialiased">
        <x-manager-layout active="add-place" title="Tambah Tempat Belajar">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Tambah tempat belajar</h2>
                    <p class="mt-1 text-sm text-[#475569]">Tempat baru menunggu verifikasi admin sebelum ditampilkan di direktori publik.</p>
                </div>
                <a
                    href="{{ route('manager.locations.index') }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-[#CBD5E1] bg-white px-4 py-2 text-sm font-semibold text-[#123B5D] transition hover:border-[#0F766E] hover:text-[#0F766E]"
                >
                    Lihat Tempat Belajar Saya
                </a>
            </div>

            <form method="POST" action="{{ route('manager.locations.store') }}" enctype="multipart/form-data" class="grid gap-4 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:grid-cols-2 sm:p-6">
                @csrf
                <label class="text-sm font-semibold text-[#123B5D]">Nama tempat belajar
                    <input name="name" value="{{ old('name') }}" required maxlength="255" class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">
                </label>
                <label class="text-sm font-semibold text-[#123B5D]">Jenis tempat
                    <select name="category" required class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] bg-white px-3 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">
                        @foreach ($placeCategories as $category)
                            <option value="{{ $category }}" @selected(old('category', 'Ruang Belajar') === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-sm font-semibold text-[#123B5D]">Kota / wilayah
                    <input name="location" value="{{ old('location', $user->location) }}" required maxlength="120" class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">
                </label>
                <label class="text-sm font-semibold text-[#123B5D]">Alamat lengkap
                    <input name="public_address" value="{{ old('public_address') }}" required maxlength="1200" class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">
                </label>
                <label class="text-sm font-semibold text-[#123B5D] sm:col-span-2">Deskripsi dan fasilitas
                    <textarea name="description" rows="3" required maxlength="5000" class="mt-1 w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">{{ old('description') }}</textarea>
                </label>
                <label class="text-sm font-semibold text-[#123B5D]">Jadwal belajar
                    <textarea name="schedule" rows="2" maxlength="1000" placeholder="Contoh: Senin-Sabtu, 09.00-17.00" class="mt-1 w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">{{ old('schedule') }}</textarea>
                </label>
                <div>
                    <label for="new-is-free" class="block text-sm font-semibold text-[#123B5D]">Biaya akses</label>
                    <select id="new-is-free" name="is_free" required class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] bg-white px-3 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">
                        <option value="1" @selected(old('is_free', '1') === '1')>Gratis</option>
                        <option value="0" @selected(old('is_free') === '0')>Berbayar</option>
                    </select>
                </div>
                <label class="text-sm font-semibold text-[#123B5D]">Harga / keterangan biaya
                    <input name="cost_info" value="{{ old('cost_info') }}" maxlength="2000" placeholder="Isi jika tempat belajar berbayar" class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">
                </label>
                <label class="text-sm font-semibold text-[#123B5D]">Foto tempat belajar <span class="font-normal text-[#475569]">(opsional)</span>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full rounded-xl border border-[#CBD5E1] bg-white text-xs file:mr-3 file:border-0 file:bg-[#EAF6F4] file:px-3 file:py-2.5 file:font-semibold file:text-[#0F766E]">
                    <span class="mt-1 block text-xs font-normal text-[#475569]">JPG, PNG, atau WEBP, maksimal 3 MB.</span>
                </label>
                <div class="sm:col-span-2">
                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <p class="text-sm font-semibold text-[#123B5D]">Tandai lokasi pada peta <span class="font-normal text-[#475569]">(opsional)</span></p>
                            <p class="mt-1 text-xs text-[#475569]">Klik peta untuk memilih titik, atau gunakan lokasi perangkat.</p>
                        </div>
                        <button type="button" id="manager-use-location" class="min-h-[44px] rounded-xl border border-[#0F766E]/40 bg-white px-4 py-2 text-xs font-semibold text-[#0F766E] transition hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]">
                            Gunakan lokasi perangkat
                        </button>
                    </div>
                    <div id="manager-location-map" class="h-72 rounded-xl border border-[#E2E8F0] bg-slate-100" role="application" aria-label="Peta untuk menandai tempat belajar"></div>
                    <p id="manager-map-error" class="mt-2 hidden text-xs font-medium text-red-700" role="alert"></p>
                </div>
                <div class="grid grid-cols-2 gap-3 sm:col-span-2">
                    <label class="text-sm font-semibold text-[#123B5D]">Latitude <span class="font-normal text-[#475569]">(opsional)</span>
                        <input id="manager-latitude" name="latitude" type="number" step="any" min="-90" max="90" value="{{ old('latitude') }}" class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Longitude <span class="font-normal text-[#475569]">(opsional)</span>
                        <input id="manager-longitude" name="longitude" type="number" step="any" min="-180" max="180" value="{{ old('longitude') }}" class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">
                    </label>
                </div>
                <div class="flex items-end sm:col-span-2">
                    <button type="submit" class="min-h-[44px] w-full rounded-xl bg-[#0F766E] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2 sm:w-auto">
                        Daftarkan tempat belajar
                    </button>
                </div>
            </form>
        </x-manager-layout>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const mapElement = document.getElementById('manager-location-map');
                const latitudeInput = document.getElementById('manager-latitude');
                const longitudeInput = document.getElementById('manager-longitude');
                const locationButton = document.getElementById('manager-use-location');
                const mapError = document.getElementById('manager-map-error');

                if (!mapElement || !latitudeInput || !longitudeInput || !locationButton || !mapError) {
                    return;
                }

                function showMapError(message) {
                    mapError.textContent = message;
                    mapError.classList.toggle('hidden', message === '');
                }

                if (!window.L) {
                    showMapError('Peta tidak dapat dimuat. Anda tetap dapat mengisi koordinat secara manual.');
                    return;
                }

                const initialLatitude = Number(latitudeInput.value);
                const initialLongitude = Number(longitudeInput.value);
                const hasInitialCoordinates = latitudeInput.value !== '' && longitudeInput.value !== ''
                    && Number.isFinite(initialLatitude) && Number.isFinite(initialLongitude)
                    && initialLatitude >= -90 && initialLatitude <= 90
                    && initialLongitude >= -180 && initialLongitude <= 180;
                const initialPoint = hasInitialCoordinates ? [initialLatitude, initialLongitude] : [-1.6105, 103.6131];
                const map = window.L.map(mapElement).setView(initialPoint, hasInitialCoordinates ? 15 : 12);
                window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors',
                }).addTo(map);

                let marker = null;
                function selectLocation(latitude, longitude, centerMap) {
                    latitudeInput.value = latitude.toFixed(7);
                    longitudeInput.value = longitude.toFixed(7);
                    const point = [latitude, longitude];

                    if (marker) {
                        marker.setLatLng(point);
                    } else {
                        marker = window.L.marker(point, { draggable: true }).addTo(map);
                        marker.on('dragend', function () {
                            const markerPoint = marker.getLatLng();
                            latitudeInput.value = markerPoint.lat.toFixed(7);
                            longitudeInput.value = markerPoint.lng.toFixed(7);
                        });
                    }

                    if (centerMap) {
                        map.setView(point, Math.max(map.getZoom(), 15));
                    }
                    showMapError('');
                }

                if (hasInitialCoordinates) {
                    selectLocation(initialLatitude, initialLongitude, false);
                }
                map.on('click', function (event) {
                    selectLocation(event.latlng.lat, event.latlng.lng, false);
                });
                [latitudeInput, longitudeInput].forEach(function (input) {
                    input.addEventListener('change', function () {
                        const latitude = Number(latitudeInput.value);
                        const longitude = Number(longitudeInput.value);
                        if (latitudeInput.value !== '' && longitudeInput.value !== ''
                            && Number.isFinite(latitude) && Number.isFinite(longitude)
                            && latitude >= -90 && latitude <= 90
                            && longitude >= -180 && longitude <= 180) {
                            selectLocation(latitude, longitude, true);
                        }
                    });
                });
                locationButton.addEventListener('click', function () {
                    if (!navigator.geolocation) {
                        showMapError('Lokasi perangkat tidak tersedia. Silakan pilih titik pada peta.');
                        return;
                    }

                    locationButton.disabled = true;
                    navigator.geolocation.getCurrentPosition(
                        function (position) {
                            selectLocation(position.coords.latitude, position.coords.longitude, true);
                            locationButton.disabled = false;
                        },
                        function () {
                            showMapError('Lokasi perangkat tidak dapat diakses. Periksa izin lokasi atau pilih titik pada peta.');
                            locationButton.disabled = false;
                        },
                        { enableHighAccuracy: true, timeout: 10000 }
                    );
                });
                window.setTimeout(function () {
                    map.invalidateSize();
                }, 100);
            });
        </script>
    </body>
</html>
