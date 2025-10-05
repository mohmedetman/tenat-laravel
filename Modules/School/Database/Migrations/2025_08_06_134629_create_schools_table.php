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
        TenantHelper::runSchema('landlord', 'schools', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
            $table->string('name')->unique();
            $table->string('offcial_name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('type')->nullable();
            $table->tinyInteger('status')->default(2); // 1: active, 0: inactive, 2: pending
            $table->boolean('is_external')->default(false);
            $table->json('education_level')->nullable(); // Kindergarten, Primary, Secondary, Preparatory (Multi selection)
            $table->string('curriculum')->nullable();
            $table->string('license_number')->nullable();
            $table->string('admin_name')->nullable();
            $table->string('admin_email')->unique();
            $table->string('admin_phone')->nullable();
            $table->integer('number_of_students')->default(0);
            $table->integer('number_of_teachers')->default(0);
            $table->text('address')->nullable();
            $table->foreignId('government')->nullable()->constrained('countries')->nullOnDelete();
            $table->foreignId('city')->nullable()->constrained('countries')->nullOnDelete();
            $table->string('location_title');
            $table->geometry('location')->default(DB::raw("ST_GeomFromText('POINT(0 0)', 0)"));
            $table->spatialIndex('location');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
