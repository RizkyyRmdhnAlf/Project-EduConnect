<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Ubah Akun — EduConnect Admin</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans text-[#334155] antialiased">
        <main class="mx-auto max-w-2xl px-5 py-10 sm:px-8">
            <a href="{{ route('dashboard.admin', [], false) }}#akun" class="text-sm font-semibold text-[#0D9488] hover:underline">← Kembali ke dashboard</a>
            <div class="mt-5 rounded-2xl border border-[#E2E8F0] bg-white p-6 shadow-sm sm:p-8">
                <h1 class="text-2xl font-extrabold text-[#123B5D]">Ubah akun</h1>
                <p class="mt-1 text-sm text-slate-600">Perbarui profil, peran, status akun, atau kata sandi.</p>

                @if ($errors->any())
                    <div role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                        <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.accounts.update', $account) }}" class="mt-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <label class="block text-sm font-semibold text-slate-700">Nama
                        <input name="display_name" value="{{ old('display_name', $account->display_name) }}" required maxlength="255" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm" autocomplete="name">
                    </label>
                    <label class="block text-sm font-semibold text-slate-700">Email
                        <input name="email" type="email" value="{{ old('email', $account->email) }}" required maxlength="255" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm" autocomplete="email">
                    </label>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block text-sm font-semibold text-slate-700">Peran
                            <select name="role" required class="mt-1 w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2.5 text-sm">
                                @foreach ($roles as $role)
                                    <option value="{{ $role->value }}" @selected(old('role', $account->role->value) === $role->value)>{{ $role->label() }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">Status akun
                            <select name="account_status" required class="mt-1 w-full rounded-lg border border-[#E2E8F0] bg-white px-3 py-2.5 text-sm">
                                <option value="active" @selected(old('account_status', $account->account_status) === 'active')>Aktif</option>
                                <option value="suspended" @selected(old('account_status', $account->account_status) === 'suspended')>Nonaktif</option>
                            </select>
                        </label>
                    </div>
                    <label class="block text-sm font-semibold text-slate-700">Kata sandi baru <span class="font-normal text-slate-500">(kosongkan jika tidak diubah)</span>
                        <input name="password" type="password" minlength="8" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm" autocomplete="new-password">
                    </label>
                    <label class="block text-sm font-semibold text-slate-700">Konfirmasi kata sandi baru
                        <input name="password_confirmation" type="password" minlength="8" class="mt-1 w-full rounded-lg border border-[#E2E8F0] px-3 py-2.5 text-sm" autocomplete="new-password">
                    </label>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <button class="rounded-xl bg-[#123B5D] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#0D2B45]">Simpan perubahan</button>
                        <a href="{{ route('dashboard.admin', [], false) }}#akun" class="rounded-xl border border-[#E2E8F0] px-5 py-2.5 text-sm font-semibold text-[#123B5D]">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </body>
</html>
