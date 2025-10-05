<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Tenant\Helpers\TenantHelper;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        TenantHelper::runSchema('landlord', 'model_parents', function (Blueprint $table) { // Parent Profile
            $table->bigIncrements('id');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('id_number');
            $table->boolean('is_external')->default(false);
            $table->string('location_title')->nullable();
            $table->geometry('location', 'point')->default(DB::raw("ST_GeomFromText('POINT(0 0)', 0)"));
            $table->spatialIndex('location')->nullable();
            $table->geometry('current_location', 'point')->default(DB::raw("ST_GeomFromText('POINT(0 0)', 0)"));
            $table->spatialIndex('current_location')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('model_parents');
    }
};
