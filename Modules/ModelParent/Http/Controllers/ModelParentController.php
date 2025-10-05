<?php

namespace Modules\ModelParent\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Illuminate\Support\Facades\Auth;
use Modules\Map\Helpers\PointHelper;
use Modules\Map\Http\Requests\CoordinateRequest;

class ModelParentController extends Controller
{
    use HttpResponse;

    public function updateLocation(CoordinateRequest $request)
    {
        $parent = Auth::user()->modelParent;
        if(!$parent) {
            return $this->notFoundResponse();
        }
        $coordinates = $request->validated();
        $parent->forceFill([
            'current_location' => PointHelper::rawPoint($coordinates['longitude'], $coordinates['latitude']),
            'location' => PointHelper::rawPoint($coordinates['longitude'], $coordinates['latitude'])
        ]);
        if(isset($coordinates['title'])) {
            $parent->location_title = $coordinates['title'];
        }
        $parent->save();
        return $this->okResponse(message: translate_success_message('parent', 'updated'));
    }
}
