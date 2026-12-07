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
    <div class="flex min-h-screen">
        <aside class="hidden w-72 shrink-0 flex-col justify-between border-r border-[#E2E8F0] bg-white px-5 py-7 lg:flex">
            <div>
                <a href="{{ route('dashboard.relawan') }}" class="flex items-center gap-3 px-2">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#14B8A6] text-white shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z" />
                            <path d="M22 10v6" />
                            <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5" />
                        </svg>
                    </span>
                    <span class="text-xl font-extrabold tracking-tight text-[#123B5D]">EduConnect<span class="text-[#14B8A6]">.</span></span>
                </a>

                <div class="mt-8 rounded-2xl bg-[#EAF6F4] p-4">
                    <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#0D9488]">Ruang Relawan</p>
                    <p class="mt-1 text-sm leading-5 text-[#123B5D]">Salurkan kepedulian, tumbuhkan kesempatan belajar.</p>
                </div>

                <nav aria-label="Navigasi Relawan" class="mt-7 space-y-1.5">
                    @foreach ($menuItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @class([
                                'group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#14B8A6] focus-visible:ring-offset-2',
                                'bg-[#123B5D] text-white shadow-sm' => $active === $item['key'],
                                'text-[#475569] hover:bg-[#F1F5F9] hover:text-[#123B5D]' => $active !== $item['key'],
                            ])
                            @if ($active === $item['key']) aria-current="page" @endif
                        >
                            <span @class([
                                'flex h-9 w-9 shrink-0 items-center justify-center rounded-lg transition',
                                'bg-white/10 text-[#5EEAD4]' => $active === $item['key'],
                                'bg-[#F1F5F9] text-[#64748B] group-hover:bg-[#EAF6F4] group-hover:text-[#0D9488]' => $active !== $item['key'],
                            ])>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                            <span class="min-w-0 flex-1">{{ $item['label'] }}</span>
                            @if ($active === $item['key'])
                                <span class="h-1.5 w-1.5 rounded-full bg-[#5EEAD4]" aria-hidden="true"></span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="border-t border-[#E2E8F0] pt-5">
                <a href="{{ route('relawan.profile.show') }}" class="mb-4 flex min-w-0 items-center gap-3 rounded-xl px-2 py-2 transition hover:bg-[#F8FAFC]">
                    @if ($user->profile_photo_path)
                        <img src="{{ asset('storage/'.$user->profile_photo_path) }}" alt="" class="h-10 w-10 shrink-0 rounded-full object-cover">
                    @else
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#EAF6F4] text-sm font-bold text-[#0D9488]">{{ $initial }}</span>
                    @endif
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold text-[#123B5D]">{{ $user->display_name }}</span>
                        <span class="block truncate text-xs text-[#64748B]">{{ $user->email }}</span>
                    </span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold text-[#64748B] transition hover:bg-red-50 hover:text-red-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M10 17l5-5-5-5" />
                            <path d="M15 12H3" />
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" />
                        </svg>
                        Keluar dari akun
                    </button>
                </form>
            </div>
        </aside>

        <div class="min-w-0 flex-1">
            <header class="border-b border-[#E2E8F0] bg-white">
                <div class="flex items-center justify-between gap-4 px-4 py-4 sm:px-7 lg:px-9">
                    <div class="flex items-center gap-3 lg:hidden">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#14B8A6] text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z" />
                                <path d="M22 10v6" />
                                <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5" />
                            </svg>
                        </span>
                        <span class="text-lg font-extrabold text-[#123B5D]">EduConnect<span class="text-[#14B8A6]">.</span></span>
                    </div>
                    <div class="hidden lg:block">
                        <p class="text-xs font-medium text-[#94A3B8]">Dashboard Relawan</p>
                        <h1 class="mt-0.5 text-xl font-bold text-[#123B5D]">{{ $title }}</h1>
                    </div>
                    <div class="relative" id="volunteer-profile-dropdown">
                        <button
                            type="button"
                            id="volunteer-profile-trigger"
                            aria-expanded="false"
                            aria-haspopup="menu"
                            aria-controls="volunteer-profile-menu"
                            class="inline-flex min-h-[44px] items-center gap-3 rounded-xl px-2 py-1.5 text-left transition hover:bg-[#F8FAFC] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                        >
                            <span class="hidden text-right sm:block">
                                <span class="block text-sm font-bold text-[#123B5D]">{{ $user->display_name }}</span>
                                <span class="block text-xs text-[#475569]">Relawan EduConnect</span>
                            </span>
                            @if ($user->profile_photo_path)
                                <img src="{{ asset('storage/'.$user->profile_photo_path) }}" alt="" class="h-10 w-10 rounded-full border border-[#E2E8F0] object-cover">
                            @else
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#EAF6F4] text-sm font-bold text-[#0F766E]" aria-hidden="true">{{ $initial }}</span>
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

                <nav aria-label="Navigasi Relawan" class="flex gap-1 overflow-x-auto border-t border-[#F1F5F9] px-3 py-2 lg:hidden">
                    @foreach ($menuItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @class([
                                'shrink-0 rounded-lg px-3 py-2 text-xs font-semibold transition sm:px-4 sm:text-sm',
                                'bg-[#123B5D] text-white' => $active === $item['key'],
                                'text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#123B5D]' => $active !== $item['key'],
                            ])
                            @if ($active === $item['key']) aria-current="page" @endif
                        >{{ $item['label'] }}</a>
                    @endforeach
                </nav>
            </header>

            <main class="mx-auto w-full max-w-7xl p-4 sm:p-7 lg:p-9">
                @if (session('success'))
                    <div role="status" aria-live="polite" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div role="alert" class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-800">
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
