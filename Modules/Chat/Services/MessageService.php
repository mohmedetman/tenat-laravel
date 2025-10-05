<?php

namespace Modules\Chat\Services;

use App\Exceptions\ValidationErrorsException;
use App\Models\User;
use App\Services\FileOperationService;
use Illuminate\Support\Collection;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Chat\Entities\Message;
use Modules\Chat\Helpers\ChatHelper;
use Modules\Chat\Http\Controllers\MessageController;

class MessageService
{
    public function index($userId)
    {
        return Message::whereCommonMessages($userId)
            ->excludeSoftDeletedMessages()
            ->excludeSoftDeletedChat()
            ->withAttachments()
            ->latest('id')
            ->paginatedCollection();
    }

    /**
     * @throws ValidationErrorsException
     */
    public function store(array $data): Message
    {
        $loggedUserId = auth()->id();
        $toUserId = $data['to_user_id'];

        $user = ChatHelper::userModel()::whereId($toUserId)
            ->where('id', '<>', $loggedUserId)
            ->whereActive(true)
            ->firstOrFail();

        if (! $this->canSendMessage($user)) {
            throw new ValidationErrorsException([
                'to_user_id' => 'You are not allowed to send messages to this user',
            ]);
        }

        // Storing The Message
        $message = Message::create([
            'from_user_id' => $loggedUserId,
            'to_user_id' => $toUserId,
            'body' => $data['body'] ?? '',
            'seen' => false,
        ]);

        if (isset($data['media'])) {
            $storedFile = (new FileOperationService)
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

    public function makeAllMessagesAsSeen($otherUserId): bool|int
    {
        return Message::whereFromUserId($otherUserId)
            ->excludeSoftDeletedMessages()
            ->excludeSoftDeletedChat()
            ->whereToUserId(auth()->id())
            ->where('seen', '=', 0)
            ->update([
                'seen' => 1,
            ]);
    }

    public function destroy($messageID, ?bool $deleteForAll = null): Message|bool
    {
        $message = Message::whereId($messageID)
            ->excludeSoftDeletedMessages()
            ->excludeSoftDeletedChat()
            ->firstOrFail();

        $messageClone = $message->replicate();
        $messageClone->id = $messageID;

        $loggedUserID = auth()->id();
        $messageDeletedBy = $message->message_deleted_by;
        $chatDeletedBy = $message->chat_deleted_by;

        //TODO Check If the message is from the current logged user
        if ($message->from_user_id == $loggedUserID) {

            if (in_array($loggedUserID, [$messageDeletedBy, $chatDeletedBy])) {
                // the user has deleted the message before
                return false;
            }

            if ($deleteForAll) {
                $message->delete();

                return $messageClone;
            }
        }

        if (! is_null($messageDeletedBy) || ! is_null($chatDeletedBy)) {
            $message->delete();

            return $messageClone;
        }

        // The Message Doesn't belong To The Logged User
        $message->update(['message_deleted_by' => $loggedUserID]);

        return $message;
    }

    private function canSendMessage(User $toUser, $userType = null)
    {
        $toUserType = UserTypeEnum::getUserType($toUser);
        $userType = is_null($userType) ? UserTypeEnum::getUserType() : $userType;

        if(
            ($toUserType == UserTypeEnum::SUPERVISOR && $userType == UserTypeEnum::PARENT) ||
            ($toUserType == UserTypeEnum::PARENT && $userType == UserTypeEnum::SUPERVISOR)

        ) {
            return true;
        }

        return false;
    }
}
