<?php

namespace Modules\Chat\Http\Controllers;

use App\Traits\HttpResponse;
use Illuminate\Routing\Controller;
use Modules\Chat\Entities\Message;
use Modules\Chat\Helpers\ChatHelper;
use Modules\Chat\Http\Requests\ActiveStatusRequest;
use Modules\Chat\Services\ChatService;
use Modules\Chat\Transformers\ChatResource;
use Modules\Chat\Transformers\ChatSearchUserResource;

class ChatController extends Controller
{
    use HttpResponse;

    private string $userModel;

    /**
     * Media Collection Name Used By Spatie Media
     */
    public function __construct(
        private readonly ChatService $chatService,
    ) {
        $this->userModel = ChatHelper::userModel();
    }

    public function allChats()
    {
        $chats = $this->chatService->chats();

        //return $chats;
        return $this->paginatedResponse($chats, ChatResource::class);
        //        return $this->resourceResponse(
        //            ChatResource::collection($chats)
        //        );
    }

    public function oneChat($userId)
    {

        $this->userModel::whereUserExists($userId)->firstOrFail();

        $chat = $this->chatService->oneChat($userId);

        return $this->resourceResponse(new ChatResource($chat));
    }

    public function destroy($otherUserId)
    {
        // validate the user
        $this->userModel::whereUserExists($otherUserId)->firstOrFail();

        $randomMessage = Message::whereCommonMessages($otherUserId)->first();

        if ($randomMessage) {
            $chatDeletedBy = $randomMessage->chat_deleted_by;

            if (is_null($chatDeletedBy)) {
                Message::whereCommonMessages($otherUserId)->update([
                    'chat_deleted_by' => auth()->id(),
                ]);
            } elseif ($chatDeletedBy == $otherUserId) {
                Message::whereCommonMessages($otherUserId)->delete();
            }
        }

        return $this->okResponse(
            message: translate_success_message('chat', 'deleted')
        );
    }

    public function searchUsers()
    {
        $users = $this->chatService->searchUsers();

        return $this->paginatedResponse($users, ChatSearchUserResource::class);
    }

    public function changeUserActiveStatus(ActiveStatusRequest $request)
    {
        $authenticatedUser = auth()->user()->forceFill(['last_time_active' => $request->active ? null : now()]);
        $authenticatedUser->save();

        return $this->okResponse(
            message: translate_success_message('status', 'changed')
        );
    }

    public function hasUnseenChats()
    {
        return $this->resourceResponse([
            'has_unseen_chats' => Message::where('to_user_id', auth()->id())
                ->where('seen', false)
                ->excludeSoftDeletedChat()
                ->excludeSoftDeletedMessages()
                ->exists(),
        ]);
    }
}
