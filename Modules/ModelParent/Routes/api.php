<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\ModelParent\Http\Controllers\AdminModelParentController;
use Modules\ModelParent\Http\Controllers\ModelParentController;
use Modules\ModelParent\Http\Controllers\SchoolModelParentController;
use Modules\Role\Helpers\PermissionHelper;

Route::group(['prefix' => 'school/parents', 'middleware' => GeneralHelper::adminSchoolMiddlewares()], function () {
    Route::get('', [SchoolModelParentController::class, 'index'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('all', 'parent'));
    Route::get('/{id}', [SchoolModelParentController::class, 'show'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'parent'));
    Route::post('', [SchoolModelParentController::class, 'store'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('store', 'parent'));
    Route::put('/{id}', [SchoolModelParentController::class, 'update'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'parent'));
});

Route::group(['prefix' => 'admin/parents', 'middleware' => GeneralHelper::adminMiddlewares()], function () {
    Route::get('', [AdminModelParentController::class, 'index'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('all', 'parent'));
    Route::get('/{id}', [AdminModelParentController::class, 'show'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'parent'));
    Route::get('school/{id}', [AdminModelParentController::class, 'getParentsBySchool'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'parent'));
    // Route::post('', [AdminModelParentController::class, 'store']);
    // ->middleware(PermissionHelper::getPermissionNameMiddleware('store', 'parent'));
    // Route::put('/{id}', [AdminModelParentController::class, 'update']);
    // ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'parent'));
    // Route::delete('', [AdminModelParentController::class, 'destroy']);
    // ->middleware(PermissionHelper::getPermissionNameMiddleware('delete', 'parent'));
});

Route::group(['prefix' => 'parent', 'middleware' => GeneralHelper::parentMiddlewares()], function () {
    Route::post('update-location', [ModelParentController::class, 'updateLocation']);
});
