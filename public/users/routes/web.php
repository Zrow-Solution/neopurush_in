<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\Subscription\SubscriptionController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', [AppController::class, 'dashboard'])->name('dashboard');

Route::get('/users', [UserController::class, 'index'])->name('users');

Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscription');

Route::post('/subscription/set-merchant', [SubscriptionController::class, 'setMerchant'])
    ->name('subscription.setMerchant');
