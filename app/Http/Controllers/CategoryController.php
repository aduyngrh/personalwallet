<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $categories = Category::where('user_id', $userId)->withExists(['transactions', 'budgets'])->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
        ]);

        Category::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'type' => $request->type,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    public function update(Request $request, string $category)
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $category): void {
            $ownedCategory = Category::where('user_id', $request->user()->id)->lockForUpdate()->findOrFail($category);
            $validated = $request->validateWithBag('categoryUpdate', [
                'name' => 'required|string|max:255',
                'type' => 'sometimes|required|in:income,expense',
            ], [
                'name.required' => 'Nama kategori wajib diisi.',
                'name.max' => 'Nama kategori maksimal 255 karakter.',
                'type.required' => 'Pilih jenis kategori.',
                'type.in' => 'Jenis kategori tidak valid.',
            ]);

            if (isset($validated['type']) && $validated['type'] !== $ownedCategory->type
                && ($ownedCategory->transactions()->exists() || $ownedCategory->budgets()->exists())) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'type' => 'Jenis tidak bisa diubah karena kategori sudah digunakan dalam transaksi atau anggaran.',
                ])->errorBag('categoryUpdate');
            }

            $ownedCategory->update($validated);
        });

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, string $category): \Illuminate\Http\RedirectResponse
    {
        $deleted = \Illuminate\Support\Facades\DB::transaction(function () use ($request, $category): bool {
            $ownedCategory = Category::where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->findOrFail($category);

            if ($ownedCategory->transactions()->exists() || $ownedCategory->budgets()->exists()) {
                return false;
            }

            return (bool) $ownedCategory->delete();
        });

        $redirect = redirect()->route('categories.index');

        return $deleted
            ? $redirect->with('success', 'Kategori berhasil dihapus.')
            : $redirect->withErrors(['category' => 'Kategori tidak bisa dihapus karena masih digunakan dalam transaksi atau anggaran.'], 'categoryDelete');
    }
}