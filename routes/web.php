<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\BokingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\JobsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TechnicianController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
})->middleware('guest')->name('login');
Route::post('/', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard',[DashboardController::class, 'dashboard'])->name('dashboard');
});


Route::middleware('auth')->group(function () {
    
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
        Route::post('/upload', [ProfileController::class, 'photo'])->name('image.upload');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


//Customer route.
    Route::middleware(['role:Admin'])->group(function (){
        Route::get('/customer', [CustomerController::class, 'index'])->name('customer');
        Route::post('/add/customer', [CustomerController::class, 'create'])->name('add.customer');
        Route::post('/customer/update/{id}', [CustomerController::class, 'update'])->name('update.customer');
    });



//Boking route.
    Route::middleware(['role:Admin'])->group(function (){
        Route::get('/boking', [BokingController::class, 'index'])->name('boking');
    });



//Jobs route.
    Route::middleware(['role:Technician'])->group(function (){
        Route::get('/jobs', [JobsController::class, 'index'])->name('jobs');
    });




//Technician route.
    Route::middleware(['role:Technician'])->group(function (){
        Route::get('/technician', [TechnicianController::class, 'index'])->name('technician');
    });




//Account route.
    Route::middleware(['role:Admin'])->group(function (){
        Route::get('/account', [AccountController::class, 'index'])->name('account');
    });



//History route.
    Route::middleware(['role:Admin'])->group(function (){
    Route::get('/history', [HistoryController::class, 'index'])->name('history');
    });



//Settings route.
    Route::middleware(['role:Staff'])->group(function (){
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    });
});



require __DIR__.'/auth.php';
