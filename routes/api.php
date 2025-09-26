<?php

declare(strict_types=1);

use App\Http\Controllers\API\V1\LoginController;
use App\Http\Controllers\API\V1\RegisterController;
use App\Http\Controllers\API\V1\TransactionController;
use App\Http\Controllers\API\V1\WalletController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Welcome to the Sproutly Backend Test API',
    ]);
});

Route::prefix('v1')->as('api.v1.')->group(function () {

    Route::middleware('guest:sanctum')->group(function () {
        Route::post('auth/register', [RegisterController::class, 'store'])->name('auth.register');
        Route::post('auth/login', [LoginController::class, 'store'])->name('auth.login');
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('wallets', [WalletController::class, 'index'])->name('wallets.index');

        Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::post('transactions', [TransactionController::class, 'store'])->name('transactions.store');
        Route::post('transactions/export', [TransactionController::class, 'export'])->name('transactions.export');
    });

});
