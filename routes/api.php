<?php

use App\Helpers\GeneralHelper;
use App\Http\Controllers\SelectMenuController;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'select_menu'], function () {
    Route::get('parent-landlord-schools', [SelectMenuController::class, 'getParentsWithSchool']);
    Route::get('permissions', [SelectMenuController::class, 'permissions']);
    Route::get('roles', [SelectMenuController::class, 'roles']);
    Route::get('tenant/{name}', [SelectMenuController::class, 'getTenantIdByName']);
    Route::get('tenant-system/{systemNumber}', [SelectMenuController::class, 'getTenantIdBySystemNumber']);
    Route::get('governates', [SelectMenuController::class, 'saudiGovernates']);
    Route::get('cities/{id}', [SelectMenuController::class, 'saudiCities']);
    Route::get('schools', [SelectMenuController::class, 'schools']);
    Route::middleware(GeneralHelper::adminSchoolMiddlewares())->group(function () {
        Route::get('children', [SelectMenuController::class, 'children']);
        Route::get('packages', [SelectMenuController::class, 'packages']);
        Route::get('parents', [SelectMenuController::class, 'schoolParents']);
    });
    Route::middleware(GeneralHelper::adminLandlordMiddlewares())->group(function () {
        Route::get('/show-parents', [SelectMenuController::class, 'landParents']);
    });
    Route::middleware(GeneralHelper::parentMiddlewares())->group(function () {
        Route::get('parent-schools', [SelectMenuController::class, 'parentSchools']);
        Route::get('parent-student/{school_id}', [SelectMenuController::class, 'parentStudents']);
    });
});
Broadcast::routes(['middleware' => ['auth:sanctum']]);
