<?php

namespace Modules\Tenant\Jobs;

use App\Enums\StatusEnum;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Modules\School\Emails\ApprovedSchool;
use Modules\School\Models\School;
use Modules\Tenant\Helpers\TenantCacheHelper;
use Modules\Tenant\Helpers\TenantHelper;
use Modules\Tenant\Services\TenantService;
use Spatie\Multitenancy\Jobs\NotTenantAware;
use Throwable;

class CreateTenantJob implements ShouldQueue, NotTenantAware
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public School $school, private readonly TenantService $tenantService)
    {
        info('***************** Dispatched JOB (constractor) ********************');
        Artisan::call('optimize:clear');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        info('***************** Tenant Creation Start ********************');
        try {
            TenantHelper::getTenantConnection()->transaction(function () {
                $tenant = $this->createTenant();
                info('Tenant created: ' . $tenant->name);
                $this->school->update(['tenant_id' => $tenant->id]);
                info('School updated ');
                $this->createDatabase($tenant);
                info('Database created: ' . $tenant->database);
                $this->school->update(['status' => StatusEnum::ACTIVE]);
                info('School approved');
                //TODO: Send Approval Email
                Mail::to($this->school->admin_email, $this->school->admin_name)->send(new ApprovedSchool([
                    'system_number' => $tenant->system_number,
                ]));
            });
            TenantCacheHelper::setTenants();
        } catch (\Throwable $e) {
            info("[Tenant Creation Failed] for school {$this->school->id}: " . $e->getMessage());
            throw $e; // Re-throw to mark job as failed
        }
    }

    protected function createTenant()
    {
        $data = $this->school->toArray();
        $data['is_active'] = true;
        return $this->tenantService->createTenant($data);
    }
    protected function createDatabase($tenant)
    {
        $this->tenantService->createTenantDatabase($tenant);
    }

    public function failed(Throwable $exception): void
    {
        info('***************** Tenant Creation Failed ********************');
        info($exception->getMessage());
        info('*************************************');
        $this->school->update(['status' => StatusEnum::PENDING]);
        // TODO: Test if this works
        // TODO: Send Notification Real-time to Admins
        // delete tenant if created
        if ($this->school->tenant_id) {
            $tenant = TenantCacheHelper::getById($this->school->tenant_id);
            if ($tenant) {
                $tenant->delete();
                TenantCacheHelper::setTenants();
            }
        }
    }
}
