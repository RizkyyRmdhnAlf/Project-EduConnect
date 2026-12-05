<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Profil Relawan - EduConnect</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans antialiased">
        <x-volunteer-layout active="profile" title="Profil">
            <section class="overflow-hidden rounded-3xl border border-[#E2E8F0] bg-white shadow-sm">
                <div class="relative h-32 bg-gradient-to-r from-[#123B5D] via-[#14506F] to-[#14B8A6]">
                    <div class="absolute bottom-0 left-5 z-10 translate-y-1/2 sm:left-8">
                        @if ($user->profile_photo_path)
                            <img src="{{ asset('storage/'.$user->profile_photo_path) }}" alt="Foto profil {{ $user->display_name }}" class="h-20 w-20 rounded-2xl border-4 border-white bg-white object-cover shadow-sm">
                        @else
                            <span class="flex h-20 w-20 items-center justify-center rounded-2xl border-4 border-white bg-[#EAF6F4] text-2xl font-extrabold text-[#0D9488] shadow-sm">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->display_name, 0, 1)) }}</span>
                        @endif
                    </div>
                </div>
                <div class="px-5 pb-7 pt-14 sm:px-8">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <h2 class="break-words text-xl font-extrabold text-[#123B5D] sm:text-2xl">{{ $user->display_name }}</h2>
                            <p class="mt-1 break-all text-sm text-[#64748B]">{{ $user->email }}</p>
                        </div>
                        <a href="{{ route('relawan.profile.edit') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#123B5D] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0D2B45] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9" /><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" /></svg>
                            Edit Profil
                        </a>
                    </div>
                    <div class="mt-7 flex flex-wrap gap-2">
                        <span class="rounded-full bg-[#EAF6F4] px-3 py-1.5 text-xs font-bold text-[#0D9488]">{{ $user->role?->label() ?? 'Relawan' }}</span>
                        @if ($user->institution)
                            <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">{{ $user->institution }}</span>
                        @endif
                    </div>
                </div>
            </section>

            <section class="mt-5 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:p-7">
                <div class="mb-5">
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#0D9488]">Informasi Relawan</p>
                    <h2 class="mt-1 text-lg font-bold text-[#123B5D]">Tentang saya</h2>
                </div>
                <dl class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-[#94A3B8]">Nama</dt>
                        <dd class="mt-1.5 text-sm font-semibold text-[#123B5D]">{{ $user->display_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-[#94A3B8]">Email</dt>
                        <dd class="mt-1.5 break-all text-sm font-semibold text-[#123B5D]">{{ $user->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-[#94A3B8]">Lokasi</dt>
                        <dd class="mt-1.5 text-sm font-semibold text-[#123B5D]">{{ $user->location ?: 'Belum diisi' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-[#94A3B8]">Institusi / Komunitas</dt>
                        <dd class="mt-1.5 text-sm font-semibold text-[#123B5D]">{{ $user->institution ?: 'Belum diisi' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold uppercase tracking-wide text-[#94A3B8]">Bio</dt>
                        <dd class="mt-1.5 whitespace-pre-line text-sm leading-6 text-[#475569]">{{ $user->bio ?: 'Ceritakan minat dan bentuk bantuan yang dapat Anda berikan.' }}</dd>
                    </div>
                </dl>
            </section>
        </x-volunteer-layout>
    </body>
</html>
