<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Indexes for the columns the admin lists, reports and accounting screens
 * filter, join and sort on. Picked from profiling the real endpoints
 * (order list, sales/order/due/payment reports, stock report, vouchers,
 * income statement, trial balance). Each index is skipped if it already exists.
 */
return new class extends Migration
{
    private array $indexes = [
        'orders' => [
            ['customer_id'],
            ['is_outside', 'order_status', 'delivered_date'],
            ['is_outside', 'order_date'],
            ['delivered_date'],
            ['order_date'],
            ['created_at'],
            ['payment_status'],
            ['order_type', 'invoice_type', 'created_at'],
            ['delivered_by'],
            ['order_by'],
        ],
        'order_items' => [
            ['order_id'],
            ['product_id'],
        ],
        'order_payments' => [
            ['order_id'],
            ['customer_id'],
            ['user_id', 'created_at'],
            ['collected_by'],
            ['payment_date'],
            ['created_at'],
            ['type'],
        ],
        'delivered_orders' => [
            ['order_id'],
        ],
        'credit_payments' => [
            ['order_id'],
            ['customer_id'],
            ['date'],
        ],
        'customers' => [
            ['user_id'],
            ['account_id'],
            ['employee_id'],
            ['is_outside'],
        ],
        'vouchers' => [
            ['voucher_date', 'voucher_type'],
            ['voucher_type'],
            ['reference_id'],
        ],
        'voucher_entries' => [
            ['account_id'],
        ],
        'journal_entries' => [
            ['entry_date'],
        ],
        'stock_movements' => [
            ['product_id', 'id'],
            ['ref_id'],
            ['date'],
        ],
        'stock_originals' => [
            ['product_id', 'id'],
            ['ref_id'],
        ],
        'commission_histories' => [
            ['date'],
            ['order_id'],
            ['user_id'],
            ['product_id'],
            ['commision_master_id'],
        ],
        'purchase_payments' => [
            ['purchase_id'],
        ],
        'purchase_items' => [
            ['purchase_id'],
            ['product_id'],
        ],
        'vehicle_load_stocks' => [
            ['user_id'],
            ['vehicle_id'],
        ],
        'vehicle_load_item_details' => [
            ['vehicle_load_id'],
            ['product_id'],
        ],
        'vehicle_load_stock_items' => [
            ['vehicle_load_stock_id'],
            ['product_id'],
        ],
        'assigned_special_prices' => [
            ['customer_id', 'product_id'],
        ],
    ];

    private function name(string $table, array $cols): string
    {
        return 'perf_' . $table . '_' . implode('_', $cols) . '_idx';
    }

    private function covered(string $table, array $cols): bool
    {
        // Skip when an existing index (any name) already starts with these columns.
        foreach (Schema::getIndexes($table) as $idx) {
            if (array_slice($idx['columns'], 0, count($cols)) === $cols) {
                return true;
            }
        }
        return false;
    }

    public function up(): void
    {
        foreach ($this->indexes as $table => $list) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach ($list as $cols) {
                if (!Schema::hasColumns($table, $cols) || $this->covered($table, $cols)) {
                    continue;
                }
                Schema::table($table, function (Blueprint $t) use ($table, $cols) {
                    $t->index($cols, $this->name($table, $cols));
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $table => $list) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            foreach ($list as $cols) {
                $name = $this->name($table, $cols);
                if (Schema::hasIndex($table, $name)) {
                    Schema::table($table, fn (Blueprint $t) => $t->dropIndex($name));
                }
            }
        }
    }
};
