<?php

use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\HistoryController;
use Illuminate\Support\Facades\Route;

// All route names are prefixed with 'admin.'.
Route::redirect('/', '/admin/dashboard', 301);
Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

//History
Route::get('history', [HistoryController::class, 'render'])->name('history');
Route::get('history-type', [HistoryController::class, 'renderType'])->name('history.type');
Route::get('history-entity', [HistoryController::class, 'renderEntity'])->name('history.entity');
