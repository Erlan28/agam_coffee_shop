@extends('user.layouts.app')

@section('title', 'Checkout')

@section('content')
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4 max-w-5xl">
        <h1 class="text-3xl font-bold mb-8">Checkout</h1>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Form -->
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                <h2 class="text-xl font-semibold mb-4">Data Pemesan</h2>

                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Nama</label>
                        <input type="text" name="customer_name" required
                               class="w-full border rounded-xl p-3">
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1 font-medium">No. HP / WhatsApp</label>
                        <input type="text" name="phone" required
                               class="w-full border rounded-xl p-3">
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Alamat Lengkap</label>
                        <textarea name="customer_address" rows="4" required
                                  class="w-full border rounded-xl p-3">
                        </textarea>
                    </div>

                    <button
                        class="w-full bg-amber-500 hover:bg-amber-600 text-gray-900 py-3 rounded-full font-semibold">
                        Buat Pesanan
                    </button>
                </form>
            </div>

            <!-- Ringkasan -->
            <div class="bg-white p-6 rounded-2xl shadow-lg">
                <h2 class="text-xl font-semibold mb-4">Ringkasan Pesanan</h2>

                @php $total = 0; @endphp
                @foreach($cart as $item)
                    @php
                        $subtotal = $item['price'] * $item['qty'];
                        $total += $subtotal;
                    @endphp
                    <div class="flex justify-between mb-2">
                        <span>{{ $item['name'] }} (x{{ $item['qty'] }})</span>
                        <span>Rp {{ number_format($subtotal) }}</span>
                    </div>
                @endforeach

                <hr class="my-4">

                <div class="flex justify-between font-bold text-lg">
                    <span>Total</span>
                    <span>Rp {{ number_format($total) }}</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
