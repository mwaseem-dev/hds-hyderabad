<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Web Routes
|--------------------------------------------------------------------------
*/
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms-of-service', [PageController::class, 'terms'])->name('terms');

// Public Shop Catalog & Product Detail
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/category/{category:slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/shop/{product:slug}', [ShopController::class, 'show'])->name('shop.show');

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

    // Categories Management (CRUD)
    Route::resource('categories', AdminCategoryController::class)->except(['show']);

    // Products Catalog Management (CRUD)
    Route::resource('products', AdminProductController::class)->except(['show']);

    // Testimonials Management (CRUD)
    Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);

    // Site Settings & Content
    Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
});

require __DIR__.'/auth.php';
