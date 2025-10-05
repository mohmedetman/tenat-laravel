<?php

namespace Modules\SupportChat\Services;

use App\Traits\HttpResponse;
use DB;
use Modules\Chat\Helpers\ChatHelper;
use Modules\SupportChat\Entities\SupportChat;
use Modules\Tenant\Helpers\TenantHelper;

class SupportChatService
{
    use HttpResponse;

    public function chats()
    {
        return   TenantHelper::executeForTnant(request()->header('chat-system-id'), function () {
            $latestMessagesIDs = TenantHelper::getTenantDBFacade()->table(function ($query) {
                $query->select('id as latest_message_id')
                    ->selectRaw('ROW_NUMBER() OVER (PARTITION BY COALESCE(to_user_id, from_user_id) ORDER BY created_at DESC) AS rowNumber')
                    ->where(function ($subQuery) {
                        $subQuery
                            ->whereNull('from_user_id')
                            ->orWhereNull('to_user_id');
                    })
                    ->where('deleted_by_support', false)
                    ->whereNull('message_deleted_by')
                    ->whereNull('chat_deleted_by')
                    ->from('messages');
            }, 'RankedMessages')
                ->where('rowNumber', 1)
                ->select('latest_message_id')
                ->get();
            $latestMessagesIDs = collect($latestMessagesIDs);

            $latestMessagesIDs = $latestMessagesIDs->pluck('latest_message_id');

            //TODO Get All Chats That Related To The Logged User ( Sender or Receiver )
            $chats = SupportChat::whereIn('id', $latestMessagesIDs)
                ->withOtherUserOnly(null)
                ->latest()
                ->select([
                    'id',
                    'from_user_id',
                    'to_user_id',
                    'body',
                    'created_at',
                ])
                ->paginatedCollection();

            $unreadMessagesForAllUsers = SupportChat::query()
                ->select(['from_user_id', 'to_user_id'])
                ->excludeSoftDeletedMessages(null)
                ->excludeSoftDeletedChat(null)
                ->onlyUnseenMessages(null)
                ->whereIntegerInRaw('from_user_id', $chats->pluck('from_user_id'))
                ->groupBy('from_user_id', 'to_user_id')
                ->get();

            $chatsCount = $chats->count();

            $unreadMessagesForAllUsersCount = $unreadMessagesForAllUsers->count();

            //TODO Assign each user with it's unseen messages number
            for ($i = 0; $i < $chatsCount; $i++) {
                $currentChat = $chats[$i];
                $isReceiver = is_null($currentChat->to_user_id);
                $isSender = is_null($currentChat->from_user_id);

                for ($j = 0; $j < $unreadMessagesForAllUsersCount; $j++) {
                    if (
                        $isSender
                        && $currentChat->receiverUser?->id == $unreadMessagesForAllUsers[$j]?->from_user_id
                    ) {
                        // echo 'iam here';
                        $chats[$i]->unseen_messages_count = $unreadMessagesForAllUsers[$j]?->unseen_messages_count;
                        break;
                    } elseif ($isReceiver && $currentChat->senderUser?->id == $unreadMessagesForAllUsers[$j]?->from_user_id) {
                        $chats[$i]->unseen_messages_count = $unreadMessagesForAllUsers[$j]->unseen_messages_count;
                        break;
                    }
                }

                if (! isset($chats[$i]?->unseen_messages_count)) {
                    $chats[$i]->unseen_messages_count = 0;
                }
            }

            return $chats;
        });
    }

    public function oneChat($otherUserID)
    {
        //TODO Get the latest message id that related to the current logged user
        $latestMessageId = TenantHelper::getTenantDBFacade()->table(function ($query) use ($otherUserID) {
            $query->select('id as latest_message_id')
                ->selectRaw('ROW_NUMBER() OVER (PARTITION BY COALESCE(to_user_id, from_user_id) ORDER BY created_at DESC) AS rowNumber')
                ->where(function ($subQuery) use ($otherUserID) {
                    $subQuery
                        ->where(function ($query) use ($otherUserID) {
                            $query
                                ->whereToUserId($otherUserID)
                                ->whereNull('from_user_id');
                        })
                        ->orWhere(function ($query) use ($otherUserID) {
                            $query
                                ->whereFromUserId($otherUserID)
                                ->whereNull('to_user_id');
                        });
                })
                ->where('deleted_by_support', false)
                ->from('messages');
        }, 'RankedMessages')
            ->where('rowNumber', 1)
            ->select('latest_message_id')
            ->value('latest_message_id');

        //TODO Extract all `last_message_id` into an array like that => [1, 2, 3]

        //TODO Get All Chats That Related To The Logged User ( Sender or Receiver )
        $latestMessage = SupportChat::withOtherUserOnly(null, $otherUserID)
            ->where('id', $latestMessageId)
            ->whereHas('senderUser', fn($query) => $query->select(['id']))
            ->first([
                'id',
                'from_user_id',
                'to_user_id',
                'body',
                'created_at',
            ]);

        $unreadMessageCount = SupportChat::onlyUnseenMessages(null, $otherUserID)
            ->excludeSoftDeletedMessages($otherUserID)
            ->excludeSoftDeletedChat($otherUserID)
            ->value('unseen_messages_count');

        if ($latestMessage) {
            $latestMessage->unseen_messages_count = (int) $unreadMessageCount;
        }

        return $latestMessage;
    }

    public function searchUsers(array $data)
    {
        return   TenantHelper::executeForTnant(request()->header('chat-system-id'), function () use ($request) {
            return ChatHelper::userModel()::query()
                ->searchable(['name', 'email', 'phone'])
                ->where('id', '<>', auth()->id())
                ->whereActive(true)
                ->with('avatar')
                ->select(['id', 'name', 'last_time_active'])
                ->paginatedCollection();
        });
    }
}
