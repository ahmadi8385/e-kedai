<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Owner\AccountRequestController;
use App\Http\Controllers\Owner\CategoryController;
use App\Http\Controllers\Owner\DashboardController;
use App\Http\Controllers\Owner\PasswordController;
use App\Http\Controllers\Owner\ProductController;
use App\Http\Controllers\Owner\StaffController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware(['guest', 'throttle:login'])
    ->name('login.store');
Route::get('/register', [RegisteredUserController::class, 'create'])
    ->middleware('guest')
    ->name('register.create');
Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware(['guest', 'throttle:register'])
    ->name('register.store');

Route::middleware('auth')->group(function () {
    Route::view('/profile', 'profile')->name('profile');

    Route::get('/dashboard', function (Request $request): RedirectResponse {
        $destination = $request->user()->isOwner() ? 'owner.dashboard' : 'orders.index';

        return redirect()->route($destination);
    })->name('dashboard');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

    Route::resource('orders', OrderController::class)->only(['index', 'show', 'create', 'store']);

    Route::middleware('can:manage-shop')->group(function () {
        Route::resource('orders', OrderController::class)->only(['edit', 'update', 'destroy']);
    });

    Route::middleware('can:manage-shop')->prefix('owner')->name('owner.')->group(function () {
        Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
        Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
        Route::resource('account-requests', AccountRequestController::class)->only(['index', 'update', 'destroy']);

        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('staff', StaffController::class)->except(['show']);

        Route::get('/', DashboardController::class)->name('dashboard');
    });
});
