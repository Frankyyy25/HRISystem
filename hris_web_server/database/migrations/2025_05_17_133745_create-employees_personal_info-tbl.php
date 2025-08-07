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
        Schema::create('employees_personal_info', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('surname');
            $table->string('name_extension')->nullable();
            $table->date('date_of_birth');
            $table->string('place_of_birth');
            $table->tinyInteger('sex')->comment('1 = Male, 2 = Female');
            $table->tinyInteger('civil_status')->comment('1 = Single, 2 = Married, 3 = Widowed, 4 = Separated, 5 = Others');
            $table->string('height');
            $table->string('weight');
            $table->string('blood_type');
            $table->string('gsis_id_no')->nullable();
            $table->string('pag_ibig_id_no')->nullable();
            $table->string('philhealth_no')->nullable();
            $table->string('sss_no')->nullable();
            $table->string('tin_no')->nullable();
            $table->string('agency_employee_no')->nullable();
            $table->string('citizenship_country');
            $table->string('residential_address');
            $table->string('residential_address_zip_code');
            $table->string('permanent_address');
            $table->string('permanent_address_zip_code');
            $table->string('telephone_no')->nullable();
            $table->string('mobile_no');
            $table->string('email_address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees_personal_info');
    }
};
