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
            $table->foreignId('file_attachment_id')->nullable()->after('application_status')->constrained('media_contents')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees_leave_requests', function (Blueprint $table) {
            $table->dropForeign(['file_attachment_id']);
            $table->dropColumn('file_attachment_id');
        });
    }
};
