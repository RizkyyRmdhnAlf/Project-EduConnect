<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tempat Belajar Saya - EduConnect</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans antialiased">
        <x-manager-layout active="places" title="Tempat Belajar Saya">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Kelola Tempat Belajar</h2>
                    <p class="mt-1 text-sm text-[#475569]">Foto, jadwal belajar, dan biaya akses dapat diperbarui kapan saja. Perubahan akan menunggu verifikasi admin.</p>
                </div>
                <a
                    href="{{ route('manager.locations.create') }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#0F766E] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                >
                    Tambah Tempat Belajar
                </a>
            </div>

            <div class="space-y-5">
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
                                <p class="mt-1 text-sm text-[#475569]">{{ $location->category }} &middot; {{ $location->city ?? $location->location }}</p>
                                <p class="mt-1 text-xs text-[#475569]">{{ $location->public_address }}</p>
                            </div>
                            <span @class([
                                'rounded-md border px-3 py-1 text-xs font-bold',
                                'bg-amber-50 text-amber-900 border-amber-300' => $location->publication_status === 'Menunggu',
                                'bg-[#EAF6F4] text-[#0F766E] border-[#14B8A6]/40' => $location->publication_status === 'Terverifikasi',
                                'bg-red-50 text-red-800 border-red-300' => $location->publication_status === 'Ditolak',
                                'bg-slate-100 text-slate-800 border-slate-300' => ! in_array($location->publication_status, ['Menunggu', 'Terverifikasi', 'Ditolak'], true),
                            ])>{{ $location->publication_status }}</span>
                        </div>

                        <div class="mt-4 grid gap-5 lg:grid-cols-[minmax(0,1fr)_minmax(280px,360px)]">
                            <div>
                                @if ($locationImage)
                                    <img src="{{ $locationImage }}" alt="Foto {{ $location->name }}" loading="lazy" class="h-56 w-full rounded-xl border border-[#E2E8F0] bg-slate-50 object-cover">
                                @else
                                    <div class="flex h-56 items-center justify-center rounded-xl border border-dashed border-[#CBD5E1] bg-[#F8FAFC] text-sm text-[#475569]">Belum ada foto</div>
                                @endif
                                @if ($mapUrl)
                                    <iframe src="{{ $mapUrl }}" title="Peta {{ $location->name }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="mt-4 h-56 w-full rounded-xl border border-[#E2E8F0]"></iframe>
                                @else
                                    <p class="mt-3 text-xs text-[#475569]">Koordinat peta belum tersedia.</p>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('manager.locations.update', $location) }}" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                @method('PUT')
                                <div>
                                    <label for="image-{{ $location->id }}" class="block text-sm font-semibold text-[#123B5D]">Foto baru <span class="font-normal text-[#475569]">(opsional)</span></label>
                                    <input id="image-{{ $location->id }}" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full rounded-xl border border-[#CBD5E1] bg-white text-xs file:mr-3 file:border-0 file:bg-[#EAF6F4] file:px-3 file:py-2.5 file:font-semibold file:text-[#0F766E]">
                                    <p class="mt-1 text-xs text-[#475569]">JPG, PNG, atau WEBP, maksimal 3 MB. Foto baru menggantikan foto saat ini.</p>
                                </div>
                                <div>
                                    <label for="schedule-{{ $location->id }}" class="block text-sm font-semibold text-[#123B5D]">Jadwal belajar</label>
                                    <textarea id="schedule-{{ $location->id }}" name="schedule" rows="2" maxlength="1000" placeholder="Contoh: Senin-Sabtu, 09.00-17.00" class="mt-1 w-full rounded-xl border border-[#CBD5E1] px-3 py-2 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">{{ $location->schedule }}</textarea>
                                </div>
                                <div>
                                    <label for="is-free-{{ $location->id }}" class="block text-sm font-semibold text-[#123B5D]">Biaya akses</label>
                                    <select id="is-free-{{ $location->id }}" name="is_free" required class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] bg-white px-3 py-2 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">
                                        <option value="1" @selected($location->is_free)>Gratis</option>
                                        <option value="0" @selected(! $location->is_free)>Berbayar</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="cost-{{ $location->id }}" class="block text-sm font-semibold text-[#123B5D]">Harga / keterangan biaya</label>
                                    <input id="cost-{{ $location->id }}" type="text" name="cost_info" value="{{ $location->cost_info }}" maxlength="2000" placeholder="Contoh: Rp10.000 per kunjungan" class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] px-3 py-2 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">
                                </div>
                                <button type="submit" class="min-h-[44px] w-full rounded-xl bg-[#123B5D] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2">
                                    Simpan perubahan
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-[#CBD5E1] bg-white p-10 text-center">
                        <p class="text-base font-bold text-[#123B5D]">Anda belum mendaftarkan tempat belajar</p>
                        <p class="mt-1 text-sm text-[#475569]">Mulai tambahkan lokasi belajar pertama Anda agar tampil di direktori EduConnect.</p>
                        <a
                            href="{{ route('manager.locations.create') }}"
                            class="mt-5 inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#0F766E] px-5 py-2.5 text-sm font-bold text-white transition hover:bg-[#123B5D]"
                        >
                            Tambah Tempat Belajar
                        </a>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">{{ $locations->links() }}</div>
        </x-manager-layout>
    </body>
</html>
