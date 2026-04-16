<?php

use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\AuthController;
use App\Models\Kegiatan;
use Illuminate\Support\Facades\Route;

// Authentication
Route::get('login', [AuthController::class, 'login'])->name('login');
Route::post('authentication', [AuthController::class, 'authentication'])->name('authentication');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Landing Page
Route::get('/', function () {
    $kegiatan = Kegiatan::get();
    return view('frontend.beranda', compact('kegiatan'));
})->name('home');

// Admin Panel
Route::middleware('auth')->group(function () {
    Route::get('admin-dashboard', function () {
        $kegiatan = Kegiatan::get();
        return view('admin.dashboard', compact('kegiatan'));
    })->name('admin-dashboard');
    Route::resource('kegiatan', KegiatanController::class);
});
