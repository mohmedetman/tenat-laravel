<?php

namespace Modules\Footer\Services;

use Modules\Footer\Models\Footer;

class FooterDashboardService
{
    public function index()
    {
        return Footer::query()
            ->firstOrFail();
    }

    public function update(array $data)
    {
        Footer::query()->firstOrFail()->update($data);
    }
}
