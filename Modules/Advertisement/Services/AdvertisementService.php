<?php

namespace Modules\Advertisement\Services;

use Modules\Advertisement\Models\Advertisement;

class AdvertisementService
{
    public function index()
    {
        return Advertisement::query()
            ->getHome()
            ->paginatedCollection();
    }

    public function show($id)
    {
        return Advertisement::query()
            ->getHomeDetails()
            ->findOrFail($id);
    }
}
