<?php

namespace Modules\FcmNotification\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;
use Modules\Auth\Enums\UserTypeEnum;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\FcmNotification;
use Modules\FcmNotification\Notifications\TenantAwareFcmNotification;
use Modules\School\Models\School;
use Modules\Tenant\Helpers\TenantHelper;
use Spatie\Multitenancy\Commands\Concerns\TenantAware;

class NotifyBatchUsersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TenantAware;

    /**
     * Create a new job instance.
     */
    public function __construct(private array $data)
    {
        $this->onQueue('fcm_notifications');
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        TenantHelper::executeForLandlord(function () {
            if (isset($this->data['target']) && $this->data['target'] == UserTypeEnum::PARENT) {
                $this->notifySpecificParents();
            }
            if (isset($this->data['target']) && $this->data['target'] == UserTypeEnum::SCHOOL) {
                $this->notifyAllSchools();
            }
            if (isset($this->data['schools'])) {
                $this->notifySchools($this->data['schools']);
            }
            if (isset($this->data['parents'])) {
                $this->notifySpecificParents($this->data['parents']);
            }
        });
    }
    private function notifySpecificParents(array $parentIds = [])
    {
        return TenantHelper::executeForLandlord(function () use ($parentIds) {
            User::query()
                ->isParent()
                ->when(count($parentIds) > 0, function ($query) use ($parentIds) {
                    $query->whereIn('id', $parentIds);
                })
                ->cursor()
                ->each(fn(User $user) => $this->dispatchNotificationTenantAware($user));
        });
    }

    private function notifySchools(array $schoolIds): void
    {
        foreach ($schoolIds as $schoolId) {
            $tenant_id = School::find($schoolId)->tenant_id;
            TenantHelper::execute($tenant_id, function () {
                User::query()
                    ->whereIn('type', [UserTypeEnum::ADMIN])
                    ->cursor()
                    ->each(fn($user) => $this->dispatchNotification($user));
            });
        }
    }

    private function dispatchNotification(User $user): void
    {
        Notification::send(
            $user,
            new FcmNotification(
                $this->data['title'],
                $this->data['body'],
                additionalData: [
                    'type' => NotificationTypeEnum::SYSTEM_NOTIFICATION,
                ],
                shouldTranslate: [
                    'title' => false,
                    'body' => false,
                ]

            )
        );
    }
    private function dispatchNotificationTenantAware(User $user): void
    {
        Notification::send(
            $user,
            new TenantAwareFcmNotification(
                $this->data['title'],
                $this->data['body'],
                additionalData: [
                    'id' => strval($user->id),
                    'type' => NotificationTypeEnum::SYSTEM_NOTIFICATION,
                ],
                shouldTranslate: [
                    'title' => true,
                    'body' => true,
                ],
            )
        );
    }

    public function notifyAllSchools(): void
    {
        $schools = School::all();
        $notifiedCount = 0;
        foreach ($schools as $school) {
            if (isset($school->tenant_id)) {
                TenantHelper::execute($school->tenant_id, function () use ($school, &$notifiedCount) {
                    User::query()
                        ->where('type', UserTypeEnum::ADMIN)
                        ->cursor()
                        ->each(fn(User $user) => $this->dispatchNotification($user));
                });
            }
        }
    }
}
