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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees_personal_info')->onDelete('cascade');
            $table->string('email', 150)->unique();
            $table->string('password', 255);
            $table->smallInteger('account_type')->default(ACCOUNT_TYPE_USER)->comment('1: regular user, 2: admin, 3: Head Admin');
            $table->smallInteger('account_status')->default(ACCOUNT_STATUS_ACTIVE)->comment('0: Inactive, 1: Active');
            $table->smallInteger('is_deleted')->default(NOT_DELETED)->comment('0: Not deleted, 1: Deleted');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
