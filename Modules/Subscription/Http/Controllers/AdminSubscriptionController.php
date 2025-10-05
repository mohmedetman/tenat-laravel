<?php

namespace Modules\Subscription\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use Modules\Subscription\Http\Requests\SubscriptionRequest;
use Modules\Subscription\Services\AdminSubscriptionService;
use Modules\Subscription\Transformers\PackageSubscriptionResource;

class AdminSubscriptionController extends Controller
{
    use HttpResponse;
    public function __construct(private readonly AdminSubscriptionService $adminSubscriptionService) {}

    public function index()
    {
        $students = $this->adminSubscriptionService->index();
        return $this->paginatedResponse($students, PackageSubscriptionResource::class);
    }
    public function store(SubscriptionRequest $request)
    {
        $student = $this->adminSubscriptionService->store($request->validated());
        return $this->resourceResponse(PackageSubscriptionResource::make($student));
    }
    public function update(SubscriptionRequest $request, $id)
    {
        $student = $this->adminSubscriptionService->update($request->validated(), $id);
        return $this->resourceResponse(PackageSubscriptionResource::make($student), message: translate_success_message('package_subscription', 'updated'));
    }

    public function show($id)
    {
        $student = $this->adminSubscriptionService->show($id);
        return $this->resourceResponse(PackageSubscriptionResource::make($student));
    }

    public function destroy(Request $request)
    {
        try {
            $this->adminSubscriptionService->destroy($request->input('ids'));
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
        return $this->okResponse(message: translate_success_message('package_subscription', 'deleted'));
    }
    public function changeStatus($id)
    {
        $this->adminSubscriptionService->changeStatus($id);
        return $this->okResponse(message: translate_success_message('package_subscription', 'updated'));
    }
}
