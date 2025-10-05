<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\SupportChat\Http\Controllers\SupportChatController;
use Modules\SupportChat\Http\Controllers\SupportMessageController;
use Modules\Tenant\Http\Middleware\ForceAdminAsCurrentTenant;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['middleware' => array_merge(GeneralHelper::getDefaultLoggedUserMiddlewares())], function () {
    Route::group(['prefix' => 'chats', 'middleware' => 'user_type_in:'.implode(',', [UserTypeEnum::ADMIN, UserTypeEnum::ADMIN_EMPLOYEE])], function () {
        Route::get('', [SupportChatController::class, 'allChats']);
        //Route::get('{userId}', [SupportChatController::class, 'oneChat']);
        Route::delete('{otherUserId}', [SupportChatController::class, 'destroy']);
        Route::get('users', [SupportChatController::class, 'searchUsers']);
    });

    Route::group(['prefix' => 'messages'], function () {
        Route::post('', [SupportMessageController::class, 'store']);
        Route::get('', [SupportMessageController::class, 'allSupportChatMessages']);
        Route::delete('{message}', [SupportMessageController::class, 'destroy']);
        Route::patch('', [SupportMessageController::class, 'makeAllMessagesAsSeen']);
    });
});
