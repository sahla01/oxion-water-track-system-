<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockAdjustment extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPES = ['increase', 'decrease'];

    public const REASONS = [
        'physical_stock_difference' => 'Physical Stock Difference',
        'damaged_stock' => 'Damaged Stock',
        'expired_stock' => 'Expired Stock',
        'opening_stock_correction' => 'Opening Stock Correction',
        'other' => 'Other',
    ];

    protected $guarded = [];

    protected $appends = ['reason_label', 'attachment_url'];

    protected function casts(): array
    {
        return [
            'adjustment_date' => 'date:Y-m-d',
            'total_value' => 'decimal:4',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockAdjustmentItem::class, 'stock_adjustment_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function reasonLabel(?string $reason): string
    {
        return self::REASONS[$reason] ?? ($reason ? ucwords(str_replace('_', ' ', $reason)) : '—');
    }

    public function getReasonLabelAttribute(): string
    {
        return self::reasonLabel($this->reason);
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        if (empty($this->attachment_path) || empty($this->id)) {
            return null;
        }

        return url('/admin/stock-adjustment/attachment/' . $this->id);
    }
}
