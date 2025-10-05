<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\Role\Helpers\PermissionHelper;
use Modules\Term\Http\Controllers\TermController;

Route::group(['prefix' => 'admin/terms', 'middleware' => GeneralHelper::adminMiddlewares()], function () {
    Route::get('/{type}', [TermController::class, 'show'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'term'));
    Route::put('/{type}', [TermController::class, 'update'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'term'));
});

Route::group(['prefix' => 'public/terms'], function () {
    Route::get('/{type}', [TermController::class, 'show']);
});
