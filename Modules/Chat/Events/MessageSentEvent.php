<?php

namespace Modules\Chat\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Chat\Entities\Message;

class MessageSentEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, Queueable, SerializesModels;

    public function __construct(private readonly Message $message) {}

    /**
     * Get the channels the event should be broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.'.$this->message->to_user_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'MessageSentEvent';
    }

    public function broadcastWith(): array
    {
        return static::formatBroadcast($this->message);
    }

    public static function formatBroadcast($object, bool $shouldIncludeImages = true): array
    {
        $broadCastWith = [
            'id' => $object->id,
            'fromUserId' => $object->from_user_id,
            'toUserId' => $object->to_user_id,
            'body' => $object->body,
            'fromLoggedUser' => $object->from_user_id == auth()->id(),
            'seen' => false,
            // 'updatedBefore' => false,
            'createdAt' => now(),
            'attachments' => [],
            // 'localId' => $object->local_id,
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
