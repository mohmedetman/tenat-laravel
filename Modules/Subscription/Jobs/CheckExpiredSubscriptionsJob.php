<?php
namespace Modules\Subscription\Jobs;

use App\Helpers\ResourceHelper;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Modules\FcmNotification\Enums\NotificationTypeEnum;
use Modules\FcmNotification\Notifications\TenantAwareFcmNotification;
use Modules\Student\Models\StudentSubscription;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;
use Spatie\Multitenancy\Commands\Concerns\TenantAware;

class CheckExpiredSubscriptionsJob implements ShouldQueue
{
    use Queueable, TenantAware;
    public function __construct()
    {
        //
    }
    public function handle(): void
    {
        $tenants = TenantModel::all();
        $notifiedCount = 0;
        foreach ($tenants as $tenant) {
            TenantHelper::execute($tenant->id, function () use ($tenant, &$notifiedCount) {
                $expiredStudentSubscriptions = StudentSubscription::query()
                    ->whereDate('end_date', '<', now())
                    ->pluck('student_id');
                $students = \Modules\Student\Models\Student::query()
                    ->whereIn('id', $expiredStudentSubscriptions)
                    ->get();
                foreach ($students as $student) {
                   $this->notifyParent($student);
                }
            });
        }
    }
    private function notifyParent($student): void
    {
        $imageUrl = ResourceHelper::getFirstMediaOriginalUrl($student, 'avatar');
        $notification = new TenantAwareFcmNotification(
            'subscription_expired_title',
            'subscription_expired_body',
            image: $imageUrl,
            additionalData: [
                'id' => strval($student->user_id),
                'type' => NotificationTypeEnum::SUBSCRIPTION_EXPIRED,
            ],
            shouldTranslate: [
                'title' => true,
                'body' => true,
            ],
            translatedAttributes: [
                'name' => $student->name,
                'age_stage' => $student->age_stage,
            ]
        );
        TenantHelper::executeForLandlord(function () use ($notification , $student) {
            $parent = User::where('id', $student->user_id)->first();
            $parent->notify($notification);
        });
    }
}
