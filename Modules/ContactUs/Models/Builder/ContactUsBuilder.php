<?php

namespace Modules\ContactUs\Models\Builder;

use Illuminate\Database\Eloquent\Builder;

class ContactUsBuilder extends Builder
{

    public function withDetails()
    {
        return $this->select([
            'id',
            'user_name',
            'message',
            'email',
            'phone',
            'created_at',
        ]);
    }
}
