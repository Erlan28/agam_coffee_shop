@extends('user.layouts.app')

@section('title', 'Gallery')

@section('content')
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900">Our Gallery</h2>
            <p class="text-gray-600 mt-3">
                Coffee, moments, and our cozy place ☕
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse ($galleries as $gallery)
                <div class="group overflow-hidden rounded-2xl shadow-lg bg-white">
                    <img 
                        src="{{ asset('storage/' . $gallery->image) }}"
                        alt="{{ $gallery->title }}"
                        class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500"
                    >
                    @if ($gallery->title)
                        <div class="p-4 text-center font-semibold text-gray-700">
                            {{ $gallery->title }}
                        </div>
                    @endif
                </div>
            @empty
                <p class="col-span-3 text-center text-gray-500">
                    Gallery belum tersedia.
                </p>
            @endforelse
        </div>

    </div>
</section>
@endsection
