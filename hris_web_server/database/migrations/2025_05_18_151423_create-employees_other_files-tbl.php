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
        Schema::create('employees_other_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees_personal_info')->onDelete('cascade');
            $table->foreignId('media_id')->constrained('media_contents')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees_other_files');
    }
};
