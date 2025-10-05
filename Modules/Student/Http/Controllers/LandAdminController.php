<?php

namespace Modules\Student\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HttpResponse;
use Modules\School\Models\School;
use Modules\Student\Services\LandAdminService;
use Modules\Student\Transformers\StudentResource;

class LandAdminController extends Controller
{
   use HttpResponse;

   public function __construct(private readonly LandAdminService $landAdminService) {}

   public function show($id, School $school)
   {
      $student = $this->landAdminService->show($id, $school);
      return $this->resourceResponse(StudentResource::make($student));
   }
   
   public function getStudentsByParentId($id)
   {
      $students = $this->landAdminService->getStudentsByParentId($id);
      return $this->resourceResponse(StudentResource::collection($students));
   }
}
