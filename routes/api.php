<?php

use App\Http\Controllers\HealthController;
use App\Http\Controllers\TransferController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'show']);

Route::post('/transfers', [TransferController::class, 'store']);
Route::get('/transfers/{id}', [TransferController::class, 'show'])
    ->whereNumber('id');
Route::patch('/transfers/{id}/cancel', [TransferController::class, 'cancel'])
    ->whereNumber('id');

Route::get(
    '/customers/{customerId}/transfers',
    [TransferController::class, 'indexForCustomer'],
)->whereNumber('customerId');
