<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMenu = Menu::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total_price');
        $pendingOrders = Order::where('status', 'pending')->count();
        $recentMenus = Menu::latest()->take(5)->get();
        $recentOrders = Order::with('items.menu')->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalMenu',
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'recentMenus',
            'recentOrders'
        ));
    }
}
