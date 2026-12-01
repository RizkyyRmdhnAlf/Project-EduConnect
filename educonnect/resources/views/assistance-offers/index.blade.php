<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penawaran Saya - EduConnect</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8FAFC]">
    <x-navbar active="laporan" />

    <main class="mx-auto max-w-5xl px-6 py-10">
        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="text-sm font-semibold tracking-wider text-[#14B8A6]">AREA RELAWAN</span>
                <h1 class="mt-2 text-3xl font-bold text-[#123B5D]">Penawaran Saya</h1>
                <p class="mt-2 text-sm text-[#64748B]">Tawarkan bantuan secara langsung tanpa harus menunggu laporan, dan pantau perkembangan bantuan Anda.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('assistance-offers.public') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm font-semibold text-[#123B5D] transition hover:border-[#14B8A6] hover:text-[#0F766E]"
                >
                    Lihat Penawaran Terbuka
                </a>
                <a
                    href="{{ route('reports.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-[#14B8A6] bg-white px-4 py-3 text-sm font-semibold text-[#0F766E] transition hover:bg-[#EAF6F4]"
                >
                    Lihat Laporan Kebutuhan
                </a>
            </div>
        </div>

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

        {{-- Form Tawarkan Bantuan Mandiri (Tanpa Harus Ada Laporan) --}}
        <section aria-labelledby="new-offer-heading" class="mb-10 rounded-3xl border border-[#E2E8F0] bg-white p-6 shadow-sm sm:p-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-[#14B8A6]">Penawaran Mandiri</span>
                <h2 id="new-offer-heading" class="mt-1 text-xl font-bold text-[#123B5D]">
                    Tawarkan Bantuan Baru
                </h2>
                <p class="mt-1 text-sm text-[#64748B]">
                    Publikasikan bantuan yang siap Anda berikan. Pelajar, pengelola tempat belajar, maupun admin dapat langsung menerimanya.
                </p>
            </div>

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                    <p class="font-semibold">Penawaran belum dapat dikirim. Periksa kembali isian yang ditandai.</p>
                </div>
            @endif

            <form method="POST" action="{{ route('assistance-offers.store') }}" class="mt-6 space-y-5">
                @csrf

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="title" class="mb-2 block text-sm font-semibold text-[#334155]">
                            Judul Penawaran Bantuan
                        </label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            maxlength="150"
                            required
                            placeholder="Contoh: Bimbingan Matematika Gratis Akhir Pekan di Kota Jambi"
                            class="w-full rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-4 py-3 text-sm text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:bg-white focus:ring-2 focus:ring-[#14B8A6]/20"
                        >
                        @error('title')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="help_type" class="mb-2 block text-sm font-semibold text-[#334155]">
                            Jenis Bantuan
                        </label>
                        <input
                            type="text"
                            id="help_type"
                            name="help_type"
                            value="{{ old('help_type') }}"
                            maxlength="100"
                            required
                            placeholder="Contoh: Bimbingan belajar, donasi buku, alat tulis"
                            class="w-full rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-4 py-3 text-sm text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:bg-white focus:ring-2 focus:ring-[#14B8A6]/20"
                        >
                        @error('help_type')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="location" class="mb-2 block text-sm font-semibold text-[#334155]">
                            Lokasi / Area Jangkauan
                        </label>
                        <input
                            type="text"
                            id="location"
                            name="location"
                            value="{{ old('location') }}"
                            maxlength="255"
                            required
                            placeholder="Contoh: Telanaipura, Kota Jambi"
                            class="w-full rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-4 py-3 text-sm text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:bg-white focus:ring-2 focus:ring-[#14B8A6]/20"
                        >
                        @error('location')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="offer_description" class="mb-2 block text-sm font-semibold text-[#334155]">
                        Deskripsi Bantuan
                    </label>
                    <textarea
                        id="offer_description"
                        name="offer_description"
                        rows="3"
                        minlength="10"
                        maxlength="2000"
                        required
                        placeholder="Jelaskan bentuk bantuan, jadwal ketersediaan, atau syarat penerima bantuan."
                        class="w-full rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-4 py-3 text-sm text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:bg-white focus:ring-2 focus:ring-[#14B8A6]/20"
                    >{{ old('offer_description') }}</textarea>
                    @error('offer_description')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="supporting_info" class="mb-2 block text-sm font-semibold text-[#334155]">
                        Informasi Pendukung <span class="font-normal text-[#64748B]">(opsional)</span>
                    </label>
                    <input
                        type="text"
                        id="supporting_info"
                        name="supporting_info"
                        value="{{ old('supporting_info') }}"
                        maxlength="1000"
                        placeholder="Kontak koordinasi, waktu luang, atau catatan tambahan"
                        class="w-full rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-4 py-3 text-sm text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:bg-white focus:ring-2 focus:ring-[#14B8A6]/20"
                    >
                    @error('supporting_info')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-[#14B8A6] px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#0D9488]"
                    >
                        Publikasikan Penawaran Bantuan
                    </button>
                </div>
            </form>
        </section>

        {{-- Riwayat Penawaran Saya --}}
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xl font-bold text-[#123B5D]">Riwayat Penawaran Saya</h2>
            <span class="text-xs font-medium text-[#64748B]">Total {{ $offers->total() }} penawaran</span>
        </div>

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
                $allowedTransitions = $offer->allowedTransitionsFor(auth()->user());
            @endphp
            <article class="mb-4 rounded-2xl border border-[#E2E8F0] bg-white p-6">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                    <div>
                        <div class="mb-3 flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-[#E0F2FE] px-3 py-1 text-xs font-semibold text-[#0369A1]">{{ $offer->help_type }}</span>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $offerStatusClasses[$offer->offer_status] ?? 'bg-amber-100 text-amber-800' }}">
                                {{ $offer->offer_status }}
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-[#123B5D]">
                            {{ $offer->title ?? $offer->report?->title ?? 'Penawaran Bantuan' }}
                        </h3>
                        @if ($offer->location)
                            <p class="mt-1 text-xs font-medium text-[#0F766E]">{{ $offer->location }}</p>
                        @endif
                        <p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#64748B]">{{ $offer->offer_description }}</p>
                        @if ($offer->supporting_info)
                            <p class="mt-3 text-sm text-[#64748B]"><span class="font-semibold">Info pendukung:</span> {{ $offer->supporting_info }}</p>
                        @endif
                        @if ($offer->recipient)
                            <p class="mt-3 text-xs font-semibold text-[#123B5D]">
                                Diterima oleh: {{ $offer->recipient->display_name }} ({{ $offer->recipient->role?->label() }})
                            </p>
                        @endif
                        <p class="mt-3 text-xs text-[#94A3B8]">Dikirim {{ $offer->created_at->format('d M Y') }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 sm:flex-col sm:items-end">
                        @if ($offer->report)
                            <a
                                href="{{ route('reports.show', $offer->report) }}"
                                class="inline-flex shrink-0 items-center justify-center rounded-xl border border-[#14B8A6] px-4 py-2.5 text-sm font-semibold text-[#0F766E] transition hover:bg-[#EAF6F4]"
                            >
                                Lihat Laporan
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
                <h3 class="text-lg font-bold text-[#123B5D]">Belum Ada Penawaran</h3>
                <p class="mx-auto mt-2 max-w-md text-sm text-[#64748B]">Gunakan formulir di atas atau jelajahi daftar laporan untuk mulai menawarkan bantuan.</p>
            </div>
        @endforelse

        @if ($offers->hasPages())
            <div class="mt-8">{{ $offers->links() }}</div>
        @endif
    </main>

    <x-footer />
</body>
</html>
