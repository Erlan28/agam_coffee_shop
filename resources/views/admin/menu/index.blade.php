@extends('layouts.admin')

@section('page-title', 'Manajemen Menu')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h3 class="text-xl font-bold text-gray-800">Daftar Menu</h3>
    <a href="{{ route('admin.menu.create') }}" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2 px-4 rounded-lg flex items-center gap-2 transition">
        <i class="fas fa-plus"></i>Tambah Menu
    </a>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gradient-to-r from-gray-100 to-gray-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">Menu</th>
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">Deskripsi</th>
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">Kategori</th>
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">Harga</th>
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">Status</th>
                    <th class="px-6 py-4 text-center text-gray-700 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $menu)
                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-12 h-12 rounded-lg object-cover">
                                @else
                                    <div class="w-12 h-12 rounded-lg bg-gray-300 flex items-center justify-center">
                                        <i class="fas fa-image text-gray-600"></i>
                                    </div>
                                @endif
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $menu->name }}</p>
                                    <p class="text-xs text-gray-500">ID: {{ $menu->id }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-700">{{ Str::limit($menu->description, 40) }}</td>
                        <td class="px-6 py-4 text-gray-700 capitalize">{{ $menu->category }}</td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-amber-600">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($menu->is_available)
                                <span class="inline-flex items-center gap-1 bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-check-circle"></i> Tersedia
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-times-circle"></i> Habis
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.menu.edit', $menu) }}" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-1 px-3 rounded-lg text-sm transition flex items-center gap-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.menu.destroy', $menu) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-semibold py-1 px-3 rounded-lg text-sm transition flex items-center gap-1">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <i class="fas fa-inbox text-4xl text-gray-400"></i>
                                <p class="text-gray-500">Belum ada menu</p>
                                <a href="{{ route('admin.menu.create') }}" class="text-amber-600 hover:text-amber-700 font-semibold">Tambah menu sekarang</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
