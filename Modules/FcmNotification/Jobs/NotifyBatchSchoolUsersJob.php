<?php

namespace Modules\FcmNotification\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\TenantAwareFcmNotification;
use Modules\Tenant\Helpers\TenantHelper;
use Spatie\Multitenancy\Commands\Concerns\TenantAware;

class NotifyBatchSchoolUsersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TenantAware;

    /**
     * Create a new job instance.
     */
    public function __construct(private array $data)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        if (isset($this->data['target']) && $this->data['target'] == UserTypeEnum::PARENT) {
            $this->notifySpecificParents();
        } elseif (isset($this->data['parents'])) {
            $this->notifySpecificParents($this->data['parents']);
        }
    }

    private function notifySpecificParents($parentIds = [])
    {
        return TenantHelper::executeForLandlord(function () use ($parentIds) {
            User::query()
                ->isParent()
                ->when(count($parentIds) > 0, function ($query) use ($parentIds) {
                    $query->whereIn('id', $parentIds);
                })
                ->cursor()
                ->each(fn(User $user) => $this->dispatchNotification($user));
        });
    }

    private function dispatchNotification(User $user): void
    {
        $user->notify(new TenantAwareFcmNotification(
            $this->data['title'],
            $this->data['body'],
            additionalData: [
                'id' => strval($user->id),
                'type' => NotificationTypeEnum::SYSTEM_NOTIFICATION,
            ],
            shouldTranslate: [
                'title' => false,
                'body' => false,
            ]
        ));
    }
}
