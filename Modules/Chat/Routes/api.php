<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Chat\Http\Controllers\ChatController;
use Modules\Chat\Http\Controllers\MessageController;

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

Route::group([
    'middleware' => [GeneralHelper::authMiddleware(), 'user_type_in:'. UserTypeEnum::PARENT.'|'.UserTypeEnum::SUPERVISOR]],
    function () {
        Route::group(['prefix' => 'chats'], function () {
            Route::get('has_unseen_chats', [ChatController::class, 'hasUnseenChats']);
            Route::get('', [ChatController::class, 'allChats']);
            Route::get('{userId}', [ChatController::class, 'oneChat']);
            Route::delete('{otherUserId}', [ChatController::class, 'destroy']);
        });

        Route::group(['prefix' => 'messages'], function () {
            Route::post('', [MessageController::class, 'store']);
            Route::get('{userId}', [MessageController::class, 'fetchAllMessagesWithUser']);
            Route::delete('{message}', [MessageController::class, 'destroy']);
            Route::patch('', [MessageController::class, 'makeAllMessagesAsSeen']);
        });

//        Route::group(['prefix' => 'users'], function () {
//            Route::get('', [ChatController::class, 'searchUsers']);
//            Route::patch('', [ChatController::class, 'changeUserActiveStatus']);
//        });
    });
