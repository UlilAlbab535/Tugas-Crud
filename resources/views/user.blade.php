@extends('layouts.app')

@section('title', 'Profil User - Website Saya')

@section('content')
<section class="py-16 bg-gradient-to-b from-gray-50 to-white min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Profile Card -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
            <!-- Cover -->
            <div class="h-48 bg-gradient-to-r from-blue-500 to-purple-600 relative">
                <div class="absolute -bottom-16 left-8">
                    <div class="w-32 h-32 rounded-full border-4 border-white bg-gray-200 overflow-hidden shadow-lg">
                        <img src="https://ui-avatars.com/api/?name=John+Doe&background=3b82f6&color=fff&size=128" alt="Avatar" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
            
            <!-- Info -->
            <div class="pt-20 pb-8 px-8">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">John Doe</h1>
                        <p class="text-gray-500 mt-1"><i class="fas fa-map-marker-alt mr-2"></i>Jakarta, Indonesia</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex gap-3">
                        <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                            <i class="fas fa-envelope mr-2"></i>Message
                        </button>
                        <button class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition font-medium">
                            <i class="fas fa-user-plus mr-2"></i>Follow
                        </button>
                    </div>
                </div>
                
                <p class="text-gray-600 mb-8 leading-relaxed">
                    Full-stack developer dengan pengalaman 5+ tahun dalam membangun aplikasi web modern. 
                    Spesialisasi dalam Laravel, Vue.js, dan desain UI/UX. Passionate dalam menciptakan 
                    solusi digital yang berdampak positif.
                </p>
                
                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 mb-8 border-t border-b border-gray-100 py-6">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-gray-900">124</div>
                        <div class="text-sm text-gray-500">Proyek</div>
                    </div>
                    <div class="text-center border-l border-gray-100">
                        <div class="text-2xl font-bold text-gray-900">2.5k</div>
                        <div class="text-sm text-gray-500">Followers</div>
                    </div>
                    <div class="text-center border-l border-gray-100">
                        <div class="text-2xl font-bold text-gray-900">89</div>
                        <div class="text-sm text-gray-500">Reviews</div>
                    </div>
                </div>
                
                <!-- Skills -->
                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Keahlian</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['Laravel', 'PHP', 'JavaScript', 'Vue.js', 'Tailwind CSS', 'MySQL', 'Git', 'REST API'] as $skill)
                            <span class="px-4 py-2 bg-blue-50 text-blue-700 rounded-full text-sm font-medium">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="mt-8 bg-white rounded-3xl shadow-lg p-8">
            <h3 class="text-xl font-bold text-gray-900 mb-6">Aktivitas Terbaru</h3>
            <div class="space-y-6">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-green-600"></i>
                    </div>
                    <div>
                        <p class="text-gray-900 font-medium">Menyelesaikan proyek E-Commerce</p>
                        <p class="text-gray-500 text-sm">2 hari yang lalu</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-code text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-gray-900 font-medium">Push kode ke repository GitHub</p>
                        <p class="text-gray-500 text-sm">5 hari yang lalu</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-trophy text-purple-600"></i>
                    </div>
                    <div>
                        <p class="text-gray-900 font-medium">Mendapat sertifikasi AWS Cloud Practitioner</p>
                        <p class="text-gray-500 text-sm">1 minggu yang lalu</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection