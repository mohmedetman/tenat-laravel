<?php

namespace Modules\FcmNotification\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Modules\FcmNotification\Helpers\NotificationHelper;
use NotificationChannels\Fcm\FcmChannel;
use NotificationChannels\Fcm\FcmMessage;
use NotificationChannels\Fcm\Resources\Notification as FcmNotificationResource;

abstract class BaseFcmNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected array $shouldTranslate;
    protected array $translatedAttributes;
    protected string $title;
    protected string $body;
    protected ?string $image;
    protected array $additionalData;
    protected array $viaChannels;

    public function __construct(
        string $title,
        string $body,
        ?string $image = null,
        array $additionalData = [],
        array $shouldTranslate = [],
        array $translatedAttributes = [],
        array $viaChannels = ['database', FcmChannel::class]
    ) {
        $this->title = $title;
        $this->body = $body;
        $this->image = $image;
        $this->additionalData = $additionalData;
        $this->shouldTranslate = $shouldTranslate;
        $this->translatedAttributes = $translatedAttributes;
        $this->viaChannels = $viaChannels;
        $this->onQueue('fcm_notifications');
    }

    public function via($notifiable): array
    {
        return array_unique($this->viaChannels);
    }

    public function toFcm($notifiable)
    {
        return (new FcmMessage(
            notification: new FcmNotificationResource
        ))
            ->data(
                $this->additionalData
                + [
                    'id' => $this->id,
                    'title' => NotificationHelper::translatedKey('title', $this->title, $notifiable, shouldTranslate: $this->shouldTranslate, translatedAttributes: $this->translatedAttributes),
                    'body' => NotificationHelper::translatedKey('body', $this->body, $notifiable, shouldTranslate: $this->shouldTranslate, translatedAttributes: $this->translatedAttributes),
                ]
            );
    }

    public function toDatabase($notifiable): array
    {
        return [
            'id' => $this->id,
            'type' => get_class($this),
            'data' => [
                'title' => $this->title,
                'body' => $this->body,
                'image' => $this->image,
                'data' => $this->additionalData,
                'should_translate' => $this->shouldTranslate,
                'translated_attributes' => $this->translatedAttributes,
            ],
            'read_at' => null,
        ];
    }
}
