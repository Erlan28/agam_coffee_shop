@extends('user.layouts.app')

@section('title', 'Our Menu - Premium Coffee Experience')

@section('content')

<section class="relative py-20 bg-gray-900 overflow-hidden">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1920" 
             class="w-full h-full object-cover opacity-30" alt="Menu Header">
        <div class="absolute inset-0 bg-gradient-to-b from-gray-900/50 to-gray-900"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10 text-center">
        <h1 class="text-5xl md:text-6xl font-bold text-white mb-4" data-aos="fade-down">
            Our <span class="text-gradient">Menu</span>
        </h1>
        <p class="text-gray-300 text-lg max-w-2xl mx-auto" data-aos="fade-up">
            Jelajahi pilihan kopi terbaik Nusantara dan hidangan pendamping spesial kami.
        </p>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        @if(!empty($searchQuery))
        <div class="mb-8 p-4 bg-amber-50 border border-amber-200 rounded-2xl" data-aos="fade-up">
            <p class="text-gray-700">
                Hasil pencarian untuk <strong class="text-amber-700">"{{ e($searchQuery) }}"</strong>
                — {{ $menus->total() }} item ditemukan.
            </p>
        </div>
        @endif

        <div class="flex flex-wrap justify-center gap-4 mb-12" data-aos="fade-up">
            <button class="filter-btn px-6 py-2 rounded-full bg-amber-500 text-gray-900 font-bold shadow-lg" data-filter="all">
                All Menu
            </button>

            <button class="filter-btn px-6 py-2 rounded-full bg-white text-gray-600 font-semibold hover:bg-amber-500 hover:text-gray-900 transition-all" data-filter="coffee">
                Coffee
            </button>

            <button class="filter-btn px-6 py-2 rounded-full bg-white text-gray-600 font-semibold hover:bg-amber-500 hover:text-gray-900 transition-all" data-filter="non-coffee">
                Non-Coffee
            </button>

            <button class="filter-btn px-6 py-2 rounded-full bg-white text-gray-600 font-semibold hover:bg-amber-500 hover:text-gray-900 transition-all" data-filter="pastry">
                Pastry
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse ($menus as $menu)
            <div class="menu-item group bg-white rounded-3xl overflow-hidden shadow-md hover-lift transition-all duration-300 border border-gray-100" data-category="{{ $menu->category }}"
                data-aos="fade-up"
                data-aos-delay="{{ $loop->index * 50 }}">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ asset('storage/' . $menu->image) }}" 
                         alt="{{ $menu->name }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-4 py-1 rounded-full shadow-sm">
                        <span class="text-amber-600 font-bold text-sm">
                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                        </span>
                    </div>

                    @if($menu->is_best_seller) {{-- Asumsi ada field ini --}}
                    <div class="absolute top-4 right-4 bg-amber-500 text-gray-900 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                        ⭐ Best Seller
                    </div>
                    @endif
                </div>

                <div class="p-6">
                    <div class="mb-4">
                        <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-amber-600 transition-colors">
                            {{ $menu->name }}
                        </h3>
                        <p class="text-gray-500 text-sm line-clamp-2 leading-relaxed">
                            {{ $menu->description ?? 'Nikmati sensasi rasa autentik dari bahan-bahan pilihan berkualitas tinggi.' }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                        <div class="flex flex-col">
                            <span class="text-xs text-gray-400 uppercase font-semibold tracking-tighter">Price</span>
                            <span class="text-xl font-bold text-gray-900">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                        </div>
                        
                        <form action="{{ route('cart.add', $menu->id) }}" method="POST">
                            @csrf
                            <button
                                class="w-12 h-12 bg-gray-900 hover:bg-amber-500 text-white hover:text-gray-900 rounded-2xl flex items-center justify-center transition-all duration-300 shadow-lg shadow-gray-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-20">
                <div class="text-gray-400 mb-4 text-6xl">☕</div>
                <h3 class="text-2xl font-bold text-gray-900">Menu belum tersedia</h3>
                <p class="text-gray-500">Silakan kembali lagi nanti untuk melihat koleksi terbaru kami.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 rounded-[2rem] p-10 md:p-16 relative overflow-hidden shadow-2xl">
            <div class="absolute -right-10 -top-10 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="text-center md:text-left">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4">
                        Tidak Menemukan yang Anda Cari?
                    </h2>
                    <p class="text-gray-900/80 text-lg font-medium">
                        Hubungi kami untuk pesanan khusus atau reservasi tempat.
                    </p>
                </div>
                <a href="/contact" class="bg-gray-900 text-white px-10 py-4 rounded-full font-bold text-lg hover:bg-gray-800 transition-all transform hover:scale-105 shadow-xl">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const buttons = document.querySelectorAll('.filter-btn');
        const items = document.querySelectorAll('.menu-item');

        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;

                // Update button styles
                buttons.forEach(b => {
                    b.classList.remove('bg-amber-500', 'text-gray-900', 'shadow-lg');
                    b.classList.add('bg-white', 'text-gray-600');
                });

                btn.classList.remove('bg-white', 'text-gray-600');
                btn.classList.add('bg-amber-500', 'text-gray-900', 'shadow-lg');

                // Filter menu items
                items.forEach(item => {
                    const itemCategory = item.dataset.category.toLowerCase().trim();
                    if (filter === 'all' || itemCategory === filter) {
                        item.style.display = '';
                        item.classList.add('animate-fadeIn');
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // Set "All Menu" as active on page load
        const allBtn = document.querySelector('[data-filter="all"]');
        if (allBtn) {
            allBtn.click();
        }
    });
</script>

@endsection