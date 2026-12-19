<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BalitaController;
use App\Http\Controllers\BidanController;
use App\Http\Controllers\GrowthRecordController;
use App\Http\Controllers\IbuGrowthRecordController;
use App\Http\Controllers\IbuHamilController;
use App\Http\Controllers\IbuImmunizationController;
use App\Http\Controllers\ImmunizationController;
use App\Http\Controllers\ImmunizationScheduleController;
use App\Http\Controllers\ImmunizationTimelineController;
use App\Http\Controllers\MaternalTetanusStatusController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\PosyanduController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::view('/about', 'about')->name('about');
Route::view('/features', 'features')->name('features');

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->name('login.store');

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/pemantauan', [MonitoringController::class, 'index'])->name('monitoring.index');
    Route::get('/pemantauan/imunisasi', [MonitoringController::class, 'immunizations'])->name('monitoring.immunizations');
    Route::get('/jadwal-imunisasi', [ImmunizationTimelineController::class, 'index'])->name('immunization-timelines.index');
    Route::get('/balita/{balita}/jadwal-imunisasi', [ImmunizationTimelineController::class, 'child'])->name('immunization-timelines.child');
    Route::get('/ibu-hamils/{ibuHamil}/jadwal-imunisasi', [ImmunizationTimelineController::class, 'mother'])->name('immunization-timelines.mother');
    Route::post('/ibu-hamils/{ibu_hamil}/skrining-tetanus', [MaternalTetanusStatusController::class, 'store'])->name('maternal-tetanus-statuses.store');
    Route::get('/pengingat', [ReminderController::class, 'index'])->name('reminders.index');
    Route::post('/pengingat/balita/{immunization}/sudah-diberikan', [ImmunizationController::class, 'markGiven'])->name('immunizations.mark-given');
    Route::post('/pengingat/ibu/{ibu_immunization}/sudah-diberikan', [IbuImmunizationController::class, 'markGiven'])->name('ibu-immunizations.mark-given');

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
    Route::resource('immunization-schedules', ImmunizationScheduleController::class)
        ->except(['show', 'destroy']);
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('posyandus', PosyanduController::class)->except(['show']);
});
