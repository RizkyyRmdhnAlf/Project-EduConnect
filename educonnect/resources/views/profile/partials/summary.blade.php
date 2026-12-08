<section class="overflow-hidden rounded-3xl border border-[#E2E8F0] bg-white shadow-xs">
    <div class="relative h-32 bg-gradient-to-r from-[#123B5D] via-[#14506F] to-[#0F766E]">
        <div class="absolute bottom-0 left-5 z-10 translate-y-1/2 sm:left-8">
            @if ($user->profile_photo_path)
                <img
                    src="{{ asset('storage/'.$user->profile_photo_path) }}"
                    alt="Foto profil {{ $user->display_name }}"
                    width="80"
                    height="80"
                    class="h-20 w-20 rounded-2xl border-4 border-white bg-white object-cover shadow-xs"
                >
            @else
                <span class="flex h-20 w-20 items-center justify-center rounded-2xl border-4 border-white bg-[#EAF6F4] text-2xl font-extrabold text-[#0F766E] shadow-xs" aria-hidden="true">
                    {{ $initial }}
                </span>
            @endif
        </div>
    </div>

    <div class="px-5 pt-14 pb-7 sm:px-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <h2 class="break-words text-xl font-extrabold text-[#123B5D] sm:text-2xl">{{ $user->display_name }}</h2>
                <p class="mt-1 break-all text-sm text-[#475569]">{{ $user->email }}</p>
            </div>
            <a
                href="{{ route('profile.edit') }}"
                class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl bg-[#123B5D] px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 20h9" />
                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" />
                </svg>
                <span>Edit Profil</span>
            </a>
        </div>
    </div>
</section>

<section class="mt-5 rounded-2xl border border-[#E2E8F0] bg-white p-5 sm:p-7">
    <div class="mb-5">
        <p class="text-xs font-bold text-[#0F766E]">{{ $copy['section_label'] }}</p>
        <h2 class="mt-1 text-lg font-bold text-[#123B5D]">Tentang saya</h2>
    </div>

    <dl class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
        <div>
            <dt class="text-xs font-semibold text-[#475569]">Nama</dt>
            <dd class="mt-1.5 text-sm font-semibold text-[#123B5D]">{{ $user->display_name }}</dd>
        </div>
        <div>
            <dt class="text-xs font-semibold text-[#475569]">Email</dt>
            <dd class="mt-1.5 break-all text-sm font-semibold text-[#123B5D]">{{ $user->email }}</dd>
        </div>
        <div>
            <dt class="text-xs font-semibold text-[#475569]">Lokasi</dt>
            <dd class="mt-1.5 text-sm font-semibold text-[#123B5D]">{{ $user->location ?: 'Belum diisi' }}</dd>
        </div>
        <div>
            <dt class="text-xs font-semibold text-[#475569]">{{ $copy['institution_label'] }}</dt>
            <dd class="mt-1.5 text-sm font-semibold text-[#123B5D]">{{ $user->institution ?: 'Belum diisi' }}</dd>
        </div>
        <div class="sm:col-span-2">
            <dt class="text-xs font-semibold text-[#475569]">Bio</dt>
            <dd class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-[#475569]">{{ $user->bio ?: $copy['bio_empty'] }}</dd>
        </div>
    </dl>
</section>
