<?php

use App\Http\Controllers\BrandController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('brands.index');
});

Route::get('/mahasiswa', function () {
    return view('mahasiswa');
});

Route::resource('brands', BrandController::class);
