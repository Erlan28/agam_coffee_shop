@extends('layouts.admin')

@section('page-title', 'Detail Pesanan ' . ($order->order_number ?? '#' . str_pad($order->id, 5, '0', STR_PAD_LEFT)))

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Back Button -->
    <div class="lg:col-span-3">
        <a href="{{ route('admin.order.index') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 font-semibold mb-4">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pesanan
        </a>
    </div>

    <!-- Order Info -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
                <h3 class="text-white font-bold text-lg flex items-center gap-2">
                    <i class="fas fa-receipt"></i> Informasi Pesanan
                </h3>
            </div>

            <div class="p-6 space-y-6">
                <!-- Customer Info -->
                <div>
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-user text-blue-600"></i> Data Pelanggan
                    </h4>
                    <div class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-lg">
                        <div>
                            <p class="text-gray-600 text-sm">Nama Pelanggan</p>
                            <p class="font-semibold text-gray-800">{{ $order->customer_name }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Telepon</p>
                            <p class="font-semibold text-gray-800">{{ $order->customer_phone }}</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-gray-600 text-sm">Alamat Pengiriman</p>
                            <p class="font-semibold text-gray-800">{{ $order->customer_address }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Details -->
                <div>
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-box text-blue-600"></i> Detail Item
                    </h4>
                    <div class="space-y-3">
                        @forelse($order->items as $item)
                            <div class="flex items-center justify-between bg-gray-50 p-4 rounded-lg border-l-4 border-blue-500">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $item->menu->name ?? 'Menu Terhapus' }}</p>
                                    <p class="text-sm text-gray-500">Qty: <span class="font-semibold">{{ $item->quantity }}</span></p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-blue-600">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                                    <p class="text-xs text-gray-500">@ Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-center py-4">Tidak ada item dalam pesanan ini</p>
                        @endforelse
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="border-t pt-4">
                    <div class="flex justify-between items-center bg-gradient-to-r from-blue-50 to-blue-100 p-4 rounded-lg">
                        <span class="font-bold text-gray-800 text-lg">Total Pesanan:</span>
                        <span class="font-bold text-blue-600 text-2xl">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Timeline -->
                <div>
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-history text-blue-600"></i> Waktu
                    </h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-gray-600">Dibuat Pada</p>
                            <p class="font-semibold text-gray-800">{{ $order->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-lg">
                            <p class="text-gray-600">Update Terakhir</p>
                            <p class="font-semibold text-gray-800">{{ $order->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Update -->
    <div>
        <div class="bg-white rounded-lg shadow-md overflow-hidden sticky top-20">
            <!-- Header -->
            <div class="bg-gradient-to-r from-orange-600 to-orange-700 px-6 py-4">
                <h3 class="text-white font-bold text-lg flex items-center gap-2">
                    <i class="fas fa-tasks"></i> Status
                </h3>
            </div>

            <div class="p-6">
                <!-- Current Status -->
                <div class="mb-6">
                    <p class="text-gray-600 text-sm font-semibold mb-2">Status Saat Ini</p>
                    <div>
                        @if($order->status === 'pending')
                            <span class="block text-center bg-yellow-100 text-yellow-800 px-4 py-2 rounded-lg font-bold text-lg">
                                <i class="fas fa-clock mr-2"></i> Pending
                            </span>
                        @elseif($order->status === 'diproses')
                            <span class="block text-center bg-blue-100 text-blue-800 px-4 py-2 rounded-lg font-bold text-lg">
                                <i class="fas fa-spinner mr-2"></i> Diproses
                            </span>
                        @else
                            <span class="block text-center bg-green-100 text-green-800 px-4 py-2 rounded-lg font-bold text-lg">
                                <i class="fas fa-check-circle mr-2"></i> Selesai
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Status Update Form -->
                <form action="{{ route('admin.order.updateStatus', $order) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    <p class="text-gray-600 text-sm font-semibold">Ubah Status</p>
                    <select name="status" class="w-full px-3 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-orange-500 transition" required>
                        <option value="" disabled>Pilih Status</option>
                        <option value="pending" @if($order->status === 'pending') selected @endif>Pending</option>
                        <option value="diproses" @if($order->status === 'diproses') selected @endif>Diproses</option>
                        <option value="selesai" @if($order->status === 'selesai') selected @endif>Selesai</option>
                    </select>

                    <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-semibold py-2 rounded-lg transition flex items-center justify-center gap-2">
                        <i class="fas fa-sync-alt"></i> Perbarui Status
                    </button>
                </form>

                <!-- Additional Actions -->
                <div class="mt-6 pt-6 border-t border-gray-200 space-y-3">
                    <form action="{{ route('admin.order.destroy', $order) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-2 rounded-lg transition flex items-center justify-center gap-2">
                            <i class="fas fa-trash"></i> Hapus Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
