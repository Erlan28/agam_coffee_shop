@extends('layouts.admin')

@section('page-title', 'Edit Menu - ' . $menu->name)

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <h3 class="text-white font-bold text-lg flex items-center gap-2">
                <i class="fas fa-edit"></i> Edit Menu: {{ $menu->name }}
            </h3>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.menu.update', $menu) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Menu -->
            <div>
                <label for="name" class="block text-gray-700 font-semibold mb-2">
                    Nama Menu <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" 
                       class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition @error('name') border-red-500 @enderror" 
                       placeholder="Contoh: Espresso" value="{{ old('name', $menu->name) }}" required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Harga -->
            <div>
                <label for="price" class="block text-gray-700 font-semibold mb-2">
                    Harga (Rp) <span class="text-red-500">*</span>
                </label>
                <input type="number" id="price" name="price" 
                       class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition @error('price') border-red-500 @enderror" 
                       placeholder="30000" value="{{ old('price', $menu->price) }}" required min="0">
                @error('price')
                    <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-gray-700 font-semibold mb-2">
                    Deskripsi <span class="text-red-500">*</span>
                </label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition @error('description') border-red-500 @enderror" 
                          placeholder="Deskripsi lengkap menu..." required>{{ old('description', $menu->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            {{-- kategori --}}
            <div>
                <label for="category" class="block text-gray-700 font-semibold mb-2">
                    Kategori <span class="text-red-500">*</span>
                </label>

                <select id="category" name="category"
                    class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-amber-500 transition 
                    @error('category') border-red-500 @enderror"
                    required
                >
                    <option value="">-- Pilih Kategori --</option>
                    <option value="coffee" {{ old('category', $menu->category) == 'coffee' ? 'selected' : '' }}>Coffee</option>
                    <option value="non-coffee" {{ old('category', $menu->category) == 'non-coffee' ? 'selected' : '' }}>Non-Coffee</option>
                    <option value="pastry" {{ old('category', $menu->category) == 'pastry' ? 'selected' : '' }}>Pastry</option>
                </select>

                @error('category')
                    <p class="text-red-500 text-sm mt-1">
                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Gambar -->
            <div>
                <label for="image" class="block text-gray-700 font-semibold mb-2">
                    Gambar (JPG, PNG - Max 2MB)
                </label>
                
                <!-- Current Image -->
                @if($menu->image)
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg border-2 border-gray-200">
                        <p class="text-sm text-gray-600 mb-3">Gambar saat ini:</p>
                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-48 object-cover rounded-lg">
                    </div>
                @endif

                <!-- File Input -->
                <div class="relative">
                    <input type="file" id="image" name="image" 
                           class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition @error('image') border-red-500 @enderror cursor-pointer" 
                           accept="image/*" onchange="previewImage(event)">
                    <p class="text-xs text-gray-500 mt-2">Biarkan kosong jika tidak ingin mengubah gambar</p>
                    
                    <div id="imagePreview" class="mt-3 hidden">
                        <p class="text-sm text-gray-600 mb-3">Gambar baru:</p>
                        <img id="previewImg" src="" alt="Preview" class="w-full h-48 object-cover rounded-lg">
                    </div>
                </div>
                @error('image')
                    <p class="text-red-500 text-sm mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 pt-4 border-t border-gray-200">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.menu.index') }}" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 rounded-lg text-center transition flex items-center justify-center gap-2">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('imagePreview');
                const previewImg = document.getElementById('previewImg');
                previewImg.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
