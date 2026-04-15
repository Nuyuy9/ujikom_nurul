<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KaryawanController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;


// ================= WELCOME =================
Route::get('/', function () {
    return view('welcome');
});


// ================= AUTH =================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');

// logout (CLEAR SESSION + SECURITY)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.process');


// ================= REDIRECT AFTER LOGIN =================
Route::get('/redirect', function () {

    $user = Auth::user();

    if ($user->hasRole('admin')) {
        return redirect()->route('admin.index');
    }

    return redirect()->route('karyawan.index');

})->middleware('auth');


// ================= ADMIN ROUTES =================
Route::middleware(['auth', 'role:admin', 'nocache'])->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index');

    Route::post('/admin/store', [AdminController::class, 'store'])
        ->name('admin.store');

    Route::put('/admin/update/{id}', [AdminController::class, 'update'])
        ->name('admin.update');

    Route::delete('/admin/{id}', [AdminController::class, 'delete'])
        ->name('admin.delete');
});


// ================= KARYAWAN ROUTES =================
Route::middleware(['auth', 'role:user', 'nocache'])->group(function () {

    Route::get('/karyawan', [KaryawanController::class, 'index'])
        ->name('karyawan.index');

    Route::put('/karyawan/status/{id}', [KaryawanController::class, 'updateStatus'])
        ->name('karyawan.updateStatus');

    Route::put('/karyawan/upload/{id}', [KaryawanController::class, 'uploadFile'])
        ->name('karyawan.upload');
});


// ================= PROFILE =================
Route::middleware(['auth', 'nocache'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});