<?php

namespace Modules\AboutUs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\AboutUs\Http\Requests\AboutUsRequest;
use Modules\AboutUs\Services\AdminAboutUsService;
use Modules\AboutUs\Transformers\AboutUsResource;

class AboutUsController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly AdminAboutUsService $admin_aboutUs_service){}

    public function show()
    {
        $aboutUs = $this->admin_aboutUs_service->show();
        return $this->resourceResponse(AboutUsResource::make($aboutUs));
    }

    public function publicShow()
    {
        $aboutUs = $this->admin_aboutUs_service->publicShow();
        return $this->resourceResponse(AboutUsResource::make($aboutUs));
    }

    public function update(AboutUsRequest $request)
    {
        $aboutUs = $this->admin_aboutUs_service->update($request->validated());
        return $this->resourceResponse(AboutUsResource::make($aboutUs));
    }
}
