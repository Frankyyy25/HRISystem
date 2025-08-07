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
        Schema::table('employees_personal_info', function (Blueprint $table) {
            $table->string('position', 150)->nullable()->after('e_signature_id');
            $table->string('department', 150)->nullable()->after('position');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees_personal_info', function (Blueprint $table) {
            $table->dropColumn(['position', 'department']);
        });
    }
};
