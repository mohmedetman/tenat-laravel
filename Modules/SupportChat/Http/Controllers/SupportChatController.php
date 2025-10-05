<?php

namespace Modules\SupportChat\Http\Controllers;

use App\Traits\HttpResponse;
use Illuminate\Routing\Controller;
use Modules\Chat\Helpers\ChatHelper;
use Modules\Chat\Http\Requests\ActiveStatusRequest;
use Modules\Chat\Transformers\ChatSearchUserResource;
use Modules\ModelParent\Models\ShadowParent;
use Modules\SupportChat\Entities\SupportChat;
use Modules\SupportChat\Http\Requests\SearchSupportChatRequest;
use Modules\SupportChat\Services\SupportChatService;
use Modules\SupportChat\Transformers\SupportChatResource;
use Modules\Tenant\Helpers\TenantHelper;

class SupportChatController extends Controller
{
    use HttpResponse;

    private string $userModel;

    public function __construct(
        private readonly SupportChatService $supportChatService,
    ) {
        $this->userModel = ChatHelper::userModel();
    }

    public function allChats()
    {

        $chats = $this->supportChatService->chats();

        return $this->paginatedResponse($chats, SupportChatResource::class);
    }

    public function oneChat($userId)
    {
        $this->userModel::query()
            ->whereActive()
            ->whereId($userId)
            ->clientsOnly()
            ->where('id', '<>', auth()->id())
            ->firstOrFail();

        $chat = $this->supportChatService->oneChat($userId);

        //return $chat;
        return $this->resourceResponse(new SupportChatResource($chat));
    }

    public function destroy($otherUserId)
    {
        return   TenantHelper::executeForTnant(request()->header('chat-system-id'), function () use ($otherUserId) {
            // validate the user
            $this->userModel::query()
                ->whereUserExists($otherUserId)
                ->firstOrFail();

            $randomMessage = SupportChat::whereCommonMessages($otherUserId, null)
                ->whereDeletedBySupport(false)
                ->first();

            if ($randomMessage) {
                SupportChat::whereCommonMessages($otherUserId, null)->update(['deleted_by_support' => true]);
            }

            return $this->okResponse(
                message: translate_success_message('chat', 'deleted')
            );
        });
    }

    public function changeUserActiveStatus(ActiveStatusRequest $request)
    {
        return   TenantHelper::executeForTnant(request()->header('chat-system-id'), function () use ($request) {

            $authenticatedUser = auth()->user()->forceFill(['last_time_active' => $request->active ? null : now()]);
            $authenticatedUser->save();

            return $this->okResponse(
                message: translate_success_message('status', 'changed')
            );
        });
    }

    public function searchUsers(SearchSupportChatRequest $request)
    {
        $users = $this->supportChatService->searchUsers($request->validated());

        return $this->paginatedResponse($users, ChatSearchUserResource::class);
    }
}
