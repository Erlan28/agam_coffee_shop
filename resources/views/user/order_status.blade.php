@extends('user.layouts.app')

@section('title', 'Status Pesanan')

@section('content')
<section class="max-w-4xl mx-auto py-16 px-4">
    
    <h1 class="text-3xl font-bold mb-6">Status Pesanan</h1>

    <div class="bg-white rounded-2xl shadow p-6 space-y-4">
        <p><strong>Kode Pesanan:</strong> {{ $order->order_number }}</p>
        <p><strong>Nama:</strong> {{ $order->customer_name }}</p>
        <p><strong>No HP:</strong> {{ $order->customer_phone }}</p>
        <p><strong>Status:</strong> 
            <span class="px-3 py-1 rounded-full text-sm
                @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                @elseif($order->status == 'completed') bg-green-100 text-green-800
                @else bg-red-100 text-red-800 @endif">
                {{ ucfirst($order->status) }}
            </span>
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow p-6 mt-6">
        <h2 class="text-xl font-semibold mb-4">Detail Pesanan</h2>

        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-2">Menu</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr class="border-b">
                    <td class="py-2">{{ $item->menu->name }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-center">Rp {{ number_format($item->price) }}</td>
                    <td class="text-center">
                        Rp {{ number_format($item->price * $item->quantity) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-right mt-4 font-bold">
            Total: Rp {{ number_format($order->total_price) }}
        </div>
    </div>

</section>
@endsection
