<?php

namespace Modules\Chat\Http\Controllers;

use App\Exceptions\ValidationErrorsException;
use App\Traits\HttpResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Notification;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\Chat\Entities\Message;
use Modules\Chat\Events\MessageDeleted;
use Modules\Chat\Events\MessageSentEvent;
use Modules\Chat\Events\UserChatEvent;
use Modules\Chat\Helpers\ChatHelper;
use Modules\Chat\Http\Requests\DeleteMessageRequest;
use Modules\Chat\Http\Requests\MessageRequest;
use Modules\Chat\Services\MessageService;
use Modules\Chat\Transformers\MessageResource;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Helpers\NotificationHelper;
use Modules\FcmNotification\Notifications\FcmNotification;

class MessageController extends Controller
{
    use HttpResponse;

    public static string $collectionName = 'chat_attachments';

    public static string $relationName = 'attachments';

    public function __construct(private readonly MessageService $messageService) {}

    public function fetchAllMessagesWithUser($userId)
    {
        $allMessages = $this->messageService->index($userId);

        return $this->paginatedResponse($allMessages, MessageResource::class);
    }

    /**
     * @throws ValidationErrorsException
     */
    public function store(MessageRequest $request)
    {
        $sentMessage = $this->messageService->store($request->validated());

        $toUser = $sentMessage->receiverUser;
        $senderUser = $sentMessage->senderUser;

        event(new MessageSentEvent($sentMessage));
        event(new UserChatEvent($sentMessage->to_user_id));

        if ($toUser) {
            Notification::send($toUser, new FcmNotification(
                'you_have_new_message',
                $sentMessage->body ?: 'attachment',
                additionalData: [
                    'model_id' => $senderUser->id,
                    'parent_id' => UserTypeEnum::getUserType($senderUser) == UserTypeEnum::PARENT ? $senderUser->parent->id : null,
                    'type' => NotificationTypeEnum::CHAT,
                    'name' => $senderUser->name,
                    'avatar' => $senderUser->avatar->first()->original_url ?? asset('/storage/default/user.png'),
                ],
                shouldTranslate: [
                    'title' => true,
                ],
                target: NotificationHelper::buildTarget($sentMessage)
            ));
        }

        return $this->createdResponse(
            MessageSentEvent::formatBroadcast($sentMessage),
            message: translate_success_message('message', 'created')
        );

    }

    public function makeAllMessagesAsSeen(Request $request): JsonResponse
    {
        $otherUserId = $request->input('other_user_id');
        ChatHelper::userModel()::whereId($otherUserId)
            ->whereActive(true)
            ->firstOrFail(['id']);

        $this->messageService->makeAllMessagesAsSeen($otherUserId);

        return $this->okResponse(
            message: translate_word('mark_all_as_read')
        );
    }

    public function destroy(DeleteMessageRequest $request, int $message)
    {
        $message = $this->messageService->destroy($message, $request->delete_for_all);

        if (! $message instanceof Message) {
            return $this->notFoundResponse(
                message: translate_error_message('record', 'not_found')
            );
        }

        if ($request->delete_for_all) {
            event(new MessageDeleted($message));
            event(new UserChatEvent($message->to_user_id));
        }

        return $this->okResponse(
            message: translate_success_message('message', 'deleted')
        );
    }
}
