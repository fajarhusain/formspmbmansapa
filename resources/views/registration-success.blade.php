<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Berhasil - {{ \App\Models\Setting::getValue('school_name') }}</title>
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

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.7;
        }
    }

    @keyframes confetti {
        0% {
            transform: translateY(-100px) rotate(0deg);
            opacity: 1;
        }

        100% {
            transform: translateY(500px) rotate(360deg);
            opacity: 0;
        }
    }

    .float-animation {
        animation: float 3s ease-in-out infinite;
    }

    .pulse-animation {
        animation: pulse 2s infinite;
    }

    .confetti {
        position: absolute;
        width: 6px;
        height: 6px;
        opacity: 0;
        animation: confetti 5s linear forwards;
    }

    /* Custom responsive utilities */
    @media (max-width: 640px) {
        .text-responsive-xl {
            font-size: 2rem;
        }

        .text-responsive-lg {
            font-size: 1.75rem;
        }

        .text-responsive-base {
            font-size: 0.875rem;
        }

        .px-responsive {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .py-responsive {
            padding-top: 1.5rem;
            padding-bottom: 1.5rem;
        }

        .space-y-responsive {
            margin-top: 1.5rem;
        }
    }
    </style>
</head>

<body
    class="bg-gradient-to-br from-blue-50 via-white to-green-50 font-sans antialiased min-h-screen flex flex-col overflow-x-hidden">

    <!-- Animated Background Elements (Mobile Optimized) -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute top-10 left-5 w-4 h-4 bg-blue-300 rounded-full opacity-20 float-animation hidden sm:block"
            style="animation-delay: 0s;"></div>
        <div class="absolute top-32 right-10 w-6 h-6 bg-green-300 rounded-full opacity-15 float-animation hidden sm:block"
            style="animation-delay: 1s;"></div>
        <div class="absolute bottom-40 left-1/4 w-3 h-3 bg-indigo-300 rounded-full opacity-25 float-animation hidden sm:block"
            style="animation-delay: 2s;"></div>
    </div>

    <!-- Confetti Effect (Limited for Mobile) -->
    <div id="confetti-container" class="fixed inset-0 pointer-events-none z-10"></div>

    <!-- Navigation -->
    <nav class="bg-white/95 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div class="relative">
                        <div
                            class="absolute -inset-2 bg-blue-100 rounded-full blur opacity-0 group-hover:opacity-100 transition duration-300">
                        </div>
                        <img src="{{ asset('images/' . \App\Models\Setting::getValue('app_logo', 'default.png')) }}"
                            class="relative h-12 w-12 rounded-full object-cover ring-4 ring-white" alt="Logo">
                    </div>
                    <div>
                        <div class="font-extrabold text-2xl gradient-text leading-tight">
                            {{ \App\Models\Setting::getValue('school_name') }}
                        </div>
                        <div class="text-xs text-gray-500 font-medium tracking-wide">
                            SPMB Online {{ \App\Models\Setting::getValue('academic_year') }}
                        </div>
                    </div>
                </div>
                <a href="{{ route('home') }}"
                    class="flex items-center gap-1 sm:gap-2 px-3 py-1.5 sm:px-4 sm:py-2 rounded-full bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-600 font-semibold text-xs sm:text-sm hover:shadow-md transition-all duration-300 group whitespace-nowrap">
                    <x-heroicon-o-arrow-left
                        class="w-3 h-3 sm:w-4 sm:h-4 group-hover:-translate-x-0.5 transition-transform" />
                    <span class="hidden xs:inline">Kembali</span>
                </a>
            </div>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-3 sm:p-4 z-20 relative">
        <div class="relative w-full max-w-2xl mx-2 sm:mx-auto">

            <!-- Floating Success Badge (Mobile Adjusted) -->
            <div class="absolute -top-2 sm:-top-4 left-1/2 transform -translate-x-1/2 z-10">
                <div
                    class="flex items-center gap-1 sm:gap-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white px-3 sm:px-6 py-1 sm:py-2 rounded-full shadow-xl text-xs sm:text-sm">
                    <div class="relative">
                        <div class="absolute inset-0 bg-white rounded-full animate-ping opacity-50"></div>
                        <x-heroicon-o-check-badge class="w-3 h-3 sm:w-5 sm:h-5 relative" />
                    </div>
                    <span class="font-bold truncate">SUKSES</span>
                </div>
            </div>

            <!-- Main Card -->
            <div
                class="bg-white rounded-2xl sm:rounded-3xl shadow-xl sm:shadow-2xl overflow-hidden border border-gray-100">

                <!-- Card Header -->
                <div class="relative overflow-hidden">
                    <!-- Background Pattern -->
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/5 via-blue-500/5 to-indigo-500/5">
                    </div>
                    <div
                        class="absolute top-0 right-0 w-20 h-20 sm:w-40 sm:h-40 bg-green-300 rounded-full -translate-y-10 sm:-translate-y-20 translate-x-10 sm:translate-x-20 opacity-10">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 w-20 h-20 sm:w-40 sm:h-40 bg-blue-300 rounded-full translate-y-10 sm:translate-y-20 -translate-x-10 sm:-translate-x-20 opacity-10">
                    </div>

                    <!-- Content -->
                    <div class="relative px-6 py-8 sm:p-8 text-center">
                        <!-- Success Icon -->
                        <div class="relative inline-block mb-4 sm:mb-6">
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-green-400 to-emerald-500 rounded-full blur-xl opacity-30">
                            </div>
                            <div
                                class="relative bg-gradient-to-br from-green-500 to-emerald-600 w-16 h-16 sm:w-24 sm:h-24 rounded-full flex items-center justify-center shadow-xl">
                                <x-heroicon-o-check-circle class="h-8 w-8 sm:h-12 sm:w-12 text-white" />
                            </div>
                            <div class="absolute -right-1 -top-1 sm:-right-2 sm:-top-2">
                                <div class="bg-yellow-400 text-white p-1 sm:p-2 rounded-full animate-bounce">
                                    <x-heroicon-o-sparkles class="w-3 h-3 sm:w-5 sm:h-5" />
                                </div>
                            </div>
                        </div>

                        <h1 class="text-2xl sm:text-4xl font-black text-gray-900 mb-2 sm:mb-3 leading-tight">
                            Pendaftaran
                            <span
                                class="block bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent text-responsive-xl">
                                Berhasil!
                            </span>
                        </h1>

                        <p class="text-gray-600 text-sm sm:text-lg max-w-md mx-auto mb-1 sm:mb-2">
                            Data Anda telah tercatat dengan aman.
                        </p>
                        <p class="text-xs sm:text-sm text-gray-500">
                            Tunggu informasi selanjutnya via email/SMS
                        </p>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="px-4 sm:px-8 py-6 sm:py-8 space-y-6 sm:space-y-8">

                    <!-- Registration Number -->
                    <div class="relative group">
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl sm:rounded-2xl blur opacity-20 group-hover:opacity-30 transition duration-300">
                        </div>
                        <div
                            class="relative bg-gradient-to-br from-blue-50 via-white to-indigo-50 rounded-xl sm:rounded-2xl p-4 sm:p-8 border-2 border-blue-100 text-center shadow-sm">
                            <div
                                class="inline-flex items-center gap-1 sm:gap-2 text-blue-600 font-semibold text-xs sm:text-sm uppercase tracking-wider mb-2 sm:mb-4">
                                <x-heroicon-o-ticket class="w-3 h-3 sm:w-5 sm:h-5" />
                                <span>Nomor Pendaftaran</span>
                            </div>

                            <div
                                class="bg-white rounded-lg sm:rounded-xl p-3 sm:p-6 shadow-inner border border-blue-100 mb-3 sm:mb-4">
                                <div
                                    class="font-mono text-2xl sm:text-4xl md:text-5xl font-black text-gray-900 tracking-wider select-all leading-none overflow-x-auto py-2">
                                    {{ $registrant->registration_number }}
                                </div>
                            </div>

                            <div
                                class="flex items-center justify-center gap-1 sm:gap-2 text-xs sm:text-sm text-blue-500">
                                <x-heroicon-o-information-circle class="w-3 h-3 sm:w-4 sm:h-4 flex-shrink-0" />
                                <span class="font-medium text-center text-responsive-base">Simpan untuk cek status
                                    kelulusan</span>
                            </div>
                        </div>
                    </div>

                    <!-- Registration Details -->
                    <div class="space-y-4 sm:space-y-6">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <div class="p-1.5 sm:p-2 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-lg">
                                <x-heroicon-o-user-circle class="w-4 h-4 sm:w-6 sm:h-6 text-blue-600" />
                            </div>
                            <h3 class="text-lg sm:text-xl font-bold text-gray-900">Detail Pendaftaran</h3>
                        </div>

                        <div class="grid grid-cols-1 gap-3 sm:gap-4">
                            <!-- Mobile Stacked Layout -->
                            <div class="space-y-3 sm:hidden">
                                <div
                                    class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-4 border border-gray-100">
                                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">
                                        Nama Lengkap
                                    </div>
                                    <div class="font-bold text-base text-gray-900 truncate">{{ $registrant->name }}
                                    </div>
                                </div>

                                <div
                                    class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-4 border border-gray-100">
                                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">
                                        Jurusan Dipilih
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <div class="p-1 bg-blue-100 rounded">
                                            <x-heroicon-o-academic-cap class="w-3 h-3 text-blue-600" />
                                        </div>
                                        <span
                                            class="font-bold text-base text-gray-900 truncate">{{ $registrant->major->name }}</span>
                                    </div>
                                </div>

                                <div
                                    class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-4 border border-gray-100">
                                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">
                                        Asal Sekolah
                                    </div>
                                    <div class="font-bold text-base text-gray-900 truncate">
                                        {{ $registrant->asal_sekolah }}</div>
                                </div>

                                <div
                                    class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-4 border border-gray-100">
                                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">
                                        Nilai Rata-rata
                                    </div>
                                    <div class="font-bold text-base text-gray-900">
                                        {{ number_format(($registrant->nilai_matematika + $registrant->nilai_bahasa_indonesia + $registrant->nilai_bahasa_inggris + $registrant->nilai_ipa) / 4, 2) }}
                                    </div>
                                </div>

                                <div
                                    class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-4 border border-gray-100">
                                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">
                                        Tanggal & Waktu
                                    </div>
                                    <div class="font-bold text-base text-gray-900">
                                        {{ $registrant->created_at->format('d M Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $registrant->created_at->format('H:i') }} WIB
                                    </div>
                                </div>

                                <div
                                    class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-4 border border-gray-100">
                                    <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">
                                        Status
                                    </div>
                                    <div
                                        class="inline-flex items-center gap-1 px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold">
                                        <div class="w-1.5 h-1.5 bg-yellow-500 rounded-full pulse-animation"></div>
                                        Menunggu Verifikasi
                                    </div>
                                </div>
                            </div>

                            <!-- Desktop Grid Layout -->
                            <div class="hidden sm:grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                                <!-- Left Column -->
                                <div class="space-y-4 sm:space-y-4">
                                    <div
                                        class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-5 border border-gray-100 hover:border-blue-200 transition">
                                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">
                                            Nama Lengkap
                                        </div>
                                        <div class="font-bold text-lg text-gray-900">{{ $registrant->name }}</div>
                                    </div>

                                    <div
                                        class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-5 border border-gray-100 hover:border-blue-200 transition">
                                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">
                                            Asal Sekolah
                                        </div>
                                        <div class="font-bold text-lg text-gray-900">{{ $registrant->asal_sekolah }}
                                        </div>
                                    </div>

                                    <div
                                        class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-5 border border-gray-100 hover:border-blue-200 transition">
                                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">
                                            Nilai Rata-rata
                                        </div>
                                        <div class="font-bold text-lg text-gray-900">
                                            {{ number_format(($registrant->nilai_matematika + $registrant->nilai_bahasa_indonesia + $registrant->nilai_bahasa_inggris + $registrant->nilai_ipa) / 4, 2) }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="space-y-4 sm:space-y-4">
                                    <div
                                        class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-5 border border-gray-100 hover:border-blue-200 transition">
                                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">
                                            Jurusan Dipilih
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <div class="p-1.5 bg-blue-100 rounded-lg">
                                                <x-heroicon-o-academic-cap class="w-4 h-4 text-blue-600" />
                                            </div>
                                            <span
                                                class="font-bold text-lg text-gray-900">{{ $registrant->major->name }}</span>
                                        </div>
                                    </div>

                                    <div
                                        class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-5 border border-gray-100 hover:border-blue-200 transition">
                                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">
                                            Tanggal & Waktu
                                        </div>
                                        <div class="font-bold text-lg text-gray-900">
                                            {{ $registrant->created_at->format('d F Y') }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ $registrant->created_at->format('H:i') }} WIB
                                        </div>
                                    </div>

                                    <div
                                        class="bg-gradient-to-r from-gray-50 to-white rounded-xl p-5 border border-gray-100 hover:border-blue-200 transition">
                                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">
                                            Status
                                        </div>
                                        <div
                                            class="inline-flex items-center gap-2 px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-bold">
                                            <div class="w-2 h-2 bg-yellow-500 rounded-full pulse-animation"></div>
                                            Menunggu Verifikasi
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons (Mobile Stacked) -->
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4 pt-6 sm:pt-8 border-t border-gray-100">
                        <a href="{{ route('registration.print', $registrant->registration_number) }}" target="_blank"
                            class="group relative overflow-hidden bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold py-3 sm:py-4 rounded-xl hover:shadow-xl transition-all duration-300 flex items-center justify-center gap-2 sm:gap-3 shadow-lg">
                            <!-- Button Shine Effect -->
                            <div
                                class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000">
                            </div>

                            <x-heroicon-o-printer
                                class="w-5 h-5 sm:w-6 sm:h-6 transform group-hover:scale-110 transition-transform" />
                            <span class="relative text-sm sm:text-base">Cetak Bukti Daftar</span>
                        </a>

                        <a href="{{ route('home') }}"
                            class="group bg-white border-2 border-gray-200 text-gray-700 font-bold py-3 sm:py-4 rounded-xl hover:bg-gray-50 hover:border-blue-300 hover:text-blue-700 transition-all duration-300 flex items-center justify-center gap-2 sm:gap-3 shadow-sm hover:shadow-md">
                            <x-heroicon-o-home
                                class="w-5 h-5 sm:w-6 sm:h-6 transform group-hover:scale-110 transition-transform" />
                            <span class="text-sm sm:text-base">Kembali ke Beranda</span>
                            <x-heroicon-o-arrow-right
                                class="w-4 h-4 sm:w-5 sm:h-5 opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all hidden sm:block" />
                        </a>
                    </div>

                    <!-- Next Steps (Mobile Scrollable) -->
                    <div
                        class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl sm:rounded-2xl p-4 sm:p-6 border border-green-100 mt-6 sm:mt-8">
                        <div class="flex items-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                            <div class="p-1.5 sm:p-2 bg-green-100 rounded-lg">
                                <x-heroicon-o-clipboard-document-check class="w-4 h-4 sm:w-6 sm:h-6 text-green-600" />
                            </div>
                            <h4 class="font-bold text-gray-900 text-base sm:text-lg">Proses Selanjutnya</h4>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-4 text-center overflow-x-auto">
                            <div
                                class="bg-white rounded-lg sm:rounded-xl p-3 sm:p-4 border border-green-100 min-w-[120px]">
                                <div class="text-xl sm:text-2xl font-black text-green-600 mb-1 sm:mb-2">1</div>
                                <div class="font-semibold text-gray-800 text-sm sm:text-base">Verifikasi Data</div>
                                <div class="text-xs sm:text-sm text-gray-600 mt-1">3-5 hari</div>
                            </div>

                            <div
                                class="bg-white rounded-lg sm:rounded-xl p-3 sm:p-4 border border-green-100 min-w-[120px]">
                                <div class="text-xl sm:text-2xl font-black text-green-600 mb-1 sm:mb-2">2</div>
                                <div class="font-semibold text-gray-800 text-sm sm:text-base">Tes Seleksi</div>
                                <div class="text-xs sm:text-sm text-gray-600 mt-1">Akan diinfo</div>
                            </div>

                            <div
                                class="bg-white rounded-lg sm:rounded-xl p-3 sm:p-4 border border-green-100 min-w-[120px]">
                                <div class="text-xl sm:text-2xl font-black text-green-600 mb-1 sm:mb-2">3</div>
                                <div class="font-semibold text-gray-800 text-sm sm:text-base">Pengumuman</div>
                                <div class="text-xs sm:text-sm text-gray-600 mt-1">Email/SMS</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 py-6 sm:py-8 mt-8 sm:mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex flex-col items-center gap-1 sm:gap-2">
                <div
                    class="text-base sm:text-lg font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                    {{ \App\Models\Setting::getValue('school_name') }}
                </div>
                <p class="text-xs sm:text-sm text-gray-500">SPMB {{ \App\Models\Setting::getValue('academic_year') }}
                </p>
                <p class="text-[10px] sm:text-xs text-gray-400 mt-1 sm:mt-2">&copy; {{ date('Y') }}. Hak cipta
                    dilindungi.</p>
            </div>
        </div>
    </footer>

    <!-- Confetti Script (Mobile Optimized) -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('confetti-container');
        const colors = ['#3B82F6', '#10B981', '#8B5CF6', '#F59E0B', '#EF4444'];
        const isMobile = window.innerWidth < 640;
        const confettiCount = isMobile ? 20 : 50; // Less confetti on mobile

        for (let i = 0; i < confettiCount; i++) {
            const confetti = document.createElement('div');
            confetti.className = 'confetti';
            confetti.style.left = Math.random() * 100 + 'vw';
            confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
            confetti.style.width = (Math.random() * (isMobile ? 4 : 10) + (isMobile ? 3 : 5)) + 'px';
            confetti.style.height = confetti.style.width;
            confetti.style.borderRadius = Math.random() > 0.5 ? '50%' : '0';
            confetti.style.animationDelay = Math.random() * 5 + 's';
            confetti.style.animationDuration = (Math.random() * 3 + 3) + 's';
            container.appendChild(confetti);
        }

        // Remove confetti after animation
        setTimeout(() => {
            const confettiElements = document.querySelectorAll('.confetti');
            confettiElements.forEach(el => el.remove());
        }, 8000);
    });

    // Handle orientation change
    window.addEventListener('orientationchange', function() {
        // Force repaint for mobile
        setTimeout(() => {
            window.scrollTo(0, 0);
        }, 100);
    });
    </script>

</body>

</html>