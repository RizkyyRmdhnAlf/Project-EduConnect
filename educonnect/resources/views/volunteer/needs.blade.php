<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Kebutuhan Tersedia - EduConnect</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans antialiased">
        <x-volunteer-layout active="needs" title="Kebutuhan Tersedia">
            <section class="mb-6 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:p-6">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0D9488]">Temukan cara untuk membantu</p>
                        <h2 class="mt-1 text-xl font-bold text-[#123B5D]">Kebutuhan pendidikan</h2>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-[#64748B]">Telusuri laporan komunitas dan pilih kebutuhan yang sesuai dengan waktu serta kemampuan Anda.</p>
                    </div>
                    <a href="{{ route('assistance-offers.index') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl border border-[#14B8A6] px-4 py-2.5 text-sm font-semibold text-[#0F766E] transition hover:bg-[#EAF6F4]">Buat penawaran mandiri</a>
                </div>
            </section>

            @if (session('success'))
                <div role="status" aria-live="polite" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
            @endif

            <section aria-label="Ringkasan kebutuhan" class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ([
                    ['label' => 'Total laporan', 'value' => $statistics['total'], 'color' => 'text-[#123B5D]'],
                    ['label' => 'Menunggu', 'value' => $statistics['waiting'], 'color' => 'text-slate-700'],
                    ['label' => 'Dalam proses', 'value' => $statistics['processing'], 'color' => 'text-amber-700'],
                    ['label' => 'Selesai', 'value' => $statistics['completed'], 'color' => 'text-emerald-700'],
                ] as $statistic)
                    <article class="rounded-2xl border border-[#E2E8F0] bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-[#64748B]">{{ $statistic['label'] }}</p>
                        <p class="mt-2 text-2xl font-extrabold {{ $statistic['color'] }}">{{ $statistic['value'] }}</p>
                    </article>
                @endforeach
            </section>

            <section class="mb-6 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                <form action="{{ route('relawan.needs.index') }}" method="GET">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                        <div class="md:col-span-2">
                            <label for="search" class="mb-1.5 block text-sm font-semibold text-[#334155]">Cari laporan</label>
                            <input id="search" name="search" type="search" value="{{ request('search') }}" placeholder="Judul, deskripsi, atau lokasi" class="w-full rounded-xl border border-[#CBD5E1] px-4 py-3 text-sm outline-none transition focus:border-[#14B8A6] focus:ring-2 focus:ring-[#14B8A6]/20">
                        </div>
                        <div>
                            <label for="category" class="mb-1.5 block text-sm font-semibold text-[#334155]">Kategori</label>
                            <select id="category" name="category" class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#14B8A6]">
                                <option value="">Semua kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="status" class="mb-1.5 block text-sm font-semibold text-[#334155]">Status</label>
                            <select id="status" name="status" class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm outline-none transition focus:border-[#14B8A6]">
                                <option value="">Semua status</option>
                                @foreach (['Menunggu', 'Dalam Proses', 'Selesai', 'Ditolak'] as $status)
                                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-wrap justify-end gap-2">
                        <a href="{{ route('relawan.needs.index') }}" class="rounded-xl border border-[#CBD5E1] px-4 py-2.5 text-sm font-semibold text-[#64748B] transition hover:bg-[#F8FAFC]">Atur ulang</a>
                        <button type="submit" class="rounded-xl bg-[#123B5D] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#0D2B45]">Cari kebutuhan</button>
                    </div>
                </form>
            </section>

            <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
                <div>
                    <h2 class="text-lg font-bold text-[#123B5D]">Laporan tersedia</h2>
                    <p class="mt-1 text-sm text-[#64748B]">Menampilkan {{ $reports->count() }} dari {{ $reports->total() }} laporan.</p>
                </div>
            </div>

            @forelse ($reports as $report)
                @php
                    $statusClasses = [
                        'Menunggu' => 'bg-slate-100 text-slate-700',
                        'Dalam Proses' => 'bg-amber-50 text-amber-700',
                        'Selesai' => 'bg-emerald-50 text-emerald-700',
                        'Ditolak' => 'bg-red-50 text-red-700',
                    ];
                @endphp
                <article class="mb-4 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm transition hover:border-[#99D5CF] hover:shadow-md sm:p-6">
                    <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">
                        <div class="min-w-0 flex-1">
                            <div class="mb-3 flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700">{{ $report->category }}</span>
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$report->status] ?? 'bg-slate-100 text-slate-700' }}">{{ $report->status }}</span>
                                <span class="rounded-full bg-[#EAF6F4] px-3 py-1 text-xs font-semibold text-[#0D9488]">{{ $report->assistance_offers_count ?? 0 }} penawaran</span>
                            </div>
                            <h3 class="text-lg font-bold text-[#123B5D]">{{ $report->title }}</h3>
                            <p class="mt-2 line-clamp-2 text-sm leading-6 text-[#64748B]">{{ $report->description }}</p>
                            <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-xs text-[#64748B]">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#14B8A6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" /><circle cx="12" cy="10" r="2.5" /></svg>
                                    {{ $report->location }}
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#14B8A6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2" /><path d="M16 2v4M8 2v4M3 10h18" /></svg>
                                    {{ $report->created_at->translatedFormat('d M Y') }}
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('reports.show', $report) }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-[#14B8A6] px-4 py-2.5 text-sm font-semibold text-[#0F766E] transition hover:bg-[#14B8A6] hover:text-white">
                            Lihat detail
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-[#CBD5E1] bg-white px-6 py-16 text-center">
                    <h3 class="text-lg font-bold text-[#123B5D]">Tidak ada kebutuhan yang cocok</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#64748B]">Coba ubah kata kunci atau filter, atau kunjungi kembali nanti untuk melihat laporan baru.</p>
                    @if (request()->hasAny(['search', 'category', 'status']))
                        <a href="{{ route('relawan.needs.index') }}" class="mt-5 inline-flex rounded-xl bg-[#123B5D] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#0D2B45]">Hapus filter</a>
                    @endif
                </div>
            @endforelse

            @if ($reports->hasPages())
                <div class="mt-6">{{ $reports->links() }}</div>
            @endif
        </x-volunteer-layout>
    </body>
</html>
