<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/mingguan', [ScheduleController::class, 'weekly'])->name('jadwal.mingguan');

    Route::middleware('admin')->group(function () {
        Route::resource('guru', TeacherController::class)->parameters(['guru' => 'teacher'])->except('show');
        Route::resource('mapel', SubjectController::class)->parameters(['mapel' => 'subject'])->except('show');
        Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas'])->except('show');
        Route::resource('ruang', RoomController::class)->parameters(['ruang' => 'room'])->except('show');

        Route::resource('jadwal', ScheduleController::class)->parameters(['jadwal' => 'jadwal'])->except(['show', 'index']);
    });
});
