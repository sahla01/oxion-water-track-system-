<?php

namespace App\Services;

use App\Models\Products;
use App\Models\StockAdjustment;
use App\Models\StockAdjustmentItem;
use App\Models\StockOriginal;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StockAdjustmentService
{
    public function generateNextNumber(): string
    {
        $existingNumbers = StockAdjustment::withTrashed()
            ->where('adjustment_number', 'like', 'ADJ-%')
            ->pluck('adjustment_number');

        $maxSeq = 1000;
        foreach ($existingNumbers as $num) {
            if (preg_match('/^ADJ-(\d+)$/', (string) $num, $matches)) {
                $maxSeq = max($maxSeq, (int) $matches[1]);
            }
        }

        do {
            $maxSeq++;
            $candidate = 'ADJ-' . $maxSeq;
        } while (StockAdjustment::withTrashed()->where('adjustment_number', $candidate)->exists());

        return $candidate;
    }

    /**
     * Fetch product system quantity and cost price derived from stock_originals.
     */
    public function getProductStockSnapshot(int $productId, ?int $excludeAdjustmentId = null): array
    {
        $product = Products::findOrFail($productId);

        $excludedOriginalIds = $excludeAdjustmentId
            ? StockAdjustmentItem::where('stock_adjustment_id', $excludeAdjustmentId)
                ->whereNotNull('stock_original_id')
                ->pluck('stock_original_id')
                ->all()
            : [];

        $baseQuery = StockOriginal::where('product_id', $productId)
            ->when(!empty($excludedOriginalIds), fn ($q) => $q->whereNotIn('id', $excludedOriginalIds));

        $balanceRow = (clone $baseQuery)
            ->selectRaw("COALESCE(SUM(CASE WHEN movement_type = 'in' THEN quantity ELSE -quantity END), 0) as balance")
            ->first();

        $latestInCost = (clone $baseQuery)
            ->where('movement_type', 'in')
            ->where('cost_price', '>', 0)
            ->orderByDesc('id')
            ->value('cost_price');

        $latestAnyCost = $latestInCost ?? (clone $baseQuery)
            ->where('cost_price', '>', 0)
            ->orderByDesc('id')
            ->value('cost_price');

        $costPrice = $latestAnyCost !== null ? (float) $latestAnyCost : (float) ($product->unit_price ?? 0);

        return [
            'product_id' => $product->id,
            'product_name' => $product->product_name,
            'product_code' => $product->product_code,
            'system_quantity' => round((float) ($balanceRow->balance ?? 0), 2),
            'cost_price' => round($costPrice, 4),
        ];
    }

    public function list(Request $request)
    {
        try {
            $query = StockAdjustment::with(['items.product:id,product_name,product_code,product_uom', 'creator:id,name']);

            if ($request->filled('search')) {
                $search = trim((string) $request->search);
                $query->where(function ($q) use ($search) {
                    $q->where('adjustment_number', 'like', "%{$search}%")
                        ->orWhere('reference_number', 'like', "%{$search}%")
                        ->orWhere('remarks', 'like', "%{$search}%")
                        ->orWhereHas('items.product', function ($p) use ($search) {
                            $p->where('product_name', 'like', "%{$search}%")
                                ->orWhere('product_code', 'like', "%{$search}%");
                        });
                });
            }

            if ($request->filled('adjustment_type') && in_array($request->adjustment_type, StockAdjustment::TYPES, true)) {
                $query->where('adjustment_type', $request->adjustment_type);
            }

            if ($request->filled('reason') && array_key_exists($request->reason, StockAdjustment::REASONS)) {
                $query->where('reason', $request->reason);
            }

            if ($request->filled('start_date')) {
                $query->whereDate('adjustment_date', '>=', $request->start_date);
            }

            if ($request->filled('end_date')) {
                $query->whereDate('adjustment_date', '<=', $request->end_date);
            }

            $allMatching = (clone $query)->with('items:id,stock_adjustment_id,difference_quantity,adjustment_value')->get();

            $increaseRecords = $allMatching->where('adjustment_type', 'increase');
            $decreaseRecords = $allMatching->where('adjustment_type', 'decrease');

            $increaseValue = (float) $increaseRecords->sum('total_value');
            $decreaseValue = (float) $decreaseRecords->sum('total_value');

            $summary = [
                'total_adjustments' => $allMatching->count(),
                'increase_count' => $increaseRecords->count(),
                'decrease_count' => $decreaseRecords->count(),
                'increase_value' => round($increaseValue, 2),
                'decrease_value' => round($decreaseValue, 2),
                'net_value' => round($increaseValue - $decreaseValue, 2),
            ];

            $perPage = (int) ($request->page_length ?: 15);
            $perPage = max(5, min($perPage, 100));

            $adjustments = $query->orderByDesc('adjustment_date')
                ->orderByDesc('id')
                ->paginate($perPage);

            return successResponse([
                'adjustments' => $adjustments->items(),
                'pagination' => generatePaginationData($adjustments),
                'summary' => $summary,
            ], 'Stock adjustments retrieved successfully.', 0, 200);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100, 500);
        }
    }

    public function show(int $id)
    {
        try {
            $adjustment = StockAdjustment::with([
                'items.product:id,product_name,product_code,product_uom',
                'creator:id,name',
            ])->findOrFail($id);

            return successResponse($adjustment, 'Stock adjustment retrieved successfully.', 0, 200);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100, 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $items = $this->parseItems($request);
            $userId = $this->resolveUserId($request);

            DB::beginTransaction();

            $attachmentPath = null;
            $attachmentName = null;
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $attachmentPath = $file->store('stock_adjustments', 'public');
                $attachmentName = $file->getClientOriginalName();
            }

            $adjustmentNumber = trim((string) $request->adjustment_number);
            if ($adjustmentNumber === '' || StockAdjustment::withTrashed()->where('adjustment_number', $adjustmentNumber)->exists()) {
                $adjustmentNumber = $this->generateNextNumber();
            }

            $adjustment = StockAdjustment::create([
                'adjustment_number' => $adjustmentNumber,
                'adjustment_date' => $request->adjustment_date,
                'adjustment_type' => $request->adjustment_type,
                'reason' => $request->reason,
                'reference_number' => $request->filled('reference_number') ? trim((string) $request->reference_number) : null,
                'attachment_path' => $attachmentPath,
                'attachment_name' => $attachmentName,
                'remarks' => $request->filled('remarks') ? trim((string) $request->remarks) : null,
                'total_value' => 0,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            $this->applyItemsAndStockChanges($adjustment, $items, $userId);

            DB::commit();

            return successResponse(
                $adjustment->load(['items.product:id,product_name,product_code,product_uom', 'creator:id,name']),
                'Stock adjustment created successfully.',
                0,
                200
            );
        } catch (Exception $e) {
            DB::rollBack();

            if (!empty($attachmentPath)) {
                Storage::disk('public')->delete($attachmentPath);
            }

            return errorResponse(null, $e->getMessage(), 100, 422);
        }
    }

    public function update(Request $request, int $id)
    {
        $newAttachmentPath = null;

        try {
            $items = $this->parseItems($request);
            $userId = $this->resolveUserId($request);

            DB::beginTransaction();

            $adjustment = StockAdjustment::with('items.stockOriginal')->findOrFail($id);
            $oldAttachmentPath = $adjustment->attachment_path;

            $attachmentPath = $oldAttachmentPath;
            $attachmentName = $adjustment->attachment_name;

            if ($request->boolean('remove_attachment')) {
                $attachmentPath = null;
                $attachmentName = null;
            }

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $newAttachmentPath = $file->store('stock_adjustments', 'public');
                $attachmentPath = $newAttachmentPath;
                $attachmentName = $file->getClientOriginalName();
            }

            $this->revertItemsStock($adjustment, $userId);

            $adjustment->update([
                'adjustment_date' => $request->adjustment_date,
                'adjustment_type' => $request->adjustment_type,
                'reason' => $request->reason,
                'reference_number' => $request->filled('reference_number') ? trim((string) $request->reference_number) : null,
                'attachment_path' => $attachmentPath,
                'attachment_name' => $attachmentName,
                'remarks' => $request->filled('remarks') ? trim((string) $request->remarks) : null,
                'total_value' => 0,
                'updated_by' => $userId,
            ]);

            $this->applyItemsAndStockChanges($adjustment, $items, $userId);

            DB::commit();

            if ($oldAttachmentPath && $oldAttachmentPath !== $attachmentPath) {
                Storage::disk('public')->delete($oldAttachmentPath);
            }

            return successResponse(
                $adjustment->load(['items.product:id,product_name,product_code,product_uom', 'creator:id,name']),
                'Stock adjustment updated successfully.',
                0,
                200
            );
        } catch (Exception $e) {
            DB::rollBack();

            if ($newAttachmentPath) {
                Storage::disk('public')->delete($newAttachmentPath);
            }

            return errorResponse(null, $e->getMessage(), 100, 422);
        }
    }

    public function destroy(Request $request, int $id)
    {
        try {
            $userId = $this->resolveUserId($request);

            DB::beginTransaction();

            $adjustment = StockAdjustment::with('items.stockOriginal')->findOrFail($id);
            $this->revertItemsStock($adjustment, $userId);

            $adjustment->deleted_by = $userId;
            $adjustment->save();
            $adjustment->delete();

            DB::commit();

            return successResponse(null, 'Stock adjustment deleted successfully.', 0, 200);
        } catch (Exception $e) {
            DB::rollBack();

            return errorResponse(null, $e->getMessage(), 100, 500);
        }
    }

    /**
     * Parse and validate the incoming items payload before altering database records.
     */
    private function parseItems(Request $request): array
    {
        $rawItems = $request->input('items');
        $items = is_string($rawItems) ? json_decode($rawItems, true) : $rawItems;

        if (!is_array($items) || count($items) === 0) {
            throw new Exception('Please add at least one item row.');
        }

        $seenProducts = [];
        $normalized = [];

        foreach ($items as $index => $row) {
            $rowNumber = $index + 1;
            $productId = isset($row['product_id']) ? (int) $row['product_id'] : 0;
            if ($productId <= 0) {
                throw new Exception("Row {$rowNumber}: Please select a product.");
            }
            if (in_array($productId, $seenProducts, true)) {
                throw new Exception("Duplicate product found at row {$rowNumber}. Combine quantities into one row.");
            }
            $seenProducts[] = $productId;

            if (!isset($row['physical_quantity']) || $row['physical_quantity'] === '' || !is_numeric($row['physical_quantity'])) {
                throw new Exception("Row {$rowNumber}: Physical quantity is required.");
            }
            $physicalQty = round((float) $row['physical_quantity'], 2);
            if ($physicalQty < 0) {
                throw new Exception("Row {$rowNumber}: Physical quantity cannot be negative.");
            }

            if (!isset($row['cost_price']) || $row['cost_price'] === '' || !is_numeric($row['cost_price'])) {
                throw new Exception("Row {$rowNumber}: Cost price is required.");
            }
            $costPrice = round((float) $row['cost_price'], 4);
            if ($costPrice < 0) {
                throw new Exception("Row {$rowNumber}: Cost price cannot be negative.");
            }

            $normalized[] = [
                'product_id' => $productId,
                'physical_quantity' => $physicalQty,
                'cost_price' => $costPrice,
            ];
        }

        return $normalized;
    }

    /**
     * Create stock_adjustment_items, corresponding stock_originals rows, and update product stock.
     */
    private function applyItemsAndStockChanges(StockAdjustment $adjustment, array $items, ?int $userId): void
    {
        $totalValue = 0;
        $movementType = $adjustment->adjustment_type === 'increase' ? 'in' : 'out';
        $stockReason = 'Stock Adjustment: ' . StockAdjustment::reasonLabel($adjustment->reason);
        $entryDate = Carbon::parse($adjustment->adjustment_date)->format('Y-m-d H:i:s');

        foreach ($items as $index => $row) {
            $rowNumber = $index + 1;
            $snapshot = $this->getProductStockSnapshot($row['product_id']);
            $systemQty = $snapshot['system_quantity'];
            $physicalQty = $row['physical_quantity'];
            $costPrice = $row['cost_price'];

            if ($adjustment->adjustment_type === 'increase') {
                $diffQty = round($physicalQty - $systemQty, 2);
                if ($diffQty <= 0) {
                    throw new Exception(
                        "Row {$rowNumber} ({$snapshot['product_name']}): For an increase adjustment, physical quantity must be greater than system quantity ({$systemQty})."
                    );
                }
            } else {
                $diffQty = round($systemQty - $physicalQty, 2);
                if ($diffQty <= 0) {
                    throw new Exception(
                        "Row {$rowNumber} ({$snapshot['product_name']}): For a decrease adjustment, physical quantity must be less than system quantity ({$systemQty})."
                    );
                }
            }

            $adjustmentValue = round($costPrice * $diffQty, 4);

            $stockOriginal = StockOriginal::create([
                'ref_id' => (string) $adjustment->id,
                'ref_no' => $adjustment->adjustment_number,
                'product_id' => $row['product_id'],
                'quantity' => $diffQty,
                'cost_price' => $costPrice,
                'movement_type' => $movementType,
                'reason' => $stockReason,
                'date' => $entryDate,
                'created_by' => $userId,
            ]);

            $product = Products::findOrFail($row['product_id']);
            $delta = $movementType === 'in' ? $diffQty : -$diffQty;
            $product->total_stock = max(0, round((float) $product->total_stock + $delta, 2));
            if ($userId) {
                $product->updated_by = $userId;
            }
            $product->save();

            StockAdjustmentItem::create([
                'stock_adjustment_id' => $adjustment->id,
                'product_id' => $row['product_id'],
                'system_quantity' => $systemQty,
                'physical_quantity' => $physicalQty,
                'difference_quantity' => $diffQty,
                'cost_price' => $costPrice,
                'adjustment_value' => $adjustmentValue,
                'stock_original_id' => $stockOriginal->id,
            ]);

            $totalValue += $adjustmentValue;
        }

        $adjustment->total_value = round($totalValue, 4);
        $adjustment->save();
    }

    /**
     * Reverse existing stock_originals and products.total_stock effects before edit or delete.
     */
    private function revertItemsStock(StockAdjustment $adjustment, ?int $userId): void
    {
        foreach ($adjustment->items as $item) {
            if ($item->stockOriginal) {
                $stockOriginal = $item->stockOriginal;
                $product = Products::find($item->product_id);

                if ($product) {
                    $delta = $stockOriginal->movement_type === 'in'
                        ? -(float) $stockOriginal->quantity
                        : (float) $stockOriginal->quantity;

                    $product->total_stock = max(0, round((float) $product->total_stock + $delta, 2));
                    if ($userId) {
                        $product->updated_by = $userId;
                    }
                    $product->save();
                }

                if ($userId) {
                    $stockOriginal->deleted_by = $userId;
                    $stockOriginal->save();
                }
                $stockOriginal->delete();
            }

            $item->delete();
        }
    }

    private function resolveUserId(Request $request): ?int
    {
        $candidate = Auth::id() ?? ($request->filled('user_id') ? (int) $request->user_id : null);
        if (!$candidate) {
            return null;
        }

        return User::whereKey($candidate)->exists() ? $candidate : null;
    }
}
