<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\Role\Helpers\PermissionHelper;
use Modules\SmsMessage\Http\Controllers\SmsMessageController;

Route::group(['prefix' => 'admin/sms-messages/{type}'/*, 'middleware' => GeneralHelper::adminMiddlewares()*/], function () {
    Route::post('/', [SmsMessageController::class, 'store']);
    // ->middleware(PermissionHelper::getPermissionNameMiddleware('store', 'sms_message'));
});
