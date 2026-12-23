<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\JobsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TechnicianController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\UserController;
use App\Models\Role;
use Illuminate\Support\Facades\Route;

// Login lives at "/" and "/login" (see routes/auth.php).
Route::get('/', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('home');
Route::post('/', [AuthenticatedSessionController::class, 'store'])
    ->middleware('guest');

// Legacy spelling kept working.
Route::redirect('/boking', '/booking');
Route::redirect('/customer', '/customers');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Own profile: every role.
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/upload', [ProfileController::class, 'photo'])->name('image.upload');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');

    // Customers + booking: Super Admin, Admin and Staff.
    // (Super Admin always passes the role middleware.)
    Route::middleware('role:'.Role::ADMIN_NAME.','.Role::STAFF_NAME)->group(function (): void {
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
        Route::post('/customers/{customer}/assign', [CustomerController::class, 'assign'])->name('customers.assign');
        Route::post('/customers/{customer}/status', [CustomerController::class, 'updateStatus'])->name('customers.status');

        Route::get('/booking', [BookingController::class, 'index'])->name('booking');
        Route::get('/technicians', [TechnicianController::class, 'index'])->name('technicians');
    });

    // Deleting customers: Admin / Super Admin only (Staff cannot delete).
    Route::middleware('role:'.Role::ADMIN_NAME)->group(function (): void {
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

        // Money + finished work + user management: Admin / Super Admin only.
        Route::get('/account', [AccountController::class, 'index'])->name('account');
        Route::get('/history', [HistoryController::class, 'index'])->name('history');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    // Jobs: Technician sees only own jobs; Admin / Super Admin see all.
    Route::middleware('role:'.Role::ADMIN_NAME.','.Role::TECHNICIAN_NAME)->group(function (): void {
        Route::get('/jobs', [JobsController::class, 'index'])->name('jobs');
        Route::post('/jobs/{customer}/status', [JobsController::class, 'updateStatus'])->name('jobs.status');
        Route::post('/jobs/{customer}/payment', [JobsController::class, 'addPayment'])->name('jobs.payment');
    });

    // Trash / restore / permanent delete: Super Admin ONLY.
    // Admin can delete, but gets 403 here.
    Route::middleware('role:'.Role::SUPER_ADMIN_NAME)->group(function (): void {
        Route::get('/trash', [TrashController::class, 'index'])->name('trash');
        Route::post('/trash/customers/{id}/restore', [TrashController::class, 'restoreCustomer'])->name('trash.customers.restore');
        Route::delete('/trash/customers/{id}', [TrashController::class, 'forceDeleteCustomer'])->name('trash.customers.force-delete');
        Route::post('/trash/users/{id}/restore', [TrashController::class, 'restoreUser'])->name('trash.users.restore');
        Route::delete('/trash/users/{id}', [TrashController::class, 'forceDeleteUser'])->name('trash.users.force-delete');
    });
});

require __DIR__.'/auth.php';
