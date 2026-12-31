<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\StockAdjustment;
use App\Services\StockAdjustmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StockAdjustmentController extends Controller
{
    protected StockAdjustmentService $stockAdjustmentService;

    public function __construct(StockAdjustmentService $stockAdjustmentService)
    {
        $this->stockAdjustmentService = $stockAdjustmentService;
    }

    public function index()
    {
        return view('admin.pages.stock_adjustment.index');
    }

    public function nextNumber()
    {
        return successResponse([
            'adjustment_number' => $this->stockAdjustmentService->generateNextNumber(),
        ], 'Next adjustment number retrieved successfully.', 0, 200);
    }

    public function productStockInfo(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'exclude_adjustment_id' => 'nullable|integer|exists:stock_adjustments,id',
        ]);

        $snapshot = $this->stockAdjustmentService->getProductStockSnapshot(
            (int) $request->product_id,
            $request->filled('exclude_adjustment_id') ? (int) $request->exclude_adjustment_id : null
        );

        return successResponse($snapshot, 'Product stock details retrieved successfully.', 0, 200);
    }

    public function list(Request $request)
    {
        return $this->stockAdjustmentService->list($request);
    }

    public function show($id)
    {
        return $this->stockAdjustmentService->show((int) $id);
    }

    public function store(Request $request)
    {
        $this->validateAdjustmentRequest($request);

        return $this->stockAdjustmentService->store($request);
    }

    public function update(Request $request, $id)
    {
        $this->validateAdjustmentRequest($request);

        return $this->stockAdjustmentService->update($request, (int) $id);
    }

    public function destroy(Request $request, $id)
    {
        return $this->stockAdjustmentService->destroy($request, (int) $id);
    }

    public function attachment($id)
    {
        $adjustment = StockAdjustment::findOrFail($id);

        if (!$adjustment->attachment_path || !Storage::disk('public')->exists($adjustment->attachment_path)) {
            abort(404, 'Attachment not found.');
        }

        return Storage::disk('public')->response(
            $adjustment->attachment_path,
            $adjustment->attachment_name ?: basename($adjustment->attachment_path)
        );
    }

    private function validateAdjustmentRequest(Request $request): void
    {
        $request->validate([
            'adjustment_number' => 'nullable|string|max:100',
            'adjustment_date' => 'required|date',
            'adjustment_type' => ['required', Rule::in(StockAdjustment::TYPES)],
            'reason' => ['required', Rule::in(array_keys(StockAdjustment::REASONS))],
            'reference_number' => 'nullable|string|max:150',
            'remarks' => 'nullable|string|max:2000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,xls,xlsx,csv,txt|max:5120',
            'items' => 'required',
        ]);
    }
}
