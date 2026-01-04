<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Models\Product;
use App\Models\StockMovement;

// Halaman Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Proteksi Auth & Admin (Langsung digabung)
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Kasir
    Route::get('/kasir', function () {
        $products = Product::all(); 
        return view('kasir', compact('products'));
    })->name('kasir.index');
    
    // Route POST untuk proses transaksi
    Route::post('/kasir/proses', [DashboardController::class, 'store'])->name('kasir.store');

    // Logs
    Route::get('/logs', function() {
        $logs = StockMovement::with('product')->latest()->get();
        return view('logs', compact('logs')); 
    });
});