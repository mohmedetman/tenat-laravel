<?php

namespace Modules\ModelParent\Traits;

use App\Helpers\MediaHelper;
use App\Models\User;
use Modules\Advertisement\Models\Advertisement;
use Modules\Auth\Enums\AuthEnum;

trait ParentRelations
{
    public function cardImage()
    {
        return MediaHelper::mediaRelationship($this, AuthEnum::AVATAR_IDENTITY_CARD);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id')->with(AuthEnum::AVATAR_RELATIONSHIP_NAME);
    }
    public function advertise()
    {
        return $this->morphMany(Advertisement::class, 'advertisable');
    }

}
