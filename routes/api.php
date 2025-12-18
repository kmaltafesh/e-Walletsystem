<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\TopupController;
use App\Http\Controllers\Api\TransferController;
use App\Http\Controllers\Api\WalletController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Wallet
    Route::get('/wallet', [WalletController::class, 'index']);

    // Transfers
    Route::post('/transfer', [TransferController::class, 'send']);

    // Topup
});
