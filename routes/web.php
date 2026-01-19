<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ReportController;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('events', EventController::class);

Route::get('registrations', [RegistrationController::class, 'index'])->name('registrations.index');

Route::get('attendances', [AttendanceController::class, 'index'])->name('attendances.index');

Route::post('events/{event}/register', [RegistrationController::class, 'store'])->name('events.register');

Route::delete('registrations/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');

Route::post('attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');

Route::get('attendance/check-in', [AttendanceController::class, 'showCheckIn'])->name('attendance.checkin.form');

Route::delete('attendance/{attendance}', [AttendanceController::class, 'delete'])->name('attendance.delete');

Route::get('reports/event/{event}', [ReportController::class, 'eventReport'])->name('reports.event');

Route::get('reports/user/{user}', [ReportController::class, 'userReport'])->name('reports.user');

Route::get('reports/event/{event}/export/{format}', [ReportController::class, 'exportEvent'])->name('reports.export');

Route::get('qr/{qr_code}', function ($qr_code) {
    return response(QrCode::generate($qr_code))->header('Content-Type', 'image/png');
})->name('qr.generate');
