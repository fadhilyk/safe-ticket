<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Buyer\DashboardController as BuyerDashboardController;
use App\Http\Controllers\Buyer\TransactionController as BuyerTransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\TicketController as SellerTicketController;
use App\Http\Controllers\Seller\TransactionController as SellerTransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace.index');
Route::get('/tickets/{id}', [MarketplaceController::class, 'show'])->name('tickets.show');

Route::middleware(['auth', 'check.suspended'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'check.suspended', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/tickets', [SellerTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/create', [SellerTicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [SellerTicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{id}/edit', [SellerTicketController::class, 'edit'])->name('tickets.edit');
    Route::put('/tickets/{id}', [SellerTicketController::class, 'update'])->name('tickets.update');
    Route::delete('/tickets/{id}', [SellerTicketController::class, 'destroy'])->name('tickets.destroy');
    Route::get('/transactions', [SellerTransactionController::class, 'index'])->name('transactions.index');
});

Route::middleware(['auth', 'check.suspended', 'role:buyer'])->group(function () {
    Route::get('/buyer/dashboard', [BuyerDashboardController::class, 'index'])->name('buyer.dashboard');
    Route::post('/tickets/{id}/buy', [BuyerTransactionController::class, 'buy'])->name('tickets.buy');
    Route::get('/buyer/transactions', [BuyerTransactionController::class, 'index'])->name('buyer.transactions.index');
    Route::post('/transactions/{id}/upload-proof', [BuyerTransactionController::class, 'uploadProof'])->name('transactions.upload-proof');
    Route::post('/transactions/{id}/confirm', [BuyerTransactionController::class, 'confirm'])->name('transactions.confirm');
});

Route::middleware(['auth', 'check.suspended', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users/{id}/suspend', [AdminUserController::class, 'suspend'])->name('users.suspend');
    Route::post('/users/{id}/activate', [AdminUserController::class, 'activate'])->name('users.activate');
    Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
    Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    Route::post('/transactions/{id}/verify', [AdminTransactionController::class, 'verify'])->name('transactions.verify');
    Route::post('/transactions/{id}/reject', [AdminTransactionController::class, 'reject'])->name('transactions.reject');
});

require __DIR__.'/auth.php';

// TODO: HAPUS setelah deploy + migration selesai
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
Route::get('/deploy/run', function () {
    $output = '';
    $hasError = false;
    try {
        $dirs = [
            storage_path('logs'),
            storage_path('framework/cache'),
            storage_path('framework/sessions'),
            storage_path('framework/views'),
            public_path('storage'),
            public_path('storage/tickets'),
        ];
        foreach ($dirs as $dir) {
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0775, true);
                $output .= "DIR: Created $dir\n";
            }
        }
    } catch (\Throwable $e) {
        $output .= 'DIR ERROR: ' . $e->getMessage() . "\n";
        $hasError = true;
    }
    try {
        Artisan::call('key:generate', ['--force' => true]);
        $output .= Artisan::output();
    } catch (\Throwable $e) {
        $output .= 'KEY ERROR: ' . $e->getMessage() . "\n";
        $hasError = true;
    }
    try {
        Artisan::call('migrate', ['--force' => true]);
        $output .= Artisan::output();
    } catch (\Throwable $e) {
        $output .= 'MIGRATE ERROR: ' . $e->getMessage() . "\n";
        $hasError = true;
    }
    try {
        Artisan::call('db:seed', ['--force' => true]);
        $output .= Artisan::output();
    } catch (\Throwable $e) {
        $output .= 'SEED ERROR: ' . $e->getMessage() . "\n";
        $hasError = true;
    }
    $output .= "\nPHP: " . PHP_VERSION;
    $output .= "\nAPP_KEY: " . (env('APP_KEY') ? 'SET' : 'EMPTY');
    $output .= "\nDB_CONNECTION: " . env('DB_CONNECTION');
    $output .= "\nDB_DATABASE: " . env('DB_DATABASE');
    $output .= "\nDB_HOST: " . env('DB_HOST');
    $output .= "\nAPP_ENV: " . env('APP_ENV');
    $output .= "\nAPP_DEBUG: " . (env('APP_DEBUG') ? 'true' : 'false');
    $style = $hasError ? 'color:red' : 'color:green';
    return '<pre style="' . $style . '">' . e($output) . '</pre><hr><p style="color:red;font-weight:bold">HAPUS route ini setelah deploy!</p>';
});
