<?php

namespace Modules\SupportChat\Events;

use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\SupportChat\Services\SupportChatService;
use Modules\SupportChat\Transformers\SupportChatResource;

class SupportChatEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, Queueable, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(private User $userModel)
    {
        //
    }

    /**
     * Get the channels the event should be broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('support-chat'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'UserChatEvent';
    }

    public function broadcastWith()
    {
        $userUpdatedChat = (new SupportChatService())->oneChat($this->userModel->id);

        /*
         * Covert The Returned Value of The resource To Collection
         * Because The MergeValue Class Doesn't Directly Support Converting To Array
         *
         * */

        return collect((new SupportChatResource($userUpdatedChat)))->toArray();

    }
}
