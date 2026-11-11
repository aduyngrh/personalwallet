<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BudgetController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);
        $period = Carbon::parse(($filters['month'] ?? now()->format('Y-m')).'-01');
        $user = Auth::user();

        $categories = Category::where('user_id', $user->id)
            ->where('type', 'expense')
            ->orderBy('name')
            ->get(['id', 'name']);
        $budgets = Budget::where('user_id', $user->id)
            ->where('year', $period->year)
            ->where('month', $period->month)
            ->get()
            ->keyBy('category_id');
        $spending = Transaction::query()
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->where('user_id', $user->id)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [
                $period->copy()->startOfMonth()->toDateString(),
                $period->copy()->endOfMonth()->toDateString(),
            ])
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        $budgetItems = $categories->map(function (Category $category) use ($budgets, $spending) {
            $budget = $budgets->get($category->id);
            $spent = (float) $spending->get($category->id, 0);
            $limit = $budget ? (float) $budget->amount : 0;

            return [
                'category' => $category,
                'budget' => $budget,
                'spent' => $spent,
                'remaining' => $budget ? $limit - $spent : null,
                'percentage' => $limit > 0 ? ($spent / $limit) * 100 : 0,
            ];
        });
        $budgetTotal = $budgetItems->sum(fn (array $item): float => (float) ($item['budget']?->amount ?? 0));
        $spentTotal = $budgetItems->sum('spent');

        return view('budgets.index', [
            'budgetItems' => $budgetItems,
            'budgetTotal' => $budgetTotal,
            'spentTotal' => $spentTotal,
            'month' => $period->format('Y-m'),
            'periodLabel' => $period->locale('id')->translatedFormat('F Y'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('user_id', $user->id)
                    ->where('type', 'expense'),
            ],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0'],
        ]);

        $period = Carbon::parse($validated['month'].'-01');

        Budget::updateOrCreate(
            [
                'user_id' => $user->id,
                'category_id' => $validated['category_id'],
                'year' => $period->year,
                'month' => $period->month,
            ],
            ['amount' => $validated['amount']],
        );

        return redirect()->route('budgets.index', ['month' => $validated['month']])
            ->with('success', 'Anggaran berhasil disimpan.');
    }
}
