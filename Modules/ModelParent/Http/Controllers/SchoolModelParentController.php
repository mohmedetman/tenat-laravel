<?php

namespace Modules\ModelParent\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\Auth\Transformers\UserResource;
use Modules\ModelParent\Http\Requests\ModelParentRequest;
use Modules\ModelParent\Services\SchoolModelParentService;
use Modules\Student\Transformers\StudentResource;

class SchoolModelParentController extends Controller
{
    use HttpResponse;
    public function __construct(private readonly SchoolModelParentService $schoolModelParentService) {}

    public function index()
    {
        $parents = $this->schoolModelParentService->index();
        return $this->paginatedResponse($parents, UserResource::class);
    }
    public function store(ModelParentRequest $request)
    {
        $parent = $this->schoolModelParentService->store($request->validated());
        return $this->resourceResponse(UserResource::make($parent));
    }
    public function update(ModelParentRequest $request, $id)
    {
        $parent = $this->schoolModelParentService->update($request->validated(), $id);
        return $this->resourceResponse(UserResource::make($parent));
    }
    public function show($id)
    {
        $parent = $this->schoolModelParentService->show($id);
        return $this->resourceResponse(UserResource::make($parent));
    }
}
