@php
    $roleKey = $user->role?->value ?? 'pelajar';
    $initial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->display_name, 0, 1));
    $roleLabels = [
        'pelajar' => [
            'role_title' => 'Profil Siswa',
            'subtitle' => 'Perbarui data diri, asal sekolah, dan domisili agar pencarian ruang belajar serta laporan kebutuhanmu lebih akurat.',
            'institution_label' => 'Asal Sekolah / Jenjang Pendidikan',
            'institution_placeholder' => 'Nama sekolah atau jenjang pendidikan',
            'bio_label' => 'Kebutuhan Belajar Utama (Opsional)',
            'dashboard_route' => 'dashboard.pelajar',
        ],
        'pengelola' => [
            'role_title' => 'Profil Pengelola',
            'subtitle' => 'Perbarui informasi penanggung jawab dan lembaga ruang belajar yang ditampilkan kepada pelajar dan relawan.',
            'institution_label' => 'Nama Ruang Belajar / Lembaga',
            'institution_placeholder' => 'Nama ruang belajar atau lembaga',
            'bio_label' => 'Deskripsi Singkat Pengelola (Opsional)',
            'dashboard_route' => 'dashboard.pengelola',
        ],
        'admin' => [
            'role_title' => 'Profil Administrator',
            'subtitle' => 'Perbarui informasi akun administrator yang digunakan untuk moderasi dan verifikasi di EduConnect.',
            'institution_label' => 'Unit / Jabatan',
            'institution_placeholder' => 'Tim Moderasi EduConnect',
            'bio_label' => 'Catatan Profil (Opsional)',
            'dashboard_route' => 'dashboard.admin',
        ],
    ];
    $copy = $roleLabels[$roleKey] ?? $roleLabels['pelajar'];
@endphp

@php
    $formContent = view()->make('profile.partials.form', [
        'user' => $user,
        'initial' => $initial,
        'copy' => $copy,
    ])->render();
@endphp

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Edit Profil - EduConnect</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans text-[#334155] antialiased">
        @if ($user->hasRole('pelajar'))
            <x-student-layout active="profile" title="Edit Profil">
                {!! $formContent !!}
            </x-student-layout>
        @elseif ($user->hasRole('pengelola'))
            <x-manager-layout active="profile" title="Edit Profil">
                {!! $formContent !!}
            </x-manager-layout>
        @else
            {{-- Layout Admin Sticky Ringkas --}}
            <a
                href="#main-content"
                class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-xl focus:bg-[#123B5D] focus:px-4 focus:py-3 focus:text-sm focus:font-semibold focus:text-white focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
            >
                Lewati ke konten utama
            </a>

            <header class="sticky top-0 z-30 border-b border-[#E2E8F0] bg-white/95 backdrop-blur-xs">
                <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <a
                            href="{{ route('dashboard.admin') }}"
                            class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-xs font-semibold text-[#123B5D] transition-colors hover:border-[#0F766E] hover:bg-[#EAF6F4] hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] sm:text-sm"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m12 19-7-7 7-7" />
                                <path d="M19 12H5" />
                            </svg>
                            <span>Kembali ke Dashboard Admin</span>
                        </a>
                    </div>

                    <div class="flex items-center gap-2.5">
                        @if ($user->profile_photo_path)
                            <img src="{{ asset('storage/'.$user->profile_photo_path) }}" alt="" width="36" height="36" class="h-9 w-9 rounded-full border border-[#E2E8F0] object-cover">
                        @else
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#EAF6F4] text-sm font-bold text-[#0F766E]" aria-hidden="true">{{ $initial }}</span>
                        @endif
                        <span class="hidden text-sm font-bold text-[#123B5D] sm:inline">{{ $user->display_name }}</span>
                    </div>
                </div>
            </header>

            <main id="main-content" class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div role="status" aria-live="polite" class="mb-6 rounded-2xl border border-[#0F766E]/30 bg-[#EAF6F4] px-5 py-4 text-sm font-medium text-[#123B5D]">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div role="alert" class="mb-6 rounded-2xl border border-red-300 bg-red-50 px-5 py-4 text-sm font-medium text-red-900">
                        {{ session('error') }}
                    </div>
                @endif

                {!! $formContent !!}
            </main>
        @endif

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const input = document.getElementById('profile_photo');
                const preview = document.getElementById('profile-photo-preview');
                const fallback = document.getElementById('profile-photo-fallback');

                if (!input || !preview) return;

                input.addEventListener('change', function () {
                    const file = input.files && input.files[0];
                    if (!file) return;

                    const reader = new FileReader();
                    reader.addEventListener('load', function () {
                        preview.src = String(reader.result);
                        preview.classList.remove('hidden');
                        if (fallback) fallback.classList.add('hidden');
                    });
                    reader.readAsDataURL(file);
                });
            });
        </script>
    </body>
</html>
