<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Aktivitas Relawan - EduConnect</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#F8FAFC] font-sans antialiased">
        <x-volunteer-layout active="activity" title="Aktivitas">
            <div class="mb-6">
                <p class="text-sm text-[#64748B]">Riwayat pengajuan dan perkembangan bantuan yang Anda kirim.</p>
            </div>

            @forelse ($activities as $activity)
                @php
                    $statusClasses = [
                        'Diajukan' => 'bg-amber-50 text-amber-700 ring-amber-200',
                        'Dalam proses' => 'bg-sky-50 text-sky-700 ring-sky-200',
                        'Selesai' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                        'Ditolak' => 'bg-red-50 text-red-700 ring-red-200',
                        'Dibatalkan' => 'bg-slate-100 text-slate-600 ring-slate-200',
                    ];
                @endphp
                <article class="mb-4 rounded-2xl border border-[#E2E8F0] bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex min-w-0 gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#EAF6F4] text-[#0D9488]" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m8 12 3 3 5-6" /><path d="M20 7v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2Z" /></svg>
                            </span>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full bg-[#F1F5F9] px-3 py-1 text-xs font-semibold text-[#475569]">{{ $activity->help_type }}</span>
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusClasses[$activity->offer_status] ?? 'bg-slate-100 text-slate-600 ring-slate-200' }}">{{ $activity->offer_status }}</span>
                                </div>
                                <h2 class="mt-3 text-base font-bold text-[#123B5D]">{{ $activity->title ?? $activity->report?->title ?? 'Penawaran bantuan' }}</h2>
                                <p class="mt-1 text-sm leading-6 text-[#64748B]">{{ \Illuminate\Support\Str::limit($activity->offer_description, 220) }}</p>
                                @if ($activity->report)
                                    <div class="mt-4 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-4">
                                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#0D9488]">Laporan terkait</p>
                                        <p class="mt-1 text-sm font-semibold text-[#123B5D]">{{ $activity->report->title }}</p>
                                        <p class="mt-1 text-xs text-[#64748B]">{{ $activity->report->category }} · {{ $activity->report->location }} · Status laporan: {{ $activity->report->status }}</p>
                                        <a href="{{ route('reports.show', $activity->report) }}" class="mt-3 inline-flex text-xs font-semibold text-[#0D9488] hover:text-[#123B5D]">Buka laporan <span class="ml-1" aria-hidden="true">→</span></a>
                                    </div>
                                @else
                                    <p class="mt-3 text-xs font-medium text-[#64748B]">Penawaran mandiri · {{ $activity->location }}</p>
                                @endif
                            </div>
                        </div>
                        <time datetime="{{ $activity->created_at->toIso8601String() }}" class="shrink-0 text-xs font-medium text-[#64748B]">{{ $activity->created_at->translatedFormat('d M Y, H:i') }}</time>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-[#CBD5E1] bg-white px-6 py-16 text-center">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EAF6F4] text-[#0D9488]" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l3-8 4 16 3-8h4" /></svg>
                    </span>
                    <h2 class="mt-4 text-lg font-bold text-[#123B5D]">Aktivitas Anda akan muncul di sini</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-[#64748B]">Kirim penawaran bantuan atau pilih kebutuhan pendidikan untuk memulai kontribusi.</p>
                    <a href="{{ route('relawan.needs.index') }}" class="mt-5 inline-flex rounded-xl bg-[#14B8A6] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0D9488]">Jelajahi kebutuhan</a>
                </div>
            @endforelse

            @if ($activities->hasPages())
                <div class="mt-6">{{ $activities->links() }}</div>
            @endif
        </x-volunteer-layout>
    </body>
</html>
