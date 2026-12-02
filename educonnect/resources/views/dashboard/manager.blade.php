<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard Pengelola — EduConnect</title>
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
    <body class="min-h-screen bg-[#F8FAFC] font-sans text-[#334155] antialiased">
        <header class="border-b border-[#E2E8F0] bg-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
                <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-[#123B5D]">
                    EduConnect<span class="text-[#14B8A6]">.</span>
                    <span class="ml-2 text-sm font-semibold text-slate-500">Pengelola</span>
                </a>
                <div class="flex items-center gap-4">
                    <span class="hidden text-sm font-semibold text-[#123B5D] sm:inline">{{ $user->display_name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl border border-[#E2E8F0] px-4 py-2 text-sm font-semibold text-[#123B5D] hover:border-red-300 hover:text-red-600">Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8">
            <div class="mb-7">
                <p class="text-sm font-bold uppercase tracking-widest text-[#0D9488]">Ruang pengelola</p>
                <h1 class="mt-1 text-3xl font-extrabold text-[#123B5D]">Dashboard Pengelola Tempat Belajar</h1>
                <p class="mt-2 text-sm text-slate-600">Kelola tempat belajar, foto, jadwal, biaya, dan kebutuhan bantuan komunitas.</p>
            </div>

            @if (session('status'))
                <div role="status" class="mb-6 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-semibold text-teal-900">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="font-bold">Periksa kembali data yang dimasukkan.</p>
                    <ul class="mt-1 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section aria-label="Ringkasan pengelola" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['Tempat belajar saya', $stats['locations_count'], 'Lokasi yang dikelola'],
                    ['Menunggu verifikasi', $stats['pending_locations_count'], 'Perlu ditinjau admin'],
                    ['Laporan kebutuhan', $stats['needs_count'], 'Kebutuhan yang diajukan'],
                    ['Tawaran bantuan', $stats['offers_count'], 'Respons relawan'],
                ] as [$label, $value, $caption])
                    <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wide text-[#0D9488]">{{ $label }}</p>
                        <p class="mt-2 text-3xl font-extrabold text-[#123B5D]">{{ $value }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $caption }}</p>
                    </article>
                @endforeach
            </section>

            <nav aria-label="Navigasi dashboard pengelola" class="sticky top-0 z-10 -mx-5 mt-7 flex gap-2 overflow-x-auto border-y border-[#E2E8F0] bg-[#F8FAFC]/95 px-5 py-3 backdrop-blur sm:-mx-8 sm:px-8">
                <a href="#tempat-belajar" class="whitespace-nowrap rounded-lg bg-white px-3 py-2 text-sm font-semibold text-[#123B5D] hover:text-[#0D9488]">Tempat belajar saya</a>
                <a href="#tambah-tempat" class="whitespace-nowrap rounded-lg bg-white px-3 py-2 text-sm font-semibold text-[#123B5D] hover:text-[#0D9488]">Tambah tempat</a>
                <a href="#laporan-kebutuhan" class="whitespace-nowrap rounded-lg bg-white px-3 py-2 text-sm font-semibold text-[#123B5D] hover:text-[#0D9488]">Kebutuhan bantuan</a>
            </nav>

            <section id="tempat-belajar" class="scroll-mt-24 pt-8">
                <div class="mb-4">
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Tempat belajar saya</h2>
                    <p class="mt-1 text-sm text-slate-600">Foto, jadwal, dan biaya dapat diperbarui. Perubahan akan menunggu verifikasi admin.</p>
                </div>

                <div class="space-y-4">
                    @forelse ($locations as $location)
                        @php
                            $locationImage = $location->image;
                            if ($locationImage && ! \Illuminate\Support\Str::startsWith($locationImage, ['http://', 'https://', '/'])) {
                                $locationImage = asset('storage/'.$locationImage);
                            }

                            $mapUrl = null;
                            if ($location->latitude !== null && $location->longitude !== null) {
                                $latitude = (float) $location->latitude;
                                $longitude = (float) $location->longitude;
                                $bounds = sprintf('%f,%f,%f,%f', $longitude - 0.012, $latitude - 0.008, $longitude + 0.012, $latitude + 0.008);
                                $mapUrl = 'https://www.openstreetmap.org/export/embed.html?bbox='.urlencode($bounds)
                                    .'&layer=mapnik&marker='.$latitude.','.$longitude;
                            }
                        @endphp
                        <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:p-6">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-lg font-bold text-[#123B5D]">{{ $location->name }}</h3>
                                    <p class="mt-1 text-sm text-slate-600">{{ $location->category }} · {{ $location->city ?? $location->location }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $location->public_address }}</p>
                                </div>
                                <span @class([
                                    'rounded-full px-3 py-1 text-xs font-bold',
                                    'bg-amber-100 text-amber-800' => $location->publication_status === 'Menunggu',
                                    'bg-teal-100 text-teal-800' => $location->publication_status === 'Terverifikasi',
                                    'bg-red-100 text-red-800' => $location->publication_status === 'Ditolak',
                                    'bg-slate-100 text-slate-700' => ! in_array($location->publication_status, ['Menunggu', 'Terverifikasi', 'Ditolak'], true),
                                ])>{{ $location->publication_status }}</span>
                            </div>

                            <div class="mt-4 grid gap-5 lg:grid-cols-[minmax(0,1fr)_minmax(280px,360px)]">
                                <div>
                                    @if ($locationImage)
                                        <img src="{{ $locationImage }}" alt="Foto {{ $location->name }}" loading="lazy" class="h-56 w-full rounded-xl border border-slate-100 bg-slate-50 object-cover">
                                    @else
                                        <div class="flex h-56 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-sm text-slate-500">Belum ada foto</div>
                                    @endif
                                    @if ($mapUrl)
                                        <iframe src="{{ $mapUrl }}" title="Peta {{ $location->name }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="mt-4 h-56 w-full rounded-xl border border-slate-100"></iframe>
                                    @else
                                        <p class="mt-3 text-xs text-slate-500">Koordinat peta belum tersedia.</p>
                                    @endif
                                </div>

                                <form method="POST" action="{{ route('manager.locations.update', $location) }}" enctype="multipart/form-data" class="space-y-4">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label for="image-{{ $location->id }}" class="block text-sm font-semibold text-[#123B5D]">Foto baru <span class="font-normal text-slate-500">(opsional)</span></label>
                                        <input id="image-{{ $location->id }}" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full rounded-lg border border-[#E2E8F0] bg-white text-xs file:mr-3 file:border-0 file:bg-[#EAF6F4] file:px-3 file:py-2.5 file:font-semibold file:text-[#0D9488]">
                                        <p class="mt-1 text-xs text-slate-500">JPG, PNG, atau WEBP, maksimal 3 MB. Foto baru menggantikan foto saat ini.</p>
                                    </div>
                                    <div>
                                        <label for="schedule-{{ $location->id }}" class="block text-sm font-semibold text-[#123B5D]">Jadwal belajar</label>
                                        <textarea id="schedule-{{ $location->id }}" name="schedule" rows="2" maxlength="1000" placeholder="Contoh: Senin–Sabtu, 09.00–17.00" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">{{ $location->schedule }}</textarea>
                                    </div>
                                    <div>
                                        <label for="is-free-{{ $location->id }}" class="block text-sm font-semibold text-[#123B5D]">Biaya akses</label>
                                        <select id="is-free-{{ $location->id }}" name="is_free" required class="mt-1 w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-sm">
                                            <option value="1" @selected($location->is_free)>Gratis</option>
                                            <option value="0" @selected(! $location->is_free)>Berbayar</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="cost-{{ $location->id }}" class="block text-sm font-semibold text-[#123B5D]">Harga / keterangan biaya</label>
                                        <input id="cost-{{ $location->id }}" type="text" name="cost_info" value="{{ $location->cost_info }}" maxlength="2000" placeholder="Contoh: Rp10.000 per kunjungan" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                                    </div>
                                    <button class="w-full rounded-lg bg-[#123B5D] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#0D2B45]">Simpan perubahan</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Anda belum mendaftarkan tempat belajar. Gunakan formulir di bawah untuk menambahkan lokasi pertama.</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $locations->links() }}</div>
            </section>

            <section id="tambah-tempat" class="scroll-mt-24 pt-10">
                <div class="mb-4">
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Tambah tempat belajar</h2>
                    <p class="mt-1 text-sm text-slate-600">Tempat baru menunggu verifikasi admin sebelum ditampilkan.</p>
                </div>

                <form method="POST" action="{{ route('manager.locations.store') }}" enctype="multipart/form-data" class="grid gap-4 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:grid-cols-2 sm:p-6">
                    @csrf
                    <label class="text-sm font-semibold text-[#123B5D]">Nama tempat belajar
                        <input name="name" value="{{ old('name') }}" required maxlength="255" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm">
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Jenis tempat
                        <select name="category" required class="mt-1 w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2.5 text-sm">
                            @foreach ($placeCategories as $category)
                                <option value="{{ $category }}" @selected(old('category', 'Ruang Belajar') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Kota / wilayah
                        <input name="location" value="{{ old('location', $user->location) }}" required maxlength="120" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm">
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Alamat lengkap
                        <input name="public_address" value="{{ old('public_address') }}" required maxlength="1200" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm">
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D] sm:col-span-2">Deskripsi dan fasilitas
                        <textarea name="description" rows="3" required maxlength="5000" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm">{{ old('description') }}</textarea>
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Jadwal belajar
                        <textarea name="schedule" rows="2" maxlength="1000" placeholder="Contoh: Senin–Sabtu, 09.00–17.00" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm">{{ old('schedule') }}</textarea>
                    </label>
                    <div>
                        <label for="new-is-free" class="block text-sm font-semibold text-[#123B5D]">Biaya akses</label>
                        <select id="new-is-free" name="is_free" required class="mt-1 w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2.5 text-sm">
                            <option value="1" @selected(old('is_free', '1') === '1')>Gratis</option>
                            <option value="0" @selected(old('is_free') === '0')>Berbayar</option>
                        </select>
                    </div>
                    <label class="text-sm font-semibold text-[#123B5D]">Harga / keterangan biaya
                        <input name="cost_info" value="{{ old('cost_info') }}" maxlength="2000" placeholder="Isi jika tempat belajar berbayar" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm">
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Foto tempat belajar <span class="font-normal text-slate-500">(opsional)</span>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-1 block w-full rounded-lg border border-[#E2E8F0] bg-white text-xs file:mr-3 file:border-0 file:bg-[#EAF6F4] file:px-3 file:py-2.5 file:font-semibold file:text-[#0D9488]">
                        <span class="mt-1 block text-xs font-normal text-slate-500">JPG, PNG, atau WEBP, maksimal 3 MB.</span>
                    </label>
                    <div class="sm:col-span-2">
                        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <label class="block text-sm font-semibold text-[#123B5D]">Tandai lokasi pada peta <span class="font-normal text-slate-500">(opsional)</span></label>
                                <p class="mt-1 text-xs text-slate-500">Klik peta untuk memilih titik, atau gunakan lokasi perangkat.</p>
                            </div>
                            <button type="button" id="manager-use-location" class="rounded-lg border border-[#14B8A6]/40 bg-white px-3 py-2 text-xs font-semibold text-[#0D9488] hover:bg-[#EAF6F4]">Gunakan lokasi perangkat</button>
                        </div>
                        <div id="manager-location-map" class="h-72 rounded-xl border border-[#E2E8F0] bg-slate-100" role="application" aria-label="Peta untuk menandai tempat belajar"></div>
                        <p id="manager-map-error" class="mt-2 hidden text-xs font-medium text-red-600" role="alert"></p>
                    </div>
                    <div class="grid grid-cols-2 gap-3 sm:col-span-2">
                        <label class="text-sm font-semibold text-[#123B5D]">Latitude <span class="font-normal text-slate-500">(opsional)</span>
                            <input id="manager-latitude" name="latitude" type="number" step="any" min="-90" max="90" value="{{ old('latitude') }}" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm">
                        </label>
                        <label class="text-sm font-semibold text-[#123B5D]">Longitude <span class="font-normal text-slate-500">(opsional)</span>
                            <input id="manager-longitude" name="longitude" type="number" step="any" min="-180" max="180" value="{{ old('longitude') }}" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm">
                        </label>
                    </div>
                    <div class="flex items-end sm:col-span-2">
                        <button class="w-full rounded-lg bg-[#14B8A6] px-4 py-3 text-sm font-bold text-white hover:bg-[#0D9488] sm:w-auto">Daftarkan tempat belajar</button>
                    </div>
                </form>
            </section>

            <section id="laporan-kebutuhan" class="scroll-mt-24 pt-10">
                <div class="mb-4">
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Ajukan kebutuhan bantuan</h2>
                    <p class="mt-1 text-sm text-slate-600">Laporkan kebutuhan tempat belajar agar relawan dapat menindaklanjuti.</p>
                </div>

                <form method="POST" action="{{ route('manager.needs.store') }}" class="grid gap-4 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:grid-cols-2 sm:p-6">
                    @csrf
                    <label class="text-sm font-semibold text-[#123B5D]">Judul kebutuhan
                        <input name="title" value="{{ old('title') }}" required maxlength="255" placeholder="Contoh: Relawan pengajar matematika" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm">
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Kategori bantuan
                        <select name="category" required class="mt-1 w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2.5 text-sm">
                            @foreach ($needCategories as $category)
                                <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D] sm:col-span-2">Detail kebutuhan
                        <textarea name="description" rows="4" required minlength="10" maxlength="1500" placeholder="Jelaskan jenis bantuan, jumlah yang dibutuhkan, dan kapan dibutuhkan." class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm">{{ old('description') }}</textarea>
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Wilayah kebutuhan
                        <input name="area_label" value="{{ old('area_label', $user->location) }}" required maxlength="255" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm">
                    </label>
                    <div class="flex items-end">
                        <button class="w-full rounded-lg bg-[#123B5D] px-4 py-3 text-sm font-bold text-white hover:bg-[#0D2B45]">Kirim laporan kebutuhan</button>
                    </div>
                </form>

                <div class="mt-6">
                    <h3 class="mb-3 text-lg font-bold text-[#123B5D]">Laporan kebutuhan saya</h3>
                    <div class="space-y-3">
                        @forelse ($needs as $need)
                            <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <h4 class="font-bold text-[#123B5D]">{{ $need->title ?: $need->category }}</h4>
                                        <p class="mt-1 text-xs text-slate-500">{{ $need->category }} · {{ $need->area_label }}</p>
                                    </div>
                                    <span @class([
                                        'rounded-full px-3 py-1 text-xs font-bold',
                                        'bg-amber-100 text-amber-800' => in_array($need->need_status, ['Diajukan', 'Menunggu'], true),
                                        'bg-teal-100 text-teal-800' => in_array($need->need_status, ['Dipublikasikan', 'Dalam proses'], true),
                                        'bg-slate-100 text-slate-700' => in_array($need->need_status, ['Selesai', 'Ditutup'], true),
                                        'bg-red-100 text-red-800' => $need->need_status === 'Ditolak',
                                    ])>{{ $need->need_status }}</span>
                                </div>
                                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $need->description }}</p>
                                @if ($need->assistanceOffers->isNotEmpty())
                                    <div class="mt-4 border-t border-slate-100 pt-3">
                                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Tawaran relawan</p>
                                        <ul class="mt-2 space-y-2">
                                            @foreach ($need->assistanceOffers as $offer)
                                                <li class="flex flex-wrap justify-between gap-2 text-sm">
                                                    <span class="text-slate-700">{{ $offer->volunteer?->display_name ?? 'Relawan' }} — {{ $offer->offer_description }}</span>
                                                    <span class="font-semibold text-[#0D9488]">{{ $offer->offer_status }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @else
                                    <p class="mt-3 text-xs text-slate-500">Belum ada tawaran bantuan.</p>
                                @endif
                            </article>
                        @empty
                            <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Anda belum mengirim laporan kebutuhan.</p>
                        @endforelse
                    </div>
                    <div class="mt-4">{{ $needs->links() }}</div>
                </div>
            </section>
        </main>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const mapElement = document.getElementById('manager-location-map');
                const latitudeInput = document.getElementById('manager-latitude');
                const longitudeInput = document.getElementById('manager-longitude');
                const locationButton = document.getElementById('manager-use-location');
                const mapError = document.getElementById('manager-map-error');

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
                const initialPoint = hasInitialCoordinates ? [initialLatitude, initialLongitude] : [-2.5, 118];
                const map = window.L.map(mapElement).setView(initialPoint, hasInitialCoordinates ? 15 : 5);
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
