<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Web Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Order submission (rate limited to 10 per minute, with honeypot check in controller)
Route::post('/order', [OrderController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('order.store');

// Order success confirmation (retrieves order via session flash, no ID in URL)
Route::get('/order/success', [OrderController::class, 'success'])
    ->name('order.success');

/*
|--------------------------------------------------------------------------
| Admin Management Routes (Protected by Auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Dashboard with status counts
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Order Management (List with filters, Detail, Status/Charge updates)
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');

    // Services Management (CRUD)
    Route::resource('services', AdminServiceController::class)->except(['show']);
});

require __DIR__.'/auth.php';
