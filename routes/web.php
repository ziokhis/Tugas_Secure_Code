<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TiketController;

Route::get('/', function () {
    return redirect()->route('tickets.index');
});

Route::resource('tickets', TiketController::class);