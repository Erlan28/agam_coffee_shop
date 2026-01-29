<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Menu;


// Public Routes
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/home', function () {
    $menus = Menu::latest()->take(4)->get(); // menu unggulan
    return view('user.home', compact('menus'));
})->name('home');
Route::get('/menu', [MenuController::class, 'publicIndex'])->name('menu.public.index');

// Admin Authentication
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');

// Admin Routes
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function() {
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile Management
    Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('profile/change-password', [ProfileController::class, 'showChangePassword'])->name('profile.change-password');
    Route::post('profile/change-password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
    
    // Menu Management
    Route::resource('menu', MenuController::class);
    
    // Order Management
    Route::resource('order', OrderController::class)->only(['index', 'show', 'destroy']);
    Route::patch('order/{order}/status', [OrderController::class, 'updateStatus'])->name('order.updateStatus');
    
    // Gallery Management
    Route::resource('gallery', GalleryController::class);
    Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
    Route::get('/gallery/create', [GalleryController::class, 'create'])->name('gallery.create');
    Route::post('/gallery', [GalleryController::class, 'store'])->name('gallery.store');
    Route::delete('/gallery/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.destroy');
    
    // Contact Management
    Route::resource('contact', ContactController::class)->only(['index', 'show', 'destroy']);
    
    // Logout
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});