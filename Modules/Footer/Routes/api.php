<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\Footer\Http\Controllers\FooterDashboardController;
use Modules\Role\Helpers\PermissionHelper;

Route::group(['prefix' => 'admin/footer', 'middleware' => GeneralHelper::adminMiddlewares()], function () {
    Route::get('', [FooterDashboardController::class, 'index'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'footer'));
    Route::put('', [FooterDashboardController::class, 'update'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'footer'));
});

Route::group(['prefix' => 'public/footer'], function () {
    Route::get('', [FooterDashboardController::class, 'index']);
});
