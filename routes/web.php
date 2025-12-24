<?php

use App\Http\Controllers\ApiClientController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Route untuk halaman utama
Route::get('/', function () {
    return view('welcome');
});

// ==============================================
// ROUTE UNTUK PENGUNJUNG BIASA (PUBLIC)
// ==============================================
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// ==============================================
// ROUTE UNTUK ADMIN/CRUD (API CLIENT)
// ==============================================
Route::prefix('api-client')->name('api.products.')->group(function () {
    Route::get('/products', [ApiClientController::class, 'index'])->name('index');
    Route::get('/products/create', [ApiClientController::class, 'create'])->name('create');
    Route::post('/products', [ApiClientController::class, 'store'])->name('store');
    Route::get('/products/{id}', [ApiClientController::class, 'show'])->name('show');
    Route::get('/products/{id}/edit', [ApiClientController::class, 'edit'])->name('edit');
    Route::put('/products/{id}', [ApiClientController::class, 'update'])->name('update');
    Route::delete('/products/{id}', [ApiClientController::class, 'destroy'])->name('destroy');
    Route::get('/test-connection', [ApiClientController::class, 'testConnection'])->name('test');
});

// ==============================================
// ROUTE DEBUG (HANYA UNTUK DEVELOPMENT)
// ==============================================
Route::get('/debug-api', function () {
    return response()->json([
        'api_base_url' => env('API_BASE_URL'),
        'api_key' => substr(env('API_KEY'), 0, 10) . '...',
        'api_key_full' => env('API_KEY') // HATI-HATI: Jangan tampilkan di production!
    ]);
});

// ==============================================
// ROUTE FALLBACK UNTUK 404
// ==============================================
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});