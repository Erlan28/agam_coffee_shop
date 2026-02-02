<?php

namespace App\Http\Controllers;
use App\Models\Order;

use Illuminate\Http\Request;

class UserOrderController extends Controller
{
    public function status($order_number)
    {
        $order = Order::where('order_number', $order_number)->first();

        if (!$order) {
            return redirect()->route('menu.public.index')
                ->with('error', 'Order tidak ditemukan');
        }

        return view('user.order_status', compact('order'));
    }

    // Show orders for the current customer (no order code required)
    public function my(Request $request)
    {
        $phone = session('customer_phone') ?? $request->query('phone');

        if (!$phone) {
            // no phone in session -> show simple form to enter phone (GET with ?phone=... also supported)
            return view('user.order_my', ['orders' => collect(), 'phone' => null]);
        }

        $orders = Order::where('customer_phone', $phone)->with('items.menu')->latest()->get();

        return view('user.order_my', compact('orders', 'phone'));
    }
}