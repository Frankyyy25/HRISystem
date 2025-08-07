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
        Schema::create('employees_leave_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees_personal_info')->onDelete('cascade');
            $table->tinyInteger('commutation')->comment('1 = requested, 2 = not requested')->default(EMP_COMMUTATION_TYPE_NOT_REQUESTED);
            $table->tinyInteger('leave_type')->comment('1 = Vacation Leave, 2 = Mandatory/Forced Leave, 3 = Sick Leave, 4 = Maternity Leave, 5 = Paternity Leave, 6 = Special Privilege Leave, 7 = Solo Parent Leave, 8 = Study Leave, 9 = 10-Day VAWC Leave, 10 = Rehabilitation Privilege, 11 = Special Leave Benefits for Women, 12 = Special Emergency (Calamity) Leave, 13 = Adoption Leave, 14 = Others');
            $table->tinyInteger('leave_details_type')->comment('1 = Within the Philippines, 2 = Abroad, 3 = In Hospital, 4 = Out Patient, 5 = Completion of Masters Degree, 6 = BAR/Board Examination Review, 7 = Monetization of Leave Credits, 8 = Terminal Leave');
            $table->string('leave_details_specify')->nullable();
            $table->date('from_date');
            $table->date('to_date');
            $table->tinyInteger('application_status')->comment('1 = for hr approval, 2 = for dept. head approval, 3 = for city admin/mayor approval')->default(EMP_LEAVE_STATUS_PENDING_HR);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees_leave_requests');
    }
};
