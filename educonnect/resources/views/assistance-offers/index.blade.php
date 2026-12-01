<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penawaran Saya - EduConnect</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8FAFC]">
    <x-navbar active="laporan" />

    <main class="mx-auto max-w-5xl px-6 py-10">
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="text-sm font-semibold tracking-wider text-[#14B8A6]">AREA RELAWAN</span>
                <h1 class="mt-2 text-3xl font-bold text-[#123B5D]">Penawaran Saya</h1>
                <p class="mt-2 text-sm text-[#64748B]">Riwayat bantuan yang pernah Anda tawarkan untuk laporan kebutuhan pendidikan.</p>
            </div>
            <a
                href="{{ route('reports.index') }}"
                class="inline-flex items-center justify-center rounded-xl bg-[#14B8A6] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0D9488]"
            >
                Lihat Laporan Kebutuhan
            </a>
        </div>

        @if (session('success'))
            <div role="status" aria-live="polite" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @forelse ($offers as $offer)
            <article class="mb-4 rounded-2xl border border-[#E2E8F0] bg-white p-6">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                    <div>
                        <div class="mb-3 flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-[#E0F2FE] px-3 py-1 text-xs font-semibold text-[#0369A1]">{{ $offer->help_type }}</span>
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">{{ $offer->offer_status }}</span>
                        </div>
                        <h2 class="text-lg font-bold text-[#123B5D]">{{ $offer->report->title }}</h2>
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#64748B]">{{ $offer->offer_description }}</p>
                        @if ($offer->supporting_info)
                            <p class="mt-3 text-sm text-[#64748B]"><span class="font-semibold">Info pendukung:</span> {{ $offer->supporting_info }}</p>
                        @endif
                        <p class="mt-3 text-xs text-[#94A3B8]">Dikirim {{ $offer->created_at->format('d M Y') }}</p>
                    </div>
                    <a
                        href="{{ route('reports.show', $offer->report) }}"
                        class="inline-flex shrink-0 items-center justify-center rounded-xl border border-[#14B8A6] px-4 py-2.5 text-sm font-semibold text-[#0F766E] transition hover:bg-[#EAF6F4]"
                    >
                        Lihat Laporan
                    </a>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-[#CBD5E1] bg-white px-6 py-16 text-center">
                <h2 class="text-lg font-bold text-[#123B5D]">Belum Ada Penawaran</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-[#64748B]">Laporan yang Anda tawarkan bantuannya akan muncul di sini.</p>
                <a href="{{ route('reports.index') }}" class="mt-5 inline-flex rounded-xl bg-[#123B5D] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#0D2F4A]">
                    Jelajahi Laporan
                </a>
            </div>
        @endforelse

        @if ($offers->hasPages())
            <div class="mt-8">{{ $offers->links() }}</div>
        @endif
    </main>

    <x-footer />
</body>
</html>
