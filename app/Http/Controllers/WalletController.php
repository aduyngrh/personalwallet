<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class WalletController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $wallets = Wallet::where('user_id', $userId)->get();

        return view('wallets.index', compact('wallets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'balance' => 'required|numeric|min:0',
        ]);

        Wallet::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'balance' => $request->balance,
        ]);

        return redirect()->route('wallets.index')->with('success', 'Dompet baru berhasil ditambahkan!');
    }

    public function updateBalance(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'balance' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999999.99'],
        ]);

        $wallet = Wallet::where('user_id', Auth::id())->findOrFail($id);
        $wallet->balance = $validated['balance'];
        $wallet->save();

        return redirect()->route('wallets.index')->with('success', 'Saldo dompet berhasil diperbarui.');
    }
}