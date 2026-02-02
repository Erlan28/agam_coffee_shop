<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (count($cart) === 0) {
            return redirect()->route('menu.public.index')
                ->with('error', 'Keranjang masih kosong');
        }

        return view('user.checkout', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:255',
        ]);

        $cart = session()->get('cart');
        if (!$cart) {
            return redirect()->route('menu.public.index')->with('error', 'Keranjang masih kosong');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        // Simpan order
        $order = Order::create([
            'order_number'    => 'CS-' . strtoupper(Str::random(8)),
            'customer_name' => $request->customer_name,
            'customer_phone'=> $request->phone,
            'customer_address' => $request->customer_address,
            'total_price'   => $total,
            'status'        => 'pending',
        ]);
        session()->forget('cart');
        // Simpan item order
        // Simpan info customer di session agar bisa melihat pesanan tanpa kode
        session(['customer_phone' => $request->phone]);
        session(['last_order_number' => $order->order_number]);
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id'  => $item['menu_id'],
                'quantity' => $item['qty'],
                'price'    => $item['price'],
            ]);
        }

        // Hapus cart
        session()->forget('cart');

        return redirect()->route('order.status', $order->order_number)
            ->with('success', 'Pesanan berhasil dibuat. Nomor: ' . $order->order_number);
    }
}
