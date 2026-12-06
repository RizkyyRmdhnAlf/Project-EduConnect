@props([
    'active' => 'laporan',
    'studentActive' => 'dashboard',
    'studentTitle' => 'Ringkasan',
    'mainClass' => 'mx-auto max-w-5xl px-6 py-10',
])

@if (auth()->check() && auth()->user()->hasRole('pelajar'))
    <x-student-layout :active="$studentActive" :title="$studentTitle">
        {{ $slot }}
    </x-student-layout>
@elseif (auth()->check() && auth()->user()->hasRole('pengelola'))
    <x-manager-layout :active="$studentActive" :title="$studentTitle">
        {{ $slot }}
    </x-manager-layout>
@else
    <x-navbar :active="$active" />

    <main class="{{ $mainClass }}">
        {{ $slot }}
    </main>

    <x-footer />
@endif
