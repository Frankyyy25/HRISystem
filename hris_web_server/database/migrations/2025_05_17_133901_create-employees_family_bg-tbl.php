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
        Schema::create('employees_family_bg', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees_personal_info')->onDelete('cascade');
            $table->string('spouse_surname')->nullable();
            $table->string('spouse_name_extension')->nullable();
            $table->string('spouse_first_name')->nullable();
            $table->string('spouse_middle_name')->nullable();
            $table->string('spouse_occupation')->nullable();
            $table->string('spouse_employer_business_name')->nullable();
            $table->string('spouse_business_address')->nullable();
            $table->string('spouse_telephone_no')->nullable();
            $table->string('fathers_surname');
            $table->string('fathers_name_extension')->nullable();
            $table->string('fathers_first_name');
            $table->string('fathers_middle_name')->nullable();
            $table->string('mothers_surname');
            $table->string('mothers_name_extension')->nullable();
            $table->string('mothers_first_name');
            $table->string('mothers_middle_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees_family_bg');
    }
};
