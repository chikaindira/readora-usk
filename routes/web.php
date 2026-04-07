<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('guest.home');
Route::get('/about', [HomeController::class, 'about'])->name('guest.about');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/guest/cart', [CartController::class, 'guestAddToCart'])->name('guest.cart.add');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'userLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'userLogin'])->name('user.login.submit');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/admin/login', [AuthController::class, 'adminLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:user'])->prefix('user')->as('user.')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'userDashboard'])->name('dashboard');
    Route::get('/chat', [ChatController::class, 'userIndex'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'userStore'])->name('chat.store');
    Route::resource('cart', CartController::class)->except(['show', 'edit']);
    Route::post('/cart/checkout', [CartController::class, 'checkoutSelected'])->name('cart.checkout');
    Route::resource('orders', OrderController::class)->except(['destroy']);
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/users/{user}', [AdminController::class, 'showUser'])->name('users.show');
    Route::get('/chat', [ChatController::class, 'adminIndex'])->name('chat.index');
    Route::post('/chat/{user}', [ChatController::class, 'adminStore'])->name('chat.store');

    Route::resource('books', BookController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('orders', OrderController::class)->only(['index', 'update']);
    Route::resource('contacts', ContactController::class)->only(['index', 'update']);
});
