<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'type' => ['nullable', Rule::in(['income', 'expense'])],
            'wallet_id' => ['nullable', Rule::exists('wallets', 'id')->where('user_id', $user->id)],
            'category_id' => ['nullable', Rule::exists('categories', 'id')->where('user_id', $user->id)],
        ]);

        $transactions = Transaction::query()
            ->where('user_id', $user->id)
            ->with(['wallet:id,name', 'category:id,name'])
            ->when($filters['from'] ?? null, fn (Builder $query, string $date) => $query->whereDate('transaction_date', '>=', $date))
            ->when($filters['to'] ?? null, fn (Builder $query, string $date) => $query->whereDate('transaction_date', '<=', $date))
            ->when($filters['type'] ?? null, fn (Builder $query, string $type) => $query->where('type', $type))
            ->when($filters['wallet_id'] ?? null, fn (Builder $query, string $walletId) => $query->where('wallet_id', $walletId))
            ->when($filters['category_id'] ?? null, fn (Builder $query, string $categoryId) => $query->where('category_id', $categoryId))
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $wallets = Wallet::where('user_id', $user->id)->orderBy('name')->get(['id', 'name', 'balance']);
        $categories = Category::where('user_id', $user->id)->orderBy('name')->get(['id', 'name', 'type']);

        return view('transactions.index', compact('transactions', 'wallets', 'categories', 'filters'));
    }

    public function edit(Transaction $transaction): View
    {
        $this->authorize('update', $transaction);
        $user = Auth::user();
        $wallets = Wallet::where('user_id', $user->id)->orderBy('name')->get();
        $categories = Category::where('user_id', $user->id)->orderBy('name')->get();

        return view('transactions.edit', compact('transaction', 'wallets', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $validated = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0'],
            'wallet_id' => ['required', Rule::exists('wallets', 'id')->where('user_id', $user->id)],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('user_id', $user->id)
                    ->where('type', $request->input('type')),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'transaction_date' => ['required', 'date_format:Y-m-d'],
        ]);

        DB::transaction(function () use ($validated, $user): void {
            $wallet = Wallet::where('user_id', $user->id)
                ->lockForUpdate()
                ->findOrFail($validated['wallet_id']);

            Transaction::create([
                ...$validated,
                'user_id' => $user->id,
            ]);

            $wallet->balance += $validated['type'] === 'income'
                ? $validated['amount']
                : -$validated['amount'];
            $wallet->save();
        });

        return redirect()->back()->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorize('update', $transaction);
        $user = Auth::user();
        $validated = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0'],
            'wallet_id' => ['required', Rule::exists('wallets', 'id')->where('user_id', $user->id)],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('user_id', $user->id)
                    ->where('type', $request->input('type')),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
            'transaction_date' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($validated, $user, $transaction): void {
            $transaction = Transaction::whereKey($transaction->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $wallets = Wallet::where('user_id', $user->id)
                ->whereIn('id', [$transaction->wallet_id, $validated['wallet_id']])
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $oldWallet = $wallets->get($transaction->wallet_id);
            $newWallet = $wallets->get($validated['wallet_id']);

            if ($oldWallet === null || $newWallet === null) {
                abort(404);
            }

            $oldWallet->balance += $transaction->type === 'income'
                ? -$transaction->amount
                : $transaction->amount;
            $newWallet->balance += $validated['type'] === 'income'
                ? $validated['amount']
                : -$validated['amount'];

            $transaction->update($validated);

            $oldWallet->save();

            if ($newWallet->isNot($oldWallet)) {
                $newWallet->save();
            }
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $this->authorize('delete', $transaction);
        $user = Auth::user();

        DB::transaction(function () use ($user, $transaction): void {
            $transaction = Transaction::whereKey($transaction->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $wallet = Wallet::where('user_id', $user->id)
                ->lockForUpdate()
                ->findOrFail($transaction->wallet_id);

            $wallet->balance += $transaction->type === 'income'
                ? -$transaction->amount
                : $transaction->amount;
            $wallet->save();
            $transaction->delete();
        });

        return redirect()->back()->with('success', 'Transaksi berhasil dihapus dan saldo dompet disesuaikan.');
    }
}
