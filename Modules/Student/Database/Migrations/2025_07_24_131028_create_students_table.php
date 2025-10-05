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
        TenantHelper::runSchema('tenant', 'students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // $table->foreignId('shadow_id')
            //     ->constrained('shadow_parents')
            //     ->cascadeOnDelete();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('school_id');
            $table->tinyInteger('status')->default(StatusEnum::PENDING);
            $table->tinyInteger('gender');
            $table->string('birth_date');
            $table->tinyInteger('age_stage');
            $table->string('address');
            $table->string('building_number');
            $table->string('floor');
            $table->unsignedBigInteger('government')->nullable();
            $table->boolean('is_external')->default(false);
            $table->timestamps();

            // $table->index('model_parent_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
