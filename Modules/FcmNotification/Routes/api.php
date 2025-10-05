<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\FcmNotification\Http\Controllers\AdminBatchNotificationController;
use Modules\FcmNotification\Http\Controllers\AdminNotificationController;
use Modules\FcmNotification\Http\Controllers\AdminSchoolBatchNotificationController;
use Modules\FcmNotification\Http\Controllers\DashboardNotificationController;
use Modules\FcmNotification\Http\Controllers\NotificationController;
use Modules\FcmNotification\Http\Controllers\NotificationMassageController;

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

Route::group(['middleware'=> GeneralHelper::authMiddleware() , 'prefix' => 'notifications'], function () {
    Route::get('unread_notifications_count', [NotificationController::class, 'unreadNotificationsCount']);
    Route::patch('fcm_token', [NotificationController::class, 'fcmTokenUpdate']);
    Route::get('', [NotificationController::class, 'index']);
    Route::patch('', [NotificationController::class, 'markAllAsRead']);
    Route::delete('', [NotificationController::class, 'destroyAll']);
    Route::patch('{notification}', [NotificationController::class, 'markOneAsRead']);
    Route::delete('{notification}', [NotificationController::class, 'destroyOne']);

});
Route::group(['prefix' => 'admin/notification_massages', 'middleware'=> GeneralHelper::adminMiddlewares()], function () {
    Route::get('', [NotificationMassageController::class, 'show']);
    Route::put('', [NotificationMassageController::class, 'update']);
});

Route::group(['prefix' => 'batch_notifications', 'middleware'=> GeneralHelper::adminMiddlewares()], function () {
    Route::get('', [AdminBatchNotificationController::class, 'index']);
    Route::get('search_users', [AdminBatchNotificationController::class, 'searchUsers']);
    Route::get('{id}', [AdminBatchNotificationController::class, 'show']);
    Route::post('', [AdminBatchNotificationController::class, 'store']);
    Route::delete('', [AdminBatchNotificationController::class, 'destroy']);

});

Route::group(['prefix' => 'school/batch_notifications', 'middleware'=> GeneralHelper::adminSchoolMiddlewares()], function () {
    Route::get('', [AdminSchoolBatchNotificationController::class, 'index']);
    Route::get('{id}', [AdminSchoolBatchNotificationController::class, 'show']);
    Route::post('', [AdminSchoolBatchNotificationController::class, 'store']);
    Route::delete('', [AdminSchoolBatchNotificationController::class, 'destroy']);
});

Route::get('admin/external_users/{userId}/notifications', [AdminNotificationController::class, 'index'])->middleware(GeneralHelper::adminMiddlewares());

if(! app()->isProduction()) {
    Route::post('generate_firebase_token', function () {
        $client = new Google_Client();

        $client->setAuthConfig(base_path(env('FIREBASE_CREDENTIALS')));
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $client->setApplicationName("FAKE_NAME");
        $client->fetchAccessTokenWithAssertion();

        return $client->getAccessToken();
    });
}
