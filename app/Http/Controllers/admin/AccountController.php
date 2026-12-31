<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAccountRequest;
use App\Models\Account;
use App\Models\AccountType;
use App\Models\AutoIncrementMaster;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    /**
     * Display a listing of accounts.
     */
    public function index()
    {
        return view('admin.pages.accounts_master.accounts');
    }

    /**
     * Store a newly created account.
     */
    public function store(Request $request)
    {

        $request->validate([

            'name' => 'required',
            'account_type_id' => 'required',
            'status' => 'required|boolean',

        ]);

        DB::beginTransaction();
        try {

            // if ($request->reference_type) {
            //     if ($request->reference_type == 'customer') {
            //         $next = AutoIncrementMaster::where('auto_code', 'AI_CUSTOMER_LEDGER_CODE')->first();

            //         $nextCode = 'C' . $next->auto_increment_general_value;
            //     } else if ($request->reference_type == 'employee' || $request->reference_type == 'commission' || $request->reference_type == 'advance') {

            //         $next = AutoIncrementMaster::where('auto_code', 'AI_EMPLOYEE_LEDGER_CODE')->first();
            //         $nextCode = 'E' . $next->auto_increment_general_value;
            //     } else if ($request->reference_type == 'supplier') {
            //         $next = AutoIncrementMaster::where('auto_code', 'AI_SUPPLIER_LEDGER_CODE')->first();

            //         $nextCode = 'S' . $next->auto_increment_general_value;
            //     }
            // } else {
            $next = AutoIncrementMaster::where('auto_code', 'AI_LEDGER_CODE')->first();

            $nextCode = 'A' . $next->auto_increment_general_value;
            // }
            $next->auto_increment_general_value = $next->auto_increment_general_value + 1;
            $next->save();

            // if ($request->parent_id) {
            //     $firstAccount = Account::where('id', $request->parent_id)->withTrashed()->orderBy('id', 'desc')->first();

            //     $lastChildAccount = Account::where('parent_id', $request->parent_id)->withTrashed()->orderBy('id', 'desc')->first();
            //     dd($lastChildAccount);
            //     if ($lastChildAccount) {
            //         $nextId = $lastChildAccount->code + 1;
            //     } else {
            //         $nextId = $firstAccount->code + 1;
            //     }

            //     // $nextId = $lastAccount->code + 1;

            // } else {
            //     $lastAccount = Account::where('parent_id', NULL)->withTrashed()->orderBy('id', 'desc')->first();
            //     $nextId = $lastAccount->code + 1000;
            // }

            $account = Account::create([
                'code' => $nextCode,
                'name' => $request->name,
                'account_type_id' => $request->account_type_id,
                'parent_id' => $request->parent_id,
                'description' => $request->description,
                'reference_type' => $request->reference_type,
                'reference_id' => $request->reference_id,
                'created_by' => Auth::id(),
                'is_system' => false,
                'is_active' => $request->status === null ? 1 : (int) $request->status,
            ]);



            DB::commit();
            return successResponse($account, 'Account created successfully', 0, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return errorResponse(null, $e->getMessage(), 500);
        }
    }
    public function genarateAccountCode()
    {
        $auto_emp_code = AutoIncrementMaster::where('auto_code', 'AI_EMPLOYEE_CODE')->first();
        $currentValue = $auto_emp_code->auto_increment_general_value;
        $auto_emp_code->auto_increment_general_value = $currentValue + 1;
        $auto_emp_code->save();

        return $auto_emp_code->auto_prefix . $currentValue;
    }
    /**
     * Display the specified account.
     */
    public function show(Request $request)
    {
        $accounts = Account::with(['accountType', 'parent'])
            ->withCount(['children', 'journalEntryLines', 'voucher']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $accounts->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhereHas('accountType', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('parent', function ($q3) use ($search) {
                        $q3->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Ledger filter: "general" = accounts not linked to a customer/employee/supplier
        if ($request->filled('ledger')) {
            if ($request->ledger === 'general') {
                $accounts->whereNull('reference_type');
            } else {
                $accounts->where('reference_type', $request->ledger);
            }
        }

        // Parent Account Filter
        if ($request->filled('parent_account')) {
            $accounts->where('parent_id', $request->parent_account);
        }

        // Status Filter
        if ($request->status !== null && $request->status !== '') {
            $accounts->where('is_active', $request->status);
        }

        // Counts for the type tabs / stat cards (all filters except the type itself)
        $base = (clone $accounts)->setEagerLoads([]);
        $base->getQuery()->columns = null;
        $byType = (clone $base)->select('account_type_id', DB::raw('COUNT(*) as total'))
            ->groupBy('account_type_id')
            ->pluck('total', 'account_type_id');
        $totals = (clone $base)->select(
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active'),
            DB::raw('SUM(CASE WHEN is_system = 1 THEN 1 ELSE 0 END) as system_count'),
            DB::raw('SUM(CASE WHEN reference_type IS NOT NULL THEN 1 ELSE 0 END) as linked')
        )->first();

        // Account Type Filter
        if ($request->filled('account_type')) {
            $accounts->where('account_type_id', $request->account_type);
        }

        $perPage = (int) ($request->page_length ?: config('settings.pagination.perpage.admin'));
        $perPage = max(5, min($perPage, 100));

        $accounts = $accounts
            ->orderBy('code', 'ASC')
            ->paginate($perPage);

        // Calculate current balance
        $collection = $accounts->getCollection()->transform(function ($acc) {
            $acc->current_balance = $acc->getCurrentBalance();
            $acc->reference_name = $acc->reference_name;
            $acc->has_transactions = $acc->journal_entry_lines_count > 0 || $acc->voucher_count > 0;

            return $acc;
        });

        // Balance Filter
        if ($request->filled('balance_from') || $request->filled('balance_to')) {

            $from = $request->balance_from;
            $to = $request->balance_to;

            $collection = $collection->filter(function ($acc) use ($from, $to) {

                if ($from !== null && $from !== '' && $acc->current_balance < $from) {
                    return false;
                }

                if ($to !== null && $to !== '' && $acc->current_balance > $to) {
                    return false;
                }

                return true;
            })->values();
        }

        $accounts->setCollection($collection);

        return response()->json([
            'success' => true,
            'data' => $accounts->items(),
            'pagination' => generatePaginationData($accounts),
            'summary' => [
                'total' => (int) ($totals->total ?? 0),
                'active' => (int) ($totals->active ?? 0),
                'system' => (int) ($totals->system_count ?? 0),
                'linked' => (int) ($totals->linked ?? 0),
                'by_type' => $byType,
            ],
        ]);
    }

    /**
     * Update the specified account.
     */
    // public function update(StoreAccountRequest $request, Account $account): JsonResponse
    // {

    //     dd();
    //     // Prevent editing system accounts
    //     if ($account->is_system && $request->has('code')) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Cannot modify system account code.',
    //         ], Response::HTTP_UNPROCESSABLE_ENTITY);
    //     }

    //     $account->update($request->validated());

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Account updated successfully.',
    //         'data' => $account->fresh()->load(['accountType', 'parent', 'children']),
    //     ]);
    // }

    public function update(Request $request)
    {
        if ($request->has('code')) {
            $request->merge(['code' => strtoupper(trim($request->code))]);
        }

        $validated = $request->validate([
            'id' => 'required|exists:accounts,id',
            'code' => ['required', 'string', 'max:50', Rule::unique('accounts', 'code')->ignore($request->id)],
            'name' => 'required|string|max:255',
            'account_type_id' => 'required|exists:account_types,id',
            'parent_id' => 'nullable|exists:accounts,id',
            'status' => 'required|boolean',
            'description' => 'nullable|string|max:1000',
        ]);

        $account = Account::with('journalEntryLines')->findOrFail($validated['id']);
        $hasTransactions = $account->journalEntryLines()->exists() || $account->voucher()->exists();

        if ($account->is_system) {
            return errorResponse(null, 'System account details cannot be modified.', 0, 422);
        }

        if ($hasTransactions && (
            $validated['code'] !== $account->code
            || (int) $validated['account_type_id'] !== (int) $account->account_type_id
            || (int) ($validated['parent_id'] ?? 0) !== (int) ($account->parent_id ?? 0)
        )) {
            return errorResponse(
                null,
                'Account code, type, and parent cannot be changed because transactions already exist.',
                0,
                422
            );
        }

        if (!empty($validated['parent_id']) && (int) $validated['parent_id'] === (int) $account->id) {
            return errorResponse(null, 'An account cannot be its own parent.', 0, 422);
        }

        $updates = [
            'code' => $validated['code'],
            'name' => $validated['name'],
            'account_type_id' => $validated['account_type_id'],
            'parent_id' => $validated['parent_id'] ?? null,
            'is_active' => $validated['status'],
        ];

        if (array_key_exists('description', $validated)) {
            $updates['description'] = $validated['description'];
        }

        $account->update($updates);
        return response()->json([
            'success' => true,
            'message' => 'Account updated successfully.',
            'code' => 0,
            'data' => $account->fresh()->load(['accountType', 'parent', 'children']),
        ]);
    }

    /**
     * Change an account's availability without changing its accounting details.
     */
    public function updateStatus(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => 'required|exists:accounts,id',
            'status' => 'required|boolean',
        ]);

        $account = Account::findOrFail($validated['id']);
        $account->update(['is_active' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Account status updated successfully.',
            'data' => $account->fresh(),
        ]);
    }

    /**
     * Remove the specified account.
     */
    public function destroy(Account $account): JsonResponse
    {
        // Prevent deleting system accounts
        if ($account->is_system) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete system accounts.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        // Check if account has children
        if ($account->children()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete account that has child accounts. Please delete or reassign child accounts first.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        // Check if account has journal entries
        if ($account->journalEntryLines()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete account that has journal entries. Please use soft delete instead.',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $account->delete();

        return response()->json([
            'success' => true,
            'message' => 'Account deleted successfully.',
        ]);
    }

    /**
     * Get account types for dropdown/select
     */
    public function getAccountTypes(): JsonResponse
    {
        $accountTypes = AccountType::active()
            ->orderBy('sort_order')
            ->get(['id', 'name', 'code', 'normal_balance', 'is_system']);

        return response()->json([
            'success' => true,
            'data' => $accountTypes,
        ]);
    }

    /**
     * Get parent accounts for dropdown/select
     */
    public function getParentAccounts(Request $request): JsonResponse
    {
        $query = Account::active()
            ->whereNull('reference_type');

        // Exclude current account if editing
        if ($request->filled('exclude_id')) {
            $query->where('id', '!=', $request->exclude_id);
        }

        // Filter by account type if provided
        if ($request->filled('account_type_id')) {
            $query->where('account_type_id', $request->account_type_id);
        }

        $accounts = $query->orderBy('code')
            ->get(['id', 'code', 'name', 'account_type_id']);

        return response()->json([
            'success' => true,
            'data' => $accounts,
        ]);
    }
}
