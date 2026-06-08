<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ChildController;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('landing');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| FAMILIES
|--------------------------------------------------------------------------
*/

Route::get('/families', [FamilyController::class, 'index']);
Route::post('/families', [FamilyController::class, 'store']);
Route::delete('/families/{family}', [FamilyController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| CHILDREN
|--------------------------------------------------------------------------
*/

Route::post('/children', [ChildController::class, 'store']);
Route::put('/children/{child}', [ChildController::class, 'update']);
Route::delete('/children/{child}', [ChildController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| CALENDAR
|--------------------------------------------------------------------------
*/

Route::get('/calendar', [EventController::class, 'index']);
Route::post('/calendar', [EventController::class, 'store']);

/*
|--------------------------------------------------------------------------
| EXPENSES
|--------------------------------------------------------------------------
*/

Route::get('/expenses', [ExpenseController::class, 'index']);
Route::post('/expenses', [ExpenseController::class, 'store']);
Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| MESSAGES
|--------------------------------------------------------------------------
*/

Route::get('/messages', function () {
    return view('messages.index');
});

Route::get('/families/{family}', [FamilyController::class, 'show']);

Route::delete('/calendar/{event}', [EventController::class, 'destroy']);
/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
