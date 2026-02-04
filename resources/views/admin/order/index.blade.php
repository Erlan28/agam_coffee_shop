@extends('layouts.admin')

@section('page-title', 'Kelola Pesanan')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h3 class="text-xl font-bold text-gray-800">Daftar Pesanan</h3>
    <div class="flex gap-2">
        <a href="{{ route('admin.order.export') }}" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold px-4 py-2 rounded-lg transition flex items-center gap-2">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
        <select id="statusFilter" class="px-4 py-2 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-amber-500" onchange="filterByStatus()">
            <option value="">Semua Status</option>
            <option value="pending">Pending</option>
            <option value="diproses">Diproses</option>
            <option value="selesai">Selesai</option>
        </select>
    </div>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gradient-to-r from-gray-100 to-gray-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">No. Pesanan</th>
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">Pelanggan</th>
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">Telepon</th>
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">Total</th>
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">Status</th>
                    <th class="px-6 py-4 text-left text-gray-700 font-semibold">Tanggal</th>
                    <th class="px-6 py-4 text-center text-gray-700 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr class="border-b border-gray-200 hover:bg-gray-50 transition" data-status="{{ $order->status }}">
                        <td class="px-6 py-4">
                            <span class="font-semibold text-gray-800">{{ $order->order_number ?? '#' . str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $order->customer_name }}</p>
                                <p class="text-sm text-gray-500">{{ $order->customer_address }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-700">{{ $order->customer_phone }}</td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-green-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($order->status === 'pending')
                                <span class="inline-flex items-center gap-1 bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-clock"></i> Pending
                                </span>
                            @elseif($order->status === 'diproses')
                                <span class="inline-flex items-center gap-1 bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-spinner"></i> Diproses
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-check-circle"></i> Selesai
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-700">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.order.show', $order) }}" class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-1 px-3 rounded-lg text-sm transition flex items-center gap-1">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                <form action="{{ route('admin.order.destroy', $order) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?');">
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
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <i class="fas fa-inbox text-4xl text-gray-400"></i>
                                <p class="text-gray-500">Belum ada pesanan</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    function filterByStatus() {
        const statusFilter = document.getElementById('statusFilter').value;
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            if (statusFilter === '' || row.dataset.status === statusFilter) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endsection
