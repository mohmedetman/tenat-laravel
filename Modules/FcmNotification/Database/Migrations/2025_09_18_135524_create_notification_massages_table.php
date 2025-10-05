<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Tenant\Helpers\TenantHelper;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        TenantHelper::runSchema('both', 'notification_massages', function (Blueprint $table) {
            $table->id();
            $table->text('massage');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_massages');
    }
};
