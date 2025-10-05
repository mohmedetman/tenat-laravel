<?php

namespace Modules\ContactUs\Services;

use Modules\ContactUs\Models\ContactUs;

class AdminContactUsService
{
    public function index()
    {
        return ContactUs::query()
            ->latest('id')
            ->withDetails()
            ->searchable(['user_name', 'email', 'phone'])
            ->paginatedCollection();
    }
    public function show($id)
    {
        return ContactUs::query()
            ->withDetails()
            ->findOrFail($id);
    }
    public function destroy($ids)
    {
        if (is_array($ids)) {
            ContactUs::whereIntegerInRaw('id', $ids)->delete();
        } else if ($ids == 'all') {
            ContactUs::query()->delete();
        } else {
            throw new \Exception(translate_word('delete_ids'));
        }
    }
}
