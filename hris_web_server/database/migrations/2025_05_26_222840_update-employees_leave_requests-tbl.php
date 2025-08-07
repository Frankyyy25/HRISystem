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
            $table->tinyInteger('application_status')->comment('1 = for hr approval, 2 = for dept. head approval, 3 = for city admin/mayor approval, 4 = approved, 5 = declined')->change();
            $table->tinyInteger('decline_type')->nullable()->comment('1 = hr, 2 = dept. head, 3 = city admin/mayor')->after('application_status');
            $table->string('decline_reason')->nullable()->after('decline_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees_leave_requests', function (Blueprint $table) {
            $table->tinyInteger('application_status')->comment('1 = for hr approval, 2 = for dept. head approval, 3 = for city admin/mayor approval')->change();
            $table->dropColumn('decline_type');
            $table->dropColumn('decline_reason');
        });
    }
};
