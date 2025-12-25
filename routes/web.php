<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;

// Serve product images - PUBLIC route (no auth required)
Route::get('/images/products/{filename}', function ($filename) {
    try {
        // Sanitize filename to prevent directory traversal
        $filename = basename($filename);
        
        // Remove any query parameters
        $filename = explode('?', $filename)[0];
        
        $path = storage_path('app/public/products/' . $filename);
        
        if (!file_exists($path) || !is_file($path)) {
            \Log::warning("Image not found: {$path}");
            abort(404, 'Image not found');
        }
        
        $file = file_get_contents($path);
        
        // Determine content type based on file extension
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
        ];
        
        $contentType = $mimeTypes[$extension] ?? 'application/octet-stream';
        
        return response($file, 200)
            ->header('Content-Type', $contentType)
            ->header('Content-Length', filesize($path))
            ->header('Cache-Control', 'public, max-age=31536000');
    } catch (\Exception $e) {
        \Log::error("Error serving image: " . $e->getMessage());
        abort(404, 'Error loading image');
    }
})->where('filename', '.*')->name('storage.products');

// Public routes
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('products.index');
    }
    return redirect()->route('login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected routes - require authentication
Route::middleware(['auth'])->group(function () {
    // Product routes
    Route::resource('/products', ProductController::class);
    
    // Transaction routes
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    
    // Report routes
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});
