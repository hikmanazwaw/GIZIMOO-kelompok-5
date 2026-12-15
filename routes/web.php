<?php

use App\Http\Controllers\BalitaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::view('/about', 'about')->name('about');

Route::resource('balita', BalitaController::class)->parameters([
    'balita' => 'balita',
]);
