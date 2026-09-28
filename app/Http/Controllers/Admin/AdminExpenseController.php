<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Enrollment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminExpenseController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', '30days'); // today, 7days, 30days, month, all, custom
        $category = $request->get('category');
        $search = $request->get('search');

        // Determine Start and End dates based on filter
        $now = Carbon::now();
        $startDate = null;
        $endDate = $now->copy()->endOfDay();

        switch ($period) {
            case 'today':
                $startDate = $now->copy()->startOfDay();
                $endDate = $now->copy()->endOfDay();
                $periodLabel = 'আজকের দিন (' . $startDate->format('d M, Y') . ')';
                break;
            case '7days':
                $startDate = $now->copy()->subDays(6)->startOfDay();
                $periodLabel = 'গত ৭ দিন (' . $startDate->format('d M') . ' - ' . $endDate->format('d M, Y') . ')';
                break;
            case 'month':
                $startDate = $now->copy()->startOfMonth();
                $endDate = $now->copy()->endOfMonth();
                $periodLabel = 'চলতি মাস (' . $startDate->format('F Y') . ')';
                break;
            case 'custom':
                if ($request->filled('from_date')) {
                    $startDate = Carbon::parse($request->get('from_date'))->startOfDay();
                } else {
                    $startDate = $now->copy()->subDays(30)->startOfDay();
                }
                if ($request->filled('to_date')) {
                    $endDate = Carbon::parse($request->get('to_date'))->endOfDay();
                }
                $periodLabel = 'কাস্টম সময়সীমা (' . $startDate->format('d M, Y') . ' - ' . $endDate->format('d M, Y') . ')';
                break;
            case 'all':
                $startDate = null;
                $periodLabel = 'সকল সময় (All Time Records)';
                break;
            case '30days':
            default:
                $period = '30days';
                $startDate = $now->copy()->subDays(29)->startOfDay();
                $periodLabel = 'গত ৩০ দিন (' . $startDate->format('d M') . ' - ' . $endDate->format('d M, Y') . ')';
                break;
        }

        // 1. Income Query (from approved enrollments)
        $incomeQuery = Enrollment::where('status', 'approved');
        if ($startDate) {
            $incomeQuery->whereBetween('created_at', [$startDate, $endDate]);
        }
        $periodIncome = (float) $incomeQuery->sum('amount');
        $periodAdmissionsCount = $incomeQuery->count();

        // 2. Expense Query for analytics
        $expenseStatsQuery = Expense::query();
        if ($startDate) {
            $expenseStatsQuery->whereBetween('expense_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        }
        $periodExpense = (float) $expenseStatsQuery->sum('amount');
        $periodExpenseCount = $expenseStatsQuery->count();

        // 3. Net Balance & Profit Calculation
        $netBalance = $periodIncome - $periodExpense;
        $profitMargin = $periodIncome > 0 ? round(($netBalance / $periodIncome) * 100, 1) : 0;

        // 4. Category-wise Expense Breakdown
        $categoryBreakdownQuery = Expense::query();
        if ($startDate) {
            $categoryBreakdownQuery->whereBetween('expense_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        }
        $categoryBreakdown = $categoryBreakdownQuery
            ->select('category', DB::raw('SUM(amount) as total_amount'), DB::raw('COUNT(*) as total_count'))
            ->groupBy('category')
            ->orderByDesc('total_amount')
            ->get();

        // 5. Paginated Expense List for Table
        $expensesQuery = Expense::with('creator');
        if ($startDate) {
            $expensesQuery->whereBetween('expense_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')]);
        }
        if ($category) {
            $expensesQuery->where('category', $category);
        }
        if ($search) {
            $expensesQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('voucher_no', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }
        $expenses = $expensesQuery->orderBy('expense_date', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();

        // 6. All-Time Lifetime Totals for quick reference
        $allTimeIncome = (float) Enrollment::where('status', 'approved')->sum('amount');
        $allTimeExpense = (float) Expense::sum('amount');
        $allTimeNet = $allTimeIncome - $allTimeExpense;

        $categories = Expense::categories();

        return view('admin.expenses.index', compact(
            'expenses',
            'period',
            'periodLabel',
            'periodIncome',
            'periodAdmissionsCount',
            'periodExpense',
            'periodExpenseCount',
            'netBalance',
            'profitMargin',
            'categoryBreakdown',
            'allTimeIncome',
            'allTimeExpense',
            'allTimeNet',
            'categories',
            'startDate',
            'endDate'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:1',
            'expense_date' => 'required|date',
            'payment_method' => 'required|string|max:50',
            'voucher_no' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
            'receipt_file' => 'nullable|file|mimes:jpeg,png,jpg,pdf,webp|max:5120',
        ]);

        $receiptUrl = null;
        if ($request->hasFile('receipt_file')) {
            $file = $request->file('receipt_file');
            $fileName = 'receipt_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/receipts'), $fileName);
            $receiptUrl = '/uploads/receipts/' . $fileName;
        }

        $voucherNo = $validated['voucher_no'];
        if (empty($voucherNo)) {
            $voucherNo = 'EXP-' . date('Ymd') . '-' . rand(1000, 9999);
        }

        Expense::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'payment_method' => $validated['payment_method'],
            'voucher_no' => $voucherNo,
            'receipt_url' => $receiptUrl,
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.expenses.index')
            ->with('success', 'নতুন খরচের ভাউচার সফলভাবে যুক্ত হয়েছে!');
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:1',
            'expense_date' => 'required|date',
            'payment_method' => 'required|string|max:50',
            'voucher_no' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $expense->update($validated);

        return redirect()->back()->with('success', 'খরচের তথ্য সফলভাবে আপডেট হয়েছে!');
    }

    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();

        return redirect()->back()->with('success', 'খরচের রেকর্ড ডিলিট করা হয়েছে!');
    }
}
