<?php

namespace Modules\Auth\Enums;

use App\Models\User;

enum UserTypeEnum
{
    const ADMIN = 0;
    const PARENT = 1;
     const SCHOOL = 2;
    const ADMIN_EMPLOYEE = 3;
    const SUPERVISOR = 4;


    public static function availableTypes(): array
    {
        return [
            self::ADMIN,
            self::ADMIN_EMPLOYEE,
            self::PARENT,
            // self::SCHOOL,
            self::SUPERVISOR
        ];
    }

    public static function getAvailable()
    {
        return [
            self::PARENT,
            // self::SCHOOL
        ];
    }

    public static function getUserType(?User $user = null)
    {
        $user = ! is_null($user) ? $user : auth()->user();

        return $user?->type;
    }

    public static function getUser()
    {
        return auth()->user();
    }

    public static function alphaTypes(): array
    {
        return [
            self::ADMIN => 'admin',
            self::ADMIN_EMPLOYEE => 'admin_employee',
            // self::SCHOOL => 'school',
            self::PARENT => 'parent',
            self::SUPERVISOR => 'supervisor',
        ];
    }

}
