<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\AdminMenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\UserGalleryController;
use App\Http\Controllers\UserOrderController;
use App\Models\Gallery;
use Illuminate\Support\Facades\Route;
use App\Models\Menu;


// Public Routes

Route::get('/home', function () {
    $menus = Menu::latest()->take(4)->get(); // menu unggulan
    $galleries = Gallery::latest()->take(6)->get(); // galeri terbaru
    return view('user.home', compact('menus', 'galleries'));
})->name('home');
Route::get('/menu', [MenuController::class, 'publicIndex'])->name('menu.public.index');
Route::get('/about', function () {
    return view('user.about');
})->name('about');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/gallery', [UserGalleryController::class, 'index'])->name('gallery.index');

// Cart Routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{menu}', [CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

//checkout routes
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// Order Status Route
Route::get('/order/status/{order_number}', [UserOrderController::class, 'status'])->name('order.status');
// My Orders (customer) - show orders for session phone or by ?phone=
Route::get('/order/my', [UserOrderController::class, 'my'])->name('order.my');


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

    
    // Order Management
    Route::resource('order', OrderController::class)->only(['index', 'show', 'destroy']);
    Route::get('order/export/pdf', [OrderController::class, 'exportPdf'])->name('order.export');
    Route::patch('order/{order}/status', [OrderController::class, 'updateStatus'])->name('order.updateStatus');

    // Menu Management
    Route::resource('menu', AdminMenuController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    // Gallery Management
    Route::resource('gallery', GalleryController::class)->only(['index', 'create', 'store', 'destroy']);

    // Pesan Masuk (Contact)
    Route::get('contact', [AdminContactController::class, 'index'])->name('contact.index');
    Route::get('contact/{contact}', [AdminContactController::class, 'show'])->name('contact.show');
    Route::delete('contact/{contact}', [AdminContactController::class, 'destroy'])->name('contact.destroy');

    // Logout
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});