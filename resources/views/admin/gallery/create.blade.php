@extends('layouts.admin')

@section('page-title', 'Tambah Foto Gallery')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h3 class="text-2xl font-bold text-gray-800 mb-6">Upload Foto Baru</h3>

        <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Judul -->
            <div class="mb-6">
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-heading mr-2 text-amber-600"></i>Judul Foto (Opsional)
                </label>
                <input 
                    type="text" 
                    id="title"
                    name="title" 
                    placeholder="Contoh: Kopi Espresso Premium" 
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent outline-none transition @error('title') border-red-500 @enderror"
                    value="{{ old('title') }}"
                >
                @error('title')
                    <p class="text-red-600 text-sm mt-2 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload Foto -->
            <div class="mb-6">
                <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-image mr-2 text-amber-600"></i>Foto (Wajib)
                </label>
                <div class="relative">
                    <input 
                        type="file" 
                        id="image"
                        name="image" 
                        accept="image/jpeg,image/jpg,image/png"
                        required
                        class="hidden"
                        onchange="previewImage(this)"
                    >
                    <label for="image" class="block w-full px-4 py-8 border-2 border-dashed border-gray-300 rounded-lg text-center cursor-pointer hover:border-amber-500 hover:bg-amber-50 transition">
                        <div id="preview-placeholder">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-2 block"></i>
                            <p class="text-gray-700 font-semibold">Klik atau drag foto di sini</p>
                            <p class="text-gray-500 text-sm mt-1">JPG, JPEG, PNG (Max 2MB)</p>
                        </div>
                        <img id="preview-image" style="display: none;" class="max-h-48 mx-auto rounded-lg">
                    </label>
                </div>
                @error('image')
                    <p class="text-red-600 text-sm mt-2 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol -->
            <div class="flex gap-4 pt-4 border-t border-gray-200">
                <a href="{{ route('admin.gallery.index') }}" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-4 rounded-lg transition text-center flex items-center justify-center gap-2">
                    <i class="fas fa-arrow-left"></i>Kembali
                </a>
                <button type="submit" class="flex-1 bg-amber-600 hover:bg-amber-700 text-white font-semibold py-3 px-4 rounded-lg transition flex items-center justify-center gap-2">
                    <i class="fas fa-upload"></i>Upload Foto
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(input) {
        const file = input.files[0];
        const preview = document.getElementById('preview-image');
        const placeholder = document.getElementById('preview-placeholder');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
