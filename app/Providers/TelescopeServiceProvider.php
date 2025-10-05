<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Laravel\Telescope\IncomingEntry;
use Laravel\Telescope\Telescope;
use Laravel\Telescope\TelescopeApplicationServiceProvider;
use Spatie\Multitenancy\Contracts\IsTenant;
use Spatie\Multitenancy\Models\Tenant;

class TelescopeServiceProvider extends TelescopeApplicationServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        config(['telescope.storage.database.connection' => 'landlord']);

        Telescope::night();

        $this->hideSensitiveRequestDetails();

        $isLocal = $this->app->environment('local');

        Telescope::filter(function (IncomingEntry $entry) use ($isLocal) {
            return $isLocal ||
                $entry->isReportableException() ||
                $entry->isFailedRequest() ||
                $entry->isFailedJob() ||
                $entry->isScheduledTask() ||
                $entry->hasMonitoredTag();
        });
    }
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        parent::boot();

        // Ensure Telescope uses the landlord connection
        // Telescope::useDatabaseConnection('landlord');
    }
    /**
     * Add tenant context to Telescope entries
     */
    protected function addTenantContext(): void
    {
        Telescope::tag(function (IncomingEntry $entry) {
            try {
                if ($tenant = Tenant::current()) {
                    return [
                        'tenant:' . $tenant->id,
                        'tenant:' . $tenant->getTenantKey(),
                        'domain:' . request()->getHost()
                    ];
                }
            } catch (\Exception $e) {
                // Silence any exceptions during tenant resolution
            }

            return [];
        });
    }

    /**
     * Prevent sensitive request details from being logged by Telescope.
     */
    protected function hideSensitiveRequestDetails(): void
    {
        if ($this->app->environment('local')) {
            return;
        }

        Telescope::hideRequestParameters(['_token']);

        Telescope::hideRequestHeaders([
            'cookie',
            'x-csrf-token',
            'x-xsrf-token',
        ]);
    }

    /**
     * Register the Telescope gate.
     *
     * This gate determines who can access Telescope in non-local environments.
     */
    protected function gate(): void
    {
        Gate::define('viewTelescope', function ($user) {
            return in_array($user->email, [
                //
            ]);
        });
    }
}
