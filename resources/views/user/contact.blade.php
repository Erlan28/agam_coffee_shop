@extends('user.layouts.app')

@section('title', 'Contact Us - Agam Coffee')

@section('content')

<!-- Hero Section -->
<section class="relative py-20 bg-gray-900 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1920"
             class="w-full h-full object-cover opacity-30" alt="Contact Header">
        <div class="absolute inset-0 bg-gradient-to-b from-gray-900/50 to-gray-900"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10 text-center">
        <h1 class="text-5xl md:text-6xl font-bold text-white mb-4" data-aos="fade-down">
            Hubungi <span class="text-gradient">Kami</span>
        </h1>
        <p class="text-gray-300 text-lg max-w-2xl mx-auto" data-aos="fade-up">
            Punya pertanyaan, saran, atau ingin reservasi? Kirim pesan dan kami akan membalas segera.
        </p>
    </div>
</section>

<!-- Contact Form & Info -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        @if(session('success'))
        <div class="mb-8 p-4 bg-green-50 border border-green-200 rounded-2xl text-green-800" data-aos="fade-up">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="mb-8 p-4 bg-red-50 border border-red-200 rounded-2xl text-red-800" data-aos="fade-up">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="grid lg:grid-cols-2 gap-12 items-start max-w-6xl mx-auto">
            <!-- Form -->
            <div class="bg-white rounded-3xl shadow-lg p-8 md:p-10 hover-lift border border-gray-100" data-aos="fade-right">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Kirim Pesan</h2>
                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                               class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition"
                               placeholder="Nama Anda" required>
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition"
                               placeholder="email@contoh.com" required>
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">Pesan</label>
                        <textarea name="message" id="message" rows="5"
                                  class="w-full px-4 py-3 rounded-2xl border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none transition resize-none"
                                  placeholder="Tulis pesan Anda..." required>{{ old('message') }}</textarea>
                    </div>
                    <button type="submit"
                            class="w-full bg-amber-500 hover:bg-amber-600 text-gray-900 font-bold py-4 px-6 rounded-2xl transition-all duration-300 transform hover:scale-[1.02] shadow-lg">
                        Kirim Pesan
                    </button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="space-y-6" data-aos="fade-left">
                <div class="bg-white rounded-3xl shadow-lg p-8 border border-gray-100 hover-lift">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                        <span class="w-12 h-12 bg-amber-500/10 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </span>
                        Alamat
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Jl. Raya Terisi<br>
                        Indramayu, Indonesia
                    </p>
                </div>

                <div class="bg-white rounded-3xl shadow-lg p-8 border border-gray-100 hover-lift">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                        <span class="w-12 h-12 bg-amber-500/10 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </span>
                        Telepon
                    </h3>
                    <a href="tel:081234567890" class="text-gray-600 hover:text-amber-600 transition-colors">0812-3456-7890</a>
                </div>

                <div class="bg-white rounded-3xl shadow-lg p-8 border border-gray-100 hover-lift">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                        <span class="w-12 h-12 bg-amber-500/10 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        Jam Operasional
                    </h3>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex justify-between"><span>Senin - Jumat</span><span>07:00 - 22:00</span></li>
                        <li class="flex justify-between"><span>Sabtu</span><span>08:00 - 23:00</span></li>
                        <li class="flex justify-between"><span>Minggu</span><span>08:00 - 22:00</span></li>
                    </ul>
                </div>

                <div class="bg-white rounded-3xl shadow-lg p-8 border border-gray-100 hover-lift">
                    <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                        <span class="w-12 h-12 bg-amber-500/10 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        Email
                    </h3>
                    <a href="mailto:info@agamcoffee.com" class="text-gray-600 hover:text-amber-600 transition-colors">info@agamcoffee.com</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 rounded-[2rem] p-10 md:p-16 relative overflow-hidden shadow-2xl">
            <div class="absolute -right-10 -top-10 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>

            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="text-center md:text-left">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4">
                        Ingin Pesan untuk Acara?
                    </h2>
                    <p class="text-gray-900/80 text-lg font-medium">
                        Hubungi kami untuk catering, reservasi grup, atau kerja sama.
                    </p>
                </div>
                <a href="{{ route('menu.public.index') }}" class="bg-gray-900 text-white px-10 py-4 rounded-full font-bold text-lg hover:bg-gray-800 transition-all transform hover:scale-105 shadow-xl">
                    Lihat Menu
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
