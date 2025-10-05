<?php

use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\Pickup\Http\Controllers\PickupController;

Route::group(['prefix' => 'parent/pickups', 'middleware' => GeneralHelper::parentMiddlewares()], function () {
    Route::get('/{school_id}', [PickupController::class, 'getPickups']);
});
Route::group(['prefix' => 'supervisor/pickups', 'middleware' => GeneralHelper::supervisorMiddlewares()], function (){
    Route::post('scan', [PickupController::class, 'store']);
});
