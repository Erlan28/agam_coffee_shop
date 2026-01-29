@extends('layouts.admin')

@section('page-title', 'Ubah Password')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Ubah Password</h3>
        <p class="text-gray-600 mb-6">Perbarui password akun Anda untuk menjaga keamanan</p>

        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg flex items-start gap-3">
            <i class="fas fa-shield-alt text-blue-600 mt-1"></i>
            <div class="text-sm text-blue-800">
                <p class="font-semibold">Tips Keamanan</p>
                <ul class="list-disc list-inside mt-2 space-y-1">
                    <li>Gunakan password yang kuat (minimal 8 karakter)</li>
                    <li>Gabungkan huruf besar, kecil, angka, dan simbol</li>
                    <li>Jangan gunakan informasi pribadi yang mudah ditebak</li>
                    <li>Ubah password secara berkala</li>
                </ul>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.profile.update-password') }}">
            @csrf

            <!-- Password Lama -->
            <div class="mb-6">
                <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-lock mr-2 text-amber-600"></i>Password Saat Ini
                </label>
                <input 
                    type="password" 
                    id="current_password"
                    name="current_password" 
                    placeholder="Masukkan password saat ini" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition @error('current_password') border-red-500 @enderror"
                >
                @error('current_password')
                    <p class="text-red-600 text-sm mt-2 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Baru -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-key mr-2 text-amber-600"></i>Password Baru
                </label>
                <input 
                    type="password" 
                    id="password"
                    name="password" 
                    placeholder="Masukkan password baru" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition @error('password') border-red-500 @enderror"
                >
                @error('password')
                    <p class="text-red-600 text-sm mt-2 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                @enderror
                <p class="text-xs text-gray-500 mt-2">Minimal 8 karakter</p>
            </div>

            <!-- Konfirmasi Password Baru -->
            <div class="mb-6">
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-check-circle mr-2 text-amber-600"></i>Konfirmasi Password Baru
                </label>
                <input 
                    type="password" 
                    id="password_confirmation"
                    name="password_confirmation" 
                    placeholder="Ulangi password baru" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition @error('password_confirmation') border-red-500 @enderror"
                >
                @error('password_confirmation')
                    <p class="text-red-600 text-sm mt-2 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol -->
            <div class="flex gap-4 pt-4 border-t border-gray-200">
                <a href="{{ route('admin.profile.show') }}" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-4 rounded-lg transition text-center flex items-center justify-center gap-2">
                    <i class="fas fa-arrow-left"></i>Kembali
                </a>
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i>Ubah Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
