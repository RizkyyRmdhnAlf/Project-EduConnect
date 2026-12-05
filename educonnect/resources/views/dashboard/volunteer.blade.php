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
                <div class="absolute -right-10 -top-14 h-56 w-56 rounded-full bg-[#14B8A6]/20 blur-2xl" aria-hidden="true"></div>
                <div class="relative max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-[#99F6E4]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#5EEAD4]"></span>
                        Ruang kontribusi Anda
                    </span>
                    <h2 class="mt-5 text-2xl font-extrabold tracking-tight sm:text-3xl">Halo, {{ $user->display_name }}!</h2>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-white/75 sm:text-base">
                        Setiap bantuan membuka peluang belajar baru. Temukan kebutuhan yang cocok atau pantau penawaran yang sudah Anda kirim.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('relawan.needs.index') }}" class="inline-flex items-center justify-center rounded-xl bg-[#14B8A6] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0D9488] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]">
                            Jelajahi Kebutuhan
                        </a>
                        <a href="{{ route('assistance-offers.index') }}" class="inline-flex items-center justify-center rounded-xl border border-white/25 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                            Buat Penawaran
                        </a>
                    </div>
                </div>
            </section>

            <section aria-label="Statistik relawan" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#64748B]">Kebutuhan terbuka</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EAF6F4] text-[#0D9488]" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18" /><path d="M5 8h14" /><path d="M7 3h10l2 5-7 13L5 8z" /></svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold tracking-tight text-[#123B5D]">{{ $stats['needs_count'] }}</p>
                    <a href="{{ route('relawan.needs.index') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-[#0D9488] hover:text-[#123B5D]">Lihat kebutuhan <span aria-hidden="true">→</span></a>
                </article>
                <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#64748B]">Penawaran terkirim</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-700" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m8 12 3 3 5-6" /><path d="M20 7v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2Z" /></svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold tracking-tight text-[#123B5D]">{{ $stats['offers_count'] }}</p>
                    <a href="{{ route('assistance-offers.index') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-[#0D9488] hover:text-[#123B5D]">Pantau penawaran <span aria-hidden="true">→</span></a>
                </article>
                <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:col-span-2 xl:col-span-1">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-[#64748B]">Lokasi belajar</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" /><circle cx="12" cy="10" r="2.5" /></svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-extrabold tracking-tight text-[#123B5D]">{{ $stats['locations_count'] }}</p>
                    <a href="{{ route('learning-places.index') }}" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-[#0D9488] hover:text-[#123B5D]">Jelajahi direktori <span aria-hidden="true">→</span></a>
                </article>
            </section>

            <section class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2">
                <a href="{{ route('relawan.activity.index') }}" class="group rounded-2xl border border-[#E2E8F0] bg-white p-6 transition hover:-translate-y-0.5 hover:border-[#99D5CF] hover:shadow-md">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0D9488]">Perjalanan kontribusi</p>
                            <h3 class="mt-2 text-lg font-bold text-[#123B5D]">Lihat aktivitas terbaru</h3>
                            <p class="mt-2 text-sm leading-6 text-[#64748B]">Tinjau pengajuan bantuan, status penawaran, dan laporan yang terkait.</p>
                        </div>
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF6F4] text-[#0D9488] transition group-hover:bg-[#14B8A6] group-hover:text-white" aria-hidden="true">→</span>
                    </div>
                </a>
                <a href="{{ route('relawan.profile.show') }}" class="group rounded-2xl border border-[#E2E8F0] bg-white p-6 transition hover:-translate-y-0.5 hover:border-[#99D5CF] hover:shadow-md">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0D9488]">Tentang Anda</p>
                            <h3 class="mt-2 text-lg font-bold text-[#123B5D]">Lengkapi profil relawan</h3>
                            <p class="mt-2 text-sm leading-6 text-[#64748B]">Pastikan komunitas mengetahui lokasi, institusi, dan keahlian Anda.</p>
                        </div>
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF6F4] text-[#0D9488] transition group-hover:bg-[#14B8A6] group-hover:text-white" aria-hidden="true">→</span>
                    </div>
                </a>
            </section>
        </x-volunteer-layout>
    </body>
</html>
