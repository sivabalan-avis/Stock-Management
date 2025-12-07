<?php
use App\Http\Controllers\AuthController;

// use app\Http\Controllers\ProductController;
// use app\Http\Controllers\VendorController;

Route::get('/swagger-test', function () {
    return ['success' => true, 'message' => 'Swagger auto generation working'];
});


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
});

Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password',  [AuthController::class, 'resetPassword']);



// Route::get('/products', [ProductController::class, 'index']);
// Route::post('/products', [ProductController::class, 'store']);
// Route::get('/products/{id}', [ProductController::class, 'show']);
// Route::put('/products/{id}', [ProductController::class, 'update']);
// Route::delete('/products/{id}', [ProductController::class, 'destroy']);


// Route::get('/vendors', [VendorController::class, 'index']);
// Route::post('/vendors', [VendorController::class, 'store']);
// Route::get('/vendors/{id}', [VendorController::class, 'show']);
// Route::put('/vendors/{id}', [VendorController::class, 'update']);
// Route::delete('/vendors/{id}', [VendorController::class, 'destroy']);

