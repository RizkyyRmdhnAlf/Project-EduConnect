<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $report->title }} - EduConnect</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8FAFC]">
    <x-app-shell active="laporan" student-active="reports" student-title="Detail Laporan" main-class="mx-auto max-w-5xl px-6 py-10">
        @unless (auth()->check() && auth()->user()->hasRole('pelajar'))
            @if (session('success'))
                <div role="status" aria-live="polite" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-800">
                    {{ session('error') }}
                </div>
            @endif
        @endunless
        @if ($errors->any())
            <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <a
            href="{{ route('reports.index') }}"
            class="mb-6 inline-flex items-center gap-2 rounded-lg text-sm font-semibold text-[#0F766E] transition hover:text-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6]"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                <path d="m15 18-6-6 6-6M9 12h12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
            </svg>
            Kembali ke daftar laporan
        </a>

        <article class="overflow-hidden rounded-3xl border border-[#E2E8F0] bg-white shadow-sm">
            @if ($imageUrl)
                <img
                    src="{{ $imageUrl }}"
                    alt="Foto laporan: {{ $report->title }}"
                    class="max-h-[28rem] w-full object-cover"
                >
            @endif

            <div class="p-6 sm:p-10">
                @php
                    $statusClasses = [
                        'Menunggu' => 'bg-slate-100 text-slate-700',
                        'Dalam Proses' => 'bg-amber-100 text-amber-800',
                        'Selesai' => 'bg-emerald-100 text-emerald-800',
                        'Ditolak' => 'bg-red-100 text-red-800',
                    ];

                    $offerStatusClasses = [
                        'Diajukan' => 'bg-amber-100 text-amber-800',
                        'Dalam proses' => 'bg-sky-100 text-sky-800',
                        'Selesai' => 'bg-emerald-100 text-emerald-800',
                        'Ditolak' => 'bg-red-100 text-red-800',
                        'Dibatalkan' => 'bg-slate-100 text-slate-600',
                    ];
                @endphp

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-[#E0F2FE] px-3 py-1 text-xs font-semibold text-[#0369A1]">
                            {{ $report->category }}
                        </span>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$report->status] ?? 'bg-slate-100 text-slate-700' }}">
                            {{ $report->status }}
                        </span>
                        <span class="rounded-full bg-[#EAF6F4] px-3 py-1 text-xs font-semibold text-[#0D9488]">
                            {{ $report->assistanceOffers->count() }} Penawaran Bantuan
                        </span>
                    </div>

                    @if ($canManageReport)
                        <form method="POST" action="{{ route('reports.update-status', $report) }}" class="flex flex-wrap items-center gap-2">
                            @csrf
                            @method('PATCH')
                            @if (auth()->user()->hasRole('admin'))
                                <label for="report-status-select" class="sr-only">Ubah status laporan</label>
                                <select
                                    id="report-status-select"
                                    name="status"
                                    class="rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-3 py-2 text-xs font-semibold text-[#123B5D] focus:border-[#14B8A6] focus:outline-none"
                                >
                                    @foreach (['Menunggu', 'Dalam Proses', 'Selesai', 'Ditolak'] as $statusOption)
                                        <option value="{{ $statusOption }}" @selected($report->status === $statusOption)>
                                            {{ $statusOption }}
                                        </option>
                                    @endforeach
                                </select>
                                <button
                                    type="submit"
                                    class="rounded-xl bg-[#123B5D] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#14B8A6]"
                                >
                                    Perbarui Status
                                </button>
                            @elseif ($report->needsAssistance())
                                <input type="hidden" name="status" value="Selesai">
                                <button
                                    type="submit"
                                    class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700"
                                >
                                    Tandai Laporan Selesai
                                </button>
                            @endif
                        </form>
                    @endif
                </div>

                <h1 class="mt-5 text-3xl font-bold leading-tight text-[#123B5D] sm:text-4xl">
                    {{ $report->title }}
                </h1>

                <div class="mt-5 flex flex-wrap gap-x-6 gap-y-3 text-sm text-[#64748B]">
                    <p class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 text-[#14B8A6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                            <circle cx="12" cy="10" r="2.5" stroke-width="2" />
                        </svg>
                        {{ $report->location }}
                    </p>
                    <p class="inline-flex items-center gap-2">
                        <svg class="h-4 w-4 text-[#14B8A6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="2" />
                            <path d="M16 3v4M8 3v4M3 11h18" stroke-linecap="round" stroke-width="2" />
                        </svg>
                        Dilaporkan pada {{ $report->created_at->format('d M Y') }}
                    </p>
                    @if ($report->reporter)
                        <p class="inline-flex items-center gap-2">
                            <svg class="h-4 w-4 text-[#14B8A6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                <circle cx="9" cy="7" r="4" stroke-width="2" />
                            </svg>
                            Pelapor: {{ $report->reporter->display_name }}
                        </p>
                    @endif
                </div>

                <div class="my-8 border-t border-[#E2E8F0]"></div>

                <section aria-labelledby="report-description">
                    <h2 id="report-description" class="text-lg font-bold text-[#123B5D]">
                        Deskripsi Laporan
                    </h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-[#475569]">
                        {{ $report->description }}
                    </p>
                </section>

                @if ($report->needsAssistance())
                    <section class="mt-8 rounded-2xl border border-[#BFE8E2] bg-[#F0FDFA] p-5 sm:flex sm:items-center sm:justify-between sm:gap-6">
                        <div>
                            <h2 class="font-bold text-[#123B5D]">Laporan ini masih membutuhkan bantuan</h2>
                            <p class="mt-1 text-sm text-[#64748B]">Relawan dapat mengirim penawaran yang sesuai dengan kebutuhan ini.</p>
                        </div>
                        @auth
                            @if (auth()->user()->hasRole('relawan'))
                                @if ($hasActiveOffer)
                                    <span class="mt-4 inline-flex shrink-0 rounded-xl bg-emerald-100 px-5 py-3 text-sm font-semibold text-emerald-800 sm:mt-0">
                                        Penawaran Anda sudah dikirim
                                    </span>
                                @else
                                    <a
                                        href="{{ route('reports.offers.create', $report) }}"
                                        class="mt-4 inline-flex shrink-0 items-center justify-center rounded-xl bg-[#14B8A6] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0D9488] sm:mt-0"
                                    >
                                        Tawarkan Bantuan
                                    </a>
                                @endif
                            @elseif (! auth()->user()->hasRole('admin'))
                                <span class="mt-4 text-sm font-medium text-[#64748B] sm:mt-0">Fitur penawaran tersedia untuk Relawan.</span>
                            @endif
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="mt-4 inline-flex shrink-0 items-center justify-center rounded-xl bg-[#14B8A6] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0D9488] sm:mt-0"
                            >
                                Masuk sebagai Relawan
                            </a>
                        @endauth
                    </section>
                @endif

                {{-- Daftar Penawaran & Status Bantuan --}}
                <section aria-labelledby="offers-heading" class="mt-10 border-t border-[#E2E8F0] pt-8">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-widest text-[#14B8A6]">
                                Perkembangan Penanganan
                            </span>
                            <h2 id="offers-heading" class="mt-1 text-xl font-bold text-[#123B5D]">
                                Penawaran &amp; Status Bantuan ({{ $report->assistanceOffers->count() }})
                            </h2>
                        </div>
                        <p class="text-xs text-[#64748B]">
                            Status laporan otomatis mengikuti perkembangan bantuan yang diproses atau diselesaikan.
                        </p>
                    </div>

                    <div class="mt-5 space-y-4">
                        @forelse ($report->assistanceOffers as $offer)
                            @php
                                $allowedTransitions = auth()->check()
                                    ? $offer->allowedTransitionsFor(auth()->user())
                                    : [];
                            @endphp
                            <div class="rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-5">
                                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                                    <div class="space-y-2">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="rounded-full bg-[#E0F2FE] px-3 py-1 text-xs font-semibold text-[#0369A1]">
                                                {{ $offer->help_type ?? 'Bantuan Pendidikan' }}
                                            </span>
                                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $offerStatusClasses[$offer->offer_status] ?? 'bg-slate-100 text-slate-700' }}">
                                                {{ $offer->offer_status }}
                                            </span>
                                        </div>

                                        <p class="text-sm font-bold text-[#123B5D]">
                                            {{ $offer->volunteer?->display_name ?? 'Relawan EduConnect' }}
                                            @if ($offer->volunteer?->institution)
                                                <span class="font-normal text-[#64748B]">&bull; {{ $offer->volunteer->institution }}</span>
                                            @endif
                                        </p>

                                        <p class="whitespace-pre-line text-sm leading-relaxed text-[#475569]">
                                            {{ $offer->offer_description }}
                                        </p>

                                        @if ($offer->supporting_info)
                                            <p class="text-xs text-[#64748B]">
                                                <span class="font-semibold text-[#123B5D]">Info pendukung:</span> {{ $offer->supporting_info }}
                                            </p>
                                        @endif

                                        <p class="text-xs text-[#94A3B8]">
                                            Dikirim {{ $offer->created_at->format('d M Y, H:i') }} WIB
                                        </p>
                                    </div>

                                    @if ($allowedTransitions !== [])
                                        <div class="flex flex-wrap items-center gap-2 sm:shrink-0">
                                            @foreach ($allowedTransitions as $nextStatus)
                                                @php
                                                    $buttonConfig = match ($nextStatus) {
                                                        'Dalam proses' => [
                                                            'label' => 'Terima & Proses',
                                                            'class' => 'bg-[#14B8A6] text-white hover:bg-[#0D9488]',
                                                        ],
                                                        'Selesai' => [
                                                            'label' => 'Tandai Selesai',
                                                            'class' => 'bg-emerald-600 text-white hover:bg-emerald-700',
                                                        ],
                                                        'Ditolak' => [
                                                            'label' => 'Tolak',
                                                            'class' => 'border border-red-200 bg-white text-red-600 hover:bg-red-50',
                                                        ],
                                                        'Dibatalkan' => [
                                                            'label' => 'Batalkan',
                                                            'class' => 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-100',
                                                        ],
                                                        default => [
                                                            'label' => $nextStatus,
                                                            'class' => 'bg-[#123B5D] text-white hover:bg-[#14B8A6]',
                                                        ],
                                                    };
                                                @endphp
                                                <form method="POST" action="{{ route('assistance-offers.update-status', $offer) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="offer_status" value="{{ $nextStatus }}">
                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-xs font-semibold transition {{ $buttonConfig['class'] }}"
                                                    >
                                                        {{ $buttonConfig['label'] }}
                                                    </button>
                                                </form>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-[#CBD5E1] bg-[#F8FAFC] px-6 py-10 text-center">
                                <p class="text-sm font-semibold text-[#123B5D]">Belum ada penawaran bantuan untuk laporan ini.</p>
                                <p class="mt-1 text-xs text-[#64748B]">Relawan yang menawarkan bantuan akan muncul beserta status penanganannya di sini.</p>
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
        </article>
    </x-app-shell>
</body>
</html>
