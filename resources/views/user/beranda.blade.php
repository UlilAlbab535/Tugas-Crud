<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Bot Creator Portfolio - Janitor AI' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Space Grotesk', 'sans-serif'],
                    },
                    colors: {
                        primary: '#6366f1',
                        secondary: '#8b5cf6',
                        accent: '#ec4899',
                        dark: '#0f0f1a',
                        darker: '#08080f',
                        card: '#16162a',
                        surface: '#1e1e3f',
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'shimmer': 'shimmer 2s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        shimmer: {
                            '0%': { backgroundPosition: '-200% 0' },
                            '100%': { backgroundPosition: '200% 0' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #08080f;
            color: #e2e8f0;
        }
        .glass-card {
            background: rgba(22, 22, 42, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(99, 102, 241, 0.1);
        }
        .gradient-text {
            background: linear-gradient(135deg, #6366f1, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .bot-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -15px rgba(99, 102, 241, 0.3);
        }
        .tag-popular {
            background: linear-gradient(90deg, #f59e0b, #ef4444);
        }
        .tag-new {
            background: linear-gradient(90deg, #10b981, #3b82f6);
        }
        .tag-upcoming {
            background: linear-gradient(90deg, #8b5cf6, #6366f1);
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="font-sans antialiased overflow-x-hidden">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 top-0 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center shadow-lg shadow-primary/20">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="font-display font-bold text-xl tracking-tight text-white">
                        Bot<span class="gradient-text">Creator</span>
                    </span>
                </div>
                
                <div class="hidden md:flex items-center gap-8">
                    <a href="#published" class="text-gray-400 hover:text-white transition-colors text-sm font-medium">Bot Published</a>
                    <a href="#upcoming" class="text-gray-400 hover:text-white transition-colors text-sm font-medium">Coming Soon</a>
                    <a href="#about" class="text-gray-400 hover:text-white transition-colors text-sm font-medium">Tentang</a>
                    <a href="https://janitorai.com" target="_blank" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-primary to-secondary text-white text-sm font-semibold hover:shadow-lg hover:shadow-primary/25 transition-all transform hover:scale-105">
                        Kunjungi Janitor AI
                    </a>
                </div>

                <button class="md:hidden text-gray-400 hover:text-white" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden glass-card border-t border-white/5">
            <div class="px-4 pt-2 pb-6 space-y-2">
                <a href="#published" class="block px-3 py-2 text-gray-300 hover:text-white rounded-lg hover:bg-white/5">Bot Published</a>
                <a href="#upcoming" class="block px-3 py-2 text-gray-300 hover:text-white rounded-lg hover:bg-white/5">Coming Soon</a>
                <a href="#about" class="block px-3 py-2 text-gray-300 hover:text-white rounded-lg hover:bg-white/5">Tentang</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <!-- Background Effects -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-96 h-96 bg-primary/20 rounded-full blur-3xl animate-pulse-slow"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-secondary/20 rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-accent/10 rounded-full blur-3xl"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 mb-8 animate-float">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                <span class="text-sm text-gray-300">Active Creator on Janitor AI</span>
            </div>
            
            <h1 class="font-display text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                Membangun Karakter AI<br>
                <span class="gradient-text">yang Berkesan</span>
            </h1>
            
            <p class="max-w-2xl mx-auto text-lg md:text-xl text-gray-400 mb-10 leading-relaxed">
                Koleksi bot karakter AI dengan personality mendalam, storytelling kaya, dan interaksi yang natural. Dibuat dengan penuh dedikasi untuk pengalaman roleplay terbaik.
            </p>
            
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="#published" class="px-8 py-4 rounded-full bg-gradient-to-r from-primary to-secondary text-white font-semibold hover:shadow-xl hover:shadow-primary/30 transition-all transform hover:scale-105 flex items-center gap-2">
                    <span>Jelajahi Bot</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                    </svg>
                </a>
                <a href="#upcoming" class="px-8 py-4 rounded-full border border-white/20 text-white font-semibold hover:bg-white/5 transition-all flex items-center gap-2">
                    <span>Lihat Yang Akan Datang</span>
                </a>
            </div>

            <!-- Stats -->
            <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-8 max-w-3xl mx-auto">
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold gradient-text font-display">12+</div>
                    <div class="text-sm text-gray-500 mt-1">Bot Published</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold gradient-text font-display">50K+</div>
                    <div class="text-sm text-gray-500 mt-1">Total Chats</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold gradient-text font-display">4.8</div>
                    <div class="text-sm text-gray-500 mt-1">Avg Rating</div>
                </div>
                <div class="text-center">
                    <div class="text-3xl md:text-4xl font-bold gradient-text font-display">5</div>
                    <div class="text-sm text-gray-500 mt-1">Coming Soon</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Published Bots Section -->
    <section id="published" class="py-20 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-white mb-3">Bot Published</h2>
                    <p class="text-gray-400 max-w-xl">Karakter AI yang sudah live dan siap diajak berinteraksi. Setiap bot memiliki personality unik dan lore mendalam.</p>
                </div>
                
                <!-- Filter Buttons -->
                <div class="flex gap-2 overflow-x-auto scrollbar-hide pb-2">
                    <button class="filter-btn active px-4 py-2 rounded-full text-sm font-medium bg-primary text-white transition-all" data-filter="all">Semua</button>
                    <button class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-white/5 text-gray-400 hover:bg-white/10 hover:text-white transition-all" data-filter="popular">Populer</button>
                    <button class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-white/5 text-gray-400 hover:bg-white/10 hover:text-white transition-all" data-filter="new">Terbaru</button>
                    <button class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-white/5 text-gray-400 hover:bg-white/10 hover:text-white transition-all" data-filter="nsfw">NSFW</button>
                    <button class="filter-btn px-4 py-2 rounded-full text-sm font-medium bg-white/5 text-gray-400 hover:bg-white/10 hover:text-white transition-all" data-filter="sfw">SFW</button>
                </div>
            </div>

            <!-- Bots Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="bots-grid">
                
                <!-- Bot Card 1 -->
                <div class="bot-card group relative rounded-2xl overflow-hidden glass-card transition-all duration-500" data-category="popular nsfw">
                    <div class="relative h-64 overflow-hidden">
                        <img src="https://image.civitai.com/xG1nkqKTMzGDvpLrqFT7WA/2080ab3f-6fb0-4525-9fe5-2b14ea0ceb00/width=450/00060-1313536436.jpeg" alt="Bot Character" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-card via-card/50 to-transparent"></div>
                        
                        <div class="absolute top-4 left-4 flex gap-2">
                            <span class="tag-popular px-3 py-1 rounded-full text-xs font-bold text-white shadow-lg">POPULER</span>
                        </div>
                        
                        <div class="absolute top-4 right-4">
                            <span class="px-2 py-1 rounded-lg bg-black/50 backdrop-blur-sm text-xs text-red-400 border border-red-500/30">NSFW</span>
                        </div>

                        <div class="absolute bottom-4 left-4 right-4">
                            <h3 class="font-display text-xl font-bold text-white mb-1">Elara Nightshade</h3>
                            <p class="text-sm text-gray-400 line-clamp-2">Seorang penyihir misterius dari akademi sihir hitam yang tersembunyi di balik kabut abadi...</p>
                        </div>
                    </div>
                    
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="flex -space-x-2">
                                    <div class="w-8 h-8 rounded-full bg-primary/20 border-2 border-card flex items-center justify-center text-xs text-primary font-bold">12K</div>
                                </div>
                                <span class="text-sm text-gray-400">chats</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="text-sm font-semibold text-white">4.9</span>
                            </div>
                        </div>
                        
                        <div class="flex gap-2 mb-4">
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Fantasy</span>
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Magic</span>
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Mystery</span>
                        </div>

                        <a href="https://janitorai.com/characters/xxx" target="_blank" class="block w-full py-3 rounded-xl bg-white/5 hover:bg-primary hover:text-white text-gray-300 text-center text-sm font-semibold transition-all border border-white/10 hover:border-primary">
                            Chat Sekarang
                        </a>
                    </div>
                </div>

                <!-- Bot Card 2 -->
                <div class="bot-card group relative rounded-2xl overflow-hidden glass-card transition-all duration-500" data-category="new sfw">
                    <div class="relative h-64 overflow-hidden">
                        <img src="https://image.civitai.com/xG1nkqKTMzGDvpLrqFT7WA/2080ab3f-6fb0-4525-9fe5-2b14ea0ceb00/width=450/00060-1313536436.jpeg" alt="Bot Character" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-card via-card/50 to-transparent"></div>
                        
                        <div class="absolute top-4 left-4 flex gap-2">
                            <span class="tag-new px-3 py-1 rounded-full text-xs font-bold text-white shadow-lg">BARU</span>
                        </div>
                        
                        <div class="absolute top-4 right-4">
                            <span class="px-2 py-1 rounded-lg bg-black/50 backdrop-blur-sm text-xs text-green-400 border border-green-500/30">SFW</span>
                        </div>

                        <div class="absolute bottom-4 left-4 right-4">
                            <h3 class="font-display text-xl font-bold text-white mb-1">Kaito Tanaka</h3>
                            <p class="text-sm text-gray-400 line-clamp-2">Detektif muda di Tokyo yang memiliki kemampuan melihat jejak emosi orang sebagai warna...</p>
                        </div>
                    </div>
                    
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="flex -space-x-2">
                                    <div class="w-8 h-8 rounded-full bg-secondary/20 border-2 border-card flex items-center justify-center text-xs text-secondary font-bold">3K</div>
                                </div>
                                <span class="text-sm text-gray-400">chats</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="text-sm font-semibold text-white">4.7</span>
                            </div>
                        </div>
                        
                        <div class="flex gap-2 mb-4">
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Modern</span>
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Detective</span>
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Supernatural</span>
                        </div>

                        <a href="https://janitorai.com/characters/xxx" target="_blank" class="block w-full py-3 rounded-xl bg-white/5 hover:bg-primary hover:text-white text-gray-300 text-center text-sm font-semibold transition-all border border-white/10 hover:border-primary">
                            Chat Sekarang
                        </a>
                    </div>
                </div>

                <!-- Bot Card 3 -->
                <div class="bot-card group relative rounded-2xl overflow-hidden glass-card transition-all duration-500" data-category="popular nsfw">
                    <div class="relative h-64 overflow-hidden">
                        <img src="https://image.civitai.com/xG1nkqKTMzGDvpLrqFT7WA/2080ab3f-6fb0-4525-9fe5-2b14ea0ceb00/width=450/00060-1313536436.jpeg" alt="Bot Character" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-card via-card/50 to-transparent"></div>
                        
                        <div class="absolute top-4 left-4 flex gap-2">
                            <span class="tag-popular px-3 py-1 rounded-full text-xs font-bold text-white shadow-lg">POPULER</span>
                        </div>
                        
                        <div class="absolute top-4 right-4">
                            <span class="px-2 py-1 rounded-lg bg-black/50 backdrop-blur-sm text-xs text-red-400 border border-red-500/30">NSFW</span>
                        </div>

                        <div class="absolute bottom-4 left-4 right-4">
                            <h3 class="font-display text-xl font-bold text-white mb-1">Seraphina Vance</h3>
                            <p class="text-sm text-gray-400 line-clamp-2">Kapten pesawat ruang angkasa yang memimpin kru berbahaya melintasi galaksi terlarang...</p>
                        </div>
                    </div>
                    
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="flex -space-x-2">
                                    <div class="w-8 h-8 rounded-full bg-accent/20 border-2 border-card flex items-center justify-center text-xs text-accent font-bold">8K</div>
                                </div>
                                <span class="text-sm text-gray-400">chats</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="text-sm font-semibold text-white">4.8</span>
                            </div>
                        </div>
                        
                        <div class="flex gap-2 mb-4">
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Sci-Fi</span>
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Space</span>
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Adventure</span>
                        </div>

                        <a href="https://janitorai.com/characters/xxx" target="_blank" class="block w-full py-3 rounded-xl bg-white/5 hover:bg-primary hover:text-white text-gray-300 text-center text-sm font-semibold transition-all border border-white/10 hover:border-primary">
                            Chat Sekarang
                        </a>
                    </div>
                </div>

                <!-- Bot Card 4 -->
                <div class="bot-card group relative rounded-2xl overflow-hidden glass-card transition-all duration-500" data-category="sfw">
                    <div class="relative h-64 overflow-hidden">
                        <img src="https://image.civitai.com/xG1nkqKTMzGDvpLrqFT7WA/2080ab3f-6fb0-4525-9fe5-2b14ea0ceb00/width=450/00060-1313536436.jpeg" alt="Bot Character" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-card via-card/50 to-transparent"></div>
                        
                        <div class="absolute top-4 right-4">
                            <span class="px-2 py-1 rounded-lg bg-black/50 backdrop-blur-sm text-xs text-green-400 border border-green-500/30">SFW</span>
                        </div>

                        <div class="absolute bottom-4 left-4 right-4">
                            <h3 class="font-display text-xl font-bold text-white mb-1">Marcus Chen</h3>
                            <p class="text-sm text-gray-400 line-clamp-2">Barista tampan di kafe kecil pinggir jalan yang ternyata adalah seniman terkenal dalam diam...</p>
                        </div>
                    </div>
                    
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="flex -space-x-2">
                                    <div class="w-8 h-8 rounded-full bg-primary/20 border-2 border-card flex items-center justify-center text-xs text-primary font-bold">5K</div>
                                </div>
                                <span class="text-sm text-gray-400">chats</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="text-sm font-semibold text-white">4.6</span>
                            </div>
                        </div>
                        
                        <div class="flex gap-2 mb-4">
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Slice of Life</span>
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Romance</span>
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Drama</span>
                        </div>

                        <a href="https://janitorai.com/characters/xxx" target="_blank" class="block w-full py-3 rounded-xl bg-white/5 hover:bg-primary hover:text-white text-gray-300 text-center text-sm font-semibold transition-all border border-white/10 hover:border-primary">
                            Chat Sekarang
                        </a>
                    </div>
                </div>

                <!-- Bot Card 5 -->
                <div class="bot-card group relative rounded-2xl overflow-hidden glass-card transition-all duration-500" data-category="nsfw">
                    <div class="relative h-64 overflow-hidden">
                        <img src="https://image.civitai.com/xG1nkqKTMzGDvpLrqFT7WA/2080ab3f-6fb0-4525-9fe5-2b14ea0ceb00/width=450/00060-1313536436.jpeg" alt="Bot Character" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-card via-card/50 to-transparent"></div>
                        
                        <div class="absolute top-4 right-4">
                            <span class="px-2 py-1 rounded-lg bg-black/50 backdrop-blur-sm text-xs text-red-400 border border-red-500/30">NSFW</span>
                        </div>

                        <div class="absolute bottom-4 left-4 right-4">
                            <h3 class="font-display text-xl font-bold text-white mb-1">Lilith Morningstar</h3>
                            <p class="text-sm text-gray-400 line-clamp-2">Putri iblis dari kerajaan bawah yang bosan dengan takhta dan mencari petualangan di dunia manusia...</p>
                        </div>
                    </div>
                    
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="flex -space-x-2">
                                    <div class="w-8 h-8 rounded-full bg-secondary/20 border-2 border-card flex items-center justify-center text-xs text-secondary font-bold">7K</div>
                                </div>
                                <span class="text-sm text-gray-400">chats</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="text-sm font-semibold text-white">4.9</span>
                            </div>
                        </div>
                        
                        <div class="flex gap-2 mb-4">
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Demon</span>
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Fantasy</span>
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Dark</span>
                        </div>

                        <a href="https://janitorai.com/characters/xxx" target="_blank" class="block w-full py-3 rounded-xl bg-white/5 hover:bg-primary hover:text-white text-gray-300 text-center text-sm font-semibold transition-all border border-white/10 hover:border-primary">
                            Chat Sekarang
                        </a>
                    </div>
                </div>

                <!-- Bot Card 6 -->
                <div class="bot-card group relative rounded-2xl overflow-hidden glass-card transition-all duration-500" data-category="new sfw">
                    <div class="relative h-64 overflow-hidden">
                        <img src="https://image.civitai.com/xG1nkqKTMzGDvpLrqFT7WA/2080ab3f-6fb0-4525-9fe5-2b14ea0ceb00/width=450/00060-1313536436.jpeg" alt="Bot Character" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-card via-card/50 to-transparent"></div>
                        
                        <div class="absolute top-4 left-4 flex gap-2">
                            <span class="tag-new px-3 py-1 rounded-full text-xs font-bold text-white shadow-lg">BARU</span>
                        </div>
                        
                        <div class="absolute top-4 right-4">
                            <span class="px-2 py-1 rounded-lg bg-black/50 backdrop-blur-sm text-xs text-green-400 border border-green-500/30">SFW</span>
                        </div>

                        <div class="absolute bottom-4 left-4 right-4">
                            <h3 class="font-display text-xl font-bold text-white mb-1">Aiden Park</h3>
                            <p class="text-sm text-gray-400 line-clamp-2">Profesor sejarah di universitas yang memiliki rahasia: dia adalah manusia abadi yang hidup selama 500 tahun...</p>
                        </div>
                    </div>
                    
                    <div class="p-5">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="flex -space-x-2">
                                    <div class="w-8 h-8 rounded-full bg-accent/20 border-2 border-card flex items-center justify-center text-xs text-accent font-bold">1K</div>
                                </div>
                                <span class="text-sm text-gray-400">chats</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                <span class="text-sm font-semibold text-white">4.5</span>
                            </div>
                        </div>
                        
                        <div class="flex gap-2 mb-4">
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Historical</span>
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Supernatural</span>
                            <span class="px-3 py-1 rounded-full bg-white/5 text-xs text-gray-400 border border-white/10">Academic</span>
                        </div>

                        <a href="https://janitorai.com/characters/xxx" target="_blank" class="block w-full py-3 rounded-xl bg-white/5 hover:bg-primary hover:text-white text-gray-300 text-center text-sm font-semibold transition-all border border-white/10 hover:border-primary">
                            Chat Sekarang
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Coming Soon Section -->
    <section id="upcoming" class="py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-primary/5 to-transparent pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 mb-6">
                    <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>
                    <span class="text-sm text-gray-300">In Development</span>
                </div>
                <h2 class="font-display text-3xl md:text-4xl font-bold text-white mb-4">Coming Soon</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">Karakter-karakter baru yang sedang dalam tahap pengembangan. Follow untuk mendapatkan notifikasi saat mereka live!</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <!-- Coming Soon Card 1 -->
                <div class="group relative rounded-2xl overflow-hidden glass-card border border-white/10 hover:border-primary/50 transition-all duration-500">
                    <div class="relative h-48 overflow-hidden opacity-60 group-hover:opacity-80 transition-opacity">
                        <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-secondary/20 animate-pulse"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-card via-card/80 to-transparent"></div>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-display text-lg font-bold text-white">Yuki Mori</h3>
                            <span class="tag-upcoming px-3 py-1 rounded-full text-xs font-bold text-white">SOON</span>
                        </div>
                        <p class="text-sm text-gray-400 mb-4 line-clamp-2">Samurai wanita dari era Edo yang terbangun di era modern setelah tertidur selama 400 tahun dalam es ajaib.</p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex gap-2">
                                <span class="px-2 py-1 rounded bg-white/5 text-xs text-gray-500">Historical</span>
                                <span class="px-2 py-1 rounded bg-white/5 text-xs text-gray-500">Action</span>
                            </div>
                            <button class="text-primary hover:text-white transition-colors" onclick="notifyMe('Yuki Mori')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </button>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-white/5">
                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Est. Release: 2 minggu lagi</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Coming Soon Card 2 -->
                <div class="group relative rounded-2xl overflow-hidden glass-card border border-white/10 hover:border-primary/50 transition-all duration-500">
                    <div class="relative h-48 overflow-hidden opacity-60 group-hover:opacity-80 transition-opacity">
                        <div class="absolute inset-0 bg-gradient-to-br from-secondary/20 to-accent/20 animate-pulse" style="animation-delay: 0.5s;"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-card via-card/80 to-transparent"></div>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-display text-lg font-bold text-white">Dr. Elena Voss</h3>
                            <span class="tag-upcoming px-3 py-1 rounded-full text-xs font-bold text-white">SOON</span>
                        </div>
                        <p class="text-sm text-gray-400 mb-4 line-clamp-2">Ilmuwan jenius yang menciptakan AI pertama yang memiliki kesadaran diri — dan sekarang AI itu hilang.</p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex gap-2">
                                <span class="px-2 py-1 rounded bg-white/5 text-xs text-gray-500">Sci-Fi</span>
                                <span class="px-2 py-1 rounded bg-white/5 text-xs text-gray-500">Thriller</span>
                            </div>
                            <button class="text-primary hover:text-white transition-colors" onclick="notifyMe('Dr. Elena Voss')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </button>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-white/5">
                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Est. Release: 1 bulan lagi</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Coming Soon Card 3 -->
                <div class="group relative rounded-2xl overflow-hidden glass-card border border-white/10 hover:border-primary/50 transition-all duration-500">
                    <div class="relative h-48 overflow-hidden opacity-60 group-hover:opacity-80 transition-opacity">
                        <div class="absolute inset-0 bg-gradient-to-br from-accent/20 to-primary/20 animate-pulse" style="animation-delay: 1s;"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-card via-card/80 to-transparent"></div>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-display text-lg font-bold text-white">Rex "Phantom" Steele</h3>
                            <span class="tag-upcoming px-3 py-1 rounded-full text-xs font-bold text-white">SOON</span>
                        </div>
                        <p class="text-sm text-gray-400 mb-4 line-clamp-2">Mantan agen rahasia yang kini bekerja sebagai detektif swasta. Memiliki masa lalu kelam yang menghantuinya.</p>
                        
                        <div class="flex items-center justify-between">
                            <div class="flex gap-2">
                                <span class="px-2 py-1 rounded bg-white/5 text-xs text-gray-500">Noir</span>
                                <span class="px-2 py-1 rounded bg-white/5 text-xs text-gray-500">Mystery</span>
                            </div>
                            <button class="text-primary hover:text-white transition-colors" onclick="notifyMe('Rex Steele')">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </button>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-white/5">
                            <div class="flex items-center gap-2 text-xs text-gray-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Est. Release: 3 minggu lagi</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- About / CTA Section -->
    <section id="about" class="py-20 relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="glass-card rounded-3xl p-8 md:p-12 border border-white/10 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-primary via-secondary to-accent"></div>
                
                <h2 class="font-display text-3xl md:text-4xl font-bold text-white mb-6">Mari Berkolaborasi</h2>
                <p class="text-gray-400 mb-8 max-w-xl mx-auto leading-relaxed">
                    Saya selalu terbuka untuk ide-ide kreatif, request karakter, atau kolaborasi. Jika kamu punya konsep menarik, jangan ragu untuk menghubungi saya!
                </p>
                
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="https://janitorai.com/profile/xxx" target="_blank" class="px-8 py-4 rounded-full bg-gradient-to-r from-primary to-secondary text-white font-semibold hover:shadow-xl hover:shadow-primary/30 transition-all transform hover:scale-105">
                        Lihat Profil Janitor AI
                    </a>
                    <a href="#" class="px-8 py-4 rounded-full border border-white/20 text-white font-semibold hover:bg-white/5 transition-all">
                        Kirim Request
                    </a>
                </div>

                <div class="mt-10 pt-8 border-t border-white/5 flex flex-col md:flex-row items-center justify-center gap-6 text-sm text-gray-500">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Update Berkala</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Karakter Berkualitas</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Terbuka untuk Feedback</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/5 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="font-display font-bold text-lg text-white">
                        Bot<span class="gradient-text">Creator</span>
                    </span>
                </div>
                
                <div class="flex items-center gap-6 text-sm text-gray-500">
                    <span> Janitor AI Bot Creator</span>
                    <span class="hidden md:inline">•</span>
                    <span class="hidden md:inline">Dibuat dengan dedikasi untuk komunitas</span>
                </div>

                <div class="flex items-center gap-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-white/5 hover:bg-primary/20 flex items-center justify-center text-gray-400 hover:text-primary transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                        </svg>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white/5 hover:bg-primary/20 flex items-center justify-center text-gray-400 hover:text-primary transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-8 right-8 transform translate-y-20 opacity-0 transition-all duration-300 z-50">
        <div class="glass-card px-6 py-4 rounded-xl border border-primary/30 shadow-xl shadow-primary/10 flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center">
                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-semibold text-white" id="toast-title">Notifikasi Aktif</p>
                <p class="text-xs text-gray-400" id="toast-message">Kamu akan diberitahu saat bot ini live!</p>
            </div>
        </div>
    </div>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('glass-card', 'border-b', 'border-white/5');
            } else {
                navbar.classList.remove('glass-card', 'border-b', 'border-white/5');
            }
        });

        // Filter functionality
        const filterBtns = document.querySelectorAll('.filter-btn');
        const botCards = document.querySelectorAll('.bot-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Update active state
                filterBtns.forEach(b => {
                    b.classList.remove('bg-primary', 'text-white');
                    b.classList.add('bg-white/5', 'text-gray-400');
                });
                btn.classList.remove('bg-white/5', 'text-gray-400');
                btn.classList.add('bg-primary', 'text-white');

                const filter = btn.getAttribute('data-filter');

                botCards.forEach(card => {
                    if (filter === 'all') {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'scale(1)';
                        }, 50);
                    } else {
                        const categories = card.getAttribute('data-category');
                        if (categories && categories.includes(filter)) {
                            card.style.display = 'block';
                            setTimeout(() => {
                                card.style.opacity = '1';
                                card.style.transform = 'scale(1)';
                            }, 50);
                        } else {
                            card.style.opacity = '0';
                            card.style.transform = 'scale(0.9)';
                            setTimeout(() => {
                                card.style.display = 'none';
                            }, 300);
                        }
                    }
                });
            });
        });

        // Toast notification
        function notifyMe(botName) {
            const toast = document.getElementById('toast');
            const toastTitle = document.getElementById('toast-title');
            
            toastTitle.textContent = `"${botName}" - Notifikasi Aktif`;
            
            toast.classList.remove('translate-y-20', 'opacity-0');
            
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3000);
        }

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.bot-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = `all 0.6s ease ${index * 0.1}s`;
            observer.observe(card);
        });
    </script>
</body>
</html>