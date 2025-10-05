<?php

namespace Modules\Help\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\Help\Http\Requests\HelpRequset;
use Modules\Help\Services\AdminHelpService;
use Modules\Help\Transformers\HelpResource;

class AdminHelpController extends Controller
{
    use HttpResponse;
    public function __construct(private readonly AdminHelpService $adminHelpService) {}

    public function index()
    {
        $help = $this->adminHelpService->index();
        return $this->resourceResponse(HelpResource::make($help));
    }

    public function update(HelpRequset $request)
    {
        $this->adminHelpService->update($request->validated());
        return $this->okResponse(message: translate_success_message('help', 'updated'));
    }
}
