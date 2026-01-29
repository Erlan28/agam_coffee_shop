<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryPublicController extends Controller
{
    // Tampilkan gallery
    public function index()
    {
        $galleries = Gallery::paginate(12);
        return view('user.gallery', compact('galleries'));
    }
}
