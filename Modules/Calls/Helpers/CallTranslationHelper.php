<?php
namespace Modules\Calls\Helpers;

class CallTranslationHelper
{
    public static function en()
    {
        return [
            'calls' => 'Call',
            'this_not_parent_student' => 'This should not parent student',
            'call_already_exists' => 'Call already exists',
        ];
    }

    public static function ar()
    {
        return [
            'calls' => 'الاتصالات',
            'this_not_parent_student' => 'هذا ليس طالبًا من الوالدين',
            'call_already_exists' => 'هذا الطلب موجود بالفعل'
        ];
    }

    public static function fr()
    {
        return [
            'calls' => 'calls',
        ];
    }
}
