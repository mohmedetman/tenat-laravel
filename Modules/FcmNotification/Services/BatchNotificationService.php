<?php

namespace Modules\FcmNotification\Services;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\FcmNotification\Models\BatchNotification;


class BatchNotificationService
{
    public function index(Request $request)
    {
        $query = BatchNotification::query();
        $date = $request->date ?? [];
        $from = $date['from'] ?? null;
        $to = $date['to'] ?? null;
        if ($from) {
            $from = Carbon::parse($from)->startOfDay();
        }
        if ($to) {
            $to = Carbon::parse($to)->endOfDay();
        }
        return $query
            ->latest()
            ->when(request()->has('date') && is_array($date), function ($q) use ($from, $to) {
                $q->whereBetween('created_at', [$from, $to]);
            })
            ->searchable(['title'])
            ->paginatedCollection();
    }
}
