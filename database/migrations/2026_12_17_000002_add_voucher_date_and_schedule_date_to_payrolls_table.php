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
        Schema::table('payrolls', function (Blueprint $table) {
            if (!Schema::hasColumn('payrolls', 'voucher_date')) {
                $table->date('voucher_date')->nullable()->after('payment_date');
            }
            if (!Schema::hasColumn('payrolls', 'schedule_date')) {
                $table->date('schedule_date')->nullable()->after('voucher_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payrolls', function (Blueprint $table) {
            if (Schema::hasColumn('payrolls', 'schedule_date')) {
                $table->dropColumn('schedule_date');
            }
            if (Schema::hasColumn('payrolls', 'voucher_date')) {
                $table->dropColumn('voucher_date');
            }
        });
    }
};
