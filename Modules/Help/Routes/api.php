<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\Help\Http\Controllers\AdminHelpController;
use Modules\Role\Helpers\PermissionHelper;

Route::group(['prefix' => 'admin/help', 'middleware' => GeneralHelper::adminMiddlewares()], function () {
    Route::get('', [AdminHelpController::class, 'index'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'help'));
    Route::put('', [AdminHelpController::class, 'update'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'help'));
});

Route::get('public/help', [AdminHelpController::class, 'index']);
