<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdvanceSalary extends Model

{
    use SoftDeletes;

    protected $fillable = [

        'employee_id',
        'user_id', // For salesman/salesexecutive users

        'amount',
        'date',
        'is_adjusted',
        'remarks',
        'payment_mode',
        'journal_entry_id',
        'status',
    ];


    protected function casts(): array
    {
        return [
            'advance_salary' => 'decimal:2',
            'advance_date' => 'date',
          


        ];
    }
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user (salesman/salesexecutive)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the staff member (returns user if user_id exists, otherwise employee's user)
     */
    public function getStaffAttribute()
    {
        if ($this->user_id) {
            return $this->user;
        }
        return $this->employee?->user;
    }

    /**
     * Get the creator
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the approver
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class, 'journal_entry_id');
    }

    public function referenceJournalEntry()
    {
        return $this->hasOne(JournalEntry::class, 'reference_id')
            ->where('reference_type', self::class)
            ->latestOfMany();
    }

    /**
     * Resolve effective approval status from the linked voucher/journal entry and stored status.
     */
    public function resolveStatus(): string
    {
        // Prefer the explicit link; reference-based lookup can match an older duplicate entry.
        $journalEntry = $this->relationLoaded('journalEntry')
            ? $this->journalEntry
            : (!empty($this->journal_entry_id) ? $this->journalEntry : null);
        if (!$journalEntry) {
            $journalEntry = $this->referenceJournalEntry;
        }

        $voucher = $journalEntry?->vouchers;

        if (
            ($voucher && $voucher->voucher_status === 'rejected') ||
            ($journalEntry && $journalEntry->status === 'reversed')
        ) {
            return 'rejected';
        }

        if ($journalEntry && $journalEntry->status === 'posted') {
            return 'approved';
        }

        if ($journalEntry && $journalEntry->status === 'draft') {
            return 'pending';
        }

        if (($this->attributes['status'] ?? null) === 'rejected') {
            return 'rejected';
        }

        return $this->attributes['status'] ?? 'approved';
    }

    
}
