<?php

namespace Modules\Calls\Models\Builder;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Modules\Calls\Enums\CallStatusEnums;

class CallBuilder extends Builder
{
   public function whereCall($status)
   {
       return $this->select(['id','student_id'])
           ->where('status', $status)
           ->with(['student'=>function($query){
               $query->select('id','name','age_stage','birth_date')
                   ->with('avatar');
           }])
           ->where('supervisor_id', Auth::user()->id)
           ->whereDate('created_at', now());
   }
}
