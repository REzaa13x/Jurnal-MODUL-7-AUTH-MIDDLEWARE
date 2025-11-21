<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\SellerAuthController;
use App\Http\Controllers\Auth\BuyerAuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;

// Home route
Route::get('/', function () {
    return view('welcome');
});

// Seller routes
Route::prefix('seller')->name('seller.')->group(function () {
    Route::middleware(['guest:seller'])->group(function () {
        Route::get('/login', [SellerAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [SellerAuthController::class, 'login']);
    });

    Route::middleware(['auth:seller'])->group(function () {
        Route::post('/logout', [SellerAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [SellerAuthController::class, 'dashboard'])->name('dashboard');
        Route::get('/products', [ProductController::class, 'indexForSeller'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });
});

// Buyer routes
Route::prefix('buyer')->name('buyer.')->group(function () {
    Route::middleware(['guest:buyer'])->group(function () {
        Route::get('/login', [BuyerAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [BuyerAuthController::class, 'login']);
    });

    Route::middleware(['auth:buyer'])->group(function () {
        Route::post('/logout', [BuyerAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [BuyerAuthController::class, 'dashboard'])->name('dashboard');
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
        Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    });
});

// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware(['guest:web'])->group(function () {
        Route::get('/login', function () {
            return view('auth.admin.login');
        })->name('login');

        Route::post('/login', function (\Illuminate\Http\Request $request) {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            $credentials = $request->only('email', 'password');
            $remember = $request->filled('remember');

            if (Auth::attempt($credentials, $remember)) {
                $user = Auth::user();
                if ($user->role === 'admin') {
                    $request->session()->regenerate();
                    return redirect()->route('admin.dashboard')->with('success', 'Welcome! You are now logged in.');
                } else {
                    auth()->logout();
                    return back()->withErrors([
                        'email' => 'Access denied. Admin privileges required.',
                    ]);
                }
            }

            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);
        });
    });

    Route::middleware(['auth:web'])->group(function () {
        Route::get('/', function () {
            if (auth()->user() && auth()->user()->role === 'admin') {
                return view('admin.dashboard');
            }
            abort(403, 'Unauthorized access');
        })->name('dashboard');

        Route::post('/logout', function(\Illuminate\Http\Request $request) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect('/');
        })->name('logout');

        Route::middleware(['admin'])->group(function () {
            Route::resource('products', ProductController::class);
        });
    });
});
