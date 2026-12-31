<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WasteDepositController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MidtransWebhookController;
use Illuminate\Support\Facades\Route;

// Google Auth Routes
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Combined History & Export Routes
Route::middleware(['auth', 'role:user'])->prefix('user/reports')->name('user.reports.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('/excel', [ReportController::class, 'exportExcel'])->name('excel');
    Route::get('/pdf', [ReportController::class, 'exportPdf'])->name('pdf');
});

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        
        // Waste Verifications
        Route::get('/wastes/pending', [WasteDepositController::class, 'indexPending'])->name('wastes.index');
        Route::post('/wastes/{wasteDeposit}/confirm', [WasteDepositController::class, 'confirm'])->name('wastes.confirm');
        Route::post('/wastes/{wasteDeposit}/reject', [WasteDepositController::class, 'reject'])->name('wastes.reject');

        // Product CRUD
        Route::resource('products', AdminProductController::class);
    });

    // User Routes
    Route::middleware('role:user')->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'user'])->name('dashboard');
        
        // Waste Deposits (User Side)
        Route::get('/wastes/create', [WasteDepositController::class, 'create'])->name('wastes.create');
        Route::post('/wastes', [WasteDepositController::class, 'store'])->name('wastes.store');
        Route::get('/wastes/history', [WasteDepositController::class, 'history'])->name('wastes.history');

        // Vouchers
        Route::get('/vouchers', [VoucherController::class, 'index'])->name('vouchers.index');
        Route::post('/vouchers/{voucher}/exchange', [VoucherController::class, 'exchange'])->name('vouchers.exchange');
        Route::get('/my-vouchers', [VoucherController::class, 'myVouchers'])->name('vouchers.my');

        // Products & Checkout
        Route::get('/products', [CheckoutController::class, 'index'])->name('products.index');
        Route::get('/checkout/{product}', [CheckoutController::class, 'checkout'])->name('checkout');
        Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
        Route::get('/checkout/payment/{transaction}', [CheckoutController::class, 'payment'])->name('checkout.payment');
        Route::get('/transactions/history', [CheckoutController::class, 'history'])->name('transactions.history');
    });
});

Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success')->middleware('auth');

Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle']);

// Route sementara untuk menjalankan migrasi di hosting
Route::get('/run-migration', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        return 'Migrasi berhasil dijalankan! Output: <br><pre>' . \Illuminate\Support\Facades\Artisan::output() . '</pre>';
    } catch (\Exception $e) {
        return 'Gagal menjalankan migrasi: ' . $e->getMessage();
    }
});

require __DIR__.'/auth.php';
