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
        Schema::create('employees_work_exp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees_personal_info')->onDelete('cascade');
            $table->date('inclusive_date_from');
            $table->date('inclusive_date_to');
            $table->string('position_title');
            $table->string('department');
            $table->string('monthly_salary');
            $table->string('salary')->nullable();
            $table->string('status_of_appointment');
            $table->boolean('govt_service')->comment('1 = Gov’t service, 0 = Not');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees_work_exp');
    }
};
