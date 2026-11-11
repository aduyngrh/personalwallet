<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        $selectedMonth = Carbon::createFromFormat('!Y-m', $validated['month'] ?? now()->format('Y-m'));
        $userId = $request->user()->id;

        $monthlyTrend = collect(range(5, 0))->map(function (int $monthsAgo) use ($selectedMonth, $userId): array {
            $month = $selectedMonth->copy()->subMonths($monthsAgo);
            $totals = Transaction::query()
                ->where('user_id', $userId)
                ->whereBetween('transaction_date', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
                ->select('type')
                ->selectRaw('SUM(amount) as total')
                ->groupBy('type')
                ->pluck('total', 'type');

            return [
                'label' => $month->locale('id')->translatedFormat('M'),
                'income' => (float) ($totals['income'] ?? 0),
                'expense' => (float) ($totals['expense'] ?? 0),
            ];
        });

        $selectedTotals = $monthlyTrend->last();
        $maximumMonthlyAmount = max(
            1,
            $monthlyTrend->max(fn (array $month): float => max($month['income'], $month['expense'])),
        );

        $monthlyTrend = $monthlyTrend->map(function (array $month) use ($maximumMonthlyAmount): array {
            $month['incomeHeight'] = (int) round($month['income'] / $maximumMonthlyAmount * 100);
            $month['expenseHeight'] = (int) round($month['expense'] / $maximumMonthlyAmount * 100);

            return $month;
        });

        $monthStart = $selectedMonth->copy()->startOfMonth();
        $monthEnd = $selectedMonth->copy()->endOfMonth();
        $expenseTotal = $selectedTotals['expense'];

        $categoryExpenses = DB::table('transactions')
            ->leftJoin('categories', function ($join): void {
                $join->on('categories.id', '=', 'transactions.category_id')
                    ->on('categories.user_id', '=', 'transactions.user_id');
            })
            ->where('transactions.user_id', $userId)
            ->where('transactions.type', 'expense')
            ->whereBetween('transactions.transaction_date', [$monthStart, $monthEnd])
            ->selectRaw("COALESCE(categories.name, 'Tanpa kategori') as category_name")
            ->selectRaw('SUM(transactions.amount) as total')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get()
            ->map(function (object $category) use ($expenseTotal): array {
                $total = (float) $category->total;

                return [
                    'name' => $category->category_name,
                    'total' => $total,
                    'percentage' => $expenseTotal > 0 ? (int) round($total / $expenseTotal * 100) : 0,
                ];
            });

        return view('reports.index', [
            'selectedMonth' => $selectedMonth,
            'monthlyTrend' => $monthlyTrend,
            'categoryExpenses' => $categoryExpenses,
            'incomeTotal' => $selectedTotals['income'],
            'expenseTotal' => $expenseTotal,
            'netTotal' => $selectedTotals['income'] - $expenseTotal,
        ]);
    }
}
