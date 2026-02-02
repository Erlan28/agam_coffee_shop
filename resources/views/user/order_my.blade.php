@extends('user.layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<section class="max-w-4xl mx-auto py-16 px-4">
    <h1 class="text-3xl font-bold mb-6">Pesanan Saya</h1>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">{{ session('success') }}</div>
    @endif

    @if(!$phone)
    <div class="bg-white rounded-2xl shadow p-6">
        <form action="{{ route('order.my') }}" method="GET">
            <div class="mb-4">
                <label class="block mb-2 font-medium">Masukkan No. HP untuk melihat pesanan</label>
                <input type="text" name="phone" required class="w-full border rounded-xl p-3" placeholder="08xxxxxxxxxx">
            </div>
            <div class="flex justify-end">
                <button class="bg-amber-500 hover:bg-amber-600 text-gray-900 px-6 py-2 rounded-full font-semibold">Lihat Pesanan</button>
            </div>
        </form>
    </div>
    @else
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Pesanan untuk: {{ $phone }}</h2>

        @if($orders->isEmpty())
            <p class="text-gray-500">Belum ada pesanan ditemukan untuk nomor ini.</p>
        @else
            <ul class="space-y-4">
                @foreach($orders as $order)
                    <li class="border p-4 rounded-lg">
                        <div class="flex justify-between items-center">
                            <div>
                                <div class="font-semibold">Kode: {{ $order->order_number }}</div>
                                <div class="text-sm text-gray-600">Tanggal: {{ $order->created_at->format('d M Y H:i') }}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold">Rp {{ number_format($order->total_price) }}</div>
                                <div class="text-sm text-gray-600">Status: {{ ucfirst($order->status) }}</div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <a href="{{ route('order.status', $order->order_number) }}" class="text-amber-600 font-semibold">Lihat Detail</a>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    @endif
</section>
@endsection
