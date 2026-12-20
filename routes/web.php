<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\FnbOrderController;
use App\Http\Controllers\ProfileController;

Route::get('/', HomeController::class)->name('home');
Route::get('/lokasi', [PageController::class, 'locations'])->name('locations.index');
Route::redirect('/cabang', '/lokasi')->name('branches.index');
Route::get('/student-pass', [PageController::class, 'studentPass'])->name('student-pass');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/ruangan', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/konsumsi', [MenuController::class, 'index'])->name('menu.index');
Route::post('/konsumsi/keranjang', [MenuController::class, 'add'])->name('menu.cart.add');
Route::post('/konsumsi/keranjang/adjust', [MenuController::class, 'adjust'])->name('menu.cart.adjust');
Route::delete('/konsumsi/keranjang/{menuItem}', [MenuController::class, 'remove'])->name('menu.cart.remove');
Route::get('/ruangan/{slug}', [RoomController::class, 'show'])->name('rooms.show');

// Livewire discovers single-file components in resources/views/components.
Route::livewire('/login', 'auth.login')->name('login');
Route::livewire('/register', 'auth.register')->name('register');
Route::post('/logout', function (\Illuminate\Http\Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profil', ProfileController::class)->name('profile.index');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/konsumsi/checkout', [FnbOrderController::class, 'create'])->name('fnb-orders.create');
    Route::post('/konsumsi/checkout', [FnbOrderController::class, 'store'])->name('fnb-orders.store');
    Route::get('/pesanan-fnb/{fnbOrder}', [FnbOrderController::class, 'show'])->name('fnb-orders.show');
    Route::get('/booking', [BookingController::class, 'create'])->name('bookings.create');
    Route::get('/booking/availability', [BookingController::class, 'availability'])->name('bookings.availability');
    Route::post('/booking', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/booking/{booking}', [BookingController::class, 'show'])->name('bookings.show');
});

Route::get('/dashboard', HomeController::class)->middleware('auth')->name('dashboard');
Route::view('/admin', 'admin.dashboard')->middleware(['auth', 'role:admin'])->name('admin.dashboard');
