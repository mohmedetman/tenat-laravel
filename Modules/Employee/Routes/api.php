<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\Employee\Http\Controllers\AdminEmployeeController;
use Modules\Role\Helpers\PermissionHelper;

Route::group(['prefix' => 'employees', 'middleware' => GeneralHelper::adminMiddlewares()], function () {
    Route::get('/', [AdminEmployeeController::class, 'index'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('all', 'employee'));
    Route::get('/{id}', [AdminEmployeeController::class, 'show'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'employee'));
    Route::put('{id}', [AdminEmployeeController::class, 'update'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'employee'));
    Route::put('/status/{id}', [AdminEmployeeController::class, 'changeStatus'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'employee'));
    Route::post('/', [AdminEmployeeController::class, 'store'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('store', 'employee'));
    Route::delete('/', [AdminEmployeeController::class, 'destroy'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('delete', 'employee'));
});
