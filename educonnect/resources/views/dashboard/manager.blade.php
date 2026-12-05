<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard Pengelola - EduConnect</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans antialiased">
        <x-manager-layout active="dashboard" title="Dashboard Pengelola Tempat Belajar">
            {{-- Hero Sambutan (selaras dengan Dashboard Siswa) --}}
            <section class="relative overflow-hidden rounded-3xl bg-[#123B5D] p-6 text-white shadow-sm sm:p-9">
                <div class="relative max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-[#99F6E4]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#5EEAD4]" aria-hidden="true"></span>
                        Ruang pengelola Anda
                    </span>
                    <h2 class="mt-5 text-2xl font-extrabold tracking-tight sm:text-3xl">Halo, {{ $user->display_name }}!</h2>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-[#E2E8F0] sm:text-base">
                        Kelola tempat belajar, perbarui jadwal dan biaya akses, atau ajukan kebutuhan bantuan untuk komunitas belajarmu.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a
                            href="{{ route('manager.locations.create') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#0F766E] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0D9488] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                        >
                            Tambah Tempat Belajar
                        </a>
                        <a
                            href="{{ route('manager.needs.index') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-white/30 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                        >
                            Ajukan Kebutuhan Bantuan
                        </a>
                    </div>
                </div>
            </section>

            {{-- 4 Kartu Statistik Utama --}}
            <section aria-label="Ringkasan pengelola" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#475569]">Tempat belajar saya</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF6F4] text-[#0F766E]" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                                <path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2" />
                                <path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold tracking-tight text-[#123B5D]">{{ $stats['locations_count'] }}</p>
                    <a href="{{ route('manager.locations.index') }}" class="mt-2 inline-flex items-center text-xs font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline">
                        Kelola tempat belajar
                    </a>
                </article>

                <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#475569]">Menunggu verifikasi</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-800" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold tracking-tight text-[#123B5D]">{{ $stats['pending_locations_count'] }}</p>
                    <p class="mt-2 text-xs text-[#475569]">Perlu ditinjau admin</p>
                </article>

                <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#475569]">Laporan kebutuhan</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-700" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="16" y1="13" x2="8" y2="13" />
                                <line x1="16" y1="17" x2="8" y2="17" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold tracking-tight text-[#123B5D]">{{ $stats['needs_count'] }}</p>
                    <a href="{{ route('manager.needs.index') }}" class="mt-2 inline-flex items-center text-xs font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline">
                        Lihat laporan kebutuhan
                    </a>
                </article>

                <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#475569]">Tawaran bantuan</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m8 12 3 3 5-6" />
                                <path d="M20 7v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2Z" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold tracking-tight text-[#123B5D]">{{ $stats['offers_count'] }}</p>
                    <a href="{{ route('assistance-offers.public') }}" class="mt-2 inline-flex items-center text-xs font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline">
                        Lihat penawaran terbuka
                    </a>
                </article>
            </section>

            {{-- 2 Kartu Pintasan Utama --}}
            <section class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
                <a
                    href="{{ route('manager.locations.create') }}"
                    class="group rounded-2xl border border-[#E2E8F0] bg-white p-6 transition hover:-translate-y-0.5 hover:border-[#99D5CF] hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0F766E]">Direktori ruang</p>
                            <h3 class="mt-2 text-lg font-bold text-[#123B5D]">Daftarkan tempat belajar baru</h3>
                            <p class="mt-2 text-sm leading-6 text-[#475569]">Tambahkan foto, titik peta, jadwal operasional, dan biaya akses ruang belajar yang Anda kelola.</p>
                        </div>
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF6F4] text-[#0F766E] transition group-hover:bg-[#0F766E] group-hover:text-white" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </span>
                    </div>
                </a>

                <a
                    href="{{ route('manager.needs.index') }}"
                    class="group rounded-2xl border border-[#E2E8F0] bg-white p-6 transition hover:-translate-y-0.5 hover:border-[#99D5CF] hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0F766E]">Kolaborasi relawan</p>
                            <h3 class="mt-2 text-lg font-bold text-[#123B5D]">Ajukan &amp; pantau kebutuhan bantuan</h3>
                            <p class="mt-2 text-sm leading-6 text-[#475569]">Sampaikan kebutuhan relawan pengajar, buku, atau fasilitas belajar untuk ditindaklanjuti komunitas.</p>
                        </div>
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF6F4] text-[#0F766E] transition group-hover:bg-[#0F766E] group-hover:text-white" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </span>
                    </div>
                </a>
            </section>

            {{-- Ringkasan Terbaru (2 Kolom) --}}
            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
                <section aria-labelledby="recent-locations-heading" class="rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-sm lg:col-span-7">
                    <div class="flex items-center justify-between gap-3 border-b border-[#E2E8F0] pb-4">
                        <div>
                            <h3 id="recent-locations-heading" class="text-base font-bold text-[#123B5D]">Tempat Belajar Terbaru</h3>
                            <p class="mt-0.5 text-xs text-[#475569]">Ringkasan lokasi belajar yang sedang Anda kelola.</p>
                        </div>
                        <a href="{{ route('manager.locations.index') }}" class="text-xs font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline">
                            Kelola Semua
                        </a>
                    </div>

                    <div class="mt-4 divide-y divide-[#E2E8F0]">
                        @forelse ($recentLocations as $location)
                            <div class="flex flex-col justify-between gap-3 py-3.5 first:pt-0 last:pb-0 sm:flex-row sm:items-center">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-[#123B5D]">{{ $location->name }}</p>
                                    <p class="mt-0.5 truncate text-xs text-[#475569]">{{ $location->category }} &middot; {{ $location->city ?? $location->location }}</p>
                                </div>
                                <span @class([
                                    'inline-flex shrink-0 items-center rounded-md border px-2.5 py-1 text-xs font-bold',
                                    'bg-amber-50 text-amber-900 border-amber-300' => $location->publication_status === 'Menunggu',
                                    'bg-[#EAF6F4] text-[#0F766E] border-[#14B8A6]/40' => $location->publication_status === 'Terverifikasi',
                                    'bg-red-50 text-red-800 border-red-300' => $location->publication_status === 'Ditolak',
                                    'bg-slate-100 text-slate-800 border-slate-300' => ! in_array($location->publication_status, ['Menunggu', 'Terverifikasi', 'Ditolak'], true),
                                ])>{{ $location->publication_status }}</span>
                            </div>
                        @empty
                            <div class="py-8 text-center">
                                <p class="text-sm font-semibold text-[#123B5D]">Belum ada tempat belajar</p>
                                <p class="mt-1 text-xs text-[#475569]">Daftarkan tempat belajar pertama Anda agar pelajar dapat menemukannya.</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                <section aria-labelledby="recent-needs-heading" class="rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-sm lg:col-span-5">
                    <div class="flex items-center justify-between gap-3 border-b border-[#E2E8F0] pb-4">
                        <div>
                            <h3 id="recent-needs-heading" class="text-base font-bold text-[#123B5D]">Kebutuhan Terbaru</h3>
                            <p class="mt-0.5 text-xs text-[#475569]">Status pengajuan bantuan terakhir.</p>
                        </div>
                        <a href="{{ route('manager.needs.index') }}" class="text-xs font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="mt-4 divide-y divide-[#E2E8F0]">
                        @forelse ($recentNeeds as $need)
                            <div class="py-3.5 first:pt-0 last:pb-0">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="truncate text-sm font-bold text-[#123B5D]">{{ $need->title ?: $need->category }}</p>
                                    <span class="shrink-0 rounded-md bg-[#EAF6F4] px-2 py-0.5 text-xs font-semibold text-[#0F766E]">{{ $need->need_status }}</span>
                                </div>
                                <p class="mt-1 text-xs text-[#475569]">{{ $need->category }} &middot; {{ $need->assistance_offers_count }} tawaran</p>
                            </div>
                        @empty
                            <p class="py-8 text-center text-xs text-[#475569]">Belum ada laporan kebutuhan yang diajukan.</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </x-manager-layout>
    </body>
</html>
