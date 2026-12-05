<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Edit Profil Relawan - EduConnect</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans antialiased">
        <x-volunteer-layout active="profile" title="Edit Profil">
            <section class="mx-auto max-w-3xl rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:p-8">
                <div class="mb-7">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0D9488]">Profil Relawan</p>
                    <h2 class="mt-1 text-xl font-bold text-[#123B5D]">Perbarui informasi Anda</h2>
                    <p class="mt-2 text-sm leading-6 text-[#64748B]">Informasi ini membantu komunitas memahami lokasi dan kontribusi yang dapat Anda berikan.</p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        Periksa kembali isian yang ditandai sebelum menyimpan profil.
                    </div>
                @endif

                <form method="POST" action="{{ route('relawan.profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div class="flex flex-col gap-4 rounded-xl bg-[#F8FAFC] p-4 sm:flex-row sm:items-center">
                        @if ($user->profile_photo_path)
                            <img src="{{ asset('storage/'.$user->profile_photo_path) }}" alt="Foto profil {{ $user->display_name }}" class="h-20 w-20 rounded-2xl object-cover">
                        @else
                            <span class="flex h-20 w-20 items-center justify-center rounded-2xl bg-[#EAF6F4] text-2xl font-bold text-[#0D9488]">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->display_name, 0, 1)) }}</span>
                        @endif
                        <div class="flex-1">
                            <label for="profile_photo" class="mb-1.5 block text-sm font-semibold text-[#334155]">Foto profil <span class="font-normal text-[#64748B]">(opsional)</span></label>
                            <input id="profile_photo" name="profile_photo" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-[#64748B] file:mr-3 file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-2 file:text-xs file:font-semibold file:text-[#123B5D] hover:file:bg-[#EAF6F4]">
                            <p class="mt-1 text-xs text-[#94A3B8]">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                            @error('profile_photo')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <label for="display_name" class="mb-1.5 block text-sm font-semibold text-[#334155]">Nama</label>
                            <input id="display_name" name="display_name" type="text" value="{{ old('display_name', $user->display_name) }}" maxlength="255" required class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:ring-2 focus:ring-[#14B8A6]/20">
                            @error('display_name')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-semibold text-[#334155]">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" maxlength="255" required autocomplete="email" class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:ring-2 focus:ring-[#14B8A6]/20">
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="location" class="mb-1.5 block text-sm font-semibold text-[#334155]">Lokasi</label>
                            <input id="location" name="location" type="text" value="{{ old('location', $user->location) }}" maxlength="120" class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:ring-2 focus:ring-[#14B8A6]/20">
                            @error('location')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="institution" class="mb-1.5 block text-sm font-semibold text-[#334155]">Institusi / Komunitas</label>
                            <input id="institution" name="institution" type="text" value="{{ old('institution', $user->institution) }}" maxlength="255" class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:ring-2 focus:ring-[#14B8A6]/20">
                            @error('institution')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="bio" class="mb-1.5 block text-sm font-semibold text-[#334155]">Bio</label>
                        <textarea id="bio" name="bio" rows="4" maxlength="1000" class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm leading-6 text-[#123B5D] outline-none transition focus:border-[#14B8A6] focus:ring-2 focus:ring-[#14B8A6]/20">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col-reverse justify-end gap-3 border-t border-[#E2E8F0] pt-5 sm:flex-row">
                        <a href="{{ route('relawan.profile.show') }}" class="inline-flex items-center justify-center rounded-xl border border-[#CBD5E1] px-5 py-3 text-sm font-semibold text-[#475569] transition hover:bg-[#F8FAFC]">Batal</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-[#14B8A6] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0D9488] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6] focus-visible:ring-offset-2">Simpan Profil</button>
                    </div>
                </form>
            </section>
        </x-volunteer-layout>
    </body>
</html>
