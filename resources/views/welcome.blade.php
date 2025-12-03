<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ \App\Models\Setting::getValue('school_name') }} - SPMB</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    @keyframes float {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    @keyframes shimmer {
        0% {
            background-position: -1000px 0;
        }

        100% {
            background-position: 1000px 0;
        }
    }

    .float-animation {
        animation: float 3s ease-in-out infinite;
    }

    .gradient-text {
        background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .shimmer-button {
        background: linear-gradient(90deg, #1e40af 0%, #3b82f6 50%, #1e40af 100%);
        background-size: 200% 100%;
        animation: shimmer 3s infinite linear;
    }

    .glass-effect {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .card-hover {
        transition: all 0.3s ease;
    }

    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .counter-item {
        position: relative;
    }

    .counter-item:before {
        content: '';
        position: absolute;
        top: 50%;
        right: 0;
        transform: translateY(-50%);
        width: 1px;
        height: 40px;
        background: rgba(59, 130, 246, 0.2);
    }

    .counter-item:last-child:before {
        display: none;
    }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 to-blue-50 text-gray-800 font-sans antialiased">
    <!-- Floating Particles Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute top-20 left-10 w-4 h-4 bg-blue-400 rounded-full opacity-20 float-animation"
            style="animation-delay: 0s;"></div>
        <div class="absolute top-40 right-20 w-6 h-6 bg-indigo-300 rounded-full opacity-10 float-animation"
            style="animation-delay: 1s;"></div>
        <div class="absolute bottom-40 left-1/4 w-3 h-3 bg-blue-300 rounded-full opacity-15 float-animation"
            style="animation-delay: 2s;"></div>
        <div class="absolute bottom-60 right-1/3 w-5 h-5 bg-indigo-400 rounded-full opacity-10 float-animation"
            style="animation-delay: 0.5s;"></div>
    </div>

    <!-- Navigation -->
    <nav x-data="{ open: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 10"
        :class="{ 'bg-white/90 backdrop-blur-md shadow-lg': scrolled, 'bg-white': !scrolled }"
        class="sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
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

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('registration.check-status.form') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-300 group">
                        <div class="p-1.5 bg-blue-100 rounded-full group-hover:bg-blue-200 transition">
                            <x-heroicon-o-magnifying-glass class="w-4 h-4" />
                        </div>
                        Cek Status
                    </a>

                    <!-- <a href="{{ route('login') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold text-gray-600 hover:text-blue-600 hover:bg-blue-50 transition-all duration-300 group">
                        <div class="p-1.5 bg-blue-100 rounded-full group-hover:bg-blue-200 transition">
                            <x-heroicon-o-lock-closed class="w-4 h-4" />
                        </div>
                        Admin Panel
                    </a> -->

                    @if($isOpen)
                    <a href="#register"
                        class="shimmer-button flex items-center gap-2 px-6 py-3 rounded-full text-sm font-bold text-white shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5">
                        <x-heroicon-o-rocket-launch class="w-5 h-5" />
                        Daftar Sekarang
                    </a>
                    @endif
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
            <div class="px-4 py-6 space-y-4">
                <a href="{{ route('registration.check-status.form') }}"
                    class="flex items-center gap-3 p-3 rounded-xl hover:bg-blue-50 transition">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <x-heroicon-o-magnifying-glass class="w-5 h-5 text-blue-600" />
                    </div>
                    <div>
                        <div class="font-semibold text-gray-800">Cek Status</div>
                        <div class="text-sm text-gray-500">Lihat progress pendaftaran</div>
                    </div>
                </a>

                <a href="{{ route('login') }}"
                    class="flex items-center gap-3 p-3 rounded-xl hover:bg-blue-50 transition">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <x-heroicon-o-lock-closed class="w-5 h-5 text-blue-600" />
                    </div>
                    <div>
                        <div class="font-semibold text-gray-800">Admin Panel</div>
                        <div class="text-sm text-gray-500">Login untuk admin</div>
                    </div>
                </a>

                @if($isOpen)
                <a href="#register"
                    class="block bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-center font-bold py-4 rounded-xl shadow-lg hover:shadow-xl transition">
                    Daftar Sekarang
                </a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative overflow-hidden">
        <!-- Background Gradient -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700"></div>

        <!-- Animated Background - Option 1 (Base64 encoded) -->
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-br from-white/5 via-transparent to-transparent"></div>
        </div>

        <!-- Animated Background - Option 2 (CSS pattern) -->
        <div class="absolute inset-0 overflow-hidden">
            <div
                class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(255,255,255,0.1)_0%,transparent_50%)]">
            </div>
            <div
                class="absolute inset-0 bg-[radial-gradient(circle_at_80%_80%,rgba(255,255,255,0.05)_0%,transparent_50%)]">
            </div>
        </div>

        <!-- Animated Background - Option 3 (Grid pattern) -->
        <div class="absolute inset-0" style="background-image: 
    radial-gradient(circle at 25% 25%, rgba(255, 255, 255, 0.1) 2px, transparent 2px),
    radial-gradient(circle at 75% 75%, rgba(255, 255, 255, 0.1) 2px, transparent 2px);
    background-size: 60px 60px;">
        </div>

        <div class="relative max-w-7xl mx-auto px-4 py-24 sm:px-6 lg:px-8 text-center">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 glass-effect px-6 py-2 rounded-full mb-8">
                <x-heroicon-o-sparkles class="w-5 h-5 text-yellow-300" />
                <span class="font-semibold">SPMB Online {{ \App\Models\Setting::getValue('academic_year') }}</span>
            </div>

            <!-- Main Title -->
            <h1 class="text-5xl md:text-7xl font-black text-white mb-6 leading-tight">
                Wujudkan Impian
                <span class="block text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-blue-200">
                    Bersama Kami
                </span>
            </h1>

            <p class="text-xl text-blue-100 mb-12 max-w-3xl mx-auto leading-relaxed">
                {{ \App\Models\Setting::getValue('school_name') }} membuka kesempatan bagi generasi
                terbaik untuk bergabung dalam program pendidikan berkualitas.
            </p>

            <!-- Status Badge & CTA -->
            <div class="flex flex-col items-center gap-8">
                @if($isOpen)
                <div
                    class="inline-flex items-center gap-3 bg-gradient-to-r from-green-500 to-emerald-500 text-white px-8 py-4 rounded-full font-bold shadow-2xl animate-pulse">
                    <div class="relative">
                        <div class="absolute inset-0 bg-white rounded-full animate-ping opacity-50"></div>
                        <x-heroicon-o-check-circle class="w-7 h-7 relative" />
                    </div>
                    Pendaftaran Dibuka - Segera Daftar!
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#register"
                        class="group bg-white text-blue-900 px-10 py-4 rounded-xl font-bold text-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 flex items-center justify-center gap-3 shadow-xl">
                        <span>Daftar Sekarang</span>
                        <x-heroicon-o-arrow-right
                            class="w-5 h-5 transform group-hover:translate-x-2 transition-transform" />
                    </a>
                    <a href="#programs"
                        class="group border-2 border-white text-white px-10 py-4 rounded-xl font-bold text-lg hover:bg-white/10 transition-all duration-300 flex items-center justify-center gap-3">
                        <x-heroicon-o-academic-cap class="w-5 h-5" />
                        <span>Lihat Program</span>
                    </a>
                </div>
                @else
                <div
                    class="inline-flex items-center gap-3 bg-gradient-to-r from-red-500 to-pink-500 text-white px-8 py-4 rounded-full font-bold shadow-2xl">
                    <x-heroicon-o-x-circle class="w-7 h-7" />
                    Pendaftaran Telah Ditutup
                </div>
                @endif
            </div>

            <!-- Stats -->
            <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto">
                @foreach($majors as $index => $major)
                <div class="counter-item text-center">
                    <div class="text-4xl font-black text-white" x-data="{ count: 0 }" x-init="count = {{ $major->quota - $major->registrants_count }};
                                 $watch('count', value => {
                                     const increment = value / 50;
                                     const handle = setInterval(() => {
                                         if (count < value) {
                                             count += increment;
                                             if (count >= value) {
                                                 count = value;
                                                 clearInterval(handle);
                                             }
                                         }
                                     }, 20);
                                 });" x-text="Math.floor(count)">{{ $major->quota - $major->registrants_count }}</div>
                    <div class="text-sm text-blue-200 font-medium">Kuota {{ $major->name }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Announcements Section -->
    @if($announcements->count() > 0)
    <div class="relative max-w-7xl mx-auto px-4 py-20 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <div
                class="inline-flex items-center gap-2 text-blue-600 font-semibold text-sm uppercase tracking-wider mb-3">
                <x-heroicon-o-megaphone class="w-5 h-5" />
                Informasi Terkini
            </div>
            <h2 class="text-4xl font-black text-gray-900 mb-4">Pengumuman & Berita</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Informasi terkini seputar proses seleksi dan berita sekolah</p>
        </div>

        <div class="grid gap-8 md:grid-cols-3">
            @foreach($announcements as $news)
            <div class="card-hover group bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                <!-- Date Badge -->
                <div class="absolute top-4 left-4 z-10">
                    <div class="bg-white/90 backdrop-blur-sm px-4 py-2 rounded-full shadow-sm">
                        <div class="flex items-center gap-2 text-sm font-semibold text-gray-700">
                            <x-heroicon-o-calendar class="w-4 h-4" />
                            {{ $news->published_at->format('d M Y') }}
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-8">
                    <h3 class="font-bold text-xl mb-4 group-hover:text-blue-600 transition">
                        <a href="{{ route('announcement.show', $news->id) }}" class="hover:underline">
                            {{ $news->title }}
                        </a>
                    </h3>
                    <p class="text-gray-600 mb-6 line-clamp-3">
                        {{ $news->content }}
                    </p>

                    <div class="flex items-center justify-between">
                        <a href="{{ route('announcement.show', $news->id) }}"
                            class="inline-flex items-center gap-2 text-blue-600 font-semibold hover:gap-3 transition-all group">
                            Baca Selengkapnya
                            <x-heroicon-o-arrow-right
                                class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" />
                        </a>

                        <div class="p-2 bg-blue-50 rounded-lg group-hover:bg-blue-100 transition">
                            <x-heroicon-o-document-text class="w-5 h-5 text-blue-600" />
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- View All -->
        <div class="text-center mt-12">
            <a href="#"
                class="inline-flex items-center gap-2 px-6 py-3 rounded-full border-2 border-blue-600 text-blue-600 font-semibold hover:bg-blue-600 hover:text-white transition-all duration-300">
                Lihat Semua Pengumuman
                <x-heroicon-o-chevron-right class="w-5 h-5" />
            </a>
        </div>
    </div>
    @endif

    <!-- Programs Section -->
    <div id="programs" class="bg-gradient-to-b from-white to-blue-50 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div
                    class="inline-flex items-center gap-2 text-blue-600 font-semibold text-sm uppercase tracking-wider mb-3">
                    <x-heroicon-o-sparkles class="w-5 h-5" />
                    Program Unggulan
                </div>
                <h2 class="text-4xl font-black text-gray-900 mb-4">Pilihan Jalur</h2>
                <p class="text-gray-600 max-w-2xl mx-auto">Pilih program Jalur yang sesuai dengan minat Anda
                </p>
            </div>

            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4 justify-items-center">
                @foreach($majors as $major)
                <div
                    class="card-hover group relative bg-white rounded-2xl shadow-lg p-8 border border-gray-100 overflow-hidden w-full max-w-sm mx-auto">
                    <!-- Corner Decoration -->
                    <div
                        class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-blue-50 to-transparent rounded-bl-full">
                    </div>

                    <!-- Icon -->
                    <div
                        class="relative w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-6 mx-auto group-hover:scale-110 transition-transform duration-300">
                        <x-heroicon-o-academic-cap class="w-8 h-8 text-white" />
                        <div
                            class="absolute -inset-4 bg-blue-500/20 rounded-full blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="text-center">
                        <h3 class="font-bold text-xl text-gray-900 mb-3">{{ $major->name }}</h3>
                        <p class="text-gray-600 text-sm mb-6">{{ Str::limit($major->description, 80) }}</p>
                    </div>

                    <!-- Stats -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Kuota Tersedia</span>
                            <span class="font-bold text-blue-600">
                                {{ $major->quota - $major->registrants_count }} / {{ $major->quota }}
                            </span>
                        </div>

                        <!-- Progress Bar -->
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            @php
                            $percentage = min(100, (($major->quota - $major->registrants_count) / $major->quota) * 100);
                            @endphp
                            <div class="bg-gradient-to-r from-green-400 to-blue-500 h-2 rounded-full transition-all duration-500 group-hover:w-full"
                                style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>

                    <!-- Hover Effect -->
                    <div
                        class="absolute inset-0 border-2 border-transparent group-hover:border-blue-500/20 rounded-2xl transition-colors duration-300">
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Registration Form -->
    <!-- Registration Form -->
    @if($isOpen)
    <div id="register" class="max-w-6xl mx-auto px-4 py-20 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div
                class="inline-flex items-center gap-2 text-green-600 font-semibold text-sm uppercase tracking-wider mb-3">
                <x-heroicon-o-clipboard-document-check class="w-5 h-5" />
                Formulir Pendaftaran
            </div>
            <h2 class="text-4xl font-black text-gray-900 mb-4">Bergabung Bersama Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Isi data dengan lengkap dan benar sesuai dokumen resmi</p>
        </div>

        <div
            class="bg-gradient-to-br from-white to-blue-50 rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
            <!-- Form Header -->
            <div class="relative bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-white/20 rounded-xl">
                            <x-heroicon-o-document-plus class="w-8 h-8 text-white" />
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white">Formulir Pendaftaran</h2>
                            <p class="text-blue-100">SPMB {{ \App\Models\Setting::getValue('academic_year') }}</p>
                        </div>
                    </div>

                    <div class="hidden md:block">
                        <div class="flex items-center gap-2 text-sm font-semibold text-blue-100">
                            <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                            Pendaftaran Dibuka
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <form action="{{ route('registration.store') }}" method="POST" class="p-8" x-data="{
            mtk: 0, indo: 0, ing: 0, ipa: 0,
            get average() {
                return ((Number(this.mtk) + Number(this.indo) + Number(this.ing) + Number(this.ipa)) / 4).toFixed(2);
            },
            activeStep: 1,
            nextStep() {
                if (this.activeStep < 4) this.activeStep++;
            },
            prevStep() {
                if (this.activeStep > 1) this.activeStep--;
            }
        }">
                @csrf

                @if ($errors->any())
                <div id="form-errors" class="mb-8 animate-shake">
                    <div
                        class="bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 rounded-r-lg p-6 shadow-sm">
                        <div class="flex items-start gap-4">
                            <div class="p-2 bg-red-500 rounded-lg">
                                <x-heroicon-o-exclamation-triangle class="w-6 h-6 text-white" />
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-red-800 mb-2">Perhatian!</h3>
                                <ul class="space-y-1 text-red-700">
                                    @foreach ($errors->all() as $error)
                                    <li class="flex items-center gap-2">
                                        <x-heroicon-o-x-circle class="w-4 h-4" />
                                        {{ $error }}
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Step 1: Jurusan -->
                <div x-show="activeStep === 1" x-transition>
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <x-heroicon-o-academic-cap class="w-6 h-6 text-blue-600" />
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900">Pilihan Jurusan</h3>
                        </div>

                        <div class="bg-blue-50 rounded-xl p-6">
                            <label class="block text-lg font-semibold text-gray-800 mb-4">
                                Pilih Jurusan yang Diinginkan
                                <span class="text-red-500">*</span>
                            </label>
                            <select name="major_id" required
                                class="w-full rounded-xl border-2 border-blue-200 bg-white px-6 py-4 text-lg font-semibold shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                <option value="" class="text-gray-400">-- Pilih Jurusan --</option>
                                @foreach($majors as $major)
                                <option value="{{ $major->id }}" class="py-2">
                                    {{ $major->name }}
                                    <span class="text-blue-600">(Kuota:
                                        {{ $major->quota - $major->registrants_count }})</span>
                                </option>
                                @endforeach
                            </select>

                            <div class="mt-4 text-sm text-gray-600">
                                <x-heroicon-o-information-circle class="w-5 h-5 inline mr-1" />
                                Pilih jurusan sesuai minat dan kemampuan Anda
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="button" @click="nextStep"
                            class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold px-8 py-3 rounded-xl hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex items-center gap-2">
                            Selanjutnya
                            <x-heroicon-o-arrow-right class="w-5 h-5" />
                        </button>
                    </div>
                </div>

                <!-- Step 2: Data Diri & Alamat -->
                <div x-show="activeStep === 2" x-transition>
                    <div class="mb-8">
                        <!-- Data Diri -->
                        <div class="mb-12">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <x-heroicon-o-user-circle class="w-6 h-6 text-blue-600" />
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900">Data Diri Calon Siswa</h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @php
                                $personalFields = [
                                ['name' => 'name', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true],
                                ['name' => 'nisn', 'label' => 'NISN', 'type' => 'text', 'required' => true, 'maxlength'
                                => 10],
                                ['name' => 'nik', 'label' => 'NIK', 'type' => 'text', 'required' => true, 'maxlength' =>
                                16],
                                ['name' => 'birth_place', 'label' => 'Tempat Lahir', 'type' => 'text', 'required' =>
                                true],
                                ['name' => 'birth_date', 'label' => 'Tanggal Lahir', 'type' => 'date', 'required' =>
                                true],
                                ['name' => 'gender', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' =>
                                \App\Enums\Gender::cases(), 'required' => true],
                                ['name' => 'religion', 'label' => 'Agama', 'type' => 'select', 'options' =>
                                \App\Enums\Religion::cases(), 'required' => true],
                                ];
                                @endphp

                                @foreach($personalFields as $field)
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        {{ $field['label'] }}
                                        @if(isset($field['required']) && $field['required'])<span
                                            class="text-red-500">*</span>@endif
                                    </label>

                                    @if($field['type'] === 'select')
                                    <select name="{{ $field['name'] }}" @if(isset($field['required']) &&
                                        $field['required']) required @endif
                                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                        @foreach($field['options'] as $option)
                                        <option value="{{ $option->value }}">{{ $option->label() }}</option>
                                        @endforeach
                                    </select>
                                    @else
                                    <input type="{{ $field['type'] }}" name="{{ $field['name'] }}"
                                        value="{{ old($field['name']) }}" @if(isset($field['required']) &&
                                        $field['required']) required @endif @if(isset($field['maxlength']))
                                        maxlength="{{ $field['maxlength'] }}" @endif
                                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Alamat Lengkap -->
                        <div>
                            <div class="flex items-center gap-3 mb-6">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <x-heroicon-o-map-pin class="w-6 h-6 text-blue-600" />
                                </div>
                                <h3 class="text-2xl font-bold text-gray-900">Alamat Tempat Tinggal</h3>
                            </div>

                            <div class="space-y-6">
                                <!-- Alamat Jalan -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        Alamat Lengkap (Jalan/Dusun)
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="alamat" rows="3" required
                                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">{{ old('alamat') }}</textarea>
                                    <p class="text-sm text-gray-500">Contoh: Jl. Merdeka No. 123, RT 01/RW 02</p>
                                </div>

                                <!-- RT & RW -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            RT
                                        </label>
                                        <input type="text" name="rt" value="{{ old('rt') }}" maxlength="3"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                    </div>

                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            RW
                                        </label>
                                        <input type="text" name="rw" value="{{ old('rw') }}" maxlength="3"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                    </div>
                                </div>

                                <!-- Kelurahan & Kecamatan -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            Kelurahan/Desa
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="kelurahan" value="{{ old('kelurahan') }}" required
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                    </div>

                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            Kecamatan
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="kecamatan" value="{{ old('kecamatan') }}" required
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                    </div>
                                </div>

                                <!-- Kota & Provinsi -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            Kota/Kabupaten
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="kota" value="{{ old('kota') }}" required
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                    </div>

                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            Provinsi
                                            <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="provinsi" value="{{ old('provinsi') }}" required
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                    </div>
                                </div>

                                <!-- Kode Pos -->
                                <div class="space-y-2 max-w-xs">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        Kode Pos
                                        <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" name="kode_pos" value="{{ old('kode_pos') }}" required
                                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                </div>

                                <!-- Kontak -->
                                <div class="pt-6 border-t border-gray-200">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-2">
                                            <label class="block text-sm font-semibold text-gray-700">
                                                Nomor HP/WhatsApp
                                                <span class="text-red-500">*</span>
                                            </label>
                                            <input type="tel" name="phone" value="{{ old('phone') }}" required
                                                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                                                placeholder="Contoh: 081234567890">
                                        </div>

                                        <div class="space-y-2">
                                            <label class="block text-sm font-semibold text-gray-700">
                                                Alamat Email
                                                <span class="text-red-500">*</span>
                                            </label>
                                            <input type="email" name="email" value="{{ old('email') }}" required
                                                class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition"
                                                placeholder="contoh@email.com">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between">
                        <button type="button" @click="prevStep"
                            class="border-2 border-blue-600 text-blue-600 font-bold px-8 py-3 rounded-xl hover:bg-blue-50 transition flex items-center gap-2">
                            <x-heroicon-o-arrow-left class="w-5 h-5" />
                            Kembali
                        </button>
                        <button type="button" @click="nextStep"
                            class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold px-8 py-3 rounded-xl hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex items-center gap-2">
                            Selanjutnya
                            <x-heroicon-o-arrow-right class="w-5 h-5" />
                        </button>
                    </div>
                </div>

                <!-- Step 3: Akademik -->
                <div x-show="activeStep === 3" x-transition>
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <x-heroicon-o-chart-bar class="w-6 h-6 text-blue-600" />
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900">Data Akademik</h3>
                        </div>

                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        Asal Sekolah <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah') }}" required
                                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        Tahun Lulus <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" name="tahun_lulus" value="{{ old('tahun_lulus') }}" required
                                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                </div>
                            </div>

                            <!-- Nilai Rapor -->
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h4 class="text-lg font-bold text-gray-900">Nilai Rapor Semester</h4>
                                    <div class="text-right">
                                        <div class="text-sm text-gray-600">Rata-rata</div>
                                        <div class="text-2xl font-black text-blue-600" x-text="average">0.00</div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                    @php
                                    $subjects = [
                                    ['name' => 'nilai_matematika', 'label' => 'Matematika', 'model' => 'mtk'],
                                    ['name' => 'nilai_bahasa_indonesia', 'label' => 'B. Indonesia', 'model' => 'indo'],
                                    ['name' => 'nilai_bahasa_inggris', 'label' => 'B. Inggris', 'model' => 'ing'],
                                    ['name' => 'nilai_ipa', 'label' => 'IPA', 'model' => 'ipa'],
                                    ];
                                    @endphp

                                    @foreach($subjects as $subject)
                                    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            {{ $subject['label'] }}
                                        </label>
                                        <input type="number" name="{{ $subject['name'] }}"
                                            x-model="{{ $subject['model'] }}" step="0.01" min="0" max="100"
                                            class="w-full text-center text-2xl font-bold text-blue-600 bg-transparent border-none focus:ring-0">
                                        <div class="text-xs text-gray-500 mt-2 text-center">Nilai (0-100)</div>
                                    </div>
                                    @endforeach
                                </div>

                                <div class="mt-6 text-sm text-gray-600">
                                    <x-heroicon-o-information-circle class="w-5 h-5 inline mr-1" />
                                    Masukkan nilai rata-rata rapor semester 1-5
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between">
                        <button type="button" @click="prevStep"
                            class="border-2 border-blue-600 text-blue-600 font-bold px-8 py-3 rounded-xl hover:bg-blue-50 transition flex items-center gap-2">
                            <x-heroicon-o-arrow-left class="w-5 h-5" />
                            Kembali
                        </button>
                        <button type="button" @click="nextStep"
                            class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold px-8 py-3 rounded-xl hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex items-center gap-2">
                            Selanjutnya
                            <x-heroicon-o-arrow-right class="w-5 h-5" />
                        </button>
                    </div>
                </div>

                <!-- Step 4: Orang Tua -->
                <div x-show="activeStep === 4" x-transition>
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <x-heroicon-o-user-group class="w-6 h-6 text-blue-600" />
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900">Data Orang Tua</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Ayah -->
                            <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl p-6 border border-blue-100">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="p-3 bg-blue-600 rounded-xl">
                                        <x-heroicon-o-user class="w-6 h-6 text-white" />
                                    </div>
                                    <h4 class="text-xl font-bold text-blue-900">Data Ayah</h4>
                                </div>

                                <div class="space-y-4">
                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            Nama Ayah <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="nama_ayah" value="{{ old('nama_ayah') }}" required
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                    </div>

                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            Pekerjaan
                                        </label>
                                        <input type="text" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah') }}"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                    </div>

                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            Penghasilan
                                        </label>
                                        <select name="penghasilan_ayah"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                            <option value="">-- Pilih Penghasilan --</option>
                                            @foreach(\App\Enums\IncomeRange::cases() as $income)
                                            <option value="{{ $income->value }}">{{ $income->label() }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            No. HP Ayah
                                        </label>
                                        <input type="text" name="no_hp_ayah" value="{{ old('no_hp_ayah') }}"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                    </div>
                                </div>
                            </div>

                            <!-- Ibu -->
                            <div class="bg-gradient-to-br from-pink-50 to-white rounded-2xl p-6 border border-pink-100">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="p-3 bg-pink-600 rounded-xl">
                                        <x-heroicon-o-user class="w-6 h-6 text-white" />
                                    </div>
                                    <h4 class="text-xl font-bold text-pink-900">Data Ibu</h4>
                                </div>

                                <div class="space-y-4">
                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            Nama Ibu <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" name="nama_ibu" value="{{ old('nama_ibu') }}" required
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition">
                                    </div>

                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            Pekerjaan
                                        </label>
                                        <input type="text" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu') }}"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition">
                                    </div>

                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            Penghasilan
                                        </label>
                                        <select name="penghasilan_ibu"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition">
                                            <option value="">-- Pilih Penghasilan --</option>
                                            @foreach(\App\Enums\IncomeRange::cases() as $income)
                                            <option value="{{ $income->value }}">{{ $income->label() }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="space-y-2">
                                        <label class="block text-sm font-semibold text-gray-700">
                                            No. HP Ibu
                                        </label>
                                        <input type="text" name="no_hp_ibu" value="{{ old('no_hp_ibu') }}"
                                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-pink-500 focus:ring-2 focus:ring-pink-200 transition">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between">
                        <button type="button" @click="prevStep"
                            class="border-2 border-blue-600 text-blue-600 font-bold px-8 py-3 rounded-xl hover:bg-blue-50 transition flex items-center gap-2">
                            <x-heroicon-o-arrow-left class="w-5 h-5" />
                            Kembali
                        </button>
                        <button type="submit"
                            class="bg-gradient-to-r from-green-500 to-emerald-600 text-white font-bold px-12 py-4 rounded-xl hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 flex items-center gap-3 shadow-lg group">
                            <x-heroicon-o-paper-airplane
                                class="w-6 h-6 transform group-hover:rotate-12 transition-transform" />
                            Kirim Pendaftaran
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif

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