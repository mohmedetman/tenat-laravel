<?php

namespace Modules\SupportChat\Services;

use App\Services\FileOperationService;
use Illuminate\Support\Collection;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Chat\Entities\Message;
use Modules\Chat\Helpers\ChatHelper;
use Modules\Chat\Http\Controllers\MessageController;
use Modules\SupportChat\Entities\SupportChat;
use Modules\SupportChat\Enums\SupportChatEnum;
use Modules\Tenant\Helpers\TenantHelper;

class SupportMessageService
{
    public function index($userId = null)
    {
       return TenantHelper::executeForTnant(request()->header('chat-system-id'), function () use($userId) {
            $isCustomer = SupportChatEnum::isCustomer();
            return SupportChat::whereCommonMessages($isCustomer ? null : $userId, $isCustomer ? auth()->id() : null)
                ->excludeSoftDeletedMessages($userId)
                ->excludeSoftDeletedChat($userId)
                ->withAttachments()
                ->latest()
                ->paginatedCollection();
        });
    }

    public function store(array $data, &$toUser)
    {
        $loggedUserId = auth()->id();
        $toUserId = $data['to_user_id'] ?? null;

        if ($toUserId) {
            $toUser = ChatHelper::userModel()::whereId($toUserId)
                ->where('id', '<>', $loggedUserId)
                ->whereActive(true)
                ->firstOrFail();
        } else {
            $toUser = ChatHelper::userModel()::whereType(UserTypeEnum::ADMIN)->firstOrFail();
        }

        // Storing The Message
        $message = SupportChat::create([
            'from_user_id' => ! $toUserId ? $loggedUserId : null,
            'to_user_id' => $toUserId,
            'body' => $data['body'] ?? '',
            'seen' => false,
        ]);

        if (isset($data['media'])) {
            $storedFile = (new FileOperationService())
                ->storeFileFromRequest(
                    $message,
                    collectionName: MessageController::$collectionName,
                    //cachedMediaPath: $data['cached_media_path'] ?? null,
                );

            $collection = new Collection([$storedFile]);
            $message->setRelation('attachments', $collection);
        }

        return $message;
    }

    public function makeAllMessagesAsSeen($otherUserId = null): bool|int
    {
        $isCustomer = SupportChatEnum::isCustomer();

        // if admin, seen where from = customer_id

        return Message::whereFromUserId(! $isCustomer ? $otherUserId : null)
            ->excludeSoftDeletedMessages()
            ->excludeSoftDeletedChat()
            ->whereToUserId($isCustomer ? auth()->id() : null)
            ->where('seen', '=', 0)
            ->update([
                'seen' => 1,
            ]);
    }

    public function destroy($messageID, ?bool $deleteForAll = null): SupportChat|bool
    {
        $isCustomer = SupportChatEnum::isCustomer();

        $message = SupportChat::whereId($messageID)
            ->excludeSoftDeletedMessages(auth()->id())
            ->excludeSoftDeletedChat(auth()->id())
            ->firstOrFail();

        $messageClone = $message->replicate();
        $messageClone->id = $messageID;

        $loggedUserID = auth()->id();
        $messageDeletedBy = $message->message_deleted_by;
        $chatDeletedBy = $message->chat_deleted_by;

        //TODO Check If the message is from the current logged user
        if ($this->loggedUserSentTheMessage($message->from_user_id)) {
            if ((! $isCustomer && $message->deleted_by_support) || ($isCustomer && in_array($loggedUserID, [$messageDeletedBy, $chatDeletedBy]))) {
                // the user has deleted the message before
                return false;
            }

            if ($deleteForAll) {
                $message->delete();

                return $messageClone;
            }
        }

        if (($isCustomer && $message->deleted_by_support) || (! $isCustomer && (! is_null($messageDeletedBy) || ! is_null($chatDeletedBy)))) {
            $message->delete();

            return $messageClone;
        }

        // The Message Doesn't belong To The Logged User
        if ($isCustomer) {
            $message->update(['message_deleted_by' => $loggedUserID]);
        } else {
            $message->update(['deleted_by_support' => true]);
        }

        return $message;
    }

    private function loggedUserSentTheMessage($senderID)
    {
        $isCustomer = SupportChatEnum::isCustomer();

        return (! $isCustomer && $senderID == null) || ($isCustomer && $senderID == auth()->id());
    }
}
