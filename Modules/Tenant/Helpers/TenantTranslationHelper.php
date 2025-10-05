<?php

namespace Modules\Tenant\Helpers;

class TenantTranslationHelper
{
    public static function en()
    {
        return [
            'tenant' => 'Tenant',
            'tenants' => 'Tenants',
            'request_tenant_not_exists' => 'School system does not exists',
            'no_tenant_set' => 'No School set',
            'domain' => 'System Address',
        ];
    }

    public static function ar()
    {
        return [
            'tenant' => 'مدرسة',
            'tenants' => 'مدارس',
            'request_tenant_not_exists' => ' نظام المدرسة غير موجود',
            'no_tenant_set' => 'لم يتم تحديد مدرسة',
            'domain' => 'النظام',
        ];
    }

    public static function fr()
    {
        return [
            'tenant' => 'Établissement',
            'tenants' => 'Établissements',
            'request_tenant_not_exists' => 'Le système d’établissement n’existe pas',
            'no_tenant_set' => 'Aucune établissement défini',
            'domain' => 'Système',
        ];
    }
}
