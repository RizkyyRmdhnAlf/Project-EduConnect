@props(['title' => 'Ringkasan'])

@php
    $admin = auth()->user();
    $adminInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($admin->display_name, 0, 1));
    $isProfileActive = request()->routeIs('profile.show');
    $adminMenuItems = [
        ['key' => 'ringkasan', 'label' => 'Ringkasan', 'route' => 'dashboard.admin'],
        ['key' => 'tempat-belajar', 'label' => 'Verifikasi tempat', 'route' => 'admin.locations.index'],
        ['key' => 'akun', 'label' => 'Manajemen akun', 'route' => 'admin.accounts.index'],
        ['key' => 'laporan', 'label' => 'Laporan kebutuhan', 'route' => 'admin.needs.index'],
        ['key' => 'bantuan', 'label' => 'Tawaran bantuan', 'route' => 'admin.offers.index'],
    ];
@endphp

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
                    class="inline-flex min-h-[44px] items-center gap-2.5 rounded-xl px-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                >
                    <img src="{{ asset('favicon.svg') }}" alt="" width="36" height="36" class="h-9 w-9 shrink-0">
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
                        @php
                            $isItemActive = request()->routeIs($item['route']);
                        @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            data-active="{{ $isItemActive ? 'true' : 'false' }}"
                            @class([
                                'admin-nav-link group flex min-h-[44px] items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2',
                                'bg-[#123B5D] text-white shadow-sm' => $isItemActive,
                                'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#123B5D]' => ! $isItemActive,
                            ])
                            @if ($isItemActive) aria-current="page" @endif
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
                        @class([
                            'group flex min-h-[44px] items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2',
                            'bg-[#123B5D] text-white shadow-sm' => $isProfileActive,
                            'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#123B5D]' => ! $isProfileActive,
                        ])
                        @if ($isProfileActive) aria-current="page" @endif
                    >
                        <span @class([
                            'flex h-9 w-9 shrink-0 items-center justify-center rounded-lg transition-colors duration-150',
                            'bg-white/15 text-[#5EEAD4]' => $isProfileActive,
                            'bg-[#F1F5F9] text-[#475569] group-hover:bg-[#EAF6F4] group-hover:text-[#0F766E]' => ! $isProfileActive,
                        ])>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M5 21a7 7 0 0 1 14 0" />
                            </svg>
                        </span>
                        <span class="min-w-0 flex-1">Profil</span>
                    </a>
                </nav>
            </div>

            <div class="mt-6 border-t border-[#E2E8F0] pt-4">
                <a
                    href="{{ route('profile.show') }}"
                    class="flex min-h-[44px] min-w-0 items-center gap-3 rounded-xl px-2 py-1.5 transition-colors hover:bg-[#F8FAFC] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                >
                    @if ($admin->profile_photo_path)
                        <img src="{{ asset('storage/'.$admin->profile_photo_path) }}" alt="" width="36" height="36" class="h-9 w-9 shrink-0 rounded-full border border-[#E2E8F0] object-cover">
                    @else
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#EAF6F4] text-sm font-bold text-[#0F766E]" aria-hidden="true">
                            {{ $adminInitial }}
                        </span>
                    @endif
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold text-[#123B5D]">{{ $admin->display_name }}</span>
                        <span class="block truncate text-xs text-[#475569]">{{ $admin->email }}</span>
                    </span>
                </a>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="sticky top-0 z-40 border-b border-[#E2E8F0] bg-white/95 backdrop-blur">
                <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-7 lg:px-9">
                    <a href="{{ route('dashboard.admin') }}" class="inline-flex min-h-[44px] items-center gap-2.5 lg:hidden">
                        <img src="{{ asset('favicon.svg') }}" alt="" width="36" height="36" class="h-9 w-9 shrink-0">
                        <span class="text-lg font-extrabold text-[#123B5D]">
                            EduConnect<span class="text-[#0F766E]">.</span>
                        </span>
                    </a>
                    <div class="hidden lg:block">
                        <p class="text-xs font-medium text-[#475569]">Dashboard Admin</p>
                        <p class="mt-0.5 text-xl font-bold text-[#123B5D]">{{ $title }}</p>
                    </div>

                    <div class="relative" id="admin-profile-dropdown">
                        <button
                            type="button"
                            id="admin-profile-trigger"
                            aria-expanded="false"
                            aria-haspopup="menu"
                            aria-controls="admin-profile-menu"
                            class="inline-flex min-h-[44px] items-center gap-3 rounded-xl px-2.5 py-1.5 text-left transition-colors hover:bg-[#F8FAFC] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                        >
                            <span class="hidden text-right sm:block">
                                <span class="block text-sm font-bold text-[#123B5D]">{{ $admin->display_name }}</span>
                                <span class="block text-xs text-[#475569]">Administrator EduConnect</span>
                            </span>
                            @if ($admin->profile_photo_path)
                                <img src="{{ asset('storage/'.$admin->profile_photo_path) }}" alt="" width="36" height="36" class="h-9 w-9 rounded-full border border-[#E2E8F0] object-cover">
                            @else
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#EAF6F4] text-sm font-bold text-[#0F766E]" aria-hidden="true">
                                    {{ $adminInitial }}
                                </span>
                            @endif
                            <svg
                                id="admin-profile-chevron"
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 text-[#475569] transition-transform duration-150"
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
                            class="absolute right-0 z-50 mt-2 hidden w-60 rounded-2xl border border-[#E2E8F0] bg-white p-2 shadow-lg"
                        >
                            <div class="border-b border-[#E2E8F0] px-3 py-2.5">
                                <p class="truncate text-sm font-bold text-[#123B5D]">{{ $admin->display_name }}</p>
                                <p class="truncate text-xs text-[#475569]">{{ $admin->email }}</p>
                            </div>
                            <a
                                href="{{ route('profile.show') }}"
                                role="menuitem"
                                class="flex min-h-[44px] w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold text-[#123B5D] transition-colors hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M5 21a7 7 0 0 1 14 0" />
                                </svg>
                                <span>Profil</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="mt-1.5">
                                @csrf
                                <button
                                    type="submit"
                                    role="menuitem"
                                    class="flex min-h-[44px] w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-sm font-semibold text-red-700 transition-colors hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600"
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
                        @php
                            $isItemActive = request()->routeIs($item['route']);
                        @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            data-active="{{ $isItemActive ? 'true' : 'false' }}"
                            @class([
                                'admin-nav-link inline-flex min-h-[44px] shrink-0 items-center rounded-xl px-3.5 py-2 text-xs font-semibold transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] sm:px-4 sm:text-sm',
                                'bg-[#123B5D] text-white' => $isItemActive,
                                'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#123B5D]' => ! $isItemActive,
                            ])
                            @if ($isItemActive) aria-current="page" @endif
                        >{{ $item['label'] }}</a>
                    @endforeach
                    <a
                        href="{{ route('profile.show') }}"
                        @class([
                            'inline-flex min-h-[44px] shrink-0 items-center rounded-xl px-3.5 py-2 text-xs font-semibold transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] sm:px-4 sm:text-sm',
                            'bg-[#123B5D] text-white' => $isProfileActive,
                            'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#123B5D]' => ! $isProfileActive,
                        ])
                        @if ($isProfileActive) aria-current="page" @endif
                    >Profil</a>
                </nav>
            </header>

            <main id="main-content" class="mx-auto w-full max-w-7xl p-4 sm:p-7 lg:p-9">
                @if ($isProfileActive)
                    @if (session('status') || session('success'))
                        <div role="status" aria-live="polite" class="mb-6 rounded-2xl border border-[#0F766E]/30 bg-[#EAF6F4] px-5 py-4 text-sm font-medium text-[#123B5D]">
                            {{ session('status') ?? session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div role="alert" class="mb-6 rounded-2xl border border-red-300 bg-red-50 px-5 py-4 text-sm font-medium text-red-900">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div role="alert" class="mb-6 rounded-2xl border border-red-300 bg-red-50 px-5 py-4 text-sm text-red-900">
                            <p class="font-bold">Periksa kembali data yang dimasukkan.</p>
                            <ul class="mt-1 list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</div>

<style>
    @keyframes admin-nav-active {
        from {
            opacity: 0.75;
            transform: translateX(-6px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @media (prefers-reduced-motion: no-preference) {
        .admin-nav-link[data-active="true"] {
            animation: admin-nav-active 220ms ease-out;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const profileContainer = document.getElementById('admin-profile-dropdown');
        const profileTrigger = document.getElementById('admin-profile-trigger');
        const profileMenu = document.getElementById('admin-profile-menu');
        const profileChevron = document.getElementById('admin-profile-chevron');

        if (!profileContainer || !profileTrigger || !profileMenu) {
            return;
        }

        function setProfileMenuOpen(isOpen) {
            profileMenu.classList.toggle('hidden', !isOpen);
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
    });
</script>
