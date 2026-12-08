@php
    $admin = auth()->user();
    $adminInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($admin->display_name, 0, 1));
    $adminMenuItems = [
        ['key' => 'ringkasan', 'label' => 'Ringkasan', 'target' => 'ringkasan'],
        ['key' => 'tempat-belajar', 'label' => 'Verifikasi tempat', 'target' => 'tempat-belajar'],
        ['key' => 'akun', 'label' => 'Manajemen akun', 'target' => 'akun'],
        ['key' => 'laporan', 'label' => 'Laporan kebutuhan', 'target' => 'laporan'],
        ['key' => 'bantuan', 'label' => 'Tawaran bantuan', 'target' => 'bantuan'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard Administrator — EduConnect</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans text-[#334155] antialiased">
        <div class="min-h-screen bg-[#F8FAFC] text-[#334155]">
            <a
                href="#main-content"
                class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-xl focus:bg-[#123B5D] focus:px-4 focus:py-3 focus:text-sm focus:font-semibold focus:text-white focus:outline-none focus:ring-2 focus:ring-[#14B8A6]"
            >
                Lewati ke konten utama
            </a>

            <div class="flex min-h-screen">
                <aside class="sticky top-0 hidden h-screen w-72 shrink-0 flex-col justify-between border-r border-[#E2E8F0] bg-white px-5 py-7 lg:flex">
                    <div>
                        <a
                            href="{{ route('dashboard.admin') }}"
                            class="flex items-center gap-3 rounded-xl px-2 py-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                        >
                            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#14B8A6] text-white shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 3h8v8H3z" />
                                    <path d="M13 3h8v5h-8z" />
                                    <path d="M13 10h8v11h-8z" />
                                    <path d="M3 13h8v8H3z" />
                                </svg>
                            </span>
                            <span class="text-xl font-extrabold tracking-tight text-[#123B5D]">
                                EduConnect<span class="text-[#0F766E]">.</span>
                            </span>
                        </a>

                        <div class="mt-8 rounded-2xl bg-[#EAF6F4] p-4">
                            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#0F766E]">Pusat kontrol</p>
                            <p class="mt-1 text-sm leading-5 text-[#123B5D]">Kelola akun, moderasi laporan, dan verifikasi ruang belajar.</p>
                        </div>

                        <nav aria-label="Navigasi Admin" class="mt-7 space-y-1.5">
                            @foreach ($adminMenuItems as $item)
                                <a
                                    href="#{{ $item['target'] }}"
                                    data-admin-nav="{{ $item['key'] }}"
                                    data-active="{{ $item['key'] === 'ringkasan' ? 'true' : 'false' }}"
                                    @class([
                                        'group flex min-h-[44px] items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2',
                                        'bg-[#123B5D] text-white shadow-sm' => $item['key'] === 'ringkasan',
                                        'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#123B5D]' => $item['key'] !== 'ringkasan',
                                    ])
                                    @if ($item['key'] === 'ringkasan') aria-current="location" @endif
                                >
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#F1F5F9] text-[#475569] transition group-data-[active=true]:bg-white/10 group-data-[active=true]:text-[#5EEAD4] group-hover:bg-[#EAF6F4] group-hover:text-[#0F766E]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            @switch($item['key'])
                                                @case('ringkasan')
                                                    <rect x="3" y="3" width="8" height="8" rx="1.5" />
                                                    <rect x="13" y="3" width="8" height="5" rx="1.5" />
                                                    <rect x="13" y="10" width="8" height="11" rx="1.5" />
                                                    <rect x="3" y="13" width="8" height="8" rx="1.5" />
                                                    @break
                                                @case('tempat-belajar')
                                                    <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                                                    <circle cx="12" cy="10" r="2.5" />
                                                    @break
                                                @case('akun')
                                                    <circle cx="9" cy="8" r="4" />
                                                    <path d="M3 21a6 6 0 0 1 12 0" />
                                                    <path d="M16 11a4 4 0 0 0 0-7" />
                                                    <path d="M21 21a6 6 0 0 0-4-5.65" />
                                                    @break
                                                @case('laporan')
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                    <polyline points="14 2 14 8 20 8" />
                                                    <line x1="16" y1="13" x2="8" y2="13" />
                                                    <line x1="16" y1="17" x2="8" y2="17" />
                                                    @break
                                                @case('bantuan')
                                                    <path d="m8 12 3 3 5-6" />
                                                    <path d="M20 7v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2Z" />
                                                    @break
                                            @endswitch
                                        </svg>
                                    </span>
                                    <span class="min-w-0 flex-1">{{ $item['label'] }}</span>
                                    <span class="hidden h-1.5 w-1.5 rounded-full bg-[#5EEAD4] group-data-[active=true]:block" aria-hidden="true"></span>
                                </a>
                            @endforeach

                            <a
                                href="{{ route('profile.show') }}"
                                class="group flex min-h-[44px] items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-[#475569] transition duration-200 hover:bg-[#F1F5F9] hover:text-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                            >
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#F1F5F9] text-[#475569] transition group-hover:bg-[#EAF6F4] group-hover:text-[#0F766E]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <circle cx="12" cy="8" r="4" />
                                        <path d="M5 21a7 7 0 0 1 14 0" />
                                    </svg>
                                </span>
                                <span class="min-w-0 flex-1">Profil</span>
                            </a>
                        </nav>
                    </div>

                    <div class="border-t border-[#E2E8F0] pt-5">
                        <a href="{{ route('profile.show') }}" class="mb-3 flex min-h-[44px] min-w-0 items-center gap-3 rounded-xl px-2 py-2 transition-colors hover:bg-[#F8FAFC] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]">
                            @if ($admin->profile_photo_path)
                                <img src="{{ asset('storage/'.$admin->profile_photo_path) }}" alt="" width="40" height="40" class="h-10 w-10 shrink-0 rounded-full border border-[#E2E8F0] object-cover">
                            @else
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#EAF6F4] text-sm font-bold text-[#0F766E]" aria-hidden="true">
                                    {{ $adminInitial }}
                                </span>
                            @endif
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-[#123B5D]">{{ $admin->display_name }}</p>
                                <p class="truncate text-xs text-[#475569]">{{ $admin->email }}</p>
                            </div>
                        </a>
                    </div>
                </aside>

                <div class="min-w-0 flex-1">
                    <header class="sticky top-0 z-40 border-b border-[#E2E8F0] bg-white/95 backdrop-blur">
                        <div class="flex items-center justify-between gap-4 px-4 py-4 sm:px-7 lg:px-9">
                            <a href="{{ route('dashboard.admin') }}" class="flex items-center gap-3 lg:hidden">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#14B8A6] text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="3" width="8" height="8" rx="1.5" />
                                        <rect x="13" y="3" width="8" height="5" rx="1.5" />
                                        <rect x="13" y="10" width="8" height="11" rx="1.5" />
                                        <rect x="3" y="13" width="8" height="8" rx="1.5" />
                                    </svg>
                                </span>
                                <span class="text-lg font-extrabold text-[#123B5D]">
                                    EduConnect<span class="text-[#0F766E]">.</span>
                                </span>
                            </a>
                            <div class="hidden lg:block">
                                <p class="text-xs font-medium text-[#475569]">Dashboard Admin</p>
                                <p class="mt-0.5 text-xl font-bold text-[#123B5D]">Ringkasan</p>
                            </div>

                            <div class="relative" id="admin-profile-dropdown">
                                <button
                                    type="button"
                                    id="admin-profile-trigger"
                                    aria-expanded="false"
                                    aria-haspopup="menu"
                                    aria-controls="admin-profile-menu"
                                    class="inline-flex min-h-[44px] items-center gap-3 rounded-xl px-2 py-1.5 text-left transition hover:bg-[#F8FAFC] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                                >
                                    <span class="hidden text-right sm:block">
                                        <span class="block text-sm font-bold text-[#123B5D]">{{ $admin->display_name }}</span>
                                        <span class="block text-xs text-[#475569]">Administrator</span>
                                    </span>
                                    @if ($admin->profile_photo_path)
                                        <img src="{{ asset('storage/'.$admin->profile_photo_path) }}" alt="" width="40" height="40" class="h-10 w-10 rounded-full border border-[#E2E8F0] object-cover">
                                    @else
                                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#EAF6F4] text-sm font-bold text-[#0F766E]" aria-hidden="true">
                                            {{ $adminInitial }}
                                        </span>
                                    @endif
                                    <svg
                                        id="admin-profile-chevron"
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-4 w-4 text-[#475569] transition-transform duration-200"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>

                                <div
                                    id="admin-profile-menu"
                                    role="menu"
                                    aria-labelledby="admin-profile-trigger"
                                    aria-hidden="true"
                                    data-open="false"
                                    inert
                                    class="pointer-events-none absolute right-0 z-50 mt-2 w-60 translate-y-1 scale-95 rounded-2xl border border-[#E2E8F0] bg-white p-2 opacity-0 shadow-lg transition duration-150 ease-out data-[open=true]:pointer-events-auto data-[open=true]:translate-y-0 data-[open=true]:scale-100 data-[open=true]:opacity-100"
                                >
                                    <div class="border-b border-[#E2E8F0] px-3 py-2.5">
                                        <p class="truncate text-sm font-bold text-[#123B5D]">{{ $admin->display_name }}</p>
                                        <p class="truncate text-xs text-[#475569]">{{ $admin->email }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('logout') }}" class="mt-1.5">
                                        @csrf
                                        <button
                                            type="submit"
                                            role="menuitem"
                                            class="flex min-h-[44px] w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M10 17l5-5-5-5" />
                                                <path d="M15 12H3" />
                                                <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
                                            </svg>
                                            <span>Keluar dari akun</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <nav aria-label="Navigasi Admin mobile" class="flex gap-1.5 overflow-x-auto border-t border-[#F1F5F9] px-3 py-2 lg:hidden">
                            @foreach ($adminMenuItems as $item)
                                <a
                                    href="#{{ $item['target'] }}"
                                    data-admin-nav="{{ $item['key'] }}"
                                    data-active="{{ $item['key'] === 'ringkasan' ? 'true' : 'false' }}"
                                    @class([
                                        'inline-flex min-h-[44px] shrink-0 items-center rounded-xl px-3.5 py-2 text-xs font-semibold transition sm:px-4 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]',
                                        'bg-[#123B5D] text-white' => $item['key'] === 'ringkasan',
                                        'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#123B5D]' => $item['key'] !== 'ringkasan',
                                    ])
                                    @if ($item['key'] === 'ringkasan') aria-current="location" @endif
                                >{{ $item['label'] }}</a>
                            @endforeach
                            <a
                                href="{{ route('profile.show') }}"
                                class="inline-flex min-h-[44px] shrink-0 items-center rounded-xl px-3.5 py-2 text-xs font-semibold text-[#475569] transition hover:bg-[#F1F5F9] hover:text-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] sm:px-4 sm:text-sm"
                            >Profil</a>
                        </nav>
                    </header>

                    <main id="main-content" class="mx-auto w-full max-w-7xl p-4 sm:p-7 lg:p-9">
                        <section id="ringkasan" aria-labelledby="admin-summary-heading" class="scroll-mt-36">
                            <div class="relative overflow-hidden rounded-3xl bg-[#123B5D] p-6 text-white shadow-sm sm:p-9">
                                <div class="pointer-events-none absolute -right-12 -top-16 h-56 w-56 rounded-full bg-[#14B8A6]/20 blur-2xl" aria-hidden="true"></div>
                                <div class="relative max-w-3xl">
                                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-[#99F6E4]">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#5EEAD4]" aria-hidden="true"></span>
                                        Panel administrator
                                    </span>
                                    <h1 id="admin-summary-heading" class="mt-5 text-2xl font-extrabold tracking-tight sm:text-3xl">Selamat datang, {{ $admin->display_name }}.</h1>
                                    <p class="mt-3 max-w-2xl text-sm leading-6 text-[#E2E8F0] sm:text-base">
                                        Pantau aktivitas EduConnect dan tindak lanjuti verifikasi, akun, laporan kebutuhan, serta bantuan dari relawan.
                                    </p>
                                    <a
                                        href="#tempat-belajar"
                                        class="mt-6 inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#0F766E] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#0D9488] focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-[#123B5D]"
                                    >
                                        Tinjau antrean verifikasi
                                    </a>
                                </div>
                            </div>

                            <section aria-label="Statistik platform" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
                                @foreach ([
                                    ['label' => 'Tempat belajar', 'value' => $stats['locations_count'], 'caption' => $stats['pending_locations_count'].' menunggu verifikasi', 'target' => 'tempat-belajar', 'icon' => 'tempat-belajar'],
                                    ['label' => 'Akun pengguna', 'value' => $stats['users_count'], 'caption' => $stats['active_users_count'].' akun aktif', 'target' => 'akun', 'icon' => 'akun'],
                                    ['label' => 'Laporan kebutuhan', 'value' => $stats['needs_count'], 'caption' => $stats['pending_needs_count'].' menunggu moderasi', 'target' => 'laporan', 'icon' => 'laporan'],
                                    ['label' => 'Tawaran bantuan', 'value' => $stats['offers_count'], 'caption' => $stats['pending_offers_count'].' perlu tindak lanjut', 'target' => 'bantuan', 'icon' => 'bantuan'],
                                    ['label' => 'Perlu diverifikasi', 'value' => $stats['pending_locations_count'], 'caption' => 'Tempat belajar menunggu', 'target' => 'tempat-belajar', 'icon' => 'verifikasi'],
                                ] as $stat)
                                    <a
                                        href="#{{ $stat['target'] }}"
                                        class="group rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-[#99D5CF] hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                                    >
                                        <div class="flex items-center justify-between gap-3">
                                            <p class="text-sm font-medium text-[#475569]">{{ $stat['label'] }}</p>
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EAF6F4] text-[#0F766E] transition group-hover:bg-[#0F766E] group-hover:text-white" aria-hidden="true">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                    @switch($stat['icon'])
                                                        @case('tempat-belajar')
                                                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                                                            <circle cx="12" cy="10" r="2.5" />
                                                            @break
                                                        @case('akun')
                                                            <circle cx="9" cy="8" r="4" />
                                                            <path d="M3 21a6 6 0 0 1 12 0" />
                                                            <path d="M16 11a4 4 0 0 0 0-7" />
                                                            <path d="M21 21a6 6 0 0 0-4-5.65" />
                                                            @break
                                                        @case('laporan')
                                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                                            <polyline points="14 2 14 8 20 8" />
                                                            <line x1="16" y1="13" x2="8" y2="13" />
                                                            <line x1="16" y1="17" x2="8" y2="17" />
                                                            @break
                                                        @case('bantuan')
                                                            <path d="m8 12 3 3 5-6" />
                                                            <path d="M20 7v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2Z" />
                                                            @break
                                                        @case('verifikasi')
                                                            <path d="M9 12l2 2 4-4" />
                                                            <circle cx="12" cy="12" r="10" />
                                                            @break
                                                    @endswitch
                                                </svg>
                                            </span>
                                        </div>
                                        <p class="mt-4 text-3xl font-extrabold tracking-tight text-[#123B5D]">{{ $stat['value'] }}</p>
                                        <p class="mt-1 text-xs text-[#475569]">{{ $stat['caption'] }}</p>
                                    </a>
                                @endforeach
                            </section>

                            <section aria-label="Analitik dan aktivitas Admin" class="mt-6 space-y-4">
                                <div class="grid items-start gap-4 xl:grid-cols-3">
                                    <article aria-labelledby="admin-activity-chart-heading" class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:p-6 xl:col-span-2">
                                        <div class="flex flex-wrap items-start justify-between gap-3">
                                            <div>
                                                <h2 id="admin-activity-chart-heading" class="text-lg font-extrabold text-[#123B5D]">Aktivitas platform</h2>
                                                <p class="mt-1 text-sm text-[#64748B]">Aktivitas yang tercatat di audit log selama 7 hari terakhir.</p>
                                            </div>
                                            <span class="rounded-full bg-[#EAF6F4] px-3 py-1.5 text-xs font-bold text-[#0F766E]">{{ $activityTotal }} aktivitas</span>
                                        </div>
                                        <div aria-hidden="true" class="mt-6 grid grid-cols-7 gap-2 sm:gap-4">
                                            @foreach ($activityChart as $day)
                                                <div class="flex min-w-0 flex-col items-center gap-2">
                                                    <span class="text-xs font-bold text-[#123B5D]">{{ $day['total'] }}</span>
                                                    <div class="flex h-32 w-full items-end rounded-lg bg-[#F1F5F9] p-1">
                                                        <div class="w-full rounded-md bg-[#14B8A6] transition-all duration-300" style="height: {{ $day['height'] }}%"></div>
                                                    </div>
                                                    <span class="text-[10px] font-medium text-[#64748B] sm:text-xs">{{ $day['label'] }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                        <ul class="sr-only" aria-label="Rincian aktivitas per hari">
                                            @foreach ($activityChart as $day)
                                                <li>{{ $day['date'] }}: {{ $day['total'] }} aktivitas</li>
                                            @endforeach
                                        </ul>
                                        @if ($activityTotal === 0)
                                            <p class="mt-3 text-xs text-[#64748B]">Belum ada aktivitas yang tercatat pada rentang waktu ini.</p>
                                        @endif
                                    </article>

                                    <article aria-labelledby="admin-notifications-heading" class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:p-6">
                                        <div class="flex items-center justify-between gap-3">
                                            <div>
                                                <h2 id="admin-notifications-heading" class="text-lg font-extrabold text-[#123B5D]">Perlu perhatian</h2>
                                                <p class="mt-1 text-sm text-[#64748B]">Tindak lanjut dari status terbaru.</p>
                                            </div>
                                            @if ($importantNotifications->isNotEmpty())
                                                <span class="flex h-8 min-w-8 items-center justify-center rounded-full bg-amber-100 px-2 text-xs font-extrabold text-amber-800">{{ $importantNotifications->count() }}</span>
                                            @endif
                                        </div>
                                        <ul class="mt-4 divide-y divide-slate-100">
                                            @forelse ($importantNotifications as $notification)
                                                <li>
                                                    <a href="{{ $notification['url'] }}" class="flex min-h-[58px] items-center justify-between gap-3 py-3 transition hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6]">
                                                        <span class="text-sm font-semibold text-[#334155]">{{ $notification['title'] }}</span>
                                                        <span class="flex shrink-0 items-center gap-2">
                                                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-800">{{ $notification['count'] }}</span>
                                                            <span class="sr-only">{{ $notification['action'] }}</span>
                                                        </span>
                                                    </a>
                                                </li>
                                            @empty
                                                <li class="py-5 text-sm text-[#64748B]">Tidak ada aktivitas penting yang memerlukan tindak lanjut.</li>
                                            @endforelse
                                        </ul>
                                    </article>
                                </div>

                                <div class="grid items-start gap-4 lg:grid-cols-2">
                                    <article aria-labelledby="admin-role-counts-heading" class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:p-6">
                                        <div class="mb-4 flex items-start justify-between gap-3">
                                            <div>
                                                <h2 id="admin-role-counts-heading" class="text-lg font-extrabold text-[#123B5D]">Pengguna berdasarkan role</h2>
                                                <p class="mt-1 text-sm text-[#64748B]">Jumlah akun pada setiap peran.</p>
                                            </div>
                                            <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-[#475569]">{{ $stats['users_count'] }} akun</span>
                                        </div>
                                        <ul class="space-y-2">
                                            @foreach ($roles as $role)
                                                <li>
                                                    <a href="{{ route('dashboard.admin', ['role' => $role->value]) }}#akun" class="flex min-h-[48px] items-center justify-between gap-3 rounded-xl px-3 py-2 transition hover:bg-[#F8FAFC] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6]">
                                                        <span class="text-sm font-semibold text-[#475569]">{{ $role->label() }}</span>
                                                        <span class="text-lg font-extrabold text-[#123B5D]">{{ $userRoleCounts[$role->value] }}</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </article>

                                    <article aria-labelledby="admin-report-status-heading" class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:p-6">
                                        <div class="mb-4 flex items-start justify-between gap-3">
                                            <div>
                                                <h2 id="admin-report-status-heading" class="text-lg font-extrabold text-[#123B5D]">Laporan berdasarkan status</h2>
                                                <p class="mt-1 text-sm text-[#64748B]">Rekap dari laporan pendidikan yang tersimpan.</p>
                                            </div>
                                            <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-[#475569]">{{ $stats['reports_count'] }} laporan</span>
                                        </div>
                                        <ul class="grid grid-cols-2 gap-2">
                                            @foreach ($reportStatusLabels as $statusValue => $statusLabel)
                                                <li>
                                                    <a href="{{ route('reports.index', ['status' => $statusValue]) }}" class="flex min-h-[76px] flex-col justify-between rounded-xl border border-slate-100 bg-[#F8FAFC] p-3 transition hover:border-[#99D5CF] hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6]">
                                                        <span class="text-xs font-semibold text-[#64748B]">{{ $statusLabel }}</span>
                                                        <span class="text-xl font-extrabold text-[#123B5D]">{{ $reportStatusCounts[$statusValue] }}</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </article>
                                </div>

                                <div class="grid items-start gap-4 lg:grid-cols-2">
                                    <article aria-labelledby="pending-manager-accounts-heading" class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:p-6">
                                        <div class="flex flex-wrap items-start justify-between gap-3">
                                            <div>
                                                <h2 id="pending-manager-accounts-heading" class="text-lg font-extrabold text-[#123B5D]">Akun Pengelola menunggu verifikasi</h2>
                                                <p class="mt-1 text-sm text-[#64748B]">Akun berstatus pending_verification.</p>
                                            </div>
                                            <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-800">{{ $stats['pending_managers_count'] }} menunggu</span>
                                        </div>
                                        <ul class="mt-4 divide-y divide-slate-100">
                                            @forelse ($managerPendingAccounts as $managerAccount)
                                                <li class="flex items-start justify-between gap-3 py-3">
                                                    <div class="min-w-0">
                                                        <p class="truncate text-sm font-bold text-[#123B5D]">{{ $managerAccount->display_name }}</p>
                                                        <p class="mt-0.5 truncate text-xs text-[#64748B]">{{ $managerAccount->email }}</p>
                                                        <p class="mt-1 truncate text-xs text-[#64748B]">{{ $managerAccount->institution ?: 'Institusi belum dicantumkan' }}</p>
                                                    </div>
                                                    <time datetime="{{ $managerAccount->created_at->toAtomString() }}" class="shrink-0 text-xs text-[#64748B]">{{ $managerAccount->created_at->format('d/m/Y') }}</time>
                                                </li>
                                            @empty
                                                <li class="py-5 text-sm text-[#64748B]">Tidak ada akun Pengelola yang menunggu verifikasi.</li>
                                            @endforelse
                                        </ul>
                                        @if ($stats['pending_managers_count'] > 0)
                                            <a href="{{ $pendingManagerAccountsUrl }}" class="mt-3 inline-flex min-h-[40px] items-center rounded-lg px-2 text-sm font-bold text-[#0F766E] transition hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6]">Buka daftar akun</a>
                                        @endif
                                    </article>

                                    <article aria-labelledby="admin-history-heading" class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:p-6">
                                        <div>
                                            <h2 id="admin-history-heading" class="text-lg font-extrabold text-[#123B5D]">Riwayat aktivitas Admin</h2>
                                            <p class="mt-1 text-sm text-[#64748B]">Aktivitas terbaru yang tercatat di audit log.</p>
                                        </div>
                                        <ol class="mt-4 divide-y divide-slate-100">
                                            @forelse ($adminActivities as $activity)
                                                <li class="flex items-start justify-between gap-3 py-3">
                                                    <div class="min-w-0">
                                                        <p class="text-sm font-semibold text-[#334155]">{{ $activity['action'] }}</p>
                                                        <p class="mt-0.5 text-xs text-[#64748B]">oleh {{ $activity['actor'] }}</p>
                                                    </div>
                                                    <time datetime="{{ $activity['created_at']->toAtomString() }}" class="shrink-0 text-right text-xs text-[#64748B]">{{ $activity['created_at']->format('d/m/Y H:i') }}</time>
                                                </li>
                                            @empty
                                                <li class="py-5 text-sm text-[#64748B]">Belum ada aktivitas Admin yang tercatat.</li>
                                            @endforelse
                                        </ol>
                                    </article>
                                </div>
                            </section>
                        </section>

                        @if (session('status'))
                            <div role="status" aria-live="polite" class="my-6 rounded-2xl border border-[#14B8A6]/40 bg-[#EAF6F4] px-5 py-4 text-sm font-medium text-[#123B5D]">
                                {{ session('status') }}
                            </div>
                        @endif
                        @if ($errors->any())
                            <div role="alert" class="my-6 rounded-2xl border border-red-300 bg-red-50 px-5 py-4 text-sm text-red-900">
                                <p class="font-bold">Periksa kembali data yang dimasukkan.</p>
                                <ul class="mt-1 list-inside list-disc">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

            <section id="tempat-belajar" class="scroll-mt-36 pt-10">
                <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-extrabold text-[#123B5D]">Verifikasi tempat belajar</h2>
                        <p class="mt-1 text-sm text-slate-600">Tinjau pengajuan tempat belajar dan simpan keputusan verifikasi.</p>
                    </div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-800 ring-1 ring-amber-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500" aria-hidden="true"></span>
                        {{ $stats['pending_locations_count'] }} menunggu verifikasi
                    </span>
                </div>

                <form method="GET" action="{{ route('dashboard.admin') }}" aria-label="Cari dan filter pengajuan tempat belajar" class="mb-4 grid gap-3 rounded-2xl border border-[#E2E8F0] bg-white p-4 shadow-sm sm:grid-cols-[minmax(0,1fr)_220px_auto]">
                    <label class="sr-only" for="location-search">Cari nama tempat, kategori, wilayah, atau pengelola</label>
                    <input
                        id="location-search"
                        name="location_search"
                        type="search"
                        value="{{ $locationFilters['search'] }}"
                        placeholder="Cari tempat atau pengelola"
                        class="min-h-[44px] rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm focus:border-[#14B8A6] focus:outline-none focus:ring-2 focus:ring-[#14B8A6]/20"
                    >
                    <label class="sr-only" for="location-status-filter">Filter status pengajuan tempat belajar</label>
                    <select id="location-status-filter" name="location_status" class="min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3 text-sm focus:border-[#14B8A6] focus:outline-none focus:ring-2 focus:ring-[#14B8A6]/20">
                        <option value="Menunggu" @selected($locationFilters['status'] === 'Menunggu')>Menunggu Verifikasi</option>
                        <option value="Terverifikasi" @selected($locationFilters['status'] === 'Terverifikasi')>Terverifikasi</option>
                        <option value="Ditolak" @selected($locationFilters['status'] === 'Ditolak')>Ditolak</option>
                        <option value="Semua" @selected($locationFilters['status'] === 'Semua')>Semua status</option>
                    </select>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="min-h-[44px] rounded-xl bg-[#123B5D] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#0D2B45] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6] focus-visible:ring-offset-2">Cari pengajuan</button>
                        @if ($locationFilters['search'] !== '' || $locationFilters['status'] !== 'Menunggu')
                            <a href="{{ route('dashboard.admin') }}#tempat-belajar" class="inline-flex min-h-[44px] items-center rounded-xl px-3 text-sm font-semibold text-[#0F766E] transition hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6]">Reset</a>
                        @endif
                    </div>
                </form>

                <p aria-live="polite" class="mb-4 text-sm text-[#475569]"><span class="font-bold text-[#123B5D]">{{ $locations->total() }}</span> pengajuan ditemukan</p>

                <div class="space-y-4">
                    @forelse ($locations as $location)
                        @php
                            $locationImage = $location->image;
                            if ($locationImage && ! \Illuminate\Support\Str::startsWith($locationImage, ['http://', 'https://', '/'])) {
                                $locationImage = asset('storage/'.$locationImage);
                            }

                            $locationMapUrl = null;
                            if ($location->latitude !== null && $location->longitude !== null) {
                                $latitude = (float) $location->latitude;
                                $longitude = (float) $location->longitude;
                                $bounds = sprintf(
                                    '%f,%f,%f,%f',
                                    $longitude - 0.012,
                                    $latitude - 0.008,
                                    $longitude + 0.012,
                                    $latitude + 0.008
                                );
                                $locationMapUrl = 'https://www.openstreetmap.org/export/embed.html?bbox='
                                    .urlencode($bounds).'&layer=mapnik&marker='.$latitude.','.$longitude;
                            }
                        @endphp
                        <article id="location-{{ $location->id }}" class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm transition hover:border-[#CBD5E1] hover:shadow-md sm:p-6">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-bold text-[#123B5D]">{{ $location->name }}</h3>
                                    <p class="mt-1 text-sm text-slate-600">{{ $location->category }} · {{ $location->city ?? $location->location }}</p>
                                    <p class="mt-2 text-sm text-slate-700">{{ $location->public_address }}</p>
                                    <p class="mt-2 text-xs text-slate-500">Pengelola: {{ $location->owner?->display_name ?? 'Tidak diketahui' }}</p>
                                    <p class="mt-2 text-xs text-slate-500">Diajukan:
                                        <time datetime="{{ $location->created_at->toAtomString() }}">{{ $location->created_at->format('d/m/Y H:i') }}</time>
                                    </p>
                                </div>
                                <span @class([
                                    'rounded-full px-3 py-1 text-xs font-bold',
                                    'bg-amber-100 text-amber-800' => $location->publication_status === 'Menunggu',
                                    'bg-teal-100 text-teal-800' => $location->publication_status === 'Terverifikasi',
                                    'bg-red-100 text-red-800' => $location->publication_status === 'Ditolak',
                                    'bg-slate-100 text-slate-700' => ! in_array($location->publication_status, ['Menunggu', 'Terverifikasi', 'Ditolak'], true),
                                ])>{{ $location->publication_status === 'Menunggu' ? 'Menunggu Verifikasi' : $location->publication_status }}</span>
                            </div>
                            <p class="mt-3 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($location->description, 220) }}</p>

                            <div class="mt-4 grid gap-4 border-t border-slate-100 pt-4 md:grid-cols-2">
                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-wide text-slate-500">Foto tempat belajar</h4>
                                    @if ($locationImage)
                                        <a
                                            href="{{ $locationImage }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="Buka foto {{ $location->name }} dalam ukuran penuh"
                                            class="group mt-2 block rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6] focus-visible:ring-offset-2"
                                        >
                                            <img
                                                src="{{ $locationImage }}"
                                                alt="Foto {{ $location->name }}"
                                                loading="lazy"
                                                class="h-52 w-full rounded-xl border border-slate-100 bg-slate-50 object-cover transition group-hover:brightness-95"
                                            >
                                            <span class="mt-1 block text-xs font-semibold text-[#0F766E]">Klik foto untuk melihat ukuran penuh</span>
                                        </a>
                                    @else
                                        <div class="mt-2 flex h-52 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-sm text-slate-500">
                                            Belum ada foto
                                        </div>
                                    @endif
                                </div>

                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-wide text-slate-500">Peta lokasi</h4>
                                    @if ($locationMapUrl)
                                        <iframe
                                            src="{{ $locationMapUrl }}"
                                            title="Peta lokasi {{ $location->name }}"
                                            loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade"
                                            class="mt-2 h-52 w-full rounded-xl border border-slate-100"
                                        ></iframe>
                                    @else
                                        <div class="mt-2 flex h-52 items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 px-5 text-center text-sm text-slate-500">
                                            Koordinat lokasi belum tersedia
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @if ($location->publication_status === 'Menunggu')
                                <form
                                    id="location-verification-form-{{ $location->id }}"
                                    method="POST"
                                    action="{{ route('admin.locations.verify', $location) }}"
                                    data-location-verification
                                    class="mt-4 border-t border-slate-100 pt-4"
                                >
                                    @csrf
                                    <label for="reason-{{ $location->id }}" class="text-xs font-semibold text-[#475569]">Alasan penolakan <span class="font-normal text-slate-500">(wajib jika ditolak, opsional jika disetujui)</span></label>
                                    <textarea
                                        id="reason-{{ $location->id }}"
                                        name="reason"
                                        rows="2"
                                        maxlength="1000"
                                        placeholder="Masukkan alasan jika pengajuan ditolak"
                                        class="mt-1 min-h-[76px] w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm focus:border-[#14B8A6] focus:outline-none focus:ring-2 focus:ring-[#14B8A6]/20"
                                    >{{ old('reason') }}</textarea>
                                    <div class="mt-3 flex flex-wrap gap-2">
                                        <button
                                            type="submit"
                                            name="decision"
                                            value="Terverifikasi"
                                            data-verification-decision
                                            class="min-h-[44px] rounded-xl bg-[#0F766E] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#0D9488] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6] focus-visible:ring-offset-2"
                                        >Setujui</button>
                                        <button
                                            type="submit"
                                            name="decision"
                                            value="Ditolak"
                                            data-verification-decision
                                            class="min-h-[44px] rounded-xl bg-red-700 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-red-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2"
                                        >Tolak</button>
                                    </div>
                                </form>
                            @endif
                        </article>
                    @empty
                        <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Tidak ada pengajuan tempat belajar yang sesuai dengan pencarian dan status ini.</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $locations->links() }}</div>
            </section>

            <section id="akun" class="scroll-mt-36 pt-10">
                <div class="mb-5">
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Manajemen akun</h2>
                    <p class="mt-1 text-sm text-slate-600">Buat, ubah peran/status, atau hapus akun pengguna.</p>
                </div>

                <form method="GET" action="{{ route('dashboard.admin') }}" aria-label="Cari dan filter akun" class="mb-4 grid gap-3 rounded-2xl border border-[#E2E8F0] bg-white p-4 shadow-sm sm:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_220px_200px_auto]">
                    <div class="relative">
                        <label class="sr-only" for="account-search">Cari nama atau email</label>
                        <svg xmlns="http://www.w3.org/2000/svg" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#64748B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.35-4.35" />
                        </svg>
                        <input
                            id="account-search"
                            name="search"
                            type="search"
                            value="{{ $accountFilters['search'] }}"
                            placeholder="Cari nama atau email"
                            class="min-h-[44px] w-full rounded-xl border border-[#CBD5E1] bg-white pl-10 pr-3 text-sm focus:border-[#14B8A6] focus:outline-none focus:ring-2 focus:ring-[#14B8A6]/20"
                        >
                    </div>
                    <label class="sr-only" for="account-role-filter">Filter peran</label>
                    <select id="account-role-filter" name="role" class="min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3 text-sm focus:border-[#14B8A6] focus:outline-none focus:ring-2 focus:ring-[#14B8A6]/20">
                        <option value="">Semua peran</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->value }}" @selected($accountFilters['role'] === $role->value)>{{ $role->label() }}</option>
                        @endforeach
                    </select>
                    <label class="sr-only" for="account-status-filter">Filter status akun</label>
                    <select id="account-status-filter" name="account_status" class="min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3 text-sm focus:border-[#14B8A6] focus:outline-none focus:ring-2 focus:ring-[#14B8A6]/20">
                        <option value="">Semua status</option>
                        <option value="active" @selected($accountFilters['account_status'] === 'active')>Aktif</option>
                        <option value="pending_verification" @selected($accountFilters['account_status'] === 'pending_verification')>Menunggu verifikasi</option>
                        <option value="suspended" @selected($accountFilters['account_status'] === 'suspended')>Nonaktif</option>
                    </select>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="min-h-[44px] rounded-xl bg-[#123B5D] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#0D2B45] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6] focus-visible:ring-offset-2">
                            Terapkan
                        </button>
                        @if ($accountFilters['search'] !== '' || $accountFilters['role'] !== '' || $accountFilters['account_status'] !== '')
                            <a href="{{ route('dashboard.admin') }}#akun" class="inline-flex min-h-[44px] items-center rounded-xl px-3 text-sm font-semibold text-[#0F766E] transition hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6]">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <p aria-live="polite" class="text-sm text-[#475569]"><span class="font-bold text-[#123B5D]">{{ $accounts->total() }}</span> akun ditemukan</p>
                    <p class="text-xs text-[#64748B]">Kelola akun dengan aman; akun Anda tidak dapat dihapus.</p>
                </div>

                <form method="POST" action="{{ route('admin.accounts.store') }}" class="mb-5 grid gap-3 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:grid-cols-2 xl:grid-cols-6">
                    @csrf
                    <label class="text-xs font-semibold text-[#475569]">Nama
                        <input name="display_name" value="{{ old('display_name') }}" required maxlength="255" class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm focus:border-[#14B8A6] focus:outline-none focus:ring-2 focus:ring-[#14B8A6]/20" autocomplete="name">
                    </label>
                    <label class="text-xs font-semibold text-[#475569]">Email
                        <input name="email" type="email" value="{{ old('email') }}" required maxlength="255" class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm focus:border-[#14B8A6] focus:outline-none focus:ring-2 focus:ring-[#14B8A6]/20" autocomplete="email">
                    </label>
                    <label class="text-xs font-semibold text-[#475569]">Peran
                        <select name="role" required class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] bg-white px-3 py-2.5 text-sm focus:border-[#14B8A6] focus:outline-none focus:ring-2 focus:ring-[#14B8A6]/20">
                            @foreach ($roles as $role)
                                <option value="{{ $role->value }}" @selected(old('role', 'pelajar') === $role->value)>{{ $role->label() }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-xs font-semibold text-[#475569]">Status
                        <select name="account_status" required class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] bg-white px-3 py-2.5 text-sm focus:border-[#14B8A6] focus:outline-none focus:ring-2 focus:ring-[#14B8A6]/20">
                            <option value="active">Aktif</option>
                            <option value="suspended">Nonaktif</option>
                        </select>
                    </label>
                    <label class="text-xs font-semibold text-[#475569]">Kata sandi
                        <input name="password" type="password" required minlength="8" class="mt-1 min-h-[44px] w-full rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm focus:border-[#14B8A6] focus:outline-none focus:ring-2 focus:ring-[#14B8A6]/20" autocomplete="new-password">
                    </label>
                    <div class="flex flex-col justify-end gap-2">
                        <label class="sr-only" for="password-confirmation">Konfirmasi kata sandi</label>
                        <input id="password-confirmation" name="password_confirmation" type="password" required minlength="8" placeholder="Konfirmasi kata sandi" class="min-h-[44px] rounded-xl border border-[#CBD5E1] px-3 py-2.5 text-sm focus:border-[#14B8A6] focus:outline-none focus:ring-2 focus:ring-[#14B8A6]/20" autocomplete="new-password">
                        <button type="submit" class="min-h-[44px] rounded-xl bg-[#14B8A6] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#0D9488] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6] focus-visible:ring-offset-2">Buat akun</button>
                    </div>
                </form>

                <div class="overflow-x-auto rounded-2xl border border-[#E2E8F0] bg-white shadow-sm">
                    <table class="w-full min-w-[720px] text-left text-sm">
                        <thead class="bg-[#F1F5F9] text-xs uppercase tracking-wide text-[#475569]">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">Nama / Email</th>
                                <th scope="col" class="px-5 py-3.5">Peran</th>
                                <th scope="col" class="px-5 py-3.5">Status</th>
                                <th scope="col" class="px-5 py-3.5">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($accounts as $account)
                                <tr class="transition hover:bg-[#F8FAFC]">
                                    <td class="px-5 py-4"><p class="font-bold text-[#123B5D]">{{ $account->display_name }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $account->email }}</p></td>
                                    <td class="px-5 py-4">{{ $account->role->label() }}</td>
                                    <td class="px-5 py-4">
                                        <span @class([
                                            'inline-flex rounded-full px-2.5 py-1 text-xs font-bold',
                                            'bg-[#EAF6F4] text-[#0F766E]' => $account->account_status === 'active',
                                            'bg-amber-50 text-amber-800' => $account->account_status === 'pending_verification',
                                            'bg-slate-100 text-slate-700' => ! in_array($account->account_status, ['active', 'pending_verification'], true),
                                        ])>
                                            {{ $account->account_status === 'active' ? 'Aktif' : ($account->account_status === 'pending_verification' ? 'Menunggu verifikasi' : 'Nonaktif') }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('admin.accounts.edit', $account) }}" class="inline-flex min-h-[40px] items-center rounded-lg px-2 font-semibold text-[#0F766E] transition hover:bg-[#EAF6F4] hover:text-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6]">Ubah</a>
                                            @if (! auth()->user()->is($account))
                                                <form method="POST" action="{{ route('admin.accounts.destroy', $account) }}" onsubmit="return confirm('Hapus akun {{ $account->display_name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex min-h-[40px] items-center rounded-lg px-2 font-semibold text-red-600 transition hover:bg-red-50 hover:text-red-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600">Hapus</button>
                                                </form>
                                            @else
                                                <span class="text-xs text-slate-400">Akun Anda</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-slate-500">
                                        @if ($accountFilters['search'] !== '' || $accountFilters['role'] !== '' || $accountFilters['account_status'] !== '')
                                            Tidak ada akun yang sesuai dengan pencarian dan filter.
                                        @else
                                            Belum ada akun.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $accounts->links() }}</div>
            </section>

            <section id="laporan" class="scroll-mt-36 pt-10">
                <div class="mb-4">
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Laporan kebutuhan belajar</h2>
                    <p class="mt-1 text-sm text-slate-600">Lihat laporan pengguna dan ubah status tindak lanjut.</p>
                </div>
                <div class="space-y-4">
                    @forelse ($needs as $need)
                        <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm transition hover:border-[#CBD5E1] hover:shadow-md sm:p-6">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-bold text-[#123B5D]">{{ $need->title ?: $need->category }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ $need->category }} · {{ $need->area_label }} · Pelapor: {{ $need->reporter?->display_name ?? 'Akun dihapus' }}</p>
                                </div>
                                <form method="POST" action="{{ route('admin.needs.status', $need) }}" class="flex flex-wrap gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label class="sr-only" for="need-status-{{ $need->id }}">Status laporan</label>
                                    <select id="need-status-{{ $need->id }}" name="need_status" class="min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3 py-2 text-xs focus:border-[#14B8A6] focus:outline-none focus:ring-2 focus:ring-[#14B8A6]/20">
                                        @foreach (['Diajukan', 'Dipublikasikan', 'Dalam proses', 'Selesai', 'Ditutup'] as $status)
                                            <option value="{{ $status }}" @selected($need->need_status === $status)>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="min-h-[44px] rounded-xl bg-[#123B5D] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#0D2B45] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6] focus-visible:ring-offset-2">Perbarui</button>
                                </form>
                            </div>
                            <p class="mt-3 text-sm leading-6 text-slate-600">{{ $need->description }}</p>
                            <p class="mt-3 text-xs font-semibold text-slate-500">{{ $need->assistanceOffers->count() }} tawaran bantuan terkait</p>
                        </article>
                    @empty
                        <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Belum ada laporan kebutuhan belajar.</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $needs->links() }}</div>
            </section>

            <section id="bantuan" class="scroll-mt-36 pt-10">
                <div class="mb-4">
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Tawaran bantuan dan status</h2>
                    <p class="mt-1 text-sm text-slate-600">Pantau kontribusi relawan pada setiap kebutuhan belajar.</p>
                </div>
                <div class="space-y-4">
                    @forelse ($offers as $offer)
                        <article class="flex flex-wrap items-start justify-between gap-4 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm transition hover:border-[#CBD5E1] hover:shadow-md sm:p-6">
                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold text-[#123B5D]">{{ $offer->need?->title ?: $offer->need?->category ?: 'Laporan kebutuhan dihapus' }}</h3>
                                <p class="mt-1 text-xs text-slate-500">Relawan: {{ $offer->volunteer?->display_name ?? 'Akun dihapus' }} · Area: {{ $offer->need?->area_label ?? '—' }}</p>
                                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $offer->offer_description }}</p>
                            </div>
                            <form method="POST" action="{{ route('admin.offers.status', $offer) }}" class="flex shrink-0 flex-wrap gap-2">
                                @csrf
                                @method('PATCH')
                                <label class="sr-only" for="offer-status-{{ $offer->id }}">Status tawaran bantuan</label>
                                <select id="offer-status-{{ $offer->id }}" name="offer_status" class="min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3 py-2 text-xs focus:border-[#14B8A6] focus:outline-none focus:ring-2 focus:ring-[#14B8A6]/20">
                                    @foreach (['Diajukan', 'Dalam proses', 'Diterima', 'Ditolak', 'Selesai'] as $status)
                                        <option value="{{ $status }}" @selected($offer->offer_status === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="min-h-[44px] rounded-xl bg-[#123B5D] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#0D2B45] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6] focus-visible:ring-offset-2">Perbarui</button>
                            </form>
                        </article>
                    @empty
                        <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Belum ada tawaran bantuan.</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $offers->links() }}</div>
            </section>
        </main>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('[data-location-verification]').forEach(function (form) {
                    const reasonField = form.querySelector('[name="reason"]');
                    const decisionButtons = form.querySelectorAll('[data-verification-decision]');

                    if (reasonField) {
                        decisionButtons.forEach(function (button) {
                            button.addEventListener('click', function () {
                                reasonField.required = button.value === 'Ditolak';
                                reasonField.setAttribute('aria-required', String(reasonField.required));
                            });
                        });
                    }
                });

                const profileContainer = document.getElementById('admin-profile-dropdown');
                const profileTrigger = document.getElementById('admin-profile-trigger');
                const profileMenu = document.getElementById('admin-profile-menu');
                const profileChevron = document.getElementById('admin-profile-chevron');

                if (profileContainer && profileTrigger && profileMenu) {
                    function setProfileMenuOpen(isOpen) {
                        profileMenu.dataset.open = String(isOpen);
                        profileMenu.setAttribute('aria-hidden', String(!isOpen));
                        profileMenu.toggleAttribute('inert', !isOpen);
                        profileTrigger.setAttribute('aria-expanded', String(isOpen));
                        if (profileChevron) {
                            profileChevron.classList.toggle('rotate-180', isOpen);
                        }
                    }

                    profileTrigger.addEventListener('click', function () {
                        const isExpanded = profileTrigger.getAttribute('aria-expanded') === 'true';
                        setProfileMenuOpen(!isExpanded);
                    });

                    document.addEventListener('click', function (event) {
                        if (!profileContainer.contains(event.target)) {
                            setProfileMenuOpen(false);
                        }
                    });

                    document.addEventListener('keydown', function (event) {
                        if (event.key === 'Escape' && profileTrigger.getAttribute('aria-expanded') === 'true') {
                            setProfileMenuOpen(false);
                            profileTrigger.focus();
                        }
                    });
                }

                const adminNavigationLinks = document.querySelectorAll('[data-admin-nav]');
                const adminSections = [...new Set(
                    Array.from(adminNavigationLinks, (link) => document.getElementById(link.dataset.adminNav))
                )].filter(Boolean);

                function setActiveAdminSection(sectionId) {
                    adminNavigationLinks.forEach(function (link) {
                        const isActive = link.dataset.adminNav === sectionId;
                        link.dataset.active = String(isActive);
                        if (isActive) {
                            link.setAttribute('aria-current', 'location');
                        } else {
                            link.removeAttribute('aria-current');
                        }
                    });
                }

                adminNavigationLinks.forEach(function (link) {
                    link.addEventListener('click', function () {
                        setActiveAdminSection(link.dataset.adminNav);
                    });
                });

                const stickyHeader = document.querySelector('header');
                let activeSectionUpdateScheduled = false;

                function updateActiveAdminSection() {
                    const activationLine = (stickyHeader?.getBoundingClientRect().bottom ?? 0) + 100;
                    const activeSection = adminSections
                        .filter((section) => section.getBoundingClientRect().top <= activationLine)
                        .sort((first, second) => second.getBoundingClientRect().top - first.getBoundingClientRect().top)[0];

                    if (activeSection) {
                        setActiveAdminSection(activeSection.id);
                    }
                }

                function scheduleActiveSectionUpdate() {
                    if (activeSectionUpdateScheduled) {
                        return;
                    }

                    activeSectionUpdateScheduled = true;
                    window.requestAnimationFrame(function () {
                        updateActiveAdminSection();
                        activeSectionUpdateScheduled = false;
                    });
                }

                window.addEventListener('scroll', scheduleActiveSectionUpdate, { passive: true });
                window.addEventListener('resize', scheduleActiveSectionUpdate);
                updateActiveAdminSection();
            });
        </script>
    </body>
</html>
