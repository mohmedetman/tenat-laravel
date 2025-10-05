<?php

namespace Modules\Calls\Jobs;
;

use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Modules\Calls\Models\Call;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Models\TenantModel;

class TruncateCallJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $tenants = TenantModel::all();
        foreach ($tenants as $tenant) {
            TenantHelper::execute($tenant->id, function () use ($tenant) {
                 Call::whereDate('created_at', Carbon::yesterday())->delete();
            });
        }
    }
}
