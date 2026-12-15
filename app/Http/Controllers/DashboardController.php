<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use App\Models\Wallet;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        $wallets = Wallet::where('user_id', $userId)->get();
        $categories = Category::where('user_id', $userId)->get();

        // Ambil jenis filter dari request (default 'monthly')
        $filter = $request->get('filter', 'monthly');

        // Buat query transaksi dasar untuk user yang login
        $query = Transaction::where('user_id', $userId);

        // Terapkan filter tanggal berdasarkan pilihan
        if ($filter == 'daily') {
            $query->whereDate('transaction_date', today());
        } elseif ($filter == 'weekly') {
            $query->whereBetween('transaction_date', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($filter == 'monthly') {
            $query->whereMonth('transaction_date', now()->month)
                ->whereYear('transaction_date', now()->year);
        }

        $totals = (clone $query)
            ->select('type')
            ->selectRaw('SUM(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $transactions = $query->with(['wallet', 'category'])
            ->latest('transaction_date')
            ->latest('id')
            ->limit(5)
            ->get();

        $totalBalance = $wallets->sum('balance');
        $totalIncome = $totals->get('income', 0);
        $totalExpense = $totals->get('expense', 0);

        return view('dashboard', compact(
            'wallets',
            'categories',
            'transactions',
            'totalBalance',
            'totalIncome',
            'totalExpense',
            'filter'
        ));
    }

}
