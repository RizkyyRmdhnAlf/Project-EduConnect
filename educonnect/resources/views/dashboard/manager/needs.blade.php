<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Kebutuhan Bantuan - EduConnect</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans antialiased">
        <x-manager-layout active="needs" title="Kebutuhan Bantuan">
            <section class="mb-8">
                <div class="mb-4">
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Ajukan kebutuhan bantuan</h2>
                    <p class="mt-1 text-sm text-[#475569]">Laporkan kebutuhan tempat belajar agar relawan dapat menindaklanjuti.</p>
                </div>

                <form method="POST" action="{{ route('manager.needs.store') }}" class="grid gap-4 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:grid-cols-2 sm:p-6">
                    @csrf
                    <label class="text-sm font-semibold text-[#123B5D]">Judul kebutuhan
                        <input name="title" value="{{ old('title') }}" required maxlength="255" placeholder="Contoh: Relawan pengajar matematika" class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Kategori bantuan
                        <select name="category" required class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] bg-white px-3 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">
                            @foreach ($needCategories as $category)
                                <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D] sm:col-span-2">Detail kebutuhan
                        <textarea name="description" rows="4" required minlength="10" maxlength="1500" placeholder="Jelaskan jenis bantuan, jumlah yang dibutuhkan, dan kapan dibutuhkan." class="mt-1 w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">{{ old('description') }}</textarea>
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Wilayah kebutuhan
                        <input name="area_label" value="{{ old('area_label', $user->location) }}" required maxlength="255" class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/20">
                    </label>
                    <div class="flex items-end">
                        <button type="submit" class="min-h-[44px] w-full rounded-xl bg-[#123B5D] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2">
                            Kirim laporan kebutuhan
                        </button>
                    </div>
                </form>
            </section>

            <section>
                <h3 class="mb-4 text-lg font-bold text-[#123B5D]">Laporan kebutuhan saya</h3>
                <div class="space-y-3">
                    @forelse ($needs as $need)
                        <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h4 class="font-bold text-[#123B5D]">{{ $need->title ?: $need->category }}</h4>
                                    <p class="mt-1 text-xs text-[#475569]">{{ $need->category }} &middot; {{ $need->area_label }}</p>
                                </div>
                                <span @class([
                                    'rounded-md border px-3 py-1 text-xs font-bold',
                                    'bg-amber-50 text-amber-900 border-amber-300' => in_array($need->need_status, ['Diajukan', 'Menunggu'], true),
                                    'bg-[#EAF6F4] text-[#0F766E] border-[#14B8A6]/40' => in_array($need->need_status, ['Dipublikasikan', 'Dalam proses'], true),
                                    'bg-slate-100 text-slate-800 border-slate-300' => in_array($need->need_status, ['Selesai', 'Ditutup'], true),
                                    'bg-red-50 text-red-800 border-red-300' => $need->need_status === 'Ditolak',
                                ])>{{ $need->need_status }}</span>
                            </div>
                            <p class="mt-3 text-sm leading-6 text-[#334155]">{{ $need->description }}</p>
                            @if ($need->assistanceOffers->isNotEmpty())
                                <div class="mt-4 border-t border-[#E2E8F0] pt-3">
                                    <p class="text-xs font-bold uppercase tracking-wide text-[#475569]">Tawaran relawan</p>
                                    <ul class="mt-2 space-y-2">
                                        @foreach ($need->assistanceOffers as $offer)
                                            <li class="flex flex-wrap justify-between gap-2 text-sm">
                                                <span class="text-[#334155]">{{ $offer->volunteer?->display_name ?? 'Relawan' }}: {{ $offer->offer_description }}</span>
                                                <span class="font-semibold text-[#0F766E]">{{ $offer->offer_status }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @else
                                <p class="mt-3 text-xs text-[#475569]">Belum ada tawaran bantuan.</p>
                            @endif
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-[#CBD5E1] bg-white p-8 text-center">
                            <p class="text-sm font-semibold text-[#123B5D]">Belum ada laporan kebutuhan</p>
                            <p class="mt-1 text-sm text-[#475569]">Gunakan formulir di atas untuk melaporkan kebutuhan bantuan ruang belajarmu.</p>
                        </div>
                    @endforelse
                </div>
                <div class="mt-5">{{ $needs->links() }}</div>
            </section>
        </x-manager-layout>
    </body>
</html>
