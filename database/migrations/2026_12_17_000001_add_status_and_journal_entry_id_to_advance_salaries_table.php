<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('advance_salaries', function (Blueprint $table) {
            if (!Schema::hasColumn('advance_salaries', 'journal_entry_id')) {
                $table->unsignedBigInteger('journal_entry_id')->nullable()->after('payment_mode');
            }
            if (!Schema::hasColumn('advance_salaries', 'status')) {
                $table->enum('status', ['pending', 'approved', 'rejected'])
                    ->default('pending')
                    ->after('journal_entry_id');
            }
        });

        // Backfill existing records from their linked journal entries and vouchers
        $advances = DB::table('advance_salaries')->select('id')->get();
        foreach ($advances as $advance) {
            $journalEntry = DB::table('journal_entries')
                ->where('reference_type', 'App\\Models\\AdvanceSalary')
                ->where('reference_id', $advance->id)
                ->orderByDesc('id')
                ->first();

            if (!$journalEntry) {
                DB::table('advance_salaries')
                    ->where('id', $advance->id)
                    ->update(['status' => 'approved']);
                continue;
            }

            $voucher = DB::table('vouchers')
                ->where('journal_entry_id', $journalEntry->id)
                ->first();

            $status = 'pending';
            if (($voucher && $voucher->voucher_status === 'rejected') || $journalEntry->status === 'reversed') {
                $status = 'rejected';
            } elseif ($journalEntry->status === 'posted') {
                $status = 'approved';
            }

            DB::table('advance_salaries')
                ->where('id', $advance->id)
                ->update([
                    'journal_entry_id' => $journalEntry->id,
                    'status' => $status,
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('advance_salaries', function (Blueprint $table) {
            if (Schema::hasColumn('advance_salaries', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('advance_salaries', 'journal_entry_id')) {
                $table->dropColumn('journal_entry_id');
            }
        });
    }
};
