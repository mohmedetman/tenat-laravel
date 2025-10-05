<?php

namespace Modules\Term\Models\Builder;

use Illuminate\Database\Eloquent\Builder;

class TermBuilder extends Builder
{
    public function adminDetails()
    {
        return $this->select([
            'id',
            'description',
            'updated_at'
        ]);
    }
}
