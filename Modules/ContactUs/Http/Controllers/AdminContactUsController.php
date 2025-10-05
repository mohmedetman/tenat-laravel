<?php

namespace Modules\ContactUs\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use Modules\ContactUs\Services\AdminContactUsService;
use Modules\ContactUs\Transformers\ContactUsResource;

class AdminContactUsController extends Controller
{
    use HttpResponse;
    public function __construct(private readonly AdminContactUsService $adminContactUsService) {}
    public function index()
    {
        $data = $this->adminContactUsService->index();
        return $this->paginatedResponse($data, ContactUsResource::class);
    }
    public function show($id)
    {
        $data = $this->adminContactUsService->show($id);
        return $this->resourceResponse(ContactUsResource::make($data));
    }
    public function destroy(Request $request)
    {
        try {
            $this->adminContactUsService->destroy($request->input('ids'));
        } catch (\Exception $e) {
            return $this->errorResponse(message: $e->getMessage());
        }
        return $this->okResponse(message: translate_success_message('contact_us', 'deleted'));
    }
}
