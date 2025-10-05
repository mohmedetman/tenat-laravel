<?php

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Calls\Enums\CallStatusEnums;
use Modules\Calls\Http\Controllers\CallsController;
use Modules\Student\Models\Student;
use Modules\Student\Models\StudentSubscription;
use Modules\Subscription\Models\Subscription;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;

Route::get('/', function(){
    return view('welcome');
});

