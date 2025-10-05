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

        Schema::table('messages', function (Blueprint $table) use ($usersTable) {
            $table->foreignId('message_deleted_by')
                ->nullable()
                ->constrained($usersTable)
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('messages', function (Blueprint $table) {});
    }
};
