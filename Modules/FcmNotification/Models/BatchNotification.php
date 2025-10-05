<?php

namespace Modules\FcmNotification\Models;

use App\Models\User;
use App\Traits\PaginationTrait;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Modules\Tenant\Traits\TenantSwitcher;

class BatchNotification extends Model
{
    use PaginationTrait, TenantSwitcher , Searchable;

    protected $fillable = [
        'title',
        'body',
        'target',
    ];

    protected $casts = [
        'target' => 'array',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'batch_notification_user');
    }
}
