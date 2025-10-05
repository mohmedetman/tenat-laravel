<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\Role\Helpers\PermissionHelper;
use Modules\Supervisor\Http\Controllers\AdminSupervisorController;

Route::group(['prefix' => 'supervisor', 'middleware' => GeneralHelper::adminSchoolMiddlewares()], function () {
    Route::get('/', [AdminSupervisorController::class, 'index'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('all', 'supervisor'));
    Route::get('/{id}', [AdminSupervisorController::class, 'show'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'supervisor'));
    Route::put('{id}', [AdminSupervisorController::class, 'update'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'supervisor'));
    Route::put('status/{id}', [AdminSupervisorController::class, 'changeStatus'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'supervisor'));
    Route::post('/', [AdminSupervisorController::class, 'store'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('store', 'supervisor'));
    Route::delete('/', [AdminSupervisorController::class, 'destroy'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('delete', 'supervisor'));
});
