<?php

namespace Modules\ContactUs\Models;

use App\Traits\PaginationTrait;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\ContactUs\Models\Builder\ContactUsBuilder;
use Modules\Tenant\Traits\TenantSwitcher;

class ContactUs extends Model
{
    use PaginationTrait, Searchable,HasFactory, TenantSwitcher;

    protected $fillable = [
        'user_name',
        'email',
        'phone',
        'message',
    ];


    public function newEloquentBuilder($query)
    {
        return new ContactUsBuilder($query);
    }
}
