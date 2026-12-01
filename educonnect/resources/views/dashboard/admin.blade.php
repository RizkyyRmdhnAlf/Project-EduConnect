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
        <header class="border-b border-[#E2E8F0] bg-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
                <a href="{{ route('home') }}" class="text-xl font-extrabold tracking-tight text-[#123B5D]">
                    EduConnect<span class="text-[#14B8A6]">.</span>
                    <span class="ml-2 text-sm font-semibold text-slate-500">Admin</span>
                </a>
                <div class="flex items-center gap-4">
                    <span class="hidden text-sm font-semibold text-[#123B5D] sm:inline">{{ auth()->user()->display_name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="rounded-xl border border-[#E2E8F0] px-4 py-2 text-sm font-semibold text-[#123B5D] hover:border-red-300 hover:text-red-600">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8">
            <div class="mb-7">
                <p class="text-sm font-bold uppercase tracking-widest text-[#0D9488]">Panel administrator</p>
                <h1 class="mt-1 text-3xl font-extrabold text-[#123B5D]">Dashboard Admin</h1>
                <p class="mt-2 text-sm text-slate-600">Kelola verifikasi tempat belajar, akun pengguna, dan laporan bantuan.</p>
            </div>

            @if (session('status'))
                <div role="status" class="mb-6 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-semibold text-teal-900">
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->any())
                <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="font-bold">Periksa kembali data yang dimasukkan.</p>
                    <ul class="mt-1 list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section aria-label="Ringkasan platform" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
                @foreach ([
                    ['Tempat belajar', $stats['locations_count'], 'Terdaftar'],
                    ['Perlu diverifikasi', $stats['pending_locations_count'], 'Menunggu keputusan'],
                    ['Akun pengguna', $stats['users_count'], 'Semua peran'],
                    ['Laporan kebutuhan', $stats['needs_count'], 'Dari pengguna'],
                    ['Tawaran bantuan', $stats['offers_count'], 'Dari relawan'],
                ] as [$label, $value, $caption])
                    <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wide text-[#0D9488]">{{ $label }}</p>
                        <p class="mt-2 text-3xl font-extrabold text-[#123B5D]">{{ $value }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $caption }}</p>
                    </article>
                @endforeach
            </section>

            <nav aria-label="Navigasi dashboard admin" class="sticky top-0 z-10 -mx-5 mt-7 flex gap-2 overflow-x-auto border-y border-[#E2E8F0] bg-[#F8FAFC]/95 px-5 py-3 backdrop-blur sm:-mx-8 sm:px-8">
                <a href="#tempat-belajar" class="whitespace-nowrap rounded-lg bg-white px-3 py-2 text-sm font-semibold text-[#123B5D] hover:text-[#0D9488]">Verifikasi tempat</a>
                <a href="#akun" class="whitespace-nowrap rounded-lg bg-white px-3 py-2 text-sm font-semibold text-[#123B5D] hover:text-[#0D9488]">Akun</a>
                <a href="#laporan" class="whitespace-nowrap rounded-lg bg-white px-3 py-2 text-sm font-semibold text-[#123B5D] hover:text-[#0D9488]">Laporan kebutuhan</a>
                <a href="#bantuan" class="whitespace-nowrap rounded-lg bg-white px-3 py-2 text-sm font-semibold text-[#123B5D] hover:text-[#0D9488]">Tawaran bantuan</a>
            </nav>

            <section id="tempat-belajar" class="scroll-mt-24 pt-8">
                <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
                    <div>
                        <h2 class="text-xl font-extrabold text-[#123B5D]">Verifikasi tempat belajar</h2>
                        <p class="mt-1 text-sm text-slate-600">Tinjau data tempat dan simpan keputusan verifikasi.</p>
                    </div>
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">{{ $stats['pending_locations_count'] }} menunggu</span>
                </div>

                <div class="space-y-3">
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
                        <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-bold text-[#123B5D]">{{ $location->name }}</h3>
                                    <p class="mt-1 text-sm text-slate-600">{{ $location->category }} · {{ $location->city ?? $location->location }}</p>
                                    <p class="mt-2 text-sm text-slate-700">{{ $location->public_address }}</p>
                                    <p class="mt-2 text-xs text-slate-500">Pengelola: {{ $location->owner?->display_name ?? 'Tidak diketahui' }}</p>
                                </div>
                                <span @class([
                                    'rounded-full px-3 py-1 text-xs font-bold',
                                    'bg-amber-100 text-amber-800' => $location->publication_status === 'Menunggu',
                                    'bg-teal-100 text-teal-800' => $location->publication_status === 'Terverifikasi',
                                    'bg-red-100 text-red-800' => $location->publication_status === 'Ditolak',
                                    'bg-slate-100 text-slate-700' => ! in_array($location->publication_status, ['Menunggu', 'Terverifikasi', 'Ditolak'], true),
                                ])>{{ $location->publication_status }}</span>
                            </div>
                            <p class="mt-3 text-sm leading-6 text-slate-600">{{ \Illuminate\Support\Str::limit($location->description, 220) }}</p>

                            <div class="mt-4 grid gap-4 border-t border-slate-100 pt-4 md:grid-cols-2">
                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-wide text-slate-500">Foto tempat belajar</h4>
                                    @if ($locationImage)
                                        <img
                                            src="{{ $locationImage }}"
                                            alt="Foto {{ $location->name }}"
                                            loading="lazy"
                                            class="mt-2 h-52 w-full rounded-xl border border-slate-100 bg-slate-50 object-cover"
                                        >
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

                            <form method="POST" action="{{ route('admin.locations.verify', $location) }}" class="mt-4 grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-[1fr_180px_auto]">
                                @csrf
                                <label class="sr-only" for="reason-{{ $location->id }}">Catatan verifikasi</label>
                                <input id="reason-{{ $location->id }}" name="reason" type="text" maxlength="1000" placeholder="Catatan keputusan (opsional)" class="rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                                <label class="sr-only" for="decision-{{ $location->id }}">Keputusan</label>
                                <select id="decision-{{ $location->id }}" name="decision" required class="rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                                    <option value="Terverifikasi">Setujui</option>
                                    <option value="Ditolak">Tolak</option>
                                </select>
                                <button class="rounded-lg bg-[#123B5D] px-4 py-2 text-sm font-bold text-white hover:bg-[#0D2B45]">Simpan keputusan</button>
                            </form>
                        </article>
                    @empty
                        <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Belum ada tempat belajar terdaftar.</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $locations->links() }}</div>
            </section>

            <section id="akun" class="scroll-mt-24 pt-10">
                <div class="mb-4">
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Manajemen akun</h2>
                    <p class="mt-1 text-sm text-slate-600">Buat, ubah peran/status, atau hapus akun pengguna.</p>
                </div>

                <form method="POST" action="{{ route('admin.accounts.store') }}" class="mb-5 grid gap-3 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:grid-cols-2 xl:grid-cols-6">
                    @csrf
                    <label class="text-xs font-semibold text-slate-600">Nama
                        <input name="display_name" value="{{ old('display_name') }}" required maxlength="255" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm" autocomplete="name">
                    </label>
                    <label class="text-xs font-semibold text-slate-600">Email
                        <input name="email" type="email" value="{{ old('email') }}" required maxlength="255" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm" autocomplete="email">
                    </label>
                    <label class="text-xs font-semibold text-slate-600">Peran
                        <select name="role" required class="mt-1 w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-sm">
                            @foreach ($roles as $role)
                                <option value="{{ $role->value }}" @selected(old('role', 'pelajar') === $role->value)>{{ $role->label() }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-xs font-semibold text-slate-600">Status
                        <select name="account_status" required class="mt-1 w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-sm">
                            <option value="active">Aktif</option>
                            <option value="suspended">Nonaktif</option>
                        </select>
                    </label>
                    <label class="text-xs font-semibold text-slate-600">Kata sandi
                        <input name="password" type="password" required minlength="8" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm" autocomplete="new-password">
                    </label>
                    <div class="flex flex-col justify-end gap-2">
                        <label class="sr-only" for="password-confirmation">Konfirmasi kata sandi</label>
                        <input id="password-confirmation" name="password_confirmation" type="password" required minlength="8" placeholder="Konfirmasi kata sandi" class="rounded-lg border border-[#E2E8F0] px-3 py-2 text-sm" autocomplete="new-password">
                        <button class="rounded-lg bg-[#14B8A6] px-4 py-2 text-sm font-bold text-white hover:bg-[#0D9488]">Buat akun</button>
                    </div>
                </form>

                <div class="overflow-x-auto rounded-2xl border border-[#E2E8F0] bg-white shadow-sm">
                    <table class="w-full min-w-[720px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr><th class="px-5 py-3">Nama / Email</th><th class="px-5 py-3">Peran</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Aksi</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($accounts as $account)
                                <tr>
                                    <td class="px-5 py-4"><p class="font-bold text-[#123B5D]">{{ $account->display_name }}</p><p class="mt-0.5 text-xs text-slate-500">{{ $account->email }}</p></td>
                                    <td class="px-5 py-4">{{ $account->role->label() }}</td>
                                    <td class="px-5 py-4"><span @class(['rounded-full px-2.5 py-1 text-xs font-bold', 'bg-teal-100 text-teal-800' => $account->account_status === 'active', 'bg-slate-100 text-slate-700' => $account->account_status !== 'active'])>{{ $account->account_status === 'active' ? 'Aktif' : 'Nonaktif' }}</span></td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('admin.accounts.edit', $account) }}" class="font-semibold text-[#0D9488] hover:underline">Ubah</a>
                                            @if (! auth()->user()->is($account))
                                                <form method="POST" action="{{ route('admin.accounts.destroy', $account) }}" onsubmit="return confirm('Hapus akun {{ $account->display_name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="font-semibold text-red-600 hover:underline">Hapus</button>
                                                </form>
                                            @else
                                                <span class="text-xs text-slate-400">Akun Anda</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada akun.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $accounts->links() }}</div>
            </section>

            <section id="laporan" class="scroll-mt-24 pt-10">
                <div class="mb-4">
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Laporan kebutuhan belajar</h2>
                    <p class="mt-1 text-sm text-slate-600">Lihat laporan pengguna dan ubah status tindak lanjut.</p>
                </div>
                <div class="space-y-3">
                    @forelse ($needs as $need)
                        <article class="rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-bold text-[#123B5D]">{{ $need->title ?: $need->category }}</h3>
                                    <p class="mt-1 text-xs text-slate-500">{{ $need->category }} · {{ $need->area_label }} · Pelapor: {{ $need->reporter?->display_name ?? 'Akun dihapus' }}</p>
                                </div>
                                <form method="POST" action="{{ route('admin.needs.status', $need) }}" class="flex gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label class="sr-only" for="need-status-{{ $need->id }}">Status laporan</label>
                                    <select id="need-status-{{ $need->id }}" name="need_status" class="rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-xs">
                                        @foreach (['Diajukan', 'Dipublikasikan', 'Dalam proses', 'Selesai', 'Ditutup'] as $status)
                                            <option value="{{ $status }}" @selected($need->need_status === $status)>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                    <button class="rounded-lg bg-[#123B5D] px-3 py-2 text-xs font-bold text-white">Perbarui</button>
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

            <section id="bantuan" class="scroll-mt-24 pt-10">
                <div class="mb-4">
                    <h2 class="text-xl font-extrabold text-[#123B5D]">Tawaran bantuan dan status</h2>
                    <p class="mt-1 text-sm text-slate-600">Pantau kontribusi relawan pada setiap kebutuhan belajar.</p>
                </div>
                <div class="space-y-3">
                    @forelse ($offers as $offer)
                        <article class="flex flex-wrap items-start justify-between gap-4 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm">
                            <div class="min-w-0 flex-1">
                                <h3 class="font-bold text-[#123B5D]">{{ $offer->need?->title ?: $offer->need?->category ?: 'Laporan kebutuhan dihapus' }}</h3>
                                <p class="mt-1 text-xs text-slate-500">Relawan: {{ $offer->volunteer?->display_name ?? 'Akun dihapus' }} · Area: {{ $offer->need?->area_label ?? '—' }}</p>
                                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $offer->offer_description }}</p>
                            </div>
                            <form method="POST" action="{{ route('admin.offers.status', $offer) }}" class="flex shrink-0 gap-2">
                                @csrf
                                @method('PATCH')
                                <label class="sr-only" for="offer-status-{{ $offer->id }}">Status tawaran bantuan</label>
                                <select id="offer-status-{{ $offer->id }}" name="offer_status" class="rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-xs">
                                    @foreach (['Diajukan', 'Dalam proses', 'Diterima', 'Ditolak', 'Selesai'] as $status)
                                        <option value="{{ $status }}" @selected($offer->offer_status === $status)>{{ $status }}</option>
                                    @endforeach
                                </select>
                                <button class="rounded-lg bg-[#123B5D] px-3 py-2 text-xs font-bold text-white">Perbarui</button>
                            </form>
                        </article>
                    @empty
                        <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">Belum ada tawaran bantuan.</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $offers->links() }}</div>
            </section>
        </main>
    </body>
</html>
