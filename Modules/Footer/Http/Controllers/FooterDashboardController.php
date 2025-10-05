<?php

namespace Modules\Footer\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\Footer\Http\Requests\FooterRequest;
use Modules\Footer\Services\FooterDashboardService;
use Modules\Footer\Transformers\FooterResource;

class FooterDashboardController extends Controller
{
   use HttpResponse;
   public function __construct(private readonly FooterDashboardService $footerDashboardService){}
   public function index()
   {
      $footer = $this->footerDashboardService->index();
      return $this->resourceResponse(FooterResource::make($footer));
   }

   public function update(FooterRequest $request)
   {
      $this->footerDashboardService->update($request->validated());
      return $this->okResponse(message: translate_success_message('footer', 'updated'));
   }
}
