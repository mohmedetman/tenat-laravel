<?php

namespace Modules\Tenant\Console;

use App\Jobs\TruncateTelescopeJob;
use Illuminate\Console\Command;
use Spatie\Multitenancy\Commands\Concerns\TenantAware;

class ScheduleWorkCommand extends Command
{
    use TenantAware;

    /**
     * The name and signature of the console command.
     */
    protected $signature = 'tenants:schedule-work';

    /**
     * The console command description.
     */
    protected $description = 'Run scheduled work for tenants.';

    /**
     * Create a new command instance.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        dispatch(new TruncateTelescopeJob());
    }
}
