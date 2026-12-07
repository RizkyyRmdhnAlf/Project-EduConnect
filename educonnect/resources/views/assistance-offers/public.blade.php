<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Daftar penawaran bantuan pendidikan dari relawan EduConnect yang dapat diterima oleh pelajar, pengelola tempat belajar, maupun admin.">
    <title>Penawaran Bantuan Relawan - EduConnect</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-white font-sans text-[#334155] antialiased">
    <x-app-shell active="bantuan" student-active="offers" student-title="Penawaran Bantuan" main-class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">

        {{-- ============================================================
             A. HERO BANNER (Contained Rounded Card selaras Beranda & Laporan)
             ============================================================ --}}
        <section class="mb-7">
            <div
                class="selection-on-dark overflow-hidden rounded-3xl bg-[#123B5D] px-6 py-8 text-white sm:px-10 sm:py-10 lg:px-12"
                style="background-image: linear-gradient(to right, rgba(255,255,255,0.045) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.045) 1px, transparent 1px); background-size: 48px 48px;"
            >
                <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <div class="max-w-2xl">
                        <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl lg:text-4xl">
                            Penawaran Bantuan Tersedia
                        </h1>

                        <p class="mt-3 text-sm leading-relaxed text-[#E2E8F0] sm:text-base">
                            Bantuan pendidikan yang ditawarkan langsung oleh relawan dan dapat diterima oleh pelajar, pengelola tempat belajar, maupun admin.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        @auth
                            @if (auth()->user()->hasRole('relawan'))
                                <a
                                    href="{{ route('assistance-offers.index') }}"
                                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-[#123B5D] transition-colors duration-200 hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                                >
                                    Tawarkan Bantuan
                                </a>
                            @endif
                        @else
                            <a
                                href="{{ route('register', ['role' => 'relawan']) }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-white px-5 py-2.5 text-sm font-bold text-[#123B5D] transition-colors duration-200 hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                            >
                                Jadi Relawan
                            </a>
                        @endauth

                        <a
                            href="{{ route('reports.index') }}"
                            class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-white/60 px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:border-white hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                        >
                            Lihat Laporan Kebutuhan
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Notifikasi --}}
        @unless (auth()->check() && auth()->user()->hasRole('pelajar', 'pengelola'))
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

            @if (session('error'))
                <div
                    role="alert"
                    class="mb-6 flex items-start gap-3 rounded-2xl border border-red-300 bg-red-50 px-5 py-4 text-sm font-medium text-red-900"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-red-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m15 9-6 6" />
                        <path d="m9 9 6 6" />
                    </svg>
                    <p>{{ session('error') }}</p>
                </div>
            @endif
        @endunless

        {{-- ============================================================
             B. DAFTAR PENAWARAN BANTUAN
             ============================================================ --}}
        <section aria-labelledby="daftar-bantuan-heading">
            <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
                <div>
                    <h2 id="daftar-bantuan-heading" class="text-xl font-bold tracking-tight text-[#123B5D] sm:text-2xl">
                        Daftar Penawaran Bantuan
                    </h2>
                    <p class="mt-1 text-sm text-[#475569]">
                        Menampilkan {{ $offers->count() }} dari {{ $offers->total() }} penawaran bantuan.
                    </p>
                </div>
            </div>

            @if ($offers->isNotEmpty())
                <div class="grid grid-cols-1 gap-4">
                    @foreach ($offers as $offer)
                        @php
                            $canAccept = auth()->check() && $offer->canBeAcceptedBy(auth()->user());
                            $allowedTransitions = auth()->check() ? $offer->allowedTransitionsFor(auth()->user()) : [];
                        @endphp

                        <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 transition-colors duration-200 hover:border-[#0F766E]/60 sm:p-6">
                            <div class="flex flex-col justify-between gap-5 md:flex-row md:items-start">
                                <div class="min-w-0 flex-1">
                                    <h3 class="text-lg font-bold leading-snug text-[#123B5D]">
                                        {{ $offer->title ?? 'Penawaran Bantuan Relawan' }}
                                    </h3>

                                    <div class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-medium text-[#475569]">
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-[#0F766E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                                <circle cx="12" cy="7" r="4" />
                                            </svg>
                                            <span>Relawan: <strong class="font-semibold text-[#123B5D]">{{ $offer->volunteer?->display_name ?? 'Relawan EduConnect' }}</strong></span>
                                        </span>

                                        @if ($offer->location)
                                            <span class="inline-flex items-center gap-1.5">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-[#0F766E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M20 10c0 5-5.5 10-7.4 11.8a1 1 0 0 1-1.2 0C9.5 20 4 15 4 10a8 8 0 1 1 16 0Z" />
                                                    <circle cx="12" cy="10" r="2.5" />
                                                </svg>
                                                <span>{{ $offer->location }}</span>
                                            </span>
                                        @endif

                                        <span class="inline-flex items-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 shrink-0 text-[#0F766E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M8 2v4" />
                                                <path d="M16 2v4" />
                                                <rect width="18" height="18" x="3" y="4" rx="2" />
                                                <path d="M3 10h18" />
                                            </svg>
                                            <span>Dipublikasikan {{ $offer->created_at->format('d M Y') }}</span>
                                        </span>
                                    </div>

                                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-[#475569]">
                                        {{ $offer->offer_description }}
                                    </p>

                                    @if ($offer->supporting_info)
                                        <p class="mt-3 rounded-xl bg-[#F8FAFC] px-3.5 py-2.5 text-xs leading-relaxed text-[#475569]">
                                            <span class="font-semibold text-[#123B5D]">Info pendukung:</span> {{ $offer->supporting_info }}
                                        </p>
                                    @endif

                                    @if ($offer->recipient)
                                        <p class="mt-3 text-xs font-semibold text-[#0F766E]">
                                            Diterima oleh: {{ $offer->recipient->display_name }} ({{ $offer->recipient->role?->label() }})
                                        </p>
                                    @endif
                                </div>

                                <div class="flex shrink-0 flex-wrap items-center gap-2 md:flex-col md:items-end">
                                    @if ($canAccept)
                                        <form method="POST" action="{{ route('assistance-offers.accept', $offer) }}" class="w-full md:w-auto">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2 md:w-auto"
                                            >
                                                Terima Bantuan
                                            </button>
                                        </form>
                                    @elseif (! auth()->check() && $offer->offer_status === 'Diajukan')
                                        <a
                                            href="{{ route('login') }}"
                                            class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-[#123B5D] px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2 md:w-auto"
                                        >
                                            Masuk untuk Menerima
                                        </a>
                                    @endif

                                    @foreach ($allowedTransitions as $nextStatus)
                                        <form method="POST" action="{{ route('assistance-offers.update-status', $offer) }}" class="w-full md:w-auto">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="offer_status" value="{{ $nextStatus }}">
                                            <button
                                                type="submit"
                                                @class([
                                                    'inline-flex min-h-[44px] w-full items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2 md:w-auto',
                                                    'bg-[#0F766E] text-white hover:bg-[#123B5D]' => $nextStatus === 'Selesai',
                                                    'border border-[#64748B] bg-white text-[#123B5D] hover:bg-[#F1F5F9]' => $nextStatus === 'Dibatalkan',
                                                    'bg-[#123B5D] text-white hover:bg-[#0F766E]' => ! in_array($nextStatus, ['Selesai', 'Dibatalkan'], true),
                                                ])
                                            >
                                                {{ $nextStatus === 'Selesai' ? 'Tandai Selesai' : ($nextStatus === 'Dibatalkan' ? 'Batalkan' : $nextStatus) }}
                                            </button>
                                        </form>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                {{-- Empty State --}}
                <div class="rounded-2xl border border-dashed border-[#64748B] bg-[#F8FAFC] px-6 py-12 text-center">
                    <h3 class="text-lg font-bold text-[#123B5D]">
                        Belum Ada Penawaran Bantuan Terbuka
                    </h3>
                    <p class="mx-auto mt-1.5 max-w-md text-sm leading-relaxed text-[#475569]">
                        Saat ini belum ada penawaran bantuan mandiri yang dipublikasikan oleh relawan. Kamu dapat memeriksa daftar laporan kebutuhan atau bergabung sebagai relawan.
                    </p>
                    <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                        @if (auth()->check() && auth()->user()->hasRole('relawan'))
                            <a
                                href="{{ route('assistance-offers.index') }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#0F766E] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#123B5D]"
                            >
                                Tawarkan Bantuan
                            </a>
                        @else
                            <a
                                href="{{ route('reports.index') }}"
                                class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#123B5D] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#0F766E]"
                            >
                                Lihat Laporan Kebutuhan
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            @if ($offers->hasPages())
                <div class="mt-8">{{ $offers->links() }}</div>
            @endif
        </section>
    </x-app-shell>
</body>
</html>
