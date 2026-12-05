@php
    $reportStatusStyles = [
        'Menunggu' => 'bg-slate-100 text-slate-800 border-slate-300',
        'Dalam Proses' => 'bg-amber-50 text-amber-900 border-amber-300',
        'Selesai' => 'bg-[#EAF6F4] text-[#0F766E] border-[#14B8A6]/40',
        'Ditolak' => 'bg-red-50 text-red-800 border-red-300',
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard Siswa - EduConnect</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans antialiased">
        <x-student-layout active="dashboard" title="Ringkasan">
            {{-- Hero Sambutan (selaras dengan Dashboard Relawan) --}}
            <section class="relative overflow-hidden rounded-3xl bg-[#123B5D] p-6 text-white shadow-sm sm:p-9">
                <div class="relative max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-[#99F6E4]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#5EEAD4]" aria-hidden="true"></span>
                        Ruang belajar Anda
                    </span>
                    <h2 class="mt-5 text-2xl font-extrabold tracking-tight sm:text-3xl">Halo, {{ $user->display_name }}!</h2>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-[#E2E8F0] sm:text-base">
                        Temukan tempat belajar terverifikasi di sekitarmu, ajukan kebutuhan pendidikan, atau terima bantuan langsung dari relawan.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a
                            href="{{ route('reports.create') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#0F766E] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0D9488] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                        >
                            Ajukan Kebutuhan
                        </a>
                        <a
                            href="{{ route('learning-places.index') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-white/30 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                        >
                            Cari Tempat Belajar
                        </a>
                    </div>
                </div>
            </section>

            {{-- 3 Kartu Statistik Utama (selaras dengan Dashboard Relawan) --}}
            <section aria-label="Statistik siswa" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#475569]">Laporan saya</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF6F4] text-[#0F766E]" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="16" y1="13" x2="8" y2="13" />
                                <line x1="16" y1="17" x2="8" y2="17" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold tracking-tight text-[#123B5D]">{{ $studentStats['my_reports_total'] }}</p>
                    <p class="mt-1 text-xs text-[#475569]">
                        {{ $studentStats['my_reports_processing'] }} diproses &middot; {{ $studentStats['my_reports_completed'] }} selesai
                    </p>
                    <a href="{{ route('reports.index') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline">
                        Pantau status laporan
                    </a>
                </article>

                <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#475569]">Penawaran bantuan</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-700" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m8 12 3 3 5-6" />
                                <path d="M20 7v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2Z" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold tracking-tight text-[#123B5D]">{{ $studentStats['open_offers_count'] }}</p>
                    <p class="mt-1 text-xs text-[#475569]">Bantuan relawan siap diterima</p>
                    <a href="{{ route('assistance-offers.public') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline">
                        Lihat penawaran terbuka
                    </a>
                </article>

                <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:col-span-2 xl:col-span-1">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#475569]">Lokasi belajar</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold tracking-tight text-[#123B5D]">{{ $studentStats['locations_count'] }}</p>
                    <p class="mt-1 text-xs text-[#475569]">Ruang belajar terverifikasi</p>
                    <a href="{{ route('learning-places.index') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline">
                        Jelajahi direktori
                    </a>
                </article>
            </section>

            {{-- 2 Kartu Pintasan Utama (selaras dengan Dashboard Relawan) --}}
            <section class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
                <a
                    href="{{ route('reports.create') }}"
                    class="group rounded-2xl border border-[#E2E8F0] bg-white p-6 transition hover:-translate-y-0.5 hover:border-[#99D5CF] hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0F766E]">Kebutuhan belajar</p>
                            <h3 class="mt-2 text-lg font-bold text-[#123B5D]">Laporkan kebutuhan pendidikan</h3>
                            <p class="mt-2 text-sm leading-6 text-[#475569]">Sampaikan kebutuhan buku, alat tulis, bimbingan belajar, atau fasilitas agar relawan dapat membantu.</p>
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
                    href="{{ route('assistance-offers.public') }}"
                    class="group rounded-2xl border border-[#E2E8F0] bg-white p-6 transition hover:-translate-y-0.5 hover:border-[#99D5CF] hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0F766E]">Dukungan relawan</p>
                            <h3 class="mt-2 text-lg font-bold text-[#123B5D]">Terima penawaran bantuan terbuka</h3>
                            <p class="mt-2 text-sm leading-6 text-[#475569]">Lihat daftar bantuan yang ditawarkan relawan secara langsung dan terima yang paling sesuai dengan kebutuhanmu.</p>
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

            {{-- Daftar Ringkas Laporan Saya & Bantuan/Tempat Belajar --}}
            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
                {{-- Laporan Kebutuhan Saya --}}
                <section aria-labelledby="my-reports-heading" class="rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-sm lg:col-span-7">
                    <div class="flex items-center justify-between gap-3 border-b border-[#E2E8F0] pb-4">
                        <div>
                            <h3 id="my-reports-heading" class="text-base font-bold text-[#123B5D]">Laporan Kebutuhan Saya</h3>
                            <p class="mt-0.5 text-xs text-[#475569]">Perkembangan laporan terbaru dan penawaran relawan yang masuk.</p>
                        </div>
                        <a href="{{ route('reports.index') }}" class="text-xs font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline">
                            Semua Laporan
                        </a>
                    </div>

                    <div class="mt-4 divide-y divide-[#E2E8F0]">
                        @forelse ($myReports as $report)
                            <article class="flex flex-col justify-between gap-3 py-3.5 first:pt-0 last:pb-0 sm:flex-row sm:items-center">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-md bg-[#F1F5F9] px-2.5 py-0.5 text-xs font-semibold text-[#123B5D]">
                                            {{ $report->category }}
                                        </span>
                                        <span class="inline-flex items-center rounded-md border px-2.5 py-0.5 text-xs font-semibold {{ $reportStatusStyles[$report->status] ?? 'bg-slate-100 text-slate-800 border-slate-300' }}">
                                            {{ $report->status }}
                                        </span>
                                        @if ($report->assistance_offers_count > 0)
                                            <span class="text-xs font-semibold text-[#0F766E]">
                                                {{ $report->assistance_offers_count }} penawaran
                                            </span>
                                        @endif
                                    </div>
                                    <p class="mt-1.5 truncate text-sm font-bold text-[#123B5D]">{{ $report->title }}</p>
                                    <p class="mt-0.5 text-xs text-[#475569]">{{ $report->location }} &middot; {{ $report->created_at->format('d M Y') }}</p>
                                </div>
                                <a
                                    href="{{ route('reports.show', $report) }}"
                                    class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-xl border border-[#CBD5E1] px-4 py-2 text-xs font-semibold text-[#123B5D] transition hover:border-[#0F766E] hover:bg-[#EAF6F4] hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                                >
                                    Kelola
                                </a>
                            </article>
                        @empty
                            <div class="py-8 text-center">
                                <p class="text-sm font-semibold text-[#123B5D]">Belum ada laporan kebutuhan</p>
                                <p class="mt-1 text-xs text-[#475569]">Buat laporan pertamamu agar relawan dapat melihat dan menawarkan bantuan.</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- Kolom Kanan: Bantuan Terbuka + Tempat Belajar Terverifikasi --}}
                <div class="space-y-6 lg:col-span-5">
                    <section aria-labelledby="open-offers-heading" class="rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between gap-2 border-b border-[#E2E8F0] pb-4">
                            <h3 id="open-offers-heading" class="text-base font-bold text-[#123B5D]">Bantuan Relawan Terbuka</h3>
                            <a href="{{ route('assistance-offers.public') }}" class="text-xs font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline">
                                Lihat Semua
                            </a>
                        </div>

                        <div class="mt-4 space-y-3">
                            @forelse ($openOffers as $offer)
                                <article class="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="rounded-md bg-[#EAF6F4] px-2 py-0.5 text-xs font-semibold text-[#0F766E]">{{ $offer->help_type }}</span>
                                        @if ($offer->location)
                                            <span class="truncate text-xs text-[#475569]">{{ $offer->location }}</span>
                                        @endif
                                    </div>
                                    <p class="mt-2 text-sm font-bold text-[#123B5D]">{{ $offer->title ?? 'Penawaran Bantuan Relawan' }}</p>
                                    <div class="mt-3 flex items-center justify-between gap-3">
                                        <span class="truncate text-xs text-[#475569]">{{ $offer->volunteer?->display_name ?? 'Relawan' }}</span>
                                        <form method="POST" action="{{ route('assistance-offers.accept', $offer) }}">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#0F766E] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                                            >
                                                Terima Bantuan
                                            </button>
                                        </form>
                                    </div>
                                </article>
                            @empty
                                <p class="py-4 text-center text-xs text-[#475569]">Belum ada penawaran terbuka saat ini.</p>
                            @endforelse
                        </div>
                    </section>

                    <section aria-labelledby="recommended-places-heading" class="rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between gap-2 border-b border-[#E2E8F0] pb-4">
                            <h3 id="recommended-places-heading" class="text-base font-bold text-[#123B5D]">Tempat Belajar Terverifikasi</h3>
                            <a href="{{ route('learning-places.index') }}" class="text-xs font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline">
                                Direktori
                            </a>
                        </div>

                        <ul class="mt-3 divide-y divide-[#E2E8F0]">
                            @forelse ($recommendedLocations as $location)
                                <li class="py-2.5 first:pt-0 last:pb-0">
                                    <a
                                        href="{{ route('learning-places.show', $location->slug) }}"
                                        class="group flex min-h-[44px] items-center justify-between gap-3 rounded-xl px-2 py-1 transition hover:bg-[#EAF6F4]/60 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                                    >
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-bold text-[#123B5D] group-hover:text-[#0F766E]">{{ $location->name }}</p>
                                            <p class="truncate text-xs text-[#475569]">{{ $location->category }} &middot; {{ $location->city ?? $location->location }}</p>
                                        </div>
                                        <span class="shrink-0 rounded-md bg-[#EAF6F4] px-2.5 py-1 text-xs font-bold text-[#0F766E]">
                                            {{ $location->is_free ? 'Gratis' : $location->cost_info }}
                                        </span>
                                    </a>
                                </li>
                            @empty
                                <li class="py-4 text-center text-xs text-[#475569]">Daftar tempat belajar sedang disiapkan.</li>
                            @endforelse
                        </ul>
                    </section>
                </div>
            </div>
        </x-student-layout>
    </body>
</html>

