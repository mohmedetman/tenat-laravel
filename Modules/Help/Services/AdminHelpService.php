<?php

namespace Modules\Help\Services;

use Modules\Help\Models\Help;

class AdminHelpService
{
    public function index()
    {
        return Help::query()
            ->firstOrCreate();
    }

    public function update(array $data)
    {
        $help = Help::query()
            ->firstOrCreate();
        $help->update($data);
    }
}
