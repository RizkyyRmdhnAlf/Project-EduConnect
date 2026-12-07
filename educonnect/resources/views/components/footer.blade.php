<footer class="border-t border-[#E2E8F0] bg-white">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14">
        <div class="flex flex-col justify-between gap-8 lg:flex-row lg:items-center">
            {{-- Brand & Tagline --}}
            <div class="max-w-md">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex min-h-[44px] items-center gap-2.5 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                >
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#123B5D] text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z" />
                            <path d="M22 10v6" />
                            <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5" />
                        </svg>
                    </span>
                    <span class="text-xl font-bold tracking-tight text-[#123B5D]">
                        EduConnect<span class="text-[#0F766E]">.</span>
                    </span>
                </a>
                <p class="mt-3 text-sm leading-relaxed text-[#475569] sm:text-base">
                    Menghubungkan kesempatan, membuka masa depan.
                </p>
            </div>

            {{-- Footer Links (Semua Rute Aktif) --}}
            <nav aria-label="Tautan informasi footer" class="flex flex-wrap items-center gap-x-6 gap-y-2">
                <a
                    href="{{ route('learning-places.index') }}"
                    class="inline-flex min-h-[44px] items-center rounded-lg px-1 text-sm font-medium text-[#334155] transition-colors duration-200 hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                >
                    Tempat Belajar
                </a>
                <a
                    href="{{ route('reports.index') }}"
                    class="inline-flex min-h-[44px] items-center rounded-lg px-1 text-sm font-medium text-[#334155] transition-colors duration-200 hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                >
                    Laporan Kebutuhan
                </a>
                <a
                    href="{{ route('assistance-offers.public') }}"
                    class="inline-flex min-h-[44px] items-center rounded-lg px-1 text-sm font-medium text-[#334155] transition-colors duration-200 hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                >
                    Penawaran Bantuan
                </a>
                <a
                    href="{{ route('home') }}#cara-kerja"
                    class="inline-flex min-h-[44px] items-center rounded-lg px-1 text-sm font-medium text-[#334155] transition-colors duration-200 hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                >
                    Cara Kerja
                </a>
            </nav>
        </div>

        <div class="mt-8 flex flex-col items-start justify-between gap-3 border-t border-[#E2E8F0] pt-6 sm:flex-row sm:items-center">
            <p class="text-xs text-[#475569] sm:text-sm">
                &copy; {{ date('Y') }} EduConnect. Hak cipta dilindungi. Bersama memeratakan akses pendidikan Indonesia.
            </p>
            <p class="text-xs font-medium text-[#475569]">
                Ekosistem Pendidikan Terbuka &amp; Terverifikasi
            </p>
        </div>
    </div>
</footer>
