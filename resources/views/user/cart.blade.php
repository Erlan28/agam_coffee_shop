@extends('user.layouts.app')

@section('title', 'Keranjang')

@section('content')
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 max-w-6xl">
        <h1 class="text-3xl font-bold mb-8 text-gray-800">🛒 Keranjang Belanja</h1>

        @if(count($cart) > 0)
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr class="text-left text-gray-600">
                        <th class="p-4">Menu</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4">Qty</th>
                        <th class="p-4">Subtotal</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp
                    @foreach($cart as $item)
                        @php
                            $subtotal = $item['price'] * $item['qty'];
                            $total += $subtotal;
                        @endphp
                        <tr class="border-b">
                            <td class="p-4 flex items-center gap-4">
                                <img src="{{ asset('storage/'.$item['image']) }}" 
                                     class="w-20 h-20 rounded-xl object-cover">
                                <span class="font-semibold">{{ $item['name'] }}</span>
                            </td>
                            <td class="p-4">Rp {{ number_format($item['price']) }}</td>
                            <td class="p-4">
                                <form action="{{ route('cart.update', $item['menu_id']) }}" method="POST">
                                    @csrf
                                    <input type="number" name="qty" min="1"
                                           value="{{ $item['qty'] }}"
                                           class="w-16 border rounded-lg p-1">
                                    <button class="text-sm text-amber-600 ml-2">Update</button>
                                </form>
                            </td>
                            <td class="p-4 font-semibold">
                                Rp {{ number_format($subtotal) }}
                            </td>
                            <td class="p-4">
                                <form action="{{ route('cart.remove', $item['menu_id']) }}" method="POST">
                                    @csrf
                                    <button class="text-red-500 hover:text-red-700">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-6 flex justify-between items-center bg-gray-50">
                <div class="text-xl font-bold">
                    Total: Rp {{ number_format($total) }}
                </div>
                <a href="{{ route('checkout.index') }}"
                   class="bg-amber-500 hover:bg-amber-600 text-gray-900 px-6 py-3 rounded-full font-semibold transition">
                    Checkout
                </a>
            </div>
        </div>
        @else
            <div class="text-center py-20">
                <p class="text-gray-500 text-lg mb-4">Keranjang masih kosong ☕</p>
                <a href="{{ route('menu.public.index') }}"
                   class="bg-amber-500 text-gray-900 px-6 py-3 rounded-full font-semibold">
                    Lihat Menu
                </a>
            </div>
        @endif
    </div>
</section>
@endsection
