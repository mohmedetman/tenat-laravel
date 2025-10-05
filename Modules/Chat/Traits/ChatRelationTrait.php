<?php

namespace Modules\Chat\Traits;

use App\Helpers\MediaHelper;
use App\Models\LandlordUser;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Chat\Http\Controllers\MessageController;
use Modules\ModelParent\Models\ShadowParent;

trait ChatRelationTrait
{
    public function senderUser(): BelongsTo
    {
        return $this->setConnection('landlord')->belongsTo(LandlordUser::class, 'from_user_id');
    }

    public function receiverUser(): BelongsTo
    {
        return $this->setConnection('landlord')->belongsTo(LandlordUser::class, 'to_user_id');
    }

    public function attachments()
    {
        return MediaHelper::mediaRelationship($this, MessageController::$collectionName, ['custom_properties']);
    }
}
