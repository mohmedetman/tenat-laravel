<?php

namespace Modules\Advertisement\Models\Builders;

use App\Enums\StatusEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Modules\Advertisement\Enums\AdvertisementEnum;

class AdvertisementBuilder extends Builder
{
    public function indexDetails()
    {
        return $this->select([
            'id',
            'title',
            'description',
            'status',
            'duration',
        ])->with(AdvertisementEnum::IMAGE);
    }

    public function getHome()
    {
        return $this->select('id')
        ->where('status', StatusEnum::ACTIVE)
        ->where('end', '>', now())
        ->orderBy('start', 'desc')
        ->with(AdvertisementEnum::IMAGE);
    }
    public function getHomeDetails()
    {
        return $this->select(['id', 'title', 'description', 'link'])
        ->where('status', StatusEnum::ACTIVE)
        ->with(AdvertisementEnum::IMAGE);
    }

    public function ParentIndexDetails()
    {
        return $this->select([
            'id',
            'title',
            'description',
            'link',
            'status',
            'duration',
            'start',
            'end'
        ])->with(AdvertisementEnum::IMAGE);
    }

    public function showDetails()
    {
        return $this->select([
            'id',
            'title',
            'description',
            'link',
            'status',
            'duration',
            'created_at',
            'start',
            'end',
            'reason'
        ])->with(AdvertisementEnum::IMAGE);
    }

    public function whereTenant($id)
    {
        return $this->where('tenant_id', $id);
    }
    public function whereParent()
    {
        return $this->where('advertisable_type', AdvertisementEnum::PARENT)->where('advertisable_id', Auth::id());
    }
}
