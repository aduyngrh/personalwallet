<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletBalanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_their_wallet_balance(): void
    {
        $user = User::factory()->create();
        $wallet = $this->createWallet($user, 125000);

        $response = $this->actingAs($user)->patch(route('wallets.balance.update', $wallet->id), [
            'balance' => '250000.50',
        ]);

        $response->assertRedirect(route('wallets.index'));
        $response->assertSessionHas('success', 'Saldo dompet berhasil diperbarui.');
        $this->assertDatabaseHas('wallets', [
            'id' => $wallet->id,
            'user_id' => $user->id,
            'balance' => 250000.50,
        ]);
    }

    public function test_user_cannot_update_another_users_wallet_balance(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $wallet = $this->createWallet($owner, 125000);

        $response = $this->actingAs($otherUser)->patch(route('wallets.balance.update', $wallet->id), [
            'balance' => '250000.00',
        ]);

        $response->assertNotFound();
        $this->assertDatabaseHas('wallets', [
            'id' => $wallet->id,
            'user_id' => $owner->id,
            'balance' => 125000,
        ]);
    }

    public function test_wallet_balance_must_be_non_negative_and_have_at_most_two_decimal_places(): void
    {
        $user = User::factory()->create();
        $wallet = $this->createWallet($user, 125000);

        $response = $this->actingAs($user)
            ->from(route('wallets.index'))
            ->patch(route('wallets.balance.update', $wallet->id), [
                'balance' => '-1.239',
            ]);

        $response->assertRedirect(route('wallets.index'));
        $response->assertSessionHasErrors('balance');
        $this->assertDatabaseHas('wallets', [
            'id' => $wallet->id,
            'balance' => 125000,
        ]);
    }

    public function test_wallet_page_shows_the_balance_edit_action(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('wallets.index'));

        $response->assertOk()->assertSee('Edit Saldo');
    }

    public function test_successful_action_is_shown_as_a_top_right_toast(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->withSession(['success' => 'Saldo dompet berhasil diperbarui.'])
            ->get(route('wallets.index'))
            ->assertOk()
            ->assertSee('Saldo dompet berhasil diperbarui.')
            ->assertSee('fixed top-4 left-4 right-4 sm:left-auto sm:right-4', false)
            ->assertSee('aria-live="polite"', false);
    }

    private function createWallet(User $user, float $balance): Wallet
    {
        return Wallet::create([
            'user_id' => $user->id,
            'name' => 'Dompet tes',
            'balance' => $balance,
        ]);
    }
}
