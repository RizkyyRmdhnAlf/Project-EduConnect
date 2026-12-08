@props(['active', 'title'])

@php
    $user = auth()->user();
    $menuItems = [
        ['key' => 'dashboard', 'label' => 'Ringkasan', 'route' => 'dashboard.relawan'],
        ['key' => 'needs', 'label' => 'Kebutuhan Tersedia', 'route' => 'relawan.needs.index'],
        ['key' => 'offers', 'label' => 'Penawaran', 'route' => 'assistance-offers.index'],
        ['key' => 'activity', 'label' => 'Aktivitas', 'route' => 'relawan.activity.index'],
        ['key' => 'profile', 'label' => 'Profil', 'route' => 'relawan.profile.show'],
    ];
    $initial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->display_name, 0, 1));
@endphp

<div class="min-h-screen bg-[#F8FAFC] text-[#334155]">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:rounded-xl focus:bg-[#123B5D] focus:px-4 focus:py-3 focus:text-sm focus:font-semibold focus:text-white focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
    >
        Lewati ke konten utama
    </a>

    <div class="flex min-h-screen items-start">
        {{-- Sidebar Desktop Sticky --}}
        <aside class="hidden w-68 shrink-0 flex-col justify-between border-r border-[#E2E8F0] bg-white px-4 py-6 lg:sticky lg:top-0 lg:flex lg:h-screen lg:overflow-y-auto">
            <div>
                <a
                    href="{{ route('dashboard.relawan') }}"
                    class="inline-flex min-h-[44px] items-center gap-2.5 rounded-xl px-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                >
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#123B5D] text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z" />
                            <path d="M22 10v6" />
                            <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5" />
                        </svg>
                    </span>
                    <span class="text-xl font-extrabold tracking-tight text-[#123B5D]">
                        EduConnect<span class="text-[#0F766E]">.</span>
                    </span>
                </a>

                <div class="mt-6 rounded-2xl border border-[#0F766E]/15 bg-[#EAF6F4] p-4">
                    <p class="text-xs font-bold text-[#0F766E]">Ruang Relawan</p>
                    <p class="mt-1 text-xs leading-relaxed text-[#123B5D]">Salurkan kepedulian, tumbuhkan kesempatan belajar.</p>
                </div>

                <p class="mt-6 px-2.5 text-xs font-semibold text-[#475569]">Menu Utama</p>

                <nav aria-label="Navigasi Relawan" class="mt-2 space-y-1">
                    @foreach ($menuItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @class([
                                'group flex min-h-[44px] items-center gap-3 rounded-xl px-3 py-2 text-sm font-semibold transition-colors duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2',
                                'selection-on-dark bg-[#123B5D] text-white' => $active === $item['key'],
                                'text-[#334155] hover:bg-[#F8FAFC] hover:text-[#123B5D]' => $active !== $item['key'],
                            ])
                            @if ($active === $item['key']) aria-current="page" @endif
                        >
                            <span @class([
                                'flex h-8 w-8 shrink-0 items-center justify-center rounded-lg transition-colors duration-150',
                                'bg-white/15 text-[#5EEAD4]' => $active === $item['key'],
                                'bg-[#F1F5F9] text-[#475569] group-hover:bg-[#EAF6F4] group-hover:text-[#0F766E]' => $active !== $item['key'],
                            ])>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    @switch($item['key'])
                                        @case('dashboard')
                                            <rect x="3" y="3" width="8" height="8" rx="1.5" />
                                            <rect x="13" y="3" width="8" height="5" rx="1.5" />
                                            <rect x="13" y="10" width="8" height="11" rx="1.5" />
                                            <rect x="3" y="13" width="8" height="8" rx="1.5" />
                                            @break
                                        @case('needs')
                                            <path d="M12 3v18" />
                                            <path d="M5 8h14" />
                                            <path d="M7 3h10l2 5-7 13L5 8z" />
                                            @break
                                        @case('offers')
                                            <path d="m8 12 3 3 5-6" />
                                            <path d="M20 7v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2Z" />
                                            @break
                                        @case('activity')
                                            <path d="M3 12h4l3-8 4 16 3-8h4" />
                                            @break
                                        @case('profile')
                                            <circle cx="12" cy="8" r="4" />
                                            <path d="M5 21a7 7 0 0 1 14 0" />
                                            @break
                                    @endswitch
                                </svg>
                            </span>
                            <span class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="mt-6 border-t border-[#E2E8F0] pt-4">
                <a href="{{ route('relawan.profile.show') }}" class="flex min-h-[44px] min-w-0 items-center gap-3 rounded-xl px-2 py-1.5 transition-colors hover:bg-[#F8FAFC] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]">
                    @if ($user->profile_photo_path)
                        <img src="{{ asset('storage/'.$user->profile_photo_path) }}" alt="" width="36" height="36" class="h-9 w-9 shrink-0 rounded-full object-cover">
                    @else
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#EAF6F4] text-sm font-bold text-[#0F766E]" aria-hidden="true">{{ $initial }}</span>
                    @endif
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold text-[#123B5D]">{{ $user->display_name }}</span>
                        <span class="block truncate text-xs text-[#475569]">{{ $user->email }}</span>
                    </span>
                </a>
            </div>
        </aside>

        {{-- Area Konten Utama --}}
        <div class="min-w-0 flex-1">
            {{-- Top Navbar Sticky --}}
            <header class="sticky top-0 z-30 border-b border-[#E2E8F0] bg-white/95 backdrop-blur-xs">
                <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-7 lg:px-9">
                    <a href="{{ route('dashboard.relawan') }}" class="inline-flex min-h-[44px] items-center gap-2.5 lg:hidden">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#123B5D] text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z" />
                                <path d="M22 10v6" />
                                <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5" />
                            </svg>
                        </span>
                        <span class="text-lg font-extrabold text-[#123B5D]">EduConnect<span class="text-[#0F766E]">.</span></span>
                    </a>

                    <div class="hidden lg:block">
                        <p class="text-xs font-medium text-[#475569]">Dashboard Relawan</p>
                        <h1 class="text-lg font-bold tracking-tight text-[#123B5D]">{{ $title }}</h1>
                    </div>

                    <div class="relative" id="volunteer-profile-dropdown">
                        <button
                            type="button"
                            id="volunteer-profile-trigger"
                            aria-expanded="false"
                            aria-haspopup="menu"
                            aria-controls="volunteer-profile-menu"
                            class="inline-flex min-h-[44px] items-center gap-3 rounded-xl px-2.5 py-1.5 text-left transition-colors hover:bg-[#F8FAFC] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                        >
                            <span class="hidden text-right sm:block">
                                <span class="block text-sm font-bold text-[#123B5D]">{{ $user->display_name }}</span>
                                <span class="block text-xs text-[#475569]">Relawan EduConnect</span>
                            </span>
                            @if ($user->profile_photo_path)
                                <img src="{{ asset('storage/'.$user->profile_photo_path) }}" alt="" width="36" height="36" class="h-9 w-9 rounded-full border border-[#E2E8F0] object-cover">
                            @else
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#EAF6F4] text-sm font-bold text-[#0F766E]" aria-hidden="true">{{ $initial }}</span>
                            @endif
                            <svg
                                id="volunteer-profile-chevron"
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
                            id="volunteer-profile-menu"
                            role="menu"
                            aria-labelledby="volunteer-profile-trigger"
                            class="absolute right-0 z-50 mt-2 hidden w-60 rounded-2xl border border-[#E2E8F0] bg-white p-2 shadow-lg"
                        >
                            <div class="border-b border-[#E2E8F0] px-3 py-2.5">
                                <p class="truncate text-sm font-bold text-[#123B5D]">{{ $user->display_name }}</p>
                                <p class="truncate text-xs text-[#475569]">{{ $user->email }}</p>
                            </div>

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

                {{-- Navigasi Horizontal Mobile (ikut sticky bersama header) --}}
                <nav aria-label="Navigasi Mobile Relawan" class="flex gap-1.5 overflow-x-auto border-t border-[#E2E8F0] px-3 py-2 lg:hidden">
                    @foreach ($menuItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @class([
                                'inline-flex min-h-[44px] shrink-0 items-center rounded-xl px-3.5 py-2 text-xs font-semibold transition-colors sm:px-4 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]',
                                'selection-on-dark bg-[#123B5D] text-white' => $active === $item['key'],
                                'text-[#334155] hover:bg-[#F1F5F9] hover:text-[#123B5D]' => $active !== $item['key'],
                            ])
                            @if ($active === $item['key']) aria-current="page" @endif
                        >{{ $item['label'] }}</a>
                    @endforeach
                </nav>
            </header>

            <main id="main-content" class="mx-auto w-full max-w-7xl p-4 sm:p-7 lg:p-9">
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
                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('volunteer-profile-dropdown');
            const trigger = document.getElementById('volunteer-profile-trigger');
            const menu = document.getElementById('volunteer-profile-menu');
            const chevron = document.getElementById('volunteer-profile-chevron');

            if (!container || !trigger || !menu) return;

            function setMenuOpen(isOpen) {
                menu.classList.toggle('hidden', !isOpen);
                trigger.setAttribute('aria-expanded', String(isOpen));
                if (chevron) {
                    chevron.classList.toggle('rotate-180', isOpen);
                }
            }

            trigger.addEventListener('click', function () {
                const isExpanded = trigger.getAttribute('aria-expanded') === 'true';
                setMenuOpen(!isExpanded);
            });

            document.addEventListener('click', function (event) {
                if (!container.contains(event.target)) {
                    setMenuOpen(false);
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && trigger.getAttribute('aria-expanded') === 'true') {
                    setMenuOpen(false);
                    trigger.focus();
                }
            });
        });
    </script>
</div>
