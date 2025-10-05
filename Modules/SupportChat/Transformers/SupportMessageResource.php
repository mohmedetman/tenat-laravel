<?php

namespace Modules\SupportChat\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Chat\Http\Controllers\MessageController;
use Modules\SupportChat\Events\SupportMessageSentEvent;

class SupportMessageResource extends JsonResource
{
    public function toArray($request): array
    {

        return array_merge(
            SupportMessageSentEvent::formatBroadcast($this, false),
            [
                'attachments' => $this->whenLoaded('attachments', function () {
                    $attachments = [];
                    foreach ($this->{MessageController::$relationName} as $attachment) {
                        $attachments[] = [
                            'type' => explode('/', $attachment->mime_type)[0],
                            'mimeType' => $attachment->mime_type,
                            'url' => $attachment->original_url,
                            'cachedMediaPath' => $attachment->custom_properties['cached_media_path'] ?? null,
                        ];
                    }

                    return $attachments;
                }),
            ]
        );
    }
}
