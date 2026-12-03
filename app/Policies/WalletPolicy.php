<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Auth\Access\Response;

class WalletPolicy
{
    public function view(User $user, Wallet $wallet): Response
    {
        return $user->is($wallet->user)
            ? Response::allow()
            : Response::denyAsNotFound();
    }

    public function update(User $user, Wallet $wallet): Response
    {
        return $user->is($wallet->user)
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
