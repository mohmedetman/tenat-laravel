<?php

use App\Enums\StatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Advertisement\Enums\AdvertisementEnum;
use Modules\Tenant\Helpers\TenantHelper;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        TenantHelper::runSchema('landlord', 'advertisements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('description');
            $table->tinyInteger('status')->default(StatusEnum::PENDING);
            $table->tinyInteger('duration');
            $table->string('start')->nullable();
            $table->string('end')->nullable();
            $table->string('link');
            $table->morphs('advertisable');
            $table->boolean('is_external')->default(true);
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->cascadeOnDelete();
            $table->longText('reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advertisements');
    }
};
