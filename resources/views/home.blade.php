@extends('layouts.app')

@section('title', 'Beranda - Website Saya')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
            <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white" />
        </svg>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32 relative z-10">
        <div class="text-center md:text-left md:w-2/3">
            <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                Selamat Datang di <span class="text-blue-200">Website Saya</span>
            </h1>
            <p class="text-xl md:text-2xl text-blue-100 mb-8 font-light">
                Tempat di mana kreativitas bertemu dengan teknologi. Jelajahi portofolio dan karya terbaik kami.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                <a href="{{ route('portfolio') }}" class="px-8 py-4 bg-white text-blue-700 font-semibold rounded-lg shadow-lg hover:bg-gray-100 transition transform hover:-translate-y-1 text-center">
                    Lihat Portofolio
                </a>
                <a href="{{ route('socials') }}" class="px-8 py-4 border-2 border-white text-white font-semibold rounded-lg hover:bg-white hover:text-blue-700 transition text-center">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Mengapa Memilih Kami?</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Kami menyediakan solusi digital terbaik untuk kebutuhan Anda</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="p-8 bg-gray-50 rounded-2xl hover:shadow-xl transition duration-300 border border-gray-100">
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-6">
                    <i class="fas fa-rocket text-2xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Cepat & Optimal</h3>
                <p class="text-gray-600">Performa tinggi dengan teknologi modern untuk pengalaman pengguna terbaik.</p>
            </div>
            <div class="p-8 bg-gray-50 rounded-2xl hover:shadow-xl transition duration-300 border border-gray-100">
                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mb-6">
                    <i class="fas fa-mobile-alt text-2xl text-green-600"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Responsif Penuh</h3>
                <p class="text-gray-600">Tampilan sempurna di semua perangkat, dari desktop hingga smartphone.</p>
            </div>
            <div class="p-8 bg-gray-50 rounded-2xl hover:shadow-xl transition duration-300 border border-gray-100">
                <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mb-6">
                    <i class="fas fa-shield-alt text-2xl text-purple-600"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Aman & Terpercaya</h3>
                <p class="text-gray-600">Keamanan data adalah prioritas utama dengan sistem proteksi terbaik.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold text-blue-400 mb-2">150+</div>
                <div class="text-gray-400">Proyek Selesai</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-green-400 mb-2">50+</div>
                <div class="text-gray-400">Klien Puas</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-purple-400 mb-2">5+</div>
                <div class="text-gray-400">Tahun Pengalaman</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-yellow-400 mb-2">24/7</div>
                <div class="text-gray-400">Dukungan</div>
            </div>
        </div>
    </div>
</section>
@endsection