<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchasePayment extends Model
{
    use HasFactory, SoftDeletes;


    protected $casts = [
    'payment_date' => 'datetime',
];

    protected $guarded = [];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'purchase_id');
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class, 'journal_entry_id');
    }

    /**
     * Determine whether this payment's accounting voucher is still awaiting app approval.
     */
    public function isApprovalWaiting(): bool
    {
        if (strtolower((string) ($this->payment_mode ?? '')) === 'credit') {
            return false;
        }

        if (empty($this->journal_entry_id)) {
            return false;
        }

        $journalEntry = $this->relationLoaded('journalEntry')
            ? $this->journalEntry
            : $this->journalEntry()->with('vouchers')->first();

        if (!$journalEntry) {
            return false;
        }

        $voucher = $journalEntry->relationLoaded('vouchers')
            ? $journalEntry->vouchers
            : $journalEntry->vouchers()->first();

        if ($voucher) {
            return $voucher->voucher_status === 'pending' && $journalEntry->status !== 'posted';
        }

        return $journalEntry->status === 'draft';
    }
   
}
