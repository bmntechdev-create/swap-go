<?php

use App\Http\Controllers\Admin\Bookings\BookingController;
use App\Http\Controllers\Admin\Customer\CustomerController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\User\RoleController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('login');
});

// Route::prefix('admin/')->name('admin:')->group(function(){
Route::prefix('admin/')->group(function(){


    Route::middleware('auth')->group(function () {
    
        Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    
        //roles
        Route::resource('roles', RoleController::class)->names('roles');
    
        //user management
        Route::resource('users', UserController::class)->names('users');
        Route::post('update-user-password/{user}', [UserController::class, 'updatePassword'])->name('users.update_password');
        Route::post('chnage-user-status/{user}', [UserController::class, 'changeStatus'])->name('users.change_status');
        
        //bookings
        Route::resource('bookings', BookingController::class)->names('bookings');

        //customers
        Route::resource('customers', CustomerController::class)->names('customers');
        Route::post('change-customer-status/{customer}', [CustomerController::class, 'changeStatus'])->name('customers.change_status');
        Route::post('update-customer-password/{customer}', [CustomerController::class, 'updatePassword'])->name('customers.update_password');
        Route::get('customer-statistics', [CustomerController::class, 'statistics'])->name('customers.statistics');

    });
});



// Route::prefix('trainer')->name('trainer:')->group(base_path('routes/trainer.php'));

require __DIR__ . '/auth.php';
