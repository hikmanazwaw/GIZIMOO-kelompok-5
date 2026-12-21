<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BalitaController;
use App\Http\Controllers\BidanController;
use App\Http\Controllers\BidanProfileController;
use App\Http\Controllers\ConsultationAvailabilitySlotController;
use App\Http\Controllers\ConsultationCategoryController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ConsultationMessageController;
use App\Http\Controllers\ConsultationScheduleController;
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

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/features', 'features')->name('features');
Route::view('/services', 'services')->name('services');

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->name('login.store');

Route::get('/pemantauan', [MonitoringController::class, 'index'])->name('monitoring.index');
Route::get('/pemantauan/gizi', [MonitoringController::class, 'nutritionCharts'])->name('monitoring.nutrition-charts');
Route::get('/pemantauan/imunisasi', [MonitoringController::class, 'immunizations'])->name('monitoring.immunizations');
Route::get('/jadwal-imunisasi', [ImmunizationTimelineController::class, 'index'])->name('immunization-timelines.index');
Route::get('/balita/{balita}/jadwal-imunisasi', [ImmunizationTimelineController::class, 'child'])->name('immunization-timelines.child');
Route::get('/ibu-hamils/{ibuHamil}/jadwal-imunisasi', [ImmunizationTimelineController::class, 'mother'])->name('immunization-timelines.mother');
Route::get('/pengingat', [ReminderController::class, 'index'])->name('reminders.index');

Route::get('/konsultasi-bidan', [ConsultationController::class, 'index'])->name('consultations.index');
Route::get('/konsultasi-offline', [ConsultationController::class, 'offlineIndex'])->name('consultations.offline');
Route::get('/konsultasi-bidan/buat', [ConsultationController::class, 'create'])->name('consultations.create');
Route::get('/konsultasi-online', [ConsultationController::class, 'onlineIndex'])->name('consultations.online');
Route::get('/konsultasi-online/bidan', [ConsultationController::class, 'onlineMidwives'])->name('consultations.online.midwives');
Route::get('/konsultasi-online/pesan', [ConsultationController::class, 'onlineMessages'])->name('consultations.online.messages');
Route::get('/konsultasi-online/riwayat', [ConsultationController::class, 'onlineHistory'])->name('consultations.online.history');
Route::post('/konsultasi-online/mulai', [ConsultationController::class, 'startOnline'])
    ->middleware('throttle:10,1')
    ->name('consultations.online.start');
Route::get('/konsultasi-online/{consultation}/chat', [ConsultationController::class, 'onlineChat'])
    ->name('consultations.online.chat');
Route::post('/konsultasi-bidan', [ConsultationController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('consultations.store');
Route::post('/konsultasi-bidan/{consultation}/messages', [ConsultationMessageController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('consultations.messages.store');
Route::post('/konsultasi-bidan/{consultation}/jadwal', [ConsultationScheduleController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('consultations.schedules.store');

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/konsultasi-bidan/ketersediaan', [ConsultationAvailabilitySlotController::class, 'index'])
        ->name('consultation-availability.index');
    Route::post('/konsultasi-bidan/ketersediaan', [ConsultationAvailabilitySlotController::class, 'store'])
        ->name('consultation-availability.store');
    Route::delete('/konsultasi-bidan/slot/{consultationAvailabilitySlot}', [ConsultationAvailabilitySlotController::class, 'destroy'])
        ->name('consultation-availability.destroy');
    Route::patch('/konsultasi-bidan/{consultation}/status', [ConsultationController::class, 'respond'])
        ->name('consultations.respond');
    Route::patch('/konsultasi-jadwal/{consultationSchedule}/respons', [ConsultationScheduleController::class, 'respond'])
        ->name('consultation-schedules.respond');

    Route::get('/admin/kategori-konsultasi', [ConsultationCategoryController::class, 'index'])
        ->name('consultation-categories.index');
    Route::post('/admin/kategori-konsultasi', [ConsultationCategoryController::class, 'store'])
        ->name('consultation-categories.store');
    Route::put('/admin/kategori-konsultasi/{consultation_category}', [ConsultationCategoryController::class, 'update'])
        ->name('consultation-categories.update');

    Route::get('/profil-bidan', [BidanProfileController::class, 'edit'])->name('bidan-profile.edit');
    Route::put('/profil-bidan', [BidanProfileController::class, 'update'])->name('bidan-profile.update');

    Route::post('/ibu-hamils/{ibu_hamil}/skrining-tetanus', [MaternalTetanusStatusController::class, 'store'])
        ->name('maternal-tetanus-statuses.store');
    Route::post('/pengingat/balita/{immunization}/sudah-diberikan', [ImmunizationController::class, 'markGiven'])
        ->name('immunizations.mark-given');
    Route::post('/pengingat/ibu/{ibu_immunization}/sudah-diberikan', [IbuImmunizationController::class, 'markGiven'])
        ->name('ibu-immunizations.mark-given');

    Route::resource('balita', BalitaController::class)->except(['index', 'show'])
        ->parameters(['balita' => 'balita']);
    Route::resource('bidans', BidanController::class)->except(['index', 'show']);
    Route::resource('growth-records', GrowthRecordController::class)->except(['index', 'show']);
    Route::resource('immunizations', ImmunizationController::class)->except(['index', 'show']);
    Route::resource('ibu-hamils', IbuHamilController::class)
        ->except(['index', 'show'])
        ->parameters(['ibu-hamils' => 'ibu_hamil']);
    Route::resource('ibu-growth-records', IbuGrowthRecordController::class)->except(['index', 'show']);
    Route::resource('ibu-immunizations', IbuImmunizationController::class)->except(['index', 'show']);
    Route::resource('immunization-schedules', ImmunizationScheduleController::class)
        ->except(['show', 'destroy']);
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('posyandus', PosyanduController::class)->except(['show']);
});

Route::resource('balita', BalitaController::class)->only(['index', 'show'])
    ->parameters(['balita' => 'balita']);
Route::resource('bidans', BidanController::class)->only(['index', 'show']);
Route::resource('growth-records', GrowthRecordController::class)->only(['index', 'show']);
Route::resource('immunizations', ImmunizationController::class)->only(['index', 'show']);
Route::resource('ibu-hamils', IbuHamilController::class)
    ->only(['index', 'show'])
    ->parameters(['ibu-hamils' => 'ibu_hamil']);
Route::resource('ibu-growth-records', IbuGrowthRecordController::class)->only(['index', 'show']);
Route::resource('ibu-immunizations', IbuImmunizationController::class)->only(['index', 'show']);
Route::get('/konsultasi-bidan/{consultation}', [ConsultationController::class, 'show'])->name('consultations.show');
