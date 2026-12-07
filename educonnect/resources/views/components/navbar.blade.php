@props(['active' => 'beranda'])

<header class="sticky top-0 z-50 w-full border-b border-[#E2E8F0] bg-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
        {{-- Logo EduConnect --}}
        <a
            href="{{ route('home') }}"
            class="group inline-flex min-h-[44px] items-center gap-2.5 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
            aria-label="Beranda EduConnect"
        >
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#123B5D] text-white transition-colors duration-200 group-hover:bg-[#0F766E]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z" />
                    <path d="M22 10v6" />
                    <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5" />
                </svg>
            </span>
            <span class="text-xl font-bold tracking-tight text-[#123B5D]">
                EduConnect<span class="text-[#0F766E]">.</span>
            </span>
        </a>

        {{-- Navigasi Desktop --}}
        <nav aria-label="Navigasi utama" class="hidden md:flex md:items-center md:gap-7">
            <a
                href="{{ route('home') }}"
                @class([
                    'relative inline-flex min-h-[44px] items-center rounded-lg px-1 text-sm font-semibold transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]',
                    'text-[#0F766E] after:absolute after:inset-x-0 after:bottom-1 after:h-0.5 after:rounded-full after:bg-[#0F766E]' => $active === 'beranda',
                    'text-[#334155] hover:text-[#123B5D]' => $active !== 'beranda',
                ])
                @if($active === 'beranda') aria-current="page" @endif
            >
                Beranda
            </a>
            <a
                href="{{ route('learning-places.index') }}"
                @class([
                    'relative inline-flex min-h-[44px] items-center rounded-lg px-1 text-sm font-semibold transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]',
                    'text-[#0F766E] after:absolute after:inset-x-0 after:bottom-1 after:h-0.5 after:rounded-full after:bg-[#0F766E]' => $active === 'tempat-belajar',
                    'text-[#334155] hover:text-[#123B5D]' => $active !== 'tempat-belajar',
                ])
                @if($active === 'tempat-belajar') aria-current="page" @endif
            >
                Tempat Belajar
            </a>
            <a
                href="{{ route('reports.index') }}"
                @class([
                    'relative inline-flex min-h-[44px] items-center rounded-lg px-1 text-sm font-semibold transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]',
                    'text-[#0F766E] after:absolute after:inset-x-0 after:bottom-1 after:h-0.5 after:rounded-full after:bg-[#0F766E]' => $active === 'laporan',
                    'text-[#334155] hover:text-[#123B5D]' => $active !== 'laporan',
                ])
                @if($active === 'laporan') aria-current="page" @endif
            >
                Laporan
            </a>
            <a
                href="{{ route('assistance-offers.public') }}"
                @class([
                    'relative inline-flex min-h-[44px] items-center rounded-lg px-1 text-sm font-semibold transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]',
                    'text-[#0F766E] after:absolute after:inset-x-0 after:bottom-1 after:h-0.5 after:rounded-full after:bg-[#0F766E]' => $active === 'bantuan',
                    'text-[#334155] hover:text-[#123B5D]' => $active !== 'bantuan',
                ])
                @if($active === 'bantuan') aria-current="page" @endif
            >
                Bantuan
            </a>
            <a
                href="{{ route('register', ['role' => 'relawan']) }}"
                class="inline-flex min-h-[44px] items-center rounded-lg px-1 text-sm font-medium text-[#334155] transition-colors duration-200 hover:text-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
            >
                Jadi Relawan
            </a>
        </nav>

        {{-- Aksi Kanan Desktop --}}
        <div class="hidden md:flex md:items-center md:gap-3">
            @auth
                <a
                    href="{{ route('dashboard') }}"
                    class="inline-flex min-h-[44px] items-center gap-2 rounded-xl bg-[#EAF6F4] px-4 py-2 text-sm font-semibold text-[#123B5D] transition-colors duration-200 hover:bg-[#0F766E] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                >
                    <span>Dashboard</span>
                    <span class="rounded-md bg-white px-2 py-0.5 text-xs font-bold text-[#0F766E]">
                        {{ auth()->user()->role?->label() ?? 'Pengguna' }}
                    </span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-[#64748B] px-4 py-2 text-sm font-semibold text-[#334155] transition-colors duration-200 hover:border-red-600 hover:bg-red-50 hover:text-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-600"
                    >
                        Keluar
                    </button>
                </form>
            @else
                <a
                    href="{{ route('login') }}"
                    @class([
                        'inline-flex min-h-[44px] items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]',
                        'bg-[#EAF6F4] text-[#0F766E]' => $active === 'login',
                        'text-[#123B5D] hover:bg-[#F8FAFC] hover:text-[#0F766E]' => $active !== 'login',
                    ])
                >
                    Masuk
                </a>
                <a
                    href="{{ route('register') }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#0F766E] px-5 py-2 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                >
                    Daftar Sekarang
                </a>
            @endauth
        </div>

        {{-- Tombol Menu Mobile (dengan label terlihat, bukan bare hamburger) --}}
        <div class="flex md:hidden">
            <button
                type="button"
                id="mobile-menu-button"
                aria-expanded="false"
                aria-controls="mobile-menu-panel"
                aria-label="Buka menu navigasi"
                class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl border border-[#64748B] bg-white px-3.5 text-sm font-semibold text-[#123B5D] transition-colors hover:bg-[#F8FAFC] hover:text-[#0F766E] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
            >
                <svg id="mobile-menu-icon-open" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="4" x2="20" y1="12" y2="12" />
                    <line x1="4" x2="20" y1="6" y2="6" />
                    <line x1="4" x2="20" y1="18" y2="18" />
                </svg>
                <svg id="mobile-menu-icon-close" xmlns="http://www.w3.org/2000/svg" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
                <span>Menu</span>
            </button>
        </div>
    </div>

    {{-- Panel Dropdown Mobile --}}
    <div
        id="mobile-menu-panel"
        class="hidden border-t border-[#E2E8F0] bg-white px-4 pt-3 pb-6 shadow-md md:hidden"
    >
        <nav aria-label="Navigasi mobile" class="flex flex-col gap-1">
            <a
                href="{{ route('home') }}"
                @class([
                    'flex min-h-[44px] items-center justify-between rounded-xl px-4 py-2.5 text-base font-semibold transition-colors',
                    'bg-[#EAF6F4] text-[#0F766E]' => $active === 'beranda',
                    'text-[#334155] hover:bg-[#F8FAFC] hover:text-[#123B5D]' => $active !== 'beranda',
                ])
                @if($active === 'beranda') aria-current="page" @endif
            >
                <span>Beranda</span>
            </a>
            <a
                href="{{ route('learning-places.index') }}"
                @class([
                    'flex min-h-[44px] items-center justify-between rounded-xl px-4 py-2.5 text-base font-medium transition-colors',
                    'bg-[#EAF6F4] font-semibold text-[#0F766E]' => $active === 'tempat-belajar',
                    'text-[#334155] hover:bg-[#F8FAFC] hover:text-[#123B5D]' => $active !== 'tempat-belajar',
                ])
                @if($active === 'tempat-belajar') aria-current="page" @endif
            >
                <span>Tempat Belajar</span>
            </a>
            <a
                href="{{ route('reports.index') }}"
                @class([
                    'flex min-h-[44px] items-center justify-between rounded-xl px-4 py-2.5 text-base font-semibold transition-colors',
                    'bg-[#EAF6F4] text-[#0F766E]' => $active === 'laporan',
                    'text-[#334155] hover:bg-[#F8FAFC] hover:text-[#123B5D]' => $active !== 'laporan',
                ])
                @if($active === 'laporan') aria-current="page" @endif
            >
                <span>Laporan</span>
            </a>
            <a
                href="{{ route('assistance-offers.public') }}"
                @class([
                    'flex min-h-[44px] items-center justify-between rounded-xl px-4 py-2.5 text-base font-semibold transition-colors',
                    'bg-[#EAF6F4] text-[#0F766E]' => $active === 'bantuan',
                    'text-[#334155] hover:bg-[#F8FAFC] hover:text-[#123B5D]' => $active !== 'bantuan',
                ])
                @if($active === 'bantuan') aria-current="page" @endif
            >
                <span>Bantuan</span>
            </a>
            <a
                href="{{ route('register', ['role' => 'relawan']) }}"
                class="mobile-nav-link flex min-h-[44px] items-center justify-between rounded-xl px-4 py-2.5 text-base font-medium text-[#334155] transition-colors hover:bg-[#F8FAFC] hover:text-[#123B5D]"
            >
                <span>Jadi Relawan</span>
            </a>
        </nav>

        <div class="mt-4 flex flex-col gap-2.5 border-t border-[#E2E8F0] pt-4">
            @auth
                <a
                    href="{{ route('dashboard') }}"
                    class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-[#123B5D] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#0F766E]"
                >
                    Ke Dashboard ({{ auth()->user()->role?->label() }})
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl border border-[#64748B] bg-white px-4 py-2.5 text-sm font-semibold text-red-700 transition-colors hover:bg-red-50"
                    >
                        Keluar
                    </button>
                </form>
            @else
                <a
                    href="{{ route('login') }}"
                    class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl border border-[#64748B] bg-white px-4 py-2.5 text-sm font-semibold text-[#123B5D] transition-colors hover:bg-[#F8FAFC]"
                >
                    Masuk
                </a>
                <a
                    href="{{ route('register') }}"
                    class="inline-flex min-h-[44px] w-full items-center justify-center rounded-xl bg-[#0F766E] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#123B5D]"
                >
                    Daftar Sekarang
                </a>
            @endauth
        </div>
    </div>
</header>

@pushOnce('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('mobile-menu-button');
        const panel = document.getElementById('mobile-menu-panel');
        const iconOpen = document.getElementById('mobile-menu-icon-open');
        const iconClose = document.getElementById('mobile-menu-icon-close');

        if (!btn || !panel) return;

        function toggleMenu(forceClose = false) {
            const isExpanded = btn.getAttribute('aria-expanded') === 'true';
            const nextState = forceClose ? false : !isExpanded;

            btn.setAttribute('aria-expanded', String(nextState));
            panel.classList.toggle('hidden', !nextState);
            iconOpen.classList.toggle('hidden', nextState);
            iconClose.classList.toggle('hidden', !nextState);
        }

        btn.addEventListener('click', function () {
            toggleMenu();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && btn.getAttribute('aria-expanded') === 'true') {
                toggleMenu(true);
                btn.focus();
            }
        });

        panel.querySelectorAll('.mobile-nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                toggleMenu(true);
            });
        });
    });
</script>
@endPushOnce
