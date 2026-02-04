@extends('layouts.admin')

@section('page-title', 'Profil Admin')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Profile Card -->
    <div class="md:col-span-2">
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="flex items-center gap-6 mb-8">
                <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=d97706&color=fff&size=120" alt="Avatar" class="w-32 h-32 rounded-full shadow-lg">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">{{ Auth::user()->name }}</h2>
                    <p class="text-gray-600 mt-1 flex items-center gap-2">
                        <i class="fas fa-envelope text-amber-600"></i>
                        {{ Auth::user()->email }}
                    </p>
                    <p class="text-gray-600 mt-2 flex items-center gap-2">
                        <i class="fas fa-user-shield text-amber-600"></i>
                        <span class="capitalize">{{ Auth::user()->role ?? 'Admin' }}</span>
                    </p>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Informasi Akun</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                        <span class="text-gray-600">Nama</span>
                        <span class="font-semibold text-gray-800">{{ Auth::user()->name }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                        <span class="text-gray-600">Email</span>
                        <span class="font-semibold text-gray-800">{{ Auth::user()->email }}</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                        <span class="text-gray-600">Role</span>
                        <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-800 px-3 py-1 rounded-full text-sm font-semibold">
                            <i class="fas fa-crown text-amber-600"></i>
                            {{ ucfirst(Auth::user()->role ?? 'Admin') }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                        <span class="text-gray-600">Bergabung Sejak</span>
                        <span class="font-semibold text-gray-800">{{ Auth::user()->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.profile.edit') }}" class="flex-1 bg-amber-600 hover:bg-amber-700 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                    <i class="fas fa-edit"></i>Edit Profil
                </a>
                <a href="{{ route('admin.profile.change-password') }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                    <i class="fas fa-lock"></i>Ubah Password
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Aksi Cepat</h3>
            <div class="space-y-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition text-gray-700 hover:text-amber-600">
                    <i class="fas fa-chart-line text-lg text-amber-600"></i>
                    <span class="font-semibold">Dashboard</span>
                </a>
                <a href="{{ route('admin.menu.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition text-gray-700 hover:text-amber-600">
                    <i class="fas fa-list text-lg text-amber-600"></i>
                    <span class="font-semibold">Kelola Menu</span>
                </a>
                <a href="{{ route('admin.order.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition text-gray-700 hover:text-amber-600">
                    <i class="fas fa-shopping-cart text-lg text-amber-600"></i>
                    <span class="font-semibold">Pesanan</span>
                </a>
                <a href="{{ route('admin.gallery.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition text-gray-700 hover:text-amber-600">
                    <i class="fas fa-images text-lg text-amber-600"></i>
                    <span class="font-semibold">Gallery</span>
                </a>
                <a href="{{ route('admin.contact.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition text-gray-700 hover:text-amber-600">
                    <i class="fas fa-envelope text-lg text-amber-600"></i>
                    <span class="font-semibold">Pesan Masuk</span>
                </a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi</h3>
            <div class="space-y-3 text-sm text-gray-600">
                <div class="flex items-start gap-3">
                    <i class="fas fa-info-circle text-blue-600 mt-1"></i>
                    <p>Perbarui informasi profil Anda kapan saja dari halaman Edit Profil.</p>
                </div>
                <div class="flex items-start gap-3 mt-4">
                    <i class="fas fa-lock text-green-600 mt-1"></i>
                    <p>Ubah password secara berkala untuk menjaga keamanan akun Anda.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
