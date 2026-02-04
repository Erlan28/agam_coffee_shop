<?php

namespace App\Http\Controllers;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Tampilkan menu untuk pengguna umum
    public function publicIndex(Request $request)
    {
        $query = Menu::where('is_available', true);

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($qry) use ($keyword) {
                $qry->where('name', 'like', '%' . $keyword . '%')
                    ->orWhere('description', 'like', '%' . $keyword . '%')
                    ->orWhere('category', 'like', '%' . $keyword . '%');
            });
        }

        $menus = $query->paginate(10)->withQueryString();
        $searchQuery = $request->q;
        return view('user.menu', compact('menus', 'searchQuery'));
    }
}
