<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\FinancialYear;
use App\Models\JournalEntry;

use App\Models\Voucher;
use App\Models\VoucherEntry;
use App\Services\JournalEntryService;
use App\Services\PayrollPaymentService;
use App\Services\VoucherService;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VoucherController extends Controller
{
    protected JournalEntryService $journalEntryService;
    protected VoucherService $voucherService;
    protected PayrollPaymentService $payrollPaymentService;

    public function __construct(
        JournalEntryService $journalEntryService,
        VoucherService $voucherService,
        PayrollPaymentService $payrollPaymentService
    ) {
        $this->voucherService = $voucherService;
        $this->journalEntryService = $journalEntryService;
        $this->payrollPaymentService = $payrollPaymentService;
    }
    public function index()
    {
        return view('admin.pages.vouchers.index');
    }

    public function voucherInfo($id)
    {
        $voucher = Voucher::with([
            'entries',
            'entries.account'


        ])->findOrFail($id);


        return view('admin.pages.vouchers.voucher-info', [
            'voucher_id' => $id,
            'voucher' => $voucher,
        ]);
    }
    public function store(Request $request)
    {


        $this->validate($request, [
            'voucher_date' => 'required|date',
            'voucher_type' => 'required|string',
            'description' => 'required|string',
        ]);
        return $this->voucherService->voucherStore($request);
    }




    public function updateVoucher(Request $request)
    {
        
        $request->validate([
            'id' => 'required|exists:vouchers,id',
            'voucher_date' => 'required|date',
            'voucher_type' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $sectionDr = json_decode($request->sectionDr, true);
        $sectionCr = json_decode($request->sectionCr, true);
        $accountIds = collect($sectionDr ?? [])
            ->pluck('account_id')
            ->merge(collect($sectionCr ?? [])->pluck('account_id'))
            ->unique()
            ->values();

        if ($accountIds->isEmpty() || Account::active()->whereIn('id', $accountIds)->count() !== $accountIds->count()) {
            return errorResponse(null, 'All voucher accounts must be active.', 422);
        }

        try {
            DB::beginTransaction();

            $id = $request->id;

            // Find the voucher
            $voucher = Voucher::findOrFail($id);

            // Find the related journal entry
            // $originalJournalEntry = JournalEntry::where('reference_type', 'App\\Models\\Voucher')
            //     ->where('reference_id', $voucher->id)
            //     ->first();

            $originalJournalEntry = JournalEntry::find($voucher->journal_entry_id);

            if (!$originalJournalEntry) {
                throw new \Exception('Journal entry not found for this voucher');
            }
            $financialYear = FinancialYear::whereDate('start_date', '<=', $request->voucher_date)
                ->whereDate('end_date', '>=', $request->voucher_date)
                ->first();

            if (!$financialYear) {
                // throw new Exception('No financial year found for the selected date.');
                DB::rollBack();
                return errorResponse(null, 'No financial year found for the selected date.', 500);
            }
            if ($financialYear->is_closed == 1) {
                DB::rollBack();
                return errorResponse(null, 'Financial year closed for the selected date.', 500);
            }
            // Reverse the original journal entry
            // if ($originalJournalEntry->status === 'posted') {
            //     $this->journalEntryService->reverseAndPostEntry($originalJournalEntry, 'Voucher: ' . $voucher->voucher_no . ' - ' . $voucher->id . ' (Updated)',$request->voucher_date);
            // }

            $originalJournalEntry->update(['status' => 'reversed']);
            $this->payrollPaymentService->syncPayrollsForJournalEntry($originalJournalEntry);

            $accountIds = $originalJournalEntry->lines
                ->pluck('account_id')
                ->filter()
                ->unique();

            foreach ($accountIds as $accountId) {

                $account = Account::find($accountId);

                if (!$account) {
                    continue;
                }

                $account->recalculateBalancesFromDate(
                    $originalJournalEntry->entry_date,
                    $originalJournalEntry->financial_year_id
                );
            }
            // Update voucher basic info
            $voucher->update([
                'voucher_type' => $request->voucher_type,
                'voucher_date' => $request->voucher_date,

                'narration'    => $request->description,
            ]);

            // Delete old voucher entries
            VoucherEntry::where('voucher_id', $voucher->id)->delete();

            // Create new voucher entries
            $amount = 0;
            $description = null;
            foreach ($sectionDr as $drEntry) {
                VoucherEntry::create([
                    'voucher_id' => $voucher->id,
                    'account_id' => $drEntry['account_id'],
                    'debit' => $drEntry['debit_amount'],
                    'credit' => 0,
                    'remarks' => $drEntry['remarks'] ?? null,
                ]);
                $amount += $drEntry['debit_amount'];
                $account = Account::find($drEntry['account_id']);

                if ($account) {
                    $description .= $account->name . ', ';
                }
            }

            $voucher->update([
                'amount' => $amount
            ]);

            $description = rtrim($description, ', ');
            foreach ($sectionCr as $crEntry) {
                VoucherEntry::create([
                    'voucher_id' => $voucher->id,
                    'account_id' => $crEntry['account_id'],
                    'debit' => 0,
                    'credit' => $crEntry['credit_amount'],
                    'remarks' => $crEntry['remarks'] ?? null,
                ]);
            }

            // Create new journal entry with updated data
            $journalEntry = $this->journalEntryService->createVoucherEntry([
                'date' => $voucher->voucher_date,
                'reference_type' => 'App\\Models\\Voucher',
                'reference_id' => $voucher->id,
                'description' => $description
                    ? $description . ' -- ' . ($voucher->narration ?? $voucher->voucher_no)
                    : ($voucher->narration ?? $voucher->voucher_no),
                'user_id' => Auth::id(),
                'sectionDr' => $sectionDr,
                'sectionCr' => $sectionCr,
                'voucher_no' => $voucher->voucher_no,
                'voucher_type' => $voucher->voucher_type,
                'voucher_description' => $voucher->description ?? $voucher->voucher_no,
            ]);
            if ($journalEntry) {
                $voucher->journal_entry_id = $journalEntry->id;
                $voucher->save();
                if ($request->voucher_type === 'payment') {
                    $this->voucherService->settleEmployeePayrollsForVoucher($voucher, $sectionDr, $sectionCr);
                }
                DB::commit();
                return successResponse($voucher, 'Voucher updated successfully with reversed and new journal entry', 0, 200);
            } else {
                DB::rollBack();
                return errorResponse(null, 'Failed to create journal entry for the Voucher update', 500);
            }
        } catch (\InvalidArgumentException $e) {
            DB::rollBack();
            return errorResponse(null, $e->getMessage(), 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return errorResponse(null, $e->getMessage(), 500);
        }
    }


    public function getVoucherAccounts(Request $request)
    {
        try {

            $accounts = Account::active()
                ->orderBy('code')
                ->get(['id', 'code', 'name', 'reference_type']);

            return successResponse($accounts, 'Accounts retrieved successfully', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }


    public function list(Request $request)
    {

        try {
            $query = Voucher::with('entries', 'entries.account', 'journalEntry:id,status');



            if ($request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('voucher_no', 'like', "%{$search}%")
                        ->orWhere('narration', 'like', "%{$search}%");
                });
            }

            if ($request->start_date && $request->end_date) {
                $query->dateRange($request->start_date, $request->end_date);
            } elseif ($request->start_date) {
                $query->whereDate('voucher_date', '>=', $request->start_date);
            } elseif ($request->end_date) {
                $query->whereDate('voucher_date', '<=', $request->end_date);
            }

            // Totals for the type tabs: every filter except the type itself, all pages.
            $byType = (clone $query)->setEagerLoads([])
                ->select('voucher_type', DB::raw('COUNT(*) as total_count'), DB::raw('SUM(amount) as total_amount'))
                ->groupBy('voucher_type')
                ->get()
                ->mapWithKeys(fn($row) => [$row->voucher_type => [
                    'count' => (int) $row->total_count,
                    'amount' => (float) $row->total_amount,
                ]]);

            if ($request->type) {
                $query->where('voucher_type', $request->type);
            }

            $perPage = (int) ($request->per_page ?: 15);
            $perPage = max(5, min($perPage, 100));

            $filteredTotal = (clone $query)->setEagerLoads([])->sum('amount');

            $vouchers = $query->orderBy('voucher_date', 'desc')
                ->orderBy('created_at', 'desc')
                ->orderBy('id', 'desc')
                ->paginate($perPage);


            $vouchersData = collect($vouchers->items())->map(function ($voucher) {

                // $voucher->voucher_date = Carbon::parse($voucher->voucher_date)
                // ->format('Y-m-d');
                $voucher->total_debit = collect($voucher->entries)->sum(function ($entry) {
                    return (float) $entry->debit;
                });

                $voucher->total_credit = collect($voucher->entries)->sum(function ($entry) {
                    return (float) $entry->credit;
                });

                $voucher->status = $voucher->voucher_status === 'rejected'
                    ? 'rejected'
                    : match ($voucher->journalEntry?->status) {
                        'draft' => 'pending',
                        'posted' => 'approved',
                        default => $voucher->journalEntry?->status,
                    };

                // Vouchers made on this page have no reference; others come from sales, purchases, payroll...
                $voucher->is_manual = $voucher->reference_id === null;

                $row = $voucher->toArray();
                // Plain Y-m-d: the date cast serialises as a UTC timestamp (previous day outside IST).
                $row['voucher_date'] = $voucher->voucher_date ? $voucher->voucher_date->format('Y-m-d') : null;

                return $row;
            });
            return successResponse([
                'vouchers' => $vouchersData,
                // Sum of every voucher matching the filters (was: current page only).
                'total_amount' => (float) $filteredTotal,
                'pagination' => generatePaginationData($vouchers),
                'summary' => [
                    'by_type' => $byType,
                    'count' => (int) $byType->sum('count'),
                    'amount' => (float) $byType->sum('amount'),
                ],
            ], 'Vouchers retrieved successfully', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    public function show($id)
    {
        try {
            $expense = Voucher::with(['entries'])
                ->findOrFail($id);
            return successResponse($expense, 'Voucher retrieved successfully', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }
    // // Get credit amount
    // public function getCreditAmount(Request $request)
    // {
    //     dd($request);
    //     $response = GeneralLedger::select([
    //         'chart_of_account_id',
    //         DB::raw("case when SUM(debit-credit) <0 then 0 else SUM(debit-credit) end as total_debit"),
    //         DB::raw("case when SUM(credit-debit) <0 then 0 else SUM(credit-debit) end as total_credit")
    //     ])
    //         ->groupBy('chart_of_account_id')
    //         ->where('chart_of_account_id', $request->account_id)
    //         ->first();

    //     return response()->json($response);
    // }
}
