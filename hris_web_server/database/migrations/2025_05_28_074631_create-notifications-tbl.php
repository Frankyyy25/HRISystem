<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('target_user_id')->nullable()->comment('if null then, general notifications')->constrained('users')->onDelete('cascade');
            $table->string('title', 255)->nullable();
            $table->string('body', 255)->nullable();
            $table->tinyInteger('type')->comment('read constants file for notification types');
            $table->tinyInteger('read_flg')->default(NOTIF_READ_FLG_NOT_READ)->comment('0 = unread, 1 = read');
            $table->tinyInteger('delete_flg')->default(NOT_DELETED)->comment('0 = not deleted, 1 = deleted');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
