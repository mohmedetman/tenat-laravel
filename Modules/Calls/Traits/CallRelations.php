<?php

namespace Modules\Calls\Traits;

use Modules\Student\Models\Student;

trait CallRelations
{
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
