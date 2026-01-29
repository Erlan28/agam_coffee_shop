@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Total Menu -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-amber-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-semibold">Total Menu</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalMenu ?? 0 }}</p>
            </div>
            <i class="fas fa-utensils text-4xl text-amber-400 opacity-20"></i>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-semibold">Total Pesanan</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalOrders ?? 0 }}</p>
            </div>
            <i class="fas fa-shopping-cart text-4xl text-blue-400 opacity-20"></i>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-semibold">Total Pendapatan</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</p>
            </div>
            <i class="fas fa-money-bill-wave text-4xl text-green-400 opacity-20"></i>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm font-semibold">Pesanan Pending</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">{{ $pendingOrders ?? 0 }}</p>
            </div>
            <i class="fas fa-hourglass-half text-4xl text-orange-400 opacity-20"></i>
        </div>
    </div>
</div>

<!-- Recent Items -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Menu -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-amber-600 to-amber-700 px-6 py-4">
            <h3 class="text-white font-bold text-lg">Menu Terbaru</h3>
        </div>
        <div class="p-6">
            @if(isset($recentMenus) && count($recentMenus) > 0)
                <div class="space-y-4">
                    @foreach($recentMenus as $menu)
                        <div class="flex items-center gap-4 pb-4 border-b border-gray-200 last:border-0">
                            @if($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-12 h-12 rounded-lg object-cover">
                            @else
                                <div class="w-12 h-12 rounded-lg bg-gray-300 flex items-center justify-center">
                                    <i class="fas fa-image text-gray-600"></i>
                                </div>
                            @endif
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $menu->name }}</p>
                                <p class="text-amber-600 font-bold">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                            </div>
                            <span class="@if($menu->is_available) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif px-3 py-1 rounded-full text-xs font-semibold">
                                @if($menu->is_available) Tersedia @else Habis @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">Belum ada menu</p>
            @endif
            <div class="mt-6">
                <a href="{{ route('admin.menu.index') }}" class="inline-flex items-center gap-2 text-amber-600 hover:text-amber-700 font-semibold">
                    Lihat Semua Menu <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <h3 class="text-white font-bold text-lg">Aksi Cepat</h3>
        </div>
        <div class="p-6 space-y-3">
            <a href="{{ route('admin.menu.create') }}" class="block w-full bg-amber-600 hover:bg-amber-700 text-white font-semibold py-3 rounded-lg text-center transition">
                <i class="fas fa-plus mr-2"></i>Tambah Menu
            </a>
            <a href="{{ route('admin.menu.index') }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg text-center transition">
                <i class="fas fa-list mr-2"></i>Kelola Menu
            </a>
            <a href="javascript:void(0)" class="block w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg text-center transition">
                <i class="fas fa-eye mr-2"></i>Lihat Pesanan
            </a>
            <a href="javascript:void(0)" class="block w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 rounded-lg text-center transition">
                <i class="fas fa-images mr-2"></i>Kelola Galeri
            </a>
        </div>
    </div>
</div>
@endsection
