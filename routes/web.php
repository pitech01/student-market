<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ExchangeController;
use Illuminate\Support\Facades\Route;
use App\Models\Product; // Import Product model
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $products = Product::where('status', 'available')->with('images')->latest()->take(4)->get();
    return view('welcome', compact('products'));
});

// Guest Routes
Route::middleware('guest')->group(function () {
    // Student & General Login
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Admin Login
    Route::get('admin-login', [AdminAuthController::class, 'create'])->name('admin.login');
    Route::post('admin-login', [AdminAuthController::class, 'store'])->name('admin.login.store');
    
    // Password Reset (Placeholder for now, can be implemented with PasswordResetLinkController)
    Route::view('/forgot-password', 'auth.forgot-password')->name('password.request');
    Route::post('/forgot-password', function () {
         return back()->with('status', 'We have emailed your password reset link!');
    })->name('password.email');
});

// Logout
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
Route::post('admin/logout', [AdminAuthController::class, 'destroy'])->name('admin.logout');


// Public Listings (can be viewed by guests partially, but typically want auth)
Route::get('/listings', [ProductController::class, 'index'])->name('listings.index');
Route::get('/listings/{product}', [ProductController::class, 'show'])->name('listings.show');


// Authenticated Student Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $user->load('products.images', 'sales.product', 'orders', 'sentExchangeRequests', 'receivedExchangeRequests');
        return view('dashboard', compact('user'));
    })->name('dashboard');

    // Marketplace Actions
    Route::resource('listings', ProductController::class)->except(['index', 'show']);
    
    Route::post('/listings/{product}/buy', [OrderController::class, 'store'])->name('listings.buy');
    Route::post('/listings/{product}/exchange', [ExchangeController::class, 'store'])->name('listings.exchange');

    Route::patch('/orders/{order}/complete', [OrderController::class, 'update'])->name('orders.complete');
    Route::patch('/exchanges/{exchange}', [ExchangeController::class, 'update'])->name('exchanges.update');
    
     Route::view('/profile', 'dashboard')->name('profile.edit'); // Placeholder
     Route::view('/settings', 'dashboard')->name('settings'); // Placeholder

});

// Authenticated Admin Routes
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::get('/admin/dashboard', function () {
        $stats = [
             'total_users' => User::count(),
             'total_listings' => Product::count(),
             'total_orders' => \App\Models\Order::count(),
             'total_exchanges' => \App\Models\Exchange::count(),
             'recent_users' => User::latest()->take(5)->get(),
             'recent_listings' => Product::latest()->take(5)->with('user')->get(),
        ];
        return view('admin.dashboard', compact('stats'));
    })->name('admin.dashboard');
});

// Fallback for asset images
Route::get('/images/{filename}', function ($filename) {
    return response('', 404);
});
