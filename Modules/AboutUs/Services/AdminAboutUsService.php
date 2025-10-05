<?php

namespace Modules\AboutUs\Services;

use App\Helpers\MediaHelper;
use Illuminate\Support\Facades\DB;
use Modules\AboutUs\Enums\AboutUsEnum;
use Modules\AboutUs\Models\AboutUs;
use Modules\Tenant\Helpers\TenantHelper;

class AdminAboutUsService
{
    public function show()
    {
        return AboutUs::query()
            ->withAdminDetails()
            ->firstOrFail();
    }

    public function publicShow()
    {
        return TenantHelper::getLandlordConnection()->transaction(function () {
            return AboutUs::query()
                ->withAdminDetails()
                ->firstOrFail();
        });
    }

    public function update(array $data)
    {
        return  DB::transaction(function () use ($data) {
            $aboutUs = AboutUs::query()->firstOrFail();
            $aboutUs->update($data);
            if (isset($data['video'])) {
                MediaHelper::uploadMedia($aboutUs, $data['video'] ?? null, AboutUsEnum::VIDEO);
            }

            return $aboutUs->load([AboutUsEnum::VIDEO]);
        });
    }
}
