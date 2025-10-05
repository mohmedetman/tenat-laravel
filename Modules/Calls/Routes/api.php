<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\Calls\Http\Controllers\CallsController;

Route::group(['prefix' => 'supervisor', 'middleware' => GeneralHelper::supervisorMiddlewares()], function () {
    Route::put('/change-call-status/{id}', [CallsController::class, 'changeStatus']);
    Route::get('/accepted-calls', [CallsController::class, 'acceptedCalls']);
    Route::get('/finished-calls', [CallsController::class, 'finishedCalls']);
});

Route::group(['prefix' => 'parent/call', 'middleware' => GeneralHelper::parentMiddlewares()], function () {
    Route::post('', [CallsController::class, 'makeCall']);
});
