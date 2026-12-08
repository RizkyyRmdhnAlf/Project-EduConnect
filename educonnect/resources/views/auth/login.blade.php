<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Masuk ke akun EduConnect untuk mengelola ruang belajar, menawarkan bantuan relawan, atau melaporkan kebutuhan pendidikan.">

        <title>Masuk - EduConnect</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white font-sans text-[#334155] antialiased">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:rounded-xl focus:bg-[#123B5D] focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#0F766E]"
        >
            Lewati ke konten utama
        </a>

        <main id="main-content" class="grid min-h-screen grid-cols-1 lg:grid-cols-12">
            {{-- Panel Kiri Full-Bleed Visual (Desktop) --}}
            <div class="selection-on-dark relative hidden overflow-hidden bg-[#123B5D] lg:col-span-7 lg:flex lg:flex-col lg:justify-between lg:p-12">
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
                    class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0B2239]/90 via-[#0B2239]/40 to-[#0B2239]/55"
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

                <div class="relative max-w-lg">
                    <p class="text-xs font-semibold text-[#E2E8F0]">
                        Pendidikan tumbuh dari koneksi
                    </p>
                    <p class="mt-2 text-3xl font-extrabold leading-snug tracking-tight text-white">
                        Belajar dan berkolaborasi bersama komunitas terdekatmu.
                    </p>
                </div>
            </div>

            {{-- Panel Kanan Form Login Minimalis (Sesuai Referensi) --}}
            <div class="flex min-h-screen flex-col justify-center bg-white px-6 py-10 sm:px-12 lg:col-span-5 lg:px-14">
                <div class="mx-auto w-full max-w-sm">
                    {{-- Logo Kotak EduConnect --}}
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

                    <h1 class="mt-5 text-2xl font-extrabold leading-tight tracking-tight text-[#123B5D] sm:text-3xl">
                        Masuk ke Akun EduConnect
                    </h1>

                    @if (session('status'))
                        <div
                            role="status"
                            aria-live="polite"
                            class="mt-5 rounded-xl border border-[#0F766E]/30 bg-[#EAF6F4] px-4 py-3 text-xs font-medium leading-relaxed text-[#123B5D]"
                        >
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div
                            role="alert"
                            aria-live="polite"
                            class="mt-5 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs text-red-900"
                        >
                            <p class="font-bold">Tidak dapat masuk ke akun</p>
                            <ul class="mt-1 list-disc space-y-0.5 pl-4 leading-relaxed">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-4" novalidate>
                        @csrf

                        <div>
                            <label for="email" class="block text-xs font-semibold text-[#475569]">
                                Email
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="email"
                                placeholder="contoh@email.com"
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

                        <div>
                            <label for="password" class="block text-xs font-semibold text-[#475569]">
                                Password
                            </label>
                            <div class="relative mt-1.5">
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan kata sandi"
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
                                    <svg id="eye-open" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg id="eye-closed" xmlns="http://www.w3.org/2000/svg" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

                        <div class="flex items-center">
                            <label for="remember" class="inline-flex min-h-[44px] items-center gap-2 text-xs font-medium text-[#334155]">
                                <input
                                    id="remember"
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    @checked(old('remember'))
                                    class="h-4 w-4 rounded border-[#64748B] text-[#0F766E] focus:ring-2 focus:ring-[#0F766E]"
                                />
                                <span>Ingat saya</span>
                            </label>
                        </div>

                        <button
                            type="submit"
                            class="inline-flex min-h-[46px] w-full items-center justify-center rounded-xl bg-[#123B5D] px-5 py-2.5 text-sm font-bold text-white transition-colors duration-200 hover:bg-[#0F766E] active:bg-[#0D2A42] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] focus-visible:ring-offset-2"
                        >
                            Masuk
                        </button>
                    </form>

                    <p class="mt-5 text-center text-xs text-[#475569]">
                        Belum memiliki akun?
                        <a
                            href="{{ route('register') }}"
                            class="font-bold text-[#0F766E] underline underline-offset-4 transition-colors hover:text-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                        >
                            Daftar di sini
                        </a>
                    </p>

                    {{-- Akun Demo Pengujian (Terlipat) --}}
                    <details class="group mt-7 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
                        <summary class="flex list-none items-center justify-between gap-2 text-xs font-semibold text-[#123B5D] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E] [&::-webkit-details-marker]:hidden">
                            <span>Gunakan akun demo pengujian</span>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-[#475569]">
                                <span>sandi: password</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 transition-transform duration-200 group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </span>
                        </summary>
                        <div class="mt-3 grid grid-cols-2 gap-2">
                            <button
                                type="button"
                                data-demo-email="pelajar@educonnect.id"
                                class="demo-account-btn min-h-[40px] rounded-lg border border-[#CBD5E1] bg-white px-2.5 py-1.5 text-left transition-colors hover:border-[#0F766E] hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                            >
                                <span class="block text-xs font-bold text-[#123B5D]">Pelajar</span>
                                <span class="block truncate text-[11px] text-[#475569]">pelajar@educonnect.id</span>
                            </button>
                            <button
                                type="button"
                                data-demo-email="relawan@educonnect.id"
                                class="demo-account-btn min-h-[40px] rounded-lg border border-[#CBD5E1] bg-white px-2.5 py-1.5 text-left transition-colors hover:border-[#0F766E] hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                            >
                                <span class="block text-xs font-bold text-[#123B5D]">Relawan</span>
                                <span class="block truncate text-[11px] text-[#475569]">relawan@educonnect.id</span>
                            </button>
                            <button
                                type="button"
                                data-demo-email="pengelola@educonnect.id"
                                class="demo-account-btn min-h-[40px] rounded-lg border border-[#CBD5E1] bg-white px-2.5 py-1.5 text-left transition-colors hover:border-[#0F766E] hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                            >
                                <span class="block text-xs font-bold text-[#123B5D]">Pengelola</span>
                                <span class="block truncate text-[11px] text-[#475569]">pengelola@educonnect.id</span>
                            </button>
                            <button
                                type="button"
                                data-demo-email="admin@educonnect.id"
                                class="demo-account-btn min-h-[40px] rounded-lg border border-[#CBD5E1] bg-white px-2.5 py-1.5 text-left transition-colors hover:border-[#0F766E] hover:bg-[#EAF6F4] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0F766E]"
                            >
                                <span class="block text-xs font-bold text-[#123B5D]">Admin</span>
                                <span class="block truncate text-[11px] text-[#475569]">admin@educonnect.id</span>
                            </button>
                        </div>
                    </details>
                </div>
            </div>
        </main>

        @stack('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const emailInput = document.getElementById('email');
                const passwordInput = document.getElementById('password');
                const toggleBtn = document.getElementById('toggle-password');

                if (toggleBtn && passwordInput) {
                    const eyeOpen = document.getElementById('eye-open');
                    const eyeClosed = document.getElementById('eye-closed');

                    toggleBtn.addEventListener('click', function () {
                        const showingPassword = passwordInput.type === 'password';

                        passwordInput.type = showingPassword ? 'text' : 'password';

                        if (eyeOpen && eyeClosed) {
                            eyeOpen.classList.toggle('hidden', showingPassword);
                            eyeClosed.classList.toggle('hidden', !showingPassword);
                        }

                        toggleBtn.setAttribute(
                            'aria-label',
                            showingPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
                        );
                        toggleBtn.setAttribute('aria-pressed', String(showingPassword));
                    });
                }

                document.querySelectorAll('.demo-account-btn').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        if (emailInput && passwordInput) {
                            emailInput.value = btn.getAttribute('data-demo-email') || '';
                            passwordInput.value = 'password';
                            emailInput.focus();
                        }
                    });
                });
            });
        </script>
    </body>
</html>
