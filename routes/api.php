<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;


Route::prefix('products')->group(function () {
    Route::get('/', [ProductApiController::class, 'index']);            // GET  /api/products
    Route::get('/datatables', [ProductApiController::class, 'datatables']); // GET /api/products/datatables
    Route::get('/filter', [ProductApiController::class, 'filter']);     // GET  /api/products/filter?category=...&sort=...

    Route::get('/{id}', [ProductApiController::class, 'show']);         // GET  /api/products/{id}
    Route::post('/', [ProductApiController::class, 'store']);           // POST /api/products
    Route::match(['put', 'patch'], '/{id}', [ProductApiController::class, 'update']); // PUT/PATCH /api/products/{id}
    Route::delete('/{id}', [ProductApiController::class, 'destroy']);   // DELETE /api/products/{id}

    Route::post('/{id}/restore', [ProductApiController::class, 'restore']); // POST /api/products/{id}/restore
});
