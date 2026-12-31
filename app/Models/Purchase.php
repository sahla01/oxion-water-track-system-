<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Purchase extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = [];

    public function supplier()
    {
        return $this->hasOne(Supplier::class, 'id', 'supplier_id');
    }
    public function purchaseItem()
    {
        return $this->hasMany(PurchaseItem::class, 'purchase_id')->whereNull('deleted_at');
    }
    public function purchasePayment()
    {
        return $this->hasMany(PurchasePayment::class, 'purchase_id')->whereNull('deleted_at')->where('payment_mode','!=','credit');
    }
    public function purchaseReturns()
    {
        return $this->hasMany(PurchaseReturn::class, 'purchase_id');
    }

    /**
     * Filter purchases by payment completeness (non_paid, partial_paid, full_paid).
     */
    public function scopeFilterPaidStatus($query, ?string $paidStatus)
    {
        return match ($paidStatus) {
            'non_paid' => $query->whereRaw('COALESCE(payment_total, 0) <= 0'),
            'full_paid' => $query->whereRaw(
                'COALESCE(payment_total, 0) > 0 AND (COALESCE(payment_total, 0) >= COALESCE(total, 0) - 0.009 OR COALESCE(balance_amount, 0) <= 0.009)'
            ),
            'partial_paid' => $query->whereRaw(
                'COALESCE(payment_total, 0) > 0 AND COALESCE(payment_total, 0) < COALESCE(total, 0) - 0.009 AND COALESCE(balance_amount, 0) > 0.009'
            ),
            default => $query,
        };
    }

    public static function paidStatusLabel(?string $paidStatus): string
    {
        return match ($paidStatus) {
            'non_paid' => 'Non Paid',
            'partial_paid' => 'Partial Paid',
            'full_paid' => 'Full Paid',
            default => 'All',
        };
    }
}
