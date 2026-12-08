@php
    $currentRole = old('role', $selectedRole ?? 'pelajar');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Daftar akun EduConnect sebagai Pelajar, Relawan/Komunitas, atau Pengelola Tempat Belajar.">

        <title>Registrasi Akun - EduConnect</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link
            rel="stylesheet"
            href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
            integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
            crossorigin=""
        >
        <script
            src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""
            defer
        ></script>
    </head>
    <body class="min-h-screen bg-white font-sans text-[#334155] antialiased">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-xl focus:bg-[#123B5D] focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
        >
            Lewati ke konten utama
        </a>

        <main id="main-content" class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
            {{-- Panel Kiri Sticky Full-Height Visual (Selaras Halaman Login) --}}
            <div class="selection-on-dark relative hidden overflow-hidden bg-[#123B5D] lg:sticky lg:top-0 lg:col-span-5 lg:flex lg:h-screen lg:flex-col lg:justify-between lg:p-10">
                <img
                    src="{{ asset('images/login-community.jpg') }}"
                    alt="Suasana presentasi dan belajar bersama komunitas EduConnect"
                    width="768"
                    height="1024"
                    fetchpriority="high"
                    decoding="async"
                    class="absolute inset-0 h-full w-full object-cover object-center"
                />
                <div
                    class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0B2239]/92 via-[#0B2239]/40 to-[#0B2239]/60"
                    aria-hidden="true"
                ></div>

                <div class="relative">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex min-h-[44px] items-center gap-2 rounded-xl text-sm font-semibold text-[#E2E8F0] transition-colors hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m12 19-7-7 7-7" />
                            <path d="M19 12H5" />
                        </svg>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>

                <div class="relative max-w-md">
                    <p class="text-xs font-semibold text-[#E2E8F0]">
                        Pendidikan tumbuh dari koneksi
                    </p>
                    <p class="mt-2 text-2xl font-extrabold leading-snug tracking-tight text-white xl:text-3xl">
                        Bergabung bersama pelajar, relawan, dan pengelola ruang belajar.
                    </p>
                </div>
            </div>

            {{-- Panel Kanan Form Registrasi --}}
            <div class="flex min-h-screen flex-col justify-center bg-white px-5 py-8 sm:px-10 lg:col-span-7 lg:px-14 lg:py-12">
                <div class="mx-auto w-full max-w-2xl">
                    {{-- Header Logo & Judul --}}
                    <div class="flex items-center justify-between gap-4">
                        <a
                            href="{{ route('home') }}"
                            aria-label="Beranda EduConnect"
                            class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-[#123B5D] text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z" />
                                <path d="M22 10v6" />
                                <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5" />
                            </svg>
                        </a>

                        <a
                            href="{{ route('home') }}"
                            class="inline-flex min-h-[44px] items-center gap-1.5 text-xs font-semibold text-[#475569] transition-colors hover:text-[#123B5D] focus:outline-none focus-visible:underline lg:hidden"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m12 19-7-7 7-7" />
                                <path d="M19 12H5" />
                            </svg>
                            <span>Beranda</span>
                        </a>
                    </div>

                    <h1 class="mt-5 text-2xl font-extrabold tracking-tight text-[#123B5D] sm:text-3xl">
                        Buat Akun EduConnect Anda
                    </h1>
                    <p class="mt-1.5 text-sm leading-relaxed text-[#475569]">
                        Pilih peran yang sesuai dengan tujuan Anda. Formulir akan menyesuaikan kebutuhan informasi secara otomatis.
                    </p>

                    {{-- Pesan Error Terstruktur --}}
                    @if ($errors->any())
                        <div
                            role="alert"
                            aria-live="polite"
                            class="mt-6 rounded-xl border border-red-300 bg-red-50 p-4 text-xs text-red-900"
                        >
                            <p class="font-bold">Mohon periksa kembali data pendaftaran Anda</p>
                            <ul class="mt-1.5 list-disc space-y-0.5 pl-4 leading-relaxed">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.store') }}" id="registration-form" enctype="multipart/form-data" class="mt-7" novalidate>
                        @csrf

                        {{-- 1. Pemilihan Peran Pengguna (3 Role: Pelajar, Relawan, Pengelola) --}}
                        <fieldset>
                            <legend class="text-sm font-bold text-[#123B5D]">
                                1. Pilih Peran Anda di EduConnect
                            </legend>

                            <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                {{-- Role 1: Pelajar / Siswa --}}
                                <label
                                    for="role-pelajar"
                                    data-role-card="pelajar"
                                    class="role-card relative flex min-h-[44px] cursor-pointer flex-col justify-between rounded-2xl border-2 p-4 transition-colors duration-200"
                                >
                                    <input
                                        type="radio"
                                        id="role-pelajar"
                                        name="role"
                                        value="pelajar"
                                        class="sr-only"
                                        @checked($currentRole === 'pelajar')
                                    />
                                    <div>
                                        <div class="flex items-center justify-between">
                                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EAF6F4] text-[#0F766E]">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M12 7v14" />
                                                    <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z" />
                                                </svg>
                                            </span>
                                            <span class="role-check-badge flex h-5 w-5 items-center justify-center rounded-full border border-[#CBD5E1]">
                                                <span class="role-check-dot h-2.5 w-2.5 rounded-full bg-[#0F766E] opacity-0 transition-opacity"></span>
                                            </span>
                                        </div>
                                        <span class="mt-3 block text-sm font-bold text-[#123B5D]">
                                            Pelajar / Siswa
                                        </span>
                                        <span class="mt-1 block text-xs leading-relaxed text-[#475569]">
                                            Cari tempat belajar dan laporkan kebutuhanmu.
                                        </span>
                                    </div>
                                </label>

                                {{-- Role 2: Relawan / Komunitas --}}
                                <label
                                    for="role-relawan"
                                    data-role-card="relawan"
                                    class="role-card relative flex min-h-[44px] cursor-pointer flex-col justify-between rounded-2xl border-2 p-4 transition-colors duration-200"
                                >
                                    <input
                                        type="radio"
                                        id="role-relawan"
                                        name="role"
                                        value="relawan"
                                        class="sr-only"
                                        @checked($currentRole === 'relawan')
                                    />
                                    <div>
                                        <div class="flex items-center justify-between">
                                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EAF6F4] text-[#0F766E]">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                                                </svg>
                                            </span>
                                            <span class="role-check-badge flex h-5 w-5 items-center justify-center rounded-full border border-[#CBD5E1]">
                                                <span class="role-check-dot h-2.5 w-2.5 rounded-full bg-[#0F766E] opacity-0 transition-opacity"></span>
                                            </span>
                                        </div>
                                        <span class="mt-3 block text-sm font-bold text-[#123B5D]">
                                            Relawan / Komunitas
                                        </span>
                                        <span class="mt-1 block text-xs leading-relaxed text-[#475569]">
                                            Tawarkan bimbingan atau sumber belajar.
                                        </span>
                                    </div>
                                </label>

                                {{-- Role 3: Pengelola Tempat Belajar --}}
                                <label
                                    for="role-pengelola"
                                    data-role-card="pengelola"
                                    class="role-card relative flex min-h-[44px] cursor-pointer flex-col justify-between rounded-2xl border-2 p-4 transition-colors duration-200"
                                >
                                    <input
                                        type="radio"
                                        id="role-pengelola"
                                        name="role"
                                        value="pengelola"
                                        class="sr-only"
                                        @checked($currentRole === 'pengelola')
                                    />
                                    <div>
                                        <div class="flex items-center justify-between">
                                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#EAF6F4] text-[#0F766E]">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z" />
                                                    <path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2" />
                                                    <path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2" />
                                                    <path d="M10 6h4" />
                                                    <path d="M10 10h4" />
                                                    <path d="M10 14h4" />
                                                    <path d="M10 18h4" />
                                                </svg>
                                            </span>
                                            <span class="role-check-badge flex h-5 w-5 items-center justify-center rounded-full border border-[#CBD5E1]">
                                                <span class="role-check-dot h-2.5 w-2.5 rounded-full bg-[#0F766E] opacity-0 transition-opacity"></span>
                                            </span>
                                        </div>
                                        <span class="mt-3 block text-sm font-bold text-[#123B5D]">
                                            Pengelola Tempat Belajar
                                        </span>
                                        <span class="mt-1 block text-xs leading-relaxed text-[#475569]">
                                            Daftarkan dan kelola ruang belajarmu.
                                        </span>
                                    </div>
                                </label>
                            </div>
                            @error('role')
                                <p class="mt-2 text-xs font-medium text-red-700">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        {{-- Banner Kontekstual Role --}}
                        <div class="mt-4 flex items-center gap-3 rounded-xl border border-[#0F766E]/25 bg-[#EAF6F4]/70 px-4 py-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-[#0F766E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                            <p id="role-context-banner" class="text-xs leading-relaxed text-[#123B5D]">
                                Anda mendaftar sebagai <strong>Pelajar / Siswa</strong> untuk mencari ruang belajar dan melaporkan kebutuhan pendidikan.
                            </p>
                        </div>

                        {{-- 2. Informasi Akun & Detail Peran --}}
                        <div class="mt-6 border-t border-[#E2E8F0] pt-6">
                            <h2 class="text-sm font-bold text-[#123B5D]">
                                2. Informasi Akun &amp; Detail Peran
                            </h2>

                            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                {{-- Nama Lengkap --}}
                                <div>
                                    <label for="display_name" id="label-display-name" class="block text-xs font-semibold text-[#475569]">
                                        Nama Lengkap Pelajar
                                    </label>
                                    <input
                                        id="display_name"
                                        type="text"
                                        name="display_name"
                                        value="{{ old('display_name') }}"
                                        required
                                        autocomplete="name"
                                        placeholder="Nama lengkap kamu"
                                        @class([
                                            'mt-1.5 min-h-[44px] w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#123B5D] placeholder:text-[#64748B] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                            'border-red-600 bg-red-50/40 focus:border-red-600 focus:ring-red-600/20' => $errors->has('display_name'),
                                            'border-[#64748B] bg-[#F1F5F9]/70 focus:border-[#0F766E] focus:ring-[#0F766E]/25' => ! $errors->has('display_name'),
                                        ])
                                    />
                                    @error('display_name')
                                        <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div>
                                    <label for="email" class="block text-xs font-semibold text-[#475569]">
                                        Alamat Email
                                    </label>
                                    <input
                                        id="email"
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        autocomplete="email"
                                        placeholder="nama@email.com"
                                        @class([
                                            'mt-1.5 min-h-[44px] w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#123B5D] placeholder:text-[#64748B] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                            'border-red-600 bg-red-50/40 focus:border-red-600 focus:ring-red-600/20' => $errors->has('email'),
                                            'border-[#64748B] bg-[#F1F5F9]/70 focus:border-[#0F766E] focus:ring-[#0F766E]/25' => ! $errors->has('email'),
                                        ])
                                    />
                                    @error('email')
                                        <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Institusi / Bidang / Nama Tempat --}}
                                <div>
                                    <label for="institution" id="label-institution" class="block text-xs font-semibold text-[#475569]">
                                        Asal Sekolah / Jenjang Pendidikan
                                    </label>
                                    <input
                                        id="institution"
                                        type="text"
                                        name="institution"
                                        value="{{ old('institution') }}"
                                        required
                                        placeholder="SMAN 1 Kota Jambi (Kelas 11)"
                                        @class([
                                            'mt-1.5 min-h-[44px] w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#123B5D] placeholder:text-[#64748B] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                            'border-red-600 bg-red-50/40 focus:border-red-600 focus:ring-red-600/20' => $errors->has('institution'),
                                            'border-[#64748B] bg-[#F1F5F9]/70 focus:border-[#0F766E] focus:ring-[#0F766E]/25' => ! $errors->has('institution'),
                                        ])
                                    />
                                    <p id="hint-institution" class="mt-1 text-xs text-[#475569]">
                                        Cantumkan sekolah, kampus, atau jenjang pendidikan Anda saat ini.
                                    </p>
                                    @error('institution')
                                        <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Lokasi / Kota --}}
                                <div>
                                    <label for="location" id="label-location" class="block text-xs font-semibold text-[#475569]">
                                        Kota / Kabupaten Domisili
                                    </label>
                                    <input
                                        id="location"
                                        type="text"
                                        name="location"
                                        value="{{ old('location') }}"
                                        required
                                        placeholder="Kota Jambi"
                                        @class([
                                            'mt-1.5 min-h-[44px] w-full rounded-xl border px-3.5 py-2.5 text-sm text-[#123B5D] placeholder:text-[#64748B] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                            'border-red-600 bg-red-50/40 focus:border-red-600 focus:ring-red-600/20' => $errors->has('location'),
                                            'border-[#64748B] bg-[#F1F5F9]/70 focus:border-[#0F766E] focus:ring-[#0F766E]/25' => ! $errors->has('location'),
                                        ])
                                    />
                                    @error('location')
                                        <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Bio / Deskripsi Dinamis --}}
                                <div class="sm:col-span-2">
                                    <label for="bio" id="label-bio" class="block text-xs font-semibold text-[#475569]">
                                        Kebutuhan Belajar Utama (Opsional)
                                    </label>
                                    <textarea
                                        id="bio"
                                        name="bio"
                                        rows="2"
                                        placeholder="Ceritakan singkat fasilitas ruang belajar atau pendampingan yang sedang kamu butuhkan"
                                        class="mt-1.5 w-full rounded-xl border border-[#64748B] bg-[#F1F5F9]/70 px-3.5 py-2.5 text-sm text-[#123B5D] placeholder:text-[#64748B] transition-colors focus:border-[#0F766E] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                                    >{{ old('bio') }}</textarea>
                                    @error('bio')
                                        <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Detail Khusus Pengelola Tempat Belajar --}}
                                <div
                                    id="manager-place-fields"
                                    @class([
                                        'grid grid-cols-1 gap-4 rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-5 sm:col-span-2 sm:grid-cols-2',
                                        'hidden' => $currentRole !== 'pengelola',
                                    ])
                                >
                                    <div class="sm:col-span-2">
                                        <h3 class="text-sm font-bold text-[#123B5D]">Detail tempat belajar</h3>
                                        <p class="mt-1 text-xs leading-relaxed text-[#475569]">
                                            Tempat ini akan dikirim ke admin untuk diverifikasi sebelum tampil di direktori.
                                        </p>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="place_address" class="block text-xs font-semibold text-[#475569]">
                                            Alamat lengkap tempat belajar
                                        </label>
                                        <input
                                            id="place_address"
                                            type="text"
                                            name="place_address"
                                            value="{{ old('place_address') }}"
                                            maxlength="1200"
                                            placeholder="Nama jalan, nomor, kelurahan, dan kecamatan"
                                            class="mt-1.5 min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2.5 text-sm text-[#123B5D] placeholder:text-[#64748B] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                                        />
                                        @error('place_address')
                                            <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label for="place_image" class="block text-xs font-semibold text-[#475569]">
                                            Foto tempat belajar (opsional)
                                        </label>
                                        <input
                                            id="place_image"
                                            type="file"
                                            name="place_image"
                                            accept="image/jpeg,image/png,image/webp"
                                            class="mt-1.5 block min-h-[44px] w-full overflow-hidden rounded-xl border border-[#64748B] bg-white text-xs text-[#334155] file:mr-4 file:min-h-[44px] file:cursor-pointer file:border-0 file:border-r file:border-[#E2E8F0] file:bg-[#EAF6F4] file:px-4 file:font-semibold file:text-[#0F766E] hover:file:bg-[#D1EFEA] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                                        />
                                        <p class="mt-1.5 text-xs text-[#475569]">JPG, PNG, atau WEBP, maksimal 3 MB.</p>
                                        @error('place_image')
                                            <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                                        @enderror
                                        <img id="place-image-preview" width="640" height="400" class="mt-3 hidden aspect-[16/10] w-full rounded-xl object-cover" alt="Pratinjau foto tempat belajar">
                                    </div>

                                    <div class="sm:col-span-2">
                                        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                                            <div>
                                                <p class="text-xs font-semibold text-[#475569]">Pilih titik pada peta</p>
                                                <p class="mt-0.5 text-xs text-[#475569]">Klik peta untuk menandai lokasi, atau geser penanda.</p>
                                            </div>
                                            <button
                                                type="button"
                                                id="use-current-location"
                                                class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-2 rounded-xl border border-[#64748B] bg-white px-4 py-2 text-xs font-semibold text-[#123B5D] transition-colors hover:border-[#0F766E] hover:bg-[#EAF6F4] hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                                            >
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#0F766E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0" />
                                                    <circle cx="12" cy="10" r="3" />
                                                </svg>
                                                <span>Gunakan lokasi perangkat</span>
                                            </button>
                                        </div>
                                        <div id="location-picker-map" class="mt-3 h-64 overflow-hidden rounded-xl border border-[#CBD5E1] bg-slate-100" role="application" aria-label="Peta untuk memilih lokasi tempat belajar"></div>
                                        <p id="location-map-error" class="mt-2 hidden text-xs font-medium text-red-700" role="alert"></p>
                                    </div>

                                    <div>
                                        <label for="latitude" class="block text-xs font-semibold text-[#475569]">Lintang (latitude)</label>
                                        <input
                                            id="latitude"
                                            type="number"
                                            name="latitude"
                                            value="{{ old('latitude') }}"
                                            min="-90"
                                            max="90"
                                            step="any"
                                            class="mt-1.5 min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                                        />
                                        @error('latitude')
                                            <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="longitude" class="block text-xs font-semibold text-[#475569]">Bujur (longitude)</label>
                                        <input
                                            id="longitude"
                                            type="number"
                                            name="longitude"
                                            value="{{ old('longitude') }}"
                                            min="-180"
                                            max="180"
                                            step="any"
                                            class="mt-1.5 min-h-[44px] w-full rounded-xl border border-[#64748B] bg-white px-3.5 py-2.5 text-sm text-[#123B5D] focus:border-[#0F766E] focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                                        />
                                        @error('longitude')
                                            <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Kata Sandi --}}
                                <div>
                                    <label for="password" class="block text-xs font-semibold text-[#475569]">
                                        Kata Sandi
                                    </label>
                                    <div class="relative mt-1.5">
                                        <input
                                            id="password"
                                            type="password"
                                            name="password"
                                            required
                                            autocomplete="new-password"
                                            placeholder="Minimal 8 karakter"
                                            @class([
                                                'min-h-[44px] w-full rounded-xl border py-2.5 pr-11 pl-3.5 text-sm text-[#123B5D] placeholder:text-[#64748B] transition-colors focus:bg-white focus:outline-none focus:ring-2',
                                                'border-red-600 bg-red-50/40 focus:border-red-600 focus:ring-red-600/20' => $errors->has('password'),
                                                'border-[#64748B] bg-[#F1F5F9]/70 focus:border-[#0F766E] focus:ring-[#0F766E]/25' => ! $errors->has('password'),
                                            ])
                                        />
                                        <button
                                            type="button"
                                            id="toggle-password"
                                            aria-label="Tampilkan kata sandi"
                                            aria-pressed="false"
                                            class="absolute inset-y-0 right-0 flex min-w-[44px] items-center justify-center rounded-r-xl text-[#475569] transition-colors hover:text-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                                        >
                                            <svg id="eye-open-password" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                            <svg id="eye-closed-password" xmlns="http://www.w3.org/2000/svg" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M3 3l18 18" />
                                                <path d="M10.58 10.58a2 2 0 0 0 2.83 2.83" />
                                                <path d="M9.88 5.09A10.77 10.77 0 0 1 12 4.8c5.2 0 9.27 3.11 10.5 7.2a10.9 10.9 0 0 1-4.1 5.5" />
                                                <path d="M6.61 6.61A11.7 11.7 0 0 0 1.5 12c1.23 4.09 5.3 7.2 10.5 7.2 1.17 0 2.28-.19 3.31-.55" />
                                            </svg>
                                        </button>
                                    </div>
                                    @error('password')
                                        <p class="mt-1 text-xs font-medium text-red-700">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Konfirmasi Kata Sandi --}}
                                <div>
                                    <label for="password_confirmation" class="block text-xs font-semibold text-[#475569]">
                                        Konfirmasi Kata Sandi
                                    </label>
                                    <div class="relative mt-1.5">
                                        <input
                                            id="password_confirmation"
                                            type="password"
                                            name="password_confirmation"
                                            required
                                            autocomplete="new-password"
                                            placeholder="Ulangi kata sandi Anda"
                                            class="min-h-[44px] w-full rounded-xl border border-[#64748B] bg-[#F1F5F9]/70 py-2.5 pr-11 pl-3.5 text-sm text-[#123B5D] placeholder:text-[#64748B] transition-colors focus:border-[#0F766E] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0F766E]/25"
                                        />
                                        <button
                                            type="button"
                                            id="toggle-password-confirmation"
                                            aria-label="Tampilkan konfirmasi kata sandi"
                                            aria-pressed="false"
                                            class="absolute inset-y-0 right-0 flex min-w-[44px] items-center justify-center rounded-r-xl text-[#475569] transition-colors hover:text-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                                        >
                                            <svg id="eye-open-confirmation" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                            <svg id="eye-closed-confirmation" xmlns="http://www.w3.org/2000/svg" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M3 3l18 18" />
                                                <path d="M10.58 10.58a2 2 0 0 0 2.83 2.83" />
                                                <path d="M9.88 5.09A10.77 10.77 0 0 1 12 4.8c5.2 0 9.27 3.11 10.5 7.2a10.9 10.9 0 0 1-4.1 5.5" />
                                                <path d="M6.61 6.61A11.7 11.7 0 0 0 1.5 12c1.23 4.09 5.3 7.2 10.5 7.2 1.17 0 2.28-.19 3.31-.55" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Tombol Submit & Tautan Masuk --}}
                        <div class="mt-7 space-y-4">
                            <button
                                type="submit"
                                id="submit-register-btn"
                                class="inline-flex min-h-[46px] w-full items-center justify-center rounded-xl bg-[#123B5D] px-6 py-2.5 text-sm font-bold text-white transition-colors duration-200 hover:bg-[#0F766E] active:bg-[#0D2A42] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                            >
                                <span id="submit-register-label">Daftar sebagai Pelajar</span>
                            </button>

                            <p class="text-center text-xs text-[#475569]">
                                Sudah memiliki akun?
                                <a
                                    href="{{ route('login') }}"
                                    class="font-bold text-[#0F766E] underline underline-offset-4 transition-colors hover:text-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                                >
                                    Masuk di sini
                                </a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </main>

        @stack('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                function setupPasswordToggle(inputId, buttonId, openIconId, closedIconId, showLabel, hideLabel) {
                    const passwordInput = document.getElementById(inputId);
                    const toggleButton = document.getElementById(buttonId);
                    const eyeOpen = document.getElementById(openIconId);
                    const eyeClosed = document.getElementById(closedIconId);

                    if (!passwordInput || !toggleButton || !eyeOpen || !eyeClosed) {
                        return;
                    }

                    toggleButton.addEventListener('click', function () {
                        const willShowPassword = passwordInput.type === 'password';

                        passwordInput.type = willShowPassword ? 'text' : 'password';
                        eyeOpen.classList.toggle('hidden', willShowPassword);
                        eyeClosed.classList.toggle('hidden', !willShowPassword);

                        toggleButton.setAttribute(
                            'aria-label',
                            willShowPassword ? hideLabel : showLabel
                        );
                        toggleButton.setAttribute('aria-pressed', String(willShowPassword));
                    });
                }

                setupPasswordToggle(
                    'password',
                    'toggle-password',
                    'eye-open-password',
                    'eye-closed-password',
                    'Tampilkan kata sandi',
                    'Sembunyikan kata sandi'
                );

                setupPasswordToggle(
                    'password_confirmation',
                    'toggle-password-confirmation',
                    'eye-open-confirmation',
                    'eye-closed-confirmation',
                    'Tampilkan konfirmasi kata sandi',
                    'Sembunyikan konfirmasi kata sandi'
                );

                const roleCopy = {
                    pelajar: {
                        banner: 'Anda mendaftar sebagai <strong>Pelajar / Siswa</strong> untuk mencari ruang belajar dan melaporkan kebutuhan pendidikan.',
                        displayNameLabel: 'Nama Lengkap Pelajar',
                        displayNamePlaceholder: 'Nama lengkap kamu',
                        institutionLabel: 'Asal Sekolah / Jenjang Pendidikan',
                        institutionPlaceholder: 'Nama sekolah atau jenjang pendidikan',
                        institutionHint: 'Cantumkan sekolah, kampus, atau jenjang pendidikan Anda saat ini.',
                        locationLabel: 'Kota / Kabupaten Domisili',
                        locationPlaceholder: 'Kota atau kabupaten domisili',
                        bioLabel: 'Kebutuhan Belajar Utama (Opsional)',
                        bioPlaceholder: 'Ceritakan singkat fasilitas ruang belajar atau pendampingan yang sedang kamu butuhkan',
                        submitLabel: 'Daftar sebagai Pelajar'
                    },
                    relawan: {
                        banner: 'Anda mendaftar sebagai <strong>Relawan / Komunitas</strong> untuk menawarkan bantuan mengajar, pendampingan, atau sumber daya.',
                        displayNameLabel: 'Nama Relawan atau Komunitas',
                        displayNamePlaceholder: 'Nama lengkap atau nama komunitas',
                        institutionLabel: 'Bidang Keahlian / Fokus Bantuan',
                        institutionPlaceholder: 'Bidang mengajar atau jenis bantuan',
                        institutionHint: 'Sebutkan keahlian mengajar, materi bimbingan, atau jenis dukungan yang dapat diberikan.',
                        locationLabel: 'Kota / Area Jangkauan Relawan',
                        locationPlaceholder: 'Kota atau area jangkauan',
                        bioLabel: 'Rencana Kontribusi & Pengalaman Singkat (Opsional)',
                        bioPlaceholder: 'Ceritakan pengalaman kerelawanan atau jadwal ketersediaan Anda untuk mendampingi pelajar',
                        submitLabel: 'Daftar sebagai Relawan'
                    },
                    pengelola: {
                        banner: 'Anda mendaftar sebagai <strong>Pengelola Tempat Belajar</strong>. Akun berstatus Menunggu Verifikasi sebelum dapat menggunakan fitur Pengelola.',
                        displayNameLabel: 'Nama Penanggung Jawab / Pengelola',
                        displayNamePlaceholder: 'Nama penanggung jawab',
                        institutionLabel: 'Nama Ruang Belajar / Perpustakaan',
                        institutionPlaceholder: 'Nama ruang belajar atau perpustakaan',
                        institutionHint: 'Nama resmi atau komunitas dari tempat belajar yang Anda kelola.',
                        locationLabel: 'Kota / Kabupaten Lokasi Belajar',
                        locationPlaceholder: 'Kota atau kabupaten lokasi',
                        bioLabel: 'Deskripsi Singkat & Fasilitas Ruang Belajar (Opsional)',
                        bioPlaceholder: 'Jelaskan jam operasional, fasilitas utama (Wi-Fi, Area Baca, Ruang Diskusi), dan kapasitas ruang',
                        submitLabel: 'Daftar sebagai Pengelola Tempat'
                    }
                };

                const radioInputs = document.querySelectorAll('input[name="role"]');
                const cards = document.querySelectorAll('[data-role-card]');
                const managerPlaceFields = document.getElementById('manager-place-fields');
                const placeAddressInput = document.getElementById('place_address');
                const latitudeInput = document.getElementById('latitude');
                const longitudeInput = document.getElementById('longitude');
                const mapError = document.getElementById('location-map-error');
                const locationPickerButton = document.getElementById('use-current-location');
                const placeImageInput = document.getElementById('place_image');
                const placeImagePreview = document.getElementById('place-image-preview');
                let locationMap = null;
                let locationMarker = null;

                function showMapError(message) {
                    if (!mapError) {
                        return;
                    }

                    mapError.textContent = message;
                    mapError.classList.toggle('hidden', message === '');
                }

                function updateMarker(latitude, longitude, centerMap) {
                    if (!locationMap || !window.L) {
                        return;
                    }

                    const point = [latitude, longitude];
                    if (locationMarker) {
                        locationMarker.setLatLng(point);
                    } else {
                        locationMarker = window.L.marker(point, { draggable: true }).addTo(locationMap);
                        locationMarker.on('dragend', function () {
                            const markerPoint = locationMarker.getLatLng();
                            latitudeInput.value = markerPoint.lat.toFixed(7);
                            longitudeInput.value = markerPoint.lng.toFixed(7);
                        });
                    }

                    if (centerMap) {
                        locationMap.setView(point, Math.max(locationMap.getZoom(), 15));
                    }
                }

                function setSelectedLocation(latitude, longitude) {
                    latitudeInput.value = latitude.toFixed(7);
                    longitudeInput.value = longitude.toFixed(7);
                    updateMarker(latitude, longitude, true);
                    showMapError('');
                }

                function initializeLocationMap() {
                    const mapElement = document.getElementById('location-picker-map');
                    if (!mapElement || !managerPlaceFields || managerPlaceFields.classList.contains('hidden')) {
                        return;
                    }

                    if (!window.L) {
                        showMapError('Peta tidak dapat dimuat. Anda tetap dapat mengisi koordinat secara manual.');
                        return;
                    }

                    if (!locationMap) {
                        const latitude = Number(latitudeInput.value);
                        const longitude = Number(longitudeInput.value);
                        const hasCoordinates = latitudeInput.value !== '' && longitudeInput.value !== ''
                            && Number.isFinite(latitude) && Number.isFinite(longitude);
                        const initialPoint = hasCoordinates ? [latitude, longitude] : [-1.6101, 103.6131];

                        locationMap = window.L.map(mapElement).setView(initialPoint, hasCoordinates ? 15 : 12);
                        window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: '&copy; OpenStreetMap contributors',
                        }).addTo(locationMap);
                        locationMap.on('click', function (event) {
                            setSelectedLocation(event.latlng.lat, event.latlng.lng);
                        });

                        if (hasCoordinates) {
                            updateMarker(latitude, longitude, false);
                        }

                        [latitudeInput, longitudeInput].forEach(function (input) {
                            input.addEventListener('change', function () {
                                const nextLatitude = Number(latitudeInput.value);
                                const nextLongitude = Number(longitudeInput.value);
                                if (latitudeInput.value !== '' && longitudeInput.value !== ''
                                    && Number.isFinite(nextLatitude) && Number.isFinite(nextLongitude)
                                    && nextLatitude >= -90 && nextLatitude <= 90
                                    && nextLongitude >= -180 && nextLongitude <= 180) {
                                    updateMarker(nextLatitude, nextLongitude, true);
                                }
                            });
                        });
                    }

                    window.setTimeout(function () {
                        locationMap.invalidateSize();
                    }, 100);
                }

                if (locationPickerButton) {
                    locationPickerButton.addEventListener('click', function () {
                        if (!navigator.geolocation) {
                            showMapError('Perangkat ini tidak mendukung pembacaan lokasi. Silakan pilih titik pada peta.');
                            return;
                        }

                        locationPickerButton.disabled = true;
                        navigator.geolocation.getCurrentPosition(
                            function (position) {
                                setSelectedLocation(position.coords.latitude, position.coords.longitude);
                                locationPickerButton.disabled = false;
                            },
                            function () {
                                showMapError('Lokasi perangkat tidak dapat diakses. Periksa izin lokasi atau pilih titik pada peta.');
                                locationPickerButton.disabled = false;
                            },
                            { enableHighAccuracy: true, timeout: 10000 }
                        );
                    });
                }

                if (placeImageInput && placeImagePreview) {
                    placeImageInput.addEventListener('change', function () {
                        const image = placeImageInput.files && placeImageInput.files[0];
                        if (!image) {
                            placeImagePreview.src = '';
                            placeImagePreview.classList.add('hidden');
                            return;
                        }

                        const reader = new FileReader();
                        reader.addEventListener('load', function () {
                            placeImagePreview.src = String(reader.result);
                            placeImagePreview.classList.remove('hidden');
                        });
                        reader.readAsDataURL(image);
                    });
                }

                function applyRoleUI(role) {
                    const config = roleCopy[role] || roleCopy.pelajar;
                    const isManager = role === 'pengelola';

                    if (managerPlaceFields) {
                        managerPlaceFields.classList.toggle('hidden', !isManager);
                    }
                    if (placeAddressInput) {
                        placeAddressInput.required = isManager;
                    }
                    if (latitudeInput) {
                        latitudeInput.required = isManager;
                    }
                    if (longitudeInput) {
                        longitudeInput.required = isManager;
                    }
                    if (isManager) {
                        initializeLocationMap();
                    }

                    cards.forEach(function (card) {
                        const isSelected = card.getAttribute('data-role-card') === role;
                        const dot = card.querySelector('.role-check-dot');
                        const badge = card.querySelector('.role-check-badge');

                        card.classList.toggle('border-[#0F766E]', isSelected);
                        card.classList.toggle('bg-[#EAF6F4]/50', isSelected);
                        card.classList.toggle('border-[#E2E8F0]', !isSelected);
                        card.classList.toggle('bg-white', !isSelected);

                        if (dot) {
                            dot.classList.toggle('opacity-100', isSelected);
                            dot.classList.toggle('opacity-0', !isSelected);
                        }
                        if (badge) {
                            badge.classList.toggle('border-[#0F766E]', isSelected);
                            badge.classList.toggle('border-[#CBD5E1]', !isSelected);
                        }
                    });

                    const bannerEl = document.getElementById('role-context-banner');
                    const displayNameLabel = document.getElementById('label-display-name');
                    const displayNameInput = document.getElementById('display_name');
                    const institutionLabel = document.getElementById('label-institution');
                    const institutionInput = document.getElementById('institution');
                    const institutionHint = document.getElementById('hint-institution');
                    const locationLabel = document.getElementById('label-location');
                    const locationInput = document.getElementById('location');
                    const bioLabel = document.getElementById('label-bio');
                    const bioInput = document.getElementById('bio');
                    const submitLabel = document.getElementById('submit-register-label');

                    if (bannerEl) bannerEl.innerHTML = config.banner;
                    if (displayNameLabel) displayNameLabel.textContent = config.displayNameLabel;
                    if (displayNameInput) displayNameInput.setAttribute('placeholder', config.displayNamePlaceholder);
                    if (institutionLabel) institutionLabel.textContent = config.institutionLabel;
                    if (institutionInput) institutionInput.setAttribute('placeholder', config.institutionPlaceholder);
                    if (institutionHint) institutionHint.textContent = config.institutionHint;
                    if (locationLabel) locationLabel.textContent = config.locationLabel;
                    if (locationInput) locationInput.setAttribute('placeholder', config.locationPlaceholder);
                    if (bioLabel) bioLabel.textContent = config.bioLabel;
                    if (bioInput) bioInput.setAttribute('placeholder', config.bioPlaceholder);
                    if (submitLabel) submitLabel.textContent = config.submitLabel;
                }

                radioInputs.forEach(function (radio) {
                    radio.addEventListener('change', function () {
                        if (radio.checked) {
                            applyRoleUI(radio.value);
                        }
                    });
                });

                const checkedRadio = document.querySelector('input[name="role"]:checked');
                applyRoleUI(checkedRadio ? checkedRadio.value : 'pelajar');
            });
        </script>
    </body>
</html>
