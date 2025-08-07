<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\ConstantsEnums;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('employees_leave_requests', function (Blueprint $table) {
            $table->tinyInteger('with_pay_flg')->default(ConstantsEnums::LEAVE_WITHOUT_PAY_FLG->asInt())
                ->comment('0 = with pay, 1 = without pay')->after('application_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees_leave_requests', function (Blueprint $table) {
            $table->dropColumn('with_pay_flg');
        });
    }
};
