<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Penawaran Relawan - EduConnect</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans antialiased">
        <x-volunteer-layout active="offers" title="Penawaran">
            <section class="mb-6 flex flex-col justify-between gap-4 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:p-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0D9488]">Kontribusi Anda</p>
                    <h2 class="mt-1 text-lg font-bold text-[#123B5D]">Kirim bantuan dan pantau tindak lanjutnya</h2>
                    <p class="mt-1 text-sm text-[#64748B]">Penawaran terkait laporan dan bantuan mandiri Anda tercatat di sini.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('assistance-offers.public') }}" class="inline-flex items-center justify-center rounded-xl border border-[#CBD5E1] px-4 py-2.5 text-sm font-semibold text-[#123B5D] transition hover:border-[#14B8A6] hover:text-[#0F766E]">Penawaran terbuka</a>
                    <a href="{{ route('relawan.needs.index') }}" class="inline-flex items-center justify-center rounded-xl bg-[#EAF6F4] px-4 py-2.5 text-sm font-semibold text-[#0F766E] transition hover:bg-[#D4F0EC]">Cari kebutuhan</a>
                </div>
            </section>

            @if ($errors->any())
                <div role="alert" class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    Periksa kembali isian yang ditandai sebelum mengirim penawaran.
                </div>
            @endif

            <section aria-labelledby="new-offer-heading" class="mb-8 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:p-7">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0D9488]">Penawaran mandiri</p>
                    <h2 id="new-offer-heading" class="mt-1 text-lg font-bold text-[#123B5D]">Tawarkan Bantuan Baru</h2>
                    <p class="mt-1 text-sm leading-6 text-[#64748B]">Publikasikan bantuan yang siap Anda berikan agar dapat ditemukan dan diterima oleh pengguna lain.</p>
                </div>

                <form method="POST" action="{{ route('assistance-offers.store') }}" class="mt-6 space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="title" class="mb-1.5 block text-sm font-semibold text-[#334155]">Judul penawaran bantuan</label>
                            <input id="title" name="title" type="text" value="{{ old('title') }}" maxlength="150" required placeholder="Contoh: Bimbingan Matematika Gratis Akhir Pekan" class="w-full rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-4 py-3 text-sm text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:bg-white focus:ring-2 focus:ring-[#14B8A6]/20">
                            @error('title')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="help_type" class="mb-1.5 block text-sm font-semibold text-[#334155]">Jenis bantuan</label>
                            <input id="help_type" name="help_type" type="text" value="{{ old('help_type') }}" maxlength="100" required placeholder="Bimbingan belajar, buku, alat tulis" class="w-full rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-4 py-3 text-sm text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:bg-white focus:ring-2 focus:ring-[#14B8A6]/20">
                            @error('help_type')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="location" class="mb-1.5 block text-sm font-semibold text-[#334155]">Lokasi / jangkauan</label>
                            <input id="location" name="location" type="text" value="{{ old('location') }}" maxlength="255" required placeholder="Contoh: Kota Jambi" class="w-full rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-4 py-3 text-sm text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:bg-white focus:ring-2 focus:ring-[#14B8A6]/20">
                            @error('location')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label for="offer_description" class="mb-1.5 block text-sm font-semibold text-[#334155]">Deskripsi bantuan</label>
                        <textarea id="offer_description" name="offer_description" rows="4" minlength="10" maxlength="2000" required placeholder="Jelaskan bentuk bantuan, jadwal ketersediaan, atau syarat penerima bantuan." class="w-full rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-4 py-3 text-sm leading-6 text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:bg-white focus:ring-2 focus:ring-[#14B8A6]/20">{{ old('offer_description') }}</textarea>
                        @error('offer_description')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="supporting_info" class="mb-1.5 block text-sm font-semibold text-[#334155]">Informasi pendukung <span class="font-normal text-[#64748B]">(opsional)</span></label>
                        <input id="supporting_info" name="supporting_info" type="text" value="{{ old('supporting_info') }}" maxlength="1000" placeholder="Kontak koordinasi, waktu luang, atau catatan tambahan" class="w-full rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-4 py-3 text-sm text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:bg-white focus:ring-2 focus:ring-[#14B8A6]/20">
                        @error('supporting_info')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex justify-end border-t border-[#E2E8F0] pt-5">
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-[#14B8A6] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#0D9488] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6] focus-visible:ring-offset-2">Publikasikan penawaran</button>
                    </div>
                </form>
            </section>

            <section aria-labelledby="offer-history-heading">
                <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0D9488]">Riwayat</p>
                        <h2 id="offer-history-heading" class="mt-1 text-lg font-bold text-[#123B5D]">Penawaran Saya</h2>
                    </div>
                    <span class="text-xs font-medium text-[#64748B]">{{ $offers->total() }} penawaran</span>
                </div>

                @php
                    $offerStatusClasses = [
                        'Diajukan' => 'bg-amber-50 text-amber-700',
                        'Dalam proses' => 'bg-sky-50 text-sky-700',
                        'Selesai' => 'bg-emerald-50 text-emerald-700',
                        'Ditolak' => 'bg-red-50 text-red-700',
                        'Dibatalkan' => 'bg-slate-100 text-slate-600',
                    ];
                @endphp

                @forelse ($offers as $offer)
                    @php
                        $allowedTransitions = $offer->allowedTransitionsFor(auth()->user());
                    @endphp
                    <article class="mb-4 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-start">
                            <div class="min-w-0 flex-1">
                                <div class="mb-3 flex flex-wrap items-center gap-2">
                                    <span class="rounded-full bg-sky-50 px-3 py-1 text-xs font-semibold text-sky-700">{{ $offer->help_type }}</span>
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $offerStatusClasses[$offer->offer_status] ?? 'bg-slate-100 text-slate-600' }}">{{ $offer->offer_status }}</span>
                                </div>
                                <h3 class="text-lg font-bold text-[#123B5D]">{{ $offer->title ?? $offer->report?->title ?? 'Penawaran Bantuan' }}</h3>
                                @if ($offer->location)
                                    <p class="mt-1 text-xs font-medium text-[#0F766E]">{{ $offer->location }}</p>
                                @endif
                                <p class="mt-2 whitespace-pre-line text-sm leading-6 text-[#64748B]">{{ $offer->offer_description }}</p>
                                @if ($offer->supporting_info)
                                    <p class="mt-3 text-sm text-[#64748B]"><span class="font-semibold text-[#334155]">Info pendukung:</span> {{ $offer->supporting_info }}</p>
                                @endif
                                @if ($offer->report)
                                    <a href="{{ route('reports.show', $offer->report) }}" class="mt-4 inline-flex text-xs font-semibold text-[#0D9488] hover:text-[#123B5D]">Laporan terkait: {{ $offer->report->title }} <span class="ml-1" aria-hidden="true">→</span></a>
                                @endif
                                @if ($offer->recipient)
                                    <p class="mt-3 text-xs font-semibold text-[#123B5D]">Diterima oleh: {{ $offer->recipient->display_name }} ({{ $offer->recipient->role?->label() }})</p>
                                @endif
                                <time datetime="{{ $offer->created_at->toIso8601String() }}" class="mt-3 block text-xs text-[#94A3B8]">Dikirim {{ $offer->created_at->translatedFormat('d M Y') }}</time>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 lg:max-w-52 lg:justify-end">
                                @foreach ($allowedTransitions as $nextStatus)
                                    <form method="POST" action="{{ route('assistance-offers.update-status', $offer) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="offer_status" value="{{ $nextStatus }}">
                                        <button
                                            type="submit"
                                            @class([
                                                'inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-xs font-semibold transition',
                                                'bg-emerald-600 text-white hover:bg-emerald-700' => $nextStatus === 'Selesai',
                                                'border border-slate-300 bg-white text-slate-700 hover:bg-slate-100' => $nextStatus === 'Dibatalkan',
                                                'bg-[#14B8A6] text-white hover:bg-[#0D9488]' => ! in_array($nextStatus, ['Selesai', 'Dibatalkan'], true),
                                            ])
                                        >{{ $nextStatus === 'Selesai' ? 'Tandai selesai' : ($nextStatus === 'Dibatalkan' ? 'Batalkan' : $nextStatus) }}</button>
                                    </form>
                                @endforeach
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-[#CBD5E1] bg-white px-6 py-14 text-center">
                        <h3 class="text-lg font-bold text-[#123B5D]">Belum ada penawaran</h3>
                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#64748B]">Gunakan formulir di atas atau jelajahi laporan kebutuhan untuk mulai menawarkan bantuan.</p>
                    </div>
                @endforelse

                @if ($offers->hasPages())
                    <div class="mt-6">{{ $offers->links() }}</div>
                @endif
            </section>
        </x-volunteer-layout>
    </body>
</html>
