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
        Schema::create('media_contents', function (Blueprint $table) {
            $table->id();
            $table->string('url', 255)->nullable();
            $table->string('file_name', 255);
            $table->string('key_name', 125)->nullable()->comment('for s3 bucket');
            $table->string('file_key', 125)->nullable()->comment('for s3 bucket');
            $table->string('org_name', 120)->nullable();
            $table->string('org_type', 120)->nullable();
            $table->string('org_size', 120)->nullable();
            $table->string('file_ext', 10)->nullable();
            $table->string('width', 120)->nullable();
            $table->string('height', 120)->nullable();
            $table->smallInteger('delete_flg')->default(0)->comment('0: not deleted, 1: deleted');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media_contents');
    }
};
