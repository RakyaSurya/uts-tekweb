<?php
require __DIR__.'/auth.php';

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('barangs.index');
});


Route::middleware('auth')->group(function () {

    // Dashboard (optional)
    Route::get('/dashboard', function () {
        return redirect()->route('barangs.index');
    })->name('dashboard');

    // Barang (CRUD)
    Route::resource('barangs', BarangController::class);

    // Profil user
    Route::get('profile', [ProfileController::class,'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class,'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class,'password'])->name('profile.password');
});

// Admin-only routes
Route::middleware(['auth','is_admin'])->prefix('admin')->name('admin.')->group(function(){
    Route::resource('users', AdminUserController::class);
});
