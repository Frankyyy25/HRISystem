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
        Schema::table('employees_leave_requests', function (Blueprint $table) {
            $table->foreignId('hr_approver_id')->nullable()->after('employee_id')->constrained('users')->onDelete('set null')->comment('HR who managed this leave request');
            $table->foreignId('dept_head_approver_id')->nullable()->after('hr_approver_id')->constrained('users')->onDelete('set null')->comment('Department Head who managed this leave request');
            $table->foreignId('city_admin_approver_id')->nullable()->after('dept_head_approver_id')->constrained('users')->onDelete('set null')->comment('City Admin or Mayor who managed this leave request');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees_leave_requests', function (Blueprint $table) {
            $table->dropForeign(['hr_approver_id']);
            $table->dropColumn('hr_approver_id');
            $table->dropForeign(['dept_head_approver_id']);
            $table->dropColumn('dept_head_approver_id');
            $table->dropForeign(['city_admin_approver_id']);
            $table->dropColumn('city_admin_approver_id');
        });
    }
};
