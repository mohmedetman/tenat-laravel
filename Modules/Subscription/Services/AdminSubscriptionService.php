<?php

namespace Modules\Subscription\Services;

use Modules\Subscription\Models\Subscription;
use Modules\Tenant\Helpers\TenantHelper;

class AdminSubscriptionService
{
    public function index()
    {
        return Subscription::query()
            ->latest('id')
            ->adminDetails()
            ->searchable(['package_name'])
            ->statusable()
            ->when(request()->has('duration') && is_array(request('duration')), function ($query) {
                $query->whereIn('package_duration', request('duration'));
            })
            ->paginatedCollection();
    }

    public function show($id)
    {
        return Subscription::query()
            ->showDetails()
            ->findOrFail($id);
    }
    public function store(array $data)
    {
        return TenantHelper::getTenantConnection()->transaction(function () use ($data) {
            $subscription = Subscription::create($data);
            return $subscription;
        });
    }
    public function update(array $data, $id)
    {
        return TenantHelper::getTenantConnection()->transaction(function () use ($data, $id) {
            $subscription = Subscription::findOrFail($id);
            $subscription->update($data);
            return $subscription;
        });
    }

    public function changeStatus($id)
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->status = !$subscription->status;
        $subscription->save();
    }

    public function destroy($ids)
    {
        if (is_array($ids)) {
            Subscription::whereIntegerInRaw('id', $ids)->delete();
        } else if ($ids == 'all') {
            Subscription::query()->delete();
        } else {
            throw new \Exception(translate_word('delete_ids'));
        }
    }
}
