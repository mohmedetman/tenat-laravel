<?php

namespace Modules\Chat\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Chat\Services\ChatService;
use Modules\Chat\Transformers\ChatResource;

class UserChatEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, Queueable, SerializesModels;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(private $userId)
    {
        //
    }

    /**
     * Get the channels the event should be broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.'.$this->userId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'UserChatEvent';
    }

    public function broadcastWith()
    {
        $userUpdatedChat = (new ChatService)->oneChat(auth()->id(), $this->userId);

        /*
         * Covert The Returned Value of The resource To Collection
         * Because The MergeValue Class Doesn't Directly Support Converting To Array
         *
         * */

        return collect((new ChatResource($userUpdatedChat)))->toArray();

    }
}
