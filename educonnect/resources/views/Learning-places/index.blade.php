<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Direktori tempat belajar terverifikasi di EduConnect. Saring berdasarkan kata kunci, kota atau kabupaten, kecamatan, dan biaya akses.">
    <title>Tempat Belajar - EduConnect</title>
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

    <x-navbar active="tempat-belajar" />

    <main id="main-content" class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">

        {{-- ============================================================
             A. HERO BANNER (Contained Rounded Card selaras Beranda)
             ============================================================ --}}
        <section class="mb-7">
            <div
                class="selection-on-dark overflow-hidden rounded-3xl bg-[#123B5D] px-6 py-8 text-white sm:px-10 sm:py-10 lg:px-12"
                style="background-image: linear-gradient(to right, rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.045) 1px, transparent 1px); background-size: 48px 48px;"
            >
                <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <div class="max-w-2xl">
                        <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl lg:text-4xl">
                            Temukan Ruang Belajar Terbaikmu.
                        </h1>

                        <p class="mt-3 text-sm leading-relaxed text-[#E2E8F0] sm:text-base">
                            Jelajahi perpustakaan, rumah belajar, dan ruang komunitas terverifikasi berdasarkan lokasi, fasilitas, serta biaya akses.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a
                            href="#daftar-tempat"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-[#123B5D] transition-colors duration-200 hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                        >
                            Lihat Direktori
                        </a>

                        @guest
                            <a
                                href="{{ route('register', ['role' => 'pengelola']) }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-white/60 px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:border-white hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                            >
                                Daftarkan Tempat
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </section>

        {{-- ============================================================
             B. PENCARIAN & FILTER (Label Terlihat, selaras Beranda)
             ============================================================ --}}
        <section aria-label="Pencarian dan filter tempat belajar" class="mb-8 rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-4 sm:p-5">
            <form action="{{ route('learning-places.index') }}" method="GET" role="search">
                <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-2 lg:grid-cols-12">
                    <div class="sm:col-span-2 lg:col-span-4">
                        <label for="search-keyword" class="mb-1.5 block text-xs font-semibold text-[#334155]">
                            Kata kunci
                        </label>
                        <input
                            id="search-keyword"
                            type="search"
                            name="q"
                            value="{{ $keyword }}"
                            placeholder="Nama tempat, kategori, atau fasilitas"
                            class="min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-sm text-[#123B5D] placeholder:text-[#64748B] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                        >
                    </div>

                    <div class="lg:col-span-2">
                        <label for="search-city" class="mb-1.5 block text-xs font-semibold text-[#334155]">
                            Kota / Kabupaten
                        </label>
                        <input
                            id="search-city"
                            type="text"
                            name="kota"
                            value="{{ $cityFilter }}"
                            placeholder="Kota Jambi / Muaro Jambi"
                            class="min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-sm text-[#123B5D] placeholder:text-[#64748B] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                        >
                    </div>

                    <div class="lg:col-span-2">
                        <label for="search-subdistrict" class="mb-1.5 block text-xs font-semibold text-[#334155]">
                            Kecamatan
                        </label>
                        <input
                            id="search-subdistrict"
                            type="text"
                            name="kecamatan"
                            value="{{ $subdistrictFilter }}"
                            placeholder="Telanaipura"
                            class="min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-sm text-[#123B5D] placeholder:text-[#64748B] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                        >
                    </div>

                    <div class="lg:col-span-2">
                        <x-custom-select
                            id="search-price"
                            name="harga"
                            label="Biaya"
                            :options="['' => 'Semua biaya', 'gratis' => 'Gratis', 'berbayar' => 'Berbayar']"
                            :selected="$priceFilter"
                            placeholder="Semua biaya"
                        />
                    </div>

                    @if($locationFilter !== '')
                        <input type="hidden" name="lokasi" value="{{ $locationFilter }}">
                    @endif

                    <div class="flex gap-2 sm:col-span-2 lg:col-span-2">
                        <button
                            type="submit"
                            class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-xl bg-[#0F766E] px-4 py-2 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                        >
                            Cari
                        </button>

                        @if(!empty($keyword) || !empty($locationFilter) || !empty($cityFilter) || !empty($subdistrictFilter) || !empty($priceFilter))
                            <a
                                href="{{ route('learning-places.index') }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-sm font-semibold text-[#123B5D] transition-colors hover:bg-[#F1F5F9] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                            >
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </section>

        {{-- ============================================================
             C. DAFTAR TEMPAT BELAJAR
             ============================================================ --}}
        <section id="daftar-tempat" aria-labelledby="daftar-tempat-heading" class="pb-12">
            <div class="mb-6 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <h2 id="daftar-tempat-heading" class="text-xl font-bold tracking-tight text-[#123B5D] sm:text-2xl">
                        Jelajahi Tempat Belajar
                    </h2>
                    <p class="mt-1 text-sm text-[#475569]">
                        Menampilkan {{ $learningPlaces->count() }} tempat belajar tersedia.
                    </p>
                </div>
            </div>

            {{-- Indikator Filter Aktif --}}
            @if(!empty($keyword) || !empty($locationFilter) || !empty($cityFilter) || !empty($subdistrictFilter) || !empty($priceFilter))
                <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#0F766E]/30 bg-[#EAF6F4] px-4 py-3 text-sm text-[#123B5D]">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-semibold">Filter aktif:</span>
                        @if(!empty($keyword))
                            <span class="rounded-md bg-white px-2.5 py-1 text-xs font-semibold text-[#0F766E]">Kata kunci: "{{ $keyword }}"</span>
                        @endif
                        @if(!empty($locationFilter))
                            <span class="rounded-md bg-white px-2.5 py-1 text-xs font-semibold text-[#0F766E]">Lokasi: {{ $locationFilter }}</span>
                        @endif
                        @if(!empty($cityFilter))
                            <span class="rounded-md bg-white px-2.5 py-1 text-xs font-semibold text-[#0F766E]">Kota / Kabupaten: {{ $cityFilter }}</span>
                        @endif
                        @if(!empty($subdistrictFilter))
                            <span class="rounded-md bg-white px-2.5 py-1 text-xs font-semibold text-[#0F766E]">Kecamatan: {{ $subdistrictFilter }}</span>
                        @endif
                        @if($priceFilter === 'gratis' || $priceFilter === 'berbayar')
                            <span class="rounded-md bg-white px-2.5 py-1 text-xs font-semibold text-[#0F766E]">Biaya: {{ ucfirst($priceFilter) }}</span>
                        @endif
                    </div>
                    <a
                        href="{{ route('learning-places.index') }}"
                        class="inline-flex min-h-[36px] items-center text-xs font-bold text-[#0F766E] hover:underline focus:outline-none focus-visible:underline"
                    >
                        Reset Filter
                    </a>
                </div>
            @endif

            {{-- Grid Kartu Tempat Belajar --}}
            @if ($learningPlaces->isNotEmpty())
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($learningPlaces as $place)
                        <x-place-card :place="$place" />
                    @endforeach
                </div>
            @else
                {{-- Empty State --}}
                <div class="rounded-2xl border border-dashed border-[#64748B] bg-[#F8FAFC] px-6 py-12 text-center">
                    <h3 class="text-lg font-bold text-[#123B5D]">
                        Belum Ada Tempat Belajar
                    </h3>

                    <p class="mx-auto mt-1.5 max-w-md text-sm leading-relaxed text-[#475569]">
                        @if(!empty($keyword) || !empty($locationFilter) || !empty($cityFilter) || !empty($subdistrictFilter) || !empty($priceFilter))
                            Tidak ditemukan tempat belajar yang cocok dengan filter pencarianmu. Coba atur ulang filter untuk melihat semua lokasi.
                        @else
                            Saat ini belum ada tempat belajar yang tampil di direktori. Kamu dapat mendaftarkan ruang belajar baru atau kembali beberapa saat lagi.
                        @endif
                    </p>

                    <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                        @if(!empty($keyword) || !empty($locationFilter) || !empty($cityFilter) || !empty($subdistrictFilter) || !empty($priceFilter))
                            <a
                                href="{{ route('learning-places.index') }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#123B5D] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#0F766E]"
                            >
                                Reset Filter
                            </a>
                        @else
                            <a
                                href="{{ route('register', ['role' => 'pengelola']) }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#123B5D]"
                            >
                                Daftarkan Ruang Belajar
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </section>

    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
