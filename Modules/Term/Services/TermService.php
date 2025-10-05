<?php

namespace Modules\Term\Services;

use Modules\Term\Models\Term;

class TermService
{
    public function show($type)
    {
        return Term::query()
            ->where('type', $type)
            ->adminDetails()
            ->firstOrFail();
    }

    public function update($type, array $data)
    {
        $term = Term::query()
            ->where('type', $type)
            ->firstOrFail();
        if ($term) {
            $term->update($data);
        }
    }
}
