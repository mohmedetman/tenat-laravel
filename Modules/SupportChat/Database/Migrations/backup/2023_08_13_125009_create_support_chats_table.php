<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $usersTable = (new (\Modules\Chat\Helpers\ChatHelper::userModel()))->getTable();

        Schema::create('support_chat_messages', function (Blueprint $table) use ($usersTable) {
            $table->uuid('id')->primary();
            $table->foreignId('from_user_id')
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
        Schema::dropIfExists('support_chats');
    }
};
