<?php


use App\Helpers\GeneralHelper;
use Modules\Statistics\Http\Controllers\AdminSchoolStatisticsController;
use Modules\Statistics\Http\Controllers\StatisticsController;

Route::group(['prefix' => 'admin', 'middleware' => GeneralHelper::adminLandlordMiddlewares() ], function () {
   Route::get('statistics', [StatisticsController::class, 'getWithoutTraffic']);
    Route::get('statistics_with_traffic', [StatisticsController::class, 'getWithTraffic']);

});

Route::group(['prefix' => 'school', 'middleware' => GeneralHelper::adminSchoolMiddlewares() ], function () {
    Route::get('statistics', [AdminSchoolStatisticsController::class, 'getWithoutTraffic']);
    Route::get('statistics_with_traffic', [AdminSchoolStatisticsController::class, 'getWithTraffic']);
});

