<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

// Tes manual dulu apakah API-nya respon
Route::get('/test', function () {
    return response()->json(['message' => 'API Berhasil Terhubung!']);
});

Route::apiResource('/products', ProductController::class);