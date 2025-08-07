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
            $table->tinyInteger('citizenship')->after('citizenship_country')->comment('1 = filipino, 2 = dual, 3 = by birth, 4 = by naturalization');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees_personal_info', function (Blueprint $table) {
            $table->dropColumn('citizenship');
        });
    }
};
