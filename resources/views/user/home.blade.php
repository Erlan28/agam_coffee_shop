@extends('user.layouts.app')

@section('title', 'Home - Premium Coffee Experience')

@section('content')

<!-- HERO SECTION -->
<section class="relative h-screen overflow-hidden">
    <!-- Background Video/Image -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-linear-to-r from-gray-900/90 to-gray-900/70 z-10"></div>
        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1920" 
             alt="Coffee Background" 
             class="w-full h-full object-cover">
    </div>

    <!-- Coffee Beans Animation -->
    <div class="absolute inset-0 z-0">
        <svg class="coffee-bean" style="top: 10%; left: 10%; width: 60px;" viewBox="0 0 100 100" fill="#cfa670">
            <ellipse cx="50" cy="50" rx="30" ry="45" transform="rotate(45 50 50)"/>
        </svg>
        <svg class="coffee-bean" style="top: 70%; left: 80%; width: 80px; animation-delay: 2s;" viewBox="0 0 100 100" fill="#cfa670">
            <ellipse cx="50" cy="50" rx="30" ry="45" transform="rotate(45 50 50)"/>
        </svg>
        <svg class="coffee-bean" style="top: 40%; right: 15%; width: 50px; animation-delay: 4s;" viewBox="0 0 100 100" fill="#cfa670">
            <ellipse cx="50" cy="50" rx="30" ry="45" transform="rotate(45 50 50)"/>
        </svg>
    </div>

    <!-- Hero Content -->
    <div class="relative z-20 h-full flex items-center">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl" data-aos="fade-up">
                <div class="mb-6">
                    <span class="inline-block bg-amber-500/20 backdrop-blur-sm text-amber-400 px-6 py-2 rounded-full text-sm font-semibold border border-amber-500/30">
                        ☕ Welcomfe to Premium Coffee Experience
                    </span>
                </div>
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                    Rasakan Kenikmatan
                    <span class="text-gradient block">Kopi Nusantara</span>
                </h1>
                <p class="text-xl md:text-2xl text-gray-300 mb-8 leading-relaxed">
                    Setiap tegukan adalah petualangan rasa. Dibuat dengan cinta oleh barista profesional dari biji kopi pilihan terbaik.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#menu" class="group bg-amber-500 hover:bg-amber-600 text-gray-900 px-8 py-4 rounded-full font-bold text-lg transition-all duration-300 transform hover:scale-105 glow inline-flex items-center">
                        Pesan Sekarang
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                    <a href="#about" class="bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white px-8 py-4 rounded-full font-bold text-lg transition-all duration-300 border-2 border-white/30 inline-flex items-center">
                        Lihat Menu
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-8 mt-16" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-amber-500 mb-2">500+</div>
                        <div class="text-gray-400">Happy Customers</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-amber-500 mb-2">50+</div>
                        <div class="text-gray-400">Menu Varieties</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-amber-500 mb-2">4.9</div>
                        <div class="text-gray-400">Rating ⭐</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20 animate-bounce">
        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
        </svg>
    </div>
</section>

<!-- FEATURES SECTION -->
<section class="py-20 bg-white relative overflow-hidden">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-amber-600 font-semibold text-lg">Why Choose Us</span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mt-2 mb-4">
                Keunggulan <span class="text-gradient">Coffee Shop</span> Kami
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Kami berkomitmen memberikan pengalaman terbaik untuk setiap pelanggan
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="group bg-white p-8 rounded-2xl shadow-lg hover-lift border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Biji Kopi Premium</h3>
                <p class="text-gray-600 leading-relaxed">
                    Dipilih langsung dari kebun kopi terbaik Nusantara dengan standar kualitas internasional.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="group bg-white p-8 rounded-2xl shadow-lg hover-lift border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Barista Profesional</h3>
                <p class="text-gray-600 leading-relaxed">
                    Tim barista bersertifikat yang passionate dan berpengalaman lebih dari 10 tahun.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="group bg-white p-8 rounded-2xl shadow-lg hover-lift border border-gray-100" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Pelayanan Cepat</h3>
                <p class="text-gray-600 leading-relaxed">
                    Pesanan Anda diproses dengan cepat tanpa mengurangi kualitas dan cita rasa.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="about" class="py-20 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white relative overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div data-aos="fade-right">
                <span class="text-amber-400 font-semibold text-lg">About Us</span>
                <h2 class="text-4xl md:text-5xl font-bold mt-2 mb-6">
                    Cerita di Balik Secangkir Kopi Kami
                </h2>
                <p class="text-gray-300 text-lg leading-relaxed mb-6">
                    Coffee Shop kami menyajikan kopi pilihan dari biji terbaik Nusantara, diracik oleh barista profesional untuk menemani hari-harimu. Setiap tegukan adalah komitmen kami untuk kualitas dan kepuasan.
                </p>
                <p class="text-gray-300 text-lg leading-relaxed mb-8">
                    Dengan suasana yang nyaman dan pelayanan ramah, kami menciptakan ruang sempurna untuk bekerja, bersantai, atau bertemu dengan teman.
                </p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-white/5 backdrop-blur-sm p-6 rounded-xl border border-white/10">
                        <div class="text-3xl font-bold text-amber-400 mb-2">10+</div>
                        <div class="text-gray-400">Years Experience</div>
                    </div>
                    <div class="bg-white/5 backdrop-blur-sm p-6 rounded-xl border border-white/10">
                        <div class="text-3xl font-bold text-amber-400 mb-2">100%</div>
                        <div class="text-gray-400">Arabica Beans</div>
                    </div>
                </div>
            </div>

            <div class="relative" data-aos="fade-left">
                <div class="grid grid-cols-2 gap-4">
                    <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?w=400" 
                         alt="Coffee" 
                         class="rounded-2xl shadow-2xl hover-lift w-full h-64 object-cover">
                    <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=400" 
                         alt="Barista" 
                         class="rounded-2xl shadow-2xl hover-lift w-full h-64 object-cover mt-8">
                </div>
                <div class="absolute -bottom-6 -right-6 bg-amber-500 text-gray-900 p-6 rounded-2xl shadow-2xl max-w-xs">
                    <div class="flex items-center mb-2">
                        <svg class="w-5 h-5 text-gray-900" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        <span class="ml-2 font-bold">4.9/5.0</span>
                    </div>
                    <p class="text-sm font-semibold">"Best coffee in town!"</p>
                    <p class="text-xs mt-1">- 500+ Reviews</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MENU SECTION -->
<section id="menu" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-amber-600 font-semibold text-lg">Our Menu</span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mt-2 mb-4">
                Menu <span class="text-gradient">Unggulan</span> Kami
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Pilihan menu terbaik dengan rasa yang autentik dan kualitas premium
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach ($menus as $menu)
            <div class="group bg-white rounded-2xl overflow-hidden shadow-lg hover-lift" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="relative overflow-hidden h-64">
                    <img src="{{ asset('storage/' . $menu->image) }}" 
                         alt="{{ $menu->name }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    
                    <!-- Quick View Button -->
                    <button class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white text-gray-900 px-6 py-3 rounded-full font-semibold opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-amber-500">
                        Quick View
                    </button>

                    <!-- Badge -->
                    <div class="absolute top-4 right-4 bg-amber-500 text-gray-900 px-3 py-1 rounded-full text-sm font-bold">
                        ⭐ Best Seller
                    </div>
                </div>

                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-amber-600 transition-colors">
                        {{ $menu->name }}
                    </h3>
                    <p class="text-gray-600 mb-4 text-sm line-clamp-2">
                        Premium coffee dengan biji pilihan terbaik
                    </p>
                    <div class="flex items-center justify-between">
                        <div class="text-2xl font-bold text-amber-600">
                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                        </div>
                        <button class="bg-gray-900 hover:bg-amber-500 text-white px-4 py-2 rounded-lg font-semibold transition-colors duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12" data-aos="fade-up">
            <a href="/menu" class="inline-flex items-center bg-amber-500 hover:bg-amber-600 text-gray-900 px-8 py-4 rounded-full font-bold text-lg transition-all duration-300 transform hover:scale-105 glow">
                Lihat Semua Menu
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- GALLERY PREVIEW -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-amber-600 font-semibold text-lg">Gallery</span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mt-2 mb-4">
                Suasana & <span class="text-gradient">Moments</span>
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Lihat suasana nyaman dan menu favorit dari coffee shop kami
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4" data-aos="fade-up">
            @for ($i = 1; $i <= 8; $i++)
            <div class="group relative overflow-hidden rounded-2xl shadow-lg hover-lift h-64 cursor-pointer">
                <img src="https://images.unsplash.com/photo-{{ 1495474472287 + $i }}?w=400" 
                     alt="Gallery {{ $i }}" 
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="absolute bottom-0 left-0 right-0 p-4 text-white transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                        <h4 class="font-bold text-lg">Coffee Moment</h4>
                        <p class="text-sm text-gray-300">Beautiful atmosphere</p>
                    </div>
                </div>
                <div class="absolute top-4 right-4 bg-white/20 backdrop-blur-sm p-2 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>
            @endfor
        </div>

        <div class="text-center mt-12" data-aos="fade-up">
            <a href="/gallery" class="inline-flex items-center bg-gray-900 hover:bg-amber-500 text-white px-8 py-4 rounded-full font-bold text-lg transition-all duration-300">
                Lihat Gallery Lengkap
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="py-20 gradient-bg text-white relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full opacity-10">
        <div class="absolute top-10 left-10 w-32 h-32 border-4 border-amber-500 rounded-full"></div>
        <div class="absolute bottom-10 right-10 w-48 h-48 border-4 border-amber-500 rounded-full"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-amber-400 font-semibold text-lg">Testimonials</span>
            <h2 class="text-4xl md:text-5xl font-bold mt-2 mb-4">
                Apa Kata <span class="text-amber-400">Pelanggan</span> Kami
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ([
                ['name' => 'Andi Wijaya', 'role' => 'Coffee Enthusiast', 'text' => 'Kopi terbaik yang pernah saya coba! Suasana nyaman dan pelayanan ramah membuat saya selalu kembali.'],
                ['name' => 'Siti Rahmawati', 'role' => 'Food Blogger', 'text' => 'Tempat favorit untuk bekerja. WiFi cepat, kopi enak, dan suasana yang mendukung produktivitas!'],
                ['name' => 'Budi Santoso', 'role' => 'Regular Customer', 'text' => 'Barista yang profesional dan passionate. Setiap pesanan selalu sempurna. Highly recommended!']
            ] as $index => $testimonial)
            <div class="bg-white/10 backdrop-blur-sm p-8 rounded-2xl border border-white/20 hover-lift" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="flex items-center mb-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-amber-600 rounded-full flex items-center justify-center text-2xl font-bold">
                        {{ substr($testimonial['name'], 0, 1) }}
                    </div>
                    <div class="ml-4">
                        <h4 class="font-bold text-lg">{{ $testimonial['name'] }}</h4>
                        <p class="text-amber-400 text-sm">{{ $testimonial['role'] }}</p>
                    </div>
                </div>
                <div class="flex mb-4">
                    @for ($i = 0; $i < 5; $i++)
                    <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endfor
                </div>
                <p class="text-gray-200 leading-relaxed">
                    "{{ $testimonial['text'] }}"
                </p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CONTACT INFO -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-3xl overflow-hidden shadow-2xl">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <div class="p-12 lg:p-16" data-aos="fade-right">
                    <span class="text-amber-400 font-semibold text-lg">Contact Us</span>
                    <h2 class="text-4xl md:text-5xl font-bold text-white mt-2 mb-6">
                        Kunjungi <span class="text-amber-400">Coffee Shop</span> Kami
                    </h2>
                    <p class="text-gray-300 text-lg mb-8">
                        Kami siap melayani Anda dengan pengalaman kopi terbaik. Datang dan rasakan perbedaannya!
                    </p>

                    <div class="space-y-6">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-amber-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-white font-bold mb-1">Address</h4>
                                <p class="text-gray-300">Jl. Kopi Nusantara No. 12<br>Jakarta, Indonesia 10110</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-amber-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-white font-bold mb-1">Phone</h4>
                                <p class="text-gray-300">0812-3456-7890</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-amber-500 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-gray-900" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-white font-bold mb-1">Social Media</h4>
                                <p class="text-gray-300">@coffeeshop</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-8 border-t border-white/20">
                        <h4 class="text-white font-bold mb-3">Opening Hours</h4>
                        <div class="space-y-2 text-gray-300">
                            <div class="flex justify-between">
                                <span>Monday - Friday</span>
                                <span class="text-amber-400 font-semibold">07:00 - 22:00</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Saturday - Sunday</span>
                                <span class="text-amber-400 font-semibold">08:00 - 23:00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative h-full min-h-[400px]" data-aos="fade-left">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.8195613!3d-6.194830400000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5d2e764b12d%3A0x3d2ad6e1e0e9bcc8!2sNational%20Monument!5e0!3m2!1sen!2sid!4v1234567890" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy"
                            class="absolute inset-0">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="py-20 gradient-bg text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <img src="https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=1920" 
             alt="Coffee Pattern" 
             class="w-full h-full object-cover">
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto text-center" data-aos="zoom-in">
            <h2 class="text-4xl md:text-6xl font-bold mb-6">
                Siap Untuk Menikmati<br>
                <span class="text-amber-400">Kopi Terbaik?</span>
            </h2>
            <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                Pesan sekarang dan rasakan pengalaman kopi premium yang tak terlupakan. Dibuat dengan cinta, disajikan dengan senyuman.
            </p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="#menu" class="bg-amber-500 hover:bg-amber-600 text-gray-900 px-10 py-4 rounded-full font-bold text-lg transition-all duration-300 transform hover:scale-105 glow inline-flex items-center">
                    Pesan Sekarang
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </a>
                <a href="/contact" class="bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white px-10 py-4 rounded-full font-bold text-lg transition-all duration-300 border-2 border-white/30">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

@endsection