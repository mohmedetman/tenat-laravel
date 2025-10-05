<?php

namespace Modules\SupportChat\Events;

use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\SupportChat\Entities\SupportChat;
use Modules\SupportChat\Enums\SupportChatEnum;

class SupportMessageSentEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, Queueable, SerializesModels;

    private User $userModel;

    public function __construct(
        private readonly SupportChat $message,
        User $userModel,
    ) {
        $this->userModel = $userModel;
    }

    /**
     * Get the channels the event should be broadcast on.
     */
    public function broadcastOn(): array
    {
        return SupportMessageDeletedEvent::getChannel($this->message, $this->userModel);
    }

    public function broadcastAs(): string
    {
        return 'MessageSentEvent';
    }

    public function broadcastWith(): array
    {
        return static::formatBroadcast($this->message, user: $this->userModel);
    }

    public static function formatBroadcast(
        $object,
        bool $shouldIncludeImages = true,
        ?User $user = null
    ): array {
        $user = $user ?: auth()->user();
        $isCustomer = SupportChatEnum::isCustomer($user);

        $broadCastWith = [
            'id' => $object->id,
            'fromUserId' => $object->from_user_id,
            'toUserId' => $object->to_user_id,
            'body' => $object->body,
            'fromLoggedUser' => ($isCustomer && $object->from_user_id == $user->id) || (! $isCustomer && $object->from_user_id === null),
            'seen' => false,
            'updatedBefore' => false,
            'createdAt' => $object?->created_at ?? now(),
            'attachments' => [],
            'localId' => $object->local_id,
        ];

        if ($object->relationLoaded('attachments') && $shouldIncludeImages) {
            $attachment = $object->attachments->first();
            $broadCastWith['attachments'] = [
                [
                    'url' => $attachment->original_url,
                    'mimeType' => $attachment->mime_type,
                    'type' => explode('/', $attachment->mime_type)[0],
                    'cachedMediaPath' => $attachment->custom_properties->cached_media_path ?? null,
                ],
            ];
        }

        return $broadCastWith;
    }
}
