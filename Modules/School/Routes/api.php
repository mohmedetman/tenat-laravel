<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\Role\Helpers\PermissionHelper;
use Modules\School\Http\Controllers\AdminSchoolController;

Route::group(['prefix' => 'admin/schools', 'middleware' => GeneralHelper::adminLandlordMiddlewares()], function () {
    Route::get('', [AdminSchoolController::class, 'index'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('all', 'school'));
    Route::get('/{id}', [AdminSchoolController::class, 'show'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'school'));
    Route::patch('/{id}', [AdminSchoolController::class, 'approveSchool'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('approve', 'school'));
    Route::put('/status/{id}', [AdminSchoolController::class, 'changeStatus'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('approve', 'school'));
    Route::post('', [AdminSchoolController::class, 'store'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('store', 'school'));
    Route::post('/{id}', [AdminSchoolController::class, 'update'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'school'));
    Route::delete('/{id}', [AdminSchoolController::class, 'destroy'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('delete', 'school'));
});
