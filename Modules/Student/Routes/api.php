<?php


use App\Helpers\GeneralHelper;
use Illuminate\Support\Facades\Route;
use Modules\Role\Helpers\PermissionHelper;
use Modules\Student\Http\Controllers\AdminStudentController;
use Modules\Student\Http\Controllers\LandAdminController;
use Modules\Student\Http\Controllers\StudentController;

Route::group(['prefix' => 'school/students', 'middleware' => GeneralHelper::adminSchoolMiddlewares()], function () {
    Route::get('', [AdminStudentController::class, 'index'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('all', 'student'));
    Route::get('/{id}', [AdminStudentController::class, 'show'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'student'));
    Route::post('', [AdminStudentController::class, 'store'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('store', 'student'));
    Route::put('/{id}', [AdminStudentController::class, 'update'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'student'));
    Route::put('status/{id}', [AdminStudentController::class, 'changeStatus'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('update', 'student'));
    Route::delete('', [AdminStudentController::class, 'destroy'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('delete', 'student'));
    Route::get('parent/{id}', [AdminStudentController::class, 'getStudentsByParentId'])
        ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'student'));
});
Route::group(['prefix' => 'admin/students', 'middleware' => GeneralHelper::adminLandlordMiddlewares()], function () {
        // Show Parent Children
    Route::get('parent/{id}', [LandAdminController::class, 'getStudentsByParentId']);
        // ->middleware(PermissionHelper::getPermissionNameMiddleware('show', 'parent'));
        Route::get('/{id}/{school}', [LandAdminController::class, 'show']);
});

Route::group(['prefix' => 'parent/students', 'middleware' => GeneralHelper::parentMiddlewares()], function () {
    Route::get('', [StudentController::class, 'index']);
    Route::get('/{id}', [StudentController::class, 'show']);
    Route::post('', [StudentController::class, 'store']);
    Route::post('/{id}', [StudentController::class, 'update']);
    Route::delete('/{id}/school/{school_id}', [StudentController::class, 'destroy']);
});
