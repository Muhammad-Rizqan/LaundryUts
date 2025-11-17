<?php

use App\Http\Controllers\KostumerController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('order.index');
});

Route::resource('kostumers', KostumerController::class);
Route::resource('order', OrderController::class);