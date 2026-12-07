<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Ringkasan Relawan - EduConnect</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans antialiased">
        <x-volunteer-layout active="dashboard" title="Ringkasan">
            <section class="relative overflow-hidden rounded-3xl bg-[#123B5D] p-6 text-white shadow-sm sm:p-9">
                <div class="relative max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-[#99F6E4]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#5EEAD4]" aria-hidden="true"></span>
                        Ruang kontribusi Anda
                    </span>
                    <h2 class="mt-5 text-2xl font-extrabold tracking-tight sm:text-3xl">Halo, {{ $user->display_name }}!</h2>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-[#E2E8F0] sm:text-base">
                        Setiap bantuan membuka peluang belajar baru. Temukan kebutuhan yang cocok atau pantau penawaran yang sudah Anda kirim.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('relawan.needs.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#0F766E] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0D9488] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]">
                            Jelajahi Kebutuhan
                        </a>
                        <a href="{{ route('assistance-offers.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-white/30 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Buat Penawaran
                        </a>
                    </div>
                </div>
            </section>

            <section aria-label="Statistik relawan" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#475569]">Kebutuhan terbuka</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF6F4] text-[#0F766E]" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18" /><path d="M5 8h14" /><path d="M7 3h10l2 5-7 13L5 8z" /></svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold tracking-tight text-[#123B5D]">{{ $stats['needs_count'] }}</p>
                    <p class="mt-1 text-xs text-[#475569]">Laporan yang menunggu atau dalam proses</p>
                    <a href="{{ route('relawan.needs.index') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline">
                        Lihat kebutuhan
                    </a>
                </article>
                <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#475569]">Penawaran terkirim</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-700" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m8 12 3 3 5-6" /><path d="M20 7v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2Z" /></svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold tracking-tight text-[#123B5D]">{{ $stats['offers_count'] }}</p>
                    <p class="mt-1 text-xs text-[#475569]">Bantuan yang telah Anda tawarkan</p>
                    <a href="{{ route('assistance-offers.index') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline">
                        Pantau penawaran
                    </a>
                </article>
                <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:col-span-2 xl:col-span-1">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#475569]">Lokasi belajar</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" /><circle cx="12" cy="10" r="2.5" /></svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold tracking-tight text-[#123B5D]">{{ $stats['locations_count'] }}</p>
                    <p class="mt-1 text-xs text-[#475569]">Ruang belajar yang terdaftar</p>
                    <a href="{{ route('learning-places.index') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-[#0F766E] hover:text-[#123B5D] focus:outline-none focus-visible:underline">
                        Jelajahi direktori
                    </a>
                </article>
            </section>

            <section class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
                <a href="{{ route('relawan.activity.index') }}" class="group rounded-2xl border border-[#E2E8F0] bg-white p-6 transition hover:-translate-y-0.5 hover:border-[#99D5CF] hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0F766E]">Perjalanan kontribusi</p>
                            <h3 class="mt-2 text-lg font-bold text-[#123B5D]">Lihat aktivitas terbaru</h3>
                            <p class="mt-2 text-sm leading-6 text-[#475569]">Tinjau pengajuan bantuan, status penawaran, dan laporan yang terkait.</p>
                        </div>
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF6F4] text-[#0F766E] transition group-hover:bg-[#0F766E] group-hover:text-white" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </span>
                    </div>
                </a>
                <a href="{{ route('relawan.profile.show') }}" class="group rounded-2xl border border-[#E2E8F0] bg-white p-6 transition hover:-translate-y-0.5 hover:border-[#99D5CF] hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0F766E]">Tentang Anda</p>
                            <h3 class="mt-2 text-lg font-bold text-[#123B5D]">Lengkapi profil relawan</h3>
                            <p class="mt-2 text-sm leading-6 text-[#475569]">Pastikan komunitas mengetahui lokasi, institusi, dan keahlian Anda.</p>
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
        </x-volunteer-layout>
    </body>
</html>
