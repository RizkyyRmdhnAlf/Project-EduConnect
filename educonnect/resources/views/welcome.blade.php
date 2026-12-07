<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="EduConnect mempertemukan siswa, relawan, dan pengelola ruang belajar dalam satu ekosistem yang aman, terbuka, dan berdampak.">

        <title>EduConnect - Ruang Belajar yang Tepat, Masa Depan yang Dekat</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white font-sans text-[#334155] antialiased">
        {{-- Skip Link untuk Aksesibilitas --}}
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-xl focus:bg-[#123B5D] focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
        >
            Lewati ke konten utama
        </a>

        {{-- Navigasi Utama --}}
        <x-navbar active="beranda" />

        <main id="main-content">
            {{-- ============================================================
                 A. HERO BANNER (Contained Rounded Card sesuai Referensi)
                 ============================================================ --}}
            <section class="pt-5 pb-7 sm:pt-7 sm:pb-9">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div
                        class="selection-on-dark overflow-hidden rounded-3xl bg-[#123B5D] px-6 py-9 text-white sm:px-10 sm:py-12 lg:px-14 lg:py-14"
                        style="background-image: linear-gradient(to right, rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.045) 1px, transparent 1px); background-size: 48px 48px;"
                    >
                        <div class="grid grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-12">
                            {{-- Kolom Kiri: Headline Utama & Dua Tombol Aksi --}}
                            <div class="lg:col-span-6">
                                <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl lg:text-[2.75rem] lg:leading-[1.14]">
                                    Ruang belajar yang tepat,
                                    <span class="block">masa depan yang dekat.</span>
                                </h1>

                                <p class="mt-4 max-w-xl text-sm leading-relaxed text-[#E2E8F0] sm:text-base sm:leading-relaxed">
                                    Pendidikan tumbuh dari koneksi. EduConnect mempertemukan siswa, relawan, dan pengelola ruang belajar dalam satu ekosistem yang aman, terbuka, dan berdampak.
                                </p>

                                <div class="mt-7 flex flex-wrap items-center gap-3">
                                    @auth
                                        <a
                                            href="{{ route('dashboard') }}"
                                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-white px-6 py-2.5 text-sm font-bold text-[#123B5D] transition-colors duration-200 hover:bg-[#EAF6F4] active:bg-[#D1EFEA] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                                        >
                                            Buka Dashboard
                                        </a>
                                    @else
                                        <a
                                            href="{{ route('register') }}"
                                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-white px-6 py-2.5 text-sm font-bold text-[#123B5D] transition-colors duration-200 hover:bg-[#EAF6F4] active:bg-[#D1EFEA] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                                        >
                                            Gabung Sekarang
                                        </a>
                                    @endauth

                                    <a
                                        href="{{ route('learning-places.index') }}"
                                        class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-white/60 px-6 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:border-white hover:bg-white/10 active:bg-white/15 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                                    >
                                        Lihat Tempat Belajar
                                    </a>
                                </div>
                            </div>

                            {{-- Kolom Kanan: Satu Foto Tempat Belajar --}}
                            <div class="lg:col-span-6">
                                <div class="overflow-hidden rounded-2xl bg-[#0D2A42] ring-1 ring-white/15">
                                    <div class="aspect-[16/10] w-full">
                                        @if(!empty($heroPlace['image']))
                                            <img
                                                src="{{ $heroPlace['image'] }}"
                                                alt="Suasana belajar di {{ $heroPlace['title'] }}"
                                                width="900"
                                                height="563"
                                                fetchpriority="high"
                                                decoding="async"
                                                class="h-full w-full object-cover"
                                            />
                                        @else
                                            <div class="flex h-full w-full flex-col items-center justify-center bg-[#0D2A42] p-8 text-center text-white">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-[#14B8A6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M12 7v14" />
                                                    <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z" />
                                                </svg>
                                                <p class="mt-3 text-sm font-semibold text-white">Ruang Belajar &amp; Literasi Komunitas</p>
                                                <p class="mt-1 text-xs text-[#E2E8F0]">Terbuka dan ramah untuk seluruh pelajar</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ============================================================
                 B. BARIS IKON KATEGORI CEPAT (3 Kategori Utama)
                 ============================================================ --}}
            <section aria-label="Kategori cepat" class="pb-10 sm:pb-12">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-wrap items-start gap-4 sm:gap-6">
                        <a
                            href="{{ route('learning-places.index') }}"
                            class="group flex min-h-[44px] min-w-[92px] flex-col items-center gap-2 rounded-xl p-1.5 text-center transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                        >
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] text-[#123B5D] transition-colors duration-200 group-hover:border-[#0F766E] group-hover:bg-[#EAF6F4] group-hover:text-[#0F766E]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 7v14" />
                                    <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z" />
                                </svg>
                            </span>
                            <span class="text-xs font-medium text-[#334155] group-hover:text-[#0F766E]">Tempat Belajar</span>
                        </a>

                        <a
                            href="{{ route('reports.index') }}"
                            class="group flex min-h-[44px] min-w-[92px] flex-col items-center gap-2 rounded-xl p-1.5 text-center transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                        >
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] text-[#123B5D] transition-colors duration-200 group-hover:border-[#0F766E] group-hover:bg-[#EAF6F4] group-hover:text-[#0F766E]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                                    <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                                    <path d="M10 9H8" />
                                    <path d="M16 13H8" />
                                    <path d="M16 17H8" />
                                </svg>
                            </span>
                            <span class="text-xs font-medium text-[#334155] group-hover:text-[#0F766E]">Laporan</span>
                        </a>

                        <a
                            href="{{ route('assistance-offers.public') }}"
                            class="group flex min-h-[44px] min-w-[92px] flex-col items-center gap-2 rounded-xl p-1.5 text-center transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                        >
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] text-[#123B5D] transition-colors duration-200 group-hover:border-[#0F766E] group-hover:bg-[#EAF6F4] group-hover:text-[#0F766E]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                </svg>
                            </span>
                            <span class="text-xs font-medium text-[#334155] group-hover:text-[#0F766E]">Bantuan</span>
                        </a>
                    </div>
                </div>
            </section>

            {{-- ============================================================
                 C. TEMPAT BELAJAR UNGGULAN (Katalog 4-Kolom ala Referensi)
                 ============================================================ --}}
            <section id="tempat-unggulan" class="pb-16 sm:pb-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="text-2xl font-bold tracking-tight text-[#123B5D] sm:text-3xl">
                                Ruang belajar untuk setiap langkah.
                            </h2>
                            <p class="mt-1.5 text-sm text-[#475569] sm:text-base">
                                Pilihan tempat terverifikasi yang siap mendukung perjalanan belajarmu.
                            </p>
                        </div>

                        <a
                            href="{{ route('learning-places.index') }}"
                            class="inline-flex min-h-[44px] items-center gap-1.5 self-start rounded-xl border border-[#64748B] bg-white px-4 py-2 text-sm font-semibold text-[#123B5D] transition-colors duration-200 hover:border-[#0F766E] hover:bg-[#EAF6F4] hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] sm:self-auto"
                        >
                            <span>Lihat semua tempat</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    </div>

                    {{-- Formulir Pencarian dengan Label Terlihat (R-39) --}}
                    <form
                        action="{{ route('learning-places.index') }}"
                        method="GET"
                        role="search"
                        aria-label="Cari tempat belajar"
                        class="mt-6 rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-4"
                    >
                        <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-12">
                            <div class="sm:col-span-5">
                                <label for="search-keyword" class="mb-1.5 block text-xs font-semibold text-[#334155]">
                                    Kata kunci
                                </label>
                                <input
                                    type="text"
                                    id="search-keyword"
                                    name="q"
                                    placeholder="Perpustakaan, rumah belajar, atau Wi-Fi"
                                    class="min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-sm text-[#123B5D] placeholder:text-[#64748B] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                                />
                            </div>

                            <div class="sm:col-span-3">
                                <label for="search-location" class="mb-1.5 block text-xs font-semibold text-[#334155]">
                                    Kota
                                </label>
                                <select
                                    id="search-location"
                                    name="kota"
                                    class="min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-sm font-medium text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                                >
                                    <option value="">Semua kota</option>
                                    @foreach($locations as $city)
                                        <option value="{{ $city }}">{{ $city }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label for="search-price" class="mb-1.5 block text-xs font-semibold text-[#334155]">
                                    Biaya
                                </label>
                                <select
                                    id="search-price"
                                    name="harga"
                                    class="min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-sm font-medium text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                                >
                                    <option value="">Semua biaya</option>
                                    <option value="gratis">Gratis</option>
                                    <option value="berbayar">Berbayar</option>
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <button
                                    type="submit"
                                    class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-[#0F766E] px-5 py-2 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#123B5D] active:bg-[#0D2A42] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                                >
                                    Temukan
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- Grid 4 Kartu Tempat Belajar atau Empty State --}}
                    @if($featuredPlaces->isNotEmpty())
                        <div class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach($featuredPlaces->take(4) as $place)
                                <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white transition-colors duration-200 hover:border-[#0F766E]/60">
                                    <a href="{{ route('learning-places.show', $place['slug']) }}" class="relative block aspect-[16/10] overflow-hidden bg-[#F1F5F9]">
                                        @if(!empty($place['image']))
                                            <img
                                                src="{{ $place['image'] }}"
                                                alt="Foto {{ $place['title'] }}"
                                                width="900"
                                                height="563"
                                                loading="lazy"
                                                decoding="async"
                                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                            />
                                        @else
                                            <div class="flex h-full w-full items-center justify-center bg-[#EAF6F4] text-[#0F766E]">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M12 7v14" />
                                                    <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z" />
                                                </svg>
                                            </div>
                                        @endif

                                        <span class="absolute top-3 left-3 inline-flex items-center rounded-md bg-[#123B5D] px-2.5 py-1 text-[11px] font-semibold text-white">
                                            {{ $place['category'] }}
                                        </span>
                                    </a>

                                    <div class="flex flex-1 flex-col p-4">
                                        <h3 class="line-clamp-2 text-base font-bold leading-snug text-[#123B5D] transition-colors group-hover:text-[#0F766E]">
                                            <a href="{{ route('learning-places.show', $place['slug']) }}" class="focus:outline-none focus-visible:underline">
                                                {{ $place['title'] }}
                                            </a>
                                        </h3>

                                        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-[#475569]">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-[#0F766E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M20 10c0 5-5.5 10-7.4 11.8a1 1 0 0 1-1.2 0C9.5 20 4 15 4 10a8 8 0 1 1 16 0Z" />
                                                <circle cx="12" cy="10" r="2.5" />
                                            </svg>
                                            <span class="truncate">{{ $place['location'] }}</span>
                                        </p>

                                        <p class="mt-2.5 mb-4 line-clamp-2 text-xs leading-relaxed text-[#475569]">
                                            {{ $place['description'] ?: 'Ruang belajar terverifikasi yang siap diakses oleh pelajar.' }}
                                        </p>

                                        <div class="mt-auto flex items-center justify-between border-t border-[#E2E8F0] pt-3">
                                            <span class="text-xs font-bold text-[#0F766E]">
                                                {{ ($place['is_free'] ?? true) ? 'Gratis' : ($place['cost'] ?? 'Hubungi pengelola') }}
                                            </span>
                                            <a
                                                href="{{ route('learning-places.show', $place['slug']) }}"
                                                class="inline-flex min-h-[44px] items-center text-xs font-semibold text-[#123B5D] hover:text-[#0F766E] focus:outline-none focus-visible:underline"
                                            >
                                                Lihat detail
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        {{-- Empty State --}}
                        <div class="mt-8 flex flex-col items-center justify-center rounded-2xl border border-dashed border-[#64748B] bg-[#F8FAFC] px-6 py-12 text-center">
                            <h3 class="text-lg font-bold text-[#123B5D]">
                                Tempat belajar sedang disiapkan
                            </h3>
                            <p class="mt-1.5 max-w-md text-sm leading-relaxed text-[#475569]">
                                Belum ada ruang belajar yang tampil karena tim kami sedang memverifikasi data terbaru. Kamu bisa mendaftarkan ruang belajar baru atau kembali beberapa saat lagi.
                            </p>
                            <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                                <a
                                    href="{{ route('register', ['role' => 'pengelola']) }}"
                                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#123B5D]"
                                >
                                    Daftarkan Ruang Belajar
                                </a>
                                @if($isEmptyPreview ?? false)
                                    <a
                                        href="{{ route('home') }}"
                                        class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-[#64748B] bg-white px-4 py-2.5 text-sm font-semibold text-[#123B5D] transition-colors hover:bg-[#F1F5F9]"
                                    >
                                        Tampilkan Data Contoh
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </section>

            {{-- ============================================================
                 D. RINGKASAN DATA DIREKTORI (Inline Strip, bukan 4 kartu kembar)
                 ============================================================ --}}
            <section aria-label="Statistik EduConnect" class="border-y border-[#E2E8F0] bg-[#F8FAFC] py-8 sm:py-10">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <dl class="grid grid-cols-2 gap-y-6 gap-x-8 divide-[#E2E8F0] lg:grid-cols-4 lg:divide-x">
                        <div class="lg:pr-6">
                            <dd class="text-3xl font-extrabold tracking-tight text-[#123B5D]">
                                {{ $stats['total_places'] }}
                            </dd>
                            <dt class="mt-1 text-sm font-medium text-[#475569]">
                                Tempat belajar terverifikasi
                            </dt>
                        </div>

                        <div class="lg:px-6">
                            <dd class="text-3xl font-extrabold tracking-tight text-[#123B5D]">
                                {{ $stats['total_cities'] }}
                            </dd>
                            <dt class="mt-1 text-sm font-medium text-[#475569]">
                                Kota dan kabupaten terhubung
                            </dt>
                        </div>

                        <div class="lg:px-6">
                            <dd class="text-3xl font-extrabold tracking-tight text-[#123B5D]">
                                {{ $stats['verified_percentage'] }}%
                            </dd>
                            <dt class="mt-1 text-sm font-medium text-[#475569]">
                                Lokasi lolos verifikasi
                            </dt>
                        </div>

                        <div class="lg:pl-6">
                            <dd class="text-3xl font-extrabold tracking-tight text-[#123B5D]">
                                {{ $stats['contribution_ways'] }}
                            </dd>
                            <dt class="mt-1 text-sm font-medium text-[#475569]">
                                Peran aktif di ekosistem
                            </dt>
                        </div>
                    </dl>
                </div>
            </section>

            {{-- ============================================================
                 E. PERAN PENGGUNA (Komposisi Asimetris: 1 Anchor + 2 Baris)
                 ============================================================ --}}
            <section id="peran-pengguna" class="py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="max-w-2xl">
                        <h2 class="text-2xl font-bold tracking-tight text-[#123B5D] sm:text-3xl">
                            Satu ekosistem, banyak cara untuk membuat perubahan.
                        </h2>
                        <p class="mt-2 text-sm leading-relaxed text-[#475569] sm:text-base">
                            Pilih peran yang paling sesuai dengan kebutuhan belajarmu atau kontribusi yang ingin kamu berikan.
                        </p>
                    </div>

                    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-12">
                        {{-- Anchor Utama: Pelajar (5 Kolom) --}}
                        <div class="selection-on-dark flex flex-col justify-between rounded-2xl bg-[#123B5D] p-7 text-white lg:col-span-5">
                            <div>
                                <p class="text-xs font-semibold text-[#E2E8F0]">Untuk pelajar</p>
                                <h3 class="mt-2 text-2xl font-bold text-white">
                                    Saya ingin belajar
                                </h3>
                                <p class="mt-3 text-sm leading-relaxed text-[#E2E8F0]">
                                    Temukan ruang belajar yang nyaman, cek fasilitas dan jadwal buka, serta ajukan laporan kebutuhan pendidikan saat membutuhkan dukungan.
                                </p>
                            </div>
                            <div class="mt-8">
                                <a
                                    href="{{ route('learning-places.index') }}"
                                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-[#123B5D] transition-colors hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                                >
                                    Cari tempat belajar
                                </a>
                            </div>
                        </div>

                        {{-- Dua Peran Pendukung: Baris Horizontal Bertumpuk (7 Kolom) --}}
                        <div class="flex flex-col gap-6 lg:col-span-7">
                            <div class="flex flex-col justify-between gap-5 rounded-2xl border border-[#E2E8F0] bg-white p-6 sm:flex-row sm:items-center">
                                <div class="max-w-md">
                                    <p class="text-xs font-semibold text-[#0F766E]">Untuk relawan</p>
                                    <h3 class="mt-1 text-lg font-bold text-[#123B5D]">
                                        Saya ingin membantu
                                    </h3>
                                    <p class="mt-1.5 text-sm leading-relaxed text-[#475569]">
                                        Bagikan keahlian, waktu, atau sumber daya kepada siswa dan komunitas yang membutuhkan.
                                    </p>
                                </div>
                                <a
                                    href="{{ route('register', ['role' => 'relawan']) }}"
                                    class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-xl border border-[#64748B] bg-white px-5 py-2.5 text-sm font-semibold text-[#123B5D] transition-colors hover:border-[#0F766E] hover:bg-[#EAF6F4] hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                                >
                                    Jadi relawan
                                </a>
                            </div>

                            <div class="flex flex-col justify-between gap-5 rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-6 sm:flex-row sm:items-center">
                                <div class="max-w-md">
                                    <p class="text-xs font-semibold text-[#0F766E]">Untuk pengelola lokasi</p>
                                    <h3 class="mt-1 text-lg font-bold text-[#123B5D]">
                                        Saya mengelola ruang
                                    </h3>
                                    <p class="mt-1.5 text-sm leading-relaxed text-[#475569]">
                                        Perkenalkan perpustakaan, taman baca, atau rumah belajarmu agar lebih mudah dijangkau siswa dan relawan.
                                    </p>
                                </div>
                                <a
                                    href="{{ route('register', ['role' => 'pengelola']) }}"
                                    class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-xl bg-[#123B5D] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#123B5D]"
                                >
                                    Daftarkan tempat
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ============================================================
                 F. ALUR PENGGUNAAN (Editorial Two-Column List, bukan 3 kotak)
                 ============================================================ --}}
            <section id="cara-kerja" class="border-t border-[#E2E8F0] bg-[#F8FAFC] py-16 sm:py-20">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">
                        <div class="lg:col-span-5">
                            <h2 class="text-2xl font-bold tracking-tight text-[#123B5D] sm:text-3xl">
                                Dari mencari ruang hingga menciptakan dampak.
                            </h2>
                            <p class="mt-3 text-sm leading-relaxed text-[#475569] sm:text-base">
                                Alur EduConnect dibuat langsung ke inti agar pelajar, relawan, dan pengelola dapat saling terhubung tanpa prosedur rumit.
                            </p>
                        </div>

                        <ol class="divide-y divide-[#E2E8F0] border-y border-[#E2E8F0] lg:col-span-7">
                            <li class="flex gap-4 py-5">
                                <span class="w-7 shrink-0 text-base font-bold text-[#0F766E]">1.</span>
                                <div>
                                    <h3 class="text-base font-bold text-[#123B5D]">Temukan ruang yang sesuai</h3>
                                    <p class="mt-1 text-sm leading-relaxed text-[#475569]">
                                        Saring direktori berdasarkan kota, kategori, dan biaya akses untuk melihat tempat belajar terdekat.
                                    </p>
                                </div>
                            </li>
                            <li class="flex gap-4 py-5">
                                <span class="w-7 shrink-0 text-base font-bold text-[#0F766E]">2.</span>
                                <div>
                                    <h3 class="text-base font-bold text-[#123B5D]">Pastikan informasi terverifikasi</h3>
                                    <p class="mt-1 text-sm leading-relaxed text-[#475569]">
                                        Setiap tempat melewati peninjauan admin agar alamat, jadwal, dan fasilitas yang tampil akurat.
                                    </p>
                                </div>
                            </li>
                            <li class="flex gap-4 py-5">
                                <span class="w-7 shrink-0 text-base font-bold text-[#0F766E]">3.</span>
                                <div>
                                    <h3 class="text-base font-bold text-[#123B5D]">Terhubung lewat laporan dan bantuan</h3>
                                    <p class="mt-1 text-sm leading-relaxed text-[#475569]">
                                        Pelajar dan pengelola dapat mencatat kebutuhan belajar, lalu relawan mengajukan penawaran bantuan secara langsung.
                                    </p>
                                </div>
                            </li>
                        </ol>
                    </div>
                </div>
            </section>

            {{-- ============================================================
                 G. CTA PENUTUP (Horizontal Banner)
                 ============================================================ --}}
            <section id="cta-penutup" class="bg-white py-14 sm:py-16">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="selection-on-dark flex flex-col items-start justify-between gap-6 rounded-3xl bg-[#123B5D] px-6 py-10 text-white sm:px-10 lg:flex-row lg:items-center lg:px-14">
                        <div class="max-w-xl">
                            <h2 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                                Ada banyak cara untuk ikut membuka akses pendidikan.
                            </h2>
                            <p class="mt-2 text-sm leading-relaxed text-[#E2E8F0] sm:text-base">
                                Bergabung sebagai relawan atau daftarkan ruang belajar yang kamu kelola.
                            </p>
                        </div>

                        <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                            <a
                                href="{{ route('register', ['role' => 'relawan']) }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-white px-6 py-2.5 text-sm font-bold text-[#123B5D] transition-colors hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                            >
                                Jadi Relawan
                            </a>
                            <a
                                href="{{ route('register', ['role' => 'pengelola']) }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-white/60 px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:border-white hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                            >
                                Daftarkan Tempat
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        {{-- Footer --}}
        <x-footer />

        @stack('scripts')
    </body>
</html>
