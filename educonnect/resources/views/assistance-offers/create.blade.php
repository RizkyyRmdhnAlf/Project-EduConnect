<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tawarkan Bantuan - EduConnect</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8FAFC]">
    <x-navbar active="laporan" />

    <main class="mx-auto max-w-3xl px-6 py-10">
        <a
            href="{{ route('reports.show', $report) }}"
            class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-[#0F766E] transition hover:text-[#123B5D]"
        >
            &larr; Kembali ke detail laporan
        </a>

        <section class="rounded-3xl border border-[#E2E8F0] bg-white p-6 shadow-sm sm:p-10">
            <span class="text-sm font-semibold tracking-wider text-[#14B8A6]">PENAWARAN RELAWAN</span>
            <h1 class="mt-2 text-3xl font-bold text-[#123B5D]">Tawarkan Bantuan</h1>
            <p class="mt-2 text-sm leading-6 text-[#64748B]">
                Isi detail bantuan yang dapat Anda berikan untuk laporan berikut.
            </p>

            <div class="mt-6 rounded-2xl bg-[#F0FDFA] p-5">
                <p class="text-xs font-semibold uppercase tracking-wide text-[#0F766E]">{{ $report->category }} &middot; {{ $report->location }}</p>
                <h2 class="mt-2 text-lg font-bold text-[#123B5D]">{{ $report->title }}</h2>
                <p class="mt-2 text-sm leading-6 text-[#64748B]">{{ $report->description }}</p>
            </div>

            @if ($errors->any())
                <div role="alert" class="mt-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                    Penawaran belum dapat dikirim. Periksa kembali isian yang ditandai.
                </div>
            @endif
            @if (session('error'))
                <div role="alert" class="mt-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('reports.offers.store', $report) }}" class="mt-8 space-y-6">
                @csrf

                <div>
                    <label for="help_type" class="mb-2 block text-sm font-semibold text-[#334155]">Jenis bantuan</label>
                    <input
                        type="text"
                        id="help_type"
                        name="help_type"
                        value="{{ old('help_type') }}"
                        maxlength="100"
                        required
                        placeholder="Contoh: bimbingan matematika, buku, atau alat tulis"
                        class="w-full rounded-xl border border-[#CBD5E1] px-4 py-3 text-sm outline-none transition focus:border-[#14B8A6] focus:ring-2 focus:ring-[#14B8A6]/20"
                    >
                    @error('help_type')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="offer_description" class="mb-2 block text-sm font-semibold text-[#334155]">Deskripsi bantuan</label>
                    <textarea
                        id="offer_description"
                        name="offer_description"
                        rows="5"
                        minlength="10"
                        maxlength="2000"
                        required
                        placeholder="Jelaskan bentuk bantuan, jadwal, atau cara Anda akan membantu."
                        class="w-full rounded-xl border border-[#CBD5E1] px-4 py-3 text-sm outline-none transition focus:border-[#14B8A6] focus:ring-2 focus:ring-[#14B8A6]/20"
                    >{{ old('offer_description') }}</textarea>
                    @error('offer_description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="supporting_info" class="mb-2 block text-sm font-semibold text-[#334155]">
                        Informasi pendukung <span class="font-normal text-[#64748B]">(opsional)</span>
                    </label>
                    <textarea
                        id="supporting_info"
                        name="supporting_info"
                        rows="3"
                        maxlength="1000"
                        placeholder="Kontak atau informasi lain yang membantu koordinasi."
                        class="w-full rounded-xl border border-[#CBD5E1] px-4 py-3 text-sm outline-none transition focus:border-[#14B8A6] focus:ring-2 focus:ring-[#14B8A6]/20"
                    >{{ old('supporting_info') }}</textarea>
                    @error('supporting_info')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route('reports.show', $report) }}"
                        class="rounded-xl border border-[#CBD5E1] px-5 py-3 text-center text-sm font-semibold text-[#64748B] transition hover:bg-slate-50"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="rounded-xl bg-[#14B8A6] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#0D9488]"
                    >
                        Kirim Penawaran
                    </button>
                </div>
            </form>
        </section>
    </main>

    <x-footer />
</body>
</html>
