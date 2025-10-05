<?php

namespace Modules\FcmNotification\Enums;

enum NotificationTypeEnum
{
    const SYSTEM_NOTIFICATION = 'system_notification';
    const CHAT = 'chat';
    const USER_REGISTERED = 'user_registered';
    const CONTACT_US_CREATED = 'contact_us_created';
    const SUPPORT_CHAT = 'support_chat';
    const CHILD_PICKUP = 'child_pickup';
    const PASSWORD_CHANGED = 'password_changed';
    const CHILD_ADDED = 'your_child_has_been_added';

    const CHILD_REMOVED = 'your_child_has_been_removed';
    const SUBSCRIPTION_EXPIRED = 'subscription_expired';
    const ADVERTISING_ACTIVATION = 'advertising_activation';
    const ADVERTISING_REJECTION = 'advertising_rejection';

    const ADVERTISING_ADDED = 'advertising_added';
    const SCHOOL_ADDED = 'school_added';
    const SCHOOL_DELETED = 'school_deleted';
}
