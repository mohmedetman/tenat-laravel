<?php

namespace Modules\Chat\Traits;

use Modules\Auth\Enums\UserTypeEnum;

trait ChatTrait
{
    public function whereActive(): static
    {
        $this->whereStatus(true);

        return $this;
    }

    public function userChatInfo($userID = null, $otherUserID = null): static
    {
        $this
            ->select(['id', 'name', 'last_time_active'])
            ->where('id', '!=', $userID)
            ->when($otherUserID, fn ($innerQuery) => $innerQuery->whereId($otherUserID))
            // ->with('parent:id,user_id')
            ->withAvatar();

        return $this;
    }

    public function whereUserExists($userId): static
    {
        $this->whereId($userId)
            ->whereActive(true)
            ->where('id', '<>', auth()->id());

        return $this;
    }

    public function withAvatar(): static
    {
        $this->with('avatar');

        return $this;
    }
}
