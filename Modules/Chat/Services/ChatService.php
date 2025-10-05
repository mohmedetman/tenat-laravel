<?php

namespace Modules\Chat\Services;

use App\Traits\HttpResponse;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Chat\Entities\Message;
use Modules\Chat\Helpers\ChatHelper;

class ChatService
{
    use HttpResponse;

    public function chats(?int $loggedUserID = null)
    {
        $loggedUserID = $loggedUserID ?: auth()->id();

        //TODO Get the latest message id that related to the current logged user
        $latestMessagesIDs = Message::getLatestMessageForAllUsers($loggedUserID)
            ->excludeSoftDeletedChat()
            ->excludeSoftDeletedMessages()
            ->paginatedCollection()
            ->pluck('latest_message_id');
        //TODO Get All Chats That Related To The Logged User ( Sender or Receiver )
        $chats = Message::whereIn('id', $latestMessagesIDs)
            ->whereHas('senderUser', fn ($query) => $query->select(['id']))
            ->whereHas('receiverUser', fn ($query) => $query->select(['id']))
            ->withOtherUserOnly($loggedUserID)// Fetch User Info(name, avatar, ...etc ) That Current Logged User Chat With
            ->latest()
            ->select([
                'id',
                'from_user_id',
                'to_user_id',
                'body',
                'created_at',
            ])
            ->paginatedCollection();

        $unreadMessagesForAllUsers = Message::select(['from_user_id', 'to_user_id'])
            ->excludeSoftDeletedMessages()
            ->excludeSoftDeletedChat()
            ->onlyUnseenMessages($loggedUserID)
            ->whereIn('from_user_id', $chats->pluck('from_user_id'))
            ->get();

        $chatsCount = $chats->count();
        $unreadMessagesForAllUsersCount = $unreadMessagesForAllUsers->count();

        //TODO Assign each user with it's unseen messages number
        for ($i = 0; $i < $chatsCount; $i++) {
            $currentChat = $chats[$i];
            $isReceiver = (bool) $currentChat->receiverUser;
            $isSender = (bool) $currentChat->senderUser;

            for ($j = 0; $j < $unreadMessagesForAllUsersCount; $j++) {
                if (! $isReceiver
                    && $isSender
                    && $currentChat->senderUser->id == $unreadMessagesForAllUsers[$j]->from_user_id) {
                    $chats[$i]->unseen_messages_count = $unreadMessagesForAllUsers[$j]->unseen_messages_count;
                    break;
                } elseif ($isReceiver && $currentChat->receiverUser->id == $unreadMessagesForAllUsers[$j]->from_user_id) {
                    $chats[$i]->unseen_messages_count = $unreadMessagesForAllUsers[$j]->unseen_messages_count;
                    break;
                }
            }

            if (! isset($chats[$i]->unseen_messages_count)) {
                $chats[$i]->unseen_messages_count = 0;
            }
        }

        return $chats;
    }

    public function oneChat($otherUserID, $loggedUserID = null)
    {
        $loggedUserID = $loggedUserID ?: auth()->id();

        //TODO Get the latest message id that related to the current logged user
        $latestMessageId = Message::getLatestMessageForAllUsers($loggedUserID, $otherUserID)
            ->excludeSoftDeletedChat()
            ->excludeSoftDeletedMessages()
            ->value('latest_message_id');

        //TODO Extract all `last_message_id` into an array like that => [1, 2, 3]

        //TODO Get All Chats That Related To The Logged User ( Sender or Receiver )
        $latestMessage = Message::withOtherUserOnly($loggedUserID, $otherUserID)
            ->where('id', $latestMessageId)
            ->whereHas('senderUser', fn ($query) => $query->select(['id']))
            ->whereHas('receiverUser', fn ($query) => $query->select(['id']))
            ->first([
                'id',
                'from_user_id',
                'to_user_id',
                'body',
                'created_at',
            ]);

        $unreadMessageCount = Message::excludeSoftDeletedMessages()
            ->excludeSoftDeletedChat()
            ->onlyUnseenMessages($loggedUserID, $otherUserID)
            ->value('unseen_messages_count');

        $latestMessage->unseen_messages_count = (int) $unreadMessageCount;

        return $latestMessage;
    }

    public function searchUsers()
    {
        $userType = UserTypeEnum::getUserType();

        return ChatHelper::userModel()::searchable(['name', 'email'])
            ->where('id', '<>', auth()->id())
            ->whereActive(true)
            ->with('avatar')
            ->select(['id', 'name', 'last_time_active'])
            ->when($userType === UserTypeEnum::CLIENT, fn ($query) => $query->whereType(UserTypeEnum::DELIVERY))
            ->when($userType === UserTypeEnum::BRANCH, fn ($query) => $query->whereType(UserTypeEnum::DELIVERY))
            ->when($userType === UserTypeEnum::DELIVERY, fn ($query) => $query->whereIn('type', [UserTypeEnum::BRANCH, UserTypeEnum::CLIENT]))
            ->paginatedCollection();
    }
}
