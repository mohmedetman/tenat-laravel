<?php
namespace Modules\Subscription\Helpers;
class SubscriptionTranslationHelper
{
    public static function en()
    {
        return [
            'subscription' => 'Subscription',
            'package_subscription' => 'Subscription Package',
            'assigned' => 'Assigned',
            'invalid_subscription' => 'Invalid subscription',
            'valid_subscription' => 'valid subscription',
        ];
    }

    public static function ar()
    {
        return [
            'subscription' => 'الاشتراك',
            'package_subscription' => 'باقة الاشتراك',
            'assigned' => 'تعيين',
            'invalid_subscription' => 'اشتراك غير صالح',
            'valid_subscription' => 'اشتراك سارى',
        ];
    }

    public static function fr()
    {
        return [
            'subscription' => 'abonnement',
            'package_subscription' => 'forfait d\'abonnement',
            'assigned' => 'affecté',
            'invalid_subscription' => 'abonnement non valide',
            'valid_subscription' => 'abonnement valide',
        ];
    }
}
