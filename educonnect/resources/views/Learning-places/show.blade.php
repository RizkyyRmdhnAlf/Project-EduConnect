@php
    $isVerified = ($place['verification_status'] ?? 'Menunggu') === 'Terverifikasi';
    $isRejected = ($place['verification_status'] ?? '') === 'Ditolak';
    $isFree = $place['is_free'] ?? false;
    $hasCoordinates = !empty($place['latitude']) && !empty($place['longitude']);
    $facilities = $place['facilities'] ?? [];
    $owner = $place['owner'] ?? null;

    if ($hasCoordinates) {
        $lat = (float) $place['latitude'];
        $lng = (float) $place['longitude'];
        $bbox = sprintf('%f,%f,%f,%f', $lng - 0.012, $lat - 0.008, $lng + 0.012, $lat + 0.008);
        $osmEmbedUrl = "https://www.openstreetmap.org/export/embed.html?bbox={$bbox}&layer=mapnik&marker={$lat},{$lng}";
        $googleMapsUrl = "https://www.google.com/maps/search/?api=1&query={$lat},{$lng}";
    } else {
        $googleMapsUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode($place['title'].' '.$place['address']);
    }
@endphp
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ \Illuminate\Support\Str::limit($place['description'], 155) }}">

        <title>{{ $place['title'] }} - EduConnect</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white font-sans text-[#334155] antialiased">
        {{-- Skip Link --}}
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-xl focus:bg-[#123B5D] focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
        >
            Lewati ke konten utama
        </a>

        <x-navbar active="tempat-belajar" />

        <main id="main-content" class="pb-16">
            <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6 lg:px-8 lg:pt-6">
                {{-- Breadcrumb & Tombol Kembali --}}
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <nav aria-label="Breadcrumb" class="flex min-w-0 items-center gap-1 text-xs font-medium text-[#475569] sm:text-sm">
                        <a
                            href="{{ route('home') }}"
                            class="inline-flex min-h-[40px] shrink-0 items-center gap-1.5 rounded-lg px-2 py-1 transition-colors hover:bg-[#F1F5F9] hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                                <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            </svg>
                            <span>Beranda</span>
                        </a>

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-[#64748B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>

                        <a
                            href="{{ route('learning-places.index') }}"
                            class="inline-flex min-h-[40px] shrink-0 items-center rounded-lg px-2 py-1 transition-colors hover:bg-[#F1F5F9] hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                        >
                            Tempat Belajar
                        </a>

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-[#64748B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 18 6-6-6-6" />
                        </svg>

                        <span class="truncate px-1.5 font-semibold text-[#123B5D]" aria-current="page">{{ $place['title'] }}</span>
                    </nav>

                    <a
                        href="{{ route('learning-places.index') }}"
                        class="group inline-flex min-h-[44px] shrink-0 items-center gap-2 rounded-xl border border-[#64748B] bg-white px-4 py-2 text-xs font-semibold text-[#123B5D] transition-colors duration-200 hover:border-[#0F766E] hover:bg-[#EAF6F4] hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] sm:text-sm"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200 group-hover:-translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m12 19-7-7 7-7" />
                            <path d="M19 12H5" />
                        </svg>
                        <span>Kembali ke Direktori</span>
                    </a>
                </div>
                {{-- Flash Success Alert --}}
                @if (session('report_success'))
                    <div
                        role="status"
                        aria-live="polite"
                        class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-300 bg-emerald-50 px-5 py-4 text-sm text-emerald-900"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                        <div>
                            <p class="font-bold">Laporan Diterima</p>
                            <p class="mt-0.5 text-xs sm:text-sm">{{ session('report_success') }}</p>
                        </div>
                    </div>
                @endif

                {{-- Validation Error Summary --}}
                @if ($errors->any())
                    <div
                        role="alert"
                        class="mb-6 rounded-2xl border border-red-300 bg-red-50 px-5 py-4 text-sm text-red-900"
                    >
                        <p class="font-bold">Laporan belum dapat dikirim</p>
                        <ul class="mt-1.5 list-disc space-y-1 pl-5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- ============================================================
                     A. HERO DETAIL BANNER (Selaras Beranda & Direktori)
                     ============================================================ --}}
                <section
                    class="selection-on-dark overflow-hidden rounded-3xl bg-[#123B5D] px-6 py-8 text-white sm:px-8 sm:py-10 lg:px-12 lg:py-12"
                    style="background-image: linear-gradient(to right, rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.045) 1px, transparent 1px); background-size: 48px 48px;"
                >
                    <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-10">
                        {{-- Kolom Kiri: Status, Judul, Alamat, & Ringkasan Akses --}}
                        <div class="lg:col-span-6">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="inline-flex items-center rounded-md bg-white/15 px-2.5 py-1 text-xs font-semibold text-white">
                                    {{ $place['category'] }}
                                </span>

                                @if ($isVerified)
                                    <span class="inline-flex items-center gap-1 rounded-md bg-[#EAF6F4] px-2.5 py-1 text-xs font-bold text-[#0F766E]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m5 12 4 4L19 6" />
                                        </svg>
                                        <span>Terverifikasi</span>
                                    </span>
                                @elseif ($isRejected)
                                    <span class="inline-flex items-center rounded-md bg-red-100 px-2.5 py-1 text-xs font-bold text-red-900">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-900">
                                        {{ $place['verification_status'] ?? 'Menunggu Verifikasi' }}
                                    </span>
                                @endif

                                @if ($place['weekend_open'] ?? false)
                                    <span class="inline-flex items-center rounded-md border border-white/30 px-2.5 py-1 text-xs font-medium text-[#E2E8F0]">
                                        Buka Akhir Pekan
                                    </span>
                                @endif
                            </div>

                            <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-white sm:text-3xl lg:text-4xl lg:leading-tight">
                                {{ $place['title'] }}
                            </h1>

                            <div class="mt-4 flex items-start gap-2.5 text-sm text-[#E2E8F0]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-[#5EEAD4]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                                <div>
                                    <p class="font-semibold text-white">{{ $place['location'] }}</p>
                                    @if ($place['address'] !== $place['location'])
                                        <p class="mt-0.5 text-xs leading-relaxed text-[#E2E8F0] sm:text-sm">{{ $place['address'] }}</p>
                                    @endif
                                </div>
                            </div>

                            {{-- Ringkasan 3 Info Utama --}}
                            <dl class="mt-7 grid grid-cols-2 gap-4 border-t border-white/15 pt-5 sm:grid-cols-3">
                                <div>
                                    <dt class="text-xs font-medium text-[#E2E8F0]">Biaya Akses</dt>
                                    <dd class="mt-1 text-sm font-bold text-white">
                                        {{ $isFree ? 'Gratis' : $place['cost'] }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-xs font-medium text-[#E2E8F0]">Kapasitas Ruang</dt>
                                    <dd class="mt-1 text-sm font-bold text-white">
                                        {{ !empty($place['capacity']) ? $place['capacity'].' Orang' : 'Terbuka' }}
                                    </dd>
                                </div>
                                <div class="col-span-2 sm:col-span-1">
                                    <dt class="text-xs font-medium text-[#E2E8F0]">Target Pelajar</dt>
                                    <dd class="mt-1 text-sm font-bold text-white">
                                        {{ $place['age_group'] ?? 'Semua Usia' }}
                                    </dd>
                                </div>
                            </dl>
                        </div>

                        {{-- Kolom Kanan: Foto Utama --}}
                        <div class="lg:col-span-6">
                            <div class="overflow-hidden rounded-2xl bg-[#0D2A42] ring-1 ring-white/15">
                                <div class="aspect-[16/10] w-full">
                                    @if (!empty($place['image']))
                                        <img
                                            src="{{ $place['image'] }}"
                                            alt="Foto utama {{ $place['title'] }} di {{ $place['location'] }}"
                                            width="900"
                                            height="563"
                                            fetchpriority="high"
                                            decoding="async"
                                            class="h-full w-full object-cover"
                                        />
                                    @else
                                        <div class="flex h-full w-full flex-col items-center justify-center bg-[#0D2A42] p-8 text-center text-white">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#5EEAD4]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 7v14" />
                                                <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z" />
                                            </svg>
                                            <p class="mt-3 text-sm font-semibold text-white">Ruang Belajar Komunitas EduConnect</p>
                                            <p class="mt-1 text-xs text-[#E2E8F0]">Foto ruang belajar akan diperbarui oleh pengelola</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- ============================================================
                     B. KONTEN DETAIL 2 KOLOM (Editorial Kiri + Sidebar Aksi Kanan)
                     ============================================================ --}}
                <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12">
                    {{-- Kolom Kiri: Deskripsi, Fasilitas, Jadwal, Peta Lokasi --}}
                    <div class="divide-y divide-[#E2E8F0] lg:col-span-8">
                        {{-- 1. Deskripsi & Panduan Kunjungan --}}
                        <section class="pb-8">
                            <h2 class="text-xl font-bold tracking-tight text-[#123B5D] sm:text-2xl">
                                Deskripsi &amp; Suasana Belajar
                            </h2>
                            <p class="mt-3 text-sm leading-relaxed text-[#334155] sm:text-base sm:leading-relaxed">
                                {{ $place['description'] }}
                            </p>

                            @if (!empty($place['access_notes']))
                                <div class="mt-6 rounded-2xl border border-[#0F766E]/25 bg-[#EAF6F4]/70 p-5">
                                    <div class="flex items-start gap-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-[#0F766E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="M12 16v-4" />
                                            <path d="M12 8h.01" />
                                        </svg>
                                        <div>
                                            <h3 class="text-sm font-bold text-[#123B5D]">Catatan &amp; Panduan Kunjungan</h3>
                                            <p class="mt-1 text-sm leading-relaxed text-[#334155]">
                                                {{ $place['access_notes'] }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </section>

                        {{-- 2. Fasilitas --}}
                        <section class="py-8">
                            <h2 class="text-xl font-bold tracking-tight text-[#123B5D] sm:text-2xl">
                                Fasilitas Tersedia
                            </h2>

                            @if (!empty($facilities))
                                <ul class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 md:grid-cols-3">
                                    @foreach ($facilities as $facility)
                                        <li class="flex items-center gap-2.5 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-4 py-3 text-sm font-semibold text-[#123B5D]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-[#0F766E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                            <span>{{ $facility }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="mt-3 rounded-xl border border-dashed border-[#64748B] bg-[#F8FAFC] p-4 text-sm text-[#475569]">
                                    Daftar fasilitas rinci sedang dilengkapi oleh pengelola tempat belajar ini.
                                </p>
                            @endif
                        </section>

                        {{-- 3. Jadwal Operasional --}}
                        <section class="py-8">
                            <h2 class="text-xl font-bold tracking-tight text-[#123B5D] sm:text-2xl">
                                Jadwal Operasional
                            </h2>

                            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div class="flex items-start gap-3 rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-[#0F766E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="12" r="10" />
                                        <polyline points="12 6 12 12 16 14" />
                                    </svg>
                                    <div>
                                        <p class="text-xs font-semibold text-[#475569]">Jam Buka</p>
                                        <p class="mt-1 text-sm font-bold text-[#123B5D]">{{ $place['schedule'] }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3 rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-[#0F766E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M8 2v4" />
                                        <path d="M16 2v4" />
                                        <rect width="18" height="18" x="3" y="4" rx="2" />
                                        <path d="M3 10h18" />
                                    </svg>
                                    <div>
                                        <p class="text-xs font-semibold text-[#475569]">Ketersediaan Akhir Pekan</p>
                                        <p class="mt-1 text-sm font-bold text-[#123B5D]">
                                            {{ ($place['weekend_open'] ?? false) ? 'Buka pada akhir pekan (Sabtu/Minggu)' : 'Buka hari kerja (Senin - Jumat)' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </section>

                        {{-- 4. Peta Lokasi --}}
                        <section class="pt-8">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <h2 class="text-xl font-bold tracking-tight text-[#123B5D] sm:text-2xl">
                                    Peta Lokasi
                                </h2>

                                <a
                                    href="{{ $googleMapsUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-[#64748B] bg-white px-4 py-2 text-xs font-semibold text-[#123B5D] transition-colors hover:border-[#0F766E] hover:bg-[#EAF6F4] hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                                >
                                    <span>Buka di Google Maps</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M15 3h6v6" />
                                        <path d="M10 14 21 3" />
                                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                                    </svg>
                                </a>
                            </div>

                            <div class="mt-4 overflow-hidden rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC]">
                                @if ($hasCoordinates)
                                    <iframe
                                        title="Peta lokasi {{ $place['title'] }}"
                                        src="{{ $osmEmbedUrl }}"
                                        width="100%"
                                        height="288"
                                        class="h-72 w-full border-0"
                                        loading="lazy"
                                    ></iframe>
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-[#E2E8F0] bg-[#F8FAFC] px-4 py-3 text-xs text-[#334155]">
                                        <span class="font-medium">{{ $place['address'] }}</span>
                                        <span class="text-[#475569]">
                                            Koordinat: {{ number_format($place['latitude'], 5) }}, {{ number_format($place['longitude'], 5) }}
                                        </span>
                                    </div>
                                @else
                                    <div class="flex flex-col items-center justify-center px-6 py-12 text-center">
                                        <p class="text-sm font-bold text-[#123B5D]">{{ $place['address'] }}</p>
                                        <p class="mt-1 max-w-md text-xs leading-relaxed text-[#475569]">
                                            Titik koordinat peta belum disematkan. Gunakan tombol Buka di Google Maps untuk petunjuk arah.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </section>
                    </div>

                    {{-- Kolom Kanan: Sticky Sidebar Akses, Pengelola, & Laporkan Konten --}}
                    <aside class="lg:col-span-4">
                        <div class="space-y-5 lg:sticky lg:top-24">
                            {{-- Kartu Informasi Biaya & Aksi --}}
                            <div class="rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-6">
                                <div class="flex items-baseline justify-between gap-2">
                                    <h3 class="text-lg font-bold text-[#123B5D]">Biaya &amp; Akses</h3>
                                    @if ($isFree)
                                        <span class="rounded-md bg-[#EAF6F4] px-2.5 py-1 text-xs font-bold text-[#0F766E]">
                                            Gratis
                                        </span>
                                    @else
                                        <span class="rounded-md bg-white px-2.5 py-1 text-xs font-bold text-[#123B5D] ring-1 ring-[#E2E8F0]">
                                            {{ $place['cost'] }}
                                        </span>
                                    @endif
                                </div>

                                @if (!empty($place['contact_info']))
                                    <div class="mt-4 rounded-xl border border-[#E2E8F0] bg-white p-4">
                                        <p class="text-xs font-semibold text-[#475569]">Kontak Pengelola</p>
                                        <p class="mt-1 text-sm font-semibold text-[#123B5D]">{{ $place['contact_info'] }}</p>
                                    </div>
                                @endif

                                <div class="mt-5 space-y-2.5">
                                    @auth
                                        <a
                                            href="{{ route('dashboard') }}"
                                            class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                                        >
                                            Ajukan Kunjungan / Kebutuhan
                                        </a>
                                    @else
                                        <a
                                            href="{{ route('register', ['role' => 'pelajar']) }}"
                                            class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                                        >
                                            Daftar untuk Terhubung
                                        </a>
                                    @endauth

                                    <a
                                        href="{{ $googleMapsUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl border border-[#64748B] bg-white px-5 py-2.5 text-sm font-semibold text-[#123B5D] transition-colors hover:border-[#0F766E] hover:bg-[#EAF6F4] hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                                    >
                                        Petunjuk Arah Lokasi
                                    </a>
                                </div>
                            </div>

                            {{-- Kartu Informasi Pengelola --}}
                            <div class="rounded-2xl border border-[#E2E8F0] bg-white p-6">
                                <p class="text-xs font-semibold text-[#475569]">Pengelola Ruang</p>
                                <div class="mt-3 flex items-start gap-3">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#123B5D] text-white">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                            <circle cx="9" cy="7" r="4" />
                                            <polyline points="16 11 18 13 22 9" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate text-base font-bold text-[#123B5D]">
                                            {{ $owner['display_name'] ?? 'Pengelola Komunitas EduConnect' }}
                                        </p>
                                        <p class="mt-0.5 text-xs font-semibold text-[#0F766E]">
                                            {{ $owner['institution'] ?? $place['title'] }}
                                        </p>
                                        @if (!empty($owner['location']))
                                            <p class="mt-1 text-xs text-[#475569]">Berbasis di {{ $owner['location'] }}</p>
                                        @endif
                                    </div>
                                </div>

                                @if (!empty($owner['bio']))
                                    <p class="mt-4 border-t border-[#E2E8F0] pt-4 text-xs leading-relaxed text-[#475569]">
                                        {{ $owner['bio'] }}
                                    </p>
                                @endif
                            </div>

                            {{-- Kartu Laporkan Ketidaksesuaian --}}
                            <div class="rounded-2xl border border-[#E2E8F0] bg-white p-6">
                                <h3 class="text-sm font-bold text-[#123B5D]">Temukan ketidaksesuaian?</h3>
                                <p class="mt-1 text-xs leading-relaxed text-[#475569]">
                                    Bantu kami menjaga keakuratan data alamat, jadwal, atau kondisi ruang belajar ini.
                                </p>

                                <button
                                    type="button"
                                    id="toggle-report-form"
                                    aria-expanded="{{ $errors->any() ? 'true' : 'false' }}"
                                    aria-controls="report-form-panel"
                                    class="mt-4 inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl border border-[#64748B] bg-white px-4 py-2 text-xs font-semibold text-[#123B5D] transition-colors hover:border-amber-700 hover:bg-amber-50 hover:text-amber-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                                >
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z" />
                                        <line x1="4" x2="4" y1="22" y2="15" />
                                    </svg>
                                    <span>Laporkan Konten</span>
                                </button>

                                <form
                                    id="report-form-panel"
                                    method="POST"
                                    action="{{ route('learning-places.report', $place['slug']) }}"
                                    @class(['mt-5 space-y-4 border-t border-[#E2E8F0] pt-5', 'hidden' => ! $errors->any()])
                                >
                                    @csrf

                                    <div>
                                        <label for="report-title" class="block text-xs font-semibold text-[#334155]">
                                            Ringkasan masalah
                                        </label>
                                        <input
                                            id="report-title"
                                            type="text"
                                            name="title"
                                            value="{{ old('title') }}"
                                            required
                                            placeholder="Alamat atau jam buka berubah"
                                            class="mt-1.5 min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-sm text-[#123B5D] placeholder:text-[#64748B] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                                        />
                                    </div>

                                    @guest
                                        <div>
                                            <label for="report-name" class="block text-xs font-semibold text-[#334155]">
                                                Nama Anda (opsional)
                                            </label>
                                            <input
                                                id="report-name"
                                                type="text"
                                                name="reporter_name"
                                                value="{{ old('reporter_name') }}"
                                                placeholder="Nama pelapor"
                                                class="mt-1.5 min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-sm text-[#123B5D] placeholder:text-[#64748B] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                                            />
                                        </div>
                                    @endguest

                                    <div>
                                        <label for="report-description" class="block text-xs font-semibold text-[#334155]">
                                            Detail masalah
                                        </label>
                                        <textarea
                                            id="report-description"
                                            name="description"
                                            rows="3"
                                            required
                                            placeholder="Jelaskan informasi yang perlu diperbarui oleh tim kami"
                                            class="mt-1.5 w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2.5 text-sm text-[#123B5D] placeholder:text-[#64748B] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                                        >{{ old('description') }}</textarea>
                                    </div>

                                    <button
                                        type="submit"
                                        class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-[#123B5D] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                                    >
                                        Kirim Laporan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </aside>
                </div>

                {{-- ============================================================
                     C. REKOMENDASI TEMPAT BELAJAR LAIN
                     ============================================================ --}}
                @if ($recommendations->isNotEmpty())
                    <section class="mt-14 border-t border-[#E2E8F0] pt-12">
                        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                            <h2 class="text-2xl font-bold tracking-tight text-[#123B5D]">
                                Rekomendasi Tempat Belajar Lain
                            </h2>
                            <a
                                href="{{ route('learning-places.index') }}"
                                class="inline-flex min-h-[44px] items-center gap-1.5 text-sm font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline"
                            >
                                <span>Lihat semua tempat</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M5 12h14" />
                                    <path d="m12 5 7 7-7 7" />
                                </svg>
                            </a>
                        </div>

                        <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                            @foreach ($recommendations as $recommendedPlace)
                                <x-place-card :place="$recommendedPlace" />
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>
        </main>

        <x-footer />

        @stack('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const toggleBtn = document.getElementById('toggle-report-form');
                const panel = document.getElementById('report-form-panel');

                if (!toggleBtn || !panel) return;

                function setExpanded(open) {
                    panel.classList.toggle('hidden', !open);
                    toggleBtn.setAttribute('aria-expanded', String(open));
                }

                toggleBtn.addEventListener('click', function () {
                    setExpanded(panel.classList.contains('hidden'));
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape' && !panel.classList.contains('hidden')) {
                        setExpanded(false);
                        toggleBtn.focus();
                    }
                });
            });
        </script>
    </body>
</html>
