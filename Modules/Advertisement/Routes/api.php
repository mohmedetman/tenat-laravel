<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\Advertisement\Http\Controllers\AdminAdvertisementController;
use Modules\Advertisement\Http\Controllers\AdvertisementController;
use Modules\Advertisement\Http\Controllers\ParentAdController;
use Modules\Advertisement\Http\Controllers\SchoolAdController;
use Modules\Role\Helpers\PermissionHelper;

Route::group(['prefix' => 'admin/advertisement', 'middleware' => GeneralHelper::adminLandlordMiddlewares() ], function () {
    Route::get('', [AdminAdvertisementController::class, 'index'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('all', 'advertisements'));
    Route::get('{id}', [AdminAdvertisementController::class, 'show'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'advertisements'));
    Route::post('', [AdminAdvertisementController::class, 'store'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('store', 'advertisements'));
    Route::put('{id}', [AdminAdvertisementController::class, 'update'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'advertisements'));
    Route::put('change_status/{id}', [AdminAdvertisementController::class, 'changeStatus'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'advertisements'));
    Route::delete('', [AdminAdvertisementController::class, 'destroy'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('delete', 'advertisements'));
});

Route::group(['prefix' => 'school/advertisement', 'middleware' => GeneralHelper::adminSchoolMiddlewares() ], function () {
    Route::get('', [SchoolAdController::class, 'index'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('all', 'advertisements'));
    Route::get('{id}', [SchoolAdController::class, 'show'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'advertisements'));
    Route::post('', [SchoolAdController::class, 'store'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('store', 'advertisements'));
    Route::put('{id}', [SchoolAdController::class, 'update'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'advertisements'));
    Route::delete('', [SchoolAdController::class, 'destroy'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('delete', 'advertisements'));
});

Route::group(['prefix' => 'parent/advertisement', 'middleware' => GeneralHelper::parentMiddlewares() ], function () {
    Route::get('', [ParentAdController::class, 'index']);
    Route::get('{id}', [ParentAdController::class, 'show']);
    Route::post('', [ParentAdController::class, 'store']);
    Route::put('{id}', [ParentAdController::class, 'update']);
    Route::delete('', [ParentAdController::class, 'destroy']);
});

Route::group(['prefix' => 'public/advertisement'], function () {
    Route::get('', [AdvertisementController::class, 'index']);
    Route::get('/{id}', [AdvertisementController::class, 'show']);
});
