@php
    $roleKey = $user->role?->value ?? 'pelajar';
    $initial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->display_name, 0, 1));
    $roleCopy = [
        'pelajar' => [
            'page_title' => 'Profil Siswa - EduConnect',
            'section_label' => 'Informasi Siswa',
            'institution_label' => 'Asal Sekolah / Jenjang',
            'bio_empty' => 'Belum ada catatan kebutuhan belajar. Klik Edit Profil untuk melengkapi profilmu.',
        ],
        'pengelola' => [
            'page_title' => 'Profil Pengelola - EduConnect',
            'section_label' => 'Informasi Pengelola',
            'institution_label' => 'Nama Ruang Belajar / Lembaga',
            'bio_empty' => 'Belum ada deskripsi pengelola. Klik Edit Profil untuk melengkapi informasi ruang belajarmu.',
        ],
        'admin' => [
            'page_title' => 'Profil Administrator - EduConnect',
            'section_label' => 'Informasi Administrator',
            'institution_label' => 'Unit / Jabatan',
            'bio_empty' => 'Belum ada catatan profil administrator.',
        ],
    ];
    $copy = $roleCopy[$roleKey] ?? $roleCopy['pelajar'];

    $summaryContent = view()->make('profile.partials.summary', [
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
        <title>{{ $copy['page_title'] }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans text-[#334155] antialiased">
        @if ($user->hasRole('pelajar'))
            <x-student-layout active="profile" title="Profil">
                {!! $summaryContent !!}
            </x-student-layout>
        @elseif ($user->hasRole('pengelola'))
            <x-manager-layout active="profile" title="Profil">
                {!! $summaryContent !!}
            </x-manager-layout>
        @else
            <x-admin-layout title="Profil">
                <a
                    href="{{ route('dashboard.admin') }}"
                    class="mb-5 inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-[#64748B] bg-white px-3.5 py-2 text-xs font-semibold text-[#123B5D] transition-colors hover:border-[#0F766E] hover:bg-[#EAF6F4] hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] sm:text-sm"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>
                    <span>Kembali ke Dashboard Admin</span>
                </a>

                {!! $summaryContent !!}
            </x-admin-layout>
        @endif
    </body>
</html>
