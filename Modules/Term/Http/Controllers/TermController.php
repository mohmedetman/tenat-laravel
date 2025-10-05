<?php

namespace Modules\Term\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\Term\Http\Requests\TermRequest;
use Modules\Term\Services\TermService;
use Modules\Term\Transformers\TermResource;

class TermController extends Controller
{
   use HttpResponse;

   public function __construct(private readonly TermService $termService){}

   public function show($type)
   {
       $term = $this->termService->show($type);
       return $this->resourceResponse(TermResource::make($term));
   }

   public function update($type,TermRequest $request)
   {
       $this->termService->update($type,$request->validated());
       return $this->okResponse(message: translate_success_message('page', 'updated'));
   }

}
