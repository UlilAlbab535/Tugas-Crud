@extends('layouts.app')

@section('title', 'Social Media - Website Saya')

@section('content')
<section class="py-16 bg-gradient-to-b from-gray-50 to-white min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Terhubung Dengan Kami</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Ikuti kami di berbagai platform social media untuk update terbaru</p>
        </div>
        
        <!-- Main Social Cards -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
            <!-- Instagram -->
            <a href="https://instagram.com" target="_blank" class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <i class="fab fa-instagram text-4xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Instagram</h3>
                <p class="text-gray-500 mb-4">@mysite.official</p>
                <div class="inline-flex items-center text-pink-600 font-medium group-hover:underline">
                    Follow <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition-transform"></i>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <span class="text-2xl font-bold text-gray-900">12.5k</span>
                    <span class="text-gray-500 text-sm ml-1">followers</span>
                </div>
            </a>
            
            <!-- Twitter/X -->
            <a href="https://twitter.com" target="_blank" class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-black rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <i class="fab fa-x-twitter text-4xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Twitter / X</h3>
                <p class="text-gray-500 mb-4">@mysite</p>
                <div class="inline-flex items-center text-gray-900 font-medium group-hover:underline">
                    Follow <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition-transform"></i>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <span class="text-2xl font-bold text-gray-900">8.2k</span>
                    <span class="text-gray-500 text-sm ml-1">followers</span>
                </div>
            </a>
            
            <!-- GitHub -->
            <a href="https://github.com" target="_blank" class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-gray-900 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <i class="fab fa-github text-4xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">GitHub</h3>
                <p class="text-gray-500 mb-4">@mysite-dev</p>
                <div class="inline-flex items-center text-gray-900 font-medium group-hover:underline">
                    Follow <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition-transform"></i>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <span class="text-2xl font-bold text-gray-900">45</span>
                    <span class="text-gray-500 text-sm ml-1">repositories</span>
                </div>
            </a>
            
            <!-- LinkedIn -->
            <a href="https://linkedin.com" target="_blank" class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-blue-700 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <i class="fab fa-linkedin-in text-4xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">LinkedIn</h3>
                <p class="text-gray-500 mb-4">MySite Company</p>
                <div class="inline-flex items-center text-blue-700 font-medium group-hover:underline">
                    Connect <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition-transform"></i>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <span class="text-2xl font-bold text-gray-900">3.1k</span>
                    <span class="text-gray-500 text-sm ml-1">connections</span>
                </div>
            </a>
            
            <!-- YouTube -->
            <a href="https://youtube.com" target="_blank" class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-red-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <i class="fab fa-youtube text-4xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">YouTube</h3>
                <p class="text-gray-500 mb-4">MySite Channel</p>
                <div class="inline-flex items-center text-red-600 font-medium group-hover:underline">
                    Subscribe <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition-transform"></i>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <span class="text-2xl font-bold text-gray-900">25k</span>
                    <span class="text-gray-500 text-sm ml-1">subscribers</span>
                </div>
            </a>
            
            <!-- TikTok -->
            <a href="https://tiktok.com" target="_blank" class="group bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 text-center">
                <div class="w-20 h-20 mx-auto mb-6 bg-black rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                    <i class="fab fa-tiktok text-4xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">TikTok</h3>
                <p class="text-gray-500 mb-4">@mysite</p>
                <div class="inline-flex items-center text-gray-900 font-medium group-hover:underline">
                    Follow <i class="fas fa-arrow-right ml-2 transform group-hover:translate-x-1 transition-transform"></i>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <span class="text-2xl font-bold text-gray-900">50k</span>
                    <span class="text-gray-500 text-sm ml-1">followers</span>
                </div>
            </a>
        </div>
        
        <!-- Additional Social Links -->
        <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-100">
            <h3 class="text-2xl font-bold text-gray-900 mb-6 text-center">Platform Lainnya</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="#" class="flex items-center gap-3 p-4 rounded-xl hover:bg-blue-50 transition group">
                    <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                        <i class="fab fa-facebook-f text-xl text-white"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900 group-hover:text-blue-600">Facebook</div>
                        <div class="text-sm text-gray-500">MySite ID</div>
                    </div>
                </a>
                
                <a href="#" class="flex items-center gap-3 p-4 rounded-xl hover:bg-pink-50 transition group">
                    <div class="w-12 h-12 bg-pink-500 rounded-lg flex items-center justify-center">
                        <i class="fab fa-dribbble text-xl text-white"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900 group-hover:text-pink-600">Dribbble</div>
                        <div class="text-sm text-gray-500">@mysite</div>
                    </div>
                </a>
                
                <a href="#" class="flex items-center gap-3 p-4 rounded-xl hover:bg-orange-50 transition group">
                    <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center">
                        <i class="fab fa-behance text-xl text-white"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900 group-hover:text-orange-600">Behance</div>
                        <div class="text-sm text-gray-500">MySite Design</div>
                    </div>
                </a>
                
                <a href="#" class="flex items-center gap-3 p-4 rounded-xl hover:bg-indigo-50 transition group">
                    <div class="w-12 h-12 bg-indigo-500 rounded-lg flex items-center justify-center">
                        <i class="fab fa-discord text-xl text-white"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900 group-hover:text-indigo-600">Discord</div>
                        <div class="text-sm text-gray-500">MySite Community</div>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Share Section -->
        <div class="mt-12 text-center">
            <p class="text-gray-600 mb-4">Bagikan website ini ke teman-temanmu</p>
            <div class="flex justify-center gap-4">
                <button class="w-12 h-12 rounded-full bg-blue-600 text-white hover:bg-blue-700 transition flex items-center justify-center shadow-lg hover:shadow-xl">
                    <i class="fab fa-facebook-f"></i>
                </button>
                <button class="w-12 h-12 rounded-full bg-sky-500 text-white hover:bg-sky-600 transition flex items-center justify-center shadow-lg hover:shadow-xl">
                    <i class="fab fa-twitter"></i>
                </button>
                <button class="w-12 h-12 rounded-full bg-green-500 text-white hover:bg-green-600 transition flex items-center justify-center shadow-lg hover:shadow-xl">
                    <i class="fab fa-whatsapp"></i>
                </button>
                <button class="w-12 h-12 rounded-full bg-blue-700 text-white hover:bg-blue-800 transition flex items-center justify-center shadow-lg hover:shadow-xl">
                    <i class="fab fa-telegram"></i>
                </button>
                <button class="w-12 h-12 rounded-full bg-gray-700 text-white hover:bg-gray-800 transition flex items-center justify-center shadow-lg hover:shadow-xl">
                    <i class="fas fa-link"></i>
                </button>
            </div>
        </div>
    </div>
</section>
@endsection