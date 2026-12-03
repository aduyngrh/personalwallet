<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function view(User $user, Category $category): bool
    {
        return $user->is($category->user);
    }

    public function update(User $user, Category $category): bool
    {
        return $user->is($category->user);
    }

    public function delete(User $user, Category $category): bool
    {
        return $user->is($category->user);
    }
}
