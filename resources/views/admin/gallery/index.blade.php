@extends('layouts.admin')

@section('page-title', 'Manajemen Gallery')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h3 class="text-xl font-bold text-gray-800">Daftar Foto Gallery</h3>
    <a href="{{ route('admin.gallery.create') }}" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2 px-4 rounded-lg flex items-center gap-2 transition">
        <i class="fas fa-plus"></i>Tambah Foto
    </a>
</div>

@if($galleries->isEmpty())
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <i class="fas fa-images text-5xl text-gray-300 mb-4"></i>
        <p class="text-gray-500 text-lg">Belum ada foto di gallery</p>
        <p class="text-gray-400 text-sm mt-2">Mulai dengan menambahkan foto baru</p>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($galleries as $gallery)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                <div class="relative overflow-hidden bg-gray-200 h-48">
                    <img src="{{ asset('storage/'.$gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover hover:scale-105 transition">
                </div>
                <div class="p-4">
                    @if($gallery->title)
                        <p class="font-semibold text-gray-800 text-sm truncate">{{ $gallery->title }}</p>
                        <p class="text-xs text-gray-500 mt-1">ID: {{ $gallery->id }}</p>
                    @else
                        <p class="text-xs text-gray-400 italic">Tanpa judul</p>
                    @endif
                    <p class="text-xs text-gray-400 mt-2">{{ $gallery->created_at->format('d M Y') }}</p>
                </div>
                <div class="px-4 py-3 border-t border-gray-200 flex gap-2">
                    <a href="{{ asset('storage/'.$gallery->image) }}" target="_blank" class="flex-1 bg-blue-50 hover:bg-blue-100 text-blue-600 text-xs font-semibold py-2 px-3 rounded-lg text-center transition flex items-center justify-center gap-1">
                        <i class="fas fa-eye"></i>Lihat
                    </a>
                    <form method="POST" action="{{ route('admin.gallery.destroy', $gallery) }}" class="flex-1" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold py-2 px-3 rounded-lg transition flex items-center justify-center gap-1">
                            <i class="fas fa-trash"></i>Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
