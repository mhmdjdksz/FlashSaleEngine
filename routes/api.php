<?php

use App\Http\Controllers\FlashSaleController;
use Illuminate\Support\Facades\Route;

Route::prefix('products')->group(function () {
    Route::get('/',[FlashSaleController::class,'products']);
    Route::post('/{id}/reserve',[FlashSaleController::class,'reserve']);
});
Route::post('orders',[FlashSaleController::class,'orders']);
