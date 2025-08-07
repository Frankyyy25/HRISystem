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
        Schema::create('employees_civil_service', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees_personal_info')->onDelete('cascade');
            $table->string('career_service');
            $table->string('rating')->nullable();
            $table->date('date_of_exam')->nullable();
            $table->string('place_of_exam')->nullable();
            $table->string('license_no')->nullable();
            $table->date('license_date_of_validity')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees_civil_service');
    }
};
