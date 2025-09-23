<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Middleware\JwtMiddleware;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware([JwtMiddleware::class])->group(function () {
    Route::apiResource('/products', ProductController::class);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Route::middleware('auth:api')->group(function () {
//         Route::post('logout', [AuthController::class, 'logout']);
//         // Route::post('refresh', [AuthController::class, 'refresh']);
//         // Route::get('user', [AuthController::class, 'user']);
//         Route::apiResource('/products', ProductController::class);
//     });



// Route::apiResource('/products', ProductController::class);



