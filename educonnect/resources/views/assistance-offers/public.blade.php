<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penawaran Bantuan Relawan - EduConnect</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8FAFC]">
    <x-app-shell active="bantuan" student-active="offers" student-title="Penawaran Bantuan" main-class="mx-auto max-w-5xl px-6 py-10">
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="text-sm font-semibold tracking-wider text-[#14B8A6]">DUKUNGAN RELAWAN</span>
                <h1 class="mt-2 text-3xl font-bold text-[#123B5D]">Penawaran Bantuan Tersedia</h1>
                <p class="mt-2 text-sm text-[#64748B]">Bantuan pendidikan yang ditawarkan langsung oleh relawan dan dapat diterima oleh pelajar, pengelola tempat belajar, maupun admin.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @auth
                    @if (auth()->user()->hasRole('relawan'))
                        <a
                            href="{{ route('assistance-offers.index') }}"
                            class="inline-flex items-center justify-center rounded-xl bg-[#14B8A6] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0D9488]"
                        >
                            Tawarkan Bantuan
                        </a>
                    @endif
                @endauth
                <a
                    href="{{ route('reports.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-[#CBD5E1] bg-white px-5 py-3 text-sm font-semibold text-[#123B5D] transition hover:border-[#14B8A6] hover:text-[#0F766E]"
                >
                    Lihat Laporan Kebutuhan
                </a>
            </div>
        </div>

        @unless (auth()->check() && auth()->user()->hasRole('pelajar', 'pengelola'))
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

        @php
            $offerStatusClasses = [
                'Diajukan' => 'bg-amber-100 text-amber-800',
                'Dalam proses' => 'bg-sky-100 text-sky-800',
                'Selesai' => 'bg-emerald-100 text-emerald-800',
                'Ditolak' => 'bg-red-100 text-red-800',
                'Dibatalkan' => 'bg-slate-100 text-slate-600',
            ];
        @endphp

        @forelse ($offers as $offer)
            @php
                $canAccept = auth()->check() && $offer->canBeAcceptedBy(auth()->user());
                $allowedTransitions = auth()->check() ? $offer->allowedTransitionsFor(auth()->user()) : [];
            @endphp
            <article class="mb-4 rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-xs">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                    <div class="flex-1">
                        <div class="mb-3 flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-[#E0F2FE] px-3 py-1 text-xs font-semibold text-[#0369A1]">{{ $offer->help_type }}</span>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $offerStatusClasses[$offer->offer_status] ?? 'bg-amber-100 text-amber-800' }}">
                                {{ $offer->offer_status }}
                            </span>
                        </div>

                        <h2 class="text-lg font-bold text-[#123B5D]">{{ $offer->title ?? 'Penawaran Bantuan Relawan' }}</h2>

                        <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-[#64748B]">
                            <span>Relawan: <strong class="text-[#123B5D]">{{ $offer->volunteer?->display_name ?? 'Relawan EduConnect' }}</strong></span>
                            @if ($offer->location)
                                <span>Lokasi: <strong class="text-[#0F766E]">{{ $offer->location }}</strong></span>
                            @endif
                        </div>

                        <p class="mt-3 whitespace-pre-line text-sm leading-6 text-[#475569]">{{ $offer->offer_description }}</p>

                        @if ($offer->supporting_info)
                            <p class="mt-3 text-xs text-[#64748B]">
                                <span class="font-semibold text-[#123B5D]">Info pendukung:</span> {{ $offer->supporting_info }}
                            </p>
                        @endif

                        @if ($offer->recipient)
                            <p class="mt-3 text-xs font-semibold text-[#0F766E]">
                                Diterima oleh: {{ $offer->recipient->display_name }} ({{ $offer->recipient->role?->label() }})
                            </p>
                        @endif

                        <p class="mt-3 text-xs text-[#94A3B8]">Dipublikasikan {{ $offer->created_at->format('d M Y') }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 sm:flex-col sm:items-end">
                        @if ($canAccept)
                            <form method="POST" action="{{ route('assistance-offers.accept', $offer) }}">
                                @csrf
                                <button
                                    type="submit"
                                    class="inline-flex shrink-0 items-center justify-center rounded-xl bg-[#14B8A6] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#0D9488]"
                                >
                                    Terima Bantuan
                                </button>
                            </form>
                        @elseif (! auth()->check() && $offer->offer_status === 'Diajukan')
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex shrink-0 items-center justify-center rounded-xl bg-[#123B5D] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#14B8A6]"
                            >
                                Masuk untuk Menerima
                            </a>
                        @endif

                        @foreach ($allowedTransitions as $nextStatus)
                            <form method="POST" action="{{ route('assistance-offers.update-status', $offer) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="offer_status" value="{{ $nextStatus }}">
                                <button
                                    type="submit"
                                    @class([
                                        'inline-flex shrink-0 items-center justify-center rounded-xl px-4 py-2 text-xs font-semibold transition',
                                        'bg-emerald-600 text-white hover:bg-emerald-700' => $nextStatus === 'Selesai',
                                        'border border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $nextStatus === 'Dibatalkan',
                                        'bg-[#14B8A6] text-white hover:bg-[#0D9488]' => ! in_array($nextStatus, ['Selesai', 'Dibatalkan'], true),
                                    ])
                                >
                                    {{ $nextStatus === 'Selesai' ? 'Tandai Selesai' : ($nextStatus === 'Dibatalkan' ? 'Batalkan' : $nextStatus) }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-[#CBD5E1] bg-white px-6 py-16 text-center">
                <h2 class="text-lg font-bold text-[#123B5D]">Belum Ada Penawaran Bantuan Terbuka</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-[#64748B]">Penawaran bantuan mandiri yang dipublikasikan oleh relawan akan tampil di halaman ini.</p>
            </div>
        @endforelse

        @if ($offers->hasPages())
            <div class="mt-8">{{ $offers->links() }}</div>
        @endif
    </x-app-shell>
</body>
</html>
