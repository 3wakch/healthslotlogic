<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');
Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/appointments/history', [AppointmentController::class, 'history'])->name('appointments.history');
Route::get('/appointments/{appointment}/result', [AppointmentController::class, 'result'])->name('appointments.result');
