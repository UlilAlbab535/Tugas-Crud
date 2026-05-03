@extends('layouts.app')

@section('title', 'Portofolio - Website Saya')

@section('content')
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Portofolio Kami</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Kumpulan karya terbaik yang telah kami kerjakan dengan dedikasi penuh</p>
        </div>
        
        <!-- Filter Buttons -->
        <div class="flex flex-wrap justify-center gap-3 mb-12">
            <button class="px-6 py-2 bg-blue-600 text-white rounded-full font-medium shadow-md">Semua</button>
            <button class="px-6 py-2 bg-white text-gray-700 rounded-full font-medium shadow-sm hover:shadow-md transition">Web Design</button>
            <button class="px-6 py-2 bg-white text-gray-700 rounded-full font-medium shadow-sm hover:shadow-md transition">Mobile App</button>
            <button class="px-6 py-2 bg-white text-gray-700 rounded-full font-medium shadow-sm hover:shadow-md transition">Branding</button>
        </div>
        
        <!-- Portfolio Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Item 1 -->
            <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative h-64 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10"></div>
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&h=400&fit=crop" alt="Project 1" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute bottom-4 left-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                        <a href="#" class="inline-flex items-center text-white font-medium hover:underline">
                            Lihat Detail <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-3 py-1 rounded-full">Web Design</span>
                    <h3 class="text-xl font-bold text-gray-900 mt-3 mb-2">E-Commerce Platform</h3>
                    <p class="text-gray-600 text-sm">Platform e-commerce modern dengan sistem pembayaran terintegrasi dan dashboard admin.</p>
                </div>
            </div>
            
            <!-- Item 2 -->
            <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative h-64 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10"></div>
                    <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=600&h=400&fit=crop" alt="Project 2" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute bottom-4 left-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                        <a href="#" class="inline-flex items-center text-white font-medium hover:underline">
                            Lihat Detail <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-green-600 bg-green-50 px-3 py-1 rounded-full">Mobile App</span>
                    <h3 class="text-xl font-bold text-gray-900 mt-3 mb-2">Fitness Tracker App</h3>
                    <p class="text-gray-600 text-sm">Aplikasi mobile untuk tracking aktivitas fitness dengan fitur GPS dan analitik.</p>
                </div>
            </div>
            
            <!-- Item 3 -->
            <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative h-64 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10"></div>
                    <img src="https://images.unsplash.com/photo-1561070791-2526d30994b5?w=600&h=400&fit=crop" alt="Project 3" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute bottom-4 left-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                        <a href="#" class="inline-flex items-center text-white font-medium hover:underline">
                            Lihat Detail <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-3 py-1 rounded-full">Branding</span>
                    <h3 class="text-xl font-bold text-gray-900 mt-3 mb-2">Brand Identity System</h3>
                    <p class="text-gray-600 text-sm">Sistem identitas brand lengkap termasuk logo, guidelines, dan collateral design.</p>
                </div>
            </div>
            
            <!-- Item 4 -->
            <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative h-64 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10"></div>
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop" alt="Project 4" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute bottom-4 left-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                        <a href="#" class="inline-flex items-center text-white font-medium hover:underline">
                            Lihat Detail <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-3 py-1 rounded-full">Web Design</span>
                    <h3 class="text-xl font-bold text-gray-900 mt-3 mb-2">Dashboard Analytics</h3>
                    <p class="text-gray-600 text-sm">Dashboard data analytics real-time dengan visualisasi chart interaktif.</p>
                </div>
            </div>
            
            <!-- Item 5 -->
            <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative h-64 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10"></div>
                    <img src="https://images.unsplash.com/photo-1555774698-0b77e0d5fac6?w=600&h=400&fit=crop" alt="Project 5" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute bottom-4 left-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                        <a href="#" class="inline-flex items-center text-white font-medium hover:underline">
                            Lihat Detail <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-green-600 bg-green-50 px-3 py-1 rounded-full">Mobile App</span>
                    <h3 class="text-xl font-bold text-gray-900 mt-3 mb-2">Food Delivery App</h3>
                    <p class="text-gray-600 text-sm">Aplikasi pesan antar makanan dengan tracking driver real-time.</p>
                </div>
            </div>
            
            <!-- Item 6 -->
            <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="relative h-64 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10"></div>
                    <img src="https://images.unsplash.com/photo-1542744094-3a31f272c490?w=600&h=400&fit=crop" alt="Project 6" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute bottom-4 left-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">
                        <a href="#" class="inline-flex items-center text-white font-medium hover:underline">
                            Lihat Detail <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-3 py-1 rounded-full">Branding</span>
                    <h3 class="text-xl font-bold text-gray-900 mt-3 mb-2">Social Media Kit</h3>
                    <p class="text-gray-600 text-sm">Template desain social media untuk konsistensi brand di berbagai platform.</p>
                </div>
            </div>
        </div>
        
        <!-- Load More -->
        <div class="text-center mt-12">
            <button class="px-8 py-3 bg-white border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:border-blue-600 hover:text-blue-600 transition">
                Muat Lebih Banyak <i class="fas fa-chevron-down ml-2"></i>
            </button>
        </div>
    </div>
</section>
@endsection