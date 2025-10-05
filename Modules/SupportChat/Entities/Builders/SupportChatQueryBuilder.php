<?php

namespace Modules\SupportChat\Entities\Builders;

use App\Models\Builders\UserBuilder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Modules\Chat\Http\Controllers\MessageController;
use Modules\ModelParent\Models\ShadowParent;

class SupportChatQueryBuilder extends Builder
{
    public function __construct(QueryBuilder $query)
    {
        parent::__construct($query);
    }

    public function onlyUnseenMessages($toUserId, $otherUserID = null): static
    {
        $this
            ->whereToUserId($toUserId)
            ->whereSeen(0)
            ->selectRaw('count(id) as unseen_messages_count')
            ->when((bool) $otherUserID, fn($innerQuery) => $innerQuery->where('from_user_id', $otherUserID))
            ->groupBy('from_user_id');

        return $this;
    }

    public function withOtherUserOnly($userId = null, $otherUserID = null): static
    {
        $this->with([
            'senderUser:id,name,last_time_active,type',
            'senderUser.avatar',
            'receiverUser:id,name,last_time_active,type',
            'receiverUser.avatar',
        ]);

        return $this;
    }

    public function withAttachments(): static
    {
        $this->with(MessageController::$relationName);

        return $this;
    }

    public function whereBetweenUser(string $firstUserId, $secondUserId): static
    {
        $this->where(function ($query) use ($firstUserId, $secondUserId) {
            $query->whereFromUserId($firstUserId)->whereToUserId($secondUserId);
        })
            ->orWhere(function ($query) use ($firstUserId, $secondUserId) {
                $query->whereFromUserId($secondUserId)->whereToUserId($firstUserId);
            });

        return $this;
    }

    public function unseenMessagesCount($userId): static
    {
        $this
            ->where('from_user_id', $userId)
            ->orWhere('to_user_id', $userId)
            ->where('seen', 0);

        return $this;
    }

    public function excludeSoftDeletedMessages($userID): static
    {
        $this
            ->whereNull('message_deleted_by')
            ->whereDeletedBySupport(false);

        return $this;
    }

    public function excludeSoftDeletedChat($userID): static
    {
        //        $isCustomer = SupportChatEnum::isCustomer();

        $this
            ->whereNull('chat_deleted_by')
            ->whereDeletedBySupport(false);

        return $this;
    }

    public function whereCommonMessages($userId, $loggedUserID): static
    {
        $this->where(function ($q) use ($userId, $loggedUserID) {
            $q->where(function ($query) use ($userId, $loggedUserID) {
                $query->whereFromUserId($userId)->whereToUserId($loggedUserID);
            })->orWhere(function ($query) use ($userId, $loggedUserID) {
                $query->whereFromUserId($loggedUserID)->whereToUserId($userId);
            });
        });


        return $this;
    }
}
