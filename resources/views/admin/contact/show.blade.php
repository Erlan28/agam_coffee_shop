@extends('layouts.admin')

@section('page-title', 'Detail Pesan - ' . $contact->name)

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.contact.index') }}" class="inline-flex items-center gap-2 text-amber-600 hover:text-amber-700 font-semibold mb-6">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pesan
    </a>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-amber-600 to-amber-700 px-6 py-4">
            <h3 class="text-white font-bold text-lg flex items-center gap-2">
                <i class="fas fa-envelope"></i> Pesan dari {{ $contact->name }}
            </h3>
            <p class="text-amber-100 text-sm mt-1">{{ $contact->created_at->format('d F Y, H:i') }}</p>
        </div>

        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-gray-600 text-sm">Nama</p>
                    <p class="font-semibold text-gray-800">{{ $contact->name }}</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-gray-600 text-sm">Email</p>
                    <a href="mailto:{{ $contact->email }}" class="font-semibold text-amber-600 hover:text-amber-700">{{ $contact->email }}</a>
                </div>
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold mb-2">Isi Pesan</p>
                <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-amber-500 whitespace-pre-wrap text-gray-800">{{ $contact->message }}</div>
            </div>

            <div class="flex gap-3 pt-4 border-t border-gray-200">
                <a href="mailto:{{ $contact->email }}?subject=Re: Pesan dari website Agam Coffee" class="flex-1 bg-amber-600 hover:bg-amber-700 text-white font-semibold py-2 rounded-lg transition text-center flex items-center justify-center gap-2">
                    <i class="fas fa-reply"></i> Balas via Email
                </a>
                <form action="{{ route('admin.contact.destroy', $contact) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus pesan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-2 rounded-lg transition flex items-center justify-center gap-2">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
