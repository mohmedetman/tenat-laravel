<?php
namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

class BroadcastServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        require base_path('Modules/Chat/Routes/channels.php');
        require base_path('routes/channels.php');
    }
}
