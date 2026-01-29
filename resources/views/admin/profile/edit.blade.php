@extends('layouts.admin')

@section('page-title', 'Edit Profil Admin')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">Edit Profil</h3>

        <form method="POST" action="{{ route('admin.profile.update') }}">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-user mr-2 text-amber-600"></i>Nama Lengkap
                </label>
                <input 
                    type="text" 
                    id="name"
                    name="name" 
                    placeholder="Masukkan nama Anda" 
                    value="{{ old('name', Auth::user()->name) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition @error('name') border-red-500 @enderror"
                >
                @error('name')
                    <p class="text-red-600 text-sm mt-2 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-envelope mr-2 text-amber-600"></i>Email
                </label>
                <input 
                    type="email" 
                    id="email"
                    name="email" 
                    placeholder="Masukkan email Anda" 
                    value="{{ old('email', Auth::user()->email) }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition @error('email') border-red-500 @enderror"
                >
                @error('email')
                    <p class="text-red-600 text-sm mt-2 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Role Info -->
            <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-lg">
                <p class="text-sm text-amber-800">
                    <i class="fas fa-info-circle mr-2"></i>
                    <strong>Role:</strong> {{ ucfirst(Auth::user()->role ?? 'Admin') }}
                </p>
                <p class="text-xs text-amber-700 mt-2">Role akun tidak dapat diubah melalui halaman ini.</p>
            </div>

            <!-- Tombol -->
            <div class="flex gap-4 pt-4 border-t border-gray-200">
                <a href="{{ route('admin.profile.show') }}" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-4 rounded-lg transition text-center flex items-center justify-center gap-2">
                    <i class="fas fa-arrow-left"></i>Kembali
                </a>
                <button type="submit" class="flex-1 bg-amber-600 hover:bg-amber-700 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
