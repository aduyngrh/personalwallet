<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_shows_monthly_totals_and_expense_categories_for_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        $wallet = $this->createWallet($user);
        $food = $this->createCategory($user, 'Makanan');
        $transport = $this->createCategory($user, 'Transportasi');
        $incomeCategory = Category::create([
            'user_id' => $user->id,
            'name' => 'Gaji',
            'type' => 'income',
        ]);
        $otherUser = User::factory()->create();
        $otherWallet = $this->createWallet($otherUser);
        $otherCategory = $this->createCategory($otherUser, 'Rahasia');

        $this->createTransaction($user, $wallet, $food, 'expense', 120000, 'Belanja makan', '2026-10-03');
        $this->createTransaction($user, $wallet, $food, 'expense', 30000, 'Kopi', '2026-10-12');
        $this->createTransaction($user, $wallet, $transport, 'expense', 50000, 'Ongkos', '2026-10-15');
        $this->createTransaction($user, $wallet, $incomeCategory, 'income', 1000000, 'Gaji', '2026-10-01');
        $this->createTransaction($user, $wallet, $food, 'expense', 90000, 'Belanja bulan lalu', '2026-09-10');
        $this->createTransaction($otherUser, $otherWallet, $otherCategory, 'expense', 900000, 'Data privat', '2026-10-10');

        $response = $this->actingAs($user)->get(route('reports.index', ['month' => '2026-10']));

        $response->assertOk()
            ->assertSee('Rp 1.000.000')
            ->assertSee('Rp 200.000')
            ->assertSee('Makanan')
            ->assertSee('Transportasi')
            ->assertDontSee('Rahasia')
            ->assertDontSee('Belanja bulan lalu');
        $response->assertViewHas('netTotal', 800000.0);
        $response->assertViewHas('categoryExpenses', function ($categories): bool {
            return $categories->count() === 2
                && $categories->firstWhere('name', 'Makanan')['total'] === 150000.0
                && $categories->firstWhere('name', 'Makanan')['percentage'] === 75;
        });
    }

    public function test_report_rejects_an_invalid_month_filter(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('reports.index', ['month' => 'not-a-month']));

        $response->assertRedirect();
        $response->assertSessionHasErrors('month');
    }

    public function test_report_requires_authentication(): void
    {
        $response = $this->get(route('reports.index'));

        $response->assertRedirect(route('login'));
    }

    private function createWallet(User $user): Wallet
    {
        return Wallet::create([
            'user_id' => $user->id,
            'name' => 'Dompet utama',
            'balance' => 0,
        ]);
    }

    private function createCategory(User $user, string $name): Category
    {
        return Category::create([
            'user_id' => $user->id,
            'name' => $name,
            'type' => 'expense',
        ]);
    }

    private function createTransaction(
        User $user,
        Wallet $wallet,
        Category $category,
        string $type,
        int $amount,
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
