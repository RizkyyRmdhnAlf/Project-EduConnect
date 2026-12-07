@props(['place'])

@php
    $facilities = array_slice($place['facilities'] ?? [], 0, 3);
    $isVerified = ($place['verification_status'] ?? 'Belum Diverifikasi') === 'Terverifikasi';
    $isFree = $place['is_free'] ?? true;
@endphp

<article
    {{ $attributes->merge([
        'class' => 'group flex h-full flex-col overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white transition-colors duration-200 hover:border-[#0F766E]/60',
    ]) }}
>
    {{-- IMAGE SECTION --}}
    <a href="{{ route('learning-places.show', $place['slug']) }}" class="relative block aspect-[16/10] overflow-hidden bg-[#F1F5F9]">
        @if(!empty($place['image']))
            <img
                src="{{ $place['image'] }}"
                alt="Foto {{ $place['title'] }}"
                width="900"
                height="563"
                loading="lazy"
                decoding="async"
                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
            />
        @else
            <div class="flex h-full w-full items-center justify-center bg-[#EAF6F4] text-[#0F766E]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 7v14" />
                    <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z" />
                </svg>
            </div>
        @endif

        <span class="absolute top-3 left-3 inline-flex items-center rounded-md bg-[#123B5D] px-2.5 py-1 text-xs font-semibold text-white">
            {{ $place['category'] }}
        </span>

        @if($isVerified)
            <span class="absolute top-3 right-3 inline-flex items-center gap-1 rounded-md bg-white px-2.5 py-1 text-xs font-semibold text-[#0F766E]">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path d="m5 12 4 4L19 6" />
                </svg>
                Terverifikasi
            </span>
        @endif
    </a>

    {{-- CARD CONTENT --}}
    <div class="flex flex-1 flex-col p-5">
        <p class="flex items-center gap-1.5 text-xs font-medium text-[#475569]">
            <svg class="h-3.5 w-3.5 shrink-0 text-[#0F766E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 10c0 5-5.5 10-7.4 11.8a1 1 0 0 1-1.2 0C9.5 20 4 15 4 10a8 8 0 1 1 16 0Z" />
                <circle cx="12" cy="10" r="2.5" />
            </svg>
            <span class="truncate">{{ $place['location'] }}</span>
        </p>

        <h3 class="mt-2 text-lg font-bold leading-snug tracking-tight text-[#123B5D] transition-colors duration-200 group-hover:text-[#0F766E]">
            <a href="{{ route('learning-places.show', $place['slug']) }}" class="focus:outline-none focus-visible:underline">
                {{ $place['title'] }}
            </a>
        </h3>

        <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-[#475569]">
            {{ $place['description'] ?: 'Belum ada deskripsi untuk tempat belajar ini.' }}
        </p>

        @if(!empty($facilities))
            <ul class="mt-4 flex flex-wrap gap-1.5" aria-label="Fasilitas">
                @foreach($facilities as $facility)
                    <li class="inline-flex items-center rounded-md bg-[#F8FAFC] px-2.5 py-1 text-xs font-medium text-[#334155] ring-1 ring-[#E2E8F0]">
                        {{ $facility }}
                    </li>
                @endforeach
            </ul>
        @endif

        <div class="mt-auto pt-5">
            <div class="flex items-center justify-between gap-3 border-t border-[#E2E8F0] pt-4">
                <div class="min-w-0">
                    <p class="text-xs font-medium text-[#475569]">Biaya akses</p>
                    @if($isFree)
                        <p class="mt-0.5 text-sm font-bold text-[#0F766E]">Gratis</p>
                    @else
                        <p class="mt-0.5 truncate text-sm font-bold text-[#123B5D]">
                            {{ $place['cost'] ?? 'Hubungi pengelola' }}
                        </p>
                    @endif
                </div>

                <a
                    href="{{ route('learning-places.show', $place['slug']) }}"
                    aria-label="Lihat detail {{ $place['title'] }}"
                    class="inline-flex min-h-[44px] shrink-0 items-center justify-center rounded-xl bg-[#123B5D] px-4 py-2 text-xs font-semibold text-white transition-colors duration-200 hover:bg-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                >
                    Lihat Detail
                </a>
            </div>
        </div>
    </div>
</article>
