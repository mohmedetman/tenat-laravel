<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Chat\Helpers\ChatHelper;
use Modules\Tenant\Helpers\TenantHelper;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $usersTable = (new (ChatHelper::userModel()))->getTable();

        // TenantHelper::runSchema('both', $usersTable, function (Blueprint $table) {
            // $table->timestamp('last_time_active')->nullable();
        // });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table( (new (ChatHelper::userModel()))->getTable(), function (Blueprint $table) {});
    }
};
