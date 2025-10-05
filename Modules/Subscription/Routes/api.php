<?php



use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\Role\Helpers\PermissionHelper;
use Modules\Subscription\Http\Controllers\AdminSubscriptionController;
use Modules\Subscription\Http\Controllers\ParentSubscriptionController;
use Modules\Subscription\Http\Controllers\SubscriptionController;

Route::group(['prefix' => 'admin/packages', 'middleware' => GeneralHelper::adminSchoolMiddlewares()], function () {
    Route::get('', [AdminSubscriptionController::class, 'index'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('all', 'package_subscription'));
    Route::get('/{id}', [AdminSubscriptionController::class, 'show'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'package_subscription'));
    Route::post('', [AdminSubscriptionController::class, 'store'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('store', 'package_subscription'));
    Route::put('/{id}', [AdminSubscriptionController::class, 'update'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'package_subscription'));
    Route::put('status/{id}', [AdminSubscriptionController::class, 'changeStatus'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'package_subscription'));
    Route::delete('', [AdminSubscriptionController::class, 'destroy'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('delete', 'package_subscription'));
});

Route::group(['prefix' => 'admin/subscribe', 'middleware' => GeneralHelper::adminSchoolMiddlewares()], function () {
    Route::get('', [SubscriptionController::class, 'index'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('all', 'subscription'));
    Route::get('/{id}', [SubscriptionController::class, 'show'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'subscription'));
    Route::post('', [SubscriptionController::class, 'assign'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('store', 'subscription'));
    Route::get('/old/{studentId}', [SubscriptionController::class, 'showOldSubscriptions'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'subscription'));
});
// Parent
Route::group(['prefix' => 'parent/subscribe', 'middleware' => GeneralHelper::parentMiddlewares()], function () {
    Route::get('', [ParentSubscriptionController::class, 'index']);
});
