@extends('user.layouts.app')

@section('title', 'About Us')

@section('content')

<!-- Hero Section -->
<section class="relative h-[70vh] flex items-center justify-center parallax"
    style="background-image: url('{{ asset('assets/images/bg-about.jpg') }}')">
    <div class="absolute inset-0 bg-black/60"></div>

    <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-4xl md:text-6xl font-bold mb-4" data-aos="fade-up">
            Tentang Agam Coffee
        </h1>
        <p class="max-w-2xl mx-auto text-lg text-gray-200" data-aos="fade-up" data-aos-delay="200">
            Lebih dari sekadar kopi — kami menyajikan pengalaman, cerita, dan cita rasa terbaik.
        </p>
    </div>
</section>

<!-- About Content -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 grid md:grid-cols-2 gap-12 items-center">

        <!-- Text -->
        <div data-aos="fade-right">
            <h2 class="text-3xl font-bold mb-6 text-gray-800">
                Cerita di Balik Agam Coffee
            </h2>
            <p class="text-gray-600 mb-4 leading-relaxed">
                Agam Coffee berdiri dengan semangat menghadirkan kopi berkualitas tinggi
                dari biji kopi pilihan Nusantara. Kami percaya bahwa secangkir kopi
                bukan hanya minuman, tetapi juga sebuah pengalaman yang menyatukan cerita,
                budaya, dan kebersamaan.
            </p>
            <p class="text-gray-600 leading-relaxed">
                Dengan barista berpengalaman dan proses penyeduhan yang konsisten,
                kami berkomitmen untuk menyajikan rasa terbaik di setiap cangkir,
                baik untuk dinikmati sendiri maupun bersama orang terdekat.
            </p>
        </div>

        <!-- Image -->
        <div data-aos="fade-left">
            <img src="{{ asset('assets/images/about-coffee.png') }}"
                alt="Coffee Shop"
                class="rounded-2xl shadow-lg hover-lift">
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-12" data-aos="fade-up">Visi & Misi</h2>

        <div class="grid md:grid-cols-2 gap-10">
            <!-- Vision -->
            <div class="bg-gray-50 p-8 rounded-2xl shadow hover-lift" data-aos="fade-up">
                <h3 class="text-2xl font-semibold mb-4 text-amber-500">Visi</h3>
                <p class="text-gray-600">
                    Menjadi coffee shop lokal yang dikenal luas karena kualitas,
                    kenyamanan, dan pengalaman kopi yang autentik.
                </p>
            </div>

            <!-- Mission -->
            <div class="bg-gray-50 p-8 rounded-2xl shadow hover-lift" data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-2xl font-semibold mb-4 text-amber-500">Misi</h3>
                <ul class="text-gray-600 space-y-2 text-left list-disc list-inside">
                    <li>Menyajikan kopi berkualitas dari petani lokal.</li>
                    <li>Memberikan pelayanan terbaik dan ramah.</li>
                    <li>Menciptakan ruang nyaman untuk berkumpul dan berkarya.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="py-20 gradient-bg text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-12" data-aos="fade-up">Nilai Kami</h2>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="p-6 bg-white/10 rounded-2xl" data-aos="fade-up">
                <h3 class="text-xl font-semibold mb-3 text-amber-400">Kualitas</h3>
                <p class="text-gray-200">
                    Mengutamakan kualitas dari bahan hingga penyajian.
                </p>
            </div>
            <div class="p-6 bg-white/10 rounded-2xl" data-aos="fade-up" data-aos-delay="150">
                <h3 class="text-xl font-semibold mb-3 text-amber-400">Kenyamanan</h3>
                <p class="text-gray-200">
                    Menciptakan suasana yang hangat dan nyaman bagi setiap pengunjung.
                </p>
            </div>
            <div class="p-6 bg-white/10 rounded-2xl" data-aos="fade-up" data-aos-delay="300">
                <h3 class="text-xl font-semibold mb-3 text-amber-400">Kebersamaan</h3>
                <p class="text-gray-200">
                    Menjadikan kopi sebagai medium untuk berbagi cerita dan inspirasi.
                </p>
            </div>
        </div>
    </div>
</section>

@endsection
