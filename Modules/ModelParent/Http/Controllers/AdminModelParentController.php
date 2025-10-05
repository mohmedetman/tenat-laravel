<?php

namespace Modules\ModelParent\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use Modules\Auth\Transformers\UserResource;
use Modules\ModelParent\Http\Requests\ModelParentRequest;
use Modules\ModelParent\Services\AdminModelParentService;
use Modules\ModelParent\Transformers\ParentResource;
use Modules\Student\Transformers\StudentResource;

class AdminModelParentController extends Controller
{
    use HttpResponse;
    public function __construct(private readonly AdminModelParentService $adminModelParentService) {}

    public function index()
    {
        $parents = $this->adminModelParentService->index();
        return $this->paginatedResponse($parents, UserResource::class);
    }
    public function store(ModelParentRequest $request)
    {
        $parent = $this->adminModelParentService->store($request->validated());
        return $this->resourceResponse(UserResource::make($parent));
    }
    public function update(ModelParentRequest $request, $id)
    {
        $parent = $this->adminModelParentService->update($request->validated(), $id);
        return $this->resourceResponse(UserResource::make($parent));
    }

    public function show($id)
    {
        $parent = $this->adminModelParentService->show($id);
        return $this->resourceResponse(UserResource::make($parent));
    }

    public function showStudent($id)
    {
        $parent = $this->adminModelParentService->showStudent($id);
        return $this->resourceResponse(StudentResource::make($parent));
    }
    public function destroy(Request $request)
    {
        try {
            $this->adminModelParentService->destroy($request->input('ids'));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
        return $this->okResponse(message: translate_success_message('parent', 'deleted'));
    }
    public function getParentsBySchool($id)
    {
        $parents = $this->adminModelParentService->getParentsBySchool($id);
        return $this->paginatedResponse($parents, UserResource::class);
    }
}
