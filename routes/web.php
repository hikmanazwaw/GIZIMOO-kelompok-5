<?php

use App\Http\Controllers\BalitaController;
use App\Http\Controllers\BidanController;
use App\Http\Controllers\GrowthRecordController;
use App\Http\Controllers\IbuGrowthRecordController;
use App\Http\Controllers\IbuHamilController;
use App\Http\Controllers\IbuImmunizationController;
use App\Http\Controllers\ImmunizationController;
use App\Http\Controllers\MonitoringController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::view('/about', 'about')->name('about');
Route::view('/features', 'features')->name('features');

Route::get('/pemantauan', [MonitoringController::class, 'index'])->name('monitoring.index');
Route::get('/pemantauan/imunisasi', [MonitoringController::class, 'immunizations'])->name('monitoring.immunizations');

Route::resource('balita', BalitaController::class)->parameters([
    'balita' => 'balita',
]);

Route::resource('bidans', BidanController::class);
Route::resource('growth-records', GrowthRecordController::class);
Route::resource('immunizations', ImmunizationController::class);
Route::resource('ibu-hamils', IbuHamilController::class)->parameters([
    'ibu-hamils' => 'ibu_hamil',
]);
Route::resource('ibu-growth-records', IbuGrowthRecordController::class);
Route::resource('ibu-immunizations', IbuImmunizationController::class);
