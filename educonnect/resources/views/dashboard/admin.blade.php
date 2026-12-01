<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard Admin — EduConnect</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans text-[#334155] antialiased">
        <header class="border-b border-[#E2E8F0] bg-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
                <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-[#123B5D]">
                    EduConnect<span class="text-[#14B8A6]">.</span>
                    <span class="ml-2 text-sm font-semibold text-slate-500">Administrator</span>
                </a>
                <div class="flex items-center gap-4">
                    <span class="hidden text-sm font-semibold text-[#123B5D] sm:inline">{{ auth()->user()->display_name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-xl border border-[#E2E8F0] px-4 py-2 text-sm font-semibold text-[#123B5D] hover:border-red-300 hover:text-red-600">Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8">
            <div class="mb-7">
                <p class="text-sm font-bold uppercase tracking-widest text-[#0D9488]">Panel administrasi</p>
                <h1 class="mt-1 text-3xl font-extrabold text-[#123B5D]">Dashboard Admin</h1>
                <p class="mt-2 text-sm text-slate-600">Verifikasi tempat belajar, kelola akun, dan pantau laporan bantuan.</p>
            </div>

            @if (session('status'))
                <div role="status" class="mb-6 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-semibold text-teal-900">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="font-bold">Tindakan belum dapat disimpan.</p>
                    <ul class="mt-1 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section aria-label="Ringkasan admin" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['Menunggu verifikasi', $stats['pending_locations']],
                    ['Semua tempat belajar', $stats['locations']],
                    ['Laporan bantuan', $stats['needs']],
                    ['Akun terdaftar', $stats['users']],
                ] as [$label, $value])
                    <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wide text-[#0D9488]">{{ $label }}</p>
                        <p class="mt-2 text-3xl font-extrabold text-[#123B5D]">{{ $value }}</p>
                    </article>
                @endforeach
            </section>

            <nav aria-label="Navigasi dashboard admin" class="sticky top-0 z-10 -mx-5 mt-7 flex gap-2 overflow-x-auto border-y border-[#E2E8F0] bg-[#F8FAFC]/95 px-5 py-3 backdrop-blur sm:-mx-8 sm:px-8">
                <a href="#verifikasi" class="whitespace-nowrap rounded-lg bg-white px-3 py-2 text-sm font-semibold text-[#123B5D] hover:text-[#0D9488]">Verifikasi tempat</a>
                <a href="#laporan-bantuan" class="whitespace-nowrap rounded-lg bg-white px-3 py-2 text-sm font-semibold text-[#123B5D] hover:text-[#0D9488]">Laporan bantuan</a>
                <a href="#akun" class="whitespace-nowrap rounded-lg bg-white px-3 py-2 text-sm font-semibold text-[#123B5D] hover:text-[#0D9488]">Manajemen akun</a>
            </nav>

            <section id="verifikasi" class="scroll-mt-24 pt-8">
                <div class="mb-4">
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Verifikasi tempat belajar</h2>
                    <p class="mt-1 text-sm text-slate-600">Periksa profil, foto, alamat, dan titik peta sebelum menerima atau menolak tempat.</p>
                </div>
                <div class="space-y-4">
                    @forelse ($locations as $location)
                        @php
                            $imageUrl = $location->image;
                            if ($imageUrl && ! \Illuminate\Support\Str::startsWith($imageUrl, ['http://', 'https://', '/'])) {
                                $imageUrl = asset('storage/'.$imageUrl);
                            }
                        @endphp
                        <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:p-6">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="text-lg font-bold text-[#123B5D]">{{ $location->name }}</h3>
                                    <p class="mt-1 text-sm text-slate-600">{{ $location->category }} · {{ $location->city ?? $location->location }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $location->public_address }}</p>
                                    <p class="mt-1 text-xs text-slate-500">Pengelola: {{ $location->owner?->display_name ?? 'Akun pengelola tidak tersedia' }} · {{ $location->owner?->email }}</p>
                                </div>
                                <span @class([
                                    'rounded-full px-3 py-1 text-xs font-bold',
                                    'bg-amber-100 text-amber-800' => $location->publication_status === 'Menunggu',
                                    'bg-teal-100 text-teal-800' => $location->publication_status === 'Terverifikasi',
                                    'bg-red-100 text-red-800' => $location->publication_status === 'Ditolak',
                                    'bg-slate-100 text-slate-700' => ! in_array($location->publication_status, ['Menunggu', 'Terverifikasi', 'Ditolak'], true),
                                ])>{{ $location->publication_status }}</span>
                            </div>
                            <div class="mt-4 grid gap-5 lg:grid-cols-[minmax(0,1fr)_minmax(280px,420px)]">
                                <div>
                                    <p class="text-sm leading-relaxed text-slate-700">{{ $location->description }}</p>
                                    <p class="mt-3 text-xs text-slate-600">Jadwal: {{ $location->schedule ?: 'Belum dicantumkan' }} · Biaya: {{ $location->cost_info }}</p>
                                    @if ($location->latitude !== null && $location->longitude !== null)
                                        <a
                                            href="https://www.openstreetmap.org/?mlat={{ $location->latitude }}&mlon={{ $location->longitude }}#map=16/{{ $location->latitude }}/{{ $location->longitude }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="mt-3 inline-flex text-sm font-semibold text-teal-700 underline"
                                        >Lihat titik lokasi pada peta</a>
                                    @else
                                        <p class="mt-3 text-xs text-slate-500">Titik peta belum diberikan.</p>
                                    @endif
                                    @if ($imageUrl)
                                        <img src="{{ $imageUrl }}" alt="Foto {{ $location->name }}" loading="lazy" class="mt-4 h-56 w-full rounded-xl border border-slate-100 bg-slate-50 object-cover">
                                    @else
                                        <p class="mt-4 rounded-xl border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">Belum ada foto tempat belajar.</p>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('admin.locations.verify', $location) }}" class="space-y-3 rounded-xl bg-slate-50 p-4">
                                    @csrf
                                    <label for="reason-{{ $location->id }}" class="block text-sm font-semibold text-[#123B5D]">Catatan penolakan <span class="font-normal text-slate-500">(wajib jika ditolak)</span></label>
                                    <textarea id="reason-{{ $location->id }}" name="reason" rows="3" maxlength="1000" class="w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-sm" placeholder="Jelaskan informasi yang perlu diperbaiki"></textarea>
                                    <div class="grid gap-2 sm:grid-cols-2">
                                        <button name="status" value="Terverifikasi" class="rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-teal-800">Verifikasi</button>
                                        <button name="status" value="Ditolak" class="rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-bold text-red-700 hover:bg-red-50">Tolak tempat</button>
                                    </div>
                                </form>
                            </div>
                        </article>
                    @empty
                        <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Belum ada tempat belajar terdaftar.</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $locations->links() }}</div>
            </section>

            <section id="laporan-bantuan" class="scroll-mt-24 pt-10">
                <div class="mb-4">
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Laporan bantuan</h2>
                    <p class="mt-1 text-sm text-slate-600">Pantau kebutuhan, status tindak lanjut, dan respons yang diberikan relawan.</p>
                </div>
                <div class="space-y-4">
                    @forelse ($needs as $need)
                        <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-bold text-[#123B5D]">{{ $need->title ?: $need->category }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ $need->category }} · {{ $need->area_label }} · Dilaporkan oleh {{ $need->reporter?->display_name ?? 'Akun tidak tersedia' }}</p>
                                </div>
                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-800">{{ $need->need_status }}</span>
                            </div>
                            <p class="mt-3 text-sm leading-relaxed text-slate-700">{{ $need->description }}</p>
                            <div class="mt-4 rounded-xl bg-slate-50 p-4">
                                <h4 class="text-sm font-bold text-[#123B5D]">Tawaran relawan ({{ $need->assistanceOffers->count() }})</h4>
                                @forelse ($need->assistanceOffers as $offer)
                                    <div class="mt-3 border-t border-slate-200 pt-3 text-sm">
                                        <p class="font-semibold">{{ $offer->volunteer?->display_name ?? 'Relawan tidak tersedia' }} · {{ $offer->offer_status }}</p>
                                        <p class="mt-1 text-slate-600">{{ $offer->offer_description }}</p>
                                    </div>
                                @empty
                                    <p class="mt-2 text-xs text-slate-500">Belum ada tawaran bantuan.</p>
                                @endforelse
                            </div>
                            <form method="POST" action="{{ route('admin.needs.update', $need) }}" class="mt-4 flex flex-wrap items-end gap-3">
                                @csrf
                                @method('PATCH')
                                <label for="need-status-{{ $need->id }}" class="text-sm font-semibold text-[#123B5D]">Status laporan
                                    <select id="need-status-{{ $need->id }}" name="need_status" class="mt-1 block rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-sm">
                                        @foreach (['Diajukan', 'Ditinjau', 'Dalam proses', 'Selesai', 'Ditolak'] as $status)
                                            <option value="{{ $status }}" @selected($need->need_status === $status)>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <button class="rounded-lg bg-[#123B5D] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#0D2B45]">Simpan status</button>
                            </form>
                        </article>
                    @empty
                        <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Belum ada laporan bantuan.</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $needs->links() }}</div>
            </section>

            <section id="akun" class="scroll-mt-24 pt-10">
                <div class="mb-4">
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Manajemen akun</h2>
                    <p class="mt-1 text-sm text-slate-600">Buat, lihat, ubah peran atau status, dan hapus akun.</p>
                </div>
                <form method="POST" action="{{ route('admin.users.store') }}" class="grid gap-3 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
                    @csrf
                    <label class="text-sm font-semibold text-[#123B5D]">Nama
                        <input name="display_name" required maxlength="255" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Email
                        <input type="email" name="email" required maxlength="255" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Peran
                        <select name="role" required class="mt-1 w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-sm">
                            @foreach ($roles as $role)
                                <option value="{{ $role->value }}">{{ $role->label() }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Status
                        <select name="account_status" required class="mt-1 w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-sm">
                            <option value="active">Aktif</option>
                            <option value="suspended">Ditangguhkan</option>
                        </select>
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Kota / lokasi
                        <input name="location" maxlength="120" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Institusi
                        <input name="institution" maxlength="255" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D] sm:col-span-2">Bio
                        <textarea name="bio" rows="2" maxlength="1000" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm"></textarea>
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Kata sandi awal
                        <input type="password" name="password" required minlength="8" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">
                    </label>
                    <label class="text-sm font-semibold text-[#123B5D]">Konfirmasi kata sandi
                        <input type="password" name="password_confirmation" required minlength="8" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">
                    </label>
                    <div class="sm:col-span-2 lg:col-span-4">
                        <button class="rounded-lg bg-[#14B8A6] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#0D9488]">Buat akun</button>
                    </div>
                </form>

                <div class="mt-4 space-y-3">
                    @forelse ($users as $account)
                        <article class="rounded-2xl border border-[#E2E8F0] bg-white p-4 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h3 class="font-bold text-[#123B5D]">{{ $account->display_name }}</h3>
                                    <p class="text-sm text-slate-600">{{ $account->email }} · {{ $account->role->label() }} · {{ $account->account_status }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $account->institution ?: 'Tanpa institusi' }} · {{ $account->location ?: 'Lokasi belum diisi' }}</p>
                                </div>
                                <details class="w-full sm:w-auto">
                                    <summary class="cursor-pointer rounded-lg border border-[#E2E8F0] px-3 py-2 text-center text-sm font-semibold text-[#123B5D]">Ubah akun</summary>
                                    <form method="POST" action="{{ route('admin.users.update', $account) }}" class="mt-3 grid gap-3 rounded-xl bg-slate-50 p-4 sm:grid-cols-2 lg:grid-cols-4">
                                        @csrf
                                        @method('PUT')
                                        <label class="text-sm font-semibold text-[#123B5D]">Nama
                                            <input name="display_name" value="{{ $account->display_name }}" required maxlength="255" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">
                                        </label>
                                        <label class="text-sm font-semibold text-[#123B5D]">Email
                                            <input type="email" name="email" value="{{ $account->email }}" required maxlength="255" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">
                                        </label>
                                        <label class="text-sm font-semibold text-[#123B5D]">Peran
                                            <select name="role" required class="mt-1 w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-sm">
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role->value }}" @selected($account->role === $role)>{{ $role->label() }}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                        <label class="text-sm font-semibold text-[#123B5D]">Status
                                            <select name="account_status" required class="mt-1 w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-sm">
                                                <option value="active" @selected($account->account_status === 'active')>Aktif</option>
                                                <option value="suspended" @selected($account->account_status === 'suspended')>Ditangguhkan</option>
                                            </select>
                                        </label>
                                        <label class="text-sm font-semibold text-[#123B5D]">Kota / lokasi
                                            <input name="location" value="{{ $account->location }}" maxlength="120" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">
                                        </label>
                                        <label class="text-sm font-semibold text-[#123B5D]">Institusi
                                            <input name="institution" value="{{ $account->institution }}" maxlength="255" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">
                                        </label>
                                        <label class="text-sm font-semibold text-[#123B5D] lg:col-span-2">Bio
                                            <textarea name="bio" rows="2" maxlength="1000" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">{{ $account->bio }}</textarea>
                                        </label>
                                        <label class="text-sm font-semibold text-[#123B5D]">Kata sandi baru <span class="font-normal text-slate-500">(opsional)</span>
                                            <input type="password" name="password" minlength="8" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">
                                        </label>
                                        <label class="text-sm font-semibold text-[#123B5D]">Konfirmasi kata sandi baru
                                            <input type="password" name="password_confirmation" minlength="8" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm">
                                        </label>
                                        <div class="flex flex-wrap gap-2 sm:col-span-2 lg:col-span-4">
                                            <button class="rounded-lg bg-[#123B5D] px-4 py-2 text-sm font-bold text-white hover:bg-[#0D2B45]">Simpan perubahan</button>
                                        </div>
                                    </form>
                                    @unless ($account->is(auth()->user()))
                                        <form method="POST" action="{{ route('admin.users.destroy', $account) }}" class="mt-2" onsubmit="return confirm('Hapus akun ini? Laporan dan tawaran bantuan terkait akan ikut terhapus. Tempat belajar tetap tersimpan tanpa pemilik.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">Hapus akun</button>
                                        </form>
                                    @endunless
                                </details>
                            </div>
                        </article>
                    @empty
                        <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Belum ada akun.</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $users->links() }}</div>
            </section>
        </main>
    </body>
</html>
