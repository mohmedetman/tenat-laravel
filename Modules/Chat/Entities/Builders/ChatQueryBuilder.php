<?php

namespace Modules\Chat\Entities\Builders;

use App\Models\Builders\UserBuilder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Chat\Entities\Message;
use Modules\Chat\Http\Controllers\MessageController;

class ChatQueryBuilder extends Builder
{
    private string $usersTable = 'users';

    public function onlyUnseenMessages($toUserId = null, $otherUserID = null): static
    {
        $toUserId = $toUserId ?: auth()->id();

        $this
            ->whereToUserId($toUserId)
            ->whereSeen(0)
            ->selectRaw('count(id) as unseen_messages_count')
            ->when((bool) $otherUserID, fn ($innerQuery) => $innerQuery->where('from_user_id', $otherUserID))
            ->groupBy('from_user_id');

        return $this;
    }

    public function withOtherUserOnly($userId = null, $otherUserID = null): static
    {
        $userId = $userId ?: auth()->id();

        $this->with([
            'senderUser' => fn (UserBuilder|BelongsTo $query) => $query->userChatInfo($userId, $otherUserID),
            'receiverUser' => fn (UserBuilder|BelongsTo $query) => $query->userChatInfo($userId, $otherUserID),
        ]);

        return $this;
    }

    public function getLatestMessageForAllUsers($loggedUserID = null, $otherUserID = null): static
    {
        $loggedUserID = $loggedUserID ?: auth()->id();
        $messagesTable = (new Message)->getTable();
        $userActiveStatusColumn = 'status';
        $userActiveStatus = true;

        /*
         * Fetch all messages IDs between the current user and all other users
         * if $otherUserID passed get the latest message between that user only
         * */
        return $this->where(function (Builder $query) use ($loggedUserID, $otherUserID) {
            $query->where(function ($query) use ($loggedUserID, $otherUserID) {
                $query->where('to_user_id', $loggedUserID);
                $query->when((bool) $otherUserID, fn ($innerQuery) => $innerQuery->where('from_user_id', $otherUserID));
            });

            $query->orWhere(function ($query) use ($loggedUserID, $otherUserID) {
                $query->where('from_user_id', $loggedUserID);
                $query->when((bool) $otherUserID, fn ($innerQuery) => $innerQuery->where('to_user_id', $otherUserID));
            });
        })
            ->where('from_user_id', '<>', 'to_user_id')
            ->whereRaw("exists(select id from $this->usersTable where $this->usersTable.id = $messagesTable.from_user_id and $userActiveStatusColumn = ?)", [$userActiveStatus])
            ->whereRaw("exists(select id from $this->usersTable where $this->usersTable.id = $messagesTable.to_user_id and $userActiveStatusColumn = ?)", [$userActiveStatus])
            ->groupByRaw("CONCAT(LEAST(to_user_id, from_user_id), '.', GREATEST(to_user_id, from_user_id))")
            ->selectRaw("MAX($messagesTable.id) as latest_message_id");
    }

    public function withAttachments(): static
    {
        $this->with(MessageController::$relationName);

        return $this;
    }

    /**
     * @param  mixed  $firstUserId  First user to chat with
     * @param  mixed|null  $secondUserId  Second user to chat with, default is logged user
     */
    public function whereBetweenUser(mixed $firstUserId, mixed $secondUserId = null): static
    {
        $secondUserId = $secondUserId ?: auth()->id();

        $this->where(function ($query) use ($firstUserId, $secondUserId) {
            $query->whereFromUserId($firstUserId)->whereToUserId($secondUserId);
        })
            ->orWhere(function ($query) use ($firstUserId, $secondUserId) {
                $query->whereFromUserId($secondUserId)->whereToUserId($firstUserId);
            });

        return $this;
    }

    public function unseenMessagesCount($userId = null): static
    {
        $userId = $userId ?: auth()->id();

        return $this
            ->where('from_user_id', $userId)
            ->orWhere('to_user_id', $userId)
            ->where('seen', 0);
    }

    public function excludeSoftDeletedMessages($userID = null): static
    {
        $userID = $userID ?: auth()->id();

        return $this->where(function ($query) use ($userID) {
            $query
                ->whereNull('message_deleted_by')
                ->orWhere('message_deleted_by', '<>', $userID);
        });
    }

    public function excludeSoftDeletedChat($userID = null): static
    {
        $userID = $userID ?: auth()->id();

        $this->where(function ($query) use ($userID) {
            $query->whereNull('chat_deleted_by')->orWhere('chat_deleted_by', '<>', $userID);
        });

        return $this;
    }

    public function whereCommonMessages($userId, $loggedUserID = null): static
    {
        $loggedUserId = $loggedUserID ?: auth()->id();

        $this->where(function ($query) use ($userId, $loggedUserId) {
            $query->whereFromUserId($userId)->whereToUserId($loggedUserId);
        })->orWhere(function ($query) use ($userId, $loggedUserId) {
            $query->whereFromUserId($loggedUserId)->whereToUserId($userId);
        });

        return $this;
    }
}
