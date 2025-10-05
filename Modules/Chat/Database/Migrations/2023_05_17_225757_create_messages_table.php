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

        TenantHelper::runSchema('both', 'messages', function (Blueprint $table) use ($usersTable) {
            $table->id();
            $table
                ->foreignId('from_user_id')
                ->nullable()
                ->constrained($usersTable)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('to_user_id')
                ->nullable()
                ->constrained($usersTable)
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->longText('body')->nullable();
            $table->boolean('seen')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('messages');
    }
};
