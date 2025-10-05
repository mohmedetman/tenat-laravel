<?php

namespace Modules\FcmNotification\Transformers;

use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Transformers\UserResource;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Helpers\NotificationHelper;

class NotificationResource extends JsonResource
{
    public function toArray($request)
    {

        $data = $this->data['data'] ?? [];
        $type = $data['data']['type'] ?? '';

        $title = $data['title'] ?? '';
        $body = $data['body'] ?? '';
        $image = $data['image'] ?? '';
        $shouldTranslate = $data['should_translate'] ?? [];
        $translatedAttributes = $data['translated_attributes'] ?? [];

        unset(
            $data['should_translate'],
            $data['translated_attributes'],
            $data['title'],
            $data['body'],
            $data['image'],
        );
        $baseArr = [
            'id' => $this->id,
            'created_at' => $this->created_at,
            'image' => $image ?? null,
            'data' => $data['data'] ?? [],
            'seen' => !is_null($this->read_at),
        ];
       if ($type == NotificationTypeEnum::SYSTEM_NOTIFICATION) {
          return  array_merge($baseArr,[
              'title' => $title,
              'body' => $body,
          ]);
       }
       else {
           return  array_merge($baseArr,[
               'title' => NotificationHelper::translatedKey(
                   'title',
                   $title,
                   auth()->user(),
                   shouldTranslate: $shouldTranslate,
                   translatedAttributes: $translatedAttributes
               ),
               'body' => NotificationHelper::translatedKey(
                   'body',
                   $body,
                   auth()->user(),
                   shouldTranslate: $shouldTranslate,
                   translatedAttributes: $translatedAttributes
               ),
           ]);
       }

    }
}
