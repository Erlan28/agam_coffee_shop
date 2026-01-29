<?php

namespace App\Http\Controllers;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Tampilkan menu untuk pengguna umum
    public function publicIndex()
    {
        $menus = Menu::where('is_available', true)->paginate(10);
        return view('user.menu', compact('menus'));
    }
}
