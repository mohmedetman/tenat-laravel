<?php

namespace Modules\SupportChat\Events;

use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Modules\SupportChat\Enums\SupportChatEnum;

class SupportMessageDeletedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, Queueable;

    private User $userModel;

    public function __construct(private $message, User $userModel)
    {
        $this->userModel = $userModel;
    }

    /**
     * Get the channels the event should be broadcast on.
     */
    public function broadcastOn(): array
    {
        return static::getChannel($this->message, $this->userModel);
    }

    public function broadcastAs(): string
    {
        return 'MessageDeleted';
    }

    public function broadcastWith(): array
    {
        $isCustomer = SupportChatEnum::isCustomer($this->userModel);

        return [
            'fromUserId' => $this->message->from_user_id,
            'to_user_id' => $this->message->to_user_id,
            'fromLoggedUser' => $isCustomer && $this->message->from_user_id == auth()->id(),
            'messageId' => $this->message->id,
        ];
    }

    public static function getChannel($message, User $user): array
    {
        $user = $user ?: auth()->user();
        $isCustomer = SupportChatEnum::isCustomer($user);
        $channels = [];

        if ($isCustomer) {
            $channels[] = new PrivateChannel('support-chat');
        } else {
            $channels[] = new PrivateChannel('support-chat.'.$message->to_user_id);
        }

        return $channels;
    }
}
