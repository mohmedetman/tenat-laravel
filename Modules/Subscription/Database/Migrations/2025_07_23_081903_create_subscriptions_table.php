<?php

use App\Enums\StatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Tenant\Helpers\TenantHelper;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        TenantHelper::runSchema('tenant', 'package_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('package_name');
            $table->tinyInteger('package_duration');
            $table->string('package_price')->nullable();
            $table->boolean('status')->default(StatusEnum::ACTIVE);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_subscriptions');
    }
};
