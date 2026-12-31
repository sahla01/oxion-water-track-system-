<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(
            "ALTER TABLE payrolls MODIFY status ENUM('draft', 'approved', 'paid', 'cancelled', 'partial') NOT NULL DEFAULT 'draft'"
        );
    }

    public function down(): void
    {
        if (DB::table('payrolls')->where('status', 'partial')->exists()) {
            throw new RuntimeException('Cannot remove the partial payroll status while partial payroll records exist.');
        }

        DB::statement(
            "ALTER TABLE payrolls MODIFY status ENUM('draft', 'approved', 'paid', 'cancelled') NOT NULL DEFAULT 'draft'"
        );
    }
};
