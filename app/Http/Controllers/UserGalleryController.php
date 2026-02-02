<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class UserGalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->get();
        return view ('user.gallery', compact('galleries'));
    }
}
