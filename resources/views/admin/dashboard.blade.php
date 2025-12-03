@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<!-- ====== Top Stats (4 Cards) ====== -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    @php
    $cards = [
    ['icon' => 'users', 'count' => $stats['total'], 'label' => 'Total Pendaftar', 'bg' => 'blue'],
    ['icon' => 'clock', 'count' => $stats['pending'], 'label' => 'Menunggu Verifikasi', 'bg' => 'yellow'],
    ['icon' => 'check-circle', 'count' => $stats['accepted'], 'label' => 'Diterima', 'bg' => 'green'],
    ['icon' => 'x-circle', 'count' => $stats['rejected'], 'label' => 'Ditolak', 'bg' => 'red'],
    ];
    @endphp

    @foreach ($cards as $c)
    <div
        class="bg-white rounded-2xl shadow-md p-6 flex items-center transform hover:scale-[1.02] transition-all duration-300">
        <div class="p-3 rounded-xl bg-{{ $c['bg'] }}-100 text-{{ $c['bg'] }}-600 mr-4">
            <x-dynamic-component :component="'heroicon-o-'.$c['icon']" class="w-8 h-8" />
        </div>
        <div>
            <div class="text-3xl font-extrabold text-gray-800 tracking-tight">{{ $c['count'] }}</div>
            <div class="text-sm text-gray-500 font-medium">{{ $c['label'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<!-- ====== Action Buttons ====== -->
<div class="flex flex-wrap gap-4 mb-8">

    <a href="{{ route('admin.registrants.index') }}"
        class="flex items-center bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-full font-semibold shadow-md transition">
        <x-heroicon-o-check class="w-5 h-5 mr-2" />
        Verifikasi Pendaftar
    </a>

    <a href="{{ route('admin.registrants.index') }}"
        class="flex items-center bg-white hover:bg-gray-50 text-blue-600 border border-blue-300 px-6 py-3 rounded-full font-semibold shadow-md transition">
        <x-heroicon-o-user-group class="w-5 h-5 mr-2" />
        Lihat Semua Pendaftar
    </a>

    <a href="{{ route('admin.announcements.index') }}"
        class="flex items-center bg-white hover:bg-gray-50 text-blue-600 border border-blue-300 px-6 py-3 rounded-full font-semibold shadow-md transition">
        <x-heroicon-o-megaphone class="w-5 h-5 mr-2" />
        Kelola Pengumuman
    </a>

</div>

<!-- ====== Bottom Section (Tables) ====== -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

    <!-- Latest Registrants -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="p-4 border-b bg-gray-50 flex items-center">
            <x-heroicon-o-user-plus class="w-5 h-5 mr-2 text-gray-500" />
            <h3 class="font-bold text-gray-800 text-lg">Pendaftar Terbaru</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="p-3 text-sm font-semibold">Nama</th>
                        <th class="p-3 text-sm font-semibold">Jalur</th>
                        <th class="p-3 text-sm font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($latestRegistrants as $reg)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-3">
                            <div class="font-bold text-gray-800">{{ $reg->name }}</div>
                            <div class="text-xs text-gray-500">{{ $reg->registration_number }}</div>
                        </td>
                        <td class="p-3 text-sm text-gray-600">{{ $reg->major->name }}</td>
                        <td class="p-3">
                            <span
                                class="px-2 py-1 rounded-full text-xs font-bold bg-{{ $reg->status->color() }}-100 text-{{ $reg->status->color() }}-700">
                                {{ $reg->status->label() }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-4 text-center text-gray-500 text-sm">Belum ada pendaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Major Stats -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
        <div class="p-4 border-b bg-gray-50 flex items-center">
            <x-heroicon-o-chart-pie class="w-5 h-5 mr-2 text-gray-500" />
            <h3 class="font-bold text-gray-800 text-lg">Statistik Per Jalur</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="p-3 text-sm font-semibold">Jalur</th>
                        <th class="p-3 text-sm font-semibold text-right">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($majorStats as $major)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-3 text-sm text-gray-700">{{ $major->name }}</td>
                        <td class="p-3 text-sm font-bold text-blue-600 text-right">{{ $major->registrants_count }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection