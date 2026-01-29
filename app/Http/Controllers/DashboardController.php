<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMenu = Menu::count();
        $totalOrders = 0; // Akan diupdate saat ada OrderModel
        $totalRevenue = 0; // Akan diupdate saat ada OrderModel
        $pendingOrders = 0; // Akan diupdate saat ada OrderModel
        $recentMenus = Menu::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalMenu',
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'recentMenus'
        ));
    }
}
