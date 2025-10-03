<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ReportController;
use App\Models\Transaction;
use App\Http\Controllers\HeldTransactionController;
use App\Http\Controllers\CashierSessionController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Tambahkan route untuk produk di sini
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos/checkout', [PosController::class, 'store'])->name('pos.store');
    Route::get('/pos/receipt/{transaction}', [PosController::class, 'showReceipt'])->name('pos.receipt');
    Route::get('/pos/held', [HeldTransactionController::class, 'index'])->name('pos.held.index');
    Route::post('/pos/hold', [HeldTransactionController::class, 'store'])->name('pos.hold');
    Route::delete('/pos/held/{heldTransaction}', [HeldTransactionController::class, 'destroy'])->name('pos.held.destroy');
    Route::get('/pos/products', [PosController::class, 'getProducts'])->name('pos.products');
    Route::get('/session/open', [CashierSessionController::class, 'create'])->name('session.create');
    Route::post('/session/open', [CashierSessionController::class, 'store'])->name('session.store');
    Route::get('/session/close', [CashierSessionController::class, 'showCloseForm'])->name('session.showCloseForm');
    Route::post('/session/close', [CashierSessionController::class, 'close'])->name('session.close');
    Route::get('/session/history', [CashierSessionController::class, 'history'])->name('session.history');

    Route::get('/pos', [PosController::class, 'index'])->name('pos.index')->middleware('session.check');

    // Rute untuk produk, hanya bisa diakses oleh admin
    Route::middleware(['auth', 'admin'])->group(function() {
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
});
});


require __DIR__.'/auth.php';
