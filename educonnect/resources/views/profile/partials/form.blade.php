<section class="mx-auto max-w-3xl rounded-2xl border border-[#E2E8F0] bg-white p-5 sm:p-8">
    <div class="mb-7">
        <p class="text-xs font-bold text-[#0F766E]">{{ $copy['role_title'] }}</p>
        <h2 class="mt-1 text-xl font-bold tracking-tight text-[#123B5D] sm:text-2xl">Perbarui Informasi Profil</h2>
        <p class="mt-1.5 text-sm leading-relaxed text-[#475569]">{{ $copy['subtitle'] }}</p>
    </div>

    @if ($errors->any())
        <div role="alert" class="mb-6 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm font-medium text-red-900">
            Periksa kembali isian yang ditandai sebelum menyimpan profil.
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PATCH')

        <div class="flex flex-col gap-4 rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-4 sm:flex-row sm:items-center">
            <img
                id="profile-photo-preview"
                src="{{ $user->profile_photo_path ? asset('storage/'.$user->profile_photo_path) : '' }}"
                alt="Foto profil {{ $user->display_name }}"
                width="80"
                height="80"
                @class(['h-20 w-20 shrink-0 rounded-2xl border border-[#E2E8F0] object-cover', 'hidden' => ! $user->profile_photo_path])
            >
            <span
                id="profile-photo-fallback"
                aria-hidden="true"
                @class(['flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-[#EAF6F4] text-2xl font-bold text-[#0F766E]', 'hidden' => (bool) $user->profile_photo_path])
            >
                {{ $initial }}
            </span>

            <div class="min-w-0 flex-1">
                <label for="profile_photo" class="block text-xs font-semibold text-[#334155]">
                    Foto profil (opsional)
                </label>
                <input
                    id="profile_photo"
                    name="profile_photo"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    class="mt-1.5 block min-h-[44px] w-full overflow-hidden rounded-xl border border-[#64748B] bg-white text-xs text-[#334155] file:mr-3 file:min-h-[44px] file:cursor-pointer file:border-0 file:border-r file:border-[#E2E8F0] file:bg-[#EAF6F4] file:px-3.5 file:font-semibold file:text-[#0F766E] hover:file:bg-[#D1EFEA] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                >
                <p class="mt-1 text-xs text-[#475569]">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                @error('profile_photo')
                    <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="display_name" class="block text-xs font-semibold text-[#334155]">Nama lengkap</label>
                <input
                    id="display_name"
                    name="display_name"
                    type="text"
                    value="{{ old('display_name', $user->display_name) }}"
                    maxlength="255"
                    required
                    class="mt-1.5 min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2.5 text-sm text-[#123B5D] transition-colors focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                >
                @error('display_name')
                    <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-[#334155]">Alamat email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $user->email) }}"
                    maxlength="255"
                    required
                    autocomplete="email"
                    class="mt-1.5 min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2.5 text-sm text-[#123B5D] transition-colors focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                >
                @error('email')
                    <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="location" class="block text-xs font-semibold text-[#334155]">Kota / Kabupaten</label>
                <input
                    id="location"
                    name="location"
                    type="text"
                    value="{{ old('location', $user->location) }}"
                    maxlength="120"
                    placeholder="Kota atau kabupaten domisili"
                    class="mt-1.5 min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2.5 text-sm text-[#123B5D] placeholder:text-[#64748B] transition-colors focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                >
                @error('location')
                    <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="institution" class="block text-xs font-semibold text-[#334155]">{{ $copy['institution_label'] }}</label>
                <input
                    id="institution"
                    name="institution"
                    type="text"
                    value="{{ old('institution', $user->institution) }}"
                    maxlength="255"
                    placeholder="{{ $copy['institution_placeholder'] }}"
                    class="mt-1.5 min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2.5 text-sm text-[#123B5D] placeholder:text-[#64748B] transition-colors focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                >
                @error('institution')
                    <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="bio" class="block text-xs font-semibold text-[#334155]">{{ $copy['bio_label'] }}</label>
            <textarea
                id="bio"
                name="bio"
                rows="4"
                maxlength="1000"
                placeholder="Tambahkan deskripsi singkat tentang diri atau peranmu"
                class="mt-1.5 w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2.5 text-sm leading-relaxed text-[#123B5D] placeholder:text-[#64748B] transition-colors focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
            >{{ old('bio', $user->bio) }}</textarea>
            @error('bio')
                <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col-reverse justify-end gap-3 border-t border-[#E2E8F0] pt-5 sm:flex-row">
            <a
                href="{{ route('profile.show') }}"
                class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-[#64748B] bg-white px-5 py-2.5 text-sm font-semibold text-[#123B5D] transition-colors hover:bg-[#F1F5F9] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
            >
                Batal
            </a>
            <button
                type="submit"
                class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#123B5D] px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
            >
                Simpan Profil
            </button>
        </div>
    </form>
</section>
