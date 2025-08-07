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
        Schema::create('employees_educ_bg', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees_personal_info')->onDelete('cascade');
            $table->string('name_of_school');
            $table->string('course')->nullable();
            $table->date('period_of_attendance_from')->nullable();
            $table->date('period_of_attendance_to')->nullable();
            $table->string('highest_level_units_earned')->nullable();
            $table->string('year_graduated')->nullable();
            $table->string('scholarship_award')->nullable();
            $table->tinyInteger('education_type')->comment('1 = Elementary, 2 = Secondary, 3 = Vocational, 4 = College, 5 = Graduate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees_educ_bg');
    }
};
