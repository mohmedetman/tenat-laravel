<?php

namespace Modules\SupportChat\Http\Controllers;

use App\Traits\HttpResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Notification;
use Modules\Chat\Helpers\ChatHelper;
use Modules\Chat\Http\Requests\DeleteMessageRequest;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\FcmNotification;
use Modules\SupportChat\Entities\SupportChat;
use Modules\SupportChat\Enums\SupportChatEnum;
use Modules\SupportChat\Events\SupportChatEvent;
use Modules\SupportChat\Events\SupportMessageDeletedEvent;
use Modules\SupportChat\Events\SupportMessageSentEvent;
use Modules\SupportChat\Http\Requests\StoreMessageRequest;
use Modules\SupportChat\Http\Requests\SupportChatCustomerRequest;
use Modules\SupportChat\Services\SupportMessageService;
use Modules\SupportChat\Transformers\SupportMessageResource;
use Modules\Tenant\Helpers\TenantHelper;

class SupportMessageController extends Controller
{
    use HttpResponse;

    public static string $collectionName = 'support_chat_messages';

    public static string $relationName = 'attachments';

    public function __construct(private readonly SupportMessageService $supportMessageService) {}

    public function allSupportChatMessages(SupportChatCustomerRequest $request)
    {
        $allMessages = $this->supportMessageService->index($request->validated()['user_id'] ?? null);

        return $this->paginatedResponse($allMessages, SupportMessageResource::class);
    }

    public function store(StoreMessageRequest $request)
    {
        return TenantHelper::executeForTnant(request()->header('chat-system-id'), function () use ($request) {

            $toUser = null;
            $sentMessage = $this->supportMessageService->store($request->validated(), $toUser);

            $sentMessage->local_id = $request->local_id; // for mobile

            event(new SupportMessageSentEvent($sentMessage, auth()->user()));

            if (SupportChatEnum::isCustomer()) {
                event(new SupportChatEvent(auth()->user()));
            }

            if ($toUser) {
                Notification::send($toUser, new FcmNotification(
                    'you_have_new_message',
                    $sentMessage->body ?: 'attachment',
                    additionalData: [
                        'model_id' => $sentMessage->id,
                        'type' => NotificationTypeEnum::SUPPORT_CHAT,
                        'name' => $toUser->name,
                        'avatar' => $toUser->avatar->first()->original_url ?? asset('/storage/default/user.png'),
                    ],
                    shouldTranslate: [
                        'title' => true,
                    ],
                ));
            }

            return $this->createdResponse(
                SupportMessageSentEvent::formatBroadcast($sentMessage),
                message: translate_success_message('message', 'created')
            );
        });
    }

    public function makeAllMessagesAsSeen(): JsonResponse
    {
        $otherUserId = null;

        if (! SupportChatEnum::isCustomer()) {
            $otherUserId = request()->input('other_user_id');
            ChatHelper::userModel()::whereId($otherUserId)
                ->whereActive(true)
                ->firstOrFail(['id']);
        }

        $this->supportMessageService->makeAllMessagesAsSeen($otherUserId);

        return $this->okResponse(
            message: translate_word('mark_all_as_read')
        );
    }

    public function destroy(DeleteMessageRequest $request, $message)
    {
        $message = $this->supportMessageService->destroy($message, $request->delete_for_all);

        if (! $message instanceof SupportChat) {
            return $this->notFoundResponse(
                message: translate_error_message('record', 'not_found')
            );
        }

        if ($request->delete_for_all) {
            // event(new SupportMessageDeletedEvent($message, auth()->user()));

            //            if (! SupportChatEnum::isCustomer()) {
            //                event(new SupportChatEvent(auth()->user()));
            //            }
        }

        return $this->okResponse(
            message: translate_success_message('message', 'deleted')
        );
    }
}
