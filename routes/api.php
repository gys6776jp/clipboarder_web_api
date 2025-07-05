<?php

use App\Http\Controllers\Auth\PasswordChangeController;
use App\Http\Controllers\Auth\PasswordResetController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CbItemsController;
use App\Http\Controllers\ContactController;

Route::post('/register', [AuthController::class, 'register']);
// Route::get('/email/verify/{id}/{hash}', function ($id, $hash) {
// })->middleware(['signed'])->name('verification.verify');

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetPasswordEmail']);
Route::post('/reset-password', [PasswordResetController::class, 'reset']);
Route::post('/contact', [ContactController::class, 'contact']);

Route::middleware('auth:api')->group(function () {
    Route::post('/check-token', [AuthController::class, 'checkToken']);
    Route::post('/change-password', [PasswordChangeController::class, 'change']);
    Route::post('/cancellation', [AuthController::class, 'cancellation']);
    Route::get('/cbitems/{id}', [CbItemsController::class, 'show']);
    Route::get('/cbitems', [CbItemsController::class, 'index']);
    Route::post('/cbitems', [CbItemsController::class, 'store']);
    Route::post('/cbitems/update-disp-order', [CbItemsController::class, 'updateDispOrder']);
    Route::post('/cbitems/update-use-count', [CbItemsController::class, 'updateUseCount']);
    Route::put('/cbitems/{id}', [CbItemsController::class, 'update']);
    Route::delete('/cbitems/all', [CbItemsController::class, 'destroyAll']);
    Route::delete('/cbitems/{id}', [CbItemsController::class, 'destroy']);
});

