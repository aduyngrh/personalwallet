<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionsAndBudgetsTest extends TestCase
{
    use RefreshDatabase;

    public function test_transactions_can_be_filtered_by_date_type_wallet_and_category(): void
    {
        $user = User::factory()->create();
        $wallet = $this->createWallet($user, 'Dompet utama', 1000);
        $expenseCategory = $this->createCategory($user, 'Makanan', 'expense');
        $incomeCategory = $this->createCategory($user, 'Gaji', 'income');

        $matchingTransaction = $this->createTransaction(
            $user,
            $wallet,
            $expenseCategory,
            'expense',
            50,
            'Makan siang',
            '2026-10-15',
        );
        $otherTypeTransaction = $this->createTransaction(
            $user,
            $wallet,
            $incomeCategory,
            'income',
            200,
            'Gaji',
            '2026-10-15',
        );
        $this->createTransaction(
            $user,
            $wallet,
            $expenseCategory,
            'expense',
            25,
            'Belanja lama',
            '2026-09-15',
        );

        $response = $this->actingAs($user)->get(route('transactions.index', [
            'from' => '2026-10-01',
            'to' => '2026-10-31',
            'type' => 'expense',
            'wallet_id' => $wallet->id,
            'category_id' => $expenseCategory->id,
        ]));

        $response->assertOk()
            ->assertSee('Makan siang')
            ->assertDontSee('Belanja lama')
            ->assertViewHas('transactions', fn ($transactions): bool => $transactions->total() === 1
                && $transactions->first()->is($matchingTransaction));
        $this->assertNotSame($matchingTransaction->id, $otherTypeTransaction->id);
    }

    public function test_user_can_update_transaction_and_wallet_balances_are_adjusted(): void
    {
        $user = User::factory()->create();
        $expenseWallet = $this->createWallet($user, 'Tunai', 900);
        $incomeWallet = $this->createWallet($user, 'Bank', 500);
        $expenseCategory = $this->createCategory($user, 'Makanan', 'expense');
        $incomeCategory = $this->createCategory($user, 'Gaji', 'income');
        $transaction = $this->createTransaction(
            $user,
            $expenseWallet,
            $expenseCategory,
            'expense',
            100,
            'Belanja',
            '2026-10-10',
        );

        $response = $this->actingAs($user)->put(route('transactions.update', $transaction->id), [
            'type' => 'income',
            'amount' => '200.00',
            'wallet_id' => $incomeWallet->id,
            'category_id' => $incomeCategory->id,
            'description' => 'Bonus',
            'transaction_date' => '2026-10-20',
        ]);

        $response->assertRedirect(route('transactions.index'));
        $response->assertSessionHas('success', 'Transaksi berhasil diperbarui.');
        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'user_id' => $user->id,
            'wallet_id' => $incomeWallet->id,
            'category_id' => $incomeCategory->id,
            'type' => 'income',
            'amount' => 200,
            'description' => 'Bonus',
        ]);
        $this->assertSame('2026-10-20', $transaction->refresh()->transaction_date->format('Y-m-d'));
        $this->assertSame(1000.0, (float) $expenseWallet->refresh()->balance);
        $this->assertSame(700.0, (float) $incomeWallet->refresh()->balance);
    }

    public function test_users_cannot_edit_another_users_transaction(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $otherWallet = $this->createWallet($otherUser, 'Dompet sendiri', 100);
        $otherCategory = $this->createCategory($otherUser, 'Kategori sendiri', 'expense');
        $wallet = $this->createWallet($owner, 'Dompet pemilik', 900);
        $category = $this->createCategory($owner, 'Makanan', 'expense');
        $transaction = $this->createTransaction(
            $owner,
            $wallet,
            $category,
            'expense',
            100,
            'Transaksi privat',
            '2026-10-10',
        );

        $response = $this->actingAs($otherUser)->put(route('transactions.update', $transaction->id), [
            'type' => 'expense',
            'amount' => '25.00',
            'wallet_id' => $otherWallet->id,
            'category_id' => $otherCategory->id,
            'description' => 'Diubah tanpa izin',
            'transaction_date' => '2026-10-11',
        ]);

        $response->assertNotFound();
        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'user_id' => $owner->id,
            'amount' => 100,
            'description' => 'Transaksi privat',
        ]);
        $this->assertSame(900.0, (float) $wallet->refresh()->balance);
    }

    public function test_new_transaction_uses_authenticated_users_wallet_and_category(): void
    {
        $user = User::factory()->create();
        $wallet = $this->createWallet($user, 'Dompet saya', 1000);
        $category = $this->createCategory($user, 'Makanan', 'expense');

        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'type' => 'expense',
            'amount' => '125.00',
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'description' => 'Makan siang',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'amount' => 125,
            'type' => 'expense',
        ]);
        $this->assertSame(875.0, (float) $wallet->refresh()->balance);
    }

    public function test_transaction_category_must_match_transaction_type(): void
    {
        $user = User::factory()->create();
        $wallet = $this->createWallet($user, 'Dompet saya', 1000);
        $expenseCategory = $this->createCategory($user, 'Makanan', 'expense');

        $response = $this->actingAs($user)->from(route('dashboard'))->post(route('transactions.store'), [
            'type' => 'income',
            'amount' => '125.00',
            'wallet_id' => $wallet->id,
            'category_id' => $expenseCategory->id,
            'description' => 'Kategori tidak cocok',
        ]);

        $response->assertRedirect(route('dashboard'))->assertSessionHasErrors('category_id');
        $this->assertDatabaseCount('transactions', 0);
        $this->assertSame(1000.0, (float) $wallet->refresh()->balance);
    }

    public function test_deleting_transaction_restores_wallet_balance(): void
    {
        $user = User::factory()->create();
        $wallet = $this->createWallet($user, 'Tunai', 900);
        $category = $this->createCategory($user, 'Makanan', 'expense');
        $transaction = $this->createTransaction($user, $wallet, $category, 'expense', 100, 'Makan', '2026-10-10');

        $response = $this->actingAs($user)->delete(route('transactions.destroy', $transaction->id));

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Transaksi berhasil dihapus dan saldo dompet disesuaikan.');
        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);
        $this->assertSame(1000.0, (float) $wallet->refresh()->balance);
    }

    public function test_monthly_budget_tracks_expenses_and_can_be_updated(): void
    {
        $this->travelTo('2026-10-22 12:00:00');
        $user = User::factory()->create();
        $wallet = $this->createWallet($user, 'Tunai', 875);
        $category = $this->createCategory($user, 'Makanan', 'expense');
        $this->createTransaction($user, $wallet, $category, 'expense', 125, 'Makan', '2026-10-05');

        $response = $this->actingAs($user)->post(route('budgets.store'), [
            'month' => '2026-10',
            'category_id' => $category->id,
            'amount' => '500.00',
        ]);

        $response->assertRedirect(route('budgets.index', ['month' => '2026-10']));
        $this->assertDatabaseHas('budgets', [
            'user_id' => $user->id,
            'category_id' => $category->id,
            'year' => 2026,
            'month' => 10,
            'amount' => 500,
        ]);

        $budget = Budget::firstOrFail();
        $this->actingAs($user)
            ->get(route('budgets.index', ['month' => '2026-10']))
            ->assertOk()
            ->assertViewHas('budgetItems', function ($items) use ($budget): bool {
                $item = $items->first();

                return $item['budget']->is($budget)
                    && $item['spent'] === 125.0
                    && $item['remaining'] === 375.0;
            });

        $this->actingAs($user)->post(route('budgets.store'), [
            'month' => '2026-10',
            'category_id' => $category->id,
            'amount' => '750.00',
        ])->assertRedirect(route('budgets.index', ['month' => '2026-10']));

        $this->assertDatabaseCount('budgets', 1);
        $this->assertDatabaseHas('budgets', [
            'id' => $budget->id,
            'amount' => 750,
        ]);
    }

    public function test_user_cannot_create_a_budget_for_another_users_category(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = $this->createCategory($owner, 'Makanan privat', 'expense');

        $response = $this->actingAs($otherUser)->from(route('budgets.index'))->post(route('budgets.store'), [
            'month' => '2026-10',
            'category_id' => $category->id,
            'amount' => '500.00',
        ]);

        $response->assertRedirect(route('budgets.index'));
        $response->assertSessionHasErrors('category_id');
        $this->assertDatabaseMissing('budgets', [
            'user_id' => $otherUser->id,
            'category_id' => $category->id,
            'year' => 2026,
            'month' => 10,
        ]);
    }

    private function createWallet(User $user, string $name, float $balance): Wallet
    {
        return Wallet::create([
            'user_id' => $user->id,
            'name' => $name,
            'balance' => $balance,
        ]);
    }

    private function createCategory(User $user, string $name, string $type): Category
    {
        return Category::create([
            'user_id' => $user->id,
            'name' => $name,
            'type' => $type,
        ]);
    }

    private function createTransaction(
        User $user,
        Wallet $wallet,
        Category $category,
        string $type,
        float $amount,
        string $description,
        string $date,
    ): Transaction {
        return Transaction::create([
            'user_id' => $user->id,
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'type' => $type,
            'amount' => $amount,
            'description' => $description,
            'transaction_date' => $date,
        ]);
    }
}
