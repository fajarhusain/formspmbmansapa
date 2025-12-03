<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Status Pendaftaran - {{ \App\Models\Setting::getValue('school_name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    @keyframes float {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-5px);
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.7;
        }
    }

    .float-animation {
        animation: float 3s ease-in-out infinite;
    }

    .pulse-animation {
        animation: pulse 2s infinite;
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.5s ease-out;
    }
    </style>
</head>

<body class="bg-gradient-to-br from-blue-50 via-white to-gray-50 font-sans antialiased min-h-screen flex flex-col">

    <!-- Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute top-10 left-5 w-4 h-4 bg-blue-300 rounded-full opacity-20 float-animation"
            style="animation-delay: 0s;"></div>
        <div class="absolute bottom-40 right-10 w-6 h-6 bg-indigo-300 rounded-full opacity-15 float-animation"
            style="animation-delay: 1s;"></div>
    </div>

    <!-- Navigation -->
    <nav x-data="{ open: false }" class="bg-white/95 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">

                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="absolute -inset-1 bg-blue-100 rounded-full blur opacity-50"></div>
                        <img src="{{ asset('images/' . \App\Models\Setting::getValue('app_logo', 'default.png')) }}"
                            class="relative h-10 w-10 rounded-full object-cover ring-2 ring-white" alt="Logo">
                    </div>
                    <div>
                        <div
                            class="font-bold text-lg bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent leading-tight">
                            {{ \App\Models\Setting::getValue('school_name') }}
                        </div>
                        <div class="text-xs text-gray-500">
                            SPMB Online {{ \App\Models\Setting::getValue('academic_year') }}
                        </div>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-4">
                    <a href="{{ route('home') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-300 group">
                        <div class="p-1.5 bg-blue-100 rounded-full group-hover:bg-blue-200 transition">
                            <x-heroicon-o-home class="w-4 h-4" />
                        </div>
                        Beranda
                    </a>
                    <!-- <a href="{{ route('login') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-300 group">
                        <div class="p-1.5 bg-blue-100 rounded-full group-hover:bg-blue-200 transition">
                            <x-heroicon-o-lock-closed class="w-4 h-4" />
                        </div>
                        Admin Login
                    </a> -->
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button @click="open = !open"
                        class="p-2 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100 transition">
                        <template x-if="!open">
                            <x-heroicon-o-bars-3 class="w-6 h-6" />
                        </template>
                        <template x-if="open">
                            <x-heroicon-o-x-mark class="w-6 h-6" />
                        </template>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" x-transition class="md:hidden bg-white border-t shadow-lg">
            <div class="px-4 py-4 space-y-3">
                <a href="{{ route('home') }}"
                    class="flex items-center gap-3 p-3 rounded-xl hover:bg-blue-50 transition">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <x-heroicon-o-home class="w-5 h-5 text-blue-600" />
                    </div>
                    <div>
                        <div class="font-semibold text-gray-800">Beranda</div>
                        <div class="text-sm text-gray-500">Kembali ke halaman utama</div>
                    </div>
                </a>

                <a href="{{ route('login') }}"
                    class="flex items-center gap-3 p-3 rounded-xl hover:bg-blue-50 transition">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <x-heroicon-o-lock-closed class="w-5 h-5 text-blue-600" />
                    </div>
                    <div>
                        <div class="font-semibold text-gray-800">Admin Login</div>
                        <div class="text-sm text-gray-500">Login untuk administrator</div>
                    </div>
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow flex flex-col items-center justify-center p-4 sm:p-6 relative z-10">

        <!-- Main Container -->
        <div class="w-full max-w-4xl mx-auto">
            <!-- Header Section -->
            <div class="text-center mb-8 sm:mb-12">
                <div
                    class="inline-flex items-center gap-2 text-blue-600 font-semibold text-sm uppercase tracking-wider mb-3">
                    <x-heroicon-o-magnifying-glass class="w-5 h-5" />
                    Tracking Pendaftaran
                </div>
                <h1 class="text-3xl sm:text-4xl font-black text-gray-900 mb-3">
                    Cek Status
                    <span class="block bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                        Pendaftaran Anda
                    </span>
                </h1>
                <p class="text-gray-600 max-w-2xl mx-auto text-sm sm:text-base">
                    Masukkan nomor pendaftaran dan tanggal lahir untuk melihat status terkini
                </p>
            </div>

            <div class="flex flex-col lg:flex-row gap-6 sm:gap-8 items-start justify-center">
                <!-- Form Card -->
                <div class="w-full lg:w-1/2">
                    <div class="card-hover bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-white/20 rounded-xl">
                                    <x-heroicon-o-magnifying-glass class="w-6 h-6 text-white" />
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-white">Cek Status Pendaftaran</h2>
                                    <p class="text-blue-100 text-sm">Verifikasi data Anda</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 sm:p-8">
                            <form action="{{ route('registration.check-status') }}" method="POST">
                                @csrf

                                @if(session('error'))
                                <div
                                    class="mb-6 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 rounded-r-lg p-4 shadow-sm">
                                    <div class="flex items-start gap-3">
                                        <div class="p-1.5 bg-red-500 rounded-lg flex-shrink-0">
                                            <x-heroicon-o-exclamation-circle class="w-5 h-5 text-white" />
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="font-bold text-red-800 mb-1">Terjadi Kesalahan</h3>
                                            <p class="text-red-700 text-sm">{{ session('error') }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <div class="space-y-6">
                                    <!-- Registration Number -->
                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            Nomor Pendaftaran
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <x-heroicon-o-ticket class="w-5 h-5 text-gray-400" />
                                            </div>
                                            <input type="text" name="registration_number"
                                                value="{{ old('registration_number') }}" required
                                                placeholder="Contoh: SPMB2025ABCDE"
                                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition uppercase">
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">*Terdapat di bukti pendaftaran Anda</p>
                                    </div>

                                    <!-- Birth Date -->
                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            Tanggal Lahir
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <x-heroicon-o-calendar class="w-5 h-5 text-gray-400" />
                                            </div>
                                            <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                                                required
                                                class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">*Digunakan untuk verifikasi keamanan</p>
                                    </div>

                                    <!-- Submit Button -->
                                    <button type="submit"
                                        class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-3.5 rounded-xl hover:shadow-xl transition-all duration-300 hover:-translate-y-1 shadow-lg flex items-center justify-center gap-2 group">
                                        <x-heroicon-o-magnifying-glass
                                            class="w-5 h-5 transform group-hover:scale-110 transition-transform" />
                                        <span>Cek Status Sekarang</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Result Card (Conditional) -->
                @if(isset($registrant))
                <div class="w-full lg:w-1/2 animate-fade-in-up">
                    <div class="card-hover bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                        <!-- Status Header -->
                        <div
                            class="bg-gradient-to-r from-{{ $registrant->status->color() }}-500 to-{{ $registrant->status->color() }}-600 px-6 py-5">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-white/20 rounded-xl">
                                        @switch($registrant->status->value)
                                        @case('pending')
                                        <x-heroicon-o-clock class="w-6 h-6 text-white" />
                                        @break
                                        @case('approved')
                                        <x-heroicon-o-check-circle class="w-6 h-6 text-white" />
                                        @break
                                        @case('rejected')
                                        <x-heroicon-o-x-circle class="w-6 h-6 text-white" />
                                        @break
                                        @default
                                        <x-heroicon-o-question-mark-circle class="w-6 h-6 text-white" />
                                        @endswitch
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-white">Status Pendaftaran</h2>
                                        <div class="flex items-center gap-2 mt-1">
                                            @if($registrant->status->value === 'pending')
                                            <div class="w-2 h-2 bg-yellow-400 rounded-full pulse-animation"></div>
                                            @elseif($registrant->status->value === 'approved')
                                            <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                                            @else
                                            <div class="w-2 h-2 bg-red-400 rounded-full"></div>
                                            @endif
                                            <p class="text-{{ $registrant->status->color() }}-100 text-sm">
                                                {{ $registrant->status->label() }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Registrant Info -->
                        <div class="p-6 sm:p-8">
                            <!-- Profile -->
                            <div class="text-center mb-6">
                                <div
                                    class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full mb-4">
                                    <x-heroicon-o-user class="w-8 h-8 text-white" />
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-1">{{ $registrant->name }}</h3>
                                <div
                                    class="font-mono text-blue-600 bg-blue-50 px-3 py-1 rounded-full text-sm inline-block">
                                    {{ $registrant->registration_number }}
                                </div>
                            </div>

                            <!-- Details -->
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="bg-gray-50 rounded-xl p-4">
                                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">
                                            Jalur Pilihan
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <div class="p-1 bg-blue-100 rounded">
                                                <x-heroicon-o-academic-cap class="w-4 h-4 text-blue-600" />
                                            </div>
                                            <span class="font-bold text-gray-900">{{ $registrant->major->name }}</span>
                                        </div>
                                    </div>

                                    <div class="bg-gray-50 rounded-xl p-4">
                                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">
                                            Tanggal Daftar
                                        </div>
                                        <div class="font-bold text-gray-900">
                                            {{ $registrant->created_at->format('d F Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $registrant->created_at->format('H:i') }}
                                            WIB</div>
                                    </div>
                                </div>

                                <!-- Admin Note -->
                                @if($registrant->admin_note)
                                <div
                                    class="mt-4 bg-gradient-to-r from-yellow-50 to-amber-50 border border-yellow-200 rounded-xl p-4">
                                    <div class="flex items-start gap-3">
                                        <div class="p-1.5 bg-yellow-100 rounded-lg flex-shrink-0">
                                            <x-heroicon-o-information-circle class="w-5 h-5 text-yellow-600" />
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-bold text-yellow-800 mb-1">Catatan Panitia</h4>
                                            <p class="text-gray-700">{{ $registrant->admin_note }}</p>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Next Steps -->
                                <div class="mt-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4">
                                    <h4 class="text-sm font-bold text-blue-800 mb-2">Langkah Selanjutnya:</h4>
                                    <ul class="space-y-2">
                                        @switch($registrant->status->value)
                                        @case('pending')
                                        <li class="flex items-center gap-2 text-sm text-blue-700">
                                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                            <span>Tunggu verifikasi admin (1-3 hari kerja)</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-sm text-blue-700">
                                            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                            <span>Periksa email secara berkala</span>
                                        </li>
                                        @break
                                        @case('approved')
                                        <li class="flex items-center gap-2 text-sm text-green-700">
                                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                            <span>Anda telah lolos seleksi administrasi</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-sm text-green-700">
                                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                            <span>Tunggu jadwal tes selanjutnya</span>
                                        </li>
                                        @break
                                        @case('rejected')
                                        <li class="flex items-center gap-2 text-sm text-red-700">
                                            <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                            <span>Pendaftaran tidak dapat dilanjutkan</span>
                                        </li>
                                        <li class="flex items-center gap-2 text-sm text-red-700">
                                            <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                            <span>Hubungi admin untuk informasi lebih lanjut</span>
                                        </li>
                                        @break
                                        @endswitch
                                    </ul>
                                </div>
                            </div>

                            <!-- Action Button -->
                            <div class="mt-8 pt-6 border-t border-gray-100">
                                <a href="{{ route('registration.print', $registrant->registration_number) }}"
                                    target="_blank"
                                    class="block w-full bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-600 font-bold py-3 rounded-xl hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 flex items-center justify-center gap-2 border border-blue-200">
                                    <x-heroicon-o-printer class="w-5 h-5" />
                                    Cetak Ulang Bukti Pendaftaran
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <!-- Info Panel when no result -->
                <div class="w-full lg:w-1/2 hidden lg:block">
                    <div
                        class="card-hover bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden h-full">
                        <div
                            class="bg-gradient-to-r from-gray-50 to-blue-50 p-8 h-full flex flex-col items-center justify-center text-center">
                            <div
                                class="w-20 h-20 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-full flex items-center justify-center mb-6">
                                <x-heroicon-o-information-circle class="w-10 h-10 text-blue-600" />
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-3">Informasi Status</h3>
                            <div class="space-y-4 text-gray-600">
                                <div class="flex items-center gap-3">
                                    <div class="p-1.5 bg-blue-100 rounded">
                                        <x-heroicon-o-question-mark-circle class="w-5 h-5 text-blue-600" />
                                    </div>
                                    <div class="text-left">
                                        <div class="font-semibold text-gray-800">Bagaimana cara cek?</div>
                                        <div class="text-sm">Masukkan nomor pendaftaran dan tanggal lahir</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="p-1.5 bg-green-100 rounded">
                                        <x-heroicon-o-clock class="w-5 h-5 text-green-600" />
                                    </div>
                                    <div class="text-left">
                                        <div class="font-semibold text-gray-800">Waktu Verifikasi</div>
                                        <div class="text-sm">1-3 hari kerja setelah pendaftaran</div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="p-1.5 bg-yellow-100 rounded">
                                        <x-heroicon-o-envelope class="w-5 h-5 text-yellow-600" />
                                    </div>
                                    <div class="text-left">
                                        <div class="font-semibold text-gray-800">Notifikasi</div>
                                        <div class="text-sm">Status akan dikirim via email/SMS</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- FAQ Section -->
            <div class="mt-8 sm:mt-12">
                <div class="text-center mb-6">
                    <h3 class="text-xl font-bold text-gray-900">Pertanyaan Umum</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white rounded-xl p-5 border border-gray-100">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <x-heroicon-o-question-mark-circle class="w-5 h-5 text-blue-600" />
                            </div>
                            <div class="font-semibold text-gray-800">Nomor hilang?</div>
                        </div>
                        <p class="text-sm text-gray-600">Hubungi panitia via email/WA yang tertera di beranda.</p>
                    </div>

                    <div class="bg-white rounded-xl p-5 border border-gray-100">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="p-2 bg-green-100 rounded-lg">
                                <x-heroicon-o-clock class="w-5 h-5 text-green-600" />
                            </div>
                            <div class="font-semibold text-gray-800">Verifikasi lama?</div>
                        </div>
                        <p class="text-sm text-gray-600">Proses verifikasi membutuhkan waktu 1-3 hari kerja.</p>
                    </div>

                    <div class="bg-white rounded-xl p-5 border border-gray-100">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="p-2 bg-yellow-100 rounded-lg">
                                <x-heroicon-o-shield-exclamation class="w-5 h-5 text-yellow-600" />
                            </div>
                            <div class="font-semibold text-gray-800">Data salah?</div>
                        </div>
                        <p class="text-sm text-gray-600">Hubungi admin untuk perbaikan data pendaftaran.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-br from-gray-900 to-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <img src="{{ asset('images/' . \App\Models\Setting::getValue('app_logo', 'default.png')) }}"
                            class="h-12 w-12 rounded-full object-cover ring-2 ring-white/20" alt="Logo">
                        <div>
                            <div class="font-extrabold text-xl">{{ \App\Models\Setting::getValue('school_name') }}</div>
                            <div class="text-sm text-gray-400">SPMB Online</div>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm">
                        Membentuk generasi unggul melalui pendidikan berkualitas.
                    </p>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-6">Kontak</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-center gap-3">
                            <x-heroicon-o-phone class="w-5 h-5" />
                            <span>021-12345678</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <x-heroicon-o-envelope class="w-5 h-5" />
                            <span>info@sekolah.ac.id</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <x-heroicon-o-map-pin class="w-5 h-5" />
                            <span>Jl. Pendidikan No. 123</span>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-6">Link Cepat</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Cek Status</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Pengumuman</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Program Studi</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">FAQ</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-6">Social Media</h4>
                    <div class="flex gap-4">
                        <a href="#" class="p-2 bg-gray-800 rounded-lg hover:bg-blue-600 transition">
                            <x-heroicon-o-chat-bubble-left-right class="w-6 h-6" />
                        </a>
                        <a href="#" class="p-2 bg-gray-800 rounded-lg hover:bg-blue-400 transition">
                            <x-heroicon-o-envelope class="w-6 h-6" />
                        </a>
                        <a href="#" class="p-2 bg-gray-800 rounded-lg hover:bg-green-500 transition">
                            <x-heroicon-o-phone class="w-6 h-6" />
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center">
                <p class="text-gray-400">
                    &copy; {{ date('Y') }} {{ \App\Models\Setting::getValue('school_name') }}.
                    <span class="text-blue-400">All Rights Reserved.</span>
                </p>
                <p class="text-sm text-gray-500 mt-2">
                    Sistem Penerimaan Murid Baru {{ \App\Models\Setting::getValue('academic_year') }}
                </p>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
        class="fixed bottom-8 right-8 p-3 bg-blue-600 text-white rounded-full shadow-lg hover:shadow-xl hover:bg-blue-700 transition-all duration-300 hover:-translate-y-1 z-40">
        <x-heroicon-o-chevron-up class="w-6 h-6" />
    </button>

</body>

</html>