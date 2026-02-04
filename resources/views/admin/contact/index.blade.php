@extends('layouts.admin')

@section('page-title', 'Pesan Masuk')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h3 class="text-xl font-bold text-gray-800">Daftar Pesan dari Pengunjung</h3>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gradient-to-r from-gray-100 to-gray-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">Pengirim</th>
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">Email</th>
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">Pesan</th>
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">Tanggal</th>
                    <th class="px-6 py-4 text-center text-gray-700 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $contact)
                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <p class="font-semibold text-gray-800">{{ $contact->name }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <a href="mailto:{{ $contact->email }}" class="text-amber-600 hover:text-amber-700">{{ $contact->email }}</a>
                        </td>
                        <td class="px-6 py-4 text-gray-700 max-w-xs truncate">{{ Str::limit($contact->message, 50) }}</td>
                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $contact->created_at->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.contact.show', $contact) }}" class="bg-amber-500 hover:bg-amber-600 text-white font-semibold py-1 px-3 rounded-lg text-sm transition flex items-center gap-1">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                <form action="{{ route('admin.contact.destroy', $contact) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pesan ini?');">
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
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <i class="fas fa-inbox text-4xl text-gray-400"></i>
                                <p class="text-gray-500">Belum ada pesan masuk</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($contacts->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $contacts->links() }}
    </div>
    @endif
</div>
@endsection
