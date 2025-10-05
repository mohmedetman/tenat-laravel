<?php

namespace Modules\Auth\Actions;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Schema;
use Modules\Auth\Models\SessionModel;
use Modules\Tenant\Helpers\TenantHelper;

class LogoutUser
{
    public function handle(?Authenticatable $user = null) : bool
    {
        TenantHelper::getTenantDBFacade()->transaction(function () use ($user) {

            if (Schema::hasTable('sessions') && config('session.driver') === 'database') {
                SessionModel::query()
                    ->where('user_id', auth()->id())
                    ->orWhere('ip_address', request()->ip())
                    ->get();
            }

            $user = $user ?: auth()->user();

            $user->tokens()->delete();

            if ($user->fcm_token) {
                $user->forceFill(['fcm_token' => null])->save();
            }

            session()->regenerateToken();
        });

        return true;
    }
}
