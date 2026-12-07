<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Daftar laporan kebutuhan pendidikan di EduConnect. Pantau status penanganan atau ajukan kebutuhan belajarmu.">
    <title>Laporan Kebutuhan Pendidikan - EduConnect</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white font-sans text-[#334155] antialiased">

    <x-app-shell active="laporan" student-active="reports" student-title="Laporan & Status" main-class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">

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
                            Laporan Kebutuhan Pendidikan
                        </h1>

                        <p class="mt-3 text-sm leading-relaxed text-[#E2E8F0] sm:text-base">
                            Temukan berbagai kebutuhan pendidikan yang dilaporkan masyarakat dan pantau perkembangan penanganannya secara langsung.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        @auth
                            @if (auth()->user()->hasRole('pelajar', 'admin'))
                                <a
                                    href="{{ route('reports.create') }}"
                                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-[#123B5D] transition-colors duration-200 hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                                >
                                    Ajukan Kebutuhan
                                </a>
                            @elseif (auth()->user()->hasRole('relawan'))
                                <a
                                    href="{{ route('assistance-offers.index') }}"
                                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-[#123B5D] transition-colors duration-200 hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                                >
                                    Penawaran Saya
                                </a>
                            @endif
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-[#123B5D] transition-colors duration-200 hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                            >
                                Masuk untuk Mengajukan
                            </a>
                        @endauth

                        <a
                            href="{{ route('assistance-offers.public') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-white/60 px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:border-white hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                        >
                            Penawaran Bantuan
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Notifikasi Sukses --}}
        @unless (auth()->check() && auth()->user()->hasRole('pelajar'))
            @if (session('success'))
                <div
                    role="status"
                    aria-live="polite"
                    class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-300 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-900"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                    <p>{{ session('success') }}</p>
                </div>
            @endif
        @endunless

        {{-- ============================================================
             B. RINGKASAN STATUS (Inline Strip selaras Beranda + Filter Cepat)
             ============================================================ --}}
        <section aria-label="Ringkasan status laporan" class="mb-7 rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] px-5 py-4 sm:px-6">
            <dl class="grid grid-cols-2 gap-y-4 gap-x-6 divide-[#E2E8F0] sm:grid-cols-3 lg:grid-cols-5 lg:divide-x">
                <div class="lg:pr-5">
                    <a
                        href="{{ route('reports.index') }}"
                        class="group block rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                    >
                        <dd class="text-2xl font-extrabold tracking-tight text-[#123B5D] group-hover:text-[#0F766E]">
                            {{ $statistics['total'] }}
                        </dd>
                        <dt class="mt-0.5 text-xs font-medium text-[#475569]">
                            Total Laporan
                        </dt>
                    </a>
                </div>

                <div class="lg:px-5">
                    <a
                        href="{{ route('reports.index', ['status' => 'Menunggu']) }}"
                        class="group block rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                    >
                        <dd class="text-2xl font-extrabold tracking-tight text-[#123B5D] group-hover:text-[#0F766E]">
                            {{ $statistics['waiting'] }}
                        </dd>
                        <dt class="mt-0.5 text-xs font-medium text-[#475569]">
                            Menunggu
                        </dt>
                    </a>
                </div>

                <div class="lg:px-5">
                    <a
                        href="{{ route('reports.index', ['status' => 'Dalam Proses']) }}"
                        class="group block rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                    >
                        <dd class="text-2xl font-extrabold tracking-tight text-[#123B5D] group-hover:text-[#0F766E]">
                            {{ $statistics['processing'] }}
                        </dd>
                        <dt class="mt-0.5 text-xs font-medium text-[#475569]">
                            Dalam Proses
                        </dt>
                    </a>
                </div>

                <div class="lg:px-5">
                    <a
                        href="{{ route('reports.index', ['status' => 'Selesai']) }}"
                        class="group block rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                    >
                        <dd class="text-2xl font-extrabold tracking-tight text-[#0F766E]">
                            {{ $statistics['completed'] }}
                        </dd>
                        <dt class="mt-0.5 text-xs font-medium text-[#475569]">
                            Selesai
                        </dt>
                    </a>
                </div>

                <div class="lg:pl-5">
                    <a
                        href="{{ route('reports.index', ['status' => 'Ditolak']) }}"
                        class="group block rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                    >
                        <dd class="text-2xl font-extrabold tracking-tight text-[#991B1B]">
                            {{ $statistics['rejected'] }}
                        </dd>
                        <dt class="mt-0.5 text-xs font-medium text-[#475569]">
                            Ditolak
                        </dt>
                    </a>
                </div>
            </dl>
        </section>

        {{-- ============================================================
             C. PENCARIAN & FILTER (Label Terlihat, selaras Beranda)
             ============================================================ --}}
        <section aria-label="Pencarian dan filter laporan" class="mb-8 rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-4 sm:p-5">
            <form action="{{ route('reports.index') }}" method="GET" role="search">
                <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-12">
                    <div class="sm:col-span-5">
                        <label for="search" class="mb-1.5 block text-xs font-semibold text-[#334155]">
                            Cari laporan
                        </label>
                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Judul, deskripsi, atau lokasi"
                            class="min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-sm text-[#123B5D] placeholder:text-[#64748B] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                        >
                    </div>

                    <div class="sm:col-span-3">
                        <label for="category" class="mb-1.5 block text-xs font-semibold text-[#334155]">
                            Kategori
                        </label>
                        <select
                            name="category"
                            id="category"
                            class="min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-sm font-medium text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                        >
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category }}"
                                    @selected(request('category') == $category)
                                >
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="status" class="mb-1.5 block text-xs font-semibold text-[#334155]">
                            Status
                        </label>
                        <select
                            name="status"
                            id="status"
                            class="min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-sm font-medium text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                        >
                            <option value="">Semua status</option>
                            <option value="Menunggu" @selected(request('status') == 'Menunggu')>Menunggu</option>
                            <option value="Dalam Proses" @selected(request('status') == 'Dalam Proses')>Dalam Proses</option>
                            <option value="Selesai" @selected(request('status') == 'Selesai')>Selesai</option>
                            <option value="Ditolak" @selected(request('status') == 'Ditolak')>Ditolak</option>
                        </select>
                    </div>

                    <div class="flex gap-2 sm:col-span-2">
                        <button
                            type="submit"
                            class="inline-flex min-h-[44px] flex-1 items-center justify-center rounded-xl bg-[#0F766E] px-4 py-2 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                        >
                            Cari
                        </button>

                        @if (request()->hasAny(['search', 'category', 'status']))
                            <a
                                href="{{ route('reports.index') }}"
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
             D. DAFTAR LAPORAN
             ============================================================ --}}
        <section aria-labelledby="daftar-laporan-heading">
            <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <h2 id="daftar-laporan-heading" class="text-xl font-bold tracking-tight text-[#123B5D] sm:text-2xl">
                        Daftar Laporan
                    </h2>
                    <p class="mt-1 text-sm text-[#475569]">
                        Menampilkan {{ $reports->count() }} dari {{ $reports->total() }} laporan.
                    </p>
                </div>
            </div>

            @if ($reports->isNotEmpty())
                <div class="grid grid-cols-1 gap-4">
                    @foreach ($reports as $report)
                        @php
                            $statusClasses = [
                                'Menunggu' => 'bg-[#F1F5F9] text-[#334155]',
                                'Dalam Proses' => 'bg-amber-100 text-amber-900',
                                'Selesai' => 'bg-[#EAF6F4] text-[#0F766E]',
                                'Ditolak' => 'bg-red-100 text-red-900',
                            ];
                        @endphp

                        <article class="group rounded-2xl border border-[#E2E8F0] bg-white p-5 transition-colors duration-200 hover:border-[#0F766E]/60 sm:p-6">
                            <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center rounded-md bg-[#123B5D] px-2.5 py-1 text-xs font-semibold text-white">
                                            {{ $report->category }}
                                        </span>

                                        <span class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-semibold {{ $statusClasses[$report->status] ?? 'bg-[#F1F5F9] text-[#334155]' }}">
                                            {{ $report->status }}
                                        </span>

                                        <span class="inline-flex items-center rounded-md bg-[#EAF6F4] px-2.5 py-1 text-xs font-semibold text-[#0F766E]">
                                            {{ $report->assistance_offers_count ?? 0 }} Penawaran
                                        </span>
                                    </div>

                                    <h3 class="mt-3 text-lg font-bold leading-snug text-[#123B5D] transition-colors group-hover:text-[#0F766E]">
                                        <a href="{{ route('reports.show', $report) }}" class="focus:outline-none focus-visible:underline">
                                            {{ $report->title }}
                                        </a>
                                    </h3>

                                    <p class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-[#475569]">
                                        {{ $report->description }}
                                    </p>

                                    <div class="mt-3.5 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-medium text-[#475569]">
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-[#0F766E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M20 10c0 5-5.5 10-7.4 11.8a1 1 0 0 1-1.2 0C9.5 20 4 15 4 10a8 8 0 1 1 16 0Z" />
                                                <circle cx="12" cy="10" r="2.5" />
                                            </svg>
                                            <span>{{ $report->location }}</span>
                                        </span>

                                        <span class="inline-flex items-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-[#0F766E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M8 2v4" />
                                                <path d="M16 2v4" />
                                                <rect width="18" height="18" x="3" y="4" rx="2" />
                                                <path d="M3 10h18" />
                                            </svg>
                                            <span>{{ $report->created_at->format('d M Y') }}</span>
                                        </span>
                                    </div>
                                </div>

                                <div class="flex shrink-0 items-center">
                                    <a
                                        href="{{ route('reports.show', $report) }}"
                                        class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-[#123B5D] px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2 md:w-auto"
                                    >
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                {{-- Empty State --}}
                <div class="rounded-2xl border border-dashed border-[#64748B] bg-[#F8FAFC] px-6 py-12 text-center">
                    <h3 class="text-lg font-bold text-[#123B5D]">
                        Belum Ada Laporan
                    </h3>

                    <p class="mx-auto mt-1.5 max-w-md text-sm leading-relaxed text-[#475569]">
                        @if (request()->hasAny(['search', 'category', 'status']))
                            Tidak ada laporan yang cocok dengan filter pencarianmu. Coba atur ulang filter untuk melihat semua laporan.
                        @else
                            Belum ada laporan kebutuhan pendidikan yang masuk. Kamu dapat mengajukan kebutuhan baru agar dapat ditindaklanjuti relawan.
                        @endif
                    </p>

                    <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                        @if (request()->hasAny(['search', 'category', 'status']))
                            <a
                                href="{{ route('reports.index') }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#123B5D] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#0F766E]"
                            >
                                Reset Filter
                            </a>
                        @elseif (auth()->check() && auth()->user()->hasRole('pelajar', 'admin'))
                            <a
                                href="{{ route('reports.create') }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#123B5D]"
                            >
                                Ajukan Kebutuhan
                            </a>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#123B5D]"
                            >
                                Masuk untuk Mengajukan
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Pagination --}}
            @if ($reports->hasPages())
                <div class="mt-8">
                    {{ $reports->links() }}
                </div>
            @endif
        </section>

    </x-app-shell>

</body>
</html>
