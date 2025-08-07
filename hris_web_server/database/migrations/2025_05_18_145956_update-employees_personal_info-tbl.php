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
            $table->foreignId('e_signature_id')->nullable()->after('email_address')->constrained('media_contents')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees_personal_info', function (Blueprint $table) {
            $table->dropForeign(['e_signature_id']);
            $table->dropColumn('e_signature_id');
        });
    }
};
